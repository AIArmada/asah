<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Support\EventPresenter;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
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
        $events = EventPresenter::cardQuery()
            ->orderBy('title')
            ->orderBy('id')
            ->get();

        $totalCourses = $events->count();
        $courses = collect();
        $categoryCounts = [];
        $categories = [];
        $levels = [];

        foreach ($events as $event) {
            $course = new EventPresenter($event);
            $category = $course->category();
            $level = $course->levelLabel();
            $categoryKey = $category ?? 'Other';

            $categoryCounts[$categoryKey] = ($categoryCounts[$categoryKey] ?? 0) + 1;

            if ($category !== null) {
                $categories[$category] = $category;
            }

            if ($level !== '') {
                $levels[$level] = $level;
            }

            if (($this->category === '' || $this->category === $category)
                && ($this->level === '' || $this->level === $level)) {
                $courses->push($course);
            }
        }

        $categories = collect(array_values($categories))->sort()->values();
        $levels = collect(array_values($levels))->sort()->values();

        $events = new EloquentCollection(
            $courses->map(fn (EventPresenter $course) => $course->event)->all(),
        );
        $events->load(['occurrences' => EventPresenter::constrainCardOccurrences(...)]);

        return view('livewire.course-catalog', compact(
            'courses',
            'categories',
            'categoryCounts',
            'levels',
            'totalCourses',
        ))->layout('layouts.app', [
            'title' => 'AI Training | Asah',
            'metaDescription' => 'Practical AI training built around work worth improving. Explore ASAH programmes, choose a session or discuss training for your team.',
        ]);
    }
}
