<?php

namespace App\Http\Controllers;

use App\Models\lembaga;
use Illuminate\Http\Request;

class LembagaController extends Controller
{
    public function index(){
        $data = lembaga::get();
        return view('mod_lembaga.index',['no'=>1,'tampildata'=>$data]);
    }
    public function create(){
        return view('mod_lembaga.form_tambah');
    }
    public function store( Request $request){
        $data = new lembaga;
        $data->nama_lembaga =$request -> nama_lembaga;
        $data->alamat_lbg =$request -> alamat_lbg;

        $data->save();
        return redirect('/lembaga');
    }
    public function edit($id){
        $data= lembaga::where('id',$id)->first();
        return view('mod_lembaga.form_ubah',['data'=>$data]);
    }
    public function update(Request $request,$id){
        $data = lembaga::where('id', $id)->first();
        $data->nama_lembaga = $request -> nama_lembaga;
        $data->alamat_lbg = $request -> alamat_lbg;
        $data->save();
        return redirect('/lembaga');
    }
    public function destroy($id){
        lembaga::where('id',$id)->delete();
        return redirect('/lembaga');
    }
}
