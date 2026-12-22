# BelajarPas Landing Page & Mini Quiz Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build the BelajarPas WordPress landing page in Elementor (as the site Front Page) featuring an embedded 8-question study-habits quiz, a mandatory Name & Email gate form, and a personalized results page with actionable study tips.

**Architecture:** A lightweight custom WordPress plugin (`belajarpas-quiz`) provides the `[belajarpas_quiz]` shortcode, quiz data (8 questions + 3 result tiers with short tips), pure JS scoring/validation engine, and responsive UI with `localStorage` persistence (no database writes required). An Elementor-built Front Page (`page_on_front`) wraps the landing page sections (Hero, Features, Quiz embed, Footer) around the shortcode so the entire page is visually editable in Elementor and immediately live at `http://localhost/belajarpas/`.

**Tech Stack:** WordPress, Elementor & Elementor Pro (already active), PHP 8.5, Vanilla JavaScript (ES6 + Node `node:test` for unit tests), CSS3.

**Spec:** User-uploaded assignment brief (Soal 3A "Bikin aplikasinya (wajib)") + user-confirmed choices: Front Page at `http://localhost/belajarpas/`, topic "Gaya & Kesiapan Belajar / Study Habits", Elementor Page + Custom Plugin Shortcode, client-side Name & Email handling (`localStorage`).

## Global Constraints

- Exact 8 quiz questions (`count($questions) === 8`) focused on Gaya & Kesiapan Belajar (Study Habits).
- Mandatory Name & Email form must be completed and validated **before** the quiz result is displayed.
- Result view must display the participant's score/category and concise actionable tips ("tips singkat").
- No login and no database persistence required; client-side state (`localStorage`) is used for Name & Email.
- Landing page must be built with Elementor and set as the WordPress Front Page (`http://localhost/belajarpas/`).

## Review Focus

- Submitting the Name & Email gate with whitespace-only name or malformed email (e.g. `test@`, `@domain.com`) must be rejected with an inline error and never reveal results. *(Pinned in Task 2: `test_validateLeadForm_rejects_invalid_inputs`)*
- Attempting to advance past any of the 8 quiz questions without selecting an option must be blocked so partial answers cannot skew scoring. *(Pinned in Task 2: `test_canAdvanceStep_requires_selected_answer`)*
- Boundary scores (minimum `8`, tier cutoffs `16`/`17` and `24`/`25`, maximum `32`) must map deterministically to the 3 result tiers without undefined gaps. *(Pinned in Task 2: `test_getResultTier_boundary_scores`)*
- Directly calling or rendering `[belajarpas_quiz]` inside Elementor's Shortcode widget must output valid, non-empty HTML with escaped JSON config and zero PHP notices/warnings. *(Pinned in Task 3: `shortcode.test.php`)*
- Reloading or revisiting `http://localhost/belajarpas/` after Elementor CSS generation must return HTTP 200 with both Elementor layout markup and `#belajarpas-quiz-app` present. *(Pinned in Task 5: live HTTP verification)*

---

### Task 1: Scaffold Custom Plugin & Quiz Data (8 Questions + Result Tiers)

**Files:**
- Create: `wp-content/plugins/belajarpas-quiz/belajarpas-quiz.php`
- Create: `wp-content/plugins/belajarpas-quiz/includes/quiz-data.php`
- Test: `wp-content/plugins/belajarpas-quiz/tests/data-integrity.test.php`

**Interfaces:**
- Produces: `belajarpas_get_quiz_data(): array` returning `['questions' => array, 'tiers' => array]` where each question has `id` (int 1..8), `text` (string), `options` (4 items of `['label' => string, 'points' => int 1..4]`), and each tier has `id` (string), `minScore` (int), `maxScore` (int), `title` (string), `summary` (string), `tips` (array of 3 strings).

- [ ] **Step 1: Write the failing PHP data integrity test**

```php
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
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php -d zend.assertions=1 -d assert.exception=1 wp-content/plugins/belajarpas-quiz/tests/data-integrity.test.php`
Expected: FAIL with "Failed opening required .../includes/quiz-data.php"

- [ ] **Step 3: Implement `belajarpas_get_quiz_data()` in `wp-content/plugins/belajarpas-quiz/includes/quiz-data.php` and plugin header in `wp-content/plugins/belajarpas-quiz/belajarpas-quiz.php`**

Define 8 Indonesian study-habit questions (fokus belajar, manajemen waktu, cara mencatat, menghadapi materi sulit, lingkungan belajar, review materi, target belajar, evaluasi diri) with 4 options (`points` 1–4) and 3 tiers covering `8–16` ("Perlu Fondasi Ritme Belajar"), `17–24` ("Pembelajar Adaptif"), and `25–32` ("Pembelajar Terstruktur & Siap Gas"), each with 3 concise tips. Add standard WordPress plugin header in `belajarpas-quiz.php` with `ABSPATH` guard.

- [ ] **Step 4: Run test to verify it passes**

Run: `php -d zend.assertions=1 -d assert.exception=1 wp-content/plugins/belajarpas-quiz/tests/data-integrity.test.php`
Expected: `PASS: data-integrity`

