<div class="mb-3">
    <a href="clientarea.php?action=domaindetails&amp;id={$domainid}" class="btn btn-sm btn-outline-secondary font-weight-bold" style="border-radius: 6px; padding: 6px 14px;">
        <i class="fas fa-arrow-left mr-1"></i> Back to Domain Overview
    </a>
</div>

<div class="card shadow-sm" style="border-radius: 16px; border: 1px solid #e2e8f0;">
    <div class="card-body p-4">
        <h3 class="card-title font-weight-bold text-dark mb-2">
            <i class="fas fa-envelope-open-text text-success mr-2"></i> {lang key='domainemailforwarding'}
        </h3>

        <p class="text-muted mb-4" style="font-size: 14px; line-height: 1.6;">
            {lang key='domainemailforwardingdesc'}
        </p>

        {if $error}
            <div class="alert alert-danger mb-4" style="border-radius: 10px;">
                <i class="fas fa-exclamation-triangle mr-1"></i> {$error}
            </div>
        {/if}

        {if $external}
            <div class="text-center px-4 py-3">
                {$code}
            </div>
        {else}

            <form method="post" action="{$smarty.server.PHP_SELF}?action=domainemailforwarding">
                <input type="hidden" name="token" value="{$token}" />
                <input type="hidden" name="sub" value="save" />
                <input type="hidden" name="domainid" value="{$domainid}" />

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-4" style="border: 1px solid #edf2f7; border-radius: 10px; overflow: hidden;">
                        <thead style="background: #f8fafc;">
                            <tr>
                                <th style="width: 40%; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b;">{lang key='domainemailforwardingprefix'}</th>
                                <th style="width: 20%; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; text-align: center;">Domain</th>
                                <th style="width: 40%; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b;">{lang key='domainemailforwardingforwardto'}</th>
                            </tr>
                        </thead>
                        <tbody>
                            {foreach $emailforwarders as $num => $emailforwarder}
                            <tr>
                                <td>
                                    <input type="text" name="emailforwarderprefix[{$num}]" value="{$emailforwarder.prefix}" class="form-control" style="border-radius: 8px;" placeholder="e.g. info" />
                                </td>
                                <td class="text-center font-weight-bold text-muted" style="vertical-align: middle;">
                                    @{$domain} <i class="fas fa-arrow-right mx-1 text-success"></i>
                                </td>
                                <td>
                                    <input type="text" name="emailforwarderforwardto[{$num}]" value="{$emailforwarder.forwardto}" class="form-control" style="border-radius: 8px;" placeholder="e.g. you@gmail.com" />
                                </td>
                            </tr>
                            {/foreach}
                            <tr style="background: #fbfcfe;">
                                <td>
                                    <input type="text" name="emailforwarderprefixnew" class="form-control" style="border-radius: 8px;" placeholder="Add new prefix..." />
                                </td>
                                <td class="text-center font-weight-bold text-muted" style="vertical-align: middle;">
                                    @{$domain} <i class="fas fa-arrow-right mx-1 text-success"></i>
                                </td>
                                <td>
                                    <input type="text" name="emailforwarderforwardtonew" class="form-control" style="border-radius: 8px;" placeholder="Forward to email address..." />
                                </td>
                            </tr>
                        </tbody>
                    </table>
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

        {/if}

    </div>
</div>
