<?php
namespace ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Calls;
use ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Core\Call;

/**
 * Description of CheckAvailability
 *
 * @author inbs
 */
class CheckAvailability extends Call
{
    public $action = "domains/lookup";
    
    public $type = parent::TYPE_POST;
}