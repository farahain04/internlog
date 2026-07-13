<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddProfilePictureAndLogAttachment extends AbstractMigration
{
    public function change(): void
    {
        $users = $this->table('users');
        if (!$users->hasColumn('profile_picture')) {
            $users->addColumn('profile_picture', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
                'after' => 'email',
            ]);
        }
        $users->update();

        $dailyLogs = $this->table('daily_logs');
        if (!$dailyLogs->hasColumn('attachment_path')) {
            $dailyLogs->addColumn('attachment_path', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
                'after' => 'activity_details',
            ]);
        }
        $dailyLogs->update();
    }
}
