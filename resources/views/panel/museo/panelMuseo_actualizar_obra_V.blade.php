@extends('layouts.header_PanelArtista')

@section('titulo', 'Panel agregar obra')

@section('contenido')

    <!-- MENU LATERAL -->
    @include('panel/museo/panelMuseo_menu_V')
    
    <!-- SDN libreria JQuery, necesaria para la previsualización de la imagen del producto--> 
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

    <div class="cont_suscrip_publicar">  
        <form action="{{ route('RecibeActualizarObraMuseo') }}" method="POST" enctype="multipart/form-data" autocomplete="off" onsubmit="return validarPublicacion()">
            @csrf
            @method('PUT')

            <fieldset class="fieldset_1 fieldset_3"> 
                <legend class="legend_1">Actualizar obra</legend>
                <div class="contenedor_47">    
                
                    {{-- IMAGEN Y BOTON --}}
                    <div class="contenedor_129">

                         <!-- IMAGEN OBRA -->
                        <label class="Default_pointer" for="imgInp"> 
                            <figure>  
                                <img class="contenedor_119__img borde_1" id="blah" alt="Fotografia del producto" src="{{  asset('/images/centroArte/museo/sala_' . $obra->ID_Sala . '/' . $obra->ID_Exposicion . '/' .$obra->NombreArchivoImagenSala) }}"/>
                            </figure>  
                        </label>
                        <input class="Default_ocultar" type="file" accept=".jpeg, .jpg, .png, .gif, .webp" name="imagenObra" id="imgInp"/>
                        
                        {{-- CHECKBOX --}}
                        <input type="hidden" name="imagenPrincipal" value="0">
                        <input type="checkbox" name="imagenPrincipal" value="1" id="ImagenPrincipal" @checked($obra->imagenPrincipal)>
                        <label style="margin-bottom: 5%; display: inline-block" for="ImagenPrincipal">Portada de exposicion</label> 

                        <!-- BOTON DE ENVIO Y DATOS OCULTOS -->
                        <div class="contBoton contBoton--marginTop">
                            <input class="Default_ocultar" type="text" name="id_sala" value="{{ $obra->ID_Sala }}"/>
                            <input class="Default_ocultar" type="text" name="id_exposicion" value="{{ $obra->ID_Exposicion }}"/>
                            <input class="Default_ocultar" type="text" name="id_obra" value="{{ $obra->ID_ImagenMuseo }}"/>
                            <input class="boton boton--largo" type="submit" value="Actualizar obra"/>
                        </div>  
                    </div>        

                    {{-- DATOS TECNICOS DE LA OBRA --}}
                    <div>
                        <!-- TITULO OBRA -->
                        <label class="login_cont--label">Título</label>
                        <textarea class="textarea_1 borde_1 borde_2" name="nombreObra" id="NombraObra"  tabindex="1" >{{ $obra->nombreImagenSala }}</textarea>
                        <!-- CONTADOR PRODUCTO -->
                        <input class="contador" type="text" id="ContadorObra" value="50" readonly/>

                        <!-- AUTOR OBRA -->        
                        <label class="login_cont--label">Autor</label> 
                        <input class="login_cont--input borde--input" type="text" name="autorObra" value="{{ $obra->autorObraSala }}">

                        <!-- DESCRIPCION OBRA -->
                        <label class="login_cont--label">Descripcion</label>
                        <textarea class="textarea_1 textarea_4 borde_1 borde_2" name="descripcionObra" id="DescripcionObra" tabindex="2">{{ $obra->descripcionImagenSala }}</textarea>
                        <!-- CONTADOR DESCRIPCION -->
                        <input class="contador" type="text" id="ContadorDes" value="100" readonly/>

                        <!-- DIMENSIONES OBRA -->        
                        <label class="login_cont--label">Dimensiones</label>
                        <input class="login_cont--input borde--input" type="text" name="dimensionesObra" value="{{ $obra->medidaImagenSala }}">

                        <!-- AÑO OBRA -->        
                        <label class="login_cont--label">Año</label>
                        <input class="login_cont--input borde--input" type="text" name="anioObra" value="{{ $obra->anioImagenSala }}">
                        
                        <!-- TECNICA OBRA -->        
                        <label class="login_cont--label">Tecnica</label>
                        <input class="login_cont--input borde--input" type="text" name="tecnicaObra" value="{{ $obra->tecnicaImagenSala }}">
                        
                        <!-- SERIE OBRA -->        
                        <label class="login_cont--label">Serie</label>
                        <input class="login_cont--input borde--input" type="text" name="serieObra" value="{{ $obra->coleccionImagenSala }}">
                        
                        <!-- LOTE OBRA -->        
                        <label class="login_cont--label">Lote</label>
                        <input class="login_cont--input borde--input" type="text" name="loteObra" value="{{ $obra->lote }}">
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