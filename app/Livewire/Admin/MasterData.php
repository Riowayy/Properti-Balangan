<?php

namespace App\Livewire\Admin;

use App\Models\Facility;
use App\Models\PropertyCategory;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class MasterData extends Component
{
    use WithPagination;

    private const ICONS = [
        'o-home' => 'Rumah', 'o-home-modern' => 'Bangunan', 'o-building-office-2' => 'Gedung',
        'o-building-storefront' => 'Toko', 'o-map' => 'Lahan / akses', 'o-key' => 'Kunci',
        'o-wifi' => 'Wi-Fi', 'o-fire' => 'Dapur', 'o-sun' => 'Pendingin',
        'o-archive-box' => 'Perabot', 'o-shield-check' => 'Keamanan', 'o-trash' => 'Sampah',
        'o-truck' => 'Parkir', 'o-bolt' => 'Listrik', 'o-check-circle' => 'Fasilitas',
    ];

    #[Locked]
    public string $tab = 'categories';

    public string $search = '';

    public string $status = '';

    #[Locked]
    public array $filters = ['search' => '', 'status' => ''];

    public bool $editing = false;

    public bool $confirming = false;

    #[Locked]
    public ?int $editingId = null;

    #[Locked]
    public ?int $statusId = null;

    public string $name = '';

    public string $icon = '';

    #[Locked]
    public string $notice = '';

    public function boot(): void
    {
        Gate::authorize('access-admin');
    }

    public function selectTab(string $tab): void
    {
        abort_unless(in_array($tab, ['categories', 'facilities'], true), 404);
        $this->tab = $tab;
        $this->reset('search', 'status', 'filters', 'editing', 'confirming', 'editingId', 'statusId');
        $this->resetValidation();
        $this->resetPage();
    }

    public function applyFilters(): void
    {
        $this->filters = $this->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);
        $this->resetPage();
        $this->resetValidation(['search', 'status']);
    }

    public function openEditor(?int $id = null): void
    {
        $model = $this->model();
        $entry = $id === null ? null : $model::findOrFail($id);
        $entry ? Gate::authorize('update', $entry) : Gate::authorize('create', $model);

        $this->resetValidation();
        $this->editingId = $entry?->id;
        $this->name = $entry?->name ?? '';
        $this->icon = $entry?->icon ?? ($this->tab === 'categories' ? 'o-home' : 'o-check-circle');
        $this->editing = true;
    }

    public function save(): void
    {
        $model = $this->model();
        $entry = $this->editingId === null ? new $model : $model::findOrFail($this->editingId);
        $entry->exists ? Gate::authorize('update', $entry) : Gate::authorize('create', $model);
        $this->name = trim($this->name);
        $unique = Rule::unique($model)->ignore($entry->id);
        $rules = ['required', 'string', 'max:100', $unique];
        if ($this->tab === 'categories') {
            $rules[] = 'not_regex:/^semua$/i';
        }
        $values = $this->validate([
            'name' => $rules,
            'icon' => ['required', Rule::in(array_keys(self::ICONS))],
        ], [
            'name.unique' => 'Nama sudah digunakan.',
            'name.not_regex' => 'Nama Semua dipakai untuk pilihan filter.',
            'icon.in' => 'Pilih ikon dari koleksi yang tersedia.',
        ], ['name' => 'nama', 'icon' => 'ikon']);

        try {
            $entry->forceFill($values + ($entry->exists ? [] : ['is_active' => true]))->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['name' => 'Nama sudah digunakan.']);
        }

        $this->resetValidation();
        $this->editing = false;
        $this->notice = 'Data tersimpan.';
    }

    public function requestStatus(int $id): void
    {
        $entry = $this->model()::findOrFail($id);
        Gate::authorize('update', $entry);
        $this->statusId = $entry->id;
        $this->confirming = true;
    }

    public function setStatus(bool $active): void
    {
        $changed = DB::transaction(function () use ($active): bool {
            $entry = $this->model()::lockForUpdate()->findOrFail($this->statusId);
            Gate::authorize('update', $entry);
            if ($entry->is_active === $active) {
                return false;
            }

            $entry->forceFill([
                'is_active' => $active,
                'icon' => $entry->icon ?? ($this->tab === 'categories' ? 'o-home' : 'o-check-circle'),
            ])->save();

            return true;
        }, 3);

        $this->reset('confirming', 'statusId');
        $this->resetPage();
        $this->notice = $changed ? ($active ? 'Data diaktifkan.' : 'Data dinonaktifkan.') : 'Status sudah diperbarui.';
    }

    public function render(): View
    {
        $model = $this->model();
        Gate::authorize('viewAny', $model);
        $search = trim($this->filters['search'] ?? '');
        $status = $this->filters['status'] ?? '';
        $categoryCount = PropertyCategory::count();
        $facilityCount = Facility::count();
        $total = $this->tab === 'categories' ? $categoryCount : $facilityCount;
        $entries = $model::query()->withCount('properties')
            ->when($search !== '', fn ($query) => $query->whereLike('name', '%'.addcslashes($search, '\\%_').'%'))
            ->when($status !== '', fn ($query) => $query->where('is_active', $status === 'active'))
            ->orderBy('id')->paginate(16, total: $search === '' && $status === '' ? $total : null);

        return view('livewire.admin.master-data', [
            'entries' => $entries,
            'target' => $this->confirming ? $model::findOrFail($this->statusId) : null,
            'icons' => self::ICONS,
            'stats' => ['Total Kategori' => $categoryCount, 'Total Fasilitas' => $facilityCount],
        ])->layout('components.layouts.admin', ['title' => 'Kategori & Fasilitas']);
    }

    private function model(): string
    {
        return $this->tab === 'categories' ? PropertyCategory::class : Facility::class;
    }
}
