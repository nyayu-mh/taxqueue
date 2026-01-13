<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service; // Pastikan memanggil Model Service

class ServiceController extends Controller
{
    public function update(Request $request)
    {
        // Validasi data
        $request->validate([
            'id' => 'required',
            'nama_layanan' => 'required',
            'kode_huruf' => 'required'
        ]);

        // Cari data layanan
        $service = Service::find($request->id);

        if ($service) {
            $service->update([
                'nama_layanan' => $request->nama_layanan,
                'kode_huruf'   => $request->kode_huruf,
            ]);

            return redirect()->back()->with('success', 'Layanan berhasil diperbarui!');
        }

        return redirect()->back()->with('error', 'Layanan tidak ditemukan.');
    }
}
