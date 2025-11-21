<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ******************************************************************

use App\Http\Controllers\ADNController;

use App\Http\Controllers\CacinoTradeController; 
use App\Http\Controllers\CentroArteController; 
use App\Http\Controllers\CleyController; 
use App\Http\Controllers\DirectorioProfesionalController; 
use App\Http\Controllers\ExpresionVisualController;
use App\Http\Controllers\EfemerideController;  
use App\Http\Controllers\EmergentesController;
use App\Http\Controllers\EventosController; 
use App\Http\Controllers\GaleriaArteController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\MuseoController;
use App\Http\Controllers\NoticiasController;  
use App\Http\Controllers\PanelAdministradorController;
use App\Http\Controllers\PanelArtistaController;
use App\Http\Controllers\PanelDenunciasController;
use App\Http\Controllers\PanelExpresionController;
use App\Http\Controllers\PanelPeriodistaController;
use App\Http\Controllers\PanelMarketplaceController;   
use App\Http\Controllers\PanelMuseoController;    
use App\Http\Controllers\PanelSubastaController;
use App\Http\Controllers\SubastaController; 
use App\Http\Controllers\PanelSuscriptorController; 
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\SuscriptorController; 
use App\Http\Controllers\YaracuyVideoController; 

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


// Metodos para actuar sobre la base de datos CRUD
// Create  -> POST
// Read    -> GET
// Update  -> PUT
// Delete  -> DELETE

// Route::get('/', function () {
//     return view('welcome');
// });

// Se utiliza el metodo view cuando se va a mostrar una pagina estatica, se carga sin pasar por el controlador 
// (url dada a criterio personal, ruta del archivo en la carpeta views, nombre de la ruta conectda al enlace del menu)
// Route::view("/homepage", "homepage");


// ******************************************************  
Route::get('/', InicioController::class)->name('NoticiasPortada');
// Route::get("roles/{correo}", RolController::class)->name('Roles'); 
Route::get('nuestroADN', ADNController::class)->name('nuestroADN');

// EfemerideController ***************************************************** 
Route::get('efemeride', EfemerideController::class)->name('Efemeride');

// DirectorioProfesionalController ********************************* 
// Route::get('directorio/profesional', [DirectorioProfesionalController::class, 'index'])->name('DirectorioProfesional'); 
// Route::get("directorio/categoria/{nombreCategoria}", [DirectorioProfesionalController::class, 'directorioCategoria'])->name('Dir_Abogados');

// YaracuyVideoController ******************************************
Route::get('yaracuyVideo', [YaracuyVideoController::class, 'index'])->name('YaracuyVideo');
// Route::get('yaracuyVideo/compartirWhatsApp/{id_yaracuyEnVideo}', [YaracuyVideoController::class, 'redesSociales'])->name('CompartirWhatsApp');
// // via AJAX
// Route::get('yaracuyVideo/{id_yaracuyEnVideo}/{recorrido}', [YaracuyVideoController::class, 'recorridoVideos'])->name('RecorridoVideos');

// LoginController *************************************************
Route::get("login/formulario/{id}/{bandera?}/{id_comentario?}", [LoginController::class, 'index'])->name('Login');
Route::post('login/inicioSesion', [LoginController::class, 'validarSesion'])->name('ValidarSesion'); 
Route::get('login/cerrarSesion', [LoginController::class, 'cerrar_Sesion'])->name('CerrarSesion');
Route::get('login/solicitarClave', [LoginController::class, 'solicitudNuevaCLave'])->name('SolicitudNuevaCLave');
Route::post('login/recuperarClave', [LoginController::class, 'recuperar_Clave'])->name('RecuperarClave'); 
Route::post('login/recibeClave', [LoginController::class, 'recibeCodigoRecuperacion'])->name('RecibeCodigoRecuperacion');
Route::post('login/recibeNuevaClave', [LoginController::class, 'recibeCambioClave'])->name('RecibeCambioClave');

// RegistroController ******************************************************
// Route::get("registro/registroUsuario", [RegistroController::class, 'registro'])->name('Registro');
// Route::post("registro/usuario", [RegistroController::class, 'recibeRegistroSuscriptor'])->name('RecibeRegistro');
// Route::post('registro/dashboard', [RegistroController::class, 'dashboardPanelRegistro'])->name('DashboardPanelRegistro');
// // via AJAX
// Route::get("registro/verificaCorreo/{correo}", [RegistroController::class, 'verificar_correo']);

