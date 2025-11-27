@extends('layout.index')

@section('title', 'Tambah To Do List')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="m-0">Tambah To Do List</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('todolist.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama List</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama list..." required>
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('todolist.index') }}" class="btn btn-secondary me-2">Kembali</a>
                <button class="btn btn-primary">Simpan</button>
            </div>

        </form>
    </div>
</div>

@endsection
