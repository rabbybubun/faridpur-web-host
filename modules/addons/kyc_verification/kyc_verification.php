<?php
/**
 * WHMCS KYC Verification Addon Module
 * Provides complete KYC verification lifecycle for IPTSP and domain compliance:
 * - Client multi-step wizard & dashboard
 * - Admin verification management, document inspection & status switching (Pending / Approved / Rejected)
 * 
 * @author Faridpur Web Host
 * @version 1.0.0
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use Illuminate\Database\Capsule\Manager as Capsule;

function kyc_verification_config()
{
    return [
        'name' => 'KYC Verification',
        'description' => 'Complete Know Your Customer (KYC) verification system for IPTSP & domain regulations with client submission wizard and admin status control.',
        'version' => '1.0.0',
        'author' => 'Faridpur Web Host',
        'fields' => [
            'max_submissions' => [
                'FriendlyName' => 'Max Submissions Per Client',
                'Type' => 'text',
                'Size' => '5',
                'Default' => '10',
                'Description' => 'Maximum allowed KYC submissions per client account.',
            ],
            'upload_dir' => [
                'FriendlyName' => 'Upload Directory Path',
                'Type' => 'text',
                'Size' => '40',
                'Default' => 'attachments/kyc',
                'Description' => 'Relative path from WHMCS root to store uploaded documents.',
            ],
        ],
    ];
}

function kyc_verification_activate()
{
    try {
        if (!Capsule::schema()->hasTable('mod_kyc_submissions')) {
            Capsule::schema()->create('mod_kyc_submissions', function ($table) {
                $table->increments('id');
                $table->integer('userid')->index();
                $table->string('name_bn')->nullable();
                $table->string('name_en');
                $table->string('email');
                $table->string('phone', 50);
                $table->string('ip_phone_type', 50)->default('None');
                $table->string('ip_phone_number', 100)->nullable();
                $table->string('document_type', 100)->default('National ID (NID)');
                $table->string('nid_number', 100);
                $table->string('father_name')->nullable();
                $table->string('mother_name')->nullable();
                $table->string('dob', 50)->nullable();
                $table->string('present_village')->nullable();
                $table->string('present_thana')->nullable();
                $table->string('present_district')->nullable();
                $table->string('present_postcode', 50)->nullable();
                $table->string('permanent_village')->nullable();
                $table->string('permanent_thana')->nullable();
                $table->string('permanent_district')->nullable();
                $table->string('permanent_postcode', 50)->nullable();
                $table->string('doc_front')->nullable();
                $table->string('doc_back')->nullable();
                $table->string('applicant_photo')->nullable();
                $table->string('doc_trade_license')->nullable();
                $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending')->index();
                $table->text('admin_notes')->nullable();
                $table->string('reviewed_by', 100)->nullable();
                $table->dateTime('reviewed_at')->nullable();
                $table->timestamps();
            });
        }

        // Create upload directory if not exists
        $uploadDir = ROOTDIR . '/attachments/kyc';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
            @file_put_contents($uploadDir . '/index.php', '<?php header("HTTP/1.0 403 Forbidden"); exit;');
        }

        return ['status' => 'success', 'description' => 'KYC Verification module activated successfully.'];
    } catch (\Exception $e) {
        return ['status' => 'error', 'description' => 'Could not activate module: ' . $e->getMessage()];
    }
}

function kyc_verification_deactivate()
{
    return ['status' => 'success', 'description' => 'KYC Verification module deactivated.'];
}

function kyc_get_doc_url($subId, $fileKey, $download = false)
{
    global $cc_encryption_hash;
    if (empty($cc_encryption_hash) && defined('ROOTDIR') && file_exists(ROOTDIR . '/configuration.php')) {
        @include ROOTDIR . '/configuration.php';
    }
    $secret = !empty($cc_encryption_hash) ? $cc_encryption_hash : 'faridpur_kyc_secret';
    $token = hash_hmac('sha256', "kyc_doc_{$subId}_{$fileKey}", $secret);
    $url = "/kyc_view_doc.php?id={$subId}&file={$fileKey}&token={$token}";
    if ($download) {
        $url .= '&download=1';
    }
    return $url;
}

function kyc_verification_output($vars)
{
    $moduleLink = $vars['modulelink'];
    $action = $_REQUEST['act'] ?? 'index';

    // 1. Handle Document Download / Viewing securely via redirect to standalone viewer
    if ($action === 'view_doc') {
        $id = (int)($_REQUEST['id'] ?? 0);
        $fileKey = $_REQUEST['file'] ?? '';
        $download = isset($_REQUEST['download']) ? true : false;
        $redirectUrl = kyc_get_doc_url($id, $fileKey, $download);
        while (ob_get_level()) {
            ob_end_clean();
        }
        header("Location: " . $redirectUrl);
        exit;
    }

    // 2. Handle Status Change Submission (POST)
    $message = '';
    $messageType = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_status'])) {
        check_token('WHMCS.admin.default');
        $id = (int)$_POST['submission_id'];
        $newStatus = in_array($_POST['status'], ['Pending', 'Approved', 'Rejected']) ? $_POST['status'] : 'Pending';
        $notes = trim($_POST['admin_notes'] ?? '');
        $adminUser = !empty($_SESSION['adminid']) ? 'Admin #' . $_SESSION['adminid'] : 'Administrator';

        try {
            Capsule::table('mod_kyc_submissions')->where('id', $id)->update([
                'status' => $newStatus,
                'admin_notes' => $notes,
                'reviewed_by' => $adminUser,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            // Trigger action-based notification email to client
            $subData = Capsule::table('mod_kyc_submissions')->where('id', $id)->first();
            if ($subData && function_exists('kyc_send_email')) {
                if ($newStatus === 'Approved') {
                    kyc_send_email($subData->userid, 'approved', [
                        'submission_id' => $id,
                        'document_type' => $subData->document_type,
                    ]);
                } elseif ($newStatus === 'Rejected') {
                    kyc_send_email($subData->userid, 'rejected', [
                        'submission_id' => $id,
                        'reason' => $notes,
                        'document_type' => $subData->document_type,
                    ]);
                }
            }

            logActivity("KYC Verification: Submission #{$id} status updated to '{$newStatus}' by {$adminUser}");
            $message = "Submission #{$id} status has been successfully updated to <strong>{$newStatus}</strong> and notification email dispatched to client.";
            $messageType = 'success';
        } catch (\Exception $e) {
            $message = "Error updating status: " . $e->getMessage();
            $messageType = 'danger';
        }
    }

    // 3. Handle Single View Route (Dedicated Page, No Popup Modal)
    if ($action === 'view') {
        $viewId = (int)($_REQUEST['id'] ?? 0);
        $sub = Capsule::table('mod_kyc_submissions')->where('id', $viewId)->first();
        if (!$sub) {
            echo '<div style="font-family:Inter,sans-serif; margin:30px 0;" class="alert alert-danger"><i class="fas fa-exclamation-circle mr-1"></i> KYC Submission #' . $viewId . ' not found. <a href="' . $moduleLink . '" class="btn btn-default btn-xs" style="margin-left:10px;"><i class="fas fa-arrow-left mr-1"></i> Return to Applications List</a></div>';
            return;
        }
        kyc_render_single_view($sub, $moduleLink, $message, $messageType);
        return;
    }

    // 4. Handle Filtering & Query
    $search = trim($_GET['search'] ?? '');
    $filterStatus = trim($_GET['status'] ?? '');
    $filterType = trim($_GET['type'] ?? '');

    $query = Capsule::table('mod_kyc_submissions');

    if (!empty($search)) {
        $query->where(function ($q) use ($search) {
            $q->where('name_en', 'like', "%{$search}%")
              ->orWhere('name_bn', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%")
              ->orWhere('nid_number', 'like', "%{$search}%")
              ->orWhere('ip_phone_number', 'like', "%{$search}%")
              ->orWhere('id', (int)$search);
        });
    }

    if (!empty($filterStatus) && in_array($filterStatus, ['Pending', 'Approved', 'Rejected'])) {
        $query->where('status', $filterStatus);
    }

    if (!empty($filterType) && in_array($filterType, ['Personal', 'Business'])) {
        $query->where('ip_phone_type', $filterType);
    }

    $submissions = $query->orderBy('id', 'desc')->get();

    // Summary Counts
    $totalCount = Capsule::table('mod_kyc_submissions')->count();
    $pendingCount = Capsule::table('mod_kyc_submissions')->where('status', 'Pending')->count();
    $approvedCount = Capsule::table('mod_kyc_submissions')->where('status', 'Approved')->count();
    $rejectedCount = Capsule::table('mod_kyc_submissions')->where('status', 'Rejected')->count();

    // Render Admin Interface
    ?>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <style>
        .kyc-admin-root {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: #1e293b;
            margin: 0 -15px;
            padding: 5px 15px 40px;
        }
        .kyc-top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 18px;
            border-bottom: 1px solid #e2e8f0;
        }
        .kyc-title-area h2 {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 6px 0;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: -0.02em;
        }
        .kyc-title-area h2 i {
            color: #005f59;
            background: #e6f4f2;
            padding: 8px 10px;
            border-radius: 10px;
            font-size: 20px;
        }
        .kyc-title-area p {
            margin: 0;
            font-size: 13.5px;
            color: #64748b;
        }
        .kyc-top-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .kyc-top-actions .btn {
            font-weight: 600;
            font-size: 13px;
            border-radius: 8px;
            padding: 8px 16px;
            transition: all 0.2s ease;
        }

        /* Stat Cards */
        .kyc-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 24px;
        }
        @media (max-width: 991px) {
            .kyc-stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 576px) {
            .kyc-stats-grid { grid-template-columns: 1fr; }
        }
        .kyc-stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 20px 22px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03), 0 4px 12px rgba(0,0,0,0.02);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            text-decoration: none !important;
            color: inherit !important;
            transition: all 0.25s ease;
        }
        .kyc-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
            border-color: #cbd5e1;
        }
        .kyc-stat-card.active-filter {
            border-color: #005f59;
            box-shadow: 0 0 0 2px rgba(0,95,89,0.2), 0 8px 24px rgba(0,0,0,0.08);
            background: #f8fafc;
        }
        .kyc-stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }
        .kyc-stat-card.stat-total::before { background: linear-gradient(90deg, #3b82f6, #60a5fa); }
        .kyc-stat-card.stat-pending::before { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
        .kyc-stat-card.stat-approved::before { background: linear-gradient(90deg, #10b981, #34d399); }
        .kyc-stat-card.stat-rejected::before { background: linear-gradient(90deg, #ef4444, #f87171); }

        .kyc-stat-info .kyc-stat-num {
            font-size: 30px;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.03em;
            color: #0f172a;
        }
        .kyc-stat-info .kyc-stat-lbl {
            font-size: 12.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-top: 6px;
        }
        .kyc-stat-icon-wrap {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }
        .stat-total .kyc-stat-icon-wrap { background: #eff6ff; color: #2563eb; }
        .stat-pending .kyc-stat-icon-wrap { background: #fffbeb; color: #d97706; }
        .stat-approved .kyc-stat-icon-wrap { background: #ecfdf5; color: #059669; }
        .stat-rejected .kyc-stat-icon-wrap { background: #fef2f2; color: #dc2626; }

        /* Filter Card */
        .kyc-filter-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 16px 20px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        }
        .kyc-filter-form {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .kyc-search-input-wrap {
            position: relative;
            flex: 1 1 260px;
        }
        .kyc-search-input-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
        }
        .kyc-search-input-wrap input {
            width: 100%;
            height: 42px;
            padding-left: 38px;
            padding-right: 14px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 13.5px;
            transition: all 0.2s;
        }
        .kyc-search-input-wrap input:focus {
            border-color: #005f59;
            box-shadow: 0 0 0 3px rgba(0,95,89,0.15);
            outline: none;
        }
        .kyc-filter-select {
            height: 42px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 13.5px;
            font-weight: 500;
            padding: 0 14px;
            color: #334155;
            background-color: #fff;
            min-width: 160px;
        }
        .kyc-btn-filter-submit {
            height: 42px;
            border-radius: 8px;
            background: #005f59;
            border: 1px solid #005f59;
            color: #fff;
            font-weight: 600;
            font-size: 13.5px;
            padding: 0 20px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .kyc-btn-filter-submit:hover {
            background: #004843;
            border-color: #004843;
            color: #fff;
        }
        .kyc-btn-filter-reset {
            height: 42px;
            border-radius: 8px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #475569;
            font-weight: 600;
            font-size: 13px;
            padding: 0 16px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none !important;
            transition: all 0.2s;
        }
        .kyc-btn-filter-reset:hover {
            background: #e2e8f0;
            color: #1e293b;
        }
        .kyc-counter-badge {
            margin-left: auto;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            background: #f8fafc;
            padding: 6px 14px;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
        }

        /* Table Card */
        .kyc-table-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03), 0 6px 18px rgba(0,0,0,0.02);
            overflow: hidden;
            margin-bottom: 24px;
        }
        .kyc-table {
            width: 100%;
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }
        .kyc-table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 14px 18px;
            border-bottom: 1px solid #e2e8f0;
            border-top: none;
            vertical-align: middle;
        }
        .kyc-table tbody tr {
            transition: background 0.15s ease;
        }
        .kyc-table tbody tr:hover {
            background-color: #f8fafc;
        }
        .kyc-table tbody td {
            padding: 16px 18px;
            vertical-align: middle;
            border-top: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: #1e293b;
        }

        /* Table Components */
        .kyc-id-pill {
            font-weight: 700;
            font-size: 13px;
            color: #475569;
            background: #f1f5f9;
            padding: 4px 10px;
            border-radius: 8px;
            display: inline-block;
            font-family: monospace;
        }
        .kyc-client-cell {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .kyc-avatar-circle {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #005f59 0%, #0d9488 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(0,95,89,0.25);
        }
        .kyc-client-name-en {
            font-weight: 700;
            color: #0f172a;
            font-size: 14px;
            text-decoration: none !important;
        }
        .kyc-client-name-en:hover {
            color: #005f59;
        }
        .kyc-client-name-bn {
            color: #64748b;
            font-size: 12.5px;
            margin-left: 6px;
        }
        .kyc-client-contact {
            font-size: 12px;
            color: #64748b;
            margin-top: 3px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .kyc-client-contact a {
            color: #64748b;
            text-decoration: none;
        }
        .kyc-client-contact a:hover {
            color: #005f59;
            text-decoration: underline;
        }

        .kyc-phone-badge {
            font-weight: 600;
            color: #0f172a;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .kyc-phone-type-tag {
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 6px;
            display: inline-block;
            margin-top: 4px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .tag-personal { background: #e0f2fe; color: #0369a1; }
        .tag-business { background: #f3e8ff; color: #7e22ce; }
        .tag-none { background: #f1f5f9; color: #64748b; }

        .kyc-doc-type-pill {
            font-weight: 700;
            font-size: 13px;
            color: #0f172a;
        }
        .kyc-doc-num {
            font-size: 12px;
            color: #475569;
            font-family: monospace;
            background: #f8fafc;
            padding: 2px 6px;
            border-radius: 4px;
            border: 1px solid #e2e8f0;
            display: inline-block;
            margin-top: 3px;
        }

        /* Status Pills */
        .kyc-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12.5px;
            font-weight: 700;
        }
        .status-pill-pending {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fef3c7;
        }
        .status-pill-pending .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #f59e0b;
            display: inline-block;
            animation: pulseWarning 1.8s infinite;
        }
        .status-pill-approved {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #d1fae5;
        }
        .status-pill-rejected {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fee2e2;
        }

        @keyframes pulseWarning {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(245, 158, 11, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
        }

        /* Document action chips */
        .kyc-doc-chip-group {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .kyc-doc-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 9px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 600;
            background: #f0fdfa;
            color: #0f766e;
            border: 1px solid #ccfbf1;
            text-decoration: none !important;
            transition: all 0.2s;
            cursor: pointer;
        }
        .kyc-doc-chip:hover {
            background: #005f59;
            color: #ffffff;
            border-color: #005f59;
        }

        /* Review Trigger Button */
        .kyc-btn-review-action {
            background: #005f59;
            color: #ffffff !important;
            font-weight: 600;
            font-size: 12.5px;
            padding: 7px 15px;
            border-radius: 8px;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0,95,89,0.25);
            transition: all 0.2s;
        }
        .kyc-btn-review-action:hover {
            background: #004843;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(0,95,89,0.35);
        }

        /* Modals (Clean, Outside Table) */
        .kyc-modal-dialog {
            max-width: 960px;
            margin: 30px auto;
        }
        .kyc-modal-content {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .kyc-modal-header {
            background: linear-gradient(135deg, #004d40 0%, #005f59 100%);
            color: #ffffff;
            padding: 18px 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: none;
        }
        .kyc-modal-header .modal-title {
            font-weight: 800;
            font-size: 18px;
            color: #ffffff;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .kyc-modal-header .close {
            color: #ffffff;
            opacity: 0.8;
            font-size: 26px;
            text-shadow: none;
            transition: opacity 0.2s;
        }
        .kyc-modal-header .close:hover {
            opacity: 1;
        }
        .kyc-modal-body {
            background: #f8fafc;
            padding: 24px;
        }
        .kyc-modal-panel {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
            padding: 20px;
            margin-bottom: 20px;
        }
        .kyc-modal-panel-title {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 16px 0;
            padding-bottom: 10px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .kyc-modal-panel-title i {
            color: #005f59;
        }
        .kyc-data-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .kyc-data-item {
            background: #f8fafc;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #f1f5f9;
        }
        .kyc-data-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 3px;
        }
        .kyc-data-val {
            font-size: 13.5px;
            font-weight: 600;
            color: #0f172a;
            word-break: break-word;
        }
        .kyc-address-card {
            background: #f8fafc;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 10px;
            border-left: 3px solid #005f59;
        }
        .kyc-address-card h6 {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: #475569;
            margin: 0 0 4px 0;
        }
        .kyc-address-card p {
            margin: 0;
            font-size: 13px;
            color: #1e293b;
        }

        /* Document Gallery in Modal */
        .kyc-doc-gallery {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .kyc-gallery-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px;
            text-align: center;
            transition: all 0.2s;
            position: relative;
        }
        .kyc-gallery-item:hover {
            border-color: #005f59;
            box-shadow: 0 4px 12px rgba(0,95,89,0.1);
        }
        .kyc-gallery-thumb-container {
            width: 100%;
            height: 110px;
            background: #ffffff;
            border-radius: 6px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
            border: 1px solid #e2e8f0;
            cursor: pointer;
        }
        .kyc-gallery-thumb-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.2s;
        }
        .kyc-gallery-thumb-container:hover img {
            transform: scale(1.05);
        }
        .kyc-gallery-label {
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            display: block;
            margin-bottom: 6px;
        }
        .kyc-gallery-actions {
            display: flex;
            gap: 6px;
            justify-content: center;
        }
        .kyc-gallery-btn {
            font-size: 11px;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 4px;
            background: #e2e8f0;
            color: #334155;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            border: none;
            cursor: pointer;
        }
        .kyc-gallery-btn:hover {
            background: #005f59;
            color: #ffffff;
        }

        /* Preset note chips */
        .kyc-preset-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 8px;
            margin-bottom: 12px;
        }
        .kyc-preset-chip {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 16px;
            font-size: 11px;
            font-weight: 600;
            color: #475569;
            padding: 3px 10px;
            cursor: pointer;
            transition: all 0.15s;
        }
        .kyc-preset-chip:hover {
            background: #005f59;
            border-color: #005f59;
            color: #ffffff;
        }

        /* Lightbox Modal */
        #kycLightboxModal .modal-dialog {
            max-width: 850px;
            margin: 40px auto;
        }
        #kycLightboxModal .modal-content {
            border-radius: 12px;
            overflow: hidden;
            background: #0f172a;
        }
        #kycLightboxModal .modal-header {
            background: #0f172a;
            border-bottom: 1px solid #334155;
            color: #fff;
            padding: 12px 20px;
        }
        #kycLightboxModal .modal-body {
            padding: 10px;
            text-align: center;
            background: #020617;
        }
        #kycLightboxModal img {
            max-width: 100%;
            max-height: 75vh;
            object-fit: contain;
            border-radius: 6px;
        }
    </style>

    <div class="kyc-admin-root">
        <!-- Top Title Bar -->
        <div class="kyc-top-bar">
            <div class="kyc-title-area">
                <h2>
                    <i class="fas fa-id-card"></i>
                    <span>KYC Verification Management</span>
                </h2>
                <p>Manage, inspect, and approve Know Your Customer compliance submissions for IPTSP & domains.</p>
            </div>
            <div class="kyc-top-actions">
                <a href="<?php echo $moduleLink; ?>" class="btn btn-default">
                    <i class="fas fa-sync-alt mr-1"></i> Refresh
                </a>
                <a href="../kyc.php" target="_blank" class="btn btn-primary" style="background:#005f59; border-color:#005f59;">
                    <i class="fas fa-external-link-alt mr-1"></i> View Client Area Page
                </a>
            </div>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible" role="alert" style="border-radius: 10px; font-size: 14px; font-weight: 500;">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-triangle'; ?> mr-1"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- Stat Counters Cards (Clickable Quick Filters) -->
        <div class="kyc-stats-grid">
            <a href="<?php echo $moduleLink; ?>" class="kyc-stat-card stat-total <?php echo (empty($filterStatus) && empty($search) && empty($filterType)) ? 'active-filter' : ''; ?>" title="View All Submissions">
                <div class="kyc-stat-info">
                    <div class="kyc-stat-num"><?php echo $totalCount; ?></div>
                    <div class="kyc-stat-lbl">Total Submissions</div>
                </div>
                <div class="kyc-stat-icon-wrap"><i class="fas fa-folder-open"></i></div>
            </a>
            <a href="<?php echo $moduleLink; ?>&status=Pending" class="kyc-stat-card stat-pending <?php echo $filterStatus === 'Pending' ? 'active-filter' : ''; ?>" title="Filter by Pending Review">
                <div class="kyc-stat-info">
                    <div class="kyc-stat-num"><?php echo $pendingCount; ?></div>
                    <div class="kyc-stat-lbl">Pending Review</div>
                </div>
                <div class="kyc-stat-icon-wrap"><i class="fas fa-clock"></i></div>
            </a>
            <a href="<?php echo $moduleLink; ?>&status=Approved" class="kyc-stat-card stat-approved <?php echo $filterStatus === 'Approved' ? 'active-filter' : ''; ?>" title="Filter by Approved">
                <div class="kyc-stat-info">
                    <div class="kyc-stat-num"><?php echo $approvedCount; ?></div>
                    <div class="kyc-stat-lbl">Approved</div>
                </div>
                <div class="kyc-stat-icon-wrap"><i class="fas fa-check-circle"></i></div>
            </a>
            <a href="<?php echo $moduleLink; ?>&status=Rejected" class="kyc-stat-card stat-rejected <?php echo $filterStatus === 'Rejected' ? 'active-filter' : ''; ?>" title="Filter by Rejected">
                <div class="kyc-stat-info">
                    <div class="kyc-stat-num"><?php echo $rejectedCount; ?></div>
                    <div class="kyc-stat-lbl">Rejected</div>
                </div>
                <div class="kyc-stat-icon-wrap"><i class="fas fa-times-circle"></i></div>
            </a>
        </div>

        <!-- Filter & Search Bar -->
        <div class="kyc-filter-card">
            <form method="get" action="<?php echo $moduleLink; ?>" class="kyc-filter-form">
                <input type="hidden" name="module" value="kyc_verification" />
                <div class="kyc-search-input-wrap">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Search by Name, Email, Phone, NID, IP Phone..." value="<?php echo htmlspecialchars($search); ?>" />
                </div>
                <select name="status" class="kyc-filter-select">
                    <option value="">-- All Statuses --</option>
                    <option value="Pending" <?php echo $filterStatus === 'Pending' ? 'selected' : ''; ?>>⏳ Pending Review</option>
                    <option value="Approved" <?php echo $filterStatus === 'Approved' ? 'selected' : ''; ?>>✅ Approved</option>
                    <option value="Rejected" <?php echo $filterStatus === 'Rejected' ? 'selected' : ''; ?>>❌ Rejected</option>
                </select>
                <select name="type" class="kyc-filter-select">
                    <option value="">-- All IP Phone Types --</option>
                    <option value="Personal" <?php echo $filterType === 'Personal' ? 'selected' : ''; ?>>Personal</option>
                    <option value="Business" <?php echo $filterType === 'Business' ? 'selected' : ''; ?>>Business</option>
                </select>
                <button type="submit" class="kyc-btn-filter-submit">
                    <i class="fas fa-filter"></i> Apply Filter
                </button>
                <?php if (!empty($search) || !empty($filterStatus) || !empty($filterType)): ?>
                    <a href="<?php echo $moduleLink; ?>" class="kyc-btn-filter-reset">
                        <i class="fas fa-times"></i> Clear Filters
                    </a>
                <?php endif; ?>

                <div class="kyc-counter-badge">
                    <i class="fas fa-list-ul mr-1"></i> Showing <strong><?php echo $submissions->count(); ?></strong> records
                </div>
            </form>
        </div>

        <!-- KYC Submissions Table -->
        <div class="kyc-table-card">
            <table class="table kyc-table">
                <thead>
                    <tr>
                        <th style="width: 75px;">ID</th>
                        <th>Applicant Client</th>
                        <th>IP Phone / Type</th>
                        <th>Document & ID</th>
                        <th>Date Submitted</th>
                        <th>Status</th>
                        <th>Documents</th>
                        <th style="text-align: right; width: 140px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($submissions->isEmpty()): ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 60px 20px; color: #64748b;">
                                <div style="width: 64px; height: 64px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; font-size: 26px; color: #94a3b8;">
                                    <i class="fas fa-inbox"></i>
                                </div>
                                <h4 style="font-weight: 700; color: #334155; margin-bottom: 6px;">No KYC Submissions Found</h4>
                                <p style="font-size: 13.5px; margin: 0; color: #64748b;">No verification applications matched your search or filter parameters.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($submissions as $sub): 
                            // Extract initials for avatar
                            $words = explode(' ', trim($sub->name_en));
                            $initials = '';
                            foreach ($words as $w) {
                                if (!empty($w)) $initials .= strtoupper($w[0]);
                                if (strlen($initials) >= 2) break;
                            }
                            if (empty($initials)) $initials = 'KY';
                        ?>
                            <tr>
                                <td>
                                    <a href="<?php echo $moduleLink; ?>&act=view&id=<?php echo $sub->id; ?>" class="kyc-id-pill" title="View Application #<?php echo $sub->id; ?>" style="text-decoration:none; display:inline-block;">
                                        #<?php echo $sub->id; ?>
                                    </a>
                                </td>
                                <td>
                                    <div class="kyc-client-cell">
                                        <a href="<?php echo $moduleLink; ?>&act=view&id=<?php echo $sub->id; ?>" style="text-decoration:none;">
                                            <div class="kyc-avatar-circle" title="View Application #<?php echo $sub->id; ?>">
                                                <?php echo htmlspecialchars($initials); ?>
                                            </div>
                                        </a>
                                        <div>
                                            <div>
                                                <a href="<?php echo $moduleLink; ?>&act=view&id=<?php echo $sub->id; ?>" class="kyc-client-name-en" title="View Application #<?php echo $sub->id; ?>">
                                                    <?php echo htmlspecialchars($sub->name_en); ?>
                                                </a>
                                                <?php if (!empty($sub->name_bn)): ?>
                                                    <span class="kyc-client-name-bn">(<?php echo htmlspecialchars($sub->name_bn); ?>)</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="kyc-client-contact">
                                                <a href="mailto:<?php echo htmlspecialchars($sub->email); ?>"><i class="far fa-envelope mr-1"></i><?php echo htmlspecialchars($sub->email); ?></a>
                                                <span>&bull;</span>
                                                <a href="tel:<?php echo htmlspecialchars($sub->phone); ?>"><i class="fas fa-phone-alt mr-1"></i><?php echo htmlspecialchars($sub->phone); ?></a>
                                                <span>&bull;</span>
                                                <a href="clientssummary.php?userid=<?php echo $sub->userid; ?>" target="_blank" style="color:#0284c7; font-weight:600;"><i class="fas fa-user-circle"></i> #<?php echo $sub->userid; ?></a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($sub->ip_phone_number)): ?>
                                        <div class="kyc-phone-badge">
                                            <i class="fas fa-phone-square-alt text-success"></i>
                                            <span><?php echo htmlspecialchars($sub->ip_phone_number); ?></span>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted" style="font-size: 12.5px;">Not assigned</span>
                                    <?php endif; ?>
                                    <?php 
                                        $typeTagClass = 'tag-none';
                                        if (strtolower($sub->ip_phone_type) === 'personal') $typeTagClass = 'tag-personal';
                                        elseif (strtolower($sub->ip_phone_type) === 'business') $typeTagClass = 'tag-business';
                                    ?>
                                    <div>
                                        <span class="kyc-phone-type-tag <?php echo $typeTagClass; ?>">
                                            <?php echo htmlspecialchars($sub->ip_phone_type ?: 'Standard'); ?>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="kyc-doc-type-pill"><?php echo htmlspecialchars($sub->document_type); ?></div>
                                    <span class="kyc-doc-num"><?php echo htmlspecialchars($sub->nid_number); ?></span>
                                </td>
                                <td>
                                    <div style="font-weight: 600; font-size: 13px; color: #0f172a;"><?php echo date('d M Y', strtotime($sub->created_at)); ?></div>
                                    <div style="font-size: 11.5px; color: #64748b;"><?php echo date('h:i A', strtotime($sub->created_at)); ?></div>
                                </td>
                                <td>
                                    <?php if ($sub->status === 'Approved'): ?>
                                        <span class="kyc-status-pill status-pill-approved">
                                            <i class="fas fa-check-circle"></i> Approved
                                        </span>
                                    <?php elseif ($sub->status === 'Rejected'): ?>
                                        <span class="kyc-status-pill status-pill-rejected">
                                            <i class="fas fa-times-circle"></i> Rejected
                                        </span>
                                    <?php else: ?>
                                        <span class="kyc-status-pill status-pill-pending">
                                            <span class="pulse-dot"></span> Pending Review
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="kyc-doc-chip-group">
                                        <?php if (!empty($sub->doc_front)): ?>
                                            <button type="button" class="kyc-doc-chip" onclick="openKycLightbox('<?php echo kyc_get_doc_url($sub->id, 'doc_front'); ?>', 'Front Document - #<?php echo $sub->id; ?>');">
                                                <i class="fas fa-id-card"></i> Front
                                            </button>
                                        <?php endif; ?>
                                        <?php if (!empty($sub->doc_back)): ?>
                                            <button type="button" class="kyc-doc-chip" onclick="openKycLightbox('<?php echo kyc_get_doc_url($sub->id, 'doc_back'); ?>', 'Back Document - #<?php echo $sub->id; ?>');">
                                                <i class="fas fa-id-card"></i> Back
                                            </button>
                                        <?php endif; ?>
                                        <?php if (!empty($sub->applicant_photo)): ?>
                                            <button type="button" class="kyc-doc-chip" onclick="openKycLightbox('<?php echo kyc_get_doc_url($sub->id, 'applicant_photo'); ?>', 'Applicant Photo - #<?php echo $sub->id; ?>');">
                                                <i class="fas fa-user-circle"></i> Photo
                                            </button>
                                        <?php endif; ?>
                                        <?php if (!empty($sub->doc_trade_license)): ?>
                                            <a href="<?php echo kyc_get_doc_url($sub->id, 'doc_trade_license'); ?>" target="_blank" class="kyc-doc-chip">
                                                <i class="fas fa-file-contract"></i> Trade
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td style="text-align: right;">
                                    <a href="<?php echo $moduleLink; ?>&act=view&id=<?php echo $sub->id; ?>" class="kyc-btn-review-action">
                                        <i class="fas fa-folder-open"></i> Review / View &rarr;
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Global Lightbox Zoom Modal -->
        <div class="modal fade" id="kycLightboxModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="kycLightboxTitle" style="font-weight: 700; font-size: 15px;">Document Preview</h4>
                        <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:0.8;">&times;</button>
                    </div>
                    <div class="modal-body">
                        <img id="kycLightboxImg" src="" alt="Document Preview" />
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        function openKycLightbox(imgUrl, title) {
            document.getElementById('kycLightboxImg').src = imgUrl;
            document.getElementById('kycLightboxTitle').innerText = title || 'Document Preview';
            jQuery('#kycLightboxModal').modal('show');
        }

        function setKycPreset(subId, status, note) {
            var select = document.getElementById('statusSelect' + subId);
            var textarea = document.getElementById('adminNotes' + subId);
            if (select) select.value = status;
            if (textarea) textarea.value = note;
        }
    <?php
}

function kyc_render_single_view($sub, $moduleLink, $message = '', $messageType = '')
{
    $statusClass = 'status-pill-pending';
    $statusIcon = '<span class="pulse-dot"></span>';
    if ($sub->status === 'Approved') {
        $statusClass = 'status-pill-approved';
        $statusIcon = '<i class="fas fa-check-circle"></i>';
    } elseif ($sub->status === 'Rejected') {
        $statusClass = 'status-pill-rejected';
        $statusIcon = '<i class="fas fa-times-circle"></i>';
    }

    $typeTagClass = 'tag-none';
    if (strtolower($sub->ip_phone_type) === 'personal') $typeTagClass = 'tag-personal';
    elseif (strtolower($sub->ip_phone_type) === 'business') $typeTagClass = 'tag-business';
    ?>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <style>
        .kyc-single-root {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: #1e293b;
            margin: 0 -15px;
            padding: 5px 15px 50px;
        }
        .kyc-single-top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 18px;
            border-bottom: 1px solid #e2e8f0;
        }
        .kyc-single-title-area {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .kyc-btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #334155 !important;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none !important;
            transition: all 0.2s;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .kyc-btn-back:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #0f172a !important;
            transform: translateX(-2px);
        }
        .kyc-single-heading {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 12px;
            letter-spacing: -0.02em;
        }
        .kyc-single-top-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .kyc-single-top-actions .btn {
            font-weight: 600;
            font-size: 13px;
            border-radius: 8px;
            padding: 9px 16px;
            transition: all 0.2s ease;
        }

        /* Status Pills */
        .kyc-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
        }
        .status-pill-pending {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fef3c7;
        }
        .status-pill-pending .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #f59e0b;
            display: inline-block;
            animation: pulseWarning 1.8s infinite;
        }
        .status-pill-approved {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #d1fae5;
        }
        .status-pill-rejected {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fee2e2;
        }
        @keyframes pulseWarning {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(245, 158, 11, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
        }

        /* Two-Column Grid */
        .kyc-single-layout {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 24px;
            align-items: start;
        }
        @media (max-width: 991px) {
            .kyc-single-layout {
                grid-template-columns: 1fr;
            }
        }

        /* Cards */
        .kyc-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 22px 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03), 0 4px 12px rgba(0,0,0,0.02);
        }
        .kyc-card-header {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .kyc-card-header i {
            color: #005f59;
            margin-right: 8px;
        }

        /* Field Data Grid */
        .kyc-info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }
        @media (max-width: 576px) {
            .kyc-info-grid {
                grid-template-columns: 1fr;
            }
        }
        .kyc-info-item {
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 10px;
            padding: 12px 16px;
        }
        .kyc-info-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 4px;
        }
        .kyc-info-val {
            font-size: 14px;
            font-weight: 600;
            color: #0f172a;
            word-break: break-word;
        }
        .kyc-doc-num {
            font-size: 13.5px;
            font-family: monospace;
            color: #0f766e;
            background: #f0fdfa;
            padding: 2px 8px;
            border-radius: 4px;
            border: 1px solid #ccfbf1;
            display: inline-block;
        }

        /* Address Cards */
        .kyc-address-box {
            background: #f8fafc;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 14px;
            border: 1px solid #e2e8f0;
        }
        .kyc-address-box.present {
            border-left: 4px solid #005f59;
        }
        .kyc-address-box.permanent {
            border-left: 4px solid #2563eb;
        }
        .kyc-address-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .kyc-address-box.present .kyc-address-title { color: #005f59; }
        .kyc-address-box.permanent .kyc-address-title { color: #1d4ed8; }
        .kyc-address-desc {
            margin: 0;
            font-size: 13.5px;
            color: #1e293b;
            line-height: 1.6;
        }

        /* Telecom Badge */
        .kyc-phone-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }
        .kyc-phone-type-tag {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 2px 8px;
            border-radius: 4px;
        }
        .tag-personal { background: #e0f2fe; color: #0369a1; }
        .tag-business { background: #f3e8ff; color: #7e22ce; }
        .tag-none { background: #f1f5f9; color: #64748b; }

        /* Decision Action Card */
        .kyc-decision-card {
            background: #ffffff;
            border: 2px solid #005f59;
            border-radius: 14px;
            padding: 22px 24px;
            margin-bottom: 24px;
            box-shadow: 0 4px 16px rgba(0,95,89,0.08);
        }
        .kyc-preset-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 8px;
            margin-bottom: 14px;
        }
        .kyc-preset-chip {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 16px;
            font-size: 11.5px;
            font-weight: 600;
            color: #475569;
            padding: 4px 10px;
            cursor: pointer;
            transition: all 0.15s;
        }
        .kyc-preset-chip:hover {
            background: #005f59;
            border-color: #005f59;
            color: #ffffff;
        }

        /* Document Previews in Right Column */
        .kyc-doc-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            transition: all 0.2s;
        }
        .kyc-doc-card:hover {
            border-color: #005f59;
            box-shadow: 0 4px 12px rgba(0,95,89,0.08);
        }
        .kyc-doc-card-title {
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .kyc-doc-preview-wrap {
            width: 100%;
            height: 220px;
            background: #0f172a;
            border-radius: 8px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            cursor: pointer;
            position: relative;
            border: 1px solid #cbd5e1;
        }
        .kyc-doc-preview-wrap img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: transform 0.2s;
        }
        .kyc-doc-preview-wrap:hover img {
            transform: scale(1.02);
        }
        .kyc-doc-preview-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            gap: 6px;
            opacity: 0;
            transition: opacity 0.2s;
        }
        .kyc-doc-preview-wrap:hover .kyc-doc-preview-overlay {
            opacity: 1;
        }
        .kyc-doc-actions {
            display: flex;
            gap: 8px;
        }
        .kyc-doc-actions .btn {
            flex: 1;
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
        }

        /* Lightbox Modal */
        #kycLightboxModal .modal-dialog {
            max-width: 850px;
            margin: 40px auto;
        }
        #kycLightboxModal .modal-content {
            border-radius: 12px;
            overflow: hidden;
            background: #0f172a;
        }
        #kycLightboxModal .modal-header {
            background: #0f172a;
            border-bottom: 1px solid #334155;
            color: #fff;
            padding: 12px 20px;
        }
        #kycLightboxModal .modal-body {
            padding: 10px;
            text-align: center;
            background: #020617;
        }
        #kycLightboxModal img {
            max-width: 100%;
            max-height: 75vh;
            object-fit: contain;
            border-radius: 6px;
        }
    </style>

    <div class="kyc-single-root">
        <!-- Top Breadcrumb & Action Bar -->
        <div class="kyc-single-top-bar">
            <div class="kyc-single-title-area">
                <a href="<?php echo $moduleLink; ?>" class="kyc-btn-back">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to KYC Applications</span>
                </a>
                <h2 class="kyc-single-heading">
                    <span>KYC Application #<?php echo $sub->id; ?> &mdash; <?php echo htmlspecialchars($sub->name_en); ?></span>
                    <span class="kyc-status-pill <?php echo $statusClass; ?>">
                        <?php echo $statusIcon; ?> <?php echo htmlspecialchars($sub->status); ?>
                    </span>
                </h2>
            </div>
            <div class="kyc-single-top-actions">
                <a href="<?php echo $moduleLink; ?>&act=view&id=<?php echo $sub->id; ?>" class="btn btn-default">
                    <i class="fas fa-sync-alt mr-1"></i> Refresh
                </a>
                <a href="clientssummary.php?userid=<?php echo $sub->userid; ?>" target="_blank" class="btn btn-info" style="background:#0284c7; border-color:#0284c7; color:#fff;">
                    <i class="fas fa-user-circle mr-1"></i> WHMCS Client #<?php echo $sub->userid; ?> &rarr;
                </a>
                <a href="../kyc.php" target="_blank" class="btn btn-default">
                    <i class="fas fa-external-link-alt mr-1"></i> Client Form
                </a>
            </div>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible" role="alert" style="border-radius: 10px; font-size: 14px; font-weight: 500; margin-bottom: 24px;">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-triangle'; ?> mr-1"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- Two Column Layout -->
        <div class="kyc-single-layout">
            <!-- Left Column: Personal Data, Address, Audit -->
            <div>
                <!-- Personal Info Card -->
                <div class="kyc-card">
                    <div class="kyc-card-header">
                        <span><i class="fas fa-id-card"></i> Personal Information</span>
                        <span class="text-muted" style="font-size: 12px; font-weight: 500;">Submitted on <?php echo date('d M Y, h:i A', strtotime($sub->created_at)); ?></span>
                    </div>
                    <div class="kyc-info-grid">
                        <div class="kyc-info-item">
                            <div class="kyc-info-label">Applicant Name (English)</div>
                            <div class="kyc-info-val"><?php echo htmlspecialchars($sub->name_en); ?></div>
                        </div>
                        <div class="kyc-info-item">
                            <div class="kyc-info-label">Applicant Name (Bangla)</div>
                            <div class="kyc-info-val"><?php echo htmlspecialchars($sub->name_bn ?: 'Not provided'); ?></div>
                        </div>
                        <div class="kyc-info-item">
                            <div class="kyc-info-label">Email Address</div>
                            <div class="kyc-info-val">
                                <a href="mailto:<?php echo htmlspecialchars($sub->email); ?>" style="color:#005f59; text-decoration:none;">
                                    <i class="far fa-envelope mr-1"></i><?php echo htmlspecialchars($sub->email); ?>
                                </a>
                            </div>
                        </div>
                        <div class="kyc-info-item">
                            <div class="kyc-info-label">Contact Phone</div>
                            <div class="kyc-info-val">
                                <a href="tel:<?php echo htmlspecialchars($sub->phone); ?>" style="color:#005f59; text-decoration:none;">
                                    <i class="fas fa-phone-alt mr-1"></i><?php echo htmlspecialchars($sub->phone); ?>
                                </a>
                            </div>
                        </div>
                        <div class="kyc-info-item">
                            <div class="kyc-info-label">Father's Name</div>
                            <div class="kyc-info-val"><?php echo htmlspecialchars($sub->father_name ?: 'Not provided'); ?></div>
                        </div>
                        <div class="kyc-info-item">
                            <div class="kyc-info-label">Mother's Name</div>
                            <div class="kyc-info-val"><?php echo htmlspecialchars($sub->mother_name ?: 'Not provided'); ?></div>
                        </div>
                        <div class="kyc-info-item">
                            <div class="kyc-info-label">Date of Birth</div>
                            <div class="kyc-info-val">
                                <?php echo !empty($sub->dob) ? htmlspecialchars($sub->dob) : 'Not provided'; ?>
                            </div>
                        </div>
                        <div class="kyc-info-item">
                            <div class="kyc-info-label"><?php echo htmlspecialchars($sub->document_type); ?> Number</div>
                            <div class="kyc-info-val">
                                <span class="kyc-doc-num"><?php echo htmlspecialchars($sub->nid_number); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Telecom & IP Phone Allocation -->
                <div class="kyc-card">
                    <div class="kyc-card-header">
                        <span><i class="fas fa-phone-square-alt"></i> IP Phone & Telephony Allocation</span>
                        <span class="kyc-phone-type-tag <?php echo $typeTagClass; ?>"><?php echo htmlspecialchars($sub->ip_phone_type ?: 'Personal'); ?></span>
                    </div>
                    <div class="kyc-info-grid">
                        <div class="kyc-info-item">
                            <div class="kyc-info-label">Assigned IP Phone Number</div>
                            <div class="kyc-info-val">
                                <?php if (!empty($sub->ip_phone_number)): ?>
                                    <div class="kyc-phone-badge">
                                        <i class="fas fa-phone-square-alt text-success"></i>
                                        <span style="font-size: 16px;"><?php echo htmlspecialchars($sub->ip_phone_number); ?></span>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted">Not assigned</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="kyc-info-item">
                            <div class="kyc-info-label">Allocation Service Type</div>
                            <div class="kyc-info-val">
                                <span class="kyc-phone-type-tag <?php echo $typeTagClass; ?>" style="font-size: 13px; padding: 4px 10px;">
                                    <?php echo htmlspecialchars($sub->ip_phone_type ?: 'Personal'); ?> Account
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Address Verification -->
                <div class="kyc-card">
                    <div class="kyc-card-header">
                        <span><i class="fas fa-map-marked-alt"></i> Address Information</span>
                    </div>
                    <div class="kyc-address-box present">
                        <div class="kyc-address-title">
                            <i class="fas fa-map-pin"></i> Present Address
                        </div>
                        <p class="kyc-address-desc">
                            <strong>Village / Road / House:</strong> <?php echo htmlspecialchars($sub->present_village ?: 'Not provided'); ?><br>
                            <strong>Thana / Police Station:</strong> <?php echo htmlspecialchars($sub->present_thana ?: 'N/A'); ?><br>
                            <strong>District:</strong> <?php echo htmlspecialchars($sub->present_district ?: 'N/A'); ?> &bull; 
                            <strong>Postal Code:</strong> <?php echo htmlspecialchars($sub->present_postcode ?: 'N/A'); ?>
                        </p>
                    </div>
                    <div class="kyc-address-box permanent">
                        <div class="kyc-address-title">
                            <i class="fas fa-home"></i> Permanent Address
                        </div>
                        <p class="kyc-address-desc">
                            <strong>Village / Road / House:</strong> <?php echo htmlspecialchars($sub->permanent_village ?: 'Not provided'); ?><br>
                            <strong>Thana / Police Station:</strong> <?php echo htmlspecialchars($sub->permanent_thana ?: 'N/A'); ?><br>
                            <strong>District:</strong> <?php echo htmlspecialchars($sub->permanent_district ?: 'N/A'); ?> &bull; 
                            <strong>Postal Code:</strong> <?php echo htmlspecialchars($sub->permanent_postcode ?: 'N/A'); ?>
                        </p>
                    </div>
                </div>

                <!-- Audit Log -->
                <div class="kyc-card">
                    <div class="kyc-card-header">
                        <span><i class="fas fa-history"></i> Verification Audit Log</span>
                    </div>
                    <div class="kyc-info-grid">
                        <div class="kyc-info-item">
                            <div class="kyc-info-label">Submission Date & Time</div>
                            <div class="kyc-info-val"><?php echo date('d M Y, h:i A', strtotime($sub->created_at)); ?></div>
                        </div>
                        <div class="kyc-info-item">
                            <div class="kyc-info-label">Last Reviewed By</div>
                            <div class="kyc-info-val">
                                <?php if (!empty($sub->reviewed_by)): ?>
                                    <strong><?php echo htmlspecialchars($sub->reviewed_by); ?></strong>
                                <?php else: ?>
                                    <span class="text-muted">Pending initial review</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="kyc-info-item">
                            <div class="kyc-info-label">Last Reviewed At</div>
                            <div class="kyc-info-val">
                                <?php echo !empty($sub->reviewed_at) ? date('d M Y, h:i A', strtotime($sub->reviewed_at)) : 'Never'; ?>
                            </div>
                        </div>
                        <div class="kyc-info-item">
                            <div class="kyc-info-label">Client Account ID</div>
                            <div class="kyc-info-val">
                                <a href="clientssummary.php?userid=<?php echo $sub->userid; ?>" target="_blank" style="color:#0284c7; text-decoration:none; font-weight:700;">
                                    <i class="fas fa-external-link-alt mr-1"></i> WHMCS Client #<?php echo $sub->userid; ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php if (!empty($sub->admin_notes)): ?>
                        <div style="margin-top: 14px; background: #fffbeb; border: 1px solid #fef3c7; padding: 12px 16px; border-radius: 8px;">
                            <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #b45309; margin-bottom: 4px;">
                                <i class="fas fa-comment-alt mr-1"></i> Current Decision Notes
                            </div>
                            <div style="font-size: 13.5px; color: #92400e;"><?php echo nl2br(htmlspecialchars($sub->admin_notes)); ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Column: Verification Action Form & Document Previews -->
            <div>
                <!-- Verification Action Form Card -->
                <div class="kyc-decision-card">
                    <h5 style="margin: 0 0 16px 0; font-size: 16px; font-weight: 800; color: #005f59; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-user-check"></i> Verification Decision
                    </h5>
                    <form method="post" action="<?php echo $moduleLink; ?>&act=view&id=<?php echo $sub->id; ?>">
                        <?php echo generate_token('form'); ?>
                        <input type="hidden" name="submission_id" value="<?php echo $sub->id; ?>" />

                        <div class="form-group" style="margin-bottom: 16px;">
                            <label style="font-weight: 700; font-size: 13px; color: #334155;">Verification Status:</label>
                            <select name="status" id="statusSelect" class="form-control" style="height: 44px; border-radius: 8px; font-weight: 700; font-size: 14px; border: 1px solid #cbd5e1;">
                                <option value="Pending" <?php echo $sub->status === 'Pending' ? 'selected' : ''; ?>>⏳ Pending Review</option>
                                <option value="Approved" <?php echo $sub->status === 'Approved' ? 'selected' : ''; ?>>✅ Approved</option>
                                <option value="Rejected" <?php echo $sub->status === 'Rejected' ? 'selected' : ''; ?>>❌ Rejected</option>
                            </select>
                        </div>

                        <div class="form-group" style="margin-bottom: 8px;">
                            <label style="font-weight: 700; font-size: 13px; color: #334155;">Review Notes / Rejection Reason:</label>
                            <textarea name="admin_notes" id="adminNotes" class="form-control" rows="4" placeholder="Enter notes or reason visible to client..." style="border-radius: 8px; font-size: 13px; border: 1px solid #cbd5e1;"><?php echo htmlspecialchars($sub->admin_notes ?? ''); ?></textarea>
                        </div>

                        <!-- Quick Pre-filled Note Chips -->
                        <div class="kyc-preset-chips">
                            <span class="kyc-preset-chip" onclick="setKycPresetSingle('Approved', 'All submitted documents and information successfully verified.');">
                                <i class="fas fa-check-double text-success"></i> All Verified
                            </span>
                            <span class="kyc-preset-chip" onclick="setKycPresetSingle('Rejected', 'NID / Document copy is blurry or unreadable. Please re-upload clear photos.');">
                                <i class="fas fa-exclamation text-danger"></i> Blurry NID
                            </span>
                            <span class="kyc-preset-chip" onclick="setKycPresetSingle('Rejected', 'Information provided does not match NID details.');">
                                <i class="fas fa-user-times text-danger"></i> Details Mismatch
                            </span>
                            <span class="kyc-preset-chip" onclick="setKycPresetSingle('Rejected', 'Applicant photo must be a clear portrait of yourself.');">
                                <i class="fas fa-camera text-danger"></i> Photo Unclear
                            </span>
                        </div>

                        <button type="submit" name="save_status" value="1" class="btn btn-block" style="background:#005f59; border-color:#005f59; color:#fff; font-weight:700; font-size:14px; padding:12px; border-radius:8px; box-shadow: 0 4px 12px rgba(0,95,89,0.25);">
                            <i class="fas fa-save mr-1"></i> Save Verification Status
                        </button>
                    </form>
                </div>

                <!-- Uploaded Documents Gallery Card -->
                <div class="kyc-card">
                    <div class="kyc-card-header">
                        <span><i class="fas fa-images"></i> Uploaded Documents</span>
                        <span class="text-muted" style="font-size: 12px;">Click to view full preview</span>
                    </div>

                    <!-- Doc Front -->
                    <?php if (!empty($sub->doc_front)): ?>
                        <div class="kyc-doc-card">
                            <div class="kyc-doc-card-title">
                                <span><i class="fas fa-id-card text-info mr-1"></i> Document Front</span>
                                <span class="badge badge-default" style="font-size: 11px;">Primary ID</span>
                            </div>
                            <div class="kyc-doc-preview-wrap" onclick="openKycLightbox('<?php echo kyc_get_doc_url($sub->id, 'doc_front'); ?>', 'Document Front - #<?php echo $sub->id; ?>');">
                                <img src="<?php echo kyc_get_doc_url($sub->id, 'doc_front'); ?>" alt="Doc Front" onerror="this.onerror=null; this.parentNode.innerHTML='<div style=\'color:#94a3b8; text-align:center;\'><i class=\'fas fa-file-image fa-3x\'></i><p style=\'margin-top:8px; font-size:12px;\'>Click to view document</p></div>';" />
                                <div class="kyc-doc-preview-overlay">
                                    <i class="fas fa-search-plus"></i> Click to Zoom
                                </div>
                            </div>
                            <div class="kyc-doc-actions">
                                <button type="button" class="btn btn-default" onclick="openKycLightbox('<?php echo kyc_get_doc_url($sub->id, 'doc_front'); ?>', 'Document Front');">
                                    <i class="fas fa-search-plus mr-1"></i> Zoom
                                </button>
                                <a href="<?php echo kyc_get_doc_url($sub->id, 'doc_front'); ?>" target="_blank" class="btn btn-default">
                                    <i class="fas fa-external-link-alt mr-1"></i> New Tab
                                </a>
                                <a href="<?php echo kyc_get_doc_url($sub->id, 'doc_front', true); ?>" download class="btn btn-default">
                                    <i class="fas fa-download mr-1"></i> Download
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Doc Back -->
                    <?php if (!empty($sub->doc_back)): ?>
                        <div class="kyc-doc-card">
                            <div class="kyc-doc-card-title">
                                <span><i class="fas fa-id-card text-info mr-1"></i> Document Back</span>
                                <span class="badge badge-default" style="font-size: 11px;">Primary ID</span>
                            </div>
                            <div class="kyc-doc-preview-wrap" onclick="openKycLightbox('<?php echo kyc_get_doc_url($sub->id, 'doc_back'); ?>', 'Document Back - #<?php echo $sub->id; ?>');">
                                <img src="<?php echo kyc_get_doc_url($sub->id, 'doc_back'); ?>" alt="Doc Back" onerror="this.onerror=null; this.parentNode.innerHTML='<div style=\'color:#94a3b8; text-align:center;\'><i class=\'fas fa-file-image fa-3x\'></i><p style=\'margin-top:8px; font-size:12px;\'>Click to view document</p></div>';" />
                                <div class="kyc-doc-preview-overlay">
                                    <i class="fas fa-search-plus"></i> Click to Zoom
                                </div>
                            </div>
                            <div class="kyc-doc-actions">
                                <button type="button" class="btn btn-default" onclick="openKycLightbox('<?php echo kyc_get_doc_url($sub->id, 'doc_back'); ?>', 'Document Back');">
                                    <i class="fas fa-search-plus mr-1"></i> Zoom
                                </button>
                                <a href="<?php echo kyc_get_doc_url($sub->id, 'doc_back'); ?>" target="_blank" class="btn btn-default">
                                    <i class="fas fa-external-link-alt mr-1"></i> New Tab
                                </a>
                                <a href="<?php echo kyc_get_doc_url($sub->id, 'doc_back', true); ?>" download class="btn btn-default">
                                    <i class="fas fa-download mr-1"></i> Download
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Applicant Photo -->
                    <?php if (!empty($sub->applicant_photo)): ?>
                        <div class="kyc-doc-card">
                            <div class="kyc-doc-card-title">
                                <span><i class="fas fa-user text-success mr-1"></i> Applicant Portrait Photo</span>
                                <span class="badge badge-success" style="font-size: 11px;">Live Photo</span>
                            </div>
                            <div class="kyc-doc-preview-wrap" onclick="openKycLightbox('<?php echo kyc_get_doc_url($sub->id, 'applicant_photo'); ?>', 'Applicant Photo - #<?php echo $sub->id; ?>');">
                                <img src="<?php echo kyc_get_doc_url($sub->id, 'applicant_photo'); ?>" alt="Photo" onerror="this.onerror=null; this.parentNode.innerHTML='<div style=\'color:#94a3b8; text-align:center;\'><i class=\'fas fa-user-circle fa-3x\'></i><p style=\'margin-top:8px; font-size:12px;\'>Click to view photo</p></div>';" />
                                <div class="kyc-doc-preview-overlay">
                                    <i class="fas fa-search-plus"></i> Click to Zoom
                                </div>
                            </div>
                            <div class="kyc-doc-actions">
                                <button type="button" class="btn btn-default" onclick="openKycLightbox('<?php echo kyc_get_doc_url($sub->id, 'applicant_photo'); ?>', 'Applicant Photo');">
                                    <i class="fas fa-search-plus mr-1"></i> Zoom
                                </button>
                                <a href="<?php echo kyc_get_doc_url($sub->id, 'applicant_photo'); ?>" target="_blank" class="btn btn-default">
                                    <i class="fas fa-external-link-alt mr-1"></i> New Tab
                                </a>
                                <a href="<?php echo kyc_get_doc_url($sub->id, 'applicant_photo', true); ?>" download class="btn btn-default">
                                    <i class="fas fa-download mr-1"></i> Download
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Trade License -->
                    <?php if (!empty($sub->doc_trade_license)): ?>
                        <div class="kyc-doc-card">
                            <div class="kyc-doc-card-title">
                                <span><i class="fas fa-file-contract text-warning mr-1"></i> Trade License Document</span>
                                <span class="badge badge-warning" style="font-size: 11px;">Business</span>
                            </div>
                            <div class="kyc-doc-preview-wrap" onclick="window.open('<?php echo kyc_get_doc_url($sub->id, 'doc_trade_license'); ?>', '_blank');">
                                <div style="padding: 20px; text-align: center; color: #cbd5e1;">
                                    <i class="fas fa-file-invoice text-warning fa-4x"></i>
                                    <div style="font-size: 13px; font-weight: 700; color: #f8fafc; margin-top: 10px;">Commercial Registration</div>
                                    <div style="font-size: 11px; color: #94a3b8; margin-top: 4px;">Click to view business document</div>
                                </div>
                            </div>
                            <div class="kyc-doc-actions">
                                <a href="<?php echo kyc_get_doc_url($sub->id, 'doc_trade_license'); ?>" target="_blank" class="btn btn-default">
                                    <i class="fas fa-external-link-alt mr-1"></i> Open Document
                                </a>
                                <a href="<?php echo kyc_get_doc_url($sub->id, 'doc_trade_license', true); ?>" download class="btn btn-default">
                                    <i class="fas fa-download mr-1"></i> Download
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (empty($sub->doc_front) && empty($sub->doc_back) && empty($sub->applicant_photo) && empty($sub->doc_trade_license)): ?>
                        <div style="text-align: center; padding: 30px; color: #94a3b8;">
                            <i class="fas fa-folder-open fa-3x mb-2"></i>
                            <p style="margin: 0; font-size: 13px;">No documents attached to this submission.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Global Lightbox Zoom Modal -->
        <div class="modal fade" id="kycLightboxModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="kycLightboxTitle" style="font-weight: 700; font-size: 15px; color:#fff;">Document Preview</h4>
                        <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:0.8;">&times;</button>
                    </div>
                    <div class="modal-body">
                        <img id="kycLightboxImg" src="" alt="Document Preview" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openKycLightbox(imgUrl, title) {
            document.getElementById('kycLightboxImg').src = imgUrl;
            document.getElementById('kycLightboxTitle').innerText = title || 'Document Preview';
            jQuery('#kycLightboxModal').modal('show');
        }

        function setKycPresetSingle(status, note) {
            var select = document.getElementById('statusSelect');
            var textarea = document.getElementById('adminNotes');
            if (select) select.value = status;
            if (textarea) textarea.value = note;
        }
    </script>
    <?php
}

