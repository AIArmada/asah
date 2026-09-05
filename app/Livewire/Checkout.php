<?php

namespace App\Livewire;

use App\Contracts\PaymentGateway;
use App\EnrollmentStatus;
use App\Models\CourseSession;
use App\Models\Enrollment;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Checkout extends Component
{
    public CourseSession $session;

    public int $pax = 1;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $company = '';

    public string $paymentMethod = 'fpx';

    public string $notes = '';

    public function mount(CourseSession $session): void
    {
        $this->session = $session->load('trainingCourse');

        abort_unless($this->session->trainingCourse?->is_published && $this->session->isAvailable(), 404);
    }

    public function getTotalProperty(): float
    {
        return (float) $this->session->trainingCourse->price_per_pax * $this->pax;
    }

    public function submit(): void
    {
        $data = $this->validate([
            'pax' => ['required', 'integer', 'min:1', 'max:'.$this->session->capacity],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'company' => ['nullable', 'string', 'max:120'],
            'paymentMethod' => ['required', 'in:fpx,card,bank_transfer'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $enrollment = DB::transaction(function () use ($data): Enrollment {
            $session = CourseSession::query()
                ->with('trainingCourse')
                ->lockForUpdate()
                ->findOrFail($this->session->id);

            if (! $session->isAvailable((int) $data['pax'])) {
                throw ValidationException::withMessages([
                    'pax' => 'This session no longer has enough availability. Please choose a different number of participants.',
                ]);
            }

            $unitPrice = (float) $session->trainingCourse->price_per_pax;
            $enrollment = Enrollment::create([
                'course_session_id' => $session->id,
                'reference' => 'ASAH-'.Str::upper(Str::random(8)),
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'company' => $data['company'] ?: null,
                'pax' => (int) $data['pax'],
                'unit_price' => $unitPrice,
                'total_amount' => $unitPrice * (int) $data['pax'],
                'notes' => $data['notes'] ?: null,
                'status' => EnrollmentStatus::Pending,
                'payment_status' => 'pending',
                'payment_method' => $data['paymentMethod'],
            ]);

            $payment = app(PaymentGateway::class)->pay($enrollment);

            if ($payment['status'] === 'paid') {
                $enrollment->update([
                    'status' => EnrollmentStatus::Paid,
                    'payment_status' => 'paid',
                    'payment_reference' => $payment['reference'],
                    'paid_at' => now(),
                ]);
            }

            return $enrollment->fresh('courseSession.trainingCourse');
        });

        $this->redirect(route('checkout.confirmation', $enrollment), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.checkout')
            ->layout('layouts.app', ['title' => 'Register '.$this->session->trainingCourse->title.' | Asah']);
    }
}
