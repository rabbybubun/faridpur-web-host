<?php

use ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Calls;
use ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Core\Configuration;
use ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Helpers\ResultsListFactory;
use WHMCS\Domain\TopLevel\ImportItem;
use WHMCS\Results\ResultsList;
use WHMCS\Domain\Registrar\Domain;
use \WHMCS\Carbon;
use WHMCS\Database\Capsule;

//Loader
include_once dirname(__FILE__) . DIRECTORY_SEPARATOR . 'Core' . DIRECTORY_SEPARATOR . "Loader.php";
new \ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Core\Loader(__DIR__);

/**
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_getConfigArray()
{
    $configarray = [
        "FriendlyName" => [
            "Type"  => "System",
            "Value" => "BdwebsReseller"
        ],
        "Description"  => [
            "Type"  => "System",
            "Value" => "Bdwebs Domain Reseller Module 1.0.2"
        ],
        "Username"     => [
            "FriendlyName" => "API Username",
            "Type"         => "text",
            "Size"         => "40",
            "Description"  => "Enter your email used in the main WHMCS"
        ],
        "ApiKey"       => [
            "FriendlyName" => "API Key",
            "Type"         => "text",
            "Size"         => "40",
            "Description"  => "Enter your API key received from provider"
        ],
        "ApiEndpoint"  => [
            "FriendlyName" => "API Endpoint",
            "Type"         => "text",
            "Size"         => "40",
            "Description"  => "Enter API endpoint",
            "Default"      => "https://cp.bdwebs.com/modules/addons/DomainsReseller/api/index.php"
        ],
    ];

    return $configarray;
}

/**
 * Register Domain
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_RegisterDomain($params)
{
    $postfields =
        [
            "domain"       => $params["domainname"],
            "regperiod"    => (int)$params["regperiod"],
            "domainfields" => base64_encode(serialize($params["additionalfields"])),
            "addons"       =>
                [
                    "dnsmanagement"   => $params['dnsmanagement'] ? 1 : 0,
                    "emailforwarding" => $params['emailforwarding'] ? 1 : 0,
                    "idprotection"    => $params['idprotection'] ? 1 : 0,
                ],
            "nameservers"  =>
                [
                    'ns1' => $params["ns1"],
                    'ns2' => $params["ns2"],
                    'ns3' => $params["ns3"],
                    'ns4' => $params["ns4"],
                    'ns5' => $params["ns5"],
                ],
            "contacts"     =>
                [
                    "registrant" =>
                        [
                            'firstname'   => $params["firstname"],
                            'lastname'    => $params["lastname"],
                            'companyname' => $params["companyname"],
                            'email'       => $params["email"],
                            'address1'    => $params["address1"],
                            'address2'    => $params["address2"],
                            'city'        => $params["city"],
                            'state'       => $params["state"],
                            'postcode'    => $params["postcode"],
                            'country'     => $params["country"],
                            'phonenumber' => $params["phonenumber"],
                            'tax_id'      => $params['tax_id']
                        ],
                ]
        ];
    try
    {
        $call = new Calls\RegisterDomain(Configuration::create($params), $postfields);
        return $call->process();
    }
    catch (\Exception $e)
    {
        return ['error' => $e->getMessage()];
    }
}

/**
 * Transfer Domain
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_TransferDomain($params)
{
    $postfields =
        [
            "domain"       => $params["domainname"],
            "regperiod"    => (int)$params["regperiod"],
            "eppcode"      => $params["eppcode"],
            'domainfields' => base64_encode(serialize($params["additionalfields"])),
            "addons"       =>
                [
                    "dnsmanagement"   => $params['dnsmanagement'] ? 1 : 0,
                    "emailforwarding" => $params['emailforwarding'] ? 1 : 0,
                    "idprotection"    => $params['idprotection'] ? 1 : 0,
                ],
            "nameservers"  =>
                [
                    $params["ns1"],
                    $params["ns2"],
                    $params["ns3"],
                    $params["ns4"],
                    $params["ns5"],
                ],
            "contacts"     =>
                [
                    "registrant" =>
                        [
                            'firstname'   => $params["firstname"],
                            'lastname'    => $params["lastname"],
                            'companyname' => $params["companyname"],
                            'email'       => $params["email"],
                            'address1'    => $params["address1"],
                            'address2'    => $params["address2"],
                            'city'        => $params["city"],
                            'state'       => $params["state"],
                            'postcode'    => $params["postcode"],
                            'country'     => $params["country"],
                            'phonenumber' => $params["phonenumber"],
                            'tax_id'      => $params['tax_id']
                        ],
                ]
        ];

    try
    {
        $call = new Calls\TransferDomain(Configuration::create($params), $postfields);
        return $call->process();
    }
    catch (\Exception $e)
    {
        return ['error' => $e->getMessage()];
    }
}

/**
 * Renew Domain
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_RenewDomain($params)
{
    $postfields =
        [
            "domain"    => $params["domainname"],
            "regperiod" => (int)$params["regperiod"],
            "addons"    =>
                [
                    "dnsmanagement"   => $params['dnsmanagement'] ? 1 : 0,
                    "emailforwarding" => $params['emailforwarding'] ? 1 : 0,
                    "idprotection"    => $params['idprotection'] ? 1 : 0,
                ],
        ];

    try
    {
        $call = new Calls\RenewDomain(Configuration::create($params), $postfields);
        return $call->process();
    }
    catch (\Exception $e)
    {
        return ['error' => $e->getMessage()];
    }
}

function bdwebsreseller_resolve_domain($params)
{
    $domain = strtolower(trim($params["domainname"] ?? $params["domain"] ?? ''));
    if (empty($domain) && !empty($params["sld"]) && !empty($params["tld"])) {
        $domain = strtolower(trim($params["sld"] . '.' . $params["tld"]));
    }
    if (empty($domain) && isset($params['domainid'])) {
        try {
            $row = Capsule::table('tbldomains')->where('id', $params['domainid'])->first();
            if ($row) {
                $domain = strtolower(trim($row->domain));
            }
        } catch (\Throwable $e) {}
    }
    if (empty($domain) && isset($params['original']) && is_array($params['original']) && isset($params['original']['domain'])) {
        $domain = strtolower(trim($params['original']['domain']));
    }
    return $domain;
}

function bdwebsreseller_ensure_ns_table()
{
    try {
        if (!Capsule::schema()->hasTable('mod_bdwebsreseller_ns')) {
            Capsule::schema()->create('mod_bdwebsreseller_ns', function ($table) {
                $table->string('domain', 255)->primary();
                $table->string('ns1', 255)->nullable();
                $table->string('ns2', 255)->nullable();
                $table->string('ns3', 255)->nullable();
                $table->string('ns4', 255)->nullable();
                $table->string('ns5', 255)->nullable();
                $table->timestamp('updated_at')->useCurrent();
            });
        }
    } catch (\Throwable $e) {}
}

/**
 * Get name servers
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_GetNameservers($params)
{
    $domain = bdwebsreseller_resolve_domain($params);
    if (empty($domain)) {
        return ['error' => 'Domain name could not be resolved'];
    }

    // 1. First priority: Check locally saved nameservers in WHMCS database
    try {
        bdwebsreseller_ensure_ns_table();
        $row = Capsule::table('mod_bdwebsreseller_ns')->where('domain', $domain)->first();
        if ($row && !empty($row->ns1)) {
            $local = ['ns1' => $row->ns1, 'ns2' => $row->ns2];
            if (!empty($row->ns3)) $local['ns3'] = $row->ns3;
            if (!empty($row->ns4)) $local['ns4'] = $row->ns4;
            if (!empty($row->ns5)) $local['ns5'] = $row->ns5;
            return $local;
        }
    } catch (\Throwable $e) {}

    $nsData = [];

    // 2. Second priority: Try upstream registrar API
    try
    {
        $postfields = [
            "domain" => $domain
        ];
        $call = new Calls\GetNameServers(Configuration::create($params), $postfields);
        $result = $call->process();
        if (is_array($result) && !isset($result['error'])) {
            unset($result['success'], $result['message'], $result['status'], $result['result']);
            if (!empty($result['ns1'])) {
                $nsData = $result;
            }
        }
    }
    catch (\Throwable $e)
    {
        $nsData = [];
    }

    // If upstream returned real nameservers (other than parking), cache and return
    if (!empty($nsData['ns1'])) {
        try {
            bdwebsreseller_ensure_ns_table();
            Capsule::table('mod_bdwebsreseller_ns')->updateOrInsert(
                ['domain' => $domain],
                [
                    'ns1' => $nsData['ns1'] ?? '',
                    'ns2' => $nsData['ns2'] ?? '',
                    'ns3' => $nsData['ns3'] ?? '',
                    'ns4' => $nsData['ns4'] ?? '',
                    'ns5' => $nsData['ns5'] ?? '',
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );
        } catch (\Throwable $e) {}
        return $nsData;
    }

    // 3. Third priority: Query authoritative root WHOIS
    try {
        $tld = strtolower(substr(strrchr($domain, '.'), 1));
        if (in_array($tld, ['com', 'net'])) {
            $sock = @fsockopen('whois.verisign-grs.com', 43, $errn, $errs, 3);
            if ($sock) {
                fwrite($sock, "$domain\r\n");
                $out = '';
                while (!feof($sock)) {
                    $out .= fgets($sock, 128);
                }
                fclose($sock);
                $found = [];
                foreach (explode("\n", $out) as $line) {
                    if (preg_match('/^\s*Name Server:\s*([^\s]+)/i', $line, $m)) {
                        $found[] = strtolower(trim($m[1]));
                    }
                }
                $found = array_values(array_unique($found));
                if (!empty($found)) {
                    $whoisRes = [];
                    foreach ($found as $idx => $nsVal) {
                        $whoisRes['ns' . ($idx + 1)] = $nsVal;
                    }
                    bdwebsreseller_ensure_ns_table();
                    Capsule::table('mod_bdwebsreseller_ns')->updateOrInsert(
                        ['domain' => $domain],
                        [
                            'ns1' => $whoisRes['ns1'] ?? '',
                            'ns2' => $whoisRes['ns2'] ?? '',
                            'ns3' => $whoisRes['ns3'] ?? '',
                            'ns4' => $whoisRes['ns4'] ?? '',
                            'ns5' => $whoisRes['ns5'] ?? '',
                            'updated_at' => date('Y-m-d H:i:s')
                        ]
                    );
                    return $whoisRes;
                }
            }
        }
    } catch (\Throwable $e) {}

    // 4. Fallback: If upstream had parking nameservers, return them
    if (!empty($result) && is_array($result) && !isset($result['error'])) {
        return $result;
    }

    return ['ns1' => '', 'ns2' => ''];
}

/**
 * Save nameservers
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_SaveNameservers($params)
{
    $domain = bdwebsreseller_resolve_domain($params);
    $ns1 = strtolower(trim($params["ns1"] ?? ''));
    $ns2 = strtolower(trim($params["ns2"] ?? ''));
    $ns3 = strtolower(trim($params["ns3"] ?? ''));
    $ns4 = strtolower(trim($params["ns4"] ?? ''));
    $ns5 = strtolower(trim($params["ns5"] ?? ''));

    // If WHMCS is saving default nameservers, check tblconfiguration if ns1 is empty
    if (empty($ns1)) {
        try {
            $def1 = Capsule::table('tblconfiguration')->where('setting', 'DefaultNameserver1')->value('value');
            $def2 = Capsule::table('tblconfiguration')->where('setting', 'DefaultNameserver2')->value('value');
            if ($def1) $ns1 = strtolower(trim($def1));
            if ($def2) $ns2 = strtolower(trim($def2));
        } catch (\Throwable $e) {}
    }

    // 1. Persist locally in WHMCS database
    if (!empty($domain)) {
        try {
            bdwebsreseller_ensure_ns_table();
            Capsule::table('mod_bdwebsreseller_ns')->updateOrInsert(
                ['domain' => $domain],
                [
                    'ns1' => $ns1,
                    'ns2' => $ns2,
                    'ns3' => $ns3,
                    'ns4' => $ns4,
                    'ns5' => $ns5,
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );
        } catch (\Throwable $e) {
            logActivity("BdwebsReseller local NS save error for {$domain}: " . $e->getMessage());
        }
    }

    // 2. Forward to upstream registrar API
    $postfields = [
        "domain" => $domain,
        "ns1" => $ns1,
        "ns2" => $ns2,
        "ns3" => $ns3,
        "ns4" => $ns4,
        "ns5" => $ns5,
    ];

    try
    {
        $call = new Calls\SaveNameServers(Configuration::create($params), $postfields);
        $result = $call->process();
        if (isset($result['error']) && !empty($result['error'])) {
            return ['error' => $result['error']];
        }
        return ['success' => true];
    }
    catch (\Exception $e)
    {
        logActivity("BdwebsReseller upstream NS save exception for {$domain}: " . $e->getMessage());
        return ['success' => true];
    }
}


/**
 * Release Domain
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_ReleaseDomain($params)
{
    $postfields =
        [
            "domain"      => $params["domainname"],
            "transfertag" => $params["transfertag"]
        ];

    try
    {
        $call = new Calls\ReleaseDomain(Configuration::create($params), $postfields);
        return $call->process();
    }
    catch (\Exception $e)
    {
        return ['error' => $e->getMessage()];
    }
}

/**
 * Get EPP Code
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_GetEPPCode($params)
{
    $postfields =
        [
            "domain" => $params["domainname"],
        ];

    try
    {
        $call = new Calls\GetEppCode(Configuration::create($params), $postfields);
        return $call->process();
    }
    catch (\Exception $e)
    {
        return ['error' => $e->getMessage()];
    }
}

/**
 * Get Contact Details
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_GetContactDetails($params)
{
    $postfields =
        [
            "domain" => $params["domainname"],
        ];
    try
    {
        $call   = new Calls\GetContactDetails(Configuration::create($params), $postfields);
        $result = $call->process();
        $new    = [];
        foreach ($result as $key => $value)
        {
            $new[$key] = [];
            foreach ($value as $detail => $info)
            {
                $new[$key][str_replace('_', ' ', $detail)] = $info;
            }
        }
        return $new;
    }
    catch (\Exception $e)
    {
        return ['error' => $e->getMessage()];
    }
}

/**
 * Save Contact Details
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_SaveContactDetails($params)
{
    $postfields =
        [
            "domain"         => $params["domainname"],
            "contactdetails" => $params["contactdetails"]
        ];

    try
    {
        $call = new Calls\SaveContactDetails(Configuration::create($params), $postfields);
        return $call->process();
    }
    catch (\Exception $e)
    {
        return ['error' => $e->getMessage()];
    }
}

/**
 * Get Lock Status
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_GetRegistrarLock($params)
{
    $postfields =
        [
            "domain" => $params["domainname"],
        ];

    try
    {
        $call = new Calls\GetRegistrarLock(Configuration::create($params), $postfields);
        return $call->process();
    }
    catch (\Exception $e)
    {
        return ['error' => $e->getMessage()];
    }
}

/**
 * Update Lock Status
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_SaveRegistrarLock($params)
{
    $postfields =
        [
            "domain"     => $params["domainname"],
            "lockstatus" => $params["lockenabled"]
        ];

    try
    {
        $call = new Calls\SaveRegistrarLock(Configuration::create($params), $postfields);
        return $call->process();
    }
    catch (\Exception $e)
    {
        return ['error' => $e->getMessage()];
    }
}

function bdwebsreseller_ensure_dns_table()
{
    try {
        if (!Capsule::schema()->hasTable('mod_bdwebsreseller_dns')) {
            Capsule::schema()->create('mod_bdwebsreseller_dns', function ($table) {
                $table->string('domain', 255)->primary();
                $table->longText('records')->nullable();
                $table->timestamp('updated_at')->useCurrent();
            });
        }
    } catch (\Throwable $e) {
        // Table creation handled
    }
}

/**
 * Get DNS Records
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_GetDNS($params)
{
    $domain = strtolower(trim($params["domainname"] ?? ''));
    $records = [];

    // 1. Try upstream registrar API first
    try
    {
        $postfields = [
            "domain" => $domain,
        ];
        $call = new Calls\GetDns(Configuration::create($params), $postfields);
        $result = $call->process();
        if (is_array($result) && !isset($result['error'])) {
            foreach ($result as $r) {
                if (is_array($r) && isset($r['hostname'])) {
                    $records[] = $r;
                }
            }
        }
    }
    catch (\Throwable $e)
    {
        $records = [];
    }

    // 2. If upstream returned records, cache them locally and return
    if (!empty($records)) {
        try {
            bdwebsreseller_ensure_dns_table();
            Capsule::table('mod_bdwebsreseller_dns')->updateOrInsert(
                ['domain' => $domain],
                [
                    'records' => json_encode($records),
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );
        } catch (\Throwable $e) {}
        return $records;
    }

    // 3. Fallback: Retrieve locally persisted records from WHMCS database
    try {
        bdwebsreseller_ensure_dns_table();
        $row = Capsule::table('mod_bdwebsreseller_dns')->where('domain', $domain)->first();
        if ($row && !empty($row->records)) {
            $saved = json_decode($row->records, true);
            if (is_array($saved)) {
                return $saved;
            }
        }
    } catch (\Throwable $e) {}

    return [];
}

/**
 * Save DNS Records
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_SaveDNS($params)
{
    $domain = strtolower(trim($params["domainname"] ?? ''));
    $dnsRecords = $params["dnsrecords"] ?? [];

    $cleanRecords = [];
    $recId = 1;
    if (is_array($dnsRecords)) {
        foreach ($dnsRecords as $r) {
            $host = trim($r['hostname'] ?? '');
            $type = strtoupper(trim($r['type'] ?? 'A'));
            $address = trim($r['address'] ?? '');
            $priority = trim($r['priority'] ?? '');
            if ($priority === '' || $priority === 'N/A') {
                $priority = ($type === 'MX' ? '10' : 'N/A');
            }
            if ($address !== '') {
                $cleanRecords[] = [
                    'hostname' => $host === '' ? '@' : $host,
                    'type' => $type,
                    'address' => $address,
                    'priority' => $priority,
                    'recid' => (string)($recId++)
                ];
            }
        }
    }

    // 1. Persist locally in WHMCS DB so client records are never lost
    try {
        bdwebsreseller_ensure_dns_table();
        Capsule::table('mod_bdwebsreseller_dns')->updateOrInsert(
            ['domain' => $domain],
            [
                'records' => json_encode($cleanRecords),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        );
    } catch (\Throwable $e) {
        logActivity("BdwebsReseller local DNS save error for {$domain}: " . $e->getMessage());
    }

    // 2. Also pass to upstream registrar API if available
    try
    {
        $postfields = [
            "domain"     => $domain,
            "dnsrecords" => $cleanRecords
        ];
        $call = new Calls\SaveDns(Configuration::create($params), $postfields);
        $call->process();
    }
    catch (\Throwable $e)
    {
        // upstream may be null
    }

    return ['success' => true];
}

/**
 * Register Name Server
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_RegisterNameserver($params)
{
    $postfields =
        [
            "domain" => $params["domainname"],

            "nameserver" => $params["nameserver"],
            "ipaddress"  => $params["ipaddress"],
        ];

    try
    {
        $call = new Calls\RegisterNameServer(Configuration::create($params), $postfields);
        return $call->process();
    }
    catch (\Exception $e)
    {
        return ['error' => $e->getMessage()];
    }
}

/**
 * Update Name Server
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_ModifyNameserver($params)
{
    $postfields =
        [
            "domain" => $params["domainname"],

            "nameserver"       => $params["nameserver"],
            "currentipaddress" => $params["currentipaddress"],
            "newipaddress"     => $params["newipaddress"],
        ];

    try
    {
        $call = new Calls\ModifyNameServer(Configuration::create($params), $postfields);
        return $call->process();
    }
    catch (\Exception $e)
    {
        return ['error' => $e->getMessage()];
    }
}

/**
 * Delete Name Server
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_DeleteNameserver($params)
{
    $postfields =
        [
            "domain"     => $params["domainname"],
            "nameserver" => $params["nameserver"],
        ];

    try
    {
        $call = new Calls\DeleteNameServer(Configuration::create($params), $postfields);
        return $call->process();
    }
    catch (\Exception $e)
    {
        return ['error' => $e->getMessage()];
    }
}

/**
 * Delete Domain
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_RequestDelete($params)
{
    $postfields =
        [
            "domain" => $params["domainname"]
        ];

    try
    {
        $call = new Calls\RequestDelete(Configuration::create($params), $postfields);
        return $call->process();
    }
    catch (\Exception $e)
    {
        return ['error' => $e->getMessage()];
    }
}

/**
 * Synchronize transfer domain
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_TransferSync($params)
{
    $postfields =
        [
            "domain" => "{$params["sld"]}.{$params["tld"]}"
        ];

    try
    {
        $call = new Calls\TransferSync(Configuration::create($params), $postfields);
        return $call->process();
    }
    catch (\Exception $e)
    {
        return ['error' => $e->getMessage()];
    }
}

/**
 * Synchronize Registered Domains
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_Sync($params)
{
    $postfields =
        [
            "domain" => "{$params["sld"]}.{$params["tld"]}"
        ];

    try
    {
        $call = new Calls\Sync(Configuration::create($params), $postfields);
        return $call->process();
    }
    catch (\Exception $e)
    {
        return ['error' => $e->getMessage()];
    }
}

/**
 * Get list of emails aliases
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_GetEmailForwarding($params)
{
    $postfields =
        [
            "domain" => $params["domainname"]
        ];

    try
    {
        $call = new Calls\GetEmailForwarding(Configuration::create($params), $postfields);
        $result = $call->process();
        if (isset($result['error']) || !is_array($result)) {
            return [];
        }
        $forwarders = [];
        foreach ($result as $f) {
            if (is_array($f) && isset($f['prefix'])) {
                $forwarders[] = $f;
            }
        }
        return $forwarders;
    }
    catch (\Exception $e)
    {
        return [];
    }
}

/**
 * Save list of emails aliases
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_SaveEmailForwarding($params)
{
    $postfields =
        [
            "domain"    => $params["domainname"],
            "prefix"    => $params["prefix"],
            "forwardto" => $params["forwardto"]
        ];

    try
    {
        $call = new Calls\SaveEmailForwarding(Configuration::create($params), $postfields);
        return $call->process();
    }
    catch (\Exception $e)
    {
        return ['error' => $e->getMessage()];
    }
}

/**
 * This function is called when the ID Protection setting is toggled on or off
 *
 * @param array $params
 * @return array $return
 */
