<?php

namespace App\Livewire;

use App\Services\DummyAnalyticsService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    public int $period = 30;

    public function updatedPeriod(): void
    {
        if (! in_array($this->period, [7, 30, 90], true)) {
            $this->period = 30;
        }
    }

    public function render(DummyAnalyticsService $service)
    {
        return view('livewire.dashboard', [
            'account' => $service->getAccounts()->first(),
            'summary' => $service->getDashboardSummary($this->period),
            'trend' => $service->getDailyTrend($this->period),
            'topPosts' => $service->getTopPosts($this->period, 5),
            'recommendations' => $service->getRecommendations()->take(3),
            'byCategory' => $service->getViewsByCategory($this->period),
            'byFormat' => $service->getViewsByFormat($this->period),
        ]);
    }
}
