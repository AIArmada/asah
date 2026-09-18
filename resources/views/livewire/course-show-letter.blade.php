@php
    $heroImage = asset('images/generated/asah-data-decisions-hero-v4.webp');
    $outcomeImage = asset('images/generated/asah-workshop-outcome-v1.webp');
    $offerImage = asset('images/generated/asah-workshop-collage-v1.webp');
    $destinationImage = asset('images/generated/asah-cta-landscape-v4.webp');
    $contactEmail = config('services.asah.contact_email');
    $nextSession = $sessions->first(fn ($session): bool => \App\Support\OccurrenceBooking::remainingSlots($session) > 0) ?? $sessions->first();
    $nextSessionPlaces = $nextSession ? \App\Support\OccurrenceBooking::remainingSlots($nextSession) : 0;
    $challengeItems = [
        ['database', 'It’s everywhere', 'Your data is in different systems and spreadsheets, and it’s hard to get a clear picture.', 'pink'],
        ['search', 'It’s hard to find answers', 'You know there are insights in your data, but getting them takes time and technical skills.', 'blue'],
        ['gauge', 'You’re too busy', 'There’s no time to analyze data or build complex reports.', 'orange'],
        ['chart-dashboard', 'Opportunities get missed', 'Problems and opportunities often go unnoticed until it’s too late.', 'purple'],
    ];
    $approachSteps = [
        ['database', 'Your data', 'Use the data you already have'],
        ['search', 'Clear answers', 'AI finds insights in plain English'],
        ['gauge', 'Better decisions', 'Spot problems, find opportunities'],
        ['target', 'Take action', 'Put insights into real-world results'],
    ];
    $frameworkSteps = [
        ['Bring your data', 'Use your own business data (no special tools needed)'],
        ['Learn the basics', 'Understand how AI can work with your data'],
        ['Try it yourself', 'Hands-on exercises guided by experts'],
        ['Find real insights', 'Answer your own business questions'],
        ['Make a plan', 'Take it back to your team and put it into action'],
    ];
    $outcomeItems = [
        'Use AI with your own business data',
        'Find problems earlier',
        'Spot new opportunities',
        'Make better, data-informed decisions',
        'Save time and work more efficiently',
        'Feel confident to continue on your own',
    ];
    $moduleCards = [
        ['module-opportunity', 'AI Basics', 'Plain English (no jargon)', 'mint'],
        ['module-data', 'Working with Your Data', 'Use your own files and systems', 'violet'],
        ['module-tools', 'Ask the Right Questions', 'Turn business questions into useful insights', 'blue'],
        ['module-insight', 'Analyze & Explore', 'Find trends, spot problems and opportunities', 'sky'],
        ['module-plan', 'Visualize Results', 'Simple charts and reports', 'azure'],
        ['module-practice', 'Turn Insights into Action', 'What the results mean and what to do next', 'orange'],
        ['module-cases', 'Real Business Examples', 'See how other businesses use AI', 'rose'],
        ['module-resources', 'Your Next Steps', 'Create a simple plan to keep going', 'gold'],
    ];
    $benefitItems = [
        ['trend', 'Save time', 'Automate analysis and reporting', 'lime'],
        ['database', 'Save money', 'Find efficiencies and reduce waste', 'violet'],
        ['chart-bars', 'Make better decisions', 'Use data, not guesswork', 'blue'],
        ['user', 'Serve customers better', 'Understand what they need', 'pink'],
        ['alert', 'Spot problems earlier', 'Address issues before they grow', 'gold'],
        ['target', 'Find opportunities', 'Discover new ways to grow', 'cyan'],
    ];
    $participantPerspectives = [
        ['SL', '“Clear, practical and immediately useful. I now know how to use AI with our sales data every week.”', 'SME owner', 'asah-audience-05-v1.webp', 'Sarah L.'],
        ['MT', '“I was worried it would be too technical, but it was easy to follow and really relevant to our business.”', 'Operations manager', 'asah-audience-06-v1.webp', 'Mark T.'],
        ['PK', '“The examples were spot on and the hands-on practice made all the difference.”', 'Business consultant', 'asah-audience-01-v1.webp', 'Priya K.'],
    ];
    $includedItems = [
        ['Full-day, hands-on workshop', 'scan'],
        ['Use your own business data', 'database'],
        ['Expert guidance and support', 'user'],
        ['Practical skills you can use immediately', 'target'],
        ['Course materials and templates', 'module-resources'],
        ['Small group for a better experience', 'chart-dashboard'],
    ];
    $faqItems = array_slice([
        ['Who is this workshop for?', 'The masterclass is designed for working professionals, business owners, team leads and anyone who wants a more practical way to work with everyday business information.'],
        ['Do I need technical skills or coding experience?', 'No. Familiarity with everyday spreadsheets, reports or business information is enough to make the workshop useful.'],
        ['What should I bring?', 'Bring a laptop and charger. Do not bring confidential, personal or regulated information unless the Asah team has approved it in advance.'],
        ['Will I be able to use my own data?', 'You can bring an appropriate, non-sensitive business question or sample file and use the framework to work from information to action.'],
        ['How many people will be in the workshop?', 'We keep the group practical and focused so everyone has time to ask questions and work through a real business example.'],
        ['What happens after the workshop?', 'You will leave with practical templates, a clear next step and guidance for continuing the workflow with your team.'],
        ['Is there a certificate?', 'Yes. Participants receive a certificate of completion after attending the full masterclass.'],
        ['What if I can’t make the selected dates?', 'Contact us about future sessions or team training options at the email address below.'],
    ], 0, 6);
    $structuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'Course',
        'name' => $course->title,
        'description' => $course->short_description,
        'url' => route('courses.letter', $course->slug),
        'image' => $heroImage,
        'provider' => [
            '@type' => 'Organization',
            'name' => 'Asah',
            'url' => route('home'),
        ],
        'offers' => $sessions->map(fn ($session): array => [
            '@type' => 'Offer',
            'price' => number_format(\App\Support\OccurrenceBooking::priceCents($session) / 100, 2, '.', ''),
            'priceCurrency' => 'MYR',
            'availability' => \App\Support\OccurrenceBooking::remainingSlots($session) > 0
                ? 'https://schema.org/InStock'
                : 'https://schema.org/SoldOut',
            'url' => route('checkout', $session->getKey()),
        ])->values()->all(),
    ];
