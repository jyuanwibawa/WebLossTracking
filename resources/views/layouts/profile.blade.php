@extends('layouts.app')

@section('content')
<!-- Main Content Container -->
<div class="main-container">
    <div class="container">

        <!-- Success/Error Messages -->
        @if (session('success'))
        <div class="alert alert-success" role="alert">
            <div class="alert-content">
                <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="font-semibold">{{ session('success') }}</p>
            </div>
        </div>
        @endif
        @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <div class="alert-content">
                <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-bold">Terjadi Kesalahan</p>
                    <ul class="error-list">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        <!-- Profile Information & Password Card -->
        <form action="{{ route('profile') }}" method="POST" class="card">
            @csrf
            {{-- Method spoofing for PATCH request --}}
            @method('PATCH')
            <div class="card-header">
                <h2 class="card-title">Profile Information</h2>
            </div>
            <div class="card-body">
                <!-- User Header -->
                <div class="user-header">
                    <div class="avatar">
                        <span class="avatar-initial">{{ substr(Auth::user()->name, 0, 1) }}</span>
                    </div>
                    <div>
                        <h3 class="user-name">{{ Auth::user()->name }}</h3>
                        <p class="user-description">Ubah informasi profil dan alamat email Anda.</p>
                    </div>
                </div>

                <!-- Personal Details Form -->
                <div class="form-grid">
                    <div>
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                            class="form-input" required>
                    </div>
                    <div>
                        <label for="email" class="form-label">Alamat Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                            class="form-input" required>
                    </div>
                </div>

                <div class="section-divider"></div>

                <h3 class="section-title">Ubah Kata Sandi</h3>
                <p class="section-description">Pastikan akun Anda menggunakan kata sandi yang panjang dan acak agar
                    tetap aman.</p>


                <div class="form-grid">
                    <div>
                        <label for="current_password" class="form-label">Kata Sandi Saat Ini</label>
                        <input type="password" name="current_password" id="current_password" class="form-input">
                    </div>
                    <div></div> <!-- Spacer -->
                    <div>
                        <label for="new_password" class="form-label">Kata Sandi Baru</label>
                        <input type="password" name="new_password" id="new_password" class="form-input">
                    </div>
                    <div>
                        <label for="new_password_confirmation" class="form-label">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation"
                            class="form-input">
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="button button-primary">Simpan Perubahan</button>
            </div>
        </form>

        <!-- Delete Account Card -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title text-danger">Hapus Akun</h2>
            </div>
            <div class="card-body">
                <p class="delete-description">
                    Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen. Sebelum
                    menghapus akun Anda, harap unduh data atau informasi apa pun yang ingin Anda simpan.
                </p>
            </div>
            <div class="card-footer">
                {{-- Updated form action to point to the correct destroy route --}}
                <form action="{{ route('profile.destroy') }}" method="POST"
                    onsubmit="return confirm('Apakah Anda benar-benar yakin ingin menghapus akun Anda secara permanen?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="button button-danger">Hapus Akun Saya</button>
                </form>
            </div>
        </div>

    </div>
</div>

<style>
    /* General Styles */
    body {
        font-family: sans-serif;
    }

    .main-container {
        background-color: #f8fafc;
        min-height: 100vh;
        padding: 1rem;
    }

    .container {
        max-width: 896px;
        /* 56rem, equivalent to max-w-4xl */
        margin-left: auto;
        margin-right: auto;
    }

    .container>*:not(:last-child) {
        margin-bottom: 2rem;
        /* space-y-8 */
    }

    .font-semibold {
        font-weight: 600;
    }

    .font-bold {
        font-weight: 700;
    }

    /* Alerts */
    .alert {
        padding: 1rem;
        border-left-width: 4px;
        border-radius: 0 0.5rem 0.5rem 0;
        /* rounded-r-lg */
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .alert-success {
        background-color: #f0fdf4;
        border-color: #4ade80;
        color: #166534;
    }

    .alert-danger {
        background-color: #fef2f2;
        border-color: #f87171;
        color: #991b1b;
    }

    .alert-content {
        display: flex;
        align-items: center;
    }

    .alert-icon {
        height: 1.5rem;
        width: 1.5rem;
        margin-right: 0.75rem;
    }

    .error-list {
        list-style-type: disc;
        list-style-position: inside;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    /* Card Styles */
    .card {
        background-color: #ffffff;
        border-radius: 0.75rem;
        /* rounded-xl */
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    .card-header {
        padding: 1.5rem 2rem;
        border-bottom: 1px solid #e5e7eb;
    }

    .card-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #111827;
    }

    .card-title.text-danger {
        color: #b91c1c;
    }

    .card-body {
        padding: 1.5rem 2rem;
    }

    .card-footer {
        background-color: #f9fafb;
        padding: 1rem 2rem;
        border-radius: 0 0 0.75rem 0.75rem;
        display: flex;
        justify-content: flex-end;
    }

    /* Section Divider and Titles */
    .section-divider {
        border-top: 1px solid #e5e7eb;
        margin-top: 2rem;
        margin-bottom: 2rem;
    }

    .section-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
    }

    .section-description {
        font-size: 0.875rem;
        color: #6b7280;
        margin-top: 0.25rem;
        margin-bottom: 1.5rem;
    }


    /* Profile Header in Card */
    .user-header {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .avatar {
        width: 4rem;
        height: 4rem;
        background-color: #e0e7ff;
        border-radius: 9999px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .avatar-initial {
        font-size: 1.5rem;
        font-weight: 700;
        color: #4f46e5;
    }

    .user-name {
        font-size: 1.125rem;
        font-weight: 700;
        color: #111827;
    }

    .user-description {
        font-size: 0.875rem;
        color: #6b7280;
    }

    .delete-description {
        color: #4b5563;
        max-width: 42rem;
        /* max-w-xl */
    }

    /* Form Styles */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 2rem 2rem;
        /* Increased horizontal gap */
        padding-top: 1rem;
    }

    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.25rem;
    }

    .form-input {
        display: block;
        width: 100%;
        padding: 0.5rem 0.75rem;
        background-color: #ffffff;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        font-size: 0.875rem;
    }

    .form-input:focus {
        outline: 2px solid transparent;
        outline-offset: 2px;
        border-color: #6366f1;
        box-shadow: 0 0 0 2px #a5b4fc;
    }

    /* Button Styles */
    .button {
        display: inline-flex;
        justify-content: center;
        padding: 0.5rem 1rem;
        border: 1px solid transparent;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        font-size: 0.875rem;
        font-weight: 500;
        border-radius: 0.375rem;
        color: white;
        transition: background-color 0.2s ease-in-out;
        cursor: pointer;
    }

    .button:focus {
        outline: 2px solid transparent;
        outline-offset: 2px;
        box-shadow: 0 0 0 2px white, 0 0 0 4px #a5b4fc;
    }

    .button-primary {
        background-color: #4f46e5;
    }

    .button-primary:hover {
        background-color: #4338ca;
    }

    .button-danger {
        background-color: #dc2626;
    }

    .button-danger:hover {
        background-color: #b91c1c;
    }

    /* Responsive Styles */
    @media (min-width: 640px) {
        .main-container {
            padding: 1.5rem;
        }
    }

    @media (min-width: 768px) {
        .form-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (min-width: 1024px) {
        .main-container {
            padding: 2rem;
        }
    }
</style>
@endsection