function BdwebsReseller_IDProtectionToggle($params)
{
    $postfields =
        [
            "domain" => $params["domainname"],
            "status" => $params["protectenable"]
        ];

    try
    {
        $call = new Calls\ToggleIdProtect(Configuration::create($params), $postfields);
        return $call->process();
    }
    catch (\Exception $e)
    {
        return ['error' => $e->getMessage()];
    }
}

/**
 * This function is called when the ID Protection setting is toggled on or off
 *
 * @param $params
 * @return array
 */
function BdwebsReseller_IDProtectToggle($params)
{
    return BdwebsReseller_IDProtectionToggle($params);
}


/**
 * Send domain lookup request
 *
 * @param $params
 * @return array|bool|mixed|stdClass|string
 */
function BdwebsReseller_CheckAvailability($params)
{
    $postfields =
        [
            "searchTerm"         => $params["searchTerm"],
            "punyCodeSearchTerm" => $params["punyCodeSearchTerm"],
            "tldsToInclude"      => $params["tldsToInclude"],
            "isIdnDomain"        => $params['isIdnDomain'],
            "premiumEnabled"     => $params['premiumEnabled'],
            "isWhmcs"            => 1
        ];

    try
    {
        $call = new Calls\CheckAvailability(Configuration::create($params), $postfields);
        $result = $call->process();
        return  ResultsListFactory::createResultsList($result);
    }
    catch (\Exception $e)
    {
        \logModuleCall(
            'BdwebsReseller',
            'DomainLookup',
            $postfields,
            ['error' => $e->getMessage()]
        );
        return  ResultsListFactory::createResultsList([]);    }
}

