{* FARIDPUR FASTYCLOUD - DOMAIN AVAILABILITY CHECKER TOOL *}

{literal}
<style>
.tool-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0284c7 100%);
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
    background: radial-gradient(circle at 20% 30%, rgba(2, 132, 199, 0.35), transparent 60%),
                radial-gradient(circle at 80% 80%, rgba(14, 165, 233, 0.2), transparent 50%);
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
    color: #bae6fd;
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
    background: linear-gradient(135deg, #0284c7, #0369a1);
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

/* Primary Result Card */
.domain-result-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
}
.domain-avail-banner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
    padding: 24px 28px;
    border-radius: 14px;
}
.domain-avail-banner.available {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
}
.domain-avail-banner.taken {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
}
.avail-title {
    font-size: 26px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 4px;
}
.avail-sub {
    font-size: 14px;
    margin: 0;
    font-weight: 600;
}
.avail-sub.text-success { color: #059669 !important; }
.avail-sub.text-muted { color: #64748b !important; }

.tld-table-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 40px;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03);
}
.tld-table {
    width: 100%;
    border-collapse: collapse;
}
.tld-table th {
    background: #f8fafc;
    padding: 14px 20px;
    font-size: 13px;
    font-weight: 700;
    color: #475569;
    border-bottom: 1px solid #e2e8f0;
}
.tld-table td {
    padding: 16px 20px;
    font-size: 14.5px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}
.tld-status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.tld-status-badge.available { background: #dcfce7; color: #15803d; }
.tld-status-badge.taken { background: #f1f5f9; color: #64748b; }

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
  "name": "Faridpur Web Host Domain Availability Checker",
  "operatingSystem": "All",
  "applicationCategory": "UtilitiesApplication",
  "description": "Free instant domain availability search across .com, .net, .org, .xyz, and .com.bd with 1-click registration."
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How do I check if a domain name is available?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Simply enter your desired domain name in the search box above. Our tool queries authoritative registry nameservers and WHOIS databases to instantly inform you whether the domain is available for registration or already taken."
      }
    },
    {
      "@type": "Question",
      "name": "Can I register .com.bd and .bd domains here?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes! Faridpur Web Host is an authorized BTCL partner providing official .BD domain registration (.com.bd, .net.bd, .org.bd) with instant automated paperwork processing."
      }
    },
    {
      "@type": "Question",
      "name": "What should I do if my desired .com domain is already taken?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "If your primary .com domain is taken, consider alternative popular TLDs such as .net, .org, .xyz, or local country-code domains like .com.bd. You can also use our WHOIS lookup to check the domain's expiration date."
      }
    }
  ]
}
</script>

