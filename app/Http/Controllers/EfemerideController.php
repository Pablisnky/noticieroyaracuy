<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Efemerides_M;

use App\Traits\ContactoMovil;

class EfemerideController extends Controller
{
    use ContactoMovil; //Traits 
    
    public function __invoke(){ 
        
        date_default_timezone_set("America/Caracas");
        $Hoy = date("Y-m-d"); 
        
        //consulta la efemeride de hoy
        $Efemeride = Efemerides_M::
            select('titulo','contenido','fecha','nombre_ImagenEfemeride')
            ->where('fecha','=', $Hoy)
            ->join('imagenesefemerides', 'efemeride.ID_Efemeride','=','imagenesefemerides.ID_Efemeride') 
            ->orderBy('efemeride.ID_Efemeride', 'desc')
            ->get();
            // echo gettype($Efemeride);
            // return $Efemeride;
            
        // Solicita el telefono de contacto del administrador del portal
        $TelefonoContacto = $this->cellphone();
        // return $TelefonoContacto;

        return view('efemeride_V', [
            'efemerideHoy' => $Efemeride,    
            'telefonoContacto' => $TelefonoContacto
            ]
        );
    }
}
