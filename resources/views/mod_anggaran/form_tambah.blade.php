@extends('layouts.app')

@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Form Tambah Anggaran</h5>

                    {{-- Notifikasi jika ada pesan sukses --}}
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Tampilkan form jika ada rapat yang belum memiliki anggaran --}}
                    @if($rapat_tanpa_anggaran->isNotEmpty())
                        <form action="{{ route('anggaran.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="rapat_id" class="form-label">Pilih Rapat</label>
                                <select name="rapat_id" id="rapat_id" class="form-control" required>
                                    <option value="">-- Pilih Rapat --</option>
                                    @foreach($rapat_tanpa_anggaran as $rapat)
                                        <option value="{{ $rapat->id }}">{{ $rapat->perihal }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Rincian Anggaran --}}
                            <div id="rincian_anggaran_wrapper">
                                <div class="rincian_anggaran_row mb-3">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label for="jenis_anggaran" class="form-label">Jenis Anggaran</label>
                                            <input type="text" name="jenis_anggaran[]" class="form-control" placeholder="Misal: Konsumsi" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="jumlah_unit" class="form-label">Jumlah Unit</label>
                                            <input type="number" name="jumlah_unit[]" class="form-control jumlah_unit" placeholder="0" min="1" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="harga_satuan" class="form-label">Harga Satuan</label>
                                            <input type="number" name="harga_satuan[]" class="form-control harga_satuan" placeholder="0" min="1" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="total_harga" class="form-label">Total Harga</label>
                                            <input type="text" name="total_harga[]" class="form-control total_harga" placeholder="0" readonly>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="keterangan" class="form-label">Keterangan</label>
                                            <input type="text" name="keterangan[]" class="form-control" placeholder="Opsional">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-danger remove_rincian" style="margin-top:30px;">Hapus</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="button" id="add_rincian" class="btn btn-primary mb-3">Tambah Rincian</button>
                            <p><strong>Total Anggaran: <span id="total_anggaran_display">Rp 0</span></strong></p>

                            <button type="submit" class="btn btn-success">Simpan</button>
                            <a href="{{ route('anggaran.index') }}" class="btn btn-secondary">Kembali</a>
                        </form>
                    @else
                        <div class="alert alert-info">Tidak ada rapat yang tersedia untuk diinput anggarannya.</div>
                        <a href="{{ route('anggaran.index') }}" class="btn btn-secondary">Kembali</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const rincianWrapper = document.getElementById('rincian_anggaran_wrapper');

        // Tambah baris rincian anggaran
        document.getElementById('add_rincian').addEventListener('click', function () {
            const rincianRow = rincianWrapper.querySelector('.rincian_anggaran_row').cloneNode(true);
            rincianRow.querySelectorAll('input').forEach(input => input.value = '');
            rincianWrapper.appendChild(rincianRow);
            attachRemoveButton();
        });

        // Fungsi untuk menghitung total harga per baris
        function calculateRowTotal(row) {
            const jumlah = row.querySelector('.jumlah_unit').value;
            const harga = row.querySelector('.harga_satuan').value;
            const total = jumlah * harga || 0;
            row.querySelector('.total_harga').value = total.toLocaleString('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).replace('IDR', '').trim();
        }

        // Fungsi untuk menghitung total keseluruhan
        function updateTotalAnggaran() {
            let total = 0;
            rincianWrapper.querySelectorAll('.rincian_anggaran_row').forEach(row => {
                const rowTotal = parseFloat(row.querySelector('.total_harga').value.replace(/\D/g, '') || 0);
                total += rowTotal;
            });
            document.getElementById('total_anggaran_display').textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        // Event listener untuk perubahan input jumlah unit atau harga satuan
        document.addEventListener('input', function (e) {
            if (e.target.classList.contains('jumlah_unit') || e.target.classList.contains('harga_satuan')) {
                const row = e.target.closest('.rincian_anggaran_row');
                calculateRowTotal(row);
                updateTotalAnggaran();
            }
        });

        // Fungsi untuk menghapus baris rincian
        function attachRemoveButton() {
            rincianWrapper.querySelectorAll('.remove_rincian').forEach(button => {
                button.addEventListener('click', function () {
                    if (rincianWrapper.children.length > 1) {
                        this.closest('.rincian_anggaran_row').remove();
                        updateTotalAnggaran();
                    }
                });
            });
        }

        // Inisialisasi awal
        attachRemoveButton();
    });
</script>
@endsection
