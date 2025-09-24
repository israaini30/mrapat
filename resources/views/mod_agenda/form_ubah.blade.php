@extends('layouts.app')
@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5>Form Ubah Data Agenda </h5>
                    <form action="/agenda/{{ $data->id }}" method="post">
                        @csrf
                        @method("PUT")
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Rapat</label>
                            <div class="col-sm-10">
                                <select name="perihal" class="form-control">
                                    <option value={{ $data->rapa_id }} selected>{{$data->rapat->perihal}}</option>
                                    @foreach ($tampilrapat as $baris)
                                    @if ($baris->id != $data->rapat_id)
                                    <option value="{{ $baris->id }}">{{$baris->perihal}}</option>
                                    @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                       
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Topik</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="topik"
                                    value="{{ $data->topik }}"></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Waktu</label>
                            <div class="col-sm-10"><input type="time" class="form-control" name="waktu"
                                    value="{{ $data->waktu }}"></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Topik</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="topik"
                                    value="{{ $data->topik }}"></div>
                        </div>
                       
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Deskripsi</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="deskripsi"
                                    value="{{ $data->deskripsi }}"></div>
                        </div>
                        <div class="mb-3 row">
                            <div class="col-sm-12">
                                <a href="/agenda"><button type="button"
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