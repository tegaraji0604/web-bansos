@extends('admin.layouts.app')

@section('content')
    {{-- NOTIFIKASI SUCCESS --}}
    @if (session('success'))
        <div id="alertSuccess"
            class="fixed top-5 right-5 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg animate-fadeIn z-50">
            {{ session('success') }}
        </div>

        <style>
            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .animate-fadeIn {
                animation: fadeIn .5s ease-out forwards;
            }
        </style>

        <script>
            // auto close
            setTimeout(() => {
                const box = document.getElementById('alertSuccess');
                if (box) {
                    box.style.opacity = "0";
                    box.style.transition = "0.5s";
                    setTimeout(() => box.remove(), 500);
                }
            }, 2500);
        </script>
    @endif

    {{-- DASHBOARD --}}
    <h1 class="text-3xl font-bold mb-6">Dashboard Admin</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-gray-600">Total Penerima</h3>
            <h1 class="text-3xl font-bold">{{ $total }}</h1>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-gray-600">Tersalurkan</h3>
            <h1 class="text-3xl font-bold text-green-600">{{ $tersalurkan }}</h1>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-gray-600">Belum Tersalurkan</h3>
           <h1 class="text-3xl font-bold text-red-600">{{ $belum_tersalurkan }}</h1>
        </div>

    </div>
@endsection
