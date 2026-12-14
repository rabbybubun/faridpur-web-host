<?php

namespace ModulesGarden\DomainsReseller\Registrar\FaridpurReseller\Calls;

use ModulesGarden\DomainsReseller\Registrar\FaridpurReseller\Core\Call;

class GetTldPricing extends Call
{
    public $action = "tlds/pricing";

    public $type = parent::TYPE_GET;
}