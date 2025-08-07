@extends('layouts.app')

@section('title', 'Edit Task - Todo App')

@section('content')
    <div class="flex flex-col items-center justify-center min-h-screen p-8">
        <div class="w-full max-w-md">
            <h1 class="text-3xl font-bold text-center mb-8">Edit Task</h1>

            <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="bg-white shadow-md rounded-lg px-8 pt-6 pb-8 mb-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $task->id }}">
                
                <div class="mb-4">
                    <label for="title" class="block text-gray-700 text-sm font-bold mb-2">Title</label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           value="{{ $task->title }}" 
                           required
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500">
                </div>

                <div class="mb-4">
                    <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                    <textarea id="description" 
                              name="description"
                              rows="4"
                              class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500 resize-vertical">{{ $task->description }}</textarea>
                </div>

                <div class="mb-6">
                    <input type="hidden" name="completed" value="0">
                    <label class="flex items-center">
                        <input type="checkbox" 
                               id="completed" 
                               name="completed" 
                               value="1"
                               {{ $task->completed ? 'checked' : '' }}
                               class="mr-2 leading-tight">
                        <span class="text-sm text-gray-700 font-bold">
                            Mark as completed
                        </span>
                    </label>
                </div>

                <div class="flex items-center justify-between">
                    <button type="submit" 
                            class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Update Task
                    </button>
                    <a href="{{ route('tasks.index') }}" 
                       class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                        Back to Tasks
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection