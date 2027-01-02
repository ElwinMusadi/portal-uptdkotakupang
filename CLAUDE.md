# PINTU — ringkasan untuk Claude Code

Ringkasan singkat per 2027-01-02. Status terbaru, rincian, dan riwayat ada di [`KONTEKS-PROYEK.md`](KONTEKS-PROYEK.md): baca lebih dulu, dan perbarui di commit yang sama dengan setiap perubahan (prosedurnya di §19). Bila ada yang bertentangan, ikuti urutan ini: instruksi pemilik, lalu [`AGENTS.md`](AGENTS.md) (batasan alat AI), [`docs/decisions.md`](docs/decisions.md) (keputusan D-001 dst.), `KONTEKS-PROYEK.md`, baru berkas ini. Jangan menulis rahasia di berkas ini.

## Tujuan dan arsitektur

PINTU (Portal Informasi dan Pelayanan) adalah portal informasi dan pelayanan pajak kendaraan milik UPTD Pendapatan Daerah Wilayah Kota Kupang (Samsat Kota Kupang), BPAD Provinsi NTT. Pemakainya warga wajib pajak (portal) dan pegawai UPTD (dashboard, absensi). Bahasa produknya Indonesia, dengan waktu acuan WITA (`Asia/Makassar`).

Semuanya satu aplikasi Laravel di root repository, satu origin (D-002):

| Bagian | Alamat | Isi |
|---|---|---|
| Portal publik | `/`, `/layanan`, `/penerimaan`, `/pemetaan`, … | Blade berisi HTML statis (`resources/views/portal`) + `public/assets/js/main.js`; komponen React di `[data-react]` (D-045) |
| Dashboard | `/dashboard` (rute hash `#/…`) | SPA React di `resources/js/dashboard` |
| Absensi (PWA) | `/absen` | React, akun yang sama dengan dashboard |
| API JSON | `/api/…` | Laravel + Sanctum (sesi cookie SPA) |

- Produksi: https://uptdpenda-kupang.web.id di Laravel Cloud, region Singapura, MySQL 8.4, bucket privat dan publik. Push ke `main` langsung di-deploy (Push to deploy, deploy menjalankan `php artisan migrate --force`). Cloudflare hanya untuk DNS dan pengalihan `pintu.` → domain utama.
- Database produksi terpisah dari lokal: data yang diisi di lokal tidak sampai ke produksi.
- Modul utama: konten portal (Beranda, Layanan, Berita, Regulasi, dll.), Persyaratan Layanan dengan contoh kuitansi jual beli dan template surat Word/PDF di `public/assets/unduhan` (D-102), Layanan Luar Kantor, Antrean Online (D-051), Pemetaan PKB (D-052, D-064; impor besar bertahap tanpa permintaan panjang D-103), Laporan Penerimaan dari berkas STS (D-047–D-049), Realisasi Target Form I gabungan dan Form I.I Kota Kupang (D-068, D-070, D-101), Nomoratur SKPD (D-071), tema (D-057), Kalkulator PKB + API data kendaraan (D-041, Pergub 64/2026 D-088, SWDKLLJ per golongan D-089, kunci API Data Potensi D-076, D-077), pemilih pegawai SIKAP di Tambah akun (D-075), dan Kuesioner wajib pajak dan operator di `/kuesioner` (15 pernyataan dalam lima aspek, pengisi mencoba PINTU lebih dulu, data diri wajib pajak) yang mengirim jawaban ke Google Formulir (D-095–D-097) dan bisa ditutup atau dibuka lagi per kuesioner oleh Administrator di Pengaturan › Kuesioner (D-098), dan halaman Ikhtisar `/laporan-penerimaan` untuk rapat (penerimaan semua loket dengan saringan seperti dashboard, Realisasi Target, Pemetaan PKB, dan transaksi bayar PKB di loket sejak tanggal Data Potensi per kelurahan, sampai STS terakhir, tanpa identitas) yang bisa dibuka siapa saja selama Administrator mengaktifkannya di Pengaturan › Halaman Ikhtisar (D-099, D-100).

