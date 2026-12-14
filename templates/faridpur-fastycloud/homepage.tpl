<!-- ==========================================================================
     FARIDPUR FASTYCLOUD WHMCS THEME - HOMEPAGE TEMPLATE
     FastyCloud Modern Layout Adapted for Faridpur Web Host
     Connected with Lagom-Style Theme Manager ($themeSettings)
     ========================================================================== -->

<!-- Hero Section -->
<section class="fasty-hero">
    <div class="hero-background-shapes"></div>
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">
                <span class="pulse-dot"></span>
                <span>{$themeSettings.hero_badge|default:'Ultra-Fast Global NVMe SSD Network'}</span>
            </div>
            <h1 class="hero-title">
                {if $themeSettings.hero_title}
                    {$themeSettings.hero_title}
                {else}
                    Supercharge Your Web Presence with <span class="text-highlight">Ultra-Fast Cloud Hosting</span>
                {/if}
            </h1>
            <p class="hero-subtitle">
                {$themeSettings.hero_subtitle|default:'Experience up to 10x faster page loading with pure NVMe SSDs, LiteSpeed Web Server, automatic backups (3 backups per week), and dedicated 24/7 WhatsApp engineering support from Faridpur Web Host.'}
            </p>
            <div class="hero-btn-group">
                <a href="{$themeSettings.hero_btn1_url|default:'#pricing-plans'}" class="btn-hero-accent">
                    <i class="fas fa-rocket"></i> {$themeSettings.hero_btn1_text|default:'View Hosting Plans'}
                </a>
                <a href="{$themeSettings.hero_btn2_url|default:'#domain-search'}" class="btn-hero-outline">
                    <i class="fas fa-search"></i> {$themeSettings.hero_btn2_text|default:'Search Domain'}
                </a>
            </div>
            <div class="hero-features-chips">
                <div class="chip-item"><i class="fas fa-check-circle"></i> Pure NVMe Storage</div>
                <div class="chip-item"><i class="fas fa-check-circle"></i> 99.9% Uptime SLA</div>
                <div class="chip-item"><i class="fas fa-check-circle"></i> Free Let's Encrypt SSL</div>
                <div class="chip-item"><i class="fas fa-check-circle"></i> Free cPanel Migration</div>
                <div class="chip-item"><i class="fas fa-check-circle"></i> 24/7 WhatsApp Help</div>
            </div>
        </div>

        <!-- Floating Domain Search Section Inside Hero (Eliminates White Space Gap) -->
        {if $themeSettings.show_domain_search|default:'1' != '0'}
        <div class="domain-search-wrapper" id="domain-search" style="margin-top: 45px; position: relative; z-index: 10; padding-bottom: 15px;">
            <div class="domain-search-card">
                <h2 class="domain-search-title">{$themeSettings.domain_search_title|default:'Find and Secure Your Ideal Domain Name'}</h2>
                <p class="domain-search-desc">{$themeSettings.domain_search_desc|default:'Search your brand name today. Free DNS management, email forwarding, and privacy protection included.'}</p>
                
                <form method="post" action="{$WEB_ROOT}/domainchecker.php" id="frmDomainHomepage">
                    <input type="hidden" name="token" value="{$token}" />
                    <div class="domain-input-group">
                        <div class="domain-input-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <input type="text" class="domain-input-field" name="domain" id="inputDomainSearch" placeholder="Type your desired domain name (e.g. yourcompany.com)" autocomplete="off" autocapitalize="none" required />
                        <div class="domain-btn-wrap">
                            <button type="submit" class="btn-domain-search" id="btnDomainSearch">
                                <i class="fas fa-search"></i> Search
                            </button>
                            <button type="submit" name="transfer" value="true" class="btn-domain-transfer" id="btnDomainTransfer">
                                <i class="fas fa-exchange-alt"></i> Transfer
                            </button>
                        </div>
                    </div>
                </form>

                <!-- TLD Price Badges (Dynamic WHMCS Pricing with Currency Support) -->
                <ul class="tld-badges-row">
                    <li class="tld-item" data-tld=".com" title="Click to autofill .com">
                        <img src="{$WEB_ROOT}/templates/{$template}/img/tld/com.svg" width="48" height="18" loading="lazy" decoding="async" alt=".com" />
                        <span class="tld-price">{if isset($dynamicDomainPricing['.com'])}{$dynamicDomainPricing['.com']}{elseif $themeSettings.tld_com_price}{$themeSettings.tld_com_price}{else}$12.89 / 1,610৳{/if}</span>
                    </li>
                    <li class="tld-item" data-tld=".net" title="Click to autofill .net">
                        <img src="{$WEB_ROOT}/templates/{$template}/img/tld/net.svg" width="48" height="18" loading="lazy" decoding="async" alt=".net" />
                        <span class="tld-price">{if isset($dynamicDomainPricing['.net'])}{$dynamicDomainPricing['.net']}{elseif $themeSettings.tld_net_price}{$themeSettings.tld_net_price}{else}$15.68 / 1,959৳{/if}</span>
                    </li>
                    <li class="tld-item" data-tld=".org" title="Click to autofill .org">
                        <img src="{$WEB_ROOT}/templates/{$template}/img/tld/org.svg" width="48" height="18" loading="lazy" decoding="async" alt=".org" />
                        <span class="tld-price">{if isset($dynamicDomainPricing['.org'])}{$dynamicDomainPricing['.org']}{elseif $themeSettings.tld_org_price}{$themeSettings.tld_org_price}{else}$14.50 / 1,810৳{/if}</span>
                    </li>
                    <li class="tld-item" data-tld=".xyz" title="Click to autofill .xyz">
                        <img src="{$WEB_ROOT}/templates/{$template}/img/tld/xyz.svg" width="48" height="18" loading="lazy" decoding="async" alt=".xyz" />
                        <span class="tld-price">{if isset($dynamicDomainPricing['.xyz'])}{$dynamicDomainPricing['.xyz']}{elseif $themeSettings.tld_xyz_price}{$themeSettings.tld_xyz_price}{else}$2.99 / 350৳{/if}</span>
                    </li>
                    <li class="tld-item" data-tld=".com.bd" title="Click to autofill .com.bd">
                        <img src="{$WEB_ROOT}/templates/{$template}/img/tld/bd.svg" width="48" height="18" loading="lazy" decoding="async" alt=".com.bd" />
                        <span class="tld-price">{if isset($dynamicDomainPricing['.com.bd'])}{$dynamicDomainPricing['.com.bd']}{elseif $themeSettings.tld_bd_price}{$themeSettings.tld_bd_price}{else}1,900৳ (2 Yrs){/if}</span>
                    </li>
                </ul>

                <div class="view-all-domains-link">
                    <a href="{$WEB_ROOT}/domain.php#domainPricing"><i class="fas fa-list"></i> View All Available TLD Extensions &amp; Pricing &rarr;</a>
                </div>
            </div>
        </div>
        {/if}
    </div>
</section>

