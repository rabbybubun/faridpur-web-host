<div class="mb-3">
    <a href="clientarea.php?action=domaindetails&amp;id={$domainid}" class="btn btn-sm btn-outline-secondary font-weight-bold" style="border-radius: 6px; padding: 6px 14px;">
        <i class="fas fa-arrow-left mr-1"></i> Back to Domain Overview
    </a>
</div>

{if $successful}
    {include file="$template/includes/alert.tpl" type="success" msg="{lang key='changessavedsuccessfully'}" textcenter=true}
{/if}

{if $pending}
    {include file="$template/includes/alert.tpl" type="info" msg=$pendingMessage textcenter=true}
{/if}

{if $domainInformation && !$pending && $domainInformation->getIsIrtpEnabled() && $domainInformation->isContactChangePending()}
    {if $domainInformation->getPendingSuspension()}
        {include file="$template/includes/alert.tpl" type="warning" msg="<strong>{lang key='domains.verificationRequired'}</strong><br>{lang key='domains.newRegistration'}" textcenter=true}
    {else}
        {include file="$template/includes/alert.tpl" type="info" msg="<strong>{lang key='domains.contactChangePending'}</strong><br>{lang key='domains.contactsChanged'}" textcenter=true}
    {/if}
{/if}

{if $error}
    {include file="$template/includes/alert.tpl" type="error" msg=$error textcenter=true}
{/if}

