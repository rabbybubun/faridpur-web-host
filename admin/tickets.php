<?php
/**
 * Faridpur Web Host - Admin Support Ticket Desk
 */

require_once dirname(__DIR__) . '/custom_core/Database.php';
require_once dirname(__DIR__) . '/custom_core/Auth.php';
require_once dirname(__DIR__) . '/custom_core/AdminLayout.php';
require_once dirname(__DIR__) . '/custom_core/Mailer.php';

use CustomCore\Auth;
use CustomCore\Database;
use CustomCore\AdminLayout;
use CustomCore\Mailer;

Auth::initSession();
if (!Auth::isAdminLoggedIn()) {
    header("Location: login.php");
    exit;
}

$db = Database::connect();
$adminUser = $_SESSION['fwh_admin_username'] ?? 'Staff Admin';
$msg = '';
$err = '';

$ticketId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle Admin Actions (Create / Reply / Change Status)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'create_ticket') {
        $uid = (int)($_POST['userid'] ?? 0);
        $did = (int)($_POST['did'] ?? 2);
        $urgency = trim($_POST['urgency'] ?? 'Medium');
        $title = trim($_POST['title'] ?? '');
        $message = trim($_POST['message'] ?? '');
        $sendEmail = !empty($_POST['send_email']);

        if ($uid > 0 && $title !== '' && $message !== '') {
            $cStmt = $db->prepare("SELECT id, firstname, lastname, email FROM tblclients WHERE id = ? LIMIT 1");
            $cStmt->execute([$uid]);
            $cl = $cStmt->fetch();
            if ($cl) {
                $tidStr = (string)mt_rand(100000, 999999);
                $cKey = substr(md5(uniqid((string)$uid, true)), 0, 8);
                $fullName = trim(($cl['firstname'] ?? '') . ' ' . ($cl['lastname'] ?? ''));
                $ins = $db->prepare("
                    INSERT INTO tbltickets (tid, did, userid, contactid, name, email, cc, c, date, title, message, status, urgency, admin, attachment, lastreply, flag, clientunread, adminunread, replyingadmin, replyingtime, service, merged_ticket_id)
                    VALUES (?, ?, ?, 0, ?, ?, '', ?, NOW(), ?, ?, 'Open', ?, ?, '', NOW(), 0, 1, 0, 0, '0000-00-00 00:00:00', '', 0)
                ");
                $ins->execute([$tidStr, $did, $uid, $fullName, $cl['email'], $cKey, $title, $message, $urgency, $adminUser]);
                $newTicketId = (int)$db->lastInsertId();

                if ($sendEmail && !empty($cl['email'])) {
                    try {
                        Mailer::send($uid, $cl['email'], "[Ticket #{$tidStr}] {$title}", "<p>Hello " . htmlspecialchars($fullName) . ",</p><p>A new support ticket has been opened for your account by our team:</p><p>" . nl2br(htmlspecialchars($message)) . "</p><p><a href=\"https://faridpurwebhost.com/clientarea.php?action=tickets\">View Ticket in Client Portal</a></p>", 'Support Ticket Opened');
                    } catch (\Throwable $e) {}
                }
                $msg = "Ticket #{$tidStr} created successfully for {$fullName}!";
            } else {
                $err = "Selected client not found.";
            }
        } else {
            $err = "Please select a client and enter both subject and message.";
        }
    } elseif ($_POST['action'] === 'reply_ticket') {
        $tid = (int)$_POST['ticket_id'];
        $replyMsg = trim($_POST['message'] ?? '');
        $newStatus = trim($_POST['status'] ?? 'Answered');

        if (!empty($replyMsg) && $tid > 0) {
            $stmt = $db->prepare("
                INSERT INTO tblticketreplies (tid, userid, name, email, date, message, admin)
                VALUES (?, 0, ?, 'support@faridpurwebhost.com', NOW(), ?, ?)
            ");
            $stmt->execute([$tid, $adminUser, $replyMsg, $adminUser]);

            $db->prepare("
                UPDATE tbltickets 
                SET status = ?, lastreply = NOW(), clientunread = 1, adminunread = 0 
                WHERE id = ?
            ")->execute([$newStatus, $tid]);

            try {
                $tkRow = $db->prepare("SELECT userid, tid, title FROM tbltickets WHERE id = ? LIMIT 1");
                $tkRow->execute([$tid]);
                $tk = $tkRow->fetch();
                if ($tk && (int)$tk['userid'] > 0) {
                    Mailer::sendTemplate('Support Ticket Reply', (int)$tk['userid'], [
                        'ticket_id' => $tk['tid'] ?: $tid,
                        'ticket_subject' => $tk['title'],
                        'ticket_message' => nl2br(htmlspecialchars($replyMsg)),
                    ]);
                }
            } catch (\Throwable $e) {}

            $msg = "Reply posted successfully!";
        } else {
            $err = "Reply message cannot be empty.";
        }
    } elseif ($_POST['action'] === 'update_status') {
        $tid = (int)$_POST['ticket_id'];
        $newStatus = trim($_POST['status']);
        $valid = ['Open', 'Answered', 'Customer-Reply', 'In Progress', 'Closed'];
        if (in_array($newStatus, $valid)) {
            $db->prepare("UPDATE tbltickets SET status = ? WHERE id = ?")->execute([$newStatus, $tid]);
            $msg = "Ticket status updated to {$newStatus}.";
        }
    }
}

// IF INDIVIDUAL TICKET VIEW
if ($ticketId > 0) {
    $stmt = $db->prepare("
        SELECT t.*, d.name AS dept_name, CONCAT(c.firstname, ' ', c.lastname) AS client_name, c.email AS client_email
        FROM tbltickets t
        LEFT JOIN tblticketdepartments d ON t.did = d.id
        LEFT JOIN tblclients c ON t.userid = c.id
        WHERE t.id = ?
    ");
    $stmt->execute([$ticketId]);
    $ticket = $stmt->fetch();

    if (!$ticket) {
        header("Location: tickets.php");
        exit;
    }

    // Fetch replies
    $replyStmt = $db->prepare("
        SELECT * FROM tblticketreplies 
        WHERE tid = ? 
        ORDER BY id ASC
    ");
    $replyStmt->execute([$ticketId]);
    $replies = $replyStmt->fetchAll();

    AdminLayout::header("Ticket #" . $ticket['tid'] . " - " . $ticket['title'], "tickets");
?>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
        <div>
            <a href="tickets.php" style="color: #64748b; text-decoration: none; font-size: 13.5px; font-weight: 600;">
                &larr; Back to Ticket List
            </a>
            <h1 style="font-size: 22px; font-weight: 800; color: #0f172a; margin: 6px 0 2px 0;">
                [#<?= htmlspecialchars($ticket['tid']) ?>] <?= htmlspecialchars($ticket['title']) ?>
            </h1>
            <p style="font-size: 13.5px; color: #64748b; margin: 0;">
                Client: <a href="clients.php?q=<?= urlencode($ticket['client_email']) ?>" style="color: #1b5eaf; font-weight: 600; text-decoration: none;"><?= htmlspecialchars($ticket['client_name']) ?></a> | Department: <?= htmlspecialchars($ticket['dept_name'] ?? 'General') ?> | Created: <?= htmlspecialchars($ticket['date']) ?>
            </p>
        </div>

        <div style="display: flex; gap: 10px; align-items: center;">
            <form method="POST" action="" style="display: inline;">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="ticket_id" value="<?= $ticket['id'] ?>">
                <select name="status" onchange="this.form.submit()" style="font-size: 13px; font-weight: 700; padding: 7px 12px; border-radius: 8px; border: 1px solid #cbd5e1; background: #fff; cursor: pointer;">
                    <option value="Open" <?= $ticket['status'] === 'Open' ? 'selected' : '' ?>>Open</option>
                    <option value="Answered" <?= $ticket['status'] === 'Answered' ? 'selected' : '' ?>>Answered</option>
                    <option value="Customer-Reply" <?= $ticket['status'] === 'Customer-Reply' ? 'selected' : '' ?>>Customer-Reply</option>
                    <option value="In Progress" <?= $ticket['status'] === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                    <option value="Closed" <?= $ticket['status'] === 'Closed' ? 'selected' : '' ?>>Closed</option>
                </select>
            </form>
        </div>
    </div>

    <?php if (!empty($msg)): ?>
        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; padding: 12px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px;">
            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?>
        </div>
    <?php endif; ?>

    <!-- Ticket Conversation Thread -->
    <div style="display: flex; flex-direction: column; gap: 18px; margin-bottom: 30px;">
        <!-- Original Question -->
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px; box-shadow: 0 2px 6px rgba(0,0,0,0.02);">
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px; margin-bottom: 14px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;">
                        <?= strtoupper(substr($ticket['name'], 0, 1)) ?>
                    </div>
                    <div>
                        <strong style="color: #0f172a; font-size: 14px;"><?= htmlspecialchars($ticket['name']) ?></strong>
                        <div style="font-size: 12px; color: #64748b;"><?= htmlspecialchars($ticket['email']) ?></div>
                    </div>
                </div>
                <div style="font-size: 12px; color: #94a3b8;"><?= htmlspecialchars($ticket['date']) ?></div>
            </div>
            <div style="font-size: 14px; line-height: 1.6; color: #334155; white-space: pre-wrap;"><?= htmlspecialchars($ticket['message']) ?></div>
        </div>

        <!-- Replies -->
        <?php foreach ($replies as $r): ?>
            <?php $isAdmin = !empty($r['admin']); ?>
            <div style="background: <?= $isAdmin ? '#f8fafc' : '#ffffff' ?>; border: 1px solid <?= $isAdmin ? '#cbd5e1' : '#e2e8f0' ?>; border-left: 4px solid <?= $isAdmin ? '#1b5eaf' : '#10b981' ?>; border-radius: 14px; padding: 22px; box-shadow: 0 2px 6px rgba(0,0,0,0.02);">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px; margin-bottom: 14px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 36px; height: 36px; border-radius: 50%; background: <?= $isAdmin ? '#dbeafe' : '#e0f2fe' ?>; color: <?= $isAdmin ? '#1b5eaf' : '#0284c7' ?>; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;">
                            <?= $isAdmin ? 'A' : strtoupper(substr($r['name'], 0, 1)) ?>
                        </div>
                        <div>
                            <strong style="color: #0f172a; font-size: 14px;">
                                <?= htmlspecialchars($r['name']) ?>
                                <?php if ($isAdmin): ?>
                                    <span style="background: #1b5eaf; color: #fff; font-size: 10.5px; padding: 2px 6px; border-radius: 4px; margin-left: 6px;">Staff</span>
                                <?php endif; ?>
                            </strong>
                            <div style="font-size: 12px; color: #64748b;"><?= htmlspecialchars($r['email']) ?></div>
                        </div>
                    </div>
                    <div style="font-size: 12px; color: #94a3b8;"><?= htmlspecialchars($r['date']) ?></div>
                </div>
                <div style="font-size: 14px; line-height: 1.6; color: #334155; white-space: pre-wrap;"><?= htmlspecialchars($r['message']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Admin Reply Form -->
    <div class="panel-card" style="padding: 24px;">
        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 16px;">
            <i class="fas fa-reply" style="color: #1b5eaf;"></i> Reply to Client
        </h3>
        <form method="POST" action="">
            <input type="hidden" name="action" value="reply_ticket">
            <input type="hidden" name="ticket_id" value="<?= $ticket['id'] ?>">

            <!-- Predefined Canned Responses Selector -->
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 14px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                <label style="font-size: 13px; font-weight: 700; color: #334155; display: inline-flex; align-items: center; gap: 6px; margin: 0;">
                    <i class="fas fa-magic" style="color: #0284c7;"></i> Canned Responses (Predefined Replies):
                </label>
                <select id="cannedReplySelect" onchange="insertCannedReply(this.value)" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 12.5px; background: #fff; font-weight: 600; color: #0f172a; cursor: pointer; min-width: 280px;">
                    <option value="">-- Select Predefined Reply to Insert --</option>
                    <option value="dns">1. DNS Propagation Notice (24-48 hrs)</option>
                    <option value="payment">2. Payment Verification &amp; Account Activation</option>
                    <option value="cpanel">3. cPanel Credentials &amp; Default Nameservers</option>
                    <option value="epp">4. Domain EPP / Auth Code &amp; Transfer Info</option>
                    <option value="reseller">5. Reseller API &amp; White-Label Module Setup</option>
                    <option value="resolved">6. Issue Resolved &amp; Ticket Closing</option>
                    <?php
                    try {
                        $dbMacros = $db->query("SELECT id, name, reply FROM tblticketpredefinedreplies ORDER BY id DESC")->fetchAll();
                    } catch (\Throwable $e) { $dbMacros = []; }
                    foreach ($dbMacros as $dm): ?>
                        <option value="db_<?= (int)$dm['id'] ?>">Macro: <?= htmlspecialchars($dm['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div style="margin-bottom: 14px;">
                <textarea id="ticketReplyBox" name="message" required rows="7" placeholder="Type your response to the customer here or choose a predefined response above..." style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 14px; font-family: inherit; box-sizing: border-box; line-height: 1.5;"></textarea>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <label style="font-size: 13px; font-weight: 700; color: #475569;">Set Status To:</label>
                    <select name="status" style="padding: 7px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: #fff;">
                        <option value="Answered" selected>Answered</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Closed">Closed</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary-admin">
                    <i class="fas fa-paper-plane"></i> Send Reply
                </button>
            </div>
        </form>
    </div>

    <script>
    var clientName = <?= json_encode($ticket['name'] ?: 'Valued Client') ?>;
    var adminStaff = <?= json_encode($adminUser ?: 'Staff Admin') ?>;

    var cannedTemplates = {
        dns: "Dear " + clientName + ",\n\nThank you for reaching out to Faridpur Web Host Support.\n\nPlease note that any newly updated nameservers or DNS records require between 2 to 24 hours (up to 48 hours in rare cases) to fully propagate across worldwide ISP root resolvers.\n\nYou can track the live propagation status of your domain records globally at https://dnschecker.org/\n\nIf you still experience issues after this propagation timeframe, kindly clear your local browser cache or restart your internet router, and feel free to update us.\n\nBest regards,\n" + adminStaff + "\nFaridpur Web Host Technical Support",

        payment: "Dear " + clientName + ",\n\nThank you for providing your payment details.\n\nWe have successfully verified your transaction (bKash/Nagad), and your invoice has been marked as Paid. Any associated hosting package or domain service has now been activated automatically and is ready for use.\n\nYou can review your active services and download the official payment receipt directly from your Client Area:\nhttps://faridpurwebhost.com/clientarea.php\n\nBest regards,\n" + adminStaff + "\nFaridpur Web Host Billing Team",

        cpanel: "Dear " + clientName + ",\n\nHere are the connection details and standard nameservers for your hosting account:\n\n. Primary Nameserver 1: us6.myfastdns.com\n. Primary Nameserver 2: us7.myfastdns.com\n\nYou can access your cPanel dashboard directly from your client area under Services > Manage Product, or via:\nhttps://faridpurwebhost.com:2083\n\nPlease ensure your domain nameservers are pointing to the servers above for your website and email services to function properly.\n\nBest regards,\n" + adminStaff + "\nFaridpur Web Host Support Team",

        epp: "Dear " + clientName + ",\n\nRegarding your domain transfer request:\n\nTo initiate an outgoing or incoming domain transfer, please ensure the following:\n1. Your domain is unlocked (Registrar Lock disabled).\n2. WHOIS Privacy / ID Protection is disabled so verification emails can reach your registrant contact.\n3. The domain has been active for more than 60 days following ICANN guidelines.\n\nYour domain Auth/EPP transfer code can be obtained directly from your domain management overview in the client area or will be provided upon your confirmation.\n\nBest regards,\n" + adminStaff + "\nFaridpur Web Host Domain Operations",

        reseller: "Dear " + clientName + ",\n\nThank you for partnering with the Faridpur Web Host Domain Reseller Program!\n\nYou can download the official white-label WHMCS registrar module directly from your Reseller Portal:\nhttps://faridpurwebhost.com/clientarea.php?action=domain_reseller\n\nModule Setup Highlights:\n1. Upload the 'FaridpurReseller' directory to your WHMCS at modules/registrars/\n2. In Setup > Products/Services > Domain Registrars, activate 'Faridpur Web Host Reseller'.\n3. Enter your Reseller API Key and your registered email address.\n4. Save settings and your WHMCS will automatically register and manage domains at your discounted wholesale rates!\n\nBest regards,\n" + adminStaff + "\nFaridpur Web Host Reseller Desk",

        resolved: "Dear " + clientName + ",\n\nWe are pleased to inform you that the issue reported in this ticket has been successfully resolved.\n\nPlease verify on your end and let us know if everything is functioning as expected. If no further assistance is needed, this ticket will automatically close, but you can reply at any time to reopen it.\n\nThank you for choosing Faridpur Web Host!\n\nBest regards,\n" + adminStaff + "\nFaridpur Web Host Support Team"
    };
    <?php foreach (($dbMacros ?? []) as $dm): ?>
    cannedTemplates["db_<?= (int)$dm['id'] ?>"] = <?= json_encode($dm['reply']) ?>;
    <?php endforeach; ?>

    function insertCannedReply(key) {
        if (!key || !cannedTemplates[key]) return;
        var box = document.getElementById('ticketReplyBox');
        if (box) {
            box.value = cannedTemplates[key];
            box.focus();
        }
    }
    </script>

<?php
    AdminLayout::footer();
    exit;
}

// TICKET LIST VIEW
$statusFilter = trim($_GET['status'] ?? '');
$search = trim($_GET['q'] ?? '');

$sql = "
    SELECT t.*, d.name AS dept_name, CONCAT(c.firstname, ' ', c.lastname) AS client_name, c.email AS client_email
    FROM tbltickets t
    LEFT JOIN tblticketdepartments d ON t.did = d.id
    LEFT JOIN tblclients c ON t.userid = c.id
    WHERE 1=1
";
$params = [];

if (!empty($statusFilter)) {
    $sql .= " AND t.status = ?";
    $params[] = $statusFilter;
}

if (!empty($search)) {
    $sql .= " AND (t.title LIKE ? OR t.tid LIKE ? OR t.name LIKE ? OR t.email LIKE ?)";
    $term = "%{$search}%";
    $params = array_merge($params, [$term, $term, $term, $term]);
}

$sql .= " ORDER BY t.id DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$tickets = $stmt->fetchAll();

$allClients = $db->query("SELECT id, firstname, lastname, email FROM tblclients ORDER BY id DESC")->fetchAll();
$departments = $db->query("SELECT id, name FROM tblticketdepartments ORDER BY id ASC")->fetchAll();

AdminLayout::header("Support Tickets", "tickets");
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">Support Desk</h1>
        <p style="font-size: 13.5px; color: #64748b; margin: 0;">Total <?= count($tickets) ?> customer support tickets</p>
    </div>

    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <form method="GET" action="" style="display: flex; gap: 8px;">
            <select name="status" onchange="this.form.submit()" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: #fff;">
                <option value="">All Statuses</option>
                <option value="Open" <?= $statusFilter === 'Open' ? 'selected' : '' ?>>Open</option>
                <option value="Customer-Reply" <?= $statusFilter === 'Customer-Reply' ? 'selected' : '' ?>>Customer-Reply</option>
                <option value="Answered" <?= $statusFilter === 'Answered' ? 'selected' : '' ?>>Answered</option>
                <option value="Closed" <?= $statusFilter === 'Closed' ? 'selected' : '' ?>>Closed</option>
            </select>
            <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Ticket #, subject, client..." style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 220px;">
            <button type="submit" class="btn-topbar"><i class="fas fa-search"></i></button>
            <?php if (!empty($search) || !empty($statusFilter)): ?>
                <a href="tickets.php" class="btn-topbar">Reset</a>
            <?php endif; ?>
        </form>
        <button type="button" onclick="document.getElementById('createTicketModal').style.display='flex'" style="background: #0284c7; color: #fff; border: none; padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
            <i class="fas fa-plus-circle"></i> Create New Ticket
        </button>
    </div>
</div>

<?php if (!empty($msg)): ?>
    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; padding: 12px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px;">
        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<!-- Table Card -->
<div class="panel-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Ticket #</th>
                <th>Subject</th>
                <th>Client</th>
                <th>Department</th>
                <th>Urgency</th>
                <th>Status</th>
                <th>Last Reply</th>
                <th style="text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($tickets)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: #64748b;">
                        No support tickets found matching your criteria.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($tickets as $t): ?>
                    <tr>
                        <td>
                            <strong style="color: #0f172a; font-size: 14px;">#<?= htmlspecialchars($t['tid']) ?></strong>
                        </td>
                        <td>
                            <a href="tickets.php?id=<?= $t['id'] ?>" style="font-weight: 700; color: #0f172a; text-decoration: none; font-size: 14px;">
                                <?= htmlspecialchars($t['title']) ?>
                            </a>
                        </td>
                        <td>
                            <a href="clients.php?q=<?= urlencode($t['email']) ?>" style="font-weight: 600; color: #1b5eaf; text-decoration: none;">
                                <?= htmlspecialchars($t['name']) ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($t['dept_name'] ?? 'General') ?></td>
                        <td>
                            <span style="font-weight: 700; color: <?= $t['urgency'] === 'High' ? '#dc2626' : '#64748b' ?>;">
                                <?= htmlspecialchars($t['urgency']) ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge-status badge-<?= strtolower($t['status']) ?>">
                                <?= htmlspecialchars($t['status']) ?>
                            </span>
                        </td>
                        <td style="font-size: 12.5px; color: #64748b;"><?= htmlspecialchars($t['lastreply'] ?: $t['date']) ?></td>
                        <td style="text-align: right;">
                            <a href="tickets.php?id=<?= $t['id'] ?>" class="btn-sm-act" style="background: #1b5eaf; color: #fff; border-color: #1b5eaf;">
                                <i class="fas fa-reply"></i> Open / Reply
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Create New Ticket Modal -->
<div id="createTicketModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#fff; border-radius:14px; max-width:580px; width:100%; padding:24px; max-height:92vh; overflow-y:auto;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; border-bottom:1px solid #e2e8f0; padding-bottom:12px;">
            <h3 style="margin:0; font-size:16px; font-weight:800; color:#0f172a;"><i class="fas fa-ticket-alt" style="color:#0284c7; margin-right:6px;"></i> Create New Support Ticket</h3>
            <button type="button" onclick="document.getElementById('createTicketModal').style.display='none'" style="background:none; border:none; font-size:20px; color:#94a3b8; cursor:pointer;">&times;</button>
        </div>
        <form method="POST" action="tickets.php" style="margin:0;">
            <input type="hidden" name="action" value="create_ticket">
            <div style="margin-bottom:12px;">
                <label style="font-size:12.5px; font-weight:700; color:#334155; display:block; margin-bottom:4px;">Client *</label>
                <select name="userid" required style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;">
                    <option value="">-- Select Client --</option>
                    <?php foreach ($allClients as $c): ?>
                        <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['firstname'] . ' ' . $c['lastname']) ?> (<?= htmlspecialchars($c['email']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
                <div>
                    <label style="font-size:12.5px; font-weight:700; color:#334155; display:block; margin-bottom:4px;">Department</label>
                    <select name="did" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;">
                        <?php foreach ($departments as $dp): ?>
                            <option value="<?= (int)$dp['id'] ?>"><?= htmlspecialchars($dp['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label style="font-size:12.5px; font-weight:700; color:#334155; display:block; margin-bottom:4px;">Priority</label>
                    <select name="urgency" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;">
                        <option value="Low">Low</option>
                        <option value="Medium" selected>Medium</option>
                        <option value="High">High</option>
                    </select>
                </div>
            </div>
            <div style="margin-bottom:12px;">
                <label style="font-size:12.5px; font-weight:700; color:#334155; display:block; margin-bottom:4px;">Subject *</label>
                <input type="text" name="title" required placeholder="Enter ticket subject..." style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px; box-sizing:border-box;">
            </div>
            <div style="margin-bottom:12px;">
                <label style="font-size:12.5px; font-weight:700; color:#334155; display:block; margin-bottom:4px;">Message *</label>
                <textarea name="message" required rows="6" placeholder="Write the ticket message..." style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px; box-sizing:border-box; font-family:inherit;"></textarea>
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:inline-flex; align-items:center; gap:8px; font-size:13px; font-weight:600; color:#0f172a; cursor:pointer;">
                    <input type="checkbox" name="send_email" value="1" checked> Send email notification to client
                </label>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('createTicketModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" style="background:#0284c7; color:#fff; border:none; padding:9px 18px; border-radius:8px; font-weight:700; cursor:pointer;"><i class="fas fa-paper-plane"></i> Open Ticket</button>
            </div>
        </form>
    </div>
</div>

<?php AdminLayout::footer(); ?>
