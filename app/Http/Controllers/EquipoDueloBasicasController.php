<?php

namespace App\Http\Controllers;

use App\Models\Equipo_Basicas;
use App\Models\Equipo_Duelo_Basicas;
use Illuminate\Http\Request;

class EquipoDueloBasicasController extends Controller
{
    //
    public function index()
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'Duelo list',
                'data' => Equipo_Duelo_Basicas::all(),
            ], 200);
        } catch (\Throwable $th) {
            throw $th;
        }

    }

    public function duelos()
    {
        try {
            // Utilizamos Eloquent para hacer un join con la tabla Equipo_Basicas y seleccionar el nombre del equipo
            // Utilizamos LEFT JOIN para recuperar todos los duelos, incluso si id_equipo es null
            $duelos = Equipo_Duelo_Basicas::leftJoin('equipos_basicas', 'equipos_duelos_basicas.id_equipo', '=', 'equipos_basicas.id_equipo')
                ->select('equipos_duelos_basicas.*', 'equipos_basicas.nombre_equipo as nombre_equipo', 'equipos_basicas.color_hex as color_equipo')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Duelo list',
                'data' => $duelos,
            ], 200);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function create(Request $request)
    {
        try {
            $duelo = new Equipo_Duelo_Basicas();
            $duelo->id_equipo = $request->id_equipo;
            $duelo->numero_duelo = $request->numero_duelo;
            $duelo->puntaje = $request->puntaje;
            $duelo->save();

            return response()->json([
                'success' => true,
                'message' => 'Duelo created successfully',
                'data' => $duelo,
            ], 201);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function show($id_duelo)
    {
        try {
            $duelo = Equipo_Duelo_Basicas::find($id_duelo);
            return response()->json([
                'success' => true,
                'message' => 'Duelo details',
                'data' => $duelo,
            ], 200);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function update(Request $request, $id_duelo)
{
    try {
        $duelo = Equipo_Duelo_Basicas::find($id_duelo);
        $nombre_equipo = $request->input('nombre_equipo'); // Obtén el nombre del equipo desde la solicitud

        // Si el nombre_equipo es null, establece el id_equipo como null
        if ($nombre_equipo === null) {
            $duelo->id_equipo = null;
        } else {
            // Busca el equipo por nombre
            $equipo = Equipo_Basicas::where('nombre_equipo', $nombre_equipo)->first();

            if (!$equipo) {
                return response()->json([
                    'success' => false,
                    'message' => 'Equipo no encontrado',
                ], 404);
            }

            // Actualiza el duelo con el id_equipo encontrado
            $duelo->id_equipo = $equipo->id_equipo;
        }

        $duelo->numero_duelo = $request->input('numero_duelo');
        $duelo->puntaje = $request->input('puntaje');
        $duelo->save();

        return response()->json([
            'success' => true,
            'message' => 'Duelo actualizado exitosamente',
            'data' => $duelo,
        ], 200);
    } catch (\Throwable $th) {
        throw $th;
    }
}


    public function delete($id_duelo)
    {
        try {
            $duelo = Equipo_Duelo_Basicas::find($id_duelo);

            if (!$duelo) {
                return response()->json([
                    'success' => false,
                    'message' => 'Duelo not found',
                ], 404);
            }

            $duelo->delete();

            return response()->json([
                'success' => true,
                'message' => 'Duelo deleted successfully',
            ], 200);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function primerSorteo(Request $request)
    {
        try {
            $equipos = Equipo_Basicas::all()->shuffle();

            $mitad = $equipos->count() / 2;

            $grupo1 = $equipos->splice(0, $mitad);
            $grupo2 = $equipos;

            foreach ($grupo1 as $key => $equipo) {
                $duelo = Equipo_Duelo_Basicas::find($key + 1);
                $duelo->id_equipo = $equipo->id_equipo;
                $duelo->numero_duelo = 1;
                $duelo->puntaje = 0;
                $duelo->save();
            }

            foreach ($grupo2 as $key => $equipo) {
                $duelo = Equipo_Duelo_Basicas::find($key + 6);
                $duelo->id_equipo = $equipo->id_equipo;
                $duelo->numero_duelo = 2;
                $duelo->puntaje = 0;
                $duelo->save();
            }

            $duelos = Equipo_Duelo_Basicas::whereIn('numero_duelo', [1, 2])->get();
            return response()->json([
                'success' => true,
                'message' => 'Duelo created successfully',
                'data' => $duelos,
            ], 201);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function segundoSorteo(Request $request)
    {
        try {
            $i = 0;
            $num_id = 11;
            $grupoA = Equipo_Duelo_Basicas::whereIn('numero_duelo', [1])->get()->shuffle();
            $minPuntaje = $grupoA->min('puntaje');

            foreach ($grupoA as $key => $equipo) {
                if ($equipo->puntaje > $minPuntaje) {
                    $duelo = Equipo_Duelo_Basicas::find($num_id);
                    $duelo->id_equipo = $equipo->id_equipo;
                    if ($i == 0 || $i == 1) {
                        $duelo->numero_duelo = 3;
                    } else {
                        $duelo->numero_duelo = 4;
                    }
                    $duelo->puntaje = 0;
                    $duelo->save();
                    $i++;
                    $num_id++;
                }
            }

            $grupoB = Equipo_Duelo_Basicas::whereIn('numero_duelo', [2])->get()->shuffle();
            $minPuntaje = $grupoB->min('puntaje');

            foreach ($grupoB as $key => $equipo) {
                if ($equipo->puntaje > $minPuntaje) {
                    $duelo = Equipo_Duelo_Basicas::find($num_id);
                    $duelo->id_equipo = $equipo->id_equipo;
                    if ($i == 4 || $i == 5) {
                        $duelo->numero_duelo = 5;
                    } else {
                        $duelo->numero_duelo = 6;
                    }
                    $duelo->puntaje = 0;
                    $duelo->save();
                    $i++;
                    $num_id++;
                }
            }

            $duelos = Equipo_Duelo_Basicas::whereIn('numero_duelo', [3, 4, 5, 6])->get();
            return response()->json([
                'success' => true,
                'message' => 'Duelos second created successfully',
                'data' => $duelos,
            ], 201);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function fase3(Request $request)
    {
        try {
            for ($i = 0; $i < 4; $i++) {

                $llavepar = Equipo_Duelo_Basicas::whereIn('numero_duelo', [$i + 3])->get();
                $maxpuntaje = $llavepar->max('puntaje');

                // Filtra los registros con el puntaje mínimo
                $llave = $llavepar->where('puntaje', $maxpuntaje);
                // dump($llave);
                foreach ($llave as $key => $equipo) {
                // $llave = $llavepar->where('puntaje', $llave->max('puntaje'));

                $duelo = Equipo_Duelo_Basicas::find($i + 19);
                $duelo->id_equipo = $equipo->id_equipo;

                $duelo->numero_duelo = 7;

                $duelo->puntaje = 0;
                $duelo->save();}
            }

            $duelos = Equipo_Duelo_Basicas::whereIn('numero_duelo', [7])->get();
            return response()->json([
                'success' => true,
                'message' => 'Duelos second created successfully',
                'data' => $duelos,
            ], 201);

        } catch (\Throwable $th) {
            throw $th;

        }
    }
}
