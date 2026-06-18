<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Light Switch</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        @keyframes flicker {
            0%,100% { opacity: 1; } 50% { opacity: 0.85; }
        }
        @keyframes float-heart {
            0%   { transform: translateY(0px) scale(1); opacity: 1; }
            100% { transform: translateY(-40px) scale(1.3); opacity: 0; }
        }
        @keyframes shake {
            0%,100% { transform: translateX(0); }
            25%      { transform: translateX(-4px); }
            75%      { transform: translateX(4px); }
        }
        @keyframes bounce-in {
            0%   { transform: scale(0.7); opacity: 0; }
            60%  { transform: scale(1.1); }
            100% { transform: scale(1); opacity: 1; }
        }
        .flicker   { animation: flicker 2s infinite; }
        .shake     { animation: shake 0.4s infinite; }
        .bounce-in { animation: bounce-in 0.5s ease forwards; }
        .heart {
            position: absolute;
            font-size: 1.4rem;
            animation: float-heart 1.2s ease-out forwards;
            pointer-events: none;
        }
    </style>
</head>

<body
    x-data="lightApp('{{ $status }}')"
    x-init="init()"
    class="min-h-screen flex items-center justify-center transition-colors duration-700"
    :class="isOn ? 'bg-amber-50' : 'bg-slate-900'"
>

<!-- Hearts container -->
<div id="hearts" class="fixed inset-0 pointer-events-none z-50"></div>

