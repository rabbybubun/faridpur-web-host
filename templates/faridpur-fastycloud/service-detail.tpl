<style>
.fwh-sd-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
    color: #fff;
    padding: 52px 32px;
    border-radius: 18px;
    margin-bottom: 34px;
    position: relative;
    overflow: hidden;
}
.fwh-sd-badge {
    display: inline-flex; align-items: center; gap: 7px;
    background: rgba(255,255,255,0.14); color: #e2e8f0;
    padding: 6px 14px; border-radius: 20px; font-size: 12.5px; font-weight: 700;
    margin-bottom: 14px;
}
.fwh-sd-hero h1 { font-size: 32px; font-weight: 800; color: #fff; margin: 0 0 12px; }
.fwh-sd-hero p { font-size: 16px; color: #cbd5e1; max-width: 720px; line-height: 1.65; margin: 0 0 24px; }
.fwh-sd-meta { display: flex; flex-wrap: wrap; gap: 18px; margin-bottom: 26px; }
.fwh-sd-meta-item {
    background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.16);
    padding: 10px 18px; border-radius: 12px; font-size: 13.5px; color: #f8fafc;
}
.fwh-sd-meta-item strong { color: #38bdf8; }
.fwh-sd-cta-row { display: flex; flex-wrap: wrap; gap: 12px; }
.fwh-sd-btn {
    display: inline-flex; align-items: center; gap: 8px; padding: 12px 22px; border-radius: 10px;
    font-size: 14.5px; font-weight: 700; text-decoration: none !important; transition: 0.15s;
}
.fwh-sd-btn-primary { background: #22c55e; color: #fff !important; }
.fwh-sd-btn-primary:hover { background: #16a34a; }
.fwh-sd-btn-outline { background: rgba(255,255,255,0.12); color: #fff !important; border: 1px solid rgba(255,255,255,0.3); }
.fwh-sd-btn-outline:hover { background: rgba(255,255,255,0.22); }

.fwh-sd-sec-title { font-size: 22px; font-weight: 800; color: #0f172a; margin: 0 0 18px; }
.fwh-sd-feat-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 18px; margin-bottom: 36px; }
.fwh-sd-feat-card {
    background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px;
    transition: 0.15s;
}
.fwh-sd-feat-card:hover { border-color: #1b5eaf; box-shadow: 0 10px 24px rgba(15,23,42,0.06); }
.fwh-sd-feat-icon {
    width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center;
    justify-content: center; font-size: 18px; margin-bottom: 14px;
}
.fwh-sd-feat-card h3 { font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 6px; }
.fwh-sd-feat-card p { font-size: 13.5px; color: #64748b; line-height: 1.55; margin: 0; }

.fwh-sd-split { display: grid; grid-template-columns: 1.3fr 1fr; gap: 24px; margin-bottom: 36px; }
@media (max-width: 768px) { .fwh-sd-split { grid-template-columns: 1fr; } }
.fwh-sd-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 26px; }
.fwh-sd-list { list-style: none; padding: 0; margin: 0; }
.fwh-sd-list li { display: flex; align-items: flex-start; gap: 10px; font-size: 14px; color: #334155; padding: 8px 0; border-bottom: 1px solid #f1f5f9; }
.fwh-sd-list li:last-child { border-bottom: none; }
.fwh-sd-list i { color: #16a34a; margin-top: 3px; }

.fwh-sd-rel-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 16px; }
.fwh-sd-rel-card {
    background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px;
    text-decoration: none !important; color: inherit; transition: 0.15s; display: block;
}
.fwh-sd-rel-card:hover { border-color: #1b5eaf; transform: translateY(-2px); }
</style>

<div class="fwh-sd-hero">
    <div class="fwh-sd-badge">
        <i class="{$service.icon}"></i> {$service.category}
    </div>
    <h1>{$service.title}</h1>
    <p>{$service.tagline}</p>

    <div class="fwh-sd-meta">
        <div class="fwh-sd-meta-item">Starting From: <strong>{$service.price_from}</strong></div>
        <div class="fwh-sd-meta-item">Delivery Time: <strong>{$service.delivery}</strong></div>
        <div class="fwh-sd-meta-item">Support: <strong>24/7 WhatsApp &amp; Ticket</strong></div>
    </div>

    <div class="fwh-sd-cta-row">
        <a href="https://wa.me/8801796382854?text=Hello,%20I%20want%20to%20order%20{$service.short_title|escape:'url'}" target="_blank" class="fwh-sd-btn fwh-sd-btn-primary">
            <i class="fab fa-whatsapp"></i> Order via WhatsApp
        </a>
        <a href="{$WEB_ROOT}/submitticket.php" class="fwh-sd-btn fwh-sd-btn-outline">
            <i class="fas fa-paper-plane"></i> Request Custom Quote
        </a>
        <a href="{$WEB_ROOT}/services.php" class="fwh-sd-btn fwh-sd-btn-outline">
            <i class="fas fa-th-large"></i> All Services
        </a>
    </div>
</div>

<h2 class="fwh-sd-sec-title">Key Features &amp; Capabilities</h2>
<div class="fwh-sd-feat-grid">
    {foreach $service.features as $feat}
        <div class="fwh-sd-feat-card">
            <div class="fwh-sd-feat-icon" style="background:{$service.bg}; color:{$service.color};">
                <i class="{$feat.icon}"></i>
            </div>
            <h3>{$feat.title}</h3>
            <p>{$feat.desc}</p>
        </div>
    {/foreach}
</div>

<div class="fwh-sd-split">
    <div class="fwh-sd-box">
        <h2 class="fwh-sd-sec-title" style="font-size:19px;">Overview</h2>
        <p style="font-size:14.5px; color:#475569; line-height:1.75; margin-bottom:18px;">{$service.description}</p>
        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:16px; font-size:13.5px; color:#334155;">
            <strong>Need a tailored solution?</strong> Share your requirements on WhatsApp <strong>+880 1796-382854</strong> or open a support ticket and our engineering team will prepare a detailed proposal.
        </div>
    </div>

    <div class="fwh-sd-box">
        <h2 class="fwh-sd-sec-title" style="font-size:19px;">What&apos;s Included</h2>
        <ul class="fwh-sd-list">
            {foreach $service.included as $inc}
                <li><i class="fas fa-check-circle"></i> <span>{$inc}</span></li>
            {/foreach}
        </ul>
    </div>
</div>

<h2 class="fwh-sd-sec-title">Explore Other Services</h2>
<div class="fwh-sd-rel-grid">
    {foreach $relatedServices as $rel}
        <a href="{$WEB_ROOT}/{$rel.url}" class="fwh-sd-rel-card">
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
                <div style="width:36px; height:36px; border-radius:9px; background:{$rel.bg}; color:{$rel.color}; display:flex; align-items:center; justify-content:center;">
                    <i class="{$rel.icon}"></i>
                </div>
                <strong style="font-size:14.5px; color:#0f172a;">{$rel.short_title}</strong>
            </div>
            <p style="font-size:12.5px; color:#64748b; margin:0; line-height:1.45;">{$rel.tagline}</p>
        </a>
    {/foreach}
</div>
