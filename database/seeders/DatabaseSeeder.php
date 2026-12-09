<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::updateOrCreate(
            ['nim' => '24010110185'],
            [
                'nama' => 'Zagita Suci Rahmadani',
                'deskripsi' => '24010110185 merupakan master dari UTS ini dengan tugas membuat front-end dan mengirimkannya ke grup',
                'foto' => 'zagita-suci-rahmadani.jpg',
            ]
        );

        Mahasiswa::updateOrCreate(
            ['nim' => '24010110174'],
            [
                'nama' => 'Lalu Muhammad Arya Nanda',
                'deskripsi' => 'Dengan NIM 24010110174 merupakan pegawai dan mempunyai tugas mengerjakan back-end pada UTS ini',
                'foto' => 'lalu-muhammad-arya-nanda.jpg',
            ]
        );
    }
}