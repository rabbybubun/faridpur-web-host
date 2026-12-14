<?php
namespace ModulesGarden\DomainsReseller\Registrar\FaridpurReseller\Calls;
use ModulesGarden\DomainsReseller\Registrar\FaridpurReseller\Core\Call;

/**
 * Description of GetNameServers
 *
 * @author inbs
 */
class TransferSync extends Call
{
    public $action = "domains/:domain/transfersync";
    
    public $type = parent::TYPE_POST;
}