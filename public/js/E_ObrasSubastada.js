// 1. Seleccionar TODOS los elementos
const elementos = document.querySelectorAll('.imagen_2--JS');
    // 2.  Iterar sobre la NodeList "elementos" y adjuntar el evento a cada uno
    elementos.forEach(elemento => {
        // Aquí 'elemento' es CADA uno de los elementos individuales
        elemento.addEventListener('click', function() {
        // console.log('¡Hiciste clic en un elemento!');
        // Puedes acceder a propiedades específicas de este elemento, por ejemplo:
        // console.log(this.id); 

        ValoreaAgrupados = this.id
        // console.log(ValoreaAgrupados)

        let partes = ValoreaAgrupados.split('-');
        let ID_Subasta = partes[0];
        let ID_ObraSubastada = partes[1];

        window.location.replace("https://localhost/proyectos/noticieroyaracuy/public/centroArte/subasta/detalleObrasubasta/" + ID_Subasta + '/' + ID_ObraSubastada);
    });
});

// **********************************************************************************
    function VerDetalles(id_obra) {
        
        const url = `detalle/obra/${id_obra}`;

        // 1. Obtener las dimensiones de la pantalla del usuario
        const anchoPantalla = screen.width;
        const altoPantalla = screen.height;

        // 2. Definir las características de la nueva ventana
        // Incluimos width, height, left y top para asegurar que cubra toda el área
        const caracteristicas = `
            width=${anchoPantalla},
            height=${altoPantalla},
            left=0,
            top=0,
            resizable=no,
            scrollbars=yes,
            toolbar=no,
            menubar=no,
            location=no
        `;

        // El primer argumento es la URL, el segundo es el nombre de la ventana.
        const nombreVentana = 'VentanaMaxima';

        window.open(url, nombreVentana, caracteristicas);
    }