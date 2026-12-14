{* FARIDPUR FASTYCLOUD - .BD DOMAIN REGISTRATION PAGE *}

{literal}
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap');

.bd-page {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    color: #1e293b;
    margin: -30px -15px 0 -15px;
}

/* -- HERO -- */
.bd-hero {
    position: relative;
    min-height: 460px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 75px 20px 85px;
    overflow: hidden;
    background: linear-gradient(135deg, #064e3b 0%, #065f46 50%, #047857 100%);
}

.bd-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 80% 60% at 20% 10%, rgba(163,230,53,.2), transparent),
                radial-gradient(ellipse 60% 50% at 80% 80%, rgba(34,197,94,.18), transparent);
    pointer-events: none;
}

.bd-hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
    background-size: 36px 36px;
    pointer-events: none;
}

.bd-hero-content {
    position: relative;
    z-index: 2;
    max-width: 820px;
    width: 100%;
}

.bd-flag-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.22);
    color: #fff;
    padding: 7px 20px;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 20px;
    backdrop-filter: blur(8px);
}

.bd-hero-content h1 {
    font-size: clamp(26px, 4.2vw, 50px);
    font-weight: 900;
    color: #fff;
    margin-bottom: 16px;
    line-height: 1.2;
    letter-spacing: -0.5px;
}

.bd-hero-content h1 em {
    font-style: normal;
    color: #a3e635;
}

.bd-hero-content h1 .bd-red {
    color: #f87171;
}

.bd-hero-sub {
    font-size: 16px;
    color: rgba(255,255,255,0.85);
    margin-bottom: 34px;
    line-height: 1.6;
}

.bd-hero-sub strong {
    color: #fde047;
}

/* -- SEARCH BAR -- */
.bd-search-wrap {
    width: 100%;
    max-width: 740px;
    margin: 0 auto 28px;
    position: relative;
    z-index: 10;
}

.bd-search-form,
#bdSearchForm {
    display: flex !important;
    align-items: center !important;
    background: #ffffff !important;
    border-radius: 60px !important;
    overflow: hidden !important;
    box-shadow: 0 20px 50px rgba(0,0,0,0.35) !important;
    border: 3px solid rgba(163,230,53,0.45) !important;
    height: 64px !important;
    box-sizing: border-box !important;
    padding: 0 !important;
    margin: 0 !important;
}

.bd-search-icon {
    padding: 0 0 0 24px !important;
    color: #94a3b8 !important;
    font-size: 18px !important;
    flex: 0 0 auto !important;
    display: flex !important;
    align-items: center !important;
}

.bd-search-input,
#bdSearchInput {
    flex: 1 1 auto !important;
    width: auto !important;
    min-width: 180px !important;
    height: 64px !important;
    padding: 0 16px !important;
    font-size: 16px !important;
    font-weight: 500 !important;
    border: none !important;
    outline: none !important;
    font-family: 'Inter', sans-serif !important;
    color: #0f172a !important;
    background: #ffffff !important;
    box-shadow: none !important;
    cursor: text !important;
}

.bd-search-input::placeholder {
    color: #94a3b8 !important;
}

.bd-ext-select,
#bdExtSelect {
    display: block !important;
    flex: 0 0 140px !important;
    width: 140px !important;
    min-width: 140px !important;
    max-width: 140px !important;
    height: 64px !important;
    line-height: 62px !important;
    padding: 0 32px 0 14px !important;
    font-size: 15px !important;
    font-weight: 700 !important;
    color: #065f46 !important;
    border: none !important;
    border-left: 2px solid #e2e8f0 !important;
    border-radius: 0 !important;
    outline: none !important;
    cursor: pointer !important;
    background-color: #f0fdf4 !important;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23065f46' stroke-linecap='round' stroke-linejoin='round' stroke-width='2.5' d='M3 6l5 5 5-5'/%3e%3c/svg%3e") !important;
    background-repeat: no-repeat !important;
    background-position: right 12px center !important;
    background-size: 12px 8px !important;
    font-family: 'Inter', sans-serif !important;
    -webkit-appearance: none !important;
    -moz-appearance: none !important;
    appearance: none !important;
    box-sizing: border-box !important;
    box-shadow: none !important;
}

.bd-search-btn,
#bdSearchBtn {
    flex: 0 0 auto !important;
    height: 64px !important;
    background: linear-gradient(135deg, #047857, #10b981) !important;
    color: #ffffff !important;
    border: none !important;
    padding: 0 32px !important;
    font-size: 16px !important;
    font-weight: 700 !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    font-family: 'Inter', sans-serif !important;
    border-radius: 0 50px 50px 0 !important;
    white-space: nowrap !important;
    transition: all 0.2s !important;
    box-sizing: border-box !important;
}

