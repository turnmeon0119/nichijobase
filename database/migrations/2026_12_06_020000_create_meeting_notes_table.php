<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meeting_notes', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->date('meeting_date');
            $table->string('participants', 500)->nullable();
            $table->text('summary');
            $table->text('decisions')->nullable();
            $table->string('stage')->default('planning');
            $table->string('podcast_url', 2048)->nullable();
            $table->boolean('is_public')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['is_public', 'published_at']);
            $table->index('meeting_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meeting_notes');
    }
};
