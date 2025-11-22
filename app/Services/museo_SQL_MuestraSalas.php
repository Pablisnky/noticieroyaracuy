<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class museo_SQL_MuestraSalas
{
    
    // Define la clave del caché.
    const CACHE_KEY = 'mi_dato_complejo';

    // Define el tiempo de vida del caché en minutos (e.g., 60 minutos).
    const CACHE_MINUTES = 60;

    // Obtiene el resultado de la consulta compleja, usando caché.
    // Si no está en caché, ejecuta la consulta, la guarda y la devuelve.
    //  * @return mixed El resultado de la consulta.
    
    // Este metodo ejecuta una consulta a BD que antes se realizaba en MuseoController, pero se decidio hacerla usando memoria CACHE para no repetirla cada vez que se entraba en el metodo index de ese controlador
    public function getComplexData()
    {
        // Usa Cache::remember() para manejar la lógica de existencia y expiración.
        return Cache::remember(self::CACHE_KEY, self::CACHE_MINUTES, function () {
            
            // --- INICIO: LÓGICA DE NEGOCIO Y CONSULTA COMPLEJA ---
            Log::info('Ejecutando consulta SQL por primera vez o después de la expiración...');

            // El ID que queremos prioritario
            $idPrioritario = 5;

            // Se CONSULTA la muestra de cada una de las Salas para la ficha general, el Lobby siempre debe estar de primero si existen obras
            $result = DB::table('museo')

            ->selectRaw('imagenesmuseo.ID_Exposicion, imagenesmuseo.ID_Sala, fechaInicio, fechaCulmina, nombreExposicion, autorExposicion, count(imagenesmuseo.ID_Exposicion) as total_obras')
            ->join('imagenesmuseo', 'museo.ID_Exposicion', '=', 'imagenesmuseo.ID_Exposicion')

            // 1. ORDEN PRIMARIO (CASE): Pone el ID 5 al inicio
            ->orderByRaw("
                CASE
                    WHEN imagenesmuseo.ID_Sala = ? THEN 0  -- Asigna 0 SÓLO al ID 5
                    ELSE 1                                -- Asigna 1 al resto
                END ASC
            ", [$idPrioritario])

            // 2. ORDEN SECUNDARIO: Ordena el resto de los registros (los que tienen CASE = 1)
            ->orderBy('imagenesmuseo.ID_Sala', 'asc') 
            // Mantenemos el GROUP BY
            ->groupBy('ID_Exposicion', 'ID_Sala', 'fechaInicio', 'fechaCulmina', 'nombreExposicion', 'autorExposicion')  ->get();

            return $result;
        });
    }

    //  * Método para invalidar (borrar) el caché si el dato cambia.
    public function forgetComplexData()
    {
        Cache::forget(self::CACHE_KEY);
    }
}