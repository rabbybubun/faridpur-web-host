{if $feedbackMsg}
    <div class="alert alert-{$feedbackType} alert-dismissible fade show" role="alert" style="border-radius: 8px; margin-bottom: 20px;">
        {$feedbackMsg}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="outline:none;">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
{/if}

{literal}
<style>
/* Modern Reseller Portal Styling matching Screenshots */
.reseller-portal-container {
    font-family: var(--font-body, 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif);
    color: #1e293b;
}
.reseller-main-nav-tabs {
    display: flex;
    border-bottom: 2px solid #e2e8f0;
    margin-bottom: 24px;
    gap: 8px;
}
.reseller-nav-tab {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    font-size: 15px;
    font-weight: 600;
    color: #64748b;
    text-decoration: none;
    border-bottom: 3px solid transparent;
    cursor: pointer;
    transition: all 0.2s ease;
}
.reseller-nav-tab:hover {
    color: #1b5eaf;
    text-decoration: none;
}
.reseller-nav-tab.active {
    color: #16a34a;
    border-bottom-color: #16a34a;
}
.reseller-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    padding: 24px;
    margin-bottom: 24px;
}
.reseller-card-title {
    font-size: 17px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 18px;
}
.reseller-table th {
    background: #f8fafc;
    color: #475569;
    font-weight: 600;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #e2e8f0;
    padding: 12px 14px;
}
.reseller-table td {
    padding: 12px 14px;
    vertical-align: middle;
    font-size: 14px;
    border-top: 1px solid #f1f5f9;
}
.badge-status-active {
    color: #16a34a;
    font-weight: 700;
}
.badge-status-grace {
    color: #d97706;
    font-weight: 700;
}
.badge-status-expired {
    color: #dc2626;
    font-weight: 700;
}
.badge-status-transfer {
    color: #4f46e5;
    font-weight: 700;
}
.btn-assign-domain {
    background: #0284c7;
    color: #fff !important;
    border: none;
    font-weight: 600;
    padding: 8px 16px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background 0.2s;
    text-decoration: none;
}
.btn-assign-domain:hover {
    background: #0369a1;
}
.btn-submit-green {
    background: #22c55e;
    color: #fff !important;
    border: none;
    font-weight: 600;
    padding: 10px 24px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background 0.2s;
}
.btn-submit-green:hover {
    background: #16a34a;
}
.code-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 12px 16px;
    font-family: 'Courier New', Courier, monospace;
    font-size: 13px;
    color: #0f172a;
    overflow-x: auto;
}
.copy-btn {
    cursor: pointer;
    background: #e2e8f0;
    border: 1px solid #cbd5e1;
    color: #334155;
    padding: 6px 12px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}
.copy-btn:hover {
    background: #cbd5e1;
}
</style>
{/literal}

<div class="reseller-portal-container">
    {if !$isReseller}
        <!-- ============================================== -->
        <!-- RESELLER APPLICATION & 500 TK SETUP FEE BANNER -->
        <!-- ============================================== -->
        <div class="reseller-card" style="border: 2px solid #16a34a; background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%);">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:16px;">
                <div>
                    <span style="background:#16a34a; color:#fff; font-size:11px; font-weight:700; text-transform:uppercase; padding:4px 10px; border-radius:20px; letter-spacing:0.5px;">
                        Partner Program
                    </span>
                    <h2 style="font-size: 24px; font-weight: 800; color: #0f172a; margin: 12px 0 8px 0;">
                        Become a FaridpurWebHost Domain Reseller
                    </h2>
                    <p style="font-size: 14.5px; color: #475569; max-width: 650px; line-height: 1.6;">
                        Start selling domains to your clients under your own brand! Connect your own WHMCS directly to FaridpurWebHost with our automated registrar module and exclusive discounted wholesale pricing.
                    </p>
                </div>
                <div style="text-align:right;">
                    <div style="font-size:13px; color:#64748b; font-weight:600;">One-Time Activation Fee</div>
                    <div style="font-size:32px; font-weight:900; color:#16a34a;">TK {$setupFee|number_format:2}</div>
                    <div style="font-size:12px; color:#94a3b8;">Instant automated activation</div>
                </div>
            </div>

            <hr style="margin: 20px 0; border-top: 1px solid #dcfce7;">

            <div class="row" style="margin-bottom: 24px;">
                <div class="col-md-4 mb-3">
                    <div style="display:flex; gap:12px; align-items:center;">
                        <div style="width:40px; height:40px; border-radius:8px; background:#dcfce7; color:#16a34a; display:flex; align-items:center; justify-content:center; font-size:18px;">
                            <i class="fas fa-tags"></i>
                        </div>
                        <div>
                            <div style="font-weight:700; font-size:14px; color:#0f172a;">Wholesale Domain Rates</div>
                            <div style="font-size:12.5px; color:#64748b;">Save on every .COM, .NET, .ORG</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div style="display:flex; gap:12px; align-items:center;">
                        <div style="width:40px; height:40px; border-radius:8px; background:#e0f2fe; color:#0284c7; display:flex; align-items:center; justify-content:center; font-size:18px;">
                            <i class="fas fa-puzzle-piece"></i>
                        </div>
                        <div>
                            <div style="font-weight:700; font-size:14px; color:#0f172a;">Free WHMCS Registrar Module</div>
                            <div style="font-size:12.5px; color:#64748b;">1-Click install into your WHMCS</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div style="display:flex; gap:12px; align-items:center;">
                        <div style="width:40px; height:40px; border-radius:8px; background:#fef3c7; color:#d97706; display:flex; align-items:center; justify-content:center; font-size:18px;">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <div>
                            <div style="font-weight:700; font-size:14px; color:#0f172a;">Automated Real-Time API</div>
                            <div style="font-size:12.5px; color:#64748b;">Instant register, renew &amp; DNS sync</div>
                        </div>
                    </div>
                </div>
            </div>

            {if $pendingInvoice}
                <div class="alert alert-warning" style="border-radius: 8px; font-size: 14px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
                    <div>
                        <i class="fas fa-exclamation-triangle" style="font-size:18px; margin-right:8px;"></i>
                        <strong>Invoice #{$pendingInvoice->id}</strong> for TK {$pendingInvoice->total} is currently pending payment.
                    </div>
                    <a href="viewinvoice.php?id={$pendingInvoice->id}" class="btn btn-warning btn-sm" style="font-weight:700; padding:6px 16px;">
                        <i class="fas fa-credit-card"></i> Pay Invoice Now via bKash / Nagad
                    </a>
                </div>
            {/if}

            <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; padding:24px; margin-bottom:20px; box-shadow:0 1px 3px rgba(0,0,0,0.04);">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
                    <div>
                        <div style="font-weight:800; font-size:17px; color:#0f172a; margin-bottom:4px;">
                            <i class="fas fa-shopping-cart" style="color:#16a34a;"></i> Standard Order &amp; Checkout Flow
                        </div>
                        <div style="font-size:13.5px; color:#64748b;">
                            Add the Domain Reseller Program to your shopping cart and pay 500 TK via bKash, Nagad, Rocket, or Card.
                        </div>
                    </div>
                    <div>
                        <a href="cart.php?a=add&pid={$resellerProductId|default:4}" class="btn btn-success btn-lg" style="font-weight:700; padding:12px 28px; background:#16a34a; border:none; border-radius:8px; display:inline-flex; align-items:center; gap:8px;">
                            <i class="fas fa-arrow-right"></i> Apply Now &amp; Checkout (500 TK)
                        </a>
                    </div>
                </div>

                {if $clientCredit >= $setupFee}
                    <hr style="margin:20px 0; border-top:1px dashed #cbd5e1;">
                    <form method="post" action="index.php?m=DomainsReseller" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px;">
                        <input type="hidden" name="token" value="{$csrfToken}">
                        <input type="hidden" name="apply_credit" value="1">
                        <div>
                            <div style="font-weight:700; font-size:14px; color:#0f172a;">
                                <i class="fas fa-bolt" style="color:#f59e0b;"></i> Instant 1-Click Pay from Credit Balance
                            </div>
                            <div style="font-size:12.5px; color:#16a34a;">
                                Available Credit: <strong>{$creditFormatted}</strong>. Activate instantly without waiting!
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary" style="font-weight:700; padding:10px 20px; border-radius:6px;">
                            <i class="fas fa-check-circle"></i> Activate with Credit (Deduct 500 TK)
                        </button>
                    </form>
                {/if}
            </div>

            <div style="text-align:center; margin-top:10px;">
                <a href="reseller_domain_pricing.php" class="btn btn-outline-secondary" style="font-weight:600; padding:8px 18px; border-radius:6px;">
                    <i class="fas fa-tags"></i> View Wholesale Reseller Pricing Table
                </a>
            </div>
        </div>

    {else}
        <!-- ============================================== -->
        <!-- ACTIVE RESELLER PORTAL (DOMAINS | SETTINGS | API) -->
        <!-- ============================================== -->

        <!-- Navigation Tabs matching Screenshot 2, 3, 4 -->
        <div class="reseller-main-nav-tabs">
            <div class="reseller-nav-tab active" onclick="switchResellerTab('domains', this)">
                <i class="fas fa-globe"></i> Domains
            </div>
            <div class="reseller-nav-tab" onclick="switchResellerTab('settings', this)">
                <i class="fas fa-cog"></i> Settings
            </div>
            <div class="reseller-nav-tab" onclick="switchResellerTab('apidoc', this)">
                <i class="fas fa-book"></i> API Documentation
            </div>
        </div>

        <!-- ========================================== -->
        <!-- TAB 1: DOMAINS TAB -->
        <!-- ========================================== -->
        <div id="tab-domains" class="reseller-tab-content">
            <div class="reseller-card">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px; margin-bottom: 20px;">
                    <div style="display:flex; align-items:center; gap:14px; flex-wrap:wrap;">
                        <div style="display:flex; align-items:center; gap:8px;">
                            <span style="font-size:13px; color:#64748b;">Per Page</span>
                            <select id="domainsPerPage" class="form-control input-sm" style="width:75px; height:34px; padding:4px 8px; font-size:13px;" onchange="changePerPage()">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">All</option>
                            </select>
                        </div>
                        <div style="position:relative; width:260px;">
                            <input type="text" id="domainSearchInput" class="form-control input-sm" placeholder="Search assigned domains..." style="height:34px; font-size:13px; padding-left:30px;" onkeyup="filterAssignedDomains()">
                            <i class="fas fa-search" style="position:absolute; left:10px; top:10px; color:#94a3b8; font-size:13px;"></i>
                        </div>
                    </div>

                    <div>
                        <button type="button" class="btn-assign-domain" data-toggle="modal" data-target="#assignDomainModal">
                            <i class="fas fa-plus"></i> Assign Domains
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table reseller-table" id="assignedDomainsTable">
                        <thead>
                            <tr>
                                <th style="width: 80px;">ID</th>
                                <th>DOMAIN <span style="font-size:10px; color:#94a3b8;">&uarr;</span></th>
                                <th style="width: 140px;">STATUS</th>
                                <th style="width: 160px;">EXPIRY DATE</th>
                                <th style="width: 80px; text-align:center;">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            {if empty($assignedDomains)}
                                <tr>
                                    <td colspan="5" class="text-center" style="padding: 40px; color: #94a3b8;">
                                        <i class="fas fa-folder-open" style="font-size: 32px; margin-bottom: 10px; display:block;"></i>
                                        No domains assigned to your reseller API yet.<br>
                                        Click <strong>+ Assign Domains</strong> above to link existing domains, or register new domains through the API.
                                    </td>
                                </tr>
                            {else}
                                {foreach from=$assignedDomains item=dom}
                                    <tr class="domain-row">
                                        <td>{$dom.id}</td>
                                        <td><strong>{$dom.domain}</strong></td>
                                        <td>
                                            {if $dom.status == 'Active'}
                                                <span class="badge-status-active">Active</span>
                                            {elseif $dom.status == 'Grace'}
                                                <span class="badge-status-grace">Grace</span>
                                            {elseif $dom.status == 'Expired'}
                                                <span class="badge-status-expired">Expired</span>
                                            {else}
                                                <span class="badge-status-transfer">{$dom.status}</span>
                                            {/if}
                                        </td>
                                        <td>{$dom.expiry}</td>
                                        <td style="text-align:center;">
                                            <a href="index.php?m=DomainsReseller&unassign={$dom.domain}" class="btn btn-default btn-xs" style="color: #ef4444; border: 1px solid #fecaca; background: #fff5f5; padding: 4px 9px; border-radius: 6px;" title="Unassign domain from reseller" onclick="return confirm('Are you sure you want to unassign {$dom.domain} from your reseller account?');">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                {/foreach}
                            {/if}
                        </tbody>
                    </table>
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; margin-top: 16px; font-size: 13px; color: #64748b;">
                    <div>Previous</div>
                    <div>Page 1 of 1 ({$assignedDomains|@count} total)</div>
                    <div>Next</div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- TAB 2: SETTINGS TAB -->
        <!-- ========================================== -->
        <div id="tab-settings" class="reseller-tab-content" style="display:none;">
            <!-- API Details Form matching Screenshot 3 -->
            <div class="reseller-card">
                <div class="reseller-card-title">API Details Form</div>

                <form method="post" action="index.php?m=DomainsReseller">
                    <input type="hidden" name="token" value="{$csrfToken}">
                    <input type="hidden" name="save_settings" value="1">

                    <!-- Credits Field -->
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="font-weight:600; font-size:13.5px; color:#334155; display:flex; align-items:center; gap:6px;">
                            Credits <i class="fas fa-question-circle" style="color:#94a3b8; font-size:12px;" title="Available balance used for API domain orders"></i>
                        </label>
                        <div style="display:flex; gap:10px; align-items:center;">
                            <input type="text" class="form-control" value="{$creditFormatted}" readonly style="background:#f8fafc; font-weight:700; color:#0f172a; height:44px; font-size:14px; max-width:400px;">
                            <a href="clientarea.php?action=addfunds" class="btn btn-outline-primary" style="font-weight:600; height:44px; display:inline-flex; align-items:center; gap:6px;">
                                <i class="fas fa-plus-circle"></i> Add Funds
                            </a>
                        </div>
                    </div>

                    <!-- API URL Field -->
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="font-weight:600; font-size:13.5px; color:#334155; display:flex; align-items:center; gap:6px;">
                            API URL <i class="fas fa-question-circle" style="color:#94a3b8; font-size:12px;" title="API Endpoint to configure in your WHMCS registrar module"></i>
                        </label>
                        <div style="position:relative;">
                            <input type="text" id="apiUrlInput" class="form-control" value="{$apiUrl}" readonly style="background:#f8fafc; height:44px; font-size:14px; padding-right:80px;">
                            <button type="button" class="copy-btn" onclick="copyToClipboard('apiUrlInput')" style="position:absolute; right:8px; top:7px;">
                                <i class="fas fa-copy"></i> Copy
                            </button>
                        </div>
                    </div>

                    <!-- API Email Address Field -->
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="font-weight:600; font-size:13.5px; color:#334155; display:flex; align-items:center; gap:6px;">
                            API Email Address <i class="fas fa-question-circle" style="color:#94a3b8; font-size:12px;" title="Reseller client email registered in WHMCS"></i>
                        </label>
                        <input type="text" class="form-control" value="{$client->email}" readonly style="background:#f8fafc; height:44px; font-size:14px;">
                    </div>

                    <!-- API Key Field with Generate Button -->
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="font-weight:600; font-size:13.5px; color:#334155; display:flex; align-items:center; gap:6px;">
                            API Key <i class="fas fa-question-circle" style="color:#94a3b8; font-size:12px;" title="Secret API key used to generate authorization token"></i>
                        </label>
                        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                            <div style="position:relative; flex:1; min-width:260px;">
                                <input type="text" id="apiKeyInput" name="api_key_display" class="form-control" value="{$reseller->api_key}" readonly style="background:#f8fafc; font-family:monospace; font-weight:600; height:44px; font-size:14px; padding-right:80px;">
                                <button type="button" class="copy-btn" onclick="copyToClipboard('apiKeyInput')" style="position:absolute; right:8px; top:7px;">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                            <button type="button" class="btn btn-default" onclick="generateNewApiKey()" style="height:44px; font-weight:600; border:1px solid #cbd5e1;">
                                <i class="fas fa-sync-alt" id="keyGenIcon"></i> Generate API Key
                            </button>
                        </div>
                    </div>

                    <!-- Allowed IP Addresses Field -->
                    <div class="form-group" style="margin-bottom: 24px;">
                        <label style="font-weight:600; font-size:13.5px; color:#334155; display:flex; align-items:center; gap:6px;">
                            Allowed IP Addresses <i class="fas fa-question-circle" style="color:#94a3b8; font-size:12px;" title="Comma-separated IP addresses of your WHMCS server"></i>
                        </label>
                        <input type="text" name="allowed_ips" class="form-control" value="{$reseller->allowed_ips}" placeholder="e.g. 195.35.59.24,147.124.215.30 (Leave blank for any)" style="height:44px; font-size:14px;">
                        <small class="text-muted">Separate multiple IPs with commas. Only authorized servers can make API calls.</small>
                    </div>

                    <button type="submit" class="btn-submit-green">
                        <i class="fas fa-check"></i> Submit
                    </button>
                </form>
            </div>

            <!-- Integrations Table matching Screenshot 3 -->
            <div class="reseller-card">
                <div class="reseller-card-title">Integrations</div>

                <div style="margin-bottom: 16px; max-width: 300px; position:relative;">
                    <input type="text" class="form-control input-sm" placeholder="Search..." style="height:34px; padding-left:30px;">
                    <i class="fas fa-search" style="position:absolute; left:10px; top:10px; color:#94a3b8; font-size:13px;"></i>
                </div>

                <div class="table-responsive">
                    <table class="table reseller-table">
                        <thead>
                            <tr>
                                <th>NAME &uarr;</th>
                                <th style="width: 100px; text-align:right;">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <strong>FaridpurReseller</strong>
                                    <div style="font-size:12px; color:#64748b;">WHMCS Domain Registrar Module v1.0.0</div>
                                </td>
                                <td style="text-align:right;">
                                    <a href="javascript:void(0)" onclick="switchResellerTab('apidoc', document.querySelectorAll('.reseller-nav-tab')[2])" title="View Documentation" style="color:#64748b; margin-right:12px; font-size:16px;">
                                        <i class="fas fa-book"></i>
                                    </a>
                                    <a href="index.php?m=DomainsReseller&action=download_integration" title="Download Module (.zip)" style="color:#0284c7; font-size:16px;">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- TAB 3: API DOCUMENTATION TAB -->
        <!-- ========================================== -->
        <div id="tab-apidoc" class="reseller-tab-content" style="display:none;">
            <div class="reseller-card">
                <!-- Sub-nav for Documentation matching Screenshot 4 -->
                <ul class="nav nav-pills" style="margin-bottom: 24px; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px; gap:8px;">
                    <li class="active"><a href="#doc-info" data-toggle="pill" style="font-weight:600; padding:6px 14px; border-radius:4px;">Information</a></li>
                    <li><a href="#doc-calls" data-toggle="pill" style="font-weight:600; padding:6px 14px; border-radius:4px;">Calls</a></li>
                    <li><a href="#doc-models" data-toggle="pill" style="font-weight:600; padding:6px 14px; border-radius:4px;">Models</a></li>
                </ul>

                <div class="tab-content">
                    <!-- 1. Information -->
                    <div id="doc-info" class="tab-pane active">
                        <div style="margin-bottom: 24px;">
                            <h4 style="font-size:15px; font-weight:700; color:#0f172a; margin-bottom:8px;">Endpoint</h4>
                            <div class="code-box">{$apiUrl}</div>
                        </div>

                        <div style="margin-bottom: 24px;">
                            <h4 style="font-size:15px; font-weight:700; color:#0f172a; margin-bottom:8px;">Authorization</h4>
                            <table class="table table-bordered" style="background:#fff;">
                                <tr>
                                    <td style="width:140px; font-weight:600; background:#f8fafc;">Username</td>
                                    <td>This is the email address of the reseller registered in your WHMCS (<strong>{$client->email}</strong>).</td>
                                </tr>
                                <tr>
                                    <td style="font-weight:600; background:#f8fafc;">Token</td>
                                    <td>
                                        Token is an API Key transformed into SHA256 hash using the reseller's email address and the current GMT time encoded with base64.
                                        <div class="code-box" style="margin-top:8px; color:#e11d48; font-weight:600;">
                                            base64_encode(hash_hmac("sha256", "&lt;api-key&gt;", "&lt;email&gt;:&lt;gmdate("y-m-d H")&gt;"))
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div>
                            <h4 style="font-size:15px; font-weight:700; color:#0f172a; margin-bottom:8px;">Example (PHP cURL)</h4>
                            <pre class="code-box" style="background:#0f172a; color:#f8fafc; padding:16px; border-radius:8px; line-height:1.5;"><code>&lt;?php
