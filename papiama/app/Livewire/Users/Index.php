<?php

namespace App\Livewire\Users;

use App\Services\DummyAnalyticsService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Pengguna')]
class Index extends Component
{
    public bool $showModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $email = '';

    public string $role = 'analis';

    public string $password = '';

    public bool $isActive = true;

    public ?string $toastMessage = null;

    public function openCreate(): void
    {
        $this->reset(['editingId', 'name', 'email', 'password']);
        $this->role = 'analis';
        $this->isActive = true;
        $this->showModal = true;
    }

    public function openEdit(int $id, DummyAnalyticsService $service): void
    {
        $user = $service->getUsers()->firstWhere('id', $id);
        if (! $user) {
            return;
        }

        $this->editingId = $id;
        $this->name = $user['name'];
        $this->email = $user['email'];
        $this->role = $user['role'];
        $this->password = '';
        $this->isActive = (bool) ($user['is_active'] ?? true);
        $this->showModal = true;
    }

    public function save(DummyAnalyticsService $service): void
    {
        $this->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'role' => 'required|in:admin,analis',
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $users = $service->getUsers();

        if ($this->editingId) {
            $users = $users->map(function (array $u) {
                if ((int) $u['id'] !== $this->editingId) {
                    return $u;
                }
                $u['name'] = $this->name;
                $u['email'] = $this->email;
                $u['role'] = $this->role;
                $u['is_active'] = $this->isActive;
                if ($this->password !== '') {
                    $u['password'] = $this->password;
                }

                return $u;
            });
            $this->toastMessage = "Data pengguna \"{$this->name}\" berhasil diperbarui.";
        } else {
            $users->push([
                'name' => $this->name,
                'email' => $this->email,
                'role' => $this->role,
                'password' => $this->password,
                'is_active' => $this->isActive,
                'last_login_at' => null,
            ]);
            $this->toastMessage = "Pengguna \"{$this->name}\" berhasil ditambahkan.";
        }

        $service->saveUsers($users);
        $this->showModal = false;
    }

    public function deleteUser(int $id, DummyAnalyticsService $service): void
    {
        $currentId = session('papiama_user.id');
        if ((int) $currentId === $id) {
            $this->toastMessage = 'Tidak dapat menghapus akun yang sedang digunakan.';

            return;
        }

        $users = $service->getUsers()->reject(fn (array $u) => (int) $u['id'] === $id)->values();
        $service->saveUsers($users);
        $this->toastMessage = 'Akun pengguna berhasil dihapus.';
    }

    public function render(DummyAnalyticsService $service)
    {
        return view('livewire.users.index', [
            'users' => $service->getUsers(),
            'currentUserId' => session('papiama_user.id'),
        ]);
    }
}
