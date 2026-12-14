<?php
/**
 * WHMCS Additional Domain Fields for Bangladeshi (.BD) Domains
 * Applicable for: .bd, .com.bd, .net.bd, .org.bd, .edu.bd, .ac.bd, .gov.bd, .info.bd
 */

$bd_extensions = [
    ".bd",
    ".com.bd",
    ".net.bd",
    ".org.bd",
    ".edu.bd",
    ".ac.bd",
    ".gov.bd",
    ".info.bd",
    ".mil.bd"
];

foreach ($bd_extensions as $ext) {
    $additionaldomainfields[$ext][] = [
        "Name" => "Registrant Entity Type",
        "Type" => "dropdown",
        "Options" => "Individual / Personal (NID / Passport),Commercial Company / Business (Trade License),Educational Institution,Non-Profit / NGO / Foundation",
        "Default" => "Commercial Company / Business (Trade License)",
        "Description" => "Choose the entity classification registering this .BD domain",
    ];

    $additionaldomainfields[$ext][] = [
        "Name" => "NID or Passport Number",
        "Type" => "text",
        "Size" => "40",
        "Description" => "National ID or Passport number of registrant (Mandatory for BTCL)",
        "Required" => true,
    ];

    $additionaldomainfields[$ext][] = [
        "Name" => "Trade License or Reg No",
        "Type" => "text",
        "Size" => "40",
        "Description" => "Trade License or Govt Registration No (Mandatory for .com.bd & companies)",
        "Required" => false,
    ];

    $additionaldomainfields[$ext][] = [
        "Name" => "Organization or Company Name",
        "Type" => "text",
        "Size" => "50",
        "Description" => "Official organization or business name (if registering for company)",
        "Required" => false,
    ];

    $additionaldomainfields[$ext][] = [
        "Name" => "Contact Mobile Number",
        "Type" => "text",
        "Size" => "25",
        "Description" => "Active Bangladeshi mobile number (01XXXXXXXXX) for BTCL verification",
        "Required" => true,
    ];

    $additionaldomainfields[$ext][] = [
        "Name" => "Document Upload Reference",
        "Type" => "text",
        "Size" => "60",
        "Description" => "Uploaded above / or ticket # / or WhatsApp reference",
        "Required" => false,
    ];
}
