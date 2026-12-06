<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('authors', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('bio')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('articles', function (Blueprint $table): void {
            $table->foreignId('author_id')
                ->nullable()
                ->after('creator_credit')
                ->constrained('authors')
                ->nullOnDelete();
        });

        $now = now();
        $authors = [
            ['name' => 'オズ', 'slug' => 'oz', 'sort_order' => 1],
            ['name' => 'が☆ジェームズ', 'slug' => 'ga-james', 'sort_order' => 2],
            ['name' => '順平', 'slug' => 'junpei', 'sort_order' => 3],
            ['name' => 'ナオキ', 'slug' => 'naoki', 'sort_order' => 4],
            ['name' => 'PeckWillMadeIt', 'slug' => 'peckwillmadeit', 'sort_order' => 5],
        ];

        foreach ($authors as $author) {
            $authorId = DB::table('authors')->insertGetId([
                ...$author,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('articles')
                ->where('creator_credit', $author['name'])
                ->update(['author_id' => $authorId]);
        }
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('author_id');
        });

        Schema::dropIfExists('authors');
    }
};
