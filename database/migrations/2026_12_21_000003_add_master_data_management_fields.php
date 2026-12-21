<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['property_categories', 'facilities'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->string('catalog_key', 30)->nullable()->unique();
                $table->string('icon', 40)->nullable();
                $table->boolean('is_active')->default(false);
            });
        }

        foreach ([
            'property_categories' => ['Rumah' => 'o-home', 'Kos' => 'o-building-office-2', 'Tanah' => 'o-map', 'Ruko' => 'o-building-storefront'],
            'facilities' => [
                'Garasi' => 'o-home-modern', 'Wi-Fi' => 'o-wifi', 'Dapur' => 'o-fire', 'AC' => 'o-sun',
                'Furniture' => 'o-archive-box', 'Akses Jalan' => 'o-map', 'Security' => 'o-shield-check', 'Angkutan Sampah' => 'o-trash',
            ],
        ] as $table => $entries) {
            foreach ($entries as $key => $icon) {
                DB::table($table)->where('name', $key)->update(['catalog_key' => $key, 'icon' => $icon, 'is_active' => true]);
            }
        }
    }

    public function down(): void
    {
        foreach (['property_categories', 'facilities'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropUnique(['catalog_key']);
                $table->dropColumn(['catalog_key', 'icon', 'is_active']);
            });
        }
    }
};
