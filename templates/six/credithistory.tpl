<style>
.ph-credit-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-top: 15px;
    margin-bottom: 24px;
}
@media (max-width: 991px) {
    .ph-credit-stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 575px) {
    .ph-credit-stats-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<!-- 4 Credit Stat Cards -->
<div class="ph-credit-stats-grid">
    <!-- AVAILABLE BALANCE -->
    <div class="ph-inv-stat-card">
        <div class="ph-inv-stat-icon paid">
            <i class="fas fa-wallet"></i>
        </div>
        <div class="ph-inv-stat-meta">
            <div class="ph-inv-stat-title">AVAILABLE BALANCE</div>
            <div class="ph-inv-stat-num text-success" style="font-size: 16px;">
                {$creditStats.balanceFormatted|default:'TK 0.00 BDT'}
            </div>
        </div>
    </div>

    <!-- TOTAL DEPOSITED -->
    <div class="ph-inv-stat-card">
        <div class="ph-inv-stat-icon total">
            <i class="fas fa-arrow-circle-down"></i>
        </div>
        <div class="ph-inv-stat-meta">
            <div class="ph-inv-stat-title">TOTAL DEPOSITED</div>
            <div class="ph-inv-stat-num text-dark">
                {$creditStats.totalDepositedFormatted|default:'TK 0.00 BDT'}
                <div class="small text-muted font-weight-normal" style="font-size: 11px;">{$creditStats.depositedCount|default:0} deposit(s)</div>
            </div>
        </div>
    </div>

    <!-- TOTAL CREDIT USED -->
    <div class="ph-inv-stat-card">
        <div class="ph-inv-stat-icon unpaid">
            <i class="fas fa-arrow-circle-up"></i>
        </div>
        <div class="ph-inv-stat-meta">
            <div class="ph-inv-stat-title">TOTAL CREDIT USED</div>
            <div class="ph-inv-stat-num text-danger">
                {$creditStats.totalUsedFormatted|default:'TK 0.00 BDT'}
                <div class="small text-muted font-weight-normal" style="font-size: 11px;">{$creditStats.usedCount|default:0} deduction(s)</div>
            </div>
        </div>
    </div>

    <!-- TOTAL TRANSACTIONS -->
    <div class="ph-inv-stat-card">
        <div class="ph-inv-stat-icon cancelled">
            <i class="fas fa-receipt"></i>
        </div>
        <div class="ph-inv-stat-meta">
            <div class="ph-inv-stat-title">TRANSACTIONS</div>
            <div class="ph-inv-stat-num text-secondary">
                {$creditStats.totalTransactions|default:0}
                <div class="small text-muted font-weight-normal" style="font-size: 11px;">Total Entries</div>
            </div>
        </div>
    </div>
</div>

<!-- Toolbar: Search Bar & Add Funds Button -->
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3" style="gap: 12px;">
    <div>
        <h5 class="font-weight-bold text-dark mb-1" style="font-size: 16px;">
            <i class="fas fa-history text-success mr-1"></i> Credit &amp; Usages History
        </h5>
        <p class="text-muted small mb-0">Detailed breakdown of all your fund deposits, automatic invoice payments, and credit usage.</p>
    </div>
    <div class="d-flex align-items-center flex-wrap gap-2" style="gap: 10px;">
        <div class="ph-search-wrap">
            <i class="fas fa-search ph-search-icon"></i>
            <input type="text" id="phCreditSearch" class="ph-search-input" placeholder="Search credit history..." autocomplete="off">
        </div>
        <a href="{$WEB_ROOT}/clientarea.php?action=addfunds" class="btn btn-sm btn-success font-weight-bold px-3 py-2" style="background: #059669; border: none; border-radius: 8px; font-size: 13.5px; box-shadow: 0 2px 6px rgba(5,150,105,0.25);">
            <i class="fas fa-plus-circle mr-1"></i> Add Funds
        </a>
    </div>
</div>

<!-- Table Card -->
<div class="ph-table-card">
    <div class="table-responsive">
        <table class="ph-table" id="phCreditTable">
            <thead>
                <tr>
                    <th style="width: 14%;">DATE</th>
                    <th style="width: 18%;">TYPE</th>
                    <th style="width: 34%;">DESCRIPTION / USAGE</th>
                    <th style="width: 18%;">AMOUNT</th>
                    <th style="width: 16%; text-align: right;">RELATED INVOICE</th>
                </tr>
            </thead>
            <tbody>
                {if empty($credits)}
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <div style="font-size: 44px; color: #cbd5e1; margin-bottom: 12px;"><i class="fas fa-receipt"></i></div>
                            <h5 class="font-weight-bold text-dark">No Credit History Found</h5>
                            <p class="small text-muted mb-3">You have not made any credit deposits or usages yet.</p>
                            <a href="{$WEB_ROOT}/clientarea.php?action=addfunds" class="btn btn-sm btn-success font-weight-bold px-3 py-2" style="background: #059669; border-radius: 8px;">
                                <i class="fas fa-plus-circle mr-1"></i> Add Funds Now
                            </a>
                        </td>
                    </tr>
                {else}
                    {foreach $credits as $credit}
                        <tr class="ph-credit-row" data-search="{$credit.description|lower} {$credit.original_description|lower} {$credit.type|lower} {$credit.invoice_num|lower} {$credit.date|lower}">
                            <td>
                                <span class="text-dark font-weight-semibold" style="font-size: 13.5px;">
                                    <i class="far fa-calendar-alt text-muted mr-1"></i> {$credit.date}
                                </span>
                            </td>
                            <td>
                                {if $credit.is_positive}
                                    <span class="badge" style="background: #ecfdf5; color: #059669; font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 6px; border: 1px solid #a7f3d0;">
                                        <i class="fas fa-arrow-down mr-1"></i> Credit Added
                                    </span>
                                {else}
                                    <span class="badge" style="background: #fef2f2; color: #dc2626; font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 6px; border: 1px solid #fecaca;">
                                        <i class="fas fa-arrow-up mr-1"></i> Credit Used
                                    </span>
                                {/if}
                            </td>
                            <td>
                                <div class="font-weight-bold text-dark" style="font-size: 13.5px;">
                                    {$credit.description}
                                </div>
                                {if $credit.original_description != $credit.description}
                                    <div class="text-muted small" style="font-size: 11.5px;">
                                        {$credit.original_description}
                                    </div>
                                {/if}
                            </td>
                            <td>
                                {if $credit.is_positive}
                                    <span class="font-weight-bold" style="color: #059669; font-size: 14.5px;">
                                        {$credit.amount_formatted}
                                    </span>
                                {else}
                                    <span class="font-weight-bold" style="color: #dc2626; font-size: 14.5px;">
                                        {$credit.amount_formatted}
                                    </span>
                                {/if}
                            </td>
                            <td style="text-align: right;">
                                {if $credit.invoice_id}
                                    <a href="viewinvoice.php?id={$credit.invoice_id}" class="btn btn-sm btn-outline-success font-weight-bold" style="border-radius: 6px; padding: 4px 10px; font-size: 12px;">
                                        <i class="fas fa-file-invoice mr-1"></i> #{$credit.invoice_num}
                                    </a>
                                {elseif $credit.invoice_num}
                                    <span class="badge badge-light border text-dark font-weight-bold" style="font-size: 12px; padding: 4px 8px;">
                                        #{$credit.invoice_num}
                                    </span>
                                {else}
                                    <span class="text-muted small">-</span>
                                {/if}
                            </td>
                        </tr>
                    {/foreach}
                {/if}
            </tbody>
        </table>
    </div>
</div>

{literal}
<script>
document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('phCreditSearch');
    if (!searchInput) return;

    searchInput.addEventListener('input', function() {
        var query = this.value.toLowerCase().trim();
        var rows = document.querySelectorAll('.ph-credit-row');
        var visibleCount = 0;

        rows.forEach(function(row) {
            var text = row.getAttribute('data-search') || row.textContent.toLowerCase();
            if (query === '' || text.indexOf(query) !== -1) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        var noRes = document.getElementById('noCreditSearchResult');
        if (visibleCount === 0 && query !== '') {
            if (!noRes) {
                var tbody = document.querySelector('#phCreditTable tbody');
                noRes = document.createElement('tr');
                noRes.id = 'noCreditSearchResult';
                noRes.innerHTML = '<td colspan="5" class="text-center py-4 text-muted"><i class="fas fa-search mr-2"></i>No matching credit records found for "<strong>' + query + '</strong>"</td>';
                tbody.appendChild(noRes);
            } else {
                noRes.style.display = '';
                noRes.querySelector('strong').textContent = query;
            }
        } else if (noRes) {
            noRes.style.display = 'none';
        }
    });
});
</script>
{/literal}
