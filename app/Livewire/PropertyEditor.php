<?php

namespace App\Livewire;

use App\Actions\StorePropertyPhoto;
use App\Enums\AvailabilityStatus;
use App\Enums\PublicationStatus;
use App\Enums\RentalPeriod;
use App\Models\District;
use App\Models\Facility;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyImage;
use App\Models\PropertyOwner;
use App\Models\Village;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

abstract class PropertyEditor extends Component
{
    use WithFileUploads;

    protected const OWNER_EDITOR = false;

    private const PHOTO_LIMIT = 5;

    private const CONSENTS = ['publication', 'whatsapp', 'location'];

    private const CONSENT_INPUT = ['allowed' => false, 'at' => '', 'note' => ''];

    private const LOCAL_TIMEZONE = 'Asia/Makassar';

    #[Locked]
    public ?int $propertyId = null;

    #[Locked]
    public ?string $revision = null;

    #[Locked]
    public string $initialForm;

    #[Locked]
    public array $initialPhotos = [];

    #[Locked]
    public ?string $ownerNumber = null;

    #[Locked]
    public array $photos = [];

    public array $uploads = [];

    public string $tab = 'general';

    private const FORM_INPUT = [
        'title' => '', 'category' => '', 'description' => '', 'price' => '', 'period' => '',
        'availability' => '', 'owner' => '', 'district' => '', 'village' => '', 'address' => '',
        'latitude' => '', 'longitude' => '', 'bedrooms' => '', 'bathrooms' => '', 'facilities' => [],
        'publication' => self::CONSENT_INPUT, 'whatsapp' => self::CONSENT_INPUT, 'location' => self::CONSENT_INPUT,
    ];

    public bool $cancelOpen = false;

    public array $form = self::FORM_INPUT;

    public function boot(): void
    {
        Gate::authorize(static::OWNER_EDITOR ? 'access-owner' : 'access-admin');
    }

    public function hydrate(): void
    {
        if (static::OWNER_EDITOR) {
            if ($this->propertyId === null) {
                Gate::authorize('create', Property::class);
            } else {
                // The computed listing rechecks access before form and photo actions.
                $this->listing;
            }
        }
    }

    public function mount(?string $property = null): void
    {
        if ($property === null) {
            Gate::authorize('create', Property::class);
        } else {
            abort_unless(ctype_digit($property) && (string) (int) $property === ltrim($property, '0'), 404);
            $this->propertyId = (int) $property;
            $listing = $this->listing->load(['owner:id,whatsapp_number', 'village:id,district_id']);
            $this->revision = $this->revisionOf($listing);
            $this->photos = $this->initialPhotos = $listing->images->modelKeys();
            $this->ownerNumber = $listing->owner?->whatsapp_number;
            foreach ([
                'title' => $listing->title, 'category' => $listing->property_category_id,
                'description' => $listing->description, 'price' => $listing->rental_price,
                'period' => $listing->rental_period?->value, 'owner' => $listing->property_owner_id,
                'availability' => ($listing->requested_availability_status ?? $listing->availability_status)?->value,
                'district' => $listing->village?->district_id, 'village' => $listing->village_id,
                'address' => $listing->address, ...$listing->roomCounts(),
                'latitude' => $listing->location_is_demo ? null : $listing->latitude,
                'longitude' => $listing->location_is_demo ? null : $listing->longitude,
            ] as $field => $value) {
                $this->form[$field] = (string) $value;
            }
            $this->form['facilities'] = $listing->facilities->where('is_active', true)->modelKeys();

            foreach (static::OWNER_EDITOR ? [] : self::CONSENTS as $kind) {
                if ($this->hasConsent($listing, $kind)) {
                    $this->form[$kind] = [
                        'allowed' => true,
                        'at' => $listing->{$kind.'_consent_at'}->copy()->timezone(self::LOCAL_TIMEZONE)->format('Y-m-d\TH:i'),
                        'note' => $listing->{$kind.'_consent_note'},
                    ];
                }
            }
        }

        if (static::OWNER_EDITOR) {
            $owner = auth()->user()->propertyOwner;
            $this->form['owner'] = (string) $owner->id;
            $this->ownerNumber = $owner->whatsapp_number;
        }

        $this->initialForm = hash('sha256', json_encode($this->form, JSON_THROW_ON_ERROR));
    }

