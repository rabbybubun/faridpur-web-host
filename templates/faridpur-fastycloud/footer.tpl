{if $loggedin && $templatefile != 'homepage'}
                </div><!-- /.ph-portal-body -->
            </div><!-- /.ph-portal-canvas -->
        </div><!-- /.ph-portal-content-area -->
    </div><!-- /.ph-portal-wrapper -->

    <!-- Floating Shopping Cart Button (Desktop only; hidden on mobile responsive bcz header already has cart icon) -->
    <a href="{$WEB_ROOT}/cart.php?a=view" class="ph-floating-cart-btn d-none d-lg-flex" id="phFloatingCart" title="Shopping Cart">
        <i class="fas fa-shopping-cart"></i>
        {if $cartitemcount > 0}
            <span class="ph-floating-badge" id="phCartCount">{$cartitemcount}</span>
        {/if}
    </a>

    <!-- Support PIN Modal -->
    <div class="modal fade" id="modalSupportPin" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
            <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 20px 40px rgba(0,0,0,0.15);">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title font-weight-bold" style="color: #0f172a;"><i class="fas fa-key text-success mr-2"></i> Support PIN</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center pt-2 pb-4">
                    <p class="text-muted small mb-3">Provide this PIN when contacting Faridpur Web Host customer support for verification.</p>
                    <div class="ph-support-pin-box mb-3" style="position: relative;">
                        <span class="ph-pin-digits" id="phSupportPinDigits">{if $supportPin}{$supportPin}{else}{$clientsdetails.id|string_format:"%04d"}{/if}</span>
                    </div>
                    <div class="d-flex justify-content-center align-items-center mb-2" style="gap: 8px;">
                        <button type="button" class="btn btn-sm btn-outline-success font-weight-bold" id="btnRegeneratePin" style="border-radius: 8px; padding: 6px 14px; font-size: 12px;">
                            <i class="fas fa-sync-alt mr-1" id="iconRegenPin"></i> Generate New PIN
                        </button>
                        <button type="button" class="btn btn-sm btn-light font-weight-bold text-muted" id="btnCopySupportPin" style="border-radius: 8px; padding: 6px 12px; font-size: 12px; border: 1px solid #e2e8f0;">
                            <i class="far fa-copy mr-1"></i> Copy
                        </button>
                    </div>
                    <div id="pinStatusMsg" style="font-size: 11px; min-height: 18px; transition: all 0.3s;" class="text-muted"></div>
                </div>
            </div>
        </div>
    </div>
    <script>
    (function() {
        var btnRegen = document.getElementById("btnRegeneratePin");
        var btnCopy = document.getElementById("btnCopySupportPin");
        var digits = document.getElementById("phSupportPinDigits");
        var msg = document.getElementById("pinStatusMsg");
        var icon = document.getElementById("iconRegenPin");

        if (btnRegen && digits) {
            btnRegen.addEventListener("click", function() {
                btnRegen.disabled = true;
                if (icon) icon.classList.add("fa-spin");
                if (msg) msg.textContent = "Generating unique Security PIN...";

                fetch("chatbot_api.php?action=regenerate_pin", { method: "POST" })
                    .then(function(r) { return r.json(); })
                    .then(function(res) {
                        btnRegen.disabled = false;
                        if (icon) icon.classList.remove("fa-spin");
                        if (res.success && res.pin) {
                            digits.textContent = res.pin;
                            digits.style.transition = "transform 0.2s ease";
                            digits.style.transform = "scale(1.15)";
                            setTimeout(function() { digits.style.transform = "scale(1)"; }, 250);
                            if (msg) {
                                msg.innerHTML = "<span class='text-success font-weight-bold'>✓ New Security PIN generated &amp; saved!</span>";
                                setTimeout(function() { if (msg) msg.textContent = ""; }, 3500);
                            }
                            if (window.CLIENT_PIN !== undefined) {
                                window.CLIENT_PIN = res.pin;
                            }
                        } else {
                            if (msg) msg.innerHTML = "<span class='text-danger'>" + (res.error || "Could not generate PIN") + "</span>";
                        }
                    })
                    .catch(function() {
                        btnRegen.disabled = false;
                        if (icon) icon.classList.remove("fa-spin");
                        if (msg) msg.innerHTML = "<span class='text-danger'>Connection error. Please try again.</span>";
                    });
            });
        }

        if (btnCopy && digits) {
            btnCopy.addEventListener("click", function() {
                var pinText = digits.textContent.trim().replace(/\s+/g, "");
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(pinText);
                    var origHtml = btnCopy.innerHTML;
                    btnCopy.innerHTML = "<i class='fas fa-check text-success mr-1'></i> Copied!";
                    setTimeout(function() { btnCopy.innerHTML = origHtml; }, 2000);
                }
            });
        // Desktop & Mobile Sidebar Collapse / Expand Toggle
        var wrapper = document.getElementById("phPortalWrapper");
        var collapseBtn = document.getElementById("sidebarCollapseBtn");
        var topToggleBtn = document.getElementById("portalTopToggleBtn");
        var homeToggleBtn = document.getElementById("portalHomeToggleBtn");
        var mobileToggleBtn = document.getElementById("phSidebarToggle");
        var sidebar = document.getElementById("phPortalSidebar");
        var backdrop = document.getElementById("phSidebarBackdrop");

        function toggleDesktopSidebar(e) {
            if (e) e.preventDefault();
            if (!wrapper) return;
            var isCollapsed = wrapper.classList.toggle("ph-sidebar-collapsed");
            try {
                localStorage.setItem("fwh_sidebar_mini", isCollapsed ? "1" : "0");
            } catch(err) {}
        }

        if (collapseBtn) collapseBtn.addEventListener("click", toggleDesktopSidebar);
        if (topToggleBtn) topToggleBtn.addEventListener("click", toggleDesktopSidebar);
        if (homeToggleBtn) homeToggleBtn.addEventListener("click", toggleDesktopSidebar);

        if (mobileToggleBtn && sidebar) {
            mobileToggleBtn.addEventListener("click", function(e) {
                e.preventDefault();
                sidebar.classList.toggle("show");
                if (backdrop) backdrop.classList.toggle("show");
            });
        }
        if (backdrop && sidebar) {
            backdrop.addEventListener("click", function() {
                sidebar.classList.remove("show");
                backdrop.classList.remove("show");
            });
        }
    })();
    </script>
{else}
    {if $templatefile != 'homepage' && $templatefile != 'bd-domain' && !in_array($templatefile, ['whois', 'tools', 'ip-lookup', 'dns-lookup', 'ssl-checker', 'speed-test', 'headers', 'ping-test', 'seo-checker'])}
                </div><!-- /.primary-content -->
            </div><!-- /.row -->
        </div><!-- /.main-content-container -->
    </section><!-- /#main-body -->
    {/if}

    <!-- Pre-Footer Quick CTA Banner -->
    <div class="container">
        <div class="fasty-prefooter-cta">
            <div class="cta-content">
                <div>
                    <h3 class="cta-title">{$themeSettings.cta_title|default:'Need Help Choosing the Right Hosting Plan?'}</h3>
                    <p class="cta-text">{$themeSettings.cta_desc|default:'Our Faridpur Web Host engineers are available 24/7 on WhatsApp to assist your migration &amp; setup.'}</p>
                </div>
                <div class="cta-btn-group">
                    {assign var="rawWhatsApp" value=$themeSettings.whatsapp_number|default:'8801796382854'|regex_replace:'/[^0-9]/':''}
                    <a href="https://wa.me/{$rawWhatsApp}?text={$themeSettings.whatsapp_msg|default:'Hello%20Faridpur%20Web%20Host,%20I%20need%20help%20with%20hosting'|escape:'url'}" target="_blank" class="btn-cta-whatsapp">
                        <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                    </a>
                    <a href="{$WEB_ROOT}/contact.php" class="btn-hero-outline">
                        <i class="far fa-envelope"></i> Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Footer -->
    <footer class="fasty-footer ph-footer-layout">
        <div class="container">
            <div class="ph-footer-bottom-grid">
                <!-- Col 1: Our Address -->
                <div class="ph-fb-col ph-fb-col-address">
                    <h4 class="ph-fb-title">Our Address</h4>
                    <div class="ph-title-line"></div>
                    <div class="ph-address-box">
                        <h5 class="ph-brand-heading">{$companyname|default:'Faridpur Web Host'}</h5>
                        <p class="ph-fb-text">
                            {$themeSettings.office_address|default:'Faridpur Sadar, Faridpur - 7800, Dhaka - Bangladesh'}
                        </p>
                        <div class="ph-footer-contact">
                            <p class="contact-item">
                                <i class="fas fa-phone-alt"></i>
                                <a href="tel:{$themeSettings.phone_number|default:'+8801796382854'}">{$themeSettings.phone_number|default:'+880 1796-382854'}</a>
                                <span class="contact-hours">(10AM-8PM)</span>
                            </p>
                            <p class="contact-item">
                                <i class="far fa-envelope"></i>
                                <a href="mailto:{$themeSettings.support_email|default:'support@faridpurwebhost.com'}">{$themeSettings.support_email|default:'support@faridpurwebhost.com'}</a>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Col 2: Payment Options & Affiliate -->
                <div class="ph-fb-col ph-fb-col-payment">
                    <h4 class="ph-fb-title">Payment Options</h4>
                    <div class="ph-title-line"></div>
                    <div class="ph-payment-options">
                        <img src="{$WEB_ROOT}/templates/{$template}/img/payments/payment-methods.png" alt="Payment Options - bKash, Nagad, Rocket, BRAC Bank" class="ph-payment-img" width="340" height="114" loading="lazy" decoding="async" />
                    </div>
                    <div class="ph-affiliate-wrap">
                        <a href="{$WEB_ROOT}/affiliates.php" class="ph-affiliate-btn">AFFILIATE</a>
                    </div>
                </div>

                <!-- Col 3: Connect & Updates (Follow Us) -->
                <div class="ph-fb-col ph-fb-col-social">
                    <h4 class="ph-fb-title">Connect With Us</h4>
                    <div class="ph-title-line"></div>
                    <div class="ph-social-links-wrapper">
                        <p class="ph-social-text">To get updates follow us on Facebook, Twitters etc.</p>
                        <div class="ph-social-links-compact">
                            {if $themeSettings.facebook_url|default:'https://www.facebook.com/FaridpurWebHost' != ''}
                                <a href="{$themeSettings.facebook_url|default:'https://www.facebook.com/FaridpurWebHost'}" target="_blank" rel="noopener" class="ph-soc-btn" title="Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            {/if}
                            {if $themeSettings.twitter_url|default:'https://x.com/FaridpurWebHost' != ''}
                                <a href="{$themeSettings.twitter_url|default:'https://x.com/FaridpurWebHost'}" target="_blank" rel="noopener" class="ph-soc-btn" title="X (Twitter)">
                                    <i class="fab fa-twitter"></i>
                                </a>
                            {/if}
                            {if $themeSettings.whatsapp_number || $themeSettings.whatsapp_url}
                                <a href="https://wa.me/{$rawWhatsApp}?text={$themeSettings.whatsapp_msg|default:'Hello%20Faridpur%20Web%20Host,%20I%20need%20help%20with%20hosting'|escape:'url'}" target="_blank" rel="noopener" class="ph-soc-btn ph-soc-wa" title="WhatsApp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            {/if}
                            {if $themeSettings.youtube_url|default:'https://www.youtube.com/@FaridpurWebHost' != ''}
                                <a href="{$themeSettings.youtube_url|default:'https://www.youtube.com/@FaridpurWebHost'}" target="_blank" rel="noopener" class="ph-soc-btn" title="YouTube">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            {/if}
                            {if $themeSettings.instagram_url}
                                <a href="{$themeSettings.instagram_url}" target="_blank" rel="noopener" class="ph-soc-btn" title="Instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            {/if}
                        </div>
                        <div class="ph-direct-support-box">
                            <a href="https://wa.me/{$rawWhatsApp}" target="_blank" class="ph-wa-help-btn">
                                <i class="fab fa-whatsapp"></i> 24/7 WhatsApp Helpdesk
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Col 4: Company Links -->
                <div class="ph-fb-col ph-fb-col-company">
                    <h4 class="ph-fb-title">Company</h4>
                    <div class="ph-title-line"></div>
                    <ul class="ph-footer-links-small">
                        <li><a href="{$WEB_ROOT}/terms.php">Terms &amp; Conditions</a></li>
                        <li><a href="{$WEB_ROOT}/privacy.php">Privacy Policy</a></li>
                        <li><a href="{$WEB_ROOT}/refund.php">Refund Policy</a></li>
                        <li><a href="{$WEB_ROOT}/contact.php">Contact Us</a></li>
                        <li><a href="{$WEB_ROOT}/about.php">About Us</a></li>
                    </ul>
                </div>
            </div>

            <!-- Professional Grounding & Local Cloud Ecosystem Card -->
            <div class="fwh-pro-footer-card">
                <div class="fwh-pro-card-top">
                    <div class="fwh-pro-brand-meta">
                        <span class="fwh-pro-location-badge">
                            <i class="fas fa-map-marker-alt"></i> ফরিদপুর ও জাতীয় ক্লাউড হাব
                        </span>
                        <span class="fwh-pro-verified-badge">
                            <i class="fas fa-shield-alt"></i> ট্রেড রেজিস্টার্ড ও বিশ্বস্ত প্রোভাইডার
                        </span>
                    </div>
                    <div class="fwh-pro-status-badge">
                        <span class="fwh-pulse-dot"></span> ৯৯.৯% সার্ভার আপটাইম মনিটরড
                    </div>
                </div>

                <div class="fwh-pro-card-body">
                    <h5 class="fwh-pro-brand-title">
                        ফরিদপুর ওয়েব হোস্ট <span class="en-sub">(Faridpur Web Host)</span>
                    </h5>
                    <p class="fwh-pro-brand-desc">
                        ফরিদপুর এবং সমগ্র বাংলাদেশের নির্ভরযোগ্য ক্লাউড ওয়েব হোস্টিং, সাশ্রয়ী মূল্যে ডোমেইন রেজিস্ট্রেশন, উচ্চগতির এন্টারপ্রাইজ ওয়েব হোস্টিং ও রিয়েল-টাইম অটোমেটেড ডোমেইন রিসেলার সার্ভিস প্রোভাইডার। বিকাশ, নগদ ও রকেটে অটোমেটিক ইনস্ট্যান্ট অ্যাক্টিভেশন এবং ২৪/৭ বাংলা ও ইংরেজি সার্বক্ষণিক টেকনিক্যাল সাপোর্ট।
                    </p>
                    
                    <div class="fwh-pro-trust-badges">
                        <div class="fwh-tb-item">
                            <i class="fas fa-bolt"></i>
                            <span>পিওর NVMe Gen4 ক্লাউড</span>
                        </div>
                        <div class="fwh-tb-item">
                            <i class="fas fa-shield-alt"></i>
                            <span>ফ্রি SSL ও Imunify360</span>
                        </div>
                        <div class="fwh-tb-item">
                            <i class="fas fa-wallet"></i>
                            <span>বিকাশ, নগদ, রকেটে ইনস্ট্যান্ট পে</span>
                        </div>
                        <div class="fwh-tb-item">
                            <i class="fas fa-headset"></i>
                            <span>২৪/৭ লাইভ হোয়াটসঅ্যাপ সাপোর্ট</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Services & Webmaster Tools Chips Ribbon -->
                <div class="fwh-pro-services-ribbon">
                    <div class="fwh-ribbon-tag">
                        <i class="fas fa-compass"></i> <span>কুইক সার্ভিস ও ফ্রি নেটওয়ার্ক টুলস:</span>
                    </div>
                    <div class="fwh-chips-flex">
                        <a href="{$WEB_ROOT}/web-hosting.php" class="fwh-chip-item fwh-chip-blue" title="NVMe ওয়েব হোস্টিং">
                            <span class="fwh-chip-icon"><i class="fas fa-server"></i></span>
                            <span class="fwh-chip-text">NVMe ওয়েব হোস্টিং</span>
                        </a>
                        <a href="{$WEB_ROOT}/services.php" class="fwh-chip-item fwh-chip-amber" title="ওয়েব ও আইটি সার্ভিস">
                            <span class="fwh-chip-icon"><i class="fas fa-code"></i></span>
                            <span class="fwh-chip-text">ওয়েব ও আইটি সার্ভিস</span>
                        </a>
                        <a href="{$WEB_ROOT}/domain.php" class="fwh-chip-item fwh-chip-emerald" title="ডোমেইন রেজিস্ট্রেশন">
                            <span class="fwh-chip-icon"><i class="fas fa-globe"></i></span>
                            <span class="fwh-chip-text">ডোমেইন রেজিস্ট্রেশন</span>
                        </a>
                        <a href="{$WEB_ROOT}/reseller_domain_pricing.php" class="fwh-chip-item fwh-chip-purple" title="ডোমেইন রিসেলার (WHMCS)">
                            <span class="fwh-chip-icon"><i class="fas fa-handshake"></i></span>
                            <span class="fwh-chip-text">ডোমেইন রিসেলার</span>
                        </a>
                        <a href="{$WEB_ROOT}/tools.php" class="fwh-chip-item fwh-chip-pink" title="ফ্রি ওয়েবমাস্টার টুলস">
                            <span class="fwh-chip-icon"><i class="fas fa-tools"></i></span>
                            <span class="fwh-chip-text">ওয়েবমাস্টার টুলস</span>
                        </a>
                        <a href="{$WEB_ROOT}/ssl_checker.php" class="fwh-chip-item fwh-chip-green" title="SSL চেকার">
                            <span class="fwh-chip-icon"><i class="fas fa-lock"></i></span>
                            <span class="fwh-chip-text">SSL চেকার</span>
                        </a>
                        <a href="{$WEB_ROOT}/dns_lookup.php" class="fwh-chip-item fwh-chip-cyan" title="DNS লুকআপ">
                            <span class="fwh-chip-icon"><i class="fas fa-network-wired"></i></span>
                            <span class="fwh-chip-text">DNS লুকআপ</span>
                        </a>
                        <a href="{$WEB_ROOT}/whois.php" class="fwh-chip-item fwh-chip-orange" title="Whois সার্চ">
                            <span class="fwh-chip-icon"><i class="fas fa-search"></i></span>
                            <span class="fwh-chip-text">Whois সার্চ</span>
                        </a>
                        <a href="{$WEB_ROOT}/serverstatus.php" class="fwh-chip-item fwh-chip-emerald" title="সার্ভার স্ট্যাটাস">
                            <span class="fwh-chip-icon"><i class="fas fa-heartbeat"></i></span>
                            <span class="fwh-chip-text">সার্ভার স্ট্যাটাস</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Professional Bottom Row: Modern Clean Copyright & Policy Links -->
            <div class="fwh-subfooter-bottom">
                <div class="fwh-cr-block">
                    <p class="fwh-cr-text">
                        &copy; {$date_year} <a href="{$WEB_ROOT}/" class="fwh-cr-brand">{$companyname|default:'Faridpur Web Host'}</a>. All rights reserved.
                    </p>
                    <span class="fwh-cr-tagline">
                        Official Local Cloud &amp; Domain Infrastructure Provider in Bangladesh
                    </span>
                </div>

                <div class="fwh-legal-links-block">
                    <a href="{$WEB_ROOT}/terms.php" class="fwh-legal-link">Terms of Service</a>
                    <span class="fwh-legal-dot"></span>
                    <a href="{$WEB_ROOT}/privacy.php" class="fwh-legal-link">Privacy Policy</a>
                    <span class="fwh-legal-dot"></span>
                    <a href="{$WEB_ROOT}/refund.php" class="fwh-legal-link">Refund Policy</a>
                    <span class="fwh-legal-dot"></span>
                    <a href="{$WEB_ROOT}/serverstatus.php" class="fwh-legal-link fwh-status-link">
                        <i class="fas fa-signal"></i> Network SLA
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Support Button -->
    {if $themeSettings.show_whatsapp|default:'1' != '0'}
    <a href="https://wa.me/{$rawWhatsApp}?text={$themeSettings.whatsapp_msg|default:'Hello%20Faridpur%20Web%20Host,%20I%20have%20an%20inquiry'|escape:'url'}" target="_blank" class="floating-whatsapp-btn" title="Chat with us on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
    {/if}
{/if}


