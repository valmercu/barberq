<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Capster;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CapsterPhotoUploadTest extends TestCase
{
    private array $createdFiles = [];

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

    protected function tearDown(): void
    {
        foreach ($this->createdFiles as $relativePath) {
            $full = public_path($relativePath);
            if (is_file($full)) {
                @unlink($full);
            }
        }

        parent::tearDown();
    }

    private function createAdmin(): Admin
    {
        return Admin::create([
            'nama' => 'Admin Test',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);
    }

    public function test_update_capster_can_replace_photo(): void
    {
        $admin = $this->createAdmin();
        $capster = Capster::create([
            'nama' => 'Andi Pratama',
            'no_hp' => '0846136495',
            'status' => 'Aktif',
        ]);

        $file1 = UploadedFile::fake()->image('foto1.jpg', 800, 600);
        $this->actingAs($admin)->put(route('admin.capster.update', $capster->id), [
            'nama' => 'Andi Pratama',
            'no_hp' => '0846136495',
            'status' => 'Aktif',
            'foto' => $file1,
        ])->assertSessionHasNoErrors();

        $capster->refresh();
        $this->assertNotNull($capster->foto);
        $this->createdFiles[] = $capster->foto;
        $firstPath = public_path($capster->foto);
        $this->assertFileExists($firstPath);

        $file2 = UploadedFile::fake()->image('foto2.png', 800, 600);
        $this->actingAs($admin)->put(route('admin.capster.update', $capster->id), [
            'nama' => 'Andi Pratama',
            'no_hp' => '0846136495',
            'status' => 'Aktif',
            'foto' => $file2,
        ])->assertSessionHasNoErrors();

        $capster->refresh();
        $this->createdFiles[] = $capster->foto;
        $this->assertFileDoesNotExist($firstPath);
        $this->assertFileExists(public_path($capster->foto));
    }

    public function test_failed_php_upload_shows_indonesian_error_message(): void
    {
        $admin = $this->createAdmin();
        $capster = Capster::create([
            'nama' => 'Andi Pratama',
            'no_hp' => '0846136495',
            'status' => 'Aktif',
        ]);

        $tmpFile = tempnam(sys_get_temp_dir(), 'upl');
        file_put_contents($tmpFile, 'dummy');
        $failedUpload = new UploadedFile($tmpFile, 'besar.jpg', 'image/jpeg', UPLOAD_ERR_INI_SIZE, true);

        $response = $this->actingAs($admin)->put(route('admin.capster.update', $capster->id), [
            'nama' => 'Andi Pratama',
            'no_hp' => '0846136495',
            'status' => 'Aktif',
            'foto' => $failedUpload,
        ]);

        $response->assertSessionHasErrors('foto');
        $errors = session('errors')->get('foto');
        $this->assertStringContainsString('Foto gagal diunggah', $errors[0]);
    }

    public function test_capster_view_includes_client_side_compression_fallback(): void
    {
        $admin = $this->createAdmin();

        $html = $this->actingAs($admin)->get(route('admin.capster'))->getContent();
        $this->assertStringContainsString('kompresFileDenganCanvas', $html);
        $this->assertStringContainsString('pastikanFotoSiapUpload', $html);
    }
}
