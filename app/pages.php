<?php
declare(strict_types=1);

// The top menu. Each item is label => address. "./#..." goes to a part of the home page.
const MENU = [
    'Domains' => [
        'Domain Registration' => 'domains.php',
        'Domain Transfer'     => 'domain-transfer.php',
        'Whois Search'        => 'whois.php',
    ],
    'Hosting' => [
        'Web Hosting'      => './#hosting',
        'VPS'              => 'vps.php',
        'Dedicated Server' => 'dedicated-server.php',
        'Reseller'         => './#reseller',
        'eSIM'             => 'esim.php',
    ],
    'Email' => [
        'Professional Email' => 'professional-email.php',
        'Microsoft 365'      => 'microsoft-365.php',
        'Google Workspace'   => 'google-workspace.php',
        'Zoho'               => 'zoho.php',
    ],
    'Websites' => [
        'Web Development'              => './#design',
        'Business Management Software' => 'business-software.php',
        'Marketing'                    => 'marketing.php',
    ],
    'Support' => [
        'Contact Us'    => './#contact',
        'Client Login'  => 'client-login.php',
        'Knowledgebase' => 'knowledgebase.php',
    ],
];

const FOOTER_MENU = [
    'Services' => [
        'Domain Registration' => 'domains.php',
        'Web Hosting'         => './#hosting',
        'Professional Email'  => 'professional-email.php',
        'Web Development'     => './#design',
        'Reseller Hosting'    => './#reseller',
    ],
    'Company' => [
        'About Us'         => 'about.php',
        'Careers'          => 'careers.php',
        'Terms of Service' => 'terms.php',
        'Legal & Policies' => 'legal.php',
        'Contact Us'       => './#contact',
    ],
    'Resources' => [
        'Blog & Guides'  => 'blog.php',
        'Knowledgebase'  => 'knowledgebase.php',
        'Report Abuse'   => 'report-abuse.php',
        'Help & Support' => './#questions',
    ],
];
