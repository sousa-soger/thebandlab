<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class LegacyImportTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_legacy_import_supports_a_transactional_dry_run_and_commit(): void
    {
        $fixture = base_path('tests/Fixtures/legacy-import.json');

        $this->assertSame(0, Artisan::call('tbl:import-legacy', ['file' => $fixture, '--dry-run' => true]));
        $this->assertDatabaseMissing('pages', ['slug' => 'legacy-programme']);

        $this->assertSame(0, Artisan::call('tbl:import-legacy', ['file' => $fixture]));
        $this->assertDatabaseHas('pages', ['slug' => 'legacy-programme']);
        $this->assertDatabaseHas('redirects', ['source_path' => '/old-programme', 'destination_path' => '/legacy-programme']);
    }
}
