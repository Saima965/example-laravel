<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->time('event_start_time')->nullable()->after('event_date');
            $table->time('event_end_time')->nullable()->after('event_start_time');
        });

        DB::table('events')->whereNull('event_start_time')->update([
            'event_start_time' => DB::raw('event_time'),
            'event_end_time' => DB::raw('event_time'),
        ]);

        Schema::table('events', function (Blueprint $table) {
            $table->time('event_time')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['event_start_time', 'event_end_time']);
            $table->time('event_time')->nullable(false)->change();
        });
    }
};
