<!-- MENSAJES EMERGENTES-->

@if($Notificacion = Session::get('Noticia_creada'))
    <p class="noticiaCreada borde_1">{{ $Notificacion }} </p>
@endif

{{-- @if(Session::get('Noticia_eliminada')) NO fuanicoa porque se esta eliminano via ajax.
    <p class="noticiaCreada borde_1">Noticia eliminada exitosamente</p>
@endif --}}

@if($Notificacion = Session::get('Correo_enviado'))
    <p class="noticiaCreada borde_1">{{ $Notificacion }}</p>
@endif

@if($Notificacion = Session::get('Perfil_actualizado'))
    <p class="noticiaCreada borde_1">{{ $Notificacion }}</p>
@endif
