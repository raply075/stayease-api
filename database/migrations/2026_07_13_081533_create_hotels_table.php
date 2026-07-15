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
        $table->string('city');
        $table->text('description');

        $table->decimal('price', 12, 2);

        $table->integer('rating')->default(5);

        $table->string('image')->nullable();

        $table->integer('rooms');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
