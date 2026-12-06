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
        <p class="text-sm text-stone-500 max-w-2xl">
            Instagram tidak punya kategori konten, jadi postingan dikategorikan otomatis dari
            <strong class="text-stone-800">hashtag &amp; kata kunci di caption</strong>. Kategori yang diubah manual di detail postingan dikunci.
        </p>
        <div class="flex items-center gap-2.5 shrink-0">
            <button type="button" wire:click="reclassify" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-stone-border bg-white hover:bg-stone-50 text-xs font-semibold text-stone-800 transition cursor-pointer">Cek Klasifikasi Ulang</button>
            <button type="button" wire:click="openCreate" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold shadow-2xs transition cursor-pointer">+ Tambah Kategori</button>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-stone-border shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-stone-border bg-stone-50/70 text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                        <th class="py-3 px-5">Kategori</th>
                        <th class="py-3 px-4">Kata Kunci / Hashtag</th>
                        <th class="py-3 px-4 text-right">Postingan</th>
                        <th class="py-3 px-4 text-right">Rata-rata Views 7 Hari</th>
                        <th class="py-3 px-5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-xs">
                    @foreach($categories as $cat)
                        <tr class="hover:bg-stone-50/80" wire:key="cat-{{ $cat['id'] }}">
                            <td class="py-3.5 px-5 font-semibold text-stone-900 whitespace-nowrap">
                                <span class="inline-flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full" style="background-color: {{ $cat['color'] }}"></span>
                                    {{ $cat['name'] }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($cat['keywords'] ?? [] as $kw)
                                        <span class="px-1.5 py-0.5 rounded bg-stone-100 text-stone-600 text-[11px]">{{ str_contains($kw, ' ') ? $kw : '#'.$kw }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-right tabular-nums text-stone-700">{{ $cat['post_count'] }}</td>
                            <td class="py-3.5 px-4 text-right tabular-nums font-semibold text-stone-900">{{ Fmt::compactNumber($cat['avg_views_7d']) }}</td>
                            <td class="py-3.5 px-5 text-right">
                                <button type="button" wire:click="openEdit({{ $cat['id'] }})" class="px-3 py-1.5 rounded-lg border border-stone-border hover:bg-stone-50 text-xs font-semibold text-stone-700 cursor-pointer">Edit</button>
                            </td>
                        </tr>
                    @endforeach
                    @if($uncategorized > 0)
                        <tr>
                            <td class="py-3.5 px-5 text-stone-500 italic" colspan="2">Belum dikategorikan</td>
                            <td class="py-3.5 px-4 text-right tabular-nums text-stone-700">{{ $uncategorized }}</td>
                            <td colspan="2"></td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    @if($reclassifyResult)
        <div class="bg-white rounded-2xl border border-amber-200 shadow-2xs overflow-hidden">
            <div class="px-5 py-3 bg-amber-50 text-xs font-semibold text-amber-900">Pratinjau perubahan kategori (belum diterapkan — diterapkan saat sinkronisasi di fase 3)</div>
            <table class="w-full text-left text-xs">
                <tbody class="divide-y divide-stone-100">
                    @foreach($reclassifyResult as $row)
                        <tr>
                            <td class="py-2.5 px-5 text-stone-800">{{ $row['title'] }}</td>
                            <td class="py-2.5 px-4 text-stone-500 whitespace-nowrap">{{ $row['current'] ?? 'Belum dikategorikan' }} → <strong class="text-stone-900">{{ $row['suggested'] ?? 'Belum dikategorikan' }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-900/45 backdrop-blur-xs">
            <div class="bg-white rounded-2xl border border-stone-border shadow-xl max-w-md w-full p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-stone-900">{{ $editingId ? 'Edit Kategori' : 'Tambah Kategori' }}</h3>
                    <button type="button" wire:click="$set('showModal', false)" class="text-stone-400 hover:text-stone-700 cursor-pointer">✕</button>
                </div>
                <form wire:submit="save" class="space-y-4">
                    <div class="grid grid-cols-4 gap-3">
                        <div class="col-span-3">
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Nama</label>
                            <input type="text" wire:model="name" class="w-full rounded-xl border border-stone-border px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                            @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Warna</label>
                            <input type="color" wire:model="color" class="w-full h-[38px] rounded-xl border border-stone-border px-1 cursor-pointer">
                            @error('color') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Kata kunci / hashtag (pisahkan dengan koma)</label>
                        <textarea wire:model="keywords" rows="3" placeholder="promo, diskon, hemat" class="w-full rounded-xl border border-stone-border px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30"></textarea>
                        @error('keywords') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        <p class="text-[11px] text-stone-400 mt-1">Cocok sebagai hashtag bernilai 2 poin, sebagai kata di caption 1 poin. Kategori dengan poin tertinggi dipilih.</p>
                    </div>
                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2 rounded-xl border border-stone-border text-xs font-semibold text-stone-700 hover:bg-stone-50 cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold cursor-pointer">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
