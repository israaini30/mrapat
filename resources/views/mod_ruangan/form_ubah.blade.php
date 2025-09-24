@extends('layouts.app')
@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5>Form Ubah Data</h5>
                    <form action="/ruangan/{{ $data->id }}" method="post">
                        @csrf
                        @method("PUT")

                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Nama Ruangan</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="nama_ruangan" value="{{ $data->nama_ruangan }}"></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Kapasitas</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="kapasitas" value="{{ $data->kapasitas }}"></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Lokasi Ruangan</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="lokasi_ruangan" value="{{ $data->lokasi_ruangan }}"></div>
                        </div>
                        
                        <div class="mb-3 row">
                            <div class="col-sm-12">
                                <a href="/kapasitas"><button type="button" class="btn btn-secondary">Kembali</button></a>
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