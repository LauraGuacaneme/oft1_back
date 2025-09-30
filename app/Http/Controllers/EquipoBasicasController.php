<?php

namespace App\Http\Controllers;
use App\Models\Equipo_Basicas;

use Illuminate\Http\Request;

class EquipoBasicasController extends Controller
{
    //
    public function index()
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'Equipo list',
                'data' => Equipo_Basicas::all()
            ], 200);
        } catch (\Throwable $th) {
            throw $th;
        }
        
    }

    public function create(Request $request)
    {
        try {
            $equipo = new Equipo_Basicas();
            $equipo->nombre_equipo = $request->nombre_equipo;
            $equipo->color_hex = $request->color_hex;
            $equipo->save();

            return response()->json([
                'success' => true,
                'message' => 'Equipo created successfully',
                'data' => $equipo
            ], 201);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function show($id_equipo){
        try {
            $equipo = Equipo_Basicas::find($id_equipo);
            return response()->json([
                'success' => true,
                'message' => 'Equipo details',
                'data' => $equipo
            ], 200);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function update(Request $request, $id_equipo){
        try {
            $equipo = Equipo_Basicas::find($id_equipo);
            $equipo->nombre_equipo = $request->input('nombre_equipo');
            $equipo->save();

            return response()->json([
                'success' => true,
                'message' => 'Equipo updated successfully',
                'data' => $equipo
            ], 200);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