// NoticiasController ******************************************************
Route::controller(NoticiasController::class)->group(function(){
    Route::get('noticias', 'index')->name('Noticias');   
//     Route::get('noticias/detalleNoticia/{id_noticia}/{anuncio?}/', 'detalleNoticia')->name('DetalleNoticia');   
//     Route::get('noticias/archivo/{id_seccion}', 'archivo')->name('Archivo');
//     Route::get('noticias/archivo/{id_seccion}/{pagina}', 'archivo')->name('ArchivoPaginacion'); 
//     // Route::get('noticias/archivo/{id_seccion}/{pagina}', 'archivo')->name('PaginacionNumerada');
//     // via Ajax 
//     Route::get('noticia/verificaLogin/{ID_Noticia}/{bandera}/{ID_Comentario}','Verificar_Login')->name('NoticiaLogin');
//     // Route::get('noticia/{id_noticia}/{comentario}', 'recibeComentario');
//     Route::get('noticia/detalleNoticia/miniatura/{id_imagen}','muestraImagenSeleccionada')->name('VerMiniatura');
//     Route::get('noticia/filtrarMunicipio/{seccion}/{municipio}','filtrarMunicipio')->name('FiltrarMunicipio');
//     Route::get('noticia/quitarFiltro/{seccion}','quitarFIltroMunicipio')->name('QuitarFiltroMunicicpio');
    Route::get('terminal','noticias_terminal')->name('NoticiasTerminal');
//     Route::get("galeriaArte/publicidad/anunciante/{id_anunciante}",'anunciante')->name('Anunciante');
});

// MarketplaceController ******************************************************
Route::get("marketplace", [MarketplaceController::class, 'index'])->name('Marketplace');
// Route::get("marketplace/categoria", [MarketplaceController::class, 'categoria'])->name('Categoria');
// Route::get("marketplace/catalogo/secciones/{id_comerciante}/{id_seccion}", [MarketplaceController::class, 'Secciones'])->name('SeccionesTienda');
// Route::get("marketplace/categoria/{nombreCategoria}", [MarketplaceController::class, 'tiendasCategoria'])->name('TiendasCategoria');
// Route::get("marketplace/productoAmpliado/{id_producto}/{bandera}", [MarketplaceController::class, 'productoAmpliado'])->name('ProductoAmpliado');
// Route::get("marketplace/catalogo/{id_comerciante}", [MarketplaceController::class, 'catalogo'])->name('Catalogo'); 
// Route::post('marketplace/pedido', [MarketplaceController::class, 'recibePedido'])->name('RecibePedido'); 
// // via Ajax desde A_Catalogo.js
// Route::get("marketplace/carrito/{id_comerciante}/{dolar}", [MarketplaceController::class, 'verCarrito'])->name('VerCarrito');
// Route::get("marketplace/dolar", [MarketplaceController::class, 'dolarHoy']);
// // via Ajax desde A_Catalogo.js con ruta absoluta escrita explicitamente porque se necesita un parametro para psar a la respuesta de la funcion
// Route::get('/marketplace/mostrarUsuario/{Cedula}', [MarketplaceController::class, 'mostrarUsuario']);
// Route::get('marketplace/miniatura/{id_imagen}', [MarketplaceController::class, 'muestraImagenSeleccionada'])->name('VerMiniaturaProducto');

// CentroArteController ******************************************************
Route::get("centroArte/centroArte_V", [CentroArteController::class, 'index'])->name('CentroArte');

// GaleriaArteController ******************************************************
Route::get("centroArte/galeriaArte", [GaleriaArteController::class, 'index'])->name('GaleriaArte');
// Route::get("centroArte/galeriaArte/artista/{id_artista}", [GaleriaArteController::class, 'artistas'])->name('Artista');
// // desde E_Artista.js con ruta absoluta escrita explicitamente porque se necesita un parametro para psar a la respuesta de la funcion
// Route::get("centroArte/galeriaArte/obras/{ID_Obra}", [GaleriaArteController::class, 'detalleObra']);
// // via Ajax desde A_DetalleObra.js
// Route::get("centroArte/galeriaArte/obras/{id_obra}/{id_artista}/{posicion}", [GaleriaArteController::class, 'diapositivaObra'])->name('DiapositivaObra');

