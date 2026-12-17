<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;
use DateTimeImmutable;
use DateTimeZone;

/**
 * Fixture de test pour la table carte_du_jour.
 */
class CarteDuJourFixture extends TestFixture
{
    /**
     * Nom physique de la table.
     *
     * @var string
     */
    public string $table = 'carte_du_jour';

    /**
     * Initialisation des données de test.
     *
     * @return void
     */
    public function init(): void
    {
        $tz = new DateTimeZone('Indian/Reunion');
        $nowDateTime = new DateTimeImmutable('now', $tz);
        $today = $nowDateTime->format('Y-m-d');
        $yesterday = $nowDateTime->modify('-1 day')->format('Y-m-d');
        $now = $nowDateTime->format('Y-m-d H:i:s');

        $this->records = [
            [
                'date_carte' => $today,
                'plat_id' => 1,
                'au_menu' => true,
                'epuise' => false,
                'created' => $now,
                'modified' => $now,
            ],
            [
                'date_carte' => $today,
                'plat_id' => 2,
                'au_menu' => true,
                'epuise' => false,
                'created' => $now,
                'modified' => $now,
            ],
            [
                'date_carte' => $today,
                'plat_id' => 3,
                'au_menu' => true,
                'epuise' => false,
                'created' => $now,
                'modified' => $now,
            ],
            [
                'date_carte' => $today,
                'plat_id' => 4,
                'au_menu' => false,
                'epuise' => false,
                'created' => $now,
                'modified' => $now,
            ],
            [
                'date_carte' => $yesterday,
                'plat_id' => 4,
                'au_menu' => true,
                'epuise' => false,
                'created' => $now,
                'modified' => $now,
            ],
        ];

        parent::init();
    }
}
