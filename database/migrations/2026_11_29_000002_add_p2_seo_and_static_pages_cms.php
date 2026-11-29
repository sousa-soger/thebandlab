<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $data = require __DIR__.'/../data/p2-seo.php';

        Schema::table('editorial_items', function (Blueprint $table): void {
            if (! Schema::hasColumn('editorial_items', 'meta_title')) {
                $table->string('meta_title')->nullable();
            }
            if (! Schema::hasColumn('editorial_items', 'meta_description')) {
                $table->string('meta_description', 300)->nullable();
            }
            if (! Schema::hasColumn('editorial_items', 'image_alt')) {
                $table->string('image_alt')->nullable();
            }
            if (! Schema::hasColumn('editorial_items', 'start_date')) {
                $table->string('start_date', 40)->nullable();
            }
            if (! Schema::hasColumn('editorial_items', 'end_date')) {
                $table->string('end_date', 40)->nullable();
            }
            if (! Schema::hasColumn('editorial_items', 'door_time')) {
                $table->string('door_time', 40)->nullable();
            }
            if (! Schema::hasColumn('editorial_items', 'venue_name')) {
                $table->string('venue_name')->nullable();
            }
            if (! Schema::hasColumn('editorial_items', 'venue_address')) {
                $table->string('venue_address', 500)->nullable();
            }
            if (! Schema::hasColumn('editorial_items', 'organizer_name')) {
                $table->string('organizer_name')->nullable();
            }
            if (! Schema::hasColumn('editorial_items', 'organizer_url')) {
                $table->string('organizer_url')->nullable();
            }
            if (! Schema::hasColumn('editorial_items', 'is_accessible_for_free')) {
                $table->boolean('is_accessible_for_free')->nullable();
            }
            if (! Schema::hasColumn('editorial_items', 'schema_type')) {
                $table->string('schema_type', 40)->nullable();
            }
            if (! Schema::hasColumn('editorial_items', 'ticket_offers')) {
                $table->json('ticket_offers')->nullable();
            }
        });

        if (! Schema::hasTable('site_pages')) {
            Schema::create('site_pages', function (Blueprint $table): void {
                $table->id();
                $table->string('slug')->unique();
                $table->string('title');
                $table->string('meta_title')->nullable();
                $table->string('meta_description', 300)->nullable();
                $table->string('og_image')->nullable();
                $table->json('content')->nullable();
                $table->json('draft')->nullable();
                $table->unsignedInteger('revision')->default(0);
                $table->boolean('published')->default(true);
                $table->timestamps();
            });
        }

        $now = now();
        foreach ($data['static_pages'] as $slug => $page) {
            if (! DB::table('site_pages')->where('slug', $slug)->exists()) {
                DB::table('site_pages')->insert([
                    'slug' => $slug,
                    'title' => $page['title'],
                    'meta_title' => $page['meta_title'],
                    'meta_description' => $page['meta_description'],
                    'content' => json_encode($page['content'], JSON_THROW_ON_ERROR),
                    'published' => true,
                    'revision' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        foreach ($data['performances'] as $slug => $seo) {
            $item = DB::table('editorial_items')->where('slug', $slug)->first();
            if (! $item) {
                continue;
            }
            $updates = [];
            foreach ([
                'meta_title', 'meta_description', 'schema_type', 'start_date', 'end_date',
                'door_time', 'venue_name', 'venue_address', 'organizer_name', 'organizer_url',
            ] as $field) {
                if (array_key_exists($field, $seo) && $item->$field === null) {
                    $updates[$field] = $seo[$field];
                }
            }
            if (array_key_exists('is_accessible_for_free', $seo) && $item->is_accessible_for_free === null) {
                $updates['is_accessible_for_free'] = $seo['is_accessible_for_free'];
            }
            if (array_key_exists('ticket_offers', $seo) && $item->ticket_offers === null) {
                $updates['ticket_offers'] = json_encode($seo['ticket_offers'], JSON_THROW_ON_ERROR);
            }
            if ($updates !== []) {
                DB::table('editorial_items')->where('id', $item->id)->update($updates);
            }
        }

        $clientEvents = DB::table('editorial_items')->whereIn('slug', $data['client_events'])->get();
        foreach ($clientEvents as $item) {
            $updates = ['category' => 'Client events'];
            if ($item->draft !== null) {
                $draft = json_decode($item->draft, true);
                if (is_array($draft)) {
                    $draft['category'] = 'Client events';
                    $updates['draft'] = json_encode($draft, JSON_THROW_ON_ERROR);
                }
            }
            DB::table('editorial_items')->where('id', $item->id)->update($updates);
        }

        $existingRedirect = DB::table('redirects')->where('source_path', '/join-our-band')->first();
        if ($existingRedirect) {
            DB::table('redirects')->where('id', $existingRedirect->id)->update([
                'destination_path' => '/programmes',
                'status_code' => 301,
                'is_active' => true,
                'updated_at' => $now,
            ]);
        } else {
            DB::table('redirects')->insert([
                'source_path' => '/join-our-band',
                'destination_path' => '/programmes',
                'status_code' => 301,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('site_pages');
        Schema::table('editorial_items', function (Blueprint $table): void {
            $columns = array_values(array_filter([
                'meta_title', 'meta_description', 'image_alt', 'start_date', 'end_date',
                'door_time', 'venue_name', 'venue_address', 'organizer_name', 'organizer_url',
                'is_accessible_for_free', 'schema_type', 'ticket_offers',
            ], fn (string $column): bool => Schema::hasColumn('editorial_items', $column)));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
