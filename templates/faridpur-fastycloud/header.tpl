<!doctype html>
<html lang="{if $language}{$language}{else}en{/if}">
<head>
    <meta charset="{if $charset}{$charset}{else}utf-8{/if}" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{if $customTitle}{$customTitle}{elseif $kbarticle.title}{$kbarticle.title} - {$companyname}{elseif $templatefile == 'homepage' && $themeSettings.seo_title}{$themeSettings.seo_title}{elseif $pagetitle}{$pagetitle|replace:" - $companyname":""|replace:" | $companyname":""} - {$companyname}{else}{$themeSettings.seo_title|default:$companyname}{/if}</title>
    <meta name="description" content="{if $metaDescription}{$metaDescription|escape:'html'}{elseif $themeSettings.seo_meta_desc}{$themeSettings.seo_meta_desc|escape:'html'}{else}Free online web & network diagnostic tools and high-speed NVMe SSD hosting by {$companyname}{/if}">
    <meta name="keywords" content="{if $metaKeywords}{$metaKeywords|escape:'html'}{elseif $themeSettings.seo_keywords}{$themeSettings.seo_keywords|escape:'html'}{/if}">
    {if in_array($filename, ['clientarea','login','register','pwreset','dologin','logout','viewinvoice','viewquote','creditcard','affiliates','submitticket','supporttickets','kyc','email2fa']) || in_array($templatefile, ['login','clientarearegister','pwreset']) || ($filename == 'cart' && $smarty.get.a != 'add')}
    <meta name="robots" content="noindex, nofollow">
    {elseif $themeSettings.seo_robots}
    <meta name="robots" content="{$themeSettings.seo_robots|escape:'html'}">
    {/if}

    <!-- Canonical URL Tag -->
    {if $canonicalUrl}
    <link rel="canonical" href="{$canonicalUrl}" />
    {elseif $templatefile == 'homepage'}
    <link rel="canonical" href="https://faridpurwebhost.com/" />
    {elseif $currenturl && $currenturl != 'https://faridpurwebhost.com/index.php'}
    <link rel="canonical" href="{$currenturl}" />
    {else}
    <link rel="canonical" href="https://faridpurwebhost.com{$smarty.server.REQUEST_URI|regex_replace:'/\?.*$/':''}" />
    {/if}

    <!-- Open Graph & Social Cards -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{if $customTitle}{$customTitle|escape:'html'}{elseif $templatefile == 'homepage' && $themeSettings.seo_title}{$themeSettings.seo_title|escape:'html'}{elseif $pagetitle}{$pagetitle|replace:" - $companyname":""|replace:" | $companyname":""|escape:'html'} - {$companyname}{else}{$companyname}{/if}">
    <meta property="og:description" content="{if $metaDescription}{$metaDescription|escape:'html'}{else}{$themeSettings.seo_meta_desc|default:'Ultra-Fast NVMe SSD Web Hosting in Bangladesh'|escape:'html'}{/if}">
    <meta property="og:url" content="{if $canonicalUrl}{$canonicalUrl}{elseif $currenturl}{$currenturl}{else}{$systemurl}{/if}">
    {if $themeSettings.seo_og_image_url}
    <meta property="og:image" content="{$themeSettings.seo_og_image_url}">
    {elseif $themeSettings.seo_og_image}
    <meta property="og:image" content="{$themeSettings.seo_og_image}">
    {/if}
    {if $themeSettings.seo_twitter_handle}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="{$themeSettings.seo_twitter_handle|escape:'html'}">
    {/if}

    <!-- Google Search Console Verification -->
    {if $googleSearchConsoleCode}
      {$googleSearchConsoleCode}
    {elseif $themeSettings.google_search_console_code}
      {$themeSettings.google_search_console_code}
    {elseif $themeSettings.google_search_console}
      <meta name="google-site-verification" content="{$themeSettings.google_search_console|escape:'html'}">
    {/if}

    <!-- Google Analytics 4 (GA4) -->
    {if $googleAnalyticsCode}
      {$googleAnalyticsCode}
    {elseif $themeSettings.google_analytics_code}
      {$themeSettings.google_analytics_code}
    {elseif $themeSettings.google_analytics_id}
      <!-- Google tag (gtag.js) -->
      <script async src="https://www.googletagmanager.com/gtag/js?id={$themeSettings.google_analytics_id}"></script>
      {literal}
      <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{/literal}{$themeSettings.google_analytics_id}{literal}');
      </script>
      {/literal}
    {/if}

    <!-- Facebook / Meta Pixel -->
    {if $fbPixelCode}
      {$fbPixelCode}
    {elseif $themeSettings.fb_pixel_code}
      {$themeSettings.fb_pixel_code}
    {elseif $themeSettings.fb_pixel_id}
      <!-- Meta Pixel Code -->
      {literal}
      <script>
      !function(f,b,e,v,n,t,s)
      {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
      n.callMethod.apply(n,arguments):n.queue.push(arguments)};
      if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
      n.queue=[];t=b.createElement(e);t.async=!0;
      t.src=v;s=b.getElementsByTagName(e)[0];
      s.parentNode.insertBefore(t,s)}(window, document,'script',
      'https://connect.facebook.net/en_US/fbevents.js');
      fbq('init', '{/literal}{$themeSettings.fb_pixel_id}{literal}');
      fbq('track', 'PageView');
      </script>
      <noscript><img height="1" width="1" style="display:none"
      src="https://www.facebook.com/tr?id={/literal}{$themeSettings.fb_pixel_id}{literal}&ev=PageView&noscript=1"
      /></noscript>
      {/literal}
      <!-- End Meta Pixel Code -->
    {/if}

    {include file="$template/includes/head.tpl"}
    {$headoutput}
    {if $schemaJsonLd}
    <script type="application/ld+json">
    {$schemaJsonLd}
    </script>
    {/if}

    <!-- Faridpur FastyCloud - Definitive Form, Dropdown & Button Overrides -->
    <style>
    /* 1. All Select Dropdowns - Prevent text clipping, center baseline, custom modern SVG arrow */
    select:not(.bd-ext-select):not(.tool-select),
    select.form-control:not(.bd-ext-select):not(.tool-select),
    .custom-select:not(.bd-ext-select):not(.tool-select),
    #order-standard_cart select,
    #order-standard_cart .custom-select,
    #order-standard_cart select.form-control,
    #order-standard_cart .select-inline,
    .card-sidebar select,
    .sidebar select,
    .panel-sidebar select,
    #inputBillingcycle,
    #inputCountry,
    #registertld,
    #transfertld,
    #subdomaintld,
    #incartsld,
    select[name="currency"],
    select[name="billingcycle"],
    #modalChooseCurrency select {
        display: block !important;
        width: 100% !important;
        height: 46px !important;
        min-height: 46px !important;
        max-height: 46px !important;
        line-height: 44px !important;
        padding: 0 38px 0 14px !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        font-family: var(--font-body, 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif) !important;
        color: #1e293b !important;
        background-color: #ffffff !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23475569' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: right 14px center !important;
        background-size: 14px 10px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        box-sizing: border-box !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        appearance: none !important;
        overflow: visible !important;
        vertical-align: middle !important;
        cursor: pointer !important;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) !important;
    }

    select:focus,
    select.form-control:focus,
    .custom-select:focus,
    #order-standard_cart select:focus {
        border-color: #1b5eaf !important;
        box-shadow: 0 0 0 3px rgba(27, 94, 175, 0.18) !important;
        outline: 0 !important;
    }

    select option {
        padding: 8px 12px !important;
        font-size: 14px !important;
        line-height: 24px !important;
        color: #1e293b !important;
        background-color: #ffffff !important;
    }

    /* 2. Text Inputs & Form Controls */
    #order-standard_cart .field,
    #order-standard_cart .form-control,
    .form-control {
        height: 46px !important;
        min-height: 46px !important;
        padding: 10px 14px;
        font-size: 14px !important;
        line-height: 1.5 !important;
        color: #1e293b !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        box-sizing: border-box !important;
    }

    /* 2a. Prepend Icon Form Groups (Checkout & Account Forms) */
    #order-standard_cart .prepend-icon,
    .prepend-icon {
        position: relative !important;
        display: block !important;
        width: 100% !important;
    }

    #order-standard_cart .prepend-icon .field-icon,
    .prepend-icon .field-icon {
        position: absolute !important;
        top: 0 !important;
        bottom: 0 !important;
        left: 0 !important;
        width: 44px !important;
        height: 46px !important;
        line-height: 46px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        z-index: 4 !important;
        pointer-events: none !important;
        margin: 0 !important;
        padding: 0 !important;
        color: #64748b !important;
        background: transparent !important;
        border: none !important;
    }

    #order-standard_cart .prepend-icon .field-icon i,
    .prepend-icon .field-icon i {
        font-size: 15px !important;
        color: #64748b !important;
        line-height: 1 !important;
        vertical-align: middle !important;
    }

    #order-standard_cart .prepend-icon:focus-within .field-icon i,
    .prepend-icon:focus-within .field-icon i {
        color: #1b5eaf !important;
    }

    /* Prevent duplicate icons on state fields */
    #order-standard_cart .prepend-icon label.field-icon ~ label.field-icon {
        display: none !important;
    }
    #order-standard_cart .prepend-icon label.field-icon.w-hidden + label.field-icon {
        display: flex !important;
    }

    /* Indent text inside inputs with prepend icons so text NEVER overlaps icons */
    #order-standard_cart .prepend-icon .field,
    #order-standard_cart .prepend-icon input.form-control,
    #order-standard_cart .prepend-icon input.field,
    .prepend-icon .field,
    .prepend-icon input.form-control {
        padding-left: 46px !important;
        padding-right: 14px !important;
    }

    /* Indent dropdowns with prepend icons (e.g. Country select) */
    #order-standard_cart .prepend-icon select.field,
    #order-standard_cart .prepend-icon select.form-control,
    #order-standard_cart .prepend-icon select,
    .prepend-icon select {
        padding-left: 46px !important;
        padding-right: 38px !important;
    }

    /* 2b. International Telephone Input (Phone Number & Country Code) */
    #order-standard_cart label[for="inputPhone"].field-icon,
    .prepend-icon label[for="inputPhone"].field-icon,
    #order-standard_cart label#inputPhoneIcon,
    .prepend-icon:has(.intl-tel-input) > label.field-icon {
        display: none !important;
    }

    .intl-tel-input,
    #order-standard_cart .intl-tel-input {
        display: block !important;
        width: 100% !important;
        position: relative !important;
    }

    .intl-tel-input .flag-container,
    #order-standard_cart .intl-tel-input .flag-container {
        position: absolute !important;
        top: 0 !important;
        bottom: 0 !important;
        left: 0 !important;
        z-index: 5 !important;
        display: flex !important;
        align-items: center !important;
        padding: 0 !important;
        height: 46px !important;
    }

    .intl-tel-input .selected-flag,
    #order-standard_cart .intl-tel-input .selected-flag {
        height: 46px !important;
        display: flex !important;
        align-items: center !important;
        padding: 0 10px 0 12px !important;
        gap: 6px !important;
        background-color: #f8fafc !important;
        border-right: 1px solid #cbd5e1 !important;
        border-radius: 6px 0 0 6px !important;
    }

    .intl-tel-input .selected-flag .iti-flag,
    #order-standard_cart .intl-tel-input .selected-flag .iti-flag {
        vertical-align: middle !important;
    }

    .intl-tel-input .selected-flag .selected-dial-code,
    #order-standard_cart .intl-tel-input .selected-flag .selected-dial-code {
        font-size: 13px !important;
        font-weight: 600 !important;
        color: #1e293b !important;
        line-height: 1 !important;
        margin-left: 2px !important;
    }

    .intl-tel-input .selected-flag .iti-arrow,
    #order-standard_cart .intl-tel-input .selected-flag .iti-arrow {
        margin-left: 4px !important;
    }

    .intl-tel-input input[type="tel"],
    #order-standard_cart .intl-tel-input input[type="tel"],
    #order-standard_cart input#inputPhone,
    input#inputPhone {
        padding-left: 100px !important;
        padding-right: 14px !important;
        height: 46px !important;
        line-height: 44px !important;
    }

    /* 3. Promo Code "Validate Code" Button (Scoped exclusively to promo button) */
    button[name="validatepromo"],
    #btnValidatePromoCode,
    .btn-validate,
    .btn-apply-promo,
    #order-standard_cart button[name="validatepromo"],
    .view-cart-promotion-code button[type="submit"] {
        background-color: #1b5eaf !important;
        border-color: #1b5eaf !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        font-size: 14px !important;
        height: 46px !important;
        min-height: 46px !important;
        line-height: 44px !important;
        padding: 0 24px !important;
        border-radius: 6px !important;
        display: block !important;
        width: 100% !important;
        text-align: center !important;
        box-shadow: 0 2px 6px rgba(27, 94, 175, 0.25) !important;
        cursor: pointer !important;
        transition: all 0.2s ease-in-out !important;
    }

    button[name="validatepromo"]:hover,
    button[name="validatepromo"]:focus,
    button[name="validatepromo"]:active,
    #btnValidatePromoCode:hover,
    #btnValidatePromoCode:focus,
    #order-standard_cart button[name="validatepromo"]:hover,
    .view-cart-promotion-code button[type="submit"]:hover {
        background-color: #0c3366 !important;
        border-color: #0c3366 !important;
        color: #ffffff !important;
        opacity: 1 !important;
        box-shadow: 0 4px 14px rgba(12, 51, 102, 0.35) !important;
        transform: translateY(-1px) !important;
    }

    /* 4. Ensure NO button text ever hides on hover across the entire application */
    .btn:hover,
    .btn:focus,
    .btn:active,
    button:hover,
    button:focus {
        opacity: 1 !important;
        text-decoration: none !important;
    }

    .btn-primary:hover,
    .btn-primary:focus,
    .btn-primary:active {
        background-color: #0c3366 !important;
        border-color: #0c3366 !important;
        color: #ffffff !important;
    }

    .btn-success:hover,
    .btn-success:focus,
    .btn-success:active {
        background-color: #00b371 !important;
        border-color: #00b371 !important;
        color: #0c3366 !important;
    }

    /* 5. Domain Search Availability Action Buttons */
    .primary-domain-action-btn-wrap {
        display: block;
        margin: 18px 0;
        text-align: center;
    }

    #btnDomainContinue,
    #btnPrimaryDomainContinue {
        font-weight: 700 !important;
        font-size: 16px !important;
        border-radius: 6px !important;
        box-shadow: 0 4px 14px rgba(27, 94, 175, 0.3) !important;
        padding: 12px 30px !important;
        cursor: pointer !important;
        color: #ffffff !important;
        background-color: #1b5eaf !important;
        border-color: #1b5eaf !important;
    }

    #btnDomainContinue:hover,
    #btnPrimaryDomainContinue:hover {
        background-color: #0c3366 !important;
        border-color: #0c3366 !important;
        color: #ffffff !important;
        transform: translateY(-1px) !important;
    }

    /* 6. Complete Modern Modal Fix - Above Sticky Header & Beautiful Styling */
    .modal-backdrop,
    div.modal-backdrop,
    .modal-backdrop.fade.show,
    .modal-backdrop.fade.in {
        z-index: 104000 !important;
        background-color: rgba(15, 23, 42, 0.75) !important;
        backdrop-filter: blur(4px) !important;
        -webkit-backdrop-filter: blur(4px) !important;
        opacity: 1 !important;
    }

    .modal,
    div.modal,
    #modalRemoveItem,
    #modalEmptyCart,
    .modal-remove-item {
        z-index: 105000 !important;
    }

    body.modal-open .fasty-header,
    body.modal-open .fasty-topbar,
    body.modal-open header.fasty-header {
        z-index: 1000 !important;
    }

    .modal-remove-item .modal-dialog,
    #modalRemoveItem .modal-dialog,
    #modalEmptyCart .modal-dialog {
        max-width: 440px !important;
        width: 90% !important;
        margin: 15vh auto !important;
        z-index: 105001 !important;
        position: relative !important;
    }

    .modal-remove-item .modal-content,
    #modalRemoveItem .modal-content,
    #modalEmptyCart .modal-content {
        border-radius: 16px !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
        background: #ffffff !important;
        overflow: hidden !important;
        padding: 8px 10px 20px 10px !important;
    }

    .modal-remove-item .modal-body,
    #modalRemoveItem .modal-body,
    #modalEmptyCart .modal-body {
        padding: 30px 24px 20px 24px !important;
        text-align: center !important;
        color: #475569 !important;
        font-size: 15px !important;
        line-height: 1.5 !important;
    }

    .modal-remove-item .close,
    #modalRemoveItem .close,
    #modalEmptyCart .close {
        position: absolute !important;
        top: 14px !important;
        right: 16px !important;
        font-size: 22px !important;
        color: #94a3b8 !important;
        opacity: 0.8 !important;
        background: transparent !important;
        border: none !important;
        cursor: pointer !important;
        transition: color 0.2s !important;
        z-index: 10 !important;
    }
    .modal-remove-item .close:hover,
    #modalRemoveItem .close:hover,
    #modalEmptyCart .close:hover {
        color: #0f172a !important;
        opacity: 1 !important;
    }

    .modal-remove-item .modal-title,
    #modalRemoveItem .modal-title,
    #modalEmptyCart .modal-title {
        display: block !important;
        text-align: center !important;
        margin-bottom: 12px !important;
        border: none !important;
    }

    .modal-remove-item .modal-title i,
    #modalRemoveItem .modal-title i,
    #modalEmptyCart .modal-title i {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 58px !important;
        height: 58px !important;
        border-radius: 50% !important;
        background: #fef2f2 !important;
        color: #ef4444 !important;
        font-size: 24px !important;
        margin: 0 auto 14px auto !important;
        padding: 0 !important;
    }

    .modal-remove-item .modal-title span,
    #modalRemoveItem .modal-title span,
    #modalEmptyCart .modal-title span {
        display: block !important;
        font-size: 20px !important;
        font-weight: 700 !important;
        color: #0f172a !important;
    }

    .modal-remove-item .modal-footer,
    #modalRemoveItem .modal-footer,
    #modalEmptyCart .modal-footer {
        border-top: none !important;
        padding: 10px 24px 10px 24px !important;
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        gap: 12px !important;
    }

    /* Side-by-side buttons in Remove Modal */
    .modal-remove-item .modal-footer .btn,
    #modalRemoveItem .modal-footer .btn,
    #modalEmptyCart .modal-footer .btn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: auto !important;
        min-width: 120px !important;
        height: 42px !important;
        line-height: 40px !important;
        padding: 0 20px !important;
        border-radius: 8px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        margin: 0 !important;
        cursor: pointer !important;
        box-shadow: none !important;
        transition: all 0.2s ease !important;
    }

    /* "No" / Cancel Button - Light clean slate neutral style */
    .modal-remove-item .modal-footer .btn-default,
    #modalRemoveItem .modal-footer .btn-default,
    #modalEmptyCart .modal-footer .btn-default {
        background-color: #f1f5f9 !important;
        border: 1px solid #cbd5e1 !important;
        color: #334155 !important;
    }
    .modal-remove-item .modal-footer .btn-default:hover,
    #modalRemoveItem .modal-footer .btn-default:hover,
    #modalEmptyCart .modal-footer .btn-default:hover {
        background-color: #e2e8f0 !important;
        border-color: #94a3b8 !important;
        color: #0f172a !important;
        transform: translateY(-1px) !important;
    }

    /* "Yes" / Confirm Remove Button - Danger red style */
    .modal-remove-item .modal-footer .btn-primary,
    #modalRemoveItem .modal-footer .btn-primary,
    #modalEmptyCart .modal-footer .btn-primary {
        background-color: #dc2626 !important;
        border: 1px solid #dc2626 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25) !important;
    }
    .modal-remove-item .modal-footer .btn-primary:hover,
    #modalRemoveItem .modal-footer .btn-primary:hover,
    #modalEmptyCart .modal-footer .btn-primary:hover {
        background-color: #b91c1c !important;
        border-color: #b91c1c !important;
        color: #ffffff !important;
        box-shadow: 0 6px 16px rgba(220, 38, 38, 0.35) !important;
        transform: translateY(-1px) !important;
    }

    /* Mobile Navbar - Exact Same Vertical Alignment for Cart, Login & Nav Toggle */
    @media (max-width: 991px) {
        .header-actions {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            gap: 10px !important;
            height: auto !important;
            margin: 0 !important;
        }

        /* 1. Cart Button */
        .header-actions .btn-cart {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 38px !important;
            height: 38px !important;
            min-width: 38px !important;
            padding: 0 !important;
            margin: 0 !important;
            border-radius: 50% !important;
            position: relative !important;
            box-sizing: border-box !important;
            line-height: 1 !important;
            vertical-align: middle !important;
            background: #f1f5f9 !important;
            border: 1px solid #e2e8f0 !important;
            color: #1e293b !important;
        }
        .header-actions .btn-cart i {
            font-size: 15px !important;
            line-height: 1 !important;
            margin: 0 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }
        .header-actions .btn-cart .cart-count-badge {
            position: absolute !important;
            top: -3px !important;
            right: -3px !important;
            width: 18px !important;
            height: 18px !important;
            font-size: 10px !important;
            line-height: 18px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            border-radius: 50% !important;
            background: #00d084 !important;
            color: #ffffff !important;
        }

        /* 2. Login / Client Area Button */
        .header-actions .topbar-dropdown {
            display: inline-flex !important;
            align-items: center !important;
            height: 38px !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .header-actions .btn-signin {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            height: 38px !important;
            min-height: 38px !important;
            max-height: 38px !important;
            padding: 0 14px !important;
            margin: 0 !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            border-radius: 20px !important;
            gap: 6px !important;
            white-space: nowrap !important;
            background: rgba(27, 94, 175, 0.08) !important;
            color: #1b5eaf !important;
            border: 1px solid rgba(27, 94, 175, 0.2) !important;
            text-decoration: none !important;
            line-height: 1 !important;
            box-sizing: border-box !important;
            vertical-align: middle !important;
        }
        .header-actions .btn-signin i {
            font-size: 13px !important;
            line-height: 1 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin: 0 !important;
        }
        .header-actions .btn-signin:hover {
            background: #1b5eaf !important;
            color: #ffffff !important;
        }
        .header-actions .btn-register-primary {
            display: none !important;
        }

        /* 3. Mobile Hamburger Toggle */
        .header-actions .mobile-nav-toggle {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 38px !important;
            height: 38px !important;
            min-width: 38px !important;
            padding: 0 !important;
            margin: 0 !important;
            border-radius: 8px !important;
            border: none !important;
            background: transparent !important;
            color: #0f172a !important;
            cursor: pointer !important;
            line-height: 1 !important;
            box-sizing: border-box !important;
            vertical-align: middle !important;
        }
        .header-actions .mobile-nav-toggle i {
            font-size: 21px !important;
            line-height: 1 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin: 0 !important;
            padding: 0 !important;
        }
    }

    @media (max-width: 480px) {
        .brand-logo img {
            max-height: 32px !important;
            max-width: 120px !important;
        }
        .header-actions {
            gap: 6px !important;
        }
        .header-actions .btn-cart {
            width: 35px !important;
            height: 35px !important;
            min-width: 35px !important;
        }
        .header-actions .btn-cart i {
            font-size: 14px !important;
        }
        .header-actions .topbar-dropdown {
            height: 35px !important;
        }
        .header-actions .btn-signin {
            height: 35px !important;
            min-height: 35px !important;
            max-height: 35px !important;
            padding: 0 10px !important;
            font-size: 12px !important;
            gap: 4px !important;
        }
        .header-actions .btn-signin i {
            font-size: 12px !important;
        }
        .header-actions .mobile-nav-toggle {
            width: 35px !important;
            height: 35px !important;
            min-width: 35px !important;
        }
        .header-actions .mobile-nav-toggle i {
            font-size: 19px !important;
        }
    }

    /* 15. Tools Mega Dropdown (6 Categorized Columns & Sections) */
    .nav-dropdown.tools-mega-dropdown {
        min-width: 860px !important;
        max-width: 900px !important;
        padding: 20px 22px 16px !important;
        left: 50% !important;
        transform: translateX(-50%) translateY(10px) !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 16px !important;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18), 0 0 0 1px rgba(0,0,0,0.06) !important;
        border-radius: 16px !important;
        background: #ffffff !important;
    }
    .fasty-nav > li:hover .nav-dropdown.tools-mega-dropdown {
        transform: translateX(-50%) translateY(0) !important;
    }
    .tools-mega-grid {
        display: grid !important;
        grid-template-columns: repeat(3, 1fr) !important;
        gap: 16px 22px !important;
    }
    .tools-mega-col {
        display: flex !important;
        flex-direction: column !important;
        gap: 16px !important;
    }
    .tool-category-group {
        display: flex !important;
        flex-direction: column !important;
        gap: 3px !important;
    }
    .tool-cat-header {
        display: flex !important;
        align-items: center !important;
        gap: 7px !important;
        font-size: 11.5px !important;
        font-weight: 800 !important;
        color: #1b5eaf !important;
        text-transform: uppercase !important;
        letter-spacing: 0.6px !important;
        padding: 2px 6px 5px !important;
        border-bottom: 1px solid #f1f5f9 !important;
        margin-bottom: 3px !important;
    }
    .tools-mega-dropdown .dropdown-item-link {
        padding: 5px 8px !important;
        border-radius: 8px !important;
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        text-decoration: none !important;
        transition: all 0.18s ease !important;
    }
    .tools-mega-dropdown .dropdown-item-link:hover {
        background: #f8fafc !important;
        transform: translateX(3px) !important;
    }
    .tools-mega-dropdown .dropdown-icon-box {
        width: 30px !important;
        height: 30px !important;
        min-width: 30px !important;
        font-size: 12.5px !important;
        border-radius: 7px !important;
        background: #f1f5f9 !important;
        color: #1b5eaf !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        transition: all 0.18s ease !important;
    }
    .tools-mega-dropdown .dropdown-item-link:hover .dropdown-icon-box {
        background: #1b5eaf !important;
        color: #ffffff !important;
    }
    .tools-mega-dropdown .dropdown-item-title {
        font-size: 13px !important;
        font-weight: 700 !important;
        color: #0f172a !important;
        display: flex !important;
        align-items: center !important;
        gap: 6px !important;
        line-height: 1.3 !important;
    }
    .tools-mega-dropdown .dropdown-item-desc {
        font-size: 11px !important;
        color: #64748b !important;
        line-height: 1.2 !important;
    }
    .tool-mini-badge {
        font-size: 9.5px !important;
        font-weight: 700 !important;
        padding: 1px 6px !important;
        border-radius: 10px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.3px !important;
        line-height: 1.4 !important;
    }
    .badge-ai {
        background: linear-gradient(135deg, #f59e0b, #d97706) !important;
        color: #ffffff !important;
    }
    .badge-hot {
        background: linear-gradient(135deg, #ef4444, #dc2626) !important;
        color: #ffffff !important;
    }
    .badge-grade {
        background: linear-gradient(135deg, #10b981, #059669) !important;
        color: #ffffff !important;
    }
    .badge-allinone {
        background: linear-gradient(135deg, #0891b2, #0284c7) !important;
        color: #ffffff !important;
    }
    .tools-mega-footer {
        border-top: 1px solid #e2e8f0 !important;
        padding-top: 12px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
    }
    .tools-mega-footer-link {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        color: #1b5eaf !important;
        text-decoration: none !important;
        padding: 6px 14px !important;
        border-radius: 6px !important;
        background: #eff6ff !important;
        transition: all 0.2s ease !important;
    }
    .tools-mega-footer-link:hover {
        background: #1b5eaf !important;
        color: #ffffff !important;
    }

    /* 15b. Mobile Drawer Tools Sub-Menu Styles */
    .drawer-item-has-submenu {
        border-top: 1px solid #e2e8f0;
        margin-top: 6px;
        padding-top: 6px;
    }
    .drawer-submenu-header {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 10px 14px !important;
        border-radius: 8px !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        user-select: none !important;
    }
    .drawer-submenu-header:hover,
    .drawer-submenu-header.active {
        background: #eff6ff !important;
    }
    .drawer-submenu-title {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        font-size: 14px !important;
        font-weight: 700 !important;
        color: #0f172a !important;
    }
    .drawer-submenu-header.active .drawer-submenu-title {
        color: #1b5eaf !important;
    }
    .drawer-submenu-badges {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
    }
    .drawer-hub-btn {
        background: #1b5eaf !important;
        color: #ffffff !important;
        font-size: 10px !important;
        font-weight: 700 !important;
        padding: 2px 7px !important;
        border-radius: 10px !important;
        text-decoration: none !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
    }
    .drawer-chevron {
        font-size: 12px !important;
        color: #64748b !important;
        transition: transform 0.25s ease !important;
    }
    .drawer-submenu-header.active .drawer-chevron {
        transform: rotate(180deg) !important;
        color: #1b5eaf !important;
    }
    .drawer-submenu-body {
        padding: 8px 8px 12px !important;
        background: #f8fafc !important;
        border-radius: 10px !important;
        margin: 4px 0 8px !important;
        border: 1px solid #e2e8f0 !important;
    }
    .drawer-all-tools-banner {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        background: #1b5eaf !important;
        color: #ffffff !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        padding: 9px 12px !important;
        border-radius: 8px !important;
        text-decoration: none !important;
        margin-bottom: 8px !important;
        box-shadow: 0 2px 6px rgba(27, 94, 175, 0.25) !important;
    }
    .drawer-all-tools-banner:hover {
        background: #154b8c !important;
        color: #ffffff !important;
    }
    .drawer-cat-accordion {
        margin-bottom: 6px !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 8px !important;
        background: #ffffff !important;
        overflow: hidden !important;
    }
    .drawer-cat-header {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 9px 12px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        color: #1e293b !important;
        cursor: pointer !important;
        background: #ffffff !important;
        transition: background 0.2s ease !important;
        user-select: none !important;
    }
    .drawer-cat-header:hover,
    .drawer-cat-header.active {
        background: #f1f5f9 !important;
        color: #1b5eaf !important;
    }
    .drawer-cat-header .cat-chevron {
        font-size: 10.5px !important;
        color: #94a3b8 !important;
        transition: transform 0.2s ease !important;
    }
    .drawer-cat-header.active .cat-chevron,
    .drawer-cat-accordion.active .cat-chevron {
        transform: rotate(180deg) !important;
        color: #1b5eaf !important;
    }
    .drawer-cat-links {
        display: none;
        padding: 4px 6px 6px !important;
        background: #fafafa !important;
        border-top: 1px solid #f1f5f9 !important;
    }
    .drawer-cat-accordion.active .drawer-cat-links,
    .drawer-cat-header.active + .drawer-cat-links {
        display: block !important;
    }
    .drawer-cat-links a {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        padding: 6px 10px !important;
        font-size: 12px !important;
        color: #334155 !important;
        text-decoration: none !important;
        border-radius: 6px !important;
        transition: all 0.15s ease !important;
    }
    .drawer-cat-links a:hover {
        background: #e2e8f0 !important;
        color: #1b5eaf !important;
    }
    .drawer-cat-links a i {
        width: 16px !important;
        font-size: 12px !important;
        text-align: center !important;
        color: #64748b !important;
    }
    .drawer-cat-links a:hover i {
        color: #1b5eaf !important;
    }

    /* 16. Store Products Pricing Card Professional Overrides */
    #order-standard_cart .products .product footer {
        border-top: 1px solid #e2e8f0 !important;
        background: #f8fafc !important;
        padding: 16px 20px !important;
        border-radius: 0 0 12px 12px !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        gap: 10px !important;
    }
    #order-standard_cart .product-pricing {
        margin: 0 !important;
        padding: 0 !important;
        text-align: center !important;
    }
    #order-standard_cart .product-pricing .price {
        font-size: 26px !important;
        font-weight: 800 !important;
        color: #1b5eaf !important;
        line-height: 1.2 !important;
        font-family: 'Outfit', sans-serif !important;
    }
    #order-standard_cart .product-pricing .cycle {
        display: inline-block !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        color: #0284c7 !important;
        background: #e0f2fe !important;
        padding: 3px 10px !important;
        border-radius: 12px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        margin-top: 4px !important;
    }
    #order-standard_cart .btn-order-now {
        width: 100% !important;
        max-width: 220px !important;
        background: linear-gradient(135deg, #1b5eaf, #2563eb) !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 30px !important;
        font-weight: 700 !important;
        font-size: 14px !important;
        padding: 10px 22px !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25) !important;
        transition: all 0.25s ease !important;
        text-align: center !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
    }
    #order-standard_cart .btn-order-now:hover {
        background: linear-gradient(135deg, #164e8d, #1d4ed8) !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 18px rgba(37, 99, 235, 0.35) !important;
    }
    </style>
