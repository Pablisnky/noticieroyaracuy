@extends('layouts.header_Noticia')

@section('titulo', 'Centro de arte')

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
                <h1 class="h_1">Centro de arte</h1>
                <small class="small_3 Default_font--black">Arte yaracuyano</small>                                                            
            </div>             
        </div>

        <div class="cont_Artista--botones">

            <!-- GALERIA DE ARTE -->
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
            
            <!-- TALENTOS EMERGENTES -->
            <div class="cont_artista--informacion"> 
                <a href="{{ route('GaleriaEmergente') }}">
                    <figure class="efectoZoom"> 
                        <img class="cont_Artista--img borde_1 efectoBrillo efectoZoom--imagen" name="imagenNoticia" alt="Fotografia Artista" src="{{ asset('/images/centroArte/unname_2d.png') }}"/>
                    </figure> 
                </a>
                <div style="text-align: center; width: 90%; margin: auto">
                    <p class="cont_Artista--leyenda_1 Default_font--black">Talentos emergentes</p>
                    {{-- <p class="cont_Artista--leyenda_2">{{ $Row->estadoArtista . ' - ' . $Row->paisArtista }}</p> --}}
                </div>
            </div>    

            <!-- EXPRESION VISUAL -->
            <div class="cont_artista--informacion"> 
                <a href="{{ route('ExpresionVisual') }}">  
                    <figure class="efectoZoom"> 
                        <img class="cont_Artista--img borde_1 efectoBrillo efectoZoom--imagen" name="imagenNoticia" alt="Fotografia Artista" src="{{ asset('/images/centroArte/unnamed_4.png') }}"/>
                    </figure> 
                </a>
                <div style="text-align: center; width: 90%; margin: auto">
                    <p class="cont_Artista--leyenda_1 Default_font--black">AFGalerieArt</p>
                    {{-- <p class="cont_Artista--leyenda_2">{{ $Row->estadoArtista . ' - ' . $Row->paisArtista }}</p> --}}
                </div>
            </div>    

            <!-- MUSEO -->
            <div class="cont_artista--informacion"> 
                <a href="{{ route('Museo') }}">
                    <figure class="efectoZoom"> 
                        <img class="cont_Artista--img borde_1 efectoBrillo efectoZoom--imagen" name="imagenNoticia" alt="Fotografia Artista" src="{{ asset('/images/centroArte/resize_251471_458932544152199_346001621_n.jpg') }}"/>
                    </figure> 
                </a>
                <div style="text-align: center; width: 90%; margin: auto">
                    <p class="cont_Artista--leyenda_1 Default_font--black">Museo Carmelo Fernandez</p>
                    {{-- <p class="cont_Artista--leyenda_2">{{ $Row->estadoArtista . ' - ' . $Row->paisArtista }}</p> --}}
                </div>
            </div>   

            <!-- SUBASTA -->
            <div class="cont_artista--informacion"> 
                <a href="{{ route('ModalPromocion') }}">
                    <figure class="efectoZoom"> 
                        <img class="cont_Artista--img borde_1 efectoBrillo efectoZoom--imagen" name="imagenNoticia" alt="Fotografia Artista" src="{{ asset('/images/centroArte/unnamed.png') }}"/>
                    </figure> 
                </a>
                <div style="text-align: center; width: 90%; margin: auto">
                    <p class="cont_Artista--leyenda_1 Default_font--black">Subastas</p>
                </div>
            </div>   
        </div> 
    </div>

    <script src="{{ asset('/js/funcionesVarias.js?v='. rand()) }}"></script>
@endsection()