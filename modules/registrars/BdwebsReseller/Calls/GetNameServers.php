<?php
namespace ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Calls;
use ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Core\Call;

/**
 * Description of GetNameServers
 *
 * @author inbs
 */
class GetNameServers extends Call
{
    public $action = "domains/:domain/nameservers";
    
    public $type = parent::TYPE_GET;
}