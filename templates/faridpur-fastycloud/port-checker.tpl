{* FARIDPUR FASTYCLOUD - ONLINE PORT CHECKER & SCANNER TOOL *}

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
    line-height: 1.6;
}
.tool-search-box {
    background: #ffffff;
    border-radius: 50px;
    padding: 6px 8px 6px 20px;
    display: flex;
    align-items: center;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    max-width: 660px;
    margin: 0 auto;
    gap: 8px;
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
.tool-port-input {
    width: 90px;
    border: 1px solid #cbd5e1;
    border-radius: 30px;
    padding: 8px 12px;
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
    text-align: center;
    outline: none;
    background: #f8fafc;
}
.tool-search-btn {
    background: linear-gradient(135deg, #4f46e5, #4338ca);
    color: #ffffff;
    border: none;
    border-radius: 50px;
    padding: 12px 26px;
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

/* Ports Table */
.ports-table-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 30px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.03);
}
.ports-table {
    width: 100%;
    border-collapse: collapse;
}
.ports-table th {
    background: #f8fafc;
    padding: 14px 20px;
    font-size: 13px;
    font-weight: 700;
    color: #475569;
    border-bottom: 1px solid #e2e8f0;
}
.ports-table td {
    padding: 16px 20px;
    font-size: 14px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}
.port-status-pill {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.port-status-pill.open { background: #dcfce7; color: #15803d; }
.port-status-pill.closed { background: #fee2e2; color: #b91c1c; }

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
  "name": "Faridpur Web Host Online Port Checker & Scanner",
  "operatingSystem": "All",
  "applicationCategory": "UtilitiesApplication, NetworkApplication",
  "description": "Free online port checker testing open TCP ports (80, 443, 21, 22, 25, 3306, 2083) and custom ports for any server or IP."
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is an open port on a server?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "An open port is a network communication endpoint configured to accept inbound connections for a specific application service, such as port 80 for HTTP web traffic or port 22 for SSH remote management."
      }
    },
    {
      "@type": "Question",
      "name": "Why are some server ports closed or filtered?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Server firewalls (such as CSF or iptables) intentionally block unused or sensitive ports to prevent unauthorized access, brute-force attacks, and network vulnerability exploitation."
      }
    }
  ]
}
</script>

<div class="tool-hero">
    <div class="tool-hero-content">
        <div class="tool-badge">
            <i class="fas fa-door-open"></i> TCP Port Scanner &amp; Reachability
        </div>
        <h1 class="tool-title">Online Port Checker</h1>
        <p class="tool-desc">Test open ports, verify service reachability (HTTP, HTTPS, SSH, FTP, MySQL, cPanel), or inspect custom port numbers for any IP address or domain.</p>

        <form method="get" action="port-checker.php" class="tool-search-box">
            <input type="text" name="host" class="tool-search-input" placeholder="Domain or IP (e.g. faridpurwebhost.com)..." value="{$searchedHost}" required autocomplete="off" />
            <input type="number" name="port" class="tool-port-input" value="{$customPort}" min="1" max="65535" title="Port number" />
            <button type="submit" class="tool-search-btn">
                <i class="fas fa-search"></i> Check Port
            </button>
        </form>
        <div class="mt-3">
            <a href="port-checker.php?host={$searchedHost}&scan_all=1" class="btn btn-sm btn-outline-light font-weight-bold" style="border-radius: 20px; padding: 4px 14px; font-size: 12px;">
                <i class="fas fa-list-ul mr-1"></i> Scan All 10 Common Server Ports
            </a>
        </div>
    </div>
</div>

<div class="container" style="max-width: 1060px; margin: 0 auto 60px;">
    {if $error}
        <div class="alert alert-danger" style="border-radius: 12px; font-weight: 600;">
            <i class="fas fa-exclamation-circle mr-2"></i> {$error}
        </div>
    {/if}

    {if $portResults}
        <!-- Scan Target Banner -->
        <div class="d-flex align-items-center justify-content-between p-4 mb-4 bg-white" style="border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 4px 16px rgba(0,0,0,0.03);">
            <div>
                <span class="text-muted small font-weight-bold uppercase">TARGET HOST &amp; IP</span>
                <h4 class="font-weight-bold text-dark mb-0">{$searchedHost} <code class="ml-2">({$resolvedIp})</code></h4>
            </div>
            <div>
                <span class="badge badge-primary p-2 font-weight-bold" style="font-size: 13px; border-radius: 20px;">
                    {count($portResults)} Port(s) Scanned
                </span>
            </div>
        </div>

        <!-- Ports Results Table -->
        <div class="ports-table-card">
            <div class="table-responsive">
                <table class="ports-table">
                    <thead>
                        <tr>
                            <th>PORT NUMBER</th>
                            <th>SERVICE / PROTOCOL</th>
                            <th>APPLICATION USE</th>
                            <th>STATUS</th>
                            <th style="text-align: right;">LATENCY</th>
                        </tr>
                    </thead>
                    <tbody>
                        {foreach from=$portResults item=p}
                            <tr>
                                <td><strong class="text-dark" style="font-size: 15px;">Port {$p.port}</strong></td>
                                <td><span class="badge badge-light font-weight-bold">{$p.service}</span></td>
                                <td><span class="small text-muted">{$p.desc}</span></td>
                                <td>
                                    {if $p.isOpen}
                                        <span class="port-status-pill open"><i class="fas fa-check-circle"></i> Open</span>
                                    {else}
                                        <span class="port-status-pill closed"><i class="fas fa-times-circle"></i> Closed / Filtered</span>
                                    {/if}
                                </td>
                                <td style="text-align: right;">
                                    <span class="badge badge-light font-weight-bold">{$p.latency} ms</span>
                                </td>
                            </tr>
                        {/foreach}
                    </tbody>
                </table>
            </div>
        </div>
    {/if}

    <!-- Rich SEO Content -->
    <div class="tool-seo-box">
        <h2>Why Regular Port Scanning &amp; Service Verification Is Crucial</h2>
        <p>A port scanner inspects which network communication channels on a remote computer or server are open and actively listening for connections. System administrators use port scanners to confirm that essential web, email, and database services are operating correctly, and to ensure that sensitive admin interfaces remain shielded behind firewalls.</p>

        <h3>Faridpur Web Host Security Hardening</h3>
        <p>Faridpur Web Host servers deploy proactive firewall intrusion prevention (ModSecurity, Imunify360, CSF) to automatically detect and block malicious port sweeps, safeguarding your hosting account against automated vulnerability probes.</p>
    </div>
</div>
