@extends('layouts.app')

@section('title', 'Daftar Siswa Kelas 12 TKJ 3')

@section('content')
    <h1 class="text-4xl font-bold mb-8 text-center text-gray-800">Daftar Siswa</h1>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        {{-- Lakukan perulangan (loop) untuk setiap siswa di dalam data $students --}}
        @foreach ($students as $student)
            <div class="bg-white rounded-xl shadow-lg p-6 text-center transform hover:scale-105 transition-transform duration-300 ease-in-out">
                <img src="{{ $student['foto'] }}" alt="Foto {{ $student['nama'] }}" class="w-28 h-28 rounded-full mx-auto mb-4 border-4 border-blue-200 shadow-sm">
                <h2 class="text-xl font-semibold text-gray-900">{{ $student['nama'] }}</h2>
                <p class="text-gray-500 mb-4">{{ $student['kelas'] }}</p>
                {{-- Gunakan komponen tombol yang sudah dibuat --}}
                <x-button :href="route('students.show', $student['id'])">
                    Lihat Detail
                </x-button>
            </div>
        @endforeach
    </div>
@endsection