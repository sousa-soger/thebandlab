<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('labs')->where('code', 'tel')->delete();

        Schema::table('labs', function (Blueprint $table): void {
            $table->dropColumn(['tagline', 'summary', 'accent', 'accent_dark', 'image_url']);
        });
    }

    public function down(): void
    {
        throw new LogicException('The Event Lab and unused lab field values were permanently removed.');
    }
};
