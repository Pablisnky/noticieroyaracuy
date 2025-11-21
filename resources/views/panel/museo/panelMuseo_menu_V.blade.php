<!-- MENU LATERAL -->

<nav>
    <div class="cont_panel--menu" id="MenuResponsive" >
        <div class="cont_panel--div-1">
            <a class="h_2 bordeAlerta" href="{{ url('admin') }}">{{ session('nombreAdministrador') }}  {{ session('apellidoAdministrador') }}</a>
        </div>          
        
        <ul class="cont_panel--ul">

            <!-- AGREGAR OBRA -->
            <li><a class="cont_panel--li" href="{{ route('MuseoPanel') }}" rel="noopener noreferrer">Salas</a></li>
            <li><a class="cont_panel--li" href="{{ route('AbrirMuestraMuseo') }}" rel="noopener noreferrer">Abrir muestra</a></li>
            {{-- <li><a class="cont_panel--li" href="{{ route('AgregarObraMuseo') }}" rel="noopener noreferrer">Agregar obra</a></li> --}}
            
            <li><hr class="hr--panel"></li>
            <li><label class="cont_panel--li Default_pointer" onclick="cerrarSecion('{{ route('CerrarSesion') }}')">Cerrar sesión</label></li>
        </ul>
    </div>
</nav>