## Stack, versi, dan perintah

- **Backend:** PHP 8.3, Laravel 13.35, Sanctum 4.3, league/flysystem-aws-s3-v3. **Dev:** PHPUnit 12.5 (bukan Pest), Pint, Laravel Boost 2.10.
- **Frontend:** React 19.3, react-router 8.4 (hash), TanStack Query 5, React Hook Form 7 + Zod 4.6, radix-ui/shadcn, Vite 8.3, TypeScript 6.0, Tailwind CSS 4.3, oxlint.
- **Data:** MySQL 8 (database lokal `pintu`, kredensial di `.env`); SQLite di memori untuk tes.
- **Mesin pemilik:** Windows 11, Laravel Herd (`https://portal-uptdkotakupang.test`), Node 24, PowerShell dan Git Bash.

| Perintah | Kegunaan |
|---|---|
| `composer test` | Semua tes PHPUnit di SQLite memori (±55–105 detik, 2152 tes) |
| `php artisan test --compact <berkas> --filter=<tes>` | Tes tertentu |
| `composer test:mysql` | **Mereset database `pintu`** (berisi data pemilik); hanya dengan izin pemilik dan cadangan |
| `npm run typecheck` / `npm run lint` / `npm run build` | `tsc -b` / `oxlint resources/js` / `tsc -b && vite build` |
| `npm run dev` | Server Vite (dijalankan pemilik) |
| `vendor/bin/pint --format agent <berkas>` | Format PHP, hanya berkas yang diubah |
| `node scripts/sync-partials.mjs --check` | Cek header/footer portal yang disalin ke semua halaman |
| `php artisan pintu:create-admin`, `pintu:activation-link`, `pintu:export-production`, `pintu:copy-uploads`, `pintu:rewrite-upload-urls` | Akun dan pindah data ke produksi |

Build di Laravel Cloud: `composer install --no-dev && npm ci && npm run build && php artisan optimize`.

## Cara kerja dengan pemilik

- Komunikasi dan laporan dalam Bahasa Indonesia. Keputusan penting ditanyakan dengan pilihan ganda (pilihan yang disarankan ditulis pertama, berlabel "(Recommended)"); hal yang bisa diputuskan dari kode tidak perlu ditanyakan.
- Kerjakan satu irisan utuh (server, dashboard, portal, tes, dokumentasi), verifikasi, lalu laporkan dan tutup dengan **"Commit dan Push?"**.
- **"Commit dan Push" berarti langsung tayang (D-069):**
  1. commit di `laravel-development`;
  2. `git push origin laravel-development`;
  3. `git merge-base --is-ancestor main HEAD`;
  4. `git push origin laravel-development:main`;
  5. `git fetch origin main:main`.

  Bila `main` tidak bisa dimajukan langsung, berhenti dan tanya. Persetujuan berlaku untuk satu kali itu saja. Tes, typecheck, dan build harus lulus sebelum commit.
- Setiap commit memperbarui `KONTEKS-PROYEK.md`:
  - kepala berkas;
  - §3 Status;
  - bagian yang terdampak;
  - §16 bila ada keputusan baru;
  - §17: hash commit sebelumnya dan baris baru;
  - §18;
  - §20 log.

  Keputusan baru pemilik dicatat sebagai D-0xx di `docs/decisions.md`.
- Pesan commit memakai Conventional Commits berbahasa Inggris (`feat(pintu): …`, `fix(pintu): …`, `docs(pintu): …`). Badannya menjelaskan keputusan dan diakhiri trailer `Co-Authored-By`.
- Sesi lain bisa bekerja di checkout yang sama. Periksa `git log -3` dan `git diff` per berkas sebelum staging.

## Batasan penting

