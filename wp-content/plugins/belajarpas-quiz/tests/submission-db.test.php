<?php
// wp-content/plugins/belajarpas-quiz/tests/submission-db.test.php
define('WP_USE_THEMES', false);
require_once '/var/www/html/belajarpas/wp-load.php';

assert(function_exists('belajarpas_ensure_submissions_table'), 'belajarpas_ensure_submissions_table must exist');
assert(function_exists('belajarpas_save_submission'), 'belajarpas_save_submission must exist');

global $wpdb;
$table = $wpdb->prefix . 'belajarpas_submissions';
belajarpas_ensure_submissions_table();

$exists = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $table));
assert($exists === $table, 'Submissions table must exist in WordPress DB');

$id = belajarpas_save_submission([
    'name'      => 'Test User',
    'email'     => 'test@example.com',
    'score'     => 24,
    'tierId'    => 'adaptif',
    'tierTitle' => 'Pembelajar Adaptif',
    'answers'   => [1 => 3, 2 => 3, 3 => 3, 4 => 3, 5 => 3, 6 => 3, 7 => 3, 8 => 3],
]);
assert(is_int($id) && $id > 0, 'belajarpas_save_submission must return inserted row ID');

// Clean up test row
$wpdb->delete($table, ['id' => $id], ['%d']);
echo "PASS: submission-db\n";
