<?php

namespace App\Livewire\Admin;

use App\Actions\CreatePropertyOwner;
use App\Actions\ManageOwnerAccount;
use App\Models\PropertyOwner;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class OwnerIndex extends Component
{
    use WithPagination;

    public const STATUSES = ['active' => 'Aktif', 'inactive' => 'Nonaktif', 'unlinked' => 'Tanpa Akun'];

    public string $search = '';

    public string $status = '';

    #[Locked]
    public array $filters = ['search' => '', 'status' => ''];

    public bool $adding = false;

    public string $name = '';

    public string $whatsapp_number = '';

    public ?string $email = null;

    public bool $createAccount = false;

    #[Locked]
    public string $notice = '';

    public function boot(): void
    {
        Gate::authorize('viewAny', PropertyOwner::class);
    }

    public function applyFilters(): void
    {
        $this->filters = $this->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(self::STATUSES))],
        ]);
        $this->resetValidation(['search', 'status']);
        $this->resetPage();
    }

    public function startAdding(): void
    {
        Gate::authorize('create', PropertyOwner::class);
        $this->reset('name', 'whatsapp_number', 'email', 'createAccount');
        $this->resetValidation();
        $this->adding = true;
    }

    public function saveOwner(CreatePropertyOwner $create, ManageOwnerAccount $accounts): void
    {
        $account = DB::transaction(function () use ($create, $accounts) {
            $owner = $create($this->only('name', 'whatsapp_number', 'email'));

            return $this->createAccount ? $accounts->create($owner, $this->email) : null;
        }, 3);

        $this->resetValidation(['name', 'whatsapp_number', 'email']);
        $this->adding = false;
        $this->resetPage();
        $this->notice = $account ? 'Pemilik dan akun tersimpan. '.$accounts->sendLink($account) : 'Pemilik tersimpan.';
    }

    public function render(): View
    {
        $stats = PropertyOwner::query()
            ->leftJoin('users', 'users.id', '=', 'property_owners.user_id')
            ->selectRaw('COUNT(*) AS total, COUNT(CASE WHEN users.is_active = 1 THEN 1 END) AS active,
                COUNT(CASE WHEN users.is_active = 0 THEN 1 END) AS inactive')
            ->toBase()->first();

        $query = PropertyOwner::query()->with('user:id,email,is_active')->withCount('properties');
        $term = trim($this->filters['search'] ?? '');
        $status = $this->filters['status'] ?? '';
        if ($term !== '') {
            $pattern = '%'.addcslashes($term, '\\%_').'%';
            $query->where(fn ($rows) => $rows->whereLike('name', $pattern)
                ->orWhereLike('email', $pattern)->orWhereLike('whatsapp_number', $pattern)
                ->orWhereHas('user', fn ($users) => $users->whereLike('email', $pattern)));
        }

        match ($status) {
            'active' => $query->whereRelation('user', 'is_active', true),
            'inactive' => $query->whereRelation('user', 'is_active', false),
            'unlinked' => $query->whereNull('user_id'),
            default => null,
        };

        return view('livewire.admin.owner-index', [
            'owners' => $query->orderBy('name')->orderBy('id')
                ->paginate(10, total: $term === '' && $status === '' ? $stats->total : null),
            'stats' => [
                'Total Pemilik' => $stats->total,
                'Akun Aktif' => $stats->active,
                'Akun Nonaktif' => $stats->inactive,
            ],
        ])->layout('components.layouts.admin', ['title' => 'Kelola Pemilik']);
    }
}
