<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Création de la table des commandes passées par les clients.
 */
class CreateCommandes extends BaseMigration
{
    /**
     * Change Method.
     *
     * @return void
     */
    public function change(): void
    {
        $this->table('commandes')
            ->addColumn('numero', 'integer', [
                'null' => false,
            ])
            ->addColumn('nom', 'string', [
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('prenom', 'string', [
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('telephone', 'string', [
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('total', 'decimal', [
                'precision' => 10,
                'scale' => 2,
                'null' => false,
            ])
            ->addColumn('etat', 'string', [
                'limit' => 20,
                'default' => 'en_attente',
                'null' => false,
            ])
            ->addColumn('adresse_ip', 'string', [
                'limit' => 45,
                'default' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'null' => false,
            ])
            ->addIndex(['created'], [
                'name' => 'idx_commandes_created',
            ])
            ->addIndex(['etat'], [
                'name' => 'idx_commandes_etat',
            ])
            ->create();
    }
}
