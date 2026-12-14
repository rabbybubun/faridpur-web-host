{* FARIDPUR FASTYCLOUD - SSL CERTIFICATE EXPIRY TRACKER TOOL *}

{literal}
<style>
.tool-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #059669 100%);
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
    background: radial-gradient(circle at 20% 30%, rgba(5, 150, 105, 0.35), transparent 60%),
                radial-gradient(circle at 80% 80%, rgba(16, 185, 129, 0.2), transparent 50%);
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
    color: #a7f3d0;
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
    background: linear-gradient(135deg, #059669, #047857);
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

/* Expiry Countdown Card */
.expiry-hero-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    padding: 30px;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 24px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
}
.expiry-circle {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    color: #ffffff;
    box-shadow: 0 6px 18px rgba(0,0,0,0.12);
}
.expiry-circle .num { font-size: 26px; line-height: 1; }
.expiry-circle .lbl { font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; }

/* Specs Grid */
.ssl-details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}
.ssl-detail-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.03);
}
.ssl-spec-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    font-size: 14px;
    border-bottom: 1px dashed #f1f5f9;
}
.ssl-spec-row:last-child { border-bottom: none; }
.ssl-spec-label { color: #64748b; font-weight: 600; }
.ssl-spec-val { color: #0f172a; font-weight: 700; text-align: right; }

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
  "name": "Faridpur Web Host SSL Certificate Expiry Tracker",
  "operatingSystem": "All",
  "applicationCategory": "SecurityApplication, UtilitiesApplication",
  "description": "Track SSL expiration countdown, certificate authority issuer, and validity dates to prevent website security warnings."
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What happens when an SSL certificate expires?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "When an SSL certificate expires, web browsers display severe security warnings (such as 'Your connection is not private'), blocking visitors from accessing your website and harming your Google search rankings."
      }
    },
    {
      "@type": "Question",
      "name": "Does Faridpur Web Host include free auto-renewing SSL?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes! All cPanel web hosting plans at Faridpur Web Host come with free automated Let's Encrypt / Sectigo SSL certificates that renew automatically every 90 days."
      }
    }
  ]
}
</script>

<div class="tool-hero">
    <div class="tool-hero-content">
        <div class="tool-badge">
            <i class="fas fa-calendar-check"></i> SSL Expiry &amp; Renewal Alert
        </div>
        <h1 class="tool-title">SSL Expiry Tracker</h1>
        <p class="tool-desc">Calculate exact days remaining until your SSL certificate expires, check the certificate authority, and avoid browser security warnings.</p>

        <form method="get" action="ssl-expiry.php" class="tool-search-box">
            <input type="text" name="domain" class="tool-search-input" placeholder="Enter your domain (e.g. faridpurwebhost.com)..." value="{$searchedDomain}" required autocomplete="off" />
            <button type="submit" class="tool-search-btn">
                <i class="fas fa-stopwatch"></i> Check Expiry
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

    {if $sslInfo}
        <!-- Countdown Banner -->
        <div class="expiry-hero-card">
            <div>
                <span class="text-muted small font-weight-bold uppercase">CERTIFICATE COMMON NAME</span>
                <h3 class="font-weight-bold text-dark mb-1">{$sslInfo.commonName}</h3>
                <p class="text-muted small mb-0">Issued by: <strong>{$sslInfo.issuer}</strong></p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="expiry-circle" style="background: {if $sslInfo.isExpired}#ef4444{elseif $sslInfo.daysRemaining < 15}#f59e0b{else}#10b981{/if};">
                    <span class="num">{$sslInfo.daysRemaining}</span>
                    <span class="lbl">{if $sslInfo.isExpired}Expired{else}Days Left{/if}</span>
                </div>
                <div>
                    <h5 class="font-weight-bold text-dark mb-0">
                        {if $sslInfo.isExpired}Certificate Has Expired!{elseif $sslInfo.daysRemaining < 15}Renewal Recommended Soon{else}Certificate is Active &amp; Valid{/if}
                    </h5>
                    <small class="text-muted">Expires on: {$sslInfo.validTo}</small>
                </div>
            </div>
        </div>

        <!-- Details Grid -->
        <div class="ssl-details-grid">
            <div class="ssl-detail-card">
                <h4 style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 14px;">
                    <i class="fas fa-shield-check text-success mr-2"></i> Validity Timestamps
                </h4>
                <div class="ssl-spec-row">
                    <span class="ssl-spec-label">Valid From</span>
                    <span class="ssl-spec-val">{$sslInfo.validFrom}</span>
                </div>
                <div class="ssl-spec-row">
                    <span class="ssl-spec-label">Valid Until</span>
                    <span class="ssl-spec-val">{$sslInfo.validTo}</span>
                </div>
                <div class="ssl-spec-row">
                    <span class="ssl-spec-label">Time Remaining</span>
                    <span class="ssl-spec-val"><span class="badge badge-success">{$sslInfo.daysRemaining} Days</span></span>
                </div>
            </div>

            <div class="ssl-detail-card">
                <h4 style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 14px;">
                    <i class="fas fa-certificate text-primary mr-2"></i> Certificate Authority
                </h4>
                <div class="ssl-spec-row">
                    <span class="ssl-spec-label">Issuer</span>
                    <span class="ssl-spec-val">{$sslInfo.issuer}</span>
                </div>
                <div class="ssl-spec-row">
                    <span class="ssl-spec-label">SAN Domains</span>
                    <span class="ssl-spec-val"><span class="small text-muted">{substr($sslInfo.sans, 0, 45)}...</span></span>
                </div>
            </div>
        </div>
    {/if}

    <!-- Rich SEO Content -->
    <div class="tool-seo-box">
        <h2>Why Tracking SSL Expiry Dates Is Essential</h2>
        <p>In modern web browsers (Google Chrome, Apple Safari, Mozilla Firefox), an expired SSL certificate immediately triggers a prominent interstitial warning screen. Over 85% of users will abandon an eCommerce store or website upon seeing this warning, severely impacting revenue, brand trust, and organic search traffic.</p>

        <h3>Automatic SSL on Faridpur Web Host Cloud</h3>
        <p>Never worry about expired SSL certificates again. All hosting accounts hosted on Faridpur Web Host include <strong>AutoSSL</strong>, automatically provisioning and renewing domain-validated SSL certificates before expiration with zero manual intervention required.</p>
    </div>
</div>
