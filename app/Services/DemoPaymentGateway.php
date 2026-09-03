<?php

namespace App\Services;

use App\Contracts\PaymentGateway;
use App\Models\Enrollment;
use Illuminate\Support\Str;

class DemoPaymentGateway implements PaymentGateway
{
    /** @return array{status: string, reference: string} */
    public function pay(Enrollment $enrollment): array
    {
        return [
            'status' => 'paid',
            'reference' => 'DEMO-'.Str::upper(Str::random(10)),
        ];
    }
}
