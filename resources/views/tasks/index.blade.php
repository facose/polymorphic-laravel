@extends('layouts.app')

@section('title', 'Tasks - Todo App')

@section('content')
    <div class="flex flex-col items-center justify-center min-h-screen p-8">
        <h1 class="text-3xl font-bold mb-8">Todo Tasks</h1>
    
        @if($tasks->isEmpty())
            <p class="text-gray-600 mb-4">No tasks available.</p>
            <a href="{{ route('tasks.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Create your first task</a>
        @else
            <div class="w-full max-w-2xl space-y-4">
                @foreach ($tasks as $task)
                    <div class="bg-white shadow-md rounded-lg p-6 border">
                        <h2 class="text-xl font-semibold mb-2">{{ $task->title }}</h2>
                        <p class="text-gray-700 mb-2">{{ $task->description }}</p>
                        <p class="text-sm mb-4">
                            Status: 
                            <span class="{{ $task->completed ? 'text-green-600' : 'text-yellow-600' }}">
                                {{ $task->completed ? 'Completed' : 'Pending' }}
                            </span>
                            @if($task->notes->count() > 0)
                                <span class="ml-2 text-blue-600">
                                    ({{ $task->notes->count() }} {{ $task->notes->count() === 1 ? 'note' : 'notes' }})
                                </span>
                            @endif
                        </p>
                        <div class="space-x-2">
                            <a href="{{ route('tasks.show', $task->id) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-sm">View</a>
                            <a href="{{ route('tasks.edit', $task->id) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-3 rounded text-sm">Edit</a>
                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Are you sure you want to delete this task and all its notes?')"
                                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded text-sm">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        <div class="mt-8">
            <a href="{{ route('tasks.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Create New Task</a>
        </div>
    </div>
@endsection