<!-- Standard WHMCS Language Modal -->
{if $languagechangeenabled && count($locales) > 1}
    <div class="modal fade" id="modalChooseLanguage" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-globe"></i> Choose Language</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        {foreach $locales as $locale}
                            <div class="col-6 mb-2">
                                <a href="{$currenturl}?language={$locale.language}" class="btn btn-block btn-outline-light text-dark text-left {if $locale.language == $activeLocale.language}active border-primary{/if}">
                                    {$locale.localisedName}
                                </a>
                            </div>
                        {/foreach}
                    </div>
                </div>
            </div>
        </div>
    </div>
{/if}

<!-- Standard WHMCS Currency Modal -->
{if $currencies|count > 1}
    <div class="modal fade" id="modalChooseCurrency" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-coins"></i> Choose Currency</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        {foreach $currencies as $curr}
                            {if $curr.default}
                            <div class="col-6 mb-2">
                                <a href="{$currenturl}?currency={$curr.id}" class="btn btn-block btn-outline-light text-dark text-left {if $curr.id == $activeCurrency.id}active border-primary{/if}">
                                    {$curr.code} ({$curr.prefix}) <span class="badge badge-primary float-right">Default</span>
                                </a>
                            </div>
                            {/if}
                        {/foreach}
                        {foreach $currencies as $curr}
                            {if !$curr.default}
                            <div class="col-6 mb-2">
                                <a href="{$currenturl}?currency={$curr.id}" class="btn btn-block btn-outline-light text-dark text-left {if $curr.id == $activeCurrency.id}active border-primary{/if}">
                                    {$curr.code} ({$curr.prefix})
                                </a>
                            </div>
                            {/if}
                        {/foreach}
                    </div>
                </div>
            </div>
        </div>
    </div>
{/if}

