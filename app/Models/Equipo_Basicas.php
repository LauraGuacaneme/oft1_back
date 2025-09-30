<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo_Basicas extends Model
{
    use HasFactory;

    protected $table = 'equipos_basicas';
    protected $primaryKey = 'id_equipo';

}
