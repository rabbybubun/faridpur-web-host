<?php

namespace ModulesGarden\DomainsReseller\Registrar\FaridpurReseller\Calls;

use ModulesGarden\DomainsReseller\Registrar\FaridpurReseller\Core\Call;

class GetDomainInformation extends Call
{
    public $action = 'domains/:domain/information';

    public $type = parent::TYPE_GET;
}