<!-- Standard WHMCS Dynamic Ajax Modal -->
<div class="modal system-modal fade" id="modalAjax" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Loading...
            </div>
            <div class="modal-footer">
                <div class="float-left loader">
                    <i class="fas fa-circle-notch fa-spin"></i> Loading...
                </div>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary modal-submit">Submit</button>
            </div>
        </div>
    </div>
</div>

{include file="$template/includes/page-message.tpl"}

{if !isset($generatePasswordModalIncluded)}
    {assign var="generatePasswordModalIncluded" value=true}
    {include file="$template/includes/generate-password.tpl"}
{/if}

<!-- Theme Scripts -->
<script src="{$WEB_ROOT}/templates/{$template}/js/theme.js?v={$versionHash}" defer></script>

<!-- Portal Sidebar Scripts (Mobile + Desktop Collapse) -->
{literal}
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ─── Mobile Sidebar (slide-in/out) ───────────────────────────────────────
    var toggleBtn  = document.getElementById('phSidebarToggle');
    var sidebar    = document.getElementById('phPortalSidebar');
    var backdrop   = document.getElementById('phSidebarBackdrop');

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            sidebar.classList.toggle('show');
            if (backdrop) backdrop.classList.toggle('show');
        });
    }
    if (backdrop) {
        backdrop.addEventListener('click', function() {
            if (sidebar) sidebar.classList.remove('show');
            backdrop.classList.remove('show');
        });
    }

    // ─── Desktop Sidebar Collapse / Expand ───────────────────────────────────
    var wrapper      = document.getElementById('phPortalWrapper');
    var collapseBtn  = document.getElementById('sidebarCollapseBtn');
    var collapseIcon = document.getElementById('sidebarCollapseIcon');
    var homeToggleBtn = document.getElementById('portalHomeToggleBtn');

    function toggleDesktopSidebar(e) {
        if (e) e.preventDefault();
        if (!wrapper) return;
        var isCollapsed = wrapper.classList.toggle('ph-sidebar-collapsed');
        try {
            localStorage.setItem('fwh_sidebar_mini', isCollapsed ? '1' : '0');
        } catch(err) {}
        // ‹ when expanded (click to collapse), › when collapsed (click to expand)
        if (collapseIcon) {
            collapseIcon.className = isCollapsed ? 'fas fa-chevron-right' : 'fas fa-chevron-left';
        }
    }

    if (collapseBtn) {
        collapseBtn.addEventListener('click', toggleDesktopSidebar);
    }

    // Sync icon on page load to match persisted state
    if (wrapper && wrapper.classList.contains('ph-sidebar-collapsed') && collapseIcon) {
        collapseIcon.className = 'fas fa-chevron-right';
    }
});
</script>
{/literal}



{$footeroutput}

</body>
</html>
