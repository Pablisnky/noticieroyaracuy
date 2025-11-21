@extends('layouts.header_SinMembrete')

@section('titulo', 'Registro exitoso')

@section('contenido')

    <!-- muestra que se debe cargar una imagen de perfil antes de cargar una obra -->
    <section class="sectionModal">
        <div class="contenedor_24 contenedor_24--Widt">
            <h1 class="h1_1 h1_4 bandaAlerta">CARGA UNA IMAGEN.</h1>

            <p class="cont_modal--p">Tu portafolio necesita una imagen de perfil para mostrar.</h2>
          
            <a class="boton boton_a boton--largo" style="margin: auto; margin-top:10%" href="{{ route('PerfilArtista', ['id_artista' => session('id_artista')]) }}">Cargar imagen</a>
        </div>
    </section>
    
@endsection