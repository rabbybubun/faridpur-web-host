{* FARIDPUR FASTYCLOUD - MODERN CLIENT REGISTRATION (PutulHost style) *}

{if in_array('state', $optionalFields)}
    <script>
        var statesTab = 10,
            stateNotRequired = true;
    </script>
{/if}

<script src="{$BASE_PATH_JS}/StatesDropdown.js"></script>
<script src="{$BASE_PATH_JS}/PasswordStrength.js"></script>
<script>
    window.langPasswordStrength = "{lang key='pwstrength'}";
    window.langPasswordWeak = "{lang key='pwstrengthweak'}";
    window.langPasswordModerate = "{lang key='pwstrengthmoderate'}";
    window.langPasswordStrong = "{lang key='pwstrengthstrong'}";
    jQuery(document).ready(function() {
        jQuery("#inputNewPassword1").keyup(registerFormPasswordStrengthFeedback);
    });
</script>

{literal}
<style>
/* ── Full-screen registration override ── */
.site-header, header, .navbar, #header, nav.navbar,
.whmcs-client-header, .client-header, .fasty-page-header,
#footer, footer, .site-footer, .breadcrumb,
.sidebar, .sidebar-primary, .sidebar-secondary, #sidebar { display: none !important; }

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
}

.reg-wrapper {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: flex;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    background: #f1f5f9;
    overflow: hidden;
}

/* LEFT PANEL (Fixed Branding & Perks) */
.reg-left {
    flex: 0 0 38%;
    background: linear-gradient(155deg, #064e3b 0%, #065f46 50%, #047857 100%);
    color: #fff;
    padding: 48px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
}

.reg-left::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 80% 60% at 20% 10%, rgba(16,185,129,.2), transparent),
                radial-gradient(ellipse 60% 50% at 80% 80%, rgba(163,230,53,.15), transparent);
    pointer-events: none;
}

.reg-left::after {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
    background-size: 38px 38px;
    pointer-events: none;
}

.reg-circle {
    position: absolute;
    bottom: -120px; right: -120px;
    width: 400px; height: 400px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.08);
    z-index: 0;
}

.reg-brand {
    position: relative;
    z-index: 2;
}

.reg-brand img {
    max-height: 52px;
    max-width: 230px;
    height: auto;
    object-fit: contain;
    display: block;
}

.reg-left-body {
    position: relative;
    z-index: 2;
}

.reg-tag {
    font-size: 11px;
    font-weight: 700;
    color: #a3e635;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 14px;
    display: block;
}

.reg-h {
    font-size: 32px;
    font-weight: 800;
    color: #fff;
    line-height: 1.25;
    margin-bottom: 14px;
}

.reg-h span {
    color: #a3e635;
}

.reg-sub {
    font-size: 14px;
    color: rgba(255,255,255,0.85);
    line-height: 1.6;
    margin-bottom: 32px;
}

.reg-feat {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 18px;
}

.reg-feat-icon {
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

.reg-feat-text strong {
    display: block;
    font-size: 14px;
    font-weight: 700;
    color: #fff;
}

.reg-feat-text span {
    font-size: 12px;
    color: rgba(255,255,255,0.7);
}

.reg-left-footer {
    position: relative;
    z-index: 2;
    font-size: 12px;
    color: rgba(255,255,255,0.6);
}

/* RIGHT PANEL (Scrollable Form) */
.reg-right {
    flex: 1;
    overflow-y: auto;
    padding: 40px 30px;
    background: #f8fafc;
}

.reg-content-wrap {
    max-width: 720px;
    margin: 0 auto;
}

.reg-header-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    padding-bottom: 18px;
    border-bottom: 1px solid #e2e8f0;
    gap: 16px;
}

.reg-header-bar h2 {
    font-size: 24px;
    font-weight: 800;
    color: #0f172a;
    margin: 0;
    letter-spacing: -0.3px;
}

.reg-header-bar p {
    font-size: 13.5px;
    color: #64748b;
    margin: 4px 0 0;
}

.reg-login-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #065f46;
    font-weight: 600;
    background: #ecfdf5;
    border: 1.5px solid #a7f3d0;
    padding: 8px 18px;
    border-radius: 50px;
    text-decoration: none !important;
    white-space: nowrap;
    flex-shrink: 0;
    box-shadow: 0 2px 6px rgba(6, 95, 70, 0.08);
    transition: all 0.2s ease;
}

.reg-login-pill i {
    font-size: 13px;
    color: #059669;
}

.reg-login-pill strong {
    font-weight: 800;
    color: #047857;
    text-decoration: underline;
}

.reg-login-pill .reg-arrow-icon {
    transition: transform 0.2s ease;
}

.reg-login-pill:hover {
    background: #d1fae5;
    border-color: #6ee7b7;
    color: #064e3b;
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(6, 95, 70, 0.16);
    text-decoration: none !important;
}