- Pemilik login sendiri. Jangan mengetik kata sandi atau kredensial, dan jangan mencetak isi `.env`, token, atau NIP akun uji.
- Berkas STS dan Data Potensi (`docs/Data Penerimaan/`, diabaikan git) berisi nama, nomor polisi, dan alamat. Jangan di-commit, dan laporkan angka ringkasan saja.
- Jangan menjalankan SQL, migrasi, reset, atau seed ke database yang tidak ditunjuk. `pintu` adalah database dev yang ditunjuk, tetapi isinya data pemilik.
- Jangan menekan *Simpan* pada data pemilik saat menguji di dashboard lokal. Aksi di dashboard produksi hanya atas permintaan pemilik.
- Jangan menghentikan `npm run dev` milik pemilik; minta pemilik melakukannya. Minta izin sebelum memakai alat MCP Laravel Boost.
- Jangan memperkenalkan Next.js, Inertia, Livewire, Pest, PostgreSQL, Workers, atau penyedia database baru.

## Konvensi kode

- **Bahasa:**
  - teks UI, pesan galat, dan dokumentasi berbahasa Indonesia;
  - nama kelas dan pesan commit berbahasa Inggris;
  - kolom database dan properti JSON berbahasa Indonesia (`judul`, `tanggalMulai`, `aktif`);
  - nama fungsi dan variabel frontend berbahasa Indonesia (`muatJudul`).
- **PHP:**
  - selalu pakai kurung kurawal, constructor property promotion, tipe kembalian eksplisit, dan PHPDoc dengan array shape;
  - validasi di FormRequest, otorisasi di Policy, logika bisnis di `app/Actions`;
  - buat berkas dengan `php artisan make:… --no-interaction`; model baru disertai factory.
- **API:**
  - JSON polos tanpa amplop `data` (`JsonResource` tanpa pembungkus), ULID huruf kecil, tanpa paginasi kecuali disetujui;
  - galat 422 berbahasa Indonesia;
  - semua rute `Cache-Control: no-store`;
  - API publik tanpa sesi atau cookie, menolak query parameter yang tidak terdaftar, dibatasi 300 permintaan/menit/IP.
- **Log aktivitas:** ditulis ke tabel `activities` dalam transaksi yang sama dan hanya bila ada perubahan. Data pribadi tidak pernah masuk log.
- **Dashboard:**
  - TypeScript ketat; Zod dengan batas yang sama dengan server;
  - hook TanStack Query di `lib/*.ts`, rute di `app/router.tsx`, komponen shadcn di `components/ui`;
  - ukuran dalam `rem` atau skala Tailwind.
- **Portal:**
  - pertahankan markup dan copy halaman;
  - header dan footer disalin dengan `scripts/sync-partials.mjs`;
  - CSS dan JS di `public/assets` ditulis tanpa versi; middleware global `AddPortalAssetVersions` menambahkan `?v=` isi berkas saat disajikan (D-093), karena domain utama menyimpannya setahun `immutable`. Gambar dan video tidak diberi versi: berkas pengganti perlu nama baru.
- **Tes:**
  - setiap perilaku baru dites beserta mode gagalnya;
  - logika baru diuji mutasi: ubah satu syarat, pastikan tes gagal, lalu pulihkan;
  - mutan yang bertahan berarti tes kurang, atau kodenya mubazir.

## Keputusan desain dan alasannya

