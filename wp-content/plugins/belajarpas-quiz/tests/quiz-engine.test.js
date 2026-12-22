// wp-content/plugins/belajarpas-quiz/tests/quiz-engine.test.js
const test = require('node:test');
const assert = require('node:assert/strict');
const engine = require('../assets/js/quiz-engine.js');

const sampleTiers = [
  { id: 'low', minScore: 8, maxScore: 16, title: 'Low', summary: 'S1', tips: ['T1'] },
  { id: 'mid', minScore: 17, maxScore: 24, title: 'Mid', summary: 'S2', tips: ['T2'] },
  { id: 'high', minScore: 25, maxScore: 32, title: 'High', summary: 'S3', tips: ['T3'] },
];

test('test_calculateScore_sums_8_answers', () => {
  const answers = { 1: 2, 2: 3, 3: 4, 4: 1, 5: 2, 6: 3, 7: 4, 8: 1 };
  assert.equal(engine.calculateScore(answers), 20);
});

test('test_getResultTier_boundary_scores', () => {
  assert.equal(engine.getResultTier(8, sampleTiers).id, 'low');
  assert.equal(engine.getResultTier(16, sampleTiers).id, 'low');
  assert.equal(engine.getResultTier(17, sampleTiers).id, 'mid');
  assert.equal(engine.getResultTier(24, sampleTiers).id, 'mid');
  assert.equal(engine.getResultTier(25, sampleTiers).id, 'high');
  assert.equal(engine.getResultTier(32, sampleTiers).id, 'high');
});

test('test_canAdvanceStep_requires_selected_answer', () => {
  assert.equal(engine.canAdvanceStep(1, {}), false);
  assert.equal(engine.canAdvanceStep(1, { 1: 3 }), true);
});

test('test_validateLeadForm_rejects_invalid_inputs', () => {
  const empty = engine.validateLeadForm('   ', 'bad-email');
  assert.equal(empty.valid, false);
  assert.ok(empty.errors.name);
  assert.ok(empty.errors.email);

  const badEmail = engine.validateLeadForm('Budi', 'budi@');
  assert.equal(badEmail.valid, false);
  assert.equal(badEmail.errors.name, undefined);
  assert.ok(badEmail.errors.email);

  const valid = engine.validateLeadForm('Budi Santoso', 'budi@example.com');
  assert.equal(valid.valid, true);
  assert.deepEqual(valid.errors, {});
});
