<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class TamuSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID'); // Pakai data orang Indonesia

        // Kita bikin 50 Data Tamu Palsu
        for($i = 1; $i <= 50; $i++){
            
            // Simulasi tanggal acak (antara 1 bulan lalu sampai sekarang)
            $tgl = $faker->dateTimeBetween('-1 month', 'now');

            DB::table('pesans')->insert([
                'nama' => $faker->name,
                'ucapan' => $faker->sentence(10), // Kalimat acak 10 kata
                'balasan' => $faker->boolean(30) ? 'Terima kasih sudah datang ya!' : null, // 30% peluang sudah dibalas
                'foto' => null, // Foto kosong dulu biar gak ribet
                'created_at' => $tgl,
                'updated_at' => $tgl,
            ]);
        }
    }
}