@extends('layouts.app')

@section('title', isset($task) ? 'Edit task' : 'Add task')

@section('content')
    <form method="POST" action="{{ isset($task) ? route('tasks.update', ['task' => $task->id]) : route('tasks.store') }}">
        @csrf
        @isset($task)
            @method('PUT')
        @endisset
        <div class="mb-4">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" value="{{ $task->title ?? old('title') }}"
                @class([
                    'border-red-500' => $errors->has('title'),
                    'border-slate-200' => !$errors->has('title'),
                ]) />
            @error('title')
                <p class="error">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="description">Description</label>
            <textarea type="text" name="description" id="description" @class([
                'border-red-500' => $errors->has('description'),
                'border-slate-200' => !$errors->has('description'),
            ])>{{ $task->description ?? old('description') }}</textarea>
            @error('description')
                <p class="error">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="long_description">Long description</label>
            <textarea type="text" id="long_description" name="long_description" rows="10" @class([
                'border-red-500' => $errors->has('long_description'),
                'border-slate-200' => !$errors->has('long_description'),
            ])>{{ $task->long_description ?? old('long_description') }}</textarea>
            @error('long_description')
                <p class="error">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="mb-4 flex items-center gap-2">
            <button type="submit" class="btn">{{ isset($task) ? 'Update task' : 'Add task' }}</button>
            <a href="{{ route('tasks.index') }}" class="btn !bg-slate-600 !text-white">Cancel</a>
        </div>
    </form>
@endsection
