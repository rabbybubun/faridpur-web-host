{* FARIDPUR FASTYCLOUD - PING TEST TOOL *}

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
                radial-gradient(circle at 80% 80%, rgba(56, 189, 248, 0.2), transparent 50%);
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
    color: #7dd3fc;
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
    background: linear-gradient(135deg, #0284c7, #0ea5e9);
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
    box-shadow: 0 6px 18px rgba(14, 165, 233, 0.4);
    transform: translateY(-1px);
}
.ping-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    padding: 30px;
    margin-bottom: 30px;
}
.terminal-box {
    background: #0f172a;
    color: #38bdf8;
    border-radius: 12px;
    padding: 20px 24px;
    font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    font-size: 13.5px;
    line-height: 1.7;
    margin-top: 24px;
    box-shadow: inset 0 2px 8px rgba(0, 0, 0, 0.4);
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
}
</style>
{/literal}

<div class="tool-hero">
    <div class="tool-hero-content">
        <div class="tool-badge">
            <i class="fas fa-satellite-dish"></i> Network Diagnostics
        </div>
        <h1 class="tool-title">Online Ping &amp; Latency Test</h1>
        <p class="tool-desc">Test server reachability, packet loss rate, and round-trip latency (RTT) from our high-speed global edge network.</p>

        <form method="get" action="ping-test.php" id="pingForm" onsubmit="handlePingTest(event)">
            <div class="tool-search-box">
                <i class="fas fa-server text-muted mr-2"></i>
                <input type="text" name="host" id="pingHostInput" class="tool-search-input" placeholder="Enter IP or hostname (e.g. 8.8.8.8, 1.1.1.1, or google.com)" value="{$targetHost|escape}" autocomplete="off" required />
                <button type="submit" class="tool-btn-submit" id="pingSubmitBtn">
                    <i class="fas fa-paper-plane"></i> Send Ping
                </button>
            </div>
        </form>
    </div>
</div>

<div class="container" style="max-width: 1000px; margin: 0 auto 50px;">
    <div id="pingResultContainer">
        {if $pingResult}
            {if $pingResult.status == 'fail'}
                <div class="alert alert-danger" style="border-radius: 12px; font-weight: 600;">
                    <i class="fas fa-exclamation-circle"></i> {$pingResult.error}
                </div>
            {else}
                <div class="ping-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; padding-bottom: 20px; border-bottom: 1px solid #f1f5f9;">
                        <div>
                            <div style="font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase;">Target Host &amp; Destination IP</div>
                            <div style="font-size: 22px; font-weight: 800; color: #0f172a; margin-top: 2px;">
                                {$pingResult.target} <span style="font-size: 16px; font-weight: 600; color: #64748b;">({$pingResult.resolved_ip})</span>
                            </div>
                        </div>
                        <div>
                            <span class="badge" style="background: {$pingResult.quality_color}; color: #ffffff; border-radius: 20px; font-size: 13px; padding: 6px 14px;">
                                <i class="fas fa-check-circle"></i> Quality: {$pingResult.quality}
                            </span>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-top: 24px;">
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; text-align: center;">
                            <div style="font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase;">Average Latency</div>
                            <div style="font-size: 24px; font-weight: 800; color: #0284c7; margin-top: 4px;">{$pingResult.avg_ms} ms</div>
                        </div>
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; text-align: center;">
                            <div style="font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase;">Min / Max RTT</div>
                            <div style="font-size: 20px; font-weight: 800; color: #0f172a; margin-top: 4px;">{$pingResult.min_ms} / {$pingResult.max_ms} ms</div>
                        </div>
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; text-align: center;">
                            <div style="font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase;">Packet Loss</div>
                            <div style="font-size: 24px; font-weight: 800; color: {if $pingResult.loss_rate == 0}#10b981{else}#ef4444{/if}; margin-top: 4px;">{$pingResult.loss_rate}%</div>
                        </div>
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; text-align: center;">
                            <div style="font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase;">Jitter Variation</div>
                            <div style="font-size: 24px; font-weight: 800; color: #8b5cf6; margin-top: 4px;">{$pingResult.jitter_ms} ms</div>
                        </div>
                    </div>

                    <div class="terminal-box">
                        <div style="color: #94a3b8; margin-bottom: 8px;">
                            # ping -c 4 {$pingResult.target} [{$pingResult.resolved_ip}]
                        </div>
                        {foreach from=$pingResult.logs item=log}
                            {if $log.status == 'success'}
                                <div style="color: #38bdf8;">
                                    64 bytes from {$log.ip}: icmp_seq={$log.seq} time={$log.time_ms} ms
                                </div>
                            {else}
                                <div style="color: #f87171;">
                                    Request timeout for icmp_seq {$log.seq}
                                </div>
                            {/if}
                        {/foreach}
                        <div style="color: #94a3b8; margin-top: 10px; padding-top: 8px; border-top: 1px dashed rgba(255, 255, 255, 0.2);">
                            --- {$pingResult.target} ping statistics ---<br />
                            {$pingResult.sent} packets transmitted, {$pingResult.received} received, {$pingResult.loss_rate}% packet loss<br />
                            rtt min/avg/max/mdev = {$pingResult.min_ms}/{$pingResult.avg_ms}/{$pingResult.max_ms}/{$pingResult.jitter_ms} ms
                        </div>
                    </div>
                </div>
            {/if}
        {/if}
    </div>
