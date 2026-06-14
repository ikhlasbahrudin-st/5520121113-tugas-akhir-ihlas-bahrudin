<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::insert([
            [
                'category_id' => 1,
                'kode_buku' => 'BK001',
                'judul' => 'Pemrograman Laravel Dasar',
                'penulis' => 'Abdul Kadir',
                'penerbit' => 'Informatika',
                'tahun_terbit' => 2024,
                'stok' => 10,
                'cover' => null,
                'deskripsi' => 'Buku pembelajaran framework Laravel untuk pemula.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'kode_buku' => 'BK002',
                'judul' => 'Basis Data MySQL',
                'penulis' => 'Budi Raharjo',
                'penerbit' => 'Andi Offset',
                'tahun_terbit' => 2023,
                'stok' => 8,
                'cover' => null,
                'deskripsi' => 'Pembelajaran database MySQL dari dasar hingga lanjutan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'kode_buku' => 'BK003',
                'judul' => 'Manajemen Logistik',
                'penulis' => 'Sutarman',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2022,
                'stok' => 5,
                'cover' => null,
                'deskripsi' => 'Konsep manajemen logistik dan supply chain.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'kode_buku' => 'BK004',
                'judul' => 'Supply Chain Management',
                'penulis' => 'Heizer',
                'penerbit' => 'Pearson',
                'tahun_terbit' => 2021,
                'stok' => 7,
                'cover' => null,
                'deskripsi' => 'Buku tentang manajemen rantai pasok modern.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3,
                'kode_buku' => 'BK005',
                'judul' => 'Algoritma dan Struktur Data',
                'penulis' => 'Rinaldi Munir',
                'penerbit' => 'Informatika',
                'tahun_terbit' => 2024,
                'stok' => 12,
                'cover' => null,
                'deskripsi' => 'Pembahasan algoritma dan struktur data.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}