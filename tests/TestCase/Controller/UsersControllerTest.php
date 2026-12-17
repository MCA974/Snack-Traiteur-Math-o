<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * Tests d'intégration de UsersController (US9 : authentification gérant).
 */
class UsersControllerTest extends TestCase
{
    use IntegrationTestTrait;

    /**
     * Fixtures utilisées pour ces tests.
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Users',
        'app.Plats',
        'app.Commandes',
        'app.LignesCommande',
    ];

    /**
     * Vérifie qu'un visiteur non connecté est redirigé vers la connexion (critère US9).
     *
     * @return void
     */
    public function testVisiteurNonConnecteEstRedirigeVersConnexion(): void
    {
        $this->get('/gestion');
        $this->assertRedirectContains('/gestion/connexion');
    }

    /**
     * Vérifie l'affichage du formulaire de connexion.
     *
     * @return void
     */
    public function testAfficheFormulaireConnexion(): void
    {
        $this->get('/gestion/connexion');

        $this->assertResponseOk();
        $this->assertResponseContains('Espace gérant');
        $this->assertResponseContains('Se connecter');
    }

    /**
     * Vérifie qu'un mauvais mot de passe refuse l'accès.
     *
     * @return void
     */
    public function testRefuseMauvaisMotDePasse(): void
    {
        $this->enableCsrfToken();
        $this->post('/gestion/connexion', [
            'email' => 'payet@leptitpayet.re',
            'password' => 'MauvaisMotDePasse',
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains('E-mail ou mot de passe incorrect.');
        $this->assertSession(null, 'Auth');
    }

    /**
     * Vérifie la connexion réussie avec les identifiants de M. Payet (critère US9).
     *
     * @return void
     */
    public function testConnexionReussieDonneAccesGestion(): void
    {
        $this->enableCsrfToken();
        $this->post('/gestion/connexion', [
            'email' => 'payet@leptitpayet.re',
            'password' => 'Payet2026!',
        ]);

        $this->assertRedirect(['controller' => 'Commandes', 'action' => 'index']);
        $this->assertSessionHasKey('Auth');

        $this->session(['Auth' => ['id' => 1, 'email' => 'payet@leptitpayet.re']]);
        $this->get('/gestion');
        $this->assertResponseOk();
        $this->assertResponseContains('Commandes du jour');
    }

    /**
     * Vérifie la déconnexion en POST et le rejet d'un GET sur /gestion/deconnexion.
     *
     * @return void
     */
    public function testDeconnexion(): void
    {
        $this->session(['Auth' => ['id' => 1, 'email' => 'payet@leptitpayet.re']]);

        $this->get('/gestion/deconnexion');
        $this->assertResponseCode(405);

        $this->enableCsrfToken();
        $this->post('/gestion/deconnexion');
        $this->assertRedirect(['controller' => 'Users', 'action' => 'login']);
        $this->assertSession(null, 'Auth');
    }
}
