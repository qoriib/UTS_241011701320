<?php

namespace Database\Seeders;

use App\Models\Toy;
use Illuminate\Database\Seeder;

class ToySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Toy::create([
            'name' => 'Lego City Fire Station',
            'age_group' => '6-12 tahun',
            'category' => 'Konstruksi',
            'price' => 750000,
            'image' => 'lego.png',
            'description' => 'Set pemadam kebakaran lengkap dengan mobil dan helikopter.'
        ]);

        Toy::create([
            'name' => 'Boneka Barbie Dreamhouse',
            'age_group' => '5-10 tahun',
            'category' => 'Boneka',
            'price' => 1200000,
            'image' => 'barbie.png',
            'description' => 'Rumah boneka besar dengan furnitur mini.'
        ]);

        Toy::create([
            'name' => 'Mobil Remote Control Supercar',
            'age_group' => '7-12 tahun',
            'category' => 'Kendaraan',
            'price' => 350000,
            'image' => 'remote_car.png',
            'description' => 'Mobil balap remote control dengan baterai isi ulang.'
        ]);

        Toy::create([
            'name' => 'Puzzle Hewan Hutan',
            'age_group' => '3-7 tahun',
            'category' => 'Edukasi',
            'price' => 85000,
            'image' => 'puzzle.png',
            'description' => 'Puzzle kayu edukatif bergambar hewan hutan dengan warna menarik.'
        ]);

        Toy::create([
            'name' => 'Robot Transformer Mecha',
            'age_group' => '8-12 tahun',
            'category' => 'Robotik',
            'price' => 420000,
            'image' => 'transformer.png',
            'description' => 'Mainan robot yang bisa berubah menjadi mobil sport dengan detail realistis.'
        ]);
    }
}