<div class="card shadow-sm mb-4" style="border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden;">
    <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <h3 class="card-title font-weight-bold text-dark mb-0" style="font-size: 22px;">
                <i class="fas fa-address-card text-success mr-2"></i> {lang key='domaincontactinfo'}
            </h3>
        </div>

        <p class="text-muted mb-4" style="font-size: 14px; line-height: 1.6;">
            {lang key='whoisContactWarning'}
        </p>

        <form method="post" action="{$smarty.server.PHP_SELF}?action=domaincontacts" id="frmDomainContactModification">
            <input type="hidden" name="token" value="{$token}" />
            <input type="hidden" name="sub" value="save" />
            <input type="hidden" name="domainid" value="{$domainid}" />

            {if empty($contactdetails)}
                {$defaultContact = [
                    'First Name' => $clientsdetails.firstname,
                    'Last Name' => $clientsdetails.lastname,
                    'Company Name' => $clientsdetails.companyname,
                    'Email Address' => $clientsdetails.email,
                    'Address 1' => $clientsdetails.address1,
                    'Address 2' => $clientsdetails.address2,
                    'City' => $clientsdetails.city,
                    'State' => $clientsdetails.state,
                    'Postcode' => $clientsdetails.postcode,
                    'Country' => $clientsdetails.country,
                    'Phone Number' => $clientsdetails.phonenumber
                ]}
                {$contactdetails = [
                    'Registrant' => $defaultContact,
                    'Admin' => $defaultContact,
                    'Technical' => $defaultContact
                ]}
            {/if}

            <!-- Contact Type Navigation Tabs -->
            <ul class="nav nav-pills mb-4" role="tablist" style="gap: 8px; border-bottom: 2px solid #f1f5f9; padding-bottom: 12px;">
                {foreach $contactdetails as $contactdetail => $values}
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold px-4 py-2{if $values@first} active{/if}" id="tabSelector{$contactdetail}" data-toggle="tab" href="#tab{$contactdetail}" role="tab" style="border-radius: 8px; font-size: 14px;">
                            {if $contactdetail eq 'Registrant'}
                                <i class="fas fa-user mr-1"></i>
                            {elseif $contactdetail eq 'Admin'}
                                <i class="fas fa-user-shield mr-1"></i>
                            {elseif $contactdetail eq 'Technical'}
                                <i class="fas fa-tools mr-1"></i>
                            {else}
                                <i class="fas fa-id-badge mr-1"></i>
                            {/if}
                            {$contactdetail}
                        </a>
                    </li>
                {/foreach}
            </ul>

            <div class="tab-content">
                {foreach $contactdetails as $contactdetail => $values}
                    <div class="tab-pane fade{if $values@first} show active{/if}" id="tab{$contactdetail}" role="tabpanel">

                        <!-- Contact Source Selection Box -->
                        <div class="p-3 mb-4 rounded" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px;">
                            <div class="font-weight-bold text-dark mb-3" style="font-size: 14px;">
                                <i class="fas fa-user-check text-success mr-1"></i> Choose Contact Source
                            </div>

                            <!-- Option 1: Existing Contact -->
                            <div class="custom-control custom-radio mb-3">
                                <input type="radio" class="custom-control-input" name="wc[{$contactdetail}]" id="{$contactdetail}1" value="contact" onclick="useDefaultWhois('{$contactdetail}')" />
                                <label class="custom-control-label font-weight-bold text-dark" for="{$contactdetail}1" style="cursor: pointer;">
                                    {lang key='domaincontactusexisting'}
                                </label>
                            </div>

                            <div class="ml-4 mb-3" style="max-width: 500px;">
                                <select id="{$contactdetail}3" class="form-control custom-select {$contactdetail}defaultwhois" name="sel[{$contactdetail}]" onchange="applyWhoisProfile('{$contactdetail}', this.value)" disabled style="border-radius: 8px; border: 1px solid #cbd5e1; font-weight: 500;">
                                    <option value="u{$clientsdetails.userid}" selected>{lang key='domaincontactprimary'} ({$clientsdetails.firstname} {$clientsdetails.lastname})</option>
                                    {foreach $contacts as $contact}
                                        <option value="c{$contact.id}">{$contact.name} ({$contact.email})</option>
                                    {/foreach}
                                </select>
                            </div>

                            <!-- Option 2: Custom Information -->
                            <div class="custom-control custom-radio">
                                <input type="radio" class="custom-control-input" name="wc[{$contactdetail}]" id="{$contactdetail}2" value="custom" onclick="useCustomWhois('{$contactdetail}')" checked />
                                <label class="custom-control-label font-weight-bold text-dark" for="{$contactdetail}2" style="cursor: pointer;">
                                    {lang key='domaincontactusecustom'}
                                </label>
                            </div>
                        </div>

                        <!-- 2-Column Responsive Input Grid -->
                        <div class="row">
                            {foreach $values as $name => $value}
                                {$fieldKey = $name|lower|replace:' ':''}
                                <div class="col-md-6 col-12 mb-3">
                                    <label class="font-weight-bold text-secondary small mb-1">
                                        {if isset($contactdetailstranslations[$name]) && $contactdetailstranslations[$name]}
                                            {$contactdetailstranslations[$name]}
                                        {else}
                                            {$name}
                                        {/if}
                                    </label>
                                    <input type="text" 
                                           name="contactdetails[{$contactdetail}][{$name}]" 
                                           data-field-key="{$fieldKey}" 
                                           data-field-name="{$name}" 
                                           value="{$value}" 
                                           data-original-value="{$value}" 
                                           class="form-control {$contactdetail}customwhois field-{$contactdetail}-{$fieldKey}{if is_array($irtpFields) && array_key_exists($contactdetail, $irtpFields) && in_array($name, $irtpFields[$contactdetail])} irtp-field{/if}" 
                                           style="border-radius: 8px; border: 1px solid #cbd5e1; font-size: 14px; padding: 10px 14px;" />
                                </div>
                            {/foreach}
                        </div>

                    </div>
                {/foreach}
            </div>

            <div class="mt-4 pt-3 border-top d-flex align-items-center gap-2">
                {if $domainInformation && $irtpFields}
                    <input id="irtpOptOut" type="hidden" name="irtpOptOut" value="0">
                    <input id="irtpOptOutReason" type="hidden" name="irtpOptOutReason" value="">
                {/if}
                <button type="submit" class="btn btn-success font-weight-bold px-4 py-2" style="background:#059669; border:none; border-radius: 8px; color: #ffffff !important;">
                    <i class="fas fa-check mr-1" style="color: #ffffff !important;"></i> <span style="color: #ffffff !important;">{lang key='clientareasavechanges'}</span>
                </button>
                <a href="clientarea.php?action=domaindetails&amp;id={$domainid}" class="btn btn-light font-weight-bold px-4 py-2 ml-2" style="border-radius: 8px; border: 1px solid #e2e8f0;">
                    {lang key='clientareacancel'}
                </a>
            </div>

        </form>

    </div>
</div>