    #[Computed]
    public function listing(): ?Property
    {
        if ($this->propertyId === null) {
            return null;
        }

        $listing = $this->editableListings()->with(['images', 'facilities'])->findOrFail($this->propertyId);
        Gate::authorize(static::OWNER_EDITOR ? 'submit' : 'update', $listing);

        return $listing;
    }

    #[Computed]
    public function villages(): iterable
    {
        return is_numeric($this->form['district'])
            ? Village::where('district_id', $this->form['district'])
                ->where(fn ($query) => $query->where('is_active', true)->orWhere('id', $this->listing?->village_id))
                ->orderBy('name')->get(['id', 'name'])
            : [];
    }

    public function updatedForm(mixed $value, ?string $field = null): void
    {
        abort_if(static::OWNER_EDITOR && ($field === null || $field === 'owner'), 403);
        match ($field) {
            'district' => $this->form['village'] = '',
            'owner' => $this->selectOwner($value),
            'category' => $this->clearUnsupportedRooms(),
            default => null,
        };
    }

    public function updatedUploads(): void
    {
        try {
            $remaining = self::PHOTO_LIMIT - count($this->photos);
            $this->validate([
                'uploads' => ['array', 'max:'.$remaining],
                'uploads.*' => $this->photoRules(),
            ], [
                'uploads.max' => 'Maksimal lima foto per penawaran.',
                'uploads.*.max' => 'Ukuran setiap foto maksimal 2 MB.',
                'uploads.*.image' => 'Gunakan foto JPEG, PNG, atau WebP.',
                'uploads.*.mimetypes' => 'Gunakan foto JPEG, PNG, atau WebP.',
            ], ['uploads.*' => 'foto']);

            array_push($this->photos, ...$this->uploads);
            $this->resetValidation('photos');
        } catch (ValidationException $error) {
            $this->discardUploads($this->uploads);

            throw $error;
        } finally {
            $this->reset('uploads');
        }
    }

    public function movePhoto(int $index, int $direction): void
    {
        $next = $index + $direction;
        if (abs($direction) === 1 && isset($this->photos[$index], $this->photos[$next])) {
            [$this->photos[$index], $this->photos[$next]] = [$this->photos[$next], $this->photos[$index]];
        }
    }

    public function removePhoto(int $index): void
    {
        if (isset($this->photos[$index])) {
            $this->discardUploads(array_splice($this->photos, $index, 1));
        }
    }

    public function cancel(): void
    {
        if ($this->initialForm !== hash('sha256', json_encode($this->form, JSON_THROW_ON_ERROR)) || $this->photos !== $this->initialPhotos) {
            $this->cancelOpen = true;

            return;
        }

        $this->discard();
    }

    public function discard(): void
    {
        $this->discardUploads($this->photos);
        $this->redirectRoute($this->indexRoute(), navigate: true);
    }

