<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Equipo_Duelo_Basicas;

class EquipoDueloBasicasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $data = [
            [
                "id_equipo_duelo" => 1,
                "numero_duelo" => 1,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 2,
                "numero_duelo" => 1,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 3,
                "numero_duelo" => 1,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 4,
                "numero_duelo" => 1,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 5,
                "numero_duelo" => 1,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 6,
                "numero_duelo" => 2,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 7,
                "numero_duelo" => 2,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 8,
                "numero_duelo" => 2,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 9,
                "numero_duelo" => 2,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 10,
                "numero_duelo" => 2,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 11,
                "numero_duelo" => 3,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 12,
                "numero_duelo" => 3,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 13,
                "numero_duelo" => 4,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 14,
                "numero_duelo" => 4,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 15,
                "numero_duelo" => 5,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 16,
                "numero_duelo" => 5,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 17,
                "numero_duelo" => 6,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 18,
                "numero_duelo" => 6,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 19,
                "numero_duelo" => 7,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 20,
                "numero_duelo" => 7,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 21,
                "numero_duelo" => 7,
                "puntaje" => null
            ],
            [
                "id_equipo_duelo" => 22,
                "numero_duelo" => 7,
                "puntaje" => null
            ]
        ];
        

        foreach ($data as $equipo) {
            Equipo_Duelo_Basicas::create($equipo);
        }
    }
}
