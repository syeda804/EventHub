<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendor_bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('vendor_bookings', 'booking_date')) {
                $table->date('booking_date')->nullable()->after('event_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('vendor_bookings', function (Blueprint $table) {
            if (Schema::hasColumn('vendor_bookings', 'booking_date')) {
                $table->dropColumn('booking_date');
            }
        });
    }
};
