# API PINTU

Semua endpoint ada di `routes/api.php` dan mengembalikan JSON polos (tanpa amplop `data`). Galat berbentuk `{"message": "…"}`, ditambah `errors` (pesan per isian) untuk galat validasi. Data yang dicari lewat alamat tetapi tidak ada dijawab `404` `{"message": "Data tidak ditemukan."}`. Respons dari rute API memakai `Cache-Control: no-store`.

| Metode | Alamat | Akses | Status |
|---|---|---|---|
| `GET` | `/api/health` | anonim | tersedia |
| `GET` | `/api/public/faq` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/keliling` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/jam` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/papan` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/statistik` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/penerimaan` | anonim, hanya baca, parameter `tanggal` atau `bulan` | tersedia |
| `GET` | `/api/public/penerimaan/ringkasan` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/antrean/{kode}` | anonim, hanya baca, kode lacak dari QR tiket | tersedia |
| `GET` | `/api/public/kontak` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/visi-misi` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/profil` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/layanan` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/dokumen` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/berita`, `/api/public/berita/{slug}` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/dokumentasi` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/struktur` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/aplikasi` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/beranda` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/jadwal` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/halaman/{slug}` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/situs` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/pengumuman` | anonim, hanya baca | tersedia |
| `GET` | `/api/public/kuesioner` | anonim, hanya baca | tersedia |
| `POST` | `/api/public/pesan` | anonim, formulir Kontak | tersedia |
| `GET` | `/api/public/pesan/{kode}` | anonim, halaman lacak pesan | tersedia |
| `POST` | `/api/public/pesan/lacak` | anonim, lacak pesan di halaman Kontak | tersedia |
| `POST` | `/api/public/kendaraan` | anonim, cek biaya pajak | tersedia |
| `POST` | `/api/masuk` | halaman Login Pegawai | tersedia |
| `GET` | `/api/sesi` | pegawai login | tersedia |
| `POST` | `/api/keluar` | pegawai login | tersedia |
| `GET`, `POST` | `/api/akun` | Administrator | tersedia |
| `PATCH` | `/api/akun/{id}` | Administrator | tersedia |
| `PUT` | `/api/akun/{id}/status` | Administrator, bukan untuk akun sendiri | tersedia |
| `POST` | `/api/akun/{id}/tautan-aktivasi` | Administrator, bukan untuk akun sendiri | tersedia |
| `GET` | `/api/akun/pegawai-sikap`, `/api/akun/pegawai-sikap/{nip}` | Administrator, pemilih pegawai SIKAP | tersedia |
| `GET`, `POST` | `/api/koleksi/faq` | Administrator, pengelola Tanya Jawab | tersedia |
| `GET`, `PATCH` | `/api/koleksi/faq/{id}` | Administrator, pengelola Tanya Jawab | tersedia |
| `PUT` | `/api/koleksi/faq/urutan` | Administrator, pengelola Tanya Jawab | tersedia |
| `POST` | `/api/koleksi/faq/hapus` | Administrator | tersedia |
| `GET`, `POST` | `/api/koleksi/keliling` | Administrator, pengelola Layanan Luar Kantor (daftar: juga pengelola Jadwal Pemutakhiran) | tersedia |
| `GET`, `PATCH` | `/api/koleksi/keliling/{id}` | Administrator, pengelola Layanan Luar Kantor | tersedia |
| `POST` | `/api/koleksi/keliling/hapus` | Administrator, pengelola Layanan Luar Kantor | tersedia |
| `POST` | `/api/koleksi/keliling/salin-minggu` | Administrator, pengelola Layanan Luar Kantor | tersedia |
| `POST` | `/api/koleksi/keliling/salin-hari` | Administrator, pengelola Layanan Luar Kantor | tersedia |
| `GET` | `/api/koleksi/keliling/urutan-papan` | Administrator, pengelola Layanan Luar Kantor, pengelola Jadwal Pemutakhiran | tersedia |
| `PUT` | `/api/koleksi/keliling/urutan-papan/{tanggal}` | Administrator, pengelola Layanan Luar Kantor | tersedia |
| `GET`, `POST` | `/api/koleksi/lokasi` | Administrator, pengelola Layanan Luar Kantor | tersedia |
| `GET`, `PATCH` | `/api/koleksi/lokasi/{id}` | Administrator, pengelola Layanan Luar Kantor | tersedia |
| `POST` | `/api/koleksi/lokasi/hapus` | Administrator, pengelola Layanan Luar Kantor | tersedia |
| `GET`, `PUT` | `/api/pengaturan/jam` | Administrator, pengelola Jam Pelayanan | tersedia |
| `GET`, `PUT` | `/api/pengaturan/papan` | Administrator, pengelola Papan Layanan | tersedia |
| `GET`, `PUT` | `/api/pengaturan/statistik` | Administrator, pengelola Statistik Layanan | tersedia |
| `GET` | `/api/penerimaan/laporan` | Administrator, pengelola Laporan Penerimaan | tersedia |
| `GET` | `/api/penerimaan/rincian` | Administrator, pengelola Laporan Penerimaan | tersedia |
| `GET` | `/api/penerimaan/loket` | Administrator, pengelola Laporan Penerimaan | tersedia |
| `GET`, `POST` | `/api/penerimaan/impor` | Administrator, pengelola Laporan Penerimaan | tersedia |
| `POST` | `/api/penerimaan/impor/pratinjau` | Administrator, pengelola Laporan Penerimaan | tersedia |
| `PATCH` | `/api/penerimaan/impor/{id}` | Administrator | tersedia |
| `GET`, `POST` | `/api/pemetaan/impor`, `/api/pemetaan/impor/{id}/{baris\|selesai}`, `/api/pemetaan/ringkasan`, `/api/pemetaan/kendaraan`, `/api/pemetaan/kendaraan/{id}` | Administrator, pengelola Pemetaan PKB | tersedia |
| `DELETE` | `/api/pemetaan/impor` | Administrator | tersedia |
| `DELETE` | `/api/pemetaan/impor/lama` | Administrator, pengelola Pemetaan PKB | tersedia |
| `POST` | `/api/penerimaan/impor/hapus` | Administrator, pengelola Laporan Penerimaan | tersedia |
| `GET` | `/api/penerimaan/realisasi`, `/api/penerimaan/realisasi/unduh` | Administrator, pengelola Laporan Penerimaan | tersedia |
| `GET` | `/api/penerimaan/nomoratur` | Administrator, pengelola Laporan Penerimaan | tersedia |
| `PUT` | `/api/penerimaan/target/{tahun}` | Administrator, pengelola Laporan Penerimaan | tersedia |
| `GET` | `/api/antrean/layanan` | Administrator, pengelola Antrean Online | tersedia |
| `PUT` | `/api/antrean/layanan/{id}` | Administrator | tersedia |
| `GET`, `POST` | `/api/antrean/tiket` | Administrator, pengelola Antrean Online | tersedia |
| `POST` | `/api/antrean/tiket/{id}/cetak-ulang`, `/api/antrean/tiket/{id}/batal` | Administrator, pengelola Antrean Online | tersedia |
| `GET` | `/api/antrean/loket`, `/api/antrean/loket/{id}/antrean`, `/api/antrean/cari` | Administrator, pengelola Antrean Online | tersedia |
| `POST`, `PUT`, `DELETE` | `/api/antrean/loket`, `/api/antrean/loket/{id}` | Administrator | tersedia |
| `POST` | `/api/antrean/loket/{id}/panggil`, `/api/antrean/tiket/{id}/{panggil-ulang\|tunda\|selesai}` | Administrator, pengelola Antrean Online | tersedia |
| `GET`, `POST` | `/api/antrean/pos/{pos}`, `/api/antrean/pos/{pos}/tandai`, `/api/antrean/tiket/{id}/{perubahan-data\|urungkan}` | Administrator, pengelola Antrean Online | tersedia |
| `GET` | `/api/antrean/arsip`, `/api/antrean/tiket/{id}`, `/api/antrean/ringkasan`, `/api/antrean/ringkasan/tiket` | Administrator, pengelola Antrean Online | tersedia |
| `DELETE` | `/api/antrean/tiket/{id}` | Administrator | tersedia |
| `GET`, `POST`, `DELETE` | `/api/antrean/layar`, `/api/antrean/layar/{id}` | Administrator | tersedia |
| `GET` | `/api/layar` | layar TV yang dipasang (bearer token) | tersedia |
| `GET` | `/api/ikhtisar` | pemegang tautan Ikhtisar (bearer token) | tersedia |
| `GET`, `POST` | `/api/pengaturan/ikhtisar` | Administrator | tersedia |
| `DELETE` | `/api/pengaturan/ikhtisar/{id}` | Administrator | tersedia |
| `GET`, `PUT` | `/api/pengaturan/kontak` | Administrator, pengelola Kontak & Kanal | tersedia |
| `GET`, `PUT` | `/api/pengaturan/visiMisi` | Administrator, pengelola Visi & Misi | tersedia |
| `GET`, `PUT` | `/api/pengaturan/profil` | Administrator, pengelola Tentang UPTD | tersedia |
| `GET`, `PUT` | `/api/pengaturan/beranda` | Administrator, pengelola Beranda | tersedia |
| `GET`, `PUT` | `/api/pengaturan/keliling` | Administrator, pengelola Layanan Luar Kantor | tersedia |
| `GET` | `/api/pengaturan/situs` | pegawai login | tersedia |
| `PUT` | `/api/pengaturan/situs` | Administrator | tersedia |
| `GET`, `PUT` | `/api/pengaturan/berita` | Administrator, pengelola Berita & Pengumuman | tersedia |
| `GET` | `/api/pengaturan/tema` | pegawai login | tersedia |
| `PUT`, `POST` | `/api/pengaturan/tema`, `/api/pengaturan/tema/pratinjau` | Administrator | tersedia |
| `GET`, `POST` | `/api/pengaturan/tema/riwayat`, `/api/pengaturan/tema/tautan-pratinjau` | Administrator | tersedia |
| `GET` | `/api/pengaturan/kuesioner` | pegawai login | tersedia |
| `PUT` | `/api/pengaturan/kuesioner` | Administrator | tersedia |
| `GET`, `PUT` | `/api/pengaturan/akun` | pegawai login, untuk akunnya sendiri | tersedia |
| `GET` | `/api/kendaraan/{nopol}` | pegawai login | tersedia |
| `POST` | `/api/unggah` | pengelola modul tujuan; foto absensi: semua pegawai | tersedia |
| `GET` | `/api/berkas/{id}` | pengunggah berkas privat, Administrator | tersedia |
| `GET`, `POST` | `/api/koleksi/pesan` | Administrator, pengelola Pesan & Pengaduan | tersedia |
| `GET`, `PATCH` | `/api/koleksi/pesan/{id}` | Administrator, pengelola Pesan & Pengaduan | tersedia |
| `POST` | `/api/koleksi/pesan/hapus` | Administrator | tersedia |
| `GET`, `POST` | `/api/koleksi/layanan` | Administrator, pengelola Persyaratan Layanan (daftar: juga pengelola Jadwal Pemutakhiran) | tersedia |
| `GET`, `PATCH` | `/api/koleksi/layanan/{id}` | Administrator, pengelola Persyaratan Layanan; layanan yang menunggu persetujuan atau terbit hanya Administrator | tersedia |
| `PUT` | `/api/koleksi/layanan/urutan` | Administrator | tersedia |
| `POST` | `/api/koleksi/layanan/hapus` | Administrator | tersedia |
| `GET`, `POST` | `/api/koleksi/dokumen` | Administrator, pengelola Regulasi & Unduhan (daftar: juga pengelola Jadwal Pemutakhiran) | tersedia |
| `GET`, `PATCH` | `/api/koleksi/dokumen/{id}` | Administrator, pengelola Regulasi & Unduhan; dokumen yang menunggu persetujuan atau terbit hanya Administrator | tersedia |
| `POST` | `/api/koleksi/dokumen/hapus` | Administrator | tersedia |
| `GET`, `POST` | `/api/koleksi/berita` | Administrator, pengelola Berita & Pengumuman (daftar: juga pengelola Jadwal Pemutakhiran) | tersedia |
| `GET`, `PATCH` | `/api/koleksi/berita/{id}` | Administrator, pengelola Berita & Pengumuman, termasuk tulisan yang terbit | tersedia |
| `POST` | `/api/koleksi/berita/hapus` | Administrator | tersedia |
| `GET`, `POST` | `/api/koleksi/dokumentasi` | Administrator, pengelola Dokumentasi Kegiatan (daftar: juga pengelola Jadwal Pemutakhiran) | tersedia |
| `GET`, `PATCH` | `/api/koleksi/dokumentasi/{id}` | Administrator, pengelola Dokumentasi Kegiatan, termasuk kegiatan yang terbit | tersedia |
| `POST` | `/api/koleksi/dokumentasi/hapus` | Administrator | tersedia |
| `GET`, `POST` | `/api/koleksi/unit` | Administrator, pengelola Struktur Organisasi | tersedia |
| `GET`, `PATCH` | `/api/koleksi/unit/{id}` | Administrator, pengelola Struktur Organisasi | tersedia |
| `PUT` | `/api/koleksi/unit/urutan` | Administrator, pengelola Struktur Organisasi | tersedia |
| `POST` | `/api/koleksi/unit/hapus` | Administrator, pengelola Struktur Organisasi | tersedia |
| `GET`, `POST` | `/api/koleksi/aplikasi` | Administrator, pengelola Aplikasi & Situs | tersedia |
| `GET`, `PATCH` | `/api/koleksi/aplikasi/{id}` | Administrator, pengelola Aplikasi & Situs | tersedia |
| `PUT` | `/api/koleksi/aplikasi/urutan` | Administrator, pengelola Aplikasi & Situs | tersedia |
| `POST` | `/api/koleksi/aplikasi/hapus` | Administrator, pengelola Aplikasi & Situs | tersedia |
| `GET` | `/api/koleksi/halaman` | Administrator, pengelola Halaman Statis | tersedia |
| `GET`, `PATCH` | `/api/koleksi/halaman/{id}` | Administrator, pengelola Halaman Statis | tersedia |
| `GET` | `/api/koleksi/pemutakhiran` | semua pegawai; daftarnya sebatas modul pengguna, lengkap bagi Administrator dan pengelola Jadwal Pemutakhiran | tersedia |
| `POST` | `/api/koleksi/pemutakhiran` | Administrator, pengelola Jadwal Pemutakhiran | tersedia |
| `GET`, `PATCH` | `/api/koleksi/pemutakhiran/{id}` | baca: juga pengelola modul standar itu; ubah: Administrator, pengelola Jadwal Pemutakhiran | tersedia |
| `PUT` | `/api/koleksi/pemutakhiran/urutan` | Administrator, pengelola Jadwal Pemutakhiran | tersedia |
| `POST` | `/api/koleksi/pemutakhiran/hapus` | Administrator, pengelola Jadwal Pemutakhiran | tersedia |
| `GET` | `/api/pengaturan` | pegawai login | tersedia |
| `GET`, `POST` | `/api/koleksi/penyesuaian` | Administrator, pengelola Jam Pelayanan | tersedia |
| `GET`, `PATCH` | `/api/koleksi/penyesuaian/{id}` | Administrator, pengelola Jam Pelayanan | tersedia |
| `POST` | `/api/koleksi/penyesuaian/hapus` | Administrator, pengelola Jam Pelayanan | tersedia |
| `GET`, `POST` | `/api/absensi/kegiatan` | Administrator | tersedia |
| `GET`, `PATCH` | `/api/absensi/kegiatan/{id}` | Administrator | tersedia |
| `POST` | `/api/absensi/kegiatan/hapus` | Administrator | tersedia |
| `GET` | `/api/absen` | pegawai login | tersedia |
| `POST` | `/api/absen/{id}` | petugas yang ditugaskan di kegiatan itu | tersedia |
| `GET` | `/api/aktivitas` | pegawai login | tersedia |
| — | koleksi dan pengaturan lain di `/api/koleksi/…`, `/api/pengaturan/…` (kontrak dashboard) | pegawai login | belum dibuat, lihat [docs/dashboard.md](dashboard.md#menyambungkan-ke-server-rest-api) |

## Login pegawai (Laravel Sanctum)

Sesi berupa cookie HttpOnly milik Laravel; portal, dashboard, dan API satu origin, jadi tidak ada token di peramban ([D-007](decisions.md#d-007--2026-10-13--login-pegawai-dengan-laravel-sanctum)). Permintaan dianggap berasal dari peramban bila `Referer`/`Origin`-nya host aplikasi sendiri. Permintaan yang mengubah data wajib membawa header `X-XSRF-TOKEN` (isi cookie `XSRF-TOKEN`), yang bisa diperbarui lewat `GET /sanctum/csrf-cookie`.

| Alamat | Permintaan | Respons |
|---|---|---|
| `POST /api/masuk` | `{"nip": "18 digit", "sandi": "…", "ingat": false}` | `200` dengan data sesi. `422` bila isian tidak valid, NIP/sandi salah (pesan sama untuk keduanya), atau akun tidak aktif (hanya setelah sandi benar). `429` bila percobaan melewati 5 per NIP+IP per menit atau 20 per NIP per 15 menit (dihitung sebelum sandi diperiksa, dihapus setelah berhasil masuk), atau 30 permintaan login per IP per menit. `400` bila tidak dikirim dari peramban di origin aplikasi. `419` bila token CSRF tidak cocok. |
| `GET /api/sesi` | — | `200` dengan data sesi; `401` bila belum masuk atau akun sudah tidak aktif (sesinya diakhiri). |
| `POST /api/keluar` | — | `204`; sesi dihapus dan token CSRF diganti. |

Data sesi:

```json
{ "nip": "199001012020121001", "nama": "Maria Bria", "peran": "pegawai", "modul": ["berita", "keliling"], "masuk": "2026-10-13T06:33:17+00:00" }
```

`peran` bernilai `administrator` atau `pegawai`. `modul` berisi modul dashboard yang boleh dikelola (lihat [Modul dashboard](#modul-dashboard)); Administrator selalu mendapat semua modul. `masuk` kosong (`null`) bila waktu login belum tercatat di sesi itu. Rute `/dashboard` memakai sesi yang sama: tamu dialihkan ke `/login?lanjut=dashboard%2F`. Token bearer (`Authorization: Bearer …`) diabaikan.

Aktivasi akun memakai halaman web, bukan API: `GET` dan `POST /aktivasi/{user}?expires=…&kunci=…&signature=…`, dengan tautan dari halaman *Akun Pegawai* di dashboard, `php artisan pintu:create-admin --no-interaction`, atau `php artisan pintu:activation-link`. Tautan yang kedaluwarsa, sudah dipakai, diganti, diubah, atau untuk akun yang tidak lagi `pending` dijawab `410`. Aktivasi yang berhasil dialihkan ke `/login?aktif=1`.

## Manajemen akun (Administrator)

Dipakai halaman *Akun Pegawai* di dashboard ([D-008](decisions.md#d-008--2026-10-13--manajemen-akun-oleh-administrator)). Semua alamat memerlukan sesi login Administrator yang aktif: tamu mendapat `401`, Pegawai UPTD mendapat `403` `{"message": "Hanya Administrator yang dapat mengelola akun."}`. Kata sandi tidak pernah dikirim atau ditampilkan; pemilik akun memilihnya sendiri lewat tautan aktivasi.

Data akun:

```json
{ "id": "01kap…", "nip": "199001012020121001", "nama": "Maria Bria", "surel": "maria@uptd.test", "peran": "pegawai", "status": "active", "modul": ["berita", "keliling"], "dibuat": "2026-10-13T08:00:00+00:00", "diperbarui": "2026-10-13T08:00:00+00:00" }
```

`peran`: `administrator` atau `pegawai`. `status`: `pending` (menunggu aktivasi), `active`, `suspended` (ditangguhkan), atau `deactivated` (dinonaktifkan). `modul`: modul yang ditugaskan, tanpa duplikat dan dalam urutan tetap; untuk Administrator tidak berpengaruh karena Administrator mengelola semua modul. `surel` boleh `null`.

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/akun` | — | `200` daftar semua akun, urut nama. |
| `POST /api/akun` | `{"nip": "18 digit", "nama": "…", "surel": "…" atau null, "peran": "pegawai", "modul": ["berita"]}`; `modul` boleh tidak dikirim; `"sumber": "sikap"` untuk pegawai yang dipilih dari SIKAP (lihat [Pegawai dari SIKAP](#pegawai-dari-sikap)) | `201` `{"akun": {…}, "tautan": "https://…/aktivasi/…", "kedaluwarsa": "…"}`. Akun dibuat `pending`; tautan berlaku 60 menit, sekali pakai, dan tidak bisa diminta lagi. `422` bila NIP bukan 18 digit atau sudah terdaftar, nama kosong, surel tidak valid atau dipakai akun lain, peran tidak dikenal, `modul` bukan daftar, atau ada modul yang tidak dikenal atau sudah dipensiunkan (galat per butir, mis. `modul.1`). Isian lain, seperti `status` atau `password`, diabaikan. |
| `PATCH /api/akun/{id}` | sebagian dari `{"nama", "surel", "peran", "modul"}` | `200` data akun. `modul` mengganti seluruh daftar modul; `[]` mencabut semuanya. NIP, status, dan kata sandi tidak bisa diubah di sini. `422` bila Administrator mengubah peran akunnya sendiri. |
| `PUT /api/akun/{id}/status` | `{"status": "active" \| "suspended" \| "deactivated"}` | `200` data akun. Hanya `active` → `suspended`/`deactivated`, `suspended` → `active`/`deactivated`, dan `pending` → `deactivated`; transisi lain `422`. Akun yang tidak lagi aktif kehilangan perangkat yang diingat dan keluar pada permintaan berikutnya. `403` untuk akun sendiri. |
| `POST /api/akun/{id}/tautan-aktivasi` | — | `201` seperti `POST /api/akun`. Akun menjadi `pending` dengan kata sandi baru yang tidak bisa dipakai: tautan sebelumnya, sesi, dan perangkat yang diingat tidak berlaku lagi. Untuk akun yang sudah aktif ini berarti atur ulang kata sandi; untuk akun yang dinonaktifkan, cara memakainya lagi. `403` untuk akun sendiri. |

Setiap perubahan dicatat di log aplikasi (`account.created`, `account.updated`, `account.status`, `account.activation-link`) dengan ID Administrator yang melakukannya. `account.created` juga mencatat `source`: `sikap` atau `manual`.

### Pegawai dari SIKAP

Dipakai pemilih *Pegawai SIKAP* di formulir *Tambah akun* ([D-075](decisions.md#d-075--2026-10-22--pegawai-dari-sikap-di-tambah-akun)). Aksesnya sama dengan `POST /api/akun`: tamu `401`, Pegawai UPTD `403`. PINTU meneruskan permintaan ke API integrasi SIKAP v1 (`GET {SIKAP_API_BASE_URL}/pegawai` dan `/pegawai/{nip}`) dengan kunci API miliknya sendiri (`Authorization: Bearer`). Kunci itu tidak pernah sampai ke peramban, dan hanya pegawai aktif SIKAP yang muncul.

```json
{ "nip": "199001012020011001", "nama": "Contoh Pegawai", "jabatan": "Pengelola Kepegawaian", "unit": "Subbagian Tata Usaha", "sudahPunyaAkun": false }
```

`jabatan` dan `unit` boleh `null`. Keduanya hanya ditampilkan di pemilih; akun tetap diisi pegawai sendiri ([D-027](decisions.md#d-027--2026-10-14--profil-akun-tersimpan-di-server-nama-dan-surel-mengikuti-akun)). `sudahPunyaAkun` bernilai `true` bila NIP itu sudah punya akun PINTU, apa pun statusnya. Email dan no HP dari SIKAP tidak dipakai di PINTU v1 (D-075): keduanya tidak dikirim ke peramban, tidak disimpan, dan tidak dicatat.

| Alamat | Respons |
|---|---|
| `GET /api/akun/pegawai-sikap?q=…` | `200` `{"pegawai": [P, …], "total": 57}`: paling banyak 20 pegawai urut nama yang nama atau NIP-nya memuat `q`. `total` adalah jumlah semua pegawai yang cocok. `422` bila `q` kurang dari 2 karakter ("Ketik minimal 2 huruf nama atau angka NIP.") atau lebih dari 100 ("Pencarian maksimal 100 karakter."), tanpa menghubungi SIKAP. SIKAP tidak mencatat pencarian. |
| `GET /api/akun/pegawai-sikap/{nip}` | `200` satu pegawai P. `404` `{"message": "Pegawai tidak ditemukan atau tidak aktif di SIKAP."}` bila SIKAP tidak mengenalnya, atau bila NIP bukan 18 digit (tanpa menghubungi SIKAP). SIKAP mencatat setiap pembacaan ini di Log Aktivitasnya (`API_PEGAWAI_READ`), jadi dashboard hanya memanggilnya untuk pegawai yang dipilih. |

Galat yang berlaku untuk keduanya:

- `429` setelah 30 permintaan per menit per Administrator ("Terlalu banyak pencarian pegawai SIKAP. Coba lagi sebentar lagi.").
- `503` dengan pesan bila:
  - SIKAP belum dikonfigurasi: "Pencarian pegawai SIKAP belum dikonfigurasi.";
  - SIKAP menolak kunci (HTTP 401): "Kunci API SIKAP ditolak: tidak valid, sudah dihapus, atau kedaluwarsa. …";
  - kunci tidak punya izin (HTTP 403): "Kunci API SIKAP tidak punya izin membaca data pegawai. …";
  - SIKAP membatasi permintaan (HTTP 429): "SIKAP sedang membatasi permintaan. Coba lagi dalam 40 detik." Selama `Retry-After` (maks. 1 jam) PINTU tidak bertanya lagi;
  - SIKAP tidak terjangkau, lambat, atau jawabannya tidak dikenal: "SIKAP sedang tidak dapat dihubungi. Coba lagi beberapa saat lagi."

**Menyimpan akun dari SIKAP:** `POST /api/akun` dengan `"sumber": "sikap"` mengambil ulang pegawai itu per NIP dari SIKAP setelah validasi lain lulus, lalu memakai nama dari SIKAP. `nama` dari peramban diabaikan dan boleh tidak dikirim. Bila SIKAP tidak mengenal NIP itu, server menjawab `422` `nip` "Pegawai dengan NIP ini tidak ditemukan atau tidak aktif di SIKAP." Bila SIKAP gagal, server menjawab `503` seperti di atas, dan akun tidak dibuat. Tanpa `sumber`, atau dengan `"manual"`, akun diisi manual seperti biasa, misalnya untuk petugas dari luar UPTD ([D-051](decisions.md#d-051--2026-10-15--antrean-online-rencana-dan-keputusan-awal)). `sumber` lain ditolak `422` "Sumber data akun tidak dikenal."

**Konfigurasi dan log:**

- `SIKAP_API_BASE_URL` berupa `https://…/api/v1`. `http://` hanya diterima ke `localhost`, `127.0.0.1`, atau `[::1]` saat `APP_ENV=local` (SIKAP lokal, `npm run dev:api`).
- `SIKAP_API_KEY` adalah kunci "PINTU" dari *Pengaturan Sistem › Integrasi API* SIKAP.
- `SIKAP_API_TIMEOUT_SECONDS` bawaan 8 detik, dengan batas koneksi 3 detik.
- Permintaan tidak mengikuti pengalihan. Permintaan diulang paling banyak dua kali, hanya untuk koneksi terputus atau `502`/`503`/`504`; batas waktu yang terlewati tidak diulang.
- Kegagalan dicatat sebagai `SIKAP API request failed` dengan alasan, status HTTP, dan kode galat SIKAP saja. Kunci, kata pencarian, NIP, email, dan no HP tidak pernah dicatat.

Kode: `app/Support/SikapClient.php`, `app/Actions/CariPegawaiSikap.php`, `app/Actions/AmbilPegawaiSikap.php`, `app/Http/Controllers/Admin/SikapEmployeeController.php`. Tes: `tests/Feature/SikapEmployeeTest.php`. Kontrak SIKAP: `docs/API-INTEGRASI.md` di repository SIKAP.

### Modul dashboard

Kunci modul untuk `modul` ([D-010](decisions.md#d-010--2026-10-13--penugasan-modul-untuk-pegawai-uptd)). Setiap kunci adalah nama koleksi atau pengaturan utama modul itu di dashboard.

| Kunci | Modul | Kunci | Modul |
|---|---|---|---|
| `pesan` | Pesan & Pengaduan | `keliling` | Layanan Luar Kantor (dulu Samsat Keliling) |
| `statistik` | Statistik Layanan | `papan` | Papan Layanan |
| `penerimaan` | Laporan Penerimaan ([D-047](decisions.md#d-047--2026-10-15--laporan-penerimaan-dari-berkas-sts-per-loket)) | `tarif` | Tarif & Simulasi, dipensiunkan ([D-041](decisions.md#d-041--2026-10-14--kalkulator-pkb-dan-cek-biaya-pajak-memakai-mesin-kalkulator-pajak-tarif--simulasi-dipensiunkan)): tidak bisa ditugaskan dan tidak ikut di sesi |
| `berita` | Berita & Pengumuman | `profil` | Tentang UPTD |
| `dokumentasi` | Dokumentasi Kegiatan | `visiMisi` | Visi & Misi |
| `dokumen` | Regulasi & Unduhan | `unit` | Struktur Organisasi |
| `faq` | Tanya Jawab | `kontak` | Kontak & Kanal |
| `layanan` | Persyaratan Layanan | `beranda` | Beranda |
| `jam` | Jam Pelayanan (termasuk koleksi `penyesuaian`) | `halaman` | Halaman Statis |
| | | `pemutakhiran` | Jadwal Pemutakhiran |
| | | `aplikasi` | Aplikasi & Situs ([D-054](decisions.md#d-054--2026-10-17--halaman-aplikasi--situs)) |

Endpoint konten dashboard (`/api/koleksi/…`, `/api/pengaturan/…`) wajib menolak pegawai yang tidak mengelola modul koleksi atau pengaturan itu. `/api/koleksi/faq`, `/api/koleksi/keliling`, `/api/koleksi/penyesuaian`, `/api/koleksi/pesan`, `/api/koleksi/layanan`, `/api/koleksi/halaman`, `/api/koleksi/pemutakhiran`, `/api/pengaturan/jam`, `/api/pengaturan/papan`, `/api/pengaturan/statistik`, `/api/pengaturan/kontak`, `/api/pengaturan/visiMisi`, `/api/pengaturan/profil`, `/api/pengaturan/beranda`, `/api/pengaturan/keliling`, dan `/api/pengaturan/berita` sudah melakukannya; daftar Jadwal Pemutakhiran boleh dibaca semua pegawai, sebatas standar modul mereka, dan Pengaturan Situs, yang bukan milik modul mana pun, boleh dibaca semua pegawai tetapi hanya disimpan Administrator (`/api/pengaturan/situs`), begitu juga status buka-tutup kuesioner (`/api/pengaturan/kuesioner`, D-098).

## Tanya Jawab di dashboard

Dipakai halaman *Tanya Jawab* di dashboard ([D-011](decisions.md#d-011--2026-10-13--tanya-jawab-tersimpan-di-server)), mengikuti kontrak REST di [docs/dashboard.md](dashboard.md#menyambungkan-ke-server-rest-api). Tamu mendapat `401`; pegawai yang tidak mengelola modul `faq` mendapat `403` `{"message": "Modul Tanya Jawab belum ditugaskan kepada Anda."}`. Seperti semua permintaan yang mengubah data, `POST`, `PATCH`, dan `PUT` wajib membawa `X-XSRF-TOKEN`.

Data entri:

```json
{ "id": "01m4…", "pertanyaan": "Apakah pajak tahunan bisa diwakilkan?", "jawaban": "Bisa. Bawa berkas lengkap atas nama pemilik.", "status": "published", "publik": true, "tampil": true, "urutan": 0, "dibuat": "2026-10-13T08:00:00+00:00", "diperbarui": "2026-10-13T08:00:00+00:00" }
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/koleksi/faq` | — | `200` semua entri, urut `urutan` lalu ID. |
| `GET /api/koleksi/faq/{id}` | — | `200` data entri; `404` bila tidak ada. |
| `POST /api/koleksi/faq` | `{"pertanyaan", "jawaban", "status", "publik", "tampil"}`, semuanya wajib | `201` data entri, ditaruh di akhir daftar. `id`, `urutan`, dan isian lain dari klien diabaikan. |
| `PATCH /api/koleksi/faq/{id}` | sebagian dari isian di atas | `200` data entri. Isian yang dikirim diperiksa dengan aturan yang sama. |
| `PUT /api/koleksi/faq/urutan` | `{"ids": ["…"]}` | `204`. Entri yang disebut ditaruh paling depan sesuai urutan daftar, sisanya menyusul dalam urutan semula. `diperbarui` tidak berubah. `422` bila ada ID ganda atau entri yang sudah tidak ada ("Urutan tidak cocok dengan data terbaru. Muat ulang halaman lalu coba lagi."). |
| `POST /api/koleksi/faq/hapus` | `{"ids": ["…"]}` | `204`. Hanya Administrator; Pegawai UPTD mendapat `403` `{"message": "Hanya Administrator yang dapat menghapus tanya jawab. Matikan \"Tampilkan di portal\" untuk menyembunyikannya."}`. ID yang sudah tidak ada dilewati. |

Aturan isian (`422` dengan pesan per isian bila dilanggar): `pertanyaan` maks. 200 dan `jawaban` maks. 800 karakter, tanpa karakter kontrol selain tab, CR, dan LF, dan minimal satu karakter terlihat. Syarat ini sama dengan syarat tampil di [`GET /api/public/faq`](#get-apipublicfaq), jadi entri dari dashboard tidak pernah ditahan di sana. Spasi dan karakter tak terlihat di awal dan akhir dipangkas. `status`: `draft`, `published`, atau `unpublished`. `publik` dan `tampil`: boolean. `ids`: daftar ULID tanpa duplikat, maks. 500.

### `GET /api/aktivitas`

Log aktivitas dashboard di server, terbaru lebih dulu, sebatas modul yang dikelola pengguna (Administrator: semua modul). `?limit=` 1–100, bawaan 50; di luar itu `422`.

```json
[
  { "id": "01m4…", "waktu": "2026-10-13T08:05:00+00:00", "oleh": "Maria Bria", "aksi": "menerbitkan", "modul": "Tanya Jawab", "target": "Apakah pajak tahunan bisa diwakilkan?" }
]
```

`aksi` untuk Tanya Jawab: `menambahkan`, `memperbarui`, `menerbitkan`, `menarik dari portal`, `mengembalikan ke draf`, `mengubah urutan` (target "N entri"), dan `menghapus` (pertanyaannya, atau "N entri"). Perubahan dan catatannya disimpan dalam satu transaksi; penyimpanan tanpa perubahan tidak dicatat. `target` dipendekkan menjadi 120 karakter. Tabel `activities`: `id` (ULID), `user_id`, `module` (kunci modul), `action`, `target`, `created_at`.

Kode: `app/Http/Controllers/Dashboard/`, `app/Http/Requests/Dashboard/`, `app/Policies/FaqPolicy.php`, `app/Rules/FaqText.php`, `app/Actions/RecordActivity.php`, `app/Http/Resources/FaqResource.php`, `app/Http/Resources/ActivityResource.php`. Tes: `tests/Feature/FaqControllerTest.php`, `FaqOrderControllerTest.php`, `FaqDeletionControllerTest.php`, `FaqPolicyTest.php`, `ActivityControllerTest.php`.

## Layanan Luar Kantor di dashboard

Dipakai halaman *Layanan Luar Kantor* di dashboard ([D-013](decisions.md#d-013--2026-10-13--samsat-keliling-tersimpan-di-server-batas-laju-api-publik-300), [D-043](decisions.md#d-043--2026-10-15--layanan-luar-kantor-tiga-unit-samsat-keliling-gerai-tetap-dan-loket-sementara)): Samsat Keliling per tanggal, gerai tetap, dan loket sementara dalam satu koleksi. Tamu mendapat `401`; pegawai yang tidak mengelola modul `keliling` mendapat `403` `{"message": "Modul Layanan Luar Kantor belum ditugaskan kepada Anda."}`. Pengelola Jadwal Pemutakhiran boleh memakai `GET /api/koleksi/keliling` dan `GET /api/koleksi/keliling/urutan-papan` saja.

Data jadwal:

```json
{ "id": "01m4…", "jenis": "keliling", "unit": "01", "nama": "", "tanggalMulai": "2026-10-17", "tanggalSelesai": "2026-10-17", "hari": [6], "mulai": "06:00", "selesai": "09:00", "lokasi": "CFD Eltari", "kecamatan": "Kec. Oebobo", "layanan": "Pajak tahunan", "catatan": "", "aktif": true, "urutan": 0, "dibuat": "2026-10-15T08:00:00+00:00", "diperbarui": "2026-10-15T08:00:00+00:00" }
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/koleksi/keliling` | — | `200` semua jadwal, urut jenis, tanggal mulai, lalu jam. |
| `GET /api/koleksi/keliling/{id}` | — | `200` data jadwal; `404` bila tidak ada. |
| `POST /api/koleksi/keliling` | lihat aturan per jenis di bawah | `201` data jadwal. `id` dan `urutan` dari klien diabaikan. |
| `PATCH /api/koleksi/keliling/{id}` | sebagian dari isian | `200` data jadwal. Jadwal diperiksa utuh: isian yang dikirim di atas isian yang tersimpan. |
| `POST /api/koleksi/keliling/hapus` | `{"ids": ["…"]}` | `204`. ID yang sudah tidak ada dilewati. |
| `POST /api/koleksi/keliling/salin-hari` | `{"dari": "2026-10-19", "ke": ["2026-10-20", "2026-10-21"]}` | `200` daftar salinan ([D-044](decisions.md#d-044--2026-10-15--daftar-lokasi-dan-salin-jadwal-per-hari)): semua jadwal Samsat Keliling bertanggal `dari` disalin ke setiap tanggal `ke` (urut tanggal) dengan `aktif` sama seperti jadwal asalnya. Jadwal yang sudah ada di sana untuk unit, tanggal, jam mulai, dan lokasi yang sama dilewati; `[]` bila tidak ada yang disalin. `422` bila `dari` atau salah satu `ke` bukan tanggal, `ke` kosong, berulang, sama dengan `dari`, atau lebih dari 14 tanggal. |
| `GET /api/koleksi/keliling/urutan-papan` | — | `200` `[{"tanggal": "2026-10-17", "urutan": ["01m4…", "01m5…"]}]`: urutan papan Beranda ([D-053](decisions.md#d-053--2026-10-16--urutan-di-luar-kantor-hari-ini-di-papan-beranda)) mulai hari ini (WITA), urut tanggal. Tanggal tanpa urutan tidak tercantum. |
| `PUT /api/koleksi/keliling/urutan-papan/{tanggal}` | `{"ids": ["…"]}` | `200` `{"tanggal", "urutan"}`: entri yang disebut tampil lebih dulu di papan Beranda pada tanggal itu, sesuai urutan daftar; entri lain hari itu menyusul urut jam. Daftar kosong menghapus urutan tanggal itu (kembali urut jam). Jadwalnya sendiri tidak berubah, dan halaman Jadwal tetap urut jam. `422` bila `tanggal` bukan `YYYY-MM-DD` atau sebelum hari ini (WITA); `ids` tidak dikirim, bukan daftar, lebih dari 200, berulang, atau bukan ULID; atau ada entri yang sudah tidak ada atau tidak dilayani pada tanggal itu (yang belum aktif boleh). |
| `POST /api/koleksi/keliling/salin-minggu` | `{"dari": "2026-10-12"}` (Senin) | `200` daftar salinan: jadwal Samsat Keliling bertanggal Senin–Minggu itu disalin ke hari yang sama minggu berikutnya dengan `aktif` `false`. Jadwal yang sudah ada di sana untuk unit, tanggal, jam mulai, dan lokasi yang sama dilewati; `[]` bila tidak ada yang disalin. `422` bila `dari` bukan tanggal Senin. |

Aturan isian (`422` dengan pesan per isian):

- `jenis` `keliling`, `gerai`, atau `sementara`. `mulai` dan `selesai` berformat `HH:MM`, selesai setelah mulai. `lokasi` maks. 120, `kecamatan` maks. 60, `layanan` maks. 80, dan `catatan` maks. 300 karakter, teks polos tanpa karakter kontrol; `aktif` boolean. Catatan kosong disimpan sebagai `""`.
- **keliling**: `unit` `01`, `02`, atau `03` dan `tanggalMulai` (`YYYY-MM-DD`) wajib. Server mengisi `tanggalSelesai` sama dengan `tanggalMulai`, `hari` dengan hari tanggal itu, dan `nama` kosong.
- **gerai**: `nama` (maks. 120) dan `hari` (daftar 0–6, 0 = Minggu, tanpa pengulangan) wajib; `tanggalMulai` dan `tanggalSelesai` boleh `null`. `unit` selalu `null`.
- **sementara**: `nama`, `hari`, `tanggalMulai`, dan `tanggalSelesai` wajib; selesai tidak sebelum mulai, rentangnya kurang dari 366 hari, dan minimal satu hari terpilih jatuh di antaranya. `unit` selalu `null`.

Log aktivitas memakai aksi `menambahkan`, `memperbarui`, `menghapus`, `menyalin`, dan `mengubah urutan`, dengan target seperti "Samsat Keliling 01 · Sabtu, 2026-10-17 · CFD Eltari", "Samsat Corner · Lippo Plaza Kupang", "3 jadwal Samsat Keliling ke minggu 2026-10-19", "4 jadwal Samsat Keliling dari 2026-10-19", "3 entri papan Beranda 2026-10-17", atau "papan Beranda 2026-10-17 kembali urut jam".

Lokasi yang dikirim saat menambah jadwal, atau saat lokasinya diubah, masuk daftar lokasi bila belum ada (tanpa membedakan huruf besar dan kecil), dengan kecamatan jadwal itu dan log "menambahkan Lokasi …" ([D-044](decisions.md#d-044--2026-10-15--daftar-lokasi-dan-salin-jadwal-per-hari)).

### Daftar lokasi

Pilihan isian Lokasi di halaman *Layanan Luar Kantor* ([D-044](decisions.md#d-044--2026-10-15--daftar-lokasi-dan-salin-jadwal-per-hari)). Tamu mendapat `401`; pegawai yang tidak mengelola modul `keliling` mendapat `403` `{"message": "Modul Layanan Luar Kantor belum ditugaskan kepada Anda."}`.

```json
{ "id": "01m4…", "nama": "CFD Eltari", "kecamatan": "Kec. Oebobo", "urutan": 0, "dibuat": "2026-10-15T08:00:00+00:00", "diperbarui": "2026-10-15T08:00:00+00:00" }
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/koleksi/lokasi` | — | `200` semua lokasi, urut nama. |
| `GET /api/koleksi/lokasi/{id}` | — | `200` data lokasi; `404` bila tidak ada. |
| `POST /api/koleksi/lokasi` | `{"nama", "kecamatan"}` | `201` data lokasi. `422` bila nama (maks. 120) atau kecamatan (maks. 60) kosong, berisi karakter kontrol, atau nama sudah ada di daftar tanpa membedakan huruf besar dan kecil: "Lokasi ini sudah ada di daftar." |
| `PATCH /api/koleksi/lokasi/{id}` | sebagian dari isian di atas | `200` data lokasi. Jadwal yang memakai nama lama tidak ikut berubah. |
| `POST /api/koleksi/lokasi/hapus` | `{"ids": ["…"]}` | `204`. Jadwal yang memakai lokasi itu tidak ikut terhapus. |

Log aktivitas: "menambahkan", "memperbarui", dan "menghapus" dengan target seperti "Lokasi CFD Eltari". Kode: `app/Http/Controllers/Dashboard/ServiceLocationController.php`, `app/Actions/RememberServiceLocation.php`. Tes: `tests/Feature/ServiceLocationControllerTest.php`.

## Jam Pelayanan di dashboard

Dipakai halaman *Jam Pelayanan* di dashboard ([D-014](decisions.md#d-014--2026-10-13--jam-pelayanan-tersimpan-di-server)). Tamu mendapat `401`; pegawai yang tidak mengelola modul `jam` mendapat `403` `{"message": "Modul Jam Pelayanan belum ditugaskan kepada Anda."}`.

Dokumen jam pelayanan (`GET` dan `PUT /api/pengaturan/jam`):

```json
{
  "hari": [{ "hari": 1, "buka": true, "mulai": "08:00", "selesai": "15:00", "catatan": "Berkas s.d. 14.00" }, "… tujuh hari, 0 = Minggu & libur"],
  "batasBerkasMenit": 60,
  "catatan": "Antrean biasanya paling ramai pukul 09.00–11.00.",
  "pemberitahuan": "Perubahan jadwal diumumkan paling lambat H-3."
}
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/pengaturan/jam` | — | `200` dokumen di atas. Sebelum pertama kali disimpan: semua hari tutup, batas 60 menit, catatan kosong. |
| `PUT /api/pengaturan/jam` | dokumen lengkap | `200` dokumen tersimpan: hari urut Senin–Minggu, jam hari tutup dikosongkan, catatan kosong menjadi `""`. `422` bila tidak tepat tujuh hari berbeda, hari buka tanpa jam buka/tutup atau tutup sebelum buka (galat per butir, mis. `hari.1.selesai`), batas berkas di luar 0–240 menit, atau teks lebih panjang dari 100 (catatan hari), 300 (catatan untuk warga), atau 200 (pemberitahuan) karakter. |
| `GET /api/pengaturan` | — | `200` waktu terakhir tiap pengaturan server disimpan, mis. `{"jam": "2026-10-13T08:00:00+00:00"}`; `{}` bila belum ada. Untuk semua pegawai login. |
| `GET /api/koleksi/penyesuaian` | — | `200` semua penyesuaian, urut tanggal. |
| `GET /api/koleksi/penyesuaian/{id}` | — | `200` satu penyesuaian; `404` bila tidak ada. |
| `POST /api/koleksi/penyesuaian` | `{"tanggal": "2026-12-25", "jenis": "tutup" \| "jam-khusus", "mulai", "selesai", "keterangan"}` | `201`. Jam wajib untuk `jam-khusus` (tutup setelah buka) dan dikosongkan untuk `tutup`. `422` bila tanggal sudah punya penyesuaian ("Sudah ada penyesuaian untuk tanggal ini."). |
| `PATCH /api/koleksi/penyesuaian/{id}` | sebagian dari isian di atas | `200`. Jam dibandingkan dengan nilai yang akan tersimpan. |
| `POST /api/koleksi/penyesuaian/hapus` | `{"ids": ["…"]}` | `204`. ID yang sudah tidak ada dilewati. |

Penyimpanan jam dicatat di log aktivitas sebagai "memperbarui Jam Pelayanan" (hanya bila ada perubahan); penyesuaian sebagai "menambahkan/memperbarui/menghapus 2026-12-25 · Hari Raya Natal".

Kode: `app/Http/Controllers/Dashboard/OpeningHoursController.php`, `SettingTimestampController.php`, `ScheduleAdjustment*`, `app/Models/Setting.php`, `app/Models/ScheduleAdjustment.php`, `app/Policies/SettingPolicy.php`, `ScheduleAdjustmentPolicy.php`, `app/Actions/SaveOpeningHours.php`. Tes: `tests/Feature/OpeningHoursControllerTest.php`, `ScheduleAdjustmentControllerTest.php`.

## Papan Layanan di dashboard

Dipakai halaman *Papan Layanan* di dashboard ([D-015](decisions.md#d-015--2026-10-13--papan-layanan-tersimpan-di-server)). Tamu mendapat `401`; pegawai yang tidak mengelola modul `papan` mendapat `403` `{"message": "Modul Papan Layanan belum ditugaskan kepada Anda."}`.

```json
{
  "nomorAntrean": "A-042",
  "layananAntrean": "Loket 1 · Pajak tahunan",
  "waktuTunggu": 18,
  "selisihKemarin": -6,
  "loket": [{ "id": "…", "kode": "L1", "nama": "Pajak tahunan", "status": "buka" }],
  "catatan": "Diperbarui petugas setiap hari kerja.",
  "diperbarui": "2026-10-13T23:45:00+00:00"
}
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/pengaturan/papan` | — | `200` dokumen di atas. Sebelum pertama kali disimpan: isian kosong, `loket` `[]`, `diperbarui` `null`. |
| `PUT /api/pengaturan/papan` | dokumen lengkap; `diperbarui` diabaikan bila dikirim | `200` dokumen tersimpan dengan `diperbarui` dari server. Isi yang sama dengan yang tersimpan tidak mengubah `diperbarui` dan tidak dicatat. `422` bila nomor antrean (maks. 20 karakter) atau loket & layanan (maks. 80) kosong, waktu tunggu di luar 0–600 menit, selisih di luar -600–600, lebih dari 12 loket, loket tanpa kode (maks. 6) atau nama (maks. 40), status selain `buka`, `istirahat`, `tutup`, ID loket ganda, atau catatan lebih dari 150 karakter. |

Penyimpanan tercatat di log aktivitas sebagai "memperbarui Papan Layanan".

Kode: `app/Http/Controllers/Dashboard/ServiceBoardController.php`, `app/Http/Requests/Dashboard/UpdateServiceBoardRequest.php`, `app/Actions/SaveSetting.php`, `app/Models/Setting.php`. Tes: `tests/Feature/ServiceBoardControllerTest.php`.

## Pencarian kendaraan di dashboard

Dipakai *Kalkulator PKB* ([D-041](decisions.md#d-041--2026-10-14--kalkulator-pkb-dan-cek-biaya-pajak-memakai-mesin-kalkulator-pajak-tarif--simulasi-dipensiunkan)). Tamu mendapat `401`; semua pegawai yang login boleh mencari. PINTU meneruskan pencarian ke API data kendaraan (`GET {NJKB_API_BASE_URL}/api/v1/vehicle/{nopol}`, Worker `api-potensi-ntt`) dengan kunci API Data Potensi miliknya sendiri (`Authorization: Bearer`, `NJKB_API_KEY`, semua UPT, [D-076](decisions.md#d-076--2026-10-23--kunci-api-data-potensi-untuk-data-kendaraan-khusus-kota-kupang), [D-077](decisions.md#d-077--2026-10-23--kunci-api-pintu-untuk-semua-upt)). Kunci itu satu-satunya kredensial sejak Cloudflare Access dilepas dari hostname API ([D-078](decisions.md#d-078--2026-10-24--kunci-api-satu-satunya-kredensial-data-kendaraan)) dan tidak pernah sampai ke peramban.

```json
{
  "nopol": "DH1234AB", "nama": "PEMILIK CONTOH", "jenis": "MINIBUS",
  "jatuhTempoStnk": "2027-03-01", "jatuhTempoPajak": "2026-03-01",
  "njkb": 150000000, "njub": 0, "bobot": 1.05, "isiSilinder": 1497, "warnaPlat": "putih", "njkbStatus": "matched"
}
```

| Alamat | Respons |
|---|---|
| `GET /api/kendaraan/{nopol}` | `200` data di atas. `nopol` dinormalisasi (huruf kapital tanpa spasi dan tanda baca); `jenis` adalah klasifikasi BPAD apa adanya; tanggal `YYYY-MM-DD` atau `null`; `warnaPlat` `putih`, `hitam`, `merah`, atau `null` bila tidak tercatat atau tidak didukung (mis. kuning). `njub` nilai jual ubah bentuk dari `potensi.njub` (string desimal Rupiah, mis. `"35000000.00"`), `0` bila tidak ada; NJUB yang ada tetapi rusak (sen bukan nol, negatif, bukan teks angka) menjadikan jawaban `503` seperti jawaban tak dikenal, bukan dihitung `0` ([D-090](decisions.md#d-090--2026-11-04--njub-dari-data-potensi)). `isiSilinder` isi silinder dalam cc (bilangan bulat 1–50.000 dari `vehicle.engine_capacity_cc`), `null` bila tidak ada atau tidak valid; menentukan golongan SWDKLLJ sepeda motor dan mobil barang ([D-089](decisions.md#d-089--2026-11-04--swdkllj-menurut-golongan-jasa-raharja)). `njkbStatus` `not_found` berarti kendaraan dikenal tetapi referensi NJKB-nya tidak: `njkb` `0`, `bobot` mengikuti jenis kendaraan, dan NJKB diisi manual. `404` `{"message": "Data kendaraan tidak ditemukan."}`. `422` bila nomor polisi tidak berbentuk seperti DH 1234 AB (tanpa menghubungi API), bila referensi NJKB belum tersedia, bertentangan, atau perlu diperiksa ("… Isi NJKB secara manual."), atau bila wilayah kendaraan tidak tercakup kunci PINTU karena kunci salah diatur (API `403 region_not_allowed`, [D-077](decisions.md#d-077--2026-10-23--kunci-api-pintu-untuk-semua-upt); dicatat di log): `{"message": "Wilayah kendaraan ini belum tercakup kunci API PINTU. Lengkapi data kendaraan secara manual dan laporkan ke Administrator."}`. `429` setelah 30 pencarian per menit per pegawai. `503` di luar jam layanan BPAD tanpa menghubungi API ([D-042](decisions.md#d-042--2026-10-14--jam-layanan-data-kendaraan-bpad): "Data kendaraan dari BPAD hanya tersedia sampai pukul 21.00 WITA. Coba lagi besok."), atau bila API belum dikonfigurasi (tanpa `NJKB_API_KEY`), menolak (`401`, `403` dengan kode lain), lambat, sibuk (dengan lama tunggu dari `Retry-After`), atau jawabannya tidak dikenal. |

Pencarian tidak dicatat: nomor polisi, nama pemilik, dan nomor rangka tidak masuk database maupun log. Kegagalan mencatat `NJKB API request failed` dengan alasan, ID permintaan, status HTTP, dan kode galat API saja. Jam layanan diatur dengan `NJKB_SERVICE_CLOSES_AT` (bawaan `21:00`) dan `NJKB_SERVICE_OPENS_AT` (kosong selama jam mulai belum diketahui), dalam WITA. Permintaan ke API memakai batas waktu `NJKB_API_TIMEOUT_SECONDS` (bawaan 8 detik), tidak mengikuti pengalihan, dan diulang sekali hanya untuk koneksi terputus atau `502`/`503`/`504`. Setelah `429`, PINTU menunggu sesuai `Retry-After` (maks. 1 jam) sebelum bertanya lagi.

Kode: `app/Actions/LookUpVehicle.php`, `app/Http/Controllers/Dashboard/VehicleController.php`, `config/services.php` (`njkb`). Tes: `tests/Feature/VehicleLookupTest.php`.

## Statistik Layanan di dashboard

Dipakai halaman *Statistik Layanan* di dashboard ([D-018](decisions.md#d-018--2026-10-13--statistik-layanan-tersimpan-di-server-hanya-angka-terverifikasi-yang-terbit)). Tamu mendapat `401`; pegawai yang tidak mengelola modul `statistik` mendapat `403` `{"message": "Modul Statistik Layanan belum ditugaskan kepada Anda."}`.

```json
{
  "status": "terverifikasi", "tahun": "2026", "catatan": "…",
  "set": [{
    "kunci": "transaksi", "label": "Transaksi pelayanan", "sub": "Transaksi pelayanan · UPTD Kota Kupang",
    "judulGrafik": "Transaksi per bulan", "satuan": "transaksi", "tampil": true,
    "tiles": [{ "id": "transaksi-1", "label": "Total transaksi", "nilai": 12480, "satuan": "", "perubahan": 4.2, "naikBaik": true }],
    "seri": [880, 910, 1020, 960, 1040, 1100, 990, 1080, 1150, 1120, 0, 0]
  }]
}
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/pengaturan/statistik` | — | `200` dokumen di atas. Sebelum pertama kali disimpan: tiga kategori dengan label bawaan, semua angka `0`, status `ilustrasi`, dan tahun berjalan (WITA). |
| `PUT /api/pengaturan/statistik` | dokumen lengkap | `200` dokumen tersimpan. Bilangan bulat disimpan sebagai bilangan bulat (`12480.0` menjadi `12480`); isi yang sama dengan yang tersimpan tidak dicatat. `422` bila status selain `ilustrasi` atau `terverifikasi`; tahun bukan 4 angka 19xx/20xx; `set` tidak berisi tepat 3 kategori `transaksi`, `keliling`, `kepuasan` (masing-masing sekali; `penerimaan` bukan lagi kategori sejak [D-055](decisions.md#d-055--2026-10-17--ringkasan-penerimaan-dan-pemetaan-di-dasbor-beranda)); kategori tanpa nama tab (maks. 60 karakter) atau judul grafik (maks. 80); kategori tanpa tepat 4 angka utama atau 12 nilai bulanan; `tampil` tidak berupa benar/salah ("Pilih apakah kategori tampil di portal.", "Pilihan tampil di portal tidak valid.", [D-056](decisions.md#d-056--2026-10-17--kategori-statistik-layanan-bisa-disembunyikan-dari-portal)); angka utama tanpa label (maks. 60); nilai bukan angka; perubahan di luar -1.000–1.000%; nilai bulanan negatif; atau teks berisi karakter kontrol. |

Penyimpanan tercatat di log aktivitas sebagai "memperbarui Statistik Layanan".

Kode: `app/Http/Controllers/Dashboard/StatisticsController.php`, `app/Http/Requests/Dashboard/UpdateStatisticsRequest.php`, `app/Actions/SaveSetting.php`, `app/Models/Setting.php`. Tes: `tests/Feature/StatisticsControllerTest.php`.

## Laporan Penerimaan di dashboard

Dipakai halaman *Laporan Penerimaan* di dashboard ([D-047](decisions.md#d-047--2026-10-15--laporan-penerimaan-dari-berkas-sts-per-loket)). Tamu mendapat `401`; pegawai yang tidak mengelola modul `penerimaan` mendapat `403` `{"message": "Modul Laporan Penerimaan belum ditugaskan kepada Anda."}`. Datanya transaksi dari berkas STS sistem BPAD yang diimpor per loket. Laporan dihitung tanpa identitas wajib pajak; sejak [D-079](decisions.md#d-079--2026-10-24--rincian-penerimaan-per-transaksi) nomor polisi, nama pemilik, RT/RW, dan kolom STS lain hanya disimpan (terenkripsi, kolom `rincian`) untuk transaksi 7 hari terakhir dan hanya dibaca `GET /api/penerimaan/rincian`.

### `GET /api/penerimaan/laporan`

Parameter: `dari` dan `sampai` (`YYYY-MM-DD`, wajib, paling lama 366 hari); saringan opsional berupa daftar nilai yang dipertahankan, `loket[]`, `jenisDaftar[]`, `jenisKendaraan[]`, `kepemilikan[]`, `warnaPlat[]`, `merk[]`, `uptAsal[]`, `kecamatan[]`, dan `kelurahan[]` (maks. 500 nilai, masing-masing maks. 80 karakter); serta `tunggakan` `ada` atau `tidak`.

```json
{
  "dari": "2026-10-14", "sampai": "2026-10-14",
  "ringkasan": {
    "transaksi": 2, "pkb": 600000, "bbn": 0, "dendaPkb": 0, "dendaBbn": 0, "tunggakan": 0, "dendaTunggakan": 0,
    "opsenPkb": 396000, "opsenBbn": 0, "opsenDendaPkb": 0, "opsenDendaBbn": 0, "opsenTunggakan": 0, "opsenDendaTunggakan": 0,
    "jumlah": 996000
  },
  "pembanding": { "dari": "2026-10-13", "sampai": "2026-10-13", "ringkasan": { "transaksi": 1, "…": 0, "jumlah": 498000 } },
  "rincian": {
    "loket": [{ "nilai": "kantor", "nama": "Loket SAMSAT", "transaksi": 2, "pkb": 600000, "…": 0, "jumlah": 996000 }],
    "jenisDaftar": [{ "nilai": "Teliti Ulang / Pengesahan", "transaksi": 2, "…": 0, "jumlah": 996000 }],
    "kelurahan": [{ "nilai": "Oebobo", "kecamatan": "OEBOBO", "transaksi": 2, "…": 0, "jumlah": 996000 }],
    "tanggal": [{ "nilai": "2026-10-14", "transaksi": 2, "…": 0, "jumlah": 996000 }]
  },
  "pilihan": { "loket": [{ "nilai": "kantor", "nama": "Loket SAMSAT" }], "jenisDaftar": ["Teliti Ulang / Pengesahan"], "…": [] },
  "loketBuka": [{ "kunci": "kantor", "nama": "Loket SAMSAT", "jenis": "kantor" }]
}
```

| Bagian | Isi |
|---|---|
| `ringkasan` | Jumlah transaksi dan rupiah setiap komponen STS (PKB, BBNKB, denda PKB dan BBNKB, tunggakan dan dendanya, opsen atas masing-masing) beserta `jumlah`, untuk transaksi yang cocok dengan saringan. Periode tanpa transaksi berisi nol. |
| `pembanding` | Periode pembanding dengan saringan yang sama: untuk satu hari, hari sebelumnya yang berisi transaksi (`null` bila tidak ada); untuk bulan penuh (tanggal 1 sampai akhir bulan, boleh beberapa bulan), bulan-bulan tepat sebelumnya sebanyak itu; untuk rentang lain, hari-hari tepat sebelumnya sebanyak itu. |
| `rincian` | Satu daftar per saringan (`loket`, `jenisDaftar`, `jenisKendaraan`, `kepemilikan`, `warnaPlat`, `merk`, `uptAsal`, `kecamatan`, `kelurahan`) dengan isi seperti `ringkasan`, urut jumlah terbesar, lalu transaksi terbanyak, lalu nilai. `loket` membawa `nama` dari impor terakhir loket itu; `kelurahan` dikelompokkan bersama `kecamatan`-nya. `tanggal` urut tanggal. `kepemilikan` bernilai `pribadi`, `umum`, `pemerintah`, atau `lainnya`; kolom berkas yang kosong bernilai `-`. |
| `pilihan` | Nilai setiap saringan yang ada dalam periode, tanpa memperhitungkan saringan lain, urut abjad; `loket` dengan namanya. |
| `loketBuka` | Hanya untuk laporan satu hari: Loket SAMSAT dan setiap unit Samsat Keliling, gerai tetap, atau loket sementara yang aktif dan terjadwal melayani pada tanggal itu menurut Layanan Luar Kantor. Rentang lebih dari sehari: `[]`. |

`422` per isian: `dari` ("Pilih tanggal awal laporan.", "Tanggal awal laporan tidak valid."), `sampai` ("Pilih tanggal akhir laporan.", "Tanggal akhir laporan tidak valid.", "Tanggal akhir tidak boleh sebelum tanggal awal.", "Rentang laporan paling lama satu tahun."), `tunggakan` ("Saringan tunggakan tidak dikenal."), dan saringan yang bukan daftar, berisi bukan teks, atau terlalu panjang ("Saringan asal UPT tidak valid.", "Saringan merek terlalu panjang.").

### `GET /api/penerimaan/rincian`

Rincian penerimaan ([D-079](decisions.md#d-079--2026-10-24--rincian-penerimaan-per-transaksi)): setiap transaksi satu hari, seperti di berkas STS, untuk tabel *Rincian penerimaan* di dashboard. Portal tidak punya endpoint seperti ini.

| Isian | Keterangan |
|---|---|
| `tanggal` | `YYYY-MM-DD`, wajib, salah satu dari 7 hari terakhir: hari ini (WITA) dan 6 hari sebelumnya, satu-satunya hari yang rinciannya disimpan. |
| saringan | Sama dengan `GET /api/penerimaan/laporan` (`loket[]`, `jenisDaftar[]`, …, `tunggakan`). |

`200` `{ "tanggal", "transaksi": [T], "belumTercatat": 3 }`, transaksi urut kunci loket lalu urutan berkasnya. T = `{ "id", "loket", "namaLoket", "tanggal", "jenisDaftar", "nomoratur", "jnsKend" (JNS_KEND), "merk", "warnaPlat", "uptAsal", "kelurahan", "kecamatan", "tahunTunggakan", "pkb", "bbn", "dendaPkb", "dendaBbn", "tunggakan", "dendaTunggakan", "opsenPkb", "opsenBbn", "opsenDendaPkb", "opsenDendaBbn", "opsenTunggakan", "opsenDendaTunggakan", "jumlah" }` ditambah isi `rincian` sebagai teks apa adanya dari berkas: `nopol`, `nama`, `tipeKendaraan`, `jatuhTempoAwal`, `jatuhTempoAkhir`, `nilaiJual` (mis. `"18000000.00"`), `uptBayar`, `kodeJenisKendaraan`, `jenisKendaraan` (kolom JENIS KENDARAAN, mis. SEPEDA MOTOR PRIBADI), `rt`, `rw`, `ubahBentuk`; sel kosong `null`, dan semuanya `null` bila rincian transaksi itu belum tercatat. `belumTercatat` = transaksi hari itu tanpa rincian (diimpor sebelum D-079). Melihat rincian tidak dicatat di log aktivitas. `422` `tanggal` ("Pilih tanggal rincian.", "Tanggal rincian tidak valid.", "Rincian per transaksi hanya tersedia untuk 7 hari terakhir.") dan pesan saringan seperti laporan.

### Impor berkas STS

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/penerimaan/loket` | — | `200` `[{ "kunci": "kantor", "nama": "Loket SAMSAT", "jenis": "kantor" }, …]`: Loket SAMSAT, Samsat Keliling 01–03 (`keliling-01`…), lalu gerai tetap dan loket sementara di Layanan Luar Kantor menurut nama, sekali per nama dan termasuk yang nonaktif (`gerai:samsat-corner`, `sementara:pameran-pembangunan`). |
| `GET /api/penerimaan/impor` | — | `200` semua impor, terbaru lebih dulu: `[{ "id", "loket", "namaLoket", "namaBerkas", "tanggalAwal", "tanggalAkhir", "jumlahTransaksi", "jumlahDilewati", "total", "tampil", "oleh", "dibuat" }]`. `jumlahTransaksi` dan `total` hanya transaksi yang ditambahkan impor itu; `tampil` menyatakan impor ini masuk halaman Laporan Penerimaan portal. |
| `POST /api/penerimaan/impor/pratinjau` | `multipart/form-data`: `berkas` (berkas STS .xls, .htm, atau .html, maks. 10 MB) dan `loket` (kunci dari daftar loket) | `200` `{ "loket": { "kunci", "nama", "jenis" }, "namaBerkas", "berkas": R, "baru": R, "dilewati": 2, "dilengkapi": 0 }` dengan R = `{ "tanggalAwal", "tanggalAkhir", "transaksi", "jumlah", "jenisDaftar": [{ "nilai", "transaksi", "jumlah" }] }` untuk seluruh berkas dan untuk transaksi yang belum pernah diimpor (tanggal `null` bila tidak ada). `dilengkapi`: transaksi yang dilewati tetapi diimpor sebelum nomoratur dicatat ([D-071](decisions.md#d-071--2026-10-21--nomoratur-skpd-dari-berkas-sts)) atau, bila bertanggal 7 hari terakhir, sebelum rinciannya dicatat ([D-079](decisions.md#d-079--2026-10-24--rincian-penerimaan-per-transaksi)); yang kosong akan diisi dari berkas ini. Tidak menyimpan apa pun. |
| `POST /api/penerimaan/impor` | sama dengan pratinjau | `201` impor seperti di daftar. Hanya transaksi yang belum pernah diimpor yang disimpan; transaksi yang sudah ada tetapi belum bernomoratur, atau bertanggal 7 hari terakhir tanpa rincian, dilengkapi dari berkas tanpa menimpa nomoratur dan rincian yang sudah tercatat (D-071, D-079). Transaksi baru menyimpan rinciannya hanya bila bertanggal 7 hari terakhir, dan setiap impor mengosongkan rincian transaksi yang lebih lama (`ClearRevenueDetails`; juga perintah `pintu:clear-revenue-details`, terjadwal 00.05 WITA bila Scheduler dinyalakan); angka, nomoratur, dan laporan tidak berubah. Berkas yang hanya melengkapi menjawab `200` `{"dilengkapi": 7318}` tanpa impor baru. Pelengkapan tercatat di log aktivitas tanpa data pribadi ("melengkapi nomoratur STS Loket SAMSAT 2026-09-01 s.d. 2026-09-30 · 7318 transaksi", "melengkapi rincian …", atau "melengkapi nomoratur dan rincian …"). `422` `berkas` "Semua transaksi di berkas ini sudah pernah diimpor." bila tidak ada yang baru maupun yang dilengkapi. |
| `PATCH /api/penerimaan/impor/{id}` | `{"tampil": true}` atau `false` | `200` impor seperti di daftar ([D-048](decisions.md#d-048--2026-10-15--halaman-portal-laporan-penerimaan)). Hanya Administrator: pegawai lain mendapat `403` `{"message": "Hanya Administrator yang dapat menampilkan laporan penerimaan di portal."}`. Tercatat di log aktivitas sebagai "menampilkan STS Loket SAMSAT 2026-10-14 di portal" atau "menyembunyikan … dari portal"; mengirim nilai yang sama tidak mengubah dan tidak mencatat apa pun. `422` `tampil` "Pilih apakah impor ini tampil di portal." bila kosong atau bukan boolean; `404` bila impor tidak ada. |
| `POST /api/penerimaan/impor/hapus` | `{"ids": ["…"]}` | `204`; transaksi impor itu ikut terhapus. Impor yang sudah tidak ada dilewati. |

`422` lain untuk pratinjau dan impor: `loket` ("Pilih loket asal berkas ini.", "Loket tidak dikenal.") dan `berkas` ("Pilih berkas STS yang akan diimpor.", "Berkas gagal diunggah. Ukurannya mungkin melebihi batas server.", "Ukuran berkas maksimal 10 MB.", "Pilih berkas STS berformat .xls hasil ekspor sistem BPAD.", "Berkas ini bukan laporan STS dari sistem BPAD: susunan kolomnya tidak dikenali.", "Berkas tidak berisi transaksi.", serta pesan per baris seperti "Baris 4: jumlah tidak sama dengan rinciannya.", "Baris 4: nilai pkb \"12.5\" bukan angka rupiah bulat.", "Baris 4: tanggal validasi \"14-10-2026\" tidak dikenali.", "Baris 3: ada 35 kolom, seharusnya 36.", dan "Baris 4: nomoratur \"12345678\" bukan nomor SKPD 7 digit."). Nomor baris dihitung dari awal tabel, termasuk dua baris judul; baris tanpa isi dilewati, dan kolom teks yang kosong disimpan sebagai `-`. Berkas yang bukan UTF-8 dibaca sebagai Windows-1252. Pratinjau dan impor berbagi batas 30 unggahan per menit per pegawai (`429` "Terlalu banyak unggahan. Coba lagi sebentar lagi."). Batas unggah PHP server (`upload_max_filesize`, `post_max_size`) harus sedikitnya 10 MB agar berkas bulanan diterima; bila lebih kecil, berkas besar ditolak sebelum sampai ke aplikasi.

Transaksi yang sama dikenali dari sidik HMAC-SHA256 (dengan `APP_KEY`) atas nomor polisi, tanggal validasi, jenis daftar, dan jumlah; nomor polisinya sendiri hanya disimpan terenkripsi di `rincian` selama 7 hari (D-079). Impor tercatat di log aktivitas sebagai "mengimpor STS Loket SAMSAT 2026-10-14 · 320 transaksi" dan penghapusan sebagai "menghapus STS Loket SAMSAT 2026-10-14".

### Realisasi target (Form I)

Halaman *Realisasi Target* ([D-068](decisions.md#d-068--2026-10-19--realisasi-target-penerimaan-form-i)): realisasi gabungan semua loket per jenis penerimaan Form I terhadap target tahunan, atau Form I.I Kota Kupang ([D-101](decisions.md#d-101--2026-11-23--realisasi-penerimaan-kota-kupang-form-ii)): hanya transaksi yang kolom UPT ASAL-nya `Kota Kupang`, terhadap target yang sama dengan saldo awalnya sendiri. Angkanya dari kolom STS `pkb`, `tunggakan`, `bbn`, `denda_pkb`, `denda_tunggakan`, dan `denda_bbn` (tanpa opsen), menurut tanggal validasi, dari semua impor (tidak bergantung pada `tampil`).

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/penerimaan/realisasi?bulan=2026-10&sampai=2026-10-07&cakupan=kota-kupang` | `bulan` `YYYY-MM`, 2000-01 sampai 2099-12; `sampai` opsional `YYYY-MM-DD` di dalam bulan itu ([D-070](decisions.md#d-070--2026-10-19--form-i-sampai-tanggal-tertentu)): kolom bulan ini hanya sampai tanggal itu (termasuk); `cakupan` opsional `gabungan` (bawaan, Form I) atau `kota-kupang` (Form I.I) | `200` `{ "cakupan", "tahun", "bulan", "sampai" (tanggal batas atau `null` untuk sebulan penuh), "tersedia", "saldoKosong", "sampaiTanggal", "loket": [{ "nilai", "nama", "transaksi", "jumlah", "sampaiTanggal" }], "baris": [B], "target": T }`. `baris` berisi 11 baris Form I berurutan, B = `{ "jenis", "no", "uraian", "baris", "target", "lalu", "ini", "sampaiIni", "persen" }`: `jenis` `rincian`, `subjumlah` (JUMLAH PKB, JUMLAH DENDA PKB), `jumlah` (JUMLAH PAJAK, Jumlah Pendapatan Denda Pajak), atau `total`; `baris` banyak baris yang dicakup sel nomor dan target (2 pada PKB dan Pendapatan Denda PKB, 0 pada baris di bawahnya, selain itu 1) dan `target` `null` pada baris yang tercakup; `lalu` = saldo awal ditambah transaksi STS sejak bulan sesudah saldo awal (tanpa saldo awal: sejak Januari) sampai akhir bulan lalu; `persen` = `sampaiIni` ÷ target × 100 (4 desimal), `null` pada rincian bertarget bersama atau bila targetnya nol. `loket` hanya loket bertransaksi pada bulan itu, jumlah terbesar dulu, dengan `jumlah` enam komponen tanpa opsen dan tanggal transaksi terakhirnya; `sampaiTanggal` tanggal terakhir semua loket (`null` bila belum ada). `tersedia` `false` (dengan `loket` dan `baris` kosong) bila saldo awal mencakup bulan itu. Form I.I menghitung `lalu`, `ini`, dan `loket` dari transaksi ber-UPT asal Kota Kupang saja, dengan saldo awal Kota Kupang; `saldoKosong` `true` (dengan `loket` dan `baris` kosong) bila tahun itu punya saldo awal tetapi saldo Kota Kupang-nya belum diisi, dan selalu `false` untuk Form I. `target` `null` bila tahun itu belum bertarget (kolom target berisi 0, `persen` `null`); selain itu seperti respons `PUT`. `422` `bulan` "Pilih bulan laporan." atau "Bulan laporan tidak valid."; `sampai` "Tanggal batas laporan tidak valid." atau "Tanggal batas harus di dalam bulan laporan."; `cakupan` "Pilih realisasi Gabungan atau Kota Kupang." |
| `GET /api/penerimaan/realisasi/unduh?bulan=2026-10` | sama, termasuk `sampai` dan `cakupan` | `200` berkas `realisasi-penerimaan-2026-10.xlsx` (Form I.I: `realisasi-penerimaan-kota-kupang-2026-10.xlsx`, lembar "Form I.I" dengan "Form I.I" di kanan atas tanpa GABUNGAN, dan kepala "REALISASI PENERIMAAN KOTA KUPANG"), atau `realisasi-penerimaan-2026-10-sd-07.xlsx` dengan baris judul "KEADAAN S/D 7 OKTOBER 2026" di bawah tahun bila `sampai` diisi (lembar "Form I": judul, GABUNGAN dan Form. I, kepala bertingkat, nomor kolom 1–7, baris seperti `baris`, nol ditulis "-", persen `0.00%`, A4 mendatar). `422` `bulan` "Realisasi bulan ini tercatat dalam saldo awal, jadi tidak ada laporan per bulannya." atau `cakupan` "Isi saldo awal Kota Kupang di Target lebih dulu." (Form I.I dengan `saldoKosong`) |
| `PUT /api/penerimaan/target/{tahun}` | `{ "target": { "pkb", "bbn", "dendaPkb", "dendaBbn" }, "saldoAwal": null }` atau `"saldoAwal": { "sampaiBulan": 1–12, "pkb", "tunggakan", "bbn", "dendaPkb", "dendaTunggakan", "dendaBbn", "kotaKupang": { "pkb", "tunggakan", "bbn", "dendaPkb", "dendaTunggakan", "dendaBbn" } }` (saldo Form I.I untuk bulan yang sama, wajib bersama saldo awal, D-101); rupiah bulat 0–999.999.999.999.999. Target PKB dan denda PKB termasuk tunggakannya | `201` saat target tahun itu pertama kali disimpan, sesudahnya `200`: T = `{ "tahun", "pkb", "bbn", "dendaPkb", "dendaBbn", "saldoAwal", "diperbarui", "oleh" }`. Semua pengelola modul boleh menyimpan (`RevenueImportPolicy::updateTargets`). Tahun di luar 2000–2099: `404`. Tercatat di log aktivitas sebagai "memperbarui Target penerimaan 2026"; isi yang sama tidak mengubah dan tidak mencatat apa pun. `saldoAwal: null` menghapus saldo awal. `422`: `target` "Isi target penerimaan.", `target.pkb` "Isi target PKB.", "Target PKB tidak boleh negatif.", "Target PKB harus berupa angka rupiah tanpa desimal.", "Target PKB terlalu besar." (begitu pula BBNKB, denda PKB, denda BBNKB), `saldoAwal` "Pilih apakah ada saldo awal." (kuncinya wajib ada, boleh `null`), `saldoAwal.sampaiBulan` "Pilih bulan terakhir yang tercakup saldo awal." atau "Bulan saldo awal tidak valid.", dan `saldoAwal.tunggakan` "Isi saldo awal PKB tunggakan." (begitu pula pesan negatif, desimal, dan terlalu besar untuk setiap saldo), `saldoAwal.kotaKupang` "Isi saldo awal Kota Kupang." atau "Saldo awal Kota Kupang tidak valid.", dan `saldoAwal.kotaKupang.tunggakan` "Isi saldo awal PKB tunggakan Kota Kupang." (begitu pula pesan lain dengan "Kota Kupang" di belakang nama angkanya). Di respons, `saldoAwal.kotaKupang` `null` untuk tahun yang disimpan sebelum D-101. |

### Nomoratur SKPD

Halaman *Nomoratur* ([D-071](decisions.md#d-071--2026-10-21--nomoratur-skpd-dari-berkas-sts)): pemakaian nomoratur SKPD per loket dan per hari dari kolom NOMORATOR berkas STS, disimpan 7 digit dengan nol di depannya.

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/penerimaan/nomoratur?dari=2026-10-14&sampai=2026-10-14` | `dari` dan `sampai` `YYYY-MM-DD` (maks. 31 hari); `loket` opsional (kunci loket) | `200` `{ "dari", "sampai", "batasTerlewat": 50, "ringkasan": J & { "terlewat", "ganda" }, "loket": [L], "ganda": [{ "nomor", "kali", "pemakaian": [{ "loket", "tanggal", "jenisDaftar" }] }] }` dengan J = `{ "lembar" (nomor berbeda), "transaksi" (bernomoratur), "tanpaNomoratur" (disimpan "-"), "belumTercatat" (impor sebelum D-071) }`; L = J & `{ "nilai", "nama", "terlewat" (jumlah nomor), "ganda" (nomor loket itu yang dipakai lebih dari sekali dalam periode), "hari": [J & { "tanggal", "rentang": [{ "awal", "akhir", "lembar" }], "terlewat": [{ "awal", "akhir", "jumlah" }], "ganda": ["0000106"] }] }`. Loket urut lembar terbanyak lalu nama; hari urut tanggal; nomor ganda urut nomor, pemakaiannya urut tanggal. Nomor terlewat hanya di antara dua rentang yang berjarak paling banyak `batasTerlewat` nomor. `422` `dari` ("Pilih tanggal awal laporan.", "Tanggal awal laporan tidak valid."), `sampai` ("Pilih tanggal akhir laporan.", "Tanggal akhir laporan tidak valid.", "Tanggal akhir tidak boleh sebelum tanggal awal.", "Laporan nomoratur paling lama 31 hari."), `loket` ("Loket tidak valid."). |

### Tabel

| Tabel | Kolom |
|---|---|
| `revenue_targets` | `id`, `tahun` (unik), `target_pkb`, `target_bbn`, `target_denda_pkb`, `target_denda_bbn`, `saldo_sampai_bulan` (`null` bila tanpa saldo awal), `saldo_pkb`, `saldo_tunggakan`, `saldo_bbn`, `saldo_denda_pkb`, `saldo_denda_tunggakan`, `saldo_denda_bbn`, `saldo_kota_*` (enam saldo Form I.I yang sama, `null` bila belum diisi, D-101), `user_id` penyimpan terakhir (dikosongkan bila akun dihapus), waktu dibuat dan diubah (D-068) |
| `revenue_imports` | `id` (ULID), `loket`, `nama_loket`, `nama_berkas`, `tanggal_awal`, `tanggal_akhir`, `jumlah_transaksi`, `jumlah_dilewati`, `total`, `tampil` (bawaan `false`), `user_id` (dikosongkan bila akun dihapus), waktu dibuat dan diubah |
| `revenue_transactions` | `id`, `revenue_import_id` (terhapus bersama impornya), `loket`, `tanggal`, `jenis_daftar`, `jenis_kendaraan`, `kepemilikan`, `merk`, `warna_plat`, `upt_asal`, `kecamatan`, `kelurahan`, `nomoratur` (7 digit, `-` bila tanpa SKPD, `null` untuk impor sebelum D-071), `tahun_tunggakan`, dua belas komponen rupiah dan `jumlah` (bilangan bulat), `sidik` (unik); indeks `tanggal, loket` |

Kode: `app/Actions/ReadStsFile.php`, `app/Actions/ImportRevenue.php`, `app/Actions/BuildRevenueReport.php`, `app/Actions/BuildRevenueRealization.php`, `app/Enums/RealizationScope.php`, `app/Actions/WriteRevenueRealizationWorkbook.php`, `app/Actions/BuildFormNumberReport.php`, `app/Http/Controllers/Dashboard/FormNumberReportController.php`, `app/Actions/ListRevenueCounters.php`, `app/Http/Controllers/Dashboard/Revenue*`, `app/Http/Requests/Dashboard/*Revenue*`, `app/Http/Resources/RevenueImportResource.php`, `app/Http/Resources/RevenueTargetResource.php`, `app/Models/RevenueImport.php`, `app/Models/RevenueTransaction.php`, `app/Models/RevenueTarget.php`, `app/Policies/RevenueImportPolicy.php`. Tes: `tests/Feature/RevenueImportControllerTest.php`, `tests/Feature/RevenueReportControllerTest.php`, `tests/Feature/RevenueRealizationControllerTest.php`, `tests/Feature/RevenueTargetControllerTest.php`, `tests/Feature/FormNumberReportControllerTest.php`, dengan berkas STS buatan dari `tests/Support/StsReport.php`.

## Pemetaan PKB di dashboard

Modul `pemetaan` ([D-052](decisions.md#d-052--2026-10-16--pemetaan-pkb-dari-berkas-data-potensi)), halaman `#/pemetaan`. Kebijakan `PotentialImportPolicy`: membaca (termasuk identitas wajib pajak) dan mengimpor untuk Administrator dan pengelola modul ("Modul Pemetaan PKB belum ditugaskan kepada Anda."); menghapus data khusus Administrator ("Hanya Administrator yang dapat menghapus data potensi PKB.").

Berkas Data Potensi dibaca di peramban: tabel HTML berakhiran .xls (43 kolom: NOPOL … PETUGAS DTD) atau buku kerja .xlsx ([D-064](decisions.md#d-064--2026-10-18--buku-kerja-data-potensi-xlsx-untuk-pemetaan-pkb)). Kolomnya disusun menurut judul menjadi 53 kolom: ke-43 kolom .xls, lalu KODE UPT, KODE KEC, TARIF, TOTAL, POKOK PAJAK NOR, DENDA BERJALAN NOR, POKOK TUNGGAK NOR, DENDA TUNGGAK NOR, TOTAL NOR, dan DITARIK PADA. STS KENDARAAN dibaca sebagai STS KENDARAAN DTD, dan kolom yang tidak ada di berkas dikirim kosong. Barisnya dikirim per bagian:

| Permintaan | Isi | Hasil |
|---|---|---|
| `GET /api/pemetaan/impor` | — | `200` `{impor, sisaDataLama}`: impor yang sedang ditampilkan (yang selesai paling akhir dan tidak ditandai untuk dihapus) `{id, berkas, jumlah, diterima, tanggalPenetapan, diimporOleh, dimulai, selesai, tampil}`, atau `null`. `tampil`: angka gabungannya tampil di portal. `sisaDataLama`: perkiraan baris kendaraan dari impor yang sudah digantikan, dibuang, atau dihapus yang belum terhapus, tanpa menghitung tabel (banyak baris yang diterima impor itu, lalu rentang `id` yang belum dilewati; tidak pernah melebihi banyak baris yang diterima) ([D-103](decisions.md#d-103--2027-01-02--impor-data-potensi-tanpa-permintaan-panjang)). |
| `PATCH /api/pemetaan/impor` | `{"tampil": true\|false}` | `200` impor. Khusus Administrator ("Hanya Administrator yang dapat menampilkan pemetaan PKB di portal."); `422` "Pilih apakah pemetaan tampil di portal." bila bukan boolean; `404` "Belum ada data potensi PKB.". Hanya mengubah impor yang sedang ditampilkan; dicatat di log aktivitas ("menampilkan … di portal", "menyembunyikan … dari portal") hanya bila berubah. Impor baru selalu mulai `tampil: false`. |
| `POST /api/pemetaan/impor` | `{"berkas", "kolom": [53 judul kolom], "jumlah"}` | `201` `{impor, barisPerBagian: 1000}`. Impor lain yang belum selesai ditandai untuk dihapus (barisnya dihapus lewat `DELETE /api/pemetaan/impor/lama`). `422` bila judul kolom tidak persis sama ("Berkas ini bukan Data Potensi dari sistem BPAD: susunan kolomnya tidak dikenali.") atau `jumlah` di luar 1–2.000.000. |
| `POST /api/pemetaan/impor/{id}/baris` | `{"mulai": letak baris pertama (0 untuk baris pertama berkas), "baris": [[53 teks], …]}`, maks. 1.000 baris | `200` `{diterima, jumlah}`; kendaraan bagian itu langsung ditambahkan ke tabel ringkasan. Bagian yang berakhir tepat di baris terakhir yang sudah diterima (dikirim lagi setelah jawabannya hilang, mis. `504`) dijawab `200` tanpa disimpan lagi. Ditolak bila impornya sudah selesai atau dibatalkan ("Impor ini dibatalkan karena impor lain dimulai atau datanya dihapus. Mulai impor lagi."). Bagian harus berurutan ("Bagian berkas tidak berurutan: berikutnya baris N."), tidak melebihi `jumlah`, dan setiap baris berisi 53 teks ("Baris N tidak berisi 53 kolom seperti berkas Data Potensi.", "Baris N tidak bisa dibaca."). Angka bertitik ribuan dibaca sebagai rupiah; TARIF berupa pecahan seperti `0.012`; tanggal hanya `YYYY-MM-DD`; DITARIK PADA hanya `YYYY-MM-DDTHH:MM:SS` (pecahan detik dan `Z` boleh), dibaca sebagai UTC. Nilai lain menjadi kosong, dan teks yang terlalu panjang dipotong. KTP dan telepon dienkripsi. |
| `POST /api/pemetaan/impor/{id}/selesai` | — | `200` impor. Ditolak bila belum semua baris diterima ("Baru N dari M baris yang diterima."), sudah selesai, atau dibatalkan. Impor langsung menggantikan data sebelumnya; impor lain ditandai untuk dihapus dalam transaksi yang sama, dan dicatat di log aktivitas ("mengimpor Data potensi PKB penetapan 16 Okt 2026 (28.725 kendaraan)"). Menjawab seketika: ringkasan sudah dihitung per bagian. |
| `DELETE /api/pemetaan/impor` | — | `204`; data yang ditampilkan langsung hilang dari dashboard dan portal (log "menghapus") dan barisnya dihapus lewat `DELETE /api/pemetaan/impor/lama`. `404` bila belum ada. |
| `DELETE /api/pemetaan/impor/lama` | — | `200` `{sisa, tunggu}`: menghapus baris impor yang sudah digantikan, dibuang, atau dihapus (yang paling lama ditandai dulu) menurut urutan `id`, 1.000 `id` per kelompok: rentang `id` impor dicari sekali dan disimpan (`hapus_dari`, `hapus_sampai`). Satu permintaan selalu mengerjakan satu kelompok, lalu tidak memulai kelompok yang diperkirakan selesai setelah 8 detik, agar tidak melewati batas waktu gateway (`504`); impor yang rentangnya habis dibuang beserta ringkasannya. `sisa`: perkiraan seperti `sisaDataLama`; dashboard mengulanginya sampai 0. `tunggu: true`: tidak ada yang dihapus karena ada impor yang menerima bagian dalam 120 detik terakhir atau penghapusan lain sedang berjalan; dashboard bertanya lagi 15 detik kemudian. Tanpa log aktivitas (penggantian dan penghapusannya sudah dicatat). |
| `GET /api/pemetaan/kolom` | — | `200` `{sasaran: [...], wilayah: [...]}`: kolom yang tampil di tabel pemetaan, berurutan. Sebelum diatur: `wilayah` = kendaraan, rodaDua, rodaTiga, rodaEmpat, taat, belumBayar, menunggak, persenMenunggak, tagihan; `sasaran` = pemilik, telepon, kendaraan, kepatuhan, tagihan. |
| `PUT /api/pemetaan/kolom` | `{"wilayah": [...], "sasaran": [...]}` | `200` kolom tersimpan (urutan mengikuti urutan baku tabel). Khusus Administrator ("Hanya Administrator yang dapat mengatur kolom tabel pemetaan PKB."). `wilayah` dari kunci tabel wilayah (lihat `GET /api/public/pemetaan`), `sasaran` dari `pemilik`, `telepon`, `kendaraan`, `kecamatan`, `kepatuhan`, `lamaTunggakan`, `pokokPajak`, `tunggakan`, `tagihan`, `kunjungan`; masing-masing sedikitnya satu ("Pilih sedikitnya satu kolom untuk …"), tidak dikenal ("Kolom … tidak dikenal.") atau berulang ("Kolom … dipilih lebih dari sekali.") ditolak `422`. Tersimpan sebagai pengaturan `pemetaan` dan dicatat di log aktivitas ("memperbarui Pemetaan PKB") bila berubah. Kolom `wilayah` juga dipakai tabel portal. |
| `GET /api/pemetaan/ringkasan?bulan=` | bulan jatuh tempo 1–12, opsional | `200` `{impor, bulanDipilih, jumlah, kecamatan: [{kunci, nama, …angka, kelurahan: [{nama, …angka}]}], tunggakan: [{tahun, kendaraan, pokokTunggak, dendaTunggak}], jenis: [{jenis, roda, kendaraan}], kunjungan: [{hasil, kendaraan}], bulan: [{bulan, kendaraan}]}`; angka = `{kendaraan, roda: {r2, r3, r4, lain}, kelompok: {taat, jatuh-tempo, terlambat, menunggak, lainnya}, pokokPajak, dendaBerjalan, pokokTunggak, dendaTunggak, tagihan}`. Kecamatan menurut daftar resmi kelurahan, urut resmi; `kunci` kosong ("Tanpa kelurahan") terakhir. `kunjungan` = bagian sebelum catatan petugas pada kolom STS KENDARAAN DTD, yaitu sebelum "\|" atau ":", dalam huruf besar. `{impor: null}` sebelum impor pertama. |
| `GET /api/pemetaan/kendaraan` | opsional: `q` (sebagian nomor polisi atau nama; `%` dan `_` dicari apa adanya, bukan sebagai karakter pengganti), `kecamatan` (atau `tanpa`), `kelurahan`, `kelompok` (`taat`, `jatuh-tempo`, `terlambat`, `menunggak`, `lainnya`, atau `belum-taat` untuk semua selain `taat`; dashboard memulai daftar dengan `belum-taat`), `roda` (`r2`/`r3`/`r4`), `tahun` (tahun tunggakan), `bulan` | `200` `{jumlah, kendaraan}`: banyaknya yang cocok dan maks. 200 kendaraan dengan tagihan terbesar dulu, dengan nama, alamat, telepon, jenis, kepatuhan, dan rupiahnya (tanpa KTP). |
| `GET /api/pemetaan/kendaraan/{id}` | — | `200` semua kolom satu kendaraan, termasuk KTP, mesin, rangka, dan kunjungan lapangan. Kolom tambahan buku kerja (D-064) belum dikirim. `404` untuk kendaraan dari impor yang tidak ditampilkan. |

## Antrean Online di dashboard

Modul `antrean` ([D-051](decisions.md#d-051--2026-10-15--antrean-online-rencana-dan-keputusan-awal), rencana: [`docs/rencana-antrean-online.md`](rencana-antrean-online.md)), halaman `#/antrean` (Meja Informasi) dan `#/antrean/pengaturan`. Irisan 1: mencetak nomor, mencetak ulang, membatalkan, dan mengatur layanan. Kebijakan: `QueueTicketPolicy` (Administrator dan pengelola modul), `QueueServicePolicy` (mengubah layanan khusus Administrator, "Hanya Administrator yang dapat mengubah layanan antrean.").

| Permintaan | Isi | Hasil |
|---|---|---|
| `GET /api/antrean/layanan` | — | `200` daftar layanan urut Meja Informasi: `{id, kode, nama, cakupan, tahap, aktif}`. `tahap` urut alur: `pendaftaran`, `penetapan`, `kwitansi`, `pembayaran`, `cetak-skpd`, `cetak-stnk`, `penyerahan`. Isi awal dari migrasi: A Registrasi Ulang dan B Pengesahan semua tahap, C BBN/Mutasi tanpa `cetak-stnk`, D Pembayaran Online tanpa `cetak-skpd`. |
| `PUT /api/antrean/layanan/{id}` | `{"nama", "cakupan", "tahap": [...], "aktif"}` | `200` layanan. Huruf kode tidak bisa diubah. Tahap diurutkan sesuai alur; sedikitnya satu, masing-masing sekali ("Setiap tahap hanya dipilih sekali."). Tercatat di log aktivitas ("memperbarui Layanan antrean A (…)") hanya bila ada yang berubah. Nomor yang sudah dicetak tetap memakai tahap saat dicetak. |
| `GET /api/antrean/tiket?tanggal=YYYY-MM-DD` | tanggal opsional (bawaan: hari ini WITA) | `200` nomor pada tanggal itu, terbaru dulu. |
| `POST /api/antrean/tiket` | `{"nopol": "DH 1234 AB", "layanan": "A"}` | `201` tiket. Nomor polisi dinormalisasi (huruf besar, tanpa spasi/tanda baca) dan harus 1–2 huruf, 1–4 angka, sampai 3 huruf. Layanan harus aktif ("Layanan ini tidak ada atau sedang tidak aktif."). Nomor = kode + "-" + urutan tiga digit per layanan per hari WITA (A-001, …), diambil sambil mengunci baris layanan. Tiket menunggu di tahap pertama layanannya. |
| `POST /api/antrean/tiket/{id}/cetak-ulang` | — | `200` tiket yang sama (nomor dan QR tetap), dicatat di riwayat. Tiket batal ditolak `422`. |
| `POST /api/antrean/tiket/{id}/batal` | `{"alasan"}` (wajib, maks. 200) | `200` tiket berstatus `batal`; tahapnya tetap. Membatalkan dua kali ditolak `422` ("Nomor A-001 sudah dibatalkan."). |

Bentuk tiket: `{id, nomor, tanggal, layanan: {kode, nama}, nopol ("DH 1234 AB" atau null), status ("menunggu"|"dipanggil"|"ditunda"|"perubahan-data"|"selesai"|"batal"), tahap, tahapLayanan, urlLacak, loket (nama loket yang memanggil), dipanggil, jumlahPanggil, masukTahap, dicetak, dicetakOleh, dibatalkan, alasanBatal, selesai}`. `urlLacak` adalah alamat `/lacak/{kode}` yang tersimpan di QR tiket; kode lacak 22 huruf dan angka acak.

### Loket dan panggilan (Irisan 2)

| Permintaan | Isi | Hasil |
|---|---|---|
| `GET /api/antrean/loket` | — | `200` loket: `{id, nama, tahap, layanan, namaSuara, aktif}`. Isi awal dari migrasi: Loket 1 – Pendaftaran, Loket Kwitansi, Loket 2 – Penyerahan, semua layanan (`layanan: []`). |
| `POST /api/antrean/loket`, `PUT /api/antrean/loket/{id}` | `{"nama", "tahap", "layanan": [...], "namaSuara", "aktif"}` | `201`/`200` loket. `tahap` hanya `pendaftaran`, `kwitansi`, atau `penyerahan`; `layanan` kode yang ada (kosong = semua). Khusus Administrator ("Hanya Administrator yang dapat mengatur loket antrean."), tercatat di log aktivitas. |
| `DELETE /api/antrean/loket/{id}` | — | `204`. Nomor yang sedang dipanggil di loket itu pindah ke Ditunda. |
| `GET /api/antrean/loket/{id}/antrean` | — | `200` `{loket, dipanggil, menunggu, ditunda}`: nomor yang dipanggil di loket itu, nomor yang menunggu di tahapnya untuk layanannya (urut waktu masuk tahap, jadi nomor hari sebelumnya lebih dulu), dan nomor yang ditunda di tahapnya; maks. 200 per daftar. |
| `POST /api/antrean/loket/{id}/panggil` | kosong, atau `{"tiket": id}` | `200` tiket yang dipanggil. Tanpa `tiket`: nomor menunggu paling awal di tahap loket untuk layanannya ("Tidak ada nomor yang menunggu di …" bila kosong). Dengan `tiket`: nomor itu, termasuk yang ditunda; bila nomor masih di tahap sebelumnya, tahap di antaranya dicatat selesai `otomatis`. Ditolak `422` bila nomor batal, selesai, layanannya tidak melewati tahap loket, sudah melewati tahap itu, atau sedang dipanggil di loket lain. Nomor yang masih dipanggil di loket ini otomatis ditunda; memanggil nomor yang sama berarti panggil ulang. Loket yang tidak dipakai ditolak. |
| `POST /api/antrean/tiket/{id}/panggil-ulang` | — | `200`; `jumlahPanggil` bertambah, layar membacakannya lagi. |
| `POST /api/antrean/tiket/{id}/tunda` | — | `200` status `ditunda`. |
| `POST /api/antrean/tiket/{id}/selesai` | — | `200`: nomor menunggu di tahap berikutnya layanannya (`masukTahap` diperbarui), atau `selesai` setelah tahap terakhir. Tindakan ini hanya untuk nomor yang sedang dipanggil ("Nomor A-001 sedang tidak dipanggil."). |
| `GET /api/antrean/cari?q=` | QR yang dipindai (alamat lacak atau kodenya), nomor (`A-001`, `a1`), atau nomor polisi | `200` nomor yang masih berjalan (bukan selesai atau batal), tanggal terbaru dulu, maks. 10. |

Riwayat (`queue_events`) mencatat `dipanggil`, `dipanggil ulang`, `ditunda`, `tahap selesai`, dan `selesai`, dengan loket, pegawai, dan `otomatis` (tahap yang dilewati, atau nomor yang ditunda karena loketnya memanggil nomor lain). Memanggil nomor yang menunggu perubahan data ditolak ("Nomor A-001 sedang menunggu perubahan data di Server.").

### Pos proses (Irisan 3)

Pos `penetapan`, `server` (perubahan data), `pelunasan` (tahap `pembayaran`), `cetak-skpd`, dan `cetak-stnk` menandai tahapnya selesai; pos lain `404`. Kebijakan: `QueueTicketPolicy::mark` (Administrator dan pengelola modul). Pindaian di halaman Pos Proses mencari nomornya lewat `GET /api/antrean/cari` lalu langsung menandainya (keputusan pemilik).

| Permintaan | Isi | Hasil |
|---|---|---|
| `GET /api/antrean/pos/{pos}` | — | `200` nomor di tahap pos itu, paling lama menunggu dulu (urut `masukTahap`), maks. 200. Penetapan memuat juga nomor yang menunggu perubahan data (`status: "perubahan-data"`); Server hanya nomor itu. |
| `POST /api/antrean/pos/{pos}/tandai` | `{"tiket": id}` | `200` tiket. Tahap pos selesai: nomor menunggu di tahap berikutnya layanannya, atau `selesai` setelah tahap terakhir. Tahap sebelumnya yang belum ditandai dicatat selesai `otomatis`, juga bila nomor sedang dipanggil atau ditunda di loket sebelumnya (panggilannya berakhir). Di pos `server`: perubahan data selesai, nomor kembali `menunggu` di Penetapan dengan `masukTahap` lamanya. Ditolak `422` bila nomor batal, selesai, layanannya tidak melewati tahap pos, sudah melewati tahap itu, atau menunggu perubahan data ("Nomor A-001 sedang menunggu perubahan data di Server."); di Server bila nomor tidak menunggu perubahan data. `tiket` wajib dan harus ada. |
| `POST /api/antrean/tiket/{id}/perubahan-data` | — | `200` tiket di Penetapan dengan `status: "perubahan-data"`; tahap sebelum Penetapan dicatat selesai `otomatis`. Ditolak seperti menandai Penetapan. |
| `POST /api/antrean/tiket/{id}/urungkan` | — | `200` tiket kembali persis ke keadaan sebelum tanda terakhir petugas itu di pos (tahap, status, loket, waktu panggil, jumlah panggil, waktu masuk tahap). Ditolak `422` bila tanda terakhirnya milik petugas lain, sudah diurungkan, atau tidak ada ("Tidak ada tanda Anda pada nomor A-001 yang bisa diurungkan."), atau nomornya sudah berubah sesudahnya ("Nomor A-001 sudah berubah sesudah Anda menandainya, jadi tidak bisa diurungkan."). Tanda di loket pemanggil tidak bisa diurungkan. |

Riwayat mencatat juga `perlu perubahan data`, `perubahan data selesai`, dan `diurungkan` (`keterangan` = aksi yang diurungkan). Tanda di pos menyimpan keadaan nomor sebelum dan sesudahnya di kolom `keadaan` untuk Urungkan; keadaan dibandingkan tanpa memperhatikan urutan kunci, karena kolom JSON MySQL menyusun ulang kunci objek.

### Arsip dan ringkasan (Irisan 4)

Semua petugas modul Antrean membuka arsip dan ringkasan (`QueueTicketPolicy::viewAny`); menghapus khusus Administrator (`QueueTicketPolicy::delete`, "Hanya Administrator yang dapat menghapus nomor antrean.").

| Permintaan | Isi | Hasil |
|---|---|---|
| `GET /api/antrean/arsip` | semua opsional: `q` (QR atau kodenya, nomor seperti `A-001`/`a1` di tanggal mana pun, atau sebagian nomor polisi), `dari`, `sampai` (tanggal cetak `YYYY-MM-DD`), `layanan` (kode), `status`, `tahap` | `200` tiket yang cocok, termasuk yang selesai dan batal, tanggal terbaru dulu, maks. 200. `422` untuk tanggal yang salah ("Tanggal akhir tidak boleh sebelum tanggal awal."), layanan, status, atau tahap yang tidak ada. |
| `GET /api/antrean/tiket/{id}` | — | `200` tiket dengan `riwayat`: `{aksi, tahap, keterangan, loket, petugas, otomatis, waktu}` urut terlama dulu. `keterangan` berisi alasan batal, atau aksi yang diurungkan. |
| `DELETE /api/antrean/tiket/{id}` | — | `204`; tiket, nomor polisi, dan riwayatnya terhapus permanen (keputusan pemilik), dicatat di log aktivitas ("menghapus Nomor antrean A-001 (14 Okt 2026)", tanpa nomor polisi). `422` bila nomor masih berjalan ("Nomor A-001 masih berjalan. Batalkan dulu sebelum menghapusnya.") atau dicetak hari ini ("… baru bisa dihapus mulai besok, agar nomornya tidak terpakai dua kali."), karena nomor berikutnya diambil dari nomor terbesar hari itu. |
| `GET /api/antrean/ringkasan?dari=&sampai=` | tanggal cetak; tanpa keduanya hari ini (WITA), `sampai` bawaan = `dari`; rentang maks. 31 hari | `200` `{dari, sampai, jumlah: {dicetak, selesai, batal, berjalan, ditunda}, layanan: [{kode, nama, dicetak, selesai, batal, berjalan}], harian: [{tanggal, …}], tahap: [{kunci, nama, dipanggil, selesai, otomatis, ditunda, tunggu, lama}]}`. `422` "Rentang ringkasan paling lama 31 hari.", "Pilih tanggal awal." (`sampai` tanpa `dari`), atau tanggal yang salah. |
| `GET /api/antrean/ringkasan/tiket?dari=&sampai=` | seperti ringkasan | `200` semua tiket yang dicetak pada hari-hari itu, urut waktu cetak, untuk CSV di dashboard (dengan nomor polisi, keputusan pemilik). |

Perhitungan ringkasan (`app/Actions/BuildQueueSummary.php`):

- Tiket dihitung pada **tanggal cetaknya**, termasuk tahap yang selesai di hari berikutnya. `berjalan` = bukan selesai dan bukan batal. `ditunda` = tiket yang pernah ditunda petugas (bukan penundaan otomatis).
- Per tahap: `selesai` = tahap sebelum tahap tiket sekarang yang ditandai petugas atau loket; `otomatis` = yang dilewati tanpa ditandai. Tanda yang sudah diurungkan tidak dihitung.
- `tunggu` (tahap pemanggil) = dari mulai tahap sampai panggilan pertama; `lama` = dari mulai tahap sampai ditandai selesai. Keduanya dalam detik, **nilai tengah** (median), `null` bila tidak ada data. Mulai tahap hanya dihitung bila tercatat: saat cetak untuk tahap pertama, atau saat tahap sebelumnya ditandai petugas. Bila tahap sebelumnya dilewati otomatis, waktunya tidak diukur.

### Layar TV (Irisan 2)

| Permintaan | Isi | Hasil |
|---|---|---|
| `GET /api/antrean/layar` | — | `200` layar: `{id, nama, terakhirTerlihat, dibuat, dibuatOleh}`, tanpa token. |
| `POST /api/antrean/layar` | `{"nama"}` | `201` `{layar, tautan}`: `tautan` = `/layar#k=<token 48 karakter>`, hanya dikembalikan sekali; server menyimpan hash SHA-256-nya saja. |
| `DELETE /api/antrean/layar/{id}` | — | `204`; layar langsung ditolak (aksi log "mencabut"). |
| `GET /api/layar` | `Authorization: Bearer <token>` | `200` `{waktu, panggilan, loket, menunggu}`: 8 panggilan terbaru hari ini (WITA), terbaru dulu, `{id, nomor, tanggal, hariIni, nopol, layanan, loket: {nama, suara}, waktu}`; loket yang dipakai dengan nomor yang sedang dipanggil; jumlah nomor menunggu di tiap tahap pemanggil. `401` "Layar ini belum dipasang atau sudah dicabut." tanpa token yang sah. Tanpa sesi dan cookie; batas laju API publik. `terakhirTerlihat` diperbarui paling sering sekali per menit. |

Halaman `/layar` (`resources/views/layar.blade.php`, komponen `resources/js/portal/antrean/layar-antrean.tsx`, `noindex`) menyimpan token dari `#k=` di perangkat, meminta `GET /api/layar` setiap 2 detik, dan membacakan panggilan baru setelah *Aktifkan suara* diklik.

Tabel: `queue_services` (kode unik, `tahap` json), `queue_counters` (loket: `tahap`, `layanan` json, `nama_suara`, `aktif`, `urutan`), `queue_displays` (layar: `token_hash` unik, `terakhir_terlihat`), `queue_tickets` (kode lacak unik, tanggal WITA, `urut` unik per layanan dan tanggal, `nopol` diindeks dan disimpan sampai dihapus Administrator, `tahap_layanan` json salinan tahap saat dicetak), `queue_events` (riwayat: `dicetak`, `dicetak ulang`, `dibatalkan`, dengan tahap, keterangan, dan pegawai).

Kode: `app/Http/Controllers/Dashboard/QueueTicketController.php`, `QueueServiceController.php`, `QueueCounterController.php`, `QueueCounterDeskController.php`, `QueueTicketCallController.php`, `QueueDisplayController.php`, `app/Http/Controllers/QueueDisplayDataController.php`, `app/Actions/PrintQueueTicket.php`, `CancelQueueTicket.php`, `CallQueueNumbers.php`, `ShowQueueDisplay.php`. Tes: `tests/Feature/QueueTicketControllerTest.php`, `QueueServiceControllerTest.php`, `QueueCallTest.php`, `QueueCounterControllerTest.php`, `QueueDisplayTest.php`.

## Kontak & Kanal di dashboard

Dipakai halaman *Kontak & Kanal* di dashboard ([D-019](decisions.md#d-019--2026-10-13--kontak--kanal-tersimpan-di-server)). Tamu mendapat `401`; pegawai yang tidak mengelola modul `kontak` mendapat `403` `{"message": "Modul Kontak & Kanal belum ditugaskan kepada Anda."}`.

```json
{
  "namaKantor": "Kantor Bersama Samsat Kota Kupang", "alamat": "Jl. …", "kota": "Kota Kupang", "provinsi": "Nusa Tenggara Timur",
  "telepon": "(0380) 821 234", "whatsapp": "0812-3456-7890", "whatsappCatatan": "Hanya pesan teks, hari kerja", "email": "…@….go.id",
  "mediaSosial": [{ "id": "…", "platform": "Instagram", "akun": "@…", "url": "https://instagram.com/…" }],
  "mapsUrl": "https://maps.google.com/?q=…", "titikPeta": "-10.172878287411304, 123.60848636621598", "catatanLokasi": "…", "janjiBalasan": "Kami membalas paling lambat tiga hari kerja.",
  "kanalPengaduan": [{ "id": "…", "nama": "SP4N-LAPOR!", "deskripsi": "…", "tautanLabel": "Buka lapor.go.id", "tautanUrl": "https://www.lapor.go.id" }]
}
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/pengaturan/kontak` | — | `200` dokumen di atas. Sebelum pertama kali disimpan: semua isian kosong dan kedua daftar `[]`, kecuali `titikPeta` yang berisi titik kantor ([D-063](decisions.md#d-063--2026-10-17--peta-google-di-halaman-kontak)); dokumen yang disimpan sebelum D-063 juga dibaca dengan titik itu. |
| `PUT /api/pengaturan/kontak` | dokumen lengkap | `200` dokumen tersimpan; isian opsional yang kosong disimpan sebagai `""`. Isi yang sama dengan yang tersimpan tidak dicatat. `422` bila nama kantor (maks. 120 karakter) atau alamat (maks. 200) kosong, telepon kurang dari 6 angka atau berisi huruf, WhatsApp kurang dari 9 angka, surel tidak valid, lebih dari 8 akun media sosial atau 8 kanal, butir tanpa platform, akun, atau nama kanal, ID butir ganda, tautan selain `http(s)://`, `mailto:`, `tel:`, `#…`, atau halaman portal `*.html`, tautan berisi spasi, atau teks berisi karakter kontrol. |

Penyimpanan tercatat di log aktivitas sebagai "memperbarui Kontak & Kanal".

`titikPeta` ([D-063](decisions.md#d-063--2026-10-17--peta-google-di-halaman-kontak)): lintang, bujur dalam derajat desimal (maks. 60 karakter, lintang ±90, bujur ±180; `422` "Tulis titik peta sebagai lintang, bujur, mis. -10.172878, 123.608486."), disimpan sebagai `lintang, bujur`; `""` mematikan peta Google; bila tidak dikirim, titik yang tersimpan dipertahankan.

Kode: `app/Http/Controllers/Dashboard/ContactController.php`, `app/Http/Requests/Dashboard/UpdateContactRequest.php`, `app/Rules/MapPoint.php`, `app/Rules/PortalLink.php`, `app/Actions/SaveSetting.php`, `app/Models/Setting.php`. Tes: `tests/Feature/ContactControllerTest.php`.

## Visi & Misi di dashboard

Dipakai halaman *Visi & Misi* di dashboard ([D-020](decisions.md#d-020--2026-10-13--visi--misi-tersimpan-di-server-unggahan-maklumat-ditunda)). Alamatnya memakai nama pengaturan dashboard, `visiMisi`. Tamu mendapat `401`; pegawai yang tidak mengelola modul `visiMisi` mendapat `403` `{"message": "Modul Visi & Misi belum ditugaskan kepada Anda."}`.

```json
{
  "sumberVisi": "Visi Pemerintah Provinsi NTT", "visi": "NTT Maju, Sehat, Cerdas, Sejahtera dan Berkelanjutan.",
  "misi": [{ "id": "misi-1", "teks": "…", "kataKunci": "Maju" }],
  "kontribusi": [{ "id": "kontribusi-1", "misi": "Misi 01 · Maju", "judul": "…", "deskripsi": "…" }],
  "nilai": [{ "id": "nilai-1", "huruf": "B", "judul": "Berorientasi pelayanan", "deskripsi": "…" }],
  "maklumat": { "teks": "…", "penandatangan": "Kepala UPTD Pendapatan Daerah Wilayah Kota Kupang", "berkas": null }
}
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/pengaturan/visiMisi` | — | `200` dokumen di atas. Sebelum pertama kali disimpan: teks resmi yang sudah tampil di portal. |
| `PUT /api/pengaturan/visiMisi` | dokumen lengkap | `200` dokumen tersimpan; isian opsional yang kosong disimpan sebagai `""`. `maklumat.berkas` berisi `{ nama, ukuran, tipe, url }` dari catatan unggahan PDF untuk tujuan `visiMisi`, atau `null` ([D-029](decisions.md#d-029--2026-10-14--foto-tentang-uptd-dan-maklumat-diunggah-ke-server-profil-disusun-dari-renstra-dan-rpjmd)); berkas yang diganti atau dikosongkan dihapus. Isi yang sama dengan yang tersimpan tidak dicatat. `422` bila visi (maks. 300 karakter) atau isi maklumat (maks. 600) kosong, misi tanpa teks, kontribusi tanpa judul, nilai tanpa nama, huruf nilai lebih dari 2 karakter, lebih dari 10 misi, 6 kontribusi, atau 10 nilai, ID butir ganda, teks berisi karakter kontrol, atau alamat berkas maklumat bukan unggahan PINTU untuk Visi & Misi: `{"maklumat.berkas.url": ["Berkas maklumat harus diunggah lewat dashboard."]}`. |

Penyimpanan tercatat di log aktivitas sebagai "memperbarui Visi & Misi".

Kode: `app/Http/Controllers/Dashboard/VisionMissionController.php`, `app/Http/Requests/Dashboard/UpdateVisionMissionRequest.php`, `app/Actions/SaveSetting.php`, `app/Models/Setting.php`. Tes: `tests/Feature/VisionMissionControllerTest.php`.

## Tentang UPTD di dashboard

Dipakai halaman *Tentang UPTD* di dashboard ([D-021](decisions.md#d-021--2026-10-14--tentang-uptd-tersimpan-di-server-unggahan-foto-ditunda)). Tamu mendapat `401`; pegawai yang tidak mengelola modul `profil` mendapat `403` `{"message": "Modul Tentang UPTD belum ditugaskan kepada Anda."}`.

```json
{
  "judul": "Melayani pajak daerah.", "lanjutan": "Dari jantung Kota Kupang.", "pengantar": "…",
  "foto": null, "keteranganFoto": "…",
  "kedudukan": { "judul": "Bagian dari BPAD NTT.", "lanjutan": "Dekat dengan warga kota.", "deskripsi": "…" },
  "identitas": [{ "id": "identitas-1", "label": "Nama unit", "nilai": "UPTD Pendapatan Daerah Wilayah Kota Kupang" }],
  "tugasFungsi": [{ "id": "tugas-1", "judul": "…", "deskripsi": "…", "kataKunci": "Data" }],
  "sambutan": { "kutipan": "…", "nama": "", "jabatan": "Kepala UPTD Pendapatan Daerah Wilayah Kota Kupang", "foto": null }
}
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/pengaturan/profil` | — | `200` dokumen di atas. Sebelum pertama kali disimpan: teks awal dari Renstra BPAD dan RPJMD NTT, dengan nama Kepala UPTD dari pemilik. |
| `PUT /api/pengaturan/profil` | dokumen lengkap | `200` dokumen tersimpan; isian opsional yang kosong disimpan sebagai `""`. `foto` dan `sambutan.foto` berisi alamat unggahan foto untuk tujuan `profil`, atau `null` ([D-029](decisions.md#d-029--2026-10-14--foto-tentang-uptd-dan-maklumat-diunggah-ke-server-profil-disusun-dari-renstra-dan-rpjmd)); foto yang diganti atau dikosongkan dihapus. Isi yang sama dengan yang tersimpan tidak dicatat. `422` bila judul (maks. 80 karakter), pengantar (maks. 400), atau judul kedudukan kosong, baris identitas tanpa label atau isi, tugas tanpa uraian, lebih dari 12 baris identitas atau 12 tugas, ID butir ganda, teks berisi karakter kontrol, atau foto bukan unggahan PINTU untuk Tentang UPTD: `{"foto": ["Foto kantor harus diunggah lewat dashboard."]}`, `{"sambutan.foto": ["Foto Kepala UPTD harus diunggah lewat dashboard."]}`. |

Penyimpanan tercatat di log aktivitas sebagai "memperbarui Tentang UPTD".

Kode: `app/Http/Controllers/Dashboard/ProfileController.php`, `app/Http/Requests/Dashboard/UpdateProfileRequest.php`, `app/Actions/SaveSetting.php`, `app/Models/Setting.php`. Tes: `tests/Feature/ProfileControllerTest.php`.

## Persyaratan Layanan di dashboard

Dipakai halaman *Persyaratan Layanan* di dashboard ([D-022](decisions.md#d-022--2026-10-14--persyaratan-layanan-tersimpan-di-server-dengan-alur-persetujuan)). Tamu mendapat `401`; pegawai yang tidak mengelola modul `layanan` mendapat `403` `{"message": "Modul Persyaratan Layanan belum ditugaskan kepada Anda."}`. Pengelola Jadwal Pemutakhiran boleh memakai `GET /api/koleksi/layanan` saja.

```json
{
  "id": "01m4…", "nama": "Pajak tahunan", "slug": "pajak-tahunan", "ringkasan": "…", "loket": "Loket 1",
  "jenis": "layanan", "cekFisik": false, "nonTunai": true, "diwakilkan": true, "label": [],
  "persyaratan": [{ "id": "p1", "dokumen": "Fotokopi STNK dan notis pajak (lampirkan asli)", "jumlah": "2 lembar" }],
  "situasi": ["Membayar pajak kendaraan tahun ini", "Mengesahkan STNK tahunan"],
  "catatan": "", "unggulan": true,
  "status": "terbit", "penyedia": "Seksi Verifikasi", "pemeriksa": "", "catatanRevisi": "",
  "terbitPada": "2026-10-14T01:00:00+00:00",
  "riwayat": [{ "waktu": "…", "oleh": "Yohanes Admin", "aksi": "menyetujui dan menerbitkan", "ke": "terbit" }],
  "urutan": 0, "dibuat": "…", "diperbarui": "…"
}
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/koleksi/layanan` | — | `200` semua layanan sesuai urutan, termasuk yang belum terbit. |
| `GET /api/koleksi/layanan/{id}` | — | `200` satu layanan; `404` bila tidak ada. |
| `POST /api/koleksi/layanan` | isi layanan seperti di atas, tanpa kolom alur | `201` sebagai draf di akhir daftar, dengan riwayat "menyiapkan draf" atas nama akun yang masuk. Status, riwayat, catatan revisi, dan waktu terbit dari klien diabaikan. |
| `PATCH /api/koleksi/layanan/{id}` | sebagian isi, `status` untuk langkah alur, `catatanRevisi` saat mengembalikan | `200`. Langkah yang sah: `draf`→`diperiksa`, `diperiksa`→`persetujuan` atau `dikembalikan`, `persetujuan`→`terbit` atau `dikembalikan`, `terbit`→`arsip`, `dikembalikan`→`diperiksa`, `arsip`→`draf`. Langkah dicatat di `riwayat` (terbaru di depan) dan di log aktivitas dengan kata kerjanya, mis. "menyetujui dan menerbitkan Pajak tahunan". Status yang sama dengan sekarang bukan langkah. `422` untuk langkah yang tidak tersedia (`{"status": ["Langkah ini tidak tersedia untuk layanan berstatus Draf."]}`) atau mengembalikan tanpa catatan revisi. `403` bila pegawai bukan Administrator mengubah layanan yang menunggu persetujuan atau sudah terbit: `{"message": "Layanan yang menunggu persetujuan atau sudah terbit hanya dapat diubah Administrator."}`. |
| `PUT /api/koleksi/layanan/urutan` | `{"ids": ["…"]}` | `204`. Hanya Administrator; pegawai lain `403` `{"message": "Hanya Administrator yang dapat mengubah urutan layanan di portal."}`. |
| `POST /api/koleksi/layanan/hapus` | `{"ids": ["…"]}` | `204`. Hanya Administrator; pegawai lain `403` `{"message": "Hanya Administrator yang dapat menghapus layanan."}`. |

Isi divalidasi seperti formulir dashboard: nama (maks. 120 karakter), slug unik (huruf kecil, angka, tanda hubung; maks. 80), ringkasan (maks. 200), loket (maks. 60), dan penyedia wajib; jenis `layanan` atau `tambahan`; maks. 6 label (label kosong dibuang); 1–20 berkas persyaratan dengan nama wajib (maks. 200) dan ID unik; maks. 6 situasi warga untuk panduan halaman Layanan, masing-masing maks. 100 karakter (situasi kosong dibuang; boleh tidak dikirim, layanan baru lalu tanpa situasi; [D-059](decisions.md#d-059--2026-10-17--panduan-layanan-apa-yang-saya-perlukan)); catatan maks. 400; tanpa karakter kontrol.

Kode: `app/Http/Controllers/Dashboard/Service*`, `app/Http/Requests/Dashboard/*Service*`, `app/Http/Requests/Dashboard/Concerns/TakesWorkflowStep.php`, `app/Actions/UpdateWorkflowEntry.php`, `app/Models/Service.php`, `app/Models/Concerns/HasPublicationWorkflow.php`, `app/Enums/WorkflowStatus.php`, `app/Policies/ServicePolicy.php`, `database/migrations/*_insert_initial_services.php`. Tes: `tests/Feature/ServiceControllerTest.php`, `ServiceWorkflowTest.php`.

## Berita & Pengumuman di dashboard

Dipakai halaman *Berita & Pengumuman* di dashboard ([D-031](decisions.md#d-031--2026-10-14--berita--pengumuman-tersimpan-di-server-pengelola-berita-menerbitkan-sendiri)). Tamu mendapat `401`; pegawai yang tidak mengelola modul `berita` mendapat `403` `{"message": "Modul Berita & Pengumuman belum ditugaskan kepada Anda."}`. Pengelola Jadwal Pemutakhiran boleh memakai `GET /api/koleksi/berita` saja.

```json
{
  "id": "01m4…", "judul": "PINTU resmi diluncurkan. Informasi Samsat kini di satu portal.",
  "slug": "pintu-resmi-diluncurkan", "kategori": "berita", "ringkasan": "…", "isi": "<p>…</p>",
  "sampul": "https://…/berita/2026/10/01m4….jpg", "keteranganSampul": "…", "kreditFoto": "Subbagian Tata Usaha",
  "tanggal": "2026-10-14", "sorotan": true, "pengumumanBeranda": false,
  "status": "terbit", "penyedia": "Pengelola publikasi", "pemeriksa": "Kepala Subbagian Tata Usaha", "catatanRevisi": "",
  "terbitPada": "2026-10-14T01:00:00+00:00",
  "riwayat": [{ "waktu": "…", "oleh": "Maria Bria", "aksi": "menyetujui dan menerbitkan", "ke": "terbit" }],
  "urutan": 0, "dibuat": "…", "diperbarui": "…"
}
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/koleksi/berita` | — | `200` semua tulisan, tanggal tayang terbaru lebih dulu, termasuk yang belum terbit. |
| `GET /api/koleksi/berita/{id}` | — | `200` satu tulisan; `404` bila tidak ada. |
| `POST /api/koleksi/berita` | isi tulisan seperti di atas, tanpa kolom alur | `201` sebagai draf, dengan riwayat "menyiapkan draf" atas nama akun yang masuk. Status, riwayat, catatan revisi, dan waktu terbit dari klien diabaikan. |
| `PATCH /api/koleksi/berita/{id}` | sebagian isi, `status` untuk langkah alur, `catatanRevisi` saat mengembalikan | `200`. Langkah alur dan pesannya sama dengan layanan (`"Langkah ini tidak tersedia untuk tulisan berstatus Draf."`), tetapi pengelola Berita boleh menjalankan semuanya, termasuk menerbitkan dan menarik, dan boleh mengubah tulisan yang sudah terbit. Menandai `sorotan` melepas tanda itu dari tulisan lain tanpa mengubah `diperbarui` mereka. |
| `POST /api/koleksi/berita/hapus` | `{"ids": ["…"]}` | `204`; foto sampul tulisan yang dihapus ikut terhapus. Hanya Administrator; pegawai lain `403` `{"message": "Hanya Administrator yang dapat menghapus tulisan."}`. |

Tidak ada `PUT /api/koleksi/berita/urutan`: tulisan diurutkan menurut tanggal tayang.

Isi divalidasi seperti formulir dashboard: judul (maks. 160 karakter), slug unik (huruf kecil, angka, tanda hubung; maks. 80), ringkasan (maks. 240), isi, tanggal tayang (`YYYY-MM-DD`), dan penyedia wajib. Kategori harus `berita`, `pengumuman`, `keliling`, atau `edukasi`. Keterangan foto maks. 200, kredit foto maks. 120. Teks tidak boleh berisi karakter kontrol. Isi adalah HTML seperti yang ditulis editor (aturan yang sama dengan Halaman Statis, maks. 100.000 karakter). Foto sampul harus alamat unggahan PINTU untuk tujuan `berita` (`{"sampul": ["Foto sampul harus diunggah lewat dashboard."]}`) yang belum dipakai tulisan lain (`"Foto ini sudah dipakai tulisan lain. Unggah ulang fotonya."`). Foto yang diganti atau dikosongkan dihapus bersama catatannya.

Kode: `app/Http/Controllers/Dashboard/Article*`, `app/Http/Requests/Dashboard/*Article*`, `app/Models/Article.php`, `app/Policies/ArticlePolicy.php`, `database/migrations/*_insert_initial_articles.php`. Tes: `tests/Feature/ArticleControllerTest.php`, `ArticleWorkflowTest.php`.

### Pratinjau tulisan

Dipakai tombol *Pratinjau* di editor ([D-086](decisions.md#d-086--2026-10-26--pratinjau-tulisan-yang-belum-terbit-dan-sampul-berasio-bebas)).

| Alamat | Permintaan | Respons |
|---|---|---|
| `POST /api/koleksi/berita/{id}/pratinjau` | — | `201` `{"tautan": "https://…/berita/pratinjau/{id}?expires=…&signature=…", "berlaku": "…"}`: tautan halaman portal bertanda tangan `APP_KEY` atas alamat relatif, berlaku 24 jam bagi siapa pun yang memilikinya. Hak akses sama dengan membaca tulisan; tulisan yang tidak ada `404`. |
| `GET /berita/pratinjau/{id}?expires&signature` | — | `200` halaman `berita-detail` dengan pita pratinjau dan data tulisan sebagaimana tersimpan (`<script type="application/json" data-berita-pratinjau>`, bentuknya sama dengan `GET /api/public/berita/{slug}`); `noindex, nofollow`, `no-store, private`, `Referrer-Policy: no-referrer`, tanpa sesi. Tanda tangan salah, diubah, atau kedaluwarsa: `403` dengan `{"galat": "…"}`. Tulisan terbit: `302` ke `/berita/{slug}`. Tulisan tidak ada: `404`. |

Kode: `app/Http/Controllers/Dashboard/ArticlePreviewLinkController.php`, `app/Http/Controllers/ArticlePreviewPageController.php`, `app/Support/ArticlePreview.php`, `app/Actions/ShowPublicArticle.php` (`present()`). Tes: `tests/Feature/ArticlePreviewTest.php`.

### Draf tulisan dengan AI

Dipakai *Tulis berita › Buat dengan AI* ([D-085](decisions.md#d-085--2026-10-26--draf-berita-dengan-ai-dan-pengaturan-integrasi-ai)). Hak aksesnya sama dengan menulis tulisan baru (`ArticlePolicy::create`); tidak ada yang disimpan, dan dokumen sumber dibuang setelah dibaca.

| Alamat | Permintaan | Respons |
|---|---|---|
| `POST /api/koleksi/berita/draf-ai` | `multipart/form-data`: `tautan` (http/https, maks. 2000) dan/atau `berkas[]` (maks. 5; PDF, Word `.docx`, JPEG, PNG menurut isinya; masing-masing dan seluruhnya maks. 10 MB), `kategori` (opsional, salah satu kategori), `petunjuk` (opsional, maks. 500) | `200` `{"judul", "ringkasan", "isi", "kategori", "model"}`: isi berupa HTML editor, judul dan ringkasan dalam batas formulir. `422` untuk sumber yang kosong atau tidak valid, untuk dokumen yang ditolak batas unggah PHP ("Dokumen gagal diunggah, mungkin melebihi batas unggah server. …"), dan untuk tautan atau dokumen yang tidak terbaca (pesan di `tautan` atau `berkas`, mis. "Tautan menunjuk ke alamat jaringan internal dan tidak dapat dibuka."); `503` bila Integrasi AI belum diatur; `502` bila penyedia menolak atau jawabannya tidak lengkap; `504` bila penyedia tidak menjawab dalam 75 detik; `429` setelah 5 draf per menit atau 40 per jam. |

Kode: `app/Http/Controllers/Dashboard/ArticleDraftController.php`, `app/Http/Requests/Dashboard/GenerateArticleDraftRequest.php`, `app/Actions/GenerateArticleDraft.php`, `app/Support/AiClient.php`, `PublicPageFetcher.php`, `DocxText.php`, `RichTextCleaner.php`. Tes: `tests/Feature/ArticleDraftTest.php`, `RichTextCleanerTest.php`.

## Dokumentasi Kegiatan di dashboard

Dipakai halaman *Dokumentasi Kegiatan* di dashboard ([D-032](decisions.md#d-032--2026-10-14--dokumentasi-kegiatan-tersimpan-di-server-galeri-disusun-per-bulan)). Tamu mendapat `401`; pegawai yang tidak mengelola modul `dokumentasi` mendapat `403` `{"message": "Modul Dokumentasi Kegiatan belum ditugaskan kepada Anda."}`. Pengelola Jadwal Pemutakhiran boleh memakai `GET /api/koleksi/dokumentasi` saja.

```json
{
  "id": "01m4…", "judul": "Samsat Keliling di Kelurahan Oesapa.", "kategori": "keliling",
  "lokasi": "Kec. Kelapa Lima", "tanggal": "2026-10-21", "deskripsi": "…",
  "foto": [{ "id": "a", "src": "https://…/dokumentasi/2026/10/01m4….jpg", "keterangan": "Warga mengantre di kelurahan." }],
  "status": "terbit", "penyedia": "Seksi Penetapan dan Penagihan", "pemeriksa": "Kepala Seksi Penetapan dan Penagihan",
  "catatanRevisi": "", "terbitPada": "2026-10-21T03:00:00+00:00", "riwayat": [ … ],
  "urutan": 0, "dibuat": "…", "diperbarui": "…"
}
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/koleksi/dokumentasi` | — | `200` semua kegiatan, tanggal terbaru lebih dulu, termasuk yang belum terbit. |
| `GET /api/koleksi/dokumentasi/{id}` | — | `200` satu kegiatan; `404` bila tidak ada. |
| `POST /api/koleksi/dokumentasi` | isi kegiatan seperti di atas, tanpa kolom alur | `201` sebagai draf, dengan riwayat "menyiapkan draf" atas nama akun yang masuk. Status, riwayat, catatan revisi, dan waktu terbit dari klien diabaikan. |
| `PATCH /api/koleksi/dokumentasi/{id}` | sebagian isi, `status` untuk langkah alur, `catatanRevisi` saat mengembalikan | `200`. Langkah alur dan pesannya sama dengan layanan (`"Langkah ini tidak tersedia untuk kegiatan berstatus Draf."`). Pengelola Dokumentasi boleh menjalankan semuanya dan boleh mengubah kegiatan yang sudah terbit. `422` `{"foto": ["Unggah minimal satu foto sebelum kegiatan diterbitkan."]}` bila kegiatan akan terbit, atau tetap terbit, tanpa foto. |
| `POST /api/koleksi/dokumentasi/hapus` | `{"ids": ["…"]}` | `204`; foto kegiatan yang dihapus ikut terhapus. Hanya Administrator; pegawai lain `403` `{"message": "Hanya Administrator yang dapat menghapus dokumentasi."}`. |

Tidak ada `PUT /api/koleksi/dokumentasi/urutan`: kegiatan diurutkan menurut tanggal.

Isi divalidasi seperti formulir dashboard: nama kegiatan (maks. 160 karakter), lokasi (maks. 120), tanggal (`YYYY-MM-DD`), dan penyedia wajib; kategori `keliling`, `sosialisasi`, `operasi`, atau `internal`; deskripsi maks. 600; tanpa karakter kontrol. `foto` wajib dikirim (boleh kosong untuk draf), maks. 30 foto dengan ID unik dan keterangan maks. 200. Alamat setiap foto harus unggahan PINTU untuk tujuan `dokumentasi` (`{"foto.0.src": ["Foto harus diunggah lewat dashboard."]}`), tidak tercantum dua kali, dan belum dipakai kegiatan lain (`"Foto ini sudah dipakai kegiatan lain. Unggah ulang fotonya."`). Foto yang dihapus dari daftar dihapus bersama catatannya.

Kode: `app/Http/Controllers/Dashboard/Documentation*`, `app/Http/Requests/Dashboard/*Documentation*`, `app/Models/Documentation.php`, `app/Policies/DocumentationPolicy.php`, `database/migrations/*_insert_initial_documentations.php`. Tes: `tests/Feature/DocumentationControllerTest.php`, `DocumentationWorkflowTest.php`.

## Struktur Organisasi di dashboard

Dipakai halaman *Struktur Organisasi* di dashboard ([D-033](decisions.md#d-033--2026-10-14--struktur-organisasi-tersimpan-di-server-nip-pejabat-tidak-ditampilkan-di-portal)). Tamu mendapat `401`; pegawai yang tidak mengelola modul `unit` mendapat `403` `{"message": "Modul Struktur Organisasi belum ditugaskan kepada Anda."}`. Perubahan langsung tampil di portal; tidak ada alur publikasi.

```json
{
  "id": "01m4…", "nama": "Seksi Verifikasi", "singkatan": "S2", "jenis": "seksi", "induk": "01m4…",
  "jabatan": "Kepala Seksi", "pejabat": "", "nip": "", "foto": null,
  "anggota": ["Petugas pendataan & verifikasi", "Petugas loket pelayanan"],
  "uraianTugas": "…", "catatan": "", "urutan": 3, "dibuat": "…", "diperbarui": "…"
}
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/koleksi/unit` | — | `200` semua unit sesuai urutan. |
| `GET /api/koleksi/unit/{id}` | — | `200` satu unit; `404` bila tidak ada. |
| `POST /api/koleksi/unit` | isi unit seperti di atas | `201` di akhir daftar; dicatat "menambahkan". |
| `PATCH /api/koleksi/unit/{id}` | sebagian isi | `200`; perubahan dicatat "memperbarui", simpan ulang tanpa perubahan tidak dicatat. `422` `{"induk": ["Unit tidak bisa berada di bawah dirinya sendiri atau unit yang dibawahinya."]}` bila unit dipindahkan ke bawah dirinya atau ke bawah unit di cabangnya. |
| `PUT /api/koleksi/unit/urutan` | `{"ids": ["…"]}` | `204`. Unit yang tidak disebut tetap berurutan di belakang; waktu `diperbarui` tidak berubah. `422` bila daftar tidak cocok dengan data terbaru. |
| `POST /api/koleksi/unit/hapus` | `{"ids": ["…"]}` | `204`; foto pejabat ikut terhapus. `422` `{"ids": ["Unit masih membawahi unit lain. Pindahkan unit di bawahnya terlebih dahulu."]}` bila unit lain di luar daftar masih berada di bawahnya. |

Isi divalidasi seperti formulir dashboard: nama unit (maks. 120 karakter) wajib; singkatan 1–3 huruf atau angka (disimpan kapital); jenis `pimpinan`, `tata-usaha`, `seksi`, `fungsional`, atau `mitra`; `induk` kosong atau ID unit yang ada dan bukan mitra; jabatan maks. 120, nama pejabat maks. 160; NIP kosong atau 18 digit (spasi dibuang); maks. 20 jabatan pelaksana (maks. 120 karakter, yang kosong dibuang); uraian tugas maks. 1000; catatan maks. 200; tanpa karakter kontrol. Foto pejabat harus alamat unggahan PINTU untuk tujuan `unit` yang belum dipakai unit lain.

Kode: `app/Http/Controllers/Dashboard/OrganizationUnit*`, `app/Http/Requests/Dashboard/*OrganizationUnit*`, `app/Models/OrganizationUnit.php`, `app/Policies/OrganizationUnitPolicy.php`, `database/migrations/*_insert_initial_organization_units.php`. Tes: `tests/Feature/OrganizationUnitControllerTest.php`.

## Regulasi & Unduhan di dashboard

Dipakai halaman *Regulasi & Unduhan* di dashboard ([D-030](decisions.md#d-030--2026-10-14--regulasi--unduhan-tersimpan-di-server-dengan-alur-persetujuan)), dengan alur publikasi yang sama dengan Persyaratan Layanan. Tamu mendapat `401`; pegawai yang tidak mengelola modul `dokumen` mendapat `403` `{"message": "Modul Regulasi & Unduhan belum ditugaskan kepada Anda."}`. Pengelola Jadwal Pemutakhiran boleh memakai `GET /api/koleksi/dokumen` saja.

```json
{
  "id": "01m4…", "judul": "Undang-Undang Nomor 1 Tahun 2022",
  "keterangan": "Hubungan Keuangan antara Pemerintah Pusat dan Pemerintahan Daerah",
  "kategori": "regulasi", "format": "PDF", "nomor": "1", "tahun": "2022",
  "berkas": { "nama": "UU 1 2022.pdf", "ukuran": 245760, "tipe": "application/pdf", "url": "…" },
  "tautan": "",
  "status": "terbit", "penyedia": "Subbagian Tata Usaha", "pemeriksa": "Kepala Subbagian Tata Usaha", "catatanRevisi": "",
  "terbitPada": "2026-10-14T01:00:00+00:00",
  "riwayat": [{ "waktu": "…", "oleh": "Yohanes Admin", "aksi": "menyetujui dan menerbitkan", "ke": "terbit" }],
  "urutan": 0, "dibuat": "…", "diperbarui": "…"
}
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/koleksi/dokumen` | — | `200` semua dokumen sesuai urutan masuk, termasuk yang belum terbit. |
| `GET /api/koleksi/dokumen/{id}` | — | `200` satu dokumen; `404` bila tidak ada. |
| `POST /api/koleksi/dokumen` | isi dokumen seperti di atas, tanpa kolom alur; `berkas` cukup `{"url": "…"}` hasil `POST /api/unggah` | `201` sebagai draf di akhir daftar, dengan riwayat "menyiapkan draf" atas nama akun yang masuk. Status, riwayat, catatan revisi, dan waktu terbit dari klien diabaikan. |
| `PATCH /api/koleksi/dokumen/{id}` | sebagian isi, `status` untuk langkah alur, `catatanRevisi` saat mengembalikan | `200`. Langkah alur dan pesannya sama dengan layanan (`"Langkah ini tidak tersedia untuk dokumen berstatus Draf."`). `422` `{"berkas": ["Lampirkan berkas atau tautan sebelum dokumen diterbitkan."]}` bila dokumen akan terbit, atau tetap terbit, tanpa berkas dan tautan. `403` bila pegawai bukan Administrator mengubah dokumen yang menunggu persetujuan atau sudah terbit: `{"message": "Dokumen yang menunggu persetujuan atau sudah terbit hanya dapat diubah Administrator."}`. |
| `POST /api/koleksi/dokumen/hapus` | `{"ids": ["…"]}` | `204`; berkas dokumen yang dihapus ikut terhapus. Hanya Administrator; pegawai lain `403` `{"message": "Hanya Administrator yang dapat menghapus dokumen."}`. |

Tidak ada `PUT /api/koleksi/dokumen/urutan`: portal mengurutkan dokumen per kategori.

Isi divalidasi seperti formulir dashboard: judul (maks. 200 karakter) dan penyedia wajib; keterangan maks. 300; kategori `regulasi`, `standar`, `formulir`, atau `laporan`; format `PDF`, `DOCX`, `XLSX`, `JPG`, atau `Tautan`; nomor maks. 60; tahun empat angka (19xx atau 20xx) atau kosong; tautan hanya `http://` atau `https://`, maks. 500; tanpa karakter kontrol. Berkas harus alamat unggahan PINTU untuk tujuan `dokumen` (`{"berkas.url": ["Berkas dokumen harus diunggah lewat dashboard."]}`) yang belum dipakai dokumen lain (`"Berkas ini sudah dipakai dokumen lain. Unggah ulang berkasnya."`). Nama, ukuran, dan tipenya diambil dari catatan unggahan, dan `format` mengikuti tipenya (gambar menjadi `JPG`). Dokumen tanpa berkas berformat `Tautan` wajib memiliki tautan. Berkas yang diganti atau dikosongkan dihapus bersama catatannya.

Kode: `app/Http/Controllers/Dashboard/Document*`, `app/Http/Requests/Dashboard/*Document*`, `app/Http/Requests/Dashboard/Concerns/TakesWorkflowStep.php`, `app/Actions/UpdateWorkflowEntry.php`, `app/Models/Document.php`, `app/Models/Concerns/HasPublicationWorkflow.php`, `app/Policies/DocumentPolicy.php`, `database/migrations/*_insert_initial_documents.php`. Tes: `tests/Feature/DocumentControllerTest.php`, `DocumentWorkflowTest.php`.

## Beranda di dashboard

Dipakai halaman *Beranda* di dashboard ([D-023](decisions.md#d-023--2026-10-14--teks-beranda-tersimpan-di-server-teks-html-tetap-sebagai-isi-awal)). Tamu mendapat `401`; pegawai yang tidak mengelola modul `beranda` mendapat `403` `{"message": "Modul Beranda belum ditugaskan kepada Anda."}`.

```json
{
  "hero": { "eyebrow": "…", "judul": "Semua informasi Samsat.", "kataBergilir": ["Pajak", "STNK", "Mutasi", "BBN", "SAMSAT"], "lanjutan": "Lewat satu pintu.", "deskripsi": "…", "tombolLabel": "Cek Persyaratan Layanan", "tombolUrl": "layanan.html", "tombolKeduaLabel": "Cek Biaya Pajak", "tombolKeduaUrl": "layanan.html#simulasi", "catatan": "…" },
  "video": { "url": "https://www.youtube.com/watch?v=25sRCp-IFxI", "label": "Tonton alur pelayanan", "durasi": "2:14", "judul": "" },
  "nilai": [{ "id": "nilai-1", "judul": "Persyaratan jelas.", "deskripsi": "…" }],
  "beritaTerbaru": { "tampil": true, "jumlah": 3, "judul": "Kabar terbaru.", "lanjutan": "Langsung dari loket.", "deskripsi": "…" },
  "layananUtama": { "judul": "…", "lanjutan": "…", "deskripsi": "…" },
  "mitra": [{ "id": "mitra-1", "singkatan": "BP", "nama": "BPAD Provinsi NTT", "logo": null }],
  "kanal": [{ "id": "kanal-5", "kelompok": "Pengaduan", "item": [{ "teks": "Ombudsman NTT", "tautan": "https://ombudsman.go.id" }, { "teks": "Kotak saran", "tautan": "" }] }],
  "integritas": { "judul": "…", "lanjutan": "…", "deskripsi": "…" },
  "biaya": { "judul": "…", "lanjutan": "…", "deskripsi": "…", "catatanNotis": "…", "wajibDibawa": "…", "jaminan": ["Bukti bayar resmi", "…"] },
  "penutup": { "judul": "…", "lanjutan": "…", "deskripsi": "…" }
}
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/pengaturan/beranda` | — | `200` dokumen di atas. Sebelum pertama kali disimpan: teks yang tertulis di HTML beranda. `logo` mitra `null` bila belum diunggah, termasuk untuk dokumen yang disimpan sebelum ada logo. Dokumen yang disimpan sebelum ada kata bergilir mendapat daftar awal bila judulnya memuat salah satu katanya, atau `[]` bila tidak ([D-045](decisions.md#d-045--2026-10-15--portal-beralih-ke-react-bertahap-kata-bergilir-di-judul-pembuka)). Dokumen yang disimpan sebelum ada `beritaTerbaru` mendapat bagian itu menyala dengan 3 tulisan dan judul awalnya ([D-087](decisions.md#d-087--2026-10-26--berita-terbaru-di-beranda)). |
| `PUT /api/pengaturan/beranda` | dokumen lengkap | `200` dokumen tersimpan; isian opsional yang kosong disimpan sebagai `""` dan butir kosong di daftar kanal dan jaminan dibuang. Isi kanal tanpa nama dibuang; `tautan` kosong berarti tidak bisa diklik ([D-038](decisions.md#d-038--2026-10-14--isi-kanal-layanan-bisa-diberi-tautan)). Isi kanal berupa teks polos, seperti yang dikirim dashboard lama, diterima sebagai kanal tanpa tautan. Isi yang sama dengan yang tersimpan tidak dicatat. Tautan video disimpan sebagai tautan tonton tanpa parameter pelacak; bila `video` tidak dikirim (dashboard lama), video yang tersimpan tetap ([D-040](decisions.md#d-040--2026-10-14--video-alur-pelayanan-diatur-dari-dashboard-beranda)); begitu pula `hero.kataBergilir`, `beritaTerbaru`, dan pasangan `hero.tombolKeduaLabel`/`hero.tombolKeduaUrl` ([D-091](decisions.md#d-091--2026-11-11--tombol-cek-biaya-pajak-di-pembuka-beranda-menu-ponsel-setelah-digulir-dan-unduh-persyaratan-sebagai-gambar)); tujuan tombol kedua yang kosong menyembunyikan tombol itu di portal. Logo mitra yang diganti atau dikosongkan ikut terhapus ([D-037](decisions.md#d-037--2026-10-14--mitra-satu-atap-memakai-logo-inisial-sebagai-cadangan)). `422` bila judul pembuka (maks. 80 karakter), deskripsi pembuka (maks. 300), label tombol (maks. 40), judul bagian, judul nilai, nama mitra, atau nama kelompok kanal kosong; tujuan tombol bukan tautan portal yang sah; label tombol kedua lebih dari 40 karakter atau kosong padahal tujuannya diisi (`"Label tombol kedua wajib diisi bila tujuannya diisi."`); tujuan tombol kedua lebih dari 300 karakter atau bukan tautan portal yang sah; singkatan mitra lebih dari 3 huruf; nama kanal lebih dari 60 karakter atau kosong padahal tautannya diisi (`"Nama kanal wajib diisi bila tautannya diisi."`); tautan kanal lebih dari 300 karakter atau bukan tautan portal yang sah; tautan video bukan tautan video YouTube (tautan bagikan, tonton, Shorts, live, atau sematan); label tombol video kosong padahal tautannya diisi; durasi video tidak berbentuk `2:14` atau `1:02:30`; logo mitra bukan alamat unggahan PINTU untuk tujuan `beranda` (`"Logo mitra harus diunggah lewat dashboard."`); batas jumlah butir terlampaui; ID butir ganda; atau teks berisi karakter kontrol. `422` juga bila `hero.kataBergilir` bukan daftar, berisi lebih dari 8 kata, kata kosong, kata lebih dari 24 karakter, kata ganda tanpa membedakan huruf besar-kecil (`"Kata bergilir tercantum dua kali."`), hanya satu kata (`"Isi minimal dua kata bergilir, atau kosongkan daftarnya."`), atau judul pembuka tidak memuat salah satunya sebagai kata utuh (`"Judul pembuka harus memuat salah satu kata bergilir; di kata itulah putarannya berhenti."`). Untuk `beritaTerbaru`: `tampil` bukan benar/salah (`"Pilihan tampilkan berita terbaru wajib diisi."` atau `"… tidak valid."`), `jumlah` kosong, bukan bilangan bulat (`"Jumlah berita terbaru tidak valid."`), atau di luar 3–6 (`"Jumlah berita terbaru 3 sampai 6 tulisan."`), judul kosong atau lebih dari 80 karakter, lanjutan lebih dari 80, atau deskripsi lebih dari 300. |

Penyimpanan tercatat di log aktivitas sebagai "memperbarui Beranda".

Kode: `app/Http/Controllers/Dashboard/HomepageController.php`, `app/Http/Requests/Dashboard/UpdateHomepageRequest.php`, `app/Actions/SaveSetting.php`, `app/Models/Setting.php`. Tes: `tests/Feature/HomepageControllerTest.php`.

## Teks halaman Jadwal di dashboard

Dipakai tab *Teks halaman* di halaman *Layanan Luar Kantor* dashboard ([D-080](decisions.md#d-080--2026-10-25--teks-pembuka-halaman-jadwal-diatur-dari-layanan-luar-kantor)): teks pembuka halaman Jadwal portal, sebagai pengaturan `keliling` milik modul Layanan Luar Kantor. Tamu mendapat `401`; pegawai yang tidak mengelola modul `keliling` mendapat `403` `{"message": "Modul Layanan Luar Kantor belum ditugaskan kepada Anda."}`.

```json
{
  "pembuka": { "eyebrow": "Jadwal pelayanan", "judul": "Buka setiap hari kerja.", "lanjutan": "Cek dulu sebelum berangkat.", "deskripsi": "…" },
  "jam": { "eyebrow": "Jam loket kantor", "judul": "Datang pagi.", "lanjutan": "Antre lebih pendek." },
  "luarKantor": { "eyebrow": "Layanan di luar kantor", "judul": "Kami yang datang.", "lanjutan": "Ke kelurahan Anda.", "deskripsi": "…", "catatan": "Samsat Keliling hanya melayani pajak tahunan." }
}
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/pengaturan/keliling` | — | `200` dokumen di atas. Sebelum pertama kali disimpan: teks yang tertulis di HTML halaman Jadwal. |
| `PUT /api/pengaturan/keliling` | dokumen lengkap | `200` dokumen tersimpan; isian opsional yang kosong disimpan sebagai `""`, kunci lain dibuang. `judul` wajib di setiap bagian; `eyebrow` maks. 120, `judul` dan `lanjutan` maks. 80, `deskripsi` maks. 300, `catatan` maks. 160 karakter, semuanya teks polos tanpa karakter kontrol (`PlainText`). `422` mis. `luarKantor.judul` "Judul layanan di luar kantor wajib diisi.", `pembuka.deskripsi` "Paragraf pembuka maksimal 300 karakter.", `jam.eyebrow` "Teks kecil jam loket maksimal 120 karakter.", `luarKantor.catatan` "Catatan layanan di luar kantor tidak boleh hanya berisi spasi atau karakter tak terlihat.", atau `jam` "Bagian jam loket wajib diisi.". |

Penyimpanan tercatat di log aktivitas sebagai "memperbarui Layanan Luar Kantor"; dokumen yang sama tidak mencatat apa pun.

Kode: `app/Http/Controllers/Dashboard/SchedulePageController.php`, `app/Http/Requests/Dashboard/UpdateSchedulePageRequest.php`, `app/Models/Setting.php` (`SCHEDULE_PAGE`, `INITIAL_SCHEDULE_PAGE`). Tes: `tests/Feature/SchedulePageControllerTest.php`.

## Halaman Statis di dashboard

Dipakai halaman *Halaman Statis* di dashboard ([D-024](decisions.md#d-024--2026-10-14--halaman-statis-tersimpan-di-server-teks-html-tetap-sebagai-isi-awal)). Tamu mendapat `401`; pegawai yang tidak mengelola modul `halaman` mendapat `403` `{"message": "Modul Halaman Statis belum ditugaskan kepada Anda."}`.

```json
{
  "id": "01m4…", "slug": "kebijakan-privasi",
  "judul": "Data Anda secukupnya.", "judulLanjutan": "Dijaga sepenuhnya.",
  "pengantar": "Kebijakan privasi · berlaku sejak [tanggal terbit]",
  "isi": "<p>Kebijakan ini menjelaskan …</p><h2>Data yang kami kumpulkan.</h2><ul><li><p>…</p></li></ul>",
  "urutan": 0, "dibuat": "…", "diperbarui": "…"
}
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/koleksi/halaman` | — | `200` kedua halaman portal sesuai urutan. Halaman yang belum pernah disimpan memakai waktu dibuat sebagai `diperbarui`. |
| `GET /api/koleksi/halaman/{id}` | — | `200` satu halaman; `404` bila tidak ada. |
| `PATCH /api/koleksi/halaman/{id}` | sebagian dari `judul`, `judulLanjutan`, `pengantar`, `isi`, dan `slug` | `200`. Lanjutan judul dan teks kecil yang kosong disimpan sebagai `""`. `slug` boleh dikirim tetapi harus sama dengan nama berkas sekarang. Isi yang sama dengan yang tersimpan tidak disimpan dan tidak dicatat. `422` bila judul atau isi kosong, batas panjang terlampaui, nama berkas diubah (`{"slug": ["Nama berkas halaman tidak dapat diubah."]}`), teks berisi karakter kontrol, atau isi memuat HTML yang tidak ditulis editor, mis. `{"isi": ["Isi halaman memuat elemen <script> yang tidak didukung. Gunakan paragraf, subjudul, daftar, kutipan, dan tautan dari editor."]}`. |

Halaman tidak bisa ditambah atau dihapus: `POST /api/koleksi/halaman` mendapat `405`, dan `PUT /urutan` serta `POST /hapus` tidak ada.

Penyimpanan tercatat di log aktivitas sebagai "memperbarui Kebijakan Privasi" atau "memperbarui Syarat & Ketentuan".

Kode: `app/Http/Controllers/Dashboard/StaticPageController.php`, `app/Http/Requests/Dashboard/UpdateStaticPageRequest.php`, `app/Rules/RichText.php`, `app/Models/StaticPage.php`, `app/Policies/StaticPagePolicy.php`, `database/migrations/*_insert_initial_static_pages.php`. Tes: `tests/Feature/StaticPageControllerTest.php`.

## Jadwal Pemutakhiran di dashboard

Dipakai halaman *Jadwal Pemutakhiran* dan Ringkasan di dashboard ([D-025](decisions.md#d-025--2026-10-14--jadwal-pemutakhiran-tersimpan-di-server)). Tamu mendapat `401`. Semua pegawai boleh memakai `GET /api/koleksi/pemutakhiran`, tetapi hanya pengelola Jadwal Pemutakhiran dan Administrator yang mendapat semua standar; pegawai lain mendapat standar modul yang mereka kelola saja. Selain daftar dan standar modul sendiri, pegawai yang tidak mengelola modul `pemutakhiran` mendapat `403` `{"message": "Modul Jadwal Pemutakhiran belum ditugaskan kepada Anda."}`.

```json
{
  "id": "01m4…", "konten": "Jadwal Samsat Keliling", "modul": "keliling",
  "unit": "Seksi Penetapan dan Penagihan", "frekuensi": "Mingguan, setiap Jumat", "intervalHari": 7,
  "urutan": 1, "dibuat": "…", "diperbarui": "…"
}
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/koleksi/pemutakhiran` | — | `200` standar yang diikuti pengguna, sesuai urutan. |
| `GET /api/koleksi/pemutakhiran/{id}` | — | `200` satu standar bagi pengelola Jadwal Pemutakhiran atau pengelola modul standar itu; `404` bila tidak ada. |
| `POST /api/koleksi/pemutakhiran` | `konten`, `modul`, `unit`, `frekuensi`, `intervalHari` | `201` di akhir daftar. |
| `PATCH /api/koleksi/pemutakhiran/{id}` | sebagian isian di atas | `200`. Standar yang tidak berubah tidak dicatat. |
| `PUT /api/koleksi/pemutakhiran/urutan` | `{"ids": ["…"]}` | `204`. |
| `POST /api/koleksi/pemutakhiran/hapus` | `{"ids": ["…"]}` | `204`. |

Isian divalidasi seperti formulir dashboard: nama konten, penanggung jawab, dan frekuensi wajib (maks. 120 karakter, tanpa karakter kontrol); `modul` salah satu dari `keliling`, `dokumentasi`, `jam`, `layanan`, `berita`, `dokumen`, `papan`, atau `profil` (`{"modul": ["Modul ini tidak dapat dipantau."]}`); `intervalHari` bilangan bulat 1–730.

Penambahan, perubahan, urutan, dan penghapusan tercatat di log aktivitas dengan nama kontennya, mis. "memperbarui Jadwal Samsat Keliling".

Kode: `app/Http/Controllers/Dashboard/UpdateStandard*`, `app/Http/Requests/Dashboard/*UpdateStandard*`, `app/Models/UpdateStandard.php`, `app/Policies/UpdateStandardPolicy.php`, `database/migrations/*_insert_initial_update_standards.php`. Tes: `tests/Feature/UpdateStandardControllerTest.php`.

## Pengaturan Situs di dashboard

Dipakai tab *Situs* di halaman Pengaturan, sidebar, dan tautan ke portal di dashboard ([D-026](decisions.md#d-026--2026-10-14--pengaturan-situs-tersimpan-di-server-hanya-administrator-yang-menyimpan)). Tamu mendapat `401`. Semua pegawai boleh membacanya; pegawai selain Administrator yang menyimpan mendapat `403` `{"message": "Hanya Administrator yang dapat mengubah Pengaturan Situs."}`.

```json
{
  "namaPortal": "PINTU", "kepanjangan": "Portal Informasi dan Pelayanan",
  "namaInstansi": "UPTD Pendapatan Daerah Wilayah Kota Kupang", "namaSingkat": "Samsat Kota Kupang",
  "induk": "Badan Pendapatan dan Aset Daerah Provinsi Nusa Tenggara Timur", "deskripsi": "…",
  "urlPortal": "../", "hakCipta": "© 2026 UPTD Pendapatan Daerah Wilayah Kota Kupang · BPAD Provinsi NTT"
}
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/pengaturan/situs` | — | `200` dokumen di atas. Sebelum pertama kali disimpan: identitas yang tertulis di HTML portal. Bilah pengumuman bukan lagi bagian dokumen ini sejak [D-082](decisions.md#d-082--2026-10-25--bilah-pengumuman-pindah-ke-berita--pengumuman). |
| `PUT /api/pengaturan/situs` | dokumen lengkap | `200` dokumen tersimpan; isian opsional yang kosong disimpan sebagai `""`, dan kunci lain dibuang, termasuk `bilahPengumuman` yang masih dikirim dashboard lama (D-082). Isi yang sama dengan yang tersimpan tidak disimpan ulang. `422` bila nama portal, nama instansi, atau alamat portal kosong; batas panjang terlampaui; alamat portal bukan tautan portal yang sah; atau teks berisi karakter kontrol. |

Penyimpanan tidak tercatat di log aktivitas, karena log aktivitas disusun per modul.

Kode: `app/Http/Controllers/Dashboard/SiteController.php`, `app/Http/Requests/Dashboard/UpdateSiteRequest.php`, `app/Policies/SettingPolicy.php`, `app/Actions/SaveSetting.php`, `app/Models/Setting.php`. Tes: `tests/Feature/SiteControllerTest.php`.

## Bilah pengumuman di dashboard

Dipakai tab *Bilah pengumuman* di halaman Berita & Pengumuman ([D-082](decisions.md#d-082--2026-10-25--bilah-pengumuman-pindah-ke-berita--pengumuman)): bilah di atas daftar berita halaman Informasi, dan bila `beranda` di bawah pembuka Beranda, sebagai pengaturan `berita` milik modul Berita & Pengumuman. Teksnya ditulis sendiri (`sumber` `teks`) atau diambil dari satu tulisan terbit (`sumber` `tulisan`, `tulisan` = id tulisan) ([D-083](decisions.md#d-083--2026-10-25--bilah-pengumuman-dari-tulisan-dan-di-beranda)). Sebelumnya bagian Pengaturan Situs (D-026). Tamu mendapat `401`; pegawai yang tidak mengelola modul `berita` mendapat `403` `{"message": "Modul Berita & Pengumuman belum ditugaskan kepada Anda."}`.

```json
{ "aktif": true, "beranda": false, "sumber": "teks", "tulisan": null, "teks": "Program pemutihan denda PKB diperpanjang hingga 31 Desember 2026.", "tautanLabel": "Baca", "tautanUrl": "berita-detail.html" }
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/pengaturan/berita` | — | `200` bilah di atas. Sebelum pertama kali disimpan: bilah yang tertulis di HTML halaman Informasi. Bilah yang disimpan sebelum D-083 dilengkapi `beranda: false`, `sumber: "teks"`, `tulisan: null`. |
| `PUT /api/pengaturan/berita` | bilah lengkap | `200` bilah tersimpan; `aktif` dan `beranda` sebagai boolean, isian opsional yang kosong sebagai `""`, `tulisan` `null` bila `sumber` `teks`, kunci lain dibuang. `422`: `aktif` "Pilihan tampilkan bilah pengumuman wajib diisi." atau "… tidak valid."; `beranda` "Pilihan tampilkan di Beranda …"; `sumber` wajib, `teks` atau `tulisan`; selama tampil dengan `sumber` `tulisan`: `tulisan` "Pilih tulisan untuk bilah pengumuman." atau "Tulisan yang dipilih belum terbit atau sudah dihapus." (bilah yang dimatikan boleh menyimpan tulisan yang tidak terbit); selama tampil dengan `sumber` `teks`: `teks` "Teks pengumuman wajib diisi selama bilah pengumuman ditampilkan.", "Teks pengumuman maksimal 200 karakter."; `tautanLabel` maks. 30; `tautanUrl` maks. 300 dan harus tautan portal yang sah (`PortalLink`); teks tanpa karakter kontrol. |

Penyimpanan tercatat di log aktivitas sebagai "memperbarui Berita & Pengumuman"; bilah yang sama tidak mencatat apa pun. Migrasi `move_announcement_bar_to_its_own_setting` memindahkan bilah yang sudah tersimpan di dokumen `situs` ke dokumen `berita` beserta waktu simpannya, tanpa mengubah waktu dokumen `situs`.

Kode: `app/Http/Controllers/Dashboard/AnnouncementBarController.php`, `app/Http/Requests/Dashboard/UpdateAnnouncementBarRequest.php`, `app/Models/Setting.php` (`ANNOUNCEMENT_BAR`, `ANNOUNCEMENT_BAR_SOURCES`, `INITIAL_ANNOUNCEMENT_BAR`, `withAnnouncementBarDefaults()`). Tes: `tests/Feature/AnnouncementBarControllerTest.php`, `tests/Feature/MoveAnnouncementBarMigrationTest.php`.

## Integrasi AI di dashboard

Dipakai tab *Integrasi AI* di halaman Pengaturan ([D-085](decisions.md#d-085--2026-10-26--draf-berita-dengan-ai-dan-pengaturan-integrasi-ai)): API kompatibel OpenAI yang menulis draf berita. Hanya Administrator yang membaca, menyimpan, dan mengujinya; tamu mendapat `401`, pegawai lain `403` `{"message": "Hanya Administrator yang dapat mengatur Integrasi AI."}`. Kunci API tidak pernah dikirim balik.

```json
{ "baseUrl": "https://ai.sumopod.com/v1", "model": "gemini/gemini-4-argon", "tersimpan": false, "kunci": { "ada": true, "akhir": "AB12", "sumber": "env" } }
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/pengaturan/ai` | — | `200` pengaturan di atas. Sebelum disimpan, Base URL, model, dan kunci dari `.env` (`SUMOPOD_*`, `tersimpan: false`); `kunci.sumber` `pengaturan`, `env`, atau `null` bila tidak ada kunci sama sekali. |
| `PUT /api/pengaturan/ai` | `{"baseUrl", "model", "kunci", "hapusKunci"}` | `200` seperti `GET`. `kunci` kosong mempertahankan kunci tersimpan; `hapusKunci: true` menghapusnya (kembali ke `.env`). `422`: `baseUrl` "Base URL harus alamat lengkap yang diawali https://." (maks. 200); `model` wajib, maks. 120, hanya huruf, angka, dan `. _ - / : @ +`; `kunci` maks. 300, tanpa spasi; bila host Base URL berubah tanpa kunci baru: "Isi kunci API untuk alamat baru. Kunci yang tersimpan tidak dikirim ke alamat lain." |
| `POST /api/pengaturan/ai/uji` | `{"baseUrl", "model", "kunci"}` (kunci kosong = kunci yang dipakai) | `200` `{"terhubung", "pesan", "penyedia", "model", "detik"}`: satu permintaan singkat ke model; `penyedia` berisi pesan galat penyedia dengan kunci disamarkan. Validasi sama dengan `PUT`; `429` setelah 5 uji per menit. |

Kunci disimpan di dokumen `ai` sebagai `kunci` terenkripsi `APP_KEY`; kunci yang tidak bisa dibuka diabaikan dan `.env` dipakai. Penyimpanan tidak masuk log aktivitas (dokumen tanpa modul, seperti Pengaturan Situs); log aplikasi mencatat siapa yang menyimpan dan apakah kuncinya berubah.

Kode: `app/Http/Controllers/Dashboard/AiIntegrationController.php`, `app/Http/Requests/Dashboard/AiIntegrationRules.php`, `UpdateAiIntegrationRequest.php`, `TestAiIntegrationRequest.php`, `app/Actions/TestAiConnection.php`, `app/Support/AiSettings.php`, `AiConnection.php`, `AiClient.php`, `app/Policies/SettingPolicy.php`. Tes: `tests/Feature/AiIntegrationControllerTest.php`.

## Kuesioner di dashboard

Dipakai tab *Kuesioner* di halaman Pengaturan ([D-098](decisions.md#d-098--2026-11-20--kuesioner-bisa-ditutup-dan-dibuka-lagi-dari-pengaturan--kuesioner)): apakah setiap kuesioner di `/kuesioner` menerima jawaban, dan sejak kapan. Semua pegawai yang login boleh membacanya; hanya Administrator yang menyimpan (pegawai lain `403` `{"message": "Hanya Administrator yang dapat membuka atau menutup kuesioner."}`, tamu `401`).

```json
{ "wajibPajak": { "dibuka": true, "sejak": null }, "operator": { "dibuka": false, "sejak": "2026-11-20T05:15:00+00:00" } }
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/pengaturan/kuesioner` | — | `200` dokumen di atas. Sebelum pertama disimpan, keduanya `dibuka: true` dan `sejak: null`. |
| `PUT /api/pengaturan/kuesioner` | `{"wajibPajak": {"dibuka": true}, "operator": {"dibuka": false}}` | `200` seperti `GET`. `sejak` diisi server dengan waktu sekarang bila status kuesioner itu berubah, dan tetap bila tidak; `sejak` dari permintaan diabaikan. Menyimpan status yang sama tidak mengubah dokumen. `422`: kuesioner yang tidak dikirim ("Status Kuesioner Petugas Operator wajib diisi."), bukan objek ("… tidak valid."), atau `dibuka` selain `true`/`false` ("… harus dibuka atau ditutup."; `1` dan `"0"` ditolak). |

Seperti Pengaturan Situs, dokumen `kuesioner` tidak milik modul mana pun dan tidak masuk log aktivitas.

Kode: `app/Http/Controllers/Dashboard/QuestionnaireController.php`, `app/Http/Requests/Dashboard/UpdateQuestionnaireRequest.php`, `app/Actions/SaveQuestionnaireStatus.php`, `app/Models/Setting.php` (`QUESTIONNAIRE`, `INITIAL_QUESTIONNAIRE`, `questionnaires()`), `app/Policies/SettingPolicy.php`. Tes: `tests/Feature/QuestionnaireControllerTest.php`.

## Halaman Ikhtisar di dashboard

Dipakai tab *Halaman Ikhtisar* di halaman Pengaturan ([D-100](decisions.md#d-100--2026-11-23--halaman-ikhtisar-di-laporan-penerimaan-dengan-sakelar-dan-saringan-dashboard)): sakelar yang membuka halaman `/laporan-penerimaan` untuk siapa saja tanpa login sampai dinonaktifkan. Pengaturan `ikhtisar` tanpa modul; semua pegawai bisa membacanya, hanya Administrator yang mengubahnya (pegawai lain `403` `{"message": "Hanya Administrator yang dapat mengaktifkan atau menonaktifkan halaman Ikhtisar."}`), tamu `401`.

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/pengaturan/ikhtisar` | — | `200` `{"aktif": false, "sejak": null, "alamat": "https://…/laporan-penerimaan"}`; nonaktif dan `sejak` `null` sebelum pertama diaktifkan. |
| `PUT /api/pengaturan/ikhtisar` | `{"aktif": true}` | `200` dengan bentuk yang sama. `sejak` diisi server saat status berubah; kiriman `sejak` diabaikan, dan menyimpan status yang sama tidak mengubah apa pun. Setiap perubahan tercatat di log aktivitas modul `penerimaan` ("mengaktifkan"/"menonaktifkan", "Halaman Ikhtisar /laporan-penerimaan"). `422`: "Pilih aktif atau nonaktif." atau "Status halaman harus aktif atau nonaktif." (boolean ketat). |

Kode: `app/Http/Controllers/Dashboard/OverviewStatusController.php`, `app/Http/Requests/Dashboard/UpdateOverviewStatusRequest.php`, `app/Actions/SaveOverviewStatus.php`, `app/Models/Setting.php` (`OVERVIEW`, `INITIAL_OVERVIEW`, `overview()`), `app/Policies/SettingPolicy.php`. Tes: `tests/Feature/OverviewStatusTest.php`.

## `GET /api/ikhtisar`

Angka halaman Ikhtisar di `/laporan-penerimaan` ([D-099](decisions.md#d-099--2026-11-23--halaman-ikhtisar-untuk-rapat-dibuka-lewat-tautan-rahasia), [D-100](decisions.md#d-100--2026-11-23--halaman-ikhtisar-di-laporan-penerimaan-dengan-sakelar-dan-saringan-dashboard)) untuk siapa saja selama Administrator mengaktifkan halaman. Tanpa sesi dan cookie, `Cache-Control: no-store`.

| Hal | Perilaku |
|---|---|
| Sakelar | Diperiksa `EnsureOverviewIsOpen` sebelum permintaan dibaca: selama halaman nonaktif (juga sebelum pertama diaktifkan) selalu `403` `{"message": "Halaman ini sedang dinonaktifkan oleh Administrator PINTU."}`, apa pun parameternya. |
| Parameter | `dari` dan `sampai` (`Y-m-d`, berdua, paling lama 366 hari) dan saringan Laporan Penerimaan: `loket[]`, `jenisDaftar[]`, `jenisKendaraan[]`, `kepemilikan[]`, `warnaPlat[]`, `merk[]`, `uptAsal[]`, `kecamatan[]`, `kelurahan[]` (daftar nilai, maks. 500, tiap nilai maks. 80 karakter) dan `tunggakan` (`ada`, `tidak`), dengan pesan galat yang sama seperti `GET /api/penerimaan/laporan`. `422` untuk parameter lain (termasuk `periode` D-099 dan `k`), rentang yang tidak lengkap, terbalik, atau lebih dari setahun. |
| Periode | Tanpa `dari` dan `sampai`: tanggal 1 bulan tanggal STS terakhir L sampai L (bukan hari ini; hari ini WITA bila belum ada STS). |
| Batas laju | 120 permintaan per menit per alamat (`PINTU_IKHTISAR_REQUESTS_PER_MINUTE`), terpisah dari API publik; `429` "Terlalu banyak permintaan. Silakan coba lagi sebentar lagi." |

```json
{
  "dari": "2026-11-01", "sampai": "2026-11-20",
  "pembaruan": {
    "stsTerakhir": "2026-11-20", "tersedia": {"awal": "2026-09-01", "akhir": "2026-11-20"},
    "loket": [{"nilai": "kantor", "nama": "Loket SAMSAT", "sampaiTanggal": "2026-11-20"}],
    "belumDiimpor": [{"kunci": "keliling-02", "nama": "Samsat Keliling 02", "jenis": "keliling"}],
    "dataPotensi": {"tanggal": "2026-10-16", "selesai": "2026-10-18T02:00:00+00:00"}
  },
  "penerimaan": {"ringkasan": {…}, "pembanding": {…}, "rincian": {"loket", "jenisDaftar", "jenisKendaraan", "kepemilikan", "uptAsal", "kecamatan", "kelurahan", "tanggal"}, "pilihan": {…}, "loketBuka": []},
  "realisasi": {"cakupan", "tahun", "bulan", "sampai", "tersedia", "saldoKosong", "sampaiTanggal", "loket", "baris", "target": {"tahun", "pkb", "bbn", "dendaPkb", "dendaBbn", "saldoAwal"}},
  "realisasiKotaKupang": {…},
  "pemetaan": {"tanggal", "selesai", "jumlah", "kecamatan", "tunggakan", "jenis", "bulan", "kolom"},
  "pembayaran": {"dataPotensi", "sts", "jumlah", "kecamatan", "lainnya", "baru", "jenisDaftar"}
}
```

- `pembaruan.loket`: tanggal terakhir berkas STS setiap loket (`MAX(tanggal_akhir)` impornya), terbaru dulu. `belumDiimpor`: loket yang menurut jadwal melayani pada tanggal L tetapi belum diimpor sampai tanggal itu.
- `penerimaan`: sama dengan `GET /api/penerimaan/laporan` untuk periode dan saringan itu, dari semua impor (juga yang belum tampil di portal), tanpa rincian merek dan warna plat (keduanya hanya saringan). `pilihan` berisi nilai setiap saringan dalam periode itu, tanpa memperhitungkan saringan lain. `loketBuka` hanya untuk periode satu hari. Saringan hanya berlaku untuk `penerimaan`; `realisasi`, `pemetaan`, dan `pembayaran` tidak berubah olehnya.
- `realisasi`: Form I bulan tanggal `sampai`, sampai tanggal itu kecuali bila tanggal itu akhir bulan (lihat `GET /api/penerimaan/realisasi`); target tanpa `diperbarui` dan `oleh`, atau `null`. `realisasiKotaKupang`: Form I.I bulan yang sama dengan bentuk yang sama ([D-101](decisions.md#d-101--2026-11-23--realisasi-penerimaan-kota-kupang-form-ii)).
- `pemetaan`: ringkasan Data Potensi terakhir untuk semua bulan jatuh tempo (lihat `GET /api/pemetaan/ringkasan`) tanpa hasil kunjungan lapangan dan tanpa data impor (nama berkas, pengimpor), ditambah `kolom` tabel wilayah pilihan Administrator; `null` sebelum Data Potensi pertama diimpor.
- `pembayaran` (Irisan 2): kepatuhan Data Potensi berdampingan dengan transaksi bayar PKB di loket sejak tanggalnya, **tidak bergantung pada periode**; `null` sebelum Data Potensi pertama diimpor.
  ```json
  { "dataPotensi": {"tanggal": "2026-10-16"}, "sts": {"dari": "2026-10-16", "sampai": "2026-11-20"},
    "jumlah": {"kendaraan": 600, "taat": 331, "belumBayar": 125, "menunggak": 144, "bayar": 1037},
    "kecamatan": [{"kunci": "ALAK", "nama": "Alak", "kendaraan": 83, "taat": 49, "belumBayar": 15, "menunggak": 19, "bayar": 166, "kelurahan": [{"nama": "ALAK", "kendaraan": 7, "…": 0}]}],
    "lainnya": {"kendaraan": 0, "taat": 0, "belumBayar": 0, "menunggak": 0, "bayar": 3}, "baru": 79,
    "jenisDaftar": [{"nilai": "Teliti Ulang / Pengesahan", "transaksi": 812}] }
  ```
  - `kendaraan`, `taat`, `belumBayar` (jatuh tempo dan terlambat < 1 tahun), `menunggak`: Data Potensi per tanggal penetapannya (bila kosong, tanggal WITA selesai diimpor).
  - `bayar`: transaksi STS semua loket dengan `pkb + tunggakan > 0` dari tanggal itu (inklusif) sampai tanggal STS terakhir, tanpa jenis daftar `BARU` (huruf besar/kecil sama); kendaraan baru dihitung di `baru`. Transaksi, bukan kendaraan unik (NOPOL hanya disimpan 7 hari, D-079).
  - Kelurahan dicocokkan dengan `Kecamatan::officialKelurahan()` (huruf besar/kecil, spasi, tanda hubung, titik, awalan "Kel."/"Kelurahan", dan 1/2 sebagai I/II diabaikan); kecamatan dari daftar resmi, bukan kolom kecamatan STS. Transaksi yang kolom kecamatannya terisi di luar enam kecamatan Kota Kupang (mis. MERDEKA, KUPANG TIMUR) dihitung di luar kota; kecamatan kosong atau `-` mengikuti kelurahannya. Semua 6 kecamatan dan 51 kelurahan dikirim, juga yang nol. Kendaraan Data Potensi dan transaksi STS di luar kota atau yang kelurahannya di luar daftar masuk `lainnya`, sehingga `jumlah` = semua kecamatan + `lainnya`.
  - `sts` `null` bila belum ada STS atau tanggal Data Potensi sesudah STS terakhir; semua `bayar` lalu 0.
  - `jenisDaftar`: transaksi yang membayar PKB atau tunggakan dalam jendela itu per jenis daftar (termasuk `BARU`), terbanyak dulu.
- Jawaban tidak pernah memuat NOPOL, nama, alamat, telepon, atau rincian STS wajib pajak, maupun nama pegawai.

Halaman `/laporan-penerimaan` (`resources/views/ikhtisar.blade.php`, aplikasi `resources/js/ikhtisar`) dilayani `OverviewPageController` tanpa angka, dengan header `Cache-Control: no-store, private`, `X-Robots-Tag: noindex, nofollow`, dan `Referrer-Policy: no-referrer`, tanpa cookie. `/ikhtisar` (alamat D-099) dialihkan permanen ke sana. Periode yang dipilih tercatat di alamat halaman (`?mode=&dari=&sampai=`).

Kode: `app/Http/Controllers/OverviewController.php`, `app/Http/Controllers/OverviewPageController.php`, `app/Http/Middleware/EnsureOverviewIsOpen.php`, `app/Http/Requests/ShowOverviewRequest.php`, `app/Actions/BuildOverview.php`, `app/Actions/ListLatestRevenueDates.php`, `app/Actions/CountPaymentsSincePotential.php`, `app/Enums/Kecamatan.php` (`officialKelurahan()`). Tes: `tests/Feature/OverviewTest.php`, `tests/Feature/OverviewPageTest.php`, `tests/Feature/OverviewPaymentsTest.php`, `tests/Unit/Enums/KecamatanTest.php`.

## Tampilan di dashboard

Dipakai tab *Tampilan* di halaman Pengaturan ([D-057](decisions.md#d-057--2026-10-17--tema-portal-dan-dashboard-rencana-dan-keputusan-awal), [rencana](rencana-tema-situs.md)): tema portal dan dashboard masing-masing. Seperti Pengaturan Situs, tamu mendapat `401`, semua pegawai boleh membacanya, dan pegawai selain Administrator yang menyimpan atau meminta pratinjau mendapat `403` `{"message": "Hanya Administrator yang dapat mengubah Tampilan."}`. Penyimpanan tidak tercatat di log aktivitas.

```json
{
  "portal":    { "aksen": "#2B63F6", "latar": "hangat", "hurufTeks": "sistem", "hurufJudul": "sama", "sudut": "sedang", "skala": 100, "tebalJudul": 600, "gelap": "#0F1319", "panel": "#0A0A0C", "navbar": "gelap", "kaca": "mati", "mode": "terang", "motif": "polos", "kejelasanMotif": 40 },
  "dashboard": { "aksen": "#2B63F6", "latar": "hangat", "hurufTeks": "sistem", "hurufJudul": "sama", "sudut": "sedang", "skala": 100, "tebalJudul": 600, "gelap": "#0F1319" }
}
```

- `aksen`: `#RRGGBB`, disimpan dengan huruf kapital. Warna turunannya dibuat server dan disesuaikan agar teks tetap terbaca (kontras ≥ 4,5:1); `#2B63F6` memakai warna rancangan tangan PINTU.
- `latar`: `hangat` (bawaan), `netral`, `sejuk`. `sudut`: `tegas`, `sedang` (bawaan), `membulat`. `skala`: `90`, `100` (bawaan), `110`, `120` (bilangan bulat); dokumen yang disimpan sebelum ada skala dibaca dengan `100`. `tebalJudul` (ketebalan judul): `600` (bawaan), `700`, `800` (bilangan bulat); dokumen lama dibaca `600`.
- `gelap`: `#RRGGBB`, disimpan dengan huruf kapital; bawaan `#0F1319`, dokumen lama dibaca bawaan. Warna latar tombol gelap dan navigasi (portal) atau tombol utama (dashboard); server memakainya sebagai warna gelap dengan kecerahan OKLCH paling tinggi 0,28 yang terbaca di bawah teks putih (portal juga teks abu dan aksen panel).
- `panel` (hanya bagian `portal`): `#RRGGBB`, huruf kapital; bawaan `#0A0A0C`, dokumen lama dibaca bawaan. Warna panel gelap (papan layanan, dasbor layanan, kotak cek pajak, media, layar TV); server memakainya dengan kecerahan OKLCH paling tinggi 0,22 dan menjaga teks putih, teks abu, dan aksen panel terbaca. Bagian `dashboard` tidak punya `panel`; kunci itu dibuang bila dikirim.
- `navbar` (hanya bagian `portal`): `gelap` (bawaan, mengikuti warna gelap) atau `#RRGGBB` (huruf kapital); navbar terang membuat teks, logo, dan tombolnya gelap; server menyesuaikan warnanya bila tautan navbar kurang terbaca. `kaca` (hanya bagian `portal`): `mati` (bawaan), `halus`, `sedang`, `kuat`. Dokumen lama dibaca `gelap` dan `mati`; bagian `dashboard` tidak punya keduanya.
- `motif` (hanya bagian `portal`, [D-073](decisions.md#d-073--2026-10-21--motif-latar-portal)): `polos` (bawaan) atau `titik`; dokumen lama dibaca `polos`. Motif latar halaman portal yang berheader bersama (`body:has(.nav-wrap)`): Login Pegawai, Aktivasi, dan layar TV tetap polos. `kejelasanMotif` (hanya bagian `portal`, [D-074](decisions.md#d-074--2026-10-21--kejelasan-motif-latar-portal)): `10`–`100` kelipatan 10 (bilangan bulat), bawaan `40`, dokumen lama dibaca `40`; 100 = titik seperti D-073.
- `mode` (hanya bagian `portal`): `terang` (bawaan) atau `gelap`, untuk semua pengunjung; dokumen lama dibaca `terang`. Bagian `dashboard` tidak punya `mode` (mode gelap dashboard pilihan tiap pegawai); kunci itu dibuang bila dikirim.
- `hurufTeks`: `sistem` (bawaan), `inter`, `plus-jakarta-sans`, `source-sans-3`, `ibm-plex-sans`, `nunito-sans` (huruf yang punya angka berlebar sama). `hurufJudul`: `sama` (mengikuti huruf teks), `sistem`, salah satu huruf teks, `dm-sans`, `manrope`, atau `lexend`.

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/pengaturan/tema` | — | `200` dokumen di atas; tampilan bawaan sebelum pertama kali disimpan. |
| `PUT /api/pengaturan/tema` | dokumen lengkap | `200` dokumen tersimpan, tanpa kunci lain. `422` bila sebuah bagian hilang, warna bukan `#RRGGBB`, atau pilihan di luar daftar (mis. Manrope sebagai huruf teks). `/tema-portal.css` dan `/tema-dashboard.css` langsung memakai isi barunya. |
| `GET /api/pengaturan/tema/riwayat` | — | `200` lima tema terakhir yang disimpan, terbaru dulu (yang pertama sedang dipakai): `[{id, tema, disimpan, oleh}]`; `oleh` nama Administrator yang menyimpan, `null` bila akunnya sudah dihapus; pengaturan yang ditambahkan sesudah tema itu disimpan diisi nilai bawaan. Hanya penyimpanan yang mengubah isi yang dicatat. |
| `POST /api/pengaturan/tema/tautan-pratinjau` | dokumen lengkap, belum disimpan | `201` `{tautan, berlaku}`: tautan `/pratinjau-tema/{token 40 karakter}` yang berlaku 30 menit. Membukanya memasang cookie terenkripsi `pintu_pratinjau_tema` lalu mengarah ke beranda; selama berlaku, `/tema-portal.css` menyajikan bagian `portal` yang belum disimpan kepada peramban itu, dengan pita "Pratinjau tema · belum disimpan". Tautan yang kedaluwarsa hanya mengarah ke beranda dan menghapus cookie; `/pratinjau-tema/selesai` mengakhiri pratinjau. Validasi sama dengan `PUT`; tidak ada yang disimpan. |
| `POST /api/pengaturan/tema/pratinjau` | dokumen lengkap, belum disimpan | `200` `{portal: {variabel, huruf, gelap, panel, navbar, tutupanKaca, kontras}, dashboard: {aksen, gelap, css, kontras}}`: semua variabel portal yang bisa diatur tema dengan nilai pilihan ini (untuk contoh portal), aturan `@font-face` huruf portal, warna gelap masing-masing bagian, warna panel portal, warna navbar sendiri sesudah disesuaikan (`null` bila mengikuti warna gelap), tutupan glass yang dipakai (0–1, `null` tanpa glass) dan warna merek dashboard sesudah disesuaikan, isi `tema-dashboard.css` untuk pilihan ini, dan rasio kontras pasangan warna yang memuat teks (`[{pasangan, rasio}]`). Tidak ada yang disimpan; validasi sama dengan `PUT`. |

Kode: `app/Http/Controllers/Dashboard/ThemeController.php`, `ThemePreviewController.php`, `ThemeRevisionController.php`, `ThemePreviewLinkController.php`, `app/Http/Controllers/ThemePreviewPageController.php`, `app/Actions/SaveTheme.php`, `app/Support/ThemePreview.php`, `app/Http/Requests/Dashboard/UpdateThemeRequest.php`, `app/Support/ThemePalette.php`, `app/Support/ThemeVariables.php`, `app/Enums/Theme{Font,Background,Corners}.php`, `app/Actions/BuildThemeStylesheet.php`. Tes: `tests/Feature/ThemeControllerTest.php`, `ThemeRevisionTest.php`, `ThemePreviewLinkTest.php`, `ThemeStylesheetTest.php`, `tests/Unit/Support/`.

## Profil akun di dashboard

Dipakai tab *Akun* di halaman Pengaturan dan menu pengguna di dashboard ([D-027](decisions.md#d-027--2026-10-14--profil-akun-tersimpan-di-server-nama-dan-surel-mengikuti-akun)). Setiap pegawai yang masuk hanya membaca dan mengubah profilnya sendiri; tamu mendapat `401`.

```json
{ "nama": "Maria Pegawai", "jabatan": "Pengelola Data", "unit": "Subbagian Tata Usaha", "peran": "Pemeriksa", "email": "" }
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/pengaturan/akun` | — | `200` profil di atas. `nama` dan `email` berasal dari akun (`email` kosong `""` bila tidak ada); jabatan, unit, dan peran kosong sampai diisi. |
| `PUT /api/pengaturan/akun` | `jabatan`, `unit`, `peran`; `nama` dan `email` boleh ikut dikirim | `200` profil tersimpan; jabatan dan unit yang kosong disimpan sebagai `""`. `422` bila `peran` kosong atau bukan Penyedia, Pemeriksa, Penyetuju, atau Pengelola publikasi; jabatan atau unit lebih dari 120 karakter atau berisi karakter kontrol; atau `nama`/`email` berbeda dari akun (`{"nama": ["Nama mengikuti akun dan hanya dapat diubah Administrator di Akun Pegawai."]}`). |

Penyimpanan profil tidak dicatat di log aktivitas.

Kode: `app/Http/Controllers/Dashboard/OwnAccountController.php`, `app/Http/Requests/Dashboard/UpdateOwnAccountRequest.php`, `app/Models/User.php`. Tes: `tests/Feature/OwnAccountControllerTest.php`.

## Aplikasi & Situs di dashboard

Dipakai halaman *Aplikasi & Situs* di dashboard ([D-054](decisions.md#d-054--2026-10-17--halaman-aplikasi--situs)), di bagian Alat Bantu. Tamu mendapat `401`; pegawai yang tidak mengelola modul `aplikasi` mendapat `403` `{"message": "Modul Aplikasi & Situs belum ditugaskan kepada Anda."}`. Perubahan langsung tampil di portal; tidak ada alur publikasi.

```json
{
  "id": "01m5…", "nama": "PRO NTT", "namaLengkap": "Pajak Retribusi Online NTT",
  "keterangan": "Bayar Pajak Tahunan kendaraan secara online dari ponsel. …",
  "jenis": "android", "pengelola": "bpad",
  "tautan": "https://play.google.com/store/apps/details?id=com.iwana.betantt&hl=en",
  "logo": "https://…/assets/img/aplikasi/pro-ntt-240.webp", "urutan": 1, "dibuat": "…", "diperbarui": "…"
}
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/koleksi/aplikasi` | — | `200` semua aplikasi sesuai urutan. |
| `GET /api/koleksi/aplikasi/{id}` | — | `200` satu aplikasi; `404` bila tidak ada. |
| `POST /api/koleksi/aplikasi` | isi aplikasi seperti di atas | `201` di akhir daftar; dicatat "menambahkan". |
| `PATCH /api/koleksi/aplikasi/{id}` | sebagian isi | `200`; perubahan dicatat "memperbarui", simpan ulang tanpa perubahan tidak dicatat. Logo yang dikirim balik tanpa perubahan (alamat lengkap atau nilai tersimpannya) bukan perubahan, termasuk logo bawaan daftar awal yang bukan unggahan; `logo: null` menghapus logo. |
| `PUT /api/koleksi/aplikasi/urutan` | `{"ids": ["…"]}` | `204`. Aplikasi yang tidak disebut tetap berurutan di belakang; waktu `diperbarui` tidak berubah. `422` bila daftar tidak cocok dengan data terbaru. |
| `POST /api/koleksi/aplikasi/hapus` | `{"ids": ["…"]}` | `204`; logo unggahannya ikut terhapus, logo bawaan tetap di situs. |

Isi divalidasi seperti formulir dashboard: nama (maks. 60 karakter) wajib; nama lengkap maks. 160 dan keterangan maks. 300, boleh kosong (disimpan `""`); `jenis` `situs` atau `android`; `pengelola` `bpad` atau `uptd`; `tautan` wajib (maks. 500), alamat lengkap `http(s)://…` atau halaman portal (mis. `index.html`), dan untuk `android` harus halaman Google Play (`https://play.google.com/store/apps/…`, "Aplikasi Android ditautkan ke halamannya di Google Play …"); tanpa karakter kontrol. Logo baru harus alamat unggahan PINTU untuk tujuan `aplikasi` yang belum dipakai aplikasi lain ("Logo harus diunggah lewat dashboard.", "Logo ini sudah dipakai aplikasi lain. Unggah ulang logonya."). `logo` di respons selalu alamat lengkap: logo bawaan disimpan sebagai jalur `assets/img/aplikasi/…` dan diberi alamat situs.

Kode: `app/Http/Controllers/Dashboard/AgencyApp*`, `app/Http/Requests/Dashboard/*AgencyApp*`, `app/Models/AgencyApp.php`, `app/Policies/AgencyAppPolicy.php`, `database/migrations/*_insert_initial_agency_apps.php`. Tes: `tests/Feature/AgencyAppControllerTest.php`.

## Unggahan di dashboard

Penyimpanan berkas dari dashboard ([D-028](decisions.md#d-028--2026-10-14--unggahan-disimpan-di-laravel-cloud-object-storage)). Tamu mendapat `401`. Dashboard memakainya untuk tujuan yang modulnya sudah di server, saat ini `visiMisi`, `profil` ([D-029](decisions.md#d-029--2026-10-14--foto-tentang-uptd-dan-maklumat-diunggah-ke-server-profil-disusun-dari-renstra-dan-rpjmd)), `dokumen` ([D-030](decisions.md#d-030--2026-10-14--regulasi--unduhan-tersimpan-di-server-dengan-alur-persetujuan)), `berita` ([D-031](decisions.md#d-031--2026-10-14--berita--pengumuman-tersimpan-di-server-pengelola-berita-menerbitkan-sendiri)), `dokumentasi` ([D-032](decisions.md#d-032--2026-10-14--dokumentasi-kegiatan-tersimpan-di-server-galeri-disusun-per-bulan)), `unit` ([D-033](decisions.md#d-033--2026-10-14--struktur-organisasi-tersimpan-di-server-nip-pejabat-tidak-ditampilkan-di-portal)), `beranda` untuk logo mitra ([D-037](decisions.md#d-037--2026-10-14--mitra-satu-atap-memakai-logo-inisial-sebagai-cadangan)), dan `aplikasi` untuk logo aplikasi ([D-054](decisions.md#d-054--2026-10-17--halaman-aplikasi--situs)). Aplikasi Absensi PINTU memakai tujuan `absensi` ([D-034](decisions.md#d-034--2026-10-14--absensi-lapangan-tersimpan-di-server-petugas-clock-in-lewat-aplikasi-absen)).

| Alamat | Permintaan | Respons |
|---|---|---|
| `POST /api/unggah` | `multipart/form-data`: `modul` (tujuan: `berita`, `dokumentasi`, `dokumen`, `unit`, `visiMisi`, `profil`, `beranda`, `aplikasi`, atau `absensi`) dan `berkas` | `201` `{ "nama": "Foto Loket.jpg", "ukuran": 182400, "tipe": "image/jpeg", "url": "…" }`. `url` adalah alamat bucket publik, atau `/api/berkas/{id}` untuk foto absensi. `403` bila pegawai tidak mengelola modul tujuan, mis. `{"message": "Modul Berita & Pengumuman belum ditugaskan kepada Anda."}`; foto absensi boleh diunggah semua pegawai. `422` bila tujuan tidak dikenal, berkas kosong, formatnya tidak sesuai tujuan menurut isinya (`{"berkas": ["Format berkas harus JPG, PNG, atau WebP."]}`), gambar lebih dari 5 MB atau 25 megapiksel, atau dokumen lebih dari 10 MB. `429` setelah 30 unggahan per menit. |
| `GET /api/berkas/{id}` | — | `200` isi berkas privat dengan `Content-Type` hasil deteksi, `X-Content-Type-Options: nosniff`, dan `Cache-Control: no-store, private`. Hanya bagi pengunggahnya dan Administrator; pegawai lain mendapat `403` `{"message": "Berkas ini tidak dapat Anda buka."}`. `404` untuk berkas publik dan berkas yang tidak ada. |

Format per tujuan: gambar (JPG, PNG, WebP) untuk semua tujuan kecuali `visiMisi`; `dokumen` juga menerima PDF, DOCX, dan XLSX; `visiMisi` hanya PDF. Gambar disimpan ulang oleh server tanpa metadata dan paling panjang 1600 px; dokumen disimpan apa adanya. Nama berkas asli hanya untuk tampilan; nama simpannya acak.

Berkas yang belum dipakai konten tersimpan dihapus otomatis setelah sehari.

Kode: `app/Http/Controllers/Dashboard/UploadController.php`, `app/Http/Requests/Dashboard/StoreUploadRequest.php`, `app/Actions/StoreUpload.php`, `app/Enums/UploadTarget.php`, `app/Models/Upload.php`, `app/Policies/UploadPolicy.php`. Tes: `tests/Feature/UploadControllerTest.php`.

## Pesan & Pengaduan di dashboard

Dipakai halaman *Pesan & Pengaduan* di dashboard ([D-016](decisions.md#d-016--2026-10-13--pesan--pengaduan-tersimpan-di-server)). Tamu mendapat `401`; pegawai yang tidak mengelola modul `pesan` mendapat `403` `{"message": "Modul Pesan & Pengaduan belum ditugaskan kepada Anda."}`.

```json
{
  "id": "01m4…", "tiket": "PINTU-7KQ2MX", "tautanLacak": "https://…/pesan/AbCdEfGhIjKlMnOpQrStUv", "jenis": "pengaduan", "nama": "Yohanes", "kontak": "081234567890",
  "layanan": "Samsat Keliling", "isi": "…", "sumber": "formulir", "status": "diproses",
  "diterima": "2026-10-13T08:00:00+00:00", "ditangani": "Maria Bria",
  "tanggapan": [{ "id": "01m4…", "isi": "…", "untukPelapor": true, "oleh": "Maria Bria", "waktu": "2026-10-13T09:00:00+00:00" }],
  "urutan": 0, "dibuat": "…", "diperbarui": "…"
}
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/koleksi/pesan` | — | `200` semua pesan, terbaru lebih dulu, dengan tanggapannya. |
| `GET /api/koleksi/pesan/{id}` | — | `200` satu pesan; `404` bila tidak ada. |
| `POST /api/koleksi/pesan` | `{"jenis", "nama", "kontak", "layanan", "isi", "sumber"}`; nama dan kontak boleh kosong | `201`. Server mengisi tiket, kode lacak, status `baru`, dan waktu terima; nilai lain dari klien diabaikan. Dicatat sebagai "mencatat PINTU-…". |
| `PATCH /api/koleksi/pesan/{id}` | sebagian dari `{"status", "tanggapan"}` | `200`. `status`: `baru`, `diproses`, atau `selesai`. `tanggapan` adalah daftar lengkap seperti di dashboard; butir yang ID-nya belum ada di server ditambahkan atas nama akun yang masuk (hanya `isi`, maks. 2.000 karakter teks polos, dan `untukPelapor` yang dipakai: `true` menampilkannya di halaman lacak pesan tanpa nama petugas, selain itu catatan internal; [D-058](decisions.md#d-058--2026-10-17--lacak-pesan-dan-pengaduan-oleh-pengirim)), butir lama dibiarkan. Isian pengirim dan `ditangani` diabaikan. Pegawai yang pertama memproses atau menanggapi menjadi `ditangani`. Dicatat sebagai "menanggapi", "memproses", "menyelesaikan", atau "menandai baru", dengan target nomor tiket. |
| `POST /api/koleksi/pesan/hapus` | `{"ids": ["…"]}` | `204`. Hanya Administrator; pegawai lain `403` `{"message": "Hanya Administrator yang dapat menghapus pesan. Tandai selesai untuk menutupnya."}`. Tanggapan ikut terhapus. |

Kontak harus berupa email atau nomor telepon/WhatsApp (min. 9 angka); layanan salah satu dari *Umum / portal PINTU*, *Pajak tahunan*, *Perpanjangan STNK 5 tahun*, *Mutasi & balik nama*, *Duplikat STNK*, *Samsat Keliling*.

Kode: `app/Http/Controllers/Dashboard/MessageController.php`, `MessageDeletionController.php`, `app/Http/Requests/Dashboard/*Message*`, `app/Actions/ReceiveMessage.php`, `UpdateMessage.php`, `app/Models/Message.php`, `MessageResponse.php`, `app/Policies/MessagePolicy.php`, `app/Rules/ContactAddress.php`. Tes: `tests/Feature/MessageControllerTest.php`.

## Absensi Lapangan di dashboard

Dipakai halaman *Absensi Lapangan* di dashboard ([D-034](decisions.md#d-034--2026-10-14--absensi-lapangan-tersimpan-di-server-petugas-clock-in-lewat-aplikasi-absen)). Tamu mendapat `401`; pegawai selain Administrator mendapat `403` `{"message": "Hanya Administrator yang dapat mengelola kegiatan lapangan."}`. Perubahan kegiatan tidak dicatat di log aktivitas.

```json
{
  "id": "01m4…", "nama": "Tilang gabungan Jl. El Tari", "tanggal": "2026-10-20", "tempat": "Depan Kantor Gubernur",
  "lat": -10.1637, "lng": 123.5974, "radius": 150, "catatan": "",
  "petugas": [{ "id": "01m4…", "nama": "…", "nip": "…" }],
  "jumlahHadir": 1, "dibuat": "…", "diperbarui": "…"
}
```

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/absensi/kegiatan` | — | `200` semua kegiatan, tanggal terbaru lebih dulu lalu menurut nama; petugas urut nama. |
| `GET /api/absensi/kegiatan/{id}` | — | `200` satu kegiatan ditambah `absen`, clock-in petugasnya: `[{ "id", "petugas": { "id", "nama", "nip" }, "waktu", "lat", "lng", "akurasi", "jarak", "foto" }]`, termasuk petugas yang tidak lagi ditugaskan. `foto` adalah alamat `/api/berkas/{id}`. `404` bila tidak ada. |
| `POST /api/absensi/kegiatan` | isi kegiatan seperti di atas, `petugas` berupa daftar ID akun | `201`. |
| `PATCH /api/absensi/kegiatan/{id}` | sebagian isi; `petugas`, bila dikirim, menggantikan daftar petugas | `200`. Clock-in yang sudah tercatat tetap, dengan jarak saat itu. |
| `POST /api/absensi/kegiatan/hapus` | `{"ids": ["…"]}` | `204`; clock-in dan swafotonya ikut terhapus. Kegiatan yang sudah tidak ada dilewati. |

Isi divalidasi seperti formulir dashboard: nama dan tempat wajib (maks. 160 karakter); tanggal `YYYY-MM-DD`; `lat` −90 sampai 90 dan `lng` −180 sampai 180, dibulatkan 6 desimal; radius bilangan bulat 20–2000 meter; catatan maks. 300; `petugas` wajib dikirim saat menambah, berisi maks. 200 ID akun yang ada tanpa duplikat; tanpa karakter kontrol.

### Clock-in petugas

Dipakai aplikasi Absensi PINTU di `/absen`. Tamu mendapat `401`. Swafoto diunggah lebih dulu lewat `POST /api/unggah` dengan `modul=absensi`.

| Alamat | Permintaan | Respons |
|---|---|---|
| `GET /api/absen` | — | `200` `{"tanggal": "2026-10-20", "kegiatan": [{ "id", "nama", "tempat", "lat", "lng", "radius", "catatan", "absen": null }]}`: kegiatan hari ini (WITA) yang menugaskan pegawai itu, urut nama. Setelah ia clock-in, `absen` berisi `{ "waktu", "jarak", "akurasi" }`. |
| `POST /api/absen/{id}` | `{"foto": "<alamat swafoto>", "lat": -10.16371, "lng": 123.59742, "akurasi": 12.4}` | `201` `{"waktu": "…", "jarak": 3, "akurasi": 13}`. Waktu dari jam server; akurasi dibulatkan ke atas. `403` `{"message": "Anda tidak ditugaskan di kegiatan ini."}`. `422` per isian: `kegiatan` bila sudah clock-in (`"Anda sudah clock-in di kegiatan ini pukul 07.45 WITA."`) atau bukan tanggal kegiatan (`"Clock-in kegiatan ini hanya dibuka pada tanggal kegiatan."`); `akurasi` bila lebih buruk dari ±100 m; `lokasi` bila di luar radius (`"Anda berada 240 m dari lokasi kegiatan. Clock-in hanya dalam radius 150 m."`); `foto` bila swafoto bukan unggahan `absensi` milik pegawai itu dari 15 menit terakhir yang belum dipakai (`"Ambil swafoto baru untuk clock-in."`). `429` bersama batas 30 unggahan per menit. |

Kode: `app/Http/Controllers/Dashboard/FieldActivity*`, `app/Http/Controllers/Dashboard/ClockInController.php`, `app/Http/Requests/Dashboard/*FieldActivit*`, `app/Http/Requests/Dashboard/ClockInRequest.php`, `app/Actions/ClockIn.php`, `app/Models/FieldActivity.php`, `app/Models/FieldAttendance.php`, `app/Policies/FieldActivityPolicy.php`. Tes: `tests/Feature/FieldActivityControllerTest.php`, `tests/Feature/ClockInControllerTest.php`, `tests/Feature/ClockInPageTest.php`.

## Stylesheet tema: `GET /tema-portal.css` dan `GET /tema-dashboard.css`

Bukan rute API (`routes/web.php`, `ThemeStylesheetController`), tetapi bagian dari tema ([D-057](decisions.md#d-057--2026-10-17--tema-portal-dan-dashboard-rencana-dan-keputusan-awal), [rencana](rencana-tema-situs.md)). `tema-portal.css` adalah stylesheet terakhir di semua halaman portal, 404, Login Pegawai, Aktivasi, dan layar TV; `tema-dashboard.css` dimuat sesudah CSS hasil build di dashboard dan Absensi.

- `200` `text/css; charset=UTF-8`, tanpa sesi dan cookie. `Cache-Control: no-cache, private` dengan `ETag`: peramban memeriksa ulang setiap kali dan mendapat `304` tanpa isi bila tidak berubah, sehingga tema yang disimpan langsung terlihat tanpa nomor versi di HTML.
- Isinya bagian `portal` atau `dashboard` dari dokumen [`tema`](#tampilan-di-dashboard): `@font-face` huruf terpilih (berkas di `/assets/fonts/<nama>/`, `font-display: swap`) dan variabel yang berbeda dari tampilan bawaan. Portal memakai `:root`; skalanya `zoom` dan `--zoom` pada `:root:not(:has([data-react="layar-antrean"]))` (semua halaman kecuali layar TV). Dashboard memakai `html:root` (kedua mode), `html:root:not(.dark)` (terang), dan `html:root.dark` (gelap), yang mengalahkan `index.css` apa pun urutan pemuatannya; skalanya `font-size` pada `html:root`, untuk 110% dan 120% di dalam `@media (min-width: 64rem)` (layar mulai 1024 px).
- Warna gelap (bila bukan `#0F1319`): portal mode terang `--ink-fill`, `--ink-hover`, `--chrome`, `--chrome-2`, `--chrome-line`; mode gelap hanya `--chrome`, `--chrome-2`, dan `--chrome-line` (isian tetap dibalik); dashboard `--primary` di `html:root:not(.dark)`.
- Navbar (bila punya warna sendiri atau glass): `--nav-surface`, `--nav-tint`, `--nav-muted`, `--nav-accent`, `--nav-2`, `--nav-line`; navbar terang juga `--nav-cta`, `--nav-cta-text`, `--nav-cta-hover` dan `.nav__logo { content: url(…pintu-b1/ringkas-utama.svg) }`; glass juga `--nav-blur` dan aturan `.nav::before` (latar tembus pandang, `backdrop-filter`, `clip-path: polygon(…)` berbentuk notch) serta `backdrop-filter` untuk `.nav__menu`, `.mobile-menu`, dan panel pencarian `.cari-panel` ([D-060](decisions.md#d-060--2026-10-17--pencarian-di-navbar-portal)). Mode gelap portal juga mengisi `--light-hover` agar tombol terang tetap terang saat disorot.
- Warna panel gelap (bila bukan `#0A0A0C`): portal `--night`, `--night-2`, `--night-3`, `--night-line`, `--night-hover`, dan aksen panel (`--night-accent` dengan latar tipis dan cincinnya), di kedua mode.
- Ketebalan judul: portal `--fw-display` (judul dan angka besar berhuruf judul), dashboard `--fw-heading`; keduanya hanya bila bukan 600. Dashboard juga mendapat `--font-heading` (huruf judul kartu, dialog, dan lembar samping) bila huruf judul bukan `sama`; tanpa itu judul tersebut memakai huruf teks.
- Mode gelap portal menimpa latar, garis, teks, `--on-ink`, `--chrome`, warna status, bayangan, dan aksen di `:root`, menambah `color-scheme: dark`, dan mengganti logo PINTU dan ELWINLABS di kaki halaman dengan versi terang (`.footer__logo`, `.footer__dev-logo { content: url(…) }`, D-104). Panel gelap (`--night*`) tidak berubah.
- Motif `titik` (D-073): `body:has(.nav-wrap) { background-image: url("data:image/svg+xml,…"); background-size: 16px 16px; }`, satu titik berjari-jari 1 px di (1, 1) tiap petak 16 px seperti DotPattern 21st.dev, abu `rgba(163,163,163,a)` di mode terang dan `rgba(82,82,82,a)` di mode gelap dengan kepekatan `a` = 0,8 × `kejelasanMotif` / 100 dua desimal (bawaan 40% = `0.32`, 100% = `0.8`); ikut bergulir bersama halaman. Motif `polos` tidak menambah aturan, dan tema yang hanya berbeda motifnya tetap menghasilkan stylesheet (tanpa blok `:root`).
- `tema-portal.css` menyajikan tema pratinjau bila peramban memegang cookie pratinjau yang masih berlaku (lihat `tautan-pratinjau` di [Tampilan](#tampilan-di-dashboard)).
- Selama tema belum disimpan atau sama dengan tampilan bawaan, isinya hanya komentar, jadi tampilan bawaan PINTU yang berlaku.

## `GET /api/public/faq`

Daftar tanya jawab untuk portal publik. Menjalankan keputusan pemilik produk GC18-01–09 ([Phase 2.19](phases/PHASE-2.19-GC18-DECISION-BINDING-AND-CLOSURE-EVIDENCE-COORDINATION.md)), dengan urutan menurut [D-003](decisions.md#d-003--2026-10-13--urutan-faq-publik-mengikuti-dashboard). Bagian Tanya Jawab di beranda memuatnya setiap kali halaman dibuka (`initFaq()` di `public/assets/js/main.js`, [D-012](decisions.md#d-012--2026-10-13--beranda-menampilkan-tanya-jawab-dari-api-publik)), jadi setiap kunjungan beranda ikut dihitung dalam batas laju di bawah.

```json
[
  { "pertanyaan": "Apakah pajak tahunan bisa diwakilkan?", "jawaban": "Bisa. Bawa berkas lengkap atas nama pemilik." }
]
```

| Hal | Perilaku |
|---|---|
| Berhasil | `200`, array berisi tepat `pertanyaan` dan `jawaban`; `[]` bila tidak ada yang layak tampil. Tanpa ID atau kolom internal. |
| Kelayakan | `status = published` DAN `publik = true` DAN `tampil = true`. Disaring di SQL, lalu status diperiksa ulang persis di PHP karena collation MySQL menganggap `Published` atau `published ` sama dengan `published`. |
| Validitas teks | UTF-8 valid; pertanyaan maks. 200 dan jawaban maks. 800 karakter; tanpa karakter kontrol selain tab, CR, LF; minimal satu karakter terlihat (bukan hanya spasi, karakter format atau private-use, tanda gabung, atau pengisi kosong). Entri yang gagal **ditahan**, tidak dipotong atau dirapikan, dan ID-nya (bukan isinya) dicatat sebagai peringatan maksimal sekali per 5 menit. |
| Teks polos | Teks dikirim persis seperti tersimpan. Markup dan URL tidak dihapus, tidak di-escape dua kali, dan tidak dijadikan tautan; konsumen wajib menampilkannya sebagai teks. |
| Urutan | `urutan` naik, lalu ID internal (ULID). |
| Batas | Koleksi lengkap tanpa paginasi. Lebih dari `PINTU_PUBLIC_FAQ_MAX_ITEMS` (bawaan 100) entri layak → `503`, tidak pernah daftar terpotong. Entri yang ditahan tetap dihitung. |
| Galat | `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah `PINTU_PUBLIC_API_REQUESTS_PER_MINUTE` (bawaan 300, [D-013](decisions.md#d-013--2026-10-13--samsat-keliling-tersimpan-di-server-batas-laju-api-publik-300)) permintaan per menit per IP, dipakai bersama semua API publik; `503` bila tabel tidak bisa dibaca atau batas terlampaui. Penyebab `503` dicatat maksimal sekali per menit. |
| Cache | `Cache-Control: no-store` termasuk untuk galat `422`/`429`/`503`. `404`/`405` dari router, preflight CORS, dan mode pemeliharaan memakai bawaan Laravel `no-cache, private`. Tanpa `ETag`/`Last-Modified`, jadi tidak pernah `304`. |
| CORS | Hanya origin persis (`scheme://host[:port]`) dari `CORS_ALLOWED_ORIGINS`; wildcard, path, dan garis miring di akhir diabaikan. Kosong = tidak ada akses lintas origin dari peramban. Portal dan dashboard satu origin dengan API, jadi tidak memerlukannya. |

### Tabel `faqs`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | ULID | kunci internal, tidak tampil di publik |
| `pertanyaan`, `jawaban` | text | teks polos |
| `status` | string | `draft`, `published`, `unpublished` (bawaan `draft`) |
| `publik` | boolean | maksud eksplisit bahwa konten boleh publik (bawaan `false`) |
| `tampil` | boolean | sakelar tampil di dashboard (bawaan `true`) |
| `urutan` | unsigned int | urutan seret-lepas dashboard |
| `created_at`, `updated_at` | timestamp | |

Kode: `app/Http/Controllers/PublicFaqController.php`, `app/Actions/ListPublicFaqs.php`, `app/Models/Faq.php`, `app/Enums/FaqStatus.php`, `app/Http/Middleware/PreventResponseCaching.php`, `config/pintu.php`, `config/cors.php`. Tes: `tests/Feature/PublicFaqControllerTest.php`, `tests/Unit/Models/FaqTest.php`, `tests/Unit/Config/EnvironmentConfigTest.php`.

## `GET /api/public/keliling`

Jadwal layanan di luar kantor untuk portal publik ([D-043](decisions.md#d-043--2026-10-15--layanan-luar-kantor-tiga-unit-samsat-keliling-gerai-tetap-dan-loket-sementara)). Beranda dan halaman Jadwal memuatnya setiap kali dibuka (`initKeliling()` di `public/assets/js/main.js`).

```json
{
  "dari": "2026-10-15", "sampai": "2026-10-25",
  "jadwal": [
    { "tanggal": "2026-10-17", "jenis": "keliling", "nama": "Samsat Keliling 01", "mulai": "06:00", "selesai": "09:00", "lokasi": "CFD Eltari", "kecamatan": "Kec. Oebobo", "layanan": "Pajak tahunan", "catatan": "", "urutanPapan": null }
  ],
  "gerai": [
    { "nama": "Samsat Corner", "tanggalMulai": null, "tanggalSelesai": null, "hari": [1, 2, 3, 4, 5], "mulai": "10:00", "selesai": "17:00", "lokasi": "Lippo Plaza Kupang", "kecamatan": "Kec. Oebobo", "layanan": "Pajak tahunan", "catatan": "" }
  ],
  "sementara": [
    { "nama": "Loket Kantor Lurah Oebobo", "tanggalMulai": "2026-10-19", "tanggalSelesai": "2026-10-23", "hari": [1, 2, 3, 4, 5], "mulai": "08:00", "selesai": "12:00", "lokasi": "Kantor Lurah Oebobo", "kecamatan": "Kec. Oebobo", "layanan": "Pajak tahunan", "catatan": "" }
  ]
}
```

| Hal | Perilaku |
|---|---|
| Berhasil | `200`, jadwal `aktif` saja. `dari` adalah hari ini (WITA) dan `sampai` Minggu pekan depan. `jadwal` berisi setiap jenis pada setiap tanggal ia melayani di rentang itu, urut tanggal, jam mulai, jam selesai, jenis (Samsat Keliling, loket sementara, gerai), dan nama; `nama` Samsat Keliling berbentuk "Samsat Keliling 01". `urutanPapan` adalah tempatnya di papan Beranda pada tanggal itu (1 = paling atas) menurut urutan dari dashboard ([D-053](decisions.md#d-053--2026-10-16--urutan-di-luar-kantor-hari-ini-di-papan-beranda)), bernomor 1, 2, 3… di antara yang tampil, atau `null` bila tidak diurutkan; urutan `jadwal` sendiri tetap urut jam. `gerai` dan `sementara` berisi gerai dan loket yang belum berakhir beserta hari dan tanggalnya. Daftar kosong bila tidak ada. Tanpa ID, `aktif`, `urutan`, atau waktu simpan. Teks dikirim persis seperti tersimpan dan wajib ditampilkan sebagai teks polos. |
| Galat | `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah batas laju yang sama dengan `GET /api/public/faq`; `503` bila tabel tidak bisa dibaca, tidak pernah daftar kosong sebagai gantinya. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicMobileServiceStopController.php`, `app/Actions/ListPublicMobileServiceStops.php`. Tes: `tests/Feature/PublicMobileServiceStopControllerTest.php`.

## `GET /api/public/jam`

Jam loket untuk portal publik ([D-014](decisions.md#d-014--2026-10-13--jam-pelayanan-tersimpan-di-server)). Semua halaman portal memuatnya untuk status loket, hitung mundur, dan footer (`initStatus()` di `public/assets/js/main.js`).

```json
{
  "hari": [{ "hari": 1, "buka": true, "mulai": "08:00", "selesai": "15:00", "catatan": "Berkas s.d. 14.00" }],
  "batasBerkasMenit": 60,
  "catatan": "…",
  "pemberitahuan": "…",
  "penyesuaian": [{ "tanggal": "2026-12-25", "jenis": "tutup", "mulai": "", "selesai": "", "keterangan": "Hari Raya Natal" }]
}
```

| Hal | Perilaku |
|---|---|
| Berhasil | `200`. `hari` kosong dan batas `0` bila jam loket belum pernah disimpan. `penyesuaian` berisi penyesuaian mulai hari ini menurut waktu Kupang (WITA), urut tanggal, maks. 100. Teks wajib ditampilkan sebagai teks polos. |
| Galat | `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah batas laju yang sama dengan `GET /api/public/faq`; `503` bila data tidak bisa dibaca, tidak pernah jam tebakan. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicOpeningHoursController.php`, `app/Actions/ShowPublicOpeningHours.php`. Tes: `tests/Feature/PublicOpeningHoursControllerTest.php`.

## `GET /api/public/papan`

Papan layanan untuk beranda portal ([D-015](decisions.md#d-015--2026-10-13--papan-layanan-tersimpan-di-server), [D-050](decisions.md#d-050--2026-10-15--papan-layanan-berlaku-setiap-hari), `initPapan()` di `public/assets/js/main.js`). Bentuknya sama dengan dokumen dashboard, tanpa `id` loket; `diperbarui` `null` bila papan belum pernah disimpan.

| Hal | Perilaku |
|---|---|
| Berhasil | `200`. Portal menampilkan isi terakhir setiap hari: "Diperbarui HH.MM WITA" bila `diperbarui` jatuh pada hari ini (WITA), selain itu "Diperbarui hari ini". Selama loket tutup menurut `GET /api/public/jam`, semua loket tampil Tutup dan waktu tunggu serta selisih tidak ditampilkan. Teks wajib ditampilkan sebagai teks polos. |
| Galat | `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah batas laju yang sama dengan `GET /api/public/faq`; `503` bila data tidak bisa dibaca, tidak pernah papan kosong sebagai gantinya. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicServiceBoardController.php`, `app/Actions/ShowPublicServiceBoard.php`. Tes: `tests/Feature/PublicServiceBoardControllerTest.php`.

## `POST /api/public/kendaraan`

Cek biaya pajak di beranda dan halaman Layanan ([D-041](decisions.md#d-041--2026-10-14--kalkulator-pkb-dan-cek-biaya-pajak-memakai-mesin-kalkulator-pajak-tarif--simulasi-dipensiunkan), `resources/js/portal/cek-pajak.ts`). Permintaan: `{"nopol": "DH 1234 AB", "rangka": "A5678"}`, yaitu nomor polisi dan 5 digit terakhir nomor rangka; keduanya dinormalisasi.

| Hal | Perilaku |
|---|---|
| Berhasil | `200` data kendaraan seperti `GET /api/kendaraan/{nopol}`, hanya bila 5 karakter terakhir nomor rangka di data BPAD sama. Nomor rangka dan nomor mesin tidak pernah dikirim. Nama pemilik wajib ditampilkan sebagai teks polos. |
| Tidak cocok | `404` `{"message": "Nomor polisi atau nomor rangka tidak cocok dengan data kendaraan."}`, sama untuk nomor rangka salah, kendaraan tidak dikenal, dan nomor rangka yang tidak tercatat. |
| Galat | `422` dengan `errors` bila nomor polisi tidak berbentuk seperti DH 1234 AB atau nomor rangka bukan 5 huruf atau angka. `422` `{"message": "… Silakan cek biaya pajak di loket Samsat."}` bila cocok tetapi referensi NJKB tidak bisa dipakai. `429` `{"message": "Terlalu banyak pengecekan dari jaringan ini. Coba lagi beberapa saat lagi."}` setelah 5 pengecekan per menit atau 20 per jam dari satu alamat IP, atau 30 per menit untuk seluruh portal. `503` seperti pencarian di dashboard, juga bila wilayah kendaraan tidak tercakup kunci PINTU ([D-077](decisions.md#d-077--2026-10-23--kunci-api-pintu-untuk-semua-upt)), dengan pesan yang sama seperti saat API gagal dan tanpa menyebut wilayah. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicVehicleController.php`, `app/Http/Requests/CheckPublicVehicleRequest.php`, `app/Actions/LookUpVehicle.php`, `app/Providers/AppServiceProvider.php` (`public-kendaraan`). Tes: `tests/Feature/VehicleLookupTest.php`.

## `GET /api/public/statistik`

Dasbor transparansi di beranda ([D-018](decisions.md#d-018--2026-10-13--statistik-layanan-tersimpan-di-server-hanya-angka-terverifikasi-yang-terbit), `initDash()` di `public/assets/js/main.js`). Hanya statistik berstatus `terverifikasi` yang diterbitkan: bentuknya sama dengan dokumen dashboard tanpa `status` dan tanpa `id` angka utama, ditambah `diperbarui` (waktu terakhir disimpan). Sejak [D-055](decisions.md#d-055--2026-10-17--ringkasan-penerimaan-dan-pemetaan-di-dasbor-beranda) `set` berisi `transaksi`, `keliling`, dan `kepuasan`; kategori `penerimaan` dokumen yang disimpan sebelumnya tidak dikirim, dan tab Penerimaan pajak beranda memakai `GET /api/public/penerimaan/ringkasan`. Sejak [D-056](decisions.md#d-056--2026-10-17--kategori-statistik-layanan-bisa-disembunyikan-dari-portal) `kategori` menyebut kategori yang `tampil` di portal, juga selama statistik belum terbit (sebelum pertama kali disimpan: ketiganya), dan `set` hanya memuat kategori itu (tanpa `tampil`); beranda menyembunyikan tab kategori lain. Dokumen yang disimpan sebelum D-056 dibaca dengan semua kategori `tampil`.

| Hal | Perilaku |
|---|---|
| Berhasil | `200`. Selama statistik berstatus `ilustrasi` atau belum pernah disimpan: `{"tahun": "", "catatan": "", "set": [], "diperbarui": null}`, tanpa angka apa pun, dan beranda menyatakan statistik layanan belum diterbitkan. Teks wajib ditampilkan sebagai teks polos. |
| Galat | `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah batas laju yang sama dengan `GET /api/public/faq`; `503` bila data tidak bisa dibaca, tidak pernah statistik kosong sebagai gantinya. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicStatisticsController.php`, `app/Actions/ShowPublicStatistics.php`. Tes: `tests/Feature/PublicStatisticsControllerTest.php`.

## `GET /api/public/penerimaan`

Halaman *Laporan Penerimaan* portal (`/penerimaan`, `resources/js/portal/penerimaan/laporan-penerimaan.tsx`, [D-048](decisions.md#d-048--2026-10-15--halaman-portal-laporan-penerimaan), [D-049](decisions.md#d-049--2026-10-15--laporan-penerimaan-portal-sebagai-tabel-tetap)). Hanya transaksi dari impor yang dinyalakan Administrator (`tampil`), sebagai tabel tetap yang tidak bisa digabung pengunjung untuk membuka satu transaksi, dengan angka kecil disamarkan di server.

Parameter, opsional dan salah satu saja: `tanggal` (`YYYY-MM-DD`) untuk laporan harian, atau `bulan` (`YYYY-MM`) untuk laporan bulanan. Tanpa keduanya: hari terakhir yang sudah tampil. Parameter lain ditolak, pengecualian dari D-004.

```json
{
  "tersedia": { "awal": "2026-09-01", "akhir": "2026-10-14" },
  "periode": "bulanan",
  "dari": "2026-09-01", "sampai": "2026-09-30",
  "ringkasan": { "transaksi": 7318, "pkb": 2643313922, "…": 0, "jumlah": 12847135065 },
  "kendaraanBaru": { "transaksi": 1776, "jumlah": 8455902929 },
  "disamarkan": false,
  "pembanding": { "dari": "2026-08-01", "sampai": "2026-08-31", "ringkasan": { "transaksi": 0, "jumlah": 0 } },
  "rincian": {
    "kecamatan": [
      { "nilai": "OEBOBO", "transaksi": 1413, "jumlah": 2489010080 },
      { "nilai": "Lainnya (disamarkan)", "transaksi": 95, "jumlah": 47646614, "disamarkan": true, "kelompok": 77 }
    ],
    "kelurahan": [{ "nilai": "Liliba", "kecamatan": "OEBOBO", "transaksi": 248, "jumlah": 509444524 }],
    "tanggal": [{ "nilai": "2026-09-01", "transaksi": 352, "jumlah": 585842075 }, { "nilai": "2026-09-02", "disamarkan": true }]
  },
  "minimum": 3
}
```

| Hal | Perilaku |
|---|---|
| Harian | `periode: "harian"`, `ringkasan` dengan semua komponen, `kendaraanBaru` (transaksi dan jumlah jenis daftar BARU hari itu), `pembanding` hari terakhir sebelumnya yang berisi transaksi (`ringkasan` hanya `transaksi` dan `jumlah`), `rincian` `[]`. |
| Bulanan | `periode: "bulanan"`, `ringkasan` dengan semua komponen, `pembanding` bulan sebelumnya, dan `rincian` per `loket`, `jenisDaftar`, `jenisKendaraan`, `kecamatan`, `kelurahan` (terbesar dulu) serta `tanggal` (urut tanggal). Setiap baris rincian hanya `nilai` (dan `nama` untuk loket, `kecamatan` untuk kelurahan), `transaksi`, dan `jumlah`. `kendaraanBaru` `null` bila BARU disamarkan di rincian jenis daftar. |
| Penyamaran | Kelompok dengan kurang dari 3 transaksi digabung menjadi baris terakhir `"Lainnya (disamarkan)"` (`disamarkan: true`, `kelompok`: banyaknya kelompok yang digabung; `kecamatan` `null` pada rincian kelurahan, `nama` sama pada rincian loket). Bila gabungannya masih kurang dari 3 transaksi, kelompok tampil dengan transaksi paling sedikit ikut digabung. Kelurahan disamarkan per kecamatan: semua kelurahan di kecamatan yang disamarkan ikut disamarkan, dan di kecamatan lain berlaku aturan gabungan yang sama. Hari yang disamarkan hanya berisi `nilai` dan `disamarkan: true`; laporan harian hari itu juga disamarkan, begitu pula bila hari itu menjadi pembanding. Bila laporan disamarkan (hari tersebut, atau bulan dengan 1–2 transaksi): `ringkasan`, `kendaraanBaru`, dan `pembanding` `null`, `disamarkan: true`, `rincian` `[]`. `pembanding.ringkasan` juga `null` bila disamarkan. Hasil 0 transaksi berisi nol. |
| Belum ada yang tampil | `200` `{"tersedia": null, "periode": null, "dari": null, "sampai": null, "ringkasan": null, "kendaraanBaru": null, "disamarkan": false, "pembanding": null, "rincian": [], "minimum": 3}`. |
| Galat | `422` `query` "Parameter kueri tidak didukung." untuk parameter lain (termasuk `dari`, `sampai`, dan saringan), "Tanggal laporan tidak valid.", "Bulan laporan tidak valid.", atau "Pilih tanggal atau bulan laporan, tidak keduanya."; `429` "Terlalu banyak permintaan. Silakan coba lagi sebentar lagi." setelah 60 permintaan per menit dari satu alamat (selain batas API publik). |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicRevenueReportController.php`, `app/Http/Requests/ShowPublicRevenueReportRequest.php`, `app/Actions/BuildPublicRevenueReport.php`, `app/Actions/BuildRevenueReport.php` (`published()`, `totals()`, `comparison()`, `breakdown()`, `days()`). Tes: `tests/Feature/PublicRevenueReportTest.php`.

## `GET /api/public/penerimaan/ringkasan`

Tab *Penerimaan pajak* dasbor transparansi beranda ([D-055](decisions.md#d-055--2026-10-17--ringkasan-penerimaan-dan-pemetaan-di-dasbor-beranda), `initDash()` di `public/assets/js/main.js`): tahun berjalan dari impor yang dinyalakan Administrator (`tampil`), per bulan. Tanpa parameter.

```json
{
  "tersedia": true, "tahun": "2026", "dari": "2026-09-01", "sampai": "2026-10-14",
  "ringkasan": { "transaksi": 7638, "pkb": 2738009341, "bbn": 4830522600, "…": 0, "jumlah": 13410579247 },
  "bulan": [
    { "bulan": "2026-08", "transaksi": null, "jumlah": null },
    { "bulan": "2026-09", "transaksi": 7318, "jumlah": 12847135065 },
    { "bulan": "2026-10", "transaksi": 320, "jumlah": 563444182 }
  ]
}
```

| Hal | Perilaku |
|---|---|
| Berhasil | `200`. `tahun` adalah tahun hari terakhir yang tampil; `dari` hari pertama yang tampil di tahun itu (atau 1 Januari bila data mulai tahun sebelumnya) dan `sampai` hari terakhir. `bulan` selalu 12 baris Januari–Desember: bulan di luar `dari`–`sampai` tanpa angka (`null`), bulan dengan 1–2 transaksi `{"transaksi": null, "jumlah": null, "disamarkan": true}` seperti laporan bulanannya. `ringkasan` (semua komponen seperti `GET /api/public/penerimaan`) adalah jumlah bulan yang tampil saja, sehingga bulan yang disamarkan tidak bisa dihitung balik dari total; `null` bila tidak ada bulan yang tampil. |
| Belum ada yang tampil | `200` `{"tersedia": false, "tahun": null, "dari": null, "sampai": null, "ringkasan": null, "bulan": []}`; beranda menyembunyikan tab Penerimaan pajak. |
| Galat | `422` untuk query parameter apa pun; `429` setelah batas laju yang sama dengan `GET /api/public/penerimaan`. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicRevenueSummaryController.php`, `app/Actions/BuildPublicRevenueSummary.php`. Tes: `tests/Feature/PublicRevenueSummaryTest.php`.

## `GET /api/public/pemetaan`

Halaman *Pemetaan PKB* portal (`/pemetaan`, `resources/js/portal/pemetaan/pemetaan-pkb.tsx`, [D-052](decisions.md#d-052--2026-10-16--pemetaan-pkb-dari-berkas-data-potensi)). Angka gabungan seluruh data potensi yang sedang ditampilkan, per kota, kecamatan, dan kelurahan, hanya setelah Administrator menyalakan "Tampil di portal". Tidak ada nama, nomor polisi, alamat, atau identitas lain. Tanpa parameter.

```json
{
  "tersedia": true,
  "tanggalPenetapan": "2026-10-16",
  "diperbarui": "2026-10-16T03:16:00+00:00",
  "minimum": 3,
  "kota": { "kendaraan": 1200, "rodaDua": 990, "rodaTiga": 5, "rodaEmpat": 195, "rodaLain": 10, "taat": 500, "belumBayar": 200, "menunggak": 500, "potensi": 600000000, "tagihan": 900000000, "tunggakan": 550000000 },
  "kecamatan": [
    {
      "kunci": "ALAK", "nama": "Alak",
      "kendaraan": 300, "rodaDua": 260, "rodaTiga": 4, "rodaEmpat": 36, "taat": 120, "belumBayar": 60, "menunggak": 120,
      "potensi": 150000000, "tagihan": 220000000, "tunggakan": 130000000,
      "kelurahan": [
        { "nama": "NAIONI", "kendaraan": 12, "rodaDua": null, "rodaTiga": null, "rodaEmpat": null, "taat": 6, "belumBayar": null, "menunggak": null, "potensi": 6000000, "tagihan": 9000000, "tunggakan": null },
        { "nama": "…" }
      ]
    },
    { "kunci": "", "nama": "Tanpa kelurahan", "kendaraan": 40, "…": 0, "kelurahan": [] }
  ],
  "kolom": ["kendaraan", "rodaDua", "rodaTiga", "rodaEmpat", "taat", "belumBayar", "menunggak", "persenMenunggak", "tagihan"]
}
```

| Hal | Perilaku |
|---|---|
| Angka | Setiap wilayah: `rodaDua`, `rodaTiga`, dan `rodaEmpat` (roda empat atau lebih) terpisah; kota juga `rodaLain` (kendaraan yang jenisnya tidak tercatat di berkas, sehingga `rodaDua` + `rodaTiga` + `rodaEmpat` + `rodaLain` = `kendaraan`). `belumBayar` = jatuh tempo dan terlambat kurang dari setahun; `menunggak` = menunggak setahun atau lebih. `potensi` = pokok PKB, `tagihan` = tagihan kendaraan yang belum taat, `tunggakan` = pokok dan denda tunggakan. Kecamatan urut daftar resmi; "Tanpa kelurahan" (`kunci` kosong) terakhir dan tanpa rincian kelurahan. |
| Penyamaran | Angka yang disamarkan bernilai `null`. Angka yang menggambarkan 1–2 kendaraan disamarkan, beserta angka lain yang diperlukan agar tidak bisa dihitung balik dari total mana pun, satu per satu maupun digabung (aturan lengkap di D-052). `rodaLain` kota hanya `null` bila 1–2 dan tidak ikut penyamaran lanjutan, karena selalu sama dengan selisih kendaraan dan jenis roda yang tampil. |
| Kolom tabel | `kolom`: kolom tabel kecamatan dan kelurahan pilihan Administrator (`GET /api/pemetaan/kolom`, bagian `wilayah`), berurutan; kolom daftar sasaran penagihan tidak pernah dikirim. Kunci: `kendaraan`, `rodaDua`, `rodaTiga`, `rodaEmpat`, `taat`, `belumBayar`, `menunggak`, `persenMenunggak`, `potensi`, `tagihan`, `tunggakan`. Angka semua kolom tetap dikirim (peta dan panel kota memakainya). |
| Belum tampil | `200` `{"tersedia": false}`, juga sebelum impor pertama. |
| Galat | `422` `query` "Parameter kueri tidak didukung." untuk parameter apa pun; `429` setelah batas API publik. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicPotentialMapController.php`, `app/Actions/BuildPublicPotentialMap.php` (dari tabel ringkasan `BuildPotentialSummary`). Tes: `tests/Feature/PublicPotentialMapTest.php`.

## `GET /api/public/antrean/{kode}`

Halaman lacak `/lacak/{kode}` yang dibuka dari QR tiket antrean ([D-051](decisions.md#d-051--2026-10-15--antrean-online-rencana-dan-keputusan-awal), `resources/js/portal/antrean/lacak-antrean.tsx`). Hanya kode acak dari QR yang membuka tiket; tidak ada pencarian nomor atau nomor polisi.

```json
{
  "nomor": "C-004", "tanggal": "2026-10-15",
  "layanan": { "kode": "C", "nama": "BBN/Mutasi" },
  "nopol": "DH 1234 AB",
  "status": "menunggu", "tahap": "kwitansi",
  "petunjuk": "Tunggu nomor Anda dipanggil di Loket Kwitansi.",
  "posisi": 3,
  "tahapan": [
    { "kunci": "pendaftaran", "nama": "Loket 1 – Pendaftaran", "keadaan": "selesai", "selesai": "2026-10-15T01:20:00+00:00" },
    { "kunci": "kwitansi", "nama": "Loket Kwitansi", "keadaan": "sekarang", "selesai": null },
    { "kunci": "penyerahan", "nama": "Loket 2 – Penyerahan", "keadaan": "nanti", "selesai": null }
  ],
  "dicetak": "2026-10-15T01:00:00+00:00"
}
```

| Hal | Perilaku |
|---|---|
| Isi | Nomor polisi tampil apa adanya (keputusan pemilik). `tahapan` hanya tahap layanan tiket itu; tahap sebelum yang sekarang `selesai`, dengan jam tanda `tahap selesai` terakhirnya (`null` bila tidak tercatat). Tidak memuat ID, nama petugas, atau alasan pembatalan. |
| Posisi | `posisi`: banyaknya nomor yang menunggu lebih dulu di tahap pemanggil yang sama (Pendaftaran, Kwitansi, Penyerahan), semua layanan dihitung bersama; `null` bila nomor tidak sedang menunggu dipanggil. |
| Perubahan data | `status: "perubahan-data"`, `petunjuk` "Data kendaraan Anda sedang diubah petugas. Setelah itu berkas Anda kembali ditetapkan.", Penetapan tetap `sekarang`. |
| Batal | `status: "batal"`, `petunjuk` "Nomor antrean ini dibatalkan petugas. Silakan tanyakan ke Meja Informasi.", tidak ada tahap `sekarang`. |
| Dipanggil, ditunda, selesai | `dipanggil`: "Nomor Anda dipanggil. Silakan menuju <loket>."; `ditunda`: "Nomor Anda sudah dipanggil ke <tahap>, tetapi Anda belum datang. Silakan lapor ke petugas <tahap>."; `selesai`: "Berkas Anda sudah selesai diproses. Terima kasih.", semua tahap `selesai`. |
| Galat | `404` "Nomor antrean tidak ditemukan. Periksa kembali QR pada tiket Anda." untuk kode yang tidak ada; `404` untuk alamat yang bukan 22 huruf/angka; `422` `query` untuk parameter kueri apa pun; `429` dari batas API publik. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. Halaman `/lacak/{kode}` bertanda `noindex, nofollow`. |

Kode: `app/Http/Controllers/PublicQueueTicketController.php`, `app/Actions/ShowPublicQueueTicket.php`, `app/Http/Controllers/QueueTrackingPageController.php`. Tes: `tests/Feature/PublicQueueTicketTest.php`.

## `GET /api/public/kontak`

Alamat, kontak, dan kanal pengaduan untuk footer semua halaman dan halaman Kontak & Pengaduan ([D-019](decisions.md#d-019--2026-10-13--kontak--kanal-tersimpan-di-server), `initKontak()` di `public/assets/js/main.js`). Bentuknya sama dengan dokumen dashboard tanpa `id` butir, ditambah `diperbarui`: waktu terakhir disimpan, atau `null` bila belum pernah disimpan.

| Hal | Perilaku |
|---|---|
| Berhasil | `200`. Bila `diperbarui` `null`, semua isian kosong dan portal menyatakan alamat, nomor kontak, dan kanal pengaduan belum tersedia. Teks wajib ditampilkan sebagai teks polos; tautan hanya dipasang bila skemanya diizinkan. `titikPeta` selalu terisi titik kantor kecuali dikosongkan di dashboard; halaman Kontak memasang peta Google di titik itu ([D-063](decisions.md#d-063--2026-10-17--peta-google-di-halaman-kontak)). |
| Galat | `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah batas laju yang sama dengan `GET /api/public/faq`; `503` bila data tidak bisa dibaca, tidak pernah kontak kosong sebagai gantinya. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicContactController.php`, `app/Actions/ShowPublicContact.php`. Tes: `tests/Feature/PublicContactControllerTest.php`.

## `GET /api/public/visi-misi`

Halaman Visi & Misi di portal ([D-020](decisions.md#d-020--2026-10-13--visi--misi-tersimpan-di-server-unggahan-maklumat-ditunda), `initVisiMisi()` di `public/assets/js/main.js`). Bentuknya sama dengan dokumen dashboard tanpa `id` butir, ditambah `diperbarui`: waktu terakhir disimpan, atau `null` selama isinya masih teks resmi awal.

| Hal | Perilaku |
|---|---|
| Berhasil | `200`. Teks wajib ditampilkan sebagai teks polos. |
| Galat | `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah batas laju yang sama dengan `GET /api/public/faq`; `503` bila data tidak bisa dibaca, tidak pernah teks lain sebagai gantinya. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicVisionMissionController.php`, `app/Actions/ShowPublicVisionMission.php`. Tes: `tests/Feature/PublicVisionMissionControllerTest.php`.

## `GET /api/public/profil`

Halaman Profil (Tentang UPTD) di portal ([D-021](decisions.md#d-021--2026-10-14--tentang-uptd-tersimpan-di-server-unggahan-foto-ditunda), `initProfil()` di `public/assets/js/main.js`). Bentuknya sama dengan dokumen dashboard tanpa `id` butir, ditambah `diperbarui`: waktu terakhir disimpan, atau `null` selama isinya masih teks awal.

| Hal | Perilaku |
|---|---|
| Berhasil | `200`. Teks wajib ditampilkan sebagai teks polos. `foto` dan `sambutan.foto` berisi alamat bucket publik atau `null`; selama `null`, portal memakai foto gedung bawaannya dan ilustrasi Kepala UPTD ([D-029](decisions.md#d-029--2026-10-14--foto-tentang-uptd-dan-maklumat-diunggah-ke-server-profil-disusun-dari-renstra-dan-rpjmd)). |
| Galat | `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah batas laju yang sama dengan `GET /api/public/faq`; `503` bila data tidak bisa dibaca, tidak pernah teks lain sebagai gantinya. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicProfileController.php`, `app/Actions/ShowPublicProfile.php`. Tes: `tests/Feature/PublicProfileControllerTest.php`.

## `GET /api/public/layanan`

Halaman Layanan, panduan *Layanan apa yang saya perlukan?* di atasnya ([D-059](decisions.md#d-059--2026-10-17--panduan-layanan-apa-yang-saya-perlukan), `resources/js/portal/layanan/panduan-layanan.tsx`), dan bagian *Layanan utama* di beranda ([D-022](decisions.md#d-022--2026-10-14--persyaratan-layanan-tersimpan-di-server-dengan-alur-persetujuan), `initLayanan()` di `public/assets/js/main.js`). Daftar layanan berstatus `terbit` sesuai urutan, dengan bentuk dokumen dashboard tanpa `id`, tanpa `id` berkas, dan tanpa kolom alur selain `terbitPada`.

| Hal | Perilaku |
|---|---|
| Berhasil | `200` daftar layanan. Layanan berjenis `tambahan` ditampilkan sebagai lipatan di kartu layanan terakhir; layanan `unggulan` menjadi tab di beranda. `situasi` adalah pilihan panduan (kosong = nama layanan). Teks wajib ditampilkan sebagai teks polos. |
| Galat | `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah batas laju yang sama dengan `GET /api/public/faq`; `503` bila data tidak bisa dibaca, tidak pernah daftar kosong sebagai gantinya. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Halaman Layanan menautkan berkas persyaratan yang cocok ke contoh kuitansi atau template surat di `public/assets/unduhan` menurut kata di nama berkas dan catatan ([D-102](decisions.md#d-102--2027-01-01--contoh-kuitansi-jual-beli-template-surat-dan-balik-nama-dari-papan-persyaratan)); API tidak berubah.

Kode: `app/Http/Controllers/PublicServiceController.php`, `app/Actions/ListPublicServices.php`. Tes: `tests/Feature/PublicServiceControllerTest.php`.

## `GET /api/public/dokumen`

Halaman Regulasi & Unduhan ([D-030](decisions.md#d-030--2026-10-14--regulasi--unduhan-tersimpan-di-server-dengan-alur-persetujuan), `initDokumen()` di `public/assets/js/main.js`). Daftar dokumen berstatus `terbit`, per kategori (`regulasi`, `standar`, `formulir`, `laporan`) lalu sesuai urutan masuk, dengan bentuk dokumen dashboard tanpa `id` dan tanpa kolom alur selain `terbitPada`.

| Hal | Perilaku |
|---|---|
| Berhasil | `200` daftar dokumen, `[]` bila belum ada yang terbit. Dokumen dengan `berkas` diunduh dari `berkas.url`; dokumen lain dibuka lewat `tautan` di tab baru. Portal hanya memakai alamat `http(s)` dan menampilkan teks sebagai teks polos. |
| Galat | `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah batas laju yang sama dengan `GET /api/public/faq`; `503` bila data tidak bisa dibaca, tidak pernah daftar kosong sebagai gantinya. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicDocumentController.php`, `app/Actions/ListPublicDocuments.php`. Tes: `tests/Feature/PublicDocumentControllerTest.php`.

## `GET /api/public/berita` dan `GET /api/public/berita/{slug}`

Halaman Informasi, halaman `/berita/{slug}`, dan ubin *Pengumuman* di papan layanan beranda ([D-031](decisions.md#d-031--2026-10-14--berita--pengumuman-tersimpan-di-server-pengelola-berita-menerbitkan-sendiri), `initInformasi()`, `initBerita()`, dan `initPengumumanBeranda()` di `public/assets/js/main.js`). Hanya tulisan berstatus `terbit`, tanpa `id` dan tanpa kolom alur selain `terbitPada`.

| Hal | Perilaku |
|---|---|
| Daftar | `GET /api/public/berita` → `200` daftar tulisan tanpa isi, tanggal tayang terbaru lebih dulu (lalu waktu terbit terbaru): `judul`, `slug`, `kategori`, `ringkasan`, `sampul`, `keteranganSampul`, `tanggal`, `sorotan`, `pengumumanBeranda`, `menitBaca`, `terbitPada`. `[]` bila belum ada yang terbit. |
| Satu tulisan | `GET /api/public/berita/{slug}` → `200` dengan `isi` (HTML editor), `kreditFoto`, `pemeriksa` (tampil sebagai "Diverifikasi oleh"), dan `diperbarui`. Tulisan yang tidak ada atau tidak terbit dijawab `404` `{"message": "Data tidak ditemukan."}`. Portal menyalin isi lewat daftar elemen yang diizinkan, memasang teks sebagai teks polos, dan hanya memakai foto beralamat `http(s)`. |
| `menitBaca` | Perkiraan waktu baca isi: 200 kata per menit, dibulatkan, minimal 1. |
| Galat | `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah batas laju yang sama dengan `GET /api/public/faq`; `503` bila data tidak bisa dibaca, tidak pernah daftar kosong sebagai gantinya. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Halaman `/berita/{slug}` adalah `resources/views/portal/berita-detail.blade.php`. Alamat relatifnya ditulis ulang menjadi alamat dari akar situs oleh `ArticlePageController`; slug yang bukan huruf kecil, angka, dan tanda hubung dijawab `404`.

Kode: `app/Http/Controllers/PublicArticleController.php`, `app/Http/Controllers/ArticlePageController.php`, `app/Actions/ListPublicArticles.php`, `app/Actions/ShowPublicArticle.php`. Tes: `tests/Feature/PublicArticleControllerTest.php`, `tests/Feature/PortalPagesTest.php`.

## `GET /api/public/dokumentasi`

Galeri halaman Dokumentasi Kegiatan ([D-032](decisions.md#d-032--2026-10-14--dokumentasi-kegiatan-tersimpan-di-server-galeri-disusun-per-bulan), `initDokumentasi()` dan `initGallery()` di `public/assets/js/main.js`). Daftar kegiatan berstatus `terbit`, tanggal terbaru lebih dulu, tanpa `id` dan tanpa kolom alur selain `terbitPada`: `judul`, `kategori`, `lokasi`, `tanggal`, `deskripsi`, `foto` (`src` dan `keterangan`, sesuai urutan di dashboard).

| Hal | Perilaku |
|---|---|
| Berhasil | `200` daftar kegiatan, `[]` bila belum ada yang terbit. Portal mengelompokkan foto per bulan pada tahun terbaru dan per tahun sebelumnya, hanya memakai foto beralamat `http(s)`, dan menampilkan teks sebagai teks polos. |
| Galat | `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah batas laju yang sama dengan `GET /api/public/faq`; `503` bila data tidak bisa dibaca, tidak pernah daftar kosong sebagai gantinya. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicDocumentationController.php`, `app/Actions/ListPublicDocumentations.php`. Tes: `tests/Feature/PublicDocumentationControllerTest.php`.

## `GET /api/public/struktur`

Bagan dan uraian tugas halaman Struktur Organisasi ([D-033](decisions.md#d-033--2026-10-14--struktur-organisasi-tersimpan-di-server-nip-pejabat-tidak-ditampilkan-di-portal), `initStruktur()` di `public/assets/js/main.js`).

```json
{
  "unit": [{ "nama": "Kepala UPTD", "singkatan": "KU", "jenis": "pimpinan", "jabatan": "…", "pejabat": "Remmy Christian Pah, S.STP, M.Si", "foto": null, "anggota": [], "uraianTugas": "…", "catatan": "", "bawahan": [ … ] }],
  "mitra": [{ "nama": "Polri · Satlantas", "singkatan": "PL", "foto": null, "uraianTugas": "…", "catatan": "Mitra satu atap Samsat · garis koordinasi, bukan garis komando." }]
}
```

| Hal | Perilaku |
|---|---|
| Berhasil | `200`. `unit` berisi unit UPTD teratas sesuai urutan, masing-masing dengan `bawahan` (bentuk yang sama, bertingkat). Unit yang unit induknya sudah tidak ada ditampilkan di tingkat teratas. `mitra` berisi mitra satu atap; `foto` mitra adalah logonya dan portal menampilkannya di tempat inisial ([D-037](decisions.md#d-037--2026-10-14--mitra-satu-atap-memakai-logo-inisial-sebagai-cadangan)). Tanpa ID dan tanpa NIP. Portal hanya memakai foto beralamat `http(s)` dan menampilkan teks sebagai teks polos. |
| Galat | `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah batas laju yang sama dengan `GET /api/public/faq`; `503` bila data tidak bisa dibaca. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicOrganizationController.php`, `app/Actions/ShowPublicOrganization.php`. Tes: `tests/Feature/PublicOrganizationControllerTest.php`.

## `GET /api/public/aplikasi`

Daftar halaman Aplikasi & Situs ([D-054](decisions.md#d-054--2026-10-17--halaman-aplikasi--situs), `initAplikasi()` di `public/assets/js/main.js`).

```json
{
  "aplikasi": [
    { "nama": "PINTU", "namaLengkap": "Portal Informasi dan Pelayanan UPTD Pendapatan Daerah Wilayah Kota Kupang", "keterangan": "…", "jenis": "situs", "pengelola": "uptd", "tautan": "index.html", "logo": "https://…/assets/img/aplikasi/pintu-b1-240.webp" }
  ]
}
```

| Hal | Perilaku |
|---|---|
| Berhasil | `200`. `aplikasi` sesuai urutan di dashboard, tanpa ID. `logo` alamat lengkap atau `null`. Portal hanya memakai logo beralamat `http(s)` dan tautan yang aman (alamat lengkap atau halaman portal), menampilkan teks sebagai teks polos, membuka tautan ke luar portal di tab baru, dan menamai tombolnya "Unduh di Google Play" untuk `android`, "Buka situs" untuk alamat lengkap, atau "Buka halaman" untuk halaman portal. |
| Galat | `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah batas laju yang sama dengan `GET /api/public/faq`; `503` bila data tidak bisa dibaca. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicAgencyAppController.php`, `app/Actions/ListPublicAgencyApps.php`. Tes: `tests/Feature/PublicAgencyAppControllerTest.php`.

## `GET /api/public/beranda`

Teks beranda portal ([D-023](decisions.md#d-023--2026-10-14--teks-beranda-tersimpan-di-server-teks-html-tetap-sebagai-isi-awal), `initBeranda()` di `public/assets/js/main.js`; judul pembuka diisi komponen React `resources/js/portal/beranda/judul-pembuka.tsx`, [D-045](decisions.md#d-045--2026-10-15--portal-beralih-ke-react-bertahap-kata-bergilir-di-judul-pembuka)). Bentuknya sama dengan dokumen dashboard tanpa `id` butir, ditambah `diperbarui`: waktu terakhir disimpan, atau `null` selama isinya masih teks di HTML. `hero.kataBergilir` selalu dipakai, juga saat `diperbarui` `null`: kata judul yang sama dengan salah satunya bergilir sampai kembali ke kata judul, diam 10 detik, lalu berulang.

| Hal | Perilaku |
|---|---|
| Berhasil | `200`. Bila `diperbarui` `null`, beranda membiarkan teks HTML; bila tidak, teksnya diganti isi ini. Teks wajib ditampilkan sebagai teks polos; tujuan tombol dipasang hanya bila skemanya diizinkan. `video` berisi `{ "id", "label", "durasi", "judul" }` (ID video YouTube, tanpa tautannya) atau `null` bila belum diisi; tombol "Tonton alur pelayanan" hanya tampil bila ada video, dan pemutar `youtube-nocookie.com` baru dimuat saat dialog dibuka. `logo` mitra (alamat bucket publik atau `null`) menggantikan inisial di lencana bila beralamat `http(s)`. Isi kanal dengan `tautan` yang sah menjadi tautan; alamat `http(s)` dibuka di tab baru, halaman portal, `tel:`, dan `mailto:` di tab yang sama; tautan lain diabaikan dan isinya tampil sebagai teks. `beritaTerbaru.tampil` dan `beritaTerbaru.jumlah` selalu dipakai, juga saat `diperbarui` `null`: bagian *Berita terbaru* (`initBeritaTerbaru()`) menampilkan sebanyak `jumlah` tulisan teratas dari `GET /api/public/berita` selama `tampil` dan ada tulisan terbit ([D-087](decisions.md#d-087--2026-10-26--berita-terbaru-di-beranda)). |
| Galat | `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah batas laju yang sama dengan `GET /api/public/faq`; `503` bila data tidak bisa dibaca. Beranda tetap menampilkan teks HTML-nya, dan *Berita terbaru* memakai pengaturan bawaan (tampil, 3 tulisan). |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicHomepageController.php`, `app/Actions/ShowPublicHomepage.php`. Tes: `tests/Feature/PublicHomepageControllerTest.php`.

## `GET /api/public/jadwal`

Teks pembuka halaman Jadwal portal ([D-080](decisions.md#d-080--2026-10-25--teks-pembuka-halaman-jadwal-diatur-dari-layanan-luar-kantor), `initTeksJadwal()` di `public/assets/js/main.js`): dokumen `keliling` seperti di dashboard, ditambah `diperbarui`.

| Hal | Perilaku |
|---|---|
| Berhasil | `200` `{ "pembuka", "jam", "luarKantor", "diperbarui" }`. Bila `diperbarui` `null` (belum pernah disimpan), halaman membiarkan teks HTML; bila tidak, elemen bertanda `data-jadwal-teks`, `data-jadwal-judul`, dan `data-jadwal-catatan` diganti isi ini sebagai teks polos, dan isian kosong disembunyikan. |
| Galat | `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah batas laju yang sama dengan `GET /api/public/faq`; `503` bila data tidak bisa dibaca. Halaman tetap menampilkan teks HTML-nya. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicSchedulePageController.php`, `app/Actions/ShowPublicSchedulePage.php`. Tes: `tests/Feature/PublicSchedulePageControllerTest.php`, `tests/Feature/PortalPagesTest.php` (teks HTML sama dengan isi awal).

## `GET /api/public/halaman/{slug}`

Isi halaman Kebijakan Privasi (`kebijakan-privasi`) dan Syarat & Ketentuan (`syarat-ketentuan`) ([D-024](decisions.md#d-024--2026-10-14--halaman-statis-tersimpan-di-server-teks-html-tetap-sebagai-isi-awal), `initHalaman()` di `public/assets/js/main.js`).

```json
{ "judul": "Informasi resmi.", "judulLanjutan": "Dipakai dengan bijak.", "pengantar": "Syarat & ketentuan · berlaku sejak [tanggal terbit]", "isi": "<h2>Sifat informasi.</h2><p>…</p>", "diperbarui": null }
```

| Hal | Perilaku |
|---|---|
| Berhasil | `200`. `diperbarui` berisi waktu terakhir disimpan, atau `null` selama halaman belum pernah disimpan; portal lalu membiarkan teks HTML-nya. `isi` adalah HTML terbatas dari editor dashboard. Klien wajib membangunnya ulang hanya dari elemen yang diizinkan (lihat D-024), bukan memasangnya langsung sebagai HTML. |
| Galat | `404` untuk nama halaman lain; `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah batas laju yang sama dengan `GET /api/public/faq`; `503` bila data tidak bisa dibaca. Halaman tetap menampilkan teks HTML-nya. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicStaticPageController.php`, `app/Actions/ShowPublicStaticPage.php`. Tes: `tests/Feature/PublicStaticPageControllerTest.php`.

## `GET /api/public/situs`

Deskripsi dan hak cipta di kaki halaman portal ([D-026](decisions.md#d-026--2026-10-14--pengaturan-situs-tersimpan-di-server-hanya-administrator-yang-menyimpan), `initSitus()` di `public/assets/js/main.js`).

```json
{ "deskripsi": "…", "hakCipta": "…", "diperbarui": null }
```

| Hal | Perilaku |
|---|---|
| Berhasil | `200`, hanya bagian yang dipakai portal. `diperbarui` berisi waktu terakhir disimpan, atau `null` selama isinya masih teks di HTML; portal lalu membiarkan teks HTML-nya. Teks wajib ditampilkan sebagai teks polos; tujuan tautan dipasang hanya bila skemanya diizinkan. |
| Galat | `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah batas laju yang sama dengan `GET /api/public/faq`; `503` bila data tidak bisa dibaca. Portal tetap menampilkan teks HTML-nya. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Bilah pengumuman tidak lagi termuat di sini sejak D-082; lihat `GET /api/public/pengumuman`.

Kode: `app/Http/Controllers/PublicSiteController.php`, `app/Actions/ShowPublicSite.php`. Tes: `tests/Feature/PublicSiteControllerTest.php`.

## `GET /api/public/pengumuman`

Bilah pengumuman di atas daftar berita halaman Informasi ([D-082](decisions.md#d-082--2026-10-25--bilah-pengumuman-pindah-ke-berita--pengumuman)) dan, bila dipilih, di bawah pembuka Beranda ([D-083](decisions.md#d-083--2026-10-25--bilah-pengumuman-dari-tulisan-dan-di-beranda)); `initPengumuman()` di `public/assets/js/main.js`, penanda `data-pengumuman`, `data-pengumuman-tag`, `data-pengumuman-teks`, `data-pengumuman-label`, dan di Beranda `data-pengumuman-beranda` dengan `data-pengumuman-bilah`.

```json
{ "aktif": true, "beranda": false, "kategori": "pengumuman", "teks": "…", "tautanLabel": "Baca", "tautanUrl": "berita-detail.html", "diperbarui": null }
```

| Hal | Perilaku |
|---|---|
| Isi | Bilah teks sendiri: `kategori` `pengumuman`. Bilah dari tulisan: `teks` = judul, `kategori` = kategori tulisan, `tautanUrl` = `/berita/{slug}`; selama tulisan itu tidak terbit atau sudah dihapus, `aktif` `false` dan `teks` serta `tautanUrl` kosong. Id tulisan dan sumbernya tidak dikirim. |
| Berhasil | `200`. Label bilah mengikuti `kategori`. Beranda menampilkan bilah hanya bila `aktif` dan `beranda`, dan tetap menyembunyikannya bila `diperbarui` `null`. Bila `diperbarui` `null`, halaman Informasi membiarkan bilah di HTML; bila tidak, bilah disembunyikan saat dimatikan atau teksnya kosong, teks dipasang sebagai teks polos, dan tujuan tautan dipasang hanya bila skemanya diizinkan (tanpa tujuan yang sah, bilah tampil sebagai teks tanpa label). |
| Galat | `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah batas laju yang sama dengan `GET /api/public/faq`; `503` bila data tidak bisa dibaca. Halaman tetap menampilkan bilah di HTML. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicAnnouncementBarController.php`, `app/Actions/ShowPublicAnnouncementBar.php`. Tes: `tests/Feature/PublicAnnouncementBarControllerTest.php`, `tests/Feature/PortalPagesTest.php` (bilah di HTML Informasi sama dengan isi awal; bilah Beranda tersembunyi di bawah pembuka).

## `GET /api/public/kuesioner`

Kuesioner mana yang menerima jawaban, untuk halaman `/kuesioner` dan `/kuesioner/{jenis}` ([D-098](decisions.md#d-098--2026-11-20--kuesioner-bisa-ditutup-dan-dibuka-lagi-dari-pengaturan--kuesioner), `muatDibuka()` di `resources/js/portal/kuesioner/kuesioner.tsx`).

```json
{ "wajibPajak": { "dibuka": true }, "operator": { "dibuka": false } }
```

| Hal | Perilaku |
|---|---|
| Berhasil | `200`, hanya `dibuka`; kapan kuesioner dibuka atau ditutup tidak dipublikasikan. Keduanya `true` sebelum Administrator pertama menyimpan. Portal membacanya sebelum menampilkan kuesioner, sebelum mengirim jawaban, dan saat tablet loket kembali ke awal. |
| Galat | `422` untuk query parameter apa pun; `405` untuk metode tulis; `429` setelah batas laju yang sama dengan `GET /api/public/faq`; `503` bila data tidak bisa dibaca. Bila jawabannya gagal atau tidak dikenal, portal menganggap kuesioner dibuka. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicQuestionnaireController.php`, `app/Actions/ShowPublicQuestionnaires.php`. Tes: `tests/Feature/PublicQuestionnaireControllerTest.php`.

## `POST /api/public/pesan`

Formulir Kontak di portal ([D-016](decisions.md#d-016--2026-10-13--pesan--pengaduan-tersimpan-di-server), `initPesanForm()` di `public/assets/js/main.js`). Satu-satunya API publik yang menulis data.

```json
{ "jenis": "pengaduan", "nama": "Yohanes", "kontak": "+62 812-3456-7890", "layanan": "Samsat Keliling", "isi": "…", "persetujuan": true, "kode_tambahan": "" }
```

| Hal | Perilaku |
|---|---|
| Berhasil | `201` `{"tiket": "PINTU-7KQ2MX", "kode": "AbCdEfGhIjKlMnOpQrStUv"}`. Pesan disimpan dengan sumber `formulir` dan status `baru`; sumber, status, atau isian lain dari pengunjung diabaikan. `kode` membuka halaman lacak pesan `/pesan/{kode}` ([D-058](decisions.md#d-058--2026-10-17--lacak-pesan-dan-pengaduan-oleh-pengirim)). |
| Validasi | `422` dengan pesan per isian bila jenis atau layanan tidak dikenal, kontak kosong atau bukan email/nomor telepon, isi kurang dari 10 atau lebih dari 2.000 karakter, berisi karakter kontrol, atau persetujuan tidak dicentang. |
| Anti-spam | Bila `kode_tambahan` (isian tersembunyi) terisi, jawabannya tetap `201` dengan nomor tiket dan kode acak, tetapi pesan tidak disimpan. `429` setelah 5 pesan per jam dari satu IP: `{"message": "Terlalu banyak pesan dari jaringan ini. Coba lagi dalam satu jam, atau hubungi kami lewat kanal lain."}`. Batas laju API publik umum (D-013) juga berlaku. |
| Privasi | Tidak memulai sesi dan tidak memasang cookie. Log hanya mencatat `message.received` dengan nomor tiket. |

Kode: `app/Http/Controllers/PublicMessageController.php`, `app/Http/Requests/SubmitPublicMessageRequest.php`. Tes: `tests/Feature/PublicMessageControllerTest.php`.

## `GET /api/public/pesan/{kode}`

Halaman lacak pesan `/pesan/{kode}` ([D-058](decisions.md#d-058--2026-10-17--lacak-pesan-dan-pengaduan-oleh-pengirim), komponen `resources/js/portal/pesan/lacak-pesan.tsx`). Hanya kode acak 22 karakter yang membuka pesan; tidak ada pencarian.

```json
{
  "tiket": "PINTU-7KQ2MX", "jenis": "pengaduan", "layanan": "Samsat Keliling", "isi": "…",
  "diterima": "2026-10-17T01:00:00+00:00", "status": "diproses",
  "balasan": [{ "isi": "…", "waktu": "2026-10-17T03:00:00+00:00" }]
}
```

| Hal | Perilaku |
|---|---|
| Berhasil | `200`. `status`: `baru`, `diproses`, atau `selesai`. `balasan` hanya tanggapan yang ditandai untuk pelapor, urut waktu, tanpa nama petugas. Nama, kontak, dan catatan internal tidak pernah dikirim. |
| Galat | `404` `{"message": "Pesan tidak ditemukan. Periksa kembali tautan lacak Anda, atau lacak dengan nomor tiket di halaman Kontak."}`; `422` untuk query parameter apa pun; `429` setelah batas laju API publik umum. |
| Cache | `Cache-Control: no-store`; tidak memulai sesi dan tidak memasang cookie. |

Kode: `app/Http/Controllers/PublicMessageStatusController.php`, `app/Actions/ShowPublicMessage.php`. Tes: `tests/Feature/PublicMessageTrackingTest.php`.

## `POST /api/public/pesan/lacak`

Bagian *Lacak pesan* di halaman Kontak ([D-058](decisions.md#d-058--2026-10-17--lacak-pesan-dan-pengaduan-oleh-pengirim), `initLacakPesanForm()` di `public/assets/js/main.js`): nomor tiket dan kontak yang dipakai saat mengirim, untuk pengirim yang menyimpan nomor tiket tetapi tidak tautannya.

```json
{ "tiket": "PINTU-7KQ2MX", "kontak": "0812 3456 7890" }
```

| Hal | Perilaku |
|---|---|
| Berhasil | `200` `{"kode": "AbCdEfGhIjKlMnOpQrStUv"}`; portal lalu membuka `/pesan/{kode}`. Nomor tiket boleh tanpa `PINTU-`, huruf kecil, atau berspasi. Nomor telepon dicocokkan menurut angkanya (`0812…`, `62812…`, `+62 812-…` sama); email tanpa membedakan huruf besar. Pesan yang dicatat tanpa kontak tidak bisa ditemukan dengan cara ini. |
| Galat | `404` `{"message": "Nomor tiket dan kontak tidak cocok dengan pesan mana pun. Periksa kembali keduanya."}` untuk setiap ketidakcocokan, sehingga nomor tiket saja tidak mengungkap apa pun; `422` bila salah satu kosong ("Isi nomor tiket pesan Anda.", "Isi email atau nomor WhatsApp yang Anda pakai saat mengirim pesan."); `429` setelah 5 percobaan per menit atau 30 per jam dari satu IP (`public-message-lookups`): `{"message": "Terlalu banyak percobaan dari jaringan ini. Coba lagi beberapa saat lagi."}`. |
| Privasi | Tidak memulai sesi dan tidak memasang cookie; kontak dikirim di badan permintaan, tidak di alamat. |

Kode: `app/Http/Controllers/PublicMessageLookupController.php`, `app/Http/Requests/LookUpPublicMessageRequest.php`, `Message::hasContact()`. Tes: `tests/Feature/PublicMessageTrackingTest.php`.