// EmergentesController ******************************************************
Route::get("centroArte/galeriaEmergente", [EmergentesController::class, 'index'])->name('GaleriaEmergente');
// Route::get("centroArte/emergente/{id_artista}", [EmergentesController::class, 'emergente'])->name('Emergente');
// // desde E_Emergente.js con ruta absoluta escrita explicitamente porque se necesita un parametro para psar a la respuesta de la funcion
// Route::get("centroArte/emergente/obras/{ID_Obra}", [EmergentesController::class, 'detalleObra']);

// ExpresionVisualController ******************************************************
Route::get("centroArte/expresionVisual", [ExpresionVisualController::class, 'index'])->name('ExpresionVisual');
// Route::get("centroArte/expresionVisual/muestra/{id_muestra}", [ExpresionVisualController::class, 'verMuestra'])->name('VisitaMuestra');
// // desde E_ObrasEnSalaMuseo.js con ruta absoluta escrita explicitamente porque se necesita un parametro para psar a la respuesta de la funcion
// Route::get("centroArte/expresionVisual/muestra/obra/{id_muestra}/{id_obra}", [ExpresionVisualController::class, 'detalleObraMuestra']); 
// // via Ajax desde A_DetalleObraExpresion.js
// Route::get("centroArte/expresionVisual/muestra/obraDetalle/{id_obra}/{id_muestra}/{posicion}", [ExpresionVisualController::class, 'diapositivaObra'])->name('DiapositivaObraExpresion');

// MuseoController ******************************************************
Route::get("centroArte/museo", [MuseoController::class, 'index'])->name('Museo'); 
// Route::get("centroArte/museo/antesala/{id_exposicion}", [MuseoController::class, 'sala'])->name('museo.Sala');
// Route::get("centroArte/museo/sala/{id_exposicion}", [MuseoController::class, 'muestraSala'])->name('museo.VisitaSala');
// // desde E_ObrasEnSalaMuseo.js con ruta absoluta escrita explicitamente porque se necesita un parametro para pasar a la respuesta de la funcion
// Route::get("centroArte/museo/sala/obra/{id_sala}/{id_obra}", [MuseoController::class, 'detalleObraSalaMuseo']); 
// // via Ajax desde A_DetalleObra.js
// Route::get("centroArte/museo/sala/obraDetalle/{id_obra}/{id_exposicion}/{posicion}", [MuseoController::class, 'diapositivaObra'])->name('DiapositivaObraMuseo');

// SubastaController ******************************************************  
Route::get("centroArte/subastas", [SubastaController::class, 'index'])->name('Subastas'); 
// Route::get("centroArte/subastaVigente", [SubastaController::class, 'subastasVigentes'])->name('SubastasVigentes');
Route::get("centroArte/subasta/modalPromocion", [SubastaController::class, 'modalPromocion'])->name('ModalPromocion');
// Route::get("centroArte/subasta/{id_subasta}", [SubastaController::class, 'detalleSubasta'])->name('DetalleSubasta');
// // desde E_ObrasSubastada.js con ruta absoluta escrita explicitamente porque se necesita un parametro para pasar a la respuesta de la funcion
// Route::get("centroArte/subasta/detalleObrasubasta/{id_subasta}/{id_obra}", [SubastaController::class, 'detalleObraSubasta'])->name('DetalleObraSubasta');  
// // via Ajax   
// Route::get('centroArte/subasta/verificaLogin/{id_obra}/{bandera}', [SubastaController::class, 'Verificar_Login'])->name('SubastaLogin');
// // construida desde JS
// Route::get('centroArte/subasta/detalle/obra/{id_obra}', [SubastaController::class, 'ampliarDetalle']);
// Route::post('centroArte/subasta/recibepuja', [SubastaController::class, 'recibePuja'])->name('RecibePuja');
// Route::get('centroArte/subasta/invitacion/postulacion', [SubastaController::class, 'invitacionSubasta'])->name('subasta.invitacion');
// Route::get('centroArte/subasta/invitacion/formulario', [SubastaController::class, 'formularioPostulacion'])->name('subasta.formulario');
// Route::post('centroArte/subasta/form/postulacion/', [SubastaController::class, 'store'])->name('subasta.store');
 
