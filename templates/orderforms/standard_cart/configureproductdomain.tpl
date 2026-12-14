{include file="orderforms/standard_cart/common.tpl"}

<div id="order-standard_cart" class="ph-order-container">

    <!-- PutulHost Style 4-Step Checkout Progress Header -->
    <div class="ph-checkout-steps-wrap">
        <div class="ph-checkout-steps">
            <div class="ph-step ph-step-done">
                <span class="ph-step-circle">1</span>
                <span class="ph-step-label">Product</span>
            </div>
            <div class="ph-step-connector ph-connector-done"></div>
            <div class="ph-step ph-step-active">
                <span class="ph-step-circle">2</span>
                <span class="ph-step-label">Domain</span>
            </div>
            <div class="ph-step-connector"></div>
            <div class="ph-step">
                <span class="ph-step-circle">3</span>
                <span class="ph-step-label">Billing</span>
            </div>
            <div class="ph-step-connector"></div>
            <div class="ph-step">
                <span class="ph-step-circle">4</span>
                <span class="ph-step-label">Payment</span>
            </div>
        </div>
    </div>

    <div class="ph-domain-wizard-body">
        {include file="orderforms/standard_cart/sidebar-categories-collapsed.tpl"}

        <form id="frmProductDomain">
            <input type="hidden" id="frmProductDomainPid" value="{$pid}" />

            {if !$domainoption}
                {if $registerdomainenabled}
                    {assign var="domainoption" value="register"}
                {elseif $owndomainenabled}
                    {assign var="domainoption" value="owndomain"}
                {elseif $transferdomainenabled}
                    {assign var="domainoption" value="transfer"}
                {elseif $incartdomains}
                    {assign var="domainoption" value="incart"}
                {elseif $subdomains}
                    {assign var="domainoption" value="subdomain"}
                {/if}
            {/if}

            <!-- 3 Horizontal Domain Option Tabs -->
            <div class="ph-domain-tabs-row domain-selection-options">
                {if $registerdomainenabled}
                    <div class="ph-domain-tab option{if $domainoption eq 'register'} active option-selected{/if}" data-option="register">
                        <label>
                            <input type="radio" name="domainoption" value="register" id="selregister"{if $domainoption eq 'register'} checked{/if} />
                            <span class="ph-tab-radio"></span>
                            <span class="ph-tab-label">{$LANG.cartregisterdomainchoice|sprintf2:$companyname}</span>
                        </label>
                    </div>
                {/if}

                {if $owndomainenabled}
                    <div class="ph-domain-tab option{if $domainoption eq 'owndomain'} active option-selected{/if}" data-option="owndomain">
                        <label>
                            <input type="radio" name="domainoption" value="owndomain" id="selowndomain"{if $domainoption eq 'owndomain'} checked{/if} />
                            <span class="ph-tab-radio"></span>
                            <span class="ph-tab-label">Already have a domain</span>
                        </label>
                    </div>
                {/if}

                {if $transferdomainenabled}
                    <div class="ph-domain-tab option{if $domainoption eq 'transfer'} active option-selected{/if}" data-option="transfer">
                        <label>
                            <input type="radio" name="domainoption" value="transfer" id="seltransfer"{if $domainoption eq 'transfer'} checked{/if} />
                            <span class="ph-tab-radio"></span>
                            <span class="ph-tab-label">Transfer domain to {$companyname}</span>
                        </label>
                    </div>
                {/if}

                {if $incartdomains}
                    <div class="ph-domain-tab option{if $domainoption eq 'incart'} active option-selected{/if}" data-option="incart">
                        <label>
                            <input type="radio" name="domainoption" value="incart" id="selincart"{if $domainoption eq 'incart'} checked{/if} />
                            <span class="ph-tab-radio"></span>
                            <span class="ph-tab-label">{$LANG.cartproductdomainuseincart}</span>
                        </label>
                    </div>
                {/if}

                {if $subdomains}
                    <div class="ph-domain-tab option{if $domainoption eq 'subdomain'} active option-selected{/if}" data-option="subdomain">
                        <label>
                            <input type="radio" name="domainoption" value="subdomain" id="selsubdomain"{if $domainoption eq 'subdomain'} checked{/if} />
                            <span class="ph-tab-radio"></span>
                            <span class="ph-tab-label">{$LANG.cartsubdomainchoice|sprintf2:$companyname}</span>
                        </label>
                    </div>
                {/if}
            </div>

            <!-- Domain Search Form Input Groups -->
            <div class="ph-domain-forms-wrap">
                {if $registerdomainenabled}
                    <div class="domain-input-group clearfix{if $showAdvancedSearchOptions} domain-checker-advanced{/if}{if $domainoption eq 'register'} active{/if}" id="domainregister"{if $domainoption eq 'register'} style="display: block;"{else} style="display: none;"{/if}>
                        <div class="ph-search-bar-row">
                            <div class="ph-input-wrap">
                                <input type="text" id="registersld" value="{$sld}" class="form-control ph-search-input" placeholder="{lang key='orderForm.enterDomain'}" autocapitalize="none" autocomplete="off" data-toggle="tooltip" data-placement="top" data-trigger="manual" title="{lang key='orderForm.enterDomain'}" />
                            </div>
                            <div class="ph-tld-wrap">
                                <select id="registertld" class="form-control ph-tld-select">
                                    {foreach from=$registertlds item=listtld}
                                        <option value="{$listtld}"{if $listtld eq $tld} selected="selected"{/if}>{$listtld}</option>
                                    {/foreach}
                                </select>
                            </div>
                            <div class="ph-btn-wrap">
                                <button id="btnCheckAvailability" type="submit" class="btn ph-btn-search">
                                    <i class="fas fa-search"></i> Search
                                </button>
                            </div>
                        </div>

                        {if $showAdvancedSearchOptions}
                            <div class="ph-advanced-options-wrap">
                                <textarea name="message" id="message" title="{lang key='domainSearch.domainOrAiPrompt'}" data-placement="left" data-trigger="manual" placeholder="{lang key='domainSearch.domainOrAiInstruction'}">{$message}</textarea>
                                <div class="ph-advanced-filters">
                                    <select name="tlds[]" class="multiselect multiselect-filter" multiple="multiple" data-placeholder="{lang key='domainSearch.tlds'}" data-min-selection="1">
                                        {foreach $tlds as $tld}
                                            <option{if in_array($tld, $selectedTlds)} selected {if count($selectedTlds) <= 1}disabled="disabled"{/if}{/if} value="{$tld}">{$tld}</option>
                                        {/foreach}
                                    </select>
                                    <select name="maxLength" class="multiselect" data-placeholder="{lang key='domainSearch.maxLength'}">
                                        {foreach $searchLengths as $len}
                                            <option value="{$len}" {if $maxLength === $len}selected{/if}>{$len}</option>
                                        {/foreach}
                                    </select>
                                    <label>
                                        <input type="checkbox" name="filter" class="no-icheck" {if $safeSearchSelected}checked{/if}>{lang key="domainSearch.safeSearch"}
                                    </label>
                                </div>
                            </div>
                        {/if}
                    </div>
                {/if}

                {if $owndomainenabled}
                    <div class="domain-input-group clearfix{if $domainoption eq 'owndomain'} active{/if}" id="domainowndomain"{if $domainoption eq 'owndomain'} style="display: block;"{else} style="display: none;"{/if}>
                        <div class="ph-search-bar-row">
                            <div class="ph-input-wrap">
                                <input type="text" id="owndomainsld" value="{$sld}" placeholder="{lang key='yourdomainplaceholder'}" class="form-control ph-search-input" autocapitalize="none" data-toggle="tooltip" data-placement="top" data-trigger="manual" title="{lang key='orderForm.enterDomain'}" />
                            </div>
                            <div class="ph-tld-wrap">
                                <input type="text" id="owndomaintld" value="{$tld|substr:1}" placeholder="{$LANG.yourtldplaceholder}" class="form-control ph-tld-select" autocapitalize="none" data-toggle="tooltip" data-placement="top" data-trigger="manual" title="{lang key='orderForm.required'}" />
                            </div>
                            <div class="ph-btn-wrap">
                                <button type="submit" class="btn ph-btn-search" id="useOwnDomain">
                                    {$LANG.orderForm.use}
                                </button>
                            </div>
                        </div>
                    </div>
                {/if}

                {if $transferdomainenabled}
                    <div class="domain-input-group clearfix{if $domainoption eq 'transfer'} active{/if}" id="domaintransfer"{if $domainoption eq 'transfer'} style="display: block;"{else} style="display: none;"{/if}>
                        <div class="ph-search-bar-row">
                            <div class="ph-input-wrap">
                                <input type="text" id="transfersld" value="{$sld}" placeholder="{lang key='orderForm.enterDomain'}" class="form-control ph-search-input" autocapitalize="none" data-toggle="tooltip" data-placement="top" data-trigger="manual" title="{lang key='orderForm.enterDomain'}"/>
                            </div>
                            <div class="ph-tld-wrap">
                                <select id="transfertld" class="form-control ph-tld-select">
                                    {foreach from=$transfertlds item=listtld}
                                        <option value="{$listtld}"{if $listtld eq $tld} selected="selected"{/if}>{$listtld}</option>
                                    {/foreach}
                                </select>
                            </div>
                            <div class="ph-btn-wrap">
                                <button type="submit" class="btn ph-btn-search" id="btnTransferDomain">
                                    {$LANG.orderForm.transfer}
                                </button>
                            </div>
                        </div>
                    </div>
                {/if}

                {if $incartdomains}
                    <div class="domain-input-group clearfix{if $domainoption eq 'incart'} active{/if}" id="domainincart"{if $domainoption eq 'incart'} style="display: block;"{else} style="display: none;"{/if}>
                        <div class="ph-search-bar-row">
                            <div class="ph-input-wrap">
                                <select id="incartsld" name="incartdomain" class="form-control ph-search-input">
                                    {foreach key=num item=incartdomain from=$incartdomains}
                                        <option value="{$incartdomain}">{$incartdomain}</option>
                                    {/foreach}
                                </select>
                            </div>
                            <div class="ph-btn-wrap">
                                <button type="submit" class="btn ph-btn-search">
                                    {$LANG.orderForm.use}
                                </button>
                            </div>
                        </div>
                    </div>
                {/if}

                {if $subdomains}
                    <div class="domain-input-group clearfix{if $domainoption eq 'subdomain'} active{/if}" id="domainsubdomain"{if $domainoption eq 'subdomain'} style="display: block;"{else} style="display: none;"{/if}>
                        <div class="ph-search-bar-row">
                            <div class="ph-input-wrap">
                                <input type="text" id="subdomainsld" value="{$sld}" placeholder="yourname" class="form-control ph-search-input" autocapitalize="none" data-toggle="tooltip" data-placement="top" data-trigger="manual" title="{lang key='orderForm.enterDomain'}" />
                            </div>
                            <div class="ph-tld-wrap">
                                <select id="subdomaintld" class="form-control ph-tld-select">
                                    {foreach $subdomains as $subid => $subdomain}
                                        <option value="{$subid}">{$subdomain}</option>
                                    {/foreach}
                                </select>
                            </div>
                            <div class="ph-btn-wrap">
                                <button type="submit" class="btn ph-btn-search">
                                    {$LANG.orderForm.check}
                                </button>
                            </div>
                        </div>
                    </div>
                {/if}
            </div>

            {if $freedomaintlds}
                <p class="ph-free-domain-note">* <em>{$LANG.orderfreedomainregistration} {$LANG.orderfreedomainappliesto}: {$freedomaintlds}</em></p>
            {/if}
        </form>

        <div class="clearfix"></div>

        <form method="post" action="{$WEB_ROOT}/cart.php?a=add&pid={$pid}&domainselect=1" id="frmProductDomainSelections">
            <div id="DomainSearchResults" class="w-hidden">
                <div id="primarySuggestionHeading" class="primary-domain-header"><i class="fa-regular fa-sparkles"></i> {$LANG.domainSearch.topSuggestion}</div>
                <div id="primaryExactHeading" class="primary-domain-header">{$LANG.domainSearch.exactMatch}</div>
                <div id="searchDomainInfo">
                    <p id="primaryLookupSearching" class="domain-lookup-loader domain-lookup-primary-loader domain-searching domain-checker-result-headline">
                        <i class="fas fa-spinner fa-spin"></i>
                        <span class="domain-lookup-register-loader">{lang key='orderForm.checkingAvailability'}...</span>
                        <span class="domain-lookup-transfer-loader">{lang key='orderForm.verifyingTransferEligibility'}...</span>
                        <span class="domain-lookup-other-loader">{lang key='orderForm.verifyingDomain'}...</span>
                    </p>
                    <div id="primaryLookupResult" class="domain-lookup-result domain-lookup-primary-results w-hidden">
                        <div class="domain-unavailable domain-checker-unavailable headline">{lang key='orderForm.domainIsUnavailable'}</div>
                        <div class="domain-available domain-checker-available headline">{$LANG.domainavailablemessage}</div>
                        <div class="btn btn-primary domain-contact-support headline">{$LANG.domainContactUs}</div>
                        <div class="transfer-eligible">
                            <p class="domain-checker-available headline">{lang key='orderForm.transferEligible'}</p>
                            <p>{lang key='orderForm.transferUnlockBeforeContinuing'}</p>
                        </div>
                        <div class="transfer-not-eligible">
                            <p class="domain-checker-unavailable headline">{lang key='orderForm.transferNotEligible'}</p>
                            <p>{lang key='orderForm.transferNotRegistered'}</p>
                            <p>{lang key='orderForm.trasnferRecentlyRegistered'}</p>
                            <p>{lang key='orderForm.transferAlternativelyRegister'}</p>
                        </div>
                        <div class="domain-invalid">
                            <p class="domain-checker-unavailable headline">{lang key='orderForm.domainInvalid'}</p>
                            <p>
                                {lang key='orderForm.domainLetterOrNumber'}<span class="domain-length-restrictions">{lang key='orderForm.domainLengthRequirements'}</span><br />
                                {lang key='orderForm.domainInvalidCheckEntry'}
                            </p>
                        </div>
                        <div id="idnLanguageSelector" class="margin-10 idn-language-selector idn-language w-hidden">
                            <div class="row">
                                <div class="col-sm-10 col-sm-offset-1 col-lg-8 col-lg-offset-2 offset-sm-1 offset-lg-2">
                                    <div class="margin-10 text-center">
                                        {lang key='cart.idnLanguageDescription'}
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-8 col-lg-6 col-sm-offset-2 col-lg-offset-3 offset-sm-2 offset-lg-3">
                                    <div class="form-group">
                                        <select name="idnlanguage" class="form-control">
                                            <option value="">{lang key='cart.idnLanguage'}</option>
                                            {foreach $idnLanguages as $idnLanguageKey => $idnLanguage}
                                                <option value="{$idnLanguageKey}">{lang key='idnLanguage.'|cat:$idnLanguageKey}</option>
                                            {/foreach}
                                        </select>
                                        <div class="field-error-msg">
                                            {lang key='cart.selectIdnLanguageForRegister'}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="domain-price">
                            <span class="register-price-label">{lang key='orderForm.domainPriceRegisterLabel'}</span>
                            <span class="transfer-price-label w-hidden">{lang key='orderForm.domainPriceTransferLabel'}</span>
                            <span class="price"></span>
                        </div>
                        <p class="domain-error domain-checker-unavailable headline"></p>
                        <input type="hidden" id="resultDomainOption" name="domainoption" />
                        <input type="hidden" id="resultDomain" name="domains[]" />
                        <input type="hidden" id="resultDomainPricingTerm" />
                    </div>
                </div>

                {if $registerdomainenabled}
                    {if $spotlightTlds}
                        <div id="spotlightTlds" class="spotlight-tlds clearfix w-hidden">
                            <div class="spotlight-tlds-container">
                                {foreach $spotlightTlds as $key => $data}
                                    <div class="spotlight-tld-container spotlight-tld-container-{$spotlightTlds|count}">
                                        <div id="spotlight{$data.tldNoDots}" class="spotlight-tld">
                                            {if $data.group}
                                                <div class="spotlight-tld-{$data.group}">{$data.groupDisplayName}</div>
                                            {/if}
                                            {$data.tld}
                                            <span class="domain-lookup-loader domain-lookup-spotlight-loader">
                                                <i class="fas fa-spinner fa-spin"></i>
                                            </span>
                                            <div class="domain-lookup-result">
                                                <button type="button" class="btn unavailable w-hidden" disabled="disabled">
                                                    {lang key='domainunavailable'}
                                                </button>
                                                <button type="button" class="btn invalid w-hidden" disabled="disabled">
                                                    {lang key='domainunavailable'}
                                                </button>
                                                <span class="available price w-hidden">{$data.register}</span>
                                                <button type="button" class="btn btn-add-to-cart product-domain w-hidden" data-whois="0" data-domain="">
                                                    <span class="to-add">{lang key='orderForm.add'}</span>
                                                    <span class="loading">
                                                        <i class="fas fa-spinner fa-spin"></i> {lang key='loading'}
                                                    </span>
                                                    <span class="added"><i class="far fa-shopping-cart"></i> {lang key='domaincheckeradded'}</span>
                                                    <span class="unavailable">{$LANG.domaincheckertaken}</span>
                                                </button>
                                                <button type="button" class="btn btn-primary domain-contact-support w-hidden">
                                                    {lang key='domainChecker.contactSupport'}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                {/foreach}
                            </div>
                        </div>
                    {/if}

                    <div class="suggested-domains w-hidden">
                        <div class="panel-heading card-header">
                            {lang key='orderForm.suggestedDomains'}
                        </div>
                        <div id="suggestionsLoader" class="card-body panel-body domain-lookup-loader domain-lookup-suggestions-loader">
                            <i class="fas fa-spinner fa-spin"></i> {lang key='orderForm.generatingSuggestions'}
                        </div>
                        <div class="panel-body card-body domain-lookup-message domain-lookup-suggestions-message">
                            {lang key='domainSearch.errors.noSuggestions'}
                        </div>
                        <div id="domainSuggestions" class="domain-lookup-result list-group w-hidden">
                            <div class="domain-suggestion list-group-item w-hidden">
                                <span class="domain"></span><span class="extension"></span>
                                <div class="actions">
                                    <button type="button" class="btn btn-add-to-cart product-domain" data-whois="1" data-domain="">
                                        <span class="to-add">{$LANG.addtocart}</span>
                                        <span class="loading">
                                            <i class="fas fa-spinner fa-spin"></i> {lang key='loading'}
                                        </span>
                                        <span class="added">{lang key='domaincheckeradded'}</span>
                                        <span class="unavailable">{$LANG.domaincheckertaken}</span>
                                    </button>
                                    <button type="button" class="btn btn-primary domain-contact-support w-hidden">{lang key='domainChecker.contactSupport'}</button>
                                    <span class="price"></span>
                                    <span class="promo w-hidden"></span>
                                </div>
                            </div>
                        </div>
                        <div class="panel-footer card-footer more-suggestions text-center w-hidden">
                            <a id="moreSuggestions" href="#" onclick="loadMoreSuggestions();return false;">{lang key='domainsmoresuggestions'}</a>
                            <span id="noMoreSuggestions" class="no-more small w-hidden">{lang key='domaincheckernomoresuggestions'}</span>
                        </div>
                        <div class="text-center domain-suggestions-warning">
                            <p>{lang key='domainssuggestionswarnings'}</p>
                        </div>
                    </div>
                {/if}
            </div>

            <div class="text-center ph-btn-continue-wrap">
                <button id="btnDomainContinue" type="submit" class="btn btn-primary btn-lg w-hidden" disabled="disabled">
                    {$LANG.continue}
                    &nbsp;<i class="fas fa-arrow-circle-right"></i>
                </button>
            </div>
        </form>
    </div>
