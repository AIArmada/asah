@extends('layouts.app')

@php
    $submitted = session('enquiry_submitted');

    if (! $submitted && request('submitted') === '1' && request()->filled('enquiry') && request()->filled('token')) {
        $submitted = hash_equals(
            hash_hmac('sha256', (string) request('enquiry'), (string) config('app.key')),
            (string) request('token'),
        );
    }
@endphp

@section('content')
    <section class="as-team-hero" aria-labelledby="teams-title">
        <div class="as-container as-team-hero__inner">
            <div data-reveal>
                <p class="as-eyebrow">For teams and organisations</p>
                <h1 id="teams-title">Build an AI-capable team, not just a room full of tool users.</h1>
                <p class="as-lead as-mt-5">Practical, role-aware learning for teams that want a shared way to use AI well. We start with the work your people actually do, then build the confidence and judgement to keep improving it.</p>
                <div class="as-page-hero__actions">
                    <a href="#enquiry" class="as-btn as-btn--primary as-btn--lg">Discuss team training <span aria-hidden="true">↓</span></a>
                    <a href="{{ route('past-trainings.index') }}" wire:navigate class="as-btn as-btn--secondary as-btn--lg">Read real stories</a>
                </div>
            </div>
            <div class="as-team-hero__media" data-reveal data-reveal-delay="80">
                <img src="{{ asset('images/visuals/hero-teams.webp') }}" alt="Concept illustration of a team exploring colourful geometric ideas together during a collaborative workshop" width="1440" height="810" fetchpriority="high" decoding="async">
                <span class="as-team-hero__art-note">Concept illustration</span>
            </div>
        </div>
    </section>

    <section class="as-section" aria-labelledby="team-problems-title">
        <div class="as-container">
            <div class="as-section-head" data-reveal>
                <div>
                    <p class="as-eyebrow">Where teams get stuck</p>
                    <h2 id="team-problems-title">The problem is rarely a lack of tools.</h2>
                </div>
                <p class="as-section-head__intro">It is usually a lack of shared practice: what to use, when to trust it, how to check it and what good work should look like.</p>
            </div>

            <div class="as-problem-grid">
                <article class="as-problem" data-reveal>
                    <span>01</span>
                    <h3>Inconsistent adoption</h3>
                    <p>Some people experiment enthusiastically. Others avoid the tools. The team has no shared standard.</p>
                </article>
                <article class="as-problem" data-reveal data-reveal-delay="40">
                    <span>02</span>
                    <h3>Unclear use cases</h3>
                    <p>People have heard what AI can do in general, but not what it should do for their role.</p>
                </article>
                <article class="as-problem" data-reveal data-reveal-delay="80">
                    <span>03</span>
                    <h3>Output quality</h3>
                    <p>Drafts look confident but miss context, evidence or the standard the work requires.</p>
                </article>
                <article class="as-problem" data-reveal>
                    <span>04</span>
                    <h3>Decision-making</h3>
                    <p>Speed increases, but the team has not agreed where human judgement must stay in the loop.</p>
                </article>
                <article class="as-problem" data-reveal data-reveal-delay="40">
                    <span>05</span>
                    <h3>Confidence and oversight</h3>
                    <p>People are unsure what is allowed, what is sensible and what needs a second look.</p>
                </article>
                <article class="as-problem" data-reveal data-reveal-delay="80">
                    <span>06</span>
                    <h3>Training that does not stick</h3>
                    <p>A session generates enthusiasm, then the daily workload pulls everyone back to old habits.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="as-section as-section--surface" aria-labelledby="team-approach-title">
        <div class="as-container">
            <div class="as-section-head" data-reveal>
                <div>
                    <p class="as-eyebrow">How ASAH approaches teams</p>
                    <h2 id="team-approach-title">Discovery, practice, facilitation, next actions.</h2>
                </div>
                <p class="as-section-head__intro">No two organisations arrive with the same context. The session is shaped around yours, not a generic curriculum delivered at your team.</p>
            </div>

            <div class="as-approach">
                <article class="as-approach__step" data-reveal>
                    <span class="as-approach__icon"><x-ui.icon name="research" :size="18" /></span>
                    <span>01</span>
                    <h3>Discovery</h3>
                    <p>Understand the roles, work challenges, current confidence and constraints the team is working within.</p>
                </article>
                <article class="as-approach__step" data-reveal data-reveal-delay="50">
                    <span class="as-approach__icon"><x-ui.icon name="layers" :size="18" /></span>
                    <span>02</span>
                    <h3>Relevant exercises</h3>
                    <p>Choose tasks and examples that resemble the work people actually need to improve.</p>
                </article>
                <article class="as-approach__step" data-reveal data-reveal-delay="100">
                    <span class="as-approach__icon"><x-ui.icon name="users" :size="18" /></span>
                    <span>03</span>
                    <h3>Facilitated learning</h3>
                    <p>Guide the group through explanation, practice, questions and a shared standard for quality.</p>
                </article>
                <article class="as-approach__step" data-reveal data-reveal-delay="150">
                    <span class="as-approach__icon"><x-ui.icon name="apply" :size="18" /></span>
                    <span>04</span>
                    <h3>Useful next actions</h3>
                    <p>Leave the team with a clearer next step, not just a collection of notes and prompts.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="as-section" aria-labelledby="team-scope-title">
        <div class="as-container as-manifesto">
            <div data-reveal>
                <p class="as-eyebrow">What a session might address</p>
                <h2 id="team-scope-title">Illustrative areas, confirmed with you.</h2>
                <p class="as-prose as-mt-5">These are examples of the work a tailored session might explore. They are not fixed packages, and we will only promise scope that fits your context.</p>
                <div class="as-team-scope as-mt-5">
                    <span>Communications</span>
                    <span>Research</span>
                    <span>Operations</span>
                    <span>Analysis</span>
                    <span>Leadership</span>
                    <span>Customer service</span>
                    <span>Workflow design</span>
                    <span>Quality review</span>
                </div>
            </div>

            <div class="as-format" data-reveal data-reveal-delay="70">
                <div class="as-format__body" style="padding-top: 24px;">
                    <p class="as-eyebrow">Delivery formats</p>
                    <h3>Online or in person. Decided together.</h3>
                    <p>Both formats are used. We confirm the format, group size and logistics with you before the session, based on what will make the learning work.</p>
                    <p>If your team is spread across locations, an online session can still be practical. If the goal is a shared reset, an in-person day may be more useful.</p>
                </div>
            </div>
        </div>
    </section>

    @if ($stories->isNotEmpty())
        <section class="as-section as-section--surface" aria-labelledby="team-stories-title">
            <div class="as-container">
                <div class="as-section-head" data-reveal>
                    <div>
                        <p class="as-eyebrow">From real sessions</p>
                        <h2 id="team-stories-title">What team learning looks like in practice.</h2>
                    </div>
                    <p class="as-section-head__intro">Published stories describe the context, the work and the outcomes we can honestly share.</p>
                </div>
                <div class="as-story-grid">
                    @foreach ($stories as $story)
                        @php($media = $story->media->first())
                        @php($cover = $media
                            ? route('past-trainings.media', [$story, $media])
                            : (config('asah.story_covers.'.$story->slug) ? asset(config('asah.story_covers.'.$story->slug)) : null))
                        <a href="{{ route('past-trainings.show', $story) }}" wire:navigate class="as-card as-card--link">
                            <div class="as-card__media">
                                @if ($cover)
                                    <img src="{{ $cover }}" alt="" loading="lazy">
                                @else
                                    <div class="as-card__facet-fallback"><x-facets.six :labelled="false" /></div>
                                @endif
                                @if ($story->organization)<span class="as-card__tag">{{ $story->organization }}</span>@endif
                            </div>
                            <div class="as-card__body">
                                <h3 class="as-card__title">{{ $story->title }}</h3>
                                <p class="as-card__copy">{{ \Illuminate\Support\Str::limit($story->summary, 150) }}</p>
                                <span class="as-card__cta">Read the story <x-ui.icon name="arrow-right" :size="16" /></span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section id="enquiry" class="as-section" aria-labelledby="enquiry-title">
        <div class="as-container as-team-form-layout">
            <div data-reveal>
                <p class="as-eyebrow">Start a conversation</p>
                <h2 id="enquiry-title">Tell us what you want your team to get better at.</h2>
                <p class="as-prose as-mt-5">A short, honest description is more useful than a polished brief. We will reply with a sensible next step, a few questions and an indication of whether ASAH is the right fit.</p>
                <p class="as-prose as-mt-4">Prefer email? Write to <a href="mailto:{{ config('services.asah.contact_email') }}" class="as-text-link">{{ config('services.asah.contact_email') }}</a>.</p>
                <p class="as-help as-mt-5">We use these details only to respond to your enquiry. Read <a href="{{ route('privacy') }}">how we handle your information</a>. Please do not include confidential or sensitive information in the work challenge field.</p>

                <ol class="as-next-steps as-mt-6">
                    <li>
                        <span class="as-next-step__icon"><x-ui.icon name="message-circle" :size="18" /></span>
                        <div><strong>We read your enquiry</strong><p>We look at the work you want to improve and who is in the team.</p></div>
                    </li>
                    <li>
                        <span class="as-next-step__icon"><x-ui.icon name="route" :size="18" /></span>
                        <div><strong>A short conversation</strong><p>We ask a few useful questions and confirm whether ASAH is the right fit.</p></div>
                    </li>
                    <li>
                        <span class="as-next-step__icon"><x-ui.icon name="file-text" :size="18" /></span>
                        <div><strong>A clear next step</strong><p>If it makes sense, we outline the scope, format and logistics before you commit.</p></div>
                    </li>
                </ol>
            </div>

            <div class="as-team-form-panel" data-reveal data-reveal-delay="70">
                @if ($submitted)
                    <div class="as-success" role="status">
                        <p class="as-eyebrow as-eyebrow--green">Enquiry received</p>
                        <h3>Thank you. We will be in touch.</h3>
                        <p>Your enquiry has been recorded and sent to the ASAH team. We will reply to the email address you provided to understand the context and suggest a useful next step.</p>
                        <div class="as-empty__actions">
                            <a href="{{ route('courses.index') }}" wire:navigate class="as-btn as-btn--primary">Explore AI training</a>
                            <a href="{{ route('past-trainings.index') }}" wire:navigate class="as-btn as-btn--secondary">Read real stories</a>
                        </div>
                    </div>
                @else
                    @if ($errors->any())
                        <div class="as-form__error-summary" role="alert" tabindex="-1">
                            <strong>Please check the form.</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('for-teams.store') }}" class="as-form">
                        @csrf

                        <div class="as-form__grid">
                            <div class="as-field">
                                <label for="name" class="as-label">Your name <span class="as-required" aria-hidden="true">*</span></label>
                                <input id="name" name="name" type="text" class="as-input @error('name') is-invalid @enderror" value="{{ old('name') }}" autocomplete="name" required @error('name') aria-describedby="name-error" aria-invalid="true" @enderror>
                                @error('name')<span class="as-error" id="name-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="as-field">
                                <label for="email" class="as-label">Work email <span class="as-required" aria-hidden="true">*</span></label>
                                <input id="email" name="email" type="email" class="as-input @error('email') is-invalid @enderror" value="{{ old('email') }}" autocomplete="email" required @error('email') aria-describedby="email-error" aria-invalid="true" @enderror>
                                @error('email')<span class="as-error" id="email-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="as-field">
                                <label for="organisation" class="as-label">Organisation</label>
                                <input id="organisation" name="organisation" type="text" class="as-input @error('organisation') is-invalid @enderror" value="{{ old('organisation') }}" autocomplete="organization" @error('organisation') aria-describedby="organisation-error" aria-invalid="true" @enderror>
                                @error('organisation')<span class="as-error" id="organisation-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="as-field">
                                <label for="team_size" class="as-label">Team size</label>
                                <select id="team_size" name="team_size" class="as-select @error('team_size') is-invalid @enderror" @error('team_size') aria-describedby="team-size-error" aria-invalid="true" @enderror>
                                    <option value="">Select a range</option>
                                    @foreach (['1-5', '6-15', '16-40', '41-100', '100+'] as $size)
                                        <option value="{{ $size }}" @selected(old('team_size') === $size)>{{ $size }} people</option>
                                    @endforeach
                                </select>
                                @error('team_size')<span class="as-error" id="team-size-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="as-field as-field--full">
                                <label for="work_challenge" class="as-label">What work would you like the team to get better at? <span class="as-required" aria-hidden="true">*</span></label>
                                <textarea id="work_challenge" name="work_challenge" class="as-textarea @error('work_challenge') is-invalid @enderror" required @error('work_challenge') aria-describedby="work-challenge-error" aria-invalid="true" @enderror>{{ old('work_challenge') }}</textarea>
                                <span class="as-help">For example: inconsistent report quality, slow research, uneven adoption of tools, or a workflow that needs a shared standard.</span>
                                @error('work_challenge')<span class="as-error" id="work-challenge-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="as-field">
                                <label for="preferred_format" class="as-label">Preferred format</label>
                                <select id="preferred_format" name="preferred_format" class="as-select @error('preferred_format') is-invalid @enderror" @error('preferred_format') aria-describedby="format-error" aria-invalid="true" @enderror>
                                    <option value="">No preference yet</option>
                                    <option value="online" @selected(old('preferred_format') === 'online')>Online</option>
                                    <option value="in_person" @selected(old('preferred_format') === 'in_person')>In person</option>
                                    <option value="either" @selected(old('preferred_format') === 'either')>Either</option>
                                </select>
                                @error('preferred_format')<span class="as-error" id="format-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="as-field">
                                <label for="timing" class="as-label">Preferred timing</label>
                                <input id="timing" name="timing" type="text" class="as-input @error('timing') is-invalid @enderror" value="{{ old('timing') }}" placeholder="For example: Q1 next year, or a specific month" @error('timing') aria-describedby="timing-error" aria-invalid="true" @enderror>
                                @error('timing')<span class="as-error" id="timing-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="as-field as-field--full" aria-hidden="true" style="position: absolute; left: -9999px;">
                                <label for="website">Website</label>
                                <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="as-field as-field--full">
                                <label class="as-checkbox" for="consent">
                                    <input id="consent" name="consent" type="checkbox" value="1" @checked(old('consent')) required @error('consent') aria-describedby="consent-error" aria-invalid="true" @enderror>
                                    <span>I agree that ASAH may use these details to respond to my enquiry, as described in the <a href="{{ route('privacy') }}">privacy notice</a>. I understand that no confidential information should be included.</span>
                                </label>
                                @error('consent')<span class="as-error" id="consent-error">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div>
                            <button type="submit" class="as-btn as-btn--primary as-btn--lg">Send enquiry <x-ui.icon name="arrow-right" :size="16" /></button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </section>

    <section class="as-section as-section--surface" aria-labelledby="team-faq-title">
        <div class="as-container as-faq-layout">
            <div data-reveal>
                <p class="as-eyebrow">Practical questions</p>
                <h2 id="team-faq-title">How a team session comes together.</h2>
                <p class="as-prose as-mt-5">We will not promise a timeline, a price or a scope before we understand the work. A short conversation usually makes the next step clear.</p>
            </div>
            <div class="as-faq" data-reveal data-reveal-delay="60">
                <details open>
                    <summary>How long does it take to arrange a session?</summary>
                    <p>It depends on scope and scheduling. After the first conversation, we will confirm what is realistic rather than promising a date we cannot hold.</p>
                </details>
                <details>
                    <summary>Can the session be customised?</summary>
                    <p>Yes. The exercises, examples and emphasis are shaped around your roles and work challenges. We confirm the scope with you before delivery.</p>
                </details>
                <details>
                    <summary>Do participants need prior AI experience?</summary>
                    <p>No. We can accommodate mixed confidence levels, and the session can include a shared foundation before moving into role-specific practice.</p>
                </details>
                <details>
                    <summary>How is pricing handled?</summary>
                    <p>Pricing follows the confirmed scope, format and group size. We will explain the basis clearly before you commit.</p>
                </details>
            </div>
        </div>
    </section>

    <section class="as-closing">
        <div class="as-container as-closing__inner">
            <div data-reveal>
                <p class="as-eyebrow as-eyebrow--light">A shared next step</p>
                <h2>Better work becomes a habit when a team learns together.</h2>
                <p class="as-closing__copy as-mt-5">Bring the challenge, the context and the people. We will bring a practical way to move the work forward.</p>
                <div class="as-closing__actions">
                    <a href="#enquiry" class="as-btn as-btn--light as-btn--lg">Start a conversation <x-ui.icon name="arrow-right" :size="16" /></a>
                    <a href="{{ route('courses.index') }}" wire:navigate class="as-btn as-btn--outline-light as-btn--lg">Explore AI training</a>
                </div>
            </div>
            <x-brand.logo variant="reverse" alt="Asah" class="as-closing__mark" />
        </div>
    </section>

    @if ($errors->any())
        <script>
            document.getElementById('enquiry')?.scrollIntoView();
            document.querySelector('.as-form__error-summary')?.focus({ preventScroll: true });
        </script>
    @endif
@endsection
