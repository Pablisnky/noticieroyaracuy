<div class="cont_footer">
    <div class="cont_footer--div">
        <h1 class="cont_footer--h1" >NoticieroYaracuy</h1>
        <p>Noticias y servicios digitales para la interacción con la dinamica de la región.</p>
    </div>

    <!--CARITA FUERA DE HEADER-->
    <div class="cont_footer--contacto">

        <!-- CARITA -->
        <?php
        if(!empty($_SESSION['ID_Suscriptor'])){	?>     
            <a class="tapa-logo--ADN--font Default_quitarMovil" href="">
                <div class="tapa-logo--ADN">
                    <img class="cont_footer--icono" src="{{ asset('/iconos/perfil/outline_account_circle_white_24dp.png')}}" rel="noopener noreferrer"/>Iniciar sesión
                </div>
            </a>
            <a class="carita--texto Default_quitarEscritorio" href="">Sesión <img class="Default_login--movil" style=" margin-right: 10px" src="{{ asset('/iconos/perfil/outline_account_circle_white_24dp.png')}}"/>Iniciar sesión</a>				
            <?php
        }	
        else if(empty($_SESSION['ID_Suscriptor']) AND empty($_SESSION['ID_Periodista'])){	?>     
            <a class="tapa-logo--ADN--font Default_quitarMovil" href="{{ route('Login', ['id' => 'sin_id_noticia', 'bandera' => 'sin_bandera', 'id_comentario' => 'sin_id_comentario']) }}">
                <div class="tapa-logo--ADN">
                    <img class="cont_footer--icono" src="{{ asset('/iconos/perfil/outline_no_accounts_white_24dp.png')}}" rel="noopener noreferrer"/>Iniciar sesión
                </div>
            </a>
            <a class="carita--texto Default_quitarEscritorio" href="{{ route('Login', ['id' => 'sin_id_noticia', 'bandera' => 'sin_bandera', 'id_comentario' => 'sin_id_comentario']) }}" rel="noopener noreferrer"><img class="Default_logout--movil" style=" margin-right: 10px" src="{{ asset('/iconos/perfil/outline_no_accounts_white_24dp.png')}}"/>Iniciar sesión</a>
            <?php
        }				
        else if(!empty($_SESSION['ID_Periodista'])){	?>
                            
            <a class="tapa-logo--ADN--font Default_quitarMovil" href="">
                <div class="tapa-logo--ADN">
                    <img class="cont_footer--icono" src="{{ asset('/iconos/perfil/outline_account_circle_white_24dp.png')}}" rel="noopener noreferrer"/>Iniciar sesión
                </div>
            </a>
            <a class="carita--texto Default_quitarEscritorio" href=""><img class="Default_login--movil" style="margin-right: 10px" src="{{ asset('/iconos/perfil/outline_account_circle_white_24dp.png')}}"/>Iniciar sesión</a>				
            <?php
        }	
            ?>

        <!-- NUESTRO ADN-->			            
            <div  style="display: flex; align-items: center; margin-top: 10px">
                <img class="cont_footer--icono" src="{{ asset('/iconos/perfil/outline_groups_white_24dp.png')}}" rel="noopener noreferrer"/>
                <a style="display: block; cursor: pointer; color: white;" href="{{ route('nuestroADN') }}">Nuestro ADN</a>
            </div>
        
        <!-- CONTACTANOS -->					
        <div class="" style="display: flex; align-items: center; margin-top: 10px">
            <img class="cont_footer--icono" src="{{ asset('/iconos/telefono/outline_phone_iphone_white_24dp.png') }}" width="27" height="27" alt="Whatsapp"/>
            {{-- <a style="display: block; cursor: pointer; color: white;" href="https://wa.me/{{$telefonoContacto->telefonoAdmin}}?text=NoticieroYaracuy;%20¿En%20que%20podemos%20ayudarte?">Contacto</a> --}}
        </div>
    </div>

    {{-- MENU EN BOTTOM --}}
    <div class="cont_footer--nav">
        <ul class="cont_footer--menu">
            <li><a class="cont_footer--li" href="{{ route('NoticiasPortada') }}" rel="noopener noreferrer">home</a></li>
            <li><a class="cont_footer--li" href="{{ route('Noticias') }}" rel="noopener noreferrer">Noticias</a></li>
            <li><a class="cont_footer--li" href="{{ route('Eventos') }}" rel="noopener noreferrer">Agenda de eventos</a></li>
            <li><a class="cont_footer--li" href="{{ route('Marketplace') }}" rel="noopener noreferrer">Marketplace</a></li> 
            <li><a class="cont_footer--li" href="{{ route('GaleriaArte') }}">Galeria de arte</a></li>
            <li><a class="cont_footer--li" href="{{ route('NoticiasTerminal') }}">Terminal independencia</a></li>
            <li><a class="cont_footer--li" href="{{ route('Efemeride') }}" rel="noopener noreferrer">Efemérides</a></li>
            <li><a class="cont_footer--li" href="https://yaracultura.blogspot.com/" target="_blank" rel="noopener noreferrer">Blog Yaracultura</a></li>
        </ul>
    </div>
</div>