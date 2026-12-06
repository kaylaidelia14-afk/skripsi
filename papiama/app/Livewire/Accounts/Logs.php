<?php

namespace App\Livewire\Accounts;

use App\Services\DummyAnalyticsService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Log Sinkronisasi')]
class Logs extends Component
{
    public string $accountId = '';

    public string $status = '';

    public function render(DummyAnalyticsService $service)
    {
        $logs = $service->getSyncLogs();

        if ($this->accountId !== '') {
            $logs = $logs->where('instagram_account_id', (int) $this->accountId);
        }

        if ($this->status !== '') {
            $logs = $logs->where('status', $this->status);
        }

        return view('livewire.accounts.logs', [
            'logs' => $logs->values(),
            'accounts' => $service->getAccounts()->keyBy('id'),
        ]);
    }
}
