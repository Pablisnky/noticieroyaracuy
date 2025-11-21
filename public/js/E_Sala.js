// document.getElementById("DescripcionArtista").addEventListener('click', mostrarDescripcionArtista, false)

//************************************************************************************************
// Oculta TextoSala
document.addEventListener('DOMContentLoaded', function() {
    
    // CLAVE: Usa querySelectorAll para obtener una lista de todos los elementos con esa clase
    const iconosCerrar = document.querySelectorAll('.js-cerrar-TextoSala');
    
    if (iconosCerrar.length > 0) {
        console.log(iconosCerrar.length)
        // Itera sobre la lista y adjunta el evento 'click' a cada icono
        iconosCerrar.forEach(icono => {
            icono.addEventListener('click', function() {
                // Lógica para cerrar la biografía (asumiendo que 'TextoSala' es el contenedor a ocultar)
                const TextoSala = document.getElementById('TextoSala');
                if (TextoSala) {
                    // TextoSala.classList.remove('activo'); 
                    document.getElementById("TextoSala").style.left = "100%"
                    document.getElementById("TextoSala").style.transition =  "0.5s";
                    // document.getElementsByClassName("cta-button")[0].style.display = "flex"
                    document.querySelector(".cta-button").classList.remove('Default_ocultar')
                }
                
            });
        });
    } else {
        console.error('No se encontraron elementos con la clase ".js-cerrar-TextoSala".');
    }
});

//************************************************************************************************
// muestra el texto de sala
function mostrarTextoSala(){        
    // console.log("______Desde mostrarTextoSala()______")

    // dispositivos moviles
    if(window.screen.width<=800){
    // if(document.getElementById("TextoSala").style.left == "100%"){
        document.getElementById("TextoSala").style.left = "0%"
        document.getElementById("TextoSala").style.transition =  "0.5s"; 
        document.querySelector(".cta-button").classList.add('Default_ocultar');
    // }
    }
}