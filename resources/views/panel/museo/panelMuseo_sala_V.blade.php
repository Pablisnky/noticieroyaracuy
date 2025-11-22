@extends('layouts.header_PanelArtista')

@section('titulo', 'Panel obras')

@section('contenido')

    <!-- MENU LATERAL -->
    @include('panel/museo/panelMuseo_menu_V')
    
    <section class="cont_suscrip_productos">
        <div class="cont_panel-ObrasSala">

            <!-- TITULO PAGINA -->
            <h2 class="h2_9">Obras Sala {{ $id_sala }}</h2>
            <p style="text-align: center">{{ $datosSala->nombreExposicion }}</p>
            <p style="text-align: center">{{ $datosSala->autorExposicion }}</p>
        </div>

        <!-- BOTON AGREGAR OBRA -->
        <a class="" href="{{ route('AgregarObraMuseo', ['id_sala' => $id_sala, 'id_exposicion' => $id_exposicion]) }}" rel="noopener noreferrer" style="display: block">Agregar obra</a>

        <div class="contenedor_13 cont_suscrip_productos-13"> 
            
            @php
                $Contador = 1;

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
                
                <div class="contenedor_95" id="{{ $Arr->ID_ImagenMuseo }}">

                    <!-- IMAGEN OBRA -->
                    <div class="contenedor_9 Default_pointer">
                        <div class="contenedor_142" style="background-image: url('{{ asset('/images/centroArte/museo/sala_' . $Arr->ID_Sala . '/' . $Arr->ID_Exposicion . '/' .$Arr->NombreArchivoImagenSala) }}')">
                        <input class="input_14 borde_1" type="text" value="{{ $numeroDescendente }}"/>
                        </div>
                    </div>

                   {{-- DATOS TECNICOS OBRA --}}
                    <div id="Cont_Obra_{{ $Arr->ID_ImagenMuseo }}" style="position: relative; padding-left:10px">
                        
                        <!-- AUTOR OBRA-->
                        <label class="input_8 truncar-texto" id="{{ 'EtiquetaPrecio_' . $Contador }}" >{{ $Arr->autorObraSala }}</label>

                        <!-- TITULO OBRA -->
                        <label class="input_8 truncar-texto" id="{{ 'EtiquetaProducto_' . $Contador }}">{{ $Arr->nombreImagenSala }}</label>

                        <!-- TECNICA OBRA -->
                        <label class="input_8" id="{{ 'EtiquetaPrecio_' . $Contador }}" >{{ $Arr->tecnicaImagenSala }}</label>
                        
                        <!-- AÑO OBRA -->
                        <label class="input_8" id="{{ 'EtiquetaAnio_' . $Contador }}" >{{ $Arr->anioImagenSala }}</label>
                        
                        <!-- LOTE OBRA -->
                        <label class="input_8" id="{{ 'EtiquetaAnio_' . $Contador }}" >Lote: {{ $Arr->lote }}</label>

                        <div class="contenedor_96">     

                            <!-- ACTUALIZAR -->           
                            <a class="a_9" href="{{ route('ActualizarObraMuseo', ['id_obra' => $Arr->ID_ImagenMuseo]) }}/">Actualizar</a>
                            
                             <!-- ELIMINAR -->
                            <label style="color: blue;" class="Default_pointer" onclick = "EliminarObra('{{ $Arr->ID_ImagenMuseo }}','{{ route('EliminarObraMuseo', $Arr->ID_ImagenMuseo ) }}')">Eliminar</label>
                        </div>
                    </div>
                </div>
            @php($Contador ++)   
            @endforeach 
        </div>

        <!-- Muestra respuesta de servidor al eliminar un producto, (es solo para debuggear) -->
        {{-- <div id="ReadOnly"></div> --}}
    </section>
       
    <script src="{{ asset('/js/funcionesVarias.js?v=' . rand()) }}"></script>
    <script src="{{ asset('/js/E_PanelMuseo_sala.js?v=' . rand()) }}"></script>
    <script src="{{ asset('/js/A_PanelMuseo_sala.js?v=' . rand()) }}"></script>

@endsection()  