<?php

namespace Database\Seeders;

use App\Enums\AvailabilityStatus;
use App\Enums\PublicationStatus;
use App\Enums\UserRole;
use App\Models\Facility;
use App\Models\ListingReview;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyImage;
use App\Models\PropertyOwner;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class TemporaryDemoSeeder extends Seeder
{
    private const MARKER = Property::DEMO_PREFIX;

    private const LISTINGS = [
        ['Rumah', 'Rumah Tipe 45 Demo', 'rumah-tipe-45.webp', 2500000, 'monthly', ['Garasi', 'Dapur', 'Akses Jalan']],
        ['Rumah', 'Rumah Modern Demo', 'rumah-modern.webp', 32000000, 'yearly', ['Garasi', 'AC', 'Furniture']],
        ['Rumah', 'Rumah Dua Lantai Demo', 'rumah-dua-lantai.webp', 3800000, 'monthly', ['Garasi', 'Dapur', 'Security']],
        ['Kos', 'Kos Nyaman Demo', 'kos.webp', 900000, 'monthly', ['Wi-Fi', 'Dapur', 'AC']],
        ['Kos', 'Kos Tahunan Demo', 'kos.webp', 9000000, 'yearly', ['Wi-Fi', 'Furniture', 'Security']],
        ['Kos', 'Kos Dekat Jalan Demo', 'kos.webp', 1100000, 'monthly', ['Wi-Fi', 'Akses Jalan', 'Angkutan Sampah']],
        ['Tanah', 'Tanah Siap Sewa Demo', 'tanah.webp', 18000000, 'yearly', ['Akses Jalan']],
        ['Tanah', 'Tanah Bulanan Demo', 'tanah.webp', 1500000, 'monthly', ['Akses Jalan', 'Security']],
        ['Tanah', 'Tanah Strategis Demo', 'tanah.webp', 24000000, 'yearly', ['Akses Jalan', 'Angkutan Sampah']],
        ['Ruko', 'Ruko Balangan Demo', 'ruko.webp', 4200000, 'monthly', ['Garasi', 'Akses Jalan', 'Security']],
        ['Ruko', 'Ruko Tahunan Demo', 'ruko.webp', 48000000, 'yearly', ['Garasi', 'AC', 'Akses Jalan']],
        ['Ruko', 'Ruko Usaha Demo', 'ruko.webp', 5000000, 'monthly', ['Garasi', 'Dapur', 'Angkutan Sampah']],
    ];

    public function run(): void
    {
        $this->requireLocalDatabase();

        $admin = User::query()->where('role', UserRole::Admin)->orderBy('id')->first();
        if (! $admin) {
            throw new RuntimeException('Buat akun admin lokal sebelum menjalankan TemporaryDemoSeeder.');
        }

        $sourceImages = ['rumah-tipe-45.webp', 'rumah-modern.webp', 'rumah-dua-lantai.webp', 'kos.webp', 'tanah.webp', 'ruko.webp'];
        foreach ($sourceImages as $image) {
            if (! is_file(public_path('images/beranda/'.$image))) {
                throw new RuntimeException("Aset demo tidak ditemukan: {$image}");
            }
        }

        DB::transaction(function () use ($admin): void {
            $now = now();
            $villageId = DB::table('villages')->where('code', '63.11.06.1019')->where('is_active', true)->value('id');
            if (! $villageId) {
                throw new RuntimeException('Data master Paringin Timur belum tersedia; jalankan DatabaseSeeder terlebih dahulu.');
            }

            $ownerNames = [self::MARKER.' Pemilik A', self::MARKER.' Pemilik B', self::MARKER.' Pemilik C'];
            $owners = [];
            foreach ($ownerNames as $index => $name) {
                $owner = PropertyOwner::query()->lockForUpdate()->firstOrNew(['name' => $name]);
                $number = $this->demoNumber($index);
                if ($owner->exists && ($owner->user_id !== null || $owner->whatsapp_number !== $number)) {
                    throw new RuntimeException('Identitas pemilik demo bertabrakan dengan data lain.');
                }
                $owner->whatsapp_number = $number;
                $owner->save();
                $owners[] = $owner;
            }

            $categories = PropertyCategory::query()->whereNotNull('catalog_key')->pluck('id', 'catalog_key');
            $facilities = Facility::query()->whereNotNull('catalog_key')->pluck('id', 'catalog_key');
            $imageDisk = Storage::disk('local');

            foreach (self::LISTINGS as $index => [$category, $title, $image, $price, $period, $facilityNames]) {
                $markedTitle = self::MARKER.' '.$title;
                $owner = $owners[intdiv($index, 4)];
                $property = Property::query()->withTrashed()->lockForUpdate()->firstOrNew(['title' => $markedTitle]);
                if ($property->exists && (! $property->location_is_demo || $property->property_owner_id !== $owner->id)) {
                    throw new RuntimeException('Judul penawaran demo bertabrakan dengan data lain.');
                }
                $property->property_owner_id = $owner->id;
                $property->property_category_id = $categories[$category];
                $property->setRoomCounts(...match ($category) {
                    'Rumah' => [$index + 2, $index === 0 ? 1 : 2],
                    'Kos' => [1, $index === 5 ? null : 1],
                    'Ruko' => [0, 1],
                    default => [null, null],
                });
                $property->village_id = $villageId;
                $property->title = $markedTitle;
                $property->description = 'Listing ilustrasi untuk review lokal. Data lokasi, harga, dan kontak ini hanya contoh demo.';
                $property->address = 'Alamat ilustrasi demo, '.$owners[intdiv($index, 4)]->name;
                $property->rental_price = $price;
                $property->rental_period = $period;
                $property->payment_terms = 'Ketentuan contoh: dibicarakan langsung dengan pemilik demo.';
                $property->publication_status = PublicationStatus::Published;
                $property->availability_status = AvailabilityStatus::Available;
                $property->requested_availability_status = null;
                $property->submission_version = 0;
                $property->publication_consent_at = $now;
                $property->publication_consent_note = 'Persetujuan ilustratif untuk data demo lokal; bukan persetujuan pihak nyata.';
                $property->publication_consent_revoked_at = null;
                $property->whatsapp_consent_at = $now;
                $property->whatsapp_consent_note = 'Nomor dummy non-routable; persetujuan ilustratif demo lokal.';
                $property->whatsapp_consent_revoked_at = null;
                $property->whatsapp_consented_number = $owners[intdiv($index, 4)]->whatsapp_number;
                $property->setLocationCoordinates(
                    sprintf('%.6F', -2.33706 + (intdiv($index, 4) - 1) * 0.0003),
                    sprintf('%.6F', 115.47755 + ($index % 4 - 1.5) * 0.0003),
                );
                $property->location_is_demo = true;
                $property->recordLocationConsent('Persetujuan ilustratif untuk koordinat demo lokal.');
                $property->created_by = $admin->id;
                $property->updated_by = $admin->id;
                $property->published_at = $now;
                $property->deleted_at = null;
                $property->deleted_by = null;
                $property->save();

                $property->facilities()->sync(collect($facilityNames)->map(fn (string $name) => $facilities[$name])->all());
                $path = 'temporary-demo/'.$property->id.'/1-'.$image;
                if ($property->images()->where('image_path', '!=', $path)->exists()) {
                    throw new RuntimeException('Penawaran demo memakai foto lain.');
                }
                if (! $imageDisk->put($path, file_get_contents(public_path('images/beranda/'.$image)))) {
                    throw new RuntimeException('Foto demo gagal disimpan.');
                }
                $photo = $property->images()->where('sort_order', 1)->first() ?? new PropertyImage;
                $photo->forceFill(['property_id' => $property->id, 'sort_order' => 1, 'image_path' => $path])->save();

                $review = $property->reviews()->whereNull('submission_version')->first() ?? new ListingReview;
                $review->forceFill([
                    'property_id' => $property->id,
                    'reviewed_by' => $admin->id,
                    'review_type' => 'admin_direct',
                    'decision' => 'approved',
                    'notes' => 'Pemeriksaan ilustratif listing demo lokal.',
                    'previous_availability' => null,
                    'proposed_availability' => null,
                    'created_at' => $now,
                ])->save();
            }
        });
    }

    public function cleanup(): void
    {
        $this->requireLocalDatabase();

        $paths = DB::transaction(function (): array {
            $paths = [];
            foreach (['A', 'B', 'C'] as $index => $suffix) {
                $owner = PropertyOwner::query()->whereNull('user_id')
                    ->where('name', self::MARKER.' Pemilik '.$suffix)
                    ->where('whatsapp_number', $this->demoNumber($index))->lockForUpdate()->first();
                if (! $owner) {
                    continue;
                }
                foreach (array_slice(self::LISTINGS, $index * 4, 4) as [, $title, $image]) {
                    $property = $owner->properties()->withTrashed()->where('location_is_demo', true)
                        ->where('title', self::MARKER.' '.$title)->lockForUpdate()->first();
                    if (! $property) {
                        continue;
                    }
                    $path = 'temporary-demo/'.$property->id.'/1-'.$image;
                    $photos = $property->images()->pluck('image_path');
                    if ($photos->contains(fn (string $photo) => $photo !== $path)) {
                        throw new RuntimeException('Cleanup berhenti karena penawaran demo memakai foto lain.');
                    }
                    if ($photos->contains($path)) {
                        $paths[] = $path;
                    }
                    $property->facilities()->detach();
                    $property->reviews()->delete();
                    $property->images()->delete();
                    $property->forceDelete();
                }
                if (! $owner->properties()->withTrashed()->exists()) {
                    $owner->delete();
                }
            }

            return $paths;
        });
        foreach ($paths as $path) {
            if (! PropertyImage::query()->where('image_path', $path)->exists()) {
                Storage::disk('local')->delete($path);
            }
        }
    }

    private function demoNumber(int $index): string
    {
        return '120255501'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
    }

    private function requireLocalDatabase(): void
    {
        if (! app()->environment('local')
            || ! in_array(DB::connection()->getConfig('host'), ['127.0.0.1', 'localhost', '::1'], true)) {
            throw new RuntimeException('Fixture demo hanya boleh memakai APP_ENV=local dan database loopback.');
        }
    }
}
