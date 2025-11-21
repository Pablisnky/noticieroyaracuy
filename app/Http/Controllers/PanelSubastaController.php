<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\Models\Subasta_M;
use App\Models\ImagenesSubasta_M;

use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

use App\Traits\ServidorUse;
use App\Traits\Comprimir_Imagen;

use Carbon\Carbon;

class PanelSubastaController extends Controller
{
    use ServidorUse; //Traits
    use Comprimir_Imagen; //Traits
    
    private $Comprimir;
    private $Servidor;
    
    // Muestra todas las subasta  
    public function index(): View
    {      
        // consulta la cantidad de obras publicadas en la subasta
        // $CantidadObras = ImagenesSubasta_M::
        //     selectRaw('COUNT("ID_Obra") AS cantidadObras')  
        //     ->get();      
            // return $CantidadObras;

        // Consulta las subasta publicadas
        $Subastas = Subasta_M::
            select('subasta.ID_Subasta','fechaInicioSubasta','fechaCulminaSubasta','NombreArchivoObraSubasta')
            ->join('imagenessubasta','subasta.ID_Subasta','=','imagenessubasta.ID_Subasta')
            ->where('imagenPrincipalSubasta','=', 1)
            ->get();      
            // return $Subastas;
       
            return view('panel/subasta/panelSubasta_V', [
                'subastas' => $Subastas 
            ]); 
    }

    // Muestra todas las obras de una subasta especifica 
    public function verSubasta($ID_Subasta): View 
    {
        // Consulta datos generales de una subasta especifica
        $Subasta = Subasta_M::
            select('ID_Subasta','nombreSubasta','fechaInicioSubasta','fechaCulminaSubasta','descripcionSubasta')
            ->where('ID_Subasta', '=', $ID_Subasta)
            ->first();      
            // return $Subasta;

        // Consulta detalles de obras publicadas en una subasta
        $Obras = ImagenesSubasta_M::
            select('ID_Subasta','ID_ObraSubasta','nombreObraSubasta','autorObraSubasta','NombreArchivoObraSubasta','anioObraSubasta','tecnicaObraSubasta','precioObraSubasta','medidaObraSubasta','coleccionObraSubasta')
            ->where('ID_Subasta', '=', $ID_Subasta)
            ->get();      
            // return $Obras;

        return view('panel/subasta/panelSubasta_obras_V', [
                'subasta' => $Subasta,
                'obras' => $Obras,
            ]);
    }
    
    // Muestra el formulario para abrir una nueva subasta 
    public function abrirSubasta(): View 
    {
        return view('panel/subasta/panelSubasta_abirSubasta_V'); 
    }

    // Muestra el formulario donde se carga una nueva obra a la subasta
    public function CargarObras($ID_Subasta): View
    {  
        return view('panel/subasta/panelSubasta_agregar_obra_V', [
            'id_subasta' => $ID_Subasta
        ]);
    }

    // Muestra formulario para actualizar una obra especifica 
    public function actualizarObra($ID_Obra): View
    {

        // CONSULTA los datos de una obra especifica
        $Obra = ImagenesSubasta_M::
            all()
            ->where('ID_ObraSubasta', '=', $ID_Obra)
            ->first();      
            // return $Obra;
                    
        return view('panel/subasta/panelSubasta_actualizar_obra_V', [
            'obra' => $Obra
        ]);
    }

    // public function recepcionObras():View
    // {
        
    //     return view('panel/subasta/panelSubasta_recepcionObras_V');
    // }

// *******************************************************************************************
// *******************************************************************************************
// *******************************************************************************************
// *******************************************************************************************
    
