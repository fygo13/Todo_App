@extends('layout')

@section('content')
<style>
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
        transition: 0.2s ease-in-out;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        transition: all 0.3s;
    }

    .btn-action:hover {
        transform: scale(1.05);
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
    }

    .card {
        border-radius: 15px;
    }

    .badge {
        font-size: 0.9rem;
        padding: 8px 10px;
        border-radius: 8px;
    }

    .empty-section img {
        opacity: 0.8;
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }
</style>

<div class="container py-4">

    {{-- === ALERT SECTION === --}}
    @foreach (['successUpdate' => 'success', 'successDelete' => 'warning', 'done' => 'success', 'notAllowed' => 'danger', 'addTodo' => 'success'] as $msg => $type)
        @if (Session::get($msg))
            <div class="alert alert-{{ $type }} alert-dismissible fade show shadow-sm" role="alert">
                <i class="fa-solid fa-circle-info me-2"></i>{{ Session::get($msg) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    @endforeach

    {{-- === HEADER === --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">
            <i class="fa-solid fa-list-check me-2"></i> Daftar Kegiatan
        </h2>
        <a href="{{ route('todo.create') }}" class="btn btn-primary shadow-sm">
            <i class="fa-solid fa-plus me-1"></i> Tambah Tugas
        </a>
    </div>

    {{-- === TABLE SECTION === --}}
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">
            @if(count($todos) > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Kegiatan</th>
                                <th>Deskripsi</th>
                                <th>Batas Waktu</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            @foreach ($todos as $todo)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td class="fw-semibold">{{ $todo['title'] }}</td>
                                    <td class="text-muted text-start">{{ $todo['description'] }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            <i class="fa-regular fa-calendar me-1"></i>
                                            {{ \Carbon\Carbon::parse($todo['date'])->translatedFormat('d F Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($todo['status'] == 1)
                                            <span class="badge bg-success">
                                                <i class="fa-solid fa-check-circle me-1"></i> Selesai
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark">
                                                <i class="fa-solid fa-hourglass-half me-1"></i> Proses
                                            </span>
                                        @endif
                                    </td>
                                    <td class="d-flex justify-content-center gap-2">

                                        {{-- Edit --}}
                                        <a href="{{ route('todo.edit', $todo['id']) }}"
                                           class="btn btn-outline-primary btn-action"
                                           data-bs-toggle="tooltip" title="Edit Tugas">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        {{-- Selesai --}}
                                        @if ($todo['status'] == 0)
                                            <form action="{{ route('todo.update-complated', $todo['id']) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="btn btn-outline-success btn-action"
                                                    data-bs-toggle="tooltip" title="Tandai Selesai">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Hapus --}}
                                        <button type="button" class="btn btn-outline-danger btn-action"
                                            data-bs-toggle="modal" data-bs-target="#deleteModal{{ $todo['id'] }}"
                                            title="Hapus Tugas">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>

                                        {{-- Modal Konfirmasi Hapus --}}
                                        <div class="modal fade" id="deleteModal{{ $todo['id'] }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $todo['id'] }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow">
                                                    <div class="modal-header bg-danger text-white">
                                                        <h5 class="modal-title" id="deleteModalLabel{{ $todo['id'] }}">
                                                            <i class="fa-solid fa-triangle-exclamation me-2"></i> Konfirmasi Hapus
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body text-center">
                                                        <p>Yakin ingin menghapus kegiatan <strong>{{ $todo['title'] }}</strong>?</p>
                                                        <small class="text-muted">Tindakan ini tidak dapat dibatalkan.</small>
                                                    </div>
                                                    <div class="modal-footer justify-content-center">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <form action="{{ route('todo.destroy', $todo['id']) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- End Modal --}}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 empty-section">
                    <img src="{{ asset('assets/img/empty.svg') }}" alt="No Tasks" width="140" class="mb-3">
                    <h5 class="text-muted">Belum ada kegiatan</h5>
                    <p class="text-secondary">Klik tombol <b>Tambah Tugas</b> untuk menambahkan kegiatan baru.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    // Tooltip untuk tombol aksi
    document.addEventListener('DOMContentLoaded', function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });
</script>
@endsection
