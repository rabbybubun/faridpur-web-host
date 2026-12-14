<?php
/**
 * Faridpur Web Host - Web & Network Diagnostic Tools Hub
 * Central directory for 25 Free Online Diagnostic & Webmaster Utilities across 6 Categories
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("Web & Network Diagnostic Tools - 25 Free Online Utilities | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools Hub');
$ca->initPage();

$categories = [
    'domain_dns' => [
        'name' => 'Domain & DNS',
        'icon' => 'fas fa-globe',
        'desc' => 'Inspect domain ownership, availability, DNS records, and worldwide propagation.'
    ],
    'server_network' => [
        'name' => 'Server & Network',
        'icon' => 'fas fa-server',
        'desc' => 'Test server ping, port accessibility, traceroute hops, hosting IP, and HTTP status codes.'
    ],
    'security' => [
        'name' => 'Security',
        'icon' => 'fas fa-shield-alt',
        'desc' => 'Audit HTTP security headers, verify SSL certificates, track expiration, and scan blacklists.'
    ],
    'performance' => [
        'name' => 'Performance',
        'icon' => 'fas fa-bolt',
        'desc' => 'Benchmark page speed, monitor server uptime, and evaluate response latency.'
    ],
    'email' => [
        'name' => 'Email',
        'icon' => 'fas fa-envelope-open-text',
        'desc' => 'Validate email health, SPF, DKIM, DMARC, MX records, and deliverability reputation.'
    ],
    'seo_website' => [
        'name' => 'SEO & Website',
        'icon' => 'fas fa-chart-line',
        'desc' => 'Audit on-page SEO, detect website tech stacks, trace redirects, and check robots & sitemaps.'
    ]
];

$toolsList = [
    // 1. 🌐 DOMAIN & DNS
    [
        'category' => 'domain_dns',
        'title' => 'WHOIS Domain Lookup',
        'desc' => 'Check domain registrant details, registrar info, registration & expiration dates, status codes, and active nameservers for any global TLD or .BD domain.',
        'url' => 'whois.php',
        'icon' => 'fas fa-id-card',
        'badge' => 'Domain Intel',
        'color' => '#1b5eaf'
    ],
    [
        'category' => 'domain_dns',
        'title' => 'Domain Availability',
        'desc' => 'Instantly check if your desired domain name is available across .com, .net, .org, .xyz, and .com.bd with direct 1-click registration links.',
        'url' => 'domain-availability.php',
        'icon' => 'fas fa-search-dollar',
        'badge' => 'Instant Check',
        'color' => '#0284c7'
    ],
    [
        'category' => 'domain_dns',
        'title' => 'Domain Name Generator',
        'desc' => 'Generate smart, brandable domain name suggestions powered by AI keywords with instant live availability checks and 1-click cart registration.',
        'url' => 'domain-generator.php',
        'icon' => 'fas fa-lightbulb',
        'badge' => 'AI Generator',
        'color' => '#f59e0b'
    ],
    [
        'category' => 'domain_dns',
        'title' => 'DNS Record Lookup',
        'desc' => 'Inspect all live DNS records including A (IPv4), AAAA (IPv6), MX, NS, CNAME, TXT (SPF, DKIM, DMARC), CAA, and SOA with live TTL values.',
        'url' => 'dns-lookup.php',
        'icon' => 'fas fa-sitemap',
        'badge' => 'DNS Records',
        'color' => '#0d9488'
    ],
    [
        'category' => 'domain_dns',
        'title' => 'DNS Propagation Checker',
        'desc' => 'Verify global DNS propagation across worldwide DNS resolvers (Google, Cloudflare, Quad9, OpenDNS, Level3, AliDNS) with real-time geographic status.',
        'url' => 'dns-propagation.php',
        'icon' => 'fas fa-network-wired',
        'badge' => 'Global Check',
        'color' => '#2563eb'
    ],

    // 2. 🖥️ SERVER & NETWORK
    [
        'category' => 'server_network',
        'title' => 'Hosting IP Checker',
        'desc' => 'Discover the server IP, datacenter location, hosting provider, ISP, ASN, reverse DNS (PTR), IPv4, and IPv6 records for any website.',
        'url' => 'hosting-ip.php',
        'icon' => 'fas fa-hdd',
        'badge' => 'Server Intel',
        'color' => '#1b5eaf'
    ],
    [
        'category' => 'server_network',
        'title' => 'IP Address Lookup',
        'desc' => 'Discover geographic location (country, city, coordinates), Autonomous System (ASN), Internet Service Provider (ISP), and reverse DNS for any IPv4 or IPv6.',
        'url' => 'ip-lookup.php',
        'icon' => 'fas fa-map-marker-alt',
        'badge' => 'Geolocation',
        'color' => '#2563eb'
    ],
    [
        'category' => 'server_network',
        'title' => 'Online Ping Test',
        'desc' => 'Test remote server latency, round-trip time (RTT), packet loss rate, and jitter stability from our high-speed cloud edge nodes.',
        'url' => 'ping-test.php',
        'icon' => 'fas fa-satellite-dish',
        'badge' => 'Latency Test',
        'color' => '#0284c7'
    ],
    [
        'category' => 'server_network',
        'title' => 'Port Checker',
        'desc' => 'Scan standard service ports (80 HTTP, 443 HTTPS, 21 FTP, 22 SSH, 25/587 SMTP, 3306 MySQL, 2083 cPanel) or any custom port for open/closed status.',
        'url' => 'port-checker.php',
        'icon' => 'fas fa-door-open',
        'badge' => 'Port Scanner',
        'color' => '#4f46e5'
    ],
    [
        'category' => 'server_network',
        'title' => 'Visual Traceroute',
        'desc' => 'Trace the visual network path and intermediate routing hops between our host and the destination server with latency, BGP AS, and GeoIP info.',
        'url' => 'traceroute.php',
        'icon' => 'fas fa-route',
        'badge' => 'Hop Tracer',
        'color' => '#6366f1'
    ],
    [
        'category' => 'server_network',
        'title' => 'HTTP Status Code Checker',
        'desc' => 'Inspect server HTTP status codes (200 OK, 301, 302, 403, 404, 500, 502, 503), response time, server headers, and troubleshooting solutions.',
        'url' => 'http-status.php',
        'icon' => 'fas fa-exchange-alt',
        'badge' => 'Status Codes',
        'color' => '#3b82f6'
    ],
    [
        'category' => 'server_network',
        'title' => 'HTTP Headers & Protocol',
        'desc' => 'Inspect raw server HTTP response headers and audit critical security headers, HTTP/2 & HTTP/3 protocol support, and compression encodings.',
        'url' => 'headers.php',
        'icon' => 'fas fa-heading',
        'badge' => 'Headers Audit',
        'color' => '#4338ca'
    ],

    // 3. 🔒 SECURITY
    [
        'category' => 'security',
        'title' => 'Security Headers Scanner',
        'desc' => 'Audit CSP, HSTS, X-Frame-Options, X-Content-Type-Options, and Referrer-Policy with an instant Security Grade (A+ to F) and .htaccess fix snippets.',
        'url' => 'security-headers.php',
        'icon' => 'fas fa-user-shield',
        'badge' => 'Security Grade',
        'color' => '#059669'
    ],
    [
        'category' => 'security',
        'title' => 'SSL Certificate Checker',
        'desc' => 'Verify SSL certificate validity, issuer authority (Let\'s Encrypt, Sectigo, DigiCert), cipher suite, Subject Alternative Names (SAN), and TLS protocol support.',
        'url' => 'ssl-checker.php',
        'icon' => 'fas fa-shield-alt',
        'badge' => 'SSL Audit',
        'color' => '#10b981'
    ],
    [
        'category' => 'security',
        'title' => 'SSL Expiry Tracker',
        'desc' => 'Calculate exact days remaining until SSL certificate expiration, view renewal timeline alerts, and avoid costly downtime or browser security warnings.',
        'url' => 'ssl-expiry.php',
        'icon' => 'fas fa-calendar-times',
        'badge' => 'Expiry Alert',
        'color' => '#10b981'
    ],
    [
        'category' => 'security',
        'title' => 'Blacklist IP & Domain Checker',
        'desc' => 'Scan your domain or server IP address across major anti-spam DNSBL and RBL databases (Spamhaus, Barracuda, SORBS, SpamCop) to ensure mail deliverability.',
        'url' => 'blacklist-checker.php',
        'icon' => 'fas fa-ban',
        'badge' => 'Reputation',
        'color' => '#dc2626'
    ],

    // 4. ⚡ PERFORMANCE
    [
        'category' => 'performance',
        'title' => 'Website Speed Test',
        'desc' => 'Measure real-time page latency, Time to First Byte (TTFB), DNS lookup duration, SSL handshake speed, and total download time with visual benchmarks.',
        'url' => 'speed-test.php',
        'icon' => 'fas fa-tachometer-alt',
        'badge' => 'Page Speed',
        'color' => '#f59e0b'
    ],
    [
        'category' => 'performance',
        'title' => 'Website Uptime Checker',
        'desc' => 'Check website availability, HTTP status, response latency, and simulated global uptime reachability from multiple monitoring vantage points.',
        'url' => 'uptime-checker.php',
        'icon' => 'fas fa-heartbeat',
        'badge' => 'Uptime Monitor',
        'color' => '#16a34a'
    ],

    // 5. 📧 EMAIL
    [
        'category' => 'email',
        'title' => 'Email Health Checker',
        'desc' => 'All-in-one email deliverability test: validates MX records, SPF syntax, DKIM selectors, DMARC policy, PTR reverse DNS, and DNSBL spam blacklist status.',
        'url' => 'email-health.php',
        'icon' => 'fas fa-envelope-circle-check',
        'badge' => 'All-In-One',
        'color' => '#0891b2'
    ],
    [
        'category' => 'email',
        'title' => 'MX Record Lookup',
        'desc' => 'Query Mail Exchange (MX) servers, priority levels, host IP addresses, and verify basic mail routing configuration for any domain.',
        'url' => 'mx-lookup.php',
        'icon' => 'fas fa-mail-bulk',
        'badge' => 'Mail Routing',
        'color' => '#0284c7'
    ],

    // 6. 🔎 SEO & WEBSITE
    [
        'category' => 'seo_website',
        'title' => 'SEO Checker & Audit',
        'desc' => 'Comprehensive on-page SEO analyzer. Audit meta titles, descriptions, H1-H3 headings, image alt attributes, Open Graph, mobile viewport, and canonical tags.',
        'url' => 'seo-checker.php',
        'icon' => 'fas fa-chart-line',
        'badge' => 'SEO Health',
        'color' => '#8b5cf6'
    ],
    [
        'category' => 'seo_website',
        'title' => 'Website Tech Stack Detector',
        'desc' => 'Uncover the technologies powering any website: CMS (WordPress, Joomla), Web Server (LiteSpeed, Nginx, Apache), PHP, JS frameworks, CDN, and Analytics.',
        'url' => 'tech-stack.php',
        'icon' => 'fas fa-cubes',
        'badge' => 'Tech Profiler',
        'color' => '#7c3aed'
    ],
    [
        'category' => 'seo_website',
        'title' => 'URL Redirect Checker',
        'desc' => 'Trace full redirect paths (301 Permanent, 302 Temporary, 307/308, Meta Refresh), detect redirect loops, and prevent SEO link equity dilution.',
        'url' => 'redirect-checker.php',
        'icon' => 'fas fa-random',
        'badge' => 'Redirect Chain',
        'color' => '#ea580c'
    ],
    [
        'category' => 'seo_website',
        'title' => 'Robots.txt Validator',
        'desc' => 'Fetch and parse robots.txt directives (User-agent, Allow, Disallow, Crawl-delay, Sitemap), flag blocking errors, and verify search bot accessibility.',
        'url' => 'robots-checker.php',
        'icon' => 'fas fa-robot',
        'badge' => 'Crawler Rules',
        'color' => '#6d28d9'
    ],
    [
        'category' => 'seo_website',
        'title' => 'XML Sitemap Checker',
        'desc' => 'Validate XML sitemap structure, inspect sitemap index hierarchies, count indexed URLs, check last modified dates, and test sample URLs for 200 OK responses.',
        'url' => 'sitemap-checker.php',
        'icon' => 'fas fa-project-diagram',
        'badge' => 'Sitemap Health',
        'color' => '#9333ea'
    ]
];

$ca->assign('categories', $categories);
$ca->assign('toolsList', $toolsList);

$ca->setTemplate('tools');
$ca->output();
