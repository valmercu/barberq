<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Capster;
use App\Models\LayananHarga;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $seedDir = database_path('seeders/data');

        // 1. Pulihkan Data Admin
        $adminJson = $seedDir . '/admins.json';
        if (File::exists($adminJson) && !empty($admins = json_decode(File::get($adminJson), true))) {
            foreach ($admins as $admin) {
                DB::table('admins')->updateOrInsert(
                    ['email' => $admin['email']],
                    $admin
                );
            }
        } else {
            Admin::firstOrCreate(
                ['email' => 'admin@barberq.com'],
                [
                    'nama'     => 'Admin BarberQ',
                    'password' => Hash::make('admin123'),
                ]
            );
        }

        // 2. Pulihkan Data Capster
        $capsterJson = $seedDir . '/capsters.json';
        if (File::exists($capsterJson) && !empty($capsters = json_decode(File::get($capsterJson), true))) {
            foreach ($capsters as $data) {
                Capster::updateOrCreate(
                    ['nama' => $data['nama']],
                    [
                        'no_hp'  => $data['no_hp'],
                        'foto'   => $data['foto'],
                        'status' => $data['status'],
                    ]
                );
            }
        }

        // 3. Pulihkan Layanan & Harga
        $layananJson = $seedDir . '/layanan_hargas.json';
        if (File::exists($layananJson) && !empty($layanans = json_decode(File::get($layananJson), true))) {
            foreach ($layanans as $layanan) {
                DB::table('layanan_hargas')->updateOrInsert(
                    ['nama_layanan' => $layanan['nama_layanan']],
                    $layanan
                );
            }
        } else {
            $defaultLayanan = [
                ['nama_layanan' => 'Gentleman Haircut + Wash', 'harga' => 50000, 'durasi' => 1],
                ['nama_layanan' => 'Haircut + Hair Perming', 'harga' => 150000, 'durasi' => 2],
                ['nama_layanan' => 'Full Coloring + Haircut + Treatment', 'harga' => 280000, 'durasi' => 3],
            ];
            foreach ($defaultLayanan as $l) {
                LayananHarga::firstOrCreate(['nama_layanan' => $l['nama_layanan']], $l);
            }
        }
    }
}