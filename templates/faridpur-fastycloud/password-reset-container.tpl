{* FARIDPUR FASTYCLOUD - MODERN PASSWORD RESET CONTAINER (PutulHost style) *}

{literal}
<style>
/* ── Full-screen override ── */
.site-header, header, .navbar, #header, nav.navbar,
.whmcs-client-header, .client-header, .fasty-page-header,
#footer, footer, .site-footer, .breadcrumb { display: none !important; }

#main-body, body > .container, body > main {
    padding: 0 !important;
    margin: 0 !important;
    max-width: none !important;
    width: 100% !important;
}

:root {
    --primary: #065f46;
    --primary-dark: #064e3b;
    --primary-light: #047857;
    --accent: #a3e635;
    --dark: #0f172a;
}

.pw-shell {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: flex;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    background: #f1f5f9;
    overflow: hidden;
}

/* LEFT PANEL */
.pw-left {
    flex: 0 0 44%;
    background: linear-gradient(155deg, #064e3b 0%, #065f46 50%, #047857 100%);
    color: #fff;
    padding: 48px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
}

.pw-left::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 80% 60% at 20% 10%, rgba(16,185,129,.2), transparent),
                radial-gradient(ellipse 60% 50% at 80% 80%, rgba(163,230,53,.15), transparent);
    pointer-events: none;
}

.pw-left::after {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
    background-size: 38px 38px;
    pointer-events: none;
}

.pw-circle {
    position: absolute;
    bottom: -120px; right: -120px;
    width: 400px; height: 400px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.08);
    z-index: 0;
}

.pw-circle2 {
    position: absolute;
    bottom: -170px; right: -170px;
    width: 540px; height: 540px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.04);
    z-index: 0;
}

.pw-brand {
    position: relative;
    z-index: 2;
}

.pw-brand img {
    max-height: 52px;
    max-width: 230px;
    height: auto;
    object-fit: contain;
    display: block;
}

.pw-brand-fallback {
    font-size: 22px;
    font-weight: 800;
    color: #fff;
    letter-spacing: -0.5px;
}

.pw-left-body {
    position: relative;
    z-index: 2;
}

.pw-tag {
    font-size: 11px;
    font-weight: 700;
    color: #a3e635;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 14px;
    display: block;
}

.pw-h {
    font-size: 32px;
    font-weight: 800;
    color: #fff;
    line-height: 1.25;
    margin-bottom: 14px;
}

.pw-h span {
    color: #a3e635;
}

.pw-sub {
    font-size: 14px;
    color: rgba(255,255,255,0.8);
    line-height: 1.6;
    margin-bottom: 30px;
}

.pw-feat {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 18px;
}

.pw-feat-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: rgba(255,255,255,0.12);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: #a3e635;
    flex-shrink: 0;
}

.pw-feat-text strong {
    display: block;
    font-size: 14px;
    font-weight: 700;
    color: #fff;
}

.pw-feat-text span {
    font-size: 12px;
    color: rgba(255,255,255,0.7);
}

.pw-left-footer {
    position: relative;
    z-index: 2;
    font-size: 12px;
    color: rgba(255,255,255,0.6);
}

/* RIGHT PANEL */
.pw-right {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 40px 24px;
    background: #f8fafc;
    overflow-y: auto;
}

.pw-card {
    width: 100%;
    max-width: 480px;
    background: #fff;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.06), 0 1px 4px rgba(0,0,0,0.04);
    border: 1px solid #e2e8f0;
}

.pw-card .form-control {
    height: 48px;
    border-radius: 10px;
    border: 1.5px solid #cbd5e1;
    padding: 10px 16px;
    font-size: 14px;
}

.pw-card .form-control:focus {
    border-color: #059669;
    box-shadow: 0 0 0 3px rgba(5,150,105,0.15);
}

