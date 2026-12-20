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

        return PropertyOwner::forceCreate(self::validateContact($input));
    }

    public static function validateContact(array $input): array
    {
        if (is_string($input['name'] ?? null)) {
            $input['name'] = trim($input['name']);
        }
        if (is_string($input['email'] ?? null)) {
            $input['email'] = trim($input['email']) ?: null;
        }

        return Validator::validate($input, [
            'name' => ['required', 'string', 'max:150'],
            'whatsapp_number' => ['required', 'string', 'regex:/^[1-9][0-9]{6,14}$/D'],
            'email' => ['nullable', 'email', 'max:255'],
        ], ['whatsapp_number.regex' => 'Masukkan nomor internasional dalam digit, misalnya 628123456789.'], [
            'name' => 'nama pemilik',
            'whatsapp_number' => 'nomor WhatsApp',
        ]);
    }
}
