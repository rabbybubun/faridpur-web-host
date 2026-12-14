{* FARIDPUR FASTYCLOUD - IP LOOKUP TOOL *}

{literal}
<style>
.tool-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #1b5eaf 100%);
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
    background: radial-gradient(circle at 20% 30%, rgba(27, 94, 175, 0.3), transparent 60%),
                radial-gradient(circle at 80% 80%, rgba(37, 99, 235, 0.2), transparent 50%);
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
    color: #93c5fd;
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
.tool-btn-myip {
    background: #f1f5f9;
    color: #1b5eaf;
    border: 1px solid #e2e8f0;
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    margin-right: 6px;
    transition: all 0.2s;
    white-space: nowrap;
}
.tool-btn-myip:hover {
    background: #e2e8f0;
}
.tool-btn-submit {
    background: linear-gradient(135deg, #1b5eaf, #2563eb);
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
    box-shadow: 0 6px 18px rgba(37, 99, 235, 0.4);
    transform: translateY(-1px);
}
.ip-result-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    padding: 30px;
    margin-bottom: 35px;
}
.ip-header-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    padding-bottom: 20px;
    border-bottom: 1px solid #f1f5f9;
    margin-bottom: 25px;
}
.ip-main-address {
    font-size: 26px;
    font-weight: 800;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 12px;
}
.ip-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 18px;
}
.ip-item-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px 18px;
}
.ip-item-label {
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.ip-item-val {
    font-size: 15px;
    font-weight: 700;
    color: #0f172a;
    word-break: break-word;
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
    .tool-btn-myip, .tool-btn-submit {
        width: 100%;
        justify-content: center;
    }
}
</style>
{/literal}

<div class="tool-hero">
    <div class="tool-hero-content">
        <div class="tool-badge">
            <i class="fas fa-network-wired"></i> Network Diagnostics
        </div>
        <h1 class="tool-title">IP Address Lookup &amp; Geolocation</h1>
        <p class="tool-desc">Lookup detailed geographic location, ISP, autonomous system number (ASN), and hostname for any IPv4 or IPv6 address.</p>

        <form method="get" action="ip-lookup.php" id="ipLookupForm" onsubmit="handleIpLookup(event)">
            <div class="tool-search-box">
                <i class="fas fa-search text-muted mr-2"></i>
                <input type="text" name="ip" id="ipQueryInput" class="tool-search-input" placeholder="Enter IP address or domain (e.g. {$userIp} or google.com)" value="{$searchIp|escape}" autocomplete="off" required />
                <button type="button" class="tool-btn-myip" onclick="useMyIp('{$userIp}')">
                    <i class="fas fa-crosshairs"></i> Use My IP
                </button>
                <button type="submit" class="tool-btn-submit" id="ipSubmitBtn">
                    <i class="fas fa-search-location"></i> Lookup IP
                </button>
            </div>
        </form>
    </div>
</div>

<div class="container" style="max-width: 1000px; margin: 0 auto 50px;">
    <div id="ipResultContainer">
        {if $ipResult}
            {if $ipResult.status == 'fail'}
                <div class="alert alert-danger" style="border-radius: 12px; font-weight: 600;">
                    <i class="fas fa-exclamation-circle"></i> {$ipResult.error|default:'Could not resolve details for this IP address.'}
                </div>
            {else}
                <div class="ip-result-card">
                    <div class="ip-header-bar">
                        <div>
                            <div class="ip-item-label"><i class="fas fa-broadcast-tower text-primary"></i> Target IP Address</div>
                            <div class="ip-main-address">
                                <span>{$ipResult.ip}</span>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('{$ipResult.ip}'); alert('Copied IP!');" style="border-radius: 20px; font-size: 12px; padding: 3px 10px;">
                                    <i class="fas fa-copy"></i> Copy
                                </button>
                            </div>
                        </div>
                        <div>
                            <span class="badge badge-success" style="font-size: 13px; padding: 8px 14px; border-radius: 20px;">
                                <i class="fas fa-check-circle"></i> Active &amp; Resolved
                            </span>
                        </div>
                    </div>

                    <div class="ip-grid">
                        <div class="ip-item-box">
                            <div class="ip-item-label"><i class="fas fa-flag"></i> Country &amp; Flag</div>
                            <div class="ip-item-val">
                                {if $ipResult.countryCode && $ipResult.countryCode != 'UN'}
                                    <img src="https://flagcdn.com/w40/{$ipResult.countryCode|lower}.png" width="22" height="15" alt="Flag" style="border-radius: 2px; vertical-align: middle; margin-right: 6px;" />
                                {/if}
                                {$ipResult.country} ({$ipResult.countryCode})
                            </div>
                        </div>
                        <div class="ip-item-box">
                            <div class="ip-item-label"><i class="fas fa-map-marker-alt"></i> City / Region</div>
                            <div class="ip-item-val">{$ipResult.city}, {$ipResult.region}</div>
                        </div>
                        <div class="ip-item-box">
                            <div class="ip-item-label"><i class="fas fa-server"></i> Internet Service Provider (ISP)</div>
                            <div class="ip-item-val">{$ipResult.isp}</div>
                        </div>
                        <div class="ip-item-box">
                            <div class="ip-item-label"><i class="fas fa-building"></i> Organization</div>
                            <div class="ip-item-val">{$ipResult.org}</div>
                        </div>
                        <div class="ip-item-box">
                            <div class="ip-item-label"><i class="fas fa-sitemap"></i> Autonomous System (ASN)</div>
                            <div class="ip-item-val">{$ipResult.as}</div>
                        </div>
                        <div class="ip-item-box">
                            <div class="ip-item-label"><i class="fas fa-globe"></i> Hostname (Reverse DNS)</div>
                            <div class="ip-item-val">{$ipResult.reverse}</div>
                        </div>
                        <div class="ip-item-box">
                            <div class="ip-item-label"><i class="fas fa-compass"></i> Coordinates (Lat / Long)</div>
                            <div class="ip-item-val">
                                {$ipResult.lat}, {$ipResult.lon}
                                {if $ipResult.lat != 0}
                                    <a href="https://www.google.com/maps?q={$ipResult.lat},{$ipResult.lon}" target="_blank" style="margin-left: 6px; font-size: 12px; color: #1b5eaf;">
                                        <i class="fas fa-external-link-alt"></i> Map
                                    </a>
                                {/if}
                            </div>
                        </div>
                        <div class="ip-item-box">
                            <div class="ip-item-label"><i class="fas fa-clock"></i> Timezone / Postal Code</div>
                            <div class="ip-item-val">{$ipResult.timezone} {if $ipResult.zip && $ipResult.zip != 'N/A'}(ZIP: {$ipResult.zip}){/if}</div>
                        </div>
                    </div>
                </div>
            {/if}
        {/if}
    </div>
</div>

<script>
function useMyIp(ip) {
    document.getElementById('ipQueryInput').value = ip;
    document.getElementById('ipLookupForm').dispatchEvent(new Event('submit'));
}

function handleIpLookup(e) {
    e.preventDefault();
    var ip = document.getElementById('ipQueryInput').value.trim();
    if (!ip) return;

    var btn = document.getElementById('ipSubmitBtn');
    var origHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Querying...';

    var container = document.getElementById('ipResultContainer');
    container.innerHTML = '<div style="text-align:center; padding:40px;"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i><div class="mt-2 text-muted font-weight-bold">Fetching live IP network data...</div></div>';

    fetch('ip-lookup.php?ajax=1&ip=' + encodeURIComponent(ip))
    .then(function(r) { return r.json(); })
    .then(function(data) {
        btn.disabled = false;
        btn.innerHTML = origHtml;

        if (data.status === 'fail') {
            container.innerHTML = '<div class="alert alert-danger" style="border-radius:12px; font-weight:600;"><i class="fas fa-exclamation-circle"></i> ' + (data.error || 'Failed to lookup IP.') + '</div>';
            return;
        }

        var flagHtml = (data.countryCode && data.countryCode !== 'UN') ? '<img src="https://flagcdn.com/w40/' + data.countryCode.toLowerCase() + '.png" width="22" height="15" alt="Flag" style="border-radius: 2px; vertical-align: middle; margin-right: 6px;" />' : '';
        var mapLink = data.lat !== 0 ? '<a href="https://www.google.com/maps?q=' + data.lat + ',' + data.lon + '" target="_blank" style="margin-left:6px; font-size:12px; color:#1b5eaf;"><i class="fas fa-external-link-alt"></i> Map</a>' : '';

        var html = '<div class="ip-result-card">' +
            '<div class="ip-header-bar">' +
                '<div>' +
                    '<div class="ip-item-label"><i class="fas fa-broadcast-tower text-primary"></i> Target IP Address</div>' +
                    '<div class="ip-main-address">' +
                        '<span>' + data.ip + '</span>' +
                        '<button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText(\'' + data.ip + '\'); alert(\'Copied IP!\');" style="border-radius: 20px; font-size: 12px; padding: 3px 10px;"><i class="fas fa-copy"></i> Copy</button>' +
                    '</div>' +
                '</div>' +
                '<div><span class="badge badge-success" style="font-size: 13px; padding: 8px 14px; border-radius: 20px;"><i class="fas fa-check-circle"></i> Active &amp; Resolved</span></div>' +
            '</div>' +
            '<div class="ip-grid">' +
                '<div class="ip-item-box"><div class="ip-item-label"><i class="fas fa-flag"></i> Country &amp; Flag</div><div class="ip-item-val">' + flagHtml + data.country + ' (' + data.countryCode + ')</div></div>' +
                '<div class="ip-item-box"><div class="ip-item-label"><i class="fas fa-map-marker-alt"></i> City / Region</div><div class="ip-item-val">' + data.city + ', ' + data.region + '</div></div>' +
                '<div class="ip-item-box"><div class="ip-item-label"><i class="fas fa-server"></i> Internet Service Provider (ISP)</div><div class="ip-item-val">' + data.isp + '</div></div>' +
                '<div class="ip-item-box"><div class="ip-item-label"><i class="fas fa-building"></i> Organization</div><div class="ip-item-val">' + data.org + '</div></div>' +
                '<div class="ip-item-box"><div class="ip-item-label"><i class="fas fa-sitemap"></i> Autonomous System (ASN)</div><div class="ip-item-val">' + data.as + '</div></div>' +
                '<div class="ip-item-box"><div class="ip-item-label"><i class="fas fa-globe"></i> Hostname (Reverse DNS)</div><div class="ip-item-val">' + data.reverse + '</div></div>' +
                '<div class="ip-item-box"><div class="ip-item-label"><i class="fas fa-compass"></i> Coordinates (Lat / Long)</div><div class="ip-item-val">' + data.lat + ', ' + data.lon + mapLink + '</div></div>' +
                '<div class="ip-item-box"><div class="ip-item-label"><i class="fas fa-clock"></i> Timezone / Postal Code</div><div class="ip-item-val">' + data.timezone + ' (ZIP: ' + data.zip + ')</div></div>' +
            '</div>' +
        '</div>';

        container.innerHTML = html;
    })
    .catch(function() {
        btn.disabled = false;
        btn.innerHTML = origHtml;
        container.innerHTML = '<div class="alert alert-danger" style="border-radius:12px; font-weight:600;"><i class="fas fa-exclamation-circle"></i> Connection error while querying IP data. Please try again.</div>';
    });
}
</script>
