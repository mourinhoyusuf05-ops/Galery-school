@php($uid = 'logo'.substr(md5(uniqid('', true)), 0, 8))
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 240" class="{{ $class ?? 'h-full w-full' }}"
     role="img" aria-label="Logo {{ $site['name'] }}">
    <defs>
        <linearGradient id="{{ $uid }}-navy" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#0b1f4d"/>
            <stop offset="1" stop-color="#1b3796"/>
        </linearGradient>
        <linearGradient id="{{ $uid }}-gold" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#fde68a"/>
            <stop offset="1" stop-color="#e0a52b"/>
        </linearGradient>
        <path id="{{ $uid }}-arc-top" d="M 38 120 A 82 82 0 0 1 202 120"/>
        <path id="{{ $uid }}-arc-bottom" d="M 44 162 A 86 86 0 0 0 196 162"/>
    </defs>

    <circle cx="120" cy="120" r="118" fill="url(#{{ $uid }}-navy)"/>
    <circle cx="120" cy="120" r="118" fill="none" stroke="url(#{{ $uid }}-gold)" stroke-width="4"/>
    <circle cx="120" cy="120" r="104" fill="none" stroke="#ffffff" stroke-opacity=".18" stroke-width="1.5"/>
    <circle cx="120" cy="120" r="92" fill="#ffffff" fill-opacity=".05" stroke="url(#{{ $uid }}-gold)" stroke-width="1.5"/>

    <text fill="#fcd34d" font-family="Segoe UI, Arial, sans-serif" font-size="15" font-weight="700" letter-spacing="1.6">
        <textPath href="#{{ $uid }}-arc-top" startOffset="50%" text-anchor="middle">SMK TI DWIGUNA</textPath>
    </text>
    <text fill="#c7d4ee" font-family="Segoe UI, Arial, sans-serif" font-size="7.5" font-weight="600" letter-spacing="1.1">
        <textPath href="#{{ $uid }}-arc-bottom" startOffset="50%" text-anchor="middle">SEKOLAH MENENGAH KEJURUAN</textPath>
    </text>

    <g fill="url(#{{ $uid }}-gold)">
        <path d="M120 56 L166 76 L120 96 L74 76 Z"/>
        <path d="M96 85 v15 c0 7 11 12 24 12 s24-5 24-12 V85 l-24 10 z"/>
    </g>
    <path d="M162 78 v22" stroke="#fcd34d" stroke-width="3" stroke-linecap="round"/>
    <circle cx="162" cy="104" r="4" fill="#fcd34d"/>

    <g>
        <path d="M86 132 c10-6 20-6 34 0 v22 c-14-6-24-6-34 0 z" fill="#e2e8f0"/>
        <path d="M154 132 c-10-6-20-6-34 0 v22 c14-6 24-6 34 0 z" fill="#f8fafc"/>
        <path d="M120 132 v22" stroke="#94a3b8" stroke-width="2"/>
    </g>

    <g stroke="#38bdf8" stroke-width="2" fill="#38bdf8">
        <path d="M96 170 h12 v8 h10" fill="none"/>
        <circle cx="96" cy="170" r="2.5"/>
        <circle cx="120" cy="178" r="2.5"/>
        <path d="M144 170 h-12 v8 h-10" fill="none"/>
        <circle cx="144" cy="170" r="2.5"/>
    </g>
</svg>
