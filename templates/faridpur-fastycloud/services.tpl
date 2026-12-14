<style>
.fwh-svc-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
    color: #fff;
    padding: 54px 0;
    border-radius: 18px;
    margin-bottom: 36px;
    text-align: center;
}
.fwh-svc-hero h1 { font-size: 32px; font-weight: 800; margin-bottom: 10px; color: #fff; }
.fwh-svc-hero p { font-size: 15.5px; color: #cbd5e1; max-width: 680px; margin: 0 auto; }
.fwh-svc-section-title { font-size: 22px; font-weight: 800; color: #0f172a; margin: 32px 0 18px; display: flex; align-items: center; gap: 10px; }
.fwh-svc-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(310px, 1fr)); gap: 20px; margin-bottom: 30px; }
.fwh-svc-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 24px;
    transition: all 0.2s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    scroll-margin-top: 100px;
}
.fwh-svc-card:hover { border-color: #1b5eaf; box-shadow: 0 12px 28px rgba(15,23,42,0.08); transform: translateY(-3px); }
.fwh-svc-icon {
    width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center;
    justify-content: center; font-size: 22px; margin-bottom: 16px;
}
.fwh-svc-card h3 { font-size: 17.5px; font-weight: 800; color: #0f172a; margin: 0 0 8px; }
.fwh-svc-card h3 a { color: #0f172a; text-decoration: none; }
.fwh-svc-card h3 a:hover { color: #1b5eaf; }
.fwh-svc-card p { font-size: 13.5px; color: #64748b; line-height: 1.6; margin: 0 0 18px; }
.fwh-svc-actions { display: flex; gap: 8px; flex-wrap: wrap; }
.fwh-svc-btn {
    display: inline-flex; align-items: center; gap: 6px; padding: 8px 13px; border-radius: 8px;
    font-size: 12.5px; font-weight: 700; text-decoration: none !important; transition: 0.15s;
}
.fwh-svc-btn-primary { background: #1b5eaf; color: #fff !important; }
.fwh-svc-btn-primary:hover { background: #154a8a; }
.fwh-svc-btn-wa { background: #dcfce7; color: #15803d !important; }
.fwh-svc-btn-wa:hover { background: #bbf7d0; }
</style>

<div class="fwh-svc-hero">
    <div class="container">
        <h1>Our Digital &amp; IT Services</h1>
        <p>Complete web development, WHMCS automation, custom software, Bulk SMS, and creative branding solutions tailored for your business.</p>
    </div>
</div>

<h2 class="fwh-svc-section-title"><i class="fas fa-code" style="color:#1b5eaf;"></i> Web Development</h2>
<div class="fwh-svc-grid">
    <div class="fwh-svc-card" id="ecommerce">
        <div>
            <div class="fwh-svc-icon" style="background:#fef3c7; color:#d97706;"><i class="fas fa-shopping-cart"></i></div>
            <h3><a href="{$WEB_ROOT}/ecommerce-website.php">E-Commerce Website</a></h3>
            <p>Complete online store solution with product management, cart, bKash/Nagad/SSLCommerz payment gateway, and order tracking.</p>
        </div>
        <div class="fwh-svc-actions">
            <a href="{$WEB_ROOT}/ecommerce-website.php" class="fwh-svc-btn fwh-svc-btn-primary"><i class="fas fa-arrow-right"></i> View Details</a>
            <a href="https://wa.me/8801796382854?text=Hello,%20I%20am%20interested%20in%20E-Commerce%20Website" target="_blank" class="fwh-svc-btn fwh-svc-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        </div>
    </div>

    <div class="fwh-svc-card" id="landing">
        <div>
            <div class="fwh-svc-icon" style="background:#e0f2fe; color:#0284c7;"><i class="fas fa-laptop-code"></i></div>
            <h3><a href="{$WEB_ROOT}/ecommerce-landing-page.php">Ecommerce Landing Page</a></h3>
            <p>High-converting single-product or campaign landing pages designed for Facebook Ads &amp; instant checkout.</p>
        </div>
        <div class="fwh-svc-actions">
            <a href="{$WEB_ROOT}/ecommerce-landing-page.php" class="fwh-svc-btn fwh-svc-btn-primary"><i class="fas fa-arrow-right"></i> View Details</a>
            <a href="https://wa.me/8801796382854?text=Hello,%20I%20am%20interested%20in%20Ecommerce%20Landing%20Page" target="_blank" class="fwh-svc-btn fwh-svc-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        </div>
    </div>

    <div class="fwh-svc-card" id="newsportal">
        <div>
            <div class="fwh-svc-icon" style="background:#ede9fe; color:#7c3aed;"><i class="fas fa-newspaper"></i></div>
            <h3><a href="{$WEB_ROOT}/news-portal.php">News Portal Website</a></h3>
            <p>Modern Bangla &amp; English news publishing platform with fast loading, SEO schema, reporter roles, and ad placements.</p>
        </div>
        <div class="fwh-svc-actions">
            <a href="{$WEB_ROOT}/news-portal.php" class="fwh-svc-btn fwh-svc-btn-primary"><i class="fas fa-arrow-right"></i> View Details</a>
            <a href="https://wa.me/8801796382854?text=Hello,%20I%20am%20interested%20in%20News%20Portal%20Website" target="_blank" class="fwh-svc-btn fwh-svc-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        </div>
    </div>

    <div class="fwh-svc-card" id="epaper">
        <div>
            <div class="fwh-svc-icon" style="background:#f0fdf4; color:#16a34a;"><i class="fas fa-file-alt"></i></div>
            <h3><a href="{$WEB_ROOT}/news-epaper.php">News Portal E-Paper</a></h3>
            <p>Digital newspaper experience with interactive page mapping, PDF archive, and mobile-friendly reader mode.</p>
        </div>
        <div class="fwh-svc-actions">
            <a href="{$WEB_ROOT}/news-epaper.php" class="fwh-svc-btn fwh-svc-btn-primary"><i class="fas fa-arrow-right"></i> View Details</a>
            <a href="https://wa.me/8801796382854?text=Hello,%20I%20am%20interested%20in%20News%20Portal%20E-Paper" target="_blank" class="fwh-svc-btn fwh-svc-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        </div>
    </div>

    <div class="fwh-svc-card" id="itsite">
        <div>
            <div class="fwh-svc-icon" style="background:#e0f2fe; color:#0369a1;"><i class="fas fa-globe"></i></div>
            <h3><a href="{$WEB_ROOT}/it-website.php">Domain Host &amp; IT Site</a></h3>
            <p>Professional IT business, agency, or web hosting company website with integrated client portal &amp; pricing tables.</p>
        </div>
        <div class="fwh-svc-actions">
            <a href="{$WEB_ROOT}/it-website.php" class="fwh-svc-btn fwh-svc-btn-primary"><i class="fas fa-arrow-right"></i> View Details</a>
            <a href="https://wa.me/8801796382854?text=Hello,%20I%20am%20interested%20in%20Domain%20Host%20%26%20IT%20Site" target="_blank" class="fwh-svc-btn fwh-svc-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        </div>
    </div>

    <div class="fwh-svc-card" id="social">
        <div>
            <div class="fwh-svc-icon" style="background:#fce7f3; color:#db2777;"><i class="fas fa-share-alt"></i></div>
            <h3><a href="{$WEB_ROOT}/social-media-website.php">Social Media Website</a></h3>
            <p>Online radio station, community portal, or social networking platform with user profiles, feeds, and media streaming.</p>
        </div>
        <div class="fwh-svc-actions">
            <a href="{$WEB_ROOT}/social-media-website.php" class="fwh-svc-btn fwh-svc-btn-primary"><i class="fas fa-arrow-right"></i> View Details</a>
            <a href="https://wa.me/8801796382854?text=Hello,%20I%20am%20interested%20in%20Social%20Media%20Website" target="_blank" class="fwh-svc-btn fwh-svc-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        </div>
    </div>

    <div class="fwh-svc-card" id="plugin">
        <div>
            <div class="fwh-svc-icon" style="background:#fee2e2; color:#dc2626;"><i class="fab fa-wordpress"></i></div>
            <h3><a href="{$WEB_ROOT}/wordpress-plugin.php">WordPress Plugin</a></h3>
            <p>Custom WordPress &amp; WooCommerce plugins, payment gateway integrations, and community/networking extensions.</p>
        </div>
        <div class="fwh-svc-actions">
            <a href="{$WEB_ROOT}/wordpress-plugin.php" class="fwh-svc-btn fwh-svc-btn-primary"><i class="fas fa-arrow-right"></i> View Details</a>
            <a href="https://wa.me/8801796382854?text=Hello,%20I%20am%20interested%20in%20WordPress%20Plugin" target="_blank" class="fwh-svc-btn fwh-svc-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        </div>
    </div>
</div>

<h2 class="fwh-svc-section-title"><i class="fas fa-briefcase" style="color:#7c3aed;"></i> Business Solutions</h2>
<div class="fwh-svc-grid">
    <div class="fwh-svc-card" id="bulksms">
        <div>
            <div class="fwh-svc-icon" style="background:#fef3c7; color:#b45309;"><i class="fas fa-sms"></i></div>
            <h3><a href="{$WEB_ROOT}/bulk-sms.php">Bulk SMS</a></h3>
            <p>Masking &amp; non-masking Bulk SMS gateway with API integration, OTP delivery, and complete billing automation.</p>
        </div>
        <div class="fwh-svc-actions">
            <a href="{$WEB_ROOT}/bulk-sms.php" class="fwh-svc-btn fwh-svc-btn-primary"><i class="fas fa-arrow-right"></i> View Details</a>
            <a href="https://wa.me/8801796382854?text=Hello,%20I%20am%20interested%20in%20Bulk%20SMS" target="_blank" class="fwh-svc-btn fwh-svc-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        </div>
    </div>

    <div class="fwh-svc-card" id="whmcs">
        <div>
            <div class="fwh-svc-icon" style="background:#e0f2fe; color:#0284c7;"><i class="fas fa-server"></i></div>
            <h3><a href="{$WEB_ROOT}/whmcs-solution.php">WHMCS Solution</a></h3>
            <p>Complete Web Hosting &amp; Domain Panel setup, custom modules, registrar APIs, bKash/Nagad gateways, and theme customization.</p>
        </div>
        <div class="fwh-svc-actions">
            <a href="{$WEB_ROOT}/whmcs-solution.php" class="fwh-svc-btn fwh-svc-btn-primary"><i class="fas fa-arrow-right"></i> View Details</a>
            <a href="https://wa.me/8801796382854?text=Hello,%20I%20am%20interested%20in%20WHMCS%20Solution" target="_blank" class="fwh-svc-btn fwh-svc-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        </div>
    </div>

    <div class="fwh-svc-card" id="graphics">
        <div>
            <div class="fwh-svc-icon" style="background:#ede9fe; color:#7c3aed;"><i class="fas fa-paint-brush"></i></div>
            <h3><a href="{$WEB_ROOT}/graphics-design.php">Graphics Design</a></h3>
            <p>Creative branding, logo design, social media banners, UI/UX mockups, and promotional visuals for your brand.</p>
        </div>
        <div class="fwh-svc-actions">
            <a href="{$WEB_ROOT}/graphics-design.php" class="fwh-svc-btn fwh-svc-btn-primary"><i class="fas fa-arrow-right"></i> View Details</a>
            <a href="https://wa.me/8801796382854?text=Hello,%20I%20am%20interested%20in%20Graphics%20Design" target="_blank" class="fwh-svc-btn fwh-svc-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        </div>
    </div>

    <div class="fwh-svc-card" id="software">
        <div>
            <div class="fwh-svc-icon" style="background:#f0fdf4; color:#059669;"><i class="fas fa-code"></i></div>
            <h3><a href="{$WEB_ROOT}/software-development.php">Software</a></h3>
            <p>Custom software, POS, inventory, school/hospital management, and tailored business automation solutions.</p>
        </div>
        <div class="fwh-svc-actions">
            <a href="{$WEB_ROOT}/software-development.php" class="fwh-svc-btn fwh-svc-btn-primary"><i class="fas fa-arrow-right"></i> View Details</a>
            <a href="https://wa.me/8801796382854?text=Hello,%20I%20am%20interested%20in%20Custom%20Software" target="_blank" class="fwh-svc-btn fwh-svc-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        </div>
    </div>
</div>
