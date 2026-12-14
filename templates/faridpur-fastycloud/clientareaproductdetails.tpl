{* FARIDPUR FASTYCLOUD - PUTULHOST-STYLE PRODUCT DETAILS *}

{if $modulecustombuttonresult}
    {if $modulecustombuttonresult == "success"}
        {include file="$template/includes/alert.tpl" type="success" msg="{lang key='moduleactionsuccess'}" textcenter=true idname="alertModuleCustomButtonSuccess"}
    {else}
        {include file="$template/includes/alert.tpl" type="error" msg="{lang key='moduleactionfailed'}"|cat:' ':$modulecustombuttonresult textcenter=true idname="alertModuleCustomButtonFailed"}
    {/if}
{/if}

{if $pendingcancellation}
    <div class="alert alert-danger font-weight-bold mb-4" style="border-radius: 12px; background: #fef2f2; border: 1.5px solid #fecaca; color: #b91c1c;">
        <i class="fas fa-exclamation-triangle mr-2"></i> {lang key='cancellationrequestedexplanation'}
    </div>
{/if}

{if $unpaidInvoice}
    <div class="alert alert-{if $unpaidInvoiceOverdue}danger{else}warning{/if} mb-4 d-flex align-items-center justify-content-between" style="border-radius: 12px;" id="alert{if $unpaidInvoiceOverdue}Overdue{else}Unpaid{/if}Invoice">
        <div>
            <i class="fas fa-file-invoice mr-2"></i> {$unpaidInvoiceMessage}
        </div>
        <a href="viewinvoice.php?id={$unpaidInvoice}" class="btn btn-sm btn-dark font-weight-bold" style="border-radius: 8px;">
            {lang key='payInvoice'}
        </a>
    </div>
{/if}

<!-- Horizontal Sub-Tabs (Overview, Change Password, Upgrade, Cancel) -->
<div class="ph-subtabs-row">
    <a href="#tabOverview" class="ph-subtab-btn active" data-toggle="tab">
        <i class="fas fa-th-large"></i> Overview
    </a>
    {if $modulechangepassword}
        <a href="#tabChangepw" class="ph-subtab-btn" data-toggle="tab">
            <i class="fas fa-key"></i> Change Password
        </a>
    {/if}
    {if $packagesupgrade}
        <a href="upgrade.php?type=package&amp;id={$id}" class="ph-subtab-btn">
            <i class="fas fa-paper-plane"></i> Upgrade / Push Service
        </a>
    {/if}
    {if $showcancelbutton}
        <a href="clientarea.php?action=cancel&amp;id={$id}" class="ph-subtab-btn text-danger">
            <i class="fas fa-times-circle"></i> {if $pendingcancellation}{lang key='cancellationrequested'}{else}Cancel{/if}
        </a>
    {/if}
</div>

