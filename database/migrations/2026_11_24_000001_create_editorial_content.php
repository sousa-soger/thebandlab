<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $defaults = require __DIR__.'/../data/editorial.php';

        if (! Schema::hasTable('editorial_items')) {
            Schema::create('editorial_items', function (Blueprint $table) {
                $table->id();
                $table->string('slug')->unique();
                $table->string('title');
                $table->boolean('gallery')->default(false);
                $table->string('listing')->nullable();
                $table->string('category')->nullable();
                $table->unsignedInteger('position')->default(0);
                $table->unsignedInteger('gallery_position')->default(0);
                $table->string('subtitle')->nullable();
                $table->text('description')->nullable();
                $table->text('sub_description')->nullable();
                $table->string('price')->nullable();
                $table->string('image')->nullable();
                $table->string('template')->default('concert');
                $table->json('sections')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('site_images')) {
            Schema::create('site_images', function (Blueprint $table) {
                $table->id();
                $table->string('slot')->unique();
                $table->string('label');
                $table->string('image')->nullable();
                $table->string('alt')->nullable();
                $table->timestamps();
            });
        }

        DB::transaction(function () use ($defaults) {
            foreach ($defaults['items'] as $item) {
                if (! DB::table('editorial_items')->where('slug', $item['slug'])->exists()) {
                    DB::table('editorial_items')->insert($item);
                }
            }

            foreach ($defaults['images'] as $slot => $label) {
                if (! DB::table('site_images')->where('slot', $slot)->exists()) {
                    DB::table('site_images')->insert(compact('slot', 'label'));
                }
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_images');
        Schema::dropIfExists('editorial_items');
    }
};
