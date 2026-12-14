<?php
/**
 * Additional Domain Fields for Bangladesh TLDs (.bd, .com.bd, .edu.bd, .net.bd, .org.bd, .ac.bd, .gov.bd)
 * Conforming with BTCL Registry regulations & BDWebs Reseller Module specifications
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

// Idempotency check: prevent duplicate fields if loaded via multiple paths
if (!empty($additionaldomainfields[".com.bd"])) {
    return;
}

// =========================================================================
// .COM.BD - Commercial & Business Entities
// =========================================================================
$additionaldomainfields[".com.bd"][] = [
    "Name" => "Registrant Legal Type",
    "DisplayName" => "Registrant Legal Type",
    "Type" => "dropdown",
    "Options" => "Individual / Sole Proprietor,Company (Private Limited / Limited),Partnership Firm,Non-Profit / Society",
    "Default" => "Individual / Sole Proprietor",
    "Description" => "Select the legal nature of your business or identity.",
    "Required" => true,
];

$additionaldomainfields[".com.bd"][] = [
    "Name" => "Company / Entity Name",
    "DisplayName" => "Company / Business Name",
    "Type" => "text",
    "Size" => "40",
    "Description" => "Official name as registered on Trade License or Company Certificate.",
    "Required" => false,
];

$additionaldomainfields[".com.bd"][] = [
    "Name" => "Trade License Number",
    "DisplayName" => "Trade License Number",
    "Type" => "text",
    "Size" => "30",
    "Description" => "Mandatory for BTCL commercial domain approval.",
    "Required" => false,
];

$additionaldomainfields[".com.bd"][] = [
    "Name" => "Trade License Issuing City",
    "DisplayName" => "Trade License Issuing City / Pourashava",
    "Type" => "text",
    "Size" => "30",
    "Description" => "e.g. Dhaka North, Faridpur Pourashava, Chittagong, etc.",
    "Required" => false,
];

$additionaldomainfields[".com.bd"][] = [
    "Name" => "National ID (NID) / Passport Number",
    "DisplayName" => "National ID (NID) / Passport Number",
    "Type" => "text",
    "Size" => "30",
    "Description" => "10-digit Smart NID, 13/17-digit NID, or Passport Number of registrant.",
    "Required" => true,
];

$additionaldomainfields[".com.bd"][] = [
    "Name" => "Father's Name",
    "DisplayName" => "Father's Name",
    "Type" => "text",
    "Size" => "30",
    "Description" => "Required by BTCL for NID identity cross-verification.",
    "Required" => true,
];

$additionaldomainfields[".com.bd"][] = [
    "Name" => "Mother's Name",
    "DisplayName" => "Mother's Name",
    "Type" => "text",
    "Size" => "30",
    "Description" => "Optional, assists in fast BTCL verification.",
    "Required" => false,
];

$additionaldomainfields[".com.bd"][] = [
    "Name" => "Document Submission Agreement",
    "DisplayName" => "Document Submission Agreement",
    "Type" => "tickbox",
    "Description" => "I agree to submit a clear scanned copy of NID and Trade License for BTCL domain activation.",
    "Required" => true,
];

// =========================================================================
// .EDU.BD - Educational Institutions
// =========================================================================
$additionaldomainfields[".edu.bd"][] = [
    "Name" => "Institution Category",
    "DisplayName" => "Institution Category",
    "Type" => "dropdown",
    "Options" => "School,College,University,Madrasah,Technical / Polytechnic Institute,Training Institute",
    "Default" => "School",
    "Description" => "Select type of educational institution.",
    "Required" => true,
];

$additionaldomainfields[".edu.bd"][] = [
    "Name" => "Educational Institution Name",
    "DisplayName" => "Institution Full Name",
    "Type" => "text",
    "Size" => "40",
    "Description" => "Official name as recognized by Education Board / Ministry / UGC.",
    "Required" => true,
];

$additionaldomainfields[".edu.bd"][] = [
    "Name" => "EIIN Number",
    "DisplayName" => "EIIN Number / Government Ref",
    "Type" => "text",
    "Size" => "20",
    "Description" => "Educational Institute Identification Number (EIIN) assigned by Ministry.",
    "Required" => true,
];

$additionaldomainfields[".edu.bd"][] = [
    "Name" => "Approving Authority",
    "DisplayName" => "Recognized Board / Authority",
    "Type" => "dropdown",
    "Options" => "Ministry of Education,Board of Intermediate & Secondary Education,University Grants Commission (UGC),Technical Education Board (BTEB),Madrasah Education Board",
    "Default" => "Ministry of Education",
    "Description" => "Government body that approved this institution.",
    "Required" => true,
];

$additionaldomainfields[".edu.bd"][] = [
    "Name" => "Government Approval Memo Number",
    "DisplayName" => "Approval / Permission Memo No.",
    "Type" => "text",
    "Size" => "30",
    "Description" => "Government gazette or board affiliation memo reference.",
    "Required" => false,
];

$additionaldomainfields[".edu.bd"][] = [
    "Name" => "Head of Institution Name",
    "DisplayName" => "Head of Institute (Principal / VC / Headmaster)",
    "Type" => "text",
    "Size" => "30",
    "Description" => "Full legal name of the head of the institution.",
    "Required" => true,
];

$additionaldomainfields[".edu.bd"][] = [
    "Name" => "Head of Institution NID",
    "DisplayName" => "Head of Institute NID Number",
    "Type" => "text",
    "Size" => "30",
    "Description" => "National Identity Card number of the Principal / VC.",
    "Required" => true,
];

$additionaldomainfields[".edu.bd"][] = [
    "Name" => "Document Submission Agreement",
    "DisplayName" => "Authorization Agreement",
    "Type" => "tickbox",
    "Description" => "I certify this is an authorized educational institution and agree to submit the official approval letter.",
    "Required" => true,
];

// =========================================================================
// .NET.BD - Network & ISPs
// =========================================================================
$additionaldomainfields[".net.bd"][] = [
    "Name" => "Registrant Legal Type",
    "DisplayName" => "Network Operator Type",
    "Type" => "dropdown",
    "Options" => "ISP Provider,Nationwide ISP,Zonal ISP,IT Infrastructure Provider",
    "Default" => "ISP Provider",
    "Required" => true,
];
$additionaldomainfields[".net.bd"][] = [
    "Name" => "BTRC License Number",
    "DisplayName" => "BTRC ISP License Number",
    "Type" => "text",
    "Size" => "30",
    "Required" => true,
];
$additionaldomainfields[".net.bd"][] = [
    "Name" => "Authorized Person NID",
    "DisplayName" => "Authorized Contact NID",
    "Type" => "text",
    "Size" => "30",
    "Required" => true,
];

// =========================================================================
// .ORG.BD - Non-Profit & NGOs
// =========================================================================
$additionaldomainfields[".org.bd"][] = [
    "Name" => "Organization Legal Type",
    "DisplayName" => "Organization Legal Type",
    "Type" => "dropdown",
    "Options" => "Non-Government Organization (NGO),Charitable Foundation / Trust,Social Welfare Organization,Club / Society",
    "Default" => "Non-Government Organization (NGO)",
    "Required" => true,
];
$additionaldomainfields[".org.bd"][] = [
    "Name" => "Organization Name",
    "DisplayName" => "Organization Official Name",
    "Type" => "text",
    "Size" => "40",
    "Required" => true,
];
$additionaldomainfields[".org.bd"][] = [
    "Name" => "Registration Certificate Number",
    "DisplayName" => "Registration No. (NGO Affairs / Social Welfare)",
    "Type" => "text",
    "Size" => "30",
    "Required" => true,
];
$additionaldomainfields[".org.bd"][] = [
    "Name" => "Authorized Representative NID",
    "DisplayName" => "President / Secretary NID Number",
    "Type" => "text",
    "Size" => "30",
    "Required" => true,
];

// =========================================================================
// .AC.BD - Academic Institutes (Alias of .edu.bd)
// =========================================================================
$additionaldomainfields[".ac.bd"] = $additionaldomainfields[".edu.bd"];

// =========================================================================
// .GOV.BD - Government Entities
// =========================================================================
$additionaldomainfields[".gov.bd"][] = [
    "Name" => "Government Ministry / Department",
    "DisplayName" => "Ministry / Directorate / Department",
    "Type" => "text",
    "Size" => "40",
    "Required" => true,
];
$additionaldomainfields[".gov.bd"][] = [
    "Name" => "Official Memo / Approval Ref",
    "DisplayName" => "Government Memo Reference No.",
    "Type" => "text",
    "Size" => "30",
    "Required" => true,
];

// =========================================================================
// .BD - Primary National Extension
// =========================================================================
$additionaldomainfields[".bd"][] = [
    "Name" => "Registrant Legal Type",
    "DisplayName" => "Registrant Legal Type",
    "Type" => "dropdown",
    "Options" => "Individual / Citizen,Business Entity,Organization,Educational Institute",
    "Default" => "Individual / Citizen",
    "Required" => true,
];
$additionaldomainfields[".bd"][] = [
    "Name" => "National ID (NID) / Passport Number",
    "DisplayName" => "National ID (NID) / Passport Number",
    "Type" => "text",
    "Size" => "30",
    "Description" => "10-digit Smart NID or 13/17-digit NID number.",
    "Required" => true,
];
$additionaldomainfields[".bd"][] = [
    "Name" => "Father's Name",
    "DisplayName" => "Father's Name",
    "Type" => "text",
    "Size" => "30",
    "Required" => true,
];
$additionaldomainfields[".bd"][] = [
    "Name" => "Date of Birth",
    "DisplayName" => "Date of Birth (DD/MM/YYYY)",
    "Type" => "text",
    "Size" => "20",
    "Required" => false,
];
