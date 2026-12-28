<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Enums\MediaConsentStatus;
use App\Enums\PostType;
use App\Enums\ProgramStatus;
use App\Enums\UserRole;
use App\Models\AboutSection;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Infographic;
use App\Models\MediaAsset;
use App\Models\OrganizationMembership;
use App\Models\OrganizationPeriod;
use App\Models\OrganizationUnit;
use App\Models\Partner;
use App\Models\Person;
use App\Models\Position;
use App\Models\Post;
use App\Models\Program;
use App\Models\Publication;
use App\Models\Setting;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    /**
     * Seeder data simulasi untuk pratinjau lokal.
     * Jangan jalankan di lingkungan produksi (gunakan data resmi lembaga).
     */
    public function run(): void
    {
        $author = User::query()->first();
        if (! $author) {
            $author = new User([
                'name' => 'Editor Simulasi',
                'email' => 'editor.simulasi@netranusa.local',
                'password' => Hash::make(Str::random(32)),
            ]);
            $author->role = UserRole::Editor;
            $author->is_active = false;
            $author->email_verified_at = now();
            $author->save();
        }

        Setting::setValue('site_name', 'NETRA NUSA');
        Setting::setValue('site_long_name', 'Network Ekologi Lautra Nusa');
        Setting::setValue('timezone', 'Asia/Jayapura');
        Setting::setValue('contact_email', 'sekretariat@netranusa.example');

        $mascotWalk = $this->seedImageFromPublic(
            public_path('maskot/Hiu Berjalan Bertotol di Pasir.png'),
            'hiu-berjalan-pasir.png',
            'Ilustrasi maskot hiu berjalan bertotol di dasar pasir laut dangkal',
            'Ilustrasi Maskot NETRA NUSA',
            $author
        );

        $mascotPoses = $this->seedImageFromPublic(
            public_path('maskot/Lembar Pose Hiu Bintik Ceria.png'),
            'pose-hiu-bintik.png',
            'Lembar pose maskot hiu bintik menjaga karang dan membersihkan plastik',
            'Ilustrasi Maskot NETRA NUSA',
            $author
        );

        $samplePdf = $this->seedSamplePdf($author);

        $this->seedAboutSections();
        $this->seedOrganization($mascotWalk, $mascotPoses);
        $this->seedPosts($author, $mascotWalk, $mascotPoses);
        $this->seedPrograms($mascotWalk, $mascotPoses);
        $this->seedInfographics($author, $mascotPoses, $mascotWalk);
        $this->seedPublications($author, $samplePdf, $mascotWalk);
        $this->seedPartners($mascotWalk, $mascotPoses);
        $this->seedFaqs();
    }

    private function seedImageFromPublic(
        string $sourcePath,
        string $originalName,
        string $altText,
        string $credit,
        User $uploader
    ): MediaAsset {
        $existing = MediaAsset::query()->where('original_name', $originalName)->first();
        if ($existing && Storage::disk($existing->disk)->exists($existing->path)) {
            return $existing;
        }

        $bytes = is_file($sourcePath) ? file_get_contents($sourcePath) : false;
        if ($bytes === false) {
            // Fallback 1x1 PNG bila berkas publik tidak ditemukan
            $bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        }

        $info = @getimagesizefromstring($bytes);
        $uuid = (string) Str::uuid();
        $path = sprintf('media/%s/%s/%s.png', now()->format('Y'), now()->format('m'), $uuid);

        Storage::disk('local')->put($path, $bytes);

        $asset = new MediaAsset([
            'alt_text' => $altText,
            'caption' => $altText,
            'credit' => $credit,
            'source' => 'Aset Maskot Internal',
            'license' => 'Hak Cipta Lembaga',
            'consent_status' => MediaConsentStatus::Approved,
        ]);
        $asset->uuid = $uuid;
        $asset->disk = 'local';
        $asset->path = $path;
        $asset->original_name = $originalName;
        $asset->mime = 'image/png';
        $asset->size = strlen($bytes);
        $asset->width = $info ? (int) $info[0] : 800;
        $asset->height = $info ? (int) $info[1] : 400;
        $asset->is_published = true;
        $asset->uploaded_by = $uploader->getKey();
        $asset->save();

        return $asset;
    }

    private function seedSamplePdf(User $uploader): MediaAsset
    {
        $existing = MediaAsset::query()->where('original_name', 'laporan-simulasi-netra-nusa.pdf')->first();
        if ($existing && Storage::disk($existing->disk)->exists($existing->path)) {
            return $existing;
        }

        $pdfBytes = "%PDF-1.4\n1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] >>\nendobj\nxref\n0 4\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \ntrailer\n<< /Size 4 /Root 1 0 R >>\nstartxref\n190\n%%EOF";

        $uuid = (string) Str::uuid();
        $path = sprintf('media/%s/%s/%s.pdf', now()->format('Y'), now()->format('m'), $uuid);
        Storage::disk('local')->put($path, $pdfBytes);

        $asset = new MediaAsset([
            'alt_text' => 'Dokumen PDF simulasi laporan ekologi laut',
            'credit' => 'Tim Publikasi NETRA NUSA',
            'consent_status' => MediaConsentStatus::NotApplicable,
        ]);
        $asset->uuid = $uuid;
        $asset->disk = 'local';
        $asset->path = $path;
        $asset->original_name = 'laporan-simulasi-netra-nusa.pdf';
        $asset->mime = 'application/pdf';
        $asset->size = strlen($pdfBytes);
        $asset->is_published = true;
        $asset->uploaded_by = $uploader->getKey();
        $asset->save();

        return $asset;
    }

    private function seedAboutSections(): void
    {
        $sections = [
            [
                'title' => 'Profil Lembaga',
                'slug' => 'profil-lembaga',
                'sort_order' => 1,
                'body' => '<p><strong>NETRA NUSA</strong> (<em>Network Ekologi Lautra Nusa</em>) adalah contoh profil lembaga ekologi laut yang berfokus pada dokumentasi ekosistem pesisir, riset kolaboratif, dan keterbukaan informasi publik.</p><p>Konten ini merupakan data simulasi untuk pratinjau struktur halaman sebelum diisi dokumen resmi lembaga.</p>',
            ],
            [
                'title' => 'Sejarah',
                'slug' => 'sejarah',
                'sort_order' => 2,
                'body' => '<p>Inisiatif ini berangkat dari kebutuhan mencatat kondisi padang lamun, mangrove, dan terumbu karang secara terstruktur bersama komunitas pesisir dan peneliti lapangan.</p>',
            ],
            [
                'title' => 'Visi, Misi, dan Nilai',
                'slug' => 'visi-misi',
                'sort_order' => 3,
                'body' => '<h2>Visi</h2><p>Terwujudnya pengelolaan ekosistem laut dan pesisir yang berbasis bukti, transparan, dan berpihak pada keberlanjutan masyarakat pesisir.</p><h2>Misi</h2><ul><li>Mendokumentasikan kondisi ekologi laut secara terbuka dan terverifikasi.</li><li>Mendukung kapasitas komunitas pesisir dalam pemantauan habitat dangkal.</li><li>Menyajikan publikasi dan data yang dapat diakses publik.</li></ul>',
            ],
        ];

        foreach ($sections as $item) {
            AboutSection::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'body' => $item['body'],
                    'sort_order' => $item['sort_order'],
                    'is_published' => true,
                ]
            );
        }
    }

    private function seedOrganization(MediaAsset $mascotWalk, MediaAsset $mascotPoses): void
    {
        $currentPeriod = OrganizationPeriod::query()->updateOrCreate(
            ['slug' => 'periode-2026-2029'],
            [
                'name' => 'Periode 2026–2029 (Simulasi)',
                'starts_on' => '2026-01-01',
                'ends_on' => '2029-12-31',
                'is_current' => true,
                'is_published' => true,
            ]
        );

        $unitRiset = OrganizationUnit::query()->firstOrCreate(
            ['name' => 'Divisi Riset & Pemantauan'],
            ['sort_order' => 1, 'description' => 'Pengumpulan data lapangan ekosistem pesisir dan terumbu karang.']
        );
        $unitEdukasi = OrganizationUnit::query()->firstOrCreate(
            ['name' => 'Divisi Edukasi & Publikasi'],
            ['sort_order' => 2, 'description' => 'Penyusunan materi edukasi, infografis, dan keterbukaan informasi.']
        );
        $unitKemitraan = OrganizationUnit::query()->firstOrCreate(
            ['name' => 'Divisi Komunitas & Kemitraan'],
            ['sort_order' => 3, 'description' => 'Kolaborasi bersama komunitas pesisir dan lembaga mitra.']
        );

        $posKetua = Position::query()->firstOrCreate(
            ['name' => 'Direktur Eksekutif'],
            ['level' => 1, 'responsibility' => 'Koordinasi umum tata kelola dan mandat lembaga.']
        );
        $posSekretaris = Position::query()->firstOrCreate(
            ['name' => 'Sekretaris Lembaga'],
            ['level' => 1, 'responsibility' => 'Pengelolaan administrasi, arsip, dan tata kelola dokumen resmi.']
        );
        $posKoord = Position::query()->firstOrCreate(
            ['name' => 'Koordinator Divisi'],
            ['level' => 2, 'responsibility' => 'Pengelolaan program dan pelaporan berkala divisi.']
        );
        $posPeneliti = Position::query()->firstOrCreate(
            ['name' => 'Peneliti Lapangan'],
            ['level' => 3, 'responsibility' => 'Pelaksanaan survei padang lamun, karang, dan biota intertidal.']
        );
        $posStaf = Position::query()->firstOrCreate(
            ['name' => 'Staf Program'],
            ['level' => 3, 'responsibility' => 'Pendampingan kegiatan komunitas dan dokumentasi lapangan.']
        );

        $peopleData = [
            ['name' => 'Pengurus Simulasi 1', 'unit' => null, 'pos' => $posKetua, 'photo' => $mascotWalk, 'bio' => 'Mengoordinasikan arah strategis lembaga dan tata kelola program ekologi laut.', 'order' => 1],
            ['name' => 'Pengurus Simulasi 2', 'unit' => null, 'pos' => $posSekretaris, 'photo' => $mascotPoses, 'bio' => 'Mengelola tata naskah kelembagaan, arsip periode, dan keterbukaan informasi.', 'order' => 2],
            ['name' => 'Pengurus Simulasi 3', 'unit' => $unitRiset, 'pos' => $posKoord, 'photo' => $mascotWalk, 'bio' => 'Memimpin protokol survei terumbu karang dan pemantauan padang lamun.', 'order' => 3],
            ['name' => 'Pengurus Simulasi 4', 'unit' => $unitEdukasi, 'pos' => $posKoord, 'photo' => $mascotPoses, 'bio' => 'Menyusun publikasi kajian, infografis berbasis data, dan materi literasi laut.', 'order' => 4],
            ['name' => 'Pengurus Simulasi 5', 'unit' => $unitKemitraan, 'pos' => $posKoord, 'photo' => $mascotWalk, 'bio' => 'Membangun jejaring kerja sama dengan komunitas pesisir dan lembaga riset.', 'order' => 5],
            ['name' => 'Pengurus Simulasi 6', 'unit' => $unitRiset, 'pos' => $posPeneliti, 'photo' => $mascotPoses, 'bio' => 'Fokus pada pendataan biota zona intertidal dan habitat hiu berjalan.', 'order' => 6],
            ['name' => 'Pengurus Simulasi 7', 'unit' => $unitEdukasi, 'pos' => $posStaf, 'photo' => $mascotWalk, 'bio' => 'Mendokumentasikan foto kegiatan lapangan dan mengelola arsip media.', 'order' => 7],
            ['name' => 'Pengurus Simulasi 8', 'unit' => $unitKemitraan, 'pos' => $posStaf, 'photo' => $mascotPoses, 'bio' => 'Mendampingi kegiatan edukasi pesisir bebas sampah plastik bersama warga.', 'order' => 8],
        ];

        foreach ($peopleData as $entry) {
            $person = Person::query()->firstOrCreate(
                ['name' => $entry['name']],
                [
                    'photo_media_id' => $entry['photo']->id,
                    'bio' => $entry['bio'],
                    'consent_at' => now(),
                    'is_active' => true,
                ]
            );

            OrganizationMembership::query()->firstOrCreate([
                'period_id' => $currentPeriod->id,
                'unit_id' => $entry['unit']?->id,
                'position_id' => $entry['pos']->id,
                'person_id' => $person->id,
            ], [
                'sort_order' => $entry['order'],
            ]);
        }
    }

    private function seedPosts(User $author, MediaAsset $mascotWalk, MediaAsset $mascotPoses): void
    {
        $catLapangan = Category::query()->firstOrCreate(['slug' => 'catatan-lapangan'], ['name' => 'Catatan Lapangan']);
        $catEdukasi = Category::query()->firstOrCreate(['slug' => 'edukasi-pesisir'], ['name' => 'Edukasi Pesisir']);
        $catKajian = Category::query()->firstOrCreate(['slug' => 'isu-ekologi'], ['name' => 'Isu Ekologi']);

        $tagLamun = Tag::query()->firstOrCreate(['slug' => 'lamun'], ['name' => 'Lamun']);
        $tagKarang = Tag::query()->firstOrCreate(['slug' => 'terumbu-karang'], ['name' => 'Terumbu Karang']);
        $tagSampah = Tag::query()->firstOrCreate(['slug' => 'sampah-laut'], ['name' => 'Sampah Laut']);

        $posts = [
            [
                'slug' => 'simulasi-pemantauan-padang-lamun-pesisir',
                'type' => PostType::FieldNote,
                'title' => 'Simulasi Catatan Lapangan: Pemantauan Padang Lamun Pesisir',
                'excerpt' => 'Ringkasan simulasi kegiatan pengamatan tutupan lamun di perairan dangkal bersama relawan lokal.',
                'body' => '<p>Ini adalah artikel simulasi untuk menampilkan tata letak berita lapangan di <strong>NETRA NUSA</strong>.</p><h2>Metode Pengamatan</h2><p>Pengamatan dilakukan menggunakan metode transek garis pada zona pasang surut untuk mencatat kerapatan lamun dan keberadaan biota asosiasi.</p><blockquote>Data resmi lembaga akan menggantikan seluruh artikel simulasi sebelum rilis publik.</blockquote>',
                'category_id' => $catLapangan->id,
                'media_id' => $mascotWalk->id,
                'tags' => [$tagLamun->id],
                'days_ago' => 1,
            ],
            [
                'slug' => 'simulasi-mengenal-hiu-berjalan-paparan-karang',
                'type' => PostType::Article,
                'title' => 'Mengenal Hiu Berjalan di Paparan Karang Dangkal',
                'excerpt' => 'Hiu berjalan (Hemiscyllium) memanfaatkan sirip dadanya untuk bergerak di antara celah karang saat air surut.',
                'body' => '<p>Hiu berjalan merupakan satwa endemik yang bergantung pada kondisi terumbu karang dangkal dan padang lamun yang sehat.</p><ul><li>Aktif mencari makan pada malam hari di zona intertidal.</li><li>Rentan terhadap kerusakan habitat karang dan pencemaran plastik.</li></ul>',
                'category_id' => $catEdukasi->id,
                'media_id' => $mascotPoses->id,
                'tags' => [$tagKarang->id],
                'days_ago' => 3,
            ],
            [
                'slug' => 'simulasi-audit-sampah-plastik-pesisir',
                'type' => PostType::News,
                'title' => 'Simulasi Audit Sampah Plastik Pesisir Bersama Komunitas',
                'excerpt' => 'Kegiatan pemilahan dan pencatatan jenis sampah plastik kemasan di sepanjang garis pantai.',
                'body' => '<p>Pencatatan jenis sampah membantu mengidentifikasi sumber pencemaran dominan di wilayah pesisir sehingga intervensi pengelolaan dapat lebih tepat sasaran.</p>',
                'category_id' => $catKajian->id,
                'media_id' => $mascotPoses->id,
                'tags' => [$tagSampah->id],
                'days_ago' => 5,
            ],
        ];

        foreach ($posts as $item) {
            $post = Post::query()->where('slug', $item['slug'])->first();
            if (! $post) {
                $post = new Post([
                    'type' => $item['type'],
                    'title' => $item['title'],
                    'slug' => $item['slug'],
                    'excerpt' => $item['excerpt'],
                    'body' => $item['body'],
                    'category_id' => $item['category_id'],
                    'featured_media_id' => $item['media_id'],
                ]);
                $post->status = ContentStatus::Published;
                $post->author_id = $author->getKey();
                $post->editor_id = $author->getKey();
                $post->published_at = now()->subDays($item['days_ago']);
                $post->save();
                $post->tags()->sync($item['tags']);
            }
        }
    }

    private function seedPrograms(MediaAsset $mascotWalk, MediaAsset $mascotPoses): void
    {
        $programs = [
            [
                'slug' => 'simulasi-pemantauan-ekosistem-lamun',
                'title' => 'Pemantauan Ekosistem Lamun dan Karang Dangkal',
                'status' => ProgramStatus::Ongoing,
                'location' => 'Wilayah Pesisir (Simulasi)',
                'summary' => 'Program pemantauan berkala kondisi padang lamun dan habitat satwa pesisir bersama masyarakat.',
                'objectives' => 'Menghasilkan basis data kondisi ekosistem pesisir yang terbuka untuk publik dan peneliti.',
                'body' => '<p>Program simulasi ini menggambarkan format dokumentasi kegiatan, tujuan, dan keluaran program kerja lembaga.</p>',
                'media_id' => $mascotWalk->id,
            ],
            [
                'slug' => 'simulasi-edukasi-pesisir-bebas-plastik',
                'title' => 'Edukasi Pesisir Bebas Sampah Plastik',
                'status' => ProgramStatus::Planned,
                'location' => 'Wilayah Pesisir (Simulasi)',
                'summary' => 'Rangkaian lokakarya pengelolaan sampah berbasis komunitas pesisir dan sekolah.',
                'objectives' => 'Mengurangi kebocoran sampah plastik ke zona pasang surut dan terumbu karang.',
                'body' => '<p>Materi edukasi disusun dengan pendekatan partisipatif dan dokumentasi hasil pemilahan sampah.</p>',
                'media_id' => $mascotPoses->id,
            ],
            [
                'slug' => 'simulasi-kajian-baseline-biota-intertidal',
                'title' => 'Kajian Baseline Biota Zona Intertidal',
                'status' => ProgramStatus::Completed,
                'location' => 'Wilayah Pesisir (Simulasi)',
                'summary' => 'Pendataan awal keanekaragaman biota di zona pasang surut sebagai acuan pemantauan lanjutan.',
                'objectives' => 'Menyediakan data dasar ilmiah untuk perencanaan konservasi lokal.',
                'body' => '<p>Kajian baseline telah diselesaikan dan dirangkum dalam dokumen publikasi terbuka.</p>',
                'media_id' => $mascotWalk->id,
            ],
        ];

        foreach ($programs as $item) {
            Program::query()->firstOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'status' => $item['status'],
                    'location' => $item['location'],
                    'starts_on' => now()->subMonths(3)->toDateString(),
                    'summary' => $item['summary'],
                    'objectives' => $item['objectives'],
                    'body' => $item['body'],
                    'featured_media_id' => $item['media_id'],
                    'is_published' => true,
                ]
            );
        }
    }

    private function seedInfographics(User $author, MediaAsset $mascotPoses, MediaAsset $mascotWalk): void
    {
        $items = [
            [
                'slug' => 'simulasi-komposisi-sampah-pesisir-2025',
                'title' => 'Simulasi Komposisi Sampah Pesisir 2025',
                'category' => 'Sampah laut dan pencemaran',
                'summary' => 'Gambaran simulasi proporsi sampah plastik sekali pakai di wilayah pantauan.',
                'media_id' => $mascotPoses->id,
                'alt_text' => 'Infografis simulasi komposisi sampah pesisir periode 2025',
                'data_period' => 'Jan–Des 2025 (Simulasi)',
                'source_name' => 'Data Simulasi Pemantauan Pesisir',
                'methodology_note' => 'Data contoh untuk pratinjau tata letak infografis dan atribusi sumber.',
            ],
            [
                'slug' => 'simulasi-sebaran-habitat-hiu-berjalan',
                'title' => 'Simulasi Profil Habitat Hiu Berjalan',
                'category' => 'Keanekaragaman hayati',
                'summary' => 'Ringkasan visual karakteristik habitat paparan karang dangkal dan lamun.',
                'media_id' => $mascotWalk->id,
                'alt_text' => 'Infografis simulasi karakteristik habitat hiu berjalan di paparan karang dangkal',
                'data_period' => '2025 (Simulasi)',
                'source_name' => 'Data Simulasi Ekologi Laut',
                'methodology_note' => 'Catatan metodologi contoh untuk keperluan pratinjau.',
            ],
            [
                'slug' => 'simulasi-keterlibatan-komunitas-pesisir',
                'title' => 'Simulasi Aktivitas Pemantauan Komunitas',
                'category' => 'Edukasi masyarakat',
                'summary' => 'Ringkasan simulasi frekuensi kegiatan pemantauan dan edukasi warga pesisir.',
                'media_id' => $mascotPoses->id,
                'alt_text' => 'Infografis simulasi aktivitas pemantauan komunitas pesisir',
                'data_period' => '2025–2026 (Simulasi)',
                'source_name' => 'Data Simulasi Program Lembaga',
                'methodology_note' => 'Catatan metodologi contoh.',
            ],
        ];

        foreach ($items as $item) {
            if (! Infographic::query()->where('slug', $item['slug'])->exists()) {
                $infographic = new Infographic([
                    'title' => $item['title'],
                    'slug' => $item['slug'],
                    'category' => $item['category'],
                    'summary' => $item['summary'],
                    'media_id' => $item['media_id'],
                    'alt_text' => $item['alt_text'],
                    'data_period' => $item['data_period'],
                    'source_name' => $item['source_name'],
                    'methodology_note' => $item['methodology_note'],
                    'creator_credit' => 'Tim Data NETRA NUSA',
                ]);
                $infographic->status = ContentStatus::Published;
                $infographic->published_at = now()->subDay();
                $infographic->author_id = $author->getKey();
                $infographic->save();
            }
        }
    }

    private function seedPublications(User $author, MediaAsset $pdf, MediaAsset $cover): void
    {
        $items = [
            [
                'slug' => 'simulasi-laporan-tahunan-2025',
                'title' => 'Laporan Tahunan Simulasi NETRA NUSA 2025',
                'type' => 'Laporan tahunan',
                'year' => 2025,
                'summary' => 'Dokumen simulasi laporan tahunan kegiatan pemantauan ekologi laut dan tata kelola lembaga.',
            ],
            [
                'slug' => 'simulasi-panduan-pemantauan-lamun',
                'title' => 'Panduan Ringkas Pemantauan Padang Lamun (Simulasi)',
                'type' => 'Panduan',
                'year' => 2026,
                'summary' => 'Dokumen simulasi panduan lapangan untuk komunitas pesisir dan relawan pemantauan.',
            ],
            [
                'slug' => 'simulasi-policy-brief-sampah-pesisir',
                'title' => 'Policy Brief: Pengelolaan Sampah Plastik Pesisir (Simulasi)',
                'type' => 'Policy brief',
                'year' => 2026,
                'summary' => 'Dokumen simulasi ringkasan kebijakan berbasis pengamatan sampah laut dangkal.',
            ],
        ];

        foreach ($items as $item) {
            if (! Publication::query()->where('slug', $item['slug'])->exists()) {
                $pub = new Publication([
                    'title' => $item['title'],
                    'slug' => $item['slug'],
                    'type' => $item['type'],
                    'year' => $item['year'],
                    'authors' => 'Tim Riset NETRA NUSA (Simulasi)',
                    'summary' => $item['summary'],
                    'language' => 'Indonesia',
                    'file_media_id' => $pdf->id,
                    'cover_media_id' => $cover->id,
                    'license' => 'CC BY-NC 4.0',
                ]);
                $pub->status = ContentStatus::Published;
                $pub->published_at = now()->subDay();
                $pub->author_id = $author->getKey();
                $pub->save();
            }
        }
    }

    private function seedPartners(MediaAsset $mascotWalk, MediaAsset $mascotPoses): void
    {
        $partners = [
            [
                'slug' => 'mitra-simulasi-komunitas-pesisir',
                'name' => 'Forum Komunitas Pesisir (Simulasi)',
                'logo_media_id' => $mascotWalk->id,
                'description' => 'Contoh mitra kolaborasi pemantauan habitat pesisir berbasis masyarakat.',
                'sort_order' => 1,
            ],
            [
                'slug' => 'mitra-simulasi-pusat-studi-kelautan',
                'name' => 'Pusat Studi Ekologi Laut (Simulasi)',
                'logo_media_id' => $mascotPoses->id,
                'description' => 'Contoh mitra riset akademik dan verifikasi data lapangan.',
                'sort_order' => 2,
            ],
            [
                'slug' => 'mitra-simulasi-edukasi-maritim',
                'name' => 'Jaringan Edukasi Maritim (Simulasi)',
                'logo_media_id' => $mascotWalk->id,
                'description' => 'Contoh mitra penyusunan modul literasi ekologi laut.',
                'sort_order' => 3,
            ],
        ];

        foreach ($partners as $item) {
            Partner::query()->firstOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'logo_media_id' => $item['logo_media_id'],
                    'description' => $item['description'],
                    'approved_at' => now(),
                    'sort_order' => $item['sort_order'],
                ]
            );
        }
    }

    private function seedFaqs(): void
    {
        $faqs = [
            [
                'question' => 'Apa fokus kerja utama NETRA NUSA? (Simulasi)',
                'category' => 'Umum',
                'sort_order' => 1,
                'answer' => '<p>NETRA NUSA berfokus pada dokumentasi ekologi laut, pemantauan padang lamun dan terumbu karang, serta penyediaan publikasi kajian yang terbuka bagi publik.</p>',
            ],
            [
                'question' => 'Bagaimana cara mengakses atau mengunduh dokumen publikasi? (Simulasi)',
                'category' => 'Data & Publikasi',
                'sort_order' => 2,
                'answer' => '<p>Seluruh laporan tahunan, kajian, dan panduan yang telah disahkan dapat dibuka melalui menu <strong>Publikasi</strong> dan diunduh langsung dalam format PDF sesuai lisensi yang tercantum.</p>',
            ],
            [
                'question' => 'Apakah komunitas pesisir atau peneliti dapat mengajukan kerja sama? (Simulasi)',
                'category' => 'Kolaborasi',
                'sort_order' => 3,
                'answer' => '<p>Ya. Komunitas, akademisi, dan lembaga mitra dapat menghubungi kami melalui halaman <strong>Kontak</strong> dengan memilih topik <em>Kolaborasi &amp; Kemitraan</em>.</p>',
            ],
            [
                'question' => 'Mengapa lokasi presisi habitat tertentu tidak ditampilkan? (Simulasi)',
                'category' => 'Data & Publikasi',
                'sort_order' => 4,
                'answer' => '<p>Untuk melindungi spesies dan habitat pesisir yang rentan dari gangguan atau eksploitasi, informasi lokasi pada publikasi umum disajikan pada tingkat wilayah yang aman.</p>',
            ],
        ];

        foreach ($faqs as $item) {
            Faq::query()->firstOrCreate(
                ['question' => $item['question']],
                [
                    'answer' => $item['answer'],
                    'category' => $item['category'],
                    'sort_order' => $item['sort_order'],
                    'is_published' => true,
                ]
            );
        }
    }
}
