<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class District extends Model
{
    public function villages(): HasMany
    {
        return $this->hasMany(Village::class);
    }

    public function properties(): HasManyThrough
    {
        return $this->hasManyThrough(Property::class, Village::class);
    }
}
