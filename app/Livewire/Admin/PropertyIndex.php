<?php

namespace App\Livewire\Admin;

use App\Enums\AvailabilityStatus;
use App\Enums\PublicationStatus;
use App\Models\District;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Queries\AdminPropertyTotals;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class PropertyIndex extends Component
{
    use WithPagination;

    private const FILTERS = [
        'search' => '',
        'category' => '',
        'district' => '',
        'availability' => '',
        'sort' => 'latest',
    ];

    public const STATUSES = [
        'all' => 'Semua',
        'draft' => 'Draft',
        'pending' => 'Pending',
        'revision_required' => 'Revisi',
        'published' => 'Published',
    ];

    public array $filters = self::FILTERS;

    #[Locked]
    public array $applied = self::FILTERS;

    #[Locked]
    public string $status = 'all';

    public bool $detailOpen = false;

    #[Locked]
    public ?int $detailId = null;

    public bool $deleteOpen = false;

    #[Locked]
    public ?int $deleteId = null;

    #[Locked]
    public string $notice = '';

    public function boot(): void
    {
        Gate::authorize('access-admin');
        Gate::authorize('viewAny', Property::class);
    }

    public function selectStatus(string $status): void
    {
        abort_unless(array_key_exists($status, self::STATUSES), 422);
        $this->status = $status;
        $this->resetPage();
    }

    public function applyFilters(): void
    {
        $validated = $this->validate([
            'filters' => ['required', 'array:search,category,district,availability,sort'],
            'filters.search' => ['nullable', 'string', 'max:100'],
            'filters.category' => ['nullable', 'integer', Rule::exists(PropertyCategory::class, 'id')],
            'filters.district' => ['nullable', 'integer', Rule::exists(District::class, 'id')],
            'filters.availability' => ['nullable', Rule::enum(AvailabilityStatus::class)],
            'filters.sort' => ['required', Rule::in(['latest', 'oldest'])],
        ], [], [
            'filters.search' => 'pencarian',
            'filters.category' => 'kategori',
            'filters.district' => 'kecamatan',
            'filters.availability' => 'ketersediaan',
            'filters.sort' => 'urutan',
        ]);

        $this->applied = array_replace(self::FILTERS, $validated['filters']);
        $this->applied['search'] = trim($this->applied['search'] ?? '');
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->filters = $this->applied = self::FILTERS;
        $this->status = 'all';
        $this->resetValidation();
        $this->resetPage();
    }

    public function inspect(int $id): void
    {
        $property = Property::findOrFail($id);
        Gate::authorize('view', $property);
        $this->detailId = $property->id;
        $this->detailOpen = true;
    }

    public function requestDelete(int $id): void
    {
        $property = Property::findOrFail($id);
        Gate::authorize('delete', $property);
        $this->deleteId = $property->id;
        $this->deleteOpen = true;
        $this->notice = '';
    }

    public function deleteProperty(): void
    {
        abort_unless($this->deleteOpen && $this->deleteId !== null, 404);

        $deleted = DB::transaction(function (): bool {
            $property = Property::lockForUpdate()->find($this->deleteId);
            if ($property === null) {
                return false;
            }

            Gate::authorize('delete', $property);

            // The schema requires both deletion fields to change in the same write.
            return $property->forceFill([
                'deleted_at' => now(),
                'deleted_by' => auth()->id(),
            ])->save();
        });

        if ($this->detailId === $this->deleteId) {
            $this->reset('detailOpen', 'detailId');
        }
        $this->reset('deleteOpen', 'deleteId');
        $this->resetPage();
        $this->notice = $deleted ? 'Penawaran dihapus dari daftar.' : 'Penawaran sudah tidak tersedia.';
    }

    public function render(): View
    {
        $totals = AdminPropertyTotals::get();
        $counts = ['all' => $totals['total']] + $totals['statuses'];
        $unfiltered = $this->applied['search'] === '' && ! $this->applied['category']
            && ! $this->applied['district'] && ! $this->applied['availability'];
        $detail = $this->detailOpen ? Property::with(['category', 'owner', 'village.district', 'primaryImage', 'facilities'])->find($this->detailId) : null;
        $deletion = $this->deleteOpen ? Property::find($this->deleteId) : null;
        if ($detail) {
            Gate::authorize('view', $detail);
        }
        if ($deletion) {
            Gate::authorize('delete', $deletion);
        }

        return view('livewire.admin.property-index', [
            'stats' => [
                'Total Penawaran' => $totals['total'],
                'Sedang Tayang' => $totals['visible'],
                'Tersewa' => $totals['rented'],
            ],
            'statuses' => self::STATUSES,
            'counts' => $counts,
            'categories' => PropertyCategory::orderBy('name')->get(['id', 'name']),
            'districts' => District::orderBy('name')->get(['id', 'name']),
            'properties' => $this->listQuery()->paginate(10, total: $unfiltered ? ($counts[$this->status] ?? 0) : null),
            'detail' => $detail,
            'detailVisible' => $detail && Property::visibleToPublic()->whereKey($detail->id)->exists(),
            'deletion' => $deletion,
        ])->layout('components.layouts.admin', ['title' => 'Kelola Penawaran']);
    }

    private function listQuery(): Builder
    {
        $query = Property::query()
            ->select(['id', 'title', 'property_category_id', 'property_owner_id', 'village_id',
                'rental_price', 'rental_period', 'publication_status', 'availability_status'])
            ->with(['category:id,name', 'owner:id,name', 'village:id,name,district_id', 'village.district:id,name', 'primaryImage:id,property_id']);
        if ($this->status !== 'all') {
            $query->where('publication_status', PublicationStatus::from($this->status));
        }
        if ($this->applied['search'] !== '') {
            $keyword = '%'.addcslashes($this->applied['search'], '\\%_').'%';
            $query->where(fn (Builder $search) => $search->where('title', 'like', $keyword)
                ->orWhereHas('owner', fn (Builder $owner) => $owner->where('name', 'like', $keyword)));
        }
        if ($this->applied['category']) {
            $query->where('property_category_id', $this->applied['category']);
        }
        if ($this->applied['district']) {
            $query->whereRelation('village', 'district_id', $this->applied['district']);
        }
        if ($this->applied['availability']) {
            $query->where('availability_status', $this->applied['availability']);
        }
        $direction = $this->applied['sort'] === 'oldest' ? 'asc' : 'desc';

        return $query->orderBy('created_at', $direction)->orderBy('id', $direction);
    }
}
