<?php

namespace ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Calls;

use ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Core\Call;

class GetDomainInformation extends Call
{
    public $action = 'domains/:domain/information';

    public $type = parent::TYPE_GET;
}