<?php
require_once __DIR__ . '/../config/app.php';

$pageTitle  = 'Invest Global | Invest on your terms';
$bodyClass  = 'bg-white text-gray-900 antialiased';
$activePage = 'home';

// Service tiles: [title, description, icon, background, link]
$tiles = [
    ['Investing',            'A wide selection of illustrative investment products to help build a diversified portfolio.', 'fa-seedling',                'bg-accent',      '/public/investments.php'],
    ['Portfolio',            'Follow your allocation, holdings and performance in one clear view.',                         'fa-chart-pie',               'bg-brand',       '/auth/register.php'],
    ['Cash account',         'Fund your account and manage withdrawals with clear status tracking.',                        'fa-wallet',                  'bg-gold-dark',   '/public/how-it-works.php'],
    ['Market insights',      'Read guides and insights to understand the products you explore.',                            'fa-newspaper',               'bg-slate-700',   '/public/resources.php'],
    ['Redemptions',          'Request redemptions and follow every step until they are complete.',                          'fa-arrow-right-arrow-left',  'bg-accent-dark', '/public/how-it-works.php'],
    ['Documents & security', 'Statements, agreements and account security tools, all in one place.',                        'fa-shield-halved',           'bg-brand-dark',  '/public/disclosures.php'],
];

$benefits = [
    'A wide range of asset classes',
    'Fees, risks and terms shown upfront',
    'Start from as little as $250',
    'Sample products in USD, EUR and GBP',
    'Track holdings and transactions',
    'Statements and documents in one place',
    'Simple redemption requests',
    'Secure sign-in and verification',
];

$offer = [
    ['Global Fixed Income Fund', '$500'],
    ['Commercial Property Fund', '$1,000'],
    ['Global Equity Portfolio',  '$250'],
];

$ways = [
    ['fa-scale-balanced', 'Clear information',   'Review terms, fees and risks before you decide to invest.'],
    ['fa-layer-group',    'Many asset classes',  'Fixed income, real estate, equities, private credit and more.'],
    ['fa-chart-line',     'Track your progress', 'Follow your portfolio, holdings and transactions as they change.'],
    ['fa-headset',        'Support when needed', 'Guides, help resources and clear disclosures along the way.'],
];

$mix = [
    ['Fixed income', 44, 'bg-accent'],
    ['Equities',     33, 'bg-brand'],
    ['Real assets',  23, 'bg-gold'],
];

$readNext = [
    ['fa-book-open',       'How diversification works',               '/public/resources.php'],
    ['fa-file-lines',      'Understanding fees and risks',            '/public/disclosures.php'],
    ['fa-circle-question', 'How investing on Invest Global works',    '/public/how-it-works.php'],
];

$stats = [
    ['6',    'Sample products to explore'],
    ['3',    'Currencies available'],
    ['$250', 'Lowest sample minimum'],
    ['3',    'Simple steps to get started'],
];

include ROOT_PATH . '/components/shared/head.php';
include ROOT_PATH . '/components/public/header.php';
?>

