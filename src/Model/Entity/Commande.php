<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Entité Commande représentant une commande passée par un client.
 *
 * @property int $id
 * @property int $numero
 * @property string $nom
 * @property string $prenom
 * @property string $telephone
 * @property string $total
 * @property string $etat
 * @property string|null $adresse_ip
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\LignesCommande[] $lignes_commande
 */
class Commande extends Entity
{
    public const ETAT_EN_ATTENTE = 'en_attente';

    public const ETAT_VALIDEE = 'validee';

    public const ETAT_REFUSEE = 'refusee';

    /**
     * Champs modifiables par soumission de formulaire client.
     * Les champs serveur (numero, total, etat, adresse_ip) sont protégés.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'nom' => true,
        'prenom' => true,
        'telephone' => true,
        'numero' => false,
        'total' => false,
        'etat' => false,
        'adresse_ip' => false,
        'created' => false,
        'modified' => false,
        'lignes_commande' => false,
    ];
}
