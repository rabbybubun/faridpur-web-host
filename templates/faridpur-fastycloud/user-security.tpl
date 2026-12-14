{include file="$template/includes/flashmessage.tpl"}

<p>{lang key='userManagement.settings'}</p>

<!-- Email Two-Factor Authentication (OTP) Card -->
<div class="card mb-4" id="email2faCard" style="border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); overflow: hidden; margin-bottom: 24px;">
    <div style="height: 4px; background: linear-gradient(90deg, #10b981, #06b6d4);"></div>
    <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-3" style="flex-wrap: wrap; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 44px; height: 44px; border-radius: 10px; background: #ecfdf5; color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div>
                    <h3 class="card-title mb-0" style="font-size: 18px; font-weight: 700; color: #0f172a;">Email Two-Factor Authentication</h3>
                    <p class="text-muted mb-0" style="font-size: 13px;">Receive a 6-digit one-time verification code on your email during sign-in</p>
                </div>
            </div>
            <div id="email2faBadgeWrap">
                {if $email2faEnabled}
                    <span class="badge" style="background-color: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; font-size: 13px; font-weight: 700; padding: 6px 14px; border-radius: 20px;">
                        <i class="fas fa-check-circle mr-1"></i> Active
                    </span>
                {else}
                    <span class="badge" style="background-color: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; font-size: 13px; font-weight: 700; padding: 6px 14px; border-radius: 20px;">
                        <i class="fas fa-times-circle mr-1"></i> Disabled
                    </span>
                {/if}
            </div>
        </div>

        <p style="color: #475569; font-size: 14.5px; line-height: 1.6; margin-bottom: 20px;">
            When enabled, every time you sign in to your Faridpur Web Host account, a 6-digit verification code will be sent to your registered email address (<strong>{$userEmail}</strong>). You must enter this code to complete sign-in.
        </p>

        <div id="email2faActiveSection" {if !$email2faEnabled}style="display: none;"{/if}>
            <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: center; gap: 12px; color: #166534;">
                <i class="fas fa-shield-alt" style="font-size: 20px; color: #16a34a;"></i>
                <div style="font-size: 14px;">
                    <strong>Your account is protected.</strong> Email Two-Factor Authentication is currently active for this account.
                </div>
            </div>
            <button type="button" class="btn btn-outline-danger" id="btnDisableEmail2fa" onclick="disableEmail2fa()" style="font-weight: 600; border-radius: 8px; padding: 9px 20px;">
                <i class="fas fa-lock-open mr-1"></i> Disable Email 2FA
            </button>
        </div>

        <div id="email2faInactiveSection" {if $email2faEnabled}style="display: none;"{/if}>
            <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: center; gap: 12px; color: #334155;">
                <i class="fas fa-info-circle" style="font-size: 20px; color: #0284c7;"></i>
                <div style="font-size: 14px;">
                    Email 2FA is currently disabled. Enable it now to safeguard your domains, hosting services, and billing data.
                </div>
            </div>
            <button type="button" class="btn btn-success" id="btnStartEmail2fa" onclick="startEmail2faSetup(false)" style="font-weight: 700; background: #10b981; border-color: #10b981; border-radius: 8px; padding: 10px 24px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);">
                <i class="fas fa-shield-alt mr-1"></i> Enable Email 2FA
            </button>
        </div>
    </div>
</div>

<!-- Modal for 2FA Activation -->
<div class="modal fade" id="modalEmail2faSetup" tabindex="-1" role="dialog" aria-labelledby="modalEmail2faTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); overflow: hidden;">
            <div style="height: 4px; background: linear-gradient(90deg, #10b981, #06b6d4);"></div>
            <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 20px 24px;">
                <h5 class="modal-title font-weight-bold" id="modalEmail2faTitle" style="color: #0f172a; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-envelope-open-text text-success"></i> Verify Your Email Address
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="outline: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 24px;">
                <p style="font-size: 14.5px; color: #475569; margin-bottom: 20px;">
                    We have sent a 6-digit confirmation code to <strong style="color: #0f172a;">{$userEmail}</strong>. Enter it below to activate Email 2FA:
                </p>

                <div id="modalEmail2faAlert" style="display: none; margin-bottom: 16px;"></div>

                <div class="form-group text-center">
                    <input type="text" id="inputSetupOtp" class="form-control text-center font-weight-bold"
                           maxlength="6" inputmode="numeric" pattern="[0-9]{6}" autocomplete="one-time-code"
                           placeholder="••••••"
                           style="font-family: 'JetBrains Mono', Courier, monospace; font-size: 30px; letter-spacing: 10px; height: 56px; border-radius: 10px; border: 2px solid #cbd5e1; width: 100%; max-width: 280px; margin: 0 auto;">
                </div>

                <div class="text-center mt-3">
                    <button type="button" class="btn btn-link btn-sm" id="btnResendSetupCode" onclick="startEmail2faSetup(true)" style="color: #10b981; font-weight: 600; text-decoration: none;">
                        <i class="fas fa-redo-alt mr-1"></i> Resend Verification Code
                    </button>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 16px 24px;">
                <button type="button" class="btn btn-default" data-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
                <button type="button" class="btn btn-success" id="btnConfirmEmail2fa" onclick="confirmEmail2faSetup()" style="border-radius: 8px; font-weight: 700; background: #10b981; border-color: #10b981; padding: 8px 22px;">
                    <i class="fas fa-check mr-1"></i> Confirm & Activate
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function startEmail2faSetup(isResend) {
    var btn = isResend ? $('#btnResendSetupCode') : $('#btnStartEmail2fa');
    var originalText = btn.html();
    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Sending code...');

    $.ajax({
        url: '{$WEB_ROOT}/email2fa.php',
        type: 'POST',
        data: { action: 'send_setup' },
        dataType: 'json',
        success: function(res) {
            btn.prop('disabled', false).html(originalText);
            if (res.success) {
                $('#modalEmail2faAlert').html('<div class="alert alert-success py-2 px-3 mb-0" style="font-size:13.5px;"><i class="fas fa-check-circle mr-1"></i> ' + res.message + '</div>').show();
                $('#inputSetupOtp').val('');
                if (!isResend) {
                    $('#modalEmail2faSetup').modal('show');
                }
                setTimeout(function() { $('#inputSetupOtp').focus(); }, 500);
            } else {
                alert(res.message || 'Could not send verification code.');
            }
        },
        error: function() {
            btn.prop('disabled', false).html(originalText);
            alert('A network error occurred. Please try again.');
        }
    });
}

function confirmEmail2faSetup() {
    var code = $('#inputSetupOtp').val().trim();
    if (code.length !== 6) {
        $('#modalEmail2faAlert').html('<div class="alert alert-danger py-2 px-3 mb-0" style="font-size:13.5px;"><i class="fas fa-exclamation-circle mr-1"></i> Please enter the full 6-digit code.</div>').show();
        return;
    }

    var btn = $('#btnConfirmEmail2fa');
    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Verifying...');

    $.ajax({
        url: '{$WEB_ROOT}/email2fa.php',
        type: 'POST',
        data: {
            action: 'confirm_setup',
            otp_code: code
        },
        dataType: 'json',
        success: function(res) {
            btn.prop('disabled', false).html('<i class="fas fa-check mr-1"></i> Confirm & Activate');
            if (res.success) {
                $('#modalEmail2faAlert').html('<div class="alert alert-success py-2 px-3 mb-0" style="font-size:13.5px;"><i class="fas fa-check-circle mr-1"></i> ' + res.message + '</div>').show();
                setTimeout(function() {
                    location.reload();
                }, 1000);
            } else {
                $('#modalEmail2faAlert').html('<div class="alert alert-danger py-2 px-3 mb-0" style="font-size:13.5px;"><i class="fas fa-exclamation-circle mr-1"></i> ' + res.message + '</div>').show();
            }
        },
        error: function() {
            btn.prop('disabled', false).html('<i class="fas fa-check mr-1"></i> Confirm & Activate');
            $('#modalEmail2faAlert').html('<div class="alert alert-danger py-2 px-3 mb-0" style="font-size:13.5px;">Network error. Please try again.</div>').show();
        }
    });
}

function disableEmail2fa() {
    if (!confirm('Are you sure you want to disable Email Two-Factor Authentication? Your account will be less secure.')) {
        return;
    }

    var btn = $('#btnDisableEmail2fa');
    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Disabling...');

    $.ajax({
        url: '{$WEB_ROOT}/email2fa.php',
        type: 'POST',
        data: { action: 'disable' },
        dataType: 'json',
        success: function(res) {
            btn.prop('disabled', false).html('<i class="fas fa-lock-open mr-1"></i> Disable Email 2FA');
            if (res.success) {
                location.reload();
            } else {
                alert(res.message || 'Could not disable 2FA.');
            }
        },
        error: function() {
            btn.prop('disabled', false).html('<i class="fas fa-lock-open mr-1"></i> Disable Email 2FA');
            alert('A network error occurred. Please try again.');
        }
    });
}

