<?php

namespace App\Enums;

enum PostType: string
{
    case News = 'news';
    case PressRelease = 'press_release';
    case Article = 'article';
    case Opinion = 'opinion';
    case FieldNote = 'field_note';
    case Interview = 'interview';
    case Announcement = 'announcement';

    public function label(): string
    {
        return match ($this) {
            self::News => 'Berita Kegiatan',
            self::PressRelease => 'Siaran Pers',
            self::Article => 'Artikel Edukasi',
            self::Opinion => 'Opini',
            self::FieldNote => 'Catatan Lapangan',
            self::Interview => 'Wawancara',
            self::Announcement => 'Pengumuman',
        };
    }
}
