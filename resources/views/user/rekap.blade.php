@extends('user.layouts.app')

@section('content')
    <h2 class="text-3xl font-extrabold mb-6 text-blue-700 text-center">
        Rekap Data Penerima Bantuan Sosial
    </h2>

    {{-- SEARCH + FILTER + EXPORT --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-4">

        <div class="flex items-center gap-3 bg-white p-3 rounded-lg shadow border w-full md:w-auto">

            {{-- SEARCH FORM --}}
            <form action="{{ route('user.search') }}" method="GET" class="flex items-center gap-3"
                onsubmit="return validateSearch()">

                <input type="text" id="searchInput" name="kecamatan" placeholder="Cari kecamatan..."
                    value="{{ request('kecamatan') }}"
                    class="border border-gray-300 px-3 py-2 rounded w-64 focus:outline-none focus:border-blue-600">

                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                    Cari
                </button>
            </form>

            {{-- FILTER ICON --}}
            <button onclick="openFilterModal()"
                class="flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 transition">
                <i class="fas fa-filter"></i> Filter
            </button>

        </div>

        {{-- EXPORT PDF --}}
        <a href="{{ route('user.export', request()->only('kecamatan')) }}"
            class="bg-red-600 text-white px-4 py-2 rounded-lg shadow hover:bg-red-700 transition">
            Export PDF
        </a>

    </div>

    {{-- MODAL FILTER --}}
<div id="filterModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">

    <div class="bg-white w-96 p-6 rounded-xl shadow-lg relative">
        <h3 class="text-xl font-bold mb-4 text-gray-800">Filter Data Penerima</h3>

        <form action="{{ route('user.data') }}" method="GET">

          

            {{-- Kecamatan --}}
            <label class="block mb-2 text-gray-700 font-semibold">Kecamatan</label>
            <select name="kecamatan" class="border px-3 py-2 rounded-lg w-full mb-3">
                <option value="">-- Semua Kecamatan --</option>
                @foreach ($kecamatanList as $kec)
                    <option value="{{ $kec }}" {{ request('kecamatan') == $kec ? 'selected' : '' }}>
                        {{ $kec }}
                    </option>
                @endforeach
            </select>

            {{-- Desa --}}
            <label class="block mb-2 text-gray-700 font-semibold">Desa</label>
            <select name="desa" class="border px-3 py-2 rounded-lg w-full mb-3">
                <option value="">-- Semua Desa --</option>
                @foreach ($desaList as $desa)
                    <option value="{{ $desa }}" {{ request('desa') == $desa ? 'selected' : '' }}>
                        {{ $desa }}
                    </option>
                @endforeach
            </select>

            {{-- Jenis Bantuan --}}
            <label class="block mb-2 text-gray-700 font-semibold">Jenis Bantuan</label>
            <select name="jenis_bantuan" class="border px-3 py-2 rounded-lg w-full mb-3">
                <option value="">-- Semua Bantuan --</option>
                @foreach ($jenisBantuanList as $jenis)
                    <option value="{{ $jenis }}" {{ request('jenis_bantuan') == $jenis ? 'selected' : '' }}>
                        {{ $jenis }}
                    </option>
                @endforeach
            </select>

            {{-- Status --}}
            <label class="block mb-2 text-gray-700 font-semibold">Status</label>
            <select name="status" class="border px-3 py-2 rounded-lg w-full mb-4">
                <option value="">-- Semua Status --</option>
                <option value="tersalurkan" {{ request('status') == 'tersalurkan' ? 'selected' : '' }}>Tersalurkan</option>
<option value="belum_tersalurkan" {{ request('status') == 'belum_tersalurkan' ? 'selected' : '' }}>Belum</option>

            </select>

            <div class="flex justify-end mt-5 gap-3">
                <button type="button" onclick="closeFilterModal()"
                    class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400 transition">Batal</button>

                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 transition">
                    Terapkan
                </button>
            </div>
        </form>

        <button onclick="closeFilterModal()"
            class="absolute top-3 right-3 text-gray-500 hover:text-black text-xl font-bold">×</button>

    </div>
</div>


    {{-- JS --}}
    <script>
        function validateSearch() {
            let input = document.getElementById('searchInput').value.trim();
            if (input === "") {
                alert("Kolom pencarian tidak boleh kosong. Silakan isi nama kecamatan.");
                return false;
            }
            return true;
        }

        function openFilterModal() {
            document.getElementById("filterModal").classList.remove("hidden");
        }

        function closeFilterModal() {
            document.getElementById("filterModal").classList.add("hidden");
        }
        
        // --- FUNGSI BARU UNTUK KLIK BARIS ---
        function goToDetail(kecamatan, desa) {
            // URL akan menjadi: /user/detail-penerima?kecamatan=NAMA_KECAMATAN&desa=NAMA_DESA
            // Ganti 'user.detail.penerima' dengan nama route yang sebenarnya
            const url = '{{ route("user.detail.penerima") }}' + 
                        '?kecamatan=' + encodeURIComponent(kecamatan) + 
                        '&desa=' + encodeURIComponent(desa);
            window.location.href = url;
        }
        // ------------------------------------
    </script>

    {{-- TABLE --}}
    <div class="overflow-x-auto bg-white rounded-xl shadow border mt-4">
        <table class="min-w-full text-left">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="py-3 px-4">Kecamatan</th>
                    <th class="py-3 px-4">Desa</th>
                    <th class="py-3 px-4">Tersalurkan</th>
                    <th class="py-3 px-4">Belum</th>
                    <th class="py-3 px-4">Total</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                @forelse ($rekap as $r)
                    {{-- BARIS DI SINI DIBUAT CLICKABLE --}}
                    <tr class="border-b hover:bg-gray-100 transition cursor-pointer" 
                        onclick="goToDetail('{{ $r->kecamatan }}', '{{ $r->desa }}')">
                        <td class="py-3 px-4">{{ $r->kecamatan }}</td>
                        <td class="py-3 px-4">{{ $r->desa }}</td>
                        <td class="py-3 px-4 text-green-600 font-semibold">{{ $r->tersalurkan }}</td>
                        <td class="py-3 px-4 text-red-600 font-semibold">{{ $r->belum }}</td>
                        <td class="py-3 px-4 font-bold">{{ $r->total }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">Data tidak tersedia</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-4">
        {{ $rekap->withQueryString()->links() }}
    </div>
@endsection