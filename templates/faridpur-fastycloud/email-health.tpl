{* FARIDPUR FASTYCLOUD - ALL-IN-ONE EMAIL HEALTH CHECKER TOOL *}

{literal}
<style>
.tool-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0891b2 100%);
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
    background: radial-gradient(circle at 20% 30%, rgba(8, 145, 178, 0.35), transparent 60%),
                radial-gradient(circle at 80% 80%, rgba(6, 182, 212, 0.2), transparent 50%);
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
    color: #a5f3fc;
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
    background: linear-gradient(135deg, #0891b2, #0e7490);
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

/* Score Header Card */
.health-score-banner {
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
.score-circle {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    font-weight: 800;
    color: #ffffff;
    box-shadow: 0 6px 16px rgba(0,0,0,0.15);
}

/* Checks Grid */
.health-checks-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}
.health-check-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 22px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.03);
    position: relative;
    border-left: 5px solid #cbd5e1;
}
.health-check-card.pass { border-left-color: #10b981; }
.health-check-card.warn { border-left-color: #f59e0b; }
.health-check-card.fail { border-left-color: #ef4444; }

.check-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
}
.check-title { font-size: 16px; font-weight: 800; color: #0f172a; margin: 0; }
.check-badge {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11.5px;
    font-weight: 700;
}
.check-badge.pass { background: #dcfce7; color: #15803d; }
.check-badge.warn { background: #fef3c7; color: #b45309; }
.check-badge.fail { background: #fee2e2; color: #b91c1c; }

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
  "name": "Faridpur Web Host All-in-One Email Health & Deliverability Checker",
  "operatingSystem": "All",
  "applicationCategory": "UtilitiesApplication, CommunicationApplication",
  "description": "Unified email diagnostic scanning MX servers, SPF, DKIM, DMARC records, Reverse DNS PTR, and spam blacklists."
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Why are my business emails landing in the spam folder?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Emails typically land in spam if your domain lacks SPF or DMARC authentication, if your server IP is listed on a spam blacklist, or if the sending server lacks a valid reverse DNS (PTR) record."
      }
    },
    {
      "@type": "Question",
      "name": "What is the recommended DMARC policy for business domains?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Start with p=none for monitoring, then transition to p=quarantine, and finally p=reject once all legitimate sending sources (cPanel, Google Workspace, CRM) are verified in SPF and DKIM."
      }
    }
  ]
}
</script>

<div class="tool-hero">
    <div class="tool-hero-content">
        <div class="tool-badge">
            <i class="fas fa-envelope-check"></i> Unified Email Deliverability Suite
        </div>
        <h1 class="tool-title">All-in-One Email Health Checker</h1>
        <p class="tool-desc">Check your domain's complete email deliverability health in one click: MX records, SPF, DKIM, DMARC, Reverse DNS PTR, and anti-spam blacklists.</p>

        <form method="get" action="email-health.php" class="tool-search-box">
            <input type="text" name="domain" class="tool-search-input" placeholder="Enter domain name (e.g. faridpurwebhost.com or yourbrand.com)..." value="{$searchedDomain}" required autocomplete="off" />
            <button type="submit" class="tool-search-btn">
                <i class="fas fa-stethoscope"></i> Test Health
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

    {if $audit}
        <!-- Overall Score Banner -->
        <div class="health-score-banner">
            <div>
                <span class="text-muted small font-weight-bold uppercase">AUDIT TARGET DOMAIN</span>
                <h3 class="font-weight-bold text-dark mb-1">{$audit.domain}</h3>
                <p class="text-muted small mb-0">Unified email authentication &amp; spam reputation inspection</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="score-circle" style="background: {if $audit.score >= 85}#10b981{elseif $audit.score >= 60}#f59e0b{else}#ef4444{/if};">
                    {$audit.score}%
                </div>
                <div>
                    <h5 class="font-weight-bold text-dark mb-0">
                        {if $audit.score >= 85}Excellent Deliverability{elseif $audit.score >= 60}Moderate (Action Recommended){else}Poor Deliverability (Critical Fixes Needed){/if}
                    </h5>
                    <small class="text-muted">{count($audit.checks)} Critical Email Authentication Tests Run</small>
                </div>
            </div>
        </div>

        <!-- Diagnostic Cards -->
        <div class="health-checks-grid">
            {foreach from=$audit.checks item=item}
                <div class="health-check-card {$item.status}">
                    <div class="check-header">
                        <h4 class="check-title">{$item.title}</h4>
                        <span class="check-badge {$item.status}">
                            {if $item.status == 'pass'}PASS{elseif $item.status == 'warn'}WARNING{else}FAIL{/if}
                        </span>
                    </div>
                    <p class="small text-muted mb-2">{$item.desc}</p>
                    <code style="display: block; background: #f1f5f9; padding: 6px 10px; border-radius: 6px; font-size: 12px; word-break: break-all;">{$item.val}</code>
                </div>
            {/foreach}
        </div>
    {/if}

    <!-- Rich SEO Content -->
    <div class="tool-seo-box">
        <h2>How Email Authentication Protects Your Business Reputation</h2>
        <p>In the modern email landscape, delivering transactional invoices, order confirmations, and marketing campaigns directly to customer inboxes requires strict adherence to cryptographic sender authentication protocols. Without proper setup, legitimate emails are either silently dropped by recipient servers or routed into spam.</p>

        <h3>The 4 Pillars of 100% Inbox Deliverability</h3>
        <p><strong>1. Mail Exchanger (MX):</strong> Guarantees inbound emails reach designated, highly available mail servers.</p>
        <p><strong>2. Sender Policy Framework (SPF):</strong> Proves your sending mail server is authorized to represent your domain.</p>
        <p><strong>3. DomainKeys Identified Mail (DKIM):</strong> Signs messages with a private cryptographic key, proving content was not tampered with during transit.</p>
        <p><strong>4. DMARC Alignment:</strong> Protects your brand from spoofing and phishing while instructing major email providers (Gmail, Outlook) how to handle unauthenticated messages.</p>
    </div>
</div>
