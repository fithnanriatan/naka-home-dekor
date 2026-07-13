<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom yang dibutuhkan untuk sistem multi-role
     * (admin & customer) di atas tabel users bawaan Laravel/Breeze.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->after('name');
            $table->string('phone')->nullable()->unique()->after('email');
            $table->enum('role', ['admin', 'customer'])->default('customer')->after('phone');
        });

        // email dibuat nullable karena customer tidak wajib punya email (lihat spek 3.2).
        // Dipakai raw statement agar tidak butuh dependency doctrine/dbal.
        DB::statement('ALTER TABLE users MODIFY email VARCHAR(255) NULL');
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'phone', 'role']);
        });

        DB::statement('ALTER TABLE users MODIFY email VARCHAR(255) NOT NULL');
    }
};
