# NETRA NUSA --- Dokumentasi Kebutuhan Website Resmi

**Dokumen:** Product Requirements Document (PRD), UI/UX Specification,
dan Technical Blueprint\
**Nama kerja:** NETRA NUSA\
**Nama panjang sementara:** Network Ekologi Lautra Nusa\
**Versi:** 1.0\
**Status:** Draft kebutuhan --- menunggu validasi data dan keputusan
resmi lembaga\
**Tanggal:** 22 Desember 2026

------------------------------------------------------------------------

## 1. Ringkasan Eksekutif

NETRA NUSA dirancang sebagai website resmi lembaga sekaligus portal
informasi yang mendokumentasikan profil organisasi, struktur
kepengurusan, program, kegiatan, berita, publikasi, infografis, dan
capaian lembaga.

Website harus berfungsi sebagai: 1. **Situs kelembagaan** untuk
memperkenalkan identitas, mandat, visi, misi, tata kelola, dan pengurus.
2. **Portal berita dan pengetahuan** untuk menerbitkan berita, artikel,
opini, laporan lapangan, dan informasi ekologi laut. 3. **Pusat
dokumentasi** untuk menyimpan publikasi, laporan, foto, video, dan arsip
kegiatan. 4. **Media transparansi** untuk menyajikan program, wilayah
kerja, mitra, serta capaian berbasis data yang dapat diverifikasi. 5.
**Kanal kolaborasi** untuk menerima pertanyaan, tawaran kerja sama, dan
minat keterlibatan publik.

Dokumen ini adalah spesifikasi produk dan implementasi. Semua nama
pengurus, jabatan, angka capaian, lokasi program, mitra, legalitas, dan
klaim dampak wajib berasal dari data yang disahkan lembaga. Jangan
mengisi data contoh seolah-olah merupakan fakta.

## 2. Prinsip Produk

-   **Akurat:** setiap informasi kelembagaan dan angka memiliki sumber,
    pemilik data, serta tanggal pembaruan.
-   **Transparan:** bedakan rencana, kegiatan berjalan, keluaran, dan
    dampak.
-   **Editorial:** berita dan publikasi memiliki proses pemeriksaan
    sebelum terbit.
-   **Aksesibel:** mudah dibaca pada ponsel, koneksi lambat, dan oleh
    pengguna dengan kebutuhan aksesibilitas.
-   **Mudah dikelola:** staf nonteknis dapat memperbarui konten melalui
    CMS.
-   **Tidak berlebihan:** desain mengutamakan hierarki informasi,
    fotografi dokumenter, tipografi, dan ruang kosong.
-   **Bukan website pencitraan kosong:** hindari angka dekoratif, klaim
    tanpa bukti, testimoni rekaan, dan foto stok yang tidak mewakili
    kegiatan sebenarnya.

## 3. Tujuan dan Indikator Keberhasilan

### 3.1 Tujuan

-   Memperjelas identitas dan mandat NETRA NUSA.
-   Memudahkan publik menemukan informasi organisasi dan pengurus.
-   Menyediakan kanal penerbitan berita serta pengetahuan ekologi laut.
-   Menampilkan program dan kegiatan secara terdokumentasi.
-   Meningkatkan kepercayaan melalui informasi yang konsisten dan dapat
    diverifikasi.
-   Memudahkan lembaga memperbarui konten tanpa bantuan developer untuk
    pekerjaan rutin.

### 3.2 Indikator keberhasilan

-   Seluruh halaman utama dapat dikelola dari CMS.
-   Berita dapat dibuat, ditinjau, dijadwalkan, diterbitkan, dan
    diarsipkan.
-   Struktur organisasi dapat diperbarui berdasarkan periode
    kepengurusan.
-   Infografis memiliki sumber data, tanggal, dan keterangan.
-   Dokumen publikasi dapat dicari dan diunduh.
-   Website responsif dan memenuhi target performa yang disepakati.
-   Tidak ada konten contoh, angka, pengurus, atau mitra fiktif di
    lingkungan produksi.

## 4. Audiens dan Kebutuhan Pengguna

  -----------------------------------------------------------------------
  Audiens                             Kebutuhan utama
  ----------------------------------- -----------------------------------
  Masyarakat umum                     Memahami lembaga, isu, berita, dan
                                      kegiatan

  Komunitas pesisir                   Menemukan program, informasi, dan
                                      kanal komunikasi

  Akademisi/peneliti                  Mengakses publikasi, laporan, data,
                                      dan narahubung

  Pemerintah/mitra                    Memeriksa profil, tata kelola,
                                      program, dan rekam kegiatan

  Jurnalis                            Mendapatkan berita, foto terpilih,
                                      keterangan, dan kontak media

  Anggota/relawan                     Mengetahui agenda dan informasi
                                      organisasi

  Admin/editor                        Mengelola konten dengan alur kerja
                                      yang jelas
  -----------------------------------------------------------------------

