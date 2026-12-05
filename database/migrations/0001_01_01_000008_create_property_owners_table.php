<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE property_owners (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                user_id BIGINT UNSIGNED NULL,
                name VARCHAR(150) NOT NULL,
                whatsapp_number VARCHAR(20) NOT NULL,
                created_at TIMESTAMP NULL DEFAULT NULL,
                updated_at TIMESTAMP NULL DEFAULT NULL,
                UNIQUE KEY property_owners_user_unique (user_id),
                CONSTRAINT property_owners_user_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE RESTRICT,
                CONSTRAINT property_owners_whatsapp_check CHECK (
                    CHAR_LENGTH(whatsapp_number) <= 15 AND BINARY whatsapp_number REGEXP '^[1-9]'
                    AND BINARY whatsapp_number NOT REGEXP '[^0-9]'
                )
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('property_owners');
    }
};