<div class="relative w-full max-w-sm mx-4 text-center">

    <!-- Room -->
    <div
        class="relative rounded-3xl border-2 overflow-hidden transition-all duration-700 p-8 pb-4"
        :class="isOn
            ? 'bg-amber-50 border-amber-200'
            : 'bg-slate-800 border-slate-700'"
    >

        <!-- Light bulb -->
        <div class="flex justify-center mb-2">
            <div class="relative">
                <!-- glow -->
                <div
                    class="absolute inset-0 rounded-full transition-all duration-700"
                    :class="isOn ? 'bg-yellow-300 blur-xl scale-150 opacity-70' : 'opacity-0'"
                ></div>
                <svg width="48" height="60" viewBox="0 0 48 60" class="relative z-10">
                    <!-- wire -->
                    <line x1="24" y1="0" x2="24" y2="10" stroke-width="2.5" stroke-linecap="round"
                        :stroke="isOn ? '#888' : '#555'"/>
                    <!-- bulb glass -->
                    <ellipse cx="24" cy="28" rx="16" ry="18"
                        :fill="isOn ? '#fff176' : '#37415180'"
                        :stroke="isOn ? '#f9a825' : '#4b5563'" stroke-width="1.5"/>
                    <!-- filament -->
                    <path d="M18 30 Q21 24 24 30 Q27 24 30 30" fill="none"
                        :stroke="isOn ? '#f57f17' : '#374151'" stroke-width="1.5"/>
                    <!-- base -->
                    <rect x="18" y="44" width="12" height="5" rx="2"
                        :fill="isOn ? '#bbb' : '#4b5563'"/>
                    <rect x="19" y="49" width="10" height="4" rx="1"
                        :fill="isOn ? '#999' : '#374151'"/>
                </svg>
            </div>
        </div>

        <!-- Scene SVG -->
        <svg
            viewBox="0 0 280 200"
            width="100%"
            xmlns="http://www.w3.org/2000/svg"
            style="overflow:visible"
        >
            <!-- floor -->
            <line x1="10" y1="185" x2="270" y2="185"
                stroke-width="2" stroke-linecap="round"
                :stroke="isOn ? '#d97706' : '#475569'"/>

            <!-- === GIRL === -->
            <!-- head -->
            <circle cx="90" cy="90" r="20"
                fill="none" stroke-width="2.5"
                :stroke="isOn ? '#92400e' : '#94a3b8'"/>
            <!-- hair -->
            <path d="M70 82 Q73 65 90 68 Q107 65 110 82"
                fill="none" stroke-width="3" stroke-linecap="round"
                :stroke="isOn ? '#78350f' : '#64748b'"/>
            <!-- eyes -->
            <template x-if="!isOn">
                <!-- scared eyes (open wide) -->
                <g>
                    <circle cx="83" cy="87" r="3.5" :fill="isOn ? '#92400e' : '#94a3b8'"/>
                    <circle cx="97" cy="87" r="3.5" :fill="isOn ? '#92400e' : '#94a3b8'"/>
                </g>
            </template>
            <template x-if="isOn">
                <!-- happy eyes (closed curved) -->
                <g>
                    <path d="M80 87 Q83 83 86 87" fill="none" stroke="#92400e" stroke-width="2" stroke-linecap="round"/>
                    <path d="M94 87 Q97 83 100 87" fill="none" stroke="#92400e" stroke-width="2" stroke-linecap="round"/>
                </g>
            </template>
            <!-- mouth -->
            <template x-if="!isOn">
                <path d="M83 100 Q90 96 97 100" fill="none" stroke-width="2" stroke="#94a3b8" stroke-linecap="round"/>
            </template>
            <template x-if="isOn">
                <path d="M83 98 Q90 106 97 98" fill="none" stroke-width="2" stroke="#92400e" stroke-linecap="round"/>
            </template>

            <!-- body -->
            <line x1="90" y1="110" x2="90" y2="165"
                stroke-width="2.5" stroke-linecap="round"
                :stroke="isOn ? '#92400e' : '#94a3b8'"/>

            <!-- arms -->
            <template x-if="!isOn">
                <!-- scared arms raised -->
                <g>
                    <line x1="90" y1="130" x2="62" y2="108" stroke-width="2.5" stroke-linecap="round" stroke="#94a3b8"/>
                    <line x1="90" y1="130" x2="118" y2="108" stroke-width="2.5" stroke-linecap="round" stroke="#94a3b8"/>
                </g>
            </template>
            <template x-if="isOn">
                <!-- hugging arms toward boy -->
                <g>
                    <path d="M90 130 Q130 118 155 128" fill="none" stroke-width="2.5" stroke-linecap="round" stroke="#92400e"/>
                    <line x1="90" y1="135" x2="65" y2="155" stroke-width="2.5" stroke-linecap="round" stroke="#92400e"/>
                </g>
            </template>

            <!-- legs -->
            <line x1="90" y1="165" x2="74" y2="185"
                stroke-width="2.5" stroke-linecap="round"
                :stroke="isOn ? '#92400e' : '#94a3b8'"/>
            <line x1="90" y1="165" x2="106" y2="185"
                stroke-width="2.5" stroke-linecap="round"
                :stroke="isOn ? '#92400e' : '#94a3b8'"/>

            <!-- === BOY === -->
            <!-- head -->
            <circle cx="185" cy="90" r="20"
                fill="none" stroke-width="2.5"
                :stroke="isOn ? '#1e40af' : '#94a3b8'"/>
            <!-- eyes -->
            <template x-if="!isOn">
                <g>
                    <circle cx="178" cy="87" r="3" :fill="isOn ? '#1e40af' : '#94a3b8'"/>
                    <circle cx="192" cy="87" r="3" :fill="isOn ? '#1e40af' : '#94a3b8'"/>
                </g>
            </template>
            <template x-if="isOn">
                <g>
                    <path d="M175 87 Q178 83 181 87" fill="none" stroke="#1e40af" stroke-width="2" stroke-linecap="round"/>
                    <path d="M189 87 Q192 83 195 87" fill="none" stroke="#1e40af" stroke-width="2" stroke-linecap="round"/>
                </g>
            </template>
            <!-- mouth -->
            <template x-if="!isOn">
                <path d="M178 98 Q185 103 192 98" fill="none" stroke-width="2" stroke="#94a3b8" stroke-linecap="round"/>
            </template>
            <template x-if="isOn">
                <path d="M178 98 Q185 106 192 98" fill="none" stroke-width="2" stroke="#1e40af" stroke-linecap="round"/>
            </template>

            <!-- body -->
            <line x1="185" y1="110" x2="185" y2="165"
                stroke-width="2.5" stroke-linecap="round"
                :stroke="isOn ? '#1e40af' : '#94a3b8'"/>

            <!-- arms -->
            <template x-if="!isOn">
                <!-- reaching for switch -->
                <g>
                    <line x1="185" y1="128" x2="240" y2="90" stroke-width="2.5" stroke-linecap="round" stroke="#94a3b8"/>
                    <line x1="185" y1="135" x2="155" y2="158" stroke-width="2.5" stroke-linecap="round" stroke="#94a3b8"/>
                </g>
            </template>
            <template x-if="isOn">
                <!-- hugging arms toward girl -->
                <g>
                    <path d="M185 130 Q145 118 120 128" fill="none" stroke-width="2.5" stroke-linecap="round" stroke="#1e40af"/>
                    <line x1="185" y1="135" x2="210" y2="155" stroke-width="2.5" stroke-linecap="round" stroke="#1e40af"/>
                </g>
            </template>

            <!-- legs -->
            <line x1="185" y1="165" x2="169" y2="185"
                stroke-width="2.5" stroke-linecap="round"
                :stroke="isOn ? '#1e40af' : '#94a3b8'"/>
            <line x1="185" y1="165" x2="201" y2="185"
                stroke-width="2.5" stroke-linecap="round"
                :stroke="isOn ? '#1e40af' : '#94a3b8'"/>

            <!-- light switch on wall -->
            <rect x="238" y="88" width="18" height="26" rx="4"
                fill="none" stroke-width="1.5"
                :stroke="isOn ? '#d97706' : '#475569'"/>
            <!-- switch lever -->
            <rect x="243" y="92" width="8" height="5" rx="2"
                :fill="isOn ? '#f59e0b' : '#475569'"/>
            <template x-if="isOn">
                <rect x="243" y="103" width="8" height="5" rx="2" fill="none" stroke="#f59e0b" stroke-width="1"/>
            </template>
            <template x-if="!isOn">
                <rect x="243" y="103" width="8" height="5" rx="2" fill="#475569"/>
            </template>

            <!-- hearts (only when on) -->
            <template x-if="isOn">
                <g class="bounce-in">
                    <text x="138" y="72" font-size="18" text-anchor="middle" fill="#e11d48">♥</text>
                    <text x="122" y="55" font-size="12" text-anchor="middle" fill="#e11d48" opacity="0.7">♥</text>
                    <text x="155" y="58" font-size="14" text-anchor="middle" fill="#e11d48" opacity="0.8">♥</text>
                </g>
            </template>

            <!-- scared squiggles (only when off) -->
            <template x-if="!isOn">
                <g>
                    <text x="55" y="75" font-size="14" text-anchor="middle" fill="#64748b" opacity="0.8">?!</text>
                    <text x="45" y="95" font-size="11" text-anchor="middle" fill="#475569" opacity="0.6">!!</text>
                </g>
            </template>
        </svg>

        <!-- Labels -->
        <div class="flex justify-between text-xs mt-1 px-4 mb-4"
            :class="isOn ? 'text-amber-600' : 'text-slate-500'">
            <span>Aybe</span>
            <span>Dongards</span>
        </div>

        <!-- Status -->
        <div
            class="text-sm font-medium mb-4 transition-all duration-500"
            :class="isOn ? 'text-amber-700' : 'text-slate-400'"
            x-text="isOn ? '💛 Lights on — Aybe is Happy!' : '🌑 Dark room — girl is scared...'"
        ></div>

        <!-- Button -->
        <button
            @click="toggle()"
            :disabled="loading"
            class="w-full py-3 rounded-2xl font-bold text-base transition-all duration-300 mb-4"
            :class="isOn
                ? 'bg-slate-700 text-white hover:bg-slate-600'
                : 'bg-yellow-400 text-slate-900 hover:bg-yellow-300'"
        >
            <span x-text="loading ? 'Syncing...' : (isOn ? '🌑 Turn Off Lights' : '💡 Turn On Lights')"></span>
        </button>


    </div>
