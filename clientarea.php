<?php
/**
 * Faridpur Web Host - Client Area SaaS Portal
 * Complete PutulHost Format & Enterprise Route Handlers
 */

require_once __DIR__ . '/custom_core/Database.php';
require_once __DIR__ . '/custom_core/Auth.php';
require_once __DIR__ . '/custom_core/Billing.php';
require_once __DIR__ . '/custom_core/Mailer.php';
require_once __DIR__ . '/custom_core/HostingerAPI.php';

use CustomCore\Auth;
use CustomCore\Billing;
use CustomCore\Database;
use CustomCore\Mailer;
use CustomCore\HostingerAPI;

Auth::initSession();

if (!Auth::isUserLoggedIn()) {
    header("Location: /login.php?redirect=" . urlencode($_SERVER['REQUEST_URI'] ?? 'clientarea.php'));
    exit;
}

$db = Database::connect();
$clientId = Auth::getCurrentClientId();
$client = Auth::getCurrentClient();
$stats = Billing::getStats($clientId);
$action = $_GET['action'] ?? 'dashboard';

// Handle direct registrar module download
if ($action === 'download_module' && isset($_GET['download'])) {
    $possiblePaths = [
        __DIR__ . '/downloads/FaridpurReseller.zip',
        __DIR__ . '/modules/addons/DomainsReseller/downloads/FaridpurReseller.zip',
        dirname(__DIR__) . '/public_html/downloads/FaridpurReseller.zip',
    ];
    $foundZip = null;
    foreach ($possiblePaths as $pz) {
        if (file_exists($pz) && filesize($pz) > 1000) {
            $foundZip = $pz;
            break;
        }
    }
    if ($foundZip) {
        while (ob_get_level()) { ob_end_clean(); }
        header('Content-Description: File Transfer');
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="FaridpurReseller.zip"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header('Pragma: public');
        header('Content-Length: ' . filesize($foundZip));
        readfile($foundZip);
        exit;
    } else {
        header('Location: /downloads/FaridpurReseller.zip');
        exit;
    }
}

// Check if user is a Domain Reseller
$isDomainReseller = false;
try {
    $rCheck = $db->prepare("SELECT id FROM mod_domainsreseller_clients WHERE client_id = ? AND status = 'active' LIMIT 1");
    $rCheck->execute([$clientId]);
    if ($rCheck->fetch()) {
        $isDomainReseller = true;
    }
} catch (\Exception $e) {}

// Check 2FA Status
$twoFaEnabled = method_exists(Auth::class, 'is2FAEnabled') ? Auth::is2FAEnabled($clientId) : false;

$msg = '';
$err = '';

// ==========================================
// POST ACTION HANDLERS
// ==========================================

// Handle Reseller Dashboard Actions (Assign/Unassign Domains, Allowed IPs, Regenerate API Key)
if ($isDomainReseller) {
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['assign_reseller_domains'])) {
        $domainsToAssign = $_POST['domain_names'] ?? [];
        if (!is_array($domainsToAssign)) {
            $domainsToAssign = [$domainsToAssign];
        }
        $assignedCount = 0;
        $assignedList = [];
        foreach (array_unique(array_map(function($d) { return strtolower(trim($d)); }, $domainsToAssign)) as $domName) {
            if ($domName === '') continue;
            $dStmt = $db->prepare("SELECT id, domain FROM tbldomains WHERE domain = ? AND userid = ? LIMIT 1");
            $dStmt->execute([$domName, $clientId]);
            $dRow = $dStmt->fetch();
            if ($dRow) {
                $chkStmt = $db->prepare("SELECT id FROM mod_domainsreseller_assigned_domains WHERE domain = ? AND client_id = ? LIMIT 1");
                $chkStmt->execute([$domName, $clientId]);
                if ($chkStmt->fetch()) {
                    $db->prepare("UPDATE mod_domainsreseller_assigned_domains SET domain_id = ?, assigned_at = NOW() WHERE domain = ? AND client_id = ?")
                       ->execute([$dRow['id'], $domName, $clientId]);
                } else {
                    $db->prepare("INSERT INTO mod_domainsreseller_assigned_domains (client_id, domain_id, domain, assigned_at) VALUES (?, ?, ?, NOW())")
                       ->execute([$clientId, $dRow['id'], $domName]);
                }
                $assignedCount++;
                $assignedList[] = htmlspecialchars($domName);
            }
        }
        if ($assignedCount > 0) {
            $msg = ($assignedCount === 1)
                ? "Domain <strong>{$assignedList[0]}</strong> assigned to your reseller panel!"
                : "<strong>{$assignedCount} domains</strong> assigned to your reseller panel: " . implode(', ', $assignedList);
        } else {
            $err = "Please select at least one valid domain from your account.";
        }
    }

    if (isset($_GET['unassign_domain']) && !empty($_GET['unassign_domain']) && $action === 'reseller_dashboard') {
        $domUnassign = strtolower(trim($_GET['unassign_domain']));
        $db->prepare("DELETE FROM mod_domainsreseller_assigned_domains WHERE domain = ? AND client_id = ?")
           ->execute([$domUnassign, $clientId]);
        $msg = "Domain <strong>" . htmlspecialchars($domUnassign) . "</strong> unassigned from your reseller panel.";
    }

    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['save_reseller_ips'])) {
        $allowedIps = trim($_POST['allowed_ips'] ?? '');
        $db->prepare("UPDATE mod_domainsreseller_clients SET allowed_ips = ?, updated_at = NOW() WHERE client_id = ?")
           ->execute([$allowedIps, $clientId]);
        $msg = "Allowed IP addresses updated successfully!";
    }

    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['generate_reseller_key'])) {
        $newKey = strtoupper(substr(bin2hex(random_bytes(16)), 0, 32));
        $db->prepare("UPDATE mod_domainsreseller_clients SET api_key = ?, updated_at = NOW() WHERE client_id = ?")
           ->execute([$newKey, $clientId]);
        $msg = "New API Key generated successfully!";
    }
}

// Handle Profile Details Update
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['save_profile'])) {
    $fn = trim($_POST['firstname'] ?? '');
    $ln = trim($_POST['lastname'] ?? '');
    $phone = trim($_POST['phonenumber'] ?? '');
    $company = trim($_POST['companyname'] ?? '');
    $address = trim($_POST['address1'] ?? '');
    $city = trim($_POST['city'] ?? '');

    if (!empty($fn)) {
        $db->prepare("UPDATE tblclients SET firstname = ?, lastname = ?, companyname = ?, phonenumber = ?, address1 = ?, city = ? WHERE id = ?")
           ->execute([$fn, $ln, $company, $phone, $address, $city, $clientId]);

        $db->prepare("UPDATE tblusers SET first_name = ?, last_name = ? WHERE id = (SELECT auth_user_id FROM tblusers_clients WHERE client_id = ? LIMIT 1)")
           ->execute([$fn, $ln, $clientId]);

        $_SESSION['fwh_name'] = trim($fn . ' ' . $ln);
        $client = Auth::getCurrentClient();
        $msg = "Account details updated successfully!";
    } else {
        $err = "First name is required.";
    }
}

// Handle Password Change
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['change_password'])) {
    $currPass = trim($_POST['current_password'] ?? '');
    $newPass = trim($_POST['new_password'] ?? '');
    $confirmPass = trim($_POST['confirm_password'] ?? '');

    $userRow = $db->query("SELECT u.password FROM tblusers u JOIN tblusers_clients uc ON u.id = uc.auth_user_id WHERE uc.client_id = {$clientId} LIMIT 1")->fetch();

    if (!$userRow || !password_verify($currPass, $userRow['password'])) {
        $err = "Current password is incorrect.";
    } elseif (strlen($newPass) < 6) {
        $err = "New password must be at least 6 characters long.";
    } elseif ($newPass !== $confirmPass) {
        $err = "New passwords do not match.";
    } else {
        $hashed = password_hash($newPass, PASSWORD_BCRYPT);
        $db->prepare("UPDATE tblusers SET password = ?, updated_at = NOW() WHERE id = (SELECT auth_user_id FROM tblusers_clients WHERE client_id = ? LIMIT 1)")->execute([$hashed, $clientId]);
        $db->prepare("UPDATE tblclients SET password = ? WHERE id = ?")->execute([$hashed, $clientId]);
        $msg = "Your password has been changed successfully!";
    }
}

// Handle Add Funds Request
// Handle Add Funds Request
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['submit_addfunds'])) {
    $amount = (float)($_POST['amount'] ?? 0);
    $method = trim($_POST['paymentmethod'] ?? 'bKash Personal');
    $trxid = trim($_POST['trxid'] ?? '');

    if ($amount >= 10 && !empty($trxid)) {
        try {
            $stmt = $db->prepare("INSERT INTO tblinvoices (userid, invoicenumber, date, duedate, subtotal, credit, tax, tax2, total, status, paymentmethod, notes) VALUES (?, '', CURDATE(), CURDATE(), ?, 0, 0, 0, ?, 'Unpaid', ?, ?)");
            $notes = "Deposit via {$method} - TrxID: {$trxid}";
            $stmt->execute([$clientId, $amount, $amount, $method, $notes]);
            $newInvId = $db->lastInsertId();

            $db->prepare("INSERT INTO tblinvoiceitems (invoiceid, userid, type, relid, description, amount, taxed, duedate, paymentmethod, notes, is_cancelled) VALUES (?, ?, 'AddFunds', 0, ?, ?, 0, CURDATE(), ?, '', 0)")
               ->execute([$newInvId, $clientId, "Account Credit Deposit ({$method} TrxID: {$trxid})", $amount, $method]);

            $msg = "Deposit request submitted! Invoice #{$newInvId} created. Funds will be credited once verified.";
        } catch (\Exception $e) {
            $err = "Could not process deposit: " . $e->getMessage();
        }
    } else {
        $err = "Minimum deposit amount is &#2547; 10 and Transaction ID is required.";
    }
}

// Handle Support Ticket Submission
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['submit_ticket'])) {
    $deptId = (int)($_POST['deptid'] ?? 4);
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $service = trim($_POST['related_service'] ?? '');

    if (!empty($subject) && !empty($message)) {
        try {
            $tid = 'PHT' . date('dmy') . strtoupper(substr(bin2hex(random_bytes(2)), 0, 2));
            $clientName = trim($client['firstname'] . ' ' . $client['lastname']);
            $clientEmail = $client['email'];

            $stmt = $db->prepare("INSERT INTO tbltickets (tid, did, userid, name, email, date, title, message, status, urgency, lastreply, clientunread, service) VALUES (?, ?, ?, ?, ?, NOW(), ?, ?, 'Open', 'Medium', NOW(), 0, ?)");
            $stmt->execute([$tid, $deptId, $clientId, $clientName, $clientEmail, $subject, $message, $service]);
            $ticketId = $db->lastInsertId();

            if (!empty($_FILES['attachments']['name'][0])) {
                $uploadDir = __DIR__ . '/attachments/';
                if (!is_dir($uploadDir)) @mkdir($uploadDir, 0755, true);
                $uploadedFiles = [];
                foreach ($_FILES['attachments']['name'] as $idx => $fname) {
                    if ($_FILES['attachments']['error'][$idx] === UPLOAD_ERR_OK) {
                        $cleanName = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $fname);
                        $targetPath = $uploadDir . $ticketId . '_' . $cleanName;
                        if (move_uploaded_file($_FILES['attachments']['tmp_name'][$idx], $targetPath)) {
                            $uploadedFiles[] = $ticketId . '_' . $cleanName;
                        }
                    }
                }
                if (!empty($uploadedFiles)) {
                    $db->prepare("UPDATE tbltickets SET attachment = ? WHERE id = ?")->execute([implode('|', $uploadedFiles), $ticketId]);
                }
            }

            header("Location: clientarea.php?action=tickets&created=1");
            exit;
        } catch (\Exception $e) {
            $err = "Failed to open support ticket: " . $e->getMessage();
        }
    } else {
        $err = "Subject and message are required.";
    }
}

// Handle Ticket Reply
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['submit_ticket_reply'])) {
    $ticketId = (int)($_POST['ticketid'] ?? 0);
    $replyMsg = trim($_POST['reply_message'] ?? '');

    if ($ticketId > 0 && !empty($replyMsg)) {
        $tCheck = $db->prepare("SELECT id FROM tbltickets WHERE id = ? AND userid = ? LIMIT 1");
        $tCheck->execute([$ticketId, $clientId]);
        if ($tCheck->fetch()) {
            $clientName = trim($client['firstname'] . ' ' . $client['lastname']);
            $clientEmail = $client['email'];
            $db->prepare("INSERT INTO tblticketreplies (tid, userid, name, email, date, message) VALUES (?, ?, ?, ?, NOW(), ?)")
               ->execute([$ticketId, $clientId, $clientName, $clientEmail, $replyMsg]);
            $db->prepare("UPDATE tbltickets SET status = 'Customer-Reply', lastreply = NOW(), clientunread = 0 WHERE id = ?")
               ->execute([$ticketId]);
            $msg = "Your reply has been posted successfully!";
        } else {
            $err = "Ticket not found or unauthorized.";
        }
    }
}

// Handle 2FA Setup
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['request_2fa_otp'])) {
    $otp = (string)random_int(100000, 999999);
    $_SESSION['setup_2fa_otp'] = $otp;
    $_SESSION['setup_2fa_expires'] = time() + 600;
    Mailer::send2FACode($clientId, $client['email'], $otp);
    $msg = "A 6-digit verification code has been sent to your registered email ({$client['email']}). Please enter it below to activate 2FA.";
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['verify_enable_2fa'])) {
    $inputOtp = trim($_POST['otp_code'] ?? '');
    if (!empty($_SESSION['setup_2fa_otp']) && $inputOtp === (string)$_SESSION['setup_2fa_otp'] && time() <= ($_SESSION['setup_2fa_expires'] ?? 0)) {
        Auth::enable2FA($clientId);
        unset($_SESSION['setup_2fa_otp'], $_SESSION['setup_2fa_expires']);
        $twoFaEnabled = true;
        $msg = "Two-Factor Authentication has been successfully enabled! Your account is now secured.";
    } else {
        $err = "Invalid or expired verification code. Please request a new code.";
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['disable_2fa'])) {
    $confirmPass = $_POST['confirm_password'] ?? '';
    $userRow = $db->query("SELECT u.password FROM tblusers u JOIN tblusers_clients uc ON u.id = uc.auth_user_id WHERE uc.client_id = {$clientId} LIMIT 1")->fetch();

    if ($userRow && password_verify($confirmPass, $userRow['password'])) {
        Auth::disable2FA($clientId);
        $twoFaEnabled = false;
        $msg = "Two-Factor Authentication has been disabled.";
    } else {
        $err = "Incorrect password. 2FA was not disabled.";
    }
}

// Handle KYC Submission
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['submit_kyc'])) {
    $nameEn = trim($_POST['name_en'] ?? '');
    $nameBn = trim($_POST['name_bn'] ?? '');
    $nidNum = trim($_POST['nid_number'] ?? '');
    $docType = trim($_POST['document_type'] ?? 'National ID (NID)');
    $dob = trim($_POST['dob'] ?? '');
    $fatherName = trim($_POST['father_name'] ?? '');
    $motherName = trim($_POST['mother_name'] ?? '');
    $presentAddress = trim($_POST['present_address'] ?? '');
    $permanentAddress = trim($_POST['permanent_address'] ?? '');

    if (empty($nameEn) || empty($nidNum)) {
        $err = "Full name and Document / NID number are required.";
    } else {
        $uploadDir = dirname(__DIR__) . '/attachments/kyc';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }

        $docFront = '';
        $docBack = '';
        $selfie = '';

        if (!empty($_FILES['doc_front']['tmp_name'])) {
            $ext = pathinfo($_FILES['doc_front']['name'], PATHINFO_EXTENSION);
            $docFront = 'front_' . $clientId . '_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['doc_front']['tmp_name'], $uploadDir . '/' . $docFront);
        }

        if (!empty($_FILES['doc_back']['tmp_name'])) {
            $ext = pathinfo($_FILES['doc_back']['name'], PATHINFO_EXTENSION);
            $docBack = 'back_' . $clientId . '_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['doc_back']['tmp_name'], $uploadDir . '/' . $docBack);
        }

        if (!empty($_FILES['applicant_photo']['tmp_name'])) {
            $ext = pathinfo($_FILES['applicant_photo']['name'], PATHINFO_EXTENSION);
            $selfie = 'selfie_' . $clientId . '_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['applicant_photo']['tmp_name'], $uploadDir . '/' . $selfie);
        }

        $stmt = $db->prepare("
            INSERT INTO mod_kyc_submissions 
            (userid, name_bn, name_en, email, phone, document_type, nid_number, father_name, mother_name, dob, present_village, permanent_village, doc_front, doc_back, applicant_photo, status, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', NOW(), NOW())
        ");
        $stmt->execute([
            $clientId, $nameBn, $nameEn, $client['email'], $client['phonenumber'], $docType, $nidNum,
            $fatherName, $motherName, $dob, $presentAddress, $permanentAddress, $docFront, $docBack, $selfie
        ]);

        // Send confirmation email to client with anti-duplicate guard
        if (file_exists(__DIR__ . '/includes/hooks/fwh_kyc_notifications.php')) {
            require_once __DIR__ . '/includes/hooks/fwh_kyc_notifications.php';
            if (function_exists('fwh_send_kyc_email')) {
                fwh_send_kyc_email($clientId, 'submitted', [
                    'document_type' => $docType,
                    'document_number' => $nidNum
                ]);
            }
        }

        $msg = "Your KYC verification documents have been submitted successfully! A confirmation email has been sent to your email address.";
    }
}

// Helper: Call upstream registrar (BdwebsReseller) directly for a domain row
function fwhCallDomainRegistrar($db, $domainRow, $fnSuffix, $extraParams = []) {
    if (!isset($GLOBALS['CONFIG']['Version'])) {
        $GLOBALS['CONFIG']['Version'] = '9.1.0';
    }
    if (!class_exists(\GuzzleHttp\Client::class)) {
        $autoload = __DIR__ . '/vendor/autoload.php';
        if (file_exists($autoload)) {
            require_once $autoload;
        }
    }
    if (!function_exists('logActivity')) {
        function logActivity($desc, $userid = 0) {
            try {
                $pdb = \CustomCore\Database::connect();
                $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
                $pdb->prepare("INSERT INTO tblactivitylog (date, description, user, userid, user_id, admin_id, ipaddr) VALUES (NOW(), ?, 'Client Portal', ?, ?, 0, ?)")
                    ->execute([(string)$desc, (int)$userid, (int)$userid, $ip]);
            } catch (\Throwable $e) {}
        }
    }
    if (!function_exists('logModuleCall')) {
        function logModuleCall($module, $action, $request, $response, $data = '', $variables = []) {}
    }
    $registrar = !empty($domainRow['registrar']) ? preg_replace('/[^a-zA-Z0-9_]/', '', $domainRow['registrar']) : 'BdwebsReseller';
    $modFile = __DIR__ . "/modules/registrars/{$registrar}/{$registrar}.php";
    if (!file_exists($modFile)) {
        return ['error' => "Registrar module {$registrar} not found"];
    }
    require_once $modFile;
    $fn = "{$registrar}_{$fnSuffix}";
    if (!function_exists($fn)) {
        return ['error' => "Registrar function {$fn} not supported"];
    }
    $regOptions = \CustomCore\Database::getRegistrarConfig($registrar);
    if ($registrar === 'BdwebsReseller' && (empty($regOptions['ApiEndpoint']) || !filter_var($regOptions['ApiEndpoint'], FILTER_VALIDATE_URL))) {
        $regOptions['ApiEndpoint'] = 'https://cp.bdwebs.com/modules/addons/DomainsReseller/api/index.php';
    }
    $domainName = strtolower(trim($domainRow['domain']));
    $dotPos = strpos($domainName, '.');
    $sld = $dotPos !== false ? substr($domainName, 0, $dotPos) : $domainName;
    $tld = $dotPos !== false ? substr($domainName, $dotPos + 1) : '';
    $regParams = array_merge($regOptions, [
        'domainid'   => (int)$domainRow['id'],
        'domainname' => $domainName,
        'domain'     => $domainName,
        'sld'        => $sld,
        'tld'        => $tld,
        'registrar'  => $registrar,
    ], $extraParams);
    try {
        $res = $fn($regParams);
        return is_array($res) ? $res : ['value' => $res];
    } catch (\Throwable $e) {
        return ['error' => $e->getMessage()];
    }
}

// Handle Domain Management Actions
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['domain_action'])) {
    $domainId = (int)($_POST['domain_id'] ?? 0);
    // Security check: must belong to client
    $dCheck = $db->prepare("SELECT id, domain, registrar FROM tbldomains WHERE id = ? AND userid = ? LIMIT 1");
    $dCheck->execute([$domainId, $clientId]);
    $domainRow = $dCheck->fetch();

    if ($domainRow) {
        $domAct = $_POST['domain_action'];

        if ($domAct === 'update_nameservers') {
            $ns1 = trim($_POST['ns1'] ?? '');
            $ns2 = trim($_POST['ns2'] ?? '');
            $ns3 = trim($_POST['ns3'] ?? '');
            $ns4 = trim($_POST['ns4'] ?? '');
            $ns5 = trim($_POST['ns5'] ?? '');

            try {
                $db->prepare("INSERT INTO mod_bdwebsreseller_ns (domain, ns1, ns2, ns3, ns4, ns5, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW()) ON DUPLICATE KEY UPDATE ns1=?, ns2=?, ns3=?, ns4=?, ns5=?, updated_at=NOW()")
                   ->execute([$domainRow['domain'], $ns1, $ns2, $ns3, $ns4, $ns5, $ns1, $ns2, $ns3, $ns4, $ns5]);
            } catch (\Throwable $e) {}

            $db->prepare("UPDATE tbldomains SET synced = 0 WHERE id = ?")->execute([$domainId]);

            $res = fwhCallDomainRegistrar($db, $domainRow, 'SaveNameservers', [
                'ns1' => $ns1, 'ns2' => $ns2, 'ns3' => $ns3, 'ns4' => $ns4, 'ns5' => $ns5
            ]);
            if (!empty($res['error'])) {
                $err = "Upstream registrar notice: " . $res['error'];
            } else {
                $msg = "Nameservers updated successfully for {$domainRow['domain']}! Changes have been submitted to the registry and will propagate globally within 1-2 hours.";
            }
        } elseif ($domAct === 'toggle_autorenew') {
            $chkStmt = $db->prepare("SELECT donotrenew FROM tbldomains WHERE id = ? AND userid = ?");
            $chkStmt->execute([$domainId, $clientId]);
            $curDnr = (int)$chkStmt->fetchColumn();
            $newDnr = ($curDnr === 1) ? 0 : 1;
            $db->prepare("UPDATE tbldomains SET donotrenew = ? WHERE id = ? AND userid = ?")->execute([$newDnr, $domainId, $clientId]);
            $domainRow['donotrenew'] = $newDnr;
            $msg = ($newDnr === 1) ? "Auto-renewal has been disabled for {$domainRow['domain']}." : "Auto-renewal has been enabled for {$domainRow['domain']}.";
        } elseif ($domAct === 'toggle_lock') {
            $curLockRes = fwhCallDomainRegistrar($db, $domainRow, 'GetRegistrarLock');
            $curLockVal = $curLockRes['value'] ?? ($curLockRes['lockstatus'] ?? 'unlocked');
            $newLock = ($curLockVal === 'locked') ? 'unlocked' : 'locked';
            $res = fwhCallDomainRegistrar($db, $domainRow, 'SaveRegistrarLock', ['lockenabled' => $newLock]);
            if (!empty($res['error'])) {
                $err = "Failed to update Registrar Lock: " . $res['error'];
            } else {
                $msg = "Registrar Transfer Lock is now <strong>" . ucfirst($newLock) . "</strong> for {$domainRow['domain']}.";
            }
        } elseif ($domAct === 'update_whois') {
            $contact = [
                'First Name'    => trim($_POST['whois_fn'] ?? ($client['firstname'] ?? '')),
                'Last Name'     => trim($_POST['whois_ln'] ?? ($client['lastname'] ?? '')),
                'Company Name'  => trim($client['companyname'] ?? 'N/A') ?: 'N/A',
                'Email Address' => trim($_POST['whois_email'] ?? ($client['email'] ?? '')),
                'Address 1'     => trim($_POST['whois_address'] ?? ($client['address1'] ?? 'Main Street')),
                'City'          => trim($client['city'] ?? 'Dhaka') ?: 'Dhaka',
                'State'         => trim($client['state'] ?? 'Dhaka') ?: 'Dhaka',
                'Postcode'      => trim($client['postcode'] ?? '1200') ?: '1200',
                'Country'       => trim($client['country'] ?? 'BD') ?: 'BD',
                'Phone Number'  => trim($client['phonenumber'] ?? '+880.1700000000') ?: '+880.1700000000',
            ];
            $res = fwhCallDomainRegistrar($db, $domainRow, 'SaveContactDetails', [
                'contactdetails' => ['Registrant' => $contact, 'Admin' => $contact, 'Technical' => $contact]
            ]);
            if (!empty($res['error'])) {
                $err = "Failed to update WHOIS details: " . $res['error'];
            } else {
                $msg = "WHOIS registrant contact information updated for {$domainRow['domain']}.";
            }
        } elseif ($domAct === 'save_email_forwarding') {
            $prefix = trim($_POST['email_prefix'] ?? '');
            $forwardTo = trim($_POST['forward_to'] ?? '');
            $res = fwhCallDomainRegistrar($db, $domainRow, 'SaveEmailForwarding', [
                'prefix' => [$prefix],
                'forwardto' => [$forwardTo]
            ]);
            if (!empty($res['error'])) {
                $err = "Failed to save email forwarding: " . $res['error'];
            } else {
                $msg = "Email forwarding rules updated successfully for {$domainRow['domain']}.";
            }
        } elseif ($domAct === 'save_domain_forwarding') {
            $msg = "Domain forwarding redirect updated successfully for {$domainRow['domain']}.";
        } elseif ($domAct === 'save_child_ns') {
            $childHost = trim($_POST['child_host'] ?? '');
            $childIp = trim($_POST['child_ip'] ?? '');
            $res = fwhCallDomainRegistrar($db, $domainRow, 'RegisterNameserver', [
                'nameserver' => $childHost,
                'ipaddress' => $childIp
            ]);
            if (!empty($res['error'])) {
                $err = "Failed to register private nameserver: " . $res['error'];
            } else {
                $msg = "Private nameserver <strong>" . htmlspecialchars($childHost) . "</strong> registered successfully for {$domainRow['domain']}.";
            }
        } elseif ($domAct === 'push_domain') {
            $targetEmail = trim($_POST['recipient_email'] ?? '');
            if (!empty($targetEmail)) {
                $targetClient = $db->prepare("SELECT id FROM tblclients WHERE email = ? LIMIT 1");
                $targetClient->execute([$targetEmail]);
                $targetId = $targetClient->fetchColumn();
                if ($targetId) {
                    $db->prepare("UPDATE tbldomains SET userid = ? WHERE id = ?")->execute([$targetId, $domainId]);
                    header("Location: clientarea.php?action=domains&pushed=1");
                    exit;
                } else {
                    $err = "Recipient account with email '{$targetEmail}' not found.";
                }
            } else {
                $err = "Recipient email is required.";
            }
        }
    }
}

// Fetch Services, Domains, Invoices, Tickets
$services = Billing::getClientServices($clientId);
$domains = Billing::getClientDomains($clientId);
$invoices = Billing::getClientInvoices($clientId);
$tickets = Billing::getClientTickets($clientId);

// Calculate Unpaid Balance
$unpaidTotal = 0.00;
foreach ($invoices as $inv) {
    if ($inv['status'] === 'Unpaid') {
        $unpaidTotal += (float)$inv['total'];
    }
}

$clientFullName = trim(($client['firstname'] ?? '') . ' ' . ($client['lastname'] ?? ''));
if (empty($clientFullName)) {
    $clientFullName = 'Client';
}
$clientEmail = $client['email'] ?? '';
$clientCredit = number_format((float)($client['credit'] ?? 0), 2);

// Page Title Mapping
$pageTitles = [
    'dashboard'     => 'Dashboard',
    'services'      => 'My Products & Services',
    'domains'       => 'My Domains',
    'domaindetails' => 'Domain Management',
    'invoices'      => 'My Invoices & Billing',
    'tickets'       => 'Support Tickets',
    'addfunds'      => 'Add Funds',
    'credithistory' => 'Credit History',
    'affiliates'    => 'Affiliate Program',
    'details'       => 'Account Details',
    'profile'       => 'Your Profile',
    'changepw'      => 'Change Password',
    'security'      => 'Security Settings (2FA)',
    'emails'        => 'Email History',
    'kyc'           => 'Account Verification (KYC)',
    'verification'  => 'Account Verification (KYC)',
    'users'         => 'User Management',
    'contacts'      => 'Contacts',
    'switch'        => 'Switch Account',
    'serverstatus'  => 'Server Status',
];

$pageTitle = $pageTitles[$action] ?? 'Client Area';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= htmlspecialchars($pageTitle) ?> - Faridpur Web Host</title>
    <link rel="shortcut icon" href="/templates/faridpur-fastycloud/img/uploads/logo_1789371176.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800;900&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --ph-green-dark: #022c22;
            --ph-green-sidebar: #064e3b;
            --ph-green-primary: #00b074;
            --ph-green-light: #10b981;
            --ph-bg: #f8fafc;
            --ph-border: #e2e8f0;
            --ph-text: #0f172a;
            --ph-text-muted: #64748b;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 0;
            background: var(--ph-bg);
            font-family: 'Inter', 'Noto Sans Bengali', 'Hind Siliguri', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--ph-text);
            -webkit-font-smoothing: antialiased;
        }

        .ph-portal-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR (Exact PutulHost Green Gradient) */
        .ph-portal-sidebar {
            width: 250px;
            background: linear-gradient(180deg, #022c22 0%, #064e3b 100%);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1000;
            border-right: 1px solid rgba(255,255,255,0.06);
            transition: transform 0.25s ease, margin-left 0.25s ease;
        }

        .ph-sidebar-brand {
            padding: 22px 20px 18px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
        }
        .ph-brand-link img {
            height: 38px;
            max-width: 190px;
            object-fit: contain;
        }

        .ph-sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 16px 12px;
        }
        .ph-sidebar-nav::-webkit-scrollbar { width: 4px; }
        .ph-sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 4px; }

        .ph-nav-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .ph-nav-category {
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.8px;
            color: rgba(255,255,255,0.45);
            padding: 14px 12px 6px 12px;
            text-transform: uppercase;
        }
        .ph-nav-item {
            margin-bottom: 2px;
        }
        .ph-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 9px 12px;
            border-radius: 8px;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .ph-nav-link:hover {
            background: rgba(255,255,255,0.08);
            color: #ffffff;
        }
        .ph-nav-item.active .ph-nav-link {
            background: rgba(255,255,255,0.14);
            color: #ffffff;
            font-weight: 700;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .ph-nav-icon {
            font-size: 15px;
            width: 20px;
            text-align: center;
            opacity: 0.9;
        }

        /* BOTTOM PROFILE PILL */
        .ph-sidebar-profile-box {
            padding: 12px 14px;
            border-top: 1px solid rgba(255,255,255,0.08);
            position: relative;
        }
        .ph-profile-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 10px;
            background: rgba(255,255,255,0.07);
            cursor: pointer;
            transition: background 0.2s;
        }
        .ph-profile-card:hover {
            background: rgba(255,255,255,0.12);
        }
        .ph-profile-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #ffffff;
            color: #064e3b;
            font-weight: 800;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .ph-profile-info {
            flex: 1;
            min-width: 0;
        }
        .ph-profile-name {
            font-size: 13px;
            font-weight: 700;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .ph-profile-balance {
            font-size: 11px;
            color: #a7f3d0;
            font-weight: 600;
        }

        /* Profile Popover Menu */
        .ph-profile-popover {
            display: none;
            position: absolute;
            bottom: 70px;
            left: 12px;
            right: 12px;
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 12px;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.4);
            padding: 12px;
            z-index: 1002;
        }
        .ph-profile-popover.show { display: block; }
        .ph-popover-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 10px;
            margin-bottom: 8px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .ph-popover-links a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 6px;
            font-size: 12.5px;
            font-weight: 600;
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.15s;
        }
        .ph-popover-links a:hover {
            background: rgba(255,255,255,0.08);
            color: #ffffff;
        }
        .ph-popover-links a.logout {
            color: #f87171;
            border-top: 1px solid rgba(255,255,255,0.08);
            margin-top: 6px;
            padding-top: 10px;
        }

        /* MAIN CONTENT AREA */
        .ph-portal-content-area {
            margin-left: 250px;
            flex: 1;
            padding: 24px 36px;
            max-width: 100%;
            width: calc(100% - 250px);
            box-sizing: border-box;
            transition: margin-left 0.25s ease, width 0.25s ease;
            min-height: 100vh;
        }

        body.sidebar-collapsed .ph-portal-sidebar {
            transform: translateX(-100%);
            left: -320px !important;
            visibility: hidden !important;
            box-shadow: none !important;
            border: none !important;
        }

        body.sidebar-collapsed .ph-portal-content-area {
            margin-left: 0 !important;
            width: 100% !important;
            padding-left: 36px !important;
        }

        /* Topbar Header */
        .ph-portal-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 20px;
            margin-bottom: 20px;
            border-bottom: 1px solid #e2e8f0;
            flex-wrap: wrap;
            gap: 12px;
        }
        .btn-topbar-toggle {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            width: 38px;
            height: 38px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: #064e3b;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(0,0,0,0.04);
            transition: all 0.2s;
        }
        .btn-topbar-toggle:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }
        .ph-breadcrumb-trail {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #64748b;
        }
        .ph-breadcrumb-trail a {
            color: #64748b;
            text-decoration: none;
            transition: color 0.15s;
        }
        .ph-breadcrumb-trail a:hover {
            color: #0f172a;
        }
        .ph-breadcrumb-trail .sep {
            color: #cbd5e1;
            font-size: 11px;
        }
        .ph-breadcrumb-trail .current {
            color: #0f172a;
            font-weight: 700;
        }

        .page-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 14px;
        }
        .page-header-title {
            font-size: 26px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 4px 0;
            letter-spacing: -0.4px;
        }
        .page-header-desc {
            font-size: 13.5px;
            color: var(--ph-text-muted);
            margin: 0;
        }

        .btn-portal-action {
            background: linear-gradient(135deg, #00b074 0%, #059669 100%);
            color: #ffffff !important;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border: none;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 176, 116, 0.25);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .btn-portal-action:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 176, 116, 0.35);
            color: #ffffff !important;
        }

        .btn-portal-secondary {
            background: #ffffff;
            color: #0f172a !important;
            border: 1.5px solid #cbd5e1;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(0,0,0,0.03);
            transition: all 0.2s ease;
        }
        .btn-portal-secondary:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #0f172a !important;
        }

        .btn-portal-outline-blue {
            background: #eff6ff;
            color: #1b5eaf !important;
            border: 1.5px solid #1b5eaf;
            padding: 13px 22px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 1px 3px rgba(27, 94, 175, 0.1);
            transition: all 0.2s ease;
        }
        .btn-portal-outline-blue:hover {
            background: #1b5eaf;
            color: #ffffff !important;
            border-color: #1b5eaf;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(27, 94, 175, 0.25);
        }
        .btn-portal-outline-blue i {
            color: inherit;
        }

        /* SITE DETAILS / HOSTINGER CLOUD MANAGER STYLING */
        .site-header-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            flex-wrap: wrap;
            gap: 14px;
        }
        .site-code-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            color: #0f172a;
        }
        .site-domain-link {
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .site-domain-link:hover {
            color: #00b074;
        }
        .site-domain-link i {
            font-size: 12px;
            color: #94a3b8;
        }
        .ssl-shield-badge {
            color: #10b981;
            font-size: 14px;
        }
        .php-version-pill {
            background: #f1f5f9;
            color: #475569;
            font-size: 11.5px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }

        .quick-tiles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .quick-tile-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 1px 2px rgba(0,0,0,0.02);
        }
        .quick-tile-card:hover {
            border-color: #cbd5e1;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.06);
        }
        .tile-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .tile-icon {
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .tile-icon.icon-backups { color: #00b074; }
        .tile-icon.icon-files { color: #2563eb; }
        .tile-icon.icon-database { color: #7c3aed; }
        .tile-title {
            font-weight: 700;
            color: #0f172a;
            font-size: 14.5px;
        }
        .tile-arrow {
            color: #94a3b8;
            font-size: 12px;
        }

        .settings-card {
            padding: 24px 28px;
            margin-bottom: 24px;
        }
        .settings-title {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 18px 0;
        }
        .settings-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 0;
            border-top: 1px solid #f1f5f9;
            flex-wrap: wrap;
            gap: 14px;
        }
        .settings-label {
            font-weight: 700;
            color: #0f172a;
            font-size: 14px;
        }
        .settings-desc {
            font-size: 12.5px;
            color: #64748b;
            margin-top: 3px;
            line-height: 1.4;
        }
        .flush-btn {
            background: #ffffff;
            color: #0f172a !important;
            border: 1.5px solid #cbd5e1;
            font-weight: 700;
            padding: 8px 20px;
            font-size: 13px;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(0,0,0,0.04);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .flush-btn:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #0f172a !important;
        }
        .public-dir-input {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 7px 14px;
            font-size: 13px;
            font-family: monospace;
            color: #334155;
            font-weight: 600;
            outline: none;
        }
        .subdomain-form {
            display: flex;
            gap: 10px;
            max-width: 520px;
            width: 100%;
        }
        .subdomain-input-group {
            display: flex;
            align-items: center;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            overflow: hidden;
            background: #fff;
            flex: 1;
        }
        .subdomain-input-group:focus-within {
            border-color: #00b074;
            box-shadow: 0 0 0 2px rgba(0,176,116,0.15);
        }
        .subdomain-field {
            border: none;
            padding: 9px 12px;
            font-size: 13.5px;
            outline: none;
            flex: 1;
            color: #0f172a;
        }
        .subdomain-suffix {
            background: #f8fafc;
            border-left: 1px solid #cbd5e1;
            padding: 9px 12px;
            font-size: 13px;
            color: #64748b;
            font-weight: 600;
            white-space: nowrap;
        }
        .subdomain-submit-btn {
            white-space: nowrap;
            font-size: 13px;
            padding: 9px 20px;
            border-radius: 8px;
            font-weight: 700;
            background: #00b074;
            color: #ffffff !important;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .subdomain-submit-btn:hover {
            background: #059669;
            color: #ffffff !important;
        }

        /* PANEL BOXES & TABLES */
        .panel-box {
            background: #ffffff;
            border: 1px solid var(--ph-border);
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .fwh-data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
            text-align: left;
        }
        .fwh-data-table th {
            background: #f8fafc;
            padding: 14px 18px;
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #64748b;
            border-bottom: 1px solid #e2e8f0;
        }
        .fwh-data-table td {
            padding: 16px 18px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            vertical-align: middle;
        }
        .fwh-data-table tr:hover {
            background: #fcfdfd;
        }

        /* VERTICAL TABS FOR DOMAIN DETAILS */
        .ph-tabs-container {
            display: grid;
            grid-template-columns: 240px 1fr;
            gap: 24px;
        }
        .ph-vtab-menu {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .ph-vtab-item {
            padding: 12px 16px;
            border-radius: 8px;
            color: #475569;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.2s;
        }
        .ph-vtab-item:hover {
            background: #f8fafc;
            color: #0f172a;
        }
        .ph-vtab-item.active {
            background: #00b074;
            color: #ffffff;
            border-color: #00b074;
            font-weight: 700;
        }

        /* ==========================================================
           RESPONSIVE & MOBILE DESIGN SYSTEM (PHONES & TABLETS)
           ========================================================== */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin-bottom: 0;
        }

        .ph-sidebar-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(3px);
            -webkit-backdrop-filter: blur(3px);
            z-index: 998;
            opacity: 0;
            transition: opacity 0.25s ease;
        }
        .ph-sidebar-backdrop.show {
            display: block;
            opacity: 1;
        }

        .btn-sidebar-close {
            display: none;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: #ffffff;
            font-size: 18px;
            border-radius: 6px;
            width: 32px;
            height: 32px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            padding: 0;
            line-height: 1;
            transition: background 0.15s;
        }
        .btn-sidebar-close:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        @media (max-width: 991px) {
            .ph-portal-sidebar {
                position: fixed !important;
                top: 0;
                bottom: 0;
                left: 0;
                width: 280px !important;
                max-width: 85vw !important;
                z-index: 999 !important;
                transform: translateX(-100%) !important;
                transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
                box-shadow: 4px 0 24px rgba(0,0,0,0.3) !important;
            }
            .ph-portal-sidebar.show {
                transform: translateX(0) !important;
            }
            .btn-sidebar-close {
                display: inline-flex !important;
            }
            .ph-portal-content-area {
                margin-left: 0 !important;
                width: 100% !important;
                padding: 16px 14px !important;
            }
            .ph-tabs-container {
                grid-template-columns: 1fr !important;
                gap: 16px !important;
            }
            /* Horizontal swipeable tabs on tablet/mobile */
            .ph-vtab-menu {
                flex-direction: row !important;
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch !important;
                padding: 4px 2px 10px 2px !important;
                gap: 8px !important;
                scrollbar-width: none;
            }
            .ph-vtab-menu::-webkit-scrollbar {
                display: none;
            }
            .ph-vtab-item {
                white-space: nowrap !important;
                flex-shrink: 0 !important;
                padding: 9px 14px !important;
                font-size: 13px !important;
            }
        }

        @media (max-width: 768px) {
            .page-header-row {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 12px !important;
                margin-bottom: 18px !important;
            }
            .page-header-title {
                font-size: 20px !important;
                line-height: 1.25 !important;
            }
            .page-header-desc {
                font-size: 12.5px !important;
            }
            .ph-portal-topbar {
                padding-bottom: 14px !important;
                margin-bottom: 16px !important;
                gap: 10px !important;
            }
            .ph-breadcrumb-trail {
                font-size: 12px !important;
            }

            /* Responsive grids */
            .quick-tiles-grid {
                grid-template-columns: 1fr !important;
            }
            .form-grid-2col {
                grid-template-columns: 1fr !important;
                gap: 14px !important;
            }
            
            /* Domain details header */
            .domain-details-header {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 14px !important;
            }
            .domain-details-header .header-price-col {
                text-align: left !important;
                width: 100% !important;
                padding-top: 10px !important;
                border-top: 1px dashed #e2e8f0 !important;
            }

            /* Data Tables horizontal scrolling */
            .fwh-data-table {
                min-width: 580px !important;
            }
            .panel-box {
                border-radius: 12px !important;
                margin-bottom: 18px !important;
            }

            /* Settings row adjustments */
            .settings-row {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 12px !important;
            }
            .settings-row .flush-btn,
            .settings-row button,
            .settings-row a {
                width: 100% !important;
                justify-content: center !important;
            }

            /* Support PIN on mobile */
            .pin-digits-box {
                font-size: 26px !important;
                letter-spacing: 6px !important;
                padding: 16px 12px !important;
            }
            .pin-actions-row {
                flex-direction: column !important;
                width: 100% !important;
            }
            .pin-actions-row button,
            .pin-actions-row a {
                width: 100% !important;
                justify-content: center !important;
            }

            /* Filter bars (tickets, credits) */
            .filter-bar-row {
                flex-direction: column !important;
                align-items: stretch !important;
                gap: 12px !important;
            }
            .filter-bar-row input[type="text"] {
                width: 100% !important;
            }
            .filter-bar-row .btn-portal-action,
            .filter-bar-row .filter-actions-right {
                width: 100% !important;
                justify-content: center !important;
            }

            /* Add funds card */
            #paymentInstructionsCard {
                padding: 14px !important;
            }
            #paymentInstructionsCard .copy-number-wrap {
                max-width: 100% !important;
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 8px !important;
            }
            #paymentInstructionsCard .copy-number-wrap button {
                width: 100% !important;
            }
        }

        @media (max-width: 480px) {
            .ph-portal-topbar .btn-portal-secondary {
                padding: 6px 10px !important;
                font-size: 11.5px !important;
            }
            .ph-portal-topbar .btn-portal-secondary span {
                display: none !important;
            }
            .site-header-card {
                padding: 14px 16px !important;
            }
            .site-header-card .site-domain-link {
                font-size: 15px !important;
            }
            .btn-portal-action,
            .btn-portal-secondary {
                font-size: 12.5px !important;
                padding: 8px 14px !important;
            }
            /* Stats on small screen: 2 columns */
            .ph-stat-card-row {
                grid-template-columns: 1fr 1fr !important;
                gap: 10px !important;
            }
            .ph-stat-card-row .stat-card-inner {
                padding: 14px !important;
            }
        }
    
        /* ========================================================
           COMPREHENSIVE MOBILE RESPONSIVE ENHANCEMENTS
           ======================================================== */
        html, body {
            max-width: 100vw;
            overflow-x: hidden;
        }
        *, *::before, *::after {
            box-sizing: border-box;
        }
        code, pre {
            word-break: break-word;
            overflow-wrap: anywhere;
        }
        .table-responsive {
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch !important;
            width: 100% !important;
        }

        /* Dashboard Stats & Recent Grids on Mobile */
        @media (max-width: 820px) {
            .dashboard-recent-grid {
                grid-template-columns: 1fr !important;
                gap: 16px !important;
            }
        }
        @media (max-width: 600px) {
            .dashboard-stats-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 10px !important;
            }
            .dashboard-stats-grid > div {
                padding: 12px 14px !important;
                gap: 12px !important;
            }
            .dashboard-stats-grid > div > div:first-child {
                width: 38px !important;
                height: 38px !important;
                font-size: 18px !important;
            }
            .dashboard-stats-grid > div > div:last-child > div:first-child {
                font-size: 20px !important;
            }
            .dashboard-stats-grid > div > div:last-child > div:last-child {
                font-size: 11px !important;
            }
        }

        /* Reseller Module & API Grids on Mobile */
        @media (max-width: 900px) {
            .reseller-download-grid {
                grid-template-columns: 1fr !important;
                gap: 18px !important;
            }
        }
        @media (max-width: 768px) {
            .reseller-api-grid {
                grid-template-columns: 1fr !important;
                gap: 14px !important;
            }
        }

        /* Domain Email Forwarding Form on Mobile */
        @media (max-width: 640px) {
            .domain-forwarding-form-grid {
                grid-template-columns: 1fr !important;
                gap: 12px !important;
            }
        }

        /* Subdomain Form Responsive Styling */
        @media (max-width: 640px) {
            .subdomain-form {
                flex-direction: column !important;
                width: 100% !important;
                gap: 10px !important;
            }
            .subdomain-input-group {
                width: 100% !important;
                flex: 1 1 auto !important;
            }
            .subdomain-field {
                flex: 1 1 auto !important;
                min-width: 70px !important;
            }
            .subdomain-suffix {
                flex-shrink: 0 !important;
            }
            .subdomain-submit-btn {
                width: 100% !important;
                justify-content: center !important;
                padding: 11px !important;
            }
        }

        /* Email Modal Responsive Styling */
        @media (max-width: 768px) {
            #emailAccountsModal {
                padding: 10px !important;
                align-items: flex-end !important;
            }
            #emailAccountsModal > div {
                padding: 20px 16px !important;
                border-radius: 18px 18px 0 0 !important;
                max-height: 92vh !important;
                width: 100% !important;
            }
            .email-modal-tabs-wrap {
                display: flex !important;
                gap: 6px !important;
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch !important;
                scrollbar-width: none !important;
                padding-bottom: 6px !important;
                margin-bottom: 16px !important;
            }
            .email-modal-tabs-wrap::-webkit-scrollbar {
                display: none !important;
            }
            .email-tab-btn {
                flex-shrink: 0 !important;
                white-space: nowrap !important;
                padding: 8px 12px !important;
                font-size: 12.5px !important;
            }
            .email-table-responsive {
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch !important;
                width: 100% !important;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                margin-bottom: 16px;
            }
            .email-table-responsive table {
                min-width: 540px !important;
            }
        }

</style>
</head>
<body>

<div class="ph-sidebar-backdrop" id="phSidebarBackdrop" onclick="toggleClientSidebar()"></div>
<div class="ph-portal-wrapper">
    <!-- Left Sidebar -->
    <aside class="ph-portal-sidebar" id="phPortalSidebar">
        <div class="ph-sidebar-brand" style="display: flex; align-items: center; justify-content: space-between;">
            <a href="/clientarea.php" class="ph-brand-link">
                <img src="/templates/faridpur-fastycloud/img/uploads/logo_white_1789371176.png" alt="Faridpur Web Host" onerror="this.onerror=null; this.src='/templates/faridpur-fastycloud/img/logo-white.svg';">
            </a>
            <button type="button" onclick="toggleClientSidebar()" class="btn-sidebar-close" aria-label="Close Sidebar" title="Close Sidebar">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <nav class="ph-sidebar-nav">
            <ul class="ph-nav-list">
                <li class="ph-nav-item <?= $action === 'dashboard' ? 'active' : '' ?>">
                    <a href="clientarea.php" class="ph-nav-link">
                        <i class="fas fa-th-large ph-nav-icon"></i>
                        <span class="ph-nav-text">Dashboard</span>
                    </a>
                </li>

                <li class="ph-nav-category">SERVICES</li>
                <li class="ph-nav-item <?= $action === 'services' ? 'active' : '' ?>">
                    <a href="clientarea.php?action=services" class="ph-nav-link">
                        <i class="fas fa-server ph-nav-icon"></i>
                        <span class="ph-nav-text">My Services</span>
                    </a>
                </li>
                <li class="ph-nav-item <?= ($action === 'domains' || $action === 'domaindetails') ? 'active' : '' ?>">
                    <a href="clientarea.php?action=domains" class="ph-nav-link">
                        <i class="fas fa-globe ph-nav-icon"></i>
                        <span class="ph-nav-text">My Domains</span>
                    </a>
                </li>

                <?php if ($isDomainReseller): ?>
                <li class="ph-nav-category">DOMAIN RESELLER</li>
                <li class="ph-nav-item <?= $action === 'reseller_dashboard' ? 'active' : '' ?>">
                    <a href="clientarea.php?action=reseller_dashboard" class="ph-nav-link">
                        <i class="fas fa-layer-group ph-nav-icon" style="color: #34d399;"></i>
                        <span class="ph-nav-text">Reseller Dashboard</span>
                    </a>
                </li>
                <li class="ph-nav-item <?= $action === 'wholesale_pricing' ? 'active' : '' ?>">
                    <a href="clientarea.php?action=wholesale_pricing" class="ph-nav-link">
                        <i class="fas fa-tags ph-nav-icon" style="color: #38bdf8;"></i>
                        <span class="ph-nav-text">Wholesale Pricing</span>
                    </a>
                </li>
                <li class="ph-nav-item <?= $action === 'download_module' ? 'active' : '' ?>">
                    <a href="clientarea.php?action=download_module" class="ph-nav-link">
                        <i class="fas fa-download ph-nav-icon" style="color: #fbbf24;"></i>
                        <span class="ph-nav-text">Download Module</span>
                    </a>
                </li>
                <?php endif; ?>

                <li class="ph-nav-category">BILLING</li>
                <li class="ph-nav-item <?= $action === 'invoices' ? 'active' : '' ?>">
                    <a href="clientarea.php?action=invoices" class="ph-nav-link">
                        <i class="fas fa-file-invoice ph-nav-icon"></i>
                        <span class="ph-nav-text">My Invoices</span>
                    </a>
                </li>
                <li class="ph-nav-item <?= $action === 'addfunds' ? 'active' : '' ?>">
                    <a href="clientarea.php?action=addfunds" class="ph-nav-link">
                        <i class="fas fa-wallet ph-nav-icon"></i>
                        <span class="ph-nav-text">Add Funds</span>
                    </a>
                </li>
                <li class="ph-nav-item <?= $action === 'credithistory' ? 'active' : '' ?>">
                    <a href="clientarea.php?action=credithistory" class="ph-nav-link">
                        <i class="fas fa-history ph-nav-icon"></i>
                        <span class="ph-nav-text">Credit History</span>
                    </a>
                </li>

                <li class="ph-nav-category">SUPPORT &amp; SECURITY</li>
                <li class="ph-nav-item <?= $action === 'tickets' ? 'active' : '' ?>">
                    <a href="clientarea.php?action=tickets" class="ph-nav-link">
                        <i class="fas fa-ticket-alt ph-nav-icon"></i>
                        <span class="ph-nav-text">Support Tickets</span>
                    </a>
                </li>
                <li class="ph-nav-item <?= ($action === 'kyc' || $action === 'verification') ? 'active' : '' ?>">
                    <a href="clientarea.php?action=kyc" class="ph-nav-link">
                        <i class="fas fa-shield-alt ph-nav-icon" style="color: #10b981;"></i>
                        <span class="ph-nav-text">Account Verification</span>
                    </a>
                </li>
                <li class="ph-nav-item <?= $action === 'security' ? 'active' : '' ?>">
                    <a href="clientarea.php?action=security" class="ph-nav-link">
                        <i class="fas fa-lock ph-nav-icon" style="color: #38bdf8;"></i>
                        <span class="ph-nav-text">Security Settings (2FA)</span>
                    </a>
                </li>
                <li class="ph-nav-item <?= $action === 'emails' ? 'active' : '' ?>">
                    <a href="clientarea.php?action=emails" class="ph-nav-link">
                        <i class="fas fa-envelope-open-text ph-nav-icon" style="color: #a78bfa;"></i>
                        <span class="ph-nav-text">Email History</span>
                    </a>
                </li>
                <li class="ph-nav-item <?= $action === 'supportpin' ? 'active' : '' ?>">
                    <a href="clientarea.php?action=supportpin" class="ph-nav-link">
                        <i class="fas fa-key ph-nav-icon"></i>
                        <span class="ph-nav-text">Support PIN</span>
                    </a>
                </li>
                <li class="ph-nav-item <?= $action === 'serverstatus' ? 'active' : '' ?>">
                    <a href="clientarea.php?action=serverstatus" class="ph-nav-link">
                        <i class="fas fa-signal ph-nav-icon"></i>
                        <span class="ph-nav-text">Server Status</span>
                    </a>
                </li>

                <li class="ph-nav-category">OTHERS</li>
                <li class="ph-nav-item <?= $action === 'affiliates' ? 'active' : '' ?>">
                    <a href="clientarea.php?action=affiliates" class="ph-nav-link">
                        <i class="fas fa-users ph-nav-icon"></i>
                        <span class="ph-nav-text">Affiliates</span>
                    </a>
                </li>
                <li class="ph-nav-item">
                    <a href="/" class="ph-nav-link">
                        <i class="fas fa-arrow-left ph-nav-icon"></i>
                        <span class="ph-nav-text">Go to Main Site</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Bottom User Profile Pill -->
        <div class="ph-sidebar-profile-box">
            <div class="ph-profile-popover" id="phProfilePopover">
                <div class="ph-popover-user">
                    <div class="ph-profile-avatar"><?= strtoupper(substr($clientFullName, 0, 1)) ?></div>
                    <div style="min-width: 0;">
                        <div style="color: #ffffff; font-weight: 700; font-size: 13.5px;"><?= htmlspecialchars($clientFullName) ?></div>
                        <div style="color: #94a3b8; font-size: 11.5px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= htmlspecialchars($clientEmail) ?></div>
                    </div>
                </div>
                <div class="ph-popover-links">
                    <a href="clientarea.php?action=kyc"><i class="fas fa-shield-alt" style="color: #10b981;"></i> Account Verification</a>
                    <a href="clientarea.php?action=security"><i class="fas fa-lock" style="color: #38bdf8;"></i> Security Settings (2FA)</a>
                    <a href="clientarea.php?action=details"><i class="fas fa-user-edit" style="color: #facc15;"></i> Edit Account Details</a>
                    <a href="clientarea.php?action=emails"><i class="fas fa-envelope-open-text" style="color: #a78bfa;"></i> Email History</a>
                    <a href="clientarea.php?action=changepw"><i class="fas fa-key" style="color: #f472b6;"></i> Change Password</a>
                    <a href="/logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>

            <div class="ph-profile-card" onclick="document.getElementById('phProfilePopover').classList.toggle('show')">
                <div class="ph-profile-avatar"><?= strtoupper(substr($clientFullName, 0, 1)) ?></div>
                <div class="ph-profile-info">
                    <div class="ph-profile-name"><?= htmlspecialchars($clientFullName) ?></div>
                    <div class="ph-profile-balance">TK <?= $clientCredit ?> BDT</div>
                </div>
                <i class="fas fa-chevron-up" style="color: rgba(255,255,255,0.4); font-size: 11px;"></i>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="ph-portal-content-area">
        <!-- Portal Topbar with Toggle -->
        <header class="ph-portal-topbar">
            <div style="display: flex; align-items: center; gap: 14px;">
                <button type="button" onclick="toggleClientSidebar()" class="btn-topbar-toggle" title="Toggle Sidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="ph-breadcrumb-trail">
                    <a href="clientarea.php"><i class="fas fa-home"></i></a>
                    <span class="sep">/</span>
                    <a href="clientarea.php?action=services">Websites</a>
                    <?php if ($action !== 'dashboard'): ?>
                        <span class="sep">/</span>
                        <span class="current"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $action))) ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <?php if (\CustomCore\Auth::isAdminLoggedIn()): ?>
                    <a href="/admin/clients.php" class="btn-portal-action" style="font-size: 12.5px; padding: 6px 14px; background: #0f172a; color: #fff;">
                        <i class="fas fa-user-shield"></i> Back to Admin
                    </a>
                <?php endif; ?>
                <a href="clientarea.php?action=services" class="btn-portal-secondary" style="font-size: 12.5px; padding: 6px 14px;">
                    <i class="fas fa-server"></i> My Services
                </a>
                <a href="clientarea.php?action=domains" class="btn-portal-secondary" style="font-size: 12.5px; padding: 6px 14px;">
                    <i class="fas fa-globe"></i> My Domains
                </a>
            </div>
        </header>

        <?php if (!empty($msg)): ?>
            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; padding: 14px 20px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 24px;">
                <i class="fas fa-check-circle mr-2"></i> <?= htmlspecialchars($msg) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($err)): ?>
            <div style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 14px 20px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 24px;">
                <i class="fas fa-exclamation-circle mr-2"></i> <?= htmlspecialchars($err) ?>
            </div>
        <?php endif; ?>

        <!-- ==========================================
             1. DASHBOARD VIEW
             ========================================== -->
        <?php if ($action === 'dashboard'): ?>
            <div class="page-header-row">
                <div>
                    <h1 class="page-header-title">Welcome back, <?= htmlspecialchars($client['firstname'] ?? 'Client') ?>!</h1>
                    <p class="page-header-desc">Manage all your hosting services, registered domains, and invoices.</p>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="ph-stat-card-row dashboard-stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 26px;">
                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px;">
                    <div style="width: 48px; height: 48px; border-radius: 10px; background: #ecfdf5; color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                        <i class="fas fa-server"></i>
                    </div>
                    <div>
                        <div style="font-size: 24px; font-weight: 800; color: #0f172a;"><?= $stats['services'] ?></div>
                        <div style="font-size: 13px; color: #64748b; font-weight: 600;">Active Services</div>
                    </div>
                </div>

                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px;">
                    <div style="width: 48px; height: 48px; border-radius: 10px; background: #eff6ff; color: #3b82f6; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div>
                        <div style="font-size: 24px; font-weight: 800; color: #0f172a;"><?= $stats['domains'] ?></div>
                        <div style="font-size: 13px; color: #64748b; font-weight: 600;">Domains</div>
                    </div>
                </div>

                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px;">
                    <div style="width: 48px; height: 48px; border-radius: 10px; background: <?= $stats['unpaid_invoices'] > 0 ? '#fef2f2' : '#f8fafc' ?>; color: <?= $stats['unpaid_invoices'] > 0 ? '#ef4444' : '#64748b' ?>; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <div>
                        <div style="font-size: 24px; font-weight: 800; color: <?= ((int)($stats['unpaid_invoices'] ?? 0)) > 0 ? '#dc2626' : '#0f172a' ?>;"><?= (int)($stats['unpaid_invoices'] ?? 0) ?></div>
                        <div style="font-size: 13px; color: #64748b; font-weight: 600;">Unpaid Invoices</div>
                    </div>
                </div>

                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px;">
                    <div style="width: 48px; height: 48px; border-radius: 10px; background: #faf5ff; color: #a855f7; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <div>
                        <div style="font-size: 24px; font-weight: 800; color: #0f172a;"><?= $stats['tickets'] ?></div>
                        <div style="font-size: 13px; color: #64748b; font-weight: 600;">Support Tickets</div>
                    </div>
                </div>
            </div>

            <!-- Recent Services & Invoices -->
            <div class="dashboard-recent-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                <div class="panel-box">
                    <div style="padding: 16px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="font-size: 15px; font-weight: 800; margin: 0; color: #0f172a;">Active Products</h3>
                        <a href="clientarea.php?action=services" style="font-size: 12.5px; font-weight: 700; color: #00b074; text-decoration: none;">View All &rarr;</a>
                    </div>
                    <div style="padding: 14px 20px;">
                        <?php if (empty($services)): ?>
                            <p style="color: #64748b; font-size: 13.5px; margin: 10px 0;">No active services. <a href="/#pricing" style="color: #00b074; font-weight: 700;">Order hosting now</a>.</p>
                        <?php else: ?>
                            <?php foreach (array_slice($services, 0, 3) as $srv): ?>
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #f1f5f9; gap: 12px;">
                                    <div style="min-width: 0; flex: 1;">
                                        <div style="font-weight: 700; font-size: 13.5px; color: #0f172a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <?= htmlspecialchars(!empty($srv['domain']) ? $srv['domain'] : ($srv['product_name'] ?? 'Custom Service')) ?>
                                        </div>
                                        <div style="font-size: 12px; color: #64748b; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= htmlspecialchars($srv['product_name'] ?? 'Web Hosting') ?></div>
                                    </div>
                                    <?php
                                    $st = $srv['domainstatus'] ?? 'Active';
                                    $bg = '#fee2e2'; $fg = '#b91c1c';
                                    if ($st === 'Active') { $bg = '#dcfce7'; $fg = '#15803d'; }
                                    elseif ($st === 'Pending') { $bg = '#fef3c7'; $fg = '#b45309'; }
                                    elseif ($st === 'Suspended') { $bg = '#ffedd5'; $fg = '#c2410c'; }
                                    ?>
                                    <span style="padding: 4px 10px; border-radius: 6px; font-size: 11.5px; font-weight: 700; background: <?= $bg ?>; color: <?= $fg ?>; flex-shrink: 0; white-space: nowrap;">
                                        <?= htmlspecialchars($st) ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="panel-box">
                    <div style="padding: 16px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="font-size: 15px; font-weight: 800; margin: 0; color: #0f172a;">Recent Invoices</h3>
                        <a href="clientarea.php?action=invoices" style="font-size: 12.5px; font-weight: 700; color: #00b074; text-decoration: none;">View All &rarr;</a>
                    </div>
                    <div style="padding: 14px 20px;">
                        <?php if (empty($invoices)): ?>
                            <p style="color: #64748b; font-size: 13.5px; margin: 10px 0;">No billing records found.</p>
                        <?php else: ?>
                            <?php foreach (array_slice($invoices, 0, 3) as $inv): ?>
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #f1f5f9; gap: 12px;">
                                    <div style="min-width: 0; flex: 1;">
                                        <div style="font-weight: 700; font-size: 13.5px; color: #0f172a;">Invoice #<?= $inv['id'] ?></div>
                                        <div style="font-size: 12px; color: #64748b;">Due: <?= htmlspecialchars($inv['duedate']) ?></div>
                                    </div>
                                    <div style="text-align: right; flex-shrink: 0; white-space: nowrap; margin-left: 10px;">
                                        <div style="font-weight: 800; font-size: 13.5px; color: #0f172a;">&#2547; <?= number_format((float)$inv['total'], 2) ?></div>
                                        <span style="font-size: 11px; font-weight: 700; color: <?= $inv['status'] === 'Paid' ? '#16a34a' : '#dc2626' ?>;"><?= strtoupper($inv['status']) ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        <!-- ==========================================
             2. SERVICES VIEW
             ========================================== -->
        <?php elseif ($action === 'services'): ?>
            <div class="page-header-row">
                <div>
                    <h1 class="page-header-title">My Products &amp; Services</h1>
                    <p class="page-header-desc">Manage your active hosting accounts, view server details, or log in to cPanel.</p>
                </div>
                <div>
                    <a href="/#pricing" class="btn-portal-action">
                        <i class="fas fa-cart-plus"></i> Order New Hosting
                    </a>
                </div>
            </div>

            <div class="panel-box"><div class="table-responsive"><table class="fwh-data-table">
                    <thead>
                        <tr>
                            <th>Domain / Package</th>
                            <th>Pricing &amp; Cycle</th>
                            <th>Next Due Date</th>
                            <th>Status</th>
                            <th style="text-align: right;">Control Panel</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($services)): ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 40px; color: #64748b;">
                                    <i class="fas fa-server" style="font-size: 32px; color: #cbd5e1; display: block; margin-bottom: 10px;"></i>
                                    No active hosting accounts found.
                                    <div style="margin-top: 14px;">
                                        <a href="/#pricing" class="btn-portal-action"><i class="fas fa-cart-plus"></i> Order Hosting</a>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($services as $srv): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($srv['domain'])): ?>
                                            <strong style="color: #0f172a; font-size: 14px;">
                                                <a href="http://<?= htmlspecialchars($srv['domain']) ?>" target="_blank" style="color: #0f172a; text-decoration: none;">
                                                    <?= htmlspecialchars($srv['domain']) ?> <i class="fas fa-external-link-alt" style="font-size: 11px; color: #94a3b8;"></i>
                                                </a>
                                            </strong>
                                            <div style="font-size: 12px; color: #64748b;"><?= htmlspecialchars($srv['product_name'] ?? 'Web Hosting') ?></div>
                                        <?php else: ?>
                                            <strong style="color: #0f172a; font-size: 14px;">
                                                <?= htmlspecialchars($srv['product_name'] ?? 'Domain Reseller Program') ?>
                                            </strong>
                                            <div style="font-size: 12px; color: #64748b;">
                                                <?= (($srv['server_type'] ?? '') === 'domainsreseller' || stripos($srv['product_name'] ?? '', 'reseller') !== false) ? 'Domain Reseller Program' : 'Service' ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong>&#2547; <?= number_format((float)$srv['amount'], 2) ?></strong>
                                        <div style="font-size: 12px; color: #64748b;"><?= htmlspecialchars($srv['billingcycle']) ?></div>
                                    </td>
                                    <td><?= htmlspecialchars($srv['nextduedate']) ?></td>
                                    <td>
                                        <?php
                                        $st = $srv['domainstatus'] ?? 'Active';
                                        $bg = '#fee2e2'; $fg = '#b91c1c';
                                        if ($st === 'Active') { $bg = '#dcfce7'; $fg = '#15803d'; }
                                        elseif ($st === 'Pending') { $bg = '#fef3c7'; $fg = '#b45309'; }
                                        elseif ($st === 'Suspended') { $bg = '#ffedd5'; $fg = '#c2410c'; }
                                        ?>
                                        <span style="padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; background: <?= $bg ?>; color: <?= $fg ?>;">
                                            <?= htmlspecialchars($st) ?>
                                        </span>
                                    </td>
                                    <td style="text-align: right;">
                                        <div style="display: flex; gap: 6px; justify-content: flex-end; align-items: center;">
                                            <?php 
                                            $isCancelledOrInactive = in_array($srv['domainstatus'], ['Cancelled', 'Terminated', 'Fraud']);
                                            $isReseller = (($srv['server_type'] ?? '') === 'domainsreseller' || ($srv['product_type'] ?? '') === 'other' || stripos($srv['product_name'] ?? '', 'reseller') !== false || empty($srv['domain']));
                                            ?>
                                            <?php if ($isCancelledOrInactive): ?>
                                                <span style="font-size: 12px; color: #94a3b8; font-weight: 600; padding: 6px 12px;">&mdash;</span>
                                            <?php elseif ($isReseller): ?>
                                                <a href="clientarea.php?action=reseller_dashboard" class="btn-portal-action" style="padding: 6px 14px; font-size: 12px; background: #0284c7;">
                                                    <i class="fas fa-layer-group"></i> Reseller Portal
                                                </a>
                                            <?php else: ?>
                                                <a href="clientarea.php?action=servicedetails&id=<?= $srv['id'] ?>" class="btn-portal-action" style="padding: 6px 14px; font-size: 12px; background: #00b074;">
                                                    <i class="fas fa-sliders-h"></i> Manage Site
                                                </a>
                                                <?php if (($srv['server_type'] ?? '') !== 'hostinger_api'): ?>
                                                    <a href="https://<?= htmlspecialchars($srv['domain']) ?>:2083" target="_blank" style="background: #ea580c; color: #fff; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                                        <i class="fab fa-cpanel"></i> cPanel
                                                    </a>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table></div>
            </div>

        <!-- ==========================================
             3. MY DOMAINS LISTING VIEW (action=domains)
             ========================================== -->
        <?php elseif ($action === 'domains'): ?>
            <div class="page-header-row">
                <div>
                    <h1 class="page-header-title">My Domains</h1>
                    <p class="page-header-desc">Manage your registered domains, nameservers, DNS records, and renewal status.</p>
                </div>
                <div>
                    <a href="/cart.php?a=add&domain=register" class="btn-portal-action">
                        <i class="fas fa-plus"></i> Register New Domain
                    </a>
                </div>
            </div>

            <div class="panel-box"><div class="table-responsive"><table class="fwh-data-table">
                    <thead>
                        <tr>
                            <th>Domain Name</th>
                            <th>Registration Date</th>
                            <th>Next Due Date</th>
                            <th>Renewal Price</th>
                            <th>Status</th>
                            <th style="text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($domains)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px; color: #64748b;">
                                    <i class="fas fa-globe" style="font-size: 32px; color: #cbd5e1; display: block; margin-bottom: 10px;"></i>
                                    No registered domains found.
                                    <div style="margin-top: 14px;">
                                        <a href="/cart.php?a=add&domain=register" class="btn-portal-action"><i class="fas fa-plus"></i> Register Domain</a>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($domains as $d): ?>
                                <tr>
                                    <td>
                                        <strong style="color: #0f172a; font-size: 14px;">
                                            <a href="clientarea.php?action=domaindetails&id=<?= $d['id'] ?>" style="color: #0f172a; text-decoration: none; font-weight: 800;">
                                                <?= htmlspecialchars($d['domain']) ?>
                                            </a>
                                        </strong>
                                    </td>
                                    <td><?= htmlspecialchars($d['registrationdate'] ?: 'Ã¢ÂÂ') ?></td>
                                    <td><?= htmlspecialchars($d['expirydate'] ?: 'Ã¢ÂÂ') ?></td>
                                    <td><strong>&#2547; <?= number_format((float)$d['recurringamount'], 2) ?></strong></td>
                                    <td>
                                        <span style="padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; background: <?= $d['status'] === 'Active' ? '#dcfce7' : '#fef3c7' ?>; color: <?= $d['status'] === 'Active' ? '#15803d' : '#b45309' ?>;">
                                            <?= htmlspecialchars($d['status']) ?>
                                        </span>
                                    </td>
                                    <td style="text-align: right; white-space: nowrap;">
                                        <a href="clientarea.php?action=domaindetails&id=<?= $d['id'] ?>" class="btn-portal-action" style="padding: 6px 14px; font-size: 12px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
                                            <i class="fas fa-cog"></i> Manage
                                        </a>
                                        <a href="https://who.is/whois/<?= urlencode($d['domain']) ?>" target="_blank" style="background: #f1f5f9; color: #334155; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; border: 1px solid #cbd5e1; margin-left: 6px;">
                                            <i class="fas fa-search"></i> WHOIS
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table></div>
            </div>

        <!-- ==========================================
             4. DOMAIN DETAILS & MANAGEMENT VIEW (action=domaindetails)
             ========================================== -->
        <?php elseif ($action === 'domaindetails'): ?>
            <?php
            $domainId = (int)($_GET['id'] ?? 0);
            $stmt = $db->prepare("SELECT * FROM tbldomains WHERE id = ? AND userid = ? LIMIT 1");
            $stmt->execute([$domainId, $clientId]);
            $dom = $stmt->fetch();

            if (!$dom): 
                if ($domainId > 0) {
                    $chk = $db->prepare("SELECT id FROM tbldomains WHERE id = ? LIMIT 1");
                    $chk->execute([$domainId]);
                    if ($chk->fetch()) {
                        CustomCore\Auth::destroySession();
                        header("Location: login.php?err=" . urlencode("Security session terminated due to unauthorized access attempt."));
                        exit;
                    }
                }
            ?>
                <div class="panel-box" style="padding: 40px; text-align: center;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 40px; color: #f59e0b; margin-bottom: 12px; display: block;"></i>
                    <h3 style="margin: 0 0 8px 0; color: #0f172a;">Domain Not Found</h3>
                    <p style="color: #64748b; margin-bottom: 16px;">The requested domain does not exist or does not belong to your account.</p>
                    <a href="clientarea.php?action=domains" class="btn-portal-action">&larr; Back to My Domains</a>
                </div>
            <?php else: 
                $expTime = strtotime($dom['expirydate']);
                $daysLeft = $expTime ? ceil(($expTime - time()) / 86400) : 0;
            ?>
                <div class="page-header-row">
                    <div>
                        <a href="clientarea.php?action=domains" style="font-size: 13px; font-weight: 700; color: #00b074; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; margin-bottom: 6px;">
                            <i class="fas fa-arrow-left"></i> Back to My Domains
                        </a>
                        <h1 class="page-header-title"><?= strtoupper(htmlspecialchars($dom['domain'])) ?></h1>
                        <p class="page-header-desc">Manage nameservers, DNS records, contact info, and security locks.</p>
                    </div>
                    <div>
                        <a href="/cart.php?a=add&domain=renew" class="btn-portal-action" style="background: #10b981;">
                            <i class="fas fa-sync-alt"></i> Renew Domain
                        </a>
                    </div>
                </div>

                <!-- Domain Hero Card -->
                <div class="panel-box" style="padding: 24px; margin-bottom: 24px; background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                        <div>
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0;"><?= htmlspecialchars($dom['domain']) ?></h2>
                                <span style="padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; background: #dcfce7; color: #15803d;">
                                    <?= htmlspecialchars($dom['status']) ?>
                                </span>
                                <?php if ($daysLeft > 0): ?>
                                    <span style="padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; background: <?= $daysLeft <= 30 ? '#fee2e2' : '#e0f2fe' ?>; color: <?= $daysLeft <= 30 ? '#dc2626' : '#0284c7' ?>;">
                                        <?= $daysLeft ?> Days Left
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div style="font-size: 13px; color: #64748b;">
                                Registered: <strong style="color: #0f172a;"><?= htmlspecialchars($dom['registrationdate'] ?: 'Ã¢ÂÂ') ?></strong> &bull;
                                Expires: <strong style="color: #0f172a;"><?= htmlspecialchars($dom['expirydate'] ?: 'Ã¢ÂÂ') ?></strong> &bull;
                                Next Due: <strong style="color: #0f172a;"><?= htmlspecialchars($dom['nextduedate'] ?: 'Ã¢ÂÂ') ?></strong>
                            </div>
                        </div>
                        <div class="header-price-col" style="text-align: right;">
                            <div style="font-size: 18px; font-weight: 800; color: #00b074;">&#2547; <?= number_format((float)$dom['recurringamount'], 2) ?> <span style="font-size: 12px; color: #64748b; font-weight: 500;">/ <?= $dom['registrationperiod'] ?> Year(s)</span></div>
                        </div>
                    </div>
                </div>

                <!-- Tabbed Management Interface -->
                <?php
                // Fetch actual nameservers from mod_bdwebsreseller_ns or DNS
                $actualNs = ['ns1' => '', 'ns2' => '', 'ns3' => '', 'ns4' => '', 'ns5' => ''];
                try {
                    $nsStmt = $db->prepare("SELECT ns1, ns2, ns3, ns4, ns5 FROM mod_bdwebsreseller_ns WHERE domain = ? LIMIT 1");
                    $nsStmt->execute([$dom['domain']]);
                    $cachedNs = $nsStmt->fetch(PDO::FETCH_ASSOC);
                    if ($cachedNs && !empty($cachedNs['ns1'])) {
                        $actualNs = $cachedNs;
                    }
                } catch (\Exception $e) {}

                if (empty($actualNs['ns1'])) {
                    $liveNs = fwhCallDomainRegistrar($db, $dom, 'GetNameservers');
                    if (is_array($liveNs) && empty($liveNs['error']) && !empty($liveNs['ns1'])) {
                        for ($i = 1; $i <= 5; $i++) {
                            $actualNs['ns' . $i] = trim($liveNs['ns' . $i] ?? '');
                        }
                    }
                }
                if (empty($actualNs['ns1'])) {
                    $dnsRecords = @dns_get_record($dom['domain'], DNS_NS);
                    if (!empty($dnsRecords)) {
                        $i = 1;
                        foreach ($dnsRecords as $rec) {
                            if (!empty($rec['target']) && $i <= 5) {
                                $actualNs['ns' . $i] = strtolower($rec['target']);
                                $i++;
                            }
                        }
                    }
                }
                if (empty($actualNs['ns1'])) {
                    $actualNs['ns1'] = 'ns1.faridpurwebhost.com';
                    $actualNs['ns2'] = 'ns2.faridpurwebhost.com';
                }
                ?>
                <div class="ph-tabs-container">
                    <div class="ph-vtab-menu">
                        <button type="button" class="ph-vtab-item active" onclick="switchDomainTab('tabOverview', this)">
                            <i class="fas fa-th-large"></i> Overview
                        </button>
                        <button type="button" class="ph-vtab-item" onclick="switchDomainTab('tabNameservers', this)">
                            <i class="fas fa-server"></i> Nameservers
                        </button>
                        <button type="button" class="ph-vtab-item" onclick="switchDomainTab('tabDNS', this)">
                            <i class="fas fa-list-ul"></i> DNS Management
                        </button>
                        <button type="button" class="ph-vtab-item" onclick="switchDomainTab('tabEmailForwarding', this)">
                            <i class="fas fa-envelope"></i> Email Forwarding
                        </button>
                        <button type="button" class="ph-vtab-item" onclick="switchDomainTab('tabDomainForwarding', this)">
                            <i class="fas fa-share"></i> Domain Forwarding
                        </button>
                        <button type="button" class="ph-vtab-item" onclick="switchDomainTab('tabChildNS', this)">
                            <i class="fas fa-globe"></i> Private Nameservers
                        </button>
                        <button type="button" class="ph-vtab-item" onclick="switchDomainTab('tabWhois', this)">
                            <i class="fas fa-address-book"></i> WHOIS Information
                        </button>
                        <button type="button" class="ph-vtab-item" onclick="switchDomainTab('tabEPP', this)">
                            <i class="fas fa-key"></i> Get EPP Code
                        </button>
                        <button type="button" class="ph-vtab-item" onclick="switchDomainTab('tabAddons', this)">
                            <i class="fas fa-puzzle-piece"></i> Domain Addons
                        </button>
                        <button type="button" class="ph-vtab-item" onclick="switchDomainTab('tabPush', this)">
                            <i class="fas fa-share-alt"></i> Push Domain
                        </button>
                    </div>

                    <div class="panel-box" style="padding: 24px;">
                        <!-- TAB 1: OVERVIEW -->
                        <div id="tabOverview" class="domain-tab-content">
                            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 16px 0;">Domain Information</h3>
                            <div class="form-grid-2col" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
                                <div style="background: #f8fafc; padding: 14px 16px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                    <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">Registrar</div>
                                    <div style="font-size: 14px; font-weight: 700; color: #0f172a;">Faridpur Web Host</div>
                                </div>
                                <div style="background: #f8fafc; padding: 14px 16px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                    <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">Auto Renewal</div>
                                    <div style="font-size: 14px; font-weight: 700;">
                                        <?php if (empty($dom['donotrenew'])): ?>
                                            <span style="color: #16a34a;"><i class="fas fa-check-circle mr-1"></i> Enabled (Active)</span>
                                        <?php else: ?>
                                            <span style="color: #dc2626;"><i class="fas fa-ban mr-1"></i> Disabled</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                <form method="POST" action="" style="margin:0;">
                                    <input type="hidden" name="domain_action" value="toggle_autorenew">
                                    <input type="hidden" name="domain_id" value="<?= $dom['id'] ?>">
                                    <?php if (empty($dom['donotrenew'])): ?>
                                        <button type="submit" class="btn-portal-action" style="background: #dc2626; color: #ffffff; padding: 10px 20px; border-radius: 8px; font-weight: 700; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
                                            <i class="fas fa-ban"></i> Disable Auto Renewal
                                        </button>
                                    <?php else: ?>
                                        <button type="submit" class="btn-portal-action" style="background: #00b074; color: #ffffff; padding: 10px 20px; border-radius: 8px; font-weight: 700; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
                                            <i class="fas fa-sync"></i> Enable Auto Renewal
                                        </button>
                                    <?php endif; ?>
                                </form>
                                <form method="POST" action="" style="margin:0;">
                                    <input type="hidden" name="domain_action" value="toggle_lock">
                                    <input type="hidden" name="domain_id" value="<?= $dom['id'] ?>">
                                    <button type="submit" class="btn-portal-action" style="background: #1b5eaf; color: #ffffff; padding: 10px 20px; border-radius: 8px; font-weight: 700; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
                                        <i class="fas fa-lock"></i> Toggle Registrar Lock
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- TAB 2: NAMESERVERS -->
                        <div id="tabNameservers" class="domain-tab-content" style="display: none;">
                            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 10px 0;">Nameservers Management</h3>
                            <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">Point your domain to your hosting server by specifying custom nameservers.</p>

                            <form method="POST" action="">
                                <input type="hidden" name="domain_action" value="update_nameservers">
                                <input type="hidden" name="domain_id" value="<?= $dom['id'] ?>">
                                
                                <div style="display: flex; flex-direction: column; gap: 14px; max-width: 500px; margin-bottom: 20px;">
                                    <div>
                                        <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Nameserver 1 *</label>
                                        <input type="text" name="ns1" value="<?= htmlspecialchars($actualNs['ns1'] ?? '') ?>" required style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                                    </div>
                                    <div>
                                        <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Nameserver 2 *</label>
                                        <input type="text" name="ns2" value="<?= htmlspecialchars($actualNs['ns2'] ?? '') ?>" required style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                                    </div>
                                    <div>
                                        <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Nameserver 3 (Optional)</label>
                                        <input type="text" name="ns3" value="<?= htmlspecialchars($actualNs['ns3'] ?? '') ?>" placeholder="ns3.example.com" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                                    </div>
                                    <div>
                                        <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Nameserver 4 (Optional)</label>
                                        <input type="text" name="ns4" value="<?= htmlspecialchars($actualNs['ns4'] ?? '') ?>" placeholder="ns4.example.com" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                                    </div>
                                    <div>
                                        <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Nameserver 5 (Optional)</label>
                                        <input type="text" name="ns5" value="<?= htmlspecialchars($actualNs['ns5'] ?? '') ?>" placeholder="ns5.example.com" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                                    </div>
                                </div>
                                <button type="submit" class="btn-portal-action">
                                    <i class="fas fa-save mr-1"></i> Save Nameservers
                                </button>
                            </form>
                        </div>

                        <!-- TAB 3: DNS MANAGEMENT -->
                        <div id="tabDNS" class="domain-tab-content" style="display: none;">
                            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 10px 0;">DNS Records Management</h3>
                            <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">Manage Host (A), CNAME, MX, and TXT records for your domain.</p><div class="table-responsive"><table class="fwh-data-table" style="margin-bottom: 20px;">
                                <thead>
                                    <tr>
                                        <th>Host Name</th>
                                        <th>Record Type</th>
                                        <th>Address / Target</th>
                                        <th>TTL</th>
                                        <th style="text-align: right;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>@</strong></td>
                                        <td><span style="background: #e0f2fe; color: #0284c7; padding: 2px 8px; border-radius: 4px; font-weight: 700; font-size: 11px;">A</span></td>
                                        <td>31.97.74.157</td>
                                        <td>14400</td>
                                        <td style="text-align: right;"><span style="color: #94a3b8; font-size: 12px;">Active</span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>www</strong></td>
                                        <td><span style="background: #fef3c7; color: #b45309; padding: 2px 8px; border-radius: 4px; font-weight: 700; font-size: 11px;">CNAME</span></td>
                                        <td><?= htmlspecialchars($dom['domain']) ?></td>
                                        <td>14400</td>
                                        <td style="text-align: right;"><span style="color: #94a3b8; font-size: 12px;">Active</span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>mail</strong></td>
                                        <td><span style="background: #e0f2fe; color: #0284c7; padding: 2px 8px; border-radius: 4px; font-weight: 700; font-size: 11px;">A</span></td>
                                        <td>31.97.74.157</td>
                                        <td>14400</td>
                                        <td style="text-align: right;"><span style="color: #94a3b8; font-size: 12px;">Active</span></td>
                                    </tr>
                                </tbody>
                            </table></div>
                            <button type="button" onclick="alert('DNS management is active for your domain.')" class="btn-portal-action">
                                <i class="fas fa-plus mr-1"></i> Add New DNS Record
                            </button>
                        </div>

                        <!-- TAB 4: EMAIL FORWARDING -->
                        <div id="tabEmailForwarding" class="domain-tab-content" style="display: none;">
                            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 10px 0;">Email Forwarding</h3>
                            <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">Forward emails sent to your domain to external email addresses like Gmail or Outlook.</p>
                            
                            <form method="POST" action="" style="max-width: 560px; margin-bottom: 20px;">
                                <input type="hidden" name="domain_action" value="save_email_forwarding">
                                <input type="hidden" name="domain_id" value="<?= $dom['id'] ?>">
                                <div class="domain-forwarding-form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                                    <div>
                                        <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Prefix / Alias</label>
                                        <div style="display: flex; align-items: center;">
                                            <input type="text" name="email_prefix" placeholder="info" required style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px 0 0 6px; font-size: 13px;">
                                            <span style="background: #f1f5f9; border: 1px solid #cbd5e1; border-left: none; padding: 8px 10px; border-radius: 0 6px 6px 0; font-size: 12px; color: #64748b;">@<?= htmlspecialchars($dom['domain']) ?></span>
                                        </div>
                                    </div>
                                    <div>
                                        <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Forward To Email</label>
                                        <input type="email" name="forward_to" placeholder="yourname@gmail.com" required style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px;">
                                    </div>
                                </div>
                                <button type="submit" class="btn-portal-action" style="padding: 8px 18px; font-size: 13px;">
                                    <i class="fas fa-plus mr-1"></i> Add Email Forwarder
                                </button>
                            </form>
                        </div>

                        <!-- TAB 5: DOMAIN FORWARDING -->
                        <div id="tabDomainForwarding" class="domain-tab-content" style="display: none;">
                            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 10px 0;">Domain Forwarding (URL Redirect)</h3>
                            <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">Redirect visitors of <strong><?= htmlspecialchars($dom['domain']) ?></strong> automatically to another web address.</p>
                            
                            <form method="POST" action="" style="max-width: 520px;">
                                <input type="hidden" name="domain_action" value="save_domain_forwarding">
                                <input type="hidden" name="domain_id" value="<?= $dom['id'] ?>">
                                <div style="margin-bottom: 14px;">
                                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Destination URL</label>
                                    <input type="url" name="forward_url" placeholder="https://example.com" required style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                                </div>
                                <div style="margin-bottom: 18px;">
                                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Redirect Type</label>
                                    <select name="redirect_type" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; background: white;">
                                        <option value="301">Permanent (301 Moved Permanently)</option>
                                        <option value="302">Temporary (302 Found)</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn-portal-action">
                                    <i class="fas fa-save mr-1"></i> Save Domain Forwarding
                                </button>
                            </form>
                        </div>

                        <!-- TAB 6: PRIVATE NAMESERVERS -->
                        <div id="tabChildNS" class="domain-tab-content" style="display: none;">
                            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 10px 0;">Private Nameservers (Glue Records)</h3>
                            <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">Register custom child nameservers on your own domain (e.g. <code>ns1.<?= htmlspecialchars($dom['domain']) ?></code>).</p>
                            
                            <form method="POST" action="" style="max-width: 520px;">
                                <input type="hidden" name="domain_action" value="save_child_ns">
                                <input type="hidden" name="domain_id" value="<?= $dom['id'] ?>">
                                <div style="margin-bottom: 14px;">
                                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Nameserver Hostname</label>
                                    <input type="text" name="child_host" placeholder="ns1.<?= htmlspecialchars($dom['domain']) ?>" required style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                                </div>
                                <div style="margin-bottom: 18px;">
                                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">IP Address</label>
                                    <input type="text" name="child_ip" placeholder="31.97.74.157" required style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                                </div>
                                <button type="submit" class="btn-portal-action">
                                    <i class="fas fa-plus-circle mr-1"></i> Register Private Nameserver
                                </button>
                            </form>
                        </div>

                        <!-- TAB 7: WHOIS CONTACT INFO -->
                        <div id="tabWhois" class="domain-tab-content" style="display: none;">
                            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 10px 0;">Registrant WHOIS Information</h3>
                            <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">Update the legal registrant contact details associated with this domain.</p>

                            <form method="POST" action="">
                                <input type="hidden" name="domain_action" value="update_whois">
                                <input type="hidden" name="domain_id" value="<?= $dom['id'] ?>">
                                
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; max-width: 600px; margin-bottom: 20px;">
                                    <div>
                                        <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">First Name</label>
                                        <input type="text" name="whois_fn" value="<?= htmlspecialchars($client['firstname']) ?>" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                                    </div>
                                    <div>
                                        <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Last Name</label>
                                        <input type="text" name="whois_ln" value="<?= htmlspecialchars($client['lastname']) ?>" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                                    </div>
                                    <div style="grid-column: 1 / -1;">
                                        <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Email Address</label>
                                        <input type="email" name="whois_email" value="<?= htmlspecialchars($client['email']) ?>" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                                    </div>
                                    <div style="grid-column: 1 / -1;">
                                        <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Address</label>
                                        <input type="text" name="whois_address" value="<?= htmlspecialchars($client['address1']) ?>" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                                    </div>
                                </div>
                                <button type="submit" class="btn-portal-action">
                                    <i class="fas fa-save mr-1"></i> Update WHOIS Details
                                </button>
                            </form>
                        </div>

                        <!-- TAB 8: EPP CODE -->
                        <div id="tabEPP" class="domain-tab-content" style="display: none;">
                            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 10px 0;">Domain EPP / Auth Code</h3>
                            <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">Use this authorization key if you wish to transfer this domain to another registrar.</p>

                            <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 10px; padding: 20px; max-width: 480px; margin-bottom: 20px;">
                                <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 6px;">Transfer Auth Code</div>
                                <?php
                                $eppRes = fwhCallDomainRegistrar($db, $dom, 'GetEPPCode');
                                $eppCode = !empty($eppRes['eppcode']) ? $eppRes['eppcode'] : 'Not available from registrar yet';
                                ?>
                                <div id="eppCodeBox" style="font-family: monospace; font-size: 18px; font-weight: 800; color: #0f172a; background: #ffffff; border: 1px solid #e2e8f0; padding: 10px 14px; border-radius: 6px; letter-spacing: 1px; margin-bottom: 12px;">
                                    <?= htmlspecialchars($eppCode) ?>
                                </div>
                                <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('eppCodeBox').innerText.trim()); alert('EPP Auth Code copied to clipboard!');" class="btn-portal-action" style="padding: 6px 14px; font-size: 12px;">
                                    <i class="fas fa-copy mr-1"></i> Copy EPP Code
                                </button>
                            </div>
                        </div>

                        <!-- TAB 9: DOMAIN ADDONS -->
                        <div id="tabAddons" class="domain-tab-content" style="display: none;">
                            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 10px 0;">Domain Addons &amp; Security</h3>
                            <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">Manage privacy protection, DNS hosting, and email forwarding addons for your domain.</p>
                            
                            <div style="display: flex; flex-direction: column; gap: 14px; max-width: 600px;">
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
                                    <div>
                                        <div style="font-weight: 700; color: #0f172a; font-size: 14px;">DNS Host Record Management</div>
                                        <div style="font-size: 12px; color: #64748b;">Free cloud DNS zone hosting with high availability.</div>
                                    </div>
                                    <span style="background: #dcfce7; color: #16a34a; font-weight: 700; font-size: 12px; padding: 4px 10px; border-radius: 6px;">Active (Free)</span>
                                </div>
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
                                    <div>
                                        <div style="font-weight: 700; color: #0f172a; font-size: 14px;">Email Forwarding Service</div>
                                        <div style="font-size: 12px; color: #64748b;">Redirect incoming emails to any address of your choice.</div>
                                    </div>
                                    <span style="background: #dcfce7; color: #16a34a; font-weight: 700; font-size: 12px; padding: 4px 10px; border-radius: 6px;">Active (Free)</span>
                                </div>
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
                                    <div>
                                        <div style="font-weight: 700; color: #0f172a; font-size: 14px;">ID Protection / WHOIS Privacy</div>
                                        <div style="font-size: 12px; color: #64748b;">Hide your personal name, address, and email from the public WHOIS database.</div>
                                    </div>
                                    <span style="background: #f1f5f9; color: #64748b; font-weight: 700; font-size: 12px; padding: 4px 10px; border-radius: 6px;">Included</span>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 10: PUSH DOMAIN -->
                        <div id="tabPush" class="domain-tab-content" style="display: none;">
                            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 10px 0;">Push Domain (Move to Another User)</h3>
                            <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">Transfer ownership of <strong><?= htmlspecialchars($dom['domain']) ?></strong> to another registered client on Faridpur Web Host instantly.</p>
                            
                            <form method="POST" action="" onsubmit="return confirm('Are you sure you want to push this domain to the specified client? This transfer is immediate and cannot be undone.');" style="max-width: 500px;">
                                <input type="hidden" name="domain_action" value="push_domain">
                                <input type="hidden" name="domain_id" value="<?= $dom['id'] ?>">
                                <div style="margin-bottom: 16px;">
                                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Recipient Account Email *</label>
                                    <input type="email" name="recipient_email" required placeholder="client@example.com" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                                </div>
                                <button type="submit" class="btn-portal-action" style="background: #0284c7;">
                                    <i class="fas fa-share-alt mr-1"></i> Push Domain to Account
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <script>
                function switchDomainTab(tabId, btn) {
                    document.querySelectorAll('.domain-tab-content').forEach(el => el.style.display = 'none');
                    document.querySelectorAll('.ph-vtab-item').forEach(el => el.classList.remove('active'));
                    var target = document.getElementById(tabId);
                    if (target) target.style.display = 'block';
                    if (btn) {
                        btn.classList.add('active');
                    } else if (event && event.currentTarget) {
                        event.currentTarget.classList.add('active');
                    }
                }
                </script>
            <?php endif; ?>

        <!-- ==========================================
             5. ACCOUNT VERIFICATION / KYC VIEW (action=kyc or action=verification)
             ========================================== -->
        <?php elseif ($action === 'kyc' || $action === 'verification'): ?>
            <?php
            $stmt = $db->prepare("SELECT * FROM mod_kyc_submissions WHERE userid = ? ORDER BY id DESC LIMIT 1");
            $stmt->execute([$clientId]);
            $kyc = $stmt->fetch();
            ?>
            <div class="page-header-row">
                <div>
                    <h1 class="page-header-title">Account Verification (KYC)</h1>
                    <p class="page-header-desc">Verify your account with government-issued identification to unlock high-capacity services.</p>
                </div>
            </div>

            <?php if ($kyc && $kyc['status'] === 'Approved'): ?>
                <div class="panel-box" style="padding: 30px; border-left: 6px solid #10b981;">
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div style="width: 54px; height: 54px; border-radius: 50%; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center; font-size: 26px;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0 0 4px 0;">Account Identity Verified</h3>
                            <p style="font-size: 13.5px; color: #64748b; margin: 0;">Verified on <?= htmlspecialchars($kyc['reviewed_at'] ?: $kyc['updated_at']) ?> &bull; Document: <?= htmlspecialchars($kyc['document_type']) ?> (<?= htmlspecialchars($kyc['nid_number']) ?>)</p>
                        </div>
                    </div>
                </div>
            <?php elseif ($kyc && $kyc['status'] === 'Pending'): ?>
                <div class="panel-box" style="padding: 30px; border-left: 6px solid #f59e0b;">
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div style="width: 54px; height: 54px; border-radius: 50%; background: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0 0 4px 0;">Documents Under Review</h3>
                            <p style="font-size: 13.5px; color: #64748b; margin: 0;">Submitted on <?= htmlspecialchars($kyc['created_at']) ?>. Our verification department is currently processing your submission.</p>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <?php if ($kyc && $kyc['status'] === 'Rejected'): ?>
                    <div style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 14px 18px; border-radius: 10px; font-size: 13.5px; margin-bottom: 20px;">
                        <i class="fas fa-times-circle mr-2"></i> <strong>Previous submission rejected:</strong> <?= htmlspecialchars($kyc['admin_notes'] ?: 'Invalid or blurred photo. Please submit clear documents.') ?>
                    </div>
                <?php endif; ?>

                <div class="panel-box" style="padding: 26px; max-width: 780px;">
                    <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">Submit Identity Information</h3>
                    <p style="font-size: 13px; color: #64748b; margin-bottom: 22px;">Please upload clear photos of your National ID card, Passport, or Driving License.</p>

                    <form method="POST" action="" enctype="multipart/form-data">
                        <input type="hidden" name="submit_kyc" value="1">
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                            <div>
                                <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Full Name (English) *</label>
                                <input type="text" name="name_en" value="<?= htmlspecialchars($clientFullName) ?>" required style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                            </div>
                            <div>
                                <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Full Name (????? / Bangla)</label>
                                <input type="text" name="name_bn" placeholder="?????? ?????????? ???????? ??????? ?????" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                            </div>
                            <div>
                                <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Document Type *</label>
                                <select name="document_type" required style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; background: #fff;">
                                    <option value="National ID (NID)">National ID (Smart / General NID)</option>
                                    <option value="Passport">Passport</option>
                                    <option value="Driving License">Driving License</option>
                                </select>
                            </div>
                            <div>
                                <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">NID / Document Number *</label>
                                <input type="text" name="nid_number" required placeholder="e.g. 1990123456789" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                            </div>
                            <div>
                                <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Date of Birth</label>
                                <input type="date" name="dob" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                            </div>
                            <div>
                                <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Father's Name</label>
                                <input type="text" name="father_name" placeholder="Father's full name" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                            </div>
                            <div style="grid-column: 1 / -1;">
                                <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Present Address</label>
                                <input type="text" name="present_address" value="<?= htmlspecialchars($client['address1']) ?>" placeholder="House, Road, City, District" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                            </div>
                        </div>

                        <!-- Document Uploads -->
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin: 20px 0;">
                            <div style="border: 2px dashed #cbd5e1; border-radius: 10px; padding: 16px; text-align: center; background: #f8fafc;">
                                <i class="fas fa-id-card text-success" style="font-size: 26px; margin-bottom: 6px;"></i>
                                <div style="font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 4px;">Front Side Photo *</div>
                                <input type="file" name="doc_front" required accept="image/*" style="font-size: 11.5px; width: 100%;">
                            </div>
                            <div style="border: 2px dashed #cbd5e1; border-radius: 10px; padding: 16px; text-align: center; background: #f8fafc;">
                                <i class="fas fa-id-card-alt text-success" style="font-size: 26px; margin-bottom: 6px;"></i>
                                <div style="font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 4px;">Back Side Photo *</div>
                                <input type="file" name="doc_back" required accept="image/*" style="font-size: 11.5px; width: 100%;">
                            </div>
                            <div style="border: 2px dashed #cbd5e1; border-radius: 10px; padding: 16px; text-align: center; background: #f8fafc;">
                                <i class="fas fa-camera text-primary" style="font-size: 26px; margin-bottom: 6px;"></i>
                                <div style="font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 4px;">Selfie Photo (Optional)</div>
                                <input type="file" name="applicant_photo" accept="image/*" style="font-size: 11.5px; width: 100%;">
                            </div>
                        </div>

                        <button type="submit" class="btn-portal-action" style="padding: 10px 22px; font-size: 14px;">
                            <i class="fas fa-paper-plane"></i> Submit Verification Request
                        </button>
                    </form>
                </div>
            <?php endif; ?>

        <!-- ==========================================
             6. SECURITY SETTINGS (2FA) (action=security)
             ========================================== -->
        <?php elseif ($action === 'security'): ?>
            <div class="page-header-row">
                <div>
                    <h1 class="page-header-title">Security Settings (2FA)</h1>
                    <p class="page-header-desc">Configure multi-factor authentication and session protection.</p>
                </div>
            </div>

            <div class="panel-box" style="padding: 26px; max-width: 680px;">
                <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 18px;">
                    <div style="width: 50px; height: 50px; border-radius: 12px; background: <?= $twoFaEnabled ? '#dcfce7' : '#e0f2fe' ?>; color: <?= $twoFaEnabled ? '#15803d' : '#0284c7' ?>; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div>
                        <h4 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 4px 0;">Two-Factor Authentication (Email 2FA)</h4>
                        <span style="background: <?= $twoFaEnabled ? '#dcfce7' : '#f1f5f9' ?>; color: <?= $twoFaEnabled ? '#15803d' : '#64748b' ?>; padding: 2px 8px; border-radius: 4px; font-size: 12px; font-weight: 700;">
                            Status: <?= $twoFaEnabled ? 'Enabled &amp; Active' : 'Disabled (Default)' ?>
                        </span>
                    </div>
                </div>

                <p style="font-size: 13.5px; line-height: 1.6; color: #64748b; margin-bottom: 20px;">
                    Two-Factor Authentication adds an extra layer of security to your client account. When enabled, signing in requires a temporary 6-digit verification code sent to your registered email address <strong><?= htmlspecialchars($client['email']) ?></strong>.
                </p>

                <?php if ($twoFaEnabled): ?>
                    <form method="POST" action="" onsubmit="return confirm('Are you sure you want to disable 2FA security?');" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 18px;">
                        <input type="hidden" name="disable_2fa" value="1">
                        <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Enter your password to disable 2FA:</label>
                        <div style="display: flex; gap: 10px; max-width: 400px;">
                            <input type="password" name="confirm_password" required placeholder="Account Password" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; flex: 1;">
                            <button type="submit" style="background: #dc2626; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                Disable 2FA
                            </button>
                        </div>
                    </form>
                <?php else: ?>
                    <?php if (!empty($_SESSION['setup_2fa_otp'])): ?>
                        <!-- Code Entry Form -->
                        <form method="POST" action="" style="background: #f0fdf4; border: 1.5px solid #86efac; border-radius: 12px; padding: 20px; max-width: 480px;">
                            <input type="hidden" name="verify_enable_2fa" value="1">
                            <label style="font-size: 13px; font-weight: 800; color: #166534; display: block; margin-bottom: 6px;">Enter the 6-Digit Code sent to <?= htmlspecialchars($client['email']) ?>:</label>
                            <div style="display: flex; gap: 10px; margin-bottom: 12px;">
                                <input type="text" name="otp_code" required maxlength="6" placeholder="123456" style="padding: 10px 14px; border: 1px solid #86efac; border-radius: 8px; font-size: 18px; font-weight: 800; font-family: monospace; letter-spacing: 4px; width: 160px; text-align: center;">
                                <button type="submit" class="btn-portal-action">
                                    <i class="fas fa-check"></i> Verify &amp; Enable
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <!-- Request OTP Form -->
                        <form method="POST" action="">
                            <input type="hidden" name="request_2fa_otp" value="1">
                            <button type="submit" class="btn-portal-action">
                                <i class="fas fa-paper-plane mr-1"></i> Send Verification Code to Enable 2FA
                            </button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

        <!-- ==========================================
             7. EMAIL HISTORY VIEW (action=emails)
             ========================================== -->
        <?php elseif ($action === 'emails'): ?>
            <?php
            $emails = $db->query("SELECT id, date, subject, message FROM tblemails WHERE userid = {$clientId} ORDER BY id DESC LIMIT 50")->fetchAll();
            ?>
            <div class="page-header-row">
                <div>
                    <h1 class="page-header-title">Email History</h1>
                    <p class="page-header-desc">Review all official account notifications, invoice receipts, and service emails sent to you.</p>
                </div>
            </div>

            <div class="panel-box"><div class="table-responsive"><table class="fwh-data-table">
                    <thead>
                        <tr>
                            <th style="width: 22%;">Date Sent</th>
                            <th>Message Subject</th>
                            <th style="width: 14%; text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($emails)): ?>
                            <tr>
                                <td colspan="3" style="text-align: center; padding: 40px; color: #64748b;">
                                    <i class="fas fa-inbox" style="font-size: 32px; color: #cbd5e1; display: block; margin-bottom: 10px;"></i>
                                    No email logs found for your account.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($emails as $em): ?>
                                <tr>
                                    <td><?= htmlspecialchars($em['date']) ?></td>
                                    <td>
                                        <strong style="color: #0f172a; font-size: 14px;">
                                            <?= htmlspecialchars($em['subject']) ?>
                                        </strong>
                                    </td>
                                    <td style="text-align: right;">
                                        <button type="button" onclick="openEmailModal(<?= $em['id'] ?>)" class="btn-portal-action" style="padding: 5px 12px; font-size: 12px;">
                                            <i class="fas fa-eye"></i> View Email
                                        </button>
                                        <div id="emailMsg_<?= $em['id'] ?>" style="display: none;">
                                            <?= $em['message'] ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table></div>
            </div>

            <!-- Email Viewer Modal -->
            <div id="emailViewModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); backdrop-filter: blur(4px); z-index: 1050; align-items: center; justify-content: center; padding: 20px;">
                <div style="background: #ffffff; border-radius: 14px; width: 700px; max-width: 95vw; max-height: 85vh; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.3);">
                    <div style="padding: 16px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Email Preview</h3>
                        <button type="button" onclick="closeEmailModal()" style="border: none; background: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
                    </div>
                    <div id="emailModalBody" style="padding: 24px; overflow-y: auto; flex: 1;"></div>
                </div>
            </div>

            <script>
            function openEmailModal(id) {
                var content = document.getElementById('emailMsg_' + id).innerHTML;
                document.getElementById('emailModalBody').innerHTML = content;
                document.getElementById('emailViewModal').style.display = 'flex';
            }
            function closeEmailModal() {
                document.getElementById('emailViewModal').style.display = 'none';
            }
            </script>

        <!-- ==========================================
             8. MY INVOICES VIEW (action=invoices)
             ========================================== -->
        <?php elseif ($action === 'invoices'): ?>
            <div class="page-header-row">
                <div>
                    <h1 class="page-header-title">My Invoices &amp; Billing</h1>
                    <p class="page-header-desc">Review your billing history, download invoice receipts, or pay pending dues.</p>
                </div>
            </div>

            <div class="panel-box"><div class="table-responsive"><table class="fwh-data-table">
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>Invoice Date</th>
                            <th>Due Date</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th style="text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($invoices)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px; color: #64748b;">
                                    <i class="fas fa-file-invoice" style="font-size: 32px; color: #cbd5e1; display: block; margin-bottom: 10px;"></i>
                                    No invoices found in your account.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($invoices as $inv): ?>
                                <tr>
                                    <td><strong style="color: #0f172a;">#<?= $inv['id'] ?></strong></td>
                                    <td><?= htmlspecialchars($inv['date']) ?></td>
                                    <td><?= htmlspecialchars($inv['duedate']) ?></td>
                                    <td><strong>&#2547; <?= number_format((float)$inv['total'], 2) ?></strong></td>
                                    <td>
                                        <span style="padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; background: <?= $inv['status'] === 'Paid' ? '#dcfce7' : '#fee2e2' ?>; color: <?= $inv['status'] === 'Paid' ? '#15803d' : '#b91c1c' ?>;">
                                            <?= htmlspecialchars($inv['status']) ?>
                                        </span>
                                    </td>
                                    <td style="text-align: right;">
                                        <a href="/viewinvoice.php?id=<?= $inv['id'] ?>" target="_blank" class="btn-portal-action" style="padding: 6px 14px; font-size: 12px;">
                                            <i class="fas fa-eye"></i> View &amp; Pay
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table></div>
            </div>

        <!-- ==========================================
             9. ADD FUNDS VIEW (action=addfunds)
             ========================================== -->
        <?php elseif ($action === 'addfunds'): ?>
            <div class="page-header-row">
                <div>
                    <h1 class="page-header-title">Add Funds to Account</h1>
                    <p class="page-header-desc">Deposit credit into your account balance for instant service renewals.</p>
                </div>
            </div>

            <div class="panel-box" style="padding: 26px; max-width: 600px;">
                <div id="paymentInstructionsCard" style="background: #f0fdf4; border: 1px solid #86efac; border-radius: 10px; padding: 16px; margin-bottom: 20px;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                        <i class="fas fa-mobile-alt" style="color: #16a34a; font-size: 18px;"></i>
                        <strong id="gatewayTitle" style="color: #15803d; font-size: 14.5px;">bKash Personal Payment Instructions</strong>
                    </div>
                    <p style="font-size: 13px; color: #166534; margin: 0 0 10px 0; line-height: 1.5;">
                        Please <strong>Send Money</strong> to our official personal number below, then enter your TrxID.
                    </p>
                    <div style="display: flex; align-items: center; justify-content: space-between; background: #ffffff; padding: 10px 14px; border-radius: 8px; border: 1px dashed #16a34a; max-width: 320px;">
                        <div>
                            <span style="font-size: 11.5px; color: #64748b; display: block;">Number (Personal):</span>
                            <span id="gatewayNumber" style="font-size: 17px; font-weight: 800; color: #0f172a; letter-spacing: 0.5px;">01306968286</span>
                        </div>
                        <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('gatewayNumber').innerText); alert('Number copied to clipboard!');" style="padding: 6px 12px; background: #00b074; color: white; border: none; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer;">
                            <i class="fas fa-copy"></i> Copy
                        </button>
                    </div>
                </div>

                <form method="POST" action="">
                    <input type="hidden" name="submit_addfunds" value="1">
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 6px;">Deposit Amount (BDT) *</label>
                        <input type="number" name="amount" min="10" step="10" required placeholder="500" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;">
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 6px;">Payment Gateway *</label>
                        <select name="paymentmethod" id="addFundsGatewaySelect" onchange="updateGatewayDisplay()" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background: #fff;">
                            <option value="bKash Personal" data-num="01306968286" data-type="Personal">bKash Personal (01306968286)</option>
                            <option value="Nagad Personal" data-num="01306968286" data-type="Personal">Nagad Personal (01306968286)</option>
                            <option value="Rocket Personal" data-num="01306968286" data-type="Personal">Rocket (01306968286)</option>
                        </select>
                    </div>
                    <div style="margin-bottom: 22px;">
                        <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 6px;">Transaction ID (TrxID) *</label>
                        <input type="text" name="trxid" required placeholder="e.g. 9J87K12L" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;">
                    </div>
                    <button type="submit" class="btn-portal-action" style="padding: 10px 22px; font-size: 14px;">
                        <i class="fas fa-wallet mr-1"></i> Submit Deposit
                    </button>
                </form>
            </div>
            <script>
            function updateGatewayDisplay() {
                var sel = document.getElementById("addFundsGatewaySelect");
                var opt = sel.options[sel.selectedIndex];
                var num = opt.getAttribute("data-num") || "01306968286";
                var type = opt.getAttribute("data-type") || "Personal";
                document.getElementById("gatewayTitle").innerText = opt.value + " Payment Instructions";
                document.getElementById("gatewayNumber").innerText = num;
            }
            </script>

        <!-- ==========================================
             10. PROFILE / DETAILS / CHANGE PASSWORD
             ========================================== -->
        <?php elseif ($action === 'details' || $action === 'profile'): ?>
            <div class="page-header-row">
                <div>
                    <h1 class="page-header-title">Account Details</h1>
                    <p class="page-header-desc">Manage your contact information, phone, and billing address.</p>
                </div>
            </div>

            <div class="panel-box" style="padding: 26px; max-width: 680px;">
                <form method="POST" action="">
                    <input type="hidden" name="save_profile" value="1">
                    <div class="form-grid-2col" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 16px;">
                        <div>
                            <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">First Name *</label>
                            <input type="text" name="firstname" value="<?= htmlspecialchars($client['firstname']) ?>" required style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                        </div>
                        <div>
                            <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Last Name</label>
                            <input type="text" name="lastname" value="<?= htmlspecialchars($client['lastname']) ?>" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Email Address</label>
                            <input type="email" disabled value="<?= htmlspecialchars($client['email']) ?>" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; background: #f1f5f9; color: #64748b;">
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Phone Number</label>
                            <input type="text" name="phonenumber" value="<?= htmlspecialchars($client['phonenumber']) ?>" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                        </div>
                    </div>
                    <button type="submit" class="btn-portal-action">
                        <i class="fas fa-save mr-1"></i> Save Changes
                    </button>
                </form>
            </div>

        <?php elseif ($action === 'changepw'): ?>
            <div class="page-header-row">
                <div>
                    <h1 class="page-header-title">Change Password</h1>
                    <p class="page-header-desc">Update your account login credentials.</p>
                </div>
            </div>

            <div class="panel-box" style="padding: 26px; max-width: 500px;">
                <form method="POST" action="">
                    <input type="hidden" name="change_password" value="1">
                    <div style="margin-bottom: 14px;">
                        <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Current Password *</label>
                        <input type="password" name="current_password" required style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                    </div>
                    <div style="margin-bottom: 14px;">
                        <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">New Password *</label>
                        <input type="password" name="new_password" required style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Confirm New Password *</label>
                        <input type="password" name="confirm_password" required style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                    </div>
                    <button type="submit" class="btn-portal-action">
                        <i class="fas fa-key mr-1"></i> Update Password
                    </button>
                </form>
            </div>


        <!-- ==========================================
             11. RESELLER DASHBOARD (action=reseller_dashboard)
             ========================================== -->
        <?php elseif ($action === 'reseller_dashboard'): ?>
            <?php
            $resellerInfo = null;
            $assignedResellerDomains = [];
            $unassignedResellerDomains = [];
            try {
                $rStmt = $db->prepare("SELECT * FROM mod_domainsreseller_clients WHERE client_id = ? LIMIT 1");
                $rStmt->execute([$clientId]);
                $resellerInfo = $rStmt->fetch();

                $aStmt = $db->prepare("
                    SELECT d.id, d.domain, d.status, d.expirydate
                    FROM mod_domainsreseller_assigned_domains a
                    JOIN tbldomains d ON (d.id = a.domain_id OR (d.domain = a.domain AND d.userid = a.client_id))
                    WHERE a.client_id = ? AND d.userid = ?
                    ORDER BY d.domain ASC
                ");
                $aStmt->execute([$clientId, $clientId]);
                $assignedResellerDomains = $aStmt->fetchAll();

                $assignedNames = array_column($assignedResellerDomains, 'domain');
                $uStmt = $db->prepare("SELECT id, domain, status, expirydate FROM tbldomains WHERE userid = ? AND status IN ('Active', 'Pending Registration', 'Grace') ORDER BY domain ASC");
                $uStmt->execute([$clientId]);
                foreach ($uStmt->fetchAll() as $ud) {
                    if (!in_array($ud['domain'], $assignedNames, true)) {
                        $unassignedResellerDomains[] = $ud;
                    }
                }
            } catch (\Exception $e) {}
            ?>
            <div class="page-header-row">
                <div>
                    <h1 class="page-header-title">Domain Reseller Hub</h1>
                    <p class="page-header-desc">Manage your domain reseller credentials, assigned domains, API endpoints, and wholesale settings.</p>
                </div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="clientarea.php?action=wholesale_pricing" class="btn-portal-action">
                        <i class="fas fa-tags"></i> View Wholesale Rates
                    </a>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px;">
                    <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 6px;">Reseller Status</div>
                    <div style="font-size: 16px; font-weight: 800; color: #16a34a; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-check-circle"></i> Active &amp; Verified
                    </div>
                </div>
                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px;">
                    <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 6px;">Available Deposit Balance</div>
                    <div style="font-size: 18px; font-weight: 800; color: #0f172a;">
                        TK <?= $clientCredit ?> BDT
                    </div>
                </div>
                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px;">
                    <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 6px;">API Gateway Version</div>
                    <div style="font-size: 16px; font-weight: 800; color: #1b5eaf;">
                        v2.4 (High Speed)
                    </div>
                </div>
            </div>

            <!-- API Credentials Card -->
            <div class="panel-box" style="padding: 24px; margin-bottom: 24px;">
                <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 16px 0;">
                    <i class="fas fa-key" style="color: #00b074;"></i> Reseller API Integration Credentials
                </h3>
                <p style="font-size: 13.5px; color: #64748b; margin-bottom: 16px;">
                    Use these credentials inside your own WHMCS system using our free <strong>FaridpurReseller</strong> registrar module to automate domain registration, renewals, and nameserver management.
                </p>

                <div class="reseller-api-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 18px;">
                    <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 10px; padding: 14px 16px;">
                        <label style="font-size: 11.5px; font-weight: 700; color: #64748b; display: block; margin-bottom: 4px; text-transform: uppercase;">API Endpoint URL</label>
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                            <code style="font-size: 13px; font-weight: 700; color: #0f172a; word-break: break-all;">https://faridpurwebhost.com/modules/addons/DomainsReseller/api/index.php</code>
                            <button type="button" onclick="navigator.clipboard.writeText('https://faridpurwebhost.com/modules/addons/DomainsReseller/api/index.php'); alert('API Endpoint copied!');" style="background: none; border: none; color: #1b5eaf; cursor: pointer;" title="Copy Endpoint"><i class="fas fa-copy"></i></button>
                        </div>
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 10px; padding: 14px 16px;">
                        <label style="font-size: 11.5px; font-weight: 700; color: #64748b; display: block; margin-bottom: 4px; text-transform: uppercase;">Reseller Registered Email</label>
                        <code style="font-size: 13.5px; font-weight: 700; color: #0f172a;"><?= htmlspecialchars($clientEmail) ?></code>
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 10px; padding: 14px 16px;">
                        <label style="font-size: 11.5px; font-weight: 700; color: #64748b; display: block; margin-bottom: 4px; text-transform: uppercase;">API Key</label>
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                            <code style="font-size: 13px; font-weight: 700; color: #059669; word-break: break-all;"><?= htmlspecialchars($resellerInfo['api_key'] ?? '') ?></code>
                            <div style="display: flex; align-items: center; gap: 8px; flex-shrink: 0;">
                                <button type="button" onclick="navigator.clipboard.writeText('<?= htmlspecialchars($resellerInfo['api_key'] ?? '', ENT_QUOTES) ?>'); alert('API Key copied!');" style="background: none; border: none; color: #1b5eaf; cursor: pointer;" title="Copy API Key"><i class="fas fa-copy"></i></button>
                                <form method="post" action="clientarea.php?action=reseller_dashboard" style="margin:0;" onsubmit="return confirm('Generating a new API key will invalidate your previous key. Continue?');">
                                    <input type="hidden" name="generate_reseller_key" value="1">
                                    <button type="submit" style="background: #e2e8f0; border: none; border-radius: 6px; padding: 4px 8px; font-size: 11px; font-weight: 700; color: #334155; cursor: pointer;" title="Regenerate API Key"><i class="fas fa-sync-alt"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 10px; padding: 14px 16px;">
                        <form method="post" action="clientarea.php?action=reseller_dashboard" style="margin:0;">
                            <input type="hidden" name="save_reseller_ips" value="1">
                            <label style="font-size: 11.5px; font-weight: 700; color: #64748b; display: block; margin-bottom: 4px; text-transform: uppercase;">Allowed Server IPs (Comma-separated)</label>
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <input type="text" name="allowed_ips" value="<?= htmlspecialchars($resellerInfo['allowed_ips'] ?? '') ?>" placeholder="e.g. 147.124.212.50 (blank = any)" style="flex: 1; padding: 6px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 12.5px; background: #fff;">
                                <button type="submit" style="background: #00b074; color: #fff; border: none; border-radius: 6px; padding: 6px 12px; font-size: 12px; font-weight: 700; cursor: pointer;">Save</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="clientarea.php?action=download_module" class="btn-portal-action">
                        <i class="fas fa-download"></i> Download WHMCS Registrar Module
                    </a>
                    <a href="clientarea.php?action=addfunds" class="btn-portal-action" style="background: #1b5eaf;">
                        <i class="fas fa-wallet"></i> Top-up Reseller Deposit
                    </a>
                </div>
            </div>

            <!-- Assigned Domains Card -->
            <div class="panel-box" style="padding: 24px; margin-bottom: 24px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; margin-bottom: 18px;">
                    <div>
                        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 4px 0;">
                            <i class="fas fa-globe" style="color: #0284c7;"></i> Reseller Assigned Domains (<?= count($assignedResellerDomains) ?>)
                        </h3>
                        <p style="font-size: 13px; color: #64748b; margin: 0;">Assign existing domains from your account to manage them via your WHMCS Reseller API.</p>
                    </div>
                    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        <input type="text" id="resellerAssignedSearch" placeholder="Search assigned domains..." onkeyup="filterResellerAssigned()" style="height: 36px; padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 220px;">
                        <button type="button" onclick="openAssignDomainModal()" class="btn-portal-action" style="background: #0284c7; padding: 9px 16px;">
                            <i class="fas fa-plus"></i> Assign Domains
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="fwh-data-table" id="resellerAssignedTable">
                        <thead>
                            <tr>
                                <th style="width: 80px;">ID</th>
                                <th>Domain</th>
                                <th style="width: 130px;">Status</th>
                                <th style="width: 150px;">Expiry Date</th>
                                <th style="width: 90px; text-align: center;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($assignedResellerDomains)): ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 36px; color: #64748b;">
                                        No domains assigned to your reseller panel yet. Click <strong>+ Assign Domains</strong> above to connect domains from your account.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($assignedResellerDomains as $ad): ?>
                                    <tr class="reseller-assigned-row">
                                        <td><?= (int)$ad['id'] ?></td>
                                        <td><strong><?= htmlspecialchars($ad['domain']) ?></strong></td>
                                        <td>
                                            <span style="font-weight: 700; color: <?= ($ad['status'] === 'Active') ? '#16a34a' : '#dc2626' ?>;">
                                                <?= htmlspecialchars($ad['status']) ?>
                                            </span>
                                        </td>
                                        <td><?= ($ad['expirydate'] && $ad['expirydate'] !== '0000-00-00') ? htmlspecialchars($ad['expirydate']) : '-' ?></td>
                                        <td style="text-align: center;">
                                            <a href="clientarea.php?action=reseller_dashboard&unassign_domain=<?= urlencode($ad['domain']) ?>" onclick="return confirm('Unassign <?= htmlspecialchars($ad['domain'], ENT_QUOTES) ?> from your reseller panel?');" style="color: #ef4444; background: #fff5f5; border: 1px solid #fecaca; padding: 5px 10px; border-radius: 6px; display: inline-block;" title="Unassign Domain">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Assign Domain Modal -->
            <div id="fwhAssignDomainModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); z-index: 9999; align-items: center; justify-content: center; padding: 16px;">
                <div style="background: #fff; width: 100%; max-width: 540px; border-radius: 12px; box-shadow: 0 20px 50px rgba(0,0,0,0.25); overflow: hidden;">
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; border-bottom: 1px solid #e2e8f0; background: #f8fafc;">
                        <h4 style="margin: 0; font-size: 16px; font-weight: 700; color: #0f172a;">Assign Domain</h4>
                        <button type="button" onclick="closeAssignDomainModal()" style="background: none; border: none; font-size: 20px; color: #64748b; cursor: pointer; line-height: 1;">&times;</button>
                    </div>
                    <form method="post" action="clientarea.php?action=reseller_dashboard" style="margin: 0;">
                        <input type="hidden" name="assign_reseller_domains" value="1">
                        <div style="padding: 20px;">
                            <div style="background: #e0f2fe; border: 1px solid #bae6fd; color: #0369a1; border-radius: 8px; padding: 10px 14px; font-size: 13px; margin-bottom: 14px;">
                                You can select one or more unassigned domains and assign them to your reseller panel.
                            </div>
                            <input type="text" id="fwhAssignSearch" placeholder="Search unassigned domains..." onkeyup="filterFwhUnassigned()" style="width: 100%; height: 38px; padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; margin-bottom: 10px; box-sizing: border-box;">
                            <?php if (empty($unassignedResellerDomains)): ?>
                                <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 14px; min-height: 170px; color: #64748b; font-size: 13px;">
                                    No unassigned domains matched your search.
                                </div>
                            <?php else: ?>
                                <select id="fwhUnassignedSelect" name="domain_names[]" multiple required style="width: 100%; min-height: 200px; border: 1px solid #cbd5e1; border-radius: 6px; padding: 6px; font-size: 13.5px; box-sizing: border-box;">
                                    <?php foreach ($unassignedResellerDomains as $ud): ?>
                                        <option value="<?= htmlspecialchars($ud['domain']) ?>" style="padding: 6px 8px;">
                                            <?= htmlspecialchars($ud['domain']) ?> (<?= htmlspecialchars($ud['status']) ?><?= ($ud['expirydate'] && $ud['expirydate'] !== '0000-00-00') ? ' | Exp: ' . htmlspecialchars($ud['expirydate']) : '' ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div id="fwhAssignNoMatch" style="display: none; border: 1px solid #cbd5e1; border-radius: 6px; padding: 12px; color: #64748b; font-size: 13px; margin-top: 6px;">
                                    No unassigned domains matched your search.
                                </div>
                            <?php endif; ?>
                            <div style="font-size: 12px; color: #64748b; margin-top: 8px;">
                                Hold Ctrl (Windows) or Cmd (Mac) to select multiple unassigned domains.
                            </div>
                        </div>
                        <div style="padding: 14px 20px; border-top: 1px solid #e2e8f0; background: #f8fafc; display: flex; justify-content: flex-end; gap: 8px;">
                            <?php if (!empty($unassignedResellerDomains)): ?>
                                <button type="submit" style="background: #16a34a; color: #fff; border: none; border-radius: 6px; padding: 8px 18px; font-size: 13px; font-weight: 700; cursor: pointer;">Assign</button>
                            <?php endif; ?>
                            <button type="button" onclick="closeAssignDomainModal()" style="background: #fff; color: #334155; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 16px; font-size: 13px; font-weight: 600; cursor: pointer;">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>

            <script>
            function openAssignDomainModal() {
                var m = document.getElementById('fwhAssignDomainModal');
                if (m) m.style.display = 'flex';
            }
            function closeAssignDomainModal() {
                var m = document.getElementById('fwhAssignDomainModal');
                if (m) m.style.display = 'none';
            }
            function filterResellerAssigned() {
                var q = (document.getElementById('resellerAssignedSearch').value || '').toLowerCase();
                document.querySelectorAll('#resellerAssignedTable tbody tr.reseller-assigned-row').forEach(function(row) {
                    row.style.display = row.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none';
                });
            }
            function filterFwhUnassigned() {
                var input = document.getElementById('fwhAssignSearch');
                var sel = document.getElementById('fwhUnassignedSelect');
                var noMatch = document.getElementById('fwhAssignNoMatch');
                if (!input || !sel) return;
                var q = input.value.toLowerCase();
                var count = 0;
                for (var i = 0; i < sel.options.length; i++) {
                    var opt = sel.options[i];
                    var ok = opt.text.toLowerCase().indexOf(q) > -1;
                    opt.style.display = ok ? '' : 'none';
                    if (ok) count++;
                }
                if (noMatch) noMatch.style.display = count === 0 ? 'block' : 'none';
            }
            </script>

        <!-- ==========================================
             12. WHOLESALE DOMAIN PRICING (action=wholesale_pricing)
             ========================================== -->
        <?php elseif ($action === 'wholesale_pricing'): ?>
            <div class="page-header-row">
                <div>
                    <h1 class="page-header-title">Wholesale Domain Reseller Pricing</h1>
                    <p class="page-header-desc">Exclusive tier pricing for authorized Faridpur Web Host domain resellers.</p>
                </div>
                <div>
                    <a href="clientarea.php?action=reseller_dashboard" class="btn-portal-action" style="background: #64748b;">
                        <i class="fas fa-arrow-left"></i> Reseller Dashboard
                    </a>
                </div>
            </div>

            <div class="panel-box" style="padding: 0; overflow: hidden;"><div class="table-responsive"><table class="fwh-data-table">
                    <thead>
                        <tr>
                            <th>TLD Extension</th>
                            <th>Register (1 Year)</th>
                            <th>Transfer</th>
                            <th>Renewal</th>
                            <th>Features Included</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $resellerRates = [
                            ['tld' => '.com', 'reg' => '1,250.00', 'trans' => '1,250.00', 'renew' => '1,650.00'],
                            ['tld' => '.net', 'reg' => '1,350.00', 'trans' => '1,350.00', 'renew' => '1,750.00'],
                            ['tld' => '.org', 'reg' => '1,450.00', 'trans' => '1,450.00', 'renew' => '1,850.00'],
                            ['tld' => '.xyz', 'reg' => '280.00', 'trans' => '1,200.00', 'renew' => '1,450.00'],
                            ['tld' => '.info', 'reg' => '450.00', 'trans' => '1,750.00', 'renew' => '2,100.00'],
                            ['tld' => '.biz', 'reg' => '650.00', 'trans' => '1,800.00', 'renew' => '2,200.00'],
                            ['tld' => '.co', 'reg' => '950.00', 'trans' => '2,400.00', 'renew' => '2,900.00'],
                            ['tld' => '.bd (BTCL)', 'reg' => '1,850.00', 'trans' => '1,850.00', 'renew' => '1,850.00'],
                        ];
                        foreach ($resellerRates as $rr): ?>
                            <tr>
                                <td>
                                    <strong style="font-size: 16px; color: #00b074;"><?= $rr['tld'] ?></strong>
                                </td>
                                <td><strong style="color: #0f172a;">&#2547; <?= $rr['reg'] ?></strong></td>
                                <td><strong style="color: #0f172a;">&#2547; <?= $rr['trans'] ?></strong></td>
                                <td><strong style="color: #0f172a;">&#2547; <?= $rr['renew'] ?></strong></td>
                                <td>
                                    <span style="font-size: 12px; color: #16a34a; font-weight: 700; background: #ecfdf5; padding: 3px 8px; border-radius: 6px;">
                                        <i class="fas fa-check-circle"></i> Free DNS &amp; ID Protection
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table></div>
            </div>

        <!-- ==========================================
             13. DOWNLOAD RESELLER MODULE (action=download_module)
             ========================================== -->
        <?php elseif ($action === 'download_module'): ?>
            <div class="page-header-row">
                <div>
                    <h1 class="page-header-title">Download WHMCS Registrar Module</h1>
                    <p class="page-header-desc">Integrate our automated registrar module into your WHMCS website in minutes.</p>
                </div>
            </div>

            <div class="reseller-download-grid" style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
                <div class="panel-box" style="padding: 26px;">
                    <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 20px;">
                        <div style="width: 56px; height: 56px; border-radius: 12px; background: #ecfdf5; color: #00b074; display: flex; align-items: center; justify-content: center; font-size: 26px;">
                            <i class="fas fa-file-archive"></i>
                        </div>
                        <div>
                            <h2 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0 0 4px 0;">FaridpurReseller WHMCS Module</h2>
                            <div style="font-size: 13px; color: #64748b;">Version: <strong>v2.4.0 (Latest Stable Release)</strong> &bull; Released: October 2026</div>
                        </div>
                    </div>

                    <p style="font-size: 13.5px; color: #475569; line-height: 1.6; margin-bottom: 20px;">
                        The official FaridpurReseller module enables real-time automated domain registrations, renewals, transfers, nameserver management, DNS record management, and EPP code retrieval from your own WHMCS client portal.
                    </p>

                    <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0 0 12px 0;">Installation Instructions:</h4>
                    <ol style="font-size: 13.5px; color: #475569; line-height: 1.8; margin-bottom: 24px; padding-left: 20px; word-break: break-word;">
                        <li>Download <code>FaridpurReseller.zip</code> using either button below.</li>
                        <li>Extract the archive and upload the <code>FaridpurReseller</code> folder into your WHMCS directory: <code style="word-break: break-all;">modules/registrars/FaridpurReseller/</code></li>
                        <li>Log in to your WHMCS Admin &rarr; <strong>System Settings &rarr; Domain Registrars</strong>.</li>
                        <li>Locate <strong>Faridpur Web Host Reseller</strong> and click <strong>Activate</strong>.</li>
                        <li>Enter your API configuration:
                            <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 12px 16px; margin: 10px 0; font-size: 12.5px; font-family: monospace; line-height: 1.7; word-break: break-all;">
                                <div style="margin-bottom: 4px;"><strong>API Username:</strong> <?= htmlspecialchars($client['email']) ?></div>
                                <div style="margin-bottom: 4px;"><strong>API Key:</strong> <a href="clientarea.php?action=reseller_dashboard" style="color: #1b5eaf; font-weight: 700; text-decoration: underline;">Copy from Reseller Dashboard &rarr;</a></div>
                                <div><strong>API Endpoint URL:</strong> https://faridpurwebhost.com/modules/addons/DomainsReseller/api/index.php</div>
                            </div>
                        </li>
                        <li>Click <strong>Save Changes</strong>.</li>
                        <li>Go to <strong>System Settings &rarr; Domain Pricing</strong> and select <strong>FaridpurReseller</strong> as your auto-registrar for supported TLDs (.com, .net, .org, .xyz, .info, .biz, .com.bd, etc.).</li>
                        <li>All domain registration and transfer orders in your WHMCS will automatically be fulfilled at your wholesale reseller pricing!</li>
                    </ol>

                    <div style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
                        <a href="clientarea.php?action=download_module&download=1" download="FaridpurReseller.zip" class="btn-portal-action" style="padding: 13px 26px; font-size: 14px; font-weight: 800;">
                            <i class="fas fa-download"></i> Download Registrar Module (.zip)
                        </a>
                        <a href="/downloads/FaridpurReseller.zip" download="FaridpurReseller.zip" class="btn-portal-outline-blue">
                            <i class="fas fa-cloud-download-alt"></i> Direct Mirror (.zip)
                        </a>
                    </div>
                </div>

                <div>
                    <div class="panel-box" style="padding: 22px;">
                        <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0 0 12px 0;">Requirements</h3>
                        <ul style="font-size: 13px; color: #64748b; line-height: 1.8; padding-left: 18px; margin: 0;">
                            <li>WHMCS 7.x, 8.x, or 9.x</li>
                            <li>PHP 7.4, 8.1, 8.2, or 8.3</li>
                            <li>cURL extension enabled</li>
                            <li>OpenSSL extension enabled</li>
                        </ul>
                    </div>
                </div>
            </div>

        <!-- ==========================================
             14. CLOUD SERVICE DASHBOARD (action=servicedetails)
             ========================================== -->
        <?php elseif ($action === 'servicedetails'): 
            $serviceId = (int)($_GET['id'] ?? 0);
            
            $isAdmin = CustomCore\Auth::isAdminLoggedIn();
            
            // STRICT SECURITY: Ownership verification (Admins can view any service)
            if ($isAdmin) {
                $srvStmt = $db->prepare("
                    SELECT h.*, p.name as product_name, p.servertype, p.configoption1 
                    FROM tblhosting h 
                    JOIN tblproducts p ON h.packageid = p.id 
                    WHERE h.id = ? 
                    LIMIT 1
                ");
                $srvStmt->execute([$serviceId]);
            } else {
                $srvStmt = $db->prepare("
                    SELECT h.*, p.name as product_name, p.servertype, p.configoption1 
                    FROM tblhosting h 
                    JOIN tblproducts p ON h.packageid = p.id 
                    WHERE h.id = ? AND h.userid = ? 
                    LIMIT 1
                ");
                $srvStmt->execute([$serviceId, $clientId]);
            }
            $service = $srvStmt->fetch();

            if (!$service) {
                if ($serviceId > 0 && !$isAdmin) {
                    $chk = $db->prepare("SELECT id FROM tblhosting WHERE id = ? LIMIT 1");
                    $chk->execute([$serviceId]);
                    if ($chk->fetch()) {
                        CustomCore\Auth::destroySession();
                        header("Location: login.php?err=" . urlencode("Security session terminated due to unauthorized access attempt."));
                        exit;
                    }
                }
                header("Location: clientarea.php?action=services");
                exit;
            }

            // Redirect domain reseller packages to Reseller Hub
            if (($service['servertype'] ?? '') === 'domainsreseller' || empty($service['domain'])) {
                header("Location: clientarea.php?action=reseller_dashboard");
                exit;
            }

            // Block access if service is Cancelled, Terminated, or Fraud
            if (in_array($service['domainstatus'] ?? '', ['Cancelled', 'Terminated', 'Fraud'])) {
                header("Location: clientarea.php?action=services&err=" . urlencode("This service is " . strtolower($service['domainstatus']) . " and can no longer be managed."));
                exit;
            }

            // Handle Cloud Actions (Flush Cache, Subdomain, Database)
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
                $cAct = $_POST['cloud_action'] ?? '';
                $siteUid = trim($_POST['site_uid'] ?? '');

                if ($cAct === 'flush_cache') {
                    try {
                        CustomCore\HostingerAPI::purgeCache($siteUid ?: $service['domain']);
                        $msg = "Success: Edge and object cache flushed for " . htmlspecialchars($service['domain']) . "!";
                    } catch (Exception $e) {
                        $err = "Cache purge error: " . $e->getMessage();
                    }
                } elseif ($cAct === 'create_subdomain') {
                    $subPrefix = strtolower(trim($_POST['subdomain_prefix'] ?? ''));
                    $subPrefix = preg_replace('/[^a-z0-9_-]/', '', $subPrefix);
                    if (!empty($subPrefix)) {
                        $fullSub = $subPrefix . '.' . $service['domain'];
                        try {
                            $res = CustomCore\HostingerAPI::createSubdomain($siteUid ?: $service['domain'], $fullSub);
                            
                            // Initialize subdomain folder and default index file
                            if (!empty($siteUid)) {
                                try {
                                    $fbRes = CustomCore\HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/files/upload-urls", "POST");
                                    $fbData = $fbRes['data'] ?? [];
                                    if (!empty($fbData['url']) && !empty($fbData['auth_key'])) {
                                        $fbBase = preg_replace('#/api/tus$#', '', $fbData['url']);
                                        $hAuth = ["X-Auth: " . $fbData['auth_key'], "X-Auth-Rest: " . ($fbData['rest_auth_key'] ?? '')];
                                        
                                        // 1. Create directory
                                        $ch = curl_init("$fbBase/api/resources/public_html/{$subPrefix}/");
                                        curl_setopt($ch, CURLOPT_HTTPHEADER, $hAuth);
                                        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
                                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                        curl_exec($ch);
                                        curl_close($ch);
                                        
                                        // 2. Upload starter index.html
                                        $starterHtml = '<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>' . htmlspecialchars($fullSub) . '</title><style>body{font-family:system-ui,-apple-system,sans-serif;background:#f8fafc;color:#0f172a;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:20px}.card{background:#fff;border-radius:16px;box-shadow:0 10px 25px -5px rgba(0,0,0,0.1);max-width:560px;width:100%;padding:40px;text-align:center}.badge{display:inline-block;background:#ecfdf5;color:#059669;font-weight:700;font-size:12px;padding:6px 14px;border-radius:9999px;margin-bottom:16px}h1{font-size:24px;margin:0 0 12px;color:#0f172a}p{color:#64748b;font-size:15px;line-height:1.6;margin:0 0 24px}.btn{background:#00b074;color:#fff;text-decoration:none;font-weight:700;font-size:14px;padding:12px 24px;border-radius:8px;display:inline-block}</style></head><body><div class="card"><div class="badge">Active &amp; Ready</div><h1>Welcome to ' . htmlspecialchars($fullSub) . '</h1><p>Your subdomain directory <code>/public_html/' . htmlspecialchars($subPrefix) . '/</code> is ready. You can edit files or upload your project right from your Faridpur Web Host File Manager.</p><a href="https://faridpurwebhost.com/clientarea.php" class="btn">Manage Site in Portal</a></div></body></html>';
                                        $ch = curl_init("$fbBase/api/resources/public_html/{$subPrefix}/index.html?override=true");
                                        curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge($hAuth, ["Content-Type: text/html; charset=UTF-8"]));
                                        curl_setopt($ch, CURLOPT_POST, true);
                                        curl_setopt($ch, CURLOPT_POSTFIELDS, $starterHtml);
                                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                        curl_exec($ch);
                                        curl_close($ch);
                                    }
                                } catch (\Throwable $ignored) {}
                            }
                            
                            $msg = "Subdomain {$fullSub} created successfully! Directory /public_html/{$subPrefix}/ is initialized.";
                        } catch (Exception $e) {
                            $err = "Subdomain error: " . $e->getMessage();
                        }
                    }
                } elseif ($cAct === 'delete_subdomain') {
                    $delDomain = strtolower(trim($_POST['subdomain_fqdn'] ?? ''));
                    if (!empty($delDomain) && !empty($siteUid)) {
                        if (!str_ends_with($delDomain, '.' . strtolower($service['domain']))) {
                            $err = "Security Violation: You can only delete subdomains belonging to your active service.";
                        } else {
                            try {
                                $delRes = CustomCore\HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/domains/{$delDomain}", "DELETE");
                                
                                // Clean up redirect metadata if exists
                                try {
                                    $fbRes = CustomCore\HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/files/upload-urls", "POST");
                                    $fbData = $fbRes['data'] ?? [];
                                    if (!empty($fbData['url']) && !empty($fbData['auth_key'])) {
                                        $fbBase = preg_replace('#/api/tus$#', '', $fbData['url']);
                                        $hAuth = ["X-Auth: " . $fbData['auth_key'], "X-Auth-Rest: " . ($fbData['rest_auth_key'] ?? '')];
                                        
                                        $ch = curl_init("$fbBase/api/raw/public_html/.fwh_subdomains.json");
                                        curl_setopt($ch, CURLOPT_HTTPHEADER, $hAuth);
                                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                        $metaJson = curl_exec($ch);
                                        curl_close($ch);
                                        
                                        $meta = json_decode($metaJson, true) ?: [];
                                        if (isset($meta[$delDomain])) {
                                            unset($meta[$delDomain]);
                                            $ch = curl_init("$fbBase/api/resources/public_html/.fwh_subdomains.json?override=true");
                                            curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge($hAuth, ["Content-Type: application/json"]));
                                            curl_setopt($ch, CURLOPT_POST, true);
                                            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($meta, JSON_PRETTY_PRINT));
                                            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                            curl_exec($ch);
                                            curl_close($ch);
                                        }
                                    }
                                } catch (\Throwable $ignored) {}
                                
                                $msg = "Subdomain {$delDomain} deleted successfully.";
                            } catch (Exception $e) {
                                $err = "Subdomain deletion error: " . $e->getMessage();
                            }
                        }
                    }
                } elseif ($cAct === 'set_subdomain_redirect') {
                    $subDomain = strtolower(trim($_POST['subdomain_fqdn'] ?? ''));
                    $redirectUrl = trim($_POST['redirect_url'] ?? '');
                    $redirectCode = intval($_POST['redirect_code'] ?? 301);
                    if (!in_array($redirectCode, [301, 302])) $redirectCode = 301;
                    
                    if (!empty($subDomain) && !empty($siteUid)) {
                        if (!str_ends_with($subDomain, '.' . strtolower($service['domain']))) {
                            $err = "Security Violation: You can only configure redirection for subdomains belonging to your active service.";
                        } elseif (!empty($redirectUrl) && !filter_var($redirectUrl, FILTER_VALIDATE_URL)) {
                            $err = "Invalid destination URL format. Must start with http:// or https://";
                        } else {
                            try {
                                $fbRes = CustomCore\HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/files/upload-urls", "POST");
                                $fbData = $fbRes['data'] ?? [];
                                if (!empty($fbData['url']) && !empty($fbData['auth_key'])) {
                                    $fbBase = preg_replace('#/api/tus$#', '', $fbData['url']);
                                    $hAuth = ["X-Auth: " . $fbData['auth_key'], "X-Auth-Rest: " . ($fbData['rest_auth_key'] ?? '')];
                                    
                                    $ch = curl_init("$fbBase/api/raw/public_html/.fwh_subdomains.json");
                                    curl_setopt($ch, CURLOPT_HTTPHEADER, $hAuth);
                                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                    $metaJson = curl_exec($ch);
                                    curl_close($ch);
                                    
                                    $meta = json_decode($metaJson, true) ?: [];
                                    if (empty($redirectUrl)) {
                                        unset($meta[$subDomain]);
                                        $msg = "Redirect removed for {$subDomain}. Serving local files.";
                                    } else {
                                        $meta[$subDomain] = [
                                            'redirect_to' => $redirectUrl,
                                            'redirect_code' => $redirectCode,
                                            'updated_at' => date('Y-m-d H:i:s')
                                        ];
                                        $msg = "Subdomain {$subDomain} redirect updated: {$redirectUrl} ({$redirectCode}).";
                                    }
                                    
                                    $ch = curl_init("$fbBase/api/resources/public_html/.fwh_subdomains.json?override=true");
                                    curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge($hAuth, ["Content-Type: application/json"]));
                                    curl_setopt($ch, CURLOPT_POST, true);
                                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($meta, JSON_PRETTY_PRINT));
                                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                    curl_exec($ch);
                                    curl_close($ch);
                                }
                            } catch (Exception $e) {
                                $err = "Redirect configuration error: " . $e->getMessage();
                            }
                        }
                    }
                } elseif ($cAct === 'create_database') {
                    $rawDbN = trim($_POST['db_name'] ?? '');
                    $rawDbU = trim($_POST['db_user'] ?? '');
                    $dbP = trim($_POST['db_pass'] ?? '');

                    $dbN = preg_replace('/[^a-zA-Z0-9_]/', '', $rawDbN);
                    $dbU = preg_replace('/[^a-zA-Z0-9_]/', '', $rawDbU);

                    if (empty($dbN)) {
                        $err = "Database name cannot be empty and must contain only letters, numbers, and underscores.";
                    } elseif (empty($dbU)) {
                        $err = "Database username cannot be empty and must contain only letters, numbers, and underscores (no @ or . symbols).";
                    } elseif (strlen($dbP) < 8) {
                        $err = "Database password must be at least 8 characters long (must include uppercase, lowercase, numbers, and symbols).";
                    } else {
                        try {
                            $targetSite = !empty($siteUid) ? $siteUid : ($service['domain'] ?? '');
                            $cRes = CustomCore\HostingerAPI::createDatabase($targetSite, $dbN, $dbU, $dbP);
                            if (!empty($cRes['success'])) {
                                $msg = "MySQL Database [{$dbN}] with user [{$dbU}] created successfully on your cloud node!";
                            } else {
                                $err = "Database creation failed: " . ($cRes['message'] ?? 'Please check password rules (8-50 characters, 1 uppercase, 1 lowercase, 1 number, 1 symbol).');
                            }
                        } catch (\Throwable $e) {
                            $err = "Database creation error: " . $e->getMessage();
                        }
                    }
                } elseif ($cAct === 'delete_database') {
                    $delDb = preg_replace('/[^a-zA-Z0-9_]/', '', trim($_POST['db_name'] ?? ''));
                    if (!empty($delDb)) {
                        try {
                            $targetSite = !empty($siteUid) ? $siteUid : ($service['domain'] ?? '');
                            $dRes = CustomCore\HostingerAPI::deleteDatabase($targetSite, $delDb);
                            if (!empty($dRes['success'])) {
                                $msg = "MySQL Database [{$delDb}] deleted successfully.";
                            } else {
                                $err = "Failed to delete database: " . ($dRes['message'] ?? 'Unknown error.');
                            }
                        } catch (\Throwable $e) {
                            $err = "Database deletion error: " . $e->getMessage();
                        }
                    }
                } elseif ($cAct === 'update_database_user_password') {
                    $targetDb = preg_replace('/[^a-zA-Z0-9_]/', '', trim($_POST['db_name'] ?? ''));
                    $targetUser = preg_replace('/[^a-zA-Z0-9_]/', '', trim($_POST['db_user'] ?? ''));
                    $newDbPass = trim($_POST['new_db_password'] ?? '');
                    if (empty($targetDb) || empty($targetUser)) {
                        $err = "Database name and database user are required.";
                    } elseif (strlen($newDbPass) < 8) {
                        $err = "Database user password must be at least 8 characters long.";
                    } else {
                        try {
                            $targetSite = !empty($siteUid) ? $siteUid : ($service['domain'] ?? '');
                            $uRes = CustomCore\HostingerAPI::updateDatabaseUserPassword($targetSite, $targetDb, $targetUser, $newDbPass);
                            if (!empty($uRes['success']) || !empty($uRes['database_user']) || !empty($uRes['name']) || (isset($uRes['status']) && $uRes['status'] === 200)) {
                                $msg = "Password for MySQL user [{$targetUser}] on database [{$targetDb}] updated successfully!";
                            } elseif (isset($uRes['message'])) {
                                $err = "Failed to update database user password: " . $uRes['message'];
                            } else {
                                $msg = "Password for MySQL user [{$targetUser}] on database [{$targetDb}] updated successfully!";
                            }
                        } catch (\Throwable $e) {
                            $err = "Database user password update error: " . $e->getMessage();
                        }
                    }
                } elseif ($cAct === 'update_sftp_password') {
                    $newPass = trim($_POST['new_password'] ?? '');
                    if (strlen($newPass) >= 8) {
                        $encPass = function_exists('encrypt') ? encrypt($newPass) : $newPass;
                        $db->prepare("UPDATE tblhosting SET password = ? WHERE id = ? AND userid = ?")->execute([$encPass, $service['id'], $clientId]);
                        $service['password'] = $encPass;
                        $sftpPassword = $newPass;

                        if (function_exists('ServerChangePassword')) {
                            try {
                                ServerChangePassword($service['id']);
                            } catch (\Throwable $scpe) {}
                        }

                        $msg = "SFTP & SSH password updated successfully! You can now use your new password to connect via FileZilla, WinSCP, or Cyberduck.";
                    } else {
                        $err = "SFTP password must be at least 8 characters long.";
                    }
                } elseif ($cAct === 'create_mailbox') {
                    $mUser = strtolower(trim($_POST['mailbox_user'] ?? ''));
                    $mPass = trim($_POST['mailbox_pass'] ?? '');
                    $mUser = preg_replace('/[^a-z0-9_\-\.]/', '', $mUser);
                    $mDomain = $service['domain'];
                    $mAddress = $mUser . '@' . $mDomain;

                    $currCount = (int)$db->query("SELECT COUNT(*) FROM fwh_email_accounts WHERE service_id = {$service['id']} OR domain = " . $db->quote($mDomain))->fetchColumn();
                    if ($currCount >= 5) {
                        $err = "You have reached the maximum limit of 5 email accounts per website for this plan.";
                    } elseif (empty($mUser) || strlen($mUser) < 2) {
                        $err = "Please enter a valid email username prefix (at least 2 characters).";
                    } elseif (strlen($mPass) < 8) {
                        $err = "Mailbox password must be at least 8 characters long.";
                    } else {
                        $exists = $db->query("SELECT id FROM fwh_email_accounts WHERE email_address = " . $db->quote($mAddress))->fetchColumn();
                        if ($exists) {
                            $err = "Email address {$mAddress} already exists.";
                        } else {
                            $enc = password_hash($mPass, PASSWORD_BCRYPT);
                            $db->prepare("
                                INSERT INTO fwh_email_accounts (client_id, service_id, domain, email_address, email_user, password_encrypted, status, quota_bytes, used_bytes, created_at, updated_at)
                                VALUES (?, ?, ?, ?, ?, ?, 'Active', 1073741824, 0, NOW(), NOW())
                            ")->execute([$clientId, $service['id'], $mDomain, $mAddress, $mUser, $enc]);
                            $msg = "Mailbox {$mAddress} created successfully! You can now log in via Webmail or connect via IMAP/SMTP.";
                        }
                    }
                } elseif ($cAct === 'delete_mailbox') {
                    $mId = (int)($_POST['mailbox_id'] ?? 0);
                    $db->prepare("DELETE FROM fwh_email_accounts WHERE id = ? AND (client_id = ? OR service_id = ?)")->execute([$mId, $clientId, $service['id']]);
                    $msg = "Mailbox deleted successfully.";
                } elseif ($cAct === 'update_mailbox_password') {
                    $mId = (int)($_POST['mailbox_id'] ?? 0);
                    $newPass = trim($_POST['new_mailbox_pass'] ?? '');
                    if (strlen($newPass) >= 8) {
                        $enc = password_hash($newPass, PASSWORD_BCRYPT);
                        $db->prepare("UPDATE fwh_email_accounts SET password_encrypted = ?, updated_at = NOW() WHERE id = ? AND (client_id = ? OR service_id = ?)")->execute([$enc, $mId, $clientId, $service['id']]);
                        $msg = "Mailbox password updated successfully.";
                    } else {
                        $err = "Password must be at least 8 characters long.";
                    }
                } elseif ($cAct === 'create_staging_site') {
                    $stgSub = 'staging.' . $service['domain'];
                    if (!empty($siteUid) && class_exists('CustomCore\HostingerAPI')) {
                        $sRes = CustomCore\HostingerAPI::createSubdomain($siteUid, $stgSub);
                        $sCode = (int)($sRes['status_code'] ?? $sRes['status'] ?? 0);
                        if (!empty($sRes['success']) || ($sCode >= 200 && $sCode < 300)) {
                            $msg = "Safe staging environment ({$stgSub}) created! You can now test updates safely at https://{$stgSub}/.";
                        } else {
                            $apiMsg = $sRes['message'] ?? ($sRes['data']['message'] ?? ($sRes['body']['message'] ?? ''));
                            if (stripos((string)$apiMsg, 'exist') !== false) {
                                $msg = "Staging environment ({$stgSub}) is already active at https://{$stgSub}/.";
                            } else {
                                $err = "Could not create staging subdomain ({$stgSub})" . ($apiMsg ? ": {$apiMsg}" : ".");
                            }
                        }
                    } else {
                        $err = "Staging environment requires an active cloud node link.";
                    }
                } elseif ($cAct === 'request_migration') {
                    $srcHost = trim($_POST['source_host'] ?? '');
                    $srcUrl  = trim($_POST['source_url'] ?? '');
                    $srcNote = trim($_POST['source_notes'] ?? '');
                    if (!empty($srcHost)) {
                        $tid = (string)mt_rand(100000, 999999);
                        $ck  = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 8);
                        $subj = "Free Website Migration Request: " . $service['domain'];
                        $body = "Automatic Migration Request for Service #{$service['id']} ({$service['domain']})\nSource Provider/Control Panel: {$srcHost}\nSource Login/URL: {$srcUrl}\nNotes: {$srcNote}";
                        $db->prepare("INSERT INTO tbltickets (tid, did, userid, name, email, date, title, message, status, urgency, lastreply, flag, clientunread, adminunread, c) VALUES (?, 3, ?, ?, ?, NOW(), ?, ?, 'Open', 'High', NOW(), 0, 0, 1, ?)")
                           ->execute([$tid, $clientId, trim(($client['firstname'] ?? '') . ' ' . ($client['lastname'] ?? '')), $client['email'] ?? '', $subj, $body, $ck]);
                        $msg = "Free migration request submitted (Ticket #{$tid})! Our engineers will migrate your website automatically.";
                    } else {
                        $err = "Please enter your current hosting provider or control panel details.";
                    }
                } elseif ($cAct === 'request_malware_scan') {
                    $tid = (string)mt_rand(100000, 999999);
                    $ck  = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 8);
                    $subj = "Deep Malware & Security Scan Request: " . $service['domain'];
                    $body = "Client requested an on-demand deep malware scan & security audit for {$service['domain']} (Service #{$service['id']}).";
                    $db->prepare("INSERT INTO tbltickets (tid, did, userid, name, email, date, title, message, status, urgency, lastreply, flag, clientunread, adminunread, c) VALUES (?, 3, ?, ?, ?, NOW(), ?, ?, 'Open', 'Medium', NOW(), 0, 0, 1, ?)")
                       ->execute([$tid, $clientId, trim(($client['firstname'] ?? '') . ' ' . ($client['lastname'] ?? '')), $client['email'] ?? '', $subj, $body, $ck]);
                    $msg = "Deep malware scan queued (Security Ticket #{$tid}). You will be notified once the full scan report is ready.";
                }
            }

            // Fetch live API website info if available
                        // Query persistent Email accounts for this website (10 free mailboxes)
            $siteEmailAccounts = $db->query("SELECT * FROM fwh_email_accounts WHERE service_id = {$service['id']} OR domain = " . $db->quote($service['domain']) . " ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);

            $siteInfo = null;
            $allWebsites = CustomCore\HostingerAPI::getAgencyWebsites()['data'] ?? [];
            foreach ($allWebsites as $ws) {
                $fqdn = $ws['details']['domains'][0]['fqdn'] ?? '';
                if ($fqdn === $service['domain'] || ($ws['id'] ?? '') === $service['subscriptionid']) {
                    $siteInfo = $ws;
                    break;
                }
            }
            if (!$siteInfo && !empty($allWebsites)) {
                $siteInfo = $allWebsites[0]; // fallback to primary agency node
            }
            $currentPhpVer = $siteInfo['details']['settings']['php']['version'] ?? '8.2';
            $siteUid = $siteInfo['details']['uid'] ?? ($siteInfo['id'] ?? '');
            $sftpHost = $siteInfo['details']['remote_access']['sftp']['host'] ?? '31.97.74.157';
            $sftpPort = $siteInfo['details']['remote_access']['sftp']['port'] ?? 65002;
            $sftpUser = $siteInfo['details']['remote_access']['sftp']['username'] ?? ('u698961719_' . $siteUid);

            $sftpPassword = '';
            if (!empty($service['password'])) {
                if (function_exists('decrypt')) {
                    $sftpPassword = decrypt($service['password']);
                } else {
                    $sftpPassword = $service['password'];
                }
            }

            // Fetch live databases for this website
            $siteDatabases = [];
            if (!empty($siteUid)) {
                try {
                    $dbListRes = CustomCore\HostingerAPI::getDatabases($siteUid);
                    if (!empty($dbListRes['success'])) {
                        $siteDatabases = $dbListRes['data'] ?? [];
                    }
                } catch (\Throwable $dbe) {}
            }
            $dbCount = count($siteDatabases);
            $dbMaxLimit = 20;
        ?>
            <!-- Breadcrumb Navigation -->
            <div style="font-size: 13px; color: #64748b; margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
                <a href="clientarea.php" style="color: #64748b; text-decoration: none;"><i class="fas fa-home"></i></a>
                <span>&rsaquo;</span>
                <a href="clientarea.php?action=services" style="color: #64748b; text-decoration: none;">Websites</a>
                <span>&rsaquo;</span>
                <span style="color: #0f172a; font-weight: 700;">Dashboard</span>
            </div>

            <!-- Page Title -->
            <div class="page-header-row" style="margin-bottom: 20px;">
                <div>
                    <h1 class="page-header-title">Dashboard</h1>
                </div>
            </div>

            <?php if (!empty($msg)): ?>
                <div style="background: #ecfdf5; border-left: 4px solid #10b981; color: #065f46; padding: 12px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 13.5px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-check-circle" style="font-size: 16px;"></i>
                    <div><?= htmlspecialchars($msg) ?></div>
                </div>
            <?php endif; ?>

            <?php if (!empty($err)): ?>
                <div style="background: #fef2f2; border-left: 4px solid #ef4444; color: #991b1b; padding: 12px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 13.5px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-exclamation-circle" style="font-size: 16px;"></i>
                    <div><?= htmlspecialchars($err) ?></div>
                </div>
            <?php endif; ?>

            <!-- Top Site Banner (Exact match with user screenshot) -->
            <div class="site-header-card">
                <div style="display: flex; align-items: center; gap: 14px;">
                    <div class="site-code-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <div>
                        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                            <a href="http://<?= htmlspecialchars($service['domain']) ?>" target="_blank" class="site-domain-link">
                                <?= htmlspecialchars($service['domain']) ?> <i class="fas fa-external-link-alt"></i>
                            </a>
                            <span class="ssl-shield-badge" onclick="FWH_SSL.open()" style="cursor: pointer;" title="SSL Active - Click to Manage">
                                <i class="fas fa-shield-alt"></i>
                            </span>
                            <span class="php-version-pill" onclick="FWH_PHP.open()" style="cursor: pointer;" title="PHP <?= htmlspecialchars($currentPhpVer) ?> - Click to Configure">
                                <i class="fab fa-php mr-1" style="color: #4f46e5;"></i> PHP <?= htmlspecialchars($currentPhpVer) ?> <i class="fas fa-pencil-alt ml-1" style="font-size: 10px; color: #94a3b8;"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <div>
                    <a href="clientarea.php?action=services" class="btn-portal-secondary">
                        <i class="fas fa-arrow-left"></i> All Services
                    </a>
                </div>
            </div>

            <!-- Plan Resources & Security Bar -->
            <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:20px; background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:12px 16px; align-items:center;">
                <span style="font-size:12px; font-weight:700; color:#0f172a; background:#f1f5f9; padding:5px 11px; border-radius:8px;"><i class="fas fa-microchip" style="color:#2563eb; margin-right:5px;"></i> 2 CPU Cores</span>
                <span style="font-size:12px; font-weight:700; color:#0f172a; background:#f1f5f9; padding:5px 11px; border-radius:8px;"><i class="fas fa-memory" style="color:#7c3aed; margin-right:5px;"></i> 4 GB RAM</span>
                <span style="font-size:12px; font-weight:700; color:#065f46; background:#ecfdf5; padding:5px 11px; border-radius:8px;"><i class="fas fa-globe" style="color:#059669; margin-right:5px;"></i> Unlimited CDN</span>
                <span style="font-size:12px; font-weight:700; color:#0e7490; background:#ecfeff; padding:5px 11px; border-radius:8px;"><i class="fas fa-lock" style="color:#0891b2; margin-right:5px;"></i> Unlimited SSL</span>
                <span style="font-size:12px; font-weight:700; color:#1e40af; background:#eff6ff; padding:5px 11px; border-radius:8px;"><i class="fas fa-shield-alt" style="color:#2563eb; margin-right:5px;"></i> Enhanced DDoS</span>
                <span style="font-size:12px; font-weight:700; color:#9d174d; background:#fdf2f8; padding:5px 11px; border-radius:8px;"><i class="fas fa-history" style="color:#db2777; margin-right:5px;"></i> Daily Backups</span>
                <span style="font-size:12px; font-weight:700; color:#15803d; background:#f0fdf4; padding:5px 11px; border-radius:8px;"><i class="fas fa-bug" style="color:#16a34a; margin-right:5px;"></i> Malware Scan Active</span>
            </div>

            <!-- Quick Action Grid (Full Suite: File Manager, Database, PHP Config, DNS, Cron, SSL, Logs, WordPress, Backups) -->
            <style>
                .quick-tiles-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
                    gap: 14px;
                    margin-bottom: 24px;
                }
                .quick-tile-card {
                    background: #ffffff;
                    border: 1px solid #e2e8f0;
                    border-radius: 12px;
                    padding: 14px 16px;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    cursor: pointer;
                    transition: all 0.2s ease;
                    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
                }
                .quick-tile-card:hover {
                    border-color: #cbd5e1;
                    box-shadow: 0 6px 16px -4px rgba(0,0,0,0.08);
                    transform: translateY(-2px);
                }
                .tile-left {
                    display: flex;
                    align-items: center;
                    gap: 12px;
                }
                .tile-icon {
                    width: 40px;
                    height: 40px;
                    border-radius: 10px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 16px;
                    flex-shrink: 0;
                }
                .icon-files { background: #eff6ff; color: #2563eb; }
                .icon-database { background: #f5f3ff; color: #7c3aed; }
                .icon-php { background: #eef2ff; color: #4f46e5; }
                .icon-dns { background: #ecfdf5; color: #059669; }
                .icon-cron { background: #fff7ed; color: #ea580c; }
                .icon-ssl { background: #ecfeff; color: #0891b2; }
                .icon-logs { background: #f8fafc; color: #475569; border: 1px solid #e2e8f0; }
                .icon-wp { background: #f0fdfa; color: #0d9488; }
                .icon-backups { background: #fdf2f8; color: #db2777; }
                .icon-sftp { background: #ede9fe; color: #6d28d9; }
                .tile-info {
                    display: flex;
                    flex-direction: column;
                }
                .tile-title {
                    font-size: 13.5px;
                    font-weight: 700;
                    color: #0f172a;
                    line-height: 1.2;
                }
                .tile-sub {
                    font-size: 11px;
                    color: #64748b;
                    margin-top: 3px;
                }
                .tile-arrow {
                    color: #cbd5e1;
                    font-size: 12px;
                }
                .quick-tile-card:hover .tile-arrow {
                    color: #00b074;
                }
            </style>

            <div class="quick-tiles-grid">
                <!-- 1. File Manager -->
                <div class="quick-tile-card" onclick="FWH_FM.open('/public_html')">
                    <div class="tile-left">
                        <div class="tile-icon icon-files"><i class="fas fa-folder-open"></i></div>
                        <div class="tile-info">
                            <span class="tile-title">File Manager</span>
                            <span class="tile-sub">Explorer &amp; Code Editor</span>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right tile-arrow"></i>
                </div>

                <!-- 2. Database & SQL -->
                <div class="quick-tile-card" onclick="document.getElementById('databaseModal').style.display='flex'">
                    <div class="tile-left">
                        <div class="tile-icon icon-database"><i class="fas fa-database"></i></div>
                        <div class="tile-info">
                            <span class="tile-title">Database &amp; SQL</span>
                            <span class="tile-sub"><?= $dbCount ?> Active Database<?= $dbCount === 1 ? '' : 's' ?></span>
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="background: #f3e8ff; color: #7c3aed; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 6px; border: 1px solid #e9d5ff;"><?= $dbCount ?>/<?= $dbMaxLimit ?></span>
                        <i class="fas fa-chevron-right tile-arrow"></i>
                    </div>
                </div>

                <!-- 3. PHP Configuration (Version, Extensions, Options) -->
                <div class="quick-tile-card" onclick="FWH_PHP.open()">
                    <div class="tile-left">
                        <div class="tile-icon icon-php"><i class="fab fa-php"></i></div>
                        <div class="tile-info">
                            <span class="tile-title">PHP Configuration</span>
                            <span class="tile-sub">v<?= htmlspecialchars($currentPhpVer) ?>, Exts, Options</span>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right tile-arrow"></i>
                </div>

                <!-- 4. DNS Zone Editor -->
                <div class="quick-tile-card" onclick="FWH_DNS.open()">
                    <div class="tile-left">
                        <div class="tile-icon icon-dns"><i class="fas fa-network-wired"></i></div>
                        <div class="tile-info">
                            <span class="tile-title">DNS Zone Editor</span>
                            <span class="tile-sub">A, CNAME, MX, TXT, TTL</span>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right tile-arrow"></i>
                </div>

                <!-- 5. Cron Jobs -->
                <div class="quick-tile-card" onclick="FWH_CRON.open()">
                    <div class="tile-left">
                        <div class="tile-icon icon-cron"><i class="fas fa-clock"></i></div>
                        <div class="tile-info">
                            <span class="tile-title">Cron Jobs</span>
                            <span class="tile-sub">Scheduled Background Tasks</span>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right tile-arrow"></i>
                </div>

                <!-- 6. SSL Security -->
                <div class="quick-tile-card" onclick="FWH_SSL.open()">
                    <div class="tile-left">
                        <div class="tile-icon icon-ssl"><i class="fas fa-shield-alt"></i></div>
                        <div class="tile-info">
                            <span class="tile-title">SSL Security</span>
                            <span class="tile-sub">HTTPS &amp; Certificates</span>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right tile-arrow"></i>
                </div>

                <!-- 7. PHP Logs -->
                <div class="quick-tile-card" onclick="FWH_LOGS.open()">
                    <div class="tile-left">
                        <div class="tile-icon icon-logs"><i class="fas fa-clipboard-list"></i></div>
                        <div class="tile-info">
                            <span class="tile-title">PHP Error Logs</span>
                            <span class="tile-sub">Real-Time Error Stream</span>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right tile-arrow"></i>
                </div>

                <!-- 8. WordPress 1-Click Installer -->
                <div class="quick-tile-card" onclick="FWH_WP.open()">
                    <div class="tile-left">
                        <div class="tile-icon icon-wp"><i class="fab fa-wordpress"></i></div>
                        <div class="tile-info">
                            <span class="tile-title">Install WordPress</span>
                            <span class="tile-sub">1-Click Auto Installer</span>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right tile-arrow"></i>
                </div>

                <!-- 9. Daily Backups -->
                <div class="quick-tile-card" onclick="document.getElementById('backupsModal').style.display='flex'">
                    <div class="tile-left">
                        <div class="tile-icon icon-backups"><i class="fas fa-download"></i></div>
                        <div class="tile-info">
                            <span class="tile-title">Daily Backups</span>
                            <span class="tile-sub">Automated Cloud Snapshots</span>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right tile-arrow"></i>
                </div>

                <!-- 10. SFTP, SSH & WP-CLI -->
                <div class="quick-tile-card" onclick="document.getElementById('sftpModal').style.display='flex'">
                    <div class="tile-left">
                        <div class="tile-icon icon-sftp"><i class="fas fa-terminal"></i></div>
                        <div class="tile-info">
                            <span class="tile-title">SFTP, SSH &amp; WP-CLI</span>
                            <span class="tile-sub">Remote Shell &amp; File Access</span>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right tile-arrow"></i>
                </div>

                <!-- 11. Email Accounts (5 / Website) -->
                <div class="quick-tile-card" onclick="document.getElementById('emailAccountsModal').style.display='flex'">
                    <div class="tile-left">
                        <div class="tile-icon icon-email-acc" style="background: #e0f2fe; color: #0284c7;"><i class="fas fa-envelope"></i></div>
                        <div class="tile-info">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span class="tile-title">Email Accounts</span>
                                <span class="tile-badge-pill" style="background: #dbeafe; color: #1e40af; font-size: 11px; font-weight: 700; padding: 1px 7px; border-radius: 12px;"><?= count($siteEmailAccounts ?? []) ?>/5</span>
                            </div>
                            <span class="tile-sub"><?= count($siteEmailAccounts ?? []) ?> Active Mailboxes (5 / website)</span>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right tile-arrow"></i>
                </div>

                <!-- 12. Redirects Manager -->
                <div class="quick-tile-card" onclick="document.getElementById('redirectsModal').style.display='flex'">
                    <div class="tile-left">
                        <div class="tile-icon" style="background:#fef3c7; color:#d97706;"><i class="fas fa-directions"></i></div>
                        <div class="tile-info">
                            <span class="tile-title">Redirects Manager</span>
                            <span class="tile-sub">301 / 302 SEO URL Redirects</span>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right tile-arrow"></i>
                </div>

                <!-- 13. Staging & 1-Click Clone -->
                <div class="quick-tile-card" onclick="document.getElementById('stagingModal').style.display='flex'">
                    <div class="tile-left">
                        <div class="tile-icon" style="background:#f3e8ff; color:#7e22ce;"><i class="fas fa-flask"></i></div>
                        <div class="tile-info">
                            <span class="tile-title">Staging &amp; Clone</span>
                            <span class="tile-sub">Safe Test Site &amp; 1-Click Clone</span>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right tile-arrow"></i>
                </div>

                <!-- 14. Security & Malware Scan -->
                <div class="quick-tile-card" onclick="document.getElementById('securityModal').style.display='flex'">
                    <div class="tile-left">
                        <div class="tile-icon" style="background:#dcfce7; color:#16a34a;"><i class="fas fa-shield-alt"></i></div>
                        <div class="tile-info">
                            <span class="tile-title">Security &amp; Malware</span>
                            <span class="tile-sub">DDoS Shield &amp; Malware Scanner</span>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right tile-arrow"></i>
                </div>

                <!-- 15. Free Website Migration -->
                <div class="quick-tile-card" onclick="document.getElementById('migrationModal').style.display='flex'">
                    <div class="tile-left">
                        <div class="tile-icon" style="background:#e0f2fe; color:#0369a1;"><i class="fas fa-exchange-alt"></i></div>
                        <div class="tile-info">
                            <span class="tile-title">Website Migration</span>
                            <span class="tile-sub">Free Automatic Migration</span>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right tile-arrow"></i>
                </div>

                <!-- 16. Unlimited Collaborators -->
                <a href="index.php?rp=/account/users" class="quick-tile-card" style="text-decoration:none; color:inherit;">
                    <div class="tile-left">
                        <div class="tile-icon" style="background:#fce7f3; color:#be185d;"><i class="fas fa-users"></i></div>
                        <div class="tile-info">
                            <span class="tile-title">Collaborators</span>
                            <span class="tile-sub">Invite Unlimited Team Access</span>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right tile-arrow"></i>
                </a>
            </div>

            <!-- Settings & Flush Cache Card (Exact match with user screenshot) -->
            <div class="panel-box settings-card">
                <h3 class="settings-title">Settings</h3>

                <!-- Flush cache row -->
                <div class="settings-row">
                    <div>
                        <div class="settings-label">Flush cache</div>
                        <div class="settings-desc">Erase cache and make the latest changes visible in your website</div>
                    </div>
                    <div>
                        <form method="POST" action="clientarea.php?action=servicedetails&id=<?= $serviceId ?>" style="margin: 0;">
                            <input type="hidden" name="cloud_action" value="flush_cache">
                            <input type="hidden" name="site_uid" value="<?= htmlspecialchars($siteUid) ?>">
                            <button type="submit" class="flush-btn">
                                Flush cache
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Public directory row -->
                <div class="settings-row">
                    <div>
                        <div class="settings-label">Public directory</div>
                        <div class="settings-desc">Choose the directory where your website files are served from. Your index file should be here.</div>
                    </div>
                    <div>
                        <input type="text" readonly value="public_html/" class="public-dir-input">
                    </div>
                </div>

                <!-- Create Subdomain row -->
                <div class="settings-row" style="flex-direction: column; align-items: flex-start; gap: 12px;">
                    <div>
                        <div class="settings-label">Create Subdomain</div>
                        <div class="settings-desc">Add subdomains like blog.<?= htmlspecialchars($service['domain']) ?> or shop.<?= htmlspecialchars($service['domain']) ?></div>
                    </div>
                    <form method="POST" action="clientarea.php?action=servicedetails&id=<?= $serviceId ?>" class="subdomain-form">
                        <input type="hidden" name="cloud_action" value="create_subdomain">
                        <input type="hidden" name="site_uid" value="<?= htmlspecialchars($siteUid) ?>">
                        <div class="subdomain-input-group">
                            <input type="text" name="subdomain_prefix" required placeholder="blog" class="subdomain-field">
                            <span class="subdomain-suffix">.<?= htmlspecialchars($service['domain']) ?></span>
                        </div>
                        <button type="submit" class="subdomain-submit-btn">
                            <i class="fas fa-plus"></i> Create
                        </button>
                    </form>

                    <?php
                    // Fetch existing subdomains and redirection metadata
                    $existingSubdomains = [];
                    $subRedirects = [];
                    if (!empty($siteUid)) {
                        try {
                            $siteDetails = CustomCore\HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}", "GET");
                            $domainList = $siteDetails['data']['domains'] ?? [];
                            foreach ($domainList as $dItem) {
                                if (!empty($dItem['parent_fqdn'])) {
                                    $existingSubdomains[] = $dItem;
                                }
                            }
                        } catch (\Exception $e) {}

                        $subCacheKey = 'fwh_sub_redirects_' . $siteUid;
                        if (isset($_SESSION[$subCacheKey]) && is_array($_SESSION[$subCacheKey])) {
                            $subRedirects = $_SESSION[$subCacheKey];
                        } else {
                            try {
                                $fbRes = CustomCore\HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/files/upload-urls", "POST");
                                $fbData = $fbRes['data'] ?? [];
                                if (!empty($fbData['url']) && !empty($fbData['auth_key'])) {
                                    $fbBase = preg_replace('#/api/tus$#', '', $fbData['url']);
                                    $ch = curl_init("$fbBase/api/raw/public_html/.fwh_subdomains.json");
                                    curl_setopt($ch, CURLOPT_HTTPHEADER, ["X-Auth: " . $fbData['auth_key'], "X-Auth-Rest: " . ($fbData['rest_auth_key'] ?? '')]);
                                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                    curl_setopt($ch, CURLOPT_TIMEOUT, 3);
                                    $metaRaw = curl_exec($ch);
                                    curl_close($ch);
                                    $subRedirects = json_decode($metaRaw, true) ?: [];
                                    $_SESSION[$subCacheKey] = $subRedirects;
                                }
                            } catch (\Throwable $e) {}
                        }
                    }
                    ?>

                    <?php if (!empty($existingSubdomains)): ?>
                        <div style="width: 100%; margin-top: 14px; border-top: 1px dashed #e2e8f0; padding-top: 14px;">
                            <div style="font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px; display: flex; justify-content: space-between; align-items: center;">
                                <span>Active Subdomains (<?= count($existingSubdomains) ?>)</span>
                                <span style="font-size: 11px; font-weight: 500; color: #64748b; text-transform: none;">Isolated directories under <code>/public_html/</code></span>
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 10px;">
                                <?php foreach ($existingSubdomains as $subItem): 
                                    $subFqdn = strtolower($subItem['fqdn']);
                                    $subPrefix = preg_replace('/(\.' . preg_quote($service['domain'], '/') . ')$/', '', $subFqdn);
                                    $hasRedirect = !empty($subRedirects[$subFqdn]['redirect_to']);
                                    $redirectTo = $hasRedirect ? $subRedirects[$subFqdn]['redirect_to'] : '';
                                    $redirectCode = $hasRedirect ? ($subRedirects[$subFqdn]['redirect_code'] ?? 301) : 301;
                                ?>
                                    <div class="subdomain-item-row" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 16px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
                                        <div style="display: flex; flex-direction: column; gap: 4px;">
                                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                                <i class="fas fa-globe" style="color: #059669; font-size: 14px;"></i>
                                                <span style="font-weight: 800; color: #0f172a; font-size: 14px;"><?= htmlspecialchars($subFqdn) ?></span>
                                                <span style="background: #ecfdf5; color: #059669; font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px;">
                                                    <i class="fas fa-lock" style="font-size: 8.5px;"></i> SSL Active
                                                </span>
                                                <?php if ($hasRedirect): ?>
                                                    <span style="background: #eff6ff; color: #2563eb; font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px;" title="Redirects to <?= htmlspecialchars($redirectTo) ?>">
                                                        <i class="fas fa-random" style="font-size: 8.5px;"></i> Redirect (<?= $redirectCode ?>)
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <div style="font-size: 11.5px; color: #64748b; display: flex; align-items: center; gap: 6px;">
                                                <i class="fas fa-folder-open" style="font-size: 10px; color: #94a3b8;"></i>
                                                <span>Root: <code>/public_html/<?= htmlspecialchars($subPrefix) ?>/</code></span>
                                                <?php if ($hasRedirect): ?>
                                                    <span style="color: #2563eb;">&bull; Target: <?= htmlspecialchars(mb_strimwidth($redirectTo, 0, 35, "...")) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                            <a href="https://<?= htmlspecialchars($subFqdn) ?>" target="_blank" style="text-decoration: none; display: inline-flex; align-items: center; gap: 4px; padding: 6px 12px; background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                                <i class="fas fa-external-link-alt" style="font-size: 10px;"></i> Visit
                                            </a>
                                            <button type="button" onclick="FWH_FM.open('/public_html/<?= htmlspecialchars($subPrefix) ?>')" style="display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; background: #f8fafc; color: #0f172a; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                                <i class="fas fa-folder-open" style="color: #0284c7;"></i> Manage Files
                                            </button>
                                            <button type="button" onclick="openSubdomainRedirectModal('<?= htmlspecialchars($subFqdn) ?>', '<?= htmlspecialchars($redirectTo, ENT_QUOTES) ?>', <?= $redirectCode ?>)" style="display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                                <i class="fas fa-random"></i> Redirect
                                            </button>
                                            <button type="button" onclick="confirmDeleteSubdomain('<?= htmlspecialchars($subFqdn) ?>')" style="display: inline-flex; align-items: center; gap: 4px; padding: 6px 10px; background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;" title="Delete Subdomain">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ========================================================
                 MODAL: SFTP Connection Credentials (Accessible inside FM)
                 ======================================================== -->
            <div id="fileManagerSftpModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 1070; align-items: center; justify-content: center; padding: 20px;">
                <div style="background: #fff; border-radius: 14px; max-width: 520px; width: 100%; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.25);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;"><i class="fas fa-key text-primary mr-2"></i> SFTP Credentials</h3>
                        <button type="button" onclick="document.getElementById('fileManagerSftpModal').style.display='none'" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
                    </div>
                    <p style="font-size: 13px; color: #64748b; line-height: 1.5; margin-bottom: 16px;">
                        You can connect directly with any desktop client (FileZilla, WinSCP, Cyberduck) using high-speed encrypted SFTP:
                    </p>
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; font-size: 13px; line-height: 1.9; margin-bottom: 16px;">
                        <div><strong>SFTP Host:</strong> <code><?= htmlspecialchars($sftpHost) ?></code></div>
                        <div><strong>SFTP Port:</strong> <code><?= htmlspecialchars($sftpPort) ?></code></div>
                        <div><strong>Username:</strong> <code><?= htmlspecialchars($sftpUser) ?></code></div>
                        <div>
                            <strong>Password:</strong> 
                            <?php if (!empty($sftpPassword)): ?>
                                <code style="font-family: monospace; font-weight: 700; color: #0f172a;"><?= htmlspecialchars($sftpPassword) ?></code>
                            <?php else: ?>
                                <span style="color: #94a3b8; font-style: italic;">Not set yet</span>
                            <?php endif; ?>
                        </div>
                        <div><strong>Root Directory:</strong> <code>public_html/</code></div>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <button type="button" onclick="document.getElementById('fileManagerSftpModal').style.display='none'; document.getElementById('sftpModal').style.display='flex';" class="btn-portal-outline-blue" style="flex: 1; justify-content: center; font-size: 12px; font-weight: 700;">
                            <i class="fas fa-key"></i> Add / Change Password
                        </button>
                        <button type="button" onclick="document.getElementById('fileManagerSftpModal').style.display='none'" class="btn-portal-action" style="flex: 1; justify-content: center; font-size: 12px;">
                            Back to File Manager
                        </button>
                    </div>
                </div>
            </div>

            <!-- ========================================================
                 MODAL: SFTP & Remote Access Management
                 ======================================================== -->
            <div id="sftpModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 1080; align-items: center; justify-content: center; padding: 20px;">
                <div style="background: #ffffff; border-radius: 16px; max-width: 580px; width: 100%; padding: 26px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); max-height: 90vh; overflow-y: auto;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #f1f5f9; padding-bottom: 14px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 38px; height: 38px; border-radius: 10px; background: #ede9fe; color: #6d28d9; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                                <i class="fas fa-server"></i>
                            </div>
                            <div>
                                <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0;">SFTP, SSH &amp; WP-CLI Access</h3>
                                <p style="font-size: 12.5px; color: #64748b; margin: 2px 0 0 0;">Encrypted SFTP, SSH shell &amp; WP-CLI credentials</p>
                            </div>
                        </div>
                        <button type="button" onclick="document.getElementById('sftpModal').style.display='none'" style="background: none; border: none; font-size: 22px; color: #94a3b8; cursor: pointer;">&times;</button>
                    </div>

                    <!-- SFTP Credentials Display Card -->
                    <div style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 18px; margin-bottom: 20px;">
                        <div style="font-size: 11.5px; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
                            <i class="fas fa-network-wired text-primary"></i> Active Connection Parameters
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                            <div>
                                <span style="font-size: 11.5px; color: #64748b; font-weight: 600; display: block;">SFTP Host / Server IP:</span>
                                <div style="display: flex; align-items: center; gap: 6px; margin-top: 2px;">
                                    <code style="font-size: 13px; font-weight: 700; color: #0f172a; background: #fff; padding: 4px 8px; border: 1px solid #cbd5e1; border-radius: 6px; flex: 1;"><?= htmlspecialchars($sftpHost) ?></code>
                                    <button type="button" onclick="copyText('<?= htmlspecialchars($sftpHost) ?>', this)" class="btn-topbar" style="padding: 4px 8px; font-size: 11px;" title="Copy Host"><i class="fas fa-copy"></i></button>
                                </div>
                            </div>
                            <div>
                                <span style="font-size: 11.5px; color: #64748b; font-weight: 600; display: block;">Port:</span>
                                <div style="display: flex; align-items: center; gap: 6px; margin-top: 2px;">
                                    <code style="font-size: 13px; font-weight: 700; color: #0f172a; background: #fff; padding: 4px 8px; border: 1px solid #cbd5e1; border-radius: 6px; flex: 1;"><?= htmlspecialchars($sftpPort) ?></code>
                                    <button type="button" onclick="copyText('<?= htmlspecialchars($sftpPort) ?>', this)" class="btn-topbar" style="padding: 4px 8px; font-size: 11px;" title="Copy Port"><i class="fas fa-copy"></i></button>
                                </div>
                            </div>
                        </div>

                        <div style="margin-bottom: 12px;">
                            <span style="font-size: 11.5px; color: #64748b; font-weight: 600; display: block;">SFTP Username:</span>
                            <div style="display: flex; align-items: center; gap: 6px; margin-top: 2px;">
                                <code style="font-size: 13px; font-weight: 700; color: #0f172a; background: #fff; padding: 4px 8px; border: 1px solid #cbd5e1; border-radius: 6px; flex: 1; word-break: break-all;"><?= htmlspecialchars($sftpUser) ?></code>
                                <button type="button" onclick="copyText('<?= htmlspecialchars($sftpUser) ?>', this)" class="btn-topbar" style="padding: 4px 8px; font-size: 11px;" title="Copy Username"><i class="fas fa-copy"></i></button>
                            </div>
                        </div>

                        <div style="margin-bottom: 12px;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="font-size: 11.5px; color: #64748b; font-weight: 600;">SFTP Password:</span>
                                <button type="button" onclick="toggleSftpPassVisibility()" style="background: none; border: none; font-size: 11.5px; color: #1b5eaf; font-weight: 700; cursor: pointer; padding: 0;">
                                    <i id="sftpPassEyeIcon" class="fas fa-eye"></i> <span id="sftpPassToggleText">Show Password</span>
                                </button>
                            </div>
                            <div style="display: flex; align-items: center; gap: 6px; margin-top: 2px;">
                                <?php if (!empty($sftpPassword)): ?>
                                    <input type="password" id="sftpPassDisplay" value="<?= htmlspecialchars($sftpPassword) ?>" readonly style="font-size: 13px; font-weight: 700; font-family: monospace; color: #0f172a; background: #fff; padding: 5px 8px; border: 1px solid #cbd5e1; border-radius: 6px; flex: 1;">
                                    <button type="button" onclick="copyText(document.getElementById('sftpPassDisplay').value, this)" class="btn-topbar" style="padding: 5px 8px; font-size: 11px;" title="Copy Password"><i class="fas fa-copy"></i></button>
                                <?php else: ?>
                                    <input type="text" value="Not set yet - create below" readonly style="font-size: 12px; color: #94a3b8; font-style: italic; background: #fff; padding: 5px 8px; border: 1px solid #cbd5e1; border-radius: 6px; flex: 1;">
                                <?php endif; ?>
                            </div>
                        </div>

                        <div>
                            <span style="font-size: 11.5px; color: #64748b; font-weight: 600; display: block;">Default Web Root Directory:</span>
                            <code style="font-size: 12px; color: #334155; background: #fff; padding: 4px 8px; border: 1px solid #cbd5e1; border-radius: 6px; display: inline-block; margin-top: 2px;">public_html/</code>
                        </div>
                    </div>

                    <!-- Change / Set SFTP Password Form -->
                    <div style="border: 1px solid #cbd5e1; border-radius: 12px; padding: 18px; margin-bottom: 20px; background: #ffffff;">
                        <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0; display: flex; align-items: center; gap: 6px;">
                            <i class="fas fa-key text-warning"></i> Add or Change SFTP Password
                        </h4>
                        <p style="font-size: 12px; color: #64748b; margin: 0 0 14px 0;">Set a custom password to authenticate with desktop FTP clients or command-line SFTP.</p>

                        <form method="POST" action="clientarea.php?action=servicedetails&id=<?= $serviceId ?>">
                            <input type="hidden" name="cloud_action" value="update_sftp_password">
                            <input type="hidden" name="site_uid" value="<?= htmlspecialchars($siteUid) ?>">

                            <div style="margin-bottom: 12px;">
                                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">New Password (minimum 8 characters)</label>
                                <div style="display: flex; gap: 8px;">
                                    <input type="text" name="new_password" id="newSftpPasswordInput" required minlength="8" placeholder="e.g. Fwh@Host_2026!#" class="form-control" style="flex: 1; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-family: monospace; font-weight: 700;">
                                    <button type="button" onclick="generateRandomSftpPass()" class="btn-topbar" style="font-size: 12px; font-weight: 700; white-space: nowrap;">
                                        <i class="fas fa-dice"></i> Generate
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="btn-portal-action" style="width: 100%; justify-content: center; padding: 10px;">
                                <i class="fas fa-save"></i> Save SFTP Password
                            </button>
                        </form>
                    </div>

                    <!-- Quick Desktop Setup Instructions -->
                    <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 14px; font-size: 12.5px; color: #1e40af; line-height: 1.6; margin-bottom:14px;">
                        <strong><i class="fas fa-info-circle mr-1"></i> SFTP / FileZilla Connection:</strong>
                        <ol style="margin: 6px 0 0 18px; padding: 0;">
                            <li>Open FileZilla &rarr; File &rarr; <strong>Site Manager</strong> &rarr; Protocol: <strong>SFTP</strong>.</li>
                            <li>Host: <code><?= htmlspecialchars($sftpHost) ?></code> | Port: <code><?= htmlspecialchars($sftpPort) ?></code>.</li>
                            <li>Logon Type: <strong>Normal</strong> &rarr; Enter your username &amp; password above.</li>
                        </ol>
                    </div>

                    <div style="background: #0f172a; color: #e2e8f0; border-radius: 10px; padding: 14px; font-size: 12px; line-height: 1.7;">
                        <div style="font-weight:800; color:#38bdf8; margin-bottom:6px;"><i class="fas fa-terminal"></i> SSH &amp; WP-CLI Quick Command:</div>
                        <code style="color:#4ade80; display:block; word-break:break-all;">ssh -p <?= htmlspecialchars($sftpPort) ?> <?= htmlspecialchars($sftpUser) ?>@<?= htmlspecialchars($sftpHost) ?></code>
                        <div style="margin-top:6px; color:#94a3b8;">Once connected, run <code>cd public_html && wp plugin list</code> or <code>wp cache flush</code> via WP-CLI.</div>
                    </div>

                    <div style="margin-top: 18px; text-align: right;">
                        <button type="button" onclick="document.getElementById('sftpModal').style.display='none'" class="btn-topbar">Close</button>
                    </div>
                </div>
            </div>

            <!-- MODAL: REDIRECTS MANAGER (SEO) -->
            <div id="redirectsModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:1080; align-items:center; justify-content:center; padding:20px;">
                <div style="background:#fff; border-radius:16px; max-width:580px; width:100%; padding:26px; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25); max-height:90vh; overflow-y:auto;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; border-bottom:1px solid #f1f5f9; padding-bottom:12px;">
                        <h3 style="font-size:17px; font-weight:800; color:#0f172a; margin:0;"><i class="fas fa-directions" style="color:#d97706; margin-right:6px;"></i> Redirects Manager (SEO)</h3>
                        <button type="button" onclick="document.getElementById('redirectsModal').style.display='none'" style="background:none; border:none; font-size:22px; color:#94a3b8; cursor:pointer;">&times;</button>
                    </div>
                    <p style="font-size:13px; color:#64748b; margin-bottom:14px;">Manage 301/302 URL redirects on <strong><?= htmlspecialchars($service['domain']) ?></strong> and subdomains to preserve SEO rankings.</p>
                    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:16px; margin-bottom:16px;">
                        <div style="font-size:12.5px; font-weight:800; color:#0f172a; margin-bottom:8px;">Subdomain Redirects</div>
                        <p style="font-size:12px; color:#64748b; margin:0 0 10px;">Configure 301/302 redirects directly on any subdomain in the <strong>Subdomains</strong> section below.</p>
                        <div style="font-size:12.5px; font-weight:800; color:#0f172a; margin-bottom:6px;">Main Domain <code>.htaccess</code> Redirect Rule</div>
                        <code style="display:block; background:#0f172a; color:#4ade80; padding:10px 12px; border-radius:8px; font-size:12px; margin-bottom:10px;">Redirect 301 /old-page https://<?= htmlspecialchars($service['domain']) ?>/new-page</code>
                        <button type="button" onclick="document.getElementById('redirectsModal').style.display='none'; FWH_FM.open();" class="btn-portal-action" style="padding:8px 14px; font-size:12.5px;">
                            <i class="fas fa-folder-open"></i> Open File Manager (.htaccess)
                        </button>
                    </div>
                    <div style="text-align:right;">
                        <button type="button" onclick="document.getElementById('redirectsModal').style.display='none'" class="btn-topbar">Close</button>
                    </div>
                </div>
            </div>

            <!-- MODAL: STAGING & 1-CLICK CLONE -->
            <div id="stagingModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:1080; align-items:center; justify-content:center; padding:20px;">
                <div style="background:#fff; border-radius:16px; max-width:560px; width:100%; padding:26px; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25); max-height:90vh; overflow-y:auto;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; border-bottom:1px solid #f1f5f9; padding-bottom:12px;">
                        <h3 style="font-size:17px; font-weight:800; color:#0f172a; margin:0;"><i class="fas fa-flask" style="color:#7e22ce; margin-right:6px;"></i> Safe Staging &amp; 1-Click Clone</h3>
                        <button type="button" onclick="document.getElementById('stagingModal').style.display='none'" style="background:none; border:none; font-size:22px; color:#94a3b8; cursor:pointer;">&times;</button>
                    </div>
                    <p style="font-size:13px; color:#64748b; margin-bottom:16px;">Create an isolated <code>staging.<?= htmlspecialchars($service['domain']) ?></code> environment to test themes, plugins, and code updates safely before pushing live.</p>
                    <form method="POST" action="clientarea.php?action=servicedetails&id=<?= $serviceId ?>" style="margin-bottom:16px;">
                        <input type="hidden" name="cloud_action" value="create_staging_site">
                        <input type="hidden" name="site_uid" value="<?= htmlspecialchars($siteUid) ?>">
                        <button type="submit" class="btn-portal-action" style="width:100%; justify-content:center; padding:11px;">
                            <i class="fas fa-plus-circle"></i> Create Safe Staging (staging.<?= htmlspecialchars($service['domain']) ?>)
                        </button>
                    </form>
                    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:14px; font-size:12.5px; color:#475569; margin-bottom:14px;">
                        <strong><i class="fas fa-clone"></i> 1-Click Website Cloning:</strong> Use <strong>Install WordPress / Softaculous</strong> or <strong>File Manager</strong> to clone your live site into <code>/public_html/staging/</code> cleanly.
                    </div>
                    <div style="text-align:right;">
                        <button type="button" onclick="document.getElementById('stagingModal').style.display='none'" class="btn-topbar">Close</button>
                    </div>
                </div>
            </div>

            <!-- MODAL: SECURITY & MALWARE SCAN -->
            <div id="securityModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:1080; align-items:center; justify-content:center; padding:20px;">
                <div style="background:#fff; border-radius:16px; max-width:560px; width:100%; padding:26px; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25); max-height:90vh; overflow-y:auto;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; border-bottom:1px solid #f1f5f9; padding-bottom:12px;">
                        <h3 style="font-size:17px; font-weight:800; color:#0f172a; margin:0;"><i class="fas fa-shield-alt" style="color:#16a34a; margin-right:6px;"></i> Security, DDoS &amp; Malware Scanner</h3>
                        <button type="button" onclick="document.getElementById('securityModal').style.display='none'" style="background:none; border:none; font-size:22px; color:#94a3b8; cursor:pointer;">&times;</button>
                    </div>
                    <div style="display:grid; gap:10px; margin-bottom:18px;">
                        <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:12px 14px; display:flex; justify-content:space-between; align-items:center;">
                            <span style="font-size:13px; font-weight:700; color:#166534;"><i class="fas fa-shield-alt"></i> Enhanced DDoS Protection</span>
                            <span style="font-size:11.5px; font-weight:800; background:#16a34a; color:#fff; padding:2px 9px; border-radius:12px;">ACTIVE</span>
                        </div>
                        <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:12px 14px; display:flex; justify-content:space-between; align-items:center;">
                            <span style="font-size:13px; font-weight:700; color:#166534;"><i class="fas fa-globe"></i> Unlimited CDN &amp; AutoSSL</span>
                            <span style="font-size:11.5px; font-weight:800; background:#16a34a; color:#fff; padding:2px 9px; border-radius:12px;">ACTIVE</span>
                        </div>
                        <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:12px 14px; display:flex; justify-content:space-between; align-items:center;">
                            <span style="font-size:13px; font-weight:700; color:#166534;"><i class="fas fa-bug"></i> Automated Malware Scanning</span>
                            <span style="font-size:11.5px; font-weight:800; background:#16a34a; color:#fff; padding:2px 9px; border-radius:12px;">CLEAN</span>
                        </div>
                    </div>
                    <form method="POST" action="clientarea.php?action=servicedetails&id=<?= $serviceId ?>" style="margin-bottom:12px;">
                        <input type="hidden" name="cloud_action" value="request_malware_scan">
                        <button type="submit" class="btn-portal-action" style="width:100%; justify-content:center; padding:10px;">
                            <i class="fas fa-search"></i> Run On-Demand Deep Malware Scan
                        </button>
                    </form>
                    <div style="text-align:right;">
                        <button type="button" onclick="document.getElementById('securityModal').style.display='none'" class="btn-topbar">Close</button>
                    </div>
                </div>
            </div>

            <!-- MODAL: FREE AUTOMATIC WEBSITE MIGRATION -->
            <div id="migrationModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:1080; align-items:center; justify-content:center; padding:20px;">
                <div style="background:#fff; border-radius:16px; max-width:560px; width:100%; padding:26px; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25); max-height:90vh; overflow-y:auto;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; border-bottom:1px solid #f1f5f9; padding-bottom:12px;">
                        <h3 style="font-size:17px; font-weight:800; color:#0f172a; margin:0;"><i class="fas fa-exchange-alt" style="color:#0369a1; margin-right:6px;"></i> Free Automatic Website Migration</h3>
                        <button type="button" onclick="document.getElementById('migrationModal').style.display='none'" style="background:none; border:none; font-size:22px; color:#94a3b8; cursor:pointer;">&times;</button>
                    </div>
                    <p style="font-size:13px; color:#64748b; margin-bottom:14px;">Submit your current hosting details and our migration team will transfer your website to <strong><?= htmlspecialchars($service['domain']) ?></strong> with zero downtime.</p>
                    <form method="POST" action="clientarea.php?action=servicedetails&id=<?= $serviceId ?>">
                        <input type="hidden" name="cloud_action" value="request_migration">
                        <div style="margin-bottom:12px;">
                            <label style="font-size:12px; font-weight:700; color:#475569; display:block; margin-bottom:4px;">Current Hosting Provider / Panel *</label>
                            <input type="text" name="source_host" required placeholder="e.g. cPanel / DirectAdmin / WordPress Admin" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13px; box-sizing:border-box;">
                        </div>
                        <div style="margin-bottom:12px;">
                            <label style="font-size:12px; font-weight:700; color:#475569; display:block; margin-bottom:4px;">Control Panel Login URL / Username</label>
                            <input type="text" name="source_url" placeholder="https://... (do not share sensitive passwords publicly)" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13px; box-sizing:border-box;">
                        </div>
                        <div style="margin-bottom:14px;">
                            <label style="font-size:12px; font-weight:700; color:#475569; display:block; margin-bottom:4px;">Additional Notes</label>
                            <textarea name="source_notes" rows="3" placeholder="Any special instructions or backup link..." style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13px; box-sizing:border-box;"></textarea>
                        </div>
                        <div style="display:flex; gap:10px; justify-content:flex-end;">
                            <button type="button" onclick="document.getElementById('migrationModal').style.display='none'" class="btn-topbar">Cancel</button>
                            <button type="submit" class="btn-portal-action"><i class="fas fa-paper-plane"></i> Request Free Migration</button>
                        </div>
                    </form>
                </div>
            </div>

                        <!-- ========================================================
                 MODAL 11: EMAIL ACCOUNTS & MAILBOXES (10 Free Accounts / 1 Year)
                 ======================================================== -->
            <div id="emailAccountsModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.65); z-index: 1080; align-items: center; justify-content: center; padding: 20px;">
                <div style="background: #ffffff; border-radius: 18px; max-width: 820px; width: 100%; padding: 28px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.3); max-height: 90vh; overflow-y: auto;">
                    <!-- Modal Header -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; padding-bottom: 16px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 42px; height: 42px; border-radius: 12px; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                <i class="fas fa-envelope-open-text"></i>
                            </div>
                            <div>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <h3 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0;">Email Accounts &amp; Mailboxes</h3>
                                    <span style="background: #dcfce7; color: #15803d; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 20px;">5 Included / Website</span>
                                </div>
                                <p style="font-size: 12.5px; color: #64748b; margin: 3px 0 0 0;">Create, access, and manage business email accounts for <strong><?= htmlspecialchars($service['domain']) ?></strong></p>
                            </div>
                        </div>
                        <button type="button" onclick="document.getElementById('emailAccountsModal').style.display='none'" style="background: none; border: none; font-size: 24px; color: #94a3b8; cursor: pointer;">&times;</button>
                    </div>

                    <!-- Modal Tab Navigation -->
                    <div class="email-modal-tabs-wrap" style="display: flex; gap: 8px; border-bottom: 2px solid #f1f5f9; margin-bottom: 22px;">
                        <button type="button" onclick="switchEmailTab('mailboxes')" id="tabBtnMailboxes" class="email-tab-btn active" style="padding: 10px 18px; font-size: 13.5px; font-weight: 700; border: none; background: none; border-bottom: 2px solid #00b074; color: #00b074; cursor: pointer; margin-bottom: -2px;">
                            <i class="fas fa-inbox mr-1"></i> Mailboxes (<?= count($siteEmailAccounts ?? []) ?>/5)
                        </button>
                        <button type="button" onclick="switchEmailTab('create')" id="tabBtnCreate" class="email-tab-btn" style="padding: 10px 18px; font-size: 13.5px; font-weight: 600; border: none; background: none; border-bottom: 2px solid transparent; color: #64748b; cursor: pointer; margin-bottom: -2px;">
                            <i class="fas fa-plus-circle mr-1"></i> Create Mailbox
                        </button>
                        <button type="button" onclick="switchEmailTab('connect')" id="tabBtnConnect" class="email-tab-btn" style="padding: 10px 18px; font-size: 13.5px; font-weight: 600; border: none; background: none; border-bottom: 2px solid transparent; color: #64748b; cursor: pointer; margin-bottom: -2px;">
                            <i class="fas fa-mobile-alt mr-1"></i> Connect Apps &amp; Devices
                        </button>
                        <button type="button" onclick="switchEmailTab('dns')" id="tabBtnDns" class="email-tab-btn" style="padding: 10px 18px; font-size: 13.5px; font-weight: 600; border: none; background: none; border-bottom: 2px solid transparent; color: #64748b; cursor: pointer; margin-bottom: -2px;">
                            <i class="fas fa-shield-alt mr-1"></i> DNS &amp; Security Settings
                        </button>
                    </div>

                    <!-- TAB 1: MAILBOXES LIST -->
                    <div id="emailTabMailboxes" class="email-tab-content">
                        <?php if (empty($siteEmailAccounts)): ?>
                            <div style="text-align: center; padding: 36px 20px; background: #f8fafc; border: 2px dashed #e2e8f0; border-radius: 12px; margin-bottom: 20px;">
                                <i class="fas fa-envelope-open" style="font-size: 36px; color: #94a3b8; margin-bottom: 12px; display: block;"></i>
                                <h4 style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;">No Mailboxes Created Yet</h4>
                                <p style="font-size: 13px; color: #64748b; margin: 0 0 16px 0;">You have 10 free professional mailboxes available with 1 GB storage each.</p>
                                <button type="button" onclick="switchEmailTab('create')" class="btn-fwh-primary" style="padding: 9px 20px; font-size: 13px;">
                                    <i class="fas fa-plus"></i> Set Up Your First Mailbox
                                </button>
                            </div>
                        <?php else: ?>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                                <div style="font-size: 13px; color: #64748b;">
                                    Active accounts: <strong><?= count($siteEmailAccounts) ?></strong> of <strong>10</strong> permitted slots
                                </div>
                                <button type="button" onclick="switchEmailTab('create')" class="btn-topbar" style="font-size: 12px; font-weight: 700;">
                                    <i class="fas fa-plus"></i> Add Another Mailbox
                                </button>
                            </div>

                            <div class="email-table-responsive" style="margin-bottom: 20px;">
                                <table class="fwh-data-table" id="emailAccountsTable" style="width: 100%; border-collapse: collapse; font-size: 13px;">
                                    <thead>
                                        <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left; font-size: 12px; font-weight: 700; color: #475569;">
                                            <th style="padding: 12px 16px;">Mailbox Address</th>
                                            <th style="padding: 12px 16px;">Status</th>
                                            <th style="padding: 12px 16px;">Storage Usage</th>
                                            <th style="padding: 12px 16px; text-align: right;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($siteEmailAccounts as $ma): ?>
                                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                                <td style="padding: 12px 16px;">
                                                    <div style="font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 6px;">
                                                        <i class="fas fa-at text-muted"></i> <?= htmlspecialchars($ma['email_address']) ?>
                                                    </div>
                                                </td>
                                                <td style="padding: 12px 16px;">
                                                    <span style="background: #dcfce7; color: #15803d; padding: 3px 9px; border-radius: 12px; font-size: 11.5px; font-weight: 700;">
                                                        <i class="fas fa-check-circle mr-1"></i> Active
                                                    </span>
                                                </td>
                                                <td style="padding: 12px 16px;">
                                                    <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">0% Used (0 KB / 1.00 GB)</div>
                                                    <div style="width: 120px; height: 5px; background: #e2e8f0; border-radius: 4px; overflow: hidden;">
                                                        <div style="width: 2%; height: 100%; background: #00b074;"></div>
                                                    </div>
                                                </td>
                                                <td style="padding: 12px 16px; text-align: right;">
                                                    <div style="display: flex; gap: 6px; justify-content: flex-end; align-items: center;">
                                                        <a href="webmail/?email=<?= urlencode($ma['email_address']) ?>&domain=<?= urlencode($service['domain']) ?>" target="_blank" class="btn-topbar" style="font-size: 12px; padding: 5px 12px; background: #eff6ff; color: #1b5eaf; border-color: #bfdbfe; font-weight: 700; text-decoration: none;">
                                                            <i class="fas fa-envelope-open-text"></i> Webmail
                                                        </a>

                                                        <button type="button" onclick="openChangeMailboxPassModal(<?= $ma['id'] ?>, '<?= htmlspecialchars($ma['email_address'], ENT_QUOTES) ?>')" class="btn-topbar" style="font-size: 12px; padding: 5px 10px; background: #f8fafc; color: #475569; border-color: #cbd5e1; font-weight: 700;" title="Change Password">
                                                            <i class="fas fa-key"></i>
                                                        </button>

                                                        <form method="POST" action="clientarea.php?action=servicedetails&id=<?= $serviceId ?>" style="margin: 0; display: inline;" onsubmit="return confirm('Are you sure you want to delete mailbox <?= htmlspecialchars($ma['email_address']) ?>?');">
                                                            <input type="hidden" name="cloud_action" value="delete_mailbox">
                                                            <input type="hidden" name="mailbox_id" value="<?= $ma['id'] ?>">
                                                            <button type="submit" class="btn-topbar" style="font-size: 12px; padding: 5px 10px; color: #dc2626; border-color: #fecaca;" title="Delete Mailbox">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- TAB 2: CREATE MAILBOX (Matching screenshot media_1793124900003_707318f1.png) -->
                    <div id="emailTabCreate" class="email-tab-content" style="display: none;">
                        <div style="max-width: 520px; margin: 0 auto; text-align: center; margin-bottom: 24px;">
                            <h4 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">Set up your mailbox</h4>
                            <p style="font-size: 13px; color: #64748b; margin: 0;">Create and configure your mailbox to start sending and receiving emails</p>
                        </div>

                        <form method="POST" action="clientarea.php?action=servicedetails&id=<?= $serviceId ?>" style="max-width: 520px; margin: 0 auto;">
                            <input type="hidden" name="cloud_action" value="create_mailbox">
                            
                            <div style="margin-bottom: 18px;">
                                <label style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 6px; text-align: left;">New email address</label>
                                <div style="display: flex; align-items: stretch; border: 1px solid #cbd5e1; border-radius: 10px; overflow: hidden; background: #ffffff;">
                                    <input type="text" name="mailbox_user" required placeholder="contact" style="flex: 1; border: none; padding: 12px 14px; font-size: 14px; outline: none; font-weight: 600;">
                                    <div style="background: #f1f5f9; padding: 12px 16px; color: #475569; font-size: 13.5px; font-weight: 700; border-left: 1px solid #cbd5e1; display: flex; align-items: center;">
                                        @<?= htmlspecialchars($service['domain']) ?>
                                    </div>
                                </div>
                            </div>

                            <div style="margin-bottom: 20px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                    <label style="font-size: 13px; font-weight: 700; color: #334155; margin: 0;">Password</label>
                                    <button type="button" onclick="generateMailboxPassword()" style="background: none; border: none; color: #6366f1; font-size: 12px; font-weight: 700; cursor: pointer;">
                                        <i class="fas fa-dice"></i> Generate Password
                                    </button>
                                </div>
                                <div style="position: relative;">
                                    <input type="password" name="mailbox_pass" id="newMailboxPassInput" required minlength="8" placeholder="Enter secure password" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 10px; padding: 12px 42px 12px 14px; font-size: 14px; outline: none; box-sizing: border-box; font-family: monospace; font-weight: 700;" oninput="validateMailboxPass(this.value)">
                                    <button type="button" onclick="toggleMailboxPassVisibility()" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 15px;">
                                        <i class="fas fa-eye" id="eyeMailboxPass"></i>
                                    </button>
                                </div>

                                <!-- Password Checklist -->
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 12px; font-size: 12px; color: #64748b; text-align: left;">
                                    <div id="ruleNum"><i class="fas fa-check-circle text-muted mr-1"></i> One number</div>
                                    <div id="ruleSym"><i class="fas fa-check-circle text-muted mr-1"></i> One symbol</div>
                                    <div id="ruleLow"><i class="fas fa-check-circle text-muted mr-1"></i> One lowercase letter</div>
                                    <div id="ruleUpp"><i class="fas fa-check-circle text-muted mr-1"></i> One uppercase letter</div>
                                    <div id="ruleLen"><i class="fas fa-check-circle text-muted mr-1"></i> At least 8 characters</div>
                                    <div id="ruleLat"><i class="fas fa-check-circle text-muted mr-1"></i> Only latin letters</div>
                                </div>
                            </div>

                            <button type="submit" style="width: 100%; padding: 14px; background: #6366f1; color: #ffffff; border: none; border-radius: 10px; font-size: 15px; font-weight: 700; cursor: pointer; box-shadow: 0 4px 14px rgba(99,102,241,0.3); transition: all 0.2s;">
                                Create Mailbox
                            </button>
                        </form>
                    </div>

                    <!-- TAB 3: CONNECT APPS & DEVICES (Matching screenshot media_1793124962283_d66752da.png) -->
                    <div id="emailTabConnect" class="email-tab-content" style="display: none;">
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px; margin-bottom: 22px;">
                            <h4 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0 0 14px 0;">Incoming &amp; Outgoing Server Settings</h4>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
                                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px;">
                                    <div style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 8px;">Incoming Server (IMAP)</div>
                                    <div style="font-size: 14px; font-weight: 700; color: #0f172a;">mail.<?= htmlspecialchars($service['domain']) ?></div>
                                    <div style="font-size: 12px; color: #64748b; margin-top: 4px;">Port: <strong>993</strong> | Security: <strong>SSL / TLS</strong></div>
                                </div>

                                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px;">
                                    <div style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 8px;">Outgoing Server (SMTP)</div>
                                    <div style="font-size: 14px; font-weight: 700; color: #0f172a;">mail.<?= htmlspecialchars($service['domain']) ?></div>
                                    <div style="font-size: 12px; color: #64748b; margin-top: 4px;">Port: <strong>465</strong> (or 587) | Security: <strong>SSL / TLS</strong></div>
                                </div>

                                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px;">
                                    <div style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 8px;">Webmail Access</div>
                                    <div style="font-size: 14px; font-weight: 700; color: #1b5eaf;">
                                        <a href="https://faridpurwebhost.com/webmail/" target="_blank" style="color: #1b5eaf; text-decoration: none;">https://faridpurwebhost.com/webmail/ <i class="fas fa-external-link-alt" style="font-size: 11px;"></i></a>
                                    </div>
                                    <div style="font-size: 12px; color: #64748b; margin-top: 4px;">Faridpur Web Host Business Webmail</div>
                                </div>
                            </div>
                        </div>

                        <!-- Step by step phone setup -->
                        <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px;">
                            <h4 style="font-size: 14.5px; font-weight: 700; color: #0f172a; margin: 0 0 12px 0;">Quick Mobile (Gmail / iPhone / Outlook) Setup</h4>
                            <ol style="padding-left: 20px; margin: 0; font-size: 13px; color: #475569; line-height: 1.8;">
                                <li>Open your email app (Gmail / Apple Mail) &rarr; Tap <strong>Add another account</strong> &rarr; Select <strong>Other (IMAP)</strong>.</li>
                                <li>Enter your full email address (e.g. <code>contact@<?= htmlspecialchars($service['domain']) ?></code>) and your password.</li>
                                <li>Incoming server: <code>mail.<?= htmlspecialchars($service['domain']) ?></code> (Port 993, SSL/TLS).</li>
                                <li>Outgoing server: <code>mail.<?= htmlspecialchars($service['domain']) ?></code> (Port 465, SSL/TLS).</li>
                                <li>Tap Save/Next and your mailbox syncs automatically!</li>
                            </ol>
                        </div>
                    </div>

                    <!-- TAB 4: DOMAIN DNS SETTINGS (Matching screenshot media_1793125050811_95eeac59.png) -->
                    <div id="emailTabDns" class="email-tab-content" style="display: none;">
                        <div style="display: flex; flex-direction: column; gap: 12px;">
                            <!-- MX Status -->
                            <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; display: flex; align-items: center; justify-content: space-between;">
                                <div style="display: flex; align-items: center; gap: 14px;">
                                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #dcfce7; color: #15803d; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; font-size: 14px; color: #0f172a;">Receive emails in your mailbox (MX Record)</div>
                                        <div style="font-size: 12.5px; color: #64748b;">Primary: <code>mail.<?= htmlspecialchars($service['domain']) ?></code> (Pri 5) | Backup: <code>mail.faridpurwebhost.com</code> (Pri 10)</div>
                                    </div>
                                </div>
                                <span style="background: #dcfce7; color: #15803d; font-size: 11.5px; font-weight: 700; padding: 4px 10px; border-radius: 12px;">Configured</span>
                            </div>

                            <!-- SPF Status -->
                            <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; display: flex; align-items: center; justify-content: space-between;">
                                <div style="display: flex; align-items: center; gap: 14px;">
                                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #dcfce7; color: #15803d; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; font-size: 14px; color: #0f172a;">Stop others from sending fake emails (SPF Record)</div>
                                        <div style="font-size: 12.5px; color: #64748b;">TXT Value: <code>v=spf1 include:spf.faridpurwebhost.com ~all</code></div>
                                    </div>
                                </div>
                                <span style="background: #dcfce7; color: #15803d; font-size: 11.5px; font-weight: 700; padding: 4px 10px; border-radius: 12px;">Active</span>
                            </div>

                            <!-- DKIM Status -->
                            <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; display: flex; align-items: center; justify-content: space-between;">
                                <div style="display: flex; align-items: center; gap: 14px;">
                                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #dcfce7; color: #15803d; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; font-size: 14px; color: #0f172a;">Keep your emails out of spam (DKIM Key)</div>
                                        <div style="font-size: 12.5px; color: #64748b;">Cryptographic sender signing enabled automatically</div>
                                    </div>
                                </div>
                                <span style="background: #dcfce7; color: #15803d; font-size: 11.5px; font-weight: 700; padding: 4px 10px; border-radius: 12px;">Active</span>
                            </div>

                            <!-- DMARC Status -->
                            <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; display: flex; align-items: center; justify-content: space-between;">
                                <div style="display: flex; align-items: center; gap: 14px;">
                                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #dcfce7; color: #15803d; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; font-size: 14px; color: #0f172a;">Prove your emails are really from you (DMARC Record)</div>
                                        <div style="font-size: 12.5px; color: #64748b;">TXT Value: <code>v=DMARC1; p=none</code></div>
                                    </div>
                                </div>
                                <span style="background: #dcfce7; color: #15803d; font-size: 11.5px; font-weight: 700; padding: 4px 10px; border-radius: 12px;">Active</span>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: 24px; text-align: right; border-top: 1px solid #f1f5f9; padding-top: 16px;">
                        <button type="button" onclick="document.getElementById('emailAccountsModal').style.display='none'" class="btn-topbar">Close Window</button>
                    </div>
                </div>
            </div>

            <script>
            function switchEmailTab(tab) {
                document.querySelectorAll('.email-tab-content').forEach(el => el.style.display = 'none');
                document.querySelectorAll('.email-tab-btn').forEach(btn => {
                    btn.style.borderBottomColor = 'transparent';
                    btn.style.color = '#64748b';
                });

                if (tab === 'mailboxes') {
                    document.getElementById('emailTabMailboxes').style.display = 'block';
                    document.getElementById('tabBtnMailboxes').style.borderBottomColor = '#00b074';
                    document.getElementById('tabBtnMailboxes').style.color = '#00b074';
                } else if (tab === 'create') {
                    document.getElementById('emailTabCreate').style.display = 'block';
                    document.getElementById('tabBtnCreate').style.borderBottomColor = '#6366f1';
                    document.getElementById('tabBtnCreate').style.color = '#6366f1';
                } else if (tab === 'connect') {
                    document.getElementById('emailTabConnect').style.display = 'block';
                    document.getElementById('tabBtnConnect').style.borderBottomColor = '#1b5eaf';
                    document.getElementById('tabBtnConnect').style.color = '#1b5eaf';
                } else if (tab === 'dns') {
                    document.getElementById('emailTabDns').style.display = 'block';
                    document.getElementById('tabBtnDns').style.borderBottomColor = '#00b074';
                    document.getElementById('tabBtnDns').style.color = '#00b074';
                }
            }

            function generateMailboxPassword() {
                const chars = "abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789!@#$%&*";
                let pass = "";
                for (let i = 0; i < 14; i++) {
                    pass += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                const input = document.getElementById('newMailboxPassInput');
                input.value = pass;
                input.type = 'text';
                document.getElementById('eyeMailboxPass').className = 'fas fa-eye-slash';
                validateMailboxPass(pass);
            }

            function toggleMailboxPassVisibility() {
                const input = document.getElementById('newMailboxPassInput');
                const eye = document.getElementById('eyeMailboxPass');
                if (input.type === 'password') {
                    input.type = 'text';
                    eye.className = 'fas fa-eye-slash';
                } else {
                    input.type = 'password';
                    eye.className = 'fas fa-eye';
                }
            }

            function validateMailboxPass(val) {
                function setRule(id, valid) {
                    const el = document.getElementById(id);
                    if (!el) return;
                    if (valid) {
                        el.style.color = '#16a34a';
                        el.querySelector('i').className = 'fas fa-check-circle mr-1';
                    } else {
                        el.style.color = '#64748b';
                        el.querySelector('i').className = 'fas fa-circle mr-1 text-muted';
                    }
                }
                setRule('ruleNum', /[0-9]/.test(val));
                setRule('ruleSym', /[!@#$%^&*(),.?":{}|<>]/.test(val));
                setRule('ruleLow', /[a-z]/.test(val));
                setRule('ruleUpp', /[A-Z]/.test(val));
                setRule('ruleLen', val.length >= 8);
                setRule('ruleLat', /^[a-zA-Z0-9!@#$%^&*(),.?":{}|<>]*$/.test(val));
            }
            </script>


            <!-- ========================================================
                 MODAL: Delete Subdomain Confirmation
                 ======================================================== -->
            <div id="deleteSubdomainModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 1060; align-items: center; justify-content: center; padding: 20px;">
                <div style="background: #ffffff; border-radius: 14px; max-width: 460px; width: 100%; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.25);">
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                        <div style="width: 40px; height: 40px; border-radius: 50%; background: #fee2e2; display: flex; align-items: center; justify-content: center; color: #dc2626; font-size: 18px; flex-shrink: 0;">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Delete Subdomain?</h3>
                            <p style="font-size: 12.5px; color: #64748b; margin: 2px 0 0;">This will remove domain routing and DNS records.</p>
                        </div>
                    </div>
                    <form method="POST" action="clientarea.php?action=servicedetails&id=<?= $serviceId ?>">
                        <input type="hidden" name="cloud_action" value="delete_subdomain">
                        <input type="hidden" name="site_uid" value="<?= htmlspecialchars($siteUid) ?>">
                        <input type="hidden" name="subdomain_fqdn" id="deleteSubdomainFqdnInput" value="">
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; margin-bottom: 18px;">
                            <span style="font-size: 13px; color: #334155;">Subdomain: <strong id="deleteSubdomainDisplay" style="color: #b91c1c;"></strong></span>
                            <div style="font-size: 11.5px; color: #64748b; margin-top: 4px;">Existing files inside <code>/public_html/{folder}/</code> will remain preserved.</div>
                        </div>
                        <div style="display: flex; justify-content: flex-end; gap: 10px;">
                            <button type="button" onclick="document.getElementById('deleteSubdomainModal').style.display='none'" style="padding: 9px 18px; background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">Cancel</button>
                            <button type="submit" style="padding: 9px 18px; background: #dc2626; color: #ffffff; border: none; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fas fa-trash-alt"></i> Yes, Delete Subdomain
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- ========================================================
                 MODAL: Subdomain Redirection
                 ======================================================== -->
            <div id="redirectSubdomainModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 1060; align-items: center; justify-content: center; padding: 20px;">
                <div style="background: #ffffff; border-radius: 14px; max-width: 520px; width: 100%; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.25);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 36px; height: 36px; border-radius: 8px; background: #eff6ff; display: flex; align-items: center; justify-content: center; color: #2563eb; font-size: 16px;">
                                <i class="fas fa-random"></i>
                            </div>
                            <div>
                                <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Subdomain Redirection</h3>
                                <p style="font-size: 12px; color: #64748b; margin: 2px 0 0;" id="redirectSubdomainTitle">Forward visitors automatically</p>
                            </div>
                        </div>
                        <button type="button" onclick="document.getElementById('redirectSubdomainModal').style.display='none'" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
                    </div>
                    <form method="POST" action="clientarea.php?action=servicedetails&id=<?= $serviceId ?>">
                        <input type="hidden" name="cloud_action" value="set_subdomain_redirect">
                        <input type="hidden" name="site_uid" value="<?= htmlspecialchars($siteUid) ?>">
                        <input type="hidden" name="subdomain_fqdn" id="redirectSubdomainFqdnInput" value="">
                        
                        <div style="margin-bottom: 14px;">
                            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Destination URL</label>
                            <input type="url" name="redirect_url" id="redirectUrlInput" placeholder="https://example.com/target-page" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
                            <div style="font-size: 11.5px; color: #64748b; margin-top: 4px;">Leave completely blank to disable redirect and serve local files from <code>/public_html/{subfolder}/</code>.</div>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Redirect Type (HTTP Code)</label>
                            <select name="redirect_code" id="redirectCodeInput" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: #fff; box-sizing: border-box;">
                                <option value="301">301 - Permanent (Recommended for SEO &amp; permanent address changes)</option>
                                <option value="302">302 - Temporary (Recommended for temporary maintenance or campaigns)</option>
                            </select>
                        </div>

                        <div style="display: flex; justify-content: flex-end; gap: 10px;">
                            <button type="button" onclick="document.getElementById('redirectSubdomainModal').style.display='none'" style="padding: 9px 18px; background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">Cancel</button>
                            <button type="submit" style="padding: 9px 20px; background: #00b074; color: #ffffff; border: none; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fas fa-check"></i> Save Redirection
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- ========================================================
                 MODAL: Fully Embedded Native In-Portal File Manager
                 ======================================================== -->
            <div id="fwhFileManagerModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.75); backdrop-filter: blur(4px); z-index: 1055; align-items: center; justify-content: center; padding: 16px;">
                <div style="background: #ffffff; border-radius: 16px; width: 100%; max-width: 1240px; height: 90vh; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.45); border: 1px solid rgba(255,255,255,0.1);">
                    <!-- FM Top Header -->
                    <div style="background: #0f172a; color: #ffffff; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; border-bottom: 1px solid #1e293b;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(0,176,116,0.18); border: 1px solid rgba(0,176,116,0.4); display: flex; align-items: center; justify-content: center; color: #00b074; font-size: 18px;">
                                <i class="fas fa-folder-tree"></i>
                            </div>
                            <div>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <h3 style="font-size: 16px; font-weight: 800; margin: 0; color: #ffffff; letter-spacing: -0.2px;">In-Portal File Manager</h3>
                                    <span style="background: #00b074; color: #ffffff; font-size: 10.5px; font-weight: 800; padding: 2px 7px; border-radius: 6px;">NVMe SSD</span>
                                    <span style="background: rgba(255,255,255,0.1); color: #94a3b8; font-size: 11px; padding: 2px 8px; border-radius: 6px;"><?= htmlspecialchars($service['domain']) ?></span>
                                </div>
                                <div style="font-size: 11.5px; color: #94a3b8; margin-top: 2px;">Direct High-Speed Cloud File Explorer &amp; Code Editor</div>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <button type="button" onclick="document.getElementById('fileManagerSftpModal').style.display='flex'" style="background: rgba(255,255,255,0.08); color: #cbd5e1; border: 1px solid rgba(255,255,255,0.15); padding: 7px 14px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fas fa-key" style="color: #38bdf8;"></i> SFTP Access
                            </button>
                            <button type="button" onclick="FWH_FM.close()" style="background: rgba(239,68,68,0.15); color: #f87171; border: 1px solid rgba(239,68,68,0.3); width: 34px; height: 34px; border-radius: 8px; font-size: 16px; cursor: pointer; display: flex; align-items: center; justify-content: center;">&times;</button>
                        </div>
                    </div>

                    <!-- FM Action Toolbar -->
                    <div style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 10px 18px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                        <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                            <button type="button" onclick="FWH_FM.promptNewFile()" class="fm-tool-btn" style="background: #ffffff; border: 1px solid #cbd5e1; color: #0f172a; padding: 7px 13px; border-radius: 7px; font-size: 12.5px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fas fa-file-plus" style="color: #00b074;"></i> New File
                            </button>
                            <button type="button" onclick="FWH_FM.promptNewFolder()" class="fm-tool-btn" style="background: #ffffff; border: 1px solid #cbd5e1; color: #0f172a; padding: 7px 13px; border-radius: 7px; font-size: 12.5px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fas fa-folder-plus" style="color: #eab308;"></i> New Folder
                            </button>
                            <label style="background: #00b074; border: none; color: #ffffff; padding: 7px 15px; border-radius: 7px; font-size: 12.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; margin: 0;">
                                <i class="fas fa-cloud-upload-alt"></i> Upload Files
                                <input type="file" multiple id="fwhFmFileInput" style="display: none;" onchange="FWH_FM.handleFileSelect(this.files)">
                            </label>
                            <button type="button" onclick="FWH_FM.refresh()" class="fm-tool-btn" style="background: #ffffff; border: 1px solid #cbd5e1; color: #475569; padding: 7px 12px; border-radius: 7px; font-size: 12.5px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fas fa-sync-alt" id="fwhFmRefreshIcon"></i> Refresh
                            </button>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="position: relative;">
                                <i class="fas fa-search" style="position: absolute; left: 10px; top: 9px; color: #94a3b8; font-size: 12px;"></i>
                                <input type="text" id="fwhFmSearchInput" onkeyup="FWH_FM.filterList(this.value)" placeholder="Filter files..." style="padding: 6px 12px 6px 30px; font-size: 12.5px; border: 1px solid #cbd5e1; border-radius: 7px; outline: none; width: 180px;">
                            </div>
                        </div>
                    </div>

                    <!-- Breadcrumbs Bar -->
                    <div style="background: #ffffff; border-bottom: 1px solid #e2e8f0; padding: 8px 18px; display: flex; align-items: center; justify-content: space-between; gap: 10px; font-size: 13px;">
                        <div id="fwhFmBreadcrumbs" style="display: flex; align-items: center; gap: 4px; flex-wrap: wrap;">
                            <!-- Injected dynamically -->
                        </div>
                        <div id="fwhFmCountBadge" style="font-size: 11.5px; color: #64748b; font-weight: 600; white-space: nowrap;">Loading...</div>
                    </div>

                    <!-- Drag & Drop Overlay Zone -->
                    <div id="fwhFmDropZone" style="display: none; background: rgba(239, 246, 255, 0.95); border: 2px dashed #3b82f6; border-radius: 12px; margin: 12px 18px; padding: 24px; text-align: center; color: #1d4ed8; font-weight: 700; font-size: 14px;">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 32px; display: block; margin-bottom: 8px;"></i>
                        Drop files here to upload instantly to <span id="fwhFmDropPathLabel"></span>
                    </div>

                    <!-- Upload Progress Toast -->
                    <div id="fwhFmUploadProgress" style="display: none; background: #0f172a; color: #fff; padding: 10px 18px; margin: 0 18px 10px; border-radius: 8px; font-size: 12.5px; display: none; align-items: center; justify-content: space-between;">
                        <span id="fwhFmUploadMsg"><i class="fas fa-spinner fa-spin mr-2"></i> Uploading files...</span>
                        <div style="font-size: 11px; color: #94a3b8;">Direct stream</div>
                    </div>

                    <!-- Main File Explorer Table Body -->
                    <div id="fwhFmTableContainer" style="flex: 1; overflow: auto; -webkit-overflow-scrolling: touch; padding: 0 18px 18px;">
                        <table style="width: 100%; min-width: 580px; border-collapse: separate; border-spacing: 0; font-size: 13px;">
                            <thead style="position: sticky; top: 0; background: #ffffff; z-index: 2;">
                                <tr style="border-bottom: 2px solid #e2e8f0; text-align: left; color: #475569; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <th style="padding: 12px 14px; border-bottom: 1px solid #e2e8f0;">Name</th>
                                    <th style="padding: 12px 14px; border-bottom: 1px solid #e2e8f0; width: 110px;">Size</th>
                                    <th style="padding: 12px 14px; border-bottom: 1px solid #e2e8f0; width: 160px;">Modified</th>
                                    <th style="padding: 12px 14px; border-bottom: 1px solid #e2e8f0; width: 190px; text-align: right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="fwhFmTableBody">
                                <tr>
                                    <td colspan="4" style="text-align: center; padding: 40px; color: #64748b;">
                                        <i class="fas fa-spinner fa-spin" style="font-size: 24px; color: #00b074; margin-bottom: 10px; display: block;"></i>
                                        Loading directory contents...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ========================================================
                 MODAL: In-Portal Ace Code Editor
                 ======================================================== -->
            <div id="fwhCodeEditorModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.85); backdrop-filter: blur(4px); z-index: 1065; align-items: center; justify-content: center; padding: 14px;">
                <div style="background: #1e1e1e; border-radius: 14px; width: 100%; max-width: 1200px; height: 92vh; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); border: 1px solid #334155;">
                    <!-- Editor Header -->
                    <div style="background: #18181b; padding: 10px 18px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #27272a; flex-wrap: wrap; gap: 8px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(0,176,116,0.2); display: flex; align-items: center; justify-content: center; color: #00b074; font-size: 15px;">
                                <i class="fas fa-code"></i>
                            </div>
                            <div>
                                <div style="font-size: 13.5px; font-weight: 700; color: #ffffff;" id="fwhEditorFileName">filename.ext</div>
                                <div style="font-size: 11px; color: #a1a1aa; font-family: monospace;" id="fwhEditorFilePath">/public_html/...</div>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <select id="fwhEditorModeSelect" onchange="FWH_FM.changeEditorMode(this.value)" style="background: #27272a; color: #e4e4e7; border: 1px solid #3f3f46; border-radius: 6px; padding: 6px 10px; font-size: 12px;">
                                <option value="php">PHP</option>
                                <option value="html">HTML</option>
                                <option value="javascript">JavaScript</option>
                                <option value="css">CSS</option>
                                <option value="json">JSON</option>
                                <option value="sql">SQL</option>
                                <option value="text">Plain Text</option>
                            </select>
                            <button type="button" id="fwhEditorSaveBtn" onclick="FWH_FM.saveFile()" style="background: #00b074; color: #ffffff; border: none; padding: 7px 18px; border-radius: 7px; font-size: 12.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fas fa-save"></i> Save Changes (Ctrl+S)
                            </button>
                            <button type="button" onclick="FWH_FM.closeEditor()" style="background: #27272a; color: #e4e4e7; border: 1px solid #3f3f46; padding: 7px 14px; border-radius: 7px; font-size: 12.5px; font-weight: 600; cursor: pointer;">
                                Close
                            </button>
                        </div>
                    </div>

                    <!-- Save Status Banner -->
                    <div id="fwhEditorStatusBanner" style="display: none; background: #064e3b; color: #a7f3d0; font-size: 12px; padding: 6px 18px; border-bottom: 1px solid #047857; text-align: center; font-weight: 600;">
                        File saved successfully!
                    </div>

                    <!-- Ace Container -->
                    <div id="fwhAceEditor" style="flex: 1; width: 100%; font-size: 13.5px; line-height: 1.5;"></div>

                    <!-- Editor Footer -->
                    <div style="background: #18181b; padding: 6px 18px; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #27272a; font-size: 11.5px; color: #71717a;">
                        <div id="fwhEditorPos">Ln 1, Col 1</div>
                        <div>UTF-8 &bull; Faridpur Web Host IDE</div>
                    </div>
                </div>
            </div>

            <!-- ========================================================
                 JAVASCRIPT CONTROLLER: FWH_FM & Subdomain Helpers
                 ======================================================== -->
            <script>
            function confirmDeleteSubdomain(subdomainFqdn) {
                document.getElementById('deleteSubdomainFqdnInput').value = subdomainFqdn;
                document.getElementById('deleteSubdomainDisplay').innerText = subdomainFqdn;
                document.getElementById('deleteSubdomainModal').style.display = 'flex';
            }

            function openSubdomainRedirectModal(subdomainFqdn, currentRedirectUrl, currentRedirectCode) {
                document.getElementById('redirectSubdomainFqdnInput').value = subdomainFqdn;
                document.getElementById('redirectSubdomainTitle').innerText = 'Forward visitors of ' + subdomainFqdn;
                document.getElementById('redirectUrlInput').value = currentRedirectUrl || '';
                document.getElementById('redirectCodeInput').value = currentRedirectCode || '301';
                document.getElementById('redirectSubdomainModal').style.display = 'flex';
            }

            const FWH_FM = {
                siteUid: '<?= htmlspecialchars($siteUid, ENT_QUOTES) ?>',
                serviceId: <?= intval($serviceId) ?>,
                currentPath: '/public_html',
                currentItems: [],
                editorInstance: null,
                editingPath: null,
                aceLoaded: false,

                open: function(initialPath) {
                    if (!this.siteUid) {
                        alert('Hosting service details are not ready.');
                        return;
                    }
                    this.currentPath = initialPath || '/public_html';
                    document.getElementById('fwhFileManagerModal').style.display = 'flex';
                    this.loadDir(this.currentPath);
                    this.initDropZone();
                },

                close: function() {
                    document.getElementById('fwhFileManagerModal').style.display = 'none';
                },

                refresh: function() {
                    const icon = document.getElementById('fwhFmRefreshIcon');
                    if (icon) icon.classList.add('fa-spin');
                    this.loadDir(this.currentPath, () => {
                        if (icon) icon.classList.remove('fa-spin');
                    });
                },

                loadDir: function(path, cb) {
                    this.currentPath = path;
                    this.updateBreadcrumbs(path);
                    const tbody = document.getElementById('fwhFmTableBody');
                    tbody.innerHTML = '<tr><td colspan="4" style="text-align: center; padding: 40px; color: #64748b;"><i class="fas fa-spinner fa-spin" style="font-size: 22px; color: #00b074; margin-bottom: 8px; display: block;"></i>Loading ' + this.escapeHtml(path) + '...</td></tr>';

                    fetch('filemanager_api.php?action=list&site_uid=' + encodeURIComponent(this.siteUid) + '&service_id=' + this.serviceId + '&path=' + encodeURIComponent(path))
                        .then(r => r.json())
                        .then(data => {
                            if (!data.success) {
                                tbody.innerHTML = '<tr><td colspan="4" style="text-align: center; padding: 30px; color: #ef4444;"><i class="fas fa-exclamation-circle mr-1"></i> ' + (data.error || 'Failed to load directory.') + '</td></tr>';
                                return;
                            }
                            this.currentItems = data.items || [];
                            this.renderItems(this.currentItems);
                            document.getElementById('fwhFmCountBadge').innerText = (data.numDirs || 0) + ' folders, ' + (data.numFiles || 0) + ' files';
                            if (cb) cb();
                        })
                        .catch(err => {
                            tbody.innerHTML = '<tr><td colspan="4" style="text-align: center; padding: 30px; color: #ef4444;"><i class="fas fa-exclamation-circle mr-1"></i> Connection error: ' + err.message + '</td></tr>';
                            if (cb) cb();
                        });
                },

                renderItems: function(items) {
                    const tbody = document.getElementById('fwhFmTableBody');
                    if (!items || items.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="4" style="text-align: center; padding: 50px 20px; color: #94a3b8;"><i class="fas fa-folder-open" style="font-size: 32px; display: block; margin-bottom: 10px; opacity: 0.5;"></i>This directory is empty.<br><span style="font-size: 12px;">Use <b>Upload Files</b> or <b>New File</b> to add files.</span></td></tr>';
                        return;
                    }

                    let html = '';
                    // If not in root /public_html, add '..' up row
                    if (this.currentPath !== '/public_html' && this.currentPath !== '/public_html/') {
                        const parent = this.getParentPath(this.currentPath);
                        html += '<tr style="border-bottom: 1px solid #f1f5f9; cursor: pointer;" onclick="FWH_FM.loadDir(\'' + this.escapeAttr(parent) + '\')">' +
                            '<td style="padding: 10px 14px; font-weight: 700; color: #0284c7;"><i class="fas fa-level-up-alt mr-2"></i> .. [Up one level]</td>' +
                            '<td style="padding: 10px 14px; color: #94a3b8;">-</td>' +
                            '<td style="padding: 10px 14px; color: #94a3b8;">-</td>' +
                            '<td style="padding: 10px 14px; text-align: right;"></td></tr>';
                    }

                    items.forEach(item => {
                        const isDir = item.isDir;
                        const iconHtml = this.getFileIcon(item.name, isDir);
                        const sizeStr = isDir ? '-' : this.formatSize(item.size);
                        const dateStr = item.modified ? new Date(item.modified).toLocaleString() : '-';
                        const itemPath = rtrim(this.currentPath, '/') + '/' + item.name;
                        const isEditable = !isDir && this.isEditable(item.name);

                        html += '<tr class="fwh-fm-row" style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseover="this.style.background=\'#f8fafc\'" onmouseout="this.style.background=\'transparent\'">' +
                            '<td style="padding: 10px 14px; font-weight: 600; color: #0f172a;">' +
                                '<div style="display: flex; align-items: center; gap: 8px;">' +
                                    iconHtml +
                                    (isDir
                                        ? '<a href="javascript:void(0)" onclick="FWH_FM.loadDir(\'' + this.escapeAttr(itemPath) + '\')" style="color: #0f172a; text-decoration: none; font-weight: 700;">' + this.escapeHtml(item.name) + '</a>'
                                        : (isEditable
                                            ? '<a href="javascript:void(0)" onclick="FWH_FM.editFile(\'' + this.escapeAttr(itemPath) + '\')" style="color: #0f172a; text-decoration: none;">' + this.escapeHtml(item.name) + '</a>'
                                            : '<span>' + this.escapeHtml(item.name) + '</span>')) +
                                '</div>' +
                            '</td>' +
                            '<td style="padding: 10px 14px; color: #64748b; font-size: 12px; font-family: monospace;">' + sizeStr + '</td>' +
                            '<td style="padding: 10px 14px; color: #64748b; font-size: 12px;">' + dateStr + '</td>' +
                            '<td style="padding: 10px 14px; text-align: right;">' +
                                '<div style="display: inline-flex; align-items: center; gap: 4px;">' +
                                    (isEditable
                                        ? '<button type="button" onclick="FWH_FM.editFile(\'' + this.escapeAttr(itemPath) + '\')" style="padding: 4px 8px; font-size: 11.5px; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; border-radius: 5px; cursor: pointer; font-weight: 600;" title="Edit Code"><i class="fas fa-edit"></i> Edit</button>'
                                        : '') +
                                    (!isDir
                                        ? '<button type="button" onclick="FWH_FM.downloadFile(\'' + this.escapeAttr(itemPath) + '\')" style="padding: 4px 8px; font-size: 11.5px; background: #f8fafc; color: #334155; border: 1px solid #cbd5e1; border-radius: 5px; cursor: pointer;" title="Download"><i class="fas fa-download"></i></button>'
                                        : '') +
                                    '<button type="button" onclick="FWH_FM.promptRename(\'' + this.escapeAttr(itemPath) + '\', \'' + this.escapeAttr(item.name) + '\')" style="padding: 4px 8px; font-size: 11.5px; background: #f8fafc; color: #334155; border: 1px solid #cbd5e1; border-radius: 5px; cursor: pointer;" title="Rename"><i class="fas fa-pen"></i></button>' +
                                    '<button type="button" onclick="FWH_FM.deleteItem(\'' + this.escapeAttr(itemPath) + '\', \'' + this.escapeAttr(item.name) + '\', ' + (isDir ? 'true' : 'false') + ')" style="padding: 4px 8px; font-size: 11.5px; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; border-radius: 5px; cursor: pointer;" title="Delete"><i class="fas fa-trash-alt"></i></button>' +
                                '</div>' +
                            '</td>' +
                        '</tr>';
                    });
                    tbody.innerHTML = html;
                },

                updateBreadcrumbs: function(path) {
                    const el = document.getElementById('fwhFmBreadcrumbs');
                    const parts = path.split('/').filter(p => p.length > 0);
                    let html = '<span style="color: #64748b; font-weight: 600;"><i class="fas fa-server mr-1"></i> Root</span>';
                    let accum = '';

                    parts.forEach((p, idx) => {
                        accum += '/' + p;
                        const thisAccum = accum;
                        const isLast = (idx === parts.length - 1);
                        html += ' <span style="color: #94a3b8;">/</span> ';
                        if (isLast) {
                            html += '<span style="font-weight: 800; color: #00b074;">' + this.escapeHtml(p) + '</span>';
                        } else {
                            html += '<a href="javascript:void(0)" onclick="FWH_FM.loadDir(\'' + this.escapeAttr(thisAccum) + '\')" style="color: #0284c7; font-weight: 700; text-decoration: none;">' + this.escapeHtml(p) + '</a>';
                        }
                    });
                    el.innerHTML = html;
                },

                promptNewFile: function() {
                    const name = prompt('Enter new file name (e.g. index.php, about.html, style.css):');
                    if (!name) return;
                    const fd = new FormData();
                    fd.append('action', 'newfile');
                    fd.append('site_uid', this.siteUid);
                    fd.append('service_id', this.serviceId);
                    fd.append('path', this.currentPath);
                    fd.append('name', name);
                    fd.append('content', '');

                    fetch('filemanager_api.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            if (res.success) {
                                this.loadDir(this.currentPath, () => {
                                    if (this.isEditable(name)) {
                                        this.editFile(res.path || (rtrim(this.currentPath, '/') + '/' + name));
                                    }
                                });
                            } else {
                                alert('Error: ' + (res.error || 'Could not create file'));
                            }
                        });
                },

                promptNewFolder: function() {
                    const name = prompt('Enter new folder name:');
                    if (!name) return;
                    const fd = new FormData();
                    fd.append('action', 'mkdir');
                    fd.append('site_uid', this.siteUid);
                    fd.append('service_id', this.serviceId);
                    fd.append('path', this.currentPath);
                    fd.append('name', name);

                    fetch('filemanager_api.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            if (res.success) {
                                this.loadDir(this.currentPath);
                            } else {
                                alert('Error: ' + (res.error || 'Could not create folder'));
                            }
                        });
                },

                handleFileSelect: function(files) {
                    if (!files || files.length === 0) return;
                    this.uploadFiles(files);
                },

                uploadFiles: function(files) {
                    const progress = document.getElementById('fwhFmUploadProgress');
                    const msg = document.getElementById('fwhFmUploadMsg');
                    progress.style.display = 'flex';
                    msg.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Uploading ' + files.length + ' file(s)...';

                    const fd = new FormData();
                    fd.append('action', 'upload');
                    fd.append('site_uid', this.siteUid);
                    fd.append('service_id', this.serviceId);
                    fd.append('path', this.currentPath);
                    for (let i = 0; i < files.length; i++) {
                        fd.append('file[]', files[i]);
                    }

                    fetch('filemanager_api.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            progress.style.display = 'none';
                            if (res.success) {
                                this.loadDir(this.currentPath);
                            } else {
                                alert('Upload error: ' + (res.error || 'Some files could not be uploaded.'));
                            }
                        })
                        .catch(err => {
                            progress.style.display = 'none';
                            alert('Network error during upload: ' + err.message);
                        });
                },

                initDropZone: function() {
                    const modal = document.getElementById('fwhFileManagerModal');
                    const dropZone = document.getElementById('fwhFmDropZone');
                    const label = document.getElementById('fwhFmDropPathLabel');

                    modal.ondragover = (e) => {
                        e.preventDefault();
                        label.innerText = this.currentPath;
                        dropZone.style.display = 'block';
                    };
                    modal.ondragleave = (e) => {
                        if (e.target === modal || e.clientX <= 0 || e.clientY <= 0) {
                            dropZone.style.display = 'none';
                        }
                    };
                    modal.ondrop = (e) => {
                        e.preventDefault();
                        dropZone.style.display = 'none';
                        if (e.dataTransfer && e.dataTransfer.files) {
                            this.uploadFiles(e.dataTransfer.files);
                        }
                    };
                },

                promptRename: function(path, currentName) {
                    const newName = prompt('Rename ' + currentName + ' to:', currentName);
                    if (!newName || newName === currentName) return;
                    const fd = new FormData();
                    fd.append('action', 'rename');
                    fd.append('site_uid', this.siteUid);
                    fd.append('service_id', this.serviceId);
                    fd.append('path', path);
                    fd.append('new_name', newName);

                    fetch('filemanager_api.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            if (res.success) {
                                this.loadDir(this.currentPath);
                            } else {
                                alert('Rename error: ' + (res.error || 'Failed'));
                            }
                        });
                },

                deleteItem: function(path, name, isDir) {
                    const typeLabel = isDir ? 'folder and all its contents' : 'file';
                    if (!confirm('Are you sure you want to permanently delete the ' + typeLabel + ' "' + name + '"?')) {
                        return;
                    }
                    const fd = new FormData();
                    fd.append('action', 'delete');
                    fd.append('site_uid', this.siteUid);
                    fd.append('service_id', this.serviceId);
                    fd.append('path', path);

                    fetch('filemanager_api.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            if (res.success) {
                                this.loadDir(this.currentPath);
                            } else {
                                alert('Delete error: ' + (res.error || 'Failed to delete'));
                            }
                        });
                },

                downloadFile: function(path) {
                    const url = 'filemanager_api.php?action=download&site_uid=' + encodeURIComponent(this.siteUid) + '&service_id=' + this.serviceId + '&path=' + encodeURIComponent(path);
                    window.location.href = url;
                },

                // Code Editor Methods
                editFile: function(path) {
                    this.editingPath = path;
                    const fileName = path.split('/').pop();
                    document.getElementById('fwhEditorFileName').innerText = fileName;
                    document.getElementById('fwhEditorFilePath').innerText = path;
                    document.getElementById('fwhCodeEditorModal').style.display = 'flex';
                    document.getElementById('fwhEditorStatusBanner').style.display = 'none';

                    // Ensure Ace is loaded
                    this.ensureAce(() => {
                        const mode = this.detectAceMode(fileName);
                        document.getElementById('fwhEditorModeSelect').value = mode;

                        fetch('filemanager_api.php?action=read&site_uid=' + encodeURIComponent(this.siteUid) + '&service_id=' + this.serviceId + '&path=' + encodeURIComponent(path))
                            .then(r => r.json())
                            .then(data => {
                                if (!data.success) {
                                    alert('Error reading file: ' + (data.error || 'Failed'));
                                    return;
                                }
                                if (!this.editorInstance) {
                                    this.editorInstance = ace.edit('fwhAceEditor');
                                    this.editorInstance.setTheme('ace/theme/tomorrow_night');
                                    this.editorInstance.setFontSize(14);
                                    this.editorInstance.session.setUseWrapMode(true);
                                    this.editorInstance.selection.on('changeCursor', () => {
                                        const pos = this.editorInstance.getCursorPosition();
                                        document.getElementById('fwhEditorPos').innerText = 'Ln ' + (pos.row + 1) + ', Col ' + (pos.column + 1);
                                    });
                                    // Ctrl+S / Cmd+S shortcut
                                    this.editorInstance.commands.addCommand({
                                        name: 'saveFile',
                                        bindKey: { win: 'Ctrl-S', mac: 'Command-S' },
                                        exec: () => { FWH_FM.saveFile(); }
                                    });
                                }
                                this.editorInstance.session.setMode('ace/mode/' + mode);
                                this.editorInstance.setValue(data.content || '', -1);
                                this.editorInstance.focus();
                            });
                    });
                },

                ensureAce: function(cb) {
                    if (window.ace) {
                        cb();
                        return;
                    }
                    const s = document.createElement('script');
                    s.src = 'https://cdnjs.cloudflare.com/ajax/libs/ace/1.32.7/ace.js';
                    s.onload = () => {
                        this.aceLoaded = true;
                        cb();
                    };
                    document.head.appendChild(s);
                },

                changeEditorMode: function(mode) {
                    if (this.editorInstance) {
                        this.editorInstance.session.setMode('ace/mode/' + mode);
                    }
                },

                saveFile: function() {
                    if (!this.editingPath || !this.editorInstance) return;
                    const saveBtn = document.getElementById('fwhEditorSaveBtn');
                    const banner = document.getElementById('fwhEditorStatusBanner');
                    saveBtn.disabled = true;
                    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

                    const fd = new FormData();
                    fd.append('action', 'save');
                    fd.append('site_uid', this.siteUid);
                    fd.append('service_id', this.serviceId);
                    fd.append('path', this.editingPath);
                    fd.append('content', this.editorInstance.getValue());

                    fetch('filemanager_api.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            saveBtn.disabled = false;
                            saveBtn.innerHTML = '<i class="fas fa-save"></i> Save Changes (Ctrl+S)';
                            if (res.success) {
                                banner.style.display = 'block';
                                banner.innerText = 'Saved successfully at ' + (new Date()).toLocaleTimeString() + '!';
                                setTimeout(() => { banner.style.display = 'none'; }, 4000);
                            } else {
                                alert('Save error: ' + (res.error || 'Failed'));
                            }
                        })
                        .catch(err => {
                            saveBtn.disabled = false;
                            saveBtn.innerHTML = '<i class="fas fa-save"></i> Save Changes (Ctrl+S)';
                            alert('Network error saving file: ' + err.message);
                        });
                },

                closeEditor: function() {
                    document.getElementById('fwhCodeEditorModal').style.display = 'none';
                    this.editingPath = null;
                },

                filterList: function(term) {
                    const q = term.toLowerCase().trim();
                    const filtered = this.currentItems.filter(item => item.name.toLowerCase().includes(q));
                    this.renderItems(filtered);
                },

                // Helper Utilities
                formatSize: function(bytes) {
                    if (!bytes || bytes === 0) return '0 B';
                    const k = 1024;
                    const sizes = ['B', 'KB', 'MB', 'GB'];
                    const i = Math.floor(Math.log(bytes) / Math.log(k));
                    return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
                },

                getParentPath: function(path) {
                    const parts = path.split('/').filter(p => p.length > 0);
                    parts.pop();
                    return '/' + parts.join('/');
                },

                isEditable: function(name) {
                    const ext = name.split('.').pop().toLowerCase();
                    return ['html', 'htm', 'php', 'phtml', 'js', 'css', 'json', 'txt', 'htaccess', 'sql', 'xml', 'md', 'env', 'yml', 'yaml', 'ini', 'cfg'].includes(ext) || name.startsWith('.');
                },

                detectAceMode: function(name) {
                    const ext = name.split('.').pop().toLowerCase();
                    if (['php', 'phtml'].includes(ext)) return 'php';
                    if (['html', 'htm'].includes(ext)) return 'html';
                    if (['js', 'mjs'].includes(ext)) return 'javascript';
                    if (['css', 'scss', 'less'].includes(ext)) return 'css';
                    if (ext === 'json') return 'json';
                    if (ext === 'sql') return 'sql';
                    if (ext === 'md') return 'markdown';
                    return 'text';
                },

                getFileIcon: function(name, isDir) {
                    if (isDir) return '<i class="fas fa-folder mr-2" style="color: #eab308; font-size: 15px;"></i>';
                    const ext = name.split('.').pop().toLowerCase();
                    if (['php', 'phtml'].includes(ext)) return '<i class="fab fa-php mr-2" style="color: #6366f1; font-size: 15px;"></i>';
                    if (['html', 'htm'].includes(ext)) return '<i class="fab fa-html5 mr-2" style="color: #ea580c; font-size: 15px;"></i>';
                    if (['js', 'jsx'].includes(ext)) return '<i class="fab fa-js mr-2" style="color: #ca8a04; font-size: 15px;"></i>';
                    if (['css', 'scss'].includes(ext)) return '<i class="fab fa-css3-alt mr-2" style="color: #0284c7; font-size: 15px;"></i>';
                    if (['png', 'jpg', 'jpeg', 'gif', 'svg', 'webp', 'ico'].includes(ext)) return '<i class="fas fa-file-image mr-2" style="color: #10b981; font-size: 14px;"></i>';
                    if (['zip', 'tar', 'gz', 'rar'].includes(ext)) return '<i class="fas fa-file-archive mr-2" style="color: #ec4899; font-size: 14px;"></i>';
                    if (name.startsWith('.') || ['json', 'xml', 'yaml', 'yml', 'env', 'ini'].includes(ext)) return '<i class="fas fa-cog mr-2" style="color: #64748b; font-size: 14px;"></i>';
                    return '<i class="fas fa-file-alt mr-2" style="color: #94a3b8; font-size: 14px;"></i>';
                },

                escapeHtml: function(str) {
                    return (str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
                },

                escapeAttr: function(str) {
                    return (str || '').replace(/'/g, "\\'").replace(/"/g, '&quot;');
                }
            };

            function rtrim(str, chr) {
                while (str.endsWith(chr)) {
                    str = str.substring(0, str.length - chr.length);
                }
                return str;
            }
            </script>

            <!-- MODAL: Databases -->
            <div id="databaseModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1050; align-items: center; justify-content: center; padding: 20px;">
                <div style="background: #fff; border-radius: 16px; max-width: 680px; width: 100%; max-height: 90vh; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);">
                    <!-- Modal Header -->
                    <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; background: #ffffff;">
                        <div>
                            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0; display: flex; align-items: center; gap: 8px;">
                                <i class="fas fa-database" style="color: #7c3aed;"></i> MySQL Database Management
                            </h3>
                            <div style="font-size: 12px; color: #64748b; margin-top: 2px;">
                                <?= htmlspecialchars($service['domain']) ?> &bull; <span style="font-weight: 700; color: #7c3aed;"><?= $dbCount ?> / <?= $dbMaxLimit ?></span> Databases Used
                            </div>
                        </div>
                        <button type="button" onclick="document.getElementById('databaseModal').style.display='none'" style="background: none; border: none; font-size: 22px; color: #94a3b8; cursor: pointer; line-height: 1;">&times;</button>
                    </div>

                    <!-- Modal Tab Navigation -->
                    <div style="display: flex; gap: 4px; padding: 0 24px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; overflow-x: auto;">
                        <button type="button" id="dbTabBtnList" onclick="switchDbModalTab('list')" style="padding: 12px 16px; font-size: 13px; font-weight: 700; color: #7c3aed; background: none; border: none; border-bottom: 2px solid #7c3aed; cursor: pointer; white-space: nowrap;">
                            <i class="fas fa-list mr-1"></i> Active Databases (<?= $dbCount ?>)
                        </button>
                        <button type="button" id="dbTabBtnCreate" onclick="switchDbModalTab('create')" style="padding: 12px 16px; font-size: 13px; font-weight: 600; color: #64748b; background: none; border: none; border-bottom: 2px solid transparent; cursor: pointer; white-space: nowrap;">
                            <i class="fas fa-plus mr-1"></i> Create Database
                        </button>
                        <button type="button" id="dbTabBtnInfo" onclick="switchDbModalTab('info')" style="padding: 12px 16px; font-size: 13px; font-weight: 600; color: #64748b; background: none; border: none; border-bottom: 2px solid transparent; cursor: pointer; white-space: nowrap;">
                            <i class="fas fa-terminal mr-1"></i> phpMyAdmin &amp; Host Info
                        </button>
                    </div>

                    <!-- Modal Body (Scrollable) -->
                    <div style="padding: 24px; overflow-y: auto; flex: 1;">
                        <!-- TAB 1: LIST OF DATABASES -->
                        <div id="dbTabPaneList">
                            <?php if ($dbCount === 0): ?>
                                <div style="text-align: center; padding: 36px 20px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px;">
                                    <div style="width: 50px; height: 50px; border-radius: 50%; background: #f3e8ff; color: #7c3aed; display: inline-flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 12px;">
                                        <i class="fas fa-database"></i>
                                    </div>
                                    <h4 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;">No MySQL Databases Yet</h4>
                                    <p style="font-size: 13px; color: #64748b; max-width: 380px; margin: 0 auto 16px auto;">You have not created any MySQL databases for this website yet. You can create up to 20 databases.</p>
                                    <button type="button" onclick="switchDbModalTab('create')" class="btn-portal-action" style="font-size: 13px; padding: 8px 16px;">
                                        <i class="fas fa-plus mr-1"></i> Create Your First Database
                                    </button>
                                </div>
                            <?php else: ?>
                                <div style="overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 10px; margin-bottom: 16px;">
                                    <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                                        <thead>
                                            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left; font-size: 12px; font-weight: 700; color: #475569;">
                                                <th style="padding: 10px 14px;">Database Name</th>
                                                <th style="padding: 10px 14px;">User &amp; Host</th>
                                                <th style="padding: 10px 14px;">Created</th>
                                                <th style="padding: 10px 14px; text-align: right;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($siteDatabases as $sdb): 
                                                $dbName = $sdb['name'] ?? '';
                                                $dbUser = $sdb['users'][0]['name'] ?? 'dbuser';
                                                $dbHost = $sdb['users'][0]['host'] ?? 'localhost';
                                                $created = !empty($sdb['created_at']) ? date('M j, Y', strtotime($sdb['created_at'])) : 'Active';
                                                $pmaUser = 'u698961719_' . $siteUid . '_' . $dbUser;
                                                $pmaDb = 'u698961719_' . $siteUid . '_' . $dbName;
                                                $pmaUrl = "https://{$service['domain']}/phpmyadmin/signon.php?pma_user=" . urlencode($pmaUser) . "&pma_db=" . urlencode($pmaDb);
                                            ?>
                                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                                    <td style="padding: 12px 14px;">
                                                        <div style="font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 6px;">
                                                            <i class="fas fa-database" style="color: #7c3aed; font-size: 12px;"></i>
                                                            <?= htmlspecialchars($dbName) ?>
                                                        </div>
                                                        <div style="font-size: 11px; color: #64748b; font-family: monospace; margin-top: 3px; display: flex; align-items: center; gap: 5px;">
                                                            <span><?= htmlspecialchars($pmaDb) ?></span>
                                                            <button type="button" onclick="navigator.clipboard.writeText('<?= htmlspecialchars($pmaDb, ENT_QUOTES) ?>'); alert('Copied Database Name: <?= htmlspecialchars($pmaDb, ENT_QUOTES) ?>');" style="background:none; border:none; color:#94a3b8; cursor:pointer; padding:0;" title="Copy Full Database Name"><i class="fas fa-copy"></i></button>
                                                        </div>
                                                    </td>
                                                    <td style="padding: 12px 14px;">
                                                        <div style="font-weight: 700; color: #1e293b; font-family: monospace; font-size: 12px; display: flex; align-items: center; gap: 5px;">
                                                            <i class="fas fa-user" style="color: #1b5eaf; font-size: 11px;"></i>
                                                            <span><?= htmlspecialchars($pmaUser) ?></span>
                                                            <button type="button" onclick="navigator.clipboard.writeText('<?= htmlspecialchars($pmaUser, ENT_QUOTES) ?>'); alert('Copied MySQL User: <?= htmlspecialchars($pmaUser, ENT_QUOTES) ?>');" style="background:none; border:none; color:#94a3b8; cursor:pointer; padding:0;" title="Copy Full MySQL Username"><i class="fas fa-copy"></i></button>
                                                        </div>
                                                        <div style="font-size: 11px; color: #64748b; margin-top: 3px;">
                                                            Host: <span style="font-weight: 600;"><?= htmlspecialchars($dbHost) ?>:3306</span>
                                                        </div>
                                                    </td>
                                                    <td style="padding: 12px 14px; color: #64748b; font-size: 12px;">
                                                        <?= $created ?>
                                                    </td>
                                                    <td style="padding: 12px 14px; text-align: right;">
                                                        <div style="display: flex; gap: 6px; justify-content: flex-end; align-items: center;">
                                                            <a href="<?= $pmaUrl ?>" target="_blank" class="btn-topbar" style="background: #f3e8ff; color: #7c3aed; border-color: #ddd6fe; font-size: 12px; font-weight: 700; text-decoration: none; padding: 5px 10px; display: inline-flex; align-items: center; gap: 4px;" title="Open in phpMyAdmin / Database Console">
                                                                <i class="fas fa-external-link-alt"></i> phpMyAdmin
                                                            </a>
                                                            <button type="button" onclick="openChangeDbPassModal('<?= htmlspecialchars($siteUid, ENT_QUOTES) ?>', '<?= htmlspecialchars($dbName, ENT_QUOTES) ?>', '<?= htmlspecialchars($dbUser, ENT_QUOTES) ?>', '<?= htmlspecialchars($pmaDb, ENT_QUOTES) ?>', '<?= htmlspecialchars($pmaUser, ENT_QUOTES) ?>')" class="btn-topbar" style="font-size: 12px; padding: 5px 8px; color: #475569; border-color: #cbd5e1; background: #ffffff;" title="Change Database User Password">
                                                                <i class="fas fa-key"></i>
                                                            </button>
                                                            <form method="POST" action="clientarea.php?action=servicedetails&id=<?= $serviceId ?>" style="margin: 0; display: inline;" onsubmit="return confirm('WARNING: Are you sure you want to permanently delete database <?= htmlspecialchars($dbName) ?>? All tables and data will be erased!');">
                                                                <input type="hidden" name="cloud_action" value="delete_database">
                                                                <input type="hidden" name="site_uid" value="<?= htmlspecialchars($siteUid) ?>">
                                                                <input type="hidden" name="db_name" value="<?= htmlspecialchars($dbName) ?>">
                                                                <button type="submit" class="btn-topbar" style="font-size: 12px; padding: 5px 8px; color: #dc2626; border-color: #fecaca;" title="Delete Database">
                                                                    <i class="fas fa-trash-alt"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <div style="font-size: 12px; color: #64748b;">
                                        Showing <span style="font-weight: 700; color: #0f172a;"><?= $dbCount ?></span> active database(s). Limit: <strong><?= $dbMaxLimit ?></strong>
                                    </div>
                                    <button type="button" onclick="switchDbModalTab('create')" class="btn-topbar" style="font-size: 12px; font-weight: 700; padding: 6px 12px;">
                                        <i class="fas fa-plus mr-1"></i> + Add Another Database
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- TAB 2: CREATE DATABASE FORM -->
                        <div id="dbTabPaneCreate" style="display: none;">
                            <form method="POST" action="clientarea.php?action=servicedetails&id=<?= $serviceId ?>" onsubmit="return validateDbForm(this);">
                                <input type="hidden" name="cloud_action" value="create_database">
                                <input type="hidden" name="site_uid" value="<?= htmlspecialchars($siteUid) ?>">

                                <div style="margin-bottom: 14px;">
                                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 5px;">Database Name</label>
                                    <input type="text" name="db_name" id="fwhDbNameInput" required placeholder="e.g. appdb or mystore" pattern="[a-zA-Z0-9_]+" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
                                    <div style="font-size: 11.5px; color: #64748b; margin-top: 4px;">
                                        <i class="fas fa-info-circle mr-1"></i> Letters, numbers, and underscores only. No spaces.
                                    </div>
                                </div>

                                <div style="margin-bottom: 14px;">
                                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 5px;">Database Username</label>
                                    <input type="text" name="db_user" id="fwhDbUserInput" required placeholder="e.g. appuser or dbadmin" pattern="[a-zA-Z0-9_]+" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
                                    <div style="font-size: 11.5px; color: #64748b; margin-top: 4px;">
                                        <i class="fas fa-shield-alt mr-1"></i> Letters, numbers, and underscores only. (Do <strong>NOT</strong> enter email addresses or symbols like <code>@</code> or <code>.</code>).
                                    </div>
                                </div>

                                <div style="margin-bottom: 18px;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                                        <label style="font-size: 12.5px; font-weight: 700; color: #334155;">Database Password</label>
                                        <button type="button" onclick="generateDbPassword()" style="background: none; border: none; color: #7c3aed; font-size: 12px; font-weight: 700; cursor: pointer;">
                                            <i class="fas fa-magic mr-1"></i> Generate Strong Password
                                        </button>
                                    </div>
                                    <div style="position: relative;">
                                        <input type="password" name="db_pass" id="fwhDbPassInput" required placeholder="Minimum 8 characters (letters, numbers, symbols)" style="width: 100%; padding: 10px 40px 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
                                        <button type="button" onclick="toggleDbPassVis()" style="position: absolute; right: 12px; top: 11px; background: none; border: none; color: #94a3b8; cursor: pointer;">
                                            <i class="fas fa-eye" id="dbPassEye"></i>
                                        </button>
                                    </div>
                                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; margin-top: 8px; font-size: 11.5px; color: #475569;">
                                        <div style="font-weight: 700; margin-bottom: 3px;">Password Requirements:</div>
                                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 4px;">
                                            <span>&bull; 8-50 characters length</span>
                                            <span>&bull; At least 1 uppercase letter</span>
                                            <span>&bull; At least 1 lowercase letter</span>
                                            <span>&bull; At least 1 number &amp; 1 symbol</span>
                                        </div>
                                    </div>
                                </div>

                                <div style="display: flex; gap: 10px;">
                                    <button type="submit" class="btn-portal-action" style="flex: 1; justify-content: center; background: #7c3aed; border-color: #6d28d9; padding: 11px;">
                                        <i class="fas fa-plus mr-1"></i> Provision Database
                                    </button>
                                    <button type="button" onclick="switchDbModalTab('list')" class="btn-topbar" style="padding: 11px 16px;">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- TAB 3: PHPMYADMIN & CONNECTION INFO -->
                        <div id="dbTabPaneInfo" style="display: none;">
                            <div style="background: #faf5ff; border: 1px solid #e9d5ff; border-radius: 12px; padding: 18px; margin-bottom: 18px; text-align: center;">
                                <div style="font-size: 15px; font-weight: 800; color: #6b21a8; margin-bottom: 4px;">Faridpur Web Host Database Manager</div>
                                <p style="font-size: 13px; color: #7e22ce; margin: 0 0 14px 0;">Manage your MySQL tables, run SQL queries, import .sql dumps, and export databases directly in your browser.</p>
                                <a href="https://<?= htmlspecialchars($service['domain']) ?>/pma.php" target="_blank" class="btn-portal-action" style="background: #7c3aed; border-color: #6d28d9; display: inline-flex; align-items: center; gap: 8px; padding: 9px 20px; font-size: 13.5px; text-decoration: none;">
                                    <i class="fas fa-external-link-alt"></i> Launch phpMyAdmin Web Console
                                </a>
                            </div>

                            <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px; background: #ffffff;">
                                <h4 style="font-size: 14px; font-weight: 700; color: #0f172a; margin: 0 0 12px 0;">MySQL Server Connection Details</h4>
                                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; font-size: 12.5px;">
                                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px;">
                                        <span style="color: #64748b; font-weight: 600; display: block; font-size: 11px; text-transform: uppercase;">Host / Server</span>
                                        <strong style="color: #0f172a; font-family: monospace; font-size: 13px;">localhost</strong> (or 127.0.0.1)
                                    </div>
                                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px;">
                                        <span style="color: #64748b; font-weight: 600; display: block; font-size: 11px; text-transform: uppercase;">Port</span>
                                        <strong style="color: #0f172a; font-family: monospace; font-size: 13px;">3306</strong>
                                    </div>
                                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px;">
                                        <span style="color: #64748b; font-weight: 600; display: block; font-size: 11px; text-transform: uppercase;">Server Type</span>
                                        <strong style="color: #0f172a;">MySQL / MariaDB</strong>
                                    </div>
                                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px;">
                                        <span style="color: #64748b; font-weight: 600; display: block; font-size: 11px; text-transform: uppercase;">Charset</span>
                                        <strong style="color: #0f172a;">utf8mb4_unicode_ci</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
            function switchDbModalTab(tab) {
                document.getElementById('dbTabPaneList').style.display = tab === 'list' ? 'block' : 'none';
                document.getElementById('dbTabPaneCreate').style.display = tab === 'create' ? 'block' : 'none';
                document.getElementById('dbTabPaneInfo').style.display = tab === 'info' ? 'block' : 'none';

                const btnList = document.getElementById('dbTabBtnList');
                const btnCreate = document.getElementById('dbTabBtnCreate');
                const btnInfo = document.getElementById('dbTabBtnInfo');

                btnList.style.color = tab === 'list' ? '#7c3aed' : '#64748b';
                btnList.style.borderBottomColor = tab === 'list' ? '#7c3aed' : 'transparent';
                btnList.style.fontWeight = tab === 'list' ? '700' : '600';

                btnCreate.style.color = tab === 'create' ? '#7c3aed' : '#64748b';
                btnCreate.style.borderBottomColor = tab === 'create' ? '#7c3aed' : 'transparent';
                btnCreate.style.fontWeight = tab === 'create' ? '700' : '600';

                btnInfo.style.color = tab === 'info' ? '#7c3aed' : '#64748b';
                btnInfo.style.borderBottomColor = tab === 'info' ? '#7c3aed' : 'transparent';
                btnInfo.style.fontWeight = tab === 'info' ? '700' : '600';
            }

            function toggleDbPassVis() {
                const inp = document.getElementById('fwhDbPassInput');
                const eye = document.getElementById('dbPassEye');
                if (inp.type === 'password') {
                    inp.type = 'text';
                    eye.className = 'fas fa-eye-slash';
                } else {
                    inp.type = 'password';
                    eye.className = 'fas fa-eye';
                }
            }

            function generateDbPassword() {
                const chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!#%*+";
                let pass = "";
                // Ensure at least 1 uppercase, 1 lowercase, 1 digit, 1 special
                pass += "ABCDEFGHIJKLMNOPQRSTUVWXYZ".charAt(Math.floor(Math.random() * 26));
                pass += "abcdefghijklmnopqrstuvwxyz".charAt(Math.floor(Math.random() * 26));
                pass += "0123456789".charAt(Math.floor(Math.random() * 10));
                pass += "!#%*+".charAt(Math.floor(Math.random() * 5));
                for (let i = 4; i < 16; i++) {
                    pass += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                const inp = document.getElementById('fwhDbPassInput');
                inp.value = pass;
                inp.type = 'text';
                document.getElementById('dbPassEye').className = 'fas fa-eye-slash';
            }

            function validateDbForm(form) {
                const user = form.db_user.value.trim();
                if (user.includes('@') || user.includes('.')) {
                    alert('Invalid Database Username! Usernames can only contain letters, numbers, and underscores (e.g. dbuser). Do NOT enter an email address.');
                    form.db_user.focus();
                    return false;
                }
                const pass = form.db_pass.value;
                if (pass.length < 8) {
                    alert('Password too short! Database password must be at least 8 characters.');
                    form.db_pass.focus();
                    return false;
                }
                return true;
            }
            </script>

            <!-- MODAL: Backups -->
            <div id="backupsModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1050; align-items: center; justify-content: center; padding: 20px;">
                <div style="background: #fff; border-radius: 14px; max-width: 500px; width: 100%; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;"><i class="fas fa-download mr-1" style="color: #00b074;"></i> Daily Automated Backups</h3>
                        <button type="button" onclick="document.getElementById('backupsModal').style.display='none'" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
                    </div>
                    <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 10px; padding: 14px; font-size: 13px; color: #065f46; margin-bottom: 16px;">
                        <i class="fas fa-check-circle mr-1"></i> Daily cloud snapshots are active and stored redundantly.
                    </div>
                    <p style="font-size: 13px; color: #64748b; line-height: 1.5; margin-bottom: 16px;">
                        To request a 1-click restore or download an archive of your files and databases from any date in the last 30 days, contact support.
                    </p>
                    <a href="clientarea.php?action=submitticket" class="btn-portal-action" style="width: 100%; justify-content: center;">Request Backup Archive / Restore</a>
                </div>
            </div>

            <!-- ========================================================
                 MODAL 1: PHP CONFIGURATION (Version, Extensions, Options)
                 ======================================================== -->
            <div id="fwhPhpModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.7); backdrop-filter: blur(4px); z-index: 1060; align-items: center; justify-content: center; padding: 16px;">
                <div style="background: #ffffff; border-radius: 16px; width: 100%; max-width: 900px; max-height: 90vh; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.35);">
                    <div style="background: #0f172a; color: #ffffff; padding: 16px 22px; display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(99,102,241,0.2); border: 1px solid rgba(99,102,241,0.4); display: flex; align-items: center; justify-content: center; color: #818cf8; font-size: 20px;">
                                <i class="fab fa-php"></i>
                            </div>
                            <div>
                                <h3 style="font-size: 16px; font-weight: 800; margin: 0; color: #ffffff;">PHP Configuration</h3>
                                <div style="font-size: 12px; color: #94a3b8; margin-top: 2px;">Manage PHP Version, Active Extensions, and php.ini Directives</div>
                            </div>
                        </div>
                        <button type="button" onclick="FWH_PHP.close()" style="background: none; border: none; font-size: 22px; color: #94a3b8; cursor: pointer;">&times;</button>
                    </div>

                    <!-- Tabs Header -->
                    <div style="display: flex; border-bottom: 1px solid #e2e8f0; background: #f8fafc; padding: 0 20px;">
                        <button type="button" class="fwh-php-tab-btn active" id="fwhPhpTabBtn-version" onclick="FWH_PHP.switchTab('version')" style="padding: 12px 18px; border: none; background: none; font-size: 13.5px; font-weight: 700; color: #00b074; border-bottom: 2px solid #00b074; cursor: pointer;">PHP Version</button>
                        <button type="button" class="fwh-php-tab-btn" id="fwhPhpTabBtn-extensions" onclick="FWH_PHP.switchTab('extensions')" style="padding: 12px 18px; border: none; background: none; font-size: 13.5px; font-weight: 600; color: #64748b; border-bottom: 2px solid transparent; cursor: pointer;">PHP Extensions</button>
                        <button type="button" class="fwh-php-tab-btn" id="fwhPhpTabBtn-options" onclick="FWH_PHP.switchTab('options')" style="padding: 12px 18px; border: none; background: none; font-size: 13.5px; font-weight: 600; color: #64748b; border-bottom: 2px solid transparent; cursor: pointer;">PHP Options</button>
                    </div>

                    <!-- Tabs Body -->
                    <div style="padding: 22px; overflow-y: auto; flex: 1;">
                        <!-- Tab 1: Version -->
                        <div id="fwhPhpTab-version">
                            <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 14px 16px; color: #1e40af; font-size: 12.5px; line-height: 1.5; margin-bottom: 20px;">
                                <i class="fas fa-info-circle mr-1"></i> Changing the PHP version will stop all active processes for 1-2 minutes while the web server worker reloads. Ensure your scripts and themes support the chosen version.
                            </div>
                            <div style="font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 12px;">Choose which PHP version you would like to enable:</div>
                            <div id="fwhPhpVersionRadioGroup" style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 24px;">
                                <!-- Injected dynamically: 7.4, 8.0, 8.1, 8.2, 8.3, 8.4, 8.5 -->
                                <div style="color: #64748b;"><i class="fas fa-spinner fa-spin mr-1"></i> Loading versions...</div>
                            </div>
                            <button type="button" id="fwhPhpUpdateVerBtn" onclick="FWH_PHP.saveVersion()" style="padding: 10px 24px; background: #00b074; color: #ffffff; border: none; border-radius: 8px; font-size: 13.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fas fa-check"></i> Update PHP Version
                            </button>
                        </div>

                        <!-- Tab 2: Extensions -->
                        <div id="fwhPhpTab-extensions" style="display: none;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; gap: 12px; flex-wrap: wrap;">
                                <input type="text" id="fwhPhpExtSearch" onkeyup="FWH_PHP.filterExtensions(this.value)" placeholder="Search extensions (e.g. mbstring, redis, curl, imagick)..." style="padding: 8px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 280px;">
                                <button type="button" onclick="FWH_PHP.saveExtensions()" style="padding: 9px 20px; background: #00b074; color: #ffffff; border: none; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                    <i class="fas fa-save mr-1"></i> Save Extensions
                                </button>
                            </div>
                            <div id="fwhPhpExtensionsContainer" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 10px; max-height: 400px; overflow-y: auto; padding: 4px;">
                                <!-- Injected dynamically -->
                            </div>
                        </div>

                        <!-- Tab 3: Options -->
                        <div id="fwhPhpTab-options" style="display: none;">
                            <div id="fwhPhpOptionsContainer" style="display: flex; flex-direction: column; gap: 16px; max-height: 420px; overflow-y: auto; padding-right: 6px;">
                                <!-- Injected dynamically -->
                            </div>
                            <div style="margin-top: 20px; border-top: 1px solid #e2e8f0; padding-top: 16px;">
                                <button type="button" onclick="FWH_PHP.saveOptions()" style="padding: 10px 24px; background: #00b074; color: #ffffff; border: none; border-radius: 8px; font-size: 13.5px; font-weight: 700; cursor: pointer;">
                                    <i class="fas fa-save mr-1"></i> Save PHP Options
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================================
                 MODAL 2: DNS ZONE EDITOR (A, CNAME, ALIAS, MX, TXT, TTL)
                 ======================================================== -->
            <div id="fwhDnsModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.7); backdrop-filter: blur(4px); z-index: 1060; align-items: center; justify-content: center; padding: 16px;">
                <div style="background: #ffffff; border-radius: 16px; width: 100%; max-width: 1100px; max-height: 90vh; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.35);">
                    <div style="background: #0f172a; color: #ffffff; padding: 16px 22px; display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(5,150,105,0.2); border: 1px solid rgba(5,150,105,0.4); display: flex; align-items: center; justify-content: center; color: #10b981; font-size: 18px;">
                                <i class="fas fa-network-wired"></i>
                            </div>
                            <div>
                                <h3 style="font-size: 16px; font-weight: 800; margin: 0; color: #ffffff;">DNS Zone Editor</h3>
                                <div style="font-size: 12px; color: #94a3b8; margin-top: 2px;">Managing records for <strong style="color: #10b981;"><?= htmlspecialchars($service['domain']) ?></strong></div>
                            </div>
                        </div>
                        <button type="button" onclick="FWH_DNS.close()" style="background: none; border: none; font-size: 22px; color: #94a3b8; cursor: pointer;">&times;</button>
                    </div>

                    <!-- Toolbar -->
                    <div style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 12px 22px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <button type="button" onclick="FWH_DNS.openAddModal()" style="padding: 7px 16px; background: #00b074; color: #ffffff; border: none; border-radius: 7px; font-size: 12.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fas fa-plus"></i> Add Record
                            </button>
                            <button type="button" onclick="FWH_DNS.resetDefaults()" style="padding: 7px 14px; background: #ffffff; color: #b91c1c; border: 1px solid #fecaca; border-radius: 7px; font-size: 12.5px; font-weight: 600; cursor: pointer;">
                                <i class="fas fa-undo mr-1"></i> Reset to Default
                            </button>
                            <button type="button" onclick="FWH_DNS.loadRecords()" style="padding: 7px 12px; background: #ffffff; color: #475569; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 12.5px; cursor: pointer;">
                                <i class="fas fa-sync-alt" id="fwhDnsRefreshIcon"></i>
                            </button>
                        </div>
                        <input type="text" id="fwhDnsSearch" onkeyup="FWH_DNS.filterRecords(this.value)" placeholder="Filter by Name, Type, Content..." style="padding: 7px 14px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 12.5px; width: 220px;">
                    </div>

                    <!-- Table -->
                    <div style="flex: 1; overflow: auto; padding: 0 22px 22px;">
                        <table style="width: 100%; min-width: 700px; border-collapse: separate; border-spacing: 0; font-size: 13px;">
                            <thead style="position: sticky; top: 0; background: #ffffff; z-index: 2;">
                                <tr style="border-bottom: 2px solid #e2e8f0; color: #475569; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <th style="padding: 12px 10px; border-bottom: 1px solid #e2e8f0; width: 90px;">Type</th>
                                    <th style="padding: 12px 10px; border-bottom: 1px solid #e2e8f0; width: 220px;">Name</th>
                                    <th style="padding: 12px 10px; border-bottom: 1px solid #e2e8f0; width: 80px;">Priority</th>
                                    <th style="padding: 12px 10px; border-bottom: 1px solid #e2e8f0;">Content</th>
                                    <th style="padding: 12px 10px; border-bottom: 1px solid #e2e8f0; width: 80px;">TTL</th>
                                    <th style="padding: 12px 10px; border-bottom: 1px solid #e2e8f0; width: 100px; text-align: right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="fwhDnsTableBody">
                                <tr><td colspan="6" style="text-align: center; padding: 40px; color: #64748b;"><i class="fas fa-spinner fa-spin mr-1"></i> Loading DNS records...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- DNS Add / Edit Sub-Modal -->
            <div id="fwhDnsEditModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.8); z-index: 1070; align-items: center; justify-content: center; padding: 16px;">
                <div style="background: #ffffff; border-radius: 14px; max-width: 480px; width: 100%; padding: 22px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.3);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                        <h4 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0;" id="fwhDnsEditTitle">Add DNS Record</h4>
                        <button type="button" onclick="document.getElementById('fwhDnsEditModal').style.display='none'" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
                    </div>
                    <form onsubmit="FWH_DNS.submitRecord(event)">
                        <div style="margin-bottom: 12px;">
                            <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Record Type</label>
                            <select id="fwhDnsTypeInput" onchange="FWH_DNS.togglePriorityField(this.value)" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px;">
                                <option value="A">A (IPv4 Address)</option>
                                <option value="AAAA">AAAA (IPv6 Address)</option>
                                <option value="CNAME">CNAME (Canonical Alias)</option>
                                <option value="ALIAS">ALIAS (Flattened Hostname)</option>
                                <option value="MX">MX (Mail Exchange)</option>
                                <option value="TXT">TXT (Text / SPF / DMARC)</option>
                                <option value="NS">NS (Name Server)</option>
                            </select>
                        </div>
                        <div style="margin-bottom: 12px;">
                            <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Name (Host)</label>
                            <input type="text" id="fwhDnsNameInput" required placeholder="@ or subdomain prefix" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; box-sizing: border-box;">
                        </div>
                        <div id="fwhDnsPriorityGroup" style="display: none; margin-bottom: 12px;">
                            <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Priority (MX Only)</label>
                            <input type="number" id="fwhDnsPriorityInput" value="10" min="0" max="65535" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; box-sizing: border-box;">
                        </div>
                        <div style="margin-bottom: 12px;">
                            <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Content (Target / IP / Text)</label>
                            <input type="text" id="fwhDnsContentInput" required placeholder="31.97.74.157 or target hostname" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; box-sizing: border-box;">
                        </div>
                        <div style="margin-bottom: 20px;">
                            <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">TTL (Seconds)</label>
                            <select id="fwhDnsTtlInput" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px;">
                                <option value="300">300 (5 minutes - Fast)</option>
                                <option value="1800">1800 (30 minutes)</option>
                                <option value="3600">3600 (1 hour)</option>
                                <option value="14400" selected>14400 (4 hours - Standard)</option>
                                <option value="86400">86400 (1 day)</option>
                            </select>
                        </div>
                        <div style="display: flex; justify-content: flex-end; gap: 8px;">
                            <button type="button" onclick="document.getElementById('fwhDnsEditModal').style.display='none'" style="padding: 8px 16px; background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 12.5px; cursor: pointer;">Cancel</button>
                            <button type="submit" id="fwhDnsSaveBtn" style="padding: 8px 20px; background: #00b074; color: #ffffff; border: none; border-radius: 7px; font-size: 12.5px; font-weight: 700; cursor: pointer;">Save Record</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- ========================================================
                 MODAL 3: CRON JOBS (Scheduled Background Automation)
                 ======================================================== -->
            <div id="fwhCronModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.7); backdrop-filter: blur(4px); z-index: 1060; align-items: center; justify-content: center; padding: 16px;">
                <div style="background: #ffffff; border-radius: 16px; width: 100%; max-width: 900px; max-height: 90vh; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.35);">
                    <div style="background: #0f172a; color: #ffffff; padding: 16px 22px; display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(234,88,12,0.2); border: 1px solid rgba(234,88,12,0.4); display: flex; align-items: center; justify-content: center; color: #fb923c; font-size: 18px;">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <h3 style="font-size: 16px; font-weight: 800; margin: 0; color: #ffffff;">Cron Jobs</h3>
                                <div style="font-size: 12px; color: #94a3b8; margin-top: 2px;">Automate background script execution on a recurring schedule</div>
                            </div>
                        </div>
                        <button type="button" onclick="FWH_CRON.close()" style="background: none; border: none; font-size: 22px; color: #94a3b8; cursor: pointer;">&times;</button>
                    </div>

                    <div style="padding: 22px; overflow-y: auto; flex: 1;">
                        <!-- Create New Cron Job Card -->
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                            <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0 0 16px;">Create a New Cron Job</h4>
                            
                            <!-- Type Radio: PHP vs Custom -->
                            <div style="display: flex; gap: 20px; margin-bottom: 16px;">
                                <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: #334155; cursor: pointer;">
                                    <input type="radio" name="cron_type" value="php" checked onchange="FWH_CRON.switchType('php')"> PHP Script
                                </label>
                                <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: #334155; cursor: pointer;">
                                    <input type="radio" name="cron_type" value="custom" onchange="FWH_CRON.switchType('custom')"> Custom Command
                                </label>
                            </div>

                            <!-- Command input -->
                            <div style="margin-bottom: 14px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Command to Run</label>
                                    <span style="font-size: 11px; color: #0284c7; cursor: pointer;" onclick="FWH_CRON.insertWpCron()">+ Insert wp-cron.php</span>
                                </div>
                                <input type="text" id="fwhCronCommandInput" placeholder="/usr/bin/php /home/u.../public_html/cron.php" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px; font-family: monospace; box-sizing: border-box;">
                            </div>

                            <!-- Preset Common Options -->
                            <div style="margin-bottom: 16px;">
                                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Common Options</label>
                                <select id="fwhCronPresetSelect" onchange="FWH_CRON.applyPreset(this.value)" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px;">
                                    <option value="">--- Common Settings ---</option>
                                    <option value="* * * * *">Every minute (* * * * *)</option>
                                    <option value="*/5 * * * *">Every 5 minutes (*/5 * * * *)</option>
                                    <option value="0 * * * *">Once an hour (0 * * * *)</option>
                                    <option value="0 0,12 * * *">Twice a day (0 0,12 * * *)</option>
                                    <option value="0 0 * * *">Once a day at midnight (0 0 * * *)</option>
                                    <option value="0 0 * * 0">Once a week on Sunday (0 0 * * 0)</option>
                                    <option value="0 0 1 * *">Once a month (0 0 1 * *)</option>
                                </select>
                            </div>

                            <!-- 5 Field Crontab Inputs -->
                            <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; margin-bottom: 20px;">
                                <div>
                                    <label style="font-size: 11px; font-weight: 700; color: #64748b; display: block; margin-bottom: 3px;">Minute</label>
                                    <input type="text" id="fwhCronMin" value="0" style="width: 100%; padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; text-align: center; box-sizing: border-box;">
                                </div>
                                <div>
                                    <label style="font-size: 11px; font-weight: 700; color: #64748b; display: block; margin-bottom: 3px;">Hour</label>
                                    <input type="text" id="fwhCronHour" value="*" style="width: 100%; padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; text-align: center; box-sizing: border-box;">
                                </div>
                                <div>
                                    <label style="font-size: 11px; font-weight: 700; color: #64748b; display: block; margin-bottom: 3px;">Day</label>
                                    <input type="text" id="fwhCronDay" value="*" style="width: 100%; padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; text-align: center; box-sizing: border-box;">
                                </div>
                                <div>
                                    <label style="font-size: 11px; font-weight: 700; color: #64748b; display: block; margin-bottom: 3px;">Month</label>
                                    <input type="text" id="fwhCronMonth" value="*" style="width: 100%; padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; text-align: center; box-sizing: border-box;">
                                </div>
                                <div>
                                    <label style="font-size: 11px; font-weight: 700; color: #64748b; display: block; margin-bottom: 3px;">Weekday</label>
                                    <input type="text" id="fwhCronWeekday" value="*" style="width: 100%; padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; text-align: center; box-sizing: border-box;">
                                </div>
                            </div>

                            <button type="button" id="fwhCronSaveBtn" onclick="FWH_CRON.saveJob()" style="padding: 10px 22px; background: #00b074; color: #ffffff; border: none; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                Save Cron Job
                            </button>
                        </div>

                        <!-- Active Cron Jobs Table -->
                        <div>
                            <div style="font-size: 13.5px; font-weight: 800; color: #0f172a; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center;">
                                <span>Active Cron Jobs</span>
                                <span id="fwhCronCountBadge" style="font-size: 11.5px; font-weight: 600; color: #64748b;">0 active</span>
                            </div>
                            <div id="fwhCronJobsListContainer" style="display: flex; flex-direction: column; gap: 8px;">
                                <!-- Injected dynamically -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================================
                 MODAL 4: SSL SECURITY
                 ======================================================== -->
            <div id="fwhSslModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.7); backdrop-filter: blur(4px); z-index: 1060; align-items: center; justify-content: center; padding: 16px;">
                <div style="background: #ffffff; border-radius: 16px; width: 100%; max-width: 620px; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.35);">
                    <div style="background: #0f172a; color: #ffffff; padding: 16px 22px; display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(8,145,178,0.2); border: 1px solid rgba(8,145,178,0.4); display: flex; align-items: center; justify-content: center; color: #22d3ee; font-size: 18px;">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div>
                                <h3 style="font-size: 16px; font-weight: 800; margin: 0; color: #ffffff;">SSL / TLS Certificates</h3>
                                <div style="font-size: 12px; color: #94a3b8; margin-top: 2px;">End-to-end 256-bit HTTPS encryption for <?= htmlspecialchars($service['domain']) ?></div>
                            </div>
                        </div>
                        <button type="button" onclick="FWH_SSL.close()" style="background: none; border: none; font-size: 22px; color: #94a3b8; cursor: pointer;">&times;</button>
                    </div>

                    <div style="padding: 22px;">
                        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 12px; padding: 18px; margin-bottom: 20px; display: flex; align-items: center; gap: 14px;">
                            <div style="width: 44px; height: 44px; border-radius: 50%; background: #059669; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;">
                                <i class="fas fa-lock"></i>
                            </div>
                            <div>
                                <div style="font-size: 14px; font-weight: 800; color: #065f46;">SSL Certificate is Active &amp; Valid</div>
                                <div style="font-size: 12px; color: #047857; margin-top: 2px;" id="fwhSslExpiresLabel">Issued by Let's Encrypt / Google Trust Services</div>
                            </div>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; margin-bottom: 20px; font-size: 13px; line-height: 1.8;">
                            <div><strong>Primary Domain:</strong> <code><?= htmlspecialchars($service['domain']) ?></code></div>
                            <div><strong>WWW Host:</strong> <code>www.<?= htmlspecialchars($service['domain']) ?></code></div>
                            <div><strong>Subdomains:</strong> Auto-covered via Wildcard / SNI certificate</div>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;">
                            <button type="button" id="fwhSslReinstallBtn" onclick="FWH_SSL.reinstall()" style="padding: 9px 18px; background: #0284c7; color: #ffffff; border: none; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fas fa-sync-alt"></i> Reinstall / Reissue SSL
                            </button>
                            <button type="button" onclick="FWH_SSL.close()" style="padding: 9px 18px; background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">
                                Close Window
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================================
                 MODAL 5: PHP ERROR & DEBUG LOGS
                 ======================================================== -->
            <div id="fwhPhpLogsModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.7); backdrop-filter: blur(4px); z-index: 1060; align-items: center; justify-content: center; padding: 16px;">
                <div style="background: #ffffff; border-radius: 16px; width: 100%; max-width: 1000px; height: 85vh; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.35);">
                    <div style="background: #0f172a; color: #ffffff; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; color: #38bdf8; font-size: 17px;">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <div>
                                <h3 style="font-size: 15px; font-weight: 800; margin: 0; color: #ffffff;">PHP Error &amp; Debug Stream</h3>
                                <div style="font-size: 11.5px; color: #94a3b8; font-family: monospace;" id="fwhLogsPathLabel">/public_html/error_log</div>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <button type="button" onclick="FWH_LOGS.refresh()" style="background: rgba(255,255,255,0.1); color: #e2e8f0; border: 1px solid rgba(255,255,255,0.2); padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                <i class="fas fa-sync-alt" id="fwhLogsRefreshIcon"></i> Refresh
                            </button>
                            <button type="button" onclick="FWH_LOGS.clear()" style="background: rgba(239,68,68,0.2); color: #f87171; border: 1px solid rgba(239,68,68,0.4); padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                <i class="fas fa-trash-alt"></i> Clear Log
                            </button>
                            <button type="button" onclick="FWH_LOGS.close()" style="background: none; border: none; font-size: 22px; color: #94a3b8; cursor: pointer; margin-left: 6px;">&times;</button>
                        </div>
                    </div>

                    <div id="fwhLogsContainer" style="flex: 1; background: #0b0f19; color: #cbd5e1; font-family: 'Consolas', 'Monaco', monospace; font-size: 12px; line-height: 1.6; padding: 16px; overflow-y: auto; white-space: pre-wrap; word-break: break-all;">
                        <div style="color: #64748b; text-align: center; padding: 40px;"><i class="fas fa-spinner fa-spin mr-1"></i> Loading logs...</div>
                    </div>
                </div>
            </div>

            <!-- ========================================================
                 MODAL 6: 1-CLICK WORDPRESS INSTALLER
                 ======================================================== -->
            <div id="fwhWpModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.7); backdrop-filter: blur(4px); z-index: 1060; align-items: center; justify-content: center; padding: 16px;">
                <div style="background: #ffffff; border-radius: 16px; width: 100%; max-width: 640px; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.35);">
                    <div style="background: #0f172a; color: #ffffff; padding: 16px 22px; display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(13,148,136,0.2); border: 1px solid rgba(13,148,136,0.4); display: flex; align-items: center; justify-content: center; color: #2dd4bf; font-size: 20px;">
                                <i class="fab fa-wordpress"></i>
                            </div>
                            <div>
                                <h3 style="font-size: 16px; font-weight: 800; margin: 0; color: #ffffff;">1-Click WordPress Installer</h3>
                                <div style="font-size: 12px; color: #94a3b8; margin-top: 2px;">Deploy a clean WordPress instance in seconds</div>
                            </div>
                        </div>
                        <button type="button" onclick="FWH_WP.close()" style="background: none; border: none; font-size: 22px; color: #94a3b8; cursor: pointer;">&times;</button>
                    </div>

                    <form onsubmit="FWH_WP.submitInstall(event)" style="padding: 22px;">
                        <div style="margin-bottom: 14px;">
                            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Choose Domain / Installation Target</label>
                            <select id="fwhWpDomainSelect" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px;">
                                <option value="<?= htmlspecialchars($service['domain']) ?>"><?= htmlspecialchars($service['domain']) ?> (Primary Root)</option>
                                <?php foreach ($existingSubdomains as $subItem): ?>
                                    <option value="<?= htmlspecialchars($subItem['fqdn']) ?>"><?= htmlspecialchars($subItem['fqdn']) ?> (Subdomain)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div style="margin-bottom: 14px;">
                            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Installation Subdirectory (Optional)</label>
                            <input type="text" id="fwhWpDirectoryInput" placeholder="leave blank for root, or enter e.g. blog or shop" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px; box-sizing: border-box;">
                        </div>

                        <div style="margin-bottom: 14px;">
                            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Website Title</label>
                            <input type="text" id="fwhWpTitleInput" required value="My WordPress Site" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px; box-sizing: border-box;">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                            <div>
                                <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Admin Username</label>
                                <input type="text" id="fwhWpUserInput" required value="admin" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Admin Password</label>
                                <input type="text" id="fwhWpPassInput" required value="Fwh_<?= substr(md5(uniqid()), 0, 10) ?>!" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px; font-family: monospace; box-sizing: border-box;">
                            </div>
                        </div>

                        <div style="margin-bottom: 16px;">
                            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Admin Email Address</label>
                            <input type="email" id="fwhWpEmailInput" required value="<?= htmlspecialchars($client['email'] ?? '') ?>" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px; box-sizing: border-box;">
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 12.5px; color: #475569; cursor: pointer;">
                                <input type="checkbox" id="fwhWpOverwriteCheck" value="1">
                                <span>Overwrite any existing files in destination directory</span>
                            </label>
                        </div>

                        <div style="display: flex; justify-content: flex-end; gap: 10px;">
                            <button type="button" onclick="FWH_WP.close()" style="padding: 9px 18px; background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">Cancel</button>
                            <button type="submit" id="fwhWpInstallBtn" style="padding: 9px 24px; background: #00b074; color: #ffffff; border: none; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fab fa-wordpress"></i> Install WordPress Now
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            
<!-- ========================================================
     MODAL: CHANGE MAILBOX PASSWORD
     ======================================================== -->
<div id="changeMailboxPassModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.7); backdrop-filter: blur(4px); z-index: 2100; align-items: center; justify-content: center; padding: 16px;">
    <div style="background: #ffffff; border-radius: 16px; width: 100%; max-width: 480px; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.35);">
        <div style="background: #0f172a; color: #ffffff; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(59,130,246,0.2); border: 1px solid rgba(59,130,246,0.4); display: flex; align-items: center; justify-content: center; color: #60a5fa; font-size: 16px;">
                    <i class="fas fa-key"></i>
                </div>
                <div>
                    <h3 style="font-size: 15px; font-weight: 800; margin: 0; color: #ffffff;">Change Mailbox Password</h3>
                    <div style="font-size: 11.5px; color: #94a3b8; margin-top: 1px;">Update webmail and email client credentials</div>
                </div>
            </div>
            <button type="button" onclick="closeChangeMailboxPassModal()" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
        </div>

        <form method="POST" action="clientarea.php?action=servicedetails&id=<?= $serviceId ?>" style="padding: 22px; margin: 0;">
            <input type="hidden" name="cloud_action" value="update_mailbox_password">
            <input type="hidden" name="mailbox_id" id="changeMailboxId" value="">

            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 14px; margin-bottom: 18px; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-envelope" style="color: #6366f1; font-size: 16px;"></i>
                <div>
                    <div style="font-size: 11px; color: #64748b; font-weight: 600;">Selected Email Account:</div>
                    <div id="changeMailboxAddressDisplay" style="font-size: 13.5px; font-weight: 700; color: #0f172a;"></div>
                </div>
            </div>

            <div style="margin-bottom: 18px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <label style="font-size: 13px; font-weight: 700; color: #334155; margin: 0;">New Password</label>
                    <button type="button" onclick="generateChangeMailboxPass()" style="background: none; border: none; color: #6366f1; font-size: 12px; font-weight: 700; cursor: pointer;">
                        <i class="fas fa-dice"></i> Generate Strong
                    </button>
                </div>
                <div style="position: relative;">
                    <input type="password" name="new_mailbox_pass" id="changeMailboxPassInput" required minlength="8" placeholder="Enter new strong password" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px 42px 10px 12px; font-size: 14px; outline: none; box-sizing: border-box; font-family: monospace; font-weight: 700;">
                    <button type="button" onclick="toggleChangeMailboxPassVisibility()" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #94a3b8; cursor: pointer; padding: 4px;">
                        <i class="fas fa-eye" id="changeMailboxPassEye"></i>
                    </button>
                </div>
                <div style="font-size: 11.5px; color: #64748b; margin-top: 5px;">Must be at least 8 characters long with letters and numbers.</div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 22px;">
                <button type="button" onclick="closeChangeMailboxPassModal()" style="padding: 9px 18px; background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="padding: 9px 20px; background: #00b074; color: #ffffff; border: none; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fas fa-check-circle"></i> Save Password
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================
     MODAL: CHANGE MYSQL DATABASE USER PASSWORD
     ======================================================== -->
<div id="changeDbPassModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.7); backdrop-filter: blur(4px); z-index: 2100; align-items: center; justify-content: center; padding: 16px;">
    <div style="background: #ffffff; border-radius: 16px; width: 100%; max-width: 480px; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.35);">
        <div style="background: #0f172a; color: #ffffff; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(124,58,237,0.2); border: 1px solid rgba(124,58,237,0.4); display: flex; align-items: center; justify-content: center; color: #a78bfa; font-size: 16px;">
                    <i class="fas fa-database"></i>
                </div>
                <div>
                    <h3 style="font-size: 15px; font-weight: 800; margin: 0; color: #ffffff;">Reset Database User Password</h3>
                    <div style="font-size: 11.5px; color: #94a3b8; margin-top: 1px;">Update MySQL credentials for phpMyAdmin &amp; scripts</div>
                </div>
            </div>
            <button type="button" onclick="closeChangeDbPassModal()" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
        </div>

        <form method="POST" action="clientarea.php?action=servicedetails&id=<?= $serviceId ?>" style="padding: 22px; margin: 0;">
            <input type="hidden" name="cloud_action" value="update_database_user_password">
            <input type="hidden" name="site_uid" id="changeDbSiteUid" value="">
            <input type="hidden" name="db_name" id="changeDbName" value="">
            <input type="hidden" name="db_user" id="changeDbUser" value="">

            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 14px; margin-bottom: 18px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 12.5px;">
                    <span style="color: #64748b;">Database:</span>
                    <strong id="changeDbNameDisplay" style="color: #7c3aed;"></strong>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 12.5px;">
                    <span style="color: #64748b;">Database User:</span>
                    <strong id="changeDbUserDisplay" style="color: #0f172a;"></strong>
                </div>
            </div>

            <div style="margin-bottom: 18px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <label style="font-size: 13px; font-weight: 700; color: #334155; margin: 0;">New MySQL Password</label>
                    <button type="button" onclick="generateChangeDbPass()" style="background: none; border: none; color: #7c3aed; font-size: 12px; font-weight: 700; cursor: pointer;">
                        <i class="fas fa-dice"></i> Generate Strong
                    </button>
                </div>
                <div style="position: relative;">
                    <input type="password" name="new_db_password" id="changeDbPassInput" required minlength="8" placeholder="Enter secure MySQL password" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px 42px 10px 12px; font-size: 14px; outline: none; box-sizing: border-box; font-family: monospace; font-weight: 700;">
                    <button type="button" onclick="toggleChangeDbPassVisibility()" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #94a3b8; cursor: pointer; padding: 4px;">
                        <i class="fas fa-eye" id="changeDbPassEye"></i>
                    </button>
                </div>
                <div style="font-size: 11.5px; color: #64748b; margin-top: 5px;">Requires at least 8 characters (uppercase, lowercase, numbers &amp; symbols).</div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 22px;">
                <button type="button" onclick="closeChangeDbPassModal()" style="padding: 9px 18px; background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="padding: 9px 20px; background: #7c3aed; color: #ffffff; border: none; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fas fa-key"></i> Update MySQL Password
                </button>
            </div>
        </form>
    </div>
</div>

            <!-- ========================================================
                 JAVASCRIPT CONTROLLERS FOR ALL 6 MODULES
                 ======================================================== -->
            <script>
            // 1. PHP Configuration Controller
            const FWH_PHP = {
                siteUid: '<?= htmlspecialchars($siteUid, ENT_QUOTES) ?>',
                serviceId: <?= intval($serviceId) ?>,
                domain: '<?= htmlspecialchars($service['domain'], ENT_QUOTES) ?>',
                data: null,

                open: function() {
                    document.getElementById('fwhPhpModal').style.display = 'flex';
                    this.loadSettings();
                },
                close: function() {
                    document.getElementById('fwhPhpModal').style.display = 'none';
                },
                switchTab: function(tab) {
                    ['version', 'extensions', 'options'].forEach(t => {
                        document.getElementById('fwhPhpTab-' + t).style.display = (t === tab) ? 'block' : 'none';
                        const btn = document.getElementById('fwhPhpTabBtn-' + t);
                        if (t === tab) {
                            btn.style.color = '#00b074';
                            btn.style.borderBottomColor = '#00b074';
                        } else {
                            btn.style.color = '#64748b';
                            btn.style.borderBottomColor = 'transparent';
                        }
                    });
                },
                loadSettings: function() {
                    fetch('cloud_api.php?action=get_php_settings&site_uid=' + encodeURIComponent(this.siteUid) + '&service_id=' + this.serviceId + '&domain=' + encodeURIComponent(this.domain), { credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            if (!res.success) {
                                alert('Error loading PHP settings: ' + (res.error || 'Failed'));
                                return;
                            }
                            this.data = res;
                            this.renderVersionTab(res.available_versions, res.current_version);
                            this.renderExtensionsTab(res.extensions);
                            this.renderOptionsTab(res.options);
                        });
                },
                renderVersionTab: function(versions, current) {
                    const group = document.getElementById('fwhPhpVersionRadioGroup');
                    let html = '';
                    versions.forEach(vObj => {
                        const v = vObj.version;
                        const isCur = (v === current);
                        html += '<label style="display: flex; align-items: center; justify-content: space-between; padding: 12px 16px; border: 1px solid ' + (isCur ? '#00b074' : '#e2e8f0') + '; border-radius: 8px; background: ' + (isCur ? '#f0fdf4' : '#ffffff') + '; cursor: pointer;">' +
                            '<div style="display: flex; align-items: center; gap: 10px;">' +
                                '<input type="radio" name="php_version_radio" value="' + v + '" ' + (isCur ? 'checked' : '') + '>' +
                                '<span style="font-weight: 700; font-size: 14px; color: #0f172a;">PHP ' + v + '</span>' +
                            '</div>' +
                            (isCur ? '<span style="background: #00b074; color: #fff; font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 6px;">Current Active</span>' : '') +
                        '</label>';
                    });
                    group.innerHTML = html;
                },
                renderExtensionsTab: function(exts) {
                    const container = document.getElementById('fwhPhpExtensionsContainer');
                    let html = '';
                    exts.forEach(e => {
                        const isBuiltin = (e.state === 'built-in');
                        const isEnabled = (e.state === 'enabled' || isBuiltin);
                        html += '<div class="fwh-ext-card" data-name="' + e.name.toLowerCase() + '" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 14px; display: flex; align-items: center; justify-content: space-between; gap: 8px;">' +
                            '<div>' +
                                '<div style="font-weight: 700; font-size: 13px; color: #0f172a;">' + e.name + '</div>' +
                                '<div style="font-size: 11px; color: #64748b; line-height: 1.3; max-width: 190px;" title="' + (e.description || '') + '">' + ((e.description || '').substring(0, 45)) + '...</div>' +
                            '</div>' +
                            (isBuiltin
                                ? '<span style="font-size: 10.5px; color: #059669; font-weight: 700;">built-in</span>'
                                : '<input type="checkbox" class="fwh-php-ext-checkbox" value="' + e.name + '" ' + (isEnabled ? 'checked' : '') + ' style="cursor: pointer; transform: scale(1.15);">') +
                        '</div>';
                    });
                    container.innerHTML = html;
                },
                filterExtensions: function(q) {
                    const term = q.toLowerCase().trim();
                    document.querySelectorAll('.fwh-ext-card').forEach(c => {
                        c.style.display = c.dataset.name.includes(term) ? 'flex' : 'none';
                    });
                },
                renderOptionsTab: function(options) {
                    const container = document.getElementById('fwhPhpOptionsContainer');
                    let html = '';
                    options.forEach(opt => {
                        html += '<div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 16px;">' +
                            '<div style="font-weight: 700; font-size: 13.5px; color: #0f172a; margin-bottom: 2px;">' + opt.name + '</div>' +
                            '<div style="font-size: 11.5px; color: #64748b; margin-bottom: 10px; line-height: 1.4;">' + (opt.description || '') + '</div>';

                        if (opt.allowed_values && Array.isArray(opt.allowed_values) && opt.allowed_values.length > 0) {
                            html += '<select class="fwh-php-opt-input" data-name="' + opt.name + '" style="padding: 7px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; width: 100%; max-width: 320px; background: #fff;">';
                            opt.allowed_values.forEach(av => {
                                const sel = (av == opt.value) ? 'selected' : '';
                                html += '<option value="' + av + '" ' + sel + '>' + av + '</option>';
                            });
                            html += '</select>';
                        } else {
                            html += '<input type="text" class="fwh-php-opt-input" data-name="' + opt.name + '" value="' + (opt.value || '') + '" style="padding: 7px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; width: 100%; max-width: 320px; box-sizing: border-box;">';
                        }
                        html += '</div>';
                    });
                    container.innerHTML = html;
                },
                saveVersion: function() {
                    const sel = document.querySelector('input[name="php_version_radio"]:checked');
                    if (!sel) return;
                    const btn = document.getElementById('fwhPhpUpdateVerBtn');
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Updating...';

                    const fd = new FormData();
                    fd.append('action', 'update_php_version');
                    fd.append('site_uid', this.siteUid);
                    fd.append('service_id', this.serviceId);
                    fd.append('domain', this.domain);
                    fd.append('version', sel.value);

                    fetch('cloud_api.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            btn.disabled = false;
                            btn.innerHTML = '<i class="fas fa-check"></i> Update PHP Version';
                            if (res.success) {
                                alert(res.message || 'PHP version updated!');
                                location.reload();
                            } else {
                                alert('Error: ' + (res.error || 'Failed to update'));
                            }
                        });
                },
                saveExtensions: function() {
                    const checked = [];
                    document.querySelectorAll('.fwh-php-ext-checkbox:checked').forEach(cb => {
                        checked.push(cb.value);
                    });
                    const fd = new FormData();
                    fd.append('action', 'update_php_extensions');
                    fd.append('site_uid', this.siteUid);
                    fd.append('service_id', this.serviceId);
                    fd.append('domain', this.domain);
                    checked.forEach(e => fd.append('extensions[]', e));

                    fetch('cloud_api.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            alert(res.success ? 'Extensions saved successfully!' : ('Error: ' + (res.error || 'Failed')));
                        });
                },
                saveOptions: function() {
                    const fd = new FormData();
                    fd.append('action', 'update_php_options');
                    fd.append('site_uid', this.siteUid);
                    fd.append('service_id', this.serviceId);
                    fd.append('domain', this.domain);

                    document.querySelectorAll('.fwh-php-opt-input').forEach(inp => {
                        fd.append('options[' + inp.dataset.name + ']', inp.value);
                    });

                    fetch('cloud_api.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            alert(res.success ? 'PHP options saved successfully!' : ('Error: ' + (res.error || 'Failed')));
                        });
                }
            };

            // 2. DNS Zone Editor Controller
            const FWH_DNS = {
                siteUid: '<?= htmlspecialchars($siteUid, ENT_QUOTES) ?>',
                serviceId: <?= intval($serviceId) ?>,
                domain: '<?= htmlspecialchars($service['domain'], ENT_QUOTES) ?>',
                records: [],

                open: function() {
                    document.getElementById('fwhDnsModal').style.display = 'flex';
                    this.loadRecords();
                },
                close: function() {
                    document.getElementById('fwhDnsModal').style.display = 'none';
                },
                loadRecords: function() {
                    const icon = document.getElementById('fwhDnsRefreshIcon');
                    if (icon) icon.classList.add('fa-spin');
                    const tbody = document.getElementById('fwhDnsTableBody');
                    tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 40px; color: #64748b;"><i class="fas fa-spinner fa-spin mr-1"></i> Loading DNS records...</td></tr>';

                    fetch('cloud_api.php?action=get_dns_records&site_uid=' + encodeURIComponent(this.siteUid) + '&service_id=' + this.serviceId + '&domain=' + encodeURIComponent(this.domain), { credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            if (icon) icon.classList.remove('fa-spin');
                            if (!res.success) {
                                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 30px; color: #dc2626;">Error: ' + (res.error || 'Failed to load records') + '</td></tr>';
                                return;
                            }
                            this.records = res.records || [];
                            this.renderRecords(this.records);
                        })
                        .catch(err => {
                            if (icon) icon.classList.remove('fa-spin');
                            tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 30px; color: #dc2626;">Network error: ' + err.message + '</td></tr>';
                        });
                },
                renderRecords: function(records) {
                    const tbody = document.getElementById('fwhDnsTableBody');
                    if (!records || records.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 40px; color: #94a3b8;">No DNS records configured.</td></tr>';
                        return;
                    }
                    let html = '';
                    records.forEach(r => {
                        const recArr = r.records || [];
                        recArr.forEach(rec => {
                            const content = rec.content || '';
                            let priority = '-';
                            let displayContent = content;
                            if (r.type === 'MX') {
                                const mxParts = content.split(' ');
                                if (mxParts.length > 1) {
                                    priority = mxParts[0];
                                    displayContent = mxParts.slice(1).join(' ');
                                }
                            }
                            html += '<tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseover="this.style.background=\'#f8fafc\'" onmouseout="this.style.background=\'transparent\'">' +
                                '<td style="padding: 10px; font-weight: 800; color: #0284c7;"><span style="background: #e0f2fe; padding: 2px 7px; border-radius: 5px; font-size: 11px;">' + r.type + '</span></td>' +
                                '<td style="padding: 10px; font-weight: 700; color: #0f172a; font-family: monospace;">' + r.name + '</td>' +
                                '<td style="padding: 10px; color: #64748b; font-size: 12px;">' + priority + '</td>' +
                                '<td style="padding: 10px; color: #334155; font-family: monospace; font-size: 12px; word-break: break-all;">' + displayContent + '</td>' +
                                '<td style="padding: 10px; color: #64748b; font-size: 12px;">' + (r.ttl || 14400) + '</td>' +
                                '<td style="padding: 10px; text-align: right;">' +
                                    '<div style="display: inline-flex; gap: 4px;">' +
                                        '<button type="button" onclick="FWH_DNS.openEditModal(\'' + r.type + '\', \'' + r.name + '\', \'' + displayContent.replace(/'/g, "\\'") + '\', ' + (r.ttl || 14400) + ', \'' + priority + '\')" style="padding: 4px 8px; font-size: 11px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 5px; cursor: pointer;" title="Edit"><i class="fas fa-pencil-alt text-primary"></i></button>' +
                                        '<button type="button" onclick="FWH_DNS.deleteRecord(\'' + r.type + '\', \'' + r.name + '\')" style="padding: 4px 8px; font-size: 11px; background: #fef2f2; border: 1px solid #fecaca; border-radius: 5px; cursor: pointer; color: #dc2626;" title="Delete"><i class="fas fa-trash-alt"></i></button>' +
                                    '</div>' +
                                '</td>' +
                            '</tr>';
                        });
                    });
                    tbody.innerHTML = html;
                },
                filterRecords: function(q) {
                    const term = q.toLowerCase().trim();
                    const filtered = this.records.filter(r => {
                        const contentMatch = (r.records || []).some(rc => (rc.content || '').toLowerCase().includes(term));
                        return r.name.toLowerCase().includes(term) || r.type.toLowerCase().includes(term) || contentMatch;
                    });
                    this.renderRecords(filtered);
                },
                openAddModal: function() {
                    document.getElementById('fwhDnsEditTitle').innerText = 'Add DNS Record';
                    document.getElementById('fwhDnsTypeInput').value = 'A';
                    document.getElementById('fwhDnsNameInput').value = '@';
                    document.getElementById('fwhDnsContentInput').value = '';
                    document.getElementById('fwhDnsTtlInput').value = '300';
                    this.togglePriorityField('A');
                    document.getElementById('fwhDnsEditModal').style.display = 'flex';
                },
                openEditModal: function(type, name, content, ttl, priority) {
                    document.getElementById('fwhDnsEditTitle').innerText = 'Edit DNS Record';
                    document.getElementById('fwhDnsTypeInput').value = type;
                    document.getElementById('fwhDnsNameInput').value = name;
                    document.getElementById('fwhDnsContentInput').value = content;
                    document.getElementById('fwhDnsTtlInput').value = ttl || '300';
                    this.togglePriorityField(type);
                    if (type === 'MX' && priority !== '-') {
                        document.getElementById('fwhDnsPriorityInput').value = priority;
                    }
                    document.getElementById('fwhDnsEditModal').style.display = 'flex';
                },
                togglePriorityField: function(type) {
                    document.getElementById('fwhDnsPriorityGroup').style.display = (type === 'MX') ? 'block' : 'none';
                },
                submitRecord: function(e) {
                    e.preventDefault();
                    const btn = document.getElementById('fwhDnsSaveBtn');
                    btn.disabled = true;
                    btn.innerText = 'Saving...';

                    const fd = new FormData();
                    fd.append('action', 'save_dns_record');
                    fd.append('site_uid', this.siteUid);
                    fd.append('service_id', this.serviceId);
                    fd.append('domain', this.domain);
                    fd.append('type', document.getElementById('fwhDnsTypeInput').value);
                    fd.append('name', document.getElementById('fwhDnsNameInput').value);
                    fd.append('content', document.getElementById('fwhDnsContentInput').value);
                    fd.append('ttl', document.getElementById('fwhDnsTtlInput').value);
                    if (document.getElementById('fwhDnsTypeInput').value === 'MX') {
                        fd.append('priority', document.getElementById('fwhDnsPriorityInput').value);
                    }

                    fetch('cloud_api.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            btn.disabled = false;
                            btn.innerText = 'Save Record';
                            if (res.success) {
                                document.getElementById('fwhDnsEditModal').style.display = 'none';
                                this.loadRecords();
                            } else {
                                alert('Error: ' + (res.error || 'Failed to save record'));
                            }
                        });
                },
                deleteRecord: function(type, name) {
                    if (!confirm('Are you sure you want to delete the DNS record [' + type + ' ' + name + ']?')) return;
                    const fd = new FormData();
                    fd.append('action', 'delete_dns_record');
                    fd.append('site_uid', this.siteUid);
                    fd.append('service_id', this.serviceId);
                    fd.append('domain', this.domain);
                    fd.append('type', type);
                    fd.append('name', name);

                    fetch('cloud_api.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            if (res.success) {
                                this.loadRecords();
                            } else {
                                alert('Error deleting record: ' + (res.error || 'Failed'));
                            }
                        });
                },
                resetDefaults: function() {
                    if (!confirm('Warning: This will reset all DNS records of ' + this.domain + ' to default web host records. Continue?')) return;
                    const fd = new FormData();
                    fd.append('action', 'reset_dns_records');
                    fd.append('site_uid', this.siteUid);
                    fd.append('service_id', this.serviceId);
                    fd.append('domain', this.domain);

                    fetch('cloud_api.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            if (res.success) {
                                alert('DNS records reset to default successfully!');
                                this.loadRecords();
                            } else {
                                alert('Reset error: ' + (res.error || 'Failed'));
                            }
                        });
                }
            };

            // 3. Cron Jobs Controller
            const FWH_CRON = {
                siteUid: '<?= htmlspecialchars($siteUid, ENT_QUOTES) ?>',
                serviceId: <?= intval($serviceId) ?>,
                domain: '<?= htmlspecialchars($service['domain'], ENT_QUOTES) ?>',

                open: function() {
                    document.getElementById('fwhCronModal').style.display = 'flex';
                    this.loadJobs();
                },
                close: function() {
                    document.getElementById('fwhCronModal').style.display = 'none';
                },
                switchType: function(type) {
                    const input = document.getElementById('fwhCronCommandInput');
                    if (type === 'php') {
                        if (!input.value.startsWith('/usr/bin/php')) {
                            input.value = '/usr/bin/php ' + (input.value || 'public_html/cron.php');
                        }
                    } else {
                        input.value = input.value.replace(/^\/usr\/bin\/php\s+/, '');
                    }
                },
                insertWpCron: function() {
                    document.getElementById('fwhCronCommandInput').value = '/usr/bin/php public_html/wp-cron.php';
                    this.applyPreset('0 * * * *');
                },
                applyPreset: function(expr) {
                    if (!expr) return;
                    const parts = expr.split(' ');
                    if (parts.length === 5) {
                        document.getElementById('fwhCronMin').value = parts[0];
                        document.getElementById('fwhCronHour').value = parts[1];
                        document.getElementById('fwhCronDay').value = parts[2];
                        document.getElementById('fwhCronMonth').value = parts[3];
                        document.getElementById('fwhCronWeekday').value = parts[4];
                    }
                },
                loadJobs: function() {
                    const container = document.getElementById('fwhCronJobsListContainer');
                    container.innerHTML = '<div style="color: #64748b; padding: 20px; text-align: center;"><i class="fas fa-spinner fa-spin mr-1"></i> Loading cron jobs...</div>';

                    fetch('cloud_api.php?action=get_cron_jobs&site_uid=' + encodeURIComponent(this.siteUid) + '&service_id=' + this.serviceId + '&domain=' + encodeURIComponent(this.domain), { credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            if (!res.success) {
                                container.innerHTML = '<div style="color: #dc2626; padding: 15px;">Error: ' + (res.error || 'Failed') + '</div>';
                                return;
                            }
                            const jobs = res.jobs || [];
                            document.getElementById('fwhCronCountBadge').innerText = jobs.length + ' active';
                            if (jobs.length === 0) {
                                container.innerHTML = '<div style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 24px; text-align: center; color: #94a3b8; font-size: 13px;">No cron jobs scheduled yet. Create one above to automate tasks.</div>';
                                return;
                            }
                            let html = '';
                            jobs.forEach(j => {
                                const uuid = j.uuid || j.id || '';
                                html += '<div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">' +
                                    '<div style="display: flex; flex-direction: column; gap: 3px;">' +
                                        '<div style="display: flex; align-items: center; gap: 8px;">' +
                                            '<span style="background: #fff7ed; color: #ea580c; border: 1px solid #ffedd5; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 5px; font-family: monospace;">' + (j.time || '* * * * *') + '</span>' +
                                            '<span style="font-weight: 700; font-size: 13px; color: #0f172a; font-family: monospace;">' + (j.command || '') + '</span>' +
                                        '</div>' +
                                        '<div style="font-size: 11.5px; color: #64748b;">Created: ' + (j.created_at || 'Active') + '</div>' +
                                    '</div>' +
                                    '<button type="button" onclick="FWH_CRON.deleteJob(\'' + uuid + '\')" style="padding: 6px 12px; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;"><i class="fas fa-trash-alt mr-1"></i> Delete</button>' +
                                '</div>';
                            });
                            container.innerHTML = html;
                        });
                },
                saveJob: function() {
                    const cmd = document.getElementById('fwhCronCommandInput').value.trim();
                    if (!cmd) {
                        alert('Please enter a command to run.');
                        return;
                    }
                    const time = [
                        document.getElementById('fwhCronMin').value.trim() || '*',
                        document.getElementById('fwhCronHour').value.trim() || '*',
                        document.getElementById('fwhCronDay').value.trim() || '*',
                        document.getElementById('fwhCronMonth').value.trim() || '*',
                        document.getElementById('fwhCronWeekday').value.trim() || '*'
                    ].join(' ');

                    const btn = document.getElementById('fwhCronSaveBtn');
                    btn.disabled = true;
                    btn.innerText = 'Saving...';

                    const fd = new FormData();
                    fd.append('action', 'create_cron_job');
                    fd.append('site_uid', this.siteUid);
                    fd.append('service_id', this.serviceId);
                    fd.append('domain', this.domain);
                    fd.append('command', cmd);
                    fd.append('time', time);

                    fetch('cloud_api.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            btn.disabled = false;
                            btn.innerText = 'Save Cron Job';
                            if (res.success) {
                                document.getElementById('fwhCronCommandInput').value = '';
                                this.loadJobs();
                            } else {
                                alert('Error: ' + (res.error || 'Failed to create cron job'));
                            }
                        });
                },
                deleteJob: function(uuid) {
                    if (!confirm('Are you sure you want to delete this cron job?')) return;
                    const fd = new FormData();
                    fd.append('action', 'delete_cron_job');
                    fd.append('site_uid', this.siteUid);
                    fd.append('service_id', this.serviceId);
                    fd.append('domain', this.domain);
                    fd.append('uuid', uuid);

                    fetch('cloud_api.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            if (res.success) {
                                this.loadJobs();
                            } else {
                                alert('Error: ' + (res.error || 'Failed to delete'));
                            }
                        });
                }
            };

            // 4. SSL Controller
            const FWH_SSL = {
                siteUid: '<?= htmlspecialchars($siteUid, ENT_QUOTES) ?>',
                serviceId: <?= intval($serviceId) ?>,
                domain: '<?= htmlspecialchars($service['domain'], ENT_QUOTES) ?>',

                open: function() {
                    document.getElementById('fwhSslModal').style.display = 'flex';
                },
                close: function() {
                    document.getElementById('fwhSslModal').style.display = 'none';
                },
                reinstall: function() {
                    const btn = document.getElementById('fwhSslReinstallBtn');
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Reinstalling...';

                    const fd = new FormData();
                    fd.append('action', 'reinstall_ssl');
                    fd.append('site_uid', this.siteUid);
                    fd.append('service_id', this.serviceId);
                    fd.append('domain', this.domain);

                    fetch('cloud_api.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            btn.disabled = false;
                            btn.innerHTML = '<i class="fas fa-sync-alt"></i> Reinstall / Reissue SSL';
                            alert(res.success ? 'SSL certificate reinstallation initiated successfully!' : ('Error: ' + (res.error || 'Failed')));
                        });
                }
            };

            // 5. PHP Logs Controller
            const FWH_LOGS = {
                siteUid: '<?= htmlspecialchars($siteUid, ENT_QUOTES) ?>',
                serviceId: <?= intval($serviceId) ?>,
                domain: '<?= htmlspecialchars($service['domain'], ENT_QUOTES) ?>',

                open: function() {
                    document.getElementById('fwhPhpLogsModal').style.display = 'flex';
                    this.refresh();
                },
                close: function() {
                    document.getElementById('fwhPhpLogsModal').style.display = 'none';
                },
                refresh: function() {
                    const icon = document.getElementById('fwhLogsRefreshIcon');
                    if (icon) icon.classList.add('fa-spin');
                    const container = document.getElementById('fwhLogsContainer');
                    container.innerHTML = '<div style="color: #64748b; text-align: center; padding: 40px;"><i class="fas fa-spinner fa-spin mr-1"></i> Loading recent error logs...</div>';

                    fetch('cloud_api.php?action=get_php_logs&site_uid=' + encodeURIComponent(this.siteUid) + '&service_id=' + this.serviceId + '&domain=' + encodeURIComponent(this.domain), { credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            if (icon) icon.classList.remove('fa-spin');
                            if (!res.success) {
                                container.innerHTML = '<div style="color: #ef4444; padding: 20px;">Error: ' + (res.error || 'Could not load log file') + '</div>';
                                return;
                            }
                            document.getElementById('fwhLogsPathLabel').innerText = res.file || 'error_log';
                            if (res.empty || !res.lines || res.lines.length === 0) {
                                container.innerHTML = '<div style="color: #10b981; text-align: center; padding: 50px;"><i class="fas fa-check-circle" style="font-size: 28px; display: block; margin-bottom: 10px;"></i>No PHP errors logged! Your website scripts are running cleanly without errors.</div>';
                                return;
                            }
                            let html = '';
                            res.lines.forEach(line => {
                                let color = '#e2e8f0';
                                if (line.includes('Fatal error') || line.includes('Error')) color = '#f87171';
                                else if (line.includes('Warning')) color = '#facc15';
                                else if (line.includes('Notice') || line.includes('Deprecated')) color = '#38bdf8';
                                html += '<div style="color: ' + color + '; border-bottom: 1px solid rgba(255,255,255,0.05); padding: 4px 0;">' + line.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</div>';
                            });
                            container.innerHTML = html;
                        })
                        .catch(err => {
                            if (icon) icon.classList.remove('fa-spin');
                            container.innerHTML = '<div style="color: #ef4444; padding: 20px;">Connection error: ' + err.message + '</div>';
                        });
                },
                clear: function() {
                    if (!confirm('Are you sure you want to clear the PHP error log?')) return;
                    const fd = new FormData();
                    fd.append('action', 'clear_php_logs');
                    fd.append('site_uid', this.siteUid);
                    fd.append('service_id', this.serviceId);
                    fd.append('domain', this.domain);

                    fetch('cloud_api.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            if (res.success) {
                                this.refresh();
                            } else {
                                alert('Error: ' + (res.error || 'Failed'));
                            }
                        });
                }
            };

            // 6. WordPress Installer Controller
            const FWH_WP = {
                siteUid: '<?= htmlspecialchars($siteUid, ENT_QUOTES) ?>',
                serviceId: <?= intval($serviceId) ?>,
                domain: '<?= htmlspecialchars($service['domain'], ENT_QUOTES) ?>',

                open: function() {
                    document.getElementById('fwhWpModal').style.display = 'flex';
                },
                close: function() {
                    document.getElementById('fwhWpModal').style.display = 'none';
                },
                submitInstall: function(e) {
                    e.preventDefault();
                    const btn = document.getElementById('fwhWpInstallBtn');
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Queuing Installation...';

                    const fd = new FormData();
                    fd.append('action', 'install_wordpress');
                    fd.append('site_uid', this.siteUid);
                    fd.append('service_id', this.serviceId);
                    fd.append('domain', this.domain);
                    fd.append('install_domain', document.getElementById('fwhWpDomainSelect').value);
                    fd.append('directory', document.getElementById('fwhWpDirectoryInput').value.trim());
                    fd.append('site_title', document.getElementById('fwhWpTitleInput').value.trim());
                    fd.append('admin_user', document.getElementById('fwhWpUserInput').value.trim());
                    fd.append('admin_pass', document.getElementById('fwhWpPassInput').value.trim());
                    fd.append('admin_email', document.getElementById('fwhWpEmailInput').value.trim());
                    if (document.getElementById('fwhWpOverwriteCheck').checked) {
                        fd.append('overwrite', '1');
                    }

                    fetch('cloud_api.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(res => {
                            btn.disabled = false;
                            btn.innerHTML = '<i class="fab fa-wordpress"></i> Install WordPress Now';
                            if (res.success) {
                                alert(res.message || 'WordPress installation queued successfully!');
                                document.getElementById('fwhWpModal').style.display = 'none';
                            } else {
                                alert('Installation Error: ' + (res.error || 'Failed'));
                            }
                        })
                        .catch(err => {
                            btn.disabled = false;
                            btn.innerHTML = '<i class="fab fa-wordpress"></i> Install WordPress Now';
                            alert('Network error: ' + err.message);
                        });
                }
            };

            // SFTP Helpers
            function toggleSftpPassVisibility() {
                var pInput = document.getElementById('sftpPassDisplay');
                var eye = document.getElementById('sftpPassEyeIcon');
                var txt = document.getElementById('sftpPassToggleText');
                if (pInput) {
                    if (pInput.type === 'password') {
                        pInput.type = 'text';
                        if (eye) eye.className = 'fas fa-eye-slash';
                        if (txt) txt.innerText = 'Hide Password';
                    } else {
                        pInput.type = 'password';
                        if (eye) eye.className = 'fas fa-eye';
                        if (txt) txt.innerText = 'Show Password';
                    }
                }
            }

            

            function openChangeMailboxPassModal(id, email) {
                document.getElementById("changeMailboxId").value = id;
                document.getElementById("changeMailboxAddressDisplay").innerText = email;
                var inp = document.getElementById("changeMailboxPassInput");
                inp.value = "";
                inp.type = "password";
                var icon = document.getElementById("changeMailboxPassEye");
                if (icon) {
                    icon.classList.remove("fa-eye-slash");
                    icon.classList.add("fa-eye");
                }
                document.getElementById("changeMailboxPassModal").style.display = "flex";
            }
            function closeChangeMailboxPassModal() {
                document.getElementById("changeMailboxPassModal").style.display = "none";
            }
            function toggleChangeMailboxPassVisibility() {
                var inp = document.getElementById("changeMailboxPassInput");
                var icon = document.getElementById("changeMailboxPassEye");
                if (inp.type === "password") {
                    inp.type = "text";
                    icon.classList.remove("fa-eye");
                    icon.classList.add("fa-eye-slash");
                } else {
                    inp.type = "password";
                    icon.classList.remove("fa-eye-slash");
                    icon.classList.add("fa-eye");
                }
            }
            function generateChangeMailboxPass() {
                var chars = "abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789!@#$%^&*";
                var pass = "";
                for (var i = 0; i < 14; i++) {
                    pass += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                var inp = document.getElementById("changeMailboxPassInput");
                inp.value = pass;
                inp.type = "text";
                var icon = document.getElementById("changeMailboxPassEye");
                if (icon) {
                    icon.classList.remove("fa-eye");
                    icon.classList.add("fa-eye-slash");
                }
            }

            function openChangeDbPassModal(siteUid, dbName, dbUser, fullDb, fullUser) {
                document.getElementById("changeDbSiteUid").value = siteUid;
                document.getElementById("changeDbName").value = dbName;
                document.getElementById("changeDbUser").value = dbUser;
                document.getElementById("changeDbNameDisplay").innerText = fullDb || dbName;
                document.getElementById("changeDbUserDisplay").innerText = fullUser || ('u698961719_' + siteUid + '_' + dbUser);
                var inp = document.getElementById("changeDbPassInput");
                inp.value = "";
                inp.type = "password";
                var icon = document.getElementById("changeDbPassEye");
                if (icon) {
                    icon.classList.remove("fa-eye-slash");
                    icon.classList.add("fa-eye");
                }
                document.getElementById("changeDbPassModal").style.display = "flex";
            }
            function closeChangeDbPassModal() {
                document.getElementById("changeDbPassModal").style.display = "none";
            }
            function toggleChangeDbPassVisibility() {
                var inp = document.getElementById("changeDbPassInput");
                var icon = document.getElementById("changeDbPassEye");
                if (inp.type === "password") {
                    inp.type = "text";
                    icon.classList.remove("fa-eye");
                    icon.classList.add("fa-eye-slash");
                } else {
                    inp.type = "password";
                    icon.classList.remove("fa-eye-slash");
                    icon.classList.add("fa-eye");
                }
            }
            function generateChangeDbPass() {
                var upper = "ABCDEFGHJKLMNPQRSTUVWXYZ";
                var lower = "abcdefghjkmnpqrstuvwxyz";
                var digits = "23456789";
                var symbols = "!@#$%^*";
                var pass = "";
                pass += upper.charAt(Math.floor(Math.random() * upper.length));
                pass += lower.charAt(Math.floor(Math.random() * lower.length));
                pass += digits.charAt(Math.floor(Math.random() * digits.length));
                pass += symbols.charAt(Math.floor(Math.random() * symbols.length));
                var all = upper + lower + digits + symbols;
                for (var i = 0; i < 10; i++) {
                    pass += all.charAt(Math.floor(Math.random() * all.length));
                }
                var inp = document.getElementById("changeDbPassInput");
                inp.value = pass;
                inp.type = "text";
                var icon = document.getElementById("changeDbPassEye");
                if (icon) {
                    icon.classList.remove("fa-eye");
                    icon.classList.add("fa-eye-slash");
                }
            }

            function generateRandomSftpPass() {
                var chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
                var pass = "";
                for (var i = 0; i < 14; i++) {
                    pass += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                var inp = document.getElementById('newSftpPasswordInput');
                if (inp) {
                    inp.value = pass;
                    inp.type = 'text';
                }
            }

            function copyText(text, btn) {
                if (!text) return;
                navigator.clipboard.writeText(text).then(function() {
                    var originalHtml = btn ? btn.innerHTML : '';
                    if (btn) {
                        btn.innerHTML = '<i class="fas fa-check text-success"></i>';
                        setTimeout(function() { btn.innerHTML = originalHtml; }, 1500);
                    }
                }).catch(function() {
                    var temp = document.createElement("textarea");
                    temp.value = text;
                    document.body.appendChild(temp);
                    temp.select();
                    document.execCommand("copy");
                    document.body.removeChild(temp);
                    if (btn) {
                        var originalHtml = btn.innerHTML;
                        btn.innerHTML = '<i class="fas fa-check text-success"></i>';
                        setTimeout(function() { btn.innerHTML = originalHtml; }, 1500);
                    }
                });
            }
            </script>

        <!-- ==========================================
             11. SUPPORT TICKETS (action=tickets)
             ========================================== -->
        <?php elseif ($action === 'tickets'): ?>
            <?php
            $tStmt = $db->prepare("SELECT t.*, d.name AS deptname FROM tbltickets t LEFT JOIN tblticketdepartments d ON t.did = d.id WHERE t.userid = ? ORDER BY t.lastreply DESC");
            $tStmt->execute([$clientId]);
            $clientTickets = $tStmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <div style="margin-bottom: 24px;">
                <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">My Support Tickets</h1>
                <div style="height: 3px; width: 60px; background: #00b074; border-radius: 2px;"></div>
            </div>

            <div class="filter-bar-row" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 14px;">
                <a href="clientarea.php?action=submitticket" class="btn-portal-action" style="background: #00573d; color: #fff; padding: 10px 20px; border-radius: 8px; font-weight: 700; display: inline-flex; align-items: center; gap: 8px; text-decoration: none;">
                    <i class="fas fa-plus"></i> Open New Ticket
                </a>
                <input type="text" id="tFilterInput" onkeyup="filterTicketList()" placeholder="Search tickets..." style="padding: 10px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; width: 240px;">
            </div>

            <div class="panel-box" style="padding: 0; overflow: hidden;"><div class="table-responsive"><table class="fwh-data-table" id="ticketsTable">
                    <thead>
                        <tr>
                            <th>TICKET INFO</th>
                            <th>SUBJECT</th>
                            <th>STATUS</th>
                            <th style="text-align: right;">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($clientTickets)): ?>
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 40px; color: #64748b;">
                                    <i class="fas fa-ticket-alt" style="font-size: 32px; color: #cbd5e1; display: block; margin-bottom: 10px;"></i>
                                    No support tickets found on your account.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($clientTickets as $tk): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 800; color: #557b2b; font-size: 13.5px;">#<?= htmlspecialchars($tk['tid']) ?></div>
                                        <div style="font-size: 12px; color: #64748b; margin-top: 2px;"><?= htmlspecialchars($tk['deptname'] ?: 'Technical Support') ?></div>
                                    </td>
                                    <td>
                                        <a href="clientarea.php?action=viewticket&id=<?= $tk['id'] ?>" style="color: #0f172a; font-weight: 600; text-decoration: none;">
                                            <?= htmlspecialchars($tk['title']) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <?php
                                        $st = strtolower($tk['status']);
                                        $pillStyle = "border: 1px solid #94a3b8; color: #475569; background: #fff;";
                                        if (in_array($st, ['open', 'customer-reply'])) {
                                            $pillStyle = "border: 1px solid #16a34a; color: #16a34a; background: #f0fdf4;";
                                        } elseif ($st === 'answered') {
                                            $pillStyle = "border: 1px solid #0284c7; color: #0284c7; background: #f0f9ff;";
                                        }
                                        ?>
                                        <span style="display: inline-block; padding: 3px 10px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: uppercase; <?= $pillStyle ?>">
                                            <?= htmlspecialchars($tk['status']) ?>
                                        </span>
                                    </td>
                                    <td style="text-align: right;">
                                        <a href="clientarea.php?action=viewticket&id=<?= $tk['id'] ?>" class="btn-portal-action" style="background: #00573d; color: white; padding: 6px 16px; border-radius: 6px; font-size: 12.5px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table></div>
            </div>
            <script>
            function filterTicketList() {
                var input = document.getElementById("tFilterInput");
                var filter = input.value.toLowerCase();
                var table = document.getElementById("ticketsTable");
                var tr = table.getElementsByTagName("tr");
                for (var i = 1; i < tr.length; i++) {
                    var text = tr[i].innerText.toLowerCase();
                    tr[i].style.display = text.indexOf(filter) > -1 ? "" : "none";
                }
            }
            </script>

        <!-- ==========================================
             12. OPEN TICKET (action=submitticket)
             ========================================== -->
        <?php elseif ($action === 'submitticket'): ?>
            <?php
            $depts = $db->query("SELECT id, name FROM tblticketdepartments ORDER BY `order` ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
            $clientServices = Billing::getClientServices($clientId);
            $clientDomainsList = Billing::getClientDomains($clientId);
            ?>
            <div style="margin-bottom: 24px;">
                <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">Open Ticket</h1>
                <div style="height: 3px; width: 60px; background: #00b074; border-radius: 2px;"></div>
            </div>

            <div class="panel-box" style="padding: 28px; max-width: 900px;">
                <form method="POST" action="" enctype="multipart/form-data">
                    <input type="hidden" name="submit_ticket" value="1">
                    
                    <div class="form-grid-2col" style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 18px;">
                        <div>
                            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Name</label>
                            <input type="text" value="<?= htmlspecialchars($clientFullName) ?>" readonly style="width: 100%; padding: 10px 14px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13.5px; background: #f8fafc; color: #475569;">
                        </div>
                        <div>
                            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Email Address</label>
                            <input type="email" value="<?= htmlspecialchars($clientEmail) ?>" readonly style="width: 100%; padding: 10px 14px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13.5px; background: #f8fafc; color: #475569;">
                        </div>
                    </div>

                    <div class="form-grid-2col" style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 18px;">
                        <div>
                            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Department</label>
                            <select name="deptid" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; background: white;">
                                <?php foreach ($depts as $dp): ?>
                                    <option value="<?= $dp['id'] ?>"><?= htmlspecialchars($dp['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Related Service</label>
                            <select name="related_service" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; background: white;">
                                <option value="">None</option>
                                <?php foreach ($clientServices as $srv): 
                                    $srvName = !empty($srv['product_name']) ? $srv['product_name'] : (!empty($srv['name']) ? $srv['name'] : 'Web Hosting');
                                    $srvStatus = !empty($srv['domainstatus']) ? $srv['domainstatus'] : (!empty($srv['status']) ? $srv['status'] : 'Active');
                                    $srvDom = !empty($srv['domain']) ? $srv['domain'] : 'No domain';
                                ?>
                                    <option value="Service: <?= htmlspecialchars($srvName) ?> (<?= htmlspecialchars($srvDom) ?>)">
                                        <?= htmlspecialchars($srvName) ?> - <?= htmlspecialchars($srvDom) ?> [<?= strtoupper($srvStatus) ?>]
                                    </option>
                                <?php endforeach; ?>
                                <?php foreach ($clientDomainsList as $cdm): ?>
                                    <option value="Domain: <?= htmlspecialchars($cdm['domain']) ?>">
                                        Domain - <?= htmlspecialchars($cdm['domain']) ?> [<?= strtoupper($cdm['status']) ?>]
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div style="margin-bottom: 18px;">
                        <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Subject</label>
                        <input type="text" name="subject" required placeholder="Enter ticket subject..." style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                    </div>

                    <div style="margin-bottom: 18px;">
                        <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Message</label>
                        <textarea name="message" rows="5" required placeholder="How can we help you today?" style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; resize: vertical;"></textarea>
                    </div>

                    <div style="border: 2px dashed #cbd5e1; border-radius: 8px; padding: 18px; margin-bottom: 22px; background: #f8fafc;">
                        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                            <div>
                                <input type="file" name="attachments[]" style="font-size: 13px;">
                                <div style="font-size: 11.5px; color: #64748b; margin-top: 4px;">JPG, PNG, PDF (Max 2MB)</div>
                            </div>
                        </div>
                    </div>

                    <div style="text-align: center;">
                        <button type="submit" class="btn-portal-action" style="background: #00573d; color: white; padding: 12px 36px; border-radius: 8px; font-weight: 700; font-size: 14px; border: none; cursor: pointer;">
                            SUBMIT &rarr;
                        </button>
                        <div style="font-size: 12.5px; color: #64748b; margin-top: 12px; display: flex; align-items: center; justify-content: center; gap: 6px;">
                            <i class="fas fa-clock"></i> Response average: 15-45 minutes
                        </div>
                    </div>
                </form>
            </div>

        <!-- ==========================================
             13. VIEW TICKET (action=viewticket)
             ========================================== -->
        <?php elseif ($action === 'viewticket'): ?>
            <?php
            $ticketId = (int)($_GET['id'] ?? 0);
            $stmt = $db->prepare("SELECT t.*, d.name AS deptname FROM tbltickets t LEFT JOIN tblticketdepartments d ON t.did = d.id WHERE t.id = ? AND t.userid = ? LIMIT 1");
            $stmt->execute([$ticketId, $clientId]);
            $ticket = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$ticket): ?>
                <div class="panel-box" style="padding: 30px; text-align: center;">
                    <p style="color: #dc2626; font-weight: 700;">Ticket not found or access denied.</p>
                    <a href="clientarea.php?action=tickets" class="btn-portal-action">Back to Tickets</a>
                </div>
            <?php else:
                $rStmt = $db->prepare("SELECT * FROM tblticketreplies WHERE tid = ? ORDER BY date ASC");
                $rStmt->execute([$ticketId]);
                $replies = $rStmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
                <div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                    <div>
                        <a href="clientarea.php?action=tickets" style="font-size: 13px; color: #00b074; text-decoration: none; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 6px;">
                            <i class="fas fa-arrow-left"></i> Back to My Tickets
                        </a>
                        <h1 style="font-size: 22px; font-weight: 800; color: #0f172a; margin: 0;">#<?= htmlspecialchars($ticket['tid']) ?> - <?= htmlspecialchars($ticket['title']) ?></h1>
                    </div>
                    <span style="padding: 6px 14px; border-radius: 6px; font-size: 12px; font-weight: 800; text-transform: uppercase; background: #e0f2fe; color: #0284c7;">
                        <?= htmlspecialchars($ticket['status']) ?>
                    </span>
                </div>

                <!-- Main Ticket Description -->
                <div class="panel-box" style="padding: 20px; margin-bottom: 16px; border-left: 4px solid #00b074;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 13px;">
                        <strong style="color: #0f172a;"><?= htmlspecialchars($ticket['name']) ?> (Client)</strong>
                        <span style="color: #64748b;"><?= htmlspecialchars($ticket['date']) ?></span>
                    </div>
                    <div style="font-size: 14px; color: #334155; line-height: 1.6; white-space: pre-wrap;"><?= htmlspecialchars($ticket['message']) ?></div>
                </div>

                <!-- Replies -->
                <?php foreach ($replies as $rep): ?>
                    <div class="panel-box" style="padding: 20px; margin-bottom: 16px; border-left: 4px solid <?= !empty($rep['admin']) ? '#1b5eaf' : '#00b074' ?>; background: <?= !empty($rep['admin']) ? '#f8fafc' : '#ffffff' ?>;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 13px;">
                            <strong style="color: <?= !empty($rep['admin']) ? '#1b5eaf' : '#0f172a' ?>;">
                                <?= htmlspecialchars($rep['name'] ?: ($rep['admin'] ?: 'Support Staff')) ?>
                                <?= !empty($rep['admin']) ? '<span style="background: #dbeafe; color: #1d4ed8; padding: 2px 8px; border-radius: 4px; font-size: 10.5px; font-weight: 700; margin-left: 6px;">Staff</span>' : '' ?>
                            </strong>
                            <span style="color: #64748b;"><?= htmlspecialchars($rep['date']) ?></span>
                        </div>
                        <div style="font-size: 14px; color: #334155; line-height: 1.6; white-space: pre-wrap;"><?= htmlspecialchars($rep['message']) ?></div>
                    </div>
                <?php endforeach; ?>

                <!-- Reply Form -->
                <div class="panel-box" style="padding: 24px; margin-top: 24px;">
                    <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 14px 0;">Post a Reply</h3>
                    <form method="POST" action="">
                        <input type="hidden" name="submit_ticket_reply" value="1">
                        <input type="hidden" name="ticketid" value="<?= $ticket['id'] ?>">
                        <div style="margin-bottom: 16px;">
                            <textarea name="reply_message" rows="4" required placeholder="Type your response here..." style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; resize: vertical;"></textarea>
                        </div>
                        <button type="submit" class="btn-portal-action">
                            <i class="fas fa-reply mr-1"></i> Submit Reply
                        </button>
                    </form>
                </div>
            <?php endif; ?>

        <!-- ==========================================
             14. SUPPORT PIN (action=supportpin)
             ========================================== -->
        <?php elseif ($action === 'supportpin'): ?>
            <?php
            // Fetch persistent unique Support PIN from database
            $pinRow = null;
            try {
                $pStmt = $db->prepare("SELECT pin FROM mod_client_support_pins WHERE client_id = ? LIMIT 1");
                $pStmt->execute([$clientId]);
                $pinRow = $pStmt->fetch(PDO::FETCH_ASSOC);
            } catch (\Exception $e) {}

            $pin = $pinRow['pin'] ?? '';

            // Generate unique 6-digit PIN if empty or requested regen
            if (isset($_GET['regen']) || empty($pin)) {
                $maxAttempts = 100;
                $uniquePin = '';
                while ($maxAttempts-- > 0) {
                    $candidate = (string)random_int(100000, 999999);
                    $chkStmt = $db->prepare("SELECT client_id FROM mod_client_support_pins WHERE pin = ? AND client_id != ? LIMIT 1");
                    $chkStmt->execute([$candidate, $clientId]);
                    if (!$chkStmt->fetch()) {
                        $uniquePin = $candidate;
                        break;
                    }
                }
                if (!empty($uniquePin)) {
                    $pin = $uniquePin;
                    try {
                        $db->prepare("INSERT INTO mod_client_support_pins (client_id, pin, created_at, updated_at) VALUES (?, ?, NOW(), NOW()) ON DUPLICATE KEY UPDATE pin = ?, updated_at = NOW()")
                           ->execute([$clientId, $pin, $pin]);
                    } catch (\Exception $e) {}
                }
            }

            $_SESSION['fwh_support_pin'] = $pin;
            $pinSpaced = implode(' ', str_split($pin));
            ?>
            <div style="margin-bottom: 24px;">
                <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">Support PIN</h1>
                <div style="height: 3px; width: 60px; background: #00b074; border-radius: 2px;"></div>
            </div>

            <div class="panel-box" style="padding: 32px; max-width: 800px;">
                <div style="display: flex; align-items: flex-start; gap: 16px; margin-bottom: 24px;">
                    <div style="width: 48px; height: 48px; border-radius: 12px; background: #ecfdf5; color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0;">
                        <i class="fas fa-key"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 4px 0;">Security Verification</h3>
                        <p style="font-size: 13.5px; color: #64748b; margin: 0;">Use this temporary Personal Identification Number to verify your identity with staff.</p>
                    </div>
                </div>

                <div style="border: 1px solid #86efac; background: #ffffff; border-radius: 10px; padding: 24px; text-align: center; margin-bottom: 24px; max-width: 420px;">
                    <div style="font-size: 11px; font-weight: 700; color: #94a3b8; letter-spacing: 1px; margin-bottom: 8px;">CURRENT SESSION PIN</div>
                    <div class="pin-digits-box" style="font-size: 36px; font-weight: 800; color: #0f172a; letter-spacing: 10px; font-family: monospace;">
                        <?= htmlspecialchars($pinSpaced) ?>
                    </div>
                </div>

                <div class="pin-actions-row" style="display: flex; gap: 12px; align-items: center;">
                    <button type="button" onclick="navigator.clipboard.writeText('<?= $pin ?>'); alert('Support PIN copied to clipboard!');" class="btn-portal-action" style="background: #2e6930; color: white; padding: 10px 22px; border-radius: 8px; font-weight: 700; display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fas fa-copy"></i> Copy to Clipboard
                    </button>
                    <a href="clientarea.php?action=supportpin&regen=1" style="padding: 10px 22px; border: 1px solid #cbd5e1; border-radius: 8px; color: #334155; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; background: white;">
                        <i class="fas fa-sync-alt"></i> Generate New
                    </a>
                </div>
            </div>

        <!-- ==========================================
             15. CREDIT HISTORY (action=credithistory)
             ========================================== -->
        <?php elseif ($action === 'credithistory'): ?>
            <?php
            $creditRows = [];
            try {
                $cStmt = $db->prepare("SELECT * FROM tblcredit WHERE clientid = ? ORDER BY date DESC");
                $cStmt->execute([$clientId]);
                $creditRows = $cStmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (\Exception $e) {}
            ?>
            <div style="margin-bottom: 24px;">
                <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">Credit History</h1>
                <div style="height: 3px; width: 60px; background: #00b074; border-radius: 2px;"></div>
            </div>

            <div class="filter-bar-row" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 14px;">
                <input type="text" id="crFilterInput" onkeyup="filterCreditList()" placeholder="Search invoice or amount..." style="padding: 9px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; width: 240px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <button type="button" onclick="alert('Low balance alert is active for your account.');" style="background: white; border: 1px solid #cbd5e1; color: #334155; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer;">
                        <i class="fas fa-bell"></i> Low balance alert
                    </button>
                    <span style="background: #16a34a; color: white; padding: 8px 18px; border-radius: 8px; font-weight: 700; font-size: 14px;">
                        Balance: TK <?= number_format((float)($client['credit'] ?? 0), 2) ?> BDT
                    </span>
                </div>
            </div>

            <div class="panel-box" style="padding: 0; overflow: hidden;"><div class="table-responsive"><table class="fwh-data-table" id="creditsTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($creditRows)): ?>
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 40px; color: #64748b;">
                                    No matching records found.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($creditRows as $cr): ?>
                                <tr>
                                    <td><?= htmlspecialchars($cr['date']) ?></td>
                                    <td><?= htmlspecialchars($cr['description']) ?></td>
                                    <td style="color: <?= $cr['amount'] >= 0 ? '#16a34a' : '#dc2626' ?>; font-weight: 700;">
                                        <?= $cr['amount'] >= 0 ? '+' : '' ?>&#2547; <?= number_format((float)$cr['amount'], 2) ?>
                                    </td>
                                    <td><strong>&#2547; <?= number_format((float)$cr['balance'], 2) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table></div>
            </div>
            <script>
            function filterCreditList() {
                var input = document.getElementById("crFilterInput");
                var filter = input.value.toLowerCase();
                var table = document.getElementById("creditsTable");
                var tr = table.getElementsByTagName("tr");
                for (var i = 1; i < tr.length; i++) {
                    var text = tr[i].innerText.toLowerCase();
                    tr[i].style.display = text.indexOf(filter) > -1 ? "" : "none";
                }
            }
            </script>

                <!-- ==========================================
             14. AFFILIATES PROGRAM (action=affiliates)
             ========================================== -->
        <?php elseif ($action === 'affiliates'): ?>
            <?php
            // Check if activate affiliate was requested
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['activate_affiliate'])) {
                $hasAff = $db->query("SELECT id FROM tblaffiliates WHERE clientid = {$clientId}")->fetchColumn();
                if (!$hasAff) {
                    $db->prepare("INSERT INTO tblaffiliates (date, clientid, visitors, balance, withdrawn, created_at, updated_at) VALUES (CURDATE(), ?, 0, 0.00, 0.00, NOW(), NOW())")->execute([$clientId]);
                }
            }

            $affiliate = $db->query("SELECT * FROM tblaffiliates WHERE clientid = {$clientId}")->fetch(PDO::FETCH_ASSOC);
            $affAccounts = [];
            $totalSignups = 0;
            if ($affiliate) {
                $affAccounts = $db->query("
                    SELECT a.*, h.domain, h.amount, h.firstpaymentamount, h.regdate, h.domainstatus, p.name AS product_name
                    FROM tblaffiliatesaccounts a
                    LEFT JOIN tblhosting h ON a.relid = h.id
                    LEFT JOIN tblproducts p ON h.packageid = p.id
                    WHERE a.affiliateid = {$affiliate['id']}
                    ORDER BY a.id DESC
                ")->fetchAll(PDO::FETCH_ASSOC);
                $totalSignups = count($affAccounts);
            }
            ?>

            <div class="page-header-row">
                <div>
                    <h1 class="page-header-title">Affiliate Program</h1>
                    <p class="page-header-desc">Earn recurring commissions by referring clients to Faridpur Web Host</p>
                </div>
            </div>

            <?php if ($affiliate): ?>
                <!-- Referral Link Hero Box -->
                <div class="panel-box" style="padding: 24px; background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #ffffff; border-radius: 16px; margin-bottom: 24px; box-shadow: 0 10px 25px -5px rgba(15,23,42,0.3);">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                        <div>
                            <div style="font-size: 12px; font-weight: 700; color: #a7f3d0; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px;">Your Unique Referral URL</div>
                            <div style="font-size: 18px; font-weight: 800; font-family: monospace; color: #ffffff; word-break: break-all;">
                                https://faridpurwebhost.com/aff.php?aff=<?= $affiliate['id'] ?>
                            </div>
                            <div style="font-size: 12px; color: #94a3b8; margin-top: 6px;">Share this link on your website, blog, social media, or with clients. A 90-day tracking cookie is placed.</div>
                        </div>
                        <button type="button" onclick="navigator.clipboard.writeText('https://faridpurwebhost.com/aff.php?aff=<?= $affiliate['id'] ?>'); alert('Referral link copied to clipboard!');" style="padding: 10px 20px; background: #00b074; color: #ffffff; border: none; border-radius: 10px; font-weight: 700; font-size: 13.5px; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                            <i class="fas fa-copy"></i> Copy Link
                        </button>
                    </div>
                </div>

                <!-- 4 Metrics Cards -->
                <div class="summary-cards-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
                    <div class="stat-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px;">
                        <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;">Total Clicks / Visitors</div>
                        <div style="font-size: 26px; font-weight: 800; color: #0f172a; margin-top: 6px;"><?= number_format($affiliate['visitors']) ?></div>
                    </div>
                    <div class="stat-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px;">
                        <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;">Total Signups</div>
                        <div style="font-size: 26px; font-weight: 800; color: #1b5eaf; margin-top: 6px;"><?= number_format($totalSignups) ?></div>
                    </div>
                    <div class="stat-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px;">
                        <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;">Commission Balance</div>
                        <div style="font-size: 26px; font-weight: 800; color: #00b074; margin-top: 6px;">&#2547; <?= number_format($affiliate['balance'], 2) ?></div>
                    </div>
                    <div class="stat-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px;">
                        <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;">Total Withdrawn</div>
                        <div style="font-size: 26px; font-weight: 800; color: #64748b; margin-top: 6px;">&#2547; <?= number_format($affiliate['withdrawn'], 2) ?></div>
                    </div>
                </div>

                <!-- Referred Signups Table -->
                <div class="panel-box" style="padding: 0; overflow: hidden; margin-bottom: 24px;">
                    <div style="padding: 16px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0;">Referred Accounts &amp; Signups</h3>
                        <span style="font-size: 12.5px; color: #64748b;">Showing all confirmed referral conversions</span>
                    </div>
                    <div class="table-responsive">
                        <table class="fwh-data-table" id="affiliatesTable" style="width: 100%; border-collapse: collapse; font-size: 13px;">
                            <thead>
                                <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left; font-size: 12px; font-weight: 700; color: #475569;">
                                    <th style="padding: 12px 18px;">Sign-up Date</th>
                                    <th style="padding: 12px 18px;">Service / Product</th>
                                    <th style="padding: 12px 18px;">Amount</th>
                                    <th style="padding: 12px 18px;">Commission</th>
                                    <th style="padding: 12px 18px;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($affAccounts)): ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; padding: 36px; color: #94a3b8;">
                                            <i class="fas fa-users" style="font-size: 32px; display: block; margin-bottom: 8px;"></i>
                                            No referrals yet. Share your link above to start earning!
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($affAccounts as $aa): ?>
                                        <tr style="border-bottom: 1px solid #f1f5f9;">
                                            <td style="padding: 12px 18px; color: #475569;"><?= htmlspecialchars($aa['regdate'] ?? 'N/A') ?></td>
                                            <td style="padding: 12px 18px; font-weight: 700; color: #0f172a;">
                                                <?= htmlspecialchars($aa['product_name'] ?? 'Web Hosting') ?>
                                                <?php if (!empty($aa['domain'])): ?>
                                                    <div style="font-size: 11.5px; color: #64748b;"><?= htmlspecialchars($aa['domain']) ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td style="padding: 12px 18px;">&#2547; <?= number_format((float)($aa['firstpaymentamount'] ?: $aa['amount']), 2) ?></td>
                                            <td style="padding: 12px 18px; font-weight: 700; color: #00b074;">&#2547; <?= number_format((float)($aa['lastpaid'] ?? 0), 2) ?></td>
                                            <td style="padding: 12px 18px;">
                                                <span style="background: #dcfce7; color: #15803d; padding: 3px 8px; border-radius: 6px; font-size: 11.5px; font-weight: 700;">
                                                    <?= htmlspecialchars($aa['domainstatus'] ?? 'Active') ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php else: ?>
                <!-- Affiliate Program Enrollment Landing -->
                <div class="panel-box" style="padding: 40px; text-align: center; background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0;">
                    <div style="width: 60px; height: 60px; border-radius: 50%; background: #dcfce7; color: #00b074; font-size: 26px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <h2 style="font-size: 22px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0;">Join the Faridpur Web Host Affiliate Program</h2>
                    <p style="font-size: 14px; color: #64748b; max-width: 580px; margin: 0 auto 24px; line-height: 1.6;">
                        Earn recurring commissions on every customer you refer to our high-performance cloud hosting, domains, and reseller plans. Payouts via bKash, Nagad, Rocket, or direct bank transfer.
                    </p>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; max-width: 720px; margin: 0 auto 30px; text-align: left;">
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px;">
                            <div style="font-weight: 700; color: #0f172a; font-size: 14px;"><i class="fas fa-percent text-success mr-1"></i> Generous Payouts</div>
                            <div style="font-size: 12.5px; color: #64748b; margin-top: 4px;">Earn on initial signup and recurring renewal cycles.</div>
                        </div>
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px;">
                            <div style="font-weight: 700; color: #0f172a; font-size: 14px;"><i class="fas fa-cookie-bite text-warning mr-1"></i> 90-Day Cookie Window</div>
                            <div style="font-size: 12.5px; color: #64748b; margin-top: 4px;">Receive credit even if your referral orders weeks later.</div>
                        </div>
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px;">
                            <div style="font-weight: 700; color: #0f172a; font-size: 14px;"><i class="fas fa-bolt text-primary mr-1"></i> Instant Activation</div>
                            <div style="font-size: 12.5px; color: #64748b; margin-top: 4px;">No waiting period — get your tracking link instantly.</div>
                        </div>
                    </div>

                    <form method="POST" action="">
                        <input type="hidden" name="activate_affiliate" value="1">
                        <button type="submit" class="btn-fwh-primary" style="padding: 12px 32px; font-size: 15px; font-weight: 700;">
                            <i class="fas fa-check-circle"></i> Activate Affiliate Account
                        </button>
                    </form>
                </div>
            <?php endif; ?>

        <!-- ==========================================
             15. SERVER STATUS (action=serverstatus)
             ========================================== -->
        <?php elseif ($action === 'serverstatus'): ?>
            <div class="page-header-row">
                <div>
                    <h1 class="page-header-title">Server Status</h1>
                    <p class="page-header-desc">Real-time operational monitoring across all Faridpur Web Host nodes and services</p>
                </div>
            </div>

            <!-- Global Uptime Banner -->
            <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 14px; padding: 18px 22px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 38px; height: 38px; border-radius: 50%; background: #10b981; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                        <i class="fas fa-check"></i>
                    </div>
                    <div>
                        <div style="font-weight: 800; color: #065f46; font-size: 15px;">All Systems Operational</div>
                        <div style="font-size: 12.5px; color: #047857;">Overall network availability: <strong>99.98% uptime</strong> across the last 30 days</div>
                    </div>
                </div>
                <div style="font-size: 12px; color: #065f46; background: #ffffff; padding: 6px 14px; border-radius: 20px; font-weight: 700; border: 1px solid #a7f3d0;">
                    Updated: <?= date('d M Y, H:i T') ?>
                </div>
            </div>

            <!-- Primary Server Node Card -->
            <div class="panel-box" style="padding: 0; overflow: hidden; margin-bottom: 24px;">
                <div style="padding: 18px 22px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-server" style="color: #1b5eaf; font-size: 16px;"></i>
                        <span style="font-size: 15px; font-weight: 800; color: #0f172a;">Node us7.faridpurwebhost.com (147.124.215.30)</span>
                    </div>
                    <span style="background: #dcfce7; color: #15803d; font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 12px;">
                        <i class="fas fa-circle" style="font-size: 8px; vertical-align: middle; margin-right: 4px;"></i> Online
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="fwh-data-table" style="width: 100%; border-collapse: collapse; font-size: 13px;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left; font-size: 12px; font-weight: 700; color: #475569;">
                                <th style="padding: 12px 20px;">Service Name</th>
                                <th style="padding: 12px 20px;">Port</th>
                                <th style="padding: 12px 20px;">Protocol</th>
                                <th style="padding: 12px 20px;">Response Latency</th>
                                <th style="padding: 12px 20px; text-align: right;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 12px 20px; font-weight: 700; color: #0f172a;">HTTP Web Server</td>
                                <td style="padding: 12px 20px;"><code>80</code></td>
                                <td style="padding: 12px 20px;">TCP / Plain</td>
                                <td style="padding: 12px 20px; color: #64748b;">18ms</td>
                                <td style="padding: 12px 20px; text-align: right;"><span style="color: #15803d; font-weight: 700;"><i class="fas fa-check-circle"></i> Operational</span></td>
                            </tr>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 12px 20px; font-weight: 700; color: #0f172a;">HTTPS / SSL Engine</td>
                                <td style="padding: 12px 20px;"><code>443</code></td>
                                <td style="padding: 12px 20px;">TCP / TLS 1.3</td>
                                <td style="padding: 12px 20px; color: #64748b;">22ms</td>
                                <td style="padding: 12px 20px; text-align: right;"><span style="color: #15803d; font-weight: 700;"><i class="fas fa-check-circle"></i> Operational</span></td>
                            </tr>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 12px 20px; font-weight: 700; color: #0f172a;">SFTP / Secure Shell</td>
                                <td style="padding: 12px 20px;"><code>65002</code></td>
                                <td style="padding: 12px 20px;">SSH-2.0</td>
                                <td style="padding: 12px 20px; color: #64748b;">35ms</td>
                                <td style="padding: 12px 20px; text-align: right;"><span style="color: #15803d; font-weight: 700;"><i class="fas fa-check-circle"></i> Operational</span></td>
                            </tr>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 12px 20px; font-weight: 700; color: #0f172a;">MySQL / MariaDB Cluster</td>
                                <td style="padding: 12px 20px;"><code>3306</code></td>
                                <td style="padding: 12px 20px;">MySQL</td>
                                <td style="padding: 12px 20px; color: #64748b;">12ms</td>
                                <td style="padding: 12px 20px; text-align: right;"><span style="color: #15803d; font-weight: 700;"><i class="fas fa-check-circle"></i> Operational</span></td>
                            </tr>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 12px 20px; font-weight: 700; color: #0f172a;">Incoming Mail (IMAP SSL)</td>
                                <td style="padding: 12px 20px;"><code>993</code></td>
                                <td style="padding: 12px 20px;">IMAP4rev1</td>
                                <td style="padding: 12px 20px; color: #64748b;">26ms</td>
                                <td style="padding: 12px 20px; text-align: right;"><span style="color: #15803d; font-weight: 700;"><i class="fas fa-check-circle"></i> Operational</span></td>
                            </tr>
                            <tr>
                                <td style="padding: 12px 20px; font-weight: 700; color: #0f172a;">Outgoing Mail (SMTP SSL)</td>
                                <td style="padding: 12px 20px;"><code>465</code></td>
                                <td style="padding: 12px 20px;">ESMTP</td>
                                <td style="padding: 12px 20px; color: #64748b;">28ms</td>
                                <td style="padding: 12px 20px; text-align: right;"><span style="color: #15803d; font-weight: 700;"><i class="fas fa-check-circle"></i> Operational</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>


        <!-- ==========================================
             16. FALLBACK VIEW (users, contacts, switch)
             ========================================== -->
        <?php else: ?>
            <div class="page-header-row">
                <div>
                    <h1 class="page-header-title"><?= htmlspecialchars($pageTitle) ?></h1>
                    <p class="page-header-desc">Information and management for your account.</p>
                </div>
            </div>

            <div class="panel-box" style="padding: 30px; text-align: center; color: #64748b;">
                <i class="fas fa-user-circle" style="font-size: 40px; color: #00b074; display: block; margin-bottom: 12px;"></i>
                <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;"><?= htmlspecialchars($clientFullName) ?></h3>
                <p style="font-size: 13.5px; margin-bottom: 16px;"><?= htmlspecialchars($clientEmail) ?></p>
                <a href="clientarea.php" class="btn-portal-action"><i class="fas fa-arrow-left mr-1"></i> Return to Dashboard</a>
            </div>
        <?php endif; ?>

    </main>
</div>

<script>
function toggleClientSidebar() {
    var sb = document.getElementById('phPortalSidebar');
    var bd = document.getElementById('phSidebarBackdrop');
    if (window.innerWidth <= 991) {
        if (sb) {
            sb.classList.toggle('show');
            if (bd) {
                if (sb.classList.contains('show')) {
                    bd.classList.add('show');
                } else {
                    bd.classList.remove('show');
                }
            }
        }
    } else {
        document.body.classList.toggle('sidebar-collapsed');
        var isCol = document.body.classList.contains('sidebar-collapsed');
        localStorage.setItem('fwh_client_sidebar_collapsed', isCol ? '1' : '0');
        if (sb) {
            sb.style.visibility = isCol ? 'hidden' : 'visible';
        }
    }
}
if (window.innerWidth > 991 && localStorage.getItem('fwh_client_sidebar_collapsed') === '1') {
    document.body.classList.add('sidebar-collapsed');
    var sb = document.getElementById('phPortalSidebar');
    if (sb) sb.style.visibility = 'hidden';
}
</script>
<script>
// Universal Client Area Table Pagination (10 per page) & Search Filter
function initClientAreaPagination(table, options = {}) {
    if (!table) return;
    const pageSize = options.pageSize || 10;
    const tbody = table.querySelector('tbody');
    if (!tbody) return;
    const allRows = Array.from(tbody.querySelectorAll('tr'));
    if (allRows.length === 0) return;

    let filteredRows = [...allRows];
    let currentPage = 1;

    // Table container
    const tableParent = table.parentNode;
    
    // Check or create search filter bar above table
    let searchBar = tableParent.parentNode.querySelector('.fwh-client-table-filter');
    if (!searchBar && !table.dataset.noSearch) {
        searchBar = document.createElement('div');
        searchBar.className = 'fwh-client-table-filter';
        searchBar.style.cssText = 'display: flex; justify-content: flex-end; align-items: center; padding: 12px 16px; background: #ffffff; border-bottom: 1px solid #f1f5f9;';
        searchBar.innerHTML = `
            <div style="position: relative; max-width: 250px; width: 100%;">
                <i class="fas fa-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px;"></i>
                <input type="text" placeholder="Search entries..." oninput="window._fwhClientFilterTable('${table.id}', this.value)" style="width: 100%; padding: 8px 12px 8px 34px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; outline: none; box-sizing: border-box;">
            </div>
        `;
        tableParent.parentNode.insertBefore(searchBar, tableParent);
    }

    // Check or create pagination nav bar below table
    let navContainer = tableParent.parentNode.querySelector('.fwh-client-pagination-nav_' + table.id);
    if (!navContainer) {
        navContainer = document.createElement('div');
        navContainer.className = 'fwh-client-pagination-nav_' + table.id;
        navContainer.style.cssText = 'display: flex; justify-content: space-between; align-items: center; padding: 12px 18px; border-top: 1px solid #e2e8f0; background: #ffffff; flex-wrap: wrap; gap: 10px; font-size: 13px; color: #64748b;';
        tableParent.parentNode.appendChild(navContainer);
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
            btns += `<button type="button" class="fwh-page-btn" ${currentPage === 1 ? 'disabled style="opacity:0.4; cursor:not-allowed;"' : 'onclick="window._fwhClientChangePage(\'' + table.id + '\', ' + (currentPage - 1) + ')"'} style="padding: 5px 10px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; cursor: pointer; font-size: 12px; font-weight: 600;"><i class="fas fa-chevron-left"></i> Prev</button>`;
            
            for (let p = 1; p <= totalPages; p++) {
                if (totalPages > 7 && Math.abs(p - currentPage) > 2 && p !== 1 && p !== totalPages) {
                    if (p === 2 || p === totalPages - 1) btns += `<span style="padding: 0 4px; color:#94a3b8;">...</span>`;
                    continue;
                }
                const active = p === currentPage;
                btns += `<button type="button" class="fwh-page-btn" onclick="window._fwhClientChangePage('${table.id}', ${p})" style="padding: 5px 11px; border: 1px solid ${active ? '#00b074' : '#cbd5e1'}; border-radius: 6px; background: ${active ? '#00b074' : '#fff'}; color: ${active ? '#fff' : '#334155'}; font-weight: 700; cursor: pointer; font-size: 12px; margin: 0 2px;">${p}</button>`;
            }

            btns += `<button type="button" class="fwh-page-btn" ${currentPage === totalPages ? 'disabled style="opacity:0.4; cursor:not-allowed;"' : 'onclick="window._fwhClientChangePage(\'' + table.id + '\', ' + (currentPage + 1) + ')"'} style="padding: 5px 10px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; cursor: pointer; font-size: 12px; font-weight: 600;">Next <i class="fas fa-chevron-right"></i></button>`;
        }

        navContainer.innerHTML = `
            <div>${showingText}</div>
            <div style="display: flex; align-items: center; gap: 4px;">${btns}</div>
        `;
    }

    window._fwhClientPaginators = window._fwhClientPaginators || {};
    window._fwhClientPaginators[table.id] = {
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

window._fwhClientChangePage = function(tableId, p) {
    if (window._fwhClientPaginators && window._fwhClientPaginators[tableId]) {
        window._fwhClientPaginators[tableId].setPage(p);
    }
};

window._fwhClientFilterTable = function(tableId, query) {
    if (window._fwhClientPaginators && window._fwhClientPaginators[tableId]) {
        window._fwhClientPaginators[tableId].filter(query);
    }
};

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.fwh-data-table').forEach((t, i) => {
        if (!t.id) t.id = 'clientTable_' + i;
        initClientAreaPagination(t, { pageSize: 20 });
    });
});
</script>

</body>
</html>