- **React SPA + JSON API dalam satu aplikasi Laravel (D-001, D-002):** tanpa CORS, sesi cookie Sanctum, dan satu deploy.
- **Portal berupa HTML lengkap dari server yang diisi API publik (D-023):** teks HTML menjadi isi awal yang terbaca mesin pencari dan tetap tampil bila API gagal.
- **React di portal dipasang bertahap di atas Blade (D-045):** tanpa SPA atau SSR.
- **Teks portal yang bisa diubah dari dashboard (D-023, D-080):** disimpan sebagai pengaturan bernama modulnya (mis. `beranda`, `keliling` = teks pembuka halaman Jadwal, `berita` = bilah pengumuman Informasi sejak D-082, juga Beranda dan dari satu tulisan sejak D-083; Pengaturan Situs `situs` hanya identitas portal), jadi hak akses (`SettingPolicy`) dan log aktivitas (`SaveSetting`) mengikuti modul itu. Teks di HTML sama dengan isi awal di server; `main.js` menggantinya hanya bila `diperbarui` tidak `null`, dan HTML tetap tampil bila API gagal. Pengaturan baru juga didaftarkan di dashboard (`types.ts`, `hybrid.ts`, `meta.ts`, `seed.ts`).
- **Impor STS (D-047, D-079):** laporan dihitung tanpa identitas wajib pajak; transaksi dikenali lewat sidik HMAC (nopol, tanggal, jenis daftar, jumlah) dengan `APP_KEY`, jadi impor ulang tidak menggandakan penerimaan. Karena itu `APP_KEY` produksi sama dengan lokal (D-065).
  - NOPOL, nama, RT/RW, dan kolom STS lain hanya disimpan di `revenue_transactions.rincian` (JSON terenkripsi) untuk transaksi 7 hari terakhir (WITA), untuk tabel *Rincian penerimaan* di dashboard; setiap impor mengosongkan yang lebih lama, dan impor ulang melengkapi yang kosong;
  - `insert()` melewati cast, jadi rincian dienkripsi lewat `RevenueTransaction::encryptDetails()`; portal dan API publik tidak pernah menerimanya.
- **Angka publik disamarkan di server:**
  - kelompok di bawah 3 transaksi pada Laporan Penerimaan portal (D-048, D-049);
  - angka 1–2 kendaraan di Pemetaan PKB, termasuk angka yang bisa dipakai menghitungnya balik (D-052).

  Identitas wajib pajak hanya ada di dashboard, untuk sasaran penagihan.
