<?php

namespace App\Http\Controllers;

use App\Enums\RentalPeriod;
use App\Models\District;
use App\Models\Facility;
use App\Models\Property;
use App\Models\PropertyCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicCatalogController extends Controller
{
    private const PERIODS = ['bulan' => RentalPeriod::Monthly, 'tahun' => RentalPeriod::Yearly];

    public function index(Request $request): Response
    {
        $categories = array_keys(PropertyCategory::PUBLIC_ICONS);
        $districts = District::query()->orderBy('name')->with([
            'villages' => fn ($query) => $query->where('is_active', true)->orderBy('name'),
        ])->get();
        $defaults = [
            'q' => '', 'category' => '', 'district' => '', 'village' => null, 'period' => '',
            'min_price' => null, 'max_price' => null, 'facilities' => [], 'sort' => 'latest',
        ];
        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', Rule::in($categories)],
            'district' => ['nullable', 'string', Rule::in($districts->pluck('name')->all())],
            'village' => ['nullable', 'integer', 'min:1'],
            'period' => ['nullable', 'string', Rule::in(array_keys(self::PERIODS))],
            'min_price' => ['nullable', 'integer', 'min:0', 'max:999999999999999'],
            'max_price' => ['nullable', 'integer', 'min:0', 'max:999999999999999'],
            'facilities' => ['array', 'list', 'max:8'],
            'facilities.*' => ['required', 'string', 'distinct', Rule::in(Facility::CATALOG_NAMES)],
            'sort' => ['nullable', 'string', Rule::in(['latest', 'price_asc', 'price_desc'])],
            'page' => ['nullable', 'integer', 'min:1', 'max:1000000'],
        ], [
            'q.max' => 'Kata kunci maksimal 100 karakter.',
            'min_price.*' => 'Harga minimum harus berupa bilangan rupiah bulat yang valid.',
            'max_price.*' => 'Harga maksimum harus berupa bilangan rupiah bulat yang valid.',
        ]);

        $errors = $validator->errors();
        $accepted = array_intersect_key($validator->valid(), $defaults + ['page' => null]);
        $filters = array_replace($defaults, array_filter($accepted, fn ($value) => $value !== null));
        $district = $districts->firstWhere('name', $filters['district']);

        if ($filters['village'] !== null && ! $district?->villages->contains('id', $filters['village'])) {
            $errors->add('village', 'Pilih desa atau kelurahan aktif di kecamatan yang dipilih.');
        }
        if ($filters['min_price'] !== null && $filters['max_price'] !== null && $filters['min_price'] > $filters['max_price']) {
            $errors->add('max_price', 'Harga maksimum harus sama dengan atau lebih besar dari harga minimum.');
        }
        if ($filters['period'] === '' && ($filters['min_price'] !== null || $filters['max_price'] !== null || $filters['sort'] !== 'latest')) {
            $errors->add('period', 'Pilih periode bulanan atau tahunan untuk memfilter atau mengurutkan harga.');
        }

        $properties = null;
        if ($errors->isEmpty()) {
            $properties = $this->catalogQuery($filters, $district)
                ->paginate(9)
                ->appends(array_filter($filters, fn ($value, $key) => $key !== 'page' && $value !== null && $value !== '' && $value !== [], ARRAY_FILTER_USE_BOTH));
        }

        return response()->view('catalog.index', [
            'districts' => $districts,
            'categories' => $categories,
            'facilities' => Facility::CATALOG_NAMES,
            'filters' => $filters,
            'priceInputs' => array_map(
                fn ($value) => is_numeric($value) ? (string) $value : '',
                $request->only(['min_price', 'max_price']),
            ),
            'filterErrors' => $errors,
            'properties' => $properties,
        ], $errors->isEmpty() ? 200 : 422)->header('Cache-Control', 'private, no-store');
    }

    public function show(string $property): Response
    {
        $listing = Property::visibleToPublic()->with([
            'owner', 'category', 'village.district', 'images',
            'facilities' => fn ($facilities) => $facilities->whereIn('facilities.name', Facility::CATALOG_NAMES),
        ])->findOrFail($property);

        return response()->view('catalog.show', ['property' => $listing])->header('Cache-Control', 'private, no-store');
    }

    public function photo(string $property, string $image): StreamedResponse
    {
        $listing = Property::visibleToPublic()->findOrFail($property);
        $photo = $listing->images()->findOrFail($image);
        $disk = Storage::disk('local');
        abort_unless($disk->exists($photo->image_path), 404);
        $mime = $disk->mimeType($photo->image_path);
        abort_unless(in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true), 404);

        return $disk->response($photo->image_path, null, [
            'Content-Type' => $mime,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function contact(string $property): RedirectResponse
    {
        $listing = Property::visibleToPublic()->findOrFail($property);

        return redirect()->away('https://wa.me/'.$listing->whatsapp_consented_number)
            ->header('Cache-Control', 'private, no-store');
    }

    private function catalogQuery(array $filters, ?District $district): Builder
    {
        $query = Property::visibleToPublic()->with([
            'category', 'village.district', 'primaryImage',
            'facilities' => fn ($facilities) => $facilities->whereIn('facilities.name', Facility::CATALOG_NAMES),
        ]);

        if ($filters['q'] !== '') {
            $keyword = '%'.addcslashes($filters['q'], '\\%_').'%';
            $query->where(fn (Builder $search) => $search->where('title', 'like', $keyword)
                ->orWhere('address', 'like', $keyword)
                ->orWhereHas('village', fn (Builder $village) => $village->where('name', 'like', $keyword)
                    ->orWhereHas('district', fn (Builder $district) => $district->where('name', 'like', $keyword))));
        }
        if ($filters['category'] !== '') {
            $query->whereHas('category', fn (Builder $category) => $category->where('name', $filters['category']));
        }
        if ($filters['village'] !== null) {
            $query->where('village_id', $filters['village']);
        } elseif ($district) {
            $query->whereHas('village', fn (Builder $village) => $village->where('district_id', $district->id));
        }
        if ($filters['period'] !== '') {
            $query->where('rental_period', self::PERIODS[$filters['period']]);
        }
        if ($filters['min_price'] !== null) {
            $query->where('rental_price', '>=', $filters['min_price']);
        }
        if ($filters['max_price'] !== null) {
            $query->where('rental_price', '<=', $filters['max_price']);
        }
        if ($filters['facilities'] !== []) {
            $query->whereHas('facilities', fn (Builder $facility) => $facility->whereIn('name', $filters['facilities']),
                '=', count($filters['facilities']));
        }
        if ($filters['sort'] !== 'latest') {
            $query->orderBy('rental_price', $filters['sort'] === 'price_asc' ? 'asc' : 'desc');
        }

        return $query->latest('published_at')->latest('id');
    }
}
