@extends('layouts.app')

@push('head')
<link rel="stylesheet" href="{{ asset('assets/play-lab/lab-scoped.css') }}">
@endpush

@section('content')
<div class="as-playlab-app as-playlab-app--shadow" data-asah-playlab="shadow" id="as-playlab-root">
    <div class="as-container">
        <nav class="as-playlab-crumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><a href="{{ route('play-lab') }}">Play Lab</a><span aria-hidden="true">/</span><span aria-current="page">Shadow</span></nav>
    </div>
    <div class="app"><div class="container game-layout">
 <section class="side intro"><p class="eyebrow">Perspective mechanics · Experience 03</p><h1>SHADOW<br><em>Find the form.</em></h1><p class="lead">A mysterious three-dimensional object casts a shadow. Rotate it until its silhouette matches the golden outline. The moment it clicks is magic.</p><div class="accent-line"></div><div class="stats"><div class="stat"><small>Time</small><b id="time">00:00.0</b></div><div class="stat"><small>Moves</small><b id="moves">00</b></div><div class="stat"><small>Hints</small><b id="hints">0</b></div><div class="stat"><small>Best</small><b id="best">—</b></div></div><div class="actions"><a class="btn ghost" href="{{ route('play-lab') }}">← All games</a><a class="btn ghost" href="{{ route('play-lab.cube') }}">Cube Shift ↗</a></div></section>
 <section class="stage-wrap"><canvas id="stage" class="stage" aria-label="Interactive SHADOW puzzle canvas" tabindex="0"></canvas><div class="stage-caption"><span id="chapter">The Arrow</span><span><span id="current">1 / 5</span> · <span id="aligned">MAKE A MOVE</span></span></div><div class="success" id="success" role="dialog" aria-modal="true" aria-labelledby="wonHeading"><div class="success-card"><p class="eyebrow" style="justify-content:center">FULLY SHARPENED</p><h2 id="wonHeading">SO <em>SHARP.</em></h2><p id="wonSub">You did it.</p><p style="font-size:32px;font-family:monospace;color:#fff" id="wonTime">00:00.0</p><p id="wonMoves"></p><button class="btn gold" id="nextBtn">Next challenge →</button><a class="btn ghost" href="{{ route('play-lab') }}">The Play Lab</a></div></div></section>
 <section class="side"><div class="panel"><p class="eyebrow">Select your level</p><div id="levelButtons" class="level-row"><button data-l="0" aria-label="Level 1: The Arrow">01</button><button data-l="1" aria-label="Level 2: The Key">02</button><button data-l="2" aria-label="Level 3: The Star">03</button><button data-l="3" aria-label="Level 4: Butterfly">04</button><button data-l="4" aria-label="Level 5: The A">05</button></div><div class="hint" id="hintText" aria-live="polite"></div><div id="directionBtns" class="choice-row" style="margin-bottom:14px"><button class="btn mini" data-turn="-1,0" aria-label="Rotate left">←</button><button class="btn mini" data-turn="0,-1" aria-label="Tilt up">↑</button><button class="btn mini" data-turn="0,1" aria-label="Tilt down">↓</button><button class="btn mini" data-turn="1,0" aria-label="Rotate right">→</button></div><div class="actions"><button id="hintBtn" class="btn">✧ Hint</button><button id="resetBtn" class="btn">↻ Reset</button></div></div><div class="panel"><h3>Shadow alignment</h3><p>Rotate the coloured object. Watch the black shadow change on the white screen. Align it with the fixed golden contour.</p><div style="height:9px;border-radius:8px;background:#26395d;overflow:hidden;margin:15px 0"><i id="meter" style="display:block;height:100%;width:0;background:linear-gradient(90deg,#277eff,#ffe12e)"></i></div><p style="display:flex;justify-content:space-between"><span>Match quality</span><b id="match">0%</b></p><p>Drag, use the arrow keys, or the directional controls.</p></div></section>
 </div></div>
    @include('play-lab.partials.switcher', ['currentGame' => 'shadow'])
</div>
@endsection

@push('scripts')
<script defer src="{{ asset('assets/play-lab/common.js') }}"></script>
<script type="module" src="{{ asset('assets/play-lab/shadow.js') }}"></script>
<script defer src="{{ asset('assets/play-lab/integration.js') }}"></script>
@endpush
