<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bansos Kabupaten Kediri</title>

    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <style>
        .nav-link {
            position: relative;
            transition: 0.3s;
        }

        .nav-link::after {
            content: "";
            position: absolute;
            width: 0%;
            height: 2px;
            background: white;
            bottom: -3px;
            left: 0;
            transition: 0.3s;
        }

        .nav-link:hover::after {
            width: 100%;
        }
    </style>
</head>

<body class="bg-gray-100 flex flex-col min-h-screen">

    {{-- NAVBAR --}}
    <nav class="bg-gradient-to-r from-blue-700 to-blue-600 text-white shadow-lg">
        <div class="container mx-auto flex justify-between items-center py-3 px-4">

            {{-- LOGO --}}
            <div class="flex items-center">
                <img src="{{ asset('img/logoDinas.png') }}" class="w-16 h-16 object-contain drop-shadow-md"
                    style="image-rendering: -webkit-optimize-contrast; image-rendering: crisp-edges;" alt="Logo Dinas">
            </div>

            <div class="flex items-center gap-6">

                {{-- MENU USER --}}
                <ul class="flex space-x-8 text-lg font-medium">
                    <li>
                        <a href="{{ route('user.home') }}"
                            class="nav-link {{ request()->routeIs('user.home') ? 'font-bold text-yellow-300' : 'hover:text-gray-300' }}">
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('user.data') }}"
                            class="nav-link {{ request()->routeIs('user.data') ? 'font-bold text-yellow-300' : 'hover:text-gray-300' }}">
                            Data Penerima
                        </a>
                    </li>
                </ul>

                {{-- BUTTON LOGIN ADMIN --}}
                <a href="{{ route('admin.login') }}"
                    class="bg-yellow-400 text-blue-900 font-semibold px-4 py-2 rounded-lg shadow hover:bg-yellow-300 transition">
                    Login Admin
                </a>

            </div>

        </div>
    </nav>

    {{-- CONTENT (mendorong footer ke bawah) --}}
    <main class="container mx-auto py-10 px-4 flex-grow">
        <div class="bg-white shadow-lg rounded-xl p-6 min-h-[500px] border border-gray-200">
            @yield('content')
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-blue-700 text-white text-center py-4">
        <p class="text-sm">
            © {{ date('Y') }} Pemerintah Kabupaten Kediri – Sistem Informasi Bantuan Sosial
        </p>
    </footer>

</body>

</html>
