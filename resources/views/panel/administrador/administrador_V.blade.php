@extends('layouts.header_PanelArtista')

@section('titulo', 'Panel agregar obra')

@section('contenido')

    <!-- MENU LATERAL -->
    {{-- @include('panel/artistas/artista_menu_V') --}}
    
    <!-- SDN libreria JQuery, necesaria para la previsualización de la imagen del producto--> 
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

    <div class="cont_suscrip_publicar">  
        <fieldset class="fieldset_1 fieldset_3"> 
            <legend class="legend_1">Secciones adminisradas</legend>
            
            <!--  -->
            <div class="cont_artista--informacion"> 
                <a href="{{ route('Index') }}">Periodista</a>
            </div> 

            <div class="cont_artista--informacion"> 
                <a href="{{ route('MuseoPanel') }}">Museo</a>
            </div>  
            
            <div class="cont_artista--informacion"> 
                <a href="{{ route('PanelExpresion') }}">Expresión Visual</a>
            </div> 
            
            <div class="cont_artista--informacion"> 
                <a href="">Cley</a>
            </div> 
            
            <div class="cont_artista--informacion"> 
                <a href="">Terminal</a>
            </div> 
            
            <div class="cont_artista--informacion"> 
                <a href="{{ route('PanelSubasta') }}">Subasta</a>
            </div> 
             
        </fieldset>   
    </div>        
    
    <script src="{{ asset('/js/funcionesVarias.js?v=' . rand()) }}"></script>

    <?php //include(RUTA_APP . "/vistas/footer/footer.php"); ?>

@endsection()     