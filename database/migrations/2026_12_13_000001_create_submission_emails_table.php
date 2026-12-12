<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submission_emails', function (Blueprint $table) {
            $table->id();
            $table->morphs('submission');
            $table->string('form', 50);
            $table->string('audience', 20);
            $table->string('recipient');
            $table->string('status', 20)->index();
            $table->string('message_id')->nullable();
            $table->string('reason')->nullable();
            $table->boolean('fallback_logged')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submission_emails');
    }
};
