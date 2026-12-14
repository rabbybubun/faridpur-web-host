{* FARIDPUR FASTYCLOUD - HTTP HEADERS & SECURITY CHECKER *}

{literal}
<style>
.tool-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #4f46e5 100%);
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
    background: radial-gradient(circle at 20% 30%, rgba(79, 70, 229, 0.35), transparent 60%),
                radial-gradient(circle at 80% 80%, rgba(99, 102, 241, 0.2), transparent 50%);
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
    color: #c7d2fe;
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
}
.tool-search-box {
    background: #ffffff;
    border-radius: 50px;
    padding: 6px 8px 6px 20px;
    display: flex;
    align-items: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
    max-width: 680px;
    margin: 0 auto;
}
.tool-search-input {
    border: none;
    outline: none;
    flex: 1;
    font-size: 15px;
    color: #0f172a;
    font-weight: 500;
    background: transparent;
}
.tool-btn-submit {
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: #ffffff;
    border: none;
    padding: 12px 26px;
    border-radius: 40px;
    font-size: 14.5px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.25s;
    white-space: nowrap;
}
.tool-btn-submit:hover {
    box-shadow: 0 6px 18px rgba(99, 102, 241, 0.4);
    transform: translateY(-1px);
}
.hdr-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    padding: 30px;
    margin-bottom: 30px;
}
.hdr-grade-box {
    display: flex;
    align-items: center;
    gap: 20px;
    padding-bottom: 24px;
    border-bottom: 1px solid #f1f5f9;
    margin-bottom: 25px;
    flex-wrap: wrap;
}
.grade-badge {
    width: 80px;
    height: 80px;
    border-radius: 16px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 32px;
    font-weight: 800;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
}
.sec-item {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px 20px;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}
.raw-tbl th {
    background: #f8fafc;
    color: #475569;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.raw-tbl td {
    font-size: 13.5px;
    font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    word-break: break-all;
}
@media (max-width: 640px) {
    .tool-search-box {
        flex-direction: column;
        border-radius: 16px;
        padding: 12px;
        gap: 10px;
    }
    .tool-search-input {
        width: 100%;
        padding: 8px 4px;
    }
    .tool-btn-submit {
        width: 100%;
        justify-content: center;
    }
    .sec-item {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>
{/literal}

<div class="tool-hero">
    <div class="tool-hero-content">
        <div class="tool-badge">
            <i class="fas fa-heading"></i> HTTP &amp; Security Analysis
        </div>
        <h1 class="tool-title">HTTP Headers &amp; Security Checker</h1>
        <p class="tool-desc">Inspect all live HTTP response headers, evaluate security posture (HSTS, CSP, X-Frame-Options), and verify server configurations.</p>

        <form method="get" action="headers.php" id="headersForm" onsubmit="handleHeaderCheck(event)">
            <div class="tool-search-box">
                <i class="fas fa-globe text-muted mr-2"></i>
                <input type="text" name="url" id="headersUrlInput" class="tool-search-input" placeholder="Enter website address (e.g. faridpurwebhost.com or google.com)" value="{$testUrl|escape}" autocomplete="off" required />
                <button type="submit" class="tool-btn-submit" id="headersSubmitBtn">
                    <i class="fas fa-search"></i> Check Headers
                </button>
            </div>
        </form>
    </div>
</div>

<div class="container" style="max-width: 1000px; margin: 0 auto 50px;">
    <div id="headersResultContainer">
        {if $headerResult}
            {if $headerResult.status == 'fail'}
                <div class="alert alert-danger" style="border-radius: 12px; font-weight: 600;">
                    <i class="fas fa-exclamation-circle"></i> {$headerResult.error}
                </div>
            {else}
                <div class="hdr-card">
                    <div class="hdr-grade-box">
                        <div class="grade-badge" style="background: {$headerResult.grade_color};">
                            {$headerResult.grade}
                        </div>
                        <div style="flex: 1;">
                            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                <h2 style="font-size: 22px; font-weight: 800; color: #0f172a; margin: 0;">{$headerResult.target_url}</h2>
                                <span class="badge badge-success" style="border-radius: 20px; font-size: 12px; padding: 4px 10px;">
                                    {$headerResult.http_protocol} {$headerResult.http_code}
                                </span>
                            </div>
                            <div style="color: #64748b; font-size: 14px; margin-top: 6px;">
                                Server: <strong>{$headerResult.server}</strong> &bull; Content-Type: <strong>{$headerResult.content_type}</strong> &bull; Security Score: <strong>{$headerResult.passed_checks}/{$headerResult.total_checks} Checks Passed</strong>
                            </div>
                        </div>
                    </div>

                    <h3 style="font-size: 18px; font-weight: 800; color: #0f172a; margin-bottom: 16px;">
                        <i class="fas fa-shield-alt text-primary"></i> Security Headers Audit
                    </h3>

                    {foreach from=$headerResult.security_checks item=check}
                        <div class="sec-item">
                            <div style="flex: 1;">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <strong>{$check.name}</strong>
                                    <span class="badge badge-light" style="font-size: 11px; border: 1px solid #e2e8f0;">{$check.importance} Priority</span>
                                </div>
                                <div style="font-size: 13px; color: #64748b; margin-top: 4px;">{$check.desc}</div>
                                {if $check.status}
                                    <div style="font-size: 12px; color: #059669; margin-top: 4px; font-family: monospace; word-break: break-all;">{$check.value}</div>
                                {/if}
                            </div>
                            <div>
                                {if $check.status}
                                    <span class="badge badge-success" style="font-size: 12.5px; padding: 6px 14px; border-radius: 20px;">
                                        <i class="fas fa-check"></i> Present
                                    </span>
                                {else}
                                    <span class="badge badge-danger" style="font-size: 12.5px; padding: 6px 14px; border-radius: 20px;">
                                        <i class="fas fa-times"></i> Missing
                                    </span>
                                {/if}
                            </div>
                        </div>
                    {/foreach}

                    <h3 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 30px 0 16px;">
                        <i class="fas fa-list text-primary"></i> Raw HTTP Response Headers
                    </h3>

                    <div class="table-responsive" style="border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
                        <table class="table table-hover mb-0 raw-tbl">
                            <thead>
                                <tr>
                                    <th style="width: 35%;">Header Name</th>
                                    <th>Header Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                {foreach from=$headerResult.all_headers item=hdr}
                                    <tr>
                                        <td class="font-weight-bold text-dark">{$hdr.name}</td>
                                        <td class="text-secondary">{$hdr.value}</td>
                                    </tr>
                                {/foreach}
                            </tbody>
                        </table>
                    </div>
                </div>
            {/if}
        {/if}
    </div>
</div>

<script>
function handleHeaderCheck(e) {
    e.preventDefault();
    var url = document.getElementById('headersUrlInput').value.trim();
    if (!url) return;

    var btn = document.getElementById('headersSubmitBtn');
    var origHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Analyzing...';

    var container = document.getElementById('headersResultContainer');
    container.innerHTML = '<div style="text-align:center; padding:50px 20px;"><i class="fas fa-spinner fa-spin fa-3x text-primary"></i><div class="mt-3 font-weight-bold text-dark" style="font-size:17px;">Fetching response headers and evaluating security...</div></div>';

    fetch('headers.php?ajax=1&url=' + encodeURIComponent(url))
    .then(function(r) { return r.json(); })
    .then(function(data) {
        btn.disabled = false;
        btn.innerHTML = origHtml;

        if (data.status === 'fail') {
            container.innerHTML = '<div class="alert alert-danger" style="border-radius:12px; font-weight:600;"><i class="fas fa-exclamation-circle"></i> ' + (data.error || 'Failed to analyze headers.') + '</div>';
            return;
        }

        var secHtml = '';
        data.security_checks.forEach(function(check) {
            var statusBadge = check.status
                ? '<span class="badge badge-success" style="font-size:12.5px; padding:6px 14px; border-radius:20px;"><i class="fas fa-check"></i> Present</span>'
                : '<span class="badge badge-danger" style="font-size:12.5px; padding:6px 14px; border-radius:20px;"><i class="fas fa-times"></i> Missing</span>';
            var valLine = check.status
                ? '<div style="font-size:12px; color:#059669; margin-top:4px; font-family:monospace; word-break:break-all;">' + check.value + '</div>'
                : '';

            secHtml += '<div class="sec-item">' +
                '<div style="flex:1;">' +
                    '<div style="display:flex; align-items:center; gap:8px;">' +
                        '<strong>' + check.name + '</strong>' +
                        '<span class="badge badge-light" style="font-size:11px; border:1px solid #e2e8f0;">' + check.importance + ' Priority</span>' +
                    '</div>' +
                    '<div style="font-size:13px; color:#64748b; margin-top:4px;">' + check.desc + '</div>' +
                    valLine +
                '</div>' +
                '<div>' + statusBadge + '</div>' +
            '</div>';
        });

        var rawRows = '';
        data.all_headers.forEach(function(hdr) {
            rawRows += '<tr><td class="font-weight-bold text-dark">' + hdr.name + '</td><td class="text-secondary">' + hdr.value + '</td></tr>';
        });

        var html = '<div class="hdr-card">' +
            '<div class="hdr-grade-box">' +
                '<div class="grade-badge" style="background:' + data.grade_color + ';">' + data.grade + '</div>' +
                '<div style="flex:1;">' +
                    '<div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">' +
                        '<h2 style="font-size:22px; font-weight:800; color:#0f172a; margin:0;">' + data.target_url + '</h2>' +
                        '<span class="badge badge-success" style="border-radius:20px; font-size:12px; padding:4px 10px;">' + data.http_protocol + ' ' + data.http_code + '</span>' +
                    '</div>' +
                    '<div style="color:#64748b; font-size:14px; margin-top:6px;">' +
                        'Server: <strong>' + data.server + '</strong> &bull; Content-Type: <strong>' + data.content_type + '</strong> &bull; Security Score: <strong>' + data.passed_checks + '/' + data.total_checks + ' Checks Passed</strong>' +
                    '</div>' +
                '</div>' +
            '</div>' +
            '<h3 style="font-size:18px; font-weight:800; color:#0f172a; margin-bottom:16px;"><i class="fas fa-shield-alt text-primary"></i> Security Headers Audit</h3>' +
            secHtml +
            '<h3 style="font-size:18px; font-weight:800; color:#0f172a; margin:30px 0 16px;"><i class="fas fa-list text-primary"></i> Raw HTTP Response Headers</h3>' +
            '<div class="table-responsive" style="border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;">' +
                '<table class="table table-hover mb-0 raw-tbl"><thead><tr><th style="width:35%;">Header Name</th><th>Header Value</th></tr></thead><tbody>' +
                rawRows +
                '</tbody></table>' +
            '</div>' +
        '</div>';

        container.innerHTML = html;
    })
    .catch(function() {
        btn.disabled = false;
        btn.innerHTML = origHtml;
        container.innerHTML = '<div class="alert alert-danger" style="border-radius:12px; font-weight:600;"><i class="fas fa-exclamation-circle"></i> Connection error while inspecting headers. Please check the URL and try again.</div>';
    });
}
</script>
