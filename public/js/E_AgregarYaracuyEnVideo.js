    function validarAgregarYaracuyEnVideo(){
        document.getElementById("Boton_Agregar").value = "Procesando..."
        document.getElementById("Boton_Agregar").disabled = "disabled"
        document.getElementById("Boton_Agregar").style.backgroundColor = "var(--OficialClaro)"
        document.getElementById("Boton_Agregar").style.color = "var(--OficialOscuro)"
        document.getElementById("Boton_Agregar").style.cursor = "wait"
        document.getElementById("Boton_Agregar").classList.add('borde_1')

        let Descripcion = document.getElementById('Descripcion').value 
                           
       if(Descripcion =="" || Descripcion.indexOf(" ") == 0 || Descripcion.length > 150){
            alert ("La Descripcion del video es requerida");
            document.getElementById("Descripcion").value = "";
            document.getElementById("Descripcion").focus();
            // document.getElementById("Descripcion").style.backgroundColor = "var(--Fallos)"
            document.getElementById("Boton_Agregar").value = "Agregar video"
            document.getElementById("Boton_Agregar").disabled = false
            document.getElementById("Boton_Agregar").style.backgroundColor = "var(--OficialOscuro)"
            document.getElementById("Boton_Agregar").style.color = "var(--OficialClaro)"
            document.getElementById("Boton_Agregar").classList.remove('borde_1')
            document.getElementById("Boton_Agregar").style.cursor = "pointer"
            return false;
        }
        //Si se superan todas las validaciones la función devuelve verdadero
        return true
    }