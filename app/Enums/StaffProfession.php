<?php

namespace App\Enums;

enum StaffProfession: string
{
    case Owner = 'owner';
    case Administrator = 'administrator';
    case Midwife = 'midwife';
    case Pediatrician = 'pediatrician';

    public function label(): string
    {
        return match ($this) {
            self::Owner => 'Pemilik Praktik',
            self::Administrator => 'Administrator',
            self::Midwife => 'Bidan',
            self::Pediatrician => 'Dokter Anak',
        };
    }
}