</div>

{include file="orderforms/standard_cart/recommendations-modal.tpl"}

{if $showAdvancedSearchOptions}
    <script>
        $(document).ready(function() {
            jQuery('#frmProductDomain .multiselect').each(function () {
                let enableFiltering = $(this).hasClass('multiselect-filter');
                const minSelection = jQuery(this).data('min-selection');
                $(this).multiselect({
                    onChange: function (element) {
                        const closestSelect = element.closest('select');
                        const selectedOptions = closestSelect.find('option:selected');
                        if (minSelection === undefined) {
                            return;
                        }
                        const atMinOptions = selectedOptions.length <= minSelection;
                        const targetOptions = atMinOptions ? selectedOptions : closestSelect.find('option');
                        targetOptions.each(function () {
                            const inputElement = jQuery('input[value="' + jQuery(this).val() + '"]');
                            inputElement.prop('disabled', atMinOptions ? 'disabled' : false);
                        });
                    },
                    buttonText: function(options, select) {
                        return select.data('placeholder');
                    },
                    maxHeight: 200,
                    includeFilterClearBtn: false,
                    enableCaseInsensitiveFiltering: enableFiltering,
                });
            })
        });
    </script>
{/if}

<style>
/* ==========================================================================
   PutulHost Style 4-Step Progress Header & Domain Selection Box
   ========================================================================== */

