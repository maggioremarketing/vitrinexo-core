<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Pantalla de restaurantes en el admin: ficha, columnas y guardado.
 */
class VX_Admin_Restaurante
{
    public static function init(): void
    {
        add_filter( 'manage_vx_restaurante_posts_columns',       [ self::class, 'add_columns' ] );
        add_action( 'manage_vx_restaurante_posts_custom_column', [ self::class, 'render_column' ], 10, 2 );
        add_action( 'add_meta_boxes',           [ self::class, 'add_meta_boxes' ] );
        add_action( 'save_post_vx_restaurante', [ self::class, 'save' ] );
    }

    /** Campos de la ficha: clave => [ rótulo, tipo, ayuda ]. */
    private static function campos(): array
    {
        return [
            VX_Restaurante::ESTADO    => [ 'Conversación', 'estados', 'Los descartados dejan de aparecer al elegir restaurante para una mesa.' ],
            VX_Restaurante::MESAS     => [ 'Mesas que ofrece', 'number', 'Cuántas mesas te reservan para la cena. Deja 0 mientras no lo confirmen.' ],
            VX_Restaurante::CALCE     => [ 'Horario del miércoles', 'calces', 'Si alcanza para una cena que parte a las 20:00.' ],
            VX_Restaurante::CIERRE    => [ 'Cierra el miércoles a las', 'time', '' ],
            VX_Restaurante::CIUDAD    => [ 'Ciudad', 'text', 'Escríbela igual que en el evento: solo se ofrecen los restaurantes de la misma ciudad.' ],
            VX_Restaurante::DIRECCION => [ 'Cómo llegar', 'text', 'Es lo que lee cada miembro en el correo de su mesa.' ],
            VX_Restaurante::COCINA    => [ 'Cocina', 'text', '' ],
            VX_Restaurante::PRECIO    => [ 'Precio de los fondos', 'text', '' ],
            VX_Restaurante::TELEFONO  => [ 'Teléfono', 'text', '' ],
            VX_Restaurante::RESERVA   => [ 'Enlace de reserva', 'url', '' ],
            VX_Restaurante::SITIO     => [ 'Sitio web', 'url', '' ],
            VX_Restaurante::NOTAS     => [ 'Notas del equipo', 'textarea', 'Solo las ve el equipo.' ],
        ];
    }

    private static function lista( string $tipo ): ?array
    {
        if ( 'estados' === $tipo ) return VX_Restaurante::estados();
        if ( 'calces' === $tipo )  return VX_Restaurante::calces();
        return null;
    }

    // ── Columnas ─────────────────────────────────────────────────────────────

    public static function add_columns( array $columns ): array
    {
        unset( $columns['date'] );
        return array_merge( $columns, [
            'vx_cocina'  => 'Cocina',
            'vx_lugar'   => 'Cómo llegar',
            'vx_cierre'  => 'Horario del miércoles',
            'vx_estado'  => 'Conversación',
            'vx_mesas'   => 'Mesas que ofrece',
            'vx_reserva' => 'Reserva',
        ] );
    }

    public static function render_column( string $column, int $post_id ): void
    {
        $dato = fn( string $clave ) => (string) get_post_meta( $post_id, $clave, true );

        switch ( $column ) {
            case 'vx_cocina':
                echo esc_html( $dato( VX_Restaurante::COCINA ) );
                break;

            case 'vx_lugar':
                echo esc_html( $dato( VX_Restaurante::DIRECCION ) );
                break;

            case 'vx_cierre':
                $calce  = $dato( VX_Restaurante::CALCE );
                $color  = [ 'si' => '#7DBF9E', 'no' => '#AD4319' ][ $calce ] ?? '#5C5F6B';
                $cierre = $dato( VX_Restaurante::CIERRE );
                if ( $cierre ) echo esc_html( 'Hasta las ' . $cierre ) . '<br>';
                echo '<span style="color:' . esc_attr( $color ) . ';font-weight:600">'
                    . esc_html( VX_Restaurante::calces()[ $calce ] ?? '' ) . '</span>';
                break;

            case 'vx_estado':
                echo esc_html( VX_Restaurante::estados()[ $dato( VX_Restaurante::ESTADO ) ] ?? 'Sin contactar' );
                break;

            case 'vx_mesas':
                echo esc_html( $dato( VX_Restaurante::MESAS ) ?: '-' );
                break;

            case 'vx_reserva':
                $tel = $dato( VX_Restaurante::TELEFONO );
                $url = $dato( VX_Restaurante::RESERVA );
                if ( $url ) echo '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">Reservar</a><br>';
                echo esc_html( $tel ?: ( $url ? '' : '-' ) );
                break;
        }
    }

