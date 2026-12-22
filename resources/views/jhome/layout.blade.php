<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <meta name="description" content="@yield('description')">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <meta name="theme-color" content="#1b1e23">
    @fonts
    @vite('resources/css/app.css')
</head>
<body class="font-sans antialiased text-ink">
    <main class="mx-auto max-w-3xl px-4 py-8 sm:py-16">
        <article class="rounded-lg bg-white p-6 leading-relaxed shadow-2xl sm:p-12 [&_a]:underline [&_a]:underline-offset-4 [&_h1]:text-3xl [&_h1]:font-semibold [&_h2]:mt-8 [&_h2]:mb-2 [&_h2]:text-lg [&_h2]:font-semibold [&_p+p]:mt-3">
            @yield('content')
        </article>
        <p class="mt-6 text-center text-sm text-white/70">
            <a class="underline underline-offset-4" href="/">alekseipoponin.com</a>
        </p>
    </main>
</body>
</html>
