<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\Database\Schema\TableSchemaInterface;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Table Plats gérant les fiches repas du snack.
 *
 * @method \App\Model\Entity\Plat newEmptyEntity()
 * @method \App\Model\Entity\Plat newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Plat get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 */
class PlatsTable extends Table
{
    /**
     * Liste des allergènes disponibles dans le formulaire de fiche repas (écran 9).
     *
     * @var array<string>
     */
    public const ALLERGENES_DISPONIBLES = [
        'Gluten',
        'Lait',
        'Œufs',
        'Céleri',
        'Arachides',
        'Moutarde',
        'Crustacés',
        'Poissons',
        'Soja',
        'Fruits à coque',
        'Graines de sésame',
        'Sulfites',
        'Lupin',
        'Mollusques',
    ];

    /**
     * Colonnes légères d'un plat (exclut photo_data pour les listes).
     *
     * @var array<string>
     */
    public const LIST_FIELDS = [
        'Plats.id',
        'Plats.nom',
        'Plats.description',
        'Plats.prix',
        'Plats.allergenes',
        'Plats.photo',
        'Plats.photo_mime',
        'Plats.created',
        'Plats.modified',
    ];

    /**
     * Initialise la table, les comportements et les associations.
     *
     * @param array<string, mixed> $config Configuration de la table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('plats');
        $this->setDisplayField('nom');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('CarteDuJour', [
            'foreignKey' => 'plat_id',
        ]);
    }

    /**
     * Force le type JSON sur la colonne allergenes (compatible PostgreSQL et SQLite).
     *
     * @return \Cake\Database\Schema\TableSchemaInterface
     */
    public function getSchema(): TableSchemaInterface
    {
        $schema = parent::getSchema();
        $schema->setColumnType('allergenes', 'json');

        return $schema;
    }

    /**
     * Règles de validation par défaut d'un plat.
     *
     * @param \Cake\Validation\Validator $validator Validateur CakePHP.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('nom')
            ->maxLength('nom', 150, 'Le nom du plat ne peut pas dépasser 150 caractères.')
            ->requirePresence('nom', 'create', 'Le nom du plat est obligatoire.')
            ->notEmptyString('nom', 'Le nom du plat est obligatoire.');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->decimal('prix', null, 'Veuillez saisir un prix valide (ex. 11.50).')
            ->greaterThan('prix', 0, 'Le prix doit être supérieur à 0 €.')
            ->requirePresence('prix', 'create', 'Le prix du plat est obligatoire.')
            ->notEmptyString('prix', 'Le prix du plat est obligatoire.');

        $validator
            ->allowEmptyArray('allergenes');

        $validator
            ->scalar('photo')
            ->maxLength('photo', 255)
            ->allowEmptyString('photo');

        return $validator;
    }
}
