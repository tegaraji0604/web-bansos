@extends('admin.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white shadow-lg rounded-lg p-8">

    <h2 class="text-3xl font-bold mb-6 text-gray-800">Tambah Data Penerima</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc ms-5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.penerima.store') }}" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="font-semibold">NIK</label>
                <input type="text" name="nik"
                    value="{{ old('nik') }}"
                    class="mt-1 w-full p-3 border rounded-lg focus:ring focus:ring-blue-400">
            </div>

            <div>
                <label class="font-semibold">Nama</label>
                <input type="text" name="nama"
                    value="{{ old('nama') }}"
                    class="mt-1 w-full p-3 border rounded-lg focus:ring focus:ring-blue-400">
            </div>

            <div>
                <label class="font-semibold">Kecamatan</label>
                <input type="text" name="kecamatan"
                    value="{{ old('kecamatan') }}"
                    class="mt-1 w-full p-3 border rounded-lg focus:ring focus:ring-blue-400">
            </div>

            <div>
                <label class="font-semibold">Desa</label>
                <input type="text" name="desa"
                    value="{{ old('desa') }}"
                    class="mt-1 w-full p-3 border rounded-lg focus:ring focus:ring-blue-400">
            </div>

            <div>
                <label class="font-semibold">Jenis Bantuan</label>
                <input type="text" name="jenis_bantuan"
                    value="{{ old('jenis_bantuan') }}"
                    class="mt-1 w-full p-3 border rounded-lg focus:ring focus:ring-blue-400">
            </div>

            <div>
                <label class="font-semibold">Status</label>
                <select name="status"
                    class="mt-1 w-full p-3 border rounded-lg focus:ring focus:ring-blue-400">
                    <option value="tersalurkan" {{ old('status') == 'tersalurkan' ? 'selected' : '' }}>Tersalurkan</option>
                    <option value="belum_tersalurkan" {{ old('status') == 'belum_tersalurkan' ? 'selected' : '' }}>Belum Tersalurkan</option>
                </select>
            </div>

        </div>

        <button type="submit"
            class="bg-blue-700 hover:bg-blue-800 text-white w-full md:w-auto px-6 py-3 rounded-lg shadow font-semibold">
            Simpan Data
        </button>

    </form>
</div>
@endsection
