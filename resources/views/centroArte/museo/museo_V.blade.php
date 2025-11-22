@extends('layouts.header_Museo')

@section('titulo', 'Museo')

@section('contenido')	

    <div class="cont_museo--main">
        <div class="cont_galeria--texto">

            <!-- ICONO REGRESAR --> 
            <div style="margin-right: 20px"> 
                <a href="{{ route('CentroArte') }}"><img class="" src="{{ asset('/iconos/flecha/outline_arrow_back_black_24dp.png') }}"/></a>
            </div>
            
            <div>
                <h1 class="h_1">Museo Carmelo Fernandez</h1>
                <small class="small_3 Default_font--black">San Felipe - Yaracuy</small>                           
            </div>    
        </div>

        <!-- SALAS -->
        <div class="cont_museo">
            @foreach($salas as $Row)
                <div class="cont_museo--div"> 

                    {{-- IMAGEN SALA --}}
                    <div>
                        @foreach ($imagenPrincipal as $Key)
                            @if($Row->ID_Exposicion == $Key->ID_Exposicion)
                                <a href="{{ route('museo.Sala', ['id_exposicion' => $Row->ID_Exposicion]) }} ">
                                    <figure class="efectoZoom" > 
                                        <img class="cont_museo-img borde_1 efectoBrillo efectoZoom--imagen" name="imagenSala" alt="Fotografia principal" src="{{ asset('/images/centroArte/museo/sala_' . $Row->ID_Sala . '/' . $Key->ID_Exposicion . '/' . $Key->NombreArchivoImagenSala ) }}"/>
                                    </figure> 
                                </a>
                            @endif
                        @endforeach
                    </div>

                    {{-- DATOS SALA --}}
                    <div class="cont_sec">
                        @IF($Row->ID_Sala != 5)
                            <h1>Sala {{ $Row->ID_Sala }}</h1>
                        @else
                            <h1>Lobby</h1>
                        @endif

                        <div class="data-list">

                            <!-- Fila 1: Muestra (nombreExposicion) -->
                            <div class="data-row">
                                <div class="data-label">Muestra:</div>
                                <div class="data-value">
                                    {{ $Row->nombreExposicion }}
                                </div>
                            </div>

                            <!-- Fila 2: Autor -->
                            <div class="data-row">
                                <div class="data-label">Autor:</div>
                                <div class="data-value">
                                    {{ $Row->autorExposicion }}
                                </div>
                            </div>
                
                            <!-- Fila 3: Cantidad -->
                            <div class="data-row">
                                <div class="data-label">Cantidad:</div>
                                <div class="data-value">
                                    {{ $Row->total_obras ?? 45 }} obras
                                </div>
                            </div>

                            <!-- Fila 4: Desde (Fecha de Inicio) -->
                            <div class="data-row">
                                <div class="data-label">Desde:</div>
                                <div class="data-value">
                                    {{ \Carbon\Carbon::parse(strtotime($Row->fechaInicio))->format('d-m-Y') ?? '01-10-2024 (Simulado)' }}
                                </div>
                            </div>

                            <!-- Fila 5: Hasta (Fecha de Culminación) -->
                            <div class="data-row">
                                <div class="data-label">Hasta:</div>
                                <div class="data-value">
                                    {{ \Carbon\Carbon::parse(strtotime($Row->fechaCulmina))->format('d-m-Y') ?? '31-01-2025 (Simulado)' }}
                                </div>
                            </div>
                        </div>  
                        
                        {{-- BOTON ENTRAR r--}}
                        <div class="cont_museo--boton">
                        <a href="{{ route('museo.Sala', ['id_exposicion' => $Row->ID_Exposicion]) }} " class="boton obrasSubasta--boton">Entrar</a>
                        </div>        
                    </div>  
                </div> 
            @endforeach
        </div> 
    </div>

    {{-- INSERTA EL FOOTER --}}
    @include('layouts/footer_Subasta') 

    <script src="{{ asset('/js/funcionesVarias.js?v='. rand()) }}"></script>
@endsection()

<style>    
    .cont_museo--main{
        margin-top: 5%;
        margin-bottom: 10%;
    }
    .cont_museo{
        display: flex; 
        flex-wrap: wrap; 
        column-gap: 3%;
        row-gap: 10vh;
        width: 90%;
        margin: auto;
        justify-content: space-around;
        margin-top: 4%;
        box-sizing: border-box;
    }
    .cont_museo--div{
        display: flex;
        width: 48%;
        height: 65vh; 
    }
    .cont_museo-img{
        height: 100%;
        width: 100%;
        object-fit: cover; /*fill, cover, contain, none, scale-down, inherit, initial, unset*/
    }
    .cont_museo--div div{
        flex: 1;
    }
    .cont_sec{
        padding-left: 20px;
        position: relative;  
    }    
    .cont_sec h1{
        font-size: 2em;
        font-weight: bold;
        text-align: center;
        margin-bottom: 20px;
    }
    .cont_sec div{
        width: 100%;
        flex: 0 0 auto;
    }
    .cont_museo--boton{
        position: absolute;
        bottom: 10pt;
        padding-bottom: 5px;
    }
    .cont_museo--boton a{
        width: 50%; 
        margin-left: auto; 
        margin-right: auto;
    }

    /* Contenedor de las filas de datos */
    .data-list {
        display: flex;
        flex-direction: column;
        gap: 12px; 
    }
    
    /* Fila de dato única (Etiqueta + Valor) */
    .data-row {
        display: flex;
        align-items: flex-start; 
        width: 100%
    }

    /* Columna de etiqueta (Muestra, Autor, Desde, etc.) */
    .data-label {
        font-weight: 600; 
        color: #111827; 
        width: 30%!important;
        padding-right: 15px;
        font-size: 1.1em;
    }

    /* Columna de valor (Los Sueños de la Razón, Francisco de Goya, etc.) */
    .data-value {
        color: #111827; 
        font-weight: 400; 
        width: 70%!important;
        padding-left: 10px;
        font-size: 1.1em;
    }

    /* ***************************************************** */
    /* ***************************************************** */
    /* Ajuste para móviles */
    /* ***************************************************** */
    /* ***************************************************** */

    @media (max-width: 350px) { 
        .cont_sec{
            height: 45vh!important;
        }  
        .cont_museo--boton{
            bottom: 0pt;
            left: 0px;
        } 
    } 
    @media (max-width: 800px) { 
        
        .cont_museo--main{
            margin-top: 10vh;
            margin-bottom: 30%;
        }
        .cont_museo{
            flex-wrap: wrap; 
            column-gap: 2%;
            row-gap: 10vh;
            width: 98%;
        }
        .cont_museo--div{
            display: block;
            flex-direction: column;
            width: 100%;
            /* height: 50vh; */
        }
        .cont_Museo-img{
            height: 50%;
            margin: auto;
        }
        .cont_sec{
            height: 37vh;
        }  
        .cont_museo--boton{
            bottom: 5pt;
            left: 0px;
        } 
    }
</style>