    // elimina una noticia
    function EliminarObra(ID_Obra, Ruta){
        // console.log("______Desde EliminarNoticia()______", ID_Obra)
        
        let ConfirmaEliminar = confirm("Desea eliminar la noticia");
        
        //Se confirma si se desea eliminar la noticia
        if(ConfirmaEliminar == true){                        
            // Quita la noticia de pantalla
            //Se detecta el contenedor que contiene la noticia a eliminar
            let DivEliminar = document.getElementById(ID_Obra)
            // console.log(DivEliminar)

            //Se detecta el elemento padre que contiene el elemento a eliminar
            let Padre = DivEliminar.parentElement
            // console.log(Padre)

            //Se elimina el elemento
            Padre.removeChild(DivEliminar)

            Llamar_EliminarObra(Ruta)
        } 
        else{
            return
        }
    }
    
//************************************************************************************************  