    // elimina una flayer de publicidad
    function EliminarPublicidad(ID_Anuncio, Ruta){
        // console.log("______ Desde EliminarPublicidad() ______", ID_Anuncio + '/' + Ruta)
        
        let ConfirmaEliminar = confirm("Desea eliminar la publicidad");
        
        //Se confirma si se desea eliminar la publicidad
        if(ConfirmaEliminar == true){              
                      
            // Quita la publicidad de pantalla
            //Se detecta  el contenedor que contiene la publicidad a eliminar
            let DivEliminar = document.getElementById(ID_Anuncio)
            // console.log(DivEliminar)

            //Se detecta el elemento padre que contiene el elemento a eliminar
            let Padre = DivEliminar.parentElement
            // console.log(Padre)

            //Se elimina el elemento
            Padre.removeChild(DivEliminar)

            Llamar_EliminarAnuncio(Ruta)
        } 
        else{
            return
        }
    }
    
//************************************************************************************************  