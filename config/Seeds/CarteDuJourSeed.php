<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * Seed d'exemple pour la carte du jour (trois plats au menu aujourd'hui).
 */
class CarteDuJourSeed extends BaseSeed
{
    /**
     * Dépendances de seed à exécuter avant celui-ci.
     *
     * @return array<string>
     */
    public function getDependencies(): array
    {
        return ['PlatsSeed'];
    }

    /**
     * Run Method.
     *
     * @return void
     */
    public function run(): void
    {
        $nowDateTime = new DateTimeImmutable('now', new DateTimeZone('Indian/Reunion'));
        $today = $nowDateTime->format('Y-m-d');
        $now = $nowDateTime->format('Y-m-d H:i:s');

        $existing = $this->fetchRow(sprintf("SELECT id FROM carte_du_jour WHERE date_carte = '%s' LIMIT 1", $today));
        if ($existing) {
            return;
        }

        $plats = $this->fetchAll('SELECT id, nom FROM plats ORDER BY id ASC LIMIT 3');
        if (!$plats) {
            return;
        }

        $data = [];
        foreach ($plats as $plat) {
            $data[] = [
                'date_carte' => $today,
                'plat_id' => (int)$plat['id'],
                'au_menu' => true,
                'epuise' => false,
                'created' => $now,
                'modified' => $now,
            ];
        }

        $this->table('carte_du_jour')->insert($data)->save();
    }
}
