<?php

namespace App\Enums;

enum UserRole: string
{
    case StafPengadaan = 'staf_pengadaan';

    public function label(): string
    {
        return match ($this) {
            self::StafPengadaan => 'Staf Pengadaan Divisi',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::StafPengadaan => 'Mengelola data sparepart, kriteria, perhitungan MOORA, dan ekspor hasil divisi',
        };
    }

    public function canManageProcurement(): bool
    {
        return $this === self::StafPengadaan;
    }
}
