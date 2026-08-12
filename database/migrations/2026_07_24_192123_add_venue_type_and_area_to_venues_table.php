<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('venues', function (Blueprint $table) {
            if (!Schema::hasColumn('venues', 'venue_type')) {
                $table->enum('venue_type', ['Indoor', 'Outdoor'])->default('Indoor')->after('category');
            }
            if (!Schema::hasColumn('venues', 'area')) {
                $table->string('area')->nullable()->after('city');
            }
        });
    }

    public function down(): void
    {
        Schema::table('venues', function (Blueprint $table) {
            if (Schema::hasColumn('venues', 'venue_type')) {
                $table->dropColumn('venue_type');
            }
            if (Schema::hasColumn('venues', 'area')) {
                $table->dropColumn('area');
            }
        });
    }
};
