{* FARIDPUR FASTYCLOUD - MX RECORD LOOKUP & EMAIL HEALTH CHECKER *}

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

/* MX Card & Table */
.mx-table-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 30px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.03);
}
.mx-table {
    width: 100%;
    border-collapse: collapse;
}
.mx-table th {
    background: #f8fafc;
    padding: 14px 20px;
    font-size: 13px;
    font-weight: 700;
    color: #475569;
    border-bottom: 1px solid #e2e8f0;
}
.mx-table td {
    padding: 16px 20px;
    font-size: 14px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}

/* Security Auth Cards */
.auth-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}
.auth-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.03);
}
.auth-title-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
}
.auth-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}
.auth-badge.pass { background: #dcfce7; color: #15803d; }
.auth-badge.fail { background: #fee2e2; color: #b91c1c; }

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
  "name": "Faridpur Web Host MX Record Lookup & Email Health Checker",
  "operatingSystem": "All",
  "applicationCategory": "UtilitiesApplication",
  "description": "Free online MX record lookup tool inspecting mail servers, priority levels, reverse DNS PTR records, SPF, and DMARC authentication."
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is an MX record in DNS?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A Mail Exchanger (MX) record tells the internet which mail servers are responsible for accepting incoming email messages on behalf of your domain name."
      }
    },
    {
      "@type": "Question",
      "name": "What does MX priority mean?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "MX priority (or preference number) indicates which mail server should be contacted first. Senders attempt delivery to the server with the lowest preference number first (e.g. priority 10 before priority 20)."
      }
    },
    {
      "@type": "Question",
      "name": "Why are SPF and DMARC records required for email delivery?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Major email providers like Gmail, Yahoo, and Outlook strictly require SPF and DMARC records to verify that incoming emails genuinely originate from authorized servers, preventing phishing and spam."
      }
    }
  ]
}
</script>

