<?php
/**
 * Faridpur Web Host - Domains Reseller Management Addon
 * Fully supports Reseller Groups & Single Reseller Custom Pricing
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use WHMCS\Database\Capsule;

function DomainsReseller_config() {
    return [
        'name' => 'Domains Reseller Management',
        'description' => 'Comprehensive management module for domain resellers, API credentials, tiered group pricing, single reseller custom pricing, and audit logs.',
        'version' => '2.1.0',
        'author' => 'Faridpur Web Host Team',
        'fields' => [
            'api_endpoint' => [
                'FriendlyName' => 'API Base Endpoint URL',
                'Type' => 'text',
                'Size' => '60',
                'Default' => 'https://faridpurwebhost.com/modules/addons/DomainsReseller/api/',
                'Description' => 'The absolute public endpoint where remote WHMCS registrar modules connect.'
            ]
        ]
    ];
}

function DomainsReseller_activate() {
    try {
        if (!Capsule::schema()->hasTable('mod_domainsreseller_clients')) {
            Capsule::schema()->create('mod_domainsreseller_clients', function ($table) {
                $table->increments('id');
                $table->integer('client_id')->unique();
                $table->integer('group_id')->default(0);
                $table->string('api_key', 64)->nullable();
                $table->text('allowed_ips')->nullable();
                $table->string('status', 20)->default('pending');
                $table->tinyInteger('setup_fee_paid')->default(0);
                $table->integer('invoice_id')->nullable();
                $table->timestamps();
            });
        }

        if (!Capsule::schema()->hasTable('mod_domainsreseller_groups')) {
            Capsule::schema()->create('mod_domainsreseller_groups', function ($table) {
                $table->increments('id');
                $table->string('name', 100);
                $table->string('description', 255)->nullable();
                $table->decimal('discount_percent', 5, 2)->default(0.00);
                $table->timestamps();
            });
        }

        if (!Capsule::schema()->hasTable('mod_domainsreseller_pricing')) {
            Capsule::schema()->create('mod_domainsreseller_pricing', function ($table) {
                $table->increments('id');
                $table->string('extension', 30);
                $table->integer('currency_id');
                $table->integer('group_id')->default(0);
                $table->integer('client_id')->default(0);
                $table->decimal('register', 10, 2)->default(0.00);
                $table->decimal('renew', 10, 2)->default(0.00);
                $table->decimal('transfer', 10, 2)->default(0.00);
                $table->timestamps();
                $table->index(['extension', 'currency_id', 'group_id', 'client_id'], 'idx_reseller_scope');
            });
        }

        if (!Capsule::schema()->hasTable('mod_domainsreseller_logs')) {
            Capsule::schema()->create('mod_domainsreseller_logs', function ($table) {
                $table->increments('id');
                $table->integer('client_id')->nullable();
                $table->string('action', 100);
                $table->string('domain', 255)->nullable();
                $table->string('ip_address', 50);
                $table->mediumText('request_payload')->nullable();
                $table->mediumText('response_payload')->nullable();
                $table->integer('status_code')->default(200);
                $table->timestamp('created_at')->useCurrent();
            });
        }

        if (!Capsule::schema()->hasTable('mod_domainsreseller_assigned_domains')) {
            Capsule::schema()->create('mod_domainsreseller_assigned_domains', function ($table) {
                $table->increments('id');
                $table->integer('client_id');
                $table->integer('domain_id');
                $table->string('domain', 255);
                $table->timestamp('assigned_at')->useCurrent();
            });
        }

        return ['status' => 'success', 'description' => 'Domains Reseller Module activated with Group & Custom Pricing system.'];
    } catch (\Exception $e) {
        return ['status' => 'error', 'description' => 'Activation error: ' . $e->getMessage()];
    }
}

function DomainsReseller_deactivate() {
    return ['status' => 'success', 'description' => 'Domains Reseller Addon deactivated. Database tables preserved.'];
}

/**
 * Admin Area Interface
 */
