<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            ALTER TABLE properties
                ADD latitude DECIMAL(9,6) NULL,
                ADD longitude DECIMAL(9,6) NULL,
                ADD location_consent_at TIMESTAMP NULL DEFAULT NULL,
                ADD location_consent_note TEXT NULL,
                ADD location_consent_revoked_at TIMESTAMP NULL DEFAULT NULL,
                ADD location_consented_latitude DECIMAL(9,6) NULL,
                ADD location_consented_longitude DECIMAL(9,6) NULL,
                ADD location_is_demo BOOLEAN NOT NULL DEFAULT FALSE,
                ADD CONSTRAINT properties_coordinates_check CHECK (
                    (latitude IS NULL AND longitude IS NULL)
                    OR (latitude IS NOT NULL AND longitude IS NOT NULL
                        AND latitude BETWEEN -90 AND 90 AND longitude BETWEEN -180 AND 180)
                ),
                ADD CONSTRAINT properties_location_consent_check CHECK (
                    (location_consent_at IS NULL AND location_consent_note IS NULL
                        AND location_consent_revoked_at IS NULL
                        AND location_consented_latitude IS NULL AND location_consented_longitude IS NULL)
                    OR (location_consent_at IS NOT NULL AND location_consent_note IS NOT NULL
                        AND location_consent_note REGEXP '[^[:space:]]'
                        AND latitude IS NOT NULL AND longitude IS NOT NULL
                        AND location_consented_latitude IS NOT NULL AND location_consented_longitude IS NOT NULL
                        AND location_consented_latitude = latitude AND location_consented_longitude = longitude
                        AND (location_consent_revoked_at IS NULL OR location_consent_revoked_at >= location_consent_at))
                ),
                ADD CONSTRAINT properties_location_demo_check CHECK (
                    location_is_demo IN (0, 1) AND (location_is_demo = 0 OR latitude IS NOT NULL)
                )
            SQL);
    }

    public function down(): void
    {
        DB::statement(<<<'SQL'
            ALTER TABLE properties
                DROP CONSTRAINT properties_coordinates_check,
                DROP CONSTRAINT properties_location_consent_check,
                DROP CONSTRAINT properties_location_demo_check,
                DROP COLUMN latitude, DROP COLUMN longitude,
                DROP COLUMN location_consent_at, DROP COLUMN location_consent_note,
                DROP COLUMN location_consent_revoked_at, DROP COLUMN location_consented_latitude,
                DROP COLUMN location_consented_longitude, DROP COLUMN location_is_demo
            SQL);
    }
};
