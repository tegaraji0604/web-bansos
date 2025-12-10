@extends('user.layouts.app')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Pencarian Berdasarkan Kecamatan</h2>

    <form method="GET" action="{{ url('/search') }}">
        <input type="text" name="q" placeholder="Cari kecamatan..." class="border p-2 rounded w-1/2">

        <button class="bg-blue-700 text-white px-4 py-2 rounded">Cari</button>
    </form>

    @if (isset($results))
        <div class="mt-6">

            <h3 class="text-lg font-bold mb-2">Hasil Pencarian:</h3>

            <table class="min-w-full bg-white rounded shadow">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="py-2 px-4">Kecamatan</th>
                        <th class="py-2 px-4">Desa</th>
                        <th class="py-2 px-4">Tersalurkan</th>
                        <th class="py-2 px-4">Belum</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($results as $r)
                        <tr class="border">
                            <td class="py-2 px-4">{{ $r->kecamatan }}</td>
                            <td class="py-2 px-4">{{ $r->desa }}</td>
                            <td class="py-2 px-4 text-green-600">{{ $r->tersalurkan }}</td>
                            <td class="py-2 px-4 text-red-600">{{ $r->belum }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
