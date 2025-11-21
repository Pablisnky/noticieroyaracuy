@extends('layouts.header_SinMembrete')

@section('titulo', 'Registro exitoso')

@section('contenido')

    <!-- muestra que se debe cargar una imagen de perfil antes de cargar una obra -->
    <section class="sectionModal">
        <div class="contenedor_24 contenedor_24--Widt">
            <h1 class="h1_1 h1_4 bandaAlerta">SIN OBRAS CARGADAS.</h1>

            <p class="cont_modal--p">Comienza a cargar obras para tu sala virtual.</h2>
          
            <a class="boton boton_a boton--largo" style="margin: auto; margin-top:10%" href="{{ route('AgregarObra', ['id_artista' => session('id_artista')]) }}">Cargar Obra</a>
        </div>
    </section>
    
@endsection