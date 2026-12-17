<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * Seed du compte gérant de test pour M. Payet.
 */
class UsersSeed extends BaseSeed
{
    /**
     * Run Method.
     *
     * @return void
     */
    public function run(): void
    {
        $existing = $this->fetchRow("SELECT id FROM users WHERE email = 'payet@leptitpayet.re'");
        if ($existing) {
            return;
        }

        $now = (new DateTimeImmutable('now', new DateTimeZone('Indian/Reunion')))->format('Y-m-d H:i:s');
        $algo = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_DEFAULT;

        $data = [
            [
                'email' => 'payet@leptitpayet.re',
                'password' => password_hash('Payet2026!', $algo),
                'created' => $now,
                'modified' => $now,
            ],
        ];

        $this->table('users')->insert($data)->save();
    }
}
