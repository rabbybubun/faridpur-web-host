{* FARIDPUR FASTYCLOUD - DOMAIN WHOIS LOOKUP PAGE *}

{literal}
<style>
.whois-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f766e 100%);
    padding: 60px 20px 70px;
    text-align: center;
    color: #ffffff;
    border-radius: 18px;
    margin-bottom: 40px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.15);
}

.whois-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 20% 30%, rgba(20, 184, 166, 0.25), transparent 60%),
                radial-gradient(circle at 80% 80%, rgba(59, 130, 246, 0.2), transparent 50%);
    pointer-events: none;
}

.whois-hero-content {
    position: relative;
    z-index: 2;
    max-width: 780px;
    margin: 0 auto;
}

.whois-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 6px 16px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    color: #a7f3d0;
    margin-bottom: 16px;
}

.whois-hero h1,
.whois-hero .whois-hero-title {
    font-size: 38px;
    font-weight: 800;
    margin-bottom: 12px;
    line-height: 1.25;
    color: #ffffff !important;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.45);
}

.whois-hero-desc {
    font-size: 15px;
    color: #e2e8f0 !important;
    margin-bottom: 30px;
    line-height: 1.55;
}

.whois-search-form {
    display: flex;
    align-items: center;
    background: #ffffff;
    border-radius: 50px;
    padding: 6px 8px 6px 20px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
    max-width: 660px;
    margin: 0 auto;
    border: 2px solid transparent;
    transition: all 0.3s;
}

.whois-search-form:focus-within {
    border-color: #14b8a6;
    box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.25), 0 15px 35px rgba(0, 0, 0, 0.2);
}

.whois-input-group {
    display: flex;
    align-items: center;
    flex: 1;
    min-width: 0;
}

.whois-input-group .whois-globe-icon {
    color: #94a3b8;
    font-size: 18px;
    margin-right: 10px;
    flex-shrink: 0;
}

.whois-input {
    flex: 1;
    border: none;
    outline: none;
    font-size: 16px;
    color: #1e293b;
    font-weight: 500;
    background: transparent;
    padding: 10px 4px;
    min-width: 0;
}

.whois-btn-submit {
    background: linear-gradient(135deg, #0d9488, #14b8a6);
    color: #ffffff !important;
    border: none;
    padding: 12px 28px;
    border-radius: 40px;
    font-weight: 700;
    font-size: 15px;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    flex-shrink: 0;
}

.whois-btn-submit:hover {
    background: linear-gradient(135deg, #0f766e, #0d9488);
    transform: translateY(-1px);
}

.whois-tld-chips {
    display: flex;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 18px;
}

.whois-chip {
    background: rgba(255, 255, 255, 0.1);
    color: #e2e8f0;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.2s;
    border: 1px solid rgba(255, 255, 255, 0.15);
}

.whois-chip:hover {
    background: rgba(255, 255, 255, 0.22);
    color: #ffffff;
}

/* Result Sections */
.whois-result-container {
    max-width: 960px;
    margin: 0 auto 50px;
}

/* Available Banner */
.whois-available-box {
    background: linear-gradient(135deg, #064e3b 0%, #065f46 100%);
    color: #ffffff;
    border-radius: 16px;
    padding: 35px 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    box-shadow: 0 10px 25px rgba(6, 78, 59, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.15);
}

.whois-available-title {
    font-size: 26px;
    font-weight: 800;
    margin-bottom: 6px;
    color: #a7f3d0;
}

.whois-available-domain {
    font-size: 22px;
    font-weight: 700;
    color: #ffffff;
}

.whois-btn-register {
    background: #a3e635;
    color: #064e3b !important;
    font-size: 16px;
    font-weight: 800;
    padding: 14px 28px;
    border-radius: 40px;
    text-decoration: none;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 4px 15px rgba(163, 230, 53, 0.3);
}

.whois-btn-register:hover {
    background: #bef264;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(163, 230, 53, 0.4);
}

/* Taken Details Cards */
.whois-cards-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 24px;
    margin-bottom: 24px;
}

@media (max-width: 768px) {
    .whois-cards-grid {
        grid-template-columns: 1fr;
    }
}

.whois-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
}

.whois-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 14px;
    border-bottom: 1px solid #f1f5f9;
    margin-bottom: 16px;
}