<!-- Core Services 4-Column Grid -->
<section class="section-padding" style="background-color: #ffffff;">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle-tag">Comprehensive Cloud Solutions</span>
            <h2 class="section-title">Engineered for Reliability &amp; Velocity</h2>
            <p class="section-desc">From personal blogs to enterprise business portals, we provide scalable hosting tailored to your specific demands.</p>
        </div>

        <div class="services-grid">
            <!-- Service 1 -->
            <div class="service-card">
                <div class="service-icon-wrap">
                    <i class="fas fa-server"></i>
                </div>
                <h3 class="service-title">NVMe Cloud Web Hosting</h3>
                <p class="service-desc">2 CPU Cores, 4 GB RAM, 5 Mailboxes/site, Unlimited CDN &amp; SSL, Daily Backups &amp; LiteSpeed WP Acceleration.</p>
                <div class="service-price-tag">
                    <span class="price-label">Starting From</span>
                    <span class="price-value">{if $activeCurrency.id == 1}$15 USD{else}৳1,599{/if} <small>/yr</small></span>
                </div>
                <a href="{$WEB_ROOT}/web-hosting.php" class="btn-service-action">
                    Browse 5 Plans <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- Service 2 -->
            <div class="service-card">
                <div class="service-icon-wrap" style="background: #ecfdf5; color: #059669;">
                    <i class="fas fa-code"></i>
                </div>
                <h3 class="service-title">Web &amp; Software Solutions</h3>
                <p class="service-desc">E-Commerce Websites, News Portals, WHMCS Solutions, Bulk SMS, Graphics Design &amp; Custom Software.</p>
                <div class="service-price-tag">
                    <span class="price-label">Starting From</span>
                    <span class="price-value">{if $activeCurrency.id == 1}$15 USD{else}৳1,500{/if} <small>/project</small></span>
                </div>
                <a href="{$WEB_ROOT}/services.php" class="btn-service-action">
                    Explore Services <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- Service 3 -->
            <div class="service-card">
                <div class="service-icon-wrap">
                    <i class="fas fa-globe"></i>
                </div>
                <h3 class="service-title">Domain Registration</h3>
                <p class="service-desc">Find and secure your brand name with .COM, .NET, .ORG, .XYZ &amp; .BD domains with instant DNS management.</p>
                <div class="service-price-tag">
                    <span class="price-label">Starting From</span>
                    <span class="price-value">{if isset($dynamicDomainPricing['.com'])}{$dynamicDomainPricing['.com']}{elseif $activeCurrency.id == 1}$12.89 USD{else}৳1,611{/if} <small>/yr</small></span>
                </div>
                <a href="{$WEB_ROOT}/cart.php?a=add&domain=register" class="btn-service-action">
                    Register Domain <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- Service 4 -->
            <div class="service-card">
                <div class="service-icon-wrap">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <h3 class="service-title">Free Website Migration</h3>
                <p class="service-desc">Moving from another host? Our certified experts transfer your cPanel data, files, and emails with zero downtime.</p>
                <div class="service-price-tag">
                    <span class="price-label">Cost</span>
                    <span class="price-value">100% Free <small>Always</small></span>
                </div>
                <a href="{$WEB_ROOT}/submitticket.php" class="btn-service-action">
                    Request Migration <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Hot Pricing Section (Vertical 3-Tier Cards + Horizontal Rack Rows) -->
