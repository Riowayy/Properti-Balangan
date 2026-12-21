<?php

namespace App\Livewire;

use App\Models\Property;
use App\Models\PropertyCategory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class HomePreview extends Component
{
    public string $district = 'semua';

    public string $category = 'semua';

    public string $period = 'semua';

    public function render(): View
    {
        return view('livewire.home-preview', [
            'categories' => PropertyCategory::publicOptions(),
            'previews' => Property::visibleToPublic()
                ->with(['category', 'village.district', 'primaryImage'])
                ->latest('published_at')->latest('id')->limit(6)->get(),
        ]);
    }
}