- **Draf berita dengan AI (D-085):** *Tulis berita › Buat dengan AI* membaca tautan dan/atau sampai 5 dokumen (PDF, Word, JPEG, PNG) lewat API kompatibel OpenAI (`AiClient`, Sumopod `gemini/gemini-4-argon` lebih dulu), lalu mengisi formulir untuk ditinjau; dokumen tidak disimpan. Pengaturan › Integrasi AI hanya untuk Administrator; kunci terenkripsi `APP_KEY`, tidak pernah dikirim balik dan tidak dikirim ke host lain, dengan `.env` (`SUMOPOD_*`) sebagai cadangan. Tautan dibaca `PublicPageFetcher` dengan pengaman SSRF (alamat publik saja, alamat dikunci, maks. 3 pengalihan), dan HTML jawaban AI dibersihkan `RichTextCleaner` ke HTML editor. Permintaan AI dibatasi 75 detik karena Cloudflare memutus di 100 detik.
- **Pratinjau tulisan dan sampul (D-086):** tombol *Pratinjau* menyimpan dulu, lalu membuka `/berita/pratinjau/{id}`: tautan bertanda tangan `APP_KEY` atas alamat relatif, 24 jam, bisa dibagikan tanpa login; server menyisipkan pita dan data tulisan (JSON ter-escape) ke halaman `berita-detail` yang sama, dengan `noindex` dan `no-referrer`. Sampul tidak pernah dipotong: rasio asli di editor dan halaman tulisan, utuh berlatar buram (`.ph--utuh`) di kartu.
- **Produksi tetap MySQL, bukan Cloudflare D1 (D-065):** D1 dari luar Workers hanya lewat REST berbatas, tanpa transaksi interaktif, dan tanpa driver Laravel.
- **Pegawai dari SIKAP (D-075):** kunci API SIKAP hanya ada di server (proxy `/api/akun/pegawai-sikap`, khusus Administrator). Akun hanya mengambil NIP + Nama, dan saat disimpan server membaca ulang nama per NIP, karena nama dari browser tidak dipercaya. Input manual tetap ada untuk petugas di luar UPTD. Email dan no HP SIKAP tidak dipakai di v1 (pemilik): dibuang di server, tidak disimpan.
- **Data kendaraan dengan kunci API Data Potensi (D-076, D-077, D-078):** `api.uptdpenda-kupang.web.id` kini Worker `api-potensi-ntt`, tanpa Cloudflare Access sejak 2026-10-24. PINTU hanya mengirim `NJKB_API_KEY` sebagai `Authorization: Bearer`; tanpa kunci, pencarian "belum dikonfigurasi". Header dan env Access (`NJKB_ACCESS_*`) sudah dibuang (D-078). Kunci "PINTU" mencakup **semua UPT**, karena kalkulator di dashboard dan portal harus bisa menghitung semua nomor polisi NTT. `403 region_not_allowed` berarti wilayah kunci salah diatur: dicatat di log (tanpa nomor polisi), dashboard memberi pesan wilayah, portal memberi pesan gagal biasa tanpa menyebut wilayah.
- **Form I (D-068, D-070):** realisasi dihitung dari STS semua loket, tanpa opsen. Saldo awal diisi manual untuk bulan sebelum STS lengkap, dan transaksi di bulan-bulan itu tidak dihitung. Ada satu target per tahun. Laporan bisa dibatasi sampai tanggal tertentu.
- **Nomoratur (D-071):**
  - nomor selalu 7 digit; nol di depan yang hilang di Excel dikembalikan;
  - `-` berarti tanpa SKPD, dan `null` berarti diimpor sebelum D-071;
  - impor ulang hanya melengkapi nomoratur yang kosong;
  - "terlewat" hanya dihitung untuk celah ≤ 50 nomor, karena lompatan lebih lebar dianggap tumpukan formulir lain;
  - CSV menulis `="0012345"` agar Excel mempertahankan nol.
- **Logo PINTU B1 Ruang (D-104):** berkas di `public/assets/img/pintu-b1/`; logo *ringkas* paling sempit 112 px, putih di latar gelap dan berwarna di latar terang, tidak ikut warna tema. Logo pengganti perlu folder baru. Kaki halaman memuat kredit "Development by ELWINLABS". Aturannya di `/design-system#logo`.
- **Tema (D-057):** stylesheet dibuat server di `/tema-portal.css` dan `/tema-dashboard.css`, dengan huruf yang di-host sendiri.
- **Gulir halus Lenis (D-072):**
  - Lenis 1.3.27 dilayani sendiri dari `public/assets/vendor/lenis-1.3.27/`, hanya di halaman portal berheader;
  - tidak berjalan saat gerak dikurangi, dan sentuhan tetap native;
  - gulir dari kode lewat `window.pintuScrollTo` (React: `gulirKe()` di `resources/js/portal/gulir.ts`);
  - posisi tujuan sudah memperhitungkan `scroll-padding-top`, jadi jangan menambah offset sendiri;
  - selama Lenis berhenti (menu ponsel, dialog) `html` ber-`overflow: hidden`, jadi `body` memakai `overflow-x: clip`, bukan `hidden` saja (D-091);
  - versi baru berarti folder baru, karena aset portal tidak berversi.
- **Motif latar portal (D-073):**
  - `portal.motif` (`polos` bawaan, `titik`) dipilih di Pengaturan › Tampilan, dengan `portal.kejelasanMotif` 10–100% (bawaan 40%; kepekatan titik 0,8 × persen, D-074);
  - titiknya berupa CSS dari `/tema-portal.css` (`App\Enums\ThemePattern`) di halaman berheader, karena portal bukan React;
  - komponen DotPattern 21st.dev (`components/ui/dot-pattern.tsx`) hanya dipakai dashboard untuk contohnya;
  - motif baru ditambahkan di `ThemePattern` dan `MOTIF`.

