<?php
// wp-content/plugins/belajarpas-quiz/tests/frontpage.test.php
define('WP_USE_THEMES', false);
require_once '/var/www/html/belajarpas/wp-load.php';

assert(get_option('show_on_front') === 'page', 'Front page must be set to static page');
$front_id = (int) get_option('page_on_front');
assert($front_id > 0, 'page_on_front must be a valid page ID');
$meta = get_post_meta($front_id, '_elementor_edit_mode', true);
assert($meta === 'builder', 'Front page must have Elementor builder mode enabled');
$data = get_post_meta($front_id, '_elementor_data', true);
assert(strpos($data, '[belajarpas_quiz]') !== false, 'Elementor data must embed [belajarpas_quiz]');
echo "PASS: frontpage\n";