## 5. Ruang Lingkup

### 5.1 Termasuk dalam MVP

-   Website publik responsif.
-   Beranda.
-   Profil lembaga.
-   Visi, misi, nilai, dan sejarah.
-   Struktur organisasi dan profil pengurus.
-   Program/fokus kerja.
-   Berita dan artikel.
-   Kegiatan dan dokumentasi.
-   Infografis.
-   Publikasi dan dokumen.
-   Mitra (hanya yang disetujui untuk dipublikasikan).
-   Kontak dan formulir pesan/kolaborasi.
-   Pencarian konten.
-   CMS dan manajemen pengguna.
-   SEO dasar, sitemap, metadata, dan analitik privasi-sadar.
-   Audit log untuk tindakan administratif penting.

### 5.2 Di luar MVP (dapat menjadi fase lanjutan)

-   Portal anggota dengan login.
-   Pendaftaran relawan/anggota yang kompleks.
-   Peta interaktif berbasis GIS.
-   Dashboard data lingkungan langsung.
-   Sistem donasi/pembayaran.
-   Integrasi WhatsApp atau email otomatis.
-   Multibahasa penuh.
-   API publik.
-   Sistem pelaporan insiden lingkungan.

Fitur di luar MVP tidak boleh ditampilkan sebagai tersedia sebelum
benar-benar dibangun dan diuji.

## 6. Arsitektur Informasi dan Sitemap

### Navigasi utama yang disarankan

1.  Beranda
2.  Tentang Kami
    -   Profil Lembaga
    -   Sejarah
    -   Visi, Misi, dan Nilai
    -   Struktur Organisasi
    -   Legalitas dan Dokumen Kelembagaan (jika disetujui)
3.  Program
    -   Fokus Kerja
    -   Program Berjalan
    -   Arsip Program
4.  Berita
    -   Berita Kegiatan
    -   Artikel dan Opini
    -   Isu Ekologi
5.  Infografis
6.  Publikasi
    -   Laporan
    -   Kajian
    -   Dokumen
7.  Dokumentasi
    -   Foto
    -   Video
8.  Mitra
9.  Kontak

Navigasi dapat disederhanakan jika jumlah konten belum mencukupi. Jangan
membuat kategori kosong hanya untuk memenuhi sitemap.

### URL yang disarankan

-   `/`
-   `/tentang/`
-   `/tentang/sejarah/`
-   `/tentang/visi-misi/`
-   `/tentang/struktur-organisasi/`
-   `/program/`
-   `/program/{slug}/`
-   `/berita/`
-   `/berita/{slug}/`
-   `/infografis/`
-   `/infografis/{slug}/`
-   `/publikasi/`
-   `/publikasi/{slug}/`
-   `/dokumentasi/`
-   `/mitra/`
-   `/kontak/`
-   `/pencarian/?q=...`

Gunakan slug yang stabil, mudah dibaca, dan tidak mengandung tanggal
yang tidak diperlukan.

## 7. Spesifikasi Halaman Publik

### 7.1 Beranda

Urutan bagian yang disarankan: 1. Header dan navigasi. 2. Hero
editorial: satu pesan utama, foto dokumenter yang relevan, dan satu CTA
utama. 3. Pengantar singkat NETRA NUSA. 4. Fokus kerja/program utama. 5.
Berita terbaru. 6. Sorotan kegiatan atau dokumentasi. 7. Infografis atau
data pilihan yang telah diverifikasi. 8. Publikasi terbaru. 9. Mitra
terpilih (jika ada persetujuan). 10. CTA kolaborasi/kontak. 11. Footer
berisi alamat/kontak resmi, navigasi, kebijakan privasi, dan identitas
hak cipta.

Jangan memaksa semua bagian tampil sekaligus. Prioritaskan konten paling
penting dan hindari homepage yang terlalu panjang tanpa hierarki.

### 7.2 Profil Lembaga

Konten: - Nama resmi dan nama singkat. - Deskripsi ringkas. - Latar
belakang pendirian. - Tujuan dan ruang lingkup kerja. - Visi, misi, dan
nilai. - Wilayah kerja yang telah dikonfirmasi. - Status dan informasi
legalitas yang boleh dipublikasikan. - Kontak resmi.

### 7.3 Struktur Organisasi

Halaman ini harus menggambarkan susunan yang disahkan lembaga, bukan
struktur generik yang dianggap sudah berlaku.

