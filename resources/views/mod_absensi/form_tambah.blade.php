@extends('layouts.app')
@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Form Absensi</h5>

                    {{-- Tampilkan daftar rapat yang sedang berlangsung --}}
                    @foreach($rapat_dengan_absensi as $rapat_info)
                        <div class="mb-4">
                            <h6>{{ $rapat_info['rapat']->perihal }}</h6>
                            @if ($rapat_info['absensi_lengkap'])
                                <div class="alert alert-info">
                                    Semua peserta telah mengisi absensi untuk rapat ini.
                                </div>
                            @else
                                <div class="alert alert-warning">
                                    Belum semua peserta mengisi absensi untuk rapat ini.
                                </div>

                                {{-- Form absensi hanya ditampilkan untuk peserta yang belum absen --}}
                                <form action="/absensi" method="post">
                                    @csrf
                                    <input type="hidden" name="perihal" value="{{ $rapat_info['rapat']->id }}">

                                    <div class="form-group">
                                        <label for="nama_peserta">Pilih Peserta</label>
                                        <select name="nama_peserta" class="form-control" required>
                                            @foreach($rapat_info['peserta_belum_absen'] as $peserta)
                                                <option value="{{ $peserta->id }}">{{ $peserta->nama_peserta }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="kehadiran">Status Kehadiran</label><br>
                                        <label>
                                            <input type="radio" name="kehadiran" value="hadir" required> Hadir
                                        </label><br>
                                        <label>
                                            <input type="radio" name="kehadiran" value="tidak hadir"> Tidak Hadir
                                        </label><br>
                                        <label>
                                            <input type="radio" name="kehadiran" value="izin"> Izin
                                        </label><br>
                                        <label>
                                            <input type="radio" name="kehadiran" value="sakit"> Sakit
                                        </label>
                                    </div>
                                    <input type="hidden" name="waktu" value="{{ now() }}">

                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection