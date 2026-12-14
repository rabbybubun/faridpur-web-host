<?php
namespace ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Calls;
use ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Core\Call;

/**
 * Description of TransferDomain
 *
 * @author inbs
 */
class SaveDns extends Call
{
    public $action = "domains/:domain/dns";
    
    public $type = parent::TYPE_POST;
}