@extends('layouts.app')

@section('title', 'Detail Siswa: ' . $student['nama'])

@section('content')
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg p-8">
        <div class="flex flex-col md:flex-row items-center md:items-start">
            <img src="{{ $student['foto'] }}" alt="Foto {{ $student['nama'] }}" class="w-40 h-40 rounded-full mb-6 md:mb-0 md:mr-8 border-4 border-blue-300 shadow-lg">
            <div class="text-center md:text-left">
                <h1 class="text-4xl font-bold text-gray-900">{{ $student['nama'] }}</h1>
                <p class="text-lg text-gray-500 mt-1">{{ '@' . $student['username'] }}</p>
                <p class="text-md text-gray-700 mt-2 bg-gray-200 inline-block px-3 py-1 rounded-full">{{ $student['kelas'] }}</p>
            </div>
        </div>
        <div class="mt-8 border-t border-gray-200 pt-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Hobi: {{ $student['hobi'] }}</h3>
            <p class="text-gray-700 leading-relaxed">{{ $student['deskripsi'] }}</p>
        </div>
        <div class="mt-8 text-center">
            {{-- Tombol kembali, kita ubah warnanya dengan menambahkan class baru --}}
            <x-button :href="route('students.index')" class="bg-gray-600 hover:bg-gray-700">
                Kembali ke Daftar
            </x-button>
        </div>
    </div>
@endsection