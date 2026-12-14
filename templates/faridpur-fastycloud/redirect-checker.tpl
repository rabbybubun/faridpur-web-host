{* FARIDPUR FASTYCLOUD - URL REDIRECT CHECKER TOOL *}

{literal}
<style>
.tool-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #ea580c 100%);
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
    background: radial-gradient(circle at 20% 30%, rgba(234, 88, 12, 0.35), transparent 60%),
                radial-gradient(circle at 80% 80%, rgba(249, 115, 22, 0.2), transparent 50%);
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
    color: #fed7aa;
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
    background: linear-gradient(135deg, #ea580c, #c2410c);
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

/* Timeline Cards */
.chain-timeline-wrap {
    position: relative;
    padding-left: 30px;
    margin-bottom: 40px;
}
.chain-timeline-wrap::before {
    content: '';
    position: absolute;
    left: 11px;
    top: 15px;
    bottom: 20px;
    width: 2px;
    background: #cbd5e1;
}
.timeline-item {
    position: relative;
    margin-bottom: 24px;
}
.timeline-dot {
    position: absolute;
    left: -30px;
    top: 16px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #ffffff;
    border: 3px solid #ea580c;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 800;
    color: #ea580c;
}
.timeline-dot.final {
    border-color: #10b981;
    color: #10b981;
}
.timeline-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 20px 24px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.03);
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
  "name": "Faridpur Web Host URL Redirect Checker & Chain Tracer",
  "operatingSystem": "All",
  "applicationCategory": "SEOApplication, UtilitiesApplication",
  "description": "Trace full HTTP redirect chains (301, 302, 307, 308) and detect redirect loops for SEO optimization."
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is the difference between a 301 and 302 redirect?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A 301 redirect is permanent and passes 90-99% of link equity (PageRank) to the destination URL. A 302 redirect is temporary and instructs search engines to keep indexing the original URL."
      }
    },
    {
      "@type": "Question",
      "name": "Why do multiple redirect hops hurt SEO?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Each redirect hop introduces an additional round-trip network request, slowing down page loading and consuming search engine crawl budget."
      }
    }
  ]
}
</script>

<div class="tool-hero">
    <div class="tool-hero-content">
        <div class="tool-badge">
            <i class="fas fa-random"></i> HTTP Redirect Chain Tracer
        </div>
        <h1 class="tool-title">URL Redirect Checker</h1>
        <p class="tool-desc">Trace each step of an HTTP redirect chain (301, 302, 307, 308), detect redirect loops, and prevent SEO link equity loss.</p>

        <form method="get" action="redirect-checker.php" class="tool-search-box">
            <input type="text" name="url" class="tool-search-input" placeholder="Enter URL (e.g. faridpurwebhost.com or bit.ly/example)..." value="{$searchedUrl}" required autocomplete="off" />
            <button type="submit" class="tool-search-btn">
                <i class="fas fa-route"></i> Trace Redirects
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

    {if $chain}
        <!-- Chain Summary Banner -->
        <div class="d-flex align-items-center justify-content-between p-4 mb-4 bg-white" style="border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 4px 16px rgba(0,0,0,0.03);">
            <div>
                <span class="text-muted small font-weight-bold uppercase">FINAL DESTINATION</span>
                <h4 class="font-weight-bold text-dark mb-0">{$finalUrl}</h4>
            </div>
            <div>
                {if $loopDetected}
                    <span class="badge badge-danger p-2 font-weight-bold" style="font-size: 13.5px; border-radius: 20px;">
                        <i class="fas fa-exclamation-triangle mr-1"></i> Redirect Loop Detected!
                    </span>
                {elseif $totalHops == 1}
                    <span class="badge badge-success p-2 font-weight-bold" style="font-size: 13.5px; border-radius: 20px;">
                        <i class="fas fa-check-circle mr-1"></i> Direct URL (No Redirects)
                    </span>
                {else}
                    <span class="badge badge-primary p-2 font-weight-bold" style="font-size: 13.5px; border-radius: 20px;">
                        {$totalHops} Total Hop(s) Recorded
                    </span>
                {/if}
            </div>
        </div>

        <!-- Visual Timeline -->
        <div class="chain-timeline-wrap">
            {foreach from=$chain item=hop}
                <div class="timeline-item">
                    <div class="timeline-dot {if $hop.target == null}final{/if}">{$hop.hop}</div>
                    <div class="timeline-card">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge {if $hop.httpCode == 200}badge-success{elseif $hop.httpCode == 301}badge-primary{elseif $hop.httpCode == 302}badge-warning{else}badge-secondary{/if}" style="font-size: 12px; font-weight: 700; padding: 4px 10px;">
                                HTTP {$hop.httpCode}
                            </span>
                            <span class="small text-muted font-weight-bold">Step #{$hop.hop}</span>
                        </div>
                        <code style="display: block; font-size: 14px; word-break: break-all; color: #0f172a; margin-bottom: 6px;">{$hop.url}</code>
                        {if $hop.target}
                            <p class="small text-muted mb-0">
                                <i class="fas fa-arrow-down text-primary mr-1"></i> Redirects to: <strong>{$hop.target}</strong>
                            </p>
                        {else}
                            <p class="small text-success font-weight-bold mb-0">
                                <i class="fas fa-flag-checkered mr-1"></i> Final Destination URL Reached (200 OK)
                            </p>
                        {/if}
                    </div>
                </div>
            {/foreach}
        </div>
    {/if}

    <!-- Rich SEO Content -->
    <div class="tool-seo-box">
        <h2>Why Clean Redirect Paths Are Critical for Technical SEO</h2>
        <p>Redirect chains occur when a visitor or search engine bot requests a URL that points to a second URL, which subsequently points to a third. In addition to adding hundreds of milliseconds of latency to page loading times, long redirect chains waste Googlebot's crawl budget and dilute SEO link authority.</p>

        <h3>Best Practices for URL Redirects</h3>
        <p><strong>1. Use 301 Redirects for Permanent Changes:</strong> When migrating domains, updating permalink structures, or enforcing HTTPS/WWW canonicalization, always utilize 301 permanent redirects.</p>
        <p><strong>2. Eliminate Multi-Hop Chains:</strong> Update internal links and rewrite rules so that legacy URLs redirect directly to their final destination in a single step.</p>
    </div>
</div>
