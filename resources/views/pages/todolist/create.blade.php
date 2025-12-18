@extends('layouts.app')

@section('title', 'Tambah Tugas')

@section('content')
<div class="bg-teal pt-4 pb-5 rounded-top">
    <div class="container">
        <div class="d-flex align-items-center text-white">
            <a href="{{ route('todolist.index') }}" class="text-white me-3 fs-4"><i class="bi bi-arrow-left"></i></a>
            <div>
                <h4 class="mb-0 fw-bold">Tambah Tugas Baru</h4>
                <small class="opacity-75">Isi formulir di bawah ini</small>
            </div>
        </div>
    </div>
</div>

<div class="container" style="margin-top: -40px;">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card card-custom p-4 bg-white">
                
                <form action="{{ route('todolist.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">AKTIVITAS / MATA KULIAH <span class="text-danger">*</span></label>
                        <input type="text" name="aktivitas" class="form-control form-control-lg fs-6" placeholder="Contoh: Pemrograman Web" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-secondary">STATUS TUGAS</label>
                            <select name="status_tugas" class="form-select form-select-lg fs-6">
                                <option value="Pending">Pending</option>
                                <option value="Proses">Sedang Dikerjakan</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-secondary">TARGET TANGGAL <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_target" class="form-control form-control-lg fs-6" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-secondary">DESKRIPSI LENGKAP</label>
                        <textarea name="deskripsi" class="form-control" rows="4" placeholder="Tulis detail tugas disini..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-teal w-100 py-2 fw-bold">
                        <i class="bi bi-save me-2"></i> Simpan Tugas
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection