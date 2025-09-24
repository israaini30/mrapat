<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Rapat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        h1 {
            text-align: center;
        }

        .info {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        table, th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
        }

        /* Styling khusus untuk cetak */
        @media print {
            body {
                font-size: 12px;
            }
            table {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>
    <h1>Agenda Rapat</h1>
    <div class="info">
        <p><strong>Rapat:</strong> {{ $rapat->perihal }}</p>
        <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($rapat->tgl_rapat)->isoFormat('D MMMM Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Topik</th>
                <th>Waktu</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rapat->agenda as $index => $agenda)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $agenda->topik }}</td>
                    <td>{{ \Carbon\Carbon::parse($agenda->waktu)->format('H:i') }} WIB</td>
                    <td>{{ $agenda->deskripsi }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
