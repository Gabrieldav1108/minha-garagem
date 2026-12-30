<?php

namespace App\Enums;

enum ItemCategory: string
{
    case Audio = 'audio';
    case Wheels = 'wheels';
    case Interior = 'interior';
    case Exterior = 'exterior';
    case Lighting = 'lighting';
    case Performance = 'performance';
    case Maintenance = 'maintenance';
    case Safety = 'safety';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Audio => 'Som e multimídia',
            self::Wheels => 'Rodas e pneus',
            self::Interior => 'Interior',
            self::Exterior => 'Exterior',
            self::Lighting => 'Iluminação',
            self::Performance => 'Desempenho',
            self::Maintenance => 'Manutenção',
            self::Safety => 'Segurança',
            self::Other => 'Outros',
        };
    }
}
