<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            // Mencegah customer memberi lebih dari 1 ulasan untuk proyek yang sama.
            // Karena project_id nullable, constraint ini hanya berlaku efektif
            // untuk baris yang project_id-nya terisi.
            $table->unique(['customer_id', 'project_id']);
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropUnique(['customer_id', 'project_id']);
        });
    }
};