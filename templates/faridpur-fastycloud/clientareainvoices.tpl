{* FARIDPUR FASTYCLOUD - PUTULHOST-STYLE MY INVOICES *}

<!-- 5 Summary Stat Cards across top -->
<div class="ph-invoice-stats-grid">
    <!-- TOTAL -->
    <div class="ph-inv-stat-card">
        <div class="ph-inv-stat-icon total">
            <i class="fas fa-file-invoice"></i>
        </div>
        <div class="ph-inv-stat-meta">
            <div class="ph-inv-stat-title">TOTAL</div>
            <div class="ph-inv-stat-num">
                {$invoiceStats.totalCount|default:0} <small class="text-muted">({$invoiceStats.totalAmount|default:'TK 0.00'})</small>
            </div>
        </div>
    </div>

    <!-- UNPAID -->
    <div class="ph-inv-stat-card">
        <div class="ph-inv-stat-icon unpaid">
            <i class="fas fa-exclamation-circle"></i>
        </div>
        <div class="ph-inv-stat-meta">
            <div class="ph-inv-stat-title">UNPAID</div>
            <div class="ph-inv-stat-num text-danger">
                {$invoiceStats.unpaidCount|default:0} <small class="text-muted">({$invoiceStats.unpaidAmount|default:'TK 0.00'})</small>
            </div>
        </div>
    </div>

    <!-- PAID -->
    <div class="ph-inv-stat-card">
        <div class="ph-inv-stat-icon paid">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="ph-inv-stat-meta">
            <div class="ph-inv-stat-title">PAID</div>
            <div class="ph-inv-stat-num text-success">
                {$invoiceStats.paidCount|default:0} <small class="text-muted">({$invoiceStats.paidAmount|default:'TK 0.00'})</small>
            </div>
        </div>
    </div>

    <!-- CANCELLED -->
    <div class="ph-inv-stat-card">
        <div class="ph-inv-stat-icon cancelled">
            <i class="fas fa-history"></i>
        </div>
        <div class="ph-inv-stat-meta">
            <div class="ph-inv-stat-title">CANCELLED</div>
            <div class="ph-inv-stat-num text-muted">
                {$invoiceStats.cancelledCount|default:0} <small class="text-muted">({$invoiceStats.cancelledAmount|default:'TK 0.00'})</small>
            </div>
        </div>
    </div>

    <!-- REFUNDED -->
    <div class="ph-inv-stat-card">
        <div class="ph-inv-stat-icon refunded">
            <i class="fas fa-undo"></i>
        </div>
        <div class="ph-inv-stat-meta">
            <div class="ph-inv-stat-title">REFUNDED</div>
            <div class="ph-inv-stat-num text-info">
                {$invoiceStats.refundedCount|default:0} <small class="text-muted">({$invoiceStats.refundedAmount|default:'TK 0.00'})</small>
            </div>
        </div>
    </div>
</div>

<!-- Search Bar & Table Card -->
<div class="d-flex align-items-center justify-content-end mb-3">
    <div class="ph-search-wrap">
        <i class="fas fa-search ph-search-icon"></i>
        <input type="text" id="phInvoiceSearch" class="ph-search-input" placeholder="Search invoices..." autocomplete="off">
    </div>
</div>

<div class="ph-table-card">
    <div class="table-responsive">
        <table class="ph-table" id="phInvoicesTable">
            <thead>
                <tr>
                    <th style="width: 18%;">{lang key='invoicestitle'}</th>
                    <th style="width: 18%;">{lang key='invoicesdatecreated'}</th>
                    <th style="width: 18%;">{lang key='invoicesdatedue'}</th>
                    <th style="width: 18%;">{lang key='invoicestotal'}</th>
                    <th style="width: 14%;">{lang key='invoicesstatus'}</th>
                    <th style="width: 14%; text-align: right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                {if empty($invoices)}
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <div style="font-size: 40px; color: #cbd5e1; margin-bottom: 12px;"><i class="fas fa-file-invoice"></i></div>
                            <h5 class="font-weight-bold text-dark">No Invoices Found</h5>
                            <p class="small text-muted mb-0">You do not have any invoices generated yet.</p>
                        </td>
                    </tr>
                {else}
                    {foreach $invoices as $invoice}
                        {assign var="invStatus" value=$invoice.rawstatus|default:$invoice.statusClass|default:$invoice.status|strtolower}
                        <tr class="ph-invoice-row" data-search="{$invoice.invoicenum|lower} {$invStatus}">
                            <td>
                                <strong class="text-dark" style="font-size: 14px;">#{$invoice.invoicenum}</strong>
                            </td>
                            <td>
                                <span class="text-dark font-weight-semibold">{$invoice.datecreated}</span>
                            </td>
                            <td>
                                <span class="text-dark font-weight-semibold">{$invoice.datedue}</span>
                            </td>
                            <td>
                                <strong class="text-dark" style="font-size: 14px;">{$invoice.total}</strong>
                            </td>
                            <td>
                                <span class="ph-status-pill">
                                    <span class="ph-status-dot {$invStatus}"></span>
                                    {if isset($clientCancelledInvoices[$invoice.id]) || ($invStatus == 'cancelled' && $invoice.notes|stripos:'Cancelled by Client' !== false)}
                                        Cancelled (Client Request)
                                    {else}
                                        {$invoice.status}
                                    {/if}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <a href="{$WEB_ROOT}/viewinvoice.php?id={$invoice.id}" class="ph-btn-manage" target="_blank">
                                    <i class="fas fa-eye"></i> DETAILS
                                </a>
                            </td>
                        </tr>
                    {/foreach}
                {/if}
            </tbody>
        </table>
    </div>
</div>

<script>
jQuery(document).ready(function() {
    jQuery("#phInvoiceSearch").on("input keyup", function() {
        var query = jQuery(this).val().toLowerCase().trim();
        jQuery(".ph-invoice-row").each(function() {
            var row = jQuery(this);
            var searchData = row.data("search") || "";
            if (query === "" || searchData.indexOf(query) !== -1 || row.text().toLowerCase().indexOf(query) !== -1) {
                row.show();
            } else {
                row.hide();
            }
        });
    });
});
</script>
