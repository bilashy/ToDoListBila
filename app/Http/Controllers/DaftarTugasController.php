<?php

namespace App\Http\Controllers;

use App\Models\ToDoList;
use App\Models\DaftarTugas;
use Illuminate\Http\Request;

class DaftarTugasController extends Controller
{
    public function create($todolist_id)
    {
        $todolist = ToDoList::findOrFail($todolist_id);
        return view('tugas.create', compact('todolist'));
    }

    public function store(Request $request, $todolist_id)
    {
        $request->validate([
            'nama' => 'required',
            'status' => 'required',
            'deadline' => 'required',
        ]);

        DaftarTugas::create([
            'todolist_id' => $todolist_id,
            'nama' => $request->nama,
            'status' => $request->status,
            'deadline' => $request->deadline,
        ]);

        return redirect()->route('todolist.index');
    }

    public function edit($todolist_id, $id)
    {
        $todolist = ToDoList::findOrFail($todolist_id);
        $tugas = DaftarTugas::where('todolist_id', $todolist_id)
                            ->findOrFail($id);

        return view('tugas.edit', compact('todolist', 'tugas'));
    }

    public function update(Request $request, $todolist_id, $id)
    {
        $request->validate([
            'nama' => 'required',
            'status' => 'required',
            'deadline' => 'required|date',
        ]);

        $tugas = DaftarTugas::where('todolist_id', $todolist_id)
                            ->findOrFail($id);

        $tugas->update([
            'nama'     => $request->nama,
            'status'   => $request->status,
            'deadline' => $request->deadline,
        ]);

        return redirect()
            ->route('todolist.index', $todolist_id)
            ->with('success', 'Tugas berhasil diperbarui!');
    }


    public function destroy($todolist_id, $id)
    {
        DaftarTugas::destroy($id);
        return redirect()->route('todolist.index');
    }
}
