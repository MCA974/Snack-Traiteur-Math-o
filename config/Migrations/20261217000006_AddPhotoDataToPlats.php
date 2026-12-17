<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Ajoute le stockage persistant des photos en base de données (type MIME et contenu base64).
 */
class AddPhotoDataToPlats extends BaseMigration
{
    /**
     * Change Method.
     *
     * @return void
     */
    public function change(): void
    {
        $this->table('plats')
            ->addColumn('photo_mime', 'string', [
                'limit' => 50,
                'default' => null,
                'null' => true,
            ])
            ->addColumn('photo_data', 'text', [
                'default' => null,
                'null' => true,
            ])
            ->update();
    }
}
