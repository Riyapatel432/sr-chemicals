<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Expand locations table so every detail on both the About Us card
     * and the full Location Export page is dynamically managed from Admin.
     */
    public function up(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
            $table->string('hero_badge')->nullable()->after('slug');
            $table->string('hero_title')->nullable()->after('hero_badge');
            $table->text('hero_subtitle')->nullable()->after('hero_title');
            $table->string('hero_bg_image')->nullable()->after('hero_subtitle');
            $table->string('hero_card_label')->nullable()->after('hero_bg_image');
            $table->string('hero_card_title')->nullable()->after('hero_card_label');
            $table->string('hero_card_subtitle')->nullable()->after('hero_card_title');
            $table->string('breadcrumb_label')->nullable()->after('hero_card_subtitle');
            $table->boolean('show_locations_breadcrumb')->default(true)->after('breadcrumb_label');

            $table->string('banner_image')->nullable()->after('show_locations_breadcrumb');
            $table->string('banner_alt')->nullable()->after('banner_image');
            $table->string('meta_factory')->nullable()->after('banner_alt');
            $table->string('meta_sailings')->nullable()->after('meta_factory');
            $table->string('meta_corridor')->nullable()->after('meta_sailings');

            $table->string('intro_heading')->nullable()->after('meta_corridor');
            $table->json('intro_paragraphs')->nullable()->after('intro_heading');
            $table->json('port_badges')->nullable()->after('intro_paragraphs');

            $table->string('industries_heading')->nullable()->after('port_badges');
            $table->text('industries_subtitle')->nullable()->after('industries_heading');
            $table->json('industries')->nullable()->after('industries_subtitle');

            $table->string('portfolio_heading')->nullable()->after('industries');
            $table->text('portfolio_subtitle')->nullable()->after('portfolio_heading');
            $table->string('portfolio_col_grade')->nullable()->after('portfolio_subtitle');
            $table->string('portfolio_col_app')->nullable()->after('portfolio_col_grade');
            $table->json('portfolio_rows')->nullable()->after('portfolio_col_app');

            $table->string('usps_heading')->nullable()->after('portfolio_rows');
            $table->text('usps_subtitle')->nullable()->after('usps_heading');
            $table->json('usps')->nullable()->after('usps_subtitle');

            $table->string('cta_heading')->nullable()->after('usps');
            $table->text('cta_description')->nullable()->after('cta_heading');
            $table->string('cta_phone')->nullable()->after('cta_description');
            $table->string('cta_phone_url')->nullable()->after('cta_phone');
            $table->string('cta_email')->nullable()->after('cta_phone_url');
            $table->string('cta_address')->nullable()->after('cta_email');
            $table->string('cta_hours')->nullable()->after('cta_address');
            $table->string('cta_button_label')->nullable()->after('cta_hours');
            $table->string('cta_button_url')->nullable()->after('cta_button_label');

            $table->json('tags')->nullable()->after('cta_button_url');

            $table->string('sidebar_desk_title')->nullable()->after('tags');
            $table->string('sidebar_phone')->nullable()->after('sidebar_desk_title');
            $table->string('sidebar_email')->nullable()->after('sidebar_phone');
            $table->string('sidebar_location')->nullable()->after('sidebar_email');
            $table->string('sidebar_hubs_title')->nullable()->after('sidebar_location');
            $table->json('sidebar_hubs')->nullable()->after('sidebar_hubs_title');
            $table->json('sidebar_products')->nullable()->after('sidebar_hubs');
            $table->text('sidebar_about_text')->nullable()->after('sidebar_products');

            $table->string('related_subheading')->nullable()->after('sidebar_about_text');
            $table->string('related_heading')->nullable()->after('related_subheading');
            $table->text('related_subtitle')->nullable()->after('related_heading');

            // SEO Fields
            $table->string('meta_title')->nullable()->after('related_subtitle');
            $table->text('meta_description')->nullable()->after('meta_title');
            $table->text('meta_keywords')->nullable()->after('meta_description');
            $table->string('canonical_url')->nullable()->after('meta_keywords');
            $table->string('og_title')->nullable()->after('canonical_url');
            $table->text('og_description')->nullable()->after('og_title');
            $table->string('og_url')->nullable()->after('og_description');
            $table->string('og_image')->nullable()->after('og_url');
            $table->longText('schema_markup')->nullable()->after('og_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            $table->dropColumn([
                'slug', 'hero_badge', 'hero_title', 'hero_subtitle', 'hero_bg_image',
                'hero_card_label', 'hero_card_title', 'hero_card_subtitle',
                'breadcrumb_label', 'show_locations_breadcrumb',
                'banner_image', 'banner_alt', 'meta_factory', 'meta_sailings', 'meta_corridor',
                'intro_heading', 'intro_paragraphs', 'port_badges',
                'industries_heading', 'industries_subtitle', 'industries',
                'portfolio_heading', 'portfolio_subtitle', 'portfolio_col_grade', 'portfolio_col_app', 'portfolio_rows',
                'usps_heading', 'usps_subtitle', 'usps',
                'cta_heading', 'cta_description', 'cta_phone', 'cta_phone_url', 'cta_email',
                'cta_address', 'cta_hours', 'cta_button_label', 'cta_button_url',
                'tags',
                'sidebar_desk_title', 'sidebar_phone', 'sidebar_email', 'sidebar_location',
                'sidebar_hubs_title', 'sidebar_hubs', 'sidebar_products', 'sidebar_about_text',
                'related_subheading', 'related_heading', 'related_subtitle',
                'meta_title', 'meta_description', 'meta_keywords', 'canonical_url',
                'og_title', 'og_description', 'og_url', 'og_image', 'schema_markup',
            ]);
        });
    }
};
