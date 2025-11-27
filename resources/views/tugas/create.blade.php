@extends('layout.index')

@section('title', 'Tambah Tugas')

@section('content')
<div class="card p-4">
    <h4 class="fw-bold mb-3">Tambah Tugas Baru</h4>

    <form action="{{ route('todolist.tugas.store', $todolist->id) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Tugas</label>
            <input type="text" name="nama" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="belum">Belum</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Deadline</label>
            <input type="date" name="deadline" class="form-control">
        </div>

        <button class="btn btn-primary mt-2 px-4">Simpan</button>
    </form>
</div>
@endsection
