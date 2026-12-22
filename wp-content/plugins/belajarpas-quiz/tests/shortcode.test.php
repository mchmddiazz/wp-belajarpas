<?php
// wp-content/plugins/belajarpas-quiz/tests/shortcode.test.php
define('WP_USE_THEMES', false);
require_once '/var/www/html/belajarpas/wp-load.php';

assert(shortcode_exists('belajarpas_quiz'), 'Shortcode [belajarpas_quiz] must be registered');
$html = do_shortcode('[belajarpas_quiz]');
assert(strpos($html, 'id="belajarpas-quiz-app"') !== false, 'Must render #belajarpas-quiz-app container');
assert(strpos($html, 'data-config=') !== false, 'Must embed quiz JSON data-config');
echo "PASS: shortcode\n";
