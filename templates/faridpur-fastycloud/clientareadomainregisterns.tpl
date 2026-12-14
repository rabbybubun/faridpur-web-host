<div class="mb-3">
    <a href="clientarea.php?action=domaindetails&amp;id={$domainid}" class="btn btn-sm btn-outline-secondary font-weight-bold" style="border-radius: 6px; padding: 6px 14px;">
        <i class="fas fa-arrow-left mr-1"></i> Back to Domain Overview
    </a>
</div>

{if $result}
    <div class="alert alert-warning alert-dismissible fade show shadow-sm mb-4" role="alert" style="border-radius: 10px;">
        <i class="fas fa-info-circle mr-1"></i> {$result}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
{/if}

<div class="card shadow-sm mb-4" style="border-radius: 14px; border: 1px solid #e2e8f0; background: #f8fafc;">
    <div class="card-body p-4">
        <div class="d-flex align-items-center mb-2">
            <div class="rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 42px; height: 42px; background: #e0f2fe; color: #0284c7; font-size: 18px;">
                <i class="fas fa-server"></i>
            </div>
            <div>
                <h4 class="font-weight-bold text-dark mb-0">{lang key='domainregisterns'}</h4>
                <p class="text-muted small mb-0">{lang key='domainregisternsexplanation'}</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Register Nameserver -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm h-100" style="border-radius: 14px; border: 1px solid #e2e8f0;">
            <div class="card-header bg-white border-bottom p-3" style="border-top-left-radius: 14px; border-top-right-radius: 14px;">
                <h5 class="font-weight-bold text-dark mb-0">
                    <i class="fas fa-plus-circle text-primary mr-1"></i> {lang key='domainregisternsreg'}
                </h5>
            </div>
            <div class="card-body p-4">
                <form role="form" method="post" action="{$smarty.server.PHP_SELF}?action=domainregisterns">
                    <input type="hidden" name="token" value="{$token}" />
                    <input type="hidden" name="sub" value="register" />
                    <input type="hidden" name="domainid" value="{$domainid}" />

                    <div class="form-group mb-3">
                        <label for="inputNs1" class="font-weight-bold small text-muted">{lang key='domainregisternsns'}</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="inputNs1" name="ns" placeholder="ns1" style="border-radius: 8px 0 0 8px;" required />
                            <div class="input-group-append">
                                <span class="input-group-text bg-light font-weight-bold text-muted" style="border-radius: 0 8px 8px 0;">.{$domain}</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label for="inputIp1" class="font-weight-bold small text-muted">{lang key='domainregisternsip'}</label>
                        <input type="text" class="form-control" id="inputIp1" name="ipaddress" placeholder="192.168.1.1" style="border-radius: 8px;" required />
                    </div>

                    <button type="submit" class="btn btn-primary font-weight-bold w-100" style="border-radius: 8px; padding: 10px;">
                        <i class="fas fa-save mr-1"></i> {lang key='clientareasavechanges'}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modify Nameserver IP -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm h-100" style="border-radius: 14px; border: 1px solid #e2e8f0;">
            <div class="card-header bg-white border-bottom p-3" style="border-top-left-radius: 14px; border-top-right-radius: 14px;">
                <h5 class="font-weight-bold text-dark mb-0">
                    <i class="fas fa-edit text-info mr-1"></i> {lang key='domainregisternsmod'}
                </h5>
            </div>
            <div class="card-body p-4">
                <form role="form" method="post" action="{$smarty.server.PHP_SELF}?action=domainregisterns">
                    <input type="hidden" name="token" value="{$token}" />
                    <input type="hidden" name="sub" value="modify" />
                    <input type="hidden" name="domainid" value="{$domainid}" />

                    <div class="form-group mb-3">
                        <label for="inputNs2" class="font-weight-bold small text-muted">{lang key='domainregisternsns'}</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="inputNs2" name="ns" placeholder="ns1" style="border-radius: 8px 0 0 8px;" required />
                            <div class="input-group-append">
                                <span class="input-group-text bg-light font-weight-bold text-muted" style="border-radius: 0 8px 8px 0;">.{$domain}</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="inputIp2" class="font-weight-bold small text-muted">{lang key='domainregisternscurrentip'}</label>
                        <input type="text" class="form-control" id="inputIp2" name="currentipaddress" placeholder="192.168.1.1" style="border-radius: 8px;" required />
                    </div>

                    <div class="form-group mb-4">
                        <label for="inputIp3" class="font-weight-bold small text-muted">{lang key='domainregisternsnewip'}</label>
                        <input type="text" class="form-control" id="inputIp3" name="newipaddress" placeholder="192.168.1.2" style="border-radius: 8px;" required />
                    </div>

                    <button type="submit" class="btn btn-info font-weight-bold text-white w-100" style="border-radius: 8px; padding: 10px;">
                        <i class="fas fa-sync-alt mr-1"></i> {lang key='clientareasavechanges'}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Nameserver -->
<div class="card shadow-sm mb-4" style="border-radius: 14px; border: 1px solid #fee2e2;">
    <div class="card-header bg-white border-bottom p-3" style="border-top-left-radius: 14px; border-top-right-radius: 14px;">
        <h5 class="font-weight-bold text-danger mb-0">
            <i class="fas fa-trash-alt mr-1"></i> {lang key='domainregisternsdel'}
        </h5>
    </div>
    <div class="card-body p-4">
        <form role="form" method="post" action="{$smarty.server.PHP_SELF}?action=domainregisterns">
            <input type="hidden" name="token" value="{$token}" />
            <input type="hidden" name="sub" value="delete" />
            <input type="hidden" name="domainid" value="{$domainid}" />

            <div class="row align-items-center">
                <div class="col-md-7 mb-3 mb-md-0">
                    <label for="inputNs3" class="font-weight-bold small text-muted">{lang key='domainregisternsns'}</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="inputNs3" name="ns" placeholder="ns1" style="border-radius: 8px 0 0 8px;" required />
                        <div class="input-group-append">
                            <span class="input-group-text bg-light font-weight-bold text-muted" style="border-radius: 0 8px 8px 0;">.{$domain}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-5 pt-md-4">
                    <button type="submit" class="btn btn-danger font-weight-bold w-100" style="border-radius: 8px; padding: 10px;" onclick="return confirm('Are you sure you want to delete this nameserver?');">
                        <i class="fas fa-trash mr-1"></i> {lang key='domainregisternsdel'}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
