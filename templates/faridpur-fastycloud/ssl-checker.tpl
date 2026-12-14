{* FARIDPUR FASTYCLOUD - SSL CERTIFICATE CHECKER TOOL *}

{literal}
<style>
/* ==========================================================================
   SSL CHECKER HERO SECTION
   ========================================================================== */
.ssl-hero-section {
    background: linear-gradient(135deg, #0a254a 0%, #0f172a 45%, #065f46 100%) !important;
    padding: 65px 24px 75px !important;
    text-align: center !important;
    color: #ffffff !important;
    border-radius: 20px !important;
    margin: 25px auto 45px auto !important;
    max-width: 1140px !important;
    position: relative !important;
    overflow: hidden !important;
    box-shadow: 0 15px 40px rgba(15, 23, 42, 0.25) !important;
}
.ssl-hero-section::before {
    content: '' !important;
    position: absolute !important;
    inset: 0 !important;
    background: radial-gradient(circle at 15% 25%, rgba(16, 185, 129, 0.35), transparent 60%),
                radial-gradient(circle at 85% 75%, rgba(5, 150, 105, 0.3), transparent 50%) !important;
    pointer-events: none !important;
}
.ssl-hero-inner {
    position: relative !important;
    z-index: 2 !important;
    max-width: 800px !important;
    margin: 0 auto !important;
}
.ssl-badge-pill {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    background: rgba(16, 185, 129, 0.18) !important;
    border: 1px solid rgba(52, 211, 153, 0.4) !important;
    padding: 7px 20px !important;
    border-radius: 30px !important;
    font-size: 13.5px !important;
    font-weight: 700 !important;
    color: #6ee7b7 !important;
    margin-bottom: 20px !important;
    letter-spacing: 0.3px !important;
}
.ssl-hero-heading {
    font-size: clamp(28px, 4.5vw, 42px) !important;
    font-weight: 800 !important;
    margin-bottom: 14px !important;
    line-height: 1.25 !important;
    color: #ffffff !important;
    text-shadow: 0 3px 12px rgba(0, 0, 0, 0.6) !important;
}
.ssl-hero-subtext {
    font-size: 16px !important;
    color: #e2e8f0 !important;
    margin-bottom: 32px !important;
    line-height: 1.6 !important;
    max-width: 680px !important;
    margin-left: auto !important;
    margin-right: auto !important;
    text-shadow: 0 1px 4px rgba(0, 0, 0, 0.4) !important;
}

/* Search Box Container */
.ssl-search-form-wrap {
    background: #ffffff !important;
    border-radius: 60px !important;
    padding: 6px 8px 6px 22px !important;
    display: flex !important;
    align-items: center !important;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35) !important;
    max-width: 680px !important;
    margin: 0 auto !important;
    height: 64px !important;
    box-sizing: border-box !important;
    border: 2px solid rgba(255, 255, 255, 0.9) !important;
}
.ssl-search-icon {
    color: #059669 !important;
    font-size: 20px !important;
    margin-right: 12px !important;
    flex-shrink: 0 !important;
}
.ssl-search-input-field {
    border: none !important;
    outline: none !important;
    flex: 1 1 auto !important;
    font-size: 16px !important;
    color: #0f172a !important;
    font-weight: 600 !important;
    background: transparent !important;
    padding: 0 8px !important;
    height: 100% !important;
    font-family: inherit !important;
    min-width: 140px !important;
}
.ssl-search-input-field::placeholder {
    color: #94a3b8 !important;
    font-weight: 400 !important;
}
.ssl-submit-button {
    background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important;
    color: #ffffff !important;
    border: none !important;
    padding: 0 28px !important;
    border-radius: 40px !important;
    font-size: 15px !important;
    font-weight: 700 !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    transition: all 0.25s !important;
    white-space: nowrap !important;
    height: 52px !important;
    flex-shrink: 0 !important;
    box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35) !important;
}
.ssl-submit-button:hover {
    box-shadow: 0 8px 22px rgba(16, 185, 129, 0.5) !important;
    transform: translateY(-1px) !important;
    color: #ffffff !important;
}

/* ==========================================================================
   SSL RESULT CARDS & STATUS BANNER
   ========================================================================== */
.ssl-results-container {
    max-width: 1060px;
    margin: 0 auto 60px;
    padding: 0 16px;
}

