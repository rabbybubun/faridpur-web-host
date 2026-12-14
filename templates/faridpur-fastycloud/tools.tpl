{* FARIDPUR FASTYCLOUD - 25 FREE WEB & NETWORK DIAGNOSTIC TOOLS HUB *}

{literal}
<style>
.tools-hub-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #1b5eaf 100%);
    padding: 60px 20px 70px;
    text-align: center;
    color: #ffffff;
    border-radius: 20px;
    margin-bottom: 35px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 12px 35px rgba(15, 23, 42, 0.15);
}
.tools-hub-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 20% 25%, rgba(27, 94, 175, 0.4), transparent 60%),
                radial-gradient(circle at 80% 80%, rgba(37, 99, 235, 0.3), transparent 50%);
    pointer-events: none;
}
.tools-hub-content {
    position: relative;
    z-index: 2;
    max-width: 820px;
    margin: 0 auto;
}
.tools-hub-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 7px 18px;
    border-radius: 30px;
    font-size: 13.5px;
    font-weight: 700;
    color: #93c5fd;
    margin-bottom: 18px;
}
.tools-hub-title {
    font-size: 40px;
    font-weight: 800;
    margin-bottom: 14px;
    color: #ffffff !important;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.45);
    letter-spacing: -0.5px;
}
.tools-hub-desc {
    font-size: 16.5px;
    color: #e2e8f0 !important;
    line-height: 1.6;
    margin-bottom: 30px;
}

/* Search Bar */
.tools-search-wrap {
    max-width: 580px;
    margin: 0 auto;
    position: relative;
}
.tools-search-input {
    width: 100%;
    height: 54px;
    padding: 12px 20px 12px 50px;
    border-radius: 50px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    background: rgba(255, 255, 255, 0.95);
    font-size: 15px;
    color: #0f172a;
    outline: none;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.18);
    transition: all 0.25s ease;
}
.tools-search-input:focus {
    background: #ffffff;
    border-color: #3b82f6;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.35);
}
.tools-search-icon {
    position: absolute;
    left: 20px;
    top: 50%;
    transform: translateY(-50%);
    color: #64748b;
    font-size: 17px;
}

/* Category Filter Tabs */
.tools-nav-tabs {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
    margin-bottom: 40px;
}
.tool-filter-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 700;
    color: #475569;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
}
.tool-filter-btn:hover {
    color: #1b5eaf;
    border-color: #cbd5e1;
    transform: translateY(-1px);
}
.tool-filter-btn.active {
    background: #1b5eaf;
    color: #ffffff;
    border-color: #1b5eaf;
    box-shadow: 0 4px 14px rgba(27, 94, 175, 0.3);
}
.tool-filter-count {
    background: rgba(0, 0, 0, 0.08);
    padding: 2px 7px;
    border-radius: 12px;
    font-size: 11.5px;
}
.tool-filter-btn.active .tool-filter-count {
    background: rgba(255, 255, 255, 0.25);
    color: #ffffff;
}

/* Category Group Header */
.category-section-title {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 45px 0 22px;
    padding-bottom: 12px;
    border-bottom: 2px solid #e2e8f0;
}
.category-section-title h2 {
    font-size: 24px;
    font-weight: 800;
    color: #0f172a;
    margin: 0;
}
.category-icon-badge {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #eff6ff;
    color: #1b5eaf;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

/* Grid & Cards */
.tools-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
    gap: 24px;
    margin-bottom: 40px;
}
.tool-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    padding: 28px;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
}
.tool-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 32px rgba(0, 0, 0, 0.09);
    border-color: #cbd5e1;
}
.tool-card-icon-wrap {
    width: 54px;
    height: 54px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    color: #ffffff;
    margin-bottom: 20px;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
}
.tool-card-badge {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 4px 10px;
    border-radius: 20px;
    background: #f1f5f9;
    color: #475569;
    display: inline-block;
    margin-bottom: 12px;
}
.tool-card-title {
    font-size: 20px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 10px;
}
.tool-card-desc {
    font-size: 14px;
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 24px;
    flex: 1;
}
.btn-launch-tool {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 700;
    color: #ffffff;
    text-decoration: none !important;
    transition: all 0.2s ease;
}
.btn-launch-tool:hover {
    opacity: 0.93;
    transform: translateY(-1px);
    color: #ffffff;
}

