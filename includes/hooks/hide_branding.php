<?php
/**
 * Faridpur Web Host - Hide WHMCS Branding via Standard WHMCS Hook
 */
if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

add_hook('ClientAreaFooterOutput', 1, function($vars) {
    return '<script>
(function() {
    function hideBranding() {
        var links = document.querySelectorAll("a[href*=\'whmcs.com\']");
        links.forEach(function(a) {
            if (a.textContent.indexOf("WHMCompleteSolution") !== -1 || (a.parentElement && a.parentElement.textContent.indexOf("Powered by") !== -1)) {
                var p = a.closest("p") || a.parentElement;
                if (p) {
                    p.style.display = "none";
                    p.style.visibility = "hidden";
                } else {
                    a.style.display = "none";
                }
            }
        });
    }
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", hideBranding);
    } else {
        hideBranding();
    }
})();
</script>';
});