Fitur publik: - Diagram hierarki organisasi. - Nama dan jabatan. - Foto
resmi (opsional). - Masa/periode kepengurusan. - Deskripsi tanggung
jawab singkat (opsional). - Profil detail pengurus (opsional). - Tanggal
pembaruan struktur.

Fitur CMS: - Tambah/edit/nonaktifkan orang. - Kelola jabatan dan unit. -
Atur hubungan atasan-bawahan atau tingkat hierarki. - Atur urutan
tampilan. - Kelola periode kepengurusan. - Pratinjau sebelum
publikasi. - Simpan riwayat perubahan.

Aturan: - Jangan menampilkan nomor telepon pribadi, alamat rumah, atau
data sensitif. - Dapatkan persetujuan untuk foto dan biografi. -
Pengurus lama dapat dipindahkan ke arsip periode, bukan dihapus sehingga
sejarah organisasi tetap terjaga. - Sediakan tampilan daftar yang
aksesibel selain diagram visual.

### 7.4 Program

Setiap program dapat memiliki: - Nama program. - Ringkasan dan latar
belakang. - Tujuan. - Lokasi/wilayah. - Periode. - Status: direncanakan,
berjalan, selesai, atau ditangguhkan. - Kelompok penerima manfaat (jika
relevan dan aman dipublikasikan). - Aktivitas. - Hasil/keluaran. -
Indikator dan bukti. - Galeri dokumentasi. - Mitra dan sumber pendanaan
(hanya jika dapat dipublikasikan). - Laporan terkait.

Jangan menyamakan jumlah kegiatan dengan dampak ekologis. Klaim dampak
membutuhkan metode dan bukti yang memadai.

### 7.5 Berita dan Artikel

Jenis konten: - Berita kegiatan. - Siaran pers. - Artikel edukasi. -
Opini. - Catatan lapangan. - Wawancara. - Pengumuman.

Elemen artikel: - Judul. - Ringkasan/dek. - Isi artikel. - Penulis. -
Editor (opsional). - Kategori dan tag. - Gambar utama dan teks
alternatif. - Kredit foto. - Tanggal terbit dan pembaruan. -
Sumber/referensi bila diperlukan. - Artikel terkait. - Status publikasi.

### 7.6 Infografis

Infografis bukan sekadar gambar dekoratif. Setiap item harus
menyertakan: - Judul dan ringkasan. - Kategori. - Visual/berkas utama. -
Teks alternatif atau deskripsi tekstual. - Sumber data dan tautan
referensi. - Periode data. - Tanggal publikasi dan pembaruan. - Kredit
pembuat/desainer. - Catatan metodologi atau definisi istilah. - Versi
atau status koreksi bila ada.

Kategori yang dapat digunakan: - Ekosistem laut dan pesisir. -
Keanekaragaman hayati. - Sampah laut dan pencemaran. - Perubahan iklim
dan pesisir. - Program dan capaian lembaga. - Edukasi masyarakat. - Data
wilayah.

Validasi: - Angka tidak boleh dimasukkan tanpa sumber. - Grafik harus
memiliki satuan, periode, label, dan konteks. - Bedakan data primer,
data sekunder, estimasi, dan target. - Tampilkan tahun data, bukan hanya
tahun unggah. - Jika sumber berubah, catat pembaruan dan koreksi. -
Jangan menggunakan grafik yang memperbesar efek visual atau menyesatkan.

### 7.7 Publikasi

Jenis: - Laporan kegiatan. - Laporan tahunan. - Policy brief. - Hasil
kajian. - Modul edukasi. - Panduan. - Dokumen publik lain.

Metadata: - Judul. - Penulis/lembaga penerbit. - Tahun. - Ringkasan. -
Kategori. - Bahasa. - Format dan ukuran file. - Sampul. - DOI/ISBN atau
identifikasi lain (jika benar-benar ada). - Lisensi/hak penggunaan. -
Tautan unduh.

### 7.8 Dokumentasi

-   Galeri foto/video per kegiatan.
-   Tanggal dan lokasi (dengan pertimbangan keamanan).
-   Keterangan foto.
-   Kredit fotografer.
-   Persetujuan penggunaan foto.
-   Optimasi ukuran gambar.
-   Jangan mempublikasikan lokasi sensitif spesies atau habitat rentan
    jika dapat menimbulkan gangguan.

### 7.9 Kontak dan Kolaborasi

Formulir minimal: - Nama. - Organisasi (opsional). - Email atau nomor
kontak. - Topik pesan. - Isi pesan. - Persetujuan pemrosesan data.

