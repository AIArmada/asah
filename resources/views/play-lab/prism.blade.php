@extends('layouts.app')

@push('head')
<link rel="stylesheet" href="{{ asset('assets/play-lab/lab-scoped.css') }}">
@endpush

@section('content')
<div class="as-playlab-app as-playlab-app--prism" data-asah-playlab="prism" id="as-playlab-root">
    <div class="as-container">
        <nav class="as-playlab-crumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><a href="{{ route('play-lab') }}">Play Lab</a><span aria-hidden="true">/</span><span aria-current="page">Prism</span></nav>
    </div>
    <div class="app"><div class="container game-layout">
 <section class="side intro"><p class="eyebrow">Light mechanics · Experience 02</p><h1>PRISM<br><em>Find the light.</em></h1><p class="lead">Tap glass prisms. Change the direction of a live beam. Find the only path from the emitter to the beacon. Every reflection obeys the same rules.</p><div class="accent-line"></div><div class="stats"><div class="stat"><small>Time</small><b id="time">00:00.0</b></div><div class="stat"><small>Moves</small><b id="moves">00</b></div><div class="stat"><small>Hints</small><b id="hints">0</b></div><div class="stat"><small>Best</small><b id="best">—</b></div></div><div class="actions"><a class="btn ghost" href="{{ route('play-lab') }}">← All games</a><a class="btn ghost" href="{{ route('play-lab.cube') }}">Cube Shift ↗</a></div></section>
 <section class="stage-wrap"><canvas id="stage" class="stage" aria-label="Interactive PRISM puzzle canvas" tabindex="0"></canvas><div class="stage-caption"><span id="chapter">First Light</span><span><span id="current">1 / 4</span> · <span id="aligned">MAKE A MOVE</span></span></div><div class="success" id="success" role="dialog" aria-modal="true" aria-labelledby="wonHeading"><div class="success-card"><p class="eyebrow" style="justify-content:center">FULLY SHARPENED</p><h2 id="wonHeading">SO <em>SHARP.</em></h2><p id="wonSub">You did it.</p><p style="font-size:32px;font-family:monospace;color:#fff" id="wonTime">00:00.0</p><p id="wonMoves"></p><button class="btn gold" id="nextBtn">Next challenge →</button><a class="btn ghost" href="{{ route('play-lab') }}">The Play Lab</a></div></div></section>
 <section class="side"><div class="panel"><p class="eyebrow">Select your level</p><div id="levelButtons" class="level-row"><button data-l="0" aria-label="Level 1: First Light">01</button><button data-l="1" aria-label="Level 2: The Detour">02</button><button data-l="2" aria-label="Level 3: Double Back">03</button><button data-l="3" aria-label="Level 4: Sixth Sense">04</button></div><div class="hint" id="hintText" aria-live="polite"></div><div class="actions"><button id="hintBtn" class="btn">✧ Hint</button><button id="resetBtn" class="btn">↻ Restart</button></div></div><div class="panel"><h3>How it works</h3><p>Each prism holds either a / mirror or a \ mirror. Light travels straight until a mirror turns it 90°. Try arrangements until the beam hits the target.</p><p><b>Beam:</b> <span id="beam">0 cells</span></p><p>Hint reveals one prism from a known solution, not the entire path.</p></div></section>
 </div></div>
    @include('play-lab.partials.switcher', ['currentGame' => 'prism'])
</div>
@endsection

@push('scripts')
<script defer src="{{ asset('assets/play-lab/common.js') }}"></script>
<script type="module" src="{{ asset('assets/play-lab/prism.js') }}"></script>
<script defer src="{{ asset('assets/play-lab/integration.js') }}"></script>
@endpush
