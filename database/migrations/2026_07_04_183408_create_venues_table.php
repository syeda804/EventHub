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
    Schema::create('venues', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('name');
        $table->enum('category', ['Wedding Hall','Banquet Hall','Conference Room','Concert Arena','Birthday Hall','Rooftop','Farmhouse','Other']);
        $table->text('description');
        $table->string('address');
        $table->string('city');
        $table->integer('min_capacity');
        $table->integer('max_capacity');
        $table->decimal('price_per_day', 10, 2);
        $table->decimal('price_per_hour', 10, 2)->nullable();
        $table->json('amenities')->nullable();
        $table->string('image')->nullable();
        $table->decimal('rating', 3, 1)->default(0);
        $table->enum('status', ['pending','approved','rejected'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venues');
    }
};
