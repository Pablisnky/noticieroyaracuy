@extends('layouts.header_Sala')

@section('titulo', 'Mucaf - ' . $sala)

@section('contenido')	

    <!-- Enlace a Font Awesome para los iconos de redes sociales (ejemplo) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* --- 0. Variables y Reset --- */
        :root {
            --color-primary: #1a1a1a; 
            --color-secondary: #ffffff; 
            --color-accent: #b8860b; 
            --color-light-bg: #f5f5f5; 
            --font-heading: 'Playfair Display', serif;
            --font-body: 'Roboto', sans-serif;
            --OficialClaro: white; /* Asumo un valor para esta variable de color */
        }
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            color: var(--color-primary);
        }
        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* --- 1. Contenedor Principal (100vh) --- */
        .full-screen--main {
            position: relative;
            width: 100%;
            height: 100vh; 
            overflow: hidden;
        }

        /* --- 2. Estilos de cada Diapositiva (Imagen) --- */
        .slide {
            position: absolute;
            top: 15vh;
            left: 23%;
            width: 50%;
            height: 80%;
            opacity: 0;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border-radius: 15px;
        }
        
        .slide.active {
            opacity: 1;
        }
                
        /* --- 3. Contenido Superpuesto (Texto Hero) --- */
        .hero-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: flex;
            color: var(--color-secondary);
            z-index: 20; 
            width: 100%;
            height: 80vh;
            box-sizing: border-box;
        }
        .hero-content > :first-child {
            flex: 1;
            padding: 30px;
        }
        .hero-content > :last-child {
            width: 25%;
        }
        .hero-content small {
            font-size: 1.2rem;
        }
        .hero-content h1 {
            font-family: var(--font-heading);
            font-size: 4rem;
            font-weight: 400;
            margin-bottom: 4rem;
        }        
        .hero-content h2 { /* texto entre barras titulo de la sala */
            font-family: var(--font-body);
            font-size: 1.5rem;
            font-weight: 300;
            margin-bottom: 1.5rem;
            border-top-style: solid; 
            border-top-width: 2px;   
            border-top-color: #007bff; 
            border-bottom-style: solid;
            border-bottom-width: 2px;
            border-bottom-color: #007bff;
            padding-top: 10px; 
            padding-bottom: 10px;
            padding-left: 15px;
            width: 100%;
        }
        .hero-content p {
            /* font-family: var(--font-heading); */
            font-size: 1rem;
            /* font-weight: 400; */
            margin-bottom: 0.5rem;
        }
        .hero-content textarea{
            background: none; 
            border: none;
            resize: none; 
            outline: none;
            color: black;
            width: 100%;
            padding: 20px;
            height: 85%;
            /* float: right; */
            /* position: relative; */
            overflow-y: scroll;
            text-align: left;
            text-indent: 0 !important;
        }
        .titulo_textarea{          
            font-family: 'Rajdhani';
            display: inline-block;
            font-size: 1.7em;
            font-weight: 700;
            padding: 20px 5px 10px 15px;
            width: 90%;
        }
        textarea{        
	        font-family: 'Rajdhani';
            font-weight: 300;
            font-size: 1.4em;
            line-height: 30px;
            padding-top: 5%;
            padding-bottom: 10%;
            height: 80vh;
        }
        /* --- 5. Botón CTA Fijo --- */
        .cta-button {
            background-color: var(--OficialClaro);
            color: rgb(19, 18, 18);
            position: absolute;
            bottom: 30pt;
            display: block;
            padding: 9px 22px;
            text-decoration: none;
            font-weight: 700;
            border: none;
            border-radius: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
            left: 50%; 
            transform: translateX(-50%); 
            z-index: 50; 
        }
        .barra-social {
            display: none;
        }

        /* ***************************************************** */
        /* ***************************************************** */
        /* Ajuste para móviles: apilamiento */
        /* ***************************************************** */
        /* ***************************************************** */

        @media (max-width: 800px) { 
            *{
                color: var(--color-primary);
            }            
            .full-screen--main {
                height: 100svh; 
            }
            .hero-content {
                top: 50%;
                display: block;
            }
            .hero-content small {
                font-size: 1.3rem;
            }
            .slide {
                background-size: cover;                 
                top: initial;
                bottom: 0pt;
                left: 1%;
                width: 98%;
                height: 50vh;
            }
            .hero-content > :first-child {
                padding: 2px 15px;
            }      
            .hero-content > :last-child {
                background-color: #ffffff;
                position: absolute;
                top: 0px;
                left:100%;                 
                height: 100vh;
                width:100%;
            }
            .hero-content h1 {  /*texto sala*/
                font-size: 3rem;
                margin-bottom: 1rem;
            }     
            .hero-content h2 { /* texto entre barras titulo de la sala */
                font-size: 1.5rem;
                width: 85%;                
                margin-bottom: 1rem;
            }
            .cta-button {
                bottom: 10pt;
                padding: 8px 20px;
                font-weight: bold;
                font-size: 0.9em;   
                background-color: var(--OficialClaro);
                color: black;
                text-align: center;
                letter-spacing: 1px;
                width: 50%;
                border-color: black;
                border-style: solid;
                border-width: 1px;
            }
            .titulo_textarea{         
                font-size: 1.8em;
            }
            .Default_ocultar{
                display: none; /*No ocupa el espacio en el documento html*/
            }
        textarea{        
	        font-family:  'Rajdhani' ;
            font-weight: 600;
        }
            
            /* ---------------------------------------------------- */
            /* 2. BARRA LATERAL DERECHA (Columna)           */
            /* ---------------------------------------------------- */
            .barra-social {
                width: 30px; 
                /* background-color: yellow; */
                display: flex;
                flex-direction: column; 
                align-items: center;
                justify-content: space-between; /* Distribuye el espacio verticalmente */
                padding: 10px 0; /* Un poco de padding arriba y abajo */
                position: absolute;
                right: 5pt;
                height: 40%;
                top:30px;
            }        
            .iconos-sociales {
                display: flex;
                flex-direction: column;
                gap: 15px; /* Espacio entre los iconos */
            }
            .texto-vertical {
                writing-mode: vertical-rl; /* Escribe de arriba a abajo, Right-to-Left */
                transform: rotate(180deg); /* Opcional: Gira 180 si la orientación no es la deseada */
                color: black;
                padding: 5px;
                font-size: 0.8rem;
                font-weight: bold;
                letter-spacing: 2px;
                text-transform: uppercase;
                white-space: nowrap; /* Evita que el texto se rompa */
            }
        }
    </style>

    <div class="full-screen--main">
        
        <div class="slide active" style="background-image: url('{{ asset('/images/centroArte/museo/sala_' . $muestra->ID_Sala . '/' . $id_exposicion . '/' . $imagenPrincipal->NombreArchivoImagenSala) }}')">
        </div>

        <div class="hero-content">
       
            {{-- FIRST CHILD --}}
            <div style="display: flex; ">
                
                <!-- INFORMACION DE LA SALA -->
                <div>
                    <small>Museo Carmelo Fernadez</small>
                    <h1>{{ $sala }}.</h1>

                    <h2>{{ $muestra->nombreExposicion }}</h2>

                    <p>{{ $muestra->autorExposicion }}</p> 
                    @foreach($nroObras as $key)
                        @if($muestra->ID_Exposicion == $key->ID_Exposicion)
                            <p>{{ $key->total_obras }} obras</p>
                        @endif
                    @endforeach                
                    <p>Desde {{ $muestra->fechaInicio }}</p>
                    <p>Hasta {{ $muestra->fechaCulmina }}</p>
                
                </div>                

                <!-- BARRA LATERAL VERTICAL (30px de Ancho) -->
                <div class="barra-social">
    
                    <!-- Texto Vertical -->
                    <div class="texto-vertical borde_1" onclick="mostrarTextoSala()">
                        Texto de Sala
                    </div>
                    
                    {{-- COMPARTIR --}}
                    <div class="iconos-sociales">

                        {{-- FACEBOOK --}}
                        <a href="https://www.facebook.com/sharer/sharer.php?u=https://www.noticieroyaracuy.com/centroArte/museo/antesala/{{ $id_exposicion }}" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-facebook-square" style="color:black; font-size:2em"></i></a>

                        <!-- WHATSAPP --> 
                        <a href="whatsapp://send?text={{ urlencode($muestra->texto_rrss . "." . "\n\n" . route('museo.Sala', ['id_exposicion' => $id_exposicion])) }}" data-action="share/whatsapp/share"><i class="fa-brands fa-whatsapp" style="color:black; font-size:2em" ></i></a>
                    </div>                    
                </div>
            </div>

                
            {{-- SECOND CHILD --}}
            <div id="TextoSala">

                {{-- TITULO TEXTO SALA --}}
                <label class="titulo_textarea">{{ $muestra->tituloTextoSala }}</label>
				<i class="fa-solid fa-chevron-right js-cerrar-TextoSala" style="color: black; float:right;padding-right: 15px; margin-top: 30px; font-weight: bold"></i>

                {{-- TEXTO SALA --}}
                <textarea style="white-space: pre-wrap;" >{!!$textoSala !!}</textarea>
            </div>
        </div>
        
        {{-- BOTON --}}
    <a class="cta-button" href="{{ route('museo.VisitaSala', ['id_exposicion' => $id_exposicion]) }}">Ver obras</a>
                
    </div>

	<script src="{{ asset('/js/E_Sala.js?v='. rand()) }}"></script>  
@endsection()