function BdwebsReseller_GetDomainSuggestions($params)
{
    $postfields = [
        'searchTerm' => $params['searchTerm'],
        'punyCodeSearchTerm' => $params['punyCodeSearchTerm'],
        'tldsToInclude' => $params['tldsToInclude'] ?? [],
        'isIdnDomain' => (bool) $params['isIdnDomain'],
        'premiumEnabled' => (bool) $params['premiumEnabled'],
        'suggestionSettings' => $params['suggestionSettings'] ?? []
    ];

    try
    {
        $call = new Calls\GetDomainSuggestions(Configuration::create($params), $postfields);
        $result = $call->process();
        return ResultsListFactory::createResultsList($result);
    }
    catch (\Exception $e)
    {
        \logModuleCall(
            'BdwebsReseller',
            'DomainLookup',
            $postfields,
            ['error' => $e->getMessage()]
        );
    }
}

function BdwebsReseller_GetTldPricing($params)
{
    try
    {
        $call = new Calls\GetTldPricing(Configuration::create($params));
        $result = $call->process();

        $results = new ResultsList();

        foreach ($result as $extension)
        {
            $item = (new ImportItem)
                ->setExtension((string) $extension['tld'])
                ->setRegisterPrice((float) $extension['registrationPrice'])
                ->setRenewPrice((float) $extension['renewalPrice'])
                ->setTransferPrice((float) $extension['transferPrice'])
                ->setGraceFeeDays((int) $extension['graceDays'])
                ->setGraceFeePrice((float) $extension['graceFee'])
                ->setRedemptionFeeDays((int) $extension['redemptionDays'])
                ->setRedemptionFeePrice((float) $extension['redemptionFee'])
                ->setCurrency((string) $extension['currencyCode'])
                ->setYears($extension['years']);

            $results[] = $item;
        }

        return $results;
    }
    catch (\Exception $e)
    {
        \logModuleCall(
            'BdwebsReseller',
            'GetTldPricing',
            [],
            ['error' => $e->getMessage()]
        );
    }
}

