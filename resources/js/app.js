/**
 * =========================================================================
 * KODE LENGKAP & FINAL - PHOTOBOOTH SCRIPT V3
 *
 * Fitur:
 * - Pengambilan 3 foto dengan countdown.
 * - Penggabungan foto ke dalam template photostrip.
 * - Tampilan modal (popup) modern 2 kolom untuk input data.
 * - Notifikasi interaktif menggunakan SweetAlert2.
 * - Alur reset foto yang logis setelah simpan & ambil ulang.
 * =========================================================================
 */

// I. PENYIAPAN ELEMEN DOM & VARIABEL GLOBAL
const video = document.getElementById('camera');
const captureBtn = document.getElementById('capture');
const saveBtn = document.getElementById('save');
const retakeBtn = document.getElementById('retake');
const countdownEl = document.getElementById('countdown');

const photoSlots = [
  document.getElementById('photo1'),
  document.getElementById('photo2'),
  document.getElementById('photo3')
];

let capturedPhotos = [];

// II. FUNGSI-FUNGSI UTAMA

/**
 * Menampilkan popup kustom menggunakan SweetAlert2.
 * @param {'success'|'error'|'warning'|'info'} icon - Tipe ikon yang ditampilkan.
 * @param {string} title - Judul popup.
 * @param {string} text - Teks atau pesan di dalam popup.
 * @returns {Promise} - Mengembalikan promise dari SweetAlert.
 */
function showCustomAlert(icon, title, text) {
  return Swal.fire({
    icon: icon,
    title: title,
    text: text,
    confirmButtonColor: '#5a2e0f',
  });
}

/**
 * Mereset state photobooth ke kondisi awal.
 */
function resetPhotobooth() {
  capturedPhotos = [];
  photoSlots.forEach(slot => {
    slot.src = "";
    slot.classList.add("hidden");
  });
}

/**
 * Mengambil foto dari elemen video.
 * @returns {string} - Data URL dari gambar yang diambil (format PNG).
 */
function takePhoto() {
  const canvas = document.createElement('canvas');
  canvas.width = video.videoWidth;
  canvas.height = video.videoHeight;
  const ctx = canvas.getContext('2d');
  ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
  return canvas.toDataURL('image/png');
}

/**
 * Memulai countdown visual sebelum mengambil foto.
 * @param {number} number - Angka awal countdown (misal: 3).
 * @param {function} callback - Fungsi yang dijalankan setelah countdown selesai.
 */
function startCountdown(number, callback) {
  countdownEl.classList.remove("hidden");
  countdownEl.textContent = number;

  const timer = setInterval(() => {
    number--;
    if (number > 0) {
      countdownEl.textContent = number;
    } else {
      clearInterval(timer);
      countdownEl.classList.add("hidden");
      callback();
    }
  }, 1000);
}


// III. INISIALISASI & EVENT LISTENERS

// Mengakses kamera pengguna saat halaman dimuat.
if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
  navigator.mediaDevices.getUserMedia({
      video: true
    })
    .then(stream => {
      video.srcObject = stream;
    })
    .catch(err => {
      console.error("Camera access error:", err);
      showCustomAlert('error', 'Kamera Error!', 'Gagal mengakses kamera. Pastikan Anda telah memberikan izin pada browser.');
    });
} else {
    showCustomAlert('error', 'Tidak Kompatibel', 'Maaf, browser Anda tidak mendukung akses kamera.');
}

// Event listener untuk tombol "Ambil Foto".
captureBtn.addEventListener('click', () => {
  resetPhotobooth(); // Otomatis reset jika pengguna mengambil ulang dari awal
  let index = 0;

  function captureNext() {
    if (index >= 3) {
      return;
    }

    startCountdown(3, () => {
      const photo = takePhoto();
      capturedPhotos.push(photo);
      photoSlots[index].src = photo;
      photoSlots[index].classList.remove("hidden");

      index++;
      // Jeda singkat sebelum mengambil foto berikutnya
      setTimeout(captureNext, 500);
    });
  }
  captureNext();
});

// Event listener untuk tombol "Ambil Ulang".
retakeBtn.addEventListener('click', () => {
  // Hanya tampilkan konfirmasi jika sudah ada foto yang diambil
  if (capturedPhotos.length > 0) {
    Swal.fire({
      title: 'Ambil Ulang Foto?',
      text: "Semua foto yang sudah diambil akan dihapus.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#5a2e0f',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, ambil ulang!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        resetPhotobooth();
        showCustomAlert('success', 'Direset!', 'Silakan ambil ulang foto Anda.');
      }
    });
  } else {
    showCustomAlert('info', 'Info', 'Anda belum mengambil foto apapun.');
  }
});