// // EventosController ********************************************************** 
Route::get("eventos", [EventosController::class, 'index'])->name('Eventos');
// Route::get("eventos/{id_agenda}", [EventosController::class, 'redes_sociales'])->name('EventoAgendado');
// Route::get("eventos/detalle/{id_evento}", [EventosController::class, 'detalleEvento'])->name('DetalleEvento');

// // SuscriptorController *******************************************************
// Route::get("suscriptor/{id_suscriptor}", [SuscriptorController::class, 'accesoSuscriptor'])->name('Suscriptor');
// // Route::get("suscriptor/{ID_Suscriptor}", [SuscriptorController::class, 'accesoSuscriptor'])->name('DashboardSuscriptor');
// Route::get("suscriptor/perfil/{id_suscriptor}", [SuscriptorController::class, 'perfil_suscriptor'])->name('PerfilSuscriptor');
// Route::post("suscriptor/actualizarPerfil", [SuscriptorController::class, 'actualizarPerfilSuscriptor'])->name('ActualizaPerfilSuscriptor');

// // CleyController *******************************************************
Route::get('cley', [CleyController::class, 'index'])->name('Cley.Principal');
























// RUTAS PRIVADAS 

// PanelAdministradorController ******************************************************
Route::get("admin/", [PanelAdministradorController::class, 'index']);
// // Route::get("admin/", [AdministradorController::class, 'index'])->name('Administrador.Dasboard');
// // Route::get("admin/artista/{id_artista}", [AdministradorController::class, 'index'])->name('Administrador.ArtistafichaTecnica');

// // PanelSuscriptorController ******************************************************
// Route::get('panelSuscriptor/{id}/{bandera}', [PanelSuscriptorController::class, 'crear_Rol'])->name('CrearRol');

// // PanelDenunciasController **************************************************
// Route::get("denuncias/{ID_Suscriptor}", [PanelDenunciasController::class, 'index'])->name('SuscriptorDenuncias'); 

// // PanelMarketplaceController ***************************************** 
// Route::post("panelComerciante/actualizarPerfil", [PanelMarketplaceController::class, 'recibePerfilComerciante'])->name('ActualizaPerfilComerciante');
// Route::get('panelComerciante/{id_comerciante}', [PanelMarketplaceController::class, 'perfil_comerciante'])->name('Perfil_comerciante');
// Route::get("marketplace/actualizar/{id_producto}/{opcion}", [PanelMarketplaceController::class, 'actualizarProducto'])->name('ActualizarProducto');
// Route::get("marketplace/agregarProducto/{id_comerciante}", [PanelMarketplaceController::class, 'agregar'])->name('AgregarProducto');
// Route::post("marketplace/productoAgregar", [PanelMarketplaceController::class, 'recibeProductoAgregar'])->name('RecibeProductoAgregado');
// Route::post("marketplace/datosActualizar", [PanelMarketplaceController::class, 'recibeAtualizarProducto'])->name('RecibeAtualizarProducto');
// Route::get('marketplace/eliminaProducto/{id_producto}/{id_opcion}', [PanelMarketplaceController::class, 'eliminarProducto'])->name('EliminarProducto'); 
// Route::get("marketplace/{id_comerciante}", [PanelMarketplaceController::class, 'index'])->name('PanelProducto');
// Route::get('marketplace/eliminarImgProducto/{id_imagenSec}', [PanelMarketplaceController::class, 'eliminar_imagenSecundariaProducto'])->name('EliminarImgSecundariaPRoducto');
// // ajax 
// Route::get('marketplace/eliminaSeccion/{id_seccion}', [PanelMarketplaceController::class, 'eliminarSeccion'])->name('EliminarSeccion'); 
// Route::get("marketplace/actualizarSeccion/{seccion}/{is_seccion}", [PanelMarketplaceController::class, 'actualizarSeccion'])->name('ActualizaSecions');

