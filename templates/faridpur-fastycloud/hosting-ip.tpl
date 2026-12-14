{* FARIDPUR FASTYCLOUD - HOSTING IP & GEOLOCATION CHECKER TOOL *}

{literal}
<style>
.tool-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #1d4ed8 100%);
    padding: 55px 20px 65px;
    text-align: center;
    color: #ffffff;
    border-radius: 18px;
    margin-bottom: 35px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.15);
}
.tool-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 20% 30%, rgba(29, 78, 216, 0.35), transparent 60%),
                radial-gradient(circle at 80% 80%, rgba(37, 99, 235, 0.2), transparent 50%);
    pointer-events: none;
}
.tool-hero-content {
    position: relative;
    z-index: 2;
    max-width: 760px;
    margin: 0 auto;
}
.tool-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 6px 16px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    color: #bfdbfe;
    margin-bottom: 16px;
}
.tool-title {
    font-size: 36px;
    font-weight: 800;
    margin-bottom: 12px;
    color: #ffffff !important;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.45);
}
.tool-desc {
    font-size: 15px;
    color: #e2e8f0 !important;
    margin-bottom: 28px;
    line-height: 1.6;
}
.tool-search-box {
    background: #ffffff;
    border-radius: 50px;
    padding: 6px 8px 6px 20px;
    display: flex;
    align-items: center;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    max-width: 620px;
    margin: 0 auto;
}
.tool-search-input {
    border: none;
    outline: none;
    flex: 1;
    font-size: 15px;
    color: #0f172a;
    padding: 8px 10px;
    background: transparent;
}
.tool-search-btn {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #ffffff;
    border: none;
    border-radius: 50px;
    padding: 12px 28px;
    font-weight: 700;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.tool-search-btn:hover {
    opacity: 0.94;
    transform: translateY(-1px);
}

/* Geo Info Cards Grid */
.geo-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 24px;
    margin-bottom: 40px;
}
.geo-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03);
}
.geo-card-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
    padding-bottom: 12px;
    border-bottom: 1px solid #f1f5f9;
}
.geo-card-header i { font-size: 20px; color: #2563eb; }
.geo-card-header h4 { font-size: 16px; font-weight: 800; color: #0f172a; margin: 0; }
.geo-spec-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    font-size: 14px;
    border-bottom: 1px dashed #f1f5f9;
}
.geo-spec-row:last-child { border-bottom: none; }
.geo-spec-label { color: #64748b; font-weight: 600; }
.geo-spec-val { color: #0f172a; font-weight: 700; text-align: right; }

/* SEO Content */
.tool-seo-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 40px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.03);
}
.tool-seo-box h2 { font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 16px; }
.tool-seo-box h3 { font-size: 19px; font-weight: 700; color: #1e293b; margin-top: 24px; margin-bottom: 10px; }
.tool-seo-box p { font-size: 14.5px; color: #475569; line-height: 1.7; margin-bottom: 14px; }
</style>
{/literal}

<!-- JSON-LD Structured Data for Search Engines & AI Overviews -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Faridpur Web Host Hosting IP & Geolocation Checker",
  "operatingSystem": "All",
  "applicationCategory": "UtilitiesApplication, NetworkingApplication",
  "description": "Discover host IP address, datacenter location, ISP provider, Autonomous System Number (ASN), and reverse DNS hostname for any website."
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is hosting IP geolocation?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Hosting IP geolocation identifies the geographic physical location of the server where a website is hosted, including the country, city, ISP, and Autonomous System (ASN)."
      }
    },
    {
      "@type": "Question",
      "name": "Does server location impact website SEO?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes! Physical proximity to your target audience reduces network round-trip latency (TTFB), resulting in faster page loading which is a direct Google search ranking factor."
      }
    }
  ]
}
</script>

<div class="tool-hero">
    <div class="tool-hero-content">
        <div class="tool-badge">
            <i class="fas fa-server"></i> Hosting Server &amp; IP Geolocation
        </div>
        <h1 class="tool-title">Hosting IP &amp; Server Checker</h1>
        <p class="tool-desc">Discover the physical server location, hosting company, Autonomous System (ASN), reverse DNS (PTR), and network protocols for any domain or IP address.</p>

        <form method="get" action="hosting-ip.php" class="tool-search-box">
            <input type="text" name="host" class="tool-search-input" placeholder="Enter domain or IP (e.g. faridpurwebhost.com or 1.1.1.1)..." value="{$searchedHost}" required autocomplete="off" />
            <button type="submit" class="tool-search-btn">
                <i class="fas fa-search-location"></i> Check Host
            </button>
        </form>
    </div>
