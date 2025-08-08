<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;
use App\Models\Task;

class NoteController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
            'task_id' => 'required|exists:tasks,id',
        ]);

        // Find the task
        $task = Task::findOrFail($request->task_id);

        // Create the note using the polymorphic relationship
        $note = $task->notes()->create([
            'content' => $request->content,
        ]);

        if (!$note) {
            return redirect()->back()->with('error', 'Failed to add note.');
        }
    
        return redirect()->back()->with('success', 'Note added successfully.');
    }

    public function destroy(Note $note)
    {
        // Delete the note
        if ($note->delete()) {
            return redirect()->back()->with('success', 'Note deleted successfully.');
        }
        
        return redirect()->back()->with('error', 'Failed to delete note.');
    }
}