// // PanelArtistaController ****************************************************    
// Route::put("artista/actualizarPerfil/", [PanelArtistaController::class, 'actualizarPerfil_artista'])->name('ActualizaPerfilArtista');
// Route::get("artista/agregarObra/{id_artista}", [PanelArtistaController::class, 'CargarObras'])->name('AgregarObra'); 
// Route::get("artista/perfil/{id_artista}", [PanelArtistaController::class, 'perfil_artista'])->name('PerfilArtista'); 
// Route::post("artista/obraAgregar", [PanelArtistaController::class, 'recibeObraGregar'])->name('RecibeObra');  
// Route::get("artista/{id_artista}", [PanelArtistaController::class, 'index'])->name('ObrasArtista');
// Route::get("artista/actualizar/{id_obra}", [PanelArtistaController::class, 'actualizarObra'])->name('ActualizarObra');
// Route::get('artista/eliminaObra/{id_obra}', [PanelArtistaController::class, 'eliminar_obra'])->name('EliminarObra'); 
// Route::put('artista/recibeObra/actualizar', [PanelArtistaController::class, 'recibe_actualizarObra'])->name('RecibeActualizarObra');

// // PanelPeriodistaController *************************************************
// Route::get('panelPeriodista/buscar/titulares/noticias/generales/{titular}', [PanelPeriodistaController::class, 'buscadorTitulares']); 
// Route::get('panelPeriodista/agregar', [PanelPeriodistaController::class, 'agregar_noticia'])->name('AgregarNoticia');
// Route::post("panelPeriodista/actualizarPerfil", [PanelPeriodistaController::class, 'recibePerfilPeriodista'])->name('ActualizaPerfilPeriodista');
// Route::get("panelPeriodista/actualizar/anuncio/publicidad/{id_anuncio}", [PanelPeriodistaController::class, 'actualizar_publicidad'])->name('PanelPeriodista.ActualizarPublicidad');
// Route::post("panelPeriodista/actualizarPubliciadad", [PanelPeriodistaController::class, 'recibe_actualizar_publicidad'])->name('PanelPeriodista.RecibeActualizaPublicidad');
Route::get('panelPeriodista', [PanelPeriodistaController::class, 'index'])->name('Index');   
// Route::post("panelPeriodista/correo", [PanelPeriodistaController::class, 'acuse_recibo'])->name('AcuseRecibo');
// Route::get('panelPeriodista/agenda', [PanelPeriodistaController::class, 'agenda'])->name('Agenda');  
// Route::get('panelPeriodista/efemeride', [PanelPeriodistaController::class, 'efemerides'])->name('Efemerides');  
// Route::get('panelPeriodista/mostrar/publicidad/{id_periodista}', [PanelPeriodistaController::class, 'mostrar_publicidad'])->name('PanelPeriodista.MostrarPublicidad');
// Route::get('panelPeriodista/agregarAgenda', [PanelPeriodistaController::class, 'agregar_agenda'])->name('AgregarAgenda');
// Route::get('panelPeriodista/agregarEfemeride', [PanelPeriodistaController::class, 'agregar_efemeride'])->name('AgregarEfemeride');
// Route::get('panelPeriodista/agregarPublicidad', [PanelPeriodistaController::class, 'agregar_publicidad'])->name('PanelPeriodista.AgregarPublicidad'); 
// Route::put('panelPeriodista/recibeActualizar/', [PanelPeriodistaController::class, 'recibeNoti_actualizada'])->name('RecibeActualizarNoticia');
// Route::put('panelPeriodista/recibe/agenda/actualizar/', [PanelPeriodistaController::class, 'recibeAgenda_actualizada'])->name('RecibeAgendaActualizada');
// Route::post("panelPeriodista/recibeAgregar", [PanelPeriodistaController::class, 'recibeAgregarNoticia'])->name('RecibeAgregarNoticia'); 
// Route::post("panelPeriodista/recibeEfemeride", [PanelPeriodistaController::class, 'recibeEfemerideAgregada'])->name('RecibeEfemerideAgregada');
// Route::post("panelPeriodista/recibeAgenda", [PanelPeriodistaController::class, 'recibeAgendaAgregada'])->name('RecibeAgendaAgregada');
// Route::post("panelPeriodista/recibePublicidad", [PanelPeriodistaController::class, 'recibePublicidadAgregada'])->name('PanelPeriodista.recibePublicidadAgregada');
// Route::get("panelPeriodista/Publicidad/asignada", [PanelPeriodistaController::class, 'publicidad_asignada']);
// Route::get('panelPeriodista/secciones', [PanelPeriodistaController::class, 'secciones'])->name('SeccionesNoticia'); 
// Route::get('panelPeriodista/anuncios', [PanelPeriodistaController::class, 'publicidad_asignada'])->name('PanelPeriodista.PublicidadAsignada'); 
// Route::get('panelPeriodista/YaracuyVideo', [PanelPeriodistaController::class, 'YaracuyEnVideo'])->name('PanelPeriodista.YaracuyVideo');   
// Route::get('panelPeriodista/agregarYaracuyVideo', [PanelPeriodistaController::class, 'agregar_YaracuyEnVideo'])->name('PanelPeriodista.AgregarYaracuyEnVideo'); 
// Route::get("panelPeriodista/ActualizarYaracuyEnVideo/{ID_YaracuyEnVideo}", [PanelPeriodistaController::class, 'actualizar_YaracuyEnVideo'])->name('PanelPeriodista.ActualizarYaracuyEnVideo');
// Route::get('panelPeriodista/eliminarYaracuyVideo/{ID_YaracuyEnVideo}', [PanelPeriodistaController::class, 'eliminar_YaracuyEnVideo'])->name('PanelPeriodista.EliminarYaracuyEnVideo');
// Route::post("panelPeriodista/RecibeYaracuyEnVideoAgregado", [PanelPeriodistaController::class, 'RecibeYaracuyEnVideoAgregado'])->name('RecibeYaracuyEnVideoAgregado');

