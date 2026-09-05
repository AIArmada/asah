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
            self::Offline => 'In person',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Online => 'Learn from anywhere',
            self::Offline => 'In-person session with a facilitator',
        };
    }
}
