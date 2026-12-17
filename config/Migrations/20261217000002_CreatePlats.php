<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Création de la table des fiches repas (plats).
 */
class CreatePlats extends BaseMigration
{
    /**
     * Change Method.
     *
     * @return void
     */
    public function change(): void
    {
        $this->table('plats')
            ->addColumn('nom', 'string', [
                'limit' => 150,
                'null' => false,
            ])
            ->addColumn('description', 'text', [
                'default' => null,
                'null' => true,
            ])
            ->addColumn('prix', 'decimal', [
                'precision' => 10,
                'scale' => 2,
                'null' => false,
            ])
            ->addColumn('allergenes', 'json', [
                'default' => null,
                'null' => true,
            ])
            ->addColumn('photo', 'string', [
                'limit' => 255,
                'default' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'null' => false,
            ])
            ->create();
    }
}
