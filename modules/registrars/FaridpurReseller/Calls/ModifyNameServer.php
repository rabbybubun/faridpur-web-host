<?php
namespace ModulesGarden\DomainsReseller\Registrar\FaridpurReseller\Calls;
use ModulesGarden\DomainsReseller\Registrar\FaridpurReseller\Core\Call;

/**
 * Description of TransferDomain
 *
 * @author inbs
 */
class ModifyNameServer extends Call
{
    public $action = "domains/:domain/nameservers/modify";
    
    public $type = parent::TYPE_POST;
}