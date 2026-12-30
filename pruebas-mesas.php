<?php
/**
 * Que ninguna mesa pase de cuatro personas y que la cena sí pueda crecer.
 *
 * Son dos topes distintos y el sistema los confundía: las pantallas daban la
 * cena por completa con cuatro confirmados, y a la vez nada impedía sentar a
 * cinco en una mesa. Acá se mide el modelo, la asignación, el recordatorio y
 * las tres pantallas, contra un WordPress de mentira.
 *
 * El reloj también es de mentira y vive en Chile, tres horas detrás de UTC:
 * las inscripciones cerraban tres horas antes de lo que decía la pantalla.
 *
 * Correr:  php pruebas-mesas.php
 */

define( 'ABSPATH', __DIR__ . '/' );
define( 'DAY_IN_SECONDS', 86400 );
define( 'VX_REST_NAMESPACE', 'vx/v1' );
date_default_timezone_set( 'UTC' ); // como lo deja WordPress

class WP_Error { public function __construct( public string $codigo = '' ) {} }
class WP_Post {
    public function __construct( public int $ID, public string $post_type, public string $post_title, public string $post_status = 'publish' ) {}
}
class VX_User {
    private function __construct( private int $id ) {}
    public static function get( int $id ): ?self { return $id > 0 ? new self( $id ) : null; }
    public function get_email() { return "p{$this->id}@ejemplo.cl"; }
    public function get_nombre() { return "P{$this->id}"; }
    public function get_nombre_completo() { return "Persona {$this->id}"; }
    public function get_slug() { return "persona-{$this->id}"; }
    public function get_foto_url() { return ''; }
    public function get_empresa_activa() { return null; }
    public function get_empresa_principal() { return null; }
    public function get_industria() { return [ 5 => 'Diseño y creatividad', 6 => 'Legal y ética', 7 => 'Otro' ][ $this->id ] ?? ''; }
    public function __call( $m, $a ) { return ''; }
}
class VX_Auth { public static function __callStatic( $m, $a ) { return null; } }
class VX_User_Meta { const DINNERS_ASIGNADO = 'vx_dinners_asignado'; }
class VX_Mailer {
    public static array $enviados = [];
    public static function send( $a, $asunto, $plantilla, $datos ) { self::$enviados[] = compact( 'a', 'plantilla', 'datos' ); return true; }
    public static function send_bulk( $lista, $plantilla ) { foreach ( $lista as $l ) self::send( $l['to'], $l['subject'], $plantilla, $l['data'] ); return count( $lista ); }
}

$POSTS = []; $METAS = []; $AHORA = '2027-05-20 12:00:00'; $YO = 0; $PANTALLAS = [];

