<?php
namespace App\Traits;

trait Comprimir_Imagen{
        
    public function imagen_comprimir($Bandera, $Servidor, $Nombre_Imagen, $Tipo_Imagen, $Tamanio_Imagen, $Temporal_Imagen, $ID_Suscriptor = null, $NombreArtista = null, $ApellidoArtista = null, $ID_Sala = null, $ID_Subasta = null, $ID_Exposicion = null){
        // echo 'Bandera: ' . $Bandera . '<br>';
        // echo 'Servidor: ' . $Servidor. '<br>';
        // echo 'Nombre_Imagen: ' .  $Nombre_Imagen . '<br>';
        // echo 'Tipo_Imagen: ' .  $Tipo_Imagen . '<br>';
        // echo 'Tamanio_Imagen: ' .  $Tamanio_Imagen . '<br>';
        // echo 'Temporal_Imagen: ' .  $Temporal_Imagen . '<br>';
        // echo 'ID_Suscriptor: ' .  $ID_Suscriptor . '<br>';
        // echo 'NombreArtista: ' .  $NombreArtista . '<br>';
        // echo 'ApellidoArtista: ' .  $ApellidoArtista . '<br>';
        // echo 'ID_Sala: ' .  $ID_Sala . '<br>';
        // echo 'ID_Subasta: ' .  $ID_Subasta . '<br>';
        // echo '<br>';
        // exit;
        
        if($Bandera == 'ImagenPublicidad'){
            
            if($Servidor == 'Remoto'){
                // Usar en remoto
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/images/publicidad/';
            }
            else{
                // usar en local
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/publicidad/';
            }
        } 
        else if($Bandera == 'ImagenPerfilArtista'){
            
            if($Servidor == 'Remoto'){
                // Usar en remoto
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/images/galeria/'. $ID_Suscriptor . '_' . $NombreArtista . '_' . $ApellidoArtista. '/perfil/';
            }
            else{
                // usar en local
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/galeria/' . $ID_Suscriptor . '_' . $NombreArtista . '_' . $ApellidoArtista . '/perfil/';
            }
        }
        else if($Bandera == 'ImagenProducto'){ 
            
            if($Servidor == 'Remoto'){
                //Usar en remoto         
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/images/clasificados/'. session('id_comerciante') . '/productos/'; 
            }
            else{
                //usar en local        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/clasificados/'. session('id_comerciante') . '/productos/';            
            }
        }
        else if($Bandera == 'imagenAgenda'){
            
            if($Servidor == 'Remoto'){
                // Usar en remoto        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/images/agenda/';
            }
            else{
                //usar en local         
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/agenda/';             
            }
        } 
        else if($Bandera == 'ImagenCatalogo'){
            
            if($Servidor == 'Remoto'){
                //Usar en remoto        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/images/clasificados/' . session('id_comerciante') . '/';
            }
            else{
                //usar en local         
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/clasificados/' . session('id_comerciante') . '/';             
            }
        }
        else if($Bandera == 'imagenPortafolio'){
            
            if($Servidor == 'Remoto'){
                //Usar en remoto        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/images/galeria/' . $ID_Suscriptor . '_' . $NombreArtista . '_' . $ApellidoArtista . '/perfil/';
            }
            else{
                //usar en local         
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/galeria/' . $ID_Suscriptor . '_' . $NombreArtista . '_' . $ApellidoArtista . '/perfil/';
            }
        } 
        else if($Bandera == 'ImagenObraArtista'){
            
            if($Servidor == 'Remoto'){
                //Usar en remoto        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/images/galeria/' . $ID_Suscriptor . '_' . $NombreArtista . '_' . $ApellidoArtista . '/';
            }
            else{
                //usar en local         
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/galeria/' . $ID_Suscriptor . '_' . $NombreArtista . '_' . $ApellidoArtista . '/';
            }
        }
        else if($Bandera == 'imagenObra'){
            
            if($Servidor == 'Remoto'){
                //Usar en remoto        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/images/galeria/' . $ID_Suscriptor . '_' . $NombreArtista . '_' . $ApellidoArtista . '/';
            }
            else{
                //usar en local         
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/galeria/' . $ID_Suscriptor . '_' . $NombreArtista . '_' . $ApellidoArtista . '/';
            }
        } 
        else if($Bandera == 'ImagenDenuncia'){
            
            if($Servidor == 'Remoto'){
                //Usar en remoto        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/images/denuncias/';
            }
            else{
                //usar en local         
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/denuncias/';
            }
        } 
        else if($Bandera == 'ImagenEfemeride'){
            
            if($Servidor == 'Remoto'){
                //Usar en remoto        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/images/efemerides/';
            }
            else{
                //usar en local         
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/efemerides/';
            }
        }
        else if($Bandera == 'ImagenNoticia'){
            if($Servidor == 'Remoto'){
                // Usar en remoto        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/images/noticias/';    
            }
            else{
                // usar en local        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/noticias/';
            }
        }      
        else if($Bandera == 'ImagenMuseo'){
            if($Servidor == 'Remoto'){
                // Usar en remoto        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/images/centroArte/museo/sala_' . $ID_Sala . '/' . $ID_Exposicion . '/'; 
            }
            else{
                // usar en local        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/centroArte/museo/sala_' . $ID_Sala . '/' . $ID_Exposicion . '/';
            }
        }     
        else if($Bandera == 'ImagenExpresion'){
            if($Servidor == 'Remoto'){
                // Usar en remoto        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/images/centroArte/expresion/muestra_' . $ID_Sala . '/'; 
            }
            else{
                // usar en local        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/centroArte/expresion/muestra_' . $ID_Sala . '/';
            }
        } 
        else if($Bandera == 'ImagenSubasta'){
            if($Servidor == 'Remoto'){ // Usar en remoto                        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/images/centroArte/subasta/subasta_' . $ID_Subasta . '/'; 
            }
            else{ // usar en local                        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/centroArte/subasta/subasta_' . $ID_Subasta . '/';
            }
        } 
        else if($Bandera == 'ImagenPostulacion'){
            if($Servidor == 'Remoto'){
                // Usar en remoto        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/images/centroArte/subasta/postulacion/'; 
            }
            else{
                // usar en local        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/centroArte/subasta/postulacion/';
            }
        } 
        else if($Bandera == 'ImagenCapturePago'){
            
            if($Servidor == 'Remoto'){
                // Usar en remoto        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/images/clasificados/capture/';
            }
            else{
                // usar en local        
                $Patch = $_SERVER['DOCUMENT_ROOT'] . '/proyectos/noticieroyaracuy/public/images/clasificados/capture/';
            }
        }

        if(isset($Nombre_Imagen)){
            // echo $Patch . $Nombre_Imagen . '<br>';  

            //Parámetros optimización, resolución máxima permitida
            $max_ancho = 1280;
            $max_alto = 900;  
            
            if($Tipo_Imagen == 'image/png' || $Tipo_Imagen == 'image/jpeg' || $Tipo_Imagen == 'image/jpg' || $Tipo_Imagen == 'image/gif'){
                
                $medidasimagen= getimagesize($Temporal_Imagen);  
                // echo '<pre>';
                // print_r($medidasimagen);
                // echo '</pre>';

                // Si las imagenes tienen una resolución y un peso aceptable se suben tal cual
                if($medidasimagen[0] < 1280 && $Tamanio_Imagen < 300000){
                    
                    move_uploaded_file($Temporal_Imagen, $Patch . $Nombre_Imagen);	
                }
                else if($Tamanio_Imagen <= 6000000){
                    // echo 'entra en else' . '<br>';
                    //Redimensionar
                    $rtOriginal = $Temporal_Imagen;
                    // echo $rtOriginal . '<br>';

                    if($Tipo_Imagen == 'image/jpeg'){
                        $original = \imagecreatefromjpeg($rtOriginal);
                    }
                    // else if($Tipo_Imagen == 'image/jpg'){
                    //     $original = \imagecreatefromjpg($rtOriginal);
                    // }
                    else if($Tipo_Imagen =='image/png'){
                        $original = \imagecreatefrompng($rtOriginal);
                    }	
                    else if($Tipo_Imagen =='image/gif'){
                        $original = \imagecreatefromgif($rtOriginal);
                    }
                    // else if($Tipo_Imagen =='image/webp'){
                    //     $original = imagecreatefromwebp($rtOriginal);
                    // }	
        
                    list($ancho,$alto) = getimagesize($rtOriginal);
        
                    $x_ratio = $max_ancho / $ancho;
                    $y_ratio = $max_alto / $alto;
        
        
                    if( ($ancho <= $max_ancho) && ($alto <= $max_alto) ){
                        $ancho_final = $ancho;
                        $alto_final = $alto;
                    }
                    elseif (($x_ratio * $alto) < $max_alto){
                        $alto_final = ceil($x_ratio * $alto);
                        $ancho_final = $max_ancho;
                    }
                    else{
                        $ancho_final = ceil($y_ratio * $ancho);
                        $alto_final = $max_alto;
                    }
        
                    $lienzo = imagecreatetruecolor($ancho_final, $alto_final); 
        
                    imagecopyresampled($lienzo, $original, 0,0,0,0, $ancho_final, $alto_final, $ancho, $alto);
                        
                    if($Tipo_Imagen == 'image/png' ){
                        $calidad = 7;
                    }
                    else if($Tipo_Imagen == 'image/jpeg' || $Tipo_Imagen == 'image/jpg'){
                        $calidad = 70;
                    }
                    
                    // Se comprime la imagen segun su formato
                    if($Tipo_Imagen == 'image/jpeg'){
                        imagejpeg($lienzo, $Patch . $Nombre_Imagen, $calidad);
                    }
                    // else if($Tipo_Imagen == 'image/jpg'){
                    //     imagejpg($lienzo, $Patch . $Nombre_Imagen);
                    // }
                    else if($Tipo_Imagen == 'image/png'){
                        imagepng($lienzo, $Patch . $Nombre_Imagen, $calidad);
                    }
                    else if($Tipo_Imagen=='image/gif'){
                        imagegif($lienzo, $Patch . $Nombre_Imagen, $calidad);
                    }
                    // else if($Tipo_Imagen=='image/webp'){
                    //     imagewebp($lienzo, $Patch . $Nombre_Imagen);
                    // }
                    // echo 'fichero comprimido exitosamente';
                    // exit;
                }
                else{
                    echo 'La imagen debe tener un tamaña máximo de 6Mg';
                    exit;
                }
            }
            else{
                echo 'fichero no soportado, verifique que la imagen se .jpg .jpeg .gif .png';
                exit;
            } 
        }
    }
}