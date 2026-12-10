<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('basement_posts', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 80)->nullable();
            $table->string('body', 500);
            $table->string('created_ip', 45)->nullable();
            $table->boolean('is_hidden')->default(false)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('basement_posts');
    }
};
