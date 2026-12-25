// All copy for the site lives here. Edit this file to update the page.

export default {
    person: {
        name: 'Aleksei Poponin',
        title: 'Senior Full Stack Web Developer',
        location: 'Amsterdam',
        years: '12+',
        bioShort:
            'Full-stack developer with 12+ years of experience. Building the web at nina.care; native C++ game engines in my spare time.',
        bioAlbum: { before: 'I also released an album,', title: 'Sands of War', href: '/music/sands-of-war' },
        photo: '/assets/aleksei_poponin.webp',
        links: [
            { label: 'LinkedIn', href: 'https://linkedin.com/in/aleksei-poponin-495465ab', icon: 'fa-brands fa-linkedin' },
            { label: 'GitHub', href: 'https://github.com/Alexpop2', icon: 'fa-brands fa-github' },
            { label: 'Email', href: 'mailto:post@alekseipoponin.com', icon: 'fa-solid fa-envelope' },
        ],
    },

    current: {
        company: 'nina.care',
        since: 2024,
        url: 'https://nina.care',
    },

    stack: ['PHP', 'Laravel', 'Vue', 'Inertia.js', 'Kotlin', 'Swift', 'C++'],

    experience: [
        {
            years: '2024 — present',
            company: 'nina.care',
            role: 'Senior Full Stack Web Developer',
            note: 'Platform matching families with au pairs & babysitters.',
        },
        {
            years: '2014 — 2024',
            company:
                'Primakov National Research Institute of World Economy and International Relations, Russian Academy of Sciences (IMEMO)',
            role: 'Full Stack Web Developer',
        },
    ],

    education: [
        {
            years: '2015 — 2018',
            school: 'Federal State Budgetary Educational Institution of Higher Education Moscow Technological University',
            degree: "Master's degree",
        },
        {
            years: '2011 — 2015',
            school:
                'Federal State Educational Budgetary Institution of Higher Education Moscow State University of Economics, Statistics and Informatics (MESI)',
            degree: "Bachelor's degree",
        },
    ],

    skills: [
        'PHP',
        'MySQL',
        'Laravel',
        'Vue.js',
        'Inertia.js',
        'JavaScript',
        'HTML',
        'CSS',
        'Kotlin',
        'Swift',
        'C++',
        'Git',
        'API Integration',
        'CI/CD',
        'Docker',
    ],

    languages: [
        { name: 'English', level: 'Professional working proficiency' },
        { name: 'German', level: 'Elementary proficiency', extra: 'Goethe-Zertifikat A1' },
        { name: 'Russian', level: 'Native' },
    ],

    also: [
        'Certificate for organising the "Primakov Readings 2019" meeting',
        'Cameraman and video editor with polit.ru',
    ],

    music: {
        title: 'Sands of War',
        kind: 'Album · 2026',
        summary: 'My soundtrack for the OpenD2K videos: nine instrumental tracks. On Spotify, Apple Music, YouTube Music, TIDAL and Deezer.',
        cover: '/assets/music/sands-of-war.webp',
        href: '/music/sands-of-war',
    },

    projects: [
        {
            id: 'opend2k',
            title: 'OpenD2K',
            kind: 'Open source · featured',
            featured: true,
            summary:
                'Native open-source rebuild of Dune 2000 (1998). C++20 · SDL3 · Metal / D3D12 / Vulkan. macOS, Windows, Linux, Android, iOS.',
            images: [{ src: '/assets/projects/opend2k-3d.jpg', alt: 'OpenD2K 3D mode at dusk' }],
            aboutImage: { src: '/assets/projects/opend2k-night.jpg', alt: 'OpenD2K Enhanced 2D mode at night' },
            links: [
                { label: 'Trailer', href: 'https://www.youtube.com/watch?v=pWEZdnSceE8', icon: 'fa-solid fa-play' },
                { label: 'GitHub', href: 'https://github.com/OpenD2K/opend2k', icon: 'fa-brands fa-github' },
                { label: 'Download', href: 'https://github.com/OpenD2K/opend2k/releases/latest', icon: 'fa-solid fa-download' },
                { label: 'Sponsor', href: 'https://github.com/sponsors/Alexpop2', icon: 'fa-solid fa-heart' },
            ],
            credit: 'Original game art © Westwood Studios / Electronic Arts',
        },
        {
            id: 'ninacare',
            title: 'nina.care',
            kind: 'Work',
            years: '2024 — now',
            role: 'Senior Full Stack Web Developer',
            summary: 'Platform matching families with au pairs & babysitters.',
            images: [],
            links: [{ label: 'nina.care', href: 'https://nina.care' }],
        },
        {
            id: 'imemo',
            title: 'IMEMO RAS',
            kind: 'Work',
            years: '2014 — 2024',
            summary:
                'Whole imemo.ru website development, from pure PHP to Laravel + Vue.js, for public and internal use.',
            details: [
                'Online application system for the postgraduate school',
                'Online voting system for competitions for vacancies',
                'Online voting system for academic council tasks',
                'REB statistics graphs',
                'Energy-economics section graphs',
            ],
            images: [
                { src: '/assets/projects/imemo.png', alt: 'imemo.ru website' },
                { src: '/assets/projects/reb.png', alt: 'REB statistics graphs' },
            ],
            links: [
                { label: 'imemo.ru', href: 'https://www.imemo.ru/' },
                { label: 'REB statistics', href: 'https://new.imemo.ru/en/rebstat' },
            ],
        },
        {
            id: 'afjournal',
            title: 'afjournal.ru',
            kind: 'Website',
            summary: 'Analysis and Forecasting. IMEMO Journal. Website development.',
            images: [{ src: '/assets/projects/afjournal.png', alt: 'afjournal.ru website' }],
            links: [{ label: 'afjournal.ru', href: 'https://www.afjournal.ru/' }],
        },
    ],

    contact: {
        email: 'post@alekseipoponin.com',
        location: 'Amsterdam, Netherlands',
        map: { lat: 52.3676, lng: 4.9041, zoom: 12 },
    },
};
