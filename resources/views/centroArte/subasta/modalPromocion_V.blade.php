<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, follow">

        <!-- ETIQUETAS OPEN-GRAPH para ayudar a la red social a identificar qué recurso hay de nuestra web que alguien está compartiendo -->
            <meta property="og:title" content="Artista: Andreina Zavarce"/>
            <meta property="og:description" content="Título: s/t"/>
            <meta property="og:type" content="website"/>
            <meta property="og:site_name" content="Subasta de obras de arte"/>
            <meta property="fb:app_id" content="928977633900253"/>
            <meta property="og:url" content="{{ route('ModalPromocion') }}"/>
            <meta property="og:image" content="{{ asset('images/centroArte/subasta/subastaPromo/Andreina_03.jpeg') }}"/>
            <meta property="og:image:width" content="1200"/>
            <meta property="og:image:height" content="630"/>
            <meta property="og:locale:alternate" content="es_ES"/>

        <title>Subastas de obras de arte</title>
        
        <style media="all">
            @font-face {
                font-family: 'Josefin Sans';
                font-style: normal;
                font-weight: 400;
                src: url(/fonts.gstatic.com/s/josefinsans/v17/Qw3aZQNVED7rKGKxtqIqX5EUAnx4RHw.woff2) format('woff2');
                unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+1EA0-1EF9, U+20AB;
            }

            /* latin-ext */
            @font-face {
                font-family: 'Josefin Sans';
                font-style: normal;
                font-weight: 400;
                src: url(/fonts.gstatic.com/s/josefinsans/v17/Qw3aZQNVED7rKGKxtqIqX5EUA3x4RHw.woff2) format('woff2');
                unicode-range: U+0100-024F, U+0259, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20CF, U+2113, U+2C60-2C7F, U+A720-A7FF;
            }

            /* latin */
            @font-face {
                font-family: 'Josefin Sans';
                font-style: normal;
                font-weight: 400;
                src: url(/fonts.gstatic.com/s/josefinsans/v17/Qw3aZQNVED7rKGKxtqIqX5EUDXx4.woff2) format('woff2');
                unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
            }

            /* vietnamese */
            @font-face {
                font-family: 'Josefin Sans';
                font-style: normal;
                font-weight: 700;
                src: url(/fonts.gstatic.com/s/josefinsans/v17/Qw3aZQNVED7rKGKxtqIqX5EUAnx4RHw.woff2) format('woff2');
                unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+1EA0-1EF9, U+20AB;
            }

            /* latin-ext */
            @font-face {
                font-family: 'Josefin Sans';
                font-style: normal;
                font-weight: 700;
                src: url(/fonts.gstatic.com/s/josefinsans/v17/Qw3aZQNVED7rKGKxtqIqX5EUA3x4RHw.woff2) format('woff2');
                unicode-range: U+0100-024F, U+0259, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20CF, U+2113, U+2C60-2C7F, U+A720-A7FF;
            }

            /* latin */
            @font-face {
                font-family: 'Josefin Sans';
                font-style: normal;
                font-weight: 700;
                src: url(/fonts.gstatic.com/s/josefinsans/v17/Qw3aZQNVED7rKGKxtqIqX5EUDXx4.woff2) format('woff2');
                unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
            }

        </style>

        <style>
            * {
                -webkit-box-sizing: border-box;
                box-sizing: border-box
            }
            body {
                padding: 0;
                margin: 0
            }
            .modal_construccion {
                height: 100vh;
                background-color: #222;
            }
            .notfound {
                width: 100%;
                text-align: center;
                line-height: 1.4;
                margin-top:5%;
            }
            .notfound-404 {
                height: 158px;
                line-height: 153px;
                margin-top: 3%;
                margin-bottom: 3%
            }
            .notfound .notfound-404 h1 {
                font-family: josefin sans, sans-serif;
                color: #222;
                font-size: 220px;
                letter-spacing: 10px;
                margin: 0;
                font-weight: 700;
                text-shadow: 2px 2px 0 #c9c9c9, -2px -2px 0 #c9c9c9
            }
            .notfound .notfound-404 h1>span {
                text-shadow: 2px 2px 0 #ffab00, -2px -2px 0 #ffab00, 0 0 8px #ff8700
            }
            .notfound p {
                /* background-color: red; */
                font-family: josefin sans, sans-serif;
                color: #c9c9c9;
                font-size: 3.5vh;
                font-weight: 400;
                margin-top: 0;
                margin-bottom: 15px
            }
            .notfound a {
                font-family: josefin sans, sans-serif;
                font-size: 14px;
                text-decoration: none;
                text-transform: uppercase;
                background: 0 0;
                color: #c9c9c9;
                border: 2px solid #c9c9c9;
                display: inline-block;
                padding: 10px 25px;
                font-weight: 700;
                -webkit-transition: .2s all;
                transition: .2s all;
            }
            .notfound a:hover {
                color: #ffab00;
                border-color: #ffab00
            }            
            .label--construccion{
                color: white;
                font-family: Gruppo; 
                font-size: 1.5vw; 
            }
            .construccion--titulo{
                font-size: 3.8vw; 
                font-family: Gruppo; 
                display: block; 
                text-align: center; 
                color:white
            }
            .modal_construccion--countdown{
                /* background-color: yellow; */
                margin-bottom: 4%;
            }
            @media only screen and (max-width:350px) {                
                .notfound p.modal_construccion--p{
                    margin-top: 10%;
                    font-size: 3vh;
                }
                .notfound-404 {
                    margin: auto;
                    margin-bottom: 5% !important;
                    height: 122px;
                    line-height: 122px
                }
                .notfound p {
                    font-size: 2.5vh;
                    font-weight: 400;
                    margin-top: 0;
                    margin-bottom: 15px
                }
                .construccion--titulo{
                    font-size: 8vw; 
                    font-family: Gruppo; 
                    display: block; 
                    text-align: center; 
                    color:white
                }
                .notfound p.construccion--parrafo{
                    font-size: 3.2vh; 
                }
                .notfound .notfound-404 h1 {
                    display: block;
                    font-size: 8.3vh;
                }
                .label--construccion{
                    color: white;
                    font-family: Gruppo; 
                    font-size: 3vh; 
                }
                .modal_construccion--countdown{
                    margin-bottom: 30%;
                }
            }
            @media only screen and (max-width:700px) {
                .notfound p.modal_construccion--p{
                    margin-top: 15%;
                    font-size: 2.5vh;
                }
                .notfound p {
                    font-size: 2.4vh;
                    font-weight: 400;
                    margin-top: 0;
                    margin-bottom: 15px
                }                
                .construccion--titulo{
                    font-size: 8vw; 
                    font-family: Gruppo; 
                    display: block; 
                    text-align: center; 
                    color:white
                }
                .notfound p.construccion--parrafo{
                    font-size: 3.2vh; 
                }
                .notfound-404 {
                    margin: auto;
                    margin-top: 15% !important;
                    margin-bottom: 15% !important;
                    height: 122px;
                    line-height: 122px
                }
                .label--construccion{
                    color: white;
                    font-family: Gruppo; 
                    font-size: 3vh; 
                }
                .notfound .notfound-404 h1 {
                    display: block;
                    font-size: 7.5vh;
                }
                .modal_construccion--countdown{
                    margin-bottom: 40%;
                }
            }
            @media only screen and (max-width:800px) {
                .notfound p {
                    font-size: 2.4vh;
                    font-weight: 400;
                    margin-top: 0;
                    margin-bottom: 15px
                }
                .notfound .notfound-404 {
                    margin: auto;
                    height: 122px;
                    line-height: 122px
                }
                .notfound .notfound-404 h1 {
                    display: block;
                    font-size: 7.5vh;
                }
            }

        </style> 

        <!-- CDN FUENTES DE GOOGLE-->
        <link rel='stylesheet' type='text/css' href='https://fonts.googleapis.com/css?family=RLato|Raleway:400|Montserrat|Gruppo|Moon+Dance'>
        
        <!-- CARGA SDK FONTAWESONE PARA ICONOS DE REDES SOCIALES se uso esta libreria porque los iconos no tienen fondo-->
        <script src="https://kit.fontawesome.com/2d6db4c67d.js" crossorigin="anonymous"></script>
    </head>

    <body>
        <div class="modal_construccion">
            <label class="construccion--titulo">www.NoticieroYaracuy.com</label>
            <div class="notfound">
                <p class="modal_construccion--p"">Proximamente en nuestro portal:</p>
                <p class="construccion--parrafo">Venta de arte yaracuyano</p>
                <div class="notfound-404">
                    <h1>S<span>u</span><span>b</span><span>a</span>s</span>t<span>a</span>s<span></h1>
                </div>
                <p>Fecha de lanzamiento 19-12-2025 </p>

                <!-- CUENTA REFGRESIVA -->
                <div class="modal_construccion--countdown" id="countdown">
                    <span class="label--construccion">Días:</span> <label class="label--construccion" id="days">00</label> |
                    <span class="label--construccion">Hr:</span> <label class="label--construccion" id="hours">00</label> |
                    <span class="label--construccion">Min:</span> <label class="label--construccion" id="minutes">00</label> |
                    <span class="label--construccion">Seg:</span> <label class="label--construccion" id="seconds">00</label>
                </div>
                
                <!-- COMPARTIR WHATSAPP -->
                <a style="" class="modal_construccion--a" href="{{ route('CentroArte') }}">Ir al Centro de arte</a>
                <a class="modal_construccion--a" href="whatsapp://send?text=Subastas, próximamente en nuestro portal web. %0A%0A {{ route('ModalPromocion') }}" data-action="share/whatsapp/share"><i class="fa-brands fa-whatsapp " style="color:rgb(236, 216, 216); display:inline-block; width: 55px; font-size: 1.3em; text-align: center; "></i></a>
            </div>
        </div>
    </body>
