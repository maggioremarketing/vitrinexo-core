<?php
/**
 * Que los correos hablen como habla la marca.
 *
 * La prueba de vocabulario del tema mide las palabras prohibidas y la regla de
 * la marca madre sobre la pagina renderizada. Los correos no son una pagina:
 * no los sirve el sitio, no los abre Playwright y hasta aca no los medía
 * nadie. Son, ademas, el texto que mas lejos llega, porque le llega a cada
 * miembro a su bandeja sin que entre al sitio.
 *
 * Mientras no se midieron, el correo de bienvenida le decia a cada miembro
 * nuevo que los tags son «la clave del sistema de matches», seis commits
 * despues de que «match» saliera del area de miembros.
 *
 * Se mide sobre el HTML renderizado y no sobre el archivo, por lo mismo que en
 * el tema: `match ( true )` es una expresion de PHP y `offers_matches` es una
 * clave de datos. Prohibirlos en el codigo solo enseñaria a ignorar la prueba.
 *
 * Correr:  php pruebas-correos.php
 */

date_default_timezone_set( 'America/Santiago' );

define( 'ABSPATH', __DIR__ . '/' );
define( 'VX_PLUGIN_URL', 'https://vitrinexo.com/wp-content/plugins/vitrinexo-core/' );
define( 'VX_REST_NAMESPACE', 'vitrinexo/v1' );