## Masalah yang sudah diselesaikan

| Masalah | Solusi |
|---|---|
| Browser pane Claude Desktop putih saat `npm run dev` berjalan (origin `:5173` diblokir, `ERR_BLOCKED_BY_CLIENT`) | Pemilik menghentikan `npm run dev`, lalu agen menjalankan `npm run build` (atau menyisipkan skrip hasil build ke halaman) |
| `vite build` gagal karena memori commit Windows habis | `RAYON_NUM_THREADS=1 TOKIO_WORKER_THREADS=1 NODE_OPTIONS=--max-old-space-size=768 node node_modules/vite/bin/vite.js build` |
| Herd menolak berkas STS bulanan (`upload_max_filesize` 2 MB) | `php artisan serve` sementara, atau naikkan batas PHP; produksi perlu ≥ 10 MB |
| Akhir baris campuran (repo LF, sebagian working tree CRLF) | Pakai alat Edit, hindari `sed -i` di Git Bash, jalankan `git diff --check`; Pint merapikan CRLF dari tulisan Python |
| Garis miring terbalik hilang di heredoc atau `node -e` | Tulis skrip ke berkas di scratchpad |
| `String.replace` JS menafsirkan `$&`, `$$` | Pakai `split(a).join(b)` |
| Kolom JSON MySQL menyusun ulang kunci (Urungkan Antrean gagal) | Bandingkan setelah `ksort` |
| Tes: `JsonResource` menjawab 201 untuk model baru; JSON menulis `15.0` sebagai `15` | Pakai `assertCreated`; harapkan bilangan bulat |
| Halaman dashboard melebar | `grid-cols-[minmax(0,1fr)]`; `min-w-0` di `SidebarInset`; `whitespace-normal` di sel tabel shadcn; wadah gulir `relative` untuk `sr-only` |
| Panel browser tersembunyi tidak menjalankan transisi atau `ResizeObserver` | Matikan transisi lewat CSS sisipan, ukur dengan `getBoundingClientRect` |
| Panel browser tersembunyi juga tidak menjalankan `requestAnimationFrame`, jadi Lenis diam | Uji di Edge headless lewat CDP (`--headless=new --remote-debugging-port`); hentikan proses Edge uji menurut folder profilnya, bukan semua `msedge.exe` |
| Hash saat dibuka meleset dengan Lenis karena isi muncul di atas tujuan selama animasi | Lompat langsung (`immediate`), lalu scroll anchoring peramban yang menahan posisinya |
| Edge headless tertahan sampai 2 menit di `php artisan serve` (satu permintaan sekaligus) setelah sesi dashboard | Pisahkan: satu peramban untuk dashboard, peramban lain berprofil baru untuk portal; beri batas waktu tiap perintah CDP |
| Worktree dengan `vendor` berupa junction menguji kode checkout utama | Jalankan PHPUnit dengan `--bootstrap` sementara yang memuat autoloader worktree |
| Menguji UI dashboard saat Herd mati, tanpa login dan tanpa menyentuh data pemilik | Harness di scratchpad: `php -S` dengan `-t public` dan router yang memberi HTML berisi aset build dashboard serta `window.fetch` tiruan untuk `/api/sesi` dan endpoint halaman itu |
| Form I produksi berbeda dari contoh pemilik | Berkas Loket SAMSAT Oktober belum diimpor, dan contoh dibuat per 7 Oktober; diselesaikan dengan pilihan *Sampai tanggal* (D-070) |
| Navbar dan menu ponsel hilang dan halaman terkunci bila menu dibuka setelah menggulir | `html` ber-`overflow: hidden` selama Lenis berhenti, sehingga `body { overflow-x: hidden }` menjadi wadah gulir yang membawa header lengket; `body` memakai `overflow-x: clip` (D-091) |
| `#hash` meleset saat isi API dipasang di atas tujuan | Scroll anchoring sudah memindahkan halaman sebelum Lenis menerima gulirnya; `gulirKe()` menyamakan Lenis dengan `scrollY` dulu (D-091) |
| Uji CDP di Git Bash: argumen `/jalur#hash` berubah menjadi path Windows | Jalankan dengan `MSYS2_ARG_CONV_EXCL="*"` |
| Uji mutasi gagal menulis berkas (`OSError: Invalid argument`) di Windows | Berkas terkunci sesaat; coba ulang penulisan, lalu pastikan berkas sudah pulih sebelum melanjutkan |
| Perbaikan CSS/JS portal sudah tayang tetapi pengunjung lama tetap melihat versi lama (juga setelah muat ulang) | Domain utama menyajikan `public/assets` dengan cache setahun `immutable`; CSS/JS diberi `?v=` isi berkas oleh middleware (D-093). Cek di peramban: `performance.getEntriesByType("resource")` dengan `transferSize` 0 berarti dari cache |
| Impor Data Potensi setahun di produksi gagal `504` (langkah *selesai* berjalan beberapa menit di MySQL Flex 512 MiB) | Jangan kerjakan hitungan atau penghapusan atas ratusan ribu baris dalam satu permintaan: ringkasan dihitung per bagian, data lama ditandai lalu dihapus bertahap, diulang dari peramban (D-103) |
| Penghapusan bertahap Data Potensi lama tetap `504` (`DELETE … WHERE potential_import_id = ? LIMIT 1000`) | Kueri itu berjalan lewat indeks kecamatan/kelurahan, jadi barisnya tersebar acak di tabel yang jauh lebih besar dari memori database. Hapus menurut kunci utama (`id BETWEEN`, rentang impor disimpan `hapus_dari`/`hapus_sampai`), jangan `COUNT` tabel besar di setiap permintaan, jangan jalankan bersamaan dengan impor, kunci agar satu penghapusan sekaligus, dan batasi ±8 detik per permintaan (D-103). Periksa rencana kueri dengan `EXPLAIN` |