/* Layout & Container */
#order-standard_cart.ph-order-container {
    max-width: 960px;
    margin: 10px auto 40px auto;
    padding: 0 15px;
    font-family: inherit;
}
#order-standard_cart .cart-sidebar {
    display: none !important;
}
#order-standard_cart .cart-body {
    width: 100% !important;
    float: none !important;
    padding: 0 !important;
}

/* 4-Step Progress Header */
.ph-checkout-steps-wrap {
    margin: 10px auto 36px auto;
    max-width: 650px;
    width: 100%;
}
.ph-checkout-steps {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}
.ph-step {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    font-weight: 600;
    color: #64748b;
    white-space: nowrap;
}
.ph-step-circle {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 700;
    background: #e2e8f0;
    color: #64748b;
    flex-shrink: 0;
    transition: all 0.2s ease;
}
.ph-step-done .ph-step-circle,
.ph-step-active .ph-step-circle {
    background: #00b074 !important;
    color: #ffffff !important;
}
.ph-step-done .ph-step-label,
.ph-step-active .ph-step-label {
    color: #0f172a !important;
    font-weight: 700 !important;
}
.ph-step-connector {
    width: 44px;
    height: 2px;
    background: #e2e8f0;
    border-radius: 2px;
    flex-shrink: 0;
}
.ph-step-connector.ph-connector-done {
    background: #00b074 !important;
}

