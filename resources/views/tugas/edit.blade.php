@extends('layout.index')

@section('title', 'Edit Tugas')

@section('content')

<div class="card p-4">
    <h4 class="fw-bold mb-3">Edit Tugas</h4>

    <form action="{{ route('todolist.tugas.update', [$todolist->id, $tugas->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Tugas</label>
            <input type="text" name="nama" class="form-control" value="{{ $tugas->nama }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="belum" {{ $tugas->status == 'belum' ? 'selected' : '' }}>Belum</option>
                <option value="selesai" {{ $tugas->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Deadline</label>
            <input type="date" name="deadline" class="form-control" value="{{ $tugas->deadline }}">
        </div>

        <button class="btn btn-primary mt-2 px-4">Update</button>
    </form>
</div>

@endsection
