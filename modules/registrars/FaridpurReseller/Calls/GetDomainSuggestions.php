<?php

namespace ModulesGarden\DomainsReseller\Registrar\FaridpurReseller\Calls;

use ModulesGarden\DomainsReseller\Registrar\FaridpurReseller\Core\Call;

/**
 * Description of GetDomainSuggestions
 *
 * @author inbs
 */
class GetDomainSuggestions extends Call
{
    public $action = "domains/lookup/suggestions";

    public $type = parent::TYPE_POST;
}