function DomainsReseller_output($vars) {
    $modulelink = $vars['modulelink'];
    $tab = isset($_GET['tab']) ? $_GET['tab'] : 'resellers';

    // Pricing Scope: 'default', 'group', 'client'
    $scope = isset($_GET['scope']) ? $_GET['scope'] : 'default';
    $scopeId = isset($_GET['scope_id']) ? (int)$_GET['scope_id'] : 0;
    if ($scope === 'group' && $scopeId <= 0) $scope = 'default';
    if ($scope === 'client' && $scopeId <= 0) $scope = 'default';

    $message = '';

    // ==========================================
    // ACTION HANDLERS
    // ==========================================

    // 1. Save Pricing
    if (isset($_POST['save_pricing']) && isset($_POST['pricing']) && is_array($_POST['pricing'])) {
        $countUpdated = 0;
        foreach ($_POST['pricing'] as $id => $p) {
            Capsule::table('mod_domainsreseller_pricing')->where('id', (int)$id)->update([
                'register' => (float)$p['register'],
                'renew' => (float)$p['renew'],
                'transfer' => (float)$p['transfer'],
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            $countUpdated++;
        }
        $message = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Successfully saved ' . $countUpdated . ' domain prices for this scope!</div>';
    }

    // 2. Copy Default Pricing to Group or Single Reseller
    if (isset($_POST['copy_default_pricing'])) {
        $targetGroupId = ($scope === 'group') ? $scopeId : 0;
        $targetClientId = ($scope === 'client') ? $scopeId : 0;

        if ($targetGroupId > 0 || $targetClientId > 0) {
            $defaults = Capsule::table('mod_domainsreseller_pricing')
                ->where('group_id', 0)
                ->where('client_id', 0)
                ->get();

            $copied = 0;
            foreach ($defaults as $d) {
                Capsule::table('mod_domainsreseller_pricing')->updateOrInsert(
                    [
                        'extension' => $d->extension,
                        'currency_id' => $d->currency_id,
                        'group_id' => $targetGroupId,
                        'client_id' => $targetClientId
                    ],
                    [
                        'register' => $d->register,
                        'renew' => $d->renew,
                        'transfer' => $d->transfer,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    ]
                );
                $copied++;
            }
            $message = '<div class="alert alert-success"><i class="fas fa-copy"></i> Successfully created ' . $copied . ' price entries copied from Default Pricing! You can now adjust them freely.</div>';
        }
    }

    // 3. Reset Custom Pricing (revert to inheriting Default Pricing)
    if (isset($_POST['reset_custom_pricing'])) {
        $targetGroupId = ($scope === 'group') ? $scopeId : 0;
        $targetClientId = ($scope === 'client') ? $scopeId : 0;

        if ($targetGroupId > 0 || $targetClientId > 0) {
            $deleted = Capsule::table('mod_domainsreseller_pricing')
                ->where('group_id', $targetGroupId)
                ->where('client_id', $targetClientId)
                ->delete();

            $message = '<div class="alert alert-info"><i class="fas fa-trash"></i> Reset complete: removed ' . $deleted . ' custom price overrides. This scope is now inheriting Default Pricing.</div>';
        }
    }

    // 4. Create Group
    if (isset($_POST['create_group'])) {
        $name = trim($_POST['group_name'] ?? '');
        $desc = trim($_POST['group_description'] ?? '');
        if (!empty($name)) {
            $newGid = Capsule::table('mod_domainsreseller_groups')->insertGetId([
                'name' => $name,
                'description' => $desc,
                'discount_percent' => 0.00,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            $message = '<div class="alert alert-success"><i class="fas fa-check"></i> Reseller Group <strong>' . htmlspecialchars($name) . '</strong> created successfully!</div>';
        } else {
            $message = '<div class="alert alert-danger">Group name is required.</div>';
        }
    }

    // 5. Edit Group
    if (isset($_POST['edit_group'])) {
        $gid = (int)($_POST['group_id'] ?? 0);
        $name = trim($_POST['group_name'] ?? '');
        $desc = trim($_POST['group_description'] ?? '');
        if ($gid > 0 && !empty($name)) {
            Capsule::table('mod_domainsreseller_groups')->where('id', $gid)->update([
                'name' => $name,
                'description' => $desc,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            $message = '<div class="alert alert-success">Group details updated successfully!</div>';
        }
    }

    // 6. Delete Group
    if (isset($_GET['action']) && $_GET['action'] === 'delete_group' && isset($_GET['group_id'])) {
        $delId = (int)$_GET['group_id'];
        if ($delId > 0) {
            Capsule::table('mod_domainsreseller_groups')->where('id', $delId)->delete();
            Capsule::table('mod_domainsreseller_clients')->where('group_id', $delId)->update(['group_id' => 0]);
            Capsule::table('mod_domainsreseller_pricing')->where('group_id', $delId)->delete();
            $message = '<div class="alert alert-warning"><i class="fas fa-trash"></i> Group deleted. Members have been reassigned to Default (No Group) and custom group pricing removed.</div>';
        }
    }

    // 7. Assign Reseller Group
    if (isset($_POST['assign_reseller_group'])) {
        $resId = (int)($_POST['reseller_id'] ?? 0);
        $newGid = (int)($_POST['group_id'] ?? 0);
        if ($resId > 0) {
            Capsule::table('mod_domainsreseller_clients')->where('id', $resId)->update([
                'group_id' => $newGid,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            $message = '<div class="alert alert-success">Reseller group assignment updated successfully!</div>';
        }
    }

    // 8. Activate / Suspend / Regen Key
    if (isset($_GET['action']) && isset($_GET['id'])) {
        $resId = (int)$_GET['id'];
        if ($_GET['action'] === 'activate') {
            $key = strtoupper(substr(bin2hex(random_bytes(16)), 0, 32));
            Capsule::table('mod_domainsreseller_clients')->where('id', $resId)->update([
                'status' => 'active',
                'setup_fee_paid' => 1,
                'api_key' => Capsule::raw("IF(api_key IS NULL OR api_key = '', '$key', api_key)"),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            $message = '<div class="alert alert-success">Reseller account activated successfully!</div>';
        } elseif ($_GET['action'] === 'suspend') {
            Capsule::table('mod_domainsreseller_clients')->where('id', $resId)->update([
                'status' => 'suspended',
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            $message = '<div class="alert alert-warning">Reseller account suspended!</div>';
        } elseif ($_GET['action'] === 'regen_key') {
            $key = strtoupper(substr(bin2hex(random_bytes(16)), 0, 32));
            Capsule::table('mod_domainsreseller_clients')->where('id', $resId)->update([
                'api_key' => $key,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            $message = '<div class="alert alert-info">New API key generated: <code>' . $key . '</code></div>';
        }
    }

    // ==========================================
    // TOP NAVIGATION HEADER & TABS
    // ==========================================
    $allGroups = Capsule::table('mod_domainsreseller_groups')->orderBy('name', 'asc')->get();
    $allResellersList = Capsule::table('mod_domainsreseller_clients')
        ->join('tblclients', 'mod_domainsreseller_clients.client_id', '=', 'tblclients.id')
        ->select('mod_domainsreseller_clients.id as res_id', 'mod_domainsreseller_clients.client_id', 'mod_domainsreseller_clients.group_id', 'tblclients.firstname', 'tblclients.lastname', 'tblclients.email')
        ->orderBy('tblclients.firstname', 'asc')
        ->get();

    echo '<h2><i class="fas fa-globe"></i> Domains Reseller Management</h2>';
    echo $message;
    echo '<div style="margin-bottom: 20px;">
        <ul class="nav nav-tabs">
            <li class="' . ($tab === 'resellers' ? 'active' : '') . '"><a href="' . $modulelink . '&tab=resellers"><i class="fas fa-users"></i> Resellers</a></li>
            <li class="' . ($tab === 'groups' ? 'active' : '') . '"><a href="' . $modulelink . '&tab=groups"><i class="fas fa-layer-group"></i> Reseller Groups (' . $allGroups->count() . ')</a></li>
            <li class="' . ($tab === 'pricing' ? 'active' : '') . '"><a href="' . $modulelink . '&tab=pricing"><i class="fas fa-tags"></i> Reseller Pricing</a></li>
            <li class="' . ($tab === 'logs' ? 'active' : '') . '"><a href="' . $modulelink . '&tab=logs"><i class="fas fa-history"></i> API Activity Logs</a></li>
        </ul>
    </div>';

    // ==========================================
    // TAB 1: RESELLERS
    // ==========================================
    if ($tab === 'resellers') {
        $resellers = Capsule::table('mod_domainsreseller_clients')
            ->join('tblclients', 'mod_domainsreseller_clients.client_id', '=', 'tblclients.id')
            ->leftJoin('mod_domainsreseller_groups', 'mod_domainsreseller_clients.group_id', '=', 'mod_domainsreseller_groups.id')
            ->select('mod_domainsreseller_clients.*', 'tblclients.firstname', 'tblclients.lastname', 'tblclients.email', 'tblclients.credit', 'mod_domainsreseller_groups.name as group_name')
            ->get();

        echo '<div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr style="background:#f1f5f9;">
                        <th>Client</th>
                        <th>Email</th>
                        <th>Reseller Group</th>
                        <th>Credit Balance</th>
                        <th>API Key</th>
                        <th>Allowed IPs</th>
                        <th>Status</th>
                        <th>Setup Fee</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>';

        if ($resellers->isEmpty()) {
            echo '<tr><td colspan="9" class="text-center">No reseller accounts registered yet.</td></tr>';
        } else {
            foreach ($resellers as $r) {
                $statusBadge = $r->status === 'active' ? '<span class="label label-success">Active</span>' : ($r->status === 'pending' ? '<span class="label label-warning">Pending</span>' : '<span class="label label-danger">Suspended</span>');
                $feeBadge = $r->setup_fee_paid ? '<span class="label label-success">Paid (500 TK)</span>' : '<span class="label label-default">Unpaid</span>';
                $keyDisplay = $r->api_key ? '<code>' . substr($r->api_key, 0, 10) . '...</code>' : '<em>None</em>';

                // Check if this reseller has individual custom pricing
                $customCount = Capsule::table('mod_domainsreseller_pricing')->where('client_id', $r->client_id)->count();
                $customBadge = $customCount > 0 ? '<span class="label label-info" style="margin-left:4px;" title="' . $customCount . ' Custom Prices">Custom Rates (' . $customCount . ')</span>' : '';

                // Group selector form
                $groupOptions = '<option value="0"' . ($r->group_id == 0 ? ' selected' : '') . '>Default (No Group)</option>';
                foreach ($allGroups as $g) {
                    $selected = ($r->group_id == $g->id) ? ' selected' : '';
                    $groupOptions .= '<option value="' . $g->id . '"' . $selected . '>' . htmlspecialchars($g->name) . '</option>';
                }

                $groupHtml = '<form method="post" action="' . $modulelink . '&tab=resellers" style="display:inline-flex; align-items:center; gap:4px;">
                    <input type="hidden" name="assign_reseller_group" value="1">
                    <input type="hidden" name="reseller_id" value="' . $r->id . '">
                    <select name="group_id" class="form-control input-sm" style="width:140px; font-size:12px;" onchange="this.form.submit()">
                        ' . $groupOptions . '
                    </select>
                </form>';

                echo '<tr>
                    <td><strong>' . htmlspecialchars($r->firstname . ' ' . $r->lastname) . '</strong> (ID: ' . $r->client_id . ')</td>
                    <td>' . htmlspecialchars($r->email) . '</td>
                    <td>' . $groupHtml . $customBadge . '</td>
                    <td><strong style="color:#059669;">' . htmlspecialchars($r->credit) . '</strong></td>
                    <td>' . $keyDisplay . '</td>
                    <td>' . htmlspecialchars($r->allowed_ips ?: 'Any (*)') . '</td>
                    <td>' . $statusBadge . '</td>
                    <td>' . $feeBadge . '</td>
                    <td>
                        <a href="' . $modulelink . '&tab=pricing&scope=client&scope_id=' . $r->client_id . '" class="btn btn-xs btn-info" title="Manage Custom Pricing for this specific reseller"><i class="fas fa-coins"></i> Custom Pricing</a>
                        ' . ($r->status !== 'active' ? '<a href="' . $modulelink . '&action=activate&id=' . $r->id . '" class="btn btn-xs btn-success"><i class="fas fa-check"></i> Activate</a> ' : '<a href="' . $modulelink . '&action=suspend&id=' . $r->id . '" class="btn btn-xs btn-warning"><i class="fas fa-ban"></i> Suspend</a> ') . '
                        <a href="' . $modulelink . '&action=regen_key&id=' . $r->id . '" class="btn btn-xs btn-default" title="Regenerate API Key"><i class="fas fa-key"></i> New Key</a>
                    </td>
                </tr>';
            }
        }
        echo '</tbody></table></div>';

    // ==========================================
    // TAB 2: RESELLER GROUPS
    // ==========================================
    } elseif ($tab === 'groups') {
        echo '<div class="row">
            <div class="col-md-4">
                <div class="panel panel-default" style="border:1px solid #cbd5e1; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                    <div class="panel-heading" style="background:#f8fafc; font-weight:700;">
                        <i class="fas fa-plus-circle"></i> Create New Reseller Group
                    </div>
                    <div class="panel-body">
                        <form method="post" action="' . $modulelink . '&tab=groups">
                            <input type="hidden" name="create_group" value="1">
                            <div class="form-group">
                                <label style="font-weight:700; color:#334155;">Group Name:</label>
                                <input type="text" name="group_name" class="form-control" placeholder="e.g. VIP Resellers, Gold Tier" required>
                            </div>
                            <div class="form-group">
                                <label style="font-weight:700; color:#334155;">Description (Optional):</label>
                                <textarea name="group_description" class="form-control" rows="3" placeholder="Brief note about group qualifications or perks"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block" style="background:#059669; border-color:#059669; font-weight:700;">
                                <i class="fas fa-plus"></i> Save Group
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="panel panel-default" style="border:1px solid #cbd5e1; border-radius:8px;">
                    <div class="panel-heading" style="background:#f8fafc; font-weight:700;">
                        <i class="fas fa-layer-group"></i> Active Reseller Groups
                    </div>
                    <div class="panel-body" style="padding:0;">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" style="margin-bottom:0;">
                                <thead>
                                    <tr style="background:#f1f5f9;">
                                        <th>Group Name</th>
                                        <th>Description</th>
                                        <th>Members</th>
                                        <th>Pricing Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>';

        if ($allGroups->isEmpty()) {
            echo '<tr><td colspan="5" class="text-center" style="padding:20px;">No custom reseller groups created yet.</td></tr>';
        } else {
            foreach ($allGroups as $g) {
                $memberCount = Capsule::table('mod_domainsreseller_clients')->where('group_id', $g->id)->count();
                $pricingCount = Capsule::table('mod_domainsreseller_pricing')->where('group_id', $g->id)->where('client_id', 0)->count();
                $pricingStatus = $pricingCount > 0
                    ? '<span class="label label-success"><i class="fas fa-check"></i> ' . $pricingCount . ' Custom Rates</span>'
                    : '<span class="label label-default">Inheriting Default Pricing</span>';

                echo '<tr>
                    <td><strong><i class="fas fa-users" style="color:#059669;"></i> ' . htmlspecialchars($g->name) . '</strong></td>
                    <td>' . htmlspecialchars($g->description ?: '-') . '</td>
                    <td><span class="badge" style="background:#0284c7;">' . $memberCount . ' Reseller(s)</span></td>
                    <td>' . $pricingStatus . '</td>
                    <td>
                        <a href="' . $modulelink . '&tab=pricing&scope=group&scope_id=' . $g->id . '" class="btn btn-xs btn-primary" title="Configure custom domain prices for this group"><i class="fas fa-tags"></i> Edit Group Pricing</a>
                        <a href="' . $modulelink . '&tab=groups&action=delete_group&group_id=' . $g->id . '" class="btn btn-xs btn-danger" onclick="return confirm(\'Delete this group? Members will be moved to Default and group pricing will be cleared.\');"><i class="fas fa-trash"></i> Delete</a>
                    </td>
                </tr>';
            }
        }

        echo '</tbody></table></div></div></div></div></div>';

    // ==========================================
    // TAB 3: RESELLER PRICING (SCOPED)
    // ==========================================
    } elseif ($tab === 'pricing') {
        $currencies = Capsule::table('tblcurrencies')->get();

        // Resolve active target scope
        $scopeGroupId = ($scope === 'group') ? $scopeId : 0;
        $scopeClientId = ($scope === 'client') ? $scopeId : 0;

        $targetGroup = null;
        $targetClient = null;

        if ($scopeGroupId > 0) {
            $targetGroup = Capsule::table('mod_domainsreseller_groups')->where('id', $scopeGroupId)->first();
        }
        if ($scopeClientId > 0) {
            $targetClient = Capsule::table('tblclients')->where('id', $scopeClientId)->first();
        }

        // Fetch pricing rows for active scope
        $pricingRows = Capsule::table('mod_domainsreseller_pricing')
            ->where('group_id', $scopeGroupId)
            ->where('client_id', $scopeClientId)
            ->get();

        $hasCustomPricing = !$pricingRows->isEmpty();
        $totalTlds = $pricingRows->pluck('extension')->unique()->count();
        $bdtCount = $pricingRows->where('currency_id', 2)->count();
        $usdCount = $pricingRows->where('currency_id', 1)->count();

        // Scope Switcher Toolbar
        echo '
        <div class="panel panel-default" style="border:1px solid #cbd5e1; border-radius:8px; background:#f8fafc; padding:16px 20px; margin-bottom:20px; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
            <div class="row" style="display:flex; align-items:center; flex-wrap:wrap; gap:12px;">
                <div class="col-md-3 col-sm-6">
                    <label style="font-weight:700; color:#334155; margin-bottom:5px; font-size:13px;"><i class="fas fa-globe"></i> Global Default:</label>
                    <div>
                        <a href="' . $modulelink . '&tab=pricing&scope=default" class="btn btn-sm ' . ($scope === 'default' ? 'btn-success' : 'btn-default') . '" style="font-weight:700; width:100%;">
                            <i class="fas fa-check-circle"></i> Default Reseller Pricing
                        </a>
                    </div>
                </div>

                <div class="col-md-4 col-sm-6">
                    <label style="font-weight:700; color:#334155; margin-bottom:5px; font-size:13px;"><i class="fas fa-users"></i> Or Group Pricing Tier:</label>
                    <select class="form-control input-sm" onchange="if(this.value) window.location.href=\'' . $modulelink . '&tab=pricing&scope=group&scope_id=\' + this.value;">
                        <option value="">-- Select a Reseller Group --</option>';
        foreach ($allGroups as $ag) {
            $selected = ($scope === 'group' && $scopeId == $ag->id) ? ' selected' : '';
            echo '<option value="' . $ag->id . '"' . $selected . '>' . htmlspecialchars($ag->name) . '</option>';
        }
        echo '      </select>
                </div>

                <div class="col-md-5 col-sm-12">
                    <label style="font-weight:700; color:#334155; margin-bottom:5px; font-size:13px;"><i class="fas fa-user-tag"></i> Or Single Reseller Override:</label>
                    <select class="form-control input-sm" onchange="if(this.value) window.location.href=\'' . $modulelink . '&tab=pricing&scope=client&scope_id=\' + this.value;">
                        <option value="">-- Select an Individual Reseller --</option>';
        foreach ($allResellersList as $ar) {
            $selected = ($scope === 'client' && $scopeId == $ar->client_id) ? ' selected' : '';
            echo '<option value="' . $ar->client_id . '"' . $selected . '>' . htmlspecialchars($ar->firstname . ' ' . $ar->lastname) . ' (' . htmlspecialchars($ar->email) . ' - ID: ' . $ar->client_id . ')</option>';
        }
        echo '      </select>
                </div>
            </div>
        </div>';

        // Active Scope Indicator Banner
        if ($scope === 'default') {
            echo '<div style="background:#ecfdf5; border-left:4px solid #10b981; padding:12px 18px; border-radius:6px; margin-bottom:18px; color:#065f46; font-size:14px;">
                <strong><i class="fas fa-globe"></i> Active Scope: Default Reseller Pricing</strong> &mdash; This is the baseline wholesale pricing. All resellers and groups inherit these rates unless they have custom overrides.
            </div>';
        } elseif ($scope === 'group') {
            $grpName = $targetGroup ? htmlspecialchars($targetGroup->name) : 'Group #' . $scopeId;
            echo '<div style="background:#eff6ff; border-left:4px solid #3b82f6; padding:14px 18px; border-radius:6px; margin-bottom:18px; color:#1e40af; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                <div>
                    <strong style="font-size:15px;"><i class="fas fa-users"></i> Active Scope: Group Pricing for &ldquo;' . $grpName . '&rdquo;</strong>
                    <div style="font-size:12.5px; color:#3b82f6; margin-top:2px;">These rates automatically apply to all resellers assigned to this group.</div>
                </div>
                <div>
                    ' . ($hasCustomPricing ? '<form method="post" action="' . $modulelink . '&tab=pricing&scope=group&scope_id=' . $scopeId . '" style="display:inline;"><button type="submit" name="reset_custom_pricing" class="btn btn-xs btn-danger" onclick="return confirm(\'Delete custom pricing for this group and revert to Default Pricing?\');"><i class="fas fa-undo"></i> Revert to Default Pricing</button></form>' : '') . '
                </div>
            </div>';
        } elseif ($scope === 'client') {
            $cliName = $targetClient ? htmlspecialchars($targetClient->firstname . ' ' . $targetClient->lastname . ' (' . $targetClient->email . ')') : 'Client #' . $scopeId;
            echo '<div style="background:#fefce8; border-left:4px solid #eab308; padding:14px 18px; border-radius:6px; margin-bottom:18px; color:#854d0e; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                <div>
                    <strong style="font-size:15px;"><i class="fas fa-user-tag"></i> Active Scope: Custom Pricing for &ldquo;' . $cliName . '&rdquo;</strong>
                    <div style="font-size:12.5px; color:#a16207; margin-top:2px;">Individual override: takes top priority over both Group and Default pricing for this reseller.</div>
                </div>
                <div>
                    ' . ($hasCustomPricing ? '<form method="post" action="' . $modulelink . '&tab=pricing&scope=client&scope_id=' . $scopeId . '" style="display:inline;"><button type="submit" name="reset_custom_pricing" class="btn btn-xs btn-danger" onclick="return confirm(\'Delete individual custom pricing for this reseller and revert to Group/Default pricing?\');"><i class="fas fa-undo"></i> Revert to Inherited Pricing</button></form>' : '') . '
                </div>
            </div>';
        }

        // If custom pricing rows don't exist yet for this scope, show 1-click copy card
        if (!$hasCustomPricing && $scope !== 'default') {
            echo '<div class="panel panel-warning" style="border:1px solid #fde047; border-radius:8px; padding:30px; text-align:center; background:#fefce8; margin-bottom:30px;">
                <i class="fas fa-tags fa-3x" style="color:#eab308; margin-bottom:14px;"></i>
                <h3 style="color:#854d0e; margin-top:0;">No Custom Pricing Configured Yet</h3>
                <p style="color:#a16207; max-width:600px; margin:0 auto 20px auto; font-size:14px;">
                    This target is currently inheriting all rates from the <strong>Default Reseller Pricing</strong>. To customize specific rates or set special discounts, click below to duplicate the default pricing into this scope.
                </p>
                <form method="post" action="' . $modulelink . '&tab=pricing&scope=' . $scope . '&scope_id=' . $scopeId . '">
                    <button type="submit" name="copy_default_pricing" class="btn btn-primary btn-lg" style="background:#059669; border-color:#059669; font-weight:800; padding:12px 30px;">
                        <i class="fas fa-copy"></i> Copy from Default Pricing &amp; Start Customizing
                    </button>
                </form>
            </div>';
        } else {
            // Render full bulk tools and pricing table
            echo '
            <style>
                .bulk-tools-panel {
                    background: #ffffff;
                    border: 1px solid #cbd5e1;
                    border-radius: 10px;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.04);
                    margin-bottom: 22px;
                    overflow: hidden;
                }
                .bulk-tools-header {
                    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
                    color: #ffffff;
                    padding: 14px 20px;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    flex-wrap: wrap;
                    gap: 10px;
                }
                .bulk-tools-body {
                    padding: 20px;
                    background: #f8fafc;
                }
                .nav-pills-bulk > li > a {
                    border-radius: 6px;
                    font-weight: 700;
                    font-size: 13.5px;
                    padding: 8px 16px;
                    color: #475569;
                    background: #ffffff;
                    border: 1px solid #cbd5e1;
                    margin-right: 8px;
                }
                .nav-pills-bulk > li.active > a, .nav-pills-bulk > li.active > a:focus, .nav-pills-bulk > li.active > a:hover {
                    background: #059669 !important;
                    border-color: #059669 !important;
                    color: #ffffff !important;
                }
                .field-modified {
                    background-color: #ecfdf5 !important;
                    border-color: #10b981 !important;
                    color: #065f46 !important;
                    font-weight: 700 !important;
                    box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
                }
                .pricing-table-toolbar {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    flex-wrap: wrap;
                    gap: 12px;
                    background: #ffffff;
                    border: 1px solid #e2e8f0;
                    border-radius: 8px;
                    padding: 12px 18px;
                    margin-bottom: 16px;
                }
                .btn-currency-filter {
                    font-size: 12.5px;
                    font-weight: 700;
                    padding: 5px 14px;
                    border-radius: 6px;
                    border: 1px solid #cbd5e1;
                    background: #ffffff;
                    color: #475569;
                    cursor: pointer;
                    transition: all 0.2s ease;
                }
                .btn-currency-filter.active {
                    background: #059669;
                    border-color: #059669;
                    color: #ffffff;
                }
            </style>

            <!-- Bulk Reseller Pricing Control Panel -->
            <div class="bulk-tools-panel">
                <div class="bulk-tools-header">
                    <div style="font-size: 15px; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-magic" style="color: #10b981;"></i> Bulk Reseller Pricing Tools (' . strtoupper($scope) . ')
                    </div>
                    <div style="font-size: 12.5px; color: #cbd5e1;">
                        Quickly set or adjust Register, Renew &amp; Transfer prices for all or selected TLDs
                    </div>
                </div>
                <div class="bulk-tools-body">
                    <ul class="nav nav-pills nav-pills-bulk" style="margin-bottom: 18px;">
                        <li class="active"><a href="#bulk-tab-fixed" data-toggle="pill"><i class="fas fa-edit"></i> 1. Set Bulk Prices (Fixed)</a></li>
                        <li><a href="#bulk-tab-markup" data-toggle="pill"><i class="fas fa-percentage"></i> 2. Bulk Margin / Percentage Markup</a></li>
                        <li><a href="#bulk-tab-sync" data-toggle="pill"><i class="fas fa-exchange-alt"></i> 3. Currency Rate Auto-Sync</a></li>
                    </ul>

                    <div class="tab-content" style="background:#ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px 20px;">
                        <!-- Tab 1: Fixed Bulk Prices -->
                        <div class="tab-pane active" id="bulk-tab-fixed">
                            <div class="row">
                                <div class="col-md-3 col-sm-6">
                                    <div class="form-group" style="margin-bottom:10px;">
                                        <label style="font-weight: 700; font-size: 13px; color: #334155;">Target Currency:</label>
                                        <select id="bulk_fixed_curr" class="form-control">
                                            <option value="all">All Currencies (BDT &amp; USD)</option>
                                            <option value="BDT" selected>BDT (αº│) Only</option>
                                            <option value="USD">USD ($) Only</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="form-group" style="margin-bottom:10px;">
                                        <label style="font-weight: 700; font-size: 13px; color: #334155;">Bulk Register Price:</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fas fa-tag"></i></span>
                                            <input type="number" step="0.01" id="bulk_fixed_reg" class="form-control" placeholder="e.g. 2350">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="form-group" style="margin-bottom:10px;">
                                        <label style="font-weight: 700; font-size: 13px; color: #334155;">Bulk Renew Price:</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fas fa-sync"></i></span>
                                            <input type="number" step="0.01" id="bulk_fixed_ren" class="form-control" placeholder="e.g. 3150">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="form-group" style="margin-bottom:10px;">
                                        <label style="font-weight: 700; font-size: 13px; color: #334155;">Bulk Transfer Price:</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fas fa-exchange-alt"></i></span>
                                            <input type="number" step="0.01" id="bulk_fixed_tra" class="form-control" placeholder="e.g. 2990">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div style="display: flex; gap: 10px; align-items: center; margin-top: 8px; flex-wrap: wrap;">
                                <button type="button" class="btn btn-success" onclick="applyBulkFixedPrices(false)" style="background: #059669; border-color: #059669; font-weight: 700; padding: 7px 18px;">
                                    <i class="fas fa-bolt"></i> Apply to All TLDs
                                </button>
                                <button type="button" class="btn btn-info" onclick="applyBulkFixedPrices(true)" style="font-weight: 700; padding: 7px 18px;">
                                    <i class="fas fa-check-square"></i> Apply to Selected (<span class="selCountBadge">0</span>)
                                </button>
                                <button type="button" class="btn btn-default" onclick="clearBulkInputs()" style="font-size: 12px;">
                                    <i class="fas fa-undo"></i> Clear Inputs
                                </button>
                                <span style="font-size: 12px; color: #64748b;">(Leave any price blank to keep current prices untouched)</span>
                            </div>
                        </div>

                        <!-- Tab 2: Margin / Percentage Markup -->
                        <div class="tab-pane" id="bulk-tab-markup">
                            <div class="row">
                                <div class="col-md-3 col-sm-6">
                                    <div class="form-group" style="margin-bottom:10px;">
                                        <label style="font-weight: 700; font-size: 13px; color: #334155;">Apply To:</label>
                                        <select id="bulk_markup_field" class="form-control">
                                            <option value="all">All (Register, Renew &amp; Transfer)</option>
                                            <option value="register">Register Price Only</option>
                                            <option value="renew">Renew Price Only</option>
                                            <option value="transfer">Transfer Price Only</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="form-group" style="margin-bottom:10px;">
                                        <label style="font-weight: 700; font-size: 13px; color: #334155;">Adjustment Type:</label>
                                        <select id="bulk_markup_type" class="form-control">
                                            <option value="pct_add">Increase by % (+%)</option>
                                            <option value="pct_sub">Decrease by % (-%)</option>
                                            <option value="amt_add">Increase by Fixed Amount (+)</option>
                                            <option value="amt_sub">Decrease by Fixed Amount (-)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="form-group" style="margin-bottom:10px;">
                                        <label style="font-weight: 700; font-size: 13px; color: #334155;">Target Currency:</label>
                                        <select id="bulk_markup_curr" class="form-control">
                                            <option value="all">All Currencies</option>
                                            <option value="BDT" selected>BDT (αº│) Only</option>
                                            <option value="USD">USD ($) Only</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="form-group" style="margin-bottom:10px;">
                                        <label style="font-weight: 700; font-size: 13px; color: #334155;">Markup Value (% or Amount):</label>
                                        <input type="number" step="0.01" id="bulk_markup_val" class="form-control" placeholder="e.g. 5 or 50">
                                    </div>
                                </div>
                            </div>
                            <div style="display: flex; gap: 10px; align-items: center; margin-top: 8px; flex-wrap: wrap;">
                                <button type="button" class="btn btn-warning" onclick="applyBulkMarkup(false)" style="background: #d97706; border-color: #d97706; color: #ffffff; font-weight: 700; padding: 7px 18px;">
                                    <i class="fas fa-calculator"></i> Calculate &amp; Apply to All
                                </button>
                                <button type="button" class="btn btn-info" onclick="applyBulkMarkup(true)" style="font-weight: 700; padding: 7px 18px;">
                                    <i class="fas fa-check-square"></i> Apply to Selected (<span class="selCountBadge">0</span>)
                                </button>
                            </div>
                        </div>

                        <!-- Tab 3: Currency Converter -->
                        <div class="tab-pane" id="bulk-tab-sync">
                            <div class="row">
                                <div class="col-md-4 col-sm-6">
                                    <div class="form-group" style="margin-bottom:10px;">
                                        <label style="font-weight: 700; font-size: 13px; color: #334155;">Direction:</label>
                                        <select id="bulk_sync_direction" class="form-control">
                                            <option value="usd_to_bdt">Calculate BDT from USD (USD &times; Exchange Rate)</option>
                                            <option value="bdt_to_usd">Calculate USD from BDT (BDT &divide; Exchange Rate)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="form-group" style="margin-bottom:10px;">
                                        <label style="font-weight: 700; font-size: 13px; color: #334155;">Exchange Rate (1 USD = ? BDT):</label>
                                        <input type="number" step="0.01" id="bulk_sync_rate" class="form-control" value="125.00">
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <label style="font-weight: 700; font-size: 13px; color: transparent;">Action</label>
                                    <div>
                                        <button type="button" class="btn btn-success" onclick="applyCurrencyConversion()" style="background: #059669; border-color: #059669; font-weight: 700; padding: 7px 20px;">
                                            <i class="fas fa-sync-alt"></i> Convert &amp; Recalculate Now
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Live Update Alert Banner -->
                    <div id="bulkUpdateNotice" style="display:none; margin-top: 14px; padding: 10px 16px; background: #ecfdf5; border-left: 4px solid #10b981; border-radius: 6px; color: #065f46; font-size: 13.5px; font-weight: 600;">
                        <i class="fas fa-check-circle"></i> <span id="bulkUpdateNoticeText">Prices successfully updated in the table below.</span>
                        Remember to click <strong>"Save Reseller Pricing"</strong> to commit changes permanently!
                    </div>
                </div>
            </div>

            <form method="post" action="' . $modulelink . '&tab=pricing&scope=' . $scope . '&scope_id=' . $scopeId . '" id="resellerPricingForm">
                <input type="hidden" name="save_pricing" value="1">

                <!-- Filter & Search Toolbar above Table -->
                <div class="pricing-table-toolbar">
                    <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                        <span style="font-size:13px; font-weight:700; color:#475569;"><i class="fas fa-filter"></i> Filter Currency:</span>
                        <button type="button" class="btn-currency-filter active" onclick="filterTableCurrency(\'all\', this)">All (' . $pricingRows->count() . ')</button>
                        <button type="button" class="btn-currency-filter" onclick="filterTableCurrency(\'BDT\', this)">BDT (αº│)</button>
                        <button type="button" class="btn-currency-filter" onclick="filterTableCurrency(\'USD\', this)">USD ($)</button>
                    </div>
                    <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                        <div style="position:relative; width:220px;">
                            <input type="text" id="tldSearchInput" class="form-control input-sm" placeholder="Search TLD (e.g. .com)..." onkeyup="filterTableSearch(this.value)">
                        </div>
                        <button type="submit" class="btn btn-primary" style="background:#059669; border-color:#059669; font-weight:700; padding:6px 18px;">
                            <i class="fas fa-save"></i> Save Reseller Pricing
                        </button>
                    </div>
                </div>

                <div class="table-responsive" style="border: 1px solid #e2e8f0; border-radius: 8px; background: #ffffff;">
                    <table class="table table-bordered table-hover" id="resellerPricingTable" style="margin-bottom:0;">
                        <thead>
                            <tr style="background:#f1f5f9;">
                                <th style="width: 42px; text-align: center;">
                                    <input type="checkbox" id="masterSelectCb" onchange="toggleMasterSelect(this)" title="Select / Deselect All Visible">
                                </th>
                                <th style="min-width: 120px;">TLD Extension</th>
                                <th style="width: 110px; text-align: center;">Margin</th>
                                <th style="width: 100px;">Currency</th>
                                <th>Reseller Register Price</th>
                                <th>Reseller Renew Price</th>
                                <th>Reseller Transfer Price</th>
                            </tr>
                        </thead>
                        <tbody>';

            foreach ($pricingRows as $pr) {
                $curr = $currencies->where('id', $pr->currency_id)->first();
                $currCode = $curr ? strtoupper($curr->code) : 'USD';
                $currPrefix = $curr ? $curr->prefix : '$';

                echo '<tr class="pricing-row" data-ext="' . htmlspecialchars(strtolower($pr->extension)) . '" data-curr="' . $currCode . '" data-id="' . $pr->id . '">
                    <td style="text-align: center; vertical-align: middle;">
                        <input type="checkbox" class="row-select-cb" data-id="' . $pr->id . '" data-curr="' . $currCode . '" data-ext="' . htmlspecialchars($pr->extension) . '" onchange="updateSelectedCountBadge()">
                    </td>
                    <td style="vertical-align: middle;">
                        <strong style="font-size:14.5px; color:#0f172a;">' . htmlspecialchars($pr->extension) . '</strong>
                    </td>
                    <td style="vertical-align: middle; text-align: center;">
                        <span class="badge" style="background: #ecfdf5; color: #059669; border: 1.5px solid #10b981; font-size: 12px; font-weight: 800; padding: 5px 10px; border-radius: 6px;">Active</span>
                    </td>
                    <td style="vertical-align: middle;">
                        <span class="badge ' . ($currCode === 'BDT' ? 'badge-success' : 'badge-primary') . '" style="' . ($currCode === 'BDT' ? 'background:#059669;' : 'background:#2563eb;') . ' font-size:12px; font-weight:700; padding:4px 8px;">' . $currCode . '</span>
                    </td>
                    <td>
                        <div class="input-group">
                            <span class="input-group-addon" style="font-weight:700;">' . $currPrefix . '</span>
                            <input type="number" step="0.01" class="form-control input-sm price-field price-reg" name="pricing[' . $pr->id . '][register]" value="' . htmlspecialchars($pr->register) . '" data-field="register" data-curr="' . $currCode . '" data-ext="' . htmlspecialchars($pr->extension) . '">
                        </div>
                    </td>
                    <td>
                        <div class="input-group">
                            <span class="input-group-addon" style="font-weight:700;">' . $currPrefix . '</span>
                            <input type="number" step="0.01" class="form-control input-sm price-field price-ren" name="pricing[' . $pr->id . '][renew]" value="' . htmlspecialchars($pr->renew) . '" data-field="renew" data-curr="' . $currCode . '" data-ext="' . htmlspecialchars($pr->extension) . '">
                        </div>
                    </td>
                    <td>
                        <div class="input-group">
                            <span class="input-group-addon" style="font-weight:700;">' . $currPrefix . '</span>
                            <input type="number" step="0.01" class="form-control input-sm price-field price-tra" name="pricing[' . $pr->id . '][transfer]" value="' . htmlspecialchars($pr->transfer) . '" data-field="transfer" data-curr="' . $currCode . '" data-ext="' . htmlspecialchars($pr->extension) . '">
                        </div>
                    </td>
                </tr>';
            }

            echo '</tbody></table>
                </div>

                <!-- Bottom Action Footer -->
                <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px; flex-wrap:wrap; gap:12px;">
                    <div style="font-size:13.5px; color:#64748b;">
                        Scope: <strong>' . htmlspecialchars(strtoupper($scope)) . '</strong> | Total TLDs: <strong>' . $totalTlds . '</strong> | BDT Rates: <strong>' . $bdtCount . '</strong> | USD Rates: <strong>' . $usdCount . '</strong>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary btn-lg" style="background:#059669; border-color:#059669; font-weight:800; padding:12px 32px; box-shadow: 0 4px 12px rgba(5,150,105,0.25);">
                            <i class="fas fa-save"></i> Save Reseller Pricing
                        </button>
                    </div>
                </div>
            </form>

            <script>
            // 1. Toggle Master Select All
            function toggleMasterSelect(masterEl) {
                var checked = masterEl.checked;
                var rows = document.querySelectorAll("#resellerPricingTable tbody tr.pricing-row");
                rows.forEach(function(row) {
                    if (row.style.display !== "none") {
                        var cb = row.querySelector(".row-select-cb");
                        if (cb) cb.checked = checked;
                    }
                });
                updateSelectedCountBadge();
            }

            // 2. Update Selected Count Badge
            function updateSelectedCountBadge() {
                var selected = document.querySelectorAll("#resellerPricingTable tbody input.row-select-cb:checked").length;
                var badges = document.querySelectorAll(".selCountBadge");
                badges.forEach(function(b) { b.textContent = selected; });
            }

            // 3. Filter Table by Currency
            function filterTableCurrency(currCode, btnEl) {
                document.querySelectorAll(".btn-currency-filter").forEach(function(b) { b.classList.remove("active"); });
                if (btnEl) btnEl.classList.add("active");

                var searchVal = (document.getElementById("tldSearchInput").value || "").toLowerCase().trim();
                var rows = document.querySelectorAll("#resellerPricingTable tbody tr.pricing-row");

                rows.forEach(function(row) {
                    var rCurr = row.getAttribute("data-curr");
                    var rExt = row.getAttribute("data-ext");

                    var matchCurr = (currCode === "all" || rCurr === currCode);
                    var matchSearch = (!searchVal || rExt.indexOf(searchVal) !== -1);

                    row.style.display = (matchCurr && matchSearch) ? "" : "none";
                });
            }

            // 4. Search TLD Extension
            function filterTableSearch(val) {
                var searchVal = (val || "").toLowerCase().trim();
                var activeCurrBtn = document.querySelector(".btn-currency-filter.active");
                var activeCurr = activeCurrBtn ? activeCurrBtn.textContent : "All";
                var currFilter = "all";
                if (activeCurr.indexOf("BDT") !== -1) currFilter = "BDT";
                if (activeCurr.indexOf("USD") !== -1) currFilter = "USD";

                var rows = document.querySelectorAll("#resellerPricingTable tbody tr.pricing-row");
                rows.forEach(function(row) {
                    var rCurr = row.getAttribute("data-curr");
                    var rExt = row.getAttribute("data-ext");

                    var matchCurr = (currFilter === "all" || rCurr === currFilter);
                    var matchSearch = (!searchVal || rExt.indexOf(searchVal) !== -1);

                    row.style.display = (matchCurr && matchSearch) ? "" : "none";
                });
            }

            // 5. Bulk Fixed Prices
            function applyBulkFixedPrices(selectedOnly) {
                var targetCurr = document.getElementById("bulk_fixed_curr").value;
                var regVal = document.getElementById("bulk_fixed_reg").value;
                var renVal = document.getElementById("bulk_fixed_ren").value;
                var traVal = document.getElementById("bulk_fixed_tra").value;

                var selector = "#resellerPricingTable tbody tr.pricing-row";
                if (selectedOnly) selector += ":has(input.row-select-cb:checked)";
                var rows = document.querySelectorAll(selector);

                var count = 0;
                rows.forEach(function(row) {
                    var rCurr = row.getAttribute("data-curr");
                    if (targetCurr === "all" || rCurr === targetCurr) {
                        if (regVal !== "") {
                            var inReg = row.querySelector(".price-reg");
                            if (inReg) { inReg.value = parseFloat(regVal).toFixed(2); inReg.classList.add("field-modified"); count++; }
                        }
                        if (renVal !== "") {
                            var inRen = row.querySelector(".price-ren");
                            if (inRen) { inRen.value = parseFloat(renVal).toFixed(2); inRen.classList.add("field-modified"); count++; }
                        }
                        if (traVal !== "") {
                            var inTra = row.querySelector(".price-tra");
                            if (inTra) { inTra.value = parseFloat(traVal).toFixed(2); inTra.classList.add("field-modified"); count++; }
                        }
                    }
                });

                showBulkNotice("Successfully updated " + count + " price field(s) in the table.");
            }

            // 6. Bulk Margin / Markup
            function applyBulkMarkup(selectedOnly) {
                var field = document.getElementById("bulk_markup_field").value;
                var type = document.getElementById("bulk_markup_type").value;
                var targetCurr = document.getElementById("bulk_markup_curr").value;
                var val = parseFloat(document.getElementById("bulk_markup_val").value);

                if (isNaN(val) || val <= 0) {
                    alert("Please enter a valid positive markup percentage or amount.");
                    return;
                }

                var selector = "#resellerPricingTable tbody tr.pricing-row";
                if (selectedOnly) selector += ":has(input.row-select-cb:checked)";
                var rows = document.querySelectorAll(selector);

                var count = 0;
                rows.forEach(function(row) {
                    var rCurr = row.getAttribute("data-curr");
                    if (targetCurr === "all" || rCurr === targetCurr) {
                        var fieldsToUpdate = (field === "all") ? [".price-reg", ".price-ren", ".price-tra"] : [".price-" + (field === "register" ? "reg" : (field === "renew" ? "ren" : "tra"))];

                        fieldsToUpdate.forEach(function(fClass) {
                            var input = row.querySelector(fClass);
                            if (input) {
                                var curPrice = parseFloat(input.value) || 0;
                                var newPrice = curPrice;

                                if (type === "pct_add") newPrice = curPrice * (1 + (val / 100));
                                else if (type === "pct_sub") newPrice = Math.max(0, curPrice * (1 - (val / 100)));
                                else if (type === "amt_add") newPrice = curPrice + val;
                                else if (type === "amt_sub") newPrice = Math.max(0, curPrice - val);

                                input.value = newPrice.toFixed(2);
                                input.classList.add("field-modified");
                                count++;
                            }
                        });
                    }
                });

                showBulkNotice("Successfully recalculated " + count + " price field(s) based on your markup.");
            }

            // 7. Currency Conversion Sync
            function applyCurrencyConversion() {
                var dir = document.getElementById("bulk_sync_direction").value;
                var rate = parseFloat(document.getElementById("bulk_sync_rate").value);

                if (isNaN(rate) || rate <= 0) {
                    alert("Please enter a valid positive exchange rate.");
                    return;
                }

                var rows = document.querySelectorAll("#resellerPricingTable tbody tr.pricing-row");
                var rowsByExt = {};

                rows.forEach(function(r) {
                    var ext = r.getAttribute("data-ext");
                    var curr = r.getAttribute("data-curr");
                    if (!rowsByExt[ext]) rowsByExt[ext] = {};
                    rowsByExt[ext][curr] = r;
                });

                var count = 0;
                for (var ext in rowsByExt) {
                    var bdtRow = rowsByExt[ext]["BDT"];
                    var usdRow = rowsByExt[ext]["USD"];

                    if (bdtRow && usdRow) {
                        if (dir === "usd_to_bdt") {
                            [".price-reg", ".price-ren", ".price-tra"].forEach(function(type) {
                                var uIn = usdRow.querySelector(type);
                                var bIn = bdtRow.querySelector(type);
                                if (uIn && bIn) {
                                    var usdVal = parseFloat(uIn.value) || 0;
                                    bIn.value = (usdVal * rate).toFixed(2);
                                    bIn.classList.add("field-modified");
                                    count++;
                                }
                            });
                        } else {
                            [".price-reg", ".price-ren", ".price-tra"].forEach(function(type) {
                                var uIn = usdRow.querySelector(type);
                                var bIn = bdtRow.querySelector(type);
                                if (uIn && bIn) {
                                    var bdtVal = parseFloat(bIn.value) || 0;
                                    uIn.value = (bdtVal / rate).toFixed(2);
                                    uIn.classList.add("field-modified");
                                    count++;
                                }
                            });
                        }
                    }
                }

                showBulkNotice("Currency sync complete! Recalculated " + count + " prices using rate " + rate + ".");
            }

            function clearBulkInputs() {
                document.getElementById("bulk_fixed_reg").value = "";
                document.getElementById("bulk_fixed_ren").value = "";
                document.getElementById("bulk_fixed_tra").value = "";
            }

            function showBulkNotice(msg) {
                var notice = document.getElementById("bulkUpdateNotice");
                var txt = document.getElementById("bulkUpdateNoticeText");
                if (txt) txt.textContent = msg;
                if (notice) {
                    notice.style.display = "block";
                    notice.scrollIntoView({ behavior: "smooth", block: "nearest" });
                }
            }
            </script>';
        }

    // ==========================================
    // TAB 4: API ACTIVITY LOGS
    // ==========================================
    } elseif ($tab === 'logs') {
        $logs = Capsule::table('mod_domainsreseller_logs')->orderBy('id', 'desc')->take(50)->get();
        echo '<div class="table-responsive">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr style="background:#f1f5f9;">
                        <th>Date &amp; Time</th>
                        <th>Client ID</th>
                        <th>Action</th>
                        <th>Domain</th>
                        <th>IP Address</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>';
        if ($logs->isEmpty()) {
            echo '<tr><td colspan="6" class="text-center">No API calls recorded yet.</td></tr>';
        } else {
            foreach ($logs as $l) {
                $statusColor = $l->status_code >= 200 && $l->status_code < 300 ? 'color:#059669;' : 'color:#dc2626;';
                echo '<tr>
                    <td>' . htmlspecialchars($l->created_at) . '</td>
                    <td>' . ($l->client_id ?: '-') . '</td>
                    <td><code>' . htmlspecialchars($l->action) . '</code></td>
                    <td>' . htmlspecialchars($l->domain ?: '-') . '</td>
                    <td>' . htmlspecialchars($l->ip_address) . '</td>
                    <td><strong style="' . $statusColor . '">' . $l->status_code . '</strong></td>
                </tr>';
            }
        }
        echo '</tbody></table></div>';
    }
}


/**
 * Client Area Controller
 */
function DomainsReseller_clientarea($vars) {
    $clientId = isset($_SESSION['uid']) ? (int)$_SESSION['uid'] : 0;
    if (!$clientId) {
        header("Location: login.php");
        exit;
    }

    $client = Capsule::table('tblclients')->where('id', $clientId)->first();
    if (!$client) {
        header("Location: login.php");
        exit;
    }

    $reseller = Capsule::table('mod_domainsreseller_clients')->where('client_id', $clientId)->first();
    $setupFee = 500.00; // 500 TK

    // Handle Direct Buy / Apply Redirect to Cart
    if (isset($_GET['action']) && in_array($_GET['action'], ['buy', 'checkout', 'apply'])) {
        if (!$reseller || $reseller->status !== 'active') {
            header("Location: cart.php?a=add&pid=4");
            exit;
        }
    }

    // Handle Module ZIP Download
    if (isset($_GET['action']) && $_GET['action'] === 'download_integration') {
        if (!$reseller || $reseller->status !== 'active') {
            die("Unauthorized: Active reseller privileges required.");
        }
        $zipPath = dirname(__FILE__) . '/downloads/FaridpurReseller.zip';
        if (file_exists($zipPath)) {
            header('Content-Description: File Transfer');
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="FaridpurReseller.zip"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($zipPath));
            readfile($zipPath);
            exit;
        } else {
            die("Module ZIP package not found on server.");
        }
    }

    // Handle AJAX: Generate API Key
    if (isset($_POST['action']) && $_POST['action'] === 'generate_key') {
        header('Content-Type: application/json');
        if (!$reseller || $reseller->status !== 'active') {
            echo json_encode(['success' => false, 'error' => 'Active reseller account required']);
            exit;
        }
        $newKey = strtoupper(substr(bin2hex(random_bytes(16)), 0, 32));
        Capsule::table('mod_domainsreseller_clients')->where('client_id', $clientId)->update([
            'api_key' => $newKey,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        echo json_encode(['success' => true, 'apiKey' => $newKey]);
        exit;
    }

    // Handle Form: Save Settings (Allowed IPs)
    $feedbackMsg = '';
    $feedbackType = '';
    if (isset($_POST['save_settings'])) {
        check_token();
        $ips = trim($_POST['allowed_ips']);
        Capsule::table('mod_domainsreseller_clients')->where('client_id', $clientId)->update([
            'allowed_ips' => $ips,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        $feedbackMsg = 'API settings updated successfully!';
        $feedbackType = 'success';
        $reseller = Capsule::table('mod_domainsreseller_clients')->where('client_id', $clientId)->first();
    }

    // Handle Form: Assign Domain(s)
    if (isset($_POST['action']) && $_POST['action'] === 'assign_domain') {
        check_token();
        $domainsToAssign = [];
        if (!empty($_POST['domain_names']) && is_array($_POST['domain_names'])) {
            foreach ($_POST['domain_names'] as $dn) {
                $dn = strtolower(trim($dn));
                if ($dn !== '') {
                    $domainsToAssign[] = $dn;
                }
            }
        } elseif (!empty($_POST['domain_name'])) {
            $dn = strtolower(trim($_POST['domain_name']));
            if ($dn !== '') {
                $domainsToAssign[] = $dn;
            }
        }

        $assignedCount = 0;
        $assignedList = [];
        foreach (array_unique($domainsToAssign) as $domainToAssign) {
            $domainRec = Capsule::table('tbldomains')->where('domain', $domainToAssign)->where('userid', $clientId)->first();
            if ($domainRec) {
                Capsule::table('mod_domainsreseller_assigned_domains')->updateOrInsert(
                    ['domain' => $domainToAssign, 'client_id' => $clientId],
                    ['domain_id' => $domainRec->id, 'assigned_at' => date('Y-m-d H:i:s')]
                );
                $assignedCount++;
                $assignedList[] = htmlspecialchars($domainToAssign);
            }
        }

        if ($assignedCount > 0) {
            $feedbackMsg = ($assignedCount === 1)
                ? "Domain <strong>{$assignedList[0]}</strong> assigned to your reseller account!"
                : "<strong>{$assignedCount} domains</strong> assigned to your reseller account: " . implode(', ', $assignedList);
            $feedbackType = 'success';
        } else {
            $feedbackMsg = "Please select at least one valid domain from your account.";
            $feedbackType = 'danger';
        }
    }

    // Handle Form: Unassign Domain
    if (isset($_GET['unassign']) && !empty($_GET['unassign'])) {
        $domainToUnassign = strtolower(trim($_GET['unassign']));
        Capsule::table('mod_domainsreseller_assigned_domains')
            ->where('domain', $domainToUnassign)
            ->where('client_id', $clientId)
            ->delete();
        $feedbackMsg = "Domain <strong>$domainToUnassign</strong> unassigned successfully.";
        $feedbackType = 'info';
    }

    // Handle Instant Credit Payment for 500 TK Setup Fee
    if (isset($_POST['apply_credit'])) {
        check_token();
        $clientCredit = (float)$client->credit;
        if ($clientCredit < $setupFee) {
            $feedbackMsg = "Insufficient account credit. Current credit: TK " . number_format($clientCredit, 2) . ". Required: TK " . number_format($setupFee, 2) . ". Please proceed to checkout or add funds.";
            $feedbackType = 'danger';
        } else {
            // Deduct 500 TK from credit
            $newCredit = $clientCredit - $setupFee;
            Capsule::table('tblclients')->where('id', $clientId)->update(['credit' => $newCredit]);

            // Create or update reseller record
            $key = strtoupper(substr(bin2hex(random_bytes(16)), 0, 32));
            Capsule::table('mod_domainsreseller_clients')->updateOrInsert(
                ['client_id' => $clientId],
                [
                    'api_key' => $key,
                    'status' => 'active',
                    'setup_fee_paid' => 1,
                    'allowed_ips' => '',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );

            // Add credit log entry
            try {
                Capsule::table('tblcredit')->insert([
                    'clientid' => $clientId,
                    'date' => date('Y-m-d'),
                    'description' => 'Domain Reseller Account - One-Time Activation Fee',
                    'amount' => -$setupFee
                ]);
            } catch (\Exception $e) {}

            $feedbackMsg = "Congratulations! 500 TK was deducted from your credit balance. Your Domain Reseller account is now active!";
            $feedbackType = 'success';
            $reseller = Capsule::table('mod_domainsreseller_clients')->where('client_id', $clientId)->first();
        }
    }

    // Handle Application & 500 TK Setup Fee Invoice
    if (isset($_POST['apply_reseller'])) {
        check_token();
        $paymentChoice = isset($_POST['payment_choice']) ? $_POST['payment_choice'] : 'invoice';

        if ($paymentChoice === 'credit') {
            // Check Credit Balance
            $clientCredit = (float)$client->credit;
            if ($clientCredit < $setupFee) {
                $feedbackMsg = "Insufficient account credit. Current credit: TK " . number_format($clientCredit, 2) . ". Required: TK " . number_format($setupFee, 2) . ". Please add funds or pay via invoice.";
                $feedbackType = 'danger';
            } else {
                // Deduct 500 TK from credit
                $newCredit = $clientCredit - $setupFee;
                Capsule::table('tblclients')->where('id', $clientId)->update(['credit' => $newCredit]);

                // Create client credit log / invoice
                $key = strtoupper(substr(bin2hex(random_bytes(16)), 0, 32));
                Capsule::table('mod_domainsreseller_clients')->updateOrInsert(
                    ['client_id' => $clientId],
                    [
                        'api_key' => $key,
                        'status' => 'active',
                        'setup_fee_paid' => 1,
                        'allowed_ips' => '',
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    ]
                );

                // Add credit log entry
                try {
                    Capsule::table('tblcredit')->insert([
                        'clientid' => $clientId,
                        'date' => date('Y-m-d'),
                        'description' => 'Domain Reseller Account - One-Time Activation Fee',
                        'amount' => -$setupFee
                    ]);
                } catch (\Exception $e) {}

                $feedbackMsg = "Congratulations! 500 TK was deducted from your credit balance. Your Domain Reseller account is now fully active!";
                $feedbackType = 'success';
                $reseller = Capsule::table('mod_domainsreseller_clients')->where('client_id', $clientId)->first();
            }
        } else {
            // Generate Invoice directly (license-free) for 500 BDT
            $currencyId = $client->currency ? $client->currency : 1;
            $curr = Capsule::table('tblcurrencies')->where('id', $currencyId)->first();
            $invAmount = ($curr && strtoupper($curr->code) === 'USD') ? round(500 * (float)$curr->rate, 2) : $setupFee;
            $today = date('Y-m-d');

            $invoiceId = (int)Capsule::table('tblinvoices')->insertGetId([
                'userid' => $clientId,
                'invoicenum' => '',
                'date' => $today,
                'duedate' => $today,
                'datepaid' => '0000-00-00 00:00:00',
                'subtotal' => $invAmount,
                'credit' => 0,
                'tax' => 0,
                'tax2' => 0,
                'total' => $invAmount,
                'status' => 'Unpaid',
                'paymentmethod' => 'bkash',
                'notes' => 'Domain Reseller Activation Fee'
            ]);

            if ($invoiceId > 0) {
                Capsule::table('tblinvoiceitems')->insert([
                    'invoiceid' => $invoiceId,
                    'userid' => $clientId,
                    'type' => 'DomainReseller',
                    'relid' => 0,
                    'description' => 'Domain Reseller Account - One-Time Activation Fee (FaridpurWebHost)',
                    'amount' => $invAmount,
                    'taxed' => 0,
                    'duedate' => $today,
                    'paymentmethod' => 'bkash'
                ]);

                Capsule::table('mod_domainsreseller_clients')->updateOrInsert(
                    ['client_id' => $clientId],
                    [
                        'status' => 'pending',
                        'setup_fee_paid' => 0,
                        'invoice_id' => $invoiceId,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    ]
                );
                header("Location: viewinvoice.php?id=" . $invoiceId);
                exit;
            } else {
                $feedbackMsg = "Failed to create setup invoice.";
                $feedbackType = 'danger';
            }
        }
    }

    // Prepare Template Data
    $currencyId = $client->currency ? $client->currency : 1;
    $curr = Capsule::table('tblcurrencies')->where('id', $currencyId)->first();
    $prefix = $curr ? $curr->prefix : '$';
    $creditFormatted = $prefix . number_format($client->credit, 2) . ' ' . ($curr ? $curr->code : 'USD');

    // Fetch Assigned Domains for this Reseller
    $assignedDomains = [];
    if ($reseller && $reseller->status === 'active') {
        $assignedRows = Capsule::table('mod_domainsreseller_assigned_domains')
            ->where('client_id', $clientId)
            ->get();

        foreach ($assignedRows as $ar) {
            $domInfo = Capsule::table('tbldomains')->where('domain', $ar->domain)->where('userid', $clientId)->first();
            if (!$domInfo) {
                // If domain was deleted or transferred away, auto-prune orphan assignment
                Capsule::table('mod_domainsreseller_assigned_domains')->where('id', $ar->id)->delete();
                continue;
            }

            $status = $domInfo->status;
            $expiry = ($domInfo->expirydate && $domInfo->expirydate !== '0000-00-00') ? $domInfo->expirydate : '-';

            // Check if in Grace or Expired
            if ($domInfo->expirydate && $domInfo->expirydate !== '0000-00-00') {
                $expTime = strtotime($domInfo->expirydate);
                if ($expTime < time()) {
                    $status = (time() - $expTime < 30 * 86400) ? 'Grace' : 'Expired';
                }
            }

            $assignedDomains[] = [
                'id' => $domInfo->id,
                'domain' => $ar->domain,
                'status' => $status,
                'expiry' => $expiry
            ];
        }
    }

    // Fetch Client's All Active / Eligible Domains not yet assigned
    $assignedNames = array_column($assignedDomains, 'domain');
    $unassignedQuery = Capsule::table('tbldomains')
        ->where('userid', $clientId)
        ->whereIn('status', ['Active', 'Pending Registration', 'Grace']);

    if (!empty($assignedNames)) {
        $unassignedQuery->whereNotIn('domain', $assignedNames);
    }

    $unassignedDomains = $unassignedQuery->orderBy('domain', 'asc')->get()->map(function($d) {
        return [
            'id' => (int)$d->id,
            'domain' => $d->domain,
            'status' => $d->status,
            'expirydate' => ($d->expirydate && $d->expirydate !== '0000-00-00') ? $d->expirydate : 'N/A'
        ];
    })->all();

    // Check pending invoice if applicable
    $pendingInvoice = null;
    if ($reseller && $reseller->status === 'pending' && $reseller->invoice_id) {
        $inv = Capsule::table('tblinvoices')->where('id', $reseller->invoice_id)->first();
        if ($inv && $inv->status === 'Paid') {
            // Already paid, auto-activate now
            $newKey = strtoupper(substr(bin2hex(random_bytes(16)), 0, 32));
            Capsule::table('mod_domainsreseller_clients')->where('client_id', $clientId)->update([
                'status' => 'active',
                'setup_fee_paid' => 1,
                'api_key' => $newKey,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            $reseller = Capsule::table('mod_domainsreseller_clients')->where('client_id', $clientId)->first();
        } else {
            $pendingInvoice = $inv;
        }
    }

    $systemUrl = Capsule::table('tblconfiguration')->where('setting', 'SystemURL')->value('value');
    $systemUrl = rtrim($systemUrl ?: 'https://faridpurwebhost.com', '/');
    $apiUrl = $systemUrl . '/modules/addons/DomainsReseller/api/index.php';

    return [
        'pagetitle' => 'Domain Reseller Area',
        'breadcrumb' => ['index.php?m=DomainsReseller' => 'Domain Reseller Area'],
        'templatefile' => 'templates/clientarea',
        'requirelogin' => true,
        'vars' => [
            'isReseller' => ($reseller && $reseller->status === 'active'),
            'reseller' => $reseller,
            'client' => $client,
            'creditFormatted' => $creditFormatted,
            'clientCredit' => (float)$client->credit,
            'setupFee' => $setupFee,
            'apiUrl' => $apiUrl,
            'assignedDomains' => $assignedDomains,
            'unassignedDomains' => $unassignedDomains,
            'pendingInvoice' => $pendingInvoice,
            'feedbackMsg' => $feedbackMsg,
            'feedbackType' => $feedbackType,
            'csrfToken' => generate_token('plain'),
            'token' => generate_token('plain'),
            'resellerProductId' => 4
        ]
    ];
}
