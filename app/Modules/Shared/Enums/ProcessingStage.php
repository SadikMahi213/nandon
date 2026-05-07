<?php

namespace App\Modules\Shared\Enums;

enum ProcessingStage: string
{
    case RECEIVED = 'received';
    case WEIGHING = 'weighing';
    case SLAUGHTERING = 'slaughtering';
    case PLUCKING = 'plucking';
    case EVISCERATION = 'evisceration';
    case CUTTING = 'cutting';
    case MARINATION = 'marination';
    case FREEZING = 'freezing';
    case PACKAGING = 'packaging';
    case STORAGE = 'storage';
    case COMPLETED = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::RECEIVED => 'Received',
            self::WEIGHING => 'Weighing',
            self::SLAUGHTERING => 'Slaughtering',
            self::PLUCKING => 'Plucking',
            self::EVISCERATION => 'Evisceration',
            self::CUTTING => 'Cutting',
            self::MARINATION => 'Marination',
            self::FREEZING => 'Freezing',
            self::PACKAGING => 'Packaging',
            self::STORAGE => 'Cold Storage',
            self::COMPLETED => 'Completed',
        };
    }

    public function stepNumber(): int
    {
        return match ($this) {
            self::RECEIVED => 1,
            self::WEIGHING => 2,
            self::SLAUGHTERING => 3,
            self::PLUCKING => 4,
            self::EVISCERATION => 5,
            self::CUTTING => 6,
            self::MARINATION => 7,
            self::FREEZING => 8,
            self::PACKAGING => 9,
            self::STORAGE => 10,
            self::COMPLETED => 11,
        };
    }
}
