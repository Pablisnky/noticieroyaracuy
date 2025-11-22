@extends('layouts.header_Noticia')

@section('titulo', 'Obras subastadas')

@section('contenido')

<style>
    .cont_subasta_ficha{
        /* background-color: yellow; */
        display: flex; 
        flex-wrap: wrap; 
        gap: 5%;
        width: 95%;
        margin: auto;
        justify-content: space-around;        
    }
    .subasta_ficha{
        /* background-color: blue; */
        display: flex; 
        width: 45%;
        /* flex: 1; */
    }
    .subasta_ficha--img{
        height: 25vw;
        width: 25vw;
        margin: auto;
        object-fit: cover; /*fill, cover, contain, none, scale-down, inherit, initial, unset*/
    }
</style>

    <div class="cont_Artista--main">
        
        <!-- ICONO REGRESAR --> 
        {{-- <div style="margin-right: 20px"> 
        </div> --}}
        
        <div>
            <a style="" href="{{ route('CentroArte') }}"><img class="" src="{{ asset('/iconos/flecha/outline_arrow_back_black_24dp.png') }}"/></a>
            <h1 class="h_1">Obras ubastadas</h1>
            <small class="small_3 Default_font--black">Subasta Nro {{ $id_subasta}}</small>
        </div>   

        <!-- OBRAS EN SUBASTA -->
        <div class="cont_subasta_ficha">
            @foreach($obrasSubastas as $Row)

                <div class="subasta_ficha">

                    {{-- IMAGEN OBRA --}}
                    <div class="cont_artista--informacion"> 
                        <figure class="efectoZoom"> 
                            <img class="subasta_ficha--img borde_1 efectoBrillo efectoZoom--imagen" name="imagenNoticia" alt="Fotografia Artista" src="{{ asset('/images/centroArte/subasta/subasta_' . $Row->ID_Subasta . '/' . $Row->NombreArchivoObraSubasta) }}"/>
                        </figure> 
                    </div>

                    {{-- DATOS TECNICO OBRA --}}
                    <div>
                        <p class="cont_Artista--leyenda_2">Título:{{ $Row->nombreObraSubasta }}</p>
                        <p class="cont_Artista--leyenda_2">Autor: {{ $Row->autorObraSubasta }}</p>
                        <p class="cont_Artista--leyenda_2">Tecnica: {{ $Row->tecnicaObraSubasta }}</p>
                        <p class="cont_Artista--leyenda_2">Año: {{ $Row->anioObraSubasta }}</p>
                        <p class="cont_Artista--leyenda_2">Año: {{ $Row->anioObraSubasta }}</p>
                        <p class="cont_Artista--leyenda_2">Año: {{ $Row->pseudonimo }}</p>
                        <a href="">Ampliar detalles</a>
                        <div>
                            <p class="cont_Artista--leyenda_2">Ros- Mar posee la adjudicacion temporal de la obra con 100 $</p>
                        </div>
                        <a href="">Participar</a>
                    </div>
                </div>    
            @endforeach
        </div> 
    </div>

    <script src="{{ asset('/js/funcionesVarias.js?v='. rand()) }}"></script>
@endsection()