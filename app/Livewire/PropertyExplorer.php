<?php

namespace App\Livewire;

use App\Enums\RentalPeriod;
use App\Models\District;
use App\Models\PropertyCategory;
use App\Queries\PublicPropertyMap;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

class PropertyExplorer extends Component
{
    public const CATEGORIES = ['Rumah' => 'o-home', 'Kos' => 'o-building-office-2', 'Ruko' => 'o-building-storefront', 'Tanah' => 'o-map'];

    public $district = '';

    public $village = '';

    public $category = '';

    public $period = '';

    public $minimum = null;

    public $maximum = null;

    public bool $drawer = false;

    #[Locked]
    public array $applied = [];

    #[Computed]
    public function districts()
    {
        return District::orderBy('name')->with(['villages' => fn ($query) => $query->where('is_active', true)->orderBy('name')])->get();
    }

    #[Computed]
    public function villages()
    {
        return $this->districts->firstWhere('code', $this->district)?->villages ?? collect();
    }

    #[Computed]
    public function categories()
    {
        return PropertyCategory::whereIn('name', array_keys(self::CATEGORIES))->orderBy('name')->get();
    }

    #[Computed]
    public function results(): array
    {
        $filters = $this->applied;
        $filters['period'] = RentalPeriod::tryFrom($filters['period'] ?? '');

        return app(PublicPropertyMap::class)->get(...$filters);
    }

    public function updatedDistrict(): void
    {
        $this->village = '';
    }

    public function apply(): void
    {
        $values = $this->validate([
            'district' => ['nullable', Rule::in($this->districts->pluck('code'))],
            'village' => ['nullable', Rule::in($this->villages->pluck('code'))],
            'category' => ['nullable', 'integer', Rule::in($this->categories->modelKeys())],
            'period' => ['required_with:minimum,maximum', 'nullable', Rule::enum(RentalPeriod::class)],
            'minimum' => ['nullable', 'integer', 'min:0', 'max:999999999999999'],
            'maximum' => ['nullable', 'integer', 'min:0', 'max:999999999999999', Rule::when(filled($this->minimum), 'gte:minimum')],
        ], [
            'period.required_with' => 'Pilih periode untuk membandingkan harga sewa.',
            'maximum.gte' => 'Harga maksimum harus sama dengan atau lebih besar dari minimum.',
            'village.in' => 'Pilih desa atau kelurahan aktif dari kecamatan yang dipilih.',
        ], ['period' => 'periode', 'minimum' => 'harga minimum', 'maximum' => 'harga maksimum']);

        $this->applied = [
            'districtCode' => $values['district'] ?: null,
            'villageCode' => $values['village'] ?: null,
            'categoryId' => $values['category'] ?: null,
            'period' => $values['period'] ?: null,
            'minimum' => filled($values['minimum']) ? (int) $values['minimum'] : null,
            'maximum' => filled($values['maximum']) ? (int) $values['maximum'] : null,
        ];
        $this->refreshMap();
    }

    public function clearFilters(): void
    {
        $this->reset('district', 'village', 'category', 'period', 'minimum', 'maximum', 'applied');
        $this->resetValidation();
        $this->refreshMap();
    }

    private function refreshMap(): void
    {
        $this->drawer = false;
        $this->dispatch('p06-results', markers: $this->results['markers'], district: $this->applied['districtCode'] ?? null, village: $this->applied['villageCode'] ?? null);
    }

    public function render()
    {
        return view('livewire.property-explorer');
    }
}
