<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE reservasi DROP CONSTRAINT IF EXISTS reservasi_status_reservasi_check');
        DB::statement("ALTER TABLE reservasi ADD CONSTRAINT reservasi_status_reservasi_check CHECK (status_reservasi::text = ANY (ARRAY['Pending', 'Confirmed', 'Checked-In', 'Checked-Out', 'Batal', 'Selesai', 'Expired']::text[]))");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE reservasi DROP CONSTRAINT IF EXISTS reservasi_status_reservasi_check');
        DB::statement("ALTER TABLE reservasi ADD CONSTRAINT reservasi_status_reservasi_check CHECK (status_reservasi::text = ANY (ARRAY['Pending', 'Confirmed', 'Checked-In', 'Checked-Out', 'Batal']::text[]))");
    }
};