.reg-login-pill:hover .reg-arrow-icon {
    transform: translateX(3px);
}

.reg-card {
    background: #fff;
    border-radius: 16px;
    padding: 26px 28px;
    margin-bottom: 20px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 15px rgba(0,0,0,0.03);
}

.reg-card-title {
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 18px;
    padding-bottom: 10px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 8px;
}

.reg-card-title i {
    color: #047857;
}

.reg-right .form-control,
.reg-right .field {
    height: 46px !important;
    border-radius: 8px !important;
    border: 1px solid #cbd5e1 !important;
    padding: 10px 14px !important;
    font-size: 14px !important;
    background: #f8fafc !important;
}

.reg-right .form-control:focus,
.reg-right .field:focus {
    border-color: #059669 !important;
    background: #fff !important;
    box-shadow: 0 0 0 3px rgba(5,150,105,0.12) !important;
}

.reg-right .prepend-icon {
    position: relative !important;
}

.reg-right .prepend-icon .field-icon {
    position: absolute !important;
    top: 0 !important;
    left: 0 !important;
    width: 44px !important;
    height: 46px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: #94a3b8 !important;
    pointer-events: none !important;
    z-index: 4 !important;
}

.reg-right .prepend-icon .field,
.reg-right .prepend-icon input.form-control,
.reg-right .prepend-icon select.form-control,
.reg-right .prepend-icon select,
.reg-right select#inputCountry {
    padding-left: 46px !important;
}

/* Eye icon toggle for password inputs */
.reg-right .toggle-password-visibility,
.reg-right .reg-eye-btn,
.reg-eye-btn {
    position: absolute !important;
    right: 12px !important;
    top: 0 !important;
    bottom: 0 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 36px !important;
    height: 46px !important;
    cursor: pointer !important;
    color: #94a3b8 !important;
    background: transparent !important;
    border: none !important;
    font-size: 15px !important;
    z-index: 10 !important;
    padding: 0 !important;
    outline: none !important;
    box-shadow: none !important;
    transition: color 0.2s ease !important;
}

.reg-right .toggle-password-visibility:hover,
.reg-right .reg-eye-btn:hover,
.reg-right .reg-eye-btn:focus,
.reg-eye-btn:hover,
.reg-eye-btn:focus {
    color: #059669 !important;
    background: transparent !important;
    outline: none !important;
    box-shadow: none !important;
}


.reg-right .toggle-password-visibility i {
    font-size: 16px !important;
}

/* Phone input container and intl-tel-input styling */
.reg-right .intl-tel-input {
    display: block !important;
    width: 100% !important;
}

.reg-right .intl-tel-input .selected-flag {
    height: 46px !important;
    display: flex !important;
    align-items: center !important;
    padding: 0 8px 0 12px !important;
    gap: 6px !important;
    background-color: #f8fafc !important;
    border-right: 1px solid #cbd5e1 !important;
    border-radius: 8px 0 0 8px !important;
    z-index: 5 !important;
}

.reg-right .intl-tel-input .selected-flag .selected-dial-code {
    font-size: 13.5px !important;
    font-weight: 600 !important;
    color: #1e293b !important;
}

.reg-right .intl-tel-input .selected-flag .iti-arrow {
    margin-left: 5px !important;
    border: none !important;
    width: auto !important;
    height: auto !important;
}

.reg-right .intl-tel-input .selected-flag .iti-arrow::after {
    content: "\f0d7";
    font-family: "Font Awesome 5 Free", "Font Awesome 6 Free", sans-serif;
    font-weight: 900;
    font-size: 11px;
    color: #64748b;
    display: inline-block;
}

.reg-right .intl-tel-input input[type="tel"] {
    padding-left: 95px !important;
}

/* Terms and Policy checkbox container */
.reg-terms-box {
    background: #f0fdf4 !important;
    border: 1.5px dashed #86efac !important;
    border-radius: 12px !important;
    padding: 16px 20px !important;
    margin: 20px 0 !important;
    transition: all 0.2s ease !important;
}

.reg-terms-box:hover {
    background: #ecfdf5 !important;
    border-color: #059669 !important;
}

.reg-terms-label {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    margin: 0 !important;
    padding: 0 !important;
    cursor: pointer !important;
}

.reg-terms-label input[type="checkbox"] {
    position: static !important;
    margin: 0 !important;
    padding: 0 !important;
    width: 18px !important;
    height: 18px !important;
    min-width: 18px !important;
    flex-shrink: 0 !important;
    cursor: pointer !important;
    accent-color: #059669 !important;
}


