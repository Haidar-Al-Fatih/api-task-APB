<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // 1. Menampilkan semua tugas milik user yang sedang login (READ)
    public function index(Request $request) 
    {
        // Hanya mengambil task yang user_id nya sesuai dengan ID user yang login [cite: 283, 297]
        return response()->json(Task::where('user_id', $request->user()->id)->get());
    }

    // 2. Menambah tugas baru (CREATE)
    public function store(Request $request) 
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $task = Task::create([
            'user_id' => $request->user()->id, // Menghubungkan ke user yang login [cite: 283]
            'title' => $validated['title'],
            'description' => $validated['description'],
        ]);

        return response()->json($task, 201);
    }

    // 3. Memperbarui tugas (UPDATE)
    public function update(Request $request, $id) 
    {
        // Pastikan user hanya bisa mengupdate task miliknya sendiri [cite: 302]
        $task = Task::where('user_id', $request->user()->id)->findOrFail($id);
        $task->update($request->all());
        
        return response()->json($task);
    }

    // 4. Menghapus tugas (DELETE)
    public function destroy(Request $request, $id) 
    {
        // Pastikan user hanya bisa menghapus task miliknya sendiri [cite: 283, 303]
        $task = Task::where('user_id', $request->user()->id)->findOrFail($id);
        $task->delete();
        
        return response()->json(['message' => 'Tugas berhasil dihapus']);
    }
}