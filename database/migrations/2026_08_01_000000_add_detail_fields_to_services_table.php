<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            if (! Schema::hasColumn('services', 'slug')) {
                $table->string('slug')->nullable()->unique()->after('title');
            }
            if (! Schema::hasColumn('services', 'category_tag')) {
                $table->string('category_tag')->nullable()->after('slug');
            }
            if (! Schema::hasColumn('services', 'subtitle')) {
                $table->string('subtitle')->nullable()->after('category_tag');
            }
            if (! Schema::hasColumn('services', 'full_description')) {
                $table->text('full_description')->nullable()->after('description');
            }
            if (! Schema::hasColumn('services', 'material')) {
                // The image column is added by a later legacy migration.
                $table->string('material')->nullable()->after('description');
            }
            if (! Schema::hasColumn('services', 'colors')) {
                $table->string('colors')->nullable()->after('material');
            }
            if (! Schema::hasColumn('services', 'finishing')) {
                $table->string('finishing')->nullable()->after('colors');
            }
            if (! Schema::hasColumn('services', 'warranty')) {
                $table->string('warranty')->nullable()->after('finishing');
            }
            if (! Schema::hasColumn('services', 'estimation')) {
                $table->string('estimation')->nullable()->after('warranty');
            }
            if (! Schema::hasColumn('services', 'gallery_images')) {
                $table->json('gallery_images')->nullable()->after('estimation');
            }
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'slug',
                'category_tag',
                'subtitle',
                'full_description',
                'material',
                'colors',
                'finishing',
                'warranty',
                'estimation',
                'gallery_images',
            ]);
        });
    }
};
