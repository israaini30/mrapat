<?php

namespace App\Http\Controllers;

use App\Models\lembaga;
use App\Models\peserta;
use App\Models\rapat;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    public function index()
    {
        $data = Peserta::with('user')->get(); // Memanggil relasi user jika diperlukan
        return view('mod_peserta.index', ['no' => 1, 'tampildata' => $data]);
    }

    public function create()
    {
        $data_lembaga = Lembaga::get();
        return view('mod_peserta.form_tambah', ['tampillembaga' => $data_lembaga]);
    }

    public function store(Request $request)
    {
        // Membuat user baru
        $user = User::create([
            'email' => $request->email,
            'name' => $request->nama_peserta,
            'role_id' => 4, // ID role untuk peserta (pastikan sesuai dengan tabel roles)
            'password' => Hash::make($request->email), // Sesuaikan dengan password default
        ]);

        // Menyimpan data peserta
        $data = new Peserta;
        $data->nama_peserta = $request->nama_peserta;
        $data->jabatan = $request->jabatan;
        $data->lembaga_id = $request->nama_lembaga;
        $data->email = $request->email;
        $data->wa = $request->wa;
        $data->jekel = $request->jekel;
        $data->user_id = $user->id; // Hubungkan peserta ke user baru yang dibuat
        $data->save();

        return redirect('/peserta');
    }

    public function edit($id)
    {
        $data_lembaga = Lembaga::get();
        $data = Peserta::where('id', $id)->first();
        return view('mod_peserta.form_ubah', ['data' => $data, 'tampillembaga' => $data_lembaga]);
    }

    public function update(Request $request, $id)
    {
        $data = Peserta::where('id', $id)->first();

        // Update data user terkait peserta jika ada perubahan email atau nama
        $user = User::find($data->user_id);
        if ($user) {
            $user->name = $request->nama_peserta;
            $user->email = $request->email;
            $user->save();
        }

        // Update data peserta
        $data->nama_peserta = $request->nama_peserta;
        $data->jabatan = $request->jabatan;
        $data->lembaga_id = $request->nama_lembaga;
        $data->email = $request->email;
        $data->wa = $request->wa;
        $data->jekel = $request->jekel;
        $data->save();

        return redirect('/peserta');
    }

    public function destroy($id)
    {
        $peserta = Peserta::where('id', $id)->first();

        if ($peserta) {
            // Hapus data user terkait jika ada
            if ($peserta->user_id) {
                User::where('id', $peserta->user_id)->delete();
            }

            // Hapus data peserta
            $peserta->delete();
        }

        return redirect('/peserta');
    }
    // public function destroy($id)
    // {
    //     $peserta = Peserta::find($id);

    //     if ($peserta) {
    //         $peserta->delete(); // Ini otomatis menghapus user terkait karena cascade
    //     }

    //     return redirect('/peserta')->with('success', 'Data peserta dan user terkait berhasil dihapus.');
    // }
}
