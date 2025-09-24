@extends('layouts.app')
@section('konten')
<div class="pagetitle">
    <h1>Rapat</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Beranda</a></li>
            <li class="breadcrumb-item active">Rapat</li>
        </ol>
    </nav>
</div><!-- End Page Title -->
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h2>Daftar Rapat <a href="/rapat/create"><button class="btn btn-primary btn-sm"
                                data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Tambah Data"
                                type="submit"><i class="fa-solid fa-square-plus"></i></button></a>
                        <a href="/rapat/cetak"><button class="btn btn-success btn-sm" data-bs-toggle="tooltip"
                                data-bs-placement="left" data-bs-title="Cetak Data" type="submit"><i
                                    class="fa-solid fa-print"></i></button></a>

                    </h2>
                    <table class="table table-bordered table-striped table-hover" id="table_id" class="display">
                        <thead>
                            <tr>

                                <td> No </td>
                                <td> Perihal</td>
                                <td> Tanggal</td>
                                <td> Jam Mulai</td>
                                <td> Jam Selesai</td>
                                <td> Ruangan </td>
                                <td> Pimpinan </td>
                                <td> Surat </td>
                                <td> Peserta </td>
                                <td> Status </td>
                                <td> Dokumentasi </td>

                                <td> Edit </td>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($tampildata as $baris)
                                <tr>
                                    <td>{{$no++}}</td>
                                    <td>{{$baris->perihal}}</td>
                                    <td>{{\Carbon\Carbon::parse($baris->tgl_rapat)->isoFormat('dddd, D MMMM Y')}}</td>
                                    <td>{{$baris->jam_mulai}}</td>
                                    <td>{{$baris->jam_selesai}}</td>
                                    <td>{{$baris->ruangan->nama_ruangan}}</td>
                                    <td>{{$baris->pimpinan->nama_pimpinan}}</td>
                                    <td>{{$baris->surat->no_surat}}</td>
                                    <td>
                                        <ul>
                                            @foreach($baris->peserta as $peserta)
                                                <li>{{ $peserta->nama_peserta }} - {{ $peserta->jabatan }}</li>
                                            @endforeach
                                        </ul>
                                    </td>

                                    <td>{{$baris->status}}</td>
                                    <td><img src="{{ asset("storage/dokumentasi/$baris->dokumentasi") }}"
                                            class="img-thumnail" width="30%">
                                    </td>

                                    <td>
                                        <a href="/rapat/{{ $baris->id }}/edit" class="btn btn-warning btn-sm"
                                            data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Edit Data"><i
                                                class="fa-solid fa-pen-to-square"></i></a>
                                        <form action="/rapat/{{ $baris->id }}" method="post" style="display:inline-block;">
                                            @csrf
                                            @method("DELETE")
                                            <button class="btn btn-danger btn-sm" data-bs-toggle="tooltip"
                                                data-bs-placement="left" data-bs-title="Hapus Data"
                                                onclick="return confirm('apakkah yakin ingin menghapus data?')"><i
                                                    class="fa-solid fa-trash"></i></button>

                                            <a href="{{ route('rapat.kirimUndangan', $baris->id) }}"
                                                class="btn btn-primary btn-sm" data-bs-toggle="tooltip"
                                                data-bs-placement="left"
                                                onclick="return confirm('Apakah Anda yakin ingin mengirim undangan rapat ini?')">
                                                <i class="fa-solid fa-paper-plane"></i>
                                            </a>
                                            <a href="{{ route('rapat.detail', $baris->id) }}" class="btn btn-info btn-sm"
                                                data-bs-toggle="tooltip" data-bs-placement="left"
                                                data-bs-title="Detail Data">
                                                <i class="fa-solid fa-info-circle"></i>
                                            </a>
                                            <!-- <a href="{{ route('rapat.cetakSurat', $baris->id) }}"
                                                    class="btn btn-success btn-sm" data-bs-toggle="tooltip"
                                                    data-bs-placement="left" data-bs-title="Cetak Surat">
                                                    <i class="fa-solid fa-print"></i>
                                                </a> -->
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div><!-- End News & Updates -->
        </div><!-- End Right side columns -->
    </div>
</section>
@endsection