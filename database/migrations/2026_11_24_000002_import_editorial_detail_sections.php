<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $layouts = require __DIR__.'/../data/detail-sections.php';
        foreach (['acg-concert' => 'acg-concert', 'sibocfest-2026' => 'sibocfest'] as $slug => $layout) {
            DB::table('editorial_items')->where('slug', $slug)->whereNull('sections')->update([
                'template' => $layout === 'sibocfest' ? 'festival' : 'concert',
                'sections' => json_encode($layouts[$layout], JSON_THROW_ON_ERROR),
            ]);
        }
    }

    public function down(): void
    {
        // Keep edited section content during rollback.
    }
};
