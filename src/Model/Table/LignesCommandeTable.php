<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Table LignesCommande gérant le détail des plats par commande.
 *
 * @method \App\Model\Entity\LignesCommande newEmptyEntity()
 * @method \App\Model\Entity\LignesCommande newEntity(array $data, array $options = [])
 */
class LignesCommandeTable extends Table
{
    /**
     * Initialise la table, les comportements et les associations.
     *
     * @param array<string, mixed> $config Configuration de la table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('lignes_commande');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Commandes', [
            'foreignKey' => 'commande_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Plats', [
            'foreignKey' => 'plat_id',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * Règles de validation d'une ligne de commande.
     *
     * @param \Cake\Validation\Validator $validator Validateur CakePHP.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('plat_id')
            ->requirePresence('plat_id', 'create')
            ->notEmptyString('plat_id');

        $validator
            ->integer('quantite')
            ->greaterThan('quantite', 0, 'La quantité doit être supérieure à zéro.')
            ->requirePresence('quantite', 'create')
            ->notEmptyString('quantite');

        $validator
            ->decimal('prix_unitaire')
            ->greaterThanOrEqual('prix_unitaire', 0)
            ->requirePresence('prix_unitaire', 'create')
            ->notEmptyString('prix_unitaire');

        return $validator;
    }

    /**
     * Règles d'intégrité applicatives vers Commandes et Plats.
     *
     * @param \Cake\ORM\RulesChecker $rules Vérificateur de règles.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['commande_id'], 'Commandes'), ['errorField' => 'commande_id']);
        $rules->add($rules->existsIn(['plat_id'], 'Plats'), ['errorField' => 'plat_id']);

        return $rules;
    }
}