## TODO / pekerjaan terbuka

Daftar lengkapnya di `KONTEKS-PROYEK.md` §15 dan §18.

- **Nomoratur produksi:**
  - Oktober sudah lengkap;
  - 15.281 transaksi September menunggu impor ulang berkas STS September;
  - cek ke petugas: nomor ganda lintas loket (terutama Loket SAMSAT dan SAMSAT Corner) dan 1.548 nomor terlewat di Loket SAMSAT yang tidak muncul di STS mana pun.
- **Checklist go-live:**
  - rate limiting di edge (butuh paket Growth);
  - *Scheduler* (`model:prune`), ditunda pemilik;
  - `upload_max_filesize` ≥ 10 MB;
  - konfirmasi lokasi data ke unit hukum (PP 71/2019, UU 27/2022);
  - cadangan bucket dan database;
  - uji Absensi di HTTPS.
- **Pekerjaan lain:**
  - pemilik mencoba rasa gulir Lenis dengan mouse, touchpad, dan ponsel di situs lokal Herd atau produksi (D-072);
  - Kebijakan Privasi perlu menyebut Google Maps di halaman Kontak (D-063) dan Google Formulir untuk jawaban kuesioner, termasuk nama, umur, jenis kelamin, dan pendidikan wajib pajak (D-095, D-097);
  - Kuesioner (D-095–D-098): sudah tersambung ke Google Formulir baru yang dibuat pemilik (2026-11-18); setelah tayang pemilik membuang formulir lama, mengisi satu jawaban uji per kuesioner lalu menghapus barisnya, dan mencetak kode QR dari `/kuesioner`. Teks pertanyaan dan pilihan di Google Formulir jangan diubah. Saat pengumpulan selesai, tutup di Pengaturan › Kuesioner **dan** matikan penerimaan jawaban di Google Formulir (sakelar PINTU tidak menghentikan formulirnya sendiri, D-098);
  - Realisasi Kota Kupang (D-101): pemilik mengisi saldo awal Kota Kupang 2026 di Realisasi Target › Target produksi (kolom S/D BULAN LALU Form I.I Oktober), lalu mencocokkan Form I.I Oktober dengan contohnya; database `pintu` lokal perlu `php artisan migrate`;
  - Halaman Ikhtisar (D-099, D-100): pemilik mengaktifkan `/laporan-penerimaan` di Pengaturan › Halaman Ikhtisar produksi saat rapat dan menonaktifkannya lagi, lalu memeriksa bagian *Pembayaran PKB*; database `pintu` lokal perlu `php artisan migrate`;
  - Tanya Jawab Beranda (D-094): mulai Januari 2027 hapus kalimat keringanan Pergub 64/2026 di jawaban denda dan bayar online lewat Dashboard › Tanya Jawab;
  - Impor Data Potensi (D-103): data lama sudah terhapus dan angka produksi cocok dengan berkasnya; sisa: pemilik menyalakan *Tampil di portal*; database `pintu` lokal perlu `php artisan migrate`;
  - Logo (D-104): poster dan video di `docs/` masih berlogo lama; database `pintu` lokal perlu `php artisan migrate` (logo kartu PINTU di Aplikasi & Situs);
  - Contoh dan template surat (D-102): petugas memeriksa kalimat ketiga template surat; perubahan dibuat ulang dengan `scripts/buat-template-surat.py` sebagai `-v2`, dan namanya diganti di `layanan.blade.php` serta `main.js`;
  - persyaratan mutasi masuk perlu dicocokkan petugas dengan papan loket (D-061, D-062); balik nama sudah sama dengan papan (D-102);
  - Antrean Online: keputusan tersisa, perangkat, uji QR, kamera, dan suara, uji coba paralel, lalu Irisan 5–6.
