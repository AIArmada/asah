<?php

declare(strict_types=1);

namespace App\Livewire;

use AIArmada\Events\Models\Event;
use App\Support\EventPresenter;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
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
        /** @var LengthAwarePaginator<int, Event> $events */
        $events = EventPresenter::activeQuery()
            ->with(['occurrences' => fn ($query) => $query
                ->where('status', 'scheduled')
                ->where('starts_at', '>', now())
                ->with('ticketTypes')
                ->orderBy('starts_at')])
            ->when($this->search, function (Builder $query): void {
                $search = '%'.mb_strtolower($this->search).'%';

                $query->where(function (Builder $query) use ($search): void {
                    $query
                        ->whereRaw('LOWER(title) LIKE ?', [$search])
                        ->orWhereRaw('LOWER(summary) LIKE ?', [$search]);
                });
            })
            ->when($this->category, fn ($query) => $query->where('metadata->category', $this->category))
            ->when($this->mode, fn ($query) => $query->whereHas('occurrences', fn ($query) => $query
                ->where('status', 'scheduled')
                ->where('starts_at', '>', now())
                ->where('metadata->mode', $this->mode)))
            ->orderBy('title')
            ->paginate(9);

        $courses = $events->through(fn (Event $event): EventPresenter => new EventPresenter($event));

        $categoryExpression = DB::connection()->getDriverName() === 'pgsql'
            ? "metadata->>'category'"
            : "json_extract(metadata, '$.category')";

        $categories = EventPresenter::activeQuery()
            ->whereNotNull('metadata->category')
            ->selectRaw("{$categoryExpression} as category")
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->filter(fn (mixed $category): bool => is_string($category) && $category !== '')
            ->values();

        return view('livewire.course-catalog', compact('courses', 'categories'))
            ->layout('layouts.app', ['title' => 'AI Training | Asah']);
    }
}