/* SEO Content Section */
.tools-seo-content {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 45px 40px;
    margin-top: 50px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
}
.tools-seo-content h2 {
    font-size: 26px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 18px;
}
.tools-seo-content h3 {
    font-size: 20px;
    font-weight: 700;
    color: #1e293b;
    margin-top: 28px;
    margin-bottom: 12px;
}
.tools-seo-content p {
    font-size: 15px;
    color: #475569;
    line-height: 1.7;
    margin-bottom: 16px;
}
.tools-feature-pills {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 16px;
    margin: 25px 0;
}
.feature-pill {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    padding: 16px;
    border-radius: 12px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
}
.feature-pill i {
    color: #1b5eaf;
    font-size: 20px;
    margin-top: 2px;
}
.feature-pill-title {
    font-size: 15px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 4px;
}
.feature-pill-desc {
    font-size: 13px;
    color: #64748b;
    line-height: 1.5;
    margin: 0;
}

/* FAQ Accordion */
.tools-faq-item {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    margin-bottom: 12px;
    overflow: hidden;
}
.tools-faq-q {
    padding: 18px 22px;
    background: #f8fafc;
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: background 0.2s ease;
}
.tools-faq-q:hover {
    background: #f1f5f9;
}
.tools-faq-a {
    padding: 20px 22px;
    font-size: 14.5px;
    color: #475569;
    line-height: 1.7;
    background: #ffffff;
    border-top: 1px solid #e2e8f0;
}

@media (max-width: 768px) {
    .tools-hub-hero { padding: 45px 16px 50px; border-radius: 14px; }
    .tools-hub-title { font-size: 30px; }
    .tools-hub-desc { font-size: 14.5px; }
    .tools-grid { grid-template-columns: 1fr; }
    .tools-seo-content { padding: 25px 20px; }
}
</style>
{/literal}

<!-- JSON-LD Structured Data for Search Engines & AI Overviews -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "SoftwareApplication",
  "name": "Faridpur Web Host Diagnostic & Webmaster Tools Hub",
  "operatingSystem": "Web Browser, iOS, Android, Windows, macOS, Linux",
  "applicationCategory": "UtilitiesApplication, NetworkingApplication, SEOApplication",
  "offers": {
    "@type": "Offer",
    "price": "0.00",
    "priceCurrency": "USD"
  },
  "description": "Collection of 25 free online webmaster tools: WHOIS, Domain Availability, Domain Generator, DNS Propagation, MX Lookup, Email Health, Hosting IP, IP Geolocation, Port Checker, Ping, Traceroute, HTTP Status, Headers, Security Headers, SSL Expiry, Website Speed Test, Uptime, Tech Stack, Robots.txt, XML Sitemap, and On-Page SEO Checker."
}
</script>

<div class="tools-hub-hero">
    <div class="tools-hub-content">
        <div class="tools-hub-badge">
            <i class="fas fa-toolbox"></i> {$toolsList|@count} Free Network &amp; Webmaster Utilities
        </div>
        <h1 class="tools-hub-title">Web &amp; Network Tools Suite</h1>
        <p class="tools-hub-desc">Diagnose domain DNS, test server latency, scan open ports, audit HTTP security headers, verify email health, benchmark speed, and analyze on-page SEO instantly from our cloud edge.</p>
        
        <div class="tools-search-wrap">
            <i class="fas fa-search tools-search-icon"></i>
            <input type="text" id="toolsSearchInput" class="tools-search-input" placeholder="Search across all {$toolsList|@count} tools (e.g. DNS, Email, SSL, Ping, Headers, SEO)..." />
        </div>
    </div>
</div>