$(document).ready(function() {
    $('#inputSetupOtp').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length === 6) {
            confirmEmail2faSetup();
        }
    });
});
</script>

{if $linkableProviders}
    <div class="card">
        <div class="card-body">
            <h3 class="card-title">{lang key='remoteAuthn.titleLinkedAccounts'}</h3>

            {include file="$template/includes/linkedaccounts.tpl" linkContext="clientsecurity" }

            <br />

            {include file="$template/includes/linkedaccounts.tpl" linkContext="linktable" }

            <br />
        </div>
    </div>
{/if}

{if $securityQuestions->count() > 0}
    <div class="card">
        <div class="card-body">
            <h3 class="card-title">{lang key='clientareanavsecurityquestions'}</h3>

            <form method="post" action="{routePath('user-security-question')}">
    <input type="hidden" name="token" value="{$token}" />
                {if $user->hasSecurityQuestion()}
                    <div class="form-group">
                        <label for="inputCurrentAns" class="col-form-label">{$user->getSecurityQuestion()}</label>
                        <input type="password" name="currentsecurityqans" id="inputCurrentAns" class="form-control" autocomplete="off" />
                    </div>
                {/if}

                <div class="form-group">
                    <label for="inputSecurityQid" class="col-form-label">{lang key='clientareasecurityquestion'}</label>
                    <select name="securityqid" id="inputSecurityQid" class="form-control custom-select">
                        {foreach $securityQuestions as $question}
                            <option value="{$question->id}">
                                {$question->question}
                            </option>
                        {/foreach}
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="inputSecurityAns1" class="col-form-label">{lang key='clientareasecurityanswer'}</label>
                            <input type="password" name="securityqans" id="inputSecurityAns1" class="form-control" autocomplete="off" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="inputSecurityAns2" class="col-form-label">{lang key='clientareasecurityconfanswer'}</label>
                            <input type="password" name="securityqans2" id="inputSecurityAns2" class="form-control" autocomplete="off" />
                        </div>
                    </div>
                </div>

                <p>
                    <input class="btn btn-primary" type="submit" name="submit" value="{lang key='clientareasavechanges'}" />
                    <input class="btn btn-default" type="reset" value="{lang key='cancel'}" />
                </p>
            </form>
        </div>
    </div>
{/if}

{if $twoFactorAuthAvailable}
    <div class="card">
        <div class="card-body">
            <h3 class="card-title">{lang key='twofactorauth'} (App / TOTP)</h3>

            <p class="twofa-config-link disable{if !$twoFactorAuthEnabled} w-hidden{/if}">
                {lang key='twofacurrently'} <strong>{lang key='enabled'|strtolower}</strong>
            </p>
            <p class="twofa-config-link enable{if $twoFactorAuthEnabled} w-hidden{/if}">
                {lang key='twofacurrently'} <strong>{lang key='disabled'|strtolower}</strong>
            </p>

            {if $twoFactorAuthRequired}
                {include file="$template/includes/alert.tpl" type="warning" msg="{lang key="clientAreaSecurityTwoFactorAuthRequired"}"}
            {else}
                {include file="$template/includes/alert.tpl" type="warning" msg="{lang key="clientAreaSecurityTwoFactorAuthRecommendation"}"}
            {/if}

            <a href="{routePath('account-security-two-factor-disable')}" class="btn btn-danger open-modal twofa-config-link disable{if !$twoFactorAuthEnabled} w-hidden{/if}" data-modal-title="{lang key='twofadisable'}" data-modal-class="twofa-setup" data-btn-submit-label="{lang key='twofadisable'}" data-btn-submit-color="danger" data-btn-submit-id="btnDisable2FA">
                {lang key='twofadisableclickhere'}
            </a>
            <a href="{routePath('account-security-two-factor-enable')}" class="btn btn-success open-modal twofa-config-link enable{if $twoFactorAuthEnabled} w-hidden{/if}" data-modal-title="{lang key='twofaenable'}" data-modal-class="twofa-setup" data-btn-submit-id="btnEnable2FA">
                {lang key='twofaenableclickhere'}
            </a>
        </div>
    </div>
{/if}
