<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Restaurante donde se puede sentar una mesa (CPT vx_restaurante).
 *
 * Cada mesa guarda el id de su restaurante, así que un mismo evento puede
 * repartirse en varios lugares. Ver VX_Dinner::get_lugar_usuario().
 */
class VX_Restaurante
{
    const SLUG      = 'vx_rest_slug';      // Identificador de la carga inicial
    const CIUDAD    = 'vx_rest_ciudad';
    const DIRECCION = 'vx_rest_direccion'; // Lo que lee el miembro en su correo
    const COCINA    = 'vx_rest_cocina';
    const CIERRE    = 'vx_rest_cierre';    // Hora de cierre del miércoles, HH:MM
    const CALCE     = 'vx_rest_calce';     // Clave de calces()
    const ESTADO    = 'vx_rest_estado';    // Clave de estados()
    const MESAS     = 'vx_rest_mesas';     // Mesas que el restaurante ofreció (0 = sin dato)
    const PRECIO    = 'vx_rest_precio';
    const TELEFONO  = 'vx_rest_telefono';
    const RESERVA   = 'vx_rest_reserva';
    const SITIO     = 'vx_rest_sitio';
    const NOTAS     = 'vx_rest_notas';

    /** Si el horario del miércoles alcanza para una cena que parte a las 20:00. */
    public static function calces(): array
    {
        return [
            'si'        => 'Alcanza el tiempo',
            'justo'     => 'Justo, cierra a las 22:00',
            'confirmar' => 'Por confirmar',
            'no'        => 'No sirve para las 20:00',
        ];
    }

    /** En qué va la conversación con el restaurante. */
    public static function estados(): array
    {
        return [
            'sin_contactar' => 'Sin contactar',
            'conversando'   => 'En conversación',
            'confirmado'    => 'Confirmado',
            'descartado'    => 'Descartado',
        ];
    }

    /**
     * Lo que necesita el miembro para llegar, o null si el restaurante no
     * existe o está en la papelera.
     *
     * @return array{restaurante: string, direccion: string}|null
     */
    public static function get_lugar( int $id ): ?array
    {
        $post = $id ? get_post( $id ) : null;
        if ( ! $post || 'vx_restaurante' !== $post->post_type || 'publish' !== $post->post_status ) {
            return null;
        }
        return [
            'restaurante' => $post->post_title,
            'direccion'   => (string) get_post_meta( $id, self::DIRECCION, true ),
        ];
    }

    /**
     * Restaurantes que se pueden elegir para una mesa, agrupados por calce.
     *
     * Quedan fuera los descartados, los que no sirven para las 20:00 y los de
     * otra ciudad, salvo los que ya están puestos en una mesa: esconder uno
     * elegido lo borraría en silencio al guardar.
     *
     * Si la ciudad del evento no calza con ninguno (se puede escribir a mano,
     * «Las Condes» en vez de «Santiago»), se muestran todos: una lista vacía
     * se leería como que no hay restaurantes cargados.
     *
     * @param string $ciudad     Ciudad del evento ('' = todas).
     * @param int[]  $en_uso     Ids ya asignados a una mesa del evento.
     * @return array<string, array<int, string>>  Rótulo del grupo => [ id => etiqueta ].
     */
    public static function opciones( string $ciudad, array $en_uso = [] ): array
    {
        $grupos   = array_fill_keys( self::calces(), [] );
        $elegible = false;

        foreach ( get_posts( [
            'post_type'      => 'vx_restaurante',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => 'title',
            'order'          => 'ASC',
        ] ) as $post ) {
            $dato  = fn( string $clave ) => (string) get_post_meta( $post->ID, $clave, true );
            $calce = isset( self::calces()[ $dato( self::CALCE ) ] ) ? $dato( self::CALCE ) : 'confirmar';

            if ( ! in_array( $post->ID, $en_uso, true ) ) {
                if ( 'no' === $calce || 'descartado' === $dato( self::ESTADO ) ) continue;
                if ( '' !== $ciudad && $dato( self::CIUDAD ) !== $ciudad ) continue;
                $elegible = true;
            }

            $mesas    = (int) $dato( self::MESAS );
            $detalles = array_filter( [
                $dato( self::COCINA ),
                $dato( self::CIERRE ) ? 'cierra ' . $dato( self::CIERRE ) : '',
                'confirmado' === $dato( self::ESTADO ) ? 'confirmado' : '',
                $mesas ? 'ofrece ' . $mesas . ( 1 === $mesas ? ' mesa' : ' mesas' ) : '',
            ] );

            $grupos[ self::calces()[ $calce ] ][ $post->ID ] = $post->post_title
                . ( $detalles ? ' (' . implode( ', ', $detalles ) . ')' : '' );
        }

        if ( ! $elegible && '' !== $ciudad ) return self::opciones( '', $en_uso );

        return array_filter( $grupos );
    }
}
