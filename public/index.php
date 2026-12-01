
<?php
$pageTitle = 'Invest Globally. Build Your Financial Future.';
$bodyClass = 'bg-white text-gray-900 antialiased';

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../components/shared/head.php';
require_once __DIR__ . '/../components/public/header.php';
?>

<main class="overflow-hidden">

    <!-- HERO -->
    <section class="relative bg-[#F7F9FB]">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="grid lg:grid-cols-2 gap-10 items-center min-h-[570px] py-16 lg:py-20">

                <div class="relative z-10 max-w-xl">
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 text-emerald-700 px-4 py-2 text-xs font-semibold mb-6">
                        <i class="fa-solid fa-globe"></i>
                        INVESTMENT OPPORTUNITIES WITHOUT BORDERS
                    </span>

                    <div id="heroSlides">
                        <div class="hero-slide">
                            <h1 class="text-4xl sm:text-5xl lg:text-[58px] leading-[1.08] font-bold tracking-tight text-[#0B1F33]">
                                Make your money work towards your <span class="text-[#0F9D78]">future.</span>
                            </h1>
                            <p class="mt-6 text-base sm:text-lg leading-8 text-gray-600 max-w-lg">
                                Explore investment opportunities, monitor your portfolio and make informed financial decisions with one connected investment platform.
                            </p>
                        </div>

                        <div class="hero-slide hidden">
                            <h1 class="text-4xl sm:text-5xl lg:text-[58px] leading-[1.08] font-bold tracking-tight text-[#0B1F33]">
                                Discover opportunities. <span class="text-[#0F9D78]">Invest with clarity.</span>
                            </h1>
                            <p class="mt-6 text-base sm:text-lg leading-8 text-gray-600 max-w-lg">
                                Access a range of investment products with transparent information, clear terms and tools to help you track your financial journey.
                            </p>
                        </div>

                        <div class="hero-slide hidden">
                            <h1 class="text-4xl sm:text-5xl lg:text-[58px] leading-[1.08] font-bold tracking-tight text-[#0B1F33]">
                                Your financial journey, <span class="text-[#0F9D78]">all in one place.</span>
                            </h1>
                            <p class="mt-6 text-base sm:text-lg leading-8 text-gray-600 max-w-lg">
                                Keep track of your investments, account activity and portfolio information through a simple, intuitive experience.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-4 mt-8">
                        <a href="../auth/register.php"
                           class="inline-flex items-center gap-3 bg-[#0B1F33] hover:bg-[#163A59] text-white px-6 py-3.5 rounded-lg font-semibold text-sm transition">
                            Get started
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                        <a href="how-it-works.php"
                           class="inline-flex items-center gap-2 text-[#0B1F33] hover:text-[#0F9D78] font-semibold text-sm transition">
                            How it works
                            <i class="fa-solid fa-circle-play"></i>
                        </a>
                    </div>

                    <div class="flex items-center gap-2 mt-9">
                        <button class="hero-dot w-7 h-1.5 rounded-full bg-[#0F9D78]" data-slide="0" aria-label="Show slide 1"></button>
                        <button class="hero-dot w-2 h-1.5 rounded-full bg-gray-300" data-slide="1" aria-label="Show slide 2"></button>
                        <button class="hero-dot w-2 h-1.5 rounded-full bg-gray-300" data-slide="2" aria-label="Show slide 3"></button>
                    </div>
                </div>

                <div class="relative">
                    <div class="absolute -inset-5 bg-emerald-100/60 rounded-full blur-3xl"></div>

                    <div class="relative h-[340px] sm:h-[430px] lg:h-[470px] rounded-3xl overflow-hidden">
                        <img
                            src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=85"
                            alt="Modern global business district"
                            class="w-full h-full object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0B1F33]/80 via-[#0B1F33]/10 to-transparent"></div>

                        <div class="absolute bottom-7 left-7 right-7 text-white">
                            <div class="flex items-center gap-2 text-xs uppercase tracking-widest text-white/80 mb-3">
                                <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>
                                A connected investment experience
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-semibold max-w-sm">
                                Think beyond borders. Plan beyond today.
                            </h2>
                            <p class="text-sm text-white/75 mt-3 max-w-sm">
                                Explore opportunities across markets and investment categories.
                            </p>
                        </div>
                    </div>

                    <div class="absolute -bottom-5 -left-3 sm:left-0 bg-white rounded-xl shadow-xl border border-gray-100 p-4 max-w-[220px]">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center">
                                <i class="fa-solid fa-chart-line"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Portfolio overview</p>
                                <p class="font-bold text-[#0B1F33] text-sm">One connected view</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- ILLUSTRATIVE MARKET TICKER -->
    <section class="bg-[#071522] text-white py-4">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="flex items-center justify-between gap-5 flex-wrap">
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-gray-300">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    Market snapshot
                </div>

                <div class="flex items-center gap-x-8 gap-y-3 flex-wrap text-xs">
                    <div>
                        <span class="text-gray-400">S&P 500</span>
                        <span class="font-semibold ml-2">Illustrative</span>
                    </div>
                    <div>
                        <span class="text-gray-400">NASDAQ</span>
                        <span class="font-semibold ml-2">Illustrative</span>
                    </div>
                    <div>
                        <span class="text-gray-400">FTSE 100</span>
                        <span class="font-semibold ml-2">Illustrative</span>
                    </div>
                    <div>
                        <span class="text-gray-400">Gold</span>
                        <span class="font-semibold ml-2">Illustrative</span>
                    </div>
                    <div>
                        <span class="text-gray-400">Global markets</span>
                        <span class="font-semibold ml-2 text-emerald-400">Explore</span>
                    </div>
                </div>
            </div>
            <p class="text-[10px] text-gray-500 mt-2">
                Illustrative labels only. Market prices and movements are not live data.
            </p>
        </div>
    </section>


    <!-- PLATFORM BENEFITS -->
    <section class="py-16 sm:py-20">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="grid grid-cols-2 md:grid-cols-5 gap-8 text-center">

                <div class="space-y-3">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-50 text-[#0F9D78] flex items-center justify-center text-xl">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <h3 class="font-semibold text-sm text-[#0B1F33]">Investment choices</h3>
                    <p class="text-xs text-gray-500 leading-5">Explore different investment categories.</p>
                </div>

                <div class="space-y-3">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-magnifying-glass-chart"></i>
                    </div>
                    <h3 class="font-semibold text-sm text-[#0B1F33]">Clear information</h3>
                    <p class="text-xs text-gray-500 leading-5">Review product details and terms.</p>
                </div>

                <div class="space-y-3">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-earth-americas"></i>
                    </div>
                    <h3 class="font-semibold text-sm text-[#0B1F33]">Global perspective</h3>
                    <p class="text-xs text-gray-500 leading-5">A platform designed with global markets in mind.</p>
                </div>

                <div class="space-y-3">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                    <h3 class="font-semibold text-sm text-[#0B1F33]">Portfolio insights</h3>
                    <p class="text-xs text-gray-500 leading-5">Keep track of your investment activity.</p>
                </div>

                <div class="space-y-3">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 class="font-semibold text-sm text-[#0B1F33]">Security focused</h3>
                    <p class="text-xs text-gray-500 leading-5">Account controls and security features.</p>
                </div>

            </div>
        </div>
    </section>


    <!-- LEARN / INVEST / MANAGE -->
    <section class="bg-[#F7F9FB] py-16 sm:py-20">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">

            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs uppercase tracking-[.2em] font-bold text-[#0F9D78]">Your investment journey</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#0B1F33] mt-3">A complete experience for every investor</h2>
                <p class="text-gray-500 mt-4 leading-7">
                    From understanding investment opportunities to monitoring your portfolio, find the tools and information you need in one place.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-6">

                <article class="bg-white border border-gray-200 rounded-2xl p-7 shadow-sm hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-book-open"></i>
                        </div>
                        <span class="text-xs font-semibold text-gray-400">01</span>
                    </div>
                    <h3 class="text-xl font-bold text-[#0B1F33] mt-6">Learn</h3>
                    <p class="text-sm text-gray-500 mt-2 leading-6">Understand investment concepts and evaluate opportunities before making decisions.</p>
                    <ul class="space-y-3 mt-6 text-sm text-gray-600">
                        <li><i class="fa-solid fa-check text-[#0F9D78] mr-2"></i>Investment education</li>
                        <li><i class="fa-solid fa-check text-[#0F9D78] mr-2"></i>Product information</li>
                        <li><i class="fa-solid fa-check text-[#0F9D78] mr-2"></i>Risk awareness</li>
                    </ul>
                    <a href="resources.php" class="inline-flex mt-7 bg-[#0B1F33] text-white rounded-lg px-5 py-3 text-xs font-semibold hover:bg-[#163A59] transition">
                        Explore resources <i class="fa-solid fa-arrow-right ml-2"></i>
                    </a>
                </article>

                <article class="bg-white border border-gray-200 rounded-2xl p-7 shadow-sm hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-[#0F9D78] flex items-center justify-center text-xl">
                            <i class="fa-solid fa-arrow-trend-up"></i>
                        </div>
                        <span class="text-xs font-semibold text-gray-400">02</span>
                    </div>
                    <h3 class="text-xl font-bold text-[#0B1F33] mt-6">Invest</h3>
                    <p class="text-sm text-gray-500 mt-2 leading-6">Browse available opportunities and review their terms, objectives and associated risks.</p>
                    <ul class="space-y-3 mt-6 text-sm text-gray-600">
                        <li><i class="fa-solid fa-check text-[#0F9D78] mr-2"></i>Browse opportunities</li>
                        <li><i class="fa-solid fa-check text-[#0F9D78] mr-2"></i>Review investment terms</li>
                        <li><i class="fa-solid fa-check text-[#0F9D78] mr-2"></i>Understand eligibility</li>
                    </ul>
                    <a href="investments.php" class="inline-flex mt-7 bg-[#0F9D78] text-white rounded-lg px-5 py-3 text-xs font-semibold hover:bg-[#087A5D] transition">
                        Explore investments <i class="fa-solid fa-arrow-right ml-2"></i>
                    </a>
                </article>

                <article class="bg-white border border-gray-200 rounded-2xl p-7 shadow-sm hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-chart-column"></i>
                        </div>
                        <span class="text-xs font-semibold text-gray-400">03</span>
                    </div>
                    <h3 class="text-xl font-bold text-[#0B1F33] mt-6">Manage</h3>
                    <p class="text-sm text-gray-500 mt-2 leading-6">Keep an eye on your holdings, account activity and investment progress.</p>
                    <ul class="space-y-3 mt-6 text-sm text-gray-600">
                        <li><i class="fa-solid fa-check text-[#0F9D78] mr-2"></i>Portfolio overview</li>
                        <li><i class="fa-solid fa-check text-[#0F9D78] mr-2"></i>Transaction history</li>
                        <li><i class="fa-solid fa-check text-[#0F9D78] mr-2"></i>Account statements</li>
                    </ul>
                    <a href="../auth/register.php" class="inline-flex mt-7 bg-[#0B1F33] text-white rounded-lg px-5 py-3 text-xs font-semibold hover:bg-[#163A59] transition">
                        Open an account <i class="fa-solid fa-arrow-right ml-2"></i>
                    </a>
                </article>

            </div>
        </div>
    </section>


    <!-- WHY CHOOSE US -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">

            <div class="max-w-2xl mb-12">
                <span class="text-xs uppercase tracking-[.2em] font-bold text-[#0F9D78]">Why InvestGlobal?</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#0B1F33] mt-3">A smarter way to approach investing</h2>
                <p class="text-gray-500 leading-7 mt-4">
                    Investing should feel informed and organised. Our platform brings investment information, portfolio visibility and account tools together.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-12">

                <div>
                    <div class="text-[#0F9D78] text-2xl mb-4"><i class="fa-solid fa-globe"></i></div>
                    <h3 class="font-bold text-lg text-[#0B1F33]">A global outlook</h3>
                    <p class="text-sm text-gray-500 leading-7 mt-3">Explore opportunities designed for different markets, subject to local availability and eligibility.</p>
                </div>

                <div>
                    <div class="text-[#0F9D78] text-2xl mb-4"><i class="fa-solid fa-list-check"></i></div>
                    <h3 class="font-bold text-lg text-[#0B1F33]">Structured investing</h3>
                    <p class="text-sm text-gray-500 leading-7 mt-3">Review investment details, understand the process and keep your investment activity organised.</p>
                </div>

                <div>
                    <div class="text-[#0F9D78] text-2xl mb-4"><i class="fa-solid fa-chart-line"></i></div>
                    <h3 class="font-bold text-lg text-[#0B1F33]">Portfolio visibility</h3>
                    <p class="text-sm text-gray-500 leading-7 mt-3">See your holdings, investment values and transaction history from your investor account.</p>
                </div>

                <div>
                    <div class="text-[#0F9D78] text-2xl mb-4"><i class="fa-solid fa-file-shield"></i></div>
                    <h3 class="font-bold text-lg text-[#0B1F33]">Clear documentation</h3>
                    <p class="text-sm text-gray-500 leading-7 mt-3">Access relevant account documents, investment information and transaction records.</p>
                </div>

                <div>
                    <div class="text-[#0F9D78] text-2xl mb-4"><i class="fa-solid fa-wallet"></i></div>
                    <h3 class="font-bold text-lg text-[#0B1F33]">Account management</h3>
                    <p class="text-sm text-gray-500 leading-7 mt-3">View cash activity, track funding records and follow eligible redemption and withdrawal processes.</p>
                </div>

                <div>
                    <div class="text-[#0F9D78] text-2xl mb-4"><i class="fa-solid fa-user-shield"></i></div>
                    <h3 class="font-bold text-lg text-[#0B1F33]">Account controls</h3>
                    <p class="text-sm text-gray-500 leading-7 mt-3">Manage your profile and security preferences through a dedicated investor experience.</p>
                </div>

            </div>
        </div>
    </section>


    <!-- EXTENDED FEATURES -->
    <section class="bg-[#F7F9FB] py-20">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">

            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs uppercase tracking-[.2em] font-bold text-[#0F9D78]">More than an investment account</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#0B1F33] mt-3">Tools and insights for your journey</h2>
                <p class="text-gray-500 leading-7 mt-4">A connected experience to help you understand, monitor and manage your investments.</p>
            </div>

            <div class="grid md:grid-cols-2 gap-7">

                <article class="group relative min-h-[330px] rounded-2xl overflow-hidden bg-white shadow-sm border border-gray-200">
                    <img src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1000&q=85"
                         alt="Professionals reviewing financial information"
                         class="absolute inset-0 w-full h-full object-cover transition duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#071522] via-[#071522]/55 to-transparent"></div>
                    <div class="relative z-10 flex flex-col justify-end min-h-[330px] p-7 text-white">
                        <span class="text-xs uppercase tracking-widest text-emerald-300">Market knowledge</span>
                        <h3 class="text-2xl font-bold mt-2">Economic insights</h3>
                        <p class="text-sm text-white/75 mt-3 max-w-md leading-6">Explore educational material and market-related information to support a more informed investment process.</p>
                        <a href="resources.php" class="mt-5 text-sm font-semibold text-white">Explore resources <i class="fa-solid fa-arrow-right ml-2"></i></a>
                    </div>
                </article>

                <article class="group relative min-h-[330px] rounded-2xl overflow-hidden bg-white shadow-sm border border-gray-200">
                    <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1000&q=85"
                         alt="Business professionals analysing reports"
                         class="absolute inset-0 w-full h-full object-cover transition duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#071522] via-[#071522]/55 to-transparent"></div>
                    <div class="relative z-10 flex flex-col justify-end min-h-[330px] p-7 text-white">
                        <span class="text-xs uppercase tracking-widest text-emerald-300">Investor education</span>
                        <h3 class="text-2xl font-bold mt-2">Investment education</h3>
                        <p class="text-sm text-white/75 mt-3 max-w-md leading-6">Build your understanding of investment products, risk, diversification and portfolio management.</p>
                        <a href="resources.php" class="mt-5 text-sm font-semibold text-white">Start learning <i class="fa-solid fa-arrow-right ml-2"></i></a>
                    </div>
                </article>

            </div>

            <div class="mt-10 flex flex-wrap justify-center items-center gap-8 text-center">
                <div>
                    <p class="text-3xl font-bold text-[#0B1F33]">One</p>
                    <p class="text-xs text-gray-500 mt-1">Connected platform</p>
                </div>
                <div class="hidden sm:block w-px h-10 bg-gray-300"></div>
                <div>
                    <p class="text-3xl font-bold text-[#0B1F33]">Multiple</p>
                    <p class="text-xs text-gray-500 mt-1">Investment categories</p>
                </div>
                <div class="hidden sm:block w-px h-10 bg-gray-300"></div>
                <div>
                    <p class="text-3xl font-bold text-[#0B1F33]">Clear</p>
                    <p class="text-xs text-gray-500 mt-1">Portfolio visibility</p>
                </div>
            </div>

        </div>
    </section>


    <!-- INVESTMENT CATEGORIES STRIP -->
    <section class="bg-[#0B1F33] py-9">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-7">
                <div class="max-w-sm">
                    <h2 class="text-white text-xl font-bold">Investment categories</h2>
                    <p class="text-sm text-gray-300 mt-2">Explore different types of investment opportunities and learn how they work.</p>
                </div>

                <div class="grid grid-cols-3 sm:grid-cols-6 gap-5 text-center text-white">
                    <div><i class="fa-solid fa-building-columns text-xl text-emerald-400"></i><p class="text-xs mt-2">Fixed income</p></div>
                    <div><i class="fa-solid fa-chart-line text-xl text-emerald-400"></i><p class="text-xs mt-2">Equities</p></div>
                    <div><i class="fa-solid fa-landmark text-xl text-emerald-400"></i><p class="text-xs mt-2">Funds</p></div>
                    <div><i class="fa-solid fa-city text-xl text-emerald-400"></i><p class="text-xs mt-2">Real assets</p></div>
                    <div><i class="fa-solid fa-coins text-xl text-emerald-400"></i><p class="text-xs mt-2">Commodities</p></div>
                    <div><i class="fa-solid fa-briefcase text-xl text-emerald-400"></i><p class="text-xs mt-2">Other products</p></div>
                </div>
            </div>
        </div>
    </section>


    <!-- FEATURED INVESTMENT PRODUCTS -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">

            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-5 mb-10">
                <div>
                    <span class="text-xs uppercase tracking-[.2em] font-bold text-[#0F9D78]">Explore opportunities</span>
                    <h2 class="text-3xl font-bold text-[#0B1F33] mt-3">Find an investment that fits your goals</h2>
                    <p class="text-sm text-gray-500 mt-3">Explore sample product categories available on the platform.</p>
                </div>
                <a href="investments.php" class="text-sm font-semibold text-[#0F9D78] hover:text-[#087A5D] whitespace-nowrap">
                    View all investments <i class="fa-solid fa-arrow-right ml-2"></i>
                </a>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

                <article class="border border-gray-200 rounded-2xl overflow-hidden hover:shadow-lg transition">
                    <div class="h-44 bg-[#E7EEF4] relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=800&q=80" alt="Modern commercial buildings" class="w-full h-full object-cover">
                        <span class="absolute top-4 left-4 bg-white text-[#0B1F33] rounded-full px-3 py-1 text-[10px] font-bold">ILLUSTRATIVE CATEGORY</span>
                    </div>
                    <div class="p-6">
                        <p class="text-xs text-[#0F9D78] font-semibold">REAL ASSETS</p>
                        <h3 class="font-bold text-lg text-[#0B1F33] mt-2">Property and infrastructure</h3>
                        <p class="text-sm text-gray-500 leading-6 mt-3">Explore products connected to property and infrastructure-related investment strategies.</p>
                        <a href="investments.php" class="inline-flex mt-5 text-sm font-semibold text-[#0B1F33]">Explore category <i class="fa-solid fa-arrow-right ml-2"></i></a>
                    </div>
                </article>

                <article class="border border-gray-200 rounded-2xl overflow-hidden hover:shadow-lg transition">
                    <div class="h-44 bg-[#E7EEF4] relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&w=800&q=80" alt="Financial market chart" class="w-full h-full object-cover">
                        <span class="absolute top-4 left-4 bg-white text-[#0B1F33] rounded-full px-3 py-1 text-[10px] font-bold">ILLUSTRATIVE CATEGORY</span>
                    </div>
                    <div class="p-6">
                        <p class="text-xs text-[#0F9D78] font-semibold">MARKET INSTRUMENTS</p>
                        <h3 class="font-bold text-lg text-[#0B1F33] mt-2">Stocks and market instruments</h3>
                        <p class="text-sm text-gray-500 leading-6 mt-3">Discover market-linked investment products and learn about their potential risks and characteristics.</p>
                        <a href="investments.php" class="inline-flex mt-5 text-sm font-semibold text-[#0B1F33]">Explore category <i class="fa-solid fa-arrow-right ml-2"></i></a>
                    </div>
                </article>

                <article class="border border-gray-200 rounded-2xl overflow-hidden hover:shadow-lg transition">
                    <div class="h-44 bg-[#E7EEF4] relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=800&q=80" alt="Financial planning and documents" class="w-full h-full object-cover">
                        <span class="absolute top-4 left-4 bg-white text-[#0B1F33] rounded-full px-3 py-1 text-[10px] font-bold">ILLUSTRATIVE CATEGORY</span>
                    </div>
                    <div class="p-6">
                        <p class="text-xs text-[#0F9D78] font-semibold">INCOME PRODUCTS</p>
                        <h3 class="font-bold text-lg text-[#0B1F33] mt-2">Income-oriented products</h3>
                        <p class="text-sm text-gray-500 leading-6 mt-3">Learn about products designed around income objectives, their terms and associated risks.</p>
                        <a href="investments.php" class="inline-flex mt-5 text-sm font-semibold text-[#0B1F33]">Explore category <i class="fa-solid fa-arrow-right ml-2"></i></a>
                    </div>
                </article>

            </div>
        </div>
    </section>


    <!-- REFERRAL / ACCOUNT BENEFITS -->
    <section class="bg-[#F7F9FB] py-16">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">

                <div>
                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-[#0F9D78] flex items-center justify-center text-2xl">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-[#0B1F33] mt-6">Investing is better with a community</h2>
                    <p class="text-gray-500 leading-7 mt-4">
                        Share useful investment resources and invite others to explore the platform. Any referral programme, eligibility criteria and benefits will be clearly communicated where available.
                    </p>
                    <a href="../auth/register.php" class="inline-flex mt-6 bg-[#0B1F33] text-white px-6 py-3 rounded-lg text-sm font-semibold hover:bg-[#163A59] transition">
                        Create an account <i class="fa-solid fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <div class="bg-white rounded-2xl border border-gray-200 p-7 sm:p-9">
                    <h3 class="font-bold text-xl text-[#0B1F33]">Your account, your overview</h3>
                    <p class="text-sm text-gray-500 mt-2">A central place to follow your investment activity.</p>

                    <div class="space-y-5 mt-7">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-emerald-50 text-[#0F9D78] flex items-center justify-center"><i class="fa-solid fa-wallet"></i></div>
                            <div><h4 class="text-sm font-semibold text-[#0B1F33]">Cash account</h4><p class="text-xs text-gray-500 mt-1">Review available cash and funding activity.</p></div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center"><i class="fa-solid fa-chart-pie"></i></div>
                            <div><h4 class="text-sm font-semibold text-[#0B1F33]">Investment portfolio</h4><p class="text-xs text-gray-500 mt-1">Monitor your holdings and investment records.</p></div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center"><i class="fa-solid fa-file-invoice"></i></div>
                            <div><h4 class="text-sm font-semibold text-[#0B1F33]">Transactions and documents</h4><p class="text-xs text-gray-500 mt-1">Keep track of account activity and records.</p></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- FUNDING AND WITHDRAWALS -->
    <section class="py-16">
        <div class="max-w-5xl mx-auto px-5 sm:px-8 text-center">
            <span class="text-xs uppercase tracking-[.2em] font-bold text-[#0F9D78]">Account management</span>
            <h2 class="text-3xl font-bold text-[#0B1F33] mt-3">Stay in control of your money</h2>
            <p class="text-sm text-gray-500 mt-4 max-w-2xl mx-auto leading-7">
                Follow your cash account activity, review funding records and understand the process for eligible redemptions and withdrawals.
            </p>

            <div class="grid sm:grid-cols-2 gap-5 mt-10 text-left">
                <div class="border border-gray-200 rounded-xl p-6">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#0F9D78] flex items-center justify-center"><i class="fa-solid fa-arrow-down-to-bracket"></i></div>
                    <h3 class="font-bold text-[#0B1F33] mt-4">Funding your account</h3>
                    <p class="text-sm text-gray-500 leading-6 mt-2">Understand how funds are added to your cash account through supported funding methods.</p>
                </div>
                <div class="border border-gray-200 rounded-xl p-6">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center"><i class="fa-solid fa-arrow-up-from-bracket"></i></div>
                    <h3 class="font-bold text-[#0B1F33] mt-4">Withdrawals and redemptions</h3>
                    <p class="text-sm text-gray-500 leading-6 mt-2">Understand the difference between redeeming an investment and withdrawing settled cash.</p>
                </div>
            </div>

            <a href="how-it-works.php" class="inline-flex mt-8 bg-[#0F9D78] hover:bg-[#087A5D] text-white px-6 py-3 rounded-lg text-sm font-semibold transition">
                Understand the process <i class="fa-solid fa-arrow-right ml-2"></i>
            </a>
        </div>
    </section>


    <!-- THREE STEPS -->
    <section class="bg-[#EEF2F6] py-20">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="text-center max-w-2xl mx-auto">
                <span class="text-xs uppercase tracking-[.2em] font-bold text-[#0F9D78]">Getting started</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#0B1F33] mt-3">Start your investment journey in 3 steps</h2>
                <p class="text-sm text-gray-500 mt-4 leading-7">The onboarding process is designed to guide you through account setup and eligibility checks.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-10 mt-14 relative">

                <div class="hidden md:block absolute top-8 left-[20%] right-[20%] border-t-2 border-dashed border-gray-300"></div>

                <div class="relative text-center">
                    <div class="relative z-10 w-16 h-16 rounded-full bg-[#0B1F33] text-white flex items-center justify-center text-xl font-bold mx-auto shadow-lg">1</div>
                    <h3 class="font-bold text-lg text-[#0B1F33] mt-6">Register</h3>
                    <p class="text-sm text-gray-500 leading-6 mt-2 max-w-xs mx-auto">Create your account and provide the information required to begin onboarding.</p>
                </div>

                <div class="relative text-center">
                    <div class="relative z-10 w-16 h-16 rounded-full bg-[#0B1F33] text-white flex items-center justify-center text-xl font-bold mx-auto shadow-lg">2</div>
                    <h3 class="font-bold text-lg text-[#0B1F33] mt-6">Verify</h3>
                    <p class="text-sm text-gray-500 leading-6 mt-2 max-w-xs mx-auto">Complete the applicable identity, address and investor suitability checks.</p>
                </div>

                <div class="relative text-center">
                    <div class="relative z-10 w-16 h-16 rounded-full bg-[#0B1F33] text-white flex items-center justify-center text-xl font-bold mx-auto shadow-lg">3</div>
                    <h3 class="font-bold text-lg text-[#0B1F33] mt-6">Explore and invest</h3>
                    <p class="text-sm text-gray-500 leading-6 mt-2 max-w-xs mx-auto">Once eligible and approved, explore available opportunities and review their terms before investing.</p>
                </div>

            </div>

            <div class="text-center mt-12">
                <a href="../auth/register.php" class="inline-flex bg-[#0F9D78] hover:bg-[#087A5D] text-white px-7 py-3.5 rounded-lg text-sm font-semibold transition">
                    Open your account <i class="fa-solid fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>


    <!-- GLOBAL INVESTING FEATURE -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="relative bg-[#0B1F33] rounded-3xl overflow-hidden">
                <div class="absolute inset-0 opacity-20">
                    <img src="https://images.unsplash.com/photo-1526304640581-d334cdbbf45e?auto=format&fit=crop&w=1600&q=85"
                         alt="" class="w-full h-full object-cover">
                </div>

                <div class="relative grid lg:grid-cols-2 items-center">
                    <div class="p-8 sm:p-12 lg:p-14">
                        <span class="text-xs uppercase tracking-[.2em] text-emerald-300 font-bold">A global perspective</span>
                        <h2 class="text-3xl sm:text-4xl font-bold text-white mt-4 leading-tight">Connect with investment opportunities across markets</h2>
                        <p class="text-gray-300 leading-7 mt-5 text-sm">
                            Explore investment products with information about their markets, currencies, objectives, risks and eligibility requirements. Availability depends on the investor's jurisdiction and applicable regulations.
                        </p>
                        <a href="investments.php" class="inline-flex mt-7 bg-[#0F9D78] hover:bg-[#087A5D] text-white px-6 py-3 rounded-lg text-sm font-semibold transition">
                            Explore opportunities <i class="fa-solid fa-arrow-right ml-2"></i>
                        </a>
                    </div>

                    <div class="hidden lg:block h-full min-h-[400px]">
                        <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1000&q=85"
                             alt="International business district" class="w-full h-full object-cover opacity-80">
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- MARKET OVERVIEW / ANALYSIS -->
    <section class="bg-[#F7F9FB] py-20">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">

            <div class="text-center max-w-2xl mx-auto">
                <span class="text-xs uppercase tracking-[.2em] font-bold text-[#0F9D78]">Market awareness</span>
                <h2 class="text-3xl font-bold text-[#0B1F33] mt-3">Stay informed about the markets</h2>
                <p class="text-sm text-gray-500 mt-4 leading-7">
                    Build your market knowledge with educational resources and product information. Live market data is not connected in this prototype.
                </p>
            </div>

            <div class="mt-10 bg-white border border-gray-200 rounded-2xl p-5 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-100 pb-5">
                    <div>
                        <h3 class="font-bold text-[#0B1F33]">Market overview</h3>
                        <p class="text-xs text-gray-500 mt-1">Illustrative interface preview</p>
                    </div>
                    <span class="inline-flex items-center gap-2 text-xs text-amber-700 bg-amber-50 rounded-full px-3 py-2 font-semibold">
                        <i class="fa-solid fa-circle-info"></i>
                        Demo data unavailable
                    </span>
                </div>

                <div class="grid sm:grid-cols-3 gap-4 mt-6">
                    <div class="bg-[#F7F9FB] rounded-xl p-5">
                        <p class="text-xs text-gray-500">Equity markets</p>
                        <p class="text-lg font-bold text-[#0B1F33] mt-2">No live data</p>
                        <p class="text-xs text-gray-400 mt-1">Data provider not connected</p>
                    </div>
                    <div class="bg-[#F7F9FB] rounded-xl p-5">
                        <p class="text-xs text-gray-500">Fixed income</p>
                        <p class="text-lg font-bold text-[#0B1F33] mt-2">No live data</p>
                        <p class="text-xs text-gray-400 mt-1">Data provider not connected</p>
                    </div>
                    <div class="bg-[#F7F9FB] rounded-xl p-5">
                        <p class="text-xs text-gray-500">Commodities</p>
                        <p class="text-lg font-bold text-[#0B1F33] mt-2">No live data</p>
                        <p class="text-xs text-gray-400 mt-1">Data provider not connected</p>
                    </div>
                </div>

                <div class="mt-6 h-48 rounded-xl border border-dashed border-gray-200 flex flex-col items-center justify-center text-center">
                    <div class="w-12 h-12 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-chart-area"></i>
                    </div>
                    <p class="text-sm font-semibold text-gray-600 mt-3">Market chart preview</p>
                    <p class="text-xs text-gray-400 mt-1">Connect an authorised market data source to display live information.</p>
                </div>
            </div>

        </div>
    </section>


    <!-- FINAL CTA -->
    <section class="py-20">
        <div class="max-w-5xl mx-auto px-5 sm:px-8">
            <div class="bg-[#0B1F33] rounded-3xl p-8 sm:p-12 text-center">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-white/10 text-emerald-300 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-arrow-trend-up"></i>
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-white mt-6">Take the next step in your financial journey</h2>
                <p class="text-gray-300 max-w-xl mx-auto mt-4 leading-7 text-sm">
                    Create an account, explore available investment opportunities and get a clearer view of your financial activity.
                </p>
                <div class="flex flex-wrap justify-center gap-4 mt-8">
                    <a href="../auth/register.php" class="bg-[#0F9D78] hover:bg-[#087A5D] text-white px-7 py-3.5 rounded-lg text-sm font-semibold transition">
                        Get started <i class="fa-solid fa-arrow-right ml-2"></i>
                    </a>
                    <a href="investments.php" class="border border-white/30 hover:bg-white/10 text-white px-7 py-3.5 rounded-lg text-sm font-semibold transition">
                        Browse investments
                    </a>
                </div>
            </div>
        </div>
    </section>


    <!-- RISK DISCLOSURE -->
    <section class="bg-[#F7F9FB] border-t border-gray-200 py-8">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="flex items-start gap-4">
                <i class="fa-solid fa-circle-exclamation text-amber-600 mt-1"></i>
                <div>
                    <h3 class="text-sm font-bold text-[#0B1F33]">Important investment information</h3>
                    <p class="text-xs text-gray-500 leading-6 mt-2">
                        All investments involve risk, including the possible loss of capital. Past performance is not a reliable indicator of future results. Investment products may have different terms, fees, liquidity restrictions and eligibility requirements. Product availability depends on applicable laws, regulatory permissions and the investor's jurisdiction. Nothing on this page should be treated as personalised financial, investment, tax or legal advice. This website is a prototype and does not execute investments or financial transactions.
                    </p>
                </div>
            </div>
        </div>
    </section>

</main>

<?php require_once __DIR__ . '/../components/public/footer.php'; ?>


<!-- HERO SLIDER -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');

    if (!slides.length || !dots.length) return;

    let currentSlide = 0;
    let sliderInterval;

    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.toggle('hidden', i !== index);
        });

        dots.forEach((dot, i) => {
            dot.classList.toggle('w-7', i === index);
            dot.classList.toggle('w-2', i !== index);
            dot.classList.toggle('bg-[#0F9D78]', i === index);
            dot.classList.toggle('bg-gray-300', i !== index);
        });

        currentSlide = index;
    }

    function startSlider() {
        clearInterval(sliderInterval);
        sliderInterval = setInterval(() => {
            showSlide((currentSlide + 1) % slides.length);
        }, 6000);
    }

    dots.forEach((dot, index) => {
        dot.addEventListener('click', function () {
            showSlide(index);
            startSlider();
        });
    });

    showSlide(0);
    startSlider();
});
</script>

<?php require_once __DIR__ . '/../components/shared/footer.php'; ?>
