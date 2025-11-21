<!-- MENU LATERAL -->

<nav>
    <div class="cont_panel--menu">
        <div class="cont_panel--div-1">
            <a class="h_2 bordeAlerta" href="{{ url('admin') }}">{{ session('nombreAdministrador') }}  {{ session('apellidoAdministrador') }}</a>
        </div>          
        
        <ul class="cont_panel--ul">

            <!-- AGREGAR OBRA -->
            <li><a class="cont_panel--li" href="{{ route('PanelSubasta') }}" rel="noopener noreferrer">Subastas</a></li>
            <li><a class="cont_panel--li" href="{{ route('AbrirSubasta') }}" rel="noopener noreferrer">Abrir subasta</a>                                        
            <li><a class="cont_panel--li" href="../admin/" rel="noopener noreferrer">Panel administrador</a></li>
            
            <li><hr class="hr--panel"></li>
            <li><label class="cont_panel--li Default_pointer" onclick="cerrarSecion('{{ route('CerrarSesion') }}')">Cerrar sesión</label></li>
        </ul>
    </div>
</nav>