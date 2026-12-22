<?php
// wp-content/plugins/belajarpas-quiz/tests/data-integrity.test.php
require_once dirname(__DIR__) . '/includes/quiz-data.php';

$data = belajarpas_get_quiz_data();
assert(isset($data['questions']) && count($data['questions']) === 8, 'Must have exactly 8 questions');
foreach ($data['questions'] as $i => $q) {
    assert($q['id'] === $i + 1, 'Question ID must be sequential 1..8');
    assert(count($q['options']) === 4, 'Each question must have 4 options');
    $points = array_column($q['options'], 'points');
    sort($points);
    assert($points === [1, 2, 3, 4], 'Options must award points 1, 2, 3, 4');
}
assert(isset($data['tiers']) && count($data['tiers']) === 3, 'Must have 3 result tiers');
assert($data['tiers'][0]['minScore'] === 8 && $data['tiers'][2]['maxScore'] === 32, 'Score range must cover 8..32');
foreach ($data['tiers'] as $tier) {
    assert(count($tier['tips']) >= 3, 'Each tier must have at least 3 short tips');
}
echo "PASS: data-integrity\n";
