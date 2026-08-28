<?php

namespace App\Enums;

enum PriorityEnum: int
{
    case LOW = 0;
    case MEDIUM = 1;
    case HIGH = 2;
    case URGENT = 3;

    public function label(): string
    {
        return match($this) {
            self::LOW => 'Baixa',
            self::MEDIUM => 'Média',
            self::HIGH => 'Alta',
            self::URGENT => 'Urgente',
        };
    }
}