/* Domain Wizard Container */
.ph-domain-wizard-body {
    width: 100%;
}

/* 3 Horizontal Tabs Row */
.ph-domain-tabs-row {
    display: flex !important;
    flex-direction: row !important;
    align-items: stretch !important;
    gap: 14px !important;
    margin: 0 0 16px 0 !important;
    width: 100% !important;
}
.ph-domain-tab {
    flex: 1 1 0 !important;
    min-width: 0 !important;
    background: #ffffff !important;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 10px !important;
    padding: 12px 18px !important;
    min-height: 50px !important;
    cursor: pointer !important;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    transition: all 0.2s ease !important;
    margin: 0 !important;
    box-sizing: border-box !important;
}
.ph-domain-tab:hover {
    border-color: #cbd5e1 !important;
    background: #f8fafc !important;
}
.ph-domain-tab.active,
.ph-domain-tab.option-selected {
    border-color: #00b074 !important;
    background: #f6fffa !important;
    box-shadow: 0 0 0 1px #00b074 !important;
}
.ph-domain-tab label {
    margin: 0 !important;
    padding: 0 !important;
    cursor: pointer !important;
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    width: 100% !important;
    font-size: 14px !important;
    font-weight: 500 !important;
    color: #475569 !important;
    user-select: none !important;
}
.ph-domain-tab.active label,
.ph-domain-tab.option-selected label {
    color: #0f172a !important;
    font-weight: 600 !important;
}
.ph-domain-tab input[type="radio"] {
    display: none !important;
}
.ph-tab-radio {
    width: 18px !important;
    height: 18px !important;
    border-radius: 50% !important;
    border: 2px solid #cbd5e1 !important;
    background: #ffffff !important;
    display: inline-block !important;
    position: relative !important;
    flex-shrink: 0 !important;
    transition: all 0.2s ease !important;
}
.ph-domain-tab.active .ph-tab-radio,
.ph-domain-tab.option-selected .ph-tab-radio {
    border-color: #00b074 !important;
}
.ph-domain-tab.active .ph-tab-radio::after,
.ph-domain-tab.option-selected .ph-tab-radio::after {
    content: '' !important;
    width: 8px !important;
    height: 8px !important;
    border-radius: 50% !important;
    background: #00b074 !important;
    position: absolute !important;
    top: 50% !important;
    left: 50% !important;
    transform: translate(-50%, -50%) !important;
    display: block !important;
}
.ph-tab-label {
    flex: 1 1 auto !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    line-height: 1.3 !important;
}

