@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('content')
<div class="container py-2">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-0">Todolist Saya</h2>
            <p class="text-muted small">Kelola aktivitas harian Anda</p>
        </div>
        <a href="{{ route('todolist.create') }}" class="btn btn-teal px-4 py-2 shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        @forelse($todolist as $item)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card card-custom h-100 p-3">
                <div class="d-flex align-items-start">
                    
                    <div class="icon-box flex-shrink-0 {{ $item->status_tugas == 'Selesai' ? 'bg-success' : 'bg-teal' }}">
                        @if($item->status_tugas == 'Selesai')
                            <i class="bi bi-check-lg"></i>
                        @else
                            <i class="bi bi-hourglass-split"></i>
                        @endif
                    </div>

                    <div class="ms-3 w-100">
                        <div class="d-flex justify-content-between">
                            <h5 class="fw-bold mb-1 text-dark">{{ $item->aktivitas }}</h5>
                        </div>
                        
                        <p class="text-muted small mb-3 text-truncate" style="max-width: 250px;">
                            {{ $item->deskripsi }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge {{ $item->status_tugas == 'Selesai' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $item->status_tugas }}
                            </span>
                            <small class="text-secondary fw-bold">
                                <i class="bi bi-calendar-event"></i> {{ date('d M Y', strtotime($item->tgl_target)) }}
                            </small>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-auto pt-3 border-top">
                    <a href="{{ route('todolist.edit', $item->id) }}" class="btn btn-outline-primary btn-sm flex-grow-1">
                        <i class="bi bi-pencil-square"></i> Ubah
                    </a>
                    
                    <form action="{{ route('todolist.destroy', $item->id) }}" method="POST" class="flex-grow-1" onsubmit="return confirm('Hapus tugas ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="text-muted">
                <i class="bi bi-clipboard-x display-1"></i>
                <p class="mt-3">Belum ada tugas. Yuk tambah sekarang!</p>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection