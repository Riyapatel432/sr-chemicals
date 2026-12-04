<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->text('hero_subtitle')->nullable()->after('hero_tag');
            $table->string('prod_pill')->nullable()->after('image_alt');
            $table->longText('quick_details')->nullable()->after('packaging');
            $table->longText('spec_tabs')->nullable()->after('quick_details');
            $table->longText('related_tabs')->nullable()->after('spec_tabs');
            $table->longText('category_uses')->nullable()->after('related_tabs');
            $table->string('category_banner_image')->nullable()->after('category_uses');
            $table->integer('sort_order')->default(0)->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'hero_subtitle',
                'prod_pill',
                'quick_details',
                'spec_tabs',
                'related_tabs',
                'category_uses',
                'category_banner_image',
                'sort_order',
            ]);
        });
    }
};
