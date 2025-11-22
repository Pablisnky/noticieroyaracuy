<footer class="footer-elegante">
    <div class="footer-contenido">
        
        <div class="footer-columna footer-branding">
            <h4 class="logo-footer">Galería NoticieroYaracuy</h4>
            <p class="slogan">El arte se encuentra con la oportunidad.</p>
            <p>+58 424-357.40.44</p>
            <p>www.noticieroyaracuy.com</p>
        </div>
        
        <div class="footer-columna">
            <h4>Explorar</h4>
            <ul>
                <li><a href="#">Subastas Activas</a></li>
                <li><a href="#">Artistas Destacados</a></li>
                <li><a href="#">Cómo Pujar</a></li>
            </ul>
        </div>
        
        <div class="footer-columna">
            <h4>Asistencia</h4>
            <ul>
                <li><a href="#">Términos y Condiciones</a></li>
                <li><a href="#">Política de Privacidad</a></li>
                <li><a href="#">Preguntas Frecuentes</a></li>
            </ul>
        </div>
        
        <div class="footer-columna footer-suscripcion">
            <h4>Suscríbete a Notificaciones</h4>
            {{-- <form class="form-newsletter">
                <input type="email" placeholder="Tu correo electrónico">
                <button type="submit" class="btn-acento">Enviar</button>
            </form> --}}
            <div class="social-links">
                {{-- <a href="#">[f]</a>
                <a href="#">[i]</a>
                <a href="#">[t]</a> --}}
            </div>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p class="copyright">© 2025 Galería NoticieroYaracuy. Todos los derechos reservados.</p>
        <div class="sellos-confianza">
            <span>Seguro SSL</span>
            <span>|</span>
            {{-- <span>Métodos de Pago [Iconos]</span> --}}
        </div>
    </div>
</footer>

<style>
    .footer-elegante {
        background-color: #111111; /* Fondo negro elegante */
        color: #CCCCCC; /* Texto gris claro */
        padding: 20px 5%; /* Padding generoso */
        font-family: sans-serif;
        padding-top: 5%;            
        width: 100%;
        border-top-style: solid;
        border-top-color: var(--BordeClaro);;
        border-top-width: 1px;
    }

    /* Estructura de Contenido Principal (Uso de CSS Grid) */
    .footer-contenido {
        display: grid;
        /* 4 columnas con distribución igual, adaptable a pantallas pequeñas */
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 30px; /* Espaciado moderno entre columnas */
        padding-bottom: 30px;
        border-bottom: 1px solid #333333; /* Separador sutil */
    }

    /* Títulos de Columna (Énfasis) */
    .footer-columna h4 {
        color: #FFFFFF; /* Título blanco */
        font-size: 1.1em;
        font-weight: 600;
        margin-bottom: 15px;
    }

    /* Listas de Enlaces */
    .footer-columna ul {
        list-style: none;
        padding: 0;
    }
    .footer-columna li {
        margin-bottom: 8px;
    }
    .footer-columna a {
        color: #CCCCCC;
        text-decoration: none;
        font-size: 0.95em;
        transition: color 0.3s;
    }
    .footer-columna a:hover {
        color: #CD7F32; /* Color acento (Bronce) al pasar el mouse */
    }

    /* Estilos Específicos de la Columna de Suscripción */
    .form-newsletter {
        display: flex;
        margin-bottom: 15px;
    }
    .form-newsletter input {
        padding: 8px 10px;
        border: 1px solid #444444;
        background-color: #0A0A0A;
        color: #FFFFFF;
        flex-grow: 1;
        margin-right: 5px;
    }
    .btn-acento {
        background-color: #CD7F32; /* Botón con color Bronce */
        color: #FFFFFF;
        border: none;
        padding: 8px 15px;
        cursor: pointer;
        font-weight: bold;
        transition: background-color 0.3s;
    }
    .btn-acento:hover {
        background-color: #B8860B; /* Oro Suave */
    }
    .social-links a {
        font-size: 1.2em;
        margin-right: 15px;
    }

    /* Fila Inferior (Foco en la Confianza) */
    .footer-bottom {
        display: flex;
        justify-content: space-between; /* Mueve los elementos a los extremos */
        align-items: center;
        padding-top: 15px;
        font-size: 0.85em;
    }
    .copyright {
        color: #888888;
    }
    .sellos-confianza span {
        margin-left: 10px;
    }
    
    /* ***************************************************** */
    /* ***************************************************** */
    /* Ajuste para móviles: apilamiento */
    /* ***************************************************** */
    /* ***************************************************** */

    @media (max-width: 600px) {            
        .footer-elegante {
            padding-top: 60px; 
        }
    }
</style>