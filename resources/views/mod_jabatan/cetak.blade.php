<!DOCTYPE html>
<html>

<head>
    <title>
        Laporan data Jabatan
    </title>

</head>

<body>
    <div class="container">
        <center>
            <h4>Laporan Jabatan</h4>
        </center>
        <table border="1" cellspacing="0">
            <thead>
                <tr>
                    <td>No</td>
                    <td>Nama</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($tampildata as $baris)
                    
                
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $baris->nama_jabatan }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>


</body>

</html>