@extends('layouts.app')

@section('title', 'The list of tasks')

@section('styles')
    <style>
        .my-4 {
            margin: 2rem 0;
        }
    </style>
@endsection

@section('content')
    <nav class="mb-4">
        <a href="{{ route('tasks.create') }}" class="link">Add task!</a>
    </nav>

    @forelse ($tasks as $task)
        <div>
            <a href="{{ route('tasks.show', ['task' => $task->id]) }}" @class(['line-through' => $task->completed])>
                {{ $task->title }}
            </a>
        </div>
    @empty
        <div>There are no tasks</div>
    @endforelse

    @if ($tasks->count())
        <nav classs="mt-4">
            {{ $tasks->links() }}
        </nav>
    @endif
@endsection
