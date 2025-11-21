<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MuseoObras_M extends Model
{
    use HasFactory;

    // Si tu tabla se llama 'my_products' en lugar de 'productos'
    protected $table = 'imagenesmuseo'; 

    // Si tu clave primaria se llama 'producto_id' en lugar de 'id'
    protected $primaryKey = 'ID_ImagenMuseo'; 
    
    // Si no usas las marcas de tiempo created_at y updated_at
    public $timestamps = true;
}