- [ ] **Step 5: Commit**

```bash
git add wp-content/plugins/belajarpas-quiz/belajarpas-quiz.php wp-content/plugins/belajarpas-quiz/includes/quiz-data.php wp-content/plugins/belajarpas-quiz/tests/data-integrity.test.php
git commit -m "feat(plugin): scaffold belajarpas-quiz with 8-question study habits data"
```

---

### Task 2: Build Pure JS Quiz Scoring, Step & Form Validation Engine

**Files:**
- Create: `wp-content/plugins/belajarpas-quiz/assets/js/quiz-engine.js`
- Test: `wp-content/plugins/belajarpas-quiz/tests/quiz-engine.test.js`

**Interfaces:**
- Consumes: `tiers` array structure from Task 1 (`minScore`, `maxScore`, `title`, `summary`, `tips`).
- Produces: UMD/CommonJS + browser-global (`window.BelajarPasEngine`) exporting:
  - `calculateScore(answers: Record<number, number>): number`
  - `getResultTier(score: number, tiers: Array): Object`
  - `canAdvanceStep(questionId: number, answers: Record<number, number>): boolean`
  - `validateLeadForm(name: string, email: string): { valid: boolean, errors: { name?: string, email?: string } }`

- [ ] **Step 1: Write the failing unit tests**

```javascript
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
```

- [ ] **Step 2: Run test to verify it fails**

Run: `node --test wp-content/plugins/belajarpas-quiz/tests/quiz-engine.test.js`
Expected: FAIL with "Cannot find module '../assets/js/quiz-engine.js'"

- [ ] **Step 3: Implement `quiz-engine.js` with UMD export (`module.exports` + `window.BelajarPasEngine`)**

Implement `calculateScore`, `getResultTier`, `canAdvanceStep`, and `validateLeadForm` cleanly without external dependencies.

- [ ] **Step 4: Run test to verify it passes**

Run: `node --test wp-content/plugins/belajarpas-quiz/tests/quiz-engine.test.js`
Expected: 4 passing tests, 0 failures.

- [ ] **Step 5: Commit**

```bash
git add wp-content/plugins/belajarpas-quiz/assets/js/quiz-engine.js wp-content/plugins/belajarpas-quiz/tests/quiz-engine.test.js
git commit -m "feat(plugin): add pure JS quiz scoring and lead form validation engine"
```

---

### Task 3: Shortcode Registration, Asset Enqueuing & Interactive Quiz UI

**Files:**
- Modify: `wp-content/plugins/belajarpas-quiz/belajarpas-quiz.php`
- Create: `wp-content/plugins/belajarpas-quiz/assets/js/quiz-ui.js`
- Create: `wp-content/plugins/belajarpas-quiz/assets/css/quiz.css`
- Test: `wp-content/plugins/belajarpas-quiz/tests/shortcode.test.php`

**Interfaces:**
- Consumes: `belajarpas_get_quiz_data()` (Task 1) and `window.BelajarPasEngine` (Task 2).
- Produces: WordPress shortcode `[belajarpas_quiz]` rendering `<div id="belajarpas-quiz-app" data-config="...">...</div>` and enqueuing `belajarpas-quiz-css`, `belajarpas-quiz-engine`, and `belajarpas-quiz-ui`.

- [ ] **Step 1: Write the failing shortcode integration test**

```php
<?php
// wp-content/plugins/belajarpas-quiz/tests/shortcode.test.php
define('WP_USE_THEMES', false);
require_once '/var/www/html/belajarpas/wp-load.php';

assert(shortcode_exists('belajarpas_quiz'), 'Shortcode [belajarpas_quiz] must be registered');
$html = do_shortcode('[belajarpas_quiz]');
assert(strpos($html, 'id="belajarpas-quiz-app"') !== false, 'Must render #belajarpas-quiz-app container');
assert(strpos($html, 'data-config=') !== false, 'Must embed quiz JSON data-config');
echo "PASS: shortcode\n";
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php -d zend.assertions=1 -d assert.exception=1 wp-content/plugins/belajarpas-quiz/tests/shortcode.test.php`
Expected: FAIL with "Shortcode [belajarpas_quiz] must be registered"

- [ ] **Step 3: Implement shortcode, asset enqueuing, `quiz-ui.js`, and `quiz.css`, then activate plugin**

- In `belajarpas-quiz.php`: register `[belajarpas_quiz]` via `add_shortcode`, enqueue `quiz.css`, `quiz-engine.js`, and `quiz-ui.js` when shortcode is rendered (or on frontend), and output `#belajarpas-quiz-app` with `esc_attr( wp_json_encode( belajarpas_get_quiz_data() ) )`.
- In `quiz-ui.js`: mount 3-stage interactive flow:
  1. **Quiz Stage (1..8):** progress indicator (`Pertanyaan X dari 8`), 4 clickable option cards, Back & Next buttons (Next disabled until selected).
  2. **Lead Gate Stage:** Name (`Nama Lengkap`) and Email (`Alamat Email`) inputs with inline validation errors, saved to `localStorage.setItem('belajarpas_lead', JSON.stringify({ name, email, score, tierId, completedAt }))` before transitioning to Result.
  3. **Result Stage:** Personalized greeting (`Halo, {name}!`), score badge (`{score} / 32`), tier title & summary, 3 actionable short tips list, and "Ulangi Kuis" reset button.