.pw-card .btn-primary {
    background: linear-gradient(135deg, #065f46 0%, #047857 100%);
    border: none;
    border-radius: 10px;
    height: 48px;
    font-weight: 700;
    font-size: 15px;
    width: 100%;
    transition: all 0.2s;
    box-shadow: 0 4px 14px rgba(6,95,70,0.25);
}

.pw-card .btn-primary:hover {
    background: linear-gradient(135deg, #064e3b 0%, #065f46 100%);
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(6,95,70,0.35);
}

.pw-card .input-group-text {
    border-radius: 10px 0 0 10px;
    border: 1.5px solid #cbd5e1;
    border-right: none;
    background: #f1f5f9;
    color: #64748b;
}

.pw-back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #64748b;
    font-weight: 600;
    text-decoration: none;
    margin-top: 24px;
    transition: color 0.2s;
}

.pw-back-link:hover {
    color: #047857;
    text-decoration: none;
}

/* Password field wrapper & inside eye button */
.pw-field-wrap {
    position: relative;
    width: 100%;
}

.pw-eye-btn {
    position: absolute !important;
    right: 12px !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 34px !important;
    height: 34px !important;
    cursor: pointer !important;
    color: #94a3b8 !important;
    background: transparent !important;
    border: none !important;
    font-size: 15px !important;
    z-index: 10 !important;
    padding: 0 !important;
    outline: none !important;
    box-shadow: none !important;
    transition: all 0.2s ease !important;
    border-radius: 6px !important;
}

.pw-eye-btn:hover,
.pw-eye-btn:focus {
    color: #059669 !important;
    background: rgba(5, 150, 105, 0.08) !important;
    outline: none !important;
}

/* Save Changes & Cancel Buttons Row */
.pw-actions-row {
    display: flex;
    gap: 12px;
    align-items: center;
    margin-top: 22px;
}

.pw-card .btn-save-changes {
    flex: 2 !important;
    height: 48px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    border-radius: 10px !important;
    font-weight: 700 !important;
    font-size: 15px !important;
    color: #ffffff !important;
    background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
    border: none !important;
    box-shadow: 0 4px 14px rgba(5, 150, 105, 0.28) !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    text-decoration: none !important;
    width: auto !important;
}

.pw-card .btn-save-changes:hover:not(:disabled) {
    background: linear-gradient(135deg, #047857 0%, #064e3b 100%) !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 6px 20px rgba(5, 150, 105, 0.4) !important;
    color: #ffffff !important;
}

.pw-card .btn-save-changes:disabled {
    opacity: 0.65 !important;
    cursor: not-allowed !important;
    box-shadow: none !important;
    transform: none !important;
}

.pw-card .btn-cancel-reset {
    flex: 1 !important;
    height: 48px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px !important;
    border-radius: 10px !important;
    font-weight: 600 !important;
    font-size: 14.5px !important;
    color: #475569 !important;
    background: #f8fafc !important;
    border: 1.5px solid #cbd5e1 !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    text-decoration: none !important;
    width: auto !important;
}

.pw-card .btn-cancel-reset:hover {
    background: #f1f5f9 !important;
    border-color: #94a3b8 !important;
    color: #0f172a !important;
    transform: translateY(-1px) !important;
}

@media (max-width: 480px) {
    .pw-actions-row {
        flex-direction: column-reverse;
        gap: 10px;
    }
    .pw-card .btn-save-changes,
    .pw-card .btn-cancel-reset {
        width: 100% !important;
        flex: 1 1 100% !important;
    }
}

/* RESPONSIVE */
@media (max-width: 991px) {
    .pw-left { display: none; }
    .pw-right { padding: 24px 16px; }
    .pw-card { padding: 30px 20px; box-shadow: none; border: none; background: transparent; }
}
</style>
{/literal}

<div class="pw-shell">
    <!-- LEFT PANEL -->
    <div class="pw-left">
        <div class="pw-circle"></div>
        <div class="pw-circle2"></div>

        <div class="pw-brand">
            <a href="{$WEB_ROOT}/index.php" title="{$companyname}">
                {if $themeSettings.logo_white_url}
                    <img src="{$WEB_ROOT}/{$themeSettings.logo_white_url}" alt="{$companyname}" onerror="this.src='{$WEB_ROOT}/templates/{$template}/img/logo-white.svg';" />
                {else}
                    <img src="{$WEB_ROOT}/templates/{$template}/img/logo-white.svg" alt="{$companyname}" />
                {/if}
            </a>
        </div>

        <div class="pw-left-body">
            <span class="pw-tag">Account Recovery</span>
            <h1 class="pw-h">Reset Your <span>Password</span><br>Securely</h1>
            <p class="pw-sub">Enter your email and we'll send you a secure verification link to get back into your account in minutes.</p>

            <div class="pw-feat">
                <div class="pw-feat-icon"><i class="fas fa-key"></i></div>
                <div class="pw-feat-text">
                    <strong>Secure Reset Token</strong>
                    <span>Encrypted verification sent to your email</span>
                </div>
            </div>

            <div class="pw-feat">
                <div class="pw-feat-icon"><i class="fas fa-bolt"></i></div>
                <div class="pw-feat-text">
                    <strong>Fast &amp; Simple</strong>
                    <span>Regain access to your services immediately</span>
                </div>
            </div>

            <div class="pw-feat">
                <div class="pw-feat-icon"><i class="fas fa-shield-alt"></i></div>
                <div class="pw-feat-text">
                    <strong>24/7 Protected</strong>
                    <span>Enterprise-grade account defense &amp; security</span>
                </div>
            </div>
        </div>

        <div class="pw-left-footer">
            &copy; {$smarty.now|date_format:"%Y"} {$companyname}. All rights reserved.
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="pw-right">
        <div class="pw-card">
            {if $loggedin && $innerTemplate}
                {include file="$template/includes/alert.tpl" type="error" msg="{lang key='noPasswordResetWhenLoggedIn'}" textcenter=true}
            {else}
                {if $successMessage}
                    {include file="$template/includes/alert.tpl" type="success" msg=$successTitle textcenter=true}
                    <p style="color: #475569; font-size: 14px; margin-top: 15px; text-align: center;">{$successMessage}</p>
                {else}
                    {if $errorMessage}
                        {include file="$template/includes/alert.tpl" type="error" msg=$errorMessage textcenter=true}
                    {/if}
                    {if $innerTemplate}
                        {include file="$template/password-reset-$innerTemplate.tpl"}
                    {/if}
                {/if}
            {/if}

            <div class="text-center">
                <a href="{$WEB_ROOT}/login.php" class="pw-back-link">
                    <i class="fas fa-arrow-left"></i> Return to Client Login
                </a>
            </div>
        </div>
    </div>
</div>
