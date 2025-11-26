@extends('components.layout')
@section('content')

<div class="flex flex-col items-center justify-center h-screen">
  <div class="w-full max-w-md bg-white rounded-lg shadow-md p-6">
    <h2 class="text-2xl font-bold text-gray-900 mb-4">Register</h2>
    
    @if ($errors->any())
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.store') }}" method="POST" class="flex flex-col">
      @csrf
      <input type="text" name="name" placeholder="Full Name" required class="bg-gray-100 text-gray-900 border-0 rounded-md p-2 mb-4">
      <input type="text" name="year" placeholder="Year" required class="bg-gray-100 text-gray-900 border-0 rounded-md p-2 mb-4">
      <input type="text" name="course" placeholder="Course" required class="bg-gray-100 text-gray-900 border-0 rounded-md p-2 mb-4">
      <input type="text" name="department" placeholder="Department" required class="bg-gray-100 text-gray-900 border-0 rounded-md p-2 mb-4">
      <button type="submit" class="bg-gradient-to-r from-indigo-500 to-blue-500 text-white font-bold py-2 px-4 rounded-md mt-4">Register</button>
    </form>
  </div>
</div>

@stop