<section class="section-padding pricing-section" id="pricing-plans">
    <div class="container">
        <div class="section-header text-center" style="margin-bottom: 32px;">
            <span class="section-subtitle-tag" style="background: #ecfdf5; color: #059669; font-weight: 800; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; padding: 6px 18px; border-radius: 50px; border: 1px solid #a7f3d0; display: inline-block; margin-bottom: 12px;">Transparent Pricing</span>
            <h2 class="section-title" style="font-size: clamp(26px, 4vw, 36px); font-weight: 900; color: #0f172a; margin-bottom: 10px;">Popular Hosting Plans</h2>
            <p class="section-desc" style="font-size: 15.5px; color: #64748b; max-width: 640px; margin: 0 auto;">Select any billing cycle directly on the package card. No hidden setup fees, cancel anytime.</p>
        </div>

        {literal}
        <style>
        /* ==========================================================================
           TABBED PRICING CARDS - MATCHING USER SCREENSHOT & BRAND THEME
           ========================================================================== */
        .fwh-pricing-tabs-nav {
            position: relative;
            max-width: 560px;
            margin: 0 auto 36px auto;
            border-bottom: 2px solid #e2e8f0;
            display: flex;
            justify-content: center;
            gap: 28px;
        }
        .fwh-tab-trigger {
            background: transparent;
            border: none;
            padding: 12px 16px 14px 16px;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: #64748b;
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            outline: none;
        }
        .fwh-tab-trigger:hover {
            color: #0f172a;
        }
        .fwh-tab-trigger.active {
            color: #0f172a;
        }
        .fwh-tab-trigger .fwh-tab-indicator {
            display: none;
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 3px;
            background: #16a34a;
        }
        .fwh-tab-trigger.active .fwh-tab-indicator {
            display: block;
        }
        .fwh-tab-trigger.active .fwh-tab-indicator::after {
            content: '';
            position: absolute;
            bottom: -7px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 7px solid transparent;
            border-right: 7px solid transparent;
            border-top: 7px solid #16a34a;
        }
        .fwh-pricing-tab-pane {
            display: none;
        }
        .fwh-pricing-tab-pane.active {
            display: block;
            animation: fwhTabFadeIn 0.3s ease;
        }
        @keyframes fwhTabFadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* 5-Column Cards Grid */
        .fwh-cards-layout {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
            align-items: stretch;
            margin-bottom: 20px;
        }
        @media (max-width: 1200px) {
            .fwh-cards-layout { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 768px) {
            .fwh-cards-layout { grid-template-columns: 1fr; }
        }
        .fwh-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            overflow: hidden;
            position: relative;
        }
        .fwh-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(22, 163, 74, 0.14);
            border-color: #86efac;
        }
        .fwh-card.featured-card {
            border: 2px solid #16a34a;
            box-shadow: 0 14px 36px rgba(22, 163, 74, 0.16);
        }
        .fwh-card-ribbon {
            position: absolute;
            top: 14px;
            right: 14px;
            background: #facc15;
            color: #854d0e;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 4px 10px;
            border-radius: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            z-index: 2;
        }

        /* Card Header - Solid Rich Green matching screenshot */
        .fwh-card-head {
            background: #16a34a;
            color: #ffffff;
            padding: 26px 20px 22px 20px;
            text-align: center;
            border-radius: 15px 15px 0 0;
            position: relative;
        }
        .fwh-card.featured-card .fwh-card-head {
            background: #15803d;
        }
        .fwh-card-title {
            font-size: 18px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #ffffff;
            margin: 0 0 8px 0;
        }
        .fwh-price-display {
            display: flex;
            align-items: baseline;
            justify-content: center;
            gap: 2px;
            margin: 6px 0 4px 0;
        }
        .fwh-symbol {
            font-size: 26px;
            font-weight: 800;
            vertical-align: top;
            line-height: 1;
        }
        .fwh-amount {
            font-size: 46px;
            font-weight: 900;
            line-height: 1;
            letter-spacing: -1px;
        }
        .fwh-period {
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            opacity: 0.95;
            margin-left: 2px;
        }
        .fwh-billed-text {
            font-size: 12.5px;
            color: #dcfce7;
            font-weight: 600;
            margin-top: 4px;
            min-height: 18px;
        }

        /* Billing Cycle Selector on Card */
        .fwh-cycle-wrap {
            margin-top: 10px;
        }
        .fwh-cycle-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background: rgba(255, 255, 255, 0.22) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' fill='%23ffffff' viewBox='0 0 16 16'%3E%3Cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E") no-repeat right 12px center;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 20px;
            padding: 5px 28px 5px 14px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            outline: none;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        }
        .fwh-cycle-select:hover, .fwh-cycle-select:focus {
            background-color: rgba(255, 255, 255, 0.32);
            border-color: #ffffff;
        }
        .fwh-cycle-select option {
            color: #0f172a;
            background: #ffffff;
            font-weight: 600;
        }

        /* Card Body & Features List matching screenshot */
        .fwh-card-body {
            padding: 24px 22px;
            background: #ffffff;
            flex: 1 1 auto;
        }
        .fwh-feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .fwh-feature-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
            color: #334155;
            line-height: 1.4;
        }
        .fwh-feature-list li:last-child {
            border-bottom: none;
        }
        .fwh-check-badge {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #16a34a;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10.5px;
            flex-shrink: 0;
            box-shadow: 0 2px 4px rgba(22, 163, 74, 0.2);
        }
        .fwh-feature-list strong {
            color: #0f172a;
            font-weight: 700;
        }

        /* Card Footer - Solid Green ORDER NOW Button matching screenshot */
        .fwh-card-foot {
            background: #16a34a;
            border-radius: 0 0 15px 15px;
            overflow: hidden;
        }
        .fwh-card.featured-card .fwh-card-foot {
            background: #15803d;
        }
        .fwh-btn-order {
            display: block;
            width: 100%;
            padding: 16px 20px;
            background: #16a34a;
            color: #ffffff !important;
            text-align: center;
            font-size: 15px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            text-decoration: none;
            transition: all 0.2s ease;
            border: none;
        }
        .fwh-card.featured-card .fwh-btn-order {
            background: #15803d;
        }
        .fwh-btn-order:hover {
            background: #14532d !important;
            color: #ffffff !important;
            text-decoration: none !important;
        }

        /* Mobile Responsiveness */
        @media (max-width: 991px) {
            .fwh-pricing-tabs-nav {
                gap: 16px;
                max-width: 100%;
                overflow-x: auto;
                padding-bottom: 2px;
            }
            .fwh-tab-trigger {
                font-size: 13.5px;
                padding: 10px 12px 12px 12px;
                white-space: nowrap;
            }
            .fwh-cards-layout {
                grid-template-columns: 1fr;
                gap: 24px;
                max-width: 440px;
                margin-left: auto;
                margin-right: auto;
            }
            .fwh-amount {
                font-size: 40px;
            }
        }
        </style>
        {/literal}

        <!-- 5-Package Web Hosting Grid -->
        <div class="fwh-pricing-tabs-nav" style="max-width:460px; border-bottom:none; gap:10px; margin-bottom:32px; flex-wrap:wrap;">
            <button type="button" class="fwh-tab-trigger active" onclick="setHomeWhTerm('annually', this)" style="border:1.5px solid #e2e8f0; border-radius:10px; padding:10px 18px;">
                <span>1-YEAR</span>
            </button>
            <button type="button" class="fwh-tab-trigger" onclick="setHomeWhTerm('biennially', this)" style="border:1.5px solid #e2e8f0; border-radius:10px; padding:10px 18px;">
                <span>2-YEAR (SAVE 15%)</span>
            </button>
            <button type="button" class="fwh-tab-trigger" onclick="setHomeWhTerm('triennially', this)" style="border:1.5px solid #e2e8f0; border-radius:10px; padding:10px 18px;">
                <span>3-YEAR (SAVE 25%)</span>
            </button>
        </div>

        <div class="fwh-pricing-tab-pane active" id="pane-web">
            <div class="fwh-cards-layout">
                {assign var="homePlans" value=[
                    ['pid'=>1,'name'=>'Starter','pop'=>false,'storage'=>'5 GB NVMe SSD','sites'=>'1 Website','bdt1'=>'1,599','bdt2'=>'2,718','bdt3'=>'3,597','usd1'=>'15','usd2'=>'25','usd3'=>'33'],
                    ['pid'=>2,'name'=>'Essential','pop'=>false,'storage'=>'10 GB NVMe SSD','sites'=>'2 Websites','bdt1'=>'2,999','bdt2'=>'5,099','bdt3'=>'6,749','usd1'=>'28','usd2'=>'48','usd3'=>'63'],
                    ['pid'=>3,'name'=>'Business Pro','pop'=>true,'storage'=>'20 GB NVMe SSD','sites'=>'5 Websites','bdt1'=>'4,999','bdt2'=>'8,499','bdt3'=>'11,249','usd1'=>'45','usd2'=>'76','usd3'=>'101'],
                    ['pid'=>5,'name'=>'E-Commerce / Agency','pop'=>false,'storage'=>'40 GB NVMe SSD','sites'=>'10 Websites','bdt1'=>'8,499','bdt2'=>'14,449','bdt3'=>'19,124','usd1'=>'75','usd2'=>'128','usd3'=>'169'],
                    ['pid'=>6,'name'=>'Enterprise Cloud','pop'=>false,'storage'=>'75 GB NVMe SSD','sites'=>'20 Websites','bdt1'=>'14,999','bdt2'=>'25,499','bdt3'=>'33,749','usd1'=>'135','usd2'=>'229','usd3'=>'304']
                ]}
                {foreach $homePlans as $hp}
                    <div class="fwh-card {if $hp.pop}featured-card{/if} js-home-wh-card"
                         data-pid="{$hp.pid}"
                         data-p1="{if $activeCurrency.id == 1}{$hp.usd1}{else}{$hp.bdt1}{/if}"
                         data-p2="{if $activeCurrency.id == 1}{$hp.usd2}{else}{$hp.bdt2}{/if}"
                         data-p3="{if $activeCurrency.id == 1}{$hp.usd3}{else}{$hp.bdt3}{/if}">
                        {if $hp.pop}<div class="fwh-card-ribbon">Most Popular</div>{/if}
                        <div class="fwh-card-head">
                            <h3 class="fwh-card-title">{$hp.name}</h3>
                            <div class="fwh-price-display">
                                <span class="fwh-symbol">{if $activeCurrency.id == 1}${else}৳{/if}</span>
                                <span class="fwh-amount js-home-wh-val">{if $activeCurrency.id == 1}{$hp.usd1}{else}{$hp.bdt1}{/if}</span>
                                <span class="fwh-period js-home-wh-per">/ 1 YR</span>
                            </div>
                            <div class="fwh-billed-text js-home-wh-billed">Billed for 1 year</div>
                        </div>
                        <div class="fwh-card-body">
                            <ul class="fwh-feature-list">
                                <li><span class="fwh-check-badge"><i class="fas fa-check"></i></span> <span><strong>{$hp.storage}</strong></span></li>
                                <li><span class="fwh-check-badge"><i class="fas fa-check"></i></span> <span><strong>{$hp.sites}</strong> Allowed</span></li>
                                <li><span class="fwh-check-badge"><i class="fas fa-check"></i></span> <span><strong>5 Mailboxes</strong> / website</span></li>
                                <li><span class="fwh-check-badge"><i class="fas fa-check"></i></span> <span><strong>2 CPU Cores</strong> &amp; <strong>4 GB RAM</strong></span></li>
                                <li><span class="fwh-check-badge"><i class="fas fa-check"></i></span> <span><strong>Unlimited</strong> CDN &amp; SSL</span></li>
                                <li><span class="fwh-check-badge"><i class="fas fa-check"></i></span> <span><strong>Daily</strong> Backups</span></li>
                                <li><span class="fwh-check-badge"><i class="fas fa-check"></i></span> <span><strong>LiteSpeed</strong> WP Acceleration</span></li>
                                <li><span class="fwh-check-badge"><i class="fas fa-check"></i></span> <span><strong>Safe Staging</strong> &amp; 1-Click Clone</span></li>
                                <li><span class="fwh-check-badge"><i class="fas fa-check"></i></span> <span><strong>SSH, WP-CLI</strong> &amp; SFTP</span></li>
                                <li><span class="fwh-check-badge"><i class="fas fa-check"></i></span> <span><strong>DDoS</strong> &amp; Malware Scan</span></li>
                            </ul>
                        </div>
                        <div class="fwh-card-foot">
                            <a href="{$WEB_ROOT}/cart.php?a=add&pid={$hp.pid}&billingcycle=annually" class="fwh-btn-order js-home-wh-btn">
                                ORDER NOW
                            </a>
                        </div>
                    </div>
                {/foreach}
            </div>
            <div class="text-center" style="margin-top:20px;">
                <a href="{$WEB_ROOT}/web-hosting.php" style="font-weight:700; color:#1b5eaf; text-decoration:none;">
                    Compare All Features &amp; Hosting Specs &rarr;
                </a>
            </div>
        </div>

        {literal}
        <script>
        function setHomeWhTerm(term, btnEl) {
            document.querySelectorAll('.fwh-tab-trigger').forEach(function(b) { b.classList.remove('active'); });
            if (btnEl) btnEl.classList.add('active');
            document.querySelectorAll('.js-home-wh-card').forEach(function(card) {
                var pid = card.getAttribute('data-pid');
                var valEl = card.querySelector('.js-home-wh-val');
                var perEl = card.querySelector('.js-home-wh-per');
                var bilEl = card.querySelector('.js-home-wh-billed');
                var btn = card.querySelector('.js-home-wh-btn');
                if (term === 'annually') {
                    valEl.textContent = card.getAttribute('data-p1');
                    perEl.textContent = '/ 1 YR';
                    bilEl.textContent = 'Billed for 1 year';
                } else if (term === 'biennially') {
                    valEl.textContent = card.getAttribute('data-p2');
                    perEl.textContent = '/ 2 YR';
                    bilEl.textContent = 'Billed for 2 years (15% off)';
                } else {
                    valEl.textContent = card.getAttribute('data-p3');
                    perEl.textContent = '/ 3 YR';
                    bilEl.textContent = 'Billed for 3 years (25% off)';
                }
                btn.setAttribute('href', '/cart.php?a=add&pid=' + pid + '&billingcycle=' + term);
            });
        }
        </script>
        {/literal}
    </div>
