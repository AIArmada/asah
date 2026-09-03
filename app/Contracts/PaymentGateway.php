<?php

namespace App\Contracts;

use App\Models\Enrollment;

interface PaymentGateway
{
    /** @return array{status: string, reference: string} */
    public function pay(Enrollment $enrollment): array;
}
