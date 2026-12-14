<!-- ==========================================================================
     FARIDPUR FASTYCLOUD WHMCS THEME - CLIENT AREA DASHBOARD
     Matches PutulHost SaaS Portal Layout & Features with Faridpur Brand Palette
     ========================================================================== -->

<div class="ph-portal-dashboard">
    <!-- Welcome Greeting Header -->
    <div class="ph-welcome-wrap mb-4">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div>
                <h1 class="ph-welcome-heading">
                    Welcome, <span class="ph-welcome-name">{$clientsdetails.firstname} {$clientsdetails.lastname}</span>!
                    {if $clientKycStats.approved > 0 || $clientKycStats.latest_status == 'Approved'}
                        <span class="badge badge-success kyc-verified-badge" style="background:#10b981; color:#fff; font-size:12px; font-weight:700; padding:4px 10px; border-radius:20px; vertical-align:middle; margin-left:8px;" title="Identity Verified (KYC Compliant)">
                            <i class="fas fa-check-circle"></i> KYC Verified
                        </span>
                    {/if}
                </h1>
                <p class="ph-welcome-subtitle">
                    Here's what's happening with your account today.
                </p>
            </div>
        </div>
    </div>


    <!-- KYC Verification Alert Banners -->
    {if $clientKycStats}
        {if $clientKycStats.approved > 0 || $clientKycStats.latest_status == 'Approved'}
            <!-- Approved: Badge displayed in greeting header -->
        {elseif $clientKycStats.latest_status == 'Rejected'}
            <!-- Rejected Banner with Reason -->
            <div class="alert alert-danger kyc-dashboard-banner" style="background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%); border: 1px solid #fca5a5; border-left: 5px solid #dc2626; border-radius: 12px; padding: 18px 22px; margin-bottom: 24px; box-shadow: 0 4px 14px rgba(220, 38, 38, 0.08);">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
                    <div style="display:flex; align-items:flex-start; gap:14px; max-width: 780px;">
                        <div style="font-size:26px; color:#dc2626; line-height:1; margin-top:2px;"><i class="fas fa-exclamation-triangle"></i></div>
                        <div>
                            <h4 style="margin:0 0 5px 0; font-size:16px; font-weight:800; color:#991b1b;">
                                Action Required: Your KYC Identity Verification was Rejected
                            </h4>
                            <p style="margin:0; font-size:13.5px; color:#7f1d1d; line-height:1.5;">
                                {if $clientKycStats.admin_notes}
                                    <strong style="color: #991b1b;">Compliance Notes:</strong> {$clientKycStats.admin_notes}<br>
                                {/if}
                                In compliance with Bangladesh Telecom &amp; Registry regulations, please re-upload clear, valid documents to keep your domains and hosting active.
                            </p>
                        </div>
                    </div>
                    <div>
                        <a href="{$WEB_ROOT}/kyc.php" class="btn btn-danger" style="background:#dc2626; border-color:#dc2626; font-weight:700; font-size:13.5px; padding:10px 20px; border-radius:8px; white-space:nowrap; box-shadow: 0 3px 8px rgba(220, 38, 38, 0.25);">
                            <i class="fas fa-redo mr-1"></i> Re-submit Documents Now
                        </a>
                    </div>
                </div>
            </div>
        {elseif $clientKycStats.latest_status == 'Pending'}
            <!-- Pending / Under Review Banner -->
            <div class="alert alert-info kyc-dashboard-banner" style="background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%); border: 1px solid #a7f3d0; border-left: 5px solid #059669; border-radius: 12px; padding: 18px 22px; margin-bottom: 24px; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.08);">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
                    <div style="display:flex; align-items:flex-start; gap:14px; max-width: 780px;">
                        <div style="font-size:26px; color:#059669; line-height:1; margin-top:2px;"><i class="fas fa-clock"></i></div>
                        <div>
                            <h4 style="margin:0 0 5px 0; font-size:16px; font-weight:800; color:#065f46;">
                                KYC Identity Verification Under Review
                            </h4>
                            <p style="margin:0; font-size:13.5px; color:#047857; line-height:1.5;">
                                Your submitted identity documents (Submission #{$clientKycStats.latest_id}) are currently under review by our compliance team. Verification is typically completed within a few hours.
                            </p>
                        </div>
                    </div>
                    <div>
                        <a href="{$WEB_ROOT}/kyc.php" class="btn btn-outline-success" style="color:#059669; border: 1.5px solid #059669; background:#ffffff; font-weight:700; font-size:13.5px; padding:9px 18px; border-radius:8px; white-space:nowrap;">
                            <i class="fas fa-eye mr-1"></i> View Application
                        </a>
                    </div>
                </div>
            </div>
        {else}
            <!-- Unverified / Not Submitted Banner -->
            <div class="alert alert-warning kyc-dashboard-banner" style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border: 1px solid #fcd34d; border-left: 5px solid #d97706; border-radius: 12px; padding: 18px 22px; margin-bottom: 24px; box-shadow: 0 4px 14px rgba(217, 119, 6, 0.08);">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
                    <div style="display:flex; align-items:flex-start; gap:14px; max-width: 780px;">
                        <div style="font-size:26px; color:#d97706; line-height:1; margin-top:2px;"><i class="fas fa-id-card"></i></div>
                        <div>
                            <div style="display:inline-block; background:#fde68a; color:#78350f; font-size:11px; font-weight:800; text-transform:uppercase; padding:2px 8px; border-radius:4px; margin-bottom:4px; letter-spacing:0.5px;">
                                BTRC Regulatory Notice
                            </div>
                            <h4 style="margin:0 0 5px 0; font-size:16px; font-weight:800; color:#92400e;">
                                Please Update &amp; Verify Your KYC Profile
                            </h4>
                            <p style="margin:0; font-size:13.5px; color:#78350f; line-height:1.5;">
                                In accordance with Bangladesh Telecommunication Regulatory Commission (BTRC) and national domain registry standards, all clients with active domains and hosting services must verify their National ID / Passport. It takes less than 2 minutes.
                            </p>
                        </div>
                    </div>
                    <div>
                        <a href="{$WEB_ROOT}/kyc.php" class="btn btn-warning" style="background:#059669; border-color:#059669; color:#ffffff !important; font-weight:700; font-size:13.5px; padding:10px 22px; border-radius:8px; white-space:nowrap; box-shadow: 0 4px 10px rgba(5, 150, 105, 0.25);">
                            <i class="fas fa-shield-alt mr-1"></i> Verify KYC Profile Now &rarr;
                        </a>
                    </div>
                </div>
            </div>
        {/if}
    {/if}

    <!-- 4 Stats Metric Cards Grid -->
    <div class="ph-stat-grid mb-4">
        <!-- Card 1: Services -->
        <div class="ph-stat-card ph-card-services">
            <div class="ph-stat-top">
                <div class="ph-stat-left">
                    <div class="ph-stat-icon-wrap ph-icon-services">
                        <i class="fas fa-server"></i>
                    </div>
                    <div class="ph-stat-title">Services</div>
                </div>
                <div class="ph-stat-count">{$clientsstats.productsnumactive|default:0}</div>
            </div>
            <div class="ph-stat-line ph-line-services"></div>
            <a href="{$WEB_ROOT}/cart.php" class="ph-stat-action ph-action-services">
                <i class="fas fa-plus mr-1"></i> Order Services
            </a>
        </div>

        <!-- Card 2: Domains -->
        <div class="ph-stat-card ph-card-domains">
            <div class="ph-stat-top">
                <div class="ph-stat-left">
                    <div class="ph-stat-icon-wrap ph-icon-domains">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div class="ph-stat-title">Domains</div>
                </div>
                <div class="ph-stat-count">{$clientsstats.numactivedomains|default:0}</div>
            </div>
            <div class="ph-stat-line ph-line-domains"></div>
            <a href="{$WEB_ROOT}/cart.php?a=add&domain=register" class="ph-stat-action ph-action-domains">
                <i class="fas fa-plus mr-1"></i> Order Domains
            </a>
        </div>

        <!-- Card 3: Tickets -->
        <div class="ph-stat-card ph-card-tickets">
            <div class="ph-stat-top">
                <div class="ph-stat-left">
                    <div class="ph-stat-icon-wrap ph-icon-tickets">
                        <i class="fas fa-headset"></i>
                    </div>
                    <div class="ph-stat-title">Tickets</div>
                </div>
                <div class="ph-stat-count">{$clientsstats.numtickets|default:0}</div>
            </div>
            <div class="ph-stat-line ph-line-tickets"></div>
            <a href="{$WEB_ROOT}/submitticket.php" class="ph-stat-action ph-action-tickets">
                <i class="fas fa-plus mr-1"></i> Open Ticket
            </a>
        </div>

        <!-- Card 4: Invoices -->
        <div class="ph-stat-card ph-card-invoices">
            <div class="ph-stat-top">
                <div class="ph-stat-left">
                    <div class="ph-stat-icon-wrap ph-icon-invoices">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <div class="ph-stat-title">Invoices</div>
                </div>
                <div class="ph-stat-count">{$clientsstats.numunpaidinvoices|default:0}</div>
            </div>
            <div class="ph-invoice-breakdown mt-2">
                <div class="ph-inv-sub text-danger">
                    <i class="fas fa-exclamation-circle mr-1"></i> Overdue: <strong>{$overdueAmountFormatted|default:'TK 0.00 BDT'}</strong>
                </div>
                <div class="ph-inv-sub text-primary">
                    <i class="fas fa-info-circle mr-1"></i> Unpaid: <strong>{$unpaidAmountFormatted|default:'TK 0.00 BDT'}</strong>
                </div>
            </div>
            <div class="ph-stat-line ph-line-invoices"></div>
            <a href="{$WEB_ROOT}/clientarea.php?action=invoices" class="ph-stat-action ph-action-invoices">
                {if $clientsstats.numunpaidinvoices > 0}Pay Invoices &rarr;{else}View Invoices &rarr;{/if}
            </a>
        </div>
    </div>

    <!-- Expiring Soon Grid (Services & Domains) -->
    <div class="ph-expiring-grid mb-4">
        <!-- Services Expiring Soon -->
        <div class="ph-expiring-card">
            <div class="ph-expiring-header">
                <div class="ph-expiring-title text-success">
                    <i class="fas fa-server mr-2"></i> Services Expiring Soon
                </div>
                <span class="badge badge-success ph-expiring-pill">
                    {$servicesExpiringCount|default:0}
                </span>
            </div>
            <div class="ph-expiring-body">
                {if !empty($expiringServices)}
                    <div class="ph-expiring-list">
                        {foreach $expiringServices as $srv}
                            <a href="{$WEB_ROOT}/clientarea.php?action=productdetails&id={$srv.id}" class="ph-expiring-item">
                                <div class="ph-exp-name font-weight-bold">
                                    {$srv.name}
                                </div>
                                <div class="ph-exp-meta">
                                    <span class="ph-exp-date text-muted mr-3">{$srv.nextduedate}</span>
                                    <span class="badge badge-info ph-badge-days">
                                        {if $srv.days !== null}{$srv.days} days{else}Active{/if}
                                    </span>
                                </div>
                            </a>
                        {/foreach}
                    </div>
                {else}
                    <div class="ph-expiring-empty">
                        <i class="fas fa-check-circle text-success mr-2"></i> No services expiring soon
                    </div>
                {/if}
            </div>
        </div>

        <!-- Domains Expiring Soon -->
        <div class="ph-expiring-card">
            <div class="ph-expiring-header">
                <div class="ph-expiring-title text-info">
                    <i class="fas fa-globe mr-2"></i> Domains Expiring Soon
                </div>
                <span class="badge badge-info ph-expiring-pill">
                    {$domainsExpiringCount|default:0}
                </span>
            </div>
            <div class="ph-expiring-body">
                {if !empty($expiringDomains)}
                    <div class="ph-expiring-list">
                        {foreach $expiringDomains as $dm}
                            <a href="{$WEB_ROOT}/clientarea.php?action=domaindetails&id={$dm.id}" class="ph-expiring-item">
                                <div class="ph-exp-name font-weight-bold">
                                    {$dm.domain}
                                </div>
                                <div class="ph-exp-meta">
                                    <span class="ph-exp-date text-muted mr-3">{$dm.expirydate}</span>
                                    <span class="badge badge-info ph-badge-days">
                                        {if $dm.days !== null}{$dm.days} days{else}Active{/if}
                                    </span>
                                </div>
                            </a>
                        {/foreach}
                    </div>
                {else}
                    <div class="ph-expiring-empty">
                        <i class="fas fa-check-circle text-success mr-2"></i> No domains expiring soon
                    </div>
                {/if}
            </div>
        </div>
    </div>

    <!-- Quick Links Row -->
    <div class="ph-quick-links-card mb-4">
        <div class="ph-quick-links-header">
            <i class="fas fa-link text-success mr-2"></i> Quick Links
        </div>
        <div class="ph-quick-links-row">
            <a href="{$WEB_ROOT}/clientarea.php?action=domains" class="ph-quick-btn">
                <i class="fas fa-globe text-primary mr-1"></i> Manage Domains
            </a>
            <a href="{$WEB_ROOT}/cart.php?a=add&domain=transfer" class="ph-quick-btn">
                <i class="fas fa-exchange-alt text-info mr-1"></i> Transfer Domain
            </a>
            <a href="{$WEB_ROOT}/cart.php?gid=renewals" class="ph-quick-btn">
                <i class="fas fa-sync-alt text-success mr-1"></i> Renew Domain
            </a>
            <a href="{$WEB_ROOT}/clientarea.php?action=services" class="ph-quick-btn">
                <i class="fas fa-server text-warning mr-1"></i> Manage Hosting
            </a>
            <a href="{$WEB_ROOT}/index.php?rp=/user/security" class="ph-quick-btn">
                <i class="fas fa-shield-alt text-danger mr-1"></i> 2FA Security
            </a>
            <a href="{$WEB_ROOT}/clientarea.php?action=details" class="ph-quick-btn">
                <i class="fas fa-user-edit text-secondary mr-1"></i> Edit Account Details
            </a>
        </div>
    </div>

    <!-- WHMCS Core System Home Widgets (if any active) -->
    {if !empty($widgets)}
        <div class="row mt-4">
            <div class="col-12">
                {foreach $widgets as $widget}
                    <div class="mb-4">
                        {$widget->render()}
                    </div>
                {/foreach}
            </div>
        </div>
    {/if}
</div>
