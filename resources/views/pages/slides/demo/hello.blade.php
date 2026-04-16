<?php

use Livewire\Component;

new class extends Component {
    //
}; ?>

<x-slidewire::deck theme="neon" transition="slide" show-progress="true" show-controls="true">

    {{-- =============================================
         SLIDE 1: Title
    ============================================= --}}
    <x-slidewire::slide>
        <x-slidewire::title-slide
            overline="ENGLISH 1302 · Frankie Wiczarski"
            title="Is PHP Dead?"
            subtitle="The internet says yes. The data says no."
            variant="hero"
            align="center"
        />
    </x-slidewire::slide>


    {{-- =============================================
         SLIDE 2: You Are Using PHP Right Now
    ============================================= --}}
    <x-slidewire::slide>
        <div class="flex flex-col items-center justify-center h-full text-center gap-8 px-12">
            <x-slidewire::text type="heading" animation="slide-up" class="text-5xl font-bold">
                You Are Using PHP Right Now
            </x-slidewire::text>

            <x-slidewire::fragment :index="0">
                <p class="text-2xl text-gray-300 max-w-3xl">
                    Every time you visit a website, there is a
                    <span class="text-purple-400 font-semibold">72% chance</span>
                    it is powered by PHP.
                </p>
            </x-slidewire::fragment>

            <x-slidewire::fragment :index="1">
                <div class="grid grid-cols-3 gap-3 max-w-4xl w-full">
                    @foreach ([
                        ['/logos/wordpress.svg', 'WordPress',  '43% of all websites',    ''],
                        ['/logos/wikipedia.svg', 'Wikipedia',  'Runs on PHP',             'invert'],
                        ['/logos/facebook.svg',  'Facebook',   'Built on PHP originally', ''],
                        ['/logos/slack.svg',     'Slack',      'Communication Platform', ''],
                        ['/logos/etsy.svg',      'Etsy',       'Temu version of Amazon',  ''],
                        ['/logos/spotify.svg',   'Spotify',    'Streams music via PHP',   ''],
                        ['/logos/quora.svg',     'Quora',      'Q&A for every subject',   ''],
                        ['/logos/nasa.svg',      'NASA',       'nasa.gov runs on PHP',    ''],
                        ['/logos/canva.svg',     'Canva',      'Design tool built on PHP',''],
                    ] as [$logo, $name, $desc, $extra])
                        <x-slidewire::panel variant="glass" padding="md">
                            <div class="flex flex-col items-center gap-2 text-center">
                                <x-slidewire::image src="{{ $logo }}" alt="{{ $name }} logo" class="h-8 object-contain {{ $extra }}" />
                                <p class="font-bold text-purple-400">{{ $name }}</p>
                                <p class="text-xs text-gray-400">{{ $desc }}</p>
                            </div>
                        </x-slidewire::panel>
                    @endforeach
                </div>
            </x-slidewire::fragment>
        </div>
    </x-slidewire::slide>


    {{-- =============================================
         SLIDE 3: What Is PHP?
    ============================================= --}}
    <x-slidewire::slide>
        <div class="flex flex-col items-center justify-center h-full gap-8 px-12 text-center">
            <x-slidewire::text type="heading" animation="slide-up" class="text-5xl font-bold">
                What Is PHP?
            </x-slidewire::text>

            {{-- Technical definition --}}
            <div class="flex items-center justify-center gap-3 flex-wrap">
                <x-slidewire::panel variant="outlined" class="px-5 py-2">
                    <p class="text-base text-gray-300">
                        <span class="text-purple-400 font-semibold">PHP</span> - Hypertext Preprocessor &nbsp;·&nbsp;
                        Created by <span class="text-white font-medium">Rasmus Lerdorf</span> in
                        <span class="text-white font-medium">1994</span> &nbsp;·&nbsp;
                        A <span class="text-purple-400 font-semibold">server-side scripting language</span> for building dynamic web pages
                    </p>
                </x-slidewire::panel>
            </div>

            {{-- Analogy --}}
            <x-slidewire::fragment :index="0">
                <p class="text-xl text-gray-300 max-w-3xl leading-relaxed">
                    Think of a website like a <span class="text-purple-400 font-semibold">restaurant</span>.
                    The menu you see is the website. But in the kitchen, someone is preparing your order:
                    that's <span class="text-purple-400 font-semibold">PHP</span>.
                </p>
            </x-slidewire::fragment>

            {{-- Visual: browser → server → database flow --}}
            <x-slidewire::fragment :index="1">
                <div class="flex items-center justify-center gap-4 flex-wrap">

                    {{-- You --}}
                    <div class="flex flex-col items-center gap-2">
                        <div class="w-16 h-16 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center text-3xl">
                            🧑‍💻
                        </div>
                        <span class="text-sm text-gray-400">You</span>
                    </div>

                    {{-- Arrow 1 --}}
                    <div class="flex flex-col items-center gap-1">
                        <span class="text-purple-400 text-2xl">→</span>
                        <span class="text-xs text-gray-500">click a link</span>
                    </div>

                    {{-- Browser --}}
                    <div class="flex flex-col items-center gap-2">
                        <div class="w-16 h-16 rounded-2xl bg-blue-500/20 border border-blue-400/30 flex items-center justify-center text-3xl">
                            🌐
                        </div>
                        <span class="text-sm text-gray-400">Browser</span>
                    </div>

                    {{-- Arrow 2 --}}
                    <div class="flex flex-col items-center gap-1">
                        <span class="text-purple-400 text-2xl">→</span>
                        <span class="text-xs text-gray-500">asks server</span>
                    </div>

                    {{-- PHP Server (highlighted) --}}
                    <div class="flex flex-col items-center gap-2">
                        <div class="w-20 h-20 rounded-2xl bg-purple-500/30 border-2 border-purple-400 flex items-center justify-center text-4xl shadow-lg shadow-purple-500/20">
                            ⚙️
                        </div>
                        <span class="text-sm text-purple-300 font-bold">PHP Server</span>
                        <span class="text-xs text-gray-500">"the kitchen"</span>
                    </div>

                    {{-- Arrow 3 --}}
                    <div class="flex flex-col items-center gap-1">
                        <span class="text-purple-400 text-2xl">→</span>
                        <span class="text-xs text-gray-500">gets data</span>
                    </div>

                    {{-- Database --}}
                    <div class="flex flex-col items-center gap-2">
                        <div class="w-16 h-16 rounded-2xl bg-green-500/20 border border-green-400/30 flex items-center justify-center text-3xl">
                            🗄️
                        </div>
                        <span class="text-sm text-gray-400">Database</span>
                    </div>

                    {{-- Arrow 4 (return) --}}
                    <div class="flex flex-col items-center gap-1">
                        <span class="text-purple-400 text-2xl">→</span>
                        <span class="text-xs text-gray-500">builds page</span>
                    </div>

                    {{-- Page result --}}
                    <div class="flex flex-col items-center gap-2">
                        <div class="w-16 h-16 rounded-2xl bg-yellow-500/20 border border-yellow-400/30 flex items-center justify-center text-3xl">
                            📄
                        </div>
                        <span class="text-sm text-gray-400">Your page</span>
                    </div>

                </div>
            </x-slidewire::fragment>

            {{-- Key takeaway --}}
            <x-slidewire::fragment :index="2">
                <x-slidewire::panel variant="glass" class="max-w-2xl">
                    <p class="text-lg text-gray-200 leading-relaxed">
                        PHP works <span class="text-purple-400 font-semibold">invisibly</span>. You never see it, but it's
                        running behind every page load, login, and search on millions of websites.
                    </p>
                </x-slidewire::panel>
            </x-slidewire::fragment>
        </div>
    </x-slidewire::slide>


    {{-- =============================================
         SLIDE 4: PHP's Reputation Problem
    ============================================= --}}
    <x-slidewire::slide>
        <div class="flex flex-col items-center justify-center h-full text-center gap-8 px-12">
            <x-slidewire::text type="heading" animation="slide-up" class="text-5xl font-bold">
                So Why Does Everyone Say PHP Is Dying?
            </x-slidewire::text>

            <div class="grid grid-cols-3 gap-6 max-w-4xl w-full">
                <x-slidewire::fragment :index="0">
                    <x-slidewire::panel variant="outlined" title="#14" footer="TIOBE Index - down from top 5 in 2004">
                        <p class="text-gray-300 text-sm">Popularity ranking among all programming languages</p>
                    </x-slidewire::panel>
                </x-slidewire::fragment>

                <x-slidewire::fragment :index="1">
                    <x-slidewire::panel variant="outlined" title="15.2%" footer="New programmers choosing PHP first">
                        <p class="text-gray-300 text-sm">Fewer beginners are picking PHP as their entry language</p>
                    </x-slidewire::panel>
                </x-slidewire::fragment>

                <x-slidewire::fragment :index="2">
                    <x-slidewire::panel variant="outlined" title="18.2%" footer="Omisola, Zenrows">
                        <p class="text-gray-300 text-sm">Of all developers actively use PHP today</p>
                    </x-slidewire::panel>
                </x-slidewire::fragment>
            </div>
        </div>
    </x-slidewire::slide>


    {{-- =============================================
         SLIDE 5: Laravel (Vertical drill-down)
    ============================================= --}}
    <x-slidewire::vertical-slide>

        {{-- 5a: Introduction --}}
        <x-slidewire::slide class="bg-linear-to-br from-[#1a0a09] to-[#0d0d0d]">
            <div class="flex flex-col items-center justify-center h-full gap-8 text-center px-16">

                <div class="flex items-center gap-5">
                    <x-slidewire::image src="/logos/laravel.svg" alt="Laravel" class="w-16 h-16 drop-shadow-lg" animation="pop" />
                    <x-slidewire::text type="heading" class="text-7xl font-black tracking-tight text-white">
                        Laravel
                    </x-slidewire::text>
                </div>

                <x-slidewire::fragment :index="0">
                    <x-slidewire::panel variant="glass" class="max-w-2xl">
                        <p class="text-lg text-gray-300 leading-relaxed">
                            In <span class="text-white font-semibold">2011</span>, Taylor Otwell built Laravel on top of PHP,
                            because he believed <span class="italic text-[#FF2D20]">"PHP developers deserve elegant and powerful tools."</span>
                        </p>
                    </x-slidewire::panel>
                </x-slidewire::fragment>

                <x-slidewire::fragment :index="1">
                    <x-slidewire::steps-slide columns="3" style="cards">
                        <x-slidewire::step-item title="Artisan CLI" description="Generate anything from the terminal in seconds." />
                        <x-slidewire::step-item title="Eloquent ORM" description="Expressive database queries, no raw SQL needed." />
                        <x-slidewire::step-item title="Full Ecosystem" description="Auth, queues, cloud, and more - all first-party." />
                    </x-slidewire::steps-slide>
                </x-slidewire::fragment>

                <x-slidewire::fragment :index="2">
                    <p class="text-[#FF2D20] text-sm tracking-widest uppercase font-semibold">↓ What is Laravel doing today</p>
                </x-slidewire::fragment>
            </div>
        </x-slidewire::slide>

        {{-- 5b: Thriving stats --}}
        <x-slidewire::slide class="bg-linear-to-br from-[#1a0a09] to-[#0d0d0d]">
            <div class="flex flex-col items-center justify-center h-full gap-8 px-16">
                <x-slidewire::text type="heading" animation="slide-up" class="text-4xl font-bold text-center text-white">
                    Laravel Is Thriving, Not Surviving
                </x-slidewire::text>

                <div class="grid grid-cols-3 gap-5 w-full max-w-5xl">
                    <x-slidewire::fragment :index="0">
                        <x-slidewire::panel variant="glass" title="70" footer="Russell, Maintainable Podcast">
                            <p class="text-gray-300 text-sm">Full-time employees dedicated to the Laravel ecosystem</p>
                        </x-slidewire::panel>
                    </x-slidewire::fragment>

                    <x-slidewire::fragment :index="1">
                        <x-slidewire::panel variant="glass" title="$57M" footer="Festa, WorkOS, 2024">
                            <p class="text-gray-300 text-sm">Raised to expand PHP tooling and grow the ecosystem</p>
                        </x-slidewire::panel>
                    </x-slidewire::fragment>

                    <x-slidewire::fragment :index="2">
                        <x-slidewire::panel variant="glass" title="Laravel Cloud" footer='"A new era" - Otwell, 2025'>
                            <p class="text-gray-300 text-sm">First-party cloud platform launched for PHP apps</p>
                        </x-slidewire::panel>
                    </x-slidewire::fragment>
                </div>

                <x-slidewire::fragment :index="3">
                    <p class="text-gray-400 italic text-lg text-center max-w-2xl border-t border-white/10 pt-6">
                        Companies don't hire 70 people and raise <span class="text-[#FF2D20] font-semibold">$57M</span> for a dying technology.
                    </p>
                </x-slidewire::fragment>
            </div>
        </x-slidewire::slide>

    </x-slidewire::vertical-slide>


    {{-- =============================================
         SLIDE 6: The PHP Foundation
    ============================================= --}}
    <x-slidewire::slide theme="aurora">
        <x-slidewire::two-column-slide ratio="1:1" gap="xl" align="center">
            <x-slot name="left">
                <div class="flex flex-col gap-6">
                    <x-slidewire::text type="heading" animation="slide-up" class="text-5xl font-bold">
                        The PHP Foundation
                    </x-slidewire::text>

                    <x-slidewire::fragment :index="0">
                        <p class="text-xl text-gray-200 leading-relaxed">
                            A nonprofit backed by JetBrains, Automattic, and others, existing for one reason:
                            <span class="text-green-300 font-semibold italic">
                                "to ensure the long-term prosperity of the PHP language."
                            </span>
                        </p>
                    </x-slidewire::fragment>

                    <x-slidewire::fragment :index="1">
                        <p class="text-lg text-gray-300">
                            They even <em>acknowledge</em> the decline, and are funded specifically to reverse it.
                        </p>
                    </x-slidewire::fragment>
                </div>
            </x-slot>

            <x-slot name="right">
                <x-slidewire::fragment :index="2">
                    <x-slidewire::steps-slide columns="1" style="cards">
                        <x-slidewire::step-item
                            title="6 Full-Time Developers"
                            description="Dedicated exclusively to improving PHP. (Bergmann, PHP Foundation)"
                        />
                        <x-slidewire::step-item
                            title="Modern Features Added"
                            description="Readonly classes, Unicode string class, security audits. (Goral & Roose, JetBrains)"
                        />
                    </x-slidewire::steps-slide>
                </x-slidewire::fragment>
            </x-slot>
        </x-slidewire::two-column-slide>
    </x-slidewire::slide>


    {{-- =============================================
         SLIDE 7: Government Investment
    ============================================= --}}
    <x-slidewire::slide>
        <div class="flex flex-col items-center justify-center h-full gap-8 px-12 text-center">
            <x-slidewire::text type="heading" animation="slide-up" class="text-5xl font-bold">
                Even Governments Are Betting on PHP
            </x-slidewire::text>

            <x-slidewire::fragment :index="0">
                <x-slidewire::panel variant="glass" overline="🇩🇪 Germany's Sovereign Tech Agency" class="max-w-3xl text-left">
                    <p class="text-gray-300 text-lg leading-relaxed">
                        Created to invest in critical open-source infrastructure, the German government chose to fund PHP
                        because <span class="text-blue-300 font-semibold">approximately 75% of all websites</span> depend on it.
                        They funded improvements to security, distribution, documentation, and automated testing.
                    </p>
                </x-slidewire::panel>
            </x-slidewire::fragment>
        </div>
    </x-slidewire::slide>


    {{-- =============================================
         SLIDE 8: PHP Is Getting Better
    ============================================= --}}
    <x-slidewire::slide theme="white">
        <x-slidewire::steps-slide title="PHP Has Gotten Dramatically Better" columns="3" style="cards">
            <x-slidewire::step-item
                title="PHP 7: Speed Revolution"
                description="2–3× faster than PHP 5. Overnight, PHP became competitive again. (Omisola, Zenrows)"
            />
            <x-slidewire::step-item
                title="PHP 8: JIT Compiler"
                description="Just-In-Time compilation brought PHP closer to the speed of lower-level languages."
            />
            <x-slidewire::step-item
                title="PHP 8.4: Modern Standards"
                description="Property hooks, asymmetric visibility, and continued evolution. (Pątko, Fingoweb)"
            />
        </x-slidewire::steps-slide>
    </x-slidewire::slide>


    {{-- =============================================
         SLIDE 9: The Developer Split
    ============================================= --}}
    <x-slidewire::slide>
        <x-slidewire::two-column-slide ratio="1:1" gap="xl" align="start">
            <x-slot name="left">
                <x-slidewire::text type="heading" animation="slide-up" class="text-4xl font-bold mb-6">
                    What Do PHP Developers Think?
                </x-slidewire::text>

                <x-slidewire::fragment :index="0">
                    <x-slidewire::panel variant="glass" title="✅ The Optimists">
                        <p class="text-gray-300 leading-relaxed">
                            PHP is <em>"stable, mature, and practical"</em> - strong in 2026 with a mature ecosystem.
                            Laravel, WordPress, and PHP 8.x improvements are proof. (Hossain Ar, DEV Community)
                        </p>
                    </x-slidewire::panel>
                </x-slidewire::fragment>
            </x-slot>

            <x-slot name="right">
                <div class="flex flex-col justify-end h-full">
                    <x-slidewire::fragment :index="1">
                        <x-slidewire::panel variant="glass" title="⚠️ The Skeptics">
                            <p class="text-gray-300 leading-relaxed">
                                Fewer new developers choose PHP, which could mean fewer jobs regardless of the language's quality.
                                Fintech and cloud-native systems increasingly prefer Python, Go, or Node.js. (Shkarubo, DashDevs)
                            </p>
                        </x-slidewire::panel>
                    </x-slidewire::fragment>

                    <x-slidewire::fragment :index="2">
                        <p class="text-lg text-gray-300 mt-6 italic">
                            The debate isn't whether PHP is good. It's whether <em>enough new developers</em> will choose it.
                        </p>
                    </x-slidewire::fragment>
                </div>
            </x-slot>
        </x-slidewire::two-column-slide>
    </x-slidewire::slide>


    {{-- =============================================
         SLIDE 10: My Argument / Call to Action
    ============================================= --}}
    <x-slidewire::slide theme="aurora">
        <div class="flex flex-col items-center justify-center h-full text-center gap-8 px-12">
            <x-slidewire::text type="heading" animation="slide-up" class="text-5xl font-bold">
                PHP Is Not Dying. It Is Evolving.
            </x-slidewire::text>

            <x-slidewire::fragment :index="0">
                <p class="text-xl text-gray-200 max-w-3xl">
                    The evidence is clear: a government is funding it, a 70-person company is growing on top of it,
                    a foundation of full-time developers is improving it, and it still powers
                    <strong>72% of the internet</strong>.
                </p>
            </x-slidewire::fragment>

            <x-slidewire::fragment :index="1">
                <x-slidewire::steps-slide columns="3" style="cards">
                    <x-slidewire::step-item
                        title="For Job Seekers"
                        description="PHP developers are still in demand. The web isn't going anywhere."
                    />
                    <x-slidewire::step-item
                        title="For Beginners"
                        description="Learning PHP with Laravel is a practical, employable skill."
                    />
                    <x-slidewire::step-item
                        title="For Everyone"
                        description='The websites you use every day depend on this "dying" language.'
                    />
                </x-slidewire::steps-slide>
            </x-slidewire::fragment>
        </div>
    </x-slidewire::slide>


    {{-- =============================================
         SLIDE 11: Conclusion
    ============================================= --}}
    <x-slidewire::slide>
        <x-slidewire::title-slide
            overline="Conclusion"
            title="30 Years Old. Still Building the Web."
            subtitle="Don't believe the headlines. The future of the internet is still being written in PHP."
            variant="hero"
            align="center"
        />
    </x-slidewire::slide>

</x-slidewire::deck>
