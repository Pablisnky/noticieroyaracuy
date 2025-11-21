<!-- Archivo cargado desde Ajax por medio de Llamar_anunciossDisponible() en A_ActualizarNoticia.js -->
<section class="sectionModal section_10" id="MostrarAnuncios">
    <div class="contenedor_24"> 
		<div class="contenedor_102">
			<h1 class="h1--secciones">Seleccione un anuncio publicitario</h1>  
			
			<!-- ICONO CERRAR -->        
			<img class="cont_modal--cerrar Default_pointer" style="width: 1em;" id="CerrarVentana" src="{{ asset('/iconos/cerrar/outline_cancel_black_24dp.png') }}" onclick="CerrarModalAnuncios()"/>
		</div>

		<form>    
			@if($publicidad->isEmpty())
				
				<p class="cont_modal--anuncio bandaAlerta">Seleccione "Anuncio publicitario" en el menu principal <br>para cargar un archivo de imagen</p>
			@else
				<div class="contenedor_89">
					@php($ContadorAnuncio = 1)
					@foreach($publicidad as $Row)
							<div class="contInputRadio efectoZoom" id="Contenedor_Radio">
								<input class="Default_ocultar" type="radio" name="anuncio" id="<?php echo 'ContadorAnuncio_' . $ContadorAnuncio;?>" value="<?php echo $Row['ID_Anuncio']?>" onclick="transferirAnuncio(this.form, document.getElementById('ImgAnuncio').src='{{ asset('/images/publicidad/' . $Row->nombre_imagenPublicidad) }}' )"/>
								
								<label class="Default_pointer" for="<?php echo 'ContadorAnuncio_'.$ContadorAnuncio;?>">
									<figure> 
										<img class="actualizar_cont--imagen efectoZoom--imagen" alt="Fotografia Anuncio" src="{{ asset('/images/publicidad/' . $Row->nombre_imagenPublicidad) }}"/> 
									</figure>
								</label> 
							</div>
					@php($ContadorAnuncio++)
					@endforeach    
				</div>          
			@endif
		</form> 
    </div>
</section>  