<?php

namespace App\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class HomePreview extends Component
{
    public string $district = 'semua';

    public string $category = 'semua';

    public string $period = 'semua';

    public function render(): View
    {
        return view('livewire.home-preview');
    }
}
