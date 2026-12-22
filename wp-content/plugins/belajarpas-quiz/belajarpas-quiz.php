<?php
/**
 * Plugin Name: BelajarPas Mini Quiz
 * Description: Mini aplikasi kuis 8 pertanyaan BelajarPas dengan form nama & email serta halaman hasil dan tips singkat.
 * Version: 1.0.0
 * Author: BelajarPas
 * Text Domain: belajarpas-quiz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BELAJARPAS_QUIZ_VERSION', '1.0.0' );
define( 'BELAJARPAS_QUIZ_DIR', plugin_dir_path( __FILE__ ) );
define( 'BELAJARPAS_QUIZ_URL', plugin_dir_url( __FILE__ ) );

require_once BELAJARPAS_QUIZ_DIR . 'includes/quiz-data.php';

/**
 * Register frontend styles and scripts for BelajarPas quiz.
 */
function belajarpas_quiz_register_assets(): void {
	wp_register_style(
		'belajarpas-quiz-css',
		BELAJARPAS_QUIZ_URL . 'assets/css/quiz.css',
		[],
		BELAJARPAS_QUIZ_VERSION
	);
	wp_register_script(
		'belajarpas-quiz-engine',
		BELAJARPAS_QUIZ_URL . 'assets/js/quiz-engine.js',
		[],
		BELAJARPAS_QUIZ_VERSION,
		true
	);
	wp_register_script(
		'belajarpas-quiz-ui',
		BELAJARPAS_QUIZ_URL . 'assets/js/quiz-ui.js',
		[ 'belajarpas-quiz-engine' ],
		BELAJARPAS_QUIZ_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'belajarpas_quiz_register_assets' );

/**
 * Render the [belajarpas_quiz] shortcode container and enqueue assets.
 *
 * @return string
 */
function belajarpas_quiz_shortcode(): string {
	wp_enqueue_style( 'belajarpas-quiz-css' );
	wp_enqueue_script( 'belajarpas-quiz-engine' );
	wp_enqueue_script( 'belajarpas-quiz-ui' );

	$config_json = wp_json_encode( belajarpas_get_quiz_data() );

	return sprintf(
		'<div id="belajarpas-quiz-app" class="bp-quiz-shell" data-config="%s"><noscript>Aktifkan JavaScript untuk menjalankan kuis BelajarPas.</noscript></div>',
		esc_attr( $config_json ? $config_json : '{}' )
	);
}
add_shortcode( 'belajarpas_quiz', 'belajarpas_quiz_shortcode' );
