@extends('layouts.admin')

@section('title', "Layanan & Harga — Barber'Q")
@section('page-title', 'Layanan & Harga')
@section('page-subtitle', 'Kelola daftar paket layanan barbershop, tarif harga, dan estimasi durasi pengerjaan.')

@section('content')
    @include('admin.partials.alerts')

    <div class="bq-split">
        <!-- TAMBAH LAYANAN BARU -->
        <div class="card bq-card--form">
            <div class="card-header bq-card__hebq-brown">
                <span class="bq-card__plus">+</span>
                <span>Tambah Layanan</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.layanan.store') }}" class="bq-form-stack">
                    @csrf
                    <div>
                        <label class="form-label small fw-semibold">Nama Layanan</label>
                        <input type="text" name="nama_layanan" id="tambah-layanan-nama"
                            class="form-control form-control-sm" placeholder="Nama Layanan"
                            pattern="[^0-9]*[a-zA-Z][^0-9]*"
                            title="Nama layanan hanya boleh berisi teks dan tidak boleh mengandung angka"
                            oninput="this.value = this.value.replace(/[0-9]/g, '')" required>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Harga</label>
                        <input type="number" name="harga" class="form-control form-control-sm" placeholder="Harga"
                            min="1000" required>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Durasi</label>
                        <select name="durasi" class="form-select form-select-sm" required>
                            <option value="1">1 Jam</option>
                            <option value="2">2 Jam</option>
                            <option value="3">3 Jam</option>
                        </select>
                    </div>
                    <button type="submit" class="btn bq-btn-green btn-sm fw-semibold">+ Tambah Layanan</button>
                </form>
            </div>
        </div>

        <!-- DAFTAR LAYANAN (KLIK BARIS UNTUK EDIT & HAPUS) -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <span class="fw-bold">Layanan &amp; Harga</span>
                    <small class="bq-card__hint">Klik baris untuk edit / hapus</small>
                </div>
                <span class="bq-hebq-pill bq-hebq-pill--cream">{{ $layanans->count() }} layanan</span>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Layanan</th>
                            <th>Harga</th>
                            <th>Durasi</th>
                            <th class="pe-3"></th>
                        </tr>
                    </thead>
                    <tbody id="tbody-layanan">
                        @foreach ($layanans as $l)
                            @php
                                $aktifCount = \App\Models\Booking::where('layanan_harga_id', $l->id)
                                    ->whereIn('status', ['Menunggu Konfirmasi', 'Terkonfirmasi'])
                                    ->count();
                                $durasiPill = match ((int) $l->durasi) {
                                    1 => 'bq-pill--sky',
                                    2 => 'bq-pill--yellow',
                                    default => 'bq-pill--pink',
                                };
                            @endphp
                            <tr class="row-clickable"
                                data-update-url="{{ route('admin.layanan.update', $l->id) }}"
                                data-delete-url="{{ route('admin.layanan.destroy', $l->id) }}"
                                data-nama="{{ $l->nama_layanan }}" data-harga="{{ $l->harga }}"
                                data-durasi="{{ $l->durasi }}" data-aktif="{{ $aktifCount }}"
                                onclick="bukaModalKelolaLayanan(this)">
                                <td class="fw-semibold ps-3">{{ $l->nama_layanan }}</td>
                                <td class="text-nowrap">
                                    <span class="bq-price">Rp {{ number_format($l->harga, 0, ',', '.') }}</span>
                                </td>
                                <td>
                                    <span class="bq-pill {{ $durasiPill }}">{{ $l->durasi }} Jam</span>
                                </td>
                                <td class="pe-3 text-end">
                                    <span class="bq-row-edit" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 20h9" />
                                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" />
                                        </svg>
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

