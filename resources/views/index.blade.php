
@extends('layouts.app')
@section('title', 'The List of Tasks')
@section('content')

<nav class="mb-4">
    <a href="{{ route('tasks.create') }}" class="link">Add Task</a>
</nav>

@forelse ($tasks as $task)
<div>
    <a href="{{ route('task.show', ['task'=>$task->id]) }}" class="(['font-bold','line-through' => $task->completed])">{{ $task->title }}</a>
</div>
@empty
<div>There are no Tasks</div>
@endforelse

@if ($tasks->count())
<nav class="mt-4">
    {{ $tasks->links() }}
</nav>

@endif
@endsection


