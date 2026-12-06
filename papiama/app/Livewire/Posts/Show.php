<?php

namespace App\Livewire\Posts;

use App\Services\DummyAnalyticsService;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Detail Postingan')]
class Show extends Component
{
    public int $postId;

    public string $categoryId = '';

    public ?string $toastMessage = null;

    public function mount(int $id, DummyAnalyticsService $service): void
    {
        $detail = $service->getPostDetail($id);
        abort_unless($detail, 404, 'Postingan tidak ditemukan.');

        $this->postId = $id;
        $this->categoryId = (string) ($detail['post']['category_id'] ?? '');
    }

    public function updatedCategoryId(DummyAnalyticsService $service): void
    {
        $categoryId = $this->categoryId !== '' ? (int) $this->categoryId : null;
        $service->setPostCategory($this->postId, $categoryId);

        $name = $categoryId ? ($service->getCategories()->firstWhere('id', $categoryId)['name'] ?? '—') : 'Belum dikategorikan';
        $this->toastMessage = "Kategori diubah ke \"{$name}\" dan dikunci (tidak akan ditimpa klasifikasi otomatis).";
    }

    public function render(DummyAnalyticsService $service)
    {
        $detail = $service->getPostDetail($this->postId);
        $metrics = $detail['metrics'];

        return view('livewire.posts.show', [
            'post' => $detail['post'],
            'rank' => $detail['rank'],
            'totalRanked' => $detail['total_ranked'],
            'metrics' => $metrics->sortByDesc('date')->values(),
            'categories' => $service->getCategories(),
            'chartData' => [
                'labels' => $metrics->map(fn ($m) => Carbon::parse($m['date'])->format('j M'))->all(),
                'views' => $metrics->pluck('views')->all(),
                'reach' => $metrics->pluck('reach')->all(),
                'daily_views' => $metrics->pluck('d_views')->all(),
            ],
        ]);
    }
}
