<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Constantes de meta keys del CPT vx_dinner.
 */
class VX_Dinner_Meta
{
    const CIUDAD        = 'vx_dinner_ciudad';
    const PAIS          = 'vx_dinner_pais';
    const FECHA         = 'vx_dinner_fecha';
    const RESTAURANTE   = 'vx_dinner_restaurante';
    const DIRECCION     = 'vx_dinner_direccion';
    const CUPOS_TOTAL   = 'vx_dinner_cupos_total';
    const ESTADO        = 'vx_dinner_estado';
    const ASIGNADOS     = 'vx_dinner_asignados';
    const INTERESADOS   = 'vx_dinner_interesados';
    const NOTAS_ADMIN   = 'vx_dinner_notas_admin';

    // Nuevos campos
    const DEADLINE      = 'vx_dinner_deadline'; // Unix timestamp — cierre de inscripciones
    const MESAS         = 'vx_dinner_mesas';    // JSON: [{"nombre":"Mesa 1","restaurante_id":0,"asignados":[uid,...]}]
}
