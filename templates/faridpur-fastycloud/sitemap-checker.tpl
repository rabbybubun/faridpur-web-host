{* FARIDPUR FASTYCLOUD - XML SITEMAP VALIDATOR TOOL *}

{literal}
<style>
.tool-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #9333ea 100%);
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
    background: radial-gradient(circle at 20% 30%, rgba(147, 51, 234, 0.35), transparent 60%),
                radial-gradient(circle at 80% 80%, rgba(168, 85, 247, 0.2), transparent 50%);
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
    color: #f3e8ff;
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
    background: linear-gradient(135deg, #9333ea, #7e22ce);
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
.sitemap-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 24px 28px;
    margin-bottom: 30px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.03);
}

/* URLs Table */
.urls-table-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 40px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.03);
}
.urls-table {
    width: 100%;
    border-collapse: collapse;
}
.urls-table th {
    background: #f8fafc;
    padding: 14px 20px;
    font-size: 13px;
    font-weight: 700;
    color: #475569;
    border-bottom: 1px solid #e2e8f0;
}
.urls-table td {
    padding: 14px 20px;
    font-size: 13.5px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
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
  "name": "Faridpur Web Host XML Sitemap Validator & URL Counter",
  "operatingSystem": "All",
  "applicationCategory": "SEOApplication, UtilitiesApplication",
  "description": "Validate XML sitemap syntax, count total indexed URLs, and test sitemap index structures."
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Why do search engines require an XML sitemap?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "An XML sitemap provides a roadmap of your website, informing search engines like Google and Bing about all published URLs, modification timestamps, and page priorities to ensure complete indexing."
      }
    },
    {
      "@type": "Question",
      "name": "What is the maximum URL limit for an XML sitemap?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A single XML sitemap file can contain up to 50,000 URLs and must not exceed 50 MB uncompressed. Websites with more URLs must use a sitemap index file linking to child sitemaps."
      }
    }
  ]
}
</script>

<div class="tool-hero">
    <div class="tool-hero-content">
        <div class="tool-badge">
            <i class="fas fa-project-diagram"></i> Free XML Sitemap Validator
        </div>
        <h1 class="tool-title">XML Sitemap Checker</h1>
        <p class="tool-desc">Inspect your website's XML sitemap or sitemap index hierarchy, count total indexed pages, and verify XML syntax compliance.</p>

        <form method="get" action="sitemap-checker.php" class="tool-search-box">
            <input type="text" name="url" class="tool-search-input" placeholder="Enter website or sitemap URL (e.g. faridpurwebhost.com)..." value="{$searchedUrl}" required autocomplete="off" />
            <button type="submit" class="tool-search-btn">
                <i class="fas fa-check-double"></i> Validate Sitemap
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

    {if $sitemapData}
        <!-- Overview Stats Card -->
        <div class="sitemap-card">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <div>
                    <h4 class="font-weight-bold text-dark mb-1">
                        <i class="fas fa-sitemap text-primary mr-1"></i> {$sitemapData.url}
                    </h4>
                    <span class="small text-muted">Type: <strong>{$sitemapData.type}</strong> ({$sitemapData.fileSizeKb} KB)</span>
                </div>
                <div>
                    <span class="badge badge-success p-2 font-weight-bold" style="font-size: 14px; border-radius: 20px; padding: 6px 16px !important;">
                        <i class="fas fa-check mr-1"></i> {$sitemapData.totalItems} Total Entry(ies) Found
                    </span>
                </div>
            </div>
        </div>

        <!-- Sample URLs Table -->
        {if !empty($sitemapData.sampleUrls)}
            <div class="urls-table-card">
                <div style="padding: 16px 20px; background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                    <h5 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0;">
                        Sample Entries Preview ({count($sitemapData.sampleUrls)} Shown)
                    </h5>
                </div>
                <div class="table-responsive">
                    <table class="urls-table">
                        <thead>
                            <tr>
                                <th>URL LOCATION (&lt;loc&gt;)</th>
                                <th>LAST MODIFIED</th>
                                {if !$sitemapData.isIndex}<th>PRIORITY</th>{/if}
                            </tr>
                        </thead>
                        <tbody>
                            {foreach from=$sitemapData.sampleUrls item=item}
                                <tr>
                                    <td><code style="color: #0f172a;">{$item.loc}</code></td>
                                    <td><span class="small text-muted">{$item.lastmod}</span></td>
                                    {if !$sitemapData.isIndex}
                                        <td><span class="badge badge-light">{$item.priority}</span></td>
                                    {/if}
                                </tr>
                            {/foreach}
                        </tbody>
                    </table>
                </div>
            </div>
        {/if}
    {/if}

    <!-- Rich SEO Content -->
    <div class="tool-seo-box">
        <h2>How XML Sitemaps Supercharge Search Engine Indexing</h2>
        <p>Search engine web crawlers (like Googlebot) navigate websites primarily by following links. However, for dynamic eCommerce catalogs, brand-new websites, or deep sub-pages, an XML sitemap is the most reliable mechanism to guarantee search engines index every piece of content promptly.</p>

        <h3>Best Practices for XML Sitemaps</h3>
        <p><strong>1. Keep Modification Dates Fresh:</strong> The <code>&lt;lastmod&gt;</code> timestamp tells crawlers when an article or product has updated, prompting faster re-crawling.</p>
        <p><strong>2. Submit to Google Search Console:</strong> Once validated with our tool, submit your sitemap URL directly to Google Search Console and Bing Webmaster Tools for priority indexing.</p>
    </div>
</div>
