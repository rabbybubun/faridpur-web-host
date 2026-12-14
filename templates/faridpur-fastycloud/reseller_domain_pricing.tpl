<style>
.reseller-pricing-wrapper {
    font-family: var(--font-body, 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif);
    color: #1e293b;
    margin-bottom: 60px;
}
.reseller-hero-box {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    border-radius: 16px;
    padding: 40px 32px;
    color: #ffffff;
    margin-bottom: 30px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.2);
}
.reseller-hero-box::after {
    content: '';
    position: absolute;
    right: -40px;
    bottom: -40px;
    width: 260px;
    height: 260px;
    background: radial-gradient(circle, rgba(22, 163, 74, 0.25) 0%, rgba(22, 163, 74, 0) 70%);
    border-radius: 50%;
    pointer-events: none;
}
.reseller-badge {
    background: #16a34a;
    color: #fff;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    padding: 5px 12px;
    border-radius: 20px;
    letter-spacing: 0.5px;
    display: inline-block;
    margin-bottom: 14px;
}
.pricing-filter-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    background: #ffffff;
    padding: 16px 20px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    margin-bottom: 24px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}
.currency-pill-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 16px;
    border-radius: 8px;
    font-size: 13.5px;
    font-weight: 700;
    text-decoration: none;
    border: 1px solid #cbd5e1;
    color: #475569;
    background: #ffffff;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 1px 2px rgba(0,0,0,0.03);
}
.currency-pill-btn:hover {
    border-color: #16a34a;
    color: #16a34a;
    background: #f0fdf4;
    text-decoration: none;
    transform: translateY(-1px);
}
.currency-pill-btn.active {
    background: #16a34a;
    border-color: #16a34a;
    color: #ffffff !important;
    box-shadow: 0 3px 8px rgba(22, 163, 74, 0.35);
}
.currency-pill-btn.active i {
    color: #ffffff;
}
.reseller-table-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(0,0,0,0.04);
}
.reseller-price-table {
    margin-bottom: 0;
}
.reseller-price-table th {
    background: #f8fafc;
    color: #334155;
    font-weight: 700;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 14px 18px;
    border-bottom: 2px solid #e2e8f0;
}
.reseller-price-table td {
    padding: 14px 18px;
    font-size: 14.5px;
    vertical-align: middle;
    border-top: 1px solid #f1f5f9;
}
.tld-pill {
    font-size: 16px;
    font-weight: 800;
    color: #0f172a;
    background: #f1f5f9;
    padding: 4px 10px;
    border-radius: 6px;
    border: 1px solid #e2e8f0;
    display: inline-block;
}
.price-tag {
    font-weight: 700;
    color: #059669;
    font-size: 15px;
}
/* Why Choose Domain Reseller Cards */
.reseller-features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 24px;
}
.reseller-feature-card {
    background: #ffffff;
    border: 1px solid #edf2f7;
    border-radius: 16px;
    padding: 34px 28px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}
