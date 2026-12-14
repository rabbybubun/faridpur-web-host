<?php

namespace ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Calls;

use ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Core\Call;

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