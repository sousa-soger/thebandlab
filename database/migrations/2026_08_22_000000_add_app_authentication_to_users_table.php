<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->text('app_authentication_secret')->nullable()->after('password');
            $table->text('app_authentication_recovery_codes')->nullable()->after('app_authentication_secret');
        });

        // Preserve the original local administrator's password and roles while
        // bringing the starter account under the enforced company domain.
        if (
            DB::table('users')->where('email', 'admin@thebandlab.local')->exists()
            && ! DB::table('users')->where('email', 'admin@thebandlab.com')->exists()
        ) {
            DB::table('users')
                ->where('email', 'admin@thebandlab.local')
                ->update(['email' => 'admin@thebandlab.com']);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'app_authentication_secret',
                'app_authentication_recovery_codes',
            ]);
        });
    }
};
