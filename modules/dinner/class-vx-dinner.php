<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Modelo del CPT vx_dinner (evento 4Dinner).
 */
class VX_Dinner
{
    /** Cada mesa lleva cuatro personas como máximo. Una cena suma mesas, no sillas. */
    const PERSONAS_POR_MESA = 4;

    private WP_Post $post;

    private function __construct( WP_Post $post )
    {
        $this->post = $post;
    }

    public static function get( int $post_id ): ?self
    {
        $post = get_post( $post_id );
        if ( ! $post || 'vx_dinner' !== $post->post_type ) {
            return null;
        }
        return new self( $post );
    }

    /**
     * La hora de ahora en la misma escala que las fechas de una cena.
     *
     * Una cena a las 20:00 se guarda como 20:00 sin zona: es la hora que el
     * equipo escribió y la que se imprime. Compararla con time(), que va en
     * UTC, la corría tres o cuatro horas en Chile: las inscripciones cerraban
     * antes de lo que decía la pantalla.
     */
    public static function ahora(): int
    {
        return (int) current_time( 'timestamp' );
    }

    /** Cuántas mesas hacen falta para sentar a tantas personas. */
    public static function mesas_para( int $personas ): int
    {
        return (int) ceil( max( 0, $personas ) / self::PERSONAS_POR_MESA );
    }

    /** «6 asistentes · 2 mesas, faltan 2 personas para completarlas». Para el equipo. */
    public static function resumen_mesas( int $personas ): string
    {
        $texto = $personas . ' asistente' . ( 1 !== $personas ? 's' : '' );
        if ( $personas < 1 ) return $texto;

        $mesas  = self::mesas_para( $personas );
        $faltan = $mesas * self::PERSONAS_POR_MESA - $personas;
        $texto .= ' · ' . $mesas . ' mesa' . ( 1 !== $mesas ? 's' : '' );

        if ( 0 === $faltan ) return $texto . ( 1 !== $mesas ? ' completas' : ' completa' );
        return $texto . ', falta' . ( 1 !== $faltan ? 'n' : '' ) . ' ' . $faltan . ' persona' . ( 1 !== $faltan ? 's' : '' )
            . ' para completarla' . ( 1 !== $mesas ? 's' : '' );
    }

    /**
     * Devuelve eventos futuros con estado 'abierto'.
     *
     * @return VX_Dinner[]
     */
    public static function get_upcoming(): array
    {
        $posts = get_posts( [
            'post_type'      => 'vx_dinner',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'meta_query'     => [
                'relation' => 'AND',
                [ 'key' => VX_Dinner_Meta::ESTADO, 'value' => [ 'abierto', 'confirmado' ], 'compare' => 'IN' ],
                [ 'key' => VX_Dinner_Meta::FECHA,  'value' => self::ahora(), 'compare' => '>=', 'type' => 'NUMERIC' ],
            ],
            'meta_key'       => VX_Dinner_Meta::FECHA,
            'orderby'        => 'meta_value_num',
            'order'          => 'ASC',
        ] );

        return array_filter( array_map( fn( $p ) => self::get( $p->ID ), $posts ) );
    }

    /**
     * Devuelve eventos realizados.
     *
     * @return VX_Dinner[]
     */
    public static function get_past(): array
    {
        $posts = get_posts( [
            'post_type'      => 'vx_dinner',
            'post_status'    => 'publish',
            'posts_per_page' => 10,
            'meta_query'     => [
                [ 'key' => VX_Dinner_Meta::ESTADO, 'value' => 'realizado' ],
            ],
            'meta_key'       => VX_Dinner_Meta::FECHA,
            'orderby'        => 'meta_value_num',
            'order'          => 'DESC',
        ] );

        return array_filter( array_map( fn( $p ) => self::get( $p->ID ), $posts ) );
    }

    // ── Getters ──────────────────────────────────────────────────

    public function get_id(): int { return $this->post->ID; }
    public function get_title(): string { return $this->post->post_title; }

    public function get_ciudad(): string
    {
        return (string) get_post_meta( $this->post->ID, VX_Dinner_Meta::CIUDAD, true );
    }

    public function get_pais(): string
    {
        return (string) get_post_meta( $this->post->ID, VX_Dinner_Meta::PAIS, true );
    }

    public function get_fecha(): int
    {
        return (int) get_post_meta( $this->post->ID, VX_Dinner_Meta::FECHA, true );
    }

    public function get_restaurante(): string
    {
        return (string) get_post_meta( $this->post->ID, VX_Dinner_Meta::RESTAURANTE, true );
    }

    public function get_direccion(): string
    {
        return (string) get_post_meta( $this->post->ID, VX_Dinner_Meta::DIRECCION, true );
    }

    public function get_estado(): string
    {
        return (string) get_post_meta( $this->post->ID, VX_Dinner_Meta::ESTADO, true );
    }

