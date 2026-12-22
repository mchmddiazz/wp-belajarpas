<?php
/**
 * Quiz questions and result tiers for BelajarPas.
 */

if ( ! defined( 'ABSPATH' ) && php_sapi_name() !== 'cli' ) {
	exit;
}

/**
 * Return the 8-question BelajarPas study-habits quiz configuration and 3 result tiers.
 *
 * @return array{questions: array<int, array<string, mixed>>, tiers: array<int, array<string, mixed>>}
 */
function belajarpas_get_quiz_data(): array {
	return [
		'questions' => [
			[
				'id'      => 1,
				'text'    => 'Saat mulai sesi belajar baru, bagaimana cara kamu menjaga fokus?',
				'options' => [
					[ 'label' => 'Langsung buka banyak tab dan sering cek notifikasi HP', 'points' => 1 ],
					[ 'label' => 'Belajar sambil sesekali membalas chat jika ada yang masuk', 'points' => 2 ],
					[ 'label' => 'Menyalakan mode senyap dan fokus 25–45 menit sekali duduk', 'points' => 3 ],
					[ 'label' => 'Menggunakan timer (Pomodoro), jauhkan HP, dan punya target sesi', 'points' => 4 ],
				],
			],
			[
				'id'      => 2,
				'text'    => 'Bagaimana kamu mengatur jadwal belajar dalam seminggu?',
				'options' => [
					[ 'label' => 'Belajar hanya saat mepet deadline atau ujian', 'points' => 1 ],
					[ 'label' => 'Belajar kalau sedang ada waktu luang atau mood bagus', 'points' => 2 ],
					[ 'label' => 'Punya jam belajar rutin meski kadang masih bergeser', 'points' => 3 ],
					[ 'label' => 'Punya blok jadwal tetap di kalender dan konsisten dijalani', 'points' => 4 ],
				],
			],
			[
				'id'      => 3,
				'text'    => 'Cara apa yang biasa kamu pakai untuk mencatat materi penting?',
				'options' => [
					[ 'label' => 'Jarang mencatat, cukup membaca atau menonton ulang', 'points' => 1 ],
					[ 'label' => 'Menyalin hampir semua kata dari slide atau buku', 'points' => 2 ],
					[ 'label' => 'Menulis poin-poin utama dengan bahasa sendiri', 'points' => 3 ],
					[ 'label' => 'Membuat ringkasan terstruktur (Cornell/mind map) plus contoh kasus', 'points' => 4 ],
				],
			],
			[
				'id'      => 4,
				'text'    => 'Ketika bertemu topik yang terasa sulit dipahami, apa reaksi pertamamu?',
				'options' => [
					[ 'label' => 'Menutup materi dan menunda ke hari lain', 'points' => 1 ],
					[ 'label' => 'Membaca ulang bagian yang sama berharap langsung paham', 'points' => 2 ],
					[ 'label' => 'Mencari video penjelasan atau contoh lain yang lebih sederhana', 'points' => 3 ],
					[ 'label' => 'Memecah topik jadi sub-bagian kecil lalu menguji diri dengan latihan', 'points' => 4 ],
				],
			],
			[
				'id'      => 5,
				'text'    => 'Seperti apa kondisi lingkungan belajarmu sehari-hari?',
				'options' => [
					[ 'label' => 'Di tempat ramai atau sambil tiduran dengan banyak distraksi', 'points' => 1 ],
					[ 'label' => 'Di meja, tapi masih sering terganggu suara atau barang berantakan', 'points' => 2 ],
					[ 'label' => 'Cukup tenang dengan pencahayaan nyaman dan meja rapi', 'points' => 3 ],
					[ 'label' => 'Area belajar khusus yang ergonomis, tenang, dan bebas distraksi', 'points' => 4 ],
				],
			],
			[
				'id'      => 6,
				'text'    => 'Seberapa sering kamu mengulang (review) materi yang sudah dipelajari?',
				'options' => [
					[ 'label' => 'Hampir tidak pernah diulang setelah selesai dibaca', 'points' => 1 ],
					[ 'label' => 'Mengulang hanya ketika lupa total atau menjelang tes', 'points' => 2 ],
					[ 'label' => 'Mengulang seminggu sekali untuk materi yang dirasa penting', 'points' => 3 ],
					[ 'label' => 'Menerapkan spaced repetition / active recall secara berkala', 'points' => 4 ],
				],
			],
			[
				'id'      => 7,
				'text'    => 'Bagaimana kamu menetapkan target sebelum belajar suatu materi?',
				'options' => [
					[ 'label' => 'Tidak punya target khusus, asal jalan saja', 'points' => 1 ],
					[ 'label' => 'Targetnya sebatas "selesai baca bab ini"', 'points' => 2 ],
					[ 'label' => 'Menentukan output jelas, misal menyelesaikan 5 soal latihan', 'points' => 3 ],
					[ 'label' => 'Menetapkan target spesifik + indikator paham (bisa menjelaskan ulang)', 'points' => 4 ],
				],
			],
			[
				'id'      => 8,
				'text'    => 'Setelah selesai belajar, bagaimana kamu mengevaluasi pemahamanmu?',
				'options' => [
					[ 'label' => 'Tidak melakukan evaluasi, langsung beralih ke aktivitas lain', 'points' => 1 ],
					[ 'label' => 'Merasa sudah paham selama materinya terlihat familiar', 'points' => 2 ],
					[ 'label' => 'Mengerjakan beberapa kuis atau latihan soal singkat', 'points' => 3 ],
					[ 'label' => 'Menjelaskan ulang konsep dengan kata sendiri dan mencatat bagian yang masih lemah', 'points' => 4 ],
				],
			],
		],
		'tiers'     => [
			[
				'id'       => 'fondasi',
				'minScore' => 8,
				'maxScore' => 16,
				'title'    => 'Perlu Fondasi Ritme Belajar',
				'summary'  => 'Kamu masih sering belajar tanpa jadwal atau mudah terdistraksi. Kabar baiknya, perubahan kecil di rutinitas harian akan langsung memberi dampak besar.',
				'tips'     => [
					'Mulai dari sesi pendek 20–25 menit tanpa notifikasi HP (metode Pomodoro) lalu istirahat 5 menit.',
					'Tentukan 1 target kecil yang terukur sebelum membuka materi, misalnya "merangkum 1 sub-bab".',
					'Rapikan satu sudut meja khusus belajar agar otak otomatis masuk ke mode fokus.',
				],
			],
			[
				'id'       => 'adaptif',
				'minScore' => 17,
				'maxScore' => 24,
				'title'    => 'Pembelajar Adaptif',
				'summary'  => 'Kamu sudah punya kebiasaan belajar yang cukup baik dan mampu menyesuaikan diri, hanya perlu konsistensi jadwal serta teknik review yang lebih aktif.',
				'tips'     => [
					'Ganti membaca pasif dengan active recall: tutup catatan lalu tulis ulang poin utama dari ingatan.',
					'Kunci 3–4 blok waktu belajar tetap di kalender mingguan agar tidak bergantung pada mood.',
					'Setelah memahami topik baru, kerjakan 3–5 soal praktik langsung untuk menguji pemahaman.',
				],
			],
			[
				'id'       => 'terstruktur',
				'minScore' => 25,
				'maxScore' => 32,
				'title'    => 'Pembelajar Terstruktur & Siap Gas',
				'summary'  => 'Ritme, fokus, dan strategi belajarmu sudah sangat matang! Kamu tahu cara memecah materi sulit dan mengevaluasi pemahaman secara objektif.',
				'tips'     => [
					'Terapkan teknik Feynman: ajarkan atau jelaskan konsep sulit dengan bahasa sederhana ke teman atau catatan.',
					'Gunakan spaced repetition (review hari ke-1, ke-3, dan ke-7) untuk menjaga retensi jangka panjang.',
					'Evaluasi mingguan setiap akhir pekan untuk menyesuaikan porsi belajar pada topik yang paling menantang.',
				],
			],
		],
	];
}
