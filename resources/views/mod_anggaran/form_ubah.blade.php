@extends('layouts.app')

@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Form Ubah Anggaran</h5>

                    {{-- Notifikasi jika ada pesan sukses --}}
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Form Ubah Anggaran --}}
                    <form action="{{ route('anggaran.update', $anggaran->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="rapat_id" class="form-label">Rapat</label>
                            <select name="rapat_id" id="rapat_id" class="form-control" readonly>
                                <option value="{{ $anggaran->rapat->id }}">{{ $anggaran->rapat->perihal }}</option>
                            </select>
                        </div>

                        {{-- Rincian Anggaran --}}
                        <div id="rincian_anggaran_wrapper">
                            @foreach($anggaran->rincianAnggaran as $rincian)
                                <div class="rincian_anggaran_row mb-3">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label for="jenis_anggaran" class="form-label">Jenis Anggaran</label>
                                            <input type="text" name="jenis_anggaran[]" class="form-control" value="{{ $rincian->jenis_anggaran }}" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="jumlah_unit" class="form-label">Jumlah Unit</label>
                                            <input type="number" name="jumlah_unit[]" class="form-control jumlah_unit" value="{{ $rincian->jumlah_unit }}" min="1" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="harga_satuan" class="form-label">Harga Satuan</label>
                                            <input type="number" name="harga_satuan[]" class="form-control harga_satuan" value="{{ $rincian->harga_satuan }}" min="1" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="total_harga" class="form-label">Total Harga</label>
                                            <input type="text" name="total_harga[]" class="form-control total_harga" value="{{ number_format($rincian->jumlah_unit * $rincian->harga_satuan, 0, ',', '.') }}" readonly>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="keterangan" class="form-label">Keterangan</label>
                                            <input type="text" name="keterangan[]" class="form-control" value="{{ $rincian->keterangan }}">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-danger remove_rincian" style="margin-top:30px;">Hapus</button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <button type="button" id="add_rincian" class="btn btn-primary mb-3">Tambah Rincian</button>
                        <p><strong>Total Anggaran: <span id="total_anggaran_display">Rp {{ number_format($anggaran->total_anggaran, 0, ',', '.') }}</span></strong></p>

                        <button type="submit" class="btn btn-success">Simpan</button>
                        <a href="{{ route('anggaran.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Sama seperti script pada form tambah, dengan sedikit modifikasi jika perlu.
    document.addEventListener('DOMContentLoaded', function () {
        const rincianWrapper = document.getElementById('rincian_anggaran_wrapper');

        // ... Script untuk tambah baris, hitung total harga, total anggaran, dan hapus baris sama seperti pada form tambah ...

        function updateTotalAnggaran() {
            let total = 0;
            rincianWrapper.querySelectorAll('.rincian_anggaran_row').forEach(row => {
                const rowTotal = parseFloat(row.querySelector('.total_harga').value.replace(/\D/g, '') || 0);
                total += rowTotal;
            });
            document.getElementById('total_anggaran_display').textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        attachRemoveButton();
        updateTotalAnggaran(); // Perbarui total anggaran saat form dimuat
    });
</script>
@endsection