<div class="container" style="max-width: 1180px; margin: 0 auto 60px;">

    <!-- Category Filter Tabs (6 User-Requested Categories) -->
    <div class="tools-nav-tabs">
        <button class="tool-filter-btn active" data-cat="all">
            <i class="fas fa-th-large"></i> All Tools <span class="tool-filter-count">{$toolsList|@count}</span>
        </button>
        {foreach from=$categories key=catKey item=cat}
            <button class="tool-filter-btn" data-cat="{$catKey}">
                <i class="{$cat.icon}"></i> {$cat.name}
            </button>
        {/foreach}
    </div>

    <!-- Categorized Grid of 23 Tools -->
    <div class="tools-grid" id="toolsGrid">
        {foreach from=$toolsList item=tool}
            <div class="tool-card" data-category="{$tool.category}" data-title="{$tool.title|lower}" data-desc="{$tool.desc|lower}">
                <div>
                    <div class="tool-card-icon-wrap" style="background: {$tool.color};">
                        <i class="{$tool.icon}"></i>
                    </div>
                    <span class="tool-card-badge">{$tool.badge}</span>
                    <h3 class="tool-card-title">{$tool.title}</h3>
                    <p class="tool-card-desc">{$tool.desc}</p>
                </div>
                <div>
                    <a href="{$WEB_ROOT}/{$tool.url}" class="btn-launch-tool" style="background: {$tool.color};">
                        Launch Tool <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        {/foreach}
    </div>

    <!-- Empty Search State -->
    <div id="noToolsFound" style="display: none; text-align: center; padding: 60px 20px; background: #ffffff; border-radius: 16px; border: 1px dashed #cbd5e1;">
        <i class="fas fa-search" style="font-size: 36px; color: #94a3b8; margin-bottom: 14px;"></i>
        <h3 style="font-size: 20px; font-weight: 700; color: #1e293b;">No matching tools found</h3>
        <p style="font-size: 14px; color: #64748b; margin-bottom: 16px;">Try adjusting your search terms or click "All Tools" above.</p>
        <button type="button" class="btn btn-sm btn-primary" onclick="resetToolsFilter()">Show All {$toolsList|@count} Tools</button>
    </div>

    <!-- Rich SEO Content & Knowledge Section -->
    <div class="tools-seo-content">
        <h2>Professional Web &amp; Network Diagnostics for Webmasters &amp; Developers</h2>
        <p>In today's fast-paced digital ecosystem, high website availability, correct DNS routing, secure SSL encryption, and peak performance are mission-critical. <strong>Faridpur Web Host</strong> provides a suite of 25 professional-grade, 100% free webmaster and network diagnostic utilities. Whether you are troubleshooting email delivery with our <strong>MX Record Lookup</strong>, verifying worldwide resolution with <strong>DNS Propagation</strong>, auditing server security with <strong>HTTP Headers &amp; Port Checker</strong>, or inspecting <strong>On-Page SEO &amp; Sitemaps</strong>, our cloud edge tools deliver instantaneous, real-time insights.</p>

        <div class="tools-feature-pills">
            <div class="feature-pill">
                <i class="fas fa-bolt"></i>
                <div>
                    <div class="feature-pill-title">Lightning-Fast Edge Execution</div>
                    <p class="feature-pill-desc">Direct query execution from high-bandwidth multi-datacenter network nodes.</p>
                </div>
            </div>
            <div class="feature-pill">
                <i class="fas fa-mobile-alt"></i>
                <div>
                    <div class="feature-pill-title">100% Mobile &amp; Responsive</div>
                    <p class="feature-pill-desc">Seamless diagnostic inspection on smartphones, tablets, and desktop workstations.</p>
                </div>
            </div>
            <div class="feature-pill">
                <i class="fas fa-lock"></i>
                <div>
                    <div class="feature-pill-title">No Sign-up or Credit Card Required</div>
                    <p class="feature-pill-desc">All 25 diagnostic utilities are completely free and available 24/7/365.</p>
                </div>
            </div>
            <div class="feature-pill">
                <i class="fas fa-robot"></i>
                <div>
                    <div class="feature-pill-title">AI &amp; Search Engine Optimized</div>
                    <p class="feature-pill-desc">Structured outputs conforming to RFC internet standards and schema.org specifications.</p>
                </div>
            </div>
        </div>

        <h3>Frequently Asked Questions (FAQ)</h3>
        <div class="tools-faq-item">
            <div class="tools-faq-q" onclick="toggleFaq(this)">
                <span>What are Faridpur Web Host diagnostic tools used for?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="tools-faq-a" style="display: block;">
                Our diagnostic suite allows webmasters, system administrators, web developers, and digital marketers to test domain ownership (WHOIS), check multi-region DNS propagation, scan open server ports, trace network latency (Ping &amp; Traceroute), audit SSL certificates &amp; expiration, benchmark site speed, and evaluate on-page SEO health.
            </div>
        </div>

        <div class="tools-faq-item">
            <div class="tools-faq-q" onclick="toggleFaq(this)">
                <span>How does DNS Propagation checking work?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="tools-faq-a" style="display: none;">
                When you update nameservers or DNS records (A, MX, CNAME), the changes must replicate across internet service providers worldwide. Our DNS Propagation tool simultaneously queries authoritative public resolvers across North America, Europe, Asia, and Australia to verify whether your new DNS records are live across the globe.
            </div>
        </div>

        <div class="tools-faq-item">
            <div class="tools-faq-q" onclick="toggleFaq(this)">
                <span>Are these diagnostic tools free to use?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="tools-faq-a" style="display: none;">
                Yes, all 25 tools in the Faridpur Web Host Tools Hub are 100% free with unlimited queries. You do not need to register an account or provide payment information.
            </div>
        </div>

        <div class="tools-faq-item">
            <div class="tools-faq-q" onclick="toggleFaq(this)">
                <span>How can I improve my website's speed and SEO score?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="tools-faq-a" style="display: none;">
                Run your URL through our <strong>Website Speed Test</strong> and <strong>SEO Checker</strong>. Ensure you are using NVMe SSD Hosting with LiteSpeed Web Server, configure caching, compress images with modern WebP formats, ensure valid SSL certificates, and correct any missing canonical or meta tags.
            </div>
        </div>
    </div>
