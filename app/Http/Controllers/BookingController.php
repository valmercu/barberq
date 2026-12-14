<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Capster;
use App\Models\JadwalCapster;
use App\Models\LayananHarga;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    // Daftar 12 jam operasional standar: 09:00 s/d 20:00 (tutup 21:00)
    private array $jamOperasional = [9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20];

    public function __construct()
    {
        config(['app.timezone' => 'Asia/Jakarta']);
        date_default_timezone_set('Asia/Jakarta');
    }

    public function index()
    {
        $capsters = Capster::where('status', 'Aktif')
            ->with([
                'jadwalCapsters' => function ($q) {
                    $q->where('tanggal', now()->toDateString())->where('is_deleted', false);
                }
            ])
            ->get();

        $layanans = LayananHarga::where('durasi', '>', 0)->get();

        return view('pelanggan.index', compact('capsters', 'layanans'));
    }

    /**
     * Halaman wizard booking pelanggan
     */
    public function reservasi()
    {
        $hariIni = now()->toDateString();
        $batasMaksimal = now()->addDays(14)->toDateString();

        $capsters = Capster::where('status', 'Aktif')
            ->with([
                'jadwalCapsters' => function ($q) use ($hariIni, $batasMaksimal) {
                    $q->where('tanggal', '>=', $hariIni)
                        ->where('tanggal', '<=', $batasMaksimal)
                        ->where('is_deleted', false)
                        ->where('is_aktif', false);
                }
            ])
            ->get();

        $layanans = LayananHarga::where('durasi', '>', 0)->get();

        return view('pelanggan.reservasi', compact('capsters', 'layanans'));
    }

    /**
     * Halaman cek status & pembatalan mandiri
     */
    public function cekBooking()
    {
        return view('pelanggan.cek');
    }

    /**
     * Endpoint JSON untuk mengecek slot tersedia berdasarkan Capster, Tanggal, dan Durasi Layanan
     */
    public function cekSlot(Request $request)
    {
        $request->validate([
            'capster_id' => 'required|exists:capsters,id',
            'tanggal' => 'required|date',
            'layanan_id' => 'required|exists:layanan_hargas,id',
            'ignore_booking_id' => 'nullable|integer',
        ]);

        // Batasi pengecekan slot maksimal 14 hari ke depan
        $batasMaksimal = now()->addDays(14)->format('Y-m-d');
        if ($request->tanggal > $batasMaksimal) {
            return response()->json([
                'libur' => true,
                'keterangan' => 'Booking online hanya dapat dilakukan maksimal 14 hari ke depan (s/d ' . \Carbon\Carbon::parse($batasMaksimal)->format('d-m-Y') . ').',
                'slots' => []
            ]);
        }

        $layanan = LayananHarga::findOrFail($request->layanan_id);
        if ((int) $layanan->durasi <= 0) {
            return response()->json([
                'libur' => true,
                'keterangan' => 'Layanan tersebut sudah tidak tersedia.',
                'slots' => []
            ]);
        }

        $capster = Capster::findOrFail($request->capster_id);
        $durasi = (int) $layanan->durasi;

        // Cek apakah capster dinonaktifkan / diliburkan KHUSUS pada tanggal tersebut
        $jadwal = JadwalCapster::where('capster_id', $capster->id)
            ->where('tanggal', $request->tanggal)
            ->where('is_deleted', false)
            ->first();

        if ($jadwal && !$jadwal->is_aktif) {
            $alasan = $jadwal->keterangan ?: 'Libur / Cuti';
            return response()->json([
                'libur' => true,
                'keterangan' => "Capster {$capster->nama} sedang libur pada tanggal {$request->tanggal} ({$alasan}). Silakan pilih tanggal atau capster lain.",
                'slots' => []
            ]);
        }

        // Ambil daftar jam yang sudah terisi (kecuali booking yang sedang di-reschedule)
        $ignoreBookingId = $request->filled('ignore_booking_id') ? (int) $request->ignore_booking_id : null;
        $jamTerisi = $this->getJamTerisi($jadwal, $ignoreBookingId);

        $isHariIni = ($request->tanggal === date('Y-m-d'));
        $jamSekarang = (int) date('H');

        $slots = [];
        foreach ($this->jamOperasional as $jamMulai) {
            $jamSelesai = $jamMulai + $durasi;

            // Sembunyikan slot jika waktu selesai melewati jam tutup (21:00)
            if ($jamSelesai > 21) {
                continue;
            }

            $tersedia = true;
            $statusLabel = '';

            // 1. Blokir jam yang sudah lewat jika pelanggan memilih tanggal hari ini
            if ($isHariIni && $jamMulai <= $jamSekarang) {
                $tersedia = false;
                $statusLabel = ' (Lewat)';
            } else {
                // 2. Cek apakah seluruh rentang jam (slotJam + durasi) kosong
                for ($h = $jamMulai; $h < $jamSelesai; $h++) {
                    if (in_array($h, $jamTerisi)) {
                        $tersedia = false;
                        $statusLabel = ' (Penuh)';
                        break;
                    }
                }
            }

            $slots[] = [
                'jam' => sprintf('%02d:00', $jamMulai),
                'label' => sprintf('%02d:00 - %02d:00', $jamMulai, $jamSelesai),
                'tersedia' => $tersedia,
                'status_label' => $statusLabel,
            ];
        }

        return response()->json([
            'libur' => false,
            'slots' => $slots
        ]);
    }

    /**
     * Menyimpan transaksi booking baru dengan validasi ulang anti double-booking
     */
    public function store(Request $request)
    {
        $batasMaksimal = now()->addDays(14)->format('Y-m-d');

        $request->merge([
            'nama' => is_string($request->nama) ? trim(preg_replace('/\s+/', ' ', $request->nama)) : $request->nama,
            'no_hp' => is_string($request->no_hp) ? trim($request->no_hp) : $request->no_hp,
        ]);

        $request->validate([
            'nama' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[a-zA-Z\s\.\'-]+$/'],
            'no_hp' => ['required', 'string', 'regex:/^08[0-9]{7,13}\z/'],
            'capster_id' => 'required|exists:capsters,id',
            'layanan_harga_id' => 'required|exists:layanan_hargas,id',
            'tanggal' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:' . $batasMaksimal],
            'slot_jam' => 'required|string',
        ], [
            'nama.regex' => 'Nama lengkap hanya boleh berisi huruf dan spasi (tidak boleh mengandung angka atau simbol).',
            'nama.min' => 'Nama lengkap minimal 2 huruf.',
            'tanggal.after_or_equal' => 'Tanggal booking tidak boleh di masa lalu.',
            'tanggal.before_or_equal' => 'Booking online hanya dapat dilakukan maksimal 14 hari ke depan.',
            'no_hp.regex' => 'Nomor HP harus diawali 08 dan berisi 9–15 digit angka.',
        ]);

        $layanan = LayananHarga::findOrFail($request->layanan_harga_id);
        if ((int) $layanan->durasi <= 0) {
            return back()->withInput()->withErrors(['slot_jam' => 'Layanan tersebut sudah tidak tersedia.']);
        }

        $durasi = (int) $layanan->durasi;
        $jamMulai = (int) explode(':', $request->slot_jam)[0];
        $jamSelesai = $jamMulai + $durasi;

        if ($jamMulai < 9 || $jamSelesai > 21) {
            return back()->withInput()->withErrors(['slot_jam' => 'Slot jam melebihi jam operasional (09:00–21:00).']);
        }

        if ($request->tanggal === date('Y-m-d') && $jamMulai <= (int) date('H')) {
            return back()->withInput()->withErrors(['slot_jam' => 'Slot jam tersebut sudah terlewat untuk hari ini. Silakan pilih jam berikutnya.']);
        }

        $namaBersih = ucwords(strtolower($request->nama));
        $noHpBersih = $request->no_hp;

        try {
            $booking = DB::transaction(function () use ($request, $namaBersih, $noHpBersih, $jamMulai, $jamSelesai) {
                $jadwal = JadwalCapster::firstOrCreate(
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

                // Kunci baris jadwal selama proses pengecekan (Anti Double Booking)
                $jadwal = JadwalCapster::where('id', $jadwal->id)->lockForUpdate()->first();

                if (!$jadwal->is_aktif) {
                    throw new \Exception('Capster libur pada tanggal yang dipilih. Silakan pilih tanggal lain.');
                }

                // Verifikasi ulang ketersediaan seluruh slot berurutan
                $jamTerisi = $this->getJamTerisi($jadwal);
                for ($h = $jamMulai; $h < $jamSelesai; $h++) {
                    if (in_array($h, $jamTerisi)) {
                        throw new \Exception('Maaf, slot jam tersebut baru saja dipesan pelanggan lain. Silakan pilih jam lain.');
                    }
                }

                $pelanggan = Pelanggan::firstOrCreate([
                    'nama' => $namaBersih,
                    'no_hp' => $noHpBersih,
                ]);

                // Generate Kode Booking Unik (contoh: BQ-A8F21)
                do {
                    $kodeBooking = 'BQ-' . strtoupper(Str::random(5));
                } while (Booking::where('kode_booking', $kodeBooking)->exists());

                return Booking::create([
                    'kode_booking' => $kodeBooking,
                    'jadwal_capster_id' => $jadwal->id,
                    'pelanggan_id' => $pelanggan->id,
                    'layanan_harga_id' => $request->layanan_harga_id,
                    'slot_jam' => $request->slot_jam,
                    'waktu_pesan' => now(),
                    'status' => 'Menunggu Konfirmasi',
                ]);
            });

            return redirect()
                ->route('booking.bill', $booking->kode_booking)
                ->with('booking_baru', [
                    'kode' => $booking->kode_booking,
                    'no_hp' => $noHpBersih,
                ]);
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['slot_jam' => $e->getMessage()]);
        }
    }

    /**
     * Menampilkan halaman Bill Booking + membentuk link WhatsApp (wa.me)
     */
    public function bill($kode)
    {
        $booking = Booking::with(['pelanggan', 'layananHarga', 'jadwalCapster.capster'])
            ->where('kode_booking', $kode)
            ->firstOrFail();

        $jamMulai = (int) explode(':', $booking->slot_jam)[0];
        $jamSelesai = $jamMulai + (int) $booking->layananHarga->durasi;
        $rentangJam = sprintf('%02d:00 - %02d:00', $jamMulai, $jamSelesai);

        $waRaw = env('BARBERSHOP_WA', '081234567890');
        $waNumber = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $waRaw));

        $pesanWa = "Halo *Barber'Q*, saya setuju dan ingin mengonfirmasi bill booking berikut:\n\n"
            . "• *Kode Booking:* {$booking->kode_booking}\n"
            . "• *Nama:* {$booking->pelanggan->nama}\n"
            . "• *No. HP:* {$booking->pelanggan->no_hp}\n"
            . "• *Layanan:* {$booking->layananHarga->nama_layanan} ({$booking->layananHarga->durasi} Jam)\n"
            . "• *Capster:* {$booking->jadwalCapster->capster->nama}\n"
            . "• *Tanggal:* {$booking->jadwalCapster->tanggal}\n"
            . "• *Jam:* {$rentangJam} WIB\n"
            . "• *Total Biaya:* Rp " . number_format($booking->layananHarga->harga, 0, ',', '.') . "\n\n"
            . "Mohon untuk di-ACC. Terima kasih!";

        $waUrl = "https://wa.me/{$waNumber}?text=" . urlencode($pesanWa);

        return view('pelanggan.bill', compact('booking', 'rentangJam', 'waUrl'));
    }

    /**
     * Cek status pesanan (AJAX untuk deteksi perangkat & form manual)
     */
    public function cekPesanan(Request $request)
    {
        $request->validate([
            'kode_booking' => 'required|string',
            'no_hp' => 'required|string',
        ]);

        $booking = Booking::with(['pelanggan', 'layananHarga', 'jadwalCapster.capster'])
            ->where('kode_booking', strtoupper(trim($request->kode_booking)))
            ->whereHas('pelanggan', function ($q) use ($request) {
                $q->where('no_hp', trim($request->no_hp));
            })
            ->first();

        if (!$booking) {
            return response()->json([
                'found' => false,
                'message' => 'Data booking tidak ditemukan. Pastikan Kode Booking dan No. HP sesuai.',
            ], 404);
        }

        $start = (int) explode(':', $booking->slot_jam)[0];
        $end = $start + (int) $booking->layananHarga->durasi;

        $waktuMulai = \Carbon\Carbon::parse($booking->jadwalCapster->tanggal . ' ' . $booking->slot_jam);
        $batasBatal = $waktuMulai->copy()->subMinutes(30);

        $statusAktif = in_array($booking->status, ['Menunggu Konfirmasi', 'Terkonfirmasi']);
        $masihDalamWaktu = now()->lessThan($batasBatal);
        $bisaBatal = $statusAktif && $masihDalamWaktu;

        $infoBatal = null;
        if ($statusAktif && !$masihDalamWaktu) {
            $infoBatal = now()->greaterThanOrEqualTo($waktuMulai)
                ? 'Jadwal booking sudah melewati waktu mulai sehingga tidak dapat dibatalkan mandiri.'
                : 'Pembatalan mandiri ditutup (maksimal 30 menit sebelum jadwal cukur). Hubungi admin via WA jika mendesak.';
        }

        return response()->json([
            'found' => true,
            'bisa_batal' => $bisaBatal,
            'info_batal' => $infoBatal,
            'data' => [
                'kode_booking' => $booking->kode_booking,
                'nama' => $booking->pelanggan->nama,
                'no_hp' => $booking->pelanggan->no_hp,
                'layanan' => $booking->layananHarga->nama_layanan,
                'harga' => 'Rp ' . number_format($booking->layananHarga->harga, 0, ',', '.'),
                'capster' => $booking->jadwalCapster->capster->nama,
                'tanggal' => $booking->jadwalCapster->tanggal,
                'jam' => sprintf('%02d:00 - %02d:00', $start, $end),
                'status' => $booking->status,
            ],
        ]);
    }

    /**
     * Pembatalan Booking Mandiri oleh Pelanggan (mendukung Form Redirect & JSON)
     */
    public function batalBooking(Request $request)
    {
        $request->validate([
            'kode_booking' => 'required|string',
            'no_hp' => 'required|string',
            'alasan_batal' => 'nullable|string|max:200',
        ]);

        $booking = Booking::with(['pelanggan', 'jadwalCapster.capster'])
            ->where('kode_booking', strtoupper(trim($request->kode_booking)))
            ->whereHas('pelanggan', function ($q) use ($request) {
                $q->where('no_hp', trim($request->no_hp));
            })
            ->first();

        if (!$booking) {
            $msg = 'Data booking tidak ditemukan. Pastikan Kode Booking dan Nomor HP sesuai.';
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $msg], 404)
                : back()->withErrors(['batal_error' => $msg]);
        }

        if (!in_array($booking->status, ['Menunggu Konfirmasi', 'Terkonfirmasi'])) {
            $msg = "Pesanan berstatus '{$booking->status}' tidak dapat dibatalkan.";
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $msg], 422)
                : back()->withErrors(['batal_error' => $msg]);
        }

        $waktuMulai = \Carbon\Carbon::parse($booking->jadwalCapster->tanggal . ' ' . $booking->slot_jam);
        $batasBatal = $waktuMulai->copy()->subMinutes(30);

        if (now()->greaterThanOrEqualTo($batasBatal)) {
            $msg = now()->greaterThanOrEqualTo($waktuMulai)
                ? 'Gagal membatalkan: Jadwal booking sudah terlewat.'
                : 'Gagal membatalkan: Pembatalan mandiri maksimal 30 menit sebelum jadwal cukur dimulai.';

            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $msg], 422)
                : back()->withErrors(['batal_error' => $msg]);
        }

        $alasan = trim($request->alasan_batal ?? '');
        $booking->status = 'Dibatalkan';
        $booking->keterangan_batal = $alasan !== ''
            ? "Pelanggan: {$alasan}"
            : 'Dibatalkan mandiri oleh pelanggan';
        $booking->save();

        $msgSukses = "Booking {$booking->kode_booking} berhasil dibatalkan. Slot jam telah dibuka kembali.";
        return $request->expectsJson()
            ? response()->json(['success' => true, 'message' => $msgSukses])
            : back()->with('batal_success', $msgSukses);
    }

    // Alias jika ada route lama yang masih memanggil batalkan()
    public function batalkan(Request $request)
    {
        return $this->batalBooking($request);
    }

    /**
     * Helper: Mengembalikan array integer jam-jam yang sedang terkunci oleh booking aktif
     */
    private function getJamTerisi(?JadwalCapster $jadwal, ?int $ignoreBookingId = null): array
    {
        if (!$jadwal) {
            return [];
        }

        $bookingsAktif = Booking::with('layananHarga')
            ->where('jadwal_capster_id', $jadwal->id)
            ->whereIn('status', ['Menunggu Konfirmasi', 'Terkonfirmasi', 'Selesai'])
            ->when($ignoreBookingId, function ($q) use ($ignoreBookingId) {
                $q->where('id', '!=', $ignoreBookingId);
            })
            ->get();

        $terisi = [];
        foreach ($bookingsAktif as $b) {
            $start = (int) explode(':', $b->slot_jam)[0];
            $durasi = (int) $b->layananHarga->durasi;
            for ($h = $start; $h < $start + $durasi; $h++) {
                $terisi[] = $h;
            }
        }

        return array_unique($terisi);
    }
}