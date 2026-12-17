<?php
declare(strict_types=1);

namespace App\Controller;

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
        }

        if ($this->CarteDuJour->save($ligne)) {
            $etatTexte = $ligne->au_menu ? 'ajouté à la carte du jour' : 'retiré de la carte du jour';
            $this->Flash->success(sprintf('« %s » %s.', $plat->nom, $etatTexte));
        } else {
            $this->Flash->error('Impossible de mettre à jour la carte du jour.');
        }

        return $this->redirect(['action' => 'index']);
    }
}
