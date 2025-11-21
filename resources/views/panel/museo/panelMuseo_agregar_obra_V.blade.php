@extends('layouts.header_suscriptor')

@section('titulo', 'Panel nuseo agregar obra')

@section('contenido')

    <!-- MENU LATERAL -->
    @include('panel/museo/panelMuseo_menu_V')
    
    <!-- SDN libreria JQuery, necesaria para la previsualización de la imagen de la obra--> 
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

    <div class="cont_suscrip_publicar">  
        <form action="{{ route('RecibeObraMuseo') }}" method="POST" enctype="multipart/form-data" autocomplete="off" onsubmit="return validarPublicacion()">
            @csrf

            <fieldset class="fieldset_1 fieldset_3"> 
                <legend class="legend_1">Agregar obra</legend>
                <div class="contenedor_47">    
                
                    <!-- IMAGEN OBRA -->
                    <div class="contenedor_129">
                        <label class="Default_pointer" for="imgInp"> 
                            <figure>  
                                <img class="contenedor_119__img" id="blah" alt="Fotografia de la obra" src="{{ asset('/images/imagen.png') }}"/>
                            </figure>
                        </label>
                        <input class="Default_ocultar" type="file" accept=".jpeg, .jpg, .png, .gif, .webp" name="imagenObra" id="imgInp"/> 

                        <input type="hidden" name="imagenPrincipal" value="0">
                        <input type="checkbox" name="imagenPrincipal" value="1" id="ImagenPrincipal">
                        <label style="margin-bottom: 15%; display: inline-block" for="ImagenPrincipal">Portada de exposicion</label>
                          
                        <!-- BOTON DE ENVIO Y DATOS OCULTOS -->
                        <div class="contBoton contBoton--marginTop">
                            <input type="hidden" name="salaObra" value="{{ $id_sala }}">
                            <input type="hidden" name="id_Exposicion" value="{{ $id_exposicion }}">
                            <input class="boton boton--largo" type="submit" value="Agregar obra"/>
                        </div> 
                    </div>        

                    <div>
                        <!-- NOMBRE OBRA -->
                        <label class="login_cont--label">Título</label>
                        <textarea class="textarea_1 borde_1 borde_2" name="nombreObra" id="NombraObra"  tabindex="1" ></textarea>                        
                        <!-- CONTADOR OBRA -->
                        <input class="contador" type="text" id="ContadorObra" value="50" readonly/>

                        <!-- AUTOR OBRA -->        
                        <label class="default_bold">Autor</label>
                        <input class="login_cont--input borde--input" type="text" name="autorObra">

                        <!-- DESCRIPCION OBRA -->
                        <label class="login_cont--label">Descripcion</label>
                        <textarea class="textarea_1 textarea_4 borde_1 borde_2" name="descripcionObra" id="DescripcionObra" tabindex="2"></textarea>
                        <!-- CONTADOR DESCRIPCION -->
                        <input class="contador" type="text" id="ContadorDes" value="100" readonly/>

                        <!-- DIMENSIONES OBRA -->        
                        <label class="default_bold">Dimensiones</label>
                        <input class="login_cont--input borde--input" type="text" name="dimensionesObra">

                        <!-- AÑO OBRA -->        
                        <label class="default_bold">Año</label>
                        <input class="login_cont--input borde--input" type="text" name="anioObra">
                        
                        <!-- TECNICA OBRA -->        
                        <label class="default_bold">Tecnica</label>
                        <input class="login_cont--input borde--input" type="text" name="tecnicaObra">
                        
                        <!-- SERIE OBRA -->        
                        <label class="default_bold">Serie</label>
                        <input class="login_cont--input borde--input" type="text" name="serieObra">
                        
                        <!-- LOTE OBRA -->        
                        <label class="default_bold">Lote</label>
                        <input class="login_cont--input borde--input" type="text" name="lote">
                    </div>         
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
    </script>

        <?php //include(RUTA_APP . "/vistas/footer/footer.php"); ?>

@endsection()     