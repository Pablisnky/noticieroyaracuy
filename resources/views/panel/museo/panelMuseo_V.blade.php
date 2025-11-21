@extends('layouts.header_suscriptor')

@section('titulo', 'Panel museo')

@section('contenido')	

    <!-- MENU LATERAL -->
    @include('panel/museo/panelMuseo_menu_V')

    <style>    
        #ConoDesplegar:hover #MenuSecundario{ 
            margin-top: 30vh; 
            opacity: 1;        
            z-index: 3;
        }
        #ConoDesplegar:hover #IconoExpandir{
            transform: rotate(180deg); /*gira el texto para que se lea de abajo hacia arriba*/
            transition: all 0.4s;
        }
        .rotar{        
            transform: rotate(0deg)!important;
            transition: all 0.4s;
        }
    </style>

    <section class="cont_suscrip_productos">
        <div class="cont_Artista--main">
            <div style="" class="cont_galeria--texto" id="ConoDesplegar">
                <h1 class="h_1">Panel museo</h1> 
            </div>

            <div class="cont_Artista--botones">

                <!-- SALAS -->
                @if (count($muestra) > 0)
                    @foreach ($muestra as $Row)
                        <div class="cont_artista--informacion"> 
                            <a href="{{ route('VerSala', ['id_sala' => $Row->ID_Sala, 'id_exposicion' => $Row->ID_Exposicion]) }}">
                                @foreach ($imagenPrincipal as $Key)
					                @if($Row->ID_Exposicion == $Key->ID_Exposicion)
                                        <figure class="efectoZoom"> 
                                            <img class="cont_Artista--img borde_1 efectoBrillo efectoZoom--imagen" name="imagenNoticia" alt="Fotografia Artista" src="{{ asset('/images/centroArte/museo/sala_' . $Row->ID_Sala . '/' . $Row->ID_Exposicion. '/' .  $Key->NombreArchivoImagenSala) }}"/>
                                        </figure> 
                                    @endif
                                @endforeach
                            </a>
                            <div>
                                <p class="cont_Artista--leyenda_1 Default_font--black">Sala {{ $Row->ID_Sala }}</p>
                                <p class="cont_Artista--leyenda_2">{{ $Row->nombreExposicion }}</p>
                                <p class="cont_Artista--leyenda_2">{{ $Row->autorExposicion }}</p>
                            </div>
                        </div> 
                    @endforeach
                @else
                    <p>No hay publicaciones para mostrar.</p>
                @endif     
            </div> 
        </div>
    </section>

    <script src="{{ asset('/js/funcionesVarias.js?v='. rand()) }}"></script>
@endsection()