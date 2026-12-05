<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('users')->exists()) {
            throw new RuntimeException('Classify existing user accounts before adding required rental roles.');
        }

        DB::statement(<<<'SQL'
            ALTER TABLE users
                MODIFY name VARCHAR(150) NOT NULL,
                ADD COLUMN role VARCHAR(20) NOT NULL,
                ADD COLUMN is_active BOOLEAN NOT NULL DEFAULT TRUE,
                ADD CONSTRAINT users_role_check CHECK (BINARY role IN ('admin', 'owner')),
                ADD CONSTRAINT users_is_active_check CHECK (is_active IN (0, 1))
            SQL);
    }

    public function down(): void
    {
        DB::statement(<<<'SQL'
            ALTER TABLE users
                DROP CONSTRAINT users_role_check,
                DROP CONSTRAINT users_is_active_check,
                DROP COLUMN role,
                DROP COLUMN is_active,
                MODIFY name VARCHAR(255) NOT NULL
            SQL);
    }
};
