<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

use App\Services\museo_SQL_MuestraSalas;
use Illuminate\Routing\Controller;
use App\Models\Museo_M; 
use App\Models\MuseoObras_M;

use App\Traits\ContactoMovil;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MuseoController extends Controller
{
    use ContactoMovil; //Traits 
    
    private $TelefonoContacto;
    protected $dataService;
    
    public function __construct(museo_SQL_MuestraSalas $dataService){  

        // Solicita en el Traits el numero telefonico de contacto, cuando se hace en el constucctor esta disponible para todos los metodos que soliciten la variable $this->TelefonoContacto
        $this->TelefonoContacto = $this->cellphone(); 

        $this->dataService = $dataService;
    }

    // Muestra todas las salas del museo 
    public function index(): View
    {           
        // Se CONSULTA la muestra de cada una de las salas, el Lobby siempre debe estar de primero si existen obras,esta consulta por ser compleja se hace por medio de una clase de servicios en el directorio App/Services       
        // El servicio maneja internamente si se ejecuta la consulta o se usa el caché.
        $Salas = $this->dataService->getComplexData();
        // return $Salas;
            
        // Se CONSULTA la imagen principal de las Salas en BD
        $ImagenPrincipal = MuseoObras_M::
            select('ID_Exposicion','ID_Sala','NombreArchivoImagenSala')
            ->where('imagenPrincipal','=', 1)
            ->get();
            // return $ImagenSalas; 

        // Solicita en el Traits el numero telefonico de contacto
        // $TelefonoContacto = $this->cellphone();
        // // return $TelefonoContacto; 

        return view('centroArte.museo.museo_V', [            
            'salas' => $Salas,
            'imagenPrincipal' => $ImagenPrincipal,
            'telefonoContacto' => $this->TelefonoContacto
            ]
        ); 
    }
    
    // Muestra la información general de la sala y el texto de sala 
    public function sala($ID_Exposicion): View
    {                   
        // Se CONSULTA la muestra de cada una de las salas, el Lobby siempre debe estar de primero si existen obras,esta consulta por ser compleja se hace por medio de una clase de servicios en el directorio App/Services       
        // El servicio maneja internamente si se ejecuta la consulta o se usa el caché.
        $NroObras = $this->dataService->getComplexData();
        // return $NroObras;

        // Consulta la información general de la exposicion en una sala
        $Muestra = Museo_M::
            select('ID_Exposicion','ID_Sala','nombreExposicion','autorExposicion','fechaInicio','fechaCulmina','tituloTextoSala','texto_rrss')
            ->where('ID_Exposicion', '=', $ID_Exposicion)
            ->first();      
            // return $Muestra;

        // Se cambia el formato de la fecha para mostrar en la vista
        $Fechas_Inicio = \Carbon\Carbon::parse(strtotime($Muestra['fechaInicio']))->format('d-m-Y');
        $Fechas_Culmina = \Carbon\Carbon::parse(strtotime($Muestra['fechaCulmina']))->format('d-m-Y');

        // Se vuelve a introducir la fecha con nuevo formato en el array
        $Muestra['fechaInicio'] = $Fechas_Inicio;
        $Muestra['fechaCulmina'] = $Fechas_Culmina;

        // Se CONSULTA la imagen principal de la Sala en BD
        $ImagenPrincipal = MuseoObras_M::
            select('ID_Exposicion','NombreArchivoImagenSala')
            ->where('ID_Exposicion','=', $ID_Exposicion)
            ->where('imagenPrincipal','=', 1)
            ->first();
            // return $ImagenPrincipal;         
         
        // ---------------------------------------------------------------------------
        // Recupera la ubicacion del archivo de texto de sala
        $Ubicacion_archivo = 'textoSala/TextoSala_' . $ID_Exposicion . '.txt';

        // El carácter de salto de línea se añade.
        $Salto_de_pagina = "\n\n";

        // Se lee y btiene el contenido del archivo
        $TextoSala = Storage::get($Ubicacion_archivo);   
        // return $TextoSala;     

        // B. Comprobar si el archivo *termina* con la secuencia de salto de página.
        if (str_ends_with($TextoSala, $Salto_de_pagina) == false) {
            // C. Si no existe, lo insertamos.            
            // Se Utiliza el método 'append' de la fachada Storage para añadir contenido.
            Storage::append($Ubicacion_archivo, $Salto_de_pagina);
        }
       
        // ---------------------------------------------------------------------------

        // Se pasa el nombre de la sala para diferenciar del lobby
        switch ($Muestra->ID_Sala) {
            case '1':
                $Sala = 'Sala 1';
                break;
            case '2':
                $Sala = 'Sala 2';
                break;
            case '3':
                $Sala = 'Sala 3';
                break;
            case '4':
                $Sala = 'Sala 4';
                break;
            case '5':
                $Sala = 'Lobby';
                break;
        }

        return view('centroArte.museo.sala_V', [
            'muestra' => $Muestra,
            'id_exposicion' => $ID_Exposicion,
            'imagenPrincipal' => $ImagenPrincipal, 
            'sala' => $Sala,
            'telefonoContacto' => $this->TelefonoContacto,
            'nroObras' => $NroObras,
            'textoSala' => $TextoSala
            ]
        );  
    }

    // Muestra todas las obras que hay dentro de una sala 
    public function muestraSala($ID_Exposicion): View
    {                   
        // Consulta la información general de la exposicion en una sala
        $Muestra = Museo_M::
            select('ID_Exposicion','ID_Sala','nombreExposicion','autorExposicion')
            ->where('ID_Exposicion', '=', $ID_Exposicion)
            ->first();      
            // return $Muestra;
            
        // Consulta las obras de una exposicion en una sala
        $ObrasSala = MuseoObras_M::
            select('ID_ImagenMuseo','ID_Exposicion','ID_Sala','NombreArchivoImagenSala','nombreImagenSala','lote')
            ->where('ID_Exposicion', '=', $ID_Exposicion)                
            ->orderBy('created_at', 'desc')        
            ->get();      
            // return $Obras;

        // Se CONSULTA las colecciones de la sala por lotes para mostra cada lote separado
        $LotesSala = MuseoObras_M::
            select('lote')
            ->distinct()
            ->where('ID_Exposicion','=', $ID_Exposicion)
            ->get();
            // return $LotesSala;

        // Se pasa el nombre de la sala para diferenciar del lobby
        switch ($Muestra['ID_Sala']) {
            case '1':
                $Sala = 'Sala 1';
                break;
            case '2':
                $Sala = 'Sala 2';
                break;
            case '3':
                $Sala = 'Sala 3';
                break;
            case '4':
                $Sala = 'Sala 4';
                break;
            case '5':
                $Sala = 'Lobby';
                break;
        }

        return view('centroArte.museo.obrasEnSala_V', [
            'muestra' => $Muestra,
            'obasSala' => $ObrasSala,
            'lotesSala' => $LotesSala, 
            'sala' => $Sala
            ]
        );  
    }
    
    // Muestra el detalle de una obra especifica de una sala especifica 
    public function detalleObraSalaMuseo($ID_Sala, $ID_Obra): View
    {          
        
        //CONSULTA los detalles de la obra seleccionada
        $Detalle_Obra = MuseoObras_M::
            select('museo.ID_Sala','imagenesmuseo.ID_Exposicion','ID_ImagenMuseo','nombreImagenSala','anioImagenSala','coleccionImagenSala','descripcionImagenSala','tecnicaImagenSala','medidaImagenSala','autorObraSala','nombreExposicion','NombreArchivoImagenSala')
            ->join('museo','imagenesmuseo.ID_Exposicion','=','museo.ID_Exposicion') 
            ->where('ID_ImagenMuseo','=', $ID_Obra)
            ->first();
            // echo gettype($Detalle_Obra) . '<br>';
            // return $Detalle_Obra;
        
        return view('centroArte.museo.detalleObraMuseo_V', [
            'detalleObra' => $Detalle_Obra,
            ]
        );
    }
    
    // recorre obra a obra en un slider segun la sala seleccionada
    public function diapositivaObra($ID_Obra, $ID_Exposicion, $Recorrido):View
    {
        // echo $ID_Obra . '<br>';
        // echo $ID_Exposicion . '<br>';
        // echo $Recorrido;
        // exit;

        if($Recorrido == 'Retroceder'){
            // CONSULTA el nombre de la imagen anterior que se va amostrar en detalle
            $DiapositivaObra = MuseoObras_M::
                select('ID_Sala','ID_ImagenMuseo','nombreImagenSala','anioImagenSala','coleccionImagenSala','descripcionImagenSala','medidaImagenSala','tecnicaImagenSala','NombreArchivoImagenSala','lote','autorObraSala')
                ->where('ID_ImagenMuseo','<', $ID_Obra)
                ->where('ID_Exposicion','=', $ID_Exposicion) 
                ->orderBy('ID_ImagenMuseo', 'desc')->limit(1) 
                ->first();
                // echo gettype($DiapositivaObra) . '<br>';
                // return $DiapositivaObra;
        }
        else if($Recorrido == 'Avanzar'){
            // CONSULTA el nombre de la imagen posterior que se va amostrar en detalle
            
            // Obtén el objeto de la obra actual para extraer su Lote
            $obra_actual = MuseoObras_M::where('ID_ImagenMuseo', $ID_Obra)->first();
            $Lote_Actual = $obra_actual->lote;

            $DiapositivaObra = MuseoObras_M::
                select('ID_Sala','ID_ImagenMuseo','nombreImagenSala','anioImagenSala','coleccionImagenSala','descripcionImagenSala','medidaImagenSala','tecnicaImagenSala','NombreArchivoImagenSala','autorObraSala')
                ->where('ID_Exposicion','=', $ID_Exposicion) 
                // Condición OR:
                ->where(function ($query) use ($Lote_Actual, $ID_Obra) {
                    // Opción A: Es el mismo lote, pero el ID es mayor
                    $query->where('lote', $Lote_Actual)
                        ->where('ID_ImagenMuseo', '>', $ID_Obra);
                        
                    // Opción B: Es un lote superior (el siguiente)
                    $query->orWhere('lote', '>', $Lote_Actual);
                })                 
                ->orderBy('lote','asc')              
                ->orderBy('ID_ImagenMuseo','asc')
                ->limit(1)
                ->first();
                // echo gettype($DiapositivaObra) . '<br>';
                // return $DiapositivaObra;
        }
                    
        // Se visualizan las imagenes de la sala como diapositivas
        if($DiapositivaObra != null){
            return view('ajax.A_detalleObraMuseo_V', [
                'diapositivaObra' => $DiapositivaObra,
                'id_exposicion' => $ID_Exposicion
            ]); 		
        }
        // Cuando el slider llega a un extremo
        else{ 
            // CONSULTA cual es el ultimo ID_ImagenMuseo de la tabla "imagenesmuseo" de una coleccion especifica
            $UltimoID_Obra = MuseoObras_M::
                select('museo.ID_Sala','ID_ImagenMuseo','nombreImagenSala','anioImagenSala','coleccionImagenSala','descripcionImagenSala','medidaImagenSala','tecnicaImagenSala','NombreArchivoImagenSala')
                ->join('museo', 'museo.ID_Exposicion','=','imagenesmuseo.ID_Exposicion') 
                ->where('museo.ID_Exposicion','=', $ID_Exposicion)                
                ->orderBy('ID_ImagenMuseo', 'desc')->limit(1)
                ->first();
                // echo gettype($UltimoID_Obra) . '<br>';
                // return $UltimoID_Obra;

            // CONSULTA cual es el primer ID_Obra de la tabla "imagenesmuseo" de una coleccion especifica
            $PrimerID_Obra = MuseoObras_M::
                select('museo.ID_Sala','ID_ImagenMuseo','nombreImagenSala','anioImagenSala','coleccionImagenSala','descripcionImagenSala','medidaImagenSala','tecnicaImagenSala','NombreArchivoImagenSala')
                ->join('museo', 'museo.ID_Exposicion','=','imagenesmuseo.ID_Exposicion') 
                ->where('museo.ID_Exposicion','=', $ID_Exposicion)                
                ->orderBy('ID_ImagenMuseo')->limit(1)
                ->first();
                // echo gettype($PrimerID_Obra) . '<br>';
                // return $PrimerID_Obra;

            // CONSULTA el nombre de la imagen que se va amostrar en detalle
            $DiapositivaObra = MuseoObras_M::
                select('museo.ID_Sala','ID_ImagenMuseo','nombreImagenSala','anioImagenSala','coleccionImagenSala','descripcionImagenSala','medidaImagenSala','tecnicaImagenSala','NombreArchivoImagenSala')
                ->join('museo', 'museo.ID_Exposicion','=','imagenesmuseo.ID_Exposicion') 
                ->where('ID_ImagenMuseo','=', $ID_Obra)   
                ->first();
                // echo gettype($DiapositivaObra) . '<br>';
                // return $DiapositivaObra;

            // Si llega al extremo de lado derecho
            if($UltimoID_Obra->ID_ImagenMuseo == $DiapositivaObra->ID_ImagenMuseo){
                
                //Se reconstruye el array $Datos para cambiar el ID_ImagenMuseo que se debe enviar
                $DiapositivaObra->ID_ImagenMuseo = $PrimerID_Obra->ID_ImagenMuseo;

                return view('ajax.A_detalleObraMuseo_V', [
                    'diapositivaObra' => $PrimerID_Obra,
                    'primerID_Obra' => $PrimerID_Obra, 	
                    'id_exposicion' => $ID_Exposicion
                ]); 	
            }
            // Si llega al extremo de lado izquierdo
            else if($PrimerID_Obra->ID_ImagenMuseo == $DiapositivaObra->ID_ImagenMuseo){

                return view('ajax.A_detalleObraMuseo_V', [
                    'diapositivaObra' => $UltimoID_Obra,
                    'primerID_Obra' => $UltimoID_Obra,	
                    'id_exposicion' => $ID_Exposicion
                ]); 	
            }
        }
    } 
}