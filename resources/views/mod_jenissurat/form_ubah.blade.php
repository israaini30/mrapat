@extends('layouts.app')
@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5>Form Ubah Data</h5>
                    <form action="/jenissurat/{{ $data->id }}" method="post">
                        @csrf
                        @method("PUT")
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Jenis Surat</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="jenis_surat" value="{{ $data->jenis_surat }}"></div>
                        </div>
                        <div class="mb-3 row">
                            <div class="col-sm-12">
                                <a href="/jenissurat"><button type="button" class="btn btn-secondary">Kembali</button></a>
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