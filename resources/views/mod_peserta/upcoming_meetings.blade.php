<h1>Rapat yang Akan Berlangsung</h1>

@if($rapat->isEmpty())
    <p>Tidak ada rapat yang akan datang.</p>
@else
    <table>
        <thead>
            <tr>
                <th>Perihal</th>
                <th>Tanggal Rapat</th>
                <th>Jam Mulai</th>
                <th>Ruangan</th>
                <th>Pimpinan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rapat as $r)
                <tr>
                    <td>{{ $r->perihal }}</td>
                    <td>{{ $r->tgl_rapat }}</td>
                    <td>{{ $r->jam_mulai }}</td>
                    <td>{{ $r->ruangan->nama }}</td>
                    <td>{{ $r->pimpinan->nama }}</td>
                    <td>
                        <a href="{{ route('rapat.detail', $r->id) }}">Lihat Detail</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
