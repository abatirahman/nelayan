<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Bersihkan data duplikat pada tabel desas
        $duplicateDesas = DB::table('desas')
            ->select('nama_desa')
            ->groupBy('nama_desa')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('nama_desa');

        foreach ($duplicateDesas as $namaDesa) {
            $records = DB::table('desas')
                ->where('nama_desa', $namaDesa)
                ->orderBy('id', 'asc')
                ->get();

            // Pertahankan record yang sudah memiliki relasi di tabel kelompoks, atau record pertama (ID terkecil)
            $primaryRecord = null;
            foreach ($records as $record) {
                if (DB::table('kelompoks')->where('desa_id', $record->id)->exists()) {
                    $primaryRecord = $record;
                    break;
                }
            }

            if (! $primaryRecord) {
                $primaryRecord = $records->first();
            }

            // Alihkan foreign key kelompoks dari duplikat ke record utama lalu hapus duplikat
            foreach ($records as $record) {
                if ($record->id !== $primaryRecord->id) {
                    DB::table('kelompoks')
                        ->where('desa_id', $record->id)
                        ->update(['desa_id' => $primaryRecord->id]);

                    DB::table('desas')
                        ->where('id', $record->id)
                        ->delete();
                }
            }
        }

        // 2. Bersihkan data duplikat pada tabel jenis_bantuans
        $duplicateBantuans = DB::table('jenis_bantuans')
            ->select('nama_bantuan')
            ->groupBy('nama_bantuan')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('nama_bantuan');

        foreach ($duplicateBantuans as $namaBantuan) {
            $records = DB::table('jenis_bantuans')
                ->where('nama_bantuan', $namaBantuan)
                ->orderBy('id', 'asc')
                ->get();

            // Pertahankan record yang sudah memiliki relasi di tabel distribusis, atau record pertama (ID terkecil)
            $primaryRecord = null;
            foreach ($records as $record) {
                if (DB::table('distribusis')->where('jenis_bantuan_id', $record->id)->exists()) {
                    $primaryRecord = $record;
                    break;
                }
            }

            if (! $primaryRecord) {
                $primaryRecord = $records->first();
            }

            // Alihkan foreign key distribusis dari duplikat ke record utama lalu hapus duplikat
            foreach ($records as $record) {
                if ($record->id !== $primaryRecord->id) {
                    DB::table('distribusis')
                        ->where('jenis_bantuan_id', $record->id)
                        ->update(['jenis_bantuan_id' => $primaryRecord->id]);

                    DB::table('jenis_bantuans')
                        ->where('id', $record->id)
                        ->delete();
                }
            }
        }

        // 3. Tambahkan constraint unique pada database
        Schema::table('desas', function (Blueprint $table) {
            $table->unique('nama_desa', 'desas_nama_desa_unique');
        });

        Schema::table('jenis_bantuans', function (Blueprint $table) {
            $table->unique('nama_bantuan', 'jenis_bantuans_nama_bantuan_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('desas', function (Blueprint $table) {
            $table->dropUnique('desas_nama_desa_unique');
        });

        Schema::table('jenis_bantuans', function (Blueprint $table) {
            $table->dropUnique('jenis_bantuans_nama_bantuan_unique');
        });
    }
};
