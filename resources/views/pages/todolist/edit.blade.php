@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('content')
<div class="bg-teal py-4 shadow-sm">
    <div class="container">
        <div class="d-flex align-items-center text-white">
            <a href="{{ route('todolist.index') }}" class="text-white me-3 fs-4">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h4 class="mb-0 fw-bold">Edit Tugas</h4>
                <small class="opacity-75">Perbarui data tugas Anda</small>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card card-custom p-4 bg-white border-0 shadow-sm">
                
                <form action="{{ route('todolist.update', $todolist->id) }}" method="POST">
                    @csrf
                    @method('PUT') 
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">AKTIVITAS</label>
                        <input type="text" name="aktivitas" class="form-control form-control-lg fs-6 bg-light" value="{{ $todolist->aktivitas }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-secondary">STATUS TUGAS</label>
                            <select name="status_tugas" class="form-select form-select-lg fs-6 bg-light">
                                <option value="Pending" {{ $todolist->status_tugas == 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="Proses" {{ $todolist->status_tugas == 'Proses' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                                <option value="Selesai" {{ $todolist->status_tugas == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-secondary">TARGET TANGGAL</label>
                            <input type="date" name="tgl_target" class="form-control form-control-lg fs-6 bg-light" value="{{ $todolist->tgl_target }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-secondary">DESKRIPSI</label>
                        <textarea name="deskripsi" class="form-control bg-light" rows="5">{{ $todolist->deskripsi }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-teal w-100 py-3 fw-bold rounded-3">
                        <i class="bi bi-pencil-square me-2"></i> Perbarui Data
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection