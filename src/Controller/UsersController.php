<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Response;

/**
 * Contrôleur gérant l'authentification et l'accueil de l'espace gérant de M. Payet (US9).
 */
class UsersController extends AppController
{
    /**
     * Autorise uniquement la page de connexion sans authentification (RT2).
     *
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event Événement CakePHP.
     * @return void
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $this->Authentication->allowUnauthenticated(['login']);
    }

    /**
     * Tableau de bord de l'espace gérant (accès protégé).
     *
     * @return void
     */
    public function index(): void
    {
        $identity = $this->Authentication->getIdentity();
        $this->set(compact('identity'));
    }

    /**
     * Affiche et traite la connexion de M. Payet (écran 6 — US9).
     *
     * @return \Cake\Http\Response|null
     */
    public function login(): ?Response
    {
        $this->request->allowMethod(['get', 'post']);

        $result = $this->Authentication->getResult();
        if ($result !== null && $result->isValid()) {
            $redirect = $this->Authentication->getLoginRedirect() ?? [
                'controller' => 'Commandes',
                'action' => 'index',
            ];

            return $this->redirect($redirect);
        }

        if ($this->request->is('post') && $result !== null && !$result->isValid()) {
            $this->Flash->error('E-mail ou mot de passe incorrect.');
        }

        return null;
    }

    /**
     * Déconnecte M. Payet et le renvoie vers la page de connexion.
     *
     * @return \Cake\Http\Response|null
     */
    public function logout(): ?Response
    {
        $this->request->allowMethod(['post']);

        $result = $this->Authentication->getResult();
        if ($result !== null && $result->isValid()) {
            $this->Authentication->logout();
            $this->Flash->info('Vous avez été déconnecté.');
        }

        return $this->redirect(['action' => 'login']);
    }
}
