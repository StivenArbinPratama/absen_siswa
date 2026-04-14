<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>SEKOLAH</title>

        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body class="font-sans bg-gray-100">

<div class="flex h-screen">

<div class="fixed flex flex-col w-64 h-full text-white bg-blue-900">

<div class="p-6 text-2xl font-bold border-b border-blue-700">
    SEKOLAH
</div>

<nav class="flex-1 p-4 space-y-3">

        <a href="/kategori" class="block px-4 py-2 transition rounded-lg hover:bg-yellow-400 hover:text-blue-900">
            <i class="mr-2 fa-solid fa-door-open"></i> KELAS
        </a>

        <a href="/penerbit" class="block px-4 py-2 transition rounded-lg hover:bg-yellow-400 hover:text-blue-900">
            <i class="mr-2 fa-solid fa-graduation-cap"></i> JURUSAN
        </a>

        <a href="/buku" class="block px-4 py-2 transition rounded-lg hover:bg-yellow-400 hover:text-blue-900">
            <i class="mr-2 fa-solid fa-users"></i> DATA SISWA
        </a>

        <a href="/cari" class="block px-4 py-2 transition rounded-lg hover:bg-yellow-400 hover:text-blue-900">
        <i class="fa-solid fa-magnifying-glass"></i> CARI SISWA
        </a>

        <a href="/absensi" class="block px-4 py-2 transition rounded-lg hover:bg-yellow-400 hover:text-blue-900">
            <i class="mr-2 fa-solid fa-clipboard-user"></i> KEHADIRAN
        </a>

        <a href="/kritik" class="block px-4 py-2 transition rounded-lg hover:bg-yellow-400 hover:text-blue-900">
            <i class="mr-2 fa-solid fa-comment-dots"></i> KRITIK & SARAN
        </a>

        <a href="/tentang" class="block px-4 py-2 transition rounded-lg hover:bg-yellow-400 hover:text-blue-900">
            <i class="mr-2 fa-solid fa-circle-info"></i> TENTANG KAMI
        </a>

    <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari sistem?')">
        @csrf
            <button type="submit" class="w-full px-4 py-2 text-sm font-bold text-left uppercase transition rounded-lg hover:bg-red-500 hover:text-white">
                <i class="mr-2 fa-solid fa-right-from-bracket"></i> LOGOUT
            </button>
    </form>
</nav>
</div>


<div class="flex flex-col w-full ml-64">

    <header class="p-6 bg-white shadow">

    <h1 class="text-2xl font-bold text-blue-900">
    SISWA SEKOLAH
    </h1>

</header>
