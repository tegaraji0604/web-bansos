<!DOCTYPE html>
<html>

<head>
    <title>Laporan Bulanan</title>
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
            text-align: left;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>

<body>
    <h2>Laporan Bulanan Penerima Bansos</h2>

    @php
        $monthStart = \Carbon\Carbon::now()->startOfMonth()->format('d/m/Y');
        $monthEnd = \Carbon\Carbon::now()->endOfMonth()->format('d/m/Y');
    @endphp

    <p>Periode: {{ $monthStart }} - {{ $monthEnd }}</p>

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

    <p>Total Penerima Bulanan: {{ $data->count() }}</p>
</body>

</html>