.bd-search-btn:hover,
#bdSearchBtn:hover {
    background: linear-gradient(135deg, #065f46, #059669) !important;
    color: #ffffff !important;
}

.bd-hero-badges {
    display: flex;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 30px;
}

.bd-hero-badge {
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.18);
    color: #fff;
    padding: 8px 18px;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    backdrop-filter: blur(4px);
}

.bd-hero-badge i {
    color: #a3e635;
}

/* -- TLD PRICING CARDS -- */
.bd-tld-section {
    padding: 70px 20px 80px;
    background: #f8fafc;
}

.bd-container {
    max-width: 1140px;
    margin: 0 auto;
}

.bd-section-header {
    text-align: center;
    margin-bottom: 48px;
}

.bd-section-header h2 {
    font-size: 32px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 10px;
}

.bd-section-header p {
    font-size: 15px;
    color: #64748b;
}

.bd-green-bar {
    width: 60px;
    height: 4px;
    background: linear-gradient(90deg, #059669, #10b981);
    border-radius: 2px;
    margin: 14px auto 0;
}

.bd-tld-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 22px;
}

.bd-tld-card {
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    border: 2px solid #e2e8f0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 15px rgba(0,0,0,0.04);
    display: flex;
    flex-direction: column;
}

.bd-tld-card:hover {
    border-color: #10b981;
    transform: translateY(-6px);
    box-shadow: 0 16px 36px rgba(5,150,105,0.12);
}

