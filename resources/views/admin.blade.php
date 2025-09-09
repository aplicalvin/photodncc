<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="/images/logo_dncc.png">
    <title>Admin - DNCC Photobooth</title>

    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-[url('/resources/images/bg_index.png')] text-[#5a2e0f] font-sans py-12">

    <div class="bg-[#fdf6ed] border-2 border-[#c7b299] p-8 rounded-lg shadow-xl w-full max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold text-center mb-8">Data Peserta Photobooth</h1>

        <!-- Tabel untuk menampilkan data -->
        <div class="overflow-x-auto relative shadow-md sm:rounded-lg">
            <table id="pesertaTable"  class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-white uppercase bg-[#5a2e0f]">
                    <tr>
                        <th scope="col" class="px-6 py-3">No</th>
                        <th scope="col" class="px-6 py-3">Foto</th>
                        <th scope="col" class="px-6 py-3">Nama</th>
                        <th scope="col" class="px-6 py-3">Nomor WhatsApp</th>
                        <th scope="col" class="px-6 py-3">Waktu Dibuat</th>
                        <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                    <tr class="bg-white border-b hover:bg-gray-50 align-middle">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            {{ $loop->iteration }}
                        </th>
                        <td class="px-6 py-4">
                            <div class="flex flex-col items-center gap-2">
                                <!-- Preview Foto -->
                                <a href="{{ asset('storage/' . $item->photo_path) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $item->photo_path) }}"
                                         alt="Foto {{ $item->name }}"
                                         class="w-32 rounded-lg shadow-md hover:opacity-80 transition-opacity">
                                </a>
                                <!-- Tombol Download -->
                                <a href="{{ asset('storage/' . $item->photo_path) }}"
                                   download="dncc-photobooth-{{ $item->id }}.jpg"
                                   class="px-3 py-1 text-sm bg-[#5a2e0f] text-white rounded-md shadow hover:bg-[#7a3f13] transition">
                                   Download
                                </a>
                            </div>
                        </td>
                        <td class="px-6 py-4">{{ $item->name }}</td>
                        <td class="px-6 py-4">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item->whatsapp_number) }}"
                               target="_blank"
                               class="text-green-600 hover:underline">
                                {{ $item->whatsapp_number }}
                            </a>
                        </td>
                        <td class="px-6 py-4">
                            {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d F Y, H:i') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <!-- Tombol Aksi -->
                            <button type="button"
                                    class="font-medium text-blue-600 hover:text-blue-800 transition mr-3"
                                    onclick="openEditModal({{ $item->id }}, '{{ $item->name }}', '{{ $item->whatsapp_number }}')">
                                Edit
                            </button>
                            <button type="button"
                                    class="font-medium text-red-600 hover:text-red-800 transition"
                                    onclick="openDeleteModal({{ $item->id }})">
                                Hapus
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                            Belum ada data yang tersedia.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="text-xs text-gray-500 text-center mt-8">Powered by @DNCC</p>
    </div>

    <!-- Modal Edit -->
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-[#fdf6ed] p-8 rounded-lg shadow-xl w-full max-w-md">
            <h2 class="text-2xl font-bold mb-6 text-[#5a2e0f]">Edit Data Peserta</h2>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <!-- Name -->
                <div class="mb-4">
                    <label for="editName" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                    <input type="text" name="name" id="editName"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-[#5a2e0f]"
                           required>
                </div>
                <!-- WhatsApp -->
                <div class="mb-6">
                    <label for="editWhatsapp" class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp</label>
                    <input type="text" name="whatsapp_number" id="editWhatsapp"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-[#5a2e0f]"
                           required>
                </div>
                <!-- Tombol Form -->
                <div class="flex justify-end space-x-4">
                    <button type="button" onclick="closeEditModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 transition">Batal</button>
                    <button type="submit"
                            class="px-4 py-2 bg-[#5a2e0f] text-white rounded-md hover:bg-[#4a240c] transition">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white p-8 rounded-lg shadow-xl text-center">
            <h2 class="text-xl font-bold mb-4">Apakah Anda Yakin?</h2>
            <p class="mb-6 text-gray-600">Data ini akan dihapus secara permanen.</p>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-center space-x-4">
                    <button type="button" onclick="closeDeleteModal()"
                            class="px-6 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 transition">Batal</button>
                    <button type="submit"
                            class="px-6 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>

<script>
    // Referensi ke elemen Modal
    const editModal = document.getElementById('editModal');
    const deleteModal = document.getElementById('deleteModal');
    const editForm = document.getElementById('editForm');
    const deleteForm = document.getElementById('deleteForm');
    const editNameInput = document.getElementById('editName');
    const editWhatsappInput = document.getElementById('editWhatsapp');

    function openEditModal(id, name, whatsapp) {
        editForm.action = `/photobooth/${id}`;
        editNameInput.value = name;
        editWhatsappInput.value = whatsapp;
        editModal.classList.remove('hidden');
    }
    function closeEditModal() {
        editModal.classList.add('hidden');
    }
    function openDeleteModal(id) {
        deleteForm.action = `/photobooth/${id}`;
        deleteModal.classList.remove('hidden');
    }
    function closeDeleteModal() {
        deleteModal.classList.add('hidden');
    }
</script>
<script>
    $(document).ready(function () {
        $('#pesertaTable').DataTable({
            language: {
                url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
            },
            columnDefs: [
                { orderable: false, targets: [1, 5] } // Kolom Foto dan Aksi
            ]
        });
    });
</script>

</body>
</html>
