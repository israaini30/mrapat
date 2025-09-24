@extends('layouts.app')
@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5>Form Ubah Data Peserta </h5>
                    <form action="/peserta/{{ $data->id }}" method="post">
                        @csrf
                        @method("PUT")
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Nama Peserta</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="nama_peserta"
                                    value="{{ $data->nama_peserta }}"></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Jabatan</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="jabatan"
                                    value="{{ $data->jabatan }}"></div>
                        </div>
        
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Lembaga</label>
                            <div class="col-sm-10">
                                <select name="nama_lembaga" class="form-control">
                                    <option value={{ $data->lembaga_id }} selected>{{$data->lembaga->nama_lembaga}}</option>
                                    @foreach ($tampillembaga as $baris)
                                    @if ($baris->id != $data->lembaga_id)
                                    <option value="{{ $baris->id }}">{{$baris->nama_lembaga}}</option>
                                    @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                     
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Email</label>
                            <div class="col-sm-10"><input type="email" class="form-control" name="email"
                                    value="{{ $data->email }}"></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Whatsapp</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="wa"
                                    value="{{ $data->wa }}"></div>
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
                            <div class="col-sm-12">
                                <a href="/peserta"><button type="button"
                                        class="btn btn-secondary">Kembali</button></a>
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