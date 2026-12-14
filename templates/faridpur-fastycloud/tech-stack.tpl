{* FARIDPUR FASTYCLOUD - WEBSITE TECHNOLOGY STACK DETECTOR TOOL *}

{literal}
<style>
.tool-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #7c3aed 100%);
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
    background: radial-gradient(circle at 20% 30%, rgba(124, 58, 237, 0.35), transparent 60%),
                radial-gradient(circle at 80% 80%, rgba(139, 92, 246, 0.2), transparent 50%);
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
    background: linear-gradient(135deg, #7c3aed, #6d28d9);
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

/* Stack Cards Grid */
.stack-sections-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 24px;
    margin-bottom: 40px;
}
.stack-cat-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03);
}
.stack-cat-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
    padding-bottom: 12px;
    border-bottom: 1px solid #f1f5f9;
}
.stack-cat-header i { font-size: 18px; color: #7c3aed; }
.stack-cat-header h4 { font-size: 16px; font-weight: 800; color: #0f172a; margin: 0; }
.stack-pills-wrap {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}
.stack-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    padding: 8px 14px;
    border-radius: 30px;
    font-size: 13.5px;
    font-weight: 700;
    color: #1e293b;
    box-shadow: 0 1px 3px rgba(0,0,0,0.02);
}
.stack-pill i { font-size: 16px; }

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
  "name": "Faridpur Web Host Website Technology Stack Detector",
  "operatingSystem": "All",
  "applicationCategory": "UtilitiesApplication, DeveloperApplication",
  "description": "Inspect and uncover what technology powers any website: Content Management Systems (CMS), Web Servers, Programming Languages, CDNs, and Analytics."
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How does the Technology Detector detect website scripts?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "The tool analyzes HTTP response headers (e.g. Server, X-Powered-By, CF-Ray), HTML metadata, script sources, and DOM signatures to identify the underlying CMS, server, and libraries."
      }
    },
    {
      "@type": "Question",
      "name": "Why is LiteSpeed Web Server better than Apache for WordPress?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "LiteSpeed Web Server natively supports event-driven architecture and server-level LSCache, serving dynamic WordPress pages up to 10x faster than traditional Apache servers."
      }
    }
  ]
}
</script>

