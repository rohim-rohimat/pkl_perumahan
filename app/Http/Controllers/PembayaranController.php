<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    /**
     * Menampilkan halaman pembayaran
     * (data tagihan + form pembayaran)
     */
    public function index($id_tagihan)
    {
        $tagihan = Tagihan::with('unit')->findOrFail($id_tagihan);

        // Cegah pembayaran ulang
        if ($tagihan->status_pembayaran === 'lunas') {
            return redirect()
                ->route('tagihan.index')
                ->with('error', 'Tagihan sudah lunas');
        }

        return view('pembayaran.index', compact('tagihan'));
    }

    /**
     * Proses pembayaran
     * Tanggal bayar otomatis
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_tagihan' => 'required|exists:tagihan,id_tagihan',
            'metode_pembayaran' => 'required|in:cash,transfer,e-wallet',
            'jumlah_bayar' => 'nullable|numeric',
        ]);

        $tagihan = Tagihan::findOrFail($request->id_tagihan);

        // Simpan pembayaran
        Pembayaran::create([
            'id_tagihan' => $tagihan->id_tagihan,
            'tanggal_bayar' => now(), // 🔥 otomatis hari ini
            'metode_pembayaran' => $request->metode_pembayaran,
            'jumlah_bayar' => $request->metode_pembayaran === 'cash'
                ? $request->jumlah_bayar
                : $tagihan->jumlah,
        ]);

        // Update status tagihan
        $tagihan->update([
            'status_pembayaran' => 'lunas'
        ]);

        return redirect()
            ->route('tagihan.index')
            ->with('success', 'Pembayaran berhasil');
    }
}
