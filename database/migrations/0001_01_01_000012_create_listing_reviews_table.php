<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE listing_reviews (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                property_id BIGINT UNSIGNED NOT NULL,
                reviewed_by BIGINT UNSIGNED NOT NULL,
                review_type VARCHAR(24) NOT NULL,
                decision VARCHAR(24) NOT NULL,
                submission_version BIGINT UNSIGNED NULL,
                notes TEXT NULL,
                previous_availability VARCHAR(20) NULL,
                proposed_availability VARCHAR(20) NULL,
                created_at TIMESTAMP NOT NULL,
                UNIQUE KEY listing_reviews_submission_unique (property_id, submission_version),
                KEY listing_reviews_property_created_index (property_id, created_at),
                KEY listing_reviews_reviewer_index (reviewed_by),
                CONSTRAINT listing_reviews_property_fk FOREIGN KEY (property_id) REFERENCES properties (id) ON DELETE RESTRICT,
                CONSTRAINT listing_reviews_reviewer_fk FOREIGN KEY (reviewed_by) REFERENCES users (id) ON DELETE RESTRICT,
                CONSTRAINT listing_reviews_type_version_check CHECK (
                    (BINARY review_type = 'owner_submission' AND submission_version IS NOT NULL AND submission_version > 0)
                    OR (BINARY review_type = 'admin_direct' AND submission_version IS NULL AND BINARY decision = 'approved')
                ),
                CONSTRAINT listing_reviews_decision_check CHECK (
                    BINARY decision = 'approved'
                    OR (BINARY decision = 'revision_required' AND notes IS NOT NULL AND notes REGEXP '[^[:space:]]')
                ),
                CONSTRAINT listing_reviews_availability_check CHECK (
                    (previous_availability IS NULL OR BINARY previous_availability IN ('available', 'rented'))
                    AND (proposed_availability IS NULL OR BINARY proposed_availability IN ('available', 'rented'))
                )
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('listing_reviews');
    }
};
