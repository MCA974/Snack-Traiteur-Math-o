<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Entité LignesCommande représentant un plat et sa quantité dans une commande.
 *
 * @property int $id
 * @property int $commande_id
 * @property int $plat_id
 * @property int $quantite
 * @property string $prix_unitaire
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Commande $commande
 * @property \App\Model\Entity\Plat $plat
 */
class LignesCommande extends Entity
{
    /**
     * Champs modifiables en assignation de masse.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'commande_id' => false,
        'plat_id' => true,
        'quantite' => true,
        'prix_unitaire' => false,
        'created' => false,
        'modified' => false,
        'commande' => false,
        'plat' => false,
    ];
}
