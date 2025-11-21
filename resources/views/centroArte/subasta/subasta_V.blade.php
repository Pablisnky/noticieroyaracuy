@extends('layouts.header_Noticia')

@section('titulo', 'Subasta')

@section('contenido')	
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

    <div class="cont_Artista--main">
        <div style="" class="cont_galeria--texto" id="ConoDesplegar">
            <!-- ICONO REGRESAR --> 
            <div style="margin-right: 20px"> 
                <a style="" href="{{ route('CentroArte') }}"><img class="" src="{{ asset('/iconos/flecha/outline_arrow_back_black_24dp.png') }}"/></a>
            </div>
            
            <div>
                <h1 class="h_1">Subasta</h1>
                <small class="small_3 Default_font--black">Arte yaracuyano y mas</small>                                                            
            </div>   
        </div>

        <!-- OBRAS EN SUBASTA -->
        <div class="cont_Artista--botones">
            @foreach($subasta as $Row)
                <div class="cont_artista--informacion"> 
                    <a href="{{ route('DetalleSubasta', ['id_subasta' => $Row->ID_Subasta]) }}">
                        <figure class="efectoZoom"> 
                            <img class="cont_Artista--img borde_1 efectoBrillo efectoZoom--imagen" name="imagenNoticia" alt="Fotografia Artista" src="{{ asset('/images/centroArte/subasta/subasta_' . $Row->ID_Subasta . '/' . $Row->NombreArchivoObraSubasta) }}"/>
                        </figure> 
                    </a>
                    <div>
                        <p class="cont_Artista--leyenda_2">Inicia:{{ $Row->fechaInicioSubasta }}</p>
                        <p class="cont_Artista--leyenda_2">Culmina: {{ $Row->fechaCulminaSubasta }}</p>
                    </div>
                </div>    
            @endforeach
        </div> 
    </div>

    <script src="{{ asset('/js/funcionesVarias.js?v='. rand()) }}"></script>
@endsection()