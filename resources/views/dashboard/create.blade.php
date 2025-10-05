@extends('layout')

@section('content')
<div class="container py-5 d-flex justify-content-center">
    <div class="card shadow-sm border-0 rounded-4" style="max-width: 600px; width: 100%;">
        <div class="card-body">
            <h3 class="text-center text-primary mb-4 fw-bold">
                <i class="fa-solid fa-plus-circle me-2"></i>Tambah Kegiatan Baru
            </h3>

            {{-- Tampilkan Error Validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Periksa kembali inputan Anda:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Form Input --}}
            <form action="{{ route('todo.store') }}" method="POST" class="needs-validation" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">Judul Kegiatan</label>
                    <input type="text" name="title" id="title" class="form-control" placeholder="Masukkan nama kegiatan..." required>
                </div>

                <div class="mb-3">
                    <label for="date" class="form-label fw-semibold">Batas Waktu</label>
                    <input type="date" name="date" id="date" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" id="description" rows="4" class="form-control" placeholder="Tulis deskripsi kegiatan..." required></textarea>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('todo.index') }}" class="btn btn-outline-secondary">
                        <i class="fa-solid fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-paper-plane me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
