<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_plans', function (Blueprint $table) {
            if (!Schema::hasColumn('ai_plans', 'venue_type')) {
                $table->enum('venue_type', ['Indoor', 'Outdoor'])->nullable()->after('city');
            }
            if (!Schema::hasColumn('ai_plans', 'theme')) {
                $table->string('theme')->nullable()->after('venue_type');
            }
            if (!Schema::hasColumn('ai_plans', 'design_image')) {
                $table->string('design_image')->nullable()->after('ai_response');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ai_plans', function (Blueprint $table) {
            foreach (['venue_type', 'theme', 'design_image'] as $col) {
                if (Schema::hasColumn('ai_plans', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
