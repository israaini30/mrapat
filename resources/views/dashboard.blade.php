@extends('layouts.app')

@section('konten')
<div class="container">
    <h1 class="mb-4">Beranda Rapat</h1>

    <div class="row">
        <!-- Statistik -->
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Rapat Dijadwalkan</h5>
                    <p class="card-text text-primary">{{ $rapatDijadwalkan }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Rapat Proses</h5>
                    <p class="card-text text-warning">{{ $rapatProses }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Rapat Selesai</h5>
                    <p class="card-text text-success">{{ $rapatSelesai }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Rapat Terbaru -->
    <div class="mt-5">
        <h3>Rapat Terbaru</h3>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rapatTerbaru as $rapat)
                    <tr>
                        <td>{{ $rapat->perihal }}</td>
                        <td>{{ $rapat->tgl_rapat->format('d M Y H:i') }}</td>
                        <td>{{ ucfirst($rapat->status) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-5">
        <h3>Info Terbaru</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Notulensi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rapatDenganNotulensi as $rapat)
                    <tr>
                        <td>{{ $rapat->perihal }}</td>
                        <td>{{ $rapat->tgl_rapat }}</td>
                        <td>{{ $rapat->status }}</td>
                        <td>
                            @if ($rapat->notulensi->isNotEmpty())
                                <ul>
                                    @foreach ($rapat->notulensi as $notulen)
                                        <li>{{ $notulen->catatan }}</li>
                                    @endforeach
                                </ul>
                            @else
                                Belum Ada Notulensi
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Tidak ada rapat dengan notulensi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
  
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('rapatChart').getContext('2d');
    const rapatChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json(array_keys($grafikData->toArray())),
            datasets: [{
                label: 'Jumlah Rapat',
                data: @json(array_values($grafikData->toArray())),
                backgroundColor: [
                    'rgba(54, 162, 235, 0.7)', // Dijadwalkan
                    'rgba(255, 206, 86, 0.7)', // Proses
                    'rgba(75, 192, 192, 0.7)', // Selesai
                ],
                borderColor: [
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endsection