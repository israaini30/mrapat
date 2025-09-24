@extends('layouts.app')

@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5>Form Ubah Data Surat</h5>
                    <form action="/surat/{{ $data->id }}" method="post">
                        @csrf
                        @method("PUT")
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">No Surat</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="no_surat" value="{{ $data->no_surat }}" readonly>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Jenis Surat</label>
                            <div class="col-sm-10">
                                <select name="jenis_surat" class="form-control">
                                    <option value="{{ $data->jenissurat_id }}" selected>{{ $data->jenissurat->jenis_surat }}</option>
                                    @foreach ($tampiljenissurat as $baris)
                                        @if ($baris->id != $data->jenissurat_id)
                                            <option value="{{ $baris->id }}">{{ $baris->jenis_surat }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Tanggal Surat</label>
                            <div class="col-sm-10">
                                <input type="date" class="form-control" name="tgl_surat" value="{{ $data->tgl_surat }}">
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Kepada</label>
                            <div class="col-sm-10">
                                <!-- Dropdown untuk Lembaga dengan multiple selection -->
                                <select name="nama_lembaga[]" class="form-control" multiple>
                                    @foreach ($tampillembaga as $lembaga)
                                        <option value="{{ $lembaga->id }}" 
                                            {{ in_array($lembaga->id, $data->lembagas->pluck('id')->toArray()) ? 'selected' : '' }}>
                                            {{ $lembaga->nama_lembaga }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Perihal</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="perihal" value="{{ $data->perihal }}">
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label for="isi" class="col-sm-2 col-form-label">Isi Surat</label>
                            <div class="col-sm-10">
                                <textarea id="isi" class="form-control" name="isi_surat">{{ $data->isi_surat }}</textarea>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Lampiran</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="lampiran" value="{{ $data->lampiran }}">
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Status</label>
                            <div class="col-sm-10">
                                <select name="status" class="form-control">
                                    <option value="proses" {{ $data->status == 'proses' ? 'selected' : '' }}>proses</option>
                                    <option value="selesai" {{ $data->status == 'selesai' ? 'selected' : '' }}>selesai</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <div class="col-sm-12">
                                <a href="/surat"><button type="button" class="btn btn-secondary">Kembali</button></a>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div><!-- End News & Updates -->
        </div><!-- End Right side columns -->
    </div>
</section>
@endsection
