@extends('layouts.app')

@section('content')
    <h1>Laporan Rapat</h1>

    <form action="{{ route('laporan.rapat') }}" method="GET">
        <label for="tgl_mulai">Tanggal Mulai:</label>
        <input type="date" name="tgl_mulai" required>
        
        <label for="tgl_selesai">Tanggal Selesai:</label>
        <input type="date" name="tgl_selesai" required>
        
        <button type="submit">Tampilkan Laporan</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Perihal</th>
                <th>Tanggal Rapat</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rapat as $r)
                <tr>
                    <td>{{ $r->perihal }}</td>
                    <td>{{ $r->tgl_rapat }}</td>
                    <td>{{ $r->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
