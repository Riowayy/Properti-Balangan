<?php

namespace App\Livewire\Owner;

use App\Enums\PublicationStatus;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.admin', ['ownerWorkspace' => true])]
#[Title('Dashboard Pemilik')]
class Dashboard extends PropertyWorkspace
{
    public bool $revisionsOpen = false;

    public function inspect(int $propertyId): void
    {
        parent::inspect($propertyId);
        $this->revisionsOpen = false;
    }

    public function render(): View
    {
        $properties = $this->properties()->latest()->latest('id');

        return view('livewire.owner.dashboard', [
            'stats' => $this->statistics($this->counts()),
            'recent' => (clone $properties)->with(['village.district', 'primaryImage'])->limit(3)->get(),
            'revisions' => $this->revisionsOpen
                ? $properties->where('publication_status', PublicationStatus::RevisionRequired)->get(['id', 'title'])
                : collect(),
            ...$this->propertyDetail(),
        ]);
    }
}
