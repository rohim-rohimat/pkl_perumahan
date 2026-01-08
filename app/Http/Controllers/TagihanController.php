<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use App\Models\UnitRumah;
use Illuminate\Http\Request;

class TagihanController extends Controller
{
    public function index()
    {
        $tagihans = Tagihan::with('unit')->get();
        return view('tagihan.index', compact('tagihans'));
    }

    public function create()
    {
        $units = UnitRumah::with('penghuni')->orderBy('nama_unit')->get();
        return view('tagihan.create', compact('units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_unit' => 'required|exists:unit_rumah,id_unit',
            'jenis_tagihan' => 'required',
            'jumlah' => 'required|numeric',
        ]);

        Tagihan::create([
            'id_unit' => $request->id_unit,
            'jenis_tagihan' => $request->jenis_tagihan,
            'jumlah' => $request->jumlah,
            'tanggal_tagihan' => now(),
            'status_pembayaran' => 'belum_bayar',
        ]);

        return redirect()->route('tagihan.index')->with('success', 'Tagihan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $tagihan = Tagihan::findOrFail($id);
        $units = UnitRumah::all();
        return view('tagihan.edit', compact('tagihan', 'units'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_unit' => 'required',
            'jenis_tagihan' => 'required',
            'jumlah' => 'required|numeric',
            'status_pembayaran' => 'required',
        ]);

        Tagihan::findOrFail($id)->update($request->all());

        return redirect()->route('tagihan.index')->with('success', 'Tagihan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Tagihan::findOrFail($id)->delete();

        return redirect()->route('tagihan.index')->with('success', 'Tagihan berhasil dihapus!');
    }

    public function tagihanUser()
    {
        $unit = UnitRumah::where('user_id', auth()->id())->get('id_unit');

        $tagihan = Tagihan::where('id_unit', $unit->id_unit)
            ->orderBy('id_tagihan', 'DESC')
            ->get();

        return view('tagihan.user_index', compact('tagihan'));
    }
}