Perlindungan: - Validasi server-side. - Rate limiting dan anti-spam. -
CAPTCHA atau honeypot jika dibutuhkan. - Notifikasi kepada alamat
resmi. - Jangan menampilkan data pesan secara publik. - Tampilkan
kebijakan privasi yang menjelaskan tujuan dan masa penyimpanan.

## 8. Spesifikasi UI/UX --- Anti AI Slop

### 8.1 Arah visual

Karakter: editorial, institusional, tenang, dokumenter, dan berorientasi
konten.

Referensi rasa visual: - Situs organisasi lingkungan yang matang. -
Majalah editorial tentang laut dan masyarakat pesisir. - Laporan tahunan
lembaga riset. - Portal berita dengan sistem tipografi dan grid yang
konsisten.

Bukan: - Dashboard SaaS generik. - Landing page startup dengan gradient
berlebihan. - Tumpukan kartu membulat tanpa alasan. - Ilustrasi AI
generik yang menggantikan dokumentasi nyata. - Ikon dekoratif di setiap
judul. - Angka statistik besar tanpa konteks. - Animasi scroll yang
mengganggu. - Efek glassmorphism atau glow yang tidak mendukung fungsi.

### 8.2 Palet warna awal

Palet ini merupakan usulan dan perlu disetujui pemilik merek.

  Token        Warna       Penggunaan
  ------------ ----------- --------------------------
  Ocean Navy   `#102A43`   Header, judul, footer
  Deep Teal    `#087E8B`   Aksen dan tautan penting
  Sea Green    `#3A8D83`   Aksen sekunder
  Sand         `#E9E2D0`   Latar bagian tertentu
  Off White    `#F7F8F5`   Latar utama
  Ink          `#1D252C`   Teks utama
  Muted        `#66737D`   Teks sekunder
  Border       `#DCE2E3`   Garis dan pemisah

Gunakan warna aksen secukupnya. Pastikan rasio kontras teks memenuhi
WCAG AA.

### 8.3 Tipografi

Usulan: - Heading: keluarga sans-serif editorial yang tegas, misalnya
Manrope atau Plus Jakarta Sans. - Body: Inter atau system sans-serif. -
Maksimal dua keluarga font. - Ukuran body desktop sekitar 16--18 px;
mobile 16 px. - Panjang baris artikel sekitar 60--80 karakter. - Gunakan
line-height yang nyaman. - Hindari terlalu banyak bobot font.

Font harus dilayani secara lokal atau melalui sumber yang disetujui,
dengan fallback sistem.

### 8.4 Layout dan komponen

-   Grid 12 kolom untuk desktop.
-   Container konten sekitar 1120--1200 px.
-   Lebar teks artikel lebih sempit daripada lebar halaman.
-   Spasi berbasis skala konsisten.
-   Radius kecil atau sedang; jangan semua elemen berbentuk pil.
-   Border tipis dan pemisah editorial.
-   Tombol hanya untuk aksi; tautan tetap terlihat sebagai tautan.
-   Kartu digunakan jika membantu membandingkan atau mengelompokkan
    konten, bukan sebagai pola wajib.
-   Header sticky hanya jika meningkatkan navigasi dan tidak memakan
    terlalu banyak ruang.
-   Footer informatif dan tidak berlebihan.

### 8.5 Fotografi

Prioritas: 1. Foto kegiatan NETRA NUSA yang autentik dan memiliki izin.
2. Foto dokumenter dari mitra dengan kredit dan izin. 3. Foto stok
berlisensi hanya sebagai fallback.

Standar: - Jangan mengubah wajah orang dalam dokumentasi. - Jangan
mengklaim foto stok sebagai kegiatan lembaga. - Sediakan alt text yang
menjelaskan isi foto. - Kompres gambar ke WebP/AVIF jika didukung. -
Gunakan focal point/crop yang dapat diatur editor. - Simpan kredit,
sumber, dan status izin.

### 8.6 Responsif

Breakpoint implementasi dapat disesuaikan: - Mobile: \< 640 px. -
Tablet: 640--1023 px. - Desktop: \>= 1024 px.

Kriteria: - Navigasi mobile dapat digunakan dengan satu tangan. -
Diagram struktur organisasi dapat digeser atau beralih ke tampilan
daftar. - Infografis tidak terpotong; sediakan versi responsif atau teks
pendamping. - Tabel memiliki mekanisme overflow yang jelas. - Tombol dan
target sentuh nyaman. - Tidak ada horizontal scroll pada halaman umum.

### 8.7 Aksesibilitas

