<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\Models\Museo_M;  
use App\Models\MuseoObras_M;

use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

use App\Traits\ServidorUse;
use App\Traits\Comprimir_Imagen;

class PanelMuseoController extends Controller
{
    use ServidorUse; //Traits
    use Comprimir_Imagen; //Traits
    
    private $Comprimir;
    private $Servidor;

    public function __construct()
    {         
        $this->Servidor = $this->conexionServidor(); // metodo en Traits ServidorUse
    }

    // Muestra la presentación de todas las salas 
    public function index(): View
    {                   
                
        // Consulta datos generales de la muestra existente en todas las salas
        $Muestra = Museo_M::
            select('ID_Exposicion','ID_Sala','nombreExposicion','autorExposicion')
            // ->where('ID_Artista', '=', $Muestra)
            ->get();      
            // return $Muestra;
            
        // Consulta la imagen principal de cada sala
        $ImagenPrincipal = MuseoObras_M::
            select('ID_Exposicion','ID_Sala','NombreArchivoImagenSala')
            ->where('imagenPrincipal', '=', 1)
            ->get();      
            // return $ImagenPrincipal;

        return view('panel/museo/panelMuseo_V', [
            'muestra' => $Muestra,
            'imagenPrincipal' => $ImagenPrincipal

        ]);        
    }

    // Muestra todas las obras de una sala especifica segun la exposicion actual 
    public function verSala($id_sala, $id_exposicion): View  
    {
        // Consulta datos generales de la muestra existente en una sala
        $Muestra = Museo_M::
            select('ID_Exposicion','ID_Sala','nombreExposicion','autorExposicion')
            ->where('ID_Sala', '=', $id_sala)
            ->first();      
            // return $Muestra;

        // Consulta detalles de obras publicadas en una sala
        $Obras = MuseoObras_M::where('ID_Exposicion', '=', $id_exposicion)
            ->orderBy('ID_ImagenMuseo', 'desc')
            ->get();      
            // return $Obras;

        return view('panel/museo/panelMuseo_sala_V', [
                'id_sala' => $id_sala,
                'id_exposicion' => $id_exposicion,
                'obras' => $Obras,
                'datosSala' => $Muestra
            ]);
    }

    // Muestra el formulario donde se carga una obra
    public function CargarObras($ID_Sala, $ID_Exposicion): View
    {  
        return view('panel/museo/panelMuseo_agregar_obra_V', [
            'id_sala' => $ID_Sala,
            'id_exposicion' => $ID_Exposicion
        ]);
    }

    // Muestra el formulario para abrir una nueva muestra en una sala   
    public function abrirMuestra(): View
    {
        return view('panel/museo/panelMuseo_abirMuestra_V'); 
    }
    
    // Muestra formulario para actualizar una obra especifica 
    public function actualizarObra($ID_Obra): View
    {

        // CONSULTA los datos de una obra especifica
        $Obra = MuseoObras_M::
            all()
            ->where('ID_ImagenMuseo', '=', $ID_Obra)
            ->first();      
            // return $Obra;
                    
        return view('panel/museo/panelMuseo_actualizar_obra_V', [
            'obra' => $Obra
        ]);
    }

    // -------------------------------------------------------------------------------------------------
    // -------------------------------------------------------------------------------------------------
    // -------------------------------------------------------------------------------------------------
    // -------------------------------------------------------------------------------------------------

