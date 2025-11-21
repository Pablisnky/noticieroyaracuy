<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;

class PanelAdministradorController extends Controller
{
    public function index(): View
    {                   
        // Se cambian los nombres a las sesiones creadas en loginControler 
        $NombrePeriodista = session('nombreAdministrador');
        $ApellidoPeriodista = session('apellidoAdministrador');
        $ID_Periodista = session('id_administrador');

        session(['nombrePeriodista' => $NombrePeriodista]);
        session(['apellidoPeriodista' => $ApellidoPeriodista]); 
        session(['id_periodista' =>  $ID_Periodista]); 

        return view('panel/administrador/administrador_V');       
    }
}