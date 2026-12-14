{* FARIDPUR FASTYCLOUD - HTTP STATUS CODE & PROTOCOL CHECKER TOOL *}

{literal}
<style>
.tool-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #3b82f6 100%);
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
    background: radial-gradient(circle at 20% 30%, rgba(59, 130, 246, 0.35), transparent 60%),
                radial-gradient(circle at 80% 80%, rgba(96, 165, 250, 0.2), transparent 50%);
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
    background: linear-gradient(135deg, #3b82f6, #2563eb);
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
.status-code-banner {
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
.code-box-badge {
    padding: 10px 24px;
    border-radius: 30px;
    font-size: 20px;
    font-weight: 900;
}
.code-box-badge.success { background: #dcfce7; color: #15803d; }
.code-box-badge.info { background: #e0f2fe; color: #0369a1; }
.code-box-badge.warning { background: #fef3c7; color: #b45309; }
.code-box-badge.danger { background: #fee2e2; color: #b91c1c; }

/* Metrics Grid */
.status-metrics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 16px;
    margin-bottom: 40px;
}
.metric-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    text-align: center;
}
.metric-val { font-size: 20px; font-weight: 800; color: #0f172a; margin-bottom: 4px; }
.metric-lbl { font-size: 13px; color: #64748b; font-weight: 600; }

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
  "name": "Faridpur Web Host HTTP Status Code & Protocol Checker",
  "operatingSystem": "All",
  "applicationCategory": "UtilitiesApplication, NetworkApplication",
  "description": "Inspect server HTTP status response codes (200, 301, 302, 404, 500) and connection protocols (HTTP/2, HTTP/1.1)."
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What does an HTTP 500 Internal Server Error mean?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "An HTTP 500 error indicates that your web server encountered an unexpected condition that prevented it from fulfilling the request, typically caused by a PHP syntax error, memory limit exhaustion, or bad .htaccess directives."
      }
    },
    {
      "@type": "Question",
      "name": "Why is HTTP/2 faster than HTTP/1.1?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "HTTP/2 introduces multiplexing, allowing multiple files (images, CSS, JS) to be requested and transferred concurrently over a single TCP connection, eliminating head-of-line blocking."
      }
    }
  ]
}
</script>

<div class="tool-hero">
    <div class="tool-hero-content">
        <div class="tool-badge">
            <i class="fas fa-exchange-alt"></i> Web Server Response Auditor
        </div>
        <h1 class="tool-title">HTTP Status Code &amp; Protocol Checker</h1>
        <p class="tool-desc">Inspect your server's HTTP response status (200 OK, 301, 404, 500), determine protocol support (HTTP/2, HTTP/3), and troubleshoot connection errors.</p>

        <form method="get" action="http-status.php" class="tool-search-box">
            <input type="text" name="url" class="tool-search-input" placeholder="Enter URL (e.g. faridpurwebhost.com)..." value="{$searchedUrl}" required autocomplete="off" />
            <button type="submit" class="tool-search-btn">
                <i class="fas fa-search"></i> Check Status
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

    {if $statusData}
        <!-- Status Banner -->
        <div class="status-code-banner">
            <div>
                <span class="text-muted small font-weight-bold uppercase">CHECKED URL</span>
                <h4 class="font-weight-bold text-dark mb-1">{$statusData.url}</h4>
                <p class="text-muted small mb-0">{$statusData.info.desc}</p>
            </div>
            <div>
                <span class="code-box-badge {$statusData.info.class}">
                    {$statusData.info.title}
                </span>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="status-metrics-grid">
            <div class="metric-card">
                <div class="metric-val text-primary">{$statusData.version}</div>
                <div class="metric-lbl">Negotiated Protocol</div>
            </div>
            <div class="metric-card">
                <div class="metric-val text-info">{$statusData.duration} ms</div>
                <div class="metric-lbl">Round-Trip Latency</div>
            </div>
            <div class="metric-card">
                <div class="metric-val"><code>{$statusData.serverIp}</code></div>
                <div class="metric-lbl">Destination Server IP</div>
            </div>
        </div>
    {/if}

    <!-- Rich SEO Content -->
    <div class="tool-seo-box">
        <h2>Understanding HTTP Status Codes for Webmasters &amp; SEOs</h2>
        <p>HTTP status codes are standardized 3-digit responses issued by a server in response to a client's request. They tell browsers, search engine crawlers, and API clients whether a request was successful, redirected, or encountered an error.</p>

        <h3>Status Code Categories</h3>
        <p><strong>2xx Success:</strong> Indicates the request was received, understood, and accepted (e.g. <code>200 OK</code>).</p>
        <p><strong>3xx Redirection:</strong> Further action must be taken to complete the request (e.g. <code>301 Moved Permanently</code>, <code>302 Found</code>).</p>
        <p><strong>4xx Client Errors:</strong> The request contains bad syntax or cannot be fulfilled (e.g. <code>403 Forbidden</code>, <code>404 Not Found</code>).</p>
        <p><strong>5xx Server Errors:</strong> The server failed to fulfill an apparently valid request (e.g. <code>500 Internal Server Error</code>, <code>503 Service Unavailable</code>).</p>
    </div>
</div>
