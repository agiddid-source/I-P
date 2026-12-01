<?php
/**
 * Investor page meta
 *
 * Works out which sidebar / bottom-nav item is active and what the top bar
 * heading should be, based on the page file being viewed.
 *
 * A page can still override anything by setting these BEFORE the includes:
 *   $currentPage  (sidebar key)   $pageHeading   $pageSubtitle
 */

if (!isset($investorPageMap)) {

    // file name => [sidebar key, mobile nav key, heading, subtitle]
    $investorPageMap = [
        'dashboard'              => ['dashboard',     'dashboard',   'Dashboard',              'Welcome back to your investment account.'],
        'portfolio'              => ['portfolio',     'portfolio',   'Portfolio',              'Track how your investments are allocated.'],
        'holdings'               => ['holdings',      'portfolio',   'My Holdings',            'Review everything you currently hold.'],
        'holding-details'        => ['holdings',      'portfolio',   'Holding Details',        'Review the details of this holding.'],

        'investments'            => ['investments',   'investments', 'Explore Investments',    'Browse investment opportunities.'],
        'investment-details'     => ['investments',   'investments', 'Investment Details',     'Review the opportunity and understand its terms.'],
        'investment-confirmation'=> ['investments',   'investments', 'Confirm Investment',     'Check your order before you submit it.'],
        'order-details'          => ['investments',   'investments', 'Order Details',          'Follow the progress of your order.'],

        'transactions'           => ['transactions',  '',            'Transactions',           'A record of activity on your account.'],
        'transaction-details'    => ['transactions',  '',            'Transaction Details',    'Review the details of this transaction.'],

        'redemptions'            => ['redemptions',   '',            'Redemptions',            'Manage your redemption requests.'],
        'redemption-request'     => ['redemptions',   '',            'Request Redemption',     'Tell us how much you would like to redeem.'],
        'redemption-details'     => ['redemptions',   '',            'Redemption Details',     'Follow the progress of this redemption.'],

        'cash'                   => ['cash',          'cash',        'Cash Account',           'Your balances and recent cash activity.'],
        'fund-account'           => ['cash',          'cash',        'Fund Account',           'Add money to your cash account.'],
        'funding-details'        => ['cash',          'cash',        'Funding Details',        'Review the details of this funding request.'],
        'withdrawals'            => ['withdrawals',   'cash',        'Withdrawals',            'Manage your withdrawal requests.'],
        'withdrawal-request'     => ['withdrawals',   'cash',        'Request Withdrawal',     'Move money out of your cash account.'],
        'withdrawal-confirmation'=> ['withdrawals',   'cash',        'Confirm Withdrawal',     'Check your request before you submit it.'],
        'withdrawal-details'     => ['withdrawals',   'cash',        'Withdrawal Details',     'Follow the progress of this withdrawal.'],

        'documents'              => ['documents',     '',            'Documents',              'Statements, notices and agreements.'],
        'notifications'          => ['notifications', '',            'Notifications',          'Stay up to date with your account.'],
        'profile'                => ['profile',       'profile',     'My Profile',             'Manage your personal details.'],
        'security'               => ['security',      'profile',     'Security',               'Protect your account and sign-in.'],
    ];

    $investorPageKey  = pathinfo($_SERVER['SCRIPT_NAME'] ?? '', PATHINFO_FILENAME);
    $investorPageMeta = $investorPageMap[$investorPageKey] ?? null;

    if ($investorPageMeta) {
        if (empty($currentPage))  { $currentPage  = $investorPageMeta[0]; }
        if (empty($pageHeading))  { $pageHeading  = $investorPageMeta[2]; }
        if (empty($pageSubtitle)) { $pageSubtitle = $investorPageMeta[3]; }
        $mobileNavPage = $investorPageMeta[1];
    }
}

$currentPage   = $currentPage   ?? '';
$mobileNavPage = $mobileNavPage ?? $currentPage;