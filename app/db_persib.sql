-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 13 Jan 2026 pada 07.18
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_persib`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `nama_lengkap`) VALUES
(3, 'admin', '$2y$10$L4GocLi7Egb4LnZ1mUxSpuzrD/Q3apolQmmSQfkQIY87e1bO03viC', 'Ardi Ilahi Roby'),
(4, 'persib', '$2y$10$AAsYrw7rUWHhui8tCXCWBOv2.4oHUnxYF8mTrWo.TwIu4JQNoAzvu', 'Admin Persib');

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi_berita` text NOT NULL,
  `gambar` varchar(255) DEFAULT 'default-berita.jpg',
  `tanggal_posting` datetime DEFAULT current_timestamp(),
  `status` enum('Tayang') DEFAULT 'Tayang'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `berita`
--

INSERT INTO `berita` (`id`, `judul`, `isi_berita`, `gambar`, `tanggal_posting`, `status`) VALUES
(1, 'Persib jelang Persita', 'Tantangan serupa kini menanti Persib Bandung yang dijadwalkan bertandang ke Stadion Brawijaya, Kediri, dalam lanjutan Super League Indonesia 2025/2026, Senin (5/1/2026).\r\n\r\nMeski harus bermain di markas lawan yang memiliki catatan kandang solid, skuad Maung Bandung datang dengan keyakinan tinggi.\r\n\r\nSalah satu pemain Persib, Beckham Putra Nugraha, menegaskan dirinya sama sekali tidak merasa gentar menghadapi tekanan laga tandang tersebut dan justru membidik hasil maksimal.\r\n\r\n“Saya dengan persiapan, kami sudah melakukan persiapan dengan baik karena sudah menganalisis juga permainan Persik Kediri,” ujar Beckham, di Kediri, Minggu (4/1/2026).\r\n\r\nPOIN PENUH - Kapten Persik Kediri, Ezra Walian, bertekad mengamankan poin penuh saat melawan PSIM Yogyakarta, Jumat (31/10/2025) sore.\r\nPOIN PENUH - Kapten Persik Kediri, Ezra Walian, bertekad mengamankan poin penuh saat melawan PSIM Yogyakarta, Jumat (31/10/2025) sore. (ileague.id)\r\nMenurut Beckham, kekuatan Persik memang semakin terasa ketika bermain di Stadion Brawijaya. Ia mengakui performa tuan rumah di kandang sering kali berujung pada hasil positif yang menyulitkan tim tamu.\r\n\r\n\r\n“Tapi kami tahu, kami punya tim yang bagus juga. Saya pikir, kita tidak takut dengan hasil Kediri yang bagus di kandang, dan kita akan melanjutkan hasil bagus di Kediri,” kata Beckham.\r\n\r\nPemain bernomor punggung 7 di Persib Bandung itu juga menaruh harapan besar agar tren apik timnya saat bertandang ke Kediri bisa terus terjaga. Catatan positif tersebut menjadi tambahan motivasi jelang laga penting ini.\r\n\r\n“Dalam dua tahun terakhir kami itu selalu menang di Kediri, dan semoga bisa berlanjut kami dapat tiga poin di sini,” ujar dia.\r\n\r\nRekor tersebut tercipta dalam dua musim beruntun. Pada musim lalu, Persib mampu menundukkan Persik Kediri dengan skor 2-0 di kandangnya, sementara pada musim sebelumnya Maung Bandung juga pulang dengan kemenangan 2-1.\r\n\r\nMeski memiliki modal hasil positif, Beckham tidak menutup mata terhadap perubahan yang terjadi di tubuh Persik Kediri. Ia menyebut lawannya kini tampil berbeda, termasuk dengan adanya sejumlah perombakan pada komposisi pemain asing.\r\n\r\nBeckham pun menyebut performa eks Persib yang ikut memberikan satu bintang untuk Maung Bandung, Ezra Walian, tengah dalam performa terbaiknya.\r\n\r\n“Kita semua juga tahu, Ezra Walian lagi bagus-bagusnya, tapi yang terpenting kami lebih memikirkan tim sendiri, bagaimana bermain bagus pada pertandingan besok dan juga memenangkan pertandingan,” ucapnya.\r\n\r\nFokus pada performa tim sendiri menjadi kunci utama yang ingin dijaga Persib Bandung. Beckham menegaskan, target utama tetap tampil maksimal di atas lapangan dan membawa pulang kemenangan dari Kediri.\r\n\r\nPersib menjalani sesi latihan resmi di Stadion GBLA, Sabtu, 20 Desember 2025. Persib akan menjamu Bhayangkara FC pada pertandingan pekan ke-15 Super League 2025/2026 di Stadion Gelora Bandung Lautan Api, Minggu, 21 Desember 2025, pukul 19.00 WIB.\r\nPersib menjalani sesi latihan resmi di Stadion GBLA, Sabtu, 20 Desember 2025.  (Dok. Persib)\r\n\r\n\r\nArtikel ini telah tayang di TribunJabar.id dengan judul Beckham Putra Bicara Soal Eks Persib di Kediri: \"Ezra Walian Lagi Bagus-bagusnya\", https://jabar.tribunnews.com/superball/1160612/beckham-putra-bicara-soal-eks-persib-di-kediri-ezra-walian-lagi-bagus-bagusnya.\r\nPenulis: Lutfi Ahmad Mauludin | Editor: Muhamad Syarif Abdussalam', '1767579168_4d00da9d71d759cec4ea.jpg', '2026-01-05 09:07:28', 'Tayang'),
(6, 'Review: 10 Pemain PERSIB Tertahan di Kediri Pandu Persada', 'PERSIB harus puas bermain imbang 1-1 dengan Persik Kediri pada pertandingan pekan ke-16 di Stadion Brawijaya, Senin, 5 Januari 2026. Gol PERSIB dicetak pemain pengganti Saddil Ramdani menit 68. Sedangkan gol balasan Persik dicetak Muhammad Firly menit 90+5.\r\n\r\nTambahan satu angka mengangkat posisi Persib ke peringkat ketiga dengan nilai 35, sama dengan Persija Jakarta yang berada di peringkat kedua. PERSIB tertinggal dua poin dari Borneo FC di puncak klasemen.\r\n\r\nTanpa Marc Klok, Federico Barba dan Eliano Reijnders, pelatih PERSIB, Bojan Hodak memainkan starter Teja Paku Alam (PG); Julio Cesar, Kakang Rudianto, Alfeandra Dewangga Santosa, Patricio Matricardi; Luciano Guaycochea, Frans Putros; Beckham Putra Nugraha (c), Thom Haye, Uilliam Barros Pereira; dan Andrew Jung.  \r\n\r\nSetelah bermain imbang 0-0 di babak pertama, PERSIB berusaha tampil menggebrak di awal babak kedua. Sementara di masa jeda, komposisi pemain dipertahanan pelatih Bojan Hodak.\r\n\r\nBerawal dari tendangan bebas Haye, Julio Cesar melepaskan voli setelah bola gagal dihalau dengan sempurna oleh pemain Persik. Tapi tembakan Julio Cesar bisa ditepis kiper Persik. Dari sepak pojok, Julio Cesar juga coba mencetak gol lewat sundulan tapi bola berakhir di sisi gawang.\r\n\r\nDi menit 52, Jung berusaha mengejar bola tapi ia dikawal dua pemain Persik. Jung gagal namun malah mengalami cedera di bagian paha. Ia ditandu ke luar lapangan dan digantikan oleh Rosembergne \"Berguinho\" Da Silva.\r\n\r\nSerangan cepat dilakukan PERSIB lewat Beckham, tapi ia dijatuhkan dengan paksa oleh pemain Persik, Yusuf Maulana yang membuatnya harus menerima kartu kuning di menit 59. Di menit 63, Beckham mengeluhkan sakit di kaki kanannya. Ia tak bisa melanjutkan laga sehingga diganti oleh Saddil Ramdani.\r\n\r\nSelain Saddil, Hodak juga memainkan Adam Alis menggantikan Kakang Rudianto. Saddil harus menerima kartu kuning di menit 66 setelah melanggar pemain lawan dari belakang. Saddil memecah kebuntuan di menit 68 lewat sontekan menyambar umpan silang Berguinho.\r\n\r\nLucho tak sengaja menginjak tumit kaki William Jose Lugo tapi wasit langsung memberi gelandang Pangeran Biru itu kartu kuning di menit 72. Tiga menit berselang, wasit memberi penalti untuk Persik karena menganggap Matricardi melanggar pemain sayap Persik, Supriadi. Di menit 79 setelah meninjau VAR, wasit membatalkannya.\r\n\r\nSaddil harus menerima kartu kuning kedua atau kartu merah setelah melakukan tekel dari belakang terhadap pemain Persik, Yusuf Meilani. Skuad Pangeran Biru pun tampil dengan 10 pemain di sisa waktu sepuluh menit.\r\n\r\nDi menit 84, Hodak kembali melakukan pergantian. Luciano Guaycochea dan Thom Haye ditarik keluar untuk digantikan oleh Robi Darwis dan Ramon \"Tanque\" de Andrade Souza. Maung Bandung nyaris mencetak tambahan gol andaikan Souza tak terperangkap off side.\r\n\r\nPertandingan memasuki tambahan waktu enam menit yang menegangkan. Lini pertahanan Pangeran Biru mendapat serangan lewat sundulan Pedro Matos tapi bola bisa ditepis Teja. Teja juga mampu menangkap bola dengan sempurna, kiriman Ezra dari sepak pojok.\r\n\r\nDi menit 90+6, M. Firli menyambar bola liar dengan sundulan untuk menyamakan kedudukan menjadi 1-1 setelah tembakan Supriadi bisa dihalau. Di menit-menit akhir, Ezra Walian dikartu kuning setelah menyikut Alfeandra Dewangga. Tak lama, wasit meniup peluit panjang tanda laga berakhir.***\r\n\r\npersib vs persik', '1767823651_0d9a689a9edeec4f142c.jpg', '2026-01-08 05:07:31', 'Tayang'),
(7, 'Review: PERSIB Naik ke Peringkat 2', 'PERSIB memenuhi ambisinya untuk kembali ke jalur kemenangan dengan menundukkan Bhayangkara FC skor 2-0 pada pertandingan pekan ke-15 Super League 2025/26 di Stadion Gelora Bandung Lautan Api, Minggu, 21 Desember 2025. Gol PERSIB dicetak Ramon Tanque menit 10 dan 62.\r\n\r\nBerkat kemenangan ini, PERSIB naik ke peringkat kedua klasemen sementara dengan mengumpulkan nilai 31, hanya terpaut 3 poin dari Borneo FC yang berada di puncak klasemen.\r\n\r\nDalam pertandingan ini, pelatih Bojan Hodak menurunkan starter Teja Paku Alam (PG); Federico Barba, Patricio Matricardi, Kakang Rudianto, Alfreandra Dewangga; Eliano Reinjders, Luciano Guaycochea; Thom Haye, Uilliam Baros, Rosembergne \"Berguinho\" da Silva; dan Ramon \"Tanque\" Souza.\r\n\r\nDi awal babak kedua, PERSIB mendapatkan peluang pertama dari tendangan bebas setelah Dewangga dilanggar di luar kotak penalti oleh pemain Bhayangkara FC pada menit 47. Tendangan  bebas Haye hanya menghasilkan sepak pojok.\r\n\r\nPada menit 54, PERSIB mendapatkan peluang matang pertama di babak kedua, namun tandukan Tanque memanfaatkan umpan Haye masih bisa ditepis penjaga gawang Bhayangkara FC,, Aqil Savik.\r\n\r\nKendati sejumlah peluang masih terbuang, PERSIB terus memegang kendali permainan. Namun, gawang PERSIB sempat terancam ketika Teja gagal menangkap bola. Beruntung, tendangan Stjepan Plazonja hanya menghasilkan sepak pojok.\r\n\r\nNamun gempuran PERSIB akhirnya membuahkan hasil melalui tandukan Tanque memanfaatkan umpan Haye. Ini brace pertama Tanque untuk PERSIB di Super League 2025/26.\r\n\r\nPada menit 72, Tanque ditarik ke luar lapangan digantikan Andrew Jung. Tujuh menit berselang, Hodak kembali melakukan pergantian. Ia memasukkan Julio Cesar dan Saddil Ramdani menggantik Dewangga dan Berguinho.\r\n\r\nPada menit 85, Hodak mengambil kesempatan terakhir pergantian pemain dengan memasukkan Robi Darwis dan Beckham Putra Nugraha menggatikan Lucho dan Haye.\r\n\r\nSemenit berselang, gawang PERSIB nyaris dibobol tandukan mantan pemainnya, Ilija Spasojevic. Beruntung, tandukannya masih menyamping tipis di sisi gawang Teja Paku Alam.\r\n\r\nSetelah itu, praktis tak ada peluang tercipta lagi. Hingga pertandingan berakhir, keunggulan 2-0 PERSIB tak berubah.***\r\n\r\npersib vs bhayangkara fc\r\n', '1767823816_0872cb27d2848a4fd147.jpg', '2026-01-08 05:10:16', 'Tayang'),
(8, 'Review: PERSIB Melaju ke Babak 16 Besar', 'PERSIB melaju ke babak 16 Besar AFC Champions League Two 2025/26 setelah mengalahkan Bangkok United 1-0 pada pertandingan babak pertama Grup G AFC Champions League Two 2025/26 di Stadion Gelora Bandung Lautan Api, Rabu, 10 Desember 2025 malam. Gol PERSIB dicetak melalui tandukan Ramon \"Tanque\" De Andrade Souza menit 45+1. Keberhasilan PERSIB lolos ke babak 16 Besar menyamai prestasi pada Piala AFC 2015 lalu.\r\n\r\nBerkat kemenangan ini, PERSIB lolos ke fase knock out sebagai juara Grup B dengan mengumpulkan nilai 13, hasil 4 kali menang, sekali imbang, dan sekali kalah. Meski kalah Bangkok United juga tetap lolos sebagai runner-up grup.\r\n\r\nDalam pertandingan ini, pelatih PERSIB, Bojan Hodak menurunkan starter Teja Paku Alam (PG); Eliano Reinjders, Patricio Matricardi, Frans Putros, Federico Barba; Luciano Guaycochea, Marc Klok; Thom Haye, Uilliam Barros, Rosembergne \"Berguinho\" da Silva; dan Ramon \"Tanque\" De Andrade Souza.\r\n\r\nSetelah unggul di babak pertama berkat sundulan Ramon \'Tanque\' menuntaskan umpan silang Berguinho, PERSIB mempertahankan komposisinya di masa jeda dan kembali tampil agresif ketika memasuki babak kedua.\r\n\r\nNamun di sisi lawan, Bangkok United pun enggan menjadi bulan-bulanan. Sepakan dari Seia Kunnori di menit 51 mampu dengan sigap digagalkan oleh Teja Paku Alam. Ini menjadi peluang pertama yang dibuat tim tamu di laga malam ini.\r\n\r\nSadar akan kebangkitan lawan, PERSIB pun kembali meningkatkan serangannya. Sebuah kerja sama yang baik terjalin antara Reijnders dan Barros di sisi kiri, diakhiri dengan sepakan keras Berguinho yang masih berakhir tipis di sisi gawang.\r\n\r\nDi menit 58, sang pencetak gol pertama PERSIB, Ramon \'Tanque\' ditarik keluar untuk digantikan oleh Andrew Jung. Dua menit berselang, bek Bangkok United, De Freitas dikartu kuning karena dianggap melakukan protes kepada wasit.\r\n\r\nPertandingan mulai dikuasai oleh Bangkok di pertengahan babak kedua, tapi serangan selalu bisa dihentikan para penggawa Maung Bandung. Di menit 73, Reijnders, Berguinho dan Barros digantikan oleh Julio Cesar, Saddil Ramdani dan Beckham Putra.\r\n\r\nSaddil melepaskan tembakan voli kaki kiri, menyambut umpan silang Beckham di menit 79 tapi bola bisa diblok oleh bek Bangkok United, Everton Saturnino. Semenit berselang, Beckham lepaskan tembakan melengkung tapi bola bisa ditangkap oleh Patiwat.\r\n\r\nDi menit 84, ketangguhan Patiwat kembali diuji. Kali ini, Beckham sodorkan bola kepada Saddil yang langsung mengeksekusi bola dengan sepakan kaki kiri tapi Patiwat bisa menepisnya begitu juga dengan tandukan Julio Cesar dari sepak pojok.\r\n\r\nJung jadi pemain keempat di tim PERSIB yang usahanya digagalkan oleh tiang gawang pada pertandingan malam ini. Usaha Jung dari sebuah tandukan di menit 85 itu pun masih belum menambah keunggulan Maung Bandung.\r\n\r\nDi menit 88, PERSIB mengganti Eliano Reijnders oleh Rezaldi Hehanussa. Ini jadi penampilan pertama Rezaldi di ACL Two di musim ini. Di saat yang hampir bersamaan, Everton menyundul bola tapi bola hanya membentur mistar gawang.\r\n\r\nPertandingan memasuki tambahan waktu empat menit dengan Haye memimpin serangan. Di menit 90+2, Klok yanh mendapat bola dari Beckham, langsung melepaskan tembakan keras tapi bola melambung.\r\n\r\nPertahanan Pangeran Biru dikurung oleh para penggawa Bangkok United tapi sebuah sapuan dari Klok membuat gawang PERSIB kembali aman. Tak lama, wasit meniup peluit panjang tanda laga berakhir, masih dengan skor 1-0.*** \r\n\r\nacl two 2025-2026', '1767823858_33fa88c3f651720cf5e3.jpg', '2026-01-08 05:10:58', 'Tayang'),
(9, 'Jelang Lawan Persija, Semua Pemain Termotivasi', 'PERSIB akan menghadapi Persija Jakarta pada laga pekan ke-17 Super League 2025/26 di Stadion Gelora Bandung Lautan Api, Minggu 11 Januari 2026. Dalam pertandingan ini, PERSIB bisa tampil dengan kekuatan penuh.\r\n\r\nPelatih PERSIB, Bojan Hodak mengatakan, kondisi pemainnya sangat baik berdasarkan pantauannya pada sesi latihan sore di Lapangan Pendamping Stadion Gelora Bandung Lautan Api, Rabu, 7 Januari 2026. Sejumlah pemain yang sempat cedera seperti Beckham Putra Nugraha, Eliano Reijnders dan Federico Barba sudah dinyatakan pulih dan siap bermain lawan Persija.\r\n\r\n\"Ini adalah persiapan yang baik. Beckham ada di sini, dia baik-baik saja, 100 persen. Bahkan (Federico) Barba, saya percaya dia bisa mulai berlatih besok. Jadi, saya pikir kami akan memiliki skuad penuh, kecuali (Andrew) Jung,\" kata Hodak setelah latihan.\r\n\r\nBukan hanya secara fisik, Hodak mengatakan, motivasi para pemain juga berlipat menatap laga pamungkasnya di putaran pertama Super League 2025/26. Menurutnya, semua pemain ingin bermain sehingga ia tidak perlu memberi motivasi.\r\n\r\n\"Suasananya bagus. Saya tidak perlu memotivasi mereka. Semua pemain  sudah termotivasi. Anda lihat hari ini, semua pemain agresif, semua berlari, semua ingin bermain,\" ucapnya. ***\r\n\r\nbojan hodak\r\nPersib vs Persija', '1767823948_d50a60f8e42dff9c66df.jpg', '2026-01-08 05:12:28', 'Tayang'),
(11, 'Suporter Persija Dilarang Bertandang ke GBLA', 'PERSIB akan menjamu Persija Jakarta pada laga pekan ke-17 Super League 2025/26 di Stadion Gelora Bandung Lautan Api, Minggu, 11 Januari 2026, pukul 15.30 WIB. Sesuai regulasi, pertandingan penutup putaran pertama Super League 2025/26 ini digelar tanpa kehadiran suporter tim tamu.\r\n\r\nKetentuan tersebut merujuk pada Regulasi Liga 1 2025/26 Pasal 5 tentang Keamanan dan Kenyamanan Ayat 7, serta Pasal 141 Kode Disiplin PSSI Tahun 2023. Regulasi ini secara tegas melarang suporter tim tamu hadir di stadion demi menjaga keamanan, ketertiban, dan kualitas penyelenggaraan pertandingan.\r\n\r\nHead of Communications PERSIB, Adhi Pratama, menegaskan bahwa kepatuhan terhadap aturan adalah tanggung jawab bersama. Menurutnya, keberhasilan pertandingan bukan hanya soal hasil di lapangan, tetapi juga tentang bagaimana semua pihak menjaga suasana yang aman dan saling menghormati.\r\n\r\n\"Kami berharap aturan ini dijalankan dengan penuh tanggung jawab. Pelanggaran akan berujung pada sanksi tegas,\" ujarnya.\r\n\r\nAdhi menambahkan, Komite Disiplin PSSI saat ini aktif menindak setiap pelanggaran. Sanksi yang dijatuhkan tidak hanya berdampak pada individu, tetapi juga dapat merugikan klub secara keseluruhan. Karena itu, disiplin dan kesadaran bersama menjadi kunci.\r\n\r\n\"Demi kebaikan bersama, keamanan pertandingan, dan kemajuan klub kebanggaan masing-masing, mari kita patuhi dan tegakkan aturan yang telah disepakati. Sepakbola Indonesia akan tumbuh lebih sehat jika kita semua berperan,\" tutupnya.\r\n\r\nDengan saling menghormati aturan, pertandingan besar ini diharapkan berlangsung aman, nyaman, dan menjadi contoh positif bagi ekosistem sepak bola nasional.***\r\n\r\nPersib vs Persija', '1767824052_8999d53eadabcba67cf1.jpg', '2026-01-08 05:14:12', 'Tayang'),
(12, 'Tiket PERSIB vs Persija Habis Terjual', 'Antusiasme Bobotoh untuk laga PERSIB vs PERSIJA sungguh luar biasa. Per hari ini, tiket resmi untuk tribun Timur, Utara, Selatan, serta VIP telah habis terjual alis sold out, sesuai kapasitas dan regulasi yang berlaku.\r\n\r\nPada pertandingan ini, PERSIB juga membuka penjualan tiket Corporate Box (CB) yang menyuguhkan pengalaman menonton dengan tempat dan pelayanan terbaik. Tiket Corporate Box tersedia untuk individual maupun kolektif dengan pilihan kapasitas 15 pax dan 25 pax. Khusus untuk pemesanan Corporate Box, Bobotoh dapat menghubungi Customer Service (CS) di nomor 0819 0501 1919.\r\n\r\nBagi Bobotoh yang belum mendapatkan tiket, PERSIB mengajak untuk tetap mendukung tim melalui Nobar Biru yang digelar secara resmi di CGV Paris van Java Bandung.\r\n\r\nHead of Communications PT PERSIB Bandung Bermartabat, Adhi Pratama, menyampaikan apresiasi atas dukungan yang terus mengalir dari Bobotoh.\r\n\r\n\"Kami mengucapkan terima kasih atas antusiasme dan kepercayaan Bobotoh yang selalu luar biasa. Dukungan sebesar ini menjadi energi penting bagi tim, sekaligus tanggung jawab bagi kami untuk memastikan pertandingan berjalan aman, nyaman, dan tertib untuk semua,\" ujarnya.\r\n\r\nPERSIB mengimbau Bobotoh untuk tidak membeli tiket dari pihak tidak resmi serta tidak datang ke Stadion GBLA tanpa tiket yang sah. PERSIB tidak bertanggung jawab atas segala bentuk pembelian tiket di luar kanal resmi.\r\n\r\nMari kita jaga bersama pertandingan ini agar tetap aman, nyaman, dan penuh kebanggaan, baik di stadion maupun di titik dukungan resmi lainnya.***\r\n\r\nPersib vs Persija\r\ntiket\r\nBobotoh', '1767824118_d6633fc2b8f541664346.jpg', '2026-01-08 05:15:18', 'Tayang'),
(13, 'Dewangga Kecewa dengan Hasil Imbang', 'Bek kiri PERSIB, Alfeandra Dewangga Santosa mengaku kecewa dengan hasil imbang 1-1 dengan Persik Kediri pada pertandingan pekan ke-16 Super League 2025/26 di Stadion Brawijaya, Senin 5 Januari 2026. Menurutnya, satu poin dari Kediri bukan target yang dicanangkan PERSIB dari pertandingan ini.\r\n\r\n\"Pasti kurang bahagia karena kami seharusnya menang, tetapi hasil akhir harus berbagi poin satu poin,\" katanya dalam konferensi pers setelah pertandingan.\r\n\r\nSetelah bermain imbang tanpa gol di babak pertama, PERSIB sempat unggul terlebih dahulu melalui gol Saddil Ramdani menit 68. Namun, kemenangan yang sudah di depan mata raib akibat gol balasan Persik yang dicetak Muhammad Firly pada menit 90+5.\r\n\r\nMeski kecewa, Dewa buru-buru menyatakan kesiapannya untuk bangkit dan kembali ke jalur kemenangan pada pertandingan berikutnya. Pada pertandingan pekan ke-17, PERSIB akan menjamu Persija Jakarta di Stadion Gelora Bandung Lautan Api, Minggu, 11 Januari 2026.\r\n\r\n\"Jadi ini (hasil imbang) tidak bagus untuk tim. Tapi, tim akan segera bangkit,\" kata Dewa.***\r\n\r\nalfeandra dewangga\r\npersib vs persik', '1767824248_bd5f3d9cb7947efaf9e2.jpg', '2026-01-08 05:17:28', 'Tayang'),
(14, 'Hodak Soroti Kepemimpinan Wasit', 'PERSIB harus puas bermain imbang 1-1 dengan Persik Kediri pada pertandingan pekan ke-16 Super League 2025/26 di Stadion Brawijaya, Senin, 5 Januari 2026. Kepemimpinan wasit menjadi sorotan pelatih PERISB, Bojan Hodak.\r\n\r\nDalam konferensi pers usai pertandingan, Hodak menegaskan, PERSIB akan menyampaikan keberatan secara tertulis soal kepemimpinan wasit Muhammad Tri Santoso.\r\n\r\n\"Ya, pertama saya akan menyinggung soal wasit. Saya tidak senang dengannya, tentu saja kami akan mengirim surat (protes). Saya tidak bisa bicara banyak tentang wasit, itu saja,\" kata Hodak dalam konferensi pers setelah pertandingan.\r\n\r\nKendati demikian, Hodak tak mau mengomentari lebih jaug tentang kepemimpinan wasit. \"Tidak bisa. Karena kalau saya beri tahu, nanti potong gaji (denda). Jadi saya tidak mau itu (komentari wasit),\" katanya.\r\n\r\nDalam pertandingan ini, PERSIB sempat unggul terlebih dahulu melalui gol Saddil Ramdani pada menit 68. Namun, setelah Saddil diusir wasit dengan kartu kuning kedua pada menit 81, PERSIB kebobolan oleh gol penyeimbang Muhammad Fitly menit 90+5.***\r\n\r\nbojan hodak\r\npersib vs persik', '1767824318_ae91b5787c3a50111954.jpg', '2026-01-08 05:18:38', 'Tayang'),
(15, 'Babak Pertama, Persik vs PERSIB Masih 0-0', 'PERSIB masih bermain imbang tanpa gol dengan Persik Kediri pada babak pertama pertandingan pekan ke-16 Super League di Stadion Brawijaya, Senin, 5 Januari 2026. Sepanjang babak pertama, PERSIB mendapatkan sejumlah peluang melalui Andrew Jung dan Thom Haye.\r\n\r\nTanpa Marc Klok, Federico Barba dan Eliano Reijnders, pelatih PERSIB, Bojan Hodak memainkan starter Teja Paku Alam (PG); Julio Cesar, Kakang Rudianto, Alfeandra Dewangga Santosa, Patricio Matricardi; Luciano Guaycochea, Frans Putros; Beckham Putra Nugraha (c), Thom Haye, Uilliam Barros Pereira; dan Andrew Jung.  \r\n\r\nPertandingan dimulai, PERSIB langsung mendapat tekanan dari tuan rumah. Namun, sepakan kaki kiri penyerang tim Macan Putih, Jose Enrique masih menyamping.\r\n\r\nPeluang pertama Pangeran Biru baru tercipta melalui Haye dari depan kotak penalti di menit 16. Tapi tembakannya masih bisa diamankan kiper Persik, Leonardo Navacchio. Di menit 21, Barros menerima kartu kuning karena dianggap menyikut Yoga Aditama.\r\n\r\nPenyerang Persik, Ezra Walian mengeksekusi tendangan bebas di menit 24 dan bola menukik tajam tapi masih berakhir tipis di atas mistar.\r\n\r\nKemudian, peluang dimiliki Beckham lewat tusukan di menit 30, tapi sontekannya di dalam kotak penalti bisa dihalau Navacchio.\r\n\r\nKetangguhan Teja diuji di menit 37 lewat tembakan kaki kiri penyerang Persik, Wigi Pratama. Bola akhirnya bisa ditangkap Teja. Serangan balik dari PERSIB lewat Jung. Ia mengirimkan bola kepada Haye tapi tembakannya di dalam kotak bisa diblok pemain lawan.\r\n\r\nBabak pertama memasuki tambahan waktu dua menit. Guaycochea mendapat bola dari Haye yang langsung mengakhirinya dengan sepakan keras, tapi bisa ditepis Navacchio. Sepak pojok pun belum berbuah gol dan babak pertama berakhir imbang 0-0.***\r\n\r\npersib vs persik', '1767824374_e77cbcd6cb5051ef5fc2.jpg', '2026-01-08 05:19:34', 'Tayang'),
(16, 'Beckham Kapten Lagi, Ini Starter PERSIB Lawan Persik', 'PERSIB akan menghadapi Persik Kediri pada pertandingan pekan ke-16 Super League 2025/26 di Stadion Brawijaya, Senin 5 Januari 2026, mulai pukul 19.00 WIB.  Laga nanti diprediksi akan berjalan sangat seru.\r\n\r\nPERSIB siap habis-habisan untuk meraih kemenangan untuk menjaga persaingan di papan atas dengan melawan tuan rumah yang selalu perkasa saat bermain di kandang. \r\n\r\nMenjelang pertandingan, Pelatih PERSIB, Bojan Hodak sudah mempersiapkan sebelas pemain terbaiknya untuk menjadi starter.\r\n\r\nPosisi penjaga gawang masih dipercayakan kepada Teja Paku Alam. Teja akan dibentengi empat bek yaitu Patricio Matricardi, Julio Cesar, Alfreanda Dewangga dan Kakang Rudianto. \r\n\r\nBergeser ke lini tengah, Frans Putros akan berkolaborasi dengan Luciano Guaychocea di posisi gelandang bertahan. Sedangkan di posisi gelandang serang ada Thom Haye, Beckham Putra Nugraha yang bertindak sebagai kapten kesebelasan, dan Uilliam Barros. Sementara Andrew Jung berperan sebagai ujung tombak.\r\n\r\nBerikut susunan pemain PERSIB kontra Persik Kediri:\r\n\r\nStarter: 14-Teja Paku Alam; 4-Julio Cesar, 5-Kakang Rudianto, 19-Alfeandra Dewangga Santosa, 48-Patricio Matricardi; 8-Luciano Guaycochea, 55-Frans Putros; 7-Beckham Putra Nugraha (c), 33-Thom Haye, 94-Uilliam Barros Pereira; 90-Andrew Jung. \r\n\r\nPengganti: 1-Adam Przybek, 81-Fitrah Maulana; 6-Robi Darwis, 13-Febri Hariyadi, 18-Adam Alis, 29-Al Hamra Hehanussa, 56-Muhammad Rezaldi Hehanussa, 67-Saddil Ramdani, 85-Nazriel Alfaro Syahdan, 97-Rosembergne \"Berguinho\" da Silva, 98-Ramon \"Tanque\" de Andrade Souza.***\r\n\r\npersib vs persik\r\nbojan hodak', '1767824475_33a17fddfd1d74346493.jpg', '2026-01-08 05:21:15', 'Tayang');

