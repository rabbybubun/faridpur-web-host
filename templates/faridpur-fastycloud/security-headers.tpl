{* FARIDPUR FASTYCLOUD - WEBSITE SECURITY HEADERS SCANNER & AUDITOR *}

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

/* Grade Banner */
.sec-grade-banner {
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
.grade-badge-circle {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    font-weight: 900;
    color: #ffffff;
    box-shadow: 0 6px 16px rgba(0,0,0,0.15);
}
.grade-a { background: #10b981; }
.grade-b { background: #3b82f6; }
.grade-c { background: #f59e0b; }
.grade-d { background: #ea580c; }
.grade-f { background: #ef4444; }

/* Checks Table */
.sec-table-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 30px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.03);
}
.sec-table {
    width: 100%;
    border-collapse: collapse;
}
.sec-table th {
    background: #f8fafc;
    padding: 14px 20px;
    font-size: 13px;
    font-weight: 700;
    color: #475569;
    border-bottom: 1px solid #e2e8f0;
}
.sec-table td {
    padding: 16px 20px;
    font-size: 14px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}
.sec-status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}
.sec-status-badge.pass { background: #dcfce7; color: #15803d; }
.sec-status-badge.warn { background: #fef3c7; color: #b45309; }
.sec-status-badge.fail { background: #fee2e2; color: #b91c1c; }

/* Snippet Box */
.snippet-box {
    background: #0f172a;
    border-radius: 14px;
    padding: 24px;
    color: #e2e8f0;
    margin-bottom: 40px;
}
.snippet-box pre {
    color: #38bdf8;
    background: transparent;
    padding: 0;
    margin: 0;
    font-size: 13px;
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
  "name": "Faridpur Web Host Website Security Headers Scanner",
  "operatingSystem": "All",
  "applicationCategory": "SecurityApplication, UtilitiesApplication",
  "description": "Analyze HTTP security headers including HSTS, Content-Security-Policy (CSP), X-Frame-Options, X-Content-Type-Options, and Referrer-Policy."
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What are HTTP security headers?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Security headers are HTTP response directives sent by your web server instructing the visitor's web browser to enforce security protections against clickjacking, cross-site scripting (XSS), and data injection."
      }
    },
    {
      "@type": "Question",
      "name": "How can I achieve an A+ security header grade on Faridpur Web Host?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Simply copy and paste our recommended .htaccess code snippet below into your website's root public_html directory. On LiteSpeed and Apache servers, these directives take effect immediately."
      }
    }
  ]
}
</script>

<div class="tool-hero">
    <div class="tool-hero-content">
        <div class="tool-badge">
            <i class="fas fa-shield-virus"></i> Free OWASP Security Scanner
        </div>
        <h1 class="tool-title">Website Security Headers Scanner</h1>
        <p class="tool-desc">Analyze your server's HTTP security posture: audit HSTS, CSP, X-Frame-Options, and Referrer-Policy to earn a certified Security Grade (A+ to F).</p>

        <form method="get" action="security-headers.php" class="tool-search-box">
            <input type="text" name="url" class="tool-search-input" placeholder="Enter website address (e.g. faridpurwebhost.com)..." value="{$searchedUrl}" required autocomplete="off" />
            <button type="submit" class="tool-search-btn">
                <i class="fas fa-shield-alt"></i> Scan Headers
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
        {assign var="gClass" value=$audit.grade|lower|replace:'+':''}
        <!-- Overall Grade Banner -->
        <div class="sec-grade-banner">
            <div>
                <span class="text-muted small font-weight-bold uppercase">SECURITY AUDIT TARGET</span>
                <h3 class="font-weight-bold text-dark mb-1">{$audit.url}</h3>
                <p class="text-muted small mb-0">Evaluated against OWASP Secure Headers Standard</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="grade-badge-circle grade-{$gClass}">
                    {$audit.grade}
                </div>
                <div>
                    <h5 class="font-weight-bold text-dark mb-0">Security Grade {$audit.grade} ({$audit.score}/100)</h5>
                    <small class="text-muted">{count($audit.checks)} Critical Security Headers Audited</small>
                </div>
            </div>
        </div>

        <!-- Security Headers Table -->
        <div class="sec-table-card">
            <div class="table-responsive">
                <table class="sec-table">
                    <thead>
                        <tr>
                            <th>HEADER DIRECTIVE</th>
                            <th>STATUS</th>
                            <th>DETECTED VALUE</th>
                            <th>SECURITY IMPLICATION</th>
                        </tr>
                    </thead>
                    <tbody>
                        {foreach from=$audit.checks item=h}
                            <tr>
                                <td><strong class="text-dark">{$h.name}</strong></td>
                                <td>
                                    <span class="sec-status-badge {$h.status}">
                                        {if $h.status == 'pass'}PASS{elseif $h.status == 'warn'}WARNING{else}FAIL{/if}
                                    </span>
                                </td>
                                <td>
                                    <code style="background: #f1f5f9; padding: 4px 8px; border-radius: 4px; font-size: 12px; word-break: break-all;">{$h.val}</code>
                                </td>
                                <td><span class="small text-muted">{$h.desc}</span></td>
                            </tr>
                        {/foreach}
                    </tbody>
                </table>
            </div>
        </div>

        <!-- How to achieve A+ Snippet -->
        <div class="snippet-box">
            <h4 style="color: #ffffff; font-size: 16px; font-weight: 800; margin-bottom: 12px;">
                <i class="fas fa-terminal mr-2 text-primary"></i> Quick Fix: Add to .htaccess to achieve Grade A+
            </h4>
            <p class="small text-muted mb-3">Copy and paste these lines into your <code>.htaccess</code> file inside cPanel File Manager:</p>
            <pre><code>&lt;IfModule mod_headers.c&gt;
    Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains; preload"
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set Referrer-Policy "strict-origin-when-cross-origin"
    Header always set Permissions-Policy "camera=(), microphone=(), geolocation=()"
&lt;/IfModule&gt;</code></pre>
        </div>
    {/if}

    <!-- Rich SEO Content -->
    <div class="tool-seo-box">
        <h2>Protecting Websites with HTTP Security Headers</h2>
        <p>While an SSL certificate encrypts data in transit between the client and server, it does not prevent browser-level attacks such as cross-site scripting (XSS), clickjacking, or MIME-type sniffing. Implementing HTTP security headers instructs modern web browsers to strictly enforce security boundaries, hardening your digital assets against common web vulnerabilities.</p>

        <h3>Critical Headers Defined</h3>
        <p><strong>Strict-Transport-Security (HSTS):</strong> Guarantees that browsers will never connect over insecure HTTP, even if a user types http://.</p>
        <p><strong>X-Frame-Options:</strong> Defends against clickjacking attacks where malicious websites embed your pages inside an invisible iframe to trick users into clicking buttons.</p>
        <p><strong>Content-Security-Policy (CSP):</strong> The ultimate defense against XSS, explicitly declaring which domains and sources are allowed to execute scripts and load media on your website.</p>
    </div>
</div>
