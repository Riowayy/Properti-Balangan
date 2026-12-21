<?php

namespace App\Livewire\Admin;

use App\Actions\ManageOwnerAccount;
use App\Enums\AvailabilityStatus;
use App\Enums\PublicationStatus;
use App\Models\Property;
use App\Models\PropertyOwner;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class OwnerDetail extends Component
{
    use WithPagination;

    #[Locked]
    public int $ownerId;

    #[Locked]
    public string $tab = 'properties';

    public bool $editing = false;

    public bool $creating = false;

    public string $name = '';

    public string $whatsapp_number = '';

    public ?string $email = null;

    public bool $confirmedNumber = false;

    #[Locked]
    public string $notice = '';

    public function boot(): void
    {
        Gate::authorize('access-admin');
    }

    public function mount(PropertyOwner $owner): void
    {
        Gate::authorize('view', $owner);
        $this->ownerId = $owner->id;
    }

    public function startEditing(): void
    {
        $owner = $this->owner('update');
        $this->resetValidation();
        $this->name = $owner->name;
        $this->whatsapp_number = $owner->whatsapp_number;
        $this->email = $owner->contactEmail();
        $this->confirmedNumber = false;
        $this->editing = true;
    }

    public function selectTab(string $tab): void
    {
        abort_unless(in_array($tab, ['properties', 'account'], true), 404);
        $this->tab = $tab;
    }

    public function saveContact(ManageOwnerAccount $accounts): void
    {
        $accounts->updateContact($this->owner('update'), $this->only('name', 'email', 'whatsapp_number'), $this->confirmedNumber);
        $this->resetValidation();
        $this->editing = false;
        $this->notice = 'Data pemilik tersimpan.';
    }

    public function startCreatingAccount(): void
    {
        $owner = $this->owner('update');
        abort_if($owner->user_id !== null, 409);
        $this->resetValidation();
        $this->email = $owner->email;
        $this->creating = true;
    }

    public function createAccount(ManageOwnerAccount $accounts): void
    {
        $account = $accounts->create($this->owner('update'), $this->email);
        $this->resetValidation('email');
        $this->creating = false;
        $this->notice = 'Akun pemilik tersimpan. '.$accounts->sendLink($account);
    }

    public function setAccountActive(bool $active, ManageOwnerAccount $accounts): void
    {
        $accounts->setActive($this->owner('update'), $active);
        $this->notice = $active ? 'Akun diaktifkan.' : 'Akun dinonaktifkan dan akses sesi dicabut.';
    }

    public function sendPasswordLink(bool $reset, ManageOwnerAccount $accounts): void
    {
        $this->notice = $accounts->sendLink($this->owner('update')->user()->firstOrFail(), $reset);
    }

    public function render(): View
    {
        Gate::authorize('viewAny', Property::class);
        $owner = $this->owner()->loadCount([
            'properties',
            'properties as public_count' => fn ($query) => $query->visibleToPublic(),
            'properties as rented_count' => fn ($query) => $query->where('availability_status', AvailabilityStatus::Rented),
            'properties as draft_count' => fn ($query) => $query->where('publication_status', PublicationStatus::Draft),
        ]);

        return view('livewire.admin.owner-detail', [
            'owner' => $owner,
            'properties' => $this->tab === 'properties'
                ? $owner->properties()
                    ->with(['primaryImage:id,property_id', 'village:id,district_id', 'village.district:id,name'])
                    ->latest('id')->paginate(8, [
                        'id', 'title', 'village_id', 'rental_price', 'rental_period', 'publication_status', 'availability_status',
                    ], total: $owner->properties_count)
                : null,
        ])->layout('components.layouts.admin', ['title' => 'Detail Pemilik']);
    }

    private function owner(string $ability = 'view'): PropertyOwner
    {
        $owner = PropertyOwner::with('user')->findOrFail($this->ownerId);
        Gate::authorize($ability, $owner);

        return $owner;
    }
}
