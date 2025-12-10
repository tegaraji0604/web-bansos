<!DOCTYPE html>
<html>

<head>
    <title>Rekap Penerima Bansos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
            text-align: center;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>

<body>
    <h2>Rekap Penerima Bansos</h2>

    <table>
        <thead>
            <tr>
                <th>Kecamatan</th>
                <th>Desa</th>
                <th>Tersalurkan</th>
                <th>Belum</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td>{{ $item->kecamatan }}</td>
                    <td>{{ $item->desa }}</td>
                    <td>{{ $item->tersalurkan }}</td>
                    <td>{{ $item->belum }}</td>
                    <td>{{ $item->tersalurkan + $item->belum }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p>Total Keseluruhan Penerima: {{ $data->sum(function ($item) {return $item->tersalurkan + $item->belum;}) }}</p>
</body>

</html>
