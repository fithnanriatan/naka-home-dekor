<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {
            if (! Schema::hasColumn('portfolios', 'client_name')) {
                $table->string('client_name')->nullable()->after('description');
            }
            if (! Schema::hasColumn('portfolios', 'location')) {
                $table->string('location')->nullable()->after('client_name');
            }
            if (! Schema::hasColumn('portfolios', 'completed_at')) {
                $table->string('completed_at')->nullable()->after('location');
            }
        });
    }

    public function down(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {
            $table->dropColumn(['client_name', 'location', 'completed_at']);
        });
    }
};