.whois-card-title {
    font-size: 17px;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
}

.whois-status-pill {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
}

.status-active {
    background: #fee2e2;
    color: #dc2626;
}

.status-available {
    background: #dcfce7;
    color: #16a34a;
}

.whois-info-table {
    width: 100%;
    border-collapse: collapse;
}

.whois-info-table tr {
    border-bottom: 1px solid #f8fafc;
}

.whois-info-table tr:last-child {
    border-bottom: none;
}

.whois-info-table td {
    padding: 10px 6px;
    font-size: 14px;
}

.whois-label {
    color: #64748b;
    font-weight: 600;
    width: 38%;
}

.whois-value {
    color: #0f172a;
    font-weight: 600;
    word-break: break-word;
}

.whois-ns-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.whois-ns-item {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 8px 12px;
    margin-bottom: 8px;
    font-size: 13px;
    font-family: monospace;
    color: #334155;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

/* Raw Whois Terminal */
.whois-raw-box {
    background: #0f172a;
    color: #38bdf8;
    border-radius: 12px;
    padding: 20px;
    font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
    font-size: 13px;
    line-height: 1.6;
    max-height: 380px;
    overflow-y: auto;
    white-space: pre-wrap;
    word-break: break-all;
    border: 1px solid #1e293b;
}

.whois-raw-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.btn-copy-raw {
    background: #1e293b;
    border: 1px solid #334155;
    color: #cbd5e1;
    padding: 5px 12px;
    border-radius: 6px;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-copy-raw:hover {
    background: #334155;
    color: #ffffff;
}

/* Mobile Responsive Optimizations */
@media (max-width: 768px) {
    .whois-hero {
        padding: 40px 16px 45px;
        border-radius: 16px;
        margin-bottom: 24px;
    }
    .whois-hero h1,
    .whois-hero .whois-hero-title {
        font-size: 27px !important;
        margin-bottom: 10px;
    }
    .whois-hero-desc {
        font-size: 13.5px !important;
        margin-bottom: 22px;
    }
    .whois-cards-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    .whois-card {
        padding: 18px;
        border-radius: 14px;
    }
    .whois-available-box {
        padding: 24px 18px;
        flex-direction: column;
        text-align: center;
        gap: 16px;
    }
    .whois-available-title {
        font-size: 21px;
    }
    .whois-available-domain {
        font-size: 18px;
        word-break: break-all;
    }
    .whois-btn-register {
        width: 100%;
        justify-content: center;
        padding: 12px 20px;
    }
}

@media (max-width: 640px) {
    .whois-search-form {
        flex-direction: column;
        border-radius: 16px;
        padding: 8px;
        gap: 8px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }
    .whois-input-group {
        width: 100%;
        padding: 6px 12px;
        display: flex;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-sizing: border-box;
    }
    .whois-input {
        font-size: 14px;
        padding: 8px 4px;
        width: 100%;
        background: transparent;
    }
    .whois-btn-submit {
        width: 100%;
        justify-content: center;
        border-radius: 10px;
        padding: 12px;
        font-size: 15px;
    }
    .whois-tld-chips {
        gap: 6px;
        margin-top: 14px;
    }
    .whois-chip {
        font-size: 11px;
        padding: 4px 9px;
    }
    .whois-info-table tr {
        display: flex;
        flex-direction: column;
        padding: 8px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .whois-info-table td {
        padding: 2px 0;
        width: 100% !important;
        border: none;
    }
    .whois-label {
        font-size: 11.5px;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .whois-value {
        font-size: 14px;
    }
    .whois-raw-box {
        font-size: 11.5px;
        padding: 14px;
        max-height: 280px;
    }
}

@media (max-width: 480px) {
    .whois-hero {
        padding: 32px 14px 38px;
        border-radius: 14px;
        margin-bottom: 20px;
    }
    .whois-hero h1,
    .whois-hero .whois-hero-title,
    h1.whois-hero-title {
        font-size: 22px !important;
        line-height: 1.3;
        color: #ffffff !important;
    }
    .whois-hero-desc {
        font-size: 13px !important;
        margin-bottom: 20px;
    }
    .whois-badge {
        font-size: 11.5px;
        padding: 4px 12px;
        margin-bottom: 12px;
    }
    .whois-card {
        padding: 16px 14px;
        border-radius: 12px;
    }
    .whois-card-title {
        font-size: 15px;
        word-break: break-all;
    }
    .whois-btn-submit {
        font-size: 14.5px;
        padding: 11px;
    }
}
</style>
{/literal}

<div class="container" style="margin-top: 20px;">

    <!-- HERO LOOKUP BAR -->
    <div class="whois-hero">
        <div class="whois-hero-content">
            <div class="whois-badge">
                <i class="fas fa-search-location"></i> Global &amp; .BD Registry WHOIS Database
            </div>
            <h1 class="whois-hero-title" style="color: #ffffff !important; text-shadow: 0 2px 10px rgba(0, 0, 0, 0.45);">Domain WHOIS Lookup</h1>
            <p class="whois-hero-desc">
                Investigate domain ownership, creation dates, renewal deadlines, nameservers, and IP routing details in real-time.
            </p>

            <form method="get" action="whois.php" class="whois-search-form" id="whoisSearchForm">
                <div class="whois-input-group">
                    <i class="fas fa-globe whois-globe-icon"></i>
                    <input type="text" name="domain" id="inputWhoisDomain" class="whois-input" placeholder="Type domain name (e.g. yourbrand.com or company.com.bd)..." value="{$searchDomain|escape}" required autofocus />
                </div>
                <button type="submit" class="whois-btn-submit">
                    <i class="fas fa-search"></i> Search WHOIS
                </button>
            </form>

            <div class="whois-tld-chips">
                <span class="whois-chip" onclick="quickFillWhois('google.com')">google.com</span>
                <span class="whois-chip" onclick="quickFillWhois('faridpurwebhost.com')">faridpurwebhost.com</span>
                <span class="whois-chip" onclick="quickFillWhois('daraz.com.bd')">daraz.com.bd</span>
                <span class="whois-chip" onclick="quickFillWhois('btcl.gov.bd')">btcl.gov.bd</span>
            </div>
        </div>
    </div>

    <!-- WHOIS SEARCH RESULTS -->
    {if $whoisData}
        <div class="whois-result-container">
            {if $whoisData.error}
                <div class="alert alert-warning" style="border-radius:12px; font-weight:600;">
                    <i class="fas fa-exclamation-circle"></i> {$whoisData.error}
                </div>
            {elseif $whoisData.isAvailable}
                <!-- DOMAIN IS AVAILABLE TO REGISTER -->
                <div class="whois-available-box">
                    <div>
                        <div class="whois-available-title"><i class="fas fa-check-circle"></i> Good News! Domain is Available</div>
                        <div class="whois-available-domain">{$whoisData.domain}</div>
                        <p style="margin-top: 6px; margin-bottom: 0; color: #d1fae5; font-size: 14px;">
                            This domain name is not registered. Grab it today before someone else takes it!
                            {if $whoisData.pricing} Price: <strong>{$whoisData.pricing}</strong>{/if}
                        </p>
                    </div>
                    <div>
                        <a href="{$WEB_ROOT}/cart.php?a=add&domain=register&query={$whoisData.domain|escape:'url'}" class="whois-btn-register">
                            <i class="fas fa-shopping-cart"></i> Register Now
                        </a>
                    </div>
                </div>
            {else}
                <!-- DOMAIN IS REGISTERED / TAKEN -->
                <div class="whois-cards-grid">
                    <!-- Left Card: Registration Overview -->
                    <div class="whois-card">
                        <div class="whois-card-header">
                            <div class="whois-card-title">
                                <i class="fas fa-info-circle text-primary"></i> {$whoisData.domain}
                            </div>
                            <span class="whois-status-pill status-active">Registered</span>
                        </div>
                        <table class="whois-info-table">
                            <tr>
                                <td class="whois-label">Domain Name</td>
                                <td class="whois-value">{$whoisData.domain}</td>
                            </tr>
                            <tr>
                                <td class="whois-label">Registrar</td>
                                <td class="whois-value">{$whoisData.registrar|default:'Protected / Registry Level'}</td>
                            </tr>
                            <tr>
                                <td class="whois-label">Status</td>
                                <td class="whois-value"><span style="color:#0f766e;">{$whoisData.status}</span></td>
                            </tr>
                            <tr>
                                <td class="whois-label">Registered On</td>
                                <td class="whois-value">{$whoisData.creationDate|default:'N/A'}</td>
                            </tr>
                            <tr>
                                <td class="whois-label">Expires On</td>
                                <td class="whois-value" style="color:#dc2626;">{$whoisData.expirationDate|default:'N/A'}</td>
                            </tr>
                            {if $whoisData.updatedDate && $whoisData.updatedDate != 'N/A'}
                            <tr>
                                <td class="whois-label">Last Updated</td>
                                <td class="whois-value">{$whoisData.updatedDate}</td>
                            </tr>
                            {/if}
                        </table>

                        <div style="margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
                            <a href="{$WEB_ROOT}/cart.php?a=add&domain=transfer&query={$whoisData.domain|escape:'url'}" class="btn btn-outline-primary btn-sm" style="border-radius: 20px; font-weight: 600;">
                                <i class="fas fa-exchange-alt"></i> Transfer to Us
                            </a>
                            <a href="{$WEB_ROOT}/cart.php?a=add&domain=register" class="btn btn-outline-secondary btn-sm" style="border-radius: 20px; font-weight: 600;">
                                <i class="fas fa-search"></i> Find Other Names
                            </a>
                        </div>
                    </div>

                    <!-- Right Card: Authoritative Nameservers -->
                    <div class="whois-card">
                        <div class="whois-card-header">
                            <div class="whois-card-title">
                                <i class="fas fa-server text-success"></i> Nameservers
                            </div>
                        </div>
                        {if $whoisData.nameservers && count($whoisData.nameservers) > 0}
                            <ul class="whois-ns-list">
                                {foreach $whoisData.nameservers as $ns}
                                    <li class="whois-ns-item">
                                        <span>{$ns}</span>
                                        <button type="button" class="btn btn-link btn-sm p-0 text-muted" onclick="navigator.clipboard.writeText('{$ns}')" title="Copy">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </li>
                                {/foreach}
                            </ul>
                        {else}
                            <p class="text-muted" style="font-size: 13px;">No explicit nameservers published in current WHOIS record.</p>
                        {/if}
                    </div>
                </div>

                <!-- Collapsible Raw WHOIS Output -->
                <div class="whois-card" style="margin-top: 20px;">
                    <div class="whois-raw-header">
                        <span style="font-weight: 700; color: #0f172a; font-size: 15px;">
                            <i class="fas fa-terminal text-muted"></i> Raw WHOIS Record Data
                        </span>
                        <button type="button" class="btn-copy-raw" onclick="copyRawWhois()">
                            <i class="fas fa-copy"></i> Copy Output
                        </button>
                    </div>
                    <pre class="whois-raw-box" id="rawWhoisBox">{$whoisData.rawWhois|escape}</pre>
                </div>
            {/if}
        </div>
    {/if}

</div>

<script>
function quickFillWhois(domain) {
    var input = document.getElementById('inputWhoisDomain');
    if (input) {
        input.value = domain;
        document.getElementById('whoisSearchForm').submit();
    }
}

function copyRawWhois() {
    var text = document.getElementById('rawWhoisBox').innerText;
    navigator.clipboard.writeText(text).then(function() {
        alert('WHOIS raw record copied to clipboard!');
    });
}
</script>
