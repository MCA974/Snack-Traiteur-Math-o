<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Création de la table associant les plats à la carte d'une journée donnée.
 */
class CreateCarteDuJour extends BaseMigration
{
    /**
     * Change Method.
     *
     * @return void
     */
    public function change(): void
    {
        $this->table('carte_du_jour')
            ->addColumn('date_carte', 'date', [
                'null' => false,
            ])
            ->addColumn('plat_id', 'integer', [
                'null' => false,
            ])
            ->addColumn('au_menu', 'boolean', [
                'default' => true,
                'null' => false,
            ])
            ->addColumn('epuise', 'boolean', [
                'default' => false,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'null' => false,
            ])
            ->addIndex(['date_carte', 'plat_id'], [
                'unique' => true,
                'name' => 'uq_carte_du_jour_date_plat',
            ])
            ->addIndex(['date_carte', 'au_menu'], [
                'name' => 'idx_carte_du_jour_date_menu',
            ])
            ->addForeignKey('plat_id', 'plats', 'id', [
                'delete' => 'CASCADE',
                'update' => 'NO_ACTION',
                'constraint' => 'fk_carte_du_jour_plat',
            ])
            ->create();
    }
}
