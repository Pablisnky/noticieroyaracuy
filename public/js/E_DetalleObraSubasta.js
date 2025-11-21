 function VerDetalles(id_obra) {
        
        const url = `../../detalle/obra/${id_obra}`;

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