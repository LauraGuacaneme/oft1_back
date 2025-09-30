<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Equipo_Basicas;

class EquipoBasicasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $data = [
            [
                "id_equipo" => 1,
                "nombre_equipo" => "Equipo1",
                "color_hex" => "#FFDDC1"
            ],
            [
                "id_equipo" => 2,
                "nombre_equipo" => "Equipo2",
                "color_hex" => "#B5EAD7"
            ],
            [
                "id_equipo" => 3,
                "nombre_equipo" => "Equipo3",
                "color_hex" => "#FFC3A0"
            ],
            [
                "id_equipo" => 4,
                "nombre_equipo" => "Equipo4",
                "color_hex" => "#B4E1FF"
            ],
            [
                "id_equipo" => 5,
                "nombre_equipo" => "Equipo5",
                "color_hex" => "#FFD9A3"
            ],
            [
                "id_equipo" => 6,
                "nombre_equipo" => "Equipo6",
                "color_hex" => "#B3D1FF"
            ],
            [
                "id_equipo" => 7,
                "nombre_equipo" => "Equipo7",
                "color_hex" => "#FFC5B7"
            ],
            [
                "id_equipo" => 8,
                "nombre_equipo" => "Equipo8",
                "color_hex" => "#B5D7FF"
            ],
            [
                "id_equipo" => 9,
                "nombre_equipo" => "Equipo9",
                "color_hex" => "#FFDBB3"
            ],
            [
                "id_equipo" => 10,
                "nombre_equipo" => "Equipo10",
                "color_hex" => "#B3E5FF"
            ]
        ];
        

        foreach ($data as $equipo) {
            Equipo_Basicas::create($equipo);
        }
    }
}
