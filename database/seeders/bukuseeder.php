<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class bukuseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $buku = [
            [
                'judul' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'tahun_terbit' => 1960,
            ],
            [
                'judul' => '1984',
                'author' => 'George Orwell',
                'tahun_terbit' => 1949,
            ],
            [
                'judul' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'tahun_terbit' => 1925,
            ],
        ];
        DB::table('buku')->insert($buku);
    }
}
