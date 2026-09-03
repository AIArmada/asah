<?php

namespace App;

enum SessionMode: string
{
    case Online = 'online';
    case Offline = 'offline';

    public function label(): string
    {
        return match ($this) {
            self::Online => 'Online',
            self::Offline => 'Bersemuka',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Online => 'Belajar dari mana-mana sahaja',
            self::Offline => 'Sesi fizikal dengan fasilitator',
        };
    }
}
