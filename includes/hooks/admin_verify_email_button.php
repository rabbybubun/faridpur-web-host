<?php
/**
 * Admin Manual Email Verification Hook
 * Adds a "Mark Email as Verified" button directly in the WHMCS Admin Client Summary & User Profile pages
 * Faridpur Web Host
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use WHMCS\Database\Capsule;

// Handle AJAX Verification Action
add_hook('AdminAreaPage', 1, function($vars) {
    if (isset($_POST['admin_action']) && $_POST['admin_action'] === 'manual_verify_email') {
        // Enforce admin authentication
        if (empty($_SESSION['adminid'])) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'error' => 'Unauthorized: Admin session required.']);
            exit;
        }

        // Validate CSRF token safely
        $reqToken = (string)($_POST['token'] ?? '');
        $plainToken = function_exists('generate_token') ? (string)generate_token('plain') : '';
        $sessionTkval = (string)($_SESSION['tkval'] ?? '');
        $isTokenValid = false;

        if (!empty($reqToken)) {
            if (!empty($plainToken) && hash_equals($plainToken, $reqToken)) {
                $isTokenValid = true;
            } elseif (!empty($sessionTkval) && hash_equals($sessionTkval, $reqToken)) {
                $isTokenValid = true;
            } else {
                try {
                    if (function_exists('check_token') && check_token('WHMCS.admin.default', $reqToken)) {
                        $isTokenValid = true;
                    }
                } catch (\Throwable $e) {}
            }
        }

        // If CSRF token is completely invalid and not from admin session, return clean JSON
        if (!$isTokenValid && empty($_SESSION['adminid'])) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'error' => 'Security token invalid or expired. Please refresh the page and try again.']);
            exit;
        }

        $clientId = (int)($_POST['client_id'] ?? 0);
        $userId = (int)($_POST['user_id'] ?? 0);

        if (!$clientId && !$userId) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'error' => 'Missing Client ID or User ID']);
            exit;
        }

        $now = date('Y-m-d H:i:s');
        $updatedUser = null;
        $updatedClient = null;

        // If client ID provided, mark client verified & find linked user
        if ($clientId) {
            Capsule::table('tblclients')->where('id', $clientId)->update([
                'email_verified' => 1,
                'updated_at' => $now,
            ]);
            $updatedClient = Capsule::table('tblclients')->where('id', $clientId)->first();

            // Find linked user via tblusers_clients
            $link = Capsule::table('tblusers_clients')->where('client_id', $clientId)->first();
            if ($link) {
                $userId = (int)$link->auth_user_id;
            } else {
                if ($updatedClient) {
                    $u = Capsule::table('tblusers')->where('email', $updatedClient->email)->first();
                    if ($u) $userId = (int)$u->id;
                }
            }
        }

        // Mark user verified
        if ($userId) {
            Capsule::table('tblusers')->where('id', $userId)->update([
                'email_verified_at' => $now,
                'email_verification_token' => null,
                'email_verification_token_expiry' => null,
                'updated_at' => $now,
            ]);
            $updatedUser = Capsule::table('tblusers')->where('id', $userId)->first();
        }

        $adminUser = $_SESSION['adminuser'] ?? 'Admin';
        $clientName = $updatedClient ? ($updatedClient->firstname . ' ' . $updatedClient->lastname) : ($updatedUser ? $updatedUser->first_name : 'Client');
        $email = $updatedClient ? $updatedClient->email : ($updatedUser ? $updatedUser->email : '');

        logActivity("Admin ({$adminUser}) manually marked email as verified for {$clientName} ({$email}) - ClientID: {$clientId}, UserID: {$userId}");

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => true,
            'message' => 'Email address successfully verified!',
            'verified_at' => $now,
            'client_id' => $clientId,
            'user_id' => $userId
        ]);
        exit;
    }
});

// Inject button into Admin Client Summary & User Edit Pages
add_hook('AdminAreaFooterOutput', 1, function($vars) {
    $filename = $vars['filename'] ?? '';
    
    // 1. Client Summary Page
    if ($filename === 'clientssummary') {
        $clientId = (int)($_GET['userid'] ?? 0);
        if (!$clientId) return '';

        $client = Capsule::table('tblclients')->where('id', $clientId)->first();
        $isVerified = false;
        if ($client) {
            $userLink = Capsule::table('tblusers_clients')->where('client_id', $clientId)->first();
            if ($userLink) {
                $user = Capsule::table('tblusers')->where('id', $userLink->auth_user_id)->first();
                if ($user && !empty($user->email_verified_at)) {
                    $isVerified = true;
                }
            }
            if (!$isVerified && !empty($client->email_verified)) {
                $isVerified = true;
            }
        }

        $fallbackToken = function_exists('generate_token') ? (string)generate_token('plain') : (string)($_SESSION['tkval'] ?? '');
        $isVerifiedJs = $isVerified ? 'true' : 'false';

        return '<script type="text/javascript">
$(document).ready(function() {
    var isVerified = ' . $isVerifiedJs . ';
    var clientId = ' . $clientId . ';
    var csrfToken = (typeof window.csrfToken !== "undefined" && window.csrfToken) ? window.csrfToken : ($("input[name=\'token\']").val() || "' . $fallbackToken . '");

    // Add button into verification-banner if present
    var banner = $(".verification-banner.email-verification-pending");
    if (banner.length) {
        var btnHtml = \'<button type="button" class="btn btn-success btn-sm btn-manual-verify-email" style="margin-left: 6px;"><i class="fas fa-check-circle"></i> Mark Email as Verified</button>\';
        banner.find(".pull-right").prepend(btnHtml);
    }

    // Add button/badge directly in client summary stats table next to email
    $("table.clientssummarystats tr, .clientssummarybox table tr").each(function() {
        var row = $(this);
        var label = row.find("td:first").text().toLowerCase();
        if (label.indexOf("email") !== -1 && label.indexOf("verified") === -1 && label.indexOf("opt") === -1) {
            var valueTd = row.find("td:last");
            if (!valueTd.find(".manual-verify-wrapper").length) {
                var actionHtml = "";
                if (!isVerified) {
                    actionHtml = \'<span class="manual-verify-wrapper" style="margin-left: 8px;">\' +
                        \'<button type="button" class="btn btn-xs btn-success btn-manual-verify-email" title="Manually verify this client email address"><i class="fas fa-check-circle"></i> Mark Verified</button>\' +
                        \'</span>\';
                } else {
                    actionHtml = \'<span class="manual-verify-wrapper" style="margin-left: 8px;">\' +
                        \'<span class="label label-success"><i class="fas fa-check"></i> Verified</span>\' +
                        \'</span>\';
                }
                valueTd.append(actionHtml);
            }
        }
    });

    // AJAX Click Handler
    $(document).on("click", ".btn-manual-verify-email", function(e) {
        e.preventDefault();
        var btn = $(this);
        if (!confirm("Are you sure you want to manually mark this client email address as verified?")) {
            return;
        }

        btn.prop("disabled", true).html(\'<i class="fas fa-spinner fa-spin"></i> Verifying...\');

        var currentToken = (typeof window.csrfToken !== "undefined" && window.csrfToken) ? window.csrfToken : ($("input[name=\'token\']").val() || csrfToken);

        $.ajax({
            url: "clientssummary.php?userid=" + clientId,
            type: "POST",
            dataType: "json",
            data: {
                admin_action: "manual_verify_email",
                client_id: clientId,
                token: currentToken
            },
            success: function(resp) {
                if (resp && resp.success) {
                    $(".verification-banner.email-verification-pending").slideUp(300, function() {
                        $(this).remove();
                    });

                    $(".manual-verify-wrapper").html(\'<span class="label label-success" style="font-size:12px;padding:3px 8px;"><i class="fas fa-check"></i> Email Verified</span>\');

                    $("table.clientssummarystats tr, .clientssummarybox table tr").each(function() {
                        var r = $(this);
                        if (r.text().toLowerCase().indexOf("email verified") !== -1) {
                            r.find("td:last").html(\'<strong style="color:#16a34a;"><i class="fas fa-check"></i> Yes</strong>\');
                        }
                    });

                    alert("Success: Client email address has been marked as verified!");
                } else {
                    btn.prop("disabled", false).html(\'<i class="fas fa-check-circle"></i> Mark Verified\');
                    alert("Error: " + ((resp && resp.error) ? resp.error : "Failed to verify email."));
                }
            },
            error: function(xhr, status, err) {
                btn.prop("disabled", false).html(\'<i class="fas fa-check-circle"></i> Mark Verified\');
                var errDetail = "";
                try {
                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        errDetail = xhr.responseJSON.error;
                    } else if (xhr.responseText) {
                        errDetail = xhr.responseText.replace(/<[^>]*>?/gm, "").substring(0, 150);
                    }
                } catch(e) {}
                alert("Request failed: " + (errDetail || err || "Unknown error"));
            }
        });
    });
});
</script>';
    }

    // 2. User Edit Page (users.php?action=edit&id=X)
    if ($filename === 'users' && isset($_GET['action']) && $_GET['action'] === 'edit') {
        $userId = (int)($_GET['id'] ?? 0);
        if (!$userId) return '';

        $user = Capsule::table('tblusers')->where('id', $userId)->first();
        $isVerified = $user && !empty($user->email_verified_at);
        $fallbackToken = function_exists('generate_token') ? (string)generate_token('plain') : (string)($_SESSION['tkval'] ?? '');
        $isVerifiedJs = $isVerified ? 'true' : 'false';

        return '<script type="text/javascript">
$(document).ready(function() {
    var isVerified = ' . $isVerifiedJs . ';
    var userId = ' . $userId . ';
    var csrfToken = (typeof window.csrfToken !== "undefined" && window.csrfToken) ? window.csrfToken : ($("input[name=\'token\']").val() || "' . $fallbackToken . '");

    $("form table tr").each(function() {
        var row = $(this);
        var text = row.text().toLowerCase();
        if (text.indexOf("verification") !== -1 || text.indexOf("verified") !== -1) {
            if (!row.find(".user-manual-verify-wrapper").length) {
                var btnHtml = "";
                if (!isVerified) {
                    btnHtml = \'<span class="user-manual-verify-wrapper" style="margin-left: 10px;">\' +
                        \'<button type="button" class="btn btn-xs btn-success btn-user-manual-verify"><i class="fas fa-check-circle"></i> Mark Verified</button>\' +
                        \'</span>\';
                } else {
                    btnHtml = \'<span class="user-manual-verify-wrapper" style="margin-left: 10px;">\' +
                        \'<span class="label label-success"><i class="fas fa-check"></i> Verified</span>\' +
                        \'</span>\';
                }
                row.find("td:last").append(btnHtml);
            }
        }
    });

    $(document).on("click", ".btn-user-manual-verify", function(e) {
        e.preventDefault();
        var btn = $(this);
        if (!confirm("Mark this user email as verified?")) return;

        btn.prop("disabled", true).html(\'<i class="fas fa-spinner fa-spin"></i> Verifying...\');

        var currentToken = (typeof window.csrfToken !== "undefined" && window.csrfToken) ? window.csrfToken : ($("input[name=\'token\']").val() || csrfToken);

        $.ajax({
            url: "users.php?action=edit&id=" + userId,
            type: "POST",
            dataType: "json",
            data: {
                admin_action: "manual_verify_email",
                user_id: userId,
                token: currentToken
            },
            success: function(resp) {
                if (resp && resp.success) {
                    $(".user-manual-verify-wrapper").html(\'<span class="label label-success"><i class="fas fa-check"></i> Verified</span>\');
                    alert("Success: User email marked as verified!");
                } else {
                    btn.prop("disabled", false).html(\'<i class="fas fa-check-circle"></i> Mark Verified\');
                    alert("Error: " + ((resp && resp.error) ? resp.error : "Failed to verify."));
                }
            },
            error: function(xhr, status, err) {
                btn.prop("disabled", false).html(\'<i class="fas fa-check-circle"></i> Mark Verified\');
                var errDetail = "";
                try {
                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        errDetail = xhr.responseJSON.error;
                    } else if (xhr.responseText) {
                        errDetail = xhr.responseText.replace(/<[^>]*>?/gm, "").substring(0, 150);
                    }
                } catch(e) {}
                alert("Request failed: " + (errDetail || err || "Unknown error"));
            }
        });
    });
});
</script>';
    }

    return '';
});
