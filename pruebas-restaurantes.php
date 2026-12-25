<?php
/**
 * Que cada comensal reciba el restaurante de su mesa y no el de otra.
 *
 * Es el dato que manda a una persona a un lugar físico a una hora: si se
 * cruza, alguien llega a cenar donde nadie lo espera. Se mide el modelo contra
 * un WordPress de mentira que se comporta como el de verdad en lo que importa,
 * que es quitar una capa de barras al guardar un meta.
 *
 * Correr:  php pruebas-restaurantes.php
 */

define( 'ABSPATH', __DIR__ . '/' );

class WP_Post {
    public function __construct( public int $ID, public string $post_type, public string $post_title, public string $post_status = 'publish' ) {}
}

$POSTS = []; $METAS = []; $OPCIONES = []; $GANCHOS = [];

function get_post( $id ) { global $POSTS; return $POSTS[ $id ] ?? null; }
function get_post_meta( $id, $k, $s = false ) { global $METAS; return $METAS[ $id ][ $k ] ?? ''; }
function wp_unslash( $v ) { return is_string( $v ) ? stripslashes( $v ) : $v; }
function wp_slash( $v )   { return is_string( $v ) ? addslashes( $v ) : $v; }
function update_post_meta( $id, $k, $v ) { global $METAS; $METAS[ $id ][ $k ] = wp_unslash( $v ); }
function wp_json_encode( $v ) { return json_encode( $v ); }
function get_option( $k ) { global $OPCIONES; return $OPCIONES[ $k ] ?? false; }
function add_option( $k, $v ) { global $OPCIONES; if ( isset( $OPCIONES[ $k ] ) ) return false; $OPCIONES[ $k ] = $v; return true; }
function update_option( $k, $v ) { global $OPCIONES; $OPCIONES[ $k ] = $v; }
function post_type_exists() { return true; }
function current_time( $t ) { return 'timestamp' === $t ? strtotime( '2026-12-25 14:00:00' ) : '2026-12-25 14:00:00'; }
function is_wp_error() { return false; }
function add_action( $g, $f ) { global $GANCHOS; $GANCHOS[] = $f; }
function wp_insert_post( $d ) {
    global $POSTS;
    $id = 100 + count( $POSTS );
    $POSTS[ $id ] = new WP_Post( $id, $d['post_type'], wp_unslash( $d['post_title'] ), $d['post_status'] );
    foreach ( $d['meta_input'] as $k => $v ) update_post_meta( $id, $k, $v );
    return $id;
}
function get_posts( $q ) {
    global $POSTS, $METAS;
    $r = array_filter( $POSTS, fn( $p ) => $p->post_type === $q['post_type']
        && ( 'any' === ( $q['post_status'] ?? 'publish' ) || $p->post_status === $q['post_status'] )
        && ( ! isset( $q['meta_key'] ) || ( $METAS[ $p->ID ][ $q['meta_key'] ] ?? null ) === $q['meta_value'] ) );
    return array_values( 'ids' === ( $q['fields'] ?? '' ) ? array_map( fn( $p ) => $p->ID, $r ) : $r );
}

require_once __DIR__ . '/modules/dinner/class-vx-dinner-meta.php';
require_once __DIR__ . '/modules/dinner/class-vx-restaurante.php';
require_once __DIR__ . '/modules/dinner/class-vx-dinner.php';
require_once __DIR__ . '/migraciones/2026-12-25-restaurantes-parque-arauco.php';

$fallos = []; $reglas = 0;
$regla  = function ( string $que, bool $ok ) use ( &$fallos, &$reglas ) { $reglas++; if ( ! $ok ) $fallos[] = $que; };

// ── La carga ─────────────────────────────────────────────────────────────────
$lista = vx_restaurantes_parque_arauco();
$carga = $GANCHOS[0];
$carga();
$cargados = count( $POSTS );
$regla( 'la carga crea un restaurante por ficha', $cargados === count( $lista ) );
$carga();
$regla( 'la carga no se repite', $cargados === count( $POSTS ) );
unset( $OPCIONES[ VX_MIG_RESTAURANTES_PA ] );
$carga();
$regla( 'aunque se pierda la opción, no duplica lo que ya existe', $cargados === count( $POSTS ) );
foreach ( $lista as $slug => $f ) {
    $regla( "$slug tiene un calce conocido", isset( VX_Restaurante::calces()[ $f['calce'] ] ) );
    $cierre = $f['cierre'] ?? '';
    $temprano = $cierre && $cierre >= '12:00' && $cierre < '22:00';
    $regla( "$slug cierra a las $cierre y dice que alcanza", ! ( $temprano && in_array( $f['calce'], [ 'si', 'justo' ], true ) ) );
    $regla( "$slug cierra a las 22:00 y no lo avisa", '22:00' !== $cierre || 'si' !== $f['calce'] );
}

