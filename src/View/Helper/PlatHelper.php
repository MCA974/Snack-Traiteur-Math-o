<?php
declare(strict_types=1);

namespace App\View\Helper;

use App\Model\Entity\Plat;
use Cake\View\Helper;

/**
 * Helper fournissant l'URL d'affichage de la photo d'un plat (base de données ou image par défaut).
 */
class PlatHelper extends Helper
{
    /**
     * Retourne la source d'image prête pour HtmlHelper::image().
     *
     * @param \App\Model\Entity\Plat $plat Entité plat.
     * @return array<string|int, mixed>|string
     */
    public function imageSource(Plat $plat): array|string
    {
        if ($plat->id === null) {
            return 'plat-defaut.svg';
        }

        $enBase = !empty($plat->photo_mime);
        $surDisque = !empty($plat->photo)
            && is_file(WWW_ROOT . 'img' . DS . 'plats' . DS . basename($plat->photo));

        if (!$enBase && !$surDisque) {
            return 'plat-defaut.svg';
        }

        $version = $plat->modified !== null ? $plat->modified->getTimestamp() : 1;

        return [
            'controller' => 'Plats',
            'action' => 'photo',
            $plat->id,
            '?' => ['v' => $version],
        ];
    }
}
