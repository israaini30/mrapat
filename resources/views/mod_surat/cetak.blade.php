@extends('layouts.app')
@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5>Detail Surat </h5>
                    <form action="/surat/{{ $data->id }}/cetak" method="post">
                        @csrf
                        @method("PUT")
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">No Surat :</label>
                            <div class="col-sm-10"><input type="text" class="form-control" 
                                    value="{{ $data->no_surat }}" readonly></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Jenis Surat :</label>
                            <div class="col-sm-10"><input type="text" class="form-control" 
                                    value="{{$data->jenissurat->jenis_surat}}" readonly></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Tanggal Surat :</label>
                            <div class="col-sm-10"><input type="text" class="form-control" 
                                    value="{{ $data->tgl_surat }}" readonly></div>
                        </div>
                     
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Perihal :</label>
                            <div class="col-sm-10"><input type="text" class="form-control" 
                                    value="{{$data->perihal}}" readonly></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Isi Surat :</label>
                            <div class="col-sm-10"><input type="text" class="form-control" 
                                    value="{{$data->isi_surat}}" readonly></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Lampiran :</label>
                            <div class="col-sm-10"><input type="text" class="form-control" 
                                    value="{{$data->lampiran}}" readonly></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Status :</label>
                            <div class="col-sm-10"><input type="text" class="form-control" 
                                    value="{{$data->status}}" readonly></div>
                        </div>
                       
                        <div class="mb-3 row">
                            <div class="col-sm-12">
                                <a href="/surat"><button type="button"
                                        class="btn btn-secondary">Kembali</button></a>
                                        <a href="/surat/{{ $data->id }}/cetak"><button class="btn btn-success btn-sm" data-bs-toggle="tooltip"
                                data-bs-placement="left" data-bs-title="Cetak Data" type="submit"><i
                                    class="fa-solid fa-print"></i></button></a>
                            </div>
                        </div>

                    </form>
                    @endsection
                </div>
            </div><!-- End News & Updates -->
        </div><!-- End Right side columns -->
    </div>
</section>