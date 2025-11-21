<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Administrador_M;
use App\Models\Artistas_M;
use App\Models\Comerciante_M;
use App\Models\Suscriptor_M;
use App\Models\Periodistas_M;
use App\Models\SuscriptorPassword_M;
use App\Models\CodigoRecuperacion_M;

use Illuminate\Support\Facades\Cookie;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\RedirectResponse\withFragment;
use Illuminate\View\View;

use App\Traits\ContactoMovil;
use Illuminate\Support\Facades\Redirect;

// use PhpParser\Node\Stmt\Return_;

class LoginController extends Controller
{
    use ContactoMovil; //Traits

    // Muestra el formulario de login en caso de que no exista una sesión abierta   : View
    public function index($ID = null, $Bandera = null, $ID_Comentario = null)
    {
        // echo 'ID = '. $ID. '<br>';
        // echo 'Bandera = '.  $Bandera  . '<br>';
        // echo 'ID_Comentario = '.  $ID_Comentario . '<br>';
        // exit;

        // Solicita el numero telefonico de contacto
        $TelefonoContacto = $this->cellphone();

        //Se verifica si el usuario esta memorizado en las cookie de su computadora y las compara con la BD, para recuperar sus datos y autorellenar el formulario de inicio de sesion, las cookies de registro de usuario se crearon en validarSesion.php

        // Verifica si existen sessiones abiertas
        if(isset($_SESSION['id_periodista'])){
            // COOKIE PERIODISTA PARA RECORDAR USUARIO
            if(!empty(Cookie::get('id_periodista')) AND !empty(Cookie::get('clavePeriodista'))){//Si la variable $_COOKIE esta establecida o creada

                return "Entro en Cookie periodista, el formulario login estara relleno";

                //Se CONSULTA el correo guardado como Cookie con el id_periodista como argumento, se consulta en todos los tipos de usuario que existe
                $CorreoPeriodista = Periodistas_M::
                    select('correoPeriodista')
                    ->where('id_Periodista','=', Cookie::get('id_periodista'))
                    ->first();
                    // return $CorreoPeriodista;

                return view('login_V', [
                    'correo' => $CorreoPeriodista,
                    'clave' =>  Cookie::get('clavePeriodista'),
                    'id_noticia' => 'sin_id_noticia',
                    'id_comentario' => 'sin_id_comentario',
                    'bandera' => 'sin_bandera',
                    'telefonoContacto' => $TelefonoContacto
                ]);
            }
        }
        else if(isset($_SESSION['id_comerciante'])){
                // COOKIE COMERCIANTE PARA RECORDAR USUARIO
            if(!empty(Cookie::get('id_comerciante')) AND !empty(Cookie::get('claveComerciante'))){//Si la variable $_COOKIE esta establecida o creada

                return "Entro en Cookie comerciante, el formulario login estara relleno";

                //Se CONSULTA el correo guardado como Cookie con el id_comerciante como argumento, se consulta en todos los tipos de usuario que existe
                $CorreoComerciante = Comerciante_M::
                    select('correoComerciante')
                    ->where('id_comerciante','=', Cookie::get('id_comerciante'))
                    ->first();
                    // return $CorreoPeriodista;

                return view('login_V', [
                    'correo' => $CorreoComerciante,
                    'clave' =>  Cookie::get('claveComerciante'),
                    'id_noticia' => 'sin_id_noticia',
                    'id_comentario' => 'sin_id_comentario',
                    'bandera' => 'sin_bandera',
                    'telefonoContacto' => $TelefonoContacto
                ]);
            }
        }

        // Entra cuando viene de una noticia y desea hacer comentario o cambio de contraseña
        if($Bandera == 'comentar' || $Bandera == 'panelSuscriptor'){
            // return "Entro en login para comentar";

            return view('login_V', [
                'id' => $ID,  // en este caso es el ID_Noticia
                'id_comentario' => $ID_Comentario,
                'bandera' => $Bandera,
                'telefonoContacto' => $TelefonoContacto
            ]);
        }
        else if($Bandera == 'responder'){//Entra cuando viene de una noticia y desea responder un comentario existente
            // return "Entro en login para responder un comentario";

            return view('login_V', [
                'id' => $ID,  // en este caso es el ID_Noticia
                'id_comentario' => $ID_Comentario,
                'bandera' => $Bandera,
                'telefonoContacto' => $TelefonoContacto
            ]);
        }
        else if($Bandera == 'pujar'){//Entra cuando viene de una subasta y desea articipar activamente en ell
            // return "Entro en login para pujar";

            return view('login_V', [
                'id' => $ID, // en este caso es el ID_Obra
                'id_comentario' => $ID_Comentario,
                'bandera' => $Bandera,
                'telefonoContacto' => $TelefonoContacto
            ]);
        }
        else if($Bandera == 'denuncia'){//Bamdera creada en Contraloria_C/VerificaLogin Entra cuando se desea realizar una denuncia

            // echo $Bandera ;
            // $Datos=[
            //     'id' => 'SinID_Denuncia',
            //     'id_comentario' => 'SinID_Comentario',
            //     'bandera' => $Bandera
            // ];

            // echo "<pre>";
            // print_r($Datos);
            // echo "</pre>";
            // exit();

            //carga la vista login_V en formulario login
            // $this->vista("header/header_noticia");
            // $this->vista("view/login_V", $Datos);
        }
        else{
            // return "Entro en login sin redireccion, es decir, sin bandera";

            return view('login_V', [
                'id' => $ID,
                'id_comentario' => $ID_Comentario,
                'bandera' => $Bandera,
                'telefonoContacto' => $TelefonoContacto
            ]);
        }
    }

