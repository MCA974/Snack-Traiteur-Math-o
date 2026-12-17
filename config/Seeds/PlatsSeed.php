<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * Seed de quelques plats d'exemple issus de la maquette.
 */
class PlatsSeed extends BaseSeed
{
    /**
     * Run Method.
     *
     * @return void
     */
    public function run(): void
    {
        $existing = $this->fetchRow('SELECT id FROM plats LIMIT 1');
        if ($existing) {
            return;
        }

        $now = (new DateTimeImmutable('now', new DateTimeZone('Indian/Reunion')))->format('Y-m-d H:i:s');

        $data = [
            [
                'nom' => 'Rougail saucisses & riz',
                'description' => 'Saucisses fumées mijotées aux tomates, oignons, ail, gingembre et curcuma, servies avec riz blanc et grains créoles.',
                'prix' => '11.50',
                'allergenes' => json_encode(['Gluten', 'Céleri'], JSON_UNESCAPED_UNICODE),
                'photo' => null,
                'created' => $now,
                'modified' => $now,
            ],
            [
                'nom' => 'Cari poulet & grains',
                'description' => 'Poulet fermier mijoté au curcuma, thym et tomates, accompagné de riz parfumé et grains du jour.',
                'prix' => '11.00',
                'allergenes' => json_encode([], JSON_UNESCAPED_UNICODE),
                'photo' => null,
                'created' => $now,
                'modified' => $now,
            ],
            [
                'nom' => 'Boucané pomme de terre',
                'description' => 'Poitrine fumée cuisinée aux pommes de terre fondantes, oignons et épices créoles, servie avec riz et grains.',
                'prix' => '10.50',
                'allergenes' => json_encode([], JSON_UNESCAPED_UNICODE),
                'photo' => null,
                'created' => $now,
                'modified' => $now,
            ],
            [
                'nom' => 'Cabri massalé & riz',
                'description' => 'Cabri mijoté longuement au massalé réunionnais et feuilles de caloupilé, accompagné de riz blanc et grains.',
                'prix' => '13.00',
                'allergenes' => json_encode(['Moutarde'], JSON_UNESCAPED_UNICODE),
                'photo' => null,
                'created' => $now,
                'modified' => $now,
            ],
        ];

        $this->table('plats')->insert($data)->save();
    }
}
