<?php

namespace App\Support;

use App\Models\AboutSection;
use App\Models\Setting;
use Illuminate\Support\Collection;

class DefaultAboutContent
{
    /**
     * @return Collection<int, AboutSection>
     */
    public static function sections(): Collection
    {
        $siteName = e(Setting::getValue('site_name', 'NETRA NUSA') ?? 'NETRA NUSA');
        $siteLongName = e(Setting::getValue('site_long_name', 'Network Ekologi Lautra Nusa') ?? 'Network Ekologi Lautra Nusa');

        return collect([
            self::makeSection(
                'Profil Lembaga',
                'profil-lembaga',
                1,
                <<<HTML
                <p><strong>{$siteLongName}</strong> atau <strong>{$siteName}</strong> adalah lembaga ekologi laut yang bekerja di Maluku Utara.</p>
                <p>Lembaga ini berfokus pada konservasi laut, pengelolaan perikanan, penerapan regulasi berbasis kearifan lokal, dan pemberdayaan masyarakat nelayan.</p>
                <h2>Ruang Lingkup Kerja</h2>
                <ul>
                    <li>Konservasi dan pemulihan ekosistem laut serta pesisir.</li>
                    <li>Pengelolaan perikanan yang berkelanjutan dan berbasis masyarakat.</li>
                    <li>Advokasi serta penerapan regulasi pengelolaan laut berbasis kearifan lokal.</li>
                    <li>Edukasi, pelatihan, dan pemberdayaan masyarakat nelayan.</li>
                </ul>
                <h2>Informasi Kontak</h2>
                <p><strong>Alamat kantor:</strong> Jl. Soa Puncak, RT 14 RW 06, Kelurahan Soa, Kecamatan Ternate Utara, Kota Ternate, Maluku Utara.</p>
                <p><strong>Email:</strong> <a href="mailto:netranusa49@gmail.com">netranusa49@gmail.com</a><br><strong>Telepon:</strong> 085395249441</p>
                HTML
            ),
            self::makeSection(
                'Sejarah',
                'sejarah',
                2,
                <<<'HTML'
                <p>Lembaga Network Ekologi Lautra Nusa diinisiasi sejak tahun 2023 sebagai respons terhadap krisis lingkungan global, termasuk perubahan iklim, pencemaran, dan penurunan keanekaragaman hayati.</p>
                <p>Inisiatif tersebut lahir dari tekanan yang dihadapi ekosistem perairan Maluku Utara. Lembaga ini secara resmi disahkan pada 13 November 2024 di Ternate, Maluku Utara.</p>
                <p>Sejak awal, kerja lembaga diarahkan pada konservasi laut, pengelolaan perikanan, penerapan regulasi berbasis kearifan lokal, serta pemberdayaan masyarakat nelayan.</p>
                HTML
            ),
            self::makeSection(
                'Visi, Misi, dan Nilai',
                'visi-misi',
                3,
                <<<'HTML'
                <h2>Visi</h2>
                <p>Terwujudnya ekosistem perairan yang lestari dan pengelolaan perikanan berbasis masyarakat secara berkelanjutan.</p>
                <h2>Misi</h2>
                <ol>
                    <li>Melakukan konservasi, penelitian, dan pengelolaan sumber daya laut di Maluku Utara.</li>
                    <li>Mendorong pengelolaan perikanan berbasis masyarakat yang berkelanjutan.</li>
                    <li>Memberikan edukasi, pelatihan, dan pemberdayaan kepada masyarakat nelayan.</li>
                    <li>Membangun kemitraan sinergis dengan pemerintah, swasta, dan organisasi lain.</li>
                    <li>Meningkatkan kesadaran publik tentang konservasi laut dan dampak perubahan iklim.</li>
                </ol>
                <h2>Nilai Lembaga</h2>
                <ul>
                    <li><strong>Profesionalisme:</strong> berbasis data dan penelitian ilmiah.</li>
                    <li><strong>Kekeluargaan:</strong> mengedepankan musyawarah dan mufakat.</li>
                    <li><strong>Integritas:</strong> menjunjung akuntabilitas dan komitmen terhadap lingkungan serta kesejahteraan nelayan.</li>
                    <li><strong>Kolaboratif:</strong> membangun jejaring bersama berbagai pemangku kepentingan.</li>
                </ul>
                HTML
            ),
        ]);
    }

    private static function makeSection(string $title, string $slug, int $sortOrder, string $body): AboutSection
    {
        return new AboutSection([
            'title' => $title,
            'slug' => $slug,
            'body' => $body,
            'sort_order' => $sortOrder,
            'is_published' => true,
        ]);
    }
}