$endpoint = "{$apiUrl}";
$action   = "/order/domains/register";

$params = [
    "domain"    =&gt; "example.com",
    "regperiod" =&gt; "1",
    "nameservers" =&gt; [
        "ns1" =&gt; "ns1.example.com",
        "ns2" =&gt; "ns2.example.com",
    ],
    "addons" =&gt; [
        "dnsmanagement"   =&gt; 1,
        "emailforwarding" =&gt; 0,
        "idprotection"    =&gt; 0,
    ]
];

$apiKey = "{$reseller->api_key}";
$email  = "{$client->email}";
$time   = gmdate("y-m-d H");
$token  = base64_encode(hash_hmac("sha256", $apiKey, "$email:$time"));

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "$endpoint$action");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "username: $email",
    "token: $token",
    "timestamp: " . time()
]);

$response = curl_exec($ch);
curl_close($ch);

echo $response;
?&gt;</code></pre>
                        </div>
                    </div>

                    <!-- 2. Calls -->
                    <div id="doc-calls" class="tab-pane">
                        <div class="list-group">
                            <div class="list-group-item">
                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                    <div><span class="label label-success" style="background:#16a34a; font-size:11px; padding:3px 8px; color:#fff; border-radius:4px;">POST</span> <strong>/order/domains/register</strong></div>
                                    <span style="font-size:12px; color:#64748b;">Register domain order</span>
                                </div>
                            </div>
                            <div class="list-group-item">
                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                    <div><span class="label label-success" style="background:#16a34a; font-size:11px; padding:3px 8px; color:#fff; border-radius:4px;">POST</span> <strong>/order/domains/renew</strong></div>
                                    <span style="font-size:12px; color:#64748b;">Renew domain registration</span>
                                </div>
                            </div>
                            <div class="list-group-item">
                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                    <div><span class="label label-success" style="background:#16a34a; font-size:11px; padding:3px 8px; color:#fff; border-radius:4px;">POST</span> <strong>/order/domains/transfer</strong></div>
                                    <span style="font-size:12px; color:#64748b;">Initiate domain transfer</span>
                                </div>
                            </div>
                            <div class="list-group-item">
                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                    <div><span class="label label-info" style="background:#0284c7; font-size:11px; padding:3px 8px; color:#fff; border-radius:4px;">GET</span> <strong>/tlds/pricing</strong></div>
                                    <span style="font-size:12px; color:#64748b;">Get wholesale TLD price list</span>
                                </div>
                            </div>
                            <div class="list-group-item">
                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                    <div><span class="label label-info" style="background:#0284c7; font-size:11px; padding:3px 8px; color:#fff; border-radius:4px;">GET</span> / <span class="label label-success" style="background:#16a34a; font-size:11px; padding:3px 8px; color:#fff; border-radius:4px;">POST</span> <strong>/domains/:domain/nameservers</strong></div>
                                    <span style="font-size:12px; color:#64748b;">Retrieve or save nameservers</span>
                                </div>
                            </div>
                            <div class="list-group-item">
                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                    <div><span class="label label-info" style="background:#0284c7; font-size:11px; padding:3px 8px; color:#fff; border-radius:4px;">GET</span> / <span class="label label-success" style="background:#16a34a; font-size:11px; padding:3px 8px; color:#fff; border-radius:4px;">POST</span> <strong>/domains/:domain/lock</strong></div>
                                    <span style="font-size:12px; color:#64748b;">Get or toggle registrar lock</span>
                                </div>
                            </div>
                            <div class="list-group-item">
                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                    <div><span class="label label-info" style="background:#0284c7; font-size:11px; padding:3px 8px; color:#fff; border-radius:4px;">GET</span> <strong>/domains/:domain/eppcode</strong></div>
                                    <span style="font-size:12px; color:#64748b;">Get authorization/EPP code</span>
                                </div>
                            </div>
                            <div class="list-group-item">
                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                    <div><span class="label label-info" style="background:#0284c7; font-size:11px; padding:3px 8px; color:#fff; border-radius:4px;">GET</span> <strong>/domains/:domain/sync</strong></div>
                                    <span style="font-size:12px; color:#64748b;">Domain sync cron status &amp; expiry check</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Models -->
                    <div id="doc-models" class="tab-pane">
                        <div style="font-size:13.5px; color:#475569;">
                            All requests and responses use standard JSON objects.
                            <div class="code-box" style="margin-top:12px;">
{ldelim}
  "success": true,
  "domain": "example.com",
  "status": "Active",
  "expiry": "2027-09-23"
{rdelim}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- ASSIGN DOMAIN MODAL -->
        <!-- ========================================== -->
        <div class="modal fade" id="assignDomainModal" tabindex="-1" role="dialog" aria-labelledby="assignModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="border-radius:12px; border:none; box-shadow: 0 10px 30px rgba(0,0,0,0.15); overflow:hidden;">
                    <div class="modal-header" style="border-bottom:1px solid #e2e8f0; padding:16px 20px; background:#f8fafc;">
                        <h5 class="modal-title" id="assignModalTitle" style="font-weight:700; font-size:16px; margin:0; color:#0f172a;">
                            <i class="fas fa-plus-circle" style="color:#0284c7; margin-right:6px;"></i> Assign Domain
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="outline:none;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form method="post" action="index.php?m=DomainsReseller">
                        <input type="hidden" name="token" value="{$csrfToken}">
                        <input type="hidden" name="action" value="assign_domain">
                        <div class="modal-body" style="padding:20px;">
                            <div class="alert alert-info" style="font-size:13px; margin-bottom:14px; border-radius:8px; background:#e0f2fe; border-color:#bae6fd; color:#0369a1; padding:10px 14px;">
                                You can select one or more unassigned domains and assign them to your reseller panel.
                            </div>
                            <div class="form-group" style="margin-bottom:10px;">
                                <input type="text" id="assignDomainSearchInput" class="form-control" placeholder="Search unassigned domains..." onkeyup="filterUnassignedDomains()" style="height:38px; border-radius:6px; font-size:13px; border-color:#cbd5e1;">
                            </div>
                            {if empty($unassignedDomains) || count($unassignedDomains) == 0}
                                <div style="border:1px solid #cbd5e1; border-radius:6px; padding:14px; min-height:180px; color:#64748b; font-size:13px; background:#fff;">
                                    No unassigned domains matched your search.
                                </div>
                            {else}
                                <select id="unassignedDomainsSelect" name="domain_names[]" multiple class="form-control" required style="min-height:210px; border-radius:6px; font-size:13.5px; border-color:#cbd5e1; padding:6px;">
                                    {foreach from=$unassignedDomains item=ud}
                                        <option value="{$ud.domain}" style="padding:6px 8px;">{$ud.domain} ({$ud.status}{if $ud.expirydate != 'N/A'} | Exp: {$ud.expirydate}{/if})</option>
                                    {/foreach}
                                </select>
                                <div id="assignNoMatchMsg" style="display:none; color:#64748b; font-size:13px; padding:10px; border:1px solid #cbd5e1; border-radius:6px; margin-top:6px;">
                                    No unassigned domains matched your search.
                                </div>
                            {/if}
                            <div style="font-size:12px; color:#64748b; margin-top:8px;">
                                Hold Ctrl (Windows) or Cmd (Mac) to select multiple unassigned domains.
                            </div>
                        </div>
                        <div class="modal-footer" style="border-top:1px solid #e2e8f0; padding:14px 20px; background:#f8fafc;">
                            {if !empty($unassignedDomains) && count($unassignedDomains) > 0}
                                <button type="submit" class="btn btn-success" style="background:#16a34a; border:none; font-weight:600; padding:8px 20px; border-radius:6px;">Assign</button>
                            {/if}
                            <button type="button" class="btn btn-default" data-dismiss="modal" style="border-radius:6px; font-weight:600;">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    {/if}
