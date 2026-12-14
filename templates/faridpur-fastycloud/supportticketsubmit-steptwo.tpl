<form method="post" action="{$smarty.server.PHP_SELF}?step=3" enctype="multipart/form-data" role="form">
    <input type="hidden" name="token" value="{$token}" />

<div class="ph-table-card p-4 mb-4">
    <div>
        <h4 class="font-weight-bold text-dark mb-3">{lang key="createNewSupportRequest"}</h4>

        {if $errormessage}
            {include file="$template/includes/alert.tpl" type="error" errorshtml=$errormessage}
        {/if}

        <div class="row">
            <div class="form-group col-md-4">
                <label for="inputName">{lang key='supportticketsclientname'}</label>
                <input type="text" name="name" id="inputName" value="{$name}" class="form-control{if $loggedin} disabled{/if}"{if $loggedin} disabled="disabled"{/if} />
            </div>
            <div class="form-group col-md-5">
                <label for="inputEmail">{lang key='supportticketsclientemail'}</label>
                <input type="email" name="email" id="inputEmail" value="{$email}" class="form-control{if $loggedin} disabled{/if}"{if $loggedin} disabled="disabled"{/if} />
            </div>
        </div>
        <div class="row">
            <div class="form-group col-md-10">
                <label for="inputSubject">{lang key='supportticketsticketsubject'}</label>
                <input type="text" name="subject" id="inputSubject" value="{$subject}" class="form-control" />
            </div>
        </div>
        <div class="row">
            <div class="form-group col-md-3">
                <label for="inputDepartment">{lang key='supportticketsdepartment'}</label>
                <select name="deptid" id="inputDepartment" class="form-control" onchange="refreshCustomFields(this)">
                    {foreach $departments as $department}
                        <option value="{$department.id}"{if $department.id eq $deptid} selected="selected"{/if}>
                            {$department.name}
                        </option>
                    {/foreach}
                </select>
            </div>
            {if $relatedservices}
                <div class="form-group col-md-5">
                    <label for="inputRelatedService">{lang key='relatedservice'}</label>
                    <select name="relatedservice" id="inputRelatedService" class="form-control">
                        <option value="">{lang key='none'}</option>
                        {foreach $relatedservices as $relatedservice}
                            <option value="{$relatedservice.id}"{if $relatedservice.id eq $selectedservice} selected="selected"{/if}>
                                {$relatedservice.name} ({$relatedservice.status})
                            </option>
                        {/foreach}
                    </select>
                </div>
            {/if}
            <div class="form-group col-md-3">
                <label for="inputPriority">{lang key='supportticketspriority'}</label>
                <select name="urgency" id="inputPriority" class="form-control">
                    <option value="High"{if $urgency eq "High"} selected="selected"{/if}>
                        {lang key='supportticketsticketurgencyhigh'}
                    </option>
                    <option value="Medium"{if $urgency eq "Medium" || !$urgency} selected="selected"{/if}>
                        {lang key='supportticketsticketurgencymedium'}
                    </option>
                    <option value="Low"{if $urgency eq "Low"} selected="selected"{/if}>
                        {lang key='supportticketsticketurgencylow'}
                    </option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="inputMessage" class="mb-0 font-weight-bold">{lang key='contactmessage'}</label>
                <div class="btn-group btn-group-sm" role="group" aria-label="Height Controls">
                    <button type="button" class="btn btn-outline-secondary py-0 px-2" style="font-size: 11px; border-radius: 4px 0 0 4px;" onclick="adjustTicketTextareaHeight('inputMessage', 100)" title="Increase Editor Height">
                        <i class="fas fa-expand-alt mr-1"></i> Expand Editor
                    </button>
                    <button type="button" class="btn btn-outline-secondary py-0 px-2" style="font-size: 11px; border-radius: 0 4px 4px 0;" onclick="adjustTicketTextareaHeight('inputMessage', -100)" title="Decrease Editor Height">
                        <i class="fas fa-compress-alt mr-1"></i> Compact
                    </button>
                </div>
            </div>
            <textarea name="message" id="inputMessage" rows="12" class="form-control markdown-editor" style="min-height: 240px !important; height: 260px; resize: vertical !important;" data-auto-save-name="client_ticket_open">{$message}</textarea>
        </div>

        <div class="form-group">
            <label for="inputAttachments">{lang key='supportticketsticketattachments'}</label>
            <div class="input-group mb-1 attachment-group">
                <div class="custom-file">
                    <label class="custom-file-label text-truncate" for="inputAttachment1" data-default="Choose file">
                        {lang key='chooseFile'}
                    </label>
                    <input type="file" class="custom-file-input" name="attachments[]" id="inputAttachment1">
                </div>
                <div class="input-group-append">
                    <button class="btn btn-default" type="button" id="btnTicketAttachmentsAdd">
                        <i class="fas fa-plus"></i>
                        {lang key='addmore'}
                    </button>
                </div>
            </div>
            <div class="file-upload w-hidden">
                <div class="input-group mb-1 attachment-group">
                    <div class="custom-file">
                        <label class="custom-file-label text-truncate">
                            {lang key='chooseFile'}
                        </label>
                        <input type="file" class="custom-file-input" name="attachments[]">
                    </div>
                </div>
            </div>
            <div id="fileUploadsContainer"></div>
            <div class="text-muted">
                <small>{lang key='supportticketsallowedextensions'}: {$allowedfiletypes}  ({lang key="maxFileSize" fileSize="$uploadMaxFileSize"})</small>
            </div>
        </div>

        <div id="customFieldsContainer">
            {include file="$template/supportticketsubmit-customfields.tpl"}
        </div>

        <div id="autoAnswerSuggestions" class="w-hidden"></div>

        <div class="text-center margin-bottom">
            {include file="$template/includes/captcha.tpl"}
        </div>

        <div class="text-center mt-4">
            <button type="submit" id="openTicketSubmit" class="btn btn-success disable-on-click{$captcha->getButtonClass($captchaForm)}" style="background: #059669; border: none; border-radius: 8px; padding: 10px 32px; font-weight: 700; font-size: 14px; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);">
                <i class="fas fa-paper-plane mr-1"></i> {lang key='supportticketsticketsubmit'}
            </button>
            <a href="supporttickets.php" class="btn btn-light ml-2" style="border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px 24px; font-weight: 600; font-size: 14px; color: #64748b;">
                {lang key='cancel'}
            </a>
        </div>

    </div>
</div>

</form>

{if $kbsuggestions}
    <script>
        jQuery(document).ready(function() {
            getTicketSuggestions();
        });
    </script>
{/if}

<script>
function adjustTicketTextareaHeight(id, delta) {
    var el = document.getElementById(id);
    if (!el) return;
    var currentHeight = el.offsetHeight || 260;
    var newHeight = Math.max(160, currentHeight + delta);
    el.style.setProperty('height', newHeight + 'px', 'important');
    el.style.setProperty('min-height', newHeight + 'px', 'important');
    var parent = el.closest('.md-editor');
    if (parent) {
        parent.style.height = 'auto';
    }
}
</script>

