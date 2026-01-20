<?php

namespace Database\Seeders;

use App\Models\Esdeveniments;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EsdevenimentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Esdeveniments::create([
            'nom' => 'Plastica',
            'descripcio' => 'Taller de Plastica al aire lliure',
            'created_at' => '2026-03-23 11:45:47',
        ]);
        Esdeveniments::create([
            'nom' => 'Carniceria',
            'descripcio' => 'Taller de Carniceria a el aula',
            'created_at' => '2026-02-10 11:45:47',
        ]);
        Esdeveniments::create([
            'nom' => 'Informatica',
            'descripcio' => 'Taller de Plastica al terrat',
            'created_at' => '2026-06-24 11:45:47',
        ]);
        Esdeveniments::create([
            'nom' => 'Futbol',
            'descripcio' => 'Taller de Futbol a casa',
            'created_at' => '2026-01-20 11:45:47',
        ]);
    }
}
