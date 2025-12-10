<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Bansos</title>

    <!-- Tailwind -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>

<body class="bg-gray-100">

    <div class="flex">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-blue-900 text-white min-h-screen p-6 shadow-lg">
            <h2 class="text-2xl font-extrabold tracking-wide mb-10 text-center">
                Admin <span class="text-blue-300">Bansos</span>
            </h2>

            <ul class="space-y-4">

                <li>
                    <a href="{{ url('/admin/dashboard') }}"
                        class="flex items-center gap-3 p-3 rounded-md hover:bg-blue-700 transition">
                        <i class="ti ti-dashboard text-xl"></i> Dashboard
                    </a>
                </li>

                <li>
                    <a href="{{ url('/admin/penerima') }}"
                        class="flex items-center gap-3 p-3 rounded-md hover:bg-blue-700 transition">
                        <i class="ti ti-users text-xl"></i> Data Penerima
                    </a>
                </li>

                <li>
                    <form id="logout-form" action="{{ url('/admin/logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full text-left flex items-center gap-3 p-3 rounded-md hover:bg-red-600 transition">
                            <i class="ti ti-logout text-xl"></i> Logout
                        </button>
                    </form>
                </li>

            </ul>
        </aside>

        <!-- CONTENT WRAPPER -->
        <main class="flex-1 p-10">

            <!-- HEADER -->
            <div class="bg-white shadow-md p-5 rounded-lg mb-8 flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-700">@yield('title', 'Dashboard')</h1>

                <div class="flex items-center gap-4">
                    <span class="text-gray-600">Admin</span>
                    <img src="https://ui-avatars.com/api/?name=Admin&background=0D8ABC&color=fff"
                        class="w-10 h-10 rounded-full shadow">
                </div>
            </div>

            <!-- PAGE CONTENT -->
            <div>
                @yield('content')
            </div>

        </main>

    </div>

</body>

</html>