.reg-submit-btn {
    background: linear-gradient(135deg, #065f46 0%, #047857 100%) !important;
    border: none !important;
    color: #fff !important;
    font-weight: 700 !important;
    font-size: 16px !important;
    padding: 14px 36px !important;
    border-radius: 12px !important;
    width: 100% !important;
    cursor: pointer !important;
    box-shadow: 0 6px 18px rgba(6,95,70,0.25) !important;
    transition: all 0.2s !important;
}

.reg-submit-btn:hover {
    background: linear-gradient(135deg, #064e3b 0%, #065f46 100%) !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 8px 24px rgba(6,95,70,0.35) !important;
}

/* Modern Mailing List Segmented Toggle Switch */
.reg-mailing-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px 26px;
    margin-bottom: 20px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 15px rgba(0,0,0,0.03);
}

.reg-mailing-header {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 14px;
}

.reg-mailing-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #ecfdf5;
    color: #059669;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
}

.reg-mailing-desc {
    font-size: 13.5px;
    color: #64748b;
    line-height: 1.5;
}

.reg-mailing-controls {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    padding-top: 6px;
}

.reg-seg-toggle {
    display: inline-flex;
    background: #f1f5f9;
    padding: 4px;
    border-radius: 12px;
    border: 1.5px solid #e2e8f0;
}

.reg-seg-opt {
    border: none;
    outline: none !important;
    background: transparent;
    padding: 8px 22px;
    border-radius: 9px;
    font-size: 13.5px;
    font-weight: 700;
    color: #64748b;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.reg-seg-opt:hover {
    color: #1e293b;
}

.reg-seg-opt.active.is-yes {
    background: #059669;
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(5, 150, 105, 0.28);
}

.reg-seg-opt.active.is-no {
    background: #64748b;
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(100, 116, 139, 0.25);
}

.reg-mailing-status-text {
    font-size: 13px;
    font-weight: 600;
}

@media (max-width: 991px) {
    .reg-left { display: none; }
    .reg-right { padding: 24px 16px; }
}

@media (max-width: 640px) {
    .reg-header-bar {
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
        margin-bottom: 20px;
        padding-bottom: 16px;
    }
    .reg-login-pill {
        justify-content: center;
        width: 100%;
        padding: 11px 18px;
        font-size: 13.5px;
        border-radius: 12px;
    }
    .reg-mailing-controls {
        flex-direction: column;
        align-items: stretch !important;
        gap: 12px !important;
    }
    .reg-seg-toggle {
        width: 100% !important;
        display: flex !important;
    }
    .reg-seg-opt {
        flex: 1 !important;
        justify-content: center !important;
        padding: 11px 16px !important;
        font-size: 14px !important;
    }
}
</style>
{/literal}

