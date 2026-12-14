<?php
namespace ModulesGarden\DomainsReseller\Registrar\FaridpurReseller\Calls;
use ModulesGarden\DomainsReseller\Registrar\FaridpurReseller\Core\Call;

/**
 * Description of GetEppCode
 *
 * @author inbs
 */
class GetEppCode extends Call
{
    public $action = "domains/:domain/eppcode";
    
    public $type = parent::TYPE_GET;
}