@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
    <div class="max-w-2xl">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Task</h1>

        <div class="bg-white rounded-lg border border-gray-200 p-6">
            <form method="POST" action="{{ route('tasks.update', $task) }}">
                @csrf
                @method('PUT')
                @include('tasks._form')
            </form>
        </div>
    </div>
@endsection
