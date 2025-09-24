@extends('layouts.app')
@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5>Detail Surat </h5>
          
                        <div class="mb-3 row">
                            <label class="col-sm-2">No Surat :</label>
                            <div class="col-sm-10">{{ $data->no_surat }}</div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 ">Jenis Surat :</label>
                            <div class="col-sm-10">{{$data->jenissurat->jenis_surat}}</div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2">Tanggal Surat :</label>
                            <div class="col-sm-10">{{ $data->tgl_surat }}</div>
                        </div>
                        
                        <div class="mb-3 row">
                            <label class="col-sm-2 ">Perihal :</label>
                            <div class="col-sm-10">{{$data->perihal}}</div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2">Isi Surat :</label>
                            <div class="col-sm-10">{{$data->isi_surat}}</div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2">Lampiran :</label>
                            <div class="col-sm-10">{{$data->lampiran}}</div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2">Status :</label>
                            <div class="col-sm-10">{{$data->status}}</div>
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

                    @endsection
                </div>
            </div><!-- End News & Updates -->
        </div><!-- End Right side columns -->
    </div>
</section>