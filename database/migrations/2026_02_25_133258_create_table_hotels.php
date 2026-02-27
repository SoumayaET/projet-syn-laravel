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
        Schema::create('hotels', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('address');
        $table->integer('stars')->nullable();
        $table->string('phone')->nullable();
        $table->foreignId('destination_id')->constrained('destinations')->onDelete('cascade');
        $table->foreignId('owner_id')->constrained('owners')->onDelete('cascade');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_hotels');
    }
};
