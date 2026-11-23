<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    private const CONCERTS = [
        'sarawak-japan-exchange-2025' => ['Sarawak–Japan Exchange 2025', 'Exchange', '7–14 Aug 2025', 'Gamagori, Nagoya & Kyoto', 'JP · US · MY'],
        'waterfront-spectacular-2025' => ['A Waterfront Spectacular 2025', 'Production', '12 Jul 2025', 'Kuching Waterfront', '2–3K attendees'],
        'bridgerton-string-quartet-recital-2025' => ['Bridgerton String Quartet Recital 2025', 'Production', '23–24 May 2025', 'Chemsain Auditorium', '500 · sold out'],
    ];

    private const EARLIER_CONCERTS = ['a-frozen-christmas-2024', 'sibofest-2024', 'an-acg-symphony-2024', 'an-anime-symphony-2023'];

    public function up(): void
    {
        foreach (self::EARLIER_CONCERTS as $index => $slug) {
            DB::table('editorial_items')->where('slug', $slug)->where('position', 6 + $index)->update(['position' => 9 + $index]);
        }

        $position = 6;
        foreach (self::CONCERTS as $slug => [$title, $category, $date, $venue, $attendance]) {
            DB::table('editorial_items')->insertOrIgnore([
                'slug' => $slug,
                'title' => $title,
                'listing' => 'past',
                'category' => $category,
                'subtitle' => "$category · $date",
                'description' => $venue,
                'sub_description' => $attendance,
                'position' => $position++,
                'template' => 'concert',
            ]);
        }
    }

    public function down(): void
    {
        DB::table('editorial_items')->whereIn('slug', array_keys(self::CONCERTS))->delete();

        foreach (self::EARLIER_CONCERTS as $index => $slug) {
            DB::table('editorial_items')->where('slug', $slug)->where('position', 9 + $index)->update(['position' => 6 + $index]);
        }
    }
};
