<?php
/**
 * Faridpur Web Host - Admin Layout Component
 * Modern, responsive control panel for staff & admin
 */

namespace CustomCore;

class AdminLayout
{
    public static function header(string $title = "Admin Console", string $activeNav = "dashboard"): void
    {
        Auth::initSession();
        if (!Auth::isAdminLoggedIn()) {
            header("Location: login.php");
            exit;
        }

        $adminUser = $_SESSION['fwh_admin_username'] ?? 'Admin';
        $adminRoleId = Auth::getAdminRoleId();
        $restrictedNavs = ['settings', 'gateways', 'staff', 'servers'];
        if ($adminRoleId > 1 && in_array($activeNav, $restrictedNavs, true)) {
            http_response_code(403);
            echo '<div style="font-family:Inter,sans-serif;max-width:480px;margin:80px auto;padding:28px;border:1px solid #fecaca;background:#fff5f5;border-radius:12px;text-align:center;">'
               . '<h2 style="color:#b91c1c;margin:0 0 8px;">Access Denied</h2>'
               . '<p style="color:#475569;font-size:14px;">Your staff role does not have permission to access <strong>' . htmlspecialchars($title) . '</strong>.</p>'
               . '<a href="index.php" style="display:inline-block;margin-top:12px;padding:9px 18px;background:#0f172a;color:#fff;text-decoration:none;border-radius:8px;font-weight:700;">Back to Dashboard</a>'
               . '</div>';
            exit;
        }
        $db = Database::connect();

        $openTicketsCount = (int)$db->query("SELECT COUNT(*) FROM tbltickets WHERE status NOT IN ('Closed', 'Resolved')")->fetchColumn();
        $unpaidInvoicesCount = (int)$db->query("SELECT COUNT(*) FROM tblinvoices WHERE status = 'Unpaid'")->fetchColumn();
        $pendingOrdersCount = (int)$db->query("SELECT COUNT(*) FROM tblorders WHERE status = 'Pending'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?> - FWH Admin</title>
    <link rel="shortcut icon" href="/templates/faridpur-fastycloud/img/uploads/logo_1789371176.png">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary: #1b5eaf;
            --primary-hover: #144988;
            --sidebar-bg: #0f172a;
            --sidebar-border: #1e293b;
            --body-bg: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --success: #16a34a;
            --danger: #dc2626;
            --warning: #d97706;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', 'Noto Sans Bengali', 'Hind Siliguri', sans-serif;
            background: var(--body-bg);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .admin-sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            color: #94a3b8;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            height: 100vh;
            max-height: 100vh;
            z-index: 100;
            border-right: 1px solid var(--sidebar-border);
            overflow: hidden;
        }

        .sidebar-brand {
            padding: 24px 20px;
            border-bottom: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .sidebar-brand img {
            height: 32px;
            width: auto;
        }

        .sidebar-brand span {
            font-size: 17px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.5px;
        }

        .sidebar-menu {
            padding: 20px 14px;
            list-style: none;
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            margin: 0;
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar-menu::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.1);
        }
        .sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
        }
        .sidebar-menu::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.4);
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
            background: var(--sidebar-bg);
        }

        .menu-heading {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #475569;
            padding: 10px 12px 6px 12px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 4px;
            transition: all 0.15s;
        }

        .menu-link > div {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .menu-link i {
            width: 18px;
            font-size: 15px;
            text-align: center;
        }

        .menu-link:hover {
            background: rgba(255,255,255,0.06);
            color: #ffffff;
        }

        .menu-link.active {
            background: var(--primary);
            color: #ffffff;
        }

        .menu-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 10px;
        }
        .badge-red { background: #ef4444; color: #fff; }
        .badge-orange { background: #f59e0b; color: #fff; }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #1e293b;
            color: #38bdf8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            font-weight: 700;
        }
        .user-details {
            font-size: 13px;
        }
        .user-name { font-weight: 700; color: #ffffff; line-height: 1.2; }
        .user-role { font-size: 11px; color: #64748b; }

        .btn-logout {
            color: #ef4444;
            font-size: 16px;
            text-decoration: none;
            padding: 6px;
            border-radius: 6px;
            transition: background 0.2s;
        }
        .btn-logout:hover { background: rgba(239, 68, 68, 0.15); }

        /* MAIN CONTENT */
        .admin-content {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .admin-topbar {
            height: 65px;
            background: #ffffff;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .topbar-title {
            font-size: 18px;
            font-weight: 800;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .btn-topbar {
            background: #f1f5f9;
            color: #334155;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid #e2e8f0;
            transition: all 0.2s;
        }
        .btn-topbar:hover { background: #e2e8f0; color: #0f172a; }

        .btn-primary-admin {
            background: var(--primary);
            color: #ffffff;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: none;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-primary-admin:hover { background: var(--primary-hover); color: #fff; }

        .admin-page-body {
            padding: 30px 32px;
            flex: 1;
        }

        /* STATS CARDS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
            margin-bottom: 25px;
        }
        @media (max-width: 1280px) {
            .stats-grid { grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); }
        }
        .stat-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.05);
        }
        .stat-value {
            font-size: 24px;
            font-weight: 800;
            color: var(--text-main);
            line-height: 1.1;
            margin-bottom: 5px;
        }
        .stat-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        /* CARD & TABLES */
        .panel-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            margin-bottom: 25px;
        }

        .panel-card-head {
            padding: 16px 22px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .panel-card-head h2 {
            font-size: 16px;
            font-weight: 700;
            margin: 0;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 20px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .admin-table td {
            padding: 14px 20px;
            font-size: 13.5px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            color: #334155;
        }

        .admin-table tr:hover td {
            background: #fbfcfe;
        }

        .badge-status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
        }
        .badge-active, .badge-paid { background: #dcfce7; color: #15803d; }
        .badge-pending { background: #fef3c7; color: #d97706; }
        .badge-unpaid, .badge-suspended { background: #fee2e2; color: #dc2626; }
        .badge-cancelled, .badge-closed { background: #f1f5f9; color: #64748b; }

        .btn-sm-act {
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            cursor: pointer;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #334155;
        }
        .btn-sm-act:hover { background: #f1f5f9; color: #0f172a; }

        @media (max-width: 900px) {
            .admin-sidebar { width: 70px; }
            .sidebar-brand span, .menu-link span, .menu-heading, .user-details { display: none; }
            .admin-content { margin-left: 70px; }
            .menu-link { justify-content: center; padding: 12px 0; }
        }
    </style>
</head>
<body>

<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <img src="/templates/faridpur-fastycloud/img/uploads/logo_white_1789371176.png" alt="FWH" onerror="this.onerror=null; this.src='/templates/faridpur-fastycloud/img/logo-white.svg';">
        <span>FWH Control</span>
    </div>

    <ul class="sidebar-menu">
            <li class="menu-heading">Overview</li>
            <li>
                <a href="index.php" class="menu-link <?= $activeNav === 'dashboard' ? 'active' : '' ?>">
                    <div><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></div>
                </a>
            </li>

            <li class="menu-heading">Clients &amp; Orders</li>
            <li>
                <a href="orders.php" class="menu-link <?= $activeNav === 'orders' ? 'active' : '' ?>">
                    <div><i class="fas fa-shopping-cart"></i> <span>Orders</span></div>
                    <?php if ($pendingOrdersCount > 0): ?>
                        <span class="menu-badge badge-orange"><?= $pendingOrdersCount ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li>
                <a href="clients.php" class="menu-link <?= $activeNav === 'clients' ? 'active' : '' ?>">
                    <div><i class="fas fa-users"></i> <span>Clients</span></div>
                </a>
            </li>
            <li>
                <a href="kyc.php" class="menu-link <?= $activeNav === 'kyc' ? 'active' : '' ?>">
                    <div><i class="fas fa-id-card"></i> <span>KYC Verification</span></div>
                </a>
            </li>

            <li class="menu-heading">Services &amp; Domains</li>
            <li>
                <a href="services.php" class="menu-link <?= $activeNav === 'services' ? 'active' : '' ?>">
                    <div><i class="fas fa-server"></i> <span>Active Services</span></div>
                </a>
            </li>
            <li>
                <a href="domains.php" class="menu-link <?= $activeNav === 'domains' ? 'active' : '' ?>">
                    <div><i class="fas fa-globe"></i> <span>Domains</span></div>
                </a>
            </li>
            <li>
                <a href="resellers.php" class="menu-link <?= $activeNav === 'resellers' ? 'active' : '' ?>">
                    <div><i class="fas fa-handshake"></i> <span>Resellers Manager</span></div>
                </a>
            </li>

            <li class="menu-heading">Billing &amp; Support</li>
            <li>
                <a href="invoices.php" class="menu-link <?= $activeNav === 'invoices' ? 'active' : '' ?>">
                    <div><i class="fas fa-file-invoice-dollar"></i> <span>Invoices</span></div>
                    <?php if ($unpaidInvoicesCount > 0): ?>
                        <span class="menu-badge badge-red"><?= $unpaidInvoicesCount ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li>
                <a href="gateways.php" class="menu-link <?= $activeNav === 'gateways' ? 'active' : '' ?>">
                    <div><i class="fas fa-credit-card"></i> <span>Payment Approvals</span></div>
                </a>
            </li>
            <li>
                <a href="transactions.php" class="menu-link <?= $activeNav === 'transactions' ? 'active' : '' ?>">
                    <div><i class="fas fa-receipt"></i> <span>Transactions</span></div>
                </a>
            </li>

            <li class="menu-heading">Reports &amp; System</li>
            <li>
                <a href="reports.php" class="menu-link <?= $activeNav === 'reports' ? 'active' : '' ?>">
                    <div><i class="fas fa-chart-bar"></i> <span>Reports</span></div>
                </a>
            </li>
            <li>
                <a href="system_settings.php" class="menu-link <?= in_array($activeNav, ['system_settings', 'settings', 'products', 'registrars', 'promotions', 'currencies', 'affiliates', 'servers', 'logs', 'staff', 'tickets', 'knowledgebase', 'contact_messages'], true) ? 'active' : '' ?>">
                    <div><i class="fas fa-cogs"></i> <span>System Settings</span></div>
                    <?php if ($openTicketsCount > 0): ?>
                        <span class="menu-badge badge-orange"><?= $openTicketsCount ?></span>
                    <?php endif; ?>
                </a>
            </li>
        </ul>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">A</div>
            <div class="user-details">
                <div class="user-name"><?= htmlspecialchars($adminUser) ?></div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
        <a href="logout.php" class="btn-logout" title="Log Out"><i class="fas fa-sign-out-alt"></i></a>
    </div>
</aside>

<main class="admin-content">
    <div class="admin-topbar">
        <div class="topbar-title">
            <i class="fas fa-bars text-muted" style="font-size: 16px; margin-right: 6px;"></i>
            <?= htmlspecialchars($title) ?>
        </div>
        <div class="topbar-actions">
            <a href="/clientarea.php" target="_blank" class="btn-topbar">
                <i class="fas fa-external-link-alt"></i> Client Portal
            </a>
            <a href="/" target="_blank" class="btn-topbar">
                <i class="fas fa-home"></i> View Website
            </a>
        </div>
    </div>
    <div class="admin-page-body">
<?php
    }

    public static function footer(): void
    {
?>
    </div>
</main>

<script>
// Universal Admin Table Pagination (10 per page) & Search Filter
function initAdminPagination(table, options = {}) {
    if (!table) return;
    const pageSize = options.pageSize || 10;
    const tbody = table.querySelector('tbody');
    if (!tbody) return;
    const allRows = Array.from(tbody.querySelectorAll('tr'));
    if (allRows.length === 0) return;

    let filteredRows = [...allRows];
    let currentPage = 1;

    // Check if search bar already exists or create one above table
    const tableParent = table.parentNode;
    let searchContainer = tableParent.querySelector('.fwh-table-search-bar');
    if (!searchContainer && !table.dataset.noSearch) {
        searchContainer = document.createElement('div');
        searchContainer.className = 'fwh-table-search-bar';
        searchContainer.style.cssText = 'display: flex; justify-content: flex-end; align-items: center; padding: 12px 16px; background: #ffffff; border-bottom: 1px solid #f1f5f9;';
        searchContainer.innerHTML = `
            <div style="position: relative; max-width: 260px; width: 100%;">
                <i class="fas fa-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px;"></i>
                <input type="text" placeholder="Search table..." oninput="window._fwhFilterTable('${table.id}', this.value)" style="width: 100%; padding: 8px 12px 8px 34px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; outline: none; box-sizing: border-box;">
            </div>
        `;
        tableParent.insertBefore(searchContainer, table);
    }

    // Create pagination navigation bar below table
    let navContainer = tableParent.querySelector('.fwh-pagination-nav');
    if (!navContainer) {
        navContainer = document.createElement('div');
        navContainer.className = 'fwh-pagination-nav';
        navContainer.style.cssText = 'display: flex; justify-content: space-between; align-items: center; padding: 12px 18px; border-top: 1px solid #e2e8f0; background: #ffffff; flex-wrap: wrap; gap: 10px; font-size: 13px; color: #64748b;';
        tableParent.appendChild(navContainer);
    }

    function render() {
        const total = filteredRows.length;
        const totalPages = Math.max(1, Math.ceil(total / pageSize));
        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        const startIdx = (currentPage - 1) * pageSize;
        const endIdx = Math.min(startIdx + pageSize, total);

        allRows.forEach(r => r.style.display = 'none');
        for (let i = startIdx; i < endIdx; i++) {
            if (filteredRows[i]) filteredRows[i].style.display = '';
        }

        const showingText = total === 0 ? 'Showing 0 entries' : `Showing <strong>${startIdx + 1}</strong> to <strong>${endIdx}</strong> of <strong>${total}</strong> entries`;

        let btns = '';
        if (totalPages > 1) {
            btns += `<button type="button" class="fwh-page-btn" ${currentPage === 1 ? 'disabled style="opacity:0.4; cursor:not-allowed;"' : 'onclick="window._fwhChangePage(\'' + table.id + '\', ' + (currentPage - 1) + ')"'} style="padding: 5px 10px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; cursor: pointer; font-size: 12px; font-weight: 600;"><i class="fas fa-chevron-left"></i> Prev</button>`;
            
            for (let p = 1; p <= totalPages; p++) {
                if (totalPages > 7 && Math.abs(p - currentPage) > 2 && p !== 1 && p !== totalPages) {
                    if (p === 2 || p === totalPages - 1) btns += `<span style="padding: 0 4px; color:#94a3b8;">...</span>`;
                    continue;
                }
                const active = p === currentPage;
                btns += `<button type="button" class="fwh-page-btn" onclick="window._fwhChangePage('${table.id}', ${p})" style="padding: 5px 11px; border: 1px solid ${active ? '#1b5eaf' : '#cbd5e1'}; border-radius: 6px; background: ${active ? '#1b5eaf' : '#fff'}; color: ${active ? '#fff' : '#334155'}; font-weight: 700; cursor: pointer; font-size: 12px; margin: 0 2px;">${p}</button>`;
            }

            btns += `<button type="button" class="fwh-page-btn" ${currentPage === totalPages ? 'disabled style="opacity:0.4; cursor:not-allowed;"' : 'onclick="window._fwhChangePage(\'' + table.id + '\', ' + (currentPage + 1) + ')"'} style="padding: 5px 10px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; cursor: pointer; font-size: 12px; font-weight: 600;">Next <i class="fas fa-chevron-right"></i></button>`;
        }

        navContainer.innerHTML = `
            <div>${showingText}</div>
            <div style="display: flex; align-items: center; gap: 4px;">${btns}</div>
        `;
    }

    window._fwhPaginators = window._fwhPaginators || {};
    window._fwhPaginators[table.id] = {
        setPage: function(p) { currentPage = p; render(); },
        filter: function(query) {
            const q = query.toLowerCase().trim();
            if (!q) {
                filteredRows = [...allRows];
            } else {
                filteredRows = allRows.filter(r => r.innerText.toLowerCase().includes(q));
            }
            currentPage = 1;
            render();
        }
    };

    render();
}

window._fwhChangePage = function(tableId, p) {
    if (window._fwhPaginators && window._fwhPaginators[tableId]) {
        window._fwhPaginators[tableId].setPage(p);
    }
};

window._fwhFilterTable = function(tableId, query) {
    if (window._fwhPaginators && window._fwhPaginators[tableId]) {
        window._fwhPaginators[tableId].filter(query);
    }
};

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.admin-page-body table').forEach((t, i) => {
        if (t.classList.contains('line-item-table') || t.classList.contains('no-pagination')) return;
        if (!t.querySelector('tbody')) return;
        if (!t.id) t.id = 'paginatedTable_' + i;
        initAdminPagination(t, { pageSize: 20 });
    });
});
</script>

</body>
</html>
<?php
    }
}
