<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddAssignedAdminIdToUsers extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('users');

        if (!$table->hasColumn('assigned_admin_id')) {
            $table->addColumn('assigned_admin_id', 'integer', [
                'default' => null,
                'null' => true,
                'after' => 'company_id',
            ]);
        }

        $table->update();
    }
}
