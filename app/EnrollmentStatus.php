<?php

namespace App;

enum EnrollmentStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu bayaran',
            self::Paid => 'Disahkan',
            self::Cancelled => 'Dibatalkan',
        };
    }
}