</div>

{literal}
<script>
document.addEventListener("DOMContentLoaded", function() {
    var searchInput = document.getElementById("toolsSearchInput");
    var filterBtns = document.querySelectorAll(".tool-filter-btn");
    var cards = document.querySelectorAll(".tool-card");
    var noFound = document.getElementById("noToolsFound");
    var activeCategory = "all";

    function filterTools() {
        var query = searchInput.value.trim().toLowerCase();
        var visibleCount = 0;

        cards.forEach(function(card) {
            var cat = card.dataset.category;
            var title = card.dataset.title || "";
            var desc = card.dataset.desc || "";

            var matchesCat = (activeCategory === "all" || cat === activeCategory);
            var matchesSearch = (query === "" || title.indexOf(query) !== -1 || desc.indexOf(query) !== -1);

            if (matchesCat && matchesSearch) {
                card.style.display = "flex";
                visibleCount++;
            } else {
                card.style.display = "none";
            }
        });

        if (visibleCount === 0) {
            noFound.style.display = "block";
        } else {
            noFound.style.display = "none";
        }
    }

    filterBtns.forEach(function(btn) {
        btn.addEventListener("click", function() {
            filterBtns.forEach(function(b) { b.classList.remove("active"); });
            this.classList.add("active");
            activeCategory = this.dataset.cat;
            filterTools();
        });
    });

    searchInput.addEventListener("input", filterTools);

    window.resetToolsFilter = function() {
        searchInput.value = "";
        activeCategory = "all";
        filterBtns.forEach(function(b) {
            if (b.dataset.cat === "all") b.classList.add("active");
            else b.classList.remove("active");
        });
        filterTools();
    };

    window.toggleFaq = function(el) {
        var answer = el.nextElementSibling;
        var icon = el.querySelector("i");
        if (answer.style.display === "none") {
            answer.style.display = "block";
            icon.className = "fas fa-chevron-up";
        } else {
            answer.style.display = "none";
            icon.className = "fas fa-chevron-down";
        }
    };
});
</script>
{/literal}
