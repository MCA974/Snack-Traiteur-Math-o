<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Création de la table des lignes détaillant chaque commande.
 */
class CreateLignesCommande extends BaseMigration
{
    /**
     * Change Method.
     *
     * @return void
     */
    public function change(): void
    {
        $this->table('lignes_commande')
            ->addColumn('commande_id', 'integer', [
                'null' => false,
            ])
            ->addColumn('plat_id', 'integer', [
                'null' => false,
            ])
            ->addColumn('quantite', 'integer', [
                'null' => false,
            ])
            ->addColumn('prix_unitaire', 'decimal', [
                'precision' => 10,
                'scale' => 2,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'null' => false,
            ])
            ->addIndex(['commande_id'], [
                'name' => 'idx_lignes_commande_commande',
            ])
            ->addIndex(['plat_id'], [
                'name' => 'idx_lignes_commande_plat',
            ])
            ->addForeignKey('commande_id', 'commandes', 'id', [
                'delete' => 'CASCADE',
                'update' => 'NO_ACTION',
                'constraint' => 'fk_lignes_commande_commande',
            ])
            ->addForeignKey('plat_id', 'plats', 'id', [
                'delete' => 'RESTRICT',
                'update' => 'NO_ACTION',
                'constraint' => 'fk_lignes_commande_plat',
            ])
            ->create();
    }
}
