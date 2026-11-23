<?php

namespace App\Console\Commands;

use App\Enums\PublicationStatus;
use App\Models\Event;
use App\Models\Lab;
use App\Models\Milestone;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Redirect;
use App\Models\Service;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use JsonException;
use Throwable;

class ImportLegacyContent extends Command
{
    protected $signature = 'tbl:import-legacy {file : Absolute or project-relative JSON export path} {--dry-run : Validate and report without writing}';

    protected $description = 'Import legacy pages, events, services, milestones, partners, and redirects from JSON';

    public function handle(): int
    {
        $path = $this->resolvePath((string) $this->argument('file'));

        if (! is_file($path) || ! is_readable($path)) {
            $this->error("Import file is not readable: {$path}");

            return self::FAILURE;
        }

        try {
            $payload = json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            $this->error('Invalid JSON: '.$exception->getMessage());

            return self::FAILURE;
        }

        if (! is_array($payload)) {
            $this->error('The import root must be a JSON object.');

            return self::FAILURE;
        }

        $counts = [];

        try {
            DB::beginTransaction();
            $counts['pages'] = $this->importPages(Arr::wrap($payload['pages'] ?? []));
            $counts['events'] = $this->importEvents(Arr::wrap($payload['events'] ?? []));
            $counts['services'] = $this->importServices(Arr::wrap($payload['services'] ?? []));
            $counts['milestones'] = $this->importMilestones(Arr::wrap($payload['milestones'] ?? []));
            $counts['partners'] = $this->importPartners(Arr::wrap($payload['partners'] ?? []));
            $counts['redirects'] = $this->importRedirects(Arr::wrap($payload['redirects'] ?? []));
            $this->option('dry-run') ? DB::rollBack() : DB::commit();
        } catch (Throwable $exception) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            $this->error('Import stopped: '.$exception->getMessage());

            return self::FAILURE;
        }

        $this->table(['Content type', 'Records processed'], collect($counts)->map(fn ($count, $type) => [$type, $count])->values()->all());
        $this->info($this->option('dry-run') ? 'Dry run completed. No records were written.' : 'Legacy content import completed.');

        return self::SUCCESS;
    }

    private function importPages(array $records): int
    {
        foreach ($records as $record) {
            $title = $this->text($record['title'] ?? 'Untitled page');
            $slug = $record['slug'] ?? Str::slug($title);
            $excerpt = $this->text($record['excerpt'] ?? '');
            $body = $this->text($record['body'] ?? $record['content'] ?? $excerpt);

            Page::withTrashed()->updateOrCreate(['slug' => $slug], [
                'title' => $title,
                'excerpt' => $excerpt ?: Str::limit($body, 240),
                'content' => [['type' => 'rich_text', 'heading' => $title, 'body' => $body]],
                'hero_image_url' => $record['image_url'] ?? null,
                'status' => PublicationStatus::Published,
                'published_at' => $record['published_at'] ?? now(),
                'seo_title' => $record['seo_title'] ?? $title.' | The Band Lab',
                'seo_description' => $record['seo_description'] ?? ($excerpt ?: Str::limit($body, 155)),
                'deleted_at' => null,
            ]);
        }

        return count($records);
    }

    private function importEvents(array $records): int
    {
        foreach ($records as $record) {
            $title = $this->text($record['title'] ?? 'Untitled event');
            Event::withTrashed()->updateOrCreate(['slug' => $record['slug'] ?? Str::slug($title)], [
                'lab_id' => $this->labId($record['lab'] ?? null),
                'title' => $title,
                'excerpt' => $this->text($record['excerpt'] ?? ''),
                'body' => $this->text($record['body'] ?? ''),
                'starts_at' => $record['starts_at'],
                'ends_at' => $record['ends_at'] ?? null,
                'venue' => $record['venue'] ?? null,
                'image_url' => $record['image_url'] ?? null,
                'registration_url' => $record['registration_url'] ?? null,
                'status' => PublicationStatus::Published,
                'published_at' => $record['published_at'] ?? now(),
                'deleted_at' => null,
            ]);
        }

        return count($records);
    }

    private function importServices(array $records): int
    {
        foreach ($records as $index => $record) {
            $title = $this->text($record['title'] ?? 'Untitled service');
            Service::withTrashed()->updateOrCreate(['slug' => $record['slug'] ?? Str::slug($title)], [
                'lab_id' => $this->labId($record['lab'] ?? null),
                'title' => $title,
                'excerpt' => $this->text($record['excerpt'] ?? ''),
                'body' => $this->text($record['body'] ?? ''),
                'image_url' => $record['image_url'] ?? null,
                'cta_label' => $record['cta_label'] ?? 'Contact us',
                'cta_url' => $record['cta_url'] ?? '/contact',
                'display_order' => $record['display_order'] ?? $index + 1,
                'status' => PublicationStatus::Published,
                'published_at' => $record['published_at'] ?? now(),
                'deleted_at' => null,
            ]);
        }

        return count($records);
    }

    private function importMilestones(array $records): int
    {
        foreach ($records as $record) {
            Milestone::withTrashed()->updateOrCreate(['title' => $this->text($record['title'])], [
                'lab_id' => $this->labId($record['lab'] ?? null),
                'occurred_on' => $record['occurred_on'],
                'summary' => $this->text($record['summary'] ?? ''),
                'image_url' => $record['image_url'] ?? null,
                'external_url' => $record['external_url'] ?? null,
                'status' => PublicationStatus::Published,
                'published_at' => $record['published_at'] ?? now(),
                'deleted_at' => null,
            ]);
        }

        return count($records);
    }

    private function importPartners(array $records): int
    {
        foreach ($records as $index => $record) {
            $name = $this->text($record['name'] ?? 'Unnamed partner');
            $partner = Partner::withTrashed()->updateOrCreate(['slug' => $record['slug'] ?? Str::slug($name)], [
                'name' => $name,
                'website_url' => $record['website_url'] ?? null,
                'logo_url' => $record['logo_url'] ?? null,
                'summary' => $this->text($record['summary'] ?? ''),
                'display_order' => $record['display_order'] ?? $index + 1,
                'is_active' => true,
                'deleted_at' => null,
            ]);
            $partner->labs()->sync(collect(Arr::wrap($record['labs'] ?? []))->map(fn ($lab) => $this->labId($lab))->filter());
        }

        return count($records);
    }

    private function importRedirects(array $records): int
    {
        foreach ($records as $record) {
            Redirect::updateOrCreate(['source_path' => '/'.ltrim($record['source_path'], '/')], [
                'destination_path' => '/'.ltrim($record['destination_path'], '/'),
                'status_code' => $record['status_code'] ?? 301,
                'is_active' => true,
            ]);
        }

        return count($records);
    }

    private function labId(?string $value): ?int
    {
        return $value ? Lab::query()->where('code', strtolower($value))->orWhere('slug', strtolower($value))->value('id') : null;
    }

    private function text(mixed $value): string
    {
        if (is_array($value)) {
            $value = $value['rendered'] ?? '';
        }

        return trim(html_entity_decode(strip_tags((string) $value)));
    }

    private function resolvePath(string $path): string
    {
        return str_contains($path, ':') || str_starts_with($path, DIRECTORY_SEPARATOR) ? $path : base_path($path);
    }
}
