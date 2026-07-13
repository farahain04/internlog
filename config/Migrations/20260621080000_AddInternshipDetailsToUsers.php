<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddInternshipDetailsToUsers extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('users');

        if (!$table->hasColumn('student_id')) {
            $table->addColumn('student_id', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => true,
                'after' => 'role',
            ]);
        }
        if (!$table->hasColumn('company_id')) {
            $table->addColumn('company_id', 'integer', [
                'default' => null,
                'null' => true,
                'after' => 'student_id',
            ]);
        }
        if (!$table->hasColumn('degree_programme')) {
            $table->addColumn('degree_programme', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
                'after' => 'company_id',
            ]);
        }
        if (!$table->hasColumn('faculty_advisor_name')) {
            $table->addColumn('faculty_advisor_name', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
                'after' => 'degree_programme',
            ]);
        }
        if (!$table->hasColumn('department_name')) {
            $table->addColumn('department_name', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
                'after' => 'faculty_advisor_name',
            ]);
        }
        if (!$table->hasColumn('supervisor_name')) {
            $table->addColumn('supervisor_name', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
                'after' => 'department_name',
            ]);
        }
        if (!$table->hasColumn('supervisor_phone')) {
            $table->addColumn('supervisor_phone', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => true,
                'after' => 'supervisor_name',
            ]);
        }
        if (!$table->hasColumn('internship_start_date')) {
            $table->addColumn('internship_start_date', 'date', [
                'default' => null,
                'null' => true,
                'after' => 'supervisor_phone',
            ]);
        }
        if (!$table->hasColumn('internship_end_date')) {
            $table->addColumn('internship_end_date', 'date', [
                'default' => null,
                'null' => true,
                'after' => 'internship_start_date',
            ]);
        }

        $table
            ->addIndex(['company_id'])
            ->addForeignKey('company_id', 'companies', 'id', [
                'delete' => 'SET_NULL',
                'update' => 'NO_ACTION',
            ])
            ->update();
    }
}
