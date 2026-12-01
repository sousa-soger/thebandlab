<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EditorialItem extends Model
{
    public const RESERVED_PERFORMANCE_SLUGS = [
        'tapang-club', 'tiny-fest', 'gembiria', 'christmas-for-good', 'sspca', 'sifma-6', 'sibocfest-2026',
    ];

    protected $fillable = [
        'title', 'slug', 'gallery', 'listing', 'category', 'position', 'gallery_position',
        'subtitle', 'description', 'sub_description', 'price', 'image', 'image_alt', 'template', 'sections',
        'primary_cta_label', 'primary_cta_url', 'secondary_cta_label', 'secondary_cta_url',
        'custom_url', 'notice',
        'meta_title', 'meta_description', 'start_date', 'end_date', 'door_time',
        'venue_name', 'venue_address', 'organizer_name', 'organizer_url',
        'is_accessible_for_free', 'schema_type', 'ticket_offers',
    ];

    protected $casts = [
        'gallery' => 'boolean',
        'sections' => 'array',
        'draft' => 'array',
        'published' => 'boolean',
        'is_accessible_for_free' => 'boolean',
        'ticket_offers' => 'array',
    ];

    public static function isHeroSection(array $section): bool
    {
        return ($section['type'] ?? null) === 'hero'
            || (($section['type'] ?? null) === 'original'
                && in_array($section['layout'] ?? null, ['acg-concert-0', 'sibocfest-0'], true));
    }

    public function detailSections(): array
    {
        $sections = array_values($this->sections ?? []);
        if (in_array('ticket-bar', array_column($sections, 'type'), true)) {
            return $sections;
        }

        $christmas = $this->slug === 'enchanted-christmas';
        $position = 0;
        if ($christmas) {
            foreach ($sections as $index => $section) {
                if (self::isHeroSection($section)) {
                    $position = $index + 1;
                    break;
                }
            }
        }

        array_splice($sections, $position, 0, [[
            'type' => 'ticket-bar',
            'heading' => 'Ticket bar',
            'price_mode' => $christmas && $this->ticket_offers ? 'categories' : 'single',
        ]]);

        return $sections;
    }

    public function publicUrl(): string
    {
        if ($this->custom_url) {
            return $this->custom_url;
        }

        return $this->slug === 'sibocfest-2026' ? route('editorial.sibocfest') : route('performance', $this->slug);
    }
}