@endphp

<div class="course-letter course-letter--reference-v2">
    <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    @include('partials.ui-sprite')

    <header class="letter-v2-hero">
        <div class="letter-v2-hero__visual" aria-hidden="true">
            <img src="{{ $heroImage }}" alt="" loading="eager" fetchpriority="high" data-parallax="0.06">
            <span class="letter-v2-hero__words">Ideas<br>Data<br>People<br>Progress</span>
            <span class="letter-v2-hero__wash"></span>
            <span class="letter-v2-hero__glow"></span>
        </div>
        <div class="letter-v2-container letter-v2-hero__inner" data-reveal>
            <div class="letter-v2-hero__copy">
                <p class="letter-v2-eyebrow letter-v2-eyebrow--cyan">Practical AI workshop for real businesses</p>
                <h1>You already have<br>the data.<br><em>Now let AI show you<br>what it means — and<br>what to do next.</em></h1>
                <p class="letter-v2-hero__lede">A practical, hands-on workshop for business owners, managers and teams. Use your own data to find problems earlier, spot opportunities, make better decisions and save time — no coding needed.</p>
                <div class="letter-v2-hero__actions">
                    <a href="#sessions" class="letter-v2-btn letter-v2-btn--lime">Save My Seat <span aria-hidden="true">→</span></a>
                    <a href="#approach" class="letter-v2-btn letter-v2-btn--glass"><span class="letter-v2-play" aria-hidden="true">▶</span> See How It Works</a>
                </div>
                <ul class="letter-v2-hero__trust" aria-label="Workshop benefits">
                    <li><svg class="icon" aria-hidden="true"><use href="#i-check-c"/></svg>No coding needed</li>
                    <li><svg class="icon" aria-hidden="true"><use href="#i-check-c"/></svg>Hands-on learning</li>
                    <li><svg class="icon" aria-hidden="true"><use href="#i-check-c"/></svg>Business examples</li>
                </ul>
            </div>
            <div class="letter-v2-hero__insight" aria-hidden="true">
                <strong>Turn your data<br>into insights</strong>
                <div class="letter-v2-mini-chart"><i></i><i></i><i></i><i></i><i></i><span></span></div>
                <small>↗ 60%<br><b>Faster decisions</b></small>
            </div>
            <div class="letter-v2-hero__stats" aria-hidden="true">
                <div><span class="letter-v2-stat-icon">↗</span><span>Sales up</span><b>+24%</b></div>
                <div><span class="letter-v2-stat-icon">⌁</span><span>Costs down</span><b>-18%</b></div>
                <div><span class="letter-v2-stat-icon">♡</span><span>Happier customers</span><b>+32%</b></div>
            </div>
            <div class="letter-v2-hero__note" aria-hidden="true">Same data.<br><b>Bigger possibilities.</b><span>✦</span></div>
        </div>
    </header>

    <section class="letter-v2-section letter-v2-challenge" id="challenge">
        <div class="letter-v2-container">
            <header class="letter-v2-section-heading letter-v2-challenge__heading" data-reveal>
                <div>
                    <p class="letter-v2-eyebrow">The challenge</p>
                    <h2>You have plenty of data.<br>But what do you actually do with it?</h2>
                </div>
                <p>Most businesses collect valuable data, but it often sits unused.<br>You’re not alone — these are common challenges:</p>
            </header>
            <div class="letter-v2-challenge__cards" data-reveal>
                @foreach ($challengeItems as $item)
                    <article class="letter-v2-challenge-card letter-v2-card--{{ $item[3] }}">
                        <span class="letter-v2-round-icon" aria-hidden="true"><svg class="icon"><use href="#i-{{ $item[0] }}"/></svg></span>
                        <strong>{{ $item[1] }}</strong>
                        <p>{{ $item[2] }}</p>
                    </article>
                @endforeach
            </div>
            <span class="letter-v2-handnote letter-v2-handnote--challenge" aria-hidden="true">Sound<br>familiar? <i>↙</i></span>
        </div>
    </section>

    <section class="letter-v2-section letter-v2-approach" id="approach">
        <div class="letter-v2-container letter-v2-approach__inner">
            <div class="letter-v2-approach__copy" data-reveal>
                <p class="letter-v2-eyebrow letter-v2-eyebrow--cyan">A better way</p>
                <h2>Answer real business<br><em>questions with your own data.</em></h2>
                <p>Learn a simple, practical way to go from data to decisions — using AI. No technical background required.</p>
                <a href="#framework" class="letter-v2-btn letter-v2-btn--lime">See How It Works <span aria-hidden="true">→</span></a>
            </div>
            <div class="letter-v2-approach__steps" data-reveal>
                @foreach ($approachSteps as $step)
                    <article class="letter-v2-approach-card">
                        <span class="letter-v2-approach-card__number">{{ $loop->iteration }}.</span>
                        <svg class="icon" aria-hidden="true"><use href="#i-{{ $step[0] }}"/></svg>
                        <strong>{{ $step[1] }}</strong>
                        <p>{{ $step[2] }}</p>
                    </article>
                @endforeach
            </div>
            <span class="letter-v2-handnote letter-v2-handnote--approach" aria-hidden="true">From data to impact <i>↘</i></span>
        </div>
    </section>

    <section class="letter-v2-section letter-v2-framework" id="framework">
        <div class="letter-v2-container">
            <header class="letter-v2-section-heading letter-v2-framework__heading" data-reveal>
                <div>
                    <p class="letter-v2-eyebrow">A simple, hands-on approach</p>
                    <h2>Five steps. Real skills.<br>Real results.</h2>
                </div>
                <p>We keep it practical and focused, so you can start using AI with your data right away.</p>
            </header>
            <ol class="letter-v2-framework__timeline" data-reveal>
                @foreach ($frameworkSteps as $step)
                    <li>
                        <span class="letter-v2-timeline-number">{{ $loop->iteration }}</span>
                        <strong>{{ $step[0] }}</strong>
                        <p>{{ $step[1] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="letter-v2-section letter-v2-outcomes">
        <div class="letter-v2-outcomes__visual" aria-hidden="true">
            <img src="{{ $outcomeImage }}" alt="" loading="lazy" data-parallax="0.035">
            <span class="letter-v2-outcomes__visual-wash"></span>
        </div>
        <div class="letter-v2-container letter-v2-outcomes__inner">
            <div class="letter-v2-outcomes__copy" data-reveal>
                <p class="letter-v2-eyebrow letter-v2-eyebrow--cyan">By the end of the workshop…</p>
                <h2>You’ll be able to:</h2>
                <ul>
                    @foreach ($outcomeItems as $item)
                        <li><svg class="icon" aria-hidden="true"><use href="#i-check-c"/></svg>{{ $item }}</li>
                    @endforeach
                </ul>
                <span class="letter-v2-handnote letter-v2-handnote--outcomes" aria-hidden="true">Practical skills.<br>Real impact. <i>↗</i></span>
            </div>
            <blockquote class="letter-v2-testimonial letter-v2-testimonial--dark" data-reveal>
                <span class="letter-v2-quote-mark">“</span>
                <p>I went from curiosity to confidence in one day. This workshop is a game-changer for any business.</p>
                <cite>James T.<br><small>Business owner</small></cite>
                <span class="letter-v2-quote-spark">◌</span>
            </blockquote>
        </div>
    </section>

    <section class="letter-v2-section letter-v2-modules" id="agenda">
        <div class="letter-v2-container">
            <header class="letter-v2-section-heading letter-v2-modules__heading" data-reveal>
                <div>
                    <p class="letter-v2-eyebrow">What you’ll learn</p>
                    <h2>Eight practical modules. One powerful day.</h2>
                </div>
                <p>A hands-on workshop with real examples, simple explanations and plenty of time to try it yourself.</p>
            </header>
            <ol class="letter-v2-module-grid" data-reveal>
                @foreach ($moduleCards as $module)
                    <li class="letter-v2-module-card letter-v2-card--{{ $module[3] }}">
                        <span class="letter-v2-module-icon" aria-hidden="true"><svg class="icon"><use href="#i-{{ $module[0] }}"/></svg></span>
                        <div><strong>{{ $loop->iteration }}. {{ $module[1] }}</strong><p>{{ $module[2] }}</p></div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="letter-v2-section letter-v2-benefits">
        <div class="letter-v2-container">
            <header class="letter-v2-benefits__heading" data-reveal>
                <p class="letter-v2-eyebrow letter-v2-eyebrow--cyan">Real benefits for your business…</p>
                <h2>Do more with the data you already have.</h2>
            </header>
            <div class="letter-v2-benefits__grid" data-reveal>
                @foreach ($benefitItems as $item)
                    <article class="letter-v2-benefit letter-v2-benefit--{{ $item[3] }}">
                        <span class="letter-v2-benefit__icon" aria-hidden="true"><svg class="icon"><use href="#i-{{ $item[0] }}"/></svg></span>
                        <strong>{{ $item[1] }}</strong>
                        <p>{{ $item[2] }}</p>
                    </article>
                @endforeach
            </div>
            <span class="letter-v2-handnote letter-v2-handnote--benefits" aria-hidden="true">Same data.<br>A brighter future. <i>↗</i></span>
        </div>
    </section>

    <section class="letter-v2-section letter-v2-perspectives" id="testimonials">
        <div class="letter-v2-container">
            <header class="letter-v2-perspectives__heading" data-reveal>
                    <p class="letter-v2-eyebrow">What people say</p>
                <h2>Real businesses. Real results.</h2>
            </header>
            <div class="letter-v2-perspectives__grid" data-reveal>
                @foreach ($participantPerspectives as $perspective)
                    <blockquote class="letter-v2-testimonial letter-v2-testimonial--light">
                        <div class="letter-v2-avatar" aria-hidden="true">
                            <img src="{{ asset('images/generated/' . $perspective[3]) }}" alt="" loading="lazy">
                        </div>
                        <p>{{ $perspective[1] }}</p>
                        <cite><strong>{{ $perspective[4] }}</strong><span>{{ $perspective[2] }}</span></cite>
                    </blockquote>
                @endforeach
            </div>
        </div>
    </section>

    <section class="letter-v2-section letter-v2-offer" id="sessions">
        <div class="letter-v2-container letter-v2-offer__inner">
            <div class="letter-v2-offer__copy" data-reveal>
                <p class="letter-v2-eyebrow letter-v2-eyebrow--cyan">Invest in a brighter, smarter business</p>
                <h2>One day. Lasting value.</h2>
                <ul>
                    @foreach ($includedItems as $item)
                        <li><svg class="icon" aria-hidden="true"><use href="#i-{{ $item[1] }}"/></svg>{{ $item[0] }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="letter-v2-price-card" data-reveal>
                @if ($nextSession && $nextSessionPlaces > 0)<span class="letter-v2-price-card__badge">Most popular</span>@endif
                <strong>{{ $nextSession && str_contains(strtolower(\App\Support\OccurrenceBooking::modeLabel($nextSession)), 'online') ? 'Virtual' : 'In-Person' }} Workshop</strong>
                <b>{{ str_replace(' ', '', $course->price_label) }}</b>
                <span>per person</span>
                @if ($nextSession)
                    <small>Next: {{ $nextSession->starts_at->format('D, j M Y') }}</small>
                @endif
                @if ($nextSession && $nextSessionPlaces > 0)
                    <a href="{{ route('checkout', $nextSession->getKey()) }}" wire:navigate class="letter-v2-btn letter-v2-btn--lime">Save My Seat <span aria-hidden="true">→</span></a>
                    <em>{{ number_format((int) $nextSessionPlaces) }} places available</em>
                @else
                    <a href="mailto:{{ $contactEmail }}" class="letter-v2-btn letter-v2-btn--lime">Join the Waitlist <span aria-hidden="true">→</span></a>
                @endif
            </div>
            <figure class="letter-v2-offer__visual" data-reveal>
                <img src="{{ $offerImage }}" alt="An Asah facilitator leading a practical workshop with professionals in Kuala Lumpur" loading="lazy">
                <span class="letter-v2-offer__scribble" aria-hidden="true">Learn.<br>Apply.<br>Grow.</span>
            </figure>
        </div>
    </section>

    <section class="letter-v2-section letter-v2-faq" id="faq">
        <div class="letter-v2-container letter-v2-faq__inner">
            <div class="letter-v2-faq__intro" data-reveal>
                <p class="letter-v2-eyebrow">Frequently asked your business</p>
                <h2>Good questions. Clear answers.</h2>
                <p>Still have questions?<br>Get in touch — we’re happy to help.</p>
                <a href="mailto:{{ $contactEmail }}" class="letter-v2-btn letter-v2-btn--outline">Contact us <span aria-hidden="true">→</span></a>
            </div>
            <div class="letter-v2-faq__list" data-reveal>
                @foreach ($faqItems as $faq)
                    <details>
                        <summary><span class="letter-v2-faq__check" aria-hidden="true">✓</span>{{ $faq[0] }}<span aria-hidden="true">+</span></summary>
                        <p>{{ $faq[1] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="letter-v2-section letter-v2-final">
        <div class="letter-v2-final__visual" aria-hidden="true"><img src="{{ $destinationImage }}" alt="" loading="lazy" data-parallax="0.04"><span></span></div>
        <div class="letter-v2-container letter-v2-final__inner" data-reveal>
            <p class="letter-v2-eyebrow letter-v2-eyebrow--cyan">Your next chapter</p>
            <h2>Your data already has the answers.<br><em>Let’s find them together.</em></h2>
            <a href="#sessions" class="letter-v2-btn letter-v2-btn--lime">Save My Seat <span aria-hidden="true">→</span></a>
            <span class="letter-v2-handnote letter-v2-handnote--final" aria-hidden="true">A brighter<br>business starts here. <i>↗</i></span>
        </div>
    </section>

    @if ($sessions->isNotEmpty())
        <div class="course-mobile-cta">
            <div><strong>{{ $course->price_label }}</strong><span>@if ($nextSession && $nextSessionPlaces > 0){{ number_format((int) $nextSessionPlaces) }} places left · @endif per participant</span></div>
            <a href="#sessions" class="btn--lime">Save My Seat <span aria-hidden="true">→</span></a>
        </div>
    @endif
</div>
