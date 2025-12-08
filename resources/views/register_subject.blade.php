@extends('components.layout')
@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Teacher Account</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<section class="min-h-screen flex items-center justify-center">
  <div class="bg-white rounded-2xl shadow-lg flex flex-col md:flex-row overflow-hidden w-full max-w-5xl">

    <!-- Left Image -->
    <div class="md:w-1/2 h-64 md:h-auto">
      <img src="/images/app.jpg" alt="Education Image" class="w-full h-full object-cover">
    </div>

    <!-- Right Section -->
    <div class="md:w-1/2 p-10 flex flex-col justify-center">

      <!-- Tabs -->
      <div class="flex justify-center mb-6 space-x-4">
        <button id="signupTab" class="px-4 py-2 bg-indigo-500 text-white rounded-lg">Sign Up</button>
        <button id="loginTab" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg">Log In</button>
      </div>

      <h2 id="formTitle" class="text-2xl font-bold text-gray-900 mb-6 text-center md:text-left">Get Started</h2>

      <!-- Sign Up Form -->
      <form id="signupForm" method="POST" action="/teacher/register">
        @csrf
        <div class="space-y-3">
          <input type="text" name="fullname" placeholder="Full Name" class="w-full border border-gray-300 rounded p-2" required>
          <input type="email" name="email" placeholder="Email" class="w-full border border-gray-300 rounded p-2" required>
          <input type="text" name="course" placeholder="Course" class="w-full border border-gray-300 rounded p-2" required>
          <input type="text" name="department" placeholder="Department" class="w-full border border-gray-300 rounded p-2" required>
          <input type="password" name="password" placeholder="Password" class="w-full border border-gray-300 rounded p-2" required>
          <input type="password" name="password_confirmation" placeholder="Confirm Password" class="w-full border border-gray-300 rounded p-2" required>
        </div>

        @if ($errors->any())
          <ul class="text-red-500 mt-3">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        @endif

        <button type="submit" class="w-full bg-indigo-500 text-white py-2 rounded-lg hover:bg-indigo-600 mt-4">
          Sign Up
        </button>
      </form>

      <!-- Login Form -->
      <form id="loginForm" method="POST" action="/teacher/login" class="hidden mt-4">
        @csrf
        <div class="space-y-3">
          <input type="email" name="email" placeholder="Email" class="w-full border border-gray-300 rounded p-2" required>
          <input type="password" name="password" placeholder="Password" class="w-full border border-gray-300 rounded p-2" required>
        </div>

        @if ($errors->any())
          <ul class="text-red-500 mt-3">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        @endif

        <button type="submit" class="w-full bg-indigo-500 text-white py-2 rounded-lg hover:bg-indigo-600 mt-4">
          Log In
        </button>
      </form>

    </div>
  </div>
</section>

<script>
  const signupTab = document.getElementById('signupTab');
  const loginTab = document.getElementById('loginTab');
  const signupForm = document.getElementById('signupForm');
  const loginForm = document.getElementById('loginForm');
  const formTitle = document.getElementById('formTitle');

  function activateTab(active, inactive, showForm, hideForm, title) {
    active.classList.add("bg-indigo-500","text-white");
    inactive.classList.remove("bg-indigo-500","text-white");
    inactive.classList.add("bg-gray-200","text-gray-700");
    showForm.classList.remove("hidden");
    hideForm.classList.add("hidden");
    formTitle.textContent = title;
  }

  signupTab.addEventListener('click', () => {
    activateTab(signupTab, loginTab, signupForm, loginForm, "Get Started");
  });

  loginTab.addEventListener('click', () => {
    activateTab(loginTab, signupTab, loginForm, signupForm, "Welcome Back!");
  });
</script>

</body>
</html>

@stop