</html>

<script>
    // ** CONFIGURACIÓN **
    // 1. Define la fecha y hora final de la cuenta regresiva (Formato: Año, Mes-1, Día, Hora, Minuto, Segundo)
    // Ejemplo para el 1 de enero de 2026 a medianoche:
    const finalDate = new Date("Dec 19, 2025 00:00:00").getTime(); 

    // ** FUNCIÓN PRINCIPAL DE LA CUENTA REGRESIVA **
    function startCountdown() {
    
        // Obtiene la fecha y hora actual
        const now = new Date().getTime();
        
        // Encuentra la distancia (en milisegundos) entre la fecha final y ahora
        const distance = finalDate - now;

        // Si la cuenta regresiva terminó, detiene el proceso y muestra un mensaje
        if (distance < 0) {
            clearInterval(countdownInterval); // Detiene la actualización
            document.getElementById("countdown").innerHTML = "¡LA CUENTA REGRESIVA HA TERMINADO!";
            document.getElementById("message").innerHTML = "¡El evento ya está en vivo!";
            return;
        }

        // Cálculos de tiempo para días, horas, minutos y segundos
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        // Función auxiliar para añadir un cero delante si el número es menor a 10
        const addLeadingZero = (num) => (num < 10 ? "0" + num : num);

        // Muestra el resultado en los elementos correspondientes
        document.getElementById("days").innerHTML = addLeadingZero(days);
        document.getElementById("hours").innerHTML = addLeadingZero(hours);
        document.getElementById("minutes").innerHTML = addLeadingZero(minutes);
        document.getElementById("seconds").innerHTML = addLeadingZero(seconds);
    }

    // Llama a la función startCountdown inmediatamente para evitar un retraso de 1 segundo
    startCountdown();

    // Actualiza la cuenta regresiva cada 1 segundo (1000 milisegundos)
    const countdownInterval = setInterval(startCountdown, 1000);
</script>


