<?php

namespace App\Http\Controllers;

use App\Models\Administrador_M;
use App\Models\Equipo_M;
use Illuminate\Http\Request;

use App\Traits\ContactoMovil;

class ADNController extends Controller
{
    use ContactoMovil; //Traits

    public function __invoke()
    {
        // Se CONSULTA los miembros del equipo
        $Founder = Administrador_M::
            select('correoAdmin','nombreAdmin','apellidoAdmin','telefonoAdmin','imagenPerfilAdmin','cargoAdmin')
            ->whereIn('ID_Administrador', [1,2,3])               
            ->orderBy('ID_Administrador', 'desc')
            ->get();
            // echo gettype($Founder);
            // return $Founder;
            
        $Equipo = Equipo_M::
            all();
            // echo gettype($Founder);
            // return $Equipo;
            
        // Solicita en el Traits el numero telefonico de contacto
        $TelefonoContacto = $this->cellphone();
        // return $TelefonoContacto;

        return view('/nuestroADN_V', [
            'founder' => $Founder,     
            'equipo' => $Equipo,      
            'telefonoContacto' => $TelefonoContacto
        ]); 
    }
}
