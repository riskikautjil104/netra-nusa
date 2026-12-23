# AGENTS.md: Panduan Vibe Coding NETRA NUSA

Baca file ini, `SECURITY.md`, `DESIGN.md`, dan `docs/PRD.md` sebelum menulis kode.
Claude Code membaca `CLAUDE.md`, jadi buat file itu berisi satu baris: `@AGENTS.md`.

## 1. Proyek
Website resmi dan CMS lembaga ekologi laut. Nama kerja **NETRA NUSA**. Nama panjang belum
dikonfirmasi, jadi ambil dari `settings` (`site_name`, `site_long_name`), jangan hardcode.

Urutan acuan jika ada konflik: instruksi pemilik proyek > `SECURITY.md` > `docs/PRD.md` >
`DESIGN.md` > file ini.

## 2. Stack
- PHP 8.3+, Laravel 13, PostgreSQL
- Blade + Tailwind CSS + Vite
- Alpine.js untuk interaksi kecil. Livewire hanya di admin bila memang perlu.
- Test: Pest atau PHPUnit (pilih satu di Fase 1, konsisten)
- Monolith modular. Tanpa microservices, tanpa SPA, tanpa API publik di MVP.

Sebelum menambah package: cek kompatibel dengan Laravel 13, masih dirawat, dan jelaskan
alasannya. Jangan tambah package untuk hal yang bisa dibuat dengan fitur bawaan.

## 3. Aturan kerja
1. Kerjakan **satu fase, satu tugas** dalam satu waktu.
2. Sebelum coding, tulis rencana singkat: file yang dibuat/diubah, skema data, risiko.
3. Jangan mengubah file di luar lingkup tugas.
4. Kode lama yang diganti dikomentari, jangan dihapus (riwayat tetap di Git).
5. Saat redesign tampilan, hanya ubah markup dan CSS. Logika tidak disentuh.
6. Kalau informasi kurang, tanya. Jangan mengarang.
7. Tugas selesai hanya jika test lulus. Laporkan hasil test apa adanya, termasuk yang gagal
   atau belum dijalankan.

## 4. Dilarang
- Data fiktif di seeder produksi: pengurus, mitra, angka, program, testimoni, lokasi.
- Lorem ipsum atau tombol/menu yang belum berfungsi.
- `{!! !!}` untuk input pengguna tanpa sanitasi.
- `$guarded = []`, `$request->all()` ke `create()`/`update()`.
- Query mentah dengan interpolasi string.
- Menampilkan fitur di luar MVP (donasi, GIS, portal anggota, dll.).
- Mengklaim "aman", "teruji", atau "production ready" tanpa bukti.

## 5. Struktur
```
app/
  Enums/                ContentStatus, ProgramStatus, UserRole
  Http/Controllers/     Public/  Admin/
  Http/Requests/        satu Form Request per aksi tulis
  Models/
  Policies/             wajib untuk setiap model yang dikelola
  Services/             PublishingService, MediaService
  Support/              HtmlSanitizer
resources/views/        public/  admin/  components/
routes/                 web.php  admin.php
```
Controller tipis. Validasi di Form Request, otorisasi di Policy, alur bisnis di Service.

## 6. Konvensi
- Kode dan nama tabel: Inggris. Teks antarmuka: Indonesia.
- Slug unik dan stabil. Slug berubah berarti simpan redirect 301.
- Waktu disimpan UTC, ditampilkan `Asia/Jayapura` (WIT). Jadikan setting.
- Enum PHP untuk status, bukan string bebas.
- Eager load relasi. Paginasi semua daftar. Index pada `slug`, `status`, `published_at`.
- Commit kecil: `feat:`, `fix:`, `refactor:`, `test:`, `docs:`.

## 7. Model data inti
| Tabel | Kolom penting |
|---|---|
| users | name, email, password, role, is_active, two_factor_secret |
| posts | type, title, slug, excerpt, body, status, author_id, editor_id, published_at, deleted_at |
| categories, tags | name, slug |
| pages | title, slug, body, status |
| organization_periods | name, starts_on, ends_on, is_current |
| organization_units | name, parent_id, sort_order |
| positions | name, level |
| people | name, photo_media_id, bio, consent_at |
| organization_memberships | period_id, unit_id, position_id, person_id, sort_order |
| programs | title, slug, status, starts_on, ends_on, summary, body |
| infographics | title, slug, media_id, alt_text, data_period, source_name, source_url, methodology_note, status |
| publications | title, slug, type, year, file_media_id, license, status |
| media_assets | disk, path, original_name, mime, size, alt_text, credit, consent_status |
| partners | name, logo_media_id, approved_at |
| contact_messages | name, email, topic, message, consent_at, handled_at |
| revisions, audit_logs, redirects, settings | |

## 8. Alur editorial
`draft -> in_review -> revision | approved -> scheduled | published -> archived`
- Penulis tidak bisa menyetujui atau menerbitkan.
- Transisi hanya lewat `PublishingService`, dicek Policy, dan dicatat di audit log.
- Publik hanya melihat `published` dengan `published_at <= now()`. Buat scope `visible()`
  dan pakai di semua query publik, termasuk pencarian, sitemap, dan RSS.

## 9. Fase dan prompt
Salin satu prompt per sesi. Lanjut hanya jika kriteria selesai terpenuhi.

**Fase 1, fondasi**
> Baca AGENTS.md, SECURITY.md, DESIGN.md, docs/PRD.md. Setup Laravel 13 + PostgreSQL +
> Tailwind. Buat auth (login, logout, reset; tanpa registrasi publik), enum role, Policy
> dasar, layout publik dan admin, security headers, audit log. Tulis rencana dulu.

Selesai jika: tamu tidak bisa masuk `/admin`, login dibatasi, test lulus.

**Fase 2, media**
> Bangun media library sesuai SECURITY.md bagian Upload. Wajib alt text, kredit, status izin.

Selesai jika: file berbahaya dan file kebesaran ditolak, ada test-nya.

**Fase 3, konten**
> Bangun posts, kategori, tag, pages, revisi, dan alur editorial.

Selesai jika: draft tidak bisa diakses publik, penulis tidak bisa publish.

**Fase 4, organisasi**
> Bangun periode, unit, jabatan, orang, keanggotaan. Halaman publik punya tampilan bagan
> dan daftar yang aksesibel.

Selesai jika: ganti periode tidak menghapus arsip, foto tanpa consent tidak tampil.

**Fase 5, program, infografis, publikasi, dokumentasi, mitra**
> Satu modul per sesi. Infografis tidak bisa terbit tanpa sumber, periode data, alt text.

**Fase 6, publik**
> Beranda, pencarian, kontak, SEO, sitemap, halaman 404/500. Ikuti DESIGN.md. Bagian
> beranda tanpa data disembunyikan.

**Fase 7, QA dan rilis**
> Audit seluruh checklist SECURITY.md. Untuk tiap butir tulis: lulus, gagal, atau belum
> diuji, beserta buktinya. Perbaiki yang gagal.

## 10. Format laporan tiap tugas
1. Yang dikerjakan
2. File berubah
3. Perintah test dan hasilnya
4. Yang belum selesai atau perlu keputusan
