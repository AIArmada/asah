@extends('layouts.app')

@section('content')
    <section class="as-page-hero">
        <div class="as-container as-container--reading">
            <p class="as-eyebrow">Privacy</p>
            <h1>How we handle your information.</h1>
            <p class="as-lead as-mt-5">This notice explains what we collect when you contact ASAH about training, why we collect it and how you can ask us to remove it.</p>
            <p class="as-help as-mt-5">Last updated: 11 November 2026</p>
        </div>
    </section>

    <section class="as-section">
        <div class="as-container as-container--reading">
            <div class="as-prose">
                <h2>What we collect</h2>
                <p>When you send a team training enquiry, we ask for your name, work email, organisation, team size, the work challenge you want to improve, your preferred format, any timing you choose to share and the time you gave consent. We also record that the enquiry came from the team training page.</p>
                <p>We do not ask for confidential business information, personal data about other people or sensitive work samples. Please do not include them in the work challenge field.</p>

                <h2>Why we use it</h2>
                <p>We use the information to understand your enquiry, reply to you, decide whether ASAH is a sensible fit and plan a possible session. We do not add you to a marketing list or send unrelated updates without a separate, clear opt-in.</p>

                <h2>Who can see it</h2>
                <p>Access is limited to the ASAH team members who need to respond to the enquiry. We use service providers for website hosting, email delivery and data storage. We do not sell personal information or share it for advertising.</p>

                <h2>How long we keep it</h2>
                <p>We keep enquiry details while the conversation is active and for a reasonable period afterwards so we can follow up on a genuine request. You can ask us to delete your enquiry at any time by emailing <a href="mailto:{{ config('services.asah.contact_email') }}">{{ config('services.asah.contact_email') }}</a>.</p>

                <h2>Cookies and security</h2>
                <p>This site uses essential cookies for form security and session handling. We do not run advertising trackers. Payment details are handled by our payment provider, CHIP; ASAH does not store card details.</p>

                <h2>Your choices</h2>
                <p>You can ask what we hold about you, request a correction or ask us to delete it. Email <a href="mailto:{{ config('services.asah.contact_email') }}">{{ config('services.asah.contact_email') }}</a> and we will respond within a reasonable period.</p>

                <h2>Contact</h2>
                <p>Questions about this notice or a specific enquiry can be sent to <a href="mailto:{{ config('services.asah.contact_email') }}">{{ config('services.asah.contact_email') }}</a>.</p>
            </div>
        </div>
    </section>
@endsection
