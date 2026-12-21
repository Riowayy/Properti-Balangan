<?php

namespace App\Livewire\Admin;

use App\Enums\PublicationStatus;
use App\Models\ListingReview;
use App\Models\Property;
use App\Models\PropertyCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class ReviewIndex extends Component
{
    use WithPagination;

    #[Locked]
    public bool $history = false;

    public string $search = '';

    public string $category = '';

    public string $sort = 'asc';

    #[Locked]
    public array $filters = [];

    public bool $previewOpen = false;

    #[Locked]
    public ?int $previewId = null;

    public function boot(): void
    {
        Gate::authorize('access-admin');
        Gate::authorize('viewAny', Property::class);
    }

    public function mount(): void
    {
        $this->history = request()->routeIs('admin.reviews.history');
        $this->sort = $this->history ? 'desc' : 'asc';
    }

    public function applyFilters(): void
    {
        $this->filters = $this->validate([
            'search' => ['string', 'max:100'],
            'category' => ['nullable', 'integer', Rule::exists(PropertyCategory::class, 'id')],
            'sort' => ['required', Rule::in(['asc', 'desc'])],
        ]);
        $this->resetPage();
    }

    public function preview(int $id): void
    {
        $this->authorizeEntry($this->entry($id));
        $this->previewId = $id;
        $this->previewOpen = true;
    }

    public function render(): View
    {
        $pending = Property::where('publication_status', PublicationStatus::Pending);
        $history = ListingReview::query();
        $query = $this->history ? clone $history : clone $pending;
        $relations = ['category:id,name', 'owner:id,name', 'village:id,name,district_id', 'village.district:id,name'];
        $direction = $this->filters['sort'] ?? ($this->history ? 'desc' : 'asc');

        if ($this->history) {
            $query->select(['id', 'property_id', 'decision', 'created_at'])
                ->whereHas('property', fn (Builder $property) => $this->filter($property))
                ->with([
                    'property:id,title,property_owner_id,property_category_id,village_id',
                    ...array_map(fn (string $relation) => 'property.'.$relation, $relations),
                ]);
        } else {
            $this->filter($query);
            $query->select(['id', 'title', 'property_owner_id', 'property_category_id', 'village_id', 'updated_at'])
                ->with($relations);
        }

        $preview = $this->previewOpen && $this->previewId ? $this->entry($this->previewId) : null;
        if ($preview) {
            $this->authorizeEntry($preview);
            ($preview instanceof ListingReview ? $preview->property : $preview)
                ->load([...$relations, 'primaryImage']);
        }

        $pendingCount = $pending->count();
        $historyCount = $history->whereHas('property')->count();
        $unfiltered = blank($this->filters['search'] ?? null) && blank($this->filters['category'] ?? null);
        $total = $this->history ? $historyCount : $pendingCount;

        return view('livewire.admin.review-index', [
            'rows' => $query->orderBy($this->history ? 'created_at' : 'updated_at', $direction)
                ->orderBy('id', $direction)->paginate(10, total: $unfiltered ? $total : null),
            'pendingCount' => $pendingCount,
            'historyCount' => $historyCount,
            'categories' => PropertyCategory::orderBy('name')->get(['id', 'name']),
            'preview' => $preview,
        ])->layout('components.layouts.admin', ['title' => 'Pemeriksaan']);
    }

    private function filter(Builder $query): void
    {
        $search = trim($this->filters['search'] ?? '');
        if ($search !== '') {
            $query->matchingTitleOrOwner($search);
        }
        if ($category = $this->filters['category'] ?? null) {
            $query->where('property_category_id', $category);
        }
    }

    private function entry(int $id): Property|ListingReview
    {
        return $this->history
            ? ListingReview::whereHas('property')->with('property')->findOrFail($id)
            : Property::where('publication_status', PublicationStatus::Pending)->findOrFail($id);
    }

    private function authorizeEntry(Property|ListingReview $entry): void
    {
        Gate::authorize($entry instanceof ListingReview ? 'view' : 'review', $entry);
    }
}
