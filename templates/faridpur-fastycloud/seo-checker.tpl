{* FARIDPUR FASTYCLOUD - WEBSITE SEO CHECKER TOOL *}

{literal}
<style>
/* ==========================================================================
   SEO CHECKER HERO SECTION
   ========================================================================== */
.seo-hero-section {
    background: linear-gradient(135deg, #0a254a 0%, #0f172a 45%, #6366f1 100%) !important;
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
.seo-hero-section::before {
    content: '' !important;
    position: absolute !important;
    inset: 0 !important;
    background: radial-gradient(circle at 15% 25%, rgba(99, 102, 241, 0.35), transparent 60%),
                radial-gradient(circle at 85% 75%, rgba(139, 92, 246, 0.3), transparent 50%) !important;
    pointer-events: none !important;
}
.seo-hero-inner {
    position: relative !important;
    z-index: 2 !important;
    max-width: 800px !important;
    margin: 0 auto !important;
}
.seo-badge-pill {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    background: rgba(99, 102, 241, 0.2) !important;
    border: 1px solid rgba(165, 180, 252, 0.4) !important;
    padding: 7px 20px !important;
    border-radius: 30px !important;
    font-size: 13.5px !important;
    font-weight: 700 !important;
    color: #c7d2fe !important;
    margin-bottom: 20px !important;
    letter-spacing: 0.3px !important;
}
.seo-hero-heading {
    font-size: clamp(28px, 4.5vw, 42px) !important;
    font-weight: 800 !important;
    margin-bottom: 14px !important;
    line-height: 1.25 !important;
    color: #ffffff !important;
    text-shadow: 0 3px 12px rgba(0, 0, 0, 0.6) !important;
}
.seo-hero-subtext {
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
.seo-search-form-wrap {
    background: #ffffff !important;
    border-radius: 60px !important;
    padding: 6px 8px 6px 22px !important;
    display: flex !important;
    align-items: center !important;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35) !important;
    max-width: 700px !important;
    margin: 0 auto !important;
    height: 64px !important;
    box-sizing: border-box !important;
    border: 2px solid rgba(255, 255, 255, 0.9) !important;
}
.seo-search-icon {
    color: #6366f1 !important;
    font-size: 20px !important;
    margin-right: 12px !important;
    flex-shrink: 0 !important;
}
.seo-search-input-field {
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
.seo-search-input-field::placeholder {
    color: #94a3b8 !important;
    font-weight: 400 !important;
}
.seo-submit-button {
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%) !important;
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
    box-shadow: 0 4px 14px rgba(99, 102, 241, 0.35) !important;
}
.seo-submit-button:hover {
    box-shadow: 0 8px 22px rgba(124, 58, 237, 0.5) !important;
    transform: translateY(-1px) !important;
    color: #ffffff !important;
}

/* ==========================================================================
   RESULTS DASHBOARD & AUDIT CHECKLIST
   ========================================================================== */
.seo-results-container {
    max-width: 1060px;
    margin: 0 auto 60px;
    padding: 0 16px;
}

/* Overview Score Card */
.seo-score-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
    padding: 30px;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 25px;
}
.seo-score-left {
    display: flex;
    align-items: center;
    gap: 24px;
}
.seo-score-circle {
    width: 96px;
    height: 96px;
    border-radius: 50%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    font-weight: 900;
    color: #ffffff;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    flex-shrink: 0;
}
.score-grade-aplus, .score-grade-a {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    box-shadow: 0 8px 25px rgba(16, 185, 129, 0.35);
}
.score-grade-b {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    box-shadow: 0 8px 25px rgba(245, 158, 11, 0.35);
}
.score-grade-c {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    box-shadow: 0 8px 25px rgba(239, 68, 68, 0.35);
}
.seo-score-val {
    font-size: 32px;
    line-height: 1;
}
.seo-score-max {
    font-size: 11px;
    opacity: 0.85;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-top: 2px;
}

.seo-meta-url {
    font-size: 22px;
    font-weight: 800;
    color: #0f172a;
    word-break: break-all;
    margin-bottom: 6px;
}
.seo-meta-stats {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    font-size: 13.5px;
    color: #64748b;
}
.seo-meta-stats span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* Summary Badges Row */
.seo-stats-badges {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}
.seo-stat-box {
    padding: 10px 18px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 8px;
}
.stat-box-passed {
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}
.stat-box-warning {
    background: #fffbeb;
    color: #92400e;
    border: 1px solid #fde68a;
}
.stat-box-error {
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

/* Audit Items List */
.seo-audit-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
    margin-bottom: 30px;
}
.seo-audit-item {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 20px 24px;
    box-shadow: 0 4px 15px rgba(15, 23, 42, 0.03);
    display: flex;
    align-items: flex-start;
    gap: 18px;
    transition: transform 0.2s, box-shadow 0.2s;
}
.seo-audit-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(15, 23, 42, 0.06);
}
.seo-audit-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}
.status-pass .seo-audit-icon {
    background: #dcfce7;
    color: #166534;
}
.status-warning .seo-audit-icon {
    background: #fef3c7;
    color: #b45309;
}
.status-error .seo-audit-icon {
    background: #fee2e2;
    color: #991b1b;
}