</section>
<!-- Pricing Plan Infrastructure Partners Marquee Section -->
<section class="partners-infrastructure-section">
    <div class="container">
        <div class="partners-header">
            <h2 class="partners-main-title">Pricing Plan Infrastructure<br /><span class="partners-sub-title">Partners</span></h2>
        </div>
        
        <div class="partners-marquee-container">
            <div class="partners-marquee-track">
                <!-- Set 1 -->
                <div class="partner-logo-box" title="cPanel"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/cpanel.svg" width="135" height="38" loading="lazy" decoding="async" alt="cPanel" /></div>
                <div class="partner-logo-box" title="CloudLinux"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/cloudlinux.svg" width="135" height="38" loading="lazy" decoding="async" alt="CloudLinux" /></div>
                <div class="partner-logo-box" title="LiteSpeed"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/litespeed.svg" width="135" height="38" loading="lazy" decoding="async" alt="LiteSpeed" /></div>
                <div class="partner-logo-box" title="Webuzo"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/webuzo.svg" width="135" height="38" loading="lazy" decoding="async" alt="Webuzo" /></div>
                <div class="partner-logo-box" title="SpamExperts"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/spamexperts.svg" width="135" height="38" loading="lazy" decoding="async" alt="SpamExperts" /></div>
                <div class="partner-logo-box" title="Cloudflare"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/cloudflare.svg" width="135" height="38" loading="lazy" decoding="async" alt="Cloudflare" /></div>
                <div class="partner-logo-box" title="AWS"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/aws.svg" width="135" height="38" loading="lazy" decoding="async" alt="AWS" /></div>
                <div class="partner-logo-box" title="Intel"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/intel.svg" width="135" height="38" loading="lazy" decoding="async" alt="Intel" /></div>
                <div class="partner-logo-box" title="JetBackup"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/jetbackup.svg" width="135" height="38" loading="lazy" decoding="async" alt="JetBackup" /></div>
                <div class="partner-logo-box" title="Imunify360"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/imunify360.svg" width="135" height="38" loading="lazy" decoding="async" alt="Imunify360" /></div>

                <!-- Set 2 (Seamless Infinite Loop) -->
                <div class="partner-logo-box" title="cPanel"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/cpanel.svg" width="135" height="38" loading="lazy" decoding="async" alt="cPanel" /></div>
                <div class="partner-logo-box" title="CloudLinux"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/cloudlinux.svg" width="135" height="38" loading="lazy" decoding="async" alt="CloudLinux" /></div>
                <div class="partner-logo-box" title="LiteSpeed"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/litespeed.svg" width="135" height="38" loading="lazy" decoding="async" alt="LiteSpeed" /></div>
                <div class="partner-logo-box" title="Webuzo"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/webuzo.svg" width="135" height="38" loading="lazy" decoding="async" alt="Webuzo" /></div>
                <div class="partner-logo-box" title="SpamExperts"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/spamexperts.svg" width="135" height="38" loading="lazy" decoding="async" alt="SpamExperts" /></div>
                <div class="partner-logo-box" title="Cloudflare"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/cloudflare.svg" width="135" height="38" loading="lazy" decoding="async" alt="Cloudflare" /></div>
                <div class="partner-logo-box" title="AWS"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/aws.svg" width="135" height="38" loading="lazy" decoding="async" alt="AWS" /></div>
                <div class="partner-logo-box" title="Intel"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/intel.svg" width="135" height="38" loading="lazy" decoding="async" alt="Intel" /></div>
                <div class="partner-logo-box" title="JetBackup"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/jetbackup.svg" width="135" height="38" loading="lazy" decoding="async" alt="JetBackup" /></div>
                <div class="partner-logo-box" title="Imunify360"><img src="{$WEB_ROOT}/templates/{$template}/img/partners/imunify360.svg" width="135" height="38" loading="lazy" decoding="async" alt="Imunify360" /></div>
            </div>
        </div>
    </div>
