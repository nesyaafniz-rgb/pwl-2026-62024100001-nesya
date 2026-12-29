<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Samakan nilai status lama dengan alur modul: done -> completed.
     */
    public function up(): void
    {
        DB::table('registrations')
            ->where('status', 'done')
            ->update(['status' => 'completed']);
    }

    /**
     * Kembalikan ke nilai lama.
     */
    public function down(): void
    {
        DB::table('registrations')
            ->where('status', 'completed')
            ->update(['status' => 'done']);
    }
};