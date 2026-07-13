<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreatePasswordResets extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('password_resets');
        $table
            ->addColumn('user_id', 'integer', [
                'null' => false,
            ])
            ->addColumn('email', 'string', [
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('token', 'string', [
                'limit' => 128,
                'null' => false,
            ])
            ->addColumn('expires_at', 'datetime', [
                'null' => false,
            ])
            ->addColumn('used_at', 'datetime', [
                'null' => true,
                'default' => null,
            ])
            ->addColumn('created_at', 'datetime', [
                'null' => false,
            ])
            ->addColumn('modified_at', 'datetime', [
                'null' => false,
            ])
            ->addIndex(['token'], [
                'unique' => true,
            ])
            ->addIndex(['email'])
            ->addForeignKey('user_id', 'users', 'id', [
                'delete' => 'CASCADE',
                'update' => 'NO_ACTION',
            ])
            ->create();
    }
}