    public function get_asignados(): array
    {
        $arr = get_post_meta( $this->post->ID, VX_Dinner_Meta::ASIGNADOS, true );
        return is_array( $arr ) ? array_map( 'intval', $arr ) : [];
    }

    public function get_interesados(): array
    {
        $arr = get_post_meta( $this->post->ID, VX_Dinner_Meta::INTERESADOS, true );
        return is_array( $arr ) ? array_map( 'intval', $arr ) : [];
    }

    public function get_assigned_users(): array
    {
        return array_filter( array_map( [ 'VX_User', 'get' ], $this->get_asignados() ) );
    }

    public function get_interested_users(): array
    {
        return array_filter( array_map( [ 'VX_User', 'get' ], $this->get_interesados() ) );
    }

    /**
     * La cena no tiene tope de personas: se abre otra mesa. El tope es de cada
     * mesa, y lo hace cumplir set_mesas().
     */
    public function has_space(): bool
    {
        return true;
    }

    /**
     * La cena está confirmada cuando se llena la primera mesa.
     */
    public function is_confirmed(): bool
    {
        return count( $this->get_asignados() ) >= self::PERSONAS_POR_MESA;
    }

    public function is_user_interested( int $user_id ): bool
    {
        return in_array( $user_id, $this->get_interesados(), true );
    }

    public function is_user_assigned( int $user_id ): bool
    {
        return in_array( $user_id, $this->get_asignados(), true );
    }

    // ── Setters ──────────────────────────────────────────────────

    public function add_interest( int $user_id ): void
    {
        $interesados = $this->get_interesados();
        if ( in_array( $user_id, $interesados, true ) ) return;

        $interesados[] = $user_id;
        update_post_meta( $this->post->ID, VX_Dinner_Meta::INTERESADOS, $interesados );

        // También actualizar user meta
        $user_dinners = (array) get_user_meta( $user_id, VX_User_Meta::DINNERS_INTERESADO, true );
        if ( ! in_array( $this->post->ID, $user_dinners, true ) ) {
            $user_dinners[] = $this->post->ID;
            update_user_meta( $user_id, VX_User_Meta::DINNERS_INTERESADO, $user_dinners );
        }
    }

    public function remove_interest( int $user_id ): void
    {
        $interesados = array_diff( $this->get_interesados(), [ $user_id ] );
        update_post_meta( $this->post->ID, VX_Dinner_Meta::INTERESADOS, array_values( $interesados ) );

        $user_dinners = array_diff( (array) get_user_meta( $user_id, VX_User_Meta::DINNERS_INTERESADO, true ), [ $this->post->ID ] );
        update_user_meta( $user_id, VX_User_Meta::DINNERS_INTERESADO, array_values( $user_dinners ) );
    }

    public function set_estado( string $estado ): void
    {
        update_post_meta( $this->post->ID, VX_Dinner_Meta::ESTADO, $estado );
    }

    // ── Deadline ─────────────────────────────────────────────────────────────

    /** Timestamp Unix del cierre de inscripciones (0 = sin límite). */
    public function get_deadline(): int
    {
        return (int) get_post_meta( $this->post->ID, VX_Dinner_Meta::DEADLINE, true );
    }

    /** True si el deadline ya pasó (hay uno configurado y es anterior a now). */
    public function is_deadline_passed(): bool
    {
        $dl = $this->get_deadline();
        return $dl > 0 && $dl < self::ahora();
    }

    /** True si las inscripciones están abiertas (estado abierto/confirmado y deadline no pasado). */
    public function is_open_for_registration(): bool
    {
        return in_array( $this->get_estado(), [ 'abierto', 'confirmado' ], true )
            && ! $this->is_deadline_passed();
    }

    /**
     * Hasta cuándo se puede avisar que no se va: el viernes anterior a la cena,
     * a las 17:30. Deja el lunes para cerrar los restaurantes con las mesas ya
     * definidas. Va vacío si ese viernes ya pasó, para no pedir algo imposible.
     */
    public function get_plazo_cancelacion(): string
    {
        $fecha = $this->get_fecha();
        if ( ! $fecha ) return '';

        // Del día de la cena hacia atrás hasta el viernes (N=5); un viernes salta al anterior.
        $dias    = ( (int) date_i18n( 'N', $fecha ) + 2 ) % 7 ?: 7;
        $viernes = strtotime( "-$dias days", $fecha );
        $limite  = strtotime( date( 'Y-m-d', $viernes ) . ' 17:30:00' );
        if ( current_time( 'timestamp' ) > $limite ) return '';

        return date_i18n( 'l j \d\e F', $viernes ) . ' a las 17:30';
    }

