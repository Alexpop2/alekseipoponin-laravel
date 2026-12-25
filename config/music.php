<?php

/*
| The albums on /music. A store with a `url` gets a button; without one it is listed under `sent` (delivered by the
| distributor, its page is not known yet) or `soon`. `icon` = resources/icons/<icon>.svg.
*/

return [
    'albums' => [
        'sands-of-war' => [
            'title' => 'Sands of War',
            'artist' => 'OpenD2K',
            'released' => '2026-12-24',
            'about' => 'The soundtrack of the OpenD2K videos: nine instrumental tracks of desert, engines and approaching storms.',
            'cover' => 'sands-of-war',
            'stores' => [
                ['name' => 'Spotify', 'icon' => 'spotify', 'url' => 'https://open.spotify.com/album/7t5uNztunPp6S7Br46BI7B'],
                ['name' => 'Apple Music', 'icon' => 'apple', 'url' => 'https://music.apple.com/album/sands-of-war/6851671241'],
                ['name' => 'YouTube Music', 'icon' => 'youtube', 'url' => 'https://music.youtube.com/playlist?list=OLAK5uy_kfChuBPD-fEkV5oj-Pi1BhxJr8mYAw02g'],
                ['name' => 'TIDAL', 'icon' => 'tidal', 'url' => 'https://tidal.com/album/590383157'],
                ['name' => 'Deezer', 'icon' => 'deezer', 'url' => 'https://www.deezer.com/album/1177076301'],
            ],
            'soon' => [
                ['name' => 'Яндекс Музыка', 'icon' => 'yandex'],
                ['name' => 'VK Музыка', 'icon' => 'vk'],
                ['name' => 'Звук', 'icon' => null],
                ['name' => 'КИОН Музыка', 'icon' => null],
            ],
            'sent' => ['Amazon Music', 'SoundCloud', 'Pandora', 'iHeartRadio', 'TikTok', 'Boomplay', 'Anghami', 'KKBOX', 'JioSaavn', 'FLO', 'Claro Música', 'NetEase Cloud Music', 'Tencent Music'],
            'tracks' => [
                ['Sands of War', '1:59'],
                ['Allies in the Dunes', '2:29'],
                ['The Hidden Hand', '2:34'],
                ['Haboob', '3:18'],
                ['Requests Granted', '2:06'],
                ['Engine Room', '3:08'],
                ['1998', '3:08'],
                ["Tomorrow's Arrakis", '3:15'],
                ['The Whole Army', '2:47'],
            ],
        ],
    ],
];
