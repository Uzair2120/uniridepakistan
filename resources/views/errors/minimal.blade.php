<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Error - UniRide Pakistan' }}</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-hero-aurora font-sans text-white antialiased flex flex-col justify-center px-4 py-12">
    <div class="bg-dark-grid fixed inset-0 pointer-events-none"></div>
    <main class="relative mx-auto w-full max-w-md rounded-3xl border border-white/15 bg-white/10 p-8 text-center shadow-2xl backdrop-blur-xl sm:p-10">
        <span class="inline-flex items-center rounded-full border border-teal-400/30 bg-teal-400/15 px-3.5 py-1 text-xs font-black uppercase tracking-widest text-teal-300">
            Error {{ $code ?? '' }}
        </span>
        <h1 class="mt-4 text-3xl font-black tracking-tight text-white">{{ $heading ?? 'Something Went Wrong' }}</h1>
        <p class="mt-2.5 text-sm leading-relaxed text-slate-300">{{ $message ?? 'Please try again later.' }}</p>
        <div class="mt-7">
            <a href="{{ url('/') }}" class="inline-flex rounded-xl bg-brand-gradient px-6 py-2.5 text-sm font-bold text-white shadow-lg shadow-teal-500/25 transition hover:opacity-95">
                &larr; Return Home
            </a>
        </div>
    </main>
</body>
</html>
