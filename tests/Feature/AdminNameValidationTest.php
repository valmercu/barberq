<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Capster;
use App\Models\LayananHarga;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminNameValidationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropAllTables();

        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('password');
            $table->timestamps();
        });

        Schema::create('capsters', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('no_hp', 20);
            $table->string('foto')->nullable();
            $table->string('status')->default('Aktif');
            $table->timestamps();
        });

        Schema::create('jadwal_capsters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('capster_id')->constrained('capsters')->onDelete('cascade');
            $table->date('tanggal');
            $table->boolean('is_aktif')->default(true);
            $table->string('keterangan')->nullable();
            $table->boolean('is_deleted')->default(false);
            $table->timestamps();
        });

        Schema::create('layanan_hargas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_layanan');
            $table->integer('harga');
            $table->integer('durasi');
            $table->timestamps();
        });

        Schema::create('pelanggans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('no_hp', 20);
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking', 20)->unique();
            $table->foreignId('jadwal_capster_id')->constrained('jadwal_capsters')->onDelete('cascade');
            $table->foreignId('pelanggan_id')->constrained('pelanggans')->onDelete('cascade');
            $table->foreignId('layanan_harga_id')->constrained('layanan_hargas')->onDelete('cascade');
            $table->string('slot_jam', 10);
            $table->dateTime('waktu_pesan');
            $table->string('status', 30)->default('Menunggu Konfirmasi');
            $table->string('keterangan_batal', 255)->nullable();
            $table->string('catatan_gagal')->nullable();
            $table->timestamps();
        });
    }

    private function createAdmin(): Admin
    {
        return Admin::create([
            'nama' => 'Admin Test',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);
    }

    public function test_store_and_update_capster_reject_numeric_names(): void
    {
        $admin = $this->createAdmin();

        foreach (['12345', 'Budi123', 'Capster 1', '...'] as $invalidName) {
            $this->actingAs($admin)->post(route('admin.capster.store'), [
                'nama' => $invalidName,
                'no_hp' => '081234567890',
            ])->assertSessionHasErrors('nama');
        }

        $this->assertDatabaseCount('capsters', 0);

        $capster = Capster::create([
            'nama' => 'Budi Santoso',
            'no_hp' => '081234567890',
            'status' => 'Aktif',
        ]);

        foreach (['99999', 'Budi 2', 'Rama01'] as $invalidName) {
            $this->actingAs($admin)->put(route('admin.capster.update', $capster->id), [
                'nama' => $invalidName,
                'no_hp' => '081234567890',
                'status' => 'Aktif',
            ])->assertSessionHasErrors('nama');
        }

        $this->assertDatabaseHas('capsters', [
            'id' => $capster->id,
            'nama' => 'Budi Santoso',
        ]);
    }

    public function test_store_and_update_layanan_reject_numeric_names_and_allow_valid_text(): void
    {
        $admin = $this->createAdmin();

        foreach (['12345', 'Haircut 1', 'Potong 2 Jam', '+++'] as $invalidService) {
            $this->actingAs($admin)->post(route('admin.layanan.store'), [
                'nama_layanan' => $invalidService,
                'harga' => 50000,
                'durasi' => 1,
            ])->assertSessionHasErrors('nama_layanan');
        }

        $this->assertDatabaseCount('layanan_hargas', 0);

        $this->actingAs($admin)->post(route('admin.layanan.store'), [
            'nama_layanan' => 'Gentleman Haircut + Wash',
            'harga' => 50000,
            'durasi' => 1,
        ])->assertSessionHasNoErrors();

        $layanan = LayananHarga::firstOrFail();
        $this->assertSame('Gentleman Haircut + Wash', $layanan->nama_layanan);

        foreach (['12345', 'Haircut 3', 'Paket 99'] as $invalidService) {
            $this->actingAs($admin)->put(route('admin.layanan.update', $layanan->id), [
                'nama_layanan' => $invalidService,
                'harga' => 60000,
                'durasi' => 1,
            ])->assertSessionHasErrors('nama_layanan');
        }

        $this->actingAs($admin)->put(route('admin.layanan.update', $layanan->id), [
            'nama_layanan' => 'Haircut & Beard Trim',
            'harga' => 60000,
            'durasi' => 1,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('layanan_hargas', [
            'id' => $layanan->id,
            'nama_layanan' => 'Haircut & Beard Trim',
        ]);
    }

    public function test_capster_and_layanan_views_block_numbers_in_name_inputs(): void
    {
        $admin = $this->createAdmin();

        $capsterHtml = $this->actingAs($admin)->get(route('admin.capster'))->getContent();
        $this->assertStringContainsString('id="tambah-capster-nama"', $capsterHtml);
        $this->assertStringContainsString('id="edit-capster-nama"', $capsterHtml);
        $this->assertStringContainsString("replace(/[^a-zA-Z\\s\\.\\'-]/g, '')", $capsterHtml);

        $layananHtml = $this->actingAs($admin)->get(route('admin.layanan'))->getContent();
        $this->assertStringContainsString('id="tambah-layanan-nama"', $layananHtml);
        $this->assertStringContainsString('id="edit-layanan-nama"', $layananHtml);
        $this->assertStringContainsString("replace(/[0-9]/g, '')", $layananHtml);
    }
}