    // Recibe los datos de una nueva exposicion en sala 
    public function recibeMuestra(Request $Request): RedirectResponse
    {        
        // Recibe datos de la muestrra que se va a cargar en la sala
        $RecibeMuestra = [
            'ID_Sala' => $Request->input('sala'),
            'nombreExposicion' => $Request->input('nombreMuestra'),
            'autorExposicion' => $Request->input('autorExposicion'),
            'texto_rrss' => $Request->input('textoEspacio'),
            'fechaInicio' => $Request->input('fechaInicio'),
            'fechaCulmina' => $Request->input('fechaCulmina'),
            'serieObra' => $Request->input('serieObra'), 
        ];

        // echo '<pre>';
        // print_r($RecibeMuestra);   
        // echo '</pre>';
        // exit;

        // se cambian el formto de fecha para introducir en BD
        $Fechas_Inicio = \Carbon\Carbon::parse(strtotime($RecibeMuestra['fechaInicio']))->format('Y-m-d');
        $Fechas_Culmina = \Carbon\Carbon::parse(strtotime($RecibeMuestra['fechaCulmina']))->format('Y-m-d');
        // return $Fechas_Inicio;

        $RecibeMuestra['fechaInicio'] = $Fechas_Inicio;
        $RecibeMuestra['fechaCulmina'] = $Fechas_Culmina;

        // Se INSERTA los datos de la exposicion en BD y devuelve el ID_Exposicion generado
        //cuando se utiliza ::create ID_Sala debe estar incluido en el arreglo $fillable del modelo.
        $NuevoInsert = Museo_M::create($RecibeMuestra);
        $ID_Exposicion = $NuevoInsert->ID_Exposicion;
        // return $ID_Exposicion;

        // se asigna una imagen por defecto para mostrar la sala, usando el Constructor de Consultas (DB):
        DB::table('imagenesmuseo')->insert([
            'ID_Exposicion' => $ID_Exposicion,
            'ID_Sala' => intval($RecibeMuestra['ID_Sala']),
            'nombreImagenSala' => 'valorPorDefecto',
            'autorObraSala' => 'valorPorDefecto',
            'anioImagenSala' => date('Y'),
            'medidaImagenSala' => 'valorPorDefecto',
            'tecnicaImagenSala' => 'valorPorDefecto',
            'coleccionImagenSala' => 'valorPorDefecto',
            'descripcionImagenSala' => 'valorPorDefecto',
            'imagenPrincipal' => 1,
            'NombreArchivoImagenSala' => 'imagen.png',
            'tipoArchivoImagenSala' => 'PorDefecto',
            'tamanioArchivoImagenSala' => 'PorDefecto',
            'lote' => 0,
            // Laravel no gestiona automáticamente timestamps con DB::table,
            // debes añadirlos manualmente si tu tabla los tiene.
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // segun para el espacio donde van las imagenes se discrimina su destino
        switch($RecibeMuestra['ID_Sala']) {
            case '1':
                $Sala = 'sala_1';
                break;

            case '2':
                $Sala = 'sala_2';
                break;

            case '3':
                $Sala = 'sala_3';
                break;

            case '4':
                $Sala = 'sala_4';
                break;

            case '5':
                $Sala = 'sala_5'; /* Lobby */
                break;
        }
       
        // Se especifica la ruta donde se guardaran las obras de la muestra recien creada  
        if($this->Servidor == 'Remoto'){  
            $Directorio_destino = $_SERVER['DOCUMENT_ROOT'] . '/images/centroArte/museo/' . $Sala . '/'. $ID_Exposicion . '/'; 
        }
        else{// usar en local                    
            $Directorio_destino = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/centroArte/museo/'  . $Sala . '/'. $ID_Exposicion . '/'; 
        }

        //Se crea el directorio (sino existe) donde iran las obras de la subasta
        if(!file_exists($Directorio_destino)){
            mkdir($Directorio_destino, 0777, true);
        }    

        // Se inserta dentro del directorio recien creado el achivo imagen.png que sera la imagen por defecto mientras la sala no tiene oras cargadas
        
        if($this->Servidor == 'Remoto'){  
            $Directorio_origen = $_SERVER['DOCUMENT_ROOT'] . '/images/'; 
        }
        else{// usar en local       
            $Directorio_origen = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/';
        }        
        
        $Nombre_archivo = 'imagen.png';

        $Origen = $Directorio_origen . $Nombre_archivo;
        $Destino = $Directorio_destino . '/' . $Nombre_archivo; // Le damos un nuevo nombre
        copy($Origen, $Destino);
        
        return redirect()->route("VerSala", ['id_sala' => $RecibeMuestra['ID_Sala'], 'id_exposicion' => $ID_Exposicion]);
        die();
    }

    // recibe el formulario que cargar una obra  
    public function recibeObraAGregar(Request $Request): RedirectResponse
    {
        // Recibe datos de la obra que se va a cargar a la sala
        $RecibeObra = [
            'id_exposicion' => $Request->input('id_Exposicion'),
            'nombreImagenSala' => $Request->input('nombreObra'), 
            'autorObra' => $Request->input('autorObra'),
            'descripcionObra' => $Request->input('descripcionObra'),
            'dimensionesObra' => $Request->input('dimensionesObra'),
            'anioObra' => $Request->input('anioObra'),
            'tecnicaObra' => $Request->input('tecnicaObra'),
            'serieObra' => $Request->input('serieObra'), 
            'salaObra' => $Request->input('salaObra'),  
            'ImagenPrincipal' => $Request->input('imagenPrincipal'),
            'lote' => !empty($Request->input('lote')) ? (int)$Request->input('lote') : 0            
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
        if($_FILES['imagenObra']["name"] != ''){
            $nombre_imagenObra = $_FILES['imagenObra']['name'];
            $tipo_imagenObra = $_FILES['imagenObra']['type'];
            $tamanio_imagenObra = $_FILES['imagenObra']['size'];
            $Ruta_Temporal_imagenObra = $_FILES['imagenObra']['tmp_name'];

            // echo 'Nombre de la imagen = ' . $nombre_imagenObra . '<br>';
            // echo 'Tipo de archivo = ' .$tipo_imagenObra .  '<br>';
            // echo 'Tamaño = ' . $tamanio_imagenObra . '<br>';
            // echo 'Archivo temporal = ' . $Ruta_Temporal_imagenObra . '<br>';
            // exit();
            
            // Quitar de la cadena del nombre de la imagen todo lo que no sean números, letras o puntos
            $nombre_imagenObra = preg_replace('([^A-Za-z0-9.])', '', $nombre_imagenObra);

            // Se coloca nuumero randon al principio del nombrde de la imagen para evitar que existan imagenes duplicadas
            $nombre_imagenObra = mt_rand() . '_' . $nombre_imagenObra;

            // Se INSERTA datos de la obra en BD
            MuseoObras_M::insert(
                ['id_exposicion' => $RecibeObra['id_exposicion'], 
                'id_sala' => $RecibeObra['salaObra'],
                'nombreImagenSala' => $RecibeObra['nombreImagenSala'],
                'autorObraSala' => $RecibeObra['autorObra'],
                'descripcionImagenSala' => $RecibeObra['descripcionObra'],
                'medidaImagenSala' => $RecibeObra['dimensionesObra'],
                'anioImagenSala' => $RecibeObra['anioObra'],
                'tecnicaImagenSala' => $RecibeObra['tecnicaObra'],
                'coleccionImagenSala' => $RecibeObra['serieObra'], 
                'imagenPrincipal' => $RecibeObra['ImagenPrincipal'], 
                'lote' => $RecibeObra['lote'],
                'nombreArchivoImagenSala' => $nombre_imagenObra,
                'tipoArchivoImagenSala' => $tipo_imagenObra,
                'tamanioArchivoImagenSala' => $tamanio_imagenObra,
                ]
            );

            // INSERTA LA IMAGEN DE LA OBRA EN SERVIDOR  
            // se comprime y se inserta el archivo en el directorio de servidor                    
            $BanderaImgSec = 'ImagenMuseo';
            // metodo en Traits Comprimir_imagen
            $this->imagen_comprimir($BanderaImgSec, $this->Servidor, $nombre_imagenObra, $tipo_imagenObra, $tamanio_imagenObra, $Ruta_Temporal_imagenObra, 0, 0, 0, $RecibeObra['salaObra'], 0, $RecibeObra['id_exposicion'] );
        }
        else{// si no se selecciono ninguna imagen principal
            echo 'Es necesario mostrar una imagen de la obra ';
            echo "<a href='javascript: history.go(-1)'>Regresar</a>";
            exit();
        }

        // Actualiza la tabla artistas el campo "mostrarArtista" a true
        // Artistas_M::
        // where('ID_Artista', session('id_artista'))
        //     ->update(['mostrarArtista' => 1
        //     ]);
        // return $ActualizarObra;
         
        return redirect()->route("VerSala", ['id_sala' => $RecibeObra['salaObra'], 'id_exposicion' => $RecibeObra['id_exposicion']]);
        die();
    }
    
    // recibe el formulario que actualiza una obra 
    public function recibe_actualizarObra(Request $Request): RedirectResponse
    {
        // Recibe datos de la uestrra que se va a cargar en la sala
        $RecibeActualizacion = [
            'nombreObra' => $Request->input('nombreObra'), 
            'autorObra' => $Request->input('autorObra'), 
            'descripcionObra' => $Request->input('descripcionObra'),
            'dimensionesObra' => $Request->input('dimensionesObra'),
            'anioObra' => $Request->input('anioObra'),
            'tecnicaObra' => $Request->input('tecnicaObra'),
            'id_obra' => $Request->input('id_obra'),
            'id_sala' =>  $Request->input('id_sala'),
            'id_exposicion' => $Request->input('id_exposicion'),
            'ImagenPrincipal' => $Request->input('imagenPrincipal'), 
            'loteObra' => $Request->input('loteObra'),
        ];
        // return $RecibeActualizacion;
        
        // Se ACTUALIZA los datos de la obra
        MuseoObras_M::
        where('ID_ImagenMuseo', $RecibeActualizacion['id_obra'])
        ->update(['nombreImagenSala' => $RecibeActualizacion['nombreObra'], 
                'autorObraSala' => $RecibeActualizacion['autorObra'],
                'descripcionImagenSala' => $RecibeActualizacion['descripcionObra'],
                'medidaImagenSala' => $RecibeActualizacion['dimensionesObra'],
                'anioImagenSala' => $RecibeActualizacion['anioObra'],
                'tecnicaImagenSala' => $RecibeActualizacion['tecnicaObra'],
                'lote' => $RecibeActualizacion['loteObra']
        ]);

        // Atualiza la imagen de portada de la exposicion en caso de haber hecho un cambio
        if($RecibeActualizacion['ImagenPrincipal'] == true){

            // Se busca cual es la imagen actual que existe como portada
            $ImagenPortada = MuseoObras_M::
                select('ID_ImagenMuseo')
                ->where('imagenPrincipal', '=', true)
                ->where('ID_Exposicion', '=', $RecibeActualizacion['id_exposicion'])
                ->first();      
                // return $ImagenPortada;

            // Se cambio el valor de la imagen actual de portada a false
            MuseoObras_M::
            where('ID_ImagenMuseo', $ImagenPortada['ID_ImagenMuseo'])
            ->update(['imagenPrincipal' => 0
            ]);

            // Se designa la imagen seleccionada como imagen de portada de la exposicion
            MuseoObras_M::
            where('ID_ImagenMuseo', $RecibeActualizacion['id_obra'])
            ->update(['imagenPrincipal' => 1
            ]);
        }

        // ACTUALIZA IMAGEN DE OBRA
        // Si se selecionó alguna nueva imagen se procede a actualizarla
        if($_FILES['imagenObra']["name"] != ''){
            $nombre_ImgObra = $_FILES['imagenObra']['name'];
            $tipo_ImgObra = $_FILES['imagenObra']['type'];
            $tamanio_ImgObra = $_FILES['imagenObra']['size'];
            $Ruta_Temporal_ImgObra = $_FILES['imagenObra']['tmp_name'];
       
            // echo "Nombre de la imagen = " . $nombre_ImgObra . "<br>";
            // echo "Tipo de archivo = " . $tipo_ImgObra .  "<br>";
            // echo "Tamaño = " . $tamanio_ImgObra . "<br>";
            // echo 'Temporal = ' . $Ruta_Temporal_ImgObra.  "<br>";
            // exit;

            //Quitar de la cadena del nombre de la imagen todo lo que no sean números, letras o puntos
            $nombre_ImgObra = preg_replace('([^A-Za-z0-9.])', '', $nombre_ImgObra);

            // Se coloca nuumero randon al principio del nombrde de la imagen para evitar que existan imagenes duplicadas
            $nombre_ImgObra = mt_rand() . '_' . $nombre_ImgObra;

            // ACTUALIZA IMAGEN DE LA OBRA DEL ARTISTA EN SERVIDOR  
            // se comprime y se inserta el archivo en el directorio de servidor                    
            $BanderaImgSec = 'ImagenMuseo';
            // metodo en Traits Comprimir_imagen
            $this->imagen_comprimir($BanderaImgSec, $this->Servidor, $nombre_ImgObra, $tipo_ImgObra, $tamanio_ImgObra, $Ruta_Temporal_ImgObra, 0, 0, 0, $RecibeActualizacion['id_sala'], 0, $RecibeActualizacion['id_exposicion'] );
            
            // Se ACTUALIZA los datos de la imagen en BD
            MuseoObras_M::
            where('ID_ImagenMuseo', $RecibeActualizacion['id_obra'])
            ->update(['NombreArchivoImagenSala' => $nombre_ImgObra,
                    'tipoArchivoImagenSala' => $tipo_ImgObra,
                    'tamanioArchivoImagenSala' => $tamanio_ImgObra,
            ]);
        }
        
        return redirect()
        ->route("VerSala", ['id_sala' => $RecibeActualizacion['id_sala'], 'id_exposicion' => $RecibeActualizacion['id_exposicion']])
        ->withFragment('Cont_Obra_' . $RecibeActualizacion['id_obra']);
        die();
    }  

    // -------------------------------------------------------------------------------------------------
    // -------------------------------------------------------------------------------------------------
    // -------------------------------------------------------------------------------------------------
    // -------------------------------------------------------------------------------------------------
    
    // Elimina una obra especifica
    public function eliminar_obra($ID_Obra)
    {
        // return $ID_Obra;

        // Se consultan el nombres de la imagen de la obra y en que sala se encuentra para eliminarla del directorio
        $NombreImagen = MuseoObras_M::
            select('ID_Sala','NombreArchivoImagenSala')
            ->where('ID_ImagenMuseo','=', $ID_Obra) 
            ->get();
            // return $NombreImagen;
                // echo '<pre>';
                // echo $NombreImagen;
                // echo '</pre>';

       // Se eliminan las imagenes del directorio del servidor
        foreach($NombreImagen as $Key) :
            // echo $Key->NombreArchivoImagenSala . '<br>';            
            // echo $Key->ID_Sala . '<br>';
            // echo $_SERVER['DOCUMENT_ROOT'];
            // return;
            $Ruta = file_exists($_SERVER['DOCUMENT_ROOT'] . '/images/centroArte/museo/sala_' . $Key->ID_Sala . '/' . $Key->NombreArchivoImagenSala);
            // return 'Ruta = ' . $Ruta;

            if($Ruta){
                unlink($_SERVER['DOCUMENT_ROOT'] . '/images/centroArte/museo/sala_' . $Key->ID_Sala . '/' . $Key->NombreArchivoImagenSala); 
            }
        endforeach;
         
        // Se elimina la imagen de la BD
        MuseoObras_M::       
            where('ID_ImagenMuseo','=', $ID_Obra)
            ->delete();     
       
        // return redirect()->action([PanelPeriodistaController::class,'index'])->with('Noticia_eliminada','Noticia_lista');
        // die();
    }  
}