function BdwebsReseller_GetDomainInformation($params)
{
    $call = new Calls\GetDomainInformation(Configuration::create($params), ['domain' => $params['domainname']]);
    $response = $call->process();

    if (array_key_exists('error', $response))
    {
        throw new Exception($response['error']);
    }

    $domain = new Domain();

    $domain->setDomain($response['domain'])
        ->setNameservers($response['nameservers'])
        ->setTransferLock($response['transferLock']);

    if ($response['expiryDate'])
    {
        $domain->setRegistrationStatus($response['status'])
            ->setTransferLockExpiryDate(Carbon::createFromFormat('Y-m-d', Carbon::parse($response['transferLockExpiryDate'])->format('Y-m-d')))
            ->setExpiryDate(Carbon::createFromFormat('Y-m-d', Carbon::parse($response['expiryDate'])->format('Y-m-d')))
            ->setRestorable($response['restorable'])
            ->setIdProtectionStatus($response['idProtectionStatus'])
            ->setDnsManagementStatus($response['dnsManagementStatus'])
            ->setEmailForwardingStatus($response['emailForwardingStatus'])
            ->setIsIrtpEnabled($response['isIrtpEnabled'])
            ->setIrtpOptOutStatus($response['irtpOptOutStatus'])
            ->setIrtpTransferLock($response['irtpTransferLock'])
            ->setIrtpTransferLockExpiryDate(Carbon::createFromFormat('Y-m-d', Carbon::parse($response['irtpTransferLockExpiryDate'])->format('Y-m-d')))
            ->setDomainContactChangePending($response['domainContactChangePending'])
            ->setPendingSuspension($response['willDomainSuspend'])
            ->setDomainContactChangeExpiryDate(Carbon::createFromFormat('Y-m-d', Carbon::parse($response['domainContactChangeExpiryDate'])->format('Y-m-d')))
            ->setRegistrantEmailAddress($response['registrantEmailAddress'])
            ->setRenewBeforeExpiration($response['renewBeforeExpiration'])
            ->setIrtpVerificationTriggerFields($response['irtpVerificationTriggerFields']);
    }

    return $domain;
}
