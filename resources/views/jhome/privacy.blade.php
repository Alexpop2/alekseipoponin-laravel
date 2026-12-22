@extends('jhome.layout')
@section('title', 'jhome: privacy policy')
@section('description', 'What jhome stores, what it sends, and to whom.')
@section('content')
    <h1>Privacy policy for jhome</h1>
    <p class="mt-2 text-muted">Last updated: 22 December 2026</p>

    <p class="mt-6">jhome is a music player for iPhone, iPad and Mac, made by Aleksei Poponin. The developer doesn't run any server that collects your data through the app, and never receives your music, your listening history or your passwords.</p>

    <h2>What stays on your device</h2>
    <p>Music you add, playlists made on the device, favourites, settings, downloads and a small technical playback log (song IDs, timings and error messages) are stored on your device. Deleting the app removes them.</p>

    <h2>Your music servers</h2>
    <p>If you connect a server (Jellyfin, Emby, Subsonic-compatible or Plex), jhome talks to it directly. It signs in, loads your library, streams music, and sends what you play and mark as a favourite so the server can show it. Your sign-in is kept in the Apple Keychain. Whoever runs that server is responsible for the data stored there. Signing in to Plex also uses plex.tv, under Plex's own privacy policy.</p>

    <h2>Ads on iPhone and iPad</h2>
    <p>Without jhome Plus, the iPhone and iPad app shows banner ads from Google AdMob. jhome only asks for non-personalised ads and doesn't track you across other companies' apps and websites. To show ads, measure them and prevent fraud, Google may still process your IP address and the approximate location it gives, device identifiers, how you interact with ads, and diagnostics. Where the law requires it, you're asked for consent first, and you can change your choice in jhome under Settings → Privacy Choices.</p>
    <p>See <a href="https://policies.google.com/technologies/partner-sites">how Google uses this data</a>. With jhome Plus, and on the Mac, no ads are loaded.</p>

    <h2>Purchases</h2>
    <p>Apple handles purchases of jhome Plus. The developer doesn't receive your name or payment details.</p>

    <h2>Children</h2>
    <p>jhome isn't directed at children under 13.</p>

    <h2>Your rights and contact</h2>
    <p>The developer holds no personal data about you unless you write to them. An email you send is used only to answer you, and you can ask for a copy of it or have it deleted. You can also complain to your local data protection authority.</p>
    <p>Questions: <a href="mailto:support@alekseipoponin.com">support@alekseipoponin.com</a>.</p>

    <h2>Changes</h2>
    <p>Changes to this policy are published on this page with a new date.</p>
@endsection
