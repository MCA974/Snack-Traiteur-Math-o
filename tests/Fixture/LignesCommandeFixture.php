<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;
use DateTimeImmutable;
use DateTimeZone;

/**
 * Fixture de test pour la table lignes_commande.
 */
class LignesCommandeFixture extends TestFixture
{
    /**
     * Nom physique de la table.
     *
     * @var string
     */
    public string $table = 'lignes_commande';

    /**
     * Initialisation des données de test.
     *
     * @return void
     */
    public function init(): void
    {
        $now = (new DateTimeImmutable('now', new DateTimeZone('Indian/Reunion')))->format('Y-m-d H:i:s');
        $this->records = [
            [
                'commande_id' => 1,
                'plat_id' => 1,
                'quantite' => 1,
                'prix_unitaire' => '11.50',
                'created' => $now,
                'modified' => $now,
            ],
        ];

        parent::init();
    }
}
