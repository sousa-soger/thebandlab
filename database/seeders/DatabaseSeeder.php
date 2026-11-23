<?php

namespace Database\Seeders;

use App\Enums\LabCode;
use App\Enums\PublicationStatus;
use App\Models\Event;
use App\Models\Faq;
use App\Models\ImpactMetric;
use App\Models\Lab;
use App\Models\Milestone;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $labs = collect([
            [
                'code' => LabCode::TBL,
                'name' => 'The Band Lab',
                'slug' => 'tbl',
                'tagline' => 'Wind bands built through access, practice, and community.',
                'summary' => 'The founding Lab supports wind band education, community ensembles, instrument learning, and outreach throughout Sarawak.',
                'accent' => '#EDEDED',
                'accent_dark' => '#111111',
                'image_url' => 'https://picsum.photos/seed/tbl-wind-ensemble/1600/1200',
                'display_order' => 1,
            ],
            [
                'code' => LabCode::TSL,
                'name' => 'The Strings Lab',
                'slug' => 'tsl',
                'tagline' => 'A new home for bowed strings and ensemble learning.',
                'summary' => 'The Strings Lab develops players through individual guidance, chamber work, and accessible ensemble programmes.',
                'accent' => '#B58B52',
                'accent_dark' => '#72502A',
                'image_url' => 'https://picsum.photos/seed/tsl-string-ensemble/1600/1200',
                'display_order' => 2,
            ],
            [
                'code' => LabCode::TVL,
                'name' => 'The Voice Lab',
                'slug' => 'tvl',
                'tagline' => 'Voices shaped through technique, confidence, and collaboration.',
                'summary' => 'The Voice Lab creates space for vocal development, ensemble singing, performance coaching, and shared musical expression.',
                'accent' => '#A985D6',
                'accent_dark' => '#68408F',
                'image_url' => 'https://picsum.photos/seed/tvl-vocal-performance/1600/1200',
                'display_order' => 3,
            ],
            [
                'code' => LabCode::TEL,
                'name' => 'The Event Lab',
                'slug' => 'tel',
                'tagline' => 'Events produced with musical purpose and careful detail.',
                'summary' => 'The Event Lab connects creative direction, production, artists, and audiences across concerts, festivals, and community programmes.',
                'accent' => '#EDEDED',
                'accent_dark' => '#111111',
                'image_url' => 'https://picsum.photos/seed/tel-concert-production/1600/1200',
                'display_order' => 4,
            ],
        ])->mapWithKeys(function (array $attributes): array {
            $lab = Lab::query()->updateOrCreate(['code' => $attributes['code']->value], $attributes);

            return [$attributes['code']->value => $lab];
        });

        foreach (['super_admin', 'content_admin', 'lab_editor', 'submission_reviewer'] as $roleName) {
            Role::findOrCreate($roleName);
        }

        $adminPassword = env('ADMIN_PASSWORD');
        if ($adminPassword || app()->environment('local')) {
            $admin = User::query()->updateOrCreate(
                ['email' => env('ADMIN_EMAIL', 'admin@thebandlab.com')],
                [
                    'name' => 'TBL Administrator',
                    'password' => Hash::make($adminPassword ?: 'password'),
                    'email_verified_at' => now(),
                    'is_active' => true,
                ],
            );
            $admin->syncRoles(['super_admin']);
        }

        $pages = [
            ['Our Story', 'our-story', 'The Band Lab began in 2018 as Sarawak\'s first non-affiliated youth community wind band. It now supports a wider music education ecosystem.'],
            ['Our Objectives', 'our-objectives', 'We work to improve access to music education, strengthen ensembles, and create meaningful performance pathways for young people.'],
            ['Our Partners', 'our-partners', 'Our programmes are made possible by organisations, artists, educators, families, and communities that share our purpose.'],
            ['Our Services', 'our-services', 'From lessons and ensemble development to repairs, outreach, and event production, the Labs respond to gaps in the local music ecosystem.'],
            ['Events', 'events', 'Find upcoming programmes, performances, workshops, and community events across all four Labs.'],
            ['Our Milestones', 'our-milestones', 'A record of programmes, collaborations, awards, and community work since our earliest rehearsals.'],
            ['Contact Us', 'contact', 'Tell us what you are planning, learning, or looking for. The right Lab will respond.'],
            ['Join Us', 'join-us', 'Join as a musician, instructor, volunteer, or production collaborator.'],
            ['Join Our Band', 'join-our-band', 'The community band programme welcomes committed players aged 13 and above who live in Kuching.'],
            ['Support Us', 'donate', 'Help fund accessible music education through monetary or in-kind support.'],
            ['Donation Form', 'donation-form', 'Record a manual bank transfer and request a receipt from The Band Lab.'],
            ['In-Kind Donation', 'in-kind-donation', 'Offer instruments, equipment, professional services, or other useful resources.'],
            ['Frequently Asked Questions', 'faqs', 'Answers about rehearsals, membership, instruments, programmes, and participation.'],
            ['Privacy Policy', 'privacy-policy', 'How The Band Lab collects, uses, stores, and protects information submitted through this website.'],
        ];

        foreach ($pages as [$title, $slug, $excerpt]) {
            Page::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'excerpt' => $excerpt,
                    'content' => [['type' => 'rich_text', 'heading' => $title, 'body' => $excerpt]],
                    'status' => PublicationStatus::Published,
                    'published_at' => now(),
                    'seo_title' => $title.' | The Band Lab',
                    'seo_description' => $excerpt,
                ],
            );
        }

        $services = [
            ['tbl', 'Instrument Lessons', 'instrument-lessons', 'Learn a wind instrument with practical guidance from working music educators.', 'https://picsum.photos/seed/instrument-lessons-sarawak/1400/1000'],
            ['tbl', 'Band Development', 'band-development', 'Start a new band programme or strengthen an existing ensemble with focused support.', 'https://picsum.photos/seed/community-wind-band-rehearsal/1400/1000'],
            ['tsl', 'Strings Tuition', 'strings-tuition', 'Build confident technique through individual lessons and small ensemble work.', 'https://picsum.photos/seed/violin-lesson-studio/1400/1000'],
            ['tvl', 'Voice Programmes', 'voice-programmes', 'Develop a healthy, expressive voice for solo and ensemble performance.', 'https://picsum.photos/seed/vocal-rehearsal-sarawak/1400/1000'],
            ['tbl', 'Rental and Repairs', 'rental-and-repairs', 'Keep instruments playable through accessible rental options and technical care.', 'https://picsum.photos/seed/instrument-repair-workbench/1400/1000'],
            ['tel', 'Event Production', 'event-production', 'Plan concerts, festivals, and community programmes with an experienced music team.', 'https://picsum.photos/seed/concert-stage-production/1400/1000'],
        ];

        foreach ($services as $index => [$labCode, $title, $slug, $excerpt, $image]) {
            Service::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'lab_id' => $labs[$labCode]->id,
                    'title' => $title,
                    'excerpt' => $excerpt,
                    'body' => $excerpt,
                    'image_url' => $image,
                    'display_order' => $index + 1,
                    'status' => PublicationStatus::Published,
                    'published_at' => now(),
                ],
            );
        }

        $events = [
            ['tbl', 'Community Band Open Rehearsal', 'community-band-open-rehearsal', 30, 'The Band Lab HQ', 'A programme preview for the community band. Confirm the final date and venue in the admin before launch.', 'https://picsum.photos/seed/open-band-rehearsal/1600/1000'],
            ['tsl', 'Strings Ensemble Lab', 'strings-ensemble-lab', 58, 'Kuching', 'A sample listing for a collaborative strings session. Replace this placeholder with the confirmed programme details.', 'https://picsum.photos/seed/strings-ensemble-concert/1600/1000'],
            ['tvl', 'Voices in Practice', 'voices-in-practice', 86, 'Kuching', 'A sample vocal workshop listing prepared for visual review and content replacement.', 'https://picsum.photos/seed/choir-workshop-stage/1600/1000'],
            ['tel', 'The Lab Sessions', 'the-lab-sessions', 114, 'Venue to be announced', 'A sample cross-Lab performance listing. Replace the date, venue, and programme before launch.', 'https://picsum.photos/seed/music-lab-live-event/1600/1000'],
        ];

        foreach ($events as $index => [$labCode, $title, $slug, $days, $venue, $excerpt, $image]) {
            Event::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'lab_id' => $labs[$labCode]->id,
                    'title' => $title,
                    'excerpt' => $excerpt,
                    'body' => $excerpt,
                    'starts_at' => now()->addDays($days)->setTime(19, 30),
                    'ends_at' => now()->addDays($days)->setTime(21, 30),
                    'venue' => $venue,
                    'image_url' => $image,
                    'is_featured' => $index === 0,
                    'status' => PublicationStatus::Published,
                    'published_at' => now(),
                ],
            );
        }

        foreach ([
            ['Founded in Kuching', '2018-04-08', 'The Band Lab began as Sarawak\'s first non-affiliated youth community wind band.'],
            ['A wider learning platform', '2021-08-01', 'Programmes expanded beyond rehearsals to include education, outreach, and ensemble support.'],
            ['Four Labs, one purpose', '2026-08-01', 'The Band, Strings, Voice, and Event Labs formed a shared platform for the next chapter.'],
        ] as [$title, $date, $summary]) {
            Milestone::query()->updateOrCreate(
                ['title' => $title],
                [
                    'occurred_on' => $date,
                    'summary' => $summary,
                    'status' => PublicationStatus::Published,
                    'published_at' => now(),
                ],
            );
        }

        foreach ([
            ['Four Labs', 4],
            ['Founded', 2018],
            ['Sarawak focus', 1],
            ['Shared purpose', 1],
        ] as $index => [$label, $value]) {
            ImpactMetric::query()->updateOrCreate(
                ['label' => $label],
                ['value' => $value, 'display_order' => $index + 1],
            );
        }

        foreach (range(1, 6) as $index) {
            $partner = Partner::query()->updateOrCreate(
                ['slug' => 'partner-placeholder-'.$index],
                [
                    'name' => 'Partner logo placeholder '.$index,
                    'summary' => 'Replace this placeholder with a confirmed partner logo and link.',
                    'display_order' => $index,
                ],
            );
            $partner->labs()->syncWithoutDetaching($labs->pluck('id'));
        }

        foreach ([
            ['Do I need my own instrument?', 'No. Instrument availability depends on the programme, but owning an instrument is not required to enquire or apply.'],
            ['Is prior music experience required?', 'The community band expects a basic music background. Other programmes may welcome complete beginners.'],
            ['Where are rehearsals held?', 'Most current activities take place in Kuching. Confirm the location shown on each programme or event listing.'],
            ['How can I volunteer?', 'Choose volunteer on the Join page and tell us about your availability, interests, and relevant experience.'],
        ] as $index => [$question, $answer]) {
            Faq::query()->updateOrCreate(
                ['question' => $question],
                ['answer' => $answer, 'display_order' => $index + 1],
            );
        }
    }
}
