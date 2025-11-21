<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subasta_M extends Model
{
    use HasFactory;

    protected $table = 'subasta';
    protected $primaryKey  = 'ID_Subasta'; 
       
    protected $fillable = [ 
        'nombreSubasta',
        'descripcionSubasta',
        'fechaInicioSubasta', 
        'fechaCulminaSubasta', 
    ]; 
    
    public $timestamps = true;

    // se declara la relacion con la tabla imagenesubasta -1:M
    public function obras()
    {
        // Una Subasta tiene muchos registros en ImagenesSubasta_M.
        return $this->hasMany(ImagenesSubasta_M::class, 'ID_Subasta');
    }
}