    // Recibe los datos de una nueva subasta 
    public function recibeSubasta(Request $Request): RedirectResponse
    {        
        // Recibe datos de la subasta que se va a cargar
        $RecibeSubasta = [
            'nombreSubasta' => $Request->input('nombreSubasta'),
            'descripcionSubasta' => $Request->input('descripciónSubasta'),
            'fechaInicioSubasta' => $Request->input('fechaInicio'),
            'fechaCulminaSubasta' => $Request->input('fechaCulmina')
        ];       
        // return $RecibeSubasta; 

        // Se cambia el formato a ambas fechas para introducirlas a la BD $fecha->format('H:i');
        $FechaInicio = Carbon::parse(strtotime($RecibeSubasta['fechaInicioSubasta']))->format('Y/m/d');
        $FechaCulmina = Carbon::parse(strtotime($RecibeSubasta['fechaCulminaSubasta']))->format('Y/m/d');
        // return $FechaCulmina;

        // Se actualiza el formato de las fechas dentro del array $RecibeSubasta
        $RecibeSubasta['fechaInicioSubasta'] = $FechaInicio;
        $RecibeSubasta['fechaCulminaSubasta'] = $FechaCulmina;
        // return $RecibeSubasta;

        // Se INSERTA los datos de la subasta en BD y devuelve el ID_Subasta generado
        $NuevoInsert = Subasta_M::create($RecibeSubasta);
        $ID_Subasta = $NuevoInsert->ID_Subasta ;
        // return $ID_Subasta;

        // se asigna una imagen por defecto para mostrar la sala, usando el Constructor de Consultas (DB):
        DB::table('imagenessubasta')->insert([
            'ID_Subasta' => $ID_Subasta,
            'nombreObraSubasta' => 'valorPorDefecto',
            'autorObraSubasta' => 'valorPorDefecto',
            'tecnicaObraSubasta' => 'valorPorDefecto',
            'medidaObraSubasta' => 'valorPorDefecto',
            'anioObraSubasta' => date('Y'),
            'coleccionObraSubasta' => 'valorPorDefecto',
            'descripcionObraSubasta' => 'valorPorDefecto',
            'imagenPrincipalSubasta' => 1,
            'NombreArchivoObraSubasta' => 'imagen.png',
            'tipoArchivoObraSubasta' => 'PorDefecto',
            'tamanioArchivoObraSubasta' => 'PorDefecto',
            'autenticidadObraSubasta' => 0,
            'precioObraSubasta' => 0,
            'incrementoObraSubasta' => 0,
            // Laravel no gestiona automáticamente timestamps con DB::table,
            // se deben añadir sus valores manualmente
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Se especifica la ruta donde se guardaran las obras de la subasta recien creada  
        if($this->Servidor == 'Remoto'){  
            $Patch = $_SERVER['DOCUMENT_ROOT'] . '/images/centroArte/subasta/subasta_' . $ID_Subasta . '/'; 
        }
        else{// usar en local                    
            $CarpetaObras = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/centroArte/subasta/subasta_' . $ID_Subasta;
        }

        //Se crea el directorio (sino existe) donde iran las obras de la subasta
        if(!file_exists($CarpetaObras)){
            mkdir($CarpetaObras, 0777, true);
        } 

        // Se inserta dentro del directorio recien creado el achivo imagen.png que sera la imagen por defecto mientras la subasta no tiene obras cargadas  
        if($this->Servidor == 'Remoto'){   
            $Directorio_origen = $_SERVER['DOCUMENT_ROOT'] . '/images/';
        }
        else{   // usar en local      
            $Directorio_origen = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/'; 
        }     
 
        // se guarda la imagen por defecto para subastas recien creadas
        $Nombre_archivo = 'imagen.png';
        $Origen = $Directorio_origen . $Nombre_archivo;
        $Destino = $CarpetaObras . '/' . $Nombre_archivo; // Le damos un nuevo nombre
        copy($Origen, $Destino);
        return redirect()->route("VerSubasta", ['id_subasta' => $ID_Subasta]);
        die();
    }

    // recibe el formulario que cargar una obra a la subasta  
    public function recibeObraAGregar(Request $Request): RedirectResponse
    {

        // Recibe datos de la obra que se va a cargar a la subasta
        $RecibeObra = [
            'id_subasta' => $Request->input('id_subasta'),
            'nombreObra' => $Request->input('nombreObra'),
            'autorObra' => $Request->input('autorObra'), 
            'descripcionObra' => $Request->input('descripcionObra'),
            'dimensionesObra' => $Request->input('dimensionesObra'), 
            'anioObra' => $Request->input('anioObra'),
            'tecnicaObra' => $Request->input('tecnicaObra'),
            'precioObra' => $Request->input('precioObra'),
            'incrementoObra' => $Request->input('incrementoObra'),
            'coleccionObra' => $Request->input('coleccionObra'), 
            'ImagenPrincipal' => $Request->input('imagenPrincipal')
        ];

        // echo 'Servidor = ' .  $this->Servidor;
        // echo '<pre>';
        // print_r($RecibeObra);   
        // echo '</pre>';
        // exit;

        //********************************************************
        //Las siguientes consultas se deben realizar por medio de Transacciones BD


        //IMAGEN OBRA
        //********************************************************
        //Si se selecionó alguna imagen entra
        if (isset($_FILES['imagenObra']) && $_FILES['imagenObra']["name"] != '') {
            $nombre_ArchivoImagenObra = $_FILES['imagenObra']['name'];
            $tipo_ArchivoImagenObra = $_FILES['imagenObra']['type'];
            $tamanio_ArchivoImagenObra = $_FILES['imagenObra']['size'];
            $Ruta_Temporal_ArchivoImagenObra = $_FILES['imagenObra']['tmp_name'];

            // echo 'Nombre de la imagen = ' . $nombre_ArchivoImagenObra . '<br>';
            // echo 'Tipo de archivo = ' .$tipo_imagenObra .  '<br>';
            // echo 'Tamaño = ' . $tamanio_imagenObra . '<br>';
            // echo 'Archivo temporal = ' . $Ruta_Temporal_imagenObra . '<br>';
            // exit();
            
            // Quitar de la cadena del nombre de la imagen todo lo que no sean números, letras o puntos
            $nombre_ArchivoImagenObra = preg_replace('([^A-Za-z0-9.])', '', $nombre_ArchivoImagenObra);

            // Se coloca nuumero randon al principio del nombrde de la imagen para evitar que existan imagenes duplicadas
            $nombre_ArchivoImagenObra = mt_rand() . '_' . $nombre_ArchivoImagenObra;

            // Se INSERTA los datos de la obra en BD
            ImagenesSubasta_M::insert(
                ['ID_Subasta' => $RecibeObra['id_subasta'], 
                'nombreObraSubasta' => $RecibeObra['nombreObra'],
                'autorObraSubasta' => $RecibeObra['autorObra'],
                'medidaObraSubasta' => $RecibeObra['dimensionesObra'], 
                'coleccionObraSubasta' => $RecibeObra['coleccionObra'],
                'tecnicaObraSubasta' => $RecibeObra['tecnicaObra'],
                'imagenPrincipalSubasta' => $RecibeObra['ImagenPrincipal'], 
                'descripcionObraSubasta' => $RecibeObra['descripcionObra'],   
                'anioObraSubasta' => $RecibeObra['anioObra'],
                'precioObraSubasta' => $RecibeObra['precioObra'],
                'incrementoObraSubasta' => $RecibeObra['incrementoObra'],
                'NombreArchivoObraSubasta' => $nombre_ArchivoImagenObra,
                'tipoArchivoObraSubasta' => $tipo_ArchivoImagenObra,
                'tamanioArchivoObraSubasta' => $tamanio_ArchivoImagenObra,
                ]
            );

            // INSERTA LA IMAGEN DE LA OBRA EN SERVIDOR  
            // se comprime y se inserta el archivo en el directorio de servidor                    
            $BanderaImgSec = 'ImagenSubasta';
            // metodo en Traits Comprimir_imagen
            $this->imagen_comprimir($BanderaImgSec, $this->Servidor, $nombre_ArchivoImagenObra, $tipo_ArchivoImagenObra, $tamanio_ArchivoImagenObra, $Ruta_Temporal_ArchivoImagenObra, 0, 0, 0, 0, $RecibeObra['id_subasta']);
        }
        else{// si no se selecciono ninguna imagen principal
            echo 'Es necesario mostrar una imagen de la obra ';
            echo "<a href='javascript: history.go(-1)'>Regresar</a>";
            exit();
        }
         
        return redirect()->route("VerSubasta", ['id_subasta' => $RecibeObra['id_subasta']]);
        die();
    }

    // recibe el formulario que actualiza una obra de subasta  : RedirectResponse
    public function recibe_actualizarObra(Request $Request)
    {
        // Recibe datos de la obra subastadaque se va a actualizar
        $RecibeActualizacion = [
            'id_subasta' => $Request->input('id_subasta'),
            'id_obraSubasta' => $Request->input('id_obraSubasta'),
            'nombreObra' => $Request->input('nombreObra'),
            'autorObra' => $Request->input('autorObra'),
            'dimensionesObra' => $Request->input('dimensionesObra'),
            'anioObra' => $Request->input('anioObra'),
            'tecnicaObra' => $Request->input('tecnicaObra'),
            'ImagenPrincipal' => $Request->input('imagenPrincipal'), 
            'precioObra' => $Request->input('precioObra'),
            'incrementoObra' => $Request->input('incrementoObra'),
            'coleccionObra' => $Request->input('coleccionObra')
        ];
        // return $RecibeActualizacion;

        // Se ACTUALIZA los datos de la obra
        ImagenesSubasta_M::
        where('ID_ObraSubasta', $RecibeActualizacion['id_obraSubasta'])
        ->update(['nombreObraSubasta' => $RecibeActualizacion['nombreObra'],
                'autorObraSubasta' => $RecibeActualizacion['autorObra'],
                'medidaObraSubasta' => $RecibeActualizacion['dimensionesObra'],
                'anioObraSubasta' => $RecibeActualizacion['anioObra'],
                'tecnicaObraSubasta' => $RecibeActualizacion['tecnicaObra'], 
                'precioObraSubasta' => $RecibeActualizacion['precioObra'],
                'incrementoObraSubasta' => $RecibeActualizacion['incrementoObra'],
                'coleccionObraSubasta' => $RecibeActualizacion['coleccionObra']
        ]);
        // return $ActualizarObra;

        // Atualiza la imagen de portada de la subasta en caso de haber hecho un cambio
        if($RecibeActualizacion['ImagenPrincipal'] == true){

            // Se busca cual es la imagen actual que existe como portada
            $ImagenPortada = ImagenesSubasta_M::
                select('ID_ObraSubasta')
                ->where('imagenPrincipalSubasta', '=', true)
                ->where('ID_Subasta', '=', $RecibeActualizacion['id_subasta'])
                ->first();      
                // return $ImagenPortada;

            // Sino existe ninguna imagen de portada aun, se procede a especificar
            if ($ImagenPortada === null) {
                ImagenesSubasta_M::
                where('ID_ObraSubasta', '=', $RecibeActualizacion['id_obraSubasta'])
                ->update(['imagenPrincipalSubasta' => 1 ]);
            }
            // en cambio si ya existe una imagen de portada se procede a actualizar 
            else{
                // Se cambio el valor de la imagen actual de portada a false
                ImagenesSubasta_M::
                where('ID_ObraSubasta', '=', $ImagenPortada['ID_ObraSubasta'])
                ->update(['imagenPrincipalSubasta' => 0
                ]);

                // Se designa la imagen seleccionada como imagen de portada de la exposicion
                ImagenesSubasta_M::
                where('ID_ObraSubasta', '=', $RecibeActualizacion['id_obraSubasta'])
                ->update(['imagenPrincipalSubasta' => 1
                ]);
            }
        }
        else{
            // return 'No se hizo cambio en la imagen principal';
        }

        // ACTUALIZA IMAGEN DE OBRA
        // Si se selecionó alguna nueva imagen se procede a actualizarla
        if (isset($_FILES['imagenObraSubasta']) && $_FILES['imagenObraSubasta']["name"] != '') {
            $nombre_ImgObra = $_FILES['imagenObraSubasta']['name'];
            $tipo_ImgObra = $_FILES['imagenObraSubasta']['type'];
            $tamanio_ImgObra = $_FILES['imagenObraSubasta']['size'];
            $Ruta_Temporal_ImgObra = $_FILES['imagenObraSubasta']['tmp_name'];
       
            // echo "Nombre de la imagen = " . $nombre_ImgObra . "<br>";
            // echo "Tipo de archivo = " . $tipo_ImgObra .  "<br>";
            // echo "Tamaño = " . $tamanio_ImgObra . "<br>";
            // echo 'Temporal = ' . $Ruta_Temporal_ImgObra.  "<br>";
            // exit;

            //Quitar de la cadena del nombre de la imagen todo lo que no sean números, letras o puntos
            $nombre_ImgObra = preg_replace('([^A-Za-z0-9.])', '', $nombre_ImgObra);

            // Se coloca nuumero randon al principio del nombrde de la imagen para evitar que existan imagenes duplicadas
            $nombre_ImgObra = mt_rand() . '_' . $nombre_ImgObra;

            // ACTUALIZA IMAGEN 
            // se comprime y se inserta el archivo en el directorio de servidor                    
            $BanderaImgSec = 'ImagenSubasta';
            // metodo en Traits Comprimir_imagen
            $this->imagen_comprimir($BanderaImgSec, $this->Servidor, $nombre_ImgObra, $tipo_ImgObra, $tamanio_ImgObra, $Ruta_Temporal_ImgObra, 0, 0, 0, 0, $RecibeActualizacion['id_subasta'] );
            
            // Se ACTUALIZA los datos de la imagen en BD
            ImagenesSubasta_M::
            where('ID_ObraSubasta', $RecibeActualizacion['id_obraSubasta'])
            ->update(['NombreArchivoObraSubasta' => $nombre_ImgObra,
                    'tipoArchivoObraSubasta' => $tipo_ImgObra,
                    'tamanioArchivoObraSubasta' => $tamanio_ImgObra,
            ]);
        }
        
        return redirect()->route("VerSubasta", ['id_subasta' => $RecibeActualizacion['id_subasta']]);
        die();
    }  
}