/* Domain Search Bar Row */
.ph-domain-forms-wrap {
    width: 100%;
}
#order-standard_cart .domain-input-group {
    margin: 0 0 16px 0 !important;
    padding: 0 !important;
    border: none !important;
    background: transparent !important;
}
#order-standard_cart .domain-input-group.active {
    display: block !important;
}
#order-standard_cart .domain-input-group:not(.active) {
    display: none !important;
}
.ph-search-bar-row {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    width: 100% !important;
    box-sizing: border-box !important;
}
.ph-input-wrap {
    flex: 1 1 auto !important;
    min-width: 0 !important;
}
.ph-search-input {
    height: 50px !important;
    border: 1.5px solid #00b074 !important;
    border-radius: 10px !important;
    padding: 0 18px !important;
    font-size: 15px !important;
    font-weight: 500 !important;
    background: #ffffff !important;
    color: #1e293b !important;
    box-shadow: none !important;
    width: 100% !important;
}
.ph-search-input:focus {
    border-color: #00b074 !important;
    box-shadow: 0 0 0 3px rgba(0, 176, 116, 0.15) !important;
}
.ph-tld-wrap {
    flex: 0 0 120px !important;
    width: 120px !important;
}
.ph-tld-select {
    height: 50px !important;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 10px !important;
    padding: 0 14px !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    background-color: #f8fafc !important;
    color: #1e293b !important;
    cursor: pointer !important;
    box-shadow: none !important;
    width: 100% !important;
}
.ph-tld-select:focus {
    border-color: #00b074 !important;
    box-shadow: 0 0 0 3px rgba(0, 176, 116, 0.15) !important;
}
.ph-btn-wrap {
    flex: 0 0 auto !important;
}
.ph-btn-search {
    height: 50px !important;
    padding: 0 28px !important;
    border-radius: 10px !important;
    background-color: #00b074 !important;
    border: 1px solid #00b074 !important;
    color: #ffffff !important;
    font-size: 15px !important;
    font-weight: 700 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    cursor: pointer !important;
    box-shadow: 0 4px 12px rgba(0, 176, 116, 0.20) !important;
    transition: all 0.2s ease !important;
}
.ph-btn-search:hover {
    background-color: #009963 !important;
    border-color: #009963 !important;
    color: #ffffff !important;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(0, 176, 116, 0.30) !important;
}
.ph-btn-search i {
    color: #ffffff !important;
    font-size: 14px !important;
}

