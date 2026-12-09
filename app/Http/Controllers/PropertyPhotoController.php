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

    public function admin(Property $property, string $image): StreamedResponse
    {
        Gate::authorize('view', $property);
        $photo = $property->images()->findOrFail($image);
        $photo->setRelation('property', $property);
        Gate::authorize('view', $photo);

        return $this->stream($photo);
    }

    private function stream(PropertyImage $photo): StreamedResponse
    {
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
}
