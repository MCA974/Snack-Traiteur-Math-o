<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * Fixture de test pour la table plats.
 */
class PlatsFixture extends TestFixture
{
    /**
     * Initialisation des données de test.
     *
     * @return void
     */
    public function init(): void
    {
        $now = '2026-12-17 09:00:00';
        $this->records = [
            [
                'nom' => 'Rougail saucisses & riz',
                'description' => 'Saucisses fumées mijotées.',
                'prix' => '11.50',
                'allergenes' => json_encode(['Gluten', 'Céleri'], JSON_UNESCAPED_UNICODE),
                'photo' => null,
                'created' => $now,
                'modified' => $now,
            ],
            [
                'nom' => 'Cari poulet & grains',
                'description' => 'Poulet mijoté au curcuma.',
                'prix' => '11.00',
                'allergenes' => json_encode([], JSON_UNESCAPED_UNICODE),
                'photo' => null,
                'created' => $now,
                'modified' => $now,
            ],
            [
                'nom' => 'Boucané pomme de terre',
                'description' => 'Poitrine fumée aux pommes de terre.',
                'prix' => '10.50',
                'allergenes' => json_encode([], JSON_UNESCAPED_UNICODE),
                'photo' => null,
                'created' => $now,
                'modified' => $now,
            ],
            [
                'nom' => 'Cabri massalé & riz',
                'description' => 'Cabri mijoté au massalé.',
                'prix' => '13.00',
                'allergenes' => json_encode(['Moutarde'], JSON_UNESCAPED_UNICODE),
                'photo' => null,
                'created' => $now,
                'modified' => $now,
            ],
        ];

        parent::init();
    }
}
