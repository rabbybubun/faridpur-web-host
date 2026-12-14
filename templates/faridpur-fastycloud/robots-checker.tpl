{* FARIDPUR FASTYCLOUD - ROBOTS.TXT VALIDATOR TOOL *}

{literal}
<style>
.tool-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #6d28d9 100%);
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
    background: radial-gradient(circle at 20% 30%, rgba(109, 40, 217, 0.35), transparent 60%),
                radial-gradient(circle at 80% 80%, rgba(124, 58, 237, 0.2), transparent 50%);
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
    color: #ddd6fe;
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
    background: linear-gradient(135deg, #6d28d9, #5b21b6);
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

/* Overview Card */
.robots-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 24px 28px;
    margin-bottom: 30px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.03);
}
.code-viewer-box {
    background: #0f172a;
    border-radius: 12px;
    padding: 20px;
    color: #93c5fd;
    font-family: monospace;
    font-size: 13.5px;
    max-height: 400px;
    overflow-y: auto;
}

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
  "name": "Faridpur Web Host Robots.txt Validator & Checker",
  "operatingSystem": "All",
  "applicationCategory": "SEOApplication, UtilitiesApplication",
  "description": "Inspect and validate robots.txt file syntax, crawler directives, Disallow rules, and sitemap directives."
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is the primary function of a robots.txt file?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A robots.txt file instructs web search engine robots (like Googlebot and Bingbot) which pages or sections of your website they are permitted or disallowed from crawling."
      }
    },
    {
      "@type": "Question",
      "name": "Why is 'Disallow: /' dangerous for SEO?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "'Disallow: /' commands all search engine crawlers to avoid crawling your entire website, causing your pages to disappear from search engine results."
      }
    }
  ]
}
</script>

<div class="tool-hero">
    <div class="tool-hero-content">
        <div class="tool-badge">
            <i class="fas fa-robot"></i> Webmaster Crawler Rules Auditor
        </div>
        <h1 class="tool-title">Robots.txt Validator</h1>
        <p class="tool-desc">Inspect your domain's robots.txt directives, verify crawl permissions for Googlebot &amp; Bingbot, and ensure your XML sitemap is properly declared.</p>

        <form method="get" action="robots-checker.php" class="tool-search-box">
            <input type="text" name="domain" class="tool-search-input" placeholder="Enter domain (e.g. faridpurwebhost.com)..." value="{$searchedDomain}" required autocomplete="off" />
            <button type="submit" class="tool-search-btn">
                <i class="fas fa-search"></i> Validate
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

    {if $robotsData}
        <!-- Status Card -->
        <div class="robots-card">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <div>
                    <h4 class="font-weight-bold text-dark mb-1">
                        <i class="fas fa-file-alt text-primary mr-1"></i> {$robotsData.url}
                    </h4>
                    <span class="small text-muted">HTTP Response: <strong>{$robotsData.httpCode}</strong></span>
                </div>
                <div>
                    {if $robotsData.blocksAll}
                        <span class="badge badge-danger p-2 font-weight-bold" style="font-size: 13px; border-radius: 20px;">
                            <i class="fas fa-ban mr-1"></i> Critical: Entire Site Disallowed (Disallow: /)
                        </span>
                    {elseif $robotsData.exists}
                        <span class="badge badge-success p-2 font-weight-bold" style="font-size: 13px; border-radius: 20px;">
                            <i class="fas fa-check-circle mr-1"></i> Valid Robots.txt Found
                        </span>
                    {else}
                        <span class="badge badge-warning p-2 font-weight-bold" style="font-size: 13px; border-radius: 20px;">
                            <i class="fas fa-exclamation-circle mr-1"></i> No Robots.txt (404)
                        </span>
                    {/if}
                </div>
            </div>

            <!-- Directives Count Badges -->
            {if $robotsData.exists}
                <div class="d-flex gap-2 mb-3">
                    <span class="badge badge-light p-2 font-weight-bold">{count($robotsData.disallows)} Disallow Rule(s)</span>
                    <span class="badge badge-light p-2 font-weight-bold">{count($robotsData.allows)} Allow Rule(s)</span>
                    <span class="badge badge-info p-2 font-weight-bold">{count($robotsData.sitemaps)} Sitemap(s) Linked</span>
                </div>

                {if !empty($robotsData.sitemaps)}
                    <div class="alert alert-info p-2 small mb-3">
                        <i class="fas fa-sitemap mr-1"></i> <strong>Sitemap Directives:</strong><br>
                        {foreach from=$robotsData.sitemaps item=sm}
                            <code>{$sm}</code><br>
                        {/foreach}
                    </div>
                {/if}

                <h5 class="font-weight-bold text-dark mb-2">Raw robots.txt Content:</h5>
                <pre class="code-viewer-box"><code>{$robotsData.content|escape}</code></pre>
            {/if}
        </div>
    {/if}

    <!-- Rich SEO Content -->
    <div class="tool-seo-box">
        <h2>Why an Accurate Robots.txt File Is Essential for Search Rankings</h2>
        <p>A properly structured <code>robots.txt</code> file ensures search engines crawl and index your high-priority public pages without squandering valuable crawl bandwidth on admin areas, shopping cart checkout pages, or private scripts.</p>

        <h3>Robots.txt Best Practices</h3>
        <p><strong>1. Always Declare XML Sitemaps:</strong> Include a <code>Sitemap: https://yourdomain.com/sitemap.xml</code> line to help search bots immediately discover new blog posts and products.</p>
        <p><strong>2. Avoid Blocking CSS &amp; JavaScript:</strong> Googlebot requires access to your CSS stylesheets and JavaScript assets to render pages accurately for mobile indexing.</p>
    </div>
</div>
