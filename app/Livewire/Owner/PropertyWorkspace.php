<?php

namespace App\Livewire\Owner;

use App\Enums\PublicationStatus;
use App\Models\Property;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Locked;
use Livewire\Component;

abstract class PropertyWorkspace extends Component
{
    #[Locked]
    public ?int $propertyId = null;

    public bool $detailOpen = false;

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
        $this->detailOpen = true;
    }

    protected function counts(): Collection
    {
        return $this->properties()->selectRaw('publication_status, COUNT(*) AS total')
            ->groupBy('publication_status')->pluck('total', 'publication_status');
    }

    protected function statistics(Collection $counts): array
    {
        return [
            'Total Properti' => $counts->sum(),
            'Dipublikasikan' => $counts->get(PublicationStatus::Published->value, 0),
            'Menunggu Pemeriksaan' => $counts->get(PublicationStatus::Pending->value, 0),
            'Perlu Revisi' => $counts->get(PublicationStatus::RevisionRequired->value, 0),
        ];
    }

    protected function propertyDetail(): array
    {
        $detail = null;
        $revision = null;
        if ($this->detailOpen && $this->propertyId !== null) {
            $detail = $this->properties()->with(['village.district', 'primaryImage', 'category'])->find($this->propertyId);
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

        return compact('detail', 'revision');
    }

    protected function properties(): Builder
    {
        return Property::whereRelation('owner', 'user_id', auth()->id());
    }
}
