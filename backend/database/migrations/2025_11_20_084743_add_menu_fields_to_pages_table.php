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
        Schema::table('pages', function (Blueprint $table) {
            // Add new fields for menu and SEO
            $table->boolean('published')->default(true)->after('content');
            $table->boolean('show_in_menu')->default(false)->after('published');
            $table->integer('menu_order')->default(0)->after('show_in_menu');
            $table->string('meta_title')->nullable()->after('menu_order');
            $table->text('meta_description')->nullable()->after('meta_title');
            $table->string('meta_keywords')->nullable()->after('meta_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn([
                'published',
                'show_in_menu',
                'menu_order',
                'meta_title',
                'meta_description',
                'meta_keywords'
            ]);
        });
    }
};
