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
        Schema::create('site_popups', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('image');
            $table->string('link_url', 500)->nullable();
            $table->boolean('open_in_new_tab')->default(false);
            $table->string('show_on', 20)->default('all'); // 'all' or 'home'
            $table->string('frequency', 30)->default('once_per_session'); // 'once_per_session', 'once_per_day', 'every_load'
            $table->unsignedInteger('delay_ms')->default(400);
            $table->boolean('is_active')->default(true);
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_popups');
    }
};
