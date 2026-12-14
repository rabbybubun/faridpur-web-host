<?php
/**
 * Faridpur Theme Manager - Lagom Style WHMCS Admin Options Module
 * Visual customization for Faridpur Web Host's FastyCloud template
 * Author: Faridpur Web Host (https://www.faridpurwebhost.com)
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use Illuminate\Database\Capsule\Manager as Capsule;

function faridpur_theme_manager_config()
{
    return [
        'name' => 'Faridpur Theme Manager',
        'description' => 'Lagom-style Theme & Branding Manager for Faridpur FastyCloud WHMCS Theme. Customize colors, upload logos & favicon, WhatsApp chat, and cPanel hosting plans.',
        'version' => '1.1.0',
        'author' => 'Faridpur Web Host',
        'fields' => []
    ];
}

function faridpur_theme_manager_activate()
{
    try {
        if (!Capsule::schema()->hasTable('mod_faridpur_theme_settings')) {
            Capsule::schema()->create('mod_faridpur_theme_settings', function ($table) {
                $table->string('setting', 128)->primary();
                $table->mediumText('value')->nullable();
            });

            // Default initial seed values
            $defaults = [
                'primary_color' => '#1b5eaf',
                'accent_color' => '#00d084',
                'header_dark_color' => '#0a254a',
                'logo_url' => '',
                'logo_white_url' => '',
                'favicon_url' => '',
                'show_topbar' => '1',
                'topbar_badge' => 'High-Speed Cloud Network',
                'whatsapp_number' => '+880 1796-382854',
                'whatsapp_msg' => 'Hello Faridpur Web Host, I need help with hosting',
                'show_whatsapp' => '1',
                'support_email' => 'support@faridpurwebhost.com',
                'facebook_url' => 'https://www.facebook.com/FaridpurWebHost',
                'hero_badge' => 'Ultra-Fast Global NVMe Cloud Network',
                'hero_title' => 'Supercharge Your Web Presence with Ultra-Fast Cloud Hosting',
                'hero_subtitle' => 'Experience up to 10x faster page loading with pure NVMe SSDs, LiteSpeed Web Server, automated daily backups, and dedicated 24/7 WhatsApp engineering support from Faridpur Web Host.',
                'hero_btn1_text' => 'View Hosting Plans',
                'hero_btn1_url' => '#pricing-plans',
                'hero_btn2_text' => 'Search Domain',
                'hero_btn2_url' => '#domain-search',
                'show_domain_search' => '1',
                'domain_search_title' => 'Find and Secure Your Ideal Domain Name',
                'domain_search_desc' => 'Search your brand name today. Free DNS management, email forwarding, and privacy protection included.',
                'annual_discount_badge' => 'Save 20%',
                'starter_pid' => '1',
                'pro_pid' => '2',
                'biz_pid' => '3',
                'show_bkash' => '1',
                'show_nagad' => '1',
                'show_rocket' => '1',
                'show_upay' => '1',
                'show_bank' => '1',
                'footer_bio' => 'Faridpur Web Host delivers next-generation cloud infrastructure, ultra-fast NVMe storage, LiteSpeed Web Server, and dependable 24/7 engineering support for personal, business, and enterprise websites in Bangladesh & globally.',
                'office_address' => 'Faridpur, Dhaka, Bangladesh',
                'office_hours' => '24/7 Technical Support Available',
                'copyright_text' => '',
                'custom_css' => '',
                'custom_header_code' => '',
                'custom_footer_code' => '',
                // SEO Options
                'seo_title' => 'Faridpur Web Host - Best & Ultra-Fast NVMe Cloud Hosting in Bangladesh',
                'seo_meta_desc' => 'Faridpur Web Host provides ultra-fast NVMe cloud hosting, cPanel web hosting, domain registration, and 24/7 dedicated support in Bangladesh.',
                'seo_keywords' => 'web hosting bangladesh, cpanel hosting, nvme ssd hosting, faridpur web host, domain registration bd, cheap web hosting bd',
                'seo_robots' => 'index, follow',
                'seo_og_image' => '',
                'seo_twitter_handle' => '@FaridpurWebHost',
                'google_search_console' => '',
                'google_analytics_id' => '',
                'fb_pixel_id' => ''
            ];

            foreach ($defaults as $k => $v) {
                Capsule::table('mod_faridpur_theme_settings')->insert([
                    'setting' => $k,
                    'value' => $v
                ]);
            }
        }
        return ['status' => 'success', 'description' => 'Faridpur Theme Manager activated successfully!'];
    } catch (\Exception $e) {
        return ['status' => 'error', 'description' => 'Could not activate module: ' . $e->getMessage()];
    }
}

function faridpur_theme_manager_deactivate()
{
    return ['status' => 'success', 'description' => 'Faridpur Theme Manager deactivated successfully.'];
}

function faridpur_theme_manager_output($vars)
{
    $modulelink = $vars['modulelink'];
    $message = '';

    // Handle CSV Export of Chatbot Leads
    if (isset($_GET['subaction']) && $_GET['subaction'] === 'export_leads') {
        while (ob_get_level()) { @ob_end_clean(); }
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="chatbot_leads_' . date('Y-m-d_His') . '.csv"');
        $out = fopen('php://output', 'w');
        // UTF-8 BOM for Excel compatibility
        fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
        fputcsv($out, ['ID', 'Date & Time', 'Visitor Name', 'Email Address', 'Phone Number', 'Initial Inquiry', 'IP Address']);
        try {
            if (Capsule::schema()->hasTable('mod_chatbot_leads')) {
                $leads = Capsule::table('mod_chatbot_leads')->orderBy('id', 'desc')->get();
                foreach ($leads as $l) {
                    fputcsv($out, [
                        $l->id,
                        $l->created_at,
                        $l->name,
                        $l->email,
                        $l->phone,
                        $l->initial_query,
                        $l->ip_address
                    ]);
                }
            }
        } catch (\Exception $e) {}
        fclose($out);
        exit;
    }

    // Handle Delete Single Lead
    if (isset($_POST['subaction']) && $_POST['subaction'] === 'delete_lead') {
        check_token("WHMCS.admin.default");
        $leadId = (int)$_POST['lead_id'];
        if ($leadId > 0) {
            try {
                Capsule::table('mod_chatbot_leads')->where('id', $leadId)->delete();
                $message = '<div class="alert alert-success" style="border-radius:6px; font-weight:600;"><i class="fas fa-check-circle"></i> Chatbot lead #' . $leadId . ' deleted successfully.</div>';
            } catch (\Exception $e) {
                $message = '<div class="alert alert-danger">Error deleting lead: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
        }
    }

    // Handle Clear All Leads
    if (isset($_POST['subaction']) && $_POST['subaction'] === 'clear_all_leads') {
        check_token("WHMCS.admin.default");
        try {
            Capsule::table('mod_chatbot_leads')->truncate();
            $message = '<div class="alert alert-success" style="border-radius:6px; font-weight:600;"><i class="fas fa-check-circle"></i> All chatbot leads cleared successfully.</div>';
        } catch (\Exception $e) {
            $message = '<div class="alert alert-danger">Error clearing leads: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
    }

    // Query Leads Data for Admin Dashboard
    $leadCount = 0;
    $allLeads = collect();
    $phoneLeadCount = 0;
    $emailLeadCount = 0;
    $latestLeadDate = 'None yet';
    try {
        if (Capsule::schema()->hasTable('mod_chatbot_leads')) {
            $leadCount = Capsule::table('mod_chatbot_leads')->count();
            $allLeads = Capsule::table('mod_chatbot_leads')->orderBy('id', 'desc')->limit(500)->get();
            if ($leadCount > 0) {
                $phoneLeadCount = Capsule::table('mod_chatbot_leads')->whereNotNull('phone')->where('phone', '!=', '')->count();
                $emailLeadCount = Capsule::table('mod_chatbot_leads')->whereNotNull('email')->where('email', '!=', '')->count();
                $first = $allLeads->first();
                if ($first && !empty($first->created_at)) {
                    $latestLeadDate = date('M d, Y', strtotime($first->created_at));
                }
            }
        }
    } catch (\Exception $e) {}

    // Handle Save Post
    if (isset($_POST['action']) && $_POST['action'] === 'save_settings') {
        check_token("WHMCS.admin.default");

        // Handle File Uploads (Logo, White Logo, Favicon)
        $uploadBaseDir = defined('ROOTDIR') ? ROOTDIR : dirname(dirname(dirname(__DIR__)));
        $uploadRelPath = 'templates/faridpur-fastycloud/img/uploads/';
        $uploadTargetDir = rtrim($uploadBaseDir, '/\\') . '/' . $uploadRelPath;
        if (!is_dir($uploadTargetDir)) {
            @mkdir($uploadTargetDir, 0755, true);
        }

        $uploadMap = [
            'logo_file' => ['setting' => 'logo_url', 'prefix' => 'logo'],
            'logo_white_file' => ['setting' => 'logo_white_url', 'prefix' => 'logo_white'],
            'favicon_file' => ['setting' => 'favicon_url', 'prefix' => 'favicon'],
            'seo_og_image_file' => ['setting' => 'seo_og_image', 'prefix' => 'og_image']
        ];

        $allowedExts = ['png', 'jpg', 'jpeg', 'svg', 'webp', 'gif', 'ico'];

        foreach ($uploadMap as $inputName => $meta) {
            if (isset($_FILES[$inputName]) && !empty($_FILES[$inputName]['name']) && $_FILES[$inputName]['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES[$inputName]['name'], PATHINFO_EXTENSION));
                if (in_array($ext, $allowedExts)) {
                    $filename = $meta['prefix'] . '_' . time() . '.' . $ext;
                    $destPath = $uploadTargetDir . $filename;
                    if (@move_uploaded_file($_FILES[$inputName]['tmp_name'], $destPath)) {
                        $webUrl = $uploadRelPath . $filename;
                        Capsule::table('mod_faridpur_theme_settings')->updateOrInsert(
                            ['setting' => $meta['setting']],
                            ['value' => $webUrl]
                        );
                    }
                }
            }
        }

        $fieldsToSave = [
            'primary_color', 'accent_color', 'header_dark_color',
            'show_topbar', 'topbar_badge', 'whatsapp_number', 'whatsapp_msg', 'show_whatsapp',
            'support_email', 'facebook_url', 'twitter_url', 'youtube_url', 'instagram_url',
            'hero_badge', 'hero_title', 'hero_subtitle',
            'hero_btn1_text', 'hero_btn1_url', 'hero_btn2_text', 'hero_btn2_url',
            'show_domain_search', 'domain_search_title', 'domain_search_desc',
            'annual_discount_badge', 'starter_pid', 'pro_pid', 'biz_pid',
            'show_bkash', 'show_nagad', 'show_rocket', 'show_upay', 'show_bank',
            'footer_bio', 'office_address', 'office_hours', 'copyright_text',
            'custom_css', 'custom_header_code', 'custom_footer_code',
            // SEO & Webmaster Options
            'seo_title', 'seo_meta_desc', 'seo_keywords', 'seo_robots',
            'seo_twitter_handle', 'google_search_console', 'google_analytics_id', 'fb_pixel_id'
        ];

        // Save optional manual URL inputs if no file was uploaded
        if (empty($_FILES['logo_file']['name']) && isset($_POST['logo_url'])) {
            $fieldsToSave[] = 'logo_url';
        }
        if (empty($_FILES['logo_white_file']['name']) && isset($_POST['logo_white_url'])) {
            $fieldsToSave[] = 'logo_white_url';
        }
        if (empty($_FILES['favicon_file']['name']) && isset($_POST['favicon_url'])) {
            $fieldsToSave[] = 'favicon_url';
        }
        if (empty($_FILES['seo_og_image_file']['name']) && isset($_POST['seo_og_image'])) {
            $fieldsToSave[] = 'seo_og_image';
        }

        foreach ($fieldsToSave as $field) {
            $val = isset($_POST[$field]) ? $_POST[$field] : '';
            Capsule::table('mod_faridpur_theme_settings')->updateOrInsert(
                ['setting' => $field],
                ['value' => $val]
            );
        }

        $message = '<div class="alert alert-success" style="border-radius:6px; font-weight:600;"><i class="fas fa-check-circle"></i> Theme settings and assets have been saved successfully! Client Area is updated instantly.</div>';
    }

    // Retrieve current settings
    $settings = [];
    try {
        $rows = Capsule::table('mod_faridpur_theme_settings')->get();
        foreach ($rows as $r) {
            $settings[$r->setting] = $r->value;
        }
    } catch (\Exception $e) {}

    // Helper for value retrieval
    $get = function($key, $default = '') use ($settings) {
        return isset($settings[$key]) ? htmlspecialchars($settings[$key]) : $default;
    };
    $getRaw = function($key, $default = '') use ($settings) {
        return isset($settings[$key]) ? $settings[$key] : $default;
    };
    ?>

    <style>
        .lagom-admin-card {
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            border: 1px solid #e2e8f0;
            margin-bottom: 25px;
            overflow: hidden;
        }
        .lagom-admin-header {
            background: linear-gradient(135deg, #1b5eaf 0%, #0c3366 100%);
            color: #ffffff;
            padding: 24px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .lagom-admin-nav {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 20px;
        }
        .lagom-admin-nav .nav-tabs {
            border-bottom: none;
        }
        .lagom-admin-nav .nav-tabs > li > a {
            font-weight: 600;
            color: #475569;
            border: none;
            padding: 16px 20px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-bottom: 3px solid transparent;
            transition: all 0.2s;
        }
        .lagom-admin-nav .nav-tabs > li.active > a,
        .lagom-admin-nav .nav-tabs > li > a:hover {
            color: #1b5eaf;
            background: transparent;
            border-bottom: 3px solid #1b5eaf;
        }
        .lagom-tab-pane {
            padding: 30px;
        }
        .lagom-form-group {
            margin-bottom: 20px;
        }
        .lagom-form-group label {
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
            display: block;
            font-size: 13px;
        }
        .lagom-form-desc {
            font-size: 12px;
            color: #64748b;
            margin-top: 4px;
        }
        .lagom-color-picker-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .lagom-color-picker-wrap input[type="color"] {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            width: 45px;
            height: 38px;
            padding: 2px;
            cursor: pointer;
        }
        .btn-lagom-save {
            background: #00d084;
            color: #0c3366;
            font-weight: 800;
            font-size: 15px;
            padding: 12px 32px;
            border-radius: 30px;
            border: none;
            box-shadow: 0 4px 14px rgba(0, 208, 132, 0.4);
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-lagom-save:hover {
            background: #10e094;
            transform: translateY(-2px);
        }
        .palette-btn {
            border: 1px solid #cbd5e1;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            background: #f8fafc;
            font-size: 12px;
            font-weight: 700;
            margin-right: 8px;
            margin-bottom: 8px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .palette-btn:hover {
            background: #e2e8f0;
        }
        .upload-preview-box {
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            margin-bottom: 8px;
        }
    </style>

    <div class="lagom-admin-card">
        <!-- Admin Header -->
        <div class="lagom-admin-header">
            <div>
                <h2 style="margin: 0; font-weight: 800; font-size: 22px; color: #ffffff;">
                    <i class="fas fa-sliders-h"></i> Faridpur Theme Manager
                </h2>
                <p style="margin: 4px 0 0; font-size: 13px; color: #e2e8f0;">
                    Lagom-style visual customizer for Faridpur Web Host's FastyCloud template.
                </p>
            </div>
            <div>
                <a href="../index.php" target="_blank" class="btn btn-sm btn-light font-weight-bold" style="border-radius: 20px;">
                    <i class="fas fa-external-link-alt"></i> View Client Area
                </a>
            </div>
        </div>

        <?= $message ?>

        <!-- Form Start -->
        <form method="post" action="<?= $modulelink ?>" enctype="multipart/form-data">
            <input type="hidden" name="action" value="save_settings" />
            <?= generate_token("WHMCS.admin.default") ?>

            <!-- Navigation Tabs -->
            <div class="lagom-admin-nav">
                <ul class="nav nav-tabs" role="tablist">
                    <li role="presentation" class="active">
                        <a href="#tab-styles" aria-controls="tab-styles" role="tab" data-toggle="tab">
                            <i class="fas fa-palette"></i> Branding &amp; Colors
                        </a>
                    </li>
                    <li role="presentation">
                        <a href="#tab-hero" aria-controls="tab-hero" role="tab" data-toggle="tab">
                            <i class="fas fa-home"></i> Hero &amp; Domains
                        </a>
                    </li>
                    <li role="presentation">
                        <a href="#tab-whatsapp" aria-controls="tab-whatsapp" role="tab" data-toggle="tab">
                            <i class="fab fa-whatsapp text-success"></i> WhatsApp &amp; Support
                        </a>
                    </li>
                    <li role="presentation">
                        <a href="#tab-pricing" aria-controls="tab-pricing" role="tab" data-toggle="tab">
                            <i class="fas fa-tags"></i> Hosting Plans (PIDs)
                        </a>
                    </li>
                    <li role="presentation">
                        <a href="#tab-footer" aria-controls="tab-footer" role="tab" data-toggle="tab">
                            <i class="fas fa-credit-card"></i> Bangladeshi Payments &amp; Footer
                        </a>
                    </li>
                    <li role="presentation">
                        <a href="#tab-code" aria-controls="tab-code" role="tab" data-toggle="tab">
                            <i class="fas fa-code"></i> Custom CSS/JS
                        </a>
                    </li>
                    <li role="presentation">
                        <a href="#tab-seo" aria-controls="tab-seo" role="tab" data-toggle="tab">
                            <i class="fas fa-search"></i> SEO Options
                        </a>
                    </li>
                    <li role="presentation" id="nav-tab-leads">
                        <a href="#tab-leads" aria-controls="tab-leads" role="tab" data-toggle="tab">
                            <i class="fas fa-robot text-info"></i> Chatbot Leads <span class="badge" style="background:#1b5eaf; color:#fff; font-size:11px; margin-left:4px;"><?= $leadCount ?></span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Tab Content -->
            <div class="tab-content">
                <!-- Tab 1: Styles, Colors & File Uploads -->
                <div role="tabpanel" class="tab-pane active lagom-tab-pane" id="tab-styles">
                    <h4 class="font-weight-bold mb-3"><i class="fas fa-paint-roller text-primary"></i> Color Palette &amp; Brand Assets</h4>
                    <p class="text-muted" style="font-size: 13px;">Upload your website logo and favicon directly from your computer, or customize your brand colors.</p>
                    
                    <!-- Color Presets -->
                    <div class="mb-4">
                        <label class="font-weight-bold">Color Schemes (Click to apply):</label><br />
                        <button type="button" class="palette-btn" onclick="applyPalette('#1b5eaf', '#00d084', '#0a254a')">
                            <span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#1b5eaf;"></span> Fasty Navy (Default)
                        </button>
                        <button type="button" class="palette-btn" onclick="applyPalette('#4f46e5', '#06b6d4', '#1e1b4b')">
                            <span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#4f46e5;"></span> Royal Indigo
                        </button>
                        <button type="button" class="palette-btn" onclick="applyPalette('#059669', '#34d399', '#064e3b')">
                            <span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#059669;"></span> Emerald Green
                        </button>
                        <button type="button" class="palette-btn" onclick="applyPalette('#0284c7', '#38bdf8', '#082f49')">
                            <span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#0284c7;"></span> Ocean Blue
                        </button>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="lagom-form-group">
                                <label for="primary_color">Primary Brand Color</label>
                                <div class="lagom-color-picker-wrap">
                                    <input type="color" id="primary_color_picker" value="<?= $get('primary_color', '#1b5eaf') ?>" onchange="document.getElementById('primary_color').value = this.value;" />
                                    <input type="text" class="form-control" name="primary_color" id="primary_color" value="<?= $get('primary_color', '#1b5eaf') ?>" onkeyup="document.getElementById('primary_color_picker').value = this.value;" />
                                </div>
                                <div class="lagom-form-desc">Used for primary buttons, active links &amp; headers.</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="lagom-form-group">
                                <label for="accent_color">Accent Color</label>
                                <div class="lagom-color-picker-wrap">
                                    <input type="color" id="accent_color_picker" value="<?= $get('accent_color', '#00d084') ?>" onchange="document.getElementById('accent_color').value = this.value;" />
                                    <input type="text" class="form-control" name="accent_color" id="accent_color" value="<?= $get('accent_color', '#00d084') ?>" onkeyup="document.getElementById('accent_color_picker').value = this.value;" />
                                </div>
                                <div class="lagom-form-desc">Used for badges, popular ribbons &amp; highlights.</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="lagom-form-group">
                                <label for="header_dark_color">Topbar &amp; Deep Navy Color</label>
                                <div class="lagom-color-picker-wrap">
                                    <input type="color" id="header_dark_color_picker" value="<?= $get('header_dark_color', '#0a254a') ?>" onchange="document.getElementById('header_dark_color').value = this.value;" />
                                    <input type="text" class="form-control" name="header_dark_color" id="header_dark_color" value="<?= $get('header_dark_color', '#0a254a') ?>" onkeyup="document.getElementById('header_dark_color_picker').value = this.value;" />
                                </div>
                                <div class="lagom-form-desc">Deep background color for topbar and hero gradient.</div>
                            </div>
                        </div>
                    </div>

                    <hr />

                    <!-- File Uploads: Logo, White Logo, Favicon -->
                    <h5 class="font-weight-bold mb-3"><i class="fas fa-cloud-upload-alt text-primary"></i> Upload Logo &amp; Favicon</h5>
                    <div class="row">
                        <!-- Main Logo -->
                        <div class="col-md-4">
                            <div class="lagom-form-group">
                                <label for="logo_file"><i class="fas fa-image text-primary"></i> Main Logo (Light Background)</label>
                                <?php if (!empty($settings['logo_url'])): ?>
                                    <div class="upload-preview-box">
                                        <img src="../<?= htmlspecialchars($settings['logo_url']) ?>" style="max-height: 40px; max-width: 100%; object-fit: contain;" alt="Current Logo" />
                                        <div style="font-size: 11px; color: #64748b; margin-top: 4px;">Active: <?= htmlspecialchars($settings['logo_url']) ?></div>
                                    </div>
                                <?php endif; ?>
                                <label style="font-size: 12px; font-weight: normal; color: #475569;">Choose Image File (.png, .svg, .jpg):</label>
                                <input type="file" name="logo_file" id="logo_file" class="form-control" accept=".png,.jpg,.jpeg,.svg,.webp,.gif" style="height: auto; padding: 6px;" />
                                <div style="margin-top: 6px;">
                                    <label style="font-size: 11px; font-weight: normal; color: #64748b;">Or Custom URL:</label>
                                    <input type="text" class="form-control" name="logo_url" id="logo_url" value="<?= $get('logo_url') ?>" placeholder="templates/faridpur-fastycloud/img/logo.svg" />
                                </div>
                            </div>
                        </div>

                        <!-- White Logo -->
                        <div class="col-md-4">
                            <div class="lagom-form-group">
                                <label for="logo_white_file"><i class="fas fa-image text-info"></i> White Logo (Dark Footer)</label>
                                <?php if (!empty($settings['logo_white_url'])): ?>
                                    <div class="upload-preview-box" style="background: #0a254a;">
                                        <img src="../<?= htmlspecialchars($settings['logo_white_url']) ?>" style="max-height: 40px; max-width: 100%; object-fit: contain;" alt="Current White Logo" />
                                        <div style="font-size: 11px; color: #cbd5e1; margin-top: 4px;">Active: <?= htmlspecialchars($settings['logo_white_url']) ?></div>
                                    </div>
                                <?php endif; ?>
                                <label style="font-size: 12px; font-weight: normal; color: #475569;">Choose White Logo File:</label>
                                <input type="file" name="logo_white_file" id="logo_white_file" class="form-control" accept=".png,.jpg,.jpeg,.svg,.webp,.gif" style="height: auto; padding: 6px;" />
                                <div style="margin-top: 6px;">
                                    <label style="font-size: 11px; font-weight: normal; color: #64748b;">Or Custom URL:</label>
                                    <input type="text" class="form-control" name="logo_white_url" id="logo_white_url" value="<?= $get('logo_white_url') ?>" placeholder="templates/faridpur-fastycloud/img/logo-white.svg" />
                                </div>
                            </div>
                        </div>

                        <!-- Favicon -->
                        <div class="col-md-4">
                            <div class="lagom-form-group">
                                <label for="favicon_file"><i class="fas fa-star text-warning"></i> Website Favicon</label>
                                <?php if (!empty($settings['favicon_url'])): ?>
                                    <div class="upload-preview-box">
                                        <img src="../<?= htmlspecialchars($settings['favicon_url']) ?>" style="max-height: 32px; max-width: 32px; object-fit: contain;" alt="Current Favicon" />
                                        <div style="font-size: 11px; color: #64748b; margin-top: 4px;">Active: <?= htmlspecialchars($settings['favicon_url']) ?></div>
                                    </div>
                                <?php endif; ?>
                                <label style="font-size: 12px; font-weight: normal; color: #475569;">Choose Favicon File (.ico, .png, .svg):</label>
                                <input type="file" name="favicon_file" id="favicon_file" class="form-control" accept=".ico,.png,.svg,.webp" style="height: auto; padding: 6px;" />
                                <div style="margin-top: 6px;">
                                    <label style="font-size: 11px; font-weight: normal; color: #64748b;">Or Custom URL:</label>
                                    <input type="text" class="form-control" name="favicon_url" id="favicon_url" value="<?= $get('favicon_url') ?>" placeholder="templates/faridpur-fastycloud/img/favicon.ico" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr />

                    <div class="row">
                        <div class="col-md-6">
                            <div class="lagom-form-group">
                                <label for="show_topbar">Show Top Utility Bar</label>
                                <select class="form-control" name="show_topbar" id="show_topbar">
                                    <option value="1" <?= $get('show_topbar', '1') == '1' ? 'selected' : '' ?>>Enabled</option>
                                    <option value="0" <?= $get('show_topbar') == '0' ? 'selected' : '' ?>>Disabled</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="lagom-form-group">
                                <label for="topbar_badge">Topbar Badge Text</label>
                                <input type="text" class="form-control" name="topbar_badge" id="topbar_badge" value="<?= $get('topbar_badge', 'High-Speed Cloud Network') ?>" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab 2: Hero & Homepage -->
                <div role="tabpanel" class="tab-pane lagom-tab-pane" id="tab-hero">
                    <h4 class="font-weight-bold mb-3"><i class="fas fa-bullhorn text-primary"></i> Hero Banner &amp; Domain Search Controls</h4>
                    
                    <div class="lagom-form-group">
                        <label for="hero_badge">Hero Top Pulsing Badge</label>
                        <input type="text" class="form-control" name="hero_badge" id="hero_badge" value="<?= $get('hero_badge', 'Ultra-Fast Global NVMe Cloud Network') ?>" />
                    </div>

                    <div class="lagom-form-group">
                        <label for="hero_title">Hero Main Headline</label>
                        <input type="text" class="form-control" name="hero_title" id="hero_title" value="<?= $get('hero_title') ?>" placeholder="Supercharge Your Web Presence with Ultra-Fast Cloud Hosting" />
                    </div>

                    <div class="lagom-form-group">
                        <label for="hero_subtitle">Hero Subtitle Description</label>
                        <textarea class="form-control" name="hero_subtitle" id="hero_subtitle" rows="3"><?= $get('hero_subtitle') ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="lagom-form-group">
                                <label for="hero_btn1_text">Primary Button Text</label>
                                <input type="text" class="form-control" name="hero_btn1_text" id="hero_btn1_text" value="<?= $get('hero_btn1_text', 'View Hosting Plans') ?>" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="lagom-form-group">
                                <label for="hero_btn1_url">Primary Button URL</label>
                                <input type="text" class="form-control" name="hero_btn1_url" id="hero_btn1_url" value="<?= $get('hero_btn1_url', '#pricing-plans') ?>" />
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="lagom-form-group">
                                <label for="hero_btn2_text">Secondary Button Text</label>
                                <input type="text" class="form-control" name="hero_btn2_text" id="hero_btn2_text" value="<?= $get('hero_btn2_text', 'Search Domain') ?>" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="lagom-form-group">
                                <label for="hero_btn2_url">Secondary Button URL</label>
                                <input type="text" class="form-control" name="hero_btn2_url" id="hero_btn2_url" value="<?= $get('hero_btn2_url', '#domain-search') ?>" />
                            </div>
                        </div>
                    </div>

                    <hr />

                    <h5 class="font-weight-bold mb-3"><i class="fas fa-search text-primary"></i> Domain Search &amp; Dynamic Pricing</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="lagom-form-group">
                                <label for="show_domain_search">Show Floating Domain Search Box</label>
                                <select class="form-control" name="show_domain_search" id="show_domain_search">
                                    <option value="1" <?= $get('show_domain_search', '1') == '1' ? 'selected' : '' ?>>Enabled</option>
                                    <option value="0" <?= $get('show_domain_search') == '0' ? 'selected' : '' ?>>Disabled</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="lagom-form-group">
                                <label for="domain_search_title">Domain Box Headline</label>
                                <input type="text" class="form-control" name="domain_search_title" id="domain_search_title" value="<?= $get('domain_search_title', 'Find and Secure Your Ideal Domain Name') ?>" />
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info" style="background: #e0f2fe; border: 1px solid #7dd3fc; color: #0369a1; border-radius: 8px; margin-top: 15px; padding: 16px;">
                        <i class="fas fa-check-circle" style="font-size: 20px; margin-right: 8px; vertical-align: middle;"></i>
                        <strong>Real-Time Dynamic Domain Pricing Active:</strong> TLD pricing badges (.com, .net, .org, .xyz, .com.bd) are automatically fetched from WHMCS database tables (<code>tbldomainpricing</code> &amp; <code>tblpricing</code>) matching the client's selected active currency (BDT / USD). No manual pricing inputs needed!
                    </div>
                </div>

                <!-- Tab 3: WhatsApp & Support -->
                <div role="tabpanel" class="tab-pane lagom-tab-pane" id="tab-whatsapp">
                    <h4 class="font-weight-bold mb-3"><i class="fab fa-whatsapp text-success"></i> WhatsApp Live Chat &amp; Contact</h4>
                    <p class="text-muted" style="font-size: 13px;">Manage your floating WhatsApp button, customer support email, and office details.</p>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="lagom-form-group">
                                <label for="show_whatsapp">Floating WhatsApp Button</label>
                                <select class="form-control" name="show_whatsapp" id="show_whatsapp">
                                    <option value="1" <?= $get('show_whatsapp', '1') == '1' ? 'selected' : '' ?>>Enabled</option>
                                    <option value="0" <?= $get('show_whatsapp') == '0' ? 'selected' : '' ?>>Disabled</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="lagom-form-group">
                                <label for="whatsapp_number">WhatsApp Phone Number</label>
                                <input type="text" class="form-control" name="whatsapp_number" id="whatsapp_number" value="<?= $get('whatsapp_number', '+880 1796-382854') ?>" />
                                <div class="lagom-form-desc">Include country code (e.g. +880 1796-382854).</div>
                            </div>
                        </div>
                    </div>

                    <div class="lagom-form-group">
                        <label for="whatsapp_msg">Default WhatsApp Chat Message</label>
                        <input type="text" class="form-control" name="whatsapp_msg" id="whatsapp_msg" value="<?= $get('whatsapp_msg', 'Hello Faridpur Web Host, I need help with hosting') ?>" />
                    </div>

                    <hr />

                    <div class="row">
                        <div class="col-md-6">
                            <div class="lagom-form-group">
                                <label for="support_email">Customer Support Email</label>
                                <input type="email" class="form-control" name="support_email" id="support_email" value="<?= $get('support_email', 'support@faridpurwebhost.com') ?>" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="lagom-form-group">
                                <label for="facebook_url">Facebook Page URL</label>
                                <input type="text" class="form-control" name="facebook_url" id="facebook_url" value="<?= $get('facebook_url', 'https://www.facebook.com/FaridpurWebHost') ?>" />
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="lagom-form-group">
                                <label for="office_address">Office Address</label>
                                <input type="text" class="form-control" name="office_address" id="office_address" value="<?= $get('office_address', 'Faridpur, Dhaka, Bangladesh') ?>" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="lagom-form-group">
                                <label for="office_hours">Support / Office Hours</label>
                                <input type="text" class="form-control" name="office_hours" id="office_hours" value="<?= $get('office_hours', '24/7 Technical Support Available') ?>" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab 4: cPanel Hosting Plans & PIDs -->
                <div role="tabpanel" class="tab-pane lagom-tab-pane" id="tab-pricing">
                    <h4 class="font-weight-bold mb-3"><i class="fab fa-cpanel text-primary"></i> cPanel Web Hosting Products Mapping</h4>
                    <p class="text-muted" style="font-size: 13px;">Map your WHMCS product IDs (PIDs) to homepage order buttons. When clients click "Order Now", they will be directed directly to configure that hosting package.</p>

                    <div class="lagom-form-group">
                        <label for="annual_discount_badge">Annual Discount Badge Label</label>
                        <input type="text" class="form-control" name="annual_discount_badge" id="annual_discount_badge" value="<?= $get('annual_discount_badge', 'Save 20%') ?>" />
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="lagom-form-group">
                                <label for="starter_pid">Starter Cloud Plan (PID)</label>
                                <input type="number" class="form-control" name="starter_pid" id="starter_pid" value="<?= $get('starter_pid', '1') ?>" />
                                <div class="lagom-form-desc">Product ID from Setup > Products/Services</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="lagom-form-group">
                                <label for="pro_pid">Professional Cloud Plan (PID)</label>
                                <input type="number" class="form-control" name="pro_pid" id="pro_pid" value="<?= $get('pro_pid', '2') ?>" />
                                <div class="lagom-form-desc">Most Popular plan ID</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="lagom-form-group">
                                <label for="biz_pid">Business Cloud Plan (PID)</label>
                                <input type="number" class="form-control" name="biz_pid" id="biz_pid" value="<?= $get('biz_pid', '3') ?>" />
                                <div class="lagom-form-desc">High-tier plan ID</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab 5: Payments & Footer -->
                <div role="tabpanel" class="tab-pane lagom-tab-pane" id="tab-footer">
                    <h4 class="font-weight-bold mb-3"><i class="fas fa-money-check-alt text-primary"></i> Bangladeshi Local Payment Badges &amp; Footer</h4>

                    <div class="lagom-form-group">
                        <label>Accepted Bangladeshi Local Payment Methods (Show / Hide):</label>
                        <div class="row">
                            <div class="col-md-2">
                                <label><input type="checkbox" name="show_bkash" value="1" <?= $get('show_bkash', '1') == '1' ? 'checked' : '' ?> /> bKash</label>
                            </div>
                            <div class="col-md-2">
                                <label><input type="checkbox" name="show_nagad" value="1" <?= $get('show_nagad', '1') == '1' ? 'checked' : '' ?> /> Nagad</label>
                            </div>
                            <div class="col-md-2">
                                <label><input type="checkbox" name="show_rocket" value="1" <?= $get('show_rocket', '1') == '1' ? 'checked' : '' ?> /> Rocket</label>
                            </div>
                            <div class="col-md-2">
                                <label><input type="checkbox" name="show_upay" value="1" <?= $get('show_upay', '1') == '1' ? 'checked' : '' ?> /> Upay</label>
                            </div>
                            <div class="col-md-3">
                                <label><input type="checkbox" name="show_bank" value="1" <?= $get('show_bank', '1') == '1' ? 'checked' : '' ?> /> Local Bank Transfer</label>
                            </div>
                        </div>
                    </div>

                    <div class="lagom-form-group">
                        <label for="footer_bio">Footer Company Biography</label>
                        <textarea class="form-control" name="footer_bio" id="footer_bio" rows="3"><?= $get('footer_bio') ?></textarea>
                    </div>

                    <div class="lagom-form-group">
                        <label for="copyright_text">Custom Copyright Text</label>
                        <input type="text" class="form-control" name="copyright_text" id="copyright_text" value="<?= $get('copyright_text') ?>" placeholder="Leave blank to use default (e.g. &copy; 2026 Faridpur Web Host. All Rights Reserved.)" />
                    </div>

                    <hr />
                    <h5 class="font-weight-bold mb-3"><i class="fas fa-share-alt text-primary"></i> Social Media Links (Footer)</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="lagom-form-group">
                                <label for="facebook_url">Facebook URL</label>
                                <input type="text" class="form-control" name="facebook_url" id="facebook_url" value="<?= $get('facebook_url', 'https://www.facebook.com/FaridpurWebHost') ?>" placeholder="Leave blank to hide icon" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="lagom-form-group">
                                <label for="twitter_url">X (Twitter) URL</label>
                                <input type="text" class="form-control" name="twitter_url" id="twitter_url" value="<?= $get('twitter_url', 'https://x.com/FaridpurWebHost') ?>" placeholder="Leave blank to hide icon" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="lagom-form-group">
                                <label for="youtube_url">YouTube URL</label>
                                <input type="text" class="form-control" name="youtube_url" id="youtube_url" value="<?= $get('youtube_url', 'https://www.youtube.com/@FaridpurWebHost') ?>" placeholder="Leave blank to hide icon" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="lagom-form-group">
                                <label for="instagram_url">Instagram URL</label>
                                <input type="text" class="form-control" name="instagram_url" id="instagram_url" value="<?= $get('instagram_url', '') ?>" placeholder="Leave blank to hide icon" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab 6: Custom CSS & JS -->
                <div role="tabpanel" class="tab-pane lagom-tab-pane" id="tab-code">
                    <h4 class="font-weight-bold mb-3"><i class="fas fa-code text-primary"></i> Custom CSS &amp; Script Injector</h4>
                    <p class="text-muted" style="font-size: 13px;">Add custom CSS rules and tracking scripts without modifying template files directly.</p>

                    <div class="lagom-form-group">
                        <label for="custom_css">Custom CSS Code</label>
                        <textarea class="form-control font-monospace" name="custom_css" id="custom_css" rows="6" placeholder="/* Enter custom CSS here e.g. .btn-primary { border-radius: 4px; } */"><?= $getRaw('custom_css') ?></textarea>
                        <div class="lagom-form-desc">Injected directly into the &lt;head&gt; of all client pages.</div>
                    </div>

                    <div class="lagom-form-group">
                        <label for="custom_header_code">Custom Header Code (Google Analytics, Meta Tags)</label>
                        <textarea class="form-control font-monospace" name="custom_header_code" id="custom_header_code" rows="4" placeholder="<script> ... </script>"><?= $getRaw('custom_header_code') ?></textarea>
                    </div>

                    <div class="lagom-form-group">
                        <label for="custom_footer_code">Custom Footer Code (Live Chat, Pixel Scripts)</label>
                        <textarea class="form-control font-monospace" name="custom_footer_code" id="custom_footer_code" rows="4" placeholder="<script> ... </script>"><?= $getRaw('custom_footer_code') ?></textarea>
                    </div>
                </div>

                <!-- Tab 7: SEO Options & Webmaster Tracking -->
                <div role="tabpanel" class="tab-pane lagom-tab-pane" id="tab-seo">
                    <h4 class="font-weight-bold mb-3"><i class="fas fa-search text-primary"></i> Search Engine Optimization (SEO) &amp; Tracking</h4>
                    <p class="text-muted" style="font-size: 13px;">Configure meta tags for Google and search engines, social media sharing previews, Google Analytics, Search Console, and Facebook Pixel tracking.</p>

                    <!-- Section A: Search Engine Meta Tags -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin-bottom: 25px;">
                        <h5 class="font-weight-bold mb-3" style="color: #1e293b;"><i class="fas fa-globe text-primary"></i> Basic SEO &amp; Search Directives</h5>
                        
                        <div class="lagom-form-group">
                            <label for="seo_title"><i class="fas fa-heading text-primary"></i> Site Title (Homepage &amp; Default Fallback)</label>
                            <input type="text" class="form-control" name="seo_title" id="seo_title" value="<?= $get('seo_title', 'Faridpur Web Host - Best & Ultra-Fast NVMe Cloud Hosting in Bangladesh') ?>" placeholder="Faridpur Web Host - Best & Ultra-Fast NVMe Cloud Hosting in Bangladesh" />
                            <div class="lagom-form-desc">Appears in browser tabs and as the main clickable headline in search engine results.</div>
                        </div>

                        <div class="lagom-form-group">
                            <label for="seo_meta_desc"><i class="fas fa-align-left text-primary"></i> Meta Description (Recommended: 150-160 characters)</label>
                            <textarea class="form-control" name="seo_meta_desc" id="seo_meta_desc" rows="3" placeholder="Faridpur Web Host provides ultra-fast NVMe cloud hosting, cPanel web hosting, domain registration, and 24/7 dedicated support in Bangladesh."><?= $get('seo_meta_desc', 'Faridpur Web Host provides ultra-fast NVMe cloud hosting, cPanel web hosting, domain registration, and 24/7 dedicated support in Bangladesh.') ?></textarea>
                            <div class="lagom-form-desc">Concise summary displayed underneath your title on Google, Bing, and social shares.</div>
                        </div>

                        <div class="row">
                            <div class="col-md-7">
                                <div class="lagom-form-group">
                                    <label for="seo_keywords"><i class="fas fa-tags text-primary"></i> Meta Keywords (Comma-separated)</label>
                                    <input type="text" class="form-control" name="seo_keywords" id="seo_keywords" value="<?= $get('seo_keywords', 'web hosting bangladesh, cpanel hosting, nvme ssd hosting, faridpur web host, domain registration bd, cheap web hosting bd') ?>" />
                                    <div class="lagom-form-desc">Keywords indexing hints for directory catalogs and web crawlers.</div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="lagom-form-group">
                                    <label for="seo_robots"><i class="fas fa-robot text-primary"></i> Search Engine Indexing (Robots)</label>
                                    <select class="form-control" name="seo_robots" id="seo_robots">
                                        <option value="index, follow" <?= $get('seo_robots', 'index, follow') == 'index, follow' ? 'selected' : '' ?>>index, follow (Allow Search Indexing &amp; Link Following)</option>
                                        <option value="noindex, nofollow" <?= $get('seo_robots') == 'noindex, nofollow' ? 'selected' : '' ?>>noindex, nofollow (Disallow All Search Engines)</option>
                                        <option value="index, nofollow" <?= $get('seo_robots') == 'index, nofollow' ? 'selected' : '' ?>>index, nofollow (Index Page, Do Not Follow Links)</option>
                                        <option value="noindex, follow" <?= $get('seo_robots') == 'noindex, follow' ? 'selected' : '' ?>>noindex, follow (Do Not Index Page, Follow Links)</option>
                                    </select>
                                    <div class="lagom-form-desc">Controls whether web search crawlers index your client area.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section B: Social Media & Open Graph (OG) -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin-bottom: 25px;">
                        <h5 class="font-weight-bold mb-3" style="color: #1e293b;"><i class="fas fa-share-alt text-success"></i> Social Media &amp; Open Graph (Facebook / WhatsApp / LinkedIn)</h5>

                        <div class="row">
                            <div class="col-md-7">
                                <div class="lagom-form-group">
                                    <label for="seo_og_image_file"><i class="fas fa-image text-primary"></i> Social Share Preview Image (Recommended: 1200x630px)</label>
                                    <?php if (!empty($settings['seo_og_image'])): ?>
                                        <div class="upload-preview-box">
                                            <img src="../<?= htmlspecialchars($settings['seo_og_image']) ?>" style="max-height: 80px; max-width: 100%; object-fit: contain; border-radius: 4px;" alt="OG Share Image" />
                                            <div style="font-size: 11px; color: #64748b; margin-top: 4px;">Active: <?= htmlspecialchars($settings['seo_og_image']) ?></div>
                                        </div>
                                    <?php endif; ?>
                                    <label style="font-size: 12px; font-weight: normal; color: #475569;">Upload Image File (.png, .jpg, .webp):</label>
                                    <input type="file" name="seo_og_image_file" id="seo_og_image_file" class="form-control" accept=".png,.jpg,.jpeg,.webp" style="height: auto; padding: 6px;" />
                                    <div style="margin-top: 6px;">
                                        <label style="font-size: 11px; font-weight: normal; color: #64748b;">Or Custom URL:</label>
                                        <input type="text" class="form-control" name="seo_og_image" id="seo_og_image" value="<?= $get('seo_og_image') ?>" placeholder="templates/faridpur-fastycloud/img/og-image.jpg" />
                                    </div>
                                    <div class="lagom-form-desc">Featured thumbnail shown when your site URL is pasted into Facebook, WhatsApp, Twitter, etc.</div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="lagom-form-group">
                                    <label for="seo_twitter_handle"><i class="fab fa-twitter text-info"></i> Twitter / X Username</label>
                                    <input type="text" class="form-control" name="seo_twitter_handle" id="seo_twitter_handle" value="<?= $get('seo_twitter_handle', '@FaridpurWebHost') ?>" placeholder="@FaridpurWebHost" />
                                    <div class="lagom-form-desc">Used for twitter:site card attribution.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section C: Analytics, Webmaster & Pixel Tracking -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px;">
                        <h5 class="font-weight-bold mb-3" style="color: #1e293b;"><i class="fas fa-chart-line text-info"></i> Webmaster Verification &amp; Conversion Tracking</h5>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="lagom-form-group">
                                    <label for="google_search_console"><i class="fab fa-google text-danger"></i> Google Search Console Verification</label>
                                    <input type="text" class="form-control" name="google_search_console" id="google_search_console" value="<?= $get('google_search_console') ?>" placeholder="e.g. google-site-verification token or full tag" />
                                    <div class="lagom-form-desc">Paste your verification code or the full &lt;meta name="google-site-verification" ...&gt; tag.</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="lagom-form-group">
                                    <label for="google_analytics_id"><i class="fas fa-chart-bar text-warning"></i> Google Analytics 4 (GA4)</label>
                                    <input type="text" class="form-control" name="google_analytics_id" id="google_analytics_id" value="<?= $get('google_analytics_id') ?>" placeholder="e.g. G-XXXXXXXXXX or script" />
                                    <div class="lagom-form-desc">Enter your Measurement ID (e.g. <code>G-XXXXXXXXXX</code>) or paste complete tracking script.</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="lagom-form-group">
                                    <label for="fb_pixel_id"><i class="fab fa-facebook-square text-primary"></i> Facebook / Meta Pixel</label>
                                    <input type="text" class="form-control" name="fb_pixel_id" id="fb_pixel_id" value="<?= $get('fb_pixel_id') ?>" placeholder="e.g. 123456789012345 or script" />
                                    <div class="lagom-form-desc">Enter your Pixel ID (e.g. <code>123456789012345</code>) or paste complete Meta Pixel snippet.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab 8: Chatbot Leads & Visitor Inquiries -->
                <div role="tabpanel" class="tab-pane lagom-tab-pane" id="tab-leads">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:20px; flex-wrap:wrap; gap:12px;">
                        <div>
                            <h4 class="font-weight-bold mb-1" style="color:#1e293b;">
                                <i class="fas fa-comments text-info"></i> Siru AI Chatbot Leads &amp; Visitor Inquiries
                            </h4>
                            <p class="text-muted" style="font-size: 13px; margin:0;">
                                View and manage prospective clients who interacted with Siru AI Chatbot on Faridpur Web Host.
                            </p>
                        </div>
                        <div style="display:flex; gap:8px; align-items:center;">
                            <a href="<?= $modulelink ?>&subaction=export_leads" class="btn btn-sm btn-success" style="font-weight:600; border-radius:6px;">
                                <i class="fas fa-file-excel"></i> Export CSV
                            </a>
                            <a href="<?= $modulelink ?>&tab=chatbot_leads" class="btn btn-sm btn-default" style="font-weight:600; border-radius:6px;">
                                <i class="fas fa-sync-alt"></i> Refresh
                            </a>
                            <?php if ($leadCount > 0): ?>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearAllLeads()" style="color:#ef4444; border:1px solid #fca5a5; background:#fff; font-weight:600; border-radius:6px;">
                                <i class="fas fa-trash-alt"></i> Clear All
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Metrics Row -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:15px; text-align:center;">
                                <div style="font-size:24px; font-weight:800; color:#1b5eaf;"><?= $leadCount ?></div>
                                <div style="font-size:12px; font-weight:600; color:#64748b; text-transform:uppercase;">Total Inquiries</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:8px; padding:15px; text-align:center;">
                                <div style="font-size:24px; font-weight:800; color:#16a34a;"><?= $phoneLeadCount ?></div>
                                <div style="font-size:12px; font-weight:600; color:#15803d; text-transform:uppercase;">WhatsApp / Phone</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:8px; padding:15px; text-align:center;">
                                <div style="font-size:24px; font-weight:800; color:#2563eb;"><?= $emailLeadCount ?></div>
                                <div style="font-size:12px; font-weight:600; color:#1d4ed8; text-transform:uppercase;">Verified Emails</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:8px; padding:15px; text-align:center;">
                                <div style="font-size:24px; font-weight:800; color:#dc2626;"><?= htmlspecialchars($latestLeadDate) ?></div>
                                <div style="font-size:12px; font-weight:600; color:#b91c1c; text-transform:uppercase;">Latest Lead</div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter / Search Bar -->
                    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:12px 16px; margin-bottom:18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                        <div style="display:flex; align-items:center; gap:8px; flex:1; max-width:400px;">
                            <i class="fas fa-search text-muted"></i>
                            <input type="text" id="leadSearchInput" class="form-control input-sm" placeholder="Search by name, email, phone, or question..." onkeyup="filterLeadsTable()" style="border-radius:6px;" />
                        </div>
                        <div style="font-size:12px; color:#64748b;">
                            Showing <strong id="leadCountVisible"><?= count($allLeads) ?></strong> of <strong><?= $leadCount ?></strong> leads
                        </div>
                    </div>

                    <!-- Leads Table -->
                    <?php if ($leadCount === 0): ?>
                        <div style="text-align:center; padding:50px 20px; background:#f8fafc; border:1px dashed #cbd5e1; border-radius:8px;">
                            <i class="fas fa-comments fa-3x" style="color:#cbd5e1; margin-bottom:15px; display:block;"></i>
                            <h4 style="font-weight:700; color:#334155; margin-bottom:6px;">No Chatbot Leads Captured Yet</h4>
                            <p style="color:#64748b; font-size:13px; max-width:500px; margin:0 auto;">
                                When visitors on your website share their details with Siru AI Chatbot, their names, email addresses, phone numbers, and inquiries will appear here automatically for fast follow-up.
                            </p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive" style="border:1px solid #e2e8f0; border-radius:8px;">
                            <table class="table table-hover table-striped mb-0" id="leadsTable" style="font-size:13px;">
                                <thead style="background:#f1f5f9;">
                                    <tr>
                                        <th style="width:50px;">#ID</th>
                                        <th style="width:140px;">Date &amp; Time</th>
                                        <th style="width:160px;">Visitor Name</th>
                                        <th style="width:180px;">Email</th>
                                        <th style="width:150px;">Phone / WhatsApp</th>
                                        <th>Initial Inquiry</th>
                                        <th style="width:110px;">IP Address</th>
                                        <th style="width:110px; text-align:center;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($allLeads as $lead): ?>
                                        <?php
                                            $cleanPhone = preg_replace('/[^0-9]/', '', (string)$lead->phone);
                                            if (substr($cleanPhone, 0, 1) === '0') {
                                                $waPhone = '88' . $cleanPhone;
                                            } elseif (substr($cleanPhone, 0, 2) === '88') {
                                                $waPhone = $cleanPhone;
                                            } else {
                                                $waPhone = $cleanPhone;
                                            }
                                            $waMsg = urlencode("Hello " . $lead->name . ", thank you for contacting Faridpur Web Host via Siru AI Chatbot. How may we assist you?");
                                            $waLink = !empty($cleanPhone) ? "https://wa.me/{$waPhone}?text={$waMsg}" : "";
                                        ?>
                                        <tr>
                                            <td><span class="badge" style="background:#cbd5e1; color:#1e293b;">#<?= $lead->id ?></span></td>
                                            <td style="color:#64748b; font-size:12px;">
                                                <?= !empty($lead->created_at) ? date('M d, Y H:i', strtotime($lead->created_at)) : 'N/A' ?>
                                            </td>
                                            <td style="font-weight:700; color:#1e293b;">
                                                <i class="fas fa-user-circle text-primary" style="margin-right:4px;"></i> <?= htmlspecialchars($lead->name) ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($lead->email)): ?>
                                                    <a href="mailto:<?= htmlspecialchars($lead->email) ?>?subject=Inquiry%20from%20Faridpur%20Web%20Host" class="text-primary" style="text-decoration:none;">
                                                        <i class="fas fa-envelope text-muted"></i> <?= htmlspecialchars($lead->email) ?>
                                                    </a>
                                                <?php else: ?>
                                                    <span class="text-muted">—</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($lead->phone)): ?>
                                                    <a href="<?= $waLink ?>" target="_blank" class="text-success" style="font-weight:600; text-decoration:none;" title="Click to chat on WhatsApp">
                                                        <i class="fab fa-whatsapp"></i> <?= htmlspecialchars($lead->phone) ?>
                                                    </a>
                                                <?php else: ?>
                                                    <span class="text-muted">—</span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="color:#334155;">
                                                <?php if (!empty($lead->initial_query)): ?>
                                                    <div style="max-height:60px; overflow-y:auto; line-height:1.4;">
                                                        <?= htmlspecialchars($lead->initial_query) ?>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-muted" style="font-style:italic;">General Chat Initiation</span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="font-size:11px; color:#64748b;">
                                                <code><?= htmlspecialchars($lead->ip_address ?: 'Unknown') ?></code>
                                            </td>
                                            <td style="text-align:center;">
                                                <div class="btn-group btn-group-xs">
                                                    <?php if (!empty($waLink)): ?>
                                                        <a href="<?= $waLink ?>" target="_blank" class="btn btn-xs btn-success" title="Chat on WhatsApp">
                                                            <i class="fab fa-whatsapp"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    <?php if (!empty($lead->email)): ?>
                                                        <a href="mailto:<?= htmlspecialchars($lead->email) ?>" class="btn btn-xs btn-info" title="Send Email">
                                                            <i class="fas fa-envelope"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    <button type="button" class="btn btn-xs btn-danger" onclick="deleteLead(<?= $lead->id ?>)" title="Delete Lead">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Action Bar -->
            <div style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 20px 30px; display: flex; justify-content: flex-end;">
                <button type="submit" class="btn-lagom-save">
                    <i class="fas fa-save"></i> Save All Settings
                </button>
            </div>
        </form>
    </div>

    <!-- Hidden Forms for Lead Management -->
    <form id="fwhDeleteLeadForm" method="post" action="<?= $modulelink ?>&tab=chatbot_leads" style="display:none;">
        <input type="hidden" name="subaction" value="delete_lead" />
        <input type="hidden" name="lead_id" id="fwhDeleteLeadId" value="" />
        <?= generate_token("WHMCS.admin.default") ?>
    </form>

    <form id="fwhClearAllLeadsForm" method="post" action="<?= $modulelink ?>&tab=chatbot_leads" style="display:none;">
        <input type="hidden" name="subaction" value="clear_all_leads" />
        <?= generate_token("WHMCS.admin.default") ?>
    </form>

    <script>
        function applyPalette(primary, accent, headerDark) {
            document.getElementById('primary_color').value = primary;
            document.getElementById('primary_color_picker').value = primary;
            document.getElementById('accent_color').value = accent;
            document.getElementById('accent_color_picker').value = accent;
            document.getElementById('header_dark_color').value = headerDark;
            document.getElementById('header_dark_color_picker').value = headerDark;
        }

        function deleteLead(id) {
            if (confirm('Are you sure you want to permanently delete Chatbot Lead #' + id + '?')) {
                document.getElementById('fwhDeleteLeadId').value = id;
                document.getElementById('fwhDeleteLeadForm').submit();
            }
        }

        function clearAllLeads() {
            if (confirm('CAUTION: Are you sure you want to delete ALL captured chatbot leads? This cannot be undone.')) {
                document.getElementById('fwhClearAllLeadsForm').submit();
            }
        }

        function filterLeadsTable() {
            var input = document.getElementById('leadSearchInput');
            if (!input) return;
            var filter = input.value.toLowerCase();
            var table = document.getElementById('leadsTable');
            if (!table) return;
            var tr = table.getElementsByTagName('tr');
            var visibleCount = 0;
            for (var i = 1; i < tr.length; i++) {
                var text = tr[i].textContent || tr[i].innerText;
                if (text.toLowerCase().indexOf(filter) > -1) {
                    tr[i].style.display = '';
                    visibleCount++;
                } else {
                    tr[i].style.display = 'none';
                }
            }
            var countEl = document.getElementById('leadCountVisible');
            if (countEl) countEl.textContent = visibleCount;
        }

        // Auto-open Chatbot Leads tab if URL contains tab=chatbot_leads or tab=leads
        document.addEventListener("DOMContentLoaded", function() {
            if (window.location.search.indexOf('tab=chatbot_leads') !== -1 || window.location.search.indexOf('tab=leads') !== -1 || window.location.hash === '#tab-leads') {
                if (typeof jQuery !== 'undefined') {
                    jQuery('.nav-tabs a[href="#tab-leads"]').tab('show');
                }
            }
        });
    </script>
    <?php
}