Target minimal WCAG 2.2 AA sejauh dapat diterapkan: - Kontras warna
memadai. - Navigasi keyboard. - Fokus keyboard terlihat. - Label
formulir jelas. - Heading berurutan. - Alt text gambar. - Teks
alternatif untuk infografis. - Tidak mengandalkan warna saja. - Video
memiliki caption bila tersedia. - Animasi menghormati preferensi reduced
motion.

### 8.8 Interaksi dan motion

-   Transisi sederhana 150--250 ms.
-   Hindari parallax dan animasi masuk berulang.
-   Tidak ada autoplay audio/video.
-   Carousel tidak wajib; jika ada, pengguna dapat mengontrolnya.
-   Semua fungsi tetap dapat digunakan tanpa animasi.

## 9. CMS dan Hak Akses

### 9.1 Peran

  -----------------------------------------------------------------------
  Peran                               Hak akses
  ----------------------------------- -----------------------------------
  Superadmin                          Pengaturan sistem, pengguna, role,
                                      seluruh konten

  Admin Lembaga                       Profil, struktur, program, mitra,
                                      publikasi

  Editor                              Meninjau, mengedit, menyetujui,
                                      menerbitkan konten

  Penulis/Kontributor                 Membuat dan mengedit konten
                                      miliknya; mengirim untuk review

  Pengelola Media                     Mengelola aset media dan metadata

  Pembaca internal (opsional)         Melihat konten internal yang
                                      diizinkan
  -----------------------------------------------------------------------

Satu orang dapat memiliki lebih dari satu peran bila kebijakan lembaga
mengizinkan. Terapkan prinsip least privilege.

### 9.2 Alur editorial

`Draft → Diajukan untuk Review → Revisi (opsional) → Disetujui → Dijadwalkan/Terbit → Diarsipkan`

-   Penulis tidak otomatis dapat menerbitkan.
-   Editor dapat memberi catatan revisi.
-   Catat siapa mengubah dan menerbitkan konten.
-   Konten terbit yang diedit kembali harus memiliki jejak pembaruan.
-   Sediakan preview sebelum terbit.
-   Perubahan besar pada profil dan struktur organisasi dapat memerlukan
    persetujuan Admin Lembaga.

### 9.3 Fitur CMS umum

-   Dashboard ringkas.
-   CRUD konten.
-   Draft dan autosave.
-   Slug otomatis dengan opsi edit.
-   Preview.
-   Penjadwalan publikasi.
-   Pengelolaan kategori dan tag.
-   Media library.
-   Pengelolaan SEO.
-   Riwayat revisi.
-   Audit log.
-   Pencarian dan filter.
-   Soft delete dan pemulihan sesuai kebijakan.

## 10. Rancangan Data dan Entitas

Rancangan awal tabel/entitas: - `users` - `roles` - `permissions` -
`role_user` atau mekanisme role yang dipilih - `pages` - `posts` -
`post_categories` - `post_tags` - `post_tag` - `organization_periods` -
`organization_units` - `positions` - `people` -
`organization_memberships` - `programs` - `program_locations` -
`activities` - `infographics` - `publications` - `media_assets` -
`partners` - `partner_program` - `contact_messages` - `revisions` -
`audit_logs` - `settings`

### 10.1 Prinsip relasi struktur organisasi

-   `organization_periods` menyimpan periode kepengurusan.
-   `organization_units` menyimpan unit/bagian.
-   `positions` menyimpan definisi jabatan.
-   `people` menyimpan data profil yang boleh dipublikasikan.
-   `organization_memberships` menghubungkan orang, jabatan, unit, dan
    periode.
-   Urutan tampilan disimpan eksplisit.
-   Riwayat periode lama tetap dapat diakses jika disetujui.

### 10.2 Metadata infografis

Simpan minimal: - `title` - `slug` - `summary` - `category_id` -
`image_path` - `alt_text` - `data_period` - `source_name` -
`source_url` - `methodology_note` - `creator_credit` - `published_at` -
`updated_at` - `status`

### 10.3 Metadata media

-   Nama file asli.
-   Nama file tersimpan.
-   MIME type.
-   Ukuran.
-   Dimensi.
-   Alt text.
-   Caption.
-   Kredit.
-   Sumber.
-   Lisensi/izin.
-   Pemilik unggahan.
-   Status publikasi.

Hindari menyimpan file besar sebagai BLOB di database. Simpan file pada
storage yang sesuai dan metadata di database.

## 11. Rekomendasi Teknologi

Stack awal yang disarankan: - Backend: Laravel 13. - Database:
PostgreSQL. - Frontend: Blade + Tailwind CSS. - Interaksi ringan:
Alpine.js atau Livewire bila memang dibutuhkan. - Build asset: Vite. -
Penyimpanan media: local/object storage dengan backup. - Web server:
Nginx. - Deployment: Linux server dengan HTTPS. - Email: SMTP resmi. -
Cache/queue: Redis bila skala dan kebutuhan operasional membenarkan.