<div class="tool-hero">
    <div class="tool-hero-content">
        <div class="tool-badge">
            <i class="fas fa-cubes"></i> Website Technology Profiler
        </div>
        <h1 class="tool-title">Website Technology Stack Detector</h1>
        <p class="tool-desc">Uncover the technologies powering any website: Content Management System (WordPress, Shopify), Web Server (LiteSpeed, Nginx), CDN, and Analytics.</p>

        <form method="get" action="tech-stack.php" class="tool-search-box">
            <input type="text" name="url" class="tool-search-input" placeholder="Enter website address (e.g. faridpurwebhost.com or wordpress.org)..." value="{$searchedUrl}" required autocomplete="off" />
            <button type="submit" class="tool-search-btn">
                <i class="fas fa-search"></i> Detect Stack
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

    {if $detectedStack}
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h4 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0;">
                <i class="fas fa-layer-group text-primary mr-1"></i> Technology Fingerprints Detected for {$searchedUrl}
            </h4>
        </div>

        <div class="stack-sections-grid">
            <!-- CMS -->
            <div class="stack-cat-card">
                <div class="stack-cat-header">
                    <i class="fas fa-desktop"></i>
                    <h4>Content Management (CMS)</h4>
                </div>
                <div class="stack-pills-wrap">
                    {if !empty($detectedStack.cms)}
                        {foreach from=$detectedStack.cms item=item}
                            <div class="stack-pill">
                                <i class="{$item.icon}" style="color: {$item.color};"></i>
                                <span>{$item.name}</span>
                            </div>
                        {/foreach}
                    {else}
                        <span class="text-muted small">No standard CMS detected</span>
                    {/if}
                </div>
            </div>

            <!-- Web Server -->
            <div class="stack-cat-card">
                <div class="stack-cat-header">
                    <i class="fas fa-server"></i>
                    <h4>Web Server &amp; Gateway</h4>
                </div>
                <div class="stack-pills-wrap">
                    {if !empty($detectedStack.server)}
                        {foreach from=$detectedStack.server item=item}
                            <div class="stack-pill">
                                <i class="{$item.icon}" style="color: {$item.color};"></i>
                                <span>{$item.name}</span>
                            </div>
                        {/foreach}
                    {else}
                        <span class="text-muted small">Server header hidden / protected</span>
                    {/if}
                </div>
            </div>

            <!-- Programming Language -->
            <div class="stack-cat-card">
                <div class="stack-cat-header">
                    <i class="fas fa-code"></i>
                    <h4>Programming Language</h4>
                </div>
                <div class="stack-pills-wrap">
                    {if !empty($detectedStack.language)}
                        {foreach from=$detectedStack.language item=item}
                            <div class="stack-pill">
                                <i class="{$item.icon}" style="color: {$item.color};"></i>
                                <span>{$item.name}</span>
                            </div>
                        {/foreach}
                    {else}
                        <span class="text-muted small">Language headers secured</span>
                    {/if}
                </div>
            </div>

            <!-- CDN & Security -->
            <div class="stack-cat-card">
                <div class="stack-cat-header">
                    <i class="fas fa-shield-alt"></i>
                    <h4>CDN &amp; Cloud Proxy</h4>
                </div>
                <div class="stack-pills-wrap">
                    {if !empty($detectedStack.cdn)}
                        {foreach from=$detectedStack.cdn item=item}
                            <div class="stack-pill">
                                <i class="{$item.icon}" style="color: {$item.color};"></i>
                                <span>{$item.name}</span>
                            </div>
                        {/foreach}
                    {else}
                        <span class="text-muted small">Direct origin / No major CDN detected</span>
                    {/if}
                </div>
            </div>

            <!-- JavaScript & UI Frameworks -->
            <div class="stack-cat-card">
                <div class="stack-cat-header">
                    <i class="fab fa-js-square"></i>
                    <h4>Frontend Libraries &amp; CSS</h4>
                </div>
                <div class="stack-pills-wrap">
                    {if !empty($detectedStack.javascript)}
                        {foreach from=$detectedStack.javascript item=item}
                            <div class="stack-pill">
                                <i class="{$item.icon}" style="color: {$item.color};"></i>
                                <span>{$item.name}</span>
                            </div>
                        {/foreach}
                    {else}
                        <span class="text-muted small">Vanilla HTML/CSS</span>
                    {/if}
                </div>
            </div>

            <!-- Analytics & Tracking -->
            <div class="stack-cat-card">
                <div class="stack-cat-header">
                    <i class="fas fa-chart-line"></i>
                    <h4>Analytics &amp; Tag Managers</h4>
                </div>
                <div class="stack-pills-wrap">
                    {if !empty($detectedStack.analytics)}
                        {foreach from=$detectedStack.analytics item=item}
                            <div class="stack-pill">
                                <i class="{$item.icon}" style="color: {$item.color};"></i>
                                <span>{$item.name}</span>
                            </div>
                        {/foreach}
                    {else}
                        <span class="text-muted small">No public analytics tags found</span>
                    {/if}
                </div>
            </div>
        </div>
    {/if}

    <!-- Rich SEO Content -->
    <div class="tool-seo-box">
        <h2>Understanding Modern Web Technology Architecture</h2>
        <p>A website's technology stack directly dictates its security posture, page speed, scalability, and developer flexibility. By analyzing HTTP response headers, DOM footprints, and JavaScript assets, our <strong>Website Technology Detector</strong> reveals the building blocks powering any online brand.</p>

        <h3>Why High-Performance Web Hosting Matters</h3>
        <p>Running a feature-rich CMS like WordPress or Laravel requires optimized server environments. At Faridpur Web Host, all our cloud hosting environments run on high-speed NVMe drives powered by <strong>LiteSpeed Enterprise Web Server</strong> and PHP 8.x with OPcache, delivering unparalleled performance for modern web applications.</p>
    </div>
</div>
