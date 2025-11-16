<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pendaftaran Beasiswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex justify-center items-center p-4">
  <div class="w-full max-w-xl bg-white p-6 md:p-8 rounded-lg shadow-lg">
    <h1 class="text-2xl md:text-3xl font-bold mb-6 text-center text-blue-700">Form Pendaftaran Beasiswa</h1>

    @if ($errors->any())
      <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul class="list-disc pl-5">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('daftar') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
      @csrf

      <div>
        <label class="block font-semibold mb-1">Nama</label>
        <input type="text" name="nama" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400" required>
      </div>

      <div>
        <label class="block font-semibold mb-1">Email</label>
        <input type="email" name="email" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400" required>
      </div>

      <div>
        <label class="block font-semibold mb-1">No. HP</label>
        <input type="text" name="no_hp" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400" required>
      </div>

      <div>
        <label class="block font-semibold mb-1">Semester</label>
        <select name="semester" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400" required>
          @for ($i=1; $i<=8; $i++)
            <option value="{{ $i }}">{{ $i }}</option>
          @endfor
        </select>
      </div>

        <!-- IPK otomatis -->
      <div>
        <label class="block font-semibold mb-1">IPK</label>
        <input type="number" name="ipk" id="ipk" value="{{ $IPK_default }}" readonly
               class="w-full border px-3 py-2 rounded bg-gray-200 cursor-not-allowed">
      </div>

      <div>
        <label class="block font-semibold mb-1">Jenis Beasiswa</label>
        <select name="jenis_beasiswa" id="beasiswa" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
          <option value="">Pilih Beasiswa</option>
          <option value="akademik">Akademik</option>
          <option value="prestasi">Prestasi</option>
        </select>
      </div>

      <div>
        <label class="block font-semibold mb-1">Upload Berkas</label>
        <input type="file" name="berkas" id="berkas" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>

      <div class="flex flex-col md:flex-row justify-between gap-3">
        <a href="{{ route('welcome') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600 text-center">Batal</a>
        <button type="submit" id="submitBtn" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Daftar</button>
      </div>
    </form>
  </div>

  <script>
    const ipkInput = document.getElementById('ipk');
    const beasiswaSelect = document.getElementById('beasiswa');
    const berkasInput = document.getElementById('berkas');
    const submitBtn = document.getElementById('submitBtn');

    function toggleFields() {
      const ipk = parseFloat(ipkInput.value);
      if (ipk < 3) {
        beasiswaSelect.disabled = true;
        berkasInput.disabled = true;
        submitBtn.disabled = true;
      } else {
        beasiswaSelect.disabled = false;
        berkasInput.disabled = false;
        submitBtn.disabled = false;
        beasiswaSelect.focus(); // fokus otomatis
      }
    }

    toggleFields();
  </script>
</body>
</html>
