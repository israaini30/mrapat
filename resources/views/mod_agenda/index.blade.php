@extends('layouts.app')

@section('konten')
<div class="pagetitle">
    <h1>Agenda Rapat</h1>
</div>

<section class="section">
    <div class="row">
        <form action="{{ route('agenda.index') }}" method="GET" class="mb-4">
            <div class="row">
                <div class="col-md-4">
                    <label for="search" class="form-label">Cari Perihal Rapat</label>
                    <input type="text" id="search" name="search" class="form-control"
                        placeholder="Cari berdasarkan perihal rapat" value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
                    <input type="date" id="tanggal_awal" name="tanggal_awal" class="form-control"
                        value="{{ request('tanggal_awal') }}">
                </div>
                <div class="col-md-3">
                    <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                    <input type="date" id="tanggal_akhir" name="tanggal_akhir" class="form-control"
                        value="{{ request('tanggal_akhir') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Cari</button>
                </div>
            </div>
        </form>

        <!-- Agenda Akan Datang -->
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h4>Agenda Akan Datang</h4>
                    @if($upcomingMeetings->isEmpty())
                        <p>Tidak ada agenda yang akan datang.</p>
                    @else
                        <table class="table table-bordered table-striped table-hover display">
                            <thead>
                                <tr>
                                    <td>No</td>
                                    <td>Rapat</td>
                                    <td>Tanggal</td>
                                    <td>Aksi</td>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($upcomingMeetings as $index => $rapat)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $rapat->perihal }}</td>
                                        <td>{{ \Carbon\Carbon::parse($rapat->tgl_rapat)->isoFormat('D MMMM Y') }}</td>
                                        <td>
                                            <button class="btn btn-primary" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#agenda{{ $rapat->id }}" aria-expanded="false"
                                                aria-controls="agenda{{ $rapat->id }}">
                                                <i class="bi bi-plus"></i> Lihat Agenda
                                            </button>
                                            <a href="{{ route('agenda.print', $rapat->id) }}" class="btn btn-success" target="_blank">
                                                <i class="bi bi-printer"></i> Print Agenda
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="4">
                                            <div class="collapse" id="agenda{{ $rapat->id }}">
                                                <div class="card card-body">
                                                    <table class="table table-bordered table-striped table-hover display">
                                                        <thead>
                                                            <tr>
                                                                <td>No</td>
                                                                <td>Topik</td>
                                                                <td>Waktu</td>
                                                                <td>Deskripsi</td>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($rapat->agenda as $agendaIndex => $agenda)
                                                                <tr>
                                                                    <td>{{ $agendaIndex + 1 }}</td>
                                                                    <td>{{ $agenda->topik }}</td>
                                                                    <td>{{ \Carbon\Carbon::parse($agenda->waktu)->format('H:i') }} WIB</td>
                                                                    <td>{{ $agenda->deskripsi }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>

            <!-- Agenda Selesai -->
            <div class="card mt-4">
                <div class="card-body">
                    <h4>Agenda Selesai</h4>
                    @if($completedMeetings->isEmpty())
                        <p>Tidak ada agenda yang selesai.</p>
                    @else
                        <table class="table table-bordered table-striped table-hover display">
                            <thead>
                                <tr>
                                    <td>No</td>
                                    <td>Rapat</td>
                                    <td>Tanggal</td>
                                    <td>Aksi</td>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($completedMeetings as $index => $rapat)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $rapat->perihal }}</td>
                                        <td>{{ \Carbon\Carbon::parse($rapat->tgl_rapat)->isoFormat('D MMMM Y') }}</td>
                                        <td>
                                            <button class="btn btn-primary" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#agenda{{ $rapat->id }}" aria-expanded="false"
                                                aria-controls="agenda{{ $rapat->id }}">
                                                <i class="bi bi-plus"></i> Lihat Agenda
                                            </button>
                                            <a href="{{ route('agenda.print', $rapat->id) }}" class="btn btn-success" target="_blank">
                                                <i class="bi bi-printer"></i> Print Agenda
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="4">
                                            <div class="collapse" id="agenda{{ $rapat->id }}">
                                                <div class="card card-body">
                                                    <table class="table table-bordered table-striped table-hover display">
                                                        <thead>
                                                            <tr>
                                                                <td>No</td>
                                                                <td>Topik</td>
                                                                <td>Waktu</td>
                                                                <td>Deskripsi</td>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($rapat->agenda as $agendaIndex => $agenda)
                                                                <tr>
                                                                    <td>{{ $agendaIndex + 1 }}</td>
                                                                    <td>{{ $agenda->topik }}</td>
                                                                    <td>{{ \Carbon\Carbon::parse($agenda->waktu)->format('H:i') }} WIB</td>
                                                                    <td>{{ $agenda->deskripsi }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
<script>
$(document).ready(function() {
    $('#table_id').DataTable();
});
</script>

@endsection
