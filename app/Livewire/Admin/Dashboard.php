<?php

namespace App\Livewire\Admin;

use App\Enums\PublicationStatus;
use App\Models\District;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyOwner;
use App\Queries\AdminPropertyTotals;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Livewire\Attributes\Renderless;
use Livewire\Component;

class Dashboard extends Component
{
    public function boot(): void
    {
        Gate::authorize('access-admin');
    }

    public function render(): View
    {
        Gate::authorize('viewAny', Property::class);
        Gate::authorize('viewAny', PropertyOwner::class);
        Gate::authorize('view', auth()->user());

        $totals = AdminPropertyTotals::get();
        $statuses = [
            'Terbit' => PublicationStatus::Published,
            'Menunggu' => PublicationStatus::Pending,
            'Revisi' => PublicationStatus::RevisionRequired,
            'Draf' => PublicationStatus::Draft,
        ];
        $statusTotals = array_map(fn ($status) => (int) ($totals['statuses'][$status->value] ?? 0), $statuses);

        $statistics = [
            'Total Penawaran' => $totals['total'],
            'Menunggu Review' => $statusTotals['Menunggu'],
            'Sedang Tayang' => $totals['visible'],
            'Properti Tersewa' => $totals['rented'],
            'Perlu Revisi' => $statusTotals['Revisi'],
            'Total Pemilik' => PropertyOwner::count(),
        ];

        $month = now()->startOfMonth();
        $start = $month->copy()->subMonths(5);
        $monthly = Property::query()
            ->where('created_at', '>=', $start)
            ->where('created_at', '<', $month->addMonth())
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') AS month_key, COUNT(*) AS total")
            ->groupBy('month_key')->pluck('total', 'month_key');
        $trend = [];
        for ($offset = 0; $offset < 6; $offset++) {
            $date = $start->copy()->addMonths($offset)->locale('id');
            $trend[$date->translatedFormat('M')] = (int) ($monthly[$date->format('Y-m')] ?? 0);
        }

        $categories = PropertyCategory::query()->withCount('properties')
            ->orderBy('id')->pluck('properties_count', 'name')->all();
        $districts = District::query()->withCount('properties')
            ->orderByDesc('properties_count')->orderBy('name')->pluck('properties_count', 'name')->all();

        $charts = [
            'trend' => $this->chart('line', $trend, ['fill' => true, 'borderWidth' => 3, 'pointRadius' => 4]),
            'status' => $this->chart('doughnut', $statusTotals, ['borderWidth' => 3], ['cutout' => '70%']),
            'categories' => $this->chart('bar', $categories, ['borderRadius' => 5, 'maxBarThickness' => 56]),
            'districts' => $this->chart('bar', $districts, ['borderRadius' => 4, 'maxBarThickness' => 13], ['indexAxis' => 'y']),
        ];

        return view('livewire.admin.dashboard', [
            'statistics' => $statistics,
            'charts' => $charts,
            'pending' => Property::where('publication_status', PublicationStatus::Pending)
                ->with('owner:id,name')->latest('updated_at')->orderByDesc('id')->limit(5)
                ->get(['id', 'property_owner_id', 'title', 'updated_at']),
        ])->layout('components.layouts.admin', ['title' => 'Dashboard']);
    }

    #[Renderless]
    public function inspect(int $id): array
    {
        $property = Property::with('owner:id,name')->findOrFail($id);
        Gate::authorize('review', $property);

        return [
            'title' => $property->title,
            'owner' => $property->owner->name,
            'address' => $property->address,
            'description' => $property->description,
        ];
    }

    private function chart(string $type, array $counts, array $dataset, array $options = []): array
    {
        return [
            'type' => $type,
            'data' => [
                'labels' => array_keys($counts),
                'datasets' => [['data' => array_values($counts), ...$dataset]],
            ],
            'options' => [
                'maintainAspectRatio' => false,
                'animation' => false,
                'plugins' => ['legend' => ['display' => false]],
                ...$options,
            ],
        ];
    }
}
