<section class="as-vision-ribbon" aria-label="{{ $ribbonEyebrow ?? 'Keep exploring' }}">
    <div class="as-container as-vision-ribbon__grid">
        <div data-reveal>
            <p class="as-vision-ribbon__eyebrow">{{ $ribbonEyebrow ?? 'Keep exploring' }}</p>
            <h2>{{ $ribbonLead ?? 'Every great idea starts somewhere.' }} <em>{{ $ribbonAccent ?? 'Why not here?' }}</em></h2>
            <p>{{ $ribbonCopy ?? 'Find something that makes you curious, and give it a try.' }}</p>
        </div>
        <div class="as-vision-ribbon__cta" data-reveal data-reveal-delay="90">
            <a href="{{ $ribbonHref ?? route('courses.index') }}" class="as-d-button as-d-button--lime">{{ $ribbonAction ?? 'Explore AI training' }} <span aria-hidden="true">↗</span></a>
        </div>
    </div>
</section>