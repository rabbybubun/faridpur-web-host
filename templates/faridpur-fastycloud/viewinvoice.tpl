<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="{$charset}" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$companyname} - {$pagetitle}</title>

    <link href="{assetPath file='all.min.css'}?v={$versionHash}" rel="stylesheet">
    <link href="{assetPath file='theme.min.css'}?v={$versionHash}" rel="stylesheet">
    <link href="{$WEB_ROOT}/assets/fonts/css/fontawesome.min.css" rel="stylesheet">
    <link href="{$WEB_ROOT}/assets/fonts/css/fontawesome-solid.min.css" rel="stylesheet">
    <link href="{$WEB_ROOT}/assets/fonts/css/fontawesome-regular.min.css" rel="stylesheet">
    <link href="{$WEB_ROOT}/assets/fonts/css/fontawesome-light.min.css" rel="stylesheet">
    <link href="{$WEB_ROOT}/assets/fonts/css/fontawesome-brands.min.css" rel="stylesheet">
    <link href="{$WEB_ROOT}/assets/fonts/css/fontawesome-duotone.min.css" rel="stylesheet">
    <link href="{assetPath file='invoice.min.css'}?v={$versionHash}" rel="stylesheet">
    {assetExists file="custom.css"}
        <link href="{$__assetPath__}" rel="stylesheet">
    {/assetExists}
    <script>var whmcsBaseUrl = "{$WEB_ROOT}";</script>
    <script src="{assetPath file='scripts.min.js'}?v={$versionHash}"></script>

