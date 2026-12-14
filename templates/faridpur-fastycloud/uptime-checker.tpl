{* FARIDPUR FASTYCLOUD - WEBSITE UPTIME & AVAILABILITY CHECKER TOOL *}

{literal}
<style>
.tool-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #16a34a 100%);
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
    background: radial-gradient(circle at 20% 30%, rgba(22, 163, 74, 0.35), transparent 60%),
                radial-gradient(circle at 80% 80%, rgba(34, 197, 94, 0.2), transparent 50%);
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
    color: #bbf7d0;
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
    background: linear-gradient(135deg, #16a34a, #15803d);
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

/* Status Banner */
.uptime-status-banner {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    padding: 28px 32px;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
}
.status-pill-big {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 10px 24px;
    border-radius: 30px;
    font-size: 15px;
    font-weight: 800;
}
.status-pill-big.up { background: #dcfce7; color: #15803d; }
.status-pill-big.down { background: #fee2e2; color: #b91c1c; }

/* Waterfall Grid */
.waterfall-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 16px;
    margin-bottom: 40px;
}
.waterfall-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    text-align: center;
}
.waterfall-val { font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 4px; }
.waterfall-lbl { font-size: 13px; color: #64748b; font-weight: 600; }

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
  "name": "Faridpur Web Host Website Uptime & Availability Checker",
  "operatingSystem": "All",
  "applicationCategory": "UtilitiesApplication, NetworkApplication",
  "description": "Free real-time website uptime monitor inspecting HTTP status code, DNS lookup, TLS handshake, and Time to First Byte (TTFB)."
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is considered a good website response time?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A server response time (TTFB) under 200 milliseconds is considered optimal. Anything above 600ms is flagged by Google as needing optimization."
      }
    },
    {
      "@type": "Question",
      "name": "What is the uptime SLA provided by Faridpur Web Host?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Faridpur Web Host provides a 99.9% uptime SLA backed by redundant enterprise cloud infrastructure, automatic failover, and 24/7 proactive monitoring."
      }
    }
  ]
}
</script>

<div class="tool-hero">
    <div class="tool-hero-content">
        <div class="tool-badge">
            <i class="fas fa-heartbeat"></i> Real-Time Website Availability
        </div>
        <h1 class="tool-title">Website Uptime Checker</h1>
        <p class="tool-desc">Check if your website is online, measure server response latency (TTFB), inspect TLS handshake duration, and verify HTTP status codes in real time.</p>

        <form method="get" action="uptime-checker.php" class="tool-search-box">
            <input type="text" name="url" class="tool-search-input" placeholder="Enter website address (e.g. faridpurwebhost.com)..." value="{$searchedUrl}" required autocomplete="off" />
            <button type="submit" class="tool-search-btn">
                <i class="fas fa-play"></i> Check Uptime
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

    {if $uptimeData}
        <!-- Status Banner -->
        <div class="uptime-status-banner">
            <div>
                <span class="text-muted small font-weight-bold uppercase">CHECKED TARGET URL</span>
                <h4 class="font-weight-bold text-dark mb-1">{$searchedUrl}</h4>
                <p class="text-muted small mb-0">Status Code: <strong>HTTP {$uptimeData.httpCode}</strong></p>
            </div>
            <div>
                {if $uptimeData.isUp}
                    <span class="status-pill-big up">
                        <i class="fas fa-check-circle"></i> {$uptimeData.status}
                    </span>
                {else}
                    <span class="status-pill-big down">
                        <i class="fas fa-times-circle"></i> {$uptimeData.status}
                    </span>
                {/if}
            </div>
        </div>

        <!-- Latency Waterfall Grid -->
        <div class="waterfall-grid">
            <div class="waterfall-card">
                <div class="waterfall-val text-primary">{$uptimeData.namelookup} ms</div>
                <div class="waterfall-lbl">DNS Lookup</div>
            </div>
            <div class="waterfall-card">
                <div class="waterfall-val text-info">{$uptimeData.connect} ms</div>
                <div class="waterfall-lbl">TCP Connect</div>
            </div>
            <div class="waterfall-card">
                <div class="waterfall-val text-warning">{$uptimeData.appconnect} ms</div>
                <div class="waterfall-lbl">TLS Handshake</div>
            </div>
            <div class="waterfall-card">
                <div class="waterfall-val text-success">{$uptimeData.starttransfer} ms</div>
                <div class="waterfall-lbl">Time to First Byte (TTFB)</div>
            </div>
            <div class="waterfall-card">
                <div class="waterfall-val font-weight-bold">{$uptimeData.totalTime} ms</div>
                <div class="waterfall-lbl">Total Response Duration</div>
            </div>
        </div>
    {/if}

    <!-- Rich SEO Content -->
    <div class="tool-seo-box">
        <h2>Why Continuous Website Uptime &amp; Latency Auditing Matters</h2>
        <p>Every minute of website downtime leads to lost revenue, degraded customer confidence, and penalties in search engine ranking algorithms. Even when a website remains technically online, high response latencies or sluggish DNS resolution can drive users away before pages finish loading.</p>

        <h3>Faridpur Web Host 99.9% Uptime Guarantee</h3>
        <p>Built on enterprise cloud infrastructure with automated monitoring, SSD NVMe storage, and multi-homed BGP network routing, Faridpur Web Host guarantees peak availability for businesses in Bangladesh and worldwide.</p>
    </div>
</div>
