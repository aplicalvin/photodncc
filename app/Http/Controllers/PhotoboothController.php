<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Photobooth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PhotoboothController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi data yang masuk
        $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp_number' => 'required|string|max:20',
            'photo' => 'required', // Photo akan dalam format base64
        ]);

        // 2. Decode gambar base64 dan simpan
        $imageData = $request->photo;
        // Pisahkan header data dari data gambar murni
        list($type, $imageData) = explode(';', $imageData);
        list(, $imageData)      = explode(',', $imageData);
        $imageData = base64_decode($imageData);

        // Buat nama file yang unik
        $fileName = 'photobooth-' . Str::uuid() . '.png';

        // Simpan file ke storage/app/public/photobooth
        Storage::disk('public')->put('photobooth/' . $fileName, $imageData);

        // 3. Simpan data ke database
        $photobooth = Photobooth::create([
            'name' => $request->name,
            'whatsapp_number' => $request->whatsapp_number,
            'photo_path' => 'photobooth/' . $fileName, // Simpan path relatifnya
        ]);

        // 4. Beri response sukses
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan!',
            'data' => $photobooth
        ]);
    }
}
