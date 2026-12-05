<?php

namespace App\Console\Commands;

use Database\Seeders\TemporaryDemoSeeder;
use Illuminate\Console\Command;

class CleanupTemporaryDemo extends Command
{
    protected $signature = 'demo:cleanup';

    protected $description = 'Hapus hanya listing dan pemilik TemporaryDemoSeeder pada lingkungan local';

    public function handle(): int
    {
        app(TemporaryDemoSeeder::class)->cleanup();
        $this->info('Data TemporaryDemoSeeder sudah dibersihkan.');

        return self::SUCCESS;
    }
}