<div class="tab-content">
    <!-- OVERVIEW TAB -->
    <div class="tab-pane fade show active" role="tabpanel" id="tabOverview">
        <div class="ph-service-detail-grid">
            <!-- Left Column: Service Card -->
            <div class="ph-service-left-card">
                <div class="ph-service-drive-icon">
                    <i class="fas fa-hdd"></i>
                </div>
                <h3 class="ph-service-h-title">{$product}</h3>
                <div class="ph-service-h-group">{$groupname|default:'WEB HOSTING'}</div>
                {if $domain}
                    <a href="http://{$domain}" target="_blank" class="ph-service-h-domain">{$domain}</a>
                {/if}

                <div class="ph-service-badge-active {if $rawstatus == 'cancelled'}cancelled{/if}">
                    {if $serviceCancelledByClient}
                        CANCELLED (CLIENT REQUEST)
                    {else}
                        {$status|default:'ACTIVE'}
                    {/if}
                </div>
                {if $serviceCancelledByClient}
                    <div class="badge badge-danger mt-2 mb-2 p-2 w-100 text-center" style="background:#fee2e2; color:#991b1b; border:1px solid #f87171; border-radius:6px; font-weight:700; font-size:11px; white-space: normal;">
                        <i class="fas fa-user-times mr-1"></i> Cancelled upon Client Request{if $serviceCancelDate} on {$serviceCancelDate}{/if}
                    </div>
                {/if}

                <div class="ph-auto-renew-bar">
                    <span>AUTO RENEW</span>
                    <label class="switch mb-0" style="position: relative; display: inline-block; width: 38px; height: 20px;">
                        <input type="checkbox" {if $rawstatus == 'active'}checked{/if} disabled style="opacity: 0; width: 0; height: 0;">
                        <span style="position: absolute; cursor: default; top: 0; left: 0; right: 0; bottom: 0; background-color: #10b981; border-radius: 20px; transition: .4s;">
                            <span style="position: absolute; content: ''; height: 14px; width: 14px; left: 20px; bottom: 3px; background-color: white; border-radius: 50%; transition: .4s;"></span>
                        </span>
                    </label>
                </div>

                {if $showRenewServiceButton === true}
                    <a href="{routePath('service-renewals-service', $id)}" class="ph-btn-renewal-srv">
                        <i class="fas fa-sync"></i> + RENEWAL SERVICE
                    </a>
                {elseif $packagesupgrade}
                    <a href="upgrade.php?type=package&amp;id={$id}" class="ph-btn-renewal-srv">
                        <i class="fas fa-arrow-up"></i> + UPGRADE SERVICE
                    </a>
                {/if}
            </div>

            <!-- Right Column: Information Card -->
            <div class="ph-service-right-card">
                <div class="ph-card-section-title">
                    <i class="fas fa-file-invoice mr-2"></i> Billing Information
                </div>

                <div class="ph-spec-row">
                    <span class="ph-spec-label">Registration Date</span>
                    <span class="ph-spec-val">{$regdate}</span>
                </div>

                <div class="ph-spec-row">
                    <span class="ph-spec-label">Next Renew Date</span>
                    <span class="ph-spec-val d-flex align-items-center gap-2">
                        {if $nextduedate}
                            {assign var="dueTime" value=$nextduedate|strtotime}
                            {assign var="leftDays" value=(($dueTime - $smarty.now) / 86400)|ceil}
                            {if $leftDays > 0}
                                <span class="badge badge-success mr-2" style="background: #ecfdf5; color: #059669; border-radius: 6px; font-weight: 700; font-size: 11px; padding: 4px 8px;">
                                    Remaining: {$leftDays} Days
                                </span>
                            {/if}
                        {/if}
                        {$nextduedate}
                    </span>
                </div>

                <div class="ph-spec-row">
                    <span class="ph-spec-label">Renew Amount</span>
                    <span class="ph-spec-val text-success">{$recurringamount}</span>
                </div>

                <div class="ph-spec-row">
                    <span class="ph-spec-label">Billing Cycle</span>
                    <span class="ph-spec-val">for {$billingcycle}</span>
                </div>

                <div class="ph-card-section-title mt-4">
                    <i class="fas fa-server mr-2"></i> Service Information
                </div>

                {if $username}
                    <div class="ph-spec-row">
                        <span class="ph-spec-label">Username</span>
                        <span class="ph-spec-val font-weight-bold">{$username}</span>
                    </div>
                {/if}

                {if $serverdata.hostname || $serverdata.name}
                    <div class="ph-spec-row">
                        <span class="ph-spec-label">Server Name</span>
                        <span class="ph-spec-val">{$serverdata.hostname|default:$serverdata.name}</span>
                    </div>
                {/if}

                {if $serverdata.ipaddress}
                    <div class="ph-spec-row">
                        <span class="ph-spec-label">IP Address</span>
                        <span class="ph-spec-val">{$serverdata.ipaddress}</span>
                    </div>
                {/if}

                {if $serverdata.nameserver1}
                    <div class="ph-spec-row">
                        <span class="ph-spec-label">Nameservers</span>
                        <span class="ph-spec-val">
                            <span class="mr-3 font-weight-bold">{$serverdata.nameserver1}</span>
                            {if $serverdata.nameserver2}<span class="font-weight-bold">{$serverdata.nameserver2}</span>{/if}
                        </span>
                    </div>
                {/if}

                <!-- cPanel / Module Client Area Login -->
                {if $moduleclientarea}
                    <div class="mt-4 pt-2">
                        {$moduleclientarea}
                    </div>
                {/if}
            </div>
        </div>

        {* Only show Resource Usage if there is actual disk or bandwidth data *}
        {assign var="rawDiskPercent" value=$diskpercent|regex_replace:'/[^0-9]/':''|default:0}
        {assign var="rawBwPercent" value=$bwpercent|regex_replace:'/[^0-9]/':''|default:0}

        {if ($diskusage && $disklimit) || ($bwusage && $bwlimit)}
        <div class="ph-resource-card">
            <div class="ph-resource-title">
                <i class="fas fa-tachometer-alt"></i> Resource Usage
            </div>

            <div class="ph-gauge-grid">
                <!-- Disk Space Gauge -->
                <div class="ph-gauge-box">
                    <div class="ph-gauge-ring">
                        <svg class="ph-gauge-svg" viewBox="0 0 100 100">
                            <circle class="ph-gauge-bg" cx="50" cy="50" r="42"></circle>
                            <circle class="ph-gauge-fill" cx="50" cy="50" r="42" style="stroke-dasharray: {($rawDiskPercent * 264 / 100)|round} 264;"></circle>
                        </svg>
                        <div class="ph-gauge-percent">{$rawDiskPercent}</div>
                    </div>
                    <div class="ph-gauge-label">Disk Space</div>
                    {if $diskusage && $disklimit}
                        <div class="small text-muted mt-1">{$diskusage}MB / {$disklimit}MB</div>
                    {/if}
                </div>

                <!-- Bandwidth Gauge -->
                <div class="ph-gauge-box">
                    <div class="ph-gauge-ring">
                        <svg class="ph-gauge-svg" viewBox="0 0 100 100">
                            <circle class="ph-gauge-bg" cx="50" cy="50" r="42"></circle>
                            <circle class="ph-gauge-fill" cx="50" cy="50" r="42" style="stroke-dasharray: {($rawBwPercent * 264 / 100)|round} 264;"></circle>
                        </svg>
                        <div class="ph-gauge-percent">{$rawBwPercent}</div>
                    </div>
                    <div class="ph-gauge-label">Bandwidth</div>
                    {if $bwusage && $bwlimit}
                        <div class="small text-muted mt-1">{$bwusage}MB / {$bwlimit}MB</div>
                    {/if}
                </div>
            </div>
        </div>
        {/if}
    </div>

    <!-- CHANGE PASSWORD TAB -->
    {if $modulechangepassword}
        <div class="tab-pane fade" role="tabpanel" id="tabChangepw">
            <div class="card p-4 shadow-sm" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <h4 class="font-weight-bold text-dark mb-3"><i class="fas fa-lock text-success mr-2"></i> {lang key='serverchangepassword'}</h4>
                <form class="using-password-strength" method="post" action="{$smarty.server.PHP_SELF}?action=productdetails#tabChangepw" role="form">
    <input type="hidden" name="token" value="{$token}" />
                    <input type="hidden" name="id" value="{$id}" />
                    <input type="hidden" name="modulechangepassword" value="true" />
                    
                    <div class="form-group mb-3">
                        <label for="inputNewPassword1" class="font-weight-bold">{lang key='newpassword'}</label>
                        <div class="pw-field-wrap">
                            <input type="password" class="form-control" id="inputNewPassword1" name="newpw" autocomplete="off" style="padding-right: 46px;" />
                            <button type="button" class="pw-eye-btn" onclick="toggleResetPw('inputNewPassword1', 'pwSrvEye1')">
                                <i class="fas fa-eye-slash" id="pwSrvEye1"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label for="inputNewPassword2" class="font-weight-bold">{lang key='confirmnewpassword'}</label>
                        <div class="pw-field-wrap">
                            <input type="password" class="form-control" id="inputNewPassword2" name="confirmpw" autocomplete="off" style="padding-right: 46px;" />
                            <button type="button" class="pw-eye-btn" onclick="toggleResetPw('inputNewPassword2', 'pwSrvEye2')">
                                <i class="fas fa-eye-slash" id="pwSrvEye2"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <button type="submit" class="btn btn-success font-weight-bold px-4 py-2" style="background: #059669; border-radius: 8px;">
                            {lang key='clientareasavechanges'}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    {/if}
</div>

<script>
function toggleResetPw(inputId, iconId) {
    var input = document.getElementById(inputId);
    var icon = document.getElementById(iconId);
    if (!input) return;
    if (input.type === 'password') {
        input.type = 'text';
        if (icon) { icon.classList.remove('fa-eye-slash'); icon.classList.add('fa-eye'); }
    } else {
        input.type = 'password';
        if (icon) { icon.classList.remove('fa-eye'); icon.classList.add('fa-eye-slash'); }
    }
}
</script>
