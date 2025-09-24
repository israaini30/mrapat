@extends('layouts.app')
@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"> Form Tambah data </h5>

                    <form action="/agenda" method="post">
                        @csrf
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Rapat</label>
                            <div class="col-sm-10">
                                <select name="perihal" class="form-control">
                                    @foreach ($tampilrapat as $baris)
                                    <option value="{{ $baris->id }}">{{$baris->perihal}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Topik</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="topik"></div>
                        </div>
    
                
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Waktu</label>
                            <div class="col-sm-10"><input type="time" class="form-control" name="waktu"></div>
                        </div>
                     
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Deskripsi</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="deskripsi"></div>
                        </div>
                        <div class="mb-3 row">
                            <div class="col-sm-12">
                                <a href="/agenda"><button type="button" class="btn btn-secondary">Kembali</button></a>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </div>


                    </form>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection