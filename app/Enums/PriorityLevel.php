<?php

namespace App\Enums;

enum PriorityLevel: string
{
    case Tinggi = 'Tinggi';
    case Sedang = 'Sedang';
    case Rendah = 'Rendah';

    public function badgeClass(): string
    {
        return match ($this) {
            self::Tinggi => 'badge-danger',
            self::Sedang => 'badge-warning',
            self::Rendah => 'badge-neutral',
        };
    }
}
