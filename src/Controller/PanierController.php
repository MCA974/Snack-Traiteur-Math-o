<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Response;

/**
 * Contrôleur gérant le panier client stocké en session PHP (US5).
 */
class PanierController extends AppController
{
    /**
     * Déclare les actions publiques du panier (RT2).
     *
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event Événement CakePHP.
     * @return void
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $this->Authentication->allowUnauthenticated(['index', 'ajouter', 'modifier', 'retirer']);
    }

    /**
     * Affiche le contenu du panier et le total calculé côté serveur (écran 3).
     *
     * @return void
     */
    public function index(): void
    {
        $session = $this->request->getSession();
        $panier = (array)$session->read('Panier', []);

        $lignesPanier = [];
        $total = 0.0;

        if ($panier !== []) {
            /** @var \App\Model\Table\CarteDuJourTable $carteDuJourTable */
            $carteDuJourTable = $this->fetchTable('CarteDuJour');
            $resultat = $carteDuJourTable->preparerLignesDepuisPanier($panier);
            $lignesPanier = $resultat['lignes'];
            $total = $resultat['total'];

            if (count($resultat['panierNettoye']) !== count($panier)) {
                $session->write('Panier', $resultat['panierNettoye']);
                $this->Flash->info('Votre panier a été mis à jour selon la disponibilité du jour.');
            }
        }

        $this->set(compact('lignesPanier', 'total'));
    }

    /**
     * Ajoute une portion d'un plat disponible à la carte du jour au panier.
     *
     * @param string|null $id Identifiant du plat.
     * @return \Cake\Http\Response|null
     */
    public function ajouter(?string $id = null): ?Response
    {
        $this->request->allowMethod(['post']);

        if ($id === null || !ctype_digit($id)) {
            $this->Flash->error('Plat introuvable.');

            return $this->redirect(['controller' => 'Plats', 'action' => 'index']);
        }

        $platId = (int)$id;
        $carteDuJourTable = $this->fetchTable('CarteDuJour');
        $ligneCarte = $carteDuJourTable->find('duJour')
            ->where([
                'CarteDuJour.plat_id' => $platId,
                'CarteDuJour.epuise' => false,
            ])
            ->first();

        if ($ligneCarte === null) {
            $this->Flash->error("Ce plat n'est pas disponible à la commande aujourd'hui.");

            return $this->redirect(['controller' => 'Plats', 'action' => 'index']);
        }

        $session = $this->request->getSession();
        $panier = (array)$session->read('Panier', []);
        $quantiteActuelle = max(0, (int)($panier[$platId] ?? 0));
        $panier[$platId] = min(20, $quantiteActuelle + 1);
        $session->write('Panier', $panier);

        $this->Flash->success(sprintf('« %s » ajouté au panier.', $ligneCarte->plat->nom));

        if ($this->request->getData('redirect') === 'panier') {
            return $this->redirect(['action' => 'index']);
        }

        return $this->redirect(['controller' => 'Plats', 'action' => 'index']);
    }

    /**
     * Modifie la quantité d'un plat dans le panier (+1, -1 ou suppression si <= 0).
     *
     * @param string|null $id Identifiant du plat.
     * @return \Cake\Http\Response|null
     */
    public function modifier(?string $id = null): ?Response
    {
        $this->request->allowMethod(['post']);

        if ($id === null || !ctype_digit($id)) {
            return $this->redirect(['action' => 'index']);
        }

        $platId = (int)$id;
        $session = $this->request->getSession();
        $panier = (array)$session->read('Panier', []);

        if (!isset($panier[$platId])) {
            return $this->redirect(['action' => 'index']);
        }

        $operation = (string)$this->request->getData('operation');
        $quantite = (int)$panier[$platId];

        if ($operation === 'plus') {
            $quantite = min(20, $quantite + 1);
        } elseif ($operation === 'moins') {
            $quantite--;
        }

        if ($quantite <= 0) {
            unset($panier[$platId]);
            $this->Flash->info('Plat retiré du panier.');
        } else {
            $panier[$platId] = $quantite;
        }

        $session->write('Panier', $panier);

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Retire complètement un plat du panier.
     *
     * @param string|null $id Identifiant du plat.
     * @return \Cake\Http\Response|null
     */
    public function retirer(?string $id = null): ?Response
    {
        $this->request->allowMethod(['post']);

        if ($id !== null && ctype_digit($id)) {
            $platId = (int)$id;
            $session = $this->request->getSession();
            $panier = (array)$session->read('Panier', []);

            if (isset($panier[$platId])) {
                unset($panier[$platId]);
                $session->write('Panier', $panier);
                $this->Flash->info('Plat retiré du panier.');
            }
        }

        return $this->redirect(['action' => 'index']);
    }
}