<main class="overflow-hidden">

    <!-- INTRO -->
    <section class="max-w-7xl mx-auto px-5 sm:px-8 pt-14 pb-10 text-center">
        <h1 class="text-4xl sm:text-5xl font-bold tracking-tight text-brand">
            Invest on your
            <span class="relative inline-block">
                <span class="absolute inset-x-0 bottom-1 h-3 rounded bg-gold/40"></span>
                <span class="relative">terms.</span>
            </span>
        </h1>
        <p class="mt-3 text-xl text-gray-500">Work with us the way you want.</p>
        <p class="mx-auto mt-8 max-w-3xl text-sm leading-7 text-gray-600">
            Some people prefer to explore on their own, others want clear guidance,
            and many want a little of both. Invest Global gives you one connected
            place to discover opportunities, understand their terms and manage
            your investments at your own pace.
        </p>
    </section>

    <!-- SERVICE TILES -->
    <section class="max-w-7xl mx-auto px-5 sm:px-8 pb-16">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($tiles as [$title, $desc, $icon, $bg, $link]): ?>
                <a href="<?= BASE_URL . $link ?>"
                   class="group block rounded-xl <?= $bg ?> p-7 text-white shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-xl">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-white/20">
                        <i class="fa-solid <?= $icon ?>"></i>
                    </span>

                    <span class="mt-8 flex items-center justify-between border-b border-white/25 pb-4">
                        <span class="text-lg font-bold"><?= htmlspecialchars($title) ?></span>
                        <i class="fa-solid fa-chevron-right text-xs transition group-hover:translate-x-1"></i>
                    </span>

                    <span class="mt-4 block text-sm leading-6 text-white/90">
                        <?= htmlspecialchars($desc) ?>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- WHY INVEST / PRODUCT OFFER -->
    <section class="max-w-7xl mx-auto px-5 sm:px-8 pb-20">
        <div class="grid gap-10 lg:grid-cols-[1fr_380px]">

            <div class="flex gap-6">
                <span class="hidden h-16 w-16 shrink-0 items-center justify-center rounded-full bg-brand text-xl text-gold sm:flex">
                    <i class="fa-solid fa-coins"></i>
                </span>

                <div>
                    <h2 class="text-2xl font-bold text-brand">Why invest with Invest Global?</h2>
                    <p class="mt-4 text-sm leading-7 text-gray-600">
                        Our main task is to simplify how you explore and manage investments.
                        We show you what you need to know, in plain language, so you can focus
                        on your goals and not on the paperwork.
                    </p>

                    <ul class="mt-6 grid gap-x-8 gap-y-3 text-sm text-gray-700 sm:grid-cols-2">
                        <?php foreach ($benefits as $benefit): ?>
                            <li class="flex items-start gap-3">
                                <i class="fa-solid fa-check mt-1 text-xs text-accent"></i>
                                <?= htmlspecialchars($benefit) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-brand">Our sample offer</h2>

                <div class="mt-5 overflow-hidden rounded-lg border border-border">
                    <div class="grid grid-cols-[1fr_auto] bg-gray-100 px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-600">
                        <span>Name</span>
                        <span>Minimum</span>
                    </div>

                    <?php foreach ($offer as $i => [$name, $min]): ?>
                        <div class="grid grid-cols-[1fr_auto] gap-4 px-5 py-4 text-sm text-gray-600 <?= $i % 2 === 0 ? 'bg-canvas' : 'bg-white' ?>">
                            <span><?= htmlspecialchars($name) ?></span>
                            <span class="font-semibold text-brand"><?= $min ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <a href="<?= BASE_URL ?>/public/investments.php"
                   class="mt-3 inline-block text-xs font-semibold text-brand underline hover:text-accent">
                    See all investments
                </a>
            </div>
        </div>
    </section>

    <!-- MARKET INSIGHTS -->
    <section class="relative py-16">
        <div class="pointer-events-none absolute left-1/2 top-0 h-72 w-[min(900px,92%)] -translate-x-1/2 rounded-b-[120px] rounded-t-[200px] bg-accent-light/70"></div>

        <div class="relative max-w-5xl mx-auto px-5 sm:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-brand">In-depth market insights</h2>
                <p class="mx-auto mt-4 max-w-xl text-lg text-gray-500">
                    Timely guides and analysis to help you understand what you are investing in.
                </p>
                <i class="fa-solid fa-chevron-down mt-3 text-xs text-accent"></i>
            </div>

            <div class="mt-10 grid gap-6 rounded-2xl border border-border bg-white p-6 shadow-sm sm:p-8 lg:grid-cols-2">

                <div>
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-brand">Sample portfolio mix</h3>
                        <span class="rounded-full bg-gold-light px-3 py-1 text-xs font-semibold text-brand">Illustrative</span>
                    </div>

                    <div class="mt-6 space-y-5">
                        <?php foreach ($mix as [$label, $pct, $color]): ?>
                            <div>
                                <div class="mb-2 flex justify-between text-sm">
                                    <span class="text-gray-600"><?= $label ?></span>
                                    <span class="font-semibold text-brand"><?= $pct ?>%</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-gray-100">
                                    <div class="h-full rounded-full <?= $color ?>" style="width: <?= $pct ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="lg:border-l lg:border-border lg:pl-8">
                    <h3 class="font-bold text-brand">Read next</h3>
                    <ul class="mt-5 space-y-4 text-sm">
                        <?php foreach ($readNext as [$icon, $text, $link]): ?>
                            <li>
                                <a href="<?= BASE_URL . $link ?>" class="flex items-center gap-3 text-gray-700 hover:text-accent-dark">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-accent-light text-accent-dark">
                                        <i class="fa-solid <?= $icon ?> text-sm"></i>
                                    </span>
                                    <?= $text ?>
                                    <i class="fa-solid fa-chevron-right ml-auto text-xs text-gray-400"></i>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA BAR + STATS -->
    <section class="max-w-7xl mx-auto px-5 sm:px-8 py-16">
        <div class="flex flex-col gap-5 rounded-lg border border-border bg-canvas px-6 py-7 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <p class="max-w-xl text-xl font-semibold leading-snug text-gray-700">
                Create your account and start exploring investment opportunities today.
            </p>
            <a href="<?= BASE_URL ?>/auth/register.php" class="btn btn-primary shrink-0 px-6 py-3">
                Open an Account
            </a>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-y-8 text-center lg:grid-cols-4 lg:divide-x lg:divide-border">
            <?php foreach ($stats as [$value, $label]): ?>
                <div class="px-4">
                    <p class="text-3xl font-bold text-brand"><?= $value ?></p>
                    <p class="mt-2 text-xs font-semibold uppercase tracking-wider text-accent-dark"><?= $label ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <a href="<?= BASE_URL ?>/auth/register.php" class="btn btn-primary px-6 py-3">Set up your account</a>
            <a href="<?= BASE_URL ?>/public/how-it-works.php" class="btn btn-outline px-6 py-3">Discover how it works</a>
        </div>
        <p class="mt-4 text-center text-sm text-gray-500">Registration only takes a few minutes.</p>
    </section>

    <!-- FEATURED PRODUCTS -->
    <section class="max-w-7xl mx-auto px-5 sm:px-8 pb-20">
        <div class="grid gap-10 lg:grid-cols-[1fr_1.15fr] lg:items-start">

            <div class="lg:pt-6">
                <h2 class="text-3xl font-bold leading-tight text-brand sm:text-4xl">
                    Invest in income, property, equities and more.
                </h2>
                <p class="mt-4 text-lg text-gray-500">
                    Exploring the world's investment opportunities has never been easier.
                </p>
                <a href="<?= BASE_URL ?>/public/investments.php" class="btn btn-outline mt-6 px-5 py-2.5">Start exploring</a>

                <p class="mt-14 text-5xl font-bold text-accent">6+</p>
                <p class="mt-2 text-sm font-semibold uppercase tracking-wider text-brand">Sample investment products</p>
            </div>

            <div class="grid grid-cols-2 gap-4">

                <a href="<?= BASE_URL ?>/public/investment-details.php"
                   class="col-span-2 overflow-hidden rounded-lg bg-canvas transition hover:shadow-lg">
                    <div class="flex h-56 items-center justify-center bg-gradient-to-br from-brand to-accent text-white">
                        <span class="text-center">
                            <i class="fa-solid fa-landmark text-4xl text-gold"></i>
                            <span class="mt-3 block text-2xl font-bold">Fixed Income</span>
                        </span>
                    </div>
                    <div class="px-5 py-4 text-sm">
                        <p class="font-bold text-brand">Global Fixed Income Fund</p>
                        <p class="mt-1 text-gray-500">From $500 &middot; Low risk</p>
                    </div>
                </a>

                <a href="<?= BASE_URL ?>/public/investment-details.php"
                   class="overflow-hidden rounded-lg bg-canvas transition hover:shadow-lg">
                    <div class="flex h-32 items-center justify-center bg-gradient-to-br from-gold-dark to-brand-dark text-white">
                        <span class="text-center">
                            <i class="fa-solid fa-building text-2xl"></i>
                            <span class="mt-2 block text-lg font-bold">Real Estate</span>
                        </span>
                    </div>
                    <div class="px-4 py-3 text-sm">
                        <p class="font-bold text-brand">Commercial Property Fund</p>
                        <p class="mt-1 text-gray-500">From $1,000</p>
                    </div>
                </a>

                <a href="<?= BASE_URL ?>/public/investment-details.php"
                   class="overflow-hidden rounded-lg bg-canvas transition hover:shadow-lg">
                    <div class="flex h-32 items-center justify-center bg-gradient-to-br from-brand-dark to-accent-dark text-white">
                        <span class="text-center">
                            <i class="fa-solid fa-chart-column text-2xl text-gold"></i>
                            <span class="mt-2 block text-lg font-bold">Equities</span>
                        </span>
                    </div>
                    <div class="px-4 py-3 text-sm">
                        <p class="font-bold text-brand">Global Equity Portfolio</p>
                        <p class="mt-1 text-gray-500">From $250</p>
                    </div>
                </a>

            </div>
        </div>
    </section>

    <!-- MANY WAYS TO INVEST -->
    <section class="max-w-7xl mx-auto px-5 sm:px-8 pb-20">
        <div class="rounded-lg bg-canvas px-6 py-12 sm:px-10">
            <h2 class="text-center text-3xl font-bold text-gray-700">
                Many ways to invest, one place to do it.
            </h2>

            <div class="mt-12 grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
                <?php foreach ($ways as [$icon, $title, $text]): ?>
                    <div class="text-center">
                        <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-white text-2xl text-accent shadow-sm ring-1 ring-border">
                            <i class="fa-solid <?= $icon ?>"></i>
                        </span>
                        <h3 class="mt-5 text-xs font-bold uppercase tracking-wider text-gray-500"><?= $title ?></h3>
                        <p class="mx-auto mt-3 max-w-[220px] text-sm leading-6 text-gray-600"><?= $text ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- RISK DISCLOSURE -->
    <section class="border-t border-border bg-canvas py-8">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="flex items-start gap-4">
                <i class="fa-solid fa-circle-exclamation mt-1 text-gold-dark"></i>
                <div>
                    <h3 class="text-sm font-bold text-brand">Important investment information</h3>
                    <p class="mt-2 text-xs leading-6 text-gray-500">
                        All investments involve risk, including the possible loss of capital. Past performance is
                        not a guide to future results. Products, figures and returns shown on this page are
                        illustrative and for prototype purposes only. Please read the
                        <a href="<?= BASE_URL ?>/public/disclosures.php" class="font-semibold text-brand underline">risk disclosures</a>
                        before investing.
                    </p>
                </div>
            </div>
        </div>
    </section>

</main>

<?php
include ROOT_PATH . '/components/public/footer.php';
include ROOT_PATH . '/components/shared/footer.php';
?>