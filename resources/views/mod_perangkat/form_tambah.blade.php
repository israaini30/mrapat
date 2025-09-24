@extends('layouts.app')
@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"> Form Tambah data </h5>

                    <form action="/perangkat" method="post">
                        @csrf
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Nama Perangkat</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="nama"></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Jabatan</label>
                            <div class="col-sm-10">
                                <select name="nama_jabatan" class="form-control">
                                    @foreach ($tampiljabatan as $baris)
                                    <option value="{{ $baris->id }}">{{$baris->nama_jabatan}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Tanggal Lahir</label>
                            <div class="col-sm-10"><input type="date" class="form-control" name="tgl_lahir"></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Alamat</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="alamat"></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Email</label>
                            <div class="col-sm-10"><input type="email" class="form-control" name="email"></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">HP</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="hp"></div>
                        </div>
                        <div class="mb-3 row">
                            <div class="col-sm-12">
                                <a href="/perangkat"><button type="button"
                                        class="btn btn-secondary">Kembali</button></a>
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