{{--
    Ilustrasi bertema PDAM (menara air, pipa distribusi, keran, sungai).
    Dibuat sendiri dalam SVG: ringan, tidak perlu internet, bebas lisensi.
--}}
<svg {{ $attributes->merge(['class' => 'block h-full w-full']) }} viewBox="0 0 800 600" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Ilustrasi menara air PDAM dengan pipa yang mengalirkan air ke rumah warga">
    <defs>
        <linearGradient id="ip-langit" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#d9eefb" />
            <stop offset="1" stop-color="#f7fbfe" />
        </linearGradient>
        <linearGradient id="ip-tangki" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0" stop-color="#1663a6" />
            <stop offset=".55" stop-color="#2a86d0" />
            <stop offset="1" stop-color="#145a97" />
        </linearGradient>
        <linearGradient id="ip-pipa" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#c7d4de" />
            <stop offset=".5" stop-color="#93a9ba" />
            <stop offset="1" stop-color="#6f8799" />
        </linearGradient>
        <linearGradient id="ip-sungai" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#3b97d6" />
            <stop offset="1" stop-color="#1b5f99" />
        </linearGradient>
    </defs>

    {{-- Langit, matahari, awan --}}
    <rect width="800" height="600" fill="url(#ip-langit)" />
    <circle cx="655" cy="115" r="58" fill="#fff1bf" opacity=".9" />
    <circle cx="655" cy="115" r="88" fill="#fff1bf" opacity=".25" />
    <g fill="#ffffff" opacity=".95">
        <ellipse cx="470" cy="95" rx="58" ry="20" />
        <ellipse cx="505" cy="82" rx="38" ry="22" />
        <ellipse cx="120" cy="70" rx="46" ry="16" />
        <ellipse cx="145" cy="60" rx="30" ry="17" />
    </g>

    {{-- Bukit --}}
    <path d="M0 360 Q140 290 290 345 T590 330 T800 320 V600 H0Z" fill="#cde6f3" />
    <path d="M0 420 Q190 360 400 410 T800 392 V600 H0Z" fill="#a9d3e8" />
    <path d="M0 462 H800 V600 H0Z" fill="#8fc3dc" />

    {{-- Pepohonan kecil --}}
    <g fill="#5fa8a0">
        <circle cx="70" cy="438" r="22" /><circle cx="95" cy="430" r="26" />
        <circle cx="735" cy="420" r="24" /><circle cx="760" cy="430" r="19" />
    </g>
    <g stroke="#4b7f78" stroke-width="5"><path d="M85 455v12M748 440v24" /></g>

    {{-- Menara air: kaki & penguat --}}
    <g stroke="#1f4e79" stroke-width="7" stroke-linecap="round">
        <path d="M178 262 L160 470" /><path d="M282 262 L300 470" />
        <path d="M206 262 L200 470" /><path d="M254 262 L260 470" />
    </g>
    <g stroke="#2c6597" stroke-width="4" stroke-linecap="round" opacity=".85">
        <path d="M175 300 L286 370" /><path d="M285 300 L174 370" />
        <path d="M170 380 L292 445" /><path d="M290 380 L168 445" />
        <path d="M174 372 H288" />
    </g>

    {{-- Tangki --}}
    <path d="M150 152 L230 100 L310 152Z" fill="#124f85" />
    <rect x="150" y="150" width="160" height="116" rx="16" fill="url(#ip-tangki)" />
    <rect x="150" y="174" width="160" height="6" fill="#ffffff" opacity=".18" />
    <rect x="150" y="238" width="160" height="6" fill="#ffffff" opacity=".18" />
    <rect x="146" y="262" width="168" height="10" rx="5" fill="#1f4e79" />
    {{-- Logo tetes air di tangki --}}
    <path d="M230 186s-20 22-20 36a20 20 0 0 0 40 0c0-14-20-36-20-36Z" fill="#ffffff" />
    <path d="M218 224c4 3 8 3 12 0s8-3 12 0" stroke="#2a86d0" stroke-width="3.5" fill="none" stroke-linecap="round" />

    {{-- Pipa distribusi: turun dari tangki, menyeberang, naik ke keran --}}
    <path d="M230 272 V470 H500 V408 H528" fill="none" stroke="#5d7486" stroke-width="20" stroke-linejoin="round" />
    <path d="M230 272 V470 H500 V408 H528" fill="none" stroke="url(#ip-pipa)" stroke-width="14" stroke-linejoin="round" />
    <path d="M226 280 V466 H496 V404" fill="none" stroke="#e8eef3" stroke-width="3" opacity=".7" />
    {{-- Sambungan pipa --}}
    <g fill="#6f8799">
        <rect x="216" y="320" width="28" height="12" rx="3" />
        <rect x="300" y="458" width="12" height="24" rx="3" />
        <rect x="430" y="458" width="12" height="24" rx="3" />
    </g>
    {{-- Katup (valve) --}}
    <g transform="translate(372 470)">
        <rect x="-6" y="-30" width="12" height="22" fill="#6f8799" />
        <circle cy="-36" r="17" fill="none" stroke="#d9534f" stroke-width="6" />
        <path d="M-17 -36 H17 M0 -53 V-19" stroke="#d9534f" stroke-width="4" />
        <circle cy="-36" r="4" fill="#a8322f" />
    </g>

    {{-- Keran & tetesan air --}}
    <path d="M520 396 h22 a10 10 0 0 1 10 10 v8" fill="none" stroke="#5d7486" stroke-width="12" stroke-linecap="round" />
    <rect x="526" y="384" width="10" height="10" rx="2" fill="#d9534f" />
    <g fill="#3b97d6">
        <path d="M552 428s-6 7-6 11a6 6 0 0 0 12 0c0-4-6-11-6-11Z" />
        <path d="M552 448s-5 6-5 9a5 5 0 0 0 10 0c0-3-5-9-5-9Z" opacity=".8" />
    </g>
    {{-- Ember --}}
    <path d="M532 462 h40 l-5 32 h-30Z" fill="#2a86d0" />
    <ellipse cx="552" cy="462" rx="20" ry="5" fill="#7cc0ee" />

    {{-- Rumah warga --}}
    <g transform="translate(600 352)">
        <path d="M-12 40 L70 -14 L152 40Z" fill="#e0684b" />
        <rect x="0" y="38" width="140" height="80" fill="#ffffff" />
        <rect x="0" y="38" width="140" height="80" fill="none" stroke="#c9d6e0" stroke-width="2" />
        <rect x="58" y="70" width="28" height="48" rx="3" fill="#8a5a3c" />
        <rect x="16" y="60" width="30" height="26" rx="3" fill="#9fd3f5" stroke="#5d7486" stroke-width="2" />
        <rect x="98" y="60" width="30" height="26" rx="3" fill="#9fd3f5" stroke="#5d7486" stroke-width="2" />
        <path d="M31 60v26M16 73h30M113 60v26M98 73h30" stroke="#5d7486" stroke-width="2" />
    </g>

    {{-- Sungai di depan --}}
    <path d="M0 520 Q100 500 200 520 T400 520 T600 520 T800 520 V600 H0Z" fill="url(#ip-sungai)" />
    <path d="M0 540 Q100 522 200 540 T400 540 T600 540 T800 540" fill="none" stroke="#9ed2f3" stroke-width="4" opacity=".7" />
    <path d="M60 568 q30 -10 60 0 M300 575 q30 -10 60 0 M560 566 q30 -10 60 0" fill="none" stroke="#cfe9fa" stroke-width="3" stroke-linecap="round" opacity=".7" />

    {{-- Tetes air melayang --}}
    <g fill="#3b97d6" opacity=".55">
        <path d="M400 200s-12 14-12 22a12 12 0 0 0 24 0c0-8-12-22-12-22Z" />
        <path d="M560 250s-8 10-8 15a8 8 0 0 0 16 0c0-5-8-15-8-15Z" />
        <path d="M345 135s-7 8-7 12a7 7 0 0 0 14 0c0-4-7-12-7-12Z" />
    </g>
</svg>
