<!-- Styling -->
<link href="{assetPath file='all.min.css'}?v={$versionHash}" rel="stylesheet">
<link href="{assetPath file='theme.min.css'}?v={$versionHash}" rel="stylesheet">
<link rel="preload" as="script" href="{assetPath file='scripts.min.js'}?v={$versionHash}">

<!-- Google Fonts: Inter, Outfit & Plus Jakarta Sans (Preloaded & Non-blocking) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
<noscript>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
</noscript>

<!-- FastyCloud Design System -->
<link href="{$WEB_ROOT}/templates/{$template}/css/style.css?v={$versionHash}" rel="stylesheet">
<link href="{$WEB_ROOT}/templates/{$template}/css/responsive.css?v={$versionHash}" rel="stylesheet">

{assetExists file="custom.css"}
<link href="{$__assetPath__}?v={$versionHash}" rel="stylesheet">
{/assetExists}

{if $themeSettings && $themeSettings.favicon_url}
<link rel="shortcut icon" href="{$themeSettings.favicon_url}" />
{/if}

<!-- Dynamic Theme Settings from Faridpur Theme Manager (Lagom Style) -->
{if $themeSettings}
<style>
:root {
    {if $themeSettings.primary_color}--fc-primary: {$themeSettings.primary_color};{/if}
    {if $themeSettings.secondary_color}--fc-secondary: {$themeSettings.secondary_color};{/if}
    {if $themeSettings.accent_color}--fc-accent: {$themeSettings.accent_color};{/if}
    {if $themeSettings.hero_gradient_start && $themeSettings.hero_gradient_end}
    --fc-hero-bg: linear-gradient(135deg, {$themeSettings.hero_gradient_start} 0%, {$themeSettings.hero_gradient_end} 100%);
    {/if}
}
</style>
{if $themeSettings.custom_css}
<style>
{$themeSettings.custom_css}
</style>
{/if}
{if $themeSettings.custom_header_code}
{$themeSettings.custom_header_code}
{/if}
{/if}

<script>
    var csrfToken = '{$token}',
        markdownGuide = '{lang|addslashes key="markdown.title"}',
        locale = '{if !empty($mdeLocale)}{$mdeLocale}{else}en{/if}',
        saved = '{lang|addslashes key="markdown.saved"}',
        saving = '{lang|addslashes key="markdown.saving"}',
        whmcsBaseUrl = "{\WHMCS\Utility\Environment\WebHelper::getBaseUrl()}";
    {if $captcha}{$captcha->getPageJs()}{/if}
</script>
<script src="{assetPath file='scripts.min.js'}?v={$versionHash}"></script>

{if $templatefile == "viewticket" && !$loggedin}
  <meta name="robots" content="noindex" />
{/if}
