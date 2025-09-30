<?php

namespace Database\Factories;

use App\Models\Equipo_Basicas;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Equipo>
 */
class Equipo_BasicasFactory extends Factory
{
    
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Equipo_Basicas::class;

    private static $numeroEquipo = 1;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $nombreEquipo = 'Equipo ' . self::$numeroEquipo;
        
        // Incrementar el número de equipo para la próxima llamada al factory
        self::$numeroEquipo++;

        return [
            //
            'nombre_equipo' => $nombreEquipo,
            'color_hex' => $this->faker->randomElement(['#000000', '#FFFFFF', '#FF0000', '#00FF00', '#0000FF', '#FFFF00', '#00FFFF', '#FF00FF'])
        ];
    }
}
