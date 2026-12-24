<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('page');
            $table->string('key');
            $table->string('title')->default('');
            $table->string('subtitle')->nullable();
            $table->json('content')->nullable();
            $table->string('image')->nullable();
            $table->string('image2')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['page', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_blocks');
    }
};