</head>
<body data-phone-cc-input="{$phoneNumberInputStyle}">

{$headeroutput}

<!-- Top Announcement Notice Ticker Bar (Notice: [ ] Ticker) - Hidden on Client Dashboard end -->
{if $headerNoticeAnnouncements && count($headerNoticeAnnouncements) > 0 && (!$loggedin || $templatefile == 'homepage')}
{literal}
<style>
.fwh-top-ticker-bar {
    background: #16a34a !important;
    color: #ffffff !important;
    font-size: 13.5px !important;
    font-weight: 600 !important;
    position: relative !important;
    z-index: 1050 !important;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.12) !important;
    display: flex !important;
    align-items: center !important;
    height: 38px !important;
    max-height: 38px !important;
    min-height: 38px !important;
    overflow: hidden !important;
    line-height: 38px !important;
    margin: 0 !important;
    padding: 0 !important;
    box-sizing: border-box !important;
    width: 100% !important;
}
.fwh-ticker-badge {
    background: #0f172a !important;
    color: #ffffff !important;
    padding: 0 16px !important;
    height: 38px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-weight: 800 !important;
    font-size: 12.5px !important;
    letter-spacing: 0.5px !important;
    white-space: nowrap !important;
    z-index: 10 !important;
    flex-shrink: 0 !important;
    box-shadow: 2px 0 8px rgba(0, 0, 0, 0.25) !important;
    text-transform: uppercase !important;
}
.fwh-ticker-badge i {
    color: #22c55e !important;
    font-size: 13px !important;
    margin-right: 6px !important;
}
.fwh-ticker-marquee-wrap {
    flex: 1 !important;
    overflow: hidden !important;
    position: relative !important;
    display: flex !important;
    align-items: center !important;
    height: 38px !important;
    width: 100% !important;
    mask-image: linear-gradient(to right, transparent, black 20px, black calc(100% - 20px), transparent);
    -webkit-mask-image: linear-gradient(to right, transparent, black 20px, black calc(100% - 20px), transparent);
}
.fwh-ticker-track {
    display: inline-flex !important;
    align-items: center !important;
    white-space: nowrap !important;
    width: max-content !important;
    animation: fwhSeamlessMarquee 50s linear infinite !important;
    will-change: transform !important;
}
.fwh-ticker-marquee-wrap:hover .fwh-ticker-track {
    animation-play-state: paused !important;
}
.fwh-ticker-group {
    display: inline-flex !important;
    align-items: center !important;
    white-space: nowrap !important;
    flex-shrink: 0 !important;
}
.fwh-ticker-item {
    color: #ffffff !important;
    text-decoration: none !important;
    padding: 0 24px !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    font-weight: 600 !important;
    font-size: 13.5px !important;
    transition: opacity 0.2s ease, color 0.2s ease !important;
}
.fwh-ticker-item:hover {
    text-decoration: underline !important;
    opacity: 0.95 !important;
    color: #fef08a !important;
}
.fwh-ticker-separator {
    color: #facc15 !important;
    font-size: 12px !important;
    margin-right: 6px !important;
    display: inline-block !important;
}
@keyframes fwhSeamlessMarquee {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%);
    }
}
@media (max-width: 768px) {
    .fwh-top-ticker-bar {
        height: 34px !important;
        max-height: 34px !important;
        min-height: 34px !important;
        line-height: 34px !important;
    }
    .fwh-ticker-badge {
        height: 34px !important;
        padding: 0 10px !important;
        font-size: 11px !important;
    }
    .fwh-ticker-marquee-wrap {
        height: 34px !important;
    }
    .fwh-ticker-item {
        font-size: 12px !important;
        padding: 0 14px !important;
    }
}
</style>
{/literal}
<div class="fwh-top-ticker-bar">
    <div class="fwh-ticker-badge">
        <i class="fas fa-bullhorn"></i> Notice:
    </div>
    <div class="fwh-ticker-marquee-wrap">
        <div class="fwh-ticker-track">
            <div class="fwh-ticker-group">
                {foreach $headerNoticeAnnouncements as $ann}
                    <a href="{$WEB_ROOT}/{$ann.url}" class="fwh-ticker-item">
                        <span class="fwh-ticker-separator"><i class="fas fa-star" style="color: #facc15; font-size: 10px;"></i></span> {$ann.title}
                    </a>
                {/foreach}
                {foreach $headerNoticeAnnouncements as $ann}
                    <a href="{$WEB_ROOT}/{$ann.url}" class="fwh-ticker-item">
                        <span class="fwh-ticker-separator"><i class="fas fa-star" style="color: #facc15; font-size: 10px;"></i></span> {$ann.title}
                    </a>
                {/foreach}
            </div>
            <div class="fwh-ticker-group" aria-hidden="true">
                {foreach $headerNoticeAnnouncements as $ann}
                    <a href="{$WEB_ROOT}/{$ann.url}" class="fwh-ticker-item">
                        <span class="fwh-ticker-separator"><i class="fas fa-star" style="color: #facc15; font-size: 10px;"></i></span> {$ann.title}
                    </a>
                {/foreach}
                {foreach $headerNoticeAnnouncements as $ann}
                    <a href="{$WEB_ROOT}/{$ann.url}" class="fwh-ticker-item">
                        <span class="fwh-ticker-separator"><i class="fas fa-star" style="color: #facc15; font-size: 10px;"></i></span> {$ann.title}
                    </a>
                {/foreach}
            </div>
        </div>
    </div>
