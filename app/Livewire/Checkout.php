<?php

declare(strict_types=1);

namespace App\Livewire;

use AIArmada\Cart\Runtime\CartManagerInterface;
use AIArmada\Checkout\Facades\Checkout as CheckoutFacade;
use AIArmada\Checkout\Persistence\CheckoutSessionStore;
use AIArmada\Events\Features\Commerce\Actions\AddEventTicketTypeToCartAction;
use AIArmada\Events\Exceptions\EventCapacityExceededException;
use AIArmada\Events\Features\Catalog\Models\Event;
use AIArmada\Events\Features\Catalog\Models\EventOccurrence;
use AIArmada\Inventory\Exceptions\InsufficientInventoryException;
use AIArmada\Ticketing\Features\TicketTypes\Models\TicketType;
use App\Support\EventPresenter;
use App\Support\OccurrenceBooking;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Throwable;

class Checkout extends Component
{
    private const CAPACITY_ERROR = 'This session no longer has enough availability. Please choose a different number of participants.';

    private const PAYMENT_ERROR = 'Payment could not be started. Please try again.';

    private const SUBMISSION_MAX_ATTEMPTS = 10;

    private const SUBMISSION_DECAY_SECONDS = 60;

    #[Locked]
    public string $occurrenceId = '';

    public int $pax = 1;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $company = '';

    public string $notes = '';

    public function mount(string $occurrence): void
    {
        $this->occurrenceId = $occurrence;

        $session = $this->session;

        abort_unless($session instanceof EventOccurrence
            && OccurrenceBooking::acceptsBookings($session)
            && $this->maximumParticipants >= $this->minimumParticipants, 404);

        $this->pax = $this->minimumParticipants;
    }

    #[Computed]
    public function session(): ?EventOccurrence
    {
        return EventOccurrence::query()
            ->whereKey($this->occurrenceId)
            ->where('visibility', 'public')
            ->whereHas('event', fn ($query) => $query->published()->public())
            ->with(['event:id,slug,title,metadata', 'ticketTypes' => OccurrenceBooking::constrainSelectedTicket(...)])
            ->first();
    }

    #[Computed]
    public function course(): ?EventPresenter
    {
        $session = $this->session;

        return $session?->event instanceof Event
            ? new EventPresenter($session->event)
            : null;
    }

    #[Computed]
    public function total(): float
    {
        $session = $this->session;

        $cents = $session instanceof EventOccurrence ? OccurrenceBooking::priceCents($session) : null;

        return $cents === null ? 0.0 : ($cents / 100) * $this->pax;
    }

    #[Computed]
    public function remainingSlots(): int
    {
        $session = $this->session;

        return $session instanceof EventOccurrence
            ? OccurrenceBooking::availableSlots(OccurrenceBooking::ticketType($session), OccurrenceBooking::remainingSlots($session))
            : 0;
    }

    #[Computed]
    public function minimumParticipants(): int
    {
        $session = $this->session;
        $ticket = $session instanceof EventOccurrence ? OccurrenceBooking::ticketType($session) : null;

        return OccurrenceBooking::minimumParticipants($ticket);
    }

    #[Computed]
    public function maximumParticipants(): int
    {
        $session = $this->session;
        $ticket = $session instanceof EventOccurrence ? OccurrenceBooking::ticketType($session) : null;

        return OccurrenceBooking::maximumParticipants($ticket, $this->remainingSlots);
    }

    #[Computed]
    public function capacity(): int
    {
        $session = $this->session;

        return $session instanceof EventOccurrence && is_int($session->capacity) ? $session->capacity : 1;
    }