/* Free Domain Note */
.ph-free-domain-note {
    font-size: 13px;
    color: #64748b;
    margin-top: 14px;
    margin-bottom: 0;
}

/* Continue Button */
.ph-btn-continue-wrap {
    margin-top: 24px;
}
.ph-btn-continue-wrap .btn-primary {
    background-color: #00b074 !important;
    border-color: #00b074 !important;
    padding: 12px 32px !important;
    font-size: 16px !important;
    font-weight: 700 !important;
    border-radius: 10px !important;
}
.ph-btn-continue-wrap .btn-primary:hover {
    background-color: #009963 !important;
    border-color: #009963 !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .ph-checkout-steps-wrap {
        margin-bottom: 24px;
    }
    .ph-step-label {
        font-size: 12px;
    }
    .ph-step-connector {
        width: 20px;
    }
    .ph-domain-tabs-row {
        flex-direction: column !important;
        gap: 10px !important;
    }
    .ph-search-bar-row {
        flex-wrap: wrap !important;
        gap: 10px !important;
    }
    .ph-input-wrap {
        flex: 1 1 100% !important;
        width: 100% !important;
    }
    .ph-tld-wrap {
        flex: 1 1 calc(50% - 5px) !important;
        width: auto !important;
    }
    .ph-btn-wrap {
        flex: 1 1 calc(50% - 5px) !important;
        width: auto !important;
    }
    .ph-btn-search {
        width: 100% !important;
    }
}
</style>

