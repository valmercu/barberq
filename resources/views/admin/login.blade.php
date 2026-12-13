@extends('layouts.auth')

@section('title', "Login Admin — Barber'Q")

@section('auth')
    <style>
        .bq-auth__form {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-top: 16px;
        }

        .bq-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .bq-label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
        }

        .bq-inputgroup {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .bq-input {
            display: block;
            width: 100%;
            height: 44px;
            padding: 10px 42px 10px 14px;
            font-size: 14px;
            color: #0f172a;
            background-color: #ffffff;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .bq-input:focus {
            border-color: #4f8a4b;
            box-shadow: 0 0 0 3px rgba(79, 138, 75, 0.16);
        }

        .bq-eye {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            padding: 4px;
            color: #64748b;
            cursor: pointer;
        }

        .bq-eye:hover {
            color: #0f172a;
        }

        .bq-note {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 11px 13px;
            font-size: 12.5px;
            line-height: 1.45;
            color: #475569;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }

        .bq-note svg {
            flex-shrink: 0;
            margin-top: 2px;
            color: #4f8a4b;
        }

        .bq-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            height: 46px;
            padding: 0 18px;
            font-size: 14.5px;
            font-weight: 700;
            color: #ffffff;
            background-color: #53944c;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .bq-btn-primary:hover {
            background-color: #437a3d;
        }
    </style>

    <div class="bq-auth__head">
        <h1 class="bq-auth__title">Selamat Datang, Admin</h1>
        <p class="bq-auth__sub">Masuk untuk mengelola booking dan status capster Barber'Q.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="bq-auth__form">
        @csrf

        <div class="bq-field">
            <label for="email" class="bq-label">Alamat Email</label>
            <input type="email" name="email" id="email" class="bq-input" value="{{ old('email') }}"
                placeholder="admin@barberq.id" autocomplete="email" required autofocus>
        </div>

        <div class="bq-field">
            <label for="login-password" class="bq-label">Kata Sandi</label>
            <div class="bq-inputgroup">
                <input type="password" name="password" id="login-password" class="bq-input"
                    placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                <button type="button" class="bq-eye" onclick="togglePassword('login-password', this)"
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

        <div class="bq-note">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M16 19v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 17.5V19" />
                <circle cx="10" cy="8" r="3.5" />
                <path stroke-linecap="round" d="M17.5 7.5v5M20 10h-5" />
            </svg>
            <span>Pendaftaran admin baru (Nama Lengkap, Email Unik, Kata Sandi) tersedia melalui tab
                <strong>Registrasi Admin</strong>.</span>
        </div>

        <button type="submit" class="bq-btn-primary">
            Masuk ke Dashboard
            <span aria-hidden="true">&rarr;</span>
        </button>
    </form>
@endsection

@section('auth-foot')
    <a href="{{ route('booking.index') }}" class="bq-auth__back">
        <span aria-hidden="true">&larr;</span> Lihat Halaman Pelanggan
    </a>
@endsection