<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use DateTimeImmutable;
use DateTimeZone;

/**
 * Table CarteDuJour gérant la sélection quotidienne des plats proposés.
 *
 * @method \App\Model\Entity\CarteDuJour newEmptyEntity()
 * @method \App\Model\Entity\CarteDuJour newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\CarteDuJour get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 */
class CarteDuJourTable extends Table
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

        $this->setTable('carte_du_jour');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Plats', [
            'foreignKey' => 'plat_id',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * Règles de validation par défaut.
     *
     * @param \Cake\Validation\Validator $validator Validateur CakePHP.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->date('date_carte')
            ->requirePresence('date_carte', 'create')
            ->notEmptyDate('date_carte');

        $validator
            ->integer('plat_id')
            ->notEmptyString('plat_id');

        $validator
            ->boolean('au_menu')
            ->notEmptyString('au_menu');

        $validator
            ->boolean('epuise')
            ->notEmptyString('epuise');

        return $validator;
    }

    /**
     * Règles d'intégrité applicatives (clé étrangère et unicité date + plat).
     *
     * @param \Cake\ORM\RulesChecker $rules Vérificateur de règles.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['plat_id'], 'Plats'), ['errorField' => 'plat_id']);
        $rules->add($rules->isUnique(['date_carte', 'plat_id'], 'Ce plat est déjà présent sur la carte de ce jour.'));

        return $rules;
    }

    /**
     * Finder personnalisé retournant les plats au menu pour une date donnée (aujourd'hui par défaut).
     *
     * @param \Cake\ORM\Query\SelectQuery<\App\Model\Entity\CarteDuJour> $query Requête ORM.
     * @param string|null $date Date au format Y-m-d (fuseau Indian/Reunion par défaut).
     * @return \Cake\ORM\Query\SelectQuery<\App\Model\Entity\CarteDuJour>
     */
    public function findDuJour(SelectQuery $query, ?string $date = null): SelectQuery
    {
        $targetDate = $date ?? (new DateTimeImmutable('now', new DateTimeZone('Indian/Reunion')))->format('Y-m-d');

        return $query
            ->contain([
                'Plats' => fn(SelectQuery $q): SelectQuery => $q->select(PlatsTable::LIST_FIELDS),
            ])
            ->where([
                'CarteDuJour.date_carte' => $targetDate,
                'CarteDuJour.au_menu' => true,
            ])
            ->orderBy([
                'CarteDuJour.epuise' => 'ASC',
                'Plats.nom' => 'ASC',
            ]);
    }

    /**
     * Reconstruit les lignes disponibles du jour et le total à partir d'un panier en session.
     *
     * @param array<int|string, int> $panier Panier brut [plat_id => quantite].
     * @return array{
     *     lignes: array<int, array{plat: \App\Model\Entity\Plat, quantite: int, prixUnitaire: float, sousTotal: float}>,
     *     total: float,
     *     panierNettoye: array<int, int>
     * }
     */
    public function preparerLignesDepuisPanier(array $panier): array
    {
        if ($panier === []) {
            return ['lignes' => [], 'total' => 0.0, 'panierNettoye' => []];
        }

        $platIds = array_map('intval', array_keys($panier));
        $disponibles = $this->find('duJour')
            ->where([
                'CarteDuJour.plat_id IN' => $platIds,
                'CarteDuJour.epuise' => false,
            ])
            ->all();

        $lignes = [];
        $panierNettoye = [];
        $total = 0.0;

        foreach ($disponibles as $ligneCarte) {
            $plat = $ligneCarte->plat;
            $quantite = max(0, (int)($panier[$plat->id] ?? 0));
            if ($quantite <= 0) {
                continue;
            }

            $prixUnitaire = (float)$plat->prix;
            $sousTotal = round($prixUnitaire * $quantite, 2);
            $total = round($total + $sousTotal, 2);
            $panierNettoye[$plat->id] = $quantite;

            $lignes[] = [
                'plat' => $plat,
                'quantite' => $quantite,
                'prixUnitaire' => $prixUnitaire,
                'sousTotal' => $sousTotal,
            ];
        }

        return [
            'lignes' => $lignes,
            'total' => $total,
            'panierNettoye' => $panierNettoye,
        ];
    }
}
