@php
    $cover = "/assets/music/{$album['cover']}";
    $icon = fn (?string $name) => $name && is_file($file = resource_path("icons/{$name}.svg")) ? file_get_contents($file) : null;
    $title = "{$album['title']} by {$album['artist']}";
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $album['about'] }}">
    <link rel="canonical" href="{{ route('music.album', $slug) }}">
    <meta property="og:type" content="music.album">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $album['about'] }}">
    <meta property="og:url" content="{{ route('music.album', $slug) }}">
    <meta property="og:image" content="{{ url("{$cover}.jpg") }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="1200">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <meta name="theme-color" content="#140a05">
    @fonts
    @vite('resources/css/app.css')
</head>
<body class="isolate font-sans text-stone-100 antialiased" style="background: #140a05">
    {{-- The cover itself, enlarged and out of focus, lights the page. --}}
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <img src="{{ $cover }}-blur.webp" alt="" class="h-full w-full scale-125 object-cover opacity-60 blur-3xl">
        <div class="absolute inset-0 bg-gradient-to-b from-[#140a05]/20 via-[#140a05]/70 to-[#140a05]"></div>
    </div>

    <main class="mx-auto grid max-w-5xl gap-8 px-4 py-8 sm:px-6 sm:py-14 lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] lg:gap-14">
        <div class="lg:sticky lg:top-14 lg:self-start">
            <img src="{{ $cover }}.webp" alt="Cover of {{ $title }}" width="1200" height="1200" fetchpriority="high"
                 class="mx-auto w-full max-w-sm rounded-md shadow-[0_30px_80px_-20px_rgba(0,0,0,.9)] ring-1 ring-white/10 lg:max-w-none">
        </div>

        <div>
            <p class="text-sm text-orange-200/80">Album, {{ \Illuminate\Support\Carbon::parse($album['released'])->format('j F Y') }}</p>
            <h1 class="mt-1 font-display text-4xl leading-tight font-semibold sm:text-5xl">{{ $album['title'] }}</h1>
            <p class="mt-1 text-lg text-stone-300">{{ $album['artist'] }}</p>
            <p class="mt-4 max-w-prose text-stone-300">{{ $album['about'] }}</p>

            <h2 class="mt-8 mb-3 text-lg font-semibold">Listen now</h2>
            <ul class="space-y-2">
                @foreach ($album['stores'] as $store)
                    <li>
                        <a href="{{ $store['url'] }}" target="_blank" rel="noopener"
                           class="group flex min-h-14 items-center gap-4 rounded-md bg-white/8 px-4 ring-1 ring-white/10 transition-colors hover:bg-orange-500/25 focus-visible:outline-2 focus-visible:outline-orange-300">
                            <span class="w-6 shrink-0 text-orange-200 [&_svg]:h-6 [&_svg]:w-6" aria-hidden="true">{!! $icon($store['icon']) !!}</span>
                            <span class="flex-1 font-medium">{{ $store['name'] }}</span>
                            <span class="text-sm text-stone-300 group-hover:text-white">Open</span>
                        </a>
                    </li>
                @endforeach
            </ul>

            @if ($album['soon'])
                <h2 class="mt-8 mb-3 text-lg font-semibold">Coming soon</h2>
                <ul class="space-y-2">
                    @foreach ($album['soon'] as $store)
                        <li class="flex min-h-12 items-center gap-4 rounded-md px-4 text-stone-300 ring-1 ring-white/10">
                            <span class="w-6 shrink-0 text-center text-stone-400 [&_svg]:mx-auto [&_svg]:h-5 [&_svg]:w-5" aria-hidden="true">{!! $icon($store['icon']) ?? '♪' !!}</span>
                            <span class="flex-1" lang="ru">{{ $store['name'] }}</span>
                            <span class="text-sm text-stone-400">Coming soon</span>
                        </li>
                    @endforeach
                </ul>
            @endif

            @if ($album['sent'])
                <h2 class="mt-8 mb-1 text-lg font-semibold">On other platforms</h2>
                <p class="mb-3 text-stone-300">Search for <strong class="font-semibold text-orange-200">{{ $album['artist'] }}</strong>. New stores can take a few days to show the album.</p>
                <ul class="flex flex-wrap gap-2">
                    @foreach ($album['sent'] as $name)
                        <li class="rounded-md px-3 py-1.5 text-sm text-stone-300 ring-1 ring-white/10">{{ $name }}</li>
                    @endforeach
                </ul>
            @endif

            <h2 class="mt-10 mb-2 text-lg font-semibold">Tracks</h2>
            <ol class="divide-y divide-white/10">
                @foreach ($album['tracks'] as [$name, $length])
                    <li class="flex items-baseline gap-4 py-2.5">
                        <span class="w-5 text-right text-sm text-stone-400 tabular-nums">{{ $loop->iteration }}</span>
                        <span class="flex-1">{{ $name }}</span>
                        <span class="text-sm text-stone-400 tabular-nums">{{ $length }}</span>
                    </li>
                @endforeach
            </ol>

            <p class="mt-10 flex flex-wrap gap-x-6 gap-y-2 text-sm text-stone-300">
                <a class="underline underline-offset-4 hover:text-white" href="https://opend2k.com">OpenD2K, the game</a>
                <a class="underline underline-offset-4 hover:text-white" href="/">alekseipoponin.com</a>
            </p>
        </div>
    </main>
</body>
</html>
