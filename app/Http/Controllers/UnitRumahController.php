<?php

namespace App\Http\Controllers;

use App\Models\UnitRumah;
use App\Models\User;
use Illuminate\Http\Request;

class UnitRumahController extends Controller
{
    public function index()
    {
        $unitRumah = UnitRumah::with('penghuni')
                        ->orderBy('id_unit', 'DESC')
                        ->get();

        return view('unit_rumah.index', compact('unitRumah'));
    }

    public function create()
    {
        $users = User::orderBy('name', 'ASC')->get();
        return view('unit_rumah.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_unit' => 'required',
            'blok'      => 'required|integer',
            'no_rumah'  => 'required|integer',
            'status'    => 'required|in:Terisi,Kosong',
            'user_id'   => 'nullable|exists:users,id',
        ]);

        // Cek unit duplikat: blok & no_rumah sama, dan nama_unit sama
        $existing = UnitRumah::where('blok', $request->blok)
                ->where('no_rumah', $request->no_rumah)
                ->where('nama_unit', $request->nama_unit) // tambahkan ini
                ->first();

        if ($existing) {
            return back()->with('error', 'Unit rumah sudah ada!');
        }

        UnitRumah::create([
            'nama_unit' => $request->nama_unit,
            'blok'      => $request->blok,
            'no_rumah'  => $request->no_rumah,
            'user_id'   => $request->status === 'Terisi' ? $request->user_id : null,
            'status'    => $request->status,
        ]);

        return redirect()->route('unit_rumah.index')->with('success', 'Unit rumah berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $unit = UnitRumah::findOrFail($id);
        $users = User::orderBy('name', 'ASC')->get();

        return view('unit_rumah.edit', compact('unit', 'users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_unit' => 'required',
            'blok'      => 'required|integer',
            'no_rumah'  => 'required|integer',
            'status'    => 'required|in:Terisi,Kosong',
            'user_id'   => 'nullable|exists:users,id',
        ]);

        if ($request->status === 'Terisi' && !$request->user_id) {
            return back()->with('error', 'Pilih penghuni karena status adalah Terisi!');
        }

        $unit = UnitRumah::findOrFail($id);

        // Cek duplikasi kecuali diri sendiri
        $duplicate = UnitRumah::where('blok', $request->blok)
                    ->where('no_rumah', $request->no_rumah)
                    ->where('id_unit', '!=', $id)
                    ->first();

        if ($duplicate) {
            return back()->with('error', 'Unit rumah dengan blok & nomor rumah ini sudah ada!');
        }

        $unit->update([
            'nama_unit' => $request->nama_unit,
            'blok'      => $request->blok,
            'no_rumah'  => $request->no_rumah,
            'user_id'   => $request->status === 'Terisi' ? $request->user_id : null,
            'status'    => $request->status,
        ]);

        return redirect()->route('unit_rumah.index')->with('success', 'Unit rumah berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $unit = UnitRumah::findOrFail($id);

        $unit->delete();

        return redirect()->route('unit_rumah.index')->with('success', 'Unit rumah berhasil dihapus.');
    }
}
