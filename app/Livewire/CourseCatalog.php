<?php

namespace App\Livewire;

use App\Models\TrainingCourse;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class CourseCatalog extends Component
{
    use WithPagination;

    public string $search = '';

    public string $mode = '';

    public string $category = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedMode(): void
    {
        $this->resetPage();
    }

    public function updatedCategory(): void
    {
        $this->resetPage();
    }

    public function render(): View
    {
        $courses = TrainingCourse::query()
            ->published()
            ->with(['sessions' => fn ($query) => $query
                ->where('is_active', true)
                ->where('starts_at', '>', now())
                ->orderBy('starts_at')])
            ->when($this->search, fn ($query) => $query->where(function ($query): void {
                $query
                    ->whereRaw('LOWER(title) LIKE ?', ['%'.Str::lower($this->search).'%'])
                    ->orWhereRaw('LOWER(short_description) LIKE ?', ['%'.Str::lower($this->search).'%']);
            }))
            ->when($this->category, fn ($query) => $query->where('category', $this->category))
            ->when($this->mode, fn ($query) => $query->whereHas('sessions', fn ($query) => $query
                ->where('mode', $this->mode)
                ->where('is_active', true)
                ->where('starts_at', '>', now())))
            ->orderByDesc('is_featured')
            ->orderBy('title')
            ->paginate(9);

        $categories = TrainingCourse::query()
            ->published()
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('livewire.course-catalog', compact('courses', 'categories'))
            ->layout('layouts.app', ['title' => 'AI Training | Asah']);
    }
}
