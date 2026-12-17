<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Response;

/**
 * Contrôleur gérant le panier client stocké en session PHP (US5).
 */
class PanierController extends AppController
{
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
            $platIds = array_map('intval', array_keys($panier));
            $carteDuJourTable = $this->fetchTable('CarteDuJour');
            $disponibles = $carteDuJourTable->find('duJour')
                ->where([
                    'CarteDuJour.plat_id IN' => $platIds,
                    'CarteDuJour.epuise' => false,
                ])
                ->all();

            $panierNettoye = [];
            foreach ($disponibles as $ligneCarte) {
                $plat = $ligneCarte->plat;
                $quantite = max(0, (int)($panier[$plat->id] ?? 0));
                if ($quantite <= 0) {
                    continue;
                }

                $sousTotal = round((float)$plat->prix * $quantite, 2);
                $total = round($total + $sousTotal, 2);
                $panierNettoye[$plat->id] = $quantite;

                $lignesPanier[] = [
                    'plat' => $plat,
                    'quantite' => $quantite,
                    'sousTotal' => $sousTotal,
                ];
            }

            if (count($panierNettoye) !== count($panier)) {
                $session->write('Panier', $panierNettoye);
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
