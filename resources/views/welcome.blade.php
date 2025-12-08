@extends('components.layout')
@section('content')

<header class="flex-grow p-4">
    <section id="home" class="text-gray-400 body-font font-poppins">
        <div class="container mx-auto flex px-5 py-12 items-center justify-center flex-col">
            <div class="text-center lg:w-2/3 w-full">
                <h1 class="title-font sm:text-4xl text-3xl mb-4 font-bold text-blue-900">AttenDeck:<br>check attendance easily.</h1>
                <p class="leading-relaxed mb-8">Say goodbye to roll calls! AttenDeck makes attendance smart and effortless with quick QR code scans—fast, reliable, and eco-friendly.</p>
                <div class="flex justify-center">
                  <a href="{{ route('register_subject') }}" 
                    class="inline-flex text-blue-900 border-2 border-blue-900 rounded-3xl py-2 px-6 focus:outline-none hover:bg-gray-200 text-lg">
                      Get your QR code
                  </a>
                  
                  <a href="{{ route('register.subject') }}"
                    class="ml-4 inline-flex text-gray-400 border-2 border-blue-900 bg-blue-900 py-2 px-6 focus:outline-none hover:bg-gray-200 hover:text-white rounded-3xl text-lg btn btn-primary">
                      Register a subject
                  </a>
              </div>
            </div>
        </div>
    </section>
</header>

<div class="relative flex items-center justify-center">
  <div class="absolute inset-0 bg-gradient-to-b from-white via-blue-800 via-50% via-blue-500 to-white"></div>
  <div class="absolute inset-0 bg-gradient-to-t from-white/90 to-transparent"></div>
  <div class="absolute inset-0 bg-gradient-to-b from-white/90 to-transparent"></div>
  <div class="relative text-center">
    <div>
      <img
        src="images/phone.png"
        alt="Phone mockup"
        class="mx-auto w-72 sm:w-96 md:w-[34rem] lg:w-[38rem]"
      />
    </div>

    <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-white to-transparent"></div>
  </div>
</div>

<section id="about" class="text-gray-400 body-font font-poppins">
  <div class="container px-5 py-24 mx-auto">
    <div class="flex flex-col text-center w-full mb-20">
      <h2 class="text-xs text-indigo-400 tracking-widest font-medium title-font mb-1">What is AttenDeck all about</h2>
      <h1 class="sm:text-3xl text-2xl font-bold title-font mb-4 text-blue-900">AttenDeck</h1>
      <p class="lg:w-2/3 mx-auto leading-relaxed text-base">AttenDeck is a smart attendance system that uses QR codes to make checking in fast, accurate, and paperless. With just a quick scan, students or employees can record their attendance instantly—saving time, reducing errors, and making attendance tracking easier than ever.</p>
    </div>
    <div id="features" class="flex flex-wrap">
      <div  class="xl:w-1/4 lg:w-1/2 md:w-full px-8 py-6 border-l-2 border-gray-800">
        <h2 class="text-lg sm:text-xl text-blue-900 font-semibold title-font mb-2">Scans-fast</h2>
        <p class="leading-relaxed text-base mb-4">Instantly mark attendance with a simple QR code scan—no delays, no queues.</p>
      </div>

      <div class="xl:w-1/4 lg:w-1/2 md:w-full px-8 py-6 border-l-2 border-gray-800">
        <h2 class="text-lg sm:text-xl text-blue-900 font-semibold title-font mb-2">Accurate</h2>
        <p class="leading-relaxed text-base mb-4">Eliminate manual errors with precise, automated attendance recording.</p>
      </div>

      <div class="xl:w-1/4 lg:w-1/2 md:w-full px-8 py-6 border-l-2 border-gray-800">
        <h2 class="text-lg sm:text-xl text-blue-900 font-semibold title-font mb-2">Reliable</h2>
        <p class="leading-relaxed text-base mb-4">Consistent performance ensures smooth operation, even in high-traffic environments.</p>
      </div>

      <div class="xl:w-1/4 lg:w-1/2 md:w-full px-8 py-6 border-l-2 border-gray-800">
        <h2 class="text-lg sm:text-xl text-blue-900 font-semibold title-font mb-2">Paperless</h2>
        <p class="leading-relaxed text-base mb-4">Go green and stay organized with fully digital attendance records.</p>
      </div>
    </div>
  </div>
</section>



<script>
  // Select the form
  const form = document.getElementById('registerForm');

  // Add submit event
  form.addEventListener('submit', function(e) {
    e.preventDefault(); // prevent page reload
    const consent = document.getElementById('consent');
    
    if (!consent.checked) {
      alert('Please agree to share your information.');
      return;
    }

    alert('Congratulations! You registered a subject.');
    form.reset(); // optional: clears the form
  });
</script>


@endsection
