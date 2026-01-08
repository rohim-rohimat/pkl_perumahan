<?php
namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $laporans = Laporan::with('user')->orderBy('id_laporan', 'DESC')->get();
        return view('laporan.index', compact('laporans'));
    }

    public function create()
    {
        return view('laporan.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:150',
            'isi' => 'required|string',
        ]);

        Laporan::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'dibuat_oleh' => auth()->id(), // otomatis admin yang login
        ]);

        return redirect()->route('laporan.index')
                        ->with('success', 'Laporan berhasil ditambahkan');
    }

    public function edit($id_laporan)
    {
        $laporan = Laporan::findOrFail($id_laporan);
        $users   = User::orderBy('name','ASC')->get();
        return view('laporan.edit', compact('laporan', 'users'));
    }

    public function update(Request $request, $id_laporan)
    {
        $request->validate([
            'judul' => 'required|string|max:150',
            'isi' => 'required|string',
            'dibuat_oleh' => 'required|exists:users,id',
        ]);

        Laporan::findOrFail($id_laporan)->update($request->all());

        return redirect()->route('laporan.index')
                         ->with('success', 'Laporan berhasil diperbarui');
    }

    public function destroy($id_laporan)
    {
        Laporan::findOrFail($id_laporan)->delete();

        return redirect()->route('laporan.index')
                         ->with('success', 'Laporan berhasil dihapus');
    }
}
