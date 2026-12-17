<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Entité CarteDuJour représentant la présence d'un plat à la carte d'une journée.
 *
 * @property int $id
 * @property \Cake\I18n\Date $date_carte
 * @property int $plat_id
 * @property bool $au_menu
 * @property bool $epuise
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Plat $plat
 */
class CarteDuJour extends Entity
{
    /**
     * Champs modifiables en assignation de masse.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'date_carte' => true,
        'plat_id' => true,
        'au_menu' => true,
        'epuise' => true,
        'created' => false,
        'modified' => false,
        'plat' => false,
    ];
}
