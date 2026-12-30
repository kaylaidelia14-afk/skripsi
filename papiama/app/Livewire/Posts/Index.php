<?php

namespace App\Livewire\Posts;

use App\Services\DummyAnalyticsService;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Postingan')]
class Index extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $format = '';

    #[Url(except: '')]
    public string $categoryId = '';

    #[Url(except: '')]
    public string $hashtagId = '';

    /** 0 = semua waktu; selain itu: diposting dalam N hari terakhir */
    public int $period = 0;

    public string $sortBy = 'score';

    public string $sortDir = 'desc';

    #[Url(except: 'grid')]
    public string $view = 'grid';

    public function updating(string $property): void
    {
        if (in_array($property, ['search', 'format', 'categoryId', 'hashtagId', 'period', 'sortBy'], true)) {
            $this->resetPage();
        }
    }

    public function sort(string $column): void
    {
        $this->sortDir = $this->sortBy === $column && $this->sortDir === 'desc' ? 'asc' : 'desc';
        $this->sortBy = $column;
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'format', 'categoryId', 'hashtagId', 'period', 'sortBy', 'sortDir']);
        $this->resetPage();
    }

    public function render(DummyAnalyticsService $service)
    {
        $items = $service->getEnrichedPosts($this->period ?: 90);

        if ($this->period > 0) {
            $items = $items->where('posted_in_period', true);
        }

        if (trim($this->search) !== '') {
            $q = mb_strtolower(trim($this->search));
            $items = $items->filter(fn (array $p) => str_contains(mb_strtolower($p['caption'] ?? ''), $q));
        }

        if ($this->format !== '') {
            $items = $items->where('format', $this->format);
        }

        if ($this->categoryId === 'none') {
            $items = $items->whereNull('category_id');
        } elseif ($this->categoryId !== '') {
            $items = $items->where('category_id', (int) $this->categoryId);
        }

        if ($this->hashtagId !== '') {
            $hid = (int) $this->hashtagId;
            $items = $items->filter(fn (array $p) => in_array($hid, $p['hashtag_ids'] ?? [], true));
        }

        $sortField = match ($this->sortBy) {
            'posted_at', 'views', 'reach', 'err', 'saves' => $this->sortBy,
            'er' => 'err',
            default => 'score',
        };

        $items = $this->sortDir === 'asc' ? $items->sortBy($sortField) : $items->sortByDesc($sortField);
        $items = $items->values();

        $perPage = $this->view === 'grid' ? 12 : 10;
        $page = $this->getPage();

        return view('livewire.posts.index', [
            'posts' => new LengthAwarePaginator(
                $items->forPage($page, $perPage)->values(),
                $items->count(),
                $perPage,
                $page,
                ['path' => route('posts.index'), 'pageName' => 'page']
            ),
            'categories' => $service->getCategories(),
            'hashtags' => $service->getHashtags()->sortBy('name')->values(),
            'formats' => DummyAnalyticsService::FORMATS,
            'totalMatched' => $items->count(),
        ]);
    }
}
