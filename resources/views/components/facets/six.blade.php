@props(['labelled' => true])

@php
    $facets = [
        ['key' => 'blue', 'icon' => 'think', 'label' => 'Think', 'hint' => 'Frame the question before reaching for a tool.'],
        ['key' => 'yellow', 'icon' => 'research', 'label' => 'Research', 'hint' => 'Find, verify and organise useful information.'],
        ['key' => 'orange', 'icon' => 'create', 'label' => 'Create', 'hint' => 'Turn a blank page into a first useful draft.'],
        ['key' => 'green', 'icon' => 'analyse', 'label' => 'Analyse', 'hint' => 'Look for patterns, gaps and what the data supports.'],
        ['key' => 'red', 'icon' => 'decide', 'label' => 'Decide', 'hint' => 'Weigh the evidence and keep human judgement in charge.'],
        ['key' => 'white', 'icon' => 'apply', 'label' => 'Apply', 'hint' => 'Put the learning to work on something real.'],
    ];
@endphp

<div class="as-facets" @if (! $labelled) aria-hidden="true" @endif>
    @foreach ($facets as $facet)
        <div class="as-facet as-facet--{{ $facet['key'] }}">
            <span class="as-facet__tile" aria-hidden="true"></span>
            @if ($labelled)
                <span class="as-facet__head">
                    <x-ui.icon :name="$facet['icon']" :size="18" class="as-facet__icon" />
                    <span class="as-facet__label">{{ $facet['label'] }}</span>
                </span>
                <span class="as-facet__hint">{{ $facet['hint'] }}</span>
            @endif
        </div>
    @endforeach
</div>