.reseller-feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.08);
    border-color: #cbd5e1;
}
.reseller-feature-icon {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    margin-bottom: 20px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.reseller-feature-title {
    font-size: 19px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 10px;
}
.reseller-feature-desc {
    font-size: 14px;
    color: #64748b;
    line-height: 1.6;
    margin: 0;
}

/* WHMCS Integration Section */
.whmcs-integration-section {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 44px 36px;
    margin-bottom: 56px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
}
.integration-steps-container {
    display: flex;
    flex-direction: column;
    gap: 20px;
}
.integration-step-row {
    display: flex;
    align-items: flex-start;
    gap: 22px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 24px;
    transition: all 0.2s ease;
}
.integration-step-row:hover {
    background: #ffffff;
    border-color: #16a34a;
    box-shadow: 0 4px 16px rgba(22, 163, 74, 0.08);
}
.step-number-badge {
    width: 44px;
    height: 44px;
    background: #16a34a;
    color: #ffffff;
    font-size: 18px;
    font-weight: 900;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 3px 8px rgba(22, 163, 74, 0.3);
}
.step-content-box {
    flex-grow: 1;
}
.step-title {
    font-size: 17px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 6px;
}
.step-desc {
    font-size: 14px;
    color: #475569;
    line-height: 1.6;
    margin: 0;
}
.step-code-path {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    padding: 8px 14px;
    font-size: 13px;
    color: #1e293b;
    margin-top: 10px;
    display: inline-block;
}
.step-points-list {
    margin: 10px 0 0 0;
    padding-left: 20px;
    font-size: 13.5px;
    color: #334155;
    line-height: 1.6;
}

@media (max-width: 768px) {
    .pricing-filter-bar {
        flex-direction: column;
        align-items: stretch;
    }
    .pricing-filter-bar > div:last-child {
        width: 100% !important;
    }
    .whmcs-integration-section {
        padding: 28px 18px;
    }
    .integration-step-row {
        flex-direction: column;
        gap: 14px;
    }
}
</style>

<div class="reseller-pricing-wrapper">
    <!-- Hero Banner -->
    <div class="reseller-hero-box">
        <span class="reseller-badge"><i class="fas fa-crown"></i> Exclusive Partner Rates</span>
        <h1 style="font-size: 28px; font-weight: 800; margin-bottom: 12px; color: #fff;">Wholesale Domain Reseller Pricing</h1>
        <p style="font-size: 15px; color: #94a3b8; max-width: 650px; line-height: 1.6; margin-bottom: 20px;">
            Enjoy our lowest wholesale pricing for top-level domains. Connect seamlessly to your own WHMCS billing system with our ready-to-use <strong>FaridpurReseller</strong> registrar module.
        </p>
        <div style="display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
            <a href="cart.php?a=add&pid=4" class="btn btn-success" style="background:#16a34a; border:none; font-weight:700; padding:10px 22px; border-radius:8px;">
                <i class="fas fa-shopping-cart"></i> Apply for Reseller Account ({$setupFeeUnit} Setup)
            </a>
            <span style="font-size:13px; color:#cbd5e1;"><i class="fas fa-bolt" style="color:#f59e0b;"></i> Instant Automated Activation</span>
        </div>
    </div>

    <!-- Filter & Currency Bar -->
    <div class="pricing-filter-bar">
        <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
            <span style="font-size:13.5px; font-weight:700; color:#334155; display:inline-flex; align-items:center; gap:6px;">
                <i class="fas fa-coins" style="color:#059669;"></i> Currency:
            </span>
            {foreach from=$currencies item=curr}
                <a href="reseller_domain_pricing.php?currency={$curr.id}" class="currency-pill-btn {if $curr.id == $activeCurrency.id || $curr.id == $activeCurrencyId}active{/if}">
                    {if $curr.code == 'USD'}<i class="fas fa-dollar-sign"></i>{else}<i class="fas fa-coins"></i>{/if} {$curr.code} ({if $curr.code == 'USD'}${else}TK{/if})
                </a>
            {/foreach}
        </div>

        <div style="position:relative; width:260px;">
            <input type="text" id="tldFilterInput" class="form-control" placeholder="Search TLD (e.g. .com, .net)..." style="height:38px; font-size:13px; padding-left:32px; border-radius:6px;" onkeyup="filterTldPricing()">
            <i class="fas fa-search" style="position:absolute; left:10px; top:12px; color:#94a3b8; font-size:13px;"></i>
        </div>
    </div>

    <!-- Pricing Table -->
    <div class="reseller-table-card">
        <div class="table-responsive">
            <table class="table reseller-price-table" id="pricingTable">
                <thead>
                    <tr>
                        <th style="width:25%;">TLD Extension</th>
                        <th style="width:25%;">Reseller Registration (1 Yr)</th>
                        <th style="width:25%;">Reseller Renewal (1 Yr)</th>
                        <th style="width:25%;">Reseller Transfer (1 Yr)</th>
                    </tr>
                </thead>
                <tbody>
                    {foreach from=$pricingList item=item}
                        <tr class="tld-row">
                            <td>
                                <span class="tld-pill">{$item.extension}</span>
                            </td>
                            <td>
                                <span class="price-tag">{$item.register_formatted}</span>
                            </td>
                            <td>
                                <span class="price-tag">{$item.renew_formatted}</span>
                            </td>
                            <td>
                                <span class="price-tag">{$item.transfer_formatted}</span>
                            </td>
                        </tr>
                    {/foreach}
                </tbody>
            </table>
        </div>
    </div>

    <!-- =========================================================================
         WHY CHOOSE DOMAIN RESELLER? (MATCHING USER SCREENSHOT)
         ========================================================================= -->
    <div class="reseller-why-section" style="margin-top: 56px; margin-bottom: 56px;">
        <h2 style="font-size: 32px; font-weight: 900; color: #0f172a; text-align: center; margin-bottom: 0;">Why Choose Domain Reseller?</h2>
        <div style="width: 54px; height: 4px; background: #16a34a; border-radius: 2px; margin: 14px auto 40px auto;"></div>

        <div class="reseller-features-grid">
            <!-- Card 1: PDR Control Panel -->
            <div class="reseller-feature-card">
                <div class="reseller-feature-icon" style="background: #10b981; color: #ffffff;">
                    <i class="fas fa-sliders-h"></i>
                </div>
                <h3 class="reseller-feature-title">PDR Control Panel</h3>
                <p class="reseller-feature-desc">Easy to use reseller control panel with complete management features.</p>
            </div>

            <!-- Card 2: White Label Reselling -->
            <div class="reseller-feature-card">
                <div class="reseller-feature-icon" style="background: #3b82f6; color: #ffffff;">
                    <i class="fas fa-tag"></i>
                </div>
                <h3 class="reseller-feature-title">White Label Reselling</h3>
                <p class="reseller-feature-desc">Completely white labelled program — your brand, your business.</p>
            </div>

            <!-- Card 3: Instant Fund Add -->
            <div class="reseller-feature-card">
                <div class="reseller-feature-icon" style="background: #f59e0b; color: #ffffff;">
                    <i class="fas fa-wallet"></i>
                </div>
                <h3 class="reseller-feature-title">Instant Fund Add</h3>
                <p class="reseller-feature-desc">Add domain reseller funds instantly anytime via multiple payment gateways.</p>
            </div>

            <!-- Card 4: WHMCS Integration -->
            <div class="reseller-feature-card">
                <div class="reseller-feature-icon" style="background: #84cc16; color: #ffffff;">
                    <i class="fas fa-cogs"></i>
                </div>
                <h3 class="reseller-feature-title">WHMCS Integration</h3>
                <p class="reseller-feature-desc">Seamlessly integrate with WHMCS for automated billing and domain management.</p>
            </div>

            <!-- Card 5: Bulk Domain Registration -->
            <div class="reseller-feature-card">
                <div class="reseller-feature-icon" style="background: #64748b; color: #ffffff;">
                    <i class="fas fa-tasks"></i>
                </div>
                <h3 class="reseller-feature-title">Bulk Domain Registration</h3>
                <p class="reseller-feature-desc">Register multiple domains at once with our bulk registration tool.</p>
            </div>

            <!-- Card 6: 24/7 Support -->
            <div class="reseller-feature-card">
                <div class="reseller-feature-icon" style="background: #0284c7; color: #ffffff;">
                    <i class="fas fa-headset"></i>
                </div>
                <h3 class="reseller-feature-title">24/7 Support</h3>
                <p class="reseller-feature-desc">Get round-the-clock technical support for all your reseller queries.</p>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         INTEGRATION WITH WHMCS (STEP BY STEP PROCESS)
         ========================================================================= -->
    <div class="whmcs-integration-section">
        <div style="text-align: center; max-width: 720px; margin: 0 auto 36px auto;">
            <span style="font-size: 12px; font-weight: 800; color: #16a34a; text-transform: uppercase; letter-spacing: 1px; display: inline-block; margin-bottom: 8px;">Automated Reseller API</span>
            <h2 style="font-size: 30px; font-weight: 900; color: #0f172a; margin-bottom: 10px;">Integration With WHMCS</h2>
            <p style="font-size: 15px; color: #64748b; line-height: 1.6; margin: 0;">
                Follow this simple step-by-step guide to connect Faridpur Web Host domain reseller API with your own WHMCS billing system in less than 5 minutes.
            </p>
        </div>

        <div class="integration-steps-container">
            <!-- Step 1 -->
            <div class="integration-step-row">
                <div class="step-number-badge">1</div>
                <div class="step-content-box">
                    <h4 class="step-title">Download &amp; Extract the Registrar Module</h4>
                    <p class="step-desc">
                        Download the official <strong>FaridpurReseller</strong> WHMCS registrar module archive. Unzip the file and upload the contents to your WHMCS server directory.
                    </p>
                    <div class="step-code-path">
                        <i class="fas fa-folder" style="color: #f59e0b; margin-right: 6px;"></i>
                        Target Directory: <code>/modules/registrars/FaridpurReseller/</code>
                    </div>
                    <div style="margin-top: 14px;">
                        <a href="modules/addons/DomainsReseller/downloads/FaridpurReseller.zip" class="btn btn-sm btn-success" style="background: #16a34a; border: none; font-weight: 700; padding: 8px 18px; border-radius: 6px; box-shadow: 0 2px 6px rgba(22, 163, 74, 0.25);">
                            <i class="fas fa-download"></i> Download FaridpurReseller.zip
                        </a>
                    </div>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="integration-step-row">
                <div class="step-number-badge">2</div>
                <div class="step-content-box">
                    <h4 class="step-title">Activate the Registrar in WHMCS Admin</h4>
                    <p class="step-desc">
                        Log in to your WHMCS Administration area and navigate to:
                    </p>
                    <div class="step-code-path">
                        <i class="fas fa-arrow-right" style="color: #16a34a; margin-right: 6px;"></i>
                        <strong>Configuration</strong> &rarr; <strong>System Settings</strong> &rarr; <strong>Domain Registrars</strong> <em>(or Setup &rarr; Products/Services &rarr; Domain Registrars in WHMCS 7.x)</em>
                    </div>
                    <p class="step-desc" style="margin-top: 8px;">
                        Scroll through the registrars list to find <strong>FaridpurReseller</strong> and click the green <strong>Activate</strong> button.
                    </p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="integration-step-row">
                <div class="step-number-badge">3</div>
                <div class="step-content-box">
                    <h4 class="step-title">Configure Your Reseller Credentials &amp; API Key</h4>
                    <p class="step-desc">
                        Enter your reseller credentials from your Faridpur Web Host client portal:
                    </p>
                    <ul class="step-points-list">
                        <li><strong>Reseller Email:</strong> Your registered account email at Faridpur Web Host.</li>
                        <li><strong>API Key:</strong> Your secure API token generated under <em>Client Area &rarr; Reseller &rarr; API Settings</em>.</li>
                    </ul>
                    <p class="step-desc" style="margin-top: 8px;">
                        Click <strong>Save Changes</strong> to save your configuration and establish a secure connection.
                    </p>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="integration-step-row">
                <div class="step-number-badge">4</div>
                <div class="step-content-box">
                    <h4 class="step-title">Set Up TLDs &amp; Auto Registration in Domain Pricing</h4>
                    <p class="step-desc">
                        Go to <strong>System Settings</strong> &rarr; <strong>Domain Pricing</strong> in your WHMCS:
                    </p>
                    <ul class="step-points-list">
                        <li>Select <strong>FaridpurReseller</strong> in the <strong>Auto Registration</strong> dropdown for each TLD (e.g. <code>.com</code>, <code>.net</code>, <code>.org</code>, <code>.xyz</code>).</li>
                        <li>Set your own retail selling prices to your customers to earn healthy profit margins on top of our wholesale rates!</li>
                    </ul>
                </div>
            </div>

            <!-- Step 5 -->
            <div class="integration-step-row">
                <div class="step-number-badge">5</div>
                <div class="step-content-box">
                    <h4 class="step-title">Add Reseller Balance &amp; Enjoy 100% Automated Selling</h4>
                    <p class="step-desc">
                        Add funds to your Domain Reseller balance via bKash, Nagad, Rocket, or Bank Transfer. Whenever a customer places an order on your site, domain registration, DNS management, and renewals execute automatically in real-time!
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action Footer -->
    <div style="margin-top: 30px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:24px; text-align:center;">
        <h3 style="font-size:18px; font-weight:800; color:#0f172a; margin-bottom:8px;">Ready to start your domain reseller business?</h3>
        <p style="font-size:14px; color:#64748b; margin-bottom:16px;">One-time activation fee of only <strong>{$setupFeeUnit}</strong>. No recurring monthly reseller fees.</p>
        <a href="index.php?m=DomainsReseller" class="btn btn-success" style="font-weight:700; padding:10px 24px; border-radius:8px; background:#16a34a; border:none;">
            <i class="fas fa-rocket"></i> Go to Reseller Area
        </a>
    </div>
</div>

<script>
function filterTldPricing() {
    var input = document.getElementById('tldFilterInput');
    var filter = input.value.toLowerCase();
    var rows = document.querySelectorAll('#pricingTable tbody tr.tld-row');
    rows.forEach(function(row) {
        var text = row.querySelector('.tld-pill').textContent.toLowerCase();
        row.style.display = text.indexOf(filter) > -1 ? '' : 'none';
    });
}
</script>
