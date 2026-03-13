<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        Task::create([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return redirect('/tasks')->with('success','Task berhasil ditambahkan');
    }

    public function edit($id)
    {
        $task = Task::find($id);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, $id)
{
    $task = Task::find($id);

    $task->update([
        'title' => $request->title ?? $task->title,
        'description' => $request->description ?? $task->description,
        'status' => $request->status ?? 0
    ]);

    return redirect('/tasks')->with('success','Task berhasil diupdate');
}

    public function destroy($id)
    {
        Task::destroy($id);
        return redirect('/tasks')->with('success','Task berhasil dihapus');
    }
}