Prinsip: - Mulai sebagai modular monolith; jangan memecah microservices
tanpa alasan. - Gunakan komponen Blade yang konsisten. - Hindari
ketergantungan CDN untuk asset inti jika koneksi/privasi menjadi
pertimbangan. - Kunci versi dependency dan lakukan pembaruan keamanan. -
Pisahkan konfigurasi development, staging, dan production. - Sediakan
backup database dan file media.

## 12. Keamanan dan Privasi

-   HTTPS wajib.
-   Password di-hash menggunakan mekanisme Laravel.
-   MFA untuk akun berhak tinggi jika tersedia.
-   Rate limit login dan formulir.
-   Validasi dan sanitasi input.
-   Proteksi CSRF, XSS, SQL injection, dan upload berbahaya.
-   Batasi tipe dan ukuran file.
-   Simpan file unggahan di lokasi yang tidak dapat mengeksekusi script.
-   Gunakan authorization policy pada setiap operasi.
-   Audit tindakan sensitif.
-   Rahasia aplikasi hanya melalui environment/secret manager.
-   Jangan memasukkan credential ke repository.
-   Backup terenkripsi dan uji pemulihan.
-   Hapus atau anonimisasi pesan kontak sesuai kebijakan retensi.
-   Sediakan kebijakan privasi dan pemberitahuan cookie bila diperlukan.
-   Jangan mengumpulkan data pribadi yang tidak diperlukan.
-   Lindungi data lokasi spesies/habitat yang rentan.

### 12.1 Backup

-   Backup database terjadwal.
-   Backup media terjadwal.
-   Salinan terpisah dari server produksi.
-   Uji restore secara berkala.
-   Tetapkan RPO/RTO bersama pengelola lembaga.

## 13. SEO, Analitik, dan Distribusi

SEO: - Title dan meta description unik. - Canonical URL. - Sitemap
XML. - Robots.txt. - Open Graph dan social preview. - Structured data
yang sesuai dan tidak menyesatkan. - URL bersih. - Redirect 301 untuk
slug yang berubah. - Alt text gambar. - Halaman 404 yang membantu.

Analitik: - Ukur kunjungan, halaman populer, sumber trafik, dan
unduhan. - Hindari mengumpulkan data pribadi berlebihan. - Tentukan
platform analitik dan kebijakan privasinya. - Jangan menampilkan
statistik trafik sebagai capaian program.

Distribusi: - Tombol berbagi tautan. - Preview WhatsApp dan media
sosial. - RSS dapat dipertimbangkan untuk berita. - Newsletter menjadi
fase lanjutan jika ada pengelola dan persetujuan pengguna.

## 14. Performa dan Kualitas

Target awal: - Core Web Vitals dipantau pada perangkat nyata. - Gambar
responsif dan lazy loading untuk gambar di bawah fold. - Hindari memuat
seluruh galeri sekaligus. - CSS/JS diminimalkan pada produksi. - Cache
halaman publik yang aman. - Query database diindeks sesuai pola akses. -
Pagination untuk berita dan publikasi. - Ukuran halaman dijaga tetap
ringan.

Pengujian: - Unit test untuk logika utama. - Feature test untuk login,
role, editorial workflow, CRUD, dan upload. - Browser test untuk alur
publik utama. - Uji responsif. - Uji aksesibilitas dasar. - Uji keamanan
upload dan otorisasi. - Uji backup/restore. - Uji beban sesuai perkiraan
trafik.

## 15. Kebutuhan Konten dan Materi dari Lembaga

Sebelum produksi, minta: 1. Nama resmi lembaga dan penulisan singkat
yang disepakati. 2. Logo versi vektor/PNG transparan dan pedoman merek
jika ada. 3. Deskripsi resmi lembaga. 4. Sejarah/latar belakang. 5.
Visi, misi, nilai, dan tujuan. 6. Dokumen legalitas yang boleh
dipublikasikan. 7. Struktur pengurus yang disahkan, jabatan, periode,
dan persetujuan foto. 8. Daftar program dan status aktual. 9. Daftar
kegiatan beserta tanggal, lokasi, dan dokumentasi. 10. Berita/artikel
yang sudah disetujui. 11. Data infografis beserta sumber dan periode.
12. Laporan/publikasi yang boleh diunduh. 13. Daftar mitra dengan
persetujuan pencantuman logo/nama. 14. Kontak resmi. 15. Kebijakan
privasi dan narahubung pengelola data. 16. Domain dan akses hosting yang
sah.

