<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * Tests d'intégration de PanierController (US5 : composer son panier).
 */
class PanierControllerTest extends TestCase
{
    use IntegrationTestTrait;

    /**
     * Fixtures utilisées pour ces tests.
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Plats',
        'app.CarteDuJour',
    ];

    /**
     * Vérifie que le panier vide affiche le message et un état vide propre.
     *
     * @return void
     */
    public function testPanierVide(): void
    {
        $this->get('/panier');

        $this->assertResponseOk();
        $this->assertResponseContains('Votre panier est vide');
        $this->assertResponseContains('0 portion');
    }

    /**
     * Vérifie l'ajout d'une puis deux portions d'un plat en session (critère US5).
     *
     * @return void
     */
    public function testAjouterPortionsEnSession(): void
    {
        $this->enableCsrfToken();
        $this->post('/panier/ajouter/1');
        $this->assertRedirect(['controller' => 'Plats', 'action' => 'index']);
        $this->assertSession([1 => 1], 'Panier');

        $this->session(['Panier' => [1 => 1]]);
        $this->enableCsrfToken();
        $this->post('/panier/ajouter/1', ['redirect' => 'panier']);
        $this->assertRedirect(['controller' => 'Panier', 'action' => 'index']);
        $this->assertSession([1 => 2], 'Panier');
    }

    /**
     * Vérifie le calcul du total pour deux portions d'un plat (critère US5).
     *
     * @return void
     */
    public function testAffichagePanierCalculeTotal(): void
    {
        $this->session(['Panier' => [1 => 2]]);
        $this->get('/panier');

        $this->assertResponseOk();
        $this->assertResponseContains('Rougail saucisses &amp; riz');
        $this->assertResponseContains('23,00 €');
        $this->assertResponseContains('2 portions');
    }

    /**
     * Vérifie l'incrément, le décrément et la suppression à zéro (critère US5).
     *
     * @return void
     */
    public function testModifierQuantitePanier(): void
    {
        $this->session(['Panier' => [1 => 1]]);
        $this->enableCsrfToken();
        $this->post('/panier/modifier/1', ['operation' => 'plus']);
        $this->assertRedirect(['controller' => 'Panier', 'action' => 'index']);
        $this->assertSession([1 => 2], 'Panier');

        $this->session(['Panier' => [1 => 2]]);
        $this->enableCsrfToken();
        $this->post('/panier/modifier/1', ['operation' => 'moins']);
        $this->assertRedirect(['controller' => 'Panier', 'action' => 'index']);
        $this->assertSession([1 => 1], 'Panier');

        $this->session(['Panier' => [1 => 1]]);
        $this->enableCsrfToken();
        $this->post('/panier/modifier/1', ['operation' => 'moins']);
        $this->assertRedirect(['controller' => 'Panier', 'action' => 'index']);
        $this->assertSession([], 'Panier');
    }

    /**
     * Vérifie le retrait explicite d'un plat du panier (critère US5).
     *
     * @return void
     */
    public function testRetirerPlatDuPanier(): void
    {
        $this->session(['Panier' => [1 => 2]]);
        $this->enableCsrfToken();
        $this->post('/panier/retirer/1');

        $this->assertRedirect(['controller' => 'Panier', 'action' => 'index']);
        $this->assertSession([], 'Panier');
    }

    /**
     * Vérifie qu'un plat hors carte du jour ne peut pas être ajouté au panier.
     *
     * @return void
     */
    public function testRefuseAjoutPlatHorsCarte(): void
    {
        $this->enableCsrfToken();
        $this->post('/panier/ajouter/4');

        $this->assertRedirect(['controller' => 'Plats', 'action' => 'index']);
        $this->assertSession(null, 'Panier');
    }

    /**
     * Vérifie que les requêtes POST sans jeton CSRF sont bloquées.
     *
     * @return void
     */
    public function testAjoutSansCsrfEstBloque(): void
    {
        $this->post('/panier/ajouter/1');
        $this->assertResponseCode(403);
    }
}
