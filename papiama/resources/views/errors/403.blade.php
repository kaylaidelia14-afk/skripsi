<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 — Akses Dibatasi | Papiama Analytics</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream flex items-center justify-center p-6">
    <div class="max-w-md w-full bg-white rounded-2xl border border-stone-border shadow-sm p-8 text-center">
        <div class="mx-auto w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center mb-5">
            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
        </div>
        <p class="text-xs font-semibold uppercase tracking-wider text-brand-600 mb-1">Kode 403</p>
        <h1 class="text-xl font-bold text-stone-900 mb-2">Akses Khusus Admin</h1>
        <p class="text-sm text-stone-600 mb-6">
            {{ $exception->getMessage() ?: 'Akun Analis tidak memiliki izin untuk membuka halaman pengelolaan sistem.' }}
        </p>
        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white text-sm font-semibold transition">
            Kembali ke Dashboard
        </a>
    </div>
</body>
</html>
