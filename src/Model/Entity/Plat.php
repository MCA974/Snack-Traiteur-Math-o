<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Entité Plat représentant une fiche repas du snack.
 *
 * @property int $id
 * @property string $nom
 * @property string|null $description
 * @property string $prix
 * @property array<string>|null $allergenes
 * @property string|null $photo
 * @property string|null $photo_mime
 * @property string|null $photo_data
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\CarteDuJour[] $carte_du_jour
 */
class Plat extends Entity
{
    /**
     * Champs modifiables en assignation de masse.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'nom' => true,
        'description' => true,
        'prix' => true,
        'allergenes' => true,
        'photo' => true,
        'photo_mime' => false,
        'photo_data' => false,
        'created' => false,
        'modified' => false,
    ];

    /**
     * Masque le contenu binaire encodé lors de la sérialisation de l'entité.
     *
     * @var array<string>
     */
    protected array $_hidden = [
        'photo_data',
    ];
}