    /**
     * Pistas de quienes comparten la mesa: el rubro de cada uno, sin nombres.
     *
     * @return string[]
     */
    public function get_pistas_mesa( int $user_id ): array
    {
        $pistas = [];
        foreach ( (array) ( $this->get_user_mesa( $user_id )['asignados'] ?? [] ) as $uid ) {
            if ( (int) $uid === $user_id ) continue;
            $user  = VX_User::get( (int) $uid );
            $rubro = $user ? trim( $user->get_industria() ) : '';
            if ( '' === $rubro || 'otro' === mb_strtolower( $rubro ) ) continue;
            $pistas[] = $rubro;
        }
        return array_values( array_unique( $pistas ) );
    }

    // ── Mesas ─────────────────────────────────────────────────────────────────

    /**
     * Devuelve la estructura de mesas.
     *
     * @return array[]  Array de mesas: [['nombre'=>'Mesa 1','restaurante_id'=>0,'asignados'=>[uid,...]], ...]
     */
    public function get_mesas(): array
    {
        $raw = get_post_meta( $this->post->ID, VX_Dinner_Meta::MESAS, true );
        if ( ! $raw ) return [];
        $decoded = json_decode( $raw, true );
        return is_array( $decoded ) ? $decoded : [];
    }

    /**
     * Aplica las dos reglas de las mesas: cuatro personas como máximo en cada
     * una, y nadie sentado en dos. Quien no cabe queda sin mesa; no se borra de
     * la cena ni se le busca otro puesto sin que el equipo lo decida.
     *
     * @return array{mesas: array[], fuera: int[]}
     */
    public static function acomodar_mesas( array $mesas ): array
    {
        $sentados = [];
        $fuera    = [];

        foreach ( $mesas as $i => $mesa ) {
            $en_esta = [];
            foreach ( array_map( 'intval', (array) ( $mesa['asignados'] ?? [] ) ) as $uid ) {
                if ( $uid < 1 || isset( $sentados[ $uid ] ) ) continue;
                if ( count( $en_esta ) >= self::PERSONAS_POR_MESA ) {
                    $fuera[ $uid ] = $uid;
                    continue;
                }
                $sentados[ $uid ] = true;
                $en_esta[]        = $uid;
            }
            $mesas[ $i ]['asignados'] = $en_esta;
        }

        return [ 'mesas' => array_values( $mesas ), 'fuera' => array_values( array_diff( $fuera, array_keys( $sentados ) ) ) ];
    }

    /**
     * Persiste la estructura de mesas. Devuelve a quienes no cupieron.
     *
     * El wp_slash no es adorno: update_post_meta le quita una capa de barras a
     * lo que recibe, y el JSON escribe «Jardín» como «Jard\u00edn». Sin él, la
     * mesa volvía de la base de datos llamándose «Jardu00edn».
     */
    public function set_mesas( array $mesas ): array
    {
        $orden = self::acomodar_mesas( $mesas );
        update_post_meta( $this->post->ID, VX_Dinner_Meta::MESAS, wp_slash( wp_json_encode( $orden['mesas'] ) ) );
        return $orden['fuera'];
    }

    /** Libera el puesto de alguien que ya no va, para que la mesa lo recupere. */
    public function quitar_de_mesas( int $user_id ): void
    {
        $mesas = $this->get_mesas();
        if ( ! $mesas ) return;

        foreach ( $mesas as $i => $mesa ) {
            $mesas[ $i ]['asignados'] = array_values( array_diff( array_map( 'intval', (array) ( $mesa['asignados'] ?? [] ) ), [ $user_id ] ) );
        }
        $this->set_mesas( $mesas );
    }

    /**
     * Dónde come un usuario: el restaurante de su mesa y, si la mesa todavía no
     * tiene uno, el del evento.
     *
     * @return array{restaurante: string, direccion: string}
     */
    public function get_lugar_usuario( int $user_id ): array
    {
        $mesa  = $this->get_user_mesa( $user_id );
        $lugar = VX_Restaurante::get_lugar( (int) ( $mesa['restaurante_id'] ?? 0 ) );

        return $lugar ?? [
            'restaurante' => $this->get_restaurante(),
            'direccion'   => $this->get_direccion(),
        ];
    }

    /**
     * Devuelve la mesa de un usuario (si está asignado a alguna).
     * Retorna el índice (0-based) de la mesa, o null si no está en ninguna.
     *
     * @param int $user_id
     * @return int|null  Índice de mesa (0-based), o null.
     */
    public function get_user_mesa_index( int $user_id ): ?int
    {
        foreach ( $this->get_mesas() as $idx => $mesa ) {
            if ( in_array( $user_id, (array) ( $mesa['asignados'] ?? [] ), true ) ) {
                return $idx;
            }
        }
        return null;
    }

    /**
     * Devuelve el array de la mesa de un usuario, o null.
     *
     * @param int $user_id
     * @return array|null
     */
    public function get_user_mesa( int $user_id ): ?array
    {
        $mesas = $this->get_mesas();
        foreach ( $mesas as $mesa ) {
            if ( in_array( $user_id, (array) ( $mesa['asignados'] ?? [] ), true ) ) {
                return $mesa;
            }
        }
        return null;
    }
}
