<?php
/**
 * Page template: /es/conocimiento/calculadora-perdida-presion/
 * (alias heredado: /es/conocimiento/druckverlust/)
 * Renderiza la calculadora de pérdida de presión (español).
 *
 * La URL canónica es /es/conocimiento/calculadora-perdida-presion/, el
 * slug con palabras clave. La URL heredada /es/conocimiento/druckverlust/
 * redirige aquí.
 *
 * Espejo del patrón de shim de page-knowledge-druckverlust-de.php con
 * las cadenas en español y el cableado de hreflang.
 */

require_once get_template_directory() . '/inc/i18n.php';

emifree_enqueue_section_script( 'pressure-drop' );

$emifree_url_es = home_url( '/es/conocimiento/calculadora-perdida-presion/' );
$emifree_url_en = home_url( '/air-pressure-loss-calculator' );
$emifree_url_de = home_url( '/de/luftdruckverlust-rechner' );

// WebApplication + BreadcrumbList. El bloque FAQPage se emite aparte
// (véase el add_action de más abajo), porque el helper de breadcrumb
// acepta un solo esquema de página.
emifree_seo_page_with_breadcrumb(
	'Calculadora de pérdida de presión, conductos de climatización, ventiladores y ΔP industrial (gratis)',
	'Calculadora de pérdida de presión para conductos de climatización, ventiladores y sistemas de extracción industrial. Calcule las pérdidas por fricción y por factor K en codos, derivaciones en T y reducciones según Darcy-Weisbach + ASHRAE. Gratis, sin registro. Incluye corrección por niebla de aceite y polvos.',
	$emifree_url_es,
	'emifree-knowledge-perdida-presion-schema-es',
	array(
		'@context'            => 'https://schema.org',
		'@type'               => 'WebApplication',
		'name'                => 'Emifree Calculadora de pérdida de presión',
		'alternateName'       => array(
			'Calculadora de caída de presión',
			'Calculadora de pérdida de presión en conductos',
			'Calculadora de caída de presión del aire',
			'Calculadora de presión estática de climatización',
			'Calculadora de ΔP de ventilador',
			'Calculadora de ΔP',
		),
		'description'         => 'Cálculo de la pérdida de presión en tramos de conductos de climatización con accesorios. Darcy-Weisbach + biblioteca de factores K de ASHRAE.',
		'url'                 => $emifree_url_es,
		'applicationCategory' => 'UtilitiesApplication',
		'operatingSystem'     => 'Cualquiera (basado en navegador)',
		'inLanguage'          => 'es-ES',
		'publisher'           => array(
			'@type' => 'Organization',
			'name'  => 'Emifree GmbH',
			'url'   => home_url(),
		),
	),
	array(
		array( 'name' => 'Inicio', 'url' => home_url( '/es/' ) ),
		array( 'name' => 'Conocimiento', 'url' => home_url( '/es/#knowledge' ) ),
		array( 'name' => 'Calculadora de pérdida de presión', 'url' => $emifree_url_es ),
	),
	// Alternates hreflang: el canonical ES (self), el hermano EN y el
	// hermano DE. x-default apunta a la versión EN, el idioma por
	// defecto del sitio.
	array(
		'es'        => $emifree_url_es,
		'en'        => $emifree_url_en,
		'de'        => $emifree_url_de,
		'x-default' => $emifree_url_en,
	)
);

