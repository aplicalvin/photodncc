<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="/images/logo_dncc.png">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>DNCC Photobooth</title>
  @vite('resources/css/app.css')
  @vite('resources/js/app.js')
</head>
<body class="min-h-screen flex items-center justify-center bg-[url('/resources/images/bg_index.png')]">

  <div class="bg-[#f8f0e6] border-2 border-[#c7b299] p-6 rounded-xl shadow-xl flex space-x-4">

    <!-- kamera -->
    <div class="flex flex-col items-center">
      <div class="bg-white w-[500px] h-[350px] rounded-xl flex items-center justify-center overflow-hidden relative border-2 border-[#c7b299]">
        <video id="camera" autoplay class="rounded-lg"></video>
        <div id="countdown" class="absolute text-6xl font-bold text-red-600 hidden"></div>
      </div>

      <div class="flex space-x-4 mt-4">
        <button id="retake" class="px-4 py-2 rounded-lg bg-[#5a2e0f] text-white">Retake</button>
        <button id="capture" class="px-6 py-2 rounded-full bg-red-600 text-white">📸 Capture</button>
        <button id="save" class="px-4 py-2 rounded-lg bg-[#5a2e0f] text-white">Next</button>
      </div>
    </div>

    <!-- hasil photostrip -->
    <div class="bg-white w-[150px] h-[350px] rounded-lg shadow flex flex-col items-center p-2 space-y-2 border-2 border-[#c7b299]">
      <div class="bg-gray-200 w-full h-[105px] rounded overflow-hidden border border-[#c7b299]">
        <img id="photo1" class="w-full h-full object-cover hidden">
      </div>
      <div class="bg-gray-200 w-full h-[105px] rounded overflow-hidden border border-[#c7b299]">
        <img id="photo2" class="w-full h-full object-cover hidden">
      </div>
      <div class="bg-gray-200 w-full h-[105px] rounded overflow-hidden border border-[#c7b299]">
        <img id="photo3" class="w-full h-full object-cover hidden">
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
