<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\TestSuite\Fixture\TestFixture;

/**
 * Fixture de test pour la table users.
 */
class UsersFixture extends TestFixture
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
                'email' => 'payet@leptitpayet.re',
                'password' => (new DefaultPasswordHasher())->hash('Payet2026!'),
                'created' => $now,
                'modified' => $now,
            ],
        ];

        parent::init();
    }
}
