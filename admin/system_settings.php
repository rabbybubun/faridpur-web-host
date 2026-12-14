<?php
/**
 * Faridpur Web Host - WHMCS-Style System Settings Hub
 * Organized section cards for Products, Domains, Billing, Staff & Automation
 */
require_once dirname(__DIR__) . '/custom_core/Database.php';
require_once dirname(__DIR__) . '/custom_core/Auth.php';
require_once dirname(__DIR__) . '/custom_core/AdminLayout.php';

use CustomCore\Auth;
use CustomCore\AdminLayout;

Auth::initSession();
if (!Auth::isAdminLoggedIn()) {
    header("Location: login.php");
    exit;
}

AdminLayout::header("System Settings", "system_settings");

$sections = [
    [
        'title' => 'Products, Services & Domains',
        'desc'  => 'Configure hosting packages, TLD pricing, reseller tiers, and domain registrars.',
        'cards' => [
            ['title' => 'Products & Packages', 'desc' => 'Manage hosting plans, pricing, and Hostinger nodes.', 'href' => 'products.php', 'icon' => 'fa-cubes', 'color' => '#0284c7', 'bg' => '#e0f2fe'],
            ['title' => 'Domain Pricing', 'desc' => 'Configure retail TLD registration, renewal & transfer rates.', 'href' => 'domains.php?tab=pricing', 'icon' => 'fa-tags', 'color' => '#16a34a', 'bg' => '#dcfce7'],
            ['title' => 'Reseller Pricing & Groups', 'desc' => 'Manage wholesale reseller tiers and group discounts.', 'href' => 'domains.php?tab=resellers', 'icon' => 'fa-users-cog', 'color' => '#7c3aed', 'bg' => '#ede9fe'],
            ['title' => 'Domain Registrars', 'desc' => 'Configure BDWebs Reseller & upstream registrar APIs.', 'href' => 'registrars.php', 'icon' => 'fa-network-wired', 'color' => '#0f766e', 'bg' => '#ccfbf1'],
        ]
    ],
    [
        'title' => 'Billing, Payments & Marketing',
        'desc'  => 'Manage payment gateways, currencies, promo codes, and affiliate payouts.',
        'cards' => [
            ['title' => 'Gateways & Approvals', 'desc' => 'Approve bKash/Nagad payments & view configured gateways.', 'href' => 'gateways.php', 'icon' => 'fa-credit-card', 'color' => '#059669', 'bg' => '#d1fae5'],
            ['title' => 'Promo Codes', 'desc' => 'Create and manage discount coupons for clients.', 'href' => 'promotions.php', 'icon' => 'fa-percentage', 'color' => '#d97706', 'bg' => '#fef3c7'],
            ['title' => 'Currencies', 'desc' => 'Manage BDT/USD currency rates and formatting.', 'href' => 'currencies.php', 'icon' => 'fa-coins', 'color' => '#b45309', 'bg' => '#fef3c7'],
            ['title' => 'Affiliates & Payouts', 'desc' => 'Track affiliate referrals, balances, and withdrawals.', 'href' => 'affiliates.php', 'icon' => 'fa-user-friends', 'color' => '#2563eb', 'bg' => '#dbeafe'],
        ]
    ],
    [
        'title' => 'System, Staff, Logs & Automation',
        'desc'  => 'Configure company details, servers, staff roles, email templates, and cron.',
        'cards' => [
            ['title' => 'General Settings & Backup', 'desc' => 'Company info, bKash/Nagad numbers & 1-click SQL backup.', 'href' => 'settings.php', 'icon' => 'fa-sliders-h', 'color' => '#1e293b', 'bg' => '#e2e8f0'],
            ['title' => 'Servers & API Nodes', 'desc' => 'Manage Hostinger agency API tokens and test connectivity.', 'href' => 'servers.php', 'icon' => 'fa-server', 'color' => '#0284c7', 'bg' => '#e0f2fe'],
            ['title' => 'Staff & Permissions', 'desc' => 'Add admin/support staff, reset passwords & set roles.', 'href' => 'staff.php', 'icon' => 'fa-user-shield', 'color' => '#dc2626', 'bg' => '#fee2e2'],
            ['title' => 'Activity & Email Logs', 'desc' => 'Inspect sent emails (with Resend), system & reseller logs.', 'href' => 'logs.php', 'icon' => 'fa-clipboard-list', 'color' => '#475569', 'bg' => '#f1f5f9'],
            ['title' => 'Email Templates', 'desc' => 'Customize automated client & reseller email templates.', 'href' => 'emailtemplates.php', 'icon' => 'fa-envelope-open-text', 'color' => '#7c3aed', 'bg' => '#ede9fe'],
            ['title' => 'Support Tickets', 'desc' => 'View and reply to client support tickets & macros.', 'href' => 'tickets.php', 'icon' => 'fa-ticket-alt', 'color' => '#d97706', 'bg' => '#fef3c7'],
            ['title' => 'Knowledgebase', 'desc' => 'Write & manage help center categories and articles.', 'href' => 'knowledgebase.php', 'icon' => 'fa-book-open', 'color' => '#0284c7', 'bg' => '#e0f2fe'],
            ['title' => 'Announcements', 'desc' => 'Create, edit & publish frontend announcements for clients.', 'href' => 'announcements.php', 'icon' => 'fa-bullhorn', 'color' => '#ea580c', 'bg' => '#fff7ed'],
            ['title' => 'Contact Messages', 'desc' => 'View & reply to inquiries submitted from /contact.php.', 'href' => 'contact_messages.php', 'icon' => 'fa-envelope', 'color' => '#16a34a', 'bg' => '#dcfce7'],
            ['title' => 'Automation & Cron', 'desc' => 'Run renewal invoicing & view daily CLI cron health.', 'href' => 'cron.php', 'icon' => 'fa-clock', 'color' => '#0f766e', 'bg' => '#ccfbf1'],
        ]
    ]
];
?>

