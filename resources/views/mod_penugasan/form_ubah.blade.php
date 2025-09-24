@extends('layouts.app')

@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5>Form Ubah Data Penugasan</h5>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="/penugasan/{{ $data->id }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method("PUT")

                        <!-- Dropdown Rapat -->
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Rapat</label>
                            <div class="col-sm-10">
                                <select name="rapat_id" class="form-control">
                                    <option value="{{ $data->rapat_id }}" selected>{{ $data->rapat->perihal }}</option>
                                    @foreach ($tampilrapat as $rapat)
                                        @if ($rapat->id != $data->rapat_id)
                                            <option value="{{ $rapat->id }}">{{ $rapat->perihal }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Dropdown Peserta -->
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Peserta</label>
                            <div class="col-sm-10">
                                <select name="peserta_id" class="form-control">
                                    <option value="{{ $data->peserta_id }}" selected>{{ $data->peserta->nama_peserta }}</option>
                                    @foreach ($tampilpeserta as $peserta)
                                        @if ($peserta->id != $data->peserta_id)
                                            <option value="{{ $peserta->id }}">{{ $peserta->nama_peserta }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Input Tugas -->
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Tugas</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="tugas" value="{{ $data->tugas }}">
                            </div>
                        </div>

                        <!-- Input Tenggat Waktu -->
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Tenggat Waktu</label>
                            <div class="col-sm-10">
                                <input type="date" class="form-control" name="tenggat_waktu" value="{{ $data->tenggat_waktu }}">
                            </div>
                        </div>

                        <!-- Input Status -->
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Status</label>
                            <div class="col-sm-10">
                                <select name="status" class="form-control">
                                    <option value="proses" {{ $data->status == 'proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="selesai" {{ $data->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>
                        </div>

                        <!-- Input File -->
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">File (Opsional)</label>
                            <div class="col-sm-10">
                                <input type="file" class="form-control" name="file">
                                @if ($data->file)
                                    <p class="mt-2">File saat ini: <a href="{{ Storage::url($data->file) }}" target="_blank">Lihat file</a></p>
                                @endif
                            </div>
                        </div>

                        <!-- Tombol -->
                        <div class="mb-3 row">
                            <div class="col-sm-12">
                                <a href="/penugasan" class="btn btn-secondary">Kembali</a>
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