    public function save(bool $complete, StorePropertyPhoto $store): void
    {
        $this->resetValidation();
        $written = [];
        try {
            $fields = $this->validateFields($complete);
            $obsolete = DB::transaction(function () use ($complete, $fields, $store, &$written): array {
                $listing = $this->propertyId === null
                    ? new Property
                    : $this->editableListings()->lockForUpdate()->findOrFail($this->propertyId);
                $creating = ! $listing->exists;
                $creating ? Gate::authorize('create', Property::class)
                    : Gate::authorize(static::OWNER_EDITOR && $complete ? 'submit' : 'update', $listing);
                if (! $creating && $this->revision !== $this->revisionOf($listing)) {
                    throw ValidationException::withMessages(['editor' => 'Penawaran sudah berubah. Buka ulang editor sebelum menyimpan.']);
                }

                $previous = $listing->availability_status;
                $publishedAt = $listing->publication_status === PublicationStatus::Published ? $listing->published_at : now();
                $publish = $complete && ! static::OWNER_EDITOR;
                if ($publish) {
                    Gate::authorize('publish', $listing);
                } elseif (! $complete && ! $this->canSaveDraft($listing)) {
                    throw ValidationException::withMessages(['editor' => static::OWNER_EDITOR
                        ? 'Ajukan perubahan untuk pemeriksaan sebelum menyimpan penawaran ini.'
                        : 'Pengajuan ini masih mengikuti alur pemeriksaan. Simpan dengan Publikasikan setelah pemeriksaan selesai.']);
                }

                $owner = static::OWNER_EDITOR ? auth()->user()->propertyOwner()->lockForUpdate()->firstOrFail()
                    : (filled($fields['owner']) ? PropertyOwner::lockForUpdate()->findOrFail($fields['owner']) : null);
                if ($fields['whatsapp']['allowed'] && $owner?->whatsapp_number !== $this->ownerNumber) {
                    throw ValidationException::withMessages(['form.whatsapp.allowed' => 'Nomor pemilik telah berubah. Buka ulang editor dan konfirmasikan nomor terkini.']);
                }

                $facilityIds = $this->validateMasterData($listing, $fields);
                $oldOwner = $listing->property_owner_id;
                $listing->setRelation('owner', $owner);
                $listing->forceFill([
                    'property_owner_id' => $owner?->id, 'property_category_id' => $fields['category'],
                    'village_id' => $fields['village'], 'title' => $fields['title'], 'description' => $fields['description'],
                    'address' => $fields['address'], 'rental_price' => $fields['price'], 'rental_period' => $fields['period'],
                    'updated_by' => auth()->id(),
                ]);
                $listing->setRoomCounts($fields['bedrooms'], $fields['bathrooms']);
                $listing->setLocationCoordinates($fields['latitude'], $fields['longitude']);
                $previousLocationConsent = $listing->getOriginal('location_consent_at');
                if ($fields['location']['allowed'] && $previousLocationConsent && $listing->isDirty(['latitude', 'longitude'])
                    && $previousLocationConsent->timezone(self::LOCAL_TIMEZONE)->format('Y-m-d\TH:i') === $fields['location']['at']
                    && $listing->getRawOriginal('location_consent_note') === trim($fields['location']['note'])) {
                    throw ValidationException::withMessages(['form.location.at' => 'Titik berubah. Catat persetujuan baru untuk koordinat ini.']);
                }
                if (static::OWNER_EDITOR && $complete) {
                    $this->submitForReview($listing, $owner, $fields['availability']);
                } else {
                    if (! static::OWNER_EDITOR) {
                        $this->applyConsents($listing, $fields, $owner, $oldOwner !== $owner?->id);
                    }
                    $listing->forceFill([
                        'publication_status' => $publish ? PublicationStatus::Published : PublicationStatus::Draft,
                        'availability_status' => $publish ? $fields['availability'] : $previous,
                        'requested_availability_status' => $publish ? null : $fields['availability'],
                        'published_at' => $publish ? $publishedAt : null,
                    ]);
                }
                if ($creating) {
                    $listing->created_by = auth()->id();
                }
                $listing->save();
                $listing->facilities()->sync($facilityIds);
                $obsolete = $this->savePhotos($listing, $complete, $store, $written);

                if ($publish) {
                    $listing->reviews()->forceCreate([
                        'reviewed_by' => auth()->id(), 'review_type' => 'admin_direct', 'decision' => 'approved',
                        'previous_availability' => $previous, 'proposed_availability' => $fields['availability'],
                    ]);
                }

                return $obsolete;
            });
        } catch (ValidationException $error) {
            $this->deleteFiles($written);
            $this->tab = $this->tabFor(array_key_first($error->errors()));
            $this->dispatch('property-editor-invalid');

            throw $error;
        } catch (Throwable $error) {
            $this->deleteFiles($written);
            if ($error instanceof AuthorizationException || $error instanceof ModelNotFoundException || $error instanceof HttpExceptionInterface) {
                throw $error;
            }
            report($error);
            $this->addError('editor', 'Penawaran gagal disimpan. Coba lagi.');
            $this->dispatch('property-editor-invalid');

            return;
        }

        $this->deleteFiles($obsolete);
        $this->discardUploads($this->photos);
        session()->flash('propertyNotice', match (true) {
            ! $complete => static::OWNER_EDITOR ? 'Draf penawaran disimpan.' : 'Draft penawaran disimpan.',
            static::OWNER_EDITOR => 'Penawaran diajukan untuk pemeriksaan.',
            default => 'Penawaran dipublikasikan.',
        });
        $this->redirectRoute($this->indexRoute(), navigate: true);
    }

    public function render(): View
    {
        if (! static::OWNER_EDITOR) {
            Gate::authorize('viewAny', PropertyOwner::class);
        }

        return view('livewire.admin.property-editor', [
            'ownerEditor' => static::OWNER_EDITOR,
            'ownerOpen' => ! static::OWNER_EDITOR && $this->ownerOpen,
            'heading' => $this->propertyId ? (static::OWNER_EDITOR ? 'Ubah Penawaran' : 'Edit Penawaran') : 'Tambah Penawaran',
            'districts' => District::orderBy('name')->get(['id', 'name']),
            'categories' => PropertyCategory::where(fn ($query) => $query->active()
                ->orWhere('id', $this->listing?->property_category_id))->orderBy('id')->get(),
            'owners' => static::OWNER_EDITOR ? [] : PropertyOwner::orderBy('name')->get(['id', 'name']),
            'facilities' => Facility::active()->orderBy('id')->get(),
            'historicalFacilities' => $this->listing?->facilities->where('is_active', false) ?? collect(),
            'draftAllowed' => $this->listing === null || $this->canSaveDraft($this->listing),
            'reviewNote' => $this->reviewNote(),
            'photoLimit' => self::PHOTO_LIMIT,
        ])->layout('components.layouts.admin', [
            'title' => static::OWNER_EDITOR ? 'Kelola Penawaran' : ($this->propertyId ? 'Edit Penawaran' : 'Tambah Penawaran'),
            'ownerWorkspace' => static::OWNER_EDITOR,
        ]);
    }

