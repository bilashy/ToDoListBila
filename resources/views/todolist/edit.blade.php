@extends('layout.index')

@section('title', 'Edit To Do List')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-warning">
        <h5 class="m-0">Edit To Do List</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('todolist.update', $list->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama List</label>
                <input type="text" name="nama" class="form-control" value="{{ $list->nama }}" required>
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('todolist.index') }}" class="btn btn-secondary me-2">Kembali</a>
                <button class="btn btn-warning">Update</button>
            </div>

        </form>
    </div>
</div>

@endsection