    // ── Ficha ────────────────────────────────────────────────────────────────

    public static function add_meta_boxes(): void
    {
        add_meta_box( 'vx_restaurante_ficha', 'Ficha del restaurante', [ self::class, 'render' ], 'vx_restaurante', 'normal', 'high' );
    }

    public static function render( WP_Post $post ): void
    {
        wp_nonce_field( 'vx_restaurante_' . $post->ID, 'vx_restaurante_nonce' );
        echo '<table class="form-table"><tbody>';

        foreach ( self::campos() as $clave => [ $rotulo, $tipo, $ayuda ] ) {
            $valor = (string) get_post_meta( $post->ID, $clave, true );
            $attrs = 'id="' . esc_attr( $clave ) . '" name="' . esc_attr( $clave ) . '"';
            $lista = self::lista( $tipo );

            echo '<tr><th><label for="' . esc_attr( $clave ) . '">' . esc_html( $rotulo ) . '</label></th><td>';

            if ( $lista ) {
                // Una ficha nueva parte por confirmar, no como si ya alcanzara el tiempo.
                if ( ! isset( $lista[ $valor ] ) ) $valor = 'calces' === $tipo ? 'confirmar' : 'sin_contactar';
                echo '<select ' . $attrs . '>';
                foreach ( $lista as $opcion => $texto ) {
                    echo '<option value="' . esc_attr( $opcion ) . '"' . selected( $valor, $opcion, false ) . '>' . esc_html( $texto ) . '</option>';
                }
                echo '</select>';
            } elseif ( 'textarea' === $tipo ) {
                echo '<textarea ' . $attrs . ' rows="4" class="large-text">' . esc_textarea( $valor ) . '</textarea>';
            } else {
                echo '<input type="' . esc_attr( $tipo ) . '" ' . $attrs . ' value="' . esc_attr( $valor ) . '" class="regular-text"'
                    . ( 'number' === $tipo ? ' min="0" step="1"' : '' ) . '>';
            }

            if ( $ayuda ) echo '<p class="description">' . esc_html( $ayuda ) . '</p>';
            echo '</td></tr>';
        }

        echo '</tbody></table>';
    }

    public static function save( int $post_id ): void
    {
        if ( ! isset( $_POST['vx_restaurante_nonce'] ) ) return;
        if ( ! wp_verify_nonce( $_POST['vx_restaurante_nonce'], 'vx_restaurante_' . $post_id ) ) return;
        if ( ! current_user_can( 'edit_post', $post_id ) ) return;

        foreach ( self::campos() as $clave => [ , $tipo ] ) {
            if ( ! isset( $_POST[ $clave ] ) ) continue;
            $crudo = wp_unslash( $_POST[ $clave ] );
            $lista = self::lista( $tipo );

            if ( $lista ) {
                if ( ! isset( $lista[ $crudo ] ) ) continue;
                $limpio = $crudo;
            } else {
                $limpio = match ( $tipo ) {
                    'number'   => absint( $crudo ),
                    'url'      => esc_url_raw( $crudo ),
                    'textarea' => sanitize_textarea_field( $crudo ),
                    default    => sanitize_text_field( $crudo ),
                };
            }

            update_post_meta( $post_id, $clave, wp_slash( $limpio ) );
        }
    }
}
