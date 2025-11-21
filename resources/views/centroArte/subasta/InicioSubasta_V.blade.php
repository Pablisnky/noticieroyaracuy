@extends('layouts.header_Noticia')

@section('titulo', 'Subastas')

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
            <div>
                <h1 class="h_1">Subastas</h1>
                <small class="small_3 Default_font--black">Arte</small>
            </div>             
        </div>

        <div class="cont_Artista--botones">

            
            <div class="cont_artista--informacion"> 

                {{-- ARTISTAS CONSAGRADOS --}}
                <a href="{{ route('GaleriaArte') }}">
                    <figure class="efectoZoom"> 
                        <img class="cont_Artista--img borde_1 efectoBrillo efectoZoom--imagen" name="imagenNoticia" alt="Fotografia Artista" src="{{ asset('/images/centroArte/unnamed.jpg') }}"/>
                    </figure> 
                </a>
                <div style="text-align: center; width: 90%; margin: auto">
                    <p class="cont_Artista--leyenda_1 Default_font--black">Artistas yaracuyanos</p>
                    {{-- <p class="cont_Artista--leyenda_2">{{ $Row->estadoArtista . ' - ' . $Row->paisArtista }}</p> --}}
                </div>
            </div>    
        </div> 
    </div>

    <script src="{{ asset('/js/funcionesVarias.js?v='. rand()) }}"></script>
@endsection()