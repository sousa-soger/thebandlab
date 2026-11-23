<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('site_images')->insert([
            ['slot' => 'about-ensemble', 'label' => 'About · Full ensemble at SIBOCFest finale'],
            ['slot' => 'about-conductor', 'label' => 'About · Jesmond conducting'],
        ]);
    }

    public function down(): void
    {
        DB::table('site_images')->whereIn('slot', ['about-ensemble', 'about-conductor'])->delete();
    }
};
