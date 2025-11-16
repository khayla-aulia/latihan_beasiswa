<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Selamat Datang - Beasiswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-400 to-blue-600 min-h-screen flex flex-col">
  <!-- Header -->
  <header class="bg-white shadow-md p-4">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
      <h1 class="text-xl md:text-2xl font-bold text-blue-700">Portal Beasiswa S1</h1>
    </div>
  </header>

  <!-- Hero Section -->
  <main class="flex-grow flex items-center justify-center p-4">
    <div class="text-center text-white max-w-3xl">
      <h2 class="text-3xl md:text-5xl font-bold mb-4">Selamat Datang di Portal Pendaftaran Beasiswa</h2>
      <p class="text-md md:text-lg mb-6">Daftar sekarang untuk mengajukan beasiswa sesuai syarat dan ketentuan yang berlaku.</p>
      <a href="{{ route('pendaftaran') }}" 
         class="bg-white text-blue-600 font-semibold px-6 py-3 rounded shadow hover:bg-gray-100 transition">
        Daftar Sekarang
      </a>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-white shadow-inner p-4 text-center text-gray-700">
    &copy; {{ date('Y') }} Portal Beasiswa S1. All Rights Reserved.
  </footer>
</body>
</html>
