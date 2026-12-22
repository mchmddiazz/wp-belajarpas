(function () {
  'use strict';

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function initQuiz(rootEl) {
    var raw = rootEl.getAttribute('data-config');
    var config;
    try {
      config = JSON.parse(raw || '{}');
    } catch (e) {
      rootEl.innerHTML = '<p class="bp-error">Gagal memuat data kuis.</p>';
      return;
    }

    var questions = Array.isArray(config.questions) ? config.questions : [];
    var tiers = Array.isArray(config.tiers) ? config.tiers : [];
    var submitUrl = typeof config.submitUrl === 'string' ? config.submitUrl : '';
    var engine = window.BelajarPasEngine;

    if (!engine || questions.length === 0 || tiers.length === 0) {
      rootEl.innerHTML = '<p class="bp-error">Konfigurasi kuis tidak lengkap.</p>';
      return;
    }

    var state = {
      stage: 'quiz', // 'quiz' | 'gate' | 'result'
      currentIndex: 0,
      answers: {},
      lead: { name: '', email: '' },
      errors: {},
    };

    try {
      var saved = window.localStorage.getItem('belajarpas_lead');
      if (saved) {
        var parsed = JSON.parse(saved);
        if (parsed && parsed.name && parsed.email) {
          state.lead.name = parsed.name;
          state.lead.email = parsed.email;
        }
      }
    } catch (e) {
      // Ignore storage access errors in private browsing.
    }

    function render() {
      if (state.stage === 'quiz') {
        renderQuizStage();
      } else if (state.stage === 'gate') {
        renderGateStage();
      } else {
        renderResultStage();
      }
    }

    function renderQuizStage() {
      var q = questions[state.currentIndex];
      var total = questions.length;
      var pct = Math.round(((state.currentIndex + 1) / total) * 100);
      var selectedPoints = state.answers[q.id];
      var canAdvance = engine.canAdvanceStep(q.id, state.answers);
      var isLast = state.currentIndex === total - 1;

      var optionsHtml = q.options
        .map(function (opt, idx) {
          var isSelected = selectedPoints === opt.points;
          return (
            '<button type="button" class="bp-option' +
            (isSelected ? ' is-selected' : '') +
            '" data-points="' +
            opt.points +
            '" aria-pressed="' +
            (isSelected ? 'true' : 'false') +
            '">' +
            '<span class="bp-option-letter">' +
            String.fromCharCode(65 + idx) +
            '</span>' +
            '<span class="bp-option-text">' +
            escapeHtml(opt.label) +
            '</span>' +
            '</button>'
          );
        })
        .join('');

      rootEl.innerHTML =
        '<div class="bp-card">' +
        '<div class="bp-progress-row">' +
        '<span class="bp-step-label">Pertanyaan ' +
        (state.currentIndex + 1) +
        ' dari ' +
        total +
        '</span>' +
        '<span class="bp-step-pct">' +
        pct +
        '%</span>' +
        '</div>' +
        '<div class="bp-progress-track"><div class="bp-progress-fill" style="width:' +
        pct +
        '%"></div></div>' +
        '<h3 class="bp-question-title">' +
        escapeHtml(q.text) +
        '</h3>' +
        '<div class="bp-options-grid">' +
        optionsHtml +
        '</div>' +
        '<div class="bp-actions">' +
        '<button type="button" class="bp-btn bp-btn-secondary" data-action="prev"' +
        (state.currentIndex === 0 ? ' disabled' : '') +
        '>Sebelumnya</button>' +
        '<button type="button" class="bp-btn bp-btn-primary" data-action="next"' +
        (canAdvance ? '' : ' disabled') +
        '>' +
        (isLast ? 'Lihat Hasil →' : 'Lanjut →') +
        '</button>' +
        '</div>' +
        '</div>';

      rootEl.querySelectorAll('.bp-option').forEach(function (btn) {
        btn.addEventListener('click', function () {
          state.answers[q.id] = Number(btn.getAttribute('data-points'));
          render();
        });
      });

      var prevBtn = rootEl.querySelector('[data-action="prev"]');
      if (prevBtn) {
        prevBtn.addEventListener('click', function () {
          if (state.currentIndex > 0) {
            state.currentIndex -= 1;
            render();
          }
        });
      }

      var nextBtn = rootEl.querySelector('[data-action="next"]');
      if (nextBtn) {
        nextBtn.addEventListener('click', function () {
          if (!engine.canAdvanceStep(q.id, state.answers)) {
            return;
          }
          if (isLast) {
            state.stage = 'gate';
          } else {
            state.currentIndex += 1;
          }
          render();
        });
      }
    }

    function renderGateStage() {
      rootEl.innerHTML =
        '<div class="bp-card bp-gate-card">' +
        '<div class="bp-badge">Langkah Terakhir</div>' +
        '<h3 class="bp-question-title">Masukkan Nama & Email untuk Melihat Hasilmu</h3>' +
        '<p class="bp-subtitle">Kami akan menampilkan analisis gaya belajar dan tips singkat khusus untukmu.</p>' +
        '<form class="bp-form" novalidate>' +
        '<div class="bp-field">' +
        '<label for="bp-name">Nama Lengkap</label>' +
        '<input id="bp-name" name="name" type="text" placeholder="Contoh: Raka Pratama" value="' +
        escapeHtml(state.lead.name) +
        '" required />' +
        (state.errors.name ? '<span class="bp-field-error">' + escapeHtml(state.errors.name) + '</span>' : '') +
        '</div>' +
        '<div class="bp-field">' +
        '<label for="bp-email">Alamat Email</label>' +
        '<input id="bp-email" name="email" type="email" placeholder="nama@email.com" value="' +
        escapeHtml(state.lead.email) +
        '" required />' +
        (state.errors.email ? '<span class="bp-field-error">' + escapeHtml(state.errors.email) + '</span>' : '') +
        '</div>' +
        '<div class="bp-actions">' +
        '<button type="button" class="bp-btn bp-btn-secondary" data-action="back-to-quiz">← Kembali ke Kuis</button>' +
        '<button type="submit" class="bp-btn bp-btn-primary">Tampilkan Hasil Saya</button>' +
        '</div>' +
        '</form>' +
        '</div>';

      var backBtn = rootEl.querySelector('[data-action="back-to-quiz"]');
      if (backBtn) {
        backBtn.addEventListener('click', function () {
          state.stage = 'quiz';
          state.errors = {};
          render();
        });
      }

      var form = rootEl.querySelector('.bp-form');
      if (form) {
        form.addEventListener('submit', function (e) {
          e.preventDefault();
          var nameVal = rootEl.querySelector('#bp-name').value;
          var emailVal = rootEl.querySelector('#bp-email').value;
          state.lead.name = nameVal;
          state.lead.email = emailVal;

          var validation = engine.validateLeadForm(nameVal, emailVal);
          if (!validation.valid) {
            state.errors = validation.errors;
            render();
            return;
          }

          state.errors = {};
          var score = engine.calculateScore(state.answers);
          var tier = engine.getResultTier(score, tiers);
          var cleanName = nameVal.trim();
          var cleanEmail = emailVal.trim();

          try {
            window.localStorage.setItem(
              'belajarpas_lead',
              JSON.stringify({
                name: cleanName,
                email: cleanEmail,
                score: score,
                tierId: tier ? tier.id : '',
                completedAt: new Date().toISOString(),
              })
            );
          } catch (err) {
            // Ignore storage errors.
          }

          var submitBtn = form.querySelector('button[type="submit"]');
          if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Menyimpan hasil...';
          }

          var finish = function () {
            state.stage = 'result';
            render();
          };

          if (submitUrl && typeof window.fetch === 'function') {
            window
              .fetch(submitUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                  name: cleanName,
                  email: cleanEmail,
                  score: score,
                  tierId: tier ? tier.id : '',
                  tierTitle: tier ? tier.title : '',
                  answers: state.answers,
                }),
              })
              .then(finish)
              .catch(finish);
          } else {
            finish();
          }
        });
      }
    }

    function renderResultStage() {
      var score = engine.calculateScore(state.answers);
      var maxScore = questions.length * 4;
      var tier = engine.getResultTier(score, tiers);
      var tipsHtml = (tier && Array.isArray(tier.tips) ? tier.tips : [])
        .map(function (tip) {
          return '<li>' + escapeHtml(tip) + '</li>';
        })
        .join('');

      rootEl.innerHTML =
        '<div class="bp-card bp-result-card">' +
        '<div class="bp-result-header">' +
        '<div class="bp-badge bp-badge-success">Hasil BelajarPas</div>' +
        '<div class="bp-score-pill">Skor: <strong>' +
        score +
        '</strong> / ' +
        maxScore +
        '</div>' +
        '</div>' +
        '<p class="bp-greeting">Halo, <strong>' +
        escapeHtml(state.lead.name.trim()) +
        '</strong> (' +
        escapeHtml(state.lead.email.trim()) +
        ')</p>' +
        '<h3 class="bp-result-title">' +
        escapeHtml(tier ? tier.title : '') +
        '</h3>' +
        '<p class="bp-result-summary">' +
        escapeHtml(tier ? tier.summary : '') +
        '</p>' +
        '<div class="bp-tips-box">' +
        '<h4>Tips Singkat untuk Kamu:</h4>' +
        '<ul class="bp-tips-list">' +
        tipsHtml +
        '</ul>' +
        '</div>' +
        '<div class="bp-actions bp-actions-center">' +
        '<button type="button" class="bp-btn bp-btn-secondary" data-action="retake">Ulangi Kuis</button>' +
        '</div>' +
        '</div>';

      var retakeBtn = rootEl.querySelector('[data-action="retake"]');
      if (retakeBtn) {
        retakeBtn.addEventListener('click', function () {
          state.stage = 'quiz';
          state.currentIndex = 0;
          state.answers = {};
          state.errors = {};
          render();
        });
      }
    }

    render();
  }

  function openQuizSection() {
    document.body.classList.add('bp-quiz-open');
    var quizSection = document.getElementById('kuis-belajarpas');
    if (quizSection) {
      quizSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    var rootEl = document.getElementById('belajarpas-quiz-app');
    if (rootEl) {
      initQuiz(rootEl);
    }

    if (window.location.hash === '#kuis-belajarpas') {
      openQuizSection();
    }

    document.querySelectorAll('a[href="#kuis-belajarpas"], a[href$="#kuis-belajarpas"]').forEach(function (link) {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        openQuizSection();
      });
    });
  });
})();