</div>

<div class="container" style="max-width: 1060px; margin: 0 auto 60px;">
    {if $error}
        <div class="alert alert-danger" style="border-radius: 12px; font-weight: 600;">
            <i class="fas fa-exclamation-circle mr-2"></i> {$error}
        </div>
    {/if}

    {if $geoData}
        <div class="geo-info-grid">
            <!-- Location & Country -->
            <div class="geo-card">
                <div class="geo-card-header">
                    <i class="fas fa-map-marked-alt"></i>
                    <h4>Datacenter Location</h4>
                </div>
                <div class="geo-spec-row">
                    <span class="geo-spec-label">Country</span>
                    <span class="geo-spec-val">{$geoData.flag} {$geoData.country} ({$geoData.countryCode})</span>
                </div>
                <div class="geo-spec-row">
                    <span class="geo-spec-label">City / Region</span>
                    <span class="geo-spec-val">{$geoData.city}, {$geoData.region}</span>
                </div>
                <div class="geo-spec-row">
                    <span class="geo-spec-label">Coordinates</span>
                    <span class="geo-spec-val">{$geoData.coordinates}</span>
                </div>
                <div class="geo-spec-row">
                    <span class="geo-spec-label">Timezone</span>
                    <span class="geo-spec-val">{$geoData.timezone}</span>
                </div>
            </div>

            <!-- IP & Network Addressing -->
            <div class="geo-card">
                <div class="geo-card-header">
                    <i class="fas fa-network-wired"></i>
                    <h4>IP &amp; Routing Specs</h4>
                </div>
                <div class="geo-spec-row">
                    <span class="geo-spec-label">IPv4 Address</span>
                    <span class="geo-spec-val"><code>{$geoData.ip}</code></span>
                </div>
                <div class="geo-spec-row">
                    <span class="geo-spec-label">IPv6 Address</span>
                    <span class="geo-spec-val">{if $geoData.ipv6}<code style="font-size:12px;">{$geoData.ipv6}</code>{else}<span class="text-muted small">Not Detected</span>{/if}</span>
                </div>
                <div class="geo-spec-row">
                    <span class="geo-spec-label">Reverse DNS (PTR)</span>
                    <span class="geo-spec-val"><span class="small font-weight-bold text-primary">{$geoData.ptr}</span></span>
                </div>
            </div>

            <!-- ISP & Autonomous System -->
            <div class="geo-card">
                <div class="geo-card-header">
                    <i class="fas fa-building"></i>
                    <h4>Provider &amp; ASN</h4>
                </div>
                <div class="geo-spec-row">
                    <span class="geo-spec-label">Hosting Provider / ISP</span>
                    <span class="geo-spec-val">{$geoData.isp}</span>
                </div>
                <div class="geo-spec-row">
                    <span class="geo-spec-label">Organization</span>
                    <span class="geo-spec-val">{$geoData.org}</span>
                </div>
                <div class="geo-spec-row">
                    <span class="geo-spec-label">Autonomous System (ASN)</span>
                    <span class="geo-spec-val"><span class="badge badge-primary">{$geoData.as}</span></span>
                </div>
            </div>
        </div>
    {/if}

    <!-- Rich SEO Content -->
    <div class="tool-seo-box">
        <h2>Why Server Geolocation &amp; Host Intelligence Matter</h2>
        <p>Understanding where a website is physically hosted provides vital insights into infrastructure quality, latency potential, and compliance with data residency regulations. Our <strong>Hosting IP &amp; Server Checker</strong> queries authoritative BGP routing tables and IP geolocation databases to accurately pinpoint where any server is situated.</p>

        <h3>The Advantage of Faridpur Web Host Cloud Infrastructure</h3>
        <p>Faridpur Web Host provides high-speed NVMe SSD hosting connected directly to low-latency internet backbones. By pairing ultra-fast LiteSpeed web servers with edge caching, our customers achieve lightning-fast TTFB (Time to First Byte) and premier global reach.</p>
    </div>
</div>
