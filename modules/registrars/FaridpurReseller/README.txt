=======================================================================
 Faridpur Web Host - Automated WHMCS Domain Registrar Module
 Official Version: v2.4.0 (Latest Stable Release)
 Website: https://faridpurwebhost.com
 Support: support@faridpurwebhost.com
=======================================================================

DESCRIPTION:
The Faridpur Web Host Reseller module allows WHMCS administrators to 
connect their WHMCS platform to Faridpur Web Host's domain registry API.
This allows real-time, automated domain registrations, transfers, 
renewals, nameserver management, DNS management, and EPP code retrieval 
at wholesale reseller prices.

INSTALLATION INSTRUCTIONS:
-----------------------------------------------------------------------
1. Upload the "FaridpurReseller" folder into your WHMCS installation at:
   /your-whmcs-path/modules/registrars/FaridpurReseller/

   (Ensure the logo.png, whmcs.json, FaridpurReseller.php, Calls/, 
   Core/, and Helpers/ folders are uploaded)

2. Log in to your WHMCS Admin Area.

3. Navigate to:
   - WHMCS 8.x+: System Settings -> Domain Registrars
   - WHMCS 7.x: Setup -> Products/Services -> Domain Registrars

4. Locate "Faridpur Web Host Reseller" (or FaridpurReseller) in the 
   list and click "Activate".

5. Enter your configuration parameters:
   - Reseller Account Email: Your registered email at Faridpur Web Host
   - API Key / Secret Token: Your Reseller API Key from Faridpur Web Host 
     Client Area -> Reseller Dashboard
   - API Endpoint URL: https://faridpurwebhost.com/modules/addons/DomainsReseller/api/index.php

6. Click "Save Changes".

7. Configure your Domain Pricing:
   - Go to System Settings -> Domain Pricing
   - For TLDs you wish to register via Faridpur Web Host (.com, .net, .org, .xyz, .info, .biz, .com.bd, etc.), 
     select "FaridpurReseller" as the Auto Registration provider.

8. Ensure your Reseller account credit balance on Faridpur Web Host 
   has sufficient funds to fulfill registration and transfer orders.

SUPPORT & HELP:
If you need any assistance, please visit https://faridpurwebhost.com/clientarea.php 
or open a support ticket.
=======================================================================