<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hasil Pendaftaran</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex justify-center items-center p-4">
  <div class="w-full max-w-xl bg-white p-6 md:p-8 rounded-lg shadow-lg">
    <h1 class="text-2xl md:text-3xl font-bold mb-6 text-center text-blue-700">Hasil Pendaftaran Beasiswa</h1>

    <div class="space-y-3">
      <div class="flex justify-between flex-wrap"><span class="font-semibold">Nama:</span> <span>{{ $data->nama }}</span></div>
      <div class="flex justify-between flex-wrap"><span class="font-semibold">Email:</span> <span>{{ $data->email }}</span></div>
      <div class="flex justify-between flex-wrap"><span class="font-semibold">No. HP:</span> <span>{{ $data->no_hp }}</span></div>
      <div class="flex justify-between flex-wrap"><span class="font-semibold">Semester:</span> <span>{{ $data->semester }}</span></div>
      <div class="flex justify-between flex-wrap"><span class="font-semibold">IPK:</span> <span>{{ $data->ipk }}</span></div>
      <div class="flex justify-between flex-wrap"><span class="font-semibold">Jenis Beasiswa:</span> <span>{{ $data->jenis_beasiswa ?? '-' }}</span></div>

      <div>
        <span class="font-semibold">Berkas:</span>
        <div class="mt-1">
          @if($data->berkas)
            @php
              $ext = pathinfo($data->berkas, PATHINFO_EXTENSION);
              $url = str_replace('public/', 'storage/', $data->berkas);
            @endphp

            @if(in_array(strtolower($ext), ['jpg','jpeg','png','gif']))
              <img src="{{ asset($url) }}" alt="Berkas" class="max-w-full h-auto border rounded">
            @else
              <a href="{{ asset($url) }}" target="_blank" class="text-blue-600 hover:underline">
                {{ basename($data->berkas) }}
              </a>
            @endif
          @else
            -
          @endif
        </div>
      </div>

      <div class="flex justify-between flex-wrap"><span class="font-semibold">Status Ajuan:</span> <span>{{ $data->status_ajuan }}</span></div>
    </div>

    <div class="mt-6 text-center">
      <a href="{{ route('welcome') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">Kembali ke Halaman Utama</a>
    </div>
  </div>
</body>
</html>
