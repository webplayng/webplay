<?php
declare(strict_types=1);

// The top menu. Each item is label => address. "/#..." goes to a part of the home page.
const MENU = [
    'Domains' => [
        'Domain Registration' => '/domains',
        'Domain Transfer'     => '/domain-transfer',
        'Whois Search'        => '/whois',
    ],
    'Hosting' => [
        'Web Hosting'      => '/#hosting',
        'VPS'              => '/vps',
        'Dedicated Server' => '/dedicated-server',
        'Reseller'         => '/#reseller',
        'eSIM'             => '/esim',
    ],
    'Email' => [
        'Professional Email' => '/professional-email',
        'Microsoft 365'      => '/microsoft-365',
        'Google Workspace'   => '/google-workspace',
        'Zoho'               => '/zoho',
    ],
    'Websites' => [
        'Web Development'              => '/#design',
        'Business Management Software' => '/business-software',
        'Marketing'                    => '/marketing',
    ],
    'Support' => [
        'Contact Us'    => '/#contact',
        'Client Login'  => '/client-login',
        'Knowledgebase' => '/knowledgebase',
    ],
];

const FOOTER_MENU = [
    'Services' => [
        'Domain Registration' => '/domains',
        'Web Hosting'         => '/#hosting',
        'Professional Email'  => '/professional-email',
        'Web Development'     => '/#design',
        'Reseller Hosting'    => '/#reseller',
    ],
    'Company' => [
        'About Us'         => '/about',
        'Careers'          => '/careers',
        'Terms of Service' => '/terms',
        'Legal & Policies' => '/legal',
        'Contact Us'       => '/#contact',
    ],
    'Resources' => [
        'Blog & Guides'  => '/blog',
        'Knowledgebase'  => '/knowledgebase',
        'Report Abuse'   => '/report-abuse',
        'Help & Support' => '/#questions',
    ],
];

// Searches that run without reloading the page: address => [function, view that shows the answer].
const LOOKUPS = [
    '/api/domains'  => ['search_domains', 'domain-results'],
    '/api/whois'    => ['whois', 'whois-results'],
    '/api/transfer' => ['transfer_check', 'transfer-results'],
];

// The Domains pages: address => [view, search function, choice in the contact form].
const DOMAIN_PAGES = [
    '/domains'         => ['domains', 'search_domains', 'domain'],
    '/domain-transfer' => ['transfer', 'transfer_check', 'transfer'],
    '/whois'           => ['whois', 'whois', 'domain'],
];

// Pages that are in the menus but not built yet: address => [title, text, choice in the contact form].
// Remove a line here once its real page exists.
const UPCOMING = [
    'vps'                => ['VPS', 'Tell us what you plan to run and we will recommend a virtual server.', 'vps'],
    'dedicated-server'   => ['Dedicated Server', 'Tell us what you plan to run and we will recommend a server of your own.', 'dedicated'],
    'esim'               => ['eSIM', 'Tell us where you are going and we will let you know what we can offer.', 'esim'],
    'professional-email' => ['Professional Email', 'Get email on your own domain. Tell us how many people need an address.', 'email'],
    'microsoft-365'      => ['Microsoft 365', 'Tell us how many people need an account and we will send you a quote.', 'email'],
    'google-workspace'   => ['Google Workspace', 'Tell us how many people need an account and we will send you a quote.', 'email'],
    'zoho'               => ['Zoho', 'Tell us how many people need an account and we will send you a quote.', 'email'],
    'business-software'  => ['Business Management Software', 'Tell us how your business runs today and what you want to improve.', 'software'],
    'marketing'          => ['Marketing', 'Tell us who you want to reach and we will suggest a plan.', 'marketing'],
    'client-login'       => ['Client Login', 'The client area is not open yet. For anything about your account, call us or send a message.', 'account'],
    'knowledgebase'      => ['Knowledgebase', 'Our guides are on the way. Until then, ask us your question directly.', 'other'],
    'about'              => ['About Us', 'This page is on the way. Until then, we are happy to answer your questions.', 'other'],
    'careers'            => ['Careers', 'This page is on the way. Until then, send us a message about working with us.', 'other'],
    'terms'              => ['Terms of Service', 'This page is on the way. Send us a message if you need a copy of our terms.', 'other'],
    'legal'              => ['Legal & Policies', 'This page is on the way. Send us a message if you need a copy of our policies.', 'other'],
    'blog'               => ['Blog & Guides', 'Our first articles are on the way. Join the newsletter below to hear about them.', 'other'],
    'report-abuse'       => ['Report Abuse', 'Seen spam, fraud or harmful content on a site we host? Send us the address and what you saw.', 'abuse'],
];
