<?php

namespace Database\Seeders;

use App\Enums\LabCode;
use App\Models\Lab;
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
        foreach ([
            [
                'code' => LabCode::TBL,
                'name' => 'The Band Lab',
                'slug' => 'tbl',
                'display_order' => 1,
            ],
            [
                'code' => LabCode::TSL,
                'name' => 'The Strings Lab',
                'slug' => 'tsl',
                'display_order' => 2,
            ],
            [
                'code' => LabCode::TVL,
                'name' => 'The Voice Lab',
                'slug' => 'tvl',
                'display_order' => 3,
            ],
        ] as $attributes) {
            Lab::query()->updateOrCreate(['code' => $attributes['code']->value], $attributes);
        }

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
    }
}
