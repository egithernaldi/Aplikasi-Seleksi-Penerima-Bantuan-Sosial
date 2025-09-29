<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Korong</title>
</head>

<body>
    <div class="table-responsive">
        <table class="table table-bordered border-primary">
            <thead class="thead-dark">
                <td style="text-align: center; font-size:10px">Nomor</td>
                <td style="text-align: center; font-size:10px">Nama Korong</td>
                <td style="text-align: center; font-size:10px">Keterangan</td>
            </thead>
        </table>
    </div>
    <br/>
    <br/>
    <br/>
    <div class="table-responsive">
        <table class="table table-bordered border-primary">
            <thead class="thead-dark">
                <td style="text-align: center; background-color:#7dd8ff; font-size:10px">Nomor</td>
                <td style="text-align: center; background-color:#7dd8ff; font-size:10px">Nama Korong</td>
                <td style="text-align: center; background-color:#7dd8ff; font-size:10px">Keterangan</td>
            </thead>
        </table>
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td style="font-size:10px; text-align: center;">{{ $item->id }}</td>
                    <td style="font-size:10px; text-align: center;">{{ $item->nama_korong }}</td>
                    <td style="font-size:10px; text-align: center;">{{ $item->keterangan }}</td>
                </tr>
            @endforeach
        </tbody>
    </div>
</body>

</html>
