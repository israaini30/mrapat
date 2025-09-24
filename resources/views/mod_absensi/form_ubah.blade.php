@extends('layouts.app')
@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Form Edit Absensi</h5>
                    
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('absensi.update', $absensi->id) }}" method="POST">
                        @csrf
                        @method('PATCH') <!-- Method PATCH untuk update -->

                        <div class="form-group">
                            <label for="perihal">Pilih Rapat yang Sedang Berlangsung</label>
                            <select name="perihal" class="form-control" disabled>
                                @foreach ($tampilrapat as $rapat)
                                    <option value="{{ $rapat->id }}" 
                                        {{ $rapat->id == $absensi->rapat_id ? 'selected' : '' }}>
                                        {{ $rapat->perihal }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="perihal" value="{{ $absensi->rapat_id }}">
                        </div>

                        <div class="form-group">
                            <label for="nama_peserta">Pilih Peserta</label>
                            <select name="nama_peserta" class="form-control" disabled>
                                @foreach ($tampilpeserta as $peserta)
                                    <option value="{{ $peserta->id }}" 
                                        {{ $peserta->id == $absensi->peserta_id ? 'selected' : '' }}>
                                        {{ $peserta->nama_peserta }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="nama_peserta" value="{{ $absensi->peserta_id }}">
                        </div>

                        <div class="form-group">
                            <label for="kehadiran">Status Kehadiran</label><br>
                            <label>
                                <input type="radio" name="kehadiran" value="hadir" 
                                    {{ $absensi->kehadiran == 'hadir' ? 'checked' : '' }}> Hadir
                            </label><br>
                            <label>
                                <input type="radio" name="kehadiran" value="tidak hadir" 
                                    {{ $absensi->kehadiran == 'tidak hadir' ? 'checked' : '' }}> Tidak Hadir
                            </label><br>
                            <label>
                                <input type="radio" name="kehadiran" value="izin" 
                                    {{ $absensi->kehadiran == 'izin' ? 'checked' : '' }}> Izin
                            </label><br>
                            <label>
                                <input type="radio" name="kehadiran" value="sakit" 
                                    {{ $absensi->kehadiran == 'sakit' ? 'checked' : '' }}> Sakit
                            </label>
                        </div>

                        <input type="hidden" name="waktu" value="{{ $absensi->waktu }}">

                        <div class="mb-3 row">
                            <div class="col-sm-12">
                                <a href="/absensi"><button type="button" class="btn btn-secondary">Kembali</button></a>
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
