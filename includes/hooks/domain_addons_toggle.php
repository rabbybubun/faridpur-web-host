<?php
/**
 * Hook: Domain Addons Free 1-Click Toggle (ID Protection)
 * Allows client to enable/disable ID Protection directly without cart checkout.
 */
use WHMCS\Database\Capsule;

add_hook('ClientAreaPageDomainDetails', 1, function($vars) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['custom_action']) && $_POST['custom_action'] === 'toggle_idprotection') {
        check_token();
        $domainId = (int)$vars['domainid'];
        $clientId = (int)$_SESSION['uid'];

        $domain = Capsule::table('tbldomains')->where('id', $domainId)->where('userid', $clientId)->first();
        if ($domain) {
            $enable = !(isset($_POST['idprotect_action']) && $_POST['idprotect_action'] === 'disable');

            require_once __DIR__ . '/../registrarfunctions.php';
            $params = getRegistrarConfigOptions($domain->registrar);
            $dotPos = strrpos($domain->domain, '.');
            $sld = $dotPos !== false ? substr($domain->domain, 0, $dotPos) : $domain->domain;
            $tld = $dotPos !== false ? substr($domain->domain, $dotPos + 1) : '';

            $regParams = array_merge($params, [
                'domainid' => $domain->id,
                'sld' => $sld,
                'tld' => $tld,
                'domain' => $domain->domain,
                'domainname' => $domain->domain,
                'registrar' => $domain->registrar,
                'protectenable' => $enable ? 1 : 0,
            ]);

            // Upstream registrar toggle
            if (function_exists('RegIDProtectToggle')) {
                try {
                    RegIDProtectToggle($regParams);
                } catch (\Throwable $e) {}
            }

            // Update database
            Capsule::table('tbldomains')->where('id', $domainId)->update([
                'idprotection' => $enable ? 1 : 0
            ]);

            redir("action=domaindetails&id={$domainId}&idprotectsuccess=" . ($enable ? 'enabled' : 'disabled') . "#tabAddons");
        }
    }

    if (isset($vars['domainid'])) {
        $dom = Capsule::table('tbldomains')->where('id', (int)$vars['domainid'])->first();
        if ($dom) {
            $msg = null;
            if (isset($_GET['idprotectsuccess'])) {
                $msg = ($_GET['idprotectsuccess'] === 'enabled') 
                    ? 'ID Protection has been enabled successfully for free!' 
                    : 'ID Protection has been disabled successfully!';
            }
            return [
                'addonIdProtection' => (bool)$dom->idprotection,
                'idprotectSuccessMsg' => $msg
            ];
        }
    }
});
