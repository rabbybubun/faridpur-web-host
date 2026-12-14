<style>
.fwh-dom-hero {
    background: linear-gradient(135deg, #0b1f3a 0%, #163d75 55%, #1b5eaf 100%);
    color: #fff;
    padding: 64px 0 56px;
    position: relative;
    overflow: hidden;
}
.fwh-dom-hero::before {
    content: "";
    position: absolute;
    top: -120px; right: -120px;
    width: 420px; height: 420px;
    background: radial-gradient(circle, rgba(34,197,94,0.18) 0%, transparent 70%);
    pointer-events: none;
}
.fwh-dom-hero-inner {
    max-width: 860px;
    margin: 0 auto;
    text-align: center;
    position: relative;
    z-index: 2;
}
.fwh-dom-hero h1 {
    font-size: clamp(28px, 4.5vw, 46px);
    font-weight: 800;
    color: #fff;
    margin: 0 0 12px;
    line-height: 1.18;
}
.fwh-dom-hero h1 span { color: #38bdf8; }
.fwh-dom-sub {
    font-size: 16px;
    color: #cbd5e1;
    margin: 0 0 28px;
}
.fwh-dom-sub strong { color: #4ade80; }

/* Mode Switcher Tabs */
.fwh-dom-tabs {
    display: inline-flex;
    background: rgba(255,255,255,0.12);
    padding: 5px;
    border-radius: 12px;
    margin-bottom: 16px;
    gap: 4px;
}
.fwh-dom-tab {
    border: none;
    background: transparent;
    color: #e2e8f0;
    padding: 9px 22px;
    border-radius: 9px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.2s;
}
.fwh-dom-tab.active {
    background: #fff;
    color: #0f172a;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Search Box */
.fwh-dom-search-box {
    background: #fff;
    border-radius: 16px;
    padding: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 20px 45px rgba(2,6,23,0.28);
    max-width: 760px;
    margin: 0 auto;
}
.fwh-dom-search-icon {
    color: #94a3b8;
    padding-left: 14px;
    font-size: 18px;
}
.fwh-dom-search-input {
    flex: 1;
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
    font-size: 16px;
    padding: 13px 10px;
    color: #0f172a;
    background: transparent;
    min-width: 0;
}
.fwh-dom-search-btn {
    background: linear-gradient(135deg, #16a34a, #15803d);
    color: #fff;
    border: none;
    padding: 14px 28px;
    border-radius: 11px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
    transition: 0.2s;
}
.fwh-dom-search-btn:hover { filter: brightness(1.07); }

.fwh-transfer-notes {
    display: none;
    justify-content: center;
    gap: 18px;
    margin-top: 12px;
    flex-wrap: wrap;
    font-size: 13px;
    color: #cbd5e1;
}
.fwh-transfer-notes span i { color: #4ade80; margin-right: 5px; }

/* Quick TLD Strip */
.fwh-tld-strip {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
    margin-top: 24px;
}
.fwh-tld-pill {
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.18);
    border-radius: 12px;
    padding: 8px 16px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #fff;
    text-decoration: none !important;
    transition: 0.15s;
    cursor: pointer;
}
.fwh-tld-pill:hover { background: rgba(255,255,255,0.2); transform: translateY(-2px); }
.fwh-tld-pill .ext { font-weight: 800; font-size: 14.5px; color: #38bdf8; }
.fwh-tld-pill .prc { font-weight: 700; font-size: 13.5px; color: #fff; }

/* Trust Pills */
.fwh-trust-row {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    margin-top: 26px;
    font-size: 13.5px;
    color: #e2e8f0;
    font-weight: 600;
}
.fwh-trust-row span i { color: #4ade80; margin-right: 6px; }

/* Section Wrapper */
.fwh-dom-sec { padding: 56px 0; }
.fwh-dom-sec-alt { background: #f8fafc; padding: 56px 0; }
.fwh-sec-head { text-align: center; max-width: 680px; margin: 0 auto 34px; }
.fwh-sec-head h2 { font-size: clamp(24px, 3vw, 32px); font-weight: 800; color: #0f172a; margin: 0 0 8px; }
.fwh-sec-head p { font-size: 15px; color: #64748b; margin: 0; }

/* Pricing Table Card */
.fwh-price-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 18px;
}
.fwh-filter-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
.fwh-filter-btn {
    border: 1px solid #cbd5e1;
    background: #fff;
    color: #334155;
    padding: 8px 18px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.15s;
}
.fwh-filter-btn.active { background: #1b5eaf; border-color: #1b5eaf; color: #fff; }
.fwh-tld-filter-input {
    padding: 9px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-size: 13.5px;
    width: 240px;
    max-width: 100%;
    outline: none;
}
.fwh-tld-filter-input:focus { border-color: #1b5eaf; }

.fwh-price-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 6px 24px rgba(15,23,42,0.04);
}
.fwh-price-table-wrap { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
.fwh-price-table { width: 100%; border-collapse: collapse; min-width: 620px; }
.fwh-price-table th {
    background: #f1f5f9;
    color: #334155;
    font-size: 12.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 15px 18px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}
.fwh-price-table td {
    padding: 15px 18px;
    border-bottom: 1px solid #f1f5f9;
    font-size: 14.5px;
    color: #0f172a;
    vertical-align: middle;
}
.fwh-price-table tr:hover td { background: #f8fafc; }
.fwh-ext-badge {
    font-size: 16px;
    font-weight: 800;
    color: #1b5eaf;
}
.fwh-order-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #eff6ff;
    color: #1b5eaf !important;
    padding: 7px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none !important;
    transition: 0.15s;
}
.fwh-order-btn:hover { background: #1b5eaf; color: #fff !important; }

/* 4-Col & 8-Card Feature Grids */
.fwh-why-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
}
.fwh-feat-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 24px;
    transition: 0.2s;
}
.fwh-feat-card:hover { border-color: #1b5eaf; transform: translateY(-3px); box-shadow: 0 12px 24px rgba(15,23,42,0.06); }
.fwh-feat-icon {
    width: 48px; height: 48px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; margin-bottom: 14px;
    background: #eff6ff; color: #1b5eaf;
}
.fwh-feat-card h3 { font-size: 16.5px; font-weight: 800; color: #0f172a; margin: 0 0 8px; }
.fwh-feat-card p { font-size: 13.5px; color: #64748b; line-height: 1.6; margin: 0; }

/* FAQ Accordion */
.fwh-faq-wrap { max-width: 820px; margin: 0 auto; display: flex; flex-direction: column; gap: 12px; }
.fwh-faq-item {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
}
.fwh-faq-q {
    width: 100%;
    text-align: left;
    background: transparent;
    border: none;
    padding: 18px 20px;
    font-size: 15.5px;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
}
.fwh-faq-a {
    display: none;
    padding: 0 20px 18px;
    font-size: 14px;
    color: #475569;
    line-height: 1.65;
}
.fwh-faq-item.open .fwh-faq-a { display: block; }
.fwh-faq-item.open .fwh-faq-q i { transform: rotate(180deg); color: #1b5eaf; }

/* Bottom CTA */
.fwh-dom-cta {
    background: linear-gradient(135deg, #0f172a 0%, #1b5eaf 100%);
    color: #fff;
    border-radius: 20px;
    padding: 46px 28px;
    text-align: center;
}
.fwh-dom-cta h2 { font-size: clamp(22px, 3vw, 30px); font-weight: 800; color: #fff; margin: 0 0 10px; }
.fwh-dom-cta p { font-size: 15px; color: #cbd5e1; margin: 0 0 24px; }

/* Mobile Tweaks */
@media (max-width: 640px) {
    .fwh-dom-hero { padding: 42px 0 38px; }
    .fwh-dom-search-box { flex-direction: column; padding: 10px; border-radius: 14px; }
    .fwh-dom-search-icon { display: none; }
    .fwh-dom-search-input { width: 100%; text-align: center; padding: 11px 10px; }
    .fwh-dom-search-btn { width: 100%; padding: 13px; }
    .fwh-dom-sec, .fwh-dom-sec-alt { padding: 40px 0; }
    .fwh-price-controls { flex-direction: column; align-items: stretch; }
    .fwh-tld-filter-input { width: 100%; }
}
</style>

<!-- 1. Hero & Domain Search -->
<section class="fwh-dom-hero" id="domainHeroSearch">
    <div class="container">
        <div class="fwh-dom-hero-inner">
            <h1>Register Your <span>Domain Name</span> Today</h1>
            <p class="fwh-dom-sub">Premium domains with advanced security &bull; Starting as low as <strong>{$lowestPriceFmt}/year</strong></p>

            <div class="fwh-dom-tabs">
                <button type="button" class="fwh-dom-tab active" id="tabReg" onclick="setDomMode('register')">Register</button>
                <button type="button" class="fwh-dom-tab" id="tabTrf" onclick="setDomMode('transfer')">Transfer</button>
            </div>

            <form method="get" action="{$WEB_ROOT}/cart.php" class="fwh-dom-search-box" id="fwhDomSearchForm">
                <input type="hidden" name="a" value="add">
                <input type="hidden" name="domain" id="fwhDomModeInput" value="register">
                <i class="fas fa-search fwh-dom-search-icon"></i>
                <input type="text" name="query" id="fwhDomQueryInput" class="fwh-dom-search-input" placeholder="Enter your desired domain name (e.g. mybusiness.com)" required>
                <button type="submit" class="fwh-dom-search-btn" id="fwhDomSubmitBtn">Search</button>
            </form>

            <div class="fwh-transfer-notes" id="fwhTransferNotes">
                <span><i class="fas fa-check-circle"></i> Domain is 60+ days old</span>
                <span><i class="fas fa-check-circle"></i> Domain is Unlocked</span>
                <span><i class="fas fa-check-circle"></i> EPP / Auth Code ready</span>
            </div>

            <!-- Quick TLD Strip -->
            <div class="fwh-tld-strip">
                {foreach $featuredTlds as $ft}
                    <button type="button" class="fwh-tld-pill" onclick="fillTld('{$ft.ext}')">
                        <span class="ext">{$ft.ext}</span>
                        <span class="prc">{$ft.price_fmt}</span>
                    </button>
                {/foreach}
            </div>

            <!-- Trust Pills -->
            <div class="fwh-trust-row">
                <span><i class="fas fa-user-secret"></i> Free Privacy</span>
                <span><i class="fas fa-bolt"></i> Instant Activation</span>
                <span><i class="fas fa-tags"></i> Low Price</span>
                <span><i class="fas fa-headset"></i> 24/7 Support</span>
            </div>
        </div>
    </div>
</section>

<!-- 2. Live Domain Pricing Table -->
<section class="fwh-dom-sec" id="domainPricing">
    <div class="container">
        <div class="fwh-sec-head">
            <h2>Domain Pricing</h2>
            <p>Live prices &mdash; transparent billing, no hidden fees.</p>
        </div>

        <div class="fwh-price-controls">
            <div class="fwh-filter-tabs">
                <button type="button" class="fwh-filter-btn active" onclick="filterTlds('all', this)">All ({$domainPricingList|count})</button>
                <button type="button" class="fwh-filter-btn" onclick="filterTlds('offer', this)">Popular &amp; Offers</button>
                <button type="button" class="fwh-filter-btn" onclick="filterTlds('low', this)">Low Price</button>
            </div>
            <input type="text" id="tldSearchInput" class="fwh-tld-filter-input" placeholder="Filter extension (e.g. .com, .bd)..." oninput="filterTldsSearch()">
        </div>

        <div class="fwh-price-card">
            <div class="fwh-price-table-wrap">
                <table class="fwh-price-table" id="fwhPriceTable">
                    <thead>
                        <tr>
                            <th>TLD</th>
                            <th>Duration</th>
                            <th>Registration</th>
                            <th>Renewal</th>
                            <th>Transfer</th>
                            <th style="text-align:right;">Order</th>
                        </tr>
                    </thead>
                    <tbody>
                        {foreach $domainPricingList as $item}
                            <tr class="fwh-tld-row" data-ext="{$item.ext}" data-offer="{if $item.is_offer}1{else}0{/if}" data-low="{if $item.is_low}1{else}0{/if}">
                                <td><span class="fwh-ext-badge">{$item.ext}</span></td>
                                <td>{$item.years} {if $item.years > 1}Years{else}Year{/if}</td>
                                <td><strong>{$item.reg_fmt}</strong></td>
                                <td>{$item.ren_fmt}</td>
                                <td>{$item.trf_fmt}</td>
                                <td style="text-align:right;">
                                    <a href="{$WEB_ROOT}/cart.php?a=add&domain=register&query=yourdomain{$item.ext}" class="fwh-order-btn">
                                        Register <i class="fas fa-arrow-right"></i>
                                    </a>
                                </td>
                            </tr>
                        {/foreach}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- 3. Why Choose Faridpur Web Host -->
<section class="fwh-dom-sec-alt">
    <div class="container">
        <div class="fwh-sec-head">
            <h2>Why Choose Faridpur Web Host?</h2>
            <p>Every domain comes with premium features &amp; full ownership</p>
        </div>

        <div class="fwh-why-grid">
            <div class="fwh-feat-card">
                <div class="fwh-feat-icon"><i class="fas fa-user-shield"></i></div>
                <h3>Free Privacy Protection</h3>
                <p>WHOIS privacy included to help keep your personal contact details safe from spam.</p>
            </div>
            <div class="fwh-feat-card">
                <div class="fwh-feat-icon" style="background:#dcfce7; color:#16a34a;"><i class="fas fa-bolt"></i></div>
                <h3>Instant Activation</h3>
                <p>Your domain is registered and goes live within minutes of payment confirmation.</p>
            </div>
            <div class="fwh-feat-card">
                <div class="fwh-feat-icon" style="background:#fef3c7; color:#d97706;"><i class="fas fa-headset"></i></div>
                <h3>24/7 Support</h3>
                <p>Our expert local team is always ready on WhatsApp &amp; Ticket for any domain help.</p>
            </div>
            <div class="fwh-feat-card">
                <div class="fwh-feat-icon" style="background:#ede9fe; color:#7c3aed;"><i class="fas fa-exchange-alt"></i></div>
                <h3>Easy Transfer</h3>
                <p>Transfer your existing domain seamlessly with zero downtime and 1-year extension.</p>
            </div>
        </div>
    </div>
</section>

<!-- 4. Domain Control Features -->
<section class="fwh-dom-sec">
    <div class="container">
        <div class="fwh-sec-head">
            <h2>Domain Control Features</h2>
            <p>Everything you need to manage, secure, and point your domain from one dashboard</p>
        </div>

        <div class="fwh-why-grid">
            <div class="fwh-feat-card">
                <div class="fwh-feat-icon"><i class="fas fa-sliders-h"></i></div>
                <h3>Easy Domain Management</h3>
                <p>Use our intuitive Control Panel to manage your domain name, renew anytime, and configure settings.</p>
            </div>
            <div class="fwh-feat-card">
                <div class="fwh-feat-icon"><i class="fas fa-lock"></i></div>
                <h3>Registrar Lock</h3>
                <p>Protect your domain from unauthorized transfers with one-click registrar lock protection.</p>
            </div>
            <div class="fwh-feat-card">
                <div class="fwh-feat-icon"><i class="fas fa-directions"></i></div>
                <h3>Domain Forwarding</h3>
                <p>Forward your domain name and subdomains to any existing website or social page easily.</p>
            </div>
            <div class="fwh-feat-card">
                <div class="fwh-feat-icon"><i class="fas fa-sitemap"></i></div>
                <h3>DNS Management</h3>
                <p>Full control over A, AAAA, CNAME, MX, TXT, and SRV records right from your client portal.</p>
            </div>
            <div class="fwh-feat-card">
                <div class="fwh-feat-icon"><i class="fas fa-envelope-open-text"></i></div>
                <h3>Email Forwarding</h3>
                <p>Automatically forward emails from your custom domain address to your personal inbox.</p>
            </div>
            <div class="fwh-feat-card">
                <div class="fwh-feat-icon"><i class="fas fa-people-arrows"></i></div>
                <h3>Domain Push / Move</h3>
                <p>Move domains cleanly between client accounts inside Faridpur Web Host without opening a ticket.</p>
            </div>
            <div class="fwh-feat-card">
                <div class="fwh-feat-icon"><i class="fas fa-key"></i></div>
                <h3>EPP / Auth Code</h3>
                <p>Instant self-service access to your domain EPP authorization code whenever you need it.</p>
            </div>
            <div class="fwh-feat-card">
                <div class="fwh-feat-icon"><i class="fas fa-server"></i></div>
                <h3>Private Nameservers</h3>
                <p>Create custom branded nameservers (ns1/ns2.yourdomain.com) directly from our panel.</p>
            </div>
        </div>
    </div>
</section>

<!-- 5. Frequently Asked Questions -->
<section class="fwh-dom-sec-alt">
    <div class="container">
        <div class="fwh-sec-head">
            <h2>Frequently Asked Questions</h2>
            <p>Everything you need to know about domain registration</p>
        </div>

        <div class="fwh-faq-wrap">
            <div class="fwh-faq-item open">
                <button type="button" class="fwh-faq-q" onclick="toggleDomFaq(this)">
                    <span>How long does domain registration take?</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="fwh-faq-a">Domains are activated automatically within 5&ndash;10 minutes of payment confirmation.</div>
            </div>
            <div class="fwh-faq-item">
                <button type="button" class="fwh-faq-q" onclick="toggleDomFaq(this)">
                    <span>Can I transfer my domain later?</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="fwh-faq-a">Yes, after 60 days from initial registration (standard ICANN policy), you can unlock and transfer your domain anytime.</div>
            </div>
            <div class="fwh-faq-item">
                <button type="button" class="fwh-faq-q" onclick="toggleDomFaq(this)">
                    <span>Do .BD domains need documents?</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="fwh-faq-a">Yes, a valid National ID (NID) or Trade License / business certificate is required for BTCL .BD domain registration.</div>
            </div>
            <div class="fwh-faq-item">
                <button type="button" class="fwh-faq-q" onclick="toggleDomFaq(this)">
                    <span>Is WHOIS privacy available?</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="fwh-faq-a">Yes! ID/WHOIS protection is supported on eligible TLDs to keep your registrant info private.</div>
            </div>
            <div class="fwh-faq-item">
                <button type="button" class="fwh-faq-q" onclick="toggleDomFaq(this)">
                    <span>What payment methods are accepted?</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="fwh-faq-a">We accept bKash, Nagad, Rocket, local/international cards, and bank transfers.</div>
            </div>
        </div>
    </div>
</section>

{literal}
<script>
var currentTldFilter = 'all';

function setDomMode(mode) {
    document.getElementById('fwhDomModeInput').value = mode;
    document.getElementById('tabReg').classList.toggle('active', mode === 'register');
    document.getElementById('tabTrf').classList.toggle('active', mode === 'transfer');
    document.getElementById('fwhTransferNotes').style.display = (mode === 'transfer') ? 'flex' : 'none';
    document.getElementById('fwhDomSubmitBtn').textContent = (mode === 'transfer') ? 'Transfer' : 'Search';
    document.getElementById('fwhDomQueryInput').placeholder = (mode === 'transfer')
        ? 'Enter domain to transfer (e.g. example.com)'
        : 'Enter your desired domain name (e.g. mybusiness.com)';
}

function fillTld(ext) {
    var inp = document.getElementById('fwhDomQueryInput');
    var val = inp.value.trim().split('.')[0] || 'mybusiness';
    inp.value = val + ext;
    inp.focus();
}

function filterTlds(type, btn) {
    currentTldFilter = type;
    document.querySelectorAll('.fwh-filter-btn').forEach(function(b) { b.classList.remove('active'); });
    if (btn) btn.classList.add('active');
    filterTldsSearch();
}

function filterTldsSearch() {
    var q = (document.getElementById('tldSearchInput').value || '').toLowerCase().trim();
    document.querySelectorAll('.fwh-tld-row').forEach(function(row) {
        var ext = (row.getAttribute('data-ext') || '').toLowerCase();
        var isOffer = row.getAttribute('data-offer') === '1';
        var isLow = row.getAttribute('data-low') === '1';
        var matchTab = (currentTldFilter === 'all') || (currentTldFilter === 'offer' && isOffer) || (currentTldFilter === 'low' && isLow);
        var matchSearch = !q || ext.indexOf(q) !== -1;
        row.style.display = (matchTab && matchSearch) ? '' : 'none';
    });
}

function toggleDomFaq(btn) {
    var item = btn.closest('.fwh-faq-item');
    if (item) item.classList.toggle('open');
}
</script>
{/literal}
