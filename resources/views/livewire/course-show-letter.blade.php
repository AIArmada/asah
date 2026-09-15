@php
    $enablerImage = asset('images/generated/asah-masterclass-enabler-v2.webp');
    $proofImage = asset('images/generated/asah-matrade-hero-v2.webp');
    $contactEmail = config('services.asah.contact_email');
    $nextSession = $sessions->first(fn ($session): bool => \App\Support\OccurrenceBooking::remainingSlots($session) > 0) ?? $sessions->first();
    $nextSessionPlaces = $nextSession ? \App\Support\OccurrenceBooking::remainingSlots($nextSession) : 0;
    $mirrorItems = [
        ['The numbers arrive, but the decision doesn\'t.', 'Reports get produced, reviewed and filed — and the meeting still ends with "let\'s revisit next month."'],
        ['The answer feels like it is already in there.', 'You suspect the pattern exists — in complaints, returns, delays or spending — but nobody has time to dig.'],
        ['Everyone has part of the picture.', 'Sales sees one thing. Operations sees another. Finance a third. Nobody sees the whole.'],
        ['You have AI tools, but no repeatable way to use them.', 'Impressive one day, unusable the next. There is no method behind it — just trial and error.'],
    ];
    $methodSteps = [
        ['database', 'Data', 'What do we already have?', 'Spreadsheets, exports, reports, feedback and records — the raw material your organisation already owns.'],
        ['search', 'Understand', 'What is happening?', 'AI helps you explore, compare and summarise — surfacing what changed before it becomes a bigger problem.'],
        ['branch', 'Decide', 'What matters now?', 'You weigh trade-offs and apply context, choosing the priority with evidence instead of instinct alone.'],
        ['check-c', 'Act', 'What will we do?', 'Turn the decision into a clear next action that people can own and follow through on.'],
        ['trend', 'Impact', 'What could improve?', 'Review what changed, keep what worked, and feed it straight into the next decision.'],
    ];
    $outcomeRows = [
        ['See what deserves attention', 'Understand what changed, where it changed and why it may matter — before deciding what to do next.'],
        ['Find the opportunities inside your own data', 'Spot stronger products, customer segments and demand shifts that point to where growth could come from.'],
        ['Reduce waste and leakage', 'Surface the bottlenecks, repeated work and unusual spending quietly costing you time and money.'],
        ['Improve customer and team performance', 'Turn feedback and performance information into a clearer picture of what to fix next.'],
        ['Compare options with more confidence', 'Test assumptions, examine trade-offs and choose a direction you can defend.'],
        ['Turn evidence into action', 'Explain what matters, align people around a priority and make follow-through easier.'],
    ];
    $dayPhases = [
        ['9:00 AM – 12:00 PM', 'search', 'Build the foundation', 'Understand what deserves attention, trust the data and start asking better questions.', ['01', '02', '03']],
        ['1:00 – 3:00 PM', 'branch', 'Decide &amp; communicate', 'Compare options, extract meaning and explain it clearly enough to act on.', ['04', '05', '06']],
        ['3:00 – 5:30 PM', 'target', 'Build &amp; act', 'Turn the workflow into something useful, repeatable and connected to action.', ['07', '08']],
    ];
    $moduleBusinessReasons = [
        'Choose questions with a realistic path to better growth, cost, performance or service.',
        'Give your analysis a trustworthy foundation before acting on what it shows.',
        'Find what changed, what looks unusual and what deserves attention before it becomes a bigger problem.',
        'Compare trade-offs and prioritise the action that best fits the situation.',
        'Turn feedback, reports and documents into themes, signals and issues worth addressing.',
        'Help decision-makers understand what matters and what they should do next.',
        'Move from an idea to a practical tool that supports a real workflow.',
        'Make AI-assisted work repeatable, reviewable and connected to accountable action.',
    ];
    $includedItems = [
        'A full day, 9:00 AM – 5:30 PM — in person in Kuala Lumpur or live online',
        'Eight practical modules, worked end to end',
        'Your own real question from your own work, worked in the room',
        'A repeatable workflow you can rerun on any report, file or decision',
        'Human judgment in the loop — you decide, always',
    ];
    $faqItems = [
        ['Is this a data-science course?', 'No. It is not a programming bootcamp, statistics course or machine-learning class. It is a practical course about using AI and everyday business information to support better decisions and action.'],
        ['Do I need to know data analysis or coding?', 'No. The masterclass is designed for working professionals, not only analysts or programmers. Familiarity with everyday spreadsheets, reports or business information is enough to make it useful.'],
        ['What business problems can this help me work on?', 'You can apply the workflow to questions around growth opportunities, customer feedback, operational delays, spending, reporting, resource use, productivity and other decisions where better evidence could help.'],
        ['Is this mainly a ChatGPT course?', 'No. AI tools are part of the learning experience, but the course is about a broader capability: using modern AI to understand, analyse, communicate and act on data. The exact tools may change as the technology evolves.'],
        ['What kind of data will we work with?', 'Examples include spreadsheets, CSV files, reports, documents, text, survey responses and other common business information. Exercises should use appropriate non-sensitive training data unless otherwise stated.'],
        ['Will AI make decisions for me?', 'No. AI can help you explore information, compare options and surface questions faster. You still apply context, judgment and responsibility before deciding what action is appropriate.'],
        ['What should I bring?', 'Bring a laptop and charger. If you plan to use a work file or a particular AI account, check with the Asah team before the session and do not bring confidential, personal or regulated information.'],
        ['What happens after the masterclass?', 'You should leave with a repeatable way to approach AI-assisted data work, so you can keep applying the framework to reports, spreadsheets, documents and decisions.'],
        ['Can organisations register a team?', 'Yes. For multiple participants or an in-house version of the programme, contact us to discuss team training arrangements.'],
    ];
    $structuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'Course',
        'name' => $course->title,
        'description' => $course->short_description,
        'url' => route('courses.letter', $course->slug),
        'image' => $enablerImage,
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