<style>
.sys-sec-title { font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 4px; }
.sys-sec-desc { font-size: 13px; color: #64748b; margin: 0 0 16px; }
.sys-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; margin-bottom: 30px; }
.sys-card {
    background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px;
    text-decoration: none; color: inherit; display: flex; gap: 14px; align-items: flex-start;
    transition: all 0.15s ease; box-shadow: 0 1px 2px rgba(0,0,0,0.03);
}
.sys-card:hover { border-color: #1b5eaf; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(15,23,42,0.07); }
.sys-icon {
    width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center;
    justify-content: center; font-size: 18px; flex-shrink: 0;
}
.sys-card-title { font-size: 14.5px; font-weight: 700; color: #0f172a; margin: 0 0 4px; }
.sys-card-desc { font-size: 12.5px; color: #64748b; line-height: 1.45; margin: 0; }
</style>

<?php foreach ($sections as $sec): ?>
    <div style="margin-bottom: 8px;">
        <h2 class="sys-sec-title"><?= htmlspecialchars($sec['title']) ?></h2>
        <p class="sys-sec-desc"><?= htmlspecialchars($sec['desc']) ?></p>
        <div class="sys-grid">
            <?php foreach ($sec['cards'] as $card): ?>
                <a href="<?= htmlspecialchars($card['href']) ?>" class="sys-card">
                    <div class="sys-icon" style="background: <?= $card['bg'] ?>; color: <?= $card['color'] ?>;">
                        <i class="fas <?= $card['icon'] ?>"></i>
                    </div>
                    <div>
                        <div class="sys-card-title"><?= htmlspecialchars($card['title']) ?></div>
                        <p class="sys-card-desc"><?= htmlspecialchars($card['desc']) ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
<?php endforeach; ?>

<?php AdminLayout::footer(); ?>
