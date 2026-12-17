<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Model\Entity\Commande;
use Cake\Chronos\Chronos;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * Tests d'intégration de CommandesController (US4, US7, US8).
 */
class CommandesControllerTest extends TestCase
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
        'app.Commandes',
        'app.LignesCommande',
    ];

    /**
     * Sauvegarde de l'horloge de test avant chaque test.
     *
     * @var \Cake\Chronos\Chronos|null
     */
    private ?Chronos $previousTestNow = null;

    /**
     * @inheritDoc
     */
    public function setUp(): void
    {
        parent::setUp();
        $this->previousTestNow = Chronos::getTestNow();
    }

    /**
     * @inheritDoc
     */
    public function tearDown(): void
    {
        Chronos::setTestNow($this->previousTestNow);
        parent::tearDown();
    }

    /**
     * Vérifie que l'accès à /commandes/passer avec panier vide redirige vers la carte.
     *
     * @return void
     */
    public function testRedirigeSiPanierVide(): void
    {
        $this->get('/commandes/passer');
        $this->assertRedirect(['controller' => 'Plats', 'action' => 'index']);
    }

    /**
     * Vérifie l'affichage du formulaire et de la mention RGPD (US7).
     *
     * @return void
     */
    public function testAfficheFormulaireEtMentionRgpd(): void
    {
        Chronos::setTestNow(Chronos::now('Indian/Reunion')->setTime(10, 0, 0));
        $this->session(['Panier' => [1 => 2]]);

        $this->get('/commandes/passer');

        $this->assertResponseOk();
        $this->assertResponseContains('Vos coordonnées');
        $this->assertResponseContains('Vos coordonnées servent uniquement');
        $this->assertResponseContains('23,00 €');
    }

    /**
     * Vérifie le refus si le téléphone est manquant (critère US7).
     *
     * @return void
     */
    public function testRefusSiTelephoneManquant(): void
    {
        Chronos::setTestNow(Chronos::now('Indian/Reunion')->setTime(10, 0, 0));
        $this->session(['Panier' => [1 => 1]]);
        $this->enableCsrfToken();

        $this->post('/commandes/passer', [
            'nom' => 'Martin',
            'prenom' => 'Camille',
            'telephone' => '',
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains('Veuillez renseigner votre numéro de téléphone.');
        $this->assertSame(1, $this->getTableLocator()->get('Commandes')->find()->count());
    }

    /**
     * Vérifie le refus d'une commande à 14h hors créneau (critère US4).
     *
     * @return void
     */
    public function testRefusCommandeHorsCreneau14h(): void
    {
        Chronos::setTestNow(Chronos::now('Indian/Reunion')->setTime(14, 0, 0));
        $this->session(['Panier' => [1 => 1]]);
        $this->enableCsrfToken();

        $this->post('/commandes/passer', [
            'nom' => 'Martin',
            'prenom' => 'Camille',
            'telephone' => '0692 12 34 56',
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains('9h à 11h et 16h à 19h');
        $this->assertSame(1, $this->getTableLocator()->get('Commandes')->find()->count());
    }

    /**
     * Vérifie l'enregistrement d'une commande à 10h et la protection des champs serveur (US4, US8).
     *
     * @return void
     */
    public function testCommandeCompleteAcceptee10h(): void
    {
        Chronos::setTestNow(Chronos::now('Indian/Reunion')->setTime(10, 0, 0));
        $this->session(['Panier' => [1 => 2]]);
        $this->enableCsrfToken();

        $this->post('/commandes/passer', [
            'nom' => 'Martin',
            'prenom' => 'Camille',
            'telephone' => '0692 12 34 56',
            'total' => '0.01',
            'etat' => Commande::ETAT_VALIDEE,
            'numero' => 999,
        ]);

        $commandesTable = $this->getTableLocator()->get('Commandes');
        $this->assertSame(2, $commandesTable->find()->count());

        $nouvelleCommande = $commandesTable->find()
            ->contain(['LignesCommande'])
            ->orderBy(['Commandes.id' => 'DESC'])
            ->firstOrFail();

        $this->assertSame(2, $nouvelleCommande->numero);
        $this->assertSame(23.0, (float)$nouvelleCommande->total);
        $this->assertSame(Commande::ETAT_EN_ATTENTE, $nouvelleCommande->etat);
        $this->assertCount(1, $nouvelleCommande->lignes_commande);
        $this->assertSame(2, $nouvelleCommande->lignes_commande[0]->quantite);

        $this->assertRedirect(['controller' => 'Commandes', 'action' => 'confirmation', $nouvelleCommande->id]);
        $this->assertSession(null, 'Panier');
        $this->assertSession($nouvelleCommande->id, 'DerniereCommandeId');

        $this->session(['DerniereCommandeId' => $nouvelleCommande->id]);
        $this->get('/commandes/confirmation/' . $nouvelleCommande->id);
        $this->assertResponseOk();
        $this->assertResponseContains('Merci Camille !');
        $this->assertResponseContains('N° 2');
        $this->assertResponseContains('23,00 €');
    }

    /**
     * Vérifie qu'un autre visiteur ne peut pas consulter la confirmation d'une autre commande (RGPD).
     *
     * @return void
     */
    public function testConfirmationInterditeSansSession(): void
    {
        $this->get('/commandes/confirmation/1');
        $this->assertRedirect(['controller' => 'Plats', 'action' => 'index']);
    }

    /**
     * Vérifie que la liste des commandes du jour exige une connexion gérant (US9, US10).
     *
     * @return void
     */
    public function testListeCommandesExigeConnexionGerant(): void
    {
        $this->get('/gestion/commandes');
        $this->assertRedirectContains('/gestion/connexion');

        $this->enableCsrfToken();
        $this->post('/gestion/commandes/valider/1');
        $this->assertRedirectContains('/gestion/connexion');
    }

    /**
     * Vérifie que M. Payet connecté voit les commandes du jour avec tous les détails (critère US10).
     *
     * @return void
     */
    public function testGerantConnecteVoitCommandesDuJour(): void
    {
        $this->session(['Auth' => ['id' => 1, 'email' => 'payet@leptitpayet.re']]);
        $this->get('/gestion/commandes');

        $this->assertResponseOk();
        $this->assertResponseContains('Commandes du jour');
        $this->assertResponseContains('Jean Dupont');
        $this->assertResponseContains('0692 00 00 01');
        $this->assertResponseContains('Rougail saucisses &amp; riz');
        $this->assertResponseContains('11,50 €');
        $this->assertResponseContains('En attente');
    }

    /**
     * Vérifie la validation d'une commande en attente par M. Payet (critère US11).
     *
     * @return void
     */
    public function testGerantValideCommande(): void
    {
        $this->session(['Auth' => ['id' => 1, 'email' => 'payet@leptitpayet.re']]);
        $this->enableCsrfToken();

        $this->post('/gestion/commandes/valider/1');
        $this->assertRedirect(['controller' => 'Commandes', 'action' => 'index']);

        $commande = $this->getTableLocator()->get('Commandes')->get(1);
        $this->assertSame(Commande::ETAT_VALIDEE, $commande->etat);

        $this->session(['Auth' => ['id' => 1, 'email' => 'payet@leptitpayet.re']]);
        $this->get('/gestion/commandes');
        $this->assertResponseOk();
        $this->assertResponseContains('Validée');
    }
}
