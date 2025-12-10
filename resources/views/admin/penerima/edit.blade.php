@extends('admin.layouts.app')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Edit Data Penerima</h2>

    <form method="POST" action="{{ url('/admin/penerima/update/' . $item->id) }}" class="bg-white p-6 shadow rounded">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <label>NIK</label>
                <input type="text" name="nik" value="{{ $item->nik }}" class="border p-2 rounded w-full">
            </div>

            <div>
                <label>Nama</label>
                <input type="text" name="nama" value="{{ $item->nama }}" class="border p-2 rounded w-full">
            </div>

            <div>
                <label>Kecamatan</label>
                <select name="kecamatan" class="border p-2 rounded w-full">
                    <option value="">-- Pilih Kecamatan --</option>
                    @foreach ($kecamatanList as $kecamatan)
                        <option value="{{ $kecamatan }}" {{ $item->kecamatan == $kecamatan ? 'selected' : '' }}>
                            {{ $kecamatan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Desa</label>
                <input type="text" name="desa" value="{{ $item->desa }}" class="border p-2 rounded w-full">
            </div>

            <div>
                <label>Jenis Bantuan</label>
                <input type="text" name="jenis_bantuan" value="{{ $item->jenis_bantuan }}"
                    class="border p-2 rounded w-full">
            </div>

            <div>
                <label>Status</label>
                <select name="status" class="border p-2 rounded w-full">
                    <option value="tersalurkan" {{ $item->status == 'tersalurkan' ? 'selected' : '' }}>Tersalurkan</option>
                    <option value="belum_tersalurkan" {{ $item->status == 'belum_tersalurkan' ? 'selected' : '' }}>Belum</option>
                </select>
            </div>

        </div>

        <button class="bg-blue-700 text-white px-4 py-2 rounded mt-6">Update</button>
    </form>
@endsection
