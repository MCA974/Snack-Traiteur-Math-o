<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\Commande;
use Cake\Event\EventInterface;
use Cake\Http\Response;
use RuntimeException;

/**
 * Contrôleur gérant les commandes client (US4, US7, US8) et leur suivi par M. Payet (US10, US11).
 */
class CommandesController extends AppController
{
    /**
     * Déclare les actions publiques de passage et confirmation de commande (RT2).
     * Les actions de gestion (index, valider) restent protégées par authentification.
     *
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event Événement CakePHP.
     * @return void
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $this->Authentication->allowUnauthenticated(['add', 'confirmation']);
    }

    /**
     * Affiche la liste des commandes du jour pour M. Payet (écran 7 — US10).
     *
     * @return void
     */
    public function index(): void
    {
        /** @var \App\Model\Table\CommandesTable $commandesTable */
        $commandesTable = $this->Commandes;
        $commandes = $commandesTable->find('duJour')->all();

        $this->set(compact('commandes'));
    }

    /**
     * Valide une commande en attente (US11).
     *
     * @param string|null $id Identifiant de la commande.
     * @return \Cake\Http\Response|null
     */
    public function valider(?string $id = null): ?Response
    {
        $this->request->allowMethod(['post']);

        if ($id === null || !ctype_digit($id)) {
            $this->Flash->error('Commande introuvable.');

            return $this->redirect(['action' => 'index']);
        }

        $commande = $this->Commandes->get((int)$id);
        if ($commande->etat === Commande::ETAT_EN_ATTENTE) {
            $commande->etat = Commande::ETAT_VALIDEE;
            if ($this->Commandes->save($commande)) {
                $this->Flash->success(sprintf('Commande N° %d validée.', $commande->numero));
            } else {
                $this->Flash->error('Impossible de valider cette commande.');
            }
        } else {
            $this->Flash->info(sprintf('La commande N° %d est déjà traitée.', $commande->numero));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Affiche le formulaire de validation de commande et enregistre la commande (écran 4).
     *
     * @return \Cake\Http\Response|null
     */
    public function add(): ?Response
    {
        $session = $this->request->getSession();
        $panier = (array)$session->read('Panier', []);

        if ($panier === []) {
            $this->Flash->info('Votre panier est vide. Choisissez au moins un plat avant de commander.');

            return $this->redirect(['controller' => 'Plats', 'action' => 'index']);
        }

        /** @var \App\Model\Table\CarteDuJourTable $carteDuJourTable */
        $carteDuJourTable = $this->fetchTable('CarteDuJour');
        $resultat = $carteDuJourTable->preparerLignesDepuisPanier($panier);
        $lignesPanier = $resultat['lignes'];
        $total = $resultat['total'];
        $panierNettoye = $resultat['panierNettoye'];

        if ($lignesPanier === []) {
            $session->delete('Panier');
            $this->Flash->error("Aucun plat de votre panier n'est disponible aujourd'hui.");

            return $this->redirect(['controller' => 'Plats', 'action' => 'index']);
        }

        if (count($panierNettoye) !== count($panier)) {
            $session->write('Panier', $panierNettoye);
            $this->Flash->info('Votre panier a été mis à jour selon la disponibilité du jour.');
        }

        /** @var \App\Model\Table\CommandesTable $commandesTable */
        $commandesTable = $this->Commandes;
        $dansCreneau = $commandesTable->estDansCreneau();
        $commande = $commandesTable->newEmptyEntity();

        if ($this->request->is('post')) {
            if (!$dansCreneau) {
                $this->Flash->error(
                    'Les commandes sont fermées actuellement. Créneaux ouverts : 9h à 11h et 16h à 19h.',
                );
            } else {
                $commande = $commandesTable->patchEntity($commande, $this->request->getData());
                if (!$commande->hasErrors()) {
                    try {
                        $saved = $commandesTable->creerDepuisPanier(
                            $commande,
                            $panierNettoye,
                            $this->request->clientIp(),
                        );
                        if ($saved !== false) {
                            $session->delete('Panier');
                            $session->write('DerniereCommandeId', $saved->id);
                            $this->Flash->success('Votre commande a bien été transmise à M. Payet !');

                            return $this->redirect(['action' => 'confirmation', $saved->id]);
                        }
                        $this->Flash->error("Impossible d'enregistrer votre commande pour le moment.");
                    } catch (RuntimeException $e) {
                        $this->Flash->error($e->getMessage());
                    }
                } else {
                    $this->Flash->error('Merci de vérifier les informations saisies ci-dessous.');
                }
            }
        }

        $this->set(compact('commande', 'lignesPanier', 'total', 'dansCreneau'));

        return null;
    }

    /**
     * Affiche l'écran de confirmation d'une commande tout juste passée (écran 5).
     *
     * @param string|null $id Identifiant de la commande.
     * @return \Cake\Http\Response|null
     */
    public function confirmation(?string $id = null): ?Response
    {
        $session = $this->request->getSession();
        $autorisee = $id !== null
            && ctype_digit($id)
            && (int)$session->read('DerniereCommandeId') === (int)$id;

        if (!$autorisee) {
            $this->Flash->error('Confirmation de commande introuvable.');

            return $this->redirect(['controller' => 'Plats', 'action' => 'index']);
        }

        $commande = $this->Commandes->get((int)$id, contain: ['LignesCommande.Plats']);
        $this->set(compact('commande'));

        return null;
    }
}
