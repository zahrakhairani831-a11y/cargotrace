<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('carriers')
            ->where('mode', '!=', 'OCEAN')
            ->update(['mode' => 'OCEAN']);
    }

    public function down(): void
    {
        // Sea-only mode enforcement does not restore non-ocean modes.
    }
};
