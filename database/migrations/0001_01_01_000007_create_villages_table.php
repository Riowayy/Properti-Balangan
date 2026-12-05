<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE villages (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                district_id BIGINT UNSIGNED NOT NULL,
                code VARCHAR(20) NOT NULL,
                name VARCHAR(100) NOT NULL,
                type VARCHAR(10) NOT NULL,
                is_active BOOLEAN NOT NULL DEFAULT TRUE,
                created_at TIMESTAMP NULL DEFAULT NULL,
                updated_at TIMESTAMP NULL DEFAULT NULL,
                UNIQUE KEY villages_code_unique (code),
                KEY villages_district_name_index (district_id, name),
                CONSTRAINT villages_district_fk FOREIGN KEY (district_id) REFERENCES districts (id) ON DELETE RESTRICT,
                CONSTRAINT villages_code_type_check CHECK (
                    CHAR_LENGTH(code) = 13 AND (
                        (BINARY type = 'desa' AND BINARY code REGEXP '^63[.]11[.][0-9]{2}[.]2[0-9]{3}$')
                        OR (BINARY type = 'kelurahan' AND BINARY code REGEXP '^63[.]11[.][0-9]{2}[.]1[0-9]{3}$')
                    )
                ),
                CONSTRAINT villages_is_active_check CHECK (is_active IN (0, 1))
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('villages');
    }
};
