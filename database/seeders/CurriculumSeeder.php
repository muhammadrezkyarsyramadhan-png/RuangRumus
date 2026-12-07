<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\Slide;
use App\Models\Subject;
use App\Models\Subtopic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CurriculumSeeder extends Seeder
{
    public function run(): void
    {
        // Bersihkan data lama dengan urutan foreign key
        DB::table('slides')->delete();
        DB::table('subtopics')->delete();
        DB::table('subjects')->delete();
        DB::table('classes')->delete();

        // 1. KELAS X & XI
        $kelasX = SchoolClass::create([
            'name' => 'Kelas X',
            'slug' => 'kelas-x',
            'curriculum' => 'Kurikulum Merdeka',
            'description' => 'Fondasi materi SMA: bilangan, statistika penyajian & pemusatan, SPLTV, trigonometri, fungsi kuadrat, eksponen, dan barisan deret.',
            'sort_order' => 1,
        ]);

        $kelasXi = SchoolClass::create([
            'name' => 'Kelas XI',
            'slug' => 'kelas-xi',
            'curriculum' => 'Kurikulum Merdeka',
            'description' => 'Pendalaman materi: matriks, transformasi fungsi, bivariat, peluang, bunga & anuitas, fungsi invers, komposisi, bidang geometri, lingkaran, dan fungsi trigonometri.',
            'sort_order' => 2,
        ]);

        $subjectsDataX = [
            0 => [
                'name' => 'Bilangan',
                'slug' => 'bilangan',
                'description' => 'Sifat eksponen, bentuk akar, dan logaritma beserta aplikasinya.',
                'subtopics' => [
                    0 => [
                        'name' => 'Eksponen dan Bentuk Akar',
                        'slug' => 'eksponen-dan-bentuk-akar',
                        'description' => 'Sifat-sifat pangkat bulat positif, negatif, pecahan, serta merasionalkan bentuk akar.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Eksponen',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Apa itu Eksponen?

Eksponen atau pemangkatan adalah operasi matematika yang menyatakan perkalian berulang dari suatu bilangan dengan bilangan itu sendiri sebanyak n kali. Bilangan pokok yang dikalikan disebut basis (a), dan banyaknya pengulangan disebut pangkat atau eksponen (n).',
                                'latex_formula' => 'a^n = \\underbrace{a \\times a \\times a \\times \\dots \\times a}_{n \\text{ faktor}} \\quad (a \\in \\mathbb{R}, n \\in \\mathbb{Z}^+)',
                                'steps' => [
                                    0 => 'Basis a adalah bilangan real yang dikalikan berulang.',
                                    1 => 'Eksponen n adalah bilangan bulat positif penentu banyaknya faktor perkalian.',
                                    2 => 'Jika pangkat bernilai nol: a^0 = 1 dengan syarat a ≠ 0.',
                                    3 => 'Jika pangkat bernilai negatif: a^{-n} = 1 / a^n dengan syarat a ≠ 0.',
                                ],
                                'note' => '0 pangkat 0 (0^0) adalah bentuk tak tentu dan tidak didefinisikan.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk & Sifat Operasi Eksponen',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Aturan Perkalian dan Pembagian Eksponen

Ketika menyederhanakan ekspresi aljabar dengan basis yang sama, kita dapat menjumlahkan atau mengurangkan eksponennya secara langsung tanpa harus menghitung nilai angkanya satu per satu.',
                                'latex_formula' => 'a^m \\cdot a^n = a^{m+n}, \\quad \\frac{a^m}{a^n} = a^{m-n}, \\quad (a^m)^n = a^{m \\cdot n}',
                                'steps' => [
                                    0 => 'Perkalian basis sama: 2^3 × 2^4 = 2^(3+4) = 2^7 = 128.',
                                    1 => 'Pembagian basis sama: 5^6 / 5^2 = 5^(6-2) = 5^4 = 625.',
                                    2 => 'Perpangkatan eksponen: (3^2)^3 = 3^(2×3) = 3^6 = 729.',
                                    3 => 'Perkalian dua basis berbeda: (a × b)^n = a^n × b^n.',
                                ],
                                'note' => 'Sifat ini hanya berlaku jika basis bilangannya persis sama.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Bentuk Akar & Merasionalkan Penyebut',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Merasionalkan Pecahan Berpenyebut Akar

Bentuk akar merupakan bentuk lain dari pangkat pecahan. Apabila suatu pecahan memiliki bentuk akar pada bagian penyebut, pecahan tersebut perlu dirasionalkan dengan mengalikan pembilang dan penyebut dengan bentuk sekawannya.',
                                'latex_formula' => '\\sqrt[n]{a^m} = a^{\\frac{m}{n}}, \\quad \\frac{c}{\\sqrt{a} + \\sqrt{b}} = \\frac{c(\\sqrt{a} - \\sqrt{b})}{a - b}',
                                'steps' => [
                                    0 => 'Ubah akar ke pangkat pecahan: akar kuadrat dari x sama dengan x^(1/2).',
                                    1 => 'Identifikasi penyebut irasional (misal: √3 - √2).',
                                    2 => 'Bentuk sekawan dari (√a + √b) adalah (√a - √b) dan sebaliknya.',
                                    3 => 'Gunakan prinsip selisih dua kuadrat: (√a + √b)(√a - √b) = a - b sehingga akar di penyebut lenyap.',
                                ],
                                'note' => 'Perhatikan tanda sekawan: jika penyebut bertanda plus (+), maka sekawannya minus (-).',
                            ],
                        ],
                    ],
                    1 => [
                        'name' => 'Logaritma',
                        'slug' => 'logaritma',
                        'description' => 'Konsep kebalikan eksponen, sifat-sifat dasar logaritma, dan perubahan basis.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Logaritma',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Apa itu Logaritma?

Logaritma adalah operasi matematika yang merupakan kebalikan (invers) dari eksponensiasi. Bentuk logaritma menjawab pertanyaan: \'Basis a harus dipangkatkan berapa agar hasilnya sama dengan bilangan b?\'.',
                                'latex_formula' => '^a\\log b = c \\iff a^c = b \\quad (a > 0, \\, a \\neq 1, \\, b > 0)',
                                'steps' => [
                                    0 => 'a disebut basis atau bilangan pokok logaritma (syarat: a > 0 dan a ≠ 1).',
                                    1 => 'b disebut numerus, yaitu bilangan yang dicari logaritmanya (syarat mutlak: b > 0).',
                                    2 => 'c adalah nilai logaritma (hasil eksponen pangkatnya).',
                                    3 => 'Contoh konkret: karena 2^3 = 8, maka ^2log 8 = 3.',
                                ],
                                'note' => 'Jika basis a tidak ditulis (misal: log 100), maka secara baku basisnya adalah 10.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Sifat Penjumlahan & Pengurangan',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Aturan Penggabungan Numerus Logaritma

Penjumlahan dua bentuk logaritma yang ber-basis sama dapat disederhanakan menjadi logaritma dari perkalian numerusnya. Sebaliknya, pengurangan logaritma ber-basis sama diubah menjadi pembagian numerusnya.',
                                'latex_formula' => '^a\\log x + ^a\\log y = ^a\\log(x \\cdot y), \\quad ^a\\log x - ^a\\log y = ^a\\log\\left(\\frac{x}{y}\\right)',
                                'steps' => [
                                    0 => 'Syarat wajib: basis bilangan pokok (a) pada kedua suku harus bernilai identik.',
                                    1 => 'Contoh penjumlahan: ^2log 4 + ^2log 8 = ^2log(4 × 8) = ^2log 32 = 5.',
                                    2 => 'Contoh pengurangan: ^3log 54 - ^3log 2 = ^3log(54 / 2) = ^3log 27 = 3.',
                                    3 => 'Identitas dasar: ^alog a = 1 dan ^alog 1 = 0.',
                                ],
                                'note' => 'Jangan keliru: ^a\\log(x + y) TIDAK SAMA DENGAN ^a\\log x + ^a\\log y.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Perubahan Basis & Sifat Berantai',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Menyelesaikan Logaritma Kompleks

Untuk menyederhanakan perhitungan yang melibatkan basis berbeda, kita dapat mengubah basis menggunakan sembarang bilangan pokok c, atau memanfaatkan sifat perkalian berantai jika numerus suku pertama sama dengan basis suku kedua.',
                                'latex_formula' => '^{a^m}\\log b^n = \\frac{n}{m} \\cdot ^a\\log b, \\quad ^a\\log b = \\frac{^c\\log b}{^c\\log a}, \\quad ^a\\log b \\cdot ^b\\log c = ^a\\log c',
                                'steps' => [
                                    0 => 'Tarik pangkat numerus n ke pembilang dan pangkat basis m ke penyebut: ^(a^m)log(b^n) = (n/m) · ^alog b.',
                                    1 => 'Sifat kebalikan basis: ^alog b = 1 / (^blog a).',
                                    2 => 'Sifat berantai: coret basis tengah yang identik (^2log 3 × ^3log 5 × ^5log 16 = ^2log 16 = 4).',
                                    3 => 'Ubah basis bebas: ^alog b = (log b) / (log a).',
                                ],
                                'note' => 'Sifat berantai sangat efisien untuk memangkas soal-soal seleksi masuk perguruan tinggi.',
                            ],
                        ],
                    ],
                ],
            ],
            1 => [
                'name' => 'Statistika Penyajian dan Pengolahan',
                'slug' => 'statistika-penyajian-pengolahan',
                'description' => 'Penyusunan tabel distribusi frekuensi berkelompok, histogram, poligon, dan ogive.',
                'subtopics' => [
                    0 => [
                        'name' => 'Distribusi Frekuensi Berkelompok',
                        'slug' => 'distribusi-frekuensi-berkelompok',
                        'description' => 'Aturan Sturges untuk menentukan kelas, jangkauan, dan panjang interval kelas.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Distribusi Frekuensi',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Mengorganisasi Data Acak

Ketika jumlah observasi data mentah sangat banyak (misalnya lebih dari 30 data), data tersebut perlu dikelompokkan ke dalam interval-interval kelas teratur agar sebaran nilai terlihat jelas dalam bentuk tabel distribusi frekuensi.',
                                'latex_formula' => 'R = x_{\\max} - x_{\\min}',
                                'steps' => [
                                    0 => 'Urutkan data mentah dari yang terkecil hingga terbesar.',
                                    1 => 'Cari nilai minimum (xmin) dan nilai maksimum (xmax).',
                                    2 => 'Hitung jangkauan data (Range R = xmax - xmin).',
                                    3 => 'Tetapkan banyak interval kelas yang dibutuhkan.',
                                ],
                                'note' => 'Jangkauan menunjukkan rentang seluruh penyebaran data.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Rumus Aturan Sturges',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Menentukan Banyak Kelas & Panjang Kelas

Aturan Sturges adalah standar matematis yang digunakan untuk menetapkan jumlah kelas (k) secara optimal berdasarkan ukuran sampel (n). Panjang kelas (p) kemudian ditentukan dengan membagi jangkauan dengan banyak kelas.',
                                'latex_formula' => 'k = 1 + 3{,}322 \\log n, \\quad p = \\frac{R}{k} = \\frac{x_{\\max} - x_{\\min}}{k}',
                                'steps' => [
                                    0 => 'n = total banyaknya datum dalam sampel data.',
                                    1 => 'Hitung logaritma basis 10 dari n, kalikan dengan 3,322, lalu jumlahkan dengan 1.',
                                    2 => 'Bulatkan nilai banyak kelas k ke atas (angka bulat terdekat).',
                                    3 => 'Bagi Range R dengan k untuk mendapatkan panjang interval p, lalu bulatkan ke atas.',
                                ],
                                'note' => 'Pembulatan ke atas menjamin seluruh data ter-cover dari awal hingga akhir kelas.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Batas, Tepi Kelas, dan Titik Tengah',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Elemen-Elemen Interval Kelas

Setiap baris interval kelas memiliki batas bawah (Bb), batas atas (Ba), tepi bawah nyata (Tb), tepi atas nyata (Ta), serta titik tengah kelas (xi) yang mewakili nilai kelas tersebut dalam perhitungan rata-rata.',
                                'latex_formula' => 'T_b = B_b - 0{,}5, \\quad T_a = B_a + 0{,}5, \\quad x_i = \\frac{B_b + B_a}{2}',
                                'steps' => [
                                    0 => 'Untuk data satuan bulat: ketelitian batas adalah 0,5.',
                                    1 => 'Tepi bawah (Tb) = Batas bawah - 0,5 (batas awal blok histogram).',
                                    2 => 'Tepi atas (Ta) = Batas atas + 0,5 (batas akhir blok histogram).',
                                    3 => 'Titik tengah (xi) = rata-rata batas bawah dan batas atas kelas.',
                                ],
                                'note' => 'Titik tengah (xi) digunakan sebagai pengganti data mentah saat menghitung mean dan ragam.',
                            ],
                        ],
                    ],
                    1 => [
                        'name' => 'Visualisasi Histogram dan Ogive',
                        'slug' => 'visualisasi-histogram-ogive',
                        'description' => 'Membaca dan menggambar tepi bawah, tepi atas, serta kurva frekuensi kumulatif.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Histogram & Poligon',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Visualisasi Diagram Batang Melekat

Histogram adalah diagram balok tegak yang sisi-sisinya berimpit satu sama lain tanpa celah, di mana sumbu mendatar mewakili tepi-tepi kelas dan sumbu tegak mewakili frekuensi. Poligon frekuensi diperoleh dengan menghubungkan titik tengah atas setiap batang histogram.',
                                'latex_formula' => '\\text{Lebar Batang} = T_a - T_b = p',
                                'steps' => [
                                    0 => 'Sumbu horizontal (X) memuat nilai tepi kelas (Tb dan Ta).',
                                    1 => 'Sumbu vertikal (Y) memuat nilai frekuensi masing-masing kelas.',
                                    2 => 'Tinggi batang histogram menunjukkan frekuensi kelas tersebut.',
                                    3 => 'Titik tengah puncak batang dihubungkan dengan garis lurus membentuk poligon frekuensi.',
                                ],
                                'note' => 'Berbeda dengan diagram batang biasa, batang pada histogram wajib berimpit (tanpa jarak celah).',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Frekuensi Kumulatif & Ogive',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Kurva Ogive Positif dan Ogive Negatif

Frekuensi kumulatif menjumlahkan frekuensi dari kelas ke kelas secara bertahap. Kurva ogive positif (kurang dari) selalu menaik, sedangkan kurva ogive negatif (lebih dari) selalu menurun.',
                                'latex_formula' => 'F_k^{(\\leq)} = \\sum_{j=1}^i f_j \\quad (\\text{Ogive Positif}), \\quad F_k^{(\\geq)} = \\sum_{j=i}^k f_j \\quad (\\text{Ogive Negatif})',
                                'steps' => [
                                    0 => 'Ogive Positif: dibuat dari pasangan koordinat (Tepi Atas Ta, Frekuensi Kumulatif Kurang Dari).',
                                    1 => 'Ogive Negatif: dibuat dari pasangan koordinat (Tepi Bawah Tb, Frekuensi Kumulatif Lebih Dari).',
                                    2 => 'Bentuk kurva ogive mulus menyerupai huruf S (sigmoid).',
                                    3 => 'Titik perpotongan antara ogive positif dan ogive negatif tepat menunjukkan nilai median sampel.',
                                ],
                                'note' => 'Ogive sangat bermanfaat untuk memperkirakan persentil dan kuartil secara visual.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Analisis Bentuk Distribusi',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Membaca Pola Kemiringan Distribusi

Dari tampilan visual histogram dan poligon, kita dapat menyimpulkan karakteristik sebaran data: apakah berbentuk simetris seperti lonceng (distribusi normal), condong ke kanan (kemiringan positif), atau condong ke kiri (kemiringan negatif).',
                                'latex_formula' => '\\text{Simetris: } \\text{Mean} \\approx \\text{Median} \\approx \\text{Modus}',
                                'steps' => [
                                    0 => 'Distribusi simetris: puncak berada di tengah-tengah rentang data.',
                                    1 => 'Kemiringan positif (menjulur ke kanan): sebagian besar data bernilai rendah, ada beberapa pencilan nilai tinggi.',
                                    2 => 'Kemiringan negatif (menjulur ke kiri): sebagian besar data bernilai tinggi, ada pencilan bernilai rendah.',
                                ],
                                'note' => 'Jika distribusi tidak simetris, nilai median lebih representatif dibanding mean.',
                            ],
                        ],
                    ],
                ],
            ],
            2 => [
                'name' => 'Statistika Pemusatan dan Penyebaran',
                'slug' => 'statistika-pemusatan-penyebaran',
                'description' => 'Mean, median, modus data kelompok, serta simpangan kuartil, ragam, dan simpangan baku.',
                'subtopics' => [
                    0 => [
                        'name' => 'Ukuran Pemusatan Data Berkelompok',
                        'slug' => 'ukuran-pemusatan-data-berkelompok',
                        'description' => 'Formula menghitung rata-rata (mean), median, dan modus pada data berkelompok.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar & Mean Data Kelompok',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Rataan Hitung (Mean)

Ukuran pemusatan data mengindikasikan pusat konsentrasi dari sekumpulan nilai data. Mean data berkelompok dihitung dengan mengalikan frekuensi masing-masing kelas dengan titik tengahnya, lalu dibagi dengan jumlah total frekuensi.',
                                'latex_formula' => '\\bar{x} = \\frac{\\sum_{i=1}^k f_i \\cdot x_i}{\\sum_{i=1}^k f_i} = \\frac{\\sum f_i x_i}{n}',
                                'steps' => [
                                    0 => 'Tentukan titik tengah xi untuk setiap baris kelas: xi = (batas bawah + batas atas) / 2.',
                                    1 => 'Kalikan frekuensi kelas fi dengan titik tengah xi.',
                                    2 => 'Jumlahkan seluruh hasil kali fi × xi.',
                                    3 => 'Bagi total tersebut dengan total ukuran sampel n = Σfi.',
                                ],
                                'note' => 'Bisa disederhanakan dengan metode rata-rata sementara (metode pengkodean / coding).',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Rumus Median Data Kelompok',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Nilai Tengah Pembagi Dua (Median)

Median adalah nilai batas yang membagi frekuensi data terurut menjadi dua bagian sama besar (50% di kiri dan 50% di kanan). Letak kelas median ditentukan pada posisi data ke-(n/2).',
                                'latex_formula' => 'Me = L_b + \\left(\\frac{\\frac{n}{2} - \\sum f_k}{f_{me}}\\right) \\cdot p',
                                'steps' => [
                                    0 => 'Cari letak median: n / 2.',
                                    1 => 'Lihat frekuensi kumulatif untuk menemukan interval kelas median.',
                                    2 => 'Lb = tepi bawah kelas median (batas bawah - 0,5).',
                                    3 => 'Σfk = jumlah seluruh frekuensi sebelum kelas median.',
                                    4 => 'fme = frekuensi murni dari kelas median.',
                                    5 => 'p = panjang interval kelas.',
                                ],
                                'note' => 'Pastikan teliti membedakan Σfk (frekuensi sebelum kelas) dengan fme (frekuensi kelas itu sendiri).',
                            ],
                            2 => [
                                'title' => 'Penjelasan Rumus Modus Data Kelompok',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Nilai Paling Sering Muncul (Modus)

Modus data kelompok berada pada interval kelas dengan nilai frekuensi tertinggi. Rumus modus menginterpolasi posisi nilai puncak berdasarkan selisih frekuensi terhadap kelas sebelum dan sesudahnya.',
                                'latex_formula' => 'Mo = L_b + \\left(\\frac{d_1}{d_1 + d_2}\\right) \\cdot p',
                                'steps' => [
                                    0 => 'Temukan kelas modus, yaitu baris kelas dengan nilai frekuensi fi terbesar.',
                                    1 => 'Lb = tepi bawah kelas modus.',
                                    2 => 'd1 = frekuensi kelas modus dikurangi frekuensi kelas tepat sebelumnya.',
                                    3 => 'd2 = frekuensi kelas modus dikurangi frekuensi kelas tepat sesudahnya.',
                                    4 => 'p = panjang interval kelas.',
                                ],
                                'note' => 'Nilai modus selalu berada di dalam rentang interval kelas modus tersebut.',
                            ],
                        ],
                    ],
                    1 => [
                        'name' => 'Ukuran Penyebaran Data',
                        'slug' => 'ukuran-penyebaran-data',
                        'description' => 'Simpangan kuartil, varians (ragam), dan simpangan baku (standar deviasi).',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Kuartil & Jangkauan Interkuartil',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Kuartil Membagi Data Menjadi Empat Bagian

Kuartil bawah (Q1), kuartil tengah (Q2 = Median), dan kuartil atas (Q3) membagi data terurut menjadi empat kuadran (masing-masing 25%). Jangkauan interkuartil (QR) mengukur rentang penyebaran 50% data di bagian tengah.',
                                'latex_formula' => 'Q_i = L_b + \\left(\\frac{\\frac{i \\cdot n}{4} - \\sum f_k}{f_{Q_i}}\\right) \\cdot p, \\quad Q_d = \\frac{1}{2}(Q_3 - Q_1)',
                                'steps' => [
                                    0 => 'Letak kuartil ke-i ditentukan oleh indeks: (i × n) / 4 dengan i = 1, 2, 3.',
                                    1 => 'Hitung Q1 dan Q3 dengan formula analogi median.',
                                    2 => 'Jangkauan interkuartil (hamparan): H = Q3 - Q1.',
                                    3 => 'Simpangan kuartil (semi-interkuartil): Qd = 1/2 × (Q3 - Q1).',
                                ],
                                'note' => 'Simpangan kuartil sangat tahan terhadap pengaruh nilai ekstrem (pencilan / outlier).',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Ragam (Varians) & Simpangan Baku',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Ukuran Sebaran Berbasis Deviasi Kuadrat

Varians (S²) menghitung rata-rata dari kuadrat selisih setiap nilai terhadap rata-rata hitungnya. Simpangan baku (S) adalah akar kuadrat dari varians, sehingga memiliki satuan ukuran yang sama dengan data aslinya.',
                                'latex_formula' => 'S^2 = \\frac{\\sum_{i=1}^k f_i(x_i - \\bar{x})^2}{n}, \\quad S = \\sqrt{S^2}',
                                'steps' => [
                                    0 => 'Hitung terlebih dahulu rata-rata mean (x̄).',
                                    1 => 'Kurangkan setiap titik tengah kelas dengan mean: (xi - x̄).',
                                    2 => 'Kuadratkan selisih tersebut: (xi - x̄)²',
                                    3 => 'Kalikan dengan frekuensi tiap kelas: fi × (xi - x̄)²',
                                    4 => 'Jumlahkan seluruhnya dan bagi dengan n untuk varians S².',
                                    5 => 'Tarik akar kuadrat varians untuk mendapatkan simpangan baku S.',
                                ],
                                'note' => 'Semakin kecil simpangan baku, semakin homogen (merata) data sampel tersebut.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Koefisien Variasi & Angka Baku',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Membandingkan Dua Kelompok Data yang Berbeda

Angka baku (Z-score) mengukur posisi relatif suatu datum terhadap rata-rata kelompoknya dalam satuan simpangan baku. Koefisien variasi (KV) membandingkan dispersi dua populasi dengan satuan berbeda.',
                                'latex_formula' => 'z = \\frac{x - \\bar{x}}{S}, \\quad KV = \\frac{S}{\\bar{x}} \\times 100\\%',
                                'steps' => [
                                    0 => 'Z bernilai positif: nilai datum berada di atas rata-rata kelompok.',
                                    1 => 'Z bernilai nol: nilai datum persis sama dengan rata-rata kelompok.',
                                    2 => 'Z bernilai negatif: nilai datum berada di bawah rata-rata.',
                                    3 => 'Semakin kecil persentase KV, semakin konsisten performa kelompok tersebut.',
                                ],
                                'note' => 'Z-score adalah fondasi penting dalam membaca tabel kurva normal baku.',
                            ],
                        ],
                    ],
                ],
            ],
            3 => [
                'name' => 'SPLTV',
                'slug' => 'spltv',
                'description' => 'Sistem Persamaan Linear Tiga Variabel: metode substitusi, eliminasi, dan determinan Cramer.',
                'subtopics' => [
                    0 => [
                        'name' => 'Metode Eliminasi dan Substitusi SPLTV',
                        'slug' => 'metode-eliminasi-substitusi-spltv',
                        'description' => 'Langkah bertahap mereduksi sistem tiga variabel menjadi dua variabel hingga menemukan solusi.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar SPLTV',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Bentuk Persamaan Linear Tiga Variabel

Sistem Persamaan Linear Tiga Variabel (SPLTV) terdiri dari tiga persamaan linear yang masing-masing memuat tiga variabel berpangkat satu (umumnya x, y, dan z). Solusi dari SPLTV adalah pasangan terurut (x, y, z) yang memenuhi ketiga persamaan secara simultan.',
                                'latex_formula' => '\\begin{cases} a_1 x + b_1 y + c_1 z = d_1 \\ a_2 x + b_2 y + c_2 z = d_2 \\ a_3 x + b_3 y + c_3 z = d_3 \\end{cases}',
                                'steps' => [
                                    0 => 'x, y, z adalah variabel berpangkat 1.',
                                    1 => 'a, b, c adalah koefisien bilangan real.',
                                    2 => 'd adalah konstanta pada ruas kanan.',
                                    3 => 'Secara geometris, setiap persamaan linear 3 variabel merepresentasikan sebuah bidang datar di ruang 3D.',
                                ],
                                'note' => 'Jika ketiga bidang berpotongan di satu titik, SPLTV memiliki tepat satu solusi unik.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Reduksi Bertahap (Campuran)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Strategi Eliminasi Pasangan Persamaan

Metode paling efektif dalam menyelesaikan SPLTV manual adalah mengeliminasi satu variabel yang sama dari dua pasang persamaan pilihan, sehingga tereduksi menjadi SPLDV (Sistem Persamaan Linear Dua Variabel).',
                                'latex_formula' => '\\begin{aligned} \\text{Pers (1) \\& (2)} &\\xrightarrow{\\text{eliminasi } z} A_1 x + B_1 y = C_1 \\ \\text{Pers (1) \\& (3)} &\\xrightarrow{\\text{eliminasi } z} A_2 x + B_2 y = C_2 \\end{aligned}',
                                'steps' => [
                                    0 => 'Pilih variabel yang koefisiennya paling mudah disamakan (misal z).',
                                    1 => 'Samakan koefisien z pada persamaan (1) dan (2), lalu kurangkan/jumlahkan untuk menghapus z.',
                                    2 => 'Lakukan hal yang sama pada persamaan (1) dan (3) untuk menghapus z lagi.',
                                    3 => 'Hasilnya adalah dua persamaan baru yang hanya memuat x dan y.',
                                ],
                                'note' => 'Pastikan variabel yang dieliminasi pada kedua pasangan adalah VARIABEL YANG SAMA.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Substitusi Balik Menemukan Solusi',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Menemukan Nilai Ketiga Variabel

Setelah sistem tereduksi menjadi SPLDV, selesaikan nilai x dan y. Setelah x dan y diketahui, substitusikan kembali keduanya ke salah satu persamaan awal untuk menemukan nilai z.',
                                'latex_formula' => 'HP = \\{(x_0, y_0, z_0)\\}',
                                'steps' => [
                                    0 => 'Selesaikan SPLDV dengan metode eliminasi/substitusi hingga didapat nilai x = x0 dan y = y0.',
                                    1 => 'Pilih satu persamaan awal yang paling sederhana.',
                                    2 => 'Ganti x dan y dengan x0 dan y0.',
                                    3 => 'Hitung nilai variabel z0 secara langsung.',
                                    4 => 'Tuliskan Himpunan Penyelesaian dalam bentuk HP = {(x0, y0, z0)}.',
                                ],
                                'note' => 'Ujikan pasangan (x0, y0, z0) ke ketiga persamaan awal untuk memastikan tidak ada kesalahan hitung.',
                            ],
                        ],
                    ],
                    1 => [
                        'name' => 'Metode Determinan (Aturan Cramer)',
                        'slug' => 'metode-determinan-aturan-cramer',
                        'description' => 'Mencari himpunan penyelesaian SPLTV menggunakan determinan matriks koefisien.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Matriks Koefisien & Determinan Utama',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Matriks Representasi SPLTV

SPLTV dapat diubah ke dalam bentuk perkalian matriks A · X = B. Determinan matriks koefisien A dilambangkan dengan D. Aturan Cramer memungkinkan pencarian nilai variabel secara langsung melalui perbandingan rasio determinan.',
                                'latex_formula' => '\\begin{bmatrix} a_1 & b_1 & c_1 \\ a_2 & b_2 & c_2 \\ a_3 & b_3 & c_3 \\end{bmatrix} \\begin{bmatrix} x \\ y \\ z \\end{bmatrix} = \\begin{bmatrix} d_1 \\ d_2 \\ d_3 \\end{bmatrix}',
                                'steps' => [
                                    0 => 'Susun seluruh koefisien ke dalam matriks koefisien A berordo 3×3.',
                                    1 => 'Hitung nilai determinan utama D = det(A).',
                                    2 => 'Syarat mutlak aturan Cramer: D ≠ 0 agar sistem memiliki solusi tunggal.',
                                    3 => 'Jika D = 0, SPLTV tidak memiliki solusi atau memiliki tak terhingga solusi.',
                                ],
                                'note' => 'Aturan Cramer sangat sistematis dan cocok untuk diprogram pada komputer.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Perhitungan Aturan Sarrus Matriks 3×3',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Metode Diagonal Sarrus

Untuk menghitung determinan matriks 3×3, tuliskan kembali kolom pertama dan kedua di sebelah kanan matriks. Kalikan elemen diagonal kanan bawah (positif) dan kurangkan dengan perkalian elemen diagonal kiri bawah (negatif).',
                                'latex_formula' => 'D = (a_1 b_2 c_3 + b_1 c_2 a_3 + c_1 a_2 b_3) - (a_3 b_2 c_1 + b_3 c_2 a_1 + c_3 a_2 b_1)',
                                'steps' => [
                                    0 => 'Tulis kolom 1 dan 2 sebagai kolom bantuan ke-4 dan ke-5.',
                                    1 => 'Tarik 3 garis diagonal miring ke kanan bawah: jumlahkan ketiga hasil kalinya.',
                                    2 => 'Tarik 3 garis diagonal miring ke kiri bawah: jumlahkan ketiga hasil kalinya.',
                                    3 => 'Kurangkan hasil kelompok kanan dengan hasil kelompok kiri.',
                                ],
                                'note' => 'Aturan Sarrus HANYA berlaku untuk matriks berordo 3×3.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Rumus Aturan Cramer untuk x, y, z',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Menentukan Nilai Variabel

Determinan Dx diperoleh dengan mengganti kolom koefisien x (kolom 1) dengan kolom konstanta d. Dy diperoleh dengan mengganti kolom 2, dan Dz mengganti kolom 3.',
                                'latex_formula' => 'x = \\frac{D_x}{D}, \\quad y = \\frac{D_y}{D}, \\quad z = \\frac{D_z}{D} \\quad (D \\neq 0)',
                                'steps' => [
                                    0 => 'Hitung D dari matriks koefisien asal.',
                                    1 => 'Ganti kolom 1 dengan [d1, d2, d3]^T lalu hitung nilainya sebagai Dx.',
                                    2 => 'Ganti kolom 2 dengan konstanta d lalu hitung nilainya sebagai Dy.',
                                    3 => 'Ganti kolom 3 dengan konstanta d lalu hitung nilainya sebagai Dz.',
                                    4 => 'Bagi masing-masing determinan parsial dengan D.',
                                ],
                                'note' => 'Metode ini tidak memerlukan proses eliminasi berulang yang rentan salah tanda.',
                            ],
                        ],
                    ],
                ],
            ],
            4 => [
                'name' => 'Trigonometri',
                'slug' => 'trigonometri-x',
                'description' => 'Perbandingan trigonometri pada segitiga siku-siku, sudut istimewa, kuadran, dan identitas dasar.',
                'subtopics' => [
                    0 => [
                        'name' => 'Perbandingan Trigonometri Segitiga Siku-Siku',
                        'slug' => 'perbandingan-trigonometri-segitiga-siku-siku',
                        'description' => 'Definisi sinus, cosinus, tangen, serta nilai sudut-sudut istimewa.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Sin, Cos, Tan (Demi-Sami-Desa)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Rasio Sisi-Sisi Segitiga Siku-Siku

Pada sebuah segitiga siku-siku dengan salah satu sudut lancip θ, perbandingan panjang antar sisi selalu konstan. Sisi di hadapan sudut θ disebut sisi depan, sisi di sebelah sudut disebut sisi samping, dan sisi terpanjang di hadapan sudut siku-siku disebut sisi miring (hipotenusa).',
                                'latex_formula' => '\\sin \\theta = \\frac{\\text{depan}}{\\text{miring}}, \\quad \\cos \\theta = \\frac{\\text{samping}}{\\text{miring}}, \\quad \\tan \\theta = \\frac{\\text{depan}}{\\text{samping}}',
                                'steps' => [
                                    0 => 'Sinus (Sin = De / Mi): sisi depan dibagi sisi miring.',
                                    1 => 'Cosinus (Cos = Sa / Mi): sisi samping dibagi sisi miring.',
                                    2 => 'Tangen (Tan = De / Sa): sisi depan dibagi sisi samping.',
                                    3 => 'Hubungan Tangen: tan θ = sin θ / cos θ.',
                                ],
                                'note' => 'Hafalkan singkatan populer: Sin-De-Mi, Cos-Sa-Mi, Tan-De-Sa.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Nilai Sudut Istimewa',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Tabel Nilai Eksak Sudut 0° sampai 90°

Sudut-sudut istimewa (0°, 30°, 45°, 60°, dan 90°) diturunkan langsung dari segitiga sama sisi dan segitiga sama kaki siku-siku, sehingga nilainya dapat dinyatakan dalam bentuk akar eksak tanpa perlu kalkulator.',
                                'latex_formula' => '\\begin{array}{c|ccccc} \\theta & 0^\\circ & 30^\\circ & 45^\\circ & 60^\\circ & 90^\\circ \\ \\hline \\sin\\theta & 0 & \\frac{1}{2} & \\frac{1}{2}\\sqrt{2} & \\frac{1}{2}\\sqrt{3} & 1 \\ \\cos\\theta & 1 & \\frac{1}{2}\\sqrt{3} & \\frac{1}{2}\\sqrt{2} & \\frac{1}{2} & 0 \\ \\tan\\theta & 0 & \\frac{1}{3}\\sqrt{3} & 1 & \\sqrt{3} & \\text{tdk ada} \\end{array}',
                                'steps' => [
                                    0 => 'Nilai sinus memiliki pola teratur: ½√0, ½√1, ½√2, ½√3, ½√4.',
                                    1 => 'Nilai cosinus adalah urutan terbalik dari nilai sinus.',
                                    2 => 'Tangen diperoleh dari pembagian nilai sinus terhadap cosinus.',
                                    3 => 'Pada sudut 90°, tan 90° = 1 / 0 = tidak terdefinisi.',
                                ],
                                'note' => 'Gunakan metode telapak tangan (5 jari) untuk mengingat nilai sudut istimewa.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Perbandingan Kebalikan (Cosec, Sec, Cotan)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Tiga Rasio Resiprokal (Kebalikan)

Selain tiga perbandingan utama, terdapat tiga fungsi trigonometri kebalikan: Cosecan (kebalikan Sinus), Secan (kebalikan Cosinus), dan Cotangen (kebalikan Tangen).',
                                'latex_formula' => '\\csc \\theta = \\frac{1}{\\sin \\theta} = \\frac{\\text{miring}}{\\text{depan}}, \\quad \\sec \\theta = \\frac{1}{\\cos \\theta} = \\frac{\\text{miring}}{\\text{samping}}, \\quad \\cot \\theta = \\frac{1}{\\tan \\theta} = \\frac{\\text{samping}}{\\text{depan}}',
                                'steps' => [
                                    0 => 'Cosecan (csc): perbandingan sisi miring terhadap sisi depan.',
                                    1 => 'Secan (sec): perbandingan sisi miring terhadap sisi samping.',
                                    2 => 'Cotangen (cot): perbandingan sisi samping terhadap sisi depan.',
                                    3 => 'Ingat pasangan huruf pertama terbalik: csc berpasangan dengan sin, sec berpasangan dengan cos.',
                                ],
                                'note' => 'Jangan tertukar: kebalikan dari sinus adalah cosecan, BUKAN secan.',
                            ],
                        ],
                    ],
                    1 => [
                        'name' => 'Sudut Berelasi dan Identitas Trigonometri',
                        'slug' => 'sudut-berelasi-dan-identitas-trigonometri',
                        'description' => 'Aturan tanda kuadran (ASTC) dan identitas Phytagoras trigonometri.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Aturan Tanda Kuadran (ASTC)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Tanda Nilai pada Bidang Kartesius

Satu putaran penuh lingkaran dibagi menjadi 4 kuadran (masing-masing 90°). Tanda positif atau negatif nilai trigonometri ditentukan oleh kuadran tempat kaki sudut berada.',
                                'latex_formula' => '\\text{Kuadran I: Semua Positif}, \\quad \\text{K-II: Sin (+)}, \\quad \\text{K-III: Tan (+)}, \\quad \\text{K-IV: Cos (+)}',
                                'steps' => [
                                    0 => 'Kuadran I (0° - 90°): Semua perbandingan (All) bernilai positif.',
                                    1 => 'Kuadran II (90° - 180°): Hanya Sinus dan Cosecan yang bernilai positif.',
                                    2 => 'Kuadran III (180° - 270°): Hanya Tangen dan Cotangen yang bernilai positif.',
                                    3 => 'Kuadran IV (270° - 360°): Hanya Cosinus dan Secan yang bernilai positif.',
                                ],
                                'note' => 'Jembatan keledai: All - Sin - Tan - Cos (Semua Suka Tahu Cincau).',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Rumus Relasi Sudut Kuadran II, III, IV',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Mereduksi Sudut Besar ke Sudut Lancip

Untuk menghitung trigonometri sudut tumpul atau refleks, ubah sudut tersebut ke bentuk relasi dengan sudut lancip acuan α (biasanya terhadap sumbu X mendatar: 180° ± α atau 360° - α).',
                                'latex_formula' => '\\sin(180^\\circ - \\alpha) = \\sin\\alpha, \\quad \\cos(180^\\circ - \\alpha) = -\\cos\\alpha, \\quad \\tan(180^\\circ + \\alpha) = \\tan\\alpha',
                                'steps' => [
                                    0 => 'Jika menggunakan acuan sumbu mendatar (180° atau 360°), nama fungsi TETAP (sin tetap sin, cos tetap cos).',
                                    1 => 'Jika menggunakan acuan sumbu tegak (90° atau 270°), nama fungsi BERUBAH (sin ↔ cos, tan ↔ cot).',
                                    2 => 'Tanda plus/minus di depan hasil mengikuti aturan kuadran sudut asal.',
                                ],
                                'note' => 'Lebih aman gunakan acuan 180° dan 360° agar tidak perlu repot mengubah nama fungsi.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Identitas Phytagoras Trigonometri',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Kesamaan Identitas Pokok

Dari teorema Phytagoras x² + y² = r² pada lingkaran satuan berjejari r = 1, diperoleh identitas utama trigonometri yang berlaku universal untuk setiap besar sudut.',
                                'latex_formula' => '\\sin^2 \\theta + \\cos^2 \\theta = 1, \\quad 1 + \\tan^2 \\theta = \\sec^2 \\theta, \\quad 1 + \\cot^2 \\theta = \\csc^2 \\theta',
                                'steps' => [
                                    0 => 'Identitas primer: sin²θ + cos²θ = 1.',
                                    1 => 'Turunan 1: bagi kedua ruas dengan cos²θ menghasilkan 1 + tan²θ = sec²θ.',
                                    2 => 'Turunan 2: bagi kedua ruas dengan sin²θ menghasilkan 1 + cot²θ = csc²θ.',
                                    3 => 'Sangat berguna untuk menyederhanakan pembuktian aljabar trigonometri rumit.',
                                ],
                                'note' => 'sin²θ dapat ditulis ulang sebagai (1 - cos²θ) = (1 - cos θ)(1 + cos θ).',
                            ],
                        ],
                    ],
                ],
            ],
            5 => [
                'name' => 'Persamaan Fungsi Kuadrat',
                'slug' => 'persamaan-fungsi-kuadrat',
                'description' => 'Karakteristik grafik parabola, diskriminan, titik puncak, dan rumus akar kuadratik.',
                'subtopics' => [
                    0 => [
                        'name' => 'Grafik Parabola dan Titik Puncak',
                        'slug' => 'grafik-parabola-titik-puncak',
                        'description' => 'Menentukan arah keterbukaan parabola, sumbu simetri, dan koordinat titik balik ekstrem.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Fungsi Kuadrat',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Bentuk Umum Parabola

Fungsi kuadrat adalah fungsi polinomial berderajat dua dengan bentuk umum f(x) = ax² + bx + c dengan syarat a ≠ 0. Kurva grafiknya berbentuk lengkungan simetris mulus yang disebut parabola.',
                                'latex_formula' => 'f(x) = ax^2 + bx + c \\quad (a, b, c \\in \\mathbb{R}, \\, a \\neq 0)',
                                'steps' => [
                                    0 => 'a adalah koefisien kuadrat penentu arah bukaan kurva.',
                                    1 => 'Jika a > 0: kurva membuka ke atas (memiliki titik balik minimum berbentuk U).',
                                    2 => 'Jika a < 0: kurva membuka ke bawah (memiliki titik balik maksimum berbentuk ∩).',
                                    3 => 'c adalah konstanta yang menunjukkan titik potong kurva dengan sumbu Y di koordinat (0, c).',
                                ],
                                'note' => 'Jika a = 0, persamaan berubah menjadi fungsi linear garis lurus.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Sumbu Simetri & Titik Puncak',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Koordinat Titik Balik Ekstrem

Parabola memiliki garis sumbu simetri yang membelah kurva menjadi dua bagian cermin identik. Titik potong sumbu simetri dengan kurva parabola adalah titik puncak (xp, yp).',
                                'latex_formula' => 'x_p = -\\frac{b}{2a}, \\quad y_p = -\\frac{D}{4a} = -\\frac{b^2 - 4ac}{4a}',
                                'steps' => [
                                    0 => 'Garis sumbu simetri: x = -b / (2a).',
                                    1 => 'Nilai optimum (ekstrem): yp = -D / (4a) di mana D = b² - 4ac.',
                                    2 => 'Koordinat puncak: P(xp, yp).',
                                    3 => 'Cara alternatif mencari yp: substitusikan nilai xp ke dalam fungsi, yp = f(xp).',
                                ],
                                'note' => 'Metode substitusi yp = f(xp) seringkali lebih cepat dan minim kesalahan hitung tanda.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Peran Diskriminan D pada Grafik',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Kedudukan Kurva Terhadap Sumbu X

Nilai diskriminan D = b² - 4ac menentukan ada atau tidaknya titik potong grafik parabola terhadap sumbu X (akar real).',
                                'latex_formula' => 'D = b^2 - 4ac',
                                'steps' => [
                                    0 => 'D > 0: grafik memotong sumbu X di DUA titik berbeda (dua akar real).',
                                    1 => 'D = 0: grafik menyinggung sumbu X tepat di SATU titik (akar kembar, puncak menempel pada sumbu X).',
                                    2 => 'D < 0: grafik TIDAK memotong sumbu X (tidak memiliki akar real).',
                                    3 => 'Definit Positif (selalu bernilai positif di atas sumbu X): syarat a > 0 dan D < 0.',
                                    4 => 'Definit Negatif (selalu bernilai negatif di bawah sumbu X): syarat a < 0 dan D < 0.',
                                ],
                                'note' => 'Definit positif/negatif sering keluar sebagai prasyarat pertidaksamaan kuadrat.',
                            ],
                        ],
                    ],
                    1 => [
                        'name' => 'Akar Persamaan & Rumus Vieta',
                        'slug' => 'akar-persamaan-rumus-vieta',
                        'description' => 'Rumus ABC (kuadratik), peranan diskriminan, dan jumlah serta hasil kali akar.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Akar & Rumus ABC',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Menentukan Pembuat Nol Persamaan

Akar-akar persamaan kuadrat adalah nilai pengganti x yang membuat persamaan bernilai nol: ax² + bx + c = 0. Jika pemfaktoran langsung sulit dilakukan, rumus kuadratik (Rumus ABC) menjamin penyelesaian untuk seluruh bilangan real.',
                                'latex_formula' => 'x_{1,2} = \\frac{-b \\pm \\sqrt{b^2 - 4ac}}{2a} = \\frac{-b \\pm \\sqrt{D}}{2a}',
                                'steps' => [
                                    0 => 'Pastikan persamaan kuadrat sudah berada dalam bentuk baku ax² + bx + c = 0.',
                                    1 => 'Identifikasi nilai koefisien a, b, dan konstanta c dengan cermat.',
                                    2 => 'Hitung nilai D = b² - 4ac di bawah tanda akar.',
                                    3 => 'Tanda plus-minus (±) menghasilkan dua nilai akar: x1 dan x2.',
                                ],
                                'note' => 'Hati-hati tanda minus pada rumus: jika nilai b negatif (-3), maka -b menjadi positif (+3).',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Hubungan Akar-Akar (Teorema Vieta)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Jumlah dan Hasil Kali Akar

Teorema Vieta menghubungkan nilai koefisien polinomial dengan operasi penjumlahan dan perkalian dari akar-akarnya tanpa perlu mencari nilai akar x1 dan x2 terlebih dahulu.',
                                'latex_formula' => 'x_1 + x_2 = -\\frac{b}{a}, \\quad x_1 \\cdot x_2 = \\frac{c}{a}, \\quad |x_1 - x_2| = \\frac{\\sqrt{D}}{|a|}',
                                'steps' => [
                                    0 => 'Jumlah akar: x1 + x2 = -b / a.',
                                    1 => 'Perkalian akar: x1 × x2 = c / a.',
                                    2 => 'Selisih akar: |x1 - x2| = √D / |a|.',
                                    3 => 'Menyusun persamaan kuadrat baru berakar α dan β: x² - (α + β)x + (α · β) = 0.',
                                ],
                                'note' => 'Teorema Vieta adalah senjata utama dalam menyelesaikan soal aljabar kompetisi dan ujian.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Manipulasi Bentuk Simetris Akar',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Teknik Aljabar Manipulasi Kuadrat

Banyak soal menanyakan ekspresi simetris akar seperti jumlah kuadrat atau pecahan akar. Bentuk tersebut dapat diubah ke kombinasi (x1 + x2) dan (x1 · x2).',
                                'latex_formula' => 'x_1^2 + x_2^2 = (x_1 + x_2)^2 - 2x_1 x_2, \\quad \\frac{1}{x_1} + \\frac{1}{x_2} = \\frac{x_1 + x_2}{x_1 x_2}',
                                'steps' => [
                                    0 => 'Jumlah kuadrat: jabarkan (x1 + x2)² = x1² + 2x1x2 + x2², lalu pindahkan 2x1x2.',
                                    1 => 'Jumlah pecahan: samakan penyebut menjadi (x1 + x2) / (x1 · x2).',
                                    2 => 'Selisih kuadrat: x1² - x2² = (x1 + x2)(x1 - x2).',
                                ],
                                'note' => 'Jangan pernah menguadratkan akar satu per satu jika bisa menggunakan bentuk simetris.',
                            ],
                        ],
                    ],
                ],
            ],
            6 => [
                'name' => 'Fungsi Eksponen',
                'slug' => 'fungsi-eksponen',
                'description' => 'Bentuk fungsi eksponensial, karakteristik grafik pertumbuhan/peluruhan, dan persamaannya.',
                'subtopics' => [
                    0 => [
                        'name' => 'Karakteristik Grafik Fungsi Eksponen',
                        'slug' => 'karakteristik-grafik-fungsi-eksponen',
                        'description' => 'Membedakan kurva pertumbuhan eksponensial dan peluruhan eksponensial beserta asimtot datarnya.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Fungsi Eksponen',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Pertumbuhan dan Peluruhan Nyata

Fungsi eksponen adalah fungsi yang variabel bebasnya (x) terletak sebagai eksponen pemangkat. Model ini diterapkan secara luas dalam biologi (pembelahan bakteri), keuangan (bunga majemuk), dan fisika nuklir (waktu paruh zat radioaktif).',
                                'latex_formula' => 'f(x) = k \\cdot a^x \\quad (k \\neq 0, \\, a > 0, \\, a \\neq 1)',
                                'steps' => [
                                    0 => 'x adalah variabel independen (pangkat).',
                                    1 => 'a adalah basis atau bilangan pokok (harus positif dan bukan 1).',
                                    2 => 'k adalah konstanta nilai awal saat x = 0, karena f(0) = k · a^0 = k.',
                                    3 => 'Domain fungsi: Df = {x | x ∈ ℝ} (mencakup seluruh sumbu X).',
                                ],
                                'note' => 'Basis a tidak boleh negatif agar nilainya selalu berupa bilangan real.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Pertumbuhan vs Peluruhan',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Dua Pola Kurva Eksponensial

Berdasarkan nilai basisnya (a), kurva grafik eksponen terbagi menjadi dua sifat kurva yang kontras: kurva monoton naik dan kurva monoton turun.',
                                'latex_formula' => '\\begin{aligned} a > 1 &\\implies \\text{Monoton Naik (Pertumbuhan)} \\ 0 < a < 1 &\\implies \\text{Monoton Turun (Peluruhan)} \\end{aligned}',
                                'steps' => [
                                    0 => 'Jika a > 1: nilai fungsi melonjak naik sangat cepat seiring bertambahnya x (contoh: 2^x, 3^x).',
                                    1 => 'Jika 0 < a < 1: nilai fungsi melandai turun mendekati nol seiring bertambahnya x (contoh: (1/2)^x).',
                                    2 => 'Kedua kurva selalu melewati titik potong yang sama di sumbu Y yaitu (0, 1) jika k = 1.',
                                    3 => 'Grafik tidak pernah memotong sumbu X (nilai f(x) selalu positif).',
                                ],
                                'note' => 'Grafik (1/2)^x merupakan hasil pencerminan kurva 2^x terhadap sumbu Y.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Asimtot Datar & Transformasi Kurva',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Garis Batas Asimtot

Asimtot datar adalah garis lurus mendatar yang terus didekati kurva hingga tak terhingga, namun tidak pernah disentuh atau dipotong oleh grafik fungsi eksponen.',
                                'latex_formula' => 'f(x) = k \\cdot a^x + c \\implies \\text{Asimtot Datar: } y = c, \\quad R_f = (c, \\infty)',
                                'steps' => [
                                    0 => 'Pada kurva dasar f(x) = a^x: sumbu X (garis y = 0) bertindak sebagai asimtot datar.',
                                    1 => 'Jika fungsi digeser vertikal f(x) = a^x + c: garis asimtot ikut bergeser ke y = c.',
                                    2 => 'Range (daerah hasil) kurva selalu berada di atas garis asimtot: y > c.',
                                ],
                                'note' => 'Asimtot datar sangat krusial saat menggambarkan sketsa grafik eksponen.',
                            ],
                        ],
                    ],
                    1 => [
                        'name' => 'Persamaan dan Pertidaksamaan Eksponen',
                        'slug' => 'persamaan-dan-pertidaksamaan-eksponen',
                        'description' => 'Metode menyamakan basis eksponen dan aturan pembalikan tanda pertidaksamaan.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Persamaan Basis Sama',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Prinsip Kesamaan Pangkat

Jika dua bentuk eksponen dengan basis sama bernilai sama, maka eksponen pangkat pada kedua ruas tersebut dipastikan bernilai sama.',
                                'latex_formula' => 'a^{f(x)} = a^{g(x)} \\implies f(x) = g(x) \\quad (a > 0, \\, a \\neq 1)',
                                'steps' => [
                                    0 => 'Ubah bilangan di kedua ruas persamaan ke dalam basis bilangan prima yang sama.',
                                    1 => 'Gunakan sifat-sifat eksponen untuk menyederhanakan pangkat di kedua ruas.',
                                    2 => 'Setelah basis persis sama, abaikan basis dan buat persamaan pangkat: f(x) = g(x).',
                                    3 => 'Selesaikan persamaan aljabar tersebut untuk menemukan nilai x.',
                                ],
                                'note' => 'Contoh: 2^(2x-1) = 8 diubah menjadi 2^(2x-1) = 2^3 => 2x - 1 = 3 => x = 2.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Persamaan Kuadrat Eksponen',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Metode Substitusi Pemisalan Variabel Baru

Banyak persamaan eksponen tingkat lanjut yang memiliki struktur persamaan kuadrat terselubung. Kita dapat menyelesaikannya dengan memisalkan bentuk eksponen dasar sebagai variabel baru (misal y = a^x).',
                                'latex_formula' => 'A(a^x)^2 + B(a^x) + C = 0 \\xrightarrow{y = a^x} A y^2 + B y + C = 0',
                                'steps' => [
                                    0 => 'Kenali bentuk suku berpangkat dua: misal 2^(2x) sama dengan (2^x)².',
                                    1 => 'Lakukan pemisalan: y = a^x dengan syarat mutlak y > 0.',
                                    2 => 'Selesaikan persamaan kuadrat Ay² + By + C = 0 untuk menemukan nilai y.',
                                    3 => 'Kembalikan nilai y ke permisalan awal a^x = y untuk mendapatkan nilai x sebenarnya.',
                                ],
                                'note' => 'Abaikan nilai y yang negatif atau nol, karena nilai a^x selalu positif.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Pertidaksamaan Eksponen & Pembalikan Tanda',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Hati-hati dengan Nilai Basis Pecahan

Pada pertidaksamaan eksponen, arah tanda pertidaksamaan bergantung penuh pada interval nilai basisnya.',
                                'latex_formula' => '\\begin{aligned} a > 1 &: a^{f(x)} > a^{g(x)} \\implies f(x) > g(x) \\quad (\\text{Tanda Tetap}) \\ 0 < a < 1 &: a^{f(x)} > a^{g(x)} \\implies f(x) < g(x) \\quad (\\text{Tanda DIBALIK}) \\end{aligned}',
                                'steps' => [
                                    0 => 'Jika basis a > 1 (fungsi naik): tanda ketaksamaan dipertahankan tetap.',
                                    1 => 'Jika basis 0 < a < 1 (fungsi turun): tanda ketaksamaan WAJIB dibalik (misal > menjadi <).',
                                    2 => 'Tips aman: ubah basis pecahan menjadi pangkat negatif dari bilangan bulat agar basis > 1.',
                                ],
                                'note' => 'Kesalahan paling sering terjadi adalah lupa membalik tanda ketaksamaan pada basis pecahan.',
                            ],
                        ],
                    ],
                ],
            ],
            7 => [
                'name' => 'Barisan dan Deret',
                'slug' => 'barisan-dan-deret',
                'description' => 'Pola bilangan, barisan dan deret aritmetika, geometri berhingga, dan geometri tak hingga.',
                'subtopics' => [
                    0 => [
                        'name' => 'Barisan dan Deret Aritmetika',
                        'slug' => 'barisan-dan-deret-aritmetika',
                        'description' => 'Rumus suku ke-n (beda tetap) dan penjumlahan n suku pertama.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Barisan Aritmetika',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Pola Selisih Tetap (Beda)

Barisan aritmetika adalah barisan bilangan di mana selisih antara dua suku yang berurutan selalu bernilai konstan. Selisih konstan tersebut dinamakan beda (b).',
                                'latex_formula' => 'b = U_n - U_{n-1} = U_2 - U_1 = U_3 - U_2',
                                'steps' => [
                                    0 => 'U1 disebut suku pertama (sering dilambangkan dengan huruf a).',
                                    1 => 'b adalah beda antarsuku (bisa bernilai positif atau negatif).',
                                    2 => 'Jika b > 0: barisan aritmetika naik (nilainya semakin membesar).',
                                    3 => 'Jika b < 0: barisan aritmetika turun (nilainya semakin mengecil).',
                                ],
                                'note' => 'Beda selalu dihitung dari suku sesudahnya dikurangi suku sebelumnya.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Rumus Suku ke-n (Un)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Menentukan Nilai Suku Tertentu

Untuk mencari nilai suku pada urutan ke-n, kita tidak perlu menuliskan suku satu per satu. Rumus Un diturunkan dari penambahan beda sebanyak (n - 1) kali terhadap suku pertama.',
                                'latex_formula' => 'U_n = a + (n - 1)b',
                                'steps' => [
                                    0 => 'a = suku pertama.',
                                    1 => 'n = nomor urutan suku yang dicari.',
                                    2 => 'b = beda antarsuku.',
                                    3 => 'Suku tengah (jika n ganjil): Ut = ½(U1 + Un).',
                                    4 => 'Contoh: barisan 3, 7, 11, ... => a = 3, b = 4 => U10 = 3 + 9(4) = 39.',
                                ],
                                'note' => 'Ingat pengali beda adalah (n - 1), bukan n.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Deret Aritmetika & Jumlah n Suku (Sn)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Menghitung Jumlah Kumulatif Suku

Deret aritmetika adalah penjumlahan beruntun dari suku-suku barisan aritmetika: U1 + U2 + ... + Un. Carl Friedrich Gauss menemukan bahwa penjumlahan pasangan ujung-ujung deret selalu menghasilkan nilai yang identik.',
                                'latex_formula' => 'S_n = \\frac{n}{2}\\left(a + U_n\\right) = \\frac{n}{2}\\left[2a + (n - 1)b\\right], \\quad U_n = S_n - S_{n-1}',
                                'steps' => [
                                    0 => 'Gunakan rumus n/2(a + Un) jika suku terakhir Un sudah diketahui.',
                                    1 => 'Gunakan rumus n/2[2a + (n - 1)b] jika hanya a dan b yang diketahui.',
                                    2 => 'Hubungan penting: suku ke-n dapat dicari dari selisih jumlah: Un = Sn - Sn-1.',
                                ],
                                'note' => 'Rumus Un = Sn - Sn-1 sangat berguna saat rumus Sn diberikan dalam bentuk fungsi kuadrat An² + Bn.',
                            ],
                        ],
                    ],
                    1 => [
                        'name' => 'Barisan dan Deret Geometri',
                        'slug' => 'barisan-dan-deret-geometri',
                        'description' => 'Rasio perbandingan antarsuku, jumlah deret geometri berhingga dan deret konvergen tak hingga.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Rasio & Suku ke-n Geometri',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Pola Perkalian Tetap (Rasio)

Barisan geometri adalah barisan bilangan di mana perbandingan (rasio r) antara dua suku yang berurutan selalu bernilai tetap. Pertumbuhannya bersifat perkalian kelipatan eksponensial.',
                                'latex_formula' => 'r = \\frac{U_n}{U_{n-1}}, \\quad U_n = a \\cdot r^{n-1}',
                                'steps' => [
                                    0 => 'a = suku pertama.',
                                    1 => 'r = rasio pengali antarsuku.',
                                    2 => 'Pangkat rasio pada suku ke-n adalah (n - 1).',
                                    3 => 'Contoh: barisan 2, 6, 18, 54, ... memiliki a = 2 dan r = 6 / 2 = 3.',
                                ],
                                'note' => 'Rasio bisa bernilai negatif, yang menyebabkan tanda suku bergantian positif dan negatif.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Jumlah Deret Geometri Berhingga (Sn)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Menghitung Penjumlahan Deret Geometri

Jumlah n suku pertama deret geometri dirumuskan dengan memanfaatkan pemfaktoran aljabar selisih perpangkatan.',
                                'latex_formula' => 'S_n = \\frac{a(r^n - 1)}{r - 1} \\quad (r > 1), \\quad S_n = \\frac{a(1 - r^n)}{1 - r} \\quad (r < 1)',
                                'steps' => [
                                    0 => 'Jika r > 1: gunakan rumus (r^n - 1) / (r - 1) agar penyebut bernilai positif.',
                                    1 => 'Jika r < 1: gunakan rumus (1 - r^n) / (1 - r) agar penyebut bernilai positif.',
                                    2 => 'Jika r = 1: Sn = n × a.',
                                ],
                                'note' => 'Perhatikan posisi tanda kurung: r^n dipangkatkan n terlebih dahulu sebelum dikurangi 1.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Deret Geometri Tak Hingga Konvergen',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Deret Berhingga Menuju Suatu Titik Batas

Jika jumlah suku diteruskan hingga tak berhingga banyaknya dan nilai mutlak rasio lebih kecil dari satu (|r| < 1), deret tersebut disebut konvergen karena nilai sukunya semakin lama semakin mendekati nol dan jumlah totalnya memiliki nilai pasti.',
                                'latex_formula' => 'S_\\infty = \\frac{a}{1 - r} \\quad (-1 < r < 1)',
                                'steps' => [
                                    0 => 'Syarat deret konvergen: -1 < r < 1.',
                                    1 => 'Karena r^n mendekati 0 saat n menuju tak terhingga, rumus Sn menyusut menjadi a / (1 - r).',
                                    2 => 'Aplikasi terkenal: panjang lintasan pantulan bola jatuh hingga berhenti total = h_awal + 2 × S_takhingga pantulan.',
                                ],
                                'note' => 'Jika |r| ≥ 1, deret bersifat divergen dan jumlahnya tak terhingga (±∞).',
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $subjectsDataXi = [
            0 => [
                'name' => 'Matrik',
                'slug' => 'matriks',
                'description' => 'Operasi aljabar matriks, determinan, invers ordo 2×2 dan 3×3, serta persamaan matriks.',
                'subtopics' => [
                    0 => [
                        'name' => 'Pengertian dan Ordo Matriks',
                        'slug' => 'pengertian-matriks',
                        'description' => 'Definisi matriks, pemahaman baris dan kolom, serta penjelasan ordo.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Matriks',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Apa itu Matriks?

Matriks adalah susunan bilangan, parameter, atau ekspresi matematika yang ditata rapi dalam baris (horizontal) dan kolom (vertikal) membentuk persegi panjang, diapit tanda kurung siku atau kurung biasa. Nilai-nilai di dalam susunan tersebut dinamakan elemen matriks.',
                                'latex_formula' => 'A = \\begin{bmatrix} a_{11} & a_{12} & \\dots & a_{1n} \\ a_{21} & a_{22} & \\dots & a_{2n} \\ \\vdots & \\vdots & \\ddots & \\vdots \\ a_{m1} & a_{m2} & \\dots & a_{mn} \\end{bmatrix}',
                                'steps' => [
                                    0 => 'Baris berjalan secara mendatar dari kiri ke kanan (arah horizontal).',
                                    1 => 'Kolom berjalan secara tegak dari atas ke bawah (arah vertikal).',
                                    2 => 'Elemen dilambangkan aij, di mana i = posisi baris dan j = posisi kolom.',
                                    3 => 'Matriks biasanya diberi nama menggunakan huruf kapital tebal seperti A, B, X.',
                                ],
                                'note' => 'Letak posisi elemen tidak boleh dipertukarkan karena nilainya mewakili variabel tertentu.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Matriks A (Ordo 2×3)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Membaca Baris dan Kolom

Untuk memahami notasi elemen secara konkret, cermati matriks A berordo 2×3 di bawah ini yang memuat 2 baris dan 3 kolom.',
                                'latex_formula' => 'A = \\begin{bmatrix} 2 & -1 & 4 \\ 5 & 0 & 3 \\end{bmatrix}',
                                'steps' => [
                                    0 => 'Baris ke-1 memuat elemen: 2, -1, dan 4.',
                                    1 => 'Baris ke-2 memuat elemen: 5, 0, dan 3.',
                                    2 => 'Kolom ke-1 memuat elemen: 2 dan 5.',
                                    3 => 'Kolom ke-2 memuat elemen: -1 dan 0.',
                                    4 => 'Kolom ke-3 memuat elemen: 4 dan 3.',
                                ],
                                'note' => 'Jumlah seluruh elemen pada matriks adalah hasil kali baris × kolom (2 × 3 = 6 elemen).',
                            ],
                            2 => [
                                'title' => 'Penjelasan Elemen dan Ukuran Ordo',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Notasi Ordo m × n

Ukuran suatu matriks dinyatakan oleh ordonya: m × n (m menyatakan jumlah baris dan n menyatakan jumlah kolom).',
                                'latex_formula' => 'a_{12} = -1, \\quad a_{23} = 3, \\quad \\text{Ordo}(A) = 2 \\times 3',
                                'steps' => [
                                    0 => 'a12: elemen yang terletak pada pertemuan Baris ke-1 dan Kolom ke-2, yaitu -1.',
                                    1 => 'a23: elemen yang terletak pada pertemuan Baris ke-2 dan Kolom ke-3, yaitu 3.',
                                    2 => 'Matriks Persegi: matriks yang memiliki jumlah baris sama dengan jumlah kolom (m = n).',
                                    3 => 'Matriks Baris: matriks yang hanya memiliki 1 baris (1 × n).',
                                    4 => 'Matriks Kolom: matriks yang hanya memiliki 1 kolom (m × 1).',
                                ],
                                'note' => 'Dua matriks dikatakan sama jika dan hanya jika ordonya sama dan setiap elemen seletaknya bernilai identik.',
                            ],
                        ],
                    ],
                    1 => [
                        'name' => 'Operasi Matriks',
                        'slug' => 'operasi-matriks',
                        'description' => 'Penjumlahan, pengurangan, perkalian skalar, dan perkalian dua matriks.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Penjumlahan & Pengurangan',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Operasi Elemen Seletak

Dua matriks dapat dijumlahkan atau dikurangkan hanya jika keduanya memiliki ORDO YANG SAMA PERSIS. Operasi dilakukan dengan menjumlahkan atau mengurangkan elemen-elemen yang seletak posisinya.',
                                'latex_formula' => '\\begin{bmatrix} a & b \\ c & d \\end{bmatrix} \\pm \\begin{bmatrix} e & f \\ g & h \\end{bmatrix} = \\begin{bmatrix} a \\pm e & b \\pm f \\ c \\pm g & d \\pm h \\end{bmatrix}',
                                'steps' => [
                                    0 => 'Periksa apakah ordo kedua matriks identik (misal sama-sama 2×2).',
                                    1 => 'Operasikan elemen baris 1 kolom 1 dengan elemen baris 1 kolom 1.',
                                    2 => 'Lakukan hal yang sama untuk setiap posisi elemen lainnya.',
                                    3 => 'Penjumlahan matriks bersifat komutatif: A + B = B + A.',
                                ],
                                'note' => 'Matriks dengan ordo berbeda (misal 2×2 dan 2×3) TIDAK BISA dijumlahkan.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Perkalian Skalar & Perkalian Dua Matriks',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Aturan Baris Kali Kolom

Perkalian matriks A dan B hanya mungkin dilakukan jika jumlah kolom matriks pertama sama dengan jumlah baris matriks kedua. Elemen baris matriks kiri dikalikan dengan elemen kolom matriks kanan lalu dijumlahkan.',
                                'latex_formula' => '\\begin{bmatrix} a & b \\ c & d \\end{bmatrix} \\begin{bmatrix} e & f \\ g & h \\end{bmatrix} = \\begin{bmatrix} ae + bg & af + bh \\ ce + dg & cf + dh \\end{bmatrix}',
                                'steps' => [
                                    0 => 'Ordo hasil: Matriks (m × k) dikali Matriks (k × n) menghasilkan matriks berordo (m × n).',
                                    1 => 'Baris 1 Kolom 1 = (a × e) + (b × g).',
                                    2 => 'Baris 1 Kolom 2 = (a × f) + (b × h).',
                                    3 => 'Baris 2 Kolom 1 = (c × e) + (d × g).',
                                    4 => 'Baris 2 Kolom 2 = (c × f) + (d × h).',
                                ],
                                'note' => 'Perkalian matriks TIDAK bersifat komutatif: A × B ≠ B × A.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Transpose Matriks & Matriks Identitas',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Operasi Penukaran Baris Menjadi Kolom

Transpose matriks A (dilambangkan A^T) diperoleh dengan menukar elemen baris menjadi kolom. Matriks Identitas (I) bertindak seperti angka 1 dalam perkalian biasa.',
                                'latex_formula' => 'A = \\begin{bmatrix} a & b \\ c & d \\end{bmatrix} \\implies A^T = \\begin{bmatrix} a & c \\ b & d \\end{bmatrix}, \\quad A \\cdot I = I \\cdot A = A',
                                'steps' => [
                                    0 => 'Baris 1 pada A berubah menjadi Kolom 1 pada A^T.',
                                    1 => 'Baris 2 pada A berubah menjadi Kolom 2 pada A^T.',
                                    2 => 'Jika A = A^T, maka matriks A disebut matriks simetris.',
                                    3 => 'Sifat transpose: (A + B)^T = A^T + B^T dan (A × B)^T = B^T × A^T (posisi dibalik).',
                                ],
                                'note' => 'Matriks identitas I selalu berbentuk matriks persegi dengan diagonal utama bernilai 1 dan elemen lainnya 0.',
                            ],
                        ],
                    ],
                    2 => [
                        'name' => 'Determinan Matriks',
                        'slug' => 'determinan-matriks',
                        'description' => 'Langkah menghitung determinan matriks ordo 2×2 dan ordo 3×3 (Aturan Sarrus).',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Determinan Ordo 2×2',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Skalar Karakteristik Matriks Persegi

Determinan adalah sebuah nilai skalar tunggal yang dihitung dari elemen-elemen suatu matriks persegi. Untuk matriks ordo 2×2, determinan diperoleh dari selisih perkalian elemen diagonal utama dengan diagonal samping.',
                                'latex_formula' => '\\det(A) = |A| = \\begin{vmatrix} a & b \\ c & d \\end{vmatrix} = ad - bc',
                                'steps' => [
                                    0 => 'Diagonal utama adalah garis miring dari kiri atas ke kanan bawah: kalikan (a × d).',
                                    1 => 'Diagonal samping adalah garis miring dari kanan atas ke kiri bawah: kalikan (b × c).',
                                    2 => 'Kurangkan hasil diagonal utama dengan diagonal samping: ad - bc.',
                                ],
                                'note' => 'Gunakan garis tegak lurus lurus |A| untuk notasi determinan, bukan kurung siku.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Determinan Ordo 3×3 (Metode Sarrus)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Aturan Perkalian Diagonal Tiga Ordo

Metode Sarrus mempermudah perhitungan determinan matriks 3×3 dengan menyalin kolom ke-1 dan ke-2 di sebelah kanan matriks asal, lalu menjumlahkan hasil kali 3 diagonal utama dan mengurangkannya dengan 3 diagonal samping.',
                                'latex_formula' => '|A| = (a_{11}a_{22}a_{33} + a_{12}a_{23}a_{31} + a_{13}a_{21}a_{32}) - (a_{31}a_{22}a_{13} + a_{32}a_{23}a_{11} + a_{33}a_{21}a_{12})',
                                'steps' => [
                                    0 => 'Salin kolom 1 dan kolom 2 ke sisi kanan.',
                                    1 => 'Tarik 3 garis panah serong kanan bawah (diberi tanda plus +).',
                                    2 => 'Tarik 3 garis panah serong kiri bawah (diberi tanda minus -).',
                                    3 => 'Jumlahkan seluruh komponen positif dan kurangkan dengan seluruh komponen negatif.',
                                ],
                                'note' => 'Metode Sarrus tidak dapat dipakai untuk matriks ordo 4×4 ke atas (gunakan ekspansi kofaktor).',
                            ],
                            2 => [
                                'title' => 'Penjelasan Sifat-Sifat Determinan & Matriks Singular',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Kondisi Matriks Singular

Jika nilai determinan suatu matriks persegi sama dengan nol (|A| = 0), maka matriks tersebut dinamakan matriks singular. Matriks singular TIDAK MEMILIKI invers.',
                                'latex_formula' => '|A \\cdot B| = |A| \\cdot |B|, \\quad |A^T| = |A|, \\quad |A^{-1}| = \\frac{1}{|A|}',
                                'steps' => [
                                    0 => 'Determinan hasil kali sama dengan perkalian determinan: det(AB) = det(A) · det(B).',
                                    1 => 'Determinan matriks transpose sama dengan determinan aslinya: det(A^T) = det(A).',
                                    2 => 'Jika terdapat baris/kolom yang seluruh elemennya bernilai 0, maka det(A) = 0.',
                                    3 => 'Jika dua baris atau dua kolom bernilai sama atau sebanding, maka det(A) = 0.',
                                ],
                                'note' => 'Soal sering menanyakan: "Tentukan nilai k agar matriks berikut tidak memiliki invers" (artinya set determinan = 0).',
                            ],
                        ],
                    ],
                    3 => [
                        'name' => 'Invers Matriks',
                        'slug' => 'invers-matriks',
                        'description' => 'Menentukan matriks kebalikan dengan rumus adjoint dan determinan.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Matriks Invers',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Konsep Kebalikan Perkalian

Invers dari matriks persegi A (dilambangkan A⁻¹) adalah matriks yang jika dikalikan dengan matriks A akan menghasilkan matriks identitas I. Suatu matriks memiliki invers jika dan hanya jika determinannya bukan nol (matriks non-singular).',
                                'latex_formula' => 'A \\cdot A^{-1} = A^{-1} \\cdot A = I = \\begin{bmatrix} 1 & 0 \\ 0 & 1 \\end{bmatrix}',
                                'steps' => [
                                    0 => 'Cek nilai determinan |A|. Jika |A| = 0, invers tidak ada.',
                                    1 => 'Jika |A| ≠ 0, lanjutkan perhitungan dengan rumus adjoint.',
                                    2 => 'Invers bersifat unik (hanya ada satu kebalikan pasti).',
                                    3 => 'Sifat pembalikan ganda: (A⁻¹)⁻¹ = A.',
                                ],
                                'note' => 'Hanya matriks persegi (jumlah baris = jumlah kolom) yang berpeluang memiliki invers.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Rumus Invers Ordo 2×2',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Tukar Posisi dan Ubah Tanda

Untuk matriks 2×2, adjoint diperoleh dengan menukar tempat elemen pada diagonal utama dan mengubah tanda (mengalikan -1) elemen pada diagonal samping.',
                                'latex_formula' => 'A = \\begin{bmatrix} a & b \\ c & d \\end{bmatrix} \\implies A^{-1} = \\frac{1}{ad - bc} \\begin{bmatrix} d & -b \\ -c & a \\end{bmatrix}',
                                'steps' => [
                                    0 => 'Hitung nilai determinan det(A) = ad - bc.',
                                    1 => 'Tukar posisi elemen a dan d pada diagonal utama (d di kiri atas, a di kanan bawah).',
                                    2 => 'Ubah tanda b dan c menjadi -b dan -c pada diagonal samping.',
                                    3 => 'Kalikan matriks adjoint tersebut dengan skalar 1 / det(A).',
                                ],
                                'note' => 'Ingat: diagonal utama TUKAR POSISI, diagonal samping UBAH TANDA.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Menyelesaikan Persamaan Matriks AX = B',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Aplikasi Invers pada Sistem Persamaan

Karena matriks tidak mengenal operasi pembagian langsung, pencarian matriks variabel X dilakukan dengan mengalikan kedua ruas dengan matriks invers.',
                                'latex_formula' => '\\begin{aligned} A \\cdot X = B &\\implies X = A^{-1} \\cdot B \\ X \\cdot A = B &\\implies X = B \\cdot A^{-1} \\end{aligned}',
                                'steps' => [
                                    0 => 'Jika matriks koefisien A berada di sebelah KIRI variabel X: kalikan A⁻¹ dari sebelah KIRI ruas kanan: X = A⁻¹ B.',
                                    1 => 'Jika matriks koefisien A berada di sebelah KANAN variabel X: kalikan A⁻¹ dari sebelah KANAN ruas kanan: X = B A⁻¹.',
                                    2 => 'Sifat invers perkalian: (AB)⁻¹ = B⁻¹ A⁻¹ (posisi dibalik).',
                                ],
                                'note' => 'Jangan sampai terbalik: A⁻¹ B tidak sama dengan B A⁻¹.',
                            ],
                        ],
                    ],
                ],
            ],
            1 => [
                'name' => 'Transformasi Fungsi',
                'slug' => 'transformasi-fungsi',
                'description' => 'Translasi vertikal-horizontal, refleksi terhadap sumbu koordinat, dilatasi, dan rotasi.',
                'subtopics' => [
                    0 => [
                        'name' => 'Translasi Fungsi (Pergeseran)',
                        'slug' => 'translasi-fungsi',
                        'description' => 'Pergeseran kurva fungsi secara mendatar ke kiri/kanan dan secara tegak ke atas/bawah.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Translasi Grafik',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Pergeseran Posisi Kurva

Translasi adalah transformasi geometri yang menggeser seluruh titik pada kurva grafik fungsi sejauh jarak tertentu ke arah mendatar (horizontal) dan/atau tegak (vertikal) tanpa mengubah bentuk, ukuran, maupun orientasi grafik asalnya.',
                                'latex_formula' => 'T = \\begin{pmatrix} a \\ b \\end{pmatrix} \\implies y = f(x - a) + b',
                                'steps' => [
                                    0 => 'a menyatakan besar pergeseran searah sumbu X (horizontal).',
                                    1 => 'b menyatakan besar pergeseran searah sumbu Y (vertikal).',
                                    2 => 'Setiap titik asal (x, y) berpindah ke bayangan (x\', y\') = (x + a, y + b).',
                                ],
                                'note' => 'Perhatikan perbedaan tanda: pada persamaan fungsi, pergeseran horisontal a ditulis sebagai (x - a).',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Translasi Horisontal vs Vertikal',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Aturan Aljabar Pergeseran

Operasi penambahan/pengurangan di DALAM tanda fungsi f(x) mempengaruhi sumbu mendatar X, sedangkan di LUAR tanda fungsi f(x) mempengaruhi sumbu tegak Y.',
                                'latex_formula' => '\\begin{aligned} y = f(x - h) &\\implies \\text{Geser ke KANAN sejauh } h \\text{ satuan} \\ y = f(x + h) &\\implies \\text{Geser ke KIRI sejauh } h \\text{ satuan} \\ y = f(x) + k &\\implies \\text{Geser ke ATAS sejauh } k \\text{ satuan} \\ y = f(x) - k &\\implies \\text{Geser ke BAWAH sejauh } k \\text{ satuan} \\end{aligned}',
                                'steps' => [
                                    0 => 'f(x - 3): menggeser seluruh kurva 3 satuan ke arah kanan.',
                                    1 => 'f(x + 2): menggeser seluruh kurva 2 satuan ke arah kiri.',
                                    2 => 'f(x) + 4: menggeser seluruh kurva 4 satuan ke arah atas.',
                                    3 => 'f(x) - 5: menggeser seluruh kurva 5 satuan ke arah bawah.',
                                ],
                                'note' => 'Trik ingat: Pergeseran horisontal X selalu "berlawanan tanda" dengan aljabar kurvanya.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Vektor Translasi pada Titik Puncak Parabola',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Translasi Titik Kunci

Cara paling mudah membuat grafik hasil translasi adalah dengan memindahkan titik-titik kuncinya (seperti titik puncak parabola atau titik potong) menggunakan vektor translasi T.',
                                'latex_formula' => 'y = (x - 2)^2 + 3 \\quad \\longleftarrow \\quad y = x^2 \\text{ ditranslasi oleh } T = \\begin{pmatrix} 2 \\ 3 \\end{pmatrix}',
                                'steps' => [
                                    0 => 'Kurva dasar y = x² memiliki puncak di (0, 0).',
                                    1 => 'Dengan translasi T = (2, 3)^T, puncak baru berpindah ke (0 + 2, 0 + 3) = (2, 3).',
                                    2 => 'Sumbu simetri baru berubah menjadi x = 2.',
                                    3 => 'Bentuk bukaan kurva parabola tetap sama persis dengan kurva dasar.',
                                ],
                                'note' => 'Bentuk kanonik parabola y = a(x - h)² + k langsung menunjukkan puncak (h, k) hasil translasi.',
                            ],
                        ],
                    ],
                    1 => [
                        'name' => 'Refleksi dan Dilatasi Fungsi',
                        'slug' => 'refleksi-dan-dilatasi-fungsi',
                        'description' => 'Pencerminan terhadap sumbu koordinat serta peregangan dan pemampatan grafik fungsi.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Refleksi Sumbu X dan Sumbu Y',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Pencerminan Grafik Fungsi

Refleksi membalikkan kurva grafik terhadap suatu garis cermin acuan (sumbu X atau sumbu Y), menghasilkan bayangan cermin dengan bentuk yang kongruen namun orientasi terbalik.',
                                'latex_formula' => '\\begin{aligned} y = -f(x) &\\implies \\text{Refleksi terhadap Sumbu X (Vertikal)} \\ y = f(-x) &\\implies \\text{Refleksi terhadap Sumbu Y (Horizontal)} \\end{aligned}',
                                'steps' => [
                                    0 => 'Refleksi sumbu X: kalikan seluruh fungsi dengan minus, y = -f(x). Bagian atas sumbu X dibalik ke bawah, bagian bawah dibalik ke atas.',
                                    1 => 'Refleksi sumbu Y: ganti variabel x menjadi -x, y = f(-x). Kurva di sisi kanan sumbu Y dicerminkan ke kiri dan sebaliknya.',
                                    2 => 'Refleksi terhadap titik asal (0, 0): y = -f(-x).',
                                ],
                                'note' => 'Fungsi genap memenuhi f(-x) = f(x) (simetris terhadap sumbu Y), fungsi ganjil f(-x) = -f(x) (simetris titik pusat).',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Dilatasi (Peregangan & Pemampatan)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Penskalaan Ukuran Kurva

Dilatasi mengubah ukuran grafik menjadi lebih sempit, ramping, melebar, atau memipih berdasarkan faktor skala k.',
                                'latex_formula' => '\\begin{aligned} y = c \\cdot f(x) &\\implies \\text{Dilatasi Vertikal dengan faktor } c \\ y = f(k \\cdot x) &\\implies \\text{Dilatasi Horizontal dengan faktor } \\frac{1}{k} \\end{aligned}',
                                'steps' => [
                                    0 => 'Jika c > 1 pada y = c·f(x): kurva meregang (tertarik vertikal menjauhi sumbu X).',
                                    1 => 'Jika 0 < c < 1 pada y = c·f(x): kurva memipih (tertekan vertikal mendekati sumbu X).',
                                    2 => 'Jika k > 1 pada y = f(k·x): kurva memampat secara horizontal sebesar faktor 1/k.',
                                ],
                                'note' => 'Dilatasi vertikal menjaga titik potong sumbu X tetap berada di tempatnya.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Kombinasi Transformasi Beruntun',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Urutan Pengerjaan Transformasi

Ketika sebuah fungsi mengalami beberapa transformasi sekaligus (misal dilatasi disusul translasi), urutan operasi matematika wajib diperhatikan secara hierarkis.',
                                'latex_formula' => 'g(x) = a \\cdot f(b(x - h)) + k',
                                'steps' => [
                                    0 => 'Langkah 1: Lakukan peregangan/refleksi horizontal dengan faktor b.',
                                    1 => 'Langkah 2: Lakukan pergeseran (translasi) horizontal sejauh h.',
                                    2 => 'Langkah 3: Lakukan peregangan/refleksi vertikal dengan faktor a.',
                                    3 => 'Langkah 4: Lakukan pergeseran vertikal sejauh k.',
                                ],
                                'note' => 'Pastikan memfaktorkan koefisien x di dalam kurung sebelum membaca nilai pergeseran h.',
                            ],
                        ],
                    ],
                ],
            ],
            2 => [
                'name' => 'Biavariat',
                'slug' => 'bivariat',
                'description' => 'Analisis data dua variabel, diagram pencar (scatter plot), korelasi Pearson, dan garis regresi linear.',
                'subtopics' => [
                    0 => [
                        'name' => 'Diagram Pencar dan Korelasi',
                        'slug' => 'diagram-pencar-dan-korelasi',
                        'description' => 'Mengidentifikasi tren data, hubungan positif/negatif, dan koefisien korelasi Pearson.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Data Bivariat & Diagram Pencar',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Hubungan Antara Dua Variabel

Data bivariat adalah data yang terdiri dari pasangan dua variabel kuantitatif: variabel independen/bebas (X) dan variabel dependen/terikat (Y). Diagram pencar (scatter plot) menyajikan pasangan nilai (xi, yi) sebagai kumpulan titik koordinat untuk mengamati tren pola keterkaitan.',
                                'latex_formula' => '(x_1, y_1), (x_2, y_2), \\dots, (x_n, y_n)',
                                'steps' => [
                                    0 => 'Variabel X diletakkan pada sumbu horizontal (variabel penjelas / prediktor).',
                                    1 => 'Variabel Y diletakkan pada sumbu vertikal (variabel respon).',
                                    2 => 'Plot setiap pasangan data sebagai satu titik titik pada bidang.',
                                    3 => 'Amati apakah sebaran titik membentuk pola garis lurus, kurva melengkung, atau acak.',
                                ],
                                'note' => 'Diagram pencar adalah langkah visual pertama sebelum melakukan pemodelan matematika lanjut.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Tren Korelasi Positif, Negatif, & Nol',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Membaca Arah Hubungan Titik Data

Tren hubungan antara variabel X dan Y dapat dibedakan dari arah kemiringan sebaran titik pada diagram pencar.',
                                'latex_formula' => '\\begin{aligned} \\text{Korelasi Positif} &\\implies \\text{Titik condong naik dari kiri bawah ke kanan atas (X naik, Y naik)} \\ \\text{Korelasi Negatif} &\\implies \\text{Titik condong turun dari kiri atas ke kanan bawah (X naik, Y turun)} \\ \\text{Korelasi Nol} &\\implies \\text{Titik tersebar acak tanpa pola teratur} \\end{aligned}',
                                'steps' => [
                                    0 => 'Contoh korelasi positif: lama jam belajar (X) terhadap nilai ujian (Y).',
                                    1 => 'Contoh korelasi negatif: harga barang (X) terhadap jumlah permintaan konsumen (Y).',
                                    2 => 'Korelasi non-linear: titik membentuk pola parabola kurva U.',
                                ],
                                'note' => 'Korelasi hanya mengukur derajat asosiasi keeratan hubungan, BUKAN hubungan sebab-akibat (kausalitas).',
                            ],
                            2 => [
                                'title' => 'Penjelasan Koefisien Korelasi Pearson (r)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Mengukur Kekuatan Hubungan Linear

Koefisien korelasi Pearson (r) adalah ukuran numerik terstandarisasi yang mengukur kekuatan dan arah hubungan linear antara dua variabel pada rentang nilai dari -1 hingga +1.',
                                'latex_formula' => 'r = \\frac{n\\sum xy - (\\sum x)(\\sum y)}{\\sqrt{[n\\sum x^2 - (\\sum x)^2][n\\sum y^2 - (\\sum y)^2]}} \\quad (-1 \\leq r \\leq +1)',
                                'steps' => [
                                    0 => 'r = +1: korelasi linear positif sempurna (seluruh titik berada persis pada satu garis naik).',
                                    1 => '0,7 ≤ r < 1: hubungan linear positif sangat kuat.',
                                    2 => 'r = 0: tidak ada hubungan linear sama sekali.',
                                    3 => '-1 < r ≤ -0,7: hubungan linear negatif sangat kuat.',
                                    4 => 'r = -1: korelasi linear negatif sempurna.',
                                ],
                                'note' => 'Nilai r tidak memiliki satuan dan tidak terpengaruh oleh perubahan skala pengukuran variabel.',
                            ],
                        ],
                    ],
                    1 => [
                        'name' => 'Regresi Linear Sederhana',
                        'slug' => 'regresi-linear-sederhana',
                        'description' => 'Menentukan garis tren linear terbaik (metode kuadrat terkecil) untuk prediksi nilai.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Garis Best-Fit (Regresi)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Pemodelan Garis Prediksi

Garis regresi linear adalah garis lurus yang paling tepat mewakili tren sebaran data bivariat. Garis ini ditentukan menggunakan metode kuadrat terkecil (ordinary least squares) yang meminimalkan jumlah kuadrat jarak vertikal (residual/error) dari setiap titik data ke garis tersebut.',
                                'latex_formula' => '\\hat{y} = a + bx',
                                'steps' => [
                                    0 => 'ŷ (y topi) adalah nilai estimasi atau taksiran variabel Y.',
                                    1 => 'x adalah nilai variabel bebas yang dimasukkan.',
                                    2 => 'a adalah titik potong intersep pada sumbu Y (nilai ŷ saat x = 0).',
                                    3 => 'b adalah koefisien regresi atau gradien kemiringan garis.',
                                ],
                                'note' => 'Garis regresi kuadrat terkecil selalu melewati titik rata-rata koordinat (x̄, ȳ).',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Rumus Gradien b & Intersep a',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Menghitung Parameter Garis Regresi

Parameter b dan a dihitung dari data observasi sampel dengan formula turunan kuadrat terkecil.',
                                'latex_formula' => 'b = \\frac{n\\sum xy - (\\sum x)(\\sum y)}{n\\sum x^2 - (\\sum x)^2}, \\quad a = \\bar{y} - b\\bar{x} = \\frac{\\sum y - b\\sum x}{n}',
                                'steps' => [
                                    0 => 'Buat tabel bantu: kolom x, y, x², y², dan x·y.',
                                    1 => 'Jumlahkan masing-masing kolom untuk mendapatkan Σx, Σy, Σx², Σxy.',
                                    2 => 'Hitung nilai kemiringan b terlebih dahulu menggunakan rumus di atas.',
                                    3 => 'Hitung nilai rata-rata x̄ dan ȳ, lalu tentukan nilai intersep a = ȳ - b(x̄).',
                                    4 => 'Tuliskan persamaan akhir regresi: ŷ = a + bx.',
                                ],
                                'note' => 'Perhatikan penyebut b: memuat nΣx² - (Σx)², BUKAN nilai y.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Koefisien Determinasi R² & Interpolasi',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Evaluasi Akurasi Model Regresi

Koefisien determinasi R² (kuadrat dari r) menyatakan persentase variasi variabel Y yang dapat dijelaskan oleh variabel X melalui model regresi tersebut.',
                                'latex_formula' => 'R^2 = r^2 \\times 100\\%',
                                'steps' => [
                                    0 => 'Jika r = 0,9, maka R² = 0,81 (81% variasi Y disebabkan oleh X, 19% oleh faktor lain).',
                                    1 => 'Interpolasi: memprediksi nilai ŷ untuk nilai x yang masih berada di dalam rentang data sampel (akurat).',
                                    2 => 'Ekstrapolasi: memprediksi nilai ŷ untuk nilai x yang berada jauh di luar rentang data sampel (berisiko tinggi).',
                                ],
                                'note' => 'Hindari melakukan ekstrapolasi terlalu jauh karena tren belum tentu tetap linear di masa mendatang.',
                            ],
                        ],
                    ],
                ],
            ],
            3 => [
                'name' => 'Peluang',
                'slug' => 'peluang',
                'description' => 'Kaidah pencacahan, permutasi, kombinasi, peluang saling lepas, saling bebas, dan bersyarat.',
                'subtopics' => [
                    0 => [
                        'name' => 'Kaidah Pencacahan, Permutasi, dan Kombinasi',
                        'slug' => 'kaidah-pencacahan-permutasi-kombinasi',
                        'description' => 'Membedakan permasalahan urutan penting (permutasi) dan urutan diabaikan (kombinasi).',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Kaidah Pengisian Tempat & Faktorial',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Aturan Perkalian Pencacahan

Jika suatu kegiatan pertama dapat dilakukan dengan k1 cara berbeda, kegiatan kedua dengan k2 cara, dan seterusnya hingga kegiatan ke-n dengan kn cara, maka keseluruhan rangkaian kegiatan tersebut dapat dilakukan secara bersamaan dengan k1 × k2 × ... × kn cara.',
                                'latex_formula' => 'n! = n \\times (n - 1) \\times (n - 2) \\times \\dots \\times 2 \\times 1, \\quad 0! = 1',
                                'steps' => [
                                    0 => 'Metode aturan perkalian sering divisualisasikan dengan diagram pohon atau kotak pengisian tempat (filling slots).',
                                    1 => 'Notasi faktorial (!) adalah perkalian berurutan dari bilangan bulat positif n turun hingga 1.',
                                    2 => 'Definisi khusus kesepakatan matematis: nol faktorial 0! = 1.',
                                ],
                                'note' => 'Aturan perkalian digunakan untuk kegiatan yang dilakukan sekaligus/berurutan.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Permutasi (Urutan Diperhatikan)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Susunan Berurutan yang Berbeda

Permutasi adalah susunan r objek yang dipilih dari n objek berbeda dengan MEMPERHATIKAN URUTAN. Mengubah urutan akan menghasilkan hasil yang berbeda (AB ≠ BA), seperti penyusunan nomor antrean atau pemilihan jabatan juara 1, 2, 3.',
                                'latex_formula' => 'P(n, r) = {}_n P_r = \\frac{n!}{(n - r)!}, \\quad P_{\\text{siklis}} = (n - 1)!',
                                'steps' => [
                                    0 => 'n adalah total jumlah objek yang tersedia.',
                                    1 => 'r adalah jumlah objek yang dipilih dan disusun.',
                                    2 => 'Permutasi dengan unsur sama: P = n! / (k1! × k2! × ...).',
                                    3 => 'Permutasi siklis (melingkar mengelilingi meja bundar): P = (n - 1)!.',
                                ],
                                'note' => 'Kata kunci permutasi: memilih jabatan (ketua/sekretaris), susunan kata, kode sandi, antrean.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Kombinasi (Urutan Diabaikan)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Memilih Kelompok Tanpa Peringkat

Kombinasi adalah proses pemilihan r objek dari n objek yang ada TANPA MEMPERHATIKAN URUTAN. Pilihan {A, B} dianggap sama dengan {B, A}, seperti memilih delegasi tim perwakilan lomba atau mengambil bola dari kotak.',
                                'latex_formula' => 'C(n, r) = \\binom{n}{r} = \\frac{n!}{r!(n - r)!}',
                                'steps' => [
                                    0 => 'Karena urutan tidak diperhatikan, hasil pembagian faktorial dibagi lagi dengan r!.',
                                    1 => 'Sifat simetri kombinasi: C(n, r) = C(n, n - r). Contoh: C(10, 8) = C(10, 2) = 45.',
                                    2 => 'Kombinasi selalu bernilai lebih kecil atau sama dengan permutasi.',
                                    3 => 'P(n, r) = C(n, r) × r!.',
                                ],
                                'note' => 'Gunakan trik C(n, r) = C(n, n - r) untuk mempermudah perhitungan angka besar.',
                            ],
                        ],
                    ],
                    1 => [
                        'name' => 'Peluang Kejadian Majemuk',
                        'slug' => 'peluang-kejadian-majemuk',
                        'description' => 'Peluang gabungan kejadian saling lepas, saling bebas, dan peluang bersyarat.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Ruang Sampel & Peluang Teoritik',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Probabilitas Kejadian Klasik

Ruang sampel (S) adalah himpunan semua kemungkinan hasil yang dapat terjadi pada suatu percobaan acak. Peluang terjadinya suatu peristiwa A adalah rasio banyaknya anggota peristiwa n(A) terhadap total anggota ruang sampel n(S).',
                                'latex_formula' => 'P(A) = \\frac{n(A)}{n(S)}, \\quad 0 \\leq P(A) \\leq 1, \\quad P(A\') = 1 - P(A)',
                                'steps' => [
                                    0 => 'P(A) = 0: peristiwa mustahil (tidak mungkin terjadi).',
                                    1 => 'P(A) = 1: peristiwa pasti (pasti terjadi).',
                                    2 => 'A\' adalah komplemen kejadian A (kejadian bukan A).',
                                    3 => 'Frekuensi harapan: Fh(A) = n × P(A) di mana n adalah banyak percobaan.',
                                ],
                                'note' => 'Jumlah peluang suatu kejadian dan komplemennya selalu sama dengan 1.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Kejadian Saling Lepas vs Tidak Saling Lepas',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Operasi Gabungan \'ATAU\' (Union)

Dua kejadian disebut saling lepas jika keduanya tidak mungkin terjadi bersamaan (irisan kosong A ∩ B = ∅). Jika keduanya bisa terjadi bersamaan, maka peluang irisannya harus dikurangkan agar tidak dihitung ganda.',
                                'latex_formula' => '\\begin{aligned} P(A \\cup B) &= P(A) + P(B) \\quad &(\\text{Saling Lepas}) \\ P(A \\cup B) &= P(A) + P(B) - P(A \\cap B) \\quad &(\\text{Tidak Saling Lepas}) \\end{aligned}',
                                'steps' => [
                                    0 => 'Contoh saling lepas: melempar sebuah dadu, muncul mata dadu 2 ATAU mata dadu 5.',
                                    1 => 'Contoh tidak saling lepas: memilih kartu remi, terambil kartu As ATAU kartu bergambar Hati (karena ada kartu As Hati).',
                                    2 => 'Kata penghubung "ATAU" menandakan operasi gabungan penjumlahan.',
                                ],
                                'note' => 'Selalu periksa apakah ada irisan bersama sebelum langsung menjumlahkan peluang.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Kejadian Saling Bebas & Peluang Bersyarat',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Operasi Irisan \'DAN\' & Kondisi Prasyarat

Dua kejadian A dan B disebut saling bebas jika terjadinya peristiwa A tidak mempengaruhi peluang terjadinya peristiwa B. Peluang bersyarat P(A|B) adalah peluang A terjadi dengan syarat B sudah terjadi lebih dulu.',
                                'latex_formula' => 'P(A \\cap B) = P(A) \\cdot P(B) \\text{ (Saling Bebas)}, \\quad P(A|B) = \\frac{P(A \\cap B)}{P(B)} \\text{ (Bersyarat)}',
                                'steps' => [
                                    0 => 'Contoh saling bebas: melempar dua dadu sekaligus, dadu 1 muncul angka 3 DAN dadu 2 muncul angka 6.',
                                    1 => 'Kata penghubung "DAN" menandakan operasi perkalian peluang.',
                                    2 => 'Contoh bersyarat: mengambil 2 kelereng satu per satu TANPA PENGEMBALIAN (ruang sampel berkurang untuk pengambilan kedua).',
                                ],
                                'note' => 'Perhatikan apakah pengambilan dilakukan "dengan pengembalian" (bebas) atau "tanpa pengembalian" (bersyarat).',
                            ],
                        ],
                    ],
                ],
            ],
            4 => [
                'name' => 'Bunga Tunggal, Bunga Majemuk dan Anuitas',
                'slug' => 'bunga-dan-anuitas',
                'description' => 'Perhitungan matematika keuangan: bunga tunggal, bunga majemuk, nilai anuitas, dan tabel angsuran.',
                'subtopics' => [
                    0 => [
                        'name' => 'Bunga Tunggal dan Bunga Majemuk',
                        'slug' => 'bunga-tunggal-dan-bunga-majemuk',
                        'description' => 'Perbandingan akumulasi modal dengan bunga tetap vs bunga berbunga.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Bunga Finansial',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Kompensasi Jasa Keuangan

Bunga adalah imbalan jasa yang dibayarkan oleh peminjam atas dana yang dipinjam, atau kompensasi yang diperoleh penyimpan atas modal yang diinvestasikan. Berdasarkan metode perhitungannya, bunga dibedakan menjadi bunga tunggal dan bunga majemuk.',
                                'latex_formula' => 'B = M_0 \\cdot i \\cdot n',
                                'steps' => [
                                    0 => 'M0 adalah modal awal pokok simpanan atau pinjaman.',
                                    1 => 'i adalah tingkat suku bunga per periode (harus diubah ke desimal, misal 5% = 0,05).',
                                    2 => 'n adalah durasi jangka waktu penyimpanan.',
                                    3 => 'B adalah nominal total pertambahan bunga yang dihasilkan.',
                                ],
                                'note' => 'Satuan waktu n harus selaras dengan periode persentase bunga i (misal: per bulan atau per tahun).',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Bunga Tunggal vs Bunga Majemuk',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Pertumbuhan Linier vs Eksponensial

Pada bunga tunggal, dasar perhitungan bunga selalu modal awal M0. Pada bunga majemuk, bunga yang diperoleh di akhir periode ditambahkan ke modal menjadi saldo baru yang kembali menghasilkan bunga pada periode berikutnya (bunga berbunga).',
                                'latex_formula' => '\\begin{aligned} M_n &= M_0 (1 + n \\cdot i) \\quad &(\\text{Bunga Tunggal - Linier}) \\ M_n &= M_0 (1 + i)^n \\quad &(\\text{Bunga Majemuk - Eksponensial}) \\end{aligned}',
                                'steps' => [
                                    0 => 'Mn adalah modal akhir setelah n periode waktu.',
                                    1 => 'Bunga tunggal bertumbuh secara deret aritmetika (tambahan bunga konstan setiap periode).',
                                    2 => 'Bunga majemuk bertumbuh secara deret geometri (saldo akhir berlipat ganda semakin cepat).',
                                    3 => 'Dalam jangka panjang, bunga majemuk memberikan akumulasi dana yang jauh lebih besar.',
                                ],
                                'note' => 'Hampir seluruh produk perbankan modern dan investasi saham menggunakan sistem bunga majemuk.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Majemuk Periode Majemuk Lebih dari Sekali Setahun',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Konversi Periode Pembungaan

Jika suku bunga tahunan dibayarkan sebanyak m kali dalam setahun (misal semesteran m=2, triwulanan m=4, atau bulanan m=12), suku bunga dan jumlah periode harus disesuaikan.',
                                'latex_formula' => 'M_n = M_0 \\left(1 + \\frac{i}{m}\\right)^{m \\cdot t}',
                                'steps' => [
                                    0 => 'i adalah suku bunga per tahun (annual rate).',
                                    1 => 'm adalah frekuensi pemajemukan dalam 1 tahun.',
                                    2 => 't adalah lama tabungan dalam satuan tahun.',
                                    3 => 'Total periode pemangkatan menjadi n = m × t.',
                                ],
                                'note' => 'Semakin sering frekuensi pemajemukan m dalam setahun, semakin besar hasil akhir modal yang diperoleh.',
                            ],
                        ],
                    ],
                    1 => [
                        'name' => 'Anuitas dan Rencana Pelunasan',
                        'slug' => 'anuitas-dan-rencana-pelunasan',
                        'description' => 'Besar cicilan anuitas periodik, porsi angsuran pokok, dan porsi bunga.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Anuitas Pinjaman',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Pembayaran Cicilan Tetap Berkala

Anuitas (A) adalah sejumlah pembayaran berkala dengan nominal yang sama pada setiap interval waktu tertentu untuk melunasi suatu pinjaman modal. Setiap pembayaran anuitas terdiri dari dua komponen: angsuran pelunasan pokok (a) dan pembayaran bunga (b).',
                                'latex_formula' => 'A = a_k + b_k \\quad (\\text{Konstan pada setiap periode } k)',
                                'steps' => [
                                    0 => 'A adalah nilai nominal anuitas yang nilainya selalu tetap dari awal hingga akhir periode.',
                                    1 => 'ak adalah porsi angsuran pokok pada periode ke-k.',
                                    2 => 'bk adalah porsi pembayaran bunga pada periode ke-k.',
                                    3 => 'Seiring berjalannya waktu, porsi bunga (bk) akan terus mengecil karena sisa hutang berkurang, sedangkan porsi pokok (ak) akan semakin membesar.',
                                ],
                                'note' => 'Sistem KPR (Kredit Pemilikan Rumah) umumnya menggunakan perhitungan berbasis anuitas.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Rumus Nilai Anuitas A',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Menghitung Besar Cicilan Periodik

Besar cicilan anuitas A dihitung berdasarkan jumlah pinjaman awal M, suku bunga periodik i, dan jangka waktu cicilan n.',
                                'latex_formula' => 'A = \\frac{M \\cdot i}{1 - (1 + i)^{-n}} = M \\cdot \\left[\\frac{i(1+i)^n}{(1+i)^n - 1}\\right]',
                                'steps' => [
                                    0 => 'M = total plafon pinjaman awal.',
                                    1 => 'i = suku bunga per periode cicilan.',
                                    2 => 'n = total banyaknya kali pembayaran angsuran.',
                                    3 => 'Gunakan kalkulator eksponen untuk menghitung (1 + i)^(-n).',
                                ],
                                'note' => 'Pastikan i dan n dalam satuan periode yang sama (jika cicilan bulanan, gunakan bunga per bulan).',
                            ],
                            2 => [
                                'title' => 'Penjelasan Pertumbuhan Angsuran Pokok & Sisa Pinjaman',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Tabel Rencana Angsuran

Angsuran pokok pada periode pertama dihitung dari selisih anuitas dengan bunga pertama: a1 = A - b1. Angsuran pokok periode berikutnya bertumbuh menurut pola deret geometri dengan pengali (1 + i).',
                                'latex_formula' => 'b_1 = M \\cdot i, \\quad a_1 = A - b_1, \\quad a_k = a_1 (1 + i)^{k-1}, \\quad S_k = S_{k-1} - a_k',
                                'steps' => [
                                    0 => 'Bunga pertama b1 = M × i.',
                                    1 => 'Angsuran pertama a1 = A - b1.',
                                    2 => 'Angsuran ke-k: ak = a1 × (1 + i)^(k-1).',
                                    3 => 'Sisa pinjaman Sk berkurang tepat sebesar nilai angsuran pokok ak yang dibayarkan.',
                                    4 => 'Pada akhir periode ke-n, sisa pinjaman Sn harus sama dengan nol (lunas).',
                                ],
                                'note' => 'Sisa hutang hanya berkurang oleh porsi angsuran pokok ak, BUKAN oleh seluruh nilai anuitas A.',
                            ],
                        ],
                    ],
                ],
            ],
            5 => [
                'name' => 'Fungsi Invers',
                'slug' => 'fungsi-invers',
                'description' => 'Konsep fungsi satu-satu (bijektif), aljabar penentuan fungsi invers, dan rumus invers cepat pecahan aljabar.',
                'subtopics' => [
                    0 => [
                        'name' => 'Konsep dan Langkah Mencari Fungsi Invers',
                        'slug' => 'konsep-dan-langkah-fungsi-invers',
                        'description' => 'Syarat fungsi memiliki invers dan langkah baku mengubah y = f(x) menjadi x = f⁻¹(y).',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Fungsi Invers & Syarat Bijektif',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Fungsi Pembalik Arah Pemetaan

Jika fungsi f memetakan setiap anggota himpunan domain A ke kodomain B (f: A → B), maka fungsi invers f⁻¹ membalikkan pemetaan tersebut dari B kembali ke A (f⁻¹: B → A). Fungsi f memiliki fungsi invers jika dan hanya jika f adalah fungsi bijektif (injektif/satu-satu sekaligus surjektif/pada).',
                                'latex_formula' => 'f(x) = y \\iff f^{-1}(y) = x, \\quad (f \\circ f^{-1})(x) = (f^{-1} \\circ f)(x) = x',
                                'steps' => [
                                    0 => 'Domain dari f menjadi Range dari f⁻¹: D(f) = R(f⁻¹).',
                                    1 => 'Range dari f menjadi Domain dari f⁻¹: R(f) = D(f⁻¹).',
                                    2 => 'Komposisi fungsi dengan inversnya menghasilkan fungsi identitas I(x) = x.',
                                    3 => 'Uji garis horizontal: kurva f memiliki invers jika sembarang garis mendatar memotong kurva di maksimal 1 titik.',
                                ],
                                'note' => 'Simbol -1 pada f⁻¹ adalah lambang notasi invers, BUKAN pangkat matematika (f⁻¹(x) ≠ 1 / f(x)).',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Langkah Aljabar Mencari Invers Linear',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Prosedur 3 Langkah Baku

Untuk mencari rumus invers fungsi aljabar, kita mengubah ketergantungan variabel dengan menyatakan x sebagai fungsi dari y.',
                                'latex_formula' => 'f(x) = ax + b \\implies y = ax + b \\implies x = \\frac{y - b}{a} \\implies f^{-1}(x) = \\frac{x - b}{a}',
                                'steps' => [
                                    0 => 'Langkah 1: Ubah penulisan f(x) menjadi variabel y: y = f(x).',
                                    1 => 'Langkah 2: Lakukan manipulasi aljabar untuk memisahkan x sendirian di ruas kiri: x = g(y).',
                                    2 => 'Langkah 3: Ganti simbol x dengan f⁻¹(x), dan ganti variabel y pada ruas kanan menjadi x.',
                                ],
                                'note' => 'Contoh konkret: jika f(x) = 2x + 6, maka inversnya adalah f⁻¹(x) = (x - 6) / 2.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Sifat Geometris Refleksi Terhadap Garis y = x',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Cermin Simetri Diagonal Koordinat

Secara visual pada bidang Kartesius, grafik fungsi invers y = f⁻¹(x) merupakan hasil pencerminan langsung kurva fungsi asal y = f(x) terhadap garis diagonal lurus y = x.',
                                'latex_formula' => '(a, b) \\in f \\iff (b, a) \\in f^{-1}',
                                'steps' => [
                                    0 => 'Jika titik (a, b) dilewati kurva f(x), maka titik pasangan terbalik (b, a) pasti dilewati kurva f⁻¹(x).',
                                    1 => 'Titik potong antara kurva f(x) dengan inversnya f⁻¹(x) selalu berada tepat di atas garis y = x.',
                                    2 => 'Gradien garis singgung kurva invers adalah kebalikan dari gradien kurva asalnya.',
                                ],
                                'note' => 'Gunakan garis y = x untuk mengecek kebenaran sketsa grafik fungsi invers.',
                            ],
                        ],
                    ],
                    1 => [
                        'name' => 'Rumus Cepat Invers Pecahan Linear',
                        'slug' => 'rumus-cepat-invers-pecahan-linear',
                        'description' => 'Trik invers pecahan aljabar bentuk (ax + b) / (cx + d) serta invers fungsi kuadrat.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar & Trik Cepat Invers Rasional',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Rumus Pintar Pecahan Linear

Untuk fungsi rasional pecahan aljabar linear berderajat satu, invers dapat ditentukan secara instan dengan menukar posisi koefisien a (kiri atas) dan d (kanan bawah) serta membalik tandanya menjadi negatif.',
                                'latex_formula' => 'f(x) = \\frac{ax + b}{cx + d} \\implies f^{-1}(x) = \\frac{-dx + b}{cx - a} \\quad \\left(x \\neq \\frac{a}{c}\\right)',
                                'steps' => [
                                    0 => 'Pastikan posisi variabel x sudah rapi di sebelah kiri pembilang dan penyebut.',
                                    1 => 'Identifikasi: a (koefisien x atas), b (konstanta atas), c (koefisien x bawah), d (konstanta bawah).',
                                    2 => 'Tukar posisi a dan d lalu kalikan dengan minus (-1).',
                                    3 => 'Posisi dan tanda dari b dan c TETAP tidak berubah.',
                                ],
                                'note' => 'Trik ini menghemat waktu berharga saat mengerjakan ujian pilihan ganda.',
                            ],
                            1 => [
                                'title' => 'Contoh Penerapan Invers Pecahan Rasional',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Studi Kasus Perhitungan Cepat

Perhatikan contoh penerapan trik ini pada fungsi pecahan linear:',
                                'latex_formula' => 'f(x) = \\frac{3x - 5}{2x + 7} \\implies f^{-1}(x) = \\frac{-7x - 5}{2x - 3} = \\frac{7x + 5}{3 - 2x}',
                                'steps' => [
                                    0 => 'a = 3 dan d = 7.',
                                    1 => 'Tukar tempat dan beri tanda minus: posisi atas menjadi -7x, posisi bawah menjadi -3.',
                                    2 => 'b = -5 dan c = 2 tetap di tempatnya.',
                                    3 => 'Domain fungsi asal: x ≠ -7/2.',
                                    4 => 'Domain fungsi invers: x ≠ 3/2 (penyebut tidak boleh nol).',
                                ],
                                'note' => 'Selalu cantumkan syarat daerah asal domain penyebut ≠ 0.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Invers Fungsi Kuadrat dengan Pembatasan Domain',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Invers Kurva Parabola

Fungsi kuadrat menyeluruh bukan fungsi satu-satu (karena kurva parabola berbentuk simetris, ada dua nilai x berbeda yang menghasilkan y sama). Agar memiliki fungsi invers, daerah domainnya harus dibatasi setengah kurva (x ≥ xp atau x ≤ xp).',
                                'latex_formula' => 'f(x) = a(x - x_p)^2 + y_p \\implies f^{-1}(x) = x_p \\pm \\sqrt{\\frac{x - y_p}{a}}',
                                'steps' => [
                                    0 => 'Ubah bentuk kuadrat ax² + bx + c menjadi bentuk kuadrat sempurna a(x - xp)² + yp.',
                                    1 => 'Pindahkan yp ke ruas kiri dan bagi dengan a.',
                                    2 => 'Tarik tanda akar kuadrat di kedua ruas (±).',
                                    3 => 'Pilih tanda (+) jika domain awal x ≥ xp, atau pilih tanda (-) jika domain awal x ≤ xp.',
                                ],
                                'note' => 'Tanpa pembatasan domain, kurva kuadrat TIDAK MEMILIKI invers.',
                            ],
                        ],
                    ],
                ],
            ],
            6 => [
                'name' => 'Fungsi Komposisi',
                'slug' => 'fungsi-komposisi',
                'description' => 'Operasi penggabungan dua fungsi atau lebih, sifat-sifat komposisi, dan menentukan fungsi komponen.',
                'subtopics' => [
                    0 => [
                        'name' => 'Operasi dan Sifat Fungsi Komposisi',
                        'slug' => 'operasi-dan-sifat-fungsi-komposisi',
                        'description' => 'Konsep substitusi fungsi ke fungsi lain dan sifat non-komutatif.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Komposisi (f o g)(x)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Penggabungan Fungsi Bertahap

Fungsi komposisi adalah penggabungan operasi dua fungsi secara berurutan, di mana output (hasil) dari fungsi pertama dijadikan sebagai input (masukan) bagi fungsi kedua. Notasi bundaran (f ∘ g)(x) dibaca \'f bundaran g dari x\'.',
                                'latex_formula' => '(f \\circ g)(x) = f(g(x)), \\quad (g \\circ f)(x) = g(f(x))',
                                'steps' => [
                                    0 => 'Pada (f ∘ g)(x): fungsi g bekerja lebih dulu terhadap x, baru hasilnya dimasukkan ke fungsi f.',
                                    1 => 'Pada (g ∘ f)(x): fungsi f bekerja lebih dulu terhadap x, baru hasilnya dimasukkan ke fungsi g.',
                                    2 => 'Syarat komposisi terdefinisi: irisan Range g dengan Domain f tidak boleh kosong (Rg ∩ Df ≠ ∅).',
                                ],
                                'note' => 'Ingat prinsip kerja: kerjakan fungsi yang posisinya paling dekat dengan x terlebih dahulu.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Substitusi Bersusun Aljabar',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Langkah Substitusi Rumus Fungsi

Untuk menyusun rumus (f ∘ g)(x), gantikan SETIAP variabel x yang ada pada rumus f(x) dengan seluruh satu kesatuan rumus g(x).',
                                'latex_formula' => '\\text{Jika } f(x) = 2x + 1 \\text{ dan } g(x) = x^2 - 3 \\implies (f \\circ g)(x) = 2(x^2 - 3) + 1 = 2x^2 - 5',
                                'steps' => [
                                    0 => 'Tulis rumus luar: f(...) = 2(...) + 1.',
                                    1 => 'Masukkan rumus dalam ke titik-titik: 2(x² - 3) + 1.',
                                    2 => 'Buka kurung perkalian distributif: 2x² - 6 + 1.',
                                    3 => 'Sederhanakan suku sejenis: 2x² - 5.',
                                    4 => 'Bandingkan dengan (g ∘ f)(x) = (2x + 1)² - 3 = 4x² + 4x - 2 (hasilnya jelas berbeda!).',
                                ],
                                'note' => 'Komposisi fungsi TIDAK bersifat komutatif: (f ∘ g)(x) ≠ (g ∘ f)(x).',
                            ],
                            2 => [
                                'title' => 'Penjelasan Sifat Asosiatif & Elemen Identitas',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Aksioma Operasi Komposisi

Operasi komposisi tiga fungsi memiliki sifat asosiatif dalam pengelompokan kurung, serta memiliki fungsi identitas I(x) = x yang tidak mengubah fungsi asal.',
                                'latex_formula' => '\\left(f \\circ (g \\circ h)\\right)(x) = \\left((f \\circ g) \\circ h\\right)(x), \\quad (f \\circ I)(x) = (I \\circ f)(x) = f(x)',
                                'steps' => [
                                    0 => 'Sifat Asosiatif: pengelompokan urutan pengerjaan tidak mengubah hasil akhir selama urutan fungsi tetap.',
                                    1 => 'Fungsi Identitas I(x) = x: bertindak seperti angka 1 dalam perkalian bilangan.',
                                    2 => 'Komposisi dengan inversnya sendiri menghasilkan identitas: (f ∘ f⁻¹)(x) = x.',
                                ],
                                'note' => 'Meskipun tidak komutatif, sifat asosiatif sangat memudahkan pengerjaan komposisi tiga fungsi.',
                            ],
                        ],
                    ],
                    1 => [
                        'name' => 'Invers Fungsi Komposisi & Menentukan Komponen',
                        'slug' => 'invers-fungsi-komposisi-komponen',
                        'description' => 'Sifat kebalikan komposisi serta teknik pemisalan mencari fungsi g(x) jika (f o g)(x) diketahui.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Invers Komposisi',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Pembalikan Urutan Bundaran

Ketika membalikkan fungsi komposisi (mencari inversnya), urutan fungsi di dalamnya HARUS DIBALIK POSISINYA, analog seperti memakai kaus kaki dulu baru sepatu: ketika melepas, sepatu harus dilepas lebih dulu baru kaus kaki.',
                                'latex_formula' => '(f \\circ g)^{-1}(x) = (g^{-1} \\circ f^{-1})(x), \\quad (f \\circ g \\circ h)^{-1}(x) = (h^{-1} \\circ g^{-1} \\circ f^{-1})(x)',
                                'steps' => [
                                    0 => 'Invers dari (f ∘ g) adalah g⁻¹ bundaran f⁻¹ (posisi g pindah ke depan).',
                                    1 => 'Cari rumus invers f⁻¹(x) dan invers g⁻¹(x) secara terpisah.',
                                    2 => 'Komposisikan dengan memasukkan f⁻¹(x) ke dalam g⁻¹(x).',
                                    3 => 'Atau: cari terlebih dahulu rumus (f ∘ g)(x), lalu inverskan hasil akhirnya sekaligus.',
                                ],
                                'note' => 'Jangan lupa membalik urutan: (f ∘ g)⁻¹ BUKAN f⁻¹ ∘ g⁻¹.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Menentukan Fungsi Luar f(x)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Trik Pemisalan Variabel Tunggal u

Jika fungsi dalam g(x) dan hasil komposisi (f ∘ g)(x) diketahui, kita dapat menemukan rumus fungsi luar f(x) dengan memisalkan u = g(x).',
                                'latex_formula' => '\\text{Jika } g(x) = 2x - 3 \\text{ dan } (f \\circ g)(x) = 4x^2 + 1 \\implies \\text{Misalkan } u = 2x - 3 \\implies x = \\frac{u + 3}{2}',
                                'steps' => [
                                    0 => 'Tuliskan persamaan: f(g(x)) = Hasil.',
                                    1 => 'Ganti g(x) dengan variabel baru u: f(u).',
                                    2 => 'Ubah pemisalan u untuk menyatakan x dalam bentuk u: x = (u + 3)/2.',
                                    3 => 'Substitusikan bentuk x tersebut ke semua variabel x pada ruas kanan.',
                                    4 => 'Sederhanakan aljabar hingga didapat rumus f(u), lalu kembalikan u menjadi x.',
                                ],
                                'note' => 'Metode pemisalan u adalah metode paling aman untuk segala jenis tipe soal aljabar.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Menentukan Fungsi Dalam g(x)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Substitusi Langsung ke Fungsi Luar

Jika fungsi luar f(x) dan hasil komposisi (f ∘ g)(x) diketahui, mencari g(x) jauh lebih sederhana karena kita cukup mensubstitusikan g(x) ke rumus f(x).',
                                'latex_formula' => '\\text{Jika } f(x) = 3x + 5 \\text{ dan } (f \\circ g)(x) = 6x - 7 \\implies 3\\cdot g(x) + 5 = 6x - 7 \\implies g(x) = 2x - 4',
                                'steps' => [
                                    0 => 'Masukkan g(x) ke dalam variabel x pada fungsi luar f.',
                                    1 => 'Samakan dengan hasil fungsi komposisi yang diketahui.',
                                    2 => 'Pindahkan konstanta ke ruas kanan.',
                                    3 => 'Bagi dengan koefisien pengali hingga diperoleh g(x) sendirian.',
                                ],
                                'note' => 'Mencari fungsi dalam (g) tidak memerlukan pemisalan invers variabel.',
                            ],
                        ],
                    ],
                ],
            ],
            7 => [
                'name' => 'Bidang Geometri',
                'slug' => 'bidang-geometri',
                'description' => 'Dimensi tiga: kedudukan titik, garis, bidang pada kubus/balok, jarak titik ke garis, dan jarak ke bidang.',
                'subtopics' => [
                    0 => [
                        'name' => 'Kedudukan Titik, Garis, dan Bidang',
                        'slug' => 'kedudukan-titik-garis-dan-bidang',
                        'description' => 'Hubungan garis sejajar, berpotongan, bersilangan, dan tegak lurus dalam ruang 3 dimensi.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Aksioma Geometri Ruang 3D',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Objek Dasar Geometri Ruang

Geometri ruang mempelajari relasi spasial antara titik (berdimensi nol), garis (berdimensi satu), dan bidang datar (berdimensi dua) di dalam ruang 3 dimensi (berdimensi tiga). Sebuah bidang datar dapat ditentukan secara tunggal oleh: 3 titik tidak segaris, 1 garis dan 1 titik di luar garis, atau 2 garis yang berpotongan/sejajar.',
                                'latex_formula' => '\\text{Titik } \\in \\text{Garis}, \\quad \\text{Garis } \\subset \\text{Bidang}, \\quad \\text{Bidang } \\cap \\text{Bidang} = \\text{Garis}',
                                'steps' => [
                                    0 => 'Kedudukan titik terhadap garis: titik terletak PADA garis atau DI LUAR garis.',
                                    1 => 'Kedudukan titik terhadap bidang: titik terletak PADA bidang atau DI LUAR bidang.',
                                    2 => 'Perpotongan dua bidang datar selalu menghasilkan sebuah persekutuan GARIS LURUS.',
                                ],
                                'note' => 'Tiga titik sembarang yang segaris (kolinier) TIDAK DAPAT membentuk sebuah bidang datar.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Relasi Garis: Sejajar, Berpotongan, Bersilangan',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Tiga Posisi Relatif Dua Garis di Ruang

Di dalam ruang 3 dimensi terdapat satu hubungan garis khusus yang tidak pernah ada pada geometri datar, yaitu garis yang BERSILANGAN.',
                                'latex_formula' => '\\begin{aligned} \\text{Berpotongan} &\\implies \\text{Satu bidang, memiliki 1 titik temu persekutuan} \\ \\text{Sejajar} &\\implies \\text{Satu bidang, arah sama, tidak pernah bertemu} \\ \\text{Bersilangan} &\\implies \\text{BERBEDA BIDANG, tidak sejajar, dan tidak berpotongan} \\end{aligned}',
                                'steps' => [
                                    0 => 'Contoh pada kubus ABCD.EFGH dengan rusuk alas ABCD dan atap EFGH:',
                                    1 => 'Garis AB dan BC: BERPOTONGAN di titik B (pada bidang alas ABCD).',
                                    2 => 'Garis AB dan EF: SEJAJAR (pada bidang sisi depan ABFE).',
                                    3 => 'Garis AB dan CG: BERSILANGAN (AB di bidang alas, CG tegak di tiang belakang, tidak sebidang).',
                                ],
                                'note' => 'Garis bersilangan adalah karakteristik murni geometri dimensi tiga.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Komponen Kubus: Diagonal Sisi & Diagonal Ruang',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Rumus Cepat Panjang pada Kubus

Untuk kubus beraturan dengan panjang rusuk s, panjang diagonal bidang dan diagonal ruang dapat dihitung instan menggunakan kaidah Phytagoras ruang.',
                                'latex_formula' => '\\text{Diagonal Sisi} = s\\sqrt{2}, \\quad \\text{Diagonal Ruang} = s\\sqrt{3}, \\quad \\text{Luas Bidang Diagonal} = s^2\\sqrt{2}',
                                'steps' => [
                                    0 => 'Kubus memiliki 6 bidang sisi persegi kongruen.',
                                    1 => 'Kubus memiliki 12 diagonal bidang (panjang tiap diagonal sisi = s√2, contoh: AC, BD, AF).',
                                    2 => 'Kubus memiliki 4 diagonal ruang (panjang tiap diagonal ruang = s√3, contoh: AG, BH, CE, DF).',
                                    3 => 'Kubus memiliki 6 bidang diagonal berbentuk persegi panjang seluas s²√2 (contoh: ACGE, BDHF).',
                                ],
                                'note' => 'Hafalkan rumus s√2 dan s√3 untuk memangkas waktu pengerjaan soal kubus.',
                            ],
                        ],
                    ],
                    1 => [
                        'name' => 'Jarak Titik ke Garis dan Bidang',
                        'slug' => 'jarak-titik-ke-garis-dan-bidang',
                        'description' => 'Teknik proyeksi tegak lurus dan rumus luas segitiga untuk menghitung jarak terpendek.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Jarak Terpendek (Tegak Lurus)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Prinsip Proyeksi Ortogonal

Jarak antara dua objek geometri (titik ke garis, titik ke bidang, atau garis ke bidang) selalu didefinisikan sebagai panjang ruas garis terpendek yang ditarik secara TEGAK LURUS (sudut 90°) dari titik proyeksi ke sasaran target.',
                                'latex_formula' => 'd(P, g) = |P P\'| \\quad \\text{dengan } P P\' \\perp g',
                                'steps' => [
                                    0 => 'P\' adalah titik proyeksi dari P pada garis g.',
                                    1 => 'Garis PP\' wajib tegak lurus terhadap garis g.',
                                    2 => 'Segitiga bantu selalu digunakan untuk mengisolasi posisi titik dan garis sasaran.',
                                ],
                                'note' => 'Jarak tidak pernah diukur secara miring.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Jarak Titik ke Garis via Luas Segitiga',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Metode Kesamaan Luas Dua Sisi

Cara paling ampuh menghitung jarak titik ke garis adalah membentuk segitiga bantu, lalu memanfaatkan kesamaan perhitungan luas segitiga dengan dua alas dan dua tinggi berbeda.',
                                'latex_formula' => 'L_{\\triangle} = \\frac{1}{2} \\cdot a_1 \\cdot t_1 = \\frac{1}{2} \\cdot a_2 \\cdot t_2 \\implies t_2 = \\frac{a_1 \\cdot t_1}{a_2}',
                                'steps' => [
                                    0 => 'Hubungkan titik target P dengan kedua ujung ruas garis AB membentuk segitiga PAB.',
                                    1 => 'Hitung panjang ketiga sisi segitiga (PA, PB, dan AB) menggunakan dalil Phytagoras.',
                                    2 => 'Jika segitiga siku-siku di P: Luas = ½ × PA × PB = ½ × AB × t => t = (PA × PB) / AB.',
                                    3 => 'Jika segitiga sama kaki/sama sisi: proyeksi titik P jatuh tepat di tengah-tengah garis AB.',
                                ],
                                'note' => 'Metode luas segitiga menghilangkan kebutuhan menghitung sudut trigonometri rumit.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Jarak Titik ke Bidang pada Kubus',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Garis Menembus Bidang Tegak Lurus

Sebuah garis tegak lurus terhadap bidang jika dan hanya jika garis tersebut tegak lurus terhadap minimal dua garis berpotongan yang terletak pada bidang tersebut.',
                                'latex_formula' => 'd(E, \\text{Bidang } BDG) = \\frac{2}{3} \\cdot \\text{Diagonal Ruang} = \\frac{2}{3}s\\sqrt{3}',
                                'steps' => [
                                    0 => 'Buat bidang perantara yang memuat titik dan tegak lurus bidang sasaran.',
                                    1 => 'Cari garis potong persekutuan antara kedua bidang.',
                                    2 => 'Proyeksikan titik tegak lurus ke garis persekutuan tersebut.',
                                    3 => 'Trik klasik kubus: jarak titik sudut dekat ke bidang diagonal adalah ⅓ s√3, sedangkan dari sudut jauh adalah ⅔ s√3.',
                                ],
                                'note' => 'Trik ⅓ s√3 dan ⅔ s√3 diagonal ruang sangat sering muncul pada ujian kelulusan dan seleksi PTN.',
                            ],
                        ],
                    ],
                ],
            ],
            8 => [
                'name' => 'Lingkaran',
                'slug' => 'lingkaran',
                'description' => 'Persamaan lingkaran pusat (0,0) dan (a,b), bentuk umum, kedudukan titik/garis, dan persamaan garis singgung.',
                'subtopics' => [
                    0 => [
                        'name' => 'Persamaan Lingkaran Pusat (a,b)',
                        'slug' => 'persamaan-lingkaran-pusat-ab',
                        'description' => 'Bentuk baku, bentuk umum, serta cara menentukan titik pusat dan panjang jari-jari.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Tempat Kedudukan Titik & Pusat (0,0)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Definisi Geometris Lingkaran

Lingkaran adalah tempat kedudukan titik-titik pada bidang datar yang berjarak sama (konstan) terhadap sebuah titik acuan tertentu yang disebut titik pusat lingkaran. Jarak konstan tersebut dinamakan jari-jari (radius r). Berdasarkan dalil Phytagoras x² + y² = r², diperoleh persamaan lingkaran paling mendasar.',
                                'latex_formula' => 'x^2 + y^2 = r^2 \\quad (\\text{Pusat di } O(0,0) \\text{ dan Jari-jari } r)',
                                'steps' => [
                                    0 => 'Pusat lingkaran berada pada titik asal koordinat (0, 0).',
                                    1 => 'r adalah panjang jari-jari lingkaran (r > 0).',
                                    2 => 'Setiap titik (x, y) yang berjarak r dari pusat pasti memenuhi x² + y² = r².',
                                    3 => 'Contoh: lingkaran dengan pusat (0,0) dan jari-jari 5 memiliki persamaan x² + y² = 25.',
                                ],
                                'note' => 'Jika koefisien x² dan y² sama dan bertanda positif (misal 3x² + 3y² = 27), bagi dulu dengan 3 menjadi x² + y² = 9.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Baku Lingkaran Pusat (a, b)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Translasi Pusat Lingkaran

Jika pusat lingkaran digeser dari (0,0) ke koordinat titik P(a, b), maka berdasarkan translasi koordinat mendatar sejauh a dan tegak sejauh b, persamaan lingkaran berubah menjadi bentuk baku kanonik.',
                                'latex_formula' => '(x - a)^2 + (y - b)^2 = r^2',
                                'steps' => [
                                    0 => 'Titik Pusat lingkaran berada pada koordinat (a, b).',
                                    1 => 'Panjang jari-jari lingkaran adalah r = √r².',
                                    2 => 'Contoh: persamaan (x - 3)² + (y + 4)² = 36 memiliki pusat di (3, -4) dan jari-jari r = √36 = 6.',
                                    3 => 'Perhatikan tanda kurung: (y + 4) berarti ordinat pusat b adalah -4.',
                                ],
                                'note' => 'Hati-hati dengan tanda negatif: (x - a) berarti pusat absis bernilai positif +a.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Bentuk Umum Persamaan Lingkaran',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Menemukan Pusat dan Jari-Jari dari Bentuk Terbuka

Bentuk umum persamaan lingkaran diperoleh dengan menjabarkan kuadrat (x - a)² + (y - b)² = r² menjadi polinomial berderajat dua terbuka.',
                                'latex_formula' => 'x^2 + y^2 + Ax + By + C = 0 \\implies \\text{Pusat } P\\left(-\\frac{A}{2}, -\\frac{B}{2}\\right), \\quad r = \\sqrt{\\left(\\frac{A}{2}\\right)^2 + \\left(\\frac{B}{2}\\right)^2 - C}',
                                'steps' => [
                                    0 => 'Pastikan koefisien x² dan y² sudah bernilai 1. Jika belum, bagi seluruh suku dengan koefisien tersebut.',
                                    1 => 'Titik Pusat P = (-½A, -½B).',
                                    2 => 'Panjang jari-jari r = √[(-½A)² + (-½B)² - C].',
                                    3 => 'Jika nilai di dalam akar r > 0: lingkaran nyata.',
                                    4 => 'Jika nilai di dalam akar r = 0: lingkaran titik (radius nol).',
                                    5 => 'Jika nilai di dalam akar r < 0: lingkaran imajiner (tidak ada wujud pada bidang real).',
                                ],
                                'note' => 'Trik cepat: bagi koefisien A dan B dengan -2 untuk langsung mendapatkan koordinat pusat (a, b).',
                            ],
                        ],
                    ],
                    1 => [
                        'name' => 'Garis Singgung Lingkaran',
                        'slug' => 'garis-singgung-lingkaran',
                        'description' => 'Persamaan garis singgung melalui titik pada lingkaran dan dengan gradien kemiringan m.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar & Kedudukan Garis Terhadap Lingkaran',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Garis Singgung Memotong di Tepat Satu Titik

Garis singgung lingkaran adalah garis lurus yang memotong kurva lingkaran di tepat SATU titik persekutuan dan selalu berposisi TEGAK LURUS (sudut 90°) dengan ruas jari-jari yang ditarik ke titik singgung tersebut.',
                                'latex_formula' => 'D = b^2 - 4ac \\implies D = 0 \\quad (\\text{Syarat Menyinggung})',
                                'steps' => [
                                    0 => 'Substitusikan persamaan garis y = mx + c ke persamaan lingkaran sehingga membentuk persamaan kuadrat dalam x.',
                                    1 => 'Hitung nilai diskriminan D:',
                                    2 => 'D > 0: garis memotong lingkaran di DUA titik berbeda.',
                                    3 => 'D = 0: garis MENYINGGUNG lingkaran tepat di SATU titik.',
                                    4 => 'D < 0: garis berada di luar dan TIDAK MEMOTONG lingkaran.',
                                ],
                                'note' => 'Jarak titik pusat lingkaran ke garis singgung selalu persis sama dengan panjang jari-jari r.',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Rumus Garis Singgung Melalui Titik Singgung (Bagi Adil)',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Metode Aturan Bagi Adil

Jika titik T(x1, y1) terletak PERSIS PADA lingkaran, persamaan garis singgung di titik tersebut dapat langsung ditulis dengan memecah suku kuadrat menjadi perkalian variabel.',
                                'latex_formula' => '\\begin{aligned} x^2 + y^2 = r^2 &\\implies x_1 x + y_1 y = r^2 \\ (x - a)^2 + (y - b)^2 = r^2 &\\implies (x_1 - a)(x - a) + (y_1 - b)(y - b) = r^2 \\end{aligned}',
                                'steps' => [
                                    0 => 'Ganti x² menjadi (x1 · x).',
                                    1 => 'Ganti y² menjadi (y1 · y).',
                                    2 => 'Ganti (x - a)² menjadi (x1 - a)(x - a).',
                                    3 => 'Ganti suku linear Ax menjadi ½ A (x + x1).',
                                    4 => 'Ganti suku linear By menjadi ½ B (y + y1).',
                                ],
                                'note' => 'Pastikan terlebih dahulu bahwa titik (x1, y1) memang benar terletak PADA lingkaran (substitusi titik menghasilkan r²).',
                            ],
                            2 => [
                                'title' => 'Penjelasan Garis Singgung dengan Kemiringan Gradien m',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Dua Garis Singgung Sejajar Bergradien m

Jika kemiringan garis singgung (gradien m) diketahui, maka akan selalu ada DUA buah garis singgung yang saling sejajar di kedua sisi lingkaran.',
                                'latex_formula' => 'y - b = m(x - a) \\pm r\\sqrt{1 + m^2}',
                                'steps' => [
                                    0 => 'Tentukan koordinat pusat lingkaran (a, b) dan panjang jari-jari r.',
                                    1 => 'Tentukan nilai gradien m dari informasi soal.',
                                    2 => 'Jika garis singgung SEJAJAR garis y = m1 x + c: maka m = m1.',
                                    3 => 'Jika garis singgung TEGAK LURUS garis y = m1 x + c: maka m = -1 / m1.',
                                    4 => 'Tanda plus-minus (±) menghasilkan dua persamaan garis singgung yang terpisah.',
                                ],
                                'note' => 'Hafalkan rumus r√(1 + m²) karena sangat sering diujikan dalam tes standar nasional.',
                            ],
                        ],
                    ],
                ],
            ],
            9 => [
                'name' => 'Fungsi Trigonometri',
                'slug' => 'fungsi-trigonometri',
                'description' => 'Grafik gelombang sinus/cosinus, amplitudo, periode, serta menyelesaikan persamaan trigonometri sederhana.',
                'subtopics' => [
                    0 => [
                        'name' => 'Grafik dan Karakteristik Gelombang Trigonometri',
                        'slug' => 'grafik-gelombang-trigonometri',
                        'description' => 'Menentukan nilai maksimum, minimum, amplitudo, dan periode fungsi bentuk f(x) = A sin(k(x - c)) + d.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Grafik Gelombang Sinus dan Cosinus',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Gelombang Harmonik Periodik

Grafik fungsi trigonometri sinus dan kosinus membentuk kurva gelombang kontinu berulang (osilasi periodik). Gelombang dasar sinus dimulai dari titik nol (0,0) lalu naik ke puncak, sedangkan gelombang kosinus dimulai dari titik puncak tertingginya pada sumbu Y.',
                                'latex_formula' => 'y = \\sin x \\quad (T = 360^\\circ, \\, \\text{Amp} = 1), \\quad y = \\cos x \\quad (T = 360^\\circ, \\, \\text{Amp} = 1)',
                                'steps' => [
                                    0 => 'Periode (T): panjang satu putaran gelombang penuh (satu bukit dan satu lembah) = 360° atau 2π radian.',
                                    1 => 'Amplitudo: simpangan terjauh dari garis kesetimbangan = 1.',
                                    2 => 'Nilai maksimum dasar = +1 (terjadi saat x = 90° pada sin, x = 0° pada cos).',
                                    3 => 'Nilai minimum dasar = -1 (terjadi saat x = 270° pada sin, x = 180° pada cos).',
                                ],
                                'note' => 'Grafik tangen berbeda sendiri: memiliki asimtot tegak tak terhingga dan periodenya hanya 180° (π).',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Parameter Transformasi Gelombang',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Pengaruh Parameter A, k, c, dan d

Bentuk umum gelombang trigonometri memuat konstanta-konstanta yang mengubah tinggi gelombang, kerapatan frekuensi, serta pergeserannya.',
                                'latex_formula' => 'y = A \\sin(k(x \\pm \\alpha)) + c \\implies \\text{Amplitudo} = |A|, \\quad \\text{Periode } T = \\frac{360^\\circ}{|k|} = \\frac{2\\pi}{|k|}',
                                'steps' => [
                                    0 => '|A| mengontrol amplitudo tinggi puncak gelombang.',
                                    1 => 'k mengontrol frekuensi/banyaknya gelombang dalam 360°. Periode T = 360° / k.',
                                    2 => 'α mengontrol pergeseran fase horizontal (ke kiri jika +α, ke kanan jika -α).',
                                    3 => 'c mengontrol pergeseran posisi garis kesetimbangan secara vertikal naik/turun.',
                                ],
                                'note' => 'Jika k bernilai 2, berarti ada 2 gelombang penuh dalam 360°, sehingga panjang 1 gelombang T = 180°.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Menentukan Nilai Maksimum dan Minimum',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Nilai Puncak Tertinggi dan Terendah

Karena nilai fungsi sinus dan kosinus murni selalu terikat pada rentang interval [-1, +1], nilai optimum fungsi trigonometri tergeser dapat ditentukan secara langsung tanpa bantuan turunan kalkulus.',
                                'latex_formula' => 'y_{\\max} = |A| + c, \\quad y_{\\min} = -|A| + c',
                                'steps' => [
                                    0 => 'Nilai maksimum tercapai ketika nilai sin atau cos bernilai +1: y = |A|(1) + c = |A| + c.',
                                    1 => 'Nilai minimum tercapai ketika nilai sin atau cos bernilai -1: y = |A|(-1) + c = -|A| + c.',
                                    2 => 'Contoh: f(x) = 3 sin(2x - 30°) + 5.',
                                    3 => 'Amplitudo = 3, Nilai Maksimum = 3 + 5 = 8, Nilai Minimum = -3 + 5 = 2.',
                                ],
                                'note' => 'Amplitudo selalu bernilai mutlak positif (|A| > 0).',
                            ],
                        ],
                    ],
                    1 => [
                        'name' => 'Persamaan Trigonometri Sederhana',
                        'slug' => 'persamaan-trigonometri-sederhana',
                        'description' => 'Menentukan himpunan penyelesaian sudut persamaan sin, cos, dan tan dengan interval tertentu.',
                        'slides' => [
                            0 => [
                                'title' => 'Definisi Dasar Periodisitas Persamaan Sudut',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Solusi Berulang Tak Terhingga

Karena fungsi trigonometri berulang secara periodik setiap satu putaran lingkaran, persamaan trigonometri memiliki tak hingga banyak penyelesaian sudut. Untuk itu, penyelesaian dinyatakan dengan konstanta bilangan bulat k (k = 0, ±1, ±2, ...) pada interval batas tertentu yang diminta soal.',
                                'latex_formula' => 'k \\in \\mathbb{Z} = \\{\\dots, -2, -1, 0, 1, 2, \\dots\\}',
                                'steps' => [
                                    0 => 'Ubah persamaan trigonometri menjadi bentuk kanonik: sin x = sin α, cos x = cos α, atau tan x = tan α.',
                                    1 => 'Cari nilai sudut lancip acuan α di Kuadran I.',
                                    2 => 'Terapkan rumus penyelesaian berdasarkan jenis fungsi trigonometrinya.',
                                    3 => 'Ujikan nilai k = 0, 1, 2, ... dan pilih sudut yang masuk dalam rentang batas soal.',
                                ],
                                'note' => 'Selalu periksa apakah batas interval soal dalam satuan derajat (0° ≤ x ≤ 360°) atau radian (0 ≤ x ≤ 2π).',
                            ],
                            1 => [
                                'title' => 'Contoh Bentuk Rumus Penyelesaian Sinus dan Kosinus',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Dua Cabang Kuadran Positif

Persamaan sinus memiliki dua cabang sudut (Kuadran I dan Kuadran II), sedangkan persamaan kosinus memiliki dua cabang sudut (Kuadran I dan Kuadran IV).',
                                'latex_formula' => '\\begin{aligned} \\sin x = \\sin \\alpha &\\implies \\begin{cases} x = \\alpha + k \\cdot 360^\\circ \\ x = (180^\\circ - \\alpha) + k \\cdot 360^\\circ \\end{cases} \\ \\cos x = \\cos \\alpha &\\implies \\begin{cases} x = \\alpha + k \\cdot 360^\\circ \\ x = -\\alpha + k \\cdot 360^\\circ \\end{cases} \\end{aligned}',
                                'steps' => [
                                    0 => 'Cabang 1 Sinus: x = α + k · 360°.',
                                    1 => 'Cabang 2 Sinus: x = (180° - α) + k · 360° (karena sin positif di Kuadran II).',
                                    2 => 'Cabang 1 Cosinus: x = α + k · 360°.',
                                    3 => 'Cabang 2 Cosinus: x = -α + k · 360° (karena cos positif di Kuadran IV dan cos(-α) = cos α).',
                                ],
                                'note' => 'Kedua cabang wajib dicari seluruh himpunan penyelesaiannya.',
                            ],
                            2 => [
                                'title' => 'Penjelasan Rumus Penyelesaian Tangen',
                                'type' => 'teks-ilustrasi',
                                'content' => 'Persamaan Tangen Cukup Satu Cabang

Karena periode dasar grafik tangen adalah 180° (bukan 360°), rumus persamaan tangen jauh lebih ringkas dan hanya memiliki SATU cabang penyelesaian.',
                                'latex_formula' => '\\tan x = \\tan \\alpha \\implies x = \\alpha + k \\cdot 180^\\circ \\quad (k \\in \\mathbb{Z})',
                                'steps' => [
                                    0 => 'Ubah persamaan ke bentuk tan x = tan α.',
                                    1 => 'Gunakan rumus tunggal: x = α + k · 180°.',
                                    2 => 'Masukkan k = 0 menghasilkan sudut x = α.',
                                    3 => 'Masukkan k = 1 menghasilkan sudut x = α + 180° (otomatis berada di Kuadran III di mana tan juga positif).',
                                    4 => 'Masukkan k = 2 dan seterusnya hingga melampaui batas atas interval.',
                                ],
                                'note' => 'Hati-hati pengali k pada tangen adalah 180°, BUKAN 360°.',
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $this->seedSubjectsAndSlides($kelasX->id, $subjectsDataX);
        $this->seedSubjectsAndSlides($kelasXi->id, $subjectsDataXi);
    }

    private function seedSubjectsAndSlides(int $classId, array $subjects): void
    {
        foreach ($subjects as $subjectOrder => $subjectData) {
            $subject = Subject::create([
                'class_id' => $classId,
                'name' => $subjectData['name'],
                'slug' => $subjectData['slug'],
                'description' => $subjectData['description'],
                'icon' => null,
                'sort_order' => $subjectOrder + 1,
                'quiz_url' => null,
            ]);

            foreach ($subjectData['subtopics'] as $subOrder => $subData) {
                $subtopic = Subtopic::create([
                    'subject_id' => $subject->id,
                    'name' => $subData['name'],
                    'slug' => $subData['slug'],
                    'description' => $subData['description'],
                    'icon' => null,
                    'sort_order' => $subOrder + 1,
                ]);

                foreach ($subData['slides'] as $slideOrder => $slideData) {
                    Slide::create([
                        'subtopic_id' => $subtopic->id,
                        'title' => $slideData['title'],
                        'type' => $slideData['type'] ?? 'teks-ilustrasi',
                        'content' => $slideData['content'],
                        'steps' => $slideData['steps'] ?? null,
                        'note' => $slideData['note'] ?? null,
                        'status' => 'published',
                        'sort_order' => $slideOrder + 1,
                    ]);
                }
            }
        }
    }
}
