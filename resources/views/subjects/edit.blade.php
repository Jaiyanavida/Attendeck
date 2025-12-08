@extends('components.layout')

@section('content')
<div class="max-w-md mx-auto p-6 bg-white shadow rounded-lg">
    <h2 class="text-2xl font-bold mb-4">Edit Subject</h2>

    <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label class="block mb-2">Subject Name</label>
        <input type="text" name="name" value="{{ $subject->name }}"
            class="w-full p-2 border rounded mb-4" required>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
            Update
        </button>
    </form>
</div>
@endsection
