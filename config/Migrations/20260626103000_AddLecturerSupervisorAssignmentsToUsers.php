<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddLecturerSupervisorAssignmentsToUsers extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('users');
        if (!$table->hasColumn('assigned_lecturer_id')) {
            $table->addColumn('assigned_lecturer_id', 'integer', [
                'default' => null,
                'null' => true,
                'after' => 'assigned_admin_id',
            ]);
        }
        if (!$table->hasColumn('assigned_supervisor_id')) {
            $table->addColumn('assigned_supervisor_id', 'integer', [
                'default' => null,
                'null' => true,
                'after' => 'assigned_lecturer_id',
            ]);
        }
        $table->update();
    }
}
