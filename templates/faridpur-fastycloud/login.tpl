{* FARIDPUR FASTYCLOUD - MODERN LOGIN PAGE (PutulHost style) *}

{literal}
<style>
/* ΓöÇΓöÇ Full-screen login override ΓöÇΓöÇ */
.site-header, header, .navbar, #header, nav.navbar,
.whmcs-client-header, .client-header,
#footer, footer, .site-footer { display: none !important; }

#main-body, body > .container, body > main {
    padding: 0 !important;
    margin: 0 !important;
    max-width: none !important;
}

/* ΓöÇΓöÇ Root Variables ΓöÇΓöÇ */
:root {
    --primary: #065f46;
    --primary-dark: #064e3b;
    --primary-light: #047857;
    --accent: #a3e635;
    --blue: #0090e0;
    --blue-dark: #0055cc;
    --white: #ffffff;
    --slate-50: #f8fafc;
    --slate-100: #f1f5f9;
    --slate-200: #e2e8f0;
    --slate-400: #94a3b8;
    --slate-600: #475569;
    --slate-800: #1e293b;
    --dark: #0f172a;
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    background: var(--slate-100);
}

/* ΓöÇΓöÇ Google Fonts ΓöÇΓöÇ */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

/* ΓöÇΓöÇ Wrapper ΓöÇΓöÇ */
.lp-wrapper {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: flex;
    font-family: 'Inter', sans-serif;
    background: var(--slate-100);
    overflow: hidden;
}

.lp-container {
    display: flex;
    width: 100%;
    height: 100%;
}

/* ΓöÇΓöÇ LEFT SIDE ΓöÇΓöÇ */
.lp-left {
    flex: 0 0 44%;
    background: linear-gradient(155deg, var(--primary-dark) 0%, var(--primary) 50%, var(--primary-light) 100%);
    color: #fff;
    padding: 48px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
}

.lp-left::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 80% 60% at 20% 10%, rgba(16,185,129,.18), transparent),
               radial-gradient(ellipse 60% 50% at 80% 80%, rgba(163,230,53,.14), transparent);
    pointer-events: none;
}

.lp-left::after {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
    background-size: 38px 38px;
    pointer-events: none;
}

.lp-left-circle {
    position: absolute;
    bottom: -120px; right: -120px;
    width: 400px; height: 400px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.07);
    z-index: 0;
}
.lp-left-circle2 {
    position: absolute;
    bottom: -170px; right: -170px;
    width: 540px; height: 540px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.04);
    z-index: 0;
}

.lp-brand {
    position: relative;
    z-index: 2;
}
.lp-brand img {
    max-height: 52px;
    max-width: 230px;
    height: auto;
    object-fit: contain;
    display: block;
}
.lp-brand-text {
    font-size: 22px;
    font-weight: 800;
    color: #fff;
    letter-spacing: -.5px;
}

