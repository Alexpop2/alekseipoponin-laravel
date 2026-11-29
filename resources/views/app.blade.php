<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php($description = 'Aleksei Poponin — Senior Full Stack Web Developer in Amsterdam. Laravel, Vue, mobile, and OpenD2K, a native open-source rebuild of Dune 2000.')
    <title inertia>{{ config('app.name') }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url('/') }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Aleksei Poponin">
    <meta property="og:title" content="Aleksei Poponin — Senior Full Stack Web Developer">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('assets/og.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Aleksei Poponin — Senior Full Stack Web Developer">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ asset('assets/og.png') }}">

    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#111111">
    <meta name="theme-color" content="#1b1e23">

    <link rel="preload" as="image" href="/assets/aleksei_poponin.webp" fetchpriority="high">

    @fonts
    @vite('resources/js/app.js')
    @inertiaHead
</head>
<body class="font-sans antialiased text-ink">
    @inertia
</body>
</html>
