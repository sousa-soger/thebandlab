<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shop_products', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->unsignedInteger('price_cents')->default(0);
            $table->json('sizes')->nullable();
            $table->string('category')->nullable();
            $table->text('description')->nullable();
            $table->string('badge')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('image')->nullable();
            $table->string('alt')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->json('sections')->nullable();
            $table->timestamps();
        });
        $position = 0;
        foreach (config('editorial-shop') as $slug => [$title, $price, $sized, $category, $description]) {
            $placement = DB::table('site_images')->where('slot', 'shop-'.$slug)->first();
            [$badge, $subtitle] = match ($category) {
                'Event drops' => ['Pre-order', 'Pre-order closes [date] · ready by [date]'],
                'Seasonal' => ['Seasonal', 'Available until [date]'],
                'Essentials' => ['In stock', 'Ships in [3–5] working days'],
                default => ['Members only', $description],
            };
            DB::table('shop_products')->insert([
                'slug' => $slug, 'title' => $title, 'price_cents' => $price,
                'sizes' => json_encode($sized ? ['S','M','L','XL','XXL'] : []),
                'category' => $category, 'description' => $description, 'badge' => $badge,
                'subtitle' => $subtitle, 'image' => $placement?->image, 'alt' => $placement?->alt, 'position' => ++$position,
            ]);
        }
        foreach (['editorial_items','shop_products','site_images'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->json('draft')->nullable();
                $table->unsignedInteger('revision')->default(0);
                $table->boolean('published')->default(true);
            });
        }
        Schema::create('workspace_orders', function (Blueprint $table) {
            $table->string('collection')->primary();
            $table->json('ids')->nullable();
            $table->unsignedInteger('revision')->default(0);
        });
        foreach (['gallery','upcoming','past','shop'] as $collection) {
            DB::table('workspace_orders')->insert(compact('collection'));
        }
        Schema::create('content_aliases', function (Blueprint $table) {
            $table->string('kind', 20);
            $table->string('slug', 200);
            $table->unsignedBigInteger('record_id');
            $table->primary(['kind', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workspace_orders');
        Schema::dropIfExists('content_aliases');
        Schema::dropIfExists('shop_products');
        foreach (['editorial_items','site_images'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->dropColumn(['draft','revision','published']));
        }
    }
};
