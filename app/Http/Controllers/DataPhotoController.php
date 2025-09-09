<?php

namespace App\Http\Controllers;

use App\Models\Photobooth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class DataPhotoController extends Controller
{

    /**
     * Menampilkan halaman admin dengan semua data photobooth.
     */
    public function index()
    {
        // Mengambil semua data dan mengurutkannya dari yang terbaru
        $dataPhotobooth = Photobooth::latest()->get();
        return view('admin', ['data' => $dataPhotobooth]);
    }

    /**
     * Memperbarui data photobooth yang ada di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        // 1. Validasi input
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'whatsapp_number' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect('/admin')
                        ->withErrors($validator)
                        ->withInput();
        }

        // 2. Cari data berdasarkan ID
        $photobooth = Photobooth::find($id);
        if (!$photobooth) {
            return redirect('/admin')->with('error', 'Data tidak ditemukan!');
        }

        // 3. Update data
        $photobooth->name = $request->name;
        $photobooth->whatsapp_number = $request->whatsapp_number;
        $photobooth->save();

        // 4. Redirect kembali ke halaman admin dengan pesan sukses
        return redirect('/admin')->with('success', 'Data berhasil diperbarui!');
    }


    /**
     * Menghapus data photobooth dari database.
     *
     * @param  string  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        // 1. Cari data berdasarkan ID
        $photobooth = Photobooth::find($id);
        if (!$photobooth) {
            return redirect('/admin')->with('error', 'Data tidak ditemukan!');
        }

        // 2. Hapus file foto dari storage
        // Mengecek apakah file ada sebelum dihapus untuk menghindari error
        if (Storage::disk('public')->exists($photobooth->photo_path)) {
            Storage::disk('public')->delete($photobooth->photo_path);
        }

        // 3. Hapus data dari database
        $photobooth->delete();

        // 4. Redirect kembali ke halaman admin dengan pesan sukses
        return redirect('/admin')->with('success', 'Data berhasil dihapus!');
    }
}

