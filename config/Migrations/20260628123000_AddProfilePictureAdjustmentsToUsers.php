<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddProfilePictureAdjustmentsToUsers extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('users');
        if (!$table->hasColumn('profile_picture_zoom')) {
            $table->addColumn('profile_picture_zoom', 'decimal', [
                'default' => 1.00,
                'null' => true,
                'precision' => 4,
                'scale' => 2,
                'after' => 'profile_picture',
            ]);
        }
        if (!$table->hasColumn('profile_picture_x')) {
            $table->addColumn('profile_picture_x', 'integer', [
                'default' => 50,
                'null' => true,
                'after' => 'profile_picture_zoom',
            ]);
        }
        if (!$table->hasColumn('profile_picture_y')) {
            $table->addColumn('profile_picture_y', 'integer', [
                'default' => 35,
                'null' => true,
                'after' => 'profile_picture_x',
            ]);
        }
        $table->update();
    }
}
