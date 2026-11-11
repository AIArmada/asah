@extends('layouts.app')

@push('head')
<link rel="stylesheet" href="{{ asset('assets/play-lab/cube-scoped.css') }}">
@endpush

@section('content')
<div class="as-playlab-app as-playlab-app--cube" data-asah-playlab="cube" id="as-playlab-root">
    <div class="as-container">
        <nav class="as-playlab-crumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><a href="{{ route('play-lab') }}">Play Lab</a><span aria-hidden="true">/</span><span aria-current="page">Cube Shift</span></nav>
    </div>
    
<div class="app">

<div class="main">
<section class="side intro"><div class="eyebrow">THE PLAYGROUND</div><h1>GET<br><em>SHARP.</em></h1><p>No lessons. No lectures. Just six colours, one beautiful puzzle, and that irresistible urge to try <i>one more time.</i></p><div class="hook">Twist it. Crack it. Beat your time.</div><div class="brand-colors"><i style="background:#fff"></i><i style="background:#ffdf30"></i><i style="background:#f22d45"></i><i style="background:#ff8b20"></i><i style="background:#1675fa"></i><i style="background:#13c561"></i></div><button type="button" class="as-playlab-sound" id="soundBtn" aria-label="Toggle game sound">◖)) <span id="soundLabel">SOUND ON</span></button><div class="levels"><div class="levels-kicker">PICK YOUR CHALLENGE</div><div id="levelList" class="level-list"></div></div><p class="intro-footer">The perfect little distraction for your hands and your brain. Inspired by the timeless challenge of twisty puzzles.</p></section>
<section class="stage-wrap"><div class="stage" id="stage" aria-label="Interactive 3D puzzle cube. Drag a coloured square to turn a layer. Drag empty space to rotate the view."><div class="orbit"></div><div class="orbit two"></div><div class="ticks"></div><div class="coord" id="coord">SHARPENING IN PROGRESS / 00</div><div id="cubeRotator" class="cube-rotator"></div><div class="flare" id="flare"></div><div class="stage-caption"><span>⟲ DRAG THE AIR TO ORBIT</span><b>✦</b><span>SWIPE A TILE TO TWIST</span></div><div id="overlay" class="overlay" aria-live="polite"></div></div><div class="mobile-controls">Swipe a tile to twist · Drag outside cube to rotate</div></section>
<aside class="side right"><div class="panel"><div class="panel-title"><span>YOUR RUN</span><span class="spark" id="runType">LEVEL 01 / 06</span></div><div class="score-row"><div class="metric"><span>TIME</span><strong id="timer">00:00.0</strong></div><div class="metric"><span>MOVES</span><strong id="moves">00</strong></div><div class="metric"><span>BEST TIME</span><strong class="gold" id="best">—</strong></div><div class="metric"><span>ALIGNED</span><strong id="solved">0 / 6</strong></div></div><div id="faceProgress" class="progress-track face-progress" aria-label="Six colour faces aligned"></div><div id="levelProgress" class="progress-track"></div><div class="level-info"><strong id="levelName">FIRST LIGHT</strong><span id="scrambleInfo">2×2 · 3 turns to scramble</span></div></div><div class="panel"><div class="panel-title">MAKE YOUR MOVE <span class="spark">↻</span></div><div class="mode-switch"><button class="active" data-dir="1">CLOCKWISE</button><button data-dir="-1">REVERSE ↶</button></div><div class="notation" id="notation"><button data-face="U">U</button><button data-face="D">D</button><button data-face="L">L</button><button data-face="R">R</button><button data-face="F">F</button><button data-face="B">B</button></div><div class="turn-note">Tap a face letter to rotate that side. Or use your keyboard: <span class="legend-key">R</span> <span class="legend-key">U</span> <span class="legend-key">F</span> ... Hold <span class="legend-key">⇧</span> to reverse.</div></div><div class="panel"><div class="panel-title">TOOLS / NOT CHEATS <span class="spark">✧</span></div><div class="buttons"><button class="btn primary" id="scrambleBtn">↻ &nbsp; NEW MIX</button><button class="btn subtle" id="hintBtn">✧ &nbsp; HINT</button><button class="btn" id="undoBtn">↶ &nbsp; UNDO</button><button class="btn" id="resetViewBtn">◎ &nbsp; RESET VIEW</button></div><div class="hint" id="hintText"></div></div><div class="tip-card"><span class="tip-icon">✦</span><div><b>Here's the secret:</b> You don't have to know how to solve it. Start turning. Notice what changes. Try again. <b>That's ASAH.</b></div></div></aside>
</div></div><div class="toast" id="toast" role="status"></div>

    @include('play-lab.partials.switcher', ['currentGame' => 'cube'])
</div>
@endsection

@push('scripts')
<script defer src="{{ asset('assets/play-lab/cube.js') }}"></script>
<script defer src="{{ asset('assets/play-lab/integration.js') }}"></script>
@endpush