<div class="tool-hero">
    <div class="tool-hero-content">
        <div class="tool-badge">
            <i class="fas fa-envelope-open-text"></i> Free Mail Server Diagnostics
        </div>
        <h1 class="tool-title">MX Record &amp; Mail Server Lookup</h1>
        <p class="tool-desc">Inspect your domain's Mail Exchange (MX) records, priority preferences, host IP mappings, reverse DNS (PTR) validation, and verify SPF &amp; DMARC authentication status.</p>

        <form method="get" action="mx-lookup.php" class="tool-search-box">
            <input type="text" name="domain" class="tool-search-input" placeholder="Enter your domain name (e.g. faridpurwebhost.com or gmail.com)..." value="{$searchedDomain}" required autocomplete="off" />
            <button type="submit" class="tool-search-btn">
                <i class="fas fa-search"></i> Check MX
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

    {if $searchedDomain && empty($error)}
        <!-- MX Records Table -->
        <div class="mx-table-card">
            <div style="padding: 18px 24px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between;">
                <h4 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">
                    <i class="fas fa-server mr-1 text-info"></i> Mail Exchange (MX) Servers for {$searchedDomain}
                </h4>
                <span class="badge badge-info">{count($mxRecords)} Server(s) Configured</span>
            </div>
            {if !empty($mxRecords)}
                <div class="table-responsive">
                    <table class="mx-table">
                        <thead>
                            <tr>
                                <th>PRIORITY</th>
                                <th>MAIL SERVER HOSTNAME</th>
                                <th>IP ADDRESS</th>
                                <th>REVERSE DNS (PTR)</th>
                                <th style="text-align: right;">STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            {foreach from=$mxRecords item=mx}
                                <tr>
                                    <td><span class="badge badge-primary font-weight-bold">{$mx.priority}</span></td>
                                    <td><strong class="text-dark">{$mx.host}</strong></td>
                                    <td><code>{$mx.ip}</code></td>
                                    <td><span class="small text-muted">{$mx.ptr}</span></td>
                                    <td style="text-align: right;">
                                        {if $mx.ptrValid}
                                            <span class="badge badge-success"><i class="fas fa-check"></i> PTR Valid</span>
                                        {else}
                                            <span class="badge badge-light text-muted">Active</span>
                                        {/if}
                                    </td>
                                </tr>
                            {/foreach}
                        </tbody>
                    </table>
                </div>
            {else}
                <div style="padding: 40px; text-align: center; color: #94a3b8;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 32px; color: #f59e0b; margin-bottom: 10px;"></i>
                    <p class="font-weight-bold text-dark mb-0">No MX records detected for {$searchedDomain}</p>
                    <small>Emails sent to this domain cannot be delivered until MX records are configured.</small>
                </div>
            {/if}
        </div>

        <!-- Email Authentication Cards: SPF & DMARC -->
        <div class="auth-grid">
            <!-- SPF -->
            <div class="auth-card">
                <div class="auth-title-row">
                    <h4 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">
                        <i class="fas fa-shield-alt mr-1 text-primary"></i> SPF Record
                    </h4>
                    {if $spfRecord}
                        <span class="auth-badge pass"><i class="fas fa-check-circle"></i> Configured</span>
                    {else}
                        <span class="auth-badge fail"><i class="fas fa-times-circle"></i> Missing</span>
                    {/if}
                </div>
                {if $spfRecord}
                    <code style="display: block; background: #f1f5f9; padding: 10px 12px; border-radius: 8px; font-size: 12.5px; word-break: break-all; margin-bottom: 10px;">{$spfRecord}</code>
                    <p class="small text-success mb-0"><i class="fas fa-check"></i> Authorized sending servers defined via Sender Policy Framework.</p>
                {else}
                    <p class="small text-muted mb-0">Missing SPF TXT record. Outbound emails may be flagged as spam by Gmail or Outlook.</p>
                {/if}
            </div>

            <!-- DMARC -->
            <div class="auth-card">
                <div class="auth-title-row">
                    <h4 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">
                        <i class="fas fa-lock mr-1 text-info"></i> DMARC Policy
                    </h4>
                    {if $dmarcRecord}
                        <span class="auth-badge pass"><i class="fas fa-check-circle"></i> Configured</span>
                    {else}
                        <span class="auth-badge fail"><i class="fas fa-times-circle"></i> Missing</span>
                    {/if}
                </div>
                {if $dmarcRecord}
                    <code style="display: block; background: #f1f5f9; padding: 10px 12px; border-radius: 8px; font-size: 12.5px; word-break: break-all; margin-bottom: 10px;">{$dmarcRecord}</code>
                    <p class="small text-success mb-0"><i class="fas fa-check"></i> Domain-based Message Authentication policy active.</p>
                {else}
                    <p class="small text-muted mb-0">No <code>_dmarc</code> TXT record found. Recommended for 100% email inbox placement.</p>
                {/if}
            </div>
        </div>
    {/if}

    <!-- Rich SEO Content & Technical Guide -->
    <div class="tool-seo-box">
        <h2>Why Correct MX Records &amp; Email Authentication Are Vital</h2>
        <p>Mail Exchanger (MX) records are foundational DNS entries that tell the internet where to deliver email addressed to your domain name (e.g. <code>info@yourdomain.com</code>). Without valid MX records, sending mail servers cannot establish a connection, causing emails to bounce back to senders with delivery failure errors.</p>

        <h3>Optimizing Email Deliverability for Gmail &amp; Yahoo Requirements</h3>
        <p>In 2024, Google and Yahoo introduced strict email sender guidelines. To ensure your business emails land directly in the recipient's primary inbox rather than the spam or junk folder, your domain must meet three critical requirements:</p>
        <p><strong>1. Valid MX Host &amp; Reverse DNS (PTR):</strong> The IP address resolving to your mail server must match its forward DNS name, proving the server is legitimate.</p>
        <p><strong>2. Sender Policy Framework (SPF):</strong> An SPF TXT record lists the authorized server IP addresses that are permitted to dispatch emails using your domain identity.</p>
        <p><strong>3. DMARC (Domain-based Message Authentication, Reporting &amp; Conformance):</strong> Protects your brand against email spoofing and domain impersonation by dictating what receivers should do with unauthenticated messages.</p>
    </div>
</div>