/* Status Banner */
.ssl-status-banner {
    border-radius: 18px;
    padding: 24px 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 30px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
}
.ssl-status-valid {
    background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
    border: 2px solid #10b981;
    color: #065f46;
}
.ssl-status-invalid {
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    border: 2px solid #ef4444;
    color: #991b1b;
}
.ssl-status-main {
    display: flex;
    align-items: center;
    gap: 18px;
}
.ssl-status-icon-wrap {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    flex-shrink: 0;
}
.ssl-status-valid .ssl-status-icon-wrap {
    background: #10b981;
    color: #ffffff;
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
}
.ssl-status-invalid .ssl-status-icon-wrap {
    background: #ef4444;
    color: #ffffff;
    box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
}
.ssl-status-title {
    font-size: 22px;
    font-weight: 800;
    margin: 0;
    line-height: 1.3;
}
.ssl-status-meta {
    font-size: 14.5px;
    opacity: 0.9;
    margin-top: 4px;
}
.ssl-days-pill {
    background: #ffffff;
    border-radius: 30px;
    padding: 10px 22px;
    font-weight: 800;
    font-size: 14.5px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

/* Detailed Information Card */
.ssl-info-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
    padding: 32px;
    margin-bottom: 30px;
}
.ssl-info-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 20px;
    margin-bottom: 25px;
    border-bottom: 1px solid #f1f5f9;
    flex-wrap: wrap;
    gap: 12px;
}
.ssl-domain-badge {
    font-size: 24px;
    font-weight: 800;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 10px;
}
.ssl-domain-badge i {
    color: #059669;
}
.ssl-verified-tag {
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #a7f3d0;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* Detail Grid */
.ssl-details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
}
.ssl-detail-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 18px 20px;
    transition: transform 0.2s, box-shadow 0.2s;
}
.ssl-detail-box:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.04);
}
.ssl-detail-label {
    font-size: 12px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.ssl-detail-label i {
    color: #059669;
    font-size: 14px;
}
.ssl-detail-val {
    font-size: 15.5px;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.4;
    word-break: break-word;
}
.ssl-serial-code {
    font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
    font-size: 13.5px;
    color: #334155;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 8px 12px;
    display: inline-block;
    word-break: break-all;
    width: 100%;
    box-sizing: border-box;
}
.ssl-sans-container {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 8px;
}
.ssl-san-pill {
    display: inline-block;
    background: #ffffff;
    color: #334155;
    border: 1px solid #cbd5e1;
    font-size: 12.5px;
    font-weight: 600;
    padding: 4px 12px;
    border-radius: 20px;
    font-family: 'SFMono-Regular', Consolas, monospace;
}

/* Feature Recommendation Banner */
.ssl-cta-banner {
    background: linear-gradient(135deg, #0a254a 0%, #1b5eaf 100%);
    border-radius: 18px;
    padding: 28px 32px;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.15);
}
.ssl-cta-title {
    font-size: 19px;
    font-weight: 800;
    margin: 0 0 6px 0;
    color: #ffffff;
}
.ssl-cta-desc {
    font-size: 14px;
    color: #cbd5e1;
    margin: 0;
}
.ssl-cta-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}
.ssl-btn-plans {
    background: #10b981;
    color: #ffffff !important;
    padding: 10px 22px;
    border-radius: 30px;
    font-weight: 700;
    font-size: 14px;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
}
.ssl-btn-plans:hover {
    background: #059669;
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(16, 185, 129, 0.4);
}
.ssl-btn-wa {
    background: rgba(255, 255, 255, 0.15);
    color: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 10px 22px;
    border-radius: 30px;
    font-weight: 700;
    font-size: 14px;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
}
.ssl-btn-wa:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-1px);
}

