{* FARIDPUR FASTYCLOUD - WEBSITE SPEED TEST TOOL *}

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
    color: #6ee7b7;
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
    background: linear-gradient(135deg, #059669, #10b981);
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
    box-shadow: 0 6px 18px rgba(16, 185, 129, 0.4);
    transform: translateY(-1px);
}
.speed-score-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    padding: 30px;
    margin-bottom: 30px;
}
.score-circle-wrapper {
    display: flex;
    align-items: center;
    gap: 24px;
    flex-wrap: wrap;
}
.score-circle {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-weight: 800;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}
.waterfall-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 22px;
    margin-top: 25px;
}
.wf-row {
    margin-bottom: 14px;
}
.wf-row:last-child {
    margin-bottom: 0;
}
.wf-meta {
    display: flex;
    justify-content: space-between;
    font-size: 13.5px;
    font-weight: 600;
    margin-bottom: 6px;
    color: #334155;
}
.wf-bar-track {
    background: #e2e8f0;
    height: 10px;
    border-radius: 8px;
    overflow: hidden;
}
.wf-bar-fill {
    height: 100%;
    border-radius: 8px;
    transition: width 0.8s ease;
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
    .score-circle-wrapper {
        flex-direction: column;
        text-align: center;
    }
}
</style>
{/literal}

<div class="tool-hero">
    <div class="tool-hero-content">
        <div class="tool-badge">
            <i class="fas fa-tachometer-alt"></i> Performance Benchmarking
        </div>
        <h1 class="tool-title">Website Speed Test</h1>
        <p class="tool-desc">Measure live page load time, Time to First Byte (TTFB), DNS resolution, and SSL latency from our ultra-fast server edge.</p>

        <form method="get" action="speed-test.php" id="speedForm" onsubmit="handleSpeedTest(event)">
            <div class="tool-search-box">
                <i class="fas fa-link text-muted mr-2"></i>
                <input type="text" name="url" id="speedUrlInput" class="tool-search-input" placeholder="Enter website address (e.g. faridpurwebhost.com or google.com)" value="{$testUrl|escape}" autocomplete="off" required />
                <button type="submit" class="tool-btn-submit" id="speedSubmitBtn">
                    <i class="fas fa-bolt"></i> Test Speed
                </button>
            </div>
        </form>
    </div>
</div>

