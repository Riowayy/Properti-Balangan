<?php

namespace App\Livewire\Owner;

use App\Enums\PublicationStatus;
use App\Models\Property;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin', ['ownerWorkspace' => true])]
#[Title('Dashboard Pemilik')]
class Dashboard extends Component
{
    #[Locked]
    public ?int $propertyId = null;

    public bool $detailOpen = false;

    public bool $revisionsOpen = false;

    public function boot(): void
    {
        Gate::authorize('access-owner');
        Gate::authorize('viewAny', Property::class);
        Gate::authorize('view', auth()->user());
    }

    public function inspect(int $propertyId): void
    {
        $property = $this->properties()->findOrFail($propertyId);
        Gate::authorize('view', $property);

        $this->propertyId = $property->id;
        $this->revisionsOpen = false;
        $this->detailOpen = true;
    }

    public function render(): View
    {
        $properties = $this->properties();
        $counts = (clone $properties)->selectRaw('publication_status, COUNT(*) AS total')
            ->groupBy('publication_status')->pluck('total', 'publication_status');
        $stats = [
            'Total Properti' => $counts->sum(),
            'Dipublikasikan' => $counts->get(PublicationStatus::Published->value, 0),
            'Menunggu Pemeriksaan' => $counts->get(PublicationStatus::Pending->value, 0),
            'Perlu Revisi' => $counts->get(PublicationStatus::RevisionRequired->value, 0),
        ];
        $properties->latest()->latest('id');

        $detail = null;
        $revision = null;
        if ($this->detailOpen && $this->propertyId !== null) {
            $detail = $this->properties()->with(['village.district', 'primaryImage'])->find($this->propertyId);
            if ($detail !== null) {
                Gate::authorize('view', $detail);

                if ($detail->publication_status === PublicationStatus::RevisionRequired) {
                    $revision = $detail->reviews()->where('submission_version', $detail->submission_version)
                        ->where('decision', PublicationStatus::RevisionRequired->value)->first();
                    if ($revision !== null) {
                        $revision->setRelation('property', $detail);
                        Gate::authorize('view', $revision);
                    }
                }
            }
        }

        return view('livewire.owner.dashboard', [
            'stats' => $stats,
            'recent' => (clone $properties)->with(['village.district', 'primaryImage'])->limit(3)->get(),
            'revisions' => $this->revisionsOpen
                ? (clone $properties)->where('publication_status', PublicationStatus::RevisionRequired)->get(['id', 'title'])
                : collect(),
            'detail' => $detail,
            'revision' => $revision,
        ]);
    }

    private function properties(): Builder
    {
        return Property::whereRelation('owner', 'user_id', auth()->id());
    }
}
