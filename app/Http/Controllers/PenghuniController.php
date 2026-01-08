<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PenghuniController extends Controller
{
    public function index()
    {
        $penghuni = User::all();
        return view('penghuni.index', compact('penghuni'));
    }

    public function create()
    {
        return view('penghuni.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required',
            'email'  => 'required|email|unique:users,email',
            'no_hp'  => 'required',
            'alamat' => 'required',
            'role'   => 'required' 
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'role'    => $request->role,  
            'password' => bcrypt($request->password),

        ]);

        return redirect()->route('penghuni.index')->with('success', 'Data penghuni berhasil ditambahkan');
    }

    public function edit($id)
    {
        $penghuni = User::findOrFail($id);
        return view('penghuni.edit', compact('penghuni'));
    }

    public function update(Request $request, $id)
    {
        $penghuni = User::findOrFail($id);

        $request->validate([
            'name'   => 'required',
            'email'  => 'required|email|unique:users,email,' . $id,
            'no_hp'  => 'required',
            'alamat' => 'required',
        ]);

        $penghuni->update($request->only('name', 'email', 'no_hp', 'alamat'));

        return redirect()->route('penghuni.index')->with('success', 'Data penghuni berhasil diupdate');
    }

    public function destroy($id)
    {
        User::destroy($id);
        return redirect()->route('penghuni.index')->with('success', 'Data penghuni berhasil dihapus');
    }
}
