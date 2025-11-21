    // elimina una obra
    function EliminarObra(ID_Obra, Ruta){
        console.log("______Desde EliminarNoticia()______", ID_Obra)
        
        let ConfirmaEliminar = confirm("Desea eliminar la obra");
        
        //Se confirma si se desea eliminar la obra
        if(ConfirmaEliminar == true){                        
            // Quita la obra de pantalla
            //Se detecta el contenedor que contiene la obra a eliminar
            let DivEliminar = document.getElementById(ID_Obra)
            console.log('DivElementoEliminar = ', DivEliminar)

            //Se detecta el elemento padre que contiene el elemento a eliminar
            let Padre = DivEliminar.parentElement
            console.log('DivElementoPadre = ', Padre)

            //Se elimina el elemento
            Padre.removeChild(DivEliminar)

            Llamar_EliminarObra(Ruta)
        } 
        else{
            console.log('Nos fuimos')
            return
        }
    }
    
//************************************************************************************************  