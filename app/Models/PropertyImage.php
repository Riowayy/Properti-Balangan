<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PropertyImage extends Model
{
    public const MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    public function storedMimeType(): ?string
    {
        $disk = Storage::disk('local');
        $mime = $disk->exists($this->image_path) ? $disk->mimeType($this->image_path) : null;

        return in_array($mime, self::MIME_TYPES, true) ? $mime : null;
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