</div>

{literal}
<script>
function switchResellerTab(tabKey, tabEl) {
    document.querySelectorAll('.reseller-nav-tab').forEach(function(el) {
        el.classList.remove('active');
    });
    if (tabEl) tabEl.classList.add('active');

    document.querySelectorAll('.reseller-tab-content').forEach(function(content) {
        content.style.display = 'none';
    });
    var target = document.getElementById('tab-' + tabKey);
    if (target) target.style.display = 'block';
}

function copyToClipboard(elementId) {
    var copyText = document.getElementById(elementId);
    if (!copyText) return;
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(copyText.value).then(function() {
        alert('Copied to clipboard: ' + copyText.value);
    });
}

function generateNewApiKey() {
    if (!confirm('Generating a new API key will invalidate your previous key. Are you sure?')) {
        return;
    }
    var icon = document.getElementById('keyGenIcon');
    if (icon) icon.classList.add('fa-spin');

    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'index.php?m=DomainsReseller', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        if (icon) icon.classList.remove('fa-spin');
        if (xhr.status === 200) {
            try {
                var res = JSON.parse(xhr.responseText);
                if (res.success && res.apiKey) {
                    document.getElementById('apiKeyInput').value = res.apiKey;
                    alert('New API Key generated: ' + res.apiKey);
                } else {
                    alert('Failed: ' + (res.error || 'Unknown error'));
                }
            } catch(e) {
                location.reload();
            }
        }
    };
    xhr.send('action=generate_key');
}

function filterAssignedDomains() {
    var input = document.getElementById('domainSearchInput');
    var filter = input.value.toLowerCase();
    var rows = document.querySelectorAll('#assignedDomainsTable tbody tr.domain-row');
    rows.forEach(function(row) {
        var text = row.textContent.toLowerCase();
        row.style.display = text.indexOf(filter) > -1 ? '' : 'none';
    });
}

function filterUnassignedDomains() {
    var input = document.getElementById('assignDomainSearchInput');
    var select = document.getElementById('unassignedDomainsSelect');
    var noMatch = document.getElementById('assignNoMatchMsg');
    if (!input || !select) return;
    var filter = input.value.toLowerCase();
    var visibleCount = 0;
    for (var i = 0; i < select.options.length; i++) {
        var opt = select.options[i];
        var match = opt.text.toLowerCase().indexOf(filter) > -1;
        opt.style.display = match ? '' : 'none';
        if (match) visibleCount++;
    }
    if (noMatch) {
        noMatch.style.display = visibleCount === 0 ? 'block' : 'none';
    }
}
</script>
{/literal}
