@extends('layouts.header_suscriptor')

@section('titulo', 'Panel subasta')

@section('contenido')	

    <!-- MENU LATERAL -->
    @include('panel/subasta/panelSubasta_menu_V')

    <section class="cont_suscrip_productos">
        <div class="cont_Artista--main">
            <div style="" class="cont_galeria--texto" id="ConoDesplegar">
                <h1 class="h_1">Panel subasta</h1> 
            </div>

            <div class="cont_Artista--botones">

                @if (count($subastas) > 0)
                    @foreach ($subastas as $Row)
                        <div class="cont_artista--informacion">
                            <a href="{{ route('VerSubasta', ['id_subasta' => $Row->ID_Subasta]) }}">
                                {{-- @foreach ($imagenSubasta as $Key) --}}
                                    {{-- @if($Row->ID_Subasta == $Key->ID_Subasta) --}}
                                        <figure class="efectoZoom"> 
                                            <img class="cont_Artista--img borde_1 efectoBrillo efectoZoom--imagen" name="imagenNoticia" alt="Fotografia Subasta" src="{{ asset('/images/centroArte/subasta/subasta_' . $Row->ID_Subasta . '/' . $Row->NombreArchivoObraSubasta) }}"/>
                                        </figure> 
                                    {{-- @else --}}
                                        {{-- <a href="{{ route('VerSubasta', ['id_subasta' => $Row->ID_Subasta]) }}">
                                            <img class="cont_Artista--img borde_1 efectoBrillo efectoZoom--imagen" name="imagenNoticia" alt="Fotografia Subasta" src="{{ asset('/images/imagen.png') }}"/>
                                        </a> --}}
                                    {{-- @endif --}}
                                {{-- @endforeach --}}
                            </a>                           
                            
                            <div>
                                <p class="cont_Artista--leyenda_1 Default_font--black">Subasta {{ $Row->ID_Subasta }}</p>
                                <p class="cont_Artista--leyenda_2">{{ $Row->nombreSubasta }}</p>
                                {{-- <p class="cont_Artista--leyenda_2">{{ $Row->autorExposicion }}</p> --}}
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
