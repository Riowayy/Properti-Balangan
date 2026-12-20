<?php

namespace App\Livewire\Admin;

use App\Enums\PublicationStatus;
use App\Models\ListingReview;
use App\Models\Property;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ReviewDetail extends Component
{
    #[Locked]
    public int $propertyId;

    #[Locked]
    public int $version;

    #[Locked]
    public ?int $reviewId = null;

    public bool $confirmation = false;

    #[Locked]
    public bool $revision = false;

    public string $notes = '';

    public function boot(): void
    {
        Gate::authorize('access-admin');
    }

    public function mount(?string $property = null, ?string $review = null): void
    {
        if ($review !== null) {
            $record = ListingReview::with('property')->findOrFail($review);
            Gate::authorize('view', $record);
            $this->reviewId = $record->id;
            $listing = $record->property;
        } else {
            $listing = Property::findOrFail($property);
            Gate::authorize('review', $listing);
        }

        $this->propertyId = $listing->id;
        $this->version = $listing->submission_version;
    }

    public function confirm(bool $revision): void
    {
        abort_if($this->reviewId !== null, 403);
        $this->assertCurrent(Property::findOrFail($this->propertyId));
        $this->reset('notes');
        $this->resetValidation();
        $this->revision = $revision;
        $this->confirmation = true;
    }

    public function decide(): void
    {
        abort_unless($this->reviewId === null && $this->confirmation, 403);
        $this->notes = trim($this->notes);
        $this->validate(['notes' => [$this->revision ? 'required' : 'nullable', 'string', 'max:2000']], [
            'notes.required' => 'Alasan revisi wajib diisi.',
        ]);

        DB::transaction(function (): void {
            $listing = Property::lockForUpdate()->findOrFail($this->propertyId);
            $this->assertCurrent($listing);

            if (! $this->revision) {
                $listing->setRelation('owner', $listing->owner()->lockForUpdate()->firstOrFail());
                $listing->load(['images', 'village', 'category']);
                $missing = array_keys(array_filter($this->checks($listing), fn (bool $valid) => ! $valid));
                if ($missing !== []) {
                    throw ValidationException::withMessages(['decision' => 'Lengkapi persyaratan berikut: '.implode(', ', $missing).'.']);
                }
            }

            $listing->reviews()->forceCreate([
                'reviewed_by' => auth()->id(),
                'review_type' => 'owner_submission',
                'submission_version' => $this->version,
                'decision' => $this->revision ? 'revision_required' : 'approved',
                'notes' => $this->notes === '' ? null : $this->notes,
                'previous_availability' => $listing->availability_status,
                'proposed_availability' => $listing->requested_availability_status,
            ]);

            $listing->forceFill($this->revision ? [
                'publication_status' => PublicationStatus::RevisionRequired,
            ] : [
                'publication_status' => PublicationStatus::Published,
                'availability_status' => $listing->requested_availability_status ?? $listing->availability_status,
                'requested_availability_status' => null,
                'published_at' => now(),
            ])->forceFill(['updated_by' => auth()->id()])->save();
        });

        session()->flash('reviewNotice', $this->revision ? 'Permintaan revisi dicatat.' : 'Penawaran disetujui.');
        $this->redirectRoute('admin.reviews.history', navigate: true);
    }

    public function render(): View
    {
        $listing = Property::findOrFail($this->propertyId);
        Gate::authorize('view', $listing);
        $record = $this->reviewId === null ? null : $listing->reviews()->findOrFail($this->reviewId);
        if ($record) {
            $record->setRelation('property', $listing);
            Gate::authorize('view', $record);
        }

        $listing->load(['images', 'owner', 'category', 'village.district', 'facilities']);
        $reviews = $listing->reviews()->with('reviewer:id,name')->latest()->orderByDesc('id')->get();

        return view('livewire.admin.review-detail', [
            'listing' => $listing,
            'record' => $record,
            'reviews' => $reviews,
            'checks' => $this->checks($listing),
            'editable' => $record === null && $listing->publication_status === PublicationStatus::Pending
                && $listing->submission_version === $this->version,
        ])->layout('components.layouts.admin', ['title' => 'Pemeriksaan']);
    }

    private function assertCurrent(Property $listing): void
    {
        Gate::authorize('view', $listing);
        if ($listing->publication_status !== PublicationStatus::Pending
            || $listing->submission_version !== $this->version
            || $listing->reviews()->where('submission_version', $this->version)->exists()) {
            throw ValidationException::withMessages(['decision' => 'Pengajuan sudah diperbarui atau diputuskan. Buka kembali dari antrean.']);
        }
        Gate::authorize('review', $listing);
    }

    private function checks(Property $listing): array
    {
        $disk = Storage::disk('local');
        $number = $listing->owner?->whatsapp_number;
        $photos = $listing->images;
        $roomsValid = $listing->category?->name !== 'Tanah'
            || ($listing->bedrooms === null && $listing->bathrooms === null);

        return [
            'Informasi properti' => filled(trim($listing->title ?? '')) && filled(trim($listing->description ?? ''))
                && $listing->category !== null && $listing->rental_price > 0 && $roomsValid,
            'Alamat dan wilayah' => filled(trim($listing->address ?? '')) && $listing->village?->is_active === true,
            'Foto properti' => $photos->isNotEmpty() && $photos->pluck('sort_order')->all() === range(1, $photos->count())
                && $photos->every(fn ($photo) => $disk->exists($photo->image_path)
                    && in_array($disk->mimeType($photo->image_path), ['image/jpeg', 'image/png', 'image/webp'], true)),
            'Ketersediaan' => ($listing->requested_availability_status ?? $listing->availability_status) !== null,
            'Persetujuan Publikasi' => $listing->publication_consent_at !== null
                && ! $listing->publication_consent_at->isFuture() && $listing->publication_consent_revoked_at === null,
            'Persetujuan WhatsApp' => $number !== null && $listing->whatsapp_consent_at !== null
                && ! $listing->whatsapp_consent_at->isFuture() && $listing->whatsapp_consent_revoked_at === null
                && $listing->whatsapp_consented_number === $number,
        ];
    }
}