    public function submit(): void
    {
        $session = $this->session;

        abort_unless($session instanceof EventOccurrence, 404);

        $this->ensureSubmissionRateLimit();

        $data = $this->validate([
            'pax' => ['required', 'integer', 'min:'.$this->minimumParticipants, 'max:'.$this->maximumParticipants],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'company' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $ticketType = OccurrenceBooking::ticketType($session);

        if ($ticketType === null || ! OccurrenceBooking::isBookable($session, (int) $data['pax'])) {
            throw ValidationException::withMessages([
                'pax' => self::CAPACITY_ERROR,
            ]);
        }

        $participants = $this->buildParticipants($data, (int) $data['pax']);

        $lock = Cache::lock($this->checkoutLockKey(), 60);

        if (! $lock->get()) {
            throw ValidationException::withMessages([
                'payment' => 'A checkout attempt is already in progress. Please wait a moment and try again.',
            ]);
        }

        try {
            $this->processCheckout($ticketType, $data, $participants);
        } finally {
            $lock->release();
        }
    }

    /**
     * @param  array{name: string, email: string, phone: string, company?: ?string, notes?: ?string}  $data
     * @param  array<int, array{name: string, email: string, phone: string, company: ?string, notes: ?string}>  $participants
     */
    private function processCheckout(TicketType $ticketType, array $data, array $participants): void
    {
        $cartManager = app(CartManagerInterface::class);
        $cart = $cartManager->getCartInstance(
            $cartManager->instance(),
            'checkout-'.Str::uuid()->toString(),
        );

        try {
            app(AddEventTicketTypeToCartAction::class)->handle(
                $cart,
                $ticketType,
                (int) $data['pax'],
                $participants,
            );
        } catch (\InvalidArgumentException $e) {
            throw ValidationException::withMessages(['pax' => $e->getMessage()]);
        }

        $cartId = $cart->getId();

        if (! is_string($cartId) || $cartId === '') {
            $this->addError('payment', 'Could not start checkout. Please try again.');

            return;
        }

        try {
            [$firstName, $lastName] = $this->splitName($data['name']);

            $checkoutSession = CheckoutFacade::startCheckout($cartId);
            CheckoutSessionStore::persist($checkoutSession, [
                'billing_data' => [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'company' => $data['company'] ?? null,
                ],
            ]);

            $result = CheckoutFacade::processCheckout($checkoutSession);
        } catch (InsufficientInventoryException|EventCapacityExceededException $exception) {
            report($exception);

            throw ValidationException::withMessages(['pax' => self::CAPACITY_ERROR]);
        } catch (Throwable $exception) {
            report($exception);
            $this->addError('payment', self::PAYMENT_ERROR);

            return;
        }

        if ($result->success && is_string($result->orderId) && $result->orderId !== '') {
            $this->redirect(URL::temporarySignedRoute(
                'checkout.confirmation',
                now()->addMinutes((int) config('asah.checkout.confirmation_link_ttl', 1440)),
                ['order' => $result->orderId],
            ), navigate: true);

            return;
        }

        if ($result->requiresRedirect() && is_string($result->redirectUrl) && $result->redirectUrl !== '') {
            session()->put('checkout_confirmation_session_id', $checkoutSession->getKey());
            $this->redirect($result->redirectUrl, navigate: false);

            return;
        }

        $this->addError('payment', self::PAYMENT_ERROR);
    }

    private function checkoutLockKey(): string
    {
        return 'checkout-submit:'.hash('sha256', request()->ip().'|'.$this->occurrenceId);
    }

    /**
     * Protect the Livewire submission endpoint in addition to the page route limiter.
     */
    private function ensureSubmissionRateLimit(): void
    {
        $key = 'checkout-submit|'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, self::SUBMISSION_MAX_ATTEMPTS)) {
            throw ValidationException::withMessages([
                'payment' => 'Too many checkout attempts. Please try again shortly.',
            ]);
        }

        RateLimiter::hit($key, self::SUBMISSION_DECAY_SECONDS);
    }

    /**
     * @param  array{name: string, email: string, phone: string, company?: ?string, notes?: ?string}  $data
     * @return array<int, array{name: string, email: string, phone: string, company: ?string, notes: ?string}>
     */
    private function buildParticipants(array $data, int $pax): array
    {
        $participants = [];

        for ($i = 0; $i < $pax; $i++) {
            $participants[] = [
                'name' => $i === 0 ? $data['name'] : 'Attendee '.($i + 1),
                'email' => $data['email'],
                'phone' => $data['phone'],
                'company' => $data['company'] ?? null,
                'notes' => $i === 0 ? ($data['notes'] ?? null) : null,
            ];
        }

        return $participants;
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function splitName(string $name): array
    {
        $segments = preg_split('/\s+/', trim($name), 2) ?: [];

        return [$segments[0] ?? $name, $segments[1] ?? ''];
    }

    public function render(): View
    {
        $session = $this->session;
        $course = $this->course;

        abort_unless($session instanceof EventOccurrence, 404);

        $courseTitle = $course instanceof EventPresenter ? $course->title() : $session->event->title;

        return view('livewire.checkout', [
            'session' => $session,
            'course' => $course,
        ])->layout('layouts.app', [
            'title' => 'Register '.$courseTitle.' | Asah',
            'metaDescription' => 'Complete your registration for '.$courseTitle.' with Asah.',
        ]);
    }
}
