@php
    use App\Support\IndonesianFormatter as Fmt;
@endphp

<div class="space-y-6">
    @if($toastMessage)
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 flex items-center justify-between gap-3 text-xs text-emerald-800">
            <span>{{ $toastMessage }}</span>
            <button type="button" wire:click="$set('toastMessage', null)" class="font-semibold hover:underline cursor-pointer">Tutup</button>
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-sm text-stone-500">
            Kelola akun tim Papiama dan tentukan hak akses peran (Admin atau Analis / Marketing).
        </p>
        <button type="button" wire:click="openCreate" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold shadow-2xs transition cursor-pointer self-start sm:self-auto">
            + Tambah Pengguna
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-stone-border shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-stone-border bg-stone-50/70 text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                        <th class="py-3 px-5">Nama</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Peran</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Login Terakhir</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-xs">
                    @foreach($users as $user)
                        <tr class="hover:bg-stone-50/80">
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-brand-100 text-brand-700 font-bold flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($user['name'], 0, 1)) }}
                                    </div>
                                    <span class="font-semibold text-stone-900">{{ $user['name'] }}</span>
                                    @if((int) $currentUserId === (int) $user['id'])
                                        <span class="text-[10px] px-1.5 py-0.5 rounded bg-stone-100 text-stone-600">Anda</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-stone-600">{{ $user['email'] }}</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $user['role'] === 'admin' ? 'bg-brand-50 text-brand-700' : 'bg-sky-50 text-sky-700' }}">
                                    {{ $user['role'] === 'admin' ? 'Admin' : 'Analis' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-medium {{ ($user['is_active'] ?? true) ? 'text-emerald-700' : 'text-stone-400' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ ($user['is_active'] ?? true) ? 'bg-emerald-500' : 'bg-stone-400' }}"></span>
                                    {{ ($user['is_active'] ?? true) ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-stone-500">{{ Fmt::dateTimeShort($user['last_login_at'] ?? null) }}</td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-2">
                                <button type="button" wire:click="openEdit({{ $user['id'] }})" class="text-xs font-semibold text-brand-600 hover:underline cursor-pointer">
                                    Edit
                                </button>
                                @if((int) $currentUserId !== (int) $user['id'])
                                    <button type="button" wire:click="deleteUser({{ $user['id'] }})" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">
                                        Hapus
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-900/45 backdrop-blur-xs">
            <div class="bg-white rounded-2xl border border-stone-border shadow-xl max-w-md w-full p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-stone-900">{{ $editingId ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h3>
                    <button type="button" wire:click="$set('showModal', false)" class="text-stone-400 hover:text-stone-700 cursor-pointer">✕</button>
                </div>

                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Lengkap</label>
                        <input type="text" wire:model="name" placeholder="Nama staf" class="w-full rounded-xl border border-stone-border px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                        @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Email</label>
                        <input type="email" wire:model="email" placeholder="staf@papiama.test" class="w-full rounded-xl border border-stone-border px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                        @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Peran</label>
                        <select wire:model="role" class="w-full rounded-xl border border-stone-border px-3.5 py-2 text-sm bg-white focus:outline-none">
                            <option value="analis">Analis / Marketing</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Kata Sandi {{ $editingId ? '(opsional)' : '' }}</label>
                        <input type="password" wire:model="password" placeholder="••••••••" class="w-full rounded-xl border border-stone-border px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                    </div>

                    <label class="flex items-center gap-2 text-xs text-stone-700 cursor-pointer">
                        <input type="checkbox" wire:model="isActive" class="rounded border-stone-300 text-brand-500">
                        <span>Akun aktif</span>
                    </label>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2 rounded-xl border border-stone-border text-xs font-semibold text-stone-700 hover:bg-stone-50 cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold cursor-pointer">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
