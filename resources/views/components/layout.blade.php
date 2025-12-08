<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="icon" type="image/x-icon" href="images/app.jpg">
  <link rel="icon" type="image/png" sizes="32x32" href="images/app.jpg">
  <link rel="apple-touch-icon" sizes="180x180" href="images/app.jpg">
  <link rel="icon" type="image/x-icon" href="images/app.jpg">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AttenDeck</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
            extend: {
                fontFamily: {
                poppins: ['Poppins', 'sans-serif'],
                },
            },
            },
        }
    </script>
   <style> html {
  scroll-behavior: smooth;
}
</style>
</head>
<body class="flex flex-col min-h-screen">
<nav class="sticky top-0 z-50 bg-white shadow-md">
<header class="text-blue-900 body-font font-poppins">
  <div class="container mx-auto flex flex-wrap p-5 flex-col md:flex-row items-center">
    <a class="flex title-font font-medium items-center text-white mb-4 md:mb-0">
      <img src="{{ asset('images/logoo.png') }}" alt="Logo" class="h-12 w-auto object-cover rounded" />
      <span class="ml-3 text-xl">AttenDeck</span>
    </a>
    <nav class="md:ml-auto flex flex-wrap items-center text-base justify-center">
      <a href="{{ route('home') }}" class="mr-5 hover:text-blue-900 hover:font-black">Home</a>
      <a href=#about class="mr-5 hover:text-blue-900 hover:font-black">About</a>
      <a href=#features class="mr-5 hover:text-blue-900 hover:font-black">Features</a>
      <div class="flex justify-end mb-1">
      <form method="POST" action="{{ route('teacher.logout') }}">
        @csrf
        <button class="bg-red-400 text-white px-2 py-1 rounded hover:bg-red-500">
            Logout
        </button>
          </form>
      </div>

    </nav>
    </nav>
  </div>
</header>

    {{ $slot ?? '' }}

    @yield('content')

    @stack('scripts')

<footer class="text-gray-300 body-font bg-gray-800">
  <div class="container px-5 py-8 mx-auto flex flex-col sm:flex-row items-center">

    <!-- Logo & Name -->
    <a class="flex title-font font-medium items-center text-gray-100 mb-4 sm:mb-0">
      <img src="{{ asset('images/app.jpg') }}" alt="AttenDeck Logo" class="w-10 h-10 mr-3">
      <span class="ml-3 text-xl text-white">AttenDeck</span>
    </a>


    <!-- Copyright -->
    <p class="text-sm text-gray-400 sm:ml-4 sm:pl-4 sm:border-l-2 sm:border-gray-600 sm:py-2 sm:mt-0 mt-4">
      © 2025 AttenDeck —
      <a href="https://twitter.com/ajnova" class="text-gray-400 ml-1" target="_blank" rel="noopener noreferrer">
        @ajnova
      </a>
    </p>

    <!-- Social Icons -->
    <span class="inline-flex sm:ml-auto sm:mt-0 mt-4 justify-center sm:justify-start space-x-3">
      <a href="#" class="text-gray-400 hover:text-indigo-500">
        <svg fill="currentColor" stroke-linecap="round" stroke-linejoin="round"
             stroke-width="2" class="w-5 h-5" viewBox="0 0 24 24">
          <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
        </svg>
      </a>
      <a href="#" class="text-gray-400 hover:text-indigo-500">
        <svg fill="currentColor" stroke-linecap="round" stroke-linejoin="round"
             stroke-width="2" class="w-5 h-5" viewBox="0 0 24 24">
          <path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/>
        </svg>
      </a>
      
      <a href="ajnovaplatform@gmail.com" class="text-gray-400 hover:text-indigo-500">
        <svg fill="currentColor" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
            stroke-width="0" class="w-5 h-5" viewBox="0 0 24 24">
          <path stroke="none" d="M20 4H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2zm0 2v.01L12 13 4 6.01V6h16zM4 18V8l8 5 8-5v10H4z"/>
        </svg>
      </a>

    </span>
  </div>
</footer>


</body>
</html>