@extends('components.layout')
@section('content')

<div class="flex flex-col items-center justify-center h-screen">
  <div class="w-full max-w-md bg-white rounded-lg shadow-md p-6 text-center">
    <h2 class="text-2xl font-bold text-gray-900 mb-4">Registration Successful!</h2>

    <p class="mb-4">Student: <strong>{{ $student->name }}</strong></p>
    <p class="mb-4">Year: {{ $student->year }}, Course: {{ $student->course }}, Department: {{ $student->department }}</p>

    <h3 class="text-lg font-semibold mb-2">Your QR Code:</h3>
    <img src="{{ asset('storage/' . $student->qr_code) }}" alt="QR Code" class="mx-auto">

    <a href="{{ route('register.form') }}" class="mt-4 inline-block bg-blue-500 text-white px-4 py-2 rounded">Register Another</a>
  </div>
</div>

@stop
