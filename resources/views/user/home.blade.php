@extends('user.layouts.app')

@section('content')
    {{-- JUDUL --}}
    <h1 class="text-3xl font-bold mb-4 text-center text-blue-700">
        Selamat Datang di Portal Bantuan Sosial Kabupaten Kediri
    </h1>

    {{-- PROLOG --}}
    <p class="text-gray-700 text-lg leading-relaxed text-center max-w-3xl mx-auto mb-10">
        Portal Bantuan Sosial Kabupaten Kediri hadir untuk memberikan transparansi dan kemudahan akses informasi
        terkait penyaluran bantuan bagi masyarakat. Melalui sistem ini, masyarakat dapat melihat data penerima,
        status penyaluran bantuan, serta berbagai informasi penting lainnya yang dikelola secara resmi oleh
        Pemerintah Kabupaten Kediri.
    </p>

    {{-- GAMBAR UTAMA --}}
    <div class="flex justify-center mb-10">
        <img src="{{ asset('img/bantuan.jpg') }}" alt="Bantuan Sosial Kabupaten Kediri"
            class="w-full md:w-2/3 lg:w-1/2 rounded-xl shadow-lg object-cover">
    </div>

    {{-- DATA STATISTIK --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="bg-white shadow-md p-6 rounded-xl border border-gray-200 text-center">
            <h3 class="text-gray-600">Total Penerima</h3>
            <h1 class="text-3xl font-extrabold text-blue-700 mt-2">{{ $total }}</h1>
        </div>

        <div class="bg-white shadow-md p-6 rounded-xl border border-gray-200 text-center">
            <h3 class="text-gray-600">Sudah Tersalurkan</h3>
            <h1 class="text-3xl font-extrabold text-green-600 mt-2">{{ $tersalurkan }}</h1>
        </div>

        <div class="bg-white shadow-md p-6 rounded-xl border border-gray-200 text-center">
            <h3 class="text-gray-600">Belum Tersalurkan</h3>
            <h1 class="text-3xl font-extrabold text-red-600 mt-2">{{ $belum }}</h1>
        </div>

    </div>
@endsection
