<?php

namespace App\Actions;

use App\Models\PropertyOwner;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;

class CreatePropertyOwner
{
    public function __invoke(array $input): PropertyOwner
    {
        Gate::authorize('create', PropertyOwner::class);

        $data = Validator::validate($input, [
            'name' => ['required', 'string', 'max:150'],
            'whatsapp_number' => ['required', 'string', 'regex:/^[1-9][0-9]{6,14}$/D'],
        ], ['whatsapp_number.regex' => 'Masukkan nomor internasional dalam digit, misalnya 628123456789.'], [
            'name' => 'nama pemilik',
            'whatsapp_number' => 'nomor WhatsApp',
        ]);
        $data['name'] = trim($data['name']);

        return PropertyOwner::forceCreate($data);
    }
}
