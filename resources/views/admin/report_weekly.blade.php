<!DOCTYPE html>
<html>

<head>
    <title>Laporan Mingguan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }
    </style>
</head>

<body>
    <h2>Laporan Mingguan Penerima Bansos</h2>
    <p>Periode: {{ \Carbon\Carbon::now()->startOfWeek()->format('d/m/Y') }} -
        {{ \Carbon\Carbon::now()->endOfWeek()->format('d/m/Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Desa</th>
                <th>Kecamatan</th>
                <th>Status</th>
                <th>Tanggal Daftar</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->desa }}</td>
                    <td>{{ $item->kecamatan }}</td>
                    <td>{{ $item->status }}</td>
                    <td>{{ $item->created_at->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
