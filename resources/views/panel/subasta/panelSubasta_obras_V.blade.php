@extends('layouts.header_PanelArtista')

@section('titulo', 'Panel obras subasta')

@section('contenido')

    <!-- MENU LATERAL -->
    @include('panel/subasta/panelSubasta_menu_V')
    
    <section class="cont_suscrip_productos">
        <div class="cont_panel-ObrasSala">

            <!-- TITULO PAGINA -->
            <h2 class="h2_9">Subasta {{ $subasta->ID_Subasta }} </h2>
            <p style="text-align: center">{{ $subasta->nombreSubasta }}</p>
            <p style="text-align: center">{{ $subasta->descripcionSubasta }}</p>
        </div>

        <!-- BOTON AGREGAR OBRA -->
        <a class="" href="{{ route('AgregarObraSubasta', ['id_subasta' => $subasta->ID_Subasta]) }}" rel="noopener noreferrer" style="display: block">Agregar obra</a>

        <div class="contenedor_13 cont_suscrip_productos-13"> 
            
            @php
                $Contador = 1

                // Obtener el conteo total de la colección
                $totalItems = $obras->count();
            @endphp

            @foreach($obras as $Arr) 
                @php                    
                    // 2. 🔑 CALCULAR EL NÚMERO DESCENDENTE
                    // La fórmula es: Total de Elementos - Índice del Bucle (que es el contador ascendente - 1)
                    // O más directo: Total de Elementos - (Contador Ascendente - 1)
                    $numeroDescendente = $totalItems - ($Contador - 1);
                    
                @endphp

                <div class="contenedor_95 contenedor_95--producto borde_1" id="{{ $Arr->ID_ImagenExpre }}">

                    <!-- IMAGEN OBRA -->
                    <div class="contenedor_9 contenedor_9--pointer">
                        <div class="contenedor_142" style="background-image: url('{{ asset('/images/centroArte/subasta/subasta_' . $Arr->ID_Subasta . '/' . $Arr->NombreArchivoObraSubasta) }}')">
                        <input class="input_14 borde_1" type="text" value="{{ $numeroDescendente }}"/>
                        </div>
                    </div>
                   
                   {{-- DATOS TECNICOS OBRA --}}
                    <div id="<?php //echo 'ContenedorProducto_' . $Contador?>" style="position: relative; padding-left:10px">

                         <!-- NOMBRE OBRA -->
                        <label class="input_8 input_8D" id="{{ 'EtiquetaProducto_' . $Contador }}">{{ $Arr->nombreObraSubasta }}</label>
                        
                        <!--AUTOR OBRA -->
                        <label class="input_8" id="{{ 'EtiquetaAnio_' . $Contador }}" >{{ $Arr->autorObraSubasta }}</label>
                        
                        <!-- TECNICA OBRA -->
                        <label class="input_8" id="{{ 'EtiquetaPrecio_' . $Contador }}" >{{ $Arr->tecnicaObraSubasta }}</label>

                        <!-- DIMENSIONES OBRA -->
                        <label class="input_8" id="{{ 'EtiquetaPrecio_' . $Contador }}" >{{ $Arr->medidaObraSubasta }}</label>
                        
                        <!-- PRECIO OBRA -->
                        <label class="input_8" id="{{ 'EtiquetaPrecio_' . $Contador }}" >{{ $Arr->precioObraSubasta }}</label>
                        
                        <div class="contenedor_96">     

                            <!-- ACTUALIZAR -->           
                            <a class="a_9" href="{{ route('ActualizarObraSubasta', ['id_imagenSubasta' => $Arr->ID_ObraSubasta]) }}/">Actualizar</a>
                            
                             <!-- ELIMINAR -->
                            {{-- <label style="color: blue;" class="Default_pointer" onclick = "EliminarObra('{{ $Arr->ID_ObraSubasta  }}','{{ route('EliminarObra', $Arr->ID_ObraSubasta ) }}')">Eliminar</label> --}}
                        </div>
                    </div>
                </div>
            @php($Contador ++)   
            @endforeach 
        </div>

        <!-- Muestra respuesta de servidor al eliminar un producto, (es solo para debuggear) -->
        <!-- <div id="ReadOnly"></div> -->
    </section>
       
    <script src="{{ asset('/js/funcionesVarias.js?v=' . rand()) }}"></script>
    {{-- <script src="{{ asset('/js/E_Artistas_obras.js?v=' . rand()) }}"></script>
    <script src="{{ asset('/js/A_ArtistasObras.js?v=' . rand()) }}"></script> --}}

@endsection()  