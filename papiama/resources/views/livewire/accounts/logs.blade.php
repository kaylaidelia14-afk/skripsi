@php
    use App\Support\IndonesianFormatter as Fmt;
@endphp

<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <a href="{{ route('accounts.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-600 hover:text-brand-600">← Kembali ke Akun Instagram</a>

        <div class="flex flex-wrap items-center gap-2.5">
            <select wire:model.live="accountId" class="rounded-xl border border-stone-border bg-white px-3 py-2 text-xs text-stone-800 focus:outline-none">
                <option value="">Semua akun</option>
                @foreach($accounts as $acc)
                    <option value="{{ $acc['id'] }}">{{ '@'.$acc['username'] }}</option>
                @endforeach
            </select>
            <select wire:model.live="status" class="rounded-xl border border-stone-border bg-white px-3 py-2 text-xs text-stone-800 focus:outline-none">
                <option value="">Semua status</option>
                <option value="berhasil">Berhasil</option>
                <option value="gagal">Gagal</option>
                <option value="berjalan">Berjalan</option>
            </select>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-stone-border shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-stone-border bg-stone-50/70 text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                        <th class="py-3 px-4">Waktu Mulai</th>
                        <th class="py-3 px-3">Akun</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3 text-right">Postingan</th>
                        <th class="py-3 px-3 text-right">Snapshot Insight</th>
                        <th class="py-3 px-3">Durasi</th>
                        <th class="py-3 px-4">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-xs">
                    @forelse($logs as $log)
                        @php
                            $acc = $accounts->get($log['instagram_account_id']);
                            $duration = ($log['started_at'] && $log['finished_at'])
                                ? \Carbon\Carbon::parse($log['started_at'])->diffInSeconds(\Carbon\Carbon::parse($log['finished_at'])).' dtk'
                                : '—';
                        @endphp
                        <tr class="hover:bg-stone-50/80">
                            <td class="py-3.5 px-4 font-medium text-stone-800 whitespace-nowrap">{{ Fmt::dateTimeShort($log['started_at']) }}</td>
                            <td class="py-3.5 px-3 font-semibold text-stone-900 whitespace-nowrap">{{ $acc ? '@'.$acc['username'] : '—' }}</td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $log['status'] === 'berhasil' ? 'bg-emerald-50 text-emerald-700' : ($log['status'] === 'gagal' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">
                                    {{ ucfirst($log['status']) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 text-right tabular-nums text-stone-700">{{ Fmt::number($log['posts_synced']) }}</td>
                            <td class="py-3.5 px-3 text-right tabular-nums text-stone-700">{{ Fmt::number($log['metrics_synced']) }}</td>
                            <td class="py-3.5 px-3 tabular-nums text-stone-500 whitespace-nowrap">{{ $duration }}</td>
                            <td class="py-3.5 px-4 text-stone-600">{{ $log['message'] ?? 'Sinkronisasi selesai tanpa kendala.' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-10 text-center text-stone-500">Belum ada riwayat sinkronisasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
