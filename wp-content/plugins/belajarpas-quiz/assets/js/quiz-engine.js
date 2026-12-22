(function (root, factory) {
  if (typeof module === 'object' && module.exports) {
    module.exports = factory();
  } else {
    root.BelajarPasEngine = factory();
  }
}(typeof globalThis !== 'undefined' ? globalThis : this, function () {
  'use strict';

  /**
   * Sum point values from an answers map keyed by question ID.
   * @param {Record<number, number>} answers
   * @returns {number}
   */
  function calculateScore(answers) {
    if (!answers || typeof answers !== 'object') {
      return 0;
    }
    return Object.keys(answers).reduce(function (total, key) {
      var val = Number(answers[key]);
      return total + (Number.isFinite(val) ? val : 0);
    }, 0);
  }

  /**
   * Find the matching result tier for a given score.
   * @param {number} score
   * @param {Array<{minScore: number, maxScore: number}>} tiers
   * @returns {Object|null}
   */
  function getResultTier(score, tiers) {
    if (!Array.isArray(tiers) || tiers.length === 0) {
      return null;
    }
    for (var i = 0; i < tiers.length; i++) {
      if (score >= tiers[i].minScore && score <= tiers[i].maxScore) {
        return tiers[i];
      }
    }
    return score < tiers[0].minScore ? tiers[0] : tiers[tiers.length - 1];
  }

  /**
   * Check whether the participant has selected an answer for the given question ID.
   * @param {number} questionId
   * @param {Record<number, number>} answers
   * @returns {boolean}
   */
  function canAdvanceStep(questionId, answers) {
    if (!answers || typeof answers !== 'object') {
      return false;
    }
    var val = answers[questionId];
    return typeof val === 'number' && Number.isFinite(val) && val > 0;
  }

  /**
   * Validate Name and Email inputs before revealing quiz results.
   * @param {string} name
   * @param {string} email
   * @returns {{ valid: boolean, errors: { name?: string, email?: string } }}
   */
  function validateLeadForm(name, email) {
    var errors = {};
    var trimmedName = typeof name === 'string' ? name.trim() : '';
    var trimmedEmail = typeof email === 'string' ? email.trim() : '';
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (trimmedName.length < 2) {
      errors.name = 'Nama lengkap wajib diisi (minimal 2 karakter).';
    }
    if (!emailPattern.test(trimmedEmail)) {
      errors.email = 'Masukkan alamat email yang valid.';
    }

    return {
      valid: Object.keys(errors).length === 0,
      errors: errors,
    };
  }

  return {
    calculateScore: calculateScore,
    getResultTier: getResultTier,
    canAdvanceStep: canAdvanceStep,
    validateLeadForm: validateLeadForm,
  };
}));
