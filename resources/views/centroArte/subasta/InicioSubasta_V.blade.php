@extends('layouts.header_Noticia')

@section('titulo', 'Subastas')

@section('contenido')	
    <style>
        .cont-subasta{
            display: flex;
            /* background-color: yellow; */
            width: 100%;  /* Define un ancho total */
            flex-wrap: wrap;
            column-gap: 5%;
            justify-content: center
        }
        .cont-subasta--tarjeta{
            /* background-color: red; */
            display: flex;
            width: 45%;  
            height: 70vh; /* Define una altura total, crucial para que los hijos hereden */
            /* 🚨 CLAVE: Asegura que los hijos (imagen y cont_info) ocupen todo el 70vh */
            align-items: stretch;
        }
        .cont-subasta--tarjeta > div {
            /* background-color: blue; */
            flex-basis: 0; 
            flex-grow: 1; /* Esto le dice a cada hijo que crezca y ocupe el espacio restante por igual */
            
            /* Estilos opcionales para visualización */
            /* border: 1px solid #000; */
            margin: 5px;
            box-sizing: border-box; 
        }
        .cont_info {
            display: flex;
            flex-direction: column; /* 🚨 Clave: Apila los hijos verticalmente */
            height: 100%; /* 🚨 Clave: El padre debe tener una altura definida */
            /* 🚨 CLAVE: Limita el estiramiento vertical */
            align-items: stretch;        }
        /* Selector para el último hijo */
        .cont_info > div:last-child {
            margin-top: auto; /* Empuja el elemento lo más abajo posible */
    
            /* 🚨 4. Asegura que el elemento ocupe todo el ancho disponible si lo deseas */
            align-self: stretch;
            /* height: 5vh; */
        }
        .cta-button {      
            padding: 3px 25px;
            background-color:var(--OficialClaro); 
            color: black;
            text-decoration: none;
            font-size: 1em;
            border-radius: 15px;
            border-color: black;
            border-width: 1px;
            border-style: solid;
            transition: background-color 0.3s;
            display: block; 
            text-align: center; 
            margin: auto;
            margin-bottom: 10pt;
            width: 50%;
        }
        .cont_Artista--img {            
            width: 100%; /* Ocupa el 100% del ancho del contenedor padre */
            height: 70vh;             
            /* 🚨 Esto es clave: asegura que la imagen cubra el área sin distorsión */
            object-fit: cover;             
            display: block; /* Ayuda a eliminar espacios en blanco residuales debajo de la imagen */
        }
        .cont_subasta--main{
            margin-top: 5%;
            padding-bottom: 10%;
        }
    </style>

    <div class="cont_subasta--main">
        <div style="" class="cont_galeria--texto" id="ConoDesplegar">
            <div>
                <h1 class="h_1">Subastas</h1>
                <small class="small_3 Default_font--black">Arte</small>
            </div>             
        </div>

        <div class="cont-subasta">

            @foreach($subastas as $key)
                <div class="cont-subasta--tarjeta"> 

                    {{-- IMAGEN SUBASTA --}}
                    <div>
                        <a href="{{ route('DetalleSubasta', ['id_subasta' => $key->ID_Subasta]) }}">
                            <figure class="efectoZoom"> 
                                <img class="cont_Artista--img borde_1 efectoBrillo efectoZoom--imagen" name="imagenNoticia" alt="Fotografia Artista" src="{{ asset('/images/centroArte/subasta/subasta_' . $key->ID_Subasta .'/' . $key->NombreArchivoObraSubasta) }}"/>
                            </figure> 
                        </a>
                    </div>

                    {{-- INFORMACION SUBASTA --}}
                    <div class="cont_info">
                        <div>
                            <p class="cont_Artista--leyenda_1 Default_font--black">Subasta Nro {{ $key->ID_Subasta }}</p>
                            <p class="cont_Artista--leyenda_2"> Muestra colectiva de artistas yaracuyanos</p>
                            <p class="cont_Artista--leyenda_2"> Inicia: {{ $key->fechaInicioSubasta }}</p>
                            <p class="cont_Artista--leyenda_2"> Culmina: {{ $key->fechaCulminaSubasta }}</p>
                            <p class="cont_Artista--leyenda_2"> Cantidad: 30 obras</p>
                        </div>
                        <div>
                            <a class="cta-button" href="{{ route('DetalleSubasta', ['id_subasta' => $key->ID_Subasta]) }}">Entrar</a>
                        </div>
                    </div>
                </div>  
            @endforeach  
        </div> 
    </div>
    
    <footer>
        @include('layouts/footer_Subasta')
    </footer>

    <script src="{{ asset('/js/funcionesVarias.js?v='. rand()) }}"></script>
@endsection()