### 15.1 Aturan konten

-   Jangan membuat nama pengurus, gelar, jabatan, mitra, lokasi, angka,
    atau riwayat.
-   Jangan menulis klaim "terbesar", "terdepan", "berhasil memulihkan",
    atau sejenisnya tanpa bukti.
-   Beri label jelas pada target dan capaian.
-   Cantumkan sumber pada angka dan infografis.
-   Periksa hak cipta foto, peta, logo, dan dokumen.
-   Pastikan izin publikasi orang yang dapat dikenali.
-   Konten sensitif ditinjau sebelum diterbitkan.

## 16. Tahapan Pengerjaan

### Fase 0 --- Validasi

-   Konfirmasi nama resmi dan singkatan.
-   Konfirmasi mandat dan cakupan wilayah.
-   Terima dokumen organisasi.
-   Tetapkan pemilik konten dan alur persetujuan.
-   Inventarisasi materi foto dan dokumen.

### Fase 1 --- Discovery dan desain

-   Sitemap final.
-   User flow.
-   Wireframe desktop/mobile.
-   Design tokens.
-   Komponen UI.
-   Prototype halaman utama dan halaman struktur organisasi.

### Fase 2 --- Fondasi aplikasi

-   Setup Laravel.
-   Database dan migration.
-   Authentication.
-   Role/permission.
-   Layout publik dan admin.
-   Media library.
-   Audit log.

### Fase 3 --- Modul konten

-   Profil dan halaman statis.
-   Struktur organisasi.
-   Program.
-   Berita.
-   Infografis.
-   Publikasi.
-   Dokumentasi.
-   Mitra dan kontak.

### Fase 4 --- Quality assurance

-   Pengujian fungsional.
-   Uji keamanan.
-   Uji responsif.
-   Uji aksesibilitas.
-   Uji SEO.
-   Uji backup/restore.
-   Perbaikan hasil QA.

### Fase 5 --- Peluncuran

-   Migrasi konten final.
-   Konfigurasi domain dan HTTPS.
-   Konfigurasi email.
-   Backup awal.
-   Pelatihan admin/editor.
-   Monitoring pascapeluncuran.

## 17. Acceptance Criteria

Website dinyatakan siap diluncurkan jika: - Semua navigasi utama
bekerja. - Halaman profil memakai informasi yang telah disahkan. -
Struktur organisasi sesuai dokumen resmi dan menampilkan periode. -
Admin dapat mengelola struktur tanpa mengubah kode. - Artikel mengikuti
alur draft-review-publish. - Infografis mencantumkan sumber dan periode
data. - Publikasi dapat dicari dan diunduh. - Media memiliki alt
text/kredit yang sesuai. - Formulir kontak tervalidasi dan terlindungi
dari spam dasar. - Role dan permission telah diuji. - Tampilan mobile,
tablet, dan desktop layak. - HTTPS, backup, dan pemulihan telah diuji. -
Tidak ada placeholder atau data demonstrasi yang tertinggal di
produksi. - Pengelola lembaga menyetujui konten dan desain.

## 18. Risiko dan Mitigasi

  -----------------------------------------------------------------------
  Risiko                              Mitigasi
  ----------------------------------- -----------------------------------
  Data pengurus belum final           Gunakan draft privat; jangan
                                      publikasikan sebelum disahkan

  Angka infografis tidak bersumber    Wajib metadata sumber dan periode

  Konten jarang diperbarui            Tetapkan editor dan kalender
                                      editorial

  Foto tanpa izin                     Catat kredit, sumber, dan
                                      persetujuan

  Klaim dampak berlebihan             Gunakan definisi indikator dan
                                      bukti

  CMS terlalu rumit                   Uji dengan admin nonteknis

  Website lambat                      Optimasi media, cache, pagination

  Akun admin disalahgunakan           MFA, least privilege, audit log

  Informasi lokasi sensitif terbuka   Tinjau risiko sebelum publikasi
  -----------------------------------------------------------------------

## 19. Kalender Editorial yang Disarankan

Frekuensi berikut adalah rekomendasi operasional, bukan kewajiban: -
Berita kegiatan: diterbitkan setelah verifikasi kegiatan. - Artikel
edukasi: sesuai kapasitas editor dan penulis. - Infografis: hanya ketika
data dan sumber telah diperiksa. - Publikasi/laporan: setelah dokumen
disahkan. - Profil dan struktur: diperbarui ketika ada keputusan
organisasi.

Buat kalender editorial bulanan dengan kolom: - Topik. - Format. -
Penulis. - Editor. - Sumber/materi. - Tenggat. - Status. - Tanggal
terbit.

