<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('city');
            $table->string('neighborhood');
            $table->string('property_type')->nullable();
            $table->unsignedInteger('area');
            $table->string('usage');
            $table->unsignedTinyInteger('number_of_rooms');
            $table->string('floor');
            $table->unsignedSmallInteger('construction_year');

            $table->boolean('has_metro')->default(false);
            $table->boolean('has_school')->default(false);
            $table->boolean('has_shopping_center')->default(false);
            $table->boolean('has_parking')->default(false);
            $table->boolean('has_storage')->default(false);
            $table->boolean('has_elevator')->default(false);
            $table->boolean('has_hospital')->default(false);

            $table->unsignedBigInteger('total_deposit')->nullable();
            $table->unsignedBigInteger('deposit_amount')->nullable();
            $table->unsignedBigInteger('rent_amount')->nullable();

            $table->timestamps();

            $table->index(['city', 'neighborhood']);
            $table->index('property_type');
            $table->index('usage');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