@push('modals')
    <!-- POP-UP MODAL KELOLA LAYANAN & HARGA (EDIT & HAPUS DALAM 1 FORM MODAL) -->
    <div class="modal fade bq-modal" id="modalKelolaLayanan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bq-modal__head">
                    <h6 class="modal-title fw-bold mb-0">Kelola Layanan & Harga</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <!-- Form Edit Layanan -->
                    <form method="POST" id="form-edit-layanan" action="">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">
                                Nama Layanan <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama_layanan" id="edit-layanan-nama"
                                class="form-control form-control-sm" pattern="[^0-9]*[a-zA-Z][^0-9]*"
                                title="Nama layanan hanya boleh berisi teks dan tidak boleh mengandung angka"
                                oninput="this.value = this.value.replace(/[0-9]/g, '')" required>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-7">
                                <label class="form-label small fw-semibold mb-1">
                                    Tarif Harga (Rp) <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="harga" id="edit-layanan-harga"
                                    class="form-control form-control-sm" min="1000" required>
                            </div>
                            <div class="col-5">
                                <label class="form-label small fw-semibold mb-1">
                                    Durasi <span class="text-danger">*</span>
                                </label>
                                <select name="durasi" id="edit-layanan-durasi" class="form-select form-select-sm"
                                    required>
                                    <option value="1">1 Jam</option>
                                    <option value="2">2 Jam</option>
                                    <option value="3">3 Jam</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mb-3">
                            <button type="submit" class="btn btn-dark btn-sm fw-semibold">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>

                    <!-- Zona Hapus Layanan -->
                    <div class="border-top pt-3">
                        <div class="small fw-semibold text-danger mb-2">Hapus Layanan</div>

                        <div id="box-layanan-dibooking" class="alert alert-warning small py-2 mb-2 d-none">
                            Layanan ini tidak dapat dihapus karena sedang digunakan pada
                            <strong id="warn-layanan-jumlah"></strong> pesanan aktif.
                        </div>

                        <div id="box-layanan-aman" class="d-flex justify-content-between align-items-center gap-2">
                            <span class="small text-muted">Hilangkan layanan dari daftar pilihan pelanggan.</span>
                            <form method="POST" id="form-hapus-layanan" action=""
                                onsubmit="return confirm('Yakin ingin menghapus layanan ini? Riwayat transaksi lama tetap tersimpan.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold">
                                    Hapus Layanan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        function bukaModalKelolaLayanan(row) {
            document.getElementById('form-edit-layanan').action = row.dataset.updateUrl;
            document.getElementById('form-hapus-layanan').action = row.dataset.deleteUrl;
            document.getElementById('edit-layanan-nama').value = (row.dataset.nama || '').replace(/[0-9]/g, '');
            document.getElementById('edit-layanan-harga').value = row.dataset.harga;
            document.getElementById('edit-layanan-durasi').value = row.dataset.durasi;

            const aktifCount = parseInt(row.dataset.aktif || '0', 10);
            const boxWarning = document.getElementById('box-layanan-dibooking');
            const boxAman = document.getElementById('box-layanan-aman');

            if (aktifCount > 0) {
                document.getElementById('warn-layanan-jumlah').textContent = aktifCount;
                boxWarning.classList.remove('d-none');
                boxAman.classList.add('d-none');
            } else {
                boxWarning.classList.add('d-none');
                boxAman.classList.remove('d-none');
            }

            new bootstrap.Modal(document.getElementById('modalKelolaLayanan')).show();
        }

        // Auto-refresh tabel layanan
        setInterval(async () => {
            if (document.querySelector('.modal.show')) return;

            try {
                const urlObj = new URL(window.location.href);
                urlObj.searchParams.set('_rt', Date.now());

                const res = await fetch(urlObj.toString(), {
                    cache: 'no-store',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!res.ok) return;

                const html = await res.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const elBaru = doc.getElementById('tbody-layanan');
                const elLama = document.getElementById('tbody-layanan');

                if (elBaru && elLama && elLama.innerHTML !== elBaru.innerHTML) {
                    elLama.innerHTML = elBaru.innerHTML;
                }
            } catch (e) {
                console.warn('Sync data layanan tertunda:', e);
            }
        }, 3000);
    </script>
@endpush
