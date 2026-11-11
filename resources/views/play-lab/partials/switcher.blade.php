<nav class="as-playlab-switcher as-container" aria-label="Choose another game">
    <div class="as-playlab-switcher__head">
        <div><p class="as-eyebrow">ASAH Play Lab</p><h2>One more puzzle?</h2></div>
        <a href="{{ route('play-lab') }}" class="as-text-link">Explore all four <span aria-hidden="true">↗</span></a>
    </div>
    <div class="as-playlab-switcher__grid">
        @foreach ([
            ['id' => 'cube', 'name' => 'Cube Shift', 'no' => '01', 'note' => 'Twist', 'color' => 'blue'],
            ['id' => 'prism', 'name' => 'Prism', 'no' => '02', 'note' => 'Reflect', 'color' => 'yellow'],
            ['id' => 'shadow', 'name' => 'Shadow', 'no' => '03', 'note' => 'Discover', 'color' => 'red'],
            ['id' => 'fold', 'name' => 'Fold', 'no' => '04', 'note' => 'Transform', 'color' => 'green'],
        ] as $game)
            <a class="as-playlab-switcher__item as-playlab-switcher__item--{{ $game['color'] }} {{ $currentGame === $game['id'] ? 'is-active' : '' }}"
               href="{{ route('play-lab.' . $game['id']) }}" data-progress-game="{{ $game['id'] }}"
               @if($currentGame === $game['id']) aria-current="page" @endif>
                <small>{{ $game['no'] }} / {{ $game['note'] }}</small><strong>{{ $game['name'] }}</strong>
                <span data-progress-text>Not yet played</span>
            </a>
        @endforeach
    </div>
</nav>
