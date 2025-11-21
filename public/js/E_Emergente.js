document.addEventListener('DOMContentLoaded',function(){resize('Textarea')}, false)

document.getElementById("DescripcionArtista").addEventListener('click', mostrarDescripcionArtista, false)
document.getElementById("Cerrar").addEventListener('click', ocultarDescripcionArtista, false) 
document.getElementById("CerrarMovil").addEventListener('click', ocultarDescripcionArtista, false) 


//************************************************************************************************
//Por medio de delegación de eventos se detecta click en una pintura para ver sus detalles
document.getElementById("Cont_obras--mosaico").addEventListener('click', function(e){
    // console.log("______Desde Cont_obras--mosaico()______")
    
    if(e.target.classList[3] == "imagen_2--JS"){
        var ID_Obra = e.target.id
        // console.log("ID_Obra", ID_Obra)
        
        // Se proporcionan rutas absoutas para llegar al controlador

        // remoto
        window.location.replace("https://www.noticieroyaracuy.com/centroArte/emergente/obras/" + ID_Obra);
        
        // local                
        // window.location.replace("https://localhost/proyectos/noticieroyaracuy/public/centroArte/emergente/obras/" + ID_Obra);
    }
}, false)

//************************************************************************************************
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

//************************************************************************************************
function ocultarDescripcionArtista(){   
    // console.log("______Desde ocultarDescripcionArtista()______")

    document.getElementById("VerArtista").style.marginLeft = "-100%"

    // dispositivos moviles
    if(window.screen.width<=800){
        // document.getElementById("VerArtista").style.bottom = "200%"
        document.getElementById("VerArtista").style.marginLeft = "-100%"
    }
}