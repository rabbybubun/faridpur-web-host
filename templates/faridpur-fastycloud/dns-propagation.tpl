{* FARIDPUR FASTYCLOUD - GLOBAL DNS PROPAGATION CHECKER TOOL *}

{literal}
<style>
.tool-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%);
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
    background: radial-gradient(circle at 20% 30%, rgba(37, 99, 235, 0.35), transparent 60%),
                radial-gradient(circle at 80% 80%, rgba(59, 130, 246, 0.2), transparent 50%);
    pointer-events: none;
}
.tool-hero-content {
    position: relative;
    z-index: 2;
    max-width: 780px;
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
    max-width: 680px;
    margin: 0 auto;
    gap: 8px;
}
.tool-search-input {
    border: none;
    outline: none;
    flex: 1;
    font-size: 15px;
    color: #0f172a;
    padding: 8px 6px;
    background: transparent;
}
.tool-type-select {
    border: 1px solid #cbd5e1;
    border-radius: 30px;
    padding: 8px 14px;
    font-size: 13.5px;
    font-weight: 700;
    color: #1e293b;
    outline: none;
    background: #f8fafc;
    cursor: pointer;
}
.tool-search-btn {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #ffffff;
    border: none;
    border-radius: 50px;
    padding: 12px 26px;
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

/* Progress & Stats */
.prop-stats-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 24px 28px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
}
.prop-progress-bar-wrap {
    flex: 1;
    min-width: 240px;
}
.prop-progress {
    height: 12px;
    border-radius: 20px;
    background: #f1f5f9;
    overflow: hidden;
}
.prop-progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #3b82f6, #10b981);
    transition: width 0.5s ease;
}

/* Node Table */
.prop-table-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 40px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.03);
}
.prop-table {
    width: 100%;
    border-collapse: collapse;
}
.prop-table th {
    background: #f8fafc;
    padding: 14px 20px;
    font-size: 13px;
    font-weight: 700;
    color: #475569;
    border-bottom: 1px solid #e2e8f0;
}
.prop-table td {
    padding: 16px 20px;
    font-size: 14px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}
.node-status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.node-status-badge.ok { background: #dcfce7; color: #15803d; }
.node-status-badge.fail { background: #fee2e2; color: #b91c1c; }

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
  "name": "Faridpur Web Host Global DNS Propagation Checker",
  "operatingSystem": "All",
  "applicationCategory": "UtilitiesApplication",
  "description": "Free instant DNS propagation checker testing A, AAAA, MX, NS, CNAME, and TXT records across 10 worldwide public DNS servers."
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How long does DNS propagation take?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "DNS propagation typically takes anywhere from 15 minutes to 48 hours depending on your Time to Live (TTL) configuration and your Internet Service Provider's local DNS caching policy."
      }
    },
    {
      "@type": "Question",
      "name": "Why do some DNS locations show my old IP address?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "DNS resolvers cache records according to the TTL value set on your previous DNS host. Until that TTL expires in each specific ISP cache, that resolver will continue serving the old record."
      }
    },
    {
      "@type": "Question",
      "name": "How can I speed up DNS propagation?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Before migrating servers or nameservers, lower your DNS TTL to 300 seconds (5 minutes) at least 24 hours in advance. This ensures faster updates worldwide once changes are committed."
      }
    }
  ]
}
</script>

