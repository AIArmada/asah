<?php

declare(strict_types=1);

namespace App\Livewire;

use AIArmada\Events\Features\Catalog\Models\Event;
use App\Support\EventPresenter;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Url;
use Livewire\Component;

class CourseCatalog extends Component
{
    #[Url(as: 'category')]
    public string $category = '';

    #[Url(as: 'level')]
    public string $level = '';

    public function clearFilters(): void
    {
        $this->category = '';
        $this->level = '';
    }

    public function render(): View
    {
        $allCourses = EventPresenter::activeQuery()
            ->orderBy('title')
            ->get()
            ->map(fn (Event $event): EventPresenter => new EventPresenter($event));

        $categories = $allCourses
            ->map(fn (EventPresenter $course): ?string => $course->category())
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $categoryCounts = $allCourses
            ->groupBy(fn (EventPresenter $course): string => $course->category() ?: 'Other')
            ->map(fn (Collection $group): int => $group->count());

        $levels = $allCourses
            ->map(fn (EventPresenter $course): string => $course->levelLabel())
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $courses = $allCourses
            ->when($this->category !== '', fn (Collection $collection): Collection => $collection->filter(
                fn (EventPresenter $course): bool => $course->category() === $this->category,
            ))
            ->when($this->level !== '', fn (Collection $collection): Collection => $collection->filter(
                fn (EventPresenter $course): bool => $course->levelLabel() === $this->level,
            ))
            ->values();

        $events = new \Illuminate\Database\Eloquent\Collection(
            $courses->map(fn (EventPresenter $course): Event => $course->event)->all(),
        );
        $events->load(['occurrences' => fn ($query) => $query
            ->where('status', 'scheduled')
            ->where('starts_at', '>', now())
            ->with('ticketTypes')
            ->orderBy('starts_at')]);

        return view('livewire.course-catalog', compact(
            'courses',
            'categories',
            'categoryCounts',
            'levels',
            'allCourses',
        ))->layout('layouts.app', [
            'title' => 'AI Training | Asah',
            'metaDescription' => 'Practical AI training built around work worth improving. Explore ASAH programmes, choose a session or discuss training for your team.',
        ]);
    }
}