- **Integrasi:**
  - API SIKAP (D-075): pemilih pegawai di Tambah akun sudah dibuat; menunggu kunci "PINTU (produksi)" sebagai env `SIKAP_API_*` di Laravel Cloud dan uji ujung-ke-ujung; data pejabat menyusul (endpoint `pejabat` SIKAP);
  - kunci API Data Potensi (D-076): pemilik membuat kunci "PINTU" (semua UPT, D-077) di https://potensi.uptdpenda-kupang.web.id/#kunci dan memasang `NJKB_API_KEY` di Laravel Cloud (tercatat dipakai 2026-10-23); sisa: pemilik menghapus env `NJKB_ACCESS_*` di Laravel Cloud dan `.env` lokal, mengisi `NJKB_API_KEY` di `.env` lokal bila ingin menguji lokal, dan menghapus service token PINTU di Zero Trust (D-078);
  - uji cek kendaraan NJKB dengan kendaraan sungguhan;
  - jam mulai layanan BPAD (`NJKB_SERVICE_OPENS_AT`);
  - Integrasi AI (D-085): pemilik mengisi kunci Sumopod di Pengaturan › Integrasi AI produksi (atau env `SUMOPOD_*` di Laravel Cloud), lalu Uji koneksi.
- **Konten draf:** regulasi, dokumentasi, artikel peluncuran, statistik berstatus Ilustrasi, foto dan nama pejabat.
- **Fitur belum dibuat:** ganti atau lupa sandi sendiri, MFA, notifikasi pesan, masa simpan pesan dan swafoto, statistik per rentang, ekspor CSV sasaran penagihan (perlu keputusan karena berisi data pribadi).
- **Utang kecil:**
  - kalimat lama "IndexedDB" di `docs/dashboard.md`;
  - entri usang di `.gitignore`;
  - batas login 30/menit per IP untuk kantor yang memakai satu IP.
