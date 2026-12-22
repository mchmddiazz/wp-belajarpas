<?php
/**
 * Idempotent setup script to create the BelajarPas Elementor Landing Page
 * and configure it as the WordPress Front Page.
 */

if ( php_sapi_name() !== 'cli' && ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'ABSPATH' ) ) {
	define( 'WP_USE_THEMES', false );
	require_once '/var/www/html/belajarpas/wp-load.php';
}

/**
 * Build Elementor container/widget JSON structure for the BelajarPas landing page.
 *
 * @return array<int, array<string, mixed>>
 */
function belajarpas_build_elementor_layout(): array {
	return [
		// 1. Hero Section
		[
			'id'       => 'bpHero01',
			'elType'   => 'container',
			'settings' => [
				'content_width'            => 'boxed',
				'boxed_width'              => [ 'unit' => 'px', 'size' => 880 ],
				'flex_direction'           => 'column',
				'flex_align_items'         => 'center',
				'flex_gap'                 => [ 'unit' => 'px', 'size' => 18, 'column' => '18', 'row' => '18' ],
				'background_background'    => 'gradient',
				'background_color'         => '#EEF2FF',
				'background_color_b'       => '#F8FAFC',
				'background_gradient_angle'=> [ 'unit' => 'deg', 'size' => 180 ],
				'padding'                  => [ 'unit' => 'px', 'top' => '80', 'right' => '24', 'bottom' => '68', 'left' => '24', 'isLinked' => false ],
			],
			'elements' => [
				[
					'id'         => 'bpHeroBadge',
					'elType'     => 'widget',
					'widgetType' => 'text-editor',
					'settings'   => [
						'editor' => '<p style="text-align:center;margin:0;"><span style="display:inline-block;background:#E0E7FF;color:#4338CA;font-weight:700;font-size:13px;padding:6px 14px;border-radius:999px;">Kuis Gratis • 2 Menit • Tanpa Login</span></p>',
					],
				],
				[
					'id'         => 'bpHeroTitle',
					'elType'     => 'widget',
					'widgetType' => 'heading',
					'settings'   => [
						'title'            => 'Temukan Gaya & Ritme Belajar yang Pas untukmu',
						'header_size'      => 'h1',
						'align'            => 'center',
						'title_color'      => '#0F172A',
						'typography_typography' => 'custom',
						'typography_font_size'  => [ 'unit' => 'px', 'size' => 42 ],
						'typography_font_weight'=> '800',
						'typography_line_height'=> [ 'unit' => 'em', 'size' => 1.2 ],
					],
				],
				[
					'id'         => 'bpHeroSub',
					'elType'     => 'widget',
					'widgetType' => 'text-editor',
					'settings'   => [
						'editor' => '<p style="text-align:center;max-width:640px;margin:0 auto;color:#475569;font-size:17px;line-height:1.6;">Jawab 8 pertanyaan singkat seputar kebiasaan belajarmu, isi nama &amp; email, lalu dapatkan skor kesiapan belajar lengkap dengan tips praktis yang bisa langsung kamu terapkan.</p>',
					],
				],
				[
					'id'         => 'bpHeroBtn',
					'elType'     => 'widget',
					'widgetType' => 'button',
					'settings'   => [
						'text'               => 'Mulai Kuis Sekarang →',
						'link'               => [ 'url' => '#kuis-belajarpas', 'is_external' => false, 'nofollow' => false ],
						'align'              => 'center',
						'background_color'   => '#4F46E5',
						'button_text_color'  => '#FFFFFF',
						'border_radius'      => [ 'unit' => 'px', 'top' => '12', 'right' => '12', 'bottom' => '12', 'left' => '12', 'isLinked' => true ],
						'text_padding'       => [ 'unit' => 'px', 'top' => '16', 'right' => '28', 'bottom' => '16', 'left' => '28', 'isLinked' => false ],
						'typography_typography' => 'custom',
						'typography_font_size'  => [ 'unit' => 'px', 'size' => 16 ],
						'typography_font_weight'=> '700',
					],
				],
			],
		],
		// 2. Cara Kerja / Fitur Section (3 Columns)
		[
			'id'       => 'bpFeatWrap',
			'elType'   => 'container',
			'settings' => [
				'content_width'        => 'boxed',
				'boxed_width'          => [ 'unit' => 'px', 'size' => 1040 ],
				'flex_direction'       => 'column',
				'flex_gap'             => [ 'unit' => 'px', 'size' => 28, 'column' => '28', 'row' => '28' ],
				'background_background'=> 'classic',
				'background_color'     => '#FFFFFF',
				'padding'              => [ 'unit' => 'px', 'top' => '56', 'right' => '24', 'bottom' => '48', 'left' => '24', 'isLinked' => false ],
			],
			'elements' => [
				[
					'id'         => 'bpFeatHeading',
					'elType'     => 'widget',
					'widgetType' => 'heading',
					'settings'   => [
						'title'       => 'Cara Kerja BelajarPas',
						'header_size' => 'h2',
						'align'       => 'center',
						'title_color' => '#0F172A',
						'typography_typography' => 'custom',
						'typography_font_size'  => [ 'unit' => 'px', 'size' => 28 ],
						'typography_font_weight'=> '700',
					],
				],
				[
					'id'       => 'bpFeatRow',
					'elType'   => 'container',
					'isInner'  => true,
					'settings' => [
						'content_width'  => 'full',
						'flex_direction' => 'row',
						'flex_justify_content' => 'space-between',
						'flex_wrap'      => 'wrap',
						'flex_gap'       => [ 'unit' => 'px', 'size' => 20, 'column' => '20', 'row' => '20' ],
					],
					'elements' => [
						[
							'id'       => 'bpFeatCard1',
							'elType'   => 'container',
							'isInner'  => true,
							'settings' => [
								'content_width'         => 'full',
								'width'                 => [ 'unit' => '%', 'size' => 31 ],
								'width_mobile'          => [ 'unit' => '%', 'size' => 100 ],
								'background_background' => 'classic',
								'background_color'      => '#F8FAFC',
								'border_border'         => 'solid',
								'border_width'          => [ 'unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true ],
								'border_color'          => '#E2E8F0',
								'border_radius'         => [ 'unit' => 'px', 'top' => '14', 'right' => '14', 'bottom' => '14', 'left' => '14', 'isLinked' => true ],
								'padding'               => [ 'unit' => 'px', 'top' => '24', 'right' => '20', 'bottom' => '24', 'left' => '20', 'isLinked' => false ],
							],
							'elements' => [
								[
									'id'         => 'bpFeatText1',
									'elType'     => 'widget',
									'widgetType' => 'text-editor',
									'settings'   => [
										'editor' => '<h3 style="margin:0 0 8px;font-size:18px;color:#0F172A;">1. Kuis 8 Pertanyaan</h3><p style="margin:0;color:#475569;font-size:14.5px;line-height:1.55;">Pertanyaan praktis seputar fokus, jadwal, cara mencatat, dan evaluasi belajarmu.</p>',
									],
								],
							],
						],
						[
							'id'       => 'bpFeatCard2',
							'elType'   => 'container',
							'isInner'  => true,
							'settings' => [
								'content_width'         => 'full',
								'width'                 => [ 'unit' => '%', 'size' => 31 ],
								'width_mobile'          => [ 'unit' => '%', 'size' => 100 ],
								'background_background' => 'classic',
								'background_color'      => '#F8FAFC',
								'border_border'         => 'solid',
								'border_width'          => [ 'unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true ],
								'border_color'          => '#E2E8F0',
								'border_radius'         => [ 'unit' => 'px', 'top' => '14', 'right' => '14', 'bottom' => '14', 'left' => '14', 'isLinked' => true ],
								'padding'               => [ 'unit' => 'px', 'top' => '24', 'right' => '20', 'bottom' => '24', 'left' => '20', 'isLinked' => false ],
							],
							'elements' => [
								[
									'id'         => 'bpFeatText2',
									'elType'     => 'widget',
									'widgetType' => 'text-editor',
									'settings'   => [
										'editor' => '<h3 style="margin:0 0 8px;font-size:18px;color:#0F172A;">2. Isi Nama &amp; Email</h3><p style="margin:0;color:#475569;font-size:14.5px;line-height:1.55;">Cukup masukkan nama dan email sebelum hasil ditampilkan—tanpa login atau ribet.</p>',
									],
								],
							],
						],
						[
							'id'       => 'bpFeatCard3',
							'elType'   => 'container',
							'isInner'  => true,
							'settings' => [
								'content_width'         => 'full',
								'width'                 => [ 'unit' => '%', 'size' => 31 ],
								'width_mobile'          => [ 'unit' => '%', 'size' => 100 ],
								'background_background' => 'classic',
								'background_color'      => '#F8FAFC',
								'border_border'         => 'solid',
								'border_width'          => [ 'unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true ],
								'border_color'          => '#E2E8F0',
								'border_radius'         => [ 'unit' => 'px', 'top' => '14', 'right' => '14', 'bottom' => '14', 'left' => '14', 'isLinked' => true ],
								'padding'               => [ 'unit' => 'px', 'top' => '24', 'right' => '20', 'bottom' => '24', 'left' => '20', 'isLinked' => false ],
							],
							'elements' => [
								[
									'id'         => 'bpFeatText3',
									'elType'     => 'widget',
									'widgetType' => 'text-editor',
									'settings'   => [
										'editor' => '<h3 style="margin:0 0 8px;font-size:18px;color:#0F172A;">3. Skor &amp; Tips Singkat</h3><p style="margin:0;color:#475569;font-size:14.5px;line-height:1.55;">Langsung lihat profil belajarmu beserta 3 langkah konkret untuk meningkatkan hasil.</p>',
									],
								],
							],
						],
					],
				],
			],
		],
		// 3. Quiz Section
		[
			'id'       => 'bpQuizSec',
			'elType'   => 'container',
			'settings' => [
				'_element_id'          => 'kuis-belajarpas',
				'content_width'        => 'boxed',
				'boxed_width'          => [ 'unit' => 'px', 'size' => 840 ],
				'background_background'=> 'classic',
				'background_color'     => '#F8FAFC',
				'padding'              => [ 'unit' => 'px', 'top' => '56', 'right' => '24', 'bottom' => '64', 'left' => '24', 'isLinked' => false ],
			],
			'elements' => [
				[
					'id'         => 'bpQuizHeading',
					'elType'     => 'widget',
					'widgetType' => 'heading',
					'settings'   => [
						'title'       => 'Kuis Kesiapan Belajar BelajarPas',
						'header_size' => 'h2',
						'align'       => 'center',
						'title_color' => '#0F172A',
						'typography_typography' => 'custom',
						'typography_font_size'  => [ 'unit' => 'px', 'size' => 28 ],
						'typography_font_weight'=> '700',
					],
				],
				[
					'id'         => 'bpQuizShortcode',
					'elType'     => 'widget',
					'widgetType' => 'shortcode',
					'settings'   => [
						'shortcode' => '[belajarpas_quiz]',
					],
				],
			],
		],
		// 4. Footer Section
		[
			'id'       => 'bpFooterSec',
			'elType'   => 'container',
			'settings' => [
				'content_width'        => 'full',
				'background_background'=> 'classic',
				'background_color'     => '#0F172A',
				'padding'              => [ 'unit' => 'px', 'top' => '28', 'right' => '24', 'bottom' => '28', 'left' => '24', 'isLinked' => false ],
			],
			'elements' => [
				[
					'id'         => 'bpFooterTxt',
					'elType'     => 'widget',
					'widgetType' => 'text-editor',
					'settings'   => [
						'editor' => '<p style="text-align:center;color:#94A3B8;font-size:14px;margin:0;">&copy; 2026 BelajarPas — Mini App Kuis Gaya Belajar</p>',
					],
				],
			],
		],
	];
}

/**
 * Create or update the BelajarPas Elementor page and set it as WordPress Front Page.
 *
 * @return int Page ID.
 */
function belajarpas_setup_front_page(): int {
	$slug     = 'belajarpas-landing';
	$existing = get_page_by_path( $slug, OBJECT, 'page' );

	$page_args = [
		'post_title'   => 'BelajarPas - Temukan Gaya Belajar yang Pas',
		'post_name'    => $slug,
		'post_status'  => 'publish',
		'post_type'    => 'page',
		'post_content' => '[belajarpas_quiz]',
	];

	if ( $existing instanceof WP_Post ) {
		$page_args['ID'] = $existing->ID;
		$page_id         = wp_update_post( $page_args, true );
	} else {
		$page_id = wp_insert_post( $page_args, true );
	}

	if ( is_wp_error( $page_id ) ) {
		throw new RuntimeException( $page_id->get_error_message() );
	}

	$elementor_data = wp_json_encode( belajarpas_build_elementor_layout() );

	update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
	update_post_meta( $page_id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.25.0' );
	update_post_meta( $page_id, '_wp_page_template', 'elementor_canvas' );
	update_post_meta( $page_id, '_elementor_data', wp_slash( $elementor_data ) );

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $page_id );

	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	if ( class_exists( '\Elementor\Core\Files\CSS\Post' ) ) {
		\Elementor\Core\Files\CSS\Post::create( (int) $page_id )->update();
	}

	return (int) $page_id;
}

if ( php_sapi_name() === 'cli' && realpath( $_SERVER['SCRIPT_FILENAME'] ?? '' ) === __FILE__ ) {
	$id = belajarpas_setup_front_page();
	echo "Configured BelajarPas Front Page ID: {$id}\n";
}