</section>

<!-- "Why Choose Faridpur Web Host" Features Section -->
<section class="section-padding" style="background: #ffffff;">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle-tag">Premium Infrastructure</span>
            <h2 class="section-title">Why Webmasters Choose Faridpur Web Host</h2>
            <p class="section-desc">We combine industry-leading server hardware with ultra-fast cloud connectivity and compassionate 24/7 support.</p>
        </div>

        <div class="features-grid">
            <div class="feature-box">
                <div class="feature-icon-circle"><i class="fas fa-tachometer-alt"></i></div>
                <h3 class="feature-title">Pure Enterprise NVMe SSD</h3>
                <p class="feature-text">Our servers utilize state-of-the-art PCIe Gen4 NVMe enterprise storage delivering up to 7x faster database queries than conventional SSDs.</p>
            </div>
            <div class="feature-box">
                <div class="feature-icon-circle"><i class="fas fa-network-wired"></i></div>
                <h3 class="feature-title">Ultra-Fast Global Cloud Network</h3>
                <p class="feature-text">Enterprise network uplinks and redundant Tier-1 routing ensure lightning-fast page loading speeds with 99.9% uptime guaranteed.</p>
            </div>
            <div class="feature-box">
                <div class="feature-icon-circle"><i class="fas fa-cloud"></i></div>
                <h3 class="feature-title">LiteSpeed Web Server</h3>
                <p class="feature-text">Powered by LiteSpeed Enterprise and LSCache cache engine, effortlessly handling massive traffic spikes without slowdowns.</p>
            </div>
            <div class="feature-box">
                <div class="feature-icon-circle"><i class="fas fa-history"></i></div>
                <h3 class="feature-title">Automatic Backups (3 Backups/Week)</h3>
                <p class="feature-text">Automated off-site backups (3 backups per week) protect your files, databases, and emails. Restore anytime with a single click right from your cPanel interface.</p>
            </div>
            <div class="feature-box">
                <div class="feature-icon-circle"><i class="fas fa-shield-virus"></i></div>
                <h3 class="feature-title">Imunify360 AI Security</h3>
                <p class="feature-text">Multi-layered security with proactive malware scanning, automated patch management, and advanced DDoS mitigation shields your data 24/7.</p>
            </div>
            <div class="feature-box">
                <div class="feature-icon-circle"><i class="fab fa-whatsapp"></i></div>
                <h3 class="feature-title">24/7 WhatsApp &amp; Ticket Support</h3>
                <p class="feature-text">Get real, knowledgeable assistance via WhatsApp or ticketing without waiting hours. We treat your websites with utmost priority.</p>
            </div>
        </div>
    </div>
</section>

<!-- Strategic Global Data Centers -->
<section class="datacenter-section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle-tag" style="color: var(--accent);">Worldwide Server Nodes</span>
            <h2 class="section-title">Strategic Global Data Center Locations</h2>
            <p class="section-desc">Host your data closer to your audience for optimal latency, security, and compliance.</p>
        </div>

        <div class="locations-grid">
            <div class="location-card">
                <div class="location-flag">
                    <img src="https://flagcdn.com/w40/bd.png" srcset="https://flagcdn.com/w80/bd.png 2x" width="36" height="24" alt="Bangladesh" class="location-flag-img" />
                </div>
                <h4 class="location-name">Dhaka, Bangladesh</h4>
                <span class="location-ping"><i class="fas fa-circle" style="font-size:8px;"></i> Ultra-Low Latency</span>
            </div>
            <div class="location-card">
                <div class="location-flag">
                    <img src="https://flagcdn.com/w40/us.png" srcset="https://flagcdn.com/w80/us.png 2x" width="36" height="24" alt="USA" class="location-flag-img" />
                </div>
                <h4 class="location-name">Dallas / NYC, USA</h4>
                <span class="location-ping"><i class="fas fa-circle" style="font-size:8px;"></i> Tier-4 Facility</span>
            </div>
            <div class="location-card">
                <div class="location-flag">
                    <img src="https://flagcdn.com/w40/de.png" srcset="https://flagcdn.com/w80/de.png 2x" width="36" height="24" alt="Germany" class="location-flag-img" />
                </div>
                <h4 class="location-name">Frankfurt, Germany</h4>
                <span class="location-ping"><i class="fas fa-circle" style="font-size:8px;"></i> European Hub</span>
            </div>
            <div class="location-card">
                <div class="location-flag">
                    <img src="https://flagcdn.com/w40/sg.png" srcset="https://flagcdn.com/w80/sg.png 2x" width="36" height="24" alt="Singapore" class="location-flag-img" />
                </div>
                <h4 class="location-name">Singapore</h4>
                <span class="location-ping"><i class="fas fa-circle" style="font-size:8px;"></i> Asia-Pacific Gateway</span>
            </div>
        </div>
    </div>
</section>

