@extends('layouts.header_suscriptor')

@section('titulo', 'Panel nuseo agregar obra')

@section('contenido')

    <!-- MENU LATERAL -->
    @include('panel/museo/panelMuseo_menu_V')
    
    <!-- SDN libreria JQuery, necesaria para la previsualización de la imagen de la obra--> 
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    
    <!-- CDN CALENDARIO Y PREVISUALIZACION DE IMAGEN -->
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="/resources/demos/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

    <div class="cont_suscrip_publicar">  
        <form action="{{ route('RecibeMuestra') }}" method="POST" enctype="multipart/form-data" autocomplete="off" onsubmit="return validarPublicacion()">
            @csrf

            <fieldset class="fieldset_1 fieldset_3"> 
                <legend class="legend_1">Abrir muestra</legend>
                <div class="contenedor_47">    
                
                    <div>
                        <!-- NOMBRE EXPOSICION -->
                        <label class="login_cont--label">Nombre Exposicion</label>
                        <textarea class="textarea_1 borde_1 borde_2" name="nombreMuestra" id="nombreExposicion"  tabindex="1" ></textarea>                        
                        <!-- CONTADOR OBRA -->
                        <input class="contador" type="text" id="ContadorObra" value="50" readonly/>

                        <!-- TEXTO DESCRITIVO -->
                        <label class="login_cont--label">Texto espacio</label>
                        <textarea class="textarea_1 textarea_4 borde_1 borde_2" name="textoEspacio" id="textoEspacio" tabindex="2"></textarea>
                        <!-- CONTADOR TEXTO DESCRITIVO  -->
                        <input class="contador" type="text" id="ContadortextoEspacio" value="100" readonly/>

                        <!-- SALA -->        
                        <label class="default_bold">Sala</label>
                        <select class="cont_panel--select  borde--input" name="sala" id="Sala">
                            <option></option>
                            <option value="1">Sala 1</option>
                            <option value="2">Sala 2</option>
                            <option value="3">Sala 3</option>
                            <option value="4">Sala 4</option>
                            <option value="5">Lobby</option>
                        </select>

                        <!-- FECHA INICIO -->
                            <div class="">
                                <div style="display: flex; align-items: center">
                                    <label class="default_bold">fecha inicio</label>
                                    @error('fecha')
                                        <label class="cont_panel--error bandaAlerta">{{ $message }}</label>
                                    @enderror
                                </div>
                                <input class="login_cont--input borde--input" type="text" name="fechaInicio" id="datepicker" value="{{ old('fecha') }}">
                            </div>
                        
                        <!-- FECHA CULMINA -->        
                        <label class="default_bold">fecha culmina</label>
                        <input class="login_cont--input borde--input" type="text" name="fechaCulmina">
                        
                        <!-- SERIE OBRA -->        
                        <label class="default_bold">Serie</label>
                        <input class="login_cont--input borde--input" type="text" name="serieObra">

                        <!-- AUTOR EXPOSICION -->        
                        <label class="default_bold">Autor de la exposicion</label>
                        <input class="login_cont--input borde--input" type="text" name="autorExposicion">
                    </div>         
                </div>       

                <!-- BOTON DE ENVIO Y DATOS OCULTOS -->
                <div class="contBoton contBoton--marginTop">
                    <input class="boton boton--largo" type="submit" value="Agregar muestra"/>
                </div>  
            </fieldset>          
        </form>
    </div>        
    
    <script src="{{ asset('/js/funcionesVarias.js?v=' . rand()) }}"></script>
    {{-- <script src="{{ asset('/js/E_comerciante_agregar_producto.js?v=' . rand()) }}"></script> 
    <script src="{{ asset('/js/A_Comerciante_producto_agregar.js?v=' . rand()) }}"></script>  --}}

    <script> 
        //Da una vista previa de la imagen principal antes de guardarla en la BD
        function readImage(input){
            if(input.files && input.files[0]){
                var reader = new FileReader();
                reader.onload = function(e){
                    $('#blah').attr('src', e.target.result); // Renderizamos la imagen
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        $("#imgInp").change(function(){
            // Código a ejecutar cuando se detecta un cambio de imagen individual
            readImage(this);
        });

        // ********************************************************************     
        // calendario  
        $( function() {
            $( "#datepicker" ).datepicker();
        } );

    </script>

        <?php //include(RUTA_APP . "/vistas/footer/footer.php"); ?>

@endsection()     