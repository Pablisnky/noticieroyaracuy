@extends('layouts.header_Obra')

@section('titulo', 'Exposicion')

@section('contenido')

	<!-- CARGA SDK FONTAWESONE PARA ICONOS DE REDES SOCIALES -->
	<script src="https://kit.fontawesome.com/2d6db4c67d.js" crossorigin="anonymous"></script>

	<div style="display: flex; min-height: 100svh;" id="Obra">	
		
		<!-- TEXTO VERTICAL flex-grow: 1; flex-shrink: 1; -->
		<div class="cont_artista--vertical">
            
            <!-- ICONO REGRESAR -->
			<div class="cont_artista-flecha">
				<div> 
                	<a href="{{ route('Museo') }}"><img class="cont_artista--icono Default_pointer" src="{{ asset('/iconos/flecha/outline_arrow_back_white_24dp.png') }}"/></a>	
				</div>		

				<!-- SALA -->
				<div style="display:flex; flex-grow: 1; align-items: center; justify-content: center">
					<p class="cont_artista--textoVertical Default--textoVertical texto-artista">{{ $sala }}</p>
				</div>
			</div>

			<!-- NOMBRE EXPOSICION -->
			<div style="display:flex; flex-grow: 1; align-items: center; justify-content: center">
				{{-- <p class="cont_artista--textoVertical Default--textoVertical">{{ $muestra->autorExposicion}}</p> --}}
				<p class="cont_artista--textoVertical Default--textoVertical texto-artista">{{ $muestra->nombreExposicion }}</p>
			</div>

			<!-- COMPARTIR REDES SOCIALES -->
			{{-- <div class="cont_artista--redesSociales cont_artista--margin">

				<!-- FACEBOOK -->
				<div class="cont_catalogos--iconos">
					<a href="https://www.facebook.com/sharer/sharer.php?u=https://www.noticieroyaracuy.com/centroArte/museo/sala/1" target="_blank"><i class="fa-brands fa-facebook-f fa-sm catalogo-RS" style="color: rgba(255, 255, 255, 0.5)"></i></a>
				</div>        
				
				<!-- TWITTER -->
				<div class="cont_catalogos--iconos">
					<a href="" target="_blank"><i class="fa-brands fa-twitter catalogo-RS" style="color: rgba(255, 255, 255, 0.5)"></i></a>
				</div>     
				
				<!-- E-MAIL -->
				<div class="cont_catalogos--iconos">
					<a href="#" target="_blank"><i class="fa-regular fa-envelope catalogo-RS" style="color: rgba(255, 255, 255, 0.5)"></i></a>
				</div>      
				
				<!-- WHATSAPP -->
				<div class="whatsapp cont_catalogos--iconos">   
					<a href="" data-action="share/whatsapp/share"><i class="fa-brands fa-whatsapp catalogo-RS WHhatsApp-catalogo" style="color: rgba(255, 255, 255, 0.5)"></i></a>
				</div>    

				<div>
					<p style="text-align: center; font-size: 0.7em; color: rgba(255, 255, 255, 0.5)">Compartir</p>
				</div>
			</div>  --}}
		</div>

		<!-- OBRAS CON LAZYLOAD -->
		<div class="cont_obras" id="Cont_obras--mosaico">
			@foreach($lotesSala as $Key)	
				<div class="cont_galeria cont_galeria--obras">
					@foreach($obasSala as $Row)
						@if($Key->lote == $Row->lote)	
							<div class="cont_Galeria--item efectoZoom">
								<figure>
									<img class="cont_Galeria--img lazyload borde_1 imagen_2--JS efectoBrillo efectoZoom--imagen" name="imagenNoticia" alt="Fotografia Obra" data-src="{{ asset('/images/centroArte/museo/sala_' . $Row->ID_Sala . '/' . $Row->ID_Exposicion . '/' .$Row->NombreArchivoImagenSala) }}" id="{{ $Row->ID_Sala }}-{{ $Row->ID_ImagenMuseo }}" loading="lazy" width="320" height="10"/>
								</figure>
							</div> 
						@endif
					@endforeach
				</div>
			@endforeach
		</div>
	</div>
	
    {{-- INSERTA EL FOOTER --}}
    @include('layouts/footer_Subasta')

	<style>
		.footer-elegante{
			padding-left: 8%
		}
	</style>

	<script src="{{ asset('/js/funcionesVarias.js?v='. rand()) }}"></script>
	<script src="{{ asset('/js/E_ObrasEnSalaMuseo.js?v=' . rand()) }}"></script>  

	<!-- Script para evaluar si el navegador soporta lazy-load -->
	<script>
		if ('loading' in HTMLImageElement.prototype){  
			// Si el navegador soporta lazy-load, tomamos todas las imágenes que tienen la clase
			// `lazyload`, obtenemos el valor de su atributo `data-data-src` y lo inyectamos en el `data-src`.
			const images = document.querySelectorAll("img.lazyload");
			images.forEach(img => {
				img.src = img.dataset.src;
			});
		} 
		else {     
			// Importamos dinámicamente la libreria `lazysizes`
			let script = document.createElement("script");
			script.async = true; 
			script.src="https://cdn.jsdelivr.net/npm/lazysizes@5.3.2/lazysizes.min.js";
			// script.src = "https://cdnjs.cloudflare.com/ajax/libs/lazysizes/5.3.0/lazysizes.min.js";
			document.body.appendChild(script);
		}
	</script>
@endsection()