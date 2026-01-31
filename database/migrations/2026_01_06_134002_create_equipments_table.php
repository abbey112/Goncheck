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
        Schema::create('equipments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category'); //heavy, light, vhehicle
            $table->string('serial_number');
            $table->enum('conditions', ['good', 'fair', 'bad'])->default('good');
            $table->enum('status', ['active', 'under_maintenance', 'faulty'])->default('active');
            $table->foreignId('site_id')->constrained('sites')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipments');
    }
};
