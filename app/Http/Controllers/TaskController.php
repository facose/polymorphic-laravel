<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    //
    public function index()
    {
        // Logic to display all tasks
        $tasks = Task::all();
        return view('tasks.index', compact('tasks'));
    }

    public function show($id)
    {
        // Logic to display a single task
        $task = Task::findOrFail($id);
        return view('tasks.show', ['task' => $task]);
    }

    public function create()
    {
        // Logic to show the form for creating a new task
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        // Logic to store a new task
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $task = Task::create($request->only(['title', 'description']));

        if ($task) {
            return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
        }
        
        return redirect()->back()->with('error', 'Failed to create task.');
    }

    public function edit($id)
    {
        // Logic to show the form for editing a task
        $task = Task::findOrFail($id);
        return view('tasks.edit', ['task' => $task]);
    }

    public function update(Request $request, $id)
    {
        // Logic to update an existing task
        $task = Task::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'completed' => 'nullable|boolean',
        ]);

        // Prepare data for update, ensuring completed is always set
        $data = $request->only(['title', 'description']);
        $data['completed'] = $request->has('completed') ? (bool)$request->completed : false;

        // Update task properties
        if ($task->update($data)) {
            return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
        }
        
        return redirect()->back()->with('error', 'Failed to update task.');
    }

    public function destroy($id)
    {
        // Logic to delete a task
        $task = Task::findOrFail($id);
        if ($task->delete()) {
            return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
        }
        return redirect()->back()->with('error', 'Failed to delete task.');
    }
}
