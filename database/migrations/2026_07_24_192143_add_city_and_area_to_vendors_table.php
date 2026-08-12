<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            if (!Schema::hasColumn('vendors', 'city')) {
                $table->string('city')->nullable()->after('location');
            }
            if (!Schema::hasColumn('vendors', 'area')) {
                $table->string('area')->nullable()->after('city');
            }
        });
    }

    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            if (Schema::hasColumn('vendors', 'city')) {
                $table->dropColumn('city');
            }
            if (Schema::hasColumn('vendors', 'area')) {
                $table->dropColumn('area');
            }
        });
    }
};
