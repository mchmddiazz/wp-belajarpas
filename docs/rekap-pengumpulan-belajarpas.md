# Rekap Pengerjaan Tugas 3A — Mini Aplikasi BelajarPas (WordPress + Elementor)

Dokumen ini disusun sebagai bahan pengumpulan tugas **3A. Bikin aplikasinya (wajib)** untuk aplikasi mini **BelajarPas**.

---

## 1. Tools yang Dipakai
- **AI Coding Assistant:** Antigravity CLI (model `Gemini Hydrogen (Medium)`)
- **CMS & Page Builder:** WordPress, Elementor & Elementor Pro
- **Backend & Database:** PHP 8.5, WordPress REST API, MySQL/MariaDB (`wp_belajarpas_submissions`)
- **Frontend:** HTML5, CSS3, Vanilla JavaScript (ES6) + `localStorage`
- **Testing & Version Control:** Node.js (`node --test`), PHP CLI assertions, `curl`, Git

---

## 2. Fitur Utama yang Dibangun
1. **Landing Page Elementor (`http://localhost/belajarpas/`):**
   - **Hero Section** dengan tombol CTA **"Mulai Kuis Sekarang →"**.
   - **Cara Kerja BelajarPas** (3 kolom: Kuis 8 Pertanyaan, Isi Nama & Email, Skor & Tips Singkat).
   - **Hide & Show Quiz:** Bagian kuis (`#kuis-belajarpas`) disembunyikan di awal dan baru muncul dengan animasi halus ketika pengguna mengklik tombol mulai.
2. **Kuis 8 Pertanyaan (*Gaya & Kesiapan Belajar*):**
   - 8 pertanyaan pilihan ganda (A–D, bobot 1–4 poin per opsi, total skor 8–32) dengan progress bar dan tombol *Sebelumnya* / *Lanjut* (tidak bisa lanjut sebelum memilih jawaban).
3. **Formulir Nama & Email (Gate Sebelum Hasil):**
   - Pengguna wajib mengisi **Nama Lengkap** dan **Alamat Email** yang valid sebelum hasil dan tips ditampilkan.
4. **Halaman Hasil & Tips Singkat:**
   - Menampilkan sapaan personal (nama & email), skor (`X / 32`), kategori belajar (*Perlu Fondasi Ritme Belajar*, *Pembelajar Adaptif*, atau *Pembelajar Terstruktur & Siap Gas*), serta **3 tips singkat** yang relevan.
5. **Penyimpanan Data ke Database WordPress:**
   - Hasil submit dikirim ke REST endpoint `POST /index.php/wp-json/belajarpas/v1/submit` dan disimpan ke tabel `wp_belajarpas_submissions` (dapat dilihat di `wp-admin` menu **BelajarPas Quiz**), dengan `localStorage` sebagai cadangan client-side.

---

## 3. Langkah Kerja & Prompt Utama yang Diberikan ke AI

1. **Perencanaan & Konfirmasi Kebutuhan**
   - *Prompt utama:* Meminta dibuatkan landing page WordPress + Elementor berdasarkan soal 3A (*"i want to create landing page in wordpress with elementor based on this question for apply work, could you help me to create?"*) menggunakan alur `writing-plans`.
   - Mengonfirmasi 4 keputusan desain: dipasang di **Front Page**, topik **Gaya & Kesiapan Belajar**, integrasi **Elementor + Custom Plugin Shortcode (`[belajarpas_quiz]`)**, dan validasi form sebelum hasil tampil.
2. **Implementasi Bertahap (TDD / `executing-plans` opsi Native)**
   - Membuat plugin `belajarpas-quiz` berisi data 8 pertanyaan & 3 tier hasil (`includes/quiz-data.php`), engine skor & validasi JS (`assets/js/quiz-engine.js`), UI 3 tahap (`assets/js/quiz-ui.js`), CSS (`assets/css/quiz.css`), serta halaman Elementor sebagai Front Page (`includes/setup-page.php`).
3. **Perbaikan & Pemolesan UI**
   - *Prompt:* *"masih terlihat berantakan, bisa tolong dibuatkan ui yang lebih rapi?"*
   - AI mendiagnosis bahwa `post-26.css` Elementor belum ter-generate karena izin folder cache, lalu me-regenerate CSS Elementor, merapikan grid 3 kolom (`isInner: true`, `content_width: full`), dan menyeragamkan font sans-serif.
4. **Penambahan Fitur Hide/Show Kuis & Penyimpanan Database**
   - *Prompt:* *"apakah bagian quiz ini bisa dibuat hide and show? ketika user klik mulai baru munculkan quiz nya, namun ketika di awal sembunyikan dahulu. lalu untuk hasil dari quiz bisa disimpan ke dalam database tidak?"*
   - AI menambahkan rule hide/show pada `#kuis-belajarpas` yang terbuka saat tombol CTA diklik, serta tabel `wp_belajarpas_submissions`, endpoint REST API, dan halaman admin **BelajarPas Quiz**.

---

## 4. Ringkasan Hasil Pengujian Teknis
- `node --test wp-content/plugins/belajarpas-quiz/tests/quiz-engine.test.js` — **4/4 unit test lulus** (perhitungan skor, batas tier 8–32, blokir lanjut tanpa jawaban, validasi nama & email).
- `data-integrity.test.php`, `shortcode.test.php`, `frontpage.test.php`, `submission-db.test.php` — **semua PASS**.
- Uji endpoint live `POST /index.php/wp-json/belajarpas/v1/submit` — mengembalikan `{"ok":true,"id":3}`.

---

## 5. Checklist Pengumpulan Dokumen
- [ ] **Tautan demo** (jika di-deploy online) dan/atau **2–3 tangkapan layar**:
  1. Tampilan awal Landing Page (Hero + Cara Kerja, kuis masih tersembunyi).
  2. Tampilan Kuis 8 pertanyaan / Form Nama & Email.
  3. Tampilan Halaman Hasil lengkap dengan skor & 3 tips singkat (opsional: tabel *BelajarPas Quiz* di `wp-admin`).
- [x] **Rekap langkah kerja, prompt utama, dan daftar tools** (dokumen ini).