-- --------------------------------------------------------

--
-- Struktur dari tabel `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `nama_gambar` varchar(100) NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `kategori` enum('Tim','Berita','Mitra','Background') DEFAULT 'Tim'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `galeri`
--

INSERT INTO `galeri` (`id`, `nama_gambar`, `nama_file`, `kategori`) VALUES
(2, 'Arema FC', '1767920186_09bf19d37c6531ff2736.png', 'Tim'),
(3, 'Bhayangkara FC', '1767925566_027b9a42eb185a701e68.png', 'Tim'),
(4, 'Bali United', '1767928784_69f992d818c6245b910a.png', 'Tim'),
(5, 'Borneo FC', '1767928830_a7e1703c7e6aed91d7df.png', 'Tim'),
(6, 'Dewa United', '1767928842_1426b9c079dc546057ca.png', 'Tim'),
(7, 'Madura United', '1767928859_18432932362561308737.png', 'Tim'),
(8, 'Malut United', '1767928880_25af760e5725bc44b2b4.png', 'Tim'),
(9, 'Persebaya Surabaya', '1767928898_2adaa5abe748b7ef1409.png', 'Tim'),
(10, 'Persija Jakarta', '1767928920_57e74f32ded6ad15323d.png', 'Tim'),
(11, 'Persijap Jepara', '1767928934_6dcf19f3e63788a76ad1.png', 'Tim'),
(12, 'Persik Kediri', '1767928961_275cfbfc8b47fa7d0a99.png', 'Tim'),
(13, 'Persis Solo', '1767928979_77db9d74141b0cba86e0.png', 'Tim'),
(14, 'Persita Tanggerang', '1767928997_ab3563572f66f32b6e2b.png', 'Tim'),
(15, 'PSBS Biak', '1767929019_6e21c1d3b2a0943605c1.png', 'Tim'),
(16, 'PSIM Yogyakarta', '1767929046_d43699b7eff927cda67d.png', 'Tim'),
(17, 'PSM Makassar', '1767929059_b72d19c4aa78e655afa8.png', 'Tim'),
(18, 'Semen Padang', '1767929072_8a1b78dbc332bd383d45.png', 'Tim'),
(19, 'Persib Bandung', '1767929101_b5a2d9cd7849dc43d339.png', 'Tim'),
(20, 'Bale', '1767929121_9ec0e658269353c0971e.webp', 'Mitra'),
(21, 'Combiphar', '1767929138_b9e0baebf3076c3113a5.webp', 'Mitra'),
(22, 'Gopay', '1767929172_1d88baa9d0b618a03b82.webp', 'Mitra'),
(23, 'Greenfields', '1767929196_f70255ab6bf88eadaab6.webp', 'Mitra'),
(25, 'Insto', '1767929242_8ed50cb884f6662e7426.webp', 'Mitra'),
(26, 'Intersport', '1767929262_aee23bb32d2ed28aaada.webp', 'Mitra'),
(27, 'Kelme', '1767929286_6dba6105b9fa290ea7b3.webp', 'Mitra'),
(28, 'Kopi ABC', '1767929304_6f2ae51576f5cae095d1.webp', 'Mitra'),
(29, 'Le_Minerale', '1767929331_f97446b52e60ddf3cfae.webp', 'Mitra'),
(30, 'Panther', '1767929349_62c23d2b8c7042803797.webp', 'Mitra'),
(31, 'Socios', '1767929363_d4d48086f38492e865f0.webp', 'Mitra'),
(32, 'Teh Pucuk', '1767929379_cff077bd2e27ce1e733b.webp', 'Mitra'),
(33, 'Vivo', '1767929393_500ef247c5a6d7624175.webp', 'Mitra'),
(34, 'Indofood', '1767929406_731726a4a0821cb43e95.webp', 'Mitra'),
(35, 'large_beckham_brawijaya nando', '1767929548_448b45aab06fccce3702.jpg', 'Berita'),
(36, 'Large_berguinho_julio_persik nando', '1767929783_77d75ab55a9bd15156e0.jpg', 'Berita'),
(37, 'Large_Bojan_Brawijaya', '1767929817_ccefeaf00852306cd9f2.jpg', 'Berita'),
(38, 'Large_Dewangga_Persik', '1767929851_f60203794673b2e8fb75.jpg', 'Berita'),
(39, 'Large_Ramon_Bhayangkara', '1767929877_132dbbac6de0545fe8c9.jpg', 'Berita'),
(40, 'Large_Sold_Out', '1767929925_edb595a65a76cfde80bb.jpg', 'Berita'),
(41, 'Large_Starter_Bangkok', '1767929946_816e47b02c0f1991e546.jpg', 'Berita'),
(42, 'Large_Tanpa Supporter Tamu', '1767929973_2c6e307b64c5a183ee29.jpg', 'Berita'),
(43, 'Persib_Menjalani_Sesi_Laihan', '1767930020_97343d3cbb6bcd038b1b.jpg', 'Berita'),
(44, 'Sejarah', '1767930101_7c1996fe9597b15860aa.jpg', 'Background'),
(45, 'Persib', '1767930115_513dcadc41344ca00c42.png', 'Background'),
(46, 'Stadion Gelora Bandung Lautan Api', '1767930128_eea11ba8ef733d34d63c.jpeg', 'Background'),
(47, 'Ardi sedang ngoding', '1768284313_c684887d85a2751f5e55.jpeg', 'Background'),
(48, 'Pusing tetap senyum', '1768284339_3a1544ec31fa6c30425c.jpeg', 'Background'),
(49, 'Ardi full senyum', '1768284374_0936298ba84af6cfccf4.jpeg', 'Background');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal`
--

