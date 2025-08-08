@extends('layouts.app')

@section('title', 'Task - ' . $task->title)

@section('content')
    <div class="flex flex-col items-center justify-center min-h-screen p-8">
        <div class="w-full max-w-2xl">
            <!-- Task Details -->
            <div class="bg-white shadow-md rounded-lg p-6 border mb-8">
                <h1 class="text-3xl font-bold mb-4">{{ $task->title }}</h1>
                <p class="text-gray-700 mb-4">{{ $task->description ?: 'No description provided.' }}</p>
                <p class="text-sm mb-4">
                    Status: 
                    <span class="{{ $task->completed ? 'text-green-600' : 'text-yellow-600' }}">
                        {{ $task->completed ? 'Completed' : 'Pending' }}
                    </span>
                </p>
                <div class="flex space-x-2">
                    <a href="{{ route('tasks.edit', $task->id) }}" 
                       class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        Edit Task
                    </a>
                    <a href="{{ route('tasks.index') }}" 
                       class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Back to Tasks
                    </a>
                </div>
            </div>

            <!-- Add New Note Form -->
            <div class="bg-white shadow-md rounded-lg p-6 border mb-8">
                <h2 class="text-xl font-bold mb-4">Add a Note</h2>
                <form action="{{ route('notes.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="task_id" value="{{ $task->id }}">
                    
                    <div class="mb-4">
                        <label for="content" class="block text-gray-700 text-sm font-bold mb-2">Note Content</label>
                        <textarea id="content" 
                                  name="content"
                                  rows="4"
                                  required
                                  placeholder="Write your note here..."
                                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500 resize-vertical"></textarea>
                    </div>
                    
                    <button type="submit" 
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Add Note
                    </button>
                </form>
            </div>

            <!-- Existing Notes -->
            <div class="space-y-4">
                <h2 class="text-xl font-bold mb-4">Notes ({{ $task->notes->count() }})</h2>
                
                @if($task->notes->isEmpty())
                    <div class="bg-gray-50 rounded-lg p-6 text-center">
                        <p class="text-gray-500">No notes yet. Add the first note above!</p>
                    </div>
                @else
                    @foreach ($task->notes as $note)
                        <div class="bg-white shadow-md rounded-lg p-6 border">
                            <p class="text-gray-700 mb-2">{{ $note->content }}</p>
                            <div class="flex justify-between items-center">
                                <p class="text-xs text-gray-500">
                                    Added on {{ $note->created_at->format('M d, Y \a\t g:i A') }}
                                </p>
                                <form action="{{ route('notes.destroy', $note->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            onclick="return confirm('Are you sure you want to delete this note?')"
                                            class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded text-sm">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
@endsection