<div class="container" style="max-width: 1000px; margin: 0 auto 50px;">
    <div id="speedResultContainer">
        {if $speedResult}
            {if $speedResult.status == 'fail'}
                <div class="alert alert-danger" style="border-radius: 12px; font-weight: 600;">
                    <i class="fas fa-exclamation-circle"></i> {$speedResult.error}
                </div>
            {else}
                <div class="speed-score-card">
                    <div class="score-circle-wrapper">
                        <div class="score-circle" style="background: {$speedResult.rating_color};">
                            <span style="font-size: 32px; line-height: 1;">{$speedResult.score}</span>
                            <span style="font-size: 11px; opacity: 0.9; text-transform: uppercase;">SCORE</span>
                        </div>
                        <div style="flex: 1;">
                            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                <h2 style="font-size: 22px; font-weight: 800; color: #0f172a; margin: 0;">{$speedResult.target_url}</h2>
                                <span class="badge" style="background: {$speedResult.rating_color}; color: #ffffff; border-radius: 20px; font-size: 12px; padding: 4px 12px;">
                                    {$speedResult.rating}
                                </span>
                                <span class="badge badge-secondary" style="border-radius: 20px; font-size: 12px; padding: 4px 10px;">
                                    HTTP {$speedResult.http_code}
                                </span>
                            </div>
                            <div style="color: #64748b; font-size: 14px; margin-top: 6px;">
                                Resolved Server IP: <strong>{$speedResult.primary_ip}</strong> &bull; Size: <strong>{$speedResult.download_kb} KB</strong> &bull; Speed: <strong>{$speedResult.speed_kbps} Kbps</strong>
                            </div>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 16px; margin-top: 26px;">
                        <div style="background: #f1f5f9; padding: 16px; border-radius: 12px; text-align: center;">
                            <div style="font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase;">Total Load Time</div>
                            <div style="font-size: 24px; font-weight: 800; color: #0f172a; margin-top: 4px;">{$speedResult.total_time_ms} ms</div>
                        </div>
                        <div style="background: #f1f5f9; padding: 16px; border-radius: 12px; text-align: center;">
                            <div style="font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase;">Time To First Byte (TTFB)</div>
                            <div style="font-size: 24px; font-weight: 800; color: #2563eb; margin-top: 4px;">{$speedResult.ttfb_ms} ms</div>
                        </div>
                        <div style="background: #f1f5f9; padding: 16px; border-radius: 12px; text-align: center;">
                            <div style="font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase;">SSL Handshake</div>
                            <div style="font-size: 24px; font-weight: 800; color: #10b981; margin-top: 4px;">{$speedResult.ssl_time_ms} ms</div>
                        </div>
                        <div style="background: #f1f5f9; padding: 16px; border-radius: 12px; text-align: center;">
                            <div style="font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase;">DNS Lookup</div>
                            <div style="font-size: 24px; font-weight: 800; color: #f59e0b; margin-top: 4px;">{$speedResult.dns_time_ms} ms</div>
                        </div>
                    </div>

                    <div class="waterfall-box">
                        <h4 style="font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 18px;">
                            <i class="fas fa-stream text-primary"></i> Request Latency Breakdown
                        </h4>

                        <div class="wf-row">
                            <div class="wf-meta">
                                <span><i class="fas fa-globe text-warning"></i> DNS Lookup</span>
                                <span>{$speedResult.dns_time_ms} ms</span>
                            </div>
                            <div class="wf-bar-track">
                                <div class="wf-bar-fill" style="width: {if $speedResult.total_time_ms > 0}{math equation="(x/y)*100" x=$speedResult.dns_time_ms y=$speedResult.total_time_ms format="%.1f"}%{else}0%{/if}; background: #f59e0b;"></div>
                            </div>
                        </div>

                        <div class="wf-row">
                            <div class="wf-meta">
                                <span><i class="fas fa-plug text-info"></i> TCP Connection</span>
                                <span>{$speedResult.connect_time_ms} ms</span>
                            </div>
                            <div class="wf-bar-track">
                                <div class="wf-bar-fill" style="width: {if $speedResult.total_time_ms > 0}{math equation="(x/y)*100" x=$speedResult.connect_time_ms y=$speedResult.total_time_ms format="%.1f"}%{else}0%{/if}; background: #06b6d4;"></div>
                            </div>
                        </div>

                        <div class="wf-row">
                            <div class="wf-meta">
                                <span><i class="fas fa-shield-alt text-success"></i> SSL Handshake</span>
                                <span>{$speedResult.ssl_time_ms} ms</span>
                            </div>
                            <div class="wf-bar-track">
                                <div class="wf-bar-fill" style="width: {if $speedResult.total_time_ms > 0}{math equation="(x/y)*100" x=$speedResult.ssl_time_ms y=$speedResult.total_time_ms format="%.1f"}%{else}0%{/if}; background: #10b981;"></div>
                            </div>
                        </div>

                        <div class="wf-row">
                            <div class="wf-meta">
                                <span><i class="fas fa-server text-primary"></i> Server Processing (TTFB)</span>
                                <span>{$speedResult.ttfb_ms} ms</span>
                            </div>
                            <div class="wf-bar-track">
                                <div class="wf-bar-fill" style="width: {if $speedResult.total_time_ms > 0}{math equation="(x/y)*100" x=$speedResult.ttfb_ms y=$speedResult.total_time_ms format="%.1f"}%{else}0%{/if}; background: #3b82f6;"></div>
                            </div>
                        </div>

                        <div class="wf-row">
                            <div class="wf-meta">
                                <span><i class="fas fa-download text-secondary"></i> Content Download</span>
                                <span>{$speedResult.download_time_ms} ms</span>
                            </div>
                            <div class="wf-bar-track">
                                <div class="wf-bar-fill" style="width: {if $speedResult.total_time_ms > 0}{math equation="(x/y)*100" x=$speedResult.download_time_ms y=$speedResult.total_time_ms format="%.1f"}%{else}0%{/if}; background: #8b5cf6;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            {/if}
        {/if}
    </div>
</div>

