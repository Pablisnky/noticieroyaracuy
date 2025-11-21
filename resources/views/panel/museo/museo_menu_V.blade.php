<!-- MENU LATERAL -->

<nav>
    <div class="cont_panel--menu" id="MenuResponsive" onmouseover="MostrarModal()">
        <div class="cont_panel--div-1">
            {{-- <a class="h_2 bordeAlerta" href="{{ route('PerfilArtista', ['id_artista' => session('id_artista')]) }}">{{ session('nombreArtista') }}  {{ session('apellidoArtista') }}</a> --}}
        </div>          
        
        <ul class="cont_panel--ul">

            <!-- OBRAS -->
            {{-- <li><a class="cont_panel--li" href="{{ route('ObrasArtista', ['id_artista' => session('id_artista')]) }}" rel="noopener noreferrer">Obras</a></li> --}}

            <!-- AGREGAR OBRA -->
            {{-- <li><a class="cont_panel--li" href="{{ route('AgregarObra', ['id_artista' => session('id_artista')]) }}" rel="noopener noreferrer">Agregar obra</a></li> --}}

            <!-- ROLES -->
            {{-- <li><a class="cont_panel--li" href="" rel="noopener noreferrer">Cambio de rol</a></li> --}}
            
            <li><hr class="hr--panel"></li>
            <li><label class="cont_panel--li Default_pointer" onclick="cerrarSecion('{{ route('CerrarSesion') }}')">Cerrar sesión</label></li>
        </ul>
    </div>
</nav>

    <!-- ventana modal que muestra que se debe insertar la imagen de perfil del artista, antes de subir una obra -->
    @if(session('perfilArtistaCompleto') == 'incompleto')
        <section class="sectionModal Default_ocultar" id="Mostrar_modal">
            <div class="contenedor_24 contenedor_24--widt">
                <h1 class="h1_1 h1_4 bandaAlerta">Completa tu perfil.</h1>

                <p class="cont_modal--p">Es necesario una imagen de perfil para tu catalogo de obras.</h2>
            
                <a class="boton cont_modal--boton" href="{{ route('PerfilArtista', ['id_artista' => session('id_artista')]) }}">Ver perfil</a>
            </div>
        </section>
    @endif

<script>
    function MostrarModal(){
        document.getElementById("Mostrar_modal").style.display = "block"
    }
</script>