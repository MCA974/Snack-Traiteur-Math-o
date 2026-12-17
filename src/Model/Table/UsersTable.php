<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Table Users gérant les comptes d'accès à l'espace de gestion (US9).
 *
 * @method \App\Model\Entity\User newEmptyEntity()
 * @method \App\Model\Entity\User newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\User get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 */
class UsersTable extends Table
{
    /**
     * Initialise la table et les comportements.
     *
     * @param array<string, mixed> $config Configuration de la table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('users');
        $this->setDisplayField('email');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
    }

    /**
     * Règles de validation d'un utilisateur.
     *
     * @param \Cake\Validation\Validator $validator Validateur CakePHP.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->email('email', false, 'Veuillez saisir une adresse e-mail valide.')
            ->maxLength('email', 255)
            ->requirePresence('email', 'create')
            ->notEmptyString('email', "L'adresse e-mail est obligatoire.");

        $validator
            ->scalar('password')
            ->maxLength('password', 255)
            ->requirePresence('password', 'create')
            ->notEmptyString('password', 'Le mot de passe est obligatoire.');

        return $validator;
    }

    /**
     * Garantit l'unicité de l'adresse e-mail.
     *
     * @param \Cake\ORM\RulesChecker $rules Vérificateur de règles.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['email'], 'Cette adresse e-mail est déjà utilisée.'));

        return $rules;
    }
}