.bd-tld-header {
    background: linear-gradient(135deg, #064e3b, #047857);
    padding: 24px 20px;
    text-align: center;
    position: relative;
}

.bd-tld-card.edu .bd-tld-header  { background: linear-gradient(135deg, #1e3a8a, #2563eb); }
.bd-tld-card.org .bd-tld-header  { background: linear-gradient(135deg, #581c87, #9333ea); }
.bd-tld-card.net .bd-tld-header  { background: linear-gradient(135deg, #7c2d12, #ea580c); }
.bd-tld-card.info .bd-tld-header { background: linear-gradient(135deg, #134e4a, #0d9488); }

.bd-tld-name {
    font-size: 28px;
    font-weight: 900;
    color: #fff;
    letter-spacing: 0.5px;
}

.bd-tld-type {
    font-size: 11px;
    color: rgba(255,255,255,0.75);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-top: 4px;
}

.bd-tld-body {
    padding: 22px 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.bd-price-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

.bd-price-label {
    font-size: 12px;
    color: #94a3b8;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.bd-price-val {
    font-size: 18px;
    font-weight: 800;
    color: #047857;
}

.bd-price-val.renew {
    font-size: 15px;
    color: #64748b;
    font-weight: 700;
}

.bd-tld-divider {
    border: none;
    border-top: 1px solid #f1f5f9;
    margin: 14px 0;
}

.bd-tld-desc {
    font-size: 12.5px;
    color: #64748b;
    line-height: 1.5;
    margin-bottom: 18px;
    flex: 1;
}

.bd-tld-btn {
    display: block;
    text-align: center;
    background: linear-gradient(135deg, #047857, #10b981);
    color: #fff !important;
    padding: 12px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 14px;
    text-decoration: none;
    transition: all 0.2s;
}

.bd-tld-btn:hover {
    background: linear-gradient(135deg, #065f46, #059669);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(5,150,105,0.25);
}

/* -- REQUIREMENTS & DOCUMENTS -- */
.bd-req-section {
    padding: 70px 20px;
    background: #ffffff;
}

.bd-req-top {
    max-width: 720px;
    margin: 0 auto 40px;
    text-align: center;
}

.bd-req-top h2 {
    font-size: 30px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 10px;
}

.bd-req-top p {
    font-size: 15px;
    color: #64748b;
    line-height: 1.65;
}

.bd-req-note {
    background: #fef3c7;
    border: 1px solid #fde68a;
    border-radius: 12px;
    padding: 14px 20px;
    display: inline-flex;
    gap: 12px;
    align-items: flex-start;
    text-align: left;
    margin-top: 16px;
}

.bd-req-note i {
    color: #d97706;
    font-size: 18px;
    margin-top: 2px;
    flex-shrink: 0;
}

.bd-req-note p {
    font-size: 13px;
    color: #92400e;
    font-weight: 600;
    margin: 0;
    line-height: 1.5;
}

.bd-doc-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 20px;
    margin-top: 30px;
}

.bd-doccard {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    border: 1px solid #e2e8f0;
    transition: transform 0.2s, box-shadow 0.2s;
}

.bd-doccard:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 28px rgba(0,0,0,0.09);
}

.bd-doccard-head {
    background: linear-gradient(135deg, #064e3b, #047857);
    padding: 20px 24px;
}

.bd-doccard-tld {
    font-size: 20px;
    font-weight: 900;
    color: #fff;
    margin-bottom: 4px;
}

.bd-doccard-type {
    font-size: 12px;
    color: rgba(255,255,255,0.8);
    font-weight: 500;
}

.bd-doccard-body {
    padding: 20px 24px;
}

.bd-doccard-body ul {
    list-style: none;
    margin: 0;
    padding: 0;
}

.bd-doccard-body li {
    font-size: 13.5px;
    color: #334155;
    line-height: 1.55;
    padding: 9px 0;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-family: 'Noto Sans Bengali', 'Inter', sans-serif;
}

.bd-doccard-body li:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.bd-doccard-body li .bd-check-icon {
    color: #10b981;
    font-size: 14px;
    flex-shrink: 0;
    margin-top: 3px;
}

/* -- REGISTRATION PROCESS -- */
.bd-process-section {
    padding: 70px 20px;
    background: #f8fafc;
}

.bd-steps {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 24px;
    margin-top: 40px;
}

.bd-step {
    background: #fff;
    border-radius: 16px;
    padding: 30px 20px;
    text-align: center;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 12px rgba(0,0,0,0.04);
}

.bd-step-num {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #047857, #10b981);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    font-weight: 900;
    color: #fff;
    margin: 0 auto 18px;
    box-shadow: 0 6px 16px rgba(5,150,105,0.25);
}

.bd-step h4 {
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 8px;
}

.bd-step p {
    font-size: 13px;
    color: #64748b;
    line-height: 1.55;
    margin-bottom: 0;
}

/* -- FAQ -- */
.bd-faq-section {
    padding: 70px 20px;
    background: #fff;
}

.bd-faq-inner {
    max-width: 800px;
    margin: 0 auto;
}

.bd-faq-item {
    background: #f8fafc;
    border-radius: 14px;
    margin-bottom: 12px;
    border: 1.5px solid #e2e8f0;
    overflow: hidden;
    transition: all 0.2s;
}

.bd-faq-question {
    padding: 18px 22px;
    font-weight: 700;
    color: #0f172a;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 15px;
    user-select: none;
}

.bd-faq-question:hover {
    color: #047857;
}

.bd-faq-item.active .bd-faq-question {
    color: #047857;
}

.bd-faq-question i {
    transition: transform 0.3s;
    color: #94a3b8;
}

.bd-faq-item.active .bd-faq-question i {
    transform: rotate(180deg);
    color: #047857;
}

.bd-faq-answer {
    padding: 0 22px;
    color: #475569;
    font-size: 14px;
    line-height: 1.65;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease, padding 0.2s;
}

.bd-faq-item.active .bd-faq-answer {
    max-height: 250px;
    padding: 0 22px 20px;
}

/* -- CTA BOX -- */
.bd-cta-box {
    background: linear-gradient(135deg, #064e3b 0%, #047857 100%);
    border-radius: 20px;
    padding: 50px 30px;
    text-align: center;
    color: #fff;
    margin-top: 60px;
    position: relative;
    overflow: hidden;
}

.bd-cta-box h3 {
    font-size: 28px;
    font-weight: 800;
    margin-bottom: 12px;
}

.bd-cta-box p {
    font-size: 15px;
    color: rgba(255,255,255,0.85);
    max-width: 600px;
    margin: 0 auto 28px;
}

.bd-cta-btns {
    display: flex;
    justify-content: center;
    gap: 14px;
    flex-wrap: wrap;
}

.bd-btn-cta-primary {
    background: #fff;
    color: #064e3b !important;
    font-weight: 700;
    padding: 14px 30px;
    border-radius: 50px;
    text-decoration: none;
    font-size: 15px;
    transition: all 0.2s;
}

.bd-btn-cta-primary:hover {
    background: #a3e635;
    color: #064e3b !important;
    transform: translateY(-2px);
}

.bd-btn-cta-wa {
    background: #25d366;
    color: #fff !important;
    font-weight: 700;
    padding: 14px 30px;
    border-radius: 50px;
    text-decoration: none;
    font-size: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
}

.bd-btn-cta-wa:hover {
    background: #128c7e;
    color: #fff !important;
    transform: translateY(-2px);
}

/* -- RESPONSIVE -- */
@media (max-width: 768px) {
    .bd-page { margin: -15px -15px 0 -15px; }
    .bd-hero { padding: 45px 16px 55px; min-height: unset; }
    .bd-search-wrap { max-width: 100%; }
    .bd-search-form,
    #bdSearchForm { 
        height: auto !important;
        border-radius: 18px !important; 
        flex-wrap: wrap !important; 
        padding: 6px !important;
        gap: 6px !important;
        background: #ffffff !important;
    }
    .bd-search-icon { display: none !important; }
    .bd-search-input,
    #bdSearchInput { 
        width: 100% !important; 
        flex: 1 1 100% !important; 
        height: 50px !important; 
        border-radius: 12px !important;
        border: 1px solid #e2e8f0 !important;
        padding: 0 16px !important;
    }
    .bd-ext-select,
    #bdExtSelect { 
        width: calc(48% - 3px) !important; 
        flex: 0 0 calc(48% - 3px) !important; 
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important; 
        height: 50px !important; 
        line-height: 50px !important;
    }
    .bd-search-btn,
    #bdSearchBtn { 
        width: calc(52% - 3px) !important; 
        flex: 0 0 calc(52% - 3px) !important; 
        border-radius: 12px !important; 
        height: 50px !important; 
        padding: 0 12px !important;
        justify-content: center !important; 
    }
    .bd-tld-grid { grid-template-columns: 1fr; }
    .bd-doc-grid { grid-template-columns: 1fr; }
    .bd-steps { grid-template-columns: 1fr; }
}
</style>
{/literal}

<div class="bd-page">

    <!-- HERO SECTION -->
    <section class="bd-hero">
        <div class="bd-hero-content">
            <div class="bd-flag-badge">
                ðŸ‡§ðŸ‡© Official Bangladeshi Domain Registration
            </div>
            <h1>Register Your <em>.BD</em> Domain<br>Show the World You're <span class="bd-red">Bangladeshi</span></h1>
            <p class="bd-hero-sub">
                Secure your local digital identity with <strong>.com.bd, .net.bd, .org.bd</strong> and more.<br>
                Fast submission, official BTCL/BTRC registry compliance and instant assistance from Faridpur Web Host.
            </p>

            <!-- DOMAIN SEARCH BAR -->
            <div class="bd-search-wrap">
                <form class="bd-search-form" id="bdSearchForm" onsubmit="handleBdSearch(event)">
                    <i class="fas fa-search bd-search-icon"></i>
                    <input type="text" id="bdSearchInput" class="bd-search-input" placeholder="Enter your desired domain name (e.g. yourcompany)..." required />
                    <select id="bdExtSelect" class="bd-ext-select">
                        <option value=".com.bd">.com.bd</option>
                        <option value=".bd">.bd</option>
                        <option value=".net.bd">.net.bd</option>
                        <option value=".org.bd">.org.bd</option>
                        <option value=".edu.bd">.edu.bd</option>
                        <option value=".info.bd">.info.bd</option>
                    </select>
                    <button type="submit" class="bd-search-btn" id="bdSearchBtn">
                        <i class="fas fa-search"></i> Search
                    </button>
                </form>

                <!-- LIVE SEARCH RESULT CONTAINER -->
                <div id="bdSearchResults" style="display:none; margin-top:20px; max-width:650px; margin-left:auto; margin-right:auto;"></div>
            </div>

            <!-- TRUST BADGES -->
            <div class="bd-hero-badges">
                <div class="bd-hero-badge"><i class="fas fa-check-circle"></i> BTRC / BTCL Compliant</div>
                <div class="bd-hero-badge"><i class="fas fa-bolt"></i> Fast Verification &amp; Setup</div>
                <div class="bd-hero-badge"><i class="fas fa-headset"></i> 24/7 Bangla &amp; English Support</div>
            </div>
        </div>
    </section>

    <!-- TLD PRICING CARDS -->
    <section class="bd-tld-section">
        <div class="bd-container">
            <div class="bd-section-header">
                <h2>Choose Your .BD Domain Extension</h2>
                <p>Select the ideal Bangladeshi extension tailored for your business, organization, or project</p>
                <div class="bd-green-bar"></div>
            </div>

            <div class="bd-tld-grid">
                <!-- .COM.BD -->
                <div class="bd-tld-card com">
                    <div class="bd-tld-header">
                        <div class="bd-tld-name">.com.bd</div>
                        <div class="bd-tld-type">Commercial &amp; Business</div>
                    </div>
                    <div class="bd-tld-body">
                        <div class="bd-price-row">
                            <span class="bd-price-label">Registration</span>
                            <span class="bd-price-val">{$bdPrices['.com.bd'].register_formatted|default:'à§³1,095 BDT'}</span>
                        </div>
                        <div class="bd-price-row">
                            <span class="bd-price-label">Renewal</span>
                            <span class="bd-price-val renew">{$bdPrices['.com.bd'].renew_formatted|default:'à§³2,750 BDT'}</span>
                        </div>
                        <hr class="bd-tld-divider" />
                        <p class="bd-tld-desc">Most popular extension for commercial enterprises, e-commerce, and startups in Bangladesh. Requires Trade License.</p>
                        <a href="{$WEB_ROOT}/cart.php?a=add&domain=register&tld=.com.bd" class="bd-tld-btn">Register .com.bd</a>
                    </div>
                </div>

                <!-- .BD -->
                <div class="bd-tld-card com">
                    <div class="bd-tld-header">
                        <div class="bd-tld-name">.bd</div>
                        <div class="bd-tld-type">National Domain</div>
                    </div>
                    <div class="bd-tld-body">
                        <div class="bd-price-row">
                            <span class="bd-price-label">Registration</span>
                            <span class="bd-price-val">{$bdPrices['.bd'].register_formatted|default:'à§³1,905 BDT'}</span>
                        </div>
                        <div class="bd-price-row">
                            <span class="bd-price-label">Renewal</span>
                            <span class="bd-price-val renew">{$bdPrices['.bd'].renew_formatted|default:'à§³4,346 BDT'}</span>
                        </div>
                        <hr class="bd-tld-divider" />
                        <p class="bd-tld-desc">The official top-level national domain for Bangladeshi individuals, professionals, and entities. Requires NID.</p>
                        <a href="{$WEB_ROOT}/cart.php?a=add&domain=register&tld=.bd" class="bd-tld-btn">Register .bd</a>
                    </div>
                </div>

                <!-- .NET.BD -->
                <div class="bd-tld-card net">
                    <div class="bd-tld-header">
                        <div class="bd-tld-name">.net.bd</div>
                        <div class="bd-tld-type">Network &amp; ISPs</div>
                    </div>
                    <div class="bd-tld-body">
                        <div class="bd-price-row">
                            <span class="bd-price-label">Registration</span>
                            <span class="bd-price-val">{$bdPrices['.net.bd'].register_formatted|default:'à§³1,095 BDT'}</span>
                        </div>
                        <div class="bd-price-row">
                            <span class="bd-price-label">Renewal</span>
                            <span class="bd-price-val renew">{$bdPrices['.net.bd'].renew_formatted|default:'à§³2,750 BDT'}</span>
                        </div>
                        <hr class="bd-tld-divider" />
                        <p class="bd-tld-desc">Designed for Internet Service Providers (ISPs), networking companies, and IT infrastructure providers in Bangladesh.</p>
                        <a href="{$WEB_ROOT}/cart.php?a=add&domain=register&tld=.net.bd" class="bd-tld-btn">Register .net.bd</a>
                    </div>
                </div>

                <!-- .ORG.BD -->
                <div class="bd-tld-card org">
                    <div class="bd-tld-header">
                        <div class="bd-tld-name">.org.bd</div>
                        <div class="bd-tld-type">NGOs &amp; Non-Profits</div>
                    </div>
                    <div class="bd-tld-body">
                        <div class="bd-price-row">
                            <span class="bd-price-label">Registration</span>
                            <span class="bd-price-val">{$bdPrices['.org.bd'].register_formatted|default:'à§³1,095 BDT'}</span>
                        </div>
                        <div class="bd-price-row">
                            <span class="bd-price-label">Renewal</span>
                            <span class="bd-price-val renew">{$bdPrices['.org.bd'].renew_formatted|default:'à§³2,750 BDT'}</span>
                        </div>
                        <hr class="bd-tld-divider" />
                        <p class="bd-tld-desc">For registered charitable organizations, NGOs, foundations, and community social projects in Bangladesh.</p>
                        <a href="{$WEB_ROOT}/cart.php?a=add&domain=register&tld=.org.bd" class="bd-tld-btn">Register .org.bd</a>
                    </div>
                </div>

                <!-- .EDU.BD -->
                <div class="bd-tld-card edu">
                    <div class="bd-tld-header">
                        <div class="bd-tld-name">.edu.bd</div>
                        <div class="bd-tld-type">Educational Institutions</div>
                    </div>
                    <div class="bd-tld-body">
                        <div class="bd-price-row">
                            <span class="bd-price-label">Registration</span>
                            <span class="bd-price-val">{$bdPrices['.edu.bd'].register_formatted|default:'à§³1,132 BDT'}</span>
                        </div>
                        <div class="bd-price-row">
                            <span class="bd-price-label">Renewal</span>
                            <span class="bd-price-val renew">{$bdPrices['.edu.bd'].renew_formatted|default:'à§³2,343 BDT'}</span>
                        </div>
                        <hr class="bd-tld-divider" />
                        <p class="bd-tld-desc">Reserved strictly for government-approved schools, colleges, madrasas, and universities in Bangladesh.</p>
                        <a href="{$WEB_ROOT}/cart.php?a=add&domain=register&tld=.edu.bd" class="bd-tld-btn">Register .edu.bd</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- REQUIREMENTS SECTION -->
    <section class="bd-req-section">
        <div class="bd-container">
            <div class="bd-req-top">
                <h2>Documents Required for .BD Registration</h2>
                <p>As per Bangladesh Telecommunication Regulatory Commission (BTRC) and BTCL guidelines, official documentation is mandatory to prevent unauthorized domain squatting.</p>
                <div class="bd-req-note">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p>Documents must be clear scanned copies. You can upload documents directly by opening a support ticket after placing your order.</p>
                </div>
            </div>

            <div class="bd-doc-grid">
                <div class="bd-doccard">
                    <div class="bd-doccard-head">
                        <div class="bd-doccard-tld">.BD</div>
                        <div class="bd-doccard-type">Personal / Individual Use</div>
                    </div>
                    <div class="bd-doccard-body">
                        <ul>
                            <li><i class="fas fa-check-circle bd-check-icon"></i> <span>National ID Card (NID) or Passport copy of the applicant</span></li>
                            <li><i class="fas fa-check-circle bd-check-icon"></i> <span>Active mobile number registered with NID</span></li>
                            <li><i class="fas fa-check-circle bd-check-icon"></i> <span>Applicant name must match the registrant details</span></li>
                        </ul>
                    </div>
                </div>

                <div class="bd-doccard">
                    <div class="bd-doccard-head">
                        <div class="bd-doccard-tld">.COM.BD</div>
                        <div class="bd-doccard-type">Commercial Enterprises &amp; Companies</div>
                    </div>
                    <div class="bd-doccard-body">
                        <ul>
                            <li><i class="fas fa-check-circle bd-check-icon"></i> <span>Valid Trade License copy matching domain name</span></li>
                            <li><i class="fas fa-check-circle bd-check-icon"></i> <span>NID card copy of the business proprietor/director</span></li>
                            <li><i class="fas fa-check-circle bd-check-icon"></i> <span>Official Authorization Letter (if applying via company rep)</span></li>
                        </ul>
                    </div>
                </div>

                <div class="bd-doccard">
                    <div class="bd-doccard-head">
                        <div class="bd-doccard-tld">.ORG.BD &amp; .EDU.BD</div>
                        <div class="bd-doccard-type">Non-Profits &amp; Institutions</div>
                    </div>
                    <div class="bd-doccard-body">
                        <ul>
                            <li><i class="fas fa-check-circle bd-check-icon"></i> <span>Government Approval / Registration Certificate</span></li>
                            <li><i class="fas fa-check-circle bd-check-icon"></i> <span>Head of Institution NID and official appointment letter</span></li>
                            <li><i class="fas fa-check-circle bd-check-icon"></i> <span>Official request letter on institution letterhead</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4 STEP PROCESS -->
    <section class="bd-process-section">
        <div class="bd-container">
            <div class="bd-section-header">
                <h2>Easy 4-Step Registration Process</h2>
                <p>We streamline the entire registration procedure with BTCL on your behalf</p>
                <div class="bd-green-bar"></div>
            </div>

            <div class="bd-steps">
                <div class="bd-step">
                    <div class="bd-step-num">1</div>
                    <h4>Search &amp; Order</h4>
                    <p>Search your desired .BD domain name and complete the checkout order.</p>
                </div>
                <div class="bd-step">
                    <div class="bd-step-num">2</div>
                    <h4>Submit Papers</h4>
                    <p>Open a support ticket and upload your scanned NID or Trade License.</p>
                </div>
                <div class="bd-step">
                    <div class="bd-step-num">3</div>
                    <h4>BTCL Verification</h4>
                    <p>Our team submits papers to BTCL registry for regulatory approval.</p>
                </div>
                <div class="bd-step">
                    <div class="bd-step-num">4</div>
                    <h4>Domain Live!</h4>
                    <p>Your domain is activated with full DNS management in your client area.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ SECTION -->
    <section class="bd-faq-section">
        <div class="bd-container bd-faq-inner">
            <div class="bd-section-header">
                <h2>Frequently Asked Questions</h2>
                <p>Everything you need to know about .BD domain registration in Bangladesh</p>
                <div class="bd-green-bar"></div>
            </div>

            <div class="bd-faq-item active">
                <div class="bd-faq-question" onclick="toggleBdFaq(this)">
                    <span>What is the minimum registration period for a .BD domain?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="bd-faq-answer">
                    According to the BTCL registry policy, all .BD domains (including .com.bd, .net.bd, etc.) must be registered for a minimum duration of 2 (two) years initially. Renewals can be done annually thereafter.
                </div>
            </div>

            <div class="bd-faq-item">
                <div class="bd-faq-question" onclick="toggleBdFaq(this)">
                    <span>How long does it take for a .BD domain to become active?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="bd-faq-answer">
                    Once proper verification documents (Trade License / NID) are submitted and verified, the BTCL registry typically approves and activates the domain within 24 to 48 business hours.
                </div>
            </div>

            <div class="bd-faq-item">
                <div class="bd-faq-question" onclick="toggleBdFaq(this)">
                    <span>Can I point my .BD domain to any hosting server or cloud?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="bd-faq-answer">
                    Yes! You can use custom Name Servers (DNS) to point your domain to Faridpur Web Host, cPanel, Cloudflare, AWS, Google Cloud, or any external hosting server.
                </div>
            </div>

            <div class="bd-faq-item">
                <div class="bd-faq-question" onclick="toggleBdFaq(this)">
                    <span>What payment methods are supported?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="bd-faq-answer">
                    We accept all local Bangladeshi payment gateways including bKash, Nagad, Rocket, Upay, Bank Transfer, as well as Visa, MasterCard, and American Express.
                </div>
            </div>

            <!-- CTA BOX -->
            <div class="bd-cta-box" style="background: linear-gradient(135deg, #064e3b 0%, #047857 100%); border: 1px solid rgba(163, 230, 53, 0.35); border-radius: 20px; padding: 45px 30px; text-align: center; margin-top: 50px; box-shadow: 0 15px 35px rgba(6, 78, 59, 0.25);">
                <h3 style="color: #ffffff !important; font-size: 28px; font-weight: 800; margin-bottom: 12px; text-shadow: 0 2px 10px rgba(0,0,0,0.45); letter-spacing: -0.5px;">Need Assistance With .BD Registration?</h3>
                <p style="color: #f1f5f9 !important; font-size: 15.5px; max-width: 640px; margin: 0 auto 26px; line-height: 1.6; opacity: 0.95;">Our support engineers in Faridpur are available 24/7 to guide you with paperwork, naming approval, and DNS configuration.</p>
                <div class="bd-cta-btns">
                    <a href="https://wa.me/8801796382854?text=Hello%20Faridpur%20Web%20Host,%20I%20need%20help%20with%20BD%20Domain" target="_blank" class="bd-btn-cta-wa" style="background: #25d366; color: #ffffff !important; font-weight: 700; padding: 12px 24px; border-radius: 30px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 15px rgba(37,211,102,0.35);">
                        <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                    </a>
                    <a href="{$WEB_ROOT}/submitticket.php" class="bd-btn-cta-primary" style="background: #ffffff; color: #064e3b !important; font-weight: 700; padding: 12px 24px; border-radius: 30px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 15px rgba(255,255,255,0.25);">
                        <i class="fas fa-ticket-alt"></i> Open Support Ticket
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
function handleBdSearch(e) {
    e.preventDefault();
    var domainInput = document.getElementById('bdSearchInput');
    var extSelect = document.getElementById('bdExtSelect');
    var btn = document.getElementById('bdSearchBtn');
    var resDiv = document.getElementById('bdSearchResults');

    var domain = domainInput.value.trim();
    var ext = extSelect.value;
    if (!domain) return;

    var origBtnHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Checking...';
    resDiv.style.display = 'block';
    resDiv.innerHTML = '<div style="background:rgba(255,255,255,0.95); border-radius:12px; padding:16px; color:#0f172a; font-weight:600;"><i class="fas fa-spinner fa-spin text-success"></i> Checking live BTCL registry availability...</div>';

    fetch('bd-domain.php?action=check_bd&domain=' + encodeURIComponent(domain) + '&ext=' + encodeURIComponent(ext))
    .then(function(res) { return res.json(); })
    .then(function(data) {
        btn.disabled = false;
        btn.innerHTML = origBtnHtml;
        if (data.success) {
            if (data.available) {
                resDiv.innerHTML = '<div style="background:#ffffff; border:2px solid #10b981; border-radius:14px; padding:20px; box-shadow:0 10px 25px rgba(0,0,0,0.2); text-align:left; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:14px;">' +
                    '<div>' +
                        '<div style="color:#059669; font-weight:800; font-size:18px;"><i class="fas fa-check-circle"></i> Congratulations! ' + data.domain + ' is Available!</div>' +
                        '<div style="color:#64748b; font-size:14px; margin-top:4px;">Price: <strong style="color:#0f172a; font-size:16px;">' + data.price + '</strong></div>' +
                    '</div>' +
                    '<div>' +
                        '<button type="button" id="btnBdAddToCart" class="btn btn-success" style="background:#059669; border:none; padding:10px 22px; font-weight:700; border-radius:30px; text-decoration:none; display:inline-flex; align-items:center; gap:8px; cursor:pointer;">' +
                            '<i class="fas fa-shopping-cart"></i> Add to Cart' +
                        '</button>' +
                    '</div>' +
                '</div>';

                var addBtn = document.getElementById('btnBdAddToCart');
                if (addBtn) {
                    addBtn.addEventListener('click', function() {
                        addBdDomainToCart(data.domain, this);
                    });
                }
            } else {
                resDiv.innerHTML = '<div style="background:#ffffff; border:2px solid #ef4444; border-radius:14px; padding:20px; box-shadow:0 10px 25px rgba(0,0,0,0.2); text-align:left; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:14px;">' +
                    '<div>' +
                        '<div style="color:#dc2626; font-weight:800; font-size:18px;"><i class="fas fa-times-circle"></i> ' + data.domain + ' is already registered!</div>' +
                        '<div style="color:#64748b; font-size:14px; margin-top:4px;">This domain is currently taken by another registrant.</div>' +
                    '</div>' +
                    '<div>' +
                        '<a href="{$WEB_ROOT}/whois.php?domain=' + encodeURIComponent(data.domain) + '" class="btn btn-outline-danger" style="padding:8px 18px; font-weight:700; border-radius:30px; text-decoration:none; display:inline-flex; align-items:center; gap:8px;">' +
                            '<i class="fas fa-search-location"></i> View WHOIS Data' +
                        '</a>' +
                    '</div>' +
                '</div>';
            }
        } else {
            resDiv.innerHTML = '<div style="background:#fee2e2; color:#b91c1c; border-radius:12px; padding:14px; font-weight:600;">' + (data.message || 'Error searching domain') + '</div>';
        }
    })
    .catch(function(err) {
        btn.disabled = false;
        btn.innerHTML = origBtnHtml;
        resDiv.innerHTML = '<div style="background:#fee2e2; color:#b91c1c; border-radius:12px; padding:14px; font-weight:600;">Connection failed. Please try again.</div>';
    });
}

function addBdDomainToCart(domainName, btnEl) {
    if (btnEl) {
        btnEl.disabled = true;
        btnEl.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding to Cart...';
    }

    var webRoot = '{$WEB_ROOT}';
    var cartUrl = (webRoot ? webRoot + '/' : '') + 'bd-domain.php?action=add_cart&ajax=1&domain=' + encodeURIComponent(domainName);

    fetch(cartUrl)
    .then(function(res) { return res.json(); })
    .then(function(resData) {
        if (resData && resData.success) {
            if (btnEl) {
                btnEl.innerHTML = '<i class="fas fa-check"></i> Added! Redirecting...';
            }
            var targetUrl = resData.redirect || 'cart.php?a=confdomains';
            if (webRoot && targetUrl.indexOf('http') !== 0 && targetUrl.indexOf('/') !== 0) {
                targetUrl = webRoot + '/' + targetUrl;
            }
            window.location.href = targetUrl;
        } else {
            window.location.href = (webRoot ? webRoot + '/' : '') + 'bd-domain.php?action=add_cart&domain=' + encodeURIComponent(domainName);
        }
    })
    .catch(function(err) {
        window.location.href = (webRoot ? webRoot + '/' : '') + 'bd-domain.php?action=add_cart&domain=' + encodeURIComponent(domainName);
    });
}

function toggleBdFaq(el) {
    var item = el.parentElement;
    item.classList.toggle('active');
}
</script>
