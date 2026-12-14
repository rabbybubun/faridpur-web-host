<div class="ph-table-card p-4 mb-4">
    <div class="mb-4 pb-2 border-bottom">
        <h4 class="font-weight-bold text-dark mb-1">{lang key="createNewSupportRequest"}</h4>
        <p class="text-muted small mb-0">{lang key='supportticketsheader'}</p>
    </div>

    <div class="row">
        {foreach $departments as $num => $department}
            <div class="col-md-6 mb-3">
                <a href="{$smarty.server.PHP_SELF}?step=2&amp;deptid={$department.id}" class="d-block p-4 text-decoration-none ph-dept-card" style="border: 1.5px solid #e2e8f0; border-radius: 12px; transition: all 0.2s ease; background: #ffffff;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center">
                            <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(5, 150, 105, 0.1); color: #059669; display: flex; align-items: center; justify-content: center; font-size: 18px; margin-right: 14px;">
                                <i class="fas fa-headset"></i>
                            </div>
                            <h5 class="font-weight-bold text-dark mb-0" style="font-size: 16px;">{$department.name}</h5>
                        </div>
                        <i class="fas fa-arrow-right text-success"></i>
                    </div>
                    {if $department.description}
                        <p class="text-muted small mb-0" style="margin-left: 58px;">{$department.description}</p>
                    {/if}
                </a>
            </div>
        {foreachelse}
            <div class="col-12">
                {include file="$template/includes/alert.tpl" type="info" msg="{lang key='nosupportdepartments'}" textcenter=true}
            </div>
        {/foreach}
    </div>
</div>
