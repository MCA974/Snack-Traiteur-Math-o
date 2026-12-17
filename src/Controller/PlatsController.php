<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\Plat;
use App\Model\Table\PlatsTable;
use Cake\Event\EventInterface;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use finfo;
use Psr\Http\Message\UploadedFileInterface;
use RuntimeException;

/**
 * Contrôleur gérant l'affichage public des plats (US1-US3) et la gestion des fiches repas (US13).
 */
class PlatsController extends AppController
{
    private const MAX_PHOTO_BYTES = 5242880;

    private const ALLOWED_MIME_EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Déclare les actions publiques côté client (RT2).
     * Les actions de gestion (add, edit) exigent une authentification gérant.
     *
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event Événement CakePHP.
     * @return void
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $this->Authentication->allowUnauthenticated(['index', 'view', 'photo']);
    }

    /**
     * Affiche la carte du jour (écran d'accueil client, US1 & US2).
     *
     * @return void
     */
    public function index(): void
    {
        $carteDuJourTable = $this->fetchTable('CarteDuJour');
        $platsDuJour = $carteDuJourTable->find('duJour')->all();

        $this->set(compact('platsDuJour'));
    }

    /**
     * Affiche la fiche détaillée d'un plat (photo, description, prix, allergènes — US3).
     *
     * @param string|null $id Identifiant du plat.
     * @return void
     */
    public function view(?string $id = null): void
    {
        if ($id === null || !ctype_digit($id)) {
            throw new NotFoundException('Plat introuvable.');
        }

        $plat = $this->Plats->find()
            ->select(PlatsTable::LIST_FIELDS)
            ->where(['Plats.id' => (int)$id])
            ->firstOrFail();

        /** @var \App\Model\Table\CarteDuJourTable $carteDuJourTable */
        $carteDuJourTable = $this->fetchTable('CarteDuJour');
        $ligneCarte = $carteDuJourTable->find('duJour')
            ->where(['CarteDuJour.plat_id' => $plat->id])
            ->first();

        $auMenuAujourdHui = $ligneCarte !== null;
        $estEpuise = $ligneCarte !== null && $ligneCarte->epuise;

        $this->set(compact('plat', 'auMenuAujourdHui', 'estEpuise'));
    }

    /**
     * Sert la photo d'un plat depuis PostgreSQL (ou depuis le disque en secours) avec cache HTTP.
     *
     * @param string|null $id Identifiant du plat.
     * @return \Cake\Http\Response
     */
    public function photo(?string $id = null): Response
    {
        if ($id === null || !ctype_digit($id)) {
            throw new NotFoundException('Photo introuvable.');
        }

        $plat = $this->Plats->find()
            ->select(['Plats.id', 'Plats.photo', 'Plats.photo_mime', 'Plats.photo_data', 'Plats.modified'])
            ->where(['Plats.id' => (int)$id])
            ->first();

        if ($plat === null) {
            throw new NotFoundException('Photo introuvable.');
        }

        if (
            !empty($plat->photo_data) &&
            !empty($plat->photo_mime) &&
            isset(self::ALLOWED_MIME_EXTENSIONS[$plat->photo_mime])
        ) {
            $binary = base64_decode($plat->photo_data, true);
            if ($binary !== false) {
                $etag = '"' . md5((string)$plat->id . ':' . ($plat->photo ?? '')) . '"';

                return $this->response
                    ->withType($plat->photo_mime)
                    ->withHeader('Cache-Control', 'public, max-age=86400')
                    ->withHeader('ETag', $etag)
                    ->withStringBody($binary);
            }
        }

        if (!empty($plat->photo)) {
            $safeName = basename($plat->photo);
            $chemin = WWW_ROOT . 'img' . DS . 'plats' . DS . $safeName;
            if ($safeName !== '' && is_file($chemin)) {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = (string)$finfo->file($chemin);
                if (isset(self::ALLOWED_MIME_EXTENSIONS[$mime])) {
                    return $this->response
                        ->withType($mime)
                        ->withHeader('Cache-Control', 'public, max-age=86400')
                        ->withFile($chemin);
                }
            }
        }

        throw new NotFoundException('Photo introuvable.');
    }

    /**
     * Crée une nouvelle fiche repas dans l'espace gérant (écran 9 — US13).
     *
     * @return \Cake\Http\Response|null
     */
    public function add(): ?Response
    {
        $plat = $this->Plats->newEmptyEntity();

        if ($this->request->is('post')) {
            $saved = $this->enregistrerFichePlat($plat);
            if ($saved !== null) {
                $this->Flash->success(sprintf('La fiche « %s » a été enregistrée.', $saved->nom));

                return $this->redirect(['controller' => 'CarteDuJour', 'action' => 'index']);
            }
        }

        $allergenesDisponibles = PlatsTable::ALLERGENES_DISPONIBLES;
        $this->set(compact('plat', 'allergenesDisponibles'));

        return null;
    }

    /**
     * Modifie une fiche repas existante dans l'espace gérant (écran 9 — US13).
     *
     * @param string|null $id Identifiant du plat.
     * @return \Cake\Http\Response|null
     */
    public function edit(?string $id = null): ?Response
    {
        if ($id === null || !ctype_digit($id)) {
            throw new NotFoundException('Plat introuvable.');
        }

        $plat = $this->Plats->find()
            ->select(PlatsTable::LIST_FIELDS)
            ->where(['Plats.id' => (int)$id])
            ->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $saved = $this->enregistrerFichePlat($plat);
            if ($saved !== null) {
                $this->Flash->success(sprintf('La fiche « %s » a été mise à jour.', $saved->nom));

                return $this->redirect(['controller' => 'CarteDuJour', 'action' => 'index']);
            }
        }

        $allergenesDisponibles = PlatsTable::ALLERGENES_DISPONIBLES;
        $this->set(compact('plat', 'allergenesDisponibles'));

        return null;
    }

    /**
     * Prépare, valide et enregistre une fiche plat avec stockage persistant de l'image en base.
     *
     * @param \App\Model\Entity\Plat $plat Entité à créer ou mettre à jour.
     * @return \App\Model\Entity\Plat|null Entité enregistrée ou null en cas d'erreur.
     */
    private function enregistrerFichePlat(Plat $plat): ?Plat
    {
        $anciennePhoto = $plat->photo;
        $donnees = $this->preparerDonneesPlat();

        $plat = $this->Plats->patchEntity($plat, $donnees);
        if ($plat->hasErrors()) {
            $this->Flash->error('Merci de corriger les champs signalés.');

            return null;
        }

        $fichier = $this->request->getUploadedFile('photo_file');
        if ($fichier instanceof UploadedFileInterface && $fichier->getError() !== UPLOAD_ERR_NO_FILE) {
            try {
                $resultatPhoto = $this->traiterUploadPhoto($fichier);
                $plat->photo = $resultatPhoto['nom'];
                $plat->photo_mime = $resultatPhoto['mime'];
                $plat->photo_data = $resultatPhoto['data'];
            } catch (RuntimeException $e) {
                $this->Flash->error($e->getMessage());

                return null;
            }
        }

        $saved = $this->Plats->save($plat);
        if ($saved === false) {
            $this->Flash->error("Impossible d'enregistrer la fiche repas.");

            return null;
        }

        if ($anciennePhoto !== null && $anciennePhoto !== '' && $anciennePhoto !== $saved->photo) {
            $this->supprimerPhotoLocale($anciennePhoto);
        }

        return $saved;
    }

    /**
     * Nettoie les données soumises (prix au format décimal et liste blanche des allergènes).
     *
     * @return array<string, mixed>
     */
    private function preparerDonneesPlat(): array
    {
        $data = (array)$this->request->getData();
        if (isset($data['prix']) && is_string($data['prix'])) {
            $data['prix'] = str_replace(',', '.', trim($data['prix']));
        }

        $allergenesSoumis = $data['allergenes'] ?? [];
        $allergenesValides = [];
        if (is_array($allergenesSoumis)) {
            foreach ($allergenesSoumis as $item) {
                if (is_string($item) && in_array($item, PlatsTable::ALLERGENES_DISPONIBLES, true)) {
                    $allergenesValides[] = $item;
                }
            }
        }
        $data['allergenes'] = array_values(array_unique($allergenesValides));
        unset($data['photo'], $data['photo_mime'], $data['photo_data'], $data['photo_file']);

        return $data;
    }

    /**
     * Vérifie le type réel de l'image, la compresse en WebP si GD est actif et retourne ses données pour PostgreSQL.
     *
     * @param \Psr\Http\Message\UploadedFileInterface $fichier Fichier uploadé.
     * @return array{nom: string, mime: string, data: string}
     */
    private function traiterUploadPhoto(UploadedFileInterface $fichier): array
    {
        if ($fichier->getError() !== UPLOAD_ERR_OK) {
            throw new RuntimeException("L'envoi de la photo a échoué.");
        }

        $size = $fichier->getSize();
        if ($size === null || $size <= 0 || $size > self::MAX_PHOTO_BYTES) {
            throw new RuntimeException('La photo ne doit pas dépasser 5 Mo.');
        }

        $tmpPath = $fichier->getStream()->getMetadata('uri');
        if (!is_string($tmpPath) || !is_file($tmpPath)) {
            throw new RuntimeException('Fichier photo temporaire introuvable.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string)$finfo->file($tmpPath);
        if (!isset(self::ALLOWED_MIME_EXTENSIONS[$mime])) {
            throw new RuntimeException('Format non autorisé. Utilisez une image JPEG, PNG ou WebP.');
        }

        $nomBase = bin2hex(random_bytes(16));
        if (extension_loaded('gd') && function_exists('imagewebp')) {
            $webpBinary = $this->convertirEnWebpBinaire($tmpPath, $mime);
            if ($webpBinary !== null) {
                return [
                    'nom' => $nomBase . '.webp',
                    'mime' => 'image/webp',
                    'data' => base64_encode($webpBinary),
                ];
            }
        }

        $contenuBrut = file_get_contents($tmpPath);
        if ($contenuBrut === false) {
            throw new RuntimeException('Impossible de lire le fichier photo envoyé.');
        }

        $extension = self::ALLOWED_MIME_EXTENSIONS[$mime];

        return [
            'nom' => $nomBase . '.' . $extension,
            'mime' => $mime,
            'data' => base64_encode($contenuBrut),
        ];
    }

    /**
     * Redimensionne (max 900 px de large) et compresse une image en WebP via GD (RT4).
     *
     * @param string $sourcePath Chemin temporaire du fichier source.
     * @param string $mime Type MIME validé.
     * @return string|null Contenu binaire WebP ou null en cas d'échec.
     */
    private function convertirEnWebpBinaire(string $sourcePath, string $mime): ?string
    {
        $source = match ($mime) {
            'image/jpeg' => imagecreatefromjpeg($sourcePath),
            'image/png' => imagecreatefrompng($sourcePath),
            'image/webp' => imagecreatefromwebp($sourcePath),
            default => false,
        };

        if ($source === false) {
            return null;
        }

        $origWidth = imagesx($source);
        $origHeight = imagesy($source);
        $maxWidth = 900;

        if ($origWidth > $maxWidth && $origHeight > 0) {
            $newWidth = $maxWidth;
            $newHeight = (int)round($origHeight * $maxWidth / $origWidth);
            $resized = imagecreatetruecolor($newWidth, $newHeight);
            if ($resized !== false) {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);
                imagedestroy($source);
                $source = $resized;
            }
        }

        ob_start();
        $ok = imagewebp($source, null, 82);
        $binary = ob_get_clean();
        imagedestroy($source);

        if (!$ok || !is_string($binary) || $binary === '') {
            return null;
        }

        return $binary;
    }

    /**
     * Supprime une ancienne photo de plat si présente sur disque (nettoyage local).
     *
     * @param string $nomFichier Nom du fichier stocké en base.
     * @return void
     */
    private function supprimerPhotoLocale(string $nomFichier): void
    {
        $safeName = basename($nomFichier);
        $chemin = WWW_ROOT . 'img' . DS . 'plats' . DS . $safeName;
        if ($safeName !== '' && is_file($chemin) && is_writable($chemin)) {
            unlink($chemin);
        }
    }
}