</div>

<script>
function lightApp(initialStatus) {
    return {
        isOn: initialStatus === 'open',
        loading: false,

        init() {
    if (typeof window.Echo === 'undefined') return;

    window.Echo.channel('faucet')
        .listen('.FaucetToggled', (e) => {
            this.isOn = e.status === 'open';
            if (this.isOn) this.spawnHearts();
        });
},

        toggle() {
            this.loading = true;
            const newStatus = this.isOn ? 'closed' : 'open';
            this.isOn = newStatus === 'open';
            if (this.isOn) this.spawnHearts();

            fetch('/faucet/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ status: newStatus }),
            })
            .then(r => r.json())
            .then(() => { this.loading = false; })
            .catch(() => { this.loading = false; });
        },

        spawnHearts() {
            const container = document.getElementById('hearts');
            for (let i = 0; i < 6; i++) {
                setTimeout(() => {
                    const h = document.createElement('div');
                    h.className = 'heart';
                    h.innerText = ['♥','💛','✨'][Math.floor(Math.random()*3)];
                    h.style.left = (30 + Math.random() * 40) + '%';
                    h.style.top  = (40 + Math.random() * 20) + '%';
                    container.appendChild(h);
                    setTimeout(() => h.remove(), 1300);
                }, i * 120);
            }
        }
    }
}
</script>
</body>
</html>