## 20. Keputusan yang Harus Dikonfirmasi

  -----------------------------------------------------------------------
  Pertanyaan                          Status
  ----------------------------------- -----------------------------------
  Apakah nama resmi "Network Ekologi  Belum dikonfirmasi
  Lautra Nusa" atau ada penulisan     
  lain?                               

  Apakah NETRA NUSA merupakan nama    Belum dikonfirmasi
  singkat resmi?                      

  Apa cakupan wilayah kerja?          Belum dikonfirmasi

  Apa mandat dan fokus program resmi? Belum dikonfirmasi

  Apakah struktur organisasi sudah    Belum dikonfirmasi
  disahkan?                           

  Periode kepengurusan yang akan      Belum dikonfirmasi
  ditampilkan?                        

  Apakah legalitas dapat              Belum dikonfirmasi
  dipublikasikan?                     

  Siapa admin, editor, dan penanggung Belum dikonfirmasi
  jawab konten?                       

  Apakah website hanya Bahasa         Belum dikonfirmasi
  Indonesia atau multibahasa?         

  Domain dan hosting yang digunakan?  Belum dikonfirmasi
  -----------------------------------------------------------------------

## 21. Definition of Done

Pekerjaan dianggap selesai ketika: - Kebutuhan yang disepakati telah
diimplementasikan. - Seluruh alur kritis telah diuji. - Konten final
telah disetujui pemiliknya. - Tidak ada data rekaan atau placeholder
pada website publik. - Dokumentasi instalasi, deployment, backup, dan
pengelolaan CMS tersedia. - Admin menerima pelatihan singkat. - Source
code, konfigurasi, dan akses diserahkan melalui mekanisme yang aman. -
Ada penanggung jawab pemeliharaan pascapeluncuran.

------------------------------------------------------------------------

## Lampiran A --- Contoh Struktur Folder Dokumentasi Proyek

``` text
docs/
├── 00-overview.md
├── 01-prd.md
├── 02-information-architecture.md
├── 03-ui-ux-guidelines.md
├── 04-design-system.md
├── 05-public-pages.md
├── 06-cms-and-editorial-workflow.md
├── 07-organization-chart.md
├── 08-infographics-and-data-governance.md
├── 09-database-design.md
├── 10-roles-permissions-security.md
├── 11-seo-performance-accessibility.md
├── 12-testing-acceptance-criteria.md
├── 13-deployment-and-maintenance.md
└── 14-content-and-launch-checklist.md
```

## Lampiran B --- Checklist Sebelum Publikasi Konten

-   [ ] Judul dan isi telah diperiksa.
-   [ ] Nama orang, jabatan, lokasi, dan tanggal benar.
-   [ ] Foto memiliki izin dan kredit.
-   [ ] Alt text tersedia.
-   [ ] Sumber data dicantumkan untuk klaim/angka.
-   [ ] Tautan diperiksa.
-   [ ] Kategori dan tag sesuai.
-   [ ] SEO title dan description diisi.
-   [ ] Editor menyetujui.
-   [ ] Pratinjau desktop dan mobile diperiksa.

## Lampiran C --- Checklist Infografis

-   [ ] Judul menyampaikan topik dengan jelas.
-   [ ] Data memiliki sumber.
-   [ ] Periode data tercantum.
-   [ ] Satuan dan definisi jelas.
-   [ ] Grafik tidak menyesatkan.
-   [ ] Catatan metodologi tersedia jika diperlukan.
-   [ ] Kredit pembuat dan sumber visual dicantumkan.
-   [ ] Teks alternatif/deskripsi tersedia.
-   [ ] Versi final disetujui.
-   [ ] Koreksi dapat dilacak.

## Lampiran D --- Checklist Struktur Organisasi

-   [ ] Dokumen struktur telah disahkan.
-   [ ] Nama dan ejaan diperiksa.
-   [ ] Jabatan dan unit tepat.
-   [ ] Periode kepengurusan dicantumkan.
-   [ ] Urutan hierarki dikonfirmasi.
-   [ ] Foto dan biografi memiliki persetujuan.
-   [ ] Informasi pribadi tidak berlebihan.
-   [ ] Arsip periode sebelumnya ditangani sesuai kebijakan.
-   [ ] Penanggung jawab menyetujui publikasi.

------------------------------------------------------------------------

**Catatan akhir:** Dokumen ini adalah baseline kebutuhan, bukan
pernyataan bahwa semua fitur, struktur, program, atau capaian tersebut
sudah dimiliki NETRA NUSA. Keputusan organisasi dan data resmi menjadi
sumber kebenaran sebelum konten dipublikasikan atau sistem masuk
produksi.
