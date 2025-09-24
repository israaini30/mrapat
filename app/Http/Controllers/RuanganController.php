<?php

namespace App\Http\Controllers;

use App\Models\ruangan;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function index(){
        $data = ruangan::get();
        return view('mod_ruangan.index',['no'=>1,'tampildata'=>$data]);
    }
    public function create(){
        return view('mod_ruangan.form_tambah');
    }
    public function store( Request $request){
        $data = new ruangan;
        $data->nama_ruangan =$request -> nama_ruangan;
        $data->kapasitas =$request -> kapasitas;
        $data->lokasi_ruangan =$request -> lokasi_ruangan;

        $data->save();
        return redirect('/ruangan');
     }
    public function edit($id){
        $data= ruangan::where('id',$id)->first();
        return view('mod_ruangan.form_ubah',['data'=>$data]);
    }
    public function update(Request $request,$id){
        $data = ruangan::where('id', $id)->first();
        $data->nama_ruangan =$request ->nama_ruangan;
        $data->kapasitas =$request -> kapasitas;
        $data->lokasi_ruangan =$request -> lokasi_ruangan;

        $data->save();
        return redirect('/ruangan');
    }
    public function destroy($id){
        ruangan::where('id',$id)->delete();
        return redirect('/ruangan');
    }
}
