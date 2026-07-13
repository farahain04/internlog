<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddSemesterSessionToUsers extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('users');
        if (!$table->hasColumn('semester_session')) {
            $table->addColumn('semester_session', 'string', [
                'default' => null,
                'limit' => 20,
                'null' => true,
                'after' => 'degree_programme',
            ]);
        }
        $table->update();
    }
}
