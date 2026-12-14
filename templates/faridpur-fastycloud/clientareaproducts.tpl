{* FARIDPUR FASTYCLOUD - PUTULHOST-STYLE SERVICES LIST *}

<div class="ph-filter-bar">
    <div class="ph-filter-pills">
        <button type="button" class="ph-pill-btn active" data-filter="all">
            All <span class="ph-pill-count">{if $serviceCounts.all}{$serviceCounts.all}{else}{$services|count}{/if}</span>
        </button>
        <button type="button" class="ph-pill-btn" data-filter="active">
            Active <span class="ph-pill-count">{$serviceCounts.active|default:0}</span>
        </button>
        <button type="button" class="ph-pill-btn" data-filter="pending">
            Pending <span class="ph-pill-count">{$serviceCounts.pending|default:0}</span>
        </button>
        <button type="button" class="ph-pill-btn" data-filter="suspended">
            Suspended <span class="ph-pill-count">{$serviceCounts.suspended|default:0}</span>
        </button>
    </div>

    <div class="ph-actions-group">
        <a href="{$WEB_ROOT}/cart.php" class="ph-btn-order">
            <i class="fas fa-plus"></i> Order New Service
        </a>
        <div class="ph-search-wrap">
            <i class="fas fa-search ph-search-icon"></i>
            <input type="text" id="phServiceSearch" class="ph-search-input" placeholder="Search your services..." autocomplete="off">
        </div>
    </div>
</div>

<div class="ph-table-card">
    <div class="table-responsive">
        <table class="ph-table" id="phServicesTable">
            <thead>
                <tr>
                    <th style="width: 38%;">{lang key='orderproduct'}</th>
                    <th style="width: 20%;">{lang key='clientareaaddonpricing'}</th>
                    <th style="width: 18%;">{lang key='clientareahostingnextduedate'}</th>
                    <th style="width: 12%;">{lang key='clientareastatus'}</th>
                    <th style="width: 12%; text-align: right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                {if empty($services)}
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <div style="font-size: 40px; color: #cbd5e1; margin-bottom: 12px;"><i class="fas fa-server"></i></div>
                            <h5 class="font-weight-bold text-dark">No Products or Services Found</h5>
                            <p class="small text-muted mb-3">You do not have any active hosting plans or services under your account.</p>
                            <a href="{$WEB_ROOT}/cart.php" class="btn btn-sm btn-success" style="background: #059669; border-radius: 6px; padding: 6px 16px; font-weight: 700;">+ Order Services</a>
                        </td>
                    </tr>
                {else}
                    {foreach $services as $service}
                        {assign var="rawSt" value=$service.rawstatus|default:$service.status|strtolower}
                        <tr class="ph-service-row" data-status="{$rawSt}" data-search="{$service.product|lower} {$service.domain|lower}">
                            <td>
                                <div class="ph-srv-col">
                                    <div class="ph-srv-icon">
                                        <i class="fas fa-cube"></i>
                                    </div>
                                    <div class="ph-srv-meta">
                                        <div class="ph-srv-title">{$service.product}</div>
                                        {if $service.domain}
                                            <a href="http://{$service.domain}" target="_blank" class="ph-srv-domain">{$service.domain}</a>
                                        {else}
                                            <span class="text-muted small">-</span>
                                        {/if}
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="ph-srv-price">{$service.amount}</div>
                                <div class="ph-srv-cycle">for {$service.billingcycle}</div>
                            </td>
                            <td>
                                <div class="ph-srv-date">{$service.nextduedate}</div>
                                {if $service.normalisedNextDueDate}
                                    {assign var="dueTimestamp" value=$service.normalisedNextDueDate|strtotime}
                                    {assign var="diffDays" value=(($dueTimestamp - $smarty.now) / 86400)|ceil}
                                    {if $diffDays > 0}
                                        <span class="ph-badge-days{if $diffDays <= 15} urgent{/if}">{$diffDays} Days Left</span>
                                    {elseif $diffDays == 0}
                                        <span class="ph-badge-days urgent">Due Today</span>
                                    {else}
                                        <span class="ph-badge-days urgent">Overdue</span>
                                    {/if}
                                {/if}
                            </td>
                            <td>
                                <span class="ph-status-pill">
                                    <span class="ph-status-dot {$rawSt}"></span>
                                    {if (isset($cancelledServicesList) && in_array($service.id, $cancelledServicesList)) || ($rawSt == 'cancelled' && ($service.notes|stripos:'Client' !== false || $service.status|stripos:'Client' !== false))}
                                        Cancelled (Client Request)
                                    {else}
                                        {$service.statustext|default:$service.status}
                                    {/if}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <a href="{$WEB_ROOT}/clientarea.php?action=productdetails&amp;id={$service.id}" class="ph-btn-manage">
                                    <i class="fas fa-cog"></i> Manage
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
    var activeFilter = "all";

    // Status Pill Filter
    jQuery(".ph-filter-pills .ph-pill-btn").on("click", function() {
        jQuery(".ph-filter-pills .ph-pill-btn").removeClass("active");
        jQuery(this).addClass("active");
        activeFilter = jQuery(this).data("filter");
        applyServiceFilters();
    });

    // Real-time Search
    jQuery("#phServiceSearch").on("input keyup", function() {
        applyServiceFilters();
    });

    function applyServiceFilters() {
        var query = jQuery("#phServiceSearch").val().toLowerCase().trim();
        jQuery(".ph-service-row").each(function() {
            var row = jQuery(this);
            var status = row.data("status");
            var searchData = row.data("search") || "";

            var matchesStatus = (activeFilter === "all" || status === activeFilter);
            var matchesQuery = (query === "" || searchData.indexOf(query) !== -1);

            if (matchesStatus && matchesQuery) {
                row.show();
            } else {
                row.hide();
            }
        });
    }
});
</script>
