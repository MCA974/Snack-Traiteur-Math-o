<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use App\Model\Entity\Commande;
use Cake\TestSuite\Fixture\TestFixture;
use DateTimeImmutable;
use DateTimeZone;

/**
 * Fixture de test pour la table commandes.
 */
class CommandesFixture extends TestFixture
{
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
                'numero' => 1,
                'nom' => 'Dupont',
                'prenom' => 'Jean',
                'telephone' => '0692 00 00 01',
                'total' => '11.50',
                'etat' => Commande::ETAT_EN_ATTENTE,
                'adresse_ip' => '127.0.0.1',
                'created' => $now,
                'modified' => $now,
            ],
        ];

        parent::init();
    }
}
