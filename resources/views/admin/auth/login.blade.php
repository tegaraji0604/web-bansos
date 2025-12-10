<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login Admin - Bansos Kediri</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <style>
        .bg-admin {
            background: linear-gradient(to right, #1e3a8a, #2563eb);
        }

        /* Fade-in + slide-up animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.9s ease-out forwards;
        }
    </style>
</head>

<body class="bg-gray-100">

    <div class="flex items-center justify-center h-screen bg-admin px-4">

        <div class="bg-white shadow-2xl rounded-2xl p-10 w-full max-w-md border-t-4 border-blue-600 animate-fadeInUp">

            {{-- Logo --}}
            <div class="flex justify-center mb-6">
                <img src="{{ asset('img/logoDinas.png') }}" class="w-24 h-24 object-contain drop-shadow animate-fadeInUp"
                    style="animation-delay: .15s;">
            </div>

            {{-- Title --}}
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-2 animate-fadeInUp"
                style="animation-delay: .25s;">
                Login Admin
            </h2>

            <p class="text-center text-gray-500 text-sm mb-6 animate-fadeInUp" style="animation-delay: .35s;">
                Sistem Informasi Bantuan Sosial Kabupaten Kediri
            </p>

            {{-- Form --}}
            <form method="POST" action="{{ url('/admin/login') }}" class="animate-fadeInUp"
                style="animation-delay: .45s;">
                @csrf

                {{-- Email --}}
                <div class="mb-4">
                    <label class="text-gray-700 font-medium">Email</label>
                    <input type="email" name="email"
                        class="mt-1 border border-gray-300 p-3 rounded-lg w-full focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="contoh: admin@gmail.com" required>
                </div>

                {{-- Password --}}
                <div class="mb-6">
                    <label class="text-gray-700 font-medium">Password</label>
                    <div class="relative mt-1">
                        <input type="password" name="password" id="password"
                            class="border border-gray-300 p-3 rounded-lg w-full focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            placeholder="••••••••" required>

                        <!-- Icon eye -->
                        <span onclick="togglePassword()"
                            class="absolute inset-y-0 right-3 flex items-center cursor-pointer text-gray-500 hover:text-gray-700">
                            <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-5.523 0-10-4.477-10-10 0-1.02.152-2.002.437-2.928M6.18 6.18A9.977 9.977 0 0112 5c5.523 0 10 4.477 10 10 0 1.6-.376 3.111-1.043 4.445M9.88 9.88a3 3 0 104.24 4.24" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" />
                            </svg>

                            <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 hidden" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </span>
                    </div>
                </div>

                {{-- Login Button --}}
                <button
                    class="bg-blue-700 hover:bg-blue-800 text-white w-full py-3 rounded-lg font-semibold shadow-lg transition">
                    Login
                </button>
            </form>

            {{-- Back to home --}}
            <div class="text-center mt-6 animate-fadeInUp" style="animation-delay: .60s;">
                <a href="{{ route('user.home') }}" class="text-black-100 underline hover:text-blue-700">
                    ← Kembali ke Halaman Utama
                </a>
            </div>
        </div>
    </div>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById("password");
            const eyeOpen = document.getElementById("eyeOpen");
            const eyeClosed = document.getElementById("eyeClosed");

            const isHidden = passwordInput.type === "password";

            passwordInput.type = isHidden ? "text" : "password";
            eyeOpen.classList.toggle("hidden", !isHidden);
            eyeClosed.classList.toggle("hidden", isHidden);
        }
    </script>
</body>

</html>
