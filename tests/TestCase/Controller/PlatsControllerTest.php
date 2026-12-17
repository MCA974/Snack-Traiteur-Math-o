<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * Tests d'intégration de PlatsController (US1 & US2 : accueil et carte du jour).
 */
class PlatsControllerTest extends TestCase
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
     * Vérifie que la racine / affiche uniquement les 3 plats au menu aujourd'hui.
     *
     * @return void
     */
    public function testCarteDuJourAfficheUniquementPlatsDuJour(): void
    {
        $this->get('/');

        $this->assertResponseOk();
        $this->assertResponseContains('Le p&#039;tit Payet');
        $this->assertResponseContains('Commandes : 9h - 11h et 16h - 19h');
        $this->assertResponseContains('Rougail saucisses &amp; riz');
        $this->assertResponseContains('Cari poulet &amp; grains');
        $this->assertResponseContains('Boucané pomme de terre');
        $this->assertResponseContains('3 plats disponibles');

        // Le 4e plat (au_menu = false aujourd'hui / true hier) ne doit pas apparaître
        $this->assertResponseNotContains('Cabri massalé');
    }

    /**
     * Vérifie le message affiché lorsqu'aucun plat n'est au menu aujourd'hui.
     *
     * @return void
     */
    public function testCarteDuJourVideAfficheMessage(): void
    {
        $carteDuJour = $this->getTableLocator()->get('CarteDuJour');
        $carteDuJour->deleteAll(['au_menu' => true]);

        $this->get('/');

        $this->assertResponseOk();
        $this->assertResponseContains('La carte du jour arrive bientôt');
        $this->assertResponseNotContains('Rougail saucisses');
    }

    /**
     * Vérifie que la fiche d'un plat affiche les allergènes, le prix et la description (US3).
     *
     * @return void
     */
    public function testFichePlatAfficheDetailsEtAllergenes(): void
    {
        $this->get('/plats/view/1');

        $this->assertResponseOk();
        $this->assertResponseContains('Rougail saucisses &amp; riz');
        $this->assertResponseContains('11,50 €');
        $this->assertResponseContains('Saucisses fumées mijotées.');
        $this->assertResponseContains('Allergènes présents');
        $this->assertResponseContains('Gluten');
        $this->assertResponseContains('Céleri');
    }

    /**
     * Vérifie l'affichage lorsqu'un plat ne déclare aucun allergène.
     *
     * @return void
     */
    public function testFichePlatSansAllergene(): void
    {
        $this->get('/plats/view/2');

        $this->assertResponseOk();
        $this->assertResponseContains('Cari poulet &amp; grains');
        $this->assertResponseContains('11,00 €');
        $this->assertResponseContains('Aucun allergène déclaré sur cette fiche.');
    }

    /**
     * Vérifie qu'un identifiant inexistant ou invalide renvoie une erreur 404.
     *
     * @return void
     */
    public function testFichePlatInexistantRetourne404(): void
    {
        $this->get('/plats/view/99999');
        $this->assertResponseCode(404);

        $this->get('/plats/view/abc');
        $this->assertResponseCode(404);
    }
}