CREATE TABLE `jadwal` (
  `id` int(11) NOT NULL,
  `tanggal` datetime NOT NULL,
  `lawan` varchar(100) NOT NULL,
  `logo_lawan` varchar(255) DEFAULT 'default-logo.png',
  `stadion` varchar(100) NOT NULL,
  `skor` varchar(20) DEFAULT NULL,
  `kandang_tandang` tinyint(1) DEFAULT 1 COMMENT '1: Kandang, 0: Tandang'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jadwal`
--

INSERT INTO `jadwal` (`id`, `tanggal`, `lawan`, `logo_lawan`, `stadion`, `skor`, `kandang_tandang`) VALUES
(4, '2026-01-11 15:30:00', 'Persija Jakarta', '1767576704_f20bafd275b202c7d34c.png', 'Gelora Bandung Lautan Api', '', 1),
(5, '2026-01-25 19:00:00', 'PSBS Biak', '1767680397_84d698c8d70f15cacced.png', 'Gelora Bandung Lautan Api', '', 1),
(6, '2026-01-31 15:30:00', 'Pesisis Solo', '1767680807_8dbfd5435e808f492dc2.png', 'Stadion Manahan', NULL, 0),
(7, '2026-02-06 19:00:00', 'Malut United', '1767681069_47bd6e1eab8259cab0e3.png', 'Gelora Bandung Lautan Api', '', 1),
(9, '2026-01-05 19:00:00', 'Persik Kediri', '1767826723_217b4e5c08df7d8fa43d.png', 'Brawijaya', '1-1', 0),
(12, '2026-02-06 19:00:00', 'Borneo FC', '1767830057_e86426cc2e16ca40076a.png', 'Segiri', '', 0),
(13, '2026-02-22 20:30:00', 'Persita Tanggerang', '1767830129_d15157d46aa41bad1f4b.png', 'Gelora Bandung Lautan Api', '', 1),
(14, '2026-02-26 20:30:00', 'Madura United', '1767830204_6d9a89f04d0438c28396.png', 'Gelora Bandung Lautan Api', '', 1),
(15, '2026-03-02 20:30:00', 'Persebaya Surabaya', '1767830247_7dab27c6a37b72373d66.png', 'Gelora Bung Tomo', '', 0),
(16, '2026-03-09 20:30:00', 'Persik Kediri', '1767830316_b1f8baedd85d8de04064.png', 'Gelora Bandung Lautan Api', '', 1),
(17, '2026-04-05 19:00:00', 'Semen Padang', '1767830410_143932b40b274904f113.png', 'Haji Agus Salim', '', 0),
(18, '2026-04-12 19:00:00', 'Bali United', '1767830455_799f2779131a277015d4.png', 'Gelora Bandung Lautan Api', '', 1),
(19, '2026-04-20 19:00:00', 'Dewa United', '1767830531_7422954f1c0a8498de90.png', 'Banten Internasional Stadium', '', 0),
(20, '2026-04-24 19:00:00', 'Arema FC', '1767830626_7e82a77384960e479212.png', 'Gelora Bandung Lautan Api', '', 1),
(21, '2026-04-30 19:00:00', 'Bhayangkara FC', '1767830709_edb679909b2dbe936dd4.png', 'Stadion Sumpah Pemuda', '', 0),
(22, '2026-05-04 15:30:00', 'PSIM Yogyakarta', '1767830770_270a39709ba4fecf8a38.png', 'Gelora Bandung Lautan Api', '', 1),
(23, '2026-05-10 15:00:00', 'Persija Jakarta', '1767830848_42b3a4d7d8d532a82309.png', 'Jakarta International Stadium', '', 0),
(24, '2026-05-17 19:00:00', 'PSM Makassar', '1767830960_e72384ae29052a33a773.png', 'Gelora BJ Habibie', '', 0),
(25, '2026-05-23 15:30:00', 'Persijap Jepara', '1767831035_f40d4c3b5f38f4f52a80.png', 'Gelora Bandung Lautan Api', '', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `klasemen`
--

CREATE TABLE `klasemen` (
  `id` int(11) NOT NULL,
  `nama_klub` varchar(100) NOT NULL,
  `logo_klub` varchar(255) DEFAULT 'default-logo.png',
  `main` int(3) DEFAULT 0,
  `menang` int(3) DEFAULT 0,
  `seri` int(3) DEFAULT 0,
  `kalah` int(3) DEFAULT 0,
  `poin` int(4) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `klasemen`
--

INSERT INTO `klasemen` (`id`, `nama_klub`, `logo_klub`, `main`, `menang`, `seri`, `kalah`, `poin`) VALUES
(3, 'Persib Bandung', '1767590037_d0a15caa291d280a9480.png', 36, 30, 3, 3, 93),
(4, 'Persija Jakarta', '1767590104_42a8ea20d2f775a6cf9d.png', 36, 28, 4, 4, 88),
(5, 'Borneo FC', '1767681312_6beeb2ad78c855fff9ec.png', 36, 28, 3, 5, 87),
(7, 'Persis Solo', '1767819030_ca54fe8e874731d18cf9.png', 36, 26, 5, 5, 83),
(8, 'Persita Tanggerang', '1767819085_199f8a88ce5ba1e85068.png', 36, 27, 4, 5, 85),
(9, 'Pesebaya Surabaya', '1767819163_212e74e4712dd7f0c783.png', 36, 25, 5, 6, 80),
(10, 'Madura United', '1767819340_80fb1c3775217cc76a4f.png', 36, 25, 4, 7, 79),
(11, 'Bali United', '1767819379_ef98dbe0091ae4be4c72.png', 36, 25, 3, 8, 78),
(12, 'Arema Fc', '1767819435_4d3b920bf504b7190714.png', 36, 24, 5, 7, 77),
(13, 'Bhayangkara Fc', '1767819498_29356bb4dcff4440c54d.png', 36, 24, 4, 8, 76),
(14, 'Dewa United', '1767819544_4f947e812ec14c07c753.png', 36, 24, 3, 9, 75),
(15, 'Persik Kediri', '1767819580_adc5488ee425eb3e1142.png', 36, 24, 2, 10, 74),
(16, 'Persijap Jepara', '1767819652_432082c06979344e37f4.png', 36, 20, 10, 6, 70),
(17, 'Psbs Biak', '1767819707_eab8dd406c6a03206dee.png', 36, 20, 9, 7, 69),
(18, 'Psim Yogyakarta', '1767819768_c25edcdd5e27318a1645.png', 35, 19, 11, 5, 68),
(19, 'Semen Padang', '1767819797_420fd906e98bcc8b3884.png', 35, 19, 11, 5, 68);

-- --------------------------------------------------------

--
-- Struktur dari tabel `mitra`
--

CREATE TABLE `mitra` (
  `id` int(11) NOT NULL,
  `nama_perusahaan` varchar(100) NOT NULL,
  `logo_perusahaan` varchar(255) NOT NULL,
  `kategori` enum('Utama','Pendukung','Media') DEFAULT 'Utama',
  `link_web` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mitra`
--

INSERT INTO `mitra` (`id`, `nama_perusahaan`, `logo_perusahaan`, `kategori`, `link_web`) VALUES
(2, 'Abc', '1767832811_8ce02f5a5a041ccb3e37.webp', 'Media', 'https://www.santosjayaabadi.co.id/en/product/kopi-abc'),
(3, 'Gopay', '1767832851_2054bd90fa2834392873.webp', 'Media', 'https://gopay.co.id/'),
(4, 'Bale', '1767832877_0272b74464f15214a677.webp', 'Media', 'https://www.btn.co.id/id/Individual/Jasa-Layanan/e-Channels/bale-by-BTN'),
(5, 'Combiphar', '1767832913_0e7b1edcaf9be9e4a64e.webp', 'Media', 'https://www.combiphar.com/id'),
(6, 'Greenfields', '1767832944_114e3eb96c6ff86ed181.webp', 'Media', 'https://greenfieldsdairy.com/'),
(7, 'Indoffod', '1767832743_5a46b0d3b16f9c892867.webp', 'Media', 'https://www.indofood.com/'),
(8, 'Insto', '1767832968_2b1da9e80f2ebb046e5b.webp', 'Media', 'https://insto.co.id/'),
(9, 'Interspot', '1767833001_6661128383e6503ddbab.webp', 'Media', 'https://intersport.id/'),
(10, 'Kelme', '1767833027_12fa86b9e01caaa4b0e0.webp', 'Media', 'https://kelme.com/'),
(11, 'Leminerale', '1767833087_6a8c6635ce6863c3604a.webp', 'Media', 'https://www.leminerale.com/'),
(12, 'Panther', '1767833116_4c03ac1bdc09136c5d8e.webp', 'Media', 'https://www.kino.co.id/brands/beverages/panther'),
(13, 'Teh Pucuk', '1767833157_1dd3849092c1e96db1a2.webp', 'Media', 'https://www.mayora.com/en/our-brands/beverages/teh-pucuk-harum'),
(14, 'Vivo', '1767833199_c76cfc6e2516069cdae4.webp', 'Media', 'https://www.vivo.com/id'),
(15, 'Socios', '1767833232_3526cb46543253068562.webp', 'Media', 'https://www.socios.com/');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sejarah`
--

CREATE TABLE `sejarah` (
  `id` int(11) NOT NULL,
  `judul_sejarah` varchar(255) NOT NULL,
  `konten_sejarah` text NOT NULL,
  `gambar_sejarah` varchar(255) DEFAULT 'default-sejarah.jpg',
  `terakhir_diperbarui` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `sejarah`
--

INSERT INTO `sejarah` (`id`, `judul_sejarah`, `konten_sejarah`, `gambar_sejarah`, `terakhir_diperbarui`) VALUES
(1, 'Sejarah Persib Bandunng', 'PERSIB adalah klub sepak bola Indonesia yang berbasis di Kota Bandung, Jawa Barat, dan saat ini merupakan peserta dari kompetisi tertinggi Indonesia, Liga 1.\r\n\r\nCikal bakal PERSIB adalah Bandoeng Inlandsche Voetbal Bond (BIVB) yang didirikan pada 05 Januari 1919. BIVB kala itu dibentuk sebagai perserikatan klub-klub sepakbola bumi putera pertama di Bandung. \r\n\r\nPada 19 April 1930, BIVB tercatat sebagai salah satu dari tujuh klub yang membidani lahirnya PSSI (Persatuan Sepakbola Seluruh Indonesia). Sebagai bagian dari alat perjuangan kemerdekaan Republik Indonesia, BIVB pun mengalami beberapa transformasi dan perubahan nama. Huruf \"I\" yang semula Indlansche menjadi Indonesische, lalu  menjadi Perserikatan Sepakraga Indonesia Bandung (PSIB), hingga melakukan fusi bersama NVB (National Voetball Bond) dan berubah nama menjadi PERSIB pada 18 Maret 1934.\r\n\r\nSejak 9 September 2009, PERSIB kembali bertransformasi dan menjadi klub profesional di bawah pengelolaan PT PERSIB Bandung Bermartabat.', '1767590725_a3da420aec3001f82818.jpg', '2026-01-05 12:25:25');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `klasemen`
--
ALTER TABLE `klasemen`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `mitra`
--
ALTER TABLE `mitra`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sejarah`
--
ALTER TABLE `sejarah`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `klasemen`
--
ALTER TABLE `klasemen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `mitra`
--
ALTER TABLE `mitra`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `sejarah`
--
ALTER TABLE `sejarah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
