<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Model\Entity\Commande;
use Cake\Chronos\Chronos;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use DateTimeInterface;
use DateTimeZone;
use RuntimeException;

/**
 * Table Commandes gérant l'enregistrement, les créneaux horaires et la numérotation journalière.
 *
 * @method \App\Model\Entity\Commande newEmptyEntity()
 * @method \App\Model\Entity\Commande newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Commande get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 */
class CommandesTable extends Table
{
    use LocatorAwareTrait;

    /**
     * Initialise la table, les comportements et les associations.
     *
     * @param array<string, mixed> $config Configuration de la table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('commandes');
        $this->setDisplayField('numero');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('LignesCommande', [
            'foreignKey' => 'commande_id',
            'dependent' => true,
        ]);
    }

    /**
     * Règles de validation des coordonnées du client (US7).
     *
     * @param \Cake\Validation\Validator $validator Validateur CakePHP.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('nom')
            ->maxLength('nom', 100, 'Le nom ne peut pas dépasser 100 caractères.')
            ->requirePresence('nom', 'create', 'Veuillez renseigner votre nom.')
            ->notEmptyString('nom', 'Veuillez renseigner votre nom.');

        $validator
            ->scalar('prenom')
            ->maxLength('prenom', 100, 'Le prénom ne peut pas dépasser 100 caractères.')
            ->requirePresence('prenom', 'create', 'Veuillez renseigner votre prénom.')
            ->notEmptyString('prenom', 'Veuillez renseigner votre prénom.');

        $validator
            ->scalar('telephone')
            ->maxLength('telephone', 20, 'Le numéro de téléphone ne peut pas dépasser 20 caractères.')
            ->requirePresence('telephone', 'create', 'Veuillez renseigner votre numéro de téléphone.')
            ->notEmptyString('telephone', 'Veuillez renseigner votre numéro de téléphone.')
            ->add('telephone', 'formatTelephone', [
                'rule' => function (mixed $value): bool {
                    if (!is_string($value)) {
                        return false;
                    }
                    $trimmed = trim($value);
                    if (!preg_match('/^[0-9+\s.\-]{9,20}$/', $trimmed)) {
                        return false;
                    }
                    $digits = preg_replace('/\D+/', '', $trimmed);

                    return is_string($digits) && strlen($digits) >= 9 && strlen($digits) <= 15;
                },
                'message' => 'Veuillez saisir un numéro de téléphone valide (ex. 0692 12 34 56).',
            ]);

        return $validator;
    }

    /**
     * Vérifie côté serveur si l'heure donnée se situe dans les créneaux de commande (9h-11h ou 16h-19h).
     *
     * @param \DateTimeInterface|null $maintenant Date/heure à contrôler (fuseau Indian/Reunion par défaut).
     * @return bool
     */
    public function estDansCreneau(?DateTimeInterface $maintenant = null): bool
    {
        $tz = new DateTimeZone('Indian/Reunion');
        $horodatage = $maintenant !== null
            ? Chronos::instance($maintenant)->setTimezone($tz)
            : Chronos::now($tz);

        $minutes = (int)$horodatage->format('H') * 60 + (int)$horodatage->format('i');

        $matin = $minutes >= 9 * 60 && $minutes <= 11 * 60;
        $apresMidi = $minutes >= 16 * 60 && $minutes <= 19 * 60;

        return $matin || $apresMidi;
    }

    /**
     * Calcule le prochain numéro de commande journalier (repart à 1 chaque jour à La Réunion).
     *
     * @return int
     */
    public function prochainNumeroDuJour(): int
    {
        $debutJour = Chronos::now('Indian/Reunion')->startOfDay();
        $finJour = $debutJour->addDays(1);

        $query = $this->find();
        $resultat = $query
            ->select(['max_numero' => $query->func()->max('Commandes.numero')])
            ->where([
                'Commandes.created >=' => $debutJour,
                'Commandes.created <' => $finJour,
            ])
            ->disableHydration()
            ->first();

        $maxNumero = (int)($resultat['max_numero'] ?? 0);

        return $maxNumero + 1;
    }

    /**
     * Finder retournant les commandes du jour (fuseau Indian/Reunion) avec leurs lignes et plats.
     *
     * @param \Cake\ORM\Query\SelectQuery<\App\Model\Entity\Commande> $query Requête ORM.
     * @return \Cake\ORM\Query\SelectQuery<\App\Model\Entity\Commande>
     */
    public function findDuJour(SelectQuery $query): SelectQuery
    {
        $debutJour = Chronos::now('Indian/Reunion')->startOfDay();
        $finJour = $debutJour->addDays(1);

        return $query
            ->contain(['LignesCommande.Plats'])
            ->where([
                'Commandes.created >=' => $debutJour,
                'Commandes.created <' => $finJour,
            ])
            ->orderBy([
                'Commandes.etat' => 'ASC',
                'Commandes.numero' => 'DESC',
            ]);
    }

    /**
     * Enregistre une commande complète à partir du panier en session dans une transaction ORM.
     *
     * @param \App\Model\Entity\Commande $commande Entité pré-remplie et validée (nom, prénom, téléphone).
     * @param array<int|string, int> $panier Panier en session [plat_id => quantite].
     * @param string|null $adresseIp Adresse IP du client.
     * @return \App\Model\Entity\Commande|false
     */
    public function creerDepuisPanier(Commande $commande, array $panier, ?string $adresseIp): Commande|false
    {
        if (!$this->estDansCreneau()) {
            throw new RuntimeException('Les commandes sont possibles uniquement de 9h à 11h et de 16h à 19h.');
        }

        if ($panier === []) {
            throw new RuntimeException('Le panier est vide.');
        }

        /** @var \App\Model\Table\CarteDuJourTable $carteDuJourTable */
        $carteDuJourTable = $this->getTableLocator()->get('CarteDuJour');
        $resultat = $carteDuJourTable->preparerLignesDepuisPanier($panier);

        if ($resultat['lignes'] === [] || count($resultat['panierNettoye']) !== count($panier)) {
            throw new RuntimeException("Un ou plusieurs plats de votre panier ne sont plus disponibles aujourd'hui.");
        }

        $lignesData = [];
        foreach ($resultat['lignes'] as $ligne) {
            $lignesData[] = [
                'plat_id' => $ligne['plat']->id,
                'quantite' => $ligne['quantite'],
                'prix_unitaire' => number_format($ligne['prixUnitaire'], 2, '.', ''),
            ];
        }
        $total = $resultat['total'];

        return $this->getConnection()->transactional(function () use ($commande, $lignesData, $total, $adresseIp) {
            $commande->numero = $this->prochainNumeroDuJour();
            $commande->total = number_format($total, 2, '.', '');
            $commande->etat = Commande::ETAT_EN_ATTENTE;
            $commande->adresse_ip = $adresseIp;
            $commande->lignes_commande = $this->LignesCommande->newEntities($lignesData, [
                'accessibleFields' => ['prix_unitaire' => true],
            ]);

            return $this->save($commande, ['associated' => ['LignesCommande']]);
        });
    }
}
