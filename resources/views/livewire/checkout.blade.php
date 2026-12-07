<div class="as-checkout">
    <div class="as-container">
        <div class="as-checkout__steps" aria-label="Registration steps">
            <span class="is-active">01 Choose session</span>
            <x-ui.icon name="arrow-right" :size="16" />
            <span class="is-active">02 Participant details</span>
            <x-ui.icon name="arrow-right" :size="16" />
            <span>03 Done</span>
        </div>

        @php
            $courseImage = $course?->imageUrl();
            $priceCents = \App\Support\OccurrenceBooking::priceCents($session);
            $isFree = $priceCents === 0;
        @endphp

        <div class="as-checkout__grid">
            <div data-reveal>
                <p class="as-eyebrow">AI training / Almost there</p>
                <h1>Turn an idea into action.</h1>
                <p class="as-lead as-mt-4">Enter your details to confirm your place in the selected session. {{ $isFree ? 'This session is free; no payment is required.' : 'You will be taken to our secure payment page to complete your registration.' }}</p>

                <form id="checkout-form" wire:submit="submit" class="as-form as-mt-7">
                    <div class="as-team-form-panel">
                        <h2>Participant details</h2>
                        <p class="as-prose as-mt-2" style="font-size: 0.92rem;">Who will be attending this AI training?</p>

                        <div class="as-form__grid as-mt-5">
                            <div class="as-field">
                                <label for="checkout-name" class="as-label">Full name <span class="as-required" aria-hidden="true">*</span></label>
                                <input id="checkout-name" type="text" class="as-input @error('name') is-invalid @enderror" wire:model="name" autocomplete="name" placeholder="e.g. Aina Rahman" @error('name') aria-describedby="checkout-name-error" aria-invalid="true" @enderror>
                                @error('name')<span class="as-error" id="checkout-name-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="as-field">
                                <label for="checkout-email" class="as-label">Email <span class="as-required" aria-hidden="true">*</span></label>
                                <input id="checkout-email" type="email" class="as-input @error('email') is-invalid @enderror" wire:model="email" autocomplete="email" placeholder="name@company.com" @error('email') aria-describedby="checkout-email-error" aria-invalid="true" @enderror>
                                @error('email')<span class="as-error" id="checkout-email-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="as-field">
                                <label for="checkout-phone" class="as-label">Phone number <span class="as-required" aria-hidden="true">*</span></label>
                                <input id="checkout-phone" type="tel" class="as-input @error('phone') is-invalid @enderror" wire:model="phone" autocomplete="tel" placeholder="+60 12 345 6789" @error('phone') aria-describedby="checkout-phone-error" aria-invalid="true" @enderror>
                                @error('phone')<span class="as-error" id="checkout-phone-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="as-field">
                                <label for="checkout-company" class="as-label">Organisation <span class="as-help">(optional)</span></label>
                                <input id="checkout-company" type="text" class="as-input @error('company') is-invalid @enderror" wire:model="company" autocomplete="organization" placeholder="Company or team name" @error('company') aria-describedby="checkout-company-error" aria-invalid="true" @enderror>
                                @error('company')<span class="as-error" id="checkout-company-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="as-field">
                                <label for="checkout-pax" class="as-label">Number of participants</label>
                                <input id="checkout-pax" type="number" min="{{ $this->minimumParticipants }}" max="{{ $this->maximumParticipants }}" class="as-input @error('pax') is-invalid @enderror" wire:model="pax" @error('pax') aria-describedby="checkout-pax-error" aria-invalid="true" @enderror>
                                <span class="as-help">{{ $this->remainingSlots }} places still available.</span>
                                @if ($this->minimumParticipants > 1)
                                    <span class="as-help">Minimum {{ $this->minimumParticipants }} participants per booking.</span>
                                @endif
                                @if ($this->maximumParticipants < $this->remainingSlots)
                                    <span class="as-help">Maximum {{ $this->maximumParticipants }} participants per booking.</span>
                                @endif
                                @error('pax')<span class="as-error" id="checkout-pax-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="as-field as-field--full">
                                <label for="checkout-notes" class="as-label">Additional notes <span class="as-help">(optional)</span></label>
                                <textarea id="checkout-notes" class="as-textarea @error('notes') is-invalid @enderror" wire:model="notes" rows="4" placeholder="Any accessibility needs or questions for the facilitator?" @error('notes') aria-describedby="checkout-notes-error" aria-invalid="true" @enderror></textarea>
                                @error('notes')<span class="as-error" id="checkout-notes-error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>

                    @error('payment')
                        <p role="alert" class="as-form__error-summary">{{ $message }}</p>
                    @enderror

                    <div>
                        <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="as-btn as-btn--primary as-btn--lg as-btn--block">
                            <span wire:loading.remove wire:target="submit">{{ $isFree ? 'Confirm your place' : 'Pay and confirm your place' }}</span>
                            <span wire:loading wire:target="submit">{{ $isFree ? 'Confirming registration…' : 'Starting secure payment…' }}</span>
                            <x-ui.icon name="arrow-right" :size="16" />
                        </button>
                    </div>
                </form>
            </div>

            <aside data-reveal data-reveal-delay="80">
                <div class="as-summary">
                    @if ($courseImage)
                        <img src="{{ $courseImage }}" alt="" class="as-summary__image">
                    @endif
                    <div class="as-summary__body">
                        <p class="as-summary__label">Registration summary</p>
                        <h2>{{ $course?->title() }}</h2>
                        <div class="as-summary__rows">
                            <div><span><x-ui.icon name="calendar" :size="14" /> Date</span><strong>{{ $session->starts_at->format('d M Y') }}</strong></div>
                            <div><span><x-ui.icon name="clock" :size="14" /> Time</span><strong>{{ $session->starts_at->format('g:i A') }} – {{ $session->ends_at?->format('g:i A') }}</strong></div>
                            <div><span><x-ui.icon name="monitor" :size="14" /> Format</span><strong>{{ \App\Support\OccurrenceBooking::modeLabel($session) }}</strong></div>
                            <div><span><x-ui.icon name="map-pin" :size="14" /> Location</span><strong>{{ \App\Support\OccurrenceBooking::location($session) }}</strong></div>
                        </div>
                        <div class="as-summary__total">
                            <span>RM {{ \AIArmada\CommerceSupport\Support\MoneyFormatter::decimalFromMinor($priceCents ?? 0, 'MYR') }} × {{ $pax }} {{ $pax === 1 ? 'participant' : 'participants' }}</span>
                            <strong>RM {{ \AIArmada\CommerceSupport\Support\MoneyFormatter::decimalFromMinor($this->totalMinor, 'MYR') }}</strong>
                        </div>
                        <button type="submit" form="checkout-form" wire:loading.attr="disabled" wire:target="submit" class="as-btn as-btn--primary as-btn--block">
                            <span wire:loading.remove wire:target="submit">{{ $isFree ? 'Confirm your place' : 'Pay and confirm your place' }}</span>
                            <span wire:loading wire:target="submit">{{ $isFree ? 'Confirming registration…' : 'Starting secure payment…' }}</span>
                            <x-ui.icon name="arrow-right" :size="16" />
                        </button>
                        <p class="as-summary__secure">{{ $isFree ? 'No payment required. Your registration will be confirmed when you submit your details.' : 'Secure payment via CHIP (FPX / card). Payment details are handled by CHIP. Your registration is confirmed after payment.' }}</p>
                    </div>
                </div>
                <a href="{{ route('courses.show', $session->event->slug) }}" wire:navigate class="as-text-link as-mt-5">← Change AI session</a>
            </aside>
        </div>
    </div>
</div>