<div class="course-letter">
    <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    @include('partials.ui-sprite')

    <header class="letter-masthead">
        <div class="letter-shell letter-masthead__inner" data-reveal>
            <a href="{{ route('courses.index') }}" wire:navigate class="letter-masthead__back">← All AI training</a>
            <p class="letter-eyebrow letter-eyebrow--lime">A letter from Asah · For professionals who already have the data</p>
            <h1 class="letter-display">You already have the data.<br><em>Now turn it into better business results.</em></h1>
            <p class="letter-masthead__lede">A one-day masterclass for managers, owners and specialists who want to use AI to see what matters, decide what to do — and finally move.</p>
            <div class="letter-masthead__actions">
                <a href="#sessions" class="btn--lime">Choose Your Session <span aria-hidden="true">→</span></a>
                <a href="#letter" class="btn--outline">Read the letter <span aria-hidden="true">↓</span></a>
            </div>
            <p class="letter-masthead__trust">One practical day · No data-science background required · Human judgment stays with you</p>
        </div>
    </header>

    <section id="letter" class="letter-section letter-section--paper">
        <div class="letter-shell letter-prose">
            <p class="letter-greeting">Dear professional,</p>
            <p>The report arrived on Monday. You read it. You forwarded it. By Friday — nothing had changed.</p>
            <p>Somewhere in your organisation, the information needed to make a better decision already exists. It sits in spreadsheets, exports, complaint logs, sales records and reports. It simply never becomes a decision.</p>
            <blockquote class="letter-pullquote">
                <span aria-hidden="true">“</span>The gap between what an organisation knows and what it actually does — that is where opportunities quietly disappear.
            </blockquote>
            <p>That gap is not a data problem. <mark class="letter-mark">It is a decision problem.</mark> And closing it is exactly what this masterclass is built to do.</p>
            <aside class="letter-note">
                <svg class="icon" aria-hidden="true"><use href="#i-hook"/></svg>
                <p>No coding. No statistics. If you can read a report, you can do this work.</p>
            </aside>
            <p>One day. One workflow. One real question from your own desk — worked all the way to a decision you can act on.</p>
            <p class="letter-signoff">— The Asah team</p>
        </div>
    </section>

    <section class="letter-section letter-section--white">
        <div class="letter-shell">
            <header class="letter-head" data-reveal>
                <p class="letter-eyebrow letter-eyebrow--orange">Before anything else</p>
                <h2 class="letter-h2">Does this sound familiar?</h2>
            </header>
            <ul class="letter-mirror" data-reveal>
                @foreach ($mirrorItems as $item)
                    <li>
                        <svg class="icon" aria-hidden="true"><use href="#i-alert"/></svg>
                        <div><strong>{{ $item[0] }}</strong><p>{{ $item[1] }}</p></div>
                    </li>
                @endforeach
            </ul>
            <p class="letter-bridge" data-reveal>None of these are technology problems. <strong>Every one of them is a decision problem.</strong></p>
        </div>
    </section>

    <section class="letter-section letter-section--navy">
        <div class="letter-shell">
            <header class="letter-head" data-reveal>
                <p class="letter-eyebrow letter-eyebrow--lime">The reframe</p>
                <h2 class="letter-h2 letter-h2--onDark">The problem is not your data. <em>It is the distance between your data and your next decision.</em></h2>
            </header>
            <div class="letter-charts" data-reveal>
                <figure class="letter-chart letter-chart--noise">
                    <svg viewBox="0 0 520 300" aria-hidden="true" focusable="false">
                        <g stroke="rgba(255,255,255,.22)" fill="none" stroke-width="1.5">
                            <path d="M30 250h460M30 250V30"/>
                            <path d="M30 214c38-42 66 28 106-12s58 54 102 10 68 34 112-10 58 44 106-6"/>
                            <path d="M30 96c48 58 76-38 126 6s66 58 116 6 72-44 116 10 62-34 102 14"/>
                            <path d="M30 172c34 24 58-44 96 6s72 38 110-14 68 44 106-6 68-34 110 6"/>
                        </g>
                        <g fill="rgba(255,255,255,.32)">
                            <circle cx="66" cy="112" r="4"/><circle cx="118" cy="196" r="4"/><circle cx="172" cy="84" r="4"/>
                            <circle cx="228" cy="214" r="4"/><circle cx="284" cy="120" r="4"/><circle cx="340" cy="188" r="4"/>
                            <circle cx="396" cy="96" r="4"/><circle cx="452" cy="206" r="4"/>
                        </g>
                        <g fill="rgba(75,212,255,.55)">
                            <circle cx="92" cy="164" r="4"/><circle cx="146" cy="128" r="4"/><circle cx="202" cy="176" r="4"/>
                            <circle cx="258" cy="92" r="4"/><circle cx="314" cy="204" r="4"/><circle cx="370" cy="140" r="4"/>
                            <circle cx="426" cy="172" r="4"/>
                        </g>
                    </svg>
                    <figcaption><strong>What most teams have</strong><span>Everything, everywhere, all at once.</span></figcaption>
                </figure>
                <figure class="letter-chart letter-chart--signal">
                    <svg viewBox="0 0 520 300" aria-hidden="true" focusable="false">
                        <g stroke="rgba(255,255,255,.22)" fill="none" stroke-width="1.5">
                            <path d="M30 250h460M30 250V30"/>
                        </g>
                        <path d="M46 236h74v-38h84v-44h84v-44h84v-44h74" fill="none" stroke="#dfff45" stroke-width="3.5" stroke-linejoin="round"/>
                        <g fill="rgba(223,255,69,.9)">
                            <circle cx="46" cy="236" r="4.5"/><circle cx="120" cy="198" r="4.5"/><circle cx="204" cy="154" r="4.5"/>
                            <circle cx="288" cy="110" r="4.5"/><circle cx="372" cy="66" r="4.5"/>
                        </g>
                        <circle cx="446" cy="66" r="14" fill="none" stroke="rgba(223,255,69,.4)" stroke-width="2"/>
                        <circle cx="446" cy="66" r="5.5" fill="#dfff45"/>
                    </svg>
                    <figcaption><strong>What you need</strong><span>One signal. One priority. One next step.</span></figcaption>
                </figure>
            </div>
            <p class="letter-reframe-copy" data-reveal>That distance is not closed by better dashboards or more reports. It is closed by a <mark class="letter-mark letter-mark--dark">method</mark> — a repeatable way of moving from information to a decision you can act on and review.</p>
        </div>
    </section>

    <section id="method" class="letter-section letter-section--paper">
        <div class="letter-shell">
            <header class="letter-head" data-reveal>
                <p class="letter-eyebrow letter-eyebrow--orange">The method</p>
                <h2 class="letter-h2">Five steps, every time.</h2>
            </header>
            <div class="letter-path" data-reveal>
                @foreach ($methodSteps as $step)
                    <div class="letter-path__step">
                        <span class="letter-path__icon" aria-hidden="true"><svg class="icon"><use href="#i-{{ $step[0] }}"/></svg></span>
                        <div>
                            <strong>{{ $step[1] }}</strong>
                            <em>{{ $step[2] }}</em>
                            <p>{{ $step[3] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <figure class="letter-figure" data-reveal>
                <img src="{{ $enablerImage }}" alt="A professional using an AI assistant alongside a data dashboard on her laptop" loading="lazy">
                <figcaption>AI speeds up the seeing. The deciding stays human.</figcaption>
            </figure>
        </div>
    </section>

    <section class="letter-section letter-section--white">
        <div class="letter-shell">
            <header class="letter-head" data-reveal>
                <p class="letter-eyebrow letter-eyebrow--orange">What you’ll be able to do</p>
                <h2 class="letter-h2">The Monday after, you will…</h2>
            </header>
            <ol class="letter-outcomes" data-reveal>
                @foreach ($outcomeRows as $row)
                    <li>
                        <span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <div><strong>{{ $row[0] }}</strong><p>{{ $row[1] }}</p></div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="letter-section letter-section--paper">
        <div class="letter-shell">
            <header class="letter-head" data-reveal>
                <p class="letter-eyebrow letter-eyebrow--orange">The day itself</p>
                <h2 class="letter-h2">One day. Three phases. Eight modules.</h2>
            </header>
            <div class="letter-phases" data-reveal>
                @foreach ($dayPhases as $phase)
                    <div class="letter-phase">
                        <div class="letter-phase__top">
                            <span class="letter-phase__time">{{ $phase[0] }}</span>
                            <svg class="icon" aria-hidden="true"><use href="#i-{{ $phase[1] }}"/></svg>
                        </div>
                        <strong>{!! $phase[2] !!}</strong>
                        <p>{{ $phase[3] }}</p>
                        <div class="letter-phase__modules">
                            @foreach ($phase[4] as $moduleNumber)<span>{{ $moduleNumber }}</span>@endforeach
                        </div>
                    </div>
                @endforeach
            </div>
            <ol class="letter-modules" data-reveal>
                @foreach ($course->modules ?? [] as $module)
                    <li>
                        <span class="letter-modules__num">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <strong>{{ $module['title'] }}</strong>
                            <p>{{ $moduleBusinessReasons[$loop->index] ?? 'Connect the capability to a useful decision or action.' }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
            <aside class="letter-note letter-note--inline" data-reveal>
                <svg class="icon" aria-hidden="true"><use href="#i-hook"/></svg>
                <p>Bring a real question from your own work. By the afternoon, you will be working on it.</p>
            </aside>
        </div>
    </section>

    <section class="letter-section letter-section--white">
        <div class="letter-shell">
            <header class="letter-head" data-reveal>
                <p class="letter-eyebrow letter-eyebrow--orange">Proof from a real room</p>
                <h2 class="letter-h2">This is not theory. <em>It has been run in real rooms.</em></h2>
            </header>
            <figure class="letter-figure letter-figure--wide" data-reveal>
                <img src="{{ $proofImage }}" alt="MATRADE staff attending an in-person AI training day in Kuala Lumpur" loading="lazy">
                <figcaption>19 August 2026 · MATRADE, Kuala Lumpur</figcaption>
            </figure>
            <div class="letter-prose letter-prose--tight" data-reveal>
                <p>In August 2026, Asah delivered an in-person AI training day for MATRADE — Malaysia’s national trade promotion agency — with directors, deputy directors and staff in the same room, working on real questions. Practical workflows, not slideware.</p>
                <p><a href="{{ route('past-trainings.show', 'matrade-ai-training-19-august-2026') }}" wire:navigate class="letter-inline-link">Read the MATRADE story <span aria-hidden="true">→</span></a></p>
            </div>
        </div>
    </section>

    <section id="offer" class="letter-section letter-section--navy">
        <div class="letter-shell">
            <header class="letter-head" data-reveal>
                <p class="letter-eyebrow letter-eyebrow--lime">The offer</p>
                <h2 class="letter-h2 letter-h2--onDark">What one day with us includes</h2>
            </header>
            <ul class="letter-included" data-reveal>
                @foreach ($includedItems as $item)
                    <li><svg class="icon" aria-hidden="true"><use href="#i-check-c"/></svg>{{ $item }}</li>
                @endforeach
            </ul>
            <div class="letter-price" data-reveal>
                <strong>{{ $course->price_label }}</strong>
                <span>per participant · one-day masterclass</span>
                <small>No coding. No data-science background. Bring your own real question.</small>
            </div>
            <div class="letter-choices" data-reveal>
                <div class="letter-choice">
                    <span>Option one</span>
                    <strong>Keep the data. Keep the delay.</strong>
                    <p>Nothing changes until something changes.</p>
                </div>
                <div class="letter-choice letter-choice--live">
                    <span>Option two</span>
                    <strong>Spend one day learning the method.</strong>
                    <p>Leave with a workflow you will use for years.</p>
                    <a href="#sessions" class="btn--lime">Choose Your Session <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </div>
    </section>

    <section id="sessions" class="letter-section letter-section--white">
        <div class="letter-shell">
            <header class="letter-head" data-reveal>
                <p class="letter-eyebrow letter-eyebrow--orange">Upcoming sessions</p>
                <h2 class="letter-h2">Choose your session.</h2>
            </header>
            <div class="letter-sessions" data-reveal>
                @forelse ($sessions as $session)
                    @php($remainingPlaces = \App\Support\OccurrenceBooking::remainingSlots($session))
                    <article class="letter-session {{ $loop->first && $remainingPlaces > 0 ? 'letter-session--next' : '' }}">
                        <div class="letter-session__when">
                            @if ($loop->first && $remainingPlaces > 0)
                                <span class="letter-session__badge">Next available</span>
                            @endif
                            <strong>{{ $session->starts_at->format('l, j F Y') }}</strong>
                            <span>{{ \App\Support\OccurrenceBooking::modeLabel($session) }} · {{ \App\Support\OccurrenceBooking::location($session) }}</span>
                            <span>{{ $session->starts_at->format('g:i A') }}@if ($session->ends_at) – {{ $session->ends_at->format('g:i A') }}@endif · {{ $session->timezone === 'Asia/Kuala_Lumpur' ? 'Kuala Lumpur time' : ($session->timezone ?: 'Local time') }}</span>
                        </div>
                        <div class="letter-session__act">
                            <span class="letter-session__places">{{ $remainingPlaces > 0 ? number_format((int) $remainingPlaces).' places available' : 'Currently full' }}</span>
                            @if ($remainingPlaces > 0)
                                <a href="{{ route('checkout', $session->getKey()) }}" wire:navigate class="btn--lime">Register for This Session <span aria-hidden="true">→</span></a>
                            @else
                                <span class="letter-session__full">Currently full</span>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="letter-sessions__empty">
                        <strong>The next public session is being prepared.</strong>
                        <p>Bring this training to your team now by emailing <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="faq" class="letter-section letter-section--paper">
        <div class="letter-shell">
            <header class="letter-head" data-reveal>
                <p class="letter-eyebrow letter-eyebrow--orange">Straight answers</p>
                <h2 class="letter-h2">Good questions. Clear answers.</h2>
            </header>
            <div class="letter-faq" data-reveal>
                @foreach ($faqItems as $faq)
                    <details {{ $loop->first ? 'open' : '' }}>
                        <summary>{{ $faq[0] }}</summary>
                        <p>{{ $faq[1] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="letter-close">
        <div class="letter-shell letter-close__inner" data-reveal>
            <p class="letter-eyebrow letter-eyebrow--lime">One last thing</p>
            <h2 class="letter-display letter-display--close">Your data is already there. <em>The next decision is the one that matters.</em></h2>
            <div class="letter-close__actions">
                <a href="#sessions" class="btn--lime">Choose Your Session <span aria-hidden="true">→</span></a>
                <a href="mailto:{{ $contactEmail }}?subject={{ rawurlencode('Data to Decisions with AI team training') }}" class="btn--outline">Enquire About Team Training <span aria-hidden="true">→</span></a>
            </div>
            <p class="letter-close__price">{{ $course->price_label }} per participant · one-day practical masterclass</p>
            <div class="letter-ps">
                <p><strong>P.S.</strong> If you join the in-person session, bring a real question from your work. That is where the day gets interesting.</p>
                <p><strong>P.P.S.</strong> Bringing a team? Write to <a href="mailto:{{ $contactEmail }}" class="letter-inline-link">{{ $contactEmail }}</a> and we will arrange it — honestly and simply.</p>
            </div>
            <p class="letter-close__sign">— The Asah team, Kuala Lumpur</p>
        </div>
    </section>

    @if ($sessions->isNotEmpty())
        <div class="course-mobile-cta">
            <div><strong>{{ $course->price_label }}</strong><span>per participant</span></div>
            <a href="#sessions" class="btn--lime">Choose Your Session <span aria-hidden="true">→</span></a>
        </div>
    @endif
</div>
