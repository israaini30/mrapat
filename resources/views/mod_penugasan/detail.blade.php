@extends('layouts.app')
@section('konten')
<div class="pagetitle">
    <h1>Detail Penugasan</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Beranda</a></li>
            <li class="breadcrumb-item"><a href="/penugasan">Penugasan</a></li>
            <li class="breadcrumb-item active">Detail Penugasan</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h2>Detail Penugasan</h2>
                    <table class="table table-bordered">
                        <tr>
                            <th>Rapat</th>
                            <td>{{ $penugasan->rapat->perihal }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Rapat</th>
                            <td>{{ $penugasan->rapat->tgl_rapat }}</td>
                        </tr>
                        <tr>
                            <th>Peserta</th>
                            <td>{{ $penugasan->peserta->nama_peserta }}</td>
                        </tr>
                        <tr>
                            <th>Tugas</th>
                            <td>{{ $penugasan->tugas }}</td>
                        </tr>
                        <tr>
                            <th>Tenggat Waktu</th>
                            <td>{{ $penugasan->tenggat_waktu }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>{{ $penugasan->status }}</td>
                        </tr>
                        <tr>
                            <th>File</th>
                            <td>{{ $penugasan->file }}</td>
                        </tr>
                    </table>
                    <a href="/penugasan" class="btn btn-secondary">Kembali</a>
                </div>
            </div><!-- End Card -->
        </div>
    </div>
</section>
@endsection
