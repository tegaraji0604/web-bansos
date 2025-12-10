@extends('user.layouts.app')

@section('content')
    <h2 class="text-3xl font-extrabold mb-6 text-blue-700">
        Data Penerima Bansos ({{ $kecamatan }} - {{ $desa }})
    </h2>

    <div class="flex justify-between items-center mb-4">
        {{-- Tombol Kembali --}}
        <a href="{{ route('user.data') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
            &larr; Kembali ke Rekapitulasi
        </a>

        {{-- Search Bar (Peningkatan Opsional) --}}
        <form method="GET" class="flex items-center gap-2">
            <input type="hidden" name="kecamatan" value="{{ $kecamatan }}">
            <input type="hidden" name="desa" value="{{ $desa }}">
            <input type="text" name="q" placeholder="Cari NIK/Nama..." 
                   value="{{ request('q') }}"
                   class="border border-gray-300 px-3 py-2 rounded focus:outline-none focus:border-blue-600">
            <button type="submit" class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700">Cari</button>
            @if(request('q'))
                <a href="{{ route('user.detail.penerima', ['kecamatan' => $kecamatan, 'desa' => $desa]) }}" class="text-gray-500 hover:text-red-500 font-bold">
                    &times; Hapus Filter
                </a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto bg-white rounded-xl shadow border">
        <table class="min-w-full text-left">
            {{-- Isi Tabel (sama seperti kode Anda) --}}
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="py-3 px-4">NIK</th>
                    <th class="py-3 px-4">Nama</th>
                    <th class="py-3 px-4">Kecamatan</th>
                    <th class="py-3 px-4">Desa</th>
                    <th class="py-3 px-4">Jenis Bantuan</th>
                    <th class="py-3 px-4">Status</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                @forelse ($penerimaData as $penerima)
                    <tr class="border-b hover:bg-gray-100 transition">
                        <td class="py-3 px-4">{{ $penerima->nik }}</td>
                        <td class="py-3 px-4">{{ $penerima->nama }}</td>
                        <td class="py-3 px-4">{{ $penerima->kecamatan }}</td>
                        <td class="py-3 px-4">{{ $penerima->desa }}</td>
                        <td class="py-3 px-4">{{ $penerima->jenis_bantuan }}</td>
                        <td class="py-3 px-4">
                            @if ($penerima->status == 'tersalurkan')
                                <span class="text-green-600 font-semibold">Tersalurkan</span>
                            @else
                                <span class="text-red-600 font-semibold">Belum</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">Tidak ada data penerima untuk lokasi ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-4">
        {{-- Memasukkan 'q' (search keyword) ke pagination juga --}}
        {{ $penerimaData->appends(['kecamatan' => $kecamatan, 'desa' => $desa, 'q' => request('q')])->links() }}
    </div>
@endsection