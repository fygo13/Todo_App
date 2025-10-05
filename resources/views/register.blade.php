@extends('layout')

@section('content')
<div class="container my-5 d-flex justify-content-center align-items-center">

    <form method="POST" action="{{ route('register.createAccount') }}" class="card shadow-lg p-4 rounded-4" style="max-width: 420px; width: 100%;">
        @csrf

        {{-- === ALERT ERROR === --}}
        @if ($errors->any())
            <div class="alert alert-danger mb-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- === ICON HEADER === --}}
        <div class="text-center mb-3">
            <div class="bg-primary text-white rounded-circle d-inline-flex justify-content-center align-items-center" style="width:70px; height:70px;">
                <i class="fas fa-user-plus fa-2x"></i>
            </div>
            <h4 class="mt-3 fw-bold text-primary">Buat Akun Baru</h4>
            <p class="text-muted mb-0">Silakan isi data di bawah ini untuk mendaftar</p>
        </div>

        {{-- === FORM INPUT === --}}
        <div class="mt-4">
            <label class="fw-semibold">Email</label>
            <div class="input-group mt-1">
                <span class="input-group-text bg-light"><i class="fas fa-envelope text-secondary"></i></span>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
            </div>

            <label class="fw-semibold mt-3">Nama Lengkap</label>
            <div class="input-group mt-1">
                <span class="input-group-text bg-light"><i class="fas fa-id-card text-secondary"></i></span>
                <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap" required>
            </div>

            <label class="fw-semibold mt-3">Username</label>
            <div class="input-group mt-1">
                <span class="input-group-text bg-light"><i class="fas fa-user text-secondary"></i></span>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
            </div>

            <label class="fw-semibold mt-3">Password</label>
            <div class="input-group mt-1">
                <span class="input-group-text bg-light"><i class="fas fa-lock text-secondary"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
        </div>

        {{-- === BUTTON SECTION === --}}
        <div class="d-flex justify-content-between align-items-center mt-4">
            <a href="/" class="text-decoration-none text-primary fw-semibold">
                <i class="fas fa-arrow-left me-1"></i> Sudah punya akun?
            </a>
            <button type="submit" class="btn btn-primary px-4 py-2 shadow-sm d-flex align-items-center">
                <i class="fas fa-user-plus me-2"></i> Daftar
            </button>
        </div>
    </form>
</div>
@endsection
