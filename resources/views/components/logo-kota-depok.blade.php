@props(['class' => 'w-20 h-24'])

<svg viewBox="0 0 180 210" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-label="Logo Kota Depok">
    <!-- Kotak Atas: KOTA DEPOK -->
    <rect x="18" y="6" width="144" height="28" rx="3" fill="#ffffff" stroke="#1e293b" stroke-width="2.5"/>
    <text x="90" y="25" text-anchor="middle" font-family="serif" font-weight="bold" font-size="16" fill="#0f172a" letter-spacing="1.2">KOTA DEPOK</text>

    <!-- Bingkai Perisai Utama -->
    <path d="M22 40 H158 V124 C158 158 90 190 90 190 C90 190 22 158 22 124 Z" fill="#ffffff" stroke="#1e293b" stroke-width="2.5"/>
    <path d="M28 46 H152 V122 C152 151 90 181 90 181 C90 181 28 151 28 122 Z" fill="none" stroke="#1e293b" stroke-width="1.2"/>

    <!-- Bintang di Puncak Perisai -->
    <polygon points="90,52 93,60 101,60 95,65 97,73 90,68 83,73 85,65 79,60 87,60" fill="#1e293b"/>

    <!-- Tugu / Kujang & Gelombang Air di Tengah -->
    <path d="M90 77 L96 116 L90 123 L84 116 Z" fill="#1e293b"/>
    <path d="M74 128 Q82 122 90 128 Q98 134 106 128" fill="none" stroke="#1e293b" stroke-width="2"/>
    <path d="M70 137 Q80 131 90 137 Q100 143 110 137" fill="none" stroke="#1e293b" stroke-width="2"/>

    <!-- Buku Terbuka -->
    <path d="M68 145 Q79 141 90 146 Q101 141 112 145 L112 158 Q101 154 90 159 Q79 154 68 158 Z" fill="none" stroke="#1e293b" stroke-width="1.8"/>
    <line x1="90" y1="146" x2="90" y2="159" stroke="#1e293b" stroke-width="1.5"/>

    <!-- Padi (Kiri) -->
    <path d="M58 152 C42 135 38 102 48 72" fill="none" stroke="#1e293b" stroke-width="1.8"/>
    <ellipse cx="46" cy="82" rx="4" ry="2" transform="rotate(-35 46 82)" fill="#1e293b"/>
    <ellipse cx="43" cy="94" rx="4" ry="2" transform="rotate(-30 43 94)" fill="#1e293b"/>
    <ellipse cx="43" cy="107" rx="4" ry="2" transform="rotate(-20 43 107)" fill="#1e293b"/>
    <ellipse cx="46" cy="120" rx="4" ry="2" transform="rotate(-10 46 120)" fill="#1e293b"/>
    <ellipse cx="51" cy="133" rx="4" ry="2" transform="rotate(10 51 133)" fill="#1e293b"/>

    <!-- Kapas (Kanan) -->
    <path d="M122 152 C138 135 142 102 132 72" fill="none" stroke="#1e293b" stroke-width="1.8"/>
    <circle cx="134" cy="82" r="3.5" fill="#ffffff" stroke="#1e293b" stroke-width="1.5"/>
    <circle cx="137" cy="95" r="3.5" fill="#ffffff" stroke="#1e293b" stroke-width="1.5"/>
    <circle cx="136" cy="109" r="3.5" fill="#ffffff" stroke="#1e293b" stroke-width="1.5"/>
    <circle cx="132" cy="123" r="3.5" fill="#ffffff" stroke="#1e293b" stroke-width="1.5"/>
    <circle cx="126" cy="136" r="3.5" fill="#ffffff" stroke="#1e293b" stroke-width="1.5"/>

    <!-- Pita Bawah: PARICARA DHARMA -->
    <path d="M24 166 Q90 198 156 166 L160 182 Q90 212 20 182 Z" fill="#ffffff" stroke="#1e293b" stroke-width="2"/>
    <text x="90" y="185" text-anchor="middle" font-family="serif" font-weight="bold" font-size="9.5" fill="#0f172a" letter-spacing="0.6">PARICARA DHARMA</text>
</svg>
