<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('basement_posts', function (Blueprint $table): void {
            $table->string('topic', 120)->nullable()->after('name');
            $table->text('body')->change();
            $table->string('edit_token_hash')->nullable()->after('created_ip');
        });
    }

    public function down(): void
    {
        Schema::table('basement_posts', function (Blueprint $table): void {
            $table->dropColumn(['topic', 'edit_token_hash']);
            $table->string('body', 500)->change();
        });
    }
};
