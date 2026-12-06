<?php

namespace App\Livewire;

use App\Services\DummyAnalyticsService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Rekomendasi')]
class Recommendations extends Component
{
    public string $statusFilter = '';

    public ?string $toastMessage = null;

    public function updateStatus(int $id, string $status, DummyAnalyticsService $service): void
    {
        if (! in_array($status, ['baru', 'diterima', 'ditolak', 'dibuat'], true)) {
            return;
        }

        $reviewer = session('papiama_user.name', 'Tim Marketing');
        $service->updateRecommendationStatus($id, $status, $reviewer);

        $label = match ($status) {
            'diterima' => 'diterima',
            'ditolak' => 'ditolak',
            'dibuat' => 'ditandai sudah dibuat',
            default => 'diperbarui',
        };
        $this->toastMessage = "Rekomendasi berhasil {$label} oleh {$reviewer}.";
    }

    public function generateDemo(): void
    {
        $this->toastMessage = 'Mesin rekomendasi dijalankan atas data 90 hari terakhir: belum ada ide baru di luar 3 rekomendasi aktif (aturan anti-duplikat 14 hari).';
    }

    public function render(DummyAnalyticsService $service)
    {
        $all = $service->getRecommendations();
        $counts = [
            'all' => $all->count(),
            'baru' => $all->where('status', 'baru')->count(),
            'diterima' => $all->where('status', 'diterima')->count(),
            'ditolak' => $all->where('status', 'ditolak')->count(),
            'dibuat' => $all->where('status', 'dibuat')->count(),
        ];

        $filtered = $this->statusFilter !== ''
            ? $all->where('status', $this->statusFilter)->values()
            : $all;

        return view('livewire.recommendations', [
            'recommendations' => $filtered,
            'counts' => $counts,
        ]);
    }
}