<!-- Customer Testimonials - Interactive Carousel -->
<section class="section-padding ph-testimonials-section" style="background-color: #f8fafc; overflow: hidden;">
    <div class="container">
        <div class="ph-testimonials-header-row">
            <div class="ph-testimonials-header-text">
                <span class="section-subtitle-tag" style="background: #ecfdf5; color: #059669; font-weight: 800; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; padding: 6px 18px; border-radius: 50px; border: 1px solid #a7f3d0; display: inline-block; margin-bottom: 12px;">Customer Stories</span>
                <h2 class="section-title" style="font-size: clamp(26px, 4vw, 36px); font-weight: 900; color: #0f172a; margin-bottom: 8px;">Trusted by Webmasters &amp; Businesses</h2>
                <p class="section-desc" style="font-size: 15.5px; color: #64748b; max-width: 680px; margin: 0;">Real experiences from domain reseller partners, business owners, and webmasters across Faridpur, Rajbari, Magura, Gopalganj, and Shariatpur.</p>
            </div>
            <!-- Carousel Navigation Arrows -->
            <div class="ph-carousel-controls">
                <button type="button" class="ph-carousel-arrow ph-prev" id="phTestimonialPrev" aria-label="Previous Review">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button type="button" class="ph-carousel-arrow ph-next" id="phTestimonialNext" aria-label="Next Review">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>

        {literal}
        <style>
        /* Testimonials Carousel Styling */
        .ph-testimonials-header-row {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 36px;
        }
        .ph-carousel-controls {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }
        .ph-carousel-arrow {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #ffffff;
            border: 2px solid #e2e8f0;
            color: #0f172a;
            font-size: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            outline: none;
        }
        .ph-carousel-arrow:hover {
            background: #16a34a;
            border-color: #16a34a;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(22, 163, 74, 0.25);
        }
        .ph-carousel-arrow:active {
            transform: translateY(0);
        }

        /* Carousel Track */
        .ph-testimonials-carousel-wrapper {
            position: relative;
            width: 100%;
        }
        .ph-testimonials-track {
            display: flex;
            gap: 24px;
            overflow-x: auto;
            scroll-behavior: smooth;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
            padding: 10px 4px 26px 4px;
            scrollbar-width: none; /* Firefox */
        }
        .ph-testimonials-track::-webkit-scrollbar {
            display: none; /* Chrome, Safari */
        }

        /* Card Item */
        .ph-testimonial-card-item {
            flex: 0 0 calc(33.333% - 16px);
            max-width: calc(33.333% - 16px);
            scroll-snap-align: start;
            box-sizing: border-box;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 30px 26px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            position: relative;
        }
        .ph-testimonial-card-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 36px rgba(22, 163, 74, 0.12);
            border-color: #86efac;
        }

        /* Card Top: Stars & Role Pill */
        .ph-rev-top-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }
        .ph-rev-stars {
            color: #f59e0b;
            font-size: 14px;
            letter-spacing: 2px;
            display: inline-flex;
        }
        .ph-rev-category-pill {
            font-size: 11.5px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-transform: capitalize;
            letter-spacing: 0.2px;
        }
        .pill-reseller {
            background: #ede9fe;
            color: #6d28d9;
            border: 1px solid #ddd6fe;
        }
        .pill-hosting {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }
        .pill-ecom {
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }
        .pill-domain {
            background: #e0f2fe;
            color: #0284c7;
            border: 1px solid #bae6fd;
        }

        /* Review Text */
        .ph-rev-text {
            font-size: 15px;
            color: #334155;
            line-height: 1.65;
            margin-bottom: 24px;
            flex: 1 1 auto;
            position: relative;
        }
        .ph-rev-text::before {
            content: "\201C";
            font-family: Georgia, serif;
            font-size: 38px;
            line-height: 0;
            vertical-align: -14px;
            color: #cbd5e1;
            margin-right: 4px;
        }

        /* Author Meta */
        .ph-rev-author-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
            border-top: 1px solid #f1f5f9;
            padding-top: 16px;
        }
        .ph-rev-avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 15px;
            color: #ffffff;
            flex-shrink: 0;
            box-shadow: 0 4px 8px rgba(0,0,0,0.08);
        }
        .ph-rev-meta {
            overflow: hidden;
        }
        .ph-rev-name-line {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 3px;
        }
        .ph-rev-name {
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }
        .ph-verified-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #ecfdf5;
            color: #059669;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 12px;
            border: 1px solid #a7f3d0;
            line-height: 1.2;
        }
        .ph-verified-badge i {
            font-size: 11px;
            color: #10b981;
        }
        .ph-rev-org {
            font-size: 12.5px;
            color: #64748b;
            line-height: 1.35;
        }
        .ph-rev-org strong {
            color: #059669;
            font-weight: 700;
        }

        /* Pagination Dots */
        .ph-carousel-dots {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
        }
        .ph-carousel-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #cbd5e1;
            border: none;
            cursor: pointer;
            transition: all 0.25s ease;
            padding: 0;
        }
        .ph-carousel-dot.active {
            background: #16a34a;
            width: 26px;
            border-radius: 10px;
        }

        /* Responsive Breakpoints */
        @media (max-width: 991px) {
            .ph-testimonial-card-item {
                flex: 0 0 calc(50% - 12px);
                max-width: calc(50% - 12px);
            }
        }
        @media (max-width: 767px) {
            .ph-testimonials-header-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
                margin-bottom: 24px;
            }
            .ph-carousel-controls {
                align-self: flex-end;
            }
            .ph-testimonial-card-item {
                flex: 0 0 calc(100% - 8px);
                max-width: calc(100% - 8px);
                padding: 24px 20px;
            }
            .ph-carousel-arrow {
                width: 42px;
                height: 42px;
                font-size: 14px;
            }
        }
        </style>
        {/literal}

        <div class="ph-testimonials-carousel-wrapper">
            <div class="ph-testimonials-track" id="phTestimonialsTrack">
                <!-- Review 1: Abir Didar (Faridpur) -->
                <div class="ph-testimonial-card-item">
                    <div class="ph-rev-top-row">
                        <div class="ph-rev-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <span class="ph-rev-category-pill pill-hosting">
                            <i class="fas fa-server"></i> Web Hosting User
                        </span>
                    </div>
                    <div class="ph-rev-text">
                        We host our university department portals and academic resources on Faridpur Web Host. Their NVMe server speeds and 99.9% uptime have been remarkable, handling student semester registration traffic spikes without any lag or downtime.
                    </div>
                    <div class="ph-rev-author-wrap">
                        <div class="ph-rev-avatar" style="background: linear-gradient(135deg, #10b981, #059669);">AD</div>
                        <div class="ph-rev-meta">
                            <div class="ph-rev-name-line">
                                <span class="ph-rev-name">Abir Didar</span>
                                <span class="ph-verified-badge" title="Verified Customer"><i class="fas fa-check-circle"></i> Verified</span>
                            </div>
                            <div class="ph-rev-org">Times University Bangladesh, <strong>Faridpur</strong></div>
                        </div>
                    </div>
                </div>

                <!-- Review 2: Ripon Ahmed Bappy (Faridpur) -->
                <div class="ph-testimonial-card-item">
                    <div class="ph-rev-top-row">
                        <div class="ph-rev-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <span class="ph-rev-category-pill pill-domain">
                            <i class="fas fa-globe"></i> Domain &amp; Hosting User
                        </span>
                    </div>
                    <div class="ph-rev-text">
                        As a premier real estate firm in Faridpur, corporate reliability is critical. Faridpur Web Host managed our corporate domain setup, NVMe hosting, and official business emails with extreme speed. WhatsApp support replies within 2 minutes!
                    </div>
                    <div class="ph-rev-author-wrap">
                        <div class="ph-rev-avatar" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">RB</div>
                        <div class="ph-rev-meta">
                            <div class="ph-rev-name-line">
                                <span class="ph-rev-name">Ripon Ahmed Bappy</span>
                                <span class="ph-verified-badge" title="Verified Customer"><i class="fas fa-check-circle"></i> Verified</span>
                            </div>
                            <div class="ph-rev-org">RBX Landmark, <strong>Faridpur</strong></div>
                        </div>
                    </div>
                </div>

                <!-- Review 3: Pritom Das (Faridpur) -->
                <div class="ph-testimonial-card-item">
                    <div class="ph-rev-top-row">
                        <div class="ph-rev-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <span class="ph-rev-category-pill pill-hosting">
                            <i class="fas fa-server"></i> Web Hosting User
                        </span>
                    </div>
                    <div class="ph-rev-text">
                        Our student portal and online test practice platform run seamlessly on their LiteSpeed cPanel server. Super-fast page loads, automatic SSL, and dedicated local support right here in Faridpur make them our trusted choice.
                    </div>
                    <div class="ph-rev-author-wrap">
                        <div class="ph-rev-avatar" style="background: linear-gradient(135deg, #8b5cf6, #6d28d9);">PD</div>
                        <div class="ph-rev-meta">
                            <div class="ph-rev-name-line">
                                <span class="ph-rev-name">Pritom Das</span>
                                <span class="ph-verified-badge" title="Verified Customer"><i class="fas fa-check-circle"></i> Verified</span>
                            </div>
                            <div class="ph-rev-org">Pritom's IELTS &amp; Spoken Center, <strong>Faridpur</strong></div>
                        </div>
                    </div>
                </div>

                <!-- Review 4: Prijush Das (Rajbari) -->
                <div class="ph-testimonial-card-item">
                    <div class="ph-rev-top-row">
                        <div class="ph-rev-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <span class="ph-rev-category-pill pill-domain">
                            <i class="fas fa-globe"></i> Domain User
                        </span>
                    </div>
                    <div class="ph-rev-text">
                        Secured our official educational domain and business emails with Faridpur Web Host. Instant DNS setup, 100% email deliverability to Google Workspace and Gmail, and fully transparent renewal pricing. Highly recommended in Rajbari!
                    </div>
                    <div class="ph-rev-author-wrap">
                        <div class="ph-rev-avatar" style="background: linear-gradient(135deg, #0284c7, #0369a1);">PD</div>
                        <div class="ph-rev-meta">
                            <div class="ph-rev-name-line">
                                <span class="ph-rev-name">Prijush Das</span>
                                <span class="ph-verified-badge" title="Verified Customer"><i class="fas fa-check-circle"></i> Verified</span>
                            </div>
                            <div class="ph-rev-org">English Clinic, <strong>Rajbari</strong></div>
                        </div>
                    </div>
                </div>

                <!-- Review 5: Kazi Tanvir (Magura) -->
                <div class="ph-testimonial-card-item">
                    <div class="ph-rev-top-row">
                        <div class="ph-rev-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <span class="ph-rev-category-pill pill-reseller">
                            <i class="fas fa-handshake"></i> Domain Reseller Partner
                        </span>
                    </div>
                    <div class="ph-rev-text">
                        Operating as a Domain Reseller Partner with Faridpur Web Host has expanded our agency immensely. Their wholesale TLD pricing, automated WHMCS API modules, and instant bKash balance top-ups empower us to serve hundreds of clients across Magura.
                    </div>
                    <div class="ph-rev-author-wrap">
                        <div class="ph-rev-avatar" style="background: linear-gradient(135deg, #ec4899, #be185d);">KT</div>
                        <div class="ph-rev-meta">
                            <div class="ph-rev-name-line">
                                <span class="ph-rev-name">Kazi Tanvir</span>
                                <span class="ph-verified-badge" title="Verified Customer"><i class="fas fa-check-circle"></i> Verified</span>
                            </div>
                            <div class="ph-rev-org">Magura Tech Solutions, <strong>Magura</strong></div>
                        </div>
                    </div>
                </div>

                <!-- Review 6: Mahabub Alam (Gopalganj) -->
                <div class="ph-testimonial-card-item">
                    <div class="ph-rev-top-row">
                        <div class="ph-rev-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <span class="ph-rev-category-pill pill-ecom">
                            <i class="fas fa-shopping-cart"></i> eCommerce Owner
                        </span>
                    </div>
                    <div class="ph-rev-text">
                        Migrated our WooCommerce fashion store from another provider. With their LiteSpeed LSCache, Redis acceleration, and local bKash/Nagad checkout readiness, our page load dropped under 1 second and sales visibly doubled in Gopalganj!
                    </div>
                    <div class="ph-rev-author-wrap">
                        <div class="ph-rev-avatar" style="background: linear-gradient(135deg, #f59e0b, #d97706);">MA</div>
                        <div class="ph-rev-meta">
                            <div class="ph-rev-name-line">
                                <span class="ph-rev-name">Mahabub Alam</span>
                                <span class="ph-verified-badge" title="Verified Customer"><i class="fas fa-check-circle"></i> Verified</span>
                            </div>
                            <div class="ph-rev-org">Modern E-Shop, <strong>Gopalganj</strong></div>
                        </div>
                    </div>
                </div>

                <!-- Review 7: Shamim Reza (Shariatpur) -->
                <div class="ph-testimonial-card-item">
                    <div class="ph-rev-top-row">
                        <div class="ph-rev-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <span class="ph-rev-category-pill pill-reseller">
                            <i class="fas fa-handshake"></i> Domain Reseller Partner
                        </span>
                    </div>
                    <div class="ph-rev-text">
                        We manage over 40 client websites and domains across Shariatpur. The cPanel performance, free migration assistance, and 24/7 engineer availability on WhatsApp have made Faridpur Web Host our go-to technology partner.
                    </div>
                    <div class="ph-rev-author-wrap">
                        <div class="ph-rev-avatar" style="background: linear-gradient(135deg, #14b8a6, #0f766e);">SR</div>
                        <div class="ph-rev-meta">
                            <div class="ph-rev-name-line">
                                <span class="ph-rev-name">Shamim Reza</span>
                                <span class="ph-verified-badge" title="Verified Customer"><i class="fas fa-check-circle"></i> Verified</span>
                            </div>
                            <div class="ph-rev-org">Shariatpur Digital Hub, <strong>Shariatpur</strong></div>
                        </div>
                    </div>
                </div>

                <!-- Review 8: Rafiqul Hasan (Dhaka) -->
                <div class="ph-testimonial-card-item">
                    <div class="ph-rev-top-row">
                        <div class="ph-rev-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <span class="ph-rev-category-pill pill-ecom">
                            <i class="fas fa-shopping-cart"></i> eCommerce Owner
                        </span>
                    </div>
                    <div class="ph-rev-text">
                        Moving our multi-vendor e-commerce store to Faridpur Web Host was the best decision. Our site load time decreased from 3.8s to 0.7s thanks to their pure NVMe and LiteSpeed setup. Server uptime has been rock solid 100%!
                    </div>
                    <div class="ph-rev-author-wrap">
                        <div class="ph-rev-avatar" style="background: linear-gradient(135deg, #f97316, #c2410c);">RH</div>
                        <div class="ph-rev-meta">
                            <div class="ph-rev-name-line">
                                <span class="ph-rev-name">Rafiqul Hasan</span>
                                <span class="ph-verified-badge" title="Verified Customer"><i class="fas fa-check-circle"></i> Verified</span>
                            </div>
                            <div class="ph-rev-org">Dhaka Gadgets, <strong>Dhaka</strong></div>
                        </div>
                    </div>
                </div>

                <!-- Review 9: Tanvir Ahmed (Faridpur) -->
                <div class="ph-testimonial-card-item">
                    <div class="ph-rev-top-row">
                        <div class="ph-rev-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <span class="ph-rev-category-pill pill-hosting">
                            <i class="fas fa-server"></i> Web Hosting User
                        </span>
                    </div>
                    <div class="ph-rev-text">
                        Their WhatsApp engineering support is extraordinary! Whenever we have a complex DNS record, SSL installation, or PHP module requirement, their team solves it in minutes. Truly 5-star hosting in Bangladesh.
                    </div>
                    <div class="ph-rev-author-wrap">
                        <div class="ph-rev-avatar" style="background: linear-gradient(135deg, #6366f1, #4338ca);">TA</div>
                        <div class="ph-rev-meta">
                            <div class="ph-rev-name-line">
                                <span class="ph-rev-name">Tanvir Ahmed</span>
                                <span class="ph-verified-badge" title="Verified Customer"><i class="fas fa-check-circle"></i> Verified</span>
                            </div>
                            <div class="ph-rev-org">Creative Media, <strong>Faridpur</strong></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dots Indicator -->
            <div class="ph-carousel-dots" id="phTestimonialDots"></div>
        </div>

        {literal}
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            var track = document.getElementById('phTestimonialsTrack');
            var prevBtn = document.getElementById('phTestimonialPrev');
            var nextBtn = document.getElementById('phTestimonialNext');
            var dotsContainer = document.getElementById('phTestimonialDots');
            
            if (!track || !prevBtn || !nextBtn) return;
            
            var cards = track.querySelectorAll('.ph-testimonial-card-item');
            var totalCards = cards.length;
            
            // Build dots
            dotsContainer.innerHTML = '';
            cards.forEach(function(_, idx) {
                var dot = document.createElement('button');
                dot.className = 'ph-carousel-dot' + (idx === 0 ? ' active' : '');
                dot.setAttribute('aria-label', 'Go to review ' + (idx + 1));
                dot.addEventListener('click', function() {
                    scrollToCard(idx);
                });
                dotsContainer.appendChild(dot);
            });
            
            function getCardWidth() {
                if (cards.length === 0) return 320;
                var card = cards[0];
                var style = window.getComputedStyle(track);
                var gap = parseFloat(style.gap) || 24;
                return card.offsetWidth + gap;
            }
            
            function scrollToCard(index) {
                var cardWidth = getCardWidth();
                track.scrollTo({
                    left: index * cardWidth,
                    behavior: 'smooth'
                });
                updateDots(index);
            }
            
            function updateDots(activeIdx) {
                var dots = dotsContainer.querySelectorAll('.ph-carousel-dot');
                dots.forEach(function(dot, idx) {
                    if (idx === activeIdx) {
                        dot.classList.add('active');
                    } else {
                        dot.classList.remove('active');
                    }
                });
            }
            
            // Next button
            nextBtn.addEventListener('click', function() {
                var cardWidth = getCardWidth();
                var maxScroll = track.scrollWidth - track.clientWidth;
                if (track.scrollLeft >= maxScroll - 10) {
                    track.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    track.scrollBy({ left: cardWidth, behavior: 'smooth' });
                }
            });
            
            // Prev button
            prevBtn.addEventListener('click', function() {
                var cardWidth = getCardWidth();
                if (track.scrollLeft <= 10) {
                    var maxScroll = track.scrollWidth - track.clientWidth;
                    track.scrollTo({ left: maxScroll, behavior: 'smooth' });
                } else {
                    track.scrollBy({ left: -cardWidth, behavior: 'smooth' });
                }
            });
            
            // Listen to scroll to update active dot
            var scrollTimeout;
            track.addEventListener('scroll', function() {
                clearTimeout(scrollTimeout);
                scrollTimeout = setTimeout(function() {
                    var cardWidth = getCardWidth();
                    var activeIdx = Math.round(track.scrollLeft / cardWidth);
                    if (activeIdx < 0) activeIdx = 0;
                    if (activeIdx >= totalCards) activeIdx = totalCards - 1;
                    updateDots(activeIdx);
                }, 60);
            }, { passive: true });
            
            // Auto slide every 5 seconds (pause on hover)
            var autoInterval = setInterval(function() {
                nextBtn.click();
            }, 5000);
            
            track.addEventListener('mouseenter', function() {
                clearInterval(autoInterval);
            });
            track.addEventListener('touchstart', function() {
                clearInterval(autoInterval);
            }, { passive: true });
        });
        </script>
        {/literal}
    </div>
