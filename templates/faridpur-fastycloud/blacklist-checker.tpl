{* FARIDPUR FASTYCLOUD - IP & DOMAIN BLACKLIST CHECKER TOOL *}

{literal}
<style>
.tool-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #dc2626 100%);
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
    background: radial-gradient(circle at 20% 30%, rgba(220, 38, 38, 0.35), transparent 60%),
                radial-gradient(circle at 80% 80%, rgba(239, 68, 68, 0.2), transparent 50%);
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
    color: #fecaca;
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
    background: linear-gradient(135deg, #dc2626, #b91c1c);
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

/* RBL Table */
.rbl-table-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 30px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.03);
}
.rbl-table {
    width: 100%;
    border-collapse: collapse;
}
.rbl-table th {
    background: #f8fafc;
    padding: 14px 20px;
    font-size: 13px;
    font-weight: 700;
    color: #475569;
    border-bottom: 1px solid #e2e8f0;
}
.rbl-table td {
    padding: 16px 20px;
    font-size: 14px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}
.rbl-pill {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.rbl-pill.clean { background: #dcfce7; color: #15803d; }
.rbl-pill.listed { background: #fee2e2; color: #b91c1c; }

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
  "name": "Faridpur Web Host IP & Domain Blacklist Checker",
  "operatingSystem": "All",
  "applicationCategory": "SecurityApplication, UtilitiesApplication",
  "description": "Free anti-spam blacklist auditor testing server IP addresses and domains across Spamhaus, Barracuda, SpamCop, and SORBS databases."
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is an IP or DNSBL blacklist?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A DNSBL (DNS-based Blackhole List) or RBL is an anti-spam database that tracks IP addresses suspected of sending spam, hosting malware, or compromised with botnet infections."
      }
    },
    {
      "@type": "Question",
      "name": "How do I remove an IP address from a blacklist?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Identify which specific list has flagged your IP, resolve any underlying security issues or infected scripts on your server, and submit a delisting request directly through that provider's official removal portal."
      }
    }
  ]
}
</script>

<div class="tool-hero">
    <div class="tool-hero-content">
        <div class="tool-badge">
            <i class="fas fa-ban"></i> Anti-Spam Blacklist Auditor
        </div>
        <h1 class="tool-title">IP &amp; Domain Blacklist Checker</h1>
        <p class="tool-desc">Scan your server IP or website domain across major anti-spam DNSBL databases (Spamhaus, Barracuda, SpamCop) to verify your mail delivery reputation.</p>

        <form method="get" action="blacklist-checker.php" class="tool-search-box">
            <input type="text" name="host" class="tool-search-input" placeholder="Enter IP or domain (e.g. faridpurwebhost.com or 1.1.1.1)..." value="{$searchedHost}" required autocomplete="off" />
            <button type="submit" class="tool-search-btn">
                <i class="fas fa-shield-alt"></i> Scan Blacklists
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

    {if $scanResults}
        <!-- Overview Banner -->
        <div class="d-flex align-items-center justify-content-between p-4 mb-4 bg-white" style="border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 4px 16px rgba(0,0,0,0.03);">
            <div>
                <span class="text-muted small font-weight-bold uppercase">SCANNED TARGET &amp; IP</span>
                <h4 class="font-weight-bold text-dark mb-0">{$searchedHost} <code class="ml-2">({$resolvedIp})</code></h4>
            </div>
            <div>
                {if $totalListed == 0}
                    <span class="badge badge-success p-2" style="font-size: 14px; border-radius: 30px; padding: 8px 18px !important;">
                        <i class="fas fa-check-circle mr-1"></i> Clean &amp; Not Blacklisted (0/{$totalChecked})
                    </span>
                {else}
                    <span class="badge badge-danger p-2" style="font-size: 14px; border-radius: 30px; padding: 8px 18px !important;">
                        <i class="fas fa-exclamation-triangle mr-1"></i> Listed on {$totalListed} of {$totalChecked} Blacklists
                    </span>
                {/if}
            </div>
        </div>

        <!-- RBL Results Table -->
        <div class="rbl-table-card">
            <div class="table-responsive">
                <table class="rbl-table">
                    <thead>
                        <tr>
                            <th>BLACKLIST DATABASE</th>
                            <th>ZONE HOST</th>
                            <th>DATABASE TYPE</th>
                            <th style="text-align: right;">REPUTATION STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        {foreach from=$scanResults item=rbl}
                            <tr>
                                <td><strong class="text-dark">{$rbl.name}</strong></td>
                                <td><code>{$rbl.zone}</code></td>
                                <td><span class="small text-muted">{$rbl.desc}</span></td>
                                <td style="text-align: right;">
                                    {if $rbl.isListed}
                                        <span class="rbl-pill listed"><i class="fas fa-times-circle"></i> Listed</span>
                                    {else}
                                        <span class="rbl-pill clean"><i class="fas fa-check-circle"></i> Clean</span>
                                    {/if}
                                </td>
                            </tr>
                        {/foreach}
                    </tbody>
                </table>
            </div>
        </div>
    {/if}

    <!-- Rich SEO Content -->
    <div class="tool-seo-box">
        <h2>How Email Blacklists Affect Business Operations</h2>
        <p>Email is the primary channel for customer communication, invoices, and sales outreach. When a server IP address is listed on an anti-spam blacklist, receiving mail servers reject messages from that IP or route them directly to spam. Regular blacklist auditing helps webmasters maintain pristine sender reputations.</p>

        <h3>Faridpur Web Host Clean IP Commitment</h3>
        <p>Faridpur Web Host strictly enforces zero-tolerance spam policies and employs automated outbound filtering (MailChannels / SpamExperts) to guarantee our shared and cloud hosting IP pools remain 100% clean and trusted by global mail providers.</p>
    </div>
</div>
