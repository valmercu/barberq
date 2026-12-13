<?php

use App\Models\Capster;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

Artisan::command('barberq:backup', function () {
    $destDir = public_path('images/barberq');
    $seedDir = database_path('seeders/data');

    File::ensureDirectoryExists($destDir);
    File::ensureDirectoryExists($seedDir);

    // 1. Backup Foto & Data Capster
    $capsterData = [];
    foreach (Capster::all() as $capster) {
        $fotoPermanen = $capster->foto;

        if ($capster->foto && File::exists(public_path($capster->foto))) {
            $ext = pathinfo($capster->foto, PATHINFO_EXTENSION) ?: 'jpg';
            $namaFileBaru = 'capster-' . Str::slug($capster->nama) . '.' . $ext;
            $pathBaru = 'images/barberq/' . $namaFileBaru;

            if ($capster->foto !== $pathBaru) {
                File::copy(public_path($capster->foto), public_path($pathBaru));
                $capster->update(['foto' => $pathBaru]);
            }

            $fotoPermanen = $pathBaru;
        }

        $capsterData[] = [
            'nama'   => $capster->nama,
            'no_hp'  => $capster->no_hp,
            'foto'   => $fotoPermanen,
            'status' => $capster->status,
        ];
    }

    File::put(
        $seedDir . '/capsters.json',
        json_encode($capsterData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
    );

    // 2. Backup Admin & Layanan saja (tanpa riwayat booking)
    foreach (['admins', 'layanan_hargas'] as $tabel) {
        if (Schema::hasTable($tabel)) {
            $rows = DB::table($tabel)->get()->map(fn ($row) => (array) $row)->toArray();
            File::put(
                "{$seedDir}/{$tabel}.json",
                json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
            );
        }
    }

    // Hapus file backup riwayat jika sempat terbuat sebelumnya
    File::delete([
        $seedDir . '/bookings.json',
        $seedDir . '/pesanans.json',
        $seedDir . '/jadwal_capsters.json',
    ]);

    $this->info('Backup selesai! Hanya Capster, Admin, dan Layanan yang disimpan.');
})->purpose('Backup data Capster, Admin, dan Layanan tanpa riwayat booking');

Artisan::command('capster:backup', function () {
    $this->call('barberq:backup');
});