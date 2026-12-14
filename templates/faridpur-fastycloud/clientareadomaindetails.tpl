{* FARIDPUR FASTYCLOUD - PUTULHOST-STYLE DOMAIN MANAGEMENT *}

{if $registrarcustombuttonresult=="success"}
    {include file="$template/includes/alert.tpl" type="success" msg="{lang key='moduleactionsuccess'}" textcenter=true}
{elseif $registrarcustombuttonresult}
    {include file="$template/includes/alert.tpl" type="error" msg="{lang key='moduleactionfailed'}" textcenter=true}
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

<style>
.fwh-btn-hero-epp:hover {
    background: #f8fafc !important;
    border-color: #94a3b8 !important;
    color: #0f172a !important;
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(0,0,0,0.08) !important;
}
.fwh-btn-hero-renew:hover {
    background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
    color: #ffffff !important;
    transform: translateY(-1px);
    box-shadow: 0 5px 16px rgba(5, 150, 105, 0.4) !important;
}
</style>

<div class="ph-domain-details-grid">
    <!-- Left Column: Vertical Management Tabs -->
    <div class="ph-vtabs-menu">
        <a href="#tabOverview" class="ph-vtab-link active" data-toggle="tab">
            <i class="fas fa-th-large"></i> Overview
        </a>
        {if $systemStatus == 'Active' && $managementoptions.nameservers}
            <a href="#tabNameservers" class="ph-vtab-link" data-toggle="tab">
                <i class="fas fa-network-wired"></i> Nameservers
            </a>
        {/if}
        {if $systemStatus == 'Active' && $managementoptions.dnsmanagement}
            <a href="clientarea.php?action=domaindns&amp;sub=dns&amp;domainid={$domainid}" class="ph-vtab-link">
                <i class="fas fa-sitemap"></i> DNS Management
            </a>
        {/if}
        {if $systemStatus == 'Active' && $managementoptions.emailforwarding}
            <a href="clientarea.php?action=domainemailforwarding&amp;sub=emailfwd&amp;domainid={$domainid}" class="ph-vtab-link">
                <i class="fas fa-envelope"></i> Email Forwarding
            </a>
        {/if}
        {if $systemStatus == 'Active' && $managementoptions.contacts}
            <a href="clientarea.php?action=domaincontacts&amp;domainid={$domainid}" class="ph-vtab-link">
                <i class="fas fa-address-card"></i> WHOIS Information
            </a>
        {/if}
        {if $systemStatus == 'Active' && $managementoptions.eppcode}
            <a href="#tabEpp" class="ph-vtab-link" data-toggle="tab">
                <i class="fas fa-key"></i> Get EPP Code
            </a>
        {/if}
        {if $systemStatus == 'Active' && $managementoptions.locking}
            <a href="#tabReglock" class="ph-vtab-link" data-toggle="tab">
                <i class="fas fa-lock"></i> Transfer Lock
            </a>
        {/if}
        <a href="#tabAutorenew" class="ph-vtab-link" data-toggle="tab">
            <i class="fas fa-sync"></i> Auto Renewal
        </a>
        <a href="#tabAddons" class="ph-vtab-link" data-toggle="tab">
            <i class="fas fa-puzzle-piece"></i> Domain Addons
        </a>
    </div>

    <!-- Right Column: Content Area -->
    <div class="tab-content">
        <!-- OVERVIEW TAB -->
        <div class="tab-pane fade show active" id="tabOverview">
            <!-- Domain Hero Summary Card -->
            <div class="ph-domain-hero-card">
                <div>
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <h2 class="font-weight-bold text-dark mb-0" style="font-size: 24px; letter-spacing: 0.5px;">
                            {$domain|strtoupper}
                        </h2>
                        <span class="badge badge-success ml-2" style="background: #ecfdf5; color: #059669; font-weight: 800; padding: 4px 10px; border-radius: 6px;">
                            {$status|strtoupper}
                        </span>
                    </div>
                    <div class="text-muted small">
                        <i class="far fa-calendar-alt mr-1"></i> Registered: <strong class="text-dark">{$registrationdate}</strong>
                        <span class="mx-2">|</span>
                        <i class="far fa-clock mr-1"></i> Expires: <strong class="text-dark">{$expirydate}</strong>
                    </div>
                </div>

                <div class="text-right">
                    <div class="font-weight-bold text-success mb-1" style="font-size: 19px; letter-spacing: -0.2px;">
                        {$recurringamount} <span class="text-muted small font-weight-normal" style="font-size: 13px;">/ {$registrationperiod} {if $registrationperiod > 1}Years{else}Year{/if}</span>
                    </div>
                    <div class="d-flex align-items-center mt-2 justify-content-end" style="gap: 10px;">
                        {if $managementoptions.eppcode}
                            <a href="#tabEpp" data-toggle="tab" class="btn btn-sm fwh-btn-hero-epp" style="background: #ffffff; border: 1.5px solid #cbd5e1; color: #1e293b !important; font-weight: 700; border-radius: 8px; padding: 6px 14px; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);">
                                <i class="fas fa-key" style="color: #64748b; font-size: 12px;"></i>
                                <span style="color: #1e293b !important;">EPP Code</span>
                            </a>
                        {/if}
                        {if $renew}
                            <a href="{routePath('domain-renewal', $domain)}" class="btn btn-sm fwh-btn-hero-renew" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none; color: #ffffff !important; font-weight: 700; border-radius: 8px; padding: 6px 18px; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 3px 12px rgba(5, 150, 105, 0.3); transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);">
                                <i class="fas fa-sync-alt" style="color: #ffffff !important; font-size: 12px;"></i>
                                <span style="color: #ffffff !important;">Renew Now</span>
                            </a>
                        {/if}
                    </div>
                </div>
            </div>

            <!-- 3 Toggle Feature Cards -->
            <div class="ph-domain-3cards-grid">
                <!-- Privacy Protection -->
                <div class="ph-domain-action-card">
                    <div class="ph-domain-action-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h5 class="font-weight-bold text-dark mb-1" style="font-size: 14.5px;">Privacy Protection</h5>
                    <div class="small {if $addonIdProtection}text-success{else}text-danger{/if} font-weight-bold mb-3">{if $addonIdProtection}Active{else}Disabled{/if}</div>
                    <a href="#tabAddons" data-toggle="tab" class="btn btn-sm btn-outline-success font-weight-bold w-100" style="border-radius: 6px; font-size: 12px;">
                        <i class="fas fa-shield-alt mr-1"></i> Manage Privacy
                    </a>
                </div>

                <!-- Auto Renewal -->
                <div class="ph-domain-action-card">
                    <div class="ph-domain-action-icon">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <h5 class="font-weight-bold text-dark mb-1" style="font-size: 14.5px;">Auto Renewal</h5>
                    <div class="small {if $autorenew}text-success{else}text-muted{/if} font-weight-bold mb-3">{if $autorenew}Active{else}Inactive{/if}</div>
                    <a href="#tabAutorenew" data-toggle="tab" class="btn btn-sm btn-outline-secondary font-weight-bold w-100" style="border-radius: 6px; font-size: 12px;">
                        Toggle Status
                    </a>
                </div>

                <!-- Transfer Lock -->
                <div class="ph-domain-action-card">
                    <div class="ph-domain-action-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h5 class="font-weight-bold text-dark mb-1" style="font-size: 14.5px;">Transfer Lock</h5>
                    <div class="small {if $lockstatus eq 'locked'}text-success{else}text-danger{/if} font-weight-bold mb-3">
                        {if $lockstatus eq 'locked'}Locked{else}Unlocked{/if}
                    </div>
                    {if $managementoptions.locking}
                        <a href="#tabReglock" data-toggle="tab" class="btn btn-sm btn-outline-secondary font-weight-bold w-100" style="border-radius: 6px; font-size: 12px;">
                            Toggle Lock
                        </a>
                    {else}
                        <span class="btn btn-sm btn-light disabled w-100" style="font-size: 12px;">Unavailable</span>
                    {/if}
                </div>
            </div>

            <!-- Nameservers Box -->
            <div class="card mb-4 p-4 shadow-sm" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-network-wired text-success mr-2"></i> Nameservers</h5>
                    {if $managementoptions.nameservers}
                        <a href="#tabNameservers" data-toggle="tab" class="text-success font-weight-bold small">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                    {/if}
                </div>
                <div class="row">
                    <div class="col-sm-6 mb-2">
                        <span class="text-muted small d-block">Nameserver 1</span>
                        <strong class="text-dark">{$nameservers[1].value|default:$nameservers.1.value|default:$ns1|default:$nameserver1|default:'-'}</strong>
                    </div>
                    <div class="col-sm-6 mb-2">
                        <span class="text-muted small d-block">Nameserver 2</span>
                        <strong class="text-dark">{$nameservers[2].value|default:$nameservers.2.value|default:$ns2|default:$nameserver2|default:'-'}</strong>
                    </div>
                    {if $nameservers[3].value || $nameservers.3.value || $ns3 || $nameserver3}
                        <div class="col-sm-6 mb-2">
                            <span class="text-muted small d-block">Nameserver 3</span>
                            <strong class="text-dark">{$nameservers[3].value|default:$nameservers.3.value|default:$ns3|default:$nameserver3}</strong>
                        </div>
                    {/if}
                    {if $nameservers[4].value || $nameservers.4.value || $ns4 || $nameserver4}
                        <div class="col-sm-6 mb-2">
                            <span class="text-muted small d-block">Nameserver 4</span>
                            <strong class="text-dark">{$nameservers[4].value|default:$nameservers.4.value|default:$ns4|default:$nameserver4}</strong>
                        </div>
                    {/if}
                    {if $nameservers[5].value || $nameservers.5.value || $ns5 || $nameserver5}
                        <div class="col-sm-6 mb-2">
                            <span class="text-muted small d-block">Nameserver 5</span>
                            <strong class="text-dark">{$nameservers[5].value|default:$nameservers.5.value|default:$ns5|default:$nameserver5}</strong>
                        </div>
                    {/if}
                </div>
            </div>

            <!-- WHOIS Information Box -->
            <div class="card p-4 shadow-sm" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-address-card text-success mr-2"></i> WHOIS Information</h5>
                    {if $managementoptions.contacts}
                        <a href="clientarea.php?action=domaincontacts&amp;domainid={$domainid}" class="text-success font-weight-bold small">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                    {/if}
                </div>
                <div class="row">
                    <div class="col-12">
                        <strong class="text-dark d-block mb-1">{$clientsdetails.firstname} {$clientsdetails.lastname}</strong>
                        <span class="text-muted small d-block">{$clientsdetails.address1}, {$clientsdetails.city}, {$clientsdetails.postcode}</span>
                        <span class="text-muted small d-block">Email: {$clientsdetails.email} | Phone: {$clientsdetails.phonenumber}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- NAMESERVERS TAB -->
        <div class="tab-pane fade" id="tabNameservers">
            <div class="card p-4 shadow-sm" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                    <h4 class="font-weight-bold text-dark mb-0">
                        <i class="fas fa-network-wired text-success mr-2"></i> {lang key='domainnameservers'}
                    </h4>
                    <span class="badge badge-light px-3 py-2 text-muted" style="border: 1px solid #e2e8f0; border-radius: 20px; font-size: 13px;">
                        <i class="fas fa-globe mr-1 text-primary"></i> {$domain}
                    </span>
                </div>

                {if ($subaction eq "savens" && $updatesuccess) || $nssuccess}
                    <div class="alert alert-success d-flex align-items-center mb-4" style="border-radius: 12px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46;">
                        <i class="fas fa-check-circle mr-3 fa-lg" style="color: #059669;"></i>
                        <div>
                            <strong style="font-size: 15px;">{lang key='changessavedsuccessfully'|default:'Changes Saved Successfully!'}</strong>
                            <div class="small mt-1 text-muted">{lang key='domainnssuccessdesc'|default:'Your nameservers have been submitted to the registry. Global DNS propagation may take up to 24-48 hours.'}</div>
                        </div>
                    </div>
                {elseif $error || $nameservererror}
                    <div class="alert alert-danger d-flex align-items-center mb-4" style="border-radius: 12px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b;">
                        <i class="fas fa-exclamation-circle mr-3 fa-lg" style="color: #dc2626;"></i>
                        <div>
                            <strong style="font-size: 15px;">{lang key='error'|default:'Update Failed'}:</strong>
                            <div class="small mt-1">{$nameservererror|default:$error}</div>
                        </div>
                    </div>
                {/if}

                <div class="alert alert-info mb-4" style="border-radius: 12px; background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; font-size: 13.5px; line-height: 1.5;">
                    <i class="fas fa-info-circle mr-1"></i> {lang key='domainnsexp'|default:'You can change where your domain points to here. Please note changes can take up to 24 hours to propagate.'}
                </div>

                <form method="post" action="{$smarty.server.PHP_SELF}?action=domaindetails#tabNameservers" id="frmNameservers">
                                        <input type="hidden" name="id" value="{$domainid}" />
                    <input type="hidden" name="sub" value="savens" />

                    <!-- Nameserver Choice Cards -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-2">
                            <label id="cardNsDefault" class="card p-3 h-100 mb-0 d-flex flex-row align-items-start" for="nsChoiceDefault" style="cursor: pointer; border-radius: 12px; border: 2px solid {if $defaultns}#059669; background: #ecfdf5;{else}#e2e8f0; background: #ffffff;{/if} transition: all 0.2s ease;">
                                <input type="radio" id="nsChoiceDefault" name="nschoice" value="default"{if $defaultns} checked{/if} style="width: 18px; height: 18px; margin-top: 2px; margin-right: 12px; accent-color: #059669;" onchange="handleNsChoiceToggle()" />
                                <div>
                                    <div class="font-weight-bold text-dark">{lang key='nschoicedefault'|default:'Use default nameservers'}</div>
                                    <small class="text-muted d-block mt-1">Point domain to our high-speed default hosting nameservers (us6.myfastdns.com, us7.myfastdns.com).</small>
                                </div>
                            </label>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label id="cardNsCustom" class="card p-3 h-100 mb-0 d-flex flex-row align-items-start" for="nsChoiceCustom" style="cursor: pointer; border-radius: 12px; border: 2px solid {if !$defaultns}#059669; background: #ecfdf5;{else}#e2e8f0; background: #ffffff;{/if} transition: all 0.2s ease;">
                                <input type="radio" id="nsChoiceCustom" name="nschoice" value="custom"{if !$defaultns} checked{/if} style="width: 18px; height: 18px; margin-top: 2px; margin-right: 12px; accent-color: #059669;" onchange="handleNsChoiceToggle()" />
                                <div>
                                    <div class="font-weight-bold text-dark">{lang key='nschoicecustom'|default:'Use custom nameservers (enter below)'}</div>
                                    <small class="text-muted d-block mt-1">Point domain to external nameservers (e.g. Cloudflare, cPanel, custom hosting).</small>
                                </div>
                            </label>
                        </div>
                    </div>

                    {assign var="val1" value=$nameservers[1].value|default:$nameservers.1.value|default:$ns1|default:$nameserver1}
                    {assign var="val2" value=$nameservers[2].value|default:$nameservers.2.value|default:$ns2|default:$nameserver2}
                    {assign var="val3" value=$nameservers[3].value|default:$nameservers.3.value|default:$ns3|default:$nameserver3}
                    {assign var="val4" value=$nameservers[4].value|default:$nameservers.4.value|default:$ns4|default:$nameserver4}
                    {assign var="val5" value=$nameservers[5].value|default:$nameservers.5.value|default:$ns5|default:$nameserver5}

                    <div class="form-group mb-3">
                        <label class="font-weight-semibold text-dark d-flex justify-content-between align-items-center">
                            <span>Nameserver 1</span>
                            <span id="badgeNs1" class="badge badge-secondary" style="display: none; font-size: 11px;">Default</span>
                        </label>
                        <input type="text" id="inputNs1" name="ns1" value="{$val1}" data-custom="{if !$defaultns}{$val1}{/if}" class="form-control domnsinputs" placeholder="ns1.example.com" style="border-radius: 8px; height: 44px; font-family: monospace; font-size: 14px;" oninput="updateCustomStore(this)" />
                    </div>
                    <div class="form-group mb-3">
                        <label class="font-weight-semibold text-dark d-flex justify-content-between align-items-center">
                            <span>Nameserver 2</span>
                            <span id="badgeNs2" class="badge badge-secondary" style="display: none; font-size: 11px;">Default</span>
                        </label>
                        <input type="text" id="inputNs2" name="ns2" value="{$val2}" data-custom="{if !$defaultns}{$val2}{/if}" class="form-control domnsinputs" placeholder="ns2.example.com" style="border-radius: 8px; height: 44px; font-family: monospace; font-size: 14px;" oninput="updateCustomStore(this)" />
                    </div>
                    <div class="form-group mb-3">
                        <label class="font-weight-semibold text-dark">Nameserver 3 <span class="text-muted small font-weight-normal">(Optional)</span></label>
                        <input type="text" id="inputNs3" name="ns3" value="{$val3}" data-custom="{if !$defaultns}{$val3}{/if}" class="form-control domnsinputs" placeholder="ns3.example.com" style="border-radius: 8px; height: 44px; font-family: monospace; font-size: 14px;" oninput="updateCustomStore(this)" />
                    </div>
                    <div class="form-group mb-3">
                        <label class="font-weight-semibold text-dark">Nameserver 4 <span class="text-muted small font-weight-normal">(Optional)</span></label>
                        <input type="text" id="inputNs4" name="ns4" value="{$val4}" data-custom="{if !$defaultns}{$val4}{/if}" class="form-control domnsinputs" placeholder="ns4.example.com" style="border-radius: 8px; height: 44px; font-family: monospace; font-size: 14px;" oninput="updateCustomStore(this)" />
                    </div>
                    <div class="form-group mb-4">
                        <label class="font-weight-semibold text-dark">Nameserver 5 <span class="text-muted small font-weight-normal">(Optional)</span></label>
                        <input type="text" id="inputNs5" name="ns5" value="{$val5}" data-custom="{if !$defaultns}{$val5}{/if}" class="form-control domnsinputs" placeholder="ns5.example.com" style="border-radius: 8px; height: 44px; font-family: monospace; font-size: 14px;" oninput="updateCustomStore(this)" />
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <button type="submit" class="btn btn-success font-weight-bold px-4 py-2" style="background: #059669; border-color: #059669; border-radius: 8px;">
                            <i class="fas fa-save mr-1"></i> {lang key='clientareasavechanges'}
                        </button>
                    </div>
                </form>

                {literal}
                <script>
                var DEFAULT_NS1 = 'us6.myfastdns.com';
                var DEFAULT_NS2 = 'us7.myfastdns.com';

                function updateCustomStore(el) {
                    var rCustom = document.getElementById('nsChoiceCustom');
                    if (rCustom && rCustom.checked) {
                        el.setAttribute('data-custom', el.value.trim());
                    }
                }

                function handleNsChoiceToggle() {
                    var rDef = document.getElementById('nsChoiceDefault');
                    var isDef = rDef && rDef.checked;
                    var cDef = document.getElementById('cardNsDefault');
                    var cCust = document.getElementById('cardNsCustom');

                    if (cDef && cCust) {
                        if (isDef) {
                            cDef.style.borderColor = '#059669';
                            cDef.style.backgroundColor = '#ecfdf5';
                            cCust.style.borderColor = '#e2e8f0';
                            cCust.style.backgroundColor = '#ffffff';
                        } else {
                            cCust.style.borderColor = '#059669';
                            cCust.style.backgroundColor = '#ecfdf5';
                            cDef.style.borderColor = '#e2e8f0';
                            cDef.style.backgroundColor = '#ffffff';
                        }
                    }

                    var b1 = document.getElementById('badgeNs1');
                    var b2 = document.getElementById('badgeNs2');
                    if (b1) b1.style.display = isDef ? 'inline-block' : 'none';
                    if (b2) b2.style.display = isDef ? 'inline-block' : 'none';

                    var inputs = [
                        document.getElementById('inputNs1'),
                        document.getElementById('inputNs2'),
                        document.getElementById('inputNs3'),
                        document.getElementById('inputNs4'),
                        document.getElementById('inputNs5')
                    ];

                    if (isDef) {
                        // In default mode: save custom values first if any
                        for (var i = 0; i < inputs.length; i++) {
                            var inp = inputs[i];
                            if (inp && inp.value && inp.value !== DEFAULT_NS1 && inp.value !== DEFAULT_NS2) {
                                inp.setAttribute('data-custom', inp.value);
                            }
                        }
                        if (inputs[0]) { inputs[0].value = DEFAULT_NS1; inputs[0].readOnly = true; inputs[0].style.backgroundColor = '#f8fafc'; inputs[0].style.cursor = 'not-allowed'; }
                        if (inputs[1]) { inputs[1].value = DEFAULT_NS2; inputs[1].readOnly = true; inputs[1].style.backgroundColor = '#f8fafc'; inputs[1].style.cursor = 'not-allowed'; }
                        for (var j = 2; j < inputs.length; j++) {
                            if (inputs[j]) { inputs[j].value = ''; inputs[j].readOnly = true; inputs[j].style.backgroundColor = '#f8fafc'; inputs[j].style.cursor = 'not-allowed'; }
                        }
                    } else {
                        // In custom mode: unlock and restore custom values
                        for (var k = 0; k < inputs.length; k++) {
                            var inputEl = inputs[k];
                            if (inputEl) {
                                inputEl.readOnly = false;
                                inputEl.style.backgroundColor = '#ffffff';
                                inputEl.style.cursor = 'text';
                                var customVal = inputEl.getAttribute('data-custom') || '';
                                if (customVal) {
                                    inputEl.value = customVal;
                                } else if (inputEl.value === DEFAULT_NS1 || inputEl.value === DEFAULT_NS2) {
                                    inputEl.value = '';
                                }
                            }
                        }
                    }
                }

                document.addEventListener('DOMContentLoaded', function() {
                    handleNsChoiceToggle();
                });
                if (document.readyState === 'complete' || document.readyState === 'interactive') {
                    handleNsChoiceToggle();
                }
                </script>
                {/literal}
            </div>
        </div>

        <!-- AUTO RENEW TAB -->
        <div class="tab-pane fade" id="tabAutorenew">
            <div class="card p-4 shadow-sm" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <h4 class="font-weight-bold text-dark mb-3"><i class="fas fa-sync text-success mr-2"></i> {lang key='domainsautorenew'}</h4>
                <p class="text-muted">{lang key='domainrenewexp'}</p>
                <form method="post" action="{$smarty.server.PHP_SELF}?action=domaindetails#tabAutorenew">
                                        <input type="hidden" name="id" value="{$domainid}">
                    <input type="hidden" name="sub" value="autorenew" />
                    {if $autorenew}
                        <input type="hidden" name="autorenew" value="disable">
                        <button type="submit" class="btn btn-danger font-weight-bold px-4 py-2" style="border-radius: 8px;">
                            {lang key='domainsautorenewdisable'}
                        </button>
                    {else}
                        <input type="hidden" name="autorenew" value="enable">
                        <button type="submit" class="btn btn-success font-weight-bold px-4 py-2" style="background: #059669; border-radius: 8px;">
                            {lang key='domainsautorenewenable'}
                        </button>
                    {/if}
                </form>
            </div>
        </div>

        <!-- REGISTRAR LOCK TAB (MODERN DESIGN) -->
        <div class="tab-pane fade" id="tabReglock">
            <div class="card p-4 shadow-sm" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h4 class="font-weight-bold text-dark mb-0">
                        <i class="fas fa-shield-alt text-success mr-2"></i> Domain Transfer & Registrar Lock
                    </h4>
                    {if $lockstatus == "locked"}
                        <span class="badge badge-success px-3 py-2" style="background: #ecfdf5; color: #059669; font-size: 13px; font-weight: 700; border-radius: 30px; border: 1px solid #a7f3d0;">
                            <i class="fas fa-lock mr-1"></i> LOCKED (PROTECTED)
                        </span>
                    {else}
                        <span class="badge badge-warning px-3 py-2" style="background: #fffbeb; color: #d97706; font-size: 13px; font-weight: 700; border-radius: 30px; border: 1px solid #fde68a;">
                            <i class="fas fa-unlock mr-1"></i> UNLOCKED (TRANSFERS ALLOWED)
                        </span>
                    {/if}
                </div>

                <div class="p-3 rounded mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px;">
                    <div class="d-flex align-items-start gap-3">
                        <div style="font-size: 24px; color: {if $lockstatus == 'locked'}#059669{else}#d97706{/if}; margin-right: 12px; margin-top: 2px;">
                            {if $lockstatus == "locked"}
                                <i class="fas fa-lock"></i>
                            {else}
                                <i class="fas fa-unlock-alt"></i>
                            {/if}
                        </div>
                        <div>
                            <h6 class="font-weight-bold text-dark mb-1">
                                {if $lockstatus == "locked"}
                                    Your domain is locked and fully protected.
                                {else}
                                    Registrar lock is currently disabled for this domain.
                                {/if}
                            </h6>
                            <p class="text-muted small mb-0" style="line-height: 1.6;">
                                {if $lockstatus == "locked"}
                                    Domain Lock prevents unauthorized, fraudulent transfers of your domain name to another provider or registrar. We recommend keeping it enabled at all times unless you are deliberately transferring this domain.
                                {else}
                                    Your domain can currently be transferred away by anyone who obtains the Auth/EPP code. If you are not actively moving your domain to another registrar, please lock it immediately to prevent domain hijacking.
                                {/if}
                            </p>
                        </div>
                    </div>
                </div>

                <form method="post" action="{$smarty.server.PHP_SELF}?action=domaindetails#tabReglock">
                                        <input type="hidden" name="id" value="{$domainid}">
                    <input type="hidden" name="sub" value="savereglock" />
                    {if $lockstatus == "locked"}
                        <input type="hidden" name="reglock" value="0">
                        <button type="submit" class="btn btn-outline-danger font-weight-bold px-4 py-2" style="border-radius: 8px; font-size: 13.5px;">
                            <i class="fas fa-unlock mr-2"></i> Disable Registrar Lock (Allow Transfer)
                        </button>
                    {else}
                        <input type="hidden" name="reglock" value="1">
                        <button type="submit" class="btn btn-success font-weight-bold px-4 py-2" style="background: #059669; border: none; border-radius: 8px; font-size: 13.5px; box-shadow: 0 2px 6px rgba(5,150,105,0.25);">
                            <i class="fas fa-lock mr-2"></i> Enable Registrar Lock (Protect Domain)
                        </button>
                    {/if}
                </form>
            </div>
        </div>

        <!-- DOMAIN ADDONS TAB -->
        <div class="tab-pane fade" id="tabAddons">
            <div class="card p-4 shadow-sm" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <h4 class="font-weight-bold text-dark mb-2">
                    <i class="fas fa-puzzle-piece text-success mr-2"></i> Domain Addons & Privacy
                </h4>
                <p class="text-muted mb-4" style="font-size: 14px; line-height: 1.6;">
                    Enhance your domain with privacy protection, advanced DNS controls, and email forwarding.
                </p>

                {if $idprotectSuccessMsg}
                    <div class="alert alert-success d-flex align-items-center mb-4" style="border-radius: 10px;">
                        <i class="fas fa-check-circle fa-lg mr-2"></i>
                        <div>{$idprotectSuccessMsg}</div>
                    </div>
                {/if}

                <div class="row" style="row-gap: 20px;">
                    <!-- ID Protection -->
                    <div class="col-md-4">
                        <div class="p-3 border rounded h-100 d-flex flex-column justify-content-between" style="border-radius: 12px; background: #fafafa; border-color: #e2e8f0;">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="font-weight-bold text-dark" style="font-size: 15px;">
                                        <i class="fas fa-user-shield text-success mr-1"></i> ID Protection
                                    </div>
                                    {if $addonIdProtection}
                                        <span class="badge badge-success px-2 py-1" style="background:#ecfdf5; color:#059669; font-size:11px;">Active</span>
                                    {else}
                                        <span class="badge badge-secondary px-2 py-1" style="font-size:11px;">Disabled</span>
                                    {/if}
                                </div>
                                <p class="text-muted small" style="line-height: 1.5;">
                                    Hides personal WHOIS information from spammers and public databases. Free with your domain.
                                </p>
                            </div>
                            <div class="mt-3">
                                <form method="post" action="clientarea.php?action=domaindetails&amp;id={$domainid}#tabAddons">
                                                                        <input type="hidden" name="custom_action" value="toggle_idprotection" />
                                    <input type="hidden" name="domainid" value="{$domainid}" />
                                    {if $addonIdProtection}
                                        <input type="hidden" name="idprotect_action" value="disable" />
                                        <button type="submit" class="btn btn-sm btn-outline-danger font-weight-bold w-100" style="border-radius: 6px;">
                                            <i class="fas fa-shield-alt mr-1"></i> Disable ID Protection
                                        </button>
                                    {else}
                                        <input type="hidden" name="idprotect_action" value="enable" />
                                        <button type="submit" class="btn btn-sm btn-success font-weight-bold w-100" style="background:#059669; border:none; border-radius: 6px; color:#ffffff !important;">
                                            <i class="fas fa-shield-alt mr-1"></i> Enable ID Protection (Free)
                                        </button>
                                    {/if}
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- DNS Management -->
                    <div class="col-md-4">
                        <div class="p-3 border rounded h-100 d-flex flex-column justify-content-between" style="border-radius: 12px; background: #fafafa; border-color: #e2e8f0;">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="font-weight-bold text-dark" style="font-size: 15px;">
                                        <i class="fas fa-network-wired text-success mr-1"></i> DNS Management
                                    </div>
                                    {if $addons.dnsmanagement || $addonDnsManagement}
                                        <span class="badge badge-success px-2 py-1" style="background:#ecfdf5; color:#059669; font-size:11px;">Active</span>
                                    {else}
                                        <span class="badge badge-secondary px-2 py-1" style="font-size:11px;">Available</span>
                                    {/if}
                                </div>
                                <p class="text-muted small" style="line-height: 1.5;">
                                    Speed up your website and manage external A, CNAME, and MX host records.
                                </p>
                            </div>
                            <div class="mt-3">
                                {if $addons.dnsmanagement || $addonDnsManagement}
                                    <a href="clientarea.php?action=domaindns&amp;sub=dns&amp;domainid={$domainid}" class="btn btn-sm btn-success font-weight-bold w-100" style="background:#059669; border:none; border-radius: 6px; color: #ffffff !important;">
                                        <i class="fas fa-cog mr-1" style="color: #ffffff !important;"></i> <span style="color: #ffffff !important;">Manage DNS Records</span>
                                    </a>
                                {else}
                                    <a href="cart.php?a=add&amp;domainaddon=dnsmanagement&amp;id={$domainid}" class="btn btn-sm btn-outline-success font-weight-bold w-100" style="border-radius: 6px;">
                                        <i class="fas fa-plus mr-1"></i> Add DNS Service
                                    </a>
                                {/if}
                            </div>
                        </div>
                    </div>

                    <!-- Email Forwarding -->
                    <div class="col-md-4">
                        <div class="p-3 border rounded h-100 d-flex flex-column justify-content-between" style="border-radius: 12px; background: #fafafa; border-color: #e2e8f0;">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="font-weight-bold text-dark" style="font-size: 15px;">
                                        <i class="fas fa-envelope-open-text text-success mr-1"></i> Email Forwarding
                                    </div>
                                    {if $addons.emailforwarding || $addonEmailForwarding}
                                        <span class="badge badge-success px-2 py-1" style="background:#ecfdf5; color:#059669; font-size:11px;">Active</span>
                                    {else}
                                        <span class="badge badge-secondary px-2 py-1" style="font-size:11px;">Available</span>
                                    {/if}
                                </div>
                                <p class="text-muted small" style="line-height: 1.5;">
                                    Forward emails from this domain to your primary mailbox automatically.
                                </p>
                            </div>
                            <div class="mt-3">
                                {if $addons.emailforwarding || $addonEmailForwarding}
                                    <a href="clientarea.php?action=domainemailforwarding&amp;sub=emailfwd&amp;domainid={$domainid}" class="btn btn-sm btn-success font-weight-bold w-100" style="background:#059669; border:none; border-radius: 6px; color: #ffffff !important;">
                                        <i class="fas fa-cog mr-1" style="color: #ffffff !important;"></i> <span style="color: #ffffff !important;">Manage Forwarders</span>
                                    </a>
                                {else}
                                    <a href="cart.php?a=add&amp;domainaddon=emailforwarding&amp;id={$domainid}" class="btn btn-sm btn-outline-success font-weight-bold w-100" style="border-radius: 6px;">
                                        <i class="fas fa-plus mr-1"></i> Add Forwarding
                                    </a>
                                {/if}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- EPP CODE TAB -->
        <div class="tab-pane fade" id="tabEpp">
            <div class="card p-4 shadow-sm" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <h4 class="font-weight-bold text-dark mb-2">
                    <i class="fas fa-key text-success mr-2"></i> Domain Auth / EPP Code
                </h4>
                <p class="text-muted mb-4" style="font-size: 14px; line-height: 1.6;">
                    The Authorization Code (also known as EPP Code or Auth Code) is a unique security password required to transfer your domain to another registrar.
                </p>

                <!-- Initial Request State -->
                <div id="eppRequestContainer" class="p-4 rounded border text-center my-3" style="border-radius: 12px; background: #f8fafc; border-color: #e2e8f0;">
                    <p style="font-size: 14px; color: #475569; margin-bottom: 16px;">
                        Click the button below to retrieve and view your domain's secret Auth/EPP Code directly from the registry.
                    </p>
                    <button type="button" id="btnGetEppCode" class="btn btn-success font-weight-bold px-4 py-2" onclick="requestDomainEppCode({$domainid})" style="background: #059669; border: none; border-radius: 8px; font-size: 14.5px; box-shadow: 0 2px 6px rgba(5,150,105,0.25);">
                        <i class="fas fa-eye mr-2"></i> Reveal / Request Auth Code
                    </button>
                </div>

                <!-- Result Display Box (Hidden initially) -->
                <div id="eppResultContainer" style="display: none;" class="my-3">
                    <div id="eppSuccessBox" class="p-4 rounded border text-center" style="background: #f0fdf4; border-color: #bbf7d0; border-radius: 12px;">
                        <div class="small text-muted mb-2 font-weight-semibold text-uppercase" style="letter-spacing: 0.5px;">Your Domain Auth / EPP Code:</div>
                        <div class="d-flex align-items-center justify-content-center flex-wrap gap-2 mb-3" style="gap: 10px;">
                            <span id="eppCodeValue" class="p-2 px-3 bg-white rounded border font-weight-bold text-dark" style="font-size: 20px; font-family: 'Courier New', monospace; letter-spacing: 2px; color: #0f172a; border-color: #cbd5e1; user-select: all; display: inline-block;"></span>
                            <button type="button" id="btnCopyEpp" class="btn btn-primary font-weight-bold" onclick="copyEppCode()" style="border-radius: 8px; font-size: 13.5px; padding: 8px 18px;">
                                <i class="fas fa-copy mr-1"></i> <span id="copyEppText">Copy Code</span>
                            </button>
                        </div>
                        <div class="small text-muted">
                            <i class="fas fa-shield-alt text-success mr-1"></i> Keep this code confidential. It authorizes transferring this domain away.
                        </div>
                    </div>

                    <div id="eppNoticeBox" style="display:none;" class="alert alert-info p-3 mb-0" style="border-radius: 8px;">
                        <i class="fas fa-info-circle mr-1"></i> <span id="eppNoticeText"></span>
                    </div>

                    <div id="eppErrorBox" style="display:none;" class="alert alert-danger p-3 mb-0" style="border-radius: 8px;">
                        <i class="fas fa-exclamation-triangle mr-1"></i> <span id="eppErrorText"></span>
                    </div>
                </div>
            </div>
        </div>
        {literal}
        <script>
        function requestDomainEppCode(domainId) {
            var btn = document.getElementById('btnGetEppCode');
            var origHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Retrieving Auth Code...';

            fetch('get_epp_code.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'domain_id=' + encodeURIComponent(domainId)
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                btn.disabled = false;
                btn.innerHTML = origHtml;

                var resContainer = document.getElementById('eppResultContainer');
                var successBox = document.getElementById('eppSuccessBox');
                var noticeBox = document.getElementById('eppNoticeBox');
                var errorBox = document.getElementById('eppErrorBox');
                
                resContainer.style.display = 'block';
                successBox.style.display = 'none';
                noticeBox.style.display = 'none';
                errorBox.style.display = 'none';

                if (data.success && data.eppcode) {
                    document.getElementById('eppCodeValue').textContent = data.eppcode;
                    successBox.style.display = 'block';
                    document.getElementById('eppRequestContainer').style.display = 'none';
                } else if (data.success && data.message) {
                    document.getElementById('eppNoticeText').textContent = data.message;
                    noticeBox.style.display = 'block';
                } else {
                    document.getElementById('eppErrorText').textContent = data.error || 'Unable to retrieve Auth Code. Please contact support.';
                    errorBox.style.display = 'block';
                }
            })
            .catch(function(err) {
                btn.disabled = false;
                btn.innerHTML = origHtml;
                var resContainer = document.getElementById('eppResultContainer');
                var errorBox = document.getElementById('eppErrorBox');
                resContainer.style.display = 'block';
                document.getElementById('eppSuccessBox').style.display = 'none';
                document.getElementById('eppNoticeBox').style.display = 'none';
                document.getElementById('eppErrorText').textContent = 'An error occurred while connecting to the server. Please try again.';
                errorBox.style.display = 'block';
            });
        }

        function copyEppCode() {
            var val = document.getElementById('eppCodeValue').textContent;
            if (navigator.clipboard) {
                navigator.clipboard.writeText(val).then(function() {
                    var txt = document.getElementById('copyEppText');
                    txt.textContent = 'Copied!';
                    setTimeout(function() { txt.textContent = 'Copy Code'; }, 2000);
                });
            } else {
                var temp = document.createElement('input');
                temp.value = val;
                document.body.appendChild(temp);
                temp.select();
                document.execCommand('copy');
                document.body.removeChild(temp);
                var txt = document.getElementById('copyEppText');
                txt.textContent = 'Copied!';
                setTimeout(function() { txt.textContent = 'Copy Code'; }, 2000);
            }
        }
        </script>
        {/literal}
    </div>
</div>