<script>
function handleSpeedTest(e) {
    e.preventDefault();
    var url = document.getElementById('speedUrlInput').value.trim();
    if (!url) return;

    var btn = document.getElementById('speedSubmitBtn');
    var origHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Testing Speed...';

    var container = document.getElementById('speedResultContainer');
    container.innerHTML = '<div style="text-align:center; padding:50px 20px;"><i class="fas fa-spinner fa-spin fa-3x text-success"></i><div class="mt-3 font-weight-bold text-dark" style="font-size:17px;">Testing response times and TTFB...</div><div class="text-muted mt-1" style="font-size:13px;">Establishing connection and analyzing performance waterfall</div></div>';

    fetch('speed-test.php?ajax=1&url=' + encodeURIComponent(url))
    .then(function(r) { return r.json(); })
    .then(function(data) {
        btn.disabled = false;
        btn.innerHTML = origHtml;

        if (data.status === 'fail') {
            container.innerHTML = '<div class="alert alert-danger" style="border-radius:12px; font-weight:600;"><i class="fas fa-exclamation-circle"></i> ' + (data.error || 'Failed to benchmark speed.') + '</div>';
            return;
        }

        var total = data.total_time_ms > 0 ? data.total_time_ms : 1;
        var pDns = Math.round((data.dns_time_ms / total) * 100);
        var pConn = Math.round((data.connect_time_ms / total) * 100);
        var pSsl = Math.round((data.ssl_time_ms / total) * 100);
        var pTtfb = Math.round((data.ttfb_ms / total) * 100);
        var pDl = Math.round((data.download_time_ms / total) * 100);

        var html = '<div class="speed-score-card">' +
            '<div class="score-circle-wrapper">' +
                '<div class="score-circle" style="background:' + data.rating_color + ';">' +
                    '<span style="font-size:32px; line-height:1;">' + data.score + '</span>' +
                    '<span style="font-size:11px; opacity:0.9; text-transform:uppercase;">SCORE</span>' +
                '</div>' +
                '<div style="flex:1;">' +
                    '<div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">' +
                        '<h2 style="font-size:22px; font-weight:800; color:#0f172a; margin:0;">' + data.target_url + '</h2>' +
                        '<span class="badge" style="background:' + data.rating_color + '; color:#ffffff; border-radius:20px; font-size:12px; padding:4px 12px;">' + data.rating + '</span>' +
                        '<span class="badge badge-secondary" style="border-radius:20px; font-size:12px; padding:4px 10px;">HTTP ' + data.http_code + '</span>' +
                    '</div>' +
                    '<div style="color:#64748b; font-size:14px; margin-top:6px;">' +
                        'Resolved Server IP: <strong>' + data.primary_ip + '</strong> &bull; Size: <strong>' + data.download_kb + ' KB</strong> &bull; Speed: <strong>' + data.speed_kbps + ' Kbps</strong>' +
                    '</div>' +
                '</div>' +
            '</div>' +
            '<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(190px, 1fr)); gap:16px; margin-top:26px;">' +
                '<div style="background:#f1f5f9; padding:16px; border-radius:12px; text-align:center;">' +
                    '<div style="font-size:12px; font-weight:600; color:#64748b; text-transform:uppercase;">Total Load Time</div>' +
                    '<div style="font-size:24px; font-weight:800; color:#0f172a; margin-top:4px;">' + data.total_time_ms + ' ms</div>' +
                '</div>' +
                '<div style="background:#f1f5f9; padding:16px; border-radius:12px; text-align:center;">' +
                    '<div style="font-size:12px; font-weight:600; color:#64748b; text-transform:uppercase;">Time To First Byte (TTFB)</div>' +
                    '<div style="font-size:24px; font-weight:800; color:#2563eb; margin-top:4px;">' + data.ttfb_ms + ' ms</div>' +
                '</div>' +
                '<div style="background:#f1f5f9; padding:16px; border-radius:12px; text-align:center;">' +
                    '<div style="font-size:12px; font-weight:600; color:#64748b; text-transform:uppercase;">SSL Handshake</div>' +
                    '<div style="font-size:24px; font-weight:800; color:#10b981; margin-top:4px;">' + data.ssl_time_ms + ' ms</div>' +
                '</div>' +
                '<div style="background:#f1f5f9; padding:16px; border-radius:12px; text-align:center;">' +
                    '<div style="font-size:12px; font-weight:600; color:#64748b; text-transform:uppercase;">DNS Lookup</div>' +
                    '<div style="font-size:24px; font-weight:800; color:#f59e0b; margin-top:4px;">' + data.dns_time_ms + ' ms</div>' +
                '</div>' +
            '</div>' +
            '<div class="waterfall-box">' +
                '<h4 style="font-size:16px; font-weight:700; color:#0f172a; margin-bottom:18px;"><i class="fas fa-stream text-primary"></i> Request Latency Breakdown</h4>' +
                '<div class="wf-row"><div class="wf-meta"><span><i class="fas fa-globe text-warning"></i> DNS Lookup</span><span>' + data.dns_time_ms + ' ms</span></div><div class="wf-bar-track"><div class="wf-bar-fill" style="width:' + pDns + '%; background:#f59e0b;"></div></div></div>' +
                '<div class="wf-row"><div class="wf-meta"><span><i class="fas fa-plug text-info"></i> TCP Connection</span><span>' + data.connect_time_ms + ' ms</span></div><div class="wf-bar-track"><div class="wf-bar-fill" style="width:' + pConn + '%; background:#06b6d4;"></div></div></div>' +
                '<div class="wf-row"><div class="wf-meta"><span><i class="fas fa-shield-alt text-success"></i> SSL Handshake</span><span>' + data.ssl_time_ms + ' ms</span></div><div class="wf-bar-track"><div class="wf-bar-fill" style="width:' + pSsl + '%; background:#10b981;"></div></div></div>' +
                '<div class="wf-row"><div class="wf-meta"><span><i class="fas fa-server text-primary"></i> Server Processing (TTFB)</span><span>' + data.ttfb_ms + ' ms</span></div><div class="wf-bar-track"><div class="wf-bar-fill" style="width:' + pTtfb + '%; background:#3b82f6;"></div></div></div>' +
                '<div class="wf-row"><div class="wf-meta"><span><i class="fas fa-download text-secondary"></i> Content Download</span><span>' + data.download_time_ms + ' ms</span></div><div class="wf-bar-track"><div class="wf-bar-fill" style="width:' + pDl + '%; background:#8b5cf6;"></div></div></div>' +
            '</div>' +
        '</div>';

        container.innerHTML = html;
    })
    .catch(function() {
        btn.disabled = false;
        btn.innerHTML = origHtml;
        container.innerHTML = '<div class="alert alert-danger" style="border-radius:12px; font-weight:600;"><i class="fas fa-exclamation-circle"></i> Connection error while testing speed. Please check the URL and try again.</div>';
    });
}
</script>