    private function validateFields(bool $publish): array
    {
        $required = $publish ? 'required' : 'nullable';
        $fields = array_replace(self::FORM_INPUT, array_intersect_key($this->form, self::FORM_INPUT));
        if (static::OWNER_EDITOR) {
            $fields['owner'] = auth()->user()->propertyOwner?->id;
            $fields['location'] = self::CONSENT_INPUT;
        }
        foreach ($fields as $key => $value) {
            if (is_string($value)) {
                $fields[$key] = trim($value) === '' ? null : trim($value);
            }
        }
        $district = is_numeric($fields['district']) ? $fields['district'] : null;
        $category = is_numeric($fields['category']) ? PropertyCategory::find($fields['category']) : null;
        $rooms = $category?->supportsRooms() ? ['nullable', 'integer', 'min:0', 'max:65535'] : ['prohibited'];
        $rules = [
            'title' => [$required, 'string', 'max:150'],
            'category' => [$required, 'integer', 'exists:property_categories,id'],
            'description' => [$required, 'string', 'max:10000'],
            'price' => [$required, 'regex:/^[0-9]{1,15}$/D', 'integer', 'min:1'],
            'period' => [$required, Rule::enum(RentalPeriod::class)],
            'availability' => [$required, Rule::enum(AvailabilityStatus::class)],
            'owner' => [$required, 'integer', 'exists:property_owners,id'],
            'district' => [$required, 'required_with:form.village', 'integer', 'exists:districts,id'],
            'village' => [$required, 'required_with:form.district', 'integer', Rule::exists('villages', 'id')
                ->where('district_id', $district)
                ->where(fn ($query) => $query->where('is_active', true)
                    ->when(! $publish, fn ($draft) => $draft->orWhere('id', $this->listing?->village_id)))],
            'address' => [$required, 'string', 'max:5000'],
            'latitude' => ['nullable', 'required_with:form.longitude', 'numeric', 'decimal:0,6', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:form.latitude', 'numeric', 'decimal:0,6', 'between:-180,180'],
            'bedrooms' => $rooms,
            'bathrooms' => $rooms,
            'facilities' => ['array', 'list'],
            'facilities.*' => ['integer', 'distinct'],
        ];

        foreach (self::CONSENTS as $kind) {
            $rules[$kind.'.allowed'] = $publish && $kind !== 'location' ? ['accepted'] : ['required', 'boolean'];
            if (static::OWNER_EDITOR) {
                continue;
            }
            $rules[$kind.'.at'] = ['exclude_unless:form.'.$kind.'.allowed,true', 'required', 'date_format:Y-m-d\TH:i',
                'before_or_equal:'.now(self::LOCAL_TIMEZONE)->format('Y-m-d\TH:i')];
            $rules[$kind.'.note'] = ['exclude_unless:form.'.$kind.'.allowed,true', 'required', 'string', 'max:1000'];
        }

        $labels = [
            'title' => 'judul penawaran', 'category' => 'kategori', 'description' => 'deskripsi',
            'price' => 'harga sewa', 'period' => 'periode sewa', 'availability' => 'ketersediaan',
            'owner' => 'pemilik', 'district' => 'kecamatan', 'village' => 'desa/kelurahan', 'address' => 'alamat',
            'latitude' => 'lintang', 'longitude' => 'bujur', 'bedrooms' => 'kamar tidur', 'bathrooms' => 'kamar mandi',
            'facilities' => 'fasilitas',
        ];

        $prefixed = fn (array $items): array => array_combine(
            array_map(fn ($key) => 'form.'.$key, array_keys($items)), $items
        );
        $data = Validator::validate(['form' => $fields], $prefixed($rules), [
            'form.*.required' => 'Isi :attribute terlebih dahulu.',
            'form.*.required_with' => 'Lengkapi :attribute bersama isian pasangannya.',
            'form.*.exists' => 'Pilih :attribute yang tersedia.',
            'form.*.enum' => 'Pilih :attribute yang tersedia.',
            'form.*.integer' => 'Isi :attribute dengan bilangan bulat.',
            'form.*.between' => 'Nilai :attribute harus antara :min dan :max.',
            'form.*.decimal' => 'Gunakan maksimal enam angka desimal untuk :attribute.',
            'form.*.max' => 'Nilai :attribute melebihi batas :max.',
            'form.*.min' => 'Nilai :attribute minimal :min.',
            'form.*.prohibited' => 'Kategori ini tidak menerima isian :attribute.',
            'form.price.regex' => 'Gunakan harga rupiah bulat positif, maksimal 15 digit.',
            'form.village.exists' => 'Pilih desa/kelurahan aktif di kecamatan yang dipilih.',
            'form.*.allowed.accepted' => 'Konfirmasi persetujuan yang benar-benar diberikan pemilik.',
            'form.*.at.required' => 'Isi waktu persetujuan pemilik.',
            'form.*.at.date_format' => 'Isi tanggal dan jam persetujuan.',
            'form.*.at.before_or_equal' => 'Waktu persetujuan tidak boleh di masa depan.',
            'form.*.note.required' => 'Isi sumber persetujuan pemilik.',
        ], $prefixed($labels))['form'];

        if ($data['location']['allowed'] && ($data['latitude'] === null || $data['longitude'] === null)) {
            throw ValidationException::withMessages(['form.latitude' => 'Isi titik lengkap sebelum mencatat persetujuan lokasi.']);
        }
        if ($data['whatsapp']['allowed'] && $data['owner'] === null) {
            throw ValidationException::withMessages(['form.owner' => 'Pilih pemilik untuk mencatat persetujuan WhatsApp.']);
        }
        if ($data['publication']['allowed'] && $data['owner'] === null) {
            throw ValidationException::withMessages(['form.owner' => 'Pilih pemilik untuk mencatat persetujuan publikasi.']);
        }

        return $data;
    }

    private function submitForReview(Property $listing, PropertyOwner $owner, string $availability): void
    {
        $time = now();
        $listing->forceFill([
            'publication_consent_at' => $time,
            'publication_consent_note' => 'Disetujui oleh pemilik melalui O03.',
            'publication_consent_revoked_at' => null,
            'whatsapp_consent_at' => $time,
            'whatsapp_consent_note' => 'Disetujui oleh pemilik melalui O03.',
            'whatsapp_consent_revoked_at' => null,
            'whatsapp_consented_number' => $owner->whatsapp_number,
            'publication_status' => PublicationStatus::Pending,
            'requested_availability_status' => $availability,
            'submission_version' => $listing->submission_version + 1,
        ]);
    }

    private function applyConsents(Property $listing, array $fields, ?PropertyOwner $owner, bool $ownerChanged): void
    {
        foreach (self::CONSENTS as $kind) {
            $at = $kind.'_consent_at';
            $note = $kind.'_consent_note';
            $revoked = $kind.'_consent_revoked_at';
            $input = $fields[$kind];
            if ($input['allowed']) {
                // Keep original seconds on an unchanged record displayed as local minutes.
                $time = $this->hasConsent($listing, $kind) && ! $ownerChanged
                    && $listing->$at->copy()->timezone(self::LOCAL_TIMEZONE)->format('Y-m-d\TH:i') === $input['at']
                    ? $listing->$at
                    : CarbonImmutable::createFromFormat('!Y-m-d\TH:i', $input['at'], self::LOCAL_TIMEZONE)->utc();
                $listing->forceFill([$at => $time, $note => trim($input['note']), $revoked => null]);
                if ($kind === 'whatsapp') {
                    $listing->whatsapp_consented_number = $owner->whatsapp_number;
                } elseif ($kind === 'location') {
                    $listing->location_consented_latitude = $listing->latitude;
                    $listing->location_consented_longitude = $listing->longitude;
                }
            } elseif ($ownerChanged) {
                $listing->forceFill([$at => null, $note => null, $revoked => null]);
                if ($kind === 'whatsapp') {
                    $listing->whatsapp_consented_number = null;
                } elseif ($kind === 'location') {
                    $listing->location_consented_latitude = null;
                    $listing->location_consented_longitude = null;
                }
            } elseif ($listing->$at && ! $listing->$revoked) {
                $listing->$revoked = now()->max($listing->$at);
            }
        }
    }

    private function hasConsent(Property $listing, string $kind): bool
    {
        return match ($kind) {
            'location' => ! $listing->location_is_demo && $listing->publicCoordinates() !== null,
            'whatsapp' => $listing->hasWhatsappConsent(),
            'publication' => $listing->hasPublicationConsent(),
        };
    }

    private function savePhotos(Property $listing, bool $publish, StorePropertyPhoto $store, array &$written): array
    {
        $existing = $listing->images->keyBy('id');
        if (count($this->photos) > self::PHOTO_LIMIT || ($publish && $this->photos === [])) {
            throw ValidationException::withMessages(['photos' => static::OWNER_EDITOR
                ? 'Pengajuan memerlukan satu sampai lima foto properti.'
                : 'Publikasi memerlukan satu sampai lima foto properti.']);
        }

        $ordered = [];
        foreach ($this->photos as $photo) {
            if ($photo instanceof TemporaryUploadedFile) {
                validator(['photos' => $photo], ['photos' => $this->photoRules()])->validate();
                $written[] = $path = $store($photo);
                $ordered[] = ['image_path' => $path];
            } else {
                $image = $existing->get($photo);
                abort_unless($image, 404);
                if ($publish && $image->storedMimeType() === null) {
                    throw ValidationException::withMessages(['photos' => 'Ganti foto tersimpan yang tidak tersedia atau tidak valid.']);
                }
                $ordered[] = $image->only(['id', 'image_path', 'created_at']);
            }
        }

        if ($this->photos === $existing->keys()->all()) {
            return [];
        }

        // Reinsert retained rows at their new positions while preserving their URLs.
        $listing->images()->delete();
        foreach ($ordered as $index => $data) {
            $listing->images()->forceCreate($data + ['sort_order' => $index + 1]);
        }

        return $existing->pluck('image_path')->diff(array_column($ordered, 'image_path'))->all();
    }

    private function deleteFiles(array $files): void
    {
        $disk = Storage::disk('local');
        foreach (array_unique($files) as $path) {
            try {
                if (! PropertyImage::where('image_path', $path)->exists() && ! $disk->delete($path)) {
                    logger()->warning('Cleanup foto properti gagal.', ['path' => $path]);
                }
            } catch (Throwable $error) {
                report($error);
            }
        }
    }

    private function photoRules(): array
    {
        return ['required', 'file', 'image', 'mimetypes:'.implode(',', PropertyImage::MIME_TYPES), 'max:2048'];
    }

    private function discardUploads(array $photos): void
    {
        foreach ($photos as $photo) {
            if ($photo instanceof TemporaryUploadedFile) {
                $photo->delete();
            }
        }
    }

    protected function selectOwner(mixed $value): void
    {
        $this->ownerNumber = is_numeric($value) ? PropertyOwner::whereKey($value)->value('whatsapp_number') : null;
        foreach (self::CONSENTS as $kind) {
            $this->form[$kind] = self::CONSENT_INPUT;
        }
    }

    private function clearUnsupportedRooms(): void
    {
        $category = is_numeric($this->form['category']) ? PropertyCategory::find($this->form['category']) : null;
        if (! $category?->supportsRooms()) {
            $this->form['bedrooms'] = $this->form['bathrooms'] = '';
        }
    }

    private function validateMasterData(Property $listing, array $fields): array
    {
        if ($fields['category'] !== null) {
            $category = PropertyCategory::whereKey($fields['category'])->sharedLock()->first();
            if (! $category || (! $category->is_active && $category->id !== $listing->property_category_id)) {
                throw ValidationException::withMessages(['form.category' => 'Pilih kategori yang masih aktif.']);
            }
        }

        $current = $listing->exists ? $listing->facilities->modelKeys() : [];
        $selected = array_map('intval', $fields['facilities']);
        $entries = Facility::whereKey(array_unique(array_merge($current, $selected)))->orderBy('id')->sharedLock()->get();
        $allowed = $entries->filter(fn (Facility $entry) => $entry->is_active || in_array($entry->id, $current, true))->modelKeys();
        if (array_diff($selected, $allowed)) {
            throw ValidationException::withMessages(['form.facilities' => 'Pilih fasilitas yang masih aktif.']);
        }

        return array_merge($selected, $entries->where('is_active', false)->modelKeys());
    }

    private function revisionOf(Property $listing): string
    {
        return hash('sha256', serialize([
            $listing->getRawOriginal(), $listing->images->modelKeys(),
            $listing->facilities->sortBy('id')->values()->modelKeys(),
            $listing->reviews()->max('id'),
        ]));
    }

    private function tabFor(string $field): string
    {
        return match (explode('.', $field)[1] ?? $field) {
            'district', 'village', 'address', 'latitude', 'longitude', 'location', 'location_consent' => 'location',
            'bedrooms', 'bathrooms', 'facilities' => 'features',
            'photos', 'uploads' => 'photos',
            'publication', 'whatsapp' => 'publication',
            default => 'general',
        };
    }

    private function canSaveDraft(Property $listing): bool
    {
        return ! $listing->exists || $listing->publication_status === PublicationStatus::Draft
            || (! static::OWNER_EDITOR && $listing->publication_status === PublicationStatus::Published);
    }

    private function editableListings(): Builder
    {
        return Property::query()->when(static::OWNER_EDITOR,
            fn ($query) => $query->whereRelation('owner', 'user_id', auth()->id()));
    }

    private function reviewNote(): ?string
    {
        if (! static::OWNER_EDITOR || $this->listing?->publication_status !== PublicationStatus::RevisionRequired) {
            return null;
        }

        $review = $this->listing->reviews()->where('submission_version', $this->listing->submission_version)
            ->where('decision', PublicationStatus::RevisionRequired->value)->first();
        if ($review) {
            $review->setRelation('property', $this->listing);
            Gate::authorize('view', $review);
        }

        return $review?->notes;
    }

    private function indexRoute(): string
    {
        return static::OWNER_EDITOR ? 'owner.properties.index' : 'admin.properties.index';
    }
}