/* Mobile Responsiveness */
@media (max-width: 768px) {
    .ssl-hero-section {
        margin: 15px 12px 30px !important;
        padding: 45px 16px 55px !important;
        border-radius: 16px !important;
    }
    .ssl-search-form-wrap {
        flex-direction: column !important;
        border-radius: 18px !important;
        padding: 12px !important;
        height: auto !important;
        gap: 12px !important;
    }
    .ssl-search-input-field {
        width: 100% !important;
        height: 48px !important;
        padding: 0 10px !important;
        text-align: center !important;
    }
    .ssl-submit-button {
        width: 100% !important;
        height: 48px !important;
        border-radius: 12px !important;
    }
    .ssl-status-banner {
        flex-direction: column;
        align-items: flex-start;
        padding: 20px;
    }
    .ssl-info-card {
        padding: 20px;
    }
    .ssl-cta-banner {
        padding: 22px;
        flex-direction: column;
        align-items: flex-start;
    }
    .ssl-cta-actions {
        width: 100%;
        flex-direction: column;
    }
    .ssl-btn-plans, .ssl-btn-wa {
        width: 100%;
        justify-content: center;
    }
}
</style>
{/literal}

<!-- SSL HERO HEADER -->
<div class="ssl-hero-section">
    <div class="ssl-hero-inner">
        <div class="ssl-badge-pill">
            <i class="fas fa-shield-alt"></i> SSL / TLS Security Verification
        </div>
        <h1 class="ssl-hero-heading">SSL Certificate Checker</h1>
        <p class="ssl-hero-subtext">
            Instantly diagnose and verify your website's SSL/TLS installation, Certificate Authority (CA) chain, validity dates, encryption cipher, and expiration countdown.
        </p>

        <form method="get" action="ssl-checker.php" id="sslForm" onsubmit="handleSslCheck(event)">
            <div class="ssl-search-form-wrap">
                <i class="fas fa-lock ssl-search-icon"></i>
                <input type="text" name="domain" id="sslHostInput" class="ssl-search-input-field" placeholder="Enter website domain (e.g. faridpurwebhost.com or smrabby.com)" value="{$searchHost|escape}" autocomplete="off" required />
                <button type="submit" class="ssl-submit-button" id="sslSubmitBtn">
                    <i class="fas fa-shield-check"></i> Check SSL Status
                </button>
            </div>
        </form>
    </div>
</div>

<!-- RESULTS SECTION -->
<div class="ssl-results-container">
    <div id="sslResultContainer">
        {if $sslResult}
            {if $sslResult.error}
                <div class="alert alert-danger" style="border-radius: 14px; font-weight: 600; padding: 18px 24px; box-shadow: 0 4px 15px rgba(239, 68, 68, 0.1);">
                    <i class="fas fa-exclamation-circle fa-lg mr-2"></i> {$sslResult.error}
                </div>
            {else}
                <!-- Status Banner -->
                <div class="ssl-status-banner {if $sslResult.isValid}ssl-status-valid{else}ssl-status-invalid{/if}">
                    <div class="ssl-status-main">
                        <div class="ssl-status-icon-wrap">
                            <i class="{if $sslResult.isValid}fas fa-check{else}fas fa-exclamation-triangle{/if}"></i>
                        </div>
                        <div>
                            <h3 class="ssl-status-title">
                                {if $sslResult.isValid}SSL Certificate is Valid &amp; Trusted{else}SSL Certificate Issue Detected{/if}
                            </h3>
                            <div class="ssl-status-meta">
                                Host: <strong>{$sslResult.host}</strong> &bull; Issued to: <strong>{$sslResult.commonName}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="ssl-days-pill">
                        {if $sslResult.isValid}
                            <span class="text-success"><i class="fas fa-clock"></i> Expires in <strong>{$sslResult.daysLeft}</strong> days</span>
                        {else}
                            <span class="text-danger"><i class="fas fa-times-circle"></i> Expired / Untrusted</span>
                        {/if}
                    </div>
                </div>

                <!-- Detail Cards -->
                <div class="ssl-info-card">
                    <div class="ssl-info-card-header">
                        <div class="ssl-domain-badge">
                            <i class="fas fa-lock"></i> {$sslResult.host}
                        </div>
                        <div class="ssl-verified-tag">
                            <i class="fas fa-check-circle"></i> Handshake Successful (Port 443)
                        </div>
                    </div>

                    <div class="ssl-details-grid">
                        <div class="ssl-detail-box">
                            <div class="ssl-detail-label"><i class="fas fa-building"></i> Certificate Authority (Issuer)</div>
                            <div class="ssl-detail-val">{$sslResult.issuer}</div>
                        </div>

                        <div class="ssl-detail-box">
                            <div class="ssl-detail-label"><i class="fas fa-calendar-check"></i> Valid From (Issued Date)</div>
                            <div class="ssl-detail-val">{$sslResult.validFrom}</div>
                        </div>

                        <div class="ssl-detail-box">
                            <div class="ssl-detail-label"><i class="fas fa-calendar-times"></i> Expiration Date</div>
                            <div class="ssl-detail-val" style="color: #059669;">
                                {$sslResult.validTo}
                            </div>
                        </div>

                        <div class="ssl-detail-box">
                            <div class="ssl-detail-label"><i class="fas fa-fingerprint"></i> Signature Algorithm</div>
                            <div class="ssl-detail-val">{$sslResult.signatureType}</div>
                        </div>

                        <div class="ssl-detail-box" style="grid-column: 1 / -1;">
                            <div class="ssl-detail-label"><i class="fas fa-hashtag"></i> Certificate Serial Number</div>
                            <div class="ssl-serial-code">{$sslResult.serialNumber}</div>
                        </div>

                        {if count($sslResult.sans) > 0}
                            <div class="ssl-detail-box" style="grid-column: 1 / -1;">
                                <div class="ssl-detail-label"><i class="fas fa-globe"></i> Subject Alternative Names (SANs) ({count($sslResult.sans)})</div>
                                <div class="ssl-sans-container">
                                    {foreach from=$sslResult.sans item=san}
                                        <span class="ssl-san-pill">{$san}</span>
                                    {/foreach}
                                </div>
                            </div>
                        {/if}
                    </div>
                </div>

                <!-- Call to Action Banner -->
                <div class="ssl-cta-banner">
                    <div>
                        <h4 class="ssl-cta-title">Need 100% Free Auto-Renewing SSL with NVMe Hosting?</h4>
                        <p class="ssl-cta-desc">All Faridpur Web Host hosting plans include free automated Let's Encrypt SSL certificates, cPanel installation, and 24/7 technical assistance.</p>
                    </div>
                    <div class="ssl-cta-actions">
                        <a href="/#pricing-plans" class="ssl-btn-plans"><i class="fas fa-rocket"></i> View Hosting Plans</a>
                        <a href="https://wa.me/8801796382854?text=Hello%20Faridpur%20Web%20Host,%20I%20need%20help%20with%20SSL" target="_blank" class="ssl-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp Help</a>
                    </div>
                </div>
            {/if}
        {/if}
    </div>
