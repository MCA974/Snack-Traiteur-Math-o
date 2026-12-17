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
        'app.Users',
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
        $this->assertResponseContains('Commandes ouvertes à toute heure');
        $this->assertResponseContains('Rougail saucisses &amp; riz');
        $this->assertResponseContains('Cari poulet &amp; grains');
        $this->assertResponseContains('Boucané pomme de terre');
        $this->assertResponseContains('3 plats disponibles');
        $this->assertResponseContains('Allergènes présents :');
        $this->assertResponseContains('Aucun allergène déclaré');

        $body = (string)$this->_response?->getBody();
        $this->assertLessThan(
            strpos($body, '+ Ajouter'),
            strpos($body, 'Allergènes présents :'),
        );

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

    /**
     * Vérifie que la création et modification de fiches repas exigent la connexion gérant (US9).
     *
     * @return void
     */
    public function testAjoutEtModificationExigentConnexion(): void
    {
        $this->get('/gestion/plats/ajouter');
        $this->assertRedirectContains('/gestion/connexion');

        $this->get('/gestion/plats/modifier/1');
        $this->assertRedirectContains('/gestion/connexion');
    }

    /**
     * Vérifie la création d'une fiche repas avec prix, description et allergènes (critère US13).
     *
     * @return void
     */
    public function testGerantCreeFicheRepas(): void
    {
        $this->session(['Auth' => ['id' => 1, 'email' => 'payet@leptitpayet.re']]);
        $this->enableCsrfToken();

        $this->post('/gestion/plats/ajouter', [
            'nom' => 'Shop suey poulet',
            'prix' => '12.00',
            'description' => 'Sauté de légumes croquants et poulet.',
            'allergenes' => ['Soja', 'Gluten'],
        ]);

        $this->assertRedirect(['controller' => 'CarteDuJour', 'action' => 'index']);

        $plat = $this->getTableLocator()->get('Plats')
            ->find()
            ->where(['nom' => 'Shop suey poulet'])
            ->firstOrFail();

        $this->assertSame(12.0, (float)$plat->prix);
        $this->assertSame(['Soja', 'Gluten'], $plat->allergenes);
    }

    /**
     * Vérifie que la modification du prix met à jour l'affichage client (critère US13).
     *
     * @return void
     */
    public function testGerantModifiePrixEtAllergenes(): void
    {
        $this->session(['Auth' => ['id' => 1, 'email' => 'payet@leptitpayet.re']]);
        $this->enableCsrfToken();

        $this->post('/gestion/plats/modifier/1', [
            'nom' => 'Rougail saucisses & riz',
            'prix' => '12,50',
            'description' => 'Recette traditionnelle.',
            'allergenes' => ['Gluten'],
        ]);

        $this->assertRedirect(['controller' => 'CarteDuJour', 'action' => 'index']);

        $this->get('/plats/view/1');
        $this->assertResponseOk();
        $this->assertResponseContains('12,50 €');
        $this->assertResponseContains('Recette traditionnelle.');
    }
}
