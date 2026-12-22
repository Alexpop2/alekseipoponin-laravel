@extends('jhome.layout')
@section('title', 'jhome: help and support')
@section('description', 'Help and support for jhome, a music player for iPhone, iPad and Mac.')
@section('content')
    <h1>jhome</h1>
    <p class="mt-2 text-muted">A music player for iPhone, iPad and Mac. It plays songs stored on your device and streams from your own Jellyfin, Emby, Plex or Subsonic-compatible server.</p>

    <h2>Get help</h2>
    <p>Write to <a href="mailto:support@alekseipoponin.com">support@alekseipoponin.com</a>. Say which device and system version you use, and what happened just before the problem.</p>

    <h2>jhome can't reach my server</h2>
    <p>Check that the address opens in Safari on the same device. For a server at home, allow jhome under Settings → Privacy &amp; Security → Local Network. Away from home, your server needs to be reachable from outside, for example through a VPN.</p>

    <h2>Cancel or restore jhome Plus</h2>
    <p>Apple handles subscriptions: manage or cancel yours in your <a href="https://apps.apple.com/account/subscriptions">App Store account settings</a>. On a new device, open Settings in jhome and choose Restore Purchases. For a refund, use <a href="https://reportaproblem.apple.com">reportaproblem.apple.com</a>.</p>

    <h2>Privacy</h2>
    <p>Read the <a href="{{ route('jhome.privacy') }}">privacy policy</a>.</p>
@endsection