<div class="reg-wrapper">
    <!-- LEFT PANEL -->
    <div class="reg-left">
        <div class="reg-circle"></div>

        <div class="reg-brand">
            <a href="{$WEB_ROOT}/index.php" title="{$companyname}">
                {if $themeSettings.logo_white_url}
                    <img src="{$WEB_ROOT}/{$themeSettings.logo_white_url}" alt="{$companyname}" onerror="this.src='{$WEB_ROOT}/templates/{$template}/img/logo-white.svg';" />
                {else}
                    <img src="{$WEB_ROOT}/templates/{$template}/img/logo-white.svg" alt="{$companyname}" />
                {/if}
            </a>
        </div>

        <div class="reg-left-body">
            <span class="reg-tag">Fast &amp; Secure Cloud</span>
            <h1 class="reg-h">Create Your <span>Account</span><br>in Seconds</h1>
            <p class="reg-sub">Join thousands of businesses, developers, and individuals powered by Faridpur Web Host's ultra-fast NVMe SSD infrastructure.</p>

            <div class="reg-feat">
                <div class="reg-feat-icon"><i class="fas fa-rocket"></i></div>
                <div class="reg-feat-text">
                    <strong>Instant Service Deployment</strong>
                    <span>Automated provisioning within seconds of payment</span>
                </div>
            </div>

            <div class="reg-feat">
                <div class="reg-feat-icon"><i class="fas fa-shield-alt"></i></div>
                <div class="reg-feat-text">
                    <strong>Free SSL &amp; Imunify360</strong>
                    <span>Military-grade cybersecurity and DDoS shielding</span>
                </div>
            </div>

            <div class="reg-feat">
                <div class="reg-feat-icon"><i class="fas fa-headset"></i></div>
                <div class="reg-feat-text">
                    <strong>24/7 Dedicated Support</strong>
                    <span>Live WhatsApp &amp; ticket response by server engineers</span>
                </div>
            </div>
        </div>

        <div class="reg-left-footer">
            &copy; {$smarty.now|date_format:"%Y"} {$companyname}. All rights reserved.
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="reg-right">
        <div class="reg-content-wrap">
            <div class="reg-header-bar">
                <div class="reg-header-text">
                    <h2>Create Account</h2>
                    <p>Enter your details to register with Faridpur Web Host</p>
                </div>
                <a href="{$WEB_ROOT}/login.php" class="reg-login-pill" title="Already registered? Sign In">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Already registered? <strong>Sign In</strong></span>
                    <i class="fas fa-arrow-right reg-arrow-icon"></i>
                </a>
            </div>

            <!-- Bengali NID Warning Box -->
            <div class="reg-nid-warning">
                <i class="fas fa-exclamation-triangle"></i>
                <span>NID কার্ড বা জন্ম নিবন্ধনের তথ্য অনুযায়ী রেজিস্টার করুন। অন্যথায়, আপনার অ্যাকাউন্ট বাতিল হতে পারে।</span>
            </div>

            {if $registrationDisabled}
                {include file="$template/includes/alert.tpl" type="error" msg="{lang key='registerCreateAccount'}"|cat:' <strong><a href="'|cat:"$WEB_ROOT"|cat:'/cart.php" class="alert-link">'|cat:"{lang key='registerCreateAccountOrder'}"|cat:'</a></strong>'}
            {/if}

            {if $errormessage}
                <div class="alert alert-danger" style="border-radius: 10px; margin-bottom: 20px;">
                    {$errormessage}
                </div>
            {/if}

            {if !$registrationDisabled}
                <form method="post" class="using-password-strength" action="{$smarty.server.PHP_SELF}" role="form" name="orderfrm" id="frmCheckout">
    <input type="hidden" name="token" value="{$token}" />
                    <input type="hidden" name="register" value="true"/>

                    <div id="containerNewUserSignup">
                        {include file="$template/includes/linkedaccounts.tpl" linkContext="registration"}

                        <!-- Personal Information -->
                        <div class="reg-card">
                            <h3 class="reg-card-title"><i class="fas fa-user-circle"></i> {lang key='orderForm.personalInformation'}</h3>
                            <div class="row">
                                <div class="col-sm-6 mb-3">
                                    <div class="form-group prepend-icon mb-0">
                                        <label for="inputFirstName" class="field-icon"><i class="fas fa-user"></i></label>
                                        <input type="text" name="firstname" id="inputFirstName" class="field form-control" placeholder="{lang key='orderForm.firstName'}" value="{$clientfirstname}" {if !in_array('firstname', $optionalFields)}required{/if} autofocus>
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <div class="form-group prepend-icon mb-0">
                                        <label for="inputLastName" class="field-icon"><i class="fas fa-user"></i></label>
                                        <input type="text" name="lastname" id="inputLastName" class="field form-control" placeholder="{lang key='orderForm.lastName'}" value="{$clientlastname}" {if !in_array('lastname', $optionalFields)}required{/if}>
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <div class="form-group prepend-icon mb-0">
                                        <label for="inputEmail" class="field-icon"><i class="fas fa-envelope"></i></label>
                                        <input type="email" name="email" id="inputEmail" class="field form-control" placeholder="{lang key='orderForm.emailAddress'}" value="{$clientemail}" required>
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <div class="form-group prepend-icon mb-0">
                                        <label for="inputPhone" class="field-icon" style="display: none !important;"><i class="fas fa-phone"></i></label>
                                        <input type="tel" name="phonenumber" id="inputPhone" class="field form-control" placeholder="{lang key='orderForm.phoneNumber'}" value="{$clientphonenumber}" required style="padding-left: 95px !important;">
                                    </div>
                                </div>
                            </div>

                            {if $customfields}
                                <div class="row mt-2">
                                    {foreach from=$customfields item=customfield}
                                        <div class="col-sm-12 mb-3">
                                            <div class="form-group mb-0">
                                                <label for="customfield{$customfield.id}" style="font-weight: 700; font-size: 13.5px; color: #1e293b; margin-bottom: 6px; display: block;">
                                                    <i class="fas fa-id-card text-success mr-1"></i> {$customfield.name} {if $customfield.required}<span class="text-danger">*</span>{/if}
                                                </label>
                                                {$customfield.input}
                                                {if $customfield.description}
                                                    <small class="form-text text-muted" style="margin-top: 4px; font-size: 12px; color: #64748b;">
                                                        <i class="fas fa-info-circle mr-1"></i>{$customfield.description}
                                                    </small>
                                                {/if}
                                            </div>
                                        </div>
                                    {/foreach}
                                </div>
                            {/if}
                        </div>

                        <!-- Billing Address -->
                        <div class="reg-card">
                            <h3 class="reg-card-title"><i class="fas fa-map-marker-alt"></i> {lang key='orderForm.billingAddress'}</h3>
                            <div class="row">
                                <div class="col-sm-12 mb-3">
                                    <div class="form-group prepend-icon mb-0">
                                        <label for="inputCompanyName" class="field-icon"><i class="fas fa-building"></i></label>
                                        <input type="text" name="companyname" id="inputCompanyName" class="field form-control" placeholder="{lang key='orderForm.companyName'} ({lang key='orderForm.optional'})" value="{$clientcompanyname}">
                                    </div>
                                </div>
                                <div class="col-sm-12 mb-3">
                                    <div class="form-group prepend-icon mb-0">
                                        <label for="inputAddress1" class="field-icon"><i class="fas fa-home"></i></label>
                                        <input type="text" name="address1" id="inputAddress1" class="field form-control" placeholder="{lang key='orderForm.streetAddress'}" value="{$clientaddress1}" {if !in_array('address1', $optionalFields)}required{/if}>
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <div class="form-group prepend-icon mb-0">
                                        <label for="inputCity" class="field-icon"><i class="fas fa-city"></i></label>
                                        <input type="text" name="city" id="inputCity" class="field form-control" placeholder="{lang key='orderForm.city'}" value="{$clientcity}" {if !in_array('city', $optionalFields)}required{/if}>
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <div class="form-group prepend-icon mb-0">
                                        <label for="state" class="field-icon"><i class="fas fa-map-pin"></i></label>
                                        <input type="text" name="state" id="state" class="field form-control" placeholder="{lang key='orderForm.state'}" value="{$clientstate}" {if !in_array('state', $optionalFields)}required{/if}>
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <div class="form-group prepend-icon mb-0">
                                        <label for="inputPostcode" class="field-icon"><i class="fas fa-mail-bulk"></i></label>
                                        <input type="text" name="postcode" id="inputPostcode" class="field form-control" placeholder="{lang key='orderForm.postcode'}" value="{$clientpostcode}" {if !in_array('postcode', $optionalFields)}required{/if}>
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <div class="form-group prepend-icon mb-0">
                                        <label for="inputCountry" class="field-icon"><i class="fas fa-globe"></i></label>
                                        <select name="country" id="inputCountry" class="field form-control" style="padding-left: 46px !important;">
                                            {foreach $clientcountries as $countryCode => $countryName}
                                                <option value="{$countryCode}"{if (!$clientcountry && $countryCode eq $defaultCountry) || ($countryCode eq $clientcountry)} selected="selected"{/if}>
                                                    {$countryName}
                                                </option>
                                            {/foreach}
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Account Security -->
                        <div class="reg-card">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3 class="reg-card-title mb-0 border-0 p-0" style="margin-bottom:0 !important; border-bottom:none !important;"><i class="fas fa-shield-alt"></i> Account Security</h3>
                                <button type="button" class="btn btn-sm" id="btnOpenGenPwModal" data-toggle="modal" data-target="#modalGeneratePassword" style="border-radius: 6px; font-weight: 700; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border: 1px solid #059669; color: #059669; background: #ecfdf5; cursor: pointer; transition: all 0.2s;">
                                    <i class="fas fa-magic"></i> Generate Password
                                </button>
                            </div>
                            <div class="row">
                                <div class="col-sm-6 mb-3">
                                    <div class="form-group prepend-icon mb-0" style="position: relative;">
                                        <label for="inputNewPassword1" class="field-icon"><i class="fas fa-lock"></i></label>
                                        <input type="password" name="password" id="inputNewPassword1" class="field form-control" placeholder="{lang key='clientareapassword'}" autocomplete="new-password" required style="padding-right: 48px !important;">
                                        <button type="button" class="reg-eye-btn" data-target="#inputNewPassword1" data-icon="#regEyeIcon1" id="regEyeBtn1" title="Show/Hide password" aria-label="Show/Hide password">
                                            <i class="fas fa-eye-slash" id="regEyeIcon1"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <div class="form-group prepend-icon mb-0" style="position: relative;">
                                        <label for="inputNewPassword2" class="field-icon"><i class="fas fa-lock"></i></label>
                                        <input type="password" name="password2" id="inputNewPassword2" class="field form-control" placeholder="{lang key='clientareaconfirmpassword'}" autocomplete="new-password" required style="padding-right: 48px !important;">
                                        <button type="button" class="reg-eye-btn" data-target="#inputNewPassword2" data-icon="#regEyeIcon2" id="regEyeBtn2" title="Show/Hide password" aria-label="Show/Hide password">
                                            <i class="fas fa-eye-slash" id="regEyeIcon2"></i>
                                        </button>
                                    </div>
                                    <div id="passwordMatchIndicator" style="display: none; font-size: 13px; font-weight: 700; margin-top: 6px;"></div>
                                </div>
                                <div class="col-12 mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span style="font-size: 12.5px; font-weight: 600; color: #64748b;">Password Strength:</span>
                                        <span id="pwStrengthLabel" style="font-size: 12.5px; font-weight: 700; color: #94a3b8;">Enter a password</span>
                                    </div>
                                    <div class="progress" style="height: 8px; border-radius: 4px; background: #e2e8f0; overflow: hidden;">
                                        <div id="pwStrengthBar" class="progress-bar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%; transition: width 0.3s ease, background-color 0.3s ease;"></div>
                                    </div>
                                </div>
                            </div>

                            {if $securityquestions}
                                <div class="row mt-2">
                                    <div class="form-group col-sm-6 mb-3">
                                        <select name="securityqid" id="inputSecurityQId" class="field form-control">
                                            <option value="">{lang key='clientareasecurityquestion'}</option>
                                            {foreach $securityquestions as $question}
                                                <option value="{$question.id}"{if $question.id eq $securityqid} selected{/if}>
                                                    {$question.question}
                                                </option>
                                            {/foreach}
                                        </select>
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <div class="form-group prepend-icon mb-0">
                                            <label for="inputSecurityQAns" class="field-icon"><i class="fas fa-shield-alt"></i></label>
                                            <input type="password" name="securityqans" id="inputSecurityQAns" class="field form-control" placeholder="{lang key='clientareasecurityanswer'}" autocomplete="off">
                                        </div>
                                    </div>
                                </div>
                            {/if}
                        </div>

                        {if $showMarketingEmailOptIn}
                            <div class="reg-card reg-mailing-card">
                                <div class="reg-mailing-header">
                                    <div class="reg-mailing-icon">
                                        <i class="fas fa-envelope-open-text"></i>
                                    </div>
                                    <div>
                                        <h3 class="reg-card-title mb-1 border-0 p-0" style="margin-bottom: 2px !important; border-bottom: none !important;">
                                            {lang key='emailMarketing.joinOurMailingList'}
                                        </h3>
                                        <p class="reg-mailing-desc mb-0">{$marketingEmailOptInMessage}</p>
                                    </div>
                                </div>

                                <div class="reg-mailing-controls">
                                    <input type="checkbox" name="marketingoptin" id="marketingOptInCheck" value="1"{if $marketingEmailOptIn} checked{/if} class="no-icheck" style="display: none !important;">
                                    
                                    <div class="reg-seg-toggle" role="group" aria-label="Mailing List Subscription">
                                        <button type="button" class="reg-seg-opt{if $marketingEmailOptIn} active is-yes{/if}" id="btnMailingYes" data-val="1">
                                            <i class="fas fa-check-circle"></i> {lang key='yes'}
                                        </button>
                                        <button type="button" class="reg-seg-opt{if !$marketingEmailOptIn} active is-no{/if}" id="btnMailingNo" data-val="0">
                                            <i class="fas fa-times-circle"></i> {lang key='no'}
                                        </button>
                                    </div>
                                    <span class="reg-mailing-status-text" id="mailingStatusText">
                                        {if $marketingEmailOptIn}
                                            <span style="color: #059669; font-weight: 600;"><i class="fas fa-check"></i> Subscribed to special offers &amp; updates</span>
                                        {else}
                                            <span style="color: #64748b; font-weight: 600;"><i class="fas fa-bell-slash"></i> You will not receive promotional emails</span>
                                        {/if}
                                    </span>
                                </div>
                            </div>
                        {/if}

                        {include file="$template/includes/captcha.tpl"}

                        <!-- Terms & Policy Box -->
                        <div class="reg-terms-box">
                            <label class="reg-terms-label" style="display: flex !important; align-items: center !important; gap: 12px !important; margin: 0 !important; padding: 0 !important; cursor: pointer !important;">
                                <input type="checkbox" name="accepttos" id="accepttos" class="no-icheck accepttos" {if $accepttos}checked{/if} required style="position: static !important; width: 18px !important; height: 18px !important; min-width: 18px !important; margin: 0 !important; flex-shrink: 0 !important; cursor: pointer !important; accent-color: #059669 !important;">
                                <span style="font-size: 14px; color: #1e293b; font-weight: 500; line-height: 1.5;">
                                    I accept the Faridpur Web Host <a href="{$WEB_ROOT}/terms.php" target="_blank" style="color: #047857; font-weight: 700; text-decoration: underline;">Terms of Service</a>, <a href="{$WEB_ROOT}/refund.php" target="_blank" style="color: #047857; font-weight: 700; text-decoration: underline;">Refund</a> &amp; <a href="{$WEB_ROOT}/privacy.php" target="_blank" style="color: #047857; font-weight: 700; text-decoration: underline;">Privacy Policy</a>
                                </span>
                            </label>
                        </div>

                        <div class="mt-4 mb-5">
                            <button class="reg-submit-btn{$captcha->getButtonClass($captchaForm)}" type="submit" id="btnRegisterSubmit">
                                <i class="fas fa-user-plus mr-2"></i> {lang key='clientregistertitle'}
                            </button>
                        </div>
                    </div>
                </form>
            {/if}
        </div>
    </div>
