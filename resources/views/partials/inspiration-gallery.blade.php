<section class="as-inspiration" aria-labelledby="inspiration-title">
    <div class="as-container">
        <div class="as-inspiration__intro" data-reveal>
            <div>
                <p class="as-d-eyebrow">And what else?</p>
                <h2 id="inspiration-title">A little curiosity can lead <em>somewhere unexpected.</em></h2>
            </div>
            <p>One experiment might lead to another. A lesson becomes a game. A sketch becomes a 3D model. A repeated task becomes a useful assistant. There's no single way to be creative with AI.</p>
        </div>
        @php
            $inspirations = [
                ['name' => 'Your business, reimagined', 'subject' => 'A clearer picture of your numbers', 'image' => 'project-local-business'],
                ['name' => 'Build the thing', 'subject' => 'A product concept in three dimensions', 'image' => 'project-composite-3d'],
                ['name' => 'Stories in motion', 'subject' => 'An idea for the big screen', 'image' => 'project-video'],
                ['name' => 'Helpful connections', 'subject' => 'A workflow worth simplifying', 'image' => 'project-workflow-team'],
                ['name' => 'Worlds you can explore', 'subject' => 'An imaginary place made visible', 'image' => 'scene-imaginative-garden'],
                ['name' => 'Made to play', 'subject' => 'An interactive game world', 'image' => 'project-game-creator'],
                ['name' => 'Find your sound', 'subject' => 'The first notes of something original', 'image' => 'project-music-alt'],
                ['name' => 'Start something online', 'subject' => 'Your idea on a real website', 'image' => 'project-ecommerce'],
                ['name' => 'Build a smarter tool', 'subject' => 'Intelligent software and connected systems', 'image' => 'project-code-workflow'],
                ['name' => 'From screen to world', 'subject' => 'Making and testing physical prototypes', 'image' => 'scene-physical-prototyping'],
            ];
        @endphp
        <div class="as-inspiration__rail" aria-label="More creative AI possibilities">
            @foreach ($inspirations as $idea)
                <a href="{{ route('courses.index') }}" wire:navigate class="as-inspiration__tile" data-reveal data-reveal-delay="{{ ($loop->index % 5) * 35 }}">
                    <span class="as-inspiration__image"><img src="{{ asset('images/asah-v2/'.$idea['image'].'.jpg') }}" alt="" loading="lazy" decoding="async"></span>
                    <span class="as-inspiration__category">{{ $idea['name'] }}</span>
                    <strong>{{ $idea['subject'] }}</strong>
                    <span class="as-inspiration__arrow" aria-hidden="true">↗</span>
                </a>
            @endforeach
        </div>
        <p class="as-inspiration__footnote">Illustrative possibilities to spark your ideas; what you produce will depend on your tools, training and practice.</p>
    </div>
</section>