<script>
(function() {
    function getJQuery() {
        return (typeof jQuery !== 'undefined') ? jQuery : (typeof $ !== 'undefined' ? $ : null);
    }

    // 1. Domain Auto-Splitter: transforms "domain.com", "sub.domain.co.uk", "https://site.com/" into SLD & TLD
    function autoSplitDomain(inputSelector, sldSelector, tldSelector) {
        var $ = getJQuery();
        if (!$) return;
        var $input = $(inputSelector);
        if (!$input.length) return;
        var raw = $input.val();
        if (!raw) return;

        var clean = raw.trim().toLowerCase()
            .replace(/^https?:\/\//i, '')
            .replace(/^www\./i, '')
            .replace(/\/.*$/, '');

        if (clean.indexOf('.') !== -1) {
            var parts = clean.split('.');
            var sld = parts[0];
            var tld = parts.slice(1).join('.');
            if (sld) {
                $(sldSelector).val(sld);
            }
            if (tldSelector && tld) {
                var $tldElem = $(tldSelector);
                if ($tldElem.is('select')) {
                    var matched = false;
                    $tldElem.find('option').each(function() {
                        var optVal = $(this).val().replace(/^\./, '').toLowerCase();
                        if (optVal === tld) {
                            $tldElem.val($(this).val());
                            matched = true;
                            return false;
                        }
                    });
                    if (!matched) {
                        $tldElem.find('option').each(function() {
                            if ($(this).val().toLowerCase() === '.' + tld) {
                                $tldElem.val($(this).val());
                                return false;
                            }
                        });
                    }
                } else {
                    $tldElem.val(tld.replace(/^\.+/, ''));
                }
            }
        }
    }

    // 2. Unlocks all buttons, radios, and inputs so searching can be repeated continuously
    function unlockAllDomainControls() {
        var $ = getJQuery();
        if (!$) return;

        // Re-enable search, use, and continue buttons
        $('button[type="submit"], #btnCheckAvailability, #useOwnDomain, #btnTransferDomain, .ph-btn-search, #btnDomainContinue')
            .removeAttr('disabled')
            .prop('disabled', false)
            .removeClass('disabled');

        // Re-enable all domain option radios
        $('input[name="domainoption"]')
            .removeAttr('disabled')
            .prop('disabled', false);

        if (typeof $.fn.iCheck === 'function') {
            try {
                $('input[name="domainoption"]').iCheck('enable');
            } catch(e) {}
        }

        // Hide permanent suggestions loader spinner if suggestions are empty/disabled
        setTimeout(function() {
            var suggestionsVisible = $('#domainSuggestions .domain-suggestion.clone:visible').length > 0;
            if (!suggestionsVisible) {
                $('#suggestionsLoader').hide();
                $('.suggested-domains').hide();
            }
        }, 1200);
    }

    // 3. Activate Tab
    function activateDomainOption(opt) {
        if (!opt) return;
        var $ = getJQuery();
        if (!$) return;

        // Sync radio buttons
        $('input[name="domainoption"]').each(function() {
            var val = $(this).val();
            if (val === opt) {
                $(this).prop('checked', true).removeAttr('disabled').prop('disabled', false);
                if (typeof $(this).iCheck === 'function') {
                    try { $(this).iCheck('enable').iCheck('check'); } catch(e) {}
                }
            } else {
                $(this).prop('checked', false).removeAttr('disabled').prop('disabled', false);
                if (typeof $(this).iCheck === 'function') {
                    try { $(this).iCheck('enable').iCheck('uncheck'); } catch(e) {}
                }
            }
        });

        // Tab UI styling
        $('.ph-domain-tab').removeClass('active option-selected');
        var $activeTab = $('.ph-domain-tab[data-option="' + opt + '"]');
        if (!$activeTab.length) {
            $activeTab = $('input[name="domainoption"][value="' + opt + '"]').closest('.ph-domain-tab');
        }
        $activeTab.addClass('active option-selected');

        // Input group switching
        $('.domain-input-group').removeClass('active').css('display', 'none');
        var $activeGroup = $('#domain' + opt);
        if ($activeGroup.length) {
            $activeGroup.addClass('active').css('display', 'block');
            var $mainInput = $activeGroup.find('.ph-search-input, input[type="text"]').first();
            if ($mainInput.length) {
                $mainInput.focus();
            }
        }

        // Always unlock buttons on tab switch
        unlockAllDomainControls();
    }

    // 4. Override WHMCS's internal hasProductDomainLookupEnded so buttons immediately unlock
    window.hasProductDomainLookupEnded = function(total, button) {
        if (button && typeof button.removeAttr === 'function') {
            button.removeAttr('disabled').prop('disabled', false).removeClass('disabled');
        }
        unlockAllDomainControls();
    };

    function initHandlers() {
        var $ = getJQuery();
        if (!$) return;

        // Initial tab sync
        var $checked = $('input[name="domainoption"]:checked');
        var initOpt = $checked.length ? $checked.val() : 'register';
        activateDomainOption(initOpt);
        setTimeout(function() { activateDomainOption(initOpt); }, 100);
        setTimeout(function() { activateDomainOption(initOpt); }, 300);

        // Tab click
        $(document).on('click', '.ph-domain-tab', function(e) {
            if ($(e.target).closest('.domain-input-group').length) return;
            var opt = $(this).data('option');
            if (!opt) {
                var $radio = $(this).find('input[name="domainoption"]');
                if ($radio.length) opt = $radio.val();
            }
            if (opt) {
                activateDomainOption(opt);
            }
        });

        // Radio change
        $(document).on('change ifChecked', 'input[name="domainoption"]', function() {
            var val = $(this).val();
            if (val) activateDomainOption(val);
        });

        // Real-time domain auto-splitting & button unlock on input
        $(document).on('input keyup paste', '#registersld', function() {
            unlockAllDomainControls();
        });

        $(document).on('input blur paste', '#owndomainsld', function() {
            autoSplitDomain('#owndomainsld', '#owndomainsld', '#owndomaintld');
            unlockAllDomainControls();
        });

        $(document).on('input blur paste', '#owndomaintld', function() {
            var val = $(this).val();
            if (val && val.indexOf('.') === 0) {
                $(this).val(val.replace(/^\.+/, ''));
            }
            unlockAllDomainControls();
        });

        $(document).on('input blur paste', '#transfersld', function() {
            autoSplitDomain('#transfersld', '#transfersld', '#transfertld');
            unlockAllDomainControls();
        });

        // Form submit safety timers & w-hidden cleanup
        $('#frmProductDomain').on('submit', function() {
            $('#DomainSearchResults, #primaryLookupResult').removeClass('w-hidden');
            setTimeout(unlockAllDomainControls, 400);
            setTimeout(unlockAllDomainControls, 1000);
            setTimeout(unlockAllDomainControls, 2200);
        });

        // Re-enable on AJAX completion
        $(document).ajaxComplete(function(event, xhr, settings) {
            if (settings && settings.url && (settings.url.indexOf('domain/check') !== -1 || settings.url.indexOf('cart.php') !== -1)) {
                unlockAllDomainControls();
            }
        });

        $(document).ajaxError(function() {
            unlockAllDomainControls();
        });

        // "Already have a domain" Use button rock-solid submission
        $(document).on('click', '#useOwnDomain', function(e) {
            e.preventDefault();

            // Ensure radio is owndomain
            activateDomainOption('owndomain');

            // Auto-split domain in case user typed domain.com into SLD box
            autoSplitDomain('#owndomainsld', '#owndomainsld', '#owndomaintld');

            var sld = $('#owndomainsld').val().trim();
            var tld = $('#owndomaintld').val().trim().replace(/^\.+/, '');

            if (!sld) {
                $('#owndomainsld').focus();
                return false;
            }
            if (!tld) {
                tld = 'com';
                $('#owndomaintld').val('com');
            }

            var $btn = $(this);
            var origHtml = $btn.html();
            $btn.html('<i class="fas fa-spinner fa-spin"></i> Processing...').prop('disabled', false);

            var pid = $('#frmProductDomainPid').val();
            var csrf = (typeof csrfToken !== 'undefined') ? csrfToken : $('input[name="token"]').val();
            var checkUrl = (typeof WHMCS !== 'undefined' && WHMCS.utils && typeof WHMCS.utils.getRouteUrl === 'function')
                ? WHMCS.utils.getRouteUrl('/domain/check')
                : (typeof whmcsBaseUrl !== 'undefined' ? whmcsBaseUrl : '') + '/index.php?rp=/domain/check';

            var fallbackUrl = (typeof whmcsBaseUrl !== 'undefined' ? whmcsBaseUrl : '') +
                '/cart.php?a=add&pid=' + pid + '&domainselect=1&domainoption=owndomain&sld=' + encodeURIComponent(sld) + '&tld=.' + encodeURIComponent(tld);

            $.ajax({
                url: checkUrl,
                type: 'POST',
                data: {
                    token: csrf,
                    type: 'owndomain',
                    pid: pid,
                    domain: sld + '.' + tld,
                    sld: sld,
                    tld: '.' + tld,
                    source: 'cartAddDomain'
                },
                dataType: 'json',
                timeout: 3500
            }).done(function(data) {
                if (data && data.result && data.result[0] && data.result[0].status === true) {
                    var num = data.result[0].num;
                    window.location = (typeof whmcsBaseUrl !== 'undefined' ? whmcsBaseUrl : '') + '/cart.php?a=confproduct&i=' + num;
                } else {
                    window.location = fallbackUrl;
                }
            }).fail(function() {
                window.location = fallbackUrl;
            });

            return false;
        });

        // "Transfer domain" submit handling
        $(document).on('click', '#btnTransferDomain', function(e) {
            activateDomainOption('transfer');
            autoSplitDomain('#transfersld', '#transfersld', '#transfertld');
            $('#DomainSearchResults, #primaryLookupResult').removeClass('w-hidden');
            setTimeout(unlockAllDomainControls, 600);
            setTimeout(unlockAllDomainControls, 1500);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHandlers);
    } else {
        initHandlers();
    }
})();
</script>