- In `quiz.css`: clean, responsive card layout, high-contrast buttons, focus states, mobile-friendly spacing.
- Activate `belajarpas-quiz/belajarpas-quiz.php` in WordPress active plugins option via PHP CLI.

- [ ] **Step 4: Run test to verify it passes**

Run: `php -d zend.assertions=1 -d assert.exception=1 wp-content/plugins/belajarpas-quiz/tests/shortcode.test.php`
Expected: `PASS: shortcode`

- [ ] **Step 5: Commit**

```bash
git add wp-content/plugins/belajarpas-quiz/
git commit -m "feat(plugin): implement [belajarpas_quiz] shortcode, UI controller, and styles"
```

---

### Task 4: Create Elementor Landing Page & Set as WordPress Front Page

**Files:**
- Create: `wp-content/plugins/belajarpas-quiz/includes/setup-page.php` (idempotent setup script/helper)
- Test: `wp-content/plugins/belajarpas-quiz/tests/frontpage.test.php`

**Interfaces:**
- Consumes: `[belajarpas_quiz]` shortcode (Task 3) and Elementor's `_elementor_data` JSON schema (`container` + `heading`, `text-editor`, `button`, `shortcode` widgets).
- Produces: Published Elementor page `"BelajarPas - Temukan Gaya Belajar yang Pas"` set as `page_on_front` (`show_on_front = 'page'`).

- [ ] **Step 1: Write the failing Front Page test**

```php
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
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php -d zend.assertions=1 -d assert.exception=1 wp-content/plugins/belajarpas-quiz/tests/frontpage.test.php`
Expected: FAIL with "Front page must be set to static page"

- [ ] **Step 3: Create and run `setup-page.php` to build the Elementor Landing Page and set Front Page**

Build a clean 4-section Elementor layout (`elementor_canvas` template so there is no theme clutter):
1. **Hero Section:** Badge `"Kuis Gratis • 2 Menit"`, Headline `"Temukan Gaya & Ritme Belajar yang Pas untukmu"`, subheadline, and CTA button `"Mulai Kuis Sekarang"` linking to `#kuis-belajarpas`.
2. **Keunggulan / Cara Kerja Section:** 3-column Flexbox container explaining: (1) 8 Pertanyaan Ringkas, (2) Isi Nama & Email, (3) Dapat Skor & Tips Praktis.
3. **Quiz Section (`#kuis-belajarpas`):** Elementor `shortcode` widget containing `[belajarpas_quiz]`.
4. **Footer Section:** Simple `"© 2026 BelajarPas — Mini App Kuis Gaya Belajar"`.
Set `_elementor_edit_mode = 'builder'`, `_elementor_template_type = 'wp-page'`, `_wp_page_template = 'elementor_canvas'`, update `show_on_front = 'page'` and `page_on_front = $page_id`, and clear Elementor CSS cache (`\Elementor\Plugin::$instance->files_manager->clear_cache()`).

- [ ] **Step 4: Run test to verify it passes**

Run: `php -d zend.assertions=1 -d assert.exception=1 wp-content/plugins/belajarpas-quiz/tests/frontpage.test.php`
Expected: `PASS: frontpage`

- [ ] **Step 5: Commit**

```bash
git add wp-content/plugins/belajarpas-quiz/includes/setup-page.php wp-content/plugins/belajarpas-quiz/tests/frontpage.test.php
git commit -m "feat(elementor): create BelajarPas landing page and configure as front page"
```

---

### Task 5: End-to-End Verification (All Tests + Live HTTP Check)

**Files:**
- Verify: `http://localhost/belajarpas/` and all unit/integration tests.

- [ ] **Step 1: Run all automated JS & PHP tests**

Run:
```bash
node --test wp-content/plugins/belajarpas-quiz/tests/quiz-engine.test.js && \
php -d zend.assertions=1 -d assert.exception=1 wp-content/plugins/belajarpas-quiz/tests/data-integrity.test.php && \
php -d zend.assertions=1 -d assert.exception=1 wp-content/plugins/belajarpas-quiz/tests/shortcode.test.php && \
php -d zend.assertions=1 -d assert.exception=1 wp-content/plugins/belajarpas-quiz/tests/frontpage.test.php
```
Expected: All 4 test suites pass with 0 failures.

- [ ] **Step 2: Verify live HTTP response on `http://localhost/belajarpas/`**

Run:
```bash
curl -sS -i http://localhost/belajarpas/ | grep -E "HTTP/|belajarpas-quiz-app|Temukan Gaya|elementor" | head -n 15
```
Expected: `HTTP/1.1 200 OK`, Elementor markup, Hero headline, and `id="belajarpas-quiz-app"` all present in the rendered HTML.

- [ ] **Step 3: Verify git status is clean**

Run: `git status -s`
Expected: Clean working tree (or only expected plan doc if not yet committed).
