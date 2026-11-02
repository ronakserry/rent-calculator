<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('properties', 'input_price')) {
            Schema::table('properties', function (Blueprint $table) {
                $table->unsignedBigInteger('input_price')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('properties', 'input_price')) {
            Schema::table('properties', function (Blueprint $table) {
                $table->dropColumn('input_price');
            });
        }
    }
};