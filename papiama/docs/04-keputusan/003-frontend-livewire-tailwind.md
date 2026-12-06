# 003. Frontend dengan Livewire + Tailwind (grafik Tailwind/SVG)
Tanggal: 2026-12-06 · Status: Diusulkan

## Konteks
Aplikasi berupa dashboard internal dengan filter dan grafik interaktif; tim ingin satu codebase.

## Keputusan
Blade + Livewire (interaktivitas tanpa API terpisah), Tailwind CSS untuk styling.
Grafik (bar, garis, heatmap, distribusi) dibuat langsung dengan Tailwind + SVG di prototipe fase 2;
ApexCharts bisa ditambahkan nanti bila dibutuhkan zoom/tooltip lanjutan.

## Konsekuensi
Tidak perlu SPA terpisah (Vue/React). Bila nanti dibutuhkan aplikasi mobile, endpoint API internal perlu dilengkapi.
