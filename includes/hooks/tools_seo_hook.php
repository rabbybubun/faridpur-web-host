<?php
/**
 * Faridpur Web Host - Comprehensive SEO Engine Hook for 25 Diagnostic Tools & Hub
 * Injects keyword-optimized Titles, Meta Descriptions, Meta Keywords, Canonical URLs, 
 * Open Graph data, and Schema.org JSON-LD microdata for every tool.
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

add_hook('ClientAreaPage', 1, function($vars) {
    $template = isset($vars['templatefile']) ? $vars['templatefile'] : '';
    $filename = isset($vars['filename']) ? $vars['filename'] : '';
    $pageKey = !empty($template) ? $template : $filename;

    $baseUrl = 'https://faridpurwebhost.com';

    $toolsSeo = [
        'tools' => [
            'title' => 'Web & Network Diagnostic Tools - 25 Free Online Utilities | Faridpur Web Host',
            'description' => '25 Free online webmaster and network diagnostic tools. Run DNS lookup, check WHOIS, test server ping & traceroute, audit SSL certificates, benchmark website speed, and analyze on-page SEO.',
            'keywords' => 'network diagnostic tools, free webmaster tools, dns lookup, whois search, ssl checker, ping test, traceroute online, port checker, website speed test, email health check, seo audit bangladesh',
            'canonical' => $baseUrl . '/tools.php',
            'appName' => 'Faridpur Web Host Diagnostic Tools Hub',
            'appCategory' => 'UtilitiesApplication',
            'faqs' => [
                ['q' => 'What are Faridpur Web Host diagnostic tools used for?', 'a' => 'Our suite allows webmasters and developers to inspect domain WHOIS, verify DNS propagation, test latency (Ping/Traceroute), audit SSL certificates, benchmark website speed, and evaluate on-page SEO health.'],
                ['q' => 'Are these diagnostic tools completely free?', 'a' => 'Yes, all 25 diagnostic tools are 100% free with unlimited queries, without requiring sign-up or credit card.']
            ]
        ],
        'whois' => [
            'title' => 'Free WHOIS Domain Lookup - Check Domain Owner & Registrar Info | Faridpur Web Host',
            'description' => 'Perform instant WHOIS domain lookups for global TLDs (.com, .net, .org) and .BD domains. Check domain registrant, registrar, creation & expiration dates, nameservers, and domain status.',
            'keywords' => 'whois lookup, domain whois search, check domain owner, whois bd domain, domain expiration date, check nameserver, registrar lookup, whois database free',
            'canonical' => $baseUrl . '/whois.php',
            'appName' => 'Domain WHOIS Lookup Tool',
            'appCategory' => 'UtilitiesApplication',
            'faqs' => [
                ['q' => 'What information does a WHOIS lookup show?', 'a' => 'WHOIS displays the domain registrar, registration date, expiration deadline, status codes, authoritative nameservers, and registrant contact details (unless protected by privacy).'],
                ['q' => 'Can I look up .BD domains with this tool?', 'a' => 'Yes, our WHOIS tool directly queries the BTCL registry for .bd and .bangla domain extensions alongside all global generic TLDs.']
            ]
        ],
        'dns-lookup' => [
            'title' => 'Free DNS Lookup - Check A, AAAA, MX, CNAME, TXT, NS Records | Faridpur Web Host',
            'description' => 'Lookup authoritative DNS records instantly. Query A, AAAA, MX, NS, CNAME, TXT, and SOA records with TTL and authoritative nameserver verification.',
            'keywords' => 'dns lookup, check dns records, mx record lookup, txt record lookup, ns lookup, spf dkim check, dns checker online, a record test',
            'canonical' => $baseUrl . '/dns-lookup.php',
            'appName' => 'DNS Records Lookup Tool',
            'appCategory' => 'NetworkingApplication',
            'faqs' => [
                ['q' => 'What is a DNS Lookup?', 'a' => 'DNS lookup queries authoritative nameservers to fetch DNS records (A, MX, CNAME, TXT, NS, SOA) that map domain names to IP addresses and mail servers.'],
                ['q' => 'Why are my DNS changes not showing immediately?', 'a' => 'DNS records are cached by resolvers according to their TTL (Time-To-Live). Changes take from a few minutes up to 48 hours to propagate globally.']
            ]
        ],
        'dns-propagation' => [
            'title' => 'Global DNS Propagation Checker - Multi-Location Resolution Test | Faridpur Web Host',
            'description' => 'Test DNS propagation globally across public resolvers in North America, Europe, Asia, and Australia. Check if your A, MX, NS, or CNAME records have resolved worldwide.',
            'keywords' => 'dns propagation checker, global dns check, check dns worldwide, nameserver propagation, dns resolution test, fast dns propagation check',
            'canonical' => $baseUrl . '/dns-propagation.php',
            'appName' => 'Global DNS Propagation Checker',
            'appCategory' => 'NetworkingApplication',
            'faqs' => [
                ['q' => 'How does DNS propagation checking work?', 'a' => 'It queries multiple authoritative public DNS resolvers across different continents simultaneously to verify whether your updated records have synchronized worldwide.'],
                ['q' => 'How long does full DNS propagation take?', 'a' => 'Most modern DNS updates propagate within 1 to 4 hours, though global ISP caching can take up to 24-48 hours depending on TTL values.']
            ]
        ],
        'domain-availability' => [
            'title' => 'Domain Availability Checker - Instant Bulk Domain Search | Faridpur Web Host',
            'description' => 'Search domain name availability instantly across popular TLDs (.com, .net, .org, .xyz, .com.bd). Check pricing and register your domain with instant automated setup.',
            'keywords' => 'domain availability checker, search domain name, buy cheap domain, check domain name free, register domain bangladesh, com domain price',
            'canonical' => $baseUrl . '/domain-availability.php',
            'appName' => 'Domain Availability Checker',
            'appCategory' => 'BusinessApplication',
            'faqs' => [
                ['q' => 'How quickly can I register an available domain?', 'a' => 'Registration is instant upon payment via bKash, Nagad, Rocket, or cards with automated DNS and WHOIS activation.'],
                ['q' => 'Do you provide free domain privacy protection?', 'a' => 'Yes, ID protection is included on supported TLDs to shield your personal contact details from public WHOIS databases.']
            ]
        ],
        'domain-generator' => [
            'title' => 'AI Domain Name Generator - Catchy & Available Business Names | Faridpur Web Host',
            'description' => 'Generate catchy, creative, brandable domain name ideas with instant availability and pricing. Find the perfect domain name for your startup, blog, or eCommerce store.',
            'keywords' => 'domain name generator, ai domain generator, business name generator, brandable domains, catchy domain names, startup domain ideas',
            'canonical' => $baseUrl . '/domain-generator.php',
            'appName' => 'AI Domain Name Generator',
            'appCategory' => 'BusinessApplication',
            'faqs' => [
                ['q' => 'How does the domain generator suggest names?', 'a' => 'It combines your seed keywords with popular tech, business, and industry affixes to create high-impact, brandable domain combinations.'],
                ['q' => 'Can I check prices directly for generated names?', 'a' => 'Yes, every generated domain shows real-time registration pricing with one-click cart checkout.']
            ]
        ],
        'mx-lookup' => [
            'title' => 'MX Record Lookup - Check Mail Exchange Server Records | Faridpur Web Host',
            'description' => 'Inspect mail exchanger (MX) records for any domain. Verify mail server hostnames, priorities, TTL, and resolve IP addresses for email delivery troubleshooting.',
            'keywords' => 'mx lookup, check mx records, mail exchange lookup, email server test, mail exchanger dns, google workspace mx check',
            'canonical' => $baseUrl . '/mx-lookup.php',
            'appName' => 'MX Record Lookup Tool',
            'appCategory' => 'NetworkingApplication',
            'faqs' => [
                ['q' => 'What is an MX record?', 'a' => 'An MX (Mail Exchanger) record directs incoming emails to the designated mail servers responsible for accepting messages on behalf of your domain.'],
                ['q' => 'What does MX priority mean?', 'a' => 'Priority determines the order in which mail servers are attempted. The lowest number (e.g. 1 or 5) is tried first; higher numbers serve as backup fallbacks.']
            ]
        ],
        'email-health' => [
            'title' => 'Email Health & Deliverability Checker - SPF, DKIM, DMARC, MX Test | Faridpur Web Host',
            'description' => 'Comprehensive email deliverability audit. Validate SPF records, DKIM configuration, DMARC policies, MX routing, and reverse PTR records to stop emails going to spam.',
            'keywords' => 'email health check, spf checker, dkim validator, dmarc record test, email deliverability audit, email spam test, reverse ptr check',
            'canonical' => $baseUrl . '/email-health.php',
            'appName' => 'Email Health & Deliverability Checker',
            'appCategory' => 'SecurityApplication',
            'faqs' => [
                ['q' => 'Why are my emails landing in Gmail/Yahoo spam folders?', 'a' => 'Modern email providers enforce strict authentication. Missing SPF, DKIM, or DMARC records cause recipient servers to flag messages as suspicious or fraudulent.'],
                ['q' => 'What is the difference between SPF, DKIM, and DMARC?', 'a' => 'SPF lists authorized sending IPs; DKIM cryptographically signs emails to prove they were not forged; DMARC dictates what to do (none, quarantine, reject) if SPF or DKIM fail.']
            ]
        ],
        'ping-test' => [
            'title' => 'Online Ping Test - Check Server Latency & Packet Loss | Faridpur Web Host',
            'description' => 'Test network latency, packet loss, and round-trip time (RTT) to any server or IP address directly from our cloud network edge.',
            'keywords' => 'ping test online, check server latency, ping ip address, ping website, network packet loss test, rtt latency test',
            'canonical' => $baseUrl . '/ping-test.php',
            'appName' => 'Online Server Ping Test',
            'appCategory' => 'NetworkingApplication',
            'faqs' => [
                ['q' => 'What does a Ping test measure?', 'a' => 'Ping measures the round-trip time (in milliseconds) for data packets sent from our network node to your target server and back.'],
                ['q' => 'What causes packet loss during a ping test?', 'a' => 'Network congestion, faulty hardware, rate-limiting firewalls, or intermediate ISP routing issues cause dropped packets.']
            ]
        ],
        'port-checker' => [
            'title' => 'Open Port Checker - Scan TCP Ports Online | Faridpur Web Host',
            'description' => 'Check if specific TCP ports (80, 443, 21, 22, 25, 3306, 8080) are open, filtered, or blocked on your server or firewall.',
            'keywords' => 'open port checker, port scanner online, check port 80 443, test open port, firewall port test, check port 22 21 3306',
            'canonical' => $baseUrl . '/port-checker.php',
            'appName' => 'Open TCP Port Checker',
            'appCategory' => 'NetworkingApplication',
            'faqs' => [
                ['q' => 'What does an open port mean?', 'a' => 'An open port indicates that an application (e.g. web server on port 80/443 or SSH on port 22) is actively listening and accepting incoming network connections.'],
                ['q' => 'Why is my port showing as closed or filtered?', 'a' => 'A closed port means the server rejected the connection. A filtered port means a firewall (e.g. CSF, UFW, AWS Security Group) silently dropped the packet.']
            ]
        ],
        'traceroute' => [
            'title' => 'Online Traceroute Tool - Trace Network Hops & Routing Path | Faridpur Web Host',
            'description' => 'Trace network route packets take from our servers to your host. Identify intermediate routing hops, network bottlenecks, and peering latency.',
            'keywords' => 'online traceroute, traceroute tool, trace network hops, network route test, mtr traceroute online, bgp routing latency',
            'canonical' => $baseUrl . '/traceroute.php',
            'appName' => 'Online Traceroute Tool',
            'appCategory' => 'NetworkingApplication',
            'faqs' => [
                ['q' => 'How does traceroute work?', 'a' => 'Traceroute sends packets with increasing TTL (Time-To-Live) values to discover every intermediate router (hop) between our servers and your destination.'],
                ['q' => 'Why do some hops show asterisks (* * *)?', 'a' => 'Asterisks mean the intermediate router has ICMP rate limiting or firewall rules blocking time-exceeded messages; it does not necessarily mean an outage.']
            ]
        ],
        'hosting-ip' => [
            'title' => 'Hosting IP Lookup - Find Website Server IP & Datacenter Location | Faridpur Web Host',
            'description' => 'Discover the real IP address, web hosting provider, ASN, datacenter country, and reverse DNS hostname for any website.',
            'keywords' => 'hosting ip lookup, find website ip, web host checker, who is hosting this site, ip datacenter lookup, reverse dns lookup',
            'canonical' => $baseUrl . '/hosting-ip.php',
            'appName' => 'Hosting IP Lookup Tool',
            'appCategory' => 'UtilitiesApplication',
            'faqs' => [
                ['q' => 'How do I find where a website is hosted?', 'a' => 'Enter the domain name in our Hosting IP Lookup tool. It resolves the IP address, identifies the hosting company (e.g. Faridpur Web Host, Cloudflare, AWS), and shows geographic location.'],
                ['q' => 'Why does a site show Cloudflare as the host?', 'a' => 'If a website uses Cloudflare CDN proxy, the public IP belongs to Cloudflare rather than the origin server for security and DDoS shielding.']
            ]
        ],
        'ip-lookup' => [
            'title' => 'IP Geolocation Lookup - Check IP Address Details & ASN | Faridpur Web Host',
            'description' => 'Lookup any IPv4 or IPv6 address. Find geographic coordinates, city, country, ISP, organization, ASN, and reverse DNS details.',
            'keywords' => 'ip lookup, ip geolocation, check my ip, lookup ip address, asn lookup, ip whois, country ip lookup',
            'canonical' => $baseUrl . '/ip-lookup.php',
            'appName' => 'IP Geolocation Lookup Tool',
            'appCategory' => 'UtilitiesApplication',
            'faqs' => [
                ['q' => 'How accurate is IP geolocation?', 'a' => 'Country and city-level geolocation is typically 95-99% accurate for fixed broadband and datacenter IPs, though mobile carrier IPs may route through regional gateways.'],
                ['q' => 'What is an ASN (Autonomous System Number)?', 'a' => 'An ASN is a unique number assigned to an ISP or network operator that controls routing across internet backbone protocols (BGP).']
            ]
        ],
        'http-status' => [
            'title' => 'HTTP Status Code Checker - Check 200, 301, 404, 500 Responses | Faridpur Web Host',
            'description' => 'Check HTTP response status codes, redirects, response time, and server headers. Diagnose 404 Not Found, 301 Redirects, and 500 Server Errors.',
            'keywords' => 'http status checker, check http response code, 301 redirect test, 404 checker, server response test, 500 internal server error',
            'canonical' => $baseUrl . '/http-status.php',
            'appName' => 'HTTP Status Code Checker',
            'appCategory' => 'UtilitiesApplication',
            'faqs' => [
                ['q' => 'What are the main HTTP status code classes?', 'a' => '2xx means Success (200 OK), 3xx means Redirection (301 Moved Permanently), 4xx means Client Error (404 Not Found), and 5xx means Server Error (500 Internal Error).'],
                ['q' => 'Why is checking HTTP status important for SEO?', 'a' => 'Broken links (404s) and broken redirect chains waste search engine crawl budget and damage organic rankings.']
            ]
        ],
        'headers' => [
            'title' => 'HTTP Response Headers Checker - Inspect Server Headers | Faridpur Web Host',
            'description' => 'View complete HTTP request and response headers sent by any web server. Inspect Content-Type, Cache-Control, Server, Set-Cookie, and Keep-Alive.',
            'keywords' => 'http headers checker, inspect response headers, view server headers, cache-control test, web headers viewer, server banner test',
            'canonical' => $baseUrl . '/headers.php',
            'appName' => 'HTTP Response Headers Inspector',
            'appCategory' => 'UtilitiesApplication',
            'faqs' => [
                ['q' => 'What are HTTP headers?', 'a' => 'HTTP headers are metadata exchanged between client browsers and web servers defining content encoding, caching directives, server software, and session cookies.'],
                ['q' => 'How do headers affect caching?', 'a' => 'Headers like Cache-Control and Expires instruct browsers and CDN edge caches on how long to store static assets before re-fetching from origin.']
            ]
        ],
        'security-headers' => [
            'title' => 'Security Headers Checker - Audit HSTS, CSP, X-Frame-Options | Faridpur Web Host',
            'description' => 'Audit website security headers. Check Strict-Transport-Security (HSTS), Content-Security-Policy (CSP), X-Frame-Options, X-Content-Type-Options, and Referrer-Policy.',
            'keywords' => 'security headers checker, hsts test, csp validator, x-frame-options test, web security audit, prevent clickjacking, secure headers test',
            'canonical' => $baseUrl . '/security-headers.php',
            'appName' => 'HTTP Security Headers Auditor',
            'appCategory' => 'SecurityApplication',
            'faqs' => [
                ['q' => 'Why are security headers critical?', 'a' => 'Security headers protect website visitors from Cross-Site Scripting (XSS), clickjacking, code injection, and man-in-the-middle downgrade attacks.'],
                ['q' => 'What is HSTS?', 'a' => 'Strict-Transport-Security (HSTS) forces web browsers to communicate exclusively over secure HTTPS, preventing SSL stripping attacks.']
            ]
        ],
        'ssl-checker' => [
            'title' => 'Free SSL Certificate Checker - Verify HTTPS & Certificate Chain | Faridpur Web Host',
            'description' => 'Test and verify your SSL/TLS certificate installation. Check certificate issuer, validity period, SANs, cipher suites, TLS version, and expiration countdown.',
            'keywords' => 'ssl checker, verify ssl certificate, check https status, ssl certificate test, tls certificate checker, lets encrypt check, ssl chain validator',
            'canonical' => $baseUrl . '/ssl-checker.php',
            'appName' => 'SSL Certificate Checker',
            'appCategory' => 'SecurityApplication',
            'faqs' => [
                ['q' => 'How do I know if my SSL certificate is working?', 'a' => 'Enter your domain in our SSL Checker. It inspects whether the certificate is valid, issued by a trusted Certificate Authority (CA), and configured with intermediate chain certificates.'],
                ['q' => 'Do all Faridpur Web Host plans include free SSL?', 'a' => 'Yes, all our NVMe Cloud Hosting plans come with free, automated Let\'s Encrypt AutoSSL certificates with unlimited renewals.']
            ]
        ],
        'ssl-expiry' => [
            'title' => 'SSL Expiry Date Checker - Track Certificate Expiration Countdown | Faridpur Web Host',
            'description' => 'Check when your SSL certificate expires. Get exact expiration date, remaining days countdown, and renew your SSL before browser warnings appear.',
            'keywords' => 'ssl expiry checker, check ssl expiration date, ssl countdown, certificate renewal check, free ssl test, ssl expiration monitor',
            'canonical' => $baseUrl . '/ssl-expiry.php',
            'appName' => 'SSL Certificate Expiry Checker',
            'appCategory' => 'SecurityApplication',
            'faqs' => [
                ['q' => 'What happens if an SSL certificate expires?', 'a' => 'Browsers immediately display severe "Your connection is not private" (NET::ERR_CERT_DATE_INVALID) security warnings, driving visitors away.'],
                ['q' => 'When should I renew an SSL certificate?', 'a' => 'It is recommended to renew SSL certificates at least 15 to 30 days before their expiration deadline.']
            ]
        ],
        'blacklist-checker' => [
            'title' => 'IP & Domain Blacklist Checker - Scan 50+ Spam & DNSBL Lists | Faridpur Web Host',
            'description' => 'Check if your mail server IP or domain is listed on major anti-spam DNSBL blacklists like Spamhaus, SORBS, Barracuda, and SpamCop.',
            'keywords' => 'blacklist checker, ip blacklist check, spamhaus check, dnsbl lookup, check email blacklist, mail server blacklist check',
            'canonical' => $baseUrl . '/blacklist-checker.php',
            'appName' => 'IP & Domain Blacklist Checker',
            'appCategory' => 'SecurityApplication',
            'faqs' => [
                ['q' => 'What does it mean if my IP is blacklisted?', 'a' => 'Major mail providers (Gmail, Outlook, Yahoo) will reject or mark incoming emails from blacklisted IPs as spam.'],
                ['q' => 'How do I delist an IP from a DNSBL?', 'a' => 'First identify and fix the spam source (compromised mailbox, malware script, or misconfigured open relay), then submit a removal request on the blacklist provider\'s website.']
            ]
        ],
        'speed-test' => [
            'title' => 'Website Speed Test - Measure TTFB, Load Time & Page Size | Faridpur Web Host',
            'description' => 'Benchmark website performance from our high-speed NVMe cloud servers. Measure Time to First Byte (TTFB), DNS resolution, total load time, and response size.',
            'keywords' => 'website speed test, check page load time, ttfb test, test website speed free, speed test bangladesh, core web vitals test',
            'canonical' => $baseUrl . '/speed-test.php',
            'appName' => 'Website Speed Benchmark Test',
            'appCategory' => 'UtilitiesApplication',
            'faqs' => [
                ['q' => 'What is Time to First Byte (TTFB)?', 'a' => 'TTFB measures the duration from when a browser requests a page until the first byte of data is received from the server. A good TTFB is under 200ms.'],
                ['q' => 'How can I speed up my website?', 'a' => 'Switch to high-speed NVMe Cloud Hosting with LiteSpeed Web Server, enable LiteSpeed Cache, optimize images with WebP, and use a CDN.']
            ]
        ],
        'uptime-checker' => [
            'title' => 'Website Uptime Checker - Test Is Website Down Right Now | Faridpur Web Host',
            'description' => 'Check if your website is down for everyone or just you. Test server availability, response latency, and HTTP status code from our cloud edge.',
            'keywords' => 'uptime checker, is it down right now, website down checker, test site uptime, check website availability, server status check',
            'canonical' => $baseUrl . '/uptime-checker.php',
            'appName' => 'Website Uptime Checker',
            'appCategory' => 'UtilitiesApplication',
            'faqs' => [
                ['q' => 'How does the uptime checker determine if a site is down?', 'a' => 'Our servers send live HTTP GET requests to test if the remote server establishes a connection and returns a valid 200 OK status code.'],
                ['q' => 'Why does a site work for me but show down on tests?', 'a' => 'Local ISP routing or browser cache might make a site seem accessible, while remote external networks fail to connect.']
            ]
        ],
        'seo-checker' => [
            'title' => 'Free On-Page SEO Checker - Audit Meta Tags, Headings & Images | Faridpur Web Host',
            'description' => 'Comprehensive on-page SEO analyzer. Audit meta titles, descriptions, H1-H3 hierarchy, image alt tags, Open Graph, mobile viewport, and canonical tags.',
            'keywords' => 'seo checker, on page seo audit, meta tag checker, h1 heading test, free seo analysis tool, website seo report bangladesh',
            'canonical' => $baseUrl . '/seo-checker.php',
            'appName' => 'On-Page SEO Analyzer',
            'appCategory' => 'SEOApplication',
            'faqs' => [
                ['q' => 'What does the On-Page SEO Checker inspect?', 'a' => 'It audits title tag lengths, meta descriptions, H1/H2/H3 tag presence, image alt attributes, canonical link integrity, Open Graph tags, and mobile viewport settings.'],
                ['q' => 'Why is on-page SEO essential?', 'a' => 'On-page SEO helps search engine bots understand your content structure and relevance, directly impacting keyword rankings and organic traffic.']
            ]
        ],
        'tech-stack' => [
            'title' => 'Website Tech Stack Detector - Detect CMS, Server, PHP & Frameworks | Faridpur Web Host',
            'description' => 'Detect technologies powering any website. Identify CMS (WordPress, Joomla), Web Server (LiteSpeed, Nginx, Apache), PHP, JavaScript libraries, CDN, and Analytics.',
            'keywords' => 'tech stack detector, what cms is that, detect wordpress theme, web server detector, litespeed checker, website technology profiler',
            'canonical' => $baseUrl . '/tech-stack.php',
            'appName' => 'Website Tech Stack Detector',
            'appCategory' => 'UtilitiesApplication',
            'faqs' => [
                ['q' => 'How does the Tech Stack Detector identify technologies?', 'a' => 'It analyzes response headers, HTML meta generator tags, script src signatures, CSS stylesheets, and cookie headers.'],
                ['q' => 'Can it detect WordPress versions and plugins?', 'a' => 'Yes, it detects core WordPress installations, active caching solutions (LiteSpeed, WP Rocket), and popular frontend JS libraries.']
            ]
        ],
        'redirect-checker' => [
            'title' => 'URL Redirect Checker - Trace 301, 302, 307 & Canonical Redirects | Faridpur Web Host',
            'description' => 'Trace full redirect chains and status codes (301, 302, 307, 308, JS refresh). Detect redirect loops and preserve SEO link equity.',
            'keywords' => 'redirect checker, 301 redirect test, trace redirect chain, check url redirects, redirect loop checker, 302 redirect status',
            'canonical' => $baseUrl . '/redirect-checker.php',
            'appName' => 'URL Redirect Path Checker',
            'appCategory' => 'UtilitiesApplication',
            'faqs' => [
                ['q' => 'Why are redirect chains harmful to SEO?', 'a' => 'Long redirect chains slow down page load times, dilute PageRank link equity, and may cause search engine bots to stop crawling before reaching the target page.'],
                ['q' => 'What is the difference between 301 and 302 redirects?', 'a' => 'A 301 is Permanent and transfers full SEO ranking credit to the new URL; a 302 is Temporary and preserves the original URL in search indexes.']
            ]
        ],
        'robots-checker' => [
            'title' => 'Robots.txt Validator & Tester - Check Search Crawler Access | Faridpur Web Host',
            'description' => 'Validate robots.txt syntax. Test User-agent rules, Allow/Disallow directives, crawl-delay, and XML sitemap references to ensure search bot access.',
            'keywords' => 'robots.txt validator, test robots.txt, robots syntax checker, search crawler rules, googlebot robots test, disallow checker',
            'canonical' => $baseUrl . '/robots-checker.php',
            'appName' => 'Robots.txt Validator & Tester',
            'appCategory' => 'SEOApplication',
            'faqs' => [
                ['q' => 'What is the purpose of robots.txt?', 'a' => 'Robots.txt tells web crawlers (like Googlebot and Bingbot) which URLs and directories they are permitted or disallowed from requesting.'],
                ['q' => 'Can robots.txt remove a page from Google Search?', 'a' => 'No. Robots.txt only prevents crawling; to prevent indexing, you should use a `<meta name="robots" content="noindex">` tag.']
            ]
        ],
        'sitemap-checker' => [
            'title' => 'XML Sitemap Checker & Validator - Test URLs & Index Hierarchy | Faridpur Web Host',
            'description' => 'Validate XML sitemap structure, inspect sitemap index hierarchies, count URLs, check lastmod timestamps, and verify HTTP status of mapped pages.',
            'keywords' => 'sitemap checker, xml sitemap validator, test sitemap online, check sitemap urls, google sitemap tester, sitemap index test',
            'canonical' => $baseUrl . '/sitemap-checker.php',
            'appName' => 'XML Sitemap Validator',
            'appCategory' => 'SEOApplication',
            'faqs' => [
                ['q' => 'Why is an XML sitemap important?', 'a' => 'An XML sitemap provides search engines with a comprehensive roadmap of all canonical pages on your website, accelerating indexing of new content.'],
                ['q' => 'What is a sitemap index file?', 'a' => 'A sitemap index is an XML file that references multiple sub-sitemaps (e.g. post-sitemap.xml, page-sitemap.xml), required when a site exceeds 50,000 URLs.']
            ]
        ]
    ];

    if (isset($toolsSeo[$pageKey])) {
        $data = $toolsSeo[$pageKey];

        // Build Schema.org JSON-LD
        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'SoftwareApplication',
                    'name' => $data['appName'],
                    'operatingSystem' => 'Web Browser, iOS, Android, Windows, macOS, Linux',
                    'applicationCategory' => $data['appCategory'],
                    'url' => $data['canonical'],
                    'offers' => [
                        '@type' => 'Offer',
                        'price' => '0.00',
                        'priceCurrency' => 'USD'
                    ],
                    'description' => $data['description']
                ]
            ]
        ];

        // Add FAQPage Schema if FAQs exist
        if (!empty($data['faqs'])) {
            $faqEntities = [];
            foreach ($data['faqs'] as $faq) {
                $faqEntities[] = [
                    '@type' => 'Question',
                    'name' => $faq['q'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $faq['a']
                    ]
                ];
            }
            $schema['@graph'][] = [
                '@type' => 'FAQPage',
                'mainEntity' => $faqEntities
            ];
        }

        return [
            'customTitle' => $data['title'],
            'metaDescription' => $data['description'],
            'metaKeywords' => $data['keywords'],
            'canonicalUrl' => $data['canonical'],
            'schemaJsonLd' => json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        ];
    }

    return [];
});
