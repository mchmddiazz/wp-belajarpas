<?php
/**
 * Database storage, REST API endpoint, and WP Admin viewer for BelajarPas quiz submissions.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create the submissions table if it does not exist yet.
 */
function belajarpas_ensure_submissions_table(): void {
	global $wpdb;
	$table_name      = $wpdb->prefix . 'belajarpas_submissions';
	$charset_collate = $wpdb->get_charset_collate();

	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) ) === $table_name ) {
		return;
	}

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$sql = "CREATE TABLE {$table_name} (
		id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
		name VARCHAR(150) NOT NULL,
		email VARCHAR(190) NOT NULL,
		score TINYINT(3) UNSIGNED NOT NULL,
		tier_id VARCHAR(50) NOT NULL,
		tier_title VARCHAR(150) NOT NULL,
		answers_json LONGTEXT NOT NULL,
		created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY  (id),
		KEY email (email),
		KEY created_at (created_at)
	) {$charset_collate};";

	dbDelta( $sql );
}

/**
 * Save a single quiz submission to the database.
 *
 * @param array{name: string, email: string, score: int, tierId: string, tierTitle: string, answers: array<mixed>} $payload
 * @return int Inserted row ID, or 0 on failure.
 */
function belajarpas_save_submission( array $payload ): int {
	global $wpdb;
	belajarpas_ensure_submissions_table();

	$table_name = $wpdb->prefix . 'belajarpas_submissions';
	$name       = sanitize_text_field( (string) ( $payload['name'] ?? '' ) );
	$email      = sanitize_email( (string) ( $payload['email'] ?? '' ) );
	$score      = (int) ( $payload['score'] ?? 0 );
	$tier_id    = sanitize_key( (string) ( $payload['tierId'] ?? '' ) );
	$tier_title = sanitize_text_field( (string) ( $payload['tierTitle'] ?? '' ) );
	$answers    = wp_json_encode( $payload['answers'] ?? [] );

	if ( '' === $name || ! is_email( $email ) || $score < 8 || $score > 32 ) {
		return 0;
	}

	$inserted = $wpdb->insert(
		$table_name,
		[
			'name'         => $name,
			'email'        => $email,
			'score'        => $score,
			'tier_id'      => $tier_id,
			'tier_title'   => $tier_title,
			'answers_json' => $answers ? $answers : '{}',
			'created_at'   => current_time( 'mysql' ),
		],
		[ '%s', '%s', '%d', '%s', '%s', '%s', '%s' ]
	);

	return $inserted ? (int) $wpdb->insert_id : 0;
}

/**
 * Register REST API endpoint POST /wp-json/belajarpas/v1/submit.
 */
function belajarpas_register_rest_routes(): void {
	register_rest_route(
		'belajarpas/v1',
		'/submit',
		[
			'methods'             => 'POST',
			'permission_callback' => '__return_true',
			'callback'            => function ( WP_REST_Request $request ): WP_REST_Response {
				$params = $request->get_json_params();
				if ( ! is_array( $params ) ) {
					return new WP_REST_Response( [ 'ok' => false, 'message' => 'Invalid payload' ], 400 );
				}

				$id = belajarpas_save_submission( $params );
				if ( $id <= 0 ) {
					return new WP_REST_Response( [ 'ok' => false, 'message' => 'Validation failed' ], 422 );
				}

				return new WP_REST_Response( [ 'ok' => true, 'id' => $id ], 201 );
			},
		]
	);
}
add_action( 'rest_api_init', 'belajarpas_register_rest_routes' );

/**
 * Add WP Admin menu to view saved quiz submissions.
 */
function belajarpas_register_admin_menu(): void {
	add_menu_page(
		'Hasil Kuis BelajarPas',
		'BelajarPas Quiz',
		'manage_options',
		'belajarpas-submissions',
		'belajarpas_render_admin_page',
		'dashicons-welcome-learn-more',
		30
	);
}
add_action( 'admin_menu', 'belajarpas_register_admin_menu' );

/**
 * Render the WP Admin submissions table.
 */
function belajarpas_render_admin_page(): void {
	global $wpdb;
	belajarpas_ensure_submissions_table();

	$table_name = $wpdb->prefix . 'belajarpas_submissions';
	$rows       = $wpdb->get_results( "SELECT id, name, email, score, tier_title, created_at FROM {$table_name} ORDER BY id DESC LIMIT 100" );

	echo '<div class="wrap"><h1>Hasil Kuis BelajarPas</h1>';
	echo '<p>Daftar peserta yang sudah menyelesaikan kuis 8 pertanyaan dan mengisi nama &amp; email.</p>';
	echo '<table class="widefat striped"><thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Skor</th><th>Kategori</th><th>Waktu</th></tr></thead><tbody>';

	if ( empty( $rows ) ) {
		echo '<tr><td colspan="6">Belum ada data peserta.</td></tr>';
	} else {
		foreach ( $rows as $row ) {
			printf(
				'<tr><td>%d</td><td>%s</td><td>%s</td><td><strong>%d / 32</strong></td><td>%s</td><td>%s</td></tr>',
				(int) $row->id,
				esc_html( $row->name ),
				esc_html( $row->email ),
				(int) $row->score,
				esc_html( $row->tier_title ),
				esc_html( $row->created_at )
			);
		}
	}

	echo '</tbody></table></div>';
}