// Event listener untuk tombol "Simpan" atau "Next".
saveBtn.addEventListener('click', () => {
  // Validasi jumlah foto
  if (capturedPhotos.length < 3) {
    showCustomAlert('warning', 'Oops...', 'Ambil 3 foto dulu sebelum menyimpan!');
    return;
  }

  // Proses penggabungan foto ke template
  const template = new Image();
  template.src = "images/template_photo.png"; // Pastikan path ini benar!
  template.onerror = () => {
    showCustomAlert('error', 'File Error', 'Gagal memuat file template photostrip.');
  };
  template.onload = () => {
    const canvas = document.createElement('canvas');
    canvas.width = template.width;
    canvas.height = template.height;
    const ctx = canvas.getContext('2d');
    ctx.drawImage(template, 0, 0, canvas.width, canvas.height);
    const positions = [{
      x: 137, y: 168, w: 380, h: 287, r: 6.5
    }, {
      x: 33, y: 680, w: 390, h: 287, r: -10.5
    }, {
      x: 134, y: 1193, w: 390, h: 287, r: 1.5
    }];
    let loaded = 0;

    capturedPhotos.forEach((photo, i) => {
      const img = new Image();
      img.src = photo;
      img.onload = () => {
        ctx.save();
        const pos = positions[i];
        ctx.translate(pos.x + pos.w / 2, pos.y + pos.h / 2);
        ctx.rotate(pos.r * Math.PI / 180);
        ctx.drawImage(img, -pos.w / 2, -pos.h / 2, pos.w, pos.h);
        ctx.restore();
        loaded++;

        if (loaded === positions.length) {
          const finalPhotoDataUrl = canvas.toDataURL("image/png");
          const modal = document.createElement('div');

          // Tampilkan modal untuk input data
          modal.className = "fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 p-4";
          modal.innerHTML = `
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl m-4 relative overflow-hidden">
              <button type="button" id="closeModal" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors z-10">
                <span class="sr-only">Tutup</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
              </button>
              <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="p-8 flex items-center justify-center bg-stone-50">
                   <img src="${finalPhotoDataUrl}" alt="Hasil Photostrip" class="rounded-lg shadow-lg w-full object-contain max-h-[550px]">
                </div>
                <div class="p-8 flex flex-col justify-center">
                  <h2 class="text-3xl font-bold text-[#5a2e0f] mb-2 text-left">Satu Langkah Lagi!</h2>
                  <p class="text-gray-500 mb-8 text-left">Isi data di bawah untuk menyimpan kenanganmu.</p>
                  <form id="dataForm" class="space-y-5">
                    <div>
                      <label for="name" class="sr-only">Nama</label>
                      <input type="text" id="name" name="name" required placeholder="Nama Lengkap Kamu" class="w-full px-4 py-3 bg-stone-100 border-2 border-transparent rounded-lg text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#c7b299] transition-shadow">
                    </div>
                    <div>
                      <label for="whatsapp_number" class="sr-only">No. WhatsApp</label>
                      <input type="tel" value="+62" id="whatsapp_number" name="whatsapp_number" required placeholder="Nomor WhatsApp (cth: +628...)" class="w-full px-4 py-3 bg-stone-100 border-2 border-transparent rounded-lg text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#c7b299] transition-shadow">
                    </div>
                    <button type="submit" id="submitBtn" class="w-full px-4 py-4 bg-[#5a2e0f] text-white font-bold rounded-lg shadow-lg hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#5a2e0f] transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
                      Simpan Foto
                    </button>
                  </form>
                </div>
              </div>
            </div>`;

          document.body.appendChild(modal);

          modal.querySelector("#closeModal").onclick = () => {
            document.body.removeChild(modal);
          };

          modal.querySelector("#dataForm").addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = modal.querySelector("#submitBtn");
            submitBtn.disabled = true;
            submitBtn.textContent = 'Menyimpan...';

            const name = document.getElementById('name').value;
            const whatsapp_number = document.getElementById('whatsapp_number').value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const formData = new FormData();
            formData.append('name', name);
            formData.append('whatsapp_number', whatsapp_number);
            formData.append('photo', finalPhotoDataUrl);

            try {
              const response = await fetch('/photobooth/save', {
                method: 'POST',
                headers: {
                  'X-CSRF-TOKEN': csrfToken,
                  'Accept': 'application/json',
                },
                body: formData
              });
              const result = await response.json();
              document.body.removeChild(modal);

              if (result.success) {
                showCustomAlert('success', 'Berhasil!', 'Terima kasih! Foto dan data Anda berhasil disimpan.')
                  .then(() => {
                    resetPhotobooth();
                  });
              } else {
                showCustomAlert('error', 'Gagal Menyimpan', result.message || 'Terjadi kesalahan.');
              }
            } catch (error) {
              console.error('Error:', error);
              document.body.removeChild(modal);
              showCustomAlert('error', 'Terjadi Kesalahan', 'Tidak dapat terhubung ke server. Periksa koneksi Anda.');
            }
          });
        }
      };
    });
  };
});
