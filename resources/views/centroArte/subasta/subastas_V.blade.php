@extends('layouts.header_Noticia')

@section('titulo', 'Subasta')

@section('contenido')

    <style>/* Contenedor principal que define el área visible */
        .full-screen-slider {
            width: 100%;
            height: 100vh; /* Para pantalla completa */
            position: relative;
            overflow: hidden; /* Oculta las diapositivas que no están en vista */
        }

        /* Ocultar los inputs de radio */
        .full-screen-slider input[type="radio"] {
            display: none;
        }

        /* Contenedor de TODAS las diapositivas (500% de ancho para 5 diapositivas) */
        .slides-wrapper {
            width: 600%; /* 6 diapositivas * 100% = 600% */
            height: 100%;
            display: flex; /* Alinea las diapositivas horizontalmente */
            transition: transform 0.6s ease-in-out; /* Animación de transición */
        }

        /* Estilo de cada diapositiva */
        .slide {
            /* Cada diapositiva ocupa 1/6 del slides-wrapper (100% / 6 = 16.6666%) */
            width: 16.6666%; 
            height: 100%;
            /* Tus estilos de background-image ya están en el HTML */
            
            /* Centrar contenido (h1) dentro de la diapositiva */
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
      
        .navigation-manual {
            /* Posicionamiento */
            position: absolute; 
            
            /* Posición Inferior Izquierda */
            left: 20px; /* Distancia desde el borde izquierdo */
            bottom: 20px; /* Distancia desde el borde inferior */
            
            z-index: 10; 
            
            /* Disposición Vertical */
            display: flex;
            flex-direction: column; /* Apila los botones de arriba hacia abajo */
            /* NO USAR justify-content: center; aquí, ya que queremos que empiecen desde 'bottom' */
        }
        .manual-btn {
            /* Estilos de forma (círculo) mantenidos */
            border: 2px solid #fff;
            padding: 3px;
            height: 0;
            width: 0;
            border-radius: 50%;
            
            /* 🚨 Ajuste del margen para espaciado vertical */
            margin: 5px 0; 
            /* (8px arriba/abajo, 0px izquierda/derecha) */
            
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        /* El CSS para el punto activo se mantiene igual */
        /* ... */

        /* Estilo activo: El punto se rellena */
        #radio1:checked ~ .navigation-manual .manual-btn:nth-child(1),
        #radio2:checked ~ .navigation-manual .manual-btn:nth-child(2),
        #radio3:checked ~ .navigation-manual .manual-btn:nth-child(3),
        #radio4:checked ~ .navigation-manual .manual-btn:nth-child(4),
        #radio5:checked ~ .navigation-manual .manual-btn:nth-child(5) {
            background-color: #fff;
        }
        /* Agrega la clase al botón en tu HTML: <a class="cta-button" href="...">Entrar</a> */
        .cta-button {
            position: absolute;
            bottom: 20px; 
            left: 50%;
            transform: translateX(-50%); 
            z-index: 20;             
            padding: 8px 30px;
            background-color:var(--OficialClaro); 
            font-weight: bold;
            color: black;
            text-decoration: none;
            font-size: 1.2em;
            border-radius: 15px;
            border-color: black;
            border-width: 1px;
            border-style: solid;
            transition: background-color 0.3s;
        }
        .obra-info {
            position: absolute;
            bottom: 20px; /* Separado del borde inferior */
            right: 10px;
            left: auto;
            /* transform: translateX(-50%);  */
            z-index: 15; /* Asegura visibilidad sobre las diapositivas */
    
            /* Estilos de visibilidad */
            color: white; /* Color del texto */
            text-align: center;
            padding: 10px 20px;
            background-color: rgba(0, 0, 0, 0.7); /* Fondo oscuro semitransparente */
            border-radius: 5px;
            font-family: sans-serif; /* Asegura una fuente legible */
        }

        /* Opcional: Estilo para el autor */
        #autor-nombre {
            font-size: 1.1em;
            margin: 0;
        }

        /* Opcional: Estilo para el título */
        #pieza-titulo {
            font-size: 0.9em;
            margin: 0;
        }
        /* --- Estilos para el Título Visible --- */
        .slider-title {
            /* background-color: yellowgreen; */ 
            position: absolute;
            top: 12vh; 
            left: 50%; /* Centrado horizontal */
            transform: translateX(-50%); /* Ajuste fino para centrado */
            z-index: 20; /* Mayor que el resto de controles (10-15) */
            text-align: center;
            /* background-color: rgba(0, 0, 0, 0.7);  */
            /* border-radius: 15px; */
            
            /* Estilos visuales */
            color: white; /* Color claro sobre el fondo de imagen */
            font-family: "Moon Dance";
            font-weight: bold;  
            font-size: 3.5em; 
            text-shadow: 500px 20px 50px black !important; /* Sombra para que destaque sobre la imagen */
            /* padding: 2px 10px; */
            margin: 0;
        }
    </style>


    <div class="full-screen-slider">
        {{-- TÍTULO VISIBLE EN EL VIEWPORT --}}
        <h1 class="slider-title">Subastas de Arte Contemporáneo</h1>

        {{-- INPUT TIPO RADIO --}}
        <input type="radio" name="slider-nav" id="radio1" checked>
        <input type="radio" name="slider-nav" id="radio2">
        <input type="radio" name="slider-nav" id="radio3">
        <input type="radio" name="slider-nav" id="radio4">
        <input type="radio" name="slider-nav" id="radio5">

        <div class="slides-wrapper">    
            <div class="slide active" style="background-image: url('{{ asset('/images/centroArte/subasta/imagenesSlider/Patricia_01.jpeg') }}'); background-repeat: no-repeat; background-position: center; background-size: cover;" data-autor="Patricia Proaño" data-titulo="Serie Criaturas onzas">
            </div>
            <div class="slide" style="background-image: url('{{ asset('/images/centroArte/subasta/imagenesSlider/Andreina_01.jpeg') }}'); background-repeat: no-repeat; background-position: center; background-size: cover;" data-autor="Andreina Zavarce" data-titulo="s/t">
            </div>
            <div class="slide" style="background-image: url('{{ asset('/images/centroArte/subasta/imagenesSlider/Rosa_01.jpeg') }}'); background-repeat: no-repeat; background-position: center; background-size: cover;" data-autor="Rosa Canelón" data-titulo="Retrato interior">
            </div>
            <div class="slide" style="background-image: url('{{ asset('/images/centroArte/subasta/imagenesSlider/Lina_01.jpeg') }}'); background-repeat: no-repeat; background-position: center; background-size: cover;" data-autor="Michelina Farrauto" data-titulo="Y me llevaron">
            </div>
            <div class="slide" style="background-image: url('{{ asset('/images/centroArte/subasta/imagenesSlider/Orlando_01.jpeg') }}'); background-repeat: no-repeat; background-position: center; background-size: cover;" data-autor="Orlando Magallanes" data-titulo="Serie Origenes">
            </div>
            
            {{-- COPIA EXATA DEL CLON 1 PARA LA TRANSICION SUAVE DE 5 A 1  --}}
            <div class="slide active" style="background-image: url('{{ asset('/images/centroArte/subasta/imagenesSlider/Patricia_01.jpeg') }}'); background-repeat: no-repeat; background-position: center; background-size: cover;" data-autor="Patricia Proaño" data-titulo="Serie Criaturas onzas">
            </div>
        </div>
        <div class="obra-info">
            <h2 id="autor-nombre"></h2>
            <p id="pieza-titulo"></p>
        </div>

        <div class="navigation-manual">
            <label for="radio1" class="manual-btn"></label>
            <label for="radio2" class="manual-btn"></label>
            <label for="radio3" class="manual-btn"></label>
            <label for="radio4" class="manual-btn"></label>
            <label for="radio5" class="manual-btn"></label>
        </div>
        
        {{-- BOTON --}}
        <a class="cta-button" href="{{ route('subasta.inicio') }}">Entrar</a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            
            const slidesWrapper = document.querySelector('.slides-wrapper');
            const slides = document.querySelectorAll('.slide'); // Ahora hay 6 elementos (5 reales + 1 clon)
            const radios = document.querySelectorAll('input[name="slider-nav"]');
            
            if (slides.length === 0 || !slidesWrapper) {
                console.error("Error crítico: No se encontraron elementos '.slide' o '.slides-wrapper'.");
                return;
            }
            
            const numRealSlides = radios.length; // Es 5 (la cantidad de radios/indicadores)
            const totalSlides = slides.length; // Es 6 (la cantidad total de divs)
            let currentSlideIndex = 0; // Índice de la diapositiva actual (0 a 4)
            
            const autorElement = document.getElementById('autor-nombre');
            const tituloElement = document.getElementById('pieza-titulo');

            // Función principal para mover el carrusel y actualizar la información
            function moveToPosition(index, withTransition = true) {
                
                // 1. Control de la transición
                slidesWrapper.style.transition = withTransition 
                    ? 'transform 0.6s ease-in-out' 
                    : 'none'; 

                // 2. Cálculo de la posición (basado en el total de 6 diapositivas)
                const position = index * (-100 / totalSlides); // Divide entre 6
                slidesWrapper.style.transform = `translateX(${position}%)`;
                
                // 3. Actualizar la información y el indicador (SOLO para diapositivas reales 0 a 4)
                if (index >= 0 && index < numRealSlides) { 
                    const activeSlide = slides[index];
                    
                    // Actualizar indicador
                    radios[index].checked = true;
                    
                    // Actualizar Data
                    if (activeSlide && autorElement && tituloElement) {
                        autorElement.textContent = activeSlide.dataset.autor || "Autor Desconocido";
                        tituloElement.textContent = activeSlide.dataset.titulo || "Título Desconocido";
                    }
                } 
            }

            // Función de Autoplay para avanzar la diapositiva
            function nextSlide() {
                currentSlideIndex++; 

                if (currentSlideIndex <= numRealSlides) { // El último movimiento es al índice 5 (el clon)
                    // Transición suave: Mueve de 0 a 5 (5 es la posición del clon)
                    moveToPosition(currentSlideIndex, true); 

                    // Si se movió al clon (posición 5), activamos el salto
                    if (currentSlideIndex === numRealSlides) { // numRealSlides es 5
                        
                        // Esperamos a que la transición suave al clon termine (0.6s)
                        setTimeout(() => {
                            // 1. Saltamos instantáneamente (transition: none) al índice 0 (Diapositiva 1)
                            slidesWrapper.style.transition = 'none';
                            slidesWrapper.style.transform = 'translateX(0%)';
                            
                            // 2. Reiniciamos el índice de control
                            currentSlideIndex = 0;
                            
                            // 3. Actualizamos la info y el radio para Diapositiva 1 (sin transición)
                            moveToPosition(currentSlideIndex, false); 
                            
                            // 4. Reactivamos la transición para el siguiente movimiento (Diapositiva 2)
                            setTimeout(() => {
                                slidesWrapper.style.transition = 'transform 0.6s ease-in-out';
                            }, 50); 

                        }, 650); // Tiempo mayor a la duración de la transición (0.6s)
                    }

                }
            }

            // LLAMADA INICIAL: Cargar la info y la posición de la primera diapositiva
            moveToPosition(currentSlideIndex, false);
            
            // Inicio del Autoplay
            const intervalTime = 10000; 
            let sliderInterval = setInterval(nextSlide, intervalTime);

            // Eventos de click en los radio buttons (Navegación Manual)
            radios.forEach((radio, index) => {
                radio.addEventListener('click', () => {
                    // Detener y Reiniciar el temporizador
                    clearInterval(sliderInterval);
                    sliderInterval = setInterval(nextSlide, intervalTime);
                    
                    currentSlideIndex = index;
                    moveToPosition(currentSlideIndex, true);
                });
            });
            
        });
    </script>
    
    <script src="{{ asset('/js/funcionesVarias.js?v='. rand()) }}"></script>
@endsection()