// ── Lo minimo de WordPress que las plantillas tocan ──────────────────────────
function esc_html( $t )     { return htmlspecialchars( (string) $t, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $t )     { return esc_html( $t ); }
function esc_url( $t )      { return (string) $t; }
function esc_js( $t )       { return esc_html( $t ); }
function wp_kses_post( $t ) { return (string) $t; }
function home_url( $p = '' )  { return 'https://vitrinexo.com' . $p; }
function admin_url( $p = '' ) { return 'https://vitrinexo.com/wp-admin/' . $p; }
function rest_url( $p = '' )  { return 'https://vitrinexo.com/wp-json/' . $p; }
function wp_date( $f, $ts = null )   { return date( $f, $ts ?? time() ); }
function date_i18n( $f, $ts = null ) { return date( $f, $ts ?? time() ); }
// WordPress la llama de dos formas: (clave, valor, url) y (array, url).
function add_query_arg( ...$a ) {
    $url  = array_pop( $a );
    $pares = is_array( $a[0] ) ? $a[0] : [ $a[0] => $a[1] ];
    $q = [];
    foreach ( $pares as $k => $v ) $q[] = $k . '=' . rawurlencode( (string) $v );
    return $url . '?' . implode( '&', $q );
}
function get_user_meta( $u, $k, $s = false ) { return ''; }
function get_empresa_activa( $u ) { return null; }

require_once __DIR__ . '/modules/users/class-vx-user-meta.php';
require_once __DIR__ . '/helpers/helper-profile-fields.php';
require_once __DIR__ . '/modules/email/class-vx-email-templates.php';

// Las reglas viven en pruebas-comun-voz.php, que las comparte con las otras
// pruebas de copy del plugin.
require_once __DIR__ . '/pruebas-comun-voz.php';

/**
 * Datos de relleno para todas las plantillas a la vez.
 *
 * Una sola bolsa y no una por plantilla: lo que se mide es el texto fijo, y
 * una bolsa por plantilla seria una lista que hay que acordarse de ampliar.
 * Los valores llevan nombres que no son copy, para que un fallo nunca salga
 * del relleno.
 */
$DATOS = [
    'nombre' => 'Ana', 'apellido' => 'Reyes', 'nombre_completo' => 'Ana Reyes',
    'usuario_nombre' => 'Ana Reyes', 'receptor_nombre' => 'Ana Reyes',
    'emisor_nombre' => 'Bruno Diaz', 'emisor_empresa' => 'Acme',
    'emisor_perfil_url' => 'https://vitrinexo.com/perfil/bruno-diaz/',
    'email' => 'ana@ejemplo.cl', 'email_usuario' => 'ana@ejemplo.cl',
    'email_actual' => 'ana@ejemplo.cl', 'email_nuevo' => 'ana2@ejemplo.cl',
    'empresa' => 'Acme', 'cargo' => 'Gerenta', 'pais' => 'Chile',
    'telefono' => '+56 9 0000 0000', 'linkedin' => 'https://linkedin.com/in/x',
    'pitch' => 'Texto de relleno.', 'mensaje' => 'Texto de relleno.',
    'intro' => 'Texto de relleno.', 'contacto' => 'Texto de relleno.',
    'link' => 'https://vitrinexo.com/x/', 'reset_link' => 'https://vitrinexo.com/x/',
    'token' => 'aaa', 'token_aceptar' => 'aaa', 'token_rechazar' => 'bbb',
    'url_aceptar' => 'https://vitrinexo.com/x/', 'url_rechazar' => 'https://vitrinexo.com/x/',
    'url_aprobar' => 'https://vitrinexo.com/x/', 'url_actualizar' => 'https://vitrinexo.com/x/',
    'url_renovar' => 'https://vitrinexo.com/x/', 'approve_url' => 'https://vitrinexo.com/x/',
    'validaciones_url' => 'https://vitrinexo.com/x/',
    'plan' => 'Miembro', 'days_left' => 5, 'fecha_vencimiento' => '31/12/2026',
    'fecha_intento' => '01/12/2026', 'es_fundador' => true, 'user_id' => 1,
    'n_cuentas' => 2, 'n_senior' => 1,
    'lista_cuentas' => [ [ 'nombre' => 'Ana Reyes', 'email' => 'ana@ejemplo.cl', 'fecha' => '01/12/2026' ] ],
    'lista_senior'  => [ [ 'nombre' => 'Ana Reyes', 'email' => 'ana@ejemplo.cl', 'industria' => 'Banca' ] ],
    'campos' => [ 'cargo' => 'Gerenta', 'empresa' => 'Acme' ],
    'mesa_nombre' => 'Mesa 1', 'plazo_cancelacion' => 'viernes 29 de enero a las 17:30',
    'pistas' => [ 'Legal y ética', 'Diseño y creatividad' ],
    'comensales' => [ [ 'nombre' => 'Bruno Diaz', 'empresa' => 'Acme', 'cargo' => 'Gerente' ] ],
    // El resumen semanal devuelve '' cuando no hay a quien mostrar, y una
    // plantilla vacia no se mide. Con gente adentro, se mide.
    'offers_matches' => [ [ 'nombre' => 'Bruno Diaz', 'empresa' => 'Acme' ] ],
    'seeks_matches'  => [ [ 'nombre' => 'Caro Lira',  'empresa' => 'Acme' ] ],
    'dinner' => [
        'ciudad' => 'Santiago', 'fecha' => 1800000000,
        'restaurante' => 'Casa Lastarria', 'direccion' => 'Lastarria 1',
    ],
];

// ── El examen ────────────────────────────────────────────────────────────────
$clase = new ReflectionClass( 'VX_Email_Templates' );
$plantillas = [];
foreach ( $clase->getMethods() as $m ) {
    if ( 0 === strpos( $m->getName(), 'tpl_' ) ) $plantillas[] = substr( $m->getName(), 4 );
}
sort( $plantillas );

$fallos = [];

if ( count( $plantillas ) < 20 ) {
    $fallos[] = 'solo se encontraron ' . count( $plantillas ) . ' plantillas: la reflexion no esta viendo la clase';
}

// Quien confirma antes de que se armen las mesas recibe otro texto.
$fallos = array_merge( $fallos, vx_voz_revisar(
    'dinner_confirmacion sin mesa',
    VX_Email_Templates::render( 'dinner_confirmacion', [ 'comensales' => [] ] + $DATOS )
) );

// Las cenas se cancelan avisándole al equipo: sus correos dicen dónde, y
// ninguno manda a hacerlo en la plataforma.
foreach ( [ 'dinner_interes', 'dinner_mesa_asignada', 'dinner_recordatorio' ] as $de_cena ) {
    $texto = strip_tags( VX_Email_Templates::render( $de_cena, $DATOS ) );
    if ( ! str_contains( $texto, 'contacto@vitrinexo.com' ) ) $fallos[] = "$de_cena no dice a quién avisar si no puede ir";
    if ( preg_match( '/retirar tu inter|desde la p/u', $texto ) ) $fallos[] = "$de_cena manda a cancelar en la plataforma";
}

// ── Los correos de cuenta ────────────────────────────────────────────────────
//
// Inscripción, aprobación y rechazo no salen de una plantilla tpl_ sino del
// texto que se edita en Vitrinexo → Emails, así que la reflexión de arriba no
// los ve. Se mandan de verdad, con el correo de mentira de más abajo, por el
// mismo camino que recorre una cuenta real.
function get_option( $k, $d = false ) { return $d; }
function is_email( $e ) { return str_contains( (string) $e, '@' ); }
function wp_mail( $a, $asunto, $html, $h = [] ) { $GLOBALS['enviados'][] = [ 'asunto' => $asunto, 'html' => $html ]; return true; }
function do_action( ...$a ) {}
function metadata_exists( ...$a ) { return true; }
function update_user_meta( $u, $k, $v ) { $GLOBALS['metas'][ $k ] = $v; return true; }
function delete_user_meta( $u, $k ) { unset( $GLOBALS['metas'][ $k ] ); return true; }
function vx_pioneros_dar_distintivo( $u ) { return $GLOBALS['pionero']; }
class VX_User {
    public static function get( $id ) { return new self(); }
    public function get_nombre() { return 'Ana'; }
    public function get_email()  { return 'ana@ejemplo.cl'; }
    public function get_estado() { return $GLOBALS['metas'][ VX_User_Meta::ESTADO ] ?? 'pendiente'; }
    public function get_empresa_activa() { return $GLOBALS['empresa'] ? (object) [ 'post_title' => $GLOBALS['empresa'] ] : null; }
}
require_once __DIR__ . '/modules/users/class-vx-verification.php';
require_once __DIR__ . '/modules/admin/class-vx-admin-emails.php';
require_once __DIR__ . '/modules/email/class-vx-mailer.php';

/** Corre algo y devuelve el único correo que mandó, en texto corrido. */
function un_correo( string $caso, callable $f, string $empresa = 'Acme', bool $pionero = false ): string {
    global $fallos;
    $GLOBALS['enviados'] = []; $GLOBALS['metas'] = [];
    $GLOBALS['empresa'] = $empresa; $GLOBALS['pionero'] = $pionero;
    $f();
    if ( 1 !== count( $GLOBALS['enviados'] ) ) {
        $fallos[] = "$caso mandó " . count( $GLOBALS['enviados'] ) . ' correos y tenía que mandar uno';
        return '';
    }
    [ 'asunto' => $asunto, 'html' => $html ] = $GLOBALS['enviados'][0];
    $fallos = array_merge( $fallos, vx_voz_revisar( $caso, $asunto . ' ' . $html ) );
    if ( str_contains( $asunto . $html, '{{' ) ) $fallos[] = "$caso deja una variable sin reemplazar";
    $texto = str_replace( "\u{00A0}", ' ', html_entity_decode( strip_tags( $asunto . ' | ' . $html ), ENT_QUOTES, 'UTF-8' ) );
    if ( getenv( 'VER' ) ) file_put_contents( getenv( 'VER' ) . '/' . preg_replace( '/\W+/u', '-', $caso ) . '.html', $html );
    return preg_replace( '/\s+/u', ' ', $texto );
}
function debe( string $caso, bool $ok, string $que ): void { global $fallos; if ( ! $ok ) $fallos[] = "$caso: $que"; }

$t = un_correo( 'inscripción', fn() => VX_Verification::start( 1, 'ana@ejemplo.cl' ) );
debe( 'inscripción', str_contains( $t, 'sumar a Acme' ), 'no nombra la empresa' );
$t = un_correo( 'inscripción sin empresa', fn() => VX_Verification::start( 1, 'ana@ejemplo.cl' ), '' );
debe( 'inscripción sin empresa', str_contains( $t, 'sumar a tu empresa' ), 'deja el hueco de la empresa' );

$t = un_correo( 'aprobación pionero', fn() => VX_Verification::approve_manual( 1 ), 'Acme', true );
debe( 'aprobación pionero', str_contains( $t, 'gratis para siempre' ), 'no le cuenta lo de Pionero' );
$t = un_correo( 'aprobación sin cupo', fn() => VX_Verification::approve_manual( 1 ) );
debe( 'aprobación sin cupo', ! str_contains( $t, 'Pionero' ) && ! str_contains( $t, 'gratis' ), 'le promete el acceso gratis a quien no es Pionero' );
debe( 'aprobación sin cupo', str_contains( $t, 'Empezar a vitrinear' ), 'no trae el botón' );

$t = un_correo( 'rechazo', fn() => VX_Verification::reject_manual( 1, " falta el sitio web.\n" ) );
debe( 'rechazo', str_contains( $t, 'El motivo: falta el sitio web.' ) && ! str_contains( $t, 'web..' ), 'no dice bien el motivo' );
$t = un_correo( 'rechazo sin motivo', fn() => VX_Verification::reject_manual( 1 ) );
debe( 'rechazo sin motivo', ! str_contains( $t, 'motivo' ), 'habla de un motivo que nadie escribió' );
un_correo( 'rechazo repetido', function () { VX_Verification::reject_manual( 1, 'x' ); VX_Verification::reject_manual( 1, 'x' ); } );

$t = strip_tags( VX_Email_Templates::render( 'reset_password', $DATOS ) );
debe( 'reset_password', str_contains( str_replace( "\u{00A0}", ' ', $t ), '24 horas' ), 'no dice cuánto dura el enlace' );
$t = strip_tags( VX_Email_Templates::render( 'eliminacion_cuenta', $DATOS ) );
debe( 'eliminacion_cuenta', str_contains( str_replace( "\u{00A0}", ' ', $t ), 'forma permanente' ), 'no dice que los datos se borran' );

foreach ( $plantillas as $nombre ) {
    $html = VX_Email_Templates::render( $nombre, $DATOS );

    // Una plantilla que devuelve vacio no se midio, y dar por buena una
    // plantilla que no se abrio es la peor forma de pasar en verde.
    if ( '' === trim( $html ) ) {
        $fallos[] = "$nombre no devolvio nada: no se midio";
        continue;
    }

    $fallos = array_merge( $fallos, vx_voz_revisar( $nombre, $html ) );
}

// ── Informe ──────────────────────────────────────────────────────────────────
if ( $fallos ) {
    echo "  x correos (" . count( $plantillas ) . " plantillas)\n";
    foreach ( $fallos as $f ) echo "      $f\n";
    exit( 1 );
}

echo "  ok correos (" . count( $plantillas ) . " plantillas medidas)\n";
