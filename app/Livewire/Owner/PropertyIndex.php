<?php

namespace App\Livewire\Owner;

use App\Enums\PublicationStatus;
use App\Models\District;
use App\Models\PropertyCategory;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Session;
use Livewire\Attributes\Title;
use Livewire\WithPagination;

#[Layout('components.layouts.admin', ['ownerWorkspace' => true])]
#[Title('Kelola Penawaran')]
class PropertyIndex extends PropertyWorkspace
{
    use WithPagination;

    private const array STATUSES = [
        '' => 'Semua', 'draft' => 'Draf', 'pending' => 'Menunggu Pemeriksaan',
        'revision_required' => 'Perlu Revisi', 'published' => 'Dipublikasikan',
    ];

    #[Session]
    public string $viewMode = 'grid';

    public string $status = '';

    public string $search = '';

    public string $category = '';

    public string $district = '';

    public string $availability = '';

    public string $sort = 'latest';

    public function updated(string $name): void
    {
        if ($name === 'status') {
            $this->selectStatus($this->status);
        }

        if (in_array($name, ['search', 'category', 'district', 'availability', 'sort'], true)) {
            $this->resetPage();
        }
    }

    public function selectStatus(string $status): void
    {
        abort_unless(array_key_exists($status, self::STATUSES), 422);
        $this->status = $status;
        $this->resetPage();
    }

    public function selectView(string $mode): void
    {
        abort_unless(in_array($mode, ['grid', 'table'], true), 422);
        $this->viewMode = $mode;
    }

    public function resetFilters(): void
    {
        $this->reset('search', 'category', 'district', 'availability', 'sort', 'status');
        $this->resetPage();
    }

    public function render(): View
    {
        $counts = $this->counts();
        $query = $this->properties()->with(['category', 'village.district', 'primaryImage']);
        if ($status = PublicationStatus::tryFrom($this->status)) {
            $query->where('publication_status', $status);
        }
        $term = Str::limit(trim($this->search), 100, '');
        if ($term !== '') {
            $pattern = '%'.addcslashes($term, '\\%_').'%';
            $query->where(fn ($match) => $match->where('title', 'like', $pattern)
                ->orWhere('address', 'like', $pattern)
                ->orWhereRelation('village', 'name', 'like', $pattern)
                ->orWhereRelation('village.district', 'name', 'like', $pattern));
        }
        if (ctype_digit($this->category)) {
            $query->where('property_category_id', $this->category);
        }
        if (ctype_digit($this->district)) {
            $query->whereRelation('village', 'district_id', $this->district);
        }
        if (in_array($this->availability, ['available', 'rented'], true)) {
            $query->where('availability_status', $this->availability);
        }
        $direction = $this->sort === 'oldest' ? 'asc' : 'desc';

        return view('livewire.owner.property-index', [
            'stats' => $this->statistics($counts),
            'statusOptions' => collect(self::STATUSES)->map(fn ($name, $id) => compact('id', 'name'))->values(),
            'categories' => PropertyCategory::query()->orderBy('name')->get(['id', 'name']),
            'districts' => District::query()->orderBy('name')->get(['id', 'name']),
            'properties' => $query->orderBy('created_at', $direction)->orderBy('id', $direction)->paginate(9),
            ...$this->propertyDetail(),
        ]);
    }
}
