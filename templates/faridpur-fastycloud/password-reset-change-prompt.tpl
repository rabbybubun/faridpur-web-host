<p class="text-muted mb-4" style="color: #64748b; font-size: 14.5px; line-height: 1.5; margin-bottom: 22px;">{lang key='pwresetenternewpw'}</p>

<form class="using-password-strength" method="POST" action="{routePath('password-reset-change-perform')}" id="frmResetChange">
    <input type="hidden" name="token" value="{$token}" />
    <input type="hidden" name="answer" id="answer" value="{$securityAnswer}" />

    <div id="newPassword1" class="form-group has-feedback mb-3">
        <label class="control-label" for="inputNewPassword1" style="font-weight: 600; color: #1e293b; font-size: 13.5px; margin-bottom: 6px; display: block;">{lang key='newpassword'}</label>
        <div class="pw-field-wrap">
            <input type="password" name="newpw" id="inputNewPassword1" class="form-control" autocomplete="new-password" placeholder="Enter new password" style="padding-right: 48px !important;" />
            <button type="button" class="pw-eye-btn" onclick="toggleResetPw('inputNewPassword1', 'resetEyeIcon1')" id="resetEyeBtn1" title="Toggle password visibility" aria-label="Toggle password visibility">
                <i class="fas fa-eye-slash" id="resetEyeIcon1"></i>
            </button>
        </div>
    </div>

    <div id="newPassword2" class="form-group has-feedback mb-3">
        <label class="control-label" for="inputNewPassword2" style="font-weight: 600; color: #1e293b; font-size: 13.5px; margin-bottom: 6px; display: block;">{lang key='confirmnewpassword'}</label>
        <div class="pw-field-wrap">
            <input type="password" name="confirmpw" id="inputNewPassword2" class="form-control" autocomplete="new-password" placeholder="Confirm new password" style="padding-right: 48px !important;" />
            <button type="button" class="pw-eye-btn" onclick="toggleResetPw('inputNewPassword2', 'resetEyeIcon2')" id="resetEyeBtn2" title="Toggle password visibility" aria-label="Toggle password visibility">
                <i class="fas fa-eye-slash" id="resetEyeIcon2"></i>
            </button>
        </div>
        <div id="inputNewPassword2Msg"></div>
    </div>

    <div class="form-group mb-4">
        <label class="control-label" style="font-weight: 600; color: #1e293b; font-size: 13.5px; margin-bottom: 6px; display: block;">{lang key='pwstrength'}</label>
        {include file="$template/includes/pwstrength.tpl" maximumPasswordLength=$maximumPasswordLength}
    </div>

    <div class="form-group mb-0">
        <div class="pw-actions-row">
            <button type="reset" class="btn btn-cancel-reset" id="btnResetCancel">
                <i class="fas fa-times mr-1" style="font-size: 13px; margin-right: 4px;"></i> {lang key='cancel'}
            </button>
            <button class="btn btn-save-changes" type="submit" name="submit" id="btnResetSubmit">
                <i class="fas fa-check-circle mr-1" style="font-size: 14px; margin-right: 4px;"></i> {lang key='clientareasavechanges'}
            </button>
        </div>
    </div>

</form>

<script>
function toggleResetPw(inputId, iconId) {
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
window.toggleResetPw = toggleResetPw;

jQuery(document).ready(function() {
    jQuery(document).on("click", ".pw-eye-btn", function(e) {
        e.preventDefault();
        var btnId = jQuery(this).attr("id");
        var inputId = btnId === "resetEyeBtn2" ? "inputNewPassword2" : "inputNewPassword1";
        var iconId = btnId === "resetEyeBtn2" ? "resetEyeIcon2" : "resetEyeIcon1";
        toggleResetPw(inputId, iconId);
    });

    jQuery("#btnResetCancel").on("click", function() {
        setTimeout(function() {
            jQuery("#passwordStrengthBar .progress-bar").css("width", "0%").attr("aria-valuenow", 0).removeClass("bg-danger bg-warning bg-success");
            jQuery("#passwordStrengthBar .progress-bar .sr-only").text("0%");
            jQuery("#inputNewPassword2Msg").empty();
            jQuery("#inputNewPassword1, #inputNewPassword2").removeClass("is-valid is-invalid is-warning");
            jQuery('.using-password-strength input[type="submit"], .using-password-strength button[type="submit"], #btnResetSubmit').attr('disabled', 'disabled');
        }, 50);
    });
});
</script>
