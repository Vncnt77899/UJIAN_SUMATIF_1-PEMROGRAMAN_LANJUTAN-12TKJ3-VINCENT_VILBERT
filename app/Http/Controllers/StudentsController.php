<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Simpan data siswa sebagai properti privat agar rapi
    private $students = [
        [
            'id' => 1,
            'username' => 'andi_tkj',
            'nama' => 'Andi Pratama',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Futsal',
            'foto' => 'https://placehold.co/400x400/007BFF/FFFFFF/png?text=Andi',
            'deskripsi' => 'Saya senang berolahraga dan bercita-cita menjadi atlet profesional.'
        ],
        [
            'id' => 2,
            'username' => 'bella_code',
            'nama' => 'Bella Arumsari',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Ngoding',
            'foto' => 'https://placehold.co/400x400/E83E8C/FFFFFF/png?text=Bella',
            'deskripsi' => 'Saya suka mempelajari bahasa pemrograman dan ingin menjadi software engineer.'
        ],
        [
            'id' => 3,
            'username' => 'cika_dance',
            'nama' => 'Cika Ramadhani',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Menari',
            'foto' => 'https://placehold.co/400x400/28A745/FFFFFF/png?text=Cika',
            'deskripsi' => 'Menari adalah cara saya mengekspresikan diri dan semangat.'
        ],
        [
            'id' => 4,
            'username' => 'dani_design',
            'nama' => 'Dani Saputra',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Desain Grafis',
            'foto' => 'https://placehold.co/400x400/FFC107/333333/png?text=Dani',
            'deskripsi' => 'Saya senang membuat desain yang estetik dan fungsional.'
        ]
    ];

    /**
     * Menampilkan daftar semua siswa.
     */
    public function index()
    {
        // Kirim data semua siswa ke view 'students.index'
        return view('students.index', ['students' => $this->students]);
    }

    /**
     * Menampilkan detail satu siswa.
     */
    public function show($studentId)
    {
        // Gunakan collect() dari Laravel untuk mencari data siswa berdasarkan ID.
        // Ini lebih modern daripada array_filter biasa.
        $student = collect($this->students)->firstWhere('id', $studentId);

        // Jika data siswa dengan ID tersebut tidak ditemukan, tampilkan halaman error 404.
        if (!$student) {
            abort(404);
        }

        // Kirim data siswa yang ditemukan ke view 'students.show'
        return view('students.show', ['student' => $student]);
    }
}