# Catatan Keputusan PINTU

Keputusan pemilik produk (PINTU Project Owner) yang mengikat pengembangan. Keputusan baru ditambahkan di bawah; keputusan lama tidak diubah, cukup dinyatakan digantikan. Rekam jejak tata kelola sebelumnya ada di [`docs/phases/`](phases/).

## D-001 · 2026-10-13 · Arsitektur aplikasi: React + JSON API

Dashboard tetap React 19 (TypeScript, Vite, Tailwind CSS v4, shadcn/ui) yang berbicara dengan Laravel lewat JSON API. **Tidak memakai Livewire maupun Inertia.**

## D-002 · 2026-10-13 · Satu aplikasi Laravel di root repository

Seluruh proyek menjadi satu aplikasi Laravel standar, tanpa folder `backend/` atau `frontend/` terpisah:

| Bagian | Lokasi |
|---|---|
| Halaman portal publik (Blade, isi sama persis dengan HTML lama) | `resources/views/portal/`, halaman galat `resources/views/errors/404.blade.php` |
| Aset portal (CSS, JS, gambar) | `public/assets/` |
| Dashboard React | `resources/js/dashboard/`, dibuild Vite ke `public/build/`, disajikan di `/dashboard` |
| API JSON | `routes/api.php` |

Alasan: satu deploy di Laravel Cloud; dashboard dan API satu origin (tanpa CORS, siap memakai sesi cookie Sanctum yang dianjurkan untuk SPA milik sendiri); halaman portal bisa menampilkan konten dari database secara bertahap; perkakas Laravel (Boost, Pint, PHPUnit, Vite) bekerja tanpa penyesuaian path.

Alamat lama `*.html` dialihkan permanen (301) ke alamat bersih dengan query string tetap. Cloudflare Pages masih melayani produksi dari branch `main` sampai cutover ke Laravel Cloud.

## D-003 · 2026-10-13 · Urutan FAQ publik mengikuti dashboard

`GET /api/public/faq` mengurutkan menurut `urutan` (diatur editor dengan seret-lepas di dashboard), lalu ID internal bila sama. FAQ adalah daftar kurasi menurut kepentingan, dan dashboard sudah menjanjikan "tampil di beranda sesuai urutan di bawah". **Menggantikan GC18-07** (urut menurut teks pertanyaan) dari Phase 2.19.

## D-004 · 2026-10-13 · Nilai teknis FAQ publik

| Hal | Nilai |
|---|---|
| ID | ULID (string, tidak berurutan, cocok dengan `Id = string` di dashboard) |
| Panjang teks | pertanyaan maks. 200, jawaban maks. 800 karakter (sama dengan formulir dashboard) |
| Batas koleksi | 100 entri; lebih dari itu → 503, bukan daftar terpotong |
| Pembatasan laju | 60 permintaan per menit per IP |
| Query parameter | ditolak dengan 422 (koleksi lengkap tanpa paginasi) |
| Cache | `Cache-Control: no-store` untuk semua respons API |

Batas koleksi dan laju bisa diubah lewat `PINTU_PUBLIC_FAQ_MAX_ITEMS` dan `PINTU_PUBLIC_API_REQUESTS_PER_MINUTE`.

## D-005 · 2026-10-13 · Database pengujian

`composer test` memakai SQLite di memori. `composer test:mysql` menjalankan tes yang sama di database MySQL lokal `DB_TEST_DATABASE` (saat ini `pintu`) dan **mereset isinya**. Selama `pintu` juga dipakai sebagai database pengembangan, datanya bisa hilang setiap kali tes MySQL dijalankan. Buat database terpisah (mis. `pintu_testing`) begitu ada data lokal yang perlu dipertahankan.

## D-006 · 2026-10-13 · Laravel Cloud

Target hosting produksi adalah Laravel Cloud dengan root directory = root repository. Sebelum go-live: aktifkan rate limiting di edge Laravel Cloud, karena di Cloud Laravel memercayai semua proxy sehingga IP pengunjung untuk pembatasan laju di aplikasi bisa dipalsukan. Isi `CORS_ALLOWED_ORIGINS` hanya bila ada origin lain yang perlu membaca API.

## D-007 · 2026-10-13 · Login pegawai dengan Laravel Sanctum

Login diperiksa server dengan sesi cookie Laravel Sanctum (mode SPA, satu origin dengan portal dan dashboard). Tidak ada token di peramban; akun statis prototipe di `public/assets/js/main.js` dihapus.

| Hal | Keputusan |
|---|---|
| Alur | `GET /sanctum/csrf-cookie` → `POST /api/masuk` (`nip`, `sandi`, `ingat`) → `GET /api/sesi` → `POST /api/keluar` |
| Asal permintaan | Sesi hanya berlaku untuk permintaan dari origin PINTU sendiri (dikenali dari `Referer`/`Origin`; halaman mengirim `referrerPolicy: "same-origin"`). Login dari tempat lain ditolak 400. Token bearer diabaikan; tabel `personal_access_tokens` tidak dibuat. |
| Akun | NIP 18 digit unik; peran `administrator` (Administrator) atau `pegawai` (Pegawai UPTD); status `pending`, `active`, `suspended`, `deactivated`. Peran dan status tidak bisa diisi massal. |
| Akses | Hanya akun `active` yang bisa masuk; akun yang dinonaktifkan langsung keluar pada permintaan berikutnya, termasuk dashboard dan cookie "Ingat perangkat ini" (token ingatnya diganti) |
| Sesi | Berakhir setelah 8 jam tanpa aktivitas atau saat peramban ditutup; "Ingat perangkat ini" = 7 hari. ID sesi diganti saat masuk; sesi dihancurkan saat keluar. Halaman portal publik tidak memulai sesi dan tidak memasang cookie. |
| Percobaan gagal | Setiap percobaan dihitung sebelum sandi diperiksa (dihapus setelah berhasil masuk): maks. 5 per NIP+IP per menit dan 20 per NIP per 15 menit, ditambah 30 permintaan login per IP per menit. NIP tak dikenal dan sandi salah mendapat jawaban (dan waktu respons) yang sama; status akun baru disebut setelah sandi benar. |
| Kata sandi | Minimal 12 karakter berisi huruf dan angka. Spasi di awal dan akhir tidak dipangkas. `sandi` dan `sandi_ulang` tidak pernah disimpan di sesi sebagai isian lama saat validasi gagal. |
| Jejak | Log aplikasi `auth.login`, `auth.logout`, `auth.failed`, `auth.lockout`, `auth.inactive`, `auth.activated`, tanpa kata sandi |
| Administrator pertama | `php artisan pintu:create-admin`; tidak ada akun bawaan di produksi. Di terminal, kata sandi diketik dan akun langsung aktif. Tanpa mode interaktif (tab *Commands* Laravel Cloud) tidak ada kata sandi yang dicetak: akun `pending` mendapat tautan aktivasi bertanda tangan, berlaku 60 menit, sekali pakai (kuncinya terikat pada hash kata sandi), yang bisa diganti dengan `php artisan pintu:activation-link`. `php artisan db:seed` hanya membuat akun admin lokal untuk pengembangan. |

Batasan yang diketahui: cookie "Ingat perangkat ini" kedaluwarsa di peramban setelah 7 hari, tetapi server menerimanya sampai token ingatnya diganti (saat keluar atau saat akun dinonaktifkan). Data dashboard yang tersimpan di IndexedDB peramban tidak dihapus saat keluar.

Belum dibuat: manajemen akun dari dashboard, penugasan modul untuk Pegawai UPTD, ganti dan reset kata sandi, MFA.

## D-008 · 2026-10-13 · Manajemen akun oleh Administrator

Administrator mengelola akun pegawai dari halaman *Akun Pegawai* di dashboard. Ini melengkapi D-007: manajemen akun dari dashboard dan reset kata sandi oleh Administrator kini tersedia.

| Hal | Keputusan |
|---|---|
| Akses | Hanya Administrator yang aktif. Pegawai UPTD tidak melihat menunya dan server menolaknya dengan `403`. |
| Akun baru | NIP 18 digit, nama, surel (opsional), dan peran. Akun dibuat `pending` tanpa kata sandi yang bisa dipakai. Administrator mendapat tautan aktivasi (60 menit, sekali pakai) untuk dikirim kepada pemiliknya, yang memilih kata sandinya sendiri. Tautan hanya ditampilkan sekali. |
| Ubah data | Nama, surel, dan peran. NIP tidak bisa diubah. |
| Status | *Tangguhkan* untuk sementara (bisa diaktifkan kembali dengan kata sandi lama) atau *nonaktifkan* bila pegawai pindah atau pensiun (hanya bisa dipakai lagi lewat tautan aktivasi baru). Akun yang ditangguhkan atau dinonaktifkan kehilangan perangkat yang diingat dan keluar pada permintaan berikutnya. Akun tidak pernah dihapus, agar jejaknya tetap ada. |
| Atur ulang kata sandi | Menerbitkan tautan aktivasi baru. Kata sandi lama, sesi, perangkat yang diingat, dan tautan sebelumnya langsung tidak berlaku. |
| Akun sendiri | Administrator tidak bisa mengubah peran atau status akunnya sendiri dan tidak bisa mengatur ulangnya, sehingga selalu ada minimal satu Administrator aktif. |
| Pemulihan | Bila Administrator satu-satunya lupa kata sandi: `php artisan pintu:activation-link <nip> --reset` di server (tab *Commands* Laravel Cloud). |
| Jejak | Log aplikasi `account.created`, `account.updated`, `account.status`, dan `account.activation-link` dengan ID Administrator yang melakukannya. |

Model kepercayaan: Administrator yang memegang tautan aktivasi bisa saja memakainya sendiri. Karena itu tautan dikirim hanya kepada pemilik akun lewat kanal pribadi, dan setiap penerbitan tautan tercatat di log.

Belum dibuat: penugasan modul untuk Pegawai UPTD, ganti kata sandi sendiri dari dashboard, pengiriman tautan lewat surel, waktu login terakhir di daftar akun, MFA.

## D-009 · 2026-10-13 · Halaman login setinggi layar

Halaman Login Pegawai, dan halaman aktivasi yang memakai tata letak yang sama, selalu tepat setinggi layar dan tidak pernah bisa digulir di ukuran layar berapa pun. Di layar pendek jaraknya dirapatkan, lalu bagian pelengkap disembunyikan bertahap: daftar peran di kolom kiri, catatan keamanan, tombol SSO (belum tersedia), lalu salam dan subjudul kartu. Di layar sempit kolom kiri menjadi bilah lambang; di ponsel mendatar isian NIP dan kata sandi bersebelahan. Bila kartu tetap tidak muat, misalnya pesan galat panjang di layar yang sangat pendek, kartu dikecilkan secukupnya.

## D-010 · 2026-10-13 · Penugasan modul untuk Pegawai UPTD

Administrator menentukan modul dashboard yang dikelola tiap Pegawai UPTD, di panel akun pada halaman *Akun Pegawai*. Ini melengkapi D-007: penugasan modul untuk Pegawai UPTD kini tersedia.

