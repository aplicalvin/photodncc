<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="/images/logo_dncc.png">
    <title>DNCC Photobooth</title>

    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700" rel="stylesheet">
    @vite('resources/css/app.css')

</head>
<body class="min-h-screen flex items-center justify-center bg-[url('/resources/images/bg_index.png')] text-[#5a2e0f] font-sans">

    <div class="bg-[#fdf6ed] border-2 border-[#c7b299] p-8 rounded-md shadow-md w-[380px]">
        <h1 class="text-2xl font-bold text-center mb-6">DNCC PHOTOBOOTH</h1>
        <p class="text-center text-sm mb-8">
            Masukkan Nama dan Nomor WA<br>
            We'll send your photos directly to your WhatsApp
        </p>

        <form action="#" method="POST">
            <!-- Name -->
            <div class="relative mb-6">
                <input type="text" name="name" placeholder=" " required
                    class="peer h-10 w-full border-b-2 border-gray-300 bg-transparent text-[#5a2e0f] placeholder-transparent focus:border-[#5a2e0f] focus:outline-none" />
                <label
                    class="absolute left-0 top-0 -translate-y-1 scale-75 text-sm text-gray-500 transition-all
                    peer-placeholder-shown:top-2 peer-placeholder-shown:scale-100
                    peer-focus:top-0 peer-focus:scale-75 peer-focus:text-[#5a2e0f]">
                    Nama
                </label>
            </div>

            <!-- WhatsApp -->
            <div class="relative mb-6">
                <input type="text" name="phone" placeholder=" " required
                    class="peer h-10 w-full border-b-2 border-gray-300 bg-transparent text-[#5a2e0f] placeholder-transparent focus:border-[#5a2e0f] focus:outline-none" />
                <label
                    class="absolute left-0 top-0 -translate-y-1 scale-75 text-sm text-gray-500 transition-all
                    peer-placeholder-shown:top-2 peer-placeholder-shown:scale-100
                    peer-focus:top-0 peer-focus:scale-75 peer-focus:text-[#5a2e0f]">
                    Nomor WhatsApp
                </label>
            </div>

            <button type="submit"
                class="w-full bg-[#5a2e0f] hover:bg-[#4a240c] text-white font-semibold py-2 rounded transition">
                Start
            </button>
        </form>

        <p class="text-xs text-gray-500 text-center mt-6">
            Powered by @DNCC
        </p>
    </div>

</body>
</html>
