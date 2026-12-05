<?php

namespace Tests\Concerns;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

trait RefreshesIsolatedMariaDb
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $this->assertTrue(app()->environment('testing'));
        $this->assertSame('mariadb', config('database.default'));
        $this->assertSame('properti_balangan_test', DB::connection()->getDatabaseName());

        $target = DB::selectOne('SELECT DATABASE() AS db, CURRENT_USER() AS account');

        $this->assertSame('properti_balangan_test', $target->db);
        $this->assertSame('properti_balangan_test@127.0.0.1', $target->account);
    }
}
