<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImagenesSubasta_M extends Model
{
    use HasFactory;
    
    protected $table = 'imagenessubasta';
    protected $primaryKey  = 'ID_ObraSubasta';
    public $timestamps = true; //Cuando una tabla no tiene este campo se debe colocar "false"
}