    // recibe y verifica información de ingreso enviada por el usuario e inicia sesion
    public function ValidarSesion(Request $Request)
    {
        // session()->forget('id_artista');
        // session()->forget('id_comerciante');
        // session()->forget('id_periodista');
        // session()->forget('id_suscriptor');
        // return redirect()->action([InicioController::class]);
        // die();

        $CorreoEnviado = strtolower($Request->input('correo_Arr'));
        $ClaveEnviada = $Request->input('clave_Arr');
        $Bandera = $Request->input('bandera');
        $Recordar = $Request->input('recordar') == 1 ? 1 : 0;
        $ID = $Request->input('id');

        // echo 'CorreoEnviado= ' . $CorreoEnviado . '<br>';
        // echo 'ClaveEnviada= ' .  $ClaveEnviada . '<br>';
        // echo 'Bandera= ' . $Bandera . '<br>';
        // echo 'Recordar= ' . $Recordar . '<br>';
        // echo 'ID= ' . $ID . '<br>';
        // exit;

        if(!empty($CorreoEnviado) AND !empty($ClaveEnviada)){

            // Se CONSULTA si el correo existe como periodista
            $Periodista = Periodistas_M::
                where('correoPeriodista','=', $Request->get('correo_Arr'))
                ->first();
                // return $Periodista;

            // Se CONSULTA si el correo existe como comerciante
            $Comerciante = DB::connection('mysql_2')
                ->select(
                    "SELECT ID_Comerciante, nombreComerciante, apellidoComerciante, correoComerciante
                    FROM comerciantes
                    WHERE correoComerciante = '$CorreoEnviado'; ");
                    // return $Comerciante;

            // Se CONSULTA si el correo existe como artista
            $Artista = Artistas_M::
                where('correoArtista','=', $Request->get('correo_Arr'))
                ->first();
                // echo gettype($Artista);
                // return $Artista;

            // Se CONSULTA si el correo existe como suscritor
            $Suscriptor = Suscriptor_M::
                where('correoSuscriptor','=', $Request->get('correo_Arr'))
                ->first();
                // echo gettype($Suscriptor);
                // return $Suscriptor;

            // Se CONSULTA si el correo existe como administrador
            $Administrador = Administrador_M::
                where('correoAdmin','=', $Request->get('correo_Arr'))
                ->first();
                // echo gettype($Administrador);
                // return $Administrador;

            // EXISTE COMO ADMINISTRADOR
            if($Administrador != null){
                $ID_Administrador = $Administrador->ID_Administrador;
                $Correo_BD = $Administrador->correoAdmin;
                $NombreAdministrador = $Administrador->nombreAdmin;
                $ApellidoAdministrador = $Administrador->apellidoAdmin;

                // print $ID_Administrador . '<br>';
                // print $Correo_BD . '<br>';
                // print $NombreAdministrador . '<br>';
                // print $ApellidoAdministrador . '<br>';
                // exit;

                // Se CONSULTA la contraseña guardada en BD, para verificar que sea igual a la contraseña enviada por el usuario
                $Contrasenia_BD = SuscriptorPassword_M::
                    select('claveCifrada')
                    ->where('ID_Suscriptor','=', $ID_Administrador)
                    ->first();
                    // return '¿La clave es la correcta? = ' .  password_verify($ClaveEnviada, $Contrasenia_BD->claveCifrada) . '<br>';

                    // return $Contrasenia_BD->claveCifrada;

                // LOGEADO Y REDIRECIONAMIENTO
                // se descifra la contraseña con un algoritmo de desencriptado.
                if($CorreoEnviado == $Correo_BD AND password_verify($ClaveEnviada, $Contrasenia_BD->claveCifrada)){

                    // Se crea la sesion exigida en las páginas de cuentas de usuarios
                    session(['nombreAdministrador' => $NombreAdministrador]);
                    session(['apellidoAdministrador' => $ApellidoAdministrador]);
                    session(['id_administrador' =>  $ID_Administrador]);

                    // Aqui deberia ir un switch dependiendode de que tipo de usuario el afministrador seleccione para entrar a la plataforma (periodista, mseo, expresion visual, artista, comerciante)


                    // echo session('nombreAdministrador') . '<br>';
                    // echo session('apellidoAdministrador') . '<br>';
                    // echo session('id_administrador') . '<br>';
                    // exit;

                    //Se crean las cookies para recordar al usuario en caso de que $Recordar exista
                    if($Recordar == 1){
                        // Se introduce una cookie en el ordenador del usuario con el ID_Usuario  y la cookie aleatoria porque el usuario marca la casilla de recordar
                        Cookie::queue(Cookie::make('id_administrador', $ID_Administrador, time()+365*24*60*60));
                        Cookie::queue(Cookie::make('clavePeriodista', $ClaveEnviada, time()+365*24*60*60));
                    }
                        // Se destruyen las cookie para dejar de recordar a usuario
                    // if($No_Recordar == 1){
                    //     setcookie('id_usuario','',time() - 3600,'/');
                    //     setcookie('clave','',time() - 3600,'/');
                    // }

                    return redirect()->action([PanelAdministradorController::class,'index']);
                    die();
                }
                else{ //en caso de clave incorrecta
                    return view('modal/modal_falloLogin_V');
                }
            }

            // EXISTE COMO PERIODISTA
            if($Periodista != null){

                $ID_Periodista = $Periodista->ID_Periodista;
                $Correo_BD = $Periodista->correoPeriodista;
                // return $ID_Periodista;

                //Se CONSULTA la contraseña guardada en BD, para verificar que sea igual a la contraseña enviada por el usuario
                $Contrasenia_BD = SuscriptorPassword_M::
                    select('claveCifrada')
                    ->where('ID_Suscriptor','=', $ID_Periodista)
                    ->first();
                    // return $Contrasenia_BD;
                    // return 'La clave es la correcta = ' . password_verify($ClaveEnviada, $Contrasenia_BD->claveCifrada) . '<br>';

                // LOGEADO Y REDIRECIONAMIENTO
                //se descifra la contraseña con un algoritmo de desencriptado.
                if($CorreoEnviado == $Correo_BD AND $ClaveEnviada == password_verify($ClaveEnviada, $Contrasenia_BD->claveCifrada)){

                    //Se crea la sesion exigida en las páginas de cuentas de usuarios
                    session(['nombrePeriodista' => $Periodista->nombrePeriodista]);
                    session(['apellidoPeriodista' => $Periodista->apellidoPeriodista]);
                    session(['id_periodista' =>  $ID_Periodista]);

                    // echo session('nombreSuscriptor') . '<br>';
                    // echo session('apellidoSuscriptor') . '<br>';
                    // echo session('id_periodista') . '<br>';
                    // exit;

                    //Se crean las cookies para recordar al usuario en caso de que $Recordar exista
                    if($Recordar == 1){
                        // Se introduce una cookie en el ordenador del usuario con el ID_Usuario  y la cookie aleatoria porque el usuario marca la casilla de recordar
                        Cookie::queue(Cookie::make('id_periodista', $ID_Periodista, time()+365*24*60*60));
                        Cookie::queue(Cookie::make('clavePeriodista', $ClaveEnviada, time()+365*24*60*60));
                    }
                        // Se destruyen las cookie para dejar de recordar a usuario
                    // if($No_Recordar == 1){
                    //     setcookie('id_usuario','',time() - 3600,'/');
                    //     setcookie('clave','',time() - 3600,'/');
                    // }

                    // Se verifica si todos los datos de perfil estan llenos
                    if($Periodista->telefonoPeriodista == null OR $Periodista->CNP == null){
                        // Se crea una sesion que impedira navegar si el perfil esta incompleto
                        session(['perfilPeriodistaCompleto' => 'total']);

                        return redirect()->action([PanelPeriodistaController::class, 'perfil_periodista'],['id_periodista' => session('id_periodista')]);
                        die();
                    }
                    else{
                        return redirect()->action([PanelPeriodistaController::class,'index']);
                        die();
                    }
                }
                else{ //en caso de clave incorrecta
                    return view('modal/modal_falloLogin_V');
                }
            }

            // EXISTE COMO COMERCIANTE
            if($Comerciante != null AND $Bandera == 'sin_bandera'){

                $ID_Comerciante =  $Comerciante[0]->ID_Comerciante;
                $Correo_BD =  $Comerciante[0]->correoComerciante;

                //Se CONSULTA la contraseña guardada en BD
                $Contrasenia_BD = SuscriptorPassword_M::
                    select('claveCifrada')
                    ->where('ID_Suscriptor','=', $ID_Comerciante)
                    ->first();
                    // return $Contrasenia_BD;

                // echo $CorreoEnviado . '<br>';
                // echo $Correo_BD . '<br>';
                // echo $Contrasenia_BD->claveCifrada . '<br>';
                // echo password_verify($ClaveEnviada, $Contrasenia_BD->claveCifrada);
                // exit;

                // LOGEADO Y REDIRECIONAMIENTO
                //se descifra la contraseña con un algoritmo de desencriptado.
                if($CorreoEnviado == $Correo_BD AND $ClaveEnviada == password_verify($ClaveEnviada, $Contrasenia_BD->claveCifrada)){

                    //Se crea la sesion exigida en las páginas de cuentas de usuarios
                    session(['id_comerciante' =>  $Comerciante[0]->ID_Comerciante]);
                    session(['nombreComerciante' => $Comerciante[0]->nombreComerciante]);
                    session(['apellidoComerciante' => $Comerciante[0]->apellidoComerciante]);
                    session(['correoComerciante' =>  $Comerciante[0]->correoComerciante]);

                    // echo session('nombreComerciante') . '<br>';
                    // echo session('apellidoComerciante') . '<br>';
                    // echo session('correoComerciante') . '<br>';
                    // exit;

                    //Se crean las cookies para recordar al usuario en caso de que $Recordar exista
                    if($Recordar == 1){
                        // Se introduce una cookie en el ordenador del usuario con el ID_Usuario  y la cookie aleatoria porque el usuario marca la casilla de recordar
                        Cookie::queue(Cookie::make('id_comerciante', $ID_Comerciante, time()+365*24*60*60));
                        Cookie::queue(Cookie::make('claveComerciante', $ClaveEnviada, time()+365*24*60*60));
                    }
                        // Se destruyen las cookie para dejar de recordar a usuario
                    // if($No_Recordar == 1){
                    //     setcookie('id_usuario','',time() - 3600,'/');
                    //     setcookie('clave','',time() - 3600,'/');
                    // }

                    return redirect()->route("PanelProducto", ['id_comerciante' => session('id_comerciante')]);
                    die();
                }
                else{ //en caso de clave o usuario incorrecto
                    return view('modal/modal_falloLogin_V');
                }
            }

            // EXISTE COMO ARTISTA
            if($Artista != null){

                $ID_Artista =  $Artista->ID_Artista;
                $Correo_BD =  $Artista->correoArtista;

                //Se CONSULTA la contraseña guardada en BD
                $Contrasenia_BD = SuscriptorPassword_M::
                select('claveCifrada')
                ->where('ID_Suscriptor','=', $ID_Artista)
                ->first();
                // return $Contrasenia_BD;

                // echo $CorreoEnviado . '<br>';
                // echo $Correo_BD . '<br>';
                // echo password_verify($ClaveEnviada, $Contrasenia_BD->claveCifrada);
                // exit;

                // LOGEADO Y REDIRECIONAMIENTO
                //se descifra la contraseña con un algoritmo de desencriptado.
                if($CorreoEnviado == $Correo_BD AND $ClaveEnviada == password_verify($ClaveEnviada, $Contrasenia_BD->claveCifrada)){

                    //Se crea la sesion exigida en las páginas de cuentas de usuarios
                    session(['id_artista' =>  $Artista->ID_Artista]);
                    session(['nombreArtista' => $Artista->nombreArtista]);
                    session(['apellidoArtista' => $Artista->apellidoArtista]);
                    session(['correoArtista' =>  $Artista->correoArtista]);

                    // echo session('id_artista') . '<br>';
                    // echo session('nombreArtista') . '<br>';
                    // echo session('apellidoArtista') . '<br>';
                    // echo session('correoArtista') . '<br>';
                    // exit;

                    //Se crean las cookies para recordar al usuario en caso de que $Recordar exista
                    if($Recordar == 1){
                        // Se introduce una cookie en el ordenador del usuario con el ID_Usuario  y la cookie aleatoria porque el usuario marca la casilla de recordar
                        setcookie('id_artista', $Artista->ID_Artista, time()+365*24*60*60);
                        setcookie('clave', $ClaveEnviada, time()+365*24*60*60);
                    }
                        // Se destruyen las cookie para dejar de recordar a usuario
                    // if($No_Recordar == 1){
                    //     setcookie('id_artista','',time() - 3600,'/');
                    //     setcookie('clave','',time() - 3600,'/');
                    // }

                    // Se verifica si todos los datos de perfil estan llenos
                    if($Artista->imagenArtista == null ){
                        // Se crea una sesion que impedira navegar por el menu si el perfil esta incompleto
                        session(['perfilArtistaCompleto' => 'incompleto']);

                        return redirect()->route("ObrasArtista", ['id_artista' => session('id_artista')]);
                        die();
                    }
                    else{
                        session(['perfilArtistaCompleto' => 'completo']);
                        return redirect()->route("ObrasArtista", ['id_artista' => session('id_artista')]);
                        die();
                    }
                }
                else{ //en caso de clave o usuario incorrecto
                    return view('modal/modal_falloLogin_V');
                }
            }

            // EXISTE COMO SUSCRIPTOR
            if($Suscriptor != null){

                $ID_Suscriptor =  $Suscriptor->ID_Suscriptor;
                $Correo_BD =  $Suscriptor->correoSuscriptor;

                // echo 'ID_Suscriptor = ' . $ID_Suscriptor . '<br>';
                // echo 'Correo_BD = ' . $Correo_BD . '<br>';
                // exit;

                // Se CONSULTA la contraseña guardada en BD, para verificar que sea igual a la contraseña de la BD
                $Contrasenia_BD = SuscriptorPassword_M::
                    select('claveCifrada')
                    ->where('ID_Suscriptor','=', $ID_Suscriptor)
                    ->first();
                    // return $Contrasenia_BD;

                // LOGEADO Y REDIRECIONAMIENTO
                //se descifra la contraseña con un algoritmo de desencriptado.
                
                if($CorreoEnviado == $Correo_BD AND password_verify($ClaveEnviada, $Contrasenia_BD->claveCifrada)){

                    //Se crea la sesion exigida en las páginas de cuentas de usuarios
                    session(['id_suscriptor' =>  $Suscriptor->ID_Suscriptor]);
                    session(['nombreSuscriptor' => $Suscriptor->nombreSuscriptor]);
                    session(['apellidoSuscriptor' => $Suscriptor->apellidoSuscriptor]);

                    // echo 'nombreSuscriptor = ' . session('nombreSuscriptor') . '<br>';
                    // echo 'apellidoSuscriptor = ' .  session('apellidoSuscriptor') . '<br>';
                    // echo 'id_suscriptor = ' .  session('id_suscriptor') . '<br>';
                    // exit;

                    //Se crean las cookies para recordar al usuario en caso de que $Recordar exista
                    if($Recordar == 1){
                        // Se introduce una cookie en el ordenador del usuario con el ID_Usuario  y la cookie aleatoria porque el usuario marca la casilla de recordar
                        setcookie('id_suscriptor', $Suscriptor->ID_Suscriptor, time()+365*24*60*60);
                        setcookie('clave', $ClaveEnviada, time()+365*24*60*60);
                    }
                        // Se destruyen las cookie para dejar de recordar a usuario
                    // if($No_Recordar == 1){
                    //     setcookie('id_usuario','',time() - 3600,'/');
                    //     setcookie('clave','',time() - 3600,'/');
                    // }

                    // si va a hacer un comentario en una noticia
                    if($Bandera == 'comentar'){
                        // return 'Entramos a comentar';
                        // Se redirecciona a la noticia a comentar y se posiciona el cursor en el textarea donde se escribira el comentario
                        return redirect()
                        ->route("DetalleNoticia", ['id_noticia' => $ID, 'anuncio' => 'Sin_Anuncio'])
                        ->withFragment('ContedorComentario');
                        die();
                    }
                    else if($Bandera == 'pujar'){
                        // return 'Aun no se define la ruta y la vista para esta accion';
                        
                        return redirect()->action([SubastaController::class, 'detalleObraSubasta'], ['id_subasta' => 3, 'id_obra' => $ID]);             

                        // header('Location:'. RUTA_URL . '/NoticiasController/detalleNoticia/'.$ID.',sinAnuncio,#ContedorComentario');
                        die();
                    }
                    //     else if($Bandera == 'ID_Noticia'){// si va a hacer un comentario y esta logeado
                    //         header('Location:'. RUTA_URL . '/NoticiasController/detalleNoticia/'.$ID.',sinAnuncio,#ContedorComentario');
                    //         die();
                    //     }
                    //     else if($Bandera == 'responder'){// si va a responder un comentario y esta logeado
                    //         header('Location:'. RUTA_URL . '/NoticiasController/detalleNoticia/'.$ID.',sinAnuncio,#'.$ID_Comentario);
                    //         die();
                    //     }
                    //     else if($Bandera == 'denuncia'){// si va a realizar una denuncia
                    //         header('Location:'. RUTA_URL . '/Contraloria_C/denuncias');
                    //         die();
                    //     }
                    //     }
                    //     else if($Bandera == 'denuncia'){// si va a realizar una denuncia
                    //         header('Location:'. RUTA_URL . '/Contraloria_C/denuncias');
                    //         die();
                    //     }
                    // entra a la ventana modal donde debe elegir un rol
                    else if($Bandera == 'sin_bandera'){

                        //Se CONSULTA al controlador Panel_Clasificados_C la cantidad de anuncios clasificados que tiene el suscriptor.
                        // require_once(RUTA_APP . "/controladores/Panel_Clasificados_C.php");
                        // $DatosComerciante = new Panel_Clasificados_C();
                        // $Comerciante = $DatosComerciante->clasificadoSuscriptor($ID_Suscriptor);

                        // //Se CONSULTA al controlador PanelArtistaController la cantidad de obras que tiene el suscriptor.
                        // require_once(RUTA_APP . "/controladores/PanelArtistaController.php");
                        // $Obras = new PanelArtistaController();
                        // $Cant_Obras = $Obras->cantidadObras($ID_Suscriptor);

                        // Se CONSULTA al controlador PanelDenunciasController la cantidad de denunucias que ha realizado el suscriptor.
                        // require_once(RUTA_APP . "/controladores/PanelDenunciasController.php");
                        // $Denuncias = new PanelDenunciasController();
                        // $Cant_Denuncias = $Denuncias->denunciasSuscriptor($ID_Suscriptor);

                        return view('modal/modal_suscripInicio_V', [
                                'id_suscriptor' => $ID_Suscriptor,
                            //     'nombre' => $Nombre,
                            //     'apellido' => $Apellido,
                            //     'clasificados' => $Comerciante,
                            //     'obras' => $Cant_Obras,
                            //     'denuncias' => $Cant_Denuncias
                        ]);
                    }
                }
                else{ //en caso de clave o usuario incorrecto
                    return "Entra en suscriptor sin ningn rol";
                    return view('modal/modal_falloLogin_V');
                }
            }

            if(!isset($Periodista) || !isset($Comerciante) || !isset($Artista) || !isset($Suscriptor)){ 
                // return 'No encontro ningun rol';
                return view('modal/modal_falloLogin_V');
            }

        }
        else{ //en caso de clave o usuario incorrecto
            return view('modal/modal_falloLogin_V');
        }
    }

    // Muestra formulario para solicitar cambio de clave
    public function solicitudNuevaCLave(): View
    {
        return view('modal/modal_recuperarCorreo_V', [
            'bandera' => 'solicitarCambio'
        ]);
    }

    // recive correo y envia codigo de recuperacion de contraseña al correo suministrado por el usuario
    public function recuperar_Clave(Request $Request): View
    {
        $Correo = strtolower($Request->input('correo'));
        // return 'Correo= ' . $Correo . '<br>';

        //Se genera un numero aleatorio que será el código de recuperación de contraseña
        //alimentamos el generador de aleatorios
        mt_srand (time());

        //generamos un número aleatorio
        $Aleatorio = mt_rand(100000,999999);

        //Se INSERTA el código aleatorio en la tabla "codigo-recuperacion" para asociarlo al correo del usuario
        CodigoRecuperacion_M::insert(
            ['correo' => $Correo,
            'codigoAleatorio' => $Aleatorio,
            'codigoVerificado' => 0
            ]
        );

        //Se envia correo al usuario informandole el código que debe insertar para verificar
        $email_subject = 'Recuperación de contraseña';
        $email_to = $Correo;
        $headers = 'From: NoticieroYaracuy<administrador@noticieroyaracuy.com>';
        $email_message = 'Código de recuperación de contraseña: ' . $Aleatorio;

            //  echo $email_to . '<br>';
            //  echo $email_subject . '<br>';
            //  echo $email_message . '<br>';
            //  echo $headers . '<br>';
        // mail($email_to, $email_subject, $email_message, $headers);

        return view('modal/modal_recuperarCorreo_V', [
            'correo' => $Correo,
            'bandera' => 'aleatorioinsertado'
        ]);
    }

    //LLamado desde modal_recuperarCorreo_V.php
    public function recibeCodigoRecuperacion(Request $Request)
    {
        $CodigoUsuario = $Request->get('ingresarCodigo');
        $Correo = strtolower($Request->get('correo'));
        // echo 'CodigoUsuario= ' . $CodigoUsuario . '<br>';
        // echo 'Correo= ' . $Correo . '<br>';
        // exit;

        // EL numero aleatorio es de tipo string se debe cambiar a entero
        // echo gettype($CodigoUsuario) . "<br>";
        settype($CodigoUsuario,"integer");
        // echo gettype($CodigoUsuario) . "<br>";

        //Se comprueba el código enviado por el usuario con el código que hay en la BD
        $VerificaCodigo = CodigoRecuperacion_M::
            select('codigoAleatorio','codigoVerificado')
            ->where('correo', '=', $Correo)
            ->where('codigoAleatorio', '=', $CodigoUsuario)
            ->first();
            // return $VerificaCodigo;

        if($VerificaCodigo == Array() ){//Si el codigo que envia el usuario es diferente al almacenado en BD

            return view('modal/modal_recuperarCorreo_V', [
                'correo' => $Correo,
                'bandera' => 'nuevoIntento'
            ]);
        }
        else{//Si los códigos coinciden se permite hacer el cambio de contraseña

            //Se ACTUALIZA en la BD que el codigo ha sido usado y verificado
            CodigoRecuperacion_M::
            where('correo', '=', $Correo)
            ->update(['codigoVerificado' => 1]);

            return view('modal/modal_recuperarCorreo_V', [
                'correo' => $Correo,
                'bandera' => 'verificado'
            ]);
        }
    }

    public function recibeCambioClave(Request $Request)
    {
        $ClaveNueva = $Request->get('claveNueva');
        $RepiteClaveNueva = $Request->get('repiteClaveNueva');
        $Correo = strtolower($Request->get('correo'));

        // echo "Clave nueva= " . $ClaveNueva . "<br>";
        // echo "Repite clave nueva= " . $RepiteClaveNueva . "<br>";
        // echo "Correo= " . $Correo . "<br>";
        // exit;

        //Se verifica que las claves recibidas sean iguales
        if($ClaveNueva == $RepiteClaveNueva){
            //se cifra la contraseña con un algoritmo de encriptación
            $ClaveCifrada = password_hash($ClaveNueva, PASSWORD_DEFAULT);
            // echo "Clave cifrada= " . $ClaveCifrada . "<br>";
            // exit;

            //Se consulta el ID_Suscriptor correspondiente al correo
            $ID_Suscriptor = Suscriptor_M::
                select('ID_Suscriptor')
                ->where('correoSuscriptor', '=', $Correo)
                ->first();
                // return $ID_Suscriptor;

            if($ID_Suscriptor != Array()){
                //Se actualiza en la base de datos la clave del usuario
                SuscriptorPassword_M::
                    where('ID_Suscriptor', '=', $ID_Suscriptor->ID_Suscriptor)
                    ->update(['claveCifrada' => $ClaveCifrada]);

                //Se destruyen las cookies que recuerdan la contraseña antigua, creadas en validarSesion.php
                // Cookie::forget('id_usuario');
                // Cookie::forget('clave');

                // Para verificar si existen cookies
                // Cookie::has('id_usuario');
                // Cookie::has('clave');

                return view('modal/modal_recuperarCorreo_V', [
                    'bandera' => 'acuseRecibo'
                ]);
            }
            else{
                echo 'No existe el correo' . '<br>';
                echo "<a class='Inicio_16' href='javascript:history.go(-3)'>Regresar</a>";
                exit;
            }
        }
        else{
            echo 'Las contraseñas no coinciden' . '<br>';
            echo "<a href='javascript: history.go(-1)'>Regresar</a>";
        }
    }

    // elimina todas las sesiones abiertas
    public function cerrar_Sesion(): RedirectResponse
    {
        session()->forget('id_artista');
        session()->forget('id_comerciante');
        session()->forget('id_periodista');
        session()->forget('id_suscriptor');

        return redirect()->action([InicioController::class]);
        die();
    }
}