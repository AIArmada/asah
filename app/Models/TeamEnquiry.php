<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\TeamEnquiryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'email',
    'organisation',
    'team_size',
    'work_challenge',
    'preferred_format',
    'timing',
    'consented_at',
    'source_page',
    'status',
])]
class TeamEnquiry extends Model
{
    /** @use HasFactory<TeamEnquiryFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'consented_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }
}
