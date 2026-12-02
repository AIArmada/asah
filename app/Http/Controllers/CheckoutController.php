<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use AIArmada\Checkout\Models\CheckoutSession;
use AIArmada\Events\Features\Registrations\Models\EventRegistration;
use AIArmada\Orders\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function confirmation(string $order): View
    {
        return $this->renderConfirmation($order);
    }

    public function confirmationFromSession(Request $request, string $order): View
    {
        $checkoutSessionId = $request->session()->get('checkout_confirmation_session_id');

        abort_unless(
            is_string($checkoutSessionId)
                && CheckoutSession::query()
                    ->whereKey($checkoutSessionId)
                    ->where('order_id', $order)
                    ->exists(),
            404,
        );

        $request->session()->forget('checkout_confirmation_session_id');

        return $this->renderConfirmation($order);
    }

    private function renderConfirmation(string $order): View
    {
        $record = Order::query()->whereKey($order)->firstOrFail(['id']);

        $registrations = EventRegistration::query()
            ->select(['id', 'event_occurrence_id', 'registration_no', 'status'])
            ->where('external_order_id', $record->getKey())
            ->where('external_order_type', Order::class)
            ->with([
                'occurrence:id,event_id,starts_at,ends_at,metadata',
                'occurrence.event:id,title',
                'participants:id,event_registration_id,name',
            ])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        abort_unless($registrations->isNotEmpty(), 404);

        return view('checkout.confirmation', [
            'registrations' => $registrations,
        ])->with('title', 'Registration Confirmed | AI Training | Asah');
    }
}
