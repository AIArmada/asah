<div class="checkout-page">
    <section class="container-shell">
        <div class="checkout-step"><span class="is-active">01 Choose session</span><span class="h-px w-8 bg-black/15"></span><span class="is-active">02 Participant details</span><span class="h-px w-8 bg-black/15"></span><span>03 Done</span></div>

        <div class="checkout-grid">
            <div>
                <p class="eyebrow text-[#d76542]">AI training / Almost there</p>
                <h1 class="checkout-title mt-4">Turn an idea<br>into <em>action.</em></h1>
                <p class="checkout-copy">Enter your details to confirm your place in the selected AI session. Your confirmation and session details will appear after payment.</p>

                <form id="checkout-form" wire:submit="submit" class="mt-10 space-y-4">
                    <div class="checkout-card">
                        <h2>Participant details</h2>
                        <p class="checkout-card__sub">Who will be attending this AI training?</p>
                        <div class="checkout-fields">
                            <flux:input wire:model="name" label="Full name" placeholder="e.g. Aina Rahman" />
                            <flux:input wire:model="email" type="email" label="Email" placeholder="name@company.com" />
                            <flux:input wire:model="phone" type="tel" label="Phone number" placeholder="+60 12 345 6789" />
                            <flux:input wire:model="company" label="Organization (optional)" placeholder="Company or team name" />
                            <div>
                                <flux:input wire:model="pax" type="number" min="1" max="{{ $session->capacity }}" label="Number of participants" />
                                <p class="mt-2 text-[10px] uppercase tracking-[0.1em] text-[#777a70]">{{ $session->remaining_slots }} spots still available</p>
                            </div>
                        </div>
                    </div>

                    <div class="checkout-card">
                        <h2>Payment method</h2>
                        <p class="checkout-card__sub">Choose your preferred payment method.</p>
                        <div class="payment-grid">
                                @foreach (['fpx' => ['FPX / online banking', 'Pay directly from your bank'], 'card' => ['Debit / credit card', 'Visa or Mastercard'], 'bank_transfer' => ['Bank transfer', 'For organizations']] as $value => [$label, $description])
                                <label class="payment-option {{ $paymentMethod === $value ? 'is-selected' : '' }}">
                                    <input type="radio" wire:model.live="paymentMethod" value="{{ $value }}" class="sr-only">
                                    <span class="payment-option__label"><span>{{ $label }}</span><span class="mt-0.5 size-3 rounded-full border-2 {{ $paymentMethod === $value ? 'border-[#d76542] bg-[#d76542] ring-2 ring-white' : 'border-black/20' }}"></span></span>
                                    <span class="payment-option__desc">{{ $description }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="checkout-card">
                        <flux:textarea wire:model="notes" label="Additional notes (optional)" placeholder="Any accessibility needs or questions for the facilitator?" rows="4" />
                    </div>

                    <div class="lg:hidden">
                        <button type="submit" wire:loading.attr="disabled" class="button-dark w-full justify-center disabled:opacity-50">Pay & confirm your place <span aria-hidden="true">→</span></button>
                    </div>
                </form>
            </div>

            <aside>
                <div class="order-summary">
                    <img src="{{ $session->trainingCourse->hero_image_url }}" alt="{{ $session->trainingCourse->title }}" class="order-summary__image">
                    <div class="order-summary__body">
                        <p class="order-summary__label">Registration summary</p>
                        <h2>{{ $session->trainingCourse->title }}</h2>
                        <div class="order-summary__rows">
                            <div><span>Date</span><strong>{{ $session->starts_at->format('d M Y') }}</strong></div>
                            <div><span>Time</span><strong>{{ $session->starts_at->format('g:i A') }} – {{ $session->ends_at->format('g:i A') }}</strong></div>
                            <div><span>Format</span><strong>{{ $session->mode->label() }}</strong></div>
                            <div><span>Location</span><strong class="text-right">{{ $session->location }}</strong></div>
                        </div>
                        <div class="order-summary__total"><span>RM {{ number_format((float) $session->trainingCourse->price_per_pax, 2) }} × {{ $pax }} {{ $pax === 1 ? 'participant' : 'participants' }}</span><strong>RM {{ number_format($this->total, 2) }}</strong></div>
                        <button type="submit" form="checkout-form" class="mt-7 hidden h-12 w-full items-center justify-center rounded-full bg-[#e1f16b] text-[11px] font-bold uppercase tracking-[0.12em] text-[#151714] transition hover:bg-white lg:inline-flex">Pay & confirm your place <span class="ml-2" aria-hidden="true">→</span></button>
                        <p class="mt-5 text-center text-[10px] leading-5 text-white/40">By continuing, you agree to Asah’s AI training registration terms.</p>
                    </div>
                </div>
                <a href="{{ route('courses.show', $session->trainingCourse) }}" wire:navigate class="mt-5 block text-center text-[10px] font-bold uppercase tracking-[0.14em] text-[#777a70] hover:text-[#d76542]">← Change AI session</a>
            </aside>
        </div>
    </section>
</div>
