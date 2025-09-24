@extends('layouts.app')
@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5>Form Ubah Data Perangkat </h5>
                    <form action="/perangkat/{{ $data->id }}" method="post">
                        @csrf
                        @method("PUT")
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Nama</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="nama"
                                    value="{{ $data->nama }}"></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Jabatan</label>
                            <div class="col-sm-10">
                                <select name="nama_jabatan" class="form-control">
                                    <option value={{ $data->jabatan_id }} selected>{{$data->jabatan->nama_jabatan}}</option>
                                    @foreach ($tampiljabatan as $baris)
                                    @if ($baris->id != $data->jabatan_id)
                                    <option value="{{ $baris->id }}">{{$baris->nama_jabatan}}</option>
                                    @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Tanggal Lahir</label>
                            <div class="col-sm-10"><input type="date" class="form-control" name="tgl_lahir"
                                    value="{{ $data->tgl_lahir }}"></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Alamat</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="alamat"
                                    value="{{ $data->alamat }}"></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Email</label>
                            <div class="col-sm-10"><input type="email" class="form-control" name="email"
                                    value="{{ $data->email }}"></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Hp</label>
                            <div class="col-sm-10"><input type="number" class="form-control" name="hp"
                                    value="{{ $data->hp }}"></div>
                        </div>
                        <div class="mb-3 row">
                            <div class="col-sm-12">
                                <a href="/perangkat"><button type="button"
                                        class="btn btn-secondary">Kembali</button></a>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </div>

                    </form>
                    @endsection
                </div>
            </div><!-- End News & Updates -->
        </div><!-- End Right side columns -->
    </div>
</section>