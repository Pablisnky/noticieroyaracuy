<?php 
namespace App\Traits;

use App\Models\Administrador_M;

trait ContactoMovil
{
   public function cellphone(){        
       //Se consultan telefono del full stack developer de la aplicación
       $Contacto = Administrador_M::
           select('ID_Administrador','telefonoAdmin')     
           ->first();
           return $Contacto;
    }
}