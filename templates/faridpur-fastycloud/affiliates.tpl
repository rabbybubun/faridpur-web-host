{if $inactive}
    <div class="alert alert-danger text-center" style="border-radius: 12px; padding: 24px; font-weight: 600;">
        <i class="fas fa-exclamation-triangle fa-2x mb-3 d-block"></i>
        {lang key='affiliatesdisabled'}
    </div>
{else}
    {include file="$template/includes/flashmessage.tpl"}

    {if $withdrawrequestsent}
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px; padding: 18px 24px; font-weight: 600; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46;">
            <i class="fas fa-check-circle fa-lg mr-2 text-success"></i>
            {lang key='affiliateswithdrawalrequestsuccessful'}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    {/if}

    <style>
    .affiliate-dashboard-wrap {
        font-family: var(--font-body, 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif);
        color: #1e293b;
        margin-bottom: 50px;
    }
    /* Hero Banner */
    .aff-hero-card {
        background: linear-gradient(135deg, #064e3b 0%, #022c22 100%);
        border-radius: 16px;
        padding: 32px 36px;
        color: #ffffff;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(6, 78, 59, 0.3);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }
    .aff-hero-card::after {
        content: '';
        position: absolute;
        right: -60px;
        bottom: -60px;
        width: 280px;
        height: 280px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.25) 0%, rgba(16, 185, 129, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .aff-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(16, 185, 129, 0.2);
        border: 1px solid rgba(52, 211, 153, 0.35);
        color: #6ee7b7;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 5px 12px;
        border-radius: 20px;
        margin-bottom: 12px;
    }
    .aff-hero-title {
        font-size: 26px;
        font-weight: 800;
        margin-bottom: 8px;
        color: #ffffff;
        line-height: 1.2;
    }
    .aff-hero-desc {
        font-size: 14.5px;
        color: #a7f3d0;
        max-width: 600px;
        line-height: 1.6;
        margin: 0;
    }
    .aff-status-pill {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 12px;
        padding: 14px 22px;
        text-align: right;
    }
    .aff-status-label {
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #cbd5e1;
        margin-bottom: 4px;
        font-weight: 600;
    }
    .aff-status-val {
        font-size: 16px;
        font-weight: 800;
        color: #34d399;
        display: flex;
        align-items: center;
        gap: 6px;
        justify-content: flex-end;
    }
    .aff-dot-pulse {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.3);
    }

    /* 4 Stat Cards Grid */
    .aff-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 28px;
    }
    .aff-stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .aff-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
    }
    .aff-stat-icon-wrap {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }
    .aff-icon-blue { background: #eff6ff; color: #2563eb; }
    .aff-icon-green { background: #ecfdf5; color: #059669; }
    .aff-icon-purple { background: #f5f3ff; color: #7c3aed; }
    .aff-icon-amber { background: #fffbeb; color: #d97706; }

    .aff-stat-content {
        flex: 1 1 auto;
        min-width: 0;
    }
    .aff-stat-label {
        font-size: 12.5px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    .aff-stat-value {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .aff-stat-meta {
        font-size: 11.5px;
        color: #94a3b8;
        margin-top: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Referral Link Section */
    .aff-link-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px 28px;
        margin-bottom: 28px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
    }
    .aff-link-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 16px;
    }
    .aff-link-title {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .aff-link-group {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }
    .aff-link-input {
        flex: 1 1 320px;
        height: 48px;
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        padding: 0 16px;
        font-size: 14px;
        font-weight: 600;
        color: #1e293b;
        cursor: text;
        font-family: monospace;
    }
    .aff-link-input:focus {
        border-color: #10b981;
        background: #ffffff;
        outline: none;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }
    .btn-copy-aff {
        height: 48px;
        padding: 0 24px;
        background: #10b981;
        border: none;
        border-radius: 10px;
        color: #ffffff;
        font-weight: 700;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(16, 185, 129, 0.3);
    }
    .btn-copy-aff:hover {
        background: #059669;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        color: #ffffff;
    }

    /* Social Share Buttons */
    .aff-share-row {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 14px;
        border-top: 1px dashed #e2e8f0;
    }
    .aff-share-label {
        font-size: 12.5px;
        font-weight: 700;
        color: #64748b;
        margin-right: 4px;
    }
    .aff-share-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
        border: 1px solid transparent;
    }
    .aff-share-btn:hover {
        transform: translateY(-1px);
        text-decoration: none;
    }
    .aff-share-wa { background: #dcfce7; color: #15803d; border-color: #bbf7d0; }
    .aff-share-fb { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
    .aff-share-tw { background: #f1f5f9; color: #0f172a; border-color: #e2e8f0; }
    .aff-share-tg { background: #e0f2fe; color: #0284c7; border-color: #bae6fd; }

    /* Payout & Withdrawal Section */
    .aff-payout-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px 28px;
        margin-bottom: 28px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
    }
    .aff-payout-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        align-items: center;
    }
    .aff-payout-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
    }
    .aff-payout-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #edf2f7;
    }
    .aff-payout-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .aff-payout-row:first-child {
        padding-top: 0;
    }
    .aff-payout-title {
        font-size: 13.5px;
        color: #475569;
        font-weight: 500;
    }
    .aff-payout-amount {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
    }
    .aff-payout-amount.active-bal {
        color: #059669;
        font-size: 17px;
    }

    .aff-withdraw-action {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding: 20px;
        background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
        border: 1.5px dashed #86efac;
        border-radius: 14px;
    }
    .btn-withdraw-req {
        background: #059669;
        border: none;
        color: #ffffff;
        font-size: 15px;
        font-weight: 800;
        padding: 12px 28px;
        border-radius: 10px;
        box-shadow: 0 4px 14px rgba(5, 150, 105, 0.35);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .btn-withdraw-req:hover:not(:disabled) {
        background: #047857;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(5, 150, 105, 0.45);
        color: #ffffff;
    }
    .btn-withdraw-req:disabled {
        background: #94a3b8;
        box-shadow: none;
        cursor: not-allowed;
        opacity: 0.7;
    }
    .aff-threshold-note {
        font-size: 12.5px;
        color: #64748b;
        margin-top: 12px;
        line-height: 1.5;
        max-width: 380px;
    }

    /* Referrals Table Card */
    .aff-table-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
    }
    .aff-table-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .aff-table-title {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .table-aff-custom {
        width: 100%;
        margin-bottom: 0;
    }
    .table-aff-custom th {
        background: #f8fafc;
        color: #475569;
        font-size: 12.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 14px 20px;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
    }
    .table-aff-custom td {
        padding: 16px 20px;
        font-size: 14px;
        vertical-align: middle;
        border-top: 1px solid #f1f5f9;
        color: #334155;
    }
    .table-aff-custom tr:hover td {
        background: #f8fafc;
    }
    .aff-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }
    .status-active-badge { background: #dcfce7; color: #15803d; }
    .status-pending-badge { background: #fef3c7; color: #b45309; }
    .status-completed-badge { background: #eff6ff; color: #1d4ed8; }

    /* Empty state */
    .aff-empty-box {
        padding: 50px 20px;
        text-align: center;
    }
    .aff-empty-icon {
        width: 64px;
        height: 64px;
        background: #ecfdf5;
        color: #059669;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin-bottom: 16px;
    }
    .aff-empty-title {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 6px;
    }
    .aff-empty-text {
        font-size: 13.5px;
        color: #64748b;
        max-width: 440px;
        margin: 0 auto 18px;
        line-height: 1.5;
    }

    @media (max-width: 991px) {
        .aff-stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .aff-payout-grid {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 576px) {
        .aff-stats-grid {
            grid-template-columns: 1fr;
        }
        .aff-hero-card {
            padding: 24px 20px;
        }
        .aff-status-pill {
            text-align: left;
            width: 100%;
        }
        .aff-status-val {
            justify-content: flex-start;
        }
    }
    </style>

    <div class="affiliate-dashboard-wrap">
        <!-- Hero Header -->
        <div class="aff-hero-card">
            <div>
                <span class="aff-badge"><i class="fas fa-gem"></i> Official Partner Program</span>
                <h1 class="aff-hero-title">Affiliate Partner Dashboard</h1>
                <p class="aff-hero-desc">
                    Earn guaranteed commissions on every customer who signs up through your link. Share your link with friends, clients, or on your social media.
                </p>
            </div>
            <div class="aff-status-pill">
                <div class="aff-status-label">Partner Status</div>
                <div class="aff-status-val">
                    <span class="aff-dot-pulse"></span> Active Partner
                </div>
            </div>
        </div>

        <!-- 4 Metric Cards -->
        <div class="aff-stats-grid">
            <!-- Clicks -->
            <div class="aff-stat-card">
                <div class="aff-stat-icon-wrap aff-icon-blue">
                    <i class="fas fa-mouse-pointer"></i>
                </div>
                <div class="aff-stat-content">
                    <div class="aff-stat-label">{lang key='affiliatesclicks'}</div>
                    <div class="aff-stat-value">{$visitors}</div>
                    <div class="aff-stat-meta">Total link visitors</div>
                </div>
            </div>

            <!-- Signups -->
            <div class="aff-stat-card">
                <div class="aff-stat-icon-wrap aff-icon-green">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="aff-stat-content">
                    <div class="aff-stat-label">{lang key='affiliatessignups'}</div>
                    <div class="aff-stat-value">{$signups}</div>
                    <div class="aff-stat-meta">Completed orders</div>
                </div>
            </div>

            <!-- Conversion Rate -->
            <div class="aff-stat-card">
                <div class="aff-stat-icon-wrap aff-icon-purple">
                    <i class="fas fa-chart-pie"></i>
                </div>
                <div class="aff-stat-content">
                    <div class="aff-stat-label">{lang key='affiliatesconversionrate'}</div>
                    <div class="aff-stat-value">{$conversionrate}%</div>
                    <div class="aff-stat-meta">Conversion efficiency</div>
                </div>
            </div>

            <!-- Available Balance -->
            <div class="aff-stat-card">
                <div class="aff-stat-icon-wrap aff-icon-amber">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="aff-stat-content">
                    <div class="aff-stat-label">Available Balance</div>
                    <div class="aff-stat-value" style="color: #059669; font-size: 19px;">{$balance}</div>
                    <div class="aff-stat-meta">Pending: {$pendingcommissions}</div>
                </div>
            </div>
        </div>

        <!-- Referral Link & Social Sharing -->
        <div class="aff-link-card">
            <div class="aff-link-header">
                <h3 class="aff-link-title">
                    <i class="fas fa-link text-success"></i> Your Unique Referral Link
                </h3>
                <span style="font-size: 13px; color: #64748b;">
                    <i class="fas fa-info-circle text-info mr-1"></i> Visitors clicking this link are automatically tracked to your account
                </span>
            </div>

            <div class="aff-link-group">
                <input type="text" id="affReferralInput" class="aff-link-input" readonly="readonly" value="{$referrallink}" onclick="this.select();">
                <button type="button" class="btn-copy-aff" id="btnCopyAffLink">
                    <i class="far fa-copy" id="copyAffIcon"></i> <span id="copyAffText">Copy Referral Link</span>
                </button>
            </div>

            <!-- Quick Social Share -->
            <div class="aff-share-row">
                <span class="aff-share-label"><i class="fas fa-share-alt mr-1"></i> Share instantly:</span>
                <a href="https://api.whatsapp.com/send?text=Get%20high-performance%20NVMe%20web%20hosting%20and%20domains%20at%20Faridpur%20Web%20Host:%20{$referrallink|escape:'url'}" target="_blank" class="aff-share-btn aff-share-wa">
                    <i class="fab fa-whatsapp"></i> WhatsApp
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={$referrallink|escape:'url'}" target="_blank" class="aff-share-btn aff-share-fb">
                    <i class="fab fa-facebook-f"></i> Facebook
                </a>
                <a href="https://twitter.com/intent/tweet?text=Fast%20NVMe%20Cloud%20Hosting%20and%20Domains&url={$referrallink|escape:'url'}" target="_blank" class="aff-share-btn aff-share-tw">
                    <i class="fab fa-twitter"></i> X (Twitter)
                </a>
                <a href="https://t.me/share/url?url={$referrallink|escape:'url'}&text=Check%20out%20Faridpur%20Web%20Host" target="_blank" class="aff-share-btn aff-share-tg">
                    <i class="fab fa-telegram-plane"></i> Telegram
                </a>
            </div>
        </div>

        <!-- Commissions & Withdrawal Center -->
        <div class="aff-payout-card">
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin-bottom: 18px; display:flex; align-items:center; gap:8px;">
                <i class="fas fa-hand-holding-usd text-success"></i> Commissions &amp; Payout Center
            </h3>
            <div class="aff-payout-grid">
                <!-- Breakdown Table -->
                <div class="aff-payout-box">
                    <div class="aff-payout-row">
                        <span class="aff-payout-title">{lang key='affiliatescommissionsavailable'}</span>
                        <span class="aff-payout-amount active-bal">{$balance}</span>
                    </div>
                    <div class="aff-payout-row">
                        <span class="aff-payout-title">{lang key='affiliatescommissionspending'}</span>
                        <span class="aff-payout-amount" style="color: #d97706;">{$pendingcommissions}</span>
                    </div>
                    <div class="aff-payout-row">
                        <span class="aff-payout-title">{lang key='affiliateswithdrawn'}</span>
                        <span class="aff-payout-amount" style="color: #2563eb;">{$withdrawn}</span>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="aff-withdraw-action">
                    {if !$withdrawrequestsent}
                        <form method="POST" action="{$smarty.server.PHP_SELF}" style="margin: 0;">
    <input type="hidden" name="token" value="{$token}" />
                            <input type="hidden" name="action" value="withdrawrequest" />
                            <button type="submit" class="btn-withdraw-req {if !$withdrawlevel}disabled{/if}" {if !$withdrawlevel}disabled="disabled"{/if}>
                                <i class="fas fa-university"></i> {lang key='affiliatesrequestwithdrawal'}
                            </button>
                        </form>
                        {if !$withdrawlevel}
                            <p class="aff-threshold-note">
                                <i class="fas fa-lock mr-1 text-muted"></i>
                                {lang key="affiliateWithdrawalSummary" amountForWithdrawal=$affiliatePayoutMinimum}
                            </p>
                        {else}
                            <p class="aff-threshold-note text-success font-weight-bold">
                                <i class="fas fa-check-circle mr-1"></i> You have reached the minimum balance required to request a payout!
                            </p>
                        {/if}
                    {else}
                        <div class="text-success font-weight-bold" style="font-size: 15px;">
                            <i class="fas fa-clock mr-1"></i> Withdrawal request is currently being processed by billing.
                        </div>
                    {/if}
                </div>
            </div>
        </div>

        <!-- Referrals List Table -->
        <div class="aff-table-card">
            <div class="aff-table-header">
                <h3 class="aff-table-title">
                    <i class="fas fa-list-alt text-success"></i> Your Referrals &amp; Earnings History
                </h3>
                <span class="badge badge-light" style="font-size: 13px; padding: 6px 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
                    {if $referrals}{$referrals|count}{else}0{/if} Referrals Recorded
                </span>
            </div>

            {if $referrals && $referrals|count > 0}
                <div class="table-responsive">
                    <table class="table table-aff-custom">
                        <thead>
                            <tr>
                                <th>{lang key='affiliatessignupdate'}</th>
                                <th>{lang key='orderproduct'}</th>
                                <th>{lang key='affiliatesamount'}</th>
                                <th>{lang key='affiliatescommission'}</th>
                                <th class="text-center">{lang key='affiliatesstatus'}</th>
                            </tr>
                        </thead>
                        <tbody>
                            {foreach $referrals as $referral}
                                <tr>
                                    <td>
                                        <i class="far fa-calendar-alt text-muted mr-1"></i>
                                        <strong>{$referral.date}</strong>
                                    </td>
                                    <td>
                                        <span style="font-weight: 600; color: #0f172a;">{$referral.service}</span>
                                    </td>
                                    <td>{$referral.amountdesc}</td>
                                    <td>
                                        <span style="font-weight: 700; color: #059669;">{$referral.commission}</span>
                                    </td>
                                    <td class="text-center">
                                        {if $referral.rawstatus|strtolower == 'active'}
                                            <span class="aff-status-badge status-active-badge">
                                                <i class="fas fa-check-circle"></i> {$referral.status}
                                            </span>
                                        {elseif $referral.rawstatus|strtolower == 'pending'}
                                            <span class="aff-status-badge status-pending-badge">
                                                <i class="fas fa-clock"></i> {$referral.status}
                                            </span>
                                        {else}
                                            <span class="aff-status-badge status-completed-badge">
                                                <i class="fas fa-info-circle"></i> {$referral.status}
                                            </span>
                                        {/if}
                                    </td>
                                </tr>
                            {/foreach}
                        </tbody>
                    </table>
                </div>
            {else}
                <div class="aff-empty-box">
                    <div class="aff-empty-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <div class="aff-empty-title">No referrals recorded yet</div>
                    <p class="aff-empty-text">
                        Share your unique referral link with your network or clients. When they sign up for domain or web hosting packages, your commissions will appear right here!
                    </p>
                    <button type="button" class="btn btn-sm btn-outline-success font-weight-bold" style="border-radius: 8px; padding: 8px 18px;" onclick="document.getElementById('affReferralInput').focus(); document.getElementById('affReferralInput').select();">
                        <i class="far fa-copy mr-1"></i> Get Your Referral Link
                    </button>
                </div>
            {/if}
        </div>

        {if $affiliatelinkscode}
            <div class="aff-link-card" style="margin-top: 28px;">
                <h3 class="aff-link-title" style="margin-bottom: 14px;">
                    <i class="fas fa-code text-success"></i> {lang key='affiliateslinktous'}
                </h3>
                <p style="font-size: 13.5px; color: #64748b; margin-bottom: 16px;">
                    Paste the following HTML code directly into your website, blog, or marketing banners:
                </p>
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 18px; text-align: center;">
                    {$affiliatelinkscode}
                </div>
            </div>
        {/if}
    </div>

    <script>
    (function() {
        var btnCopy = document.getElementById("btnCopyAffLink");
        var input = document.getElementById("affReferralInput");
        var copyText = document.getElementById("copyAffText");
        var copyIcon = document.getElementById("copyAffIcon");

        if (btnCopy && input) {
            btnCopy.addEventListener("click", function() {
                input.select();
                input.setSelectionRange(0, 99999);
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(input.value).then(function() {
                        copySuccess();
                    }).catch(function() {
                        document.execCommand("copy");
                        copySuccess();
                    });
                } else {
                    document.execCommand("copy");
                    copySuccess();
                }
            });
        }

        function copySuccess() {
            if (!copyText) return;
            copyText.textContent = "Copied to Clipboard!";
            copyIcon.className = "fas fa-check";
            btnCopy.style.background = "#059669";
            setTimeout(function() {
                copyText.textContent = "Copy Referral Link";
                copyIcon.className = "far fa-copy";
                btnCopy.style.background = "#10b981";
            }, 2500);
        }
    })();
    </script>
{/if}