.lp-hero {
    position: relative;
    z-index: 2;
}
.lp-tag {
    font-size: 11px;
    font-weight: 700;
    color: rgba(163,230,53,.9);
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 16px;
    display: block;
}
.lp-hero h2 {
    font-size: 28px;
    font-weight: 900;
    line-height: 1.25;
    margin: 0 0 14px;
    color: #fff;
}
.lp-hero h2 span { color: #a3e635; }
.lp-hero > p {
    font-size: 14px;
    color: rgba(255,255,255,.55);
    margin: 0 0 28px;
    line-height: 1.65;
}

.lp-feature {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 14px;
    padding: 4px 0;
    transition: transform .2s;
}
.lp-feature:hover { transform: translateX(4px); }
.lp-feature-ic {
    width: 42px; height: 42px;
    border-radius: 11px;
    background: linear-gradient(135deg, rgba(56,189,248,.22), rgba(56,189,248,.07));
    border: 1px solid rgba(56,189,248,.22);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    font-size: 16px;
    color: #7dd3fc;
}
.lp-feature-title {
    font-size: 14px;
    font-weight: 700;
    color: #fff;
    display: block;
    line-height: 1.3;
}
.lp-feature-sub {
    font-size: 12px;
    color: rgba(255,255,255,.42);
    display: block;
    margin-top: 2px;
}

.lp-footer-text {
    position: relative;
    z-index: 2;
    font-size: 12px;
    color: rgba(255,255,255,.28);
}

/* ΓöÇΓöÇ RIGHT SIDE ΓöÇΓöÇ */
.lp-right {
    flex: 1;
    padding: 32px 24px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: var(--slate-100);
    overflow-y: auto;
}

.lp-card {
    width: 100%;
    max-width: 500px;
    background: #fff;
    border-radius: 20px;
    padding: 36px 40px 40px;
    box-shadow: 0 4px 24px rgba(15,23,42,.08), 0 1px 4px rgba(15,23,42,.05);
}

/* Animated top bar */
.lp-topline {
    height: 3px;
    border-radius: 999px;
    margin-bottom: 24px;
    background: linear-gradient(90deg, #0080e0, #00c6f7 50%, #7c3aed);
    background-size: 200% 100%;
    animation: lpShift 3.5s linear infinite;
}
@keyframes lpShift { to { background-position: 200% 0; } }

.lp-card-header {
    margin-bottom: 24px;
}
.lp-card-header h3 {
    font-size: 22px;
    font-weight: 800;
    color: var(--dark);
    margin: 0 0 4px;
}
.lp-card-header p {
    color: var(--slate-400);
    font-size: 13px;
    margin: 0;
}

/* Form */
.lp-form .form-group {
    margin-bottom: 16px;
}
.lp-form label {
    display: block;
    margin-bottom: 7px;
    font-size: 13px;
    font-weight: 600;
    color: var(--slate-600);
}
.lp-pw-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 7px;
}
.lp-pw-header label { margin-bottom: 0; }
.lp-forgot-link {
    font-size: 13px;
    color: var(--slate-800);
    font-weight: 500;
    text-decoration: none;
}
.lp-forgot-link:hover { color: var(--primary); text-decoration: underline; }

.lp-input-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.lp-form .form-control {
    width: 100%;
    height: 47px;
    padding: 10px 44px 10px 16px;
    border: 1.5px solid var(--slate-200);
    border-radius: 10px;
    font-size: 14px;
    color: var(--slate-800);
    background: var(--slate-50);
    transition: all .18s;
    box-shadow: none;
    font-family: 'Inter', sans-serif;
}
.lp-form .form-control:focus {
    border-color: #3b9edd;
    outline: none;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(59,158,221,.12);
}
.lp-form .form-control::placeholder { color: #cbd5e1; }

.lp-eye-btn {
    position: absolute;
    right: 13px;
    cursor: pointer;
    color: var(--slate-400);
    font-size: 14px;
    background: none;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
}
.lp-eye-btn:hover { color: var(--slate-600); }

.lp-remember {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: var(--slate-600);
    cursor: pointer;
    margin-bottom: 16px;
}
.lp-remember input[type=checkbox] {
    accent-color: var(--primary);
    width: 16px; height: 16px;
    cursor: pointer;
}

/* Alerts */
.lp-alert {
    padding: 12px 16px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.lp-alert-danger { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
.lp-alert-info { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }

/* Submit button */
.lp-btn-submit {
    width: 100%;
    height: 48px;
    border: none;
    border-radius: 11px;
    font-size: 14.5px;
    font-weight: 700;
    letter-spacing: .2px;
    color: #fff;
    background: linear-gradient(135deg, #0090e0 0%, #0055cc 100%);
    box-shadow: 0 4px 20px rgba(0,100,210,.28);
    cursor: pointer;
    transition: transform .2s, box-shadow .2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-family: 'Inter', sans-serif;
    margin-bottom: 0;
}
.lp-btn-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 28px rgba(0,100,210,.38);
    background: linear-gradient(135deg, #009ef5, #0060e0);
}

/* Bottom register link */
.lp-card-footer {
    text-align: center;
    margin-top: 22px;
    font-size: 13px;
    color: var(--slate-400);
    border-top: 1px solid var(--slate-100);
    padding-top: 18px;
}
.lp-card-footer a {
    color: var(--primary);
    font-weight: 700;
    text-decoration: none;
}
.lp-card-footer a:hover { text-decoration: underline; }

/* Captcha */
.lp-captcha { display: flex; justify-content: center; margin-bottom: 16px; }

.lp-mobile-logo { display: none; }

/* ΓöÇΓöÇ RESPONSIVE ΓöÇΓöÇ */
@media (max-width: 991px) {
    .lp-left { display: none; }
    .lp-right { padding: 24px 16px; }
    .lp-mobile-logo { display: block !important; }
}
@media (max-width: 480px) {
    .lp-card { padding: 28px 20px 30px; border-radius: 16px; }
    .lp-card-header h3 { font-size: 20px; }
}
/* Social Signin Styles */
.social-signin-btns {
    display: flex;
    flex-direction: column;
    gap: 10px;
    align-items: stretch;
    width: 100%;
}
.social-signin-btns > div,
.social-signin-btns > a,
.social-signin-btns > button,
.social-signin-btns .btn {
    width: 100% !important;
    border-radius: 10px !important;
    box-sizing: border-box !important;
    text-align: center;
}
</style>
{/literal}

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<div class="lp-wrapper">
    <div class="lp-container">

        <!-- LEFT PANEL -->
        <div class="lp-left">
            <div class="lp-left-circle"></div>
            <div class="lp-left-circle2"></div>

            <!-- Brand / Logo -->
            <div class="lp-brand">
                <a href="{$WEB_ROOT}/index.php" title="{$companyname}">
                    {if $themeSettings.logo_white_url}
                        <img src="{$WEB_ROOT}/{$themeSettings.logo_white_url}" alt="{$companyname}" onerror="this.src='{$WEB_ROOT}/templates/{$template}/img/logo-white.svg';" />
                    {else}
                        <img src="{$WEB_ROOT}/templates/{$template}/img/logo-white.svg" alt="{$companyname}" />
                    {/if}
                </a>
            </div>

            <!-- Hero Content -->
            <div class="lp-hero">
                <span class="lp-tag">Client Area</span>
                <h2>Welcome Back to<br><span>{$companyname}</span></h2>
                <p>Manage your domains, hosting & services all in one place. Secure, fast and reliable.</p>

                <div class="lp-feature">
                    <div class="lp-feature-ic"><i class="fas fa-globe"></i></div>
                    <div>
                        <span class="lp-feature-title">Domain Management</span>
                        <span class="lp-feature-sub">Register, renew & transfer domains</span>
                    </div>
                </div>
                <div class="lp-feature">
                    <div class="lp-feature-ic"><i class="fas fa-server"></i></div>
                    <div>
                        <span class="lp-feature-title">Web Hosting Control</span>
                        <span class="lp-feature-sub">Manage your hosting with cPanel</span>
                    </div>
                </div>
                <div class="lp-feature">
                    <div class="lp-feature-ic"><i class="fas fa-headset"></i></div>
                    <div>
                        <span class="lp-feature-title">24/7 Support</span>
                        <span class="lp-feature-sub">Bangla & English support team</span>
                    </div>
                </div>
                <div class="lp-feature">
                    <div class="lp-feature-ic"><i class="fas fa-shield-alt"></i></div>
                    <div>
                        <span class="lp-feature-title">Secure & Reliable</span>
                        <span class="lp-feature-sub">SSL secured & 99.9% uptime</span>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="lp-footer-text">
                &copy; {$smarty.now|date_format:"%Y"} {$companyname}. All rights reserved.
            </div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="lp-right">
            <div class="lp-card">

                <!-- Mobile Logo -->
                <div class="lp-mobile-logo" style="text-align: center; margin-bottom: 20px;">
                    <a href="{$WEB_ROOT}/index.php" title="{$companyname}">
                        {if $themeSettings.logo_url}
                            <img src="{$WEB_ROOT}/{$themeSettings.logo_url}" alt="{$companyname}" style="max-height: 48px; max-width: 220px; height: auto;" onerror="this.src='{$WEB_ROOT}/templates/{$template}/img/logo.svg';" />
                        {else}
                            <img src="{$WEB_ROOT}/templates/{$template}/img/logo.svg" alt="{$companyname}" style="max-height: 48px; max-width: 220px; height: auto;" />
                        {/if}
                    </a>
                </div>

                <div class="lp-topline"></div>

                                <div class="providerLinkingFeedback"></div>
                {if $remote_auth_prelinked}
                    <div class="lp-alert lp-alert-warning" style="margin-bottom: 16px;">
                        <i class="fas fa-exclamation-triangle"></i>
                        <div>{lang key='remoteAuthn.oneTimeAuthRequired'}</div>
                    </div>
                {/if}
<div class="lp-card-header">
                    <h3>Welcome back</h3>
                    <p>Sign in to your account to continue</p>
                </div>

                {assign var="loginAlertShown" value=false}

                {if $message = get_flash_message()}
                    {assign var="loginAlertShown" value=true}
                    <div class="lp-alert lp-alert-{if $message.type == 'error'}danger{elseif $message.type == 'success'}success{elseif $message.type == 'warning'}warning{else}info{/if}">
                        <i class="fas {if $message.type == 'error'}fa-exclamation-circle{elseif $message.type == 'success'}fa-check-circle{else}fa-info-circle{/if}"></i>
                        <div>{$message.text}</div>
                    </div>
                {/if}

                {if !$loginAlertShown}
                    {if $loginFlashMessage}
                        <div class="lp-alert lp-alert-{if $loginFlashMessage.type == 'error'}danger{elseif $loginFlashMessage.type == 'success'}success{elseif $loginFlashMessage.type == 'warning'}warning{else}info{/if}">
                            <i class="fas {if $loginFlashMessage.type == 'error'}fa-exclamation-circle{elseif $loginFlashMessage.type == 'success'}fa-check-circle{else}fa-info-circle{/if}"></i>
                            <div>{$loginFlashMessage.text}</div>
                        </div>
                    {elseif $loginErrorMessage}
                        <div class="lp-alert lp-alert-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            <div>{$loginErrorMessage}</div>
                        </div>
                    {elseif $errormessage}
                        <div class="lp-alert lp-alert-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            <div>{$errormessage}</div>
                        </div>
                    {elseif $incorrect}
                        <div class="lp-alert lp-alert-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            <div>{$LANG.loginincorrect|default:"Login Details Incorrect. Please try again."}</div>
                        </div>
                    {elseif $verificationId && empty($transientDataName)}
                        <div class="lp-alert lp-alert-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            <div>{$LANG.verificationKeyExpired}</div>
                        </div>
                    {elseif $ssoredirect}
                        <div class="lp-alert lp-alert-info">
                            <i class="fas fa-info-circle"></i>
                            <div>{$LANG.sso.redirectafterlogin}</div>
                        </div>
                    {/if}
                {/if}

                <form method="post" action="{routePath('login-validate')}" class="lp-form" role="form" id="loginForm">
                    <input type="hidden" name="token" value="{$token}" />
                    {if $goto}<input type="hidden" name="goto" value="{$goto}" />{/if}

                    <!-- Email -->
                    <div class="form-group">
                        <label for="lpEmail">{$LANG.clientareaemail}</label>
                        <div class="lp-input-wrap">
                            <input type="email" name="username" id="lpEmail" class="form-control"
                                   placeholder="name@example.com" autofocus required autocomplete="email">
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <div class="lp-pw-header">
                            <label for="lpPassword">{$LANG.clientareapassword}</label>
                            <a href="{$WEB_ROOT}/index.php?rp=/password/reset" class="lp-forgot-link">Forgot Password?</a>
                        </div>
                        <div class="lp-input-wrap">
                            <input type="password" name="password" id="lpPassword" class="form-control"
                                   placeholder="Your account password" autocomplete="current-password" required>
                            <button type="button" class="lp-eye-btn" onclick="toggleLpPassword()" id="lpEyeBtn" title="Toggle password visibility">
                                <i class="fas fa-eye-slash" id="lpEyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <label class="lp-remember">
                        <input type="checkbox" name="rememberme" id="lpRemember">
                        {$LANG.loginrememberme}
                    </label>

                    {if $captcha && $captcha->isEnabled()}
                        <div class="lp-captcha" style="margin-bottom:14px;">{include file="$template/includes/captcha.tpl"}</div>
                    {/if}

                    <button type="submit" class="lp-btn-submit">
                        <i class="fas fa-sign-in-alt"></i> {$LANG.loginbutton}
                    </button>
                </form>

                {if $linkableProviders}
                    <div class="lp-social-wrap" style="margin-top: 20px;">
                        <div style="display: flex; align-items: center; margin: 16px 0;">
                            <div style="flex: 1; height: 1px; background: #e2e8f0;"></div>
                            <span style="padding: 0 12px; font-size: 12px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px;">Or sign in with</span>
                            <div style="flex: 1; height: 1px; background: #e2e8f0;"></div>
                        </div>
                        {include file="$template/includes/linkedaccounts.tpl" linkContext="login" customFeedback=true}
                    </div>
                {/if}

                <div class="lp-card-footer">
                    <span>Don't have an account?</span>
                    <a href="{$WEB_ROOT}/register.php" style="margin-left:6px; color: #059669; font-weight: 700;">Create a New Account</a>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function toggleLpPassword() {
    var pw = document.getElementById('lpPassword');
    var icon = document.getElementById('lpEyeIcon');
    if (!pw || !icon) return;
    if (pw.type === 'password') {
        pw.type = 'text';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    } else {
        pw.type = 'password';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    }
}
</script>


