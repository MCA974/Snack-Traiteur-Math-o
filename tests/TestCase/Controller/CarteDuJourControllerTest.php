<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * Tests d'intégration de CarteDuJourController (US14 : choisir la carte du jour).
 */
class CarteDuJourControllerTest extends TestCase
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
        'app.CarteDuJour',
    ];

    /**
     * Vérifie que les routes de gestion de la carte exigent une connexion gérant (US9).
     *
     * @return void
     */
    public function testGestionCarteExigeConnexionGerant(): void
    {
        $this->get('/gestion/carte');
        $this->assertRedirectContains('/gestion/connexion');

        $this->enableCsrfToken();
        $this->post('/gestion/carte/basculer/4');
        $this->assertRedirectContains('/gestion/connexion');

        $this->enableCsrfToken();
        $this->post('/gestion/carte/epuiser/1');
        $this->assertRedirectContains('/gestion/connexion');
    }

    /**
     * Vérifie l'affichage des fiches repas et de leur statut du jour (US14).
     *
     * @return void
     */
    public function testAfficheFichesRepasPourGerant(): void
    {
        $this->session(['Auth' => ['id' => 1, 'email' => 'payet@leptitpayet.re']]);
        $this->get('/gestion/carte');

        $this->assertResponseOk();
        $this->assertResponseContains('Fiches repas');
        $this->assertResponseContains('Rougail saucisses &amp; riz');
        $this->assertResponseContains('Cabri massalé &amp; riz');
    }

    /**
     * Vérifie qu'activer un plat le fait apparaître immédiatement sur la carte client (critère US14).
     *
     * @return void
     */
    public function testBasculerAjouteEtRetirePlatDeLaCarteDuJour(): void
    {
        $this->get('/');
        $this->assertResponseNotContains('Cabri massalé');

        $this->session(['Auth' => ['id' => 1, 'email' => 'payet@leptitpayet.re']]);
        $this->enableCsrfToken();
        $this->post('/gestion/carte/basculer/4');
        $this->assertRedirect(['controller' => 'CarteDuJour', 'action' => 'index']);

        $this->get('/');
        $this->assertResponseOk();
        $this->assertResponseContains('Cabri massalé &amp; riz');

        $this->session(['Auth' => ['id' => 1, 'email' => 'payet@leptitpayet.re']]);
        $this->enableCsrfToken();
        $this->post('/gestion/carte/basculer/4');
        $this->assertRedirect(['controller' => 'CarteDuJour', 'action' => 'index']);

        $this->get('/');
        $this->assertResponseNotContains('Cabri massalé');
    }

    /**
     * Vérifie que M. Payet peut marquer un plat épuisé et que le client ne peut plus le commander (US6, US15).
     *
     * @return void
     */
    public function testMarquerPlatEpuiseBloqueAjoutPanier(): void
    {
        $this->session(['Auth' => ['id' => 1, 'email' => 'payet@leptitpayet.re']]);
        $this->enableCsrfToken();
        $this->post('/gestion/carte/epuiser/1');
        $this->assertRedirect(['controller' => 'CarteDuJour', 'action' => 'index']);

        $this->get('/');
        $this->assertResponseOk();
        $this->assertResponseContains('payet-card-soldout');
        $this->assertResponseContains('Épuisé');
        $this->assertResponseContains('2 plats disponibles');

        $this->get('/plats/view/1');
        $this->assertResponseOk();
        $this->assertResponseContains("Épuisé — indisponible aujourd'hui");

        $this->enableCsrfToken();
        $this->post('/panier/ajouter/1');
        $this->assertRedirect(['controller' => 'Plats', 'action' => 'index']);
        $this->assertSession(null, 'Panier');
    }
}
