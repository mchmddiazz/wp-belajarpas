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