</section>


<!-- Frequently Asked Questions (Accordion) -->
<section class="section-padding" style="background-color: #ffffff;">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle-tag">Got Questions?</span>
            <h2 class="section-title">Frequently Asked Questions</h2>
            <p class="section-desc">Quick answers to common questions regarding our cPanel hosting, domain registration, and setup.</p>
        </div>

        <div class="faq-wrap">
            <div class="faq-item active">
                <div class="faq-question">
                    <span>Do all hosting plans come with genuine cPanel?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    Yes, absolutely! Every hosting package includes the latest official cPanel control panel with Softaculous 1-click installer (WordPress, Laravel, Joomla, phpBB), phpMyAdmin, JetBackup, SSL manager, and unlimited corporate email accounts.
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">
                    <span>What web server and caching technology do you use?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    We power all hosting accounts with LiteSpeed Enterprise Web Server and LSCache cache acceleration alongside pure PCIe Gen4 NVMe enterprise SSDs. This delivers up to 10x faster page loading speeds than standard Apache or Nginx servers, effortlessly handling heavy traffic.
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">
                    <span>Which Bangladeshi local payment methods do you accept?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    We accept all major Bangladeshi local payment gateways including bKash, Nagad, Rocket, Upay, and direct local Bank Transfers. Payments are processed instantly and your cPanel hosting account or domain will be activated right away.
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">
                    <span>Do you offer free website migration from another hosting provider?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    Yes! Our expert technicians will migrate your complete cPanel website, files, databases, and emails from your existing provider 100% free of charge with zero downtime. Simply send us a message or open a ticket after placing your order.
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">
                    <span>How can I register a domain (.com, .net, .com.bd)?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    You can search and instantly register top-level domains like .COM, .NET, .ORG, and .XYZ directly from our website with instant DNS management. For .COM.BD and .BD national domains, we assist you throughout the official BTCL registration process.
                </div>
            </div>
        </div>
    </div>
</section>
