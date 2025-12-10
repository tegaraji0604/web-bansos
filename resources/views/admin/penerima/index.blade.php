@extends('admin.layouts.app')

@section('title', 'Manajemen Data Penerima')

@section('content')

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-3xl font-bold text-gray-800">Manajemen Data Penerima</h2>

        <a href="{{ url('/admin/penerima/create') }}"
            class="bg-blue-700 hover:bg-blue-800 text-white px-5 py-2 rounded-lg shadow-md transition">
            + Tambah Data
        </a>
    </div>

    <!-- SEARCH + FILTER BUTTON -->
    <div class="mb-6 flex gap-4 items-center">
        <form method="GET" action="{{ url('/admin/penerima/search') }}" class="flex gap-2 items-center">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau NIK..."
                class="border p-2 rounded-lg w-72 shadow-sm focus:ring focus:ring-blue-300">
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow transition">
                Cari
            </button>
        </form>

        <!-- FILTER BUTTON -->
        <button onclick="toggleFilter()"
            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow transition">
            Filter
        </button>
    </div>

    <!-- EXPORT BUTTON -->
    <div class="flex justify-end mb-3">
        <div class="relative inline-block">
            <button onclick="toggleExport()"
                class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg shadow transition">
                Export PDF
            </button>

            <div id="exportMenu"
                class="hidden absolute right-0 mt-2 w-48 bg-white shadow-lg rounded-lg border border-gray-200 overflow-hidden">
                <a href="{{ url('/admin/export/mingguan') }}" class="block px-4 py-2 hover:bg-gray-100 text-gray-700">
                    📅 Export PDF Mingguan
                </a>
                <a href="{{ url('/admin/export/bulanan') }}" class="block px-4 py-2 hover:bg-gray-100 text-gray-700">
                    🗓️ Export PDF Bulanan
                </a>
            </div>
        </div>
    </div>

    <!-- FILTER MODAL -->
    <div id="filterMenu"
        class="hidden fixed inset-0 bg-black bg-opacity-40 flex justify-center items-center z-50">

        <div class="bg-white p-6 rounded-lg shadow-lg w-96">
            <h3 class="text-xl font-semibold mb-4">Filter Data Penerima</h3>

            <form method="GET" action="{{ url('/admin/penerima/filter') }}" class="space-y-3">

                <div>
                    <label class="font-semibold">NIK</label>
                    <input type="text" name="nik" class="border p-2 rounded-lg w-full">
                </div>

                <div>
                    <label class="font-semibold">Nama</label>
                    <input type="text" name="nama" class="border p-2 rounded-lg w-full">
                </div>

                <div>
                    <label class="font-semibold">Kecamatan</label>
                    <select name="kecamatan" class="border p-2 rounded-lg w-full">
                        <option value="">-- Semua Kecamatan --</option>
                        @foreach ($kecamatan as $kec)
                            <option value="{{ $kec }}">{{ $kec }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="font-semibold">Desa</label>
                    <select name="desa" class="border p-2 rounded-lg w-full">
                        <option value="">-- Semua Desa --</option>
                        @foreach ($desa as $ds)
                            <option value="{{ $ds }}">{{ $ds }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="font-semibold">Jenis Bantuan</label>
                    <select name="jenis_bantuan" class="border p-2 rounded-lg w-full">
                        <option value="">-- Semua Bantuan --</option>
                        <option value="BPNT">BPNT</option>
                        <option value="PKH">PKH</option>
                        <option value="BLT">BLT</option>
                    </select>
                </div>

                <div>
                    <label class="font-semibold">Status</label>
                    <select name="status" class="border p-2 rounded-lg w-full">
                        <option value="">-- Semua Status --</option>
                        <option value="tersalurkan">Tersalurkan</option>
                        <option value="belum">Belum</option>
                    </select>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button type="button" onclick="toggleFilter()"
                        class="px-4 py-2 bg-gray-300 rounded-lg">Batal</button>

                    <button class="px-4 py-2 bg-green-600 text-white rounded-lg">
                        Terapkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto shadow-lg rounded-lg border">
        <table class="min-w-full bg-white">
            <thead class="bg-blue-800 text-white">
                <tr>
                    <th class="py-3 px-4 text-left">NIK</th>
                    <th class="py-3 px-4 text-left">Nama</th>
                    <th class="py-3 px-4 text-left">Kecamatan</th>
                    <th class="py-3 px-4 text-left">Desa</th>
                    <th class="py-3 px-4 text-left">Jenis Bantuan</th>
                    <th class="py-3 px-4 text-left">Status</th>
                    <th class="py-3 px-4 text-left">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($data as $d)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-4">{{ $d->nik }}</td>
                        <td class="py-3 px-4">{{ $d->nama }}</td>
                        <td class="py-3 px-4">{{ $d->kecamatan }}</td>
                        <td class="py-3 px-4">{{ $d->desa }}</td>
                        <td class="py-3 px-4">{{ $d->jenis_bantuan }}</td>

                        <td class="py-3 px-4">
                            @if ($d->status == 'tersalurkan')
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                                    Tersalurkan
                                </span>
                            @else
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold">
                                    Belum
                                </span>
                            @endif
                        </td>

                        <td class="py-3 px-4 flex gap-3">
                            <a href="{{ url('/admin/penerima/edit/' . $d->id) }}"
                                class="text-blue-600 font-semibold hover:underline">Edit</a>

                            <form method="POST" action="{{ url('/admin/penerima/delete/' . $d->id) }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 font-semibold hover:underline"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- SCRIPT -->
    <script>
        function toggleExport() {
            document.getElementById('exportMenu').classList.toggle('hidden');
        }

        function toggleFilter() {
            document.getElementById('filterMenu').classList.toggle('hidden');
        }

        document.addEventListener("click", function(event) {
            const menu = document.getElementById("exportMenu");
            const isButton = event.target.closest("button");

            if (!menu.contains(event.target) && !isButton) {
                menu.classList.add("hidden");
            }
        });
    </script>

@endsection
