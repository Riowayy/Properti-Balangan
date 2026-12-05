<?php

namespace App\Support;

use Illuminate\Foundation\Vite as FoundationVite;

class Vite extends FoundationVite
{
    public function isRunningHot(): bool
    {
        return app()->environment('local') && config('app.vite_hmr') && parent::isRunningHot();
    }
}
