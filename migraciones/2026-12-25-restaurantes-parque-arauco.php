<?php
/**
 * Carga inicial de los restaurantes de Parque Arauco.
 *
 * Cada mesa de Vitrinexo 4Dinner puede ir a un restaurante distinto, y esta
 * carga deja la lista entera para elegir.
 *
 * El piso y la zona salen del directorio del mall. Horarios, precios, teléfonos
 * y enlaces salen del sitio de cada restaurante, leídos el 25 de diciembre de
 * 2026; donde el horario viene de otra fuente, la nota lo dice. De ahí en
 * adelante manda lo que el equipo corrija en wp-admin: corre una sola vez y no
 * toca un restaurante que ya exista.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'VX_MIG_RESTAURANTES_PA', 'vx_migracion_restaurantes_parque_arauco' );

function vx_restaurantes_parque_arauco(): array {
    return [
        'neli' => [ 'nombre' => 'Nelí', 'direccion' => 'Parque Arauco, piso 1, zona A. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Mediterránea', 'cierre' => '00:00', 'calce' => 'si', 'precio' => '$13.900 a $19.600', 'reserva' => 'https://www.covermanager.com/reserve/module_restaurant/neli-santiago-de-chile/spanish', 'sitio' => 'http://www.neli.cl/', 'notas' => 'La reserva en línea acepta de 1 a 20 personas y se abre unos 15 días antes. La cocina recibe pedidos hasta las 23:00.' ],
        'margo' => [ 'nombre' => 'Margó', 'direccion' => 'Parque Arauco, piso 3, zona B. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Internacional', 'cierre' => '00:00', 'calce' => 'si', 'precio' => '$14.900 a $19.900', 'reserva' => 'https://www.covermanager.com/reserve/module_restaurant/margo-parquearauco-santiago/spanish', 'sitio' => 'http://margo.cl/', 'notas' => 'Tiene terraza. Reserva en línea.' ],
        'la-perla-del-pacifico' => [ 'nombre' => 'La Perla del Pacífico', 'direccion' => 'Parque Arauco, piso 1, zona A. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Pescados y mariscos', 'cierre' => '23:00', 'calce' => 'si', 'precio' => '$16.300 a $19.900', 'telefono' => '+56 2 2656 7013', 'reserva' => 'https://www.laperladelpacifico.cl/reserva', 'sitio' => 'https://www.laperladelpacifico.cl/', 'notas' => 'Horario de su sitio. Precios de su menú de pedidos.' ],
        'la-cabrera-al-paso' => [ 'nombre' => 'La Cabrera al Paso', 'direccion' => 'Parque Arauco, piso 1, zona A. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Parrilla argentina', 'cierre' => '23:00', 'calce' => 'si', 'telefono' => '+56 9 5771 3970', 'reserva' => 'https://lacabreraalpaso.cl/reservas/', 'sitio' => 'https://lacabreraalpaso.cl/', 'notas' => 'Horario de su sitio. Reserva por teléfono o WhatsApp.' ],
        'pf-changs' => [ 'nombre' => 'P.F. Chang\'s', 'direccion' => 'Parque Arauco, piso 1, zona A. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Asiática', 'cierre' => '23:00', 'calce' => 'si', 'precio' => '$12.500 a $21.900', 'reserva' => 'https://www.pfchangs.cl/reservas', 'sitio' => 'https://www.pfchangs.cl/', 'notas' => 'Su sitio no publica la hora de cierre del miércoles; los demás días de semana cierra a las 23:00.' ],
        'tip-tap' => [ 'nombre' => 'Tip y Tap', 'direccion' => 'Parque Arauco, piso 2, zona A. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Chilena y cervecería', 'cierre' => '22:30', 'calce' => 'si', 'telefono' => '+56 2 2760 2287', 'reserva' => 'https://www.tipytap.cl/locales/blvd-parque-arauco-local-s462a/', 'sitio' => 'https://www.tipytap.cl/', 'notas' => 'Horario de su sitio. Preguntar si toman reservas.' ],
        'muu-steak' => [ 'nombre' => 'Muu Steak', 'direccion' => 'Parque Arauco, piso 3, zona B. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Carnes a la parrilla', 'cierre' => '23:00', 'calce' => 'si', 'sitio' => 'https://grupomilsabores.cl/marca-muu-steak/', 'notas' => 'Horario sin confirmar con el restaurante. Grupo Mil Sabores, sin teléfono ni reserva en su sitio.' ],
        'tanta' => [ 'nombre' => 'Tanta', 'direccion' => 'Parque Arauco, piso 1, zona A. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Peruana', 'cierre' => '23:00', 'calce' => 'si', 'sitio' => 'https://grupomilsabores.cl/marca-tanta/', 'notas' => 'Horario sin confirmar con el restaurante. Grupo Mil Sabores, sin teléfono ni reserva en su sitio.' ],
        'santabrasa' => [ 'nombre' => 'Santa Brasa', 'direccion' => 'Parque Arauco, piso 2, zona B. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Carnes a la parrilla', 'cierre' => '23:00', 'calce' => 'si', 'notas' => 'Horario sin confirmar con el restaurante. La reserva de su sitio es para el local de Alonso de Córdova, no para este.' ],
        'badass-by-kairos' => [ 'nombre' => 'Badass by Kairos', 'direccion' => 'Parque Arauco, piso 1, zona A. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Cocina urbana y cerveza artesanal', 'cierre' => '23:30', 'calce' => 'si', 'sitio' => 'https://www.kairos-brewing.com/', 'notas' => 'Horario sin confirmar con el restaurante. Ambiente animado, con música algunas noches.' ],
        'escondido-by-japones' => [ 'nombre' => 'Escondido by El Japonés', 'direccion' => 'Parque Arauco, piso 2, zona B. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Nikkei', 'cierre' => '22:30', 'calce' => 'si', 'notas' => 'Horario sin confirmar con el restaurante. Ambiente íntimo, según el mall. Sin sitio propio.' ],
        'el-bodegon-de-lima' => [ 'nombre' => 'El Bodegón de Lima', 'direccion' => 'Parque Arauco, Edificio Oriente, piso 4, zona D. Las Condes', 'cocina' => 'Peruana', 'cierre' => '00:00', 'calce' => 'si', 'sitio' => 'https://grupomilsabores.cl/marca-el-bodegon/', 'notas' => 'Horario sin confirmar con el restaurante. En este sector hay shows y música en vivo algunas noches: preguntar por el miércoles. Grupo Mil Sabores, sin teléfono ni reserva en su sitio.' ],
        'el-japones' => [ 'nombre' => 'El Japonés', 'direccion' => 'Parque Arauco, Edificio Oriente, piso 4, zona D. Las Condes', 'cocina' => 'Nikkei', 'cierre' => '00:00', 'calce' => 'si', 'sitio' => 'https://eljaponeschile.com/', 'notas' => 'Horario sin confirmar con el restaurante. En este sector hay shows y música en vivo algunas noches: preguntar por el miércoles. Sin teléfono ni reserva publicados.' ],
        'jalisco-oriente' => [ 'nombre' => 'Jalisco (Edificio Oriente)', 'direccion' => 'Parque Arauco, Edificio Oriente, piso 4, zona D. Las Condes', 'cocina' => 'Mexicana', 'cierre' => '00:00', 'calce' => 'si', 'sitio' => 'https://grupomilsabores.cl/marca-jalisco/', 'notas' => 'Horario sin confirmar con el restaurante. En este sector hay shows y música en vivo algunas noches: preguntar por el miércoles. Grupo Mil Sabores, sin teléfono ni reserva en su sitio.' ],
        'la-piazza' => [ 'nombre' => 'La Piazza', 'direccion' => 'Parque Arauco, Edificio Oriente, piso 4, zona D. Las Condes', 'cocina' => 'Italiana', 'cierre' => '01:00', 'calce' => 'si', 'sitio' => 'https://lapiazza.cl/', 'notas' => 'Horario sin confirmar con el restaurante. Suele tener show en vivo los miércoles, puede costar conversar.' ],
        'siete-cortes' => [ 'nombre' => 'Siete Cortes', 'direccion' => 'Parque Arauco, Edificio Oriente, piso 4, zona D. Las Condes', 'cocina' => 'Carnes a la parrilla', 'cierre' => '23:00', 'calce' => 'si', 'sitio' => 'https://grupomilsabores.cl/marca-siete-cortes/', 'notas' => 'Horario sin confirmar con el restaurante. En este sector hay shows y música en vivo algunas noches: preguntar por el miércoles. Grupo Mil Sabores, sin teléfono ni reserva en su sitio.' ],
        'trattoria-rita' => [ 'nombre' => 'Trattoria Rita', 'direccion' => 'Parque Arauco, piso 1, zona A. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Italiana', 'cierre' => '22:00', 'calce' => 'justo', 'precio' => '$11.900 a $18.900', 'telefono' => '+56 2 2656 7014', 'reserva' => 'https://www.rita.cl/reserva', 'sitio' => 'https://www.rita.cl/', 'notas' => 'Su sitio dice que el miércoles cierra a las 22:00; otra fuente dice 23:00. Confirmar.' ],
        'chilis' => [ 'nombre' => 'Chili\'s', 'direccion' => 'Parque Arauco, piso 2, zona A. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Tex-Mex', 'cierre' => '22:00', 'calce' => 'justo', 'precio' => '$9.400 a $23.900', 'reserva' => 'https://www.chilis.cl/reservas', 'sitio' => 'https://www.chilis.cl/', 'notas' => 'Horario de su sitio.' ],
        'rosso-italiano' => [ 'nombre' => 'Rosso Italiano', 'direccion' => 'Parque Arauco, piso 2, zona B. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Italiana', 'cierre' => '22:00', 'calce' => 'justo', 'reserva' => 'https://app.bookingconfirmed.net/book/47/source/2', 'sitio' => 'https://rossoitaliano.cl/', 'notas' => 'Horario sin confirmar con el restaurante. Reserva en línea.' ],
        'vapiano' => [ 'nombre' => 'Vapiano', 'direccion' => 'Parque Arauco, piso 1, zona A. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Italiana', 'cierre' => '22:00', 'calce' => 'justo', 'precio' => '$11.600 a $15.400', 'telefono' => '+56 2 3202 6319', 'sitio' => 'https://www.vapiano-pedidos.cl/', 'notas' => 'Horario de su sitio. Preguntar si atienden a la mesa o solo en el mesón.' ],
        'tea-connection' => [ 'nombre' => 'Tea Connection', 'direccion' => 'Parque Arauco, piso 1, zona A. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Saludable y té', 'cierre' => '22:00', 'calce' => 'justo', 'sitio' => 'https://teaconnection.cl/', 'notas' => 'Horario sin confirmar con el restaurante. Tiene terraza.' ],
        'meson-del-marinero' => [ 'nombre' => 'Mesón del Marinero', 'direccion' => 'Parque Arauco, Edificio Oriente, piso 4, zona D. Las Condes', 'cocina' => 'Pescados y mariscos', 'cierre' => '22:00', 'calce' => 'justo', 'sitio' => 'https://grupomilsabores.cl/marca-el-meson-del-marinero/', 'notas' => 'Horario sin confirmar con el restaurante. En este sector hay shows y música en vivo algunas noches: preguntar por el miércoles. Grupo Mil Sabores, sin teléfono ni reserva en su sitio.' ],
        'la-panera-rosa' => [ 'nombre' => 'La Panera Rosa', 'direccion' => 'Parque Arauco, piso 1, zona A. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Cafetería y cocina informal', 'cierre' => '22:00', 'calce' => 'justo', 'sitio' => 'https://lapanerarosa.cl/', 'notas' => 'Horario sin confirmar con el restaurante.' ],
        'tempura' => [ 'nombre' => 'Tempura', 'direccion' => 'Parque Arauco, piso 2, zona B. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Japonesa', 'cierre' => '22:30', 'calce' => 'confirmar', 'precio' => '$14.800 a $28.700', 'telefono' => '+56 9 4408 7577', 'sitio' => 'https://www.tempura.cl/', 'notas' => 'Horario contradictorio: una fuente dice 22:30 y su sitio de pedidos, 20:00.' ],
        'tony-romas' => [ 'nombre' => 'Tony Roma\'s', 'direccion' => 'Parque Arauco, piso 1, local 370. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Costillas', 'cierre' => '23:00', 'calce' => 'confirmar', 'notas' => 'No aparece en el directorio actual del mall: confirmar que siga abierto.' ],
        'kento-sushi' => [ 'nombre' => 'Kento Sushi', 'direccion' => 'Parque Arauco, piso 3, zona B. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Japonesa', 'cierre' => '22:00', 'calce' => 'confirmar', 'sitio' => 'https://www.kento.cl/', 'notas' => 'Su sitio no lista este local: confirmar que siga abierto y su horario.' ],
        'la-birra-bar' => [ 'nombre' => 'La Birra Bar', 'direccion' => 'Parque Arauco, piso 2, zona B. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Hamburguesas', 'cierre' => '00:00', 'calce' => 'confirmar', 'notas' => 'Horario sin confirmar con el restaurante. Preguntar si atienden a la mesa.' ],
        'kevinbacon' => [ 'nombre' => 'Kevin & Bacon', 'direccion' => 'Parque Arauco, piso 4, terraza. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Hamburguesas', 'cierre' => '22:30', 'calce' => 'confirmar', 'notas' => 'Horario sin confirmar con el restaurante. Preguntar si atienden a la mesa.' ],
        'crepes-waffles' => [ 'nombre' => 'Crepes & Waffles', 'direccion' => 'Parque Arauco, piso 2, zona B. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Crepes y waffles', 'cierre' => '21:30', 'calce' => 'confirmar', 'sitio' => 'http://crepesywaffles.cl/', 'notas' => 'Horario sin confirmar con el restaurante. Cerraría a las 21:30.' ],
        'koychi' => [ 'nombre' => 'Koychi', 'direccion' => 'Parque Arauco, piso 3, zona B. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Coreana', 'cierre' => '21:30', 'calce' => 'confirmar', 'sitio' => 'https://www.koychi.cl/', 'notas' => 'Horario sin confirmar con el restaurante. Cerraría a las 21:30.' ],
        'texas-ribs' => [ 'nombre' => 'Texas Ribs', 'direccion' => 'Parque Arauco, piso 1, zona A. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Costillas', 'calce' => 'confirmar', 'notas' => 'Sin horario publicado.' ],
        'le-fournil-mall-iv' => [ 'nombre' => 'Le Fournil', 'direccion' => 'Parque Arauco. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Francesa', 'calce' => 'confirmar', 'notas' => 'Sin horario ni piso publicados.' ],
        'barra-chalaca' => [ 'nombre' => 'Barra Chalaca', 'direccion' => 'Parque Arauco, piso 3, zona B. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Peruana', 'cierre' => '21:00', 'calce' => 'no', 'sitio' => 'https://barrachalaca.cl/', 'notas' => 'Horario sin confirmar con el restaurante.' ],
        'jalisco-poniente' => [ 'nombre' => 'Jalisco (Boulevard)', 'direccion' => 'Parque Arauco, piso 3, zona B. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Mexicana', 'cierre' => '21:00', 'calce' => 'no', 'sitio' => 'https://grupomilsabores.cl/marca-jalisco/', 'notas' => 'Horario sin confirmar con el restaurante. El del Edificio Oriente cierra más tarde.' ],
        'mamma-mia' => [ 'nombre' => 'Mamma Mia', 'direccion' => 'Parque Arauco, piso 3, zona B. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Italiana', 'cierre' => '21:00', 'calce' => 'no', 'sitio' => 'https://grupomilsabores.cl/marca-mamma-mia/', 'notas' => 'Horario sin confirmar con el restaurante.' ],
        'uncle-flech' => [ 'nombre' => 'Uncle Fletch', 'direccion' => 'Parque Arauco, piso 3, zona B. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Hamburguesas', 'cierre' => '21:00', 'calce' => 'no', 'notas' => 'Horario sin confirmar con el restaurante.' ],
        'la-argentina-pizzeria' => [ 'nombre' => 'La Argentina Pizzería', 'direccion' => 'Parque Arauco, piso 3, zona B. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Pizzas', 'cierre' => '20:30', 'calce' => 'no', 'sitio' => 'https://www.laargentinapizzeria.cl/', 'notas' => 'Horario sin confirmar con el restaurante.' ],
        'el-valenciano' => [ 'nombre' => 'El Valenciano', 'direccion' => 'Parque Arauco, piso 5. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Española', 'cierre' => '20:30', 'calce' => 'no', 'precio' => '$15.900 a $23.900', 'sitio' => 'https://www.elvalenciano.cl/', 'notas' => 'Está en el patio de comidas.' ],
        'ramen-one' => [ 'nombre' => 'Ramen One', 'direccion' => 'Parque Arauco, piso 5, zona C. Av. Presidente Kennedy 5413, Las Condes', 'cocina' => 'Ramen', 'cierre' => '20:00', 'calce' => 'no', 'sitio' => 'https://www.ramenone.cl/', 'notas' => 'Está en el patio de comidas.' ],
    ];
}

add_action( 'init', function () {
    if ( get_option( VX_MIG_RESTAURANTES_PA ) ) return;
    if ( ! post_type_exists( 'vx_restaurante' ) ) return;

    // add_option escribe solo si la opción no existe, así que de dos visitas
    // simultáneas una sola sigue: sin esto, cada una cargaría la lista entera.
    if ( ! add_option( VX_MIG_RESTAURANTES_PA, [ 'fecha' => current_time( 'mysql' ) ], '', false ) ) return;

    $creados = [];

    foreach ( vx_restaurantes_parque_arauco() as $slug => $ficha ) {
        $existe = get_posts( [
            'post_type'   => 'vx_restaurante',
            'post_status' => 'any',
            'numberposts' => 1,
            'fields'      => 'ids',
            'meta_key'    => VX_Restaurante::SLUG,
            'meta_value'  => $slug,
        ] );
        if ( $existe ) continue;

        $id = wp_insert_post( [
            'post_type'   => 'vx_restaurante',
            'post_status' => 'publish',
            'post_title'  => $ficha['nombre'],
            'meta_input'  => [
                VX_Restaurante::SLUG      => $slug,
                VX_Restaurante::CIUDAD    => 'Santiago',
                VX_Restaurante::DIRECCION => $ficha['direccion'],
                VX_Restaurante::COCINA    => $ficha['cocina'] ?? '',
                VX_Restaurante::CIERRE    => $ficha['cierre'] ?? '',
                VX_Restaurante::CALCE     => $ficha['calce'],
                VX_Restaurante::ESTADO    => 'sin_contactar',
                VX_Restaurante::MESAS     => 0,
                VX_Restaurante::PRECIO    => $ficha['precio'] ?? '',
                VX_Restaurante::TELEFONO  => $ficha['telefono'] ?? '',
                VX_Restaurante::RESERVA   => $ficha['reserva'] ?? '',
                VX_Restaurante::SITIO     => $ficha['sitio'] ?? '',
                VX_Restaurante::NOTAS     => $ficha['notas'] ?? '',
            ],
        ] );
        if ( $id && ! is_wp_error( $id ) ) $creados[] = $id;
    }

    update_option( VX_MIG_RESTAURANTES_PA, [
        'fecha'   => current_time( 'mysql' ),
        'creados' => $creados,
    ], false );
}, 21 );
