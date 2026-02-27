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
        Schema::create('cafes', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('address');
        $table->string('phone')->nullable();
        $table->foreignId('destination_id')->constrained('destinations')->onDelete('cascade');
        $table->foreignId('owner_id')->constrained('owners')->onDelete('cascade');
        $table->string('opening_hours')->nullable();
        $table->decimal('average_price', 10, 2)->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_cafes');
    }
};
