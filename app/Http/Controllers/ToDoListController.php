<?php

namespace App\Http\Controllers;

use App\Models\ToDoList;
use Illuminate\Http\Request;

class ToDoListController extends Controller
{
    // INDEX
    public function index()
    {
        $lists = ToDoList::with('daftarTugas')->get();
        return view('todolist.index', compact('lists'));
    }

    // CREATE FORM
    public function create()
    {
        return view('todolist.create');
    }

    // STORE (SIMPAN DATA)
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        ToDoList::create([
            'nama' => $request->nama
        ]);

        return redirect()->route('todolist.index')->with('success', 'List berhasil dibuat!');
    }

    // EDIT FORM
    public function edit($id)
    {
        $list = ToDoList::findOrFail($id);
        return view('todolist.edit', compact('list'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $list = ToDoList::findOrFail($id);
        $list->update([
            'nama' => $request->nama
        ]);

        return redirect()->route('todolist.index')->with('success', 'List berhasil diupdate!');
    }

    // DELETE DATA
    public function destroy($id)
    {
        $list = ToDoList::findOrFail($id);
        $list->delete();

        return redirect()->route('todolist.index')->with('success', 'List berhasil dihapus!');
    }
}
