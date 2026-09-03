<div class="bg-sand">
    <section class="container-shell py-10 sm:py-16">
        <div class="mb-10 flex items-center gap-3 text-xs font-bold text-ink/45">
            <span class="text-coral">01 Pilih sesi</span><span class="h-px w-8 bg-ink/15"></span><span class="text-ink">02 Maklumat peserta</span><span class="h-px w-8 bg-ink/15"></span><span>03 Selesai</span>
        </div>
        <div class="grid gap-10 lg:grid-cols-[1fr_0.7fr] lg:items-start">
            <div>
                <p class="eyebrow">Almost there</p>
                <h1 class="mt-3 text-4xl font-bold tracking-[-0.05em] sm:text-5xl">Lengkapkan pendaftaran.</h1>
                <p class="mt-4 max-w-xl leading-7 text-ink/60">Isi detail di bawah. Confirmation dan butiran sesi akan dipaparkan selepas bayaran berjaya.</p>

                <form id="checkout-form" wire:submit="submit" class="mt-10 space-y-8">
                    <div class="rounded-[1.75rem] border border-ink/8 bg-white p-6 sm:p-8">
                        <div class="mb-6"><h2 class="text-xl font-bold">Maklumat peserta</h2><p class="mt-1 text-sm text-ink/50">Siapa yang akan menyertai sesi ini?</p></div>
                        <div class="grid gap-5 sm:grid-cols-2">
                            <flux:input wire:model="name" label="Nama penuh" placeholder="Contoh: Aina Rahman" />
                            <flux:input wire:model="email" type="email" label="Email" placeholder="nama@syarikat.com" />
                            <flux:input wire:model="phone" type="tel" label="Nombor telefon" placeholder="+60 12 345 6789" />
                            <flux:input wire:model="company" label="Organisasi (optional)" placeholder="Nama syarikat / team" />
                            <div class="sm:col-span-2">
                                <flux:input wire:model="pax" type="number" min="1" max="{{ $session->capacity }}" label="Jumlah peserta" />
                                <p class="mt-2 text-xs text-ink/45">{{ $session->remaining_slots }} slot masih available untuk sesi ini.</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-[1.75rem] border border-ink/8 bg-white p-6 sm:p-8">
                        <div class="mb-6"><h2 class="text-xl font-bold">Cara bayaran</h2><p class="mt-1 text-sm text-ink/50">Pilih kaedah bayaran pilihan anda.</p></div>
                        <div class="grid gap-3 sm:grid-cols-3">
                            @foreach (['fpx' => ['FPX / online banking', 'Bayar terus dari bank'], 'card' => ['Kad debit / kredit', 'Visa atau Mastercard'], 'bank_transfer' => ['Bank transfer', 'Untuk urusan organisasi']] as $value => [$label, $description])
                                <label class="cursor-pointer rounded-2xl border p-4 transition {{ $paymentMethod === $value ? 'border-coral bg-coral/5 ring-4 ring-coral/10' : 'border-ink/10 hover:border-coral/50' }}">
                                    <input type="radio" wire:model.live="paymentMethod" value="{{ $value }}" class="sr-only">
                                    <span class="flex items-start justify-between gap-3"><span class="text-sm font-bold">{{ $label }}</span><span class="mt-0.5 size-4 rounded-full border-2 {{ $paymentMethod === $value ? 'border-coral bg-coral ring-2 ring-white' : 'border-ink/20' }}"></span></span>
                                    <span class="mt-2 block text-xs leading-5 text-ink/50">{{ $description }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-[1.75rem] border border-ink/8 bg-white p-6 sm:p-8">
                        <flux:textarea wire:model="notes" label="Nota tambahan (optional)" placeholder="Ada keperluan khas atau soalan untuk fasilitator?" rows="4" />
                    </div>

                    <div class="lg:hidden">
                        <button type="submit" wire:loading.attr="disabled" class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-full bg-coral px-6 text-sm font-bold text-white shadow-xl shadow-coral/20 transition hover:bg-coral-dark disabled:opacity-50">Bayar & sahkan pendaftaran <span aria-hidden="true">→</span></button>
                    </div>
                </form>
            </div>

            <aside class="lg:sticky lg:top-8">
                <div class="overflow-hidden rounded-[1.75rem] bg-ink text-white shadow-2xl shadow-ink/15">
                    <img src="{{ $session->trainingCourse->hero_image_url }}" alt="{{ $session->trainingCourse->title }}" class="aspect-[1.7] w-full object-cover opacity-80">
                    <div class="p-6 sm:p-8">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-sun">Order summary</p>
                        <h2 class="mt-3 text-2xl font-bold tracking-tight">{{ $session->trainingCourse->title }}</h2>
                        <div class="mt-6 space-y-4 border-t border-white/10 pt-5 text-sm">
                            <div class="flex justify-between gap-4"><span class="text-white/50">Tarikh</span><span class="text-right font-semibold">{{ $session->starts_at->format('d M Y') }}</span></div>
                            <div class="flex justify-between gap-4"><span class="text-white/50">Masa</span><span class="text-right font-semibold">{{ $session->starts_at->format('g:i A') }} – {{ $session->ends_at->format('g:i A') }}</span></div>
                            <div class="flex justify-between gap-4"><span class="text-white/50">Format</span><span class="text-right font-semibold">{{ $session->mode->label() }}</span></div>
                            <div class="flex justify-between gap-4"><span class="text-white/50">Lokasi</span><span class="text-right font-semibold">{{ $session->location }}</span></div>
                        </div>
                        <div class="mt-7 border-t border-white/10 pt-5">
                            <div class="flex justify-between gap-4 text-sm"><span class="text-white/50">RM {{ number_format((float) $session->trainingCourse->price_per_pax, 2) }} × {{ $pax }} pax</span><span class="font-semibold">RM {{ number_format($this->total, 2) }}</span></div>
                            <div class="mt-4 flex items-end justify-between gap-4"><span class="font-bold">Jumlah</span><strong class="text-3xl tracking-tight text-sun">RM {{ number_format($this->total, 2) }}</strong></div>
                        </div>
                        <button type="submit" form="checkout-form" class="mt-7 hidden h-12 w-full items-center justify-center rounded-full bg-coral text-sm font-bold text-white transition hover:bg-coral-dark lg:inline-flex">Bayar & sahkan pendaftaran <span class="ml-2" aria-hidden="true">→</span></button>
                        <p class="mt-5 text-center text-xs leading-5 text-white/40">Dengan meneruskan, anda bersetuju dengan terma pendaftaran Asah.</p>
                    </div>
                </div>
                <a href="{{ route('courses.show', $session->trainingCourse) }}" wire:navigate class="mt-5 block text-center text-sm font-semibold text-ink/50 hover:text-coral">← Tukar sesi</a>
            </aside>
        </div>
    </section>
</div>