</head>
<body>

    <div class="container-fluid invoice-container">

        {if $invalidInvoiceIdRequested}

            {include file="$template/includes/panel.tpl" type="danger" headerTitle="{lang key='error'}" bodyContent="{lang key='invoiceserror'}" bodyTextCenter=true}

        {else}

            <div class="row invoice-header">
                <div class="col-12 col-sm-6 justify-content-sm-between text-center text-sm-left invoice-col">

                    {if $logo}
                        <p><img src="{$logo}" title="{$companyname}" /></p>
                    {else}
                        <h2>{$companyname}</h2>
                    {/if}
                    <h3>{$pagetitle}</h3>

                </div>
                <div class="col-12 col-sm-6 invoice-col text-center">

                    <div class="invoice-status">
                        {if $status eq "Draft"}
                            <span class="draft">{lang key='invoicesdraft'}</span>
                        {elseif $status eq "Unpaid"}
                            <span class="unpaid">{lang key='invoicesunpaid'}</span>
                        {elseif $status eq "Paid"}
                            <span class="paid">{lang key='invoicespaid'}</span>
                        {elseif $status eq "Refunded"}
                            <span class="refunded">{lang key='invoicesrefunded'}</span>
                        {elseif $status eq "Cancelled"}
                            <span class="cancelled">{if $cancelledByClient}Cancelled (Client Request){else}{lang key='invoicescancelled'}{/if}</span>
                        {elseif $status eq "Collections"}
                            <span class="collections">{lang key='invoicescollections'}</span>
                        {elseif $status eq "Payment Pending"}
                            <span class="paid">{lang key='invoicesPaymentPending'}</span>
                        {/if}
                    </div>

                    {if $cancelledByClient}
                        <div class="alert alert-danger text-center mt-2 mb-2 p-2 d-print-none" style="background:#fee2e2; border:1px solid #f87171; color:#991b1b; border-radius:8px; font-weight:700; font-size:12px;">
                            <i class="fas fa-user-times mr-1"></i> Cancelled upon Client Request{if $cancelledAtDate} on {$cancelledAtDate}{/if}
                        </div>
                    {/if}

                    {if $status eq "Unpaid" || $status eq "Draft"}
                        <div class="small-text">
                            {lang key='invoicesdatedue'}: {$datedue}
                        </div>
                        <div class="payment-btn-container d-print-none" align="center">
                            {$paymentbutton}
                            {if $canCancelInvoice || ($loggedin && $status eq "Unpaid")}
                                <div class="mt-2">
                                    <button type="button" class="btn btn-outline-danger btn-sm" id="btnTriggerCancelInvoice" style="border-radius:20px; font-weight:600; padding:5px 14px; font-size:12px;" onclick="openInvoiceCancelModal()">
                                        <i class="fas fa-times-circle mr-1"></i> Cancel Invoice &amp; Services
                                    </button>
                                </div>
                            {/if}
                        </div>
                    {/if}

                </div>
            </div>

            <hr>

            {* custom alert that can be provided by the hooks (ClientAreaPageViewInvoice for example) *}
            {if isset($customAlert) && is_array($customAlert)}
                {include file="$template/includes/panel.tpl" type=$customAlert.type|escape headerTitle=$customAlert.title|escape bodyContent=$customAlert.message|escape bodyTextCenter=true}
            {elseif $paymentSuccessAwaitingNotification}
                {include file="$template/includes/panel.tpl" type="success" headerTitle="{lang key='success'}" bodyContent="{lang key='invoicePaymentSuccessAwaitingNotify'}" bodyTextCenter=true}
            {elseif $paymentSuccess}
                {include file="$template/includes/panel.tpl" type="success" headerTitle="{lang key='success'}" bodyContent="{lang key='invoicepaymentsuccessconfirmation'}" bodyTextCenter=true}
            {elseif $paymentInititated}
                {include file="$template/includes/panel.tpl" type="info" headerTitle="{lang key='success'}" bodyContent="{lang key='invoicePaymentInitiated'}" bodyTextCenter=true}
            {elseif $pendingReview}
                {include file="$template/includes/panel.tpl" type="info" headerTitle="{lang key='success'}" bodyContent="{lang key='invoicepaymentpendingreview'}" bodyTextCenter=true}
            {elseif $paymentFailed}
                {include file="$template/includes/panel.tpl" type="danger" headerTitle="{lang key='error'}" bodyContent="{lang key='invoicepaymentfailedconfirmation'}" bodyTextCenter=true}
            {elseif $offlineReview}
                {include file="$template/includes/panel.tpl" type="info" headerTitle="{lang key='success'}" bodyContent="{lang key='invoiceofflinepaid'}" bodyTextCenter=true}
            {/if}

            <div class="row justify-content-sm-between">
                <div class="col-12 col-sm-6 order-sm-last text-sm-right invoice-col right">
                    <strong>{lang key='invoicespayto'}</strong>
                    <address class="small-text">
                        {$payto}
                        {if $taxCode}<br />{$taxIdLabel}: {$taxCode}{/if}
                    </address>
                </div>
                <div class="col-12 col-sm-6 invoice-col">
                    <strong>{lang key='invoicesinvoicedto'}</strong>
                    <address class="small-text">
                        {if $clientsdetails.companyname}{$clientsdetails.companyname}<br />{/if}
                        {$clientsdetails.firstname} {$clientsdetails.lastname}<br />
                        {$clientsdetails.address1}, {$clientsdetails.address2}<br />
                        {$clientsdetails.city}, {$clientsdetails.state}, {$clientsdetails.postcode}<br />
                        {$clientsdetails.country}
                        {if $clientsdetails.tax_id}
                            <br />{$taxIdLabel}: {$clientsdetails.tax_id}
                        {/if}
                        {if $customfields}
                            <br /><br />
                            {foreach $customfields as $customfield}
                                {$customfield.fieldname}: {$customfield.value}<br />
                            {/foreach}
                        {/if}
                    </address>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-sm-6 order-sm-last text-sm-right invoice-col right">
                    <strong>{lang key='paymentmethod'}</strong><br>
                    <span class="small-text float-sm-right" data-role="paymethod-info">
                        {if $status eq "Unpaid" && $allowchangegateway}
                            <form method="post" action="{$smarty.server.PHP_SELF}?id={$invoiceid}" class="form-inline">
    <input type="hidden" name="token" value="{$token}" />
                                {$tokenInput}
                                <select name="gateway" class="custom-select" onchange="submit()">
                                    {foreach $availableGateways as $gatewayModule => $gatewayName}
                                        <option value="{$gatewayModule}"{if $gatewayModule == $selectedGateway} selected="selected"{/if}>{$gatewayName}</option>
                                    {/foreach}
                                </select>
                            </form>
                        {else}
                            {$paymentmethod}{if $paymethoddisplayname} ({$paymethoddisplayname}){/if}
                        {/if}
                    </span>
                    <br /><br />
                </div>
                <div class="col-12 col-sm-6 invoice-col">
                    <strong>{lang key='invoicesdatecreated'}</strong><br>
                    <span class="small-text">
                        {$date}<br><br>
                    </span>
                </div>
            </div>

            <br />

            {if $manualapplycredit}
                <div class="card mb-3">
                    <div class="card-header bg-success text-white">
                        <h3 class="card-subtitle"><strong>{lang key='invoiceaddcreditapply'}</strong></h3>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{$smarty.server.PHP_SELF}?id={$invoiceid}">
    <input type="hidden" name="token" value="{$token}" />
                            <input type="hidden" name="applycredit" value="true" />
                            {lang key='invoiceaddcreditdesc1'} <strong>{$totalcredit}</strong>. {lang key='invoiceaddcreditdesc2'}. {lang key='invoiceaddcreditamount'}:
                            <div class="row">
                                <div class="col-8 offset-2 col-sm-4 offset-sm-4">
                                    <div class="input-group">
                                        <input type="text" name="creditamount" value="{$creditamount}" class="form-control" />
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-success" id="btnInvoiceAddCreditApply">
                                                {lang key='invoiceaddcreditapply'}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            {/if}

            {if $notes}
                {include file="$template/includes/panel.tpl" type="info" headerTitle="{lang key='invoicesnotes'}" bodyContent=$notes}
            {/if}

            <div class="card bg-default">
                <div class="card-header">
                    <h3 class="card-title mb-0 font-size-24"><strong>{lang key='invoicelineitems'}</strong></h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <td><strong>{lang key='invoicesdescription'}</strong></td>
                                <td width="20%" class="text-center"><strong>{lang key='invoicesamount'}</strong></td>
                            </tr>
                        </thead>
                        <tbody>
                        {foreach $invoiceitems as $item}
                            <tr>
                                <td>{$item.description}{if $item.taxed eq "true"} *{/if}</td>
                                <td class="text-center">{$item.amount}</td>
                            </tr>
                        {/foreach}
                        <tr>
                            <td class="total-row text-right"><strong>{lang key='invoicessubtotal'}</strong></td>
                            <td class="total-row text-center">{$subtotal}</td>
                        </tr>
                        {if $taxname}
                            <tr>
                                <td class="total-row text-right"><strong>{$taxrate}% {$taxname}</strong></td>
                                <td class="total-row text-center">{$tax}</td>
                            </tr>
                        {/if}
                        {if $taxname2}
                            <tr>
                                <td class="total-row text-right"><strong>{$taxrate2}% {$taxname2}</strong></td>
                                <td class="total-row text-center">{$tax2}</td>
                            </tr>
                        {/if}
                        <tr>
                            <td class="total-row text-right"><strong>{lang key='invoicestotal'}</strong></td>
                            <td class="total-row text-center">{$invoiceamount}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {if $taxrate}
                <p>* {lang key='invoicestaxindicator'}</p>
            {/if}

            <hr />

            <div class="row w-100 mx-auto mb-3">
                <div class="card w-100">
                    <div class="card-title py-1 px-2 text-white mb-0 font-weight-bold bg-info">
                        {lang key='billing.ledger.title'}
                    </div>
                    <div class="card-text table-responsive transactions-container">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <td class="text-center font-weight-bold">{lang key='billing.ledger.date'}</td>
                                    <td class="text-center font-weight-bold">{lang key='billing.ledger.type'}</td>
                                    <td class="text-center font-weight-bold">{lang key='billing.ledger.reference'}</td>
                                    <td class="text-center font-weight-bold">{lang key='invoicestransamount'}</td>
                                </tr>
                            </thead>
                            <tbody>
                                {foreach $transactions as $transaction}
                                    <tr>
                                        <td class="text-center">{$transaction.date}</td>
                                        <td class="text-center">
                                            {if $transaction.gateway}
                                                {$transaction.gateway} &mdash;
                                            {/if}
                                            {$transaction.typeLabel}
                                        </td>
                                        <td class="text-center">
                                            {if $transaction.referenceHref}
                                                <a href="{$transaction.referenceHref}" target="_blank">
                                            {/if}
                                            {if $transaction.isCreditNote}
                                                {lang key='billing.creditnote'}
                                            {elseif $transaction.isDebitNote}
                                                {lang key='billing.debitnote'}
                                            {/if}
                                            {$transaction.referenceId|truncate:24:"...":false:true}
                                            {if $transaction.referenceHref}
                                                </a>
                                            {/if}
                                        </td>
                                        <td class="text-center">{$transaction.amount}</td>
                                    </tr>
                                {foreachelse}
                                    <tr>
                                        <td class="text-center" colspan="4">{lang key='invoicestransnonefound'}</td>
                                    </tr>
                                {/foreach}
                                <tr>
                                    <td class="total-row text-right font-weight-bold" colspan="3">{lang key='invoicesbalance'}</td>
                                    <td class="total-row text-center">{$balance}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {if isset($invoiceQrHtml) && !empty($invoiceQrHtml)}
                <div class="invoice-qr-wrapper mt-3 mb-4">
                    {$invoiceQrHtml}
                </div>
            {/if}

            <div class="float-right btn-group btn-group-sm d-print-none">
                <a href="javascript:window.print()" class="btn btn-default"><i class="fas fa-print"></i> {lang key='print'}</a>
                <a href="dl.php?type=i&amp;id={$invoiceid}" class="btn btn-default"><i class="fas fa-download"></i> {lang key='invoicesdownload'}</a>
            </div>

        {/if}

    </div>

    <p class="text-center d-print-none"><a href="clientarea.php?action=invoices">{lang key='invoicesbacktoclientarea'}</a></p>

    <!-- Invoice & Service Cancellation Modal -->
    <div class="modal fade" id="modalCancelInvoice" tabindex="-1" role="dialog" aria-hidden="true" style="display:none; z-index:100050;">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 16px; border: 1px solid #fee2e2; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
                <div class="modal-header" style="background: #fef2f2; border-bottom: 1px solid #fee2e2; border-top-left-radius: 16px; border-top-right-radius: 16px;">
                    <h5 class="modal-title font-weight-bold" style="color: #991b1b;">
                        <i class="fas fa-exclamation-triangle mr-1"></i> Cancel Invoice #{$invoicenum}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-2 text-dark font-weight-semibold" style="font-size: 15px;">
                        Are you sure you want to cancel this unpaid invoice?
                    </p>
                    <div class="alert alert-warning p-3 small mb-3" style="background: #fffbeb; border: 1px solid #fde68a; color: #92400e; border-radius: 8px;">
                        <i class="fas fa-info-circle mr-1"></i> <strong>Important:</strong> Cancelling this invoice will also cancel any pending hosting services or domain orders associated with it. You will no longer be required to pay this invoice.
                    </div>
                    <div class="form-group mb-0">
                        <label for="cancelReasonInput" class="small font-weight-bold text-muted">Reason for cancellation (Optional):</label>
                        <textarea class="form-control" id="cancelReasonInput" rows="2" placeholder="e.g., Ordered by mistake / Don't need this service anymore" style="border-radius: 8px; font-size: 13.5px;"></textarea>
                    </div>
                    <div id="cancelInvoiceAlert" class="mt-3" style="display: none;"></div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #f1f5f9;">
                    <button type="button" class="btn btn-light btn-sm font-weight-bold px-3" data-dismiss="modal" id="btnCloseCancelModal" style="border-radius: 8px;">Keep Invoice</button>
                    <button type="button" class="btn btn-danger btn-sm font-weight-bold px-3" id="btnConfirmCancelInvoice" onclick="executeInvoiceCancellation({$invoiceid})" style="border-radius: 8px; background: #dc2626; border-color: #dc2626;">
                        <span id="cancelBtnSpinner" class="spinner-border spinner-border-sm mr-1" style="display: none;" role="status"></span>
                        <i class="fas fa-times-circle mr-1" id="cancelBtnIcon"></i> Yes, Cancel Invoice &amp; Services
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
    function openInvoiceCancelModal() {
        if (typeof jQuery !== 'undefined' && typeof jQuery.fn.modal !== 'undefined') {
            jQuery('#modalCancelInvoice').modal('show');
        } else {
            var modal = document.getElementById('modalCancelInvoice');
            if (modal) {
                modal.style.display = 'block';
                modal.classList.add('show');
            }
        }
    }

    function executeInvoiceCancellation(invoiceId) {
        var btn = document.getElementById('btnConfirmCancelInvoice');
        var spinner = document.getElementById('cancelBtnSpinner');
        var icon = document.getElementById('cancelBtnIcon');
        var reason = document.getElementById('cancelReasonInput').value;
        var alertBox = document.getElementById('cancelInvoiceAlert');

        btn.disabled = true;
        if (spinner) spinner.style.display = 'inline-block';
        if (icon) icon.style.display = 'none';

        var formData = new FormData();
        formData.append('action', 'cancel_invoice');
        formData.append('invoice_id', invoiceId);
        formData.append('reason', reason);

        fetch(whmcsBaseUrl + '/invoice_action.php', {
            method: 'POST',
            body: formData
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (data.status === 'success') {
                alertBox.className = 'alert alert-success p-2 small';
                alertBox.innerHTML = '<i class="fas fa-check-circle mr-1"></i> ' + data.message;
                alertBox.style.display = 'block';
                setTimeout(function() {
                    window.location.reload();
                }, 1200);
            } else {
                alertBox.className = 'alert alert-danger p-2 small';
                alertBox.innerHTML = '<i class="fas fa-exclamation-circle mr-1"></i> ' + (data.message || 'Failed to cancel invoice.');
                alertBox.style.display = 'block';
                btn.disabled = false;
                if (spinner) spinner.style.display = 'none';
                if (icon) icon.style.display = 'inline-block';
            }
        })
        .catch(function(err) {
            alertBox.className = 'alert alert-danger p-2 small';
            alertBox.innerHTML = '<i class="fas fa-exclamation-circle mr-1"></i> Network error. Please try again.';
            alertBox.style.display = 'block';
            btn.disabled = false;
            if (spinner) spinner.style.display = 'none';
            if (icon) icon.style.display = 'inline-block';
        });
    }
    </script>

</body>
</html>
