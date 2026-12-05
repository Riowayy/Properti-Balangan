<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Symfony\Component\Console\Question\Question;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Buat akun admin aktif secara interaktif';

    private const EMAIL_TAKEN = 'Email sudah digunakan.';

    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->error('Jalankan perintah ini di terminal interaktif.');

            return self::FAILURE;
        }

        $identity = Validator::make([
            'name' => trim((string) $this->ask('Nama admin')),
            'email' => Str::lower(trim((string) $this->ask('Email admin'))),
        ], [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['bail', 'required', 'string', 'max:255', 'email', Rule::unique(User::class)],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 150 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => self::EMAIL_TAKEN,
        ]);

        if ($identity->fails()) {
            foreach ($identity->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        $password = $this->askPassword('Kata sandi admin');

        if (strlen($password) > 72 || str_contains($password, "\0")) {
            $this->error('Kata sandi maksimal 72 byte dan tidak boleh memuat karakter NUL.');

            return self::FAILURE;
        }

        $passwordInput = Validator::make([
            'password' => $password,
            'password_confirmation' => $this->askPassword('Ulangi kata sandi admin'),
        ], [
            'password' => ['bail', 'required', 'confirmed', Password::min(12)->mixedCase()->numbers()->symbols()],
        ], [
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ], ['password' => 'kata sandi']);

        if ($passwordInput->fails()) {
            foreach ($passwordInput->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        $admin = new User($identity->validated() + ['password' => Hash::make($password)]);
        $admin->role = UserRole::Admin;
        $admin->is_active = true;

        try {
            $admin->save();
        } catch (UniqueConstraintViolationException) {
            $this->error(self::EMAIL_TAKEN);

            return self::FAILURE;
        }

        $this->info('Akun admin aktif berhasil dibuat.');

        return self::SUCCESS;
    }

    private function askPassword(string $prompt): string
    {
        $question = (new Question($prompt))
            ->setHidden(true)
            ->setHiddenFallback(false)
            ->setTrimmable(false);

        return (string) $this->output->askQuestion($question);
    }
}
