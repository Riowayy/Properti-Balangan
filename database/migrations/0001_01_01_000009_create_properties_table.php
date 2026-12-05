<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE properties (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                property_owner_id BIGINT UNSIGNED NOT NULL,
                property_category_id BIGINT UNSIGNED NOT NULL,
                village_id BIGINT UNSIGNED NOT NULL,
                title VARCHAR(150) NOT NULL,
                description TEXT NOT NULL,
                address TEXT NOT NULL,
                rental_price DECIMAL(15, 0) NOT NULL,
                rental_period VARCHAR(10) NOT NULL,
                payment_terms TEXT NULL,
                publication_status VARCHAR(24) NOT NULL DEFAULT 'draft',
                availability_status VARCHAR(20) NULL,
                requested_availability_status VARCHAR(20) NULL,
                submission_version BIGINT UNSIGNED NOT NULL DEFAULT 0,
                publication_consent_at TIMESTAMP NULL DEFAULT NULL,
                publication_consent_note TEXT NULL,
                publication_consent_revoked_at TIMESTAMP NULL DEFAULT NULL,
                whatsapp_consent_at TIMESTAMP NULL DEFAULT NULL,
                whatsapp_consent_note TEXT NULL,
                whatsapp_consent_revoked_at TIMESTAMP NULL DEFAULT NULL,
                whatsapp_consented_number VARCHAR(20) NULL,
                created_by BIGINT UNSIGNED NOT NULL,
                updated_by BIGINT UNSIGNED NOT NULL,
                published_at TIMESTAMP NULL DEFAULT NULL,
                deleted_at TIMESTAMP NULL DEFAULT NULL,
                deleted_by BIGINT UNSIGNED NULL,
                created_at TIMESTAMP NULL DEFAULT NULL,
                updated_at TIMESTAMP NULL DEFAULT NULL,
                KEY properties_visibility_index (publication_status, availability_status, deleted_at),
                KEY properties_period_price_index (rental_period, rental_price),
                KEY properties_owner_index (property_owner_id),
                KEY properties_category_index (property_category_id),
                KEY properties_village_index (village_id),
                KEY properties_creator_index (created_by),
                KEY properties_updater_index (updated_by),
                KEY properties_deleter_index (deleted_by),
                CONSTRAINT properties_owner_fk FOREIGN KEY (property_owner_id) REFERENCES property_owners (id) ON DELETE RESTRICT,
                CONSTRAINT properties_category_fk FOREIGN KEY (property_category_id) REFERENCES property_categories (id) ON DELETE RESTRICT,
                CONSTRAINT properties_village_fk FOREIGN KEY (village_id) REFERENCES villages (id) ON DELETE RESTRICT,
                CONSTRAINT properties_creator_fk FOREIGN KEY (created_by) REFERENCES users (id) ON DELETE RESTRICT,
                CONSTRAINT properties_updater_fk FOREIGN KEY (updated_by) REFERENCES users (id) ON DELETE RESTRICT,
                CONSTRAINT properties_deleter_fk FOREIGN KEY (deleted_by) REFERENCES users (id) ON DELETE RESTRICT,
                CONSTRAINT properties_address_check CHECK (address REGEXP '[^[:space:]]'),
                CONSTRAINT properties_rental_price_check CHECK (rental_price > 0),
                CONSTRAINT properties_rental_period_check CHECK (BINARY rental_period IN ('monthly', 'yearly')),
                CONSTRAINT properties_publication_status_check CHECK (
                    BINARY publication_status IN ('draft', 'pending', 'revision_required', 'published')
                ),
                CONSTRAINT properties_availability_check CHECK (
                    (availability_status IS NULL OR BINARY availability_status IN ('available', 'rented'))
                    AND (requested_availability_status IS NULL OR BINARY requested_availability_status IN ('available', 'rented'))
                ),
                CONSTRAINT properties_submission_check CHECK (
                    BINARY publication_status NOT IN ('pending', 'revision_required')
                    OR (submission_version > 0 AND (availability_status IS NOT NULL OR requested_availability_status IS NOT NULL))
                ),
                CONSTRAINT properties_publication_consent_check CHECK (
                    (publication_consent_at IS NULL AND publication_consent_note IS NULL AND publication_consent_revoked_at IS NULL)
                    OR (
                        publication_consent_at IS NOT NULL AND publication_consent_note IS NOT NULL
                        AND publication_consent_note REGEXP '[^[:space:]]'
                        AND (publication_consent_revoked_at IS NULL OR publication_consent_revoked_at >= publication_consent_at)
                    )
                ),
                CONSTRAINT properties_whatsapp_consent_check CHECK (
                    (whatsapp_consent_at IS NULL AND whatsapp_consent_note IS NULL
                        AND whatsapp_consent_revoked_at IS NULL AND whatsapp_consented_number IS NULL)
                    OR (
                        whatsapp_consent_at IS NOT NULL AND whatsapp_consent_note IS NOT NULL
                        AND whatsapp_consent_note REGEXP '[^[:space:]]'
                        AND whatsapp_consented_number IS NOT NULL AND CHAR_LENGTH(whatsapp_consented_number) <= 15
                        AND BINARY whatsapp_consented_number REGEXP '^[1-9]' AND BINARY whatsapp_consented_number NOT REGEXP '[^0-9]'
                        AND (whatsapp_consent_revoked_at IS NULL OR whatsapp_consent_revoked_at >= whatsapp_consent_at)
                    )
                ),
                CONSTRAINT properties_published_check CHECK (
                    BINARY publication_status <> 'published'
                    OR (availability_status IS NOT NULL AND requested_availability_status IS NULL AND published_at IS NOT NULL
                        AND publication_consent_at IS NOT NULL AND whatsapp_consent_at IS NOT NULL)
                ),
                CONSTRAINT properties_soft_delete_check CHECK ((deleted_at IS NULL) = (deleted_by IS NULL))
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
