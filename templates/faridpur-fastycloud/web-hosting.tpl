<style>
.fwh-wh-hero {
    background: linear-gradient(135deg, #0b1f3a 0%, #163d75 55%, #1b5eaf 100%);
    color: #fff;
    padding: 58px 0 48px;
    text-align: center;
}
.fwh-wh-hero h1 { font-size: clamp(28px, 4vw, 42px); font-weight: 800; color: #fff; margin: 0 0 10px; }
.fwh-wh-hero p { font-size: 16px; color: #cbd5e1; max-width: 700px; margin: 0 auto 28px; }

/* Term Switcher */
.fwh-term-switch {
    display: inline-flex;
    background: rgba(255,255,255,0.12);
    padding: 5px;
    border-radius: 14px;
    gap: 5px;
    flex-wrap: wrap;
    justify-content: center;
}
.fwh-term-btn {
    border: none;
    background: transparent;
    color: #e2e8f0;
    padding: 10px 20px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.fwh-term-btn.active { background: #fff; color: #0f172a; box-shadow: 0 4px 12px rgba(0,0,0,0.18); }
.fwh-save-pill {
    background: #16a34a; color: #fff; font-size: 10.5px; font-weight: 800;
    padding: 2px 7px; border-radius: 20px;
}

/* 5-Package Grid */
.fwh-wh-sec { padding: 52px 0; }
.fwh-wh-sec-alt { background: #f8fafc; padding: 52px 0; }
.fwh-plans-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 16px;
    align-items: stretch;
}
@media (max-width: 1200px) { .fwh-plans-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 768px) { .fwh-plans-grid { grid-template-columns: 1fr; } }

.fwh-plan-card {
    background: #fff;
    border: 1.5px solid #e2e8f0;
    border-radius: 16px;
    padding: 24px 18px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    transition: 0.2s;
}
.fwh-plan-card:hover { border-color: #1b5eaf; transform: translateY(-4px); box-shadow: 0 14px 30px rgba(15,23,42,0.08); }
.fwh-plan-card.popular {
    border-color: #1b5eaf;
    box-shadow: 0 16px 36px rgba(27,94,175,0.14);
}
.fwh-pop-badge {
    position: absolute; top: -12px; left: 50%; transform: translateX(-50%);
    background: linear-gradient(135deg, #1b5eaf, #0ea5e9);
    color: #fff; font-size: 11px; font-weight: 800; padding: 4px 12px;
    border-radius: 20px; white-space: nowrap; text-transform: uppercase; letter-spacing: 0.4px;
}
.fwh-plan-tag { font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 4px; }
.fwh-plan-name { font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 12px; }
.fwh-plan-price { font-size: 30px; font-weight: 800; color: #1b5eaf; line-height: 1.1; }
.fwh-plan-cycle { font-size: 12.5px; color: #64748b; margin: 4px 0 18px; min-height: 18px; }

.fwh-plan-specs { list-style: none; padding: 0; margin: 0 0 20px; border-top: 1px solid #f1f5f9; padding-top: 14px; }
.fwh-plan-specs li {
    display: flex; align-items: flex-start; gap: 8px;
    font-size: 13px; color: #334155; padding: 6px 0;
}
.fwh-plan-specs li i { color: #16a34a; margin-top: 3px; flex-shrink: 0; }

.fwh-plan-btn {
    display: block; width: 100%; text-align: center;
    background: #eff6ff; color: #1b5eaf !important;
    padding: 11px 14px; border-radius: 10px;
    font-size: 14px; font-weight: 800; text-decoration: none !important;
    transition: 0.15s;
}
.fwh-plan-btn:hover, .fwh-plan-card.popular .fwh-plan-btn {
    background: #1b5eaf; color: #fff !important;
}
.fwh-plan-card.popular .fwh-plan-btn:hover { background: #14498a; }

/* Features Grid */
.fwh-wh-head { text-align: center; max-width: 680px; margin: 0 auto 32px; }
.fwh-wh-head h2 { font-size: clamp(24px, 3vw, 32px); font-weight: 800; color: #0f172a; margin: 0 0 8px; }
.fwh-wh-head p { font-size: 15px; color: #64748b; margin: 0; }

.fwh-incl-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 16px;
}
.fwh-incl-card {
    background: #fff; border: 1px solid #e2e8f0; border-radius: 13px;
    padding: 18px 20px; display: flex; align-items: flex-start; gap: 13px;
}
.fwh-incl-icon {
    width: 40px; height: 40px; border-radius: 10px; background: #eff6ff; color: #1b5eaf;
    display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;
}
.fwh-incl-card h4 { font-size: 14.5px; font-weight: 800; color: #0f172a; margin: 0 0 4px; }
.fwh-incl-card p { font-size: 12.5px; color: #64748b; margin: 0; line-height: 1.5; }
</style>

<!-- 1. Hero & Term Switcher -->
<section class="fwh-wh-hero">
    <div class="container">
        <h1>High-Speed NVMe Cloud Web Hosting</h1>
        <p>Enterprise-grade performance with 2 CPU Cores, 4 GB RAM, Unlimited CDN, Daily Backups, and LiteSpeed Acceleration on every plan.</p>

        <div class="fwh-term-switch">
            <button type="button" class="fwh-term-btn active" onclick="setWhTerm('annually', this)">1-Year Plan</button>
            <button type="button" class="fwh-term-btn" onclick="setWhTerm('biennially', this)">2-Year Plan <span class="fwh-save-pill">Save 15%</span></button>
            <button type="button" class="fwh-term-btn" onclick="setWhTerm('triennially', this)">3-Year Plan <span class="fwh-save-pill">Save 25%</span></button>
        </div>
    </div>
</section>

<!-- 2. 5 Packages Grid -->
<section class="fwh-wh-sec">
    <div class="container" style="max-width:1320px;">
        <div class="fwh-plans-grid">
            {foreach $packages as $pkg}
                <div class="fwh-plan-card {if $pkg.popular}popular{/if}"
                     data-pid="{$pkg.pid}"
                     data-p1="{$pkg.p1_fmt}"
                     data-p2="{$pkg.p2_fmt}"
                     data-p3="{$pkg.p3_fmt}"
                     data-p2yr="{$pkg.p2_yr_fmt}"
                     data-p3yr="{$pkg.p3_yr_fmt}">
                    {if $pkg.popular}
                        <div class="fwh-pop-badge">Most Popular</div>
                    {/if}
                    <div>
                        <div class="fwh-plan-tag">{$pkg.badge}</div>
                        <h3 class="fwh-plan-name">{$pkg.name}</h3>
                        <div class="fwh-plan-price js-wh-price">{$pkg.p1_fmt}</div>
                        <div class="fwh-plan-cycle js-wh-cycle">per 1 year</div>

                        <ul class="fwh-plan-specs">
                            <li><i class="fas fa-check-circle"></i> <strong>{$pkg.storage}</strong></li>
                            <li><i class="fas fa-check-circle"></i> <strong>{$pkg.websites}</strong></li>
                            <li><i class="fas fa-check-circle"></i> <span>{$pkg.mailboxes}</span></li>
                            <li><i class="fas fa-check-circle"></i> <span>{$pkg.cpu_ram}</span></li>
                            <li><i class="fas fa-check-circle"></i> <span>Unlimited CDN &amp; SSL</span></li>
                            <li><i class="fas fa-check-circle"></i> <span>Daily Automated Backups</span></li>
                            <li><i class="fas fa-check-circle"></i> <span>LiteSpeed WP Acceleration</span></li>
                            <li><i class="fas fa-check-circle"></i> <span>Free Safe Staging &amp; Cloning</span></li>
                            <li><i class="fas fa-check-circle"></i> <span>Enhanced DDoS &amp; Malware Scan</span></li>
                        </ul>
                    </div>
                    <a href="{$WEB_ROOT}/cart.php?a=add&pid={$pkg.pid}&billingcycle=annually" class="fwh-plan-btn js-wh-order">
                        Order Now <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            {/foreach}
        </div>
    </div>
</section>

<!-- 3. Security & Everything Included -->
<section class="fwh-wh-sec-alt">
    <div class="container">
        <div class="fwh-wh-head">
            <h2>Everything You Need &amp; More</h2>
            <p>Every plan includes enterprise security, WordPress speed tools, and full developer workflow features.</p>
        </div>

        <div class="fwh-incl-grid">
            <div class="fwh-incl-card">
                <div class="fwh-incl-icon"><i class="fas fa-microchip"></i></div>
                <div><h4>2 CPU Cores &amp; 4 GB RAM</h4><p>Dedicated compute resources for fast page loads and smooth traffic handling.</p></div>
            </div>
            <div class="fwh-incl-card">
                <div class="fwh-incl-icon"><i class="fas fa-envelope"></i></div>
                <div><h4>5 Mailboxes Per Website</h4><p>Professional custom domain email accounts included for every hosted website.</p></div>
            </div>
            <div class="fwh-incl-card">
                <div class="fwh-incl-icon"><i class="fas fa-globe"></i></div>
                <div><h4>Unlimited CDN &amp; Unlimited SSL</h4><p>Global content delivery and automatic HTTPS encryption across all domains.</p></div>
            </div>
            <div class="fwh-incl-card">
                <div class="fwh-incl-icon"><i class="fas fa-bolt"></i></div>
                <div><h4>LiteSpeed WP Acceleration</h4><p>Built-in LiteSpeed Web Server &amp; LSCache for ultra-fast WordPress performance.</p></div>
            </div>
            <div class="fwh-incl-card">
                <div class="fwh-incl-icon"><i class="fab fa-wordpress"></i></div>
                <div><h4>Free 1-Click WordPress Install</h4><p>Launch WordPress websites in seconds with automatic setup and updates.</p></div>
            </div>
            <div class="fwh-incl-card">
                <div class="fwh-incl-icon"><i class="fas fa-exchange-alt"></i></div>
                <div><h4>Free Automatic Migration</h4><p>Move your existing website seamlessly with zero downtime.</p></div>
            </div>
            <div class="fwh-incl-card">
                <div class="fwh-incl-icon"><i class="fas fa-history"></i></div>
                <div><h4>Daily Backups</h4><p>Automated daily snapshots so you can restore files or databases anytime.</p></div>
            </div>
            <div class="fwh-incl-card">
                <div class="fwh-incl-icon"><i class="fas fa-shield-alt"></i></div>
                <div><h4>Enhanced DDoS &amp; Malware Scan</h4><p>Always-on DDoS mitigation and free automated malware scanning.</p></div>
            </div>
            <div class="fwh-incl-card">
                <div class="fwh-incl-icon"><i class="fas fa-terminal"></i></div>
                <div><h4>SSH &amp; WP-CLI</h4><p>Command-line access and WP-CLI for faster site deployment and management.</p></div>
            </div>
            <div class="fwh-incl-card">
                <div class="fwh-incl-icon"><i class="fas fa-key"></i></div>
                <div><h4>SFTP Account Management</h4><p>Create isolated SFTP credentials for secure team and developer access.</p></div>
            </div>
            <div class="fwh-incl-card">
                <div class="fwh-incl-icon"><i class="fab fa-php"></i></div>
                <div><h4>PHP Version Management</h4><p>Switch PHP versions per site anytime for maximum speed and compatibility.</p></div>
            </div>
            <div class="fwh-incl-card">
                <div class="fwh-incl-icon"><i class="fas fa-flask"></i></div>
                <div><h4>Free Safe Staging &amp; 1-Click Cloning</h4><p>Test updates safely in staging and clone sites with one click.</p></div>
            </div>
            <div class="fwh-incl-card">
                <div class="fwh-incl-icon"><i class="fas fa-directions"></i></div>
                <div><h4>Redirects Manager (SEO)</h4><p>Manage 301/302 URL redirects easily to preserve your search rankings.</p></div>
            </div>
            <div class="fwh-incl-card">
                <div class="fwh-incl-icon"><i class="fas fa-clock"></i></div>
                <div><h4>Cron Jobs &amp; Unlimited Collaborators</h4><p>Automate scheduled tasks and invite unlimited team collaborators securely.</p></div>
            </div>
        </div>
    </div>
</section>

{literal}
<script>
function setWhTerm(term, btn) {
    document.querySelectorAll('.fwh-term-btn').forEach(function(b) { b.classList.remove('active'); });
    if (btn) btn.classList.add('active');

    document.querySelectorAll('.fwh-plan-card').forEach(function(card) {
        var pid = card.getAttribute('data-pid');
        var priceEl = card.querySelector('.js-wh-price');
        var cycleEl = card.querySelector('.js-wh-cycle');
        var orderEl = card.querySelector('.js-wh-order');

        if (term === 'annually') {
            priceEl.textContent = card.getAttribute('data-p1');
            cycleEl.textContent = 'per 1 year';
        } else if (term === 'biennially') {
            priceEl.textContent = card.getAttribute('data-p2');
            cycleEl.textContent = 'for 2 years (' + card.getAttribute('data-p2yr') + '/yr)';
        } else {
            priceEl.textContent = card.getAttribute('data-p3');
            cycleEl.textContent = 'for 3 years (' + card.getAttribute('data-p3yr') + '/yr)';
        }
        orderEl.href = '/cart.php?a=add&pid=' + pid + '&billingcycle=' + term;
    });
}
</script>
{/literal}