</div>
{/if}

{include file="$template/includes/verifyemail.tpl"}

<!-- Client Area SaaS Portal Layout vs Public Site Header -->
{if $loggedin && $templatefile != 'homepage'}
    <!-- ==========================================================================
         FARIDPUR WEB HOST - CLIENT PORTAL LAYOUT (PUTULHOST-STYLE SAAS EXPERIENCE)
         ========================================================================== -->
    <div class="ph-portal-wrapper" id="phPortalWrapper">
        <script>
            (function() {
                try {
                    if (localStorage.getItem('fwh_sidebar_mini') === '1') {
                        document.getElementById('phPortalWrapper').classList.add('ph-sidebar-collapsed');
                    }
                } catch(e) {}
            })();
        </script>
        <!-- Sidebar -->
        <aside class="ph-portal-sidebar" id="phPortalSidebar">
            <!-- Sidebar Header / Brand Logo & Toggle Button -->
            <div class="ph-sidebar-brand">
                <a href="{$WEB_ROOT}/clientarea.php" class="ph-brand-link">
                    {if $themeSettings.logo_white_url}
                        <img src="{$themeSettings.logo_white_url}" alt="{$companyname}" class="ph-sidebar-logo" />
                    {elseif $themeSettings.logo_url}
                        <img src="{$themeSettings.logo_url}" alt="{$companyname}" class="ph-sidebar-logo ph-logo-white-filter" />
                    {else}
                        <img src="{$WEB_ROOT}/templates/{$template}/img/logo.svg" alt="{$companyname}" class="ph-sidebar-logo ph-logo-white-filter" />
                    {/if}
                </a>
                <a href="{$WEB_ROOT}/clientarea.php" class="ph-brand-mini-link" title="{$companyname}">
                    <i class="fas fa-server"></i>
                </a>
                <button type="button" class="ph-sidebar-collapse-btn d-none d-lg-inline-flex" id="sidebarCollapseBtn" title="Toggle Sidebar (Minimize / Maximize)" aria-label="Toggle Sidebar">
                    <i class="fas fa-chevron-left" id="sidebarCollapseIcon"></i>
                </button>
            </div>

            <!-- Navigation Menu -->
            <nav class="ph-sidebar-nav">
                <ul class="ph-nav-list">
                    <li class="ph-nav-item {if $templatefile == 'clientareahome'}active{/if}">
                        <a href="{$WEB_ROOT}/clientarea.php" class="ph-nav-link" data-title="Dashboard">
                            <i class="fas fa-th-large ph-nav-icon"></i>
                            <span class="ph-nav-text">Dashboard</span>
                        </a>
                    </li>

                    <li class="ph-nav-category">SERVICES</li>
                    <li class="ph-nav-item {if $templatefile == 'clientareaproducts' || ($filename == 'clientarea' && $action == 'services')}active{/if}">
                        <a href="{$WEB_ROOT}/clientarea.php?action=services" class="ph-nav-link" data-title="My Services">
                            <i class="fas fa-server ph-nav-icon"></i>
                            <span class="ph-nav-text">My Services</span>
                        </a>
                    </li>
                    <li class="ph-nav-item {if $templatefile == 'clientareadomains' || ($filename == 'clientarea' && $action == 'domains')}active{/if}">
                        <a href="{$WEB_ROOT}/clientarea.php?action=domains" class="ph-nav-link" data-title="My Domains">
                            <i class="fas fa-globe ph-nav-icon"></i>
                            <span class="ph-nav-text">My Domains</span>
                        </a>
                    </li>

                    <li class="ph-nav-category">BILLING</li>
                    <li class="ph-nav-item {if $templatefile == 'clientareainvoices' || ($filename == 'clientarea' && $action == 'invoices')}active{/if}">
                        <a href="{$WEB_ROOT}/clientarea.php?action=invoices" class="ph-nav-link" data-title="My Invoices">
                            <i class="fas fa-file-invoice ph-nav-icon"></i>
                            <span class="ph-nav-text">My Invoices</span>
                        </a>
                    </li>
                    <li class="ph-nav-item {if $filename == 'clientarea' && $action == 'addfunds'}active{/if}">
                        <a href="{$WEB_ROOT}/clientarea.php?action=addfunds" class="ph-nav-link" data-title="Add Funds">
                            <i class="fas fa-plus-circle ph-nav-icon"></i>
                            <span class="ph-nav-text">Add Funds</span>
                        </a>
                    </li>
                    <li class="ph-nav-item {if $filename == 'credithistory' || ($filename == 'clientarea' && $action == 'credithistory')}active{/if}">
                        <a href="{$WEB_ROOT}/credithistory.php" class="ph-nav-link" data-title="Credit History">
                            <i class="fas fa-history ph-nav-icon"></i>
                            <span class="ph-nav-text">Credit History</span>
                        </a>
                    </li>

                    <li class="ph-nav-category">SUPPORT</li>
                    <li class="ph-nav-item {if $filename == 'supporttickets' || $templatefile == 'supportticketslist' || $templatefile == 'viewticket'}active{/if}">
                        <a href="{$WEB_ROOT}/supporttickets.php" class="ph-nav-link" data-title="Support Tickets">
                            <i class="fas fa-ticket-alt ph-nav-icon"></i>
                            <span class="ph-nav-text">Support Tickets</span>
                        </a>
                    </li>
                    <li class="ph-nav-item {if $filename == 'submitticket' || $templatefile == 'supportticketsubmit-stepone' || $templatefile == 'supportticketsubmit-steptwo'}active{/if}">
                        <a href="{$WEB_ROOT}/submitticket.php" class="ph-nav-link" data-title="Open Ticket">
                            <i class="fas fa-plus-circle ph-nav-icon"></i>
                            <span class="ph-nav-text">Open Ticket</span>
                        </a>
                    </li>
                    <li class="ph-nav-item">
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#modalSupportPin" class="ph-nav-link" data-title="Support PIN">
                            <i class="fas fa-key ph-nav-icon"></i>
                            <span class="ph-nav-text">Support PIN</span>
                        </a>
                    </li>
                    <li class="ph-nav-item {if $filename == 'serverstatus'}active{/if}">
                        <a href="{$WEB_ROOT}/serverstatus.php" class="ph-nav-link" data-title="Server Status">
                            <i class="fas fa-tachometer-alt ph-nav-icon"></i>
                            <span class="ph-nav-text">Server Status</span>
                        </a>
                    </li>
                    <li class="ph-nav-item {if $filename == 'knowledgebase'}active{/if}">
                        <a href="{$WEB_ROOT}/index.php?rp=/knowledgebase" class="ph-nav-link" data-title="Knowledgebase">
                            <i class="fas fa-book ph-nav-icon"></i>
                            <span class="ph-nav-text">Knowledgebase</span>
                        </a>
                    </li>

                    {if $is_domain_reseller_active || $isDomainReseller}
                    <li class="ph-nav-category">DOMAIN RESELLER</li>
                    <li class="ph-nav-item {if $smarty.get.m == 'DomainsReseller' && !$smarty.get.action}active{/if}">
                        <a href="{$WEB_ROOT}/index.php?m=DomainsReseller" class="ph-nav-link" data-title="Reseller Dashboard">
                            <i class="fas fa-layer-group ph-nav-icon" style="color: #34d399;"></i>
                            <span class="ph-nav-text">Reseller Dashboard</span>
                        </a>
                    </li>
                    <li class="ph-nav-item {if $filename == 'reseller_domain_pricing'}active{/if}">
                        <a href="{$WEB_ROOT}/reseller_domain_pricing.php" class="ph-nav-link" data-title="Wholesale Pricing">
                            <i class="fas fa-tags ph-nav-icon" style="color: #38bdf8;"></i>
                            <span class="ph-nav-text">Wholesale Pricing</span>
                        </a>
                    </li>
                    <li class="ph-nav-item {if $smarty.get.m == 'DomainsReseller' && $smarty.get.action == 'download'}active{/if}">
                        <a href="{$WEB_ROOT}/index.php?m=DomainsReseller&action=download" class="ph-nav-link" data-title="Download Module">
                            <i class="fas fa-download ph-nav-icon" style="color: #fbbf24;"></i>
                            <span class="ph-nav-text">Download Module</span>
                        </a>
                    </li>
                    {/if}

                    <li class="ph-nav-category">OTHERS</li>
                    <li class="ph-nav-item {if $filename == 'kyc' || $templatefile == 'kyc'}active{/if}">
                        <a href="{$WEB_ROOT}/kyc.php" class="ph-nav-link" data-title="KYC Verification">
                            <i class="fas fa-id-card ph-nav-icon" style="color: #00d084;"></i>
                            <span class="ph-nav-text">KYC Verification</span>
                        </a>
                    </li>
                    <li class="ph-nav-item {if $filename == 'affiliates'}active{/if}">
                        <a href="{$WEB_ROOT}/affiliates.php" class="ph-nav-link" data-title="Affiliates">
                            <i class="fas fa-users ph-nav-icon" style="color: #a78bfa;"></i>
                            <span class="ph-nav-text">Affiliates</span>
                        </a>
                    </li>
                    <li class="ph-nav-item">
                        <a href="{$WEB_ROOT}/index.php" class="ph-nav-link" data-title="Go to Main Site">
                            <i class="fas fa-arrow-left ph-nav-icon"></i>
                            <span class="ph-nav-text">Go to Main Site</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Bottom Profile Card -->
            <div class="ph-sidebar-profile-box">
                <div class="dropdown dropup w-100">
                    <div class="ph-profile-card" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <div class="ph-profile-avatar">
                            {if $clientUserInitial}
                                {$clientUserInitial}
                            {else}
                                <i class="fas fa-user"></i>
                            {/if}
                        </div>
                        <div class="ph-profile-info">
                            <div class="ph-profile-name">{$clientsdetails.firstname} {$clientsdetails.lastname}</div>
                            <div class="ph-profile-balance">
                                {if $clientsstats.creditbalance}{$clientsstats.creditbalance}{else}TK 0.00 BDT{/if}
                            </div>
                        </div>
                        <div class="ph-profile-arrow">
                            <i class="fas fa-chevron-up"></i>
                        </div>
                    </div>
                    <div class="dropdown-menu ph-profile-dropdown shadow">
                        <div class="dropdown-header font-weight-bold text-dark">{$clientsdetails.email}</div>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{$WEB_ROOT}/clientarea.php?action=details"><i class="fas fa-user-edit mr-2 text-muted"></i> Account Details</a>
                        <a class="dropdown-item" href="{$WEB_ROOT}/kyc.php"><i class="fas fa-id-card mr-2" style="color: #005f59;"></i> KYC Verification</a>
                        <a class="dropdown-item" href="{$WEB_ROOT}/index.php?rp=/account/users"><i class="fas fa-users-cog mr-2 text-muted"></i> User Management</a>
                        <a class="dropdown-item" href="{$WEB_ROOT}/clientarea.php?action=contacts"><i class="fas fa-address-book mr-2 text-muted"></i> Contacts</a>
                        <a class="dropdown-item" href="{$WEB_ROOT}/index.php?rp=/user/security"><i class="fas fa-shield-alt mr-2 text-muted"></i> Account Security</a>
                        <a class="dropdown-item" href="{$WEB_ROOT}/clientarea.php?action=emails"><i class="fas fa-envelope-open-text mr-2 text-muted"></i> Email History</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{$WEB_ROOT}/index.php?rp=/user/profile"><i class="fas fa-user mr-2 text-muted"></i> Your Profile</a>
                        <a class="dropdown-item" href="{$WEB_ROOT}/clientarea.php?action=changepw"><i class="fas fa-lock mr-2 text-muted"></i> Change Password</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-danger font-weight-bold" href="{$WEB_ROOT}/logout.php"><i class="fas fa-sign-out-alt mr-2"></i> Logout</a>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Mobile Drawer Backdrop -->
        <div class="ph-sidebar-backdrop" id="phSidebarBackdrop"></div>

        <!-- Portal Main Content Column -->
        <div class="ph-portal-content-area">
            <!-- Mobile Top Header Bar (<992px) -->
            <div class="ph-mobile-topbar d-lg-none">
                <button type="button" class="ph-mobile-toggle-btn" id="phSidebarToggle" aria-label="Toggle Portal Menu">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="ph-mobile-logo">
                    <a href="{$WEB_ROOT}/clientarea.php">
                        {if $themeSettings.logo_url}
                            <img src="{$themeSettings.logo_url}" alt="{$companyname}" style="height: 32px; object-fit: contain;" />
                        {else}
                            <img src="{$WEB_ROOT}/templates/{$template}/img/logo.svg" alt="{$companyname}" style="height: 32px; object-fit: contain;" />
                        {/if}
                    </a>
                </div>
                <div class="ph-mobile-actions">
                    <a href="{$WEB_ROOT}/cart.php?a=view" class="ph-mobile-cart-btn" title="View Cart">
                        <i class="fas fa-shopping-cart"></i>
                        {if $cartitemcount > 0}
                            <span class="badge badge-danger ph-cart-badge">{$cartitemcount}</span>
                        {/if}
                    </a>
                    <div class="dropdown ph-mobile-user-dropdown">
                        <button type="button" class="ph-mobile-user-avatar" id="phMobileUserMenuBtn" data-toggle="dropdown" data-display="static" aria-haspopup="true" aria-expanded="false" aria-label="User Profile">
                            <i class="fas fa-user-circle"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right ph-mobile-profile-menu shadow" aria-labelledby="phMobileUserMenuBtn">
                            <div class="dropdown-header font-weight-bold text-dark">
                                <div style="font-size: 13.5px; font-weight: 700; color: #0f172a;">{$clientsdetails.firstname} {$clientsdetails.lastname}</div>
                                <div style="font-size: 11.5px; color: #64748b; word-break: break-all;">{$clientsdetails.email}</div>
                                <div style="font-size: 11px; color: #059669; font-weight: 600; margin-top: 3px;">
                                    Balance: {if $clientsstats.creditbalance}{$clientsstats.creditbalance}{else}TK 0.00 BDT{/if}
                                </div>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{$WEB_ROOT}/clientarea.php?action=details"><i class="fas fa-user-edit mr-2 text-muted"></i> Account Details</a>
                            <a class="dropdown-item" href="{$WEB_ROOT}/kyc.php"><i class="fas fa-id-card mr-2" style="color: #005f59;"></i> KYC Verification</a>
                            <a class="dropdown-item" href="{$WEB_ROOT}/index.php?rp=/account/users"><i class="fas fa-users-cog mr-2 text-muted"></i> User Management</a>
                            <a class="dropdown-item" href="{$WEB_ROOT}/clientarea.php?action=contacts"><i class="fas fa-address-book mr-2 text-muted"></i> Contacts</a>
                            <a class="dropdown-item" href="{$WEB_ROOT}/index.php?rp=/user/security"><i class="fas fa-shield-alt mr-2 text-muted"></i> Account Security</a>
                            <a class="dropdown-item" href="{$WEB_ROOT}/clientarea.php?action=emails"><i class="fas fa-envelope-open-text mr-2 text-muted"></i> Email History</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{$WEB_ROOT}/index.php?rp=/user/profile"><i class="fas fa-user mr-2 text-muted"></i> Your Profile</a>
                            <a class="dropdown-item" href="{$WEB_ROOT}/clientarea.php?action=changepw"><i class="fas fa-lock mr-2 text-muted"></i> Change Password</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger font-weight-bold" href="{$WEB_ROOT}/logout.php"><i class="fas fa-sign-out-alt mr-2"></i> Logout</a>
                        </div>
                    </div>
                    <script>
                    (function() {
                        function lockMobileMenuPos() {
                            var el = document.querySelector('.ph-mobile-profile-menu');
                            if (el) {
                                el.style.setProperty('position', 'absolute', 'important');
                                el.style.setProperty('top', 'calc(100% + 8px)', 'important');
                                el.style.setProperty('right', '0px', 'important');
                                el.style.setProperty('left', 'auto', 'important');
                                el.style.setProperty('transform', 'none', 'important');
                            }
                        }
                        document.addEventListener('click', function(e) {
                            if (e.target && (e.target.closest('#phMobileUserMenuBtn') || e.target.closest('.ph-mobile-user-dropdown'))) {
                                setTimeout(lockMobileMenuPos, 10);
                                setTimeout(lockMobileMenuPos, 50);
                            }
                        });
                        if (window.jQuery) {
                            jQuery(document).on('show.bs.dropdown shown.bs.dropdown', '.ph-mobile-user-dropdown', function() {
                                lockMobileMenuPos();
                                setTimeout(lockMobileMenuPos, 50);
                            });
                        }
                    })();
                    </script>
                </div>
            </div>

            <!-- Portal Inner Canvas -->
            <div class="ph-portal-canvas">
                {if $templatefile != 'clientareahome'}
                    <div class="ph-portal-page-header">
                        <div class="ph-portal-title-row">
                            <h2 class="ph-portal-page-title">
                                {if $templatefile == 'clientareadomains' || ($filename == 'clientarea' && $action == 'domains')}
                                    My Domains
                                {elseif $templatefile == 'clientareaproducts' || ($filename == 'clientarea' && $action == 'services')}
                                    My Products & Services
                                {elseif $templatefile == 'clientareainvoices' || ($filename == 'clientarea' && $action == 'invoices')}
                                    My Invoices
                                {elseif $templatefile == 'clientareadomaindetails' || ($filename == 'clientarea' && $action == 'domaindetails')}
                                    Managing {$domain}
                                {elseif $templatefile == 'clientareaproductdetails' || ($filename == 'clientarea' && $action == 'productdetails')}
                                    {if $domain}{$domain}{elseif $product}{$product}{else}Product Details{/if}
                                {elseif $templatefile == 'supportticketslist' || $filename == 'supporttickets'}
                                    Support Tickets
                                {elseif $templatefile == 'supportticketsubmit-stepone' || $templatefile == 'supportticketsubmit-steptwo' || $filename == 'submitticket'}
                                    Open Ticket
                                {elseif $templatefile == 'viewticket'}
                                    Ticket #{$tid}
                                {elseif $templatefile == 'clientareaaddfunds'}
                                    Add Funds
                                {elseif $templatefile == 'credithistory' || $filename == 'credithistory' || ($filename == 'clientarea' && $action == 'credithistory')}
                                    Credit History
                                {elseif $templatefile == 'clientareadetails'}
                                    My Account Details
                                {elseif $templatefile == 'clientareachangepw'}
                                    Change Password
                                {elseif $templatefile == 'clientareasecurity'}
                                    Security Settings
                                {elseif $templatefile == 'affiliates'}
                                    Affiliates
                                {elseif $displayTitle}
                                    {$displayTitle}
                                {else}
                                    {$pagetitle}
                                {/if}
                            </h2>
                        </div>
                    </div>
                {/if}
                <div class="ph-portal-body">
{else}
    <!-- Top Utility Bar -->
    {if $themeSettings.show_topbar|default:'1' != '0'}
    <div class="fasty-topbar">
        <div class="container">
            <div class="topbar-left">
                <span class="topbar-badge"><i class="fas fa-bolt"></i> {$themeSettings.topbar_badge|default:'High-Speed Cloud Network'}</span>
                <a href="https://wa.me/{$themeSettings.whatsapp_clean|default:'8801796382854'}" target="_blank" class="topbar-link whatsapp-pulse">
                    <i class="fab fa-whatsapp"></i> {$themeSettings.whatsapp_number|default:'+880 1796-382854'} (WhatsApp Support)
                </a>
                <a href="mailto:{$themeSettings.support_email|default:'support@faridpurwebhost.com'}" class="topbar-link">
                    <i class="far fa-envelope"></i> {$themeSettings.support_email|default:'support@faridpurwebhost.com'}
                </a>
            </div>
            <div class="topbar-right">
                <a href="{$WEB_ROOT}/index.php?rp=/announcements" class="topbar-link">
                    <i class="fas fa-bullhorn"></i> Announcements
                </a>
                <a href="{$WEB_ROOT}/serverstatus.php" class="topbar-link">
                    <i class="fas fa-signal"></i> Network Status
                </a>
                {if $currencies|count > 1}
                    <div class="topbar-dropdown">
                        <button class="topbar-dropdown-toggle" type="button" data-toggle="modal" data-target="#modalChooseCurrency">
                            <i class="fas fa-coins"></i> {$activeCurrency.code} ({$activeCurrency.prefix})
                        </button>
                    </div>
                {/if}
                {if $languagechangeenabled && count($locales) > 1}
                    <div class="topbar-dropdown">
                        <button class="topbar-dropdown-toggle" type="button" data-toggle="modal" data-target="#modalChooseLanguage">
                            <i class="fas fa-globe"></i> {$activeLocale.localisedName}
                        </button>
                    </div>
                {/if}
            </div>
        </div>
    </div>
    {/if}

    <!-- Main Sticky Header -->
    <header class="fasty-header">
        <div class="container">
            <!-- Logo -->
            <a href="{$WEB_ROOT}/index.php" class="brand-logo">
                {if $themeSettings.logo_url}
                    <img src="{$themeSettings.logo_url}" alt="{$companyname}" width="129" height="48" fetchpriority="high" decoding="async" />
                {else}
                    <img src="{$WEB_ROOT}/templates/{$template}/img/logo.svg" alt="{$companyname}" width="129" height="48" fetchpriority="high" decoding="async" />
                {/if}
            </a>

            <!-- Desktop Navigation -->
            <nav>
                <ul class="fasty-nav">
                    <li class="{if $templatefile == 'homepage'}active{/if}">
                        <a href="{$WEB_ROOT}/index.php">Home</a>
                    </li>
                    <li class="{if $templatefile == 'web-hosting'}active{/if}">
                        <a href="{$WEB_ROOT}/web-hosting.php">
                            Hosting
                        </a>
                    </li>
                    <li class="{if $templatefile == 'domain'}active{/if}">
                        <a href="{$WEB_ROOT}/domain.php">
                            Domains <i class="fas fa-chevron-down nav-arrow"></i>
                        </a>
                        <ul class="nav-dropdown">
                            <li>
                                <a href="{$WEB_ROOT}/domain.php" class="dropdown-item-link">
                                    <div class="dropdown-icon-box"><i class="fas fa-search"></i></div>
                                    <div>
                                        <div class="dropdown-item-title">Register Domain</div>
                                        <div class="dropdown-item-desc">Search &amp; register new domain</div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="{$WEB_ROOT}/cart.php?a=add&domain=transfer" class="dropdown-item-link">
                                    <div class="dropdown-icon-box"><i class="fas fa-exchange-alt"></i></div>
                                    <div>
                                        <div class="dropdown-item-title">Transfer Domain</div>
                                        <div class="dropdown-item-desc">Transfer domain to us with 1 yr free</div>
                                    </div>
                                </a>
                            </li>
                            <li style="border-top:1px solid #f1f5f9; margin-top:4px; padding-top:4px;">
                                <a href="{$WEB_ROOT}/bd-domain.php" class="dropdown-item-link">
                                    <div class="dropdown-icon-box" style="background:#dcfce7; color:#16a34a;"><i class="fas fa-globe-asia"></i></div>
                                    <div>
                                        <div class="dropdown-item-title">.BD Domain <span style="background: linear-gradient(135deg, #16a34a, #22c55e); color: #fff; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 10px; margin-left: 5px;">Hot</span></div>
                                        <div class="dropdown-item-desc">Register .com.bd, .net.bd, .org.bd</div>
                                    </div>
                                </a>
                            </li>
                            <li style="border-top:1px solid #f1f5f9; margin-top:4px; padding-top:4px;">
                                <a href="{$WEB_ROOT}/reseller_domain_pricing.php" class="dropdown-item-link">
                                    <div class="dropdown-icon-box" style="color:#0284c7;"><i class="fas fa-tags"></i></div>
                                    <div>
                                        <div class="dropdown-item-title">Domain Reseller</div>
                                        <div class="dropdown-item-desc">Wholesale discounted TLD pricing</div>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="{if $templatefile == 'services' || $templatefile == 'service-detail'}active{/if}">
                        <a href="{$WEB_ROOT}/services.php">
                            Services <i class="fas fa-chevron-down nav-arrow"></i>
                        </a>
                        <div class="nav-dropdown tools-mega-dropdown" style="min-width:580px;">
                            <div style="display:grid; grid-template-columns:1fr 1fr; gap:0;">
                                <!-- Column 1: Web Development -->
                                <div style="padding:16px 18px; border-right:1px solid #f1f5f9;">
                                    <div class="tool-cat-header" style="margin-bottom:10px;"><i class="fas fa-code"></i> Web Development</div>
                                    <a href="{$WEB_ROOT}/ecommerce-website.php" class="dropdown-item-link">
                                        <div class="dropdown-icon-box" style="background:#fef3c7; color:#d97706;"><i class="fas fa-shopping-cart"></i></div>
                                        <div>
                                            <div class="dropdown-item-title">E-Commerce Website</div>
                                            <div class="dropdown-item-desc">Complete online store solution</div>
                                        </div>
                                    </a>
                                    <a href="{$WEB_ROOT}/ecommerce-landing-page.php" class="dropdown-item-link">
                                        <div class="dropdown-icon-box" style="background:#e0f2fe; color:#0284c7;"><i class="fas fa-laptop-code"></i></div>
                                        <div>
                                            <div class="dropdown-item-title">Ecommerce Landing Page</div>
                                            <div class="dropdown-item-desc">High-converting product pages</div>
                                        </div>
                                    </a>
                                    <a href="{$WEB_ROOT}/news-portal.php" class="dropdown-item-link">
                                        <div class="dropdown-icon-box" style="background:#ede9fe; color:#7c3aed;"><i class="fas fa-newspaper"></i></div>
                                        <div>
                                            <div class="dropdown-item-title">News Portal Website</div>
                                            <div class="dropdown-item-desc">Modern news publishing platform</div>
                                        </div>
                                    </a>
                                    <a href="{$WEB_ROOT}/news-epaper.php" class="dropdown-item-link">
                                        <div class="dropdown-icon-box" style="background:#f0fdf4; color:#16a34a;"><i class="fas fa-file-alt"></i></div>
                                        <div>
                                            <div class="dropdown-item-title">News Portal E-Paper</div>
                                            <div class="dropdown-item-desc">Digital newspaper experience</div>
                                        </div>
                                    </a>
                                    <a href="{$WEB_ROOT}/it-website.php" class="dropdown-item-link">
                                        <div class="dropdown-icon-box" style="background:#e0f2fe; color:#0369a1;"><i class="fas fa-globe"></i></div>
                                        <div>
                                            <div class="dropdown-item-title">Domain Host &amp; IT Site</div>
                                            <div class="dropdown-item-desc">Professional IT business website</div>
                                        </div>
                                    </a>
                                    <a href="{$WEB_ROOT}/social-media-website.php" class="dropdown-item-link">
                                        <div class="dropdown-icon-box" style="background:#fce7f3; color:#db2777;"><i class="fas fa-share-alt"></i></div>
                                        <div>
                                            <div class="dropdown-item-title">Social Media Website</div>
                                            <div class="dropdown-item-desc">Online radio station platform</div>
                                        </div>
                                    </a>
                                    <a href="{$WEB_ROOT}/wordpress-plugin.php" class="dropdown-item-link">
                                        <div class="dropdown-icon-box" style="background:#fee2e2; color:#dc2626;"><i class="fab fa-wordpress"></i></div>
                                        <div>
                                            <div class="dropdown-item-title">WordPress Plugin</div>
                                            <div class="dropdown-item-desc">Community &amp; networking platform</div>
                                        </div>
                                    </a>
                                </div>
                                <!-- Column 2: Business Solutions -->
                                <div style="padding:16px 18px;">
                                    <div class="tool-cat-header" style="margin-bottom:10px;"><i class="fas fa-briefcase"></i> Business Solutions</div>
                                    <a href="{$WEB_ROOT}/bulk-sms.php" class="dropdown-item-link">
                                        <div class="dropdown-icon-box" style="background:#fef3c7; color:#b45309;"><i class="fas fa-sms"></i></div>
                                        <div>
                                            <div class="dropdown-item-title">Bulk SMS</div>
                                            <div class="dropdown-item-desc">Complete billing &amp; automation</div>
                                        </div>
                                    </a>
                                    <a href="{$WEB_ROOT}/whmcs-solution.php" class="dropdown-item-link">
                                        <div class="dropdown-icon-box" style="background:#e0f2fe; color:#0284c7;"><i class="fas fa-server"></i></div>
                                        <div>
                                            <div class="dropdown-item-title">WHMCS Solution</div>
                                            <div class="dropdown-item-desc">Web Hosting &amp; Domain Panel</div>
                                        </div>
                                    </a>
                                    <a href="{$WEB_ROOT}/graphics-design.php" class="dropdown-item-link">
                                        <div class="dropdown-icon-box" style="background:#ede9fe; color:#7c3aed;"><i class="fas fa-paint-brush"></i></div>
                                        <div>
                                            <div class="dropdown-item-title">Graphics Design</div>
                                            <div class="dropdown-item-desc">Creative branding &amp; visuals</div>
                                        </div>
                                    </a>
                                    <a href="{$WEB_ROOT}/software-development.php" class="dropdown-item-link">
                                        <div class="dropdown-icon-box" style="background:#f0fdf4; color:#059669;"><i class="fas fa-code"></i></div>
                                        <div>
                                            <div class="dropdown-item-title">Software</div>
                                            <div class="dropdown-item-desc">Custom software &amp; business solutions</div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="{if in_array($templatefile, ['whois', 'ip-lookup', 'dns-lookup', 'ssl-checker', 'speed-test', 'headers', 'ping-test', 'seo-checker', 'tools', 'domain-availability', 'domain-generator', 'dns-propagation', 'hosting-ip', 'port-checker', 'traceroute', 'http-status', 'security-headers', 'ssl-expiry', 'blacklist-checker', 'uptime-checker', 'email-health', 'mx-lookup', 'tech-stack', 'redirect-checker', 'robots-checker', 'sitemap-checker'])}active{/if}">
                        <a href="{$WEB_ROOT}/tools.php" style="display:inline-flex; align-items:center; gap:5px;">
                            Tools <i class="fas fa-chevron-down nav-arrow"></i>
                        </a>
                        <div class="nav-dropdown tools-mega-dropdown">
                            <div class="tools-mega-grid">
                                <!-- Column 1: Domain & DNS + Performance -->
                                <div class="tools-mega-col">
                                    <div class="tool-category-group">
                                        <div class="tool-cat-header"><i class="fas fa-globe"></i> Domain &amp; DNS</div>
                                        <a href="{$WEB_ROOT}/whois.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-id-card"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">WHOIS Lookup</div>
                                                <div class="dropdown-item-desc">Domain registration details</div>
                                            </div>
                                        </a>
                                        <a href="{$WEB_ROOT}/domain-availability.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-search-dollar"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">Domain Availability</div>
                                                <div class="dropdown-item-desc">Multi-TLD instant checker</div>
                                            </div>
                                        </a>
                                        <a href="{$WEB_ROOT}/domain-generator.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box" style="color:#f59e0b;"><i class="fas fa-lightbulb"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">Domain Name Generator <span class="tool-mini-badge badge-ai">AI</span></div>
                                                <div class="dropdown-item-desc">Smart brandable name ideas</div>
                                            </div>
                                        </a>
                                        <a href="{$WEB_ROOT}/dns-lookup.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-sitemap"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">DNS Record Lookup</div>
                                                <div class="dropdown-item-desc">A, MX, NS, CNAME &amp; TXT</div>
                                            </div>
                                        </a>
                                        <a href="{$WEB_ROOT}/dns-propagation.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-network-wired"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">DNS Propagation</div>
                                                <div class="dropdown-item-desc">Worldwide resolver check</div>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="tool-category-group">
                                        <div class="tool-cat-header"><i class="fas fa-bolt"></i> Performance</div>
                                        <a href="{$WEB_ROOT}/speed-test.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-tachometer-alt"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">Website Speed Test</div>
                                                <div class="dropdown-item-desc">TTFB &amp; page load audit</div>
                                            </div>
                                        </a>
                                        <a href="{$WEB_ROOT}/uptime-checker.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-heartbeat"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">Uptime Checker</div>
                                                <div class="dropdown-item-desc">Reachability &amp; latency</div>
                                            </div>
                                        </a>
                                    </div>
                                </div>

                                <!-- Column 2: Server & Network + Email -->
                                <div class="tools-mega-col">
                                    <div class="tool-category-group">
                                        <div class="tool-cat-header"><i class="fas fa-server"></i> Server &amp; Network</div>
                                        <a href="{$WEB_ROOT}/hosting-ip.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-hdd"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">Hosting IP Checker</div>
                                                <div class="dropdown-item-desc">Server IP, ASN, ISP &amp; PTR</div>
                                            </div>
                                        </a>
                                        <a href="{$WEB_ROOT}/ip-lookup.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-map-marker-alt"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">IP Address Lookup</div>
                                                <div class="dropdown-item-desc">Geo location &amp; coordinates</div>
                                            </div>
                                        </a>
                                        <a href="{$WEB_ROOT}/ping-test.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-satellite-dish"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">Online Ping Test</div>
                                                <div class="dropdown-item-desc">Server latency &amp; RTT</div>
                                            </div>
                                        </a>
                                        <a href="{$WEB_ROOT}/port-checker.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-door-open"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">Port Checker</div>
                                                <div class="dropdown-item-desc">Scan open hosting ports</div>
                                            </div>
                                        </a>
                                        <a href="{$WEB_ROOT}/traceroute.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-route"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">Visual Traceroute</div>
                                                <div class="dropdown-item-desc">Network hops &amp; BGP paths</div>
                                            </div>
                                        </a>
                                        <a href="{$WEB_ROOT}/http-status.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-exchange-alt"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">HTTP Status Codes</div>
                                                <div class="dropdown-item-desc">200, 301, 404, 500 response</div>
                                            </div>
                                        </a>
                                        <a href="{$WEB_ROOT}/headers.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-heading"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">HTTP Headers</div>
                                                <div class="dropdown-item-desc">Raw server response headers</div>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="tool-category-group">
                                        <div class="tool-cat-header"><i class="fas fa-envelope-open-text"></i> Email</div>
                                        <a href="{$WEB_ROOT}/email-health.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box" style="color:#0891b2;"><i class="fas fa-envelope-circle-check"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">Email Health Checker <span class="tool-mini-badge badge-allinone">All-in-One</span></div>
                                                <div class="dropdown-item-desc">MX, SPF, DKIM, DMARC &amp; score</div>
                                            </div>
                                        </a>
                                        <a href="{$WEB_ROOT}/mx-lookup.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-mail-bulk"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">MX Record Lookup</div>
                                                <div class="dropdown-item-desc">Mail server routing check</div>
                                            </div>
                                        </a>
                                    </div>
                                </div>

                                <!-- Column 3: Security + SEO & Website -->
                                <div class="tools-mega-col">
                                    <div class="tool-category-group">
                                        <div class="tool-cat-header"><i class="fas fa-shield-alt"></i> Security</div>
                                        <a href="{$WEB_ROOT}/security-headers.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box" style="color:#059669;"><i class="fas fa-user-shield"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">Security Headers <span class="tool-mini-badge badge-grade">Grade A+</span></div>
                                                <div class="dropdown-item-desc">CSP, HSTS &amp; X-Frame audit</div>
                                            </div>
                                        </a>
                                        <a href="{$WEB_ROOT}/ssl-checker.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-lock"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">SSL Checker</div>
                                                <div class="dropdown-item-desc">Cert validity &amp; TLS cipher</div>
                                            </div>
                                        </a>
                                        <a href="{$WEB_ROOT}/ssl-expiry.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-calendar-times"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">SSL Expiry Tracker</div>
                                                <div class="dropdown-item-desc">Days remaining alert</div>
                                            </div>
                                        </a>
                                        <a href="{$WEB_ROOT}/blacklist-checker.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box" style="color:#dc2626;"><i class="fas fa-ban"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">Blacklist Checker</div>
                                                <div class="dropdown-item-desc">Spamhaus, Barracuda &amp; RBL</div>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="tool-category-group">
                                        <div class="tool-cat-header"><i class="fas fa-chart-line"></i> SEO &amp; Website</div>
                                        <a href="{$WEB_ROOT}/seo-checker.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-chart-line"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">SEO Checker &amp; Audit</div>
                                                <div class="dropdown-item-desc">Comprehensive on-page audit</div>
                                            </div>
                                        </a>
                                        <a href="{$WEB_ROOT}/tech-stack.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-cubes"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">Tech Stack Detector</div>
                                                <div class="dropdown-item-desc">CMS, Web Server &amp; PHP</div>
                                            </div>
                                        </a>
                                        <a href="{$WEB_ROOT}/redirect-checker.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-random"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">Redirect Checker</div>
                                                <div class="dropdown-item-desc">301 / 302 trace &amp; loops</div>
                                            </div>
                                        </a>
                                        <a href="{$WEB_ROOT}/robots-checker.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-robot"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">Robots.txt Validator</div>
                                                <div class="dropdown-item-desc">Crawl rules &amp; bot access</div>
                                            </div>
                                        </a>
                                        <a href="{$WEB_ROOT}/sitemap-checker.php" class="dropdown-item-link">
                                            <div class="dropdown-icon-box"><i class="fas fa-project-diagram"></i></div>
                                            <div>
                                                <div class="dropdown-item-title">XML Sitemap Checker</div>
                                                <div class="dropdown-item-desc">Sitemap health &amp; URL count</div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="tools-mega-footer">
                                <a href="{$WEB_ROOT}/tools.php" class="tools-mega-footer-link">
                                    <i class="fas fa-th-large"></i> <span>Explore All 25 Free Tools in Tools Hub</span> <i class="fas fa-arrow-right"></i>
                                </a>
                                <span style="font-size:12px; color:#64748b; font-weight:600;"><i class="fas fa-bolt" style="color:#f59e0b;"></i> NVMe SSD Powered</span>
                            </div>
                        </div>
                    </li>
                    <li>
                        <a href="{$WEB_ROOT}/submitticket.php">
                            Support <i class="fas fa-chevron-down nav-arrow"></i>
                        </a>
                        <ul class="nav-dropdown">
                            <li>
                                <a href="{$WEB_ROOT}/submitticket.php" class="dropdown-item-link">
                                    <div class="dropdown-icon-box"><i class="fas fa-life-ring"></i></div>
                                    <div>
                                        <div class="dropdown-item-title">Submit Ticket</div>
                                        <div class="dropdown-item-desc">Get help from our 24/7 engineers</div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="{$WEB_ROOT}/index.php?rp=/knowledgebase" class="dropdown-item-link">
                                    <div class="dropdown-icon-box"><i class="fas fa-book-open"></i></div>
                                    <div>
                                        <div class="dropdown-item-title">Knowledgebase</div>
                                        <div class="dropdown-item-desc">Guides, tutorials and documentation</div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="{$WEB_ROOT}/contact.php" class="dropdown-item-link">
                                    <div class="dropdown-icon-box"><i class="fas fa-map-marker-alt"></i></div>
                                    <div>
                                        <div class="dropdown-item-title">Contact Us</div>
                                        <div class="dropdown-item-desc">Faridpur office &amp; phone details</div>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <!-- Header Actions: Cart & Auth -->
            <div class="header-actions">
                <!-- Admin Panel Button (Shown if Admin Logged In) -->
                {if $isAdminLoggedIn}
                    <a href="{$adminUrl|default:'/admin/'}" class="btn-admin-shortcut" style="background: linear-gradient(135deg, #b91c1c, #dc2626); color: #ffffff !important; font-size: 12px; font-weight: 700; padding: 7px 14px; border-radius: 20px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; margin-right: 10px; box-shadow: 0 3px 10px rgba(220, 38, 38, 0.35); text-transform: uppercase; letter-spacing: 0.5px;" title="Go to Admin Panel">
                        <i class="fas fa-shield-alt"></i> <span class="d-none d-md-inline">Admin Panel</span>
                    </a>
                {/if}

                <!-- Shopping Cart -->
                <a href="{$WEB_ROOT}/cart.php?a=view" class="btn-cart" title="View Cart">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count-badge" id="cartItemCount">{$cartitemcount}</span>
                </a>

                <!-- User Authentication Status -->
                {if $loggedin}
                    <div class="topbar-dropdown">
                        <a href="{$WEB_ROOT}/clientarea.php" class="btn-signin">
                            <i class="fas fa-user-circle"></i> {$clientsdetails.firstname}
                        </a>
                        <ul class="nav-dropdown" style="right:0; left:auto; min-width: 210px;">
                            <li><a href="{$WEB_ROOT}/clientarea.php" class="dropdown-item-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                            <li><a href="{$WEB_ROOT}/clientarea.php?action=details" class="dropdown-item-link"><i class="fas fa-user-edit"></i> Account Details</a></li>
                            <li><a href="{$WEB_ROOT}/kyc.php" class="dropdown-item-link"><i class="fas fa-id-card" style="color:#005f59;"></i> KYC Verification</a></li>
                            <li><a href="{$WEB_ROOT}/index.php?rp=/account/users" class="dropdown-item-link"><i class="fas fa-users-cog"></i> User Management</a></li>
                            <li><a href="{$WEB_ROOT}/clientarea.php?action=emails" class="dropdown-item-link"><i class="fas fa-envelope-open-text"></i> Email History</a></li>
                            <li style="border-top: 1px solid var(--border); margin-top: 4px; padding-top: 4px;"><a href="{$WEB_ROOT}/clientarea.php?action=services" class="dropdown-item-link"><i class="fas fa-cubes"></i> My Services</a></li>
                            <li><a href="{$WEB_ROOT}/clientarea.php?action=domains" class="dropdown-item-link"><i class="fas fa-globe"></i> My Domains</a></li>
                            <li><a href="{$WEB_ROOT}/clientarea.php?action=invoices" class="dropdown-item-link"><i class="fas fa-file-invoice-dollar"></i> Invoices</a></li>
                            <li><a href="{$WEB_ROOT}/supporttickets.php" class="dropdown-item-link"><i class="fas fa-ticket-alt"></i> Support Tickets</a></li>
                            <li style="border-top: 1px solid var(--border); margin-top: 6px; padding-top: 6px;">
                                <a href="{$WEB_ROOT}/logout.php" class="dropdown-item-link text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
                            </li>
                        </ul>
                    </div>
                {else}
                    <a href="{$WEB_ROOT}/clientarea.php" class="btn-signin">
                        <i class="fas fa-user"></i> Login
                    </a>
                    <a href="{$WEB_ROOT}/register.php" class="btn-register-primary">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                {/if}

                <!-- Mobile Hamburger Toggle -->
                <button type="button" class="mobile-nav-toggle" id="mobileNavToggle" aria-label="Toggle navigation">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Offcanvas Drawer Menu -->
    <div class="fasty-drawer-backdrop" id="fastyDrawerBackdrop"></div>
    <div class="fasty-mobile-drawer" id="fastyMobileDrawer">
        <div class="drawer-header">
            <a href="{$WEB_ROOT}/index.php">
                {if $themeSettings.logo_url}
                    <img src="{$themeSettings.logo_url}" alt="{$companyname}" width="108" height="40" loading="lazy" decoding="async" style="max-height: 40px; max-width: 190px; object-fit: contain;" />
                {else}
                    <img src="{$WEB_ROOT}/templates/{$template}/img/logo.svg" alt="{$companyname}" width="108" height="40" loading="lazy" decoding="async" style="max-height: 40px; max-width: 190px; object-fit: contain;" />
                {/if}
            </a>
            <button type="button" class="drawer-close-btn" id="drawerCloseBtn" aria-label="Close menu">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <ul class="drawer-nav-list">
            <li><a href="{$WEB_ROOT}/index.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="{$WEB_ROOT}/web-hosting.php"><i class="fas fa-hdd"></i> Web Hosting</a></li>
            <li><a href="{$WEB_ROOT}/domain.php"><i class="fas fa-search"></i> Register Domain</a></li>
            <li><a href="{$WEB_ROOT}/bd-domain.php"><i class="fas fa-globe-asia" style="color:#16a34a;"></i> .BD Domain <span style="background:#16a34a; color:#fff; font-size:10px; font-weight:700; padding:1px 6px; border-radius:10px; margin-left:6px;">Hot</span></a></li>
            <li><a href="{$WEB_ROOT}/cart.php?a=add&domain=transfer"><i class="fas fa-exchange-alt"></i> Transfer Domain</a></li>
            {if $loggedin && $is_domain_reseller_active}
                <li><a href="{$WEB_ROOT}/index.php?m=DomainsReseller"><i class="fas fa-user-tie" style="color:#16a34a;"></i> Reseller Area</a></li>
            {/if}
            <li><a href="{$WEB_ROOT}/reseller_domain_pricing.php"><i class="fas fa-tags" style="color:#0284c7;"></i> Domain Reseller</a></li>
            <!-- Services Collapsible Sub-menu -->
            <li class="drawer-item-has-submenu">
                <div class="drawer-submenu-header" onclick="toggleMobileServicesMenu(event)">
                    <div class="drawer-submenu-title">
                        <i class="fas fa-briefcase" style="color: #7c3aed;"></i>
                        <span>Our Services <strong style="color: #7c3aed;">(11)</strong></span>
                    </div>
                    <div class="drawer-submenu-badges">
                        <i class="fas fa-chevron-down drawer-chevron" id="mobileServicesChevron"></i>
                    </div>
                </div>
                <div id="mobileServicesBody" style="display: none; padding: 6px 0 6px 18px;">
                    <a href="{$WEB_ROOT}/services.php" style="display:block; padding:8px 10px; font-size:13.5px; font-weight:700; color:#1b5eaf; text-decoration:none;"><i class="fas fa-th-large" style="width:20px;"></i> All Services Overview</a>
                    <a href="{$WEB_ROOT}/ecommerce-website.php" style="display:block; padding:8px 10px; font-size:13.5px; color:#334155; text-decoration:none;"><i class="fas fa-shopping-cart" style="color:#d97706; width:20px;"></i> E-Commerce Website</a>
                    <a href="{$WEB_ROOT}/ecommerce-landing-page.php" style="display:block; padding:8px 10px; font-size:13.5px; color:#334155; text-decoration:none;"><i class="fas fa-laptop-code" style="color:#0284c7; width:20px;"></i> Ecommerce Landing Page</a>
                    <a href="{$WEB_ROOT}/news-portal.php" style="display:block; padding:8px 10px; font-size:13.5px; color:#334155; text-decoration:none;"><i class="fas fa-newspaper" style="color:#7c3aed; width:20px;"></i> News Portal Website</a>
                    <a href="{$WEB_ROOT}/news-epaper.php" style="display:block; padding:8px 10px; font-size:13.5px; color:#334155; text-decoration:none;"><i class="fas fa-file-alt" style="color:#16a34a; width:20px;"></i> News Portal E-Paper</a>
                    <a href="{$WEB_ROOT}/it-website.php" style="display:block; padding:8px 10px; font-size:13.5px; color:#334155; text-decoration:none;"><i class="fas fa-globe" style="color:#0369a1; width:20px;"></i> Domain Host & IT Site</a>
                    <a href="{$WEB_ROOT}/social-media-website.php" style="display:block; padding:8px 10px; font-size:13.5px; color:#334155; text-decoration:none;"><i class="fas fa-share-alt" style="color:#db2777; width:20px;"></i> Social Media Website</a>
                    <a href="{$WEB_ROOT}/wordpress-plugin.php" style="display:block; padding:8px 10px; font-size:13.5px; color:#334155; text-decoration:none;"><i class="fab fa-wordpress" style="color:#dc2626; width:20px;"></i> WordPress Plugin</a>
                    <a href="{$WEB_ROOT}/bulk-sms.php" style="display:block; padding:8px 10px; font-size:13.5px; color:#334155; text-decoration:none;"><i class="fas fa-sms" style="color:#b45309; width:20px;"></i> Bulk SMS</a>
                    <a href="{$WEB_ROOT}/whmcs-solution.php" style="display:block; padding:8px 10px; font-size:13.5px; color:#334155; text-decoration:none;"><i class="fas fa-server" style="color:#0284c7; width:20px;"></i> WHMCS Solution</a>
                    <a href="{$WEB_ROOT}/graphics-design.php" style="display:block; padding:8px 10px; font-size:13.5px; color:#334155; text-decoration:none;"><i class="fas fa-paint-brush" style="color:#7c3aed; width:20px;"></i> Graphics Design</a>
                    <a href="{$WEB_ROOT}/software-development.php" style="display:block; padding:8px 10px; font-size:13.5px; color:#334155; text-decoration:none;"><i class="fas fa-code" style="color:#059669; width:20px;"></i> Software</a>
                </div>
            </li>
            <!-- Tools Suite Collapsible Sub-menu -->
            <li class="drawer-item-has-submenu">
                <div class="drawer-submenu-header" id="mobileToolsToggle" onclick="toggleMobileToolsMenu(event)">
                    <div class="drawer-submenu-title">
                        <i class="fas fa-tools" style="color: #1b5eaf;"></i>
                        <span>Free Tools Suite <strong style="color: #1b5eaf;">(25)</strong></span>
                    </div>
                    <div class="drawer-submenu-badges">
                        <a href="{$WEB_ROOT}/tools.php" class="drawer-hub-btn" onclick="event.stopPropagation();" title="Open Tools Hub">Hub</a>
                        <i class="fas fa-chevron-down drawer-chevron" id="mobileToolsChevron"></i>
                    </div>
                </div>

                <div class="drawer-submenu-body" id="mobileToolsBody" style="display: none;">
                    <!-- Direct Hub Link at Top -->
                    <a href="{$WEB_ROOT}/tools.php" class="drawer-all-tools-banner">
                        <span><i class="fas fa-th-large"></i> Explore All 25 Free Tools</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>

                    <!-- 1. Domain & DNS Accordion -->
                    <div class="drawer-cat-accordion">
                        <div class="drawer-cat-header" onclick="toggleDrawerCat(this)">
                            <span><i class="fas fa-globe"></i> Domain &amp; DNS (5)</span>
                            <i class="fas fa-chevron-down cat-chevron"></i>
                        </div>
                        <div class="drawer-cat-links">
                            <a href="{$WEB_ROOT}/whois.php"><i class="fas fa-id-card"></i> WHOIS Lookup</a>
                            <a href="{$WEB_ROOT}/domain-availability.php"><i class="fas fa-search-dollar"></i> Domain Availability</a>
                            <a href="{$WEB_ROOT}/domain-generator.php"><i class="fas fa-lightbulb" style="color:#f59e0b;"></i> Domain Generator <span class="badge" style="background:#f59e0b; color:#fff; font-size:9px; font-weight:700; padding:1px 5px; border-radius:8px;">AI</span></a>
                            <a href="{$WEB_ROOT}/dns-lookup.php"><i class="fas fa-sitemap"></i> DNS Record Lookup</a>
                            <a href="{$WEB_ROOT}/dns-propagation.php"><i class="fas fa-network-wired"></i> DNS Propagation</a>
                        </div>
                    </div>

                    <!-- 2. Server & Network Accordion -->
                    <div class="drawer-cat-accordion">
                        <div class="drawer-cat-header" onclick="toggleDrawerCat(this)">
                            <span><i class="fas fa-server"></i> Server &amp; Network (7)</span>
                            <i class="fas fa-chevron-down cat-chevron"></i>
                        </div>
                        <div class="drawer-cat-links">
                            <a href="{$WEB_ROOT}/hosting-ip.php"><i class="fas fa-hdd"></i> Hosting IP Checker</a>
                            <a href="{$WEB_ROOT}/ip-lookup.php"><i class="fas fa-map-marker-alt"></i> IP Address Lookup</a>
                            <a href="{$WEB_ROOT}/ping-test.php"><i class="fas fa-satellite-dish"></i> Online Ping Test</a>
                            <a href="{$WEB_ROOT}/port-checker.php"><i class="fas fa-door-open"></i> Port Checker</a>
                            <a href="{$WEB_ROOT}/traceroute.php"><i class="fas fa-route"></i> Visual Traceroute</a>
                            <a href="{$WEB_ROOT}/http-status.php"><i class="fas fa-exchange-alt"></i> HTTP Status Codes</a>
                            <a href="{$WEB_ROOT}/headers.php"><i class="fas fa-heading"></i> HTTP Headers</a>
                        </div>
                    </div>

                    <!-- 3. Security Accordion -->
                    <div class="drawer-cat-accordion">
                        <div class="drawer-cat-header" onclick="toggleDrawerCat(this)">
                            <span><i class="fas fa-shield-alt"></i> Security (4)</span>
                            <i class="fas fa-chevron-down cat-chevron"></i>
                        </div>
                        <div class="drawer-cat-links">
                            <a href="{$WEB_ROOT}/security-headers.php"><i class="fas fa-user-shield" style="color:#059669;"></i> Security Headers <span class="badge" style="background:#059669; color:#fff; font-size:9px; font-weight:700; padding:1px 5px; border-radius:8px;">Grade A+</span></a>
                            <a href="{$WEB_ROOT}/ssl-checker.php"><i class="fas fa-lock"></i> SSL Checker</a>
                            <a href="{$WEB_ROOT}/ssl-expiry.php"><i class="fas fa-calendar-times"></i> SSL Expiry Tracker</a>
                            <a href="{$WEB_ROOT}/blacklist-checker.php"><i class="fas fa-ban" style="color:#dc2626;"></i> Blacklist Checker</a>
                        </div>
                    </div>

                    <!-- 4. Performance Accordion -->
                    <div class="drawer-cat-accordion">
                        <div class="drawer-cat-header" onclick="toggleDrawerCat(this)">
                            <span><i class="fas fa-bolt"></i> Performance (2)</span>
                            <i class="fas fa-chevron-down cat-chevron"></i>
                        </div>
                        <div class="drawer-cat-links">
                            <a href="{$WEB_ROOT}/speed-test.php"><i class="fas fa-tachometer-alt"></i> Website Speed Test</a>
                            <a href="{$WEB_ROOT}/uptime-checker.php"><i class="fas fa-heartbeat"></i> Uptime Checker</a>
                        </div>
                    </div>

                    <!-- 5. Email Accordion -->
                    <div class="drawer-cat-accordion">
                        <div class="drawer-cat-header" onclick="toggleDrawerCat(this)">
                            <span><i class="fas fa-envelope-open-text"></i> Email (2)</span>
                            <i class="fas fa-chevron-down cat-chevron"></i>
                        </div>
                        <div class="drawer-cat-links">
                            <a href="{$WEB_ROOT}/email-health.php"><i class="fas fa-envelope-circle-check" style="color:#0891b2;"></i> Email Health Checker <span class="badge" style="background:#0891b2; color:#fff; font-size:9px; font-weight:700; padding:1px 5px; border-radius:8px;">All-in-One</span></a>
                            <a href="{$WEB_ROOT}/mx-lookup.php"><i class="fas fa-mail-bulk"></i> MX Record Lookup</a>
                        </div>
                    </div>

                    <!-- 6. SEO & Website Accordion -->
                    <div class="drawer-cat-accordion">
                        <div class="drawer-cat-header" onclick="toggleDrawerCat(this)">
                            <span><i class="fas fa-chart-line"></i> SEO &amp; Website (5)</span>
                            <i class="fas fa-chevron-down cat-chevron"></i>
                        </div>
                        <div class="drawer-cat-links">
                            <a href="{$WEB_ROOT}/seo-checker.php"><i class="fas fa-chart-line"></i> SEO Checker &amp; Audit</a>
                            <a href="{$WEB_ROOT}/tech-stack.php"><i class="fas fa-cubes"></i> Tech Stack Detector</a>
                            <a href="{$WEB_ROOT}/redirect-checker.php"><i class="fas fa-random"></i> Redirect Checker</a>
                            <a href="{$WEB_ROOT}/robots-checker.php"><i class="fas fa-robot"></i> Robots.txt Validator</a>
                            <a href="{$WEB_ROOT}/sitemap-checker.php"><i class="fas fa-project-diagram"></i> XML Sitemap Checker</a>
                        </div>
                    </div>
                </div>
            </li>
            <li style="border-top: 1px solid #e2e8f0; margin-top: 6px; padding-top: 6px;"><a href="{$WEB_ROOT}/index.php?rp=/announcements"><i class="fas fa-bullhorn"></i> Announcements</a></li>
            <li><a href="{$WEB_ROOT}/index.php?rp=/knowledgebase"><i class="fas fa-book-open"></i> Knowledgebase</a></li>
            <li><a href="{$WEB_ROOT}/submitticket.php"><i class="fas fa-life-ring"></i> Submit Ticket</a></li>
            <li><a href="{$WEB_ROOT}/contact.php"><i class="fas fa-envelope"></i> Contact Us</a></li>
        </ul>
        <div class="drawer-actions">
            {if $isAdminLoggedIn}
                <a href="{$adminUrl|default:'/admin/'}" style="display:flex; align-items:center; justify-content:center; gap:8px; background:linear-gradient(135deg, #b91c1c, #dc2626); color:#fff !important; font-weight:700; padding:11px 16px; border-radius:8px; text-decoration:none; font-size:13.5px; margin-bottom:10px; box-shadow:0 3px 10px rgba(220,38,38,0.3);">
                    <i class="fas fa-shield-alt"></i> Go to Admin Panel
                </a>
            {/if}
            {if $loggedin}
                <a href="{$WEB_ROOT}/clientarea.php" class="btn-register-primary" style="text-align:center; justify-content:center;">
                    <i class="fas fa-user-circle"></i> My Account
                </a>
                <a href="{$WEB_ROOT}/logout.php" class="btn-signin" style="text-align:center; justify-content:center;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            {else}
                <a href="{$WEB_ROOT}/clientarea.php" class="btn-signin" style="text-align:center; justify-content:center;">
                    <i class="fas fa-user"></i> Login
                </a>
                <a href="{$WEB_ROOT}/register.php" class="btn-register-primary" style="text-align:center; justify-content:center;">
                    <i class="fas fa-user-plus"></i> Register
                </a>
            {/if}
        </div>
    </div>

    {literal}
    <script>
    function toggleMobileServicesMenu(e) {
        if (e) e.stopPropagation();
        var body = document.getElementById('mobileServicesBody');
        var chevron = document.getElementById('mobileServicesChevron');
        if (!body) return;
        if (body.style.display === 'none' || body.style.display === '') {
            body.style.display = 'block';
            if (chevron) chevron.style.transform = 'rotate(180deg)';
        } else {
            body.style.display = 'none';
            if (chevron) chevron.style.transform = 'rotate(0deg)';
        }
    }

    function toggleMobileToolsMenu(e) {
        if (e) e.stopPropagation();
        var body = document.getElementById('mobileToolsBody');
        var chevron = document.getElementById('mobileToolsChevron');
        if (!body) return;
        if (body.style.display === 'none' || body.style.display === '') {
            body.style.display = 'block';
            if (chevron) chevron.style.transform = 'rotate(180deg)';
        } else {
            body.style.display = 'none';
            if (chevron) chevron.style.transform = 'rotate(0deg)';
        }
    }

    function toggleDrawerCat(header) {
        if (!header) return;
        var acc = header.closest('.drawer-cat-accordion');
        if (acc) {
            acc.classList.toggle('active');
        }
        header.classList.toggle('active');
    }
    </script>
    {/literal}

    <!-- Main Body Wrapper for Client Area, Cart & Internal Pages -->
    {if $templatefile != 'homepage' && $templatefile != 'bd-domain' && $templatefile != 'domain' && $templatefile != 'web-hosting' && !in_array($templatefile, ['whois', 'tools', 'ip-lookup', 'dns-lookup', 'ssl-checker', 'speed-test', 'headers', 'ping-test', 'seo-checker'])}
        <!-- Sub-Header Breadcrumbs Bar -->
        <div class="fasty-page-header">
            <div class="container">
                <h1 class="fasty-page-title">{if $kbarticle.title}{$kbarticle.title}{elseif $pagetitle}{$pagetitle}{else}{$companyname}{/if}</h1>
                <nav aria-label="breadcrumb">
                    {include file="$template/includes/breadcrumb.tpl"}
                </nav>
            </div>
        </div>
        
        <!-- Standard WHMCS Main-Body Container with Sidebar Layout -->
        <section id="main-body" class="main-body-wrapper">
            <div class="container main-content-container">
                <div class="row">
                    {if $isAdminLoggedIn || (!$inShoppingCart && ($primarySidebar->hasChildren() || $secondarySidebar->hasChildren()))}
                        <div class="col-lg-4 col-xl-3 mb-4 sidebar">
                            {if $isAdminLoggedIn}
                                <div class="card mb-3 admin-quick-card" style="border: 2px solid #dc2626; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(220, 38, 38, 0.15); background: #ffffff;">
                                    <div style="background: linear-gradient(135deg, #991b1b, #dc2626); color: #fff; padding: 12px 16px; font-weight: 700; font-size: 13.5px; display: flex; align-items: center; justify-content: space-between;">
                                        <span><i class="fas fa-user-shield"></i> Admin Access</span>
                                        <span style="background: rgba(255,255,255,0.25); font-size: 10px; padding: 2px 7px; border-radius: 4px; font-weight: 800; letter-spacing: 0.5px;">ONLINE</span>
                                    </div>
                                    <div style="padding: 14px 16px;">
                                        <p style="font-size: 12.5px; color: #64748b; margin-bottom: 12px; line-height: 1.45;">
                                            You are signed in as Administrator. Click below to access the Admin Area.
                                        </p>
                                        <a href="{$adminUrl|default:'/admin/'}" class="btn btn-danger btn-block" style="background: #dc2626; border: none; font-weight: 700; font-size: 13px; border-radius: 8px; padding: 10px 14px; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3); text-decoration: none; color: #fff !important;">
                                            <i class="fas fa-tachometer-alt"></i> Go to Admin Panel
                                        </a>
                                    </div>
                                </div>
                            {/if}
                            {include file="$template/includes/sidebar.tpl" sidebar=$primarySidebar}
                            {include file="$template/includes/sidebar.tpl" sidebar=$secondarySidebar}
                        </div>
                    {/if}
                    <div class="{if $isAdminLoggedIn || (!$inShoppingCart && ($primarySidebar->hasChildren() || $secondarySidebar->hasChildren()))}col-lg-8 col-xl-9{else}col-12{/if} primary-content">
    {/if}
{/if}
