{* FARIDPUR FASTYCLOUD - PUTULHOST-STYLE MY DOMAINS *}

{if $warnings}
    {include file="$template/includes/alert.tpl" type="warning" msg=$warnings textcenter=true}
{/if}

<div class="ph-filter-bar">
    <div class="ph-filter-pills">
        <button type="button" class="ph-pill-btn active" data-filter="all">
            All <span class="ph-pill-count">{if $domainCounts.all}{$domainCounts.all}{else}{$domains|count}{/if}</span>
        </button>
        <button type="button" class="ph-pill-btn" data-filter="active">
            Active <span class="ph-pill-count">{$domainCounts.active|default:0}</span>
        </button>
        <button type="button" class="ph-pill-btn" data-filter="expired">
            Expired <span class="ph-pill-count">{$domainCounts.expired|default:0}</span>
        </button>
        <button type="button" class="ph-pill-btn" data-filter="pending">
            Pending <span class="ph-pill-count">{$domainCounts.pending|default:0}</span>
        </button>
    </div>

    <div class="ph-actions-group">
        <a href="{$WEB_ROOT}/cart.php?a=add&amp;domain=register" class="ph-btn-order">
            <i class="fas fa-plus"></i> Order Domains
        </a>
        <a href="{$WEB_ROOT}/cart.php?a=add&amp;domain=transfer" class="ph-btn-order">
            <i class="fas fa-exchange-alt"></i> Transfer Domain
        </a>
        <div class="ph-search-wrap">
            <i class="fas fa-search ph-search-icon"></i>
            <input type="text" id="phDomainSearch" class="ph-search-input" placeholder="Search domains..." autocomplete="off">
        </div>
    </div>
</div>

<div class="ph-table-card">
    <div class="table-responsive">
        <table class="ph-table" id="phDomainsTable">
            <thead>
                <tr>
                    <th style="width: 28%;">DOMAIN NAME</th>
                    <th style="width: 22%;">NEXT DUE DATE</th>
                    <th style="width: 22%;">EXPIRY DATE</th>
                    <th style="width: 14%;">STATUS</th>
                    <th style="width: 14%; text-align: right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                {if empty($domains)}
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <div style="font-size: 40px; color: #cbd5e1; margin-bottom: 12px;"><i class="fas fa-globe"></i></div>
                            <h5 class="font-weight-bold text-dark">No Domains Registered Yet</h5>
                            <p class="small text-muted mb-3">You do not have any registered domains in your account.</p>
                            <a href="{$WEB_ROOT}/cart.php?a=add&amp;domain=register" class="btn btn-sm btn-success" style="background: #059669; border-radius: 6px; padding: 6px 16px; font-weight: 700;">+ Order Domains</a>
                        </td>
                    </tr>
                {else}
                    {foreach $domains as $domain}
                        {assign var="rawSt" value=$domain.rawstatus|default:$domain.status|strtolower}
                        <tr class="ph-domain-table-row" data-status="{$rawSt}" data-search="{$domain.domain|lower}">
                            <td>
                                <div>
                                    <div class="font-weight-bold text-dark" style="font-size: 14px;">{$domain.domain}</div>
                                    {if $domain.normalisedExpiryDate}
                                        {assign var="expTimestamp" value=$domain.normalisedExpiryDate|strtotime}
                                        {assign var="diffDays" value=(($expTimestamp - $smarty.now) / 86400)|ceil}
                                        {if $diffDays > 0}
                                            <span class="ph-badge-days{if $diffDays <= 30} urgent{/if}">{$diffDays} Days Left</span>
                                        {elseif $diffDays == 0}
                                            <span class="ph-badge-days urgent">Expires Today</span>
                                        {else}
                                            <span class="ph-badge-days urgent">Expired</span>
                                        {/if}
                                    {/if}
                                </div>
                            </td>
                            <td>
                                <span class="font-weight-semibold text-dark">
                                    {if $domain.normalisedNextDueDate}{$domain.normalisedNextDueDate|date_format:"%d-%m-%Y"}{else}{$domain.nextduedate}{/if}
                                </span>
                            </td>
                            <td>
                                <span class="font-weight-semibold text-dark">
                                    {if $domain.normalisedExpiryDate}{$domain.normalisedExpiryDate|date_format:"%d-%m-%Y"}{else}{$domain.expirydate}{/if}
                                </span>
                            </td>
                            <td>
                                <span class="ph-status-pill">
                                    <span class="ph-status-dot {$rawSt}"></span>
                                    {$domain.statustext|default:$domain.status}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <a href="{$WEB_ROOT}/clientarea.php?action=domaindetails&amp;id={$domain.id}" class="ph-btn-manage-solid">
                                    MANAGE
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
    var activeDomainFilter = "all";

    jQuery(".ph-pill-btn").on("click", function() {
        jQuery(".ph-pill-btn").removeClass("active");
        jQuery(this).addClass("active");
        activeDomainFilter = jQuery(this).data("filter");
        applyDomainFilters();
    });

    jQuery("#phDomainSearch").on("input keyup", function() {
        applyDomainFilters();
    });

    function applyDomainFilters() {
        var query = jQuery("#phDomainSearch").val().toLowerCase().trim();
        jQuery(".ph-domain-table-row").each(function() {
            var row = jQuery(this);
            var status = row.data("status");
            var searchData = row.data("search") || "";

            var matchesStatus = (activeDomainFilter === "all" || status === activeDomainFilter);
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
