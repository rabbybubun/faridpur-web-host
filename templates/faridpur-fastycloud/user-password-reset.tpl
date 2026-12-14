<!-- ==========================================================================
     FARIDPUR FASTYCLOUD WHMCS THEME - PASSWORD RESET TEMPLATE
     ========================================================================== -->

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <div class="whmcs-card p-4 p-md-5" style="border-radius: var(--radius-lg); box-shadow: var(--card-shadow);">
            <div class="text-center mb-4">
                <div class="mx-auto mb-3" style="width: 56px; height: 56px; border-radius: 50%; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 24px;">
                    <i class="fas fa-key"></i>
                </div>
                <h2 class="font-weight-bold" style="font-size: 22px; color: var(--dark); margin-bottom: 6px;">
                    {$LANG.pwreset}
                </h2>
                <p class="text-muted" style="font-size: 14px;">
                    Enter your email address below to receive password reset instructions.
                </p>
            </div>

            {if $errorMessage}
                <div class="alert alert-danger" style="border-radius: var(--radius-sm); font-size: 14px;">
                    <i class="fas fa-exclamation-triangle mr-2"></i> {$errorMessage}
                </div>
            {/if}

            {if $successMessage}
                <div class="alert alert-success" style="border-radius: var(--radius-sm); font-size: 14px;">
                    <i class="fas fa-check-circle mr-2"></i> {$successMessage}
                </div>
            {else}
                <form method="post" action="{$WEB_ROOT}/index.php?rp=/password/reset/begin" role="form">
                    <input type="hidden" name="token" value="{$token}" />

                    <div class="form-group mb-4">
                        <label for="inputEmail" class="font-weight-bold text-dark" style="font-size: 13px;">
                            {$LANG.loginemail}
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-right-0"><i class="far fa-envelope text-muted"></i></span>
                            </div>
                            <input type="email" name="email" class="form-control border-left-0" id="inputEmail" placeholder="name@example.com" autofocus required />
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block py-2 font-weight-bold" style="border-radius: var(--radius-sm); font-size: 15px;">
                        <i class="fas fa-paper-plane mr-2"></i> {$LANG.pwresetsubmit}
                    </button>
                </form>
            {/if}

            <div class="text-center mt-4 pt-3 border-top" style="font-size: 14px;">
                <a href="{$WEB_ROOT}/login.php" class="font-weight-bold text-muted">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Login
                </a>
            </div>
        </div>
    </div>
</div>
