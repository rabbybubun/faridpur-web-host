{* Visual Traceroute & Network Hop Diagnostic Tool Template *}

{literal}
<style>
.traceroute-container {
    max-width: 1140px;
    margin: 0 auto;
    padding: 20px 15px 60px;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}
.traceroute-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 60%, #1b5eaf 100%);
    border-radius: 18px;
    padding: 45px 30px;
    color: #ffffff;
    text-align: center;
    margin-bottom: 35px;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.15);
    position: relative;
    overflow: hidden;
}
.traceroute-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 6px 16px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 700;
    color: #93c5fd;
    margin-bottom: 15px;
}
.traceroute-title {
    font-size: 34px;
    font-weight: 800;
    margin-bottom: 12px;
    letter-spacing: -0.5px;
    color: #ffffff !important;
}
.traceroute-subtitle {
    font-size: 15.5px;
    color: #cbd5e1;
    max-width: 720px;
    margin: 0 auto 25px;
    line-height: 1.6;
}
.traceroute-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
}
.trace-summary-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}
.trace-metric-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px 20px;
    text-align: center;
}
.trace-metric-val {
    font-size: 24px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 4px;
}
.trace-metric-label {
    font-size: 12.5px;
    color: #64748b;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.trace-table-wrap {
    overflow-x: auto;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
}
.trace-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
    text-align: left;
}
.trace-table th {
    background: #f8fafc;
    color: #475569;
    font-weight: 700;
    padding: 12px 16px;
    border-bottom: 2px solid #e2e8f0;
}
.trace-table td {
    padding: 12px 16px;
    border-bottom: 1px solid #f1f5f9;
    color: #1e293b;
    vertical-align: middle;
}
.trace-table tr:hover td {
    background: #f8fafc;
}
.hop-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #1b5eaf;
    color: #ffffff;
    font-weight: 700;
    font-size: 12px;
}
.hop-dest {
    background: #16a34a !important;
}
.hop-timeout {
    background: #94a3b8 !important;
}
.rtt-badge {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 6px;
    font-weight: 700;
    font-size: 12px;
    background: #dbeafe;
    color: #1e40af;
}
.rtt-timeout {
    background: #fee2e2;
    color: #b91c1c;
}
</style>
{/literal}

