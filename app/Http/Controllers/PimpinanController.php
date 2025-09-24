<?php

namespace App\Http\Controllers;

use App\Models\pimpinan;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;

class PimpinanController extends Controller
{
    public function index()
    {
        $data = Pimpinan::with('user')->get();  // Mengambil data pimpinan beserta data user-nya
        return view('mod_pimpinan.index', ['no' => 1, 'tampildata' => $data]);
    }

    public function create()
    {
        return view('mod_pimpinan.form_tambah');
    }

    public function store(Request $request)
    {
        // Membuat data user terlebih dahulu
        $password = Hash::make($request->username);
        $user = new User;
        $user->email = $request->username;
        $user->name = $request->nama_pimpinan;
        $user->role_id = 2;  // Role ID untuk pimpinan
        $user->password = $password;
        $user->save();

        // Membuat data pimpinan dan menghubungkannya dengan user yang baru saja dibuat
        $pimpinan = new pimpinan;
        $pimpinan->nama_pimpinan = $request->nama_pimpinan;
        $pimpinan->username = $request->username;
        $pimpinan->jabatan = $request->jabatan;
        $pimpinan->jekel = $request->jekel;
        $pimpinan->hp = $request->hp;
        $pimpinan->user_id = $user->id;  // Menyimpan ID user yang baru dibuat
        $pimpinan->save();

        return redirect('/pimpinan');
    }

    public function edit($id)
    {
        $data = Pimpinan::where('id', $id)->first();
        return view('mod_pimpinan.form_ubah', ['data' => $data]);
    }

    public function update(Request $request, $id)
    {
        $pimpinan = Pimpinan::where('id', $id)->first();

        // Update data user terkait
        $user = User::where('id', $pimpinan->user_id)->first();
        $user->email = $request->username;
        $user->name = $request->nama_pimpinan;
        $user->password = Hash::make($request->password);  // Jika password diubah
        $user->save();

        // Update data pimpinan
        $pimpinan->nama_pimpinan = $request->nama_pimpinan;
        $pimpinan->username = $request->username;
        $pimpinan->jabatan = $request->jabatan;
        $pimpinan->jekel = $request->jekel;
        $pimpinan->hp = $request->hp;
        $pimpinan->save();

        return redirect('/pimpinan');
    }

    public function destroy($id)
    {
        $pimpinan = Pimpinan::with('user')->find($id);

        if (!$pimpinan) {
            return redirect('/pimpinan')->with('error', 'Data pimpinan tidak ditemukan.');
        }

        // Hapus user terkait melalui relasi
        $pimpinan->user?->delete();

        // Hapus data pimpinan
        $pimpinan->delete();

        return redirect('/pimpinan')->with('success', 'Data pimpinan berhasil dihapus.');
    }
}