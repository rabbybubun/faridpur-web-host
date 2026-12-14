<?php
/**
 * Faridpur Web Host - Standalone Affiliate Program Page
 */
require_once __DIR__ . '/custom_core/Auth.php';
require_once __DIR__ . '/custom_core/Layout.php';

use CustomCore\Auth;
use CustomCore\Layout;

Auth::initSession();

if (Auth::isUserLoggedIn()) {
    header('Location: /clientarea.php?action=affiliates');
    exit;
}

Layout::header('Affiliate Program - Faridpur Web Host');
?>
<section class="affiliate-hero" style="padding: 70px 0 50px 0; background: linear-gradient(135deg, #022c22 0%, #064e3b 100%); color: #fff;">
    <div class="container text-center">
        <span class="badge px-3 py-2 mb-3" style="background: rgba(16, 185, 129, 0.2); color: #34d399; border: 1px solid rgba(52, 211, 153, 0.3); font-size: 13px; font-weight: 600; border-radius: 50px;">
            <i class="fas fa-hand-holding-usd mr-1"></i> Earn With Us
        </span>
        <h1 style="font-size: 38px; font-weight: 800; margin-bottom: 15px; color: #ffffff;">Partner With Faridpur Web Host</h1>
        <p style="font-size: 16px; color: #a7f3d0; max-width: 680px; margin: 0 auto 30px auto; line-height: 1.6;">
            Earn up to <strong>15% recurring commission</strong> on every web hosting and server referral. Receive instant payouts directly to your bKash, Nagad, Rocket, or Bank account!
        </p>
        <div class="d-flex justify-content-center gap-3">
            <a href="/register.php" class="btn btn-lg px-4 py-3 mr-3" style="background: #10b981; color: #fff; font-weight: 700; border-radius: 8px; box-shadow: 0 4px 14px rgba(16, 185, 129, 0.4);">
                <i class="fas fa-user-plus mr-2"></i> Join Affiliate Program
            </a>
            <a href="/login.php?redirect=/clientarea.php?action=affiliates" class="btn btn-lg px-4 py-3" style="background: rgba(255,255,255,0.1); color: #fff; font-weight: 700; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2);">
                <i class="fas fa-sign-in-alt mr-2"></i> Affiliate Login
            </a>
        </div>
    </div>
</section>

<section class="affiliate-features" style="padding: 60px 0; background: #f8fafc;">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm p-4 text-center" style="border-radius: 14px; background: #fff;">
                    <div style="width: 60px; height: 60px; border-radius: 50%; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 18px auto;">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <h5 style="font-weight: 700; color: #0f172a;">Generous 15% Payout</h5>
                    <p style="color: #64748b; font-size: 14px; line-height: 1.6; margin: 0;">
                        Earn high commissions on every shared, cPanel, BDIX, and VPS hosting package sold through your unique link.
                    </p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm p-4 text-center" style="border-radius: 14px; background: #fff;">
                    <div style="width: 60px; height: 60px; border-radius: 50%; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 18px auto;">
                        <i class="fas fa-cookie-bite"></i>
                    </div>
                    <h5 style="font-weight: 700; color: #0f172a;">90-Day Cookie Window</h5>
                    <p style="color: #64748b; font-size: 14px; line-height: 1.6; margin: 0;">
                        Visitors who click your link are tracked for 90 days. Even if they purchase weeks later, you get full credit.
                    </p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm p-4 text-center" style="border-radius: 14px; background: #fff;">
                    <div style="width: 60px; height: 60px; border-radius: 50%; background: #fdf2f8; color: #db2777; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 18px auto;">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <h5 style="font-weight: 700; color: #0f172a;">Instant Local Payouts</h5>
                    <p style="color: #64748b; font-size: 14px; line-height: 1.6; margin: 0;">
                        Withdraw earnings directly into bKash, Nagad, Rocket or use them as store credit for your own hosting services.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
Layout::footer();
?>
