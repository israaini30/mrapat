<?php

namespace App\Http\Controllers;

use App\Models\jenissurat;
use Illuminate\Http\Request;

class JenissuratController extends Controller
{
    public function index(){
        $data = jenissurat::get();
        return view('mod_jenissurat.index',['no'=>1,'tampildata'=>$data]);
    }
    public function create(){
        return view('mod_jenissurat.form_tambah');
    }
    public function store( Request $request){
        $data = new jenissurat;
        $data->jenis_surat =$request -> jenis_surat;
        $data->save();
        return redirect('/jenissurat');
    }
    public function edit($id){
        $data= jenissurat::where('id',$id)->first();
        return view('mod_jenissurat.form_ubah',['data'=>$data]);
    }
    public function update(Request $request,$id){
        $data = jenissurat::where('id', $id)->first();
        $data->jenis_surat = $request -> jenis_surat;
        $data->save();
        return redirect('/jenissurat');
    }
    public function destroy($id){
        jenissurat::where('id',$id)->delete();
        return redirect('/jenissurat');
    }
}
