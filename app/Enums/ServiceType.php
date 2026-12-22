<?php

namespace App\Enums;

enum ServiceType: string
{
    case ANC = 'anc';
    case KB = 'kb';
    case IMUNISASI = 'imunisasi';
    case PERIKSA_ANAK = 'periksa_anak';
    case UMUM = 'umum';

    public function label(): string
    {
        return match ($this) {
            self::ANC => 'Antenatal Care (ANC)',
            self::KB => 'Keluarga Berencana (KB)',
            self::IMUNISASI => 'Imunisasi',
            self::PERIKSA_ANAK => 'Pemeriksaan Anak',
            self::UMUM => 'Umum',
        };
    }

    /**
     * Get all service types as list of [value => label].
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])->all();
    }
}