.seo-audit-content {
    flex: 1;
}
.seo-audit-title-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 6px;
    flex-wrap: wrap;
    gap: 8px;
}
.seo-audit-title {
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}
.seo-audit-badge {
    font-size: 11.5px;
    font-weight: 800;
    padding: 3px 10px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.status-pass .seo-audit-badge {
    background: #dcfce7;
    color: #166534;
}
.status-warning .seo-audit-badge {
    background: #fef3c7;
    color: #b45309;
}
.status-error .seo-audit-badge {
    background: #fee2e2;
    color: #991b1b;
}

.seo-audit-val {
    font-size: 14.5px;
    font-weight: 600;
    color: #334155;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 8px 14px;
    margin: 8px 0;
    word-break: break-word;
    font-family: inherit;
}
.seo-audit-desc {
    font-size: 13.5px;
    color: #64748b;
    margin: 0;
    line-height: 1.5;
}

/* Call to Action Banner */
.seo-cta-banner {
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
.seo-cta-title {
    font-size: 19px;
    font-weight: 800;
    margin: 0 0 6px 0;
    color: #ffffff;
}
.seo-cta-desc {
    font-size: 14px;
    color: #cbd5e1;
    margin: 0;
}
.seo-cta-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}
.seo-btn-plans {
    background: #6366f1;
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
.seo-btn-plans:hover {
    background: #4f46e5;
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(99, 102, 241, 0.4);
}
.seo-btn-wa {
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
.seo-btn-wa:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-1px);
}

@media (max-width: 768px) {
    .seo-hero-section {
        margin: 15px 12px 30px !important;
        padding: 45px 16px 55px !important;
        border-radius: 16px !important;
    }
    .seo-search-form-wrap {
        flex-direction: column !important;
        border-radius: 18px !important;
        padding: 12px !important;
        height: auto !important;
        gap: 12px !important;
    }
    .seo-search-input-field {
        width: 100% !important;
        height: 48px !important;
        padding: 0 10px !important;
        text-align: center !important;
    }
    .seo-submit-button {
        width: 100% !important;
        height: 48px !important;
        border-radius: 12px !important;
    }
    .seo-score-card {
        flex-direction: column;
        align-items: flex-start;
        padding: 20px;
    }
    .seo-score-left {
        flex-direction: column;
        align-items: flex-start;
    }
    .seo-cta-banner {
        padding: 22px;
        flex-direction: column;
        align-items: flex-start;
    }
    .seo-cta-actions {
        width: 100%;
        flex-direction: column;
    }
    .seo-btn-plans, .seo-btn-wa {
        width: 100%;
        justify-content: center;
    }
}
</style>
{/literal}

<!-- SEO HERO HEADER -->
<div class="seo-hero-section">
    <div class="seo-hero-inner">
        <div class="seo-badge-pill">
            <i class="fas fa-search"></i> On-Page SEO &amp; Core Web Vitals Audit
        </div>
        <h1 class="seo-hero-heading">Website SEO Checker</h1>
        <p class="seo-hero-subtext">
            Comprehensive on-page SEO analysis. Inspect meta tags, title length, H1 headings, Open Graph social cards, image alt tags, and calculate Google search readiness score.
        </p>

        <form method="get" action="seo-checker.php" id="seoForm" onsubmit="handleSeoCheck(event)">
            <div class="seo-search-form-wrap">
                <i class="fas fa-globe seo-search-icon"></i>
                <input type="text" name="url" id="seoUrlInput" class="seo-search-input-field" placeholder="Enter website URL (e.g. faridpurwebhost.com or https://example.com)" value="{$searchUrl|escape}" autocomplete="off" required />
                <button type="submit" class="seo-submit-button" id="seoSubmitBtn">
                    <i class="fas fa-bolt"></i> Audit Website SEO
                </button>
            </div>
        </form>
    </div>
</div>

<!-- RESULTS CONTAINER -->
<div class="seo-results-container">
    <div id="seoResultContainer">
        {if $seoResult}
            {if $seoResult.error}
                <div class="alert alert-danger" style="border-radius: 14px; font-weight: 600; padding: 18px 24px;">
                    <i class="fas fa-exclamation-circle fa-lg mr-2"></i> {$seoResult.error}
                </div>
            {else}
                <!-- Score Overview Card -->
                <div class="seo-score-card">
                    <div class="seo-score-left">
                        <div class="seo-score-circle score-grade-{$seoResult.grade|lower|replace:'+':'plus'}">
                            <span class="seo-score-val">{$seoResult.score}</span>
                            <span class="seo-score-max">Grade {$seoResult.grade}</span>
                        </div>
                        <div>
                            <div class="seo-meta-url">{$seoResult.domain}</div>
                            <div class="seo-meta-stats">
                                <span><i class="fas fa-stopwatch text-primary"></i> {$seoResult.responseTime} ms response</span>
                                <span><i class="fas fa-file-code text-info"></i> {$seoResult.pageSizeKb} KB HTML</span>
                                <span><i class="fas fa-check-circle text-success"></i> HTTP {$seoResult.httpCode}</span>
                            </div>
                        </div>
                    </div>
                    <div class="seo-stats-badges">
                        <div class="seo-stat-box stat-box-passed">
                            <i class="fas fa-check-circle"></i> {$seoResult.passedCount} Passed
                        </div>
                        {if $seoResult.warningCount > 0}
                            <div class="seo-stat-box stat-box-warning">
                                <i class="fas fa-exclamation-triangle"></i> {$seoResult.warningCount} Warnings
                            </div>
                        {/if}
                        {if $seoResult.errorCount > 0}
                            <div class="seo-stat-box stat-box-error">
                                <i class="fas fa-times-circle"></i> {$seoResult.errorCount} Errors
                            </div>
                        {/if}
                    </div>
                </div>

                <!-- Detailed Audit Checklist -->
                <div class="seo-audit-list">
                    {foreach from=$seoResult.checks key=key item=check}
                        <div class="seo-audit-item status-{$check.status}">
                            <div class="seo-audit-icon">
                                {if $check.status == 'pass'}
                                    <i class="fas fa-check"></i>
                                {elseif $check.status == 'warning'}
                                    <i class="fas fa-exclamation-triangle"></i>
                                {else}
                                    <i class="fas fa-times"></i>
                                {/if}
                            </div>
                            <div class="seo-audit-content">
                                <div class="seo-audit-title-row">
                                    <h4 class="seo-audit-title">{$check.title}</h4>
                                    <span class="seo-audit-badge">{$check.status|upper}</span>
                                </div>
                                <div class="seo-audit-val">{$check.value}</div>
                                <p class="seo-audit-desc">{$check.desc}</p>
                            </div>
                        </div>
                    {/foreach}
                </div>

                <!-- Call to Action Banner -->
                <div class="seo-cta-banner">
                    <div>
                        <h4 class="seo-cta-title">Boost Your SEO with Ultra-Fast LiteSpeed NVMe Hosting</h4>
                        <p class="seo-cta-desc">Google rewards fast-loading websites. Upgrade to our pure NVMe SSDs, LiteSpeed Cache, and free automated SSL to maximize your organic rankings.</p>
                    </div>
                    <div class="seo-cta-actions">
                        <a href="/#pricing-plans" class="seo-btn-plans"><i class="fas fa-rocket"></i> View Fast Hosting Plans</a>
                        <a href="https://wa.me/8801796382854?text=Hello%20Faridpur%20Web%20Host,%20I%20need%20high-speed%20hosting%20for%20SEO" target="_blank" class="seo-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp Chat</a>
                    </div>
                </div>
            {/if}
        {/if}
    </div>
</div>

<script>
function handleSeoCheck(e) {
    e.preventDefault();
    var url = document.getElementById('seoUrlInput').value.trim();
    if (!url) return;

    var btn = document.getElementById('seoSubmitBtn');
    var origHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Auditing SEO...';

    var container = document.getElementById('seoResultContainer');
    container.innerHTML = '<div style="text-align:center; padding:50px 20px; background:#ffffff; border-radius:18px; border:1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">' +
        '<i class="fas fa-spinner fa-spin fa-3x" style="color: #6366f1;"></i>' +
        '<h4 style="font-size:18px; font-weight:700; color:#0f172a; margin-top:16px;">Crawling &amp; Auditing ' + escapeHtml(url) + '...</h4>' +
        '<p style="color:#64748b; font-size:14px; margin:0;">Evaluating meta tags, headings, Open Graph, image alt attributes &amp; calculate SEO health score.</p>' +
        '</div>';

    fetch('seo-checker.php?ajax=1&url=' + encodeURIComponent(url))
    .then(function(r) { return r.json(); })
    .then(function(data) {
        btn.disabled = false;
        btn.innerHTML = origHtml;

        if (data.error) {
            container.innerHTML = '<div class="alert alert-danger" style="border-radius:14px; font-weight:600; padding:18px 24px;"><i class="fas fa-exclamation-circle fa-lg mr-2"></i> ' + escapeHtml(data.error) + '</div>';
            return;
        }

        var gradeClass = 'score-grade-' + data.grade.toLowerCase().replace('+', 'plus');
        var warnBox = data.warningCount > 0 ? '<div class="seo-stat-box stat-box-warning"><i class="fas fa-exclamation-triangle"></i> ' + data.warningCount + ' Warnings</div>' : '';
        var errBox = data.errorCount > 0 ? '<div class="seo-stat-box stat-box-error"><i class="fas fa-times-circle"></i> ' + data.errorCount + ' Errors</div>' : '';

        var html = '<div class="seo-score-card">' +
            '<div class="seo-score-left">' +
                '<div class="seo-score-circle ' + gradeClass + '">' +
                    '<span class="seo-score-val">' + data.score + '</span>' +
                    '<span class="seo-score-max">Grade ' + data.grade + '</span>' +
                '</div>' +
                '<div>' +
                    '<div class="seo-meta-url">' + escapeHtml(data.domain) + '</div>' +
                    '<div class="seo-meta-stats">' +
                        '<span><i class="fas fa-stopwatch text-primary"></i> ' + data.responseTime + ' ms response</span>' +
                        '<span><i class="fas fa-file-code text-info"></i> ' + data.pageSizeKb + ' KB HTML</span>' +
                        '<span><i class="fas fa-check-circle text-success"></i> HTTP ' + data.httpCode + '</span>' +
                    '</div>' +
                '</div>' +
            '</div>' +
            '<div class="seo-stats-badges">' +
                '<div class="seo-stat-box stat-box-passed"><i class="fas fa-check-circle"></i> ' + data.passedCount + ' Passed</div>' +
                warnBox +
                errBox +
            '</div>' +
        '</div>' +
        '<div class="seo-audit-list">';

        for (var k in data.checks) {
            var c = data.checks[k];
            var icon = (c.status === 'pass') ? '<i class="fas fa-check"></i>' : (c.status === 'warning' ? '<i class="fas fa-exclamation-triangle"></i>' : '<i class="fas fa-times"></i>');
            html += '<div class="seo-audit-item status-' + c.status + '">' +
                '<div class="seo-audit-icon">' + icon + '</div>' +
                '<div class="seo-audit-content">' +
                    '<div class="seo-audit-title-row">' +
                        '<h4 class="seo-audit-title">' + escapeHtml(c.title) + '</h4>' +
                        '<span class="seo-audit-badge">' + c.status.toUpperCase() + '</span>' +
                    '</div>' +
                    '<div class="seo-audit-val">' + escapeHtml(c.value) + '</div>' +
                    '<p class="seo-audit-desc">' + escapeHtml(c.desc) + '</p>' +
                '</div>' +
            '</div>';
        }

        html += '</div>' +
        '<div class="seo-cta-banner">' +
            '<div>' +
                '<h4 class="seo-cta-title">Boost Your SEO with Ultra-Fast LiteSpeed NVMe Hosting</h4>' +
                '<p class="seo-cta-desc">Google rewards fast-loading websites. Upgrade to our pure NVMe SSDs, LiteSpeed Cache, and free automated SSL to maximize your organic rankings.</p>' +
            '</div>' +
            '<div class="seo-cta-actions">' +
                '<a href="/#pricing-plans" class="seo-btn-plans"><i class="fas fa-rocket"></i> View Fast Hosting Plans</a>' +
                '<a href="https://wa.me/8801796382854?text=Hello%20Faridpur%20Web%20Host,%20I%20need%20high-speed%20hosting%20for%20SEO" target="_blank" class="seo-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp Chat</a>' +
            '</div>' +
        '</div>';

        container.innerHTML = html;
    })
    .catch(function() {
        btn.disabled = false;
        btn.innerHTML = origHtml;
        container.innerHTML = '<div class="alert alert-danger" style="border-radius:14px; font-weight:600; padding:18px 24px;"><i class="fas fa-exclamation-circle fa-lg mr-2"></i> Connection error while auditing website SEO. Please try again.</div>';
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
