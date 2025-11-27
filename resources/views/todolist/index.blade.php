@extends('layout.index')

@section('title', 'Daftar To Do List')

@section('content')

<div class="card card-shadow p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold">Daftar To Do List</h3>

        <a href="{{ route('todolist.create') }}" class="btn btn-primary px-4">
            + Tambah List
        </a>
    </div>

    <div class="accordion" id="accordionExample">
        @forelse ($lists as $item)
            <div class="accordion-item mb-2">
                <h2 class="accordion-header" id="heading{{ $item->id }}">
                    <button class="accordion-button collapsed fw-semibold" 
                        type="button" data-bs-toggle="collapse" 
                        data-bs-target="#collapse{{ $item->id }}">
                        {{ $item->nama }} 
                        <span class="badge bg-info text-dark ms-2">
                            {{ $item->daftarTugas->count() }} Tugas
                        </span>
                    </button>
                </h2>

                <div id="collapse{{ $item->id }}" 
                    class="accordion-collapse collapse">

                    <div class="accordion-body">

                        <div class="mb-3 d-flex gap-2">
                            <a href="{{ route('todolist.edit', $item->id) }}" 
                                class="btn btn-warning btn-sm">Edit List</a>

                            <form action="{{ route('todolist.destroy', $item->id) }}" 
                                  method="POST"
                                  onsubmit="return confirm('Yakin mau hapus?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus List</button>
                            </form>

                            <a href="{{ route('todolist.tugas.create', $item->id) }}" 
                               class="btn btn-primary btn-sm">+ Tambah Tugas</a>
                        </div>

                        <table class="table table-bordered table-striped mt-2">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Tugas</th>
                                    <th>Status</th>
                                    <th>Deadline</th>
                                    <th style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($item->daftarTugas as $tugas)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $tugas->nama }}</td>
                                        <td>
                                            @if ($tugas->status == 'selesai')
                                                <span class="badge bg-success">Selesai</span>
                                            @else
                                                <span class="badge bg-secondary">Belum</span>
                                            @endif
                                        </td>
                                        <td>{{ $tugas->deadline }}</td>

                                        <td class="d-flex gap-2">
                                            <a href="{{ route('todolist.tugas.edit', [$item->id, $tugas->id]) }}" 
                                               class="btn btn-warning btn-sm">Edit</a>

                                            <form action="{{ route('todolist.tugas.destroy', [$item->id, $tugas->id]) }}" 
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus tugas?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            Belum ada tugas
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                    </div>

                </div>
            </div>
        @empty
            <div class="text-center text-muted py-4">
                <i>Belum ada To Do List</i>
            </div>
        @endforelse

    </div>

</div>

@endsection
