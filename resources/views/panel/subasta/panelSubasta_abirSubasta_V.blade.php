@extends('layouts.header_suscriptor')

@section('titulo', 'Panel abrir subasta')

@section('contenido')

    <!-- CDN CALENDARIO Y PREVISUALIZACION DE IMAGEN -->
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="/resources/demos/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

    <!-- MENU LATERAL -->
    @include('panel/subasta/panelSubasta_menu_V')
    
    <div class="cont_suscrip_publicar">  
        <form action="{{ route('RecibeSubasta') }}" method="POST" enctype="multipart/form-data" autocomplete="off" onsubmit="return validarPublicacion()">
            @csrf

            <fieldset class="fieldset_1 fieldset_3"> 
                <legend class="legend_1">Abrir subasta</legend>
                <div class="contenedor_47">    
                    <div>
                        <!-- NOMBRE SUBASTA -->
                        <label class="login_cont--label">Nombre Subasta</label>
                        <textarea class="textarea_1 borde_1 borde_2" name="nombreSubasta" id="NombreSubasta"  tabindex="1" ></textarea>                        
                        <!-- CONTADOR SUBASTA -->
                        <input class="contador" type="text" id="ContadorNombreSubasta" value="50" readonly/>

                        <!-- TEXTO DESCRITIVO -->
                        <label class="login_cont--label">Descripción</label>
                        <textarea class="textarea_1 textarea_4 borde_1 borde_2" name="descripciónSubasta" id="Descripción" tabindex="2"></textarea>
                        <!-- CONTADOR TEXTO DESCRITIVO  -->
                        <input class="contador" type="text" id="ContadorDescripción" value="100" readonly/>

                        <!-- FECHA INICIO -->        
                        <div style="display: flex; align-items: center">
                            <label class="cont_panel--label">Fecha inicio</label>
                            @error('fecha')
                                <label class="cont_panel--error bandaAlerta">{{ $message }}</label>
                            @enderror
                        </div>
                        <input class="login_cont--input borde--input" type="text" name="fechaInicio" id="datepicker" value="{{ old('fecha') }}">
                        
                        <!-- FECHA CULMINA -->        
                        <label class="default_bold">fecha culmina</label>
                        <input class="login_cont--input borde--input" type="text" name="fechaCulmina">
                    </div>         
                </div>       

                <!-- BOTON DE ENVIO Y DATOS OCULTOS -->
                <div class="contBoton contBoton--marginTop">
                    <input class="boton boton--largo" type="submit" value="Crear subasta"/>
                </div>  
            </fieldset>          
        </form>
    </div>        
    
    <script src="{{ asset('/js/funcionesVarias.js?v=' . rand()) }}"></script>
    <script src="{{ asset('/js/funcion_Calendario.js?v=' . rand()) }}"></script>

    <script>
        // calendario  
        $( function() {
            $( "#datepicker" ).datepicker();
        } );
    </script>

    <?php //include(RUTA_APP . "/vistas/footer/footer.php"); ?>

@endsection()     