{if $domainInformation && $irtpFields}
    <div class="modal fade" id="modalIRTPConfirmation" role="dialog" aria-labelledby="IRTPConfirmationLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content card">
                <div id="modalIRTPConfirmationHeading" class="modal-header card-header bg-primary text-light">
                    <h4 class="modal-title" id="IRTPConfirmationLabel">{lang key='domains.importantReminder'}</h4>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                        <span class="sr-only">{lang key='orderForm.close'}</span>
                    </button>
                </div>
                <div id="modalIRTPConfirmationBody" class="modal-body card-body text-center">
                    <div class="row">
                        <div class="col-sm-10 offset-sm-1">
                            {lang key='domains.irtpNotice'}
                        </div>
                        <div class="col-sm-12">
                            <div class="checkbox-inline">
                                <label for="modalIrtpOptOut">
                                    <input id="modalIrtpOptOut" class="form-check-input" type="checkbox" value="1">
                                    {lang key='domains.optOut'}
                                </label>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="row">
                                <div class="col-sm-12 text-left">
                                    <label for="modalReason">{lang key='domains.optOutReason'}</label>:
                                </div>
                                <div class="col-sm-12">
                                    <input id="modalReason" type="text" class="form-control input-600" autocomplete="off">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="modalIRTPConfirmationFooter" class="modal-footer card-footer">
                    <button type="button" id="IRTPConfirmation-Submit" class="btn btn-primary" onclick="irtpSubmit();return false;">
                        {lang key='supportticketsticketsubmit'}
                    </button>
                    <button type="button" id="IRTPConfirmation-Cancel" class="btn btn-default" data-dismiss="modal">
                        {lang key='cancel'}
                    </button>
                </div>
            </div>
        </div>
    </div>
{/if}

<script type="text/javascript">
(function() {
    var whoisProfiles = {
        'u{$clientsdetails.userid}': {
            firstname: "{$clientsdetails.firstname|escape:'javascript'}",
            lastname: "{$clientsdetails.lastname|escape:'javascript'}",
            companyname: "{$clientsdetails.companyname|escape:'javascript'}",
            email: "{$clientsdetails.email|escape:'javascript'}",
            address1: "{$clientsdetails.address1|escape:'javascript'}",
            address2: "{$clientsdetails.address2|escape:'javascript'}",
            city: "{$clientsdetails.city|escape:'javascript'}",
            state: "{$clientsdetails.state|escape:'javascript'}",
            postcode: "{$clientsdetails.postcode|escape:'javascript'}",
            country: "{$clientsdetails.country|escape:'javascript'}",
            phonenumber: "{$clientsdetails.phonenumber|escape:'javascript'}"
        }
        {foreach $contacts as $c}
        , 'c{$c.id}': {
            firstname: "{$c.firstname|escape:'javascript'}",
            lastname: "{$c.lastname|escape:'javascript'}",
            companyname: "{$c.companyname|escape:'javascript'}",
            email: "{$c.email|escape:'javascript'}",
            address1: "{$c.address1|escape:'javascript'}",
            address2: "{$c.address2|escape:'javascript'}",
            city: "{$c.city|escape:'javascript'}",
            state: "{$c.state|escape:'javascript'}",
            postcode: "{$c.postcode|escape:'javascript'}",
            country: "{$c.country|escape:'javascript'}",
            phonenumber: "{$c.phonenumber|escape:'javascript'}"
        }
        {/foreach}
    };

    function populateContactFields(type, profileKey) {
        var profile = whoisProfiles[profileKey];
        if (!profile) return;

        var keyMapping = {
            'firstname': profile.firstname,
            'lastname': profile.lastname,
            'companyname': profile.companyname,
            'email': profile.email,
            'emailaddress': profile.email,
            'address1': profile.address1,
            'address2': profile.address2,
            'city': profile.city,
            'state': profile.state,
            'region': profile.state,
            'postcode': profile.postcode,
            'zipcode': profile.postcode,
            'country': profile.country,
            'phonenumber': profile.phonenumber,
            'phone': profile.phonenumber
        };

        var container = document.getElementById('tab' + type);
        if (!container) return;

        var inputs = container.querySelectorAll('input[type="text"][data-field-key]');
        inputs.forEach(function(input) {
            var fKey = input.getAttribute('data-field-key');
            if (keyMapping[fKey] !== undefined) {
                input.value = keyMapping[fKey];
            }
        });
    }

    window.applyWhoisProfile = function(type, profileKey) {
        populateContactFields(type, profileKey);
    };

    window.useDefaultWhois = function(typeId) {
        var type = typeId.replace(/[^a-zA-Z]/g, '');
        var select = document.getElementById(type + '3');
        if (select) {
            select.disabled = false;
            select.removeAttribute('disabled');
            populateContactFields(type, select.value);
        }
    };

    window.useCustomWhois = function(typeId) {
        var type = typeId.replace(/[^a-zA-Z]/g, '');
        var select = document.getElementById(type + '3');
        if (select) {
            select.disabled = true;
            select.setAttribute('disabled', 'disabled');
        }
    };
})();
</script>
