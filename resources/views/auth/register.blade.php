@extends('layouts.auth')

@section('title', "Registrasi Admin — Barber'Q")

@section('auth')
    <style>
        .bq-auth__form {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .bq-field {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .bq-label {
            font-size: 11.5px;
            font-weight: 700;
            line-height: 1.3;
            color: #363636;
        }

        .bq-inputgroup {
            position: relative;
            display: flex;
        }

        .bq-inputgroup .bq-input {
            padding-right: 46px;
        }

        .bq-input {
            width: 100%;
            height: 40px;
            padding: 0 14px;
            border: 1px solid #ddd3c1;
            border-radius: 12px;
            background: #ffffff;
            color: #1e241e;
            font-family: inherit;
            font-size: 13px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .bq-input::placeholder {
            color: #a3a9b0;
        }

        .bq-input:focus {
            outline: none;
            border-color: #6baf5d;
            box-shadow: 0 0 0 3px rgba(107, 175, 93, 0.2);
        }

        .bq-eye {
            position: absolute;
            top: 50%;
            right: 5px;
            display: grid;
            place-items: center;
            width: 33px;
            height: 33px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            color: #6b7280;
            cursor: pointer;
            transform: translateY(-50%);
        }

        .bq-eye:hover {
            background: #f3e6d2;
            color: #1e241e;
        }

        .bq-note {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 10px 13px;
            border: 1px solid #ecd9bb;
            border-radius: 12px;
            background: #f7ead6;
            color: #4b463c;
            font-size: 11px;
            line-height: 1.55;
        }

        .bq-note code {
            padding: 0;
            background: transparent;
            color: #c84b31;
            font-size: 10.5px;
        }

        .bq-btn-primary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            height: 45px;
            margin-top: 2px;
            border: 1px solid #4e8a42;
            border-radius: 12px;
            background: #6baf5d;
            color: #ffffff;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 3px 0 #4e8a42;
            cursor: pointer;
            transition: background 0.15s ease, transform 0.12s ease, box-shadow 0.12s ease;
        }

        .bq-btn-primary:hover {
            background: #5ea052;
            color: #ffffff;
        }

        .bq-btn-primary:active {
            transform: translateY(2px);
            box-shadow: 0 1px 0 #4e8a42;
        }
    </style>

    <div class="bq-auth__head">
        <h1 class="bq-auth__title">Daftar Admin Barber'Q</h1>
        <p class="bq-auth__sub">Buat akun baru untuk mengelola operasional barbershop.</p>
    </div>

    <form method="POST" action="{{ url('/register') }}" class="bq-auth__form">
        @csrf

        <div class="bq-field">
            <label for="name" class="bq-label">Nama Admin</label>
            <input type="text" name="name" id="name" class="bq-input" value="{{ old('name') }}"
                placeholder="Nama lengkap admin" autocomplete="name" required autofocus>
        </div>

        <div class="bq-field">
            <label for="email" class="bq-label">Email</label>
            <input type="email" name="email" id="email" class="bq-input" value="{{ old('email') }}"
                placeholder="admin@barberq.com" autocomplete="email" required>
        </div>

        <div class="bq-field">
            <label for="reg-password" class="bq-label">Password</label>
            <div class="bq-inputgroup">
                <input type="password" name="password" id="reg-password" class="bq-input"
                    placeholder="Minimal 6 karakter" autocomplete="new-password" required>
                <button type="button" class="bq-eye" onclick="togglePassword('reg-password', this)"
                    aria-label="Tampilkan kata sandi">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="bq-field">
            <label for="reg-password-confirm" class="bq-label">Konfirmasi Password</label>
            <div class="bq-inputgroup">
                <input type="password" name="password_confirmation" id="reg-password-confirm" class="bq-input"
                    placeholder="Ulangi password" autocomplete="new-password" required>
                <button type="button" class="bq-eye" onclick="togglePassword('reg-password-confirm', this)"
                    aria-label="Tampilkan kata sandi">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="bq-field">
            <label for="kode_akses" class="bq-label">Kode Akses Admin</label>
            <div class="bq-inputgroup">
                <input type="password" name="kode_akses" id="kode_akses" class="bq-input"
                    placeholder="Masukkan kode akses khusus" autocomplete="off" required>
                <button type="button" class="bq-eye" onclick="togglePassword('kode_akses', this)"
                    aria-label="Tampilkan kode akses">
                    {{-- KODE AKSES RAHASIA ADMIN: BARBERQ2026 --}}
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="bq-note">
            <span>*Kode akses admin dapat dilihat pada <em>source code</em> sistem
                (<code>AuthController.php</code>).</span>
        </div>

        <button type="submit" class="bq-btn-primary">Daftar Sekarang</button>
    </form>
@endsection

@section('auth-foot')
    <span class="bq-auth__muted">Sudah punya akun?</span>
    <a href="{{ route('login') }}" class="bq-auth__link">Login di sini</a>
@endsection