$id = fn( string $slug ) => get_posts( [ 'post_type' => 'vx_restaurante', 'meta_key' => VX_Restaurante::SLUG, 'meta_value' => $slug, 'fields' => 'ids', 'post_status' => 'any' ] )[0];
$neli = $id( 'neli' ); $margo = $id( 'margo' );

// ── Cada uno a su mesa ───────────────────────────────────────────────────────
$POSTS[1] = new WP_Post( 1, 'vx_dinner', 'Cena de prueba' );
$cena = VX_Dinner::get( 1 );
$cena->set_mesas( [
    [ 'nombre' => 'Mesa "Jardín"', 'restaurante_id' => $neli,  'asignados' => [ 11, 12 ] ],
    [ 'nombre' => 'Mesa 2',        'restaurante_id' => $margo, 'asignados' => [ 21 ] ],
    [ 'nombre' => 'Mesa 3',        'asignados' => [ 31 ] ],
] );
$regla( 'el nombre de la mesa vuelve con sus tildes y comillas', 'Mesa "Jardín"' === $cena->get_mesas()[0]['nombre'] );
$regla( 'la mesa 1 come en su restaurante', 'Nelí' === $cena->get_lugar_usuario( 12 )['restaurante'] );
$regla( 'la mesa 2 come en el suyo', 'Margó' === $cena->get_lugar_usuario( 21 )['restaurante'] );
$regla( 'cada restaurante trae cómo llegar', str_contains( $cena->get_lugar_usuario( 12 )['direccion'], 'piso 1' ) );
$regla( 'sin restaurante en la mesa ni en el evento, queda vacío', '' === $cena->get_lugar_usuario( 31 )['restaurante'] );
update_post_meta( 1, VX_Dinner_Meta::RESTAURANTE, 'Casa Lastarria' );
$regla( 'una mesa guardada antes de este cambio usa el del evento', 'Casa Lastarria' === $cena->get_lugar_usuario( 31 )['restaurante'] );
$regla( 'quien no tiene mesa ve el del evento', 'Casa Lastarria' === $cena->get_lugar_usuario( 99 )['restaurante'] );
$POSTS[ $margo ]->post_status = 'trash';
$regla( 'un restaurante en la papelera no manda a nadie', 'Casa Lastarria' === $cena->get_lugar_usuario( 21 )['restaurante'] );
$POSTS[ $margo ]->post_status = 'publish';

// ── Lo que se puede elegir ───────────────────────────────────────────────────
$ids = function ( array $grupos ) { $r = []; foreach ( $grupos as $g ) $r = array_merge( $r, array_keys( $g ) ); return $r; };
$chalaca = $id( 'barra-chalaca' );
$regla( 'los que cierran temprano no se ofrecen', ! in_array( $chalaca, $ids( VX_Restaurante::opciones( 'Santiago' ) ), true ) );
$regla( 'pero si ya está puesto en una mesa, no desaparece', in_array( $chalaca, $ids( VX_Restaurante::opciones( 'Santiago', [ $chalaca ] ) ), true ) );
update_post_meta( $neli, VX_Restaurante::ESTADO, 'descartado' );
$regla( 'los descartados no se ofrecen', ! in_array( $neli, $ids( VX_Restaurante::opciones( 'Santiago' ) ), true ) );
$regla( 'una ciudad escrita distinto no deja la lista vacía', count( $ids( VX_Restaurante::opciones( 'Las Condes' ) ) ) > 10 );

if ( $fallos ) {
    echo "  x restaurantes\n";
    foreach ( $fallos as $f ) echo "      $f\n";
    exit( 1 );
}
echo "  ok restaurantes ($reglas reglas, " . count( $lista ) . " fichas)\n";