<div class="tool-hero">
    <div class="tool-hero-content">
        <div class="tool-badge">
            <i class="fas fa-network-wired"></i> Global DNS Propagation Checker
        </div>
        <h1 class="tool-title">DNS Propagation Checker</h1>
        <p class="tool-desc">Verify whether your newly updated DNS records (A, MX, NS, CNAME, TXT) have replicated across global DNS resolvers worldwide in real time.</p>

        <form method="get" action="dns-propagation.php" class="tool-search-box">
            <input type="text" name="domain" class="tool-search-input" placeholder="Enter domain name (e.g. faridpurwebhost.com)..." value="{$searchedDomain}" required autocomplete="off" />
            <select name="type" class="tool-type-select">
                <option value="A" {if $recordType == 'A'}selected{/if}>A (IPv4)</option>
                <option value="AAAA" {if $recordType == 'AAAA'}selected{/if}>AAAA (IPv6)</option>
                <option value="MX" {if $recordType == 'MX'}selected{/if}>MX (Mail)</option>
                <option value="NS" {if $recordType == 'NS'}selected{/if}>NS (Nameserver)</option>
                <option value="CNAME" {if $recordType == 'CNAME'}selected{/if}>CNAME</option>
                <option value="TXT" {if $recordType == 'TXT'}selected{/if}>TXT (SPF/DKIM)</option>
            </select>
            <button type="submit" class="tool-search-btn">
                <i class="fas fa-globe"></i> Check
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

    {if $nodeResults}
        <!-- Propagation Stats & Progress Bar -->
        <div class="prop-stats-card">
            <div>
                <span class="text-muted small font-weight-bold uppercase">CHECKED DOMAIN &amp; RECORD</span>
                <h4 class="font-weight-bold text-dark mb-0">{$searchedDomain} <span class="badge badge-primary">{$recordType}</span></h4>
            </div>
            <div class="prop-progress-bar-wrap">
                <div class="d-flex justify-content-between mb-1">
                    <span class="small font-weight-bold text-dark">Global Resolution Rate</span>
                    <span class="small font-weight-bold text-primary">{$stats.percentage}% ({$stats.ok}/{$stats.total} Nodes)</span>
                </div>
                <div class="prop-progress">
                    <div class="prop-progress-fill" style="width: {$stats.percentage}%;"></div>
                </div>
            </div>
        </div>

        <!-- Global Resolver Table -->
        <div class="prop-table-card">
            <div class="table-responsive">
                <table class="prop-table">
                    <thead>
                        <tr>
                            <th>RESOLVER LOCATION</th>
                            <th>PROVIDER</th>
                            <th>STATUS</th>
                            <th>RESOLVED RECORD(S)</th>
                            <th style="text-align: right;">LATENCY</th>
                        </tr>
                    </thead>
                    <tbody>
                        {foreach from=$nodeResults item=node}
                            <tr>
                                <td>
                                    <span style="font-size: 18px; margin-right: 6px;">{$node.flag}</span>
                                    <strong>{$node.location}</strong>
                                </td>
                                <td><span class="text-muted font-weight-semibold">{$node.name}</span></td>
                                <td>
                                    {if $node.status == 'OK'}
                                        <span class="node-status-badge ok"><i class="fas fa-check-circle"></i> Resolved</span>
                                    {else}
                                        <span class="node-status-badge fail"><i class="fas fa-clock"></i> {$node.status}</span>
                                    {/if}
                                </td>
                                <td>
                                    {if $node.records}
                                        {foreach from=$node.records item=rec}
                                            <code style="display: inline-block; background: #f1f5f9; padding: 2px 8px; border-radius: 4px; font-size: 12.5px; margin: 2px 0;">{$rec}</code><br>
                                        {/foreach}
                                    {else}
                                        <span class="text-muted small">No record returned</span>
                                    {/if}
                                </td>
                                <td style="text-align: right;">
                                    <span class="badge badge-light font-weight-bold">{$node.latency} ms</span>
                                </td>
                            </tr>
                        {/foreach}
                    </tbody>
                </table>
            </div>
        </div>
    {/if}

    <!-- Rich SEO Content & Technical Guide -->
    <div class="tool-seo-box">
        <h2>Understanding Global DNS Propagation &amp; Caching Mechanisms</h2>
        <p>When you update your website's nameservers, add a new A record, or configure mail exchange (MX) servers, the changes do not immediately appear to every user across the globe. This phenomenon is known as <strong>DNS Propagation</strong>. Authoritative DNS changes take time to distribute across internet service provider (ISP) recursive resolvers due to DNS caching policies configured via the Time to Live (TTL) parameter.</p>

        <h3>What Causes DNS Propagation Delays?</h3>
        <p><strong>1. Time to Live (TTL):</strong> Every DNS record has an assigned TTL duration in seconds (e.g. 3600 = 1 hour, 86400 = 24 hours). Resolvers store the query response in their memory until this timer elapses before querying your authoritative nameserver again.</p>
        <p><strong>2. ISP Recursive Caching:</strong> Some mobile telecom operators and regional ISPs in Bangladesh and internationally ignore short TTL values to save bandwidth, caching records longer than requested.</p>
        <p><strong>3. Anycast Nameservers:</strong> Faridpur Web Host utilizes enterprise Anycast cloud DNS, routing queries to the geographically closest server node to guarantee lowest query latency and near-instant record propagation worldwide.</p>
    </div>
</div>
