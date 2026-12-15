<?php

namespace Database\Seeders;

use App\Models\Pelatihan;
use Illuminate\Database\Seeder;

class PelatihanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'tema'     => 'Dasar Laravel untuk Pemula',
                'mentor'   => 'Rizky Pratama',
                'platform' => 'Zoom',
                'waktu'    => '2026-12-21 09:00:00',
                'gambar'   => 'pelatihan/laravel-pemula.jpg',
                'deskripsi' => 'Laravel adalah framework PHP open source yang menggunakan pola MVC (Model, View, Controller) untuk membangun aplikasi web secara terstruktur dan cepat. Framework berarti kumpulan kode siap pakai, sehingga pengembang tidak perlu menulis semuanya dari nol. Pelatihan ini mengenalkan konsep dasar Laravel kepada peserta yang baru mulai, dari instalasi sampai membuat aplikasi sederhana.',
                'materi' => implode("\n", [
                    'Pengenalan konsep MVC dan struktur folder Laravel',
                    'Instalasi Laravel dengan Composer',
                    'Routing, Controller, dan Blade Template',
                    'Migration dan Eloquent ORM',
                    'Membuat fitur CRUD sederhana',
                ]),
                'manfaat' => implode("\n", [
                    'Memahami cara kerja framework web modern',
                    'Mampu membangun aplikasi CRUD sendiri',
                    'Menjadi bekal untuk karier sebagai web developer',
                ]),
            ],
            [
                'tema'     => 'UI/UX Design dengan Figma',
                'mentor'   => 'Nadia Putri',
                'platform' => 'Google Meet',
                'waktu'    => '2026-12-23 13:00:00',
                'gambar'   => 'pelatihan/uiux-figma.jpg',
                'deskripsi' => 'UI (User Interface) adalah tampilan visual sebuah aplikasi, sedangkan UX (User Experience) adalah pengalaman pengguna saat memakainya. Figma adalah aplikasi desain berbasis web yang memungkinkan beberapa orang mengerjakan desain bersama secara langsung. Pelatihan ini mengajarkan cara merancang tampilan aplikasi yang menarik dan mudah digunakan.',
                'materi' => implode("\n", [
                    'Prinsip dasar UI dan UX',
                    'Mengenal fitur dan antarmuka Figma',
                    'Wireframe, warna, dan tipografi',
                    'Membuat komponen dan prototype interaktif',
                    'Menguji desain bersama pengguna',
                ]),
                'manfaat' => implode("\n", [
                    'Mampu merancang tampilan aplikasi yang rapi',
                    'Memahami kebutuhan dan kenyamanan pengguna',
                    'Bisa bekerja sama dengan developer lewat desain yang jelas',
                ]),
            ],
            [
                'tema'     => 'Analisis Data dengan Python',
                'mentor'   => 'Bagas Wicaksono',
                'platform' => 'Zoom',
                'waktu'    => '2026-12-27 10:00:00',
                'gambar'   => 'pelatihan/data-python.jpg',
                'deskripsi' => 'Analisis data adalah proses memeriksa, membersihkan, dan mengolah data untuk menemukan informasi yang berguna dalam mengambil keputusan. Python adalah bahasa pemrograman yang populer untuk keperluan ini karena sederhana dan memiliki banyak pustaka seperti Pandas dan Matplotlib. Pelatihan ini membimbing peserta mengolah data dari awal sampai menyajikannya dalam bentuk grafik.',
                'materi' => implode("\n", [
                    'Dasar pemrograman Python',
                    'Mengolah data dengan Pandas',
                    'Membersihkan data yang kotor atau kosong',
                    'Membuat grafik dengan Matplotlib',
                    'Studi kasus: menganalisis data penjualan',
                ]),
                'manfaat' => implode("\n", [
                    'Mampu membaca pola dari data',
                    'Membantu pengambilan keputusan berbasis data',
                    'Membuka peluang karier sebagai analis data',
                ]),
            ],
            [
                'tema'     => 'Digital Marketing untuk UMKM',
                'mentor'   => 'Sinta Maharani',
                'platform' => 'Microsoft Teams',
                'waktu'    => '2026-12-30 14:00:00',
                'gambar'   => 'pelatihan/digital-marketing.jpg',
                'deskripsi' => 'Digital marketing adalah kegiatan memasarkan produk atau jasa melalui internet, seperti media sosial, mesin pencari, dan marketplace. UMKM (Usaha Mikro, Kecil, dan Menengah) bisa memanfaatkannya untuk menjangkau pelanggan lebih luas dengan biaya terjangkau. Pelatihan ini membahas strategi pemasaran online yang praktis dan bisa langsung diterapkan.',
                'materi' => implode("\n", [
                    'Pengenalan digital marketing dan target pasar',
                    'Strategi konten di media sosial',
                    'Dasar iklan berbayar',
                    'Memanfaatkan marketplace dan Google Bisnisku',
                    'Mengukur hasil pemasaran',
                ]),
                'manfaat' => implode("\n", [
                    'Menjangkau lebih banyak calon pelanggan',
                    'Menekan biaya promosi',
                    'Meningkatkan penjualan usaha',
                ]),
            ],
            [
                'tema'     => 'Dasar Jaringan Komputer',
                'mentor'   => 'Hendra Gunawan',
                'platform' => 'Google Meet',
                'waktu'    => '2027-01-04 09:30:00',
                'gambar'   => 'pelatihan/jaringan-komputer.jpg',
                'deskripsi' => 'Jaringan komputer adalah sekumpulan perangkat yang saling terhubung sehingga dapat bertukar data dan berbagi sumber daya, seperti internet dan printer. Pelatihan ini mengenalkan konsep dasar jaringan, mulai dari alamat IP sampai cara perangkat saling berkomunikasi, sebagai fondasi bagi siapa pun yang ingin mendalami bidang TI.',
                'materi' => implode("\n", [
                    'Konsep jaringan dan jenis-jenisnya (LAN, WAN)',
                    'Model OSI dan TCP/IP',
                    'Pengalamatan IP dan subnetting dasar',
                    'Perangkat jaringan: router, switch, access point',
                    'Pemecahan masalah koneksi sederhana',
                ]),
                'manfaat' => implode("\n", [
                    'Memahami cara kerja internet dan jaringan kantor',
                    'Mampu mengatasi gangguan koneksi dasar',
                    'Menjadi bekal menuju sertifikasi jaringan',
                ]),
            ],
            [
                'tema'     => 'Public Speaking Percaya Diri',
                'mentor'   => 'Laras Ayu',
                'platform' => 'Zoom',
                'waktu'    => '2027-01-08 15:00:00',
                'gambar'   => 'pelatihan/public-speaking.jpg',
                'deskripsi' => 'Public speaking adalah keterampilan berbicara di depan orang banyak untuk menyampaikan gagasan secara jelas dan meyakinkan. Keterampilan ini berguna dalam presentasi, rapat, wawancara kerja, maupun kegiatan sehari-hari. Pelatihan ini membantu peserta mengatasi rasa gugup dan melatih cara menyampaikan pesan dengan percaya diri.',
                'materi' => implode("\n", [
                    'Mengatasi rasa gugup dan membangun kepercayaan diri',
                    'Menyusun struktur pembicaraan yang menarik',
                    'Teknik suara, intonasi, dan bahasa tubuh',
                    'Berinteraksi dengan audiens',
                    'Praktik presentasi singkat dan umpan balik',
                ]),
                'manfaat' => implode("\n", [
                    'Lebih percaya diri saat berbicara di depan umum',
                    'Mampu menyampaikan ide dengan jelas',
                    'Membantu karier dan kehidupan sosial',
                ]),
            ],
        ];

        foreach ($data as $item) {
            // updateOrCreate: jika data sudah ada, isinya diperbarui (tidak dobel)
            Pelatihan::updateOrCreate(
                ['tema' => $item['tema'], 'mentor' => $item['mentor']],
                $item
            );
        }
    }
}