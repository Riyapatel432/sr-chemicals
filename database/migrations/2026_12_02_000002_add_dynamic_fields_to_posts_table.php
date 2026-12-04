<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('hero_bg_image')->nullable()->after('image_alt');
            $table->string('breadcrumb_label')->nullable()->after('hero_bg_image');
            $table->longText('sidebar_html')->nullable()->after('content');
            $table->longText('related_html')->nullable()->after('sidebar_html');
            $table->boolean('is_migrated')->default(false)->after('blade_view');
            $table->integer('sort_order')->default(0)->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn([
                'hero_bg_image',
                'breadcrumb_label',
                'sidebar_html',
                'related_html',
                'is_migrated',
                'sort_order',
            ]);
        });
    }
};
