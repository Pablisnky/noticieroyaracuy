<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Noticias_M;

use App\Traits\ContactoMovil;
use Illuminate\View\View;

class CentroArteController extends Controller
{
    use ContactoMovil; //Traits 

    // Muestra la pagina principal del centro de arte  : View
    public function index()
    {   
        // Se CONSULTA las noticias del CLey en BD
        // $NoticiasCley = Noticias_M::
        //     select('noticias.ID_Noticia','titulo','subtitulo','municipio','secciones.ID_Seccion','seccion', 'portada','nombre_imagenNoticia','fecha','fuente')
        //     ->join('imagenes', 'noticias.ID_Noticia','=','imagenes.ID_Noticia') 
        //     ->join('noticias_secciones', 'noticias.ID_Noticia','=','noticias_secciones.ID_Noticia') 
        //     ->join('secciones', 'noticias_secciones.ID_Seccion','=','secciones.ID_Seccion') 
        //     ->where('Institucion','=', 'Cley')
        //     ->where('ImagenPrincipal','=', 1)                
        //     ->orderBy('fecha', 'desc')
        //     ->get();
            // return $NoticiasCley; 

        // Solicita el telefono de contacto del administrador del portal
        $TelefonoContacto = $this->cellphone();
        // return $TelefonoContacto;

        return view('centroArte.centroArte_V', [
            // 'noticiasCley' => $NoticiasCley,         
            'telefonoContacto' => $TelefonoContacto
            ]
        ); 
    }
}
