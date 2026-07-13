<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pindahkan data lama (kalau ada) sebelum kolomnya dihapus.
        if (Schema::hasColumn('portfolios', 'before_image') || Schema::hasColumn('portfolios', 'after_image')) {
            $portfolios = DB::table('portfolios')->select('id', 'before_image', 'after_image')->get();

            foreach ($portfolios as $portfolio) {
                $order = 0;

                if (! empty($portfolio->before_image)) {
                    DB::table('portfolio_images')->insert([
                        'portfolio_id' => $portfolio->id,
                        'image_path' => $portfolio->before_image,
                        'type' => 'before',
                        'is_cover' => true, // default cover ke foto before untuk data lama
                        'order_number' => $order++,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                if (! empty($portfolio->after_image)) {
                    DB::table('portfolio_images')->insert([
                        'portfolio_id' => $portfolio->id,
                        'image_path' => $portfolio->after_image,
                        'type' => 'after',
                        'is_cover' => empty($portfolio->before_image), // cover ke after kalau before kosong
                        'order_number' => $order++,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        Schema::table('portfolios', function (Blueprint $table) {
            if (Schema::hasColumn('portfolios', 'before_image')) {
                $table->dropColumn('before_image');
            }
            if (Schema::hasColumn('portfolios', 'after_image')) {
                $table->dropColumn('after_image');
            }
        });
    }

    public function down(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {
            $table->string('before_image')->nullable();
            $table->string('after_image')->nullable();
        });
    }
};