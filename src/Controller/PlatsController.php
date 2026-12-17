<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Exception\NotFoundException;

/**
 * Contrôleur gérant l'affichage de la carte du jour et des fiches repas côté client.
 */
class PlatsController extends AppController
{
    /**
     * Déclare les actions publiques côté client (RT2).
     *
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event Événement CakePHP.
     * @return void
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $this->Authentication->allowUnauthenticated(['index', 'view']);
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

        $plat = $this->Plats->get((int)$id);

        $this->set(compact('plat'));
    }
}
