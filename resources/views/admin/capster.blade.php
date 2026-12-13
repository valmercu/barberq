@extends('layouts.admin')

@section('title', "Data Capster — Barber'Q")
@section('page-title', 'Manajemen Data Capster')
@section('page-subtitle', 'Kelola daftar capster aktif, foto profil, dan kuota cuti tahunan.')

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">
    <style>
        .crop-box-wrap {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 10px;
            margin-top: 8px;
        }

        .crop-stage {
            width: 100%;
            max-height: 240px;
            overflow: hidden;
            border-radius: 8px;
            background: #0f172a;
        }

        .crop-stage img {
            display: block;
            max-width: 100%;
        }

        .bq-avatar--photo {
            width: 32px !important;
            height: 32px !important;
            min-width: 32px;
            border-radius: 50% !important;
            overflow: hidden !important;
            padding: 0 !important;
            border: 1px solid #cbd5e1;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            vertical-align: middle;
        }

        .bq-avatar--photo img {
            width: 32px !important;
            height: 32px !important;
            border-radius: 50% !important;
            object-fit: cover !important;
            object-position: center 15%;
            display: block !important;
        }
    </style>

    @include('admin.partials.alerts')

    <div class="bq-split">
        {{-- TAMBAH CAPSTER BARU --}}
        <div class="card bq-card--form">
            <div class="card-header bq-card__hebq-brown">
                <span class="bq-card__plus">+</span>
                <span>Tambah Capster</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.capster.store') }}" enctype="multipart/form-data"
                    id="form-tambah-capster" class="bq-form-stack">
                    @csrf
                    <div>
                        <label class="form-label small fw-semibold">Nama Capster</label>
                        <input type="text" name="nama" id="tambah-capster-nama" class="form-control form-control-sm"
                            placeholder="Nama capster baru..." pattern="[a-zA-Z\s\.\'-]+"
                            title="Nama capster hanya boleh berisi huruf dan spasi (tidak boleh mengandung angka)"
                            oninput="this.value = this.value.replace(/[^a-zA-Z\s\.\'-]/g, '')" required>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">No. WhatsApp</label>
                        <input type="tel" name="no_hp" id="tambah-capster-nohp"
                            class="form-control form-control-sm" placeholder="Nomor WhatsApp (08...)"
                            inputmode="numeric" maxlength="15" pattern="08[0-9]{7,13}"
                            title="Nomor HP harus diawali 08 dan berisi 9–15 digit angka"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">
                            Foto Capster <span class="text-muted fw-normal">(Opsional)</span>
                        </label>
                        <div id="tambah-preview-wrap" class="mb-2 d-none">
                            <img id="tambah-preview-img" src="" alt="Hasil Crop"
                                style="width: 120px; height: 90px; object-fit: cover; border-radius: 8px; border: 1px solid #cbd5e1;">
                        </div>
                        <input type="file" name="foto" id="tambah-capster-foto" class="form-control form-control-sm"
                            accept="image/jpeg,image/png,image/webp" onchange="mulaiCropFoto(this, 'tambah')">
                        <small class="text-muted d-block mt-1" style="font-size: 11px;">JPG/PNG/WEBP, maks. 5 MB.</small>

                        <div id="tambah-crop-box" class="crop-box-wrap d-none">
                            <div class="small fw-semibold mb-1 text-dark">
                                Sesuaikan Posisi Foto (Rasio Kartu Pelanggan):
                            </div>
                            <div class="crop-stage">
                                <img id="tambah-crop-target" src="" alt="Crop Foto">
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-2">
                                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2"
                                    onclick="batalCrop('tambah')">
                                    Batal
                                </button>
                                <button type="button" class="btn btn-success btn-sm py-0 px-2 fw-semibold"
                                    onclick="terapkanCrop('tambah')">
                                    Terapkan Crop
                                </button>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn bq-btn-green btn-sm fw-semibold">+ Tambah Capster</button>
                </form>
            </div>
        </div>

        {{-- DATA CAPSTER --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <span class="fw-bold">Data Capster</span>
                    <small class="bq-card__hint">Klik baris untuk edit / ganti foto / nonaktif</small>
                </div>
                <span class="bq-hebq-pill bq-hebq-pill--cream">{{ $capsters->count() }} capster</span>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Nama</th>
                            <th>No HP</th>
                            <th>Sisa Cuti</th>
                            <th>Status</th>
                            <th class="pe-3"></th>
                        </tr>
                    </thead>
                    <tbody id="tbody-capster">
                        @foreach ($capsters as $c)
                            @php
                                $liburHariIni = \App\Models\JadwalCapster::where('capster_id', $c->id)
                                    ->where('tanggal', date('Y-m-d'))
                                    ->where('is_deleted', false)
                                    ->where('is_aktif', false)
                                    ->exists();
                                $aktifBookingCapster = \App\Models\Booking::whereHas('jadwalCapster', function ($q) use ($c) {
                                    $q->where('capster_id', $c->id);
                                })
                                    ->whereIn('status', ['Menunggu Konfirmasi', 'Terkonfirmasi'])
                                    ->count();
                                $sisa = $sisaCuti[$c->id] ?? 12;
                                $fotoUrl = $c->foto ? asset($c->foto) : '';
                                $inisial = \Illuminate\Support\Str::of($c->nama)
                                    ->explode(' ')
                                    ->map(fn($w) => mb_substr($w, 0, 1))
                                    ->take(2)
                                    ->implode('');
                            @endphp
                            <tr class="row-clickable {{ $c->status === 'Non-Aktif' ? 'text-muted' : '' }}"
                                data-url="{{ route('admin.capster.update', $c->id) }}" data-nama="{{ $c->nama }}"
                                data-nohp="{{ $c->no_hp }}" data-status="{{ $c->status }}"
                                data-aktif="{{ $aktifBookingCapster }}" data-foto="{{ $fotoUrl }}"
                                onclick="bukaModalEditCapster(this)">
                                <td class="fw-semibold ps-3 text-nowrap">
                                    @if ($c->foto)
                                        <span class="bq-avatar bq-avatar--photo">
                                            <img src="{{ asset($c->foto) }}" alt="{{ $c->nama }}">
                                        </span>
                                    @else
                                        <span class="bq-avatar">{{ $inisial }}</span>
                                    @endif
                                    <span>{{ $c->nama }}</span>
                                </td>
                                <td class="text-nowrap">{{ $c->no_hp }}</td>
                                <td>
                                    <span class="bq-pill {{ $sisa > 0 ? 'bq-pill--sky' : 'bq-pill--red' }}">
                                        {{ $sisa }}/12h
                                    </span>
                                </td>
                                <td>
                                    @if ($c->status === 'Non-Aktif')
                                        <span class="bq-pill bq-pill--gray">Non-Aktif</span>
                                    @elseif ($liburHariIni)
                                        <span class="bq-pill bq-pill--red">Cuti / Libur</span>
                                    @else
                                        <span class="bq-pill bq-pill--green">Aktif</span>
                                    @endif
                                </td>
                                <td class="pe-3 text-end">
                                    <span class="bq-row-edit" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round">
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
    {{-- POP-UP MODAL EDIT & STATUS CAPSTER --}}
    <div class="modal fade bq-modal" id="modalEditCapster" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bq-modal__head">
                    <h6 class="modal-title fw-bold mb-0">Edit Data & Status Capster</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="form-edit-capster" action="" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">
                                Nama Capster <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama" id="edit-capster-nama" class="form-control form-control-sm"
                                pattern="[a-zA-Z\s\.\'-]+"
                                title="Nama capster hanya boleh berisi huruf dan spasi (tidak boleh mengandung angka)"
                                oninput="this.value = this.value.replace(/[^a-zA-Z\s\.\'-]/g, '')" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">
                                Nomor WhatsApp / HP <span class="text-danger">*</span>
                            </label>
                            <input type="tel" name="no_hp" id="edit-capster-nohp" class="form-control form-control-sm"
                                placeholder="08xxxxxxxxxx" inputmode="numeric" maxlength="15"
                                pattern="08[0-9]{7,13}"
                                title="Nomor HP harus diawali 08 dan berisi 9–15 digit angka"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">
                                Foto Capster <span class="text-muted fw-normal">(Kosongkan jika tidak diganti)</span>
                            </label>
                            <div id="edit-preview-wrap" class="mb-2 d-none">
                                <img id="edit-preview-img" src="" alt="Preview Foto"
                                    style="width: 120px; height: 90px; object-fit: cover; border-radius: 10px; border: 1px solid #cbd5e1;">
                            </div>
                            <input type="file" name="foto" id="edit-capster-foto" class="form-control form-control-sm"
                                accept="image/jpeg,image/png,image/webp" onchange="mulaiCropFoto(this, 'edit')">
                            <small class="text-muted d-block mt-1" style="font-size: 11px;">JPG/PNG/WEBP, maks. 5
                                MB.</small>

                            <div id="edit-crop-box" class="crop-box-wrap d-none">
                                <div class="small fw-semibold mb-1 text-dark">
                                    Sesuaikan Posisi Foto (Rasio Kartu Pelanggan):
                                </div>
                                <div class="crop-stage">
                                    <img id="edit-crop-target" src="" alt="Crop Foto">
                                </div>
                                <div class="d-flex justify-content-end gap-2 mt-2">
                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2"
                                        onclick="batalCrop('edit')">
                                        Batal
                                    </button>
                                    <button type="button" class="btn btn-success btn-sm py-0 px-2 fw-semibold"
                                        onclick="terapkanCrop('edit')">
                                        Terapkan Crop
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">
                                Status Kepegawaian <span class="text-danger">*</span>
                            </label>
                            <select name="status" id="edit-capster-status" class="form-select form-select-sm"
                                onchange="cekPeringatanStatusCapster()">
                                <option value="Aktif">Aktif (Tampil di halaman booking pelanggan)</option>
                                <option value="Non-Aktif">Non-Aktif (Disembunyikan dari halaman booking pelanggan)</option>
                            </select>
                            <div id="warn-capster-aktif" class="alert alert-warning small py-2 mt-2 mb-0 d-none">
                                Capster ini masih memiliki <strong id="warn-capster-jumlah"></strong> pesanan aktif.
                                Selesaikan atau pindahkan jadwal pesanan tersebut sebelum menonaktifkan capster.
                            </div>
                        </div>

                        <div class="d-flex gap-2 justify-content-end pt-2 border-top">
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-dark btn-sm fw-semibold" id="btn-submit-edit-capster">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
    <script>
        let capsterAktifBookingCount = 0;
        const cropperInstances = {
            tambah: null,
            edit: null
        };
        const cropperReady = {
            tambah: false,
            edit: false
        };
        const cropObjectUrls = {
            tambah: null,
            edit: null
        };
        const MAX_FOTO_BYTES = 5 * 1024 * 1024;
        const ALLOWED_FOTO_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

        function bersihkanObjectUrl(mode) {
            if (cropObjectUrls[mode]) {
                URL.revokeObjectURL(cropObjectUrls[mode]);
                cropObjectUrls[mode] = null;
            }
        }

        function setInputFileFromBlob(fileInput, blob) {
            const croppedFile = new File([blob], `capster_${Date.now()}.jpg`, {
                type: 'image/jpeg'
            });
            const dt = new DataTransfer();
            dt.items.add(croppedFile);
            fileInput.files = dt.files;
            return croppedFile;
        }

        function kompresFileDenganCanvas(file, maxDim = 1200, quality = 0.88) {
            return new Promise((resolve) => {
                const readerUrl = URL.createObjectURL(file);
                const img = new Image();
                img.onload = () => {
                    URL.revokeObjectURL(readerUrl);
                    let w = img.naturalWidth || img.width;
                    let h = img.naturalHeight || img.height;
                    if (w > maxDim || h > maxDim) {
                        const scale = Math.min(maxDim / w, maxDim / h);
                        w = Math.round(w * scale);
                        h = Math.round(h * scale);
                    }
                    const canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, w, h);
                    canvas.toBlob((blob) => resolve(blob || file), 'image/jpeg', quality);
                };
                img.onerror = () => {
                    URL.revokeObjectURL(readerUrl);
                    resolve(file);
                };
                img.src = readerUrl;
            });
        }

        async function pastikanFotoSiapUpload(mode) {
            const fileInput = document.getElementById(`${mode}-capster-foto`);
            const file = fileInput.files && fileInput.files[0];
            if (!file) return true;

            if (file.size > MAX_FOTO_BYTES) {
                alert('Ukuran foto maksimal 5 MB.');
                return false;
            }

            // Pastikan hasil upload selalu terkompresi di bawah batas server
            if (file.size > 1500 * 1024 || file.type !== 'image/jpeg') {
                const compressed = await kompresFileDenganCanvas(file);
                if (compressed instanceof Blob) {
                    setInputFileFromBlob(fileInput, compressed);
                }
            }
            return true;
        }

        function mulaiCropFoto(input, mode) {
            if (!input.files || !input.files[0]) return;

            const file = input.files[0];
            if (file.size > MAX_FOTO_BYTES) {
                alert('Ukuran foto maksimal 5 MB.');
                batalCrop(mode);
                return;
            }
            if (file.type && !ALLOWED_FOTO_TYPES.includes(file.type)) {
                alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
                batalCrop(mode);
                return;
            }

            const targetImg = document.getElementById(`${mode}-crop-target`);
            const cropBox = document.getElementById(`${mode}-crop-box`);

            if (cropperInstances[mode]) {
                cropperInstances[mode].destroy();
                cropperInstances[mode] = null;
            }
            cropperReady[mode] = false;
            bersihkanObjectUrl(mode);

            const url = URL.createObjectURL(file);
            cropObjectUrls[mode] = url;

            // Fallback jika CDN Cropper gagal dimuat
            if (typeof Cropper === 'undefined') {
                kompresFileDenganCanvas(file).then((blob) => {
                    if (blob instanceof Blob) {
                        const readyFile = setInputFileFromBlob(input, blob);
                        const previewWrap = document.getElementById(`${mode}-preview-wrap`);
                        const previewImg = document.getElementById(`${mode}-preview-img`);
                        previewImg.src = URL.createObjectURL(readyFile);
                        previewWrap.classList.remove('d-none');
                    }
                });
                return;
            }

            targetImg.src = url;
            cropBox.classList.remove('d-none');

            cropperInstances[mode] = new Cropper(targetImg, {
                aspectRatio: 4 / 3,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 0.9,
                responsive: true,
                background: false,
                ready() {
                    cropperReady[mode] = true;
                },
            });
        }

        function terapkanCrop(mode, callback = null) {
            const instance = cropperInstances[mode];
            const fileInput = document.getElementById(`${mode}-capster-foto`);
            if (!instance) {
                if (callback) callback();
                return;
            }

            const jalankanCrop = () => {
                const canvas = instance.getCroppedCanvas({
                    width: 800,
                    height: 600,
                    imageSmoothingQuality: 'high',
                });

                if (!canvas) {
                    const rawFile = fileInput.files && fileInput.files[0];
                    instance.destroy();
                    cropperInstances[mode] = null;
                    cropperReady[mode] = false;
                    document.getElementById(`${mode}-crop-box`).classList.add('d-none');
                    if (rawFile) {
                        kompresFileDenganCanvas(rawFile).then((blob) => {
                            if (blob instanceof Blob) {
                                setInputFileFromBlob(fileInput, blob);
                            }
                            if (callback) callback();
                        });
                    } else if (callback) {
                        callback();
                    }
                    return;
                }

                canvas.toBlob((blob) => {
                    if (!blob) {
                        if (callback) callback();
                        return;
                    }

                    const croppedFile = setInputFileFromBlob(fileInput, blob);

                    const previewWrap = document.getElementById(`${mode}-preview-wrap`);
                    const previewImg = document.getElementById(`${mode}-preview-img`);
                    previewImg.src = URL.createObjectURL(croppedFile);
                    previewWrap.classList.remove('d-none');

                    instance.destroy();
                    cropperInstances[mode] = null;
                    cropperReady[mode] = false;
                    bersihkanObjectUrl(mode);
                    document.getElementById(`${mode}-crop-box`).classList.add('d-none');

                    if (callback) callback();
                }, 'image/jpeg', 0.9);
            };

            if (!cropperReady[mode]) {
                const targetImg = document.getElementById(`${mode}-crop-target`);
                const onReadyOrError = () => {
                    targetImg.removeEventListener('ready', onReadyOrError);
                    targetImg.removeEventListener('error', onReadyOrError);
                    jalankanCrop();
                };
                targetImg.addEventListener('ready', onReadyOrError, {
                    once: true
                });
                targetImg.addEventListener('error', onReadyOrError, {
                    once: true
                });
                return;
            }

            jalankanCrop();
        }

        function batalCrop(mode) {
            if (cropperInstances[mode]) {
                cropperInstances[mode].destroy();
                cropperInstances[mode] = null;
            }
            cropperReady[mode] = false;
            bersihkanObjectUrl(mode);
            document.getElementById(`${mode}-crop-box`).classList.add('d-none');
            document.getElementById(`${mode}-capster-foto`).value = '';
        }

        document.getElementById('form-tambah-capster').addEventListener('submit', async function (e) {
            e.preventDefault();
            if (cropperInstances.tambah) {
                terapkanCrop('tambah', () => this.submit());
                return;
            }
            if (await pastikanFotoSiapUpload('tambah')) {
                this.submit();
            }
        });

        document.getElementById('form-edit-capster').addEventListener('submit', async function (e) {
            e.preventDefault();
            if (cropperInstances.edit) {
                terapkanCrop('edit', () => this.submit());
                return;
            }
            if (await pastikanFotoSiapUpload('edit')) {
                this.submit();
            }
        });

        function bukaModalEditCapster(row) {
            batalCrop('edit');
            document.getElementById('form-edit-capster').action = row.dataset.url;
            document.getElementById('edit-capster-nama').value = (row.dataset.nama || '').replace(/[^a-zA-Z\s\.\'-]/g, '');
            document.getElementById('edit-capster-nohp').value = (row.dataset.nohp || '').replace(/[^0-9]/g, '');
            document.getElementById('edit-capster-status').value = row.dataset.status;
            capsterAktifBookingCount = parseInt(row.dataset.aktif || '0', 10);

            const wrapPreview = document.getElementById('edit-preview-wrap');
            const imgPreview = document.getElementById('edit-preview-img');
            if (row.dataset.foto) {
                imgPreview.src = row.dataset.foto;
                wrapPreview.classList.remove('d-none');
            } else {
                imgPreview.src = '';
                wrapPreview.classList.add('d-none');
            }

            cekPeringatanStatusCapster();
            new bootstrap.Modal(document.getElementById('modalEditCapster')).show();
        }

        function cekPeringatanStatusCapster() {
            const statusVal = document.getElementById('edit-capster-status').value;
            const warnBox = document.getElementById('warn-capster-aktif');
            const btnSubmit = document.getElementById('btn-submit-edit-capster');

            if (statusVal === 'Non-Aktif' && capsterAktifBookingCount > 0) {
                document.getElementById('warn-capster-jumlah').textContent = capsterAktifBookingCount;
                warnBox.classList.remove('d-none');
                btnSubmit.disabled = true;
            } else {
                warnBox.classList.add('d-none');
                btnSubmit.disabled = false;
            }
        }

        setInterval(async () => {
            if (document.querySelector('.modal.show') || cropperInstances.tambah) return;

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
                const elBaru = doc.getElementById('tbody-capster');
                const elLama = document.getElementById('tbody-capster');

                if (elBaru && elLama && elLama.innerHTML !== elBaru.innerHTML) {
                    elLama.innerHTML = elBaru.innerHTML;
                }
            } catch (e) {
                console.warn('Sync data capster tertunda:', e);
            }
        }, 3000);
    </script>
@endpush