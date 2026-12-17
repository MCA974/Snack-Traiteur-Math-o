<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Contrôleur gérant l'affichage de la carte du jour côté client.
 */
class PlatsController extends AppController
{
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
}