</div>

<script>
function handleSslCheck(e) {
    e.preventDefault();
    var host = document.getElementById('sslHostInput').value.trim();
    if (!host) return;

    var btn = document.getElementById('sslSubmitBtn');
    var origHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Checking SSL...';

    var container = document.getElementById('sslResultContainer');
    container.innerHTML = '<div style="text-align:center; padding:50px 20px; background:#ffffff; border-radius:18px; border:1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">' +
        '<i class="fas fa-spinner fa-spin fa-3x" style="color: #10b981;"></i>' +
        '<h4 style="font-size:18px; font-weight:700; color:#0f172a; margin-top:16px;">Handshaking with ' + escapeHtml(host) + ' on Port 443...</h4>' +
        '<p style="color:#64748b; font-size:14px; margin:0;">Parsing X.509 certificate chain, expiration countdown &amp; cipher configuration.</p>' +
        '</div>';

    fetch('ssl-checker.php?ajax=1&domain=' + encodeURIComponent(host))
    .then(function(r) { return r.json(); })
    .then(function(data) {
        btn.disabled = false;
        btn.innerHTML = origHtml;

        if (data.error) {
            container.innerHTML = '<div class="alert alert-danger" style="border-radius:14px; font-weight:600; padding:18px 24px;"><i class="fas fa-exclamation-circle fa-lg mr-2"></i> ' + escapeHtml(data.error) + '</div>';
            return;
        }

        var isOk = data.isValid;
        var statusClass = isOk ? 'ssl-status-valid' : 'ssl-status-invalid';
        var iconHtml = isOk ? '<i class="fas fa-check"></i>' : '<i class="fas fa-exclamation-triangle"></i>';
        var titleText = isOk ? 'SSL Certificate is Valid &amp; Trusted' : 'SSL Certificate Issue Detected';
        var daysHtml = isOk ? '<span class="text-success"><i class="fas fa-clock"></i> Expires in <strong>' + data.daysLeft + '</strong> days</span>' : '<span class="text-danger"><i class="fas fa-times-circle"></i> Expired / Untrusted</span>';

        var sansHtml = '';
        if (data.sans && data.sans.length > 0) {
            sansHtml = '<div class="ssl-detail-box" style="grid-column: 1 / -1;">' +
                '<div class="ssl-detail-label"><i class="fas fa-globe"></i> Subject Alternative Names (SANs) (' + data.sans.length + ')</div>' +
                '<div class="ssl-sans-container">';
            for (var i = 0; i < data.sans.length; i++) {
                sansHtml += '<span class="ssl-san-pill">' + escapeHtml(data.sans[i]) + '</span>';
            }
            sansHtml += '</div></div>';
        }

        var html = '<div class="ssl-status-banner ' + statusClass + '">' +
            '<div class="ssl-status-main">' +
                '<div class="ssl-status-icon-wrap">' + iconHtml + '</div>' +
                '<div>' +
                    '<h3 class="ssl-status-title">' + titleText + '</h3>' +
                    '<div class="ssl-status-meta">Host: <strong>' + escapeHtml(data.host) + '</strong> &bull; Issued to: <strong>' + escapeHtml(data.commonName) + '</strong></div>' +
                '</div>' +
            '</div>' +
            '<div class="ssl-days-pill">' + daysHtml + '</div>' +
        '</div>' +

        '<div class="ssl-info-card">' +
            '<div class="ssl-info-card-header">' +
                '<div class="ssl-domain-badge"><i class="fas fa-lock"></i> ' + escapeHtml(data.host) + '</div>' +
                '<div class="ssl-verified-tag"><i class="fas fa-check-circle"></i> Handshake Successful (Port 443)</div>' +
            '</div>' +
            '<div class="ssl-details-grid">' +
                '<div class="ssl-detail-box"><div class="ssl-detail-label"><i class="fas fa-building"></i> Certificate Authority (Issuer)</div><div class="ssl-detail-val">' + escapeHtml(data.issuer) + '</div></div>' +
                '<div class="ssl-detail-box"><div class="ssl-detail-label"><i class="fas fa-calendar-check"></i> Valid From (Issued Date)</div><div class="ssl-detail-val">' + escapeHtml(data.validFrom) + '</div></div>' +
                '<div class="ssl-detail-box"><div class="ssl-detail-label"><i class="fas fa-calendar-times"></i> Expiration Date</div><div class="ssl-detail-val" style="color:#059669;">' + escapeHtml(data.validTo) + '</div></div>' +
                '<div class="ssl-detail-box"><div class="ssl-detail-label"><i class="fas fa-fingerprint"></i> Signature Algorithm</div><div class="ssl-detail-val">' + escapeHtml(data.signatureType) + '</div></div>' +
                '<div class="ssl-detail-box" style="grid-column: 1 / -1;"><div class="ssl-detail-label"><i class="fas fa-hashtag"></i> Certificate Serial Number</div><div class="ssl-serial-code">' + escapeHtml(data.serialNumber) + '</div></div>' +
                sansHtml +
            '</div>' +
        '</div>' +

        '<div class="ssl-cta-banner">' +
            '<div>' +
                '<h4 class="ssl-cta-title">Need 100% Free Auto-Renewing SSL with NVMe Hosting?</h4>' +
                '<p class="ssl-cta-desc">All Faridpur Web Host hosting plans include free automated Let\'s Encrypt SSL certificates, cPanel installation, and 24/7 technical assistance.</p>' +
            '</div>' +
            '<div class="ssl-cta-actions">' +
                '<a href="/#pricing-plans" class="ssl-btn-plans"><i class="fas fa-rocket"></i> View Hosting Plans</a>' +
                '<a href="https://wa.me/8801796382854?text=Hello%20Faridpur%20Web%20Host,%20I%20need%20help%20with%20SSL" target="_blank" class="ssl-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp Help</a>' +
            '</div>' +
        '</div>';

        container.innerHTML = html;
    })
    .catch(function() {
        btn.disabled = false;
        btn.innerHTML = origHtml;
        container.innerHTML = '<div class="alert alert-danger" style="border-radius:14px; font-weight:600; padding:18px 24px;"><i class="fas fa-exclamation-circle fa-lg mr-2"></i> Connection error while testing SSL certificate. Please try again.</div>';
    });
}

function escapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}
</script>
