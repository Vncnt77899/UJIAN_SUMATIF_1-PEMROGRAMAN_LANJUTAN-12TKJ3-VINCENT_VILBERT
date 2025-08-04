<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Data Siswa') - Ujian Sumatif</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    {{-- Perintah @vite ini akan memuat file CSS yang sudah dikompilasi --}}
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800" style="font-family: 'Inter', sans-serif;">
    <main class="container mx-auto mt-10 mb-10 px-4">
        {{-- Konten dari halaman lain akan dimasukkan di sini --}}
        @yield('content')
    </main>
</body>
</html>