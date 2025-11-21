<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Museo_M extends Model
{
    use HasFactory;

    protected $table = 'museo';
    protected $primaryKey  = 'ID_Exposicion';    
    protected $fillable = [
        'ID_Sala',
        'fechaInicio', 
        'fechaCulmina', 
        'nombreExposicion', 
        'autorExposicion', 
        'TextoEspacio'
    ]; 
    protected $guarded = [
        'ID_Exposicion',
        // 'ID_Sala'
    ];
    protected $casts = [];
    protected $hidden = [];
    public $timestamps = false;
}
