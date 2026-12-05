<?php

namespace Tests\Feature;

use Illuminate\Foundation\Vite;
use Tests\TestCase;

class ViteAssetsTest extends TestCase
{
    public function test_hot_file_requires_explicit_opt_in_in_local_environment(): void
    {
        $marker = tempnam(sys_get_temp_dir(), 'vite-hot-');
        $vite = app(Vite::class)->useHotFile($marker);

        try {
            config(['app.vite_hmr' => true]);
            $this->assertFalse($vite->isRunningHot());

            $this->app->instance('env', 'local');
            config(['app.vite_hmr' => false]);
            $this->assertFalse($vite->isRunningHot());

            config(['app.vite_hmr' => true]);
            $this->assertTrue($vite->isRunningHot());
        } finally {
            unlink($marker);
        }
    }
}