<div class="traceroute-container">
    <!-- Hero Banner -->
    <div class="traceroute-hero">
        <div class="traceroute-badge"><i class="fas fa-route"></i> Network Diagnostics</div>
        <h1 class="traceroute-title">Visual Traceroute & Hop Analysis</h1>
        <p class="traceroute-subtitle">Trace network hops, analyze latency, and diagnose routing bottlenecks between our cloud nodes and your server or website.</p>

        <form method="GET" action="traceroute.php" class="form-inline justify-content-center" style="max-width: 620px; margin: 0 auto; display: flex; gap: 10px;">
            <div style="flex: 1; position: relative;">
                <input type="text" name="host" class="form-control" style="width: 100%; height: 50px; border-radius: 8px; padding: 0 16px; font-size: 15px; border: 1px solid #cbd5e1;" placeholder="Enter domain or IP (e.g. google.com or 1.1.1.1)" value="{$searchedHost}" required>
            </div>
            <button type="submit" class="btn btn-primary" style="height: 50px; padding: 0 28px; border-radius: 8px; font-weight: 700; font-size: 15px; background: #16a34a; border-color: #16a34a;">
                <i class="fas fa-search"></i> Trace Route
            </button>
        </form>
    </div>

    {if $traceResult}
        {if $traceResult.status == 'fail'}
            <div class="alert alert-danger" style="border-radius: 12px; padding: 18px 24px; font-size: 14.5px;">
                <i class="fas fa-exclamation-triangle"></i> <strong>Trace Error:</strong> {$traceResult.error}
            </div>
        {else}
            <!-- Metrics Summary -->
            <div class="trace-summary-grid">
                <div class="trace-metric-box">
                    <div class="trace-metric-val">{$traceResult.target}</div>
                    <div class="trace-metric-label">Destination Host</div>
                </div>
                <div class="trace-metric-box">
                    <div class="trace-metric-val" style="color: #1b5eaf;">{$traceResult.ip}</div>
                    <div class="trace-metric-label">Target IP Address</div>
                </div>
                <div class="trace-metric-box">
                    <div class="trace-metric-val" style="color: #16a34a;">{$traceResult.totalHops}</div>
                    <div class="trace-metric-label">Total Network Hops</div>
                </div>
                <div class="trace-metric-box">
                    <div class="trace-metric-val" style="color: #7c3aed;">{$traceResult.avgLatency} ms</div>
                    <div class="trace-metric-label">Average RTT Latency</div>
                </div>
            </div>

            <!-- Trace Hops Table -->
            <div class="traceroute-card">
                <h3 style="font-size: 18px; font-weight: 800; color: #0f172a; margin-bottom: 18px;">
                    <i class="fas fa-stream" style="color: #1b5eaf;"></i> Network Path & Hop Details
                </h3>
                <div class="trace-table-wrap">
                    <table class="trace-table">
                        <thead>
                            <tr>
                                <th style="width: 70px;">Hop</th>
                                <th>Hostname / PTR</th>
                                <th>IP Address</th>
                                <th>Location</th>
                                <th>Network / ASN</th>
                                <th style="text-align: right;">RTT Latency</th>
                            </tr>
                        </thead>
                        <tbody>
                            {foreach from=$traceResult.hops item=hop}
                            <tr>
                                <td>
                                    <span class="hop-badge {if $hop.destination}hop-dest{elseif $hop.status == 'timeout'}hop-timeout{/if}">
                                        {$hop.hop}
                                    </span>
                                </td>
                                <td>
                                    <strong>{$hop.host}</strong>
                                    {if $hop.destination}<span class="badge badge-success" style="background:#16a34a; color:#fff; font-size:10px; margin-left:6px;">Target</span>{/if}
                                </td>
                                <td><code>{$hop.ip}</code></td>
                                <td><i class="fas fa-map-marker-alt" style="color: #94a3b8; margin-right: 4px;"></i> {$hop.location|default:'Backbone'}</td>
                                <td><span style="font-size: 12px; color: #64748b;">{$hop.as|default:'Transit'}</span></td>
                                <td style="text-align: right;">
                                    <span class="rtt-badge {if $hop.rtt == '*'}rtt-timeout{/if}">
                                        {$hop.rtt}
                                    </span>
                                </td>
                            </tr>
                            {/foreach}
                        </tbody>
                    </table>
                </div>
            </div>
        {/if}
    {/if}

    <!-- Rich SEO & Informational Section -->
    <div class="traceroute-card" style="margin-top: 35px;">
        <h2 style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 14px;">What is Traceroute and How Does It Work?</h2>
        <p style="color: #475569; line-height: 1.7; font-size: 14.5px;">
            Traceroute is a vital network diagnostic utility that displays the path (the sequence of routers and network hops) taken by packets across an IP network to reach a target server or domain. By tracking the Round Trip Time (RTT) to each intermediate router, traceroute isolates where network slowdowns, packet loss, or routing misconfigurations are occurring.
        </p>
        
        <h3 style="font-size: 18px; font-weight: 700; color: #0f172a; margin-top: 24px; margin-bottom: 12px;">Frequently Asked Questions (FAQ)</h3>
        <div style="border-top: 1px solid #e2e8f0; padding-top: 15px;">
            <h4 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 6px;">Why do some hops show "*" or Request Timed Out?</h4>
            <p style="color: #64748b; font-size: 13.5px; line-height: 1.6;">
                Many backbone routers and firewalls are configured to drop or deprioritize ICMP Time Exceeded packets to conserve CPU cycles or for security reasons. As long as subsequent hops and the final destination respond normally, timeout asterisks on intermediate hops do not indicate packet loss or network failure.
            </p>
            <h4 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-top: 16px; margin-bottom: 6px;">How does BDIX peering optimize traceroute in Bangladesh?</h4>
            <p style="color: #64748b; font-size: 13.5px; line-height: 1.6;">
                Faridpur Web Host connects directly to the Bangladesh Internet Exchange (BDIX). Traffic routed between local Bangladeshi ISPs traverses direct fiber hops with 1-5ms latency, avoiding high-latency international submarine transit paths.
            </p>
        </div>
    </div>
</div>

<!-- Structured Data for SEO & AI Assistants -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Visual Traceroute & Network Hop Diagnostic Tool",
  "url": "https://faridpurwebhost.com/traceroute.php",
  "description": "Free online traceroute diagnostic utility to inspect network hops, BGP routing, and RTT packet latency across international and BDIX networks.",
  "applicationCategory": "NetworkingApplication",
  "operatingSystem": "All",
  "offers": {
    "@type": "Offer",
    "price": "0",
    "priceCurrency": "USD"
  }
}
</script>
