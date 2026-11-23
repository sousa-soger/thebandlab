<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['lab_partner', 'pages', 'events', 'services', 'milestones', 'partners', 'impact_metrics', 'faqs'] as $table) {
            Schema::dropIfExists($table);
        }
    }

    public function down(): void
    {
        throw new LogicException('Retired content tables and records were permanently removed.');
    }
};