</div>

<!-- Generate Password Modal -->
<div class="modal fade" id="modalGeneratePassword" tabindex="-1" role="dialog" aria-labelledby="modalGeneratePasswordLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 440px;">
        <div class="modal-content" style="border-radius: 16px; overflow: hidden; border: none; box-shadow: 0 20px 40px rgba(0,0,0,0.2);">
            <div class="modal-header" style="background: #23481b; color: #ffffff; padding: 16px 20px; align-items: center; border-bottom: none;">
                <div class="d-flex align-items-center" style="gap: 12px;">
                    <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(255,255,255,0.18); display: flex; align-items: center; justify-content: center; font-size: 16px;">
                        <i class="fas fa-magic"></i>
                    </div>
                    <h5 class="modal-title font-weight-bold mb-0" id="modalGeneratePasswordLabel" style="font-size: 18px; color: #fff;">Generate Password</h5>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8; text-shadow: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 24px;">
                <div style="font-size: 11px; font-weight: 800; letter-spacing: 1.2px; text-transform: uppercase; color: #64748b; margin-bottom: 12px;">
                    Configure &amp; Generate
                </div>
                <div style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 18px;">
                    <div id="genPwBox" style="border: 2px dashed #94a3b8; border-radius: 10px; background: #ffffff; padding: 14px; text-align: center; margin-bottom: 16px;">
                        <span id="genPwOutput" style="font-family: SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 18px; font-weight: 800; color: #059669; letter-spacing: 1px; word-break: break-all;"></span>
                    </div>
                    <div class="d-flex align-items-center" style="gap: 10px;">
                        <div style="flex: 1;">
                            <input type="number" id="genPwLength" class="form-control text-center" value="14" min="8" max="32" style="height: 44px; font-weight: 700; border-radius: 8px;" title="Password Length">
                        </div>
                        <button type="button" class="btn btn-outline-secondary" id="btnRefreshGenPw" style="height: 44px; width: 48px; border-radius: 8px; display: flex; align-items: center; justify-content: center;" title="Regenerate">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="btnCopyOnlyPw" style="height: 44px; width: 48px; border-radius: 8px; display: flex; align-items: center; justify-content: center;" title="Copy to clipboard">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 14px 24px; display: flex; justify-content: space-between;">
                <button type="button" class="btn btn-light" data-dismiss="modal" style="border-radius: 8px; font-weight: 600; padding: 10px 20px; background: #eef2f6; color: #475569;">
                    Close
                </button>
                <button type="button" class="btn btn-success" id="btnCopyAndInsertPw" style="border-radius: 8px; font-weight: 700; padding: 10px 24px; background: #23481b; border-color: #23481b; color: #fff; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-check-circle"></i> Copy and Insert
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle password visibility for register inputs
function toggleRegPassword(inputId, iconId) {
    var input = document.getElementById(inputId);
    var icon = document.getElementById(iconId);
    if (!input) return;
    if (input.type === 'password') {
        input.type = 'text';
        if (icon) {
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    } else {
        input.type = 'password';
        if (icon) {
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
    }
}
window.toggleRegPassword = toggleRegPassword;

// Password Generator Helper
function generateSecurePassword(length) {
    var charset = "abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789!@#$%^&*()-_=+";
    var password = "";
    for (var i = 0; i < length; i++) {
        password += charset.charAt(Math.floor(Math.random() * charset.length));
    }
    return password;
}

function updateModalGeneratedPassword() {
    var len = parseInt(jQuery("#genPwLength").val(), 10) || 14;
    if (len < 8) len = 8;
    if (len > 32) len = 32;
    var pw = generateSecurePassword(len);
    jQuery("#genPwOutput").text(pw);
}

// Password Strength Evaluation
function calculatePwStrength(password) {
    if (!password) return 0;
    var score = 0;
    if (password.length >= 8) score += 25;
    if (password.length >= 12) score += 15;
    if (/[a-z]/.test(password)) score += 15;
    if (/[A-Z]/.test(password)) score += 15;
    if (/[0-9]/.test(password)) score += 15;
    if (/[^a-zA-Z0-9]/.test(password)) score += 15;
    if (score > 100) score = 100;
    return score;
}

function updatePwStrengthDisplay() {
    var pw = jQuery("#inputNewPassword1").val() || "";
    var score = calculatePwStrength(pw);
    var bar = jQuery("#pwStrengthBar");
    var label = jQuery("#pwStrengthLabel");

    if (pw.length === 0) {
        bar.css("width", "0%").removeClass("bg-danger bg-warning bg-success");
        label.text("Enter a password").css("color", "#94a3b8");
        return;
    }

    bar.css("width", score + "%");
    if (score < 50) {
        bar.removeClass("bg-warning bg-success").addClass("bg-danger").css("background-color", "#ef4444");
        label.text("Weak (" + score + "%)").css("color", "#ef4444");
    } else if (score < 75) {
        bar.removeClass("bg-danger bg-success").addClass("bg-warning").css("background-color", "#f59e0b");
        label.text("Moderate (" + score + "%)").css("color", "#f59e0b");
    } else {
        bar.removeClass("bg-danger bg-warning").addClass("bg-success").css("background-color", "#059669");
        label.text("Strong (" + score + "%)").css("color", "#059669");
    }
}

// Password Match Validation
function checkPasswordMatch() {
    var pw1 = jQuery("#inputNewPassword1").val();
    var pw2 = jQuery("#inputNewPassword2").val();
    var indicator = jQuery("#passwordMatchIndicator");
    var input2 = jQuery("#inputNewPassword2");

    if (!pw2 || pw2.length === 0) {
        indicator.hide().empty();
        input2.css("border-color", "");
        return;
    }

    if (pw1 === pw2) {
        indicator.html('<span style="color: #059669;"><i class="fas fa-check-circle"></i> Passwords match</span>').show();
        input2.css("border-color", "#059669");
    } else {
        indicator.html('<span style="color: #dc2626;"><i class="fas fa-times-circle"></i> Passwords do not match</span>').show();
        input2.css("border-color", "#dc2626");
    }
}

jQuery(document).ready(function() {
    // Style and populate custom field inputs
    jQuery("[name^='customfield']").each(function() {
        if (!jQuery(this).hasClass("form-control")) {
            jQuery(this).addClass("form-control field");
        }
        var placeholder = jQuery(this).attr("placeholder");
        if (!placeholder || placeholder.toLowerCase().indexOf("nid") !== -1) {
            jQuery(this).attr("placeholder", "Enter your NID or Date of Birth Certificate Number");
        }
    });

    // Eye icon toggle for viewing/hiding passwords
    jQuery(document).on("click", ".reg-eye-btn, .toggle-password-visibility", function(e) {
        e.preventDefault();
        e.stopPropagation();
        var targetSelector = jQuery(this).data("target") || (jQuery(this).attr("id") === "regEyeBtn2" ? "#inputNewPassword2" : "#inputNewPassword1");
        var $input = jQuery(targetSelector);
        if (!$input.length) return;

        var curType = $input.attr("type");
        if (curType === "password") {
            $input.attr("type", "text");
            jQuery(this).html('<i class="fas fa-eye" style="color: #059669;"></i>');
            jQuery(this).attr("title", "Hide password").attr("aria-label", "Hide password");
        } else {
            $input.attr("type", "password");
            jQuery(this).html('<i class="fas fa-eye-slash" style="color: #94a3b8;"></i>');
            jQuery(this).attr("title", "Show password").attr("aria-label", "Show password");
        }
    });

    // Modern mailing list segmented toggle
    jQuery(document).on("click", ".reg-seg-opt", function(e) {
        e.preventDefault();
        var val = jQuery(this).data("val");
        var isYes = (val === 1 || val === "1");
        var $check = jQuery("#marketingOptInCheck");
        var $status = jQuery("#mailingStatusText");

        if (isYes) {
            $check.prop("checked", true).val("1");
            jQuery("#btnMailingYes").addClass("active is-yes");
            jQuery("#btnMailingNo").removeClass("active is-no");
            $status.html('<span style="color: #059669; font-weight: 600;"><i class="fas fa-check"></i> Subscribed to special offers &amp; updates</span>');
        } else {
            $check.prop("checked", false).val("0");
            jQuery("#btnMailingNo").addClass("active is-no");
            jQuery("#btnMailingYes").removeClass("active is-yes");
            $status.html('<span style="color: #64748b; font-weight: 600;"><i class="fas fa-bell-slash"></i> You will not receive promotional emails</span>');
        }
    });

    // Real-time password events
    jQuery("#inputNewPassword1").on("input keyup change", function() {
        updatePwStrengthDisplay();
        checkPasswordMatch();
    });

    jQuery("#inputNewPassword2").on("input keyup change", function() {
        checkPasswordMatch();
    });

    // Generate Password Modal Events
    jQuery("#modalGeneratePassword").on("show.bs.modal", function() {
        updateModalGeneratedPassword();
    });

    jQuery("#btnRefreshGenPw").on("click", function() {
        updateModalGeneratedPassword();
    });

    jQuery("#genPwLength").on("input change", function() {
        updateModalGeneratedPassword();
    });

    jQuery("#btnCopyOnlyPw").on("click", function() {
        var pw = jQuery("#genPwOutput").text();
        if (navigator.clipboard) {
            navigator.clipboard.writeText(pw);
        }
        var btn = jQuery(this);
        btn.html('<i class="fas fa-check text-success"></i>');
        setTimeout(function() {
            btn.html('<i class="far fa-copy"></i>');
        }, 1500);
    });

    jQuery("#btnCopyAndInsertPw").on("click", function() {
        var pw = jQuery("#genPwOutput").text();
        jQuery("#inputNewPassword1").val(pw);
        jQuery("#inputNewPassword2").val(pw);
        if (navigator.clipboard) {
            navigator.clipboard.writeText(pw);
        }
        updatePwStrengthDisplay();
        checkPasswordMatch();
        jQuery("#modalGeneratePassword").modal("hide");
    });
});
</script>

