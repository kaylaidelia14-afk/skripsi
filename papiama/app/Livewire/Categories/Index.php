<?php

namespace App\Livewire\Categories;

use App\Services\DummyAnalyticsService;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Kategori')]
class Index extends Component
{
    public bool $showModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $color = '#E4572E';

    public string $keywords = '';

    public ?string $toastMessage = null;

    /** @var array<int, array{title: string, current: ?string, suggested: ?string}> */
    public array $reclassifyResult = [];

    public function openCreate(): void
    {
        $this->reset(['editingId', 'name', 'keywords']);
        $this->color = '#E4572E';
        $this->resetValidation();
        $this->showModal = true;
    }

    public function openEdit(int $id, DummyAnalyticsService $service): void
    {
        $cat = $service->getCategories()->firstWhere('id', $id);
        if (! $cat) {
            return;
        }

        $this->editingId = $id;
        $this->name = $cat['name'];
        $this->color = $cat['color'];
        $this->keywords = implode(', ', $cat['keywords'] ?? []);
        $this->resetValidation();
        $this->showModal = true;
    }

    public function save(DummyAnalyticsService $service): void
    {
        $this->validate([
            'name' => 'required|string|max:50',
            'color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'keywords' => 'required|string',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'color.regex' => 'Warna harus format hex, mis. #E4572E.',
            'keywords.required' => 'Isi minimal satu kata kunci / hashtag.',
        ]);

        $keywords = collect(explode(',', $this->keywords))
            ->map(fn ($k) => mb_strtolower(ltrim(trim($k), '#')))
            ->filter()->unique()->values()->all();

        $categories = $service->getCategories();

        if ($this->editingId) {
            $categories = $categories->map(fn (array $c) => (int) $c['id'] === $this->editingId
                ? array_merge($c, ['name' => $this->name, 'color' => $this->color, 'keywords' => $keywords])
                : $c);
            $this->toastMessage = "Kategori \"{$this->name}\" diperbarui.";
        } else {
            $categories->push([
                'id' => ($categories->max('id') ?? 0) + 1,
                'name' => $this->name,
                'slug' => Str::slug($this->name),
                'color' => $this->color,
                'keywords' => $keywords,
            ]);
            $this->toastMessage = "Kategori \"{$this->name}\" ditambahkan.";
        }

        $service->saveCategories($categories);
        $this->showModal = false;
    }

    /** Pratinjau klasifikasi ulang: bandingkan kategori saat ini dengan hasil kata kunci. */
    public function reclassify(DummyAnalyticsService $service): void
    {
        $categories = $service->getCategories();
        $names = $categories->pluck('name', 'id');
        $posts = $service->getEnrichedPosts();

        $diff = $posts
            ->reject(fn ($p) => $p['category_locked'])
            ->map(fn ($p) => [
                'title' => $p['title'],
                'current' => $p['category_id'],
                'suggested' => $service->classifyCaption($p['caption'] ?? '', $categories),
            ])
            ->filter(fn ($r) => $r['current'] !== $r['suggested'])
            ->map(fn ($r) => [
                'title' => $r['title'],
                'current' => $names[$r['current']] ?? null,
                'suggested' => $names[$r['suggested']] ?? null,
            ])
            ->values();

        $this->reclassifyResult = $diff->all();
        $checked = $posts->reject(fn ($p) => $p['category_locked'])->count();
        $this->toastMessage = $diff->isEmpty()
            ? "{$checked} postingan diperiksa: semua sudah sesuai kata kunci kategori."
            : "{$checked} postingan diperiksa: {$diff->count()} akan berubah kategori jika kata kunci ini dipakai saat sinkronisasi.";
    }

    public function render(DummyAnalyticsService $service)
    {
        $posts = $service->getEnrichedPosts();

        return view('livewire.categories.index', [
            'categories' => $service->getCategories()->map(function (array $c) use ($posts) {
                $group = $posts->where('category_id', $c['id']);
                $c['post_count'] = $group->count();
                $c['avg_views_7d'] = $group->count() ? round($group->avg('views_7d')) : 0;

                return $c;
            }),
            'uncategorized' => $posts->whereNull('category_id')->count(),
        ]);
    }
}
