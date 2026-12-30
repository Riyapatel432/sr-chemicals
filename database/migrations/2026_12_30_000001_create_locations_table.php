<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('badge_text')->nullable()->default('Global Export Division');
            $table->string('badge_icon', 100)->nullable()->default('bi-globe2');
            $table->string('title');
            $table->text('description')->nullable();
            $table->json('hubs')->nullable();
            $table->string('button_label')->nullable()->default('Explore Export Services');
            $table->string('page_url', 500)->nullable();
            $table->string('image')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