| Hal | Keputusan |
|---|---|
| Modul | 18 modul, satu per menu konten: Pesan & Pengaduan, Statistik Layanan, Berita & Pengumuman, Dokumentasi Kegiatan, Regulasi & Unduhan, Tanya Jawab, Persyaratan Layanan, Jam Pelayanan, Samsat Keliling, Papan Layanan, Tarif & Simulasi, Tentang UPTD, Visi & Misi, Struktur Organisasi, Kontak & Kanal, Beranda, Halaman Statis, dan Jadwal Pemutakhiran. Kuncinya ada di [docs/api.md](api.md#modul-dashboard). |
| Selalu tersedia | Ringkasan, Absensi Lapangan, Kalkulator PKB, Pengaturan, dan Panduan untuk semua pegawai. Alur Publikasi tampil bila pegawai mengelola Berita & Pengumuman, Dokumentasi Kegiatan, Regulasi & Unduhan, atau Persyaratan Layanan, dan hanya berisi konten dari modulnya. |
| Administrator | Selalu mengelola semua modul tanpa perlu ditugaskan. |
| Akun baru | Tanpa modul sampai Administrator mencentangnya; modul bisa dipilih sejak akun dibuat. |
| Dashboard | Menu samping, pencarian, menu "Buat konten", Ringkasan (kartu, antrean kerja, grafik pesan), dan Alur Publikasi hanya memuat modul pegawai. Membuka alamat modul lain menampilkan pesan bahwa modul itu belum ditugaskan. Pengelola Jadwal Pemutakhiran memantau jadwal semua modul; pegawai lain hanya jadwal modulnya. |
| Penegakan | Server menyimpan penugasan dan mengirimkannya lewat `/api/sesi`. Selama konten dashboard masih tersimpan di peramban (IndexedDB), pembatasan ini baru mengatur tampilan. Endpoint konten di server yang kelak dibuat wajib menolak pegawai yang tidak mengelola modulnya. |
| Jejak | Perubahan modul tercatat di log `account.created` dan `account.updated`. |

Perubahan modul berlaku saat dashboard pegawai dimuat ulang.

Belum dibuat: peran alur per modul (penyedia, pemeriksa, penyetuju, pengelola publikasi) di server, dan pembatasan *Pengaturan › Situs* serta *Pengaturan › Data* untuk Administrator.

## D-011 · 2026-10-13 · Tanya Jawab tersimpan di server

Konten dashboard pindah ke server satu modul demi satu, dimulai dari Tanya Jawab. Ini melanjutkan D-010: untuk Tanya Jawab, penugasan modul kini ditegakkan server.

| Hal | Keputusan |
|---|---|
| Penyimpanan | Mode campuran: Tanya Jawab dibaca dan ditulis lewat API PINTU (`/api/koleksi/faq`, mengikuti kontrak REST dashboard). Modul lain, pengaturan, dan unggahan tetap di IndexedDB peramban sampai gilirannya. |
| Akses | Administrator dan Pegawai UPTD yang mengelola Tanya Jawab boleh melihat, menambah, menyunting, dan mengubah urutan. Pegawai lain ditolak `403`. |
| Hapus | Hanya Administrator. Pegawai menyembunyikan entri dengan sakelar *Tampilkan di portal* atau menariknya dari portal. |
| Isian | Pertanyaan (maks. 200 karakter) dan jawaban (maks. 800) wajib, tanpa karakter kontrol selain tab dan baris baru, dan harus berisi teks yang terlihat; syaratnya sama dengan syarat tampil di API publik (GC18-04). Status (*Draf*, *Terbit*, *Ditarik*), *Untuk warga*, dan *Tampilkan di portal* selalu dikirim eksplisit. Entri baru di formulir mulai sebagai draf yang belum untuk warga. |
| Portal | API publik hanya memberikan entri yang terbit, untuk warga, dan ditampilkan (GC18-01–03); dashboard menandainya *Di portal*. Beranda portal belum membaca API ini. |
| Urutan | Entri baru ditaruh di akhir daftar. Mengubah urutan tidak dihitung sebagai suntingan, jadi waktu *diperbarui* tetap. |
| Data contoh | Tanya jawab contoh di IndexedDB tidak dipindahkan ke server, karena setiap teks perlu diperiksa sebelum terbit (GC18-05). |
| Jejak | Setiap perubahan tercatat di log aktivitas server (tabel `activities`: siapa, apa, kapan), dalam transaksi yang sama dengan perubahannya. Ringkasan menggabungkannya dengan log aktivitas peramban. Pegawai hanya melihat aktivitas modulnya. Log server tidak bisa dikosongkan dari dashboard. |
| Cadangan | *Unduh cadangan* menyertakan Tanya Jawab dari server. *Pulihkan dari cadangan*, *Kosongkan log aktivitas*, dan *Kembalikan ke data awal* hanya mengubah data di peramban. |

Belum dibuat: beranda portal membaca `GET /api/public/faq`, modul lain di server, dan impor Tanya Jawab dari berkas cadangan ke server.

## D-012 · 2026-10-13 · Beranda menampilkan Tanya Jawab dari API publik

Bagian *Tanya jawab* di beranda kini menampilkan tanya jawab yang dikelola di dashboard. Ini melengkapi D-011: beranda portal membaca `GET /api/public/faq`.

| Hal | Keputusan |
|---|---|
| Sumber | `public/assets/js/main.js` memuat `GET /api/public/faq` saat beranda dibuka. Daftar statis lama dihapus dari halaman, jadi yang tampil hanya entri yang terbit, untuk warga, dan ditampilkan, dalam urutan dashboard. Halaman portal tetap berkas statis yang disajikan apa adanya. |
| Tampilan | Akordeon yang sama dengan sebelumnya. Pertanyaan dan jawaban dipasang sebagai teks polos: baris baru di jawaban dipertahankan, markup tampil sebagai teks, dan URL tidak menjadi tautan (GC18-06). |
| Kosong | Bila tidak ada entri yang *Di portal*, bagian Tanya Jawab disembunyikan. |
| Gagal | Bila API gagal atau tidak menjawab dalam 10 detik, bagian itu menampilkan "Tanya jawab belum dapat dimuat." dengan tombol *Coba lagi*. Tidak ada daftar cadangan, agar entri yang sudah ditarik tidak muncul kembali. |
| Tanpa JavaScript | Bagian itu meminta pengunjung mengaktifkan JavaScript. |

Batasan yang diketahui: setiap kunjungan beranda memakai satu permintaan dari batas laju API publik (D-004: 60 per menit per IP). Pengunjung yang berbagi satu IP, misalnya lewat CGNAT operator seluler atau jaringan kantor, bisa melihat pesan gagal bila kunjungan dari IP itu melebihi batas; naikkan `PINTU_PUBLIC_API_REQUESTS_PER_MINUTE` bila perlu. Tautan di jawaban lama (mis. ke halaman persyaratan) tidak bisa dibuat ulang selama API hanya memberikan teks polos.

## D-013 · 2026-10-13 · Samsat Keliling tersimpan di server; batas laju API publik 300

Samsat Keliling menjadi modul kedua yang tersimpan di server, dengan pola yang sama seperti Tanya Jawab (D-011). Beranda dan halaman Jadwal portal kini menampilkan jadwal dari dashboard.

| Hal | Keputusan |
|---|---|
| Penyimpanan | Jadwal dibaca dan ditulis lewat `/api/koleksi/keliling`. Satu entri adalah satu lokasi pada satu hari (Senin–Sabtu) dengan jam mulai dan selesai (WITA), kecamatan, layanan, catatan, dan sakelar *Tampilkan di portal* (`aktif`). |
| Akses | Administrator dan Pegawai UPTD yang mengelola Samsat Keliling boleh menambah, menyunting, dan **menghapus** jadwal; jadwal adalah data operasional, bukan konten editorial seperti Tanya Jawab. Pengelola Jadwal Pemutakhiran boleh melihat daftarnya (hanya baca) untuk memantau waktu pembaruannya. Pegawai lain ditolak `403`. |
| Isian | Jam selesai harus setelah jam mulai, juga saat hanya salah satunya diubah. Lokasi (maks. 120 karakter), kecamatan (60), layanan (80), dan catatan (300, boleh kosong) berupa teks polos tanpa karakter kontrol. |
| Portal | `GET /api/public/keliling` memberikan jadwal aktif saja, urut hari lalu jam, tanpa ID. Beranda menampilkan jadwal hari ini; halaman Jadwal menampilkan Senin–Jumat minggu ini, ditambah Sabtu bila ada jadwalnya, dan beralih ke minggu depan setelah hari terakhir lewat. Teks dipasang sebagai teks polos. Bila API gagal, tampil pesan dan tombol *Coba lagi*; rotasi contoh di `main.js` dihapus. |
| Data contoh | Jadwal contoh di peramban dan di `main.js` tidak dipindahkan ke server, karena lokasinya belum diverifikasi petugas. |
| Jejak | Penambahan, perubahan, dan penghapusan tercatat di log aktivitas server, misalnya "menambahkan Senin · Kantor Kelurahan Oebobo". |
| Batas laju | Bawaan `PINTU_PUBLIC_API_REQUESTS_PER_MINUTE` naik dari 60 menjadi **300** permintaan per menit per IP, **menggantikan nilai di D-004**. Batas ini dipakai bersama semua API publik; satu kunjungan beranda kini memakai dua permintaan (Tanya Jawab dan Samsat Keliling), dan pengunjung yang berbagi satu IP (CGNAT seluler, jaringan kantor) perlu ruang lebih. |

Belum dibuat: penyesuaian jadwal (libur, jam khusus) di server dan modul lain di server.

## D-014 · 2026-10-13 · Jam Pelayanan tersimpan di server

Jam Pelayanan menjadi modul ketiga yang tersimpan di server (D-011, D-013) dan pengaturan pertama yang tidak lagi tersimpan di peramban. Status loket, hitung mundur, dan daftar jam di portal kini mengikuti dashboard.

| Hal | Keputusan |
|---|---|
| Penyimpanan | Jam loket per hari (Senin–Minggu, Minggu mewakili hari libur), batas penerimaan berkas, catatan untuk warga, dan pemberitahuan perubahan disimpan sebagai satu dokumen pengaturan (`/api/pengaturan/jam`, tabel `settings`). Penyesuaian jadwal (loket tutup atau jam khusus pada satu tanggal, satu penyesuaian per tanggal) disimpan sebagai koleksi `/api/koleksi/penyesuaian`. |
| Akses | Administrator dan Pegawai UPTD yang mengelola Jam Pelayanan boleh menyunting jam, serta menambah, menyunting, dan menghapus penyesuaian. Pegawai lain ditolak `403`. Semua pegawai boleh melihat kapan pengaturan server terakhir disimpan (`GET /api/pengaturan`), untuk Jadwal Pemutakhiran. |
| Belum disimpan | Sebelum jam loket pertama kali disimpan, dashboard menampilkan semua hari tutup dan portal menyatakan "Jam loket belum tersedia". Jam contoh di peramban dan di `main.js` tidak dipindahkan, karena belum diverifikasi petugas. |
| Portal | `GET /api/public/jam` memberikan jam per hari, batas berkas, catatan, pemberitahuan, dan penyesuaian mulai hari ini (WITA). Status buka/tutup dan hitung mundur memperhitungkan penyesuaian, termasuk saat mencari jam buka berikutnya (hingga dua pekan ke depan). Tabel jam di halaman Jadwal, ringkasan di halaman Kontak, dan footer semua halaman diisi dari API; halaman Jadwal juga mendaftar penyesuaian mendatang. Bila API gagal, portal menyatakannya dan tidak menebak jam. |
| Jejak | Penyimpanan jam ("memperbarui Jam Pelayanan", hanya bila ada perubahan) dan setiap penyesuaian ("menambahkan 2026-12-25 · Hari Raya Natal") tercatat di log aktivitas server. |

Satu kunjungan beranda kini memakai tiga permintaan dari batas laju API publik (D-013).

Belum dibuat: modul lain di server, dan pengumuman otomatis di portal saat penyesuaian ditambahkan.

## D-015 · 2026-10-13 · Papan Layanan tersimpan di server

Papan Layanan menjadi modul keempat yang tersimpan di server (D-011, D-013, D-014). Papan layanan di beranda kini menampilkan isi dari dashboard, bukan data contoh.

| Hal | Keputusan |
|---|---|
| Penyimpanan | Nomor antrean yang dilayani, loket dan layanannya, perkiraan waktu tunggu, selisihnya dari kemarin, status tiap loket (Buka, Istirahat, Tutup; maks. 12 loket), dan catatan disimpan sebagai dokumen pengaturan `papan` (`/api/pengaturan/papan`). |
| Waktu pembaruan | Server mengisi waktu *diperbarui* setiap kali isi papan berubah; waktu dari peramban diabaikan. Menyimpan isi yang sama tidak mengubah waktunya dan tidak dicatat. |
| Akses | Administrator dan Pegawai UPTD yang mengelola Papan Layanan. Pegawai lain ditolak `403`; Ringkasan mereka memakai waktu simpan papan saja. |
| Portal | `GET /api/public/papan` memberikan isi papan tanpa ID loket. Beranda menampilkan nomor antrean, waktu tunggu, selisih, dan status loket **hanya pada hari yang sama dengan pembaruannya** (WITA); papan yang belum diperbarui hari ini menampilkan "Belum diperbarui hari ini" dan waktu pembaruan terakhirnya, agar antrean kemarin tidak tampil sebagai antrean sekarang. Sebelum pertama kali disimpan, papan menyatakan belum tersedia. Label "Pratinjau · data contoh" diganti waktu pembaruan. Diganti D-050: isi terakhir tampil setiap hari. |
| Data contoh | Isi papan contoh di peramban tidak dipindahkan ke server. |

Satu kunjungan beranda kini memakai empat permintaan dari batas laju API publik (D-013).

Belum dibuat: kotak *Pengumuman* di papan beranda masih contoh statis; isinya kelak dari Berita & Pengumuman.

## D-016 · 2026-10-13 · Pesan & Pengaduan tersimpan di server

Formulir Kontak di portal kini benar-benar mengirim pesan ke server, dan pesan dikelola dari halaman *Pesan & Pengaduan* di dashboard. Sebelumnya formulir itu hanya demo: tidak ada yang terkirim dan nomor tiketnya acak di peramban.

| Hal | Keputusan |
|---|---|
| Formulir portal | `POST /api/public/pesan`: jenis, nama (opsional), email atau nomor WhatsApp (**wajib**, agar bisa dibalas), layanan, isi (10–2.000 karakter), dan persetujuan penggunaan data. Pengirim mendapat nomor tiket dari server, mis. `PINTU-7KQ2MX`. |
| Anti-spam | Isian tersembunyi (*honeypot*) yang hanya diisi bot: kiriman seperti itu dijawab seolah berhasil tetapi tidak disimpan. Ditambah maks. **5 pesan per jam per IP**. Tanpa CAPTCHA, layanan pihak ketiga, atau cookie. |
| Dashboard | Administrator dan pengelola Pesan & Pengaduan membaca pesan, mencatat pesan dari kanal lain (kotak saran, SP4N-LAPOR!, WhatsApp, telepon), mengubah status (Baru, Diproses, Selesai), dan menambah tanggapan. Pegawai lain ditolak `403`. |
| Keutuhan | Isi dan identitas pengirim tidak bisa diubah setelah diterima. Tanggapan hanya bisa ditambah, tidak diubah atau dihapus, dan dicatat atas nama akun yang menulisnya. Pegawai yang pertama menangani pesan tercatat sebagai penanganannya. |
| Hapus | **Hanya Administrator.** Pegawai menutup pesan dengan menandainya selesai. Tanggapan ikut terhapus. |
| Masa simpan | **Tidak dihapus otomatis**, sesuai kebijakan privasi portal (mengikuti ketentuan kearsipan). Masa simpan pasti diputuskan kemudian. |
| Data pribadi | Log aplikasi dan log aktivitas hanya mencatat nomor tiket, tidak pernah nama, kontak, atau isi pesan. |
| Data contoh | Pesan contoh di peramban tidak dipindahkan ke server. |

Belum dibuat: pemberitahuan surel atau WhatsApp kepada petugas saat pesan masuk, pengecekan status tiket oleh warga, dan masa simpan otomatis.

## D-017 · 2026-10-13 · Tarif & Simulasi tersimpan di server

Tarif & Simulasi kini tersimpan di server. Simulasi PKB di beranda dan halaman Layanan menghitung dengan tarif dari dashboard, bukan lagi nilai contoh yang tertanam di kode portal.

| Hal | Keputusan |
|---|---|
| Penyimpanan | Opsen PKB (0–100%), denda keterlambatan (0–10% per bulan), maksimal bulan denda (0–60), SWDKLLJ sepeda motor dan mobil (Rp0–Rp10.000.000), nilai awal simulasi (pokok PKB, jenis kendaraan, bulan terlambat), dan catatan di bawah simulasi (maks. 300 karakter) disimpan sebagai dokumen pengaturan `tarif` (`/api/pengaturan/tarif`). |
| Akses | Menyimpan: Administrator dan Pegawai UPTD yang mengelola Tarif & Simulasi; pegawai lain ditolak `403`. Membaca: **semua pegawai yang login**, karena Kalkulator PKB terbuka untuk semua pegawai (D-010) dan tarif yang sama memang diumumkan di portal. |
| Sebelum disimpan | Semua tarif bernilai nol. Portal menyatakan simulasi belum tersedia dan Kalkulator PKB menampilkan peringatan. Tidak ada tarif contoh yang dipakai sebagai cadangan. |
| Portal | `GET /api/public/tarif` memberikan tarif dan waktu penyimpanannya. Simulasi di beranda dan halaman Layanan, label tile (opsen, denda, maks. bulan), dan tabel asumsi di halaman Layanan diisi dari sana. Catatan dari dashboard menggantikan keterangan di bawah simulasi; bila kosong, keterangan bawaan tetap tampil. Catatan "Asumsi contoh. Wajib diverifikasi petugas sebelum terbit." diganti tanggal pembaruan tarif. Selama dimuat, sebelum tarif disimpan, atau bila API gagal, simulasi dinonaktifkan dan keterangannya tampil di bawah kanvas, dengan tombol coba lagi saat gagal. |
| Simulasi | Mengganti jenis kendaraan tidak lagi mengganti pokok PKB ke nilai contoh mobil (Rp2.450.000) yang tertanam di kode. Bulan terlambat dibatasi maksimal bulan denda. |
| Data contoh | Tarif contoh di peramban tidak dipindahkan ke server. |

Satu kunjungan beranda kini memakai lima permintaan dari batas laju API publik (D-013).

Belum dibuat: tanggal mulai berlaku tarif dan riwayat nilai tarif sebelumnya (log aktivitas hanya mencatat "memperbarui Tarif & Simulasi").

## D-018 · 2026-10-13 · Statistik Layanan tersimpan di server; hanya angka terverifikasi yang terbit

Statistik Layanan kini tersimpan di server. Dasbor transparansi di beranda menampilkan angka dari dashboard, dan hanya bila statusnya Terverifikasi pimpinan.

| Hal | Keputusan |
|---|---|
| Penyimpanan | Dokumen pengaturan `statistik` (`/api/pengaturan/statistik`) memuat status (Ilustrasi atau Terverifikasi), tahun data, dan catatan (maks. 300 karakter). Isinya empat kategori tetap: Transaksi pelayanan, Penerimaan pajak, Samsat Keliling, dan Kepuasan masyarakat (sejak D-055 tiga: Penerimaan pajak diisi otomatis dari Laporan Penerimaan). Tiap kategori punya nama tab, subjudul, judul dan satuan grafik, **empat angka utama** (label, nilai, satuan, perubahan dalam persen, dan apakah kenaikan bermakna baik), serta **12 nilai bulanan Januari–Desember**. |
| Akses | Administrator dan Pegawai UPTD yang mengelola Statistik Layanan; pegawai lain ditolak `403`. |
| Terbit | **Hanya statistik berstatus Terverifikasi yang tampil di portal** (keputusan pemilik). Selama berstatus Ilustrasi atau belum pernah disimpan, `GET /api/public/statistik` tidak memberikan angka apa pun, dan beranda menyatakan "Statistik layanan belum diterbitkan." Label "Data ilustrasi untuk keperluan desain." dihapus. |
| Rentang waktu | Tombol *Tahun ini*, *12 bln*, *3 bln*, *30 hari*, dan *Hari ini*, serta garis tren di tiap angka utama, **dihapus** (keputusan pemilik). Angkanya selama ini dikarang dari data contoh (dikalikan faktor tetap dan diberi gelombang buatan), padahal data dashboard hanya berisi angka utama dan nilai bulanan. |
| Grafik | Dua belas batang berlabel Januari–Desember tahun data. Bulan berjalan disorot bila tahun datanya tahun ini (WITA). Sebelumnya batang diberi label 12 bulan terakhir walaupun datanya Januari–Desember. |
| Catatan | Di bawah dasbor tampil tahun data, keterangan terverifikasi pimpinan, tanggal pembaruan, dan catatan dari dashboard. |
| Data contoh | Angka contoh di peramban tidak dipindahkan ke server. Sebelum statistik pertama kali disimpan, keempat kategori dan label angka utamanya sudah tersedia, dengan semua angka nol dan status Ilustrasi. |

Satu kunjungan beranda kini memakai enam permintaan dari batas laju API publik (D-013).

Belum dibuat: data per rentang waktu, data tahun-tahun sebelumnya, dan perhitungan otomatis dari transaksi.

## D-019 · 2026-10-13 · Kontak & Kanal tersimpan di server

Kontak & Kanal kini tersimpan di server. Footer semua halaman portal dan halaman Kontak & Pengaduan menampilkan alamat, nomor kontak, dan kanal pengaduan dari dashboard, bukan alamat dan nomor contoh.

| Hal | Keputusan |
|---|---|
| Penyimpanan | Dokumen pengaturan `kontak` (`/api/pengaturan/kontak`) memuat nama kantor, alamat, kota, provinsi, telepon, WhatsApp dan catatannya, surel, media sosial (maks. 8 akun), tautan Google Maps, catatan lokasi, janji waktu balasan, dan kanal pengaduan resmi (maks. 8). |
| Akses | Administrator dan Pegawai UPTD yang mengelola Kontak & Kanal; pegawai lain ditolak `403`. |
| Tautan dan nomor | Server hanya menerima alamat `http(s)://`, `mailto:`, `tel:`, jangkar `#…`, atau halaman portal (mis. `jadwal.html`, `kontak.html#masukan`). Skema lain seperti `javascript:` ditolak server dan juga diabaikan portal. Telepon minimal 6 angka dan WhatsApp minimal 9 angka. Portal membuat tautan `tel:` dan `wa.me` dengan kode negara +62 dari nomor yang diawali 0. |
| Portal | `GET /api/public/kontak` (tanpa ID butir) mengisi footer di semua halaman (alamat, telepon, surel). Di halaman Kontak, API ini juga mengisi daftar kontak, tombol Google Maps, catatan lokasi, janji waktu balasan, dan kanal pengaduan. Baris yang tidak diisi disembunyikan. Catatan "Alamat dan nomor kontak diisi setelah verifikasi." dan label "contoh akun" dihapus. Sebelum disimpan, portal menyatakan alamat, nomor kontak, dan kanal pengaduan belum tersedia. Bila API gagal, portal menampilkan keterangannya dengan tombol coba lagi. |
| Data contoh | Kontak contoh di peramban tidak dipindahkan ke server. Kanal pengaduan (mis. SP4N-LAPOR!, kotak saran, Ombudsman) diisi petugas di dashboard. |

Setiap kunjungan halaman portal kini memakai satu permintaan tambahan dari batas laju API publik (D-013); beranda memakai tujuh.

Belum dibuat: ringkasan "3 kanal" di halaman Layanan dan peta kanal di beranda masih teks statis.

## D-020 · 2026-10-13 · Visi & Misi tersimpan di server; unggahan maklumat ditunda

Visi & Misi kini tersimpan di server, dan halaman Visi & Misi di portal membaca isinya dari API.

| Hal | Keputusan |
|---|---|
| Penyimpanan | Dokumen pengaturan `visiMisi` (`/api/pengaturan/visiMisi`) memuat sumber dan rumusan visi, misi (maks. 10, dengan kata kunci), kontribusi PINTU (maks. 6), nilai dasar ASN (maks. 10, huruf satu atau dua karakter), serta maklumat pelayanan (isi dan penandatangan). |
| Isi awal | **Teks resmi yang sudah tampil di portal menjadi isi awal** (keputusan pemilik): visi Pemerintah Provinsi NTT, lima misi, dua kontribusi, tujuh nilai BerAKHLAK, dan maklumat. Halaman tidak pernah kosong; petugas cukup mengubah bila ada perubahan. |
| Akses | Administrator dan Pegawai UPTD yang mengelola Visi & Misi; pegawai lain ditolak `403`. |
| Berkas maklumat | **Unggahan PDF ditunda** (keputusan pemilik). Server menolak berkas pada maklumat, dan dashboard menampilkan keterangan sebagai pengganti isian unggahan. Tombol "Unduh maklumat (PDF)" di portal tetap mengarah ke halaman Regulasi & Unduhan. Unggahan dirancang bersama Berita dan Regulasi & Unduhan, termasuk tempat penyimpanan berkas di Laravel Cloud. |
| Portal | `GET /api/public/visi-misi` (tanpa ID butir dan tanpa berkas) mengisi visi, misi, kontribusi, nilai, dan maklumat. Bagian tampil setelah isinya dimuat; bagian tanpa butir disembunyikan. Jumlah pada judul ("Lima misi.", "mendukung dua misi provinsi", angka nilai inti) mengikuti isinya. Bagian akhir visi dan kalimat terakhir maklumat tetap bernada redup seperti desain sebelumnya. Bila API gagal, keterangan dan tombol coba lagi tampil di bawah visi. |

Belum dibuat: unggahan berkas maklumat ke server.

## D-021 · 2026-10-14 · Tentang UPTD tersimpan di server; unggahan foto ditunda

Tentang UPTD kini tersimpan di server, dan halaman Profil di portal membaca isinya dari API. Keputusan pemilik untuk Visi & Misi (D-020) diterapkan dengan cara yang sama.

| Hal | Keputusan |
|---|---|
| Penyimpanan | Dokumen pengaturan `profil` (`/api/pengaturan/profil`) memuat judul pembuka dan lanjutannya, pengantar, keterangan foto gedung, kedudukan (judul, lanjutan, deskripsi), tabel identitas (maks. 12 baris), tugas dan fungsi (maks. 12, dengan kata kunci), serta sambutan pimpinan (kutipan, nama, jabatan). |
| Isi awal | Teks yang sudah tampil di halaman Profil menjadi isi awal, seperti Visi & Misi. Nama "[Nama Kepala UPTD]" hanya tempat isian, jadi isi awalnya kosong. Selama nama kosong, portal menampilkan jabatan saja. |
| Akses | Administrator dan Pegawai UPTD yang mengelola Tentang UPTD; pegawai lain ditolak `403`. |
| Foto | **Unggahan foto gedung dan foto Kepala UPTD ditunda**, sama seperti berkas maklumat (D-020). Server menolak foto, dan dashboard menampilkan keterangan sebagai pengganti isian unggahan. Portal tetap menampilkan ilustrasi. |
| Portal | `GET /api/public/profil` (tanpa ID butir dan tanpa foto) mengisi judul, pengantar, keterangan foto, kedudukan, tabel identitas, tugas dan fungsi, serta sambutan. Baris "Dasar hukum" yang menautkan ke Regulasi & Unduhan tetap di akhir tabel identitas. Bagian tampil setelah isinya dimuat; tugas tanpa butir disembunyikan. Lanjutan judul dan kalimat terakhir sambutan tetap bernada redup. Bila API gagal, keterangan dan tombol coba lagi tampil di bawah judul. |

Belum dibuat: unggahan foto ke server. Keterangan "Senin–Sabtu · jam layanan di halaman Jadwal" di bawah foto gedung masih teks statis.

## D-022 · 2026-10-14 · Persyaratan Layanan tersimpan di server dengan alur persetujuan

Persyaratan Layanan kini tersimpan di server. Ini koleksi pertama yang memakai alur publikasi di server: Draf → Diperiksa → Menunggu persetujuan → Terbit, dengan Dikembalikan dan Arsip. Halaman Layanan dan bagian *Layanan utama* di beranda membaca layanan yang terbit dari API.

| Hal | Keputusan |
|---|---|
| Penyimpanan | Tabel `services` menyimpan nama, slug (juga jangkar di halaman Layanan), ringkasan, loket, jenis (`layanan` atau `tambahan`), cek fisik, non-tunai, dapat diwakilkan, label (maks. 6), persyaratan (1–20 berkas dengan jumlah), catatan, tanda unggulan (tab beranda), urutan, serta kolom alur: status, unit penyedia, pemeriksa, catatan revisi, waktu terbit, dan riwayat langkah. |
| Alur dan akses | **Administrator yang menerbitkan** (keputusan pemilik). Pengelola Persyaratan Layanan menyiapkan draf, mengajukan, memeriksa, meneruskan ke penyetuju, mengembalikan dari tahap pemeriksaan (dengan catatan), mengajukan ulang, dan memulihkan arsip ke draf. Hanya Administrator yang boleh mengubah layanan yang menunggu persetujuan atau sudah terbit: isinya, menyetujui-dan-menerbitkan, mengembalikan dari tahap persetujuan, dan menarik dari portal. Mengubah urutan dan menghapus juga khusus Administrator. Server hanya menerima langkah yang ada di alur, dan mengembalikan wajib disertai catatan revisi. Riwayat dan waktu terbit ditulis server atas nama akun yang masuk; kiriman klien untuk keduanya diabaikan. |
| Pembaca lain | Pengelola Jadwal Pemutakhiran boleh membaca daftar layanan untuk melihat kapan terakhir diperbarui, seperti Samsat Keliling (D-013). |
| Data awal | **Enam entri yang sudah tampil di halaman Layanan dimasukkan lewat migrasi berstatus Terbit** (keputusan pemilik). Isinya lima layanan dan tambahan untuk badan hukum, dengan teks persis seperti di halaman (diverifikasi petugas, Oktober 2026), serta tanda cek fisik, non-tunai, diwakilkan, label, dan unggulan dari model data dashboard. Migrasi ini ikut berjalan saat deploy. |
| Portal | `GET /api/public/layanan` memberikan layanan terbit sesuai urutan, tanpa ID dan tanpa kolom alur selain waktu terbit. Halaman Layanan menampilkan kartu tiap layanan, navigasi samping, dan persyaratan tambahan yang dilipat di kartu terakhir. Catatan sumber mencantumkan bulan terbit terakhir. Beranda menampilkan layanan unggulan sebagai tab dengan daftar centang (**keputusan pemilik: beranda ikut**); sejak [D-084](#d-084--2026-10-26--layanan-utama-beranda-tab-di-kiri-persyaratan-di-kanan) tab di kiri di bawah judul dan persyaratannya di kanan. Keterangan dalam kurung di akhir nama berkas ditampilkan redup. Bila API gagal, keterangan dan tombol coba lagi. |
| Perubahan tampilan | Tag mengikuti data: "Dapat diwakilkan" kini juga tampil di Perpanjangan STNK 5 tahun dan Duplikat STNK, dan "Kuasa: meterai Rp10.000" di Perpanjangan. Navigasi samping dan tab beranda memakai nama layanan lengkap. Keterangan di beranda memakai ringkasan layanan, sehingga kalimat khusus beranda dan tag "Ganti pemilik: lihat BBN" tidak ada lagi. |
| Dashboard | Langkah khusus Administrator tidak ditawarkan kepada pegawai lain. Penyunting layanan terkunci bagi mereka selama layanan menunggu persetujuan atau terbit. Ringkasan, antrean kerja, menu perintah, dan *Pengaturan › Data* hanya membaca layanan bila pengguna boleh membacanya. |

Kontrak alur ini (`WorkflowStatus`) disiapkan untuk dipakai juga oleh Berita, Dokumentasi, dan Regulasi & Unduhan saat pindah ke server.

Belum dibuat: peran terpisah per langkah (penyedia, pemeriksa, penyetuju, pengelola publikasi) dan versi draf untuk layanan yang sudah terbit. Saat ini layanan terbit diubah langsung oleh Administrator, atau ditarik ke arsip lalu dipulihkan ke draf.

## D-023 · 2026-10-14 · Teks Beranda tersimpan di server; teks HTML tetap sebagai isi awal

Teks beranda kini tersimpan di server: pembuka, nilai utama, judul *Layanan utama*, mitra, peta kanal, integritas, biaya, dan penutup.

| Hal | Keputusan |
|---|---|
| Penyimpanan | Dokumen pengaturan `beranda` (`/api/pengaturan/beranda`) memuat pembuka (baris atas, judul dan lanjutannya, deskripsi, label dan tujuan tombol, catatan), nilai utama (maks. 6), judul dan deskripsi *Layanan utama*, integritas, biaya, dan penutup, mitra (maks. 12, singkatan maks. 3 huruf), peta kanal (maks. 8 kelompok, masing-masing maks. 8 kanal), serta catatan notis, yang wajib dibawa, dan jaminan biaya (maks. 6). Tujuan tombol harus berupa tautan portal yang sah (`PortalLink`, D-019). |
| Akses | Administrator dan Pegawai UPTD yang mengelola Beranda; pegawai lain ditolak `403`. |
| Tampilan | **Teks yang sudah tertulis di HTML beranda tetap di sana dan menjadi isi awal di server** (keputusan pemilik). Teks itu terbaca mesin pencari dan pembuka tidak pernah kosong. Skrip menggantinya dengan isi server hanya bila dokumen sudah pernah disimpan. Bila API gagal, teks HTML yang tampil, walau mungkin sudah tidak sama dengan isi server. Setelah teks diubah, pengunjung bisa sekilas melihat teks lama sebelum berganti. Tes portal memastikan setiap teks isi awal masih ada di HTML beranda. |
| Ikon | **Ikon butir nilai utama dan peta kanal mengikuti posisinya** (keputusan pemilik): butir ke-n memakai ikon yang tertulis di posisi itu dalam HTML, dan butir tambahan memakai ikon umum. Data dashboard tidak memuat ikon. |
| Portal | `GET /api/public/beranda` (tanpa ID butir) dibaca beranda. Bagian tanpa nilai utama atau mitra disembunyikan, tombol pembuka disembunyikan bila tujuannya kosong, dan catatan pembuka, catatan notis, serta yang wajib dibawa disembunyikan bila kosong. Kalimat pertama catatan notis ditebalkan. Teks dipasang sebagai teks polos. |

Beranda kini memakai delapan permintaan dari batas laju API publik (D-013).

Belum dibuat: isi kartu harga biaya (Rp0, cek fisik), garis peta kanal yang menyesuaikan jumlah kelompok, dan teks lain di beranda yang tidak ada di dokumen ini masih statis.

## D-024 · 2026-10-14 · Halaman Statis tersimpan di server; teks HTML tetap sebagai isi awal

Kebijakan Privasi dan Syarat & Ketentuan kini tersimpan di server, dan halaman portalnya membaca isi dari API. Cara isi awal Beranda (D-023) diterapkan dengan cara yang sama.

| Hal | Keputusan |
|---|---|
| Penyimpanan | Koleksi `halaman` (`/api/koleksi/halaman`, tabel `static_pages`) memuat judul (maks. 80 karakter), lanjutan judul (maks. 80), teks kecil di atas judul (maks. 120), nama berkas (`slug`), dan isi kaya-teks (HTML, maks. 100.000 karakter). |
| Halaman tetap | **Hanya dua halaman portal yang ada, `kebijakan-privasi` dan `syarat-ketentuan`.** Setiap halaman adalah halaman portal, jadi halaman hanya disunting: tidak ditambah, diurutkan, atau dihapus, dan nama berkasnya tidak bisa diubah. Dashboard tidak lagi menawarkan *Tambah halaman* dan *Hapus halaman*. |
| Isi awal | Teks yang tertulis di HTML kedua halaman tetap di sana dan menjadi isi awal lewat migrasi, dalam bentuk yang ditulis editor dashboard (catatan draf menjadi paragraf miring). Portal menggantinya dengan isi server hanya bila halaman sudah pernah disimpan, seperti Beranda (D-023). Bila API gagal, teks HTML yang tampil. Tes memastikan teks isi awal sama dengan teks di HTML. |
| Akses | Administrator dan Pegawai UPTD yang mengelola Halaman Statis; pegawai lain ditolak `403`. Penyimpanan tercatat sebagai "memperbarui Kebijakan Privasi" atau "memperbarui Syarat & Ketentuan". |
| Isi kaya-teks | Server hanya menerima HTML seperti yang ditulis editor (`RichText`): paragraf, subjudul (`h2`, `h3`), daftar berbutir dan bernomor, kutipan, tebal, miring, garis bawah, coret, baris baru, garis pemisah, dan tautan. Atribut hanya boleh pada tautan (`href`, `target`, `rel`, `class`, `title`) dan daftar bernomor (`start`, `type`). Tujuan tautan harus berupa tautan portal yang sah (`PortalLink`, D-019). Skrip, gambar, gaya, atribut event, komentar, dan karakter kontrol ditolak dengan `422`, tidak dibuang diam-diam. |
| Portal | `GET /api/public/halaman/{slug}` (tanpa ID) dibaca halamannya. Portal tidak memasang HTML dari API secara langsung: isi diurai tanpa dijalankan (`DOMParser`), lalu dibangun ulang hanya dari elemen yang diizinkan, dengan teks sebagai teks dan tautan hanya dengan skema yang diizinkan. Teks kecil di atas judul disembunyikan bila kosong. |

Belum dibuat: halaman statis baru di portal, pratinjau di dashboard, dan tanggal *berlaku sejak* yang terisi otomatis.

## D-025 · 2026-10-14 · Jadwal Pemutakhiran tersimpan di server

Standar Jadwal Pemutakhiran kini tersimpan di server. Modul ini hanya untuk internal; portal tidak membacanya.

| Hal | Keputusan |
|---|---|
| Penyimpanan | Koleksi `pemutakhiran` (`/api/koleksi/pemutakhiran`, tabel `update_standards`) memuat nama konten, modul yang dipantau, penanggung jawab, dan frekuensi (masing-masing maks. 120 karakter), serta batas hari (bilangan bulat 1–730). Modul yang bisa dipantau hanya delapan modul yang waktu pembaruannya bisa dihitung dashboard: Samsat Keliling, Dokumentasi Kegiatan, Jam Pelayanan, Persyaratan Layanan, Berita & Pengumuman, Regulasi & Unduhan, Papan Layanan, dan Tentang UPTD. |
| Isi awal | **Delapan standar yang tampil di dashboard dimasukkan sebagai data awal lewat migrasi** (keputusan pemilik). Standar itu berasal dari usulan frekuensi di [RANCANGAN-UIUX.md](RANCANGAN-UIUX.md) bagian 9.2 dan tetap bisa diubah di dashboard. |
| Akses baca | Sesuai D-010: pengelola Jadwal Pemutakhiran dan Administrator melihat semua standar; pegawai lain hanya melihat standar modul yang mereka kelola, untuk Ringkasan. Server yang menyaring daftarnya, jadi tidak ada pegawai yang ditolak saat membuka Ringkasan. |
| Akses ubah | Administrator dan pengelola Jadwal Pemutakhiran menambah, menyunting, mengurutkan, dan **menghapus** standar (keputusan pemilik): standar adalah data internal, bukan konten portal, seperti Samsat Keliling dan penyesuaian jadwal. Pegawai lain ditolak `403`, termasuk untuk standar modulnya sendiri. |

Waktu "terakhir diperbarui" tetap dihitung dashboard dari modul yang dipantau. Untuk modul yang masih tersimpan di peramban (Berita, Dokumentasi, Unduhan), waktunya berasal dari peramban masing-masing pegawai.

## D-026 · 2026-10-14 · Pengaturan Situs tersimpan di server; hanya Administrator yang menyimpan

Pengaturan Situs kini tersimpan di server. Kaki halaman portal dan bilah pengumuman di halaman Informasi membaca isinya dari API.

| Hal | Keputusan |
|---|---|
| Penyimpanan | Dokumen pengaturan `situs` (`/api/pengaturan/situs`) memuat nama portal (maks. 40 karakter), kepanjangan (80), nama instansi (120), nama yang dikenal (60), instansi induk (160), deskripsi singkat (300), alamat portal publik, teks hak cipta (160), dan bilah pengumuman: tampil atau tidak, teks (maks. 200, wajib selama tampil), label tautan (30), dan tujuan tautan. Alamat portal dan tujuan tautan harus berupa tautan portal yang sah (`PortalLink`, D-019). |
| Akses | **Hanya Administrator yang menyimpan** (keputusan pemilik): pengaturan ini berlaku untuk seluruh portal dan bukan milik modul mana pun. Semua pegawai boleh membacanya untuk sidebar dan tautan ke portal; di dashboard, formulirnya hanya-baca bagi pegawai lain. Karena log aktivitas disusun per modul, penyimpanan ini tidak dicatat di sana, sama seperti pengelolaan akun. Waktu simpannya tetap tercatat (`GET /api/pengaturan`). |
| Portal | **Portal membaca bilah pengumuman serta deskripsi dan hak cipta di kaki halaman** (keputusan pemilik), lewat `GET /api/public/situs`, yang hanya memuat bagian itu. Nama dan logo di kepala halaman, merek di kaki halaman, judul tab, dan baris hak cipta ringkas di halaman Login tetap mengikuti HTML, supaya tidak berganti setelah halaman dimuat dan tetap terbaca mesin pencari. |
| Isi awal | Teks yang tertulis di HTML portal menjadi isi awal dan tetap tampil sampai pengaturan pertama kali disimpan, seperti Beranda (D-023). Bila API gagal, teks HTML yang tampil. Tes portal memastikan teks isi awal masih sama dengan teks di HTML. |
| Diubah | [D-082](#d-082--2026-10-25--bilah-pengumuman-pindah-ke-berita--pengumuman): bilah pengumuman pindah ke Berita & Pengumuman (pengaturan `berita`, `GET /api/public/pengumuman`); Pengaturan Situs kini hanya identitas portal. |
| Tampilan | Teks dipasang sebagai teks polos. Deskripsi atau hak cipta yang dikosongkan disembunyikan. Bilah pengumuman disembunyikan bila dimatikan atau teksnya kosong. Tanpa tujuan tautan yang sah, bilah tampil sebagai teks tanpa tautan dan tanpa label. |

Setiap halaman portal yang memiliki kaki halaman kini memakai satu permintaan tambahan dari batas laju API publik (D-013).

## D-027 · 2026-10-14 · Profil akun tersimpan di server; nama dan surel mengikuti akun

Tab *Akun* di halaman Pengaturan kini membaca dan menyimpan profil akun yang sedang masuk di server, bukan salinan di peramban.

| Hal | Keputusan |
|---|---|
| Nama dan surel | **Mengikuti akun server** (keputusan pemilik). Tab Akun menampilkannya sebagai hanya-baca; Administrator mengubahnya di Akun Pegawai (D-008). Server menolak nama atau surel yang berbeda dari akun. |
| Profil | **Jabatan, unit, dan peran dalam pengelolaan informasi disimpan per akun di server** (keputusan pemilik), di tabel `users` (`jabatan`, `unit`, `peran_informasi`). Setiap pegawai mengisi profilnya sendiri: jabatan dan unit maks. 120 karakter, dan peran salah satu dari Penyedia, Pemeriksa, Penyetuju, atau Pengelola publikasi. Profil hanya keterangan; hak akses tetap ditentukan peran akun dan modulnya. Penyimpanan profil tidak dicatat di log aktivitas. |
| Nama pelaku | Riwayat alur publikasi dan log aktivitas untuk modul yang masih tersimpan di peramban (Berita, Dokumentasi, Unduhan, Absensi) kini memakai nama akun yang sedang masuk, sama seperti modul di server. Nama di profil peramban tidak dipakai lagi. |

`GET` dan `PUT /api/pengaturan/akun` hanya membaca dan mengubah akun yang sedang masuk. Administrator belum melihat profil pegawai lain di Akun Pegawai.

## D-028 · 2026-10-14 · Unggahan disimpan di Laravel Cloud Object Storage

Berkas yang diunggah dari dashboard kini bisa disimpan di server. Ini fondasinya: modul yang memakai unggahan pindah ke server di slice berikutnya, dan sampai saat itu dashboard tetap menyimpan unggahannya di peramban. Semua keputusan di bawah adalah keputusan pemilik atas rancangan yang diajukan.

| Hal | Keputusan |
|---|---|
| Tempat simpan | Laravel Cloud Object Storage (Cloudflare R2), dikelola dari Laravel Cloud, bukan dari akun Cloudflare sendiri. Setiap environment memakai dua bucket: bucket privat sebagai disk bawaan dan bucket publik dengan nama disk `public`. Laravel membaca konfigurasi keduanya dari Cloud. Visibilitas R2 berlaku per bucket, jadi aplikasi tidak pernah menetapkan visibilitas per berkas. Dependensi baru `league/flysystem-aws-s3-v3`. Di lokal dipakai disk lokal; tes memakai `Storage::fake`. |
| Publik atau privat | Publik: foto Berita, foto Dokumentasi, dokumen Regulasi & Unduhan, PDF maklumat Visi & Misi, dan foto Tentang UPTD serta Struktur Organisasi. Privat: foto Absensi Lapangan, karena berisi data pribadi dan bukti kehadiran. |
| Sebelum terbit | Berkas konten langsung masuk bucket publik dengan nama acak yang tidak bisa ditebak. Portal hanya menautkan entri yang sudah terbit. |
| Akses berkas privat | Dibaca hanya lewat aplikasi (`GET /api/berkas/{id}`), dengan hak akses diperiksa di setiap permintaan: pengunggahnya dan Administrator. Slice Absensi menentukan siapa lagi yang boleh membacanya. |
| Jenis dan ukuran | Tipe dibaca dari isi berkas, bukan dari nama atau tipe kiriman browser. Gambar: JPG, PNG, WebP, maks. 5 MB dan 25 megapiksel. Server menegakkan foto sesuai orientasi kameranya, memperkecilnya ke maks. 1600 px, dan menyimpannya ulang tanpa metadata, termasuk lokasi GPS. Dokumen: PDF, DOCX, XLSX, maks. 10 MB, disimpan apa adanya. Maklumat Visi & Misi hanya PDF. Berkas `.doc`/`.xls` lama, SVG, dan HTML tidak diterima. |
| Pencatatan | Setiap berkas dicatat di tabel `uploads`: tujuan, publik atau privat, lokasi `tujuan/tahun/bulan/ID.ext`, nama asli untuk tampilan, tipe hasil deteksi, ukuran, pengunggah, dan waktu pertama dipakai. `POST /api/unggah` mewajibkan isian `modul` (tujuan). Hanya pengelola modul tujuan yang boleh mengunggah, kecuali foto absensi yang boleh diunggah semua pegawai. Batas laju 30 unggahan per menit per pegawai. |
| Pembersihan | Berkas yang tidak dipakai konten tersimpan dalam sehari dihapus otomatis (`model:prune`, harian). Menghapus catatan berkas juga menghapus berkasnya. Slice tiap modul menghapus berkas lama saat entri dihapus atau berkasnya diganti. |
| Retensi foto absensi | Belum dihapus otomatis, sama seperti Pesan (D-016). Aturan retensinya diputuskan bersama unit hukum. |

Sebelum go-live:

- Buat dan pasang dua bucket di environment produksi: privat sebagai disk bawaan dan publik dengan nama disk `public`. Lokasinya dipilih saat dibuat dan tidak bisa diubah. Nyalakan *Scheduler* agar pembersihan harian berjalan.
- Pastikan batas unggahan PHP di Cloud (`upload_max_filesize` dan `post_max_size`) minimal 10 MB lewat tab *Commands* (`php -i`).
- Konfirmasi ke unit hukum atau Diskominfo kewajiban lokasi data lingkup publik (PP 71/2019). R2 tidak menawarkan wilayah Indonesia; ini juga menyangkut database di Laravel Cloud (D-006).
- Tentukan cadangan isi bucket; dokumentasi Laravel Cloud tidak menyebut cadangan otomatis untuk bucket.
- Bila portal kelak memakai Content-Security-Policy, izinkan host bucket publik.

## D-029 · 2026-10-14 · Foto Tentang UPTD dan maklumat diunggah ke server; profil disusun dari Renstra dan RPJMD

Unggahan yang ditunda di D-020 dan D-021 kini disimpan di server dengan fondasi D-028. Isi awal Tentang UPTD juga disusun ulang dari dokumen perencanaan resmi, atas permintaan pemilik.

| Hal | Keputusan |
|---|---|
| Foto Tentang UPTD | Foto kantor dan foto Kepala UPTD diunggah dari dashboard (tujuan `profil`). Server hanya menerima alamat unggahan PINTU untuk tujuan itu; foto yang diganti atau dikosongkan dihapus bersama berkasnya. |
| Foto gedung bawaan | **Foto Kantor Bersama Samsat Kota Kupang dari pemilik menjadi foto gedung bawaan portal** (`public/assets/img/kantor-samsat-kota-kupang-1600.webp` dan versi 800 px, tanpa metadata). Foto ini tampil sampai foto kantor diunggah dari dashboard. Foto Kepala UPTD belum ada, jadi ilustrasinya tetap tampil sampai diunggah. |
| Berkas maklumat | PDF maklumat diunggah dari dashboard (tujuan `visiMisi`, hanya PDF). Nama, ukuran, dan tipenya diambil dari catatan unggahan, bukan dari kiriman dashboard. Tombol "Unduh maklumat (PDF)" di portal menautkan berkas itu, atau halaman Regulasi & Unduhan bila belum ada. |
| Isi awal Tentang UPTD | **Disusun dari Renstra BPAD 2025–2029** (Pergub NTT No. 46 Tahun 2025) **dan RPJMD NTT 2025–2029** (Perda NTT No. 6 Tahun 2025), atas permintaan pemilik. Isinya: dasar organisasi Pergub NTT No. 96 Tahun 2023; satu dari 22 UPTD; susunan organisasi (Kepala UPTD, Subbagian Tata Usaha, Seksi Penetapan dan Penagihan, Seksi Verifikasi, kelompok jabatan fungsional); tugas pemungutan PKB, BBNKB, PBBKB, dan Pajak Air Permukaan; layanan terpadu bersama Polri dan PT Jasa Raharja; peran mengawal retribusi dan memantau aset; luas Kota Kupang 159 km². Teks lama yang tidak bertentangan dengan dokumen tetap dipakai. Kedua dokumen tidak menyebut nama Kepala UPTD; namanya, **Remmy Christian Pah, S.STP, M.Si**, diberikan pemilik dan juga tampil di bagan Struktur Organisasi. |
| Nama unit kerja | **Seluruh portal dan dashboard memakai nama unit menurut Renstra** (keputusan pemilik): Subbagian Tata Usaha, Seksi Penetapan dan Penagihan, dan Seksi Verifikasi. Nama lama dipetakan menurut tugasnya. "Seksi Penagihan & Pelaporan" (penagihan, Samsat Keliling) menjadi Seksi Penetapan dan Penagihan. "Seksi Pendataan & Penetapan" (pengumpulan data, pemeriksaan berkas persyaratan) menjadi Seksi Verifikasi. Perubahan mencakup bagan dan uraian tugas di halaman Struktur Organisasi (uraian dari Renstra), standar awal Jadwal Pemutakhiran (D-025), penyedia layanan awal (D-022), daftar unit penyedia dan pemeriksa di dashboard, serta pesan yang menyebut Subbagian Tata Usaha. |
| Unggahan dashboard | Setiap unggahan menyebut tujuannya. Mode campuran mengirim unggahan `visiMisi` dan `profil` ke server; tujuan lain tetap di peramban sampai modulnya pindah. Isian foto tidak menawarkan "Pakai URL" untuk tujuan yang sudah di server. |

Sumber resmi susunan dan tugas UPTD adalah Pergub NTT No. 96 Tahun 2023; Renstra meringkasnya, dan Pergub-nya belum dicocokkan langsung.

## D-030 · 2026-10-14 · Regulasi & Unduhan tersimpan di server dengan alur persetujuan

Regulasi & Unduhan kini tersimpan di server dengan alur publikasi yang sama dengan Persyaratan Layanan (D-022). Halaman Regulasi & Unduhan membaca dokumen yang terbit dari API.

| Hal | Keputusan |
|---|---|
| Penyimpanan | Tabel `documents` menyimpan judul, keterangan, kategori (`regulasi`, `standar`, `formulir`, `laporan`), format (PDF, DOCX, XLSX, JPG, atau Tautan), nomor, tahun, berkas, tautan luar, urutan masuk, serta kolom alur seperti layanan. |
| Berkas dan tautan | Berkas diunggah dari dashboard (tujuan `dokumen`, D-028): PDF, DOCX, atau XLSX maks. 10 MB, atau gambar maks. 5 MB. Nama, ukuran, dan tipenya diambil dari catatan unggahan, dan formatnya mengikuti jenis berkas yang dikenali server. Satu unggahan hanya dipakai satu dokumen. Berkas yang diganti atau dikosongkan, dan berkas dokumen yang dihapus, ikut terhapus. Dokumen tanpa berkas dapat menautkan sumber resmi seperti JDIH; tautan hanya alamat `http(s)`. |
| Alur dan akses | **Sama dengan Persyaratan Layanan** (keputusan pemilik). Pengelola Regulasi & Unduhan menyiapkan, mengajukan, dan memeriksa. Administrator menyetujui dan menerbitkan, mengembalikan dari tahap persetujuan, menarik dari portal, dan menghapus. Dokumen yang menunggu persetujuan atau terbit hanya dapat diubah Administrator. **Dokumen terbit wajib memiliki berkas atau tautan.** Tidak ada pengurutan manual karena portal mengurutkan per kategori. Pengelola Jadwal Pemutakhiran boleh membaca daftarnya. |
| Data awal | **Sembilan dokumen yang tercantum di halaman Unduhan dimasukkan lewat migrasi sebagai draf tanpa berkas, dengan judul resmi** (keputusan pemilik). Judul regulasi diambil dari dasar hukum Renstra BPAD 2025–2029: UU No. 1 Tahun 2022 (Hubungan Keuangan antara Pemerintah Pusat dan Pemerintahan Daerah), Perda Provinsi NTT No. 1 Tahun 2024 (Pajak Daerah dan Retribusi Daerah), dan Pergub NTT No. 96 Tahun 2023 (Kedudukan, Susunan Organisasi, Tugas dan Fungsi serta Tata Kerja BPAD). Enam dokumen lain (standar pelayanan, maklumat, SOP, dua formulir, dan laporan SKM) memakai judul di halaman. Penyedianya Subbagian Tata Usaha, kecuali formulir (Seksi Verifikasi); pemeriksanya Kepala Subbagian Tata Usaha. |
| Portal | `GET /api/public/dokumen` memberikan dokumen terbit tanpa ID dan tanpa kolom alur selain waktu terbit. Halaman Regulasi & Unduhan menyusun daftar dengan tampilan yang sama: tombol "Unduh" untuk berkas dan "Buka" di tab baru untuk tautan. Saringan kategori dan pencarian tetap bekerja. Sampai ada dokumen terbit, halaman menyatakan dokumen sedang disiapkan dan menyembunyikan saringan. Bila API gagal, tampil keterangan dan tombol coba lagi. Catatan prototipe diganti keterangan bahwa dokumen terbit setelah diverifikasi petugas. |
| Dashboard | Unggahan `dokumen` dikirim ke server dan formulir hanya menerima format yang diterima server. Penghapusan hanya ditawarkan kepada Administrator. Penyunting terkunci bagi pegawai lain selama dokumen menunggu persetujuan atau terbit. Ringkasan, antrean kerja, menu perintah, Jadwal Pemutakhiran, dan *Pengaturan › Data* hanya membaca dokumen bila pengguna boleh membacanya. |

Alur publikasi kini dipakai bersama oleh layanan dan dokumen: status dan riwayat di model, pemeriksaan langkah di permintaan, dan aksi pembaruan yang sama. Berita dan Dokumentasi dapat memakainya saat pindah ke server.

Belum dibuat: berkas atau tautan untuk sembilan dokumen awal. Administrator perlu mengunggahnya dari naskah resmi, mencocokkan judul dan keterangannya, lalu menerbitkannya.

## D-031 · 2026-10-14 · Berita & Pengumuman tersimpan di server; pengelola Berita menerbitkan sendiri

Berita & Pengumuman kini tersimpan di server dengan alur publikasi. Halaman Informasi, halaman satu tulisan di `/berita/{slug}`, dan ubin *Pengumuman* di papan layanan beranda membaca tulisan yang terbit dari API.

| Hal | Keputusan |
|---|---|
| Penyimpanan | Tabel `articles` menyimpan judul, slug unik (alamat tulisan), kategori (`berita`, `pengumuman`, `keliling`, `edukasi`), ringkasan, isi HTML dari editor (diperiksa seperti Halaman Statis, D-024), foto sampul, keterangan dan kredit foto, tanggal tayang, tanda tulisan utama dan tampil di beranda, serta kolom alur. |
| Alur dan akses | **Pengelola Berita & Pengumuman menjalankan semua langkah sendiri** (keputusan pemilik), karena pengumuman sering mendesak. Langkah itu mencakup menyetujui dan menerbitkan, menarik dari portal, dan mengubah tulisan yang sudah terbit. **Hanya Administrator yang menghapus.** Langkah alurnya sama dengan layanan dan dicatat di riwayat. Pengelola Jadwal Pemutakhiran boleh membaca daftarnya. |
| Foto sampul | Foto diunggah dari dashboard (tujuan `berita`, D-028), dan satu foto hanya dipakai satu tulisan. Foto yang diganti, dikosongkan, atau tulisannya dihapus ikut terhapus. |
| Tulisan utama | Hanya satu tulisan yang bertanda utama. Menandai satu tulisan melepas tanda pada tulisan lain tanpa mengubah waktu pembaruannya. Halaman Informasi menampilkan tulisan utama terbaru yang terbit; bila tidak ada, tulisan terbaru. |
| Data awal | **Hanya artikel peluncuran PINTU yang dimasukkan, sebagai draf** (keputusan pemilik), bertanggal hari migrasi dan bertanda tulisan utama. Tulisan lain di halaman Informasi adalah contoh tata letak dan tidak dimasukkan. Isinya tetap seperti contoh; paragraf tentang "empat peran" perlu disesuaikan dengan alur yang berlaku sebelum artikel diterbitkan. |
| Portal | `GET /api/public/berita` memberikan tulisan terbit tanpa isi, terbaru lebih dulu menurut tanggal tayang. `GET /api/public/berita/{slug}` memberikan satu tulisan terbit beserta isinya. Keduanya tanpa ID dan riwayat. **Halaman satu tulisan beralamat `/berita/{slug}` dan diisi skrip** (keputusan pemilik). Server menulis ulang alamat relatif halaman itu menjadi alamat dari akar situs, karena di bawah `/berita/` alamat relatif tidak lagi menunjuk ke tempat yang benar. Alamat contoh lama `/berita-detail` dialihkan ke `/informasi`. |
| Tampilan portal | Halaman Informasi menampilkan tulisan utama, daftar tulisan lain dengan saringan kategori dan pencarian, serta arsip enam pengumuman terbaru. Navigasi halaman (1, 2, 3) yang hanya contoh dihapus, sehingga semua tulisan terbit tampil. Tulisan tanpa foto memakai ilustrasi kategori. Papan layanan beranda menampilkan pengumuman terbaru yang ditandai tampil di beranda, dengan tanda "Baru" selama tujuh hari setelah terbit. Bila belum ada tulisan terbit, setiap bagian menyatakannya. Bila API gagal, tampil keterangan dan tombol coba lagi. Tanggal tayang hanya ditampilkan, bukan jadwal terbit. |
| Dashboard | Unggahan `berita` dikirim ke server. Penghapusan hanya ditawarkan kepada Administrator. Penyunting tidak terkunci bagi pengelola Berita. Ringkasan, antrean kerja, menu perintah, Jadwal Pemutakhiran, dan *Pengaturan › Data* hanya membaca berita bila pengguna boleh membacanya. |

Bilah pengumuman di halaman Informasi semula diatur di Pengaturan Situs (D-026); sejak [D-082](#d-082--2026-10-25--bilah-pengumuman-pindah-ke-berita--pengumuman) di Berita & Pengumuman › Bilah pengumuman. Untuk menautkannya ke sebuah tulisan, pilih *Ambil dari tulisan* di tab itu ([D-083](#d-083--2026-10-25--bilah-pengumuman-dari-tulisan-dan-di-beranda)); bilah lalu memakai judul dan kategori tulisan dan menaut ke halamannya.

## D-032 · 2026-10-14 · Dokumentasi Kegiatan tersimpan di server; galeri disusun per bulan

Dokumentasi Kegiatan kini tersimpan di server dengan alur publikasi. Galeri di halaman Dokumentasi membaca kegiatan yang terbit beserta fotonya dari API.

| Hal | Keputusan |
|---|---|
| Penyimpanan | Tabel `documentations` menyimpan nama kegiatan, kategori (`keliling`, `sosialisasi`, `operasi`, `internal`), lokasi, tanggal kegiatan, deskripsi, daftar foto (maks. 30, masing-masing dengan keterangan dan urutan tampil), serta kolom alur. |
| Foto | Foto diunggah dari dashboard (tujuan `dokumentasi`, D-028), dan satu foto hanya dipakai satu kegiatan. Foto yang dihapus dari kegiatan, atau kegiatannya dihapus, ikut terhapus. **Kegiatan terbit wajib memiliki minimal satu foto.** |
| Alur dan akses | **Sama dengan Berita** (keputusan pemilik): pengelola Dokumentasi Kegiatan menjalankan semua langkah sendiri, termasuk menerbitkan, menarik, dan mengubah kegiatan yang sudah terbit. Hanya Administrator yang menghapus. Pengelola Jadwal Pemutakhiran boleh membaca daftarnya. |
| Data awal | **Sembilan kegiatan contoh dari dashboard dimasukkan sebagai draf tanpa foto** (keputusan pemilik), dengan nama, lokasi, tanggal, dan deskripsinya. Isinya belum terverifikasi; dua di antaranya bertanggal November 2026 sebagai rencana kegiatan. Penyedia mengikuti contoh, dan pemeriksanya kepala unit penyedia. |
| Portal | `GET /api/public/dokumentasi` memberikan kegiatan terbit beserta fotonya, terbaru lebih dulu, tanpa ID dan tanpa kolom alur selain waktu terbit. **Galeri disusun per bulan** (keputusan pemilik): yang tampil lebih dulu adalah foto bulan terbaru. Bagian Arsip berisi tombol untuk setiap bulan pada tahun terbaru dan satu tombol per tahun sebelumnya (mis. "Arsip 2025"). Saringan kategori bekerja di dalam periode yang dipilih, dan ringkasan menyebut periode serta jumlah fotonya. Setiap foto menjadi satu ubin galeri, dengan keterangan foto atau nama kegiatan, lokasi, dan tanggal. Lightbox menampilkan foto utuh. Bila belum ada kegiatan terbit, halaman menyatakannya dan menyembunyikan saringan serta arsip. Bila API gagal, tampil keterangan dan tombol coba lagi. Catatan "Placeholder ilustrasi" dihapus. |
| Dashboard | Unggahan `dokumentasi` dikirim ke server. Penghapusan hanya ditawarkan kepada Administrator. Ringkasan, antrean kerja, Jadwal Pemutakhiran, dan *Pengaturan › Data* hanya membaca dokumentasi bila pengguna boleh membacanya. |

## D-033 · 2026-10-14 · Struktur Organisasi tersimpan di server; NIP pejabat tidak ditampilkan di portal

Struktur Organisasi kini tersimpan di server. Bagan dan uraian tugas di halaman Struktur Organisasi dibaca dari API. Modul ini tanpa alur publikasi: perubahan langsung tampil di portal saat disimpan.

| Hal | Keputusan |
|---|---|
| Penyimpanan | Tabel `organization_units` menyimpan nama unit, singkatan (1–3 huruf atau angka, disimpan kapital), jenis (`pimpinan`, `tata-usaha`, `seksi`, `fungsional`, `mitra`), unit di atasnya (`induk`), jabatan, nama pejabat, NIP, foto pejabat, jabatan pelaksana (maks. 20), uraian tugas, catatan, dan urutan. |
| Susunan | Unit di atasnya harus unit yang ada dan bukan mitra. Server menolak memindahkan unit ke bawah dirinya sendiri atau ke bawah unit yang dibawahinya. Unit yang masih membawahi unit lain hanya bisa dihapus bersama unit di bawahnya. |
| Akses | **Pengelola Struktur Organisasi** (keputusan pemilik) menambah, menyunting, mengurutkan, dan menghapus unit. |
| Data awal | **Ketujuh unit yang tampil di halaman** (keputusan pemilik), dengan jabatan pelaksana dan uraian tugas dari Renstra (D-029). Kepala UPTD bernama Remmy Christian Pah, S.STP, M.Si; nama pejabat lain dikosongkan sampai diverifikasi, sehingga bagan menampilkan jabatannya saja. |
| Foto dan NIP | Foto pejabat diunggah dari dashboard (tujuan `unit`, D-028), dan satu foto hanya dipakai satu unit. Foto yang diganti, dikosongkan, atau unitnya dihapus ikut terhapus. **NIP pejabat hanya untuk internal dan tidak pernah dikirim ke API publik** (keputusan pemilik). |
| Portal | `GET /api/public/struktur` memberikan pohon unit UPTD sesuai urutan dan daftar mitra, tanpa ID dan NIP. Bagan disusun seperti sebelumnya: pimpinan di atas, unit di bawahnya berjajar (jumlah kolomnya mengikuti data) dengan jabatan pelaksana, kelompok jabatan fungsional di bawah garis, mitra sebagai lencana dengan catatan koordinasinya. Foto pejabat menggantikan inisial bila ada. Uraian tugas setiap unit tampil di akordeon, dengan catatan unit sebagai paragraf kedua. Bila API gagal, tampil keterangan dan tombol coba lagi. Catatan prototipe diganti keterangan sumber susunan (Renstra BPAD 2025–2029, Pergub NTT No. 96 Tahun 2023). |
| Dashboard | Koleksi `unit` dan unggahan `unit` dikirim ke server. Batas isian formulir mengikuti server, dan keterangan NIP menyebut bahwa NIP tidak ditampilkan di portal. |

Bagian "Empat peran. Satu alur sebelum terbit." di halaman yang sama tetap teks statis. Isinya belum mencerminkan alur yang berlaku: Layanan dan Regulasi & Unduhan disetujui Administrator, sedangkan Berita dan Dokumentasi diterbitkan pengelolanya sendiri.

## D-034 · 2026-10-14 · Absensi Lapangan tersimpan di server; petugas clock-in lewat aplikasi /absen

Absensi Lapangan kini tersimpan di server dan berganti bentuk: dari catatan datang dan pulang di peramban menjadi clock-in petugas di kegiatan lapangan seperti tilang gabungan. Clock-out tidak dicatat PINTU; petugas melakukannya dengan mesin sidik jari di lapangan setelah tugas selesai.

| Hal | Keputusan |
|---|---|
| Aplikasi | **PWA `/absen` di aplikasi ini** (keputusan pemilik): halaman React tersendiri (`resources/js/absen`) yang bisa dipasang ke layar utama ponsel, dengan akun dan sesi yang sama dengan dashboard. Tamu dialihkan ke `/login?lanjut=absen` lalu kembali ke aplikasi. Service worker hanya menyimpan berkas build agar aplikasi cepat dibuka; halaman dan API selalu diambil dari server, dan clock-in tidak pernah diantrekan saat tidak ada koneksi. |
| Kegiatan | Administrator menambah, menyunting, dan menghapus kegiatan di dashboard: nama, tanggal, tempat, titik lokasi (lintang, bujur), radius 20–2000 m, catatan untuk petugas, dan petugas yang ditugaskan (maks. 200). Menghapus kegiatan ikut menghapus clock-in dan swafotonya. Perubahan kegiatan tidak dicatat di log aktivitas karena Absensi bukan modul dashboard. |
| Siapa yang clock-in | **Hanya petugas yang ditugaskan** di kegiatan itu (keputusan pemilik), satu kali per kegiatan. Administrator yang tidak ditugaskan juga tidak bisa clock-in. |
| Waktu | **Sepanjang tanggal kegiatan menurut WITA** (keputusan pemilik), tanpa jendela jam. Waktu clock-in diambil dari jam server, bukan dari ponsel. |
| Lokasi | Ponsel mengirim titik GPS dan akurasinya. Server menghitung jaraknya ke titik kegiatan (haversine, meter bulat) dan menolak clock-in di luar radius atau dengan akurasi lebih buruk dari ±100 m. Jarak dan akurasi disimpan bersama clock-in; mengubah titik atau radius kegiatan tidak mengubah clock-in yang sudah tercatat. Lokasi palsu (GPS *spoofing*) tidak dapat dideteksi dari peramban web; swafoto, jarak, dan akurasi menjadi bahan pemeriksaan. |
| Swafoto | **Diambil langsung dari kamera depan** (keputusan pemilik), bukan dari galeri, diperkecil ke maks. 1024 px di ponsel, lalu diunggah ke bucket privat (tujuan `absensi`, D-028). Server hanya menerima swafoto yang diunggah petugas itu sendiri dalam 15 menit terakhir dan belum dipakai clock-in lain. |
| Akses swafoto | Hanya petugas yang mengunggahnya dan Administrator (`GET /api/berkas/{id}`); tidak ada pembaca lain (menjawab D-028). |
| Rekap | Administrator melihat daftar kegiatan dengan jumlah petugas yang sudah clock-in, dan rekap per kegiatan: jam clock-in (WITA), jarak, akurasi, swafoto, dan tautan peta. Pegawai lain melihat tautan ke aplikasi di menu Absensi Lapangan. |
| Data lama | Koleksi `absensi` di peramban (datang dan pulang) dihapus dari dashboard dan dari cadangan JSON. Isinya contoh dan tidak dipindahkan. Tidak ada data awal kegiatan. |

Kamera dan lokasi hanya bekerja lewat HTTPS, jadi aplikasi diuji penuh di Laravel Cloud, bukan di situs Herd lokal (`http`). Retensi swafoto tetap menunggu keputusan bersama unit hukum (D-028).

## D-035 · 2026-10-14 · Navbar portal berbentuk notch; tema bawaan dashboard Terang

| Hal | Keputusan |
|---|---|
| Navbar portal | **Notch yang menempel di tepi atas halaman** (keputusan pemilik, mengikuti bahasa desain referensi Kage "tinykpi navigation"): sudut bawah membulat 20 px, lekuk 16 px di kedua sisi yang menyatukan notch dengan tepi atas, tetap terlihat saat digulir. Menggantikan pil mengambang. |
| Isi | **Semua menu tetap ada, dipadatkan** (keputusan pemilik): Profil, Layanan, Jadwal, Informasi, Kontak & Pengaduan, ikon Login Pegawai, dan tombol "Cek Persyaratan"; teks 13 px, tombol 36 px. Di bawah 1001 px tautan masuk ke tombol Menu di dalam notch, dan menu seluler terbuka di bawahnya. Markup header di semua halaman tidak berubah; perubahan hanya di `components.css`. |
| Warna | **Tetap warna PINTU** (keputusan pemilik): ink #0F1319, tautan redup, tombol putih, dan aksen #7FA4FF untuk fokus dan halaman aktif. |
| Tema dashboard | **Terang menjadi tema bawaan** dashboard dan aplikasi `/absen` (keputusan pemilik), menggantikan "ikuti sistem". Pilihan Gelap atau Sistem yang sudah disimpan pegawai tetap dihormati. |

## D-036 · 2026-10-14 · Ukuran notch disamakan dengan referensi Kage

Atas permintaan pemilik, notch D-035 diukur ulang dari gambar referensi Kage "tinykpi navigation" (tangkapan 1280 px, skala 1:1) dan disamakan. **Menggantikan** ukuran di D-035; isi, warna PINTU, dan perilaku seluler tetap.

| Hal | Referensi | PINTU |
|---|---|---|
| Tinggi | 62 px: 12 + tombol 38 + 12 | sama |
| Sudut bawah | ±22 px | 22 px |
| Lekuk ke tepi atas | ±18 px | 18 px |
| Jarak tepi kiri ke logo / tombol ke tepi kanan | 23 px / 11 px | 22 px / 12 px |
| Tombol | 38 px | 38 px (tombol Login, "Cek Persyaratan", dan Menu) |
| Bayangan | tidak ada | tidak ada |
| Latar | pekat #08090D | pekat ink #0F1319 (warna PINTU, D-035); tanpa transparansi dan blur agar lekuk menyatu tanpa sambungan |
| Lebar | 800 px, tiga tautan | mengikuti isi, ±870 px di layar 1280 px, karena kelima menu PINTU tetap ada (D-035) |

Tombol "Cek Persyaratan" tetap berbentuk pil seperti tombol lain di portal; di referensi tombolnya persegi dengan sudut ±10 px. Dropdown kini terbuka ±10 px di bawah notch.

## D-037 · 2026-10-14 · Mitra satu atap memakai logo; inisial sebagai cadangan

| Hal | Keputusan |
|---|---|
| Tampilan | **Logo menggantikan lingkaran inisial** di lencana mitra (keputusan pemilik): logo dipaskan utuh di lingkaran 28 px berlatar putih, nama mitra tetap di sebelahnya. Mitra tanpa logo tetap memakai inisial. Logo tidak diberi teks alternatif sendiri karena namanya sudah tertulis. |
| Beranda | Setiap mitra di dokumen Beranda punya `logo` (alamat unggahan atau `null`). Dokumen yang disimpan sebelum ada logo dibaca dengan `logo` `null`. |
| Struktur Organisasi | **Ikut memakai logo** (keputusan pemilik): unit berjenis mitra memakai isian foto yang sudah ada sebagai logonya. Di dashboard isian itu berlabel "Logo mitra" dan ditampilkan utuh, dan `GET /api/public/struktur` kini menyertakan `foto` mitra. |
| Unggahan | **Diunggah lewat dashboard** (keputusan pemilik), bukan diambil dari situs mitra. Tujuan unggahan baru `beranda` (bucket publik, JPG/PNG/WebP, maks. 5 MB) untuk Pengelola Beranda; logo mitra Struktur memakai tujuan `unit`. Logo yang diganti, dikosongkan, atau mitranya dihapus ikut terhapus (D-028). PNG berlatar transparan paling baik. Peramban kini menyimpan WebP tetap sebagai WebP (sebelumnya diubah menjadi JPEG) agar transparansi logo terjaga. |

## D-038 · 2026-10-14 · Isi kanal layanan bisa diberi tautan

| Hal | Keputusan |
|---|---|
| Letak | **Per isi kelompok** (keputusan pemilik): setiap isi kanal di peta kanal beranda punya nama dan tautan opsional, mis. TikTok ke akun TikTok, WhatsApp ke halaman kontak, Ombudsman NTT ke situsnya. Isi tanpa tautan tetap teks biasa. |
| Format tautan | Sama dengan tombol pembuka beranda: alamat lengkap `http(s)://`, halaman portal (mis. `kontak.html#pengaduan`), `tel:`, `mailto:`, atau jangkar `#`; maks. 300 karakter. Nama kanal wajib bila tautannya diisi. |
| Membuka | **Situs luar di tab baru** (keputusan pemilik), dengan `rel="noopener"` dan keterangan "(tab baru)" untuk pembaca layar; halaman portal, telepon, dan surel di tab yang sama. |
| Tampilan | **Hanya garis bawah saat disorot atau difokus** (keputusan pemilik), tanpa tanda panah. Ikon dan nama kanal menjadi satu tautan. |
| Data lama | Dokumen Beranda yang disimpan sebelum ini (isi kanal berupa teks) dibaca sebagai kanal tanpa tautan, dan dashboard yang masih terbuka dengan versi lama tetap bisa menyimpan. |

## D-039 · 2026-10-14 · Teks alur publikasi di portal mengikuti alur yang berlaku

Menjawab catatan di D-033: bagian "Empat peran. Satu alur sebelum terbit." di halaman Struktur Organisasi menyebut bahwa setiap informasi melewati penyedia, pemeriksa, atasan langsung, dan operator portal, padahal alur yang berlaku berbeda menurut modul (D-022, D-030, D-031, D-032).

| Hal | Keputusan |
|---|---|
| Struktur Organisasi | **Ditulis ulang sesuai alur** (keputusan pemilik), tata letak empat kartu tetap: "Empat langkah. Satu alur sebelum terbit." Persyaratan layanan, regulasi, berita, dan dokumentasi kegiatan melewati alur ini; jadwal dan informasi harian diperbarui langsung oleh petugas yang ditugaskan. Langkahnya: disiapkan pengelola modul; diperiksa dan dicocokkan dengan sumber resmi; disetujui Administrator (persyaratan layanan dan regulasi) atau pengelolanya (berita dan dokumentasi); terbit dengan tanggal tercatat, dan informasi yang tidak berlaku lagi ditarik ke arsip. |
| Login | **Ikut disesuaikan** (keputusan pemilik): panel samping menyebut pengelola modul, pemeriksaan, persetujuan oleh Administrator untuk layanan dan regulasi atau oleh pengelolanya untuk berita dan dokumentasi, lalu terbit. |

## D-040 · 2026-10-14 · Video alur pelayanan diatur dari Dashboard › Beranda

Tombol "Tonton alur pelayanan" di bawah papan layanan beranda sebelumnya placeholder prototipe: dialognya hanya berisi "Video alur pelayanan sedang disiapkan." dan durasi contoh 2:14.

| Hal | Keputusan |
|---|---|
| Isian | **Tautan YouTube, label tombol, durasi, dan judul** (keputusan pemilik) di bagian baru "Video alur pelayanan" pada dokumen Beranda. Tautan bagikan (`youtu.be`), tonton, Shorts, live, dan sematan diterima, lalu disimpan sebagai tautan tonton tanpa parameter pelacak seperti `si`. Durasi opsional dan ditulis sendiri (mis. 2:14); judul opsional, bila kosong label tombol yang dipakai. |
| Tanpa video | **Tombol disembunyikan** (keputusan pemilik) selama tautan kosong; dialog "sedang disiapkan" dihapus. |
| Pemutar | **Mode privasi, dimuat saat dibuka** (keputusan pemilik): sematan `youtube-nocookie.com`, baru dimuat ketika dialog dibuka dan dilepas saat ditutup, sehingga beranda tidak memuat apa pun dari YouTube dan video berhenti ketika dialog ditutup. API publik hanya memberikan ID videonya. |
| Akses | Pengelola Beranda, sama dengan isi Beranda lainnya. Dashboard yang masih terbuka dengan versi lama tetap bisa menyimpan tanpa menghapus video yang tersimpan. |

## D-041 · 2026-10-14 · Kalkulator PKB dan cek biaya pajak memakai mesin kalkulator-pajak; Tarif & Simulasi dipensiunkan

Kalkulator PKB di dashboard dan simulasi di portal sebelumnya menghitung dari pokok PKB yang diketik, dengan tarif dari Tarif & Simulasi (D-017). Keduanya kini memakai mesin perhitungan aplikasi kalkulator-pajak menurut Pergub NTT Nomor 54 Tahun 2026, dengan data kendaraan dari API NJKB BPAD NTT (`api.uptdpenda-kupang.web.id`).

| Hal | Keputusan |
|---|---|
| Mesin | **Disalin persis dan dicatat sumbernya** (keputusan pemilik): `src/lib/tax-calculator.ts` dan `src/types/tax.ts` dari repository kalkulator-pajak, commit `7e90d89`, menjadi `resources/js/pkb/lib/tax-calculator.ts` dan `resources/js/pkb/types/tax.ts` tanpa perubahan. Label rincian dan ringkasan milik PINTU ada di `resources/js/pkb/penetapan.ts`. Bila rumus berubah, kedua berkas disalin ulang dan commit-nya dicatat di `resources/js/pkb/index.ts`. |
| Dashboard | Pegawai cukup mengetik **nomor polisi**; nama pemilik, jenis, NJKB, bobot, jatuh tempo pajak dan STNK, serta warna plat terisi dari API. Bila kendaraan tidak ditemukan atau referensi NJKB-nya tidak bisa dipakai, data diisi manual. Semua pegawai yang login boleh memakainya, seperti sebelumnya (D-010). |
| Portal | Pengunjung memasukkan **nomor polisi dan 5 digit terakhir nomor rangka** (keputusan pemilik) di beranda dan halaman Layanan. Data hanya diberikan bila keduanya cocok; nomor rangka salah, kendaraan tidak dikenal, dan nomor rangka yang tidak tercatat mendapat jawaban yang sama. Hasilnya **rincian lengkap beserta nama pemilik** (keputusan pemilik); nomor rangka dan nomor mesin tidak pernah dikirim ke peramban. Halaman portal tetap HTML statis; skrip cek biaya dibuild Vite dan dimuat lewat `/skrip/cek-pajak`. |
| Fasilitas | **Tembak RU dinonaktifkan** untuk pegawai dan pengunjung (keputusan pemilik). Wilayah terdampak gempa dan mutasi masuk luar daerah tersedia untuk keduanya, dan tanggal bayar dapat dipilih. |
| Perlindungan | **Batas laju dan pesan seragam** (keputusan pemilik): pengunjung 5 pengecekan per menit dan 20 per jam per alamat IP, seluruh portal 30 per menit; pegawai 30 pencarian per menit. Pencarian **tidak dicatat** (keputusan pemilik): nomor polisi, nama pemilik, dan nomor rangka tidak masuk database maupun log; kegagalan hanya mencatat ID permintaan, status, dan kode galat API. |
| Akses API | Token layanan Cloudflare Access milik PINTU sendiri, hanya di server (`NJKB_ACCESS_CLIENT_ID`, `NJKB_ACCESS_CLIENT_SECRET`); token aplikasi lain tidak dipakai. Tanpa token, pencarian menjawab "Pencarian data kendaraan belum dikonfigurasi." |
| Tarif & Simulasi | **Dipensiunkan** (keputusan pemilik), menggantikan D-017. Halaman dashboard, `GET`/`PUT /api/pengaturan/tarif`, dan `GET /api/public/tarif` dihapus; alamat lama `#/tarif` dialihkan ke Kalkulator PKB. Modul `tarif` tidak bisa ditugaskan lagi dan tidak ikut di sesi, sehingga daftar modul D-010 menjadi 17. Nilainya tetap dikenal agar riwayat aktivitas lama terbaca, tetapi riwayat itu tidak lagi tampil di tab Aktivitas. Dokumen tarif yang pernah disimpan dibiarkan di database. |
| Masa pajak | Mesin menghitung masa berjalan pada tahun pembayaran. Bila jatuh tempo pajak berada di tahun sesudah tanggal bayar (PKB tahun itu sudah lunas), PINTU tidak menampilkan rincian dan meminta tanggal bayar di tahun jatuh tempo. |

Belum dibuat: plat kuning (angkutan umum) tetap dihitung di loket; pembayaran lebih awal untuk jatuh tempo di tahun berikutnya belum bisa dihitung mesin.

## D-042 · 2026-10-14 · Jam layanan data kendaraan BPAD

API data kendaraan BPAD hanya aktif sampai pukul 21.00 WITA. Sebelumnya, pencarian di luar jam itu hanya dijawab "Data kendaraan sedang tidak dapat diambil", tanpa penjelasan.

| Hal | Keputusan |
|---|---|
| Keterangan | Portal (di bawah cek biaya pajak di Beranda dan Layanan) dan Kalkulator PKB menyebut bahwa data kendaraan dari BPAD tersedia **sampai pukul 21.00 WITA**. Jam mulai **belum pasti** (keputusan pemilik), jadi tidak disebut. |
| Di luar jam | **Ditolak tanpa menghubungi API** (keputusan pemilik): "Data kendaraan dari BPAD hanya tersedia sampai pukul 21.00 WITA. Coba lagi besok." (`503`). Selama jam mulai belum diketahui, hanya pukul 21.00–24.00 WITA yang dianggap tutup; selepas tengah malam PINTU tetap mencoba API. |
| Pengaturan | `NJKB_SERVICE_CLOSES_AT` (bawaan `21:00`) dan `NJKB_SERVICE_OPENS_AT` (kosong), format `HH:MM` WITA. Bila jam mulai diisi, pesan menjadi "… pukul 07.00–21.00 WITA. Coba lagi pukul 07.00 WITA." dan jam sebelum buka ikut ditolak. Keterangan di portal dan Kalkulator PKB ditulis tetap, jadi perlu disunting bila jamnya berubah. |

## D-043 · 2026-10-15 · Layanan Luar Kantor: tiga unit Samsat Keliling, gerai tetap, dan loket sementara

Samsat Keliling sebelumnya dicatat sebagai satu jadwal mingguan per hari (D-013). Kenyataannya ada tiga unit (Samsat Keliling 01, 02, dan 03) yang bergiliran di lokasi berbeda setiap minggu dan bisa ditugaskan ke acara seperti festival. Di luar kantor juga ada gerai tetap (Samsat Corner, Mall Pelayanan Publik) dan loket musiman atau kondisional (kantor lurah, pasar, pameran).

| Hal | Keputusan |
|---|---|
| Samsat Keliling | **Per tanggal dengan unit** (keputusan pemilik): setiap jadwal punya tanggal, jam, lokasi, dan unit 01–03; harinya mengikuti tanggal dan boleh Senin sampai Minggu. Tombol **Salin ke minggu berikutnya** menyalin jadwal satu minggu (Senin–Minggu) ke hari yang sama minggu berikutnya dalam keadaan **nonaktif**, agar unit dan lokasinya diperiksa dulu; jadwal yang sudah ada untuk unit, tanggal, jam mulai, dan lokasi yang sama tidak disalin lagi. |
| Gerai tetap | Nama, hari buka, jam, dan lokasi; tanggal berlaku mulai dan sampai boleh kosong. Jam yang berbeda per hari dicatat sebagai baris tersendiri. |
| Loket sementara | Nama, tanggal mulai dan selesai (paling lama satu tahun), hari buka di antaranya, jam, dan lokasi. |
| Dashboard | **Satu menu, tiga tab** (keputusan pemilik): menu Samsat Keliling menjadi **Layanan Luar Kantor** dengan tab Samsat Keliling, Gerai Tetap, dan Loket Sementara. Modul `keliling` tetap dipakai, jadi pegawai yang mengelola Samsat Keliling otomatis mengelola ketiganya; nama modulnya kini Layanan Luar Kantor. |
| Portal | **Semua jenis** (keputusan pemilik). Halaman Jadwal: agenda Samsat Keliling dan loket sementara per tanggal dari hari ini sampai Minggu pekan depan, lalu daftar gerai tetap dan loket sementara yang belum berakhir. Tile beranda dan notch kanal menjadi "Di luar kantor hari ini" dan memuat semua yang melayani hari ini (empat pertama, sisanya disebut jumlahnya). |
| Data lama | **Dipindahkan, nonaktif** (keputusan pemilik): jadwal Senin di Bundaran PU menjadi Samsat Keliling 01 pada Senin 19 Oktober 2026, belum tampil di portal sampai diaktifkan. |

Belum dibuat: nomor polisi atau petugas per unit Samsat Keliling, dan penandaan bentrok bila satu unit dijadwalkan di dua tempat pada jam yang sama.

## D-044 · 2026-10-15 · Daftar lokasi dan salin jadwal per hari

Mengisi Lokasi jadwal layanan luar kantor (D-043) satu per satu lambat, dan jadwal yang sama untuk beberapa hari harus diketik ulang.

| Hal | Keputusan |
|---|---|
| Daftar lokasi | Isian Lokasi menjadi pilihan dari **daftar lokasi** (nama dan kecamatan; memilih lokasi sekaligus mengisi kecamatannya). Administrator dan pegawai pengelola Layanan Luar Kantor menambah, mengubah, dan menghapus lokasi di tab **Lokasi**. Daftar ini awalnya berisi lokasi yang sudah dipakai jadwal. Nama lokasi unik tanpa membedakan huruf besar dan kecil. |
| Lokasi baru | Lokasi tetap bisa diketik bila belum ada di daftar, dan **otomatis masuk daftar** (keputusan pemilik) beserta kecamatannya saat jadwal disimpan atau lokasinya diubah. Menyalakan atau mematikan jadwal tidak menambahkan kembali lokasi yang sudah dihapus dari daftar. |
| Mengubah lokasi | **Tidak mengubah jadwal yang sudah ada** (keputusan pemilik): jadwal menyimpan nama lokasinya sendiri, jadi mengubah atau menghapus lokasi di daftar hanya berlaku untuk pengisian berikutnya. |
| Salin per hari | **Dari kartu hari** di pratinjau mingguan (keputusan pemilik): tombol Salin pada hari yang berjadwal menyalin semua jadwal Samsat Keliling hari itu (unit, jam, lokasi, layanan, catatan) ke hari-hari yang dicentang di minggu yang sama dan minggu berikutnya, paling banyak 14 hari sekali salin. Hari yang sudah lewat tidak bisa dipilih. Jadwal yang sudah ada di hari tujuan untuk unit, jam mulai, dan lokasi yang sama dilewati. |
| Status salinan | **Mengikuti jadwal asal** (keputusan pemilik): jadwal aktif disalin aktif dan langsung tampil di portal. Salin minggu (D-043) tetap menyalin dalam keadaan nonaktif. |

## D-045 · 2026-10-15 · Portal beralih ke React bertahap; kata bergilir di judul pembuka

Pemilik ingin kata "SAMSAT" di judul pembuka beranda berganti-ganti (Pajak → STNK → Mutasi → BBN → SAMSAT) dengan daftar kata yang diatur dari dashboard, dan ingin portal publik memakai React seperti dashboard.

| Hal | Keputusan |
|---|---|
| Arsitektur portal | **React bertahap di atas Blade** (keputusan pemilik). Laravel tetap mengirim halaman portal sebagai HTML lengkap, persis seperti tertulis (D-002), sehingga halaman cepat tampil, terbaca mesin pencari dan pratinjau tautan, dan tetap terbaca bila skrip gagal. Bagian interaktif menjadi komponen React + TypeScript yang dibangun Vite seperti dashboard: `resources/js/portal/main.tsx`, dimuat halaman lewat `/skrip/portal`, mengambil alih setiap elemen `[data-react="nama"]` dengan komponen bernama sama. Bagian yang masih diisi `public/assets/js/main.js` dipindahkan satu per satu; tampilan dan CSS portal tetap. Seluruh portal sebagai aplikasi React di peramban tidak dipilih karena halaman kosong sampai skrip dimuat, sedangkan render di server (Inertia/Next.js) dikecualikan D-001. |
| Komponen pertama | Judul pembuka beranda (`resources/js/portal/beranda/judul-pembuka.tsx`). Gayanya dibangun Vite bersama komponennya dengan nama berkas ber-hash, jadi gaya dan skripnya selalu sejalan walau peramban pengunjung masih menyimpan CSS portal yang lama. |
| Gaya animasi | **Gulir vertikal** (keputusan pemilik): kata lama naik keluar, kata baru masuk dari bawah, dan lebar kata menyesuaikan dengan halus. Dibuat dengan React dan CSS tanpa pustaka animasi baru; Framer Motion tidak diperlukan untuk efek ini. |
| Putaran | **Berulang terus, dengan jeda 10 detik di kata judul** (keputusan pemilik, mengganti pilihan awal satu putaran): kata pertama berganti sekitar 1,2 detik setelah judul tampil, setiap kata tampil 1,6 detik, dan setelah kembali ke "SAMSAT" kata itu diam 10 detik sebelum putaran berikutnya. Putaran berhenti sementara selama tab tidak dilihat. Pengunjung yang memilih gerak dikurangi melihat judul diam, dan pembaca layar selalu membaca judul utuh. Bila panjang kata akan memindahkan letak baris judul, kata diberi baris sendiri agar isi di bawahnya tidak melompat. |
| Pengaturan | Dashboard › Beranda › Pembuka, isian **Kata bergilir**: kata ditambah, diubah, diurutkan, dan dihapus (2–8 kata, masing-masing maks. 24 karakter, tanpa kata ganda; huruf besar-kecil tidak dibedakan). Kata di judul yang sama dengan salah satu kata itu (kata utuh, huruf besar-kecil diabaikan) yang bergilir, mulai dari kata sesudahnya dalam daftar, jadi judul wajib memuat salah satunya. Daftar kosong berarti judul tanpa animasi. Isi awal: Pajak, STNK, Mutasi, BBN, SAMSAT. Beranda yang sudah disimpan sebelumnya mendapat daftar itu bila judulnya memuat salah satu katanya. |

Belum dipindahkan ke React: bagian portal lain di `main.js` dan cek pajak (`/skrip/cek-pajak`, D-041).

## D-046 · 2026-10-15 · Logo Ditlantas dan Jasa Raharja di samping lambang pembuka

Samsat adalah kerja sama Pemerintah Provinsi NTT, Ditlantas Polda NTT, dan Jasa Raharja. Pemilik ingin ketiga logonya tampil di pembuka beranda.

| Hal | Keputusan |
|---|---|
| Susunan | **Ditlantas di kiri, Jasa Raharja di kanan** lambang Provinsi NTT (keputusan pemilik). Kedua logo sekitar dua pertiga tinggi lambang NTT, ketiganya rata bawah, dan lambang NTT tetap di tengah. |
| Kemunculan | **Otomatis hanya saat halaman dibuka** (keputusan pemilik): awalnya hanya lambang NTT; sekitar 2,5 detik kemudian kedua logo bergeser keluar dari balik lambang NTT ke tempatnya. |
| Klik lambang | **Lambang NTT menyembunyikan dan memunculkan** kedua logo (keputusan pemilik) dengan gerak yang sama, kembali ke balik lambang. Lambang NTT menjadi tombol yang juga bisa dipakai dengan papan ketik; pembaca layar diberi tahu apakah logo sedang tampil, dan kursor menampilkan petunjuk "Tampilkan/Sembunyikan logo …". Pengunjung yang memilih gerak dikurangi melihat logo muncul dan hilang tanpa gerak. |
| Teknis | Komponen React kedua di portal (D-045): `resources/js/portal/beranda/lambang-pembuka.tsx`. Kedua logo tertulis di HTML di dalam `<template>`, jadi tidak pernah tampil sebelum komponen siap dan tanpa skrip hanya lambang NTT yang tampil (atribut `hidden` tidak cukup karena `base.css` membuat setiap `img` tampil sebagai blok). Gambar dari pemilik dipotong tepi transparannya dan disimpan sebagai `public/assets/img/logo-ditlantas-240.webp` dan `logo-jasa-raharja-240.webp` (tinggi 240 px). Logo tidak diatur dari dashboard. |

## D-047 · 2026-10-15 · Laporan Penerimaan dari berkas STS per loket

Pemilik ingin laporan penerimaan harian dan bulanan setiap loket (Loket SAMSAT, Samsat Keliling 01–03, Samsat Corner, Mall Pelayanan Publik, dan loket luar kantor lain yang sedang melayani) yang diolah dari berkas STS sistem BPAD, dengan saringan per jenis daftar, jenis kendaraan, kelurahan, kecamatan, dan lainnya, serta pilihan untuk menampilkannya di portal sebagai transparansi.

| Hal | Keputusan |
|---|---|
| Menu | **Menu terpisah** (keputusan pemilik): menu **Laporan Penerimaan** dengan modul baru `penerimaan` yang ditugaskan Administrator seperti modul lain (D-010). Statistik Layanan dan dasbor transparansi beranda tidak berubah. |
| Sumber data | Berkas STS harian atau bulanan hasil ekspor sistem BPAD: tabel HTML yang disimpan berekstensi .xls, satu baris per transaksi di bawah dua baris judul. Berkas tidak mencantumkan loket (UPT BAYAR selalu Kota Kupang), jadi pegawai memilih loket asalnya saat mengimpor. Server memeriksa susunan kolom, tanggal, setiap angka rupiah, dan bahwa JUMLAH sama dengan rinciannya; baris yang tidak terbaca menggagalkan seluruh berkas dengan pesan yang menyebut nomor barisnya. Berkas maks. 10 MB (sekitar 17.000 transaksi; berkas bulanan September berisi 7.319 transaksi, 4,3 MB). Impor selalu didahului **pratinjau** (jumlah transaksi, yang baru, yang dilewati, dan rincian per jenis daftar) tanpa menyimpan apa pun. |
| Data yang disimpan | Hanya yang dibutuhkan laporan: tanggal validasi, jenis daftar, jenis kendaraan (JNS_KEND), kepemilikan (pribadi, umum, pemerintah, atau lainnya, dari JENIS KENDARAAN), merek, warna plat, UPT asal, kecamatan, kelurahan, tahun tunggakan, dan dua belas komponen rupiah beserta jumlahnya. **Tidak disimpan**: nama pemilik, nomor polisi, nomorator, tipe kendaraan, nilai jual, jatuh tempo, RT/RW, ubah bentuk, dan berkasnya sendiri. Berkas STS contoh dari pemilik disimpan di `docs/Data Penerimaan/`, yang diabaikan git karena berisi data pribadi wajib pajak. |
| Transaksi ganda | Setiap transaksi diberi **sidik**: HMAC-SHA256 dengan `APP_KEY` atas nomor polisi, tanggal, jenis daftar, dan jumlah, sehingga nomor polisi tidak bisa ditebak kembali. Transaksi yang sudah pernah diimpor atau tercantum dua kali di berkas dilewati, jadi berkas bulanan aman diimpor setelah berkas hariannya; berkas tanpa transaksi baru ditolak. Dua transaksi dengan nomor polisi, tanggal, jenis daftar, dan jumlah yang sama dianggap satu (berkas September memuat satu pasangan seperti itu, Rp0). Mengganti `APP_KEY` mengubah sidik, jadi setelahnya berkas yang sama bisa terimpor ganda: hapus impor lamanya dulu. |
| Loket | Loket SAMSAT (kantor), Samsat Keliling 01–03, serta setiap gerai tetap dan loket sementara di Layanan Luar Kantor (D-043), dikenali dari jenis dan nama tempatnya. Nama loket dicatat pada setiap impor, jadi laporan memakai nama dari impor terakhirnya. |
| Data awal | Berkas bulanan September 2026 adalah **Loket SAMSAT kantor saja** (keputusan pemilik), begitu juga berkas harian 14 Oktober 2026. Keduanya diimpor ke database pengembangan lewat fitur ini. |
| Laporan | Periode **Harian**, **Bulanan**, atau **Rentang** (maks. satu tahun), dengan saringan loket, jenis daftar, jenis kendaraan, kepemilikan, warna plat, merek, asal UPT, kecamatan, kelurahan, dan ada/tanpa tunggakan; semuanya dijumlahkan database. Ringkasan berbentuk bento: total penerimaan dengan susunan komponennya (PKB, BBNKB, denda, tunggakan, opsen), transaksi, kendaraan baru (jenis daftar Baru, seperti contoh tampilan yang disetujui pemilik), pajak provinsi, dan opsen kabupaten/kota. Pembanding: untuk satu hari, hari sebelumnya yang berisi transaksi; untuk bulan penuh, bulan-bulan sebelumnya sebanyak itu; untuk rentang lain, hari-hari tepat sebelumnya sebanyak itu. Kartu per loket menandai loket yang menurut jadwal Layanan Luar Kantor melayani pada hari itu tetapi belum diimpor. Grafik per hari, per jenis daftar, per jenis kendaraan, per kecamatan, dan per asal UPT; tabel rincian per setiap saringan dan per tanggal, yang bisa diekspor sebagai CSV (pemisah titik koma, untuk Excel berbahasa Indonesia). |
| Hapus impor | Menghapus impor menghapus transaksinya dari laporan; berkasnya bisa diimpor ulang. Impor, hapus, dan siapa pelakunya tercatat di log aktivitas. |
| Diubah | [D-079](#d-079--2026-10-24--rincian-penerimaan-per-transaksi): nomor polisi, nama, RT/RW, dan kolom STS lain kini disimpan terenkripsi untuk transaksi 7 hari terakhir saja, untuk tabel Rincian penerimaan di dashboard. |
| Portal | Dibuat di [D-048](#d-048--2026-10-15--halaman-portal-laporan-penerimaan). **Per impor, setelah diperiksa** (keputusan pemilik): setiap impor punya tanda tampil yang awalnya mati, dan hanya impor yang dinyalakan yang masuk halaman publik. **Sampai kelurahan, angka kecil disamarkan** (keputusan pemilik): kelompok dengan kurang dari 3 transaksi digabung menjadi "Lainnya (disamarkan)" yang berisi sedikitnya 3 transaksi, dihitung di server; hasil saringan dengan kurang dari 3 transaksi tidak ditampilkan. Endpoint publiknya menerima parameter saringan yang terdaftar, pengecualian dari aturan D-004 bahwa API publik menolak query parameter. |

## D-048 · 2026-10-15 · Halaman portal Laporan Penerimaan

Tahap kedua D-047: penerimaan yang sudah diperiksa tampil di portal publik sebagai transparansi kepada masyarakat dan wajib pajak.

| Hal | Keputusan |
|---|---|
| Halaman | `/penerimaan` (Laporan Penerimaan), komponen React portal (D-045) `resources/js/portal/penerimaan/laporan-penerimaan.tsx`. **Menu Informasi dan beranda** (keputusan pemilik): tautan di menu Informasi (desktop dan ponsel, di semua halaman lewat partial header) dan "Lihat laporan penerimaan" di bagian Transparansi beranda (sejak D-055 di dalam tab Penerimaan pajak dasbor beranda, yang meringkas laporan ini). Periode dan saringan tertulis di alamat halaman, jadi laporan yang sedang dilihat bisa dibagikan. |
| Yang tampil | Hanya transaksi dari impor yang kolom **Portal**-nya dinyalakan di Riwayat impor. **Administrator saja** (keputusan pemilik) yang menyalakan dan mematikannya, dengan konfirmasi sebelum menyalakan; perubahannya tercatat di log aktivitas ("menampilkan … di portal", "menyembunyikan … dari portal"). Pegawai lain melihat statusnya. Tanpa periode di alamat, halaman membuka hari terakhir yang sudah tampil. |
| Saringan | **Utama** (keputusan pemilik): periode harian, bulanan, atau rentang (maks. satu tahun, di dalam tanggal yang tersedia) ditambah loket, jenis daftar, jenis kendaraan, kecamatan, dan kelurahan. Daftar pilihan saringan hanya memuat nilai dengan sedikitnya 3 transaksi dalam periode itu. Saringan dan rentang dihapus dari portal di D-049. |
| Angka | **Total, komponen, dan CSV** (keputusan pemilik): total penerimaan dengan susunan komponen (PKB, BBNKB, denda, tunggakan, opsen) dan perubahannya terhadap periode sebelumnya, transaksi, kendaraan baru, pajak provinsi, opsen kabupaten/kota, penerimaan per hari (untuk lebih dari sehari), per loket, jenis daftar, jenis kendaraan, dan kecamatan, serta tabel rincian per saringan dan per tanggal yang bisa diunduh sebagai CSV dari data yang sudah disamarkan. |
| Penyamaran | Dihitung server, sesuai D-047: kelompok dengan kurang dari 3 transaksi digabung menjadi "Lainnya (disamarkan)"; bila gabungan itu masih kurang dari 3 transaksi, kelompok tampil dengan transaksi paling sedikit ikut digabung, agar kelompok kecil tidak bisa dihitung dari total. Hasil saringan atau periode pembanding dengan 1–2 transaksi tidak ditampilkan sama sekali (0 transaksi tetap ditampilkan sebagai nol). Hari dengan kurang dari 3 transaksi tetap terdaftar tanpa angka, dengan aturan gabungan yang sama. |
| API | `GET /api/public/penerimaan` menerima parameter terdaftar saja (`dari`, `sampai`, `loket[]`, `jenisDaftar[]`, `jenisKendaraan[]`, `kecamatan[]`, `kelurahan[]`); parameter lain ditolak `422`. Ini pengecualian dari D-004. Batas 60 permintaan per menit per alamat, di samping batas API publik. |

Batas yang diketahui: ambang 3 transaksi mencegah angka kelompok kecil terbaca langsung, tetapi tidak mencegah pengunjung mengurangkan dua hasil saringan yang hanya berbeda satu transaksi (mis. satu kelurahan seluruhnya dan kelurahan yang sama tanpa satu jenis daftar). Data tidak memuat nama, nomor polisi, atau alamat lengkap, jadi yang bisa ditebak hanya rupiah transaksi bila pengunjung sudah tahu siapa pemiliknya. Bila perlu, saringan dapat dibatasi atau angka dibulatkan. Ditutup di D-049, bersama komponen per kelompok yang ternyata membuka satu transaksi.

## D-049 · 2026-10-15 · Laporan Penerimaan portal sebagai tabel tetap

Memperketat D-048 sebelum data penerimaan naik ke produksi. Pemeriksaan pada data September menemukan dua celah. Pertama, komponen per kelompok: pada 114 dari 175 baris kelurahan yang tampil, kolom BBNKB, denda, atau tunggakan berasal dari 1–2 transaksi saja, sehingga angka satu wajib pajak terbaca langsung di tabel dan CSV. Kedua, selisih: dua permintaan cukup untuk membuka satu transaksi, misalnya rentang 1–15 dikurangi 1–14 pada saringan yang sama, nilai saringan di luar daftar pilihan, atau kelompok "Lainnya" di satu saringan dikurangi sel yang tampil di saringan lain.

| Hal | Keputusan |
|---|---|
| Per kelompok | **Transaksi dan jumlah saja** (keputusan pemilik) di kartu, tabel rincian, dan CSV. Susunan komponen (PKB, BBNKB, denda, tunggakan, opsen) serta kotak Kendaraan baru, Pajak provinsi, dan Opsen hanya untuk seluruh periode (semua loket). |
| Periode | **Tabel tetap** (keputusan pemilik). *Harian*: total dan komponennya saja, dengan tautan ke laporan bulanannya. *Bulanan*: total, komponen, batang per hari, kartu per loket/jenis daftar/jenis kendaraan/kecamatan, dan tabel rincian per jenis daftar, jenis kendaraan, loket, kecamatan, kelurahan, dan tanggal. Saringan dan rentang dihapus dari portal; dashboard tidak berubah. |
| Penyamaran | Sama seperti D-048 (kelompok di bawah 3 transaksi digabung, ditambah kelompok terkecil bila gabungannya masih di bawah 3), dengan dua tambahan agar tabel yang saling terkait tidak membuka satu sama lain. **Kelurahan per kecamatan**: semua kelurahan di kecamatan yang disamarkan ikut disamarkan, dan di kecamatan lain kelurahan yang disamarkan berjumlah sedikitnya 3 transaksi, agar total kecamatan dikurangi kelurahan yang tampil tidak membuka satu kelurahan. **Hari dan bulan**: hari yang disamarkan di batang bulanan (termasuk yang ikut digabung) juga disamarkan di laporan hariannya, begitu pula sebagai periode pembanding. Bulan dengan 1–2 transaksi tidak ditampilkan. |
| API | `GET /api/public/penerimaan` hanya menerima `tanggal=YYYY-MM-DD` atau `bulan=YYYY-MM` (tidak keduanya); tanpa parameter, hari terakhir yang tampil. Parameter lain, termasuk `dari`, `sampai`, dan saringan D-048, ditolak `422`. Respons tidak lagi memuat `pilihan`; ada `periode` (`harian`/`bulanan`) dan `kendaraanBaru`. Halaman menulis `?tanggal=` atau `?bulan=` di alamatnya. |

Yang masih diterima: komponen seluruh hari (mis. denda hari itu dari satu transaksi) dan kendaraan baru seluruh hari tetap tampil tanpa keterangan lain selain tanggal. Jumlah sebuah kelompok yang didominasi satu transaksi besar (mis. satu kendaraan baru di kelurahan kecil) tetap terlihat sebagai jumlah kelompok, tidak terpisah.

## D-050 · 2026-10-15 · Papan Layanan berlaku setiap hari

Isi papan layanan jarang berubah, jadi pemilik tidak ingin menyimpannya ulang setiap hari kerja. Ini mengganti aturan "hanya pada hari pembaruan" dari D-015.

| Hal | Keputusan |
|---|---|
| Isi | **Semua isi** (keputusan pemilik): nomor antrean, layanannya, perkiraan waktu tunggu, selisih dari kemarin, status loket, dan catatan dari penyimpanan terakhir tampil di beranda setiap hari sampai diubah. |
| Loket tutup | **Ikuti Jam Pelayanan** (keputusan pemilik): selama loket tutup menurut jam loket dan penyesuaiannya (di luar jam, hari tutup, atau penyesuaian tutup), semua loket tampil *Tutup* dan waktu tunggu serta selisihnya tidak ditampilkan. Bila jam loket belum diatur atau gagal dimuat, papan tampil apa adanya. Papan mengikuti buka-tutup dan pergantian hari selama halaman terbuka (diperiksa setiap 30 detik). |
| Label waktu | **"Diperbarui hari ini"** (keputusan pemilik) pada hari selain hari penyimpanan, tanpa tanggal penyimpanan terakhir; pada hari penyimpanan tetap "Diperbarui HH.MM WITA". Tanggal penyimpanan terakhir tetap terlihat di dashboard. |
| Server | Tidak berubah: `GET /api/public/papan` tetap memberikan `diperbarui` dari penyimpanan terakhir. |

Jadwal Pemutakhiran di dashboard masih bisa mencatat papan sebagai "Setiap hari kerja"; frekuensinya diubah pengelola bila perlu.

## D-051 · 2026-10-15 · Antrean Online: rencana dan keputusan awal

Pemilik meminta Sistem Antrean Online (Queue Management System) di bagian Layanan, berdasarkan flowchart pemilik: nomor antrean tercetak menggantikan nomor tulis tangan, satu nomor mengikuti berkas dari Meja Informasi sampai Loket 2 – Penyerahan, dan wajib pajak melacak tahap berkasnya lewat QR. Rencana lengkap: [`docs/rencana-antrean-online.md`](rencana-antrean-online.md), disetujui pemilik. **Irisan 1–4 dibangun**: Meja Informasi, cetak dua lembar, halaman lacak, pengaturan layanan; loket pemanggil, layar TV dengan suara, dan pengaturan loket serta layar; pos proses (Penetapan, Server, Pelunasan, Cetak SKPD, Cetak STNK) dengan pindai QR, serta halaman lacak dengan jam setiap tahap dan posisi antrean; arsip dengan riwayat dan ringkasan dengan CSV. Berikutnya uji coba di loket, lalu Irisan 5–6.

| Hal | Keputusan |
|---|---|
| Kode layanan | Sesuai flowchart (keputusan pemilik): **A** Registrasi Ulang/Perpanjangan STNK 5 Tahun dan Duplikat STNK, **B** Pengesahan/Pajak Tahunan, **C** BBN/Mutasi, ditambah **D** Pembayaran Online. Urutan tahap per layanan bisa diatur Administrator; isi awal: A dan B melewati semua tahap, C tanpa Cetak STNK, D tanpa Cetak SKPD. |
| Nomor | **A-001** (pemilik): huruf layanan, tanda hubung, tiga digit; mulai dari 001 setiap hari (WITA). Dicetak **hanya di Meja Informasi** setelah berkas lengkap (pemilik), dua lembar di **printer thermal 80 mm** (pemilik): untuk WP dan untuk berkas, keduanya ber-QR. |
| Status tahap | **Pindai QR dulu, API Samsat Online menyusul** (pemilik). Setiap pos menandai tahapnya, tetapi memindai **tidak wajib** (pemilik): bisa juga dipilih dari daftar, dan tahap yang terlewat selesai otomatis saat pos berikutnya menandai. |
| Pemanggilan | **Layar TV + suara** (pemilik) di ruang tunggu, hanya di perangkat yang didaftarkan Administrator. |
| Akun | **Akun pribadi** per petugas (pemilik), modul dashboard `antrean`. |
| Nomor polisi | Disimpan **tanpa batas waktu** untuk mencari berkas atau nomor yang tercecer; hanya Administrator yang menghapusnya. Tampil **apa adanya** di halaman lacak dan layar TV (pemilik). Halaman lacak hanya bisa dibuka dengan kode acak dari QR, tanpa pencarian publik. |
| Lintas hari | Tiket yang belum selesai **tetap aktif dengan nomor lamanya**, ditandai tanggalnya (pemilik). |
| Papan Layanan | **Tetap manual** (D-050) sampai antrean benar-benar berjalan, lalu diambil dari antrean (pemilik). |
| Mulai pakai | **Uji coba paralel** dengan nomor manual (pemilik), setelah PINTU di-deploy ke Laravel Cloud. |
| Pustaka QR | **uqr** 0.1.3 (keputusan pemilik): tanpa dependensi, menghasilkan SVG di peramban, hanya dimuat halaman Meja Informasi. |
| Loket awal (Irisan 2) | **Satu loket per tahap** (pemilik): Loket 1 – Pendaftaran, Loket Kwitansi, Loket 2 – Penyerahan, masing-masing semua layanan; diatur Administrator di Pengaturan Antrean. |
| Suara panggilan | **Tanpa nomor polisi** (pemilik): bunyi tanda lalu "Nomor antrean A, nol nol satu. Silakan ke Loket kwitansi.", dengan nama loket yang dibacakan sesuai pengaturannya. Nomor polisi tetap tampil di layar. |
| Panggil berikutnya | **Nomor yang masih dipanggil otomatis ditunda** (pemilik) saat loketnya memanggil nomor lain. Nomor yang ditunda bisa dipanggil lagi kapan saja. |
| Panggil nomor tertentu | Loket bisa memanggil nomor yang diketik, nomor polisi, atau QR berkas yang dipindai; tahap sebelum loket itu yang belum ditandai dianggap selesai dan dicatat otomatis (rencana §4.3). |
| Layar TV | Dipasang Administrator dengan tautan sekali tampil (`/layar#k=…`); perangkat menyimpan tokennya, server hanya menyimpan hash-nya, dan layar bisa dicabut. |
| Pindai di pos (Irisan 3) | **Langsung ditandai selesai** (pemilik): satu pindaian (pemindai USB, kamera, atau nomor yang diketik) langsung menandai tahap pos itu, lalu tampil konfirmasi singkat dengan tombol **Urungkan**. Urungkan hanya berlaku untuk tanda petugas itu sendiri dan selama nomornya belum berubah lagi; nomor kembali persis ke keadaan sebelumnya. |
| Perubahan data | **Pos Server tersendiri** (pemilik): Penetapan menandai **Perlu perubahan data**, nomor masuk daftar pos Server, dan setelah Server menandai selesai berkas kembali ke daftar Penetapan di urutan lamanya. Selama menunggu perubahan data, nomor tidak bisa dipanggil atau ditandai di tahap sesudahnya. |
| Hapus dari arsip (Irisan 4) | **Tiket seluruhnya** (pemilik): Administrator menghapus tiket beserta nomor polisi dan riwayatnya secara permanen, dan ringkasan ikut berkurang. Hanya tiket yang sudah selesai atau dibatalkan dan dicetak sebelum hari ini: nomor yang masih berjalan dibatalkan dulu, dan nomor hari ini tetap ada agar cetakan berikutnya tidak memakai nomor yang sama. Penghapusan dicatat di log aktivitas dengan nomor dan tanggal, tanpa nomor polisi. |
| Arsip dan ringkasan (Irisan 4) | Dibuka **semua petugas Antrean** (pemilik): mencari menurut nomor, sebagian nomor polisi, QR, tanggal, layanan, status, atau tahap (200 nomor terbaru per pencarian), dan riwayat lengkap dengan petugas dan loketnya. Ringkasan **harian atau rentang sampai 31 hari** (pemilik), dihitung pada tanggal cetak; waktu tunggu dan lama per tahap ditulis sebagai nilai tengah dan hanya diukur dari saat yang tercatat. |
| CSV ringkasan (Irisan 4) | **Ringkasan + daftar tiket** (pemilik): per layanan, per tahap, per hari, lalu satu baris per nomor dengan nomor polisi, status, tahap, dan waktunya. Halaman mengingatkan bahwa berkasnya berisi data pribadi. |
| Halaman lacak (Irisan 3) | Menampilkan jam selesai setiap tahap dan banyaknya nomor yang menunggu di depan pada loket pemanggil (semua layanan dihitung bersama, sesuai satu loket per tahap); tetap tanpa nama petugas. |

Belum diputuskan: akun petugas non-UPTD (D-007 mewajibkan NIP), antrean prioritas, penjelasan di Kebijakan Privasi, dan waktu deploy (rencana §9).

## D-052 · 2026-10-16 · Pemetaan PKB dari berkas Data Potensi

Pemilik meminta fitur **Pemetaan Pajak Kendaraan Bermotor (PKB) Kota Kupang**: pendataan, analisis, dan visualisasi potensi serta kepatuhan pembayaran PKB per wilayah, untuk mengetahui potensi pendapatan, memetakan tunggakan, serta membantu target PAD dan strategi penagihan. Sumbernya berkas **Data Potensi** dari sistem BPAD (contoh awal: jatuh tempo Oktober, tanggal penetapan 16/10/2026, 28.725 kendaraan plat putih Kota Kupang, 43 kolom termasuk identitas pemilik). Data dikelola dan ditampilkan di dashboard dan di portal publik. **Irisan 1 dibangun**: modul dashboard, impor, peta skematis, ringkasan, dan sasaran penagihan. **Irisan 2 dibangun**: halaman portal *Pemetaan PKB* (`/pemetaan`) dan sakelar Administrator "Tampil di portal".

| Hal | Keputusan |
|---|---|
| Data yang disimpan | **Dashboard menyimpan semua kolom termasuk identitas** (nama, KTP, telepon, alamat, nomor polisi, mesin, rangka) untuk sasaran penagihan; **portal publik hanya angka gabungan** per kecamatan dan kelurahan (pemilik). KTP dan telepon disimpan terenkripsi; hanya Administrator dan pegawai bermodul `pemetaan` yang melihatnya, dan hanya Administrator yang menghapus data. |
| Periode | **Impor baru menggantikan data lama**, tanpa riwayat (pemilik). Data berikutnya berupa data master setahun (Januari–Desember); ringkasan bisa disaring per bulan jatuh tempo (dari kolom SD NOTICE). |
| Peta | Awalnya **peta skematis, peta batas resmi menyusul** (pemilik): OpenStreetMap tidak memuat batas kecamatan/kelurahan Kota Kupang. Sejak 2026-10-16 **peta memakai batas kecamatan sungguhan dari geoportal** (pemilik): geodatabase batas desa/kelurahan edisi Mei 2021 (BIG bersama pemerintah daerah) di layanan `Batas_Administrasi` geoportal Kementerian Pertanian, diunduh sekali sebagai GeoJSON dan diubah oleh `scripts/batas-kecamatan.mjs` menjadi jalur SVG di `resources/js/portal/pemetaan/batas-kecamatan.ts` (±3 KB, dipakai portal dan dashboard; tanpa peta dasar atau permintaan ke pihak luar). Batasnya sudah disederhanakan oleh layanan itu (15–43 titik per kecamatan, ±150 km²) dan belum mengikuti batas kota yang definitif (Permendagri 46/2022); sumbernya disebut di halaman. Layanan tidak mencantumkan lisensi. Batas **kelurahan** menunggu berkas resmi (Bappeda Kota Kupang, BIG, atau BPS); geoportal BPS tidak dapat dihubungi saat diperiksa. Pada hari yang sama pemilik memberikan berkas **Batas Desa/Kelurahan BIG skala 1:10.000 edisi 27 Desember 2022** (shapefile `ADMINISTRASI_AR_DESAKEL`, kemasan LapakGIS, WGS 1984; paket RBI 2018 yang lain hanya memuat potongan utara kota). Isinya ke-51 kelurahan Kota Kupang dengan kode Kemendagri, sama dengan daftar resmi (lima ejaan dipetakan: Bakunase Dua, Naikoten Satu/Dua, Batu Plat, Lai Lai Bisi Kopan), total ±160 km². Atas usul yang disetujui pemilik, peta kini memakai berkas itu: `scripts/batas-wilayah.mjs` memecah batas menjadi ruas bersama, menyederhanakan setiap ruas sekali (23.306 → 2.226 titik), lalu merangkai kelurahan dan kecamatan dari ruas yang sama (tanpa celah) ke `resources/js/portal/pemetaan/batas-wilayah.ts` (±18 KB gzip). Peta menampilkan kecamatan, dan **kecamatan yang dipilih diperbesar dengan kelurahannya** diwarnai menurut ukuran yang sama (kecamatan lain redup dan bisa dipilih); label kelurahan yang akan saling menimpa dilewati (nama tetap di keterangan dan tabel). Berkas asli tidak masuk repo. README kemasan tidak memuat ketentuan penggunaan; pemilik memastikan (2026-10-16) bahwa ketentuan LapakGIS membolehkan batas wilayah turunannya ditampilkan di situs. Sumber BIG disebut di halaman. |
| Portal (Irisan 2) | **Kecamatan dan kelurahan** (pemilik): jumlah kendaraan per jenis dan status kepatuhan, serta rupiah potensi dan tunggakan; kelompok di bawah 3 kendaraan disamarkan, dan baru tampil setelah Administrator menyalakannya (seperti D-048). Tanpa nama, nomor polisi, alamat, atau identitas lain. |
| Jenis kendaraan di portal | Awalnya **roda tiga digabung dengan roda empat** per kecamatan dan kelurahan ("Roda tiga+"), karena roda tiga sangat sedikit (37 kendaraan). Sejak 2026-10-16 **roda tiga dan roda empat dipisah di semua tabel, dashboard dan portal** (pemilik), dengan konsekuensi yang disetujui: pada data 16/10/2026 semua angka kota dan kecamatan tampil, tetapi di tingkat kelurahan 12 angka roda tiga (10 di antaranya 1–2 kendaraan), 14 angka roda empat, dan 2 angka roda dua disamarkan. Panel kota juga menyebut **jenis tidak tercatat** (kendaraan tanpa jenis di berkas, 14 pada data 16/10/2026), agar ketiga jenis roda dan angka itu berjumlah sama dengan total (pemilik); angka itu hanya disembunyikan bila 1–2 dan tidak ikut penyamaran lanjutan karena memang selisih angka yang sudah tampil. |
| Periode di portal | **Seluruh data saja** (pemilik): tanpa saringan bulan jatuh tempo; parameter kueri ditolak. |
| Letak di portal | **Menu Informasi dan beranda** (pemilik): tautan "Pemetaan PKB" di menu Informasi (desktop dan seluler) dan "Lihat pemetaan PKB per wilayah" di bagian Transparansi beranda, di samping Laporan Penerimaan (sejak D-055 di dalam tab Pemetaan PKB dasbor beranda, yang meringkas pemetaan ini). |
| Daftar sasaran penagihan | **Mulai dari kendaraan yang belum taat** (pemilik, 2026-10-16): saringan Kepatuhan diberi pilihan *Belum taat* (semua selain Taat) yang terpilih sejak awal dan setelah *Atur ulang*; *Semua status* dan tiap status tetap bisa dipilih. Yang disaring statusnya, bukan tagihan Rp0, karena 465 kendaraan *Menunggak 4 Tahun*/*4 Tahun 11 Bulan* di data 16/10/2026 bertagihan Rp0 (NJKB kosong di berkas) dan tetap sasaran penagihan. Pesan hasil kosong memberi tahu bahwa kendaraan taat tidak termasuk. |
| Kolom tabel | **Administrator memilih kolom** tabel pemetaan (pemilik): satu pilihan untuk tabel kecamatan dan kelurahan yang berlaku di dashboard dan portal (Kendaraan, Roda dua, Roda tiga, Roda empat+, Taat, Belum bayar, Menunggak, % menunggak, Potensi pokok, Tagihan, Tunggakan), dan pilihan tersendiri untuk daftar Sasaran penagihan yang hanya ada di dashboard. Pilihan tersimpan di server (pengaturan `pemetaan`) sehingga tetap sama setelah muat ulang atau masuk lagi; nama wilayah dan nomor polisi selalu tampil; sedikitnya satu kolom per tabel. Portal tetap menerima angka semua kolom wilayah (peta dan panel kota memakainya); pilihan hanya mengatur tabel. |
| Tampil di portal | Sakelar **khusus Administrator** di halaman dashboard; menyalakannya meminta konfirmasi, mematikannya tidak. Impor baru selalu mulai tersembunyi, jadi data baru perlu diperiksa dan dinyalakan lagi. Dicatat di log aktivitas ("menampilkan … di portal", "menyembunyikan … dari portal"). |
| Penyamaran | Setiap angka yang menggambarkan 1–2 kendaraan disamarkan (rupiah menurut banyaknya kendaraan di baliknya: potensi = kendaraan, tagihan = kendaraan belum taat, tunggakan = kendaraan menunggak). Lalu angka lain ikut disamarkan agar yang disamarkan tidak bisa dihitung dari total: (1) bila satu angka saja yang disamarkan di antara sebuah total dan bagian-bagiannya (kendaraan suatu wilayah = roda dua + roda tiga+, = taat + belum bayar + menunggak; roda tiga+ kota = roda tiga + roda empat; angka kecamatan = jumlah kelurahannya; angka kota = jumlah kecamatannya), angka bagian terkecil yang tampil ikut disamarkan, atau totalnya bila tak ada lagi; (2) lalu semua total digabung sebagai persamaan (eliminasi bilangan bulat), dan selama satu angka tersamar 1–2 kendaraan, atau dua angka tersamar bersama di bawah 3 kendaraan, masih bisa dihitung, satu angka lagi di dekatnya disamarkan (yang terkecil yang memutusnya, angka nol paling akhir). Kendaraan tanpa jenis tercatat dan dengan teks kepatuhan lain dianggap diketahui pengunjung (perkiraan terburuk). Diuji dengan audit acak terpisah (3.000+ susunan data rekaan, 0 kebocoran); pada data 16 Okt 2026 tidak ada angka yang disamarkan. |
| Kecamatan | Ditentukan dari **kelurahan menurut daftar resmi** 6 kecamatan dan 51 kelurahan Kota Kupang, karena kolom KECAMATAN di berkas mencatat beberapa kecamatan untuk kelurahan yang sama (99,3% baris tetap cocok; selisih terbesar Bakunase II). Baris tanpa kelurahan yang dikenal dihitung sebagai "Tanpa kelurahan". Batas BIG 2022 menegaskan daftar ini: Bakunase II (Bakunase Dua, 53.71.05.1002) masuk **Kota Raja**, jadi kolom KECAMATAN berkas Data Potensi yang sering mencatat Oebobo memang keliru. |
| Kepatuhan | Dikelompokkan dari kolom KEPATUHAN: **Taat**, **Jatuh tempo hari ini**, **Terlambat < 1 tahun**, **Menunggak ≥ 1 tahun** (lama dari kolom TAHUN TUNGGAK; 4 berarti 4 tahun atau lebih), Lainnya. **Tagihan** = pokok dan denda berjalan ditambah pokok dan denda tunggakan, untuk kendaraan yang belum taat. Roda: sepeda motor = roda dua, jenis berakhiran R3 = roda tiga, lainnya roda empat atau lebih. |
| Impor | Berkas dibaca **di peramban** lalu dikirim per 1.000 baris, agar berkas besar (data setahun) tidak terbentur batas unggah dan memori server; impor yang tidak selesai dibuang saat impor berikutnya dimulai. Saat selesai, kendaraan dihitung sekali ke tabel ringkasan agar peta dan tabel tetap cepat. |
| Diubah ([D-103](#d-103--2027-01-02--impor-data-potensi-tanpa-permintaan-panjang)) | Ringkasan kini dihitung per bagian saat baris tiba, dan impor yang digantikan, dibuang, atau dihapus hanya ditandai lalu barisnya dihapus bertahap, karena impor setahun di produksi gagal `504`. |

## D-053 · 2026-10-16 · Urutan "Di luar kantor hari ini" di papan Beranda

Pemilik ingin kartu papan layanan di beranda setinggi isinya, tanpa ruang kosong di bawahnya, dan bisa menentukan layanan luar kantor mana yang tampil paling atas, kedua, dan seterusnya.

| Hal | Keputusan |
|---|---|
| Tinggi kartu | Di layar lebar (di atas 980 px) kartu Nomor antrean, Perkiraan waktu tunggu, dan Pengumuman setinggi isinya (permintaan pemilik); dua kartu pada baris yang sama tetap sama tinggi. Kartu *Di luar kantor hari ini* mengikuti tinggi dua baris di kirinya dan menampilkan dari atas sebanyak yang muat; sisanya diringkas menjadi "+N Lokasi lain hari ini". Di layar 980 px ke bawah tetap 4 lokasi pertama. |
| Tempat mengatur | **Per tanggal di halaman Layanan Luar Kantor** (pemilik): tombol *Atur urutan papan* di kartu hari (hari ini dan sesudahnya, bila ada dua layanan atau lebih) pada pratinjau minggu. Daftarnya memuat semua jenis yang dilayani hari itu (Samsat Keliling, gerai, loket sementara), termasuk yang belum aktif, dengan tombol naik dan turun. Diatur pengelola Layanan Luar Kantor dan Administrator. |
| Aturan urutan | Urutan disimpan per tanggal (tabel `service_board_orders`). Tanggal yang belum diatur tetap urut jam; entri yang ditambahkan sesudah diatur tampil di bawah, urut jam. Urutan yang sama dengan urut jam disimpan sebagai "kembali urut jam". Salin hari dan salin minggu tidak menyalin urutan. |
| Cakupan | **Hanya papan Beranda** (pemilik); halaman Jadwal tetap urut jam. `GET /api/public/keliling` memberi `urutanPapan` pada setiap jadwal tanpa mengubah urutan `jadwal`. |

## D-054 · 2026-10-17 · Halaman Aplikasi & Situs

Pemilik meminta satu halaman portal yang memuat aplikasi dan situs milik atau buatan BPAD/UPTD, beserta menu di dashboard (bagian Alat Bantu) untuk menambah, mengubah, dan menghapusnya, dengan logo dari sumber masing-masing aplikasi.

| Hal | Keputusan |
|---|---|
| Daftar awal | Lima aplikasi dari pemilik, sesuai urutannya: **PINTU** (situs ini), **PRO NTT** (bayar Pajak Tahunan online, hanya di Google Play; pengembang BAPENDA NTT), **SIKAP** (Sistem Informasi Kepegawaian dan Arsip Pegawai UPTD), **SIPAS** (Sistem Informasi Pengelolaan Administrasi SKPD), dan **Tilang / Razia** (Razia SAMSAT Kota Kupang). Keterangan singkat disusun dari nama, keterangan di situs masing-masing, dan permintaan pemilik; SIKAP, SIPAS, dan Tilang / Razia ditandai "Khusus pegawai/petugas" di keterangannya. |
| Pengelola | **Modul baru *Aplikasi & Situs*** (pemilik): Administrator selalu bisa, dan Administrator dapat menugaskannya ke pegawai di Akun Pegawai. Menu ada di bagian Alat Bantu dan hanya tampil bagi yang berhak. Tanpa alur publikasi: perubahan langsung tampil di portal. |
| Letak di portal | **Menu Layanan** (pemilik): "Aplikasi & Situs" di `/aplikasi`, desktop dan seluler, bersama Persyaratan Layanan, Alur Non-Tunai, dan Simulasi Pajak. |
| Susunan halaman | **Satu daftar** (pemilik) sesuai urutan di dashboard, tanpa pembagian masyarakat/pegawai. Tiap kartu: logo, nama, nama lengkap, keterangan, jenis (situs web atau Android · Google Play), pengelola (BPAD Provinsi NTT atau UPTD Kota Kupang), dan tombol "Buka situs", "Unduh di Google Play", atau "Buka halaman" (halaman portal). Tautan ke luar portal dibuka di tab baru. Catatan di bawah daftar mengingatkan agar waspada terhadap aplikasi atau situs tiruan. |
| Logo | **Diunduh dari sumber masing-masing** (pemilik mengizinkan): ikon PRO NTT dari Google Play, logo SIKAP dari `raw.githubusercontent.com/ElwinMusadi/app-assets`, logo SIPAS dari situs SIPAS, dan ikon Razia SAMSAT dari situs Tilang; PINTU memakai ikonnya sendiri. Semua dikecilkan menjadi 240 × 240 px WebP di `public/assets/img/aplikasi/`. SIKAP, SIPAS, dan Tilang / Razia sama-sama berlogo Pemprov NTT, sesuai sumbernya. Logo baru diunggah lewat dashboard (tujuan `aplikasi`); logo bawaan tetap di situs bila aplikasinya dihapus atau logonya diganti. |
| Aturan tautan | Alamat lengkap atau halaman portal; aplikasi Android harus ditautkan ke halamannya di Google Play, karena portal menawarkannya sebagai "Unduh di Google Play". |

## D-055 · 2026-10-17 · Ringkasan penerimaan dan pemetaan di dasbor beranda

Pemilik ingin bagian *Transparansi layanan* di beranda menampilkan ringkasan Laporan Penerimaan dan Pemetaan PKB secara otomatis, tanpa dua tautan terpisah di bawah judulnya; pengunjung yang ingin rinciannya baru membuka halaman masing-masing.

| Hal | Keputusan |
|---|---|
| Penerimaan pajak | Tab *Penerimaan pajak* **diisi otomatis dari Laporan Penerimaan yang ditampilkan di portal**, untuk **tahun berjalan** (pemilik): Total penerimaan (dengan banyaknya transaksi), PKB, BBNKB, dan Opsen kabupaten/kota (dengan persennya dari total), serta grafik penerimaan per bulan Januari–Desember tahun data terakhir. Tanpa persen naik/turun, karena bulan berjalan belum lengkap. Data dari `GET /api/public/penerimaan/ringkasan`: bulan dengan 1–2 transaksi disamarkan seperti di Laporan Penerimaan dan tidak ikut dijumlah, dan bulan di luar tanggal data tampil "belum ada data". |
| Pemetaan PKB | Tab baru *Pemetaan PKB* setelah Penerimaan pajak, **empat angka dan grafik kecamatan** (pemilik): Objek pajak, Taat, dan Menunggak ≥ 1 tahun (dengan persennya), Tagihan belum terbayar, serta grafik persen menunggak per kecamatan, dari `GET /api/public/pemetaan`. |
| Tautan | "Lihat laporan penerimaan" dan "Lihat pemetaan PKB per wilayah" di bawah judul bagian dihapus (pemilik); masing-masing kini tampil di dalam panel dasbor pada tabnya. |
| Bila belum tampil | Kedua tab disembunyikan selama datanya belum dinyalakan untuk portal (sakelar Administrator D-048 dan D-052). Tab lain tetap dari Statistik Layanan dan hanya berisi angka bila terverifikasi pimpinan (D-018). |
| Statistik Layanan | Kategori Penerimaan pajak **dihapus dari editor** (pemilik): Statistik Layanan tinggal tiga kategori (Transaksi pelayanan, Samsat Keliling, Kepuasan masyarakat). Dokumen yang tersimpan sebelumnya dibaca tanpa kategori itu, dan kategori itu hilang saat disimpan lagi. |

## D-056 · 2026-10-17 · Kategori Statistik Layanan bisa disembunyikan dari portal

Pemilik ingin ketiga kategori Statistik Layanan (Transaksi pelayanan, Samsat Keliling, Kepuasan masyarakat) masing-masing punya pilihan tampil di portal atau tidak.

| Hal | Keputusan |
|---|---|
| Sakelar | Setiap kategori di dashboard Statistik Layanan punya sakelar **Tampil di portal** (permintaan pemilik), tersimpan di dokumen `statistik` sebagai `tampil` per kategori. Bawaannya menyala, dan dokumen yang disimpan sebelumnya dibaca dengan semua kategori tampil, jadi beranda tidak berubah sampai sakelar dimatikan. |
| Di beranda | Kategori yang dimatikan **tidak muncul sebagai tab** dasbor transparansi beranda, apa pun status datanya (Ilustrasi atau Terverifikasi); isinya tetap tersimpan di dashboard. Bila tab yang terpilih tersembunyi, beranda memilih tab pertama yang tampil; bila tidak ada tab sama sekali, panel menyatakan statistik layanan belum diterbitkan. `GET /api/public/statistik` menyebut kategori yang tampil di `kategori` dan hanya mengirim angka kategori itu. |
| Status data | Status Ilustrasi/Terverifikasi (D-018) tetap berlaku untuk semua kategori: kategori yang tampil tetap menunggu status Terverifikasi sebelum angkanya terbit. |

## D-057 · 2026-10-17 · Tema portal dan dashboard: rencana dan keputusan awal

Pemilik ingin Administrator dapat mengatur tema (jenis huruf, warna utama, skala tampilan, dan pengaturan tampilan lain yang lazim) dari menu Pengaturan di dashboard, agar tampilan tidak itu-itu saja. Rencananya di [`docs/rencana-tema-situs.md`](rencana-tema-situs.md). **Irisan 1 (fondasi) dibangun** pada 17 Oktober 2026, tanpa perubahan tampilan: warna dan sudut yang ditulis langsung menjadi variabel bernilai sama (dipakai dengan nilai cadangan karena CSS portal tidak berversi), daun logo punya variabel sendiri agar tetap biru, huruf dan ukuran dashboard bisa ditimpa, serta `/tema-portal.css` dan `/tema-dashboard.css` (masih kosong) dimuat di semua halaman. **Irisan 2 dibangun** pada hari yang sama: tab *Tampilan* di Pengaturan dengan bagian Portal dan Dashboard (enam tema siap pakai, warna utama dengan turunan yang dijaga kontrasnya, nuansa latar, huruf teks dan judul, kelengkungan sudut, pratinjau langsung, kembali ke bawaan, samakan dengan portal). Seperti Pengaturan Situs (D-026), tema bukan milik modul sehingga tidak tercatat di log aktivitas per modul; riwayat tema mencatat siapa dan kapan. **Irisan 3 dibangun** pada hari yang sama: skala tampilan 90–120% (portal lewat `zoom`, kecuali layar TV antrean yang sudah memenuhi layarnya; dashboard lewat ukuran huruf dasar, untuk 110–120% hanya di layar mulai 768 px karena beberapa halaman dashboard melebar di ponsel; kemudian mulai 1024 px, lihat baris *Skala dashboard*), tautan *Pratinjau di portal* yang menampilkan tema belum disimpan hanya di peramban yang membukanya selama 30 menit, dan riwayat lima tema terakhir dengan penyimpannya. **Irisan 4 dibangun** pada hari yang sama: mode gelap portal dan warna bilah peramban yang mengikuti latar portal. **Irisan 5** (permintaan pemilik, hari yang sama): pilihan ketebalan judul. **Irisan 6**: warna gelap tombol dan navigasi. **Irisan 7**: warna panel gelap. **Irisan 8**: warna navbar dan efek glass.

| Hal | Keputusan |
|---|---|
| Cakupan | **Portal dan dashboard punya tema masing-masing** (pemilik), diatur dari satu tab *Tampilan* di Pengaturan, khusus Administrator. Absensi mengikuti dashboard; 404, Login Pegawai, Aktivasi, dan layar TV antrean mengikuti portal. Mode gelap dashboard tetap pilihan tiap pegawai. |
| Pengaturan | Tema siap pakai (PINTU bawaan dan beberapa lainnya), warna aksen bebas dengan turunan warna yang dipaksa memenuhi kontras WCAG AA, nuansa latar, huruf teks dan judul, skala tampilan, dan kelengkungan sudut; tombol kembali ke bawaan. Warna status (taat, menunggak, peringatan) tidak ikut aksen. |
| Skala portal | **`zoom` per halaman** (pemilik), 90–120%, karena CSS portal memakai px; dashboard memakai ukuran huruf dasar (rem). |
| Skala dashboard | **110% dan 120% baru berlaku di layar mulai 1024 px** (pemilik, 17 Oktober 2026, sesudah Irisan 3; semula mulai 768 px). Di 768 px dengan sidebar terbuka, lebar isi pada 120% tinggal ±400 px: 110% membuat 7 halaman dan 120% membuat 12 halaman lebih lebar dari layar, dan judul header tinggal beberapa huruf. Di 768–1023 px dashboard tetap 100%. Header juga meringkas diri menurut lebarnya sendiri (kotak Cari lalu *Lihat di portal* menjadi ikon), karena di 1024 px judul terpotong sampai 111 px (110%) dan 29 px (120%); di 1280 px ke atas tampilannya tetap. Skala 90% tetap berlaku di semua layar. |
| Logo | **Tetap biru PINTU** (pemilik) di header, footer, dan favicon. Sejak D-104 logonya B1 Ruang: tetap tidak ikut warna tema, tetapi putih di latar gelap. |
| Huruf | **Daftar terkurasi yang di-host sendiri** (pemilik), berlisensi OFL, bukan Google Fonts. |
| Navbar (Irisan 8) | Pemilik ingin navbar portal punya warna sendiri dan efek glass. **Warna bebas, teks menyesuaikan** (navbar terang: teks, ikon, logo, dan tombol gelap); **menu turun dan menu ponsel ikut** warna dan efek glass navbar; **efek glass bertingkat** *Halus*, *Sedang*, *Kuat* (semua pilihan pemilik). Bawaan mengikuti *Warna gelap*, tanpa glass. Server menjaga tautan navbar terbaca; tutupan glass dinaikkan bila perlu. |
| Warna panel gelap (Irisan 7) | Sesudah mencoba *Biru malam*, pemilik ingin panel gelap (papan layanan, dasbor layanan, kotak cek pajak, media, layar TV) juga bisa diganti dan memilih **pilihan warna terpisah** dari *Warna gelap*, hanya di bagian portal. Server menjaganya gelap (kecerahan paling tinggi 0,22) dan teks putih, abu, dan aksen di atasnya terbaca. Tema siap pakai tetap hitam. |
| Warna gelap (Irisan 6) | Pemilik ingin hitam yang dipakai sebagai latar bisa diganti. **Tombol dan navigasi saja** (pemilik): tombol gelap, pilihan terpilih, navigasi dan menunya, toast, dan kartu gelap di portal (`--ink` sebagai isian dan `--chrome`), tombol utama di dashboard (`--primary`); panel gelap (papan layanan, dasbor beranda, layar TV) tetap hitam, warna teks tetap. **Warna bebas dengan contoh** (pemilik): Hitam, Dari warna utama, Biru malam, Hijau tua, Cokelat kopi, Ungu terong; server menjaganya tetap gelap (kecerahan OKLCH paling tinggi 0,28) dan terbaca. **Tema siap pakai tetap hitam** (pemilik). |
| DM Sans khusus judul (sesudah Irisan 5) | **DM Sans hanya untuk judul** (pemilik, 17 Oktober 2026): berkas DM Sans yang di-host tidak punya angka berlebar sama (`tnum`), padahal tabel portal dan dashboard memakainya (`tabular-nums`), jadi angka tabel tidak sejajar bila DM Sans menjadi huruf teks. Tema siap pakai *Senja* kini teks Nunito Sans dan judul DM Sans. |
| Ketebalan judul (Irisan 5) | Pemilik merasa judul Plus Jakarta Sans kurang tebal (pada 600 setebal 88% judul bawaan). **Tiga tingkat** per bagian: Semi-tebal 600 (bawaan), Tebal 700, Ekstra tebal 800, tanpa Light/Regular; saat huruf judul diganti, ketebalan diisi saran untuk huruf itu. **Judul kartu, dialog, dan lembar samping dashboard ikut huruf dan ketebalan judul** (pemilik; sebelumnya hanya angka dan judul besar). **Ketebalan teks tetap 400** (pemilik). |
| Mode gelap portal (Irisan 4) | **Ditetapkan Administrator** (pemilik): portal terang atau gelap untuk semua pengunjung, apa pun pengaturan perangkatnya, tanpa tombol di portal. Mode gelap dashboard tetap pilihan tiap pegawai. Panel gelap portal (papan layanan, dasbor beranda, layar TV) tetap gelap di kedua mode. |
| Sumber huruf (Irisan 2) | **Fontsource 5.3.x lewat jsDelivr** (pemilik mengizinkan unduhan 16 berkas, 17 Oktober 2026): delapan huruf Latin variabel (Inter, Plus Jakarta Sans, DM Sans, Source Sans 3, IBM Plex Sans, Nunito Sans; Manrope dan Lexend khusus judul) beserta lisensi OFL-nya, disimpan di `public/assets/fonts/`. |
| Cara menerapkan | Dua stylesheet yang dibuat server (`tema-portal.css`, `tema-dashboard.css`) lewat satu `<link>` tetap di setiap halaman, sehingga halaman portal tetap dilayani byte demi byte dan tidak berkedip; kosong selama tema belum disimpan. |
| Tahapan | Irisan 1 fondasi (warna yang ditulis langsung dijadikan variabel, tanpa perubahan tampilan), Irisan 2 warna/latar/huruf/sudut dengan tab Tampilan, Irisan 3 skala dan pratinjau portal, Irisan 4 opsional (`theme-color`, mode gelap portal). |

## D-058 · 2026-10-17 · Lacak pesan dan pengaduan oleh pengirim

Pemilik menyetujui fitur agar wajib pajak bisa melacak status pertanyaan, masukan, atau pengaduannya dan membaca balasan petugas. D-016 mencatatnya sebagai belum dibuat.

| Hal | Keputusan |
|---|---|
| Akses | **Tautan lacak dan nomor tiket** (pemilik). Setiap pesan punya kode acak 22 karakter (`messages.kode_lacak`), termasuk pesan yang diterima sebelumnya (diisi migrasi) dan pesan yang dicatat petugas dari kanal lain. Setelah mengirim, pengirim mendapat tautan ke halaman `/pesan/{kode}`. Di halaman Kontak, bagian *Lacak pesan* membuka halaman itu dari nomor tiket dan email atau nomor WhatsApp yang dipakai saat mengirim: nomor boleh ditulis dengan atau tanpa spasi, tanda hubung, atau kode negara 62, email tanpa membedakan huruf besar, nomor tiket dengan atau tanpa `PINTU-`. Pesan yang dicatat tanpa kontak hanya bisa dibuka dari tautannya. Semua ketidakcocokan dijawab sama; maks. 5 percobaan per menit dan 30 per jam per IP. |
| Isi halaman lacak | Nomor tiket, jenis, layanan, waktu diterima, status (*Diterima*, *Sedang ditindaklanjuti*, *Selesai*), isi pesan pengirim, dan balasan untuk pelapor beserta waktunya. Tidak menampilkan nama dan kontak pengirim, catatan internal, maupun nama petugas (balasan ditulis "Petugas UPTD"). Halaman `noindex`; respons `no-store` tanpa cookie. |
| Balasan | **Petugas memilih** (pemilik) per tanggapan: *Kirim ke pelapor* (tampil di halaman lacak) atau *Simpan catatan internal*. Tanggapan yang tercatat sebelumnya tetap internal. Seperti D-016, tanggapan tidak bisa diubah setelah dicatat. Panel detail dashboard menampilkan tautan lacak dengan tombol *Salin*, agar petugas bisa mengirimkannya lewat kanal resmi. |
| Status | Tetap tiga status D-016. Membuka pesan *Baru* di dashboard tetap menandainya *Diproses*, jadi pengirim melihat *Sedang ditindaklanjuti* begitu pesannya dibaca petugas. |
| Belum dibuat | Pemberitahuan surel atau WhatsApp kepada pengirim saat ada balasan, dan pengirim menambah keterangan dari halaman lacak. |

Usulan fitur portal lain (17 Oktober 2026), keputusan pemilik:

| Usulan | Keputusan |
|---|---|
| Panduan *Layanan apa yang saya perlukan?* | Disetujui, dibangun berikutnya: bagian teratas halaman Persyaratan Layanan; kalimat situasi warga diatur per layanan di Dashboard › Persyaratan Layanan, layanan baru otomatis ikut. |
| Kotak pencarian di navbar | Disetujui, dibangun berikutnya: hasil langsung di panel bawah navbar sambil mengetik, dikelompokkan per jenis konten; di layar sempit menjadi ikon kaca pembesar; navbar boleh melebar agar menu dan tombolnya muat. |
| Survei Kepuasan Masyarakat online, pola jam ramai dan sepi | Dikerjakan setelah Antrean Online resmi dipakai (keduanya bersumber dari tiket antrean). |
| Pengingat jatuh tempo, sitemap/data terstruktur/pratinjau tautan, lupa kata sandi dan verifikasi dua langkah | Belum dibutuhkan. |

## D-059 · 2026-10-17 · Panduan "Layanan apa yang saya perlukan?"

Usulan fitur yang disetujui pemilik di D-058: panduan bagi warga yang belum tahu layanan mana yang ia perlukan.

| Hal | Keputusan |
|---|---|
| Tempat | **Bagian teratas halaman Persyaratan Layanan** (pemilik), di atas daftar layanan, sebagai komponen React (`panduan-layanan`) yang membaca `GET /api/public/layanan` seperti daftar di bawahnya. |
| Pilihan | **Diatur dari Dashboard** (pemilik): setiap layanan punya *Situasi warga* (`situasi`, maks. 6 kalimat, masing-masing maks. 100 karakter) di Dashboard › Persyaratan Layanan, ikut alur publikasi layanannya. Layanan tanpa situasi ditawarkan dengan namanya, jadi layanan baru otomatis ikut. Layanan berjenis *tambahan* (mis. badan hukum) menjadi pilihan centang *Berlaku juga untuk Anda?* yang menambahkan berkasnya. |
| Isi awal | Kalimat situasi untuk enam layanan awal diisi migrasi (mis. "STNK hilang", "STNK sudah lima tahun dan pelat nomor perlu diganti", "Kendaraan atas nama perusahaan atau badan hukum"); petugas bisa mengubahnya. |
| Hasil | Layanan, loket, ringkasan, ketentuan (cek fisik, non-tunai, dapat diwakilkan, label), daftar berkas yang bisa dicentang (tidak disimpan), catatan, dan tombol *Cetak daftar* (hanya hasil panduan yang tercetak), *Rincian layanan*, dan *Cek biaya pajak*. Keperluan yang tidak ada diarahkan ke formulir Kontak atau meja informasi. |
| Belum ada | Data layanan untuk balik nama di dalam Kota Kupang dan mutasi masuk dari luar daerah; bila persyaratannya dimasukkan sebagai layanan baru di dashboard, panduan otomatis menawarkannya. |

## D-060 · 2026-10-17 · Pencarian di navbar portal

Usulan fitur yang disetujui pemilik di D-058: satu kotak cari untuk seluruh portal.

| Hal | Keputusan |
|---|---|
| Tampilan | **Kotak cari di navbar** layar lebar; navbar boleh melebar untuk memuatnya (pemilik). **Hasil langsung di panel di bawah navbar** sambil mengetik, dikelompokkan (pemilik): Halaman, Layanan, Tanya Jawab, Berita & Pengumuman, Regulasi & Unduhan, Aplikasi & Situs, paling banyak empat per kelompok. Di layar sampai 1000 px, atau bila navbar tidak muat (mis. skala tampilan 120% atau huruf tema yang lebar), kotak menjadi ikon kaca pembesar yang membuka panel yang sama dengan kotaknya sendiri. Panel mengikuti warna dan efek glass navbar seperti menunya. |
| Cara mencari | Di peramban, tanpa endpoint baru: saat pencarian pertama kali dipakai, isi dimuat dari API publik yang sudah ada (layanan dengan situasi, label, berkas, dan catatannya; tanya jawab; berita; dokumen; aplikasi), sedangkan halaman diambil dari menu navbar ditambah panduan layanan, lacak pesan, dan formulir pesan. **Kata kunci tidak dikirim ke server** dan tidak tercatat; aturan D-004 (API publik tanpa parameter kueri) tetap. Semua kata harus cocok, tanpa membedakan huruf besar dan tanda diakritik; kata di judul diutamakan. |
| Teknis | `initCari()` di `public/assets/js/main.js`, bukan komponen React, karena navbar ada di setiap halaman dan sebagian besar halaman tidak memuat React. |
| Keyboard | Kotak cari berperan *combobox* dengan daftar hasil: panah atas/bawah memilih, Enter membuka, Escape mengosongkan lalu menutup; jumlah hasil diumumkan lewat status. |
| Belum dibuat | Isi berita lengkap (yang dicari hanya judul dan ringkasan), lokasi jadwal Samsat Keliling, dan halaman hasil tersendiri. |

## D-061 · 2026-10-17 · Balik nama dan mutasi masuk sebagai draf layanan

Pemilik ingin panduan *Layanan apa yang saya perlukan?* (D-059) juga menawarkan balik nama di dalam Kota Kupang dan mutasi masuk dari luar daerah, yang belum ada di data Persyaratan Layanan.

| Hal | Keputusan |
|---|---|
| Cara menambah | **Sebagai draf yang diperiksa petugas** (pemilik). Migrasi memasukkan *Balik nama di dalam Kota Kupang* (`balik-nama`) dan *Mutasi masuk dari luar daerah* (`mutasi-masuk`) berstatus Draf di urutan terakhir: Loket 3, wajib cek fisik, tanpa non-tunai dan diwakilkan seperti layanan mutasi yang ada, dengan kalimat situasi untuk panduan. Persyaratannya disusun dari pola layanan mutasi dan belum dicocokkan dengan papan persyaratan loket; petugas memeriksa, mengubah bila perlu, lalu menerbitkannya lewat alur biasa (D-022). Setelah terbit, keduanya tampil di panduan dan daftar layanan. Slug yang sudah dipakai dilewati, dan membatalkan migrasi hanya menghapus yang masih draf. |
| Rancangan persyaratan | Balik nama: fotokopi KTP pemilik baru (alamat di Kota Kupang) dan pemilik lama, fotokopi STNK dan BPKB (lampirkan yang asli), kuitansi pembelian bermeterai Rp10.000, kendaraan untuk cek fisik, map; catatan tentang hibah atau warisan. Mutasi masuk: berkas mutasi tersegel dari Samsat daerah asal, fotokopi KTP pemilik (alamat di Kota Kupang), fotokopi STNK dan BPKB, kuitansi bermeterai bila ganti pemilik, kendaraan untuk cek fisik, map. |
| Halaman Layanan | Catatan kaki "Layanan lain (mis. balik nama dalam daerah) dapat ditanyakan di meja informasi." menjadi "Layanan lain dapat ditanyakan di meja informasi." |

## D-062 · 2026-10-17 · Balik nama dan mutasi masuk diterbitkan

Pemilik meminta kedua draf D-061 diterbitkan.

| Hal | Keputusan |
|---|---|
| Penerbitan | Migrasi menerbitkan *Balik nama di dalam Kota Kupang* dan *Mutasi masuk dari luar daerah* bila masih draf (pemilik), dengan langkah "menerbitkan atas keputusan pemilik" di riwayat alurnya; layanan yang sudah dipindahkan petugas ke tahap lain dibiarkan. Keduanya tampil di halaman Layanan, panduan, dan pencarian, di urutan terakhir daftar (urutannya bisa diubah Administrator). |
| Persyaratan | Masih rancangan D-061 yang belum dicocokkan dengan papan persyaratan loket; petugas bisa mengubahnya dari Dashboard › Persyaratan Layanan. Halaman Layanan menulis tanggal terbit terakhir sebagai "diverifikasi petugas", jadi pencocokan itu tetap perlu dilakukan. |
| Pembatalan | Membatalkan migrasi mengembalikan ke draf hanya layanan yang langkah terakhirnya masih penerbitan oleh migrasi ini. |
| Diubah | [D-102](#d-102--2027-01-01--contoh-kuitansi-jual-beli-template-surat-dan-balik-nama-dari-papan-persyaratan): Balik nama dicocokkan dengan papan persyaratan loket (dapat diwakilkan dengan surat kuasa), dan *Balik nama dari perusahaan ke pribadi* ditambahkan. |

## D-063 · 2026-10-17 · Peta Google di halaman Kontak

Pemilik ingin peta ilustrasi di halaman Kontak & Pengaduan diganti peta asli Google Maps di titik -10.172878287411304, 123.60848636621598.

| Hal | Keputusan |
|---|---|
| Pemuatan | **Langsung saat terlihat** (pemilik): `main.js` memasang peta sematan Google Maps (`https://www.google.com/maps?q=lintang,bujur&z=17&hl=id&output=embed`, tanpa kunci API) dengan `loading="lazy"`, jadi peta dimuat saat bagiannya mendekati layar. Saat itu peramban pengunjung terhubung ke Google; Kebijakan Privasi sebaiknya menyebutnya. Peta ilustrasi tetap tampil bila titik peta kosong, bila kontak gagal dimuat, atau tanpa JavaScript. |
| Titik peta | **Diatur di Dashboard › Kontak & Kanal** (pemilik): isian *Titik peta* (lintang, bujur dalam derajat desimal seperti yang disalin dari Google Maps), diisi awal dengan titik di atas. Dokumen kontak yang disimpan sebelumnya dibaca dengan titik itu; isian yang dikosongkan mematikan peta Google; dashboard lama yang tidak mengirim isian ini tidak mengubahnya. Server menolak titik di luar lintang ±90 atau bujur ±180 dan menyeragamkan penulisannya (`lintang, bujur`). |
| Tombol dan keterangan | *Buka di Google Maps* tetap memakai *Tautan Google Maps*; bila kosong, tombol membuka titik peta. Saat peta Google tampil, tombol pindah ke kanan atas agar kontrol dan atribusi Google di bawah tidak tertutup, penanda ilustrasi disembunyikan, dan keterangannya menjadi "Peta dari Google Maps. Gunakan tautan untuk petunjuk arah." |

## D-064 · 2026-10-18 · Buku kerja Data Potensi .xlsx untuk Pemetaan PKB

Pemilik memberikan berkas Data Potensi yang lebih lengkap dan lebih baru, *Data Potensi seluruh UPT.xlsx* (ditarik dari sistem BPAD 17 Oktober 2026, tanggal penetapan 18/10/2026), dan memintanya dipakai sebagai data impor Pemetaan PKB. Berkas asli tidak masuk repo (`docs/Data Penerimaan/` diabaikan git).

| Hal | Keputusan |
|---|---|
| Berkas | Buku kerja .xlsx sungguhan (±100 MB; satu lembar berisi ±1 GB XML setelah dibuka) dengan 320.264 kendaraan dan 51 kolom, semuanya UPT asal Kota Kupang. Berkas ini dibaca di peramban seperti D-052, tanpa pustaka tambahan. `lib/berkas-potensi.ts` membuka arsip ZIP, termasuk ZIP64, dengan `DecompressionStream` bawaan peramban. Baris lembar pertama dibaca sedikit demi sedikit, baik teks sebaris maupun teks bersama (sharedStrings) bila berkas disimpan ulang dari Excel. Tabel HTML .xls lama tetap diterima. Memeriksa berkas setahun butuh ±30 detik, dan mengimpornya beberapa menit. |
| Susunan kolom | Kolom dicocokkan **menurut judul**, bukan letak. STS KENDARAAN dibaca sebagai STS KENDARAAN DTD (hasil kunjungan). KET GIAT DTD dan PETUGAS DTD tidak ada di buku kerja, jadi disimpan kosong. Server menerima 53 kolom: 43 kolom .xls, lalu 10 kolom buku kerja. |
| Kolom baru | **Disimpan, tetapi tampilan tetap memakai kolom biasa** (pemilik). Kesepuluh kolom (KODE UPT, KODE KEC, TARIF, TOTAL, POKOK PAJAK NOR, DENDA BERJALAN NOR, POKOK TUNGGAK NOR, DENDA TUNGGAK NOR, TOTAL NOR, dan DITARIK PADA dalam UTC) disimpan di `potential_vehicles`. Peta, ringkasan, tagihan, dan portal tetap dihitung dari pokok dan denda biasa, dan kolom baru belum ditampilkan di dashboard. Pada berkas ini TOTAL berjumlah Rp234.230.058.774 dan TOTAL NOR Rp262.442.408.893. Arti "NOR" belum dipastikan; tampaknya angka sebelum keringanan. |
| Warna plat | **Semua plat** (pemilik): 312.339 putih, 5.937 merah, dan 1.988 kuning, semuanya dihitung. Data D-052 sebelumnya hanya plat putih. |
| Hasil kunjungan | Buku kerja menulis catatan petugas sesudah " : " ("SIAP BAYAR : …"), bukan "\|". Ringkasan kini memotong pada keduanya dan menyeragamkan huruf besar-kecil ("Rusak Berat" dihitung sebagai "RUSAK BERAT"). Pada berkas ini 17.727 kendaraan punya hasil kunjungan. |
| Hasil pemeriksaan berkas | Semua teks KEPATUHAN dikenali: 143.424 taat, 34.932 terlambat, 141.635 menunggak, dan 273 jatuh tempo. Tagihan kendaraan yang belum taat berjumlah Rp169.771.833.828. |
| Impor | Impor baru menggantikan data penetapan 16/10/2026 (28.725 kendaraan) dan mulai tersembunyi dari portal. Administrator menyalakan lagi *Tampil di portal* setelah memeriksanya. |

## D-065 · 2026-10-18 · Database produksi dan pemindahan data ke Laravel Cloud

Pemilik meminta persiapan deploy ke Laravel Cloud beserta seluruh data database lokal, dan sebelumnya bertanya apakah PINTU sebaiknya memakai Cloudflare D1 (SQLite) agar lebih hemat.

| Hal | Keputusan |
|---|---|
| Database | **Tetap MySQL** (Laravel MySQL di Laravel Cloud), bukan Cloudflare D1 (pemilik, setelah ditimbang). Dari luar Cloudflare Workers, D1 hanya bisa dipakai lewat REST API Cloudflare: setiap kueri menjadi satu permintaan HTTPS, dengan batas 1.200 permintaan per 5 menit per akun. D1 juga auto-commit tanpa transaksi interaktif atau kunci baris, padahal PINTU memakai `DB::transaction` di 45 berkas dan `lockForUpdate` di 8 tempat (antara lain nomor antrean dan impor bertahap). Satu kueri D1 paling banyak 100 parameter, sedangkan impor Pemetaan PKB menyisipkan 200 baris × ±60 kolom sekaligus. Laravel juga tidak punya driver resmi untuk D1. Penghematannya hanya beberapa dolar per bulan, karena Laravel MySQL *Flex* bisa *scale-to-zero* dan data PINTU kurang dari 1 GB. |
| Region | **Singapura** (`ap-southeast-1`) untuk aplikasi, database, dan bucket (pemilik). Laravel Cloud tidak punya region Indonesia. Konfirmasi lokasi data ke unit hukum atau Diskominfo tetap ada di checklist go-live (PP 71/2019 dan UU 27/2022 tentang Pelindungan Data Pribadi), dan kini menyangkut KTP dan telepon 320.264 wajib pajak. |
| Data | **Seluruh isi database lokal dibawa apa adanya** (pemilik). Isinya ±300 MB dalam 41 tabel, termasuk 320.264 kendaraan Pemetaan PKB dan 7.638 transaksi penerimaan, ditambah 15 berkas unggahan publik (11 MB). Sisa pemeriksaan (log aktivitas, riwayat tema, satu pesan, FAQ, kegiatan lapangan) ikut dan bisa dihapus dari dashboard. Hanya sesi, cache, dan token atur ulang yang dikosongkan. |
| APP_KEY | **Produksi memakai APP_KEY lokal** (pemilik), karena KTP dan telepon Pemetaan PKB terenkripsi dengan kunci itu dan sidik transaksi STS (D-047) memakainya. Risiko yang diterima pemilik: siapa pun yang memegang `.env` laptop dapat memalsukan tautan aktivasi dan cookie produksi serta membuka data terenkripsi produksi. Karena itu `.env` lokal diperlakukan sebagai rahasia produksi. Kunci ini tidak boleh diganti setelah impor. |
| Akun | Satu-satunya akun adalah admin lokal dari `LocalAccountSeeder`, yang kata sandinya ada di repository. Di berkas ekspor, akun itu **menjadi akun Administrator pemilik** (NIP dan nama pemilik) dengan kata sandi acak dan status menunggu aktivasi. Di produksi, pemilik membuat kata sandinya lewat `pintu:activation-link`. Semua log, impor, dan unggahan tetap tercatat atas akun itu. Data pegawai lain, termasuk Kepala UPTD, Kepala Seksi, dan Kepala Subbagian Tata Usaha, nanti diambil dari API SIKAP (Sistem Informasi Kepegawaian dan Arsip Pegawai), yang sedang di-deploy ke Cloudflare Worker. |
| Alat pemindahan | `pintu:export-production` (lokal): mysqldump satu snapshot tanpa GTID dan tablespace. Kredensialnya lewat berkas opsi sementara, berkasnya wajib di luar folder proyek, dan dump ditutup pernyataan akun dan pengosongan di atas. `pintu:copy-uploads` (lokal): menyalin berkas unggahan ke bucket dengan path yang sama; kunci bucket diketik di prompt, dan berkas yang sudah ada dilewati. `pintu:rewrite-upload-urls` (produksi): konten menyimpan alamat lengkap unggahan, dan `Upload::fromUrl` hanya menerima alamat unggahan saat ini. Karena itu alamat lama (`http://portal-uptdkotakupang.test/storage/…` dan rute berkas privat) diganti dengan alamat sekarang, juga di JSON yang menulis garis miring sebagai `\/`. Pada data 18 Oktober 2026 ada 10 baris. Langkah lengkapnya ada di [README › Deploy ke Laravel Cloud](../README.md#deploy-ke-laravel-cloud). |
| Pelaksanaan (2026-10-18) | Atas permintaan pemilik, deploy dijalankan bersama agen lewat dasbor Laravel Cloud. Default branch GitHub dijadikan `laravel-development`, karena wizard membaca `main` (situs statis) dan mengenali aplikasinya sebagai HTML (pemilik). Aplikasi bernama **`pintu`** (pemilik), environment `laravel-development`, compute Flex 512 MiB yang bisa *scale to zero*. Database cluster `pintu` memakai MySQL 8.4 **Flex 512 MiB**, storage 5 GiB, tidur setelah 5 menit, backup harian 7 hari (pemilik), dengan database `production`. Bucket `pintu_privat` (disk `private`, bawaan) dan `pintu_publik` (disk `public`) berlokasi Asia-Pacific (pemilik). PHP 8.4, Node 24, dan build ditambah `php artisan optimize`. **Push to deploy dimatikan** sampai go-live (pemilik), dan *Scheduler* belum dinyalakan (pemilik). Variabel rahasia (`APP_KEY` lokal, token NJKB) diisi pemilik sendiri. Impor, salin unggahan, dan aktivasi juga dijalankan pemilik. Deployment #1 (`c0d4eb8`) selesai dalam 2 menit 39 detik dengan "Nothing to migrate". Penggantian alamat unggahan mengubah 10 baris, dan berkas ekspor lalu dihapus. Hasilnya tayang di https://pintu-laravel-development-5lifmp.laravel.cloud; domain `pintu.uptdpenda-kupang.web.id` masih Cloudflare Pages. |

## D-066 · 2026-10-18 · Domain utama uptdpenda-kupang.web.id

Pemilik meminta PINTU memakai domain utama `uptdpenda-kupang.web.id`, tanpa subdomain, karena PINTU adalah portal resmi dan utama UPTD. Rencana lama memakai `pintu.uptdpenda-kupang.web.id`.

| Hal | Keputusan |
|---|---|
| Domain | **`https://uptdpenda-kupang.web.id`** (pemilik) adalah domain utama environment Laravel Cloud. Laravel Cloud menyuntikkannya sebagai `APP_URL`, dan lingkungan sudah di-deploy ulang (deployment #2). Sebelumnya apex tidak punya record web. Record MX, SPF, dan DKIM di apex untuk Cloudflare Email Routing tetap ada, karena Cloudflare mengizinkan CNAME di apex lewat *CNAME flattening*. |
| www | **`www` dialihkan ke domain utama** (pemilik) dengan pengaturan *Redirect from www* di Laravel Cloud (301). Jalur ikut terbawa, dan `http://` diarahkan ke `https://`. |
| DNS | Di Cloudflare (zona `uptdpenda-kupang.web.id`, akun pemilik), semua record **DNS only**, karena Laravel Cloud punya edge sendiri dan pra-verifikasi hanya berlaku untuk host yang tidak diproksi. Record yang dipasang: CNAME `@` dan `www` ke `to.laravel.cloud`; TXT `_cf-custom-hostname` dan `_cf-custom-hostname.www` (verifikasi kepemilikan); CNAME `_acme-challenge` dan `_acme-challenge.www` ke `*.f3d4b240ffe5f1c3.dcv.cloudflare.com` (validasi SSL, harus tetap DNS only). Jalur *uninterrupted*: kepemilikan dan SSL diverifikasi sebelum lalu lintas dialihkan, tanpa wildcard. Record lain di zona (`api`, `potensi`, `tilang`, `kalkulator`, `sikap`, `sipas`) tidak disentuh. |
| Subdomain lama | **`pintu.uptdpenda-kupang.web.id` dialihkan permanen ke domain utama** (pemilik) lewat Cloudflare Redirect Rule "PINTU lama ke domain utama": pola `*pintu.uptdpenda-kupang.web.id/*` ke `https://uptdpenda-kupang.web.id/${2}`, 301, *query string* dipertahankan, untuk http maupun https. Tautan lama `*.html` lalu diarahkan aplikasi ke alamat barunya. Record `pintu` tetap CNAME proxied ke proyek Pages `pintu`, supaya aturan itu berlaku. *Automatic deployments* proyek Pages `pintu` dimatikan dan preview tetap *None*, jadi merge ke `main` tidak membangun ulang situs statis; situs lama masih ada di `pintu-4gi.pages.dev`. |
| Mesin pencari | Header `noindex` Laravel Cloud hanya berlaku di domain `*.laravel.cloud`, jadi domain utama diindeks mesin pencari. |

## D-067 · 2026-10-18 · main sebagai branch produksi dan alur rilis

Pemilik meminta `laravel-development` di-merge ke `main` sebagai langkah terakhir go-live.

| Hal | Keputusan |
|---|---|
| Merge | `main` dimajukan langsung (*fast-forward*) dari `1726f7c` (situs statis lama) ke `d574d9c`, 122 commit, tanpa merge commit dan tanpa *force push*. Riwayat situs statis tetap utuh sebagai leluhurnya. `main` lokal disamakan tanpa berpindah dari `laravel-development`. |
| Branch produksi | Default branch GitHub kembali ke **`main`**. Environment Laravel Cloud `laravel-development` (aplikasi `pintu`) kini men-deploy branch **`main`** dengan **Push to deploy menyala**, jadi setiap push ke `main` langsung tayang di https://uptdpenda-kupang.web.id. Deployment #3 (`d574d9c`) adalah deploy pertama dari `main`. Proyek Cloudflare Pages situs lama tetap *Automatic deployments paused*, jadi push ke `main` tidak lagi membangun situs statis. |
| Alur kerja | **Tetap bekerja di `laravel-development`** (pemilik). "Commit dan Push" mengirim ke `laravel-development` dan belum tayang. Produksi baru berubah saat pemilik meminta rilis: agen memajukan `main` ke `laravel-development` (*fast-forward*), lalu Laravel Cloud men-deploy otomatis. Bila `main` tidak bisa dimajukan langsung, agen berhenti dan bertanya. |

## D-068 · 2026-10-19 · Realisasi Target Penerimaan (Form I)

Pemilik ingin Laporan Penerimaan juga menyajikan realisasi target penerimaan pajak seperti formulir *Realisasi Penerimaan Pajak dan Penerimaan Lain-lain yang Sah* (Form I, gabungan): target tahunan setiap jenis penerimaan, realisasi gabungan semua loket s/d bulan lalu, bulan ini, dan s/d bulan ini, serta persentasenya. Target bersifat tetap tetapi bisa diubah; realisasi diambil dari Laporan Penerimaan yang sudah ada, termasuk loket lain yang berkas STS-nya diimpor kemudian.

| Hal | Keputusan |
|---|---|
| Halaman | Sub-halaman **Realisasi Target** (`#/penerimaan/realisasi`) di menu Laporan Penerimaan, dengan navigasi *Laporan · Realisasi Target* di atas kedua halaman; modul `penerimaan`. Hanya dashboard; portal tidak berubah. |
| Susunan | Mengikuti Form I: 1 PKB dan PKB Tunggakan (satu target, baris JUMLAH PKB), 2 BBNKB, JUMLAH PAJAK; 3 Pendapatan Denda PKB dan Denda PKB Tunggakan (satu target, baris JUMLAH DENDA PKB), 4 Pendapatan Denda BBNKB, Jumlah Pendapatan Denda Pajak; TOTAL. Kolom: target, s/d bulan lalu, bulan ini, s/d bulan ini, dan PCT (s/d bulan ini dibagi target). Angkanya dari kolom STS `pkb`, `tunggakan`, `bbn`, `denda_pkb`, `denda_tunggakan`, dan `denda_bbn`; opsen kabupaten/kota tidak termasuk. |
| Realisasi | Gabungan **semua loket** dari semua impor STS (tidak bergantung pada sakelar Portal), menurut tanggal validasi. S/d bulan lalu dihitung sejak Januari tahun yang sama. |
| Saldo awal | **Diisi manual** (keputusan pemilik), karena data STS baru ada mulai September 2026 dan hanya dari Loket SAMSAT: realisasi Januari sampai bulan tertentu per jenis penerimaan, dari laporan sebelumnya. Transaksi STS pada bulan-bulan itu tidak dihitung, sehingga tidak ada hitungan ganda, dan bulan-bulan itu tidak punya Form I sendiri. |
| Target | **Satu target per tahun** (keputusan pemilik), bisa diubah kapan saja; laporan bulan mana pun memakai target terakhir yang disimpan. Perubahan target atau saldo awal tercatat di log aktivitas ("memperbarui Target penerimaan 2026"). |
| Hak ubah | **Semua pegawai modul Laporan Penerimaan** (keputusan pemilik), bukan Administrator saja, mengisi target dan saldo awal. |
| Unduhan | **Excel dan cetak** (keputusan pemilik). Berkas .xlsx bertata letak Form I (judul, sel nomor dan target yang digabung, garis tipis, format rupiah dan persen, A4 mendatar) dibuat server dengan ZipArchive tanpa paket baru. Tombol Cetak mencetak tabel yang sama di layar dengan judul resmi, A4 mendatar, dan bisa disimpan sebagai PDF. |
| Kota Kupang | Form I.I (realisasi kendaraan ber-UPT asal Kota Kupang) ditambahkan di [D-101](#d-101--2026-11-23--realisasi-penerimaan-kota-kupang-form-ii), dengan target yang sama dan saldo awalnya sendiri. |

## D-069 · 2026-10-19 · Commit dan Push langsung tayang

Pemilik ingin setiap commit dan push langsung di-deploy (pemilik menyebutnya Cloudflare). PINTU berjalan di Laravel Cloud; Cloudflare hanya mengurus DNS dan pengalihan (D-066), dan proyek Cloudflare Pages `pintu` masih berisi situs statis lama, jadi deploy otomatisnya tidak dinyalakan lagi. Keputusan ini mengganti aturan "rilis hanya atas permintaan pemilik" di [D-067](#d-067--2026-10-18--main-sebagai-branch-produksi-dan-alur-rilis).

| Hal | Keputusan |
|---|---|
| Alur | **"Commit dan Push" juga memajukan `main`** (keputusan pemilik): agen commit di `laravel-development` dan mendorongnya, lalu memajukan `main` ke commit yang sama (`git push origin laravel-development:main`, *fast-forward*) dan menyamakan `main` lokal. Laravel Cloud (*Push to deploy* untuk `main`) langsung men-deploy, termasuk `php artisan migrate --force`. Bila `main` tidak bisa dimajukan langsung, agen berhenti dan bertanya. |
| Yang tidak berubah | Branch kerja tetap `laravel-development`; pengaturan Laravel Cloud (branch `main`, *Push to deploy* menyala), default branch GitHub (`main`), dan Cloudflare (DNS, Redirect Rule `pintu.`, Pages `pintu` tetap *Automatic deployments paused*). |
| Risiko yang diterima | Setiap commit tayang di https://uptdpenda-kupang.web.id tanpa jeda pemeriksaan, dan migrasi database berjalan saat deploy. Karena itu tes, typecheck, dan build harus lulus di lokal sebelum "Commit dan Push", dan perubahan skema diuji dulu pada database dev. |
| Rilis pertama | Atas permintaan pemilik, `main` dimajukan dari `d574d9c` ke `f5874e4` (Realisasi Target D-068 dan dua commit dokumen). Deploy dari `f5874e4` aktif sekitar dua menit setelah push (2026-10-19): rute `/api/penerimaan/realisasi` dan `PUT /api/penerimaan/target/{tahun}` menjawab 401 untuk tamu (sebelumnya 404), beranda, `/penerimaan`, dan `/api/health` 200. |

## D-070 · 2026-10-19 · Form I sampai tanggal tertentu

Contoh Form I pemilik ternyata dibuat per 7 Oktober: transaksi STS semua loket 1–7 Oktober sama persis per rupiah dengan kolom bulan ininya. Pemilik meminta Form I bisa dibuat sampai tanggal tertentu, melengkapi [D-068](#d-068--2026-10-19--realisasi-target-penerimaan-form-i).

| Hal | Keputusan |
|---|---|
| Tanggal batas | Isian **Sampai tanggal** di kartu pemilih bulan, di dalam bulan yang dipilih. Kolom *bulan ini* dihitung dari tanggal 1 sampai tanggal itu (termasuk), *s/d bulan ini* ikut menyesuaikan, dan *s/d bulan lalu* tidak berubah. Kosong berarti sebulan penuh, seperti sebelumnya; tanggal batas dikosongkan lagi saat bulan diganti. Berlaku untuk tampilan, Excel, dan cetak. |
| Judul | **Satu baris tambahan** (keputusan pemilik): di bawah "TAHUN 2026" tertulis "KEADAAN S/D 7 OKTOBER 2026", hanya bila tanggalnya dibatasi, agar lembar cetak tidak tertukar dengan Form I sebulan penuh. Berkas Excel diberi nama `realisasi-penerimaan-2026-10-sd-07.xlsx`. |

## D-071 · 2026-10-21 · Nomoratur SKPD dari berkas STS

Pemilik ingin Administrator dan petugas melihat penggunaan nomoratur SKPD harian dan bulanan serta totalnya per loket, dari kolom NOMORATOR berkas STS harian/bulanan. Keputusan ini mengubah [D-047](#d-047--2026-10-15--laporan-penerimaan-dari-berkas-sts-per-loket), yang tidak menyimpan nomorator.

| Hal | Keputusan |
|---|---|
| Data | Kolom NOMORATOR disimpan sebagai `nomoratur` di `revenue_transactions`. Nomoratur selalu 7 digit (pemilik); bila berkas memuat kurang dari 7 digit karena Excel membuang nol di depannya, nolnya dikembalikan (`12345` menjadi `0012345`). Isi lebih dari 7 digit atau bukan angka menggagalkan berkas dengan nomor barisnya. Transaksi tanpa SKPD (Mutasi keluar, Tambahan pajak) disimpan `-`, dan transaksi dari impor sebelum fitur ini `null` (belum tercatat). Nomor polisi, nama, dan alamat tetap tidak disimpan (sejak [D-079](#d-079--2026-10-24--rincian-penerimaan-per-transaksi) disimpan terenkripsi untuk 7 hari terakhir), dan nomoratur tidak tampil di portal. |
| Data lama | **Impor ulang melengkapi** (keputusan pemilik): mengimpor ulang berkas STS yang sama mengisi nomoratur transaksi yang sudah ada (dikenali dari sidiknya) tanpa menghitung penerimaannya dua kali dan tanpa menimpa nomoratur yang sudah tercatat. Pratinjau menyebut berapa transaksi yang dilengkapi; berkas yang hanya melengkapi tidak menambah impor. Tercatat di log aktivitas ("melengkapi nomoratur STS Loket SAMSAT … · n transaksi"). |
| Halaman | **Sub-halaman Nomoratur** (keputusan pemilik) `#/penerimaan/nomoratur`, di samping Laporan dan Realisasi Target: periode harian atau bulanan (maks. 31 hari di API), semua loket atau satu loket. |
| Tampilan | **Rentang, terlewat, dan ganda** (keputusan pemilik): lembar SKPD terpakai (nomor berbeda), transaksi tanpa nomoratur, nomor terlewat, dan nomor ganda, ditambah tabel per loket. *Harian*: setiap rentang nomor berurutan per loket dengan jumlah lembarnya, lalu nomor terlewat dan nomor ganda. *Bulanan*: per loket satu baris per hari (rentang diringkas; tanggal membuka laporan harian) dan jumlah sebulan. Nomor terlewat hanya dihitung di antara dua rentang yang berjarak paling banyak 50 nomor; lompatan lebih jauh dianggap tumpukan blanko lain. Nomor ganda adalah nomoratur pada lebih dari satu transaksi dalam periode, di loket yang dipilih, dengan loket, tanggal, dan jenis daftar setiap pemakaiannya. |
| Unduhan | **CSV** (keputusan pemilik): satu baris per rentang terpakai, nomor terlewat, dan nomor ganda per loket per tanggal. Nomor ditulis `="0012345"` agar Excel tidak membuang nol di depannya. |

## D-072 · 2026-10-21 · Gulir halus Lenis di portal publik

Pemilik ingin portal publik digulir dengan rasa yang sama seperti portfolio-nya (portfolio.elwinlabs.dev).

| Hal | Keputusan |
|---|---|
| Pustaka | **Lenis 1.3.27** dengan `duration: 1.2`, `smoothWheel: true`, putaran `requestAnimationFrame`, dan `lenis.css`, sama dengan portfolio pemilik (pemilik). Build siap pakai (`lenis.min.js`, source map-nya, `lenis.css`, dan lisensi MIT) disalin byte demi byte dari paket npm ke `public/assets/vendor/lenis-1.3.27/` dan dilayani sendiri, tanpa CDN dan tanpa Vite (pemilik); tidak ditambahkan ke `package.json`. Versi ada di nama folder, karena aset portal tidak berversi: pembaruan Lenis memakai folder dan alamat baru. |
| Cakupan | Hanya halaman portal berheader bersama: 19 halaman di `resources/views/portal` dan halaman 404 (pemilik). Dashboard, Absensi, layar antrean, Login, dan halaman pengalih `dashboard-pegawai` tidak memuatnya. `lenis.css` dimuat tepat sebelum `tema-portal.css` (tema tetap stylesheet terakhir), `lenis.min.js` tepat sebelum `main.js`. |
| Gerak | Roda mouse dan touchpad halus; sentuhan di ponsel tetap native (pemilik). Lenis tidak dijalankan bila pengunjung memilih gerak dikurangi, dan tanpa JavaScript gulir peramban tetap seperti sebelumnya (pemilik). `scroll-behavior: smooth` pada `html` dimatikan hanya selama kelas `lenis` terpasang. |
| Tautan dan gulir | Tautan `#bagian` di halaman yang sama digulir Lenis dan tetap mengubah alamat (pemilik); tautan yang diaktifkan lewat keyboard dibiarkan native agar fokus ikut pindah (mis. *Lewati ke konten utama*). Posisi tujuan memperhitungkan header lengket lewat `scroll-padding-top` (96 px) dan `scroll-margin-top`, yang sudah dihitung `lenis.scrollTo` sendiri; karena itu tidak ada `offset: -96` tambahan, yang akan menggeser tujuan dua kali. Hash saat halaman dibuka melompat langsung seperti peramban, karena isi yang tampil kemudian di atas bagian itu (mis. panduan layanan) membuat animasi berhenti di posisi lama. Gulir lain (galeri, cek pajak, panduan layanan) lewat `window.pintuScrollTo` dengan cadangan native (pemilik); `scrollIntoView` di daftar hasil pencarian tetap native. |
| Area bergulir sendiri | Dialog, menu ponsel, panel cari, dan tabel rincian Laporan Penerimaan selalu digulir native (opsi `prevent`); tabel lebar dan deretan pilihan yang digeser lewat `allowNestedScroll` selama masih bisa digulir ke arah itu (pemilik: area bergulir sendiri tidak ikut Lenis). Selama dialog modal atau menu ponsel terbuka, `lenis.stop()` menahan halaman di belakangnya dan `lenis.start()` melanjutkannya saat ditutup (pemilik); tempat scrollbar dipertahankan (`overflow: hidden` + `scrollbar-gutter: stable` menggantikan `overflow: clip` dari `lenis.css`) agar halaman tidak bergeser. |

## D-073 · 2026-10-21 · Motif latar portal

Pemilik ingin latar polos portal publik bisa diganti dari *Pengaturan › Tampilan* agar tampilannya tidak monoton, dimulai dengan motif titik dari komponen DotPattern 21st.dev.

| Hal | Keputusan |
|---|---|
| Pengaturan | Pilihan baru **Motif latar** di bagian Portal tab Tampilan, disimpan sebagai `portal.motif` di dokumen tema (D-057): `polos` (bawaan, seperti sekarang) atau `titik`. Hanya Administrator yang menyimpan, ikut riwayat, pratinjau, tautan pratinjau di portal, dan *Kembalikan tampilan bawaan PINTU*; tema siap pakai tidak mengubahnya. Dokumen lama dibaca `polos`. |
| Pilihan | **Motif bawaan saja** (pemilik): Polos dan Titik; motif lain ditambahkan sebagai pilihan baru saat dibutuhkan, tanpa unggahan gambar sendiri. |
| Titik | **Satu gaya tetap** seperti contoh 21st.dev (pemilik): satu titik berjari-jari 1 px tiap petak 16 px, abu neutral-400 80% di mode terang dan neutral-600 80% di mode gelap (keduanya ±1,9:1 terhadap latar, samar agar teks tetap terbaca). |
| Sebaran | **Merata dan ikut bergulir** (pemilik): seluruh latar halaman, di belakang kartu dan teks; kartu, panel gelap, dan kotak abu tetap dengan warnanya. |
| Halaman | **Semua halaman berheader** (pemilik): beranda, halaman informasi dan layanan, halaman lacak, dan 404 (`body:has(.nav-wrap)`); Login Pegawai, Aktivasi, dan layar TV antrean tetap polos. |
| Cara | Portal bukan aplikasi React, jadi motifnya CSS dari `/tema-portal.css` (gambar SVG kecil sebagai `background-image` `body`), dibuat server dari daftar tertutup tanpa teks bebas. Komponen DotPattern 21st.dev dipasang di dashboard (`components/ui/dot-pattern.tsx`, versi bertipe) untuk contoh pilihan dan contoh portal, dengan petak dan warna yang sama. |

## D-074 · 2026-10-21 · Kejelasan motif latar portal

Setelah memilih motif Titik di produksi, pemilik menilai titiknya terlalu jelas sehingga di bagian yang banyak teks titik seperti menyatu dengan huruf dan mengganggu baca. Keputusan ini mengubah [D-073](#d-073--2026-10-21--motif-latar-portal), yang menetapkan satu gaya titik tetap.

| Hal | Keputusan |
|---|---|
| Pengaturan | **Penggeser 10–100%** (pemilik) bernama *Kejelasan titik* di bawah pilihan *Motif latar*, langkah 10%, tampil selama motifnya bukan Polos; contoh pilihan dan contoh portal di dashboard langsung mengikuti. Disimpan sebagai `portal.kejelasanMotif` (bilangan bulat kelipatan 10). |
| Skala | 100% = titik seperti D-073 (kepekatan 0,8, kontras ±1,9 : 1); makin kecil makin samar: kepekatan = 0,8 × persen, warna dan ukuran titik tetap. |
| Nilai awal | **40%** (pemilik): kepekatan 0,32, kontras ±1,3 : 1. Tema yang disimpan sebelum pengaturan ini, termasuk tema produksi yang sudah memakai Titik, langsung dibaca 40% begitu tayang; *Kembalikan tampilan bawaan PINTU* juga kembali ke 40%. |

## D-075 · 2026-10-22 · Pegawai dari SIKAP di Tambah akun

SIKAP (Sistem Informasi Kepegawaian UPTD) menayangkan API integrasi baca-saja v1 pada 2026-10-22. Administrator PINTU kini bisa memilih pegawai dari SIKAP saat menambah akun, sehingga NIP dan nama sama dengan data kepegawaian. Rencana dan keputusan dasarnya ada di `docs/RENCANA-API-INTEGRASI.md` §9 repository SIKAP, dan kontraknya di `docs/API-INTEGRASI.md` repository yang sama. Keputusan ini menindaklanjuti rencana di [D-065](#d-065--2026-10-18--database-produksi-dan-pemindahan-data-ke-laravel-cloud).

| Hal | Keputusan |
|---|---|
| Sambungan | PINTU memanggil SIKAP dari server dengan **kunci API miliknya sendiri** (`SIKAP_API_BASE_URL`, `SIKAP_API_KEY`, `SIKAP_API_TIMEOUT_SECONDS`). Kunci "PINTU (produksi)" dibuat pemilik di SIKAP dan dipasang pemilik sebagai env di Laravel Cloud; kunci tidak pernah sampai ke peramban, repository, atau log. Peramban Administrator memanggil proxy PINTU `GET /api/akun/pegawai-sikap` dan `/{nip}`, yang khusus Administrator. Klien mengikuti pola NJKB (D-041): hanya `https://`, kecuali SIKAP lokal saat `APP_ENV=local`; tanpa pengalihan; ulang paling banyak dua kali hanya untuk koneksi terputus atau 502/503/504; dan `Retry-After` dipatuhi setelah 429. |
| Isian | **NIP + Nama** (pemilik, §9 no. 3). Memilih pegawai mengisi keduanya lalu menguncinya, dengan aksi *Ganti* dan *Isi manual*. Saat akun disimpan, server mengambil ulang pegawai itu per NIP dan memakai nama dari SIKAP, bukan dari peramban. Jabatan dan unit hanya ditampilkan di pemilih; [D-027](#d-027--2026-10-14--profil-akun-tersimpan-di-server-nama-dan-surel-mengikuti-akun) tidak berubah. |
| Pegawai | Hanya pegawai aktif SIKAP (pemilik, §9 no. 2). Pegawai yang NIP-nya sudah punya akun PINTU, apa pun statusnya, ditandai *Sudah punya akun* dan tidak bisa dipilih. |
| Input manual | **Tetap boleh** (pemilik, §9 no. 4), untuk petugas dari luar UPTD seperti kepolisian atau bank ([D-051](#d-051--2026-10-15--antrean-online-rencana-dan-keputusan-awal)) dan saat SIKAP belum dikonfigurasi atau tidak bisa dihubungi. |
| Jejak | SIKAP mencatat setiap pembacaan detail (`API_PEGAWAI_READ`), jadi detail hanya dibaca untuk pegawai yang dipilih dan saat menyimpan; pencarian tidak dicatat. Log `account.created` PINTU mencatat `source` (`sikap`/`manual`). |
| Email dan no HP | **Tidak dipakai di PINTU v1** (pemilik, opsi A). Detail SIKAP memuat `email` (bisa email pribadi) dan `noHp`, tetapi PINTU membuang keduanya: tidak dikirim ke peramban, tidak disimpan, dan tidak dicatat. *Surel dinas* tetap diisi manual oleh Administrator, dan `users` tidak mendapat kolom telepon. Pilihan yang tidak diambil: (B) email SIKAP mengisi awal *Surel dinas* dan tetap bisa diubah; (C) seperti B, ditambah no HP di kolom baru `users.telepon`. Memakai email atau no HP SIKAP kelak memerlukan keputusan baru. |

## D-076 · 2026-10-23 · Kunci API Data Potensi untuk data kendaraan, khusus Kota Kupang

Sejak 2026-10-23 `api.uptdpenda-kupang.web.id` dilayani Worker `api-potensi-ntt`, yang membaca salinan data potensi BPAD di Cloudflare D1, dan kunci API dikelola pemilik dari website `potensi.uptdpenda-kupang.web.id` (tab *Kunci API*). Rencana dan keputusan dasarnya ada di `docs/RENCANA-KUNCI-API.md` proyek potensi-tarik (Fase 4 untuk PINTU, §7 keputusan pemilik). Keputusan ini mengubah bagian *Akses API* [D-041](#d-041--2026-10-14--kalkulator-pkb-dan-cek-biaya-pajak-memakai-mesin-kalkulator-pajak-tarif--simulasi-dipensiunkan).

| Hal | Keputusan |
|---|---|
| Kunci | PINTU memakai **kunci API miliknya sendiri** bernama "PINTU" (`ptn_…`), dikirim sebagai `Authorization: Bearer` dari server. Nilainya hanya di env `NJKB_API_KEY`, dibuat pemilik di website dan dipasang pemilik di Laravel Cloud; kunci tidak pernah sampai ke peramban, repository, atau log. |
| Wilayah dan data | **Hanya UPT 010 Kota Kupang** (pemilik), dengan kelompok data Kendaraan, NJKB, Pajak, Registrasi, dan Pemilik, sama dengan izin token lama. |
| Masa peralihan | Header `CF-Access-Client-Id` dan `CF-Access-Client-Secret` tetap dikirim selama Cloudflare Access masih menjaga hostname API (sampai Fase 5). PINTU mengirim apa yang terpasang: kunci saja, token Access saja (perilaku lama, selama `NJKB_API_KEY` belum diisi), atau keduanya; Worker memakai kunci bila ada. "Belum dikonfigurasi" hanya bila keduanya kosong. Setelah Fase 5 cukup menghapus env token Access, tanpa mengubah kode. |
| Di luar wilayah | Kendaraan yang ada di data tetapi terdaftar di luar Kota Kupang dijawab API **403 `region_not_allowed`** tanpa data apa pun. PINTU membacanya sebagai hasil tersendiri, bukan galat umum: dashboard Kalkulator PKB `422` "Kendaraan terdaftar di luar wilayah Kota Kupang. Lengkapi data kendaraan secara manual.", cek biaya pajak portal `422` "Kendaraan terdaftar di luar wilayah Kota Kupang. Silakan cek biaya pajak di Samsat tempat kendaraan terdaftar." Jawaban ini tidak dicatat di log (nomor polisi dan data pribadi tidak pernah dicatat), dan tidak diulang. `403` dengan kode lain, serta `401` (kunci salah, dicabut, atau kedaluwarsa), tetap galat umum yang dicatat dengan status dan kode galatnya saja. |
| Pesan seragam portal | Pengecualian dari pesan seragam D-041: pesan wilayah tampil tanpa pemeriksaan nomor rangka, karena API tidak memberi data apa pun untuk dicocokkan. Akibatnya pengunjung bisa mengetahui bahwa sebuah nomor polisi terdaftar di wilayah lain di NTT, tanpa melihat datanya; batas laju cek portal (D-041) tetap berlaku. Ini sejalan dengan keputusan pemilik di proyek potensi-tarik bahwa "di luar wilayah" dibedakan dari "tidak ditemukan". |

## D-077 · 2026-10-23 · Kunci API PINTU untuk semua UPT

Pemilik meralat wilayah kunci di [D-076](#d-076--2026-10-23--kunci-api-data-potensi-untuk-data-kendaraan-khusus-kota-kupang): Kalkulator PKB di dashboard dan cek biaya pajak di portal harus bisa menghitung biaya **semua nomor polisi di NTT**, jadi kunci "PINTU" mencakup semua UPT. **Menggantikan** bagian *Wilayah dan data*, *Di luar wilayah*, dan *Pesan seragam portal* D-076; kunci, env `NJKB_API_KEY`, dan masa peralihan dengan token Access tetap seperti D-076.

| Hal | Keputusan |
|---|---|
| Wilayah dan data | Kunci "PINTU" dibuat dengan pilihan **Semua UPT, termasuk UPT yang ditambah kemudian** (pemilik), dengan kelompok data Kendaraan, NJKB, Pajak, Registrasi, dan Pemilik, sama dengan izin token lama. |
| Di luar wilayah | Dengan kunci semua UPT, `403 region_not_allowed` hanya terjadi bila wilayah kunci salah diatur di website Data Potensi. PINTU tetap membacanya sebagai hasil tersendiri untuk berjaga-jaga, seperti kalkulator-pajak, dan **mencatatnya di log** seperti kegagalan lain (alasan `region_not_allowed`, ID permintaan, status, dan kode galat; tanpa nomor polisi) agar salah atur cepat diketahui. Tidak diulang. |
| Dashboard | `422` "Wilayah kendaraan ini belum tercakup kunci API PINTU. Lengkapi data kendaraan secara manual dan laporkan ke Administrator." |
| Portal | `503` "Data kendaraan sedang tidak dapat diambil. Coba lagi beberapa saat lagi.", sama dengan saat API gagal, tanpa menyebut wilayah. Pengecualian pesan seragam D-041 dari D-076 dicabut: pengunjung tidak lagi diberi tahu bahwa nomor polisi terdaftar di wilayah lain. |

## D-078 · 2026-10-24 · Kunci API satu-satunya kredensial data kendaraan

Fase 5 rencana kunci API proyek potensi-tarik selesai pada 2026-10-24: aplikasi Cloudflare Access untuk `api.uptdpenda-kupang.web.id` dihapus, dan Worker `api-potensi-ntt` hanya menerima kunci API. **Menggantikan** bagian *Masa peralihan* [D-076](#d-076--2026-10-23--kunci-api-data-potensi-untuk-data-kendaraan-khusus-kota-kupang) dan bagian *Akses API* [D-041](#d-041--2026-10-14--kalkulator-pkb-dan-cek-biaya-pajak-memakai-mesin-kalkulator-pajak-tarif--simulasi-dipensiunkan).

| Hal | Keputusan |
|---|---|
| Kredensial | PINTU hanya mengirim `Authorization: Bearer` dengan kunci "PINTU" dari env `NJKB_API_KEY` (D-076, D-077). Header `CF-Access-Client-Id` dan `CF-Access-Client-Secret` tidak dikirim lagi, dan konfigurasi `services.njkb.client_id` / `client_secret` dihapus. |
| Tanpa kunci | `NJKB_API_KEY` kosong berarti "Pencarian data kendaraan belum dikonfigurasi." (`503`), dicatat `NJKB API is not configured`, tanpa permintaan ke API; token Access saja tidak lagi cukup. |
| Env lama | `NJKB_ACCESS_CLIENT_ID` dan `NJKB_ACCESS_CLIENT_SECRET` tidak dibaca lagi. Pemilik menghapus keduanya dari env Laravel Cloud, lalu menghapus service token PINTU di Cloudflare Zero Trust; urutannya tidak memengaruhi PINTU. |

## D-079 · 2026-10-24 · Rincian penerimaan per transaksi

Pemilik ingin halaman Laporan Penerimaan di dashboard punya tabel **Rincian penerimaan** yang isinya sama dengan berkas STS Excel yang diimpor, dengan kolom yang bisa diatur seperti Riwayat impor; yang tampil sejak awal NOPOL, Nama, Jenis kendaraan, Jumlah, dan Alamat (RT, RW, Kelurahan, Kecamatan). Keputusan ini mengubah [D-047](#d-047--2026-10-15--laporan-penerimaan-dari-berkas-sts-per-loket), yang tidak menyimpan nomor polisi, nama, dan RT/RW, dan melengkapi [D-071](#d-071--2026-10-21--nomoratur-skpd-dari-berkas-sts).

| Hal | Keputusan |
|---|---|
| Yang melihat | **Administrator dan pegawai bermodul Laporan Penerimaan** (pemilik), seperti identitas di Data Potensi (D-052). Portal, grafik, rekap, dan API publik tetap tanpa identitas; melihat rincian tidak dicatat di log. |
| Periode | **Laporan Harian, salah satu dari 7 hari terakhir** (pemilik): hari ini (WITA) dan 6 hari sebelumnya. Tabel mengikuti hari dan saringan laporan; untuk Bulanan, Rentang, atau hari yang lebih lama tabel diganti pesan. Semua transaksi hari itu dimuat sekali, lalu dicari, diurutkan, dan dibagi halaman di peramban (tanpa paginasi server). |
| Masa simpan | **Hanya 7 hari terakhir** (pemilik): kolom STS yang tidak dipakai laporan (NOPOL, nama pemilik, tipe, jatuh tempo, nilai jual, UPT bayar, kode dan jenis kendaraan lengkap, RT, RW, ubah bentuk) disimpan sebagai satu dokumen JSON terenkripsi `APP_KEY` di kolom `rincian`, hanya untuk transaksi bertanggal 7 hari terakhir. Setiap impor mengosongkan rincian transaksi yang lebih lama, begitu pula perintah harian `pintu:clear-revenue-details` (00.05 WITA) bila Scheduler dinyalakan. Angka, nomoratur, dan laporan tidak berubah. Kolom NO (nomor baris berkas) tidak disimpan. |
| Data lama | **Impor ulang melengkapi** (pemilik), seperti nomoratur: berkas STS yang sama mengisi rincian transaksi 7 hari terakhir yang belum punya rincian, tanpa menghitung penerimaan dua kali, tanpa menimpa yang sudah tercatat, dan tanpa mengubah tanda Tampil di portal. Log aktivitas hanya mencatat jumlahnya. |
| Nama | **Tabel baru "Rincian penerimaan"** (pemilik); kartu rekap per jenis daftar, kecamatan, tanggal, dll. yang sebelumnya bernama sama menjadi **Rekap penerimaan**. |
| Kolom | Urutan dan kelompok berkas STS (Jatuh tempo, Realisasi penerimaan, Alamat), lalu Loket. "Jenis kendaraan" yang tampil sejak awal adalah kolom JENIS KENDARAAN (mis. SEPEDA MOTOR PRIBADI); JNS_KEND tersedia tersembunyi. NOPOL selalu tampil. Pilihan kolom berlaku selama halaman terbuka, seperti Riwayat impor. |
| Di luar cakupan | Ekspor CSV rincian (data pribadi; tetap keputusan tertunda), pilihan kolom yang diingat, dan rincian lebih dari 7 hari. |

## D-080 · 2026-10-25 · Teks pembuka halaman Jadwal diatur dari Layanan Luar Kantor

Pemilik ingin mengubah teks bagian "Layanan di luar kantor" di halaman Jadwal portal, tetapi teks itu masih tertulis di HTML dan tidak ada menunya di dashboard.

| Hal | Keputusan |
|---|---|
| Cakupan | **Semua teks pembuka halaman Jadwal** (pemilik): judul dan paragraf pembuka halaman, judul bagian Jam loket kantor, dan pengantar Layanan di luar kantor (teks kecil, judul dua nada, paragraf, catatan berikon). Jadwal, jam loket, status loket, dan catatan Jam Pelayanan tetap dari datanya masing-masing. |
| Menu | **Tab "Teks halaman" di Layanan Luar Kantor** (pemilik), jadi pegawai yang mengelola jadwal luar kantor juga mengelola teks halaman itu. Disimpan sebagai pengaturan `keliling` (nama modulnya), sehingga hak akses dan log aktivitas mengikuti modul Layanan Luar Kantor. |
| Isi awal | Seperti Beranda ([D-023](#d-023--2026-10-14--teks-beranda-tersimpan-di-server-teks-html-tetap-sebagai-isi-awal)): teks di HTML menjadi isi awal dan tetap tampil sampai dokumen pertama kali disimpan, juga bila API gagal. |
| Isian | Judul wajib di setiap bagian; teks kecil, lanjutan judul, paragraf, dan catatan boleh dikosongkan dan tidak tampil. Batas sama dengan Beranda (120/80/80/300 karakter, catatan 160), teks polos tanpa karakter kontrol. Ada tombol **Kembalikan teks bawaan**. |

## D-081 · 2026-10-25 · Paragraf di samping judul ditengahkan terhadap judulnya

Di desktop, pemilik menilai judul (kiri) dan paragraf (kanan) bagian *Layanan di luar kantor* halaman Jadwal kurang rapi. Susunan `.split--middle` menengahkan kolom kanan terhadap seluruh kolom kiri, yaitu teks kecil (eyebrow) ditambah judul, sehingga paragraf ±20 px lebih tinggi daripada titik tengah judul.

| Hal | Keputusan |
|---|---|
| Perataan | **Titik tengah paragraf = titik tengah judul** (pemilik); teks kecil tetap di atas judul. Kolom kanan diberi ruang atas setinggi baris teks kecil (`.eyebrow` berupa inline-flex, jadi setinggi satu baris teks badan: `--fs-body` × `--lh-body`) ditambah jarak judul 20 px; bila teks kecil disembunyikan (D-080), 20 px saja. Hanya di desktop (≥ 961 px); di layar sempit susunannya satu kolom. |
| Cakupan | **Semua bagian serupa** (pemilik): kolom kiri berteks kecil + `.h2`, kolom kanan berupa paragraf `.body` atau diawali paragraf. Kini: Jadwal › Layanan di luar kantor, Layanan › Panduan dan Alur non-tunai, Profil › Tugas & fungsi, Visi & Misi › Misi. Bagian Cek biaya pajak (kolom kanan kalkulator) dan Maklumat pelayanan tidak berubah. |

## D-082 · 2026-10-25 · Bilah pengumuman pindah ke Berita & Pengumuman

Pemilik tidak menemukan cara mengubah bilah pengumuman halaman Informasi di Berita & Pengumuman, karena bilah itu bagian Pengaturan Situs (D-026). Pemilik meminta bilah dipindah ke Berita & Pengumuman, sebab isinya pengumuman, bukan pengaturan situs.

| Hal | Keputusan |
|---|---|
| Letak | **Tab "Bilah pengumuman" di halaman Berita & Pengumuman** (`#/berita?tab=bilah`), di samping tab Tulisan, dengan contoh tampilannya. Bagian Bilah pengumuman dihapus dari Pengaturan › Situs. |
| Penyimpanan | Dokumen pengaturan tersendiri bernama modulnya, `berita`, sehingga hak akses (`SettingPolicy`) dan log aktivitas ("memperbarui Berita & Pengumuman") mengikuti modul itu. Isian dan batasnya tetap seperti di D-026 (teks maks. 200 dan wajib selama tampil, label 30, tujuan tautan portal yang sah). |
| Yang mengubah | Administrator dan **pegawai bermodul Berita & Pengumuman**, langsung tayang saat disimpan, sejalan dengan [D-031](#d-031--2026-10-14--berita--pengumuman-tersimpan-di-server-pengelola-berita-menerbitkan-sendiri) (pengelola berita menerbitkan pengumuman sendiri karena sering mendesak). Sebelumnya hanya Administrator, karena Pengaturan Situs bukan milik modul mana pun. |
| Data lama | Migrasi memindahkan bilah yang sudah tersimpan di dokumen `situs` ke dokumen `berita` beserta waktu simpannya, sehingga portal tetap menampilkan isi yang sama; waktu dokumen `situs` tidak berubah. |
| Diubah | [D-083](#d-083--2026-10-25--bilah-pengumuman-dari-tulisan-dan-di-beranda): bilah bisa diambil dari satu tulisan terbit dan bisa tampil juga di Beranda. |
| Portal | Bilah dibaca dari `GET /api/public/pengumuman` (`initPengumuman()`), dan `GET /api/public/situs` kini hanya deskripsi dan hak cipta kaki halaman. Teks bilah di HTML tetap isi awal, seperti sebelumnya. Isi produksi saat dipindah sama dengan teks HTML, jadi `main.js` lama yang masih tersimpan di cache (Cloudflare, maks. 4 jam) tidak menampilkan perbedaan. |

## D-083 · 2026-10-25 · Bilah pengumuman dari tulisan dan di Beranda

Pemilik meminta bilah pengumuman bisa diambil dari tulisan Berita & Pengumuman dengan semua kategorinya, dan punya pilihan untuk tampil di halaman Beranda.

| Hal | Keputusan |
|---|---|
| Sumber | Pilihan **Isi bilah**: *Tulis sendiri* (seperti D-082) atau *Ambil dari tulisan*. Bila dari tulisan, pengelola **memilih satu tulisan terbit** dari semua kategori (Berita, Pengumuman, Samsat Keliling, Edukasi) (pemilik). Bilah memakai judul tulisan dan menaut ke `/berita/{slug}`; label tautan tetap bisa diubah. Teks yang ditulis sendiri tetap tersimpan, jadi bisa dipakai lagi. |
| Label | **Kategori tulisan** (pemilik): bilah dari tulisan berlabel Berita, Pengumuman, Samsat Keliling, atau Edukasi; bilah teks sendiri tetap berlabel Pengumuman. |
| Tulisan ditarik atau dihapus | **Bilah disembunyikan** (pemilik) di Informasi dan Beranda sampai tulisan lain dipilih, dan tab Bilah pengumuman memberi peringatan. Server menolak menyimpan bilah yang tampil dengan tulisan yang tidak terbit ("Tulisan yang dipilih belum terbit atau sudah dihapus."), tetapi bilah yang dimatikan boleh tetap menyimpan pilihannya. |
| Beranda | Sakelar **Tampilkan juga di Beranda** (bawaan mati), berlaku selama bilah ditampilkan; halaman Informasi selalu menampilkannya. Letaknya **di bawah pembuka Beranda**, sesudah tombol dan catatan pembuka, sebelum papan layanan hari ini (pemilik), dengan gaya kartu yang sama seperti di Informasi. Di HTML Beranda bilah tersembunyi dan baru ditampilkan skrip bila API menyatakannya tampil. |
| Data lama | Dokumen `berita` yang disimpan sebelum D-083 dibaca sebagai teks sendiri yang tidak tampil di Beranda (`Setting::withAnnouncementBarDefaults()`), tanpa migrasi. |
| Portal | `GET /api/public/pengumuman` kini juga memberi `beranda` dan `kategori`. Untuk bilah dari tulisan, server sudah mengisi `teks` dan `tautanUrl` dari tulisan itu dan tidak mengirim id tulisan. Penanda di Beranda (`data-pengumuman-beranda`) sengaja berbeda dari `data-pengumuman`: `main.js` lama yang masih di cache Cloudflare (maks. 4 jam) mengisi `[data-pengumuman]` di halaman mana pun, jadi akan menampilkan bilah di Beranda. Selama cache itu, bilah dari tulisan tampil tanpa tautan, karena `main.js` lama belum mengenal alamat `/berita/…`. |

Ubin Pengumuman di papan layanan Beranda tetap berasal dari tulisan bertanda *Tampilkan di beranda* (D-031); bilah pengumuman terpisah dari ubin itu.

## D-084 · 2026-10-26 · Layanan utama Beranda: tab di kiri, persyaratan di kanan

Di desktop, tiga tab layanan unggulan di bagian Layanan utama Beranda berada di samping judul, dan kartu persyaratannya di bawah keduanya, sehingga pengunjung harus menggulir untuk melihat berkas layanan yang dipilihnya. Pemilik meminta tab dipindah ke kiri di bawah judul dan persyaratan ke kanan, seperti bagian Transparansi layanan (daftar kategori di kiri, Dasbor layanan di kanan).

| Hal | Keputusan |
|---|---|
| Tata letak | Dua kolom `.split` (40/60) seperti Transparansi: kiri teks kecil, judul, paragraf, lalu tab bernomor (jarak 32 px); kanan kartu *Bawa saat datang*. Di lebar 1280–1847 px, kartu tiga layanan unggulan saat ini terlihat utuh bersama tabnya tanpa menggulir. Di bawah 961 px tetap satu kolom (judul, tab, kartu), seperti sebelumnya. |
| Tidak lengket | Kolom kiri **tidak** `split__sticky` seperti Transparansi: tinggi kedua kolom hampir sama, jadi kolom lengket bergeser ±40 px setiap kali kartu kanan lebih tinggi, dan tab yang baru diklik ikut berpindah. |
| Tetap | Tab bernomor, daftar centang, isi dari `GET /api/public/layanan`, dan teks judul yang diatur di dashboard (D-023) tidak berubah. |

## D-085 · 2026-10-26 · Draf berita dengan AI dan pengaturan Integrasi AI

Pemilik ingin tulisan Berita & Pengumuman semua kategori bisa dibuat otomatis oleh AI dari tautan berita atau dokumen (SK, Pergub, UU, surat tugas, dan lainnya; PDF, Word, JPEG, PNG), mulai dari judul, ringkasan, sampai isi berformat. Pilihannya sama seperti bilah pengumuman: tulis sendiri atau buat dengan AI. Model awalnya `gemini/gemini-4-argon` lewat Sumopod, dengan kunci API khusus PINTU di `.env`. Pemilik juga meminta menu di Pengaturan untuk mengganti Base URL, kunci API, dan model penyedia lain, beserta uji koneksi.

| Hal | Keputusan |
|---|---|
| Penyedia | API **kompatibel OpenAI** (`POST {Base URL}/chat/completions`, kunci sebagai `Authorization: Bearer`), jadi penyedia lain seperti OpenRouter atau OpenAI bisa dipakai dengan mengganti Base URL, model, dan kunci. Sumopod `https://ai.sumopod.com/v1` sudah diuji dengan kunci pemilik: daftar model, jawaban JSON, PDF (juga hasil pindaian, dibaca sebagai gambar), dan gambar. |
| Pengaturan | Tab **Pengaturan › Integrasi AI**, hanya untuk Administrator (membaca, menyimpan, dan menguji). Selama belum disimpan, server memakai `.env` (`SUMOPOD_BASE_URL`, `SUMOPOD_API_KEY`, `SUMOPOD_AI_MODEL`). Tidak tercatat di log aktivitas, seperti Pengaturan Situs (D-026); log aplikasi mencatat siapa yang menyimpan dan apakah kuncinya berubah. |
| Kunci API | **Disimpan terenkripsi di server** (pemilik) dengan `APP_KEY` dan tidak pernah dikirim balik: dashboard hanya melihat ada tidaknya, 4 karakter terakhir, dan asalnya. Isian kosong mempertahankan kunci lama; *Hapus kunci* kembali ke `.env`. Kunci yang dipakai tidak pernah dikirim ke host lain: mengganti host Base URL mewajibkan kunci baru. |
| Uji koneksi | Menguji isian formulir, sudah disimpan atau belum, dengan satu permintaan singkat ke model (`max_tokens` 16). Hasilnya *Terhubung* dengan lama jawaban, atau alasannya beserta pesan galat penyedia yang kuncinya disamarkan. Paling banyak 5 kali per menit. |
| Sumber draf | Tautan dan/atau sampai 5 dokumen (PDF, Word `.docx`, JPEG, PNG; jenis dibaca dari isi berkas), 10 MB seluruhnya, ditambah kategori (atau *Pilih otomatis*) dan petunjuk tambahan. PDF dan gambar dikirim apa adanya; halaman web dan Word dikirim sebagai teksnya. Format `.doc` lama dan tautan Google Docs tidak didukung. |
| Dokumen | **Tidak disimpan** (pemilik): dibaca, dikirim ke penyedia AI, lalu dibuang. Dashboard mengingatkan agar dokumen berisi data pribadi yang tidak perlu tidak diunggah, dan AI diminta tidak memuat NIK, NIP, telepon, surel pribadi, alamat rumah, rekening, atau tanda tangan. |
| Hasil | **Mengisi formulir Tulis berita untuk ditinjau** (pemilik): judul, ringkasan, isi, dan kategori; belum ada yang tersimpan sampai penulis menekan Simpan, dan alur Draf → Diperiksa → Terbit (D-022) tetap berlaku. Formulir yang sudah berisi minta konfirmasi sebelum diganti. Dashboard menandai bahwa draf dibuat AI dan meminta fakta, tanggal, nama, serta dasar hukum diperiksa. |
| Tautan | Dibaca server dengan pengaman: hanya http(s) di port 80/443, setiap alamat host harus publik (bukan jaringan internal, loopback, link-local, atau 100.64.0.0/10), koneksi ke alamat yang sudah diperiksa, paling banyak 3 pengalihan yang masing-masing diperiksa ulang, halaman maks. 3 MB dan 15 detik, PDF dan gambar maks. 10 MB. Halaman yang isinya dimuat skrip (termasuk halaman tulisan portal PINTU sendiri) tidak terbaca; penulis diminta menyimpannya sebagai PDF. |
| Isi HTML | Jawaban AI dibersihkan menjadi HTML editor (RichText): paragraf, subjudul h2/h3, daftar, kutipan, tebal, miring, garis bawah, coret, dan tautan https. Judul dan ringkasan dipotong di batas kata sesuai batas editor (160 dan 240 karakter). Jawaban tanpa judul, ringkasan, atau isi ditolak. |
| Waktu dan batas | Produksi berada di belakang Cloudflare (batas 100 detik), jadi permintaan ke AI dibatasi 75 detik (`AI_TIMEOUT_SECONDS`) dan tidak diulang. Uji dengan kunci pemilik: 13–21 detik per draf. Paling banyak 5 draf per menit dan 40 per jam untuk setiap pegawai. |

## D-086 · 2026-10-26 · Pratinjau tulisan yang belum terbit dan sampul berasio bebas

Pemilik ingin tulisan Berita & Pengumuman yang masih Draf bisa dipratinjau sebelum diterbitkan, dan foto sampul mengikuti rasio aslinya, sehingga foto dengan rasio apa pun bisa diunggah tanpa dipotong ke rasio sampul.

| Hal | Keputusan |
|---|---|
| Pratinjau | **Halaman portal asli** (pemilik): tombol *Pratinjau* di editor membuka tab baru berisi halaman tulisan persis seperti di portal, di bawah pita "Pratinjau · {status}, belum terbit. Tautan berlaku sampai …". Berlaku untuk semua status yang belum terbit; tulisan terbit mendapat *Lihat di portal*, dan tautan pratinjau tulisan yang sudah terbit mengalihkan ke alamatnya sendiri. |
| Akses | **Tautan bisa dibagikan** (pemilik): `/berita/pratinjau/{id}` ditandatangani `APP_KEY` dan terbuka 24 jam bagi siapa pun yang memilikinya, tanpa login, mis. untuk pemeriksa atau atasan lewat WhatsApp. Tanda tangan hanya atas alamat relatif, jadi tidak bergantung pada skema atau host di balik proksi. Tautan yang kedaluwarsa, diubah, atau tidak lengkap menampilkan "Tautan pratinjau tidak berlaku" (403). |
| Isi | Selalu tulisan **sebagaimana tersimpan terakhir**, bukan salinan saat tautan dibuat. Perubahan yang belum disimpan **disimpan dulu** sebelum pratinjau dibuka (pemilik), sama seperti tombol alur publikasi. Data tulisan ditulis server ke halaman (JSON dengan karakter `< > & ' "` di-escape), dan berkas `berita-detail.blade.php` tidak berubah selain penanda baris *Bagikan* yang disembunyikan pada pratinjau. |
| Privasi | Halaman pratinjau `noindex, nofollow` (meta dan `X-Robots-Tag`), `Cache-Control: no-store, private`, dan `Referrer-Policy: no-referrer` agar tautan tidak terbawa ke situs lain. Tidak ada sesi atau cookie. |
| Sampul | Server tidak pernah memotong foto (hanya memperkecil sisi terpanjang ke 1600 px). **Editor dashboard** kini menampilkan sampul dengan rasio aslinya (maks. 28 rem tinggi). **Kartu Informasi** (tulisan utama 4:3, kartu daftar 3:2, juga *Baca juga*) tetap berbingkai seragam, tetapi foto tampil **utuh di tengah bingkai** dengan sisi kosong diisi foto yang sama yang diburamkan (pemilik). **Halaman tulisan** menampilkan rasio asli; poster tegak dibatasi 80% tinggi layar (maks. 56 rem), ditengahkan dengan latar buram yang sama. |

## D-087 · 2026-10-26 · Berita terbaru di Beranda

Pemilik meminta bagian baru *Berita terbaru* di Beranda, sebelum Layanan utama, agar wajib pajak langsung melihat berita terbaru: judul, foto sampul, dan ringkasan yang dipotong dengan elipsis (…). Bagian ini bisa dinyalakan dan dimatikan dari dashboard Beranda.

| Hal | Keputusan |
|---|---|
| Isi | **Tulisan terbit terbaru dari semua kategori** (pemilik): Berita, Pengumuman, Samsat Keliling, dan Edukasi, urut tanggal tulisan seperti daftar di halaman Informasi (`GET /api/public/berita`). Kartu sama dengan kartu daftar Informasi: sampul utuh dalam bingkai 3:2 (D-086), kategori, tanggal, judul, dan ringkasan, menaut ke `/berita/{slug}`. Tautan *Semua berita* ke halaman Informasi. |
| Jumlah | **Bawaan 3, bisa 4–6** (pemilik), dipilih di dashboard. Di layar lebar 3, 5, dan 6 tulisan memakai tiga kolom (5 dan 6 dua baris); 4 tulisan tampil sebaris dalam empat kolom (dua kolom di 901–1100 px). Di ponsel satu kolom. |
| Ringkasan | **Dua baris** (pemilik), sisanya diganti elipsis lewat CSS `line-clamp`, jadi ringkasan di server tidak dipotong. Judul tetap utuh. |
| Pengaturan | **Sakelar dan judul** (pemilik): bagian *Berita terbaru* di dashboard Beranda berisi sakelar *Tampilkan Berita terbaru di beranda* (bawaan nyala), *Jumlah tulisan*, serta judul dua nada dan deskripsi seperti bagian Beranda lain. Disimpan di dokumen `beranda` sebagai `beritaTerbaru`, jadi hak akses dan log mengikuti modul Beranda. Dokumen yang disimpan sebelum D-087 dibaca dengan bagian ini menyala, 3 tulisan (`Setting::upgradeHomepage()`), tanpa migrasi; dashboard lama yang tidak mengirim `beritaTerbaru` tidak mengubah yang tersimpan. |
| Tampil | Di HTML Beranda bagian ini tersembunyi dan baru ditampilkan `main.js` bila dokumen Beranda mengizinkannya dan ada tulisan terbit. Bila dokumen Beranda gagal dimuat, pengaturan bawaan dipakai; bila daftar berita gagal atau kosong, bagian tetap tersembunyi. Beranda memuat dokumen Beranda dan daftar berita masing-masing sekali untuk semua bagiannya. Selama `main.js` lama masih di cache Cloudflare, bagian ini tetap tersembunyi. |

## D-088 · 2026-11-02 · Kalkulator PKB dan cek biaya pajak mengikuti Pergub NTT 64/2026

Pergub NTT Nomor 64 Tahun 2026 (ditetapkan 30 Oktober 2026) berlaku 1 November–31 Desember 2026 dan mencabut Pergub 54/2026. Aplikasi kalkulator-pajak sudah menerapkannya (commit `a5d291e`), sedangkan PINTU masih memakai salinan mesin commit `7e90d89` (D-041), sehingga sejak 1 November portal dan dashboard menagih pokok tunggakan 50%/75% dan tidak mengenal diskon payment online. Pemilik meminta PINTU disamakan. Menggantikan sebagian D-041 (mesin, fasilitas, dan masa pajak).

| Hal | Keputusan |
|---|---|
| Mesin | **Disalin ulang persis** dari kalkulator-pajak commit `a5d291e`: `lib/tax-calculator.ts`, `lib/pergub.ts` (baru), dan `types/tax.ts` di `resources/js/pkb/`. `date-fns` (sudah terpasang lewat react-day-picker, versi 4.4) menjadi dependensi langsung karena mesin memakainya. Aturan dipilih dari tanggal bayar: 1 September–31 Oktober 2026 Pergub 54, 1 November–31 Desember 2026 Pergub 64. Di luar itu rincian tidak dihitung; dashboard dan portal menyebut masa berlaku kedua Pergub. |
| Pergub 64 | Pokok PKB dan Opsen tunggakan **dihapus 100%** di semua wilayah; dasar pengenaan tahun berjalan 100% bila ada tunggakan. Pengurangan dasar pengenaan 17,5%, diskon bayar awal 10/15/20% (motor) dan 10% (roda 4+), mutasi masuk 50%, serta pembebasan denda PKB dan opsen tetap. SWDKLLJ: pokok berjalan, pokok tunggakan, dan denda berjalan dipungut; **denda SWDKLLJ tunggakan dihapus** (ketentuan BPAD, tampil sebagai baris Rp0). |
| Wilayah gempa | Pergub 64 tidak membedakan wilayah gempa. Dashboard menampilkan pilihan wilayah gempa **hanya untuk tanggal bayar dalam masa Pergub 54**; portal membuangnya, karena tanggal bayar di portal paling awal hari ini. |
| Payment online | **Di portal dan dashboard** (pemilik): pilihan *Bayar via payment online* (Bank NTT, PRO NTT, SIGNAL) memberi diskon PKB tahun berjalan 5% (motor) atau 2% (roda 4+), juga saat terlambat atau menunggak, dan **dijumlahkan** dengan diskon bayar awal (mis. 20% + 5%). Mutasi masuk tidak dapat dibayar online: pilihan online dinonaktifkan selama mutasi masuk dipilih. |
| Jatuh tempo tahun depan | **Dihitung bila ≤ 90 hari** (pemilik): mesin baru menghitung jatuh tempo di tahun sesudah tanggal bayar dengan benar, jadi pembayaran lebih awal (mis. jatuh tempo Januari 2027, bayar Desember 2026) mendapat diskon bayar awal. Bila jatuh tempo masih lebih dari 90 hari lagi, PINTU tetap menyatakan PKB tahun pembayaran sudah dibayar (`pkbTahunBayarSudahLunas`, menggantikan `jatuhTempoSesudahTahunBayar`). |
| Tampilan | Label rincian dan ringkasan disalin mengikuti kalkulator-pajak: "PKB berjalan · diskon 20% + online 5%", "Tunggakan PKB · n tahun · dihapus 100%", "Opsen tunggakan · … · dihapus 100%", "Denda SWDKLLJ berjalan", dan "Denda SWDKLLJ tunggakan · dihapus". Catatan pembebasan dan teks "Pergub NTT 64/2026" di portal, Kalkulator PKB, menu, dan Panduan diperbarui. Tabel dasar perhitungan di halaman Layanan: tunggakan dihapus 100% dan baris payment online. |
| Pembaruan berikutnya | Mesin tetap disalin dari kalkulator-pajak dan commit sumbernya dicatat di `resources/js/pkb/index.ts`. Sinkronisasi otomatis dari repository kalkulator-pajak dibahas terpisah. |

## D-089 · 2026-11-04 · SWDKLLJ menurut golongan Jasa Raharja

SWDKLLJ di Kalkulator PKB dan cek biaya pajak sebelumnya Rp35.000 untuk semua sepeda motor dan Rp143.000 untuk semua kendaraan lain. Tarif Jasa Raharja ("Tarip Denda SWDKLLJ Jasa Raharja per 1 Juni 2017") membedakan golongan, misalnya truck Rp163.000. Aplikasi kalkulator-pajak sudah menerapkannya (commit `405e0ee`); pemilik meminta PINTU mengikutinya.

| Hal | Keputusan |
|---|---|
| Mesin | Disalin ulang persis dari kalkulator-pajak `405e0ee`: `lib/tax-calculator.ts`, `lib/pergub.ts`, `lib/swdkllj.ts` (baru), dan `types/tax.ts`. Pokok = SW + KD Rp3.000; denda masa berjalan ≤ 3 / 4–6 / 7–9 / > 9 bulan. |
| Golongan | **A** sepeda motor ≤ 50 cc Rp3.000 tanpa denda; **C1** sepeda motor 51–250 cc Rp35.000 (8/16/24/32 ribu); **C2** sepeda motor > 250 cc Rp83.000 (20/40/60/80 ribu); **DP** minibus, sedan, jeep, serta pick up, light truck, dan truck ≤ 2.400 cc Rp143.000 (35/70/100/100 ribu); **EP** microbus Rp153.000 (37,5/75/100/100 ribu); **F** pick up, light truck, dan truck > 2.400 cc Rp163.000 (40/80/100/100 ribu). Angkutan umum (DU, EU) dan alat berat (B) tetap dihitung di loket. |
| Isi silinder | **Dari API, wajib bila kosong** (pemilik, di kalkulator-pajak): `LookUpVehicle` meneruskan `vehicle.engine_capacity_cc` sebagai `isiSilinder` (bilangan bulat 1–50.000, number atau teks angka; selain itu `null` tanpa menggagalkan pencarian) ke `GET /api/kendaraan/{nopol}` dan `POST /api/public/kendaraan`. Kalkulator PKB dashboard punya isian *Isi silinder (CC)* yang terisi dari data dan wajib untuk sepeda motor, pick up, light truck, dan truck; tanpa itu rincian tidak dihitung dan CC masuk daftar yang perlu dilengkapi. Pengunjung portal tidak bisa mengisi data kendaraan, jadi bila CC jenis itu tidak tercatat, cek biaya menyatakan datanya belum tersedia dan meminta cek di loket. |
| Tampilan | Rincian SWDKLLJ "SWDKLLJ berjalan · Gol. F", ringkasan salin "SWDKLLJ (Gol. F)", keterangan golongan dan tarif di bawah isian CC, serta baris *SWDKLLJ Jasa Raharja · menurut golongan dan CC* di tabel dasar perhitungan halaman Layanan. |

## D-090 · 2026-11-04 · NJUB dari Data Potensi

PINTU selalu mengirim NJUB `0` ke Kalkulator PKB dan cek biaya pajak, padahal API data kendaraan memberikan nilai jual ubah bentuk di `potensi.njub` dan aplikasi kalkulator-pajak sudah memakainya. Akibatnya PKB kendaraan ubah bentuk di PINTU lebih rendah daripada di kalkulator-pajak dan di loket. Pemilik meminta NJUB disamakan.

| Hal | Keputusan |
|---|---|
| Sumber | `potensi.njub` dari API (tersedia untuk kunci "PINTU" karena izin Pajak), string desimal Rupiah seperti `"35000000.00"` atau `"0.00"`, sama dengan `parseOptionalNjub` di kalkulator-pajak. Dipakai juga bila referensi NJKB tidak ditemukan (NJKB `0`, diisi manual). |
| Tidak ada | `potensi` atau `potensi.njub` tidak ada atau `null`: NJUB `0`, seperti sebelumnya. |
| Rusak | **Pencarian ditolak, bukan dihitung `0`**: NJUB yang ada tetapi bersen bukan nol, negatif, bukan teks angka (termasuk number), terlalu besar, atau `potensi` yang bukan objek menjadikan jawaban seperti jawaban API tak dikenal (`503` "Data kendaraan sedang tidak dapat diambil…", dicatat `invalid_payload` tanpa nomor polisi), karena NJUB 0 diam-diam menurunkan pajak. Pegawai tetap bisa mengisi data secara manual. |
| Tampilan | Tidak berubah: Kalkulator PKB sudah mengisi isian NJUB dari data kendaraan, dan cek biaya portal sudah memakai `njub` dari jawaban. |

## D-091 · 2026-11-11 · Tombol Cek Biaya Pajak di pembuka Beranda, menu ponsel setelah digulir, dan unduh persyaratan sebagai gambar

Pemilik meminta tombol CTA kedua **Cek Biaya Pajak** di pembuka Beranda, perbaikan menu ponsel yang menghilangkan navbar dan mengunci halaman bila dibuka setelah halaman digulir, serta unduhan persyaratan per layanan dan semua sekaligus di halaman Persyaratan Layanan.

| Hal | Keputusan |
|---|---|
| Tombol kedua | **Ke Layanan › Cek biaya pajak** (`layanan.html#simulasi`) (pemilik), bergaya garis dengan ikon kalkulator di samping tombol pertama; di ponsel keduanya bersusun. **Diatur dari Dashboard › Beranda** seperti tombol pertama (pemilik): *Label tombol kedua* (maks. 40) dan *Tujuan tombol kedua* (maks. 300, tautan portal yang sah); label wajib bila tujuannya diisi, dan tujuan yang dikosongkan menyembunyikan tombol. Disimpan sebagai `hero.tombolKeduaLabel` dan `hero.tombolKeduaUrl` di dokumen `beranda`. Dokumen yang disimpan sebelumnya dibaca dengan tombol itu (`Setting::upgradeHomepage()`), jadi tombol langsung tampil di produksi; dashboard lama yang tidak mengirimnya tidak mengubah yang tersimpan. |
| Lompatan ke #simulasi | Membuka `/layanan#simulasi` sebelumnya bisa berhenti di tengah kartu layanan. Kartu dipasang di atas bagian itu setelah peramban melompat ke sana; scroll anchoring peramban menahan posisinya, tetapi Lenis belum menerima peristiwa gulirnya dan menghitung tujuan dari posisi lamanya. `gulirKe()` kini menyamakan Lenis dengan posisi gulir sebenarnya sebelum menggulir ke elemen. |
| Menu ponsel | **Penyebab:** saat menu ponsel (atau dialog) terbuka, Lenis berhenti dan `html` mendapat `overflow: hidden`. `overflow-x: hidden` milik `body` lalu tidak lagi diteruskan ke jendela dan menjadikan `body` wadah gulir sendiri, sehingga header lengket menempel pada `body`: di tengah halaman navbar dan menunya berada di luar layar sementara halaman terkunci. **Perbaikan:** `body` memakai `overflow-x: clip` (dengan `hidden` untuk peramban tanpa `clip`), yang memotong luapan mendatar tanpa wadah gulir. Tidak ada perubahan JavaScript. |
| Unduh persyaratan | **Gambar PNG** (pemilik), dibuat di peramban dengan kanvas tanpa pustaka tambahan (`resources/js/portal/layanan/gambar-persyaratan.ts`, dimuat saat tombol ditekan). *Unduh gambar* (sejak 2026-11-12 *Unduh persyaratan*, permintaan pemilik) di setiap kartu layanan dan *Unduh semua persyaratan* di panel samping, **cukup di halaman Layanan** (pemilik). Gambar selebar 1.080 px berisi kop UPTD dengan lambang NTT, loket, nama dan ringkasan layanan, label (cek fisik, non-tunai, diwakilkan), daftar berkas dengan kotak centang kosong dan jumlahnya, catatan, persyaratan tambahan seperti badan hukum, serta sumber, tanggal verifikasi, alamat halaman, dan waktu unduh (WITA). Huruf portal dengan warna selalu terang, juga saat portal bermode gelap. *Unduh semua* menjadi satu gambar memanjang; skalanya diturunkan bila luasnya melebihi 16 juta piksel (batas kanvas Safari iOS). Bila data tidak dapat dimuat, tampil "Gambar belum dapat dibuat. Coba lagi." Data dari `GET /api/public/layanan`; server tidak berubah. |

## D-092 · 2026-11-11 · Alur non-tunai menjadi pembayaran online lewat PRO NTT

Pemilik memberikan poster dan video tutorial resmi BPAD Provinsi NTT tentang cara membayar pajak kendaraan lewat aplikasi PRO NTT, dan meminta keduanya dipakai sebagai alur pembayaran online di bagian *Alur Non-Tunai* halaman Layanan.

| Hal | Keputusan |
|---|---|
| Isi | **Diganti dengan alur PRO NTT** (pemilik): lima langkah bayar non-tunai di loket (QRIS/kartu di kasir) dihapus. Bagian `#alur` berjudul "Bayar dari ponsel. Lewat PRO NTT." dengan delapan langkah sesuai poster: buka PRO NTT (daftar atau masuk), pilih menu SAMSAT lalu Cek dan Bayar Pajak, isi NOPOL dan 5 digit terakhir nomor rangka, tekan Cek Pajak, pilih Bayar Pajak, dapatkan kode bayar, bayar lewat kanal Bank NTT (menu SAMSAT › Samsat Daerah, lalu kode bayar, sesuai video), dan tukarkan bukti bayar dengan notis pajak di SAMSAT atau Samsat Keliling. |
| Media | **Video dan poster** (pemilik): video tutorial (52 detik, tegak) diputar di samping langkah, poster dibuka besar di dialog dan bisa diunduh, ditambah tombol *Unduh PRO NTT di Google Play* (tautan yang sama dengan Aplikasi & Situs) dan keterangan bahwa PRO NTT untuk Android. Nama dan alamat wajib pajak di video sudah dikaburkan sumbernya. |
| Penyimpanan | **Di PINTU sendiri** (pemilik): `public/assets/video/pro-ntt-tutorial.mp4` (7,7 MB, apa adanya), sampul `assets/img/pro-ntt-tutorial-sampul.webp` dari bingkai pembuka video, dan poster `assets/img/pro-ntt-poster.jpg`. Video `preload="none"` dan poster di dialog `loading="lazy"`, jadi keduanya baru dimuat saat dibutuhkan. Mengganti video atau poster berarti nama berkas baru, karena aset portal tidak berversi. |
| Menu | Nama menu tetap *Alur Non-Tunai*; keterangannya menjadi "Bayar pajak online lewat aplikasi PRO NTT." (pemilik memilih mengubah keterangan; kalimatnya disesuaikan karena alur di loket dihapus). Deskripsi meta halaman Layanan ikut menyebut PRO NTT. |

## D-093 · 2026-11-11 · CSS dan JS portal berversi isi

Pemilik melaporkan navbar masih hilang saat menu ponsel dibuka setelah halaman digulir, padahal perbaikan D-091 sudah tayang. Penyebabnya cache: domain utama menyajikan `public/assets` dengan `Cache-Control: max-age=31536000, immutable, public` (domain bawaan Laravel Cloud tidak), sehingga peramban yang pernah membuka PINTU memakai `base.css`, `pages.css`, dan `main.js` lama selama setahun tanpa memeriksa ulang, juga saat halaman dimuat ulang. Di peramban pemilik, halaman Layanan sudah baru, tetapi `body` masih `overflow-x: hidden`, bagian PRO NTT (D-092) tanpa tata letak, dan tombol *Unduh gambar* di kartu (D-091) tidak ada. Catatan D-083 tentang cache Cloudflare maks. 4 jam tidak berlaku lagi.

| Hal | Keputusan |
|---|---|
| Versi | Server menambahkan `?v=` berisi 12 digit heksadesimal pertama sidik `xxh128` isi berkas pada setiap `href`/`src` ke `assets/css/*.css` dan `assets/js/*.js` di halaman HTML. Alamatnya berubah hanya bila isi berkas berubah, jadi cache setahun justru menguntungkan dan setiap deploy langsung sampai ke semua pengunjung, termasuk yang menyimpan salinan lama. |
| Tempat | Middleware global `AddPortalAssetVersions` (`bootstrap/app.php`) untuk setiap respons HTML, termasuk halaman portal, halaman tulisan, pratinjau, lacak, aktivasi, dan 404 (respons tanpa `Content-Type` dianggap HTML). Logikanya di `PortalPage::withAssetVersions()` dan `assetVersion()`. Berkas Blade dan `scripts/sync-partials.mjs` tidak berubah: halaman tetap ditulis dengan `assets/css/…` biasa. |
| Tidak diberi versi | Gambar, video, dan `assets/vendor` (Lenis sudah berversi lewat nama folder), alamat yang sudah memakai query, dan alamat lengkap. Gambar atau video yang diganti tetap perlu nama berkas baru. |

## D-094 · 2026-11-12 · Tanya jawab pajak kendaraan di Beranda

Tanya Jawab di Beranda baru berisi satu contoh, "Apa itu Opsen PKB?", dengan jawaban satu kalimat. Pemilik meminta lima pertanyaan yang paling sering ditanyakan tentang Pajak Kendaraan Bermotor, di luar layanan dan persyaratan, dengan jawaban yang serius, informatif, dan mudah dipahami wajib pajak. Jawaban Opsen juga diperbaiki. Daftar pertanyaan dan jawaban ditinjau dan disetujui pemilik sebelum diterapkan.

| Hal | Keputusan |
|---|---|
| Isi | Enam tanya jawab, dalam urutan ini: (1) apa saja yang dibayar pada notis pajak tahunan; (2) Opsen PKB; (3) denda keterlambatan; (4) cara mengetahui besar pajak dan tanggal jatuh tempo; (5) membayar online lewat PRO NTT; (6) akibat pajak tidak dibayar. Angkanya sama dengan mesin kalkulator (`resources/js/pkb`): tarif PKB pribadi 1,2% (1,5% sebelum 5 Januari 2025), opsen 66%, SWDKLLJ dan dendanya per golongan Jasa Raharja, dan keringanan Pergub NTT 64/2026. Denda PKB dan opsen 1% per bulan, paling lama 24 bulan, mengikuti UU 1/2022. Setiap jawaban ≤ 800 karakter, baris baru tampil sebagai baris (`white-space: pre-line`). |
| Cara masuk | Migrasi data `2026_11_12_002102_add_vehicle_tax_faqs`, yang berjalan saat deploy. Migrasi ini hanya bekerja bila pertanyaan contoh "Apa itu Opsen PKB?" ada (seperti di produksi), jadi instalasi baru dan tes tidak berubah. Jawaban Opsen hanya diganti selama isinya masih jawaban contoh. Pertanyaan yang sudah ada tidak ditambahkan dua kali dan isinya tidak diubah. Entri baru berstatus `published`, publik, dan tampil. Urutan 0–5 mengikuti tinjauan, lalu entri lain menyusul dengan urutan lamanya. Tidak ada log aktivitas, karena ini migrasi data, bukan aksi pengguna. `down()` hanya menghapus entri yang belum diubah dan mengembalikan jawaban contoh selama jawaban Opsen belum diubah. |
| Pengelolaan | Setelah tayang, semuanya diubah, disembunyikan, atau diurutkan ulang di Dashboard › Tanya Jawab seperti entri lain. |
| Kalimat berbatas waktu | Jawaban (3) dan (5) menyebut keringanan Pergub NTT 64/2026 yang berlaku 1 November–31 Desember 2026. Mulai Januari 2027 kalimat itu perlu dihapus atau diganti lewat dashboard. |

## D-095 · 2026-11-17 · Kuesioner wajib pajak dan operator di PINTU, jawaban ke Google Formulir

Untuk evaluasi PINTU (aktualisasi Latsar, Kegiatan 7), pemilik meminta kuesioner untuk petugas operator dan wajib pajak. Datanya harus masuk Google Formulir agar langsung terbaca di Spreadsheet, tetapi tampilannya berupa aplikasi web yang lebih interaktif daripada Google Formulir. Pilihan pemilik: halaman di PINTU, Google Formulir dibuat dengan skrip otomatis, dan pertanyaannya sama dengan instrumen laporan ditambah profil singkat tanpa data pribadi.

| Hal | Keputusan |
|---|---|
| Alamat | `/kuesioner` (kedua kuesioner beserta kode QR dan tombol *Salin tautan*), `/kuesioner/wajib-pajak`, dan `/kuesioner/operator`. Satu halaman portal `kuesioner.blade.php` (header dan footer bersama, `noindex`) dilayani `QuestionnairePageController` lewat `PortalPage::render`. Jenis lain dijawab 404. Tidak ditautkan dari menu. |
| Pertanyaan | Satu sumber: `resources/js/portal/kuesioner/pertanyaan.json`. Operator: bagian tempat bertugas (opsional), enam pernyataan berskala 1–5 yang sama dengan Formulir Masukan Uji Coba (Output Kegiatan 5, Tabel 7), dan saran (opsional). Wajib pajak: layanan yang diurus dan dari mana mengetahui PINTU (opsional, boleh lebih dari satu), lima pernyataan Kuesioner Singkat (Output Kegiatan 7, Tabel 3), dan informasi yang belum ditemukan (opsional). Skala: Sangat tidak setuju, Tidak setuju, Netral, Setuju, Sangat setuju. Tanpa nama; isian memperingatkan agar tidak menulis nama, NIK, atau nomor polisi. |
| Tampilan | Komponen React portal `kuesioner/kuesioner.tsx`: satu pertanyaan per layar dengan bilah kemajuan, skala berwajah (deret di layar lebar, daftar bersusun di telepon), pilihan dan angka 1–5 di papan ketik berlanjut sendiri (tombol panah tidak), Enter melanjutkan, pernyataan berskala wajib dijawab, layar *Periksa jawaban* dengan *Ubah*, lalu terima kasih beserta rata-rata penilaian. `?loket=1` kembali ke awal 15 detik setelah terima kasih (tablet di loket). `?pratinjau=1` mencoba seluruh alur tanpa mengirim. |
| Pengiriman | Langsung dari peramban ke `formResponse` Google Formulir (`fetch` `POST`, `mode: "no-cors"`, badan `URLSearchParams`, pilihan ganda diulang dengan entri yang sama). Google tidak memberi jawaban yang bisa dibaca, jadi kiriman dianggap berhasil bila permintaannya sampai; bila koneksi gagal tampil *Jawaban belum terkirim* dengan *Coba kirim lagi*, dan jawaban tetap di halaman. Server PINTU tidak menyimpan apa pun. |
| Sambungan | `resources/js/portal/kuesioner/google-form.json` berisi alamat `formResponse` dan nomor `entry.N` setiap pertanyaan per kuesioner. Selama bernilai `null` (atau tidak lengkap), kuesioner tampil *Belum dibuka* dengan tautan pratinjau. Setelah diisi, PINTU perlu di-deploy ulang karena berkas ini masuk build. Formulir dibuat pemilik pada 2026-11-17 dan diisikan di commit yang sama; halaman formulir publiknya dicocokkan dengan `pertanyaan.json` (judul, jenis, pilihan, nomor entri, tanpa pertanyaan wajib). |
| Google Formulir | `scripts/kuesioner-google-form.gs` (Apps Script, dijalankan sekali oleh pemilik dengan akun Google UPTD): membuat kedua formulir dan Spreadsheet "Kuesioner PINTU — Jawaban" (lembar *Wajib Pajak*, *Operator*, dan *Ringkasan* berisi jumlah responden dan rata-rata setiap pernyataan), lalu mencetak blok JSON untuk `google-form.json`. Semua pertanyaan di formulir tidak wajib, karena Google menolak seluruh kiriman bila ada pertanyaan wajib yang kosong. Daftar pertanyaan disalin ke skrip; `QuestionnaireTest` memastikan keduanya sama. |
| Tes | `QuestionnaireTest` (pernyataan sama dengan instrumen laporan, bentuk pertanyaan, skrip memakai pertanyaan yang sama dan tanpa pertanyaan wajib, `google-form.json` tertutup atau lengkap) dan `PortalPagesTest` (halaman di tiga alamat, root-relative, `noindex`, tanpa cookie, 404 untuk jenis lain). Alur di peramban diuji dengan Edge headless: pratinjau, tersambung (kiriman dicegat), gagal lalu coba lagi, dan mode loket. |

## D-096 · 2026-11-17 · Kuesioner 15 pernyataan per lima aspek, dan pengisi mencoba PINTU lebih dulu

Pemilik menilai pertanyaan D-095 terlalu sedikit untuk laporan dan bahan evaluasi. Pemilik meminta 15 pertanyaan yang benar-benar menguji fungsi, kegunaan, informasi, dan aspek lain yang lazim dipakai saat sebuah aplikasi atau website dirilis ke publik. Pemilik juga meminta agar wajib pajak dan operator diberi tahu untuk membuka, menggunakan, dan mencoba fitur PINTU lebih dulu, supaya penilaiannya sesuai pengalaman nyata dan tidak mengada-ada. Keputusan ini mengubah bagian *Pertanyaan* dan *Tampilan* D-095.

| Hal | Keputusan |
|---|---|
| Pernyataan | 15 pernyataan berskala 1–5 per kuesioner dalam lima aspek, tiga pernyataan per aspek. Aspeknya disusun dari karakteristik mutu perangkat lunak yang lazim (fungsi, kinerja, kegunaan, dan keamanan menurut ISO/IEC 25010) serta kualitas informasi dan kepuasan pengguna situs web. **Wajib pajak:** Kemudahan penggunaan, Kualitas informasi, Fungsi, Tampilan dan kinerja, Manfaat dan kepuasan. **Operator:** Portal untuk warga, Kemudahan dashboard, Fungsi dan kinerja, Alur kerja dan keamanan, Dukungan dan kepuasan. Semua pernyataan bernada positif, jadi rata-rata bisa langsung dibaca: makin tinggi makin baik. |
| Instrumen laporan | Kelima pernyataan Kuesioner Singkat (Output Kegiatan 7, Tabel 3) dan keenam pernyataan Formulir Masukan Uji Coba (Output Kegiatan 5, Tabel 7) tetap ada kata per kata di antara 15 pernyataan, dengan urutan yang sama, sehingga hasilnya masih bisa dibandingkan. |
| Mencoba lebih dulu | Halaman pembuka setiap kuesioner berisi kotak *Sebelum mengisi, coba dulu PINTU*: daftar fitur yang perlu dicoba beserta keterangannya, dengan tautan yang terbuka di tab baru. Wajib pajak mencoba fitur portal (Persyaratan Layanan, Unduh persyaratan, Cek Biaya Pajak, Jadwal dan SAMSAT Keliling, Berita & Pengumuman, Tanya Jawab, Kontak & Pengaduan, Pencarian). Operator mencoba dashboard (masuk, mengelola konten sebagai draf tanpa diterbitkan, Alur Publikasi, hasil di portal, Pesan & Pengaduan, Panduan, portal di telepon pintar). *Mulai mengisi* baru aktif setelah pengisi mencentang pernyataan sudah mencoba. Di mode loket, centang kosong lagi untuk pengisi berikutnya. Halaman `/kuesioner` juga memuat pengantar yang sama. |
| Bukti mencoba | Pertanyaan baru *Fitur PINTU apa saja yang sudah Anda coba?* (pilihan ganda, minimal satu, pilihannya sama dengan daftar fitur ditambah *Lainnya*). Jawabannya tercatat di Spreadsheet, sehingga penilaian bisa dibaca bersama fitur yang benar-benar dicoba. |
| Pertanyaan terbuka | *Kendala atau kesalahan apa yang Anda temui saat mencoba PINTU?* untuk menemukan galat fungsi, ditambah *Informasi apa yang belum Anda temukan* (wajib pajak) atau *Saran perbaikan* (operator). Keduanya boleh dikosongkan. Wajib pajak menjawab 20 pertanyaan dan operator 19, ±5 menit. |
| Tampilan | Setiap pernyataan menampilkan nama aspeknya di atas teks. Pertanyaan selain skala bisa ditandai `"wajib": true` di `pertanyaan.json`. |
| Google Formulir | Daftar pertanyaan berubah, jadi formulir lama tidak dipakai lagi. Pemilik menjalankan ulang `scripts/kuesioner-google-form.gs`, yang membuat formulir dan Spreadsheet baru, lalu blok JSON-nya diisikan ke `google-form.json`. Formulir dan Spreadsheet D-095 boleh dibuang dari Google Drive. Pemilik menjalankan ulang skrip pada 2026-11-17; sambungannya diisikan di commit yang sama dan halaman formulir publiknya dicocokkan dengan `pertanyaan.json` (judul, jenis, pilihan, nomor entri, tanpa pertanyaan wajib). Lembar *Ringkasan* kini berisi rata-rata setiap aspek dan pernyataan, rata-rata semua pernyataan, serta jumlah jawaban setiap pilihan pertanyaan profil (`COUNTIF`, dengan wildcard untuk pilihan ganda). |
| Tes | `QuestionnaireTest`: 15 pernyataan per aspek; instrumen laporan tetap kata per kata; setiap pernyataan beraspek; pertanyaan fitur wajib dan pilihannya sama dengan daftar fitur; tautan fitur menuju halaman portal yang ada (beserta `id` tujuannya) atau layar dashboard yang ada di router; pilihan bisa dihitung `COUNTIF` (tanpa `* ? ~ , "`, dan tidak ada pilihan ganda yang menjadi bagian pilihan lain). Peramban: tombol *Mulai* terkunci sampai dicentang, Enter di pembuka tidak memulai, pertanyaan fitur menolak lanjut tanpa pilihan, urutan aspek, *Periksa jawaban* berisi 20 jawaban, rata-rata, dan mode loket mengosongkan centang. |

## D-097 · 2026-11-18 · Data diri wajib pajak di kuesioner: nama, umur, jenis kelamin, pendidikan terakhir

Pemilik meminta nama, umur, jenis kelamin, dan pendidikan terakhir ditambahkan ke kuesioner, khusus untuk wajib pajak. Pemilik diberi tahu bahwa nama bersama umur, jenis kelamin, pendidikan, dan layanan termasuk data pribadi (UU 27/2022) dan bisa membuat sebagian warga enggan mengisi. Pilihan pemilik: nama **wajib diisi**, umur berupa **angka tahun**, ketiga data diri lain **wajib dijawab**, dan kedua Google Formulir **dibuat ulang**. Keputusan ini mengubah sifat *tanpa nama* D-095 untuk kuesioner wajib pajak. Kuesioner operator tetap tanpa nama.

| Hal | Keputusan |
|---|---|
| Pertanyaan | Empat pertanyaan pertama kuesioner wajib pajak, semuanya wajib: *Nama Anda* (isian singkat), *Umur Anda* (angka), *Jenis kelamin* (Laki-laki, Perempuan), dan *Pendidikan terakhir* (Tidak/belum tamat SD, SD/sederajat, SMP/sederajat, SMA/SMK/sederajat, Diploma (D1–D3), Sarjana (D4/S1), Pascasarjana (S2/S3)). Sesudahnya tetap profil layanan, 15 pernyataan, dan pertanyaan terbuka D-096. Wajib pajak menjawab 24 pertanyaan, ±6 menit. |
| Nama | Paling sedikit 2 huruf, paling banyak 100. Petunjuknya: *Nama hanya dipakai untuk evaluasi PINTU dan tidak ditampilkan kepada publik.* |
| Umur | Hanya angka (huruf dibuang saat diketik, papan ketik angka di ponsel), 17–100 tahun; di luar itu tombol *Lanjut* nonaktif dengan pesan *Isi angka 17–100 tahun sebelum lanjut.* Dikirim sebagai bilangan (`035` menjadi `35`). |
| Teks anonimitas | Bagi kuesioner yang menanyakan nama, PINTU tidak lagi menulis *tanpa nama* (kartu, pembuka, dan petunjuk isian). Pembuka menyebut bahwa nama dan data diri hanya dipakai untuk evaluasi dan tidak ditampilkan kepada publik, dan catatan di bawah pembuka menambah kalimat yang sama. Kebijakan Privasi perlu menyebut data ini (tercatat di pekerjaan tertunda). |
| Tampilan | Jenis pertanyaan baru di `pertanyaan.json`: `teks` (isian satu baris) dan `angka` (dengan `min`, `maks`, `satuan`, dan `kelompok` untuk Ringkasan). Kotak isiannya langsung menerima fokus. Pesan wajib menyesuaikan jenis pertanyaan. |
| Google Formulir | Nama dan umur menjadi *jawaban singkat* tanpa validasi Google (batas diperiksa PINTU, agar Google tidak menolak kiriman). Lembar *Ringkasan* menambah rata-rata umur dan jumlah per kelompok (di bawah 20, 20–29, 30–39, 40–49, 50–59, 60 tahun ke atas; dibaca dengan `VALUE`, karena Google bisa menulis angka sebagai teks), serta jumlah per jenis kelamin dan pendidikan. Nama tidak diringkas. Pemilik menjalankan ulang `scripts/kuesioner-google-form.gs` pada 2026-11-18, dan formulir D-096 tidak dipakai lagi; sambungannya diisikan di commit yang sama dan halaman formulir publiknya dicocokkan dengan `pertanyaan.json` (judul, jenis, pilihan, nomor entri, tanpa pertanyaan wajib). |
| Tes | `QuestionnaireTest`: urutan, jenis, sifat wajib, batas, dan pilihan keempat data diri; operator tanpa data diri; kuesioner bernama tidak menjanjikan *tanpa nama*; bentuk pertanyaan `angka` (batas bulat, kelompok berurutan di dalam batas) dan kunci yang dikenal; lima `setRequired(false)` di skrip. Peramban: fokus di kotak nama, nama 1 huruf dan umur 101 ditolak, huruf di kotak umur dibuang, umur `035` tampil *35 tahun* dan terkirim `35`, chip *Tanpa nama* hanya di operator. |

## D-098 · 2026-11-20 · Kuesioner bisa ditutup dan dibuka lagi dari Pengaturan › Kuesioner

Pemilik meminta tombol untuk menonaktifkan dan mengaktifkan kuesioner di `/kuesioner`. Halaman portal terbuka untuk umum tanpa sesi, jadi tombolnya ditaruh di dashboard. Pilihan pemilik: **tab baru di Pengaturan**, kuesioner wajib pajak dan operator **dibuka atau ditutup sendiri-sendiri**, dan **hanya Administrator** yang boleh mengubahnya.

| Hal | Keputusan |
|---|---|
| Dashboard | Tab *Kuesioner* di Pengaturan (`#/pengaturan?tab=kuesioner`, `components/pengaturan/tab-kuesioner.tsx`), hanya tampil bagi Administrator; `?tab=kuesioner` membuka tab *Situs* bagi pegawai lain. Setiap kuesioner punya label *Dibuka*/*Ditutup*, keterangan sejak kapan (WITA), tautan *Lihat halaman*, dan sakelar *Menerima jawaban* yang langsung menyimpan. Menutup diminta konfirmasi lebih dulu; membuka tidak. Di layar sempit tab Pengaturan turun ke baris berikutnya. |
| Dokumen | Pengaturan `kuesioner` tanpa modul (seperti `situs`, `tema`, dan `ai`): `{"wajibPajak": {"dibuka", "sejak"}, "operator": {"dibuka", "sejak"}}`. Sebelum pertama disimpan keduanya dibuka dan `sejak` `null`, jadi tidak ada yang berubah saat tayang. `sejak` diisi server saat status kuesioner itu berubah; menyimpan status yang sama tidak mengubah apa pun. Semua pegawai bisa membacanya, hanya Administrator yang menyimpan (`SettingPolicy`), dan seperti dokumen tanpa modul lain tidak masuk log aktivitas. |
| API | `GET`/`PUT /api/pengaturan/kuesioner` (`PUT` mengirim `dibuka` kedua kuesioner, boolean ketat) dan `GET /api/public/kuesioner` (`{"wajibPajak": {"dibuka"}, "operator": {"dibuka"}}` tanpa `sejak`, tanpa sesi, query parameter ditolak, `503` bila sumber tidak terbaca). |
| Portal | Komponen kuesioner membaca status sebelum tampil (teks *Memuat kuesioner…* di HTML tetap tampil sementara itu). Kuesioner yang ditutup: kartu di `/kuesioner` bertanda *Ditutup* tanpa tombol *Isi kuesioner* (kode QR dan *Salin tautan* tetap), dan halaman isiannya menulis *Kuesioner ini sudah ditutup* tanpa centang dan tombol *Mulai*. Status dibaca lagi sebelum mengirim: bila kuesioner ditutup selagi diisi, jawaban tidak dikirim dan tampil *Kuesioner ini sudah ditutup*. Di mode loket status dibaca lagi saat kembali ke awal. `?pratinjau=1` tetap bisa dicoba. Bila status tidak bisa dibaca, kuesioner dianggap dibuka, agar pengisi tidak tertahan karena API gagal. |
| Batas | Sakelar hanya menutup halaman PINTU. Google Formulir-nya tetap menerima jawaban lewat tautan Google sendiri atau kiriman langsung ke `formResponse`; untuk menghentikannya sepenuhnya pemilik juga mematikan penerimaan jawaban di Google Formulir. Catatan ini tertulis di tab. |
| Tes | `QuestionnaireControllerTest` (tamu 401, semua pegawai membaca, hanya Administrator menyimpan, `sejak` hanya berubah bersama statusnya, `sejak` kiriman dashboard diabaikan, validasi boolean ketat, tanpa log aktivitas) dan `PublicQuestionnaireControllerTest` (isi awal, hanya `dibuka`, tanpa sesi dan cache, query ditolak, `503`). Peramban: server sementara di SQLite rekaan untuk portal (kiriman ke Google dicegat) dan harness dashboard dengan `fetch` tiruan, tanpa login dan tanpa data pemilik. |

## D-099 · 2026-11-23 · Halaman Ikhtisar untuk rapat, dibuka lewat tautan rahasia

Pemilik meminta halaman khusus yang hanya bisa dibuka lewat tautan, berisi Laporan Penerimaan semua loket, Realisasi Target, dan Pemetaan PKB seperti di dashboard (tanpa Sasaran Penagihan dan Nomoratur), lebih ringkas, dan mudah dibaca atasan maupun pegawai saat rapat, sampai tanggal STS terakhir. Pilihan pemilik: tautan **berlaku sampai dicabut** (pola layar TV antrean, D-051); "unit yang telah membayar" ditampilkan sebagai **dua angka berdampingan** (kepatuhan menurut Data Potensi dan unit yang membayar di loket menurut STS sejak tanggal Data Potensi); angka kecil **apa adanya** seperti dashboard, tanpa identitas apa pun; tautan dikelola di tab baru **Pengaturan**. Pekerjaan dibagi dua irisan; irisan pertama berisi semua kecuali perbandingan Data Potensi dengan STS.

> Akses lewat tautan bertoken (baris *Tautan* dan *Token*) dan pilihan periode bawaan diganti [D-100](#d-100--2026-11-23--halaman-ikhtisar-di-laporan-penerimaan-dengan-sakelar-dan-saringan-dashboard) pada hari yang sama: alamat tetap `/laporan-penerimaan` dengan sakelar Administrator, dan saringan seperti Laporan Penerimaan di dashboard.

| Hal | Keputusan |
|---|---|
| Tautan | Tabel `overview_links` (`nama`, `token_hash` sha256, `terakhir_dibuka`, `dibuat_oleh`). Administrator membuat tautan bernama di Pengaturan › Tautan Ikhtisar; alamat `/ikhtisar#k=<48 karakter>` hanya ditampilkan sekali. Mencabut menghapus barisnya. Pembuatan dan pencabutan tercatat di log aktivitas modul Laporan Penerimaan (menambahkan, mencabut). Satu tautan per kelompok (mis. Rapat staf, Grup WA pimpinan) agar bisa dicabut sendiri-sendiri. `OverviewLinkPolicy::manage` khusus Administrator. |
| Token | Ada di bagian `#` alamat, yang tidak pernah dikirim peramban ke server (juga tidak ke log akses atau pratinjau WhatsApp). Halaman menyimpannya di perangkat (`localStorage`), membersihkan alamatnya, lalu mengirimnya sebagai `Authorization: Bearer` tanpa cookie. Server tidak membaca token dari alamat; `?k=` ditolak sebagai parameter tak dikenal. |
| Halaman | `/ikhtisar`, aplikasi React mandiri (`resources/js/ikhtisar`, entri Vite sendiri seperti `/absen`) dengan komponen dan gaya dashboard, selalu bertema terang, huruf membesar sampai 20px di layar lebar dan proyektor. Header `Cache-Control: no-store, private`, `X-Robots-Tag: noindex, nofollow`, `Referrer-Policy: no-referrer`, tanpa sesi atau cookie. Kepala halaman menyebut tanggal STS terakhir, tanggal setiap loket (loket yang tertinggal ditandai), loket yang dijadwalkan tetapi belum diimpor, dan tanggal Data Potensi. Bilah lengket berisi tautan bagian dan pilihan periode (Hari terakhir, Bulan ini, Bulan lalu, Tahun ini, Rentang), yang ikut tercatat di alamat. Isi: Ringkasan (penerimaan dengan unit membayar, realisasi terhadap target, kepatuhan PKB, masing-masing dengan sumber dan tanggalnya), Penerimaan (ringkasan komponen, per loket, grafik per hari atau per bulan, per jenis daftar, jenis kendaraan, kecamatan, asal UPT), Realisasi Target (Form I dengan tombol cetak), dan Pemetaan PKB (angka kota, peta, tabel kecamatan dan kelurahan dengan kolom pilihan Administrator, kepatuhan, lama tunggakan, jenis kendaraan, jatuh tempo per bulan). Dimuat ulang tiap 5 menit. Keadaan khusus: tanpa tautan, tautan dicabut (token dihapus dari perangkat), terlalu banyak permintaan, dan koneksi putus (angka terakhir tetap tampil). Tombol *Cetak halaman* (A4 mendatar) dan *Lupakan tautan di perangkat ini*. |
| API | `GET /api/ikhtisar` di luar Sanctum, dibatasi 120 permintaan/menit per alamat (`PINTU_IKHTISAR_REQUESTS_PER_MINUTE`). Middleware `AuthenticateOverviewLink` memeriksa token sebelum permintaan dibaca, jadi tanpa token selalu 401, dan mencatat `terakhir_dibuka` paling sering sekali per menit. Parameter hanya `periode` (`hari-terakhir`, `bulan-ini` bawaan, `bulan-lalu`, `tahun-ini`) atau `dari`+`sampai` (paling lama setahun); periode dihitung server dari tanggal STS terakhir, bukan dari hari ini. `BuildOverview` memakai `BuildRevenueReport` (semua impor, juga yang belum tampil di portal), `BuildRevenueRealization` (bulan tanggal akhir periode, sampai tanggal itu kecuali akhir bulan), dan `BuildPotentialSummary` (Data Potensi terakhir, semua bulan jatuh tempo). Tidak dikirim: pilihan saringan, rincian merek dan warna plat, hasil kunjungan lapangan (bisa berisi catatan petugas), nama berkas, dan nama pegawai (pengimpor, penyunting target). |
| Dashboard | Ringkasan, kartu per loket, dan grafik Laporan Penerimaan dipindah ke `components/penerimaan/ringkasan-laporan.tsx`; Form I ke `components/penerimaan/form-i.tsx`; peta dan ringkasan Pemetaan PKB ke `components/pemetaan/ringkasan-wilayah.tsx`. Halaman dashboard memakainya tanpa perubahan tampilan. |
| Batas | Angka kecil tidak disamarkan (pilihan pemilik), jadi tautan yang tersebar ke luar UPTD bisa membuka angka satu kelurahan; mitigasinya tautan per kelompok, catatan terakhir dibuka, peringatan di halaman, dan cabut kapan saja. Status taat, belum bayar, dan menunggak berasal dari berkas Data Potensi per tanggal penetapannya; pembayaran STS sesudahnya tidak mengubahnya, dan halaman menyebut hal itu. |
| Irisan 2: Pembayaran PKB | Bagian *Pembayaran PKB sejak Data Potensi* dan kartu Ringkasan keempat. Pilihan pemilik (2026-11-23): dihitung **mulai tanggal penetapan Data Potensi (inklusif)** sampai tanggal STS terakhir, apa pun periode yang dipilih; yang dihitung **transaksi semua loket dengan PKB atau tunggakan lebih dari nol, tanpa jenis daftar BARU**, yang ditampilkan terpisah sebagai kendaraan baru karena tidak ada di Data Potensi. Bila Data Potensi tidak bertanggal, dipakai tanggal WITA selesai diimpor. Per kecamatan dan kelurahan (semua 51 kelurahan, juga yang nol), kolom Data Potensi (kendaraan, taat, belum bayar < 1 tahun, menunggak ≥ 1 tahun) berdampingan dengan kolom STS (bayar PKB di loket). Angka STS adalah transaksi, bukan kendaraan unik (NOPOL hanya 7 hari, D-079), jadi kedua sumber tidak dikurangkan; catatan *Cara menghitung* di halaman menjelaskannya, beserta jumlah per jenis daftar. Kelurahan STS dicocokkan ke daftar resmi oleh `Kecamatan::officialKelurahan()`: huruf besar/kecil, spasi, tanda hubung, titik, awalan *Kel.*/*Kelurahan*, dan 1/2 untuk I/II diabaikan, angka lain dipertahankan (BAKUNASE 3 bukan BAKUNASE). Kecamatan diambil dari daftar resmi, bukan kolom kecamatan STS (D-052), karena kolom itu sering menyebut kecamatan kota yang lain; tetapi transaksi yang kecamatan STS-nya di luar enam kecamatan Kota Kupang tetap dihitung di luar kota walau nama desanya sama dengan kelurahan kota (MERDEKA di Kupang Timur, 21 transaksi di data lokal). Kecamatan kosong atau `-` mengikuti kelurahannya. Kendaraan dan transaksi di luar kota atau bernama di luar daftar masuk baris *Luar Kota Kupang atau kelurahan tak dikenal*, sehingga total tetap sesuai. Pemeriksaan agregat baca-saja atas STS lokal 1 September–14 Oktober 2026 (izin pemilik, hanya jumlah): semua kelurahan kota ditulis persis seperti daftar, jadi tidak perlu daftar ejaan lain; dari 7.378 transaksi bayar PKB, 4.462 (60,5%) di 51 kelurahan kota, 1.020 (13,8%) di luar kota atau tak dikenal, dan 1.896 (25,7%) kendaraan baru. Data Potensi lokal bertanggal 18 Oktober, sesudah STS terakhir, jadi di lokal bagian ini masih nol sampai STS berikutnya diimpor. `CountPaymentsSincePotential` menggabungkan kedua sumber di server; `GET /api/ikhtisar` menambah kunci `pembayaran`. |
| Tes | `OverviewLinkTest`, `OverviewTest`, `OverviewPageTest`: hak Administrator, tautan sekali tampil dan hanya hash yang disimpan, log aktivitas, validasi nama, cabut; 401 tanpa token, token salah, token dicabut, dan parameter salah tanpa token; tanpa cookie dan cache; `terakhir_dibuka` per menit; penolakan parameter dan rentang; setiap periode terhadap tanggal STS terakhir (termasuk bulan lalu saat Januari); isi penerimaan, Form I, kesegaran data, Pemetaan; database kosong; tidak ada identitas wajib pajak atau nama pegawai di jawaban; pembatas laju. Uji mutasi 30 dari 30 mutan mati. Peramban: database SQLite rekaan di scratchpad dengan server sementara dan Administrator rekaan (tanpa kata sandi), Edge headless untuk cetak. Irisan 2: `OverviewPaymentsTest` (awal jendela inklusif, PKB atau tunggakan saja, BARU terpisah tanpa membedakan huruf, kecamatan dari kelurahan bukan dari kolom STS, kecamatan STS di luar kota tetap di luar kota, kecamatan kosong atau `-`, nama di luar daftar, total sama dengan Pemetaan, tidak bergantung periode, tanggal WITA selesai impor, tanpa STS sejak Data Potensi, tanpa Data Potensi) dan `KecamatanTest` (ejaan yang dikenali dan yang ditolak, termasuk KELAPA LIMA yang bukan awalan *Kel*); uji mutasi 26 dari 26 mutan mati (satu sempat bertahan: urutan jenis daftar, lalu tesnya diperkuat; pemeriksaan nama kosong dan daftar alias kosong dibuang karena mubazir). |

## D-100 · 2026-11-23 · Halaman Ikhtisar di /laporan-penerimaan dengan sakelar dan saringan dashboard

Setelah melihat halaman Ikhtisar (D-099) di produksi, pemilik meminta tiga hal: kepala halaman lebih rapi di desktop dan ponsel; saringan selengkap halaman Laporan Penerimaan di dashboard; dan alamat pendek tanpa kode token, `https://uptdpenda-kupang.web.id/laporan-penerimaan`, yang bisa diaktifkan dan dinonaktifkan. Ditanya cara kerja sakelarnya, pemilik memilih **aktif sampai dinonaktifkan** (bukan batas waktu otomatis atau kode akses), dengan angka tetap apa adanya.

| Hal | Keputusan |
|---|---|
| Akses | Halaman di `/laporan-penerimaan` bisa dibuka siapa saja tanpa login selama Administrator mengaktifkannya di Pengaturan › **Halaman Ikhtisar**; sebelum pertama diaktifkan, halaman nonaktif. Pengaturan `ikhtisar` tanpa modul (seperti `kuesioner`, D-098): `{"aktif", "sejak"}`, `sejak` diisi server saat status berubah. Semua pegawai bisa membacanya, hanya Administrator yang mengubahnya (`SettingPolicy`). Mengaktifkan dan menonaktifkan tercatat di log aktivitas modul Laporan Penerimaan (*mengaktifkan*/*menonaktifkan* "Halaman Ikhtisar /laporan-penerimaan"), karena mengaktifkan membuka angkanya untuk umum; menyimpan status yang sama tidak mencatat apa pun. Dashboard meminta konfirmasi saat mengaktifkan. |
| Tautan lama | Tautan bertoken D-099 dihapus seluruhnya: tabel `overview_links` dibuang lewat migrasi baru (tautan yang sudah dibuat berhenti berlaku), beserta model, policy, controller, middleware `AuthenticateOverviewLink`, dan tab *Tautan Ikhtisar*. `/ikhtisar` dialihkan permanen ke `/laporan-penerimaan`; token lama yang tersimpan di perangkat dihapus saat halaman dibuka. |
| API | `GET /api/ikhtisar` tetap di luar Sanctum dan dibatasi 120 permintaan/menit per alamat. Middleware `EnsureOverviewIsOpen` memeriksa sakelar sebelum permintaan dibaca: selama nonaktif semua permintaan dijawab `403` "Halaman ini sedang dinonaktifkan oleh Administrator PINTU." Parameter: `dari`+`sampai` (paling lama setahun; tanpa keduanya, bulan tanggal STS terakhir sampai tanggal itu) dan saringan Laporan Penerimaan (`loket[]`, `jenisDaftar[]`, `jenisKendaraan[]`, `kepemilikan[]`, `warnaPlat[]`, `merk[]`, `uptAsal[]`, `kecamatan[]`, `kelurahan[]`, `tunggakan`), divalidasi sama seperti dashboard. Pilihan periode D-099 (`periode=hari-terakhir` dst.) dibuang; parameter lain tetap ditolak. `penerimaan` kini memuat `pilihan` (nilai setiap saringan dalam periode itu, tanpa saringan lain). Saringan hanya berlaku untuk penerimaan; Realisasi Target, Pemetaan PKB, dan Pembayaran PKB tidak berubah olehnya. |
| Kepala halaman | Logo, judul, dan tombol *Perbarui* (ikon saja di ponsel) dalam satu baris. Di bawahnya tiga kotak: *STS terakhir* (tanggal dan jumlah loket terjadwal yang belum diimpor), *Data Potensi* (tanggal penetapan dan jumlah kendaraan), dan *STS per loket*, satu baris per loket dengan titik hijau (sampai STS terakhir), kuning (terjadwal pada tanggal itu tetapi belum diimpor, ditulis "s.d. tanggal" atau "belum ada berkas"), atau abu-abu (tidak terjadwal pada tanggal itu), beserta keterangannya. Sebelumnya loket yang tertinggal tampil dua kali (dengan tanggalnya dan sebagai *belum diimpor*), dan loket yang memang tidak melayani pada tanggal itu ikut ditandai tertinggal. Di ponsel daftar loket dilipat (*Lihat n loket*). |
| Saringan | Panel periode dan saringan Laporan Penerimaan dipindah ke `components/penerimaan/saringan-laporan.tsx` dan dipakai dashboard serta halaman Ikhtisar: Harian, Bulanan, Rentang dengan tombol sebelum/sesudah, lalu saringan per loket, jenis daftar, jenis kendaraan, kepemilikan, warna plat, merek, asal UPT, kecamatan, kelurahan, dan tunggakan. Di halaman Ikhtisar tanggal paling akhir adalah tanggal STS terakhir, dan bulan yang memuatnya berhenti di tanggal itu; di ponsel saringan digulir mendatar dalam satu baris. Periode tercatat di alamat (`?mode=&dari=&sampai=`); saringan tidak. Bilah lengket berisi tautan bagian dan tombol ringkas periode beserta jumlah saringan. Bila disaring, kartu dan bagian Penerimaan menulis saringannya, dan Realisasi Target menyebut bahwa saringan tidak berlaku di sana. |
| Batas | Alamatnya tetap dan mudah ditebak, jadi selama aktif angka kecil per kelurahan, dan penerimaan yang disaring sampai merek dan kelurahan, bisa dibaca siapa pun yang tahu alamatnya (pemilik memilih ini setelah diberi tahu). Mitigasinya: halaman bawaan nonaktif, konfirmasi dan peringatan di tab, log aktivitas, `noindex`, pembatas laju, dan tanpa identitas wajib pajak atau nama pegawai. Layar yang masih terbuka beralih ke pesan nonaktif saat memuat ulang angkanya (paling lama 5 menit). |
| Tes | `OverviewStatusTest` (tamu 401, semua pegawai membaca, hanya Administrator mengubah, `sejak` hanya berubah bersama statusnya, log aktivitas per perubahan, validasi boolean ketat), `OverviewTest` (403 selama nonaktif termasuk tanpa pengaturan dan sebelum validasi, saringan hanya mempersempit penerimaan, pilihan tanpa saringan, pembanding dengan saringan, validasi saringan dan parameter, bulan STS terakhir, Form I bulan penuh), `OverviewPaymentsTest` (pembayaran tidak terpengaruh saringan), `OverviewPageTest` (alamat baru dan pengalihan `/ikhtisar`); uji mutasi 21 dari 21 mutan mati. Peramban: database SQLite rekaan di scratchpad dengan Administrator rekaan, halaman di 1440 px dan 375 px. |

## D-101 · 2026-11-23 · Realisasi Penerimaan Kota Kupang (Form I.I)

Realisasi Target (D-068) menyajikan Form I gabungan: semua transaksi di loket UPTD Kota Kupang, termasuk kendaraan kabupaten lain yang membayar di sana. Pemilik meminta juga *Realisasi Penerimaan Kota Kupang* seperti Form I.I kantor (contoh pemilik: Oktober 2026), yang hanya menghitung penerimaan Kota Kupang. Target 2026 di database sama persis dengan target Form I.I itu (PKB 240.000.209.667, BBNKB 73.264.603.499, denda PKB 8.225.972.907, denda BBNKB 69.224.567).

| Hal | Keputusan |
|---|---|
| Transaksi | **UPT ASAL Kota Kupang** (keputusan pemilik): kolom UPT ASAL berkas STS bernilai `Kota Kupang`, yaitu kendaraan yang terdaftar di UPTD Kota Kupang, di loket mana pun ia membayar; sama dengan saringan *Asal UPT* Laporan Penerimaan. Pilihan lain, kelurahan alamat di Kota Kupang, hampir sama di data dev (September dan 14 Oktober 2026: 6.013 transaksi ber-UPT asal Kota Kupang; hanya 37 transaksi yang berbeda, 16 ber-UPT Kota Kupang dengan alamat di luar kota dan 21 sebaliknya). |
| Tampilan | **Pilihan di Realisasi Target** (keputusan pemilik): *Gabungan · Kota Kupang* di kartu bulan; bulan, *Sampai tanggal*, Excel, dan Cetak berlaku untuk keduanya. Form I.I bertuliskan "Form I.I" di kanan atas tanpa label di kiri, dan kepala kolom "REALISASI PENERIMAAN KOTA KUPANG", seperti contoh pemilik. Berkas Excel `realisasi-penerimaan-kota-kupang-2026-10.xlsx` dengan lembar "Form I.I". Kartu *Sumber angka* hanya mendaftar transaksi ber-UPT asal Kota Kupang per loket. |
| Target | Satu target per tahun untuk Form I dan Form I.I. |
| Saldo awal | **Enam angka, bulan sama** (keputusan pemilik): di panel *Target* ada kelompok *Kota Kupang (Form I.I)* di bawah saldo awal gabungan, untuk bulan-bulan yang sama (`saldo_sampai_bulan`), disimpan di kolom baru `revenue_targets.saldo_kota_*`. Saat saldo awal diisi, saldo Kota Kupang wajib diisi juga. Tahun yang disimpan sebelum D-101 belum memilikinya (`null`): Form I.I bulan sesudahnya tidak menampilkan angka (`saldoKosong`), melainkan ajakan mengisinya, dan Excel-nya ditolak `422`. Untuk 2026 (saldo awal sampai September) angkanya adalah kolom S/D BULAN LALU Form I.I Oktober 2026 pemilik, diisi pemilik sendiri di produksi. Perubahannya tercatat di log aktivitas seperti target ("memperbarui Target penerimaan 2026"). |
| Ikhtisar | **Keduanya** (keputusan pemilik): bagian Realisasi Target halaman `/laporan-penerimaan` punya pilihan *Gabungan (Form I) · Kota Kupang (Form I.I)* untuk bulan yang sama; `GET /api/ikhtisar` menambah `realisasiKotaKupang`. Kartu Ringkasan tetap Form I gabungan. |
| Batas | Berkas STS hanya memuat transaksi yang dibayar di loket UPTD Kota Kupang (UPT BAYAR selalu Kota Kupang). Kendaraan Kota Kupang yang membayar di UPT lain tidak ada di berkas itu, jadi Form I.I PINTU bisa lebih kecil dari Form I.I kantor bila laporan kantor ikut menghitungnya. Angka Oktober 2026 dicocokkan pemilik dengan contohnya setelah tayang (data dev hanya berisi September dan 14 Oktober Loket SAMSAT). |
| Tes | `RevenueRealizationControllerTest` (Form I.I hanya UPT asal Kota Kupang untuk bulan ini, bulan lalu, dan loketnya; saldo awal Kota Kupang di bulan yang sama; tanpa angka sampai saldo itu diisi, termasuk Excel `422`; tahun tanpa saldo awal; cakupan tak dikenal `422`; Excel Form I.I dan label Form I), `RevenueTargetControllerTest` (saldo Kota Kupang wajib bersama saldo awal, pesan per angka, dibuang bersama saldo awal), `OverviewTest` (`realisasiKotaKupang` di samping `realisasi`); uji mutasi 32 dari 32 mutan mati. Peramban: database SQLite rekaan di scratchpad (Administrator rekaan): pesan saldo kosong, isian saldo Kota Kupang, Form I.I Oktober (kolom S/D bulan lalu JUMLAH PKB 46.751.422.825, JUMLAH PAJAK 74.199.611.507, JUMLAH DENDA PKB 1.309.094.971 sama dengan contoh pemilik), Excel, Ikhtisar, dan lebar 375 px. |

## D-102 · 2027-01-01 · Contoh kuitansi jual beli, template surat, dan Balik Nama dari papan persyaratan

Pemilik memberikan foto dua papan persyaratan loket: *Persyaratan BBN Kendaraan Pribadi* dengan *Contoh Penulisan Kwitansi Jual Beli*, serta *BBN dari PT/Perusahaan ke Pribadi* dan *dari Pribadi ke PT/Perusahaan*. Permintaannya: (1) contoh penulisan kuitansi jual beli untuk Mutasi Keluar ganti pemilik dan Balik Nama (BBNKB II), dengan *Telah diterima dari* "Elwin Bessiesura" (pembeli, pemilik baru) dan nama di bawah meterai dan tanda tangan "Helwin Edon" (pemilik lama), bertampilan kuitansi dan meterai asli dengan tanda tangan contoh; (2) template Surat Pernyataan Pribadi STNK hilang/rusak bermeterai Rp10.000, Surat Kuasa bila diwakilkan, dan Surat Pelepasan Hak dari Perusahaan untuk Balik Nama perusahaan ke pribadi, yang bisa diunduh di halaman Persyaratan Layanan.

| Hal | Keputusan |
|---|---|
| Format template | **Word dan PDF** (pemilik): `.docx` untuk diketik dan `.pdf` untuk dicetak lalu diisi tangan, dari naskah yang sama, masing-masing satu halaman A4 dengan isian bertitik, kotak centang, dan kotak putus-putus "Meterai Rp10.000" di tempat tanda tangan. Berkasnya `public/assets/unduhan/surat-pernyataan-stnk-hilang-rusak-v1`, `surat-kuasa-v1`, dan `surat-pelepasan-hak-perusahaan-v1`. Nama berkas berversi karena domain utama menyimpan `public/assets` setahun (D-093): isi yang berubah perlu `-v2`. Dibuat `scripts/buat-template-surat.py` lewat Microsoft Word (pywin32); nama akun Office di "terakhir diubah oleh" diganti `PINTU`, dan penulisnya "PINTU UPTD Pendapatan Daerah Wilayah Kota Kupang". |
| Letak | **Di baris berkas dan bagian sendiri** (pemilik). Bagian *Contoh & template* (`#contoh-surat`) di bawah daftar layanan berisi empat kartu: contoh kuitansi (*Lihat contoh*) dan tiga template (*Word*, *PDF*). `main.js` menautkan baris berkas di kartu layanan menurut katanya, jadi tetap jalan walau petugas mengubah kalimatnya: *pelepasan hak* ke template pelepasan hak, *surat pernyataan* bersama *STNK* ke template pernyataan, *surat kuasa* ke template kuasa (di baris dan catatan), *kuitansi*/*kwitansi* ke *Lihat contoh kuitansi* (hanya di baris, karena catatan bisa menyebut kuitansi untuk mengatakan tidak diperlukan). Panel samping mendapat tombol *Contoh & template surat*, dan pencarian navbar menemukannya. Tombol dialog kini dipasang lewat delegasi, agar tombol yang dibuat `main.js` sesudah data dimuat ikut berfungsi. |
| Contoh kuitansi | Dialog `#dlg-contoh-kuitansi` di `layanan.blade.php`, berupa HTML dan CSS: susunan kuitansi papan loket (*Telah diterima dari*, *Uang sebanyak*, *Guna membayar*, *Terbilang*, tempat dan tanggal, meterai, nama), isian bertulisan tangan biru, dan tujuh penanda bernomor dengan penjelasannya; contoh kendaraan mengikuti papan (Toyota Rush DH 1234 ML), tanggal 5 Januari 2027. Kertasnya selalu terang. **Meterai berupa ilustrasi** bertulisan CONTOH, tanpa lambang negara, nomor seri, atau pengaman meterai asli, dengan keterangan "hanya ilustrasi, bukan meterai asli": tiruan meterai yang persis bisa dianggap pemalsuan meterai (UU 10/2020 tentang Bea Meterai). Tanda tangannya coretan contoh yang melintasi meterai ke kertas. Kuitansi kendaraan perusahaan ditandatangani pimpinan dan dicap basah, seperti disebut di dialog. |
| Perusahaan ke pribadi | **Tambah dari papan, langsung terbit** (pemilik): migrasi `update_transfer_services_from_requirement_boards` menambahkan *Balik nama dari perusahaan ke pribadi* (`balik-nama-perusahaan`, Loket 3, wajib cek fisik, label "Cap basah perusahaan") dengan enam berkas papan: surat pelepasan hak dari perusahaan, kuitansi jual beli bercap stempel basah perusahaan (asli), fotokopi KTP pemilik baru, fotokopi STNK dan BPKB, map, dan kendaraan untuk cek fisik; catatan tentang kop surat, tanda tangan pimpinan, dan cap basah. Terbit di urutan terakhir dengan langkah "menerbitkan dari papan persyaratan loket atas keputusan pemilik". Slug yang sudah dipakai dilewati; membatalkan migrasi menghapusnya hanya selama langkah terakhirnya masih langkah itu. *Pribadi ke perusahaan* tetap dicakup *Tambahan untuk badan hukum*. |
| Balik nama dalam kota | **Samakan dengan papan** (pemilik): *Balik nama di dalam Kota Kupang* menjadi *Dapat diwakilkan* dan mendapat berkas "Surat kuasa bertanda tangan di atas meterai Rp10.000, asli (bila diwakilkan)", 1 lembar, di akhir daftar (ID bebas pertama, mis. `p7`), hanya bila layanan itu belum dapat diwakilkan dan belum punya berkas bertuliskan *kuasa*. Berkas lainnya sudah sama dengan papan. Membatalkan migrasi menarik berkas itu hanya selama masih berkas terakhir. |
| Batas | Naskah ketiga template disusun PINTU dari kebiasaan umum, bukan formulir resmi BPAD, jadi petugas perlu memeriksa kalimatnya; papan tidak menyebut meterai pada surat pelepasan hak, tetapi templatenya menyediakan kotak meterai seperti kebiasaan. Bila petugas mengganti nama berkas tanpa kata kunci di atas, tautannya hilang tanpa galat. Contoh kuitansi tidak dibuat sebagai berkas unduhan. |
| Tes | `TransferServicesBoardMigrationTest` (layanan baru terbit di urutan terakhir dengan enam berkas dan riwayatnya, Balik nama dapat diwakilkan dengan berkas kuasa `p7`, slug terpakai dan layanan yang sudah dibuka petugas dibiarkan, ID bebas pertama, tanpa layanan Balik nama, pembatalan hanya atas yang belum diubah), `ServiceLetterTemplatesTest` (bagian dan dialog di halaman, nama pembeli dan penjual, meterai bertanda CONTOH, tujuh penanda, `main.js` dan halaman menautkan berkas yang sama, setiap template berupa `.docx` dan `.pdf` berversi tanpa nama akun), `TransferServicesMigrationTest` disesuaikan (sembilan layanan); uji mutasi 20 dari 20 mutan mati. Pencocokan kata diuji dengan teks persyaratan produksi dari API publik: empat baris kuitansi, satu surat pernyataan, tiga catatan surat kuasa. Peramban: database SQLite rekaan di scratchpad, 1.200 px dan 375 px (tanpa geser ke samping). |

## D-103 · 2027-01-02 · Impor Data Potensi tanpa permintaan panjang

Pemilik mengimpor Data Potensi setahun (`potensi_010_Kota-Kupang_2027-01-01.xlsx`, 95,8 MB, 323.169 kendaraan, penetapan 1 Januari 2027) lewat Dashboard › Pemetaan PKB di produksi, dan panel impor menampilkan "Permintaan gagal (504)." Ini impor setahun pertama di produksi: data 320.264 kendaraan sebelumnya ikut dipindahkan bersama database saat go-live (D-065), dan impor setahun di lokal menggantikan data kecil (28.725 kendaraan), tanpa batas waktu gateway.

| Hal | Keputusan |
|---|---|
| Penyebab | Langkah terakhir, `POST /api/pemetaan/impor/{id}/selesai`, mengerjakan dua pekerjaan berat dalam satu permintaan: menghitung ringkasan dengan `GROUP BY` atas seluruh 323 ribu baris lebar (±60 kolom, KTP dan telepon terenkripsi) dan menghapus 320 ribu baris data lama per 5.000 baris. Database produksi adalah Laravel MySQL *Flex 512 MiB*: tabel kendaraan (lama dan baru) jauh lebih besar daripada memori cache InnoDB-nya, jadi keduanya dibaca dari disk dan butuh beberapa menit, sedangkan gateway produksi memutus permintaan yang belum menjawab dengan `504`. Transaksi langkah itu tidak sempat selesai: `GET /api/public/pemetaan` tetap menunjukkan data 18 Oktober 2026 (320.264 kendaraan), dan baris impor yang gagal tertinggal sebagai impor yang belum selesai. Pengiriman per 1.000 baris sendiri tidak bermasalah. |
| Ringkasan | **Dihitung per bagian** saat baris tiba (`BuildPotentialSummary::count`, dalam transaksi bagian itu): kelompok yang sama ditemukan lagi lewat kolom baru `potential_summaries.kunci` (SHA-1 dari bulan, kecamatan, kelurahan, roda, kelompok, tahun tunggak, jenis, dan hasil kunjungan; unik per impor) lalu dijumlahkan. Hasilnya sama persis dengan hitungan sekaligus (`store()`, kini dipakai untuk menghitung ulang dari kendaraan yang tersimpan). Langkah *selesai* hanya memeriksa, menandai impor selesai, menandai impor lain, dan mencatat log, jadi berjalan seketika. |
| Data lama | **Ditandai dulu, dihapus bertahap.** Kolom baru `potential_imports.dihapus_pada`: memulai impor menandai impor yang belum selesai, menyelesaikan impor menandai semua impor lain, dan *Hapus data* Administrator menandai data yang tampil, semuanya seketika dan dalam satu transaksi, sehingga pergantian data tetap serentak. Impor bertanda tidak pernah tampil (`PotentialImport::current()` melewatinya), dan bagian atau penyelesaian untuknya ditolak `422` "Impor ini dibatalkan karena impor lain dimulai atau datanya dihapus. Mulai impor lagi." `DELETE /api/pemetaan/impor/lama` menghapus barisnya **menurut urutan `id`** (lihat baris *Perbaikan setelah tayang*), membuang impor bertanda yang sudah habis beserta ringkasannya, lalu menjawab `{sisa, tunggu}`. `GET /api/pemetaan/impor` memberi `sisaDataLama`. |
| Dashboard | Halaman Pemetaan PKB menjalankan penghapusan itu sendiri selama `sisaDataLama` lebih dari 0, satu penghapusan sekaligus (`hapusDataLama` di `lib/pemetaan.ts`), dengan keterangan "Menghapus data potensi lama dari server: sekitar N baris tersisa…; biarkan dashboard terbuka sampai baris ini hilang". Halaman tetap bisa dipakai, dan penghapusan dilanjutkan setiap kali halaman dibuka lagi. Jawaban `tunggu` ditunggu 15 detik; permintaan yang gagal sementara (koneksi putus atau `5xx` seperti `504`) dicoba lagi setelah 10, 20, lalu 30 detik, dan baru setelah empat kali gagal tampil pesannya dengan tombol *Lanjutkan*. |
| Alternatif yang tidak dipakai | *Queue worker* Laravel Cloud (butuh pengaturan dan biaya tambahan, dan *Scheduler* pun ditunda pemilik); menaikkan batas waktu (batas gateway tidak diatur aplikasi); menjalankan penghapusan setelah jawaban dikirim (proses bisa dihentikan platform di tengah jalan, tanpa tanda yang bisa dilanjutkan). Langkah-langkah pendek yang digerakkan peramban sama dengan cara pengiriman per 1.000 baris yang sudah terbukti. |
| Produksi saat deploy | Migrasi `add_gradual_import_columns_to_potential_tables` menandai semua impor selain yang tampil, termasuk impor 1 Januari 2027 yang tertinggal, jadi barisnya terhapus bertahap begitu Pemetaan PKB dibuka. Pemilik lalu mengimpor ulang berkas 1 Januari 2027. Impor baru tetap mulai tersembunyi dari portal (D-052). |
| Batas | Selama penghapusan berjalan, tabel kendaraan memuat data lama dan baru sekaligus (di produksi sempat ±924 ribu baris, masih di bawah 5 GiB). Data lama beridentitas tetap tersimpan sampai penghapusan bertahap selesai, dan penghapusan hanya berjalan selama dashboard terbuka; lamanya bergantung pada kecepatan disk database produksi, yang tidak bisa diukur dari lokal. Batas waktu gateway Laravel Cloud tidak dapat dibaca di dokumentasinya (halaman dilindungi pemeriksaan bot); ±8 detik per permintaan dipilih jauh di bawah draf AI yang sudah berjalan 13–21 detik (D-085). Impor dan penghapusan bergantian, jadi impor berikutnya menunda penghapusan data sebelumnya sampai 2 menit setelah bagian terakhirnya. Perkiraan sisa untuk data lama di produksi bisa sedikit lebih besar daripada sebenarnya, karena sebagian barisnya (dugaan ±42 ribu, dari 320.264 + 323.169 − 600.979) sudah terhapus acak oleh cara lama. |
| Perbaikan setelah tayang (2027-01-02) | Impor ulang berkas 1 Januari 2027 berhasil (12.03 WITA), tetapi penghapusan data lama tetap `504` ("Data lama belum selesai dihapus dari server (600.979 baris)"), dan pemilik melaporkan impor juga gagal. **Penyebab:** `DELETE … WHERE potential_import_id = ? LIMIT 1000` berjalan lewat indeks kecamatan/kelurahan (dicek dengan `EXPLAIN` di lokal), sehingga 1.000 baris yang dihapus tersebar acak di halaman data impor itu (±305 MB per 320 ribu baris di lokal; di produksi ±924 ribu baris sekaligus, jauh melebihi memori cache database 512 MiB): hampir setiap baris berarti satu pembacaan disk. Di ujung permintaan `COUNT` atas ±600 ribu baris menambah waktunya, permintaan yang diputus gateway tetap berjalan di server sementara dashboard meminta lagi, dan penghapusan berjalan bersamaan dengan impor di halaman yang sama sehingga keduanya berebut disk. **Perbaikan:** (1) baris satu impor tiba berurutan, jadi `id`-nya berurutan (di lokal rentang `id` persis sama dengan banyak baris); rentang itu dicari sekali (`min(id)`, `max(id)`) saat penghapusan impor dimulai dan disimpan di kolom baru `potential_imports.hapus_dari` dan `hapus_sampai`, lalu setiap kelompok menghapus `id` berikutnya (`WHERE potential_import_id = ? AND id BETWEEN …`, memakai kunci utama), yaitu halaman data yang berdampingan; (2) sisa tidak dihitung lagi dari tabel, melainkan diperkirakan dari `diterima` dan rentang yang belum dilewati (paling banyak `diterima`; bisa sedikit lebih besar daripada sebenarnya bila ada `id` yang terlewat), sehingga ditampilkan "sekitar"; (3) penghapusan menjawab `tunggu: true` tanpa menghapus apa pun selama ada impor yang menerima bagian dalam 120 detik terakhir, atau selama penghapusan lain masih berjalan (`Cache::lock`, 60 detik); (4) satu permintaan paling lama ±8 detik: selalu satu kelompok, lalu tidak memulai kelompok yang diperkirakan selesai melewati 8 detik (waktu berjalan + lama kelompok terakhir); pencarian rentang impor berikutnya juga menunggu permintaan berikutnya; (5) bagian impor yang dikirim lagi setelah jawabannya hilang (mis. `504` padahal sudah tersimpan) diterima tanpa disimpan dua kali, dan dashboard mengirim lagi bagian yang gagal sementara. Impor 1 Januari yang sudah tampil tidak perlu diimpor ulang. |
| Tes | `PotentialImportTest` (17 tes, sejak perbaikan setelah tayang): penghapusan per rentang `id` (2 `id` per kelompok dengan waktu 0 detik: sisa 6 → 4 → 2 → 1 → 0, impor bertanda paling lama dulu, rentang impor berikutnya belum dicari saat waktunya habis, impor tanpa baris langsung dibuang); waktu per permintaan dengan jam aplikasi yang dimajukan 3 detik setiap kelompok (dua kelompok per permintaan untuk batas 9 detik); penghapusan menunggu selama impor menerima bagian (batas 60 detik di tes, tepat di batasnya masih menunggu) dan selama kunci penghapusan dipegang; perkiraan sisa tidak melebihi `diterima` saat `id` bercelah; bagian terakhir yang dikirim lagi diterima tanpa menggandakan kendaraan dan ringkasan, tetapi ditolak setelah impor selesai atau dibatalkan. Uji mutasi perbaikan: 34 dari 34 mutan mati. Peramban (harness dengan `fetch` tiruan): jawaban `tunggu` ditunggu 15 detik, `504` dicoba lagi 10 detik kemudian tanpa pesan, empat kegagalan beruntun memunculkan *Lanjutkan*, dan keterangan hilang di 0. Tes awal D-103 (13 tes): ringkasan bertambah setelah setiap bagian dan sama dengan hitungan sekaligus, termasuk kelompok yang tersebar di dua bagian dan hasil kunjungan bercatatan; impor lama ditandai saat impor selesai, data yang dihapus Administrator ditandai, lalu dihapus lewat `DELETE /impor/lama`; impor yang dibatalkan menolak bagian dan penyelesaian; penghapusan 2 baris sekaligus dan berhenti saat waktunya habis (urutan impor menurut waktu ditandai, impor yang tampil dan yang sedang diterima tidak tersentuh, ringkasan ikut terhapus); migrasi menandai semua impor selain yang tampil. Uji mutasi 27 dari 27 mutan mati. Peramban: harness dashboard hasil build dengan `fetch` tiruan (sisa 323.169 baris, satu jawaban `504`): keterangan sisa, pesan galat, *Lanjutkan*, lalu keterangan hilang di 0. |

## D-104 · 2027-01-02 · Logo final PINTU (B1 Ruang) dan kredit pengembang di kaki halaman

Pemilik mendesain ulang logo PINTU dan menyerahkan paket finalnya (*Logo Final B1 Ruang*: SVG, ikon, dan pedoman merek 18 halaman). Permintaannya: pasang logo itu di seluruh website termasuk favicon dan semua bagian yang masih memakai logo lama, perbarui halaman Design System, dan tambahkan "Development by ELWINLABS" di kaki halaman dengan logo yang mengarah ke https://elwinlabs.dev, tanpa mengubah bagian kaki halaman yang lain.

| Hal | Keputusan |
|---|---|
| Makna logo | Dua busur membingkai ruang kosong yang terbuka ke bawah, dan satu titik membuatnya terbaca sebagai pintu dengan gagangnya. Busur luar menyatukan informasi dan pelayanan, ruang pintu adalah akses warga, titik gagang petunjuk untuk bertindak. Warna Biru PINTU `#2561F5` dan Biru tua `#131D30`. |
| Berkas | Folder baru `public/assets/img/pintu-b1/`, SVG dan favicon disalin apa adanya dari paket pemilik; ikon aplikasi dan `favicon.ico` dibuat dari simbolnya. Nama folder baru dipakai karena gambar tidak diberi `?v=` dan disimpan peramban (D-093): logo berikutnya juga perlu folder baru. Semua berkas logo lama dihapus (masih ada di riwayat git), begitu pula simbol `#logo-pintu`, variabel `--logo-leaf*`, dan gaya `.mark`/`.app-tile`. |
| Susunan yang dipakai | **Ringkas** (simbol + PINTU) di navbar (tinggi 30 px, lebar 116 px), kaki halaman (44 px), Login dan Aktivasi (36 px), dashboard (32 px), dan Ikhtisar. Pedoman memberi logo *lengkap* lebar paling sedikit 600 px di layar, sehingga kaki halaman memakai ringkas; nama instansinya sudah tertulis sebagai teks di bawahnya. Lebar paling sedikit logo ringkas 112 px, dijaga tes. |
| Latar gelap | **Putih seluruhnya** di navbar gelap, kaki halaman mode gelap, dan dashboard mode gelap, sesuai pedoman; berwarna di navbar terang dan latar terang. Ini memperbarui baris *Logo* D-057: logo tetap tidak mengikuti warna tema, tetapi tidak lagi biru di latar gelap. Aksen portal `--accent #2B63F6` tidak diubah. |
| Ikon | Tab peramban: `favicon-16.png`, `favicon-32.png`, `ikon-192.png`, lalu `favicon.svg` (putih di peramban bertema gelap) di semua halaman. Ikon aplikasi (absensi, layar utama ponsel, kartu Aplikasi & Situs): simbol putih di Biru PINTU, simbol dua pertiga bidang. `public/favicon.ico` sebelumnya **berkas kosong**; kini berisi 16, 24, 32, dan 48 px. |
| Aplikasi & Situs | Alamat logo PINTU tersimpan di database, jadi migrasi data `update_pintu_logo_in_agency_apps_table` menggantinya ke `pintu-b1-240.webp`, hanya bila masih logo bawaan. Logo unggahan petugas dibiarkan. |
| Kaki halaman | **Teks, susunan, dan tautan tetap**; hanya gambar logonya yang berganti pada tinggi yang sama, dan satu baris baru di paling bawah: "Development by" dengan logo ELWINLABS (95 × 10 px) yang membuka https://elwinlabs.dev di tab baru (`noopener`). Versi gelap di latar terang, versi terang di mode gelap. Tampil di semua halaman berkaki halaman dan 404. |
| Navbar | Logo baru 21 px lebih lebar. Di layar mulai 1001 px logo tidak menyusut; bila tempatnya kurang, kotak cari yang menjadi ikon (perilaku yang sudah ada). Di layar sampai 350 px tepi navbar 12 px. |
| Ikhtisar | Di ponsel judul pindah ke baris kedua, di bawah logo dan tombol *Perbarui*, agar tidak terjepit logo yang lebih lebar. |
| Design System | Versi 1.1. Bagian *Logo & lambang* ditulis ulang: makna, empat susunan, warna menurut latar, ruang aman (¼ lebar simbol), ikon, ukuran paling kecil layar dan cetak beserta berkasnya, serta lakukan/jangan. Warna logo ditambahkan di bagian *Warna*. Lambang Provinsi NTT tetap ada sebagai bagian sendiri. Dua cacat lama contoh navbar ikut diperbaiki: halaman bisa digeser 18 px ke samping, dan latar contohnya hilang saat efek kaca menyala. |
| Batas | Peramban menyimpan favicon sendiri, jadi ikon lama bisa tampil beberapa waktu. Poster dan video di `docs/` (tidak dilacak git) masih memakai logo lama. |
| Tes | `BrandAssetsTest` (ikon di setiap halaman dan 404, logo kepala dan kaki halaman, kredit pengembang sekali di bawah tautan, setiap gambar yang disebut kode memang ada, ukuran ikon, isi `favicon.ico`, ikon aplikasi absensi, lebar paling sedikit logo, isi Design System), `PintuAppLogoMigrationTest` (hanya logo bawaan, bolak-balik, logo unggahan atau kosong dibiarkan), `ThemeStylesheetTest` dan `PublicAgencyAppControllerTest` disesuaikan; uji mutasi 18 dari 18 mutan mati. Peramban (Edge headless, SQLite sementara): navbar 320–1440 px tanpa geser ke samping, menu ponsel, kaki halaman terang dan gelap, navbar terang, Login, 404, Aplikasi & Situs, Design System terang dan gelap, dashboard terang dan gelap beserta pratinjau Tampilan, dan Ikhtisar. |
