@extends('layouts.app')

@push('head')
<link rel="stylesheet" href="{{ asset('assets/play-lab/lab-scoped.css') }}">
@endpush

@section('content')
<div class="as-playlab-app as-playlab-app--fold" data-asah-playlab="fold" id="as-playlab-root">
    <div class="as-container">
        <nav class="as-playlab-crumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><a href="{{ route('play-lab') }}">Play Lab</a><span aria-hidden="true">/</span><span aria-current="page">Fold</span></nav>
    </div>
    <div class="app"><div class="container game-layout">
 <section class="side intro"><p class="eyebrow">Geometry mechanics · Experience 04</p><h1>FOLD<br><em>Make it real.</em></h1><p class="lead">Six coloured faces connected by real hinges. Start with a flat pattern. Discover how a two-dimensional net becomes a perfect three-dimensional cube.</p><div class="accent-line"></div><div class="stats"><div class="stat"><small>Time</small><b id="time">00:00.0</b></div><div class="stat"><small>Moves</small><b id="moves">00</b></div><div class="stat"><small>Hints</small><b id="hints">0</b></div><div class="stat"><small>Best</small><b id="best">—</b></div></div><div class="actions"><a class="btn ghost" href="{{ route('play-lab') }}">← All games</a><a class="btn ghost" href="{{ route('play-lab.cube') }}">Cube Shift ↗</a></div></section>
 <section class="stage-wrap"><canvas id="stage" class="stage" aria-label="Interactive FOLD puzzle canvas" tabindex="0"></canvas><div class="stage-caption"><span id="chapter">Flat Pack</span><span><span id="current">1 / 4</span> · <span id="aligned">MAKE A MOVE</span></span></div><div class="success" id="success" role="dialog" aria-modal="true" aria-labelledby="wonHeading"><div class="success-card"><p class="eyebrow" style="justify-content:center">FULLY SHARPENED</p><h2 id="wonHeading">SO <em>SHARP.</em></h2><p id="wonSub">You did it.</p><p style="font-size:32px;font-family:monospace;color:#fff" id="wonTime">00:00.0</p><p id="wonMoves"></p><button class="btn gold" id="nextBtn">Next challenge →</button><a class="btn ghost" href="{{ route('play-lab') }}">The Play Lab</a></div></div></section>
 <section class="side"><div class="panel"><p class="eyebrow">Select your level</p><div id="levelButtons" class="level-row"><button data-l="0" aria-label="Level 1: Flat Pack">01</button><button data-l="1" aria-label="Level 2: Halfway Home">02</button><button data-l="2" aria-label="Level 3: Wrong Way">03</button><button data-l="3" aria-label="Level 4: Precision Run">04</button></div><div class="hint" id="hintText" aria-live="polite"></div><div class="choice-row" id="foldButtons" style="margin-bottom:12px"><button class="btn mini" data-fold="0">N <small data-angle>0°</small></button><button class="btn mini" data-fold="1">S <small data-angle>0°</small></button><button class="btn mini" data-fold="2">E <small data-angle>0°</small></button><button class="btn mini" data-fold="3">W <small data-angle>0°</small></button><button class="btn mini" data-fold="4">Lid <small data-angle>0°</small></button></div><div class="actions"><button id="hintBtn" class="btn">✧ Hint</button><button id="undoBtn" class="btn">Undo</button><button id="resetBtn" class="btn">↻ Reset</button></div></div><div class="panel"><h3>Fold the net</h3><p>Tap each face to fold by 30°. Shift-click (or right-click) to unfold. Drag the background to orbit the structure.</p><p><b>Fully folded:</b> <span id="folded">0 / 5</span></p><p style="font-size:10px;word-break:break-word">Angles: <span id="angles"></span></p><p>The far orange tile is a hinged lid attached to the north face. It must close last, at 90°.</p></div></section>
 </div></div>
    @include('play-lab.partials.switcher', ['currentGame' => 'fold'])
</div>
@endsection

@push('scripts')
<script defer src="{{ asset('assets/play-lab/common.js') }}"></script>
<script type="module" src="{{ asset('assets/play-lab/fold.js') }}"></script>
<script defer src="{{ asset('assets/play-lab/integration.js') }}"></script>
@endpush
