
// Por medio de delegación de eventos se detecta click en una pintura para ver sus detalles

document.getElementById("Cont_eventos--mosaico").addEventListener('click', function(e){
    // console.log("______Desde Cont_eventos--mosaico()______")
    
    if(e.target.classList[2] == "imagen_2--JS"){
        var ID_Evento = e.target.id
        console.log("ID_Evento = ", ID_Evento)
                
        // Se proporcionan rutas absoutas para llegar al controlador por medio de estas y no por medio de un nombre de ruta
        
        // remoto
        window.location.replace("https://www.noticieroyaracuy.com/eventos/detalle/" + ID_Evento);
        
        // local       
        // window.location.replace("https://localhost/proyectos/noticieroyaracuy/public/eventos/detalle/" + ID_Evento);
    }
}, false)

//************************************************************************************************