// Route::get('panelPeriodista/buscar/titulares/noticias/generales/{titular}', [PanelPeriodistaController::class, 'buscadorTitulares'])->name('BuscarTitular'); 
// Route::get('panelPeriodista/actualizar/agenda/{id_agenda}', [PanelPeriodistaController::class, 'actualizar_agenda'])->name('ActualizarAgenda');

// Route::get('panelPeriodista/actualizar/{id_noticia}/{bandera}', [PanelPeriodistaController::class, 'actualizar_noticia'])->name('ActualizarNoticia');
// Route::get('panelPeriodista/eliminaNoticia/{id_noticia}', [PanelPeriodistaController::class, 'eliminar_noticia'])->name('EliminarNoticia');  
// Route::get('panelPeriodista/eliminaEfemeride/{id_efemeride}', [PanelPeriodistaController::class, 'eliminar_efemeride'])->name('EliminarEfemeride');  
// Route::get('panelPeriodista/elimina/publicidad/{id_anuncio}', [PanelPeriodistaController::class, 'eliminar_publicidad'])->name('PanelPeriodista.EliminarAnuncio');   

// Route::get('panelPeriodista/eliminaAgenda/{id_agenda}', [PanelPeriodistaController::class, 'eliminar_agenda'])->name('EliminarAgenda'); 
// Route::get('panelPeriodista/actualizarNoticia/{id_imagenSec}', [PanelPeriodistaController::class, 'eliminar_imagenSecundariaNoticia'])->name('EliminarImgSecundaria');  
// Route::get('panelPeriodista/filtarsecciones/{seccion}', [PanelPeriodistaController::class, 'filtrarNoticiaSeccion'])->name('FiltrarNoticiaSeccion'); 
// Route::get('panelPeriodista/{id_periodista}', [PanelPeriodistaController::class, 'perfil_periodista'])->name('Perfil_periodista');
// Route::get('panelPeriodista/compartir/{id_noticia}/{redSocial}', [PanelPeriodistaController::class, 'noticia_compartida'])->name('CompartirNoticia');
// Route::get('panelPeriodista/noticias/Generales/{pagina?}', [PanelPeriodistaController::class, 'not_Generales'])->name('NoticiasGenerales');
// Route::get('panelPeriodista/redSocial/{id_noticia}', [PanelPeriodistaController::class, 'instagram'])->name('Instagram'); 

