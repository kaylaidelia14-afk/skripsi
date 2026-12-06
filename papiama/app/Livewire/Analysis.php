<?php

namespace App\Livewire;

use App\Services\DummyAnalyticsService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Analisis')]
class Analysis extends Component
{
    public const TABS = [
        'format' => 'Format',
        'category' => 'Kategori',
        'hashtag' => 'Hashtag',
        'caption' => 'Panjang Caption',
        'timing' => 'Waktu Posting',
    ];

    #[Url(except: 'format')]
    public string $tab = 'format';

    public int $period = 90;

    public string $heatmapFormat = '';

    public function setTab(string $tab): void
    {
        if (array_key_exists($tab, self::TABS)) {
            $this->tab = $tab;
        }
    }

    public function render(DummyAnalyticsService $service)
    {
        if (! array_key_exists($this->tab, self::TABS)) {
            $this->tab = 'format';
        }

        return view('livewire.analysis', [
            'tabs' => self::TABS,
            'formats' => DummyAnalyticsService::FORMATS,
            'groupData' => $this->tab !== 'timing' ? $service->getGroupAnalysis($this->tab, $this->period) : null,
            'heatmapData' => $this->tab === 'timing'
                ? $service->getPostingHeatmap($this->period, $this->heatmapFormat !== '' ? $this->heatmapFormat : null)
                : null,
        ]);
    }
}
