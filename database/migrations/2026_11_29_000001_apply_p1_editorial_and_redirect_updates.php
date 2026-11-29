<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    private const GALLERY_STUB_REDIRECTS = [
        'waterfront-spectacular' => '/performances/waterfront-spectacular-2025',
        'corporate-gala' => '/performances/besarawak-20th-anniversary-gala-2026',
        'string-quartet' => '/performances/bridgerton-string-quartet-recital-2025',
        'weekly-rehearsal' => '/programmes',
        'sarawak-japan-exchange' => '/performances/sarawak-japan-exchange-2025',
        'christmas-concert' => '/performances/a-wicked-christmas-2025',
    ];

    public function up(): void
    {
        Schema::table('editorial_items', function (Blueprint $table): void {
            foreach ([
                'primary_cta_label',
                'primary_cta_url',
                'secondary_cta_label',
                'secondary_cta_url',
                'custom_url',
                'notice',
            ] as $column) {
                if (! Schema::hasColumn('editorial_items', $column)) {
                    $table->string($column)->nullable();
                }
            }
        });

        DB::transaction(function (): void {
            $christmas = DB::table('editorial_items')->where('slug', 'enchanted-christmas')->first();
            if ($christmas) {
                $updates = [];
                if (! $christmas->primary_cta_url) {
                    $updates['primary_cta_label'] = 'Buy tickets on Ticket2u';
                    $updates['primary_cta_url'] = 'https://t2u.asia/e/50852';
                }
                if (! $christmas->secondary_cta_url) {
                    $updates['secondary_cta_label'] = 'Gift a seat to a child';
                    $updates['secondary_cta_url'] = 'https://t2u.asia/e/52940';
                }
                if (str_contains((string) $christmas->subtitle, '[Date]') || str_contains((string) $christmas->subtitle, '[Venue]')) {
                    $updates['subtitle'] = 'Christmas musical · 18 Dec 2026 · Pullman Kuching';
                }
                if (! $christmas->price) {
                    $updates['price'] = 'From RM98';
                }
                if ($updates !== []) {
                    DB::table('editorial_items')->where('id', $christmas->id)->update($updates);
                }
            }

            $sibofest2024 = DB::table('editorial_items')->where('slug', 'sibofest-2024')->first();
            if ($sibofest2024 && ! $sibofest2024->notice) {
                DB::table('editorial_items')->where('id', $sibofest2024->id)->update([
                    'notice' => 'SIBOFest is now SIBOCFest: from 2026 the festival includes choir.',
                ]);
            }

            $now = now();
            foreach (self::GALLERY_STUB_REDIRECTS as $stubSlug => $destination) {
                $sourcePath = '/performances/'.$stubSlug;
                $existingRedirect = DB::table('redirects')->where('source_path', $sourcePath)->first();
                if ($existingRedirect) {
                    DB::table('redirects')->where('id', $existingRedirect->id)->update([
                        'destination_path' => $destination,
                        'status_code' => 301,
                        'is_active' => true,
                        'updated_at' => $now,
                    ]);
                } else {
                    DB::table('redirects')->insert([
                        'source_path' => $sourcePath,
                        'destination_path' => $destination,
                        'status_code' => 301,
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                $stub = DB::table('editorial_items')->where('slug', $stubSlug)->first();
                if (! $stub) {
                    continue;
                }

                $target = str_starts_with($destination, '/performances/')
                    ? DB::table('editorial_items')->where('slug', substr($destination, strlen('/performances/')))->where('published', true)->first()
                    : null;

                if ($target) {
                    $targetUpdates = [
                        'gallery' => true,
                        'gallery_position' => $stub->gallery_position ?: $target->gallery_position,
                    ];
                    if (! $target->image && $stub->image) {
                        $targetUpdates['image'] = $stub->image;
                    }
                    DB::table('editorial_items')->where('id', $target->id)->update($targetUpdates);
                    DB::table('editorial_items')->where('id', $stub->id)->update([
                        'published' => false,
                        'gallery' => false,
                        'draft' => null,
                    ]);
                } else {
                    DB::table('editorial_items')->where('id', $stub->id)->update([
                        'custom_url' => $destination,
                    ]);
                }
            }

            if (Schema::hasTable('workspace_orders')) {
                DB::table('workspace_orders')->where('collection', 'gallery')->update(['ids' => null]);
            }

            if (Schema::hasTable('site_images') && ! DB::table('site_images')->where('slot', 'support-duitnow-qr')->exists()) {
                DB::table('site_images')->insert([
                    'slot' => 'support-duitnow-qr',
                    'label' => 'support-us · DuitNow QR code',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('editorial_items', function (Blueprint $table): void {
            $columns = array_values(array_filter([
                'primary_cta_label',
                'primary_cta_url',
                'secondary_cta_label',
                'secondary_cta_url',
                'custom_url',
                'notice',
            ], fn (string $column): bool => Schema::hasColumn('editorial_items', $column)));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
