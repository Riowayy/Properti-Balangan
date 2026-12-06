<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE properties ADD bedrooms SMALLINT UNSIGNED NULL, ADD bathrooms SMALLINT UNSIGNED NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE properties DROP COLUMN bedrooms, DROP COLUMN bathrooms');
    }
};