</div>

<script>
function handlePingTest(e) {
    e.preventDefault();
    var host = document.getElementById('pingHostInput').value.trim();
    if (!host) return;

    var btn = document.getElementById('pingSubmitBtn');
    var origHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Pinging...';

    var container = document.getElementById('pingResultContainer');
    container.innerHTML = '<div style="text-align:center; padding:50px 20px;"><i class="fas fa-spinner fa-spin fa-3x text-info"></i><div class="mt-3 font-weight-bold text-dark" style="font-size:17px;">Transmitting ICMP/TCP probe packets...</div><div class="text-muted mt-1" style="font-size:13px;">Analyzing latency, packet arrival, and jitter metrics</div></div>';

    fetch('ping-test.php?ajax=1&host=' + encodeURIComponent(host))
    .then(function(r) { return r.json(); })
    .then(function(data) {
        btn.disabled = false;
        btn.innerHTML = origHtml;

        if (data.status === 'fail') {
            container.innerHTML = '<div class="alert alert-danger" style="border-radius:12px; font-weight:600;"><i class="fas fa-exclamation-circle"></i> ' + (data.error || 'Failed to ping host.') + '</div>';
            return;
        }

        var lossColor = data.loss_rate === 0 ? '#10b981' : '#ef4444';
        var logLines = '';
        data.logs.forEach(function(l) {
            if (l.status === 'success') {
                logLines += '<div style="color:#38bdf8;">64 bytes from ' + l.ip + ': icmp_seq=' + l.seq + ' time=' + l.time_ms + ' ms</div>';
            } else {
                logLines += '<div style="color:#f87171;">Request timeout for icmp_seq ' + l.seq + '</div>';
            }
        });

        var html = '<div class="ping-card">' +
            '<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px; padding-bottom:20px; border-bottom:1px solid #f1f5f9;">' +
                '<div>' +
                    '<div style="font-size:12px; font-weight:600; color:#64748b; text-transform:uppercase;">Target Host &amp; Destination IP</div>' +
                    '<div style="font-size:22px; font-weight:800; color:#0f172a; margin-top:2px;">' + data.target + ' <span style="font-size:16px; font-weight:600; color:#64748b;">(' + data.resolved_ip + ')</span></div>' +
                '</div>' +
                '<div><span class="badge" style="background:' + data.quality_color + '; color:#ffffff; border-radius:20px; font-size:13px; padding:6px 14px;"><i class="fas fa-check-circle"></i> Quality: ' + data.quality + '</span></div>' +
            '</div>' +
            '<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:16px; margin-top:24px;">' +
                '<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:16px; text-align:center;">' +
                    '<div style="font-size:12px; font-weight:600; color:#64748b; text-transform:uppercase;">Average Latency</div>' +
                    '<div style="font-size:24px; font-weight:800; color:#0284c7; margin-top:4px;">' + data.avg_ms + ' ms</div>' +
                '</div>' +
                '<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:16px; text-align:center;">' +
                    '<div style="font-size:12px; font-weight:600; color:#64748b; text-transform:uppercase;">Min / Max RTT</div>' +
                    '<div style="font-size:20px; font-weight:800; color:#0f172a; margin-top:4px;">' + data.min_ms + ' / ' + data.max_ms + ' ms</div>' +
                '</div>' +
                '<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:16px; text-align:center;">' +
                    '<div style="font-size:12px; font-weight:600; color:#64748b; text-transform:uppercase;">Packet Loss</div>' +
                    '<div style="font-size:24px; font-weight:800; color:' + lossColor + '; margin-top:4px;">' + data.loss_rate + '%</div>' +
                '</div>' +
                '<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:16px; text-align:center;">' +
                    '<div style="font-size:12px; font-weight:600; color:#64748b; text-transform:uppercase;">Jitter Variation</div>' +
                    '<div style="font-size:24px; font-weight:800; color:#8b5cf6; margin-top:4px;">' + data.jitter_ms + ' ms</div>' +
                '</div>' +
            '</div>' +
            '<div class="terminal-box">' +
                '<div style="color:#94a3b8; margin-bottom:8px;"># ping -c 4 ' + data.target + ' [' + data.resolved_ip + ']</div>' +
                logLines +
                '<div style="color:#94a3b8; margin-top:10px; padding-top:8px; border-top:1px dashed rgba(255,255,255,0.2);">' +
                    '--- ' + data.target + ' ping statistics ---<br />' +
                    data.sent + ' packets transmitted, ' + data.received + ' received, ' + data.loss_rate + '% packet loss<br />' +
                    'rtt min/avg/max/mdev = ' + data.min_ms + '/' + data.avg_ms + '/' + data.max_ms + '/' + data.jitter_ms + ' ms' +
                '</div>' +
            '</div>' +
        '</div>';

        container.innerHTML = html;
    })
    .catch(function() {
        btn.disabled = false;
        btn.innerHTML = origHtml;
        container.innerHTML = '<div class="alert alert-danger" style="border-radius:12px; font-weight:600;"><i class="fas fa-exclamation-circle"></i> Connection error while pinging. Please verify the host and try again.</div>';
    });
}
</script>
