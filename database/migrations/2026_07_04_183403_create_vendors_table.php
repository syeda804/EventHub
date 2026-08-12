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
    Schema::create('vendors', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('business_name');
        $table->enum('category', ['Photography','Catering','Decoration','Sound','Security']);
        $table->text('description');
        $table->string('phone');
        $table->string('location');
        $table->decimal('price_from', 10, 2);
        $table->string('portfolio_image')->nullable();
        $table->decimal('rating', 3, 1)->default(0);
        $table->integer('events_completed')->default(0);
        $table->enum('status', ['pending','approved','rejected'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};
