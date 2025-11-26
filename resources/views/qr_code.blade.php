<!-- resources/views/qr_code.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>QR Code Page</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<section class="min-h-screen flex items-center justify-center">
  <div class="container px-5 py-24 mx-auto text-center">
    
    <!-- Card -->
    <div class="bg-white p-10 rounded-2xl shadow-lg max-w-md mx-auto">
      
      <h1 class="text-2xl font-bold text-gray-900 mb-6">
        Your QR Code
      </h1>

      <!-- QR Code Placeholder -->
      <img src="https://via.placeholder.com/200x200.png?text=QR+Code" 
           alt="QR Code" 
           class="mx-auto mb-6 rounded-lg shadow-md">

      <!-- Info Text -->
      <p class="text-gray-600 mb-6">
        Scan this QR code to access your registered subject information.
      </p>

      <!-- Button -->
      <button class="bg-indigo-500 text-white py-2 px-6 rounded-lg hover:bg-indigo-600 transition-colors">
        Download QR
      </button>

    </div>

  </div>
</section>

</body>
</html>
