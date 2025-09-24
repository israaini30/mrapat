@extends('layouts.app')
@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5>Form Ubah Data</h5>
                    <form action="/pimpinan/{{ $data->id }}" method="post">
                        @csrf
                        @method("PUT")

                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Nama Pimpinan</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="nama_pimpinan"
                                    value="{{ $data->nama_pimpinan }}"></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Username</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="username"
                                    value="{{ $data->username }}"></div>
                        </div>
                       
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Jabatan</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="jabatan"
                                    value="{{ $data->jabatan }}"></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Jenis Kelamin</label>
                            <div class="col-sm-10">
                                <select class="form-control" name="jekel">
                                    <option value="Laki-laki" {{ $data->jekel == 'Laki-laki' ? 'selected' : '' }}>
                                        Laki-laki</option>
                                    <option value="Perempuan" {{ $data->jekel == 'Perempuan' ? 'selected' : '' }}>
                                        Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">HP</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="hp"
                                    value="{{ $data->hp }}"></div>
                        </div>
                        <div class="mb-3 row">
                            <div class="col-sm-12">
                                <a href="/pimpinan"><button type="button" class="btn btn-secondary">Kembali</button></a>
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