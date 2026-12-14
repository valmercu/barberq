<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Capster;
use App\Models\JadwalCapster;
use App\Models\LayananHarga;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct()
    {
        config(['app.timezone' => 'Asia/Jakarta']);
        date_default_timezone_set('Asia/Jakarta');
    }

    public function dashboard(Request $request)
    {
        return view('admin.dashboard', $this->pageData($request));
    }

    public function capster(Request $request)
    {
        return view('admin.capster', $this->pageData($request));
    }

    public function layanan(Request $request)
    {
        return view('admin.layanan', $this->pageData($request));
    }

    public function jadwal(Request $request)
    {
        return view('admin.jadwal', $this->pageData($request));
    }

    public function riwayat(Request $request)
    {
        return view('admin.riwayat', $this->pageData($request));
    }

    private function pageData(Request $request): array
    {
        $bulanFilter = $request->input('bulan');

        // 0. Otomatis pindahkan antrian aktif yang sudah melewati hari H (H+1) ke status 'Lewat Jadwal'
        Booking::whereIn('status', ['Menunggu Konfirmasi', 'Terkonfirmasi'])
            ->whereHas('jadwalCapster', function ($q) {
                $q->where('tanggal', '<', date('Y-m-d'));
            })
            ->update([
                'status' => 'Lewat Jadwal',
                'keterangan_batal' => 'Otomatis: Melewati batas jadwal H+1 tanpa penyelesaian',
            ]);

        // Daftar bulan unik dari seluruh jadwal (kompatibel untuk MySQL & SQLite)
        $daftarBulan = JadwalCapster::pluck('tanggal')
            ->map(fn($tgl) => substr((string) $tgl, 0, 7))
            ->unique()
            ->sortDesc()
            ->values();

        // 1. Pesanan Aktif / Antrian Masuk (Hanya hari ini & mendatang)
        $bookings = Booking::with(['pelanggan', 'layananHarga', 'jadwalCapster.capster'])
            ->whereIn('status', ['Menunggu Konfirmasi', 'Terkonfirmasi'])
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->when($bulanFilter, function ($q) use ($bulanFilter) {
                $q->whereHas('jadwalCapster', function ($jq) use ($bulanFilter) {
                    $jq->where('tanggal', 'like', $bulanFilter . '%');
                });
            })
            ->orderByDesc('waktu_pesan')
            ->get();

        // 2. Arsip Riwayat Transaksi (Selesai, Dibatalkan, & Lewat Jadwal)
        $riwayatBookings = Booking::riwayat()
            ->when($bulanFilter, function ($q) use ($bulanFilter) {
                $q->whereHas('jadwalCapster', function ($jq) use ($bulanFilter) {
                    $jq->where('tanggal', 'like', $bulanFilter . '%');
                });
            })
            ->get();

        // 3. Statistik Ringkasan
        $selesaiList = $riwayatBookings->where('status', 'Selesai');
        $totalPendapatan = $selesaiList->sum(fn($b) => $b->layananHarga->harga ?? 0);
        $totalSelesai = $selesaiList->count();
        $totalDibatalkan = $riwayatBookings->whereIn('status', ['Dibatalkan', 'Lewat Jadwal'])->count();

        $layananTerlaris = $selesaiList->groupBy('layanan_harga_id')
            ->sortByDesc(fn($g) => $g->count())
            ->first()?->first()?->layananHarga?->nama_layanan ?? '-';

        $capsterTerfavorit = $selesaiList->groupBy(fn($b) => $b->jadwalCapster->capster_id ?? 0)
            ->sortByDesc(fn($g) => $g->count())
            ->first()?->first()?->jadwalCapster?->capster?->nama ?? '-';

        $statistik = [
            'total_pendapatan' => $totalPendapatan,
            'total_selesai' => $totalSelesai,
            'total_dibatalkan' => $totalDibatalkan,
            'layanan_terlaris' => $layananTerlaris,
            'capster_terfavorit' => $capsterTerfavorit,
        ];

        // 4. Data Capster & Sisa Kuota Cuti Tahunan (Maks. 12 Hari / Tahun Berjalan)
        $capsters = Capster::all();
        $tahunIni = date('Y');
        $sisaCuti = [];

        foreach ($capsters as $c) {
            $terpakai = JadwalCapster::where('capster_id', $c->id)
                ->where('is_deleted', false)
                ->where('is_aktif', false)
                ->whereYear('tanggal', $tahunIni)
                ->where('keterangan', 'like', 'Cuti Tahunan%')
                ->count();

            $sisaCuti[$c->id] = max(0, 12 - $terpakai);
        }

        // 5. Layanan Aktif (durasi > 0)
        $layanans = LayananHarga::where('durasi', '>', 0)->get();

        // 6. Jadwal Cuti / Libur Capster (hanya hari ini & mendatang)
        $jadwals = JadwalCapster::with('capster')
            ->where('is_deleted', false)
            ->where('is_aktif', false)
            ->where('tanggal', '>=', date('Y-m-d'))
            ->orderBy('tanggal')
            ->get();

        return compact(
            'bookings',
            'riwayatBookings',
            'statistik',
            'capsters',
            'sisaCuti',
            'layanans',
            'jadwals',
            'daftarBulan',
            'bulanFilter'
        );
    }

    public function updateStatusBooking(Request $request, $id)
    {
        return $this->updateStatus($request, $id);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Terkonfirmasi,Selesai,Dibatalkan',
            'keterangan_batal' => 'required_if:status,Dibatalkan|nullable|string|max:200',
        ], [
            'keterangan_batal.required_if' => 'Alasan penolakan/pembatalan wajib dipilih atau diisi.',
        ]);

        $booking = Booking::with(['pelanggan', 'layananHarga', 'jadwalCapster.capster'])->findOrFail($id);
        $statusBaru = $request->status;

        // Validasi: Pesanan hanya bisa ditandai Selesai saat waktu mulai jadwal cukur sudah tiba/lewat
        $waktuMulai = Carbon::parse($booking->jadwalCapster->tanggal . ' ' . $booking->slot_jam);
        if ($statusBaru === 'Selesai' && now()->lessThan($waktuMulai)) {
            $tglFmt = $waktuMulai->format('d-m-Y');
            $jamFmt = $waktuMulai->format('H:i');
            $errMsg = "Pesanan {$booking->kode_booking} dijadwalkan pada {$tglFmt} pukul {$jamFmt} WIB. Tombol Selesai baru aktif saat jadwal dimulai.";

            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $errMsg], 422)
                : back()->withErrors(['status_error' => $errMsg]);
        }

        $booking->status = $statusBaru;
        if ($statusBaru === 'Dibatalkan') {
            $booking->keterangan_batal = 'Admin: ' . trim($request->keterangan_batal);
        }
        $booking->save();

        if ($statusBaru === 'Terkonfirmasi') {
            $jamMulai = Carbon::parse($booking->slot_jam);
            $jamHadir = $jamMulai->copy()->subMinutes(30)->format('H:i');
            $tglFmt = Carbon::parse($booking->jadwalCapster->tanggal)->format('d-m-Y');

            $waPelanggan = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $booking->pelanggan->no_hp));
            $pesanWa = "Halo *{$booking->pelanggan->nama}*!\n\n"
                . "Pesanan potong rambut Anda di *Barber'Q* telah *TERKONFIRMASI*.\n\n"
                . "- *Kode Booking:* {$booking->kode_booking}\n"
                . "- *Layanan:* {$booking->layananHarga->nama_layanan}\n"
                . "- *Capster:* {$booking->jadwalCapster->capster->nama}\n"
                . "- *Tanggal:* {$tglFmt}\n"
                . "- *Jadwal Cukur:* Pukul {$jamMulai->format('H:i')} WIB\n\n"
                . "*PENGINGAT PENTING:*\n"
                . "Mohon hadir *30 menit sebelum waktu pencukuran* (maksimal pukul *{$jamHadir} WIB*) untuk persiapan dan menghindari keterlambatan antrean.\n\n"
                . "Terima kasih, sampai jumpa di Barber'Q!";

            $waModalData = [
                'kode' => $booking->kode_booking,
                'nama' => $booking->pelanggan->nama,
                'no_hp' => $booking->pelanggan->no_hp,
                'jam_hadir' => $jamHadir,
                'jam_cukur' => $jamMulai->format('H:i'),
                'url' => "https://wa.me/{$waPelanggan}?text=" . urlencode($pesanWa),
            ];

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Booking {$booking->kode_booking} berhasil dikonfirmasi.",
                    'booking_id' => $booking->id,
                    'status' => $booking->status,
                    'wa_modal' => $waModalData,
                ]);
            }

            return back()
                ->with('success', "Booking {$booking->kode_booking} berhasil dikonfirmasi.")
                ->with('wa_modal', $waModalData);
        }

        if ($statusBaru === 'Selesai') {
            $msg = "Booking {$booking->kode_booking} telah selesai.";
            return $request->expectsJson()
                ? response()->json(['success' => true, 'message' => $msg, 'booking_id' => $booking->id, 'status' => $booking->status])
                : back()->with('success', $msg);
        }

        $msg = "Booking {$booking->kode_booking} dibatalkan dan slot jam dibuka kembali.";
        return $request->expectsJson()
            ? response()->json(['success' => true, 'message' => $msg, 'booking_id' => $booking->id, 'status' => $booking->status])
            : back()->with('success', $msg);
    }

    public function rescheduleBooking(Request $request, $id)
    {
        return $this->reschedule($request, $id);
    }

    public function reschedule(Request $request, $id)
    {
        $batasMaksimal = now()->addDays(14)->format('Y-m-d');

        $request->validate([
            'capster_id' => 'required|exists:capsters,id',
            'tanggal' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:' . $batasMaksimal],
            'slot_jam' => 'required|string',
        ], [
            'tanggal.after_or_equal' => 'Tanggal jadwal baru tidak boleh di masa lalu.',
            'tanggal.before_or_equal' => 'Pemindahan jadwal hanya dapat dilakukan maksimal 14 hari ke depan.',
        ]);

        $booking = Booking::with(['pelanggan', 'layananHarga', 'jadwalCapster.capster'])->findOrFail($id);

        if (!in_array($booking->status, ['Menunggu Konfirmasi', 'Terkonfirmasi'])) {
            $errMsg = 'Hanya pesanan aktif yang dapat dipindahkan jadwalnya.';
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $errMsg], 422)
                : back()->withErrors(['resc_error' => $errMsg]);
        }

        $durasi = (int) $booking->layananHarga->durasi;
        $jamMulai = (int) explode(':', $request->slot_jam)[0];
        $jamSelesai = $jamMulai + $durasi;

        if ($jamMulai < 9 || $jamSelesai > 21) {
            $errMsg = 'Slot jam melebihi jam operasional (09:00–21:00).';
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $errMsg], 422)
                : back()->withErrors(['resc_error' => $errMsg]);
        }

        if ($request->tanggal === date('Y-m-d') && $jamMulai <= (int) date('H')) {
            $errMsg = 'Slot jam baru sudah terlewat untuk hari ini.';
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $errMsg], 422)
                : back()->withErrors(['resc_error' => $errMsg]);
        }

        try {
            DB::transaction(function () use ($request, $booking, $jamMulai, $jamSelesai) {
                $jadwalBaru = JadwalCapster::firstOrCreate(
                    [
                        'capster_id' => $request->capster_id,
                        'tanggal' => $request->tanggal,
                        'is_deleted' => false,
                    ],
                    [
                        'is_aktif' => true,
                        'keterangan' => 'Operasional Reguler',
                    ]
                );

                $jadwalBaru = JadwalCapster::where('id', $jadwalBaru->id)->lockForUpdate()->first();

                if (!$jadwalBaru->is_aktif) {
                    throw new \Exception('Capster tujuan sedang libur/cuti pada tanggal tersebut.');
                }

                // Cek bentrok dengan mengecualikan ID booking yang sedang di-reschedule
                $bookingsLain = Booking::with('layananHarga')
                    ->where('jadwal_capster_id', $jadwalBaru->id)
                    ->where('id', '!=', $booking->id)
                    ->whereIn('status', ['Menunggu Konfirmasi', 'Terkonfirmasi', 'Selesai'])
                    ->get();

                $jamTerisi = [];
                foreach ($bookingsLain as $b) {
                    $s = (int) explode(':', $b->slot_jam)[0];
                    $d = (int) $b->layananHarga->durasi;
                    for ($h = $s; $h < $s + $d; $h++) {
                        $jamTerisi[] = $h;
                    }
                }

                for ($h = $jamMulai; $h < $jamSelesai; $h++) {
                    if (in_array($h, $jamTerisi)) {
                        throw new \Exception('Slot jam tujuan sudah terisi oleh pesanan lain.');
                    }
                }

                $booking->jadwal_capster_id = $jadwalBaru->id;
                $booking->slot_jam = $request->slot_jam;
                $booking->save();
            });

            $msg = "Jadwal booking {$booking->kode_booking} berhasil dipindahkan.";
            return $request->expectsJson()
                ? response()->json(['success' => true, 'message' => $msg, 'booking_id' => $booking->id])
                : back()->with('success', $msg);
        } catch (\Exception $e) {
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $e->getMessage()], 422)
                : back()->withErrors(['resc_error' => $e->getMessage()]);
        }
    }

    private function pesanGagalUploadFoto(Request $request): string
    {
        $kode = $request->hasFile('foto') ? $request->file('foto')->getError() : null;

        $sebab = match ($kode) {
            UPLOAD_ERR_INI_SIZE => 'ukuran file melebihi batas upload_max_filesize (' . ini_get('upload_max_filesize') . ')',
            UPLOAD_ERR_FORM_SIZE => 'ukuran file melebihi batas form',
            UPLOAD_ERR_PARTIAL => 'proses upload terputus, silakan coba lagi',
            UPLOAD_ERR_NO_TMP_DIR => 'folder sementara (upload_tmp_dir) PHP tidak tersedia atau tidak bisa ditulis',
            UPLOAD_ERR_CANT_WRITE => 'server gagal menulis file sementara',
            UPLOAD_ERR_EXTENSION => 'upload dihentikan oleh ekstensi PHP',
            default => 'terjadi kesalahan saat PHP memproses file',
        };

        return 'Foto gagal diunggah: ' . $sebab . '. Gunakan format JPG/PNG/WEBP dengan ukuran maksimal 5 MB.';
    }

    public function storeCapster(Request $request)
    {
        $request->merge([
            'nama' => is_string($request->nama) ? ucwords(strtolower(trim($request->nama))) : $request->nama,
            'no_hp' => is_string($request->no_hp) ? trim($request->no_hp) : $request->no_hp,
        ]);

        $request->validate([
            'nama' => ['required', 'string', 'min:2', 'max:100', 'regex:/^(?=.*[a-zA-Z])[a-zA-Z\s\.\'-]+\z/'],
            'no_hp' => ['required', 'string', 'regex:/^08[0-9]{7,13}\z/'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'nama.regex' => 'Nama capster hanya boleh berisi huruf dan spasi (tidak boleh mengandung angka).',
            'no_hp.regex' => 'Nomor HP capster harus diawali 08 dan berisi 9–15 digit angka.',
            'foto.uploaded' => $this->pesanGagalUploadFoto($request),
            'foto.image' => 'File foto capster harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $pathFoto = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $uploadDir = public_path('uploads/capsters');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext = $file->getClientOriginalExtension() ?: ($file->guessExtension() ?: 'jpg');
            $namaFile = 'capster_' . time() . '_' . uniqid() . '.' . $ext;
            $file->move($uploadDir, $namaFile);
            $pathFoto = 'uploads/capsters/' . $namaFile;
        }

        $capster = Capster::create([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'foto' => $pathFoto,
            'status' => 'Aktif',
        ]);

        return back()->with('success', "Capster {$capster->nama} berhasil ditambahkan.");
    }

    public function updateCapster(Request $request, $id)
    {
        $capster = Capster::findOrFail($id);

        $request->merge([
            'nama' => is_string($request->nama) ? ucwords(strtolower(trim($request->nama))) : $request->nama,
            'no_hp' => is_string($request->no_hp) ? trim($request->no_hp) : $request->no_hp,
        ]);

        $request->validate([
            'nama' => ['required', 'string', 'min:2', 'max:100', 'regex:/^(?=.*[a-zA-Z])[a-zA-Z\s\.\'-]+\z/'],
            'no_hp' => ['required', 'string', 'regex:/^08[0-9]{7,13}\z/'],
            'status' => ['required', 'in:Aktif,Non-Aktif'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'nama.regex' => 'Nama capster hanya boleh berisi huruf dan spasi (tidak boleh mengandung angka).',
            'no_hp.regex' => 'Nomor HP harus diawali 08 dan berisi 9–15 digit angka.',
            'foto.uploaded' => $this->pesanGagalUploadFoto($request),
            'foto.image' => 'File foto capster harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        // Cegah penonaktifan jika capster masih punya pesanan aktif
        if ($request->status === 'Non-Aktif' && $capster->status === 'Aktif') {
            $punyaPesananAktif = Booking::whereHas('jadwalCapster', function ($q) use ($capster) {
                $q->where('capster_id', $capster->id);
            })->whereIn('status', ['Menunggu Konfirmasi', 'Terkonfirmasi'])->exists();

            if ($punyaPesananAktif) {
                return back()->withErrors([
                    'capster_error' => "Capster {$capster->nama} tidak dapat dinonaktifkan karena masih memiliki pesanan aktif."
                ]);
            }
        }

        $pathFoto = $capster->foto;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $uploadDir = public_path('uploads/capsters');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext = $file->getClientOriginalExtension() ?: ($file->guessExtension() ?: 'jpg');
            $namaFile = 'capster_' . time() . '_' . uniqid() . '.' . $ext;
            $file->move($uploadDir, $namaFile);
            if ($capster->foto && file_exists(public_path($capster->foto))) {
                @unlink(public_path($capster->foto));
            }
            $pathFoto = 'uploads/capsters/' . $namaFile;
        }

        $capster->update([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'foto' => $pathFoto,
            'status' => $request->status,
        ]);

        return back()->with('success', "Data capster {$capster->nama} berhasil diperbarui.");
    }

    public function storeLayanan(Request $request)
    {
        $request->merge([
            'nama_layanan' => is_string($request->nama_layanan) ? trim(preg_replace('/\s+/', ' ', $request->nama_layanan)) : $request->nama_layanan,
        ]);

        $request->validate([
            'nama_layanan' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[^0-9]*[a-zA-Z][^0-9]*\z/'],
            'harga' => 'required|numeric|min:1000',
            'durasi' => 'required|integer|min:1|max:3',
        ], [
            'nama_layanan.regex' => 'Nama layanan hanya boleh berisi teks dan tidak boleh mengandung angka.',
            'nama_layanan.min' => 'Nama layanan minimal 2 karakter.',
        ]);

        $namaBersih = $request->nama_layanan;

        // Cek apakah layanan dengan nama yang sama sudah ada (aktif maupun arsip durasi = 0)
        $existing = LayananHarga::whereRaw('LOWER(nama_layanan) = ?', [strtolower($namaBersih)])->first();

        if ($existing) {
            if ((int) $existing->durasi > 0) {
                return back()->withErrors([
                    'layanan_error' => "Layanan '{$existing->nama_layanan}' sudah terdaftar pada daftar layanan aktif.",
                ]);
            }

            // Aktifkan kembali layanan arsip (durasi = 0) dengan tarif dan durasi terbaru
            $existing->nama_layanan = $namaBersih;
            $existing->harga = $request->harga;
            $existing->durasi = $request->durasi;
            $existing->save();

            return back()->with('success', "Layanan '{$existing->nama_layanan}' berhasil diaktifkan kembali.");
        }

        $layanan = LayananHarga::create([
            'nama_layanan' => $namaBersih,
            'harga' => $request->harga,
            'durasi' => $request->durasi,
        ]);

        return back()->with('success', "Layanan '{$layanan->nama_layanan}' berhasil ditambahkan.");
    }

    public function updateLayanan(Request $request, $id)
    {
        $layanan = LayananHarga::findOrFail($id);

        $request->merge([
            'nama_layanan' => is_string($request->nama_layanan) ? trim(preg_replace('/\s+/', ' ', $request->nama_layanan)) : $request->nama_layanan,
        ]);

        $request->validate([
            'nama_layanan' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[^0-9]*[a-zA-Z][^0-9]*\z/', 'unique:layanan_hargas,nama_layanan,' . $layanan->id],
            'harga' => ['required', 'numeric', 'min:1000'],
            'durasi' => ['required', 'integer', 'min:1', 'max:3'],
        ], [
            'nama_layanan.regex' => 'Nama layanan hanya boleh berisi teks dan tidak boleh mengandung angka.',
            'nama_layanan.min' => 'Nama layanan minimal 2 karakter.',
            'nama_layanan.unique' => 'Nama layanan sudah digunakan oleh paket lain.',
        ]);

        $layanan->update([
            'nama_layanan' => $request->nama_layanan,
            'harga' => $request->harga,
            'durasi' => $request->durasi,
        ]);

        return back()->with('success', "Layanan '{$layanan->nama_layanan}' berhasil diperbarui.");
    }

    public function destroyLayanan($id)
    {
        $layanan = LayananHarga::findOrFail($id);

        // 1. Tolak jika sedang dipakai pada pesanan yang masih aktif
        $sedangDibooking = Booking::where('layanan_harga_id', $layanan->id)
            ->whereIn('status', ['Menunggu Konfirmasi', 'Terkonfirmasi'])
            ->count();

        if ($sedangDibooking > 0) {
            return back()->withErrors([
                'layanan_error' => "Layanan '{$layanan->nama_layanan}' tidak dapat dihapus karena sedang ada {$sedangDibooking} pesanan aktif.",
            ]);
        }

        $namaLayanan = $layanan->nama_layanan;
        $adaRiwayatLama = Booking::where('layanan_harga_id', $layanan->id)->exists();

        if ($adaRiwayatLama) {
            // 2. Arsipkan dengan durasi = 0 agar hilang dari pilihan tapi riwayat lama tetap tampil utuh
            $layanan->durasi = 0;
            $layanan->save();
        } else {
            // 3. Hapus permanen jika belum pernah ada transaksi sama sekali
            $layanan->delete();
        }

        return back()->with('success', "Layanan '{$namaLayanan}' berhasil dihapus.");
    }

    public function storeJadwal(Request $request)
    {
        $validated = $request->validate([
            'capster_id' => 'required|exists:capsters,id',
            'jenis_cuti' => 'required|in:Libur Mingguan,Cuti Tahunan,Sakit,Libur',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'keterangan' => 'nullable|string|max:255',
        ]);

        if ($validated['jenis_cuti'] === 'Libur Mingguan') {
            $minLiburMingguan = now()->addDays(15)->toDateString();
            if ($validated['tanggal_mulai'] !== $validated['tanggal_selesai'] || $validated['tanggal_mulai'] < $minLiburMingguan) {
                $tglMinFmt = Carbon::parse($minLiburMingguan)->format('d-m-Y');
                return back()->withErrors([
                    'cuti_error' => "Libur Mingguan hanya dipilih 1 hari dan baru bisa diajukan mulai tanggal {$tglMinFmt} ke depan (di luar jendela 14 hari booking pelanggan).",
                ]);
            }
        }

        $capster = Capster::findOrFail($validated['capster_id']);
        $periode = CarbonPeriod::create($validated['tanggal_mulai'], $validated['tanggal_selesai']);
        $daftarTanggal = [];
        foreach ($periode as $tgl) {
            $daftarTanggal[] = $tgl->format('Y-m-d');
        }

        // Validasi: Tolak pengajuan cuti/libur jika masih ada pesanan aktif pada rentang tanggal tersebut
        $bookingBentrok = Booking::with(['pelanggan', 'jadwalCapster'])
            ->whereIn('status', ['Menunggu Konfirmasi', 'Terkonfirmasi'])
            ->whereHas('jadwalCapster', function ($q) use ($capster, $daftarTanggal) {
                $q->where('capster_id', $capster->id)
                    ->where('is_deleted', false)
                    ->whereIn('tanggal', $daftarTanggal);
            })
            ->get();

        if ($bookingBentrok->isNotEmpty()) {
            $daftarKode = $bookingBentrok->map(function ($b) {
                $tgl = Carbon::parse($b->jadwalCapster->tanggal)->format('d-m-Y');
                return "{$b->kode_booking} ({$b->pelanggan->nama}, {$tgl} {$b->slot_jam})";
            })->implode(', ');

            return back()->withErrors([
                'cuti_error' => "Pengajuan {$validated['jenis_cuti']} {$capster->nama} ditolak karena masih ada pesanan aktif: {$daftarKode}. Silakan Pindah Jadwal (Reschedule) atau batalkan pesanan terlebih dahulu.",
            ]);
        }

        // Validasi kuota Cuti Tahunan maksimal 12 hari per tahun kalender (Libur Mingguan tanpa batas kuota)
        if ($validated['jenis_cuti'] === 'Cuti Tahunan') {
            $tanggalPerTahun = [];
            foreach ($daftarTanggal as $tglStr) {
                $thn = substr($tglStr, 0, 4);
                $tanggalPerTahun[$thn][] = $tglStr;
            }

            foreach ($tanggalPerTahun as $thn => $listTgl) {
                $sudahCutiTahunItu = JadwalCapster::where('capster_id', $capster->id)
                    ->where('is_deleted', false)
                    ->where('is_aktif', false)
                    ->whereYear('tanggal', $thn)
                    ->where('keterangan', 'like', 'Cuti Tahunan%')
                    ->whereNotIn('tanggal', $listTgl)
                    ->count();

                if (($sudahCutiTahunItu + count($listTgl)) > 12) {
                    $sisa = max(0, 12 - $sudahCutiTahunItu);
                    return back()->withErrors([
                        'cuti_error' => "Sisa kuota Cuti Tahunan {$capster->nama} di tahun {$thn} tinggal {$sisa} hari (pengajuan: " . count($listTgl) . " hari).",
                    ]);
                }
            }
        }

        $ketTrim = trim((string) ($validated['keterangan'] ?? ''));
        $ketGabung = $ketTrim !== ''
            ? "{$validated['jenis_cuti']} - {$ketTrim}"
            : $validated['jenis_cuti'];

        foreach ($daftarTanggal as $tglStr) {
            JadwalCapster::updateOrCreate(
                [
                    'capster_id' => $capster->id,
                    'tanggal' => $tglStr,
                    'is_deleted' => false,
                ],
                [
                    'is_aktif' => false,
                    'keterangan' => $ketGabung,
                ]
            );
        }

        $tglAwalFmt = Carbon::parse($validated['tanggal_mulai'])->format('d-m-Y');
        $tglAkhirFmt = Carbon::parse($validated['tanggal_selesai'])->format('d-m-Y');
        $rentangLabel = $validated['tanggal_mulai'] === $validated['tanggal_selesai']
            ? $tglAwalFmt
            : "{$tglAwalFmt} s/d {$tglAkhirFmt}";

        return back()->with('success', "Jadwal {$validated['jenis_cuti']} {$capster->nama} pada {$rentangLabel} berhasil disimpan.");
    }

    public function destroyJadwal(Request $request, $id)
    {
        $ids = $request->filled('ids')
            ? array_filter(explode(',', $request->input('ids')))
            : [$id];

        $jadwals = JadwalCapster::with('capster')
            ->whereIn('id', $ids)
            ->where('is_deleted', false)
            ->orderBy('tanggal')
            ->get();

        if ($jadwals->isEmpty()) {
            return back()->withErrors(['cuti_error' => 'Data jadwal cuti tidak ditemukan.']);
        }

        $namaCapster = $jadwals->first()->capster->nama;
        $tglAwal = Carbon::parse($jadwals->first()->tanggal)->format('d-m-Y');
        $tglAkhir = Carbon::parse($jadwals->last()->tanggal)->format('d-m-Y');
        $jumlahHari = $jadwals->count();

        JadwalCapster::whereIn('id', $jadwals->pluck('id'))->update([
            'is_aktif' => true,
            'is_deleted' => true,
        ]);

        $infoTanggal = $jumlahHari > 1
            ? "{$tglAwal} s/d {$tglAkhir} ({$jumlahHari} hari)"
            : $tglAwal;

        return back()->with('success', "Cuti {$namaCapster} pada tanggal {$infoTanggal} dibatalkan. Capster kembali aktif.");
    }
}