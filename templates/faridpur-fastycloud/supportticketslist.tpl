{* FARIDPUR FASTYCLOUD - PUTULHOST-STYLE SUPPORT TICKETS *}

<div class="ph-filter-bar">
    <div></div> {* Spacer *}

    <div class="ph-actions-group">
        <a href="{$WEB_ROOT}/submitticket.php" class="ph-btn-order">
            <i class="fas fa-plus"></i> Open Ticket
        </a>
        <div class="ph-search-wrap">
            <i class="fas fa-search ph-search-icon"></i>
            <input type="text" id="phTicketSearch" class="ph-search-input" placeholder="Search tickets..." autocomplete="off">
        </div>
    </div>
</div>

<div class="ph-table-card">
    <div class="table-responsive">
        <table class="ph-table" id="phTicketsTable">
            <thead>
                <tr>
                    <th style="width: 22%;">{lang key='supportticketsdepartment'}</th>
                    <th style="width: 38%;">{lang key='supportticketssubject'}</th>
                    <th style="width: 15%;">{lang key='supportticketsstatus'}</th>
                    <th style="width: 15%;">{lang key='supportticketsticketlastupdated'}</th>
                    <th style="width: 10%; text-align: right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                {if empty($tickets)}
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <div style="font-size: 44px; color: #cbd5e1; margin-bottom: 14px;">
                                <i class="fas fa-ticket-alt"></i>
                            </div>
                            <h5 class="font-weight-bold text-dark mb-1">No Support Tickets Found</h5>
                            <p class="small text-muted mb-4">Have a question or need assistance? Open a support ticket and our team will help you promptly.</p>
                            <a href="{$WEB_ROOT}/submitticket.php" class="btn btn-sm btn-success" style="background: #059669; border: none; border-radius: 8px; padding: 10px 22px; font-weight: 700; font-size: 13.5px; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);">
                                <i class="fas fa-plus mr-1"></i> Open New Ticket
                            </a>
                        </td>
                    </tr>
                {else}
                    {foreach $tickets as $ticket}
                        {assign var="rawSt" value=$ticket.statusClass|default:$ticket.status|strtolower}
                        <tr class="ph-ticket-table-row" data-search="{$ticket.tid} {$ticket.subject|lower} {$ticket.department|lower}">
                            <td>
                                <span class="font-weight-semibold text-dark">{$ticket.department}</span>
                            </td>
                            <td>
                                <a href="viewticket.php?tid={$ticket.tid}&amp;c={$ticket.c}" class="text-dark font-weight-bold" style="text-decoration: none;">
                                    <span class="text-success font-weight-bold mr-1">#{$ticket.tid}</span>
                                    <span class="{if $ticket.unread}font-weight-bold text-dark{/if}">{$ticket.subject|escape}</span>
                                </a>
                            </td>
                            <td>
                                <span class="ph-status-pill">
                                    <span class="ph-status-dot {$rawSt}"></span>
                                    {$ticket.status|strip_tags}
                                </span>
                            </td>
                            <td>
                                <span class="small text-muted font-weight-semibold">{$ticket.lastreply}</span>
                            </td>
                            <td style="text-align: right;">
                                <a href="viewticket.php?tid={$ticket.tid}&amp;c={$ticket.c}" class="ph-btn-manage">
                                    <i class="fas fa-eye"></i> VIEW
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
    jQuery("#phTicketSearch").on("input keyup", function() {
        var query = jQuery(this).val().toLowerCase().trim();
        jQuery(".ph-ticket-table-row").each(function() {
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
