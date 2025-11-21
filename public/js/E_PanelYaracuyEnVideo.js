    // elimina un video de YaracuyEnVideo
    function EliminarYaracuyEnVideo(ID_YaracuyEnVideo, Ruta){
        // console.log("______ Desde EliminarYaracuyEnVideo() ______", ID_YaracuyEnVideo + '/' + Ruta)
        
        let ConfirmaEliminar = confirm("Desea eliminar el video");
        
        //Se confirma si se desea eliminar el video
        if(ConfirmaEliminar == true){              
                      
            // Quita el video de pantalla
            //Se detecta  el contenedor que contiene el video a eliminar
            let DivEliminar = document.getElementById(ID_YaracuyEnVideo)
            // console.log(DivEliminar)

            //Se detecta el elemento padre que contiene el elemento a eliminar
            let Padre = DivEliminar.parentElement
            // console.log(Padre)

            //Se elimina el elemento
            Padre.removeChild(DivEliminar)

            Llamar_EliminarYaracuyEnVideo(Ruta)
        } 
        else{
            return
        }
    }
    
//************************************************************************************************  