// // PanelMuseoController *************************************************
Route::get('panelMuseo/', [PanelMuseoController::class, 'index'])->name('MuseoPanel'); 
// Route::get("panelMuseo/agregarObra/{id_sala}/{id_exposicion}", [PanelMuseoController::class, 'CargarObras'])->name('AgregarObraMuseo');  
// Route::post("panelMuseo/recibeMuestra", [PanelMuseoController::class, 'recibeMuestra'])->name('RecibeMuestra');
// Route::post("panelMuseo/obraAgregar", [PanelMuseoController::class, 'recibeObraAGregar'])->name('RecibeObraMuseo'); 
// Route::get('panelMuseo/sala/{id_sala}/{id_exposicion}', [PanelMuseoController::class, 'verSala'])->name('VerSala');  
// Route::get('panelMuseo/muestras', [PanelMuseoController::class, 'abrirMuestra'])->name('AbrirMuestraMuseo');  
// Route::get("panelMuseo/actualizar/{id_obra}", [PanelMuseoController::class, 'actualizarObra'])->name('ActualizarObraMuseo');
// Route::get('panelMuseo/eliminaObra/{id_obra}', [PanelMuseoController::class, 'eliminar_obra'])->name('EliminarObraMuseo'); 
// Route::put('panelMuseo/recibeObra/actualizar', [PanelMuseoController::class, 'recibe_actualizarObra'])->name('RecibeActualizarObraMuseo');

// // PanelExpresionController *************************************************
Route::get('panelExpresion/', [PanelExpresionController::class, 'index'])->name('PanelExpresion');  
// Route::get('panelExpresion/muestras', [PanelExpresionController::class, 'abrirMuestra'])->name('AbrirMuestraExpresion');  
// Route::post("panelExpresion/recibeMuestra", [PanelExpresionController::class, 'recibeMuestra'])->name('RecibeMuestraExpresion');   
// Route::get('panelExpresion/muestra/{id_muestra}', [PanelExpresionController::class, 'verMuestra'])->name('VerMuestraExpre'); 
// Route::get("panelExpresion/agregarObra/{id_muestra}", [PanelExpresionController::class, 'CargarObras'])->name('AgregarObraExpresion');  
// Route::post("panelExpresion/obraAgregar", [PanelExpresionController::class, 'recibeObraAGregar'])->name('RecibeObraExpresion'); 
// Route::get("panelExpresion/actualizar/{id_imagenExpre}", [PanelExpresionController::class, 'actualizarObra'])->name('ActualizarObraExpresion'); 
// Route::put('panelExpresion/recibeObra/actualizar', [PanelExpresionController::class, 'recibe_actualizarObra'])->name('RecibeActualizarObraExpresion');

// // PanelSubastaController *************************************************
Route::get('panelSubasta/', [PanelSubastaController::class, 'index'])->name('PanelSubasta');  
Route::get('panelSubasta/subastas', [PanelSubastaController::class, 'abrirSubasta'])->name('AbrirSubasta');  
Route::post("panelSubasta/recibeSubasta", [PanelSubastaController::class, 'recibeSubasta'])->name('RecibeSubasta');   
// Route::get('panelSubasta/formularioRecepcion', [PanelSubastaController::class, 'recepcionObras'])->name('RecepcionObras');
Route::get("panelSubasta/subastas/{id_subasta}", [PanelSubastaController::class, 'verSubasta'])->name('VerSubasta');   
Route::get("panelSubasta/subastas/agregar/{id_subasta}", [PanelSubastaController::class, 'CargarObras'])->name('AgregarObraSubasta');   
Route::post("panelSubasta/obraAgregar", [PanelSubastaController::class, 'recibeObraAGregar'])->name('RecibeObraSubasta');  
Route::get("panelSubasta/actualizar/{id_imagenSubasta}", [PanelSubastaController::class, 'actualizarObra'])->name('ActualizarObraSubasta'); 
Route::put('panelSubasta/recibeObra/actualizar', [PanelSubastaController::class, 'recibe_actualizarObra'])->name('RecibeActualizarObraSubasta');





// Metodos para actuar sobre la base de datos CRUD
// Create  -> POST
// Read    -> GET
// Update  -> PUT
// Delete  -> DELETE