<?php

namespace App\Http\Controllers;
use App\Models\perangkat;
use App\Models\jabatan;



use Illuminate\Http\Request;

class PerangkatController extends Controller
{
    public function index(){
        $data = perangkat::get();
        return view('mod_perangkat.index',['no'=>1,'tampildata'=>$data]);
    }
    public function create(){
        $data_jabatan = jabatan::get();
        return view('mod_perangkat.form_tambah',['tampiljabatan'=>$data_jabatan]);
    }
    public function store(Request $request){
        $data = new perangkat;
        $data->nama= $request->nama;
        $data->jabatan_id= $request->nama_jabatan;
        $data->tgl_lahir= $request->tgl_lahir;
        $data->alamat= $request->alamat;
        $data->email= $request->email;
        $data->hp= $request->hp;
        $data->save();
        return redirect('perangkat');
    }
    public function edit($id){
        $data_jabatan=jabatan::get();
        $data = perangkat::where('id',$id)->first();
        return view('mod_perangkat.form_ubah',['data'=>$data, 'tampiljabatan'=>$data_jabatan]);
    }
    public function update(Request $request, $id){
        $data = perangkat::where('id',$id)->first();
        $data->nama= $request->nama;
        $data->jabatan_id= $request->nama_jabatan;
        $data->tgl_lahir= $request->tgl_lahir;
        $data->alamat= $request->alamat;
        $data->email= $request->email;
        $data->hp= $request->hp;
        $data->save();
        return redirect('/perangkat');

    }
    
}
