<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel ini sengaja tanpa timestamps karena sifatnya snapshot historis
        // yang melekat pada waktu project_versions dibuat.
        Schema::create('project_version_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_version_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_item_id')->nullable()->constrained('project_items')->nullOnDelete();
            $table->string('description');
            $table->decimal('quantity', 10, 2);
            $table->string('unit');
            $table->decimal('unit_price', 15, 2);
            $table->decimal('amount', 15, 2);
            $table->string('status');
            $table->integer('order_number')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_version_items');
    }
};
