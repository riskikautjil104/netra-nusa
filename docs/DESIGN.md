# DESIGN.md: Arah Visual dan Anti AI Slop

## 1. Karakter
Majalah lapangan milik lembaga: editorial, tenang, dokumenter. Yang jadi pusat perhatian
adalah **foto kegiatan asli dengan caption lengkap** (lokasi, tanggal, kredit). Sisanya diam.

## 2. Warna
| Token | Hex | Pakai untuk |
|---|---|---|
| navy | #102A43 | judul, header, footer |
| teal | #087E8B | tautan dan tombol, hanya di latar terang (off-white/putih) |
| sea | #3A8D83 | garis dan grafik, bukan teks kecil |
| sand | #E9E2D0 | blok latar tertentu, teksnya ink atau navy |
| paper | #F7F8F5 | latar utama |
| ink | #1D252C | teks |
| muted | #66737D | keterangan, jangan di atas sand |
| line | #DCE2E3 | pemisah |

Teal dan muted di atas sand tidak lolos kontras WCAG AA untuk teks kecil.

## 3. Tipografi
- Judul: Plus Jakarta Sans 700. Isi: Inter 400/600. Self-hosted.
- Skala: 14, 16, 18, 22, 28, 36, 48 px. Isi artikel 18 px desktop, 16 px mobile.
- Line-height isi 1.65, lebar baris maksimal 70ch.

## 4. Layout
Rata kiri. Container 1180 px, grid 12 kolom, spasi kelipatan 8.

```
[Logo]                         Tentang  Program  Berita  Publikasi  Kontak
--------------------------------------------------------------------------
[ Foto lapangan besar, 8 kolom        ]  Judul liputan utama
[                                     ]  Ringkasan 2 kalimat
[ caption: lokasi, tanggal, kredit    ]  Baca liputan
--------------------------------------------------------------------------
Berita terbaru (daftar bergaris, 7 kol)  |  Agenda / program berjalan (5 kol)
--------------------------------------------------------------------------
Infografis pilihan + sumber data
```
Di mobile semua jadi satu kolom. Radius maksimal 4 px. Tanpa bayangan dekoratif.

## 5. Dilarang (ciri AI slop)
- Gradient ungu-biru, glow, glassmorphism, blob dekoratif
- Hero di tengah dengan judul raksasa dan dua tombol
- Tiga kartu fitur seragam dengan ikon
- Semua elemen rounded besar dengan shadow yang sama
- Label kecil kapital di atas setiap judul
- Satu kata judul diberi warna beda
- Emoji sebagai ikon
- Animasi fade-up di setiap section
- Angka statistik besar tanpa sumber
- Foto/ilustrasi AI sebagai dokumentasi kegiatan
- Kalimat kosong: "Bersama mewujudkan masa depan berkelanjutan", "solusi inovatif",
  "berkomitmen penuh"

## 6. Cara menulis
Sebut apa, di mana, kapan, siapa. Kalimat aktif dan pendek.
- Tombol: "Kirim pesan", "Unduh laporan (PDF, 2 MB)", bukan "Submit" atau "Selengkapnya".
- Kosong: "Belum ada publikasi." (atau sembunyikan bagiannya di beranda)
- Error: jelaskan yang salah dan cara memperbaikinya.

## 7. Komponen
Buat sebagai Blade component: header, footer, article-list-item, figure (foto+caption),
data-figure (grafik+sumber), org-tree, org-list, form-field, button, pagination, breadcrumb.

## 8. Uji sebelum dianggap selesai
- [ ] Lebar 360, 768, 1280 px tanpa scroll horizontal
- [ ] Bisa dipakai dengan keyboard, fokus terlihat
- [ ] Kontras AA, gambar punya alt
- [ ] `prefers-reduced-motion` dihormati
- [ ] Kalau logo diganti lembaga lain, apakah desainnya masih terasa soal laut dan lapangan?
      Jika terasa generik, perbaiki foto, caption, dan konten, bukan menambah dekorasi.
