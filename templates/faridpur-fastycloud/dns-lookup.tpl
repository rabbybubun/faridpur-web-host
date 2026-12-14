{* FARIDPUR FASTYCLOUD - DNS LOOKUP TOOL *}

{literal}
<style>
/* ==========================================================================
   DNS LOOKUP HERO SECTION
   ========================================================================== */
.dns-hero-section {
    background: linear-gradient(135deg, #0a254a 0%, #0f172a 45%, #1b5eaf 100%) !important;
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
.dns-hero-section::before {
    content: '' !important;
    position: absolute !important;
    inset: 0 !important;
    background: radial-gradient(circle at 15% 25%, rgba(37, 99, 235, 0.35), transparent 60%),
                radial-gradient(circle at 85% 75%, rgba(27, 94, 175, 0.3), transparent 50%) !important;
    pointer-events: none !important;
}
.dns-hero-inner {
    position: relative !important;
    z-index: 2 !important;
    max-width: 800px !important;
    margin: 0 auto !important;
}
.dns-badge-pill {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    background: rgba(37, 99, 235, 0.2) !important;
    border: 1px solid rgba(96, 165, 250, 0.4) !important;
    padding: 7px 20px !important;
    border-radius: 30px !important;
    font-size: 13.5px !important;
    font-weight: 700 !important;
    color: #93c5fd !important;
    margin-bottom: 20px !important;
    letter-spacing: 0.3px !important;
}
.dns-hero-heading {
    font-size: clamp(28px, 4.5vw, 42px) !important;
    font-weight: 800 !important;
    margin-bottom: 14px !important;
    line-height: 1.25 !important;
    color: #ffffff !important;
    text-shadow: 0 3px 12px rgba(0, 0, 0, 0.6) !important;
}
.dns-hero-subtext {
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
.dns-search-form-wrap {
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
.dns-search-icon {
    color: #1b5eaf !important;
    font-size: 20px !important;
    margin-right: 12px !important;
    flex-shrink: 0 !important;
}
.dns-search-input-field {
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
.dns-search-input-field::placeholder {
    color: #94a3b8 !important;
    font-weight: 400 !important;
}
.dns-submit-button {
    background: linear-gradient(135deg, #1b5eaf 0%, #2563eb 100%) !important;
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
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35) !important;
}
.dns-submit-button:hover {
    box-shadow: 0 8px 22px rgba(37, 99, 235, 0.5) !important;
    transform: translateY(-1px) !important;
    color: #ffffff !important;
}

/* ==========================================================================
   DNS RESULT TABLES & RECORD CARDS
   ========================================================================== */
.dns-results-container {
    max-width: 1060px;
    margin: 0 auto 60px;
    padding: 0 16px;
}
.dns-table-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
    padding: 26px 28px;
    margin-bottom: 26px;
}
.dns-record-badge {
    font-size: 12px;
    font-weight: 800;
    padding: 5px 12px;
    border-radius: 8px;
    letter-spacing: 0.5px;
    display: inline-block;
}
.badge-type-A { background: #dbeafe; color: #1e40af; }
.badge-type-AAAA { background: #e0e7ff; color: #3730a3; }
.badge-type-MX { background: #fef3c7; color: #92400e; }
.badge-type-NS { background: #dcfce7; color: #166534; }
.badge-type-TXT { background: #f3e8ff; color: #6b21a8; }
.badge-type-CNAME { background: #ffedd5; color: #9a3412; }
.badge-type-SOA { background: #f1f5f9; color: #334155; }
.dns-val-text {
    font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
    font-size: 13.5px;
    color: #0f172a;
    word-break: break-all;
}

@media (max-width: 768px) {
    .dns-hero-section {
        margin: 15px 12px 30px !important;
        padding: 45px 16px 55px !important;
        border-radius: 16px !important;
    }
    .dns-search-form-wrap {
        flex-direction: column !important;
        border-radius: 18px !important;
        padding: 12px !important;
        height: auto !important;
        gap: 12px !important;
    }
    .dns-search-input-field {
        width: 100% !important;
        height: 48px !important;
        padding: 0 10px !important;
        text-align: center !important;
    }
    .dns-submit-button {
        width: 100% !important;
        height: 48px !important;
        border-radius: 12px !important;
    }
    .dns-table-card {
        padding: 18px;
    }
}
</style>
{/literal}

<!-- DNS HERO HEADER -->
<div class="dns-hero-section">
    <div class="dns-hero-inner">
        <div class="dns-badge-pill">
            <i class="fas fa-sitemap"></i> Authoritative DNS Inspector
        </div>
        <h1 class="dns-hero-heading">DNS Lookup &amp; Records Checker</h1>
        <p class="dns-hero-subtext">
            Query and inspect global authoritative DNS records (A, AAAA, MX, NS, TXT, CNAME, SOA) propagated worldwide for any domain name.
        </p>

        <form method="get" action="dns-lookup.php" id="dnsLookupForm" onsubmit="handleDnsLookup(event)">
            <div class="dns-search-form-wrap">
                <i class="fas fa-search dns-search-icon"></i>
                <input type="text" name="domain" id="dnsDomainInput" class="dns-search-input-field" placeholder="Enter domain name (e.g. faridpurwebhost.com or google.com)" value="{$searchDomain|escape}" autocomplete="off" required />
                <button type="submit" class="dns-submit-button" id="dnsSubmitBtn">
                    <i class="fas fa-search"></i> Check DNS Records
                </button>
            </div>
        </form>
    </div>
</div>

<!-- RESULTS CONTAINER -->
<div class="dns-results-container">
    <div id="dnsResultContainer">
        {if $dnsResult}
            {if $dnsResult.error}
                <div class="alert alert-danger" style="border-radius: 14px; font-weight: 600; padding: 18px 24px;">
                    <i class="fas fa-exclamation-circle fa-lg mr-2"></i> {$dnsResult.error}
                </div>
            {elseif $dnsResult.totalCount == 0}
                <div class="alert alert-warning" style="border-radius: 14px; font-weight: 600; padding: 18px 24px;">
                    <i class="fas fa-exclamation-triangle fa-lg mr-2"></i> No active DNS records found for <strong>{$dnsResult.domain}</strong>.
                </div>
            {else}
                <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                    <h3 style="font-size: 24px; font-weight: 800; color: #0f172a; margin: 0;">
                        DNS Records for <span class="text-primary">{$dnsResult.domain}</span>
                    </h3>
                    <span class="badge badge-primary" style="font-size: 13.5px; padding: 8px 18px; border-radius: 20px; font-weight: 700;">
                        {$dnsResult.totalCount} Records Found
                    </span>
                </div>

                {foreach from=$dnsResult.records key=type item=records}
                    {if count($records) > 0}
                        <div class="dns-table-card">
                            <h4 style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                                <span class="dns-record-badge badge-type-{$type}">{$type}</span>
                                <span>Records ({count($records)})</span>
                            </h4>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover mb-0" style="font-size: 13.5px;">
                                    <thead style="background: #f8fafc; color: #64748b;">
                                        <tr>
                                            <th style="width: 25%;">Host / Name</th>
                                            <th style="width: 15%;">TTL</th>
                                            <th>Target / IP / Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {foreach from=$records item=r}
                                            <tr>
                                                <td class="font-weight-bold text-dark">{$r.host}</td>
                                                <td><span class="badge badge-light" style="font-size: 11px; border: 1px solid #e2e8f0;">{$r.ttl}s</span></td>
                                                <td class="dns-val-text">{$r.target}</td>
                                            </tr>
                                        {/foreach}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    {/if}
                {/foreach}
            {/if}
        {/if}
    </div>
</div>

<script>
function handleDnsLookup(e) {
    e.preventDefault();
    var domain = document.getElementById('dnsDomainInput').value.trim();
    if (!domain) return;

    var btn = document.getElementById('dnsSubmitBtn');
    var origHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Querying DNS...';

    var container = document.getElementById('dnsResultContainer');
    container.innerHTML = '<div style="text-align:center; padding:50px 20px; background:#ffffff; border-radius:18px; border:1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">' +
        '<i class="fas fa-spinner fa-spin fa-3x text-primary"></i>' +
        '<h4 style="font-size:18px; font-weight:700; color:#0f172a; margin-top:16px;">Querying authoritative DNS servers for ' + escapeHtml(domain) + '...</h4>' +
        '<p style="color:#64748b; font-size:14px; margin:0;">Inspecting A, AAAA, MX, NS, TXT, CNAME, and SOA record propagation.</p>' +
        '</div>';

    fetch('dns-lookup.php?ajax=1&domain=' + encodeURIComponent(domain))
    .then(function(r) { return r.json(); })
    .then(function(data) {
        btn.disabled = false;
        btn.innerHTML = origHtml;

        if (data.error) {
            container.innerHTML = '<div class="alert alert-danger" style="border-radius:14px; font-weight:600; padding:18px 24px;"><i class="fas fa-exclamation-circle fa-lg mr-2"></i> ' + escapeHtml(data.error) + '</div>';
            return;
        }

        if (data.totalCount === 0) {
            container.innerHTML = '<div class="alert alert-warning" style="border-radius:14px; font-weight:600; padding:18px 24px;"><i class="fas fa-exclamation-triangle fa-lg mr-2"></i> No active DNS records found for <strong>' + escapeHtml(data.domain) + '</strong>.</div>';
            return;
        }

        var html = '<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">' +
            '<h3 style="font-size:24px; font-weight:800; color:#0f172a; margin:0;">DNS Records for <span class="text-primary">' + escapeHtml(data.domain) + '</span></h3>' +
            '<span class="badge badge-primary" style="font-size:13.5px; padding:8px 18px; border-radius:20px; font-weight:700;">' + data.totalCount + ' Records Found</span>' +
        '</div>';

        for (var type in data.records) {
            var recs = data.records[type];
            if (recs && recs.length > 0) {
                html += '<div class="dns-table-card">' +
                    '<h4 style="font-size:16px; font-weight:700; color:#1e293b; margin-bottom:16px; display:flex; align-items:center; gap:8px;">' +
                        '<span class="dns-record-badge badge-type-' + type + '">' + type + '</span>' +
                        '<span>Records (' + recs.length + ')</span>' +
                    '</h4>' +
                    '<div class="table-responsive"><table class="table table-sm table-hover mb-0" style="font-size:13.5px;">' +
                    '<thead style="background:#f8fafc; color:#64748b;"><tr><th style="width:25%;">Host / Name</th><th style="width:15%;">TTL</th><th>Target / IP / Value</th></tr></thead><tbody>';

                for (var i = 0; i < recs.length; i++) {
                    var r = recs[i];
                    html += '<tr><td class="font-weight-bold text-dark">' + escapeHtml(r.host) + '</td><td><span class="badge badge-light" style="font-size:11px; border:1px solid #e2e8f0;">' + r.ttl + 's</span></td><td class="dns-val-text">' + escapeHtml(r.target) + '</td></tr>';
                }

                html += '</tbody></table></div></div>';
            }
        }

        container.innerHTML = html;
    })
    .catch(function() {
        btn.disabled = false;
        btn.innerHTML = origHtml;
        container.innerHTML = '<div class="alert alert-danger" style="border-radius:14px; font-weight:600; padding:18px 24px;"><i class="fas fa-exclamation-circle fa-lg mr-2"></i> Connection error while querying DNS records. Please try again.</div>';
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
