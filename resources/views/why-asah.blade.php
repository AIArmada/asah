@extends('layouts.app')

@section('content')
    <section class="page-hero">
        <div class="container-shell max-w-[1200px]" data-reveal>
            <p class="eyebrow text-[#e1f16b]">Why Asah exists</p>
            <h1 class="mt-5 max-w-[900px]">Better becomes possible when people keep <em>moving.</em></h1>
            <p class="max-w-[620px]">Asah creates practical AI learning spaces for people who want to understand more, make better work and turn possibility into progress.</p>
        </div>
    </section>

    <section id="why-asah" class="bg-[#dff7f5] py-16 sm:py-24">
        <div class="container-shell grid gap-7 lg:grid-cols-[0.28fr_0.72fr] lg:gap-12" data-reveal>
            <p class="eyebrow text-[#d76542]">The belief</p>
            <div>
                <p class="display-title max-w-[960px] text-4xl leading-[0.95] sm:text-6xl">For people who want to make something <em class="text-[#d76542]">bigger</em> than the old way.</p>
                <p class="mt-7 max-w-[700px] text-sm leading-7 text-[#777a70]">Not because the world needs more output. Because curiosity, hope and courage still matter — especially when we use AI with intention, create outcomes that have not existed before and keep going while the path is still unclear.</p>
                <div class="mt-10 grid max-w-[760px] grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="border-t-2 border-[#d76542] pt-3"><p class="text-sm font-bold">Learn</p><p class="mt-1 text-[10px] uppercase tracking-[0.12em] text-[#777a70]">Stay curious</p></div>
                    <div class="border-t-2 border-[#d76542] pt-3"><p class="text-sm font-bold">Make</p><p class="mt-1 text-[10px] uppercase tracking-[0.12em] text-[#777a70]">Create boldly</p></div>
                    <div class="border-t-2 border-[#d76542] pt-3"><p class="text-sm font-bold">Impact</p><p class="mt-1 text-[10px] uppercase tracking-[0.12em] text-[#777a70]">Make it matter</p></div>
                    <div class="border-t-2 border-[#d76542] pt-3"><p class="text-sm font-bold">Persist</p><p class="mt-1 text-[10px] uppercase tracking-[0.12em] text-[#777a70]">Keep going</p></div>
                </div>
            </div>
        </div>
    </section>

    <section id="spark" class="spark-section">
        <div class="container-shell spark-layout" data-reveal>
            <div>
                <p class="eyebrow text-[#e1f16b]">A small awakening</p>
                <h2 class="spark-title mt-4">Start with a question.<br><em>Leave with a move.</em></h2>
                <p class="spark-copy">You do not need a perfect plan before you begin. Use these prompts to notice what matters, then bring one real question into an Asah session.</p>
            </div>

            <div class="spark-prompts">
                <details class="spark-prompt" open>
                    <summary><span class="spark-prompt__number">01</span><span>What keeps repeating?</span></summary>
                    <div class="spark-prompt__body">
                        Notice one task, handover or decision that comes back every week. Ask: <em>“Where are the repeated steps, and what could I simplify first?”</em>
                    </div>
                </details>
                <details class="spark-prompt">
                    <summary><span class="spark-prompt__number">02</span><span>What would feel lighter?</span></summary>
                    <div class="spark-prompt__body">
                        Imagine the work with 30% less friction — not less care. What would change in the way you prepare, write, research or follow up?
                    </div>
                </details>
                <details class="spark-prompt">
                    <summary><span class="spark-prompt__number">03</span><span>What are you willing to try?</span></summary>
                    <div class="spark-prompt__body">
                        Choose one small experiment you can test this week. Progress becomes real when an idea leaves the page and enters the work.
                    </div>
                </details>
            </div>
        </div>
    </section>

    <section id="formats" class="bg-[#d76542] py-16 sm:py-20">
        <div class="container-shell grid gap-8 lg:grid-cols-[0.7fr_1.3fr] lg:items-end lg:gap-16" data-reveal>
            <div class="text-white">
                <p class="eyebrow text-[#e1f16b]">Choose your format</p>
                <h2 class="display-title mt-4 text-5xl leading-[0.92] sm:text-6xl">A space that gets you <em>moving.</em></h2>
                <p class="mt-5 max-w-[370px] text-sm leading-7 text-white/75">Two ways to experience AI training. One intention: arrive curious, leave with a new possibility.</p>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <a href="{{ route('courses.index') }}" wire:navigate class="group border border-[#14243e]/10 bg-[#2c5be7] p-6 text-white transition hover:-translate-y-1 hover:bg-[#2450d0]" data-reveal data-reveal-delay="80">
                    <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#e1f16b]">01 / Online</span>
                    <h3 class="display-title mt-16 text-4xl leading-none">From your own<br>space.</h3>
                    <p class="mt-5 text-xs leading-6 text-white/55">Focused, flexible and hands-on through a guided online session.</p>
                    <span class="mt-8 block text-[10px] font-bold uppercase tracking-[0.15em] text-[#e1f16b]">View online sessions ↗</span>
                </a>
                <a href="{{ route('courses.index') }}" wire:navigate class="group border border-[#151714]/15 bg-[#e1f16b] p-6 text-[#151714] transition hover:-translate-y-1 hover:bg-white" data-reveal data-reveal-delay="160">
                    <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#d76542]">02 / In person</span>
                    <h3 class="display-title mt-16 text-4xl leading-none">In a room<br>with people.</h3>
                    <p class="mt-5 text-xs leading-6 text-[#151714]/60">Bring real questions, sit together and build momentum in the same room.</p>
                    <span class="mt-8 block text-[10px] font-bold uppercase tracking-[0.15em] text-[#d76542]">View in-person sessions ↗</span>
                </a>
            </div>
        </div>
    </section>

    <section id="how-it-works" class="dark-panel">
        <div class="container-shell method-grid" data-reveal>
            <div>
                <p class="eyebrow text-[#e1f16b]">The method</p>
                <h2 class="method-title mt-4">From curiosity to <em>change.</em></h2>
                <p class="method-copy">AI is not a replacement for human intention. It becomes more meaningful when we know what to move, what to test and how to keep learning.</p>
            </div>
            <div class="method-list">
                <div class="method-item">
                    <div class="method-item__number">01</div>
                    <div><h3>Start with intention</h3><p>Choose a topic, date and format — online or in person — that gives you room to move.</p></div>
                </div>
                <div class="method-item">
                    <div class="method-item__number">02</div>
                    <div><h3>Make it matter</h3><p>Bring one idea, question or repetitive task you want to make better and more meaningful.</p></div>
                </div>
                <div class="method-item">
                    <div class="method-item__number">03</div>
                    <div><h3>Keep going</h3><p>Leave with a framework, prompts and a next step for creating an outcome you can feel.</p></div>
                </div>
                <div class="method-item">
                    <div class="method-item__number">04</div>
                    <div><h3>Make it real</h3><p>Test one step at work, notice what changes and build momentum from there.</p></div>
                </div>
            </div>
        </div>
    </section>

    <section class="lime-cta">
        <div class="container-shell flex flex-col items-start justify-between gap-8 sm:flex-row sm:items-end" data-reveal>
            <div><p class="eyebrow text-[#d76542]">Ready to move?</p><h2 class="mt-4">Find the AI training that fits.</h2></div>
            <a href="{{ route('courses.index') }}" wire:navigate class="button-dark">Browse AI training <span aria-hidden="true">↗</span></a>
        </div>
    </section>
@endsection
