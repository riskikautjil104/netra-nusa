<?php

namespace App\Enums;

enum ProgramStatus: string
{
    case Planned = 'planned';
    case Ongoing = 'ongoing';
    case Completed = 'completed';
    case Suspended = 'suspended';

    public function label(): string
    {
        return match ($this) {
            self::Planned => 'Direncanakan',
            self::Ongoing => 'Berjalan',
            self::Completed => 'Selesai',
            self::Suspended => 'Ditangguhkan',
        };
    }
}
