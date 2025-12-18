<?php

namespace App\Http\Controllers;

use App\Models\Todolist;
use Illuminate\Http\Request;

class TodolistController extends Controller
{
    public function index()
    {
        $todolist = Todolist::orderBy('tgl_target', 'asc')->get();
        return view('pages.todolist.index', compact('todolist'));
    }

    public function create()
    {
        return view('pages.todolist.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'aktivitas'    => 'required|max:100',
            'deskripsi'    => 'required|max:255', 
            'status_tugas' => 'required|string', 
            'tgl_target'   => 'required|date'     
        ]);

        Todolist::create($validatedData);

        return redirect()->route('todolist.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $todolist = Todolist::findOrFail($id);
        return view('pages.todolist.edit', compact('todolist'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'aktivitas'    => 'required|max:100',
            'deskripsi'    => 'required|max:255',
            'status_tugas' => 'required|string',
            'tgl_target'   => 'required|date'
        ]);

        $todo = Todolist::findOrFail($id);
        $todo->update($validatedData);

        return redirect()->route('todolist.index')->with('success', 'Data berhasil diubah!');
    }

    public function destroy($id)
    {
        $todo = Todolist::findOrFail($id);
        $todo->delete();
         
        return redirect()->route('todolist.index')->with('success', 'Berhasil menghapus data!');
    }
}