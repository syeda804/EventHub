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
    Schema::create('events', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('title');
        $table->text('description');
        $table->string('category');
        $table->string('venue');
        $table->date('event_date');
        $table->time('event_time');
        $table->decimal('ticket_price', 10, 2)->default(0);
        $table->integer('capacity');
        $table->integer('booked_seats')->default(0);
        $table->string('banner_image')->nullable();
        $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled'])->default('pending');
        $table->enum('ticket_type', ['free', 'paid', 'vip', 'student'])->default('free');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
