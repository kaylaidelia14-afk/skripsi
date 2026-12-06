<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Services\DummyAnalyticsService;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.guest')]
#[Title('Masuk')]
class Login extends Component
{
    public string $email = 'admin@papiama.test';

    public string $password = 'password';

    public bool $remember = true;

    public bool $showForgot = false;

    public string $resetEmail = '';

    public ?string $resetSentMessage = null;

    public ?string $errorMessage = null;

    public function mount(): void
    {
        if (session()->has('papiama_user')) {
            $this->redirectRoute('dashboard');
        }
    }

    public function login(DummyAnalyticsService $service): void
    {
        $this->errorMessage = null;

        $this->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $userModel = User::query()
            ->whereRaw('LOWER(email) = ?', [strtolower(trim($this->email))])
            ->first();

        if (! $userModel || ! Hash::check($this->password, $userModel->password)) {
            $this->errorMessage = 'Email atau kata sandi salah. Gunakan password "password" untuk akun demo.';

            return;
        }

        if (! ($userModel->is_active ?? true)) {
            $this->errorMessage = 'Akun ini sedang dinonaktifkan oleh Admin.';

            return;
        }

        $userModel->forceFill(['last_login_at' => now('Asia/Jakarta')])->save();

        $user = $service->getUsers()->firstWhere('id', $userModel->id);
        session(['papiama_user' => $user]);
        $this->redirectRoute('dashboard');
    }

    public function quickLogin(string $role, DummyAnalyticsService $service): void
    {
        $user = $service->getUsers()->firstWhere('role', $role) ?? $service->getUsers()->first();
        if ($user) {
            session(['papiama_user' => $user]);
            $this->redirectRoute('dashboard');
        }
    }

    public function sendResetLink(): void
    {
        $this->validate([
            'resetEmail' => 'required|email',
        ], [
            'resetEmail.required' => 'Masukkan email akun Anda.',
            'resetEmail.email' => 'Format email tidak valid.',
        ]);

        $this->resetSentMessage = "Tautan atur ulang kata sandi telah dikirim ke {$this->resetEmail} (simulasi Fase 2).";
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