// FAQPage en JSON-LD, emparejado 1:1 con las preguntas del cuerpo de
// la página (véase template-parts/page-knowledge-druckverlust-es.php).
// Se emite como un segundo bloque de esquema porque la calculadora
// necesita tanto WebApplication como FAQPage, y el helper de
// breadcrumb solo acepta un esquema de página.
add_action(
	'wp_head',
	static function () {
		echo '<script id="emifree-knowledge-perdida-presion-faq-schema-es" type="application/ld+json">' . "\n";
		echo wp_json_encode(
			array(
				'@context'    => 'https://schema.org',
				'@type'       => 'FAQPage',
				'mainEntity'  => array(
					array(
						'@type'          => 'Question',
						'name'           => '¿Qué es la pérdida de presión del aire?',
						'acceptedAnswer' => array(
							'@type' => 'Answer',
							'text'  => 'La pérdida de presión del aire (también llamada caída de presión o pérdida de presión en el conducto) es la reducción de la presión estática cuando el aire fluye por un tramo de conducto, un accesorio, un filtro u otro componente. Se mide en pascales (Pa) y es la magnitud más importante al dimensionar un ventilador o un sistema de extracción para climatización, niebla de aceite o polvos.',
						),
					),
					array(
						'@type'          => 'Question',
						'name'           => '¿Cómo calculo la pérdida de presión del aire en un conducto?',
						'acceptedAnswer' => array(
							'@type' => 'Answer',
							'text'  => 'La pérdida de presión del aire es la suma de la pérdida por fricción en tubos rectos (Darcy-Weisbach, calculada con el factor de fricción de Swamee-Jain) y las pérdidas por factor K de cada accesorio del tramo (codo de 90° K ≈ 0,18, codo de 45° K ≈ 0,20, derivación en T K ≈ 1,20, derivación en Y K ≈ 0,60, reducción K ≈ 0,10). Para la extracción de niebla de aceite multiplique la suma por 1,15, para la extracción de polvos por 1,25 y duplique el resultado como margen de seguridad del ventilador.',
						),
					),
					array(
						'@type'          => 'Question',
						'name'           => '¿Cuál es la diferencia entre pérdida de presión y caída de presión?',
						'acceptedAnswer' => array(
							'@type' => 'Answer',
							'text'  => 'No hay diferencia física: ambos términos describen la misma magnitud (la reducción de la presión estática, en Pa). «Pérdida de presión» es la denominación habitual en español; «caída de presión» es la traducción literal de «pressure drop» del estándar ASHRAE en inglés. Los buscadores y la documentación de los fabricantes emplean ambos términos indistintamente.',
						),
					),
					array(
						'@type'          => 'Question',
						'name'           => '¿Cuál es la pérdida de presión normal en un conducto de climatización?',
						'acceptedAnswer' => array(
							'@type' => 'Answer',
							'text'  => 'Para un conducto de suministro galvanizado típico de climatización a 1.500 m³/h, cuenta con aproximadamente 1 Pa por metro de conducto recto (200 mm de diámetro, f ≈ 0,02), más 5-12 Pa por codo de 90° y 30-70 Pa por derivación en T. ASHRAE recomienda una tasa de fricción de 0,8-1,2 Pa/m para ramales principales a baja presión. Para la extracción industrial de niebla de aceite y polvos, la presión estática total suele situarse entre 800 y 2.500 Pa una vez añadidas las pérdidas de filtro y ciclón.',
						),
					),
					array(
						'@type'          => 'Question',
						'name'           => '¿Qué factor K debo usar para un codo de 90°?',
						'acceptedAnswer' => array(
							'@type' => 'Answer',
							'text'  => 'Depende de la geometría del codo. Valores habituales de ASHRAE / Idelchik: codo de 90° troquelado (r/D = 1,5) → K = 0,18; codo de 90° a chaflán sin aletas → K = 1,3; codo de 90° a chaflán con aleta individual → K = 0,5; codo de 90° de radio liso (r/D = 1,0) → K = 0,23.',
						),
					),
					array(
						'@type'          => 'Question',
						'name'           => '¿Cómo dimensiono un ventilador para mi conducto?',
						'acceptedAnswer' => array(
							'@type' => 'Answer',
							'text'  => 'Hacen falta dos magnitudes: caudal (m³/h) y presión estática (Pa). El caudal lo determina la aplicación: para niebla de aceite, 1.500-2.500 m³/h por CNC; para polvos, 2.000-5.000 m³/h por celda. La presión estática es la pérdida de presión del conducto calculada por esta herramienta, más la pérdida de filtro y ciclón (típicamente 500-1.500 Pa).',
						),
					),
				),
			),
			JSON_UNESCAPED_SLASHES
		) . "\n";
		echo '</script>' . "\n";
	},
	2
);

get_header();

require_once get_template_directory() . '/template-parts/page-knowledge-druckverlust-es.php';

get_footer();
