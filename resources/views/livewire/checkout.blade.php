<div class="checkout-page">
    @php($courseImage = match ($course?->slug()) {
        'ai-data-masterclass' => asset('images/generated/asah-ai-data-hero-v3.webp'),
        'ai-awakening' => asset('images/generated/asah-ai-awakening-hero-v3.webp'),
        'ai-brand-makeover-101' => asset('images/generated/asah-brand-makeover-hero-v3.webp'),
        'ai-untuk-profesional' => asset('images/generated/asah-ai-professionals-card-v1.webp'),
        'ai-untuk-pemimpin-team' => asset('images/generated/asah-team-leaders-card-v1.webp'),
        'automasi-operasi-dengan-ai' => asset('images/generated/asah-operations-automation-card-v1.webp'),
        'prompting-yang-menjadi' => asset('images/generated/asah-prompting-that-works-card-v1.webp'),
        default => asset('images/generated/asah-home-hero-v4.webp'),
    })
    <section class="container-shell">
        <div class="checkout-steps"><span class="is-active">01 Choose session</span><span>→</span><span class="is-active">02 Participant details</span><span>→</span><span>03 Done</span></div>
        <div class="checkout-grid">
            <div class="checkout-main" data-reveal>
                <p class="eyebrow eyebrow--orange">AI training / Almost there</p>
                <h1>Turn an idea<br>into <em>action.</em></h1>
                <p class="checkout-main__copy">Enter your details to confirm your place in the selected AI session. You will be taken to our secure payment page to complete your registration.</p>

                <form id="checkout-form" wire:submit="submit">
                    <div class="checkout-panel">
                        <h2>Participant details</h2>
                        <p class="checkout-panel__sub">Who will be attending this AI training?</p>
                        <div class="checkout-fields">
                            <flux:input wire:model="name" label="Full name" placeholder="e.g. Aina Rahman" />
                            <flux:input wire:model="email" type="email" label="Email" placeholder="name@company.com" />
                            <flux:input wire:model="phone" type="tel" label="Phone number" placeholder="+60 12 345 6789" />
                            <flux:input wire:model="company" label="Organization (optional)" placeholder="Company or team name" />
                            <div><flux:input wire:model="pax" type="number" min="1" max="{{ $this->remainingSlots }}" label="Number of participants" /><p class="mt-2 text-[10px] text-slate-500">{{ $this->remainingSlots }} spots still available</p></div>
                        </div>
                    </div>
                    <div class="checkout-panel"><flux:textarea wire:model="notes" label="Additional notes (optional)" placeholder="Any accessibility needs or questions for the facilitator?" rows="4" /></div>
                    @error('payment')<p role="alert" class="mt-4 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                    <div class="mt-5 lg:hidden"><button type="submit" wire:loading.attr="disabled" wire:target="submit" class="btn--dark w-full disabled:opacity-50">Pay & confirm your place <span aria-hidden="true">→</span></button></div>
                </form>
            </div>

            <aside data-reveal data-reveal-delay="100">
                <div class="checkout-summary">
                    <img src="{{ $courseImage }}" alt="{{ $course?->title() }}" class="checkout-summary__image">
                    <div class="checkout-summary__body">
                        <p class="checkout-summary__label">Registration summary</p>
                        <h2>{{ $course?->title() }}</h2>
                        <div class="checkout-summary__rows"><div><span>Date</span><strong>{{ $session->starts_at->format('d M Y') }}</strong></div><div><span>Time</span><strong>{{ $session->starts_at->format('g:i A') }} – {{ $session->ends_at?->format('g:i A') }}</strong></div><div><span>Format</span><strong>{{ \App\Support\OccurrenceBooking::modeLabel($session) }}</strong></div><div><span>Location</span><strong class="text-right">{{ \App\Support\OccurrenceBooking::location($session) }}</strong></div></div>
                        <div class="checkout-summary__total"><span>RM {{ number_format((\App\Support\OccurrenceBooking::priceCents($session) ?? 0) / 100, 2) }} × {{ $pax }} {{ $pax === 1 ? 'participant' : 'participants' }}</span><strong>RM {{ number_format($this->total, 2) }}</strong></div>
                        <button type="submit" form="checkout-form" wire:loading.attr="disabled" wire:target="submit" class="btn--lime mt-7 hidden w-full disabled:opacity-50 lg:inline-flex">Pay & confirm your place <span aria-hidden="true">→</span></button>
                        <p class="mt-5 text-center text-[10px] leading-5 text-white/45">Secure payment via CHIP (FPX / card). By continuing, you agree to Asah’s AI training registration terms.</p>
                    </div>
                </div>
                <a href="{{ route('courses.show', $session->event->slug) }}" wire:navigate class="arrow-link mt-5 w-full justify-center">← Change AI session</a>
            </aside>
        </div>
    </section>
</div>
