<?php

namespace ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Calls;

use ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Core\Call;

class GetTldPricing extends Call
{
    public $action = "tlds/pricing";

    public $type = parent::TYPE_GET;
}