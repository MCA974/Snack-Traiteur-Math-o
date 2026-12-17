<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Création de la table des utilisateurs (compte gérant de M. Payet).
 */
class CreateUsers extends BaseMigration
{
    /**
     * Change Method.
     *
     * @return void
     */
    public function change(): void
    {
        $this->table('users')
            ->addColumn('email', 'string', [
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('password', 'string', [
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'null' => false,
            ])
            ->addIndex(['email'], [
                'unique' => true,
                'name' => 'uq_users_email',
            ])
            ->create();
    }
}
