<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Table\PlatsTable;
use Cake\Http\Response;
use DateTimeImmutable;
use DateTimeZone;

/**
 * Contrôleur gérant le choix quotidien de la carte du jour par M. Payet (écran 8 — US14).
 */
class CarteDuJourController extends AppController
{
    /**
     * Affiche toutes les fiches repas avec leur statut « Au menu aujourd'hui ».
     *
     * @return void
     */
    public function index(): void
    {
        $plats = $this->fetchTable('Plats')
            ->find()
            ->select(PlatsTable::LIST_FIELDS)
            ->orderBy(['Plats.nom' => 'ASC'])
            ->all();

        $aujourdHui = (new DateTimeImmutable('now', new DateTimeZone('Indian/Reunion')))->format('Y-m-d');
        $lignesDuJour = $this->CarteDuJour
            ->find()
            ->where(['CarteDuJour.date_carte' => $aujourdHui])
            ->all()
            ->indexBy('plat_id')
            ->toArray();

        $this->set(compact('plats', 'lignesDuJour', 'aujourdHui'));
    }

    /**
     * Active ou désactive un plat sur la carte du jour d'aujourd'hui (US14).
     *
     * @param string|null $id Identifiant du plat.
     * @return \Cake\Http\Response|null
     */
    public function basculer(?string $id = null): ?Response
    {
        $this->request->allowMethod(['post']);

        if ($id === null || !ctype_digit($id)) {
            $this->Flash->error('Plat introuvable.');

            return $this->redirect(['action' => 'index']);
        }

        $platId = (int)$id;
        $plat = $this->fetchTable('Plats')->find()->where(['Plats.id' => $platId])->first();
        if ($plat === null) {
            $this->Flash->error('Plat introuvable.');

            return $this->redirect(['action' => 'index']);
        }

        $aujourdHui = (new DateTimeImmutable('now', new DateTimeZone('Indian/Reunion')))->format('Y-m-d');
        $ligne = $this->CarteDuJour
            ->find()
            ->where([
                'CarteDuJour.date_carte' => $aujourdHui,
                'CarteDuJour.plat_id' => $platId,
            ])
            ->first();

        if ($ligne === null) {
            $ligne = $this->CarteDuJour->newEntity([
                'date_carte' => $aujourdHui,
                'plat_id' => $platId,
                'au_menu' => true,
                'epuise' => false,
            ]);
        } else {
            $ligne->au_menu = !$ligne->au_menu;
            if (!$ligne->au_menu) {
                $ligne->epuise = false;
            }
        }

        if ($this->CarteDuJour->save($ligne)) {
            $etatTexte = $ligne->au_menu ? 'ajouté à la carte du jour' : 'retiré de la carte du jour';
            $this->Flash->success(sprintf('« %s » %s.', $plat->nom, $etatTexte));
        } else {
            $this->Flash->error('Impossible de mettre à jour la carte du jour.');
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Marque un plat du jour comme épuisé ou à nouveau disponible (US15).
     *
     * @param string|null $id Identifiant du plat.
     * @return \Cake\Http\Response|null
     */
    public function epuiser(?string $id = null): ?Response
    {
        $this->request->allowMethod(['post']);

        if ($id === null || !ctype_digit($id)) {
            $this->Flash->error('Plat introuvable.');

            return $this->redirect(['action' => 'index']);
        }

        $platId = (int)$id;
        $aujourdHui = (new DateTimeImmutable('now', new DateTimeZone('Indian/Reunion')))->format('Y-m-d');
        $ligne = $this->CarteDuJour
            ->find()
            ->contain(['Plats'])
            ->where([
                'CarteDuJour.date_carte' => $aujourdHui,
                'CarteDuJour.plat_id' => $platId,
                'CarteDuJour.au_menu' => true,
            ])
            ->first();

        if ($ligne === null) {
            $this->Flash->error("Ce plat doit d'abord être au menu aujourd'hui.");

            return $this->redirect(['action' => 'index']);
        }

        $ligne->epuise = !$ligne->epuise;
        if ($this->CarteDuJour->save($ligne)) {
            $etatTexte = $ligne->epuise ? 'marqué comme épuisé' : 'remis en stock';
            $this->Flash->success(sprintf('« %s » %s.', $ligne->plat->nom, $etatTexte));
        } else {
            $this->Flash->error('Impossible de modifier la disponibilité de ce plat.');
        }

        return $this->redirect(['action' => 'index']);
    }
}
