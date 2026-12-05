<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE facility_property (
                property_id BIGINT UNSIGNED NOT NULL,
                facility_id BIGINT UNSIGNED NOT NULL,
                PRIMARY KEY (property_id, facility_id),
                KEY facility_property_facility_index (facility_id),
                CONSTRAINT facility_property_property_fk FOREIGN KEY (property_id) REFERENCES properties (id) ON DELETE RESTRICT,
                CONSTRAINT facility_property_facility_fk FOREIGN KEY (facility_id) REFERENCES facilities (id) ON DELETE RESTRICT
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('facility_property');
    }
};
