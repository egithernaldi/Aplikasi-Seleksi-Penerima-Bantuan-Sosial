<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Warga</title>
</head>

<body>
    <div class="table-responsive">
        <table class="table table-bordered border-primary">
            <thead class="thead-dark">
                <td style="text-align: center; font-size:10px">nik</td>
                <td style="text-align: center; font-size:10px">no_kk</td>
                <td style="text-align: center; font-size:10px">nama</td>
                <td style="text-align: center; font-size:10px">alamat</td>
                <td style="text-align: center; font-size:10px">jekel</td>
                <td style="text-align: center; font-size:10px">tgl_lahir</td>
                <td style="text-align: center; font-size:10px">tmp_lahir</td>
                <td style="text-align: center; font-size:10px">telepon</td>
                @if (in_array(auth()->user()->role, ['Sekretaris Nagari']))
                    <td style="text-align: center; font-size:10px">id_korong</td>
                @endif

            </thead>
        </table>
    </div>
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
    <div class="table-responsive">
        <table class="table table-bordered border-primary">
            <thead class="thead-dark">
                <td style="text-align: center; background-color:#7dd8ff; font-size:10px">NIK *</td>
                <td style="text-align: center; background-color:#7dd8ff; font-size:10px">No_KK *</td>
                <td style="text-align: center; background-color:#7dd8ff; font-size:10px">Nama *</td>
                <td style="text-align: center; background-color:#7dd8ff; font-size:10px">Alamat *</td>
                <td style="text-align: center; background-color:#7dd8ff; font-size:10px">Jenis Kelamin</td>
                <td style="text-align: center; background-color:#7dd8ff; font-size:10px">Tanggal Lahir</td>
                <td style="text-align: center; background-color:#7dd8ff; font-size:10px">Tempat Lahir</td>
                <td style="text-align: center; background-color:#7dd8ff; font-size:10px">Telepon</td>
                @if (in_array(auth()->user()->role, ['Sekretaris Nagari']))
                    <td style="text-align: center; background-color:#7dd8ff; font-size:10px">Korong</td>
                @endif
            </thead>
        </table>
        <tbody>

        </tbody>
    </div>
</body>

</html>
