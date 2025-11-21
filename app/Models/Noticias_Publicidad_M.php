<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Noticias_Publicidad_M extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'noticias_anuncios';
    protected $primaryKey  = 'ID_N_A';
}
