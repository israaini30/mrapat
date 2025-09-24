<?php

namespace App\Http\Controllers;

use App\Models\jabatan;
use Illuminate\Http\Request;
use PDF;

class JabatanController extends Controller
{
    public function index(){
        $data = jabatan::get();
        return view('mod_jabatan.index',['no'=>1,'tampildata'=>$data]);
    }
    public function create(){
        return view('mod_jabatan.form_tambah');
    }
    public function store( Request $request){
        $data = new jabatan;
        $data->nama_jabatan =$request -> nama_jabatan;
        $data->save();
        return redirect('/jabatan');
    }
    public function edit($id){
        $data= jabatan::where('id',$id)->first();
        return view('mod_jabatan.form_ubah',['data'=>$data]);
    }
    public function update(Request $request,$id){
        $data = jabatan::where('id', $id)->first();
        $data->nama_jabatan = $request -> nama_jabatan;
        $data->save();
        return redirect('/jabatan');
    }
    public function destroy($id){
        jabatan::where('id',$id)->delete();
        return redirect('/jabatan');
    }
    // public function cetak(){
    //     $data = jabatan::get();
    //     $pdf = PDF::loadView('mod_jabatan.cetak',['no'=>1,'tampildata'=>$data]);
    //     return $pdf->stream();
    // }
}
