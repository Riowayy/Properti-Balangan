<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            ALTER TABLE properties
                MODIFY property_owner_id BIGINT UNSIGNED NULL,
                MODIFY property_category_id BIGINT UNSIGNED NULL,
                MODIFY village_id BIGINT UNSIGNED NULL,
                MODIFY title VARCHAR(150) NULL,
                MODIFY description TEXT NULL,
                MODIFY address TEXT NULL,
                MODIFY rental_price DECIMAL(15, 0) NULL,
                MODIFY rental_period VARCHAR(10) NULL,
                ADD CONSTRAINT properties_non_draft_fields_check CHECK (
                    BINARY publication_status = 'draft'
                    OR (property_owner_id IS NOT NULL AND property_category_id IS NOT NULL AND village_id IS NOT NULL
                        AND title IS NOT NULL AND description IS NOT NULL AND address IS NOT NULL
                        AND rental_price IS NOT NULL AND rental_period IS NOT NULL)
                )
            SQL);
    }

    public function down(): void
    {
        DB::statement(<<<'SQL'
            ALTER TABLE properties
                DROP CONSTRAINT properties_non_draft_fields_check,
                MODIFY property_owner_id BIGINT UNSIGNED NOT NULL,
                MODIFY property_category_id BIGINT UNSIGNED NOT NULL,
                MODIFY village_id BIGINT UNSIGNED NOT NULL,
                MODIFY title VARCHAR(150) NOT NULL,
                MODIFY description TEXT NOT NULL,
                MODIFY address TEXT NOT NULL,
                MODIFY rental_price DECIMAL(15, 0) NOT NULL,
                MODIFY rental_period VARCHAR(10) NOT NULL
            SQL);
    }
};
