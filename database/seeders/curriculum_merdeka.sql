-- RuangRumus Default Curriculum Merdeka SQL Dump
-- Generated on 2026-12-03 10:12:28

SET FOREIGN_KEY_CHECKS=0;
DELETE FROM `slides`;
DELETE FROM `subtopics`;
DELETE FROM `subjects`;
DELETE FROM `classes`;

-- Classes
INSERT INTO `classes` (`id`, `name`, `slug`, `description`, `curriculum`, `sort_order`, `created_at`, `updated_at`) VALUES (1, 'Kelas X', 'kelas-x', 'Fondasi materi SMA: bilangan, statistika penyajian & pemusatan, SPLTV, trigonometri, fungsi kuadrat, eksponen, dan barisan deret.', 'Kurikulum Merdeka', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28'), (2, 'Kelas XI', 'kelas-xi', 'Pendalaman materi: matriks, transformasi fungsi, bivariat, peluang, bunga & anuitas, fungsi invers, komposisi, bidang geometri, lingkaran, dan fungsi trigonometri.', 'Kurikulum Merdeka', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');

-- Subjects & Slides Kelas X
-- Subject: Bilangan
INSERT INTO `subjects` (`id`, `class_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `quiz_url`, `created_at`, `updated_at`) VALUES (1, 1, 'Bilangan', 'bilangan', 'Sifat eksponen, bentuk akar, dan logaritma beserta aplikasinya.', NULL, 1, NULL, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (1, 1, 'Eksponen dan Bentuk Akar', 'eksponen-dan-bentuk-akar', 'Sifat-sifat pangkat bulat positif, negatif, pecahan, serta merasionalkan bentuk akar.', NULL, 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (1, 1, 'Definisi Dasar Eksponen', 'teks-ilustrasi', 'Apa itu Eksponen?

Eksponen atau pemangkatan adalah operasi matematika yang menyatakan perkalian berulang dari suatu bilangan dengan bilangan itu sendiri sebanyak n kali. Bilangan pokok yang dikalikan disebut basis (a), dan banyaknya pengulangan disebut pangkat atau eksponen (n).

Rincian Materi:
1. Basis a adalah bilangan real yang dikalikan berulang.
2. Eksponen n adalah bilangan bulat positif penentu banyaknya faktor perkalian.
3. Jika pangkat bernilai nol: a^0 = 1 dengan syarat a ≠ 0.
4. Jika pangkat bernilai negatif: a^{-n} = 1 / a^n dengan syarat a ≠ 0.

Catatan Penting:
0 pangkat 0 (0^0) adalah bentuk tak tentu dan tidak didefinisikan.', '[\"Basis a adalah bilangan real yang dikalikan berulang.\",\"Eksponen n adalah bilangan bulat positif penentu banyaknya faktor perkalian.\",\"Jika pangkat bernilai nol: a^0 = 1 dengan syarat a ≠ 0.\",\"Jika pangkat bernilai negatif: a^{-n} = 1 \\/ a^n dengan syarat a ≠ 0.\"]', '0 pangkat 0 (0^0) adalah bentuk tak tentu dan tidak didefinisikan.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (2, 1, 'Contoh Bentuk & Sifat Operasi Eksponen', 'teks-ilustrasi', 'Aturan Perkalian dan Pembagian Eksponen

Ketika menyederhanakan ekspresi aljabar dengan basis yang sama, kita dapat menjumlahkan atau mengurangkan eksponennya secara langsung tanpa harus menghitung nilai angkanya satu per satu.

Rincian Materi:
1. Perkalian basis sama: 2^3 × 2^4 = 2^(3+4) = 2^7 = 128.
2. Pembagian basis sama: 5^6 / 5^2 = 5^(6-2) = 5^4 = 625.
3. Perpangkatan eksponen: (3^2)^3 = 3^(2×3) = 3^6 = 729.
4. Perkalian dua basis berbeda: (a × b)^n = a^n × b^n.

Catatan Penting:
Sifat ini hanya berlaku jika basis bilangannya persis sama.', '[\"Perkalian basis sama: 2^3 × 2^4 = 2^(3+4) = 2^7 = 128.\",\"Pembagian basis sama: 5^6 \\/ 5^2 = 5^(6-2) = 5^4 = 625.\",\"Perpangkatan eksponen: (3^2)^3 = 3^(2×3) = 3^6 = 729.\",\"Perkalian dua basis berbeda: (a × b)^n = a^n × b^n.\"]', 'Sifat ini hanya berlaku jika basis bilangannya persis sama.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (3, 1, 'Penjelasan Bentuk Akar & Merasionalkan Penyebut', 'teks-ilustrasi', 'Merasionalkan Pecahan Berpenyebut Akar

Bentuk akar merupakan bentuk lain dari pangkat pecahan. Apabila suatu pecahan memiliki bentuk akar pada bagian penyebut, pecahan tersebut perlu dirasionalkan dengan mengalikan pembilang dan penyebut dengan bentuk sekawannya.

Rincian Materi:
1. Ubah akar ke pangkat pecahan: akar kuadrat dari x sama dengan x^(1/2).
2. Identifikasi penyebut irasional (misal: √3 - √2).
3. Bentuk sekawan dari (√a + √b) adalah (√a - √b) dan sebaliknya.
4. Gunakan prinsip selisih dua kuadrat: (√a + √b)(√a - √b) = a - b sehingga akar di penyebut lenyap.

Catatan Penting:
Perhatikan tanda sekawan: jika penyebut bertanda plus (+), maka sekawannya minus (-).', '[\"Ubah akar ke pangkat pecahan: akar kuadrat dari x sama dengan x^(1\\/2).\",\"Identifikasi penyebut irasional (misal: √3 - √2).\",\"Bentuk sekawan dari (√a + √b) adalah (√a - √b) dan sebaliknya.\",\"Gunakan prinsip selisih dua kuadrat: (√a + √b)(√a - √b) = a - b sehingga akar di penyebut lenyap.\"]', 'Perhatikan tanda sekawan: jika penyebut bertanda plus (+), maka sekawannya minus (-).', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (2, 1, 'Logaritma', 'logaritma', 'Konsep kebalikan eksponen, sifat-sifat dasar logaritma, dan perubahan basis.', NULL, 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (4, 2, 'Definisi Dasar Logaritma', 'teks-ilustrasi', 'Apa itu Logaritma?

Logaritma adalah operasi matematika yang merupakan kebalikan (invers) dari eksponensiasi. Bentuk logaritma menjawab pertanyaan: \'Basis a harus dipangkatkan berapa agar hasilnya sama dengan bilangan b?\'.

Rincian Materi:
1. a disebut basis atau bilangan pokok logaritma (syarat: a > 0 dan a ≠ 1).
2. b disebut numerus, yaitu bilangan yang dicari logaritmanya (syarat mutlak: b > 0).
3. c adalah nilai logaritma (hasil eksponen pangkatnya).
4. Contoh konkret: karena 2^3 = 8, maka ^2log 8 = 3.

Catatan Penting:
Jika basis a tidak ditulis (misal: log 100), maka secara baku basisnya adalah 10.', '[\"a disebut basis atau bilangan pokok logaritma (syarat: a > 0 dan a ≠ 1).\",\"b disebut numerus, yaitu bilangan yang dicari logaritmanya (syarat mutlak: b > 0).\",\"c adalah nilai logaritma (hasil eksponen pangkatnya).\",\"Contoh konkret: karena 2^3 = 8, maka ^2log 8 = 3.\"]', 'Jika basis a tidak ditulis (misal: log 100), maka secara baku basisnya adalah 10.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (5, 2, 'Contoh Bentuk Sifat Penjumlahan & Pengurangan', 'teks-ilustrasi', 'Aturan Penggabungan Numerus Logaritma

Penjumlahan dua bentuk logaritma yang ber-basis sama dapat disederhanakan menjadi logaritma dari perkalian numerusnya. Sebaliknya, pengurangan logaritma ber-basis sama diubah menjadi pembagian numerusnya.

Rincian Materi:
1. Syarat wajib: basis bilangan pokok (a) pada kedua suku harus bernilai identik.
2. Contoh penjumlahan: ^2log 4 + ^2log 8 = ^2log(4 × 8) = ^2log 32 = 5.
3. Contoh pengurangan: ^3log 54 - ^3log 2 = ^3log(54 / 2) = ^3log 27 = 3.
4. Identitas dasar: ^alog a = 1 dan ^alog 1 = 0.

Catatan Penting:
Jangan keliru: ^a\\log(x + y) TIDAK SAMA DENGAN ^a\\log x + ^a\\log y.', '[\"Syarat wajib: basis bilangan pokok (a) pada kedua suku harus bernilai identik.\",\"Contoh penjumlahan: ^2log 4 + ^2log 8 = ^2log(4 × 8) = ^2log 32 = 5.\",\"Contoh pengurangan: ^3log 54 - ^3log 2 = ^3log(54 \\/ 2) = ^3log 27 = 3.\",\"Identitas dasar: ^alog a = 1 dan ^alog 1 = 0.\"]', 'Jangan keliru: ^a\\log(x + y) TIDAK SAMA DENGAN ^a\\log x + ^a\\log y.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (6, 2, 'Penjelasan Perubahan Basis & Sifat Berantai', 'teks-ilustrasi', 'Menyelesaikan Logaritma Kompleks

Untuk menyederhanakan perhitungan yang melibatkan basis berbeda, kita dapat mengubah basis menggunakan sembarang bilangan pokok c, atau memanfaatkan sifat perkalian berantai jika numerus suku pertama sama dengan basis suku kedua.

Rincian Materi:
1. Tarik pangkat numerus n ke pembilang dan pangkat basis m ke penyebut: ^(a^m)log(b^n) = (n/m) · ^alog b.
2. Sifat kebalikan basis: ^alog b = 1 / (^blog a).
3. Sifat berantai: coret basis tengah yang identik (^2log 3 × ^3log 5 × ^5log 16 = ^2log 16 = 4).
4. Ubah basis bebas: ^alog b = (log b) / (log a).

Catatan Penting:
Sifat berantai sangat efisien untuk memangkas soal-soal seleksi masuk perguruan tinggi.', '[\"Tarik pangkat numerus n ke pembilang dan pangkat basis m ke penyebut: ^(a^m)log(b^n) = (n\\/m) · ^alog b.\",\"Sifat kebalikan basis: ^alog b = 1 \\/ (^blog a).\",\"Sifat berantai: coret basis tengah yang identik (^2log 3 × ^3log 5 × ^5log 16 = ^2log 16 = 4).\",\"Ubah basis bebas: ^alog b = (log b) \\/ (log a).\"]', 'Sifat berantai sangat efisien untuk memangkas soal-soal seleksi masuk perguruan tinggi.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');

-- Subject: Statistika Penyajian dan Pengolahan
INSERT INTO `subjects` (`id`, `class_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `quiz_url`, `created_at`, `updated_at`) VALUES (2, 1, 'Statistika Penyajian dan Pengolahan', 'statistika-penyajian-pengolahan', 'Penyusunan tabel distribusi frekuensi berkelompok, histogram, poligon, dan ogive.', NULL, 2, NULL, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (3, 2, 'Distribusi Frekuensi Berkelompok', 'distribusi-frekuensi-berkelompok', 'Aturan Sturges untuk menentukan kelas, jangkauan, dan panjang interval kelas.', NULL, 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (7, 3, 'Definisi Dasar Distribusi Frekuensi', 'teks-ilustrasi', 'Mengorganisasi Data Acak

Ketika jumlah observasi data mentah sangat banyak (misalnya lebih dari 30 data), data tersebut perlu dikelompokkan ke dalam interval-interval kelas teratur agar sebaran nilai terlihat jelas dalam bentuk tabel distribusi frekuensi.

Rincian Materi:
1. Urutkan data mentah dari yang terkecil hingga terbesar.
2. Cari nilai minimum (xmin) dan nilai maksimum (xmax).
3. Hitung jangkauan data (Range R = xmax - xmin).
4. Tetapkan banyak interval kelas yang dibutuhkan.

Catatan Penting:
Jangkauan menunjukkan rentang seluruh penyebaran data.', '[\"Urutkan data mentah dari yang terkecil hingga terbesar.\",\"Cari nilai minimum (xmin) dan nilai maksimum (xmax).\",\"Hitung jangkauan data (Range R = xmax - xmin).\",\"Tetapkan banyak interval kelas yang dibutuhkan.\"]', 'Jangkauan menunjukkan rentang seluruh penyebaran data.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (8, 3, 'Contoh Bentuk Rumus Aturan Sturges', 'teks-ilustrasi', 'Menentukan Banyak Kelas & Panjang Kelas

Aturan Sturges adalah standar matematis yang digunakan untuk menetapkan jumlah kelas (k) secara optimal berdasarkan ukuran sampel (n). Panjang kelas (p) kemudian ditentukan dengan membagi jangkauan dengan banyak kelas.

Rincian Materi:
1. n = total banyaknya datum dalam sampel data.
2. Hitung logaritma basis 10 dari n, kalikan dengan 3,322, lalu jumlahkan dengan 1.
3. Bulatkan nilai banyak kelas k ke atas (angka bulat terdekat).
4. Bagi Range R dengan k untuk mendapatkan panjang interval p, lalu bulatkan ke atas.

Catatan Penting:
Pembulatan ke atas menjamin seluruh data ter-cover dari awal hingga akhir kelas.', '[\"n = total banyaknya datum dalam sampel data.\",\"Hitung logaritma basis 10 dari n, kalikan dengan 3,322, lalu jumlahkan dengan 1.\",\"Bulatkan nilai banyak kelas k ke atas (angka bulat terdekat).\",\"Bagi Range R dengan k untuk mendapatkan panjang interval p, lalu bulatkan ke atas.\"]', 'Pembulatan ke atas menjamin seluruh data ter-cover dari awal hingga akhir kelas.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (9, 3, 'Penjelasan Batas, Tepi Kelas, dan Titik Tengah', 'teks-ilustrasi', 'Elemen-Elemen Interval Kelas

Setiap baris interval kelas memiliki batas bawah (Bb), batas atas (Ba), tepi bawah nyata (Tb), tepi atas nyata (Ta), serta titik tengah kelas (xi) yang mewakili nilai kelas tersebut dalam perhitungan rata-rata.

Rincian Materi:
1. Untuk data satuan bulat: ketelitian batas adalah 0,5.
2. Tepi bawah (Tb) = Batas bawah - 0,5 (batas awal blok histogram).
3. Tepi atas (Ta) = Batas atas + 0,5 (batas akhir blok histogram).
4. Titik tengah (xi) = rata-rata batas bawah dan batas atas kelas.

Catatan Penting:
Titik tengah (xi) digunakan sebagai pengganti data mentah saat menghitung mean dan ragam.', '[\"Untuk data satuan bulat: ketelitian batas adalah 0,5.\",\"Tepi bawah (Tb) = Batas bawah - 0,5 (batas awal blok histogram).\",\"Tepi atas (Ta) = Batas atas + 0,5 (batas akhir blok histogram).\",\"Titik tengah (xi) = rata-rata batas bawah dan batas atas kelas.\"]', 'Titik tengah (xi) digunakan sebagai pengganti data mentah saat menghitung mean dan ragam.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (4, 2, 'Visualisasi Histogram dan Ogive', 'visualisasi-histogram-ogive', 'Membaca dan menggambar tepi bawah, tepi atas, serta kurva frekuensi kumulatif.', NULL, 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (10, 4, 'Definisi Dasar Histogram & Poligon', 'teks-ilustrasi', 'Visualisasi Diagram Batang Melekat

Histogram adalah diagram balok tegak yang sisi-sisinya berimpit satu sama lain tanpa celah, di mana sumbu mendatar mewakili tepi-tepi kelas dan sumbu tegak mewakili frekuensi. Poligon frekuensi diperoleh dengan menghubungkan titik tengah atas setiap batang histogram.

Rincian Materi:
1. Sumbu horizontal (X) memuat nilai tepi kelas (Tb dan Ta).
2. Sumbu vertikal (Y) memuat nilai frekuensi masing-masing kelas.
3. Tinggi batang histogram menunjukkan frekuensi kelas tersebut.
4. Titik tengah puncak batang dihubungkan dengan garis lurus membentuk poligon frekuensi.

Catatan Penting:
Berbeda dengan diagram batang biasa, batang pada histogram wajib berimpit (tanpa jarak celah).', '[\"Sumbu horizontal (X) memuat nilai tepi kelas (Tb dan Ta).\",\"Sumbu vertikal (Y) memuat nilai frekuensi masing-masing kelas.\",\"Tinggi batang histogram menunjukkan frekuensi kelas tersebut.\",\"Titik tengah puncak batang dihubungkan dengan garis lurus membentuk poligon frekuensi.\"]', 'Berbeda dengan diagram batang biasa, batang pada histogram wajib berimpit (tanpa jarak celah).', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (11, 4, 'Contoh Bentuk Frekuensi Kumulatif & Ogive', 'teks-ilustrasi', 'Kurva Ogive Positif dan Ogive Negatif

Frekuensi kumulatif menjumlahkan frekuensi dari kelas ke kelas secara bertahap. Kurva ogive positif (kurang dari) selalu menaik, sedangkan kurva ogive negatif (lebih dari) selalu menurun.

Rincian Materi:
1. Ogive Positif: dibuat dari pasangan koordinat (Tepi Atas Ta, Frekuensi Kumulatif Kurang Dari).
2. Ogive Negatif: dibuat dari pasangan koordinat (Tepi Bawah Tb, Frekuensi Kumulatif Lebih Dari).
3. Bentuk kurva ogive mulus menyerupai huruf S (sigmoid).
4. Titik perpotongan antara ogive positif dan ogive negatif tepat menunjukkan nilai median sampel.

Catatan Penting:
Ogive sangat bermanfaat untuk memperkirakan persentil dan kuartil secara visual.', '[\"Ogive Positif: dibuat dari pasangan koordinat (Tepi Atas Ta, Frekuensi Kumulatif Kurang Dari).\",\"Ogive Negatif: dibuat dari pasangan koordinat (Tepi Bawah Tb, Frekuensi Kumulatif Lebih Dari).\",\"Bentuk kurva ogive mulus menyerupai huruf S (sigmoid).\",\"Titik perpotongan antara ogive positif dan ogive negatif tepat menunjukkan nilai median sampel.\"]', 'Ogive sangat bermanfaat untuk memperkirakan persentil dan kuartil secara visual.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (12, 4, 'Penjelasan Analisis Bentuk Distribusi', 'teks-ilustrasi', 'Membaca Pola Kemiringan Distribusi

Dari tampilan visual histogram dan poligon, kita dapat menyimpulkan karakteristik sebaran data: apakah berbentuk simetris seperti lonceng (distribusi normal), condong ke kanan (kemiringan positif), atau condong ke kiri (kemiringan negatif).

Rincian Materi:
1. Distribusi simetris: puncak berada di tengah-tengah rentang data.
2. Kemiringan positif (menjulur ke kanan): sebagian besar data bernilai rendah, ada beberapa pencilan nilai tinggi.
3. Kemiringan negatif (menjulur ke kiri): sebagian besar data bernilai tinggi, ada pencilan bernilai rendah.

Catatan Penting:
Jika distribusi tidak simetris, nilai median lebih representatif dibanding mean.', '[\"Distribusi simetris: puncak berada di tengah-tengah rentang data.\",\"Kemiringan positif (menjulur ke kanan): sebagian besar data bernilai rendah, ada beberapa pencilan nilai tinggi.\",\"Kemiringan negatif (menjulur ke kiri): sebagian besar data bernilai tinggi, ada pencilan bernilai rendah.\"]', 'Jika distribusi tidak simetris, nilai median lebih representatif dibanding mean.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');

-- Subject: Statistika Pemusatan dan Penyebaran
INSERT INTO `subjects` (`id`, `class_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `quiz_url`, `created_at`, `updated_at`) VALUES (3, 1, 'Statistika Pemusatan dan Penyebaran', 'statistika-pemusatan-penyebaran', 'Mean, median, modus data kelompok, serta simpangan kuartil, ragam, dan simpangan baku.', NULL, 3, NULL, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (5, 3, 'Ukuran Pemusatan Data Berkelompok', 'ukuran-pemusatan-data-berkelompok', 'Formula menghitung rata-rata (mean), median, dan modus pada data berkelompok.', NULL, 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (13, 5, 'Definisi Dasar & Mean Data Kelompok', 'teks-ilustrasi', 'Rataan Hitung (Mean)

Ukuran pemusatan data mengindikasikan pusat konsentrasi dari sekumpulan nilai data. Mean data berkelompok dihitung dengan mengalikan frekuensi masing-masing kelas dengan titik tengahnya, lalu dibagi dengan jumlah total frekuensi.

Rincian Materi:
1. Tentukan titik tengah xi untuk setiap baris kelas: xi = (batas bawah + batas atas) / 2.
2. Kalikan frekuensi kelas fi dengan titik tengah xi.
3. Jumlahkan seluruh hasil kali fi × xi.
4. Bagi total tersebut dengan total ukuran sampel n = Σfi.

Catatan Penting:
Bisa disederhanakan dengan metode rata-rata sementara (metode pengkodean / coding).', '[\"Tentukan titik tengah xi untuk setiap baris kelas: xi = (batas bawah + batas atas) \\/ 2.\",\"Kalikan frekuensi kelas fi dengan titik tengah xi.\",\"Jumlahkan seluruh hasil kali fi × xi.\",\"Bagi total tersebut dengan total ukuran sampel n = Σfi.\"]', 'Bisa disederhanakan dengan metode rata-rata sementara (metode pengkodean / coding).', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (14, 5, 'Contoh Bentuk Rumus Median Data Kelompok', 'teks-ilustrasi', 'Nilai Tengah Pembagi Dua (Median)

Median adalah nilai batas yang membagi frekuensi data terurut menjadi dua bagian sama besar (50% di kiri dan 50% di kanan). Letak kelas median ditentukan pada posisi data ke-(n/2).

Rincian Materi:
1. Cari letak median: n / 2.
2. Lihat frekuensi kumulatif untuk menemukan interval kelas median.
3. Lb = tepi bawah kelas median (batas bawah - 0,5).
4. Σfk = jumlah seluruh frekuensi sebelum kelas median.
5. fme = frekuensi murni dari kelas median.
6. p = panjang interval kelas.

Catatan Penting:
Pastikan teliti membedakan Σfk (frekuensi sebelum kelas) dengan fme (frekuensi kelas itu sendiri).', '[\"Cari letak median: n \\/ 2.\",\"Lihat frekuensi kumulatif untuk menemukan interval kelas median.\",\"Lb = tepi bawah kelas median (batas bawah - 0,5).\",\"Σfk = jumlah seluruh frekuensi sebelum kelas median.\",\"fme = frekuensi murni dari kelas median.\",\"p = panjang interval kelas.\"]', 'Pastikan teliti membedakan Σfk (frekuensi sebelum kelas) dengan fme (frekuensi kelas itu sendiri).', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (15, 5, 'Penjelasan Rumus Modus Data Kelompok', 'teks-ilustrasi', 'Nilai Paling Sering Muncul (Modus)

Modus data kelompok berada pada interval kelas dengan nilai frekuensi tertinggi. Rumus modus menginterpolasi posisi nilai puncak berdasarkan selisih frekuensi terhadap kelas sebelum dan sesudahnya.

Rincian Materi:
1. Temukan kelas modus, yaitu baris kelas dengan nilai frekuensi fi terbesar.
2. Lb = tepi bawah kelas modus.
3. d1 = frekuensi kelas modus dikurangi frekuensi kelas tepat sebelumnya.
4. d2 = frekuensi kelas modus dikurangi frekuensi kelas tepat sesudahnya.
5. p = panjang interval kelas.

Catatan Penting:
Nilai modus selalu berada di dalam rentang interval kelas modus tersebut.', '[\"Temukan kelas modus, yaitu baris kelas dengan nilai frekuensi fi terbesar.\",\"Lb = tepi bawah kelas modus.\",\"d1 = frekuensi kelas modus dikurangi frekuensi kelas tepat sebelumnya.\",\"d2 = frekuensi kelas modus dikurangi frekuensi kelas tepat sesudahnya.\",\"p = panjang interval kelas.\"]', 'Nilai modus selalu berada di dalam rentang interval kelas modus tersebut.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (6, 3, 'Ukuran Penyebaran Data', 'ukuran-penyebaran-data', 'Simpangan kuartil, varians (ragam), dan simpangan baku (standar deviasi).', NULL, 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (16, 6, 'Definisi Dasar Kuartil & Jangkauan Interkuartil', 'teks-ilustrasi', 'Kuartil Membagi Data Menjadi Empat Bagian

Kuartil bawah (Q1), kuartil tengah (Q2 = Median), dan kuartil atas (Q3) membagi data terurut menjadi empat kuadran (masing-masing 25%). Jangkauan interkuartil (QR) mengukur rentang penyebaran 50% data di bagian tengah.

Rincian Materi:
1. Letak kuartil ke-i ditentukan oleh indeks: (i × n) / 4 dengan i = 1, 2, 3.
2. Hitung Q1 dan Q3 dengan formula analogi median.
3. Jangkauan interkuartil (hamparan): H = Q3 - Q1.
4. Simpangan kuartil (semi-interkuartil): Qd = 1/2 × (Q3 - Q1).

Catatan Penting:
Simpangan kuartil sangat tahan terhadap pengaruh nilai ekstrem (pencilan / outlier).', '[\"Letak kuartil ke-i ditentukan oleh indeks: (i × n) \\/ 4 dengan i = 1, 2, 3.\",\"Hitung Q1 dan Q3 dengan formula analogi median.\",\"Jangkauan interkuartil (hamparan): H = Q3 - Q1.\",\"Simpangan kuartil (semi-interkuartil): Qd = 1\\/2 × (Q3 - Q1).\"]', 'Simpangan kuartil sangat tahan terhadap pengaruh nilai ekstrem (pencilan / outlier).', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (17, 6, 'Contoh Bentuk Ragam (Varians) & Simpangan Baku', 'teks-ilustrasi', 'Ukuran Sebaran Berbasis Deviasi Kuadrat

Varians (S²) menghitung rata-rata dari kuadrat selisih setiap nilai terhadap rata-rata hitungnya. Simpangan baku (S) adalah akar kuadrat dari varians, sehingga memiliki satuan ukuran yang sama dengan data aslinya.

Rincian Materi:
1. Hitung terlebih dahulu rata-rata mean (x̄).
2. Kurangkan setiap titik tengah kelas dengan mean: (xi - x̄).
3. Kuadratkan selisih tersebut: (xi - x̄)²
4. Kalikan dengan frekuensi tiap kelas: fi × (xi - x̄)²
5. Jumlahkan seluruhnya dan bagi dengan n untuk varians S².
6. Tarik akar kuadrat varians untuk mendapatkan simpangan baku S.

Catatan Penting:
Semakin kecil simpangan baku, semakin homogen (merata) data sampel tersebut.', '[\"Hitung terlebih dahulu rata-rata mean (x̄).\",\"Kurangkan setiap titik tengah kelas dengan mean: (xi - x̄).\",\"Kuadratkan selisih tersebut: (xi - x̄)²\",\"Kalikan dengan frekuensi tiap kelas: fi × (xi - x̄)²\",\"Jumlahkan seluruhnya dan bagi dengan n untuk varians S².\",\"Tarik akar kuadrat varians untuk mendapatkan simpangan baku S.\"]', 'Semakin kecil simpangan baku, semakin homogen (merata) data sampel tersebut.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (18, 6, 'Penjelasan Koefisien Variasi & Angka Baku', 'teks-ilustrasi', 'Membandingkan Dua Kelompok Data yang Berbeda

Angka baku (Z-score) mengukur posisi relatif suatu datum terhadap rata-rata kelompoknya dalam satuan simpangan baku. Koefisien variasi (KV) membandingkan dispersi dua populasi dengan satuan berbeda.

Rincian Materi:
1. Z bernilai positif: nilai datum berada di atas rata-rata kelompok.
2. Z bernilai nol: nilai datum persis sama dengan rata-rata kelompok.
3. Z bernilai negatif: nilai datum berada di bawah rata-rata.
4. Semakin kecil persentase KV, semakin konsisten performa kelompok tersebut.

Catatan Penting:
Z-score adalah fondasi penting dalam membaca tabel kurva normal baku.', '[\"Z bernilai positif: nilai datum berada di atas rata-rata kelompok.\",\"Z bernilai nol: nilai datum persis sama dengan rata-rata kelompok.\",\"Z bernilai negatif: nilai datum berada di bawah rata-rata.\",\"Semakin kecil persentase KV, semakin konsisten performa kelompok tersebut.\"]', 'Z-score adalah fondasi penting dalam membaca tabel kurva normal baku.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');

-- Subject: SPLTV
INSERT INTO `subjects` (`id`, `class_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `quiz_url`, `created_at`, `updated_at`) VALUES (4, 1, 'SPLTV', 'spltv', 'Sistem Persamaan Linear Tiga Variabel: metode substitusi, eliminasi, dan determinan Cramer.', NULL, 4, NULL, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (7, 4, 'Metode Eliminasi dan Substitusi SPLTV', 'metode-eliminasi-substitusi-spltv', 'Langkah bertahap mereduksi sistem tiga variabel menjadi dua variabel hingga menemukan solusi.', NULL, 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (19, 7, 'Definisi Dasar SPLTV', 'teks-ilustrasi', 'Bentuk Persamaan Linear Tiga Variabel

Sistem Persamaan Linear Tiga Variabel (SPLTV) terdiri dari tiga persamaan linear yang masing-masing memuat tiga variabel berpangkat satu (umumnya x, y, dan z). Solusi dari SPLTV adalah pasangan terurut (x, y, z) yang memenuhi ketiga persamaan secara simultan.

Rincian Materi:
1. x, y, z adalah variabel berpangkat 1.
2. a, b, c adalah koefisien bilangan real.
3. d adalah konstanta pada ruas kanan.
4. Secara geometris, setiap persamaan linear 3 variabel merepresentasikan sebuah bidang datar di ruang 3D.

Catatan Penting:
Jika ketiga bidang berpotongan di satu titik, SPLTV memiliki tepat satu solusi unik.', '[\"x, y, z adalah variabel berpangkat 1.\",\"a, b, c adalah koefisien bilangan real.\",\"d adalah konstanta pada ruas kanan.\",\"Secara geometris, setiap persamaan linear 3 variabel merepresentasikan sebuah bidang datar di ruang 3D.\"]', 'Jika ketiga bidang berpotongan di satu titik, SPLTV memiliki tepat satu solusi unik.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (20, 7, 'Contoh Bentuk Reduksi Bertahap (Campuran)', 'teks-ilustrasi', 'Strategi Eliminasi Pasangan Persamaan

Metode paling efektif dalam menyelesaikan SPLTV manual adalah mengeliminasi satu variabel yang sama dari dua pasang persamaan pilihan, sehingga tereduksi menjadi SPLDV (Sistem Persamaan Linear Dua Variabel).

Rincian Materi:
1. Pilih variabel yang koefisiennya paling mudah disamakan (misal z).
2. Samakan koefisien z pada persamaan (1) dan (2), lalu kurangkan/jumlahkan untuk menghapus z.
3. Lakukan hal yang sama pada persamaan (1) dan (3) untuk menghapus z lagi.
4. Hasilnya adalah dua persamaan baru yang hanya memuat x dan y.

Catatan Penting:
Pastikan variabel yang dieliminasi pada kedua pasangan adalah VARIABEL YANG SAMA.', '[\"Pilih variabel yang koefisiennya paling mudah disamakan (misal z).\",\"Samakan koefisien z pada persamaan (1) dan (2), lalu kurangkan\\/jumlahkan untuk menghapus z.\",\"Lakukan hal yang sama pada persamaan (1) dan (3) untuk menghapus z lagi.\",\"Hasilnya adalah dua persamaan baru yang hanya memuat x dan y.\"]', 'Pastikan variabel yang dieliminasi pada kedua pasangan adalah VARIABEL YANG SAMA.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (21, 7, 'Penjelasan Substitusi Balik Menemukan Solusi', 'teks-ilustrasi', 'Menemukan Nilai Ketiga Variabel

Setelah sistem tereduksi menjadi SPLDV, selesaikan nilai x dan y. Setelah x dan y diketahui, substitusikan kembali keduanya ke salah satu persamaan awal untuk menemukan nilai z.

Rincian Materi:
1. Selesaikan SPLDV dengan metode eliminasi/substitusi hingga didapat nilai x = x0 dan y = y0.
2. Pilih satu persamaan awal yang paling sederhana.
3. Ganti x dan y dengan x0 dan y0.
4. Hitung nilai variabel z0 secara langsung.
5. Tuliskan Himpunan Penyelesaian dalam bentuk HP = {(x0, y0, z0)}.

Catatan Penting:
Ujikan pasangan (x0, y0, z0) ke ketiga persamaan awal untuk memastikan tidak ada kesalahan hitung.', '[\"Selesaikan SPLDV dengan metode eliminasi\\/substitusi hingga didapat nilai x = x0 dan y = y0.\",\"Pilih satu persamaan awal yang paling sederhana.\",\"Ganti x dan y dengan x0 dan y0.\",\"Hitung nilai variabel z0 secara langsung.\",\"Tuliskan Himpunan Penyelesaian dalam bentuk HP = {(x0, y0, z0)}.\"]', 'Ujikan pasangan (x0, y0, z0) ke ketiga persamaan awal untuk memastikan tidak ada kesalahan hitung.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (8, 4, 'Metode Determinan (Aturan Cramer)', 'metode-determinan-aturan-cramer', 'Mencari himpunan penyelesaian SPLTV menggunakan determinan matriks koefisien.', NULL, 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (22, 8, 'Definisi Dasar Matriks Koefisien & Determinan Utama', 'teks-ilustrasi', 'Matriks Representasi SPLTV

SPLTV dapat diubah ke dalam bentuk perkalian matriks A · X = B. Determinan matriks koefisien A dilambangkan dengan D. Aturan Cramer memungkinkan pencarian nilai variabel secara langsung melalui perbandingan rasio determinan.

Rincian Materi:
1. Susun seluruh koefisien ke dalam matriks koefisien A berordo 3×3.
2. Hitung nilai determinan utama D = det(A).
3. Syarat mutlak aturan Cramer: D ≠ 0 agar sistem memiliki solusi tunggal.
4. Jika D = 0, SPLTV tidak memiliki solusi atau memiliki tak terhingga solusi.

Catatan Penting:
Aturan Cramer sangat sistematis dan cocok untuk diprogram pada komputer.', '[\"Susun seluruh koefisien ke dalam matriks koefisien A berordo 3×3.\",\"Hitung nilai determinan utama D = det(A).\",\"Syarat mutlak aturan Cramer: D ≠ 0 agar sistem memiliki solusi tunggal.\",\"Jika D = 0, SPLTV tidak memiliki solusi atau memiliki tak terhingga solusi.\"]', 'Aturan Cramer sangat sistematis dan cocok untuk diprogram pada komputer.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (23, 8, 'Contoh Bentuk Perhitungan Aturan Sarrus Matriks 3×3', 'teks-ilustrasi', 'Metode Diagonal Sarrus

Untuk menghitung determinan matriks 3×3, tuliskan kembali kolom pertama dan kedua di sebelah kanan matriks. Kalikan elemen diagonal kanan bawah (positif) dan kurangkan dengan perkalian elemen diagonal kiri bawah (negatif).

Rincian Materi:
1. Tulis kolom 1 dan 2 sebagai kolom bantuan ke-4 dan ke-5.
2. Tarik 3 garis diagonal miring ke kanan bawah: jumlahkan ketiga hasil kalinya.
3. Tarik 3 garis diagonal miring ke kiri bawah: jumlahkan ketiga hasil kalinya.
4. Kurangkan hasil kelompok kanan dengan hasil kelompok kiri.

Catatan Penting:
Aturan Sarrus HANYA berlaku untuk matriks berordo 3×3.', '[\"Tulis kolom 1 dan 2 sebagai kolom bantuan ke-4 dan ke-5.\",\"Tarik 3 garis diagonal miring ke kanan bawah: jumlahkan ketiga hasil kalinya.\",\"Tarik 3 garis diagonal miring ke kiri bawah: jumlahkan ketiga hasil kalinya.\",\"Kurangkan hasil kelompok kanan dengan hasil kelompok kiri.\"]', 'Aturan Sarrus HANYA berlaku untuk matriks berordo 3×3.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (24, 8, 'Penjelasan Rumus Aturan Cramer untuk x, y, z', 'teks-ilustrasi', 'Menentukan Nilai Variabel

Determinan Dx diperoleh dengan mengganti kolom koefisien x (kolom 1) dengan kolom konstanta d. Dy diperoleh dengan mengganti kolom 2, dan Dz mengganti kolom 3.

Rincian Materi:
1. Hitung D dari matriks koefisien asal.
2. Ganti kolom 1 dengan [d1, d2, d3]^T lalu hitung nilainya sebagai Dx.
3. Ganti kolom 2 dengan konstanta d lalu hitung nilainya sebagai Dy.
4. Ganti kolom 3 dengan konstanta d lalu hitung nilainya sebagai Dz.
5. Bagi masing-masing determinan parsial dengan D.

Catatan Penting:
Metode ini tidak memerlukan proses eliminasi berulang yang rentan salah tanda.', '[\"Hitung D dari matriks koefisien asal.\",\"Ganti kolom 1 dengan [d1, d2, d3]^T lalu hitung nilainya sebagai Dx.\",\"Ganti kolom 2 dengan konstanta d lalu hitung nilainya sebagai Dy.\",\"Ganti kolom 3 dengan konstanta d lalu hitung nilainya sebagai Dz.\",\"Bagi masing-masing determinan parsial dengan D.\"]', 'Metode ini tidak memerlukan proses eliminasi berulang yang rentan salah tanda.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');

-- Subject: Trigonometri
INSERT INTO `subjects` (`id`, `class_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `quiz_url`, `created_at`, `updated_at`) VALUES (5, 1, 'Trigonometri', 'trigonometri-x', 'Perbandingan trigonometri pada segitiga siku-siku, sudut istimewa, kuadran, dan identitas dasar.', NULL, 5, NULL, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (9, 5, 'Perbandingan Trigonometri Segitiga Siku-Siku', 'perbandingan-trigonometri-segitiga-siku-siku', 'Definisi sinus, cosinus, tangen, serta nilai sudut-sudut istimewa.', NULL, 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (25, 9, 'Definisi Dasar Sin, Cos, Tan (Demi-Sami-Desa)', 'teks-ilustrasi', 'Rasio Sisi-Sisi Segitiga Siku-Siku

Pada sebuah segitiga siku-siku dengan salah satu sudut lancip θ, perbandingan panjang antar sisi selalu konstan. Sisi di hadapan sudut θ disebut sisi depan, sisi di sebelah sudut disebut sisi samping, dan sisi terpanjang di hadapan sudut siku-siku disebut sisi miring (hipotenusa).

Rincian Materi:
1. Sinus (Sin = De / Mi): sisi depan dibagi sisi miring.
2. Cosinus (Cos = Sa / Mi): sisi samping dibagi sisi miring.
3. Tangen (Tan = De / Sa): sisi depan dibagi sisi samping.
4. Hubungan Tangen: tan θ = sin θ / cos θ.

Catatan Penting:
Hafalkan singkatan populer: Sin-De-Mi, Cos-Sa-Mi, Tan-De-Sa.', '[\"Sinus (Sin = De \\/ Mi): sisi depan dibagi sisi miring.\",\"Cosinus (Cos = Sa \\/ Mi): sisi samping dibagi sisi miring.\",\"Tangen (Tan = De \\/ Sa): sisi depan dibagi sisi samping.\",\"Hubungan Tangen: tan θ = sin θ \\/ cos θ.\"]', 'Hafalkan singkatan populer: Sin-De-Mi, Cos-Sa-Mi, Tan-De-Sa.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (26, 9, 'Contoh Bentuk Nilai Sudut Istimewa', 'teks-ilustrasi', 'Tabel Nilai Eksak Sudut 0° sampai 90°

Sudut-sudut istimewa (0°, 30°, 45°, 60°, dan 90°) diturunkan langsung dari segitiga sama sisi dan segitiga sama kaki siku-siku, sehingga nilainya dapat dinyatakan dalam bentuk akar eksak tanpa perlu kalkulator.

Rincian Materi:
1. Nilai sinus memiliki pola teratur: ½√0, ½√1, ½√2, ½√3, ½√4.
2. Nilai cosinus adalah urutan terbalik dari nilai sinus.
3. Tangen diperoleh dari pembagian nilai sinus terhadap cosinus.
4. Pada sudut 90°, tan 90° = 1 / 0 = tidak terdefinisi.

Catatan Penting:
Gunakan metode telapak tangan (5 jari) untuk mengingat nilai sudut istimewa.', '[\"Nilai sinus memiliki pola teratur: ½√0, ½√1, ½√2, ½√3, ½√4.\",\"Nilai cosinus adalah urutan terbalik dari nilai sinus.\",\"Tangen diperoleh dari pembagian nilai sinus terhadap cosinus.\",\"Pada sudut 90°, tan 90° = 1 \\/ 0 = tidak terdefinisi.\"]', 'Gunakan metode telapak tangan (5 jari) untuk mengingat nilai sudut istimewa.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (27, 9, 'Penjelasan Perbandingan Kebalikan (Cosec, Sec, Cotan)', 'teks-ilustrasi', 'Tiga Rasio Resiprokal (Kebalikan)

Selain tiga perbandingan utama, terdapat tiga fungsi trigonometri kebalikan: Cosecan (kebalikan Sinus), Secan (kebalikan Cosinus), dan Cotangen (kebalikan Tangen).

Rincian Materi:
1. Cosecan (csc): perbandingan sisi miring terhadap sisi depan.
2. Secan (sec): perbandingan sisi miring terhadap sisi samping.
3. Cotangen (cot): perbandingan sisi samping terhadap sisi depan.
4. Ingat pasangan huruf pertama terbalik: csc berpasangan dengan sin, sec berpasangan dengan cos.

Catatan Penting:
Jangan tertukar: kebalikan dari sinus adalah cosecan, BUKAN secan.', '[\"Cosecan (csc): perbandingan sisi miring terhadap sisi depan.\",\"Secan (sec): perbandingan sisi miring terhadap sisi samping.\",\"Cotangen (cot): perbandingan sisi samping terhadap sisi depan.\",\"Ingat pasangan huruf pertama terbalik: csc berpasangan dengan sin, sec berpasangan dengan cos.\"]', 'Jangan tertukar: kebalikan dari sinus adalah cosecan, BUKAN secan.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (10, 5, 'Sudut Berelasi dan Identitas Trigonometri', 'sudut-berelasi-dan-identitas-trigonometri', 'Aturan tanda kuadran (ASTC) dan identitas Phytagoras trigonometri.', NULL, 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (28, 10, 'Definisi Dasar Aturan Tanda Kuadran (ASTC)', 'teks-ilustrasi', 'Tanda Nilai pada Bidang Kartesius

Satu putaran penuh lingkaran dibagi menjadi 4 kuadran (masing-masing 90°). Tanda positif atau negatif nilai trigonometri ditentukan oleh kuadran tempat kaki sudut berada.

Rincian Materi:
1. Kuadran I (0° - 90°): Semua perbandingan (All) bernilai positif.
2. Kuadran II (90° - 180°): Hanya Sinus dan Cosecan yang bernilai positif.
3. Kuadran III (180° - 270°): Hanya Tangen dan Cotangen yang bernilai positif.
4. Kuadran IV (270° - 360°): Hanya Cosinus dan Secan yang bernilai positif.

Catatan Penting:
Jembatan keledai: All - Sin - Tan - Cos (Semua Suka Tahu Cincau).', '[\"Kuadran I (0° - 90°): Semua perbandingan (All) bernilai positif.\",\"Kuadran II (90° - 180°): Hanya Sinus dan Cosecan yang bernilai positif.\",\"Kuadran III (180° - 270°): Hanya Tangen dan Cotangen yang bernilai positif.\",\"Kuadran IV (270° - 360°): Hanya Cosinus dan Secan yang bernilai positif.\"]', 'Jembatan keledai: All - Sin - Tan - Cos (Semua Suka Tahu Cincau).', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (29, 10, 'Contoh Bentuk Rumus Relasi Sudut Kuadran II, III, IV', 'teks-ilustrasi', 'Mereduksi Sudut Besar ke Sudut Lancip

Untuk menghitung trigonometri sudut tumpul atau refleks, ubah sudut tersebut ke bentuk relasi dengan sudut lancip acuan α (biasanya terhadap sumbu X mendatar: 180° ± α atau 360° - α).

Rincian Materi:
1. Jika menggunakan acuan sumbu mendatar (180° atau 360°), nama fungsi TETAP (sin tetap sin, cos tetap cos).
2. Jika menggunakan acuan sumbu tegak (90° atau 270°), nama fungsi BERUBAH (sin ↔ cos, tan ↔ cot).
3. Tanda plus/minus di depan hasil mengikuti aturan kuadran sudut asal.

Catatan Penting:
Lebih aman gunakan acuan 180° dan 360° agar tidak perlu repot mengubah nama fungsi.', '[\"Jika menggunakan acuan sumbu mendatar (180° atau 360°), nama fungsi TETAP (sin tetap sin, cos tetap cos).\",\"Jika menggunakan acuan sumbu tegak (90° atau 270°), nama fungsi BERUBAH (sin ↔ cos, tan ↔ cot).\",\"Tanda plus\\/minus di depan hasil mengikuti aturan kuadran sudut asal.\"]', 'Lebih aman gunakan acuan 180° dan 360° agar tidak perlu repot mengubah nama fungsi.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (30, 10, 'Penjelasan Identitas Phytagoras Trigonometri', 'teks-ilustrasi', 'Kesamaan Identitas Pokok

Dari teorema Phytagoras x² + y² = r² pada lingkaran satuan berjejari r = 1, diperoleh identitas utama trigonometri yang berlaku universal untuk setiap besar sudut.

Rincian Materi:
1. Identitas primer: sin²θ + cos²θ = 1.
2. Turunan 1: bagi kedua ruas dengan cos²θ menghasilkan 1 + tan²θ = sec²θ.
3. Turunan 2: bagi kedua ruas dengan sin²θ menghasilkan 1 + cot²θ = csc²θ.
4. Sangat berguna untuk menyederhanakan pembuktian aljabar trigonometri rumit.

Catatan Penting:
sin²θ dapat ditulis ulang sebagai (1 - cos²θ) = (1 - cos θ)(1 + cos θ).', '[\"Identitas primer: sin²θ + cos²θ = 1.\",\"Turunan 1: bagi kedua ruas dengan cos²θ menghasilkan 1 + tan²θ = sec²θ.\",\"Turunan 2: bagi kedua ruas dengan sin²θ menghasilkan 1 + cot²θ = csc²θ.\",\"Sangat berguna untuk menyederhanakan pembuktian aljabar trigonometri rumit.\"]', 'sin²θ dapat ditulis ulang sebagai (1 - cos²θ) = (1 - cos θ)(1 + cos θ).', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');

-- Subject: Persamaan Fungsi Kuadrat
INSERT INTO `subjects` (`id`, `class_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `quiz_url`, `created_at`, `updated_at`) VALUES (6, 1, 'Persamaan Fungsi Kuadrat', 'persamaan-fungsi-kuadrat', 'Karakteristik grafik parabola, diskriminan, titik puncak, dan rumus akar kuadratik.', NULL, 6, NULL, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (11, 6, 'Grafik Parabola dan Titik Puncak', 'grafik-parabola-titik-puncak', 'Menentukan arah keterbukaan parabola, sumbu simetri, dan koordinat titik balik ekstrem.', NULL, 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (31, 11, 'Definisi Dasar Fungsi Kuadrat', 'teks-ilustrasi', 'Bentuk Umum Parabola

Fungsi kuadrat adalah fungsi polinomial berderajat dua dengan bentuk umum f(x) = ax² + bx + c dengan syarat a ≠ 0. Kurva grafiknya berbentuk lengkungan simetris mulus yang disebut parabola.

Rincian Materi:
1. a adalah koefisien kuadrat penentu arah bukaan kurva.
2. Jika a > 0: kurva membuka ke atas (memiliki titik balik minimum berbentuk U).
3. Jika a < 0: kurva membuka ke bawah (memiliki titik balik maksimum berbentuk ∩).
4. c adalah konstanta yang menunjukkan titik potong kurva dengan sumbu Y di koordinat (0, c).

Catatan Penting:
Jika a = 0, persamaan berubah menjadi fungsi linear garis lurus.', '[\"a adalah koefisien kuadrat penentu arah bukaan kurva.\",\"Jika a > 0: kurva membuka ke atas (memiliki titik balik minimum berbentuk U).\",\"Jika a < 0: kurva membuka ke bawah (memiliki titik balik maksimum berbentuk ∩).\",\"c adalah konstanta yang menunjukkan titik potong kurva dengan sumbu Y di koordinat (0, c).\"]', 'Jika a = 0, persamaan berubah menjadi fungsi linear garis lurus.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (32, 11, 'Contoh Bentuk Sumbu Simetri & Titik Puncak', 'teks-ilustrasi', 'Koordinat Titik Balik Ekstrem

Parabola memiliki garis sumbu simetri yang membelah kurva menjadi dua bagian cermin identik. Titik potong sumbu simetri dengan kurva parabola adalah titik puncak (xp, yp).

Rincian Materi:
1. Garis sumbu simetri: x = -b / (2a).
2. Nilai optimum (ekstrem): yp = -D / (4a) di mana D = b² - 4ac.
3. Koordinat puncak: P(xp, yp).
4. Cara alternatif mencari yp: substitusikan nilai xp ke dalam fungsi, yp = f(xp).

Catatan Penting:
Metode substitusi yp = f(xp) seringkali lebih cepat dan minim kesalahan hitung tanda.', '[\"Garis sumbu simetri: x = -b \\/ (2a).\",\"Nilai optimum (ekstrem): yp = -D \\/ (4a) di mana D = b² - 4ac.\",\"Koordinat puncak: P(xp, yp).\",\"Cara alternatif mencari yp: substitusikan nilai xp ke dalam fungsi, yp = f(xp).\"]', 'Metode substitusi yp = f(xp) seringkali lebih cepat dan minim kesalahan hitung tanda.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (33, 11, 'Penjelasan Peran Diskriminan D pada Grafik', 'teks-ilustrasi', 'Kedudukan Kurva Terhadap Sumbu X

Nilai diskriminan D = b² - 4ac menentukan ada atau tidaknya titik potong grafik parabola terhadap sumbu X (akar real).

Rincian Materi:
1. D > 0: grafik memotong sumbu X di DUA titik berbeda (dua akar real).
2. D = 0: grafik menyinggung sumbu X tepat di SATU titik (akar kembar, puncak menempel pada sumbu X).
3. D < 0: grafik TIDAK memotong sumbu X (tidak memiliki akar real).
4. Definit Positif (selalu bernilai positif di atas sumbu X): syarat a > 0 dan D < 0.
5. Definit Negatif (selalu bernilai negatif di bawah sumbu X): syarat a < 0 dan D < 0.

Catatan Penting:
Definit positif/negatif sering keluar sebagai prasyarat pertidaksamaan kuadrat.', '[\"D > 0: grafik memotong sumbu X di DUA titik berbeda (dua akar real).\",\"D = 0: grafik menyinggung sumbu X tepat di SATU titik (akar kembar, puncak menempel pada sumbu X).\",\"D < 0: grafik TIDAK memotong sumbu X (tidak memiliki akar real).\",\"Definit Positif (selalu bernilai positif di atas sumbu X): syarat a > 0 dan D < 0.\",\"Definit Negatif (selalu bernilai negatif di bawah sumbu X): syarat a < 0 dan D < 0.\"]', 'Definit positif/negatif sering keluar sebagai prasyarat pertidaksamaan kuadrat.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (12, 6, 'Akar Persamaan & Rumus Vieta', 'akar-persamaan-rumus-vieta', 'Rumus ABC (kuadratik), peranan diskriminan, dan jumlah serta hasil kali akar.', NULL, 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (34, 12, 'Definisi Dasar Akar & Rumus ABC', 'teks-ilustrasi', 'Menentukan Pembuat Nol Persamaan

Akar-akar persamaan kuadrat adalah nilai pengganti x yang membuat persamaan bernilai nol: ax² + bx + c = 0. Jika pemfaktoran langsung sulit dilakukan, rumus kuadratik (Rumus ABC) menjamin penyelesaian untuk seluruh bilangan real.

Rincian Materi:
1. Pastikan persamaan kuadrat sudah berada dalam bentuk baku ax² + bx + c = 0.
2. Identifikasi nilai koefisien a, b, dan konstanta c dengan cermat.
3. Hitung nilai D = b² - 4ac di bawah tanda akar.
4. Tanda plus-minus (±) menghasilkan dua nilai akar: x1 dan x2.

Catatan Penting:
Hati-hati tanda minus pada rumus: jika nilai b negatif (-3), maka -b menjadi positif (+3).', '[\"Pastikan persamaan kuadrat sudah berada dalam bentuk baku ax² + bx + c = 0.\",\"Identifikasi nilai koefisien a, b, dan konstanta c dengan cermat.\",\"Hitung nilai D = b² - 4ac di bawah tanda akar.\",\"Tanda plus-minus (±) menghasilkan dua nilai akar: x1 dan x2.\"]', 'Hati-hati tanda minus pada rumus: jika nilai b negatif (-3), maka -b menjadi positif (+3).', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (35, 12, 'Contoh Bentuk Hubungan Akar-Akar (Teorema Vieta)', 'teks-ilustrasi', 'Jumlah dan Hasil Kali Akar

Teorema Vieta menghubungkan nilai koefisien polinomial dengan operasi penjumlahan dan perkalian dari akar-akarnya tanpa perlu mencari nilai akar x1 dan x2 terlebih dahulu.

Rincian Materi:
1. Jumlah akar: x1 + x2 = -b / a.
2. Perkalian akar: x1 × x2 = c / a.
3. Selisih akar: |x1 - x2| = √D / |a|.
4. Menyusun persamaan kuadrat baru berakar α dan β: x² - (α + β)x + (α · β) = 0.

Catatan Penting:
Teorema Vieta adalah senjata utama dalam menyelesaikan soal aljabar kompetisi dan ujian.', '[\"Jumlah akar: x1 + x2 = -b \\/ a.\",\"Perkalian akar: x1 × x2 = c \\/ a.\",\"Selisih akar: |x1 - x2| = √D \\/ |a|.\",\"Menyusun persamaan kuadrat baru berakar α dan β: x² - (α + β)x + (α · β) = 0.\"]', 'Teorema Vieta adalah senjata utama dalam menyelesaikan soal aljabar kompetisi dan ujian.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (36, 12, 'Penjelasan Manipulasi Bentuk Simetris Akar', 'teks-ilustrasi', 'Teknik Aljabar Manipulasi Kuadrat

Banyak soal menanyakan ekspresi simetris akar seperti jumlah kuadrat atau pecahan akar. Bentuk tersebut dapat diubah ke kombinasi (x1 + x2) dan (x1 · x2).

Rincian Materi:
1. Jumlah kuadrat: jabarkan (x1 + x2)² = x1² + 2x1x2 + x2², lalu pindahkan 2x1x2.
2. Jumlah pecahan: samakan penyebut menjadi (x1 + x2) / (x1 · x2).
3. Selisih kuadrat: x1² - x2² = (x1 + x2)(x1 - x2).

Catatan Penting:
Jangan pernah menguadratkan akar satu per satu jika bisa menggunakan bentuk simetris.', '[\"Jumlah kuadrat: jabarkan (x1 + x2)² = x1² + 2x1x2 + x2², lalu pindahkan 2x1x2.\",\"Jumlah pecahan: samakan penyebut menjadi (x1 + x2) \\/ (x1 · x2).\",\"Selisih kuadrat: x1² - x2² = (x1 + x2)(x1 - x2).\"]', 'Jangan pernah menguadratkan akar satu per satu jika bisa menggunakan bentuk simetris.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');

-- Subject: Fungsi Eksponen
INSERT INTO `subjects` (`id`, `class_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `quiz_url`, `created_at`, `updated_at`) VALUES (7, 1, 'Fungsi Eksponen', 'fungsi-eksponen', 'Bentuk fungsi eksponensial, karakteristik grafik pertumbuhan/peluruhan, dan persamaannya.', NULL, 7, NULL, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (13, 7, 'Karakteristik Grafik Fungsi Eksponen', 'karakteristik-grafik-fungsi-eksponen', 'Membedakan kurva pertumbuhan eksponensial dan peluruhan eksponensial beserta asimtot datarnya.', NULL, 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (37, 13, 'Definisi Dasar Fungsi Eksponen', 'teks-ilustrasi', 'Pertumbuhan dan Peluruhan Nyata

Fungsi eksponen adalah fungsi yang variabel bebasnya (x) terletak sebagai eksponen pemangkat. Model ini diterapkan secara luas dalam biologi (pembelahan bakteri), keuangan (bunga majemuk), dan fisika nuklir (waktu paruh zat radioaktif).

Rincian Materi:
1. x adalah variabel independen (pangkat).
2. a adalah basis atau bilangan pokok (harus positif dan bukan 1).
3. k adalah konstanta nilai awal saat x = 0, karena f(0) = k · a^0 = k.
4. Domain fungsi: Df = {x | x ∈ ℝ} (mencakup seluruh sumbu X).

Catatan Penting:
Basis a tidak boleh negatif agar nilainya selalu berupa bilangan real.', '[\"x adalah variabel independen (pangkat).\",\"a adalah basis atau bilangan pokok (harus positif dan bukan 1).\",\"k adalah konstanta nilai awal saat x = 0, karena f(0) = k · a^0 = k.\",\"Domain fungsi: Df = {x | x ∈ ℝ} (mencakup seluruh sumbu X).\"]', 'Basis a tidak boleh negatif agar nilainya selalu berupa bilangan real.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (38, 13, 'Contoh Bentuk Pertumbuhan vs Peluruhan', 'teks-ilustrasi', 'Dua Pola Kurva Eksponensial

Berdasarkan nilai basisnya (a), kurva grafik eksponen terbagi menjadi dua sifat kurva yang kontras: kurva monoton naik dan kurva monoton turun.

Rincian Materi:
1. Jika a > 1: nilai fungsi melonjak naik sangat cepat seiring bertambahnya x (contoh: 2^x, 3^x).
2. Jika 0 < a < 1: nilai fungsi melandai turun mendekati nol seiring bertambahnya x (contoh: (1/2)^x).
3. Kedua kurva selalu melewati titik potong yang sama di sumbu Y yaitu (0, 1) jika k = 1.
4. Grafik tidak pernah memotong sumbu X (nilai f(x) selalu positif).

Catatan Penting:
Grafik (1/2)^x merupakan hasil pencerminan kurva 2^x terhadap sumbu Y.', '[\"Jika a > 1: nilai fungsi melonjak naik sangat cepat seiring bertambahnya x (contoh: 2^x, 3^x).\",\"Jika 0 < a < 1: nilai fungsi melandai turun mendekati nol seiring bertambahnya x (contoh: (1\\/2)^x).\",\"Kedua kurva selalu melewati titik potong yang sama di sumbu Y yaitu (0, 1) jika k = 1.\",\"Grafik tidak pernah memotong sumbu X (nilai f(x) selalu positif).\"]', 'Grafik (1/2)^x merupakan hasil pencerminan kurva 2^x terhadap sumbu Y.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (39, 13, 'Penjelasan Asimtot Datar & Transformasi Kurva', 'teks-ilustrasi', 'Garis Batas Asimtot

Asimtot datar adalah garis lurus mendatar yang terus didekati kurva hingga tak terhingga, namun tidak pernah disentuh atau dipotong oleh grafik fungsi eksponen.

Rincian Materi:
1. Pada kurva dasar f(x) = a^x: sumbu X (garis y = 0) bertindak sebagai asimtot datar.
2. Jika fungsi digeser vertikal f(x) = a^x + c: garis asimtot ikut bergeser ke y = c.
3. Range (daerah hasil) kurva selalu berada di atas garis asimtot: y > c.

Catatan Penting:
Asimtot datar sangat krusial saat menggambarkan sketsa grafik eksponen.', '[\"Pada kurva dasar f(x) = a^x: sumbu X (garis y = 0) bertindak sebagai asimtot datar.\",\"Jika fungsi digeser vertikal f(x) = a^x + c: garis asimtot ikut bergeser ke y = c.\",\"Range (daerah hasil) kurva selalu berada di atas garis asimtot: y > c.\"]', 'Asimtot datar sangat krusial saat menggambarkan sketsa grafik eksponen.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (14, 7, 'Persamaan dan Pertidaksamaan Eksponen', 'persamaan-dan-pertidaksamaan-eksponen', 'Metode menyamakan basis eksponen dan aturan pembalikan tanda pertidaksamaan.', NULL, 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (40, 14, 'Definisi Dasar Persamaan Basis Sama', 'teks-ilustrasi', 'Prinsip Kesamaan Pangkat

Jika dua bentuk eksponen dengan basis sama bernilai sama, maka eksponen pangkat pada kedua ruas tersebut dipastikan bernilai sama.

Rincian Materi:
1. Ubah bilangan di kedua ruas persamaan ke dalam basis bilangan prima yang sama.
2. Gunakan sifat-sifat eksponen untuk menyederhanakan pangkat di kedua ruas.
3. Setelah basis persis sama, abaikan basis dan buat persamaan pangkat: f(x) = g(x).
4. Selesaikan persamaan aljabar tersebut untuk menemukan nilai x.

Catatan Penting:
Contoh: 2^(2x-1) = 8 diubah menjadi 2^(2x-1) = 2^3 => 2x - 1 = 3 => x = 2.', '[\"Ubah bilangan di kedua ruas persamaan ke dalam basis bilangan prima yang sama.\",\"Gunakan sifat-sifat eksponen untuk menyederhanakan pangkat di kedua ruas.\",\"Setelah basis persis sama, abaikan basis dan buat persamaan pangkat: f(x) = g(x).\",\"Selesaikan persamaan aljabar tersebut untuk menemukan nilai x.\"]', 'Contoh: 2^(2x-1) = 8 diubah menjadi 2^(2x-1) = 2^3 => 2x - 1 = 3 => x = 2.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (41, 14, 'Contoh Bentuk Persamaan Kuadrat Eksponen', 'teks-ilustrasi', 'Metode Substitusi Pemisalan Variabel Baru

Banyak persamaan eksponen tingkat lanjut yang memiliki struktur persamaan kuadrat terselubung. Kita dapat menyelesaikannya dengan memisalkan bentuk eksponen dasar sebagai variabel baru (misal y = a^x).

Rincian Materi:
1. Kenali bentuk suku berpangkat dua: misal 2^(2x) sama dengan (2^x)².
2. Lakukan pemisalan: y = a^x dengan syarat mutlak y > 0.
3. Selesaikan persamaan kuadrat Ay² + By + C = 0 untuk menemukan nilai y.
4. Kembalikan nilai y ke permisalan awal a^x = y untuk mendapatkan nilai x sebenarnya.

Catatan Penting:
Abaikan nilai y yang negatif atau nol, karena nilai a^x selalu positif.', '[\"Kenali bentuk suku berpangkat dua: misal 2^(2x) sama dengan (2^x)².\",\"Lakukan pemisalan: y = a^x dengan syarat mutlak y > 0.\",\"Selesaikan persamaan kuadrat Ay² + By + C = 0 untuk menemukan nilai y.\",\"Kembalikan nilai y ke permisalan awal a^x = y untuk mendapatkan nilai x sebenarnya.\"]', 'Abaikan nilai y yang negatif atau nol, karena nilai a^x selalu positif.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (42, 14, 'Penjelasan Pertidaksamaan Eksponen & Pembalikan Tanda', 'teks-ilustrasi', 'Hati-hati dengan Nilai Basis Pecahan

Pada pertidaksamaan eksponen, arah tanda pertidaksamaan bergantung penuh pada interval nilai basisnya.

Rincian Materi:
1. Jika basis a > 1 (fungsi naik): tanda ketaksamaan dipertahankan tetap.
2. Jika basis 0 < a < 1 (fungsi turun): tanda ketaksamaan WAJIB dibalik (misal > menjadi <).
3. Tips aman: ubah basis pecahan menjadi pangkat negatif dari bilangan bulat agar basis > 1.

Catatan Penting:
Kesalahan paling sering terjadi adalah lupa membalik tanda ketaksamaan pada basis pecahan.', '[\"Jika basis a > 1 (fungsi naik): tanda ketaksamaan dipertahankan tetap.\",\"Jika basis 0 < a < 1 (fungsi turun): tanda ketaksamaan WAJIB dibalik (misal > menjadi <).\",\"Tips aman: ubah basis pecahan menjadi pangkat negatif dari bilangan bulat agar basis > 1.\"]', 'Kesalahan paling sering terjadi adalah lupa membalik tanda ketaksamaan pada basis pecahan.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');

-- Subject: Barisan dan Deret
INSERT INTO `subjects` (`id`, `class_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `quiz_url`, `created_at`, `updated_at`) VALUES (8, 1, 'Barisan dan Deret', 'barisan-dan-deret', 'Pola bilangan, barisan dan deret aritmetika, geometri berhingga, dan geometri tak hingga.', NULL, 8, NULL, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (15, 8, 'Barisan dan Deret Aritmetika', 'barisan-dan-deret-aritmetika', 'Rumus suku ke-n (beda tetap) dan penjumlahan n suku pertama.', NULL, 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (43, 15, 'Definisi Dasar Barisan Aritmetika', 'teks-ilustrasi', 'Pola Selisih Tetap (Beda)

Barisan aritmetika adalah barisan bilangan di mana selisih antara dua suku yang berurutan selalu bernilai konstan. Selisih konstan tersebut dinamakan beda (b).

Rincian Materi:
1. U1 disebut suku pertama (sering dilambangkan dengan huruf a).
2. b adalah beda antarsuku (bisa bernilai positif atau negatif).
3. Jika b > 0: barisan aritmetika naik (nilainya semakin membesar).
4. Jika b < 0: barisan aritmetika turun (nilainya semakin mengecil).

Catatan Penting:
Beda selalu dihitung dari suku sesudahnya dikurangi suku sebelumnya.', '[\"U1 disebut suku pertama (sering dilambangkan dengan huruf a).\",\"b adalah beda antarsuku (bisa bernilai positif atau negatif).\",\"Jika b > 0: barisan aritmetika naik (nilainya semakin membesar).\",\"Jika b < 0: barisan aritmetika turun (nilainya semakin mengecil).\"]', 'Beda selalu dihitung dari suku sesudahnya dikurangi suku sebelumnya.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (44, 15, 'Contoh Bentuk Rumus Suku ke-n (Un)', 'teks-ilustrasi', 'Menentukan Nilai Suku Tertentu

Untuk mencari nilai suku pada urutan ke-n, kita tidak perlu menuliskan suku satu per satu. Rumus Un diturunkan dari penambahan beda sebanyak (n - 1) kali terhadap suku pertama.

Rincian Materi:
1. a = suku pertama.
2. n = nomor urutan suku yang dicari.
3. b = beda antarsuku.
4. Suku tengah (jika n ganjil): Ut = ½(U1 + Un).
5. Contoh: barisan 3, 7, 11, ... => a = 3, b = 4 => U10 = 3 + 9(4) = 39.

Catatan Penting:
Ingat pengali beda adalah (n - 1), bukan n.', '[\"a = suku pertama.\",\"n = nomor urutan suku yang dicari.\",\"b = beda antarsuku.\",\"Suku tengah (jika n ganjil): Ut = ½(U1 + Un).\",\"Contoh: barisan 3, 7, 11, ... => a = 3, b = 4 => U10 = 3 + 9(4) = 39.\"]', 'Ingat pengali beda adalah (n - 1), bukan n.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (45, 15, 'Penjelasan Deret Aritmetika & Jumlah n Suku (Sn)', 'teks-ilustrasi', 'Menghitung Jumlah Kumulatif Suku

Deret aritmetika adalah penjumlahan beruntun dari suku-suku barisan aritmetika: U1 + U2 + ... + Un. Carl Friedrich Gauss menemukan bahwa penjumlahan pasangan ujung-ujung deret selalu menghasilkan nilai yang identik.

Rincian Materi:
1. Gunakan rumus n/2(a + Un) jika suku terakhir Un sudah diketahui.
2. Gunakan rumus n/2[2a + (n - 1)b] jika hanya a dan b yang diketahui.
3. Hubungan penting: suku ke-n dapat dicari dari selisih jumlah: Un = Sn - Sn-1.

Catatan Penting:
Rumus Un = Sn - Sn-1 sangat berguna saat rumus Sn diberikan dalam bentuk fungsi kuadrat An² + Bn.', '[\"Gunakan rumus n\\/2(a + Un) jika suku terakhir Un sudah diketahui.\",\"Gunakan rumus n\\/2[2a + (n - 1)b] jika hanya a dan b yang diketahui.\",\"Hubungan penting: suku ke-n dapat dicari dari selisih jumlah: Un = Sn - Sn-1.\"]', 'Rumus Un = Sn - Sn-1 sangat berguna saat rumus Sn diberikan dalam bentuk fungsi kuadrat An² + Bn.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (16, 8, 'Barisan dan Deret Geometri', 'barisan-dan-deret-geometri', 'Rasio perbandingan antarsuku, jumlah deret geometri berhingga dan deret konvergen tak hingga.', NULL, 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (46, 16, 'Definisi Dasar Rasio & Suku ke-n Geometri', 'teks-ilustrasi', 'Pola Perkalian Tetap (Rasio)

Barisan geometri adalah barisan bilangan di mana perbandingan (rasio r) antara dua suku yang berurutan selalu bernilai tetap. Pertumbuhannya bersifat perkalian kelipatan eksponensial.

Rincian Materi:
1. a = suku pertama.
2. r = rasio pengali antarsuku.
3. Pangkat rasio pada suku ke-n adalah (n - 1).
4. Contoh: barisan 2, 6, 18, 54, ... memiliki a = 2 dan r = 6 / 2 = 3.

Catatan Penting:
Rasio bisa bernilai negatif, yang menyebabkan tanda suku bergantian positif dan negatif.', '[\"a = suku pertama.\",\"r = rasio pengali antarsuku.\",\"Pangkat rasio pada suku ke-n adalah (n - 1).\",\"Contoh: barisan 2, 6, 18, 54, ... memiliki a = 2 dan r = 6 \\/ 2 = 3.\"]', 'Rasio bisa bernilai negatif, yang menyebabkan tanda suku bergantian positif dan negatif.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (47, 16, 'Contoh Bentuk Jumlah Deret Geometri Berhingga (Sn)', 'teks-ilustrasi', 'Menghitung Penjumlahan Deret Geometri

Jumlah n suku pertama deret geometri dirumuskan dengan memanfaatkan pemfaktoran aljabar selisih perpangkatan.

Rincian Materi:
1. Jika r > 1: gunakan rumus (r^n - 1) / (r - 1) agar penyebut bernilai positif.
2. Jika r < 1: gunakan rumus (1 - r^n) / (1 - r) agar penyebut bernilai positif.
3. Jika r = 1: Sn = n × a.

Catatan Penting:
Perhatikan posisi tanda kurung: r^n dipangkatkan n terlebih dahulu sebelum dikurangi 1.', '[\"Jika r > 1: gunakan rumus (r^n - 1) \\/ (r - 1) agar penyebut bernilai positif.\",\"Jika r < 1: gunakan rumus (1 - r^n) \\/ (1 - r) agar penyebut bernilai positif.\",\"Jika r = 1: Sn = n × a.\"]', 'Perhatikan posisi tanda kurung: r^n dipangkatkan n terlebih dahulu sebelum dikurangi 1.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (48, 16, 'Penjelasan Deret Geometri Tak Hingga Konvergen', 'teks-ilustrasi', 'Deret Berhingga Menuju Suatu Titik Batas

Jika jumlah suku diteruskan hingga tak berhingga banyaknya dan nilai mutlak rasio lebih kecil dari satu (|r| < 1), deret tersebut disebut konvergen karena nilai sukunya semakin lama semakin mendekati nol dan jumlah totalnya memiliki nilai pasti.

Rincian Materi:
1. Syarat deret konvergen: -1 < r < 1.
2. Karena r^n mendekati 0 saat n menuju tak terhingga, rumus Sn menyusut menjadi a / (1 - r).
3. Aplikasi terkenal: panjang lintasan pantulan bola jatuh hingga berhenti total = h_awal + 2 × S_takhingga pantulan.

Catatan Penting:
Jika |r| ≥ 1, deret bersifat divergen dan jumlahnya tak terhingga (±∞).', '[\"Syarat deret konvergen: -1 < r < 1.\",\"Karena r^n mendekati 0 saat n menuju tak terhingga, rumus Sn menyusut menjadi a \\/ (1 - r).\",\"Aplikasi terkenal: panjang lintasan pantulan bola jatuh hingga berhenti total = h_awal + 2 × S_takhingga pantulan.\"]', 'Jika |r| ≥ 1, deret bersifat divergen dan jumlahnya tak terhingga (±∞).', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');

-- Subjects & Slides Kelas XI
-- Subject: Matrik
INSERT INTO `subjects` (`id`, `class_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `quiz_url`, `created_at`, `updated_at`) VALUES (9, 2, 'Matrik', 'matriks', 'Operasi aljabar matriks, determinan, invers ordo 2×2 dan 3×3, serta persamaan matriks.', NULL, 1, NULL, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (17, 9, 'Pengertian dan Ordo Matriks', 'pengertian-matriks', 'Definisi matriks, pemahaman baris dan kolom, serta penjelasan ordo.', NULL, 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (49, 17, 'Definisi Dasar Matriks', 'teks-ilustrasi', 'Apa itu Matriks?

Matriks adalah susunan bilangan, parameter, atau ekspresi matematika yang ditata rapi dalam baris (horizontal) dan kolom (vertikal) membentuk persegi panjang, diapit tanda kurung siku atau kurung biasa. Nilai-nilai di dalam susunan tersebut dinamakan elemen matriks.

Rincian Materi:
1. Baris berjalan secara mendatar dari kiri ke kanan (arah horizontal).
2. Kolom berjalan secara tegak dari atas ke bawah (arah vertikal).
3. Elemen dilambangkan aij, di mana i = posisi baris dan j = posisi kolom.
4. Matriks biasanya diberi nama menggunakan huruf kapital tebal seperti A, B, X.

Catatan Penting:
Letak posisi elemen tidak boleh dipertukarkan karena nilainya mewakili variabel tertentu.', '[\"Baris berjalan secara mendatar dari kiri ke kanan (arah horizontal).\",\"Kolom berjalan secara tegak dari atas ke bawah (arah vertikal).\",\"Elemen dilambangkan aij, di mana i = posisi baris dan j = posisi kolom.\",\"Matriks biasanya diberi nama menggunakan huruf kapital tebal seperti A, B, X.\"]', 'Letak posisi elemen tidak boleh dipertukarkan karena nilainya mewakili variabel tertentu.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (50, 17, 'Contoh Bentuk Matriks A (Ordo 2×3)', 'teks-ilustrasi', 'Membaca Baris dan Kolom

Untuk memahami notasi elemen secara konkret, cermati matriks A berordo 2×3 di bawah ini yang memuat 2 baris dan 3 kolom.

Rincian Materi:
1. Baris ke-1 memuat elemen: 2, -1, dan 4.
2. Baris ke-2 memuat elemen: 5, 0, dan 3.
3. Kolom ke-1 memuat elemen: 2 dan 5.
4. Kolom ke-2 memuat elemen: -1 dan 0.
5. Kolom ke-3 memuat elemen: 4 dan 3.

Catatan Penting:
Jumlah seluruh elemen pada matriks adalah hasil kali baris × kolom (2 × 3 = 6 elemen).', '[\"Baris ke-1 memuat elemen: 2, -1, dan 4.\",\"Baris ke-2 memuat elemen: 5, 0, dan 3.\",\"Kolom ke-1 memuat elemen: 2 dan 5.\",\"Kolom ke-2 memuat elemen: -1 dan 0.\",\"Kolom ke-3 memuat elemen: 4 dan 3.\"]', 'Jumlah seluruh elemen pada matriks adalah hasil kali baris × kolom (2 × 3 = 6 elemen).', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (51, 17, 'Penjelasan Elemen dan Ukuran Ordo', 'teks-ilustrasi', 'Notasi Ordo m × n

Ukuran suatu matriks dinyatakan oleh ordonya: m × n (m menyatakan jumlah baris dan n menyatakan jumlah kolom).

Rincian Materi:
1. a12: elemen yang terletak pada pertemuan Baris ke-1 dan Kolom ke-2, yaitu -1.
2. a23: elemen yang terletak pada pertemuan Baris ke-2 dan Kolom ke-3, yaitu 3.
3. Matriks Persegi: matriks yang memiliki jumlah baris sama dengan jumlah kolom (m = n).
4. Matriks Baris: matriks yang hanya memiliki 1 baris (1 × n).
5. Matriks Kolom: matriks yang hanya memiliki 1 kolom (m × 1).

Catatan Penting:
Dua matriks dikatakan sama jika dan hanya jika ordonya sama dan setiap elemen seletaknya bernilai identik.', '[\"a12: elemen yang terletak pada pertemuan Baris ke-1 dan Kolom ke-2, yaitu -1.\",\"a23: elemen yang terletak pada pertemuan Baris ke-2 dan Kolom ke-3, yaitu 3.\",\"Matriks Persegi: matriks yang memiliki jumlah baris sama dengan jumlah kolom (m = n).\",\"Matriks Baris: matriks yang hanya memiliki 1 baris (1 × n).\",\"Matriks Kolom: matriks yang hanya memiliki 1 kolom (m × 1).\"]', 'Dua matriks dikatakan sama jika dan hanya jika ordonya sama dan setiap elemen seletaknya bernilai identik.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (18, 9, 'Operasi Matriks', 'operasi-matriks', 'Penjumlahan, pengurangan, perkalian skalar, dan perkalian dua matriks.', NULL, 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (52, 18, 'Definisi Dasar Penjumlahan & Pengurangan', 'teks-ilustrasi', 'Operasi Elemen Seletak

Dua matriks dapat dijumlahkan atau dikurangkan hanya jika keduanya memiliki ORDO YANG SAMA PERSIS. Operasi dilakukan dengan menjumlahkan atau mengurangkan elemen-elemen yang seletak posisinya.

Rincian Materi:
1. Periksa apakah ordo kedua matriks identik (misal sama-sama 2×2).
2. Operasikan elemen baris 1 kolom 1 dengan elemen baris 1 kolom 1.
3. Lakukan hal yang sama untuk setiap posisi elemen lainnya.
4. Penjumlahan matriks bersifat komutatif: A + B = B + A.

Catatan Penting:
Matriks dengan ordo berbeda (misal 2×2 dan 2×3) TIDAK BISA dijumlahkan.', '[\"Periksa apakah ordo kedua matriks identik (misal sama-sama 2×2).\",\"Operasikan elemen baris 1 kolom 1 dengan elemen baris 1 kolom 1.\",\"Lakukan hal yang sama untuk setiap posisi elemen lainnya.\",\"Penjumlahan matriks bersifat komutatif: A + B = B + A.\"]', 'Matriks dengan ordo berbeda (misal 2×2 dan 2×3) TIDAK BISA dijumlahkan.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (53, 18, 'Contoh Bentuk Perkalian Skalar & Perkalian Dua Matriks', 'teks-ilustrasi', 'Aturan Baris Kali Kolom

Perkalian matriks A dan B hanya mungkin dilakukan jika jumlah kolom matriks pertama sama dengan jumlah baris matriks kedua. Elemen baris matriks kiri dikalikan dengan elemen kolom matriks kanan lalu dijumlahkan.

Rincian Materi:
1. Ordo hasil: Matriks (m × k) dikali Matriks (k × n) menghasilkan matriks berordo (m × n).
2. Baris 1 Kolom 1 = (a × e) + (b × g).
3. Baris 1 Kolom 2 = (a × f) + (b × h).
4. Baris 2 Kolom 1 = (c × e) + (d × g).
5. Baris 2 Kolom 2 = (c × f) + (d × h).

Catatan Penting:
Perkalian matriks TIDAK bersifat komutatif: A × B ≠ B × A.', '[\"Ordo hasil: Matriks (m × k) dikali Matriks (k × n) menghasilkan matriks berordo (m × n).\",\"Baris 1 Kolom 1 = (a × e) + (b × g).\",\"Baris 1 Kolom 2 = (a × f) + (b × h).\",\"Baris 2 Kolom 1 = (c × e) + (d × g).\",\"Baris 2 Kolom 2 = (c × f) + (d × h).\"]', 'Perkalian matriks TIDAK bersifat komutatif: A × B ≠ B × A.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (54, 18, 'Penjelasan Transpose Matriks & Matriks Identitas', 'teks-ilustrasi', 'Operasi Penukaran Baris Menjadi Kolom

Transpose matriks A (dilambangkan A^T) diperoleh dengan menukar elemen baris menjadi kolom. Matriks Identitas (I) bertindak seperti angka 1 dalam perkalian biasa.

Rincian Materi:
1. Baris 1 pada A berubah menjadi Kolom 1 pada A^T.
2. Baris 2 pada A berubah menjadi Kolom 2 pada A^T.
3. Jika A = A^T, maka matriks A disebut matriks simetris.
4. Sifat transpose: (A + B)^T = A^T + B^T dan (A × B)^T = B^T × A^T (posisi dibalik).

Catatan Penting:
Matriks identitas I selalu berbentuk matriks persegi dengan diagonal utama bernilai 1 dan elemen lainnya 0.', '[\"Baris 1 pada A berubah menjadi Kolom 1 pada A^T.\",\"Baris 2 pada A berubah menjadi Kolom 2 pada A^T.\",\"Jika A = A^T, maka matriks A disebut matriks simetris.\",\"Sifat transpose: (A + B)^T = A^T + B^T dan (A × B)^T = B^T × A^T (posisi dibalik).\"]', 'Matriks identitas I selalu berbentuk matriks persegi dengan diagonal utama bernilai 1 dan elemen lainnya 0.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (19, 9, 'Determinan Matriks', 'determinan-matriks', 'Langkah menghitung determinan matriks ordo 2×2 dan ordo 3×3 (Aturan Sarrus).', NULL, 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (55, 19, 'Definisi Dasar Determinan Ordo 2×2', 'teks-ilustrasi', 'Skalar Karakteristik Matriks Persegi

Determinan adalah sebuah nilai skalar tunggal yang dihitung dari elemen-elemen suatu matriks persegi. Untuk matriks ordo 2×2, determinan diperoleh dari selisih perkalian elemen diagonal utama dengan diagonal samping.

Rincian Materi:
1. Diagonal utama adalah garis miring dari kiri atas ke kanan bawah: kalikan (a × d).
2. Diagonal samping adalah garis miring dari kanan atas ke kiri bawah: kalikan (b × c).
3. Kurangkan hasil diagonal utama dengan diagonal samping: ad - bc.

Catatan Penting:
Gunakan garis tegak lurus lurus |A| untuk notasi determinan, bukan kurung siku.', '[\"Diagonal utama adalah garis miring dari kiri atas ke kanan bawah: kalikan (a × d).\",\"Diagonal samping adalah garis miring dari kanan atas ke kiri bawah: kalikan (b × c).\",\"Kurangkan hasil diagonal utama dengan diagonal samping: ad - bc.\"]', 'Gunakan garis tegak lurus lurus |A| untuk notasi determinan, bukan kurung siku.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (56, 19, 'Contoh Bentuk Determinan Ordo 3×3 (Metode Sarrus)', 'teks-ilustrasi', 'Aturan Perkalian Diagonal Tiga Ordo

Metode Sarrus mempermudah perhitungan determinan matriks 3×3 dengan menyalin kolom ke-1 dan ke-2 di sebelah kanan matriks asal, lalu menjumlahkan hasil kali 3 diagonal utama dan mengurangkannya dengan 3 diagonal samping.

Rincian Materi:
1. Salin kolom 1 dan kolom 2 ke sisi kanan.
2. Tarik 3 garis panah serong kanan bawah (diberi tanda plus +).
3. Tarik 3 garis panah serong kiri bawah (diberi tanda minus -).
4. Jumlahkan seluruh komponen positif dan kurangkan dengan seluruh komponen negatif.

Catatan Penting:
Metode Sarrus tidak dapat dipakai untuk matriks ordo 4×4 ke atas (gunakan ekspansi kofaktor).', '[\"Salin kolom 1 dan kolom 2 ke sisi kanan.\",\"Tarik 3 garis panah serong kanan bawah (diberi tanda plus +).\",\"Tarik 3 garis panah serong kiri bawah (diberi tanda minus -).\",\"Jumlahkan seluruh komponen positif dan kurangkan dengan seluruh komponen negatif.\"]', 'Metode Sarrus tidak dapat dipakai untuk matriks ordo 4×4 ke atas (gunakan ekspansi kofaktor).', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (57, 19, 'Penjelasan Sifat-Sifat Determinan & Matriks Singular', 'teks-ilustrasi', 'Kondisi Matriks Singular

Jika nilai determinan suatu matriks persegi sama dengan nol (|A| = 0), maka matriks tersebut dinamakan matriks singular. Matriks singular TIDAK MEMILIKI invers.

Rincian Materi:
1. Determinan hasil kali sama dengan perkalian determinan: det(AB) = det(A) · det(B).
2. Determinan matriks transpose sama dengan determinan aslinya: det(A^T) = det(A).
3. Jika terdapat baris/kolom yang seluruh elemennya bernilai 0, maka det(A) = 0.
4. Jika dua baris atau dua kolom bernilai sama atau sebanding, maka det(A) = 0.

Catatan Penting:
Soal sering menanyakan: \"Tentukan nilai k agar matriks berikut tidak memiliki invers\" (artinya set determinan = 0).', '[\"Determinan hasil kali sama dengan perkalian determinan: det(AB) = det(A) · det(B).\",\"Determinan matriks transpose sama dengan determinan aslinya: det(A^T) = det(A).\",\"Jika terdapat baris\\/kolom yang seluruh elemennya bernilai 0, maka det(A) = 0.\",\"Jika dua baris atau dua kolom bernilai sama atau sebanding, maka det(A) = 0.\"]', 'Soal sering menanyakan: \"Tentukan nilai k agar matriks berikut tidak memiliki invers\" (artinya set determinan = 0).', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (20, 9, 'Invers Matriks', 'invers-matriks', 'Menentukan matriks kebalikan dengan rumus adjoint dan determinan.', NULL, 4, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (58, 20, 'Definisi Dasar Matriks Invers', 'teks-ilustrasi', 'Konsep Kebalikan Perkalian

Invers dari matriks persegi A (dilambangkan A⁻¹) adalah matriks yang jika dikalikan dengan matriks A akan menghasilkan matriks identitas I. Suatu matriks memiliki invers jika dan hanya jika determinannya bukan nol (matriks non-singular).

Rincian Materi:
1. Cek nilai determinan |A|. Jika |A| = 0, invers tidak ada.
2. Jika |A| ≠ 0, lanjutkan perhitungan dengan rumus adjoint.
3. Invers bersifat unik (hanya ada satu kebalikan pasti).
4. Sifat pembalikan ganda: (A⁻¹)⁻¹ = A.

Catatan Penting:
Hanya matriks persegi (jumlah baris = jumlah kolom) yang berpeluang memiliki invers.', '[\"Cek nilai determinan |A|. Jika |A| = 0, invers tidak ada.\",\"Jika |A| ≠ 0, lanjutkan perhitungan dengan rumus adjoint.\",\"Invers bersifat unik (hanya ada satu kebalikan pasti).\",\"Sifat pembalikan ganda: (A⁻¹)⁻¹ = A.\"]', 'Hanya matriks persegi (jumlah baris = jumlah kolom) yang berpeluang memiliki invers.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (59, 20, 'Contoh Bentuk Rumus Invers Ordo 2×2', 'teks-ilustrasi', 'Tukar Posisi dan Ubah Tanda

Untuk matriks 2×2, adjoint diperoleh dengan menukar tempat elemen pada diagonal utama dan mengubah tanda (mengalikan -1) elemen pada diagonal samping.

Rincian Materi:
1. Hitung nilai determinan det(A) = ad - bc.
2. Tukar posisi elemen a dan d pada diagonal utama (d di kiri atas, a di kanan bawah).
3. Ubah tanda b dan c menjadi -b dan -c pada diagonal samping.
4. Kalikan matriks adjoint tersebut dengan skalar 1 / det(A).

Catatan Penting:
Ingat: diagonal utama TUKAR POSISI, diagonal samping UBAH TANDA.', '[\"Hitung nilai determinan det(A) = ad - bc.\",\"Tukar posisi elemen a dan d pada diagonal utama (d di kiri atas, a di kanan bawah).\",\"Ubah tanda b dan c menjadi -b dan -c pada diagonal samping.\",\"Kalikan matriks adjoint tersebut dengan skalar 1 \\/ det(A).\"]', 'Ingat: diagonal utama TUKAR POSISI, diagonal samping UBAH TANDA.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (60, 20, 'Penjelasan Menyelesaikan Persamaan Matriks AX = B', 'teks-ilustrasi', 'Aplikasi Invers pada Sistem Persamaan

Karena matriks tidak mengenal operasi pembagian langsung, pencarian matriks variabel X dilakukan dengan mengalikan kedua ruas dengan matriks invers.

Rincian Materi:
1. Jika matriks koefisien A berada di sebelah KIRI variabel X: kalikan A⁻¹ dari sebelah KIRI ruas kanan: X = A⁻¹ B.
2. Jika matriks koefisien A berada di sebelah KANAN variabel X: kalikan A⁻¹ dari sebelah KANAN ruas kanan: X = B A⁻¹.
3. Sifat invers perkalian: (AB)⁻¹ = B⁻¹ A⁻¹ (posisi dibalik).

Catatan Penting:
Jangan sampai terbalik: A⁻¹ B tidak sama dengan B A⁻¹.', '[\"Jika matriks koefisien A berada di sebelah KIRI variabel X: kalikan A⁻¹ dari sebelah KIRI ruas kanan: X = A⁻¹ B.\",\"Jika matriks koefisien A berada di sebelah KANAN variabel X: kalikan A⁻¹ dari sebelah KANAN ruas kanan: X = B A⁻¹.\",\"Sifat invers perkalian: (AB)⁻¹ = B⁻¹ A⁻¹ (posisi dibalik).\"]', 'Jangan sampai terbalik: A⁻¹ B tidak sama dengan B A⁻¹.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');

-- Subject: Transformasi Fungsi
INSERT INTO `subjects` (`id`, `class_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `quiz_url`, `created_at`, `updated_at`) VALUES (10, 2, 'Transformasi Fungsi', 'transformasi-fungsi', 'Translasi vertikal-horizontal, refleksi terhadap sumbu koordinat, dilatasi, dan rotasi.', NULL, 2, NULL, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (21, 10, 'Translasi Fungsi (Pergeseran)', 'translasi-fungsi', 'Pergeseran kurva fungsi secara mendatar ke kiri/kanan dan secara tegak ke atas/bawah.', NULL, 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (61, 21, 'Definisi Dasar Translasi Grafik', 'teks-ilustrasi', 'Pergeseran Posisi Kurva

Translasi adalah transformasi geometri yang menggeser seluruh titik pada kurva grafik fungsi sejauh jarak tertentu ke arah mendatar (horizontal) dan/atau tegak (vertikal) tanpa mengubah bentuk, ukuran, maupun orientasi grafik asalnya.

Rincian Materi:
1. a menyatakan besar pergeseran searah sumbu X (horizontal).
2. b menyatakan besar pergeseran searah sumbu Y (vertikal).
3. Setiap titik asal (x, y) berpindah ke bayangan (x\', y\') = (x + a, y + b).

Catatan Penting:
Perhatikan perbedaan tanda: pada persamaan fungsi, pergeseran horisontal a ditulis sebagai (x - a).', '[\"a menyatakan besar pergeseran searah sumbu X (horizontal).\",\"b menyatakan besar pergeseran searah sumbu Y (vertikal).\",\"Setiap titik asal (x, y) berpindah ke bayangan (x\', y\') = (x + a, y + b).\"]', 'Perhatikan perbedaan tanda: pada persamaan fungsi, pergeseran horisontal a ditulis sebagai (x - a).', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (62, 21, 'Contoh Bentuk Translasi Horisontal vs Vertikal', 'teks-ilustrasi', 'Aturan Aljabar Pergeseran

Operasi penambahan/pengurangan di DALAM tanda fungsi f(x) mempengaruhi sumbu mendatar X, sedangkan di LUAR tanda fungsi f(x) mempengaruhi sumbu tegak Y.

Rincian Materi:
1. f(x - 3): menggeser seluruh kurva 3 satuan ke arah kanan.
2. f(x + 2): menggeser seluruh kurva 2 satuan ke arah kiri.
3. f(x) + 4: menggeser seluruh kurva 4 satuan ke arah atas.
4. f(x) - 5: menggeser seluruh kurva 5 satuan ke arah bawah.

Catatan Penting:
Trik ingat: Pergeseran horisontal X selalu \"berlawanan tanda\" dengan aljabar kurvanya.', '[\"f(x - 3): menggeser seluruh kurva 3 satuan ke arah kanan.\",\"f(x + 2): menggeser seluruh kurva 2 satuan ke arah kiri.\",\"f(x) + 4: menggeser seluruh kurva 4 satuan ke arah atas.\",\"f(x) - 5: menggeser seluruh kurva 5 satuan ke arah bawah.\"]', 'Trik ingat: Pergeseran horisontal X selalu \"berlawanan tanda\" dengan aljabar kurvanya.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (63, 21, 'Penjelasan Vektor Translasi pada Titik Puncak Parabola', 'teks-ilustrasi', 'Translasi Titik Kunci

Cara paling mudah membuat grafik hasil translasi adalah dengan memindahkan titik-titik kuncinya (seperti titik puncak parabola atau titik potong) menggunakan vektor translasi T.

Rincian Materi:
1. Kurva dasar y = x² memiliki puncak di (0, 0).
2. Dengan translasi T = (2, 3)^T, puncak baru berpindah ke (0 + 2, 0 + 3) = (2, 3).
3. Sumbu simetri baru berubah menjadi x = 2.
4. Bentuk bukaan kurva parabola tetap sama persis dengan kurva dasar.

Catatan Penting:
Bentuk kanonik parabola y = a(x - h)² + k langsung menunjukkan puncak (h, k) hasil translasi.', '[\"Kurva dasar y = x² memiliki puncak di (0, 0).\",\"Dengan translasi T = (2, 3)^T, puncak baru berpindah ke (0 + 2, 0 + 3) = (2, 3).\",\"Sumbu simetri baru berubah menjadi x = 2.\",\"Bentuk bukaan kurva parabola tetap sama persis dengan kurva dasar.\"]', 'Bentuk kanonik parabola y = a(x - h)² + k langsung menunjukkan puncak (h, k) hasil translasi.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (22, 10, 'Refleksi dan Dilatasi Fungsi', 'refleksi-dan-dilatasi-fungsi', 'Pencerminan terhadap sumbu koordinat serta peregangan dan pemampatan grafik fungsi.', NULL, 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (64, 22, 'Definisi Dasar Refleksi Sumbu X dan Sumbu Y', 'teks-ilustrasi', 'Pencerminan Grafik Fungsi

Refleksi membalikkan kurva grafik terhadap suatu garis cermin acuan (sumbu X atau sumbu Y), menghasilkan bayangan cermin dengan bentuk yang kongruen namun orientasi terbalik.

Rincian Materi:
1. Refleksi sumbu X: kalikan seluruh fungsi dengan minus, y = -f(x). Bagian atas sumbu X dibalik ke bawah, bagian bawah dibalik ke atas.
2. Refleksi sumbu Y: ganti variabel x menjadi -x, y = f(-x). Kurva di sisi kanan sumbu Y dicerminkan ke kiri dan sebaliknya.
3. Refleksi terhadap titik asal (0, 0): y = -f(-x).

Catatan Penting:
Fungsi genap memenuhi f(-x) = f(x) (simetris terhadap sumbu Y), fungsi ganjil f(-x) = -f(x) (simetris titik pusat).', '[\"Refleksi sumbu X: kalikan seluruh fungsi dengan minus, y = -f(x). Bagian atas sumbu X dibalik ke bawah, bagian bawah dibalik ke atas.\",\"Refleksi sumbu Y: ganti variabel x menjadi -x, y = f(-x). Kurva di sisi kanan sumbu Y dicerminkan ke kiri dan sebaliknya.\",\"Refleksi terhadap titik asal (0, 0): y = -f(-x).\"]', 'Fungsi genap memenuhi f(-x) = f(x) (simetris terhadap sumbu Y), fungsi ganjil f(-x) = -f(x) (simetris titik pusat).', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (65, 22, 'Contoh Bentuk Dilatasi (Peregangan & Pemampatan)', 'teks-ilustrasi', 'Penskalaan Ukuran Kurva

Dilatasi mengubah ukuran grafik menjadi lebih sempit, ramping, melebar, atau memipih berdasarkan faktor skala k.

Rincian Materi:
1. Jika c > 1 pada y = c·f(x): kurva meregang (tertarik vertikal menjauhi sumbu X).
2. Jika 0 < c < 1 pada y = c·f(x): kurva memipih (tertekan vertikal mendekati sumbu X).
3. Jika k > 1 pada y = f(k·x): kurva memampat secara horizontal sebesar faktor 1/k.

Catatan Penting:
Dilatasi vertikal menjaga titik potong sumbu X tetap berada di tempatnya.', '[\"Jika c > 1 pada y = c·f(x): kurva meregang (tertarik vertikal menjauhi sumbu X).\",\"Jika 0 < c < 1 pada y = c·f(x): kurva memipih (tertekan vertikal mendekati sumbu X).\",\"Jika k > 1 pada y = f(k·x): kurva memampat secara horizontal sebesar faktor 1\\/k.\"]', 'Dilatasi vertikal menjaga titik potong sumbu X tetap berada di tempatnya.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (66, 22, 'Penjelasan Kombinasi Transformasi Beruntun', 'teks-ilustrasi', 'Urutan Pengerjaan Transformasi

Ketika sebuah fungsi mengalami beberapa transformasi sekaligus (misal dilatasi disusul translasi), urutan operasi matematika wajib diperhatikan secara hierarkis.

Rincian Materi:
1. Langkah 1: Lakukan peregangan/refleksi horizontal dengan faktor b.
2. Langkah 2: Lakukan pergeseran (translasi) horizontal sejauh h.
3. Langkah 3: Lakukan peregangan/refleksi vertikal dengan faktor a.
4. Langkah 4: Lakukan pergeseran vertikal sejauh k.

Catatan Penting:
Pastikan memfaktorkan koefisien x di dalam kurung sebelum membaca nilai pergeseran h.', '[\"Langkah 1: Lakukan peregangan\\/refleksi horizontal dengan faktor b.\",\"Langkah 2: Lakukan pergeseran (translasi) horizontal sejauh h.\",\"Langkah 3: Lakukan peregangan\\/refleksi vertikal dengan faktor a.\",\"Langkah 4: Lakukan pergeseran vertikal sejauh k.\"]', 'Pastikan memfaktorkan koefisien x di dalam kurung sebelum membaca nilai pergeseran h.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');

-- Subject: Biavariat
INSERT INTO `subjects` (`id`, `class_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `quiz_url`, `created_at`, `updated_at`) VALUES (11, 2, 'Biavariat', 'bivariat', 'Analisis data dua variabel, diagram pencar (scatter plot), korelasi Pearson, dan garis regresi linear.', NULL, 3, NULL, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (23, 11, 'Diagram Pencar dan Korelasi', 'diagram-pencar-dan-korelasi', 'Mengidentifikasi tren data, hubungan positif/negatif, dan koefisien korelasi Pearson.', NULL, 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (67, 23, 'Definisi Dasar Data Bivariat & Diagram Pencar', 'teks-ilustrasi', 'Hubungan Antara Dua Variabel

Data bivariat adalah data yang terdiri dari pasangan dua variabel kuantitatif: variabel independen/bebas (X) dan variabel dependen/terikat (Y). Diagram pencar (scatter plot) menyajikan pasangan nilai (xi, yi) sebagai kumpulan titik koordinat untuk mengamati tren pola keterkaitan.

Rincian Materi:
1. Variabel X diletakkan pada sumbu horizontal (variabel penjelas / prediktor).
2. Variabel Y diletakkan pada sumbu vertikal (variabel respon).
3. Plot setiap pasangan data sebagai satu titik titik pada bidang.
4. Amati apakah sebaran titik membentuk pola garis lurus, kurva melengkung, atau acak.

Catatan Penting:
Diagram pencar adalah langkah visual pertama sebelum melakukan pemodelan matematika lanjut.', '[\"Variabel X diletakkan pada sumbu horizontal (variabel penjelas \\/ prediktor).\",\"Variabel Y diletakkan pada sumbu vertikal (variabel respon).\",\"Plot setiap pasangan data sebagai satu titik titik pada bidang.\",\"Amati apakah sebaran titik membentuk pola garis lurus, kurva melengkung, atau acak.\"]', 'Diagram pencar adalah langkah visual pertama sebelum melakukan pemodelan matematika lanjut.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (68, 23, 'Contoh Bentuk Tren Korelasi Positif, Negatif, & Nol', 'teks-ilustrasi', 'Membaca Arah Hubungan Titik Data

Tren hubungan antara variabel X dan Y dapat dibedakan dari arah kemiringan sebaran titik pada diagram pencar.

Rincian Materi:
1. Contoh korelasi positif: lama jam belajar (X) terhadap nilai ujian (Y).
2. Contoh korelasi negatif: harga barang (X) terhadap jumlah permintaan konsumen (Y).
3. Korelasi non-linear: titik membentuk pola parabola kurva U.

Catatan Penting:
Korelasi hanya mengukur derajat asosiasi keeratan hubungan, BUKAN hubungan sebab-akibat (kausalitas).', '[\"Contoh korelasi positif: lama jam belajar (X) terhadap nilai ujian (Y).\",\"Contoh korelasi negatif: harga barang (X) terhadap jumlah permintaan konsumen (Y).\",\"Korelasi non-linear: titik membentuk pola parabola kurva U.\"]', 'Korelasi hanya mengukur derajat asosiasi keeratan hubungan, BUKAN hubungan sebab-akibat (kausalitas).', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (69, 23, 'Penjelasan Koefisien Korelasi Pearson (r)', 'teks-ilustrasi', 'Mengukur Kekuatan Hubungan Linear

Koefisien korelasi Pearson (r) adalah ukuran numerik terstandarisasi yang mengukur kekuatan dan arah hubungan linear antara dua variabel pada rentang nilai dari -1 hingga +1.

Rincian Materi:
1. r = +1: korelasi linear positif sempurna (seluruh titik berada persis pada satu garis naik).
2. 0,7 ≤ r < 1: hubungan linear positif sangat kuat.
3. r = 0: tidak ada hubungan linear sama sekali.
4. -1 < r ≤ -0,7: hubungan linear negatif sangat kuat.
5. r = -1: korelasi linear negatif sempurna.

Catatan Penting:
Nilai r tidak memiliki satuan dan tidak terpengaruh oleh perubahan skala pengukuran variabel.', '[\"r = +1: korelasi linear positif sempurna (seluruh titik berada persis pada satu garis naik).\",\"0,7 ≤ r < 1: hubungan linear positif sangat kuat.\",\"r = 0: tidak ada hubungan linear sama sekali.\",\"-1 < r ≤ -0,7: hubungan linear negatif sangat kuat.\",\"r = -1: korelasi linear negatif sempurna.\"]', 'Nilai r tidak memiliki satuan dan tidak terpengaruh oleh perubahan skala pengukuran variabel.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (24, 11, 'Regresi Linear Sederhana', 'regresi-linear-sederhana', 'Menentukan garis tren linear terbaik (metode kuadrat terkecil) untuk prediksi nilai.', NULL, 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (70, 24, 'Definisi Dasar Garis Best-Fit (Regresi)', 'teks-ilustrasi', 'Pemodelan Garis Prediksi

Garis regresi linear adalah garis lurus yang paling tepat mewakili tren sebaran data bivariat. Garis ini ditentukan menggunakan metode kuadrat terkecil (ordinary least squares) yang meminimalkan jumlah kuadrat jarak vertikal (residual/error) dari setiap titik data ke garis tersebut.

Rincian Materi:
1. ŷ (y topi) adalah nilai estimasi atau taksiran variabel Y.
2. x adalah nilai variabel bebas yang dimasukkan.
3. a adalah titik potong intersep pada sumbu Y (nilai ŷ saat x = 0).
4. b adalah koefisien regresi atau gradien kemiringan garis.

Catatan Penting:
Garis regresi kuadrat terkecil selalu melewati titik rata-rata koordinat (x̄, ȳ).', '[\"ŷ (y topi) adalah nilai estimasi atau taksiran variabel Y.\",\"x adalah nilai variabel bebas yang dimasukkan.\",\"a adalah titik potong intersep pada sumbu Y (nilai ŷ saat x = 0).\",\"b adalah koefisien regresi atau gradien kemiringan garis.\"]', 'Garis regresi kuadrat terkecil selalu melewati titik rata-rata koordinat (x̄, ȳ).', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (71, 24, 'Contoh Bentuk Rumus Gradien b & Intersep a', 'teks-ilustrasi', 'Menghitung Parameter Garis Regresi

Parameter b dan a dihitung dari data observasi sampel dengan formula turunan kuadrat terkecil.

Rincian Materi:
1. Buat tabel bantu: kolom x, y, x², y², dan x·y.
2. Jumlahkan masing-masing kolom untuk mendapatkan Σx, Σy, Σx², Σxy.
3. Hitung nilai kemiringan b terlebih dahulu menggunakan rumus di atas.
4. Hitung nilai rata-rata x̄ dan ȳ, lalu tentukan nilai intersep a = ȳ - b(x̄).
5. Tuliskan persamaan akhir regresi: ŷ = a + bx.

Catatan Penting:
Perhatikan penyebut b: memuat nΣx² - (Σx)², BUKAN nilai y.', '[\"Buat tabel bantu: kolom x, y, x², y², dan x·y.\",\"Jumlahkan masing-masing kolom untuk mendapatkan Σx, Σy, Σx², Σxy.\",\"Hitung nilai kemiringan b terlebih dahulu menggunakan rumus di atas.\",\"Hitung nilai rata-rata x̄ dan ȳ, lalu tentukan nilai intersep a = ȳ - b(x̄).\",\"Tuliskan persamaan akhir regresi: ŷ = a + bx.\"]', 'Perhatikan penyebut b: memuat nΣx² - (Σx)², BUKAN nilai y.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (72, 24, 'Penjelasan Koefisien Determinasi R² & Interpolasi', 'teks-ilustrasi', 'Evaluasi Akurasi Model Regresi

Koefisien determinasi R² (kuadrat dari r) menyatakan persentase variasi variabel Y yang dapat dijelaskan oleh variabel X melalui model regresi tersebut.

Rincian Materi:
1. Jika r = 0,9, maka R² = 0,81 (81% variasi Y disebabkan oleh X, 19% oleh faktor lain).
2. Interpolasi: memprediksi nilai ŷ untuk nilai x yang masih berada di dalam rentang data sampel (akurat).
3. Ekstrapolasi: memprediksi nilai ŷ untuk nilai x yang berada jauh di luar rentang data sampel (berisiko tinggi).

Catatan Penting:
Hindari melakukan ekstrapolasi terlalu jauh karena tren belum tentu tetap linear di masa mendatang.', '[\"Jika r = 0,9, maka R² = 0,81 (81% variasi Y disebabkan oleh X, 19% oleh faktor lain).\",\"Interpolasi: memprediksi nilai ŷ untuk nilai x yang masih berada di dalam rentang data sampel (akurat).\",\"Ekstrapolasi: memprediksi nilai ŷ untuk nilai x yang berada jauh di luar rentang data sampel (berisiko tinggi).\"]', 'Hindari melakukan ekstrapolasi terlalu jauh karena tren belum tentu tetap linear di masa mendatang.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');

-- Subject: Peluang
INSERT INTO `subjects` (`id`, `class_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `quiz_url`, `created_at`, `updated_at`) VALUES (12, 2, 'Peluang', 'peluang', 'Kaidah pencacahan, permutasi, kombinasi, peluang saling lepas, saling bebas, dan bersyarat.', NULL, 4, NULL, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (25, 12, 'Kaidah Pencacahan, Permutasi, dan Kombinasi', 'kaidah-pencacahan-permutasi-kombinasi', 'Membedakan permasalahan urutan penting (permutasi) dan urutan diabaikan (kombinasi).', NULL, 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (73, 25, 'Definisi Dasar Kaidah Pengisian Tempat & Faktorial', 'teks-ilustrasi', 'Aturan Perkalian Pencacahan

Jika suatu kegiatan pertama dapat dilakukan dengan k1 cara berbeda, kegiatan kedua dengan k2 cara, dan seterusnya hingga kegiatan ke-n dengan kn cara, maka keseluruhan rangkaian kegiatan tersebut dapat dilakukan secara bersamaan dengan k1 × k2 × ... × kn cara.

Rincian Materi:
1. Metode aturan perkalian sering divisualisasikan dengan diagram pohon atau kotak pengisian tempat (filling slots).
2. Notasi faktorial (!) adalah perkalian berurutan dari bilangan bulat positif n turun hingga 1.
3. Definisi khusus kesepakatan matematis: nol faktorial 0! = 1.

Catatan Penting:
Aturan perkalian digunakan untuk kegiatan yang dilakukan sekaligus/berurutan.', '[\"Metode aturan perkalian sering divisualisasikan dengan diagram pohon atau kotak pengisian tempat (filling slots).\",\"Notasi faktorial (!) adalah perkalian berurutan dari bilangan bulat positif n turun hingga 1.\",\"Definisi khusus kesepakatan matematis: nol faktorial 0! = 1.\"]', 'Aturan perkalian digunakan untuk kegiatan yang dilakukan sekaligus/berurutan.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (74, 25, 'Contoh Bentuk Permutasi (Urutan Diperhatikan)', 'teks-ilustrasi', 'Susunan Berurutan yang Berbeda

Permutasi adalah susunan r objek yang dipilih dari n objek berbeda dengan MEMPERHATIKAN URUTAN. Mengubah urutan akan menghasilkan hasil yang berbeda (AB ≠ BA), seperti penyusunan nomor antrean atau pemilihan jabatan juara 1, 2, 3.

Rincian Materi:
1. n adalah total jumlah objek yang tersedia.
2. r adalah jumlah objek yang dipilih dan disusun.
3. Permutasi dengan unsur sama: P = n! / (k1! × k2! × ...).
4. Permutasi siklis (melingkar mengelilingi meja bundar): P = (n - 1)!.

Catatan Penting:
Kata kunci permutasi: memilih jabatan (ketua/sekretaris), susunan kata, kode sandi, antrean.', '[\"n adalah total jumlah objek yang tersedia.\",\"r adalah jumlah objek yang dipilih dan disusun.\",\"Permutasi dengan unsur sama: P = n! \\/ (k1! × k2! × ...).\",\"Permutasi siklis (melingkar mengelilingi meja bundar): P = (n - 1)!.\"]', 'Kata kunci permutasi: memilih jabatan (ketua/sekretaris), susunan kata, kode sandi, antrean.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (75, 25, 'Penjelasan Kombinasi (Urutan Diabaikan)', 'teks-ilustrasi', 'Memilih Kelompok Tanpa Peringkat

Kombinasi adalah proses pemilihan r objek dari n objek yang ada TANPA MEMPERHATIKAN URUTAN. Pilihan {A, B} dianggap sama dengan {B, A}, seperti memilih delegasi tim perwakilan lomba atau mengambil bola dari kotak.

Rincian Materi:
1. Karena urutan tidak diperhatikan, hasil pembagian faktorial dibagi lagi dengan r!.
2. Sifat simetri kombinasi: C(n, r) = C(n, n - r). Contoh: C(10, 8) = C(10, 2) = 45.
3. Kombinasi selalu bernilai lebih kecil atau sama dengan permutasi.
4. P(n, r) = C(n, r) × r!.

Catatan Penting:
Gunakan trik C(n, r) = C(n, n - r) untuk mempermudah perhitungan angka besar.', '[\"Karena urutan tidak diperhatikan, hasil pembagian faktorial dibagi lagi dengan r!.\",\"Sifat simetri kombinasi: C(n, r) = C(n, n - r). Contoh: C(10, 8) = C(10, 2) = 45.\",\"Kombinasi selalu bernilai lebih kecil atau sama dengan permutasi.\",\"P(n, r) = C(n, r) × r!.\"]', 'Gunakan trik C(n, r) = C(n, n - r) untuk mempermudah perhitungan angka besar.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (26, 12, 'Peluang Kejadian Majemuk', 'peluang-kejadian-majemuk', 'Peluang gabungan kejadian saling lepas, saling bebas, dan peluang bersyarat.', NULL, 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (76, 26, 'Definisi Dasar Ruang Sampel & Peluang Teoritik', 'teks-ilustrasi', 'Probabilitas Kejadian Klasik

Ruang sampel (S) adalah himpunan semua kemungkinan hasil yang dapat terjadi pada suatu percobaan acak. Peluang terjadinya suatu peristiwa A adalah rasio banyaknya anggota peristiwa n(A) terhadap total anggota ruang sampel n(S).

Rincian Materi:
1. P(A) = 0: peristiwa mustahil (tidak mungkin terjadi).
2. P(A) = 1: peristiwa pasti (pasti terjadi).
3. A\' adalah komplemen kejadian A (kejadian bukan A).
4. Frekuensi harapan: Fh(A) = n × P(A) di mana n adalah banyak percobaan.

Catatan Penting:
Jumlah peluang suatu kejadian dan komplemennya selalu sama dengan 1.', '[\"P(A) = 0: peristiwa mustahil (tidak mungkin terjadi).\",\"P(A) = 1: peristiwa pasti (pasti terjadi).\",\"A\' adalah komplemen kejadian A (kejadian bukan A).\",\"Frekuensi harapan: Fh(A) = n × P(A) di mana n adalah banyak percobaan.\"]', 'Jumlah peluang suatu kejadian dan komplemennya selalu sama dengan 1.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (77, 26, 'Contoh Bentuk Kejadian Saling Lepas vs Tidak Saling Lepas', 'teks-ilustrasi', 'Operasi Gabungan \'ATAU\' (Union)

Dua kejadian disebut saling lepas jika keduanya tidak mungkin terjadi bersamaan (irisan kosong A ∩ B = ∅). Jika keduanya bisa terjadi bersamaan, maka peluang irisannya harus dikurangkan agar tidak dihitung ganda.

Rincian Materi:
1. Contoh saling lepas: melempar sebuah dadu, muncul mata dadu 2 ATAU mata dadu 5.
2. Contoh tidak saling lepas: memilih kartu remi, terambil kartu As ATAU kartu bergambar Hati (karena ada kartu As Hati).
3. Kata penghubung \"ATAU\" menandakan operasi gabungan penjumlahan.

Catatan Penting:
Selalu periksa apakah ada irisan bersama sebelum langsung menjumlahkan peluang.', '[\"Contoh saling lepas: melempar sebuah dadu, muncul mata dadu 2 ATAU mata dadu 5.\",\"Contoh tidak saling lepas: memilih kartu remi, terambil kartu As ATAU kartu bergambar Hati (karena ada kartu As Hati).\",\"Kata penghubung \\\"ATAU\\\" menandakan operasi gabungan penjumlahan.\"]', 'Selalu periksa apakah ada irisan bersama sebelum langsung menjumlahkan peluang.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (78, 26, 'Penjelasan Kejadian Saling Bebas & Peluang Bersyarat', 'teks-ilustrasi', 'Operasi Irisan \'DAN\' & Kondisi Prasyarat

Dua kejadian A dan B disebut saling bebas jika terjadinya peristiwa A tidak mempengaruhi peluang terjadinya peristiwa B. Peluang bersyarat P(A|B) adalah peluang A terjadi dengan syarat B sudah terjadi lebih dulu.

Rincian Materi:
1. Contoh saling bebas: melempar dua dadu sekaligus, dadu 1 muncul angka 3 DAN dadu 2 muncul angka 6.
2. Kata penghubung \"DAN\" menandakan operasi perkalian peluang.
3. Contoh bersyarat: mengambil 2 kelereng satu per satu TANPA PENGEMBALIAN (ruang sampel berkurang untuk pengambilan kedua).

Catatan Penting:
Perhatikan apakah pengambilan dilakukan \"dengan pengembalian\" (bebas) atau \"tanpa pengembalian\" (bersyarat).', '[\"Contoh saling bebas: melempar dua dadu sekaligus, dadu 1 muncul angka 3 DAN dadu 2 muncul angka 6.\",\"Kata penghubung \\\"DAN\\\" menandakan operasi perkalian peluang.\",\"Contoh bersyarat: mengambil 2 kelereng satu per satu TANPA PENGEMBALIAN (ruang sampel berkurang untuk pengambilan kedua).\"]', 'Perhatikan apakah pengambilan dilakukan \"dengan pengembalian\" (bebas) atau \"tanpa pengembalian\" (bersyarat).', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');

-- Subject: Bunga Tunggal, Bunga Majemuk dan Anuitas
INSERT INTO `subjects` (`id`, `class_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `quiz_url`, `created_at`, `updated_at`) VALUES (13, 2, 'Bunga Tunggal, Bunga Majemuk dan Anuitas', 'bunga-dan-anuitas', 'Perhitungan matematika keuangan: bunga tunggal, bunga majemuk, nilai anuitas, dan tabel angsuran.', NULL, 5, NULL, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (27, 13, 'Bunga Tunggal dan Bunga Majemuk', 'bunga-tunggal-dan-bunga-majemuk', 'Perbandingan akumulasi modal dengan bunga tetap vs bunga berbunga.', NULL, 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (79, 27, 'Definisi Dasar Bunga Finansial', 'teks-ilustrasi', 'Kompensasi Jasa Keuangan

Bunga adalah imbalan jasa yang dibayarkan oleh peminjam atas dana yang dipinjam, atau kompensasi yang diperoleh penyimpan atas modal yang diinvestasikan. Berdasarkan metode perhitungannya, bunga dibedakan menjadi bunga tunggal dan bunga majemuk.

Rincian Materi:
1. M0 adalah modal awal pokok simpanan atau pinjaman.
2. i adalah tingkat suku bunga per periode (harus diubah ke desimal, misal 5% = 0,05).
3. n adalah durasi jangka waktu penyimpanan.
4. B adalah nominal total pertambahan bunga yang dihasilkan.

Catatan Penting:
Satuan waktu n harus selaras dengan periode persentase bunga i (misal: per bulan atau per tahun).', '[\"M0 adalah modal awal pokok simpanan atau pinjaman.\",\"i adalah tingkat suku bunga per periode (harus diubah ke desimal, misal 5% = 0,05).\",\"n adalah durasi jangka waktu penyimpanan.\",\"B adalah nominal total pertambahan bunga yang dihasilkan.\"]', 'Satuan waktu n harus selaras dengan periode persentase bunga i (misal: per bulan atau per tahun).', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (80, 27, 'Contoh Bentuk Bunga Tunggal vs Bunga Majemuk', 'teks-ilustrasi', 'Pertumbuhan Linier vs Eksponensial

Pada bunga tunggal, dasar perhitungan bunga selalu modal awal M0. Pada bunga majemuk, bunga yang diperoleh di akhir periode ditambahkan ke modal menjadi saldo baru yang kembali menghasilkan bunga pada periode berikutnya (bunga berbunga).

Rincian Materi:
1. Mn adalah modal akhir setelah n periode waktu.
2. Bunga tunggal bertumbuh secara deret aritmetika (tambahan bunga konstan setiap periode).
3. Bunga majemuk bertumbuh secara deret geometri (saldo akhir berlipat ganda semakin cepat).
4. Dalam jangka panjang, bunga majemuk memberikan akumulasi dana yang jauh lebih besar.

Catatan Penting:
Hampir seluruh produk perbankan modern dan investasi saham menggunakan sistem bunga majemuk.', '[\"Mn adalah modal akhir setelah n periode waktu.\",\"Bunga tunggal bertumbuh secara deret aritmetika (tambahan bunga konstan setiap periode).\",\"Bunga majemuk bertumbuh secara deret geometri (saldo akhir berlipat ganda semakin cepat).\",\"Dalam jangka panjang, bunga majemuk memberikan akumulasi dana yang jauh lebih besar.\"]', 'Hampir seluruh produk perbankan modern dan investasi saham menggunakan sistem bunga majemuk.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (81, 27, 'Penjelasan Majemuk Periode Majemuk Lebih dari Sekali Setahun', 'teks-ilustrasi', 'Konversi Periode Pembungaan

Jika suku bunga tahunan dibayarkan sebanyak m kali dalam setahun (misal semesteran m=2, triwulanan m=4, atau bulanan m=12), suku bunga dan jumlah periode harus disesuaikan.

Rincian Materi:
1. i adalah suku bunga per tahun (annual rate).
2. m adalah frekuensi pemajemukan dalam 1 tahun.
3. t adalah lama tabungan dalam satuan tahun.
4. Total periode pemangkatan menjadi n = m × t.

Catatan Penting:
Semakin sering frekuensi pemajemukan m dalam setahun, semakin besar hasil akhir modal yang diperoleh.', '[\"i adalah suku bunga per tahun (annual rate).\",\"m adalah frekuensi pemajemukan dalam 1 tahun.\",\"t adalah lama tabungan dalam satuan tahun.\",\"Total periode pemangkatan menjadi n = m × t.\"]', 'Semakin sering frekuensi pemajemukan m dalam setahun, semakin besar hasil akhir modal yang diperoleh.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (28, 13, 'Anuitas dan Rencana Pelunasan', 'anuitas-dan-rencana-pelunasan', 'Besar cicilan anuitas periodik, porsi angsuran pokok, dan porsi bunga.', NULL, 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (82, 28, 'Definisi Dasar Anuitas Pinjaman', 'teks-ilustrasi', 'Pembayaran Cicilan Tetap Berkala

Anuitas (A) adalah sejumlah pembayaran berkala dengan nominal yang sama pada setiap interval waktu tertentu untuk melunasi suatu pinjaman modal. Setiap pembayaran anuitas terdiri dari dua komponen: angsuran pelunasan pokok (a) dan pembayaran bunga (b).

Rincian Materi:
1. A adalah nilai nominal anuitas yang nilainya selalu tetap dari awal hingga akhir periode.
2. ak adalah porsi angsuran pokok pada periode ke-k.
3. bk adalah porsi pembayaran bunga pada periode ke-k.
4. Seiring berjalannya waktu, porsi bunga (bk) akan terus mengecil karena sisa hutang berkurang, sedangkan porsi pokok (ak) akan semakin membesar.

Catatan Penting:
Sistem KPR (Kredit Pemilikan Rumah) umumnya menggunakan perhitungan berbasis anuitas.', '[\"A adalah nilai nominal anuitas yang nilainya selalu tetap dari awal hingga akhir periode.\",\"ak adalah porsi angsuran pokok pada periode ke-k.\",\"bk adalah porsi pembayaran bunga pada periode ke-k.\",\"Seiring berjalannya waktu, porsi bunga (bk) akan terus mengecil karena sisa hutang berkurang, sedangkan porsi pokok (ak) akan semakin membesar.\"]', 'Sistem KPR (Kredit Pemilikan Rumah) umumnya menggunakan perhitungan berbasis anuitas.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (83, 28, 'Contoh Bentuk Rumus Nilai Anuitas A', 'teks-ilustrasi', 'Menghitung Besar Cicilan Periodik

Besar cicilan anuitas A dihitung berdasarkan jumlah pinjaman awal M, suku bunga periodik i, dan jangka waktu cicilan n.

Rincian Materi:
1. M = total plafon pinjaman awal.
2. i = suku bunga per periode cicilan.
3. n = total banyaknya kali pembayaran angsuran.
4. Gunakan kalkulator eksponen untuk menghitung (1 + i)^(-n).

Catatan Penting:
Pastikan i dan n dalam satuan periode yang sama (jika cicilan bulanan, gunakan bunga per bulan).', '[\"M = total plafon pinjaman awal.\",\"i = suku bunga per periode cicilan.\",\"n = total banyaknya kali pembayaran angsuran.\",\"Gunakan kalkulator eksponen untuk menghitung (1 + i)^(-n).\"]', 'Pastikan i dan n dalam satuan periode yang sama (jika cicilan bulanan, gunakan bunga per bulan).', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (84, 28, 'Penjelasan Pertumbuhan Angsuran Pokok & Sisa Pinjaman', 'teks-ilustrasi', 'Tabel Rencana Angsuran

Angsuran pokok pada periode pertama dihitung dari selisih anuitas dengan bunga pertama: a1 = A - b1. Angsuran pokok periode berikutnya bertumbuh menurut pola deret geometri dengan pengali (1 + i).

Rincian Materi:
1. Bunga pertama b1 = M × i.
2. Angsuran pertama a1 = A - b1.
3. Angsuran ke-k: ak = a1 × (1 + i)^(k-1).
4. Sisa pinjaman Sk berkurang tepat sebesar nilai angsuran pokok ak yang dibayarkan.
5. Pada akhir periode ke-n, sisa pinjaman Sn harus sama dengan nol (lunas).

Catatan Penting:
Sisa hutang hanya berkurang oleh porsi angsuran pokok ak, BUKAN oleh seluruh nilai anuitas A.', '[\"Bunga pertama b1 = M × i.\",\"Angsuran pertama a1 = A - b1.\",\"Angsuran ke-k: ak = a1 × (1 + i)^(k-1).\",\"Sisa pinjaman Sk berkurang tepat sebesar nilai angsuran pokok ak yang dibayarkan.\",\"Pada akhir periode ke-n, sisa pinjaman Sn harus sama dengan nol (lunas).\"]', 'Sisa hutang hanya berkurang oleh porsi angsuran pokok ak, BUKAN oleh seluruh nilai anuitas A.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');

-- Subject: Fungsi Invers
INSERT INTO `subjects` (`id`, `class_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `quiz_url`, `created_at`, `updated_at`) VALUES (14, 2, 'Fungsi Invers', 'fungsi-invers', 'Konsep fungsi satu-satu (bijektif), aljabar penentuan fungsi invers, dan rumus invers cepat pecahan aljabar.', NULL, 6, NULL, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (29, 14, 'Konsep dan Langkah Mencari Fungsi Invers', 'konsep-dan-langkah-fungsi-invers', 'Syarat fungsi memiliki invers dan langkah baku mengubah y = f(x) menjadi x = f⁻¹(y).', NULL, 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (85, 29, 'Definisi Dasar Fungsi Invers & Syarat Bijektif', 'teks-ilustrasi', 'Fungsi Pembalik Arah Pemetaan

Jika fungsi f memetakan setiap anggota himpunan domain A ke kodomain B (f: A → B), maka fungsi invers f⁻¹ membalikkan pemetaan tersebut dari B kembali ke A (f⁻¹: B → A). Fungsi f memiliki fungsi invers jika dan hanya jika f adalah fungsi bijektif (injektif/satu-satu sekaligus surjektif/pada).

Rincian Materi:
1. Domain dari f menjadi Range dari f⁻¹: D(f) = R(f⁻¹).
2. Range dari f menjadi Domain dari f⁻¹: R(f) = D(f⁻¹).
3. Komposisi fungsi dengan inversnya menghasilkan fungsi identitas I(x) = x.
4. Uji garis horizontal: kurva f memiliki invers jika sembarang garis mendatar memotong kurva di maksimal 1 titik.

Catatan Penting:
Simbol -1 pada f⁻¹ adalah lambang notasi invers, BUKAN pangkat matematika (f⁻¹(x) ≠ 1 / f(x)).', '[\"Domain dari f menjadi Range dari f⁻¹: D(f) = R(f⁻¹).\",\"Range dari f menjadi Domain dari f⁻¹: R(f) = D(f⁻¹).\",\"Komposisi fungsi dengan inversnya menghasilkan fungsi identitas I(x) = x.\",\"Uji garis horizontal: kurva f memiliki invers jika sembarang garis mendatar memotong kurva di maksimal 1 titik.\"]', 'Simbol -1 pada f⁻¹ adalah lambang notasi invers, BUKAN pangkat matematika (f⁻¹(x) ≠ 1 / f(x)).', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (86, 29, 'Contoh Bentuk Langkah Aljabar Mencari Invers Linear', 'teks-ilustrasi', 'Prosedur 3 Langkah Baku

Untuk mencari rumus invers fungsi aljabar, kita mengubah ketergantungan variabel dengan menyatakan x sebagai fungsi dari y.

Rincian Materi:
1. Langkah 1: Ubah penulisan f(x) menjadi variabel y: y = f(x).
2. Langkah 2: Lakukan manipulasi aljabar untuk memisahkan x sendirian di ruas kiri: x = g(y).
3. Langkah 3: Ganti simbol x dengan f⁻¹(x), dan ganti variabel y pada ruas kanan menjadi x.

Catatan Penting:
Contoh konkret: jika f(x) = 2x + 6, maka inversnya adalah f⁻¹(x) = (x - 6) / 2.', '[\"Langkah 1: Ubah penulisan f(x) menjadi variabel y: y = f(x).\",\"Langkah 2: Lakukan manipulasi aljabar untuk memisahkan x sendirian di ruas kiri: x = g(y).\",\"Langkah 3: Ganti simbol x dengan f⁻¹(x), dan ganti variabel y pada ruas kanan menjadi x.\"]', 'Contoh konkret: jika f(x) = 2x + 6, maka inversnya adalah f⁻¹(x) = (x - 6) / 2.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (87, 29, 'Penjelasan Sifat Geometris Refleksi Terhadap Garis y = x', 'teks-ilustrasi', 'Cermin Simetri Diagonal Koordinat

Secara visual pada bidang Kartesius, grafik fungsi invers y = f⁻¹(x) merupakan hasil pencerminan langsung kurva fungsi asal y = f(x) terhadap garis diagonal lurus y = x.

Rincian Materi:
1. Jika titik (a, b) dilewati kurva f(x), maka titik pasangan terbalik (b, a) pasti dilewati kurva f⁻¹(x).
2. Titik potong antara kurva f(x) dengan inversnya f⁻¹(x) selalu berada tepat di atas garis y = x.
3. Gradien garis singgung kurva invers adalah kebalikan dari gradien kurva asalnya.

Catatan Penting:
Gunakan garis y = x untuk mengecek kebenaran sketsa grafik fungsi invers.', '[\"Jika titik (a, b) dilewati kurva f(x), maka titik pasangan terbalik (b, a) pasti dilewati kurva f⁻¹(x).\",\"Titik potong antara kurva f(x) dengan inversnya f⁻¹(x) selalu berada tepat di atas garis y = x.\",\"Gradien garis singgung kurva invers adalah kebalikan dari gradien kurva asalnya.\"]', 'Gunakan garis y = x untuk mengecek kebenaran sketsa grafik fungsi invers.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (30, 14, 'Rumus Cepat Invers Pecahan Linear', 'rumus-cepat-invers-pecahan-linear', 'Trik invers pecahan aljabar bentuk (ax + b) / (cx + d) serta invers fungsi kuadrat.', NULL, 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (88, 30, 'Definisi Dasar & Trik Cepat Invers Rasional', 'teks-ilustrasi', 'Rumus Pintar Pecahan Linear

Untuk fungsi rasional pecahan aljabar linear berderajat satu, invers dapat ditentukan secara instan dengan menukar posisi koefisien a (kiri atas) dan d (kanan bawah) serta membalik tandanya menjadi negatif.

Rincian Materi:
1. Pastikan posisi variabel x sudah rapi di sebelah kiri pembilang dan penyebut.
2. Identifikasi: a (koefisien x atas), b (konstanta atas), c (koefisien x bawah), d (konstanta bawah).
3. Tukar posisi a dan d lalu kalikan dengan minus (-1).
4. Posisi dan tanda dari b dan c TETAP tidak berubah.

Catatan Penting:
Trik ini menghemat waktu berharga saat mengerjakan ujian pilihan ganda.', '[\"Pastikan posisi variabel x sudah rapi di sebelah kiri pembilang dan penyebut.\",\"Identifikasi: a (koefisien x atas), b (konstanta atas), c (koefisien x bawah), d (konstanta bawah).\",\"Tukar posisi a dan d lalu kalikan dengan minus (-1).\",\"Posisi dan tanda dari b dan c TETAP tidak berubah.\"]', 'Trik ini menghemat waktu berharga saat mengerjakan ujian pilihan ganda.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (89, 30, 'Contoh Penerapan Invers Pecahan Rasional', 'teks-ilustrasi', 'Studi Kasus Perhitungan Cepat

Perhatikan contoh penerapan trik ini pada fungsi pecahan linear:

Rincian Materi:
1. a = 3 dan d = 7.
2. Tukar tempat dan beri tanda minus: posisi atas menjadi -7x, posisi bawah menjadi -3.
3. b = -5 dan c = 2 tetap di tempatnya.
4. Domain fungsi asal: x ≠ -7/2.
5. Domain fungsi invers: x ≠ 3/2 (penyebut tidak boleh nol).

Catatan Penting:
Selalu cantumkan syarat daerah asal domain penyebut ≠ 0.', '[\"a = 3 dan d = 7.\",\"Tukar tempat dan beri tanda minus: posisi atas menjadi -7x, posisi bawah menjadi -3.\",\"b = -5 dan c = 2 tetap di tempatnya.\",\"Domain fungsi asal: x ≠ -7\\/2.\",\"Domain fungsi invers: x ≠ 3\\/2 (penyebut tidak boleh nol).\"]', 'Selalu cantumkan syarat daerah asal domain penyebut ≠ 0.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (90, 30, 'Penjelasan Invers Fungsi Kuadrat dengan Pembatasan Domain', 'teks-ilustrasi', 'Invers Kurva Parabola

Fungsi kuadrat menyeluruh bukan fungsi satu-satu (karena kurva parabola berbentuk simetris, ada dua nilai x berbeda yang menghasilkan y sama). Agar memiliki fungsi invers, daerah domainnya harus dibatasi setengah kurva (x ≥ xp atau x ≤ xp).

Rincian Materi:
1. Ubah bentuk kuadrat ax² + bx + c menjadi bentuk kuadrat sempurna a(x - xp)² + yp.
2. Pindahkan yp ke ruas kiri dan bagi dengan a.
3. Tarik tanda akar kuadrat di kedua ruas (±).
4. Pilih tanda (+) jika domain awal x ≥ xp, atau pilih tanda (-) jika domain awal x ≤ xp.

Catatan Penting:
Tanpa pembatasan domain, kurva kuadrat TIDAK MEMILIKI invers.', '[\"Ubah bentuk kuadrat ax² + bx + c menjadi bentuk kuadrat sempurna a(x - xp)² + yp.\",\"Pindahkan yp ke ruas kiri dan bagi dengan a.\",\"Tarik tanda akar kuadrat di kedua ruas (±).\",\"Pilih tanda (+) jika domain awal x ≥ xp, atau pilih tanda (-) jika domain awal x ≤ xp.\"]', 'Tanpa pembatasan domain, kurva kuadrat TIDAK MEMILIKI invers.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');

-- Subject: Fungsi Komposisi
INSERT INTO `subjects` (`id`, `class_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `quiz_url`, `created_at`, `updated_at`) VALUES (15, 2, 'Fungsi Komposisi', 'fungsi-komposisi', 'Operasi penggabungan dua fungsi atau lebih, sifat-sifat komposisi, dan menentukan fungsi komponen.', NULL, 7, NULL, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (31, 15, 'Operasi dan Sifat Fungsi Komposisi', 'operasi-dan-sifat-fungsi-komposisi', 'Konsep substitusi fungsi ke fungsi lain dan sifat non-komutatif.', NULL, 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (91, 31, 'Definisi Dasar Komposisi (f o g)(x)', 'teks-ilustrasi', 'Penggabungan Fungsi Bertahap

Fungsi komposisi adalah penggabungan operasi dua fungsi secara berurutan, di mana output (hasil) dari fungsi pertama dijadikan sebagai input (masukan) bagi fungsi kedua. Notasi bundaran (f ∘ g)(x) dibaca \'f bundaran g dari x\'.

Rincian Materi:
1. Pada (f ∘ g)(x): fungsi g bekerja lebih dulu terhadap x, baru hasilnya dimasukkan ke fungsi f.
2. Pada (g ∘ f)(x): fungsi f bekerja lebih dulu terhadap x, baru hasilnya dimasukkan ke fungsi g.
3. Syarat komposisi terdefinisi: irisan Range g dengan Domain f tidak boleh kosong (Rg ∩ Df ≠ ∅).

Catatan Penting:
Ingat prinsip kerja: kerjakan fungsi yang posisinya paling dekat dengan x terlebih dahulu.', '[\"Pada (f ∘ g)(x): fungsi g bekerja lebih dulu terhadap x, baru hasilnya dimasukkan ke fungsi f.\",\"Pada (g ∘ f)(x): fungsi f bekerja lebih dulu terhadap x, baru hasilnya dimasukkan ke fungsi g.\",\"Syarat komposisi terdefinisi: irisan Range g dengan Domain f tidak boleh kosong (Rg ∩ Df ≠ ∅).\"]', 'Ingat prinsip kerja: kerjakan fungsi yang posisinya paling dekat dengan x terlebih dahulu.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (92, 31, 'Contoh Bentuk Substitusi Bersusun Aljabar', 'teks-ilustrasi', 'Langkah Substitusi Rumus Fungsi

Untuk menyusun rumus (f ∘ g)(x), gantikan SETIAP variabel x yang ada pada rumus f(x) dengan seluruh satu kesatuan rumus g(x).

Rincian Materi:
1. Tulis rumus luar: f(...) = 2(...) + 1.
2. Masukkan rumus dalam ke titik-titik: 2(x² - 3) + 1.
3. Buka kurung perkalian distributif: 2x² - 6 + 1.
4. Sederhanakan suku sejenis: 2x² - 5.
5. Bandingkan dengan (g ∘ f)(x) = (2x + 1)² - 3 = 4x² + 4x - 2 (hasilnya jelas berbeda!).

Catatan Penting:
Komposisi fungsi TIDAK bersifat komutatif: (f ∘ g)(x) ≠ (g ∘ f)(x).', '[\"Tulis rumus luar: f(...) = 2(...) + 1.\",\"Masukkan rumus dalam ke titik-titik: 2(x² - 3) + 1.\",\"Buka kurung perkalian distributif: 2x² - 6 + 1.\",\"Sederhanakan suku sejenis: 2x² - 5.\",\"Bandingkan dengan (g ∘ f)(x) = (2x + 1)² - 3 = 4x² + 4x - 2 (hasilnya jelas berbeda!).\"]', 'Komposisi fungsi TIDAK bersifat komutatif: (f ∘ g)(x) ≠ (g ∘ f)(x).', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (93, 31, 'Penjelasan Sifat Asosiatif & Elemen Identitas', 'teks-ilustrasi', 'Aksioma Operasi Komposisi

Operasi komposisi tiga fungsi memiliki sifat asosiatif dalam pengelompokan kurung, serta memiliki fungsi identitas I(x) = x yang tidak mengubah fungsi asal.

Rincian Materi:
1. Sifat Asosiatif: pengelompokan urutan pengerjaan tidak mengubah hasil akhir selama urutan fungsi tetap.
2. Fungsi Identitas I(x) = x: bertindak seperti angka 1 dalam perkalian bilangan.
3. Komposisi dengan inversnya sendiri menghasilkan identitas: (f ∘ f⁻¹)(x) = x.

Catatan Penting:
Meskipun tidak komutatif, sifat asosiatif sangat memudahkan pengerjaan komposisi tiga fungsi.', '[\"Sifat Asosiatif: pengelompokan urutan pengerjaan tidak mengubah hasil akhir selama urutan fungsi tetap.\",\"Fungsi Identitas I(x) = x: bertindak seperti angka 1 dalam perkalian bilangan.\",\"Komposisi dengan inversnya sendiri menghasilkan identitas: (f ∘ f⁻¹)(x) = x.\"]', 'Meskipun tidak komutatif, sifat asosiatif sangat memudahkan pengerjaan komposisi tiga fungsi.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (32, 15, 'Invers Fungsi Komposisi & Menentukan Komponen', 'invers-fungsi-komposisi-komponen', 'Sifat kebalikan komposisi serta teknik pemisalan mencari fungsi g(x) jika (f o g)(x) diketahui.', NULL, 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (94, 32, 'Definisi Dasar Invers Komposisi', 'teks-ilustrasi', 'Pembalikan Urutan Bundaran

Ketika membalikkan fungsi komposisi (mencari inversnya), urutan fungsi di dalamnya HARUS DIBALIK POSISINYA, analog seperti memakai kaus kaki dulu baru sepatu: ketika melepas, sepatu harus dilepas lebih dulu baru kaus kaki.

Rincian Materi:
1. Invers dari (f ∘ g) adalah g⁻¹ bundaran f⁻¹ (posisi g pindah ke depan).
2. Cari rumus invers f⁻¹(x) dan invers g⁻¹(x) secara terpisah.
3. Komposisikan dengan memasukkan f⁻¹(x) ke dalam g⁻¹(x).
4. Atau: cari terlebih dahulu rumus (f ∘ g)(x), lalu inverskan hasil akhirnya sekaligus.

Catatan Penting:
Jangan lupa membalik urutan: (f ∘ g)⁻¹ BUKAN f⁻¹ ∘ g⁻¹.', '[\"Invers dari (f ∘ g) adalah g⁻¹ bundaran f⁻¹ (posisi g pindah ke depan).\",\"Cari rumus invers f⁻¹(x) dan invers g⁻¹(x) secara terpisah.\",\"Komposisikan dengan memasukkan f⁻¹(x) ke dalam g⁻¹(x).\",\"Atau: cari terlebih dahulu rumus (f ∘ g)(x), lalu inverskan hasil akhirnya sekaligus.\"]', 'Jangan lupa membalik urutan: (f ∘ g)⁻¹ BUKAN f⁻¹ ∘ g⁻¹.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (95, 32, 'Contoh Bentuk Menentukan Fungsi Luar f(x)', 'teks-ilustrasi', 'Trik Pemisalan Variabel Tunggal u

Jika fungsi dalam g(x) dan hasil komposisi (f ∘ g)(x) diketahui, kita dapat menemukan rumus fungsi luar f(x) dengan memisalkan u = g(x).

Rincian Materi:
1. Tuliskan persamaan: f(g(x)) = Hasil.
2. Ganti g(x) dengan variabel baru u: f(u).
3. Ubah pemisalan u untuk menyatakan x dalam bentuk u: x = (u + 3)/2.
4. Substitusikan bentuk x tersebut ke semua variabel x pada ruas kanan.
5. Sederhanakan aljabar hingga didapat rumus f(u), lalu kembalikan u menjadi x.

Catatan Penting:
Metode pemisalan u adalah metode paling aman untuk segala jenis tipe soal aljabar.', '[\"Tuliskan persamaan: f(g(x)) = Hasil.\",\"Ganti g(x) dengan variabel baru u: f(u).\",\"Ubah pemisalan u untuk menyatakan x dalam bentuk u: x = (u + 3)\\/2.\",\"Substitusikan bentuk x tersebut ke semua variabel x pada ruas kanan.\",\"Sederhanakan aljabar hingga didapat rumus f(u), lalu kembalikan u menjadi x.\"]', 'Metode pemisalan u adalah metode paling aman untuk segala jenis tipe soal aljabar.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (96, 32, 'Penjelasan Menentukan Fungsi Dalam g(x)', 'teks-ilustrasi', 'Substitusi Langsung ke Fungsi Luar

Jika fungsi luar f(x) dan hasil komposisi (f ∘ g)(x) diketahui, mencari g(x) jauh lebih sederhana karena kita cukup mensubstitusikan g(x) ke rumus f(x).

Rincian Materi:
1. Masukkan g(x) ke dalam variabel x pada fungsi luar f.
2. Samakan dengan hasil fungsi komposisi yang diketahui.
3. Pindahkan konstanta ke ruas kanan.
4. Bagi dengan koefisien pengali hingga diperoleh g(x) sendirian.

Catatan Penting:
Mencari fungsi dalam (g) tidak memerlukan pemisalan invers variabel.', '[\"Masukkan g(x) ke dalam variabel x pada fungsi luar f.\",\"Samakan dengan hasil fungsi komposisi yang diketahui.\",\"Pindahkan konstanta ke ruas kanan.\",\"Bagi dengan koefisien pengali hingga diperoleh g(x) sendirian.\"]', 'Mencari fungsi dalam (g) tidak memerlukan pemisalan invers variabel.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');

-- Subject: Bidang Geometri
INSERT INTO `subjects` (`id`, `class_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `quiz_url`, `created_at`, `updated_at`) VALUES (16, 2, 'Bidang Geometri', 'bidang-geometri', 'Dimensi tiga: kedudukan titik, garis, bidang pada kubus/balok, jarak titik ke garis, dan jarak ke bidang.', NULL, 8, NULL, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (33, 16, 'Kedudukan Titik, Garis, dan Bidang', 'kedudukan-titik-garis-dan-bidang', 'Hubungan garis sejajar, berpotongan, bersilangan, dan tegak lurus dalam ruang 3 dimensi.', NULL, 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (97, 33, 'Definisi Dasar Aksioma Geometri Ruang 3D', 'teks-ilustrasi', 'Objek Dasar Geometri Ruang

Geometri ruang mempelajari relasi spasial antara titik (berdimensi nol), garis (berdimensi satu), dan bidang datar (berdimensi dua) di dalam ruang 3 dimensi (berdimensi tiga). Sebuah bidang datar dapat ditentukan secara tunggal oleh: 3 titik tidak segaris, 1 garis dan 1 titik di luar garis, atau 2 garis yang berpotongan/sejajar.

Rincian Materi:
1. Kedudukan titik terhadap garis: titik terletak PADA garis atau DI LUAR garis.
2. Kedudukan titik terhadap bidang: titik terletak PADA bidang atau DI LUAR bidang.
3. Perpotongan dua bidang datar selalu menghasilkan sebuah persekutuan GARIS LURUS.

Catatan Penting:
Tiga titik sembarang yang segaris (kolinier) TIDAK DAPAT membentuk sebuah bidang datar.', '[\"Kedudukan titik terhadap garis: titik terletak PADA garis atau DI LUAR garis.\",\"Kedudukan titik terhadap bidang: titik terletak PADA bidang atau DI LUAR bidang.\",\"Perpotongan dua bidang datar selalu menghasilkan sebuah persekutuan GARIS LURUS.\"]', 'Tiga titik sembarang yang segaris (kolinier) TIDAK DAPAT membentuk sebuah bidang datar.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (98, 33, 'Contoh Bentuk Relasi Garis: Sejajar, Berpotongan, Bersilangan', 'teks-ilustrasi', 'Tiga Posisi Relatif Dua Garis di Ruang

Di dalam ruang 3 dimensi terdapat satu hubungan garis khusus yang tidak pernah ada pada geometri datar, yaitu garis yang BERSILANGAN.

Rincian Materi:
1. Contoh pada kubus ABCD.EFGH dengan rusuk alas ABCD dan atap EFGH:
2. Garis AB dan BC: BERPOTONGAN di titik B (pada bidang alas ABCD).
3. Garis AB dan EF: SEJAJAR (pada bidang sisi depan ABFE).
4. Garis AB dan CG: BERSILANGAN (AB di bidang alas, CG tegak di tiang belakang, tidak sebidang).

Catatan Penting:
Garis bersilangan adalah karakteristik murni geometri dimensi tiga.', '[\"Contoh pada kubus ABCD.EFGH dengan rusuk alas ABCD dan atap EFGH:\",\"Garis AB dan BC: BERPOTONGAN di titik B (pada bidang alas ABCD).\",\"Garis AB dan EF: SEJAJAR (pada bidang sisi depan ABFE).\",\"Garis AB dan CG: BERSILANGAN (AB di bidang alas, CG tegak di tiang belakang, tidak sebidang).\"]', 'Garis bersilangan adalah karakteristik murni geometri dimensi tiga.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (99, 33, 'Penjelasan Komponen Kubus: Diagonal Sisi & Diagonal Ruang', 'teks-ilustrasi', 'Rumus Cepat Panjang pada Kubus

Untuk kubus beraturan dengan panjang rusuk s, panjang diagonal bidang dan diagonal ruang dapat dihitung instan menggunakan kaidah Phytagoras ruang.

Rincian Materi:
1. Kubus memiliki 6 bidang sisi persegi kongruen.
2. Kubus memiliki 12 diagonal bidang (panjang tiap diagonal sisi = s√2, contoh: AC, BD, AF).
3. Kubus memiliki 4 diagonal ruang (panjang tiap diagonal ruang = s√3, contoh: AG, BH, CE, DF).
4. Kubus memiliki 6 bidang diagonal berbentuk persegi panjang seluas s²√2 (contoh: ACGE, BDHF).

Catatan Penting:
Hafalkan rumus s√2 dan s√3 untuk memangkas waktu pengerjaan soal kubus.', '[\"Kubus memiliki 6 bidang sisi persegi kongruen.\",\"Kubus memiliki 12 diagonal bidang (panjang tiap diagonal sisi = s√2, contoh: AC, BD, AF).\",\"Kubus memiliki 4 diagonal ruang (panjang tiap diagonal ruang = s√3, contoh: AG, BH, CE, DF).\",\"Kubus memiliki 6 bidang diagonal berbentuk persegi panjang seluas s²√2 (contoh: ACGE, BDHF).\"]', 'Hafalkan rumus s√2 dan s√3 untuk memangkas waktu pengerjaan soal kubus.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (34, 16, 'Jarak Titik ke Garis dan Bidang', 'jarak-titik-ke-garis-dan-bidang', 'Teknik proyeksi tegak lurus dan rumus luas segitiga untuk menghitung jarak terpendek.', NULL, 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (100, 34, 'Definisi Dasar Jarak Terpendek (Tegak Lurus)', 'teks-ilustrasi', 'Prinsip Proyeksi Ortogonal

Jarak antara dua objek geometri (titik ke garis, titik ke bidang, atau garis ke bidang) selalu didefinisikan sebagai panjang ruas garis terpendek yang ditarik secara TEGAK LURUS (sudut 90°) dari titik proyeksi ke sasaran target.

Rincian Materi:
1. P\' adalah titik proyeksi dari P pada garis g.
2. Garis PP\' wajib tegak lurus terhadap garis g.
3. Segitiga bantu selalu digunakan untuk mengisolasi posisi titik dan garis sasaran.

Catatan Penting:
Jarak tidak pernah diukur secara miring.', '[\"P\' adalah titik proyeksi dari P pada garis g.\",\"Garis PP\' wajib tegak lurus terhadap garis g.\",\"Segitiga bantu selalu digunakan untuk mengisolasi posisi titik dan garis sasaran.\"]', 'Jarak tidak pernah diukur secara miring.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (101, 34, 'Contoh Bentuk Jarak Titik ke Garis via Luas Segitiga', 'teks-ilustrasi', 'Metode Kesamaan Luas Dua Sisi

Cara paling ampuh menghitung jarak titik ke garis adalah membentuk segitiga bantu, lalu memanfaatkan kesamaan perhitungan luas segitiga dengan dua alas dan dua tinggi berbeda.

Rincian Materi:
1. Hubungkan titik target P dengan kedua ujung ruas garis AB membentuk segitiga PAB.
2. Hitung panjang ketiga sisi segitiga (PA, PB, dan AB) menggunakan dalil Phytagoras.
3. Jika segitiga siku-siku di P: Luas = ½ × PA × PB = ½ × AB × t => t = (PA × PB) / AB.
4. Jika segitiga sama kaki/sama sisi: proyeksi titik P jatuh tepat di tengah-tengah garis AB.

Catatan Penting:
Metode luas segitiga menghilangkan kebutuhan menghitung sudut trigonometri rumit.', '[\"Hubungkan titik target P dengan kedua ujung ruas garis AB membentuk segitiga PAB.\",\"Hitung panjang ketiga sisi segitiga (PA, PB, dan AB) menggunakan dalil Phytagoras.\",\"Jika segitiga siku-siku di P: Luas = ½ × PA × PB = ½ × AB × t => t = (PA × PB) \\/ AB.\",\"Jika segitiga sama kaki\\/sama sisi: proyeksi titik P jatuh tepat di tengah-tengah garis AB.\"]', 'Metode luas segitiga menghilangkan kebutuhan menghitung sudut trigonometri rumit.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (102, 34, 'Penjelasan Jarak Titik ke Bidang pada Kubus', 'teks-ilustrasi', 'Garis Menembus Bidang Tegak Lurus

Sebuah garis tegak lurus terhadap bidang jika dan hanya jika garis tersebut tegak lurus terhadap minimal dua garis berpotongan yang terletak pada bidang tersebut.

Rincian Materi:
1. Buat bidang perantara yang memuat titik dan tegak lurus bidang sasaran.
2. Cari garis potong persekutuan antara kedua bidang.
3. Proyeksikan titik tegak lurus ke garis persekutuan tersebut.
4. Trik klasik kubus: jarak titik sudut dekat ke bidang diagonal adalah ⅓ s√3, sedangkan dari sudut jauh adalah ⅔ s√3.

Catatan Penting:
Trik ⅓ s√3 dan ⅔ s√3 diagonal ruang sangat sering muncul pada ujian kelulusan dan seleksi PTN.', '[\"Buat bidang perantara yang memuat titik dan tegak lurus bidang sasaran.\",\"Cari garis potong persekutuan antara kedua bidang.\",\"Proyeksikan titik tegak lurus ke garis persekutuan tersebut.\",\"Trik klasik kubus: jarak titik sudut dekat ke bidang diagonal adalah ⅓ s√3, sedangkan dari sudut jauh adalah ⅔ s√3.\"]', 'Trik ⅓ s√3 dan ⅔ s√3 diagonal ruang sangat sering muncul pada ujian kelulusan dan seleksi PTN.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');

-- Subject: Lingkaran
INSERT INTO `subjects` (`id`, `class_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `quiz_url`, `created_at`, `updated_at`) VALUES (17, 2, 'Lingkaran', 'lingkaran', 'Persamaan lingkaran pusat (0,0) dan (a,b), bentuk umum, kedudukan titik/garis, dan persamaan garis singgung.', NULL, 9, NULL, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (35, 17, 'Persamaan Lingkaran Pusat (a,b)', 'persamaan-lingkaran-pusat-ab', 'Bentuk baku, bentuk umum, serta cara menentukan titik pusat dan panjang jari-jari.', NULL, 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (103, 35, 'Definisi Dasar Tempat Kedudukan Titik & Pusat (0,0)', 'teks-ilustrasi', 'Definisi Geometris Lingkaran

Lingkaran adalah tempat kedudukan titik-titik pada bidang datar yang berjarak sama (konstan) terhadap sebuah titik acuan tertentu yang disebut titik pusat lingkaran. Jarak konstan tersebut dinamakan jari-jari (radius r). Berdasarkan dalil Phytagoras x² + y² = r², diperoleh persamaan lingkaran paling mendasar.

Rincian Materi:
1. Pusat lingkaran berada pada titik asal koordinat (0, 0).
2. r adalah panjang jari-jari lingkaran (r > 0).
3. Setiap titik (x, y) yang berjarak r dari pusat pasti memenuhi x² + y² = r².
4. Contoh: lingkaran dengan pusat (0,0) dan jari-jari 5 memiliki persamaan x² + y² = 25.

Catatan Penting:
Jika koefisien x² dan y² sama dan bertanda positif (misal 3x² + 3y² = 27), bagi dulu dengan 3 menjadi x² + y² = 9.', '[\"Pusat lingkaran berada pada titik asal koordinat (0, 0).\",\"r adalah panjang jari-jari lingkaran (r > 0).\",\"Setiap titik (x, y) yang berjarak r dari pusat pasti memenuhi x² + y² = r².\",\"Contoh: lingkaran dengan pusat (0,0) dan jari-jari 5 memiliki persamaan x² + y² = 25.\"]', 'Jika koefisien x² dan y² sama dan bertanda positif (misal 3x² + 3y² = 27), bagi dulu dengan 3 menjadi x² + y² = 9.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (104, 35, 'Contoh Bentuk Baku Lingkaran Pusat (a, b)', 'teks-ilustrasi', 'Translasi Pusat Lingkaran

Jika pusat lingkaran digeser dari (0,0) ke koordinat titik P(a, b), maka berdasarkan translasi koordinat mendatar sejauh a dan tegak sejauh b, persamaan lingkaran berubah menjadi bentuk baku kanonik.

Rincian Materi:
1. Titik Pusat lingkaran berada pada koordinat (a, b).
2. Panjang jari-jari lingkaran adalah r = √r².
3. Contoh: persamaan (x - 3)² + (y + 4)² = 36 memiliki pusat di (3, -4) dan jari-jari r = √36 = 6.
4. Perhatikan tanda kurung: (y + 4) berarti ordinat pusat b adalah -4.

Catatan Penting:
Hati-hati dengan tanda negatif: (x - a) berarti pusat absis bernilai positif +a.', '[\"Titik Pusat lingkaran berada pada koordinat (a, b).\",\"Panjang jari-jari lingkaran adalah r = √r².\",\"Contoh: persamaan (x - 3)² + (y + 4)² = 36 memiliki pusat di (3, -4) dan jari-jari r = √36 = 6.\",\"Perhatikan tanda kurung: (y + 4) berarti ordinat pusat b adalah -4.\"]', 'Hati-hati dengan tanda negatif: (x - a) berarti pusat absis bernilai positif +a.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (105, 35, 'Penjelasan Bentuk Umum Persamaan Lingkaran', 'teks-ilustrasi', 'Menemukan Pusat dan Jari-Jari dari Bentuk Terbuka

Bentuk umum persamaan lingkaran diperoleh dengan menjabarkan kuadrat (x - a)² + (y - b)² = r² menjadi polinomial berderajat dua terbuka.

Rincian Materi:
1. Pastikan koefisien x² dan y² sudah bernilai 1. Jika belum, bagi seluruh suku dengan koefisien tersebut.
2. Titik Pusat P = (-½A, -½B).
3. Panjang jari-jari r = √[(-½A)² + (-½B)² - C].
4. Jika nilai di dalam akar r > 0: lingkaran nyata.
5. Jika nilai di dalam akar r = 0: lingkaran titik (radius nol).
6. Jika nilai di dalam akar r < 0: lingkaran imajiner (tidak ada wujud pada bidang real).

Catatan Penting:
Trik cepat: bagi koefisien A dan B dengan -2 untuk langsung mendapatkan koordinat pusat (a, b).', '[\"Pastikan koefisien x² dan y² sudah bernilai 1. Jika belum, bagi seluruh suku dengan koefisien tersebut.\",\"Titik Pusat P = (-½A, -½B).\",\"Panjang jari-jari r = √[(-½A)² + (-½B)² - C].\",\"Jika nilai di dalam akar r > 0: lingkaran nyata.\",\"Jika nilai di dalam akar r = 0: lingkaran titik (radius nol).\",\"Jika nilai di dalam akar r < 0: lingkaran imajiner (tidak ada wujud pada bidang real).\"]', 'Trik cepat: bagi koefisien A dan B dengan -2 untuk langsung mendapatkan koordinat pusat (a, b).', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (36, 17, 'Garis Singgung Lingkaran', 'garis-singgung-lingkaran', 'Persamaan garis singgung melalui titik pada lingkaran dan dengan gradien kemiringan m.', NULL, 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (106, 36, 'Definisi Dasar & Kedudukan Garis Terhadap Lingkaran', 'teks-ilustrasi', 'Garis Singgung Memotong di Tepat Satu Titik

Garis singgung lingkaran adalah garis lurus yang memotong kurva lingkaran di tepat SATU titik persekutuan dan selalu berposisi TEGAK LURUS (sudut 90°) dengan ruas jari-jari yang ditarik ke titik singgung tersebut.

Rincian Materi:
1. Substitusikan persamaan garis y = mx + c ke persamaan lingkaran sehingga membentuk persamaan kuadrat dalam x.
2. Hitung nilai diskriminan D:
3. D > 0: garis memotong lingkaran di DUA titik berbeda.
4. D = 0: garis MENYINGGUNG lingkaran tepat di SATU titik.
5. D < 0: garis berada di luar dan TIDAK MEMOTONG lingkaran.

Catatan Penting:
Jarak titik pusat lingkaran ke garis singgung selalu persis sama dengan panjang jari-jari r.', '[\"Substitusikan persamaan garis y = mx + c ke persamaan lingkaran sehingga membentuk persamaan kuadrat dalam x.\",\"Hitung nilai diskriminan D:\",\"D > 0: garis memotong lingkaran di DUA titik berbeda.\",\"D = 0: garis MENYINGGUNG lingkaran tepat di SATU titik.\",\"D < 0: garis berada di luar dan TIDAK MEMOTONG lingkaran.\"]', 'Jarak titik pusat lingkaran ke garis singgung selalu persis sama dengan panjang jari-jari r.', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (107, 36, 'Contoh Bentuk Rumus Garis Singgung Melalui Titik Singgung (Bagi Adil)', 'teks-ilustrasi', 'Metode Aturan Bagi Adil

Jika titik T(x1, y1) terletak PERSIS PADA lingkaran, persamaan garis singgung di titik tersebut dapat langsung ditulis dengan memecah suku kuadrat menjadi perkalian variabel.

Rincian Materi:
1. Ganti x² menjadi (x1 · x).
2. Ganti y² menjadi (y1 · y).
3. Ganti (x - a)² menjadi (x1 - a)(x - a).
4. Ganti suku linear Ax menjadi ½ A (x + x1).
5. Ganti suku linear By menjadi ½ B (y + y1).

Catatan Penting:
Pastikan terlebih dahulu bahwa titik (x1, y1) memang benar terletak PADA lingkaran (substitusi titik menghasilkan r²).', '[\"Ganti x² menjadi (x1 · x).\",\"Ganti y² menjadi (y1 · y).\",\"Ganti (x - a)² menjadi (x1 - a)(x - a).\",\"Ganti suku linear Ax menjadi ½ A (x + x1).\",\"Ganti suku linear By menjadi ½ B (y + y1).\"]', 'Pastikan terlebih dahulu bahwa titik (x1, y1) memang benar terletak PADA lingkaran (substitusi titik menghasilkan r²).', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (108, 36, 'Penjelasan Garis Singgung dengan Kemiringan Gradien m', 'teks-ilustrasi', 'Dua Garis Singgung Sejajar Bergradien m

Jika kemiringan garis singgung (gradien m) diketahui, maka akan selalu ada DUA buah garis singgung yang saling sejajar di kedua sisi lingkaran.

Rincian Materi:
1. Tentukan koordinat pusat lingkaran (a, b) dan panjang jari-jari r.
2. Tentukan nilai gradien m dari informasi soal.
3. Jika garis singgung SEJAJAR garis y = m1 x + c: maka m = m1.
4. Jika garis singgung TEGAK LURUS garis y = m1 x + c: maka m = -1 / m1.
5. Tanda plus-minus (±) menghasilkan dua persamaan garis singgung yang terpisah.

Catatan Penting:
Hafalkan rumus r√(1 + m²) karena sangat sering diujikan dalam tes standar nasional.', '[\"Tentukan koordinat pusat lingkaran (a, b) dan panjang jari-jari r.\",\"Tentukan nilai gradien m dari informasi soal.\",\"Jika garis singgung SEJAJAR garis y = m1 x + c: maka m = m1.\",\"Jika garis singgung TEGAK LURUS garis y = m1 x + c: maka m = -1 \\/ m1.\",\"Tanda plus-minus (±) menghasilkan dua persamaan garis singgung yang terpisah.\"]', 'Hafalkan rumus r√(1 + m²) karena sangat sering diujikan dalam tes standar nasional.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');

-- Subject: Fungsi Trigonometri
INSERT INTO `subjects` (`id`, `class_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `quiz_url`, `created_at`, `updated_at`) VALUES (18, 2, 'Fungsi Trigonometri', 'fungsi-trigonometri', 'Grafik gelombang sinus/cosinus, amplitudo, periode, serta menyelesaikan persamaan trigonometri sederhana.', NULL, 10, NULL, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (37, 18, 'Grafik dan Karakteristik Gelombang Trigonometri', 'grafik-gelombang-trigonometri', 'Menentukan nilai maksimum, minimum, amplitudo, dan periode fungsi bentuk f(x) = A sin(k(x - c)) + d.', NULL, 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (109, 37, 'Definisi Dasar Grafik Gelombang Sinus dan Cosinus', 'teks-ilustrasi', 'Gelombang Harmonik Periodik

Grafik fungsi trigonometri sinus dan kosinus membentuk kurva gelombang kontinu berulang (osilasi periodik). Gelombang dasar sinus dimulai dari titik nol (0,0) lalu naik ke puncak, sedangkan gelombang kosinus dimulai dari titik puncak tertingginya pada sumbu Y.

Rincian Materi:
1. Periode (T): panjang satu putaran gelombang penuh (satu bukit dan satu lembah) = 360° atau 2π radian.
2. Amplitudo: simpangan terjauh dari garis kesetimbangan = 1.
3. Nilai maksimum dasar = +1 (terjadi saat x = 90° pada sin, x = 0° pada cos).
4. Nilai minimum dasar = -1 (terjadi saat x = 270° pada sin, x = 180° pada cos).

Catatan Penting:
Grafik tangen berbeda sendiri: memiliki asimtot tegak tak terhingga dan periodenya hanya 180° (π).', '[\"Periode (T): panjang satu putaran gelombang penuh (satu bukit dan satu lembah) = 360° atau 2π radian.\",\"Amplitudo: simpangan terjauh dari garis kesetimbangan = 1.\",\"Nilai maksimum dasar = +1 (terjadi saat x = 90° pada sin, x = 0° pada cos).\",\"Nilai minimum dasar = -1 (terjadi saat x = 270° pada sin, x = 180° pada cos).\"]', 'Grafik tangen berbeda sendiri: memiliki asimtot tegak tak terhingga dan periodenya hanya 180° (π).', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (110, 37, 'Contoh Bentuk Parameter Transformasi Gelombang', 'teks-ilustrasi', 'Pengaruh Parameter A, k, c, dan d

Bentuk umum gelombang trigonometri memuat konstanta-konstanta yang mengubah tinggi gelombang, kerapatan frekuensi, serta pergeserannya.

Rincian Materi:
1. |A| mengontrol amplitudo tinggi puncak gelombang.
2. k mengontrol frekuensi/banyaknya gelombang dalam 360°. Periode T = 360° / k.
3. α mengontrol pergeseran fase horizontal (ke kiri jika +α, ke kanan jika -α).
4. c mengontrol pergeseran posisi garis kesetimbangan secara vertikal naik/turun.

Catatan Penting:
Jika k bernilai 2, berarti ada 2 gelombang penuh dalam 360°, sehingga panjang 1 gelombang T = 180°.', '[\"|A| mengontrol amplitudo tinggi puncak gelombang.\",\"k mengontrol frekuensi\\/banyaknya gelombang dalam 360°. Periode T = 360° \\/ k.\",\"α mengontrol pergeseran fase horizontal (ke kiri jika +α, ke kanan jika -α).\",\"c mengontrol pergeseran posisi garis kesetimbangan secara vertikal naik\\/turun.\"]', 'Jika k bernilai 2, berarti ada 2 gelombang penuh dalam 360°, sehingga panjang 1 gelombang T = 180°.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (111, 37, 'Penjelasan Menentukan Nilai Maksimum dan Minimum', 'teks-ilustrasi', 'Nilai Puncak Tertinggi dan Terendah

Karena nilai fungsi sinus dan kosinus murni selalu terikat pada rentang interval [-1, +1], nilai optimum fungsi trigonometri tergeser dapat ditentukan secara langsung tanpa bantuan turunan kalkulus.

Rincian Materi:
1. Nilai maksimum tercapai ketika nilai sin atau cos bernilai +1: y = |A|(1) + c = |A| + c.
2. Nilai minimum tercapai ketika nilai sin atau cos bernilai -1: y = |A|(-1) + c = -|A| + c.
3. Contoh: f(x) = 3 sin(2x - 30°) + 5.
4. Amplitudo = 3, Nilai Maksimum = 3 + 5 = 8, Nilai Minimum = -3 + 5 = 2.

Catatan Penting:
Amplitudo selalu bernilai mutlak positif (|A| > 0).', '[\"Nilai maksimum tercapai ketika nilai sin atau cos bernilai +1: y = |A|(1) + c = |A| + c.\",\"Nilai minimum tercapai ketika nilai sin atau cos bernilai -1: y = |A|(-1) + c = -|A| + c.\",\"Contoh: f(x) = 3 sin(2x - 30°) + 5.\",\"Amplitudo = 3, Nilai Maksimum = 3 + 5 = 8, Nilai Minimum = -3 + 5 = 2.\"]', 'Amplitudo selalu bernilai mutlak positif (|A| > 0).', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (38, 18, 'Persamaan Trigonometri Sederhana', 'persamaan-trigonometri-sederhana', 'Menentukan himpunan penyelesaian sudut persamaan sin, cos, dan tan dengan interval tertentu.', NULL, 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (112, 38, 'Definisi Dasar Periodisitas Persamaan Sudut', 'teks-ilustrasi', 'Solusi Berulang Tak Terhingga

Karena fungsi trigonometri berulang secara periodik setiap satu putaran lingkaran, persamaan trigonometri memiliki tak hingga banyak penyelesaian sudut. Untuk itu, penyelesaian dinyatakan dengan konstanta bilangan bulat k (k = 0, ±1, ±2, ...) pada interval batas tertentu yang diminta soal.

Rincian Materi:
1. Ubah persamaan trigonometri menjadi bentuk kanonik: sin x = sin α, cos x = cos α, atau tan x = tan α.
2. Cari nilai sudut lancip acuan α di Kuadran I.
3. Terapkan rumus penyelesaian berdasarkan jenis fungsi trigonometrinya.
4. Ujikan nilai k = 0, 1, 2, ... dan pilih sudut yang masuk dalam rentang batas soal.

Catatan Penting:
Selalu periksa apakah batas interval soal dalam satuan derajat (0° ≤ x ≤ 360°) atau radian (0 ≤ x ≤ 2π).', '[\"Ubah persamaan trigonometri menjadi bentuk kanonik: sin x = sin α, cos x = cos α, atau tan x = tan α.\",\"Cari nilai sudut lancip acuan α di Kuadran I.\",\"Terapkan rumus penyelesaian berdasarkan jenis fungsi trigonometrinya.\",\"Ujikan nilai k = 0, 1, 2, ... dan pilih sudut yang masuk dalam rentang batas soal.\"]', 'Selalu periksa apakah batas interval soal dalam satuan derajat (0° ≤ x ≤ 360°) atau radian (0 ≤ x ≤ 2π).', 'published', 1, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (113, 38, 'Contoh Bentuk Rumus Penyelesaian Sinus dan Kosinus', 'teks-ilustrasi', 'Dua Cabang Kuadran Positif

Persamaan sinus memiliki dua cabang sudut (Kuadran I dan Kuadran II), sedangkan persamaan kosinus memiliki dua cabang sudut (Kuadran I dan Kuadran IV).

Rincian Materi:
1. Cabang 1 Sinus: x = α + k · 360°.
2. Cabang 2 Sinus: x = (180° - α) + k · 360° (karena sin positif di Kuadran II).
3. Cabang 1 Cosinus: x = α + k · 360°.
4. Cabang 2 Cosinus: x = -α + k · 360° (karena cos positif di Kuadran IV dan cos(-α) = cos α).

Catatan Penting:
Kedua cabang wajib dicari seluruh himpunan penyelesaiannya.', '[\"Cabang 1 Sinus: x = α + k · 360°.\",\"Cabang 2 Sinus: x = (180° - α) + k · 360° (karena sin positif di Kuadran II).\",\"Cabang 1 Cosinus: x = α + k · 360°.\",\"Cabang 2 Cosinus: x = -α + k · 360° (karena cos positif di Kuadran IV dan cos(-α) = cos α).\"]', 'Kedua cabang wajib dicari seluruh himpunan penyelesaiannya.', 'published', 2, '2026-12-03 10:12:28', '2026-12-03 10:12:28');
INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES (114, 38, 'Penjelasan Rumus Penyelesaian Tangen', 'teks-ilustrasi', 'Persamaan Tangen Cukup Satu Cabang

Karena periode dasar grafik tangen adalah 180° (bukan 360°), rumus persamaan tangen jauh lebih ringkas dan hanya memiliki SATU cabang penyelesaian.

Rincian Materi:
1. Ubah persamaan ke bentuk tan x = tan α.
2. Gunakan rumus tunggal: x = α + k · 180°.
3. Masukkan k = 0 menghasilkan sudut x = α.
4. Masukkan k = 1 menghasilkan sudut x = α + 180° (otomatis berada di Kuadran III di mana tan juga positif).
5. Masukkan k = 2 dan seterusnya hingga melampaui batas atas interval.

Catatan Penting:
Hati-hati pengali k pada tangen adalah 180°, BUKAN 360°.', '[\"Ubah persamaan ke bentuk tan x = tan α.\",\"Gunakan rumus tunggal: x = α + k · 180°.\",\"Masukkan k = 0 menghasilkan sudut x = α.\",\"Masukkan k = 1 menghasilkan sudut x = α + 180° (otomatis berada di Kuadran III di mana tan juga positif).\",\"Masukkan k = 2 dan seterusnya hingga melampaui batas atas interval.\"]', 'Hati-hati pengali k pada tangen adalah 180°, BUKAN 360°.', 'published', 3, '2026-12-03 10:12:28', '2026-12-03 10:12:28');

SET FOREIGN_KEY_CHECKS=1;
