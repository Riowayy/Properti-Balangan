<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PropertyPhotoController extends Controller
{
    public function catalog(string $property, string $image): StreamedResponse
    {
        $listing = Property::visibleToPublic()->findOrFail($property);

        return $this->stream($listing->images()->findOrFail($image));
    }

    public function workspace(Property $property, string $image): StreamedResponse
    {
        Gate::authorize('view', $property);
        $photo = $property->images()->findOrFail($image);
        $photo->setRelation('property', $property);
        Gate::authorize('view', $photo);

        return $this->stream($photo);
    }

    private function stream(PropertyImage $photo): StreamedResponse
    {
        $mime = $photo->storedMimeType();
        abort_if($mime === null, 404);

        return Storage::disk('local')->response($photo->image_path, null, [
            'Content-Type' => $mime,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
