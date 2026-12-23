<?php

namespace App\Support;

use App\Enums\ProgramStatus;
use App\Models\Program;
use Illuminate\Support\Collection;

class DefaultProgramContent
{
    /**
     * @return Collection<int, Program>
     */
    public static function programs(): Collection
    {
        return collect([
            self::makeProgram(
                'Konservasi Laut',
                'konservasi-laut',
                1,
                'Melakukan pemantauan, pemulihan habitat laut seperti terumbu karang dan mangrove, penelitian keanekaragaman hayati, serta kampanye kesadaran masyarakat untuk menjaga kelestarian ekosistem perairan Maluku Utara.'
            ),
            self::makeProgram(
                'Pengelolaan Perikanan',
                'pengelolaan-perikanan',
                2,
                'Menyusun data potensi sumber daya perikanan, memetakan wilayah penangkapan yang ramah lingkungan, serta merancang praktik perikanan yang berkelanjutan guna mencegah penangkapan berlebihan dan penggunaan alat tangkap yang merusak.'
            ),
            self::makeProgram(
                'Penerapan Regulasi Berbasis Kearifan Lokal',
                'regulasi-berbasis-kearifan-lokal',
                3,
                'Melakukan advokasi, sosialisasi, dan sinkronisasi peraturan pengelolaan laut dengan nilai-nilai kearifan lokal masyarakat pesisir, sehingga aturan dapat dilaksanakan secara lebih sesuai dan diterima oleh masyarakat.'
            ),
            self::makeProgram(
                'Pemberdayaan Masyarakat Nelayan',
                'pemberdayaan-masyarakat-nelayan',
                4,
                'Memberikan pelatihan, edukasi, pendampingan hukum, serta membangun wadah pengaduan nelayan guna meningkatkan kapasitas, kesejahteraan, dan partisipasi nelayan dalam pengelolaan sumber daya laut.'
            ),
        ]);
    }

    private static function makeProgram(string $title, string $slug, int $sortOrder, string $description): Program
    {
        $program = new Program([
            'title' => $title,
            'slug' => $slug,
            'status' => ProgramStatus::Planned,
            'location' => 'Maluku Utara',
            'summary' => $description,
            'body' => '<p>'.$description.'</p>',
            'is_published' => true,
        ]);

        $program->setAttribute('is_default', true);
        $program->setAttribute('default_order', $sortOrder);
        $program->setRelation('featuredMedia', null);

        return $program;
    }
}
