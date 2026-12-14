<?php
namespace ModulesGarden\DomainsReseller\Registrar\FaridpurReseller\Calls;
use ModulesGarden\DomainsReseller\Registrar\FaridpurReseller\Core\Call;

/**
 * Description of GetEmailForwarding
 *
 * @author inbs
 */
class GetEmailForwarding extends Call
{
    public $action = "domains/:domain/email";
    
    public $type = parent::TYPE_GET;
}