function get_post( $id ) { global $POSTS; return $POSTS[ $id ] ?? null; }
function get_post_meta( $id, $k ) { global $METAS; return $METAS[ $id ][ $k ] ?? ''; }
function update_post_meta( $id, $k, $v ) { global $METAS; $METAS[ $id ][ $k ] = is_string( $v ) ? stripslashes( $v ) : $v; }
function get_user_meta() { return []; }
function update_user_meta() {}
function do_action() {}
function add_action() {}
function is_wp_error( $x ) { return $x instanceof WP_Error; }
function wp_slash( $v ) { return addslashes( $v ); }
function wp_json_encode( $v ) { return json_encode( $v ); }
function current_time( $t ) { global $AHORA; return strtotime( $AHORA ); }
function date_i18n( $f, $t ) { return date( $f, $t ); }
function get_current_user_id() { global $YO; return $YO; }
function is_user_logged_in() { return true; }
function add_shortcode( $n, $f ) { global $PANTALLAS; $PANTALLAS[ $n ] = $f; }
function esc_html( $t ) { return htmlspecialchars( (string) $t, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $t ) { return esc_html( $t ); }
function esc_js( $t ) { return esc_html( $t ); }
function esc_url( $t ) { return (string) $t; }
function esc_url_raw( $t ) { return (string) $t; }
function home_url( $p = '' ) { return 'https://vitrinexo.com' . $p; }
function rest_url( $p = '' ) { return 'https://vitrinexo.com/wp-json/' . $p; }
function vx_asset_url( $p = '' ) { return $p; }
function wp_create_nonce() { return 'x'; }
function get_posts( $q ) {
    global $POSTS, $METAS;
    $cumple = function ( $p ) use ( $q, $METAS ) {
        if ( $p->post_type !== $q['post_type'] || $p->post_status !== $q['post_status'] ) return false;
        foreach ( $q['meta_query'] ?? [] as $c ) {
            if ( ! is_array( $c ) ) continue;
            $v  = $METAS[ $p->ID ][ $c['key'] ] ?? null;
            $ok = match ( $c['compare'] ?? '=' ) {
                'IN' => in_array( $v, $c['value'], true ), '>=' => $v >= $c['value'], '<=' => $v <= $c['value'], default => $v === $c['value'],
            };
            if ( ! $ok ) return false;
        }
        return true;
    };
    $r = array_values( array_filter( $POSTS, $cumple ) );
    return 'ids' === ( $q['fields'] ?? '' ) ? array_map( fn( $p ) => $p->ID, $r ) : $r;
}

foreach ( [ 'dinner/class-vx-dinner-meta', 'dinner/class-vx-restaurante', 'dinner/class-vx-dinner', 'dinner/class-vx-dinner-assignment', 'email/class-vx-cron' ] as $f ) {
    require_once __DIR__ . "/modules/$f.php";
}
require_once __DIR__ . '/shortcodes/shortcodes-auth.php';
require_once __DIR__ . '/shortcodes/shortcodes-public.php';

$fallos = []; $reglas = 0;
$regla  = function ( string $que, bool $ok ) use ( &$fallos, &$reglas ) { $reglas++; if ( ! $ok ) $fallos[] = $que; };

$POSTS[1] = new WP_Post( 1, 'vx_dinner', 'Cena de prueba' );
foreach ( [ 'CIUDAD' => 'Santiago', 'PAIS' => 'Chile', 'ESTADO' => 'abierto', 'ASIGNADOS' => [],
            'FECHA' => strtotime( '2027-06-10 20:00:00' ), 'DEADLINE' => strtotime( '2027-06-03 23:59:00' ) ] as $k => $v ) {
    update_post_meta( 1, constant( "VX_Dinner_Meta::$k" ), $v );
}
$cena    = VX_Dinner::get( 1 );
$sentados = fn() => array_map( fn( $m ) => $m['asignados'], $cena->get_mesas() );

// ── La cena crece por mesas ──────────────────────────────────────────────────
foreach ( range( 1, 9 ) as $uid ) VX_Dinner_Assignment::assign( 1, $uid );
$regla( 'una cena recibe a nueve personas', 9 === count( $cena->get_asignados() ) );
$regla( 'con la primera mesa llena queda confirmada', 'confirmado' === $cena->get_estado() );
$regla( 'y sigue recibiendo inscripciones', $cena->is_open_for_registration() );
foreach ( [ 0 => 0, 1 => 1, 4 => 1, 5 => 2, 8 => 2, 9 => 3 ] as $n => $mesas ) {
    $regla( "$n personas son $mesas mesas", $mesas === VX_Dinner::mesas_para( $n ) );
}
$regla( 'el resumen dice cuántos faltan', '9 asistentes · 3 mesas, faltan 3 personas para completarlas' === VX_Dinner::resumen_mesas( 9 ) );
$regla( 'el resumen cuenta una mesa llena', '4 asistentes · 1 mesa completa' === VX_Dinner::resumen_mesas( 4 ) );
$regla( 'el resumen habla en singular', '3 asistentes · 1 mesa, falta 1 persona para completarla' === VX_Dinner::resumen_mesas( 3 ) );

// ── Ninguna mesa pasa de cuatro ──────────────────────────────────────────────
$fuera = $cena->set_mesas( [ [ 'nombre' => 'Mesa 1', 'asignados' => [ 1, 2, 3, 4, 5, 6 ] ], [ 'nombre' => 'Mesa 2', 'asignados' => [ 4, 6, 7 ] ] ] );
$regla( 'la quinta persona no entra a la mesa', [ 1, 2, 3, 4 ] === $sentados()[0] );
$regla( 'nadie queda en dos mesas', [ 6, 7 ] === $sentados()[1] );
$regla( 'se avisa quién quedó sin mesa', [ 5 ] === $fuera );
$regla( 'y sigue confirmado en la cena', $cena->is_user_assigned( 5 ) );
$regla( 'cuatro personas sí caben', [] === $cena->set_mesas( [ [ 'nombre' => 'Mesa 1', 'asignados' => [ 1, 2, 3, 4 ] ], [ 'nombre' => 'Mesa 2', 'asignados' => [ 5, 6 ] ] ] ) );

VX_Dinner_Assignment::unassign( 1, 2 );
$regla( 'quien se baja libera su puesto', [ 1, 3, 4 ] === $sentados()[0] );
$regla( 'y las otras mesas no se tocan', [ 5, 6 ] === $sentados()[1] );

// ── Cada uno conoce a su mesa ────────────────────────────────────────────────
VX_Mailer::$enviados = [];
VX_Dinner_Assignment::send_confirmations( 1 );
$de = fn( int $uid ) => array_values( array_filter( VX_Mailer::$enviados, fn( $e ) => "p$uid@ejemplo.cl" === $e['a'] ) )[0]['datos'];
$regla( 'el correo nombra a la mesa de esa persona', [ 'Persona 5', 'Persona 6' ] === array_column( $de( 6 )['comensales'], 'nombre' ) );
$regla( 'y a nadie si todavía no tiene mesa', [] === $de( 9 )['comensales'] );

// ── La hora de Chile ─────────────────────────────────────────────────────────
$AHORA = '2027-06-03 23:58:00';
$regla( 'un minuto antes del cierre sigue abierta', $cena->is_open_for_registration() );
$AHORA = '2027-06-04 00:00:00';
$regla( 'pasado el cierre, no', ! $cena->is_open_for_registration() );
$AHORA = '2027-06-10 19:30:00';
$regla( 'media hora antes de sentarse, la cena sigue en la agenda', 1 === count( VX_Dinner::get_upcoming() ) );

// ── El recordatorio sale el día antes, corra a la hora que corra ─────────────
foreach ( [ '00:05', '09:00', '20:00', '23:50' ] as $hora ) {
    foreach ( [ '2027-06-08' => 0, '2027-06-09' => 8, '2027-06-10' => 0 ] as $dia => $esperados ) {
        update_post_meta( 1, 'vx_dinner_reminder_sent', '' );
        VX_Mailer::$enviados = [];
        $AHORA = "$dia $hora:00";
        VX_Cron::send_dinner_reminders();
        $regla( "el $dia a las $hora salen $esperados recordatorios", $esperados === count( VX_Mailer::$enviados ) );
    }
}

// ── Los correos de la cena ───────────────────────────────────────────────────
$regla( 'las pistas dan el rubro de los demás y no el propio', [ 'Legal y ética' ] === $cena->get_pistas_mesa( 5 ) );
$regla( 'sin mesa no hay pistas', [] === $cena->get_pistas_mesa( 9 ) );
$cena->set_mesas( [ [ 'nombre' => 'Mesa 1', 'asignados' => [ 1, 3, 4 ] ], [ 'nombre' => 'Mesa 2', 'asignados' => [ 5, 6, 7 ] ] ] );
$regla( '«Otro» no es una pista', [ 'Diseño y creatividad' ] === $cena->get_pistas_mesa( 6 ) );

$fecha_prueba = $cena->get_fecha();
foreach ( [ '2027-02-03' => '29', '2027-02-05' => '29', '2027-02-06' => '5' ] as $dia => $viernes ) {
    update_post_meta( 1, VX_Dinner_Meta::FECHA, strtotime( "$dia 20:00:00" ) );
    $AHORA = '2027-01-10 12:00:00';
    $regla( "una cena el $dia se cancela hasta el viernes $viernes", str_contains( $cena->get_plazo_cancelacion(), " $viernes de " ) && str_ends_with( $cena->get_plazo_cancelacion(), 'a las 17:30' ) );
}
update_post_meta( 1, VX_Dinner_Meta::FECHA, strtotime( '2027-02-03 20:00:00' ) );
$AHORA = '2027-01-29 17:29:00';
$regla( 'un minuto antes todavía hay plazo', '' !== $cena->get_plazo_cancelacion() );
$AHORA = '2027-01-29 17:31:00';
$regla( 'pasado el plazo, el correo no lo ofrece', '' === $cena->get_plazo_cancelacion() );
update_post_meta( 1, VX_Dinner_Meta::FECHA, $fecha_prueba );

// ── Lo que ven los miembros ──────────────────────────────────────────────────
$ver = function ( string $pantalla, int $quien, string $cuando ) use ( &$YO, &$AHORA, $PANTALLAS ) {
    $YO = $quien; $AHORA = $cuando;
    return preg_replace( '/\s+/', ' ', strip_tags( $PANTALLAS[ $pantalla ]( [] ) ) );
};
$abierta = $ver( 'vx_4dinner', 50, '2027-05-20 12:00:00' );
$regla( 'con ocho confirmados se puede pedir puesto', str_contains( $abierta, 'Quiero ir' ) && str_contains( $abierta, 'Inscripciones abiertas' ) );
$regla( 'dice de cuántos son las mesas', str_contains( $abierta, 'Mesas de 4 personas' ) );
$regla( 'nadie lee «Completo» ni «cupos libres»', ! preg_match( '/Completo|cupos? libres?|Lista de espera/', $abierta ) );
$cerrada = $ver( 'vx_4dinner', 50, '2027-06-04 08:00:00' );
$regla( 'después del cierre no se puede pedir puesto', str_contains( $cerrada, 'Inscripciones cerradas' ) && ! str_contains( $cerrada, 'Quiero ir' ) );
$publica = $ver( 'vx_landing_4dinner', 0, '2027-05-20 12:00:00' );
$regla( 'la página pública la muestra disponible', str_contains( $publica, 'Disponible' ) && str_contains( $publica, 'Mesas de 4' ) );
$regla( 'ninguna de las dos promete ciudades que no están en la agenda', ! preg_match( '/18\+|18 ciudades|múltiples ciudades/u', $publica . $abierta ) );
$portada = file_get_contents( __DIR__ . '/shortcodes/shortcodes-public.php' );
$regla( 'el botón de la portada lleva a la página que se ve sin iniciar sesión', (bool) preg_match( "~home_url\( '/landing-4dinner/' \) \); \?>\">Cómo funciona la cena~", $portada ) );
$regla( 'a las 21:00 de la víspera la cena es mañana', str_contains( $ver( 'vx_mis_eventos', 1, '2027-06-09 21:00:00' ), 'Mañana' ) );
$regla( 'y a la mañana siguiente es hoy', str_contains( $ver( 'vx_mis_eventos', 1, '2027-06-10 09:00:00' ), '¡Es hoy!' ) );

if ( $fallos ) {
    echo "  x mesas\n";
    foreach ( $fallos as $f ) echo "      $f\n";
    exit( 1 );
}
echo "  ok mesas ($reglas reglas)\n";
