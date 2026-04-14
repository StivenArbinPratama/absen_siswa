<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Registrasi Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="w-full max-w-md p-8 bg-white shadow-lg rounded-xl">
            <h3 class="mb-6 text-2xl font-bold tracking-wider text-center text-blue-900 uppercase">Registrasi Siswa</h3>

            @if(session('success'))
                <div class="p-3 mb-4 text-sm text-green-700 bg-green-100 border-l-4 border-green-500 rounded shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form action="/proses-daftar" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block mb-1.5 text-xs font-bold text-gray-500 uppercase tracking-wide">Gmail
                        Baru</label>
                    <input type="email" name="gmail" placeholder="Buat Gmail baru"
                        class="w-full p-3 transition-all border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        required>
                </div>

                <div>
                    <label class="block mb-1.5 text-xs font-bold text-gray-500 uppercase tracking-wide">Password
                        Baru</label>
                    <div class="relative">
                        <input type="password" id="regPass" name="sandi" placeholder="Buat password kuat"
                            class="w-full p-3 pr-12 transition-all border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                            required>

                        <button type="button" onclick="togglePassword('regPass', 'eyeReg')"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 transition-colors hover:text-blue-900">
                            <svg id="eyeReg" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.036 12.322a1.012 1.012 0 010-.644C3.399 8.049 7.21 5 12 5c4.789 0 8.601 3.049 9.964 6.678.06.2.06.416 0 .616-1.363 3.63-5.175 6.678-9.964 6.678-4.789 0-8.601-3.049-9.964-6.678z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="pt-2 space-y-4">
                    <button type="submit"
                        class="w-full py-3 font-bold text-blue-900 transition bg-yellow-500 rounded-lg shadow-md hover:bg-yellow-400 hover:shadow-lg active:scale-[0.98]">
                        DAFTAR SEKARANG
                    </button>

                    <div class="text-center">
                        <p class="text-sm text-gray-600">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="font-bold text-blue-900 hover:underline">Login di
                                sini</a>
                        </p>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.822 7.822L21 21m-2.228-2.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.644C3.399 8.049 7.21 5 12 5c4.789 0 8.601 3.049 9.964 6.678.06.2.06.416 0 .616-1.363 3.63-5.175 6.678-9.964 6.678-4.789 0-8.601-3.049-9.964-6.678z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />';
            }
        }
    </script>
</body>

</html>