<div class="tool-hero">
    <div class="tool-hero-content">
        <div class="tool-badge">
            <i class="fas fa-search-dollar"></i> Free Domain Availability Checker
        </div>
        <h1 class="tool-title">Domain Name Availability</h1>
        <p class="tool-desc">Search your brand or website idea across global TLDs (.com, .net, .org, .xyz) and official .BD domains instantly with real-time registry verification.</p>

        <form method="get" action="domain-availability.php" class="tool-search-box">
            <input type="text" name="domain" class="tool-search-input" placeholder="Enter your domain name (e.g. mybrand.com or google)..." value="{$searchedDomain}" required autocomplete="off" />
            <button type="submit" class="tool-search-btn">
                <i class="fas fa-search"></i> Check Availability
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

    {if $primaryResult}
        <!-- Primary Result Highlight -->
        <div class="domain-result-card">
            <div class="domain-avail-banner {if $primaryResult.available}available{else}taken{/if}">
                <div>
                    <div class="avail-title">{$primaryResult.domain}</div>
                    {if $primaryResult.available}
                        <p class="avail-sub text-success"><i class="fas fa-check-circle"></i> Congratulations! This domain is available to register right now.</p>
                    {else}
                        <p class="avail-sub text-muted"><i class="fas fa-times-circle"></i> Sorry, this domain is already registered.</p>
                    {/if}
                </div>
                <div>
                    {if $primaryResult.available}
                        <a href="{$WEB_ROOT}/{$primaryResult.cartUrl}" class="btn btn-success btn-lg" style="border-radius: 50px; font-weight: 700; padding: 12px 28px; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.35);">
                            <i class="fas fa-shopping-cart mr-1"></i> Register Domain Now
                        </a>
                    {else}
                        <div class="d-flex gap-2">
                            <a href="{$WEB_ROOT}/whois.php?domain={$primaryResult.domain}" class="btn btn-outline-primary btn-sm" style="border-radius: 8px; font-weight: 600;">
                                <i class="fas fa-id-card"></i> View WHOIS
                            </a>
                            <a href="{$WEB_ROOT}/{$primaryResult.cartUrl}" class="btn btn-secondary btn-sm" style="border-radius: 8px; font-weight: 600;">
                                <i class="fas fa-exchange-alt"></i> Transfer
                            </a>
                        </div>
                    {/if}
                </div>
            </div>
        </div>

        <!-- Alternative TLDs Comparison Table -->
        <div class="tld-table-card">
            <div style="padding: 18px 24px; background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                <h4 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">
                    <i class="fas fa-list-alt mr-1 text-primary"></i> Multi-Extension Availability Comparison
                </h4>
            </div>
            <div class="table-responsive">
                <table class="tld-table">
                    <thead>
                        <tr>
                            <th>DOMAIN</th>
                            <th>EXTENSION</th>
                            <th>STATUS</th>
                            <th style="text-align: right;">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        {foreach from=$results item=res}
                            <tr>
                                <td><strong class="text-dark">{$res.domain}</strong></td>
                                <td><span class="badge badge-light font-weight-bold">{$res.tld}</span></td>
                                <td>
                                    {if $res.available}
                                        <span class="tld-status-badge available"><i class="fas fa-check"></i> Available</span>
                                    {else}
                                        <span class="tld-status-badge taken"><i class="fas fa-times"></i> Registered</span>
                                    {/if}
                                </td>
                                <td style="text-align: right;">
                                    {if $res.available}
                                        <a href="{$WEB_ROOT}/{$res.cartUrl}" class="btn btn-sm btn-primary" style="border-radius: 6px; font-weight: 700;">
                                            <i class="fas fa-cart-plus"></i> Register
                                        </a>
                                    {else}
                                        <a href="{$WEB_ROOT}/whois.php?domain={$res.domain}" class="btn btn-sm btn-light" style="border-radius: 6px; font-weight: 600; color: #64748b;">
                                            WHOIS
                                        </a>
                                    {/if}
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
        <h2>How to Choose &amp; Register the Perfect Domain Name</h2>
        <p>Your domain name is the cornerstone of your online brand identity, establishing credibility with customers and authority with search engines. When selecting a domain name for your business or project, consider keeping it concise, memorable, and reflective of your brand. With Faridpur Web Host's <strong>Domain Availability Checker</strong>, you can quickly evaluate multiple top-level domains simultaneously and secure your digital real estate before competitors do.</p>

        <h3>Key Factors to Consider When Registering a Domain</h3>
        <p><strong>1. Top-Level Domain (TLD) Choice:</strong> While <code>.com</code> remains the global gold standard for commercial websites, country-code TLDs like <code>.com.bd</code> provide significant local SEO advantages for Bangladeshi audiences. New generic TLDs like <code>.online</code>, <code>.site</code>, and <code>.xyz</code> offer modern alternatives when the <code>.com</code> variant is unavailable.</p>
        <p><strong>2. Trademark &amp; Brand Protection:</strong> Forward-thinking businesses frequently register complementary TLDs (.com, .net, .com.bd) to protect their brand and prevent typo-squatting.</p>
        <p><strong>3. Fast DNS &amp; Nameserver Management:</strong> All domains registered with Faridpur Web Host include free DNS zone management, email forwarding, and 24/7 technical support.</p>
    </div>
</div>
