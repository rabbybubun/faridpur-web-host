<div class="mb-3">
    <a href="clientarea.php?action=domaindetails&amp;id={$domainid}" class="btn btn-sm btn-outline-secondary font-weight-bold" style="border-radius: 6px; padding: 6px 14px;">
        <i class="fas fa-arrow-left mr-1"></i> Back to Domain Overview
    </a>
</div>

<div class="card shadow-sm" style="border-radius: 16px; border: 1px solid #e2e8f0;">
    <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
            <h3 class="card-title font-weight-bold text-dark mb-0">
                <i class="fas fa-network-wired text-success mr-2"></i> {lang key='domaindnsmanagement'}
            </h3>
            {if $domain}
                <span class="badge badge-light px-3 py-2 text-muted" style="border: 1px solid #e2e8f0; border-radius: 20px; font-size: 13px;">
                    <i class="fas fa-globe mr-1 text-primary"></i> {$domain}
                </span>
            {/if}
        </div>

        <p class="text-muted mb-4" style="font-size: 14px; line-height: 1.6;">
            {lang key='domaindnsmanagementdesc'}
        </p>

        <!-- Informative Guide on Nameservers & DNS Resolution -->
        <div class="card mb-4" style="border-radius: 12px; border: 1px solid #bfdbfe; background: #eff6ff;">
            <div class="card-body p-3 d-flex align-items-start">
                <i class="fas fa-info-circle text-primary fa-lg mt-1 mr-3"></i>
                <div style="font-size: 13.5px; line-height: 1.5; color: #1e3a8a;">
                    <strong>DNS Resolution Guide:</strong>
                    <ul class="mb-0 pl-3 mt-1" style="color: #1e40af;">
                        <li><strong>Using Web Hosting Nameservers?</strong> (e.g. cPanel, Hostinger, Cloudflare): DNS records managed here will only take effect if your domain is pointing to the registrar's default nameservers. If you have pointed your domain to custom hosting nameservers, please manage your DNS zone directly in your web hosting control panel (e.g. cPanel &rarr; Zone Editor).</li>
                        <li><strong>Using Registrar Default Nameservers?</strong> The A, CNAME, MX, TXT, and AAAA records configured below will route your domain traffic globally.</li>
                    </ul>
                </div>
            </div>
        </div>

        {if $error}
            <div class="alert alert-danger d-flex align-items-center mb-4" style="border-radius: 12px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b;">
                <i class="fas fa-exclamation-circle mr-3 fa-lg" style="color: #dc2626;"></i>
                <div>
                    <strong>{lang key='error'|default:'Error'}:</strong> {$error}
                </div>
            </div>
        {elseif $smarty.post.sub eq "save"}
            <div class="alert alert-success d-flex align-items-center mb-4" style="border-radius: 12px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46;">
                <i class="fas fa-check-circle mr-3 fa-lg" style="color: #059669;"></i>
                <div>
                    <strong>{lang key='changessavedsuccessfully'|default:'DNS Changes Submitted!'}</strong>
                    <div class="small mt-1 text-muted">DNS records have been submitted to the registry. Note that DNS propagation may take up to 24-48 hours.</div>
                </div>
            </div>
        {/if}

        {if $external}
            <div class="text-center px-4 py-3">
                {$code}
            </div>
        {else}

            <form method="post" action="{$smarty.server.PHP_SELF}?action=domaindns" id="frmDomainDns">
                                <input type="hidden" name="sub" value="save" />
                <input type="hidden" name="domainid" value="{$domainid}" />

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-3" id="tblDnsRecords" style="border: 1px solid #edf2f7; border-radius: 10px; overflow: hidden;">
                        <thead style="background: #f8fafc;">
                            <tr>
                                <th style="width: 25%; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b;">{lang key='domaindnshostname'}</th>
                                <th style="width: 18%; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b;">{lang key='domaindnsrecordtype'}</th>
                                <th style="width: 37%; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b;">{lang key='domaindnsaddress'}</th>
                                <th style="width: 12%; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b;">{lang key='domaindnspriority'}</th>
                                <th style="width: 8%; text-align: center; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="dnsRecordsBody">
                            {foreach $dnsrecords as $dnsrecord}
                                <tr class="dns-record-row">
                                    <td>
                                        <input type="hidden" name="dnsrecid[]" value="{$dnsrecord.recid}" />
                                        <input type="text" name="dnsrecordhost[]" value="{$dnsrecord.hostname}" class="form-control" style="border-radius: 8px; font-family: monospace; font-size: 13.5px;" placeholder="e.g. @" />
                                    </td>
                                    <td>
                                        <select name="dnsrecordtype[]" class="form-control custom-select" style="border-radius: 8px; font-weight: 600;">
                                            <option value="A"{if $dnsrecord.type eq "A"} selected="selected"{/if}>{lang key="domainDns.a"}</option>
                                            <option value="AAAA"{if $dnsrecord.type eq "AAAA"} selected="selected"{/if}>{lang key="domainDns.aaaa"}</option>
                                            <option value="MXE"{if $dnsrecord.type eq "MXE"} selected="selected"{/if}>{lang key="domainDns.mxe"}</option>
                                            <option value="MX"{if $dnsrecord.type eq "MX"} selected="selected"{/if}>{lang key="domainDns.mx"}</option>
                                            <option value="CNAME"{if $dnsrecord.type eq "CNAME"} selected="selected"{/if}>{lang key="domainDns.cname"}</option>
                                            <option value="TXT"{if $dnsrecord.type eq "TXT"} selected="selected"{/if}>{lang key="domainDns.txt"}</option>
                                            <option value="URL"{if $dnsrecord.type eq "URL"} selected="selected"{/if}>{lang key="domainDns.url"}</option>
                                            <option value="FRAME"{if $dnsrecord.type eq "FRAME"} selected="selected"{/if}>{lang key="domainDns.frame"}</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="dnsrecordaddress[]" value="{$dnsrecord.address}" class="form-control" style="border-radius: 8px; font-family: monospace; font-size: 13.5px;" placeholder="e.g. 192.0.2.1" />
                                    </td>
                                    <td>
                                        {if $dnsrecord.type eq "MX"}
                                            <input type="text" name="dnsrecordpriority[]" value="{$dnsrecord.priority}" class="form-control" style="border-radius: 8px; font-family: monospace;" placeholder="10" />
                                        {else}
                                            <input type="hidden" name="dnsrecordpriority[]" value="N/A" />
                                            <span class="text-muted small d-block pt-2">N/A</span>
                                        {/if}
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-outline-danger" title="Clear Record" style="border-radius: 6px;" onclick="clearDnsRow(this)">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                            {/foreach}
                            <tr style="background: #fbfcfe;" class="dns-record-row dns-new-row">
                                <td>
                                    <input type="text" name="dnsrecordhost[]" class="form-control" style="border-radius: 8px; font-family: monospace; font-size: 13.5px;" placeholder="e.g. mail or @" />
                                </td>
                                <td>
                                    <select name="dnsrecordtype[]" class="form-control custom-select" style="border-radius: 8px; font-weight: 600;" onchange="handleTypeChange(this)">
                                        <option value="A">{lang key="domainDns.a"}</option>
                                        <option value="AAAA">{lang key="domainDns.aaaa"}</option>
                                        <option value="MXE">{lang key="domainDns.mxe"}</option>
                                        <option value="MX">{lang key="domainDns.mx"}</option>
                                        <option value="CNAME">{lang key="domainDns.cname"}</option>
                                        <option value="TXT">{lang key="domainDns.txt"}</option>
                                        <option value="URL">{lang key="domainDns.url"}</option>
                                        <option value="FRAME">{lang key="domainDns.frame"}</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="dnsrecordaddress[]" class="form-control" style="border-radius: 8px; font-family: monospace; font-size: 13.5px;" placeholder="IP Address or Target Hostname" />
                                </td>
                                <td>
                                    <input type="text" name="dnsrecordpriority[]" class="form-control" style="border-radius: 8px; font-family: monospace;" placeholder="Priority" />
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-light text-muted" style="font-size: 11px;">New</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary font-weight-bold" style="border-radius: 8px; padding: 6px 14px;" onclick="addDnsRecordRow()">
                        <i class="fas fa-plus mr-1"></i> Add Another Record
                    </button>
                    <p class="text-muted small mb-0">
                        <i class="fas fa-info-circle mr-1 text-primary"></i> * {lang key='domaindnsmxonly'}
                    </p>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button type="submit" class="btn btn-success font-weight-bold px-4 py-2" style="background:#059669; border:none; border-radius: 8px; color: #ffffff !important;">
                        <i class="fas fa-check mr-1" style="color: #ffffff !important;"></i> <span style="color: #ffffff !important;">{lang key='clientareasavechanges'}</span>
                    </button>
                    <a href="clientarea.php?action=domaindetails&amp;id={$domainid}" class="btn btn-light font-weight-bold px-4 py-2 ml-2" style="border-radius: 8px; border: 1px solid #e2e8f0;">
                        {lang key='clientareacancel'}
                    </a>
                </div>

            </form>

            {literal}
            <script>
            function clearDnsRow(btn) {
                var row = btn.closest('tr');
                if (row) {
                    var host = row.querySelector('input[name="dnsrecordhost[]"]');
                    var addr = row.querySelector('input[name="dnsrecordaddress[]"]');
                    if (host) host.value = '';
                    if (addr) addr.value = '';
                    row.style.opacity = '0.35';
                    row.style.textDecoration = 'line-through';
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fas fa-check"></i>';
                }
            }

            function handleTypeChange(select) {
                var row = select.closest('tr');
                if (!row) return;
                var prio = row.querySelector('input[name="dnsrecordpriority[]"]');
                if (prio) {
                    if (select.value === 'MX' || select.value === 'MXE') {
                        prio.disabled = false;
                        prio.placeholder = '10';
                    } else {
                        prio.placeholder = 'N/A';
                    }
                }
            }

            function addDnsRecordRow() {
                var tbody = document.getElementById('dnsRecordsBody');
                if (!tbody) return;
                var newRow = document.createElement('tr');
                newRow.style.backgroundColor = '#fbfcfe';
                newRow.className = 'dns-record-row dns-new-row';
                newRow.innerHTML = `
                    <td>
                        <input type="text" name="dnsrecordhost[]" class="form-control" style="border-radius: 8px; font-family: monospace; font-size: 13.5px;" placeholder="e.g. subdomain or @" />
                    </td>
                    <td>
                        <select name="dnsrecordtype[]" class="form-control custom-select" style="border-radius: 8px; font-weight: 600;" onchange="handleTypeChange(this)">
                            <option value="A">A (Address)</option>
                            <option value="AAAA">AAAA (Address)</option>
                            <option value="MXE">MXE (Mail Easy)</option>
                            <option value="MX">MX (Mail)</option>
                            <option value="CNAME">CNAME (Alias)</option>
                            <option value="TXT">SPF (txt)</option>
                            <option value="URL">URL Redirect</option>
                            <option value="FRAME">URL Frame</option>
                        </select>
                    </td>
                    <td>
                        <input type="text" name="dnsrecordaddress[]" class="form-control" style="border-radius: 8px; font-family: monospace; font-size: 13.5px;" placeholder="IP Address or Target Hostname" />
                    </td>
                    <td>
                        <input type="text" name="dnsrecordpriority[]" class="form-control" style="border-radius: 8px; font-family: monospace;" placeholder="Priority" />
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger" title="Remove" style="border-radius: 6px;" onclick="this.closest('tr').remove();">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(newRow);
            }
            </script>
            {/literal}

        {/if}

    </div>
</div>
