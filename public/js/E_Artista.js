document.addEventListener('DOMContentLoaded',function(){resize('Textarea')}, false)

document.getElementById("DescripcionArtista").addEventListener('click', mostrarDescripcionArtista, false)

//************************************************************************************************
document.addEventListener('DOMContentLoaded', function() {
    
    // CLAVE: Usa querySelectorAll para obtener una lista de todos los elementos con esa clase
    const iconosCerrar = document.querySelectorAll('.js-cerrar-biografia');
    
    if (iconosCerrar.length > 0) {
        // Itera sobre la lista y adjunta el evento 'click' a cada icono
        iconosCerrar.forEach(icono => {
            icono.addEventListener('click', function() {
                // Lógica para cerrar la biografía (asumiendo que 'VerArtista' es el contenedor de la biografía)
                const biografia = document.getElementById('VerArtista');
                if (biografia) {
                    // biografia.classList.remove('activo'); 
                    document.getElementById("VerArtista").style.marginLeft = "-100%"
                }
                
            });
        });
    } else {
        // console.error('No se encontraron elementos con la clase ".js-cerrar-biografia".');
    }
});

//************************************************************************************************
// Por medio de delegación de eventos se detecta click en una pintura para ver sus detalles
document.getElementById("Cont_obras--mosaico").addEventListener('click', function(e){
    // console.log("______Desde Cont_obras--mosaico()______")
    
    if(e.target.classList[3] == "imagen_2--JS"){
        var ID_Obra = e.target.id
        // console.log("ID_Obra", ID_Obra)
        
        // Se proporcionan rutas absoutas para llegar al controlador
        
        // remoto
        window.location.replace("https://www.noticieroyaracuy.com/centroArte/galeriaArte/obras/" + ID_Obra);
        
        // local        
        // window.location.replace("https://localhost/proyectos/noticieroyaracuy/public/centroArte/galeriaArte/obras/" + ID_Obra);
    }
}, false)

//************************************************************************************************
// muestra la foto de perfil y la biografia del artista
function mostrarDescripcionArtista(){        
    // console.log("______Desde mostrarDescripcionArtista()______")

    if(document.getElementById("VerArtista").style.marginLeft = "-100%"){
        // document.getElementById("VerArtista").style.display = "flex"
        document.getElementById("VerArtista").style.marginLeft = "0%"
        document.getElementById("VerArtista").style.transition =  "0.5s";
        // document.getElementById("VerArtista").classList.remove('ocultarArtista')
    }

    // dispositivos moviles
    if(window.screen.width<=800){
        document.getElementById("VerArtista").style.marginLeft = "0%"
        // document.getElementById("VerArtista").style.transition =  "0.5s";
        // document.getElementById("VerArtista").style.top = "0%"
        // document.getElementById("RR").style.top = "0%"
    }
}
