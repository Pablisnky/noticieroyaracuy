@extends('layouts.header_Obra')

@section('titulo', 'Obras')

@section('contenido')

    <!-- CARGA SDK FONTAWESONE PARA ICONOS DE REDES SOCIALES -->
    <script src="https://kit.fontawesome.com/2d6db4c67d.js" crossorigin="anonymous"></script>

    <style>
        .full-screen--main{
            color: white; 
            background-color: black; 
            height: 100svh!important;
            box-sizing: border-box;
        }
        html, body {
            /* **Crucial:** Elimina los márgenes predeterminados del navegador */
            margin: 0;
            
            /* Elimina el padding predeterminado (menos común, pero buena práctica) */
            padding: 0;
            
            /* Asegura que el elemento html ocupe el 100% de la altura disponible */
            height: 100%; 
        }

        @media(max-width: 900px){
            .cara {
                position: absolute;
                backface-visibility: hidden;
            }
            .cara.detras {
                background-color: black;
                transform: rotateY(180deg);  
                backface-visibility: hidden;
            }
        }
        @media(min-width: 901px){
            .cont_ObraDetalle--atras-1{
                margin-left: 7%
            }
        }
    </style>

    <div class="full-screen--main">
        
        {{-- ICONO FULLSCREEM  y CERARR --}}
        <div class="cont_ObraDetalle--iconos">
            
            <!-- ICONO FULLSCREEM -->
            <img class="cont_ObraDetalle--fullscreem" id="Abrir" src="{{ asset('/iconos/fullScreem/outline_open_in_full_white_24dp.png') }}"/>
            
            <!-- ICONO CERARR --> 
            <a href="{{ route('museo.VisitaSala', ['id_exposicion' => $detalleObra->ID_Exposicion]) }}"><img class="cont_ObraDetalle--cerrar Default_pointer" id="CerrarVentana" src="{{ asset('/iconos/cerrar/outline_close_white_24dp.png') }}"/></a>
        </div>
        
        <!-- TARJETA QUE GIRA (Version movil) -->
        <div id="Miimagen">	
            <div class="">
                <div class="carta" id="Carta">

                    <!-- LADO FRONTAL DE TARJETA -->
                    <div class="cont_ObraDetalle cara" id="Cont_PinturaDetalle">

                        {{-- DATOS TECNICOS E IMAGEN OBRA --}}
                        <div class="cont_ObraDetalle--img" id="Imagen_Detalle">	

                            <!-- IMAGEN OBRA -->
                            <img class="imagen_3" id="ImagenDetalle" src="{{ asset('/images/centroArte/museo/sala_' . $detalleObra->ID_Sala . '/' . $detalleObra->ID_Exposicion . '/' . $detalleObra->NombreArchivoImagenSala) }}"/>

                            {{-- NOMBRE OBRA --}}
                            <h1 class="cont_ObraDetalle--label--1 Default_quitarEscritorio">{{ $detalleObra->nombreImagenSala }}</h1>
                            {{-- AUTOR OBRA --}}
                            <p class="cont_ObraDetalle--label--2 Default_quitarEscritorio">{{ $detalleObra->autorObraSala }}</p> 
                            {{-- TECNICA OBRA --}}
                            {{-- <p class="cont_ObraDetalle--label--2 Default_quitarEscritorio">{{ $detalleObra->tecnicaImagenSala }}</p>  --}}
                            {{-- DIMENSIONES OBRA --}}
                            {{-- <p class="cont_ObraDetalle--label--2 Default_quitarEscritorio">{{ $detalleObra->medidaImagenSala }}</p>  --}}
                        </div>

                        <!-- BOTONES INFERIORES -->
                        <div class="cont_ObraDetalle--botones">             
                            <!-- FLECHA DE RETROCESO -->
                            <img class="Default_pointer cont_ObraDetalle--iconoLeft" onclick="Llamar_detalleObra('{{ route('DiapositivaObraMuseo', ['id_obra' => $detalleObra->ID_ImagenMuseo, 'id_exposicion' => $detalleObra->ID_Exposicion, 'posicion' => 'Retroceder']) }}')" src="{{ asset('/iconos/chevron/outline_arrow_back_ios_white_24dp.png') }}"/>

                            <!-- BOTON DE GIRO-->
                            <img class="cont_ObraDetalle--giro Default_pointer Default_quitarEscritorio" src="{{ asset('/iconos/giro/outline_switch_right_black_24dp.png') }}" onclick="AtrasTarjeta('Cont_PinturaDetalle')" />
                            
                            <!-- FLECHA DE AVANCE -->
                            <img class="Default_pointer cont_ObraDetalle--iconoRight" onclick="Llamar_detalleObra('{{ route('DiapositivaObraMuseo', ['id_obra' => $detalleObra->ID_ImagenMuseo, 'id_exposicion' => $detalleObra->ID_Exposicion, 'posicion' => 'Avanzar']) }}')" src="{{ asset('/iconos/chevron/outline_arrow_forward_ios_white_24dp.png') }}"/>
                        </div>
                    </div>

                    <!-- LADO POSTERIOR DE TARJETA -->                    
                    {{-- FICHA TECNICA --}}
                    <div class="cont_ObraDetalle--atras cara detras">                        
                        <div class="cont_ObraDetalle--atras-1">

                            {{-- TITULO OBRA --}}
                            <div class="cont_ObraDetalle--div cont_ObraDetalle--color--1">
                                <p class="cont_ObraDetalle--label">Titulo:</p> 
                                <h1 class="cont_ObraDetalle--p1">{{ $detalleObra->nombreImagenSala }}</h1>
                            </div>
                            {{-- AUTOR OBRA --}}
                            <div class="cont_ObraDetalle--div cont_ObraDetalle--color--2">
                                <p class="cont_ObraDetalle--label">Autor:</p> 
                                <p class="cont_ObraDetalle--p1">{{ $detalleObra->autorObraSala }}</p>
                            </div>
                            {{-- AÑO OBRA --}}
                            <div class="cont_ObraDetalle--div cont_ObraDetalle--color--3">
                                <p class="cont_ObraDetalle--label">Año:</p> 
                                <p class="cont_ObraDetalle--p1">{{ $detalleObra->anioImagenSala }}</p>
                            </div>
                            {{-- DIMENSIONES OBRA --}}
                            <div class="cont_ObraDetalle--div cont_ObraDetalle--color--4">
                                <p class="cont_ObraDetalle--label">Dimensiones:</p>
                                <p class="cont_ObraDetalle--p1">{{ $detalleObra->medidaImagenSala }}</p> 
                            </div>
                            {{-- TECNICA OBRA --}}
                            <div class="cont_ObraDetalle--div cont_ObraDetalle--color--5">
                                <p class="cont_ObraDetalle--label">Tecnica:</p>
                                <p class="cont_ObraDetalle--p1">{{ $detalleObra->tecnicaImagenSala }}</p> 
                            </div>
                            {{-- COLECCION OBRA --}}
                            <div class="cont_ObraDetalle--div cont_ObraDetalle--color--6">
                                <p class="cont_ObraDetalle--label">Serie:</p>
                                <p class="cont_ObraDetalle--p1">{{ $detalleObra->coleccionObra }}</p> 
                            </div>
                            {{-- <div class="cont_ObraDetalle--div cont_ObraDetalle--color--7">
                                <p class="cont_ObraDetalle--label ">Descripción:</p>
                                <p class="cont_ObraDetalle--p1">{{ $detalleObra->descripcionObra }}</p> 
                            </div> --}}
                        </div>

                        <!-- BOTON DE GIRO-->
                        <div class="cont_ObraDetalle--boton">
                            <img class="cont_ObraDetalle--giro Default_pointer Default_quitarEscritorio" onclick="FrenteTarjeta('Cont_PinturaDetalle')" src="{{ asset('/iconos/giro/outline_switch_right_black_24dp.png') }}"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
        
    <script src="{{ asset('/js/E_DetalleObraMuseo.js?v=' . rand()) }}"></script> 
    <script src="{{ asset('/js/A_DetallesObraMuseo.js?v=' . rand()) }}"></script> 
    <script src="{{ asset('/js/FullScreem.js?v=' . rand()) }}"></script> 

@endsection()