<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\nuevaPostulacion_mail;

use App\Models\subasta_M;  
use App\Models\Subastapostulaciones_M; 
use App\Models\SubastaPuja_M;  
use App\Models\ImagenesSubastaPostulaciones_M;
use App\Models\Administrador_M;

use Illuminate\Http\Request;

use App\Traits\ServidorUse;
use App\Traits\Comprimir_Imagen;
use App\Traits\ContactoMovil;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubastaController extends Controller
{
    use ServidorUse; //Traits
    use Comprimir_Imagen; //Traits  
    use ContactoMovil; //Traits
    
    private $Comprimir;
    private $Servidor;
    private $TelefonoContacto;
    
    public function __construct(){        
        
        // metodo en Traits ServidorUse
        $this->Servidor = $this->conexionServidor(); 
        
        // Solicita el telefono de contacto del administrador del portal
        $this->TelefonoContacto = $this->cellphone();
        // return $TelefonoContacto;
    }
    
    // Muestra la ventana modal de promocion de lanzamiento
    public function modalPromocion(): View
    {     
        return view('centroArte.subasta.modalPromocion_V'); 
    }

    // Muestra las pantalla de presentación de la sección de subasta  
    public function index(): View
    {                         
        // Se CONSULTAN datos generales de las subastas vigentes 
        $Subasta = Subasta_M::
            select('subasta.ID_Subasta', 'fechaInicioSubasta','fechaCulminaSubasta','descripcionSubasta','NombreArchivoObraSubasta')
            ->join('imagenessubasta','subasta.ID_Subasta','=','imagenessubasta.ID_Subasta')
            ->where('imagenPrincipalSubasta','=', 1) 
            ->get();
            // return $Subasta;

        return view('centroArte.subasta.subastas_V',[
            'telefonoContacto' => $this->TelefonoContacto,
            'subastas' => $Subasta
        ]); 
    }

    // Muestra las subastas actuales
    public function subastas(): View
    {                         
        // Se CONSULTAN datos generales de las subastas vigentes 
        $Subasta = Subasta_M::
            select('subasta.ID_Subasta', 'fechaInicioSubasta','fechaCulminaSubasta','descripcionSubasta','NombreArchivoObraSubasta')
            ->join('imagenessubasta','subasta.ID_Subasta','=','imagenessubasta.ID_Subasta')
            ->where('imagenPrincipalSubasta','=', 1) 
            ->get();
            // return $Subasta;

        return view('centroArte.subasta.InicioSubasta_V',[
            'telefonoContacto' => $this->TelefonoContacto,
            'subastas' => $Subasta
        ]); 
    }

    // Muestra el catalogo de todos las obras de una subasta especifica  : View
    public function detalleSubasta($ID_Subasta)
    {             
        // Se CONSULTAN las obras que pertenecen a una subastas, tengan o no tengan pujas activas
        // $ObrasSubastas = ImagenesSubasta_M::
            // select('imagenessubasta.ID_Subasta','imagenessubasta.ID_ObraSubasta','NombreArchivoObraSubasta','nombreObraSubasta','autorObraSubasta','tecnicaObraSubasta','medidaObraSubasta','anioObraSubasta','precioObraSubasta','pseudonimo','precioPuja')
            // ->where('imagenessubasta.ID_Subasta', $ID_Subasta) // Esto excluye todas las obras de otras subastas.
            // ->leftJoin('subastapuja', function ($join) use ($ID_Subasta) {
            //     $join->on('imagenessubasta.ID_ObraSubasta', '=', 'subastapuja.ID_ObraSubasta');
            // })
            // ->leftjoin('suscriptores','subastapuja.ID_Suscriptor','=','suscriptores.ID_Suscriptor')
            // ->get();
            // return $ObrasSubastas; 

        // Definición de la subconsulta
        $latestPujas = DB::table('subastapuja')
            ->select('ID_ObraSubasta', DB::raw('MAX(ID_Puja) as max_puja_id'))
            ->groupBy('ID_ObraSubasta');

        // Consulta principal
        $ObrasSubastas = DB::table('imagenessubasta')
            ->select(
                'imagenessubasta.ID_Subasta',
                'imagenessubasta.ID_ObraSubasta',
                'NombreArchivoObraSubasta',
                'nombreObraSubasta',
                'autorObraSubasta',
                'tecnicaObraSubasta',
                'medidaObraSubasta',
                'anioObraSubasta',
                'precioObraSubasta',
                'pseudonimo',
                'precioPuja'
            )
        ->where('imagenessubasta.ID_Subasta', $ID_Subasta)
        // 1. Unir a la subconsulta que trae la ID de la puja MÁS RECIENTE por obra
        ->leftJoinSub($latestPujas, 'ultimapuha', function ($join) {
            $join->on('imagenessubasta.ID_ObraSubasta', '=', 'ultimapuha.ID_ObraSubasta');
        })
        // 2. Unir a la tabla subastapuja usando la ID MÁS RECIENTE
        ->leftJoin('subastapuja', function ($join) {
            $join->on('ultimapuha.max_puja_id', '=', 'subastapuja.ID_Puja');
        })
        ->leftJoin('suscriptores', 'subastapuja.ID_Suscriptor', '=', 'suscriptores.ID_Suscriptor')
        ->get();
        // return $ObrasSubastas;

        // Solicita el telefono de contacto del administrador del portal
        $TelefonoContacto = $this->cellphone();
        // return $TelefonoContacto; 

        return view('centroArte.subasta.obrasSubastadas_V',[
            'id_subasta' => $ID_Subasta,
            'obrasSubastas' => $ObrasSubastas,
            'telefonoContacto' => $TelefonoContacto
        ]); 
    }       

    // Muestra la información de una obra especifica (metodo llamado via Js con la url de la ruta 
    public function detalleObraSubasta($ID_Obra, $ID_ObraSubasta): View 
    {                       
        // Se CONSULTAN los datos en detalle de una obra especifica y con su puja mas alta
        $latestPujas = DB::table('subastapuja')
            ->select('ID_ObraSubasta', DB::raw('MAX(ID_Puja) as max_puja_id'))
            ->groupBy('ID_ObraSubasta');

        // Consulta principal
        $Detalle_Obra = DB::table('imagenessubasta')
        ->select('imagenessubasta.ID_Subasta','NombreArchivoObraSubasta','nombreObraSubasta','autorObraSubasta','imagenessubasta.ID_ObraSubasta','precioObraSubasta','precioPuja','anioObraSubasta','tecnicaObraSubasta','medidaObraSubasta','incrementoObraSubasta')
        ->where('imagenessubasta.ID_ObraSubasta', $ID_ObraSubasta)
        
        // 1. Unir a la subconsulta que trae la ID de la puja MÁS RECIENTE por obra
        ->leftJoinSub($latestPujas, 'ultimapuha', function ($join) {
            $join->on('imagenessubasta.ID_ObraSubasta', '=', 'ultimapuha.ID_ObraSubasta');
        })
    
        // 2. Unir a la tabla subastapuja usando la ID MÁS RECIENTE
        ->leftJoin('subastapuja', function ($join) {
            $join->on('ultimapuha.max_puja_id', '=', 'subastapuja.ID_Puja');
        })
        ->leftJoin('suscriptores', 'subastapuja.ID_Suscriptor', '=', 'suscriptores.ID_Suscriptor')
        ->first();
        // return $Detalle_Obra;

        // Se suma el incremento de puja al precio actual
        if($Detalle_Obra->precioPuja != null){
            $ProximaPuja = (int) $Detalle_Obra->precioPuja + (int) $Detalle_Obra->incrementoObraSubasta;
            // return $ProximaPuja;
        }
        else{
            $ProximaPuja = $Detalle_Obra->precioObraSubasta;
            $Detalle_Obra->precioPuja = $Detalle_Obra->precioObraSubasta;
            // echo $ProximaPuja . '<br>';
            // return $Detalle_Obra->precioPuja;
        }

        // se CONSULTA la cantidad de pujas que ha obtenido la obra
        $Pujas = SubastaPuja_M::
            select('ID_Subasta','created_at','precioPuja','ID_ObraSubasta','ID_Suscriptor')
            // ->join('imagenessubasta','subasta.ID_Subasta','=','imagenessubasta.ID_Subasta')
            ->where('ID_ObraSubasta','=', $ID_ObraSubasta) 
            ->get();
            // return $Pujas; 

            // 1. Separar los datos en fecha de pujas (eje X) y precio de pujas (eje Y)
            // El resultado será una nueva Colección de Laravel que contiene solo los valores de las fechas
            $Fechas_Pujas = $Pujas->pluck('created_at');
            $Precio_Pujas = $Pujas->pluck('precioPuja');

            // Se convierten las fechas a un formato UNIX timestamp, para que highchart las recononozca sin problemas al graficarlas
            // $Fechas_Formateadas = [];
            // foreach ($Fechas_Pujas as $FechaUnix) {
            //     // Paso 1: Obtener el timestamp de PHP (en segundos)
            //     $timestamp_php = strtotime($FechaUnix);
                
            //     // Paso 2: Convertir a timestamp de JS (en milisegundos)
            //     $timestamp_js = $timestamp_php * 1000;
                
            //     // Formato requerido por Highcharts: [timestamp_js, valor]
            //     array_push($Fechas_Formateadas, $timestamp_js);
            // }


            // Se cambia el formato a la fecha para mostrar en grafico
            $Fechas_Formateadas = [];
            foreach($Fechas_Pujas as $Key){
                $Fechas_Pujas = \Carbon\Carbon::parse(strtotime($Key))->format('d-m-Y');
                array_push($Fechas_Formateadas, $Fechas_Pujas);
            }
            	
            // return $Fechas_Formateadas; 
            // return $Precio_Pujas; 
        
            return view('centroArte.subasta.detalleObraSubasta_V', [
                'detalleObra' => $Detalle_Obra,
                'id_obraSubasta' => $ID_ObraSubasta,
                'proximaPuja' => $ProximaPuja,
                'pujas' => $Pujas,
                'fechas_Pujas' => $Fechas_Formateadas,
                'precio_Pujas' => $Precio_Pujas
                ]
            ); 
    }

    // Muestra en ventana modal la información de una obra especifica (metodo llamado via Js con la url de la ruta) 
    public function ampliarDetalle($ID_Obra): View
    {               
        // Se CONSULTAN los datos en detale de una obra especifica
        $Detalle_Obra = Subasta_M::
            select('imagenessubasta.ID_Subasta','imagenessubasta.ID_ObraSubasta','fechaInicioSubasta','fechaCulminaSubasta','descripcionSubasta','NombreArchivoObraSubasta','nombreObraSubasta','autorObraSubasta','anioObraSubasta','medidaObraSubasta','tecnicaObraSubasta')
            ->join('imagenessubasta','subasta.ID_Subasta','=','imagenessubasta.ID_Subasta')
            ->where('ID_ObraSubasta','=', $ID_Obra) 
            ->first();
            // return $Detalle_Obra;
        
        return view('centroArte.subasta.ampliarDetalle_V', [
            'detalleObra' => $Detalle_Obra,
            'id_obraSubasta' => $ID_Obra
            ]
        ); 
    }

    // Verifica que el usuario haya hecho login para poder realizar una puja
    public function Verificar_Login($ID_Obra, $Bandera): RedirectResponse
    {
        // echo $ID_Obra . '<br>';
        // echo $Bandera . '<br>';
        // exit;

        // Sesion creada en LoginController, sino existe se muestra el formulario para crearla mediante el login
        if(session('id_suscriptor') == null AND $Bandera == 'pujar'){ 
            return redirect()->action([LoginController::class, 'index'], ['id' => $ID_Obra, 'bandera' => 'pujar']);             
            // terminamos inmediatamente la ejecución del script, evitando que se envíe más salida al cliente.
            die(); 
        }  
        else{
            // return redirect()->action([SubastaController::class, 'recibePuja'] );
            die();
        }
    }

    // Recibe todos los datos de la nueva puja y envia un mensaje al suscriptor como adjudicatario temporal   
    public function recibePuja(Request $Request): View
    {

        // Recibe datos de la obra que ha sido intervenida en una puja or un suscriptor
        $RecibePuja = [
            'nombreObra' => $Request->input('nombreObra'),
            'autorObra' => $Request->input('autorObra'),
            'archivoImagenObra' => $Request->input('archivoImagenObra'),
            'id_suscriptor' => session('id_suscriptor'),
            'id_obra' => $Request->input('id_obra'),
            'id_subasta' => $Request->input('id_subasta'),
            'precio' => $Request->input('precio')
        ];
        // return $RecibePuja;

        // Se INSERTA los datos de la nueva puja en BD
        SubastaPuja_M::insert(
            ['ID_Suscriptor' => $RecibePuja['id_suscriptor'], 
            'ID_ObraSubasta' => $RecibePuja['id_obra'],
            'ID_Subasta' => $RecibePuja['id_subasta'],
            'precioPuja' => $RecibePuja['precio']
            ]
        );
        
        return view('centroArte.subasta.pujaRespuesta_V', [
            'recibePuja' => $RecibePuja,
            ]
        ); 
    }

    
    // Muestra la carta de presentación e invitación a particiar en una subasta 
    public function invitacionSubasta(): View 
    {                         
        return view('centroArte.subasta.subastaInvitacion_V'); 
    }  

    // Muestra el formulario de postulacion en una subasta 
    public function formularioPostulacion(): View 
    {                         
        return view('centroArte.subasta.formularioRecepcion_V'); 
    }

    // Recibe los datos del formulario de postulacion
    public function store(Request $request)
    {
        // dd($request->all());

        // Validación de Datos y Archivos**
        $validatedData = $request->validate([

            // DATOS DEL ARTISTA
            'nombre_artista' => 'required | string | max:255',
            'email_artista' => 'required | email | max:255',
            'telefono' => 'required | string | max:20',
            'bio' => 'required | string | max:300',
            
            // DATOS TECNICOS DE LA OBRA
            'titulo_obra' => 'required | string | max:255',
            'tecnica' => 'required | string | max:255',
            'dimensiones' => 'required | string | max:15',
            'anio' => 'required | integer | min:1900 | max:'. date('Y'), 
            
            // ARCHIVOS (Imágenes)
            'imagenes' => 'required | array | min:1 | max:3',
            'imagenes.*' => 'mimes:jpg,jpeg,png | max:5120',
            
            // CONTEXTO Y NARRATIVA
            'descripcion_obra' => 'required | string',

            // PROCEDENCIA Y AUTENTICIDAD (ajusté nombres duplicados)
            'pais_origen' => 'required | string | max:100', 
            'firmado' => 'nullable | string | max:255',     
            'categoria' => 'required | string | in:pintura,escultura,fotografia,ilustracion', 
            'edicion' => 'nullable | string | max:255',    
            'marco' => 'nullable | string | max:255',  

            // PROPOSITO Y VALORACION
            'proposito' => [
                'required',
                'in:subasta,exposicion'
            ],
            'vende' => [
                // EXCLUIR Vende si 'proposito' es 'exposicion'
                'exclude_if:proposito,exposicion',
                
                // Si no está excluido (es 'subasta'), entonces:
                'required', // Ahora es requerido obligatoriamente
                'string',
                'in:Propietario,Coleccionista,Artista,Galería'
            ],
            'precio' => [
                // EXCLUIR Precio si 'proposito' es 'exposicion'
                'exclude_if:proposito,exposicion',
                
                // Si no está excluido (es 'subasta'), entonces:
                // Nota: Asumimos que si hay una subasta, el precio mínimo es requerido.
                'required', // Ahora es requerido obligatoriamente
                'numeric',  // Es un precio, debe ser numérico.
                'min:1',    // Debe ser un valor positivo.
                'max:9999999' // Ajusta el máximo según tu necesidad.
            ]
        ]);
        // return $validatedData;
        
        // Se INSERT los datos de la obra en bd
        $Postulacion = subastapostulaciones_M::create($validatedData);

        // se obtiene el ID del registro recien insertado
        $ID_Postulacion = $Postulacion->ID_Postulacion;

        // INSERTAR IMAGENES DE LA OBRA POSTULADA
        if($_FILES['imagenes']['name'][0] != ''){
            $Cantidad = count($_FILES['imagenes']['name']);
            for($i = 0; $i < $Cantidad; $i++){
                //nombre original del fichero en la máquina cliente.
                $Nombre_ImagenObraPostul = $_FILES['imagenes']['name'][$i];
                $tamanio_ImagenObraPostul = $_FILES['imagenes']['size'][$i];
                $tipo_ImagenObraPostul = $_FILES['imagenes']['type'][$i];
                $Ruta_Temporal_ImagenObraPostul = $_FILES['imagenes']['tmp_name'][$i];
                // echo "Nombre_imagen : " . $Nombre_ImagenObraPostul . '<br>';
                // echo "Tipo_imagen : " .  $Ruta_Temporal_ImagenObraPostul . '<br>';
                // echo "Tamanio_imagen : " .  $tipo_ImagenObraPostul . '<br>';
                // echo "Tamanio_imagen : " .  $tamanio_ImagenObraPostul . '<br>';
                // echo '<br>';
                // exit;
                    
                //Quitar de la cadena del nombre de la imagen todo lo que no sean números, letras o puntos
                $Nombre_ImagenObraPostul = preg_replace('([^A-Za-z0-9.])', '', $Nombre_ImagenObraPostul);

                // Se coloca nuumero randon al principio del nombrde de la imagen para evitar que existan imagenes duplicadas
                $Nombre_ImagenObraPostul = mt_rand() . '_' . $Nombre_ImagenObraPostul;

                //Se INSERTAN las fotografias de la obra postulada en BD
                ImagenesSubastaPostulaciones_M::insert(
                    ['ID_Postulacion' => $ID_Postulacion, 
                    'NombreArchivoObraPostulada' => $Nombre_ImagenObraPostul,
                    'tamanioArchivoObraPostulada' => $tamanio_ImagenObraPostul,
                    'tipoArchivoObraPostulada' => $tipo_ImagenObraPostul
                    ]
                );
               
                // INSSERTA IMAGENES OBRA POSTULADA EN SERVIDOR
                // se comprime y se inserta el archivo en el directorio de servidor 
                $BanderaImgSec = 'ImagenPostulacion';
                // metodo en Traits Comprimir_imagen
                $this->imagen_comprimir($BanderaImgSec, $this->Servidor, $Nombre_ImagenObraPostul, $tipo_ImagenObraPostul, $tamanio_ImagenObraPostul, $Ruta_Temporal_ImagenObraPostul);	                   
            } 
        }
       
        // // 3. **Manejo de la Subida de Archivos**
        // $rutasImagenes = [];

        // if($request->hasFile('imagenes')) {
        //     // Recorrer cada archivo subido
        //     foreach ($request->file('imagenes') as $file) {
        //         // Generar un nombre único y guardar en el disco 'public' (storage/app/public/postulaciones)
        //         $ruta = $file->store('postulaciones', 'public');
        //         $rutasImagenes[] = $ruta;
        //     }
        //     return $rutasImagenes;
        // }
        // else{
        //     return 'No se recibio imagenes de la obra';

        // }
        
        // Se notifica al administrador sobre una nuevAa postulacion
        $CorreoAdmin = Administrador_M::
            select('correoAdmin')
            ->where('ID_Administrador','=', 2)
            ->first();
            // echo gettype($NoticiasPortadas);
            // return $CorreoAdmin;

        $DatosCorreo = [  
            'nombre_Artista' => $validatedData['nombre_artista'],
            'titulo_obra' => $validatedData['titulo_obra'],
            'proposito' => $validatedData['proposito']
        ];
        // return $DatosCorreo;

        Mail::to($CorreoAdmin->correoAdmin)
        ->send(new nuevaPostulacion_mail($DatosCorreo)); 

        // 5. **Redirección de Éxito**
        return redirect()->back()->with('success', '¡Postulación enviada con éxito! Revisaremos tu propuesta pronto.');
        // O si quieres redirigir a una página de confirmación:
        // return redirect()->route('confirmacion